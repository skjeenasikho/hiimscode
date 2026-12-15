<style>
   form#depositPendingAmount table tr th {font-size: 12px;}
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
</style>
<?php

$CI =& get_instance();
$CI->load->model('Branch_model');

$branch_id = $this->session->userdata('login_branch');

$branchName = '';
if (!empty($appointment['branch_id'])) {
   $branch = $CI->Branch_model->get_branch($appointment['branch_id']);
   if (!empty($branch)) {
      $branchName = $branch['name'];
   }
}
$CI =& get_instance();
$group_id = $CI->session->userdata('group_id');

$paymentTypeMap ='wallet_fee';
$paymentType = isset($paymentTypeMap) ? $paymentTypeMap : '';
$lastSegment = end(explode('/', trim(parse_url(urldecode($this->input->get('back')), PHP_URL_PATH), '/')));
$layout = 'wallet_fee';

?>
<script>
    var UHID          = "<?php echo $this->input->get('uid'); ?>";
    var patientName   = "<?php echo addslashes($name->patient); ?>";
    var patientPhone  = "<?php echo $name->contact_number; ?>";
   // var payableAmount = 1;
    var branch        = "<?php echo $branchName; ?>";
    var paymentType   = "<?php echo $paymentType; ?>";
    var PAYU_REF_ID   = "<?php echo $lastSegment; ?>";
</script>
<div class="modal fade" id="walletAddCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" data-backdrop="static" data-keyboard="false">
   <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLongTitle">Add Shuddhi Sankalp Package</h5>
            <button type="button" class="close close_btn" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <form action="<?= base_url('wallet/paymentDeposit') ?>" class="form-horizontal walletPaymentForm" id="walletPaymentForm" enctype="multipart/form-data" method="post" <?= $ipd_process == 1 ? 'target="_blank"' : '' ?> accept-charset="utf-8">
            <div class="modal-body">
               <?php crsfToken(); ?>
               <input type="hidden" name="patient_id" value="<?= $_GET['uid']; ?>" />
               <input type="hidden" name="reference_id" value="<?= $appointment['id'] ?>">
               <input type="hidden" name="reference_type" value="<?= $layout ?>">
               <input type="hidden" name="ipd_process" value="<?= $ipd_process ?>">
               <div class="row">
                  <!-- first col  -->
                  <div class="col-md-4">
                     <div class="form-group">
                        <label for="payment_category_id" class="control-label">Packages<span class="cred">*</span></label>
                        <select name="package_id" id="package" class="form-control" required="">
                           <option value="">--Select--</option>
                           <?php  
                              if( $package ){
                                 foreach($package as $key => $value){ ?>
                                    <option value="<?= $value->id ?>" data-packagetype="<?= $value->type ?>" data-amount="<?= $value->amount ?>" data-discount="<?= $value->discount ?>" data-totalamount="<?= $value->totalamount ?>" data-discountbenifit="<?= htmlspecialchars($value->discountBenefit) ?>" data-installment="<?= $value->installment ?>" data-installment_number="<?= $value->installment_number ?>" data-campaign="<?= $value->campaign ?>"  data-isdiabetespack="<?= $value->isDiabetesPack ?>" data-sanklp_type="<?= $value->sanklp_type ?>" data-min="<?= $value->min ?>" data-max="<?= $value->max ?>" data-benefit="<?= $value->benefit ?>" ><?= "{$value->type}"?></option>
                              <?php }
                              }
                           ?>
                        </select>
                        <input type='hidden' name='sanklp_type' value='' id="sanklp_type" />
                     </div>
                        
                     <div class="form-group cgmInstall d-none">
                        <label for="price" class="control-label">CGM Installation<span class="cred">*</span></label>
                        <select class="form-control" name="cgm" required id="cgm_ins">
                              <option value=''>--Select--</option>
                              <option value='At_Home'>At Home</option>
                              <option value='At_Clinic'>At Clinic</option>
                        </select>
                     </div>
                     
                     <div class="form-group ">
                        <label for="price" class="control-label">Staff Name</label>
                        <input type="text" name="staff_name" value="" class="form-control" id="staffName">
                     </div>
                     <div class="form-group ">
                           <label for="price" class="control-label">Staff Employee Code</label>
                           <input type="text" name="staff_code" oninput="checkAlphaNNumber(this)" value="" class="form-control" id="staffCode">
                        </div>
                     <?php /* <div class="form-group" id="online_payment_method">
                           <label for="payment_method" class="control-label">Payment Method<span class="cred">*</span></label>
                           <div class="col-md-12">

                              <select name="payment_method" id="payment_method" class="form-control payment_method" required="">
                                 <option value="">--Select--</option>
                                 <?php 
                                 if($machine_count > 0){  ?>
                                    <option value="razarpay_pos_mancine">Razarpay Pos Machine</option> 
                                 <?php } 
                                    foreach( WALLET_PAYMENT_TYPE as $key => $value ){
                                       echo "<option value='{$value}'>{$value}</option>";
                                    }
                                 ?>
                              </select>
                              <div id="payuPaymentSection" class="d-none text-center mt-3">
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
                                    <input type="hidden" id="qr_transaction_id" name="transaction_id">
                                    <input type="hidden" id="patient_uhid" name="patient_uhid" value="<?php echo $lastSegment; ?>">
                                 </div>
                                 <!-- Phone Section -->
                                 <div id="payuPhoneSection" style="display:none;">
                                    <h6>Enter Phone Number</h6>
                                    <input type="text" id="payuPhone" class="form-control mb-2"  oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="10" placeholder="Enter Mobile Number">
                                    <button type="button" class="btn btn-success" id="sendPayuLink">
                                    Send Payment Link
                                    </button>
                                 </div>
                              </div>
                              <!-- <div class=" mt-2 form-group onlinePayment">
                                 <label for="payment_method" class="control-label">Transaction<span class="cred">*</span></label>
                                 <input type='text' oninput="checkAlphaNNumber(this)" class="form-control" name="transaction" id="transaction" required />
                              </div> -->
                              <div class="mt-2 form-group onlinePayment" id="transaction-wrapper">
                                 <label class="control-label">
                                    Transaction<span class="cred">*</span><button
                                    type="button"
                                    id="check_payu_transaction"
                                    class="btn btn-warning px-3 py-2 d-none"
                                    onclick="payuTransactionId(this)">
                                    Verify PayU Payment
                                    </button>
                                 </label>

                                 <input
                                    type="text"
                                    class="form-control transaxtion_id_payu"
                                    name="transaction"
                                    id="transaction"
                                    required
                                 />

                                 <!-- Clean loader -->
                                 <div id="payu-loader" style="display:none;" class="payu-inline-loader">
                                    <span class="spinner-border spinner-border-sm"></span>
                                    <span>Verifying payment… Please do not refresh the page.</span>
                                 </div>
                              </div>
                           </div>
                     </div> */ ?>
                     <div class="form-check pl-0">
                        <input type="checkbox" class="form-check-input" id="addDeliveryCharge">
                        <label class="form-check-label mx-3" id="addDeliveryChargeLabel" for="addDeliveryCharge">Add Delivery charges in this package.</label>
                     </div>

                     <div class="mt-2">
                        <input  class="form-control" name="deliveryCharge" id="deliveryCharge" style="display: none;" />
                     </div>            
                  </div>
                  <!-- second col  -->
                  <div class="col-md-4 ">
                        <?php 
                              if( in_array('doctor_assign', $access) ){ ?>
                                 <div class="form-group ">
                                    <label for="price" class="control-label">Doctor <?= ( !in_array(_allSession('id'), [868, 1143])  && !in_array(_allSession('group_id'), [10]) )? '<span class="cred">*</span>':'' ?></label>
                                    <select class="js-example-basic-single form-control" name="doctor_id" id="doctor_id" <?= (!in_array(_allSession('id'), [868, 1143])  && !in_array(_allSession('group_id'), [10]) )? 'required':'' ?>  >
                                          <option value="">--Select--</option>
                                                <?php if( $doctors ){
                                                         foreach($doctors as $key => $value){ ?>
                                                            <option value="<?= $value['id'] ?>"><?= "{$value['name']}" ?></option>
                                                <?php } } ?>
                                    </select>
                                 </div>
                        <?php } ?> 

                        <div class="form-group ">
                           <label for="price" class="control-label">Total Amount</label>
                           <input type="text" name="totalamount" value="" readonly class="form-control" id="totalamount">
                        </div>
                        <div class="form-group ">
                           <label for="price" class="control-label">Paid Amount</label>
                           <input type="text" name="amount" onkeypress='validate(event)' value="" readonly class="form-control" id="amount" >
                           <p class="amount-display alert-warning m-1 p-1" style="display: none;"></p>
                        </div>
                        <div class="form-group installmentSelection d-none">
                           <label for="price" class="control-label">No. of Paying Installments<span class="cred">*</span></label>
                           <select name="installment_number" class="form-control" id="installment"></select>
                        </div>
                        <div class="form-group installmentOption d-none">
                           <label for="price" class="control-label">Due</label>
                           <input type="text" name="pending" value="" readonly class="form-control" id="due" required="">
                        </div>
                        
                        <div class="form-group ">
                           <label for="price" class="control-label">Payment Image<?= (in_array('payment_image',$requiredFields)?'<span class="cred">*</span>':'') ?></label>
                           <label class="picture control-label" for="picture__input" tabIndex="0">
                                 <span class="picture__image"></span>
                           </label>
                           <input type="file" name="payment_image[]" accept="image/*" id="picture__input" <?= (in_array('payment_image',$requiredFields)?'required':'') ?> multiple >
                        </div>
                        
                  </div>
                  <!-- third col  -->
                  <div class="col-md-4">
                     <div class="form-group">
                        <label for="patient_type" class="control-label">Patient Type<span class="cred">*</span></label>
                        <select class="form-control" name="patient_type" required id="patient_type">
                              <option value=''>--Select--</option>
                              <option value='opd'>OPD</option>
                              <option value='ipd'>IPD</option>
                              <option value='day_care'>Day Care</option>
                        </select>
                     </div>
                     <div class="form-group ">
                        <label for="price" class="control-label">Discount Rs.</label>
                        <input type="text" name="discount_rs" value="" readonly class="form-control" id="discount_rs">
                     </div>
                     <div class="form-group ">
                        <label for="price" class="control-label">Discount %</label>
                        <input type="text" name="discount" value="" readonly class="form-control" id="discount">
                     </div>
                     <div class="form-group d-none campaignField">
                        <label for="price" class="control-label">Camp Offer</label>
                        <select class="form-control" name="campaign">
                           <option value="">--Select--</option>
                           <option value="yes">Yes</option>
                           <option value="no">No</option>
                        </select>
                     </div>
                     <div class="form-group ">
                        <label for="price" class="control-label">Remark</label>
                        <textarea class="form-control" oninput="checkAlphaNNumber(this)" name="remark" id="re_mark"></textarea>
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
                                 <div class="col-md-3" id="mode_div_<?php echo $layout; ?>">
                                    <label>Mode <span class='text-danger'>*</span></label>
                                    <select name="payment[payment_mode][]"  id="order_payment_mode_<?php echo $layout; ?>"  class="form-control required order_payment_mode payment__mode" data-parent="#mode_div_<?php echo $layout; ?>" data-method="#payment_method_<?php echo $layout; ?>" data-button="#generate_transaction_id_<?php echo $layout; ?>" data-method_div="#payment_method_div_<?php echo $layout; ?>" data-next_method="#other_method_div_<?php echo $layout; ?>" data-target="#transaction_id_<?php echo $layout; ?>">
                                       <option value="">--Select--</option>
                                       <option value="online">Online</option>
                                       <option value="offline">Offline(Cash)</option>
                                    </select>
                                 </div>

                                 <div class="col-md-3" id="payment_method_div_<?php echo $layout; ?>">
                                    <label class="w-100">Method <span class='text-danger'>*</span></label>
                                    <select name="payment[payment_method][]"  id="payment_method_<?php echo $layout; ?>"  data-layout="<?php echo $layout; ?>" data-mode="#order_payment_mode_<?php echo $layout; ?>" data-method="#payment_method_<?php echo $layout; ?>" data-target="#transaction_id_<?php echo $layout; ?>" data-amount="#amount_<?php echo $layout; ?>" data-delButton="" data-button="#generate_transaction_id_<?php echo $layout; ?>" data-next_method="#other_method_div_<?php echo $layout; ?>" data-parent="#payment_method_div_<?php echo $layout; ?>" data-mode_parent="#mode_div_<?php echo $layout; ?>" class="form-control payment_method required order_payment_method">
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

                                 <div class="col-md-2 d-none" id="other_method_div_<?php echo $layout; ?>">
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
                                    <input type="text" name="payment[amount][]"  id="amount_<?php echo $layout; ?>"  value="" class="form-control required amountFirstHalf">
                                 </div>

                                 <div class="col-md-3">
                                    <label>Transaction ID</label>
                                    <input type="text" name="payment[transaction_id][]"  id="transaction_id_<?php echo $layout; ?>"  value="" class="form-control transaxtion_id_payu">
                                    <input type="hidden" name="payment[rrNumber][]" id="rrNumber_<?php echo $layout; ?>">
                                    <input type="hidden" name="payment[paymentCardBrand][]" id="paymentCardBrand_<?php echo $layout; ?>">
                                    <input type="hidden" name="payment[paymentCardType][]" id="paymentCardType_<?php echo $layout; ?>">
                                    <input type="hidden" name="payment[paymentMode][]" id="paymentMode_<?php echo $layout; ?>">
                                 </div>

                           </div>

                           <!-- Show only for Razorpay -->
                           <button class="btn text-light btn-success pushOrder position-absolute d-none" 
                                 type="button" id="generate_transaction_id_<?php echo $layout; ?>"
                                 data-target="#transaction_id_<?php echo $layout; ?>"
                                 data-amount="#amount_<?php echo $layout; ?>"
                                 data-layout="<?php echo $layout; ?>"
                                 data-mode="#order_payment_mode_<?php echo $layout; ?>"
                                 data-method="#payment_method_<?php echo $layout; ?>"
                                 data-button=""
                                 data-rrn="#rrNumber_<?php echo $layout; ?>"
                                 data-paymentCardBrand="#paymentCardBrand_<?php echo $layout; ?>"
                                 data-paymentCardType="#paymentCardType_<?php echo $layout; ?>"
                                 data-paymentMode="#paymentMode_<?php echo $layout; ?>"
                                 style="padding: 3px 6px; top:14px; right:11px;"><i class="fa fa-qrcode"></i> Collect Payment</button>

                        </div>
                        <!-- Payment Block 2 -->
                        <div class="border rounded p-3 mb-3 position-relative d-none addMorePaymentTr" id="addMorePaymentTr_<?php echo $layout; ?>">
                           <span class="badge badge-primary mb-3" style="font-size: 13px;">
                                 Payment Method #2
                           </span>

                           <div class="row">
                                 <div class="col-md-3" id="mode_div_1_<?php echo $layout; ?>">
                                    <label>Mode <span class='text-danger'>*</span></label>
                                    <select name="payment[payment_mode][]"  id="order_payment_mode_1_<?php echo $layout; ?>"  class="form-control payment__mode" data-parent="#mode_div_1_<?php echo $layout; ?>" data-method="#payment_method_1_<?php echo $layout; ?>" data-button="#generate_transaction_id_1_<?php echo $layout; ?>" data-method_div="#payment_method_div_1_<?php echo $layout; ?>" data-next_method="#other_method_div_1_<?php echo $layout; ?>" data-target="#transaction_id_1_<?php echo $layout; ?>">
                                       <option value="">--Select--</option>
                                       <option value="online">Online</option>
                                       <option value="offline">Offline(Cash)</option>
                                    </select>
                                 </div>

                                 <div class="col-md-3" id="payment_method_div_1_<?php echo $layout; ?>">
                                    <label class="w-100">Method <span class='text-danger'>*</span></label>
                                    <select name="payment[payment_method][]"  id="payment_method_1_<?php echo $layout; ?>" data-mode="#order_payment_mode_1_<?php echo $layout; ?>" data-method="#payment_method_1_<?php echo $layout; ?>" data-target="#transaction_id_1_<?php echo $layout; ?>" data-amount="#amount_1_<?php echo $layout; ?>" data-delButton=".deleteAddRow" data-button="#generate_transaction_id_1_<?php echo $layout; ?>" data-next_method="#other_method_div_1_<?php echo $layout; ?>" data-parent="#payment_method_div_1_<?php echo $layout; ?>" data-mode_parent="#mode_div_1_<?php echo $layout; ?>" class="form-control payment_method">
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

                                 <div class="col-md-2 d-none" id="other_method_div_1_<?php echo $layout; ?>">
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
                                    <input type="text" name="payment[amount][]"  id="amount_1_<?php echo $layout; ?>"  value="" class="form-control amountSecondHalf">
                                 </div>

                                 <div class="col-md-3">
                                    <label>Transaction ID</label>
                                    <input type="text" name="payment[transaction_id][]"  id="transaction_id_1_<?php echo $layout; ?>"  value="" class="form-control transaxtion_id_1_payu">
                                    <input type="hidden" name="payment[rrNumber][]" id="rrNumber_1_<?php echo $layout; ?>">
                                    <input type="hidden" name="payment[paymentCardBrand][]" id="paymentCardBrand_1_<?php echo $layout; ?>">
                                    <input type="hidden" name="payment[paymentCardType][]" id="paymentCardType_1_<?php echo $layout; ?>">
                                    <input type="hidden" name="payment[paymentMode][]" id="paymentMode_1_<?php echo $layout; ?>">
                                 </div>

                           </div>

                           <div class="position-absolute" style="top:14px; right:11px;">
                                 <!-- Show only for Razorpay -->
                                 <button class="btn text-light btn-success pushOrder d-none" 
                                    type="button" id="generate_transaction_id_1_<?php echo $layout; ?>"
                                    data-target="#transaction_id_1_<?php echo $layout; ?>"
                                    data-amount="#amount_1_<?php echo $layout; ?>"
                                    data-layout="<?php echo $layout; ?>"
                                    data-mode="#order_payment_mode_1_<?php echo $layout; ?>"
                                    data-method="#payment_method_1_<?php echo $layout; ?>"
                                    data-button=".deleteAddRow"
                                    data-rrn="#rrNumber_1_<?php echo $layout; ?>"
                                    data-paymentCardBrand="#paymentCardBrand_1_<?php echo $layout; ?>"
                                    data-paymentCardType="#paymentCardType_1_<?php echo $layout; ?>"
                                    data-paymentMode="#paymentMode_1_<?php echo $layout; ?>"
                                    style="padding: 3px 6px;"><i class="fa fa-qrcode"></i> Collect Payment</button>

                                 <button class="btn btn-danger deleteAddRow text-light" 
                                    data-parent="#addMorePaymentTr_<?php echo $layout; ?>" 
                                    data-layout="<?php echo $layout; ?>" 
                                    type="button" style="padding: 3px 6px;"><i class="fa fa-trash"></i></button>
                           </div>

                        </div>
                        <!-- Payment Block 3 -->
                        <div class="border rounded p-3 mb-3 position-relative d-none addMorePaymentTr" id="addMorePaymentTr_1_<?php echo $layout; ?>">
                           <span class="badge badge-info mb-3" style="font-size: 13px;">
                                 Payment Method #3
                           </span>

                           <div class="row">
                                 <div class="col-md-3" id="mode_div_2_<?php echo $layout; ?>">
                                    <label>Mode <span class='text-danger'>*</span></label>
                                    <select name="payment[payment_mode][]"  id="order_payment_mode_2_<?php echo $layout; ?>"  class="form-control payment__mode" data-parent="#mode_div_2_<?php echo $layout; ?>" data-method="#payment_method_2_<?php echo $layout; ?>" data-button="#generate_transaction_id_2_<?php echo $layout; ?>" data-method_div="#payment_method_div_2_<?php echo $layout; ?>" data-next_method="#other_method_div_2_<?php echo $layout; ?>" data-target="#transaction_id_2_<?php echo $layout; ?>">
                                       <option value="">--Select--</option>
                                       <option value="online">Online</option>
                                       <option value="offline">Offline(Cash)</option>
                                    </select>
                                 </div>

                                 <div class="col-md-3" id="payment_method_div_2_<?php echo $layout; ?>">
                                    <label class="w-100">Method <span class='text-danger'>*</span></label>
                                    <select name="payment[payment_method][]"  id="payment_method_2_<?php echo $layout; ?>" data-mode="#order_payment_mode_2_<?php echo $layout; ?>" data-method="#payment_method_2_<?php echo $layout; ?>" data-target="#transaction_id_2_<?php echo $layout; ?>" data-amount="#amount_2_<?php echo $layout; ?>" data-delButton=".deleteAddRow1" data-button="#generate_transaction_id_2_<?php echo $layout; ?>" data-next_method="#other_method_div_2_<?php echo $layout; ?>" data-parent="#payment_method_div_2_<?php echo $layout; ?>" data-mode_parent="#mode_div_2_<?php echo $layout; ?>" class="form-control payment_method">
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

                                 <div class="col-md-2 d-none" id="other_method_div_2_<?php echo $layout; ?>">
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
                                    <input type="text" name="payment[amount][]"  id="amount_2_<?php echo $layout; ?>"  value="" class="form-control amountThirdHalf">
                                 </div>

                                 <div class="col-md-3">
                                    <label>Transaction ID</label>
                                    <input type="text" name="payment[transaction_id][]"  id="transaction_id_2_<?php echo $layout; ?>"  value="" class="form-control transaxtion_id_2_payu">
                                    <input type="hidden" name="payment[rrNumber][]" id="rrNumber_2_<?php echo $layout; ?>">
                                    <input type="hidden" name="payment[paymentCardBrand][]" id="paymentCardBrand_2_<?php echo $layout; ?>">
                                    <input type="hidden" name="payment[paymentCardType][]" id="paymentCardType_2_<?php echo $layout; ?>">
                                    <input type="hidden" name="payment[paymentMode][]" id="paymentMode_2_<?php echo $layout; ?>">
                                 </div>

                           </div>

                           <div class="position-absolute" style="top:14px; right:11px;">
                                 <!-- Show only for Razorpay -->
                                 <button class="btn text-light btn-success pushOrder d-none" 
                                    type="button" id="generate_transaction_id_2_<?php echo $layout; ?>"
                                    data-target="#transaction_id_2_<?php echo $layout; ?>"
                                    data-amount="#amount_2_<?php echo $layout; ?>"
                                    data-layout="<?php echo $layout; ?>"
                                    data-mode="#order_payment_mode_2_<?php echo $layout; ?>"
                                    data-method="#payment_method_2_<?php echo $layout; ?>"
                                    data-button=".deleteAddRow1"
                                    data-rrn="#rrNumber_2_<?php echo $layout; ?>"
                                    data-paymentCardBrand="#paymentCardBrand_2_<?php echo $layout; ?>"
                                    data-paymentCardType="#paymentCardType_2_<?php echo $layout; ?>"
                                    data-paymentMode="#paymentMode_2_<?php echo $layout; ?>"
                                    style="padding: 3px 6px;"><i class="fa fa-qrcode"></i> Collect Payment</button>

                                 <button class="btn btn-danger deleteAddRow1 text-light" 
                                    data-parent="#addMorePaymentTr_1_<?php echo $layout; ?>" 
                                    data-layout="<?php echo $layout; ?>" 
                                    type="button" style="padding: 3px 6px;"><i class="fa fa-trash"></i></button>
                           </div>
                        </div>

                        <button class="btn btn-info btn-sm addMorePaymentMedicine mt-0 mb-2 text-light" type="button" data-layout="<?php echo $layout; ?>">
                           <i class="fa fa-plus"></i> Add More Payment Method
                        </button>
                     </div>
               </div>

            <?php 
               if ($payment_receipt) { 
                  $this->CI->load->model('Razarpay_pos_machine_model');
                  $payment          = json_decode($payment_receipt,true);
                  $p2pRequestId     = $payment['payload']['p2pRequestId'];
                  $paymentHistory   = $this->CI->Razarpay_pos_machine_model->get_payment($p2pRequestId);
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
                                    <th>Patient Uhid</th>
                                    <th>Amount</th>
                                    <th>Patient Type</th>
                                    <th>Payment Status</th>
                                    <th>Action</th>
                                 </tr>
                           </thead>
                           <tbody>
                              <tr>
                                 <td><?php echo htmlspecialchars($paymentHistory->patient_uhid); ?></td>
                                 <td><?php echo htmlspecialchars($paymentHistory->amount); ?></td>
                                 <td><?php echo isset($paymentHistory->patient_type) ? strtoupper(htmlspecialchars($paymentHistory->patient_type)) : 'N/A'; ?></td>
                                 <td><?php echo htmlspecialchars($payment_status ? $payment_status : $paymentHistory->payment_status); ?></td>
                                 <td>
                                    <?php 
                                    
                                       if($payment_status == 'SUCCESS' ){
                                       ?>
                                          <a href="javascript:;" class="btn btn-warning addpaymenttoorder-btn" data-razarpay_receipt="<?php echo htmlspecialchars(json_encode($payment['payload']), ENT_QUOTES, 'UTF-8'); ?>"  data-transaction_id="<?php echo $payment['payload']['txnId']?>" data-amount="<?php echo htmlspecialchars($paymentHistory->amount); ?>" data-formdata ="<?php echo $wallet_formdata; ?>" >Add payment to order</a>
                                       <?php
                                       }else{

                                          if($paymentHistory->payment_status == 'FAILED' || $paymentHistory->payment_status == 'PROCESSING'){?>
                                                <a class="btn btn-warning" data-toggle="collapse" href="#retrybtn" role="button" aria-expanded="false" aria-controls="retrybtn">
                                                   Retry Payment </a>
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
            <?php } } ?>
                   
            <div class="collapse" id="retrybtn">
               <div class="card card-body shadow p-3 mb-5 bg-white rounded">
               
                
                  <div class="col-lg-12">
                        <div class="row">
                           <div class="col-md-4">
                              <div class="form-group">
                                    <label for="patient_id">Patient Uhid</label>
                                    <p class="info">
                                       <?php 
                                          echo isset($parsedData['patient_id']) && !empty($parsedData['patient_id']) ? htmlspecialchars($parsedData['patient_id']) : 'N/A'; 
                                       ?>
                                    </p>
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                    <label for="package_id">Package Name</label>
                                    <p class="info" id="package_id">
                                      
                                    </p>
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                    <label for="staff_name">Staff Name</label>
                                    <p class="info">
                                    <?php 
                                          echo isset($parsedData['staff_name']) && !empty($parsedData['staff_name']) ? htmlspecialchars($parsedData['staff_name']) : 'N/A'; 
                                       ?>
                                    </p>
                              </div>
                           </div>

                        </div>
                        <?php if(isset($parsedData['amount']) && !empty($parsedData['amount'])){ ?>
                           <div class="row">
                              <div class="col-md-4">
                                 <div class="form-group">
                                       <label for="paid_amount">Paid Amount</label>
                                       <p class="info">₹
                                          <?php 
                                             echo isset($parsedData['amount']) && !empty($parsedData['amount']) ? htmlspecialchars($parsedData['amount']) : 'N/A'; 
                                          ?>
                                       </p>
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                       <label for="pending">Due Amount</label>
                                       <p class="info">₹
                                          <?php 
                                             echo isset($parsedData['pending']) && !empty($parsedData['pending']) ? htmlspecialchars($parsedData['pending']) : 'N/A'; 
                                          ?>
                                       </p>
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                       <label for="doctor">Doctor</label>
                                       <p class="info" id="doctor_info">
                                          
                                       </p>
                                 </div>
                              </div>
                           </div>
                        <?php } ?>
                        
                        <div class="row">
                           <div class="col-md-4">
                              <div class="form-group">
                                    <label for="staff_code">Staff Code</label>
                                    <p class="info">
                                       <?php 
                                          echo isset($parsedData['staff_code']) && !empty($parsedData['staff_code']) ? htmlspecialchars($parsedData['staff_code']) : 'N/A'; 
                                       ?>
                                    </p>
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                    <label for="payment_method">Payment Method</label>
                                    <p class="info">
                                       <?php 
                                          echo isset($parsedData['payment_method']) && !empty($parsedData['payment_method']) ? htmlspecialchars($parsedData['payment_method']) : 'N/A'; 
                                       ?>
                                    </p>
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                    <label for="remark">Remark</label>
                                    <p class="info">
                                    <?php 
                                          echo isset($parsedData['remark']) && !empty($parsedData['remark']) ? htmlspecialchars($parsedData['remark']) : 'N/A'; 
                                       ?>
                                    </p>
                              </div>
                           </div>

                        </div>
               
                  </div>
               </div>
            </div>

            </div>

           
            <input type="hidden" id="payment_payload" name="payment_payload" value=""  />
            <input type="hidden" id="icici_payment_payload" name="icici_payment_payload" value=""  />

            <div class="modal-footer">
               <button type="button" class="btn btn-secondary close_btn" data-dismiss="modal">Close</button>
               <button type="submit" class="btn btn-primary">Save</button>
            </div>
         </form>
      </div>
   </div>
</div>
<?php $this->load->view('wallet/modal/diabetesServices'); ?>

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
            <div class="modal-footer" id="cancel-payment-div" style="display: none;">
               <button class="float-right btn btn-danger text-light" type="button" id="cancel-payment">Cancel Payment</button>
            </div>
      </div>
   </div>
</div>

<div class="modal fade payuModal" id="payuModal" tabindex="-1">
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
                <button type="button" class="btn btn-secondary mb-2" id="payuCancel" onclick="resetField(this)">Cancel</button>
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
                <div>Payment in Progress <span id="countdown">180</span> seconds...</div>
               <!-- <img src="PAYU_QR_IMAGE_URL" width="200"> -->
               <img id="qrImage" width="220">
               <input type="hidden" id="qr_transaction_id" name="transaction_id">
            </div>
            <!-- Phone Section -->
            <div id="payuPhoneSection" style="display:none;">
               <h6>Enter Phone Number</h6>
               <input type="text" id="payuPhone" class="form-control mb-2"  oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="10" placeholder="Enter Mobile Number">
               <button type="button" class="btn btn-success" id="sendPayuLink">
               Send Payment Link
               </button>
            </div>
         </div>
      </div>
   </div>
</div>

<div id="payu-loader" style="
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
   /* ============================================================
       form.php — PayU functions removed. They now live in
       wallet/payu_common.php which is loaded once by index.php.

       Functions available from payu_common.php:
         handlePayUAmount(), resetPayUModal(),
         showPayuSuccessMessage(), showPayuErrorMessage(),
         startPayUPolling(), startPayUPollingchecktrans(),
         payuTransactionId()
       ============================================================ */

   let payableAmount = 0;
   $('#payuModal').on('keydown', function(e) {
      if (e.key === 'Enter' || e.keyCode === 13) {
         e.preventDefault();
         return false;
      }
   });
   $(document).on('input', '#amount', function () {
      // handlePayUAmount(); // from payu_common.php
      $firstAmt = $('.amountFirstHalf');

      if(!$firstAmt.prop('readonly')){
         $firstAmt.val($(this).val())
         // return;
      }

      // ## Completed Payment Amount ##
      let paymentTotal = 0;
      $('#walletAddCenter').find('input[name="payment[amount][]"].required:visible[readonly]').each(function () {

            paymentTotal += parseFloat($(this).val()) || 0;

      });

      let currVal = $(this).val() || 0;
      if(parseFloat(currVal) < paymentTotal) {
         setTimeout(() => {
            if($(this).siblings('.danger.error').length === 0) {

               $(this).next('.error').remove();
      
               $(this).after(
                  `<span class='error'>Enter Minimum Amount ${paymentTotal}</span>`
               );
               
            }
         }, 100);
      } else {
         $(this).next('.error').remove();
      }

      if (!$(this).val() || ($(this).val() <= 0)) { $('.amount-display').hide().text(''); } else { amountInWords($(this).val(), '.amount-display'); }
   });

   <?php /*
   $(document).on('change', '.payment_method', function () {
        const isPayU = $(this).val() === 'PayU';
        const $payuSection = $('#payuPaymentSection');

        $payuSection
            .toggleClass('d-none', !isPayU)
            .toggleClass('d-block', isPayU);

        if (!isPayU) {
            $('#transaction').prop('readonly', false);
            return;
        }

        const payableAmount = handlePayUAmount(); // from payu_common.php

        if (isNaN(payableAmount) || payableAmount <= 0) {
            alert('Please enter a valid amount first');
            $(this).val('');
            $payuSection.removeClass('d-block').addClass('d-none');
            return;
        } else {
            $('#payment_method').val('PayU').trigger('change').prop('disabled', true);
        }

        resetPayUModal(); // from payu_common.php
   }); */ ?>

   $(document).on('change', '.payment_method', function () {
         let mode = $(this).attr('data-mode');
         let next_method = $(this).attr('data-next_method');
         let parent = $(this).attr('data-parent');
         let mode_parent = $(this).attr('data-mode_parent');
         
         if ($(this).val() === 'PayU') {
               var data_amount = $(this).attr('data-amount');
               amount = $(data_amount).val();

               if(amount <= 0){
                  Swal.fire("Warning", "Please enter valid amount", "warning");
                  return false;
               }
               
               $('#payuModal').modal({
                  backdrop: 'static',
                  keyboard: false
               });
               $('#payuModal').modal('show');
               resetPayUModal();

               // update data-* UI update
               let method = $(this).attr('data-method');
               let target = $(this).attr('data-target');
               let delButton = $(this).attr('data-delButton');

               // console.log('--------', 'mode:', mode, 'method:', method, 'target:', target, 'amount:', amount, 'delButton:', delButton);
               // $(mode).val('online').change();
               $(target).val('').attr('readonly', true);

               // pass to modal buttons
               $('#payuQrBtn').attr('data-mode', mode).attr('data-method', method).attr('data-target', target).attr('data-amount', data_amount).attr('data-delButton', delButton);
               $('#payuPhoneBtn').attr('data-mode', mode).attr('data-method', method).attr('data-target', target).attr('data-amount', data_amount).attr('data-delButton', delButton);
               $('#payuCancel').attr('data-method', method);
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
            $(this).closest('.row').find('input[name="payment[transaction_id][]"]').addClass('required');
            <?php } else { ?>
            $(this).closest('.row').find('input[name="payment[transaction_id][]"]').removeClass('required').removeAttr('required');
            <?php } ?>
        } else {
            $(parent).addClass('col-md-3').removeClass('col-md-2');
            $(mode_parent).addClass('col-md-3').removeClass('col-md-2');
            $(next_method).addClass('d-none');
            $(this).closest('.row').find('input[name="payment[transaction_id][]"]').addClass('required');
        }
        
   });

   function resetPayUModal() {
      $('#payuModal .btn-close, #payuModal .close').remove();
      $('#payuStatusMessage').addClass('d-none').text('');
      $('#payuOptions').show();
      $('#payuQrSection, #payuPhoneSection').hide();
   }
   function resetField(button) {

      let method = $(button).attr('data-method');

      // console.log('Cancel clicked, resetting method:', method);

      $(method).val('').trigger('change');

      // close ONLY current modal
      $(button)
         .closest('.modal')
         .modal('hide');

      setTimeout(() => {
         if ($('#walletAddCenter').hasClass('show')) {

            $('body').addClass('modal-open');

         }
      }, 2000);

   }

    $('#payuQrBtn').on('click', function (e) {
         e.preventDefault();

         let totalAmount = parseInt($('#amount').val()) || 0;
         // ## Pay Complete Amount ##
         let paymentTotal = 0;

         $('#walletAddCenter').find('input[name="payment[amount][]"].required:visible').each(function () {

            paymentTotal += parseInt($(this).val()) || 0;

         });

         if(paymentTotal > totalAmount){
            Swal.fire("Warning", "Please enter amount equal to total payable amount", "warning");
            return false;
         }

        $('#payuOptions').hide();
        $('#payuQrSection').show();
        $('#payuQrBtn').prop('disabled', true);
        $('#qrLoadingIndicator').show();
        $('#qrImage').hide();

        // get data-* values
         let mode          = $(this).attr('data-mode');
         let method        = $(this).attr('data-method');
         let target        = $(this).attr('data-target');
         let data_amount   = $(this).attr('data-amount');
         let delButton     = $(this).attr('data-delButton');

         var formData      = $("#walletPaymentForm").serialize();

      //   const payableAmount = handlePayUAmount(); // from payu_common.php
         amount_to_pay = $(data_amount).val();

        $.ajax({
            url: "<?php echo base_url('V1/createdbqrpayupayment'); ?>",
            type: 'POST',
            contentType: 'application/json',
            // dataType: 'json',// Test -- Bypassed
            data: JSON.stringify({
               uuid: UHID,
               // amount: payableAmount,
               amount: amount_to_pay,
               // amount: 2,
               name: patientName,
               phone: patientPhone,
               branch: branch,
               payment: paymentType,
               referenceId: PAYU_REF_ID,
               referenceType: 'wallet_fee',
               formData: formData
            }),
            success: function (res) {
                $('#qrLoadingIndicator').hide();
                if (res.status) {
                     $('.scan-pay').removeClass('d-none');
                     $('#qrImage').attr('src', res.url).show();
                     $('#qr_transaction_id').val(res.transaction_id);
                     // $('#payu-loader').show();
                     $('#transaction').prop('readonly', true);
                     // Prevent accidental refresh/close
                     window.paymentConfirmed = true;
                     setTimeout(function () {
                           startPayUPolling(res.transaction_id, mode, method, target, data_amount, delButton); // from payu_common.php
                     }, 50);

                     let timeLeft = 180;
                     const countdownEl = document.getElementById("countdown");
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
                    $('#payuQrBtn').prop('disabled', false);
                    $('#payuOptions').show();
                    $('#payuQrSection').hide();
                }
            },
            error: function () {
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

         let totalAmount = parseInt($('#amount').val()) || 0;
         // ## Pay Complete Amount ##
         let paymentTotal = 0;

         $('#walletAddCenter').find('input[name="payment[amount][]"].required:visible').each(function () {

            paymentTotal += parseInt($(this).val()) || 0;

         });

         if(paymentTotal > totalAmount){
            Swal.fire("Warning", "Please enter amount equal to total payable amount", "warning");
            return false;
         }

        $('#payuOptions').hide();
        $('#payuPhoneSection').show();
      //   $('#payuModal .btn-close, #payuModal .close').remove();

        // get data-* values
         let mode = $(this).attr('data-mode');
         let method = $(this).attr('data-method');
         let target = $(this).attr('data-target');
         let data_amount = $(this).attr('data-amount');
         let delButton = $(this).attr('data-delButton');

         // pass to send buttons
         $('#sendPayuLink').attr('data-mode', mode).attr('data-method', method).attr('data-target', target).attr('data-amount', data_amount).attr('data-delButton', delButton);
    });

    $('#sendPayuLink').on('click', function (e) {
        e.preventDefault();

        let phone = $('#payuPhone').val().trim();
      //   const payableAmount = handlePayUAmount(); // from payu_common.php
        var packageText = $('#package option:selected').text();

        // get data-* values
         let mode          = $(this).attr('data-mode');
         let method        = $(this).attr('data-method');
         let target        = $(this).attr('data-target');
         let data_amount   = $(this).attr('data-amount');
         let delButton     = $(this).attr('data-delButton');

         var formData      = $("#walletPaymentForm").serialize();

         amount_to_pay = $(data_amount).val();

        $(this).prop('disabled', true).text('Sending...');

        $.ajax({
            url: "<?php echo base_url('V1/send_payu_whatsapp_link'); ?>",
            type: 'POST',
            contentType: 'application/json',
            // dataType: 'json',// Test -- Bypassed
            data: JSON.stringify({
                phone: phone,
                uuid: UHID,
                //amount: payableAmount,
                amount: amount_to_pay,
               //  amount: 2,
                name: patientName,
                branch: branch,
                payment: paymentType,
                walletName: packageText,
                referenceId: PAYU_REF_ID,
                referenceType: 'wallet_fee',
                formData: formData
            }),
            success: function (response) {
                if (response.status) {
                     alert('Payment link sent successfully to ' + phone);
                     $('#payuModal').modal('hide');
                     $('#payuModal').modal({
                        backdrop: true,   // allow outside click
                        keyboard: true    // allow ESC key
                     });
                     // Store transaction ID for polling
                     if (response.transaction_id) {
                           $('#qr_transaction_id').val(response.transaction_id);
                           $('#payu-loader').show();
                           // $('#transaction').prop('readonly', true);
                           // Prevent accidental refresh/close
                           window.paymentConfirmed = true;
                           setTimeout(function () {
                              startPayUPolling(response.transaction_id, mode, method, target, data_amount, delButton); // from payu_common.php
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
                $('#sendPayuLink').prop('disabled', false).text('Send Payment Link');
            }
        });
    });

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
                     $(target).parent().find('label.error').remove();
                     $(data_amount).prop('readonly', true);
                     if(delButton === '.deleteAddRow1') {
                        $('#amount').prop('readonly', true);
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
                     $('#walletAddCenter').find('.close_btn').removeAttr('data-dismiss');
                     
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
                        $('#payuModal').modal('hide');
                     $('#payu-loader').hide();
                     // $('#payment_method').val('');
                     //$('#appointment_payment_mode').val('');
                     $("#check_payu_transaction").removeClass("d-none").addClass("d-block");
                     alert('Payment verification timeout.');
                  }

                  setTimeout(() => {
                     if ($('#walletAddCenter').hasClass('show')) {

                        $('body').addClass('modal-open');

                     }
                  }, 7000);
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
                     
                     
                        $('#appointment_payment_mode')
                     .val('online')
                     .trigger('change')
                     .prop('disabled', true);
   
                  // Hidden field to submit value
                     if (!$('#appointment_payment_mode_hidden').length) {
                           $('<input>', {
                              type: 'hidden',
                              id: 'appointment_payment_mode_hidden',
                              name: 'appointment_payment_mode',
                              value: 'online'
                           }).appendTo('form');
                     }
      
                     // Payment Method → PayU
                     $('#payment_method')
                           .val('PayU')
                           .trigger('change')
                           .prop('disabled', true);
      
                     // Hidden field to submit value
                     if (!$('#payment_method_hidden').length) {
                           $('<input>', {
                              type: 'hidden',
                              id: 'payment_method_hidden',
                              name: 'payment_method',
                              value: 'PayU'
                           }).appendTo('form');
                     }
                        $('.transaxtion_id_payu').val(res.bank_ref_num).prop('readonly', true);
                     // Hide all PayU related sections at once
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
                        $('#payuModal').modal('hide');
                     $('#payu-loader').hide();
                     $("#check_payu_transaction").removeClass("d-none").addClass("d-block");
                     // alert('Payment verification timeout. Please refresh.');
                  }
               }
         });
      }, 100);
   }

   <?php /*
    // onload check PayU: restore any pending PayU payment
    $(document).ready(function () {
        $.ajax({
            url: "<?php echo base_url('V1/checkPayuPayment'); ?>",
            type: "POST",
            dataType: "json",
            data: {
                reference_id: PAYU_REF_ID,
                reference_type: 'wallet',
                uhid: UHID
            },
            success: function (res) {
                if (res.status === true && res.payment_status === 'success') {
                    $('#payment_method').val('PayU').trigger('change');
                    if (!$('#payment_method_hidden').length) {
                        $('<input>', {
                            type: 'hidden', id: 'payment_method_hidden',
                            name: 'payment_method', value: 'PayU'
                        }).appendTo('form');
                    }
                    $('#payu-loader').show();
                    setTimeout(function () {
                        startPayUPollingchecktrans(res.transaction_id); // from payu_common.php
                    }, 50);
                }
            }
        });

        //$('#walletAddCenter').on('show.bs.modal', function() {
        //    $('.modal-footer').find('button[type="submit"]').prop('disabled', false);
        //});
    }); */ ?>
   
   $(document).ready(function(){

      $('#walletAddCenter').on('show.bs.modal', function() {
         $('.modal-footer').find('button[type="submit"]').prop('disabled', false);
      });

      
   });
 

   $("#walletPaymentForm").validate({
      submitHandler: function(form) {
         
         // ## Finish Online Payment First Logic ##
         let invalidPayment = false;
         $('#walletAddCenter').find('select[name="payment[payment_method][]"].required:visible').each(function () {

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

         let isSubmitForm = true;
         $('#walletAddCenter').find('.required:visible').each(function() {
            // console.log('Validating field:', $(this).attr('id'));

            $(this).next('.error').remove();

            if ($.trim($(this).val()) == '') {

               isSubmitForm = false;

               $(this).after(
                  "<span class='error'>This field is required.</span>"
               );
            }
         });

         // ## Pay Complete Amount ##
         let paymentTotal = 0;

         $('#walletAddCenter').find('input[name="payment[amount][]"].required:visible').each(function () {

               paymentTotal += parseFloat($(this).val()) || 0;

         });

         if ((Number(paymentTotal) !== Number($('#amount').val()))) {

               Swal.fire(
                  'Info',
                  'Complete selected payment amount to proceed.',
                  'warning'
               );

               return false;
         }

         let fileRequired = $("input[type=file]").attr('required');
         if( typeof fileRequired !== 'undefined' && fileRequired !== false ){
            if ($('input[type=file]').get(0).files.length === 0) {
               $('input[type=file]').children(`.error`);
               $('input[type=file]').after(`<span class='error' id='imageError'>Payment Image is required.</span>`)
               isSubmitForm = false;
            }
         }

         <?php /*
         if( isSubmitForm ){
            window.paymentConfirmed = false;

            $('#walletPaymentForm').find('button[type="submit"]').prop('disabled', true);
            <?php if($ipd_process == 1) { ?>
               setTimeout(function () {
                  location.reload();
               }, 2000);
            <?php } ?>
            form.submit();
         } */ ?>

         if (isSubmitForm) {

            window.paymentConfirmed = false;

            let amount = $('#amount').val();
            let amountWords = $('.amount-display').text().trim();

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
            }).then(function(result) {

               if (result.isConfirmed) {

                  $('#walletPaymentForm').find('button[type="submit"]').prop('disabled', true);

                  <?php if($ipd_process == 1) { ?>
                     setTimeout(function () {
                        location.reload();
                     }, 2000);
                  <?php } ?>

                  form.submit();
               }
            });

            // Important: prevent the original submit flow
            return;
         }
      }
   });
    
    
   $(document).delegate('.payment_method', "change", function() {
      var val 		   = $(this).val();
      var mode       = $(this).attr('data-mode');
      var button     = $(this).attr('data-button');
      let target      = $(this).attr('data-target');

      // console.log('mode', mode, 'val', val, 'button', button);

      if((val == 'razarpay_pos_mancine') || (val == 'icici_pos_machine')){
         $(button).removeClass('d-none');
         // $(mode).val('online').change();
         $(target).val('').attr('readonly', true);
      } else {
         $(button).addClass('d-none');
         $(target).removeAttr('readonly');
      }
   });
   
   let delButton;
   let button;
   $(document).delegate('.pushOrder', "click", function() {   
         var method = $(this).attr('data-method');
         var payment_method = $(method).val();
         if((payment_method != 'razarpay_pos_mancine') && (payment_method != 'icici_pos_machine')){
            // console.log('false');
            return false;
         }

         let totalAmount = parseInt($('#amount').val()) || 0;
         if(totalAmount <= 0) {
            Swal.fire('Info', 'Please enter a valid deposit amount first.', 'info');
            return false;
         }

         // ## Pay Complete Amount ##
         let paymentTotal = 0;

         $('#walletAddCenter').find('input[name="payment[amount][]"].required:visible').each(function () {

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
               
               // console.log('payment_method', payment_method);
               // return;

               var branch_id       	   = "<?php echo $this->session->userdata('login_branch'); ?>";
               var uhid       			= "<?php echo $_GET['uid']; ?>";
               var contact_number      = "<?php echo $name->contact_number; ?>";
               var appointment_id      = "<?php echo $appointment['id']; ?>";
               var patient_type      = "<?php echo $patient_type; ?>";

               var payment_type      	= "wallet_fee";
               var formData            = $("#walletPaymentForm").serialize();

               var doctor_id           = $("#doctor_id").val();
               if(!doctor_id) {
                  alert("Please select a doctor before proceeding.");
                  return false
               }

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

   let addDeliveryCharge = document.getElementById('addDeliveryCharge');
   if(addDeliveryCharge){
      addDeliveryCharge.addEventListener('change', function(){
            let deliveryCharge = document.getElementById('deliveryCharge')
            deliveryCharge.style.display = 'none';
            if(this.checked){
               deliveryCharge.style.display = 'block';
            }
      })
   }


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
			//  dataType: "json", //Test -- Bypassed
			 data: {'payment_method':val, "ci_csrf_token" : "","amount":amount,"branch_id":branch_id,"uhid":uhid,"contact_number":contact_number,"appointment_id":appointment_id,'patient_type':patient_type,'payment_type':payment_type, 'formData': formData},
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
                                       $(target).parent().find('label.error').remove();
                                       $(data_amount).prop('readonly', true);
                                       if(delButton === '.deleteAddRow1') {
                                          $('#amount').prop('readonly', true);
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
                                       
                                       let payloadField = $("#payment_payload");
                                       // Existing value
                                       let existingPayload = payloadField.val();
                                       existingPayload = existingPayload ? JSON.parse(existingPayload) : [];
                                       // Push new response
                                       existingPayload.push(responsedata);
                                       // Save back
                                       payloadField.val(JSON.stringify(existingPayload));
   
                                       // Prevent accidental refresh/close
                                       window.paymentConfirmed = true;
                                       $('#walletAddCenter').find('.close_btn').removeAttr('data-dismiss');
   
                                       Swal.fire({
                                          title: "Payment successfully captured.",
                                          text: '',
                                          icon: "success",
                                          timer: 5000, // 5 seconds
                                          timerProgressBar: true, // Show progress bar for the timer
                                          // willClose: () => {
                                          // 	// Automatically submit the form when the alert closes
                                          // 	$("#walletPaymentForm").submit();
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
   
                                    setTimeout(() => {
                                       if ($('#walletAddCenter').hasClass('show')) {
   
                                          $('body').addClass('modal-open');
   
                                       }
                                    }, 2000);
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

   let paymentCheckInterval;
   let wasDelButtonDisabled;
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
			//  dataType: "json", //Test -- Bypassed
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
                                       $(target).parent().find('label.error').remove();
                                       $(data_amount).prop('readonly', true);
                                       if(delButton === '.deleteAddRow1') {
                                          $('#amount').prop('readonly', true);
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
                                       
                                       let payloadField = $("#icici_payment_payload");
                                       // Existing value
                                       let existingPayload = payloadField.val();
                                       existingPayload = existingPayload ? JSON.parse(existingPayload) : [];
                                       // Push new response
                                       existingPayload.push(responsedata);
                                       // Save back
                                       payloadField.val(JSON.stringify(existingPayload));
   
                                       // Prevent accidental refresh/close
                                       window.paymentConfirmed = true;
                                       $('#walletAddCenter').find('.close_btn').removeAttr('data-dismiss');
   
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
   
                                    setTimeout(() => {
                                       if ($('#walletAddCenter').hasClass('show')) {
   
                                          $('body').addClass('modal-open');
   
                                       }
                                    }, 2000);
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
      var packageid  = "<?php echo isset($parsedData['package_id']) && !empty($parsedData['package_id']) ? htmlspecialchars($parsedData['package_id']) : 'N/A';  ?>";
      var text       = $("#package option[value='" + packageid + "']").text();
      if(text){
         $("#package_id").text(text);
      }

      var doctor_id        = "<?php echo isset($parsedData['doctor_id']) && !empty($parsedData['doctor_id']) ? htmlspecialchars($parsedData['doctor_id']) : 'N/A';  ?>";
      var doctorname       = $("#doctor_id option[value='" + doctor_id + "']").text();

      if(doctorname){
         $("#doctor_info").text(doctorname);
      }


      $(document).on('click', '.addpaymenttoorder-btn', function() {

         var formdata = $(this).attr('data-formdata');
         var payload  = $(this).attr('data-razarpay_receipt');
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

         $("#retrybtn").toggleClass('show');

      });

      // ## Payment Split Logic -- UI ##
      let globalPayuAmount = 0;

      $(document).on('click', '.addMorePaymentMedicine', function() {

         if($('#package').val() == '') {
            Swal.fire('Info', 'Please select a package first.', 'info');
            return false;
         } 

         let recieved_amount = $('#amount').val() || 0;

         if(recieved_amount <= 0) {
            Swal.fire('Info', 'Please enter a valid paid amount first.', 'info');
            return false;
         }

         var firstAmt = $('.amountFirstHalf').val();
         var layout_id = $(this).attr('data-layout');

         let firstMode   = $('#order_payment_mode_' + layout_id);
         let firstMethod = $('#payment_method_' + layout_id);
         let firstTxn    = $('#transaction_id_' + layout_id);
         let firstAmount = $('#amount_' + layout_id);

         // ---------- FIRST ROW VALIDATION ----------

         if(firstMethod.val() == '') {
               Swal.fire('Info', `Please select payment method for first half.`, 'info');
               firstMethod.focus();
               return false;
         }

         if(Number(firstAmt) > Number(recieved_amount) ){
               Swal.fire('Info', `Amount must be less than or equal to ${recieved_amount}.`, 'info');
               return false;
         } else if(firstAmt <= 0 ){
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

         let selector = $("#addMorePaymentTr_" + layout_id); 
         let selector2 = $("#addMorePaymentTr_1_" + layout_id);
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
               $(selector).find('.pushOrder').addClass('d-none');

               $(selector).find('#mode_div_1_' + layout_id).addClass('col-md-3').removeClass('col-md-2');
               $(selector).find('#payment_method_div_1_' + layout_id).addClass('col-md-3').removeClass('col-md-2');
               $(selector).find('#other_method_div_1_' + layout_id).addClass('d-none');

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
                  $(selector).find('.amountSecondHalf').val(recieved_amount);
               }
               else if(Number(firstAmt) > 0 && Number(firstAmt) < Number(recieved_amount)) {
                  $(selector).find('.amountSecondHalf').val(Number(recieved_amount) - Number(firstAmt));
               }
               else {
                  $(selector).find('.amountSecondHalf').val(0);
               }

         } else if($(selector2).hasClass('d-none')) {
               // ---------- SECOND + FIRST VALIDATION ----------
               var secondAmt = $('.amountSecondHalf').val();
               if(secondAmt <= 0 ){
                  Swal.fire('Info', `Amount must be greater than 0.`, 'info');
                  return false;
               }
               let usedAmount = Number(firstAmt) + Number(secondAmt);

               if($('#payment_method_1_' + layout_id).val() == '') {
                  Swal.fire('Info', `Please select payment method for second half.`, 'info');
                  $('#payment_method_1_' + layout_id).focus();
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
               
               $('#order_payment_mode_1_' + layout_id).css({
                  'pointer-events': 'none',
                  'background-color': '#e9ecef'
               });
               $('#payment_method_1_' + layout_id).css({
                  'pointer-events': 'none',
                  'background-color': '#e9ecef'
               });
               $('.amountSecondHalf').attr('readonly', true);
               $('.deleteAddRow').prop('disabled', true);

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
               $(selector2).find('.pushOrder').addClass('d-none');

               $(selector2).find('#mode_div_2_' + layout_id).addClass('col-md-3').removeClass('col-md-2');
               $(selector2).find('#payment_method_div_2_' + layout_id).addClass('col-md-3').removeClass('col-md-2');
               $(selector2).find('#other_method_div_2_' + layout_id).addClass('d-none');


               $(selector2).find('.amountThirdHalf').val(Number(recieved_amount) - Number(firstAmt) - Number(secondAmt)).attr('readonly', true);

               $(this).hide();
               
         }
      });

      $(document).on('click', '.deleteAddRow', function() { 
         let layout_id = $(this).attr('data-layout');
         var prevTrans = $('#transaction_id_' + layout_id).val();
         var prevMethod = $('#payment_method_' + layout_id).val();
         let html = '<option value="">--Select--</option>';

         if((prevMethod == 'razarpay_pos_mancine' || prevMethod == 'PayU' || prevMethod == 'icici_pos_machine') && prevTrans != '') {
         } else {
               $('#order_payment_mode_' + layout_id).css({
                  'pointer-events': 'auto',
                  'background-color': '#fff'
               });
               $('#payment_method_' + layout_id).css({
                  'pointer-events': 'auto',
                  'background-color': '#fff'
               });
               $('.amountFirstHalf').removeAttr('readonly');
         }

         var parent = $(this).attr('data-parent'); 
         let selector = $(parent); 
         // $(selector).addClass('d-none').removeClass('d-flex');
         $(selector).addClass('d-none');
         $(selector).find('select, input').removeClass('required');
         $(selector).find('select, input').css({ border: '1px solid #ced4da' });

         $(selector).find('select[name="payment[payment_mode][]"]').val('').trigger('change');
         $(selector).find('select[name="payment[payment_method][]"]').val('').html(html); //.trigger('change')
         $(selector).find('.pushOrder').addClass('d-none');

         $(selector).find('#mode_div_1_' + layout_id).addClass('col-md-3').removeClass('col-md-2');
         $(selector).find('#payment_method_div_1_' + layout_id).addClass('col-md-3').removeClass('col-md-2');
         $(selector).find('#other_method_div_1_' + layout_id).addClass('d-none');
      });
      $(document).on('click', '.deleteAddRow1', function() { 
         let layout_id = $(this).attr('data-layout');
         var prevTrans = $('#transaction_id_1_' + layout_id).val();
         var prevMethod = $('#payment_method_1_' + layout_id).val();
         let html = '<option value="">--Select--</option>';

         if((prevMethod == 'razarpay_pos_mancine' || prevMethod == 'PayU' || prevMethod == 'icici_pos_machine') && prevTrans != '') {
         } else {
               $('.deleteAddRow').removeAttr('disabled');
               $('#order_payment_mode_1_' + layout_id).css({
                  'pointer-events': 'auto',
                  'background-color': '#fff'
               });
               $('#payment_method_1_' + layout_id).css({
                  'pointer-events': 'auto',
                  'background-color': '#fff'
               });
               $('.amountSecondHalf').removeAttr('readonly');
         }

         var parent = $(this).attr('data-parent'); 
         let selector = $(parent); 
         // $(selector).addClass('d-none').removeClass('d-flex');; 
         $(selector).addClass('d-none');
         $(selector).find('select, input').removeClass('required');
         $(selector).find('select, input').css({ border: '1px solid #ced4da' });

         $(selector).find('select[name="payment[payment_mode][]"]').val('').trigger('change');
         $(selector).find('select[name="payment[payment_method][]"]').val('').html(html); // .trigger('change')
         $(selector).find('.pushOrder').addClass('d-none');

         $(selector).find('#mode_div_2_' + layout_id).addClass('col-md-3').removeClass('col-md-2');
         $(selector).find('#payment_method_div_2_' + layout_id).addClass('col-md-3').removeClass('col-md-2');
         $(selector).find('#other_method_div_2_' + layout_id).addClass('d-none');
         
         $('.addMorePaymentMedicine').show();
      });

      // // ## Payment Split Logic -- INPUT ##
      // function calculateSplitAmount() {

      //    let totalAmount = globalPayuAmount || 0;

      //    let totalEntered = 0;

      //    $('input[name="payment[amount][]"].required').each(function () {

      //          totalEntered += parseInt($(this).val()) || 0;

      //    });

      //    // Disable button if exceeded
      //    if (totalEntered > totalAmount) {

      //          $('.cf_btn').prop('disabled', true);

      //    } else {

      //          $('.cf_btn').prop('disabled', false);
      //    }
      // }

      // ## Payment Split Logic ##
      function calculateSplitAmount(changedInput) {

         let totalAmount = $('#amount').val() || 0;

         let inputs = $('#walletAddCenter').find('input[name="payment[amount][]"].required:visible');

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

               // Only digits
               this.value = this.value.replace(/\D/g, '');
               calculateSplitAmount(this);

         }
      );

      window.paymentConfirmed = false;

      window.onbeforeunload = function () {
         if (window.paymentConfirmed) {
               return "Payment already captured. Please complete invoice process.";
         }
      };

      <?php if(is_franchise($branch_id)) { ?>
      // ========================== SUCCESS payments auto show ===========================
      var razorpayPayments = [];

      var payuPayments = [];

      var iciciPayments = [];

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

         var payment_type = 'wallet_fee';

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

                  // console.log(res.wallet_formdata);

                  $wallet_data = res.wallet_formdata;
                  if ($wallet_data && $wallet_data.package_id) {

                     $('#package').val($wallet_data.package_id).trigger('change').css({
                        'pointer-events':'none',
                        'background-color':'#e9ecef'
                     });

                     let discountbenifit = $("#package option:selected").attr('data-discountbenifit');

                     $('.discountBenefit').remove();

                     if(discountbenifit){

                        let htmlBenefit = `
                              <p class='discountBenefit alert-warning m-1 p-1'>
                                 ${discountbenifit}
                              </p>
                        `;

                        $('#package').parent().append(htmlBenefit);

                     }

                     $('#doctor_id').val($wallet_data.doctor_id).trigger('change').css({
                        'pointer-events': 'none',
                        'background-color': '#e9ecef'
                     });
                     $('#patient_type').val($wallet_data.patient_type).trigger('change').css({
                        'pointer-events': 'none',
                        'background-color': '#e9ecef'
                     });
                     $('#totalamount').val($wallet_data.totalamount).attr('readonly', 'readonly');
                     setTimeout(() => {
                        $('#amount').val($wallet_data.amount).removeAttr('readonly', 'readonly');
                     }, 1000);
                     $('#discount_rs').val($wallet_data.discount_rs).attr('readonly', 'readonly');
                     $('#discount').val($wallet_data.discount).attr('readonly', 'readonly');
                     $('#staffName').val($wallet_data.staff_name).attr('readonly', 'readonly');
                     $('#staffCode').val($wallet_data.staff_code).attr('readonly', 'readonly');
                     $('#re_mark').val($wallet_data.remark);
                     $('#sanklp_type').val($wallet_data.sanklp_type);

                     if($wallet_data.pending) {
                        $('#due').val($wallet_data.pending);
                        $('.installmentOption').removeClass('d-none');
                     }

                     if($wallet_data.cgm) {
                        $('.cgmInstall').removeClass('d-none');
                        $('#cgm_ins').val($wallet_data.cgm).trigger('change').css({
                           'pointer-events': 'none',
                           'background-color': '#e9ecef'
                        });
                     }
 
                  }

                  razorpayPayments =
                     res.razorpay || [];

                  payuPayments =
                     res.payu || [];

                  iciciPayments =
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

         razorpayPayments.forEach(function(p){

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

         payuPayments.forEach(function(p){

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
         iciciPayments.forEach(function(p){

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
            
               $('#amount').prop('readonly', true);

         }

         var rowMap=[

               {

                  mode:'#order_payment_mode_'+layout,
                  method:'#payment_method_'+layout,
                  txn:'#transaction_id_'+layout,
                  rr:'#rrNumber_'+layout,
                  paymentCardBrand:'#paymentCardBrand_'+layout,
                  paymentCardType:'#paymentCardType_'+layout,
                  paymentMode:'#paymentMode_'+layout,
                  amount:'#amount_'+layout,
                  deleteBtn:''

               },

               {

                  mode:'#order_payment_mode_1_'+layout,
                  method:'#payment_method_1_'+layout,
                  txn:'#transaction_id_1_'+layout,
                  rr:'#rrNumber_1_'+layout,
                  paymentCardBrand:'#paymentCardBrand_1_'+layout,
                  paymentCardType:'#paymentCardType_1_'+layout,
                  paymentMode:'#paymentMode_1_'+layout,
                  amount:'#amount_1_'+layout,
                  deleteBtn:'.deleteAddRow'

               },

               {

                  mode:'#order_payment_mode_2_'+layout,
                  method:'#payment_method_2_'+layout,
                  txn:'#transaction_id_2_'+layout,
                  rr:'#rrNumber_2_'+layout,
                  paymentCardBrand:'#paymentCardBrand_2_'+layout,
                  paymentCardType:'#paymentCardType_2_'+layout,
                  paymentMode:'#paymentMode_2_'+layout,
                  amount:'#amount_2_'+layout,
                  deleteBtn:'.deleteAddRow1'

               }

         ];

         allPayments.forEach(function(payment,index){

               if(index>2){

                  return;

               }

               if(index==1){

                  enableSplitRow('#addMorePaymentTr_'+layout);

               }

               if(index==2){

                  enableSplitRow('#addMorePaymentTr_'+layout);

                  enableSplitRow('#addMorePaymentTr_1_'+layout);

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

         $("#payment_payload")
               .val(
                  JSON.stringify(payloads)
               );

         $("#icici_payment_payload")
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
         $('.payment_method').html('<option value="">--Select--</option>');

         $('#cancel-payment').on('click', function() {
            if(paymentCheckInterval) {
               clearInterval(paymentCheckInterval);
               paymentCheckInterval = null;
            }
            $('#countdownModal').modal('hide');
            $('#' + button).prop('disabled', false).html(`<i class="fa fa-qrcode"></i> Collect Payment`);
            if (!wasDelButtonDisabled) {
                $(delButton).prop('disabled', false);
            }

            setTimeout(() => {
               if ($('#walletAddCenter').hasClass('show') || $('#bootstrapPopup').hasClass('show')) {

                  $('body').addClass('modal-open');

               }
            }, 2000);

         });
      });

      $(document).on('change', '.payment__mode', function () {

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

      $('#staffName').on('input keyup', function() {
         let value = $(this).val();

         // Remove everything except letters, spaces and dots
         value = value.replace(/[^a-zA-Z.\s]/g, '');

         // Allow only one dot
         let parts = value.split('.');
         if (parts.length > 2) {
            value = parts.shift() + '.' + parts.join('').replace(/\./g, '');
         }

         $(this).val(value);
      });

      $('#deliveryCharge').on('input', function() {

         let value = $(this).val();

         // allow only numbers + decimal
         value = value.replace(/[^0-9]/g, '');

         $(this).val(value);
      });

      // Convert number to words and display it in target element 
      function amountInWords(amount, target) { amount = parseInt(amount, 10) || 0; const ones = [ '', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen' ]; const tens = [ '', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety' ]; function convertNumber(num) { if (num < 20) { return ones[num]; } if (num < 100) { return tens[Math.floor(num / 10)] + (num % 10 ? ' ' + ones[num % 10] : ''); } if (num < 1000) { return ones[Math.floor(num / 100)] + ' Hundred' + (num % 100 ? ' ' + convertNumber(num % 100) : ''); } if (num < 100000) { return convertNumber(Math.floor(num / 1000)) + ' Thousand' + (num % 1000 ? ' ' + convertNumber(num % 1000) : ''); } if (num < 10000000) { return convertNumber(Math.floor(num / 100000)) + ' Lakh' + (num % 100000 ? ' ' + convertNumber(num % 100000) : ''); } return convertNumber(Math.floor(num / 10000000)) + ' Crore' + (num % 10000000 ? ' ' + convertNumber(num % 10000000) : ''); } let words = convertNumber(amount) + ' Rupees Only'; $(target).text(words).show(); }
</script>
