<style>
   .payu-inline-loader {
      display: none;
      margin-top: 6px;
      font-size: 13px;
      color: #b5b5b5;
      display: flex;
      align-items: center;
      gap: 6px;
   }
   .payu-inline-loader .spinner-border {
      width: 14px;
      height: 14px;
   }

   @media (min-width: 576px){
      .modal-dialog {
            max-width: 750px;
            margin: 1.75rem auto;
      }
   }

   @media (min-width: 1200px){
      .modal-dialog {
            max-width: 1200px;
            margin: 1.75rem auto;
      }
   }
</style>
<?php
$lastSegment = end(explode('/', trim(parse_url(urldecode($this->input->get('back')), PHP_URL_PATH), '/')));
$layout = 'wallet_advance_amount';
$branch_id = $this->session->userdata('login_branch');
?>
<div class="modal-dialog" role="document"> <!--  style="width: 40%;" -->
    <div class="modal-content">
        <form action="<?= base_url('wallet/depositAdvanceAmountAmount') ?>" method="POST" id="depositAdvanceAmountAmount">
            <?php crsfToken(); ?>
            <input type="hidden" name="id" value="<?= $id ?>">
            <input type="hidden" name="reference_id" value="<?= $appointment['id'] ?>">
            <input type="hidden" name="reference_type" value="<?= $layout ?>">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Deposit Advance Amount</h5>
                <button type="button" class="close close_btn" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
               <div class="row">
                  <div class="col-md-6">
                     <label class="" for="inlineFormInputGroup">Deposit <span class="cred">*</span></label>
                     <div class="form-group mb-2">
                           <input type="text"  id="depositAdvanceAmount"  name="depositAdvanceAmount" class="form-control required" style="height: 2rem;" required onkeypress="validate(event)" >
                           <p class="adv_amount-display alert-warning m-1 p-1" style="display: none;"></p>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <label class="" for="inlineFormInputGroup">Remark</label>
                     <div class="input-group mb-2">
                           <input type="text"  id="adv_remark"  name="remark" class="form-control" style="height: 2rem;" >
                     </div>
                  </div>
               </div>
               
               <!-- Payment Split Row  -->
               <div class="card border-0 shadow-none mb-0">

                     <div class="card-body px-1 pb-0">
                        <!-- Payment Block 1 -->
                        <div class="border rounded p-3 mb-3 position-relative">
                           <span class="badge badge-success mb-3" style="font-size: 13px;">
                                 Payment Method #1
                           </span>

                           <div class="row">
                                 <div class="col-md-3" id="adv_mode_div_<?php echo $layout; ?>">
                                    <label for="">Mode <span class='text-danger'>*</span></label>
                                    <select name="payment[payment_mode][]"  id="adv_order_payment_mode_<?php echo $layout; ?>"  class="form-control required adv_payment__mode" data-parent="#adv_mode_div_<?php echo $layout; ?>" data-method="#adv_payment_method_<?php echo $layout; ?>" data-button="#adv_generate_transaction_id_<?php echo $layout; ?>" data-method_div="#adv_payment_method_div_<?php echo $layout; ?>" data-next_method="#adv_other_method_div_<?php echo $layout; ?>" data-target="#adv_transaction_id_<?php echo $layout; ?>">
                                       <option value="">--Select--</option>
                                       <option value="online">Online</option>
                                       <option value="offline">Offline(Cash)</option>
                                    </select>
                                 </div>

                                 <div class="col-md-3" id="adv_payment_method_div_<?php echo $layout; ?>">
                                    <label class="w-100">Method <span class='text-danger'>*</span></label>
                                    <select name="payment[payment_method][]"  id="adv_payment_method_<?php echo $layout; ?>"  data-layout="<?php echo $layout; ?>" data-mode="#adv_order_payment_mode_<?php echo $layout; ?>" data-method="#adv_payment_method_<?php echo $layout; ?>" data-target="#adv_transaction_id_<?php echo $layout; ?>" data-amount="#adv_amount_<?php echo $layout; ?>" data-delButton="" data-button="#adv_generate_transaction_id_<?php echo $layout; ?>" data-next_method="#adv_other_method_div_<?php echo $layout; ?>" data-parent="#adv_payment_method_div_<?php echo $layout; ?>" data-mode_parent="#adv_mode_div_<?php echo $layout; ?>" class="form-control adv_payment_method required order_payment_method">
                                       <option value="">--Select--</option>
                                       <?php if($machine_count > 0) { ?>
                                             <option value="razarpay_pos_mancine">Razarpay Pos Machine</option> 
                                       <?php } if($ic_machine_count > 0) { ?>
                                          <option value="icici_pos_machine">ICICI Pos Machine</option>
                                       <?php } if(is_franchise($branch_id)) { ?>
                                             <option value="PayU">PayU</option>
                                       <?php } ?>
                                       <option value="Cash">Cash</option>
                                       <option value="Other">Other</option>
                                    </select>
                                 </div>

                                 <div class="col-md-2 d-none" id="adv_other_method_div_<?php echo $layout; ?>">
                                    <label class="w-100">Other Method</label>
                                    <select name="payment[other_method][]" class="form-control">
                                       <option value="Netbanking">Netbanking </option>
                                       <option value="Bank Transfer">Bank Transfer</option>
                                       <option value="Credit Card">Credit Card</option>
                                       <option value="Debit Card">Debit Card</option>
                                       <option value="UPI">UPI</option>
                                       <option value="Save In">Savein</option>
                                       <option value="CarePay">CarePay</option>
                                       <option value="Fibe">Fibe</option>
                                       <option value="ZeroPe">ZeroPe</option>
                                    </select>
                                 </div>

                                 <div class="col-md-3">
                                    <label>Amount <span class='text-danger'>*</span></label>
                                    <input type="text" name="payment[amount][]"  id="adv_amount_<?php echo $layout; ?>"  value="" class="form-control required adv_amountFirstHalf">
                                 </div>

                                 <div class="col-md-3">
                                    <label>Transaction ID</label>
                                    <input type="text" name="payment[transaction_id][]"  id="adv_transaction_id_<?php echo $layout; ?>"  value="" class="form-control transaxtion_id_payu" required>
                                    <input type="hidden" name="payment[rrNumber][]" id="adv_rrNumber_<?php echo $layout; ?>">
                                    <input type="hidden" name="payment[paymentCardBrand][]" id="adv_paymentCardBrand_<?php echo $layout; ?>">
                                    <input type="hidden" name="payment[paymentCardType][]" id="adv_paymentCardType_<?php echo $layout; ?>">
                                    <input type="hidden" name="payment[paymentMode][]" id="adv_paymentMode_<?php echo $layout; ?>">
                                 </div>

                           </div>

                           <!-- Show only for Razorpay -->
                           <button class="btn text-light btn-success adv_pushOrder position-absolute d-none" 
                                 type="button" id="adv_generate_transaction_id_<?php echo $layout; ?>"
                                 data-target="#adv_transaction_id_<?php echo $layout; ?>"
                                 data-amount="#adv_amount_<?php echo $layout; ?>"
                                 data-layout="<?php echo $layout; ?>"
                                 data-mode="#adv_order_payment_mode_<?php echo $layout; ?>"
                                 data-method="#adv_payment_method_<?php echo $layout; ?>"
                                 data-button=""
                                 data-rrn="#adv_rrNumber_<?php echo $layout; ?>"
                                 data-paymentCardBrand="#adv_paymentCardBrand_<?php echo $layout; ?>"
                                 data-paymentCardType="#adv_paymentCardType_<?php echo $layout; ?>"
                                 data-paymentMode="#adv_paymentMode_<?php echo $layout; ?>"
                                 style="padding: 3px 6px; top:14px; right:11px;"><i class="fa fa-qrcode"></i> Collect Payment</button>

                        </div>
                        <!-- Payment Block 2 -->
                        <div class="border rounded p-3 mb-3 position-relative d-none addMorePaymentTr" id="adv_addMorePaymentTr_<?php echo $layout; ?>">
                           <span class="badge badge-primary mb-3" style="font-size: 13px;">
                                 Payment Method #2
                           </span>

                           <div class="row">
                                 <div class="col-md-3" id="adv_mode_div_1_<?php echo $layout; ?>">
                                       <label>Mode <span class='text-danger'>*</span></label>
                                       <select name="payment[payment_mode][]"  id="adv_order_payment_mode_1_<?php echo $layout; ?>"  class="form-control adv_payment__mode" data-parent="#adv_mode_div_1_<?php echo $layout; ?>" data-method="#adv_payment_method_1_<?php echo $layout; ?>" data-button="#adv_generate_transaction_id_1_<?php echo $layout; ?>" data-method_div="#adv_payment_method_div_1_<?php echo $layout; ?>" data-next_method="#adv_other_method_div_1_<?php echo $layout; ?>" data-target="#adv_transaction_id_1_<?php echo $layout; ?>">
                                          <option value="">--Select--</option>
                                          <option value="online">Online</option>
                                          <option value="offline">Offline(Cash)</option>
                                       </select>
                                 </div>

                                 <div class="col-md-3" id="adv_payment_method_div_1_<?php echo $layout; ?>">
                                    <label class="w-100">Method <span class='text-danger'>*</span></label>
                                    <select name="payment[payment_method][]"  id="adv_payment_method_1_<?php echo $layout; ?>" data-mode="#adv_order_payment_mode_1_<?php echo $layout; ?>" data-method="#adv_payment_method_1_<?php echo $layout; ?>" data-target="#adv_transaction_id_1_<?php echo $layout; ?>" data-amount="#adv_amount_1_<?php echo $layout; ?>" data-delButton=".adv_deleteAddRow" data-button="#adv_generate_transaction_id_1_<?php echo $layout; ?>" data-next_method="#adv_other_method_div_1_<?php echo $layout; ?>" data-parent="#adv_payment_method_div_1_<?php echo $layout; ?>" data-mode_parent="#adv_mode_div_1_<?php echo $layout; ?>" class="form-control adv_payment_method">
                                       <option value="">--Select--</option>
                                       <?php if($machine_count > 0) { ?>
                                             <option value="razarpay_pos_mancine">Razarpay Pos Machine</option> 
                                       <?php } if($ic_machine_count > 0) { ?>
                                          <option value="icici_pos_machine">ICICI Pos Machine</option>
                                       <?php } if(is_franchise($branch_id)) { ?>
                                             <option value="PayU">PayU</option>
                                       <?php } ?>
                                       <option value="Cash">Cash</option>
                                       <option value="Other">Other</option>
                                    </select>
                                 </div>

                                 <div class="col-md-2 d-none" id="adv_other_method_div_1_<?php echo $layout; ?>">
                                    <label class="w-100">Other Method</label>
                                    <select name="payment[other_method][]" class="form-control">
                                       <option value="Netbanking">Netbanking </option>
                                       <option value="Bank Transfer">Bank Transfer</option>
                                       <option value="Credit Card">Credit Card</option>
                                       <option value="Debit Card">Debit Card</option>
                                       <option value="UPI">UPI</option>
                                       <option value="Save In">Savein</option>
                                       <option value="CarePay">CarePay</option>
                                       <option value="Fibe">Fibe</option>
                                       <option value="ZeroPe">ZeroPe</option>
                                    </select>
                                 </div>

                                 <div class="col-md-3">
                                    <label>Amount <span class='text-danger'>*</span></label>
                                    <input type="text" name="payment[amount][]"  id="adv_amount_1_<?php echo $layout; ?>"  value="" class="form-control adv_amountSecondHalf">
                                 </div>

                                 <div class="col-md-3">
                                    <label>Transaction ID</label>
                                    <input type="text" name="payment[transaction_id][]"  id="adv_transaction_id_1_<?php echo $layout; ?>"  value="" class="form-control transaxtion_id_1_payu">
                                    <input type="hidden" name="payment[rrNumber][]" id="adv_rrNumber_1_<?php echo $layout; ?>">
                                    <input type="hidden" name="payment[paymentCardBrand][]" id="adv_paymentCardBrand_1_<?php echo $layout; ?>">
                                    <input type="hidden" name="payment[paymentCardType][]" id="adv_paymentCardType_1_<?php echo $layout; ?>">
                                    <input type="hidden" name="payment[paymentMode][]" id="adv_paymentMode_1_<?php echo $layout; ?>">
                                 </div>

                           </div>

                           <div class="position-absolute" style="top:14px; right:11px;">
                                 <!-- Show only for Razorpay -->
                                 <button class="btn text-light btn-success adv_pushOrder d-none" 
                                    type="button" id="adv_generate_transaction_id_1_<?php echo $layout; ?>"
                                    data-target="#adv_transaction_id_1_<?php echo $layout; ?>"
                                    data-amount="#adv_amount_1_<?php echo $layout; ?>"
                                    data-layout="<?php echo $layout; ?>"
                                    data-mode="#adv_order_payment_mode_1_<?php echo $layout; ?>"
                                    data-method="#adv_payment_method_1_<?php echo $layout; ?>"
                                    data-button=".adv_deleteAddRow"
                                    data-rrn="#adv_rrNumber_1_<?php echo $layout; ?>"
                                    data-paymentCardBrand="#adv_paymentCardBrand_1_<?php echo $layout; ?>"
                                    data-paymentCardType="#adv_paymentCardType_1_<?php echo $layout; ?>"
                                    data-paymentMode="#adv_paymentMode_1_<?php echo $layout; ?>"
                                    style="padding: 3px 6px;"><i class="fa fa-qrcode"></i> Collect Payment</button>

                                 <button class="btn btn-danger adv_deleteAddRow text-light" 
                                    data-parent="#adv_addMorePaymentTr_<?php echo $layout; ?>" 
                                    data-layout="<?php echo $layout; ?>" 
                                    type="button" style="padding: 3px 6px;"><i class="fa fa-trash"></i></button>
                           </div>

                        </div>
                        <!-- Payment Block 3 -->
                        <div class="border rounded p-3 mb-3 position-relative d-none addMorePaymentTr" id="adv_addMorePaymentTr_1_<?php echo $layout; ?>">
                           <span class="badge badge-info mb-3" style="font-size: 13px;">
                                 Payment Method #3
                           </span>

                           <div class="row">
                                 <div class="col-md-3" id="adv_mode_div_2_<?php echo $layout; ?>">
                                       <label>Mode <span class='text-danger'>*</span></label>
                                       <select name="payment[payment_mode][]"  id="adv_order_payment_mode_2_<?php echo $layout; ?>"  class="form-control adv_payment__mode" data-parent="#adv_mode_div_2_<?php echo $layout; ?>" data-method="#adv_payment_method_2_<?php echo $layout; ?>" data-button="#adv_generate_transaction_id_2_<?php echo $layout; ?>" data-method_div="#adv_payment_method_div_2_<?php echo $layout; ?>" data-next_method="#adv_other_method_div_2_<?php echo $layout; ?>" data-target="#adv_transaction_id_2_<?php echo $layout; ?>">
                                          <option value="">--Select--</option>
                                          <option value="online">Online</option>
                                          <option value="offline">Offline(Cash)</option>
                                       </select>
                                 </div>

                                 <div class="col-md-3" id="adv_payment_method_div_2_<?php echo $layout; ?>">
                                    <label class="w-100">Method <span class='text-danger'>*</span></label>
                                    <select name="payment[payment_method][]"  id="adv_payment_method_2_<?php echo $layout; ?>" data-mode="#adv_order_payment_mode_2_<?php echo $layout; ?>" data-method="#adv_payment_method_2_<?php echo $layout; ?>" data-target="#adv_transaction_id_2_<?php echo $layout; ?>" data-amount="#adv_amount_2_<?php echo $layout; ?>" data-delButton=".adv_deleteAddRow1" data-button="#adv_generate_transaction_id_2_<?php echo $layout; ?>" data-next_method="#adv_other_method_div_2_<?php echo $layout; ?>" data-parent="#adv_payment_method_div_2_<?php echo $layout; ?>" data-mode_parent="#adv_mode_div_2_<?php echo $layout; ?>" class="form-control adv_payment_method">
                                       <option value="">--Select--</option>
                                       <?php if($machine_count > 0) { ?>
                                             <option value="razarpay_pos_mancine">Razarpay Pos Machine</option> 
                                       <?php } if($ic_machine_count > 0) { ?>
                                             <option value="icici_pos_machine">ICICI Pos Machine</option>
                                       <?php } if(is_franchise($branch_id)) { ?>
                                             <option value="PayU">PayU</option>
                                       <?php } ?>
                                       <option value="Cash">Cash</option>
                                       <option value="Other">Other</option>
                                    </select>
                                 </div>

                                 <div class="col-md-2 d-none" id="adv_other_method_div_2_<?php echo $layout; ?>">
                                    <label class="w-100">Other Method</label>
                                    <select name="payment[other_method][]" class="form-control">
                                          <option value="Netbanking">Netbanking </option>
                                          <option value="Bank Transfer">Bank Transfer</option>
                                          <option value="Credit Card">Credit Card</option>
                                          <option value="Debit Card">Debit Card</option>
                                          <option value="UPI">UPI</option>
                                          <option value="Save In">Savein</option>
                                          <option value="CarePay">CarePay</option>
                                          <option value="Fibe">Fibe</option>
                                          <option value="ZeroPe">ZeroPe</option>
                                    </select>
                                 </div>

                                 <div class="col-md-3">
                                    <label>Amount <span class='text-danger'>*</span></label>
                                    <input type="text" name="payment[amount][]"  id="adv_amount_2_<?php echo $layout; ?>"  value="" class="form-control adv_amountThirdHalf">
                                 </div>

                                 <div class="col-md-3">
                                    <label>Transaction ID</label>
                                    <input type="text" name="payment[transaction_id][]"  id="adv_transaction_id_2_<?php echo $layout; ?>"  value="" class="form-control transaxtion_id_2_payu">
                                    <input type="hidden" name="payment[rrNumber][]" id="adv_rrNumber_2_<?php echo $layout; ?>">
                                    <input type="hidden" name="payment[paymentCardBrand][]" id="adv_paymentCardBrand_2_<?php echo $layout; ?>">
                                    <input type="hidden" name="payment[paymentCardType][]" id="adv_paymentCardType_2_<?php echo $layout; ?>">
                                    <input type="hidden" name="payment[paymentMode][]" id="adv_paymentMode_2_<?php echo $layout; ?>">
                                 </div>

                           </div>

                           <div class="position-absolute" style="top:14px; right:11px;">
                                 <!-- Show only for Razorpay -->
                                 <button class="btn text-light btn-success adv_pushOrder d-none" 
                                    type="button" id="adv_generate_transaction_id_2_<?php echo $layout; ?>"
                                    data-target="#adv_transaction_id_2_<?php echo $layout; ?>"
                                    data-amount="#adv_amount_2_<?php echo $layout; ?>"
                                    data-layout="<?php echo $layout; ?>"
                                    data-mode="#adv_order_payment_mode_2_<?php echo $layout; ?>"
                                    data-method="#adv_payment_method_2_<?php echo $layout; ?>"
                                    data-button=".adv_deleteAddRow1"
                                    data-rrn="#adv_rrNumber_2_<?php echo $layout; ?>"
                                    data-paymentCardBrand="#adv_paymentCardBrand_2_<?php echo $layout; ?>"
                                    data-paymentCardType="#adv_paymentCardType_2_<?php echo $layout; ?>"
                                    data-paymentMode="#adv_paymentMode_2_<?php echo $layout; ?>"
                                    style="padding: 3px 6px;"><i class="fa fa-qrcode"></i> Collect Payment</button>

                                 <button class="btn btn-danger adv_deleteAddRow1 text-light" 
                                    data-parent="#adv_addMorePaymentTr_1_<?php echo $layout; ?>" 
                                    data-layout="<?php echo $layout; ?>" 
                                    type="button" style="padding: 3px 6px;"><i class="fa fa-trash"></i></button>
                           </div>
                        </div>

                        <button class="btn btn-info btn-sm adv_addMorePaymentMedicine mt-0 mb-2 text-light" type="button" data-layout="<?php echo $layout; ?>">
                           <i class="fa fa-plus"></i> Add More Payment Method
                        </button>
                     </div>
               </div>

               <input type="hidden" id="adv_payment_payload" name="payment_payload" value=""  />
               <input type="hidden" id="adv_icici_payment_payload" name="icici_payment_payload" value=""  />

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary close_btn" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary" id="adv_save">Save</button>
            </div>

            <?php 
                  
               if ($payment_receipt) { 
                $CI =& get_instance();  // Get the CodeIgniter instance
                $CI->load->model('Razarpay_pos_machine_model');
                  $payment          = json_decode($payment_receipt,true);
                  $p2pRequestId     = $payment['payload']['p2pRequestId'];
                  $paymentHistory   = $CI->load->Razarpay_pos_machine_model->get_payment($p2pRequestId);
                  $payment_status   = $payment['payload']['abstractPaymentStatus'];
                  $wallet_formdata  = unserialize($paymentHistory->wallet_formdata);

                  $parsedData = [];
                  if (!empty($wallet_formdata)) {
                     parse_str($wallet_formdata, $parsedData);
                  }

                  if ($paymentHistory && !isset($paymentHistory->order_id) && empty($paymentHistory->order_id) && !empty($parsedData['package_id'])) {

               ?>
                  <div class="row mt-3">
                     <div class="col-md-12">
                        <h6 class="mt-2">Failed Payment</h6>
                        <table class="table table-striped">
                           <thead>
                                 <tr>
                                    <th>Amount</th>
                                    <th>Payment Status</th>
                                    <th>Action</th>
                                 </tr>
                           </thead>
                           <tbody>
                              <tr>
                                 <td><?php echo htmlspecialchars($paymentHistory->amount); ?></td>
                                 <td><?php echo htmlspecialchars($payment_status ? $payment_status : $paymentHistory->payment_status); ?></td>
                                 <td>
                                    <?php 
                                    
                                       if($payment_status == 'SUCCESS' ){
                                       ?>
                                          <a href="javascript:;" class="btn btn-warning addpaymenttoorder-btn" data-razarpay_receipt="<?php echo htmlspecialchars(json_encode($payment['payload']), ENT_QUOTES, 'UTF-8'); ?>"  data-transaction_id="<?php echo $payment['payload']['txnId']?>" data-amount="<?php echo htmlspecialchars($paymentHistory->amount); ?>" data-formdata ="<?php echo $wallet_formdata; ?>" >Add payment to order</a>
                                       <?php
                                       }
                                    
                                    ?>
                                 </td>
                              </tr>
                           </tbody>
                        </table>
                     </div>
                  </div>
            <?php } } ?>

        </form>
    </div>
  </div>

  <?php /*
  <div id="countdownModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="countdownModal" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
         <div class="modal-content">
            <div class="modal-header">
               
               <h4 class="modal-title">Payment Status</h4>
            </div>
            <div class="modal-body">
               <p>Payment is in process. Following is the time <span id="countdownTimer">2:50 min</span>   remaining to complete.</p>
         
               <div class="progress">
                  <div
                  id="progressBar"
                  class="progress-bar progress-bar-success"
                  role="progressbar"
                  style="width: 0%;">
                  </div>
               </div>
            </div>
               
         </div>
      </div>
  </div> */ ?>

<div class="modal fade payuModal" id="adv_payuModal" tabindex="-1">
   <div class="modal-dialog modal-md">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title">PayU Payment</h5>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
         </div>
         <div class="modal-body text-center">
             <div id="adv_payuStatusMessage" class="alert alert-success d-none" role="alert">
                <span class="success-icon">✅</span>
                <span class="success-text">Payment Successful</span>
            </div>
            <div id="adv_payuOptions">
                <button type="button" class="btn btn-primary mb-2" id="adv_payuQrBtn">
                    Pay via QR
                </button>
                <button type="button" class="btn btn-success mb-2" id="adv_payuPhoneBtn">
                    Pay via Phone Number
                </button> 
                <button type="button" class="btn btn-secondary mb-2" id="adv_payuCancel" onclick="adv_resetField(this)">Cancel</button>
            </div>
            <!-- QR Section -->
            <div id="adv_payuQrSection" style="display:none;">
               <div id="adv_qrLoadingIndicator" style="display: none; text-align: center; padding: 20px;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <p class="mt-2">Generating QR Code...</p>
                </div> 
               <div class="adv-scan-pay d-none"> 
                    <h6>Scan QR to Pay</h6>
                </div>
                <div>Payment in Progress <span id="adv_countdown">180</span> seconds...</div>
               <!-- <img src="PAYU_QR_IMAGE_URL" width="200"> -->
               <img id="adv_qrImage" width="220">
               <input type="hidden" id="adv_qr_transaction_id" name="transaction_id">
            </div>
            <!-- Phone Section -->
            <div id="adv_payuPhoneSection" style="display:none;">
               <h6>Enter Phone Number</h6>
               <input type="text" id="adv_payuPhone" class="form-control mb-2"  oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="10" placeholder="Enter Mobile Number">
               <button type="button" class="btn btn-success" id="adv_sendPayuLink">
               Send Payment Link
               </button>
            </div>
         </div>
      </div>
   </div>
</div>

<div id="adv_payu-loader" style="
    display:none;
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.4);
    z-index:1100;
    text-align:center;
    pointer-events:none;
">
    <div style="
        margin-top:20%;
        color:#fff;
        font-size:14px;
    ">
         Payment is in progress. Please wait—do not refresh the page...
    </div>
</div>


  <script>
   $(document).on('change', '#adv_payment_method', function(){
        if($('input[name=depositAdvanceAmount]').val() == ''){
            Swal.fire('Please enter deposit amount first.');
            $(this).val('');
            return false;
        }
      var selectedVal = $(this).children('option:selected').val();
      var $payuSection = $('#adv_payuPaymentSection');
      var isPayU       = selectedVal === 'PayU';

      $payuSection.toggleClass('d-none', !isPayU).toggleClass('d-block', isPayU);
      $('#adv_transaction_wrapper').toggleClass('d-none', !isPayU);

      if (isPayU) {
         var amount = getAdvanceAmount();
         if (isNaN(amount) || amount <= 0) {
               alert('Please enter a valid deposit amount first.');
               $(this).val('');
               $payuSection.removeClass('d-block').addClass('d-none');
               $('#adv_transaction_wrapper').addClass('d-none');
               return;
         }
         $(this).prop('disabled', true);
         advResetPayUModal(); // from payu_common.php
         return;
      }  

      if( selectedVal == 'Cash' ){
         $('#transaction').prop('required', false);
         $('#transaction').siblings('label').children('.cred').text('');
         $('#transaction').prop('aria-invalid', false);
         $('#transaction').rules('remove', 'required minlength');
      }
      else if(selectedVal == 'razarpay_pos_mancine'){
        
         $('.modal-footer').find('button[type="submit"]').prop('disabled', true);
         var amount = $('input[name=depositAdvanceAmount]').val();
         $('#transaction').prop('required', true);
         $('#transaction').siblings('label').children('.cred').text('*');
         $('#transaction').prop('aria-invalid', true);
         
         if(amount > 0){
            var branch_id       	   = "<?php echo $this->session->userdata('login_branch'); ?>";
            var uhid       			= "<?php echo $appointment['uhid']; ?>";
            var contact_number      = "<?php echo $appointment['contact_number']; ?>";
            var appointment_id      = "<?php echo $appointment['id']; ?>";

            var payment_type      	= "wallet_advance_amount";
            var formData            = $("#depositAdvanceAmountAmount").serialize();
            
            razarpayPayInit(selectedVal, amount, branch_id, uhid, contact_number, appointment_id, payment_type,formData);
         
         }
         
      }
      else{
         $('.modal-footer').find('button[type="submit"]').prop('disabled', false);

         $('#transaction').prop('required', true);
         $('#transaction').siblings('label').children('.cred').text('*');
         $('#transaction').prop('aria-invalid', true);
      }
   });
   /* ── PayU QR button ───────────────────────────────────────────── */
   $('#adv_payuQrBtn').on('click', function (e) {
      e.preventDefault();

      let totalAmount = parseInt($('#depositAdvanceAmount').val()) || 0;
      // ## Pay Complete Amount ##
      let paymentTotal = 0;

      $('#depositAdvanceAmountAmount').find('input[name="payment[amount][]"].required:visible').each(function () {

         paymentTotal += parseInt($(this).val()) || 0;

      });

      if(paymentTotal > totalAmount){
         Swal.fire("Warning", "Please enter amount equal to total payable amount", "warning");
         return false;
      }

      $('#adv_payuOptions').hide();
      $('#adv_payuQrSection').show();
      $(this).prop('disabled', true);
      $('#adv_qrLoadingIndicator').show();
      $('#adv_qrImage').hide();

      // get data-* values
      let mode             = $(this).attr('data-mode');
      let method           = $(this).attr('data-method');
      let target           = $(this).attr('data-target');
      let data_amount      = $(this).attr('data-amount');
      let delButton        = $(this).attr('data-delButton');

      var formData         = $("#depositAdvanceAmountAmount").serialize();

      amount_to_pay = $(data_amount).val();

      $.ajax({
         url:         baseUrl + '/V1/createdbqrpayupayment',
         type:        'POST',
         contentType: 'application/json',
         // dataType: 'json',// Test -- Bypassed
         data: JSON.stringify({
               uuid:          UHID,
               amount:        amount_to_pay,
               name:          patientName,
               phone:         patientPhone,
               branch:        branch,
               payment:       'wallet',
               referenceId:   PAYU_REF_ID,
               referenceType: 'wallet_advance_amount',
               formData: formData
         }),
         success: function (res) {
               $('#adv_qrLoadingIndicator').hide();
               if (res.status) {
                  $('.adv-scan-pay').removeClass('d-none');
                  $('#adv_qrImage').attr('src', res.url).show();
                  $('#adv_qr_transaction_id').val(res.transaction_id);
                  $('#adv_payu_loader').show();
                  $('#adv_transaction').prop('readonly', true);
                  // Prevent accidental refresh/close
                  window.paymentConfirmed = true;
                  setTimeout(function () {
                     // Pass advanceAmount-specific callbacks to shared polling function
                     // startPayUPolling(
                     //       res.transaction_id,
                     //       _onAdvPayUSuccess,          // from payu_common.php
                     //       function() { advShowPayuError('Payment Failed'); },
                     //       function() {
                     //          $('#adv_payu_loader').hide();
                     //          $('#adv_transaction').prop('readonly', false);
                     //          $('#adv_check_payu_transaction').removeClass('d-none').addClass('d-block');
                     //          alert('Payment verification timeout. Please refresh.');
                     //       }
                     // );
                     startPayUPolling(res.transaction_id, mode, method, target, data_amount, delButton); // from payu_common.php
                  }, 50);

                  let timeLeft = 180;
                  const countdownEl = document.getElementById("adv_countdown");
                  const timer = setInterval(() => {
                     timeLeft--;
                     countdownEl.textContent = timeLeft;
                     if (timeLeft <= 0) {
                           clearInterval(timer);
                           // optional action
                           // window.location.href = "success-page.php";
                     }
                  }, 1000);

               } else {
                  alert(res.message || 'QR generation failed');
                  $('#adv_payuQrBtn').prop('disabled', false);
                  $('#adv_payuOptions').show();
                  $('#adv_payuQrSection').hide();
               }
         },
         error: function () {
               $('#adv_qrLoadingIndicator').hide();
               alert('Server error. Please try again.');
               $('#adv_payuQrBtn').prop('disabled', false);
               $('#adv_payuOptions').show();
               $('#adv_payuQrSection').hide();
         }
      });
   });

   /* ── PayU Phone button ────────────────────────────────────────── */
   $('#adv_payuPhoneBtn').on('click', function (e) {
      e.preventDefault();

      let totalAmount = parseInt($('#depositAdvanceAmount').val()) || 0;
      // ## Pay Complete Amount ##
      let paymentTotal = 0;

      $('#depositAdvanceAmountAmount').find('input[name="payment[amount][]"].required:visible').each(function () {

         paymentTotal += parseInt($(this).val()) || 0;

      });

      if(paymentTotal > totalAmount){
         Swal.fire("Warning", "Please enter amount equal to total payable amount", "warning");
         return false;
      }
      
      $('#adv_payuOptions').hide();
      $('#adv_payuPhoneSection').show();

      // get data-* values
      let mode = $(this).attr('data-mode');
      let method = $(this).attr('data-method');
      let target = $(this).attr('data-target');
      let data_amount = $(this).attr('data-amount');
      let delButton = $(this).attr('data-delButton');

      // pass to send buttons
      $('#adv_sendPayuLink').attr('data-mode', mode).attr('data-method', method).attr('data-target', target).attr('data-amount', data_amount).attr('data-delButton', delButton);
   });

   /* ── Send PayU WhatsApp link ──────────────────────────────────── */
   $('#adv_sendPayuLink').on('click', function (e) {
      e.preventDefault();

      var phone  = $('#adv_payuPhone').val().trim();
      // get data-* values
      let mode             = $(this).attr('data-mode');
      let method           = $(this).attr('data-method');
      let target           = $(this).attr('data-target');
      let data_amount      = $(this).attr('data-amount');
      let delButton        = $(this).attr('data-delButton');

      var formData         = $("#depositAdvanceAmountAmount").serialize();

      amount_to_pay = $(data_amount).val();

      $(this).prop('disabled', true).text('Sending...');

      $.ajax({
         url:         baseUrl + '/V1/send_payu_whatsapp_link',
         type:        'POST',
         contentType: 'application/json',
         // dataType: 'json',// Test -- Bypassed
         data: JSON.stringify({
               phone:         phone,
               uuid:          UHID,
               amount:        amount_to_pay,
               name:          patientName,
               branch:        branch,
               payment:       'wallet',
               walletName:    'Advance Amount',
               referenceId:   PAYU_REF_ID,
               referenceType: 'wallet_advance_amount',
               formData: formData
         }),
         success: function (response) {
               if (response.status) {
                  alert('Payment link sent successfully to ' + phone);
                  if (response.transaction_id) {
                     $('#adv_qr_transaction_id').val(response.transaction_id);
                     $('#adv_payu-loader').show();
                     // $('#adv_transaction').prop('readonly', true);
                     // Prevent accidental refresh/close
                     window.paymentConfirmed = true;
                     setTimeout(function () {
                           // startPayUPolling(
                           //    response.transaction_id,
                           //    _onAdvPayUSuccess,
                           //    function() { advShowPayuError('Payment Failed'); },
                           //    function() {
                           //       $('#adv_payu_loader').hide();
                           //       $('#adv_transaction').prop('readonly', false);
                           //       $('#adv_check_payu_transaction').removeClass('d-none').addClass('d-block');
                           //       alert('Payment verification timeout. Please refresh.');
                           //    }
                           // );
                           startPayUPolling(response.transaction_id, mode, method, target, data_amount, delButton); // from payu_common.php
                     }, 50);
                  }
               } else {
                  alert(response.message || 'Failed to send payment link');
               }
         },
         error: function () { alert('Server error. Please try again.'); },
         complete: function () {
               $('#adv_sendPayuLink').prop('disabled', false).text('Send Payment Link');
         }
      });
   });

   function showPayuSuccessMessage() {
      // Hide all sections
      $('#adv_payuOptions, #adv_payuQrSection, #adv_payuPhoneSection').hide();

      // Show success message
      $('#adv_payuStatusMessage')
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
      $('#adv_payuOptions, #adv_payuQrSection, #adv_payuPhoneSection').hide();

      $('#adv_payuStatusMessage')
         .removeClass('d-none alert-success')
         .addClass('alert-danger')
         .text('❌ ' + msg)
         .fadeIn();
   }

   function startPayUPolling(txnId, mode, method, target, data_amount, delButton) {
      let attempts = 0;
      let maxAttempts = 18; // 3 minutes
      let poll = setInterval(function () {
         attempts++;
         var reference_id          	= "<?php echo $appointment['id']; ?>";
         var reference_type          	= "wallet";
         
         $.ajax({
               url: "<?php echo base_url('V1/payu_qr_payment_status'); ?>",
               type: "POST",
               contentType: "application/json",
               // dataType: 'json',// Test -- Bypassed
               data: JSON.stringify({ transactionId: txnId,uuid: UHID,referenceId: reference_id,referenceType: reference_type }),
               success: function (res) {

                  if (res.payment_status === 'SUCCESS') {
                     clearInterval(poll);
                     
                     // input
                     $(target).val(txnId).prop('readonly', true);
                     $(data_amount).prop('readonly', true);
                     if(delButton === '.adv_deleteAddRow1') {
                        $('#depositAdvanceAmount').prop('readonly', true);
                     }
                     // select
                     $(mode).css({
                           'pointer-events': 'none',
                           'background-color': '#e9ecef'
                     });
                     $(method).css({
                           'pointer-events': 'none',
                           'background-color': '#e9ecef'
                     });
                     // button
                     $(delButton).prop('disabled', true);

                     // Prevent accidental refresh/close
                     window.paymentConfirmed = true;
                     $('#depositAdvanceAmountAmount').find('.close_btn').removeAttr('data-dismiss');
                     
                     //  $('#appointment_payment_mode')
                     // .val('online')
                     // .trigger('change')
                     // .prop('disabled', true);

                  // Hidden field to submit value
                     // if (!$('#appointment_payment_mode_hidden').length) {
                     //     $('<input>', {
                     //         type: 'hidden',
                     //         id: 'appointment_payment_mode_hidden',
                     //         name: 'appointment_payment_mode',
                     //         value: 'online'
                     //     }).appendTo('form');
                     // }
      
                     // Payment Method → PayU
                     // $('#payment_method')
                     //     .val('PayU')
                     //     .trigger('change')
                     //     .prop('disabled', true);
      
                     // Hidden field to submit value
                     // if (!$('#payment_method_hidden').length) {
                     //     $('<input>', {
                     //         type: 'hidden',
                     //         id: 'payment_method_hidden',
                     //         name: 'payment_method',
                     //         value: 'PayU'
                     //     }).appendTo('form');
                     // }
                     //  $('.transaxtion_id_payu').val(res.bank_ref_num).prop('readonly', true);
                     // Hide all PayU related sections at once
                     //$('#payuOptions, #payuQrSection, #payuPhoneSection').addClass('d-none');
                     // Close modal safely
                     // $('#payuModal').modal('hide'); 
                     //alert('Payment Successful');
                        showPayuSuccessMessage();
                        
                        $('#adv_payu-loader').hide();
                        setTimeout(() => {
                           $('#adv_payuModal').modal('hide');
                     }, 5000);
                     if ($("#adv_check_payu_transaction").hasClass("d-block")) {
                           $("#adv_check_payu_transaction")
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
                        $('#adv_payuModal').modal('hide');
                     $('#adv_payu-loader').hide();
                     // $('#payment_method').val('');
                     //$('#appointment_payment_mode').val('');
                     $("#adv_check_payu_transaction").removeClass("d-none").addClass("d-block");
                     alert('Payment verification timeout. Please refresh.');
                  }
               }
         });
      }, 10000);
   }

   function startPayUPollingchecktrans(txnId) {
      let attempts = 0;
      let maxAttempts = 1; // 3 minutes
      let poll = setInterval(function () {
         attempts++;
         var reference_id          	= "<?php echo $appointment['id']; ?>";
         var reference_type          	= "wallet";
         
         $.ajax({
               url: "<?php echo base_url('V1/payu_qr_payment_status'); ?>",
               type: "POST",
               contentType: "application/json",
               data: JSON.stringify({ transactionId: txnId,uuid: UHID,referenceId: reference_id,referenceType: reference_type }),
               success: function (res) {
   
                  if (res.payment_status === 'SUCCESS') {
                     clearInterval(poll);
                     
                     
                        $('#adv_appointment_payment_mode')
                     .val('online')
                     .trigger('change')
                     .prop('disabled', true);
   
                  // Hidden field to submit value
                     if (!$('#adv_appointment_payment_mode_hidden').length) {
                           $('<input>', {
                              type: 'hidden',
                              id: 'adv_appointment_payment_mode_hidden',
                              name: 'appointment_payment_mode',
                              value: 'online'
                           }).appendTo('form');
                     }
      
                     // Payment Method → PayU
                     $('#adv_payment_method')
                           .val('PayU')
                           .trigger('change')
                           .prop('disabled', true);
      
                     // Hidden field to submit value
                     if (!$('#adv_payment_method_hidden').length) {
                           $('<input>', {
                              type: 'hidden',
                              id: 'adv_payment_method_hidden',
                              name: 'payment_method',
                              value: 'PayU'
                           }).appendTo('form');
                     }
                        $('.transaxtion_id_payu').val(res.bank_ref_num).prop('readonly', true);
                     // Hide all PayU related sections at once
                        showPayuSuccessMessage();
                        
                        $('#adv_payu-loader').hide();
                        setTimeout(() => {
                           $('#adv_payuModal').modal('hide');
                     }, 5000);
                     if ($("#adv_check_payu_transaction").hasClass("d-block")) {
                           $("#adv_check_payu_transaction")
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
                        $('#adv_payuModal').modal('hide');
                     $('#adv_payu-loader').hide();
                     $("#adv_check_payu_transaction").removeClass("d-none").addClass("d-block");
                     // alert('Payment verification timeout. Please refresh.');
                  }
               }
         });
      }, 100);
   }

   /* ── On page load: restore any pending PayU payment ──────────── */
   /* $(document).ready(function () {
      $.ajax({
         url:      baseUrl + '/V1/checkPayuPayment',
         type:     'POST',
         dataType: 'json',
         data:     { reference_id: PAYU_REF_ID, reference_type: 'wallet', uhid: UHID },
         success:  function (res) {
               if (res.status === true && res.payment_status === 'success') {
                //  $('#adv_payment_method').val('PayU');
                  //$('#adv_payu_loader').show();
                  setTimeout(function () {
                     startPayUPollingchecktrans(
                           res.transaction_id,
                           _onAdvPayUSuccess,
                           function() { advShowPayuError('Payment Failed'); }
                     );
                  }, 50);
               }
         }
      });
   }); */
   /*
    $(document).on('change', '#payment_method', function(){
        if($('input[name=depositAdvanceAmount]').val() == ''){
            Swal.fire('Please enter deposit amount first.');
            $(this).val('');
            return false;
        }
      let selectedVal = $(this).children('option:selected').val();
      if( selectedVal == 'Cash' ){
         $('#transaction').prop('required', false);
         $('#transaction').siblings('label').children('.cred').text('');
         $('#transaction').prop('aria-invalid', false);
         $('#transaction').rules('remove', 'required minlength');
      }
      else if(selectedVal == 'razarpay_pos_mancine'){
        
         $('.modal-footer').find('button[type="submit"]').prop('disabled', true);
         var amount = $('input[name=depositAdvanceAmount]').val();
         $('#transaction').prop('required', true);
         $('#transaction').siblings('label').children('.cred').text('*');
         $('#transaction').prop('aria-invalid', true);
         
         if(amount > 0){
            var branch_id       	   = "<?php //echo $this->session->userdata('login_branch'); ?>";
            var uhid       			= "<?php //echo $appointment['uhid']; ?>";
            var contact_number      = "<?php //echo $appointment['contact_number']; ?>";
            var appointment_id      = "<?php //echo $appointment['id']; ?>";

            var payment_type      	= "wallet_advance_amount";
            var formData            = $("#depositAdvanceAmountAmount").serialize();
            
            razarpayPayInit(selectedVal, amount, branch_id, uhid, contact_number, appointment_id, payment_type,formData);
         
         }
         
      }
      else{
         $('.modal-footer').find('button[type="submit"]').prop('disabled', false);

         $('#transaction').prop('required', true);
         $('#transaction').siblings('label').children('.cred').text('*');
         $('#transaction').prop('aria-invalid', true);
      }
   });
   */
   function razarpayPayInit(val, amount, branch_id, uhid, contact_number, appointment_id, patient_type, payment_type, formData, target, mode, method, data_amount, button, delButton, rrn, paymentCardBrand, paymentCardType, paymentMode) {
      $('#' + button).prop('disabled', true)
         .html(`
            <i class="spinner-border spinner-border-sm"></i>
            Processing...
         `);
      let wasDelButtonDisabled = $(delButton).prop('disabled');
      $(delButton).prop('disabled', true);

      
      $.ajax({
         url: "<?php echo base_url('admin/ajaxdata/generate_pos_manchine_service_request') ?>",
         type: "post",
         // dataType: "json", //Test -- Bypassed
         data: {'payment_method':val, "ci_csrf_token" : "","amount":amount,"branch_id":branch_id,"uhid":uhid,"contact_number":contact_number,"appointment_id":appointment_id,'payment_type':payment_type, 'patient_type':patient_type, 'formData': formData},
         success: function(response) {

				// console.log('response',response);
               if (response.error) {
                  $('#' + button).prop('disabled', false).html(`<i class="fa fa-qrcode"></i> Collect Payment`);
                  if (!wasDelButtonDisabled) {
                     $(delButton).prop('disabled', false);
                  }
                  
                  Swal.fire({
                     title: "Payment Request Failed",
                     text:  'Failed to Initiate payment',
                     icon: "error"
                  });
                  console.log(response.error);
               } else if (response.success) {

                  let p2pRequestId 	= response.p2pRequestId;

                  if (p2pRequestId) {
                  
                     let paymentCheckInterval = setInterval(function() {
                        // Use the promise and handle success and failure
                        check_pos_manchine_payment_status(p2pRequestId, val, amount, branch_id, appointment_id, payment_type, formData, target, mode, method, data_amount, button, delButton, rrn, paymentCardBrand, paymentCardType, paymentMode)
                           .then(function(responsedata) {
                                       
                              if (typeof responsedata === 'string') {
                                 var jsonResponse = JSON.parse(responsedata); 
                                 if (jsonResponse) {
                                    let resultInfo 					  = jsonResponse.status;
                                    let txnId 						     = jsonResponse.txnId;
                                    let rrnId                       = jsonResponse?.rrNumber;
                                    let paymentCardBrandId          = jsonResponse?.paymentCardBrand;
                                    let paymentCardTypeId           = jsonResponse?.paymentCardType;
                                    let paymentModeId               = jsonResponse?.paymentMode;
                                    let abstractPaymentStatus 		  = jsonResponse.abstractPaymentStatus;
   
                                    if (abstractPaymentStatus === 'SUCCESS') {
                                       // Cancel the interval when payment is successful
                                       clearInterval(paymentCheckInterval);
   
                                       $('#countdownModal').modal('hide');
                                       // input
                                       $(target).val(txnId).prop('readonly', true);
                                       $(data_amount).prop('readonly', true);
                                       if(delButton === '.adv_deleteAddRow1') {
                                          $('#depositAdvanceAmount').prop('readonly', true);
                                       }
                                       $(rrn).val(rrnId);
                                       $(paymentCardBrand).val(paymentCardBrandId);
                                       $(paymentCardType).val(paymentCardTypeId);
                                       $(paymentMode).val(paymentModeId);
                                       // select
                                       $(mode).css({
                                             'pointer-events': 'none',
                                             'background-color': '#e9ecef'
                                       });
                                       $(method).css({
                                             'pointer-events': 'none',
                                             'background-color': '#e9ecef'
                                       });
                                       $('#package').css({
                                             'pointer-events': 'none',
                                             'background-color': '#e9ecef'
                                       });
                                       // button
                                       $(delButton).prop('disabled', true);
                                       $('#' + button).prop('disabled', true).addClass('d-none');
                                       // $("#payment_payload_"+layout_id).val(responsedata);
                                       
                                       let payloadField = $("#adv_payment_payload");
                                       // Existing value
                                       let existingPayload = payloadField.val();
                                       existingPayload = existingPayload ? JSON.parse(existingPayload) : [];
                                       // Push new response
                                       existingPayload.push(responsedata);
                                       // Save back
                                       payloadField.val(JSON.stringify(existingPayload));
   
                                       // Prevent accidental refresh/close
                                       window.paymentConfirmed = true;
                                       $('#depositAdvanceAmountAmount').find('.close_btn').removeAttr('data-dismiss');
   
                                       Swal.fire({
                                          title: "Payment successfully captured.",
                                          text: '',
                                          icon: "success",
                                          timer: 5000, // 5 seconds
                                          timerProgressBar: true, // Show progress bar for the timer
                                          // willClose: () => {
                                          // 	// Automatically submit the form when the alert closes
                                          // 	$("#depositAdvanceAmountAmount").submit();
                                          // }
                                       });
                                    }else if (abstractPaymentStatus == 'FAILED') {
                                       // Cancel the interval when payment fails
                                       clearInterval(paymentCheckInterval);
                                       Swal.fire({
                                          title: "Payment Failed",
                                          text: jsonResponse.errorMessage || 'Payment failed.',
                                          icon: "error",
                                          timer: 3000, // 5 seconds
                                          timerProgressBar: true, // Show progress bar for the timer
                                          // willClose: () => {
                                          // 	window.location.reload();
                                          // }
                                       });
                                       // .then((result) => {
                                       // 	if (result.isConfirmed) {
                                       // 		window.location.reload();
                                       // 	}
                                       // });
                                       $('#countdownModal').modal('hide');
                                       $('#' + button).prop('disabled', false).html(`<i class="fa fa-qrcode"></i> Collect Payment`);
                                       if (!wasDelButtonDisabled) {
                                          $(delButton).prop('disabled', false);
                                       }
                                    } 
                                 }
                              }
                           })
                           .catch(function(error) {
                              clearInterval(paymentCheckInterval);
                              $('#' + button).prop('disabled', false).html(`<i class="fa fa-qrcode"></i> Collect Payment`);
                              if (!wasDelButtonDisabled) {
                                    $(delButton).prop('disabled', false);
                              }
                              $('#countdownModal').modal('hide');
                              Swal.fire(
                                    'Payment Status Error',
                                    'Could not verify payment status. Please try again.',
                                    'error'
                              );
                              
                              console.log('Error:', error);
                              // Handle the error here
                           });
                     }, 10000); // 10000 milliseconds = 10 seconds

                     // Prevent accidental refresh/close
                     window.paymentConfirmed = true;
                     Swal.fire({
                        title: "Payment has been initiated",
                        text: " Kindly complete the process at your earliest convenience.",
                        icon: "success",
                        timer: 2000, // 5 seconds
                        timerProgressBar: true, // Show progress bar for the timer
                     }).then(() => {
                        showCountdownModal();
                        $('#cancel-payment-div').hide();
                     });

                  } else {
                     $('#' + button).prop('disabled', false).html(`<i class="fa fa-qrcode"></i> Collect Payment`);
                     if (!wasDelButtonDisabled) {
                        $(delButton).prop('disabled', false);
                     }

                     Swal.fire({
                        title: "Payment Request Failed",
                        text: 'Request ID not received.',
                        icon: "error"
                     });
                  }
               } else {
                  $('#' + button).prop('disabled', false).html(`<i class="fa fa-qrcode"></i> Collect Payment`);
                  if (!wasDelButtonDisabled) {
                     $(delButton).prop('disabled', false);
                  }

                  Swal.fire({
                     title: "Payment Request Failed",
                     text: 'Failed to Initiate payment',
                     icon: "error"
                  });
                  console.log(response.error);
               }
            },
            error: function(jqXHR, textStatus, errorThrown) {
               $('#' + button).prop('disabled', false).html(`<i class="fa fa-qrcode"></i> Collect Payment`);
               if (!wasDelButtonDisabled) {
                  $(delButton).prop('disabled', false);
               }

               Swal.fire({
                  title: "Request Failed",
                  text: textStatus === 'timeout'
                     ? 'Server timeout. Please try again.'
                     : 'Server error. Please try again.',
                  icon: "error"
               });

               console.log("AJAX Error: " + textStatus + ": " + errorThrown);
            }
		 });
   }

   function check_pos_manchine_payment_status(origP2pRequestId, val, amount, branch_id,appointment_id,payment_type,formData) {
		return new Promise(function(resolve, reject) {
			$.ajax({
				url: "<?php echo base_url('admin/ajaxdata/generate_pos_manchine_payment_status') ?>",
				type: "post",
				data: {
					'payment_method': val,
					"ci_csrf_token": "",
					"amount": amount,
					"branch_id": branch_id,
					"origP2pRequestId": origP2pRequestId,
					"appointment_id": appointment_id,
					"payment_type": payment_type,
					"formData": formData,
				},
				success: function(response) {
					resolve(response); // Resolve the promise with the response
				},
				error: function(jqXHR, textStatus, errorThrown) {
					reject("AJAX Error: " + textStatus + ": " + errorThrown); // Reject the promise if there's an error
				}
			});
		});
	}

   // let paymentCheckInterval;
   function ICICIPosMachineInitiated(val, amount, branch_id, uhid, contact_number, appointment_id, patient_type, payment_type, formData, target, mode, method, data_amount, button, delButton, rrn, paymentCardBrand, paymentCardType, paymentMode) {
      $('#' + button).prop('disabled', true)
         .html(`
            <i class="spinner-border spinner-border-sm"></i>
            Processing...
         `);
      wasDelButtonDisabled = $(delButton).prop('disabled');
      $(delButton).prop('disabled', true);

      
      $.ajax({
         url: "<?php echo base_url('admin/ajaxdata/generate_pos_manchine_service_request') ?>",
         type: "post",
         // dataType: "json", //Test -- Bypassed
         data: {
            'payment_method':val,
            "ci_csrf_token" : "",
            "amount":amount,
            "branch_id":branch_id,
            "uhid":uhid,
            "contact_number":contact_number,
            "appointment_id":appointment_id,
            'payment_type':payment_type,
            'patient_type':patient_type,
            'formData': formData
         },
         success: function(response) {

				// console.log('response',response);
               if (response.error) {
                  $('#' + button).prop('disabled', false).html(`<i class="fa fa-qrcode"></i> Collect Payment`);
                  if (!wasDelButtonDisabled) {
                     $(delButton).prop('disabled', false);
                  }
                  
                  Swal.fire({
                     title: "Payment Request Failed",
                     text:  response.error,
                     icon: "error"
                  });
               } else if (response.success) {

                  let p2pRequestId 	= response.p2pRequestId;
                  let billNo        = response.billNo;

                  if (p2pRequestId) {
                  
                     paymentCheckInterval = setInterval(function() {
                        // Use the promise and handle success and failure
                        check_icici_pos_manchine_payment_status(p2pRequestId, val, amount, branch_id, appointment_id, payment_type, patient_type, billNo, formData, target, mode, method, data_amount, button, delButton, rrn, paymentCardBrand, paymentCardType, paymentMode)
                           .then(function(responsedata) {
                                       
                              if (typeof responsedata === 'string') {
                                 var jsonResponse = JSON.parse(responsedata); 
                                 if (jsonResponse) {
                                    // handle icici response
                                    let txnId 						= jsonResponse.txnId ?? jsonResponse.Tran_Id;
                                    let rrnId                  = jsonResponse?.rrNumber ?? jsonResponse?.RRN;
                                    let paymentCardBrandId     = jsonResponse?.paymentCardBrand;
                                    let paymentModeId          = jsonResponse?.paymentMode;
                                    let abstractPaymentStatus 	= jsonResponse.abstractPaymentStatus;
   
                                    if (abstractPaymentStatus === 'SUCCESS') {
                                       // Cancel the interval when payment is successful
                                       clearInterval(paymentCheckInterval);
   
                                       $('#countdownModal').modal('hide');
                                       // input
                                       $(target).val(txnId).prop('readonly', true);
                                       $(data_amount).prop('readonly', true);
                                       if(delButton === '.adv_deleteAddRow1') {
                                          $('#depositAdvanceAmount').prop('readonly', true);
                                       }
                                       $(rrn).val(rrnId);
                                       $(paymentCardBrand).val(paymentCardBrandId);
                                       $(paymentMode).val(paymentModeId);
                                       // select
                                       $(mode).css({
                                             'pointer-events': 'none',
                                             'background-color': '#e9ecef'
                                       });
                                       $(method).css({
                                             'pointer-events': 'none',
                                             'background-color': '#e9ecef'
                                       });
                                       $('#package').css({
                                             'pointer-events': 'none',
                                             'background-color': '#e9ecef'
                                       });
                                       // button
                                       $(delButton).prop('disabled', true);
                                       $('#' + button).prop('disabled', true).addClass('d-none');
                                       // $("#payment_payload_"+layout_id).val(responsedata);
                                       
                                       let payloadField = $("#adv_icici_payment_payload");
                                       // Existing value
                                       let existingPayload = payloadField.val();
                                       existingPayload = existingPayload ? JSON.parse(existingPayload) : [];
                                       // Push new response
                                       existingPayload.push(responsedata);
                                       // Save back
                                       payloadField.val(JSON.stringify(existingPayload));
   
                                       // Prevent accidental refresh/close
                                       window.paymentConfirmed = true;
                                       $('#depositAdvanceAmountAmount').find('.close_btn').removeAttr('data-dismiss');
   
                                       Swal.fire({
                                          title: "Payment successfully captured.",
                                          text: '',
                                          icon: "success",
                                          timer: 5000, // 5 seconds
                                          timerProgressBar: true
                                       });
                                    }else if (abstractPaymentStatus == 'FAILED') {
                                       // Cancel the interval when payment fails
                                       clearInterval(paymentCheckInterval);
                                       Swal.fire({
                                          title: "Payment Failed",
                                          text: jsonResponse.errorMessage || 'Payment failed.',
                                          icon: "error",
                                          timer: 3000, // 5 seconds
                                          timerProgressBar: true
                                       });
                                       $('#countdownModal').modal('hide');
                                       $('#' + button).prop('disabled', false).html(`<i class="fa fa-qrcode"></i> Collect Payment`);
                                       if (!wasDelButtonDisabled) {
                                          $(delButton).prop('disabled', false);
                                       }
                                    } 
                                 }
                              }
                           })
                           .catch(function(error) {
                              clearInterval(paymentCheckInterval);
                              $('#' + button).prop('disabled', false).html(`<i class="fa fa-qrcode"></i> Collect Payment`);
                              if (!wasDelButtonDisabled) {
                                    $(delButton).prop('disabled', false);
                              }
                              $('#countdownModal').modal('hide');
                              Swal.fire(
                                    'Payment Status Error',
                                    'Could not verify payment status. Please try again.',
                                    'error'
                              );
                              
                              console.log('Error:', error);
                              // Handle the error here
                           });
                     }, 10000); // 10000 milliseconds = 10 seconds

                     // Prevent accidental refresh/close
                     window.paymentConfirmed = true;
                     Swal.fire({
                        title: "Payment has been initiated",
                        text: " Kindly complete the process at your earliest convenience.",
                        icon: "success",
                        timer: 2000, // 5 seconds
                        timerProgressBar: true, // Show progress bar for the timer
                     }).then(() => {
                        showCountdownModal();
                        $('#cancel-payment-div').show();
                     });

                  } else {
                     $('#' + button).prop('disabled', false).html(`<i class="fa fa-qrcode"></i> Collect Payment`);
                     if (!wasDelButtonDisabled) {
                        $(delButton).prop('disabled', false);
                     }

                     Swal.fire({
                        title: "Payment Request Failed",
                        text: 'Request ID not received.',
                        icon: "error"
                     });
                  }
               } else {
                  $('#' + button).prop('disabled', false).html(`<i class="fa fa-qrcode"></i> Collect Payment`);
                  if (!wasDelButtonDisabled) {
                     $(delButton).prop('disabled', false);
                  }

                  Swal.fire({
                     title: "Payment Request Failed",
                     text: 'Failed to Initiate payment',
                     icon: "error"
                  });
                  console.log(response.error);
               }
            },
            error: function(jqXHR, textStatus, errorThrown) {
               $('#' + button).prop('disabled', false).html(`<i class="fa fa-qrcode"></i> Collect Payment`);
               if (!wasDelButtonDisabled) {
                  $(delButton).prop('disabled', false);
               }

               Swal.fire({
                  title: "Request Failed",
                  text: textStatus === 'timeout'
                     ? 'Server timeout. Please try again.'
                     : 'Server error. Please try again.',
                  icon: "error"
               });

               console.log("AJAX Error: " + textStatus + ": " + errorThrown);
            }
		 });
   }

   function check_icici_pos_manchine_payment_status(requestId, val, amount, branch_id, appointment_id, payment_type, patient_type, billNo, formData) {
		return new Promise(function(resolve, reject) {
			$.ajax({
				url: "<?php echo base_url('admin/ajaxdata/check_icic_payment_status') ?>",
				type: "post",
				data: {
					"branch_id": branch_id,
               "requestId": requestId,
               "appointment_id": appointment_id,
               "payment_type": payment_type,
               "patient_type": patient_type,
               "billNo": billNo,
               "formData": formData,
				},
				success: function(response) {
					resolve(response); // Resolve the promise with the response
				},
				error: function(jqXHR, textStatus, errorThrown) {
					reject("AJAX Error: " + textStatus + ": " + errorThrown); // Reject the promise if there's an error
				}
			});
		});
	}

   let countdownInterval;

   function showCountdownModal() {
      const countdownTime = 170; // 10 minutes in seconds
      let timeLeft = countdownTime;

      $('#countdownModal').modal({
         backdrop:'static',
         keyboard: false  
      });

      clearInterval(countdownInterval);

      countdownInterval = setInterval(() => {
         if (timeLeft <= 0) {
            clearInterval(countdownInterval);
            $('#countdownModal').modal('hide');
         } else {
            timeLeft--;
            updateCountdown(timeLeft, countdownTime);
         }
      }, 1000);
   }

   function updateCountdown(timeLeft, countdownTime) {
      const minutes = Math.floor(timeLeft / 60);
      const seconds = timeLeft % 60;
      $('#countdownTimer').text(
      `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`
      );

      // Progress percentage increases from 0% to 100%
      const progressPercentage = ((countdownTime - timeLeft) / countdownTime) * 100;
      $('#progressBar').css('width', `${progressPercentage}%`);
   }

   $(document).on('click', '.addpaymenttoorder-btn', function() {

         var formdata = $(this).attr('data-formdata');
         var payload  = $(this).attr('data-razarpay_receipt');
         var amount  = $(this).attr('data-amount');
         var params   = {};
         $.each(formdata.split('&'), function() {
         var pair = this.split('=');
         var key = decodeURIComponent(pair[0]);
         var value = decodeURIComponent(pair[1] || '');
         params[key] = value;
         });

         // console.log('formdata',params);
         var payment_method = params.payment_method;
         var transaction_id = $(this).attr('data-transaction_id');
         $("#transaction").val(transaction_id);
         $("#payment_method").val(payment_method);
         $("#payment_payload").val(payload);
         $('input[name=depositAdvanceAmount]').val(amount)

   });

   // ## Payment Split Logic -- UI ##

   $(document).on('click', '.adv_addMorePaymentMedicine', function() {

      let recieved_amount = $('#depositAdvanceAmount').val() || 0;

      if(Number(recieved_amount) <= 0) {
         Swal.fire('Info', 'Please enter a valid deposit amount first.', 'info');
         return false;
      }

      var firstAmt = $('.adv_amountFirstHalf').val();
      var layout_id = $(this).attr('data-layout');

      let firstMode   = $('#adv_order_payment_mode_' + layout_id);
      let firstMethod = $('#adv_payment_method_' + layout_id);
      let firstTxn    = $('#adv_transaction_id_' + layout_id);
      let firstAmount = $('#adv_amount_' + layout_id);

      // ---------- FIRST ROW VALIDATION ----------

      if(firstMethod.val() == '') {
            Swal.fire('Info', `Please select payment method for first half.`, 'info');
            firstMethod.focus();
            return false;
      }

      if(Number(firstAmt) > Number(recieved_amount) ){
            Swal.fire('Info', `Amount must be less than or equal to ${recieved_amount}.`, 'info');
            return false;
      } else if(Number(firstAmt) <= 0 ){
            Swal.fire('Info', `Amount must be greater than 0.`, 'info');
            return false;
      }

      if (Number(firstAmt) >= Number(recieved_amount)) {

            Swal.fire(
               'Info',
               `Split payment cannot be added. First payment already equals/exceeds ${recieved_amount}.`,
               'info'
            );

            return false;
      }

      // ---------- ADD SECOND ROW ----------

      let selector = $("#adv_addMorePaymentTr_" + layout_id); 
      let selector2 = $("#adv_addMorePaymentTr_1_" + layout_id);
      let html = '<option value="">--Select--</option>';
      if($(selector).hasClass('d-none')) {
            // $(selector).removeClass('d-none').addClass('d-flex');
            $(selector).removeClass('d-none');
            $(selector)
               .find(`
                     select:not([name="payment[other_method][]"]),
                     input:not(
                        [name="payment[rrNumber][]"],
                        [name="payment[paymentCardBrand][]"],
                        [name="payment[paymentCardType][]"],
                        [name="payment[paymentMode][]"]
                     )
               `).addClass('required');

            $(selector).find('select[name="payment[payment_mode][]"]').val('').trigger('change');
            $(selector).find('select[name="payment[payment_method][]"]').val('').html(html); //.trigger('change')
            $(selector).find('.adv_pushOrder').addClass('d-none');

            $(selector).find('#adv_mode_div_1_' + layout_id).addClass('col-md-3').removeClass('col-md-2');
            $(selector).find('#adv_payment_method_div_1_' + layout_id).addClass('col-md-3').removeClass('col-md-2');
            $(selector).find('#adv_other_method_div_1_' + layout_id).addClass('d-none');

            // lock first row
            firstAmount.attr('readonly', true);
            // if(firstMode.val() == 'offline'){
               firstMode.css({
                  'pointer-events': 'none',
                  'background-color': '#e9ecef'
               });
               firstMethod.css({
                  'pointer-events': 'none',
                  'background-color': '#e9ecef'
               });
            // }


            if(firstAmt == 0) {
               $(selector).find('.adv_amountSecondHalf').val(recieved_amount);
            }
            else if(Number(firstAmt) > 0 && Number(firstAmt) < Number(recieved_amount)) {
               $(selector).find('.adv_amountSecondHalf').val(Number(recieved_amount) - Number(firstAmt));
            }
            else {
               $(selector).find('.adv_amountSecondHalf').val(0);
            }

      } else if($(selector2).hasClass('d-none')) {
            // ---------- SECOND + FIRST VALIDATION ----------
            var secondAmt = $('.adv_amountSecondHalf').val();
            if(secondAmt <= 0 ){
               Swal.fire('Info', `Amount must be greater than 0.`, 'info');
               return false;
            }
            let usedAmount = Number(firstAmt) + Number(secondAmt);

            if($('#adv_payment_method_1_' + layout_id).val() == '') {
               Swal.fire('Info', `Please select payment method for second half.`, 'info');
               $('#adv_payment_method_1_' + layout_id).focus();
               return false;
            }
            else if (usedAmount >= recieved_amount) {

               Swal.fire(
                  'Info',
                  `First + Second payment already equals/exceeds ${recieved_amount}.`,
                  'info'
               );

               return false;
            }
            
            $('#adv_order_payment_mode_1_' + layout_id).css({
               'pointer-events': 'none',
               'background-color': '#e9ecef'
            });
            $('#adv_payment_method_1_' + layout_id).css({
               'pointer-events': 'none',
               'background-color': '#e9ecef'
            });
            $('.adv_amountSecondHalf').attr('readonly', true);
            $('.adv_deleteAddRow').prop('disabled', true);

            // $(selector2).removeClass('d-none').addClass('d-flex');
            $(selector2).removeClass('d-none');
            $(selector2)
               .find(`
                     select:not([name="payment[other_method][]"]),
                     input:not(
                        [name="payment[rrNumber][]"],
                        [name="payment[paymentCardBrand][]"],
                        [name="payment[paymentCardType][]"],
                        [name="payment[paymentMode][]"]
                     )
               `).addClass('required');

            $(selector2).find('select[name="payment[payment_mode][]"]').val('').trigger('change');
            $(selector2).find('select[name="payment[payment_method][]"]').val('').html(html); // .trigger('change')
            $(selector2).find('.adv_pushOrder').addClass('d-none');

            $(selector2).find('#adv_mode_div_2_' + layout_id).addClass('col-md-3').removeClass('col-md-2');
            $(selector2).find('#adv_payment_method_div_2_' + layout_id).addClass('col-md-3').removeClass('col-md-2');
            $(selector2).find('#adv_other_method_div_2_' + layout_id).addClass('d-none');


            $(selector2).find('.adv_amountThirdHalf').val(Number(recieved_amount) - Number(firstAmt) - Number(secondAmt)).attr('readonly', true);

            $(this).hide();
            
      }
   });

   $(document).on('click', '.adv_deleteAddRow', function() { 
      let layout_id = $(this).attr('data-layout');
      var prevTrans = $('#adv_transaction_id_' + layout_id).val();
      var prevMethod = $('#adv_payment_method_' + layout_id).val();
      let html = '<option value="">--Select--</option>';

      if((prevMethod == 'razarpay_pos_mancine' || prevMethod == 'PayU' || prevMethod == 'icici_pos_machine') && prevTrans != '') {
      } else {
            $('#adv_order_payment_mode_' + layout_id).css({
               'pointer-events': 'auto',
               'background-color': '#fff'
            });
            $('#adv_payment_method_' + layout_id).css({
               'pointer-events': 'auto',
               'background-color': '#fff'
            });
            $('.adv_amountFirstHalf').removeAttr('readonly');
      }

      var parent = $(this).attr('data-parent'); 
      let selector = $(parent); 
      // $(selector).addClass('d-none').removeClass('d-flex');
      $(selector).addClass('d-none');
      $(selector).find('select, input').removeClass('required');
      $(selector).find('select, input').css({ border: '1px solid #ced4da' });

      $(selector).find('select[name="payment[payment_mode][]"]').val('').trigger('change');
      $(selector).find('select[name="payment[payment_method][]"]').val('').html(html); //.trigger('change')
      $(selector).find('.adv_pushOrder').addClass('d-none');

      $(selector).find('#adv_mode_div_1_' + layout_id).addClass('col-md-3').removeClass('col-md-2');
      $(selector).find('#adv_payment_method_div_1_' + layout_id).addClass('col-md-3').removeClass('col-md-2');
      $(selector).find('#adv_other_method_div_1_' + layout_id).addClass('d-none');
   });

   $(document).on('click', '.adv_deleteAddRow1', function() { 
      let layout_id = $(this).attr('data-layout');
      var prevTrans = $('#adv_transaction_id_1_' + layout_id).val();
      var prevMethod = $('#adv_payment_method_1_' + layout_id).val();
      let html = '<option value="">--Select--</option>';

      if((prevMethod == 'razarpay_pos_mancine' || prevMethod == 'PayU' || prevMethod == 'icici_pos_machine') && prevTrans != '') {
      } else {
            $('.adv_deleteAddRow').removeAttr('disabled');
            $('#adv_order_payment_mode_1_' + layout_id).css({
               'pointer-events': 'auto',
               'background-color': '#fff'
            });
            $('#adv_payment_method_1_' + layout_id).css({
               'pointer-events': 'auto',
               'background-color': '#fff'
            });
            $('.adv_amountSecondHalf').removeAttr('readonly');
      }

      var parent = $(this).attr('data-parent'); 
      let selector = $(parent); 
      // $(selector).addClass('d-none').removeClass('d-flex');
      $(selector).addClass('d-none');
      $(selector).find('select, input').removeClass('required');
      $(selector).find('select, input').css({ border: '1px solid #ced4da' });

      $(selector).find('select[name="payment[payment_mode][]"]').val('').trigger('change');
      $(selector).find('select[name="payment[payment_method][]"]').val('').html(html); // .trigger('change')
      $(selector).find('.adv_pushOrder').addClass('d-none');

      $(selector).find('#adv_mode_div_2_' + layout_id).addClass('col-md-3').removeClass('col-md-2');
      $(selector).find('#adv_payment_method_div_2_' + layout_id).addClass('col-md-3').removeClass('col-md-2');
      $(selector).find('#adv_other_method_div_2_' + layout_id).addClass('d-none');
      
      $('.adv_addMorePaymentMedicine').show();
   });

   $(document).delegate('.adv_payment_method', "change", function() {
      var val 		   = $(this).val();
      var mode       = $(this).attr('data-mode');
      var button     = $(this).attr('data-button');
      let target     = $(this).attr('data-target');
      let next_method = $(this).attr('data-next_method');
      let parent = $(this).attr('data-parent');
      let mode_parent = $(this).attr('data-mode_parent');

      // console.log('mode', mode, 'val', val, 'button', button);

      if((val == 'razarpay_pos_mancine') || (val == 'icici_pos_machine')){
         $(button).removeClass('d-none');
         // $(mode).val('online').change();
         $(target).val('').attr('readonly', true);
      } else if(val == 'PayU') {
         var data_amount = $(this).attr('data-amount');
         amount = $(data_amount).val();

         if(amount <= 0){
               Swal.fire("Warning", "Please enter valid amount", "warning");
               return false;
         }

         $('#adv_payuModal').modal({
               backdrop: 'static',
               keyboard: false
         });
         $('#adv_payuModal').modal('show');
         advResetPayUModal();
         let method = $(this).attr('data-method');
         let delButton = $(this).attr('data-delButton');

         // $(mode).val('online').change();
         $(target).val('').attr('readonly', true);

         // pass to modal buttons
         $('#adv_payuQrBtn').attr('data-mode', mode).attr('data-method', method).attr('data-target', target).attr('data-amount', data_amount).attr('data-delButton', delButton);
         $('#adv_payuPhoneBtn').attr('data-mode', mode).attr('data-method', method).attr('data-target', target).attr('data-amount', data_amount).attr('data-delButton', delButton);
         $('#adv_payuCancel').attr('data-method', method);

      } else {
         $(button).addClass('d-none');
         $(target).removeAttr('readonly');
      }

      if($(this).val() === 'Cash') {
         $(parent).addClass('col-md-3').removeClass('col-md-2');
         $(mode_parent).addClass('col-md-3').removeClass('col-md-2');
         $(next_method).addClass('d-none');
         $(mode).val('offline').change();
         $(this).closest('.row').find('input[name="payment[transaction_id][]"]').removeClass('required').removeAttr('required');
      } else if($(this).val() === 'Other') {
         $(parent).removeClass('col-md-3').addClass('col-md-2');
         $(mode_parent).removeClass('col-md-3').addClass('col-md-2');
         $(next_method).removeClass('d-none');
         // $(mode).val('online').change();
         <?php if(is_franchise($branch_id)) { ?>
         $(this).closest('.row').find('input[name="payment[transaction_id][]"]').addClass('required').attr('required', 'required');
         <?php } else { ?>
         $(this).closest('.row').find('input[name="payment[transaction_id][]"]').removeClass('required').removeAttr('required');
         <?php } ?>
      } else {
         $(parent).addClass('col-md-3').removeClass('col-md-2');
         $(mode_parent).addClass('col-md-3').removeClass('col-md-2');
         $(next_method).addClass('d-none');
         $(this).closest('.row').find('input[name="payment[transaction_id][]"]').addClass('required').attr('required', 'required');
      }
   });

   function advResetPayUModal() {
      $('#adv_payuModal .btn-close, #adv_payuModal .close').remove();
      $('#adv_payuStatusMessage').addClass('d-none').text('');
      $('#adv_payuOptions').show();
      $('#adv_payuQrSection, #adv_payuPhoneSection').hide();
   }

   function adv_resetField(button) {

      let method = $(button).attr('data-method');

      // console.log('Cancel clicked, resetting method:', method);

      $(method).val('').trigger('change');

      // close ONLY current modal
      $(button)
         .closest('.modal')
         .modal('hide');

      setTimeout(() => {
         if ($('#bootstrapPopup').hasClass('show')) {

            $('body').addClass('modal-open');

         }
      }, 2000);

   }

   $('#depositAdvanceAmount').on('input', function() {
      $firstAmt = $('.adv_amountFirstHalf');

      if(!$firstAmt.prop('readonly')){
         $firstAmt.val($(this).val());
         // return;
      }

      // ## Completed Payment Amount ##
      let paymentTotal = 0;
      $('#depositAdvanceAmountAmount').find('input[name="payment[amount][]"].required:visible[readonly]').each(function () {

            paymentTotal += parseFloat($(this).val()) || 0;

      });

      let currVal = $(this).val() || 0;
      if(parseFloat(currVal) < paymentTotal) {
         $(this).next('.error').remove();

         $(this).after(
            `<span class='error'>Enter Minimum Amount ${paymentTotal}</span>`
         );
         
      } else {
         $(this).next('.error').remove();
      }

      if (!$(this).val() || ($(this).val() <= 0)) { $('.adv_amount-display').hide().text(''); } else { amountInWords($(this).val(), '.adv_amount-display'); }
   });

   // ## Payment Split Logic ##
   function calculateSplitAmount(changedInput) {

      let totalAmount = $('#depositAdvanceAmount').val() || 0;

      let inputs = $('#depositAdvanceAmountAmount').find('input[name="payment[amount][]"].required:visible');

      let currentIndex = inputs.index(changedInput);

      let currentValue = parseInt($(changedInput).val()) || 0;

      // Total used before current input
      let usedAmount = 0;

      inputs.each(function(index) {

            if(index < currentIndex) {

               usedAmount += parseInt($(this).val()) || 0;

            }

      });

      // Remaining amount after current input
      let remainingAmount = totalAmount - (usedAmount + currentValue);

      if(remainingAmount < 0) {

            remainingAmount = 0;

      }

      // Set next input amount automatically
      let nextInput = inputs.eq(currentIndex + 1);

      if(nextInput.length) {

            nextInput.val(remainingAmount);

      }

      // Final total check
      let totalEntered = 0;

      inputs.each(function () {

            totalEntered += parseInt($(this).val()) || 0;

      });

      $('.cf_btn').prop('disabled', totalEntered > totalAmount);
   }

   $(document).on(
      'input keyup',
      'input[name="payment[amount][]"]',
      function () {

            calculateSplitAmount(this);

      }
   );

   
   $(document).delegate('.adv_pushOrder', "click", function() {
         var method = $(this).attr('data-method');
         var payment_method = $(method).val();
         if((payment_method != 'razarpay_pos_mancine') && (payment_method != 'icici_pos_machine')){
            // console.log('false');
            return false;
         }

         let totalAmount = parseInt($('#depositAdvanceAmount').val()) || 0;

         if(totalAmount <= 0) {
            Swal.fire('Info', 'Please enter a valid deposit amount first.', 'info');
            return false;
         }
         
         // ## Pay Complete Amount ##
         let paymentTotal = 0;

         $('#depositAdvanceAmountAmount').find('input[name="payment[amount][]"].required:visible').each(function () {

            paymentTotal += parseInt($(this).val()) || 0;

         });

         if(paymentTotal > totalAmount){
            Swal.fire("Warning", "Please enter amount equal to total payable amount", "warning");
            return false;
         }

         var data_amount = $(this).attr('data-amount');
         amount = $(data_amount).val();

         if(amount <= 0){
            Swal.fire("Warning", "Please enter valid amount", "warning");
            return false;
         }

         button              = $(this).attr('id');
         delButton           = $(this).attr('data-button');
         var target              = $(this).attr('data-target');
         var rrn                 = $(this).attr('data-rrn');
         var paymentCardBrand    = $(this).attr('data-paymentCardBrand');
         var paymentCardType     = $(this).attr('data-paymentCardType');
         var paymentMode         = $(this).attr('data-paymentMode');
         var mode                = $(this).attr('data-mode');

         Swal.fire({
            title: "Are you sure?",
            text: "You are about to initiate the payment process.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, proceed!",
            cancelButtonText: "No, cancel!"
         }).then((result) => {
            if (result.isConfirmed) {
            // if (confirm("Are you sure?")) {
               // Add your action logic here
               var payment_type;
      
               var branch_id       	   = "<?php echo $this->session->userdata('login_branch'); ?>";
               var uhid       			= "<?php echo $appointment['uhid']; ?>";
               var contact_number      = "<?php echo $appointment['contact_number']; ?>";
               var appointment_id      = "<?php echo $appointment['id']; ?>";
               var patient_type      = "<?php echo $patient_type; ?>";

               var payment_type      	= "wallet_advance_amount";
               var formData            = $("#depositAdvanceAmountAmount").serialize();
               
               if(payment_method == 'razarpay_pos_mancine'){
                  razarpayPayInit(payment_method, amount, branch_id, uhid, contact_number, appointment_id, patient_type, payment_type, formData, target, mode, method, data_amount, button, delButton, rrn, paymentCardBrand, paymentCardType, paymentMode);
               } else if(payment_method == 'icici_pos_machine') {
                  ICICIPosMachineInitiated(payment_method, amount, branch_id, uhid, contact_number, appointment_id, patient_type, payment_type, formData, target, mode, method, data_amount, button, delButton, rrn, paymentCardBrand, paymentCardType, paymentMode);
               }
         
            }
            
            // else{
            //    $('.modal-footer').find('button[type="submit"]').prop('disabled', false);

            //    $('#transaction').prop('required', true);
            //    $('#transaction').siblings('label').children('.cred').text('*');
            //    $('#transaction').prop('aria-invalid', true);
            //    $('#transaction').rules('add', {
            //       required: true,
            //       minlength: 6
            //    });
            // }
      });
   });

   $('#adv_save').click(function(e) {
      e.preventDefault(); 
      // ## Finish Online Payment First Logic ##
      let invalidPayment = false;
      $('#depositAdvanceAmountAmount').find('select[name="payment[payment_method][]"].required:visible').each(function () {

         let method = $(this).val();

         // Check only selected required methods
         if (
               method == 'razarpay_pos_mancine' ||
               method == 'PayU' ||
               method == 'icici_pos_machine'
         ) {

               let transactionId = $(this)
                  .closest('.row')
                  .find('input[name="payment[transaction_id][]"]');

               if (
                  $.trim(transactionId.val()) == '' ||
                  !transactionId.prop('readonly')
               ) {

                  invalidPayment = true;

                  return false; // break loop
               }
         }
      });

      if (invalidPayment) {

         Swal.fire(
               'Info',
               'Complete all selected payments first.',
               'warning'
         );

         return false;
      }

      let isRequired = false;
      $('#depositAdvanceAmountAmount').find('.required').each(function(index, value) {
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
         Swal.fire(
               'Info',
               'Fill all required fields.',
               'warning'
         );

         return false;
      }

      // ## Pay Complete Amount ##
      let paymentTotal = 0;

      $('#depositAdvanceAmountAmount').find('input[name="payment[amount][]"].required:visible').each(function () {

         paymentTotal += parseFloat($(this).val()) || 0;

      });

      if (Number(paymentTotal) !== Number($('#depositAdvanceAmount').val())) {

         Swal.fire(
               'Info',
               'Complete full payment amount to proceed.',
               'warning'
         );

         return false;
      }

      $(this).prop('disabled', true);

      const amount = $('#depositAdvanceAmount').val();
      const amountWords = $('.adv_amount-display').text();

      Swal.fire({
         title: 'Confirm Payment',
         html: `
            <div style="font-size:16px;">
               Are you sure you want to add
               <strong>₹${amount}</strong>?
               <br>
               <span style="color:#555;font-weight:bold;">
                  ${amountWords}
               </span>
            </div>
         `,
         showCancelButton: true,
         confirmButtonText: 'Yes, Add Amount',
         cancelButtonText: 'Cancel',
         allowOutsideClick: false,
         allowEscapeKey: false
      }).then((result) => {

         if (result.isConfirmed) {

            window.paymentConfirmed = false;
         
            $('#depositAdvanceAmountAmount').submit();

         } else {

            // Re-enable button if user cancels
            $(this).prop('disabled', false);
         }

      });

   });

   // window.paymentConfirmed = false;

   // window.onbeforeunload = function () {
   //    if (window.paymentConfirmed) {
   //          return "Payment already captured. Please complete invoice process.";
   //    }
   // };

   <?php if(is_franchise($branch_id)) { ?>
   // ========================== SUCCESS payments auto show ===========================
   var adv_razorpayPayments = [];

   var adv_payuPayments = [];

   var adv_iciciPayments = [];

   function lockPaymentRow(
      modeSelector,
      methodSelector,
      txnSelector,
      rrSelector,
      paymentCardBrandSelector,
      paymentCardTypeSelector,
      paymentModeSelector,
      amountSelector,
      method,
      txnId,
      rrNumber,
      paymentCardBrand,
      paymentCardType,
      paymentMode,
      amount,
      deleteBtn
   ){

      $(modeSelector)
         .val('online')
         .css({
               'pointer-events':'none',
               'background-color':'#e9ecef'
         });

      let $method = $(methodSelector);

      /*
         add paid option if select was emptied
      */
      if(
         method
         &&
         $method.find(
               'option[value="'+method+'"]'
         ).length === 0
      ){
         if(method == 'razarpay_pos_mancine'){
            method_ = 'Razorpay Pos Machine';
         } else if(method == 'icici_pos_machine'){
            method_ = 'ICICI Pos Machine';
         } else {
            method_ = method;
         }
         $method.append(
            '<option value="'+method+'">'
               + method_ +
            '</option>'
         );
      }

      $method
         .val(method)
         .css({
               'pointer-events':'none',
               'background-color':'#e9ecef'
         });

      $(txnSelector)
         .val(txnId)
         .prop('readonly',true);

      if(rrSelector){

         $(rrSelector)
               .val(rrNumber || '');

      }
      if(paymentCardBrandSelector){

         $(paymentCardBrandSelector)
               .val(paymentCardBrand || '');

      }
      if(paymentCardTypeSelector){

         $(paymentCardTypeSelector)
               .val(paymentCardType || '');

      }
      if(paymentModeSelector){

         $(paymentModeSelector)
               .val(paymentMode || '');

      }

      $(amountSelector)
         .val(amount)
         .prop('readonly',true);

      if(deleteBtn){

         $(deleteBtn)
               .prop('disabled',true);

      }

   }

   $(document).ready(function(){

      var id = "<?php echo $appointment['id']; ?>";

      var payment_type = 'wallet_advance_amount';
      
      var branch_id= "<?php echo $this->session->userdata('login_branch'); ?>";

      $.ajax({
            url: "<?php echo base_url('admin/ajaxdata/getDonePaymentStatus') ?>",
            type:'POST',
            dataType:'json',
            data:{
               id: id,
               payment_type: payment_type,
               branch_id: branch_id,
               patient_type: "<?php echo $patient_type; ?>"
            },
            success:function(res){

               if(!res.status){
                  return;
               }

               $wallet_data = res.wallet_formdata;
               if ($wallet_data && $wallet_data.depositAdvanceAmount) {

                  $('#depositAdvanceAmount').val($wallet_data.depositAdvanceAmount); //.attr('readonly', 'readonly');
                  $('#adv_remark').val($wallet_data.remark);

               }

               adv_razorpayPayments =
                  res.razorpay || [];

               adv_payuPayments =
                  res.payu || [];

               adv_iciciPayments =
                  res.icici || [];

               buildPaymentRows();

            }
      });
   });

   function buildPaymentRows(){

      var layout='<?= $layout ?>';

      let payloads=[];

      let icici_payloads=[];

      let allPayments=[];

      /*
            Normalize Razorpay
      */

      adv_razorpayPayments.forEach(function(p){

            allPayments.push({

               provider:'razorpay',

               method:'razarpay_pos_mancine',

               txnId:p.txnId,

               rrNumber:p.rrNumber || '',

               paymentCardBrand:p.paymentCardBrand || '',
                
               paymentCardType:p.paymentCardType || '',
               
               paymentMode:p.paymentMode || '',

               amount:p.amount,

               payload:p.payload

            });

      });

      /*
            Normalize PayU
      */

      adv_payuPayments.forEach(function(p){

            allPayments.push({

               provider:'payu',

               method:'PayU',

               txnId:p.transaction_id,

               rrNumber:p.rrNumber || '',

               paymentCardBrand:p.paymentCardBrand || '',
                
               paymentCardType:p.paymentCardType || '',
               
               paymentMode:p.paymentMode || '',

               amount:p.amount,

               payload:p.payu_payload

            });

      });

      /*
            Normalize ICICI
      */
      adv_iciciPayments.forEach(function(p){

            allPayments.push({

               provider: 'icici',

               method: 'icici_pos_machine',

               txnId: p.txnId,

               requestId: p.requestId,

               rrNumber: p.rrNumber || '',

               paymentCardBrand: p.paymentCardBrand || '',

               paymentCardType: '',

               paymentMode: p.paymentMode || '',

               amount: p.amount,

               payload: p.payload

            });

      });

      if(!allPayments.length){

            return;

      } else if (allPayments.length === 3){
         
            $('#depositAdvanceAmount').prop('readonly', true);

      }

      var rowMap=[

            {

               mode:'#adv_order_payment_mode_'+layout,
               method:'#adv_payment_method_'+layout,
               txn:'#adv_transaction_id_'+layout,
               rr:'#adv_rrNumber_'+layout,
               paymentCardBrand:'#adv_paymentCardBrand_'+layout,
               paymentCardType:'#adv_paymentCardType_'+layout,
               paymentMode:'#adv_paymentMode_'+layout,
               amount:'#adv_amount_'+layout,
               deleteBtn:''

            },

            {

               mode:'#adv_order_payment_mode_1_'+layout,
               method:'#adv_payment_method_1_'+layout,
               txn:'#adv_transaction_id_1_'+layout,
               rr:'#adv_rrNumber_1_'+layout,
               paymentCardBrand:'#adv_paymentCardBrand_1_'+layout,
               paymentCardType:'#adv_paymentCardType_1_'+layout,
               paymentMode:'#adv_paymentMode_1_'+layout,
               amount:'#adv_amount_1_'+layout,
               deleteBtn:'.adv_deleteAddRow'

            },

            {

               mode:'#adv_order_payment_mode_2_'+layout,
               method:'#adv_payment_method_2_'+layout,
               txn:'#adv_transaction_id_2_'+layout,
               rr:'#adv_rrNumber_2_'+layout,
               paymentCardBrand:'#adv_paymentCardBrand_2_'+layout,
               paymentCardType:'#adv_paymentCardType_2_'+layout,
               paymentMode:'#adv_paymentMode_2_'+layout,
               amount:'#adv_amount_2_'+layout,
               deleteBtn:'.adv_deleteAddRow1'

            }

      ];

      allPayments.forEach(function(payment,index){

            if(index>2){

               return;

            }

            if(index==1){

               enableSplitRow('#adv_addMorePaymentTr_'+layout);

            }

            if(index==2){

               enableSplitRow('#adv_addMorePaymentTr_'+layout);

               enableSplitRow('#adv_addMorePaymentTr_1_'+layout);

            }

            let row=rowMap[index];

            lockPaymentRow(

                row.mode,
                row.method,
                row.txn,
                row.rr,

                row.paymentCardBrand,
                row.paymentCardType,
                row.paymentMode,

                row.amount,

                payment.method,
                payment.txnId,
                payment.rrNumber,

                payment.paymentCardBrand,
                payment.paymentCardType,
                payment.paymentMode,

                payment.amount,

                row.deleteBtn
            );

            /*
               payload rebuild -- razorpay payload
            */

            if(
               payment.provider === 'razorpay'
               &&
               payment.payload
            ){

               try{

                  payloads.push(

                        typeof payment.payload==='string'
                           ? JSON.parse(payment.payload)
                           : payment.payload

                  );

               }
               catch(e){

                  console.log(
                        'payload parse failed'
                  );

               }

            }

            /*
               payload rebuild -- icici payload
            */

            if(
               payment.provider === 'icici'
               &&
               payment.payload
            ){

               try{

                  icici_payloads.push(

                        typeof payment.payload==='string'
                           ? JSON.parse(payment.payload)
                           : payment.payload

                  );

               }
               catch(e){

                  console.log(
                        'icici payload parse failed'
                  );

               }

            }

      });

      $("#adv_payment_payload")
            .val(
               JSON.stringify(payloads)
            );

      $("#adv_icici_payment_payload")
            .val(
               JSON.stringify(icici_payloads)
            );

   }

   function enableSplitRow(selector){

      $(selector)
            .removeClass('d-none');
            // .addClass('d-flex');

      $(selector)
         .find(`
               select:not([name="payment[other_method][]"]),
               input:not(
                  [name="payment[rrNumber][]"],
                  [name="payment[paymentCardBrand][]"],
                  [name="payment[paymentCardType][]"],
                  [name="payment[paymentMode][]"]
               )
         `).addClass('required');

      if(selector == '#addMorePaymentTr_1_'+'<?= $layout ?>') {

         $('.addMorePaymentMedicine').hide();

      }

   }
   <?php } ?>

   $(document).ready(function() {
      $('.adv_payment_method').html('<option value="">--Select--</option>');
   });

   $(document).on('change', '.adv_payment__mode', function () {

      let mode = $(this).val();

      let parent      = $(this).attr('data-parent');
      let method      = $(this).attr('data-method');
      let button      = $(this).attr('data-button');
      let method_div  = $(this).attr('data-method_div');
      let next_method = $(this).attr('data-next_method');
      let target      = $(this).attr('data-target');

      let html = '<option value="">--Select--</option>';

      if (mode == 'offline') {

         html += '<option value="Cash">Cash</option>';

         $(parent).addClass('col-md-3').removeClass('col-md-2');
         $(method_div).addClass('col-md-3').removeClass('col-md-2');
         $(next_method).addClass('d-none');
         $(button).addClass('d-none');

         // NO trigger here
         $(method).html(html).val('Cash');

         $(target)
               .val('')
               .prop('readonly', true)
               .removeClass('required')
               .removeAttr('required');

      }
      else if (mode == 'online') {

         html += `
               <?php if($machine_count > 0){ ?>
               <option value="razarpay_pos_mancine">
                  Razarpay Pos Machine
               </option>
               <?php } if($ic_machine_count > 0) { ?>
               <option value="icici_pos_machine">
                  ICICI Pos Machine
               </option>
               <?php } if(is_franchise($branch_id)) { ?>

               <option value="PayU">PayU</option>
               <?php } ?>
               <option value="Other">Other</option>
         `;

         $(method).html(html);

         $(target)
               .val('')
               .removeAttr('readonly');
      }

   });
</script>