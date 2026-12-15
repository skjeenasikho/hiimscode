<a  href="<?php echo site_url('admin/appointment/details/'.$appointment['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<div class="padding_10 float_right">
<!--button type="button" class="btn btn-info" id="show_hidden_form">Deposit Amount</button-->
</div>
<div class="clearfix"></div>
<div class="padding_10">
<?php
   $this->CI->load->model('Registration_model');
   $patientAgDetails = $patientArr = $this->CI->Registration_model->get_patient_registration($appointment['patient_id']);

    $this->CI->load->model('Configuration_model');
   $configArr = $this->CI->Configuration_model->get_configuration();
   $uhidForWallet = $patientArr['uhid'];
?>
<span><b>Patient:</b> <?php echo $patientArr['patient'].'('.$patientArr['uhid'].')'; ?>  <b>Registration Date:</b> <?php echo date("d-m-Y h:i A", strtotime($appointment['created_at'])); ?></span>
<?php 
    $arogyaCoins = coins($patientArr); 
    echo $arogyaCoins['html'];
?>
</div>
<?php
$CI =& get_instance();
$CI->load->model('Branch_model');

$branchName = '';
if (!empty($appointment['branch_id'])) {
    $branch = $CI->Branch_model->get_branch($appointment['branch_id']);
    if (!empty($branch)) {
        $branchName = $branch['name'];
    }
}
$group_id = $CI->session->userdata('group_id');
$paymentTypeMap = [
    5 => 'medicine_order_fee',
    7 => 'service_order_fee',
    8 => 'consultancy_fee',
];
$paymentType = isset($paymentTypeMap[$group_id]) ? $paymentTypeMap[$group_id] : '';
?>
<input type="hidden" name="medBranchId" id="medBranchId" value="<?=$branch['branch_user'] ?? ''?>">
<script>
    var UHID          = "<?php echo $patientArr['uhid']; ?>";
    var patientName   = "<?php echo addslashes($patientArr['patient']); ?>";
    var patientPhone  = "<?php echo $patientArr['contact_number']; ?>";
    var payableAmount = "<?php echo $payableAmount; ?>";
    var branch        = "<?php echo $branchName; ?>";
    var paymentType   = "<?php echo $paymentType; ?>";
    var reference_id     = "<?php echo $appointment['id']; ?>";
    var reference_type          	= "appointment";

</script>
<!--Form to save data-->
<?php include APPPATH ."views/blocks/PushOrder/BillDetails.php"  ?>
<div class="row">
	<?php include APPPATH ."views/blocks/PushOrder/patientDepositDetails.php"  ?>
    <?php include APPPATH ."views/blocks/PushOrder/productBillDetails.php"; ?>
</div>

<!--  Pattient service listing start for Normal patient-->	
<?php if($patientArr['patient_type']=='NORMAL' || $patientArr['patient_type']=='TPA'){ ?>
	<!--  Patient service bill start here    -->
	<div class="col-md-12 my-5 pt-1" style="border:2px solid; background:#f1f3fa;">
	<?php
		$this->CI->load->model('Therapy_model');
		$PatientServiceList = $this->CI->Therapy_model->get_opd_patient_service_list($appointment['id']);
		$this->CI->load->model('Patient_invoices_model');
		$serviceBill = $this->CI->Patient_invoices_model->get_opd_patient_services_invoices($appointment['id']);
		$isServices = true;
	?>
		<div class="row">
			<?php include APPPATH."views/wallet/packageListingOnMedicine.php"; ?>   
			<div class="col-md-<?= count($walletPackage) > 0 ?'8':'12' ?>">
				<div class="m-1">
					<h5 class="d-inline">Patient Services</h5>
					<?php
						//$addMedicine = ($appointment['date_app'])?$appointment['date_app']: $appointment['created_at'];
						if (!in_array($userGroup, [15, VIEWGROUP])) { ?>
								<a href="<?php echo site_url('admin/appointment/service_list/'. $appointment['id']); ?>" class="btn btn-info btn-sm float_right mr-2"><i class="fa fa-list"></i> Add/Edit Service</a>
					<?php }  ?>
				</div>
  				<?php include APPPATH ."views/blocks/PushOrder/patientServices.php";

				if(!empty($serviceBill)){
					echo "<h5>Service Invoice Details</h5>";
					include APPPATH ."views/blocks/PushOrder/servicesInvoiceDetails.php";
				} ?>
				</div>
 <!--  Pattient service listing end for Normal patient-->	 
<?php }else{ ?> 
<!--  Pattient service listing start for Panel patient-->	 
 		<div class="col-md-12 mt-5 pt-1" style="border:2px solid; background:#f1f3fa;">
		<?php 
			$this->CI->load->model('Therapy_model');
			$PatientExtraTherapy = $this->CI->Therapy_model->get_opd_patient_therapy($appointment['id']); 	
			$this->CI->load->model('Patient_invoices_model');
			$serviceBill = $this->CI->Patient_invoices_model->get_opd_patient_services_invoices($appointment['id']);   
			if($UserGroupID!=13){ ?>
				<a href="<?php echo site_url('admin/appointment/panel_therapy/'.$appointment['id']); ?>" class="btn btn-info btn-sm float_right mr-2" target="_blank"><i class="fa fa-edit"></i> Therapy</a>
  				<h5>Patient Care <span class="font-12">(Create therapy invoice)</span></h5> 
				<?php include APPPATH ."views/blocks/PushOrder/Therapy.php";
	        }  
	 		if(!empty($serviceBill)){ 
	 			echo "<h5>Service Invoice Details</h5>";
				include APPPATH ."views/blocks/PushOrder/TherapyServiceDetails.php";
	  		} 
		?>
  		</div>
 <!--  Pattient service listing end for Panel patient-->	
<?php } ?> 
<!--End of No data//-->  
<!--End of No data//-->
<?php include('confirm_invoice_modal.php'); ?>
<?php include('confirm_discount_modal.php'); ?>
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
	  $("#recieved_amount_service").change(function(){
         var getPayAmount = $('#payable_amount_service').val();		 
    	 var getRecAmount = $('#recieved_amount_service').val();
    	 var dueAmount=getPayAmount-getRecAmount;
    	 if(dueAmount > 0 && dueAmount < getPayAmount){
    	    $('#due_amount_service').val(dueAmount);
    	 }else{ 
    	    alert("You have enter invalid amount"); 
        	 $('#recieved_amount_service').val(getPayAmount);
        	 $('#due_amount_service').val(0);
        	 return false; 
    	 }
	 });
	 
$(document).on('change', '#selectPatientPackage', function(){
	let val = $(this).children('option:selected').val();
	var baseUrl = window.location.href.split('?')[0];
    var newUrl = baseUrl + '?selectedPack=' + val;
    window.location.href = newUrl;
})


$(document).on('click', '.applyWallet', function() {
    let selectedPack = $(this).closest('.packageListOnMedicine').find('.packageId:checked').map(function() {
        return $(this).val();
    }).get();

    
    if (selectedPack.length) {
        let redirect = selectedPack.join('_');
        window.location.href = `?selectedPackage=${btoa(redirect)}`;
    }
});

$(document).on('click', '.applyWalletservice', function() {
    let selectedPack = $(this).closest('.packageListOnMedicine').find('.packageId:checked').map(function() {
        return $(this).val();
    }).get();
    
    if (selectedPack.length) {
        let redirect = selectedPack.join('_');
        window.location.href = `?selectedServices=${btoa(redirect)}`;
    }
});



/** Pos Machine */

		$(document).delegate('.payment_method', "change", function() {    
            var val 		= $(this).val();
			var layout_id   = $(this).attr('data-layout');
            var mode        = $(this).attr('data-mode');
            var button      = $(this).attr('data-button');
            let target      = $(this).attr('data-target');
			var formid 		= $(this).parent().parent().parent().parent().parent().find('form').attr('id');

			//console.log('layout_id',layout_id,'formid',formid);

            if((val == 'razarpay_pos_mancine') || (val == 'icici_pos_machine')){
                $(button).removeClass('d-none');
                // $(mode).val('online').change();
                $("#orderbtn_"+layout_id).hide();
                $("#Razarpaybtn_"+layout_id).show();
                //$("#"+formid).removeAttr('target');
                $(target).val('').attr('readonly', true);
            }else{
                $(button).addClass('d-none');
                $("#orderbtn_"+layout_id).show();
                $("#Razarpaybtn_"+layout_id).hide();
                //$("#"+formid).attr('target','_blank');
                $(target).removeAttr('readonly');
            }
        });

        let delButton;
        let button;
        $(document).delegate(".pushOrder", "click", function() {
            
            var method = $(this).attr('data-method');
            var payment_method = $(method).val();
            if((payment_method != 'razarpay_pos_mancine') && (payment_method != 'icici_pos_machine')){
                // console.log('false');
                return false;
            }

            let totalAmount = parseInt(globalPayuAmount) || 0;
            // ## Pay Complete Amount ##
            let paymentTotal = 0;

            $(this).closest('.paymentTrRow').find('input[name="payment[amount][]"].required:visible').each(function () {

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
			var layout_id 	        = $(this).attr('data-layout');
            let isValid 	        = true;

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
                        
                        if(layout_id == 'patientServices'){
                            payment_type = 'service_order_fee';
                        }else if(layout_id == 'non_product_medicine'){
                            payment_type = 'medicine_order_fee';
                        }
                        else if(layout_id == 'product_medicine'){
                            payment_type = 'medicine_order_fee';
                        }

                        if(payment_method == 'razarpay_pos_mancine'){
                            RazarpayPosMachineInitiated(amount, layout_id, payment_type, payment_method, target, mode, method, data_amount, button, delButton, rrn, paymentCardBrand, paymentCardType, paymentMode);
                        } else if(payment_method == 'icici_pos_machine') {
                            ICICIPosMachineInitiated(amount, layout_id, payment_type, payment_method, target, mode, method, data_amount, button, delButton, rrn, paymentCardBrand, paymentCardType, paymentMode);
                        }
                    }
                });
            }
        });

        function RazarpayPosMachineInitiated(amount, layout_id, payment_type, payment_method, target, mode, method, data_amount, button, delButton, rrn, paymentCardBrand, paymentCardType, paymentMode) {
            
            // var payment_method     = $("#payment_method_"+layout_id).val();
            var amount          	= amount;
            var branch_id       	= "<?php echo (isset($appointment['branch_id']) && !empty($appointment['branch_id'])) ? $appointment['branch_id'] : $patient['branch_id']; ?>";
            var uhid       			= "<?php echo (isset($appointment['uhid']) && !empty($appointment['uhid'])) ? $appointment['uhid'] : $patient['uhid']; ?>";
            var contact_number      = "<?php echo $patientArr['contact_number']; ?>";
            var appointment_id      = "<?php echo (isset($appointment['id']) && !empty($appointment['id'])) ? $appointment['id'] : $patient['id']; ?>";
            <?php /*var payment_type      	= "<?php echo $payment_type ? $payment_type : "medicine_order_fee"?>"; */ ?>
            var patient_type      	= "<?php echo $type; ?>";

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
                data: {'payment_method':payment_method, "ci_csrf_token" : "","amount":amount,"branch_id":branch_id,"uhid":uhid,"contact_number":contact_number,"appointment_id":appointment_id,'payment_type':payment_type,'patient_type':patient_type},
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
                                check_pos_manchine_payment_status(p2pRequestId, payment_method, amount, branch_id, appointment_id, payment_type, patient_type, target, mode, method, data_amount, button, delButton, rrn, paymentCardBrand, paymentCardType, paymentMode)
                                    .then(function(responsedata) {
                                                    
                                        if (typeof responsedata === 'string') {
                                            var jsonResponse = JSON.parse(responsedata); 
                                            if (jsonResponse) {
                                                let resultInfo 					= jsonResponse.status;
                                                let txnId 						= jsonResponse.txnId;
                                                let rrnId                       = jsonResponse?.rrNumber;
                                                let paymentCardBrandId          = jsonResponse?.paymentCardBrand;
                                                let paymentCardTypeId           = jsonResponse?.paymentCardType;
                                                let paymentModeId               = jsonResponse?.paymentMode;
                                                let abstractPaymentStatus 		= jsonResponse.abstractPaymentStatus;
    
                                                if (abstractPaymentStatus === 'SUCCESS') {
                                                    // Cancel the interval when payment is successful
                                                    clearInterval(paymentCheckInterval);
    
                                                    $('#countdownModal_'+layout_id).modal('hide');
                                                    // input
                                                    $(target).val(txnId).prop('readonly', true);
                                                    $(data_amount).prop('readonly', true);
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
                                                    // button
                                                    $(delButton).prop('disabled', true);
                                                    $('#' + button).prop('disabled', true).addClass('d-none');
                                                    // $("#payment_payload_"+layout_id).val(responsedata);
                                                    
                                                    let payloadField = $("#payment_payload_" + layout_id);
                                                    // Existing value
                                                    let existingPayload = payloadField.val();
                                                    existingPayload = existingPayload ? JSON.parse(existingPayload) : [];
                                                    // Push new response
                                                    existingPayload.push(responsedata);
                                                    // Save back
                                                    payloadField.val(JSON.stringify(existingPayload));
    
                                                    // Prevent accidental refresh/close
                                                    window.paymentConfirmed = true;
    
                                                    Swal.fire({
                                                        title: "Payment successfully captured.",
                                                        text: '',
                                                        icon: "success",
                                                        timer: 5000, // 5 seconds
                                                        timerProgressBar: true, // Show progress bar for the timer
                                                        // willClose: () => {
                                                        //     // Automatically submit the form when the alert closes
                                                        // 	if(layout_id == 'patientServices'){
                                                        // 		$("#medicineForm").submit(); 
                                                        // 	}else if(layout_id == 'non_product_medicine'){
                                                        //         $("#nonmedicineForm").submit(); 
                                                        //     }
                                                        //     else if(layout_id == 'product_medicine'){
                                                        //         $("#medicineForm").submit(); 
                                                        //     }
    
                                                        // 	// if form is submit then 1 sec the main page reload
                                                        // 	setTimeout(function () {
                                                        // 		window.location.reload();
                                                        // 	}, 2000);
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
                                                        //     window.location.reload();
                                                        // }
                                                    });
                                                    // .then((result) => {
                                                    //     if (result.isConfirmed) {
                                                    //         window.location.reload();
                                                    //     }
                                                    // });
                                                    $('.countdownModal').modal('hide');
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
                                        $('.countdownModal').modal('hide');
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

        let paymentCheckInterval;
        let wasDelButtonDisabled;
        function ICICIPosMachineInitiated(amount, layout_id, payment_type, payment_method, target, mode, method, data_amount, button, delButton, rrn, paymentCardBrand, paymentCardType, paymentMode) {
            
            var amount          	= amount;
            var branch_id       	= "<?php echo (isset($appointment['branch_id']) && !empty($appointment['branch_id'])) ? $appointment['branch_id'] : $patient['branch_id']; ?>";
            var uhid       			= "<?php echo (isset($appointment['uhid']) && !empty($appointment['uhid'])) ? $appointment['uhid'] : $patient['uhid']; ?>";
            var contact_number      = "<?php echo $patientArr['contact_number']; ?>";
            var appointment_id      = "<?php echo (isset($appointment['id']) && !empty($appointment['id'])) ? $appointment['id'] : $patient['id']; ?>";
            var patient_type      	= "<?php echo $type; ?>";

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
                    'payment_method':payment_method,
                    "ci_csrf_token" : "",
                    "amount":amount,
                    "branch_id":branch_id,
                    "uhid":uhid,
                    "contact_number":contact_number,
                    "appointment_id":appointment_id,
                    'payment_type':payment_type,
                    'patient_type':patient_type
                },
                success: function(response) {

                    if (response.error) {
                        $('#' + button).prop('disabled', false).html(`<i class="fa fa-qrcode"></i> Collect Payment`);
                        if (!wasDelButtonDisabled) {
                            $(delButton).prop('disabled', false);
                        }

                        Swal.fire({
                            title: "Payment Request Failed",
                            text:  response.error,
                            icon: "error"
                        })
                    } else if (response.success) {

                        console.log('icici');
                        let p2pRequestId 	= response.p2pRequestId;
                        let billNo          = response.billNo;
                        
                        if (p2pRequestId) {
                            
                            paymentCheckInterval = setInterval(function() {
                                // Use the promise and handle success and failure
                                check_icici_pos_manchine_payment_status(p2pRequestId, payment_method, amount, branch_id, appointment_id, payment_type, patient_type, billNo, target, mode, method, data_amount, button, delButton, rrn, paymentCardBrand, paymentMode)
                                    .then(function(responsedata) {
                                                    
                                        if (typeof responsedata === 'string') {
                                            var jsonResponse = JSON.parse(responsedata); 
                                            if (jsonResponse) {
                                                // handle icici response
                                                let txnId 						= jsonResponse.txnId ?? jsonResponse.Tran_Id;
                                                let rrnId                       = jsonResponse?.rrNumber ?? jsonResponse?.RRN;
                                                let paymentCardBrandId          = jsonResponse?.paymentCardBrand;
                                                let paymentModeId               = jsonResponse?.paymentMode;
                                                let abstractPaymentStatus 		= jsonResponse.abstractPaymentStatus;
    
                                                if (abstractPaymentStatus === 'SUCCESS') {
                                                    // Cancel the interval when payment is successful
                                                    clearInterval(paymentCheckInterval);
    
                                                    $('#countdownModal_'+layout_id).modal('hide');
                                                    // input
                                                    $(target).val(txnId).prop('readonly', true);
                                                    $(data_amount).prop('readonly', true);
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
                                                    // button
                                                    $(delButton).prop('disabled', true);
                                                    $('#' + button).prop('disabled', true).addClass('d-none');
                                                    // $("#payment_payload_"+layout_id).val(responsedata);
                                                    
                                                    let payloadField = $("#icici_payment_payload_" + layout_id);
                                                    // Existing value
                                                    let existingPayload = payloadField.val();
                                                    existingPayload = existingPayload ? JSON.parse(existingPayload) : [];
                                                    // Push new response
                                                    existingPayload.push(responsedata);
                                                    // Save back
                                                    payloadField.val(JSON.stringify(existingPayload));
    
                                                    // Prevent accidental refresh/close
                                                    window.paymentConfirmed = true;
    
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
                                                        text: jsonResponse.error || 'Payment failed.',
                                                        icon: "error",
                                                        timer: 3000, // 5 seconds
                                                        timerProgressBar: true
                                                    });

                                                    $('.countdownModal').modal('hide');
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
                                        $('.countdownModal').modal('hide');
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
                        console.log(response);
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

        function check_icici_pos_manchine_payment_status(requestId, val, amount, branch_id, appointment_id, payment_type, patient_type, billNo) {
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

        window.paymentConfirmed = false;

        window.onbeforeunload = function () {
            if (window.paymentConfirmed) {
                return "Payment already captured. Please complete invoice process.";
            }
        };
        
</script>
