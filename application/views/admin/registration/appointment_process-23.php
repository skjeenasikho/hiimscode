<div class="hidden_form">
<style>
   .progress-bar {
   transition: width 1s linear;
   }
   .modal-backdrop {
   pointer-events: none !important; /* Prevents any interaction with the backdrop */
   }
   #payu-loader {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.3);
    z-index: 1040; /* Bootstrap modal is 1050 */
}
</style>
<div class="card">
   <div class="card-body">
      <h5 class="font-20 mt-15 mb-1">Appointment Receipt Details</h5>
      <?php
         if($machine_history) { 
         $is_picture = json_decode($payment_receipt,true);
         if(isset($is_picture['data']) && is_array($is_picture['data'])){
         	if(isset($is_picture['data']['razarpay_receipt']) && !empty($is_picture['data']['razarpay_receipt'])){
         		$razarpay_receipt = base_url('/').'public/uploads/razarpay_receipt/'.$is_picture['data']['razarpay_receipt'];
         	}else{
         		$razarpay_receipt = '';
         
         	}
         
         	$order_id         = 'yes';
         	
         }else{
         	$order_id         = 'no';
         }
         ?>
      <div class="float-right">
         <a href="javascript:;" class="btn btn-info get_payment_history" data-orderid="<?php echo $order_id;?>" data-razarpay_receipt="<?php echo $razarpay_receipt;?>" data-amount="<?php echo $machine_history->amount; ?>" data-branch_id ="<?php echo $appointment['branch_id']; ?>" data-p2pRequestId="<?php echo $machine_history->p2pRequestId; ?>"> Razapay Payment History</a>
      </div>
      <?php } ?>
      <?php 
         $this->CI->load->model('Doctor_model'); 
         $DoctorArr = $this->CI->Doctor_model->get_doctor($appointment['doctor_id']); 
         echo "<br>";
         echo $DoctorArr['name']." Fee ₹".$appointment['doctor_fee']; 
         echo "<br>";
         echo " Token Number: ".$appointment['token']; 
         $this->CI->load->model('Payment_model'); 
         $appPaymentArr = $this->CI->Payment_model->get_today_appointment_payment($appointment['id']);		
           if(!empty($appPaymentArr) || $appointment['doctor_fee']==0){ 
            $this->CI->load->model('Registration_model'); 
            //$appPatientArr = $this->CI->Registration_model->get_patient_registration($appointment['patient_id']); 
         $appPatientArr = $this->CI->Registration_model->getPatientPrescriptionPad($appointment['patient_id']); 
         
          $this->CI->load->model('Branch_model'); 
         $getBranchData = $this->CI->Branch_model->get_branch($appPatientArr['opdBranchId']);
          if($getBranchData['is_franchise']=='yes'){
         	 $branchArr=$this->Branch_model->get_branch(FRANCHISE_CONSULTATION_BRANCH);
          }else{
              $branchArr=$getBranchData;
          }
            ?>
      <br><br>	 
      Transaction ID: <?php echo $appPaymentArr['transaction_id'] ? $appPaymentArr['transaction_id'] : 'N\A'; ?>
      <br><br>
      Transaction Date: <?php echo $appPaymentArr['transaction_date']; ?>
      <br><br>
      <div id="printAppInvoice" style="display:none;">
         <?php include('appointment_invoice.php'); ?>
      </div>
      <div id="printPrescriptionPads" style="display:none;">
         <?php include('prescription_pad.php'); ?>
      </div>
      <?php if($appointment['doctor_fee']>0){ ?>
      <button onclick="printDiv('printAppInvoice')" id="app_print_btn" class="btn btn-info"><i class="fa fa-print"></i> Print Invoice</button>
      <?php } ?>
      <button onclick="printDiv('printPrescriptionPads')" id="app_print_btn" class="btn btn-info"><i class="fa fa-print"></i> Print Prescription Pads</button>
      <a href="<?php echo site_url('admin/registration'); ?>" class="btn btn-info"><i class="fa fa-user"></i> New Registration</a>
      <?php }else{ ?> 
      <?php echo form_open_multipart('admin/registration/add_reciept_detail/'.$appointment['id'],array("class"=>"form-horizontal","id" => "add_reciept_detail")); 
	 	if(isset(_allSession('voucherDetails')['type']) 
			&& in_array(_allSession('voucherDetails')['type'], ['opd_consultation'] ) )
		{
			include APPPATH . 'views/voucher/applyVoucher.php';
		}else{
	 
	 ?>		 
      <div class="row">
         <div class="col-md-6  mt-20">
            <div class="form-group mt-20">
               <label for="payment_mode" class="col-md-8 control-label">Mode of Payment</label> 
               <div class="col-md-10">
                  <select name="payment_mode"  id="appointment_payment_mode"  class="form-control" required>
                     <option value="">--Select--</option>
                     <option value="online">Online</option>
                     <option value="offline">Offline(Cash)</option>
                  </select>
               </div>
            </div>
            <div class="form-group" id="online_payment_method">
               <label for="payment_method" class="col-md-8 control-label">Payment Method</label> 
               <div class="col-md-10">
                  <select name="payment_method" id="payment_method" class="form-control  payment_method" required>
                     <option value="">--Select--</option>
                     <?php if($machine_count > 0) { ?>
                     <option value="razarpay_pos_mancine">Razarpay Pos Machine</option>
                     <?php } ?>
                     <option value="Paytm">Paytm</option>
                     <option value="Google Pay">Google Pay</option>
					 <option value="PayU">PayU</option>
                     <option value="Phone Pay">Phone Pay</option>
                     <option value="Savein">Savein</option>
                     <option value="Netbanking">Netbanking </option>
                     <option value="Bank Transfer">Bank Transfer</option>
                     <option value="Debit cards">Debit cards</option>
                     <option value="Credit Cards">Credit Cards</option>
                     <option value="Other">Other</option>
                  </select>
               </div>
            </div>
            <div class="form-group" id="appointment_transaction_id">
               <label for="transaction_id" class="col-md-8 control-label">Transation ID </label> 
               <div class="col-md-10"> 
                  <input type="text" name="transaction_id"  id="transaction_id"  value="" class="form-control transaxtion_id_payu" required />
                  <input type="hidden" id="payment_payload" name="payment_payload" value=""  />
               </div>
            </div>
         </div>
         <div class="col-md-6  mt-20">
            <div class="form-group">
               <label for="remark" class="col-md-8 control-label mt-20">Remark</label> 
               <div class="col-md-10 mt-1"> 
                  <textarea name="remark" class="form-control" id="remark" rows="5"></textarea> 
               </div>
            </div>
			<div class="form-group">
               <div class="col-md-10 mt-1"> 
					<?php 
                  	if(!in_array(_allSession('voucherDetails')['type'], ['opd_consultation'] ) )
					{
						include APPPATH . 'views/voucher/applyVoucher.php';
					}
					?>
               </div>
            </div>
         </div>
      </div>
	  <?php  } ?>
      <div class="form-group" id="save-btn">
         <div class="col-sm-offset-4 col-sm-8">
            <button type="submit" class="btn btn-success" id="save" >Save</button>
         </div>
      </div>
      <?php echo form_close(); ?>
      <!--End of Form to save data//-->
      <?php } ?>	
   </div>
</div>
<?php 
   $this->CI->load->model('Registration_model'); 
   $patient = $this->CI->Registration_model->get_patient_registration($appointment['patient_id']); 
   $payableAmount = $appointment['doctor_fee'];
   ?>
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
<!--JQuery-->
<div class="modal fade" id="paymentHistoryModal" tabindex="-1" role="dialog" aria-labelledby="paymentHistoryModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Payment History</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <div class="modal-body" id="payment_response">
            <div class="d-flex justify-content-center align-items-center flex-column">
               <div class="spinner-border" role="status">
                  <span class="visually-hidden"></span>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<?php
$CI =& get_instance();
$CI->load->model('Branch_model');

$branchName = '';
if (!empty($patient['branch_id'])) {
    $branch = $CI->Branch_model->get_branch($patient['branch_id']);
    if (!empty($branch)) {
        $branchName = $branch['name'];
    }
}
$CI =& get_instance();
$group_id = $CI->session->userdata('group_id');
$paymentTypeMap = [
    5 => 'medicine_order_fee',
    7 => 'service_order_fee',
    8 => 'consultancy_fee',
];
$paymentType = isset($paymentTypeMap[$group_id]) ? $paymentTypeMap[$group_id] : '';
?>
<script>
    var UHID          = "<?php echo $patient['uhid']; ?>";
    var patientName   = "<?php echo addslashes($patient['patient']); ?>";
    var patientPhone  = "<?php echo $patient['contact_number']; ?>";
    var payableAmount = "<?php echo $payableAmount; ?>";
    var branch        = "<?php echo $branchName; ?>";
    var paymentType   = "<?php echo $paymentType; ?>";
</script>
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
               <input type="hidden" id="qr_transaction_id" name="transaction_id">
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
    z-index:1040;
    text-align:center;
    pointer-events:none;
">
    <div style="
        margin-top:20%;
        color:#fff;
        font-size:14px;
    ">
        Processing, please wait...
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!--JQuery-->
<script>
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
            //amount: globalPayuAmount,
			amount: payableAmount,
            name: patientName,
            branch: branch,
            payment: paymentType
        }),
        success: function (response) {
            if (response.status) {
                alert('Payment link sent successfully to ' + phone);
                $('#payuModal').modal('hide');
                
                // Store transaction ID for polling
                if (response.transaction_id) {
                    $('#qr_transaction_id').val(response.transaction_id);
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
    var reference_id          	= "<?php echo $appointment['id']; ?>";
    var reference_type          	= "appointment";

        $.ajax({
            url: "<?php echo base_url('V1/payu_qr_payment_status'); ?>",
            type: "POST",
            contentType: "application/json",
            data: JSON.stringify({ transactionId: txnId,uuid: UHID,referenceId: reference_id,referenceType: reference_type }),
            success: function (res) {

                if (res.payment_status === 'SUCCESS') {
                    clearInterval(poll);
                     //$('.transaxtion_id_payu').val(txnId);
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
                    //$('#payuOptions, #payuQrSection, #payuPhoneSection').addClass('d-none');
                    // Close modal safely
                    // $('#payuModal').modal('hide'); 
                    //alert('Payment Successful');
                     showPayuSuccessMessage();
                     $('#payu-loader').hide();
                      setTimeout(() => {
                        $('#payuModal').modal('hide');
                    }, 5000);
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
                    $('#payment_method').val('');
                    $('#appointment_payment_mode').val('');
                    alert('Payment verification timeout. Please refresh.');
                }
            }
        });
    }, 10000);
}
$(window).on('beforeunload', function () {
    clearInterval(poll);
});

$(document).ready(function () {

    const reference_id          	= "<?php echo $appointment['id']; ?>";
    const reference_type          	= "appointment";
    const uhid           = UHID;

    $.ajax({
        url: "<?php echo base_url('V1/checkPayuPayment'); ?>",
        type: "POST",
        dataType: "json",
        data: {
            reference_id: reference_id,
            reference_type: reference_type,
            uhid: uhid
        },
        success: function (res) {
            if (res.status === true && res.payment_status === 'success') {

                // Select Mode of Payment → Online
                //$('#appointment_payment_mode').val('online').trigger('change');

                // Select Payment Method → PayU
                //$('#payment_method').val('PayU').trigger('change');

                // Set Transaction ID
                //$('#transaction_id').val(res.transaction_id);

                // Mode of Payment → Online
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
                $('#payu-loader').show();

                // Let browser render loader before heavy work
                setTimeout(function () {
                                startPayUPolling(res.transaction_id);
                }, 50);
                // Transaction ID → Readonly (input supports readonly)
                // $('#transaction_id')
                //     .val(res.transaction_id)
                //     .prop('readonly', true);
                            }
                        }
                    });

});
</script>
<script type="text/javascript">
   function printDiv(appInvoice) {
       var printContents = document.getElementById(appInvoice).innerHTML;
       var originalContents = document.body.innerHTML;
       document.body.innerHTML = printContents;
       window.print();
       document.body.innerHTML = originalContents;
   }
   
   $(document).delegate('.get_payment_history', "click", function() {  
   		$('#paymentHistoryModal').modal({
   			backdrop:'static',
   			keyboard: false  
   		});  
   	});
   
   
   	$(document).on('click', '.retry-button', function() {
   		$("#appointment_payment_mode").val('online').change();
   		$("#payment_method").val('razarpay_pos_mancine').change();
   		$('#paymentHistoryModal').modal('hide');
   		var val = 'razarpay_pos_mancine';
   		$("#appointment_payment_mode").val('online').change();
   			$("#save").hide();
               var amount          	= "<?php echo $appointment['doctor_fee']; ?>";
               var branch_id       	= "<?php echo $appointment['branch_id']; ?>";
               var uhid       			= "<?php echo $appointment['uhid']; ?>";
               var contact_number      = "<?php echo $patient['contact_number']; ?>";
               var appointment_id      = "<?php echo $appointment['id']; ?>";
               var payment_type      	= "consultancy_fee";
               $.ajax({
   			 url: "<?php echo base_url('admin/ajaxdata/generate_pos_manchine_service_request') ?>",
   			 type: "post",
   			 //dataType: "json",
   			 data: {'payment_method':val, "ci_csrf_token" : "","amount":amount,"branch_id":branch_id,"uhid":uhid,"contact_number":contact_number,"appointment_id":appointment_id,'payment_type':payment_type},
   			 success: function(response) {
   
   				//console.log('response',response);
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
   						check_pos_manchine_payment_status(p2pRequestId, val, amount, branch_id,appointment_id,payment_type)
   							.then(function(responsedata) {
   											
   								if (typeof responsedata === 'string') {
   									var jsonResponse = JSON.parse(responsedata); 
   									if (jsonResponse) {
   										let resultInfo 					= jsonResponse.status;
   										let txnId 						= jsonResponse.txnId;
   										let abstractPaymentStatus 		= jsonResponse.abstractPaymentStatus;
   
   										if (abstractPaymentStatus === 'SUCCESS') {
   											// Cancel the interval when payment is successful
   											clearInterval(paymentCheckInterval);
   
   											$('#countdownModal').modal('hide');
   											$("#transaction_id").val(txnId);
   											$("#payment_payload").val(responsedata);
   											Swal.fire({
   												title: "Payment successfully captured.",
   												text: '',
   												icon: "success",
   												timer: 5000, // 5 seconds
   												timerProgressBar: true, // Show progress bar for the timer
   												willClose: () => {
   													// Automatically submit the form when the alert closes
   													$("#add_reciept_detail").submit();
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
   		 
   
   	});
   
   	
       $(document).delegate('#payment_method', "change", function() {   
           var val = $(this).val();
           if(val == 'razarpay_pos_mancine'){
   			$("#appointment_payment_mode").val('online').change();
   			$("#save").hide();
               var amount          	= "<?php echo $appointment['doctor_fee']; ?>";
               var branch_id       	= "<?php echo $appointment['branch_id']; ?>";
               var uhid       			= "<?php echo $appointment['uhid']; ?>";
               var contact_number      = "<?php echo $patient['contact_number']; ?>";
               var appointment_id      = "<?php echo $appointment['id']; ?>";
               var payment_type      	= "consultancy_fee";
               $.ajax({
   			 url: "<?php echo base_url('admin/ajaxdata/generate_pos_manchine_service_request') ?>",
   			 type: "post",
   			 //dataType: "json",
   			 data: {'payment_method':val, "ci_csrf_token" : "","amount":amount,"branch_id":branch_id,"uhid":uhid,"contact_number":contact_number,"appointment_id":appointment_id,'payment_type':payment_type},
   			 success: function(response) {
   
   				//console.log('response',response);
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
   						check_pos_manchine_payment_status(p2pRequestId, val, amount, branch_id,appointment_id,payment_type)
   							.then(function(responsedata) {
   											
   								if (typeof responsedata === 'string') {
   									var jsonResponse = JSON.parse(responsedata); 
   									if (jsonResponse) {
   										let resultInfo 					= jsonResponse.status;
   										let txnId 						= jsonResponse.txnId;
   										let abstractPaymentStatus 		= jsonResponse.abstractPaymentStatus;
   
   										if (abstractPaymentStatus === 'SUCCESS') {
   											// Cancel the interval when payment is successful
   											clearInterval(paymentCheckInterval);
   
   											$('#countdownModal').modal('hide');
   											$("#transaction_id").val(txnId);
   											$("#payment_payload").val(responsedata);
   											Swal.fire({
   												title: "Payment successfully captured.",
   												text: '',
   												icon: "success",
   												timer: 5000, // 5 seconds
   												timerProgressBar: true, // Show progress bar for the timer
   												willClose: () => {
   													// Automatically submit the form when the alert closes
   													$("#add_reciept_detail").submit();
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
   		 
           }else{
   			$("#save").show();
   		}
   
       });
   
   	function check_pos_manchine_payment_status(origP2pRequestId, val, amount, branch_id,appointment_id,payment_type) {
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
   					"payment_type": payment_type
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
   
   
   	$(document).delegate('.get_payment_history', 'click', function () {
   		var branch_id 	 			 = $(this).attr('data-branch_id');
   		var p2prequestid 			 = $(this).attr('data-p2prequestid');
   		var amount 		 			 = $(this).attr('data-amount');
   		var razarpay_receipt 		 = $(this).attr('data-razarpay_receipt');
   		var orderid 		 		 = $(this).attr('data-orderid');
   
   		if (branch_id && branch_id.trim() !== '' && p2prequestid && p2prequestid.trim() !== '') {
   			
   			$.ajax({
   				url: "<?php echo base_url('admin/ajaxdata/getPaymentHistory') ?>",
   				type: "post",
   				data: {
   					"ci_csrf_token": "",
   					"branch_id": branch_id,
   					"origP2pRequestId": p2prequestid,
   					"amount": amount,
   				},
   				success: function(response) {
   					var jsonResponse = JSON.parse(response); 
   
   					if (jsonResponse) {
   						$("#payment_response").empty();
   
   						var tableHtml = `
   							<table class="table table-bordered">
   								<tbody>
   									<tr>
   										<td>Amount</td>
   										<td> ₹ ${amount}</td>
   									</tr>
   									<tr>
   										<td>Payment Status</td>
   										<td>${jsonResponse.abstractPaymentStatus}</td>
   									</tr>
   									<tr>
   										<td>P2P Request ID</td>
   										<td>${jsonResponse.p2pRequestId}</td>
   									</tr>`;
   
   								// Fixing the assignment of tableHtml when txnId exists
   								if (jsonResponse.txnId) {
   									tableHtml += `
   										<tr>
   											<td>txnId</td>
   											<td>${jsonResponse.txnId}</td>
   										</tr>`;
   								}
   
   								tableHtml += `
   									<tr>
   										<td>Message</td>
   										<td>${jsonResponse.message}</td>
   									</tr>
   								</tbody>
   						</table>`;
   
   						$("#payment_response").append(tableHtml);
   
   						// Display retry button if payment status is failed or processing
   						if (jsonResponse.abstractPaymentStatus === "FAILED" || jsonResponse.abstractPaymentStatus === "PROCESSING") {
   							var retryButtonHtml = `
   								<div class="text-center mt-3">
   									<button class="btn btn-warning retry-button">Retry Again</button>
   								</div>
   							`;
   							$("#payment_response").append(retryButtonHtml);
   						}
   
   						if(jsonResponse.abstractPaymentStatus === 'SUCCESS'){
   
   							if(razarpay_receipt != '' && orderid == 'yes'){
   								var uploadButtonHtml = `<div class="col-md-12 mt-20 mb-3">Payment Receipt : <br/><img src="${razarpay_receipt}" style="width:200px;height:200px;"/></div>`;
   							}else if(orderid =='no'){
   								var uploadButtonHtml = `
   									<div class="text-center mt-3">
   										<button for="upload_receipt" id="save_upload_data" class="btn btn-primary">
   											Save Payment Data
   										</button>
   									</div>
   								`;
   							}
   
   						
   							$("#appointment_payment_mode").val('online');
   							$("#payment_method").val('razarpay_pos_mancine');
   							$("#transaction_id").val(jsonResponse.txnId);
   							$("#payment_payload").val(response);
   							$("#payment_response").append(uploadButtonHtml);
   							$("#upload_receipt").remove();
   						 	if(razarpay_receipt = ''){
   								$("#save-btn").prepend('<div class="col-md-6  mt-20 mb-3"><label for="upload_receipt">Upload Payment Receipt</label><input type="file" name="upload_receipt" id="upload_receipt" class="form-control" /></div>');
   							}
   
   
   						}
   					}
   				},
   				error: function(jqXHR, textStatus, errorThrown) {
   					reject("AJAX Error: " + textStatus + ": " + errorThrown); // Reject the promise if there's an error
   				}
   			});
   
   		}
   	});
   
   	
   	$(document).on('click', '#save_upload_data', function() {
   		$('#paymentHistoryModal').modal('hide');
   	});
   
   
</script>
