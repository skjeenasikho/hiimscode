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

$branchName = '';
if (!empty($name->branch_id)) {
    $branch = $CI->Branch_model->get_branch($name->branch_id);
    if (!empty($branch)) {
        $branchName = $branch['name'];
    }
}
$CI =& get_instance();
$group_id = $CI->session->userdata('group_id');

$paymentTypeMap ='wallet_fee';
$paymentType = isset($paymentTypeMap) ? $paymentTypeMap : '';
$lastSegment = end(explode('/', trim(parse_url(urldecode($this->input->get('back')), PHP_URL_PATH), '/')));

?>
<script>
    var UHID          = "<?php echo $this->input->get('uid'); ?>";
    var patientName   = "<?php echo addslashes($name->patient); ?>";
    var patientPhone  = "<?php echo $name->contact_number; ?>";
    var payableAmount = 1;
    var branch        = "<?php echo $branchName; ?>";
    var paymentType   = "<?php echo $paymentType; ?>";
</script>
<div class="modal fade" id="walletAddCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLongTitle">Add Shuddhi Sankalp Package</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <form action="<?= base_url('wallet/paymentDeposit') ?>" class="form-horizontal walletPaymentForm" id="walletPaymentForm" enctype="multipart/form-data" method="post" accept-charset="utf-8">
            <div class="modal-body">
               <?php crsfToken(); ?>
               <input type="hidden" name="patient_id" value="<?= $_GET['uid']; ?>" />
               <div class="row">
                  <div class="col-md-6">
                     <div class="form-group">
                        <label for="payment_category_id" class="col-md-8 control-label">Packages<span class="cred">*</span></label>
                        <div class="col-md-12">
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
                        
                     </div>
                     <div class="form-group cgmInstall d-none">
                        <label for="price" class="col-md-8 control-label">CGM Installation<span class="cred">*</span></label>
                        <div class="col-md-12">
                           <select class="form-control" name="cgm" required >
                                 <option value=''>--Select--</option>
                                 <option value='At_Home'>At Home</option>
                                 <option value='At_Clinic'>At Clinic</option>
                           </select>
                        </div>
                     </div>
                     <div class="form-group">
                        <label for="patient_type" class="col-md-8 control-label">Patient Type<span class="cred">*</span></label>
                        <div class="col-md-12">
                           <select class="form-control" name="patient_type" required >
                                 <option value=''>--Select--</option>
                                 <option value='opd'>OPD</option>
                                 <option value='ipd'>IPD</option>
                                 <option value='day_care'>Day Care</option>
                           </select>
                        </div>
                     </div>
                     <div class="form-group ">
                        <label for="price" class="col-md-8 control-label">Discount Rs.</label>
                        <div class="col-md-12">
                           <input type="text" name="discount_rs" value="" readonly class="form-control" id="discount_rs">
                        </div>
                     </div>
                     <div class="form-group ">
                        <label for="price" class="col-md-8 control-label">Discount %</label>
                        <div class="col-md-12">
                           <input type="text" name="discount" value="" readonly class="form-control" id="discount">
                        </div>
                     </div>
                     <div class="form-group ">
                        <label for="price" class="col-md-8 control-label">Staff Name</label>
                        <div class="col-md-12">
                           <input type="text" oninput="checkAlphaNNumber(this)" name="staff_name" value="" class="form-control" id="staffName">
                        </div>
                     </div>
                     <div class="form-group ">
                           <label for="price" class="col-md-8 control-label">Staff Employee Code</label>
                           <div class="col-md-12">
                              <input type="text" name="staff_code" oninput="checkAlphaNNumber(this)" value="" class="form-control" id="staffCode">
                           </div>
                        </div>
                     <div class="form-group" id="online_payment_method">
                           <label for="payment_method" class="col-md-8 control-label">Payment Method<span class="cred">*</span></label>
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
                                    <input type="text" id="payuPhone" class="form-control mb-2" placeholder="Enter Mobile Number">
                                    <button type="button" class="btn btn-success" id="sendPayuLink">
                                    Send Payment Link
                                    </button>
                                 </div>
                              </div>
                              <div class=" mt-2 form-group onlinePayment">
                                 <label for="payment_method" class="control-label">Transaction<span class="cred">*</span></label>
                                 <input type='text' oninput="checkAlphaNNumber(this)" class="form-control" name="transaction" id="transaction" required />
                              </div>
                           </div>
                     </div>
                     <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="addDeliveryCharge">
                        <label class="form-check-label mx-3" id="addDeliveryChargeLabel" for="addDeliveryCharge">Add Delivery charges in this package.</label>
                     </div>

                    
                     <div class="col-md-12 mt-2">
                           <input  class="form-control" name="deliveryCharge" id="deliveryCharge" style="display: none;" />
                     </div>            
                  </div>
                  <div class="col-md-6 ">
                        <?php 
                              if( in_array('doctor_assign', $access) ){ ?>
                                 <div class="form-group ">
                                    <label for="price" class="col-md-8 control-label">Doctor <?= ( !in_array(_allSession('id'), [868, 1143])  && !in_array(_allSession('group_id'), [10]) )? '<span class="cred">*</span>':'' ?></label>
                                    <div class="col-md-12">
                                       <select class="js-example-basic-single form-control" name="doctor_id" id="doctor_id" <?= (!in_array(_allSession('id'), [868, 1143])  && !in_array(_allSession('group_id'), [10]) )? 'required':'' ?>  >
                                             <option value="">--Select--</option>
                                                   <?php if( $doctors ){
                                                            foreach($doctors as $key => $value){ ?>
                                                               <option value="<?= $value['id'] ?>"><?= "{$value['name']}" ?></option>
                                                   <?php } } ?>
                                       </select>
                                    </div>
                                 </div>
                        <?php } ?> 

                        <div class="form-group ">
                           <label for="price" class="col-md-8 control-label">Total Amount</label>
                           <div class="col-md-12">
                              <input type="text" name="totalamount" value="" readonly class="form-control" id="totalamount">
                           </div>
                        </div>
                        <div class="form-group ">
                           <label for="price" class="col-md-8 control-label">Paid Amount</label>
                           <div class="col-md-12">
                              <input type="text" name="amount" onkeypress='validate(event)' value="" readonly class="form-control" id="amount" >
                           </div>
                        </div>
                        <div class="form-group installmentSelection d-none">
                           <label for="price" class="col-md-8 control-label">No. of Paying Installments<span class="cred">*</span></label>
                           <div class="col-md-12">
                              <select name="installment_number" class="form-control" id="installment"></select>
                           </div>
                        </div>
                        <div class="form-group installmentOption d-none">
                           <label for="price" class="col-md-8 control-label">Due</label>
                           <div class="col-md-12">
                              <input type="text" name="pending" value="" readonly class="form-control" id="due" required="">
                           </div>
                        </div>
                        <div class="form-group d-none campaignField">
                           <label for="price" class="col-md-8 control-label">Camp Offer</label>
                           <div class="col-md-12">
                              <select class="form-control" name="campaign">
                                 <option value="">--Select--</option>
                                 <option value="yes">Yes</option>
                                 <option value="no">No</option>
                              </select>
                              
                           </div>
                        </div>
                        <div class="form-group ">
                           <label for="price" class="col-md-8 control-label">Payment Image<?= (in_array('payment_image',$requiredFields)?'<span class="cred">*</span>':'') ?></label>
                           <div class="col-md-12">
                              <label class="picture control-label" for="picture__input" tabIndex="0">
                                    <span class="picture__image"></span>
                              </label>
                              <input type="file" name="payment_image[]" accept="image/*" id="picture__input" <?= (in_array('payment_image',$requiredFields)?'required':'') ?> multiple >
                           </div>
                        </div>
                        <div class="form-group ">
                        <label for="price" class="col-md-8 control-label">Remark</label>
                           <div class="col-md-12">
                              <textarea class="form-control" oninput="checkAlphaNNumber(this)" name="remark"></textarea>
                           </div>
                        </div>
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

            <div class="modal-footer">
               <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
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
            
            </div>
         </div>
  </div>


<script>

    $(document).on('change', '.payment_method', function () {
    const isPayU = $(this).val() === 'PayU';
    const $payuSection = $('#payuPaymentSection');

    $payuSection.toggleClass('d-none', !isPayU)
                .toggleClass('d-block', isPayU);

    if (isPayU) {
        var amount = $('#amount').val().trim();

         if (amount === '' || isNaN(amount) || parseFloat(amount) <= 0) {
            alert('Please enter a valid amount');
            return false;
         }

         payableAmount = parseFloat(amount); 
        resetPayUModal();
    }
   });
// $('#payuModal').on('show.bs.modal', function () {
//     $('#payuOptions').show();
//     $('#payuQrSection, #payuPhoneSection').hide();
// });
function resetPayUModal() {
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
           // amount: globalPayuAmount, // test amount
            amount: payableAmount,
            name: patientName,
            phone: patientPhone,
            branch: branch,
            payment: paymentType,
        }),
        success: function (res) {
            // Hide loading indicator
            $('#qrLoadingIndicator').hide();

            if (res.status) {
                $('.scan-pay').removeClass('d-none');
                // Set QR Image and show it
                $('#qrImage').attr('src', res.url).show();

                // Store transaction ID
                $('#qr_transaction_id').val(res.transaction_id);
                
              //  $('#payuModal .btn-close, #payuModal .close').remove();
                 //$('#payu-loader').show();
                 //$('#transaction-wrapper #payu-loader').show();
                 $('#payu-loader').show();
                 $('#transaction').prop('readonly', true);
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
    var packageText = $('#package option:selected').text();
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
            //amount: globalPayuAmount,
			amount: payableAmount,
            name: patientName,
            branch: branch,
            payment: paymentType,
            walletName: packageText
        }),
        success: function (response) {
            if (response.status) {
                alert('Payment link sent successfully to ' + phone);
                //$('#payuModal').modal('hide');
                
                // Store transaction ID for polling
                if (response.transaction_id) {
                    $('#qr_transaction_id').val(response.transaction_id);
                    // Start polling for payment status
                     //$('#payu-loader').show();
                     //$('#transaction-wrapper #payu-loader').show();
                     $('#payu-loader').show();

                     // optional: disable input while verifying
                     $('#transaction').prop('readonly', true);
                    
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
    var reference_id          	= "<?php echo $lastSegment; ?>";
    var reference_type          	= "wallet";

        $.ajax({
            url: "<?php echo base_url('V1/payu_qr_payment_status'); ?>",
            type: "POST",
            contentType: "application/json",
            data: JSON.stringify({ transactionId: txnId,uuid: UHID,referenceId: reference_id,referenceType: reference_type }),
            success: function (res) {

                if (res.payment_status === 'SUCCESS') {
                    clearInterval(poll);
                     //$('.transaxtion_id_payu').val(txnId);
                  //    $('#appointment_payment_mode')
                  //   .val('online')
                  //   .trigger('change')
                  //   .prop('disabled', true);

                // Hidden field to submit value
                  //   if (!$('#appointment_payment_mode_hidden').length) {
                  //       $('<input>', {
                  //           type: 'hidden',
                  //           id: 'appointment_payment_mode_hidden',
                  //           name: 'appointment_payment_mode',
                  //           value: 'online'
                  //       }).appendTo('form');
                  //   }
    
                    // Payment Method → PayU
                  //   $('#payment_method')
                  //       .val('PayU')
                  //       .trigger('change')
                  //       .prop('disabled', true);
    
                    // Hidden field to submit value
                  //   if (!$('#payment_method_hidden').length) {
                  //       $('<input>', {
                  //           type: 'hidden',
                  //           id: 'payment_method_hidden',
                  //           name: 'payment_method',
                  //           value: 'PayU'
                  //       }).appendTo('form');
                  //   }
                     $('.transaxtion_id_payu').val(res.bank_ref_num).prop('readonly', true);
                    // Hide all PayU related sections at once
                    //$('#payuOptions, #payuQrSection, #payuPhoneSection').addClass('d-none');
                    // Close modal safely
                    // $('#payuModal').modal('hide'); 
                    //alert('Payment Successful');
                     showPayuSuccessMessage();
                     //$('#payu-loader').hide();
                     //$('#transaction-wrapper #payu-loader').hide();
                     $('#payu-loader').hide();
                     $('#transaction').prop('readonly', false);
                  //     setTimeout(() => {
                  //       $('#payuModal').modal('hide');
                  //   }, 5000);
                }
                //FAILED
                if (res.payment_status === 'FAILED') {
                    clearInterval(poll);
                    showPayuErrorMessage(msg = 'Payment Failed')
                }
                if (attempts >= maxAttempts) {
                    clearInterval(poll);
                  //  $('#payuModal').modal('hide');
                    //$('#payu-loader').hide();
                    //$('# payu-loader').hide();
                    $('#payu-loader').hide();
                     $('#transaction').prop('readonly', false);

                    $('#payment_method').val('');
                    //$('#appointment_payment_mode').val('');
                    alert('Payment verification timeout. Please refresh.');
                }
            }
        });
    }, 10000);
}
$(window).on('beforeunload', function () {
    clearInterval(poll);
});
   $(document).ready(function(){

      $('#walletAddCenter').on('show.bs.modal', function() {
         $('.modal-footer').find('button[type="submit"]').prop('disabled', false);
      });

      
   });
 

   $("#walletPaymentForm").validate({
      submitHandler: function(form) {
         let isSubmitForm = true;
         let fileRequired = $("input[type=file]").attr('required');
         if( typeof fileRequired !== 'undefined' && fileRequired !== false ){
            if ($('input[type=file]').get(0).files.length === 0) {
               $('input[type=file]').children(`.error`);
               $('input[type=file]').after(`<span class='error' id='imageError'>Payment Image is required.</span>`)
               isSubmitForm = false;
            }
         }

         if( isSubmitForm ){
            $('#walletPaymentForm').find('button[type="submit"]').prop('disabled', true);
            $('#walletPaymentForm').submit();
         }
      }
   });
    
    
   $(document).on('change', '#payment_method', function(){
      let selectedVal = $(this).children('option:selected').val();
      if( selectedVal == 'Cash' ){
         $('#transaction').prop('required', false);
         $('#transaction').siblings('label').children('.cred').text('');
         $('#transaction').prop('aria-invalid', false);
         $('#transaction').rules('remove', 'required minlength');
      }
      else if(selectedVal == 'razarpay_pos_mancine'){
         $('.modal-footer').find('button[type="submit"]').prop('disabled', true);
         var amount = $('#amount').val();
         $('#transaction').prop('required', true);
         $('#transaction').siblings('label').children('.cred').text('*');
         $('#transaction').prop('aria-invalid', true);
         
         if(amount > 0){
            var branch_id       	   = "<?php echo $this->session->userdata('login_branch'); ?>";
            var uhid       			= "<?php echo $_GET['uid']; ?>";
            var contact_number      = "<?php echo $name->contact_number; ?>";
            var appointment_id      = "<?php echo $appointment['id']; ?>";

            var payment_type      	= "wallet_fee";
            var formData            = $("#walletPaymentForm").serialize();

            var doctor_id           = $("#doctor_id").val();
            if (doctor_id) {  // Check if doctor_id is not empty
               razarpayPayInit(selectedVal, amount, branch_id, uhid, contact_number, appointment_id, payment_type,formData);
            }
            else {
               alert("Please select a doctor before proceeding.");
               $("#payment_method").val(""); // Reset select box

            }
         
         }
         
      }
      else{
         $('.modal-footer').find('button[type="submit"]').prop('disabled', false);

         $('#transaction').prop('required', true);
         $('#transaction').siblings('label').children('.cred').text('*');
         $('#transaction').prop('aria-invalid', true);
         $('#transaction').rules('add', {
            required: true,
            minlength: 6
        });
      }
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


   function razarpayPayInit(val, amount, branch_id, uhid, contact_number, appointment_id, payment_type,formData) {
      $.ajax({
			 url: "<?php echo base_url('admin/ajaxdata/generate_pos_manchine_service_request') ?>",
			 type: "post",
			 //dataType: "json",
			 data: {'payment_method':val, "ci_csrf_token" : "","amount":amount,"branch_id":branch_id,"uhid":uhid,"contact_number":contact_number,"appointment_id":appointment_id,'payment_type':payment_type},
			 success: function(response) {

				console.log('response',response);
                if (response.error) {
                  Swal.fire({
                     title: "Payment Request Failed",
                     text:  response.error,
                     icon: "error"
                  })
                } else if (response.success) {

                    let p2pRequestId 	= response.p2pRequestId;

					let paymentCheckInterval = setInterval(function() {
						// Use the promise and handle success and failure
						check_pos_manchine_payment_status(p2pRequestId, val, amount, branch_id,appointment_id,payment_type,formData)
							.then(function(responsedata) {
											
								if (typeof responsedata === 'string') {
									var jsonResponse = JSON.parse(responsedata); 
									if (jsonResponse) {
										let resultInfo 					= jsonResponse.status;
										let txnId 						   = jsonResponse.txnId;
										let abstractPaymentStatus 		= jsonResponse.abstractPaymentStatus;

										if (abstractPaymentStatus === 'SUCCESS') {
											// Cancel the interval when payment is successful
											clearInterval(paymentCheckInterval);

											$('#countdownModal').modal('hide');
											$("#transaction").val(txnId);
											$("#payment_payload").val(responsedata);
											Swal.fire({
												title: "Payment successfully captured.",
												text: '',
												icon: "success",
												timer: 5000, // 5 seconds
												timerProgressBar: true, // Show progress bar for the timer
												willClose: () => {
													// Automatically submit the form when the alert closes
													$("#walletPaymentForm").submit();
												}
											});
										}else if (abstractPaymentStatus == 'FAILED') {
											// Cancel the interval when payment fails
											clearInterval(paymentCheckInterval);
											Swal.fire({
												title: "Payment Failed",
												text: responsedata.errorMessage,
												icon: "error",
												timer: 3000, // 5 seconds
												timerProgressBar: true, // Show progress bar for the timer
												willClose: () => {
													window.location.reload();
												}
											}).then((result) => {
												if (result.isConfirmed) {
													window.location.reload();
												}
											});
											$('#countdownModal').modal('hide');
										} 
									}
								}
							})
							.catch(function(error) {
								console.log('Error:', error);
								// Handle the error here
							});
					}, 10000); // 10000 milliseconds = 10 seconds


                    if (response.success && p2pRequestId !='') {
                        Swal.fire({
                        title: "Payment has been initiated",
                        text: " Kindly complete the process at your earliest convenience.",
                        icon: "success",
                        timer: 2000, // 5 seconds
                        timerProgressBar: true, // Show progress bar for the timer
                        willClose: () => {
                           showCountdownModal();
                        }
                     }).then((result) => {
                        if (result.isConfirmed) {
                           showCountdownModal();
                        }
                     });

                    } else {
                        Swal.fire({
                           title: "Payment Request Failed",
                           text: resultInfo.resultMsg,
                           icon: "error"
                        })
                    }
                } else {
                     Swal.fire({
                        title: "Payment Request Failed",
                        text: response.message,
                        icon: "error"
                     })
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                alert("AJAX Error: " + textStatus + ": " + errorThrown);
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

         console.log('formdata',params);
         var payment_method = params.payment_method;
         var transaction_id = $(this).attr('data-transaction_id');
         $("#transaction").val(transaction_id);
         $("#payment_method").val(payment_method);
         $("#payment_payload").val(payload);

         $("#retrybtn").toggleClass('show');

      });
</script>
