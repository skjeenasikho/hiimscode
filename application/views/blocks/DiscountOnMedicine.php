<!-- Modal DELETE CONFIRM START -->

<div class="modal-dialog modal-confirm" style="width: 480px;">
    <div class="modal-content">
        <?php
        $firstSegment  = segment(1);
        $secondSegment = segment(2);
        echo form_open_multipart("{$firstSegment}/Discount_approval/add_patient_discount?pageType={$secondSegment}&location={$firstSegment}", array("class" => "form-horizontal", "id" => "form_discount"));
        if (isset($patientDetails) &&  $patientDetails) {
            $productP = $patientDetails['total_amount'];
        ?>
            <input type="hidden" name="patient_discount_id" id="patient_discount_id" class="form-control" value="<?= $patientDetails['patient_discount_id'] ?>">
            <input type="hidden" name="patient_discount_type" id="patient_discount_type" class="form-control" value="<?= $patientDetails['patient_discount_type'] ?>">
            <input type="hidden" name="total_amount" id="total_amount_new" class="form-control" value="<?= $patientDetails['total_amount'] ?>">
            <input type="hidden" name="discount_from" id="discount_from" class="form-control" value="<?= $patientDetails['discount_from'] ?>">
            <input type="hidden" name="page_type" id="page_type" class="form-control" value="<?= $patientDetails['page_type'] ?>">
            <input type="hidden" name="patient_type" id="page_type" class="form-control" value="<?= $patientDetails['patient_type'] ?>">
        <?php } else {
            echo "<input type='hidden' name='discount_id' value='{$patientDiscount['id']}'>";
            echo  "<input type='hidden' name='total_amount' id='total_amount_new' class='total_amount' value='{$patientDiscount['total_amount']}'>";
            $productP = $patientDiscount['total_amount'];
        } ?>
        <div class="modal-header flex-column">
            <div class='iconContainer w-100'>
                <img src='<?= base_url("public/uploads/medicine_2.png") ?>' />
                <h4 class="modal-title w-100 m-auto">Apply Discount</h4>
            </div>
            <p class="mt-20 text-center"> <span class="text-danger text-capitalize font-weight-bold">Note:</span> You can apply a discount of up to <strong>₹<?= number_format($tier['amount']) ?></strong> or <strong><?= $tier['percentage'] ?>%</strong>, whichever is lower, on medicines or services. Discounts exceeding these limits require the appropriate higher-level approval. </p>
            <div class="form-group w-100" style="text-align: left !important;">
                <label>Discount in percentage(%)</label>
                <input name="discount_percentage" id="discount_percentage_new" oninput="onlyNumberWithPoint(this, 100); emptyAnotherValueOfDis(this)" class="form-control w-100" value="<?= $patientDiscount['discount_percentage'] ?? '' ?>">
                <div class="alert alert-warning" id="discount_percentage_value_new" style="display: none; margin-bottom: 0; padding: 2px 11px;"></div>
            </div>
            <div class="form-group w-100 mb-0">
                <h5>OR</h5>
            </div>
            <div class="form-group w-100" style="text-align: left !important;">
                <label>Discount in Amount(₹)</label>
                <input name="discount_fixed" id="discount_fixed_new" oninput="onlyNumberWithPoint(this, `<?= $productP ?>`); emptyAnotherValueOfDis(this)" class="form-control w-100" value="<?= $patientDiscount['discount_fixed'] ?? '' ?>">
                <div class="alert alert-warning" id="discount_fixed_value_new" style="display: none; margin-bottom: 0; padding: 2px 11px;"></div>
            </div>
            <div class="form-group w-100" style="text-align: left !important;">
                <label>Discount Remark</label>
                <?php /* <textarea name="discount_remark" id="discount_remark" rows="3" required><?= $patientDiscount['discount_remark'] ?? '' ?></textarea> */ ?>
                <select name="discount_via" id="discount_remark" class="form-control" required>
                    <!-- <option value="">--Select--</option> -->
                    <option <?= (isset($patientDiscount['discount_via']) && $patientDiscount['discount_via'] == 'Discount via Normal Day') ? 'selected' : '' ?> value="Discount via Normal Day">Discount via Normal Day</option>
                    <option <?= (isset($patientDiscount['discount_via']) && $patientDiscount['discount_via'] == 'Discount via Camp') ? 'selected' : '' ?> value="Discount via Camp">Discount via Camp</option>
                    <?php if (isset($wallet) && !empty($wallet)) { ?>
                        <option <?= (isset($patientDiscount['discount_via']) && $patientDiscount['discount_via'] == 'Discount via JS Wallet') ? 'selected' : '' ?> value="Discount via JS Wallet">Discount via JS Wallet</option>
                    <?php } ?>
                </select>
            </div>
            <div class="form-group w-100" style="text-align: left !important;">
                <label for="text_remarks">Remarks</label>
                <textarea name="discount_remark" id="text_remarks" class="form-control" rows="3" placeholder="Please Enter Discount Reason, in order to avoid rejection."></textarea>
            </div>
        </div>
        <div class="modal-footer justify-content-center">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
            <button type="submit" id="discountSubmit" class="btn btn-danger text-light" onclick="disableDiscountBtn(this)">Submit</button>
        </div>
        <?php echo form_close(); ?>
    </div>
</div>
<script>
    // $(document).on("click", ".servicePatientDiscount", function() {
    //         var patient_id=$(this).attr("id");
    //         var disType=$(this).attr("data-type");
    //         var disFrom=$(this).attr("data-from");
    //         var pageType=$(this).attr("page-type");
    //         $('#patient_discount_id').val(patient_id);
    //         $('#patient_discount_type').val(disType);
    //         $('#discount_from').val(disFrom);
    //         $('#page_type').val(pageType);
    //         if(disType=='product'){
    //             var TotalPrice = $('#productTotal').text();
    //         }else{
    //             var TotalPrice = $('#serviceTotal').text();
    //         }
    //         $('#total_amount').val(TotalPrice);
    // });
    $(document).on('click', "#discountSubmit", function() {
        var discountPercentage = $(this).closest('.modal-content').find('#discount_percentage').val();
        var discount_fixed = $(this).closest('.modal-content').find('#discount_fixed').val();
        $(this).closest('.modal-content').find('.alert.alert-danger').remove();
        if (discountPercentage == '' && discount_fixed == '') {
            if (!$(this).closest('.modal-content').find('.alert.alert-danger').length) {
                $('.iconContainer').siblings('p').after(`<p class='alert alert-danger' style='padding: 5px 0px;'>Please add the discount in either the percentage or amount field.</p>`);
            }
            return false;
        }
    })

    function disableDiscountBtn(btn) {

        // Prevent double click
        btn.disabled = true;

        // Optional text change
        btn.innerHTML = 'Submitting...';

        // Submit form
        btn.closest('form').submit();
    }

    // function emptyAnotherValueOfDis(element) {
    //     $(element).closest('.modal-content').find('.alert.alert-danger').remove();
    //     if (element.id === 'discount_percentage') {
    //         element.form.querySelector('#discount_fixed').value = '';
    //     } else if (element.id === 'discount_fixed') {
    //         element.form.querySelector('#discount_percentage').value = '';
    //     }
    // }

    function emptyAnotherValueOfDis(element) {
        console.log('abc', element.id)

        const $modal = $(element).closest('.modal-content');

        // Remove validation alerts
        $modal.find('.alert.alert-danger').remove();

        const productTotal = parseFloat(
            $('#total_amount_new').val().replace(/[^0-9.-]+/g, '')
        ) || 0;
        // const productTotal = parseFloat(
        //     $('#productTotal').text().replace(/[^0-9.-]+/g, '')
        // ) || 0;

        const percentageInput = $modal.find('#discount_percentage_new')[0];
        const fixedInput = $modal.find('#discount_fixed_new')[0];

        const percentageValue = $modal.find('#discount_percentage_value_new');
        const fixedValue = $modal.find('#discount_fixed_value_new');
        // console.log(percentageValue)

        if (element.id === 'discount_percentage_new') {
            console.log('in', productTotal)

            // Clear fixed discount
            fixedInput.value = '';
            fixedValue.hide().text('');

            const percentage = parseFloat(element.value) || 0;

            if (percentage > 0 && productTotal > 0) {

                const discountAmount = (productTotal * percentage) / 100;

                percentageValue
                    .text(
                        'Discount Amount: ₹' +
                        discountAmount.toFixed(2)
                    )
                    .show();
            } else {
                percentageValue.hide().text('');
            }

        } else if (element.id === 'discount_fixed_new') {

            // Clear percentage discount
            percentageInput.value = '';
            percentageValue.hide().text('');

            const discountAmount = parseFloat(element.value) || 0;

            if (discountAmount > 0 && productTotal > 0) {

                const percentage = (discountAmount / productTotal) * 100;

                fixedValue
                    .text(
                        'Discount: ' +
                        percentage.toFixed(2) +
                        '%'
                    )
                    .show();
            } else {
                fixedValue.hide().text('');
            }
        }
    }

    // let editDiscountByPharma = document.querySelectorAll('.editDiscountByPharma');
    // if(editDiscountByPharma){
    //     editDiscountByPharma.forEach((element) => {
    //         element.addEventListener('click', function(){
    //             let clickDiscountConfirmModal = document.querySelector('#clickDiscountConfirmModal');
    //             if(clickDiscountConfirmModal.querySelector('#discountUpdatedElement')){
    //                 clickDiscountConfirmModal.querySelector('#discountUpdatedElement').remove();
    //             }
    //             let discount_details = this.getAttribute('discount_details');
    //             discount_details = JSON.parse(discount_details);
    //             $('#clickDiscountConfirmModal').modal('show');
    //             let updateDiv = Object.assign(document.createElement('div'), { id: 'discountUpdatedElement' });
    //             let input = Object.assign(document.createElement('input'), {
    //                 type: 'hidden',
    //                 name: 'updateDisocuntId',
    //                 value: discount_details.id
    //             });
    //             updateDiv.append(input);
    //             $('#clickDiscountConfirmModal').find('form').prepend(updateDiv);
    //             if(discount_details.discount_percentage){
    //                 document.querySelector('#clickDiscountConfirmModal #discount_percentage').value = discount_details.discount_percentage;
    //             }else{
    //                 document.querySelector('#clickDiscountConfirmModal #discount_fixed').value = discount_details.discount_fixed;
    //             }
    //             document.querySelector('#clickDiscountConfirmModal #discount_remark').value = discount_details.discount_remark;

    //         })
    //     })
    // }
</script>