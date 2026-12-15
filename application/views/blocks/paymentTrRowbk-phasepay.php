<td colspan="8" class="add-colspan">
    <h6 class="mt-2">Payment Information</h6>
    <div class="row">
        <div class="col-md-3">
            <label>Mode <span class='text-danger'>*</span></label>
            <select name="payment[payment_mode][]"  id="order_payment_mode_<?php echo $layout; ?>"  class="form-control required order_payment_mode">
                <option value="">--Select--</option>
                <option value="online">Online</option>
                <option value="offline">Offline(Cash)</option>
            </select>
        </div>
        <div class="col-md-3">
            <label>Method</label>
            <select name="payment[payment_method][]"  id="payment_method_<?php echo $layout; ?>"  data-layout="<?php echo $layout; ?>"  class="form-control payment_method required order_payment_method">
                <option value="">--Select--</option>
                <option value="Paytm">Paytm</option>
                <?php if($machine_count > 0) { ?>
                    <option value="razarpay_pos_mancine">Razarpay Pos Machine</option> 
                <?php } ?>
                <option value="Google Pay">Google Pay</option>
                <option value="PayU">PayU</option>
                <option value="Phone Pay">Phone Pay</option>
                <option value="Netbanking">Netbanking </option>
                <option value="Bank Transfer">Bank Transfer</option>
                <option value="Debit cards">Debit cards</option>
                <option value="Credit Cards">Credit Cards</option>
                <option value="Save In">Savein</option>
                <option value="CarePay">CarePay</option>
                <option value="Other">Other/Cash</option>
            </select>
        </div>
        <div class="col-md-3">
            <label>Transaction ID<button
  type="button"
  id="check_payu_transaction"
  class="btn btn-warning px-3 py-2 d-none"
  onclick="payuTransactionId(this)">
  Verify PayU Payment
</button></label>
            <input type="text" name="payment[transaction_id][]"  id="transaction_id_<?php echo $layout; ?>"  value="" class="form-control transaxtion_id_payu">
        </div>
        <div class="col-md-3">
            <label>Amount <span class='text-danger'>*</span></label>
            <input type="text" name="payment[amount][]"  id="amount_<?php echo $layout; ?>"  value="" class="form-control required amountFirstHalf">
        </div>
        <div class="col-md-3">
            <label>Transaction Date <span class='text-danger'>*</span></label>
            <div class="d-flex orderCalanderIcon position-relative">
                <?php $orderPermissionDate = orderDateChangePermission()['date']??''; ?>
                <input type="text" name="payment[transaction_date][]" value="<?= date('d-m-Y')  ?>" class="form-control <?= orderDateChangePermission()['status']??'' == 'true' ?'datepickersPermissionMedicine': ''  ?>  required" id="transation_date_<?php echo $layout; ?>" readonly>
                <i class="fa fa-calendar" style="position: absolute; right: 8px; font-size: 16px; top: 6px;"></i>
            </div>
        </div>
        <div class="col-md-3">
            <label>Order Date <span class='text-danger'>*</span></label>
            <div class="d-flex orderCalanderIcon position-relative">
                   <input type="text" name="payment[order_date][]" value="<?= date('d-m-Y')  ?>" class="form-control  
                    <?= orderDateChangePermission()['status']??'' == 'true' ?'datepickersPermissionMedicine': ''  ?>
                    required" id="order_date_<?php echo $layout; ?>" readonly >
                   <i class="fa fa-calendar" style="position: absolute; right: 8px; font-size: 16px; top: 6px;"></i>
               </div>
        </div>
        <div class="col-md-3">
            <label>Remark <?php ($discount['status']??'' == 'approved') && print("<span class='text-danger'>*</span>") ?></label>
            <input type="text" name="payment[payment_remark][]" value="<?= $discount['remark']??'' ?>" class="form-control <?php ($discount['status']??'' == 'approved') && print("required") ?>" id="payment_remark_<?php echo $layout; ?>"  >
        </div>
        <div class="col-md-3">
            <div style="display: flex; justify-content: center; align-items: end; height: 100%;">
                <button class="w-100 btn btn-success addMorePaymentMedicine text-light" data-layout="<?php echo $layout; ?>" type="button">Add More <i class="fa fa-solid fa-plus text-light"></i></button>
            </div>
        </div>
    </div>
    <div class="addMorePaymentTr row d-none mt-10" id="addMorePaymentTr_<?php echo $layout; ?>">
        <div class="col-md-3">
            <label>Mode <span class='text-danger'>*</span></label>
            <select name="payment[payment_mode][]"  id="order_payment_mode_<?php echo $layout; ?>"  class="form-control">
                <option value="">--Select--</option>
                <option value="online">Online</option>
                <option value="offline">Offline(Cash)</option>
            </select>
        </div>
        <div class="col-md-3">
            <label>Method</label>
            <select name="payment[payment_method][]"  id="payment_method_1_<?php echo $layout; ?>" class="form-control">
                <option value="">--Select--</option>
                <option value="Paytm">Paytm</option>
                <option value="Google Pay">Google Pay</option>
                <option value="Phone Pay">Phone Pay</option>
                <option value="Netbanking">Netbanking </option>
                <option value="Bank Transfer">Bank Transfer</option>
                <option value="Debit cards">Debit cards</option>
                <option value="Credit Cards">Credit Cards</option>
                <option value="Save In">Savein</option>
                <option value="CarePay">CarePay</option>
                <option value="Other">Other/Cash</option>
            </select>
        </div>
        <div class="col-md-3">
            <label>Amount <span class='text-danger'>*</span></label>
            <input type="text" name="payment[amount][]"  id="amount_1_<?php echo $layout; ?>"  value="" class="form-control amountSecondHalf">
        </div>
        <div class="col-md-3">
            <div style="display: flex; justify-content: center; align-items: end; height: 100%;">
                <button class="btn btn-danger deleteAddRow text-light w-100" data-layout="<?php echo $layout; ?>" type="button">Delete <i class="fa fa-solid fa-trash text-light"></i></button>
            </div>
        </div>
    </div>
    <div class="row">
    <div class="col-md-6 mt-20 mb-3 d-none" id="upload_receipt_<?php echo $layout; ?>"><label for="upload_receipt">Upload Payment Receipt (Optional) </label><input type="file" name="upload_receipt"  class="form-control" /></div>

        <div class="col-md-12" id="orderbtn_<?php echo $layout; ?>" class="orderbtn">
            <div class="grid" style="margin-top: 1rem;">
                <input type='button' name='confirmOrder' data-layout="<?php echo $layout; ?>" id="confirm_order_popup_<?php echo $layout; ?>" class="btn btn-info text-light printWithConfirm" value='Confirm Order' /> 
                <input style='display: none' type="submit" name="pushOrder" data-layout="<?php echo $layout; ?>" class="btn btn-info text-light printWithConfirm" value="Print Invoice & Push Order" id="create_invoice_link_<?php echo $layout; ?>">
            </div>
        </div>

        <div class="col-md-12" id="Razarpaybtn_<?php echo $layout; ?>" class="Razarpaybtn">
                <div class="float-left" style="margin-top: 1rem;">
                    <input type='button' name='confirmOrder' data-layout="<?php echo $layout; ?>" id="confirm_order_popup_<?php echo $layout; ?>" class="btn btn-info text-light printWithConfirm" value='Confirm Order' /> 
                    <input style='display: none' type='button' id="pushOrder_<?php echo $layout; ?>" data-layout="<?php echo $layout; ?>" class="btn btn-info text-light printWithConfirm razorpayAncher pushOrder" value='Print Invoice & Push Order' />
                </div>
            </div>
    </div>

    

    <?php 
    if (isset($payment_receipt) && $payment_receipt) { 
        $payment = json_decode($payment_receipt,true);
        if($payment && $payment['payment_type'] == 'non_medicine_order_fee' && $layout == 'non_product_medicine' && $payment['payment_status'] != 'complete'){
        ?>
        <div class="row mt-3">
            <div class="col-md-12">
                <h6 class="mt-2">Failed Payment</h6>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Patient Uhid</th>
                            <th>Amount</th>
                            <th>Patient Type</th>
                            <th>Payment Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

                    <?php 
                        $p2pRequestId   = $payment['payload']['p2pRequestId'];
                        $this->CI->load->model('Razarpay_pos_machine_model');
                        $paymentHistory = $this->CI->Razarpay_pos_machine_model->get_payment($p2pRequestId);
                        $payment_status = $payment['payload']['abstractPaymentStatus'];

                    ?>

                    <tr>
                        <td><?php echo htmlspecialchars($paymentHistory->patient_uhid); ?></td>
                        <td><?php echo htmlspecialchars($paymentHistory->amount); ?></td>
                        <td><?php echo isset($paymentHistory->patient_type) ? strtoupper(htmlspecialchars($paymentHistory->patient_type)) : 'N/A'; ?></td>
                        <td><?php echo htmlspecialchars($payment_status ? $payment_status : $paymentHistory->payment_status); ?></td>
                        <td>
                            <?php 
                              if($payment_status == 'SUCCESS'){
                                ?>
                                    <a href="javascript:;" class="btn btn-warning addpaymenttoorder-btn" data-razarpay_receipt="<?php echo htmlspecialchars(json_encode($payment['payload']), ENT_QUOTES, 'UTF-8'); ?>"  data-transaction_id="<?php echo $payment['payload']['txnId']?>" data-amount="<?php echo htmlspecialchars($paymentHistory->amount); ?>" data-layout="<?php echo $layout; ?>">Add payment to order</a>
                                    <?php
                              }else{

                                if($paymentHistory->payment_status == 'FAILED' || $paymentHistory->payment_status == 'PROCESSING'){?>
                                    <a href="javascript:;" class="btn btn-warning retry-button" data-amount="<?php echo htmlspecialchars($paymentHistory->amount); ?>" data-layout="<?php echo $layout; ?>">Retry Payment</a>
                                    <?php
                                }
                              }
                           
                            ?>
                        </td>
                    </tr>
                       
                    </tbody>
                </table>
            </div>
        </div>
    <?php } else if($payment &&  $payment['payment_type'] == 'medicine_order_fee' && $layout == 'product_medicine' && $payment['payment_status'] != 'complete'){
        ?>
        <div class="row mt-3">
            <div class="col-md-12">
                <h6 class="mt-2">Failed Payment</h6>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Patient Uhid</th>
                            <th>Amount</th>
                            <th>Patient Type</th>
                            <th>Payment Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

                    <?php 
                        $p2pRequestId   = $payment['payload']['p2pRequestId'];
                        $this->CI->load->model('Razarpay_pos_machine_model');
                        $paymentHistory = $this->CI->Razarpay_pos_machine_model->get_payment($p2pRequestId);
                        $payment_status = $payment['payload']['abstractPaymentStatus'];

                    ?>

                    <tr>
                        <td><?php echo htmlspecialchars($paymentHistory->patient_uhid); ?></td>
                        <td><?php echo htmlspecialchars($paymentHistory->amount); ?></td>
                        <td><?php echo isset($paymentHistory->patient_type) ? strtoupper(htmlspecialchars($paymentHistory->patient_type)) : 'N/A'; ?></td>
                        <td><?php echo htmlspecialchars($payment_status ? $payment_status : $paymentHistory->payment_status); ?></td>
                        <td>
                            <?php 
                              if($payment_status == 'SUCCESS'){
                                ?>
                                    <a href="javascript:;" class="btn btn-warning addpaymenttoorder-btn" data-razarpay_receipt="<?php echo htmlspecialchars(json_encode($payment['payload']), ENT_QUOTES, 'UTF-8'); ?>"  data-transaction_id="<?php echo $payment['payload']['txnId']?>" data-amount="<?php echo htmlspecialchars($paymentHistory->amount); ?>" data-layout="<?php echo $layout; ?>">Add payment to order</a>
                                    <?php
                              }else{

                                if($paymentHistory->payment_status == 'FAILED' || $paymentHistory->payment_status == 'PROCESSING'){?>
                                    <a href="javascript:;" class="btn btn-warning retry-button" data-amount="<?php echo htmlspecialchars($paymentHistory->amount); ?>" data-layout="<?php echo $layout; ?>">Retry Payment</a>
                                    <?php
                                }
                              }
                           
                            ?>
                        </td>
                    </tr>
                       
                    </tbody>
                </table>
            </div>
        </div>
    <?php } else if($payment && $payment['payment_type'] == 'service_order_fee' && $layout == 'patientServices' && $payment['payment_status'] != 'complete'){
        ?>
        <div class="row mt-3">
            <div class="col-md-12">
                <h6 class="mt-2">Failed Payment</h6>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Patient Uhid</th>
                            <th>Amount</th>
                            <th>Patient Type</th>
                            <th>Payment Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

                    <?php 
                        $p2pRequestId   = $payment['payload']['p2pRequestId'];
                        $this->CI->load->model('Razarpay_pos_machine_model');
                        $paymentHistory = $this->CI->Razarpay_pos_machine_model->get_payment($p2pRequestId);
                        $payment_status = $payment['payload']['abstractPaymentStatus'];

                    ?>

                    <tr>
                        <td><?php echo htmlspecialchars($paymentHistory->patient_uhid); ?></td>
                        <td><?php echo htmlspecialchars($paymentHistory->amount); ?></td>
                        <td><?php echo isset($paymentHistory->patient_type) ? strtoupper(htmlspecialchars($paymentHistory->patient_type)) : 'N/A'; ?></td>
                        <td><?php echo htmlspecialchars($payment_status ? $payment_status : $paymentHistory->payment_status); ?></td>
                        <td>
                            <?php 
                              if($payment_status == 'SUCCESS'){
                                ?>
                                    <a href="javascript:;" class="btn btn-warning addpaymenttoorder-btn" data-razarpay_receipt="<?php echo htmlspecialchars(json_encode($payment['payload']), ENT_QUOTES, 'UTF-8'); ?>"  data-transaction_id="<?php echo $payment['payload']['txnId']?>" data-amount="<?php echo htmlspecialchars($paymentHistory->amount); ?>" data-layout="<?php echo $layout; ?>">Add payment to order</a>
                                    <?php
                              }else{

                                if($paymentHistory->payment_status == 'FAILED' || $paymentHistory->payment_status == 'PROCESSING'){?>
                                    <a href="javascript:;" class="btn btn-warning retry-button" data-amount="<?php echo htmlspecialchars($paymentHistory->amount); ?>" data-layout="<?php echo $layout; ?>">Retry Payment</a>
                                    <?php
                                }
                              }
                           
                            ?>
                        </td>
                    </tr>
                       
                    </tbody>
                </table>
            </div>
        </div>
    <?php } 


} ?>


    <input type="hidden" id="payment_payload_<?php echo $layout; ?>" name="payment_payload" value=""  />
    <input type="hidden" name="layout" value="<?php echo $layout; ?>" />


<div id="countdownModal_<?php echo $layout; ?>" class="modal fade countdownModal" tabindex="-1" role="dialog" aria-labelledby="countdownModal" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Payment Status</h4>
            </div>
            <div class="modal-body">
                <p>Payment is in process. Following is the time <span id="countdownTimer_<?php echo $layout; ?>" class="countdownTimer" >2:50 min</span>   remaining to complete.</p>
                <div class="progress">
                <div
                    id="progressBar_<?php echo $layout; ?>"
                    class="progress-bar progress-bar-success progressBar"
                    role="progressbar"
                    style="width: 0%;">
                </div>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
#Razarpaybtn_<?php echo $layout; ?>{display:none}
</style>
<div id="payu-loader" style="
    display:none;
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.4);
    z-index:1040;
    text-align:center;
    pointer-events:none;
">
    <div style="
        margin-top:20%;
        color:#fff;
        font-size:15px;
    ">
        Payment is in progress. Please wait—do not refresh the page...
    </div>
</div>
<!--JQuery-->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        let globalPayuAmount = 0;
        $(document).ready(function(){
            let amount = $('.col-md-12').find('input[name=recieved_amount]').val();
            let outStanding = $('.col-md-12').find('.outStanding').last().text()
            if(outStanding !== 'undefined' && outStanding !== '' ){
                amount = parseFloat(outStanding);
            }
            if(typeof amount == 'undefined' || amount == null){
                amount = 0;
            }
            globalPayuAmount = amount;
            $('.amountFirstHalf').val(amount);
        })
       $(document).on('click', '.addMorePaymentMedicine', function() {
            // let recieved_amount = $('input[name=recieved_amount]').val();
            // if(typeof recieved_amount == 'undefined' || recieved_amount == null){
            //     recieved_amount = 0;
            // }
            // if($('.amountFirstHalf').val() >= recieved_amount ){
            //     Swal.fire(`Your amount must be less than ${recieved_amount} to add.`);
            //     return false;
            // }
            var layout_id = $(this).attr('data-layout');
            let selector = $("#addMorePaymentTr_" + layout_id); 
            $(selector).removeClass('d-none'); 
            $(selector).find('select').addClass('required');
            $(selector).find('input').addClass('required');
        });

        $(document).on('click', '.deleteAddRow', function() {
            var layout_id = $(this).attr('data-layout'); 
            let selector = $("#addMorePaymentTr_" + layout_id); 
            $(selector).addClass('d-none'); 
            $(selector).find('select, input').removeClass('required');
            $(selector).find('select, input').css({ border: '1px solid #ced4da' });
        });

        $('input[name="pushOrder"]').click(function(e) {
            e.preventDefault(); 
            let isRequired = false;
            $('.required').each(function(index, value) {
                let tagName = $(value).prop('tagName').toLowerCase();
                $(value).css({ border: '1px solid #ced4da' });
                if (tagName === 'input') {
                    if ($(value).val().trim() === '') {
                        isRequired = true;
                        $(value).css({ border: '1px solid red' });
                    }
                } else if (tagName === 'select') {
                    if ($(value).find('option:selected').val() === '') {
                        isRequired = true;
                        $(value).css({ border: '1px solid red' });
                    }
                }
            });
            if(isRequired){
                return false;
            }
            $('input, select').css({ border: '1px solid #ced4da' });
            var layout_id = $(this).attr('data-layout');
            if(layout_id == 'product_medicine'){
                $("#medicineForm").trigger('submit');
            }else if(layout_id == 'non_product_medicine'){
                $("#nonmedicineForm").trigger('submit');  
            }else if(layout_id == 'patientServices'){
                $("#medicineForm").trigger('submit');
            }else if(layout_id == 'serviceFormClinic'){
                $("#serviceFormClinic").trigger('submit');
            }

            setTimeout(function() {
                location.reload(); 
            }, 2000);
        });
    </script>
</td>
<div class="modal fade" id="payuModal" tabindex="-1">
   <div class="modal-dialog modal-md">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title">PayU Payment</h5>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
         </div>
         <div class="modal-body text-center">
             <div id="payuStatusMessage" class="alert alert-success d-none" role="alert">
                <span class="success-icon">✅</span>
                <span class="success-text">Payment Successful</span>
            </div>
           
            <div id="payuOptions">
               <button type="button" class="btn btn-primary mb-2" id="payuQrBtn">
               Pay via QR
               </button>
               <button type="button" class="btn btn-success mb-2" id="payuPhoneBtn">
               Pay via Phone Number
               </button> 
            </div>
            <!-- QR Section -->
            <div id="payuQrSection" style="display:none;">
                <div id="qrLoadingIndicator" style="display: none; text-align: center; padding: 20px;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <p class="mt-2">Generating QR Code...</p>
                </div> 
               <div class="scan-pay d-none"> 
                    <h6>Scan QR to Pay</h6>
                </div>
               <!-- <img src="PAYU_QR_IMAGE_URL" width="200"> -->
               <img id="qrImage" width="220">
               <input type="hidden" id="transaction_id" name="transaction_id">
            </div>
            <!-- Phone Section -->
            <div id="payuPhoneSection" style="display:none;">
               <h6>Enter Phone Number</h6>
               <input type="text" id="payuPhone" class="form-control mb-2" placeholder="Enter Mobile Number"  oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="10">
               <button type="button" class="btn btn-success" id="sendPayuLink">
               Send Payment Link
               </button>
            </div>
         </div>
      </div>
   </div>
</div>
<script>
 $('#payuModal').on('keydown', function(e) {
        if (e.key === 'Enter' || e.keyCode === 13) {
            e.preventDefault();
            return false;
        }
    });
   $(document).on('change', '.payment_method', function () {
    if ($(this).val() === 'PayU') {
        $('#payuModal').modal({
            backdrop: 'static',
            keyboard: false
        });
        $('#payuModal').modal('show');
        resetPayUModal();
    }
});
// $('#payuModal').on('show.bs.modal', function () {
//     $('#payuOptions').show();
//     $('#payuQrSection, #payuPhoneSection').hide();
// });
function resetPayUModal() {
    $('#payuModal .btn-close, #payuModal .close').remove();
    $('#payuStatusMessage').addClass('d-none').text('');
    $('#payuOptions').show();
    $('#payuQrSection, #payuPhoneSection').hide();
}
$('#payuQrBtn').on('click', function (e) {
    e.preventDefault();

    // UI changes
    $('#payuOptions').hide();
    $('#payuQrSection').show();

    // Disable button to avoid duplicate clicks
    $('#payuQrBtn').prop('disabled', true);

    // Show loading indicator
    $('#qrLoadingIndicator').show();
    $('#qrImage').hide(); // Hide QR image initially

    $.ajax({
        url: "<?php echo base_url('V1/createdbqrpayupayment'); ?>",
        type: 'POST',
        contentType: 'application/json',
        data: JSON.stringify({
            uuid: UHID,
           // amount:1,
            amount: globalPayuAmount, // test amount
           // amount: payableAmount,
            name: patientName,
            phone: patientPhone,
            branch: branch,
            payment: paymentType,
            referenceId: reference_id,
            referenceType: reference_type
        }),
        success: function (res) {
            // Hide loading indicator
            $('#qrLoadingIndicator').hide();

            if (res.status) {
                $('.scan-pay').removeClass('d-none');
                // Set QR Image and show it
                $('#qrImage').attr('src', res.url).show();

                // Store transaction ID
                $('#transaction_id').val(res.transaction_id);
                $('#payuModal .btn-close, #payuModal .close').remove();
                $('#payu-loader').show();

                // Let browser render loader before heavy work
                setTimeout(function () {
                // Start polling
                startPayUPolling(res.transaction_id);
                }, 50);

            } else {
                alert(res.message || 'QR generation failed');
                $('#payuQrBtn').prop('disabled', false);
                $('#payuOptions').show();
                $('#payuQrSection').hide();
            }
        },
        error: function () {
            // Hide loading indicator on error
            $('#qrLoadingIndicator').hide();
            
            alert('Server error. Please try again.');
            $('#payuQrBtn').prop('disabled', false);
            $('#payuOptions').show();
            $('#payuQrSection').hide();
        }
    });
});


$('#payuPhoneBtn').on('click', function (e) {
    e.preventDefault();
    //$('#payuPhoneBtn').on('click', function () {
    $('#payuOptions').hide();
    $('#payuPhoneSection').show();
});
/*
$('#sendPayuLink').on('click', function () {
    let phone = $('#payuPhone').val();
    if (phone === '' || phone.length !== 10) {
        alert('Please enter a valid phone number');
        return;
    }

    // AJAX call to send PayU payment link
    $.ajax({
        url: 'send_payu_payment_link',
        type: 'POST',
        data: { phone: phone },
        success: function (response) {
            alert('Payment link sent successfully');
            $('#payuModal').modal('hide');
        }
    });
});*/
$('#sendPayuLink').on('click', function (e) {
    e.preventDefault();
    
    let phone = $('#payuPhone').val().trim();
    
    // Validate phone number (assuming Indian format)
   /* if (phone === '' || phone.length !== 10 || !/^\d{10}$/.test(phone)) {
        alert('Please enter a valid 10-digit phone number');
        return;
    }*/
    
    // Disable button to prevent multiple clicks
    $(this).prop('disabled', true).text('Sending...');
    // Send payment link via WhatsApp
    $.ajax({
        url: "<?php echo base_url('V1/send_payu_whatsapp_link'); ?>",
        type: 'POST',
        contentType: 'application/json',
        data: JSON.stringify({
            phone: phone,
            uuid: UHID,
            amount: globalPayuAmount,
            name: patientName,
            branch: branch,
            payment: paymentType,
            referenceId: reference_id,
            referenceType: reference_type
        }),
        success: function (response) {
            if (response.status) {
                alert('Payment link sent successfully to ' + phone);
                $('#payuModal').modal('hide');
                
                // Store transaction ID for polling
                if (response.transaction_id) {
                    $('#transaction_id').val(response.transaction_id);
                    // Start polling for payment status
                    
                    $('#payu-loader').show();

                // Let browser render loader before heavy work
                    setTimeout(function () {
                    startPayUPolling(response.transaction_id);
                    }, 50);
                }
            } else {
                alert(response.message || 'Failed to send payment link');
            }
        },
        error: function () {
            alert('Server error. Please try again.');
        },
        complete: function () {
            // Re-enable button
            $('#sendPayuLink').prop('disabled', false).text('Send Payment Link');
        }
    });
});
$('#payuModal').on('click', function (e) {
    e.stopPropagation();
});
</script>
<script>
    function showPayuSuccessMessage() {
    // Hide all sections
    $('#payuOptions, #payuQrSection, #payuPhoneSection').hide();

    // Show success message
    $('#payuStatusMessage')
        .removeClass('d-none alert-danger')
        .addClass('alert-success')
        .text('✅ Payment Successful')
        .fadeIn();

    // Auto close modal after 3 seconds (optional)
    setTimeout(function () {
    //    $('#payuModal').modal('hide');
    }, 3000);
}

function showPayuErrorMessage(msg = 'Payment Failed') {
    $('#payuOptions, #payuQrSection, #payuPhoneSection').hide();

    $('#payuStatusMessage')
        .removeClass('d-none alert-success')
        .addClass('alert-danger')
        .text('❌ ' + msg)
        .fadeIn();
}

    function startPayUPolling(txnId) {
    let attempts = 0;
    let maxAttempts = 18; // 3 minutes
    let poll = setInterval(function () {
        attempts++;

        $.ajax({
            url: "<?php echo base_url('V1/payu_qr_payment_status'); ?>",
            type: "POST",
            contentType: "application/json",
            data: JSON.stringify({ transactionId: txnId  ,uuid: UHID,referenceId: reference_id,referenceType: reference_type}),
            success: function (res) {

                if (res.payment_status === 'SUCCESS') {
                    clearInterval(poll);
                     //$('.transaxtion_id_payu').val(txnId);
                     $('.transaxtion_id_payu').val(res.bank_ref_num).prop('readonly', true);
                    // Hide all PayU related sections at once
                    //$('#payuOptions, #payuQrSection, #payuPhoneSection').addClass('d-none');
                    // Close modal safely
                    // $('#payuModal').modal('hide'); 
                    //alert('Payment Successful');
                     showPayuSuccessMessage();
                     $('#payu-loader').hide();
                     setTimeout(() => {
                        $('#payuModal').modal('hide');
                    }, 5000);
                    if ($("#check_payu_transaction").hasClass("d-block")) {
                        $("#check_payu_transaction")
                            .removeClass("d-block")
                            .addClass("d-none");
                    }
                }
                //FAILED
                if (res.payment_status === 'FAILED') {
                    clearInterval(poll);
                    showPayuErrorMessage(msg = 'Payment Failed')
                }
                if (attempts >= maxAttempts) {
                    clearInterval(poll);
                    $('.order_payment_mode').each(function () {
                        const $mode   = $(this);
                        const $row    = $mode.closest('.row');
                        const $method = $row.find('.order_payment_method');
                        const $txn    = $row.find('.transaxtion_id_payu');
                    // lockAndSubmit($mode, 'online');
                  //      $mode.val('');    
                    // lockAndSubmit($method, 'PayU');
                    //    $method.val('');
                        
                    });
                    $('#payuModal').modal('hide');
                    $('#payu-loader').hide();
                    $("#check_payu_transaction").removeClass("d-none").addClass("d-block");
                    alert('Payment verification timeout. Please refresh.');
                }
            }
        });
    }, 10000);
}
function startPayUPollingchecktrans(txnId) {
        let attempts = 0;
        let maxAttempts = 1; 
        let poll = setInterval(function () {
            attempts++;
    
            $.ajax({
                url: "<?php echo base_url('V1/payu_qr_payment_status'); ?>",
                type: "POST",
                contentType: "application/json",
                data: JSON.stringify({ transactionId: txnId  ,uuid: UHID,referenceId: reference_id,referenceType: reference_type}),
                success: function (res) {
    
                    if (res.payment_status === 'SUCCESS') {
                        clearInterval(poll);
                         //$('.transaxtion_id_payu').val(txnId);
                         $('.transaxtion_id_payu').val(res.bank_ref_num).prop('readonly', true);
                        // Hide all PayU related sections at once
                        //$('#payuOptions, #payuQrSection, #payuPhoneSection').addClass('d-none');
                        // Close modal safely
                        // $('#payuModal').modal('hide'); 
                        //alert('Payment Successful');
                         showPayuSuccessMessage();
                         $('#payu-loader').hide();
                         setTimeout(() => {
                            $('#payuModal').modal('hide');
                        }, 5000);
                        if ($("#check_payu_transaction").hasClass("d-block")) {
                            $("#check_payu_transaction")
                                .removeClass("d-block")
                                .addClass("d-none");
                        }
                    }
                    //FAILED
                    if (res.payment_status === 'FAILED') {
                        clearInterval(poll);
                        showPayuErrorMessage(msg = 'Payment Failed')
                    }
                    if (attempts >= maxAttempts) {
                        clearInterval(poll);
                        $('.order_payment_mode').each(function () {
                            const $mode   = $(this);
                            const $row    = $mode.closest('.row');
                            const $method = $row.find('.order_payment_method');
                            const $txn    = $row.find('.transaxtion_id_payu');
                        
                        });
                        $('#payuModal').modal('hide');
                        $('#payu-loader').hide();
                        $("#check_payu_transaction").removeClass("d-none").addClass("d-block");
                        //alert('Payment verification timeout. Please refresh.');
                    }
                }
            });
        }, 100);
    }
$(window).on('beforeunload', function () {
    clearInterval(poll);
});
function payuTransactionId(){
    
    const transactionId = $('#transaction_id').val();
     $('#payu-loader').show();
       if (transactionId) {
         // Let browser render loader before heavy work
           setTimeout(function () {
                startPayUPolling(transactionId);
           }, 50);
           return
       }else{
           payuTransactionId123(); 
       }
    
}
function payuTransactionId123(){
        const refId   = window.reference_id ?? '';
        const refType = window.reference_type ?? '';
        const uhid    = window.UHID ?? '';
    
        if (!refId || !refType) return;
    
        $.ajax({
            url: "<?php echo base_url('V1/checkPayuPayment'); ?>",
            type: "POST",
            dataType: "json",
            data: {
                reference_id: refId,
                reference_type: refType,
                uhid: uhid
            }
        })
        .done(function (res) {
            if (!(res.status && res.payment_status === 'success')) return;
            // Loop through all payment rows
            $('.order_payment_mode').each(function () {
    
                const $mode   = $(this);
                const $row    = $mode.closest('.row');
                const $method = $row.find('.order_payment_method');
                const $txn    = $row.find('.transaxtion_id_payu');
                $mode.val('online').trigger('change');    
                $method.val('PayU').trigger('change');
                 $('#payu-loader').show();
                    // Let browser render loader before heavy work
                    setTimeout(function () {
                          startPayUPollingchecktrans(res.transaction_id);
                    }, 50); 
                
            });
        })
        .fail(function () {
            console.error('PayU payment check failed');
        });
}
$(function () {

    const refId   = window.reference_id ?? '';
    const refType = window.reference_type ?? '';
    const uhid    = window.UHID ?? '';

    if (!refId || !refType) return;
    $.ajax({
        url: "<?php echo base_url('V1/checkPayuPayment'); ?>",
        type: "POST",
        dataType: "json",
        data: {
            reference_id: refId,
            reference_type: refType,
            uhid: uhid
        }
    })
    //add some delay to let loader show before processing
    .done(function (res) {

        if (!(res.status && res.payment_status === 'success')) return;

        // Loop through all payment rows
        $('.order_payment_mode').each(function () {

            const $mode   = $(this);
            const $row    = $mode.closest('.row');
            const $method = $row.find('.order_payment_method');
            const $txn    = $row.find('.transaxtion_id_payu');
           // lockAndSubmit($mode, 'online');
            $mode.val('online').trigger('change');    
           // lockAndSubmit($method, 'PayU');
            $method.val('PayU').trigger('change');
            $("#check_payu_transaction").removeClass("d-none").addClass("d-block");
            // $('#payu-loader').show();
            // Let browser render loader before heavy work
            // setTimeout(function () {
            //       startPayUPolling(res.transaction_id);
            // }, 50); 
            
        });
    })
    .fail(function () {
        console.error('PayU payment check failed');
    });
});
//$(document).ready(function () {
$(function () {

    const refId   = window.reference_id ?? '';
    const refType = window.reference_type ?? '';
    const uhid    = window.UHID ?? '';

    if (!refId || !refType) return;

    
    $.ajax({
        url: "<?php echo base_url('V1/checkPayuPayment'); ?>",
        type: "POST",
        dataType: "json",
        data: {
            reference_id: refId,
            reference_type: refType,
            uhid: uhid
        }
    })
    .done(function (res) {

        if (!(res.status && res.payment_status === 'success')) return;

        // Loop through all payment rows
        $('.order_payment_mode').each(function () {

            const $mode   = $(this);
            const $row    = $mode.closest('.row');
            const $method = $row.find('.order_payment_method');
            const $txn    = $row.find('.transaxtion_id_payu');

            
           // lockAndSubmit($mode, 'online');
            $mode.val('online').trigger('change');    
            
           // lockAndSubmit($method, 'PayU');
            $method.val('PayU').trigger('change');
            
            $('#payu-loader').show();

                // Let browser render loader before heavy work
                setTimeout(function () {
                      startPayUPollingchecktrans(res.transaction_id);
                }, 50);       
            //$txn
             //   .val(res.transaction_id)
            //    .prop('readonly', true);
             //   }, 50);    
        });
    })
    .fail(function () {
        console.error('PayU payment check failed');
    });

   

});
</script>
