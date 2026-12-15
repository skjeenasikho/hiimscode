<style media="screen">
	.amount-diposited {
		color: #fff;
		background: #28a745;
	}

	.amount-pending {
		color: #fff;
		background: red;
	}
</style>
<a href="<?php echo site_url('admin/patient/details/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<div class="padding_10 float_right">
<!-- <button type="button" class="btn btn-info" id="show_hidden_form">Deposit Amount</button> -->
<?php
$this->CI->load->model('Medicine_model');
//$PatientMedicine = $this->CI->Medicine_model->get_patient_billing_medicine_list($patient['id']);

 $PatientMedicine = $this->CI->Medicine_model->getPatientSelectedMedicine($patient['id']);

$this->CI->load->model('Package_model');
$dataPackage = $this->CI->Package_model->get_patient_package($patient['id']);

$group_id = $this->session->userdata('group_id');
	if ($group_id == 7) {
?>
<a href="<?php echo site_url('admin/patient/lama/'.$patient['id']); ?>" class="btn btn-warning">LAMA</a>
<?php } ?>
</div>
<div class="clearfix"></div>
<div class="padding_10">
<?php
   $this->CI->load->model('Registration_model');
   $patientArr = $this->CI->Registration_model->get_patient_registration($patient['patient_id']);
   //echo $patientArr['branch_id'];

   $this->CI->load->model('Configuration_model');
   $configArr = $this->CI->Configuration_model->get_configuration();
   $userPreviousEntryPermission = $this->CI->Configuration_model->get_user_previous_entry_permission();
   ?>
<span><b>Patient:</b> <?php echo $patientArr['patient'].'('.$patientArr['uhid'].')'; ?>  <b>Registration Date:</b> <?php echo date("d-m-Y h:i A", strtotime($patient['created_at'])); ?></span>
<?php 
    $arogyaCoins = coins($patientArr['uhid']); 
    echo $arogyaCoins['html'];
?>
</div>
<?php
$CI =& get_instance();
$CI->load->model('Branch_model');

$branchName = '';
if (!empty($patientArr['branch_id'])) {
    $branch = $CI->Branch_model->get_branch($patientArr['branch_id']);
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
    var UHID          = "<?php echo $patientArr['uhid']; ?>";
    var patientName   = "<?php echo addslashes($patientArr['patient']); ?>";
    var patientPhone  = "<?php echo $patientArr['contact_number']; ?>";
    var payableAmount = "<?php echo $payableAmount; ?>";
    var branch        = "<?php echo $branchName; ?>";
    var paymentType        = "<?php echo $paymentType; ?>";
    var reference_id     = "<?php echo $patient['id']; ?>";
    var reference_type   = "patient";
</script>
<!--Form to save data-->
<?php include APPPATH . "views/blocks/IPDMedicine/depositBill.php" ?>
<!--Data display of branch-->

<div class="row">
    <div class="col-md-12">
	<h5>Patient Deposit Details</h5>
	<?php include APPPATH . "views/blocks/IPDMedicine/PatientDepositDetails.php" ?>
</div>
<!--  Pattient therapy listing start for Normal patient-->
<?php 
	if(in_array($patientArr['patient_type'], ['NORMAL', 'TPA (Private Insurance)', 'TPA'] )){ ?>
  		<div class="col-md-12 mt-5 pt-1" style="border:2px solid; background:#f1f3fa; ">
			<div class="row" style="margin-bottom: 2rem;">
            <?php $isServices = true;
                include APPPATH."views/wallet/packageListingOnMedicine.php"; ?>
                <div class="col-md-<?= (count($walletPackage) > 1 )?'8':'12' ?> pl-0 pr-2">
                <?php
                    $this->CI->load->model('Therapy_model');
                    $PatientServiceList = $this->CI->Therapy_model->get_patient_service_list($patient['id']);
                    $this->CI->load->model('Patient_invoices_model');
                    $serviceBill = $this->CI->Patient_invoices_model->get_patient_services_invoices($patient['id']);
                    ?>
                    <div class="m-1">
                    <h5 class="d-inline">Patient Services</h5>
                    <?php 
                        if ($group_id != 15) {
                            if ($group_id != 17) { ?>
                                <a href="<?php echo site_url('admin/patient/service_list/'.$patient['id']); ?>" class="btn btn-info btn-sm float_right mr-2 mb-2"><i class="fa fa-list"></i> Add/Edit Service</a>
                    <?php } 
                        } ?> 			
                    </div>
				    <?php include APPPATH . "views/blocks/IPDMedicine/patientService.php"; ?>
                </div>
			</div>
			<?php
	 		$draftBilling = $this->CI->Therapy_model->draftBilling(['patient_id' => $patient['id']]);
	 		if(!empty($serviceBill) || !empty($draftBilling) ){ ?>
	 			<h5>Service Invoice Details</h5>
				 <?php include APPPATH . "views/blocks/IPDMedicine/serviceInvoiceDetails.php";
	  		} ?>
  		</div>
   		<!--  Pattient service listing end for Normal patient-->
<?php 
	}else{ ?>
		<!--  Pattient service listing start for Panel patient-->
		<div class="col-md-12 mt-5" style="border:2px solid; background:#f1f3fa;">
			<?php
				$this->CI->load->model('Therapy_model');
				$PatientExtraTherapy = $this->CI->Therapy_model->get_patient_extra_therapy($patient['id']);
				$this->CI->load->model('Patient_invoices_model');
				$serviceBill = $this->CI->Patient_invoices_model->get_patient_services_invoices($patient['id']);
				$UserGroupID=$this->session->userdata('group_id');
 				if($UserGroupID!=13){ ?>
					<a href="<?php echo site_url('admin/patient/panel_therapy/'.$patient['id']); ?>" class="btn btn-info btn-sm float_right mr-2"><i class="fa fa-edit"></i> Therapy</a>
  					<h5>Patient Care </h5>
					<?php include APPPATH . "views/blocks/IPDMedicine/patientCare.php";
				} 
				//Paid  product invoice listing start
				if(!empty($serviceBill)){ ?>
	 				<h5>Service Invoice Details</h5>
					 <?php include APPPATH . "views/blocks/IPDMedicine/serviceInvoiceDetails.php";
	 	        } ?>
				<!-- product invoice listing end -->
		</div>
 <?php } 
	 	$appointment = $patient;
        $walletPackage = getOnlyPackages($appointment['uhid']);
        include APPPATH . 'views/blocks/PushOrder/productBillDetails.php';
    ?>
</div>
<!--End of Data display of Bill Details//-->

<?php include('confirm_invoice_modal.php'); ?>
<?php include('confirm_discount_modal.php'); ?>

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
<script>

   	$( ".datepicker" ).datepicker({
		dateFormat: "yy-mm-dd",
		maxDate: '0',
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
	});
$('#discount_percentage').on('change', function() {
  if(this.value>0){
	  $("#discount_fixed").val('');
	  $("#discount_fixed").attr('disabled','disabled');
  }else{
	$("#discount_fixed").removeAttr('disabled');

  }
});


$("#recieved_amount").change(function(){
     var getPayAmount = $('#payable_amount').val();
	 var getRecAmount = $('#recieved_amount').val();
	 var dueAmount=getPayAmount-getRecAmount;
	 if(dueAmount > 0 && dueAmount < getPayAmount){
	    $('#due_amount').val(dueAmount);
	 }else{
    	 alert("You have enter invalid amount");
    	 $('#recieved_amount').val(getPayAmount);
    	 $('#due_amount').val(0);
	    return false;
	 }
 });


$("#recieved_amount_product").change(function(){
	var getPayAmount = $('#payable_amount_product').val();
	var getRecAmount = $('#recieved_amount_product').val();
	var dueAmount=getPayAmount-getRecAmount;
	if(dueAmount > 0 && dueAmount < getPayAmount){
	$('#due_amount_product').val(dueAmount);
	}else{
		alert("You have enter invalid amount");
		$('#recieved_amount_product').val(getPayAmount);
		$('#due_amount_product').val(0);
	return false;
	}
});




/** Pos Machine */

$(document).delegate('.payment_method', "change", function() {    
            var val 		= $(this).val();
			var layout_id   = $(this).attr('data-layout');
			var formid 		= $(this).parent().parent().parent().parent().parent().find('form').attr('id');

			//console.log('layout_id',layout_id,'formid',formid);

            if(val == 'razarpay_pos_mancine'){
                $("#order_payment_mode_"+layout_id).val('online').change();
                $("#orderbtn_"+layout_id).hide();
                $("#Razarpaybtn_"+layout_id).show();
                //$("#"+formid).removeAttr('target');
            }else{
                $("#orderbtn_"+layout_id).show();
                $("#Razarpaybtn_"+layout_id).hide();
                //$("#"+formid).attr('target','_blank');
            }
        });

        $(document).delegate(".pushOrder", "click", function() {
			var layout_id 	= $(this).attr('data-layout');
            let isValid 	= true;

            $("#paymentContainer").find("input[required], select[required]").each(function() {
                if ($(this).closest(".addMoreFields").css("display") === "none") {
                    return; 
                }

                if ($(this).val().trim() === "") {
                    isValid = false;

                    //console.log('obj', $(this));
                    $(this).css("border", "1px solid red");

                    if (!$(this).next(".error-message").length) {
                        $(this).after('<span class="error-message" style="color: red; font-size: 12px;">This field is required</span>');
                    }
                } else {
                    $(this).css("border", "");
                    $(this).next(".error-message").remove();
                }
            });


            if (isValid) {
                if (confirm("Are you sure?")) {
                    // Add your action logic here
					var payment_type;
                    var payment_method = $("#payment_method_"+layout_id).val();
                    if(payment_method == 'razarpay_pos_mancine'){
                        var amount = $("#amount_"+layout_id).val();

						if(layout_id == 'patientServices'){
							payment_type = 'service_order_fee';
						}
                        RazarpayPosMachineInitiated(amount,layout_id,payment_type);
                    }
                } else {
                    console.log("Action cancelled.");
                }
            }
        });



        function RazarpayPosMachineInitiated(amount,layout_id,payment_type){
            
            var payment_method     = $("#payment_method_"+layout_id).val();
            var amount          	= amount;
            var branch_id       	= "<?php echo isset($appointment['branch_id']) && $appointment['branch_id'] ? $appointment['branch_id'] : $patient['branch_id']; ?>";
            var uhid       			= "<?php echo isset($appointment['uhid']) && $appointment['uhid'] ? $appointment['uhid']: $patient['uhid']; ?>";
            var contact_number      = "<?php echo $patientArr['contact_number']??''; ?>";
            var appointment_id      = "<?php echo isset($appointment['id']) && $appointment['id'] ? $appointment['id'] : $patient['id']; ?>";
            <?php /*var payment_type      	= "<?php echo $payment_type ? $payment_type : "medicine_order_fee"?>"; */ ?>
            var patient_type      	= "<?php echo $type; ?>";

            $.ajax({
                url: "<?php echo base_url('admin/ajaxdata/generate_pos_manchine_service_request') ?>",
                type: "post",
                //dataType: "json",
                data: {'payment_method':payment_method, "ci_csrf_token" : "","amount":amount,"branch_id":branch_id,"uhid":uhid,"contact_number":contact_number,"appointment_id":appointment_id,'payment_type':payment_type,'patient_type':patient_type},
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
                            check_pos_manchine_payment_status(p2pRequestId, payment_method, amount, branch_id,appointment_id,payment_type,patient_type)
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

                                                $('#countdownModal_'+layout_id).modal('hide');
                                                $("#transaction_id_"+layout_id).val(txnId);
                                                $("#payment_payload_"+layout_id).val(responsedata);
                                                Swal.fire({
                                                    title: "Payment successfully captured.",
                                                    text: '',
                                                    icon: "success",
                                                    timer: 5000, // 5 seconds
                                                    timerProgressBar: true, // Show progress bar for the timer
                                                    willClose: () => {
                                                        // Automatically submit the form when the alert closes
														if(layout_id == 'patientServices'){
															$("#medicineForm").submit(); 
															
															
														}

														// if form is submit then 1 sec the main page reload
														setTimeout(function () {
															window.location.reload();
														}, 2000);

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
                                                $('.countdownModal').modal('hide');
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


        function check_pos_manchine_payment_status(origP2pRequestId, val, amount, branch_id,appointment_id,payment_type,patient_type) {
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
                        "patient_type": patient_type,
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
		const countdownTime = 170;
		let timeLeft = countdownTime;

		$('.countdownModal').modal({
			backdrop:'static',
			keyboard: false  
		});

		clearInterval(countdownInterval);

		countdownInterval = setInterval(() => {
			if (timeLeft <= 0) {
				clearInterval(countdownInterval);
					$('.countdownModal').modal('hide');
				} else {
					timeLeft--;
					updateCountdown(timeLeft, countdownTime);
				}
			}, 1000);
        }

        function updateCountdown(timeLeft, countdownTime) {
            const minutes = Math.floor(timeLeft / 60);
            const seconds = timeLeft % 60;
            $('.countdownTimer').text(
                `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`
            );

            // Progress percentage increases from 0% to 100%
            const progressPercentage = ((countdownTime - timeLeft) / countdownTime) * 100;
            $('.progressBar').css('width', `${progressPercentage}%`);
        }
        /** Pos Machine */

        $(document).on('click', '.retry-button', function() {
            var amount 		= $(this).attr('data-amount');
			var layout_id 	= $(this).attr('data-layout');
            $("#order_payment_mode_"+layout_id).val('online');
            $("#payment_method_"+layout_id).val('razarpay_pos_mancine');
            $("#amount_"+layout_id).val(amount);
            $("#orderbtn_"+layout_id).hide();
            $("#Razarpaybtn_"+layout_id).show();
		});
        
		$(document).on('click', '.addpaymenttoorder-btn', function() {
			var amount 				= $(this).attr('data-amount');
			var layout_id 			= $(this).attr('data-layout');
			var razarpay_receipt 	= $(this).attr('data-razarpay_receipt');
			var transaction_id 	= $(this).attr('data-transaction_id');
            $("#order_payment_mode_"+layout_id).val('online');
            $("#payment_method_"+layout_id).val('razarpay_pos_mancine');
            $("#amount_"+layout_id).val(amount);
            $("#orderbtn_"+layout_id).show();
            $("#Razarpaybtn_"+layout_id).hide();
			$("#payment_payload_"+layout_id).val(razarpay_receipt);
			$("#transaction_id_"+layout_id).val(transaction_id);
			$("#upload_receipt_"+layout_id).removeClass('d-none');
		});


</script>
