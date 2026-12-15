<td colspan="8" class="add-colspan">
    <div class="row">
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
    </div>
    <div class="addMorePaymentTr row d-none mt-10" id="addMorePaymentTr_<?php echo $layout; ?>">
    </div>
    <div class="row">
    <div class="col-md-6 mt-20 mb-3 d-none" id="upload_receipt_<?php echo $layout; ?>"><label for="upload_receipt">Upload Payment Receipt (Optional) </label><input type="file" name="upload_receipt"  class="form-control" /></div>
        <div class="col-md-12" id="orderbtn_<?php echo $layout; ?>" class="orderbtn">
            <div class="grid" style="margin-top: 1rem;">
                <!-- <a href="<?php //echo site_url($draftInvoice.$data['id']); ?>" style="margin-left: 10px; top:5px; right:5px;" id="patient_payment_print_btn" target="_blank" class="btn btn-info"><i class="fa fa-print"></i> Drafted Invoice</a> -->
                <input type="submit" name="pushOrder" data-layout="<?php echo $layout; ?>" class="btn btn-info text-light" value="Print Invoice" id="create_invoice_link_<?php echo $layout; ?>">
            </div>
        </div>
    </div>
    <?php 
    if (isset($payment_receipt) && $payment_receipt) { 
        $payment = json_decode($payment_receipt,true);
    } 
?>
    <input type="hidden" id="payment_payload_<?php echo $layout; ?>" name="payment_payload" value=""  />
    <input type="hidden" name="layout" value="<?php echo $layout; ?>" />
<!--JQuery-->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function(){
            let amount = $('.col-md-12').find('input[name=recieved_amount]').val();
            let outStanding = $('.col-md-12').find('.outStanding').text()
            if(outStanding !== 'undefined' && outStanding !== '' ){
                amount = parseFloat(outStanding);
            }
            if(typeof amount == 'undefined' || amount == null){
                amount = 0;
            }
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