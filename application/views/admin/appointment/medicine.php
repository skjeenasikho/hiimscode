<a  href="<?php echo site_url('admin/appointment/details/'.$appointment['id']); ?>" id="tbl_medicine_bill" class="btn btn-info">
	<i class="arrow_left"></i> Back
</a>
<?php
    $branchId=$this->session->userdata('login_branch');  
    $addMedicine = ($appointment['date_app'])?$appointment['date_app']: $appointment['created_at'];
    if( !in_array($userGroup, [VIEWGROUP])) {  
        if( (date('Y-m-d', strtotime($addMedicine)) == date('Y-m-d')) || ( isset(orderDateChangePermission()['status']) && orderDateChangePermission()['status'] == 'true')  ){ ?>
            <div class="padding_10 float_right">
                <button type="button" class="btn btn-info text-light medicineDropDown" iswallet="1" id="add_medicine">Add Medicine</button>
                <button type="button" class="btn btn-info text-light medicineDropDown" iswallet="0" id="add_non_medicine">Add Non Medicine</button>
            </div>
<?php } } ?>
<div class="clearfix"></div>
	<div class="padding_10">
		<?php
			$this->CI->load->model('Registration_model');
			$patientAgDetails = $patientArr = $this->CI->Registration_model->get_patient_registration($appointment['patient_id']);
            $walletUhid = $patientArr['uhid'];
			$this->CI->load->model('Configuration_model');
			$configArr = $this->CI->Configuration_model->get_configuration();
		?>
		<span>
			<b>Patient:</b> <?php echo $patientArr['patient'].'('.$patientArr['uhid'].')'; ?>  
			<b>Registration Date:</b> <?php echo date("d-m-Y h:i A", strtotime($appointment['created_at'])); ?>
            <?php 
                $arogyaCoins = coins($patientArr); 
                echo $arogyaCoins['html'];
            ?>
		</span>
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
        var branch        = "<?php echo $branchName; ?>";
        var payableAmount = "<?php echo $payableAmount; ?>";
        var paymentType   = "<?php echo $paymentType; ?>";
        var reference_id     = "<?php echo $appointment['id']; ?>";
        var reference_type   = "appointment";
    </script>
	<!--Data display of branch-->
	
	<?php include_once APPPATH."views/blocks/selectMedicine.php"; ?>
	<?php include APPPATH ."views/blocks/PushOrder/productBillDetails.php"; ?>

<?php include('confirm_all_medicine_modal.php'); ?>
<?php include('confirm_medicine_modal.php'); ?>
<?php include('confirm_discount_modal.php'); ?>
<?php include('confirm_medicine_barcode_modal.php'); ?>

<!--JQuery-->
<script>
	$( ".datepicker" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		yearRange: "-80:+0",
		maxDate:0,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
	});
	$('.select_search').select2();

	$("#chkAll").click(function () {
		$("input[name='med_status_change']").prop("checked", this.checked);
	});

	$("#medicine_id").change(function () {
 		$("#medicine_qty option:selected").prop("selected", false);
	});

	$("#medicine_qty").change(function () {
        var selQty = this.value;
		var medQty = $('#medicine_id').find(':selected').data('id');
		if(selQty>medQty){
          alert("Selected quantity not available in stock");
		  $("#medicine_qty option:selected").prop("selected", false);
		}
    });

 	$("#paid_medicine_id").change(function(){
		var selValue = $('#paid_medicine_id option:selected').data('id');
	  	$("#paid_medicine_qty").html("");
		if(selValue>0){
	  		var qtyValue=selValue>15 ? 15 : selValue; 
    		for( var i = 1; i<=qtyValue; i++){			
				$("#paid_medicine_qty").append("<option value='"+i+"'>"+i+"</option>");
	   		}
	 	}else{
	  		$("#paid_medicine_qty").html("<option value=''>--Select--</option>");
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
	 
    $('#order_medicine_outer').on('click', '#cust_order_remove', function () { 
      var removeID=$(this).prop('class'); 
      $("#open_free_inner-"+removeID).remove();
    });
	  
	$("#show_hidden_form, .show_hidden_form").click(function (){ 
		$(".Medicine_total").hide();
		$("#add_order_medicine").show();
	});
//    	$("#add_order_product").click(function() { 
// 		var qty=$("#paid_medicine_qty").val();
// 		var valueMedicine=$("#paid_medicine_id").val();
// 		var addedmedid=$('#added_medicine_id_'+valueMedicine).val();
// 		var doctorID=$("#sel_doctor_id").val();
// 		var dosage=$("#dosage").val();
// 		var frequency=$("#frequency").val();
// 		var days=$("#days").val();
// 		var remark=$("#remark").val();
// 		var savedMed=$("#saved_med_id_"+valueMedicine).val();
//    		if(addedmedid!=valueMedicine && savedMed!=valueMedicine){
//    			if(valueMedicine>0 && qty>0 && days>0){
// 				$.ajax({
// 						url: "<?php echo base_url('admin/ajaxdata/add_pharmacist_medicine') ?>",
// 						type: "get",
// 						dataType: "json",
// 						data: {medicine_id:valueMedicine,doctor_id:doctorID, "ci_csrf_token" : ""},
// 						beforeSend: function(){
// 						$("#preloader").show();
// 					},
// 						success: function (response) {
// 						if(response){
// 							var medid=response['medicine']['id'];
// 							var medName=response['medicine']['name'];
// 							var medPrice=response['medicine']['price'];
// 							var NewTotal=medPrice*qty;
// 							var doctorID=response['doctor']['id'];
// 							var doctorName=response['doctor']['name'];
// 							var NewContent = '<div class="row mt-2 bg-light" id="open_free_inner-'+medid+'"><div class="col-md-2 mt-2"><input name="selected_medicine_id[]" type="hidden" id="added_medicine_id_'+medid+'" value="'+valueMedicine+'" /><input name="medicine_name[]" type="text" class="form-control" id="medicine_id" value="'+medName+'" disabled></div><div class="col-md-1 mt-2"><input name="qty['+medid+']" type="text" class="form-control" id="medqty" value="'+qty+'" readonly/></div><div class="col-md-2 mt-2"><input name="doctor_id['+medid+']" type="hidden" value="'+doctorID+'" /><input name="doctor_name['+medid+']" type="text" class="form-control" id="medqty" value="'+doctorName+'" readonly /></div><div class="col-md-1 mt-2"><input name="dosage['+medid+']" type="text" class="form-control" id="dosage" value="'+dosage+'" readonly /></div><div class="col-md-1 mt-2"><input name="frequency['+medid+']" type="text" class="form-control" id="frequency" value="'+frequency+'" readonly /></div><div class="col-md-1 mt-2"><input name="days['+medid+']" type="text" class="form-control" id="days" value="'+days+'" readonly /></div><div class="col-md-2 mt-2"><input name="price[]" type="text" class="form-control" id="price" value="Rs. '+medPrice+' /item" disabled> <input name="remark['+medid+']" type="hidden" class="form-control" id="remark" value="'+remark+'" /></div><div class="col-md-2 mt-2"><input name="med_price" type="hidden" class="form-control" id="med_price_'+medid+'" value="'+NewTotal+'"><button type="button" title="Remove" id="cust_order_remove" class="'+medid+'"> <i class="fa fa-trash m-1"></i></button></div></div>';
// 							$("#order_medicine").append(NewContent);
// 						}
// 						},
// 						error: function(jqXHR, textStatus, errorThrown) {
// 						console.log(textStatus, errorThrown);
// 						}
// 					});
//    			}else{
// 				if(valueMedicine==''){
// 					$("#paid_medicine_id").focus();
// 				}
// 				if(qty==''){
// 					$("#paid_medicine_qty").focus();
// 				}
// 				if(days==''){
// 					$("#days").focus();
// 				}
//   			}
// 		}else{
// 			alert('already added');
// 		}
// });





  /** Pos Machine */

  		$(document).delegate('.payment_method', "change", function() {    
            // console.log('CHANGE FIRED');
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
            
            button      = $(this).attr('id');
            delButton   = $(this).attr('data-button');
            var target      = $(this).attr('data-target');
            var rrn         = $(this).attr('data-rrn');
            var paymentCardBrand    = $(this).attr('data-paymentCardBrand');
            var paymentCardType     = $(this).attr('data-paymentCardType');
            var paymentMode         = $(this).attr('data-paymentMode');
            var mode        = $(this).attr('data-mode');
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
                        
                        if(layout_id == 'non_product_medicine'){
                            payment_type = 'non_medicine_order_fee';
                        }else{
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
                            text:  response.error,
                            icon: "error"
                        })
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
                                                        // 	if(layout_id == 'product_medicine'){
                                                        // 		$("#medicineForm").submit(); 
                                                                
                                                                
                                                        // 	}else if(layout_id == 'non_product_medicine'){
                                                        // 		$("#nonmedicineForm").submit();   
                                                        // 	}
    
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
            
            // update payment
            $main = $("#payment_method_"+layout_id);
            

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
            $("#confirm_order_popup_"+layout_id).hide();
            $("#create_invoice_link_"+layout_id).show();
		});
        
	    $("#add_medicine, #add_non_medicine").click(function () {
            var patientBranch = "<?php echo $appointment['branch_id']; ?>";
            var LoginBranch   = "<?php echo $branchId; ?>";
            if(patientBranch!=LoginBranch){
                alert('The patient belongs to a different branch! please raise revisit in portal');
                return false;
            }
        });	

        window.paymentConfirmed = false;

        window.onbeforeunload = function () {
            if (window.paymentConfirmed) {
                return "Payment already captured. Please complete invoice process.";
            }
        };

</script>
