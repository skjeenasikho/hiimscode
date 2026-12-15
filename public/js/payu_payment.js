/**
 * payu_payment.js
 * ─────────────────────────────────────────────────────────────────────────────
 * Common PayU payment handler.
 * Supports BOTH primary payment row and split (Add More) payment row.
 *
 * REQUIRED – add this block in your PHP view BEFORE loading this file:
 *
 *   <script>
 *       window.PAYU_URLS = {
 *           createQr      : "<?= base_url('V1/createdbqrpayupayment') ?>",
 *           whatsappLink  : "<?= base_url('V1/send_payu_whatsapp_link') ?>",
 *           paymentStatus : "<?= base_url('V1/payu_qr_payment_status') ?>",
 *           checkPayment  : "<?= base_url('V1/checkPayuPayment') ?>"
 *       };
 *   </script>
 *
 * Reads these globals already on your page:
 *   UHID, patientName, patientPhone, branch, paymentType,
 *   reference_id, reference_type
 * ─────────────────────────────────────────────────────────────────────────────
 */
(function ($) {
    'use strict';

    /* ═══════════════════════════════════════════════════════════════════════
       INTERNAL STATE
    ═══════════════════════════════════════════════════════════════════════ */
    var activePayuRow    = null;
    var globalPayuAmount = 0;
    var pollingInterval  = null;

    /* ═══════════════════════════════════════════════════════════════════════
       PAYU MUTUAL EXCLUSION
       Strategy: physically DETACH the PayU <option> from every dropdown
       that is NOT the one currently using PayU.
       hide()/disabled are not reliable in all browsers.
    ═══════════════════════════════════════════════════════════════════════ */
    /** Returns the first .payment_method select that currently has PayU selected */
    function getActivePayuSelect() {
        var found = null;
        $('.payment_method').each(function () {
            if ($(this).val() === 'PayU') { found = $(this); return false; }
        });
        return found;
    }

    /**
     * Detach PayU <option> from every select EXCEPT $owner.
     * Stores the detached element in jQuery .data() so we can restore it.
     */
    function lockPayuToRow($owner) {
        $('.payment_method').not($owner).each(function () {
            var $sel = $(this);

            // Force-reset this dropdown if it somehow shows PayU
            if ($sel.val() === 'PayU') {
                $sel.val('');
            }

            // Detach if still present
            var $opt = $sel.find('option[value="PayU"]');
            if ($opt.length) {
                $sel.data('payu-option', $opt.detach());
            }
        });
    }

    /** Re-insert PayU <option> into every dropdown that had it removed */
    function unlockPayuAllRows() {
        $('.payment_method').each(function () {
            var $sel    = $(this);
            var $backup = $sel.data('payu-option');
            if ($backup && !$sel.find('option[value="PayU"]').length) {
                // Insert after "Google Pay" to keep original order, fallback: append
                var $googlePay = $sel.find('option[value="Google Pay"]');
                if ($googlePay.length) {
                    $googlePay.after($backup);
                } else {
                    $sel.append($backup);
                }
                $sel.removeData('payu-option');
            }
        });
    }

    /**
     * Full re-sync — call this whenever rows are shown/hidden.
     * Finds which row (if any) has PayU and locks/unlocks accordingly.
     */
    function syncPayuState() {
        var $owner = getActivePayuSelect();
        if ($owner) {
            lockPayuToRow($owner);
        } else {
            unlockPayuAllRows();
        }
    }

    /* ═══════════════════════════════════════════════════════════════════════
       HOOK: Add More / Delete → re-sync after DOM updates
    ═══════════════════════════════════════════════════════════════════════ */
    $(document).on('click', '.addMorePaymentMedicine', function () {
        setTimeout(syncPayuState, 80);
    });

    $(document).on('click', '.deleteAddRow', function () {
        // Reset the split row method to blank before syncing
        var layout = $(this).data('layout');
        if (layout) {
            $('#payment_method_1_' + layout).val('');
        }
        setTimeout(syncPayuState, 80);
    });

    /* ═══════════════════════════════════════════════════════════════════════
       AMOUNT HELPER – read at button-click time, not modal-open time
    ═══════════════════════════════════════════════════════════════════════ */
    function getCurrentPayuAmount() {
        if (activePayuRow && activePayuRow.length) {
            var $container = activePayuRow.closest('.addMorePaymentTr');
            if (!$container.length) { $container = activePayuRow.closest('.row'); }

            var $amountInput = $container.find(
                'input.amountFirstHalf, input.amountSecondHalf, input[name="payment[amount][]"]'
            ).first();

            var val = parseFloat($amountInput.val());
            //var val = 2;
            if (!isNaN(val) && val > 0) { return val; }
        }
        return globalPayuAmount;
        //return 2;
    }

    /* ═══════════════════════════════════════════════════════════════════════
       URL / CONFIG / MODAL HELPERS
    ═══════════════════════════════════════════════════════════════════════ */
    function getUrl(key) {
        if (!window.PAYU_URLS || !window.PAYU_URLS[key]) {
            console.error('PayU: window.PAYU_URLS.' + key + ' is not set.');
            return '';
        }
        return window.PAYU_URLS[key];
    }

    function getConfig() {
        var cfg = window.PAYU_CONFIG || {};
        return {
            uhid         : cfg.uhid          || window.UHID           || '',
            patientName  : cfg.patientName   || window.patientName    || '',
            patientPhone : cfg.patientPhone  || window.patientPhone   || '',
            branch       : cfg.branch        || window.branch         || '',
            paymentType  : cfg.paymentType   || window.paymentType    || '',
            referenceId  : cfg.referenceId   || window.reference_id   || '',
            referenceType: cfg.referenceType || window.reference_type || ''
        };
    }

    function openPayuModal() {
        var jq = window.jQuery || window.$;
        if (!jq) { console.error('PayU: jQuery not found.'); return; }
        var $el = jq('#payuModal');
        if (!$el.length) { console.warn('PayU: #payuModal not in DOM.'); return; }
        if (typeof $el.modal !== 'function') {
            console.error('PayU: Bootstrap modal not loaded before payu_payment.js.');
            return;
        }
        $el.modal({ backdrop: 'static', keyboard: false });
        $el.modal('show');
    }

    function closePayuModal() {
        var jq = window.jQuery || window.$;
        if (!jq) { return; }
        var $el = jq('#payuModal');
        if ($el.length && typeof $el.modal === 'function') { $el.modal('hide'); }
    }

    function safeParseJSON(raw) {
        if (!raw || (typeof raw === 'string' && raw.trim() === '')) { return null; }
        if (typeof raw === 'object') { return raw; }
        try { return JSON.parse(raw); }
        catch (e) { console.warn('PayU: bad JSON response.', raw); return null; }
    }

    /* ═══════════════════════════════════════════════════════════════════════
       INIT
    ═══════════════════════════════════════════════════════════════════════ */
    $(function () {
        var amount      = $('.col-md-12').find('input[name=recieved_amount]').val();
        var outStanding = $('.col-md-12').find('.outStanding').last().text();

        if (outStanding && outStanding !== 'undefined' && outStanding !== '') {
            amount = parseFloat(outStanding);
        }
        if (typeof amount === 'undefined' || amount === null || amount === '') { amount = 0; }
        globalPayuAmount = parseFloat(amount) || 0;
        //globalPayuAmount = 2;
        $('.amountFirstHalf').val(globalPayuAmount);

        // ── Run immediately on load to handle any pre-selected PayU values ──
        syncPayuState();

        autoCheckPayuPaymentOnLoad();
    });

    $(window).on('beforeunload', function () {
        if (pollingInterval) { clearInterval(pollingInterval); }
    });

    /* ═══════════════════════════════════════════════════════════════════════
       METHOD SELECT CHANGE
       HARD INTERCEPT: if PayU is already active in another row, immediately
       reset this dropdown and alert the user — they cannot pick PayU twice.
    ═══════════════════════════════════════════════════════════════════════ */
    $(document).on('change', '.payment_method', function () {
        
        var $this = $(this);

        if ($this.val() === 'PayU') {
            console.log('Payment method changed123:', $(this).val());
            // Check if another row already owns PayU
            var $existing = getActivePayuSelect();
            if ($existing && $existing[0] !== $this[0]) {
                // HARD BLOCK – reset this select and warn user
                $this.val('');
                alert('PayU is already selected in another payment row. Only one PayU payment is allowed at a time.');
                return;
            }

            // Safe to proceed
            activePayuRow = $this;
            lockPayuToRow($this);
            openPayuModal();
            resetPayUModal();

        } else {
            // Changing away from PayU — check if any row still has it
            if (!getActivePayuSelect()) {
                unlockPayuAllRows();
                activePayuRow = null;
            }
        }
    });

    /* ═══════════════════════════════════════════════════════════════════════
       MODAL CLOSE
    ═══════════════════════════════════════════════════════════════════════ */
    $(document).on('hidden.bs.modal', '#payuModal', function () {
        if (!getActivePayuSelect()) { unlockPayuAllRows(); }
        activePayuRow = null;
    });

    $(document).on('keydown', '#payuModal', function (e) {
        if (e.key === 'Enter' || e.keyCode === 13) { e.preventDefault(); return false; }
    });

    $(document).on('click', '#payuModal', function (e) { e.stopPropagation(); });

    /* ═══════════════════════════════════════════════════════════════════════
       RESET MODAL
    ═══════════════════════════════════════════════════════════════════════ */
    function resetPayUModal() {
        $('#payuModal .btn-close, #payuModal .close').remove();
        $('#payuStatusMessage').addClass('d-none').removeClass('alert-success alert-danger').text('');
        $('#payuOptions').show();
        $('#payuQrSection, #payuPhoneSection').hide();
        $('#qrImage').attr('src', '').hide();
        $('#qrLoadingIndicator').hide();
        $('.scan-pay').addClass('d-none');
        $('#payuPhone').val('');
        $('#payuQrBtn').prop('disabled', false);
    }

    /* ═══════════════════════════════════════════════════════════════════════
       WRITE TRANSACTION ID + AMOUNT INTO THE CORRECT ROW
    ═══════════════════════════════════════════════════════════════════════ */
    function setPayuTransactionId(bankRefNum, paidAmount) {
        var $container = null;
        if (activePayuRow) {
            $container = activePayuRow.closest('.addMorePaymentTr');
            if (!$container.length) { $container = activePayuRow.closest('.row'); }
        }
        if ($container && $container.length) {
            var $txn = $container.find('.transaxtion_id_payu, .transaxtion_id_payu_split');
            if ($txn.length) { $txn.val(bankRefNum).prop('readonly', true); }
            if (paidAmount && parseFloat(paidAmount) > 0) {
                var $amt = $container.find(
                    'input.amountFirstHalf, input.amountSecondHalf, input[name="payment[amount][]"]'
                ).first();
                if ($amt.length) { $amt.val(parseFloat(paidAmount)); }
            }
        } else {
            $('.transaxtion_id_payu').first().val(bankRefNum).prop('readonly', true);
        }
    }

    /* ═══════════════════════════════════════════════════════════════════════
       SUCCESS / ERROR DISPLAY
    ═══════════════════════════════════════════════════════════════════════ */
    function showPayuSuccessMessage() {
        $('#payuOptions, #payuQrSection, #payuPhoneSection').hide();
        $('#payuStatusMessage')
            .removeClass('d-none alert-danger').addClass('alert-success')
            .html('&#10003; Payment Successful').fadeIn();
    }

    function showPayuErrorMessage(msg) {
        $('#payuOptions, #payuQrSection, #payuPhoneSection').hide();
        $('#payuStatusMessage')
            .removeClass('d-none alert-success').addClass('alert-danger')
            .text('Payment Failed: ' + (msg || 'Unknown error')).fadeIn();
    }

    /* ═══════════════════════════════════════════════════════════════════════
       QR PAYMENT BUTTON
    ═══════════════════════════════════════════════════════════════════════ */
    $(document).on('click', '#payuQrBtn', function (e) {
        e.preventDefault();
        var c = getConfig(), amount = getCurrentPayuAmount();

        $('#payuOptions').hide();
        $('#payuQrSection').show();
        $('#payuQrBtn').prop('disabled', true);
        $('#qrLoadingIndicator').show();
        $('#qrImage').hide();

        $.ajax({
            url: getUrl('createQr'), type: 'POST', contentType: 'application/json',
            data: JSON.stringify({
                uuid: c.uhid, amount: amount, name: c.patientName, phone: c.patientPhone,
                branch: c.branch, payment: c.paymentType,
                referenceId: c.referenceId, referenceType: c.referenceType
            }),
            success: function (raw) {
                var res = safeParseJSON(raw);
                $('#qrLoadingIndicator').hide();
                if (res && res.status) {
                    $('.scan-pay').removeClass('d-none');
                    $('#qrImage').attr('src', res.url).show();
                    $('#transaction_id').val(res.transaction_id);
                    $('#payuModal .btn-close, #payuModal .close').remove();
                    $('#payu-loader').show();
                    setTimeout(function () { startPayUPolling(res.transaction_id); }, 50);
                } else {
                    alert((res && res.message) ? res.message : 'QR generation failed');
                    $('#payuQrBtn').prop('disabled', false);
                    $('#payuOptions').show(); $('#payuQrSection').hide();
                }
            },
            error: function () {
                $('#qrLoadingIndicator').hide();
                alert('Server error. Please try again.');
                $('#payuQrBtn').prop('disabled', false);
                $('#payuOptions').show(); $('#payuQrSection').hide();
            }
        });
    });

    /* ═══════════════════════════════════════════════════════════════════════
       PHONE BUTTON / WHATSAPP LINK
    ═══════════════════════════════════════════════════════════════════════ */
    $(document).on('click', '#payuPhoneBtn', function (e) {
        e.preventDefault();
        $('#payuOptions').hide(); $('#payuPhoneSection').show();
    });

    $(document).on('click', '#sendPayuLink', function (e) {
        e.preventDefault();
        //amount = getCurrentPayuAmount()
        var c = getConfig(), amount = getCurrentPayuAmount();

        var phone = $('#payuPhone').val().trim();
        var $btn = $(this).prop('disabled', true).text('Sending...');

        $.ajax({
            url: getUrl('whatsappLink'), type: 'POST', contentType: 'application/json',
            data: JSON.stringify({
                phone: phone, uuid: c.uhid, amount: amount, name: c.patientName,
                branch: c.branch, payment: c.paymentType,
                referenceId: c.referenceId, referenceType: c.referenceType
            }),
            success: function (raw) {
                var res = safeParseJSON(raw);
                if (res && res.status) {
                    alert('Payment link sent to ' + phone);
                    closePayuModal();
                    if (res.transaction_id) {
                        $('#transaction_id').val(res.transaction_id);
                        $('#payu-loader').show();
                        setTimeout(function () { startPayUPolling(res.transaction_id); }, 50);
                    }
                } else {
                    alert((res && res.message) ? res.message : 'Failed to send link');
                }
            },
            error: function () { alert('Server error. Please try again.'); },
            complete: function () { $btn.prop('disabled', false).text('Send Payment Link'); }
        });
    });

    /* ═══════════════════════════════════════════════════════════════════════
       POLLING – FULL (18 × 10s)
    ═══════════════════════════════════════════════════════════════════════ */
    function startPayUPolling(txnId) {
        var attempts = 0, maxAttempts = 18;
        pollingInterval = setInterval(function () {
            attempts++;
            var c = getConfig();
            $.ajax({
                url: getUrl('paymentStatus'), type: 'POST', contentType: 'application/json',
                data: JSON.stringify({
                    transactionId: txnId, uuid: c.uhid,
                    referenceId: c.referenceId, referenceType: c.referenceType
                }),
                success: function (raw) {
                    var res = safeParseJSON(raw);
                    if (!res) { return; }
                    if (res.payment_status === 'SUCCESS') {
                        clearInterval(pollingInterval);
                        setPayuTransactionId(res.bank_ref_num,
                            res.txnAmount || res.amount || res.net_amount_debit || null);
                        showPayuSuccessMessage();
                        $('#payu-loader').hide();
                        setTimeout(closePayuModal, 5000);
                        $("#check_payu_transaction").removeClass("d-block").addClass("d-none");
                    }
                    if (res.payment_status === 'FAILED') {
                        clearInterval(pollingInterval);
                        showPayuErrorMessage('Payment Failed');
                        $('#payu-loader').hide();
                    }
                    if (attempts >= maxAttempts) {
                        clearInterval(pollingInterval);
                        closePayuModal();
                        $('#payu-loader').hide();
                        $("#check_payu_transaction").removeClass("d-none").addClass("d-block");
                        alert('Payment verification timeout. Please refresh.');
                    }
                }
            });
        }, 10000);
    }

    /* ═══════════════════════════════════════════════════════════════════════
       POLLING – SINGLE CHECK
    ═══════════════════════════════════════════════════════════════════════ */
    function startPayUPollingchecktrans(txnId) {
        var attempts = 0, maxAttempts = 1;
        var poll = setInterval(function () {
            attempts++;
            var c = getConfig();
            $.ajax({
                url: getUrl('paymentStatus'), type: 'POST', contentType: 'application/json',
                data: JSON.stringify({
                    transactionId: txnId, uuid: c.uhid,
                    referenceId: c.referenceId, referenceType: c.referenceType
                }),
                success: function (raw) {
                    var res = safeParseJSON(raw);
                    if (!res) {
                        if (attempts >= maxAttempts) {
                            clearInterval(poll); closePayuModal(); $('#payu-loader').hide();
                            $("#check_payu_transaction").removeClass("d-none").addClass("d-block");
                        }
                        return;
                    }
                    if (res.payment_status === 'SUCCESS') {
                        clearInterval(poll);
                        setPayuTransactionId(res.bank_ref_num,
                            res.txnAmount || res.amount || res.net_amount_debit || null);
                        showPayuSuccessMessage();
                        $('#payu-loader').hide();
                        setTimeout(closePayuModal, 5000);
                        $("#check_payu_transaction").removeClass("d-block").addClass("d-none");
                    }
                    if (res.payment_status === 'FAILED') {
                        clearInterval(poll); showPayuErrorMessage('Payment Failed');
                        $('#payu-loader').hide();
                    }
                    if (attempts >= maxAttempts) {
                        clearInterval(poll); closePayuModal(); $('#payu-loader').hide();
                        $("#check_payu_transaction").removeClass("d-none").addClass("d-block");
                    }
                }
            });
        }, 100);
    }

    /* ═══════════════════════════════════════════════════════════════════════
       VERIFY PAYU – global, called by onclick="payuTransactionId(this)"
    ═══════════════════════════════════════════════════════════════════════ */
    window.payuTransactionId = function () {
        var txnId = $('#transaction_id').val();
        $('#payu-loader').show();
        if (txnId) {
            setTimeout(function () { startPayUPolling(txnId); }, 50);
        } else {
            payuTransactionId123();
        }
    };
    function payuTransactionId123() {
        var c = getConfig();
        if (!c.referenceId || !c.referenceType) { return; }
        $.ajax({
            url: getUrl('checkPayment'), type: 'POST',
            data: { reference_id: c.referenceId, reference_type: c.referenceType, uhid: c.uhid }
        })
        .done(function (raw) {
            var res = safeParseJSON(raw);
            if (!res || !(res.status && res.payment_status === 'success')) { return; }
            var $mode   = $('.order_payment_mode').first();
            var $method = $mode.closest('.row').find('.order_payment_method');
            $mode.val('online').trigger('change');
            //$method.val('PayU').trigger('change');
            $method.val('PayU');
            $('#payu-loader').show();
            setTimeout(function () { startPayUPollingchecktrans(res.transaction_id); }, 50);
        })
        .fail(function (xhr, s, e) { console.error('PayU check failed', s, e); });
    }

    /* ═══════════════════════════════════════════════════════════════════════
       AUTO CHECK ON PAGE LOAD
    ═══════════════════════════════════════════════════════════════════════ */
    function autoCheckPayuPaymentOnLoad() {
        var c = getConfig();
        if (!c.referenceId || c.referenceId === 'undefined' ||
            !c.referenceType || c.referenceType === 'undefined') { return; }

        $.ajax({
            url: getUrl('checkPayment'), type: 'POST',
            data: { reference_id: c.referenceId, reference_type: c.referenceType, uhid: c.uhid }
        })
        .done(function (raw) {
            var res = safeParseJSON(raw);
            if (!res || !(res.status && res.payment_status === 'success')) { return; }
            var $mode   = $('.order_payment_mode').first();
            var $method = $mode.closest('.row').find('.order_payment_method');
            $mode.val('online').trigger('change');
            $method.val('PayU');
            $("#check_payu_transaction").removeClass("d-none").addClass("d-block");
            $('#payu-loader').show();
            setTimeout(function () { startPayUPollingchecktrans(res.transaction_id); }, 50);
        })
        .fail(function (xhr, s, e) {
            console.error('PayU auto-check failed | status:', s, '| HTTP:', xhr.status);
        });
    }

}(jQuery));
