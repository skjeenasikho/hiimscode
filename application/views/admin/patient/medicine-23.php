<?php 
	$dischargeArr = $this->CI->Patient_model->get_discharge_patient_details($patient['id']);
	$backLink = site_url((empty($dischargeArr))? "admin/patient/details/{$patient['id']}": "admin/patient/discharge_details/{$patient['id']}");
	echo "<a  href='{$backLink}' class='btn btn-info'><i class='arrow_left'></i> Back</a>";
    $branchId=$this->session->userdata('login_branch'); 
	$userGroupID = _allSession('group_id');
	if( in_array($userGroupID, [2, 5, 8])){ ?>
		<div class="padding_10 float_right">
		<?php if(empty($dischargeArr)){ ?>
			<button type="button" class="btn btn-info text-light" id="show_open_medicine_hidden_form">Add Open Free Medicine</button>
		<?php } ?>
			<button type="button" class="btn btn-info text-light medicineDropDown" iswallet="1" id="add_medicine">Add Medicine</button>
			<button type="button" class="btn btn-info text-light medicineDropDown" iswallet="0" id="add_non_medicine">Add Non Medicine</button>
			
		</div>
<?php 
	} ?>
	<div class="clearfix"></div>
	<div class="padding_10">
	<?php
		$this->CI->load->model('Registration_model');
		$patientArr = $this->CI->Registration_model->get_patient_registration($patient['patient_id']);
		$this->CI->load->model('Configuration_model');
		$configArr = $this->CI->Configuration_model->get_configuration();
    ?>
		<span><b>Patient:</b> <?php echo $patientArr['patient'].'('.$patientArr['uhid'].')'; ?>  <b>Registeration Date:</b> <?php echo date("d-m-Y h:i A", strtotime($patient['created_at'])); ?></span>
        <?php 
            $arogyaCoins = coins($patientArr['uhid']); 
            echo $arogyaCoins['html'];
        ?>
	</div>
	<?php include APPPATH."views/blocks/IPDMedicine/ipdMedicineSelect.php" ?>

<?php
$opedFreeMedicine = $this->CI->Medicine_model->get_patient_open_medicine_list($patient['id']);
?>
<div class="col-md-12 mt-5 mb-5" style="border:2px solid; background:#f1f3fa;"> 
	<h5>Patient Open Free medicine Details</h5>
	<?php include APPPATH."views/blocks/IPDMedicine/patientOpenFreemedicineDetails.php" ?>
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
    var paymentType   = "<?php echo $paymentType; ?>";
    var reference_id     = "<?php echo $patient['id']; ?>";
    var reference_type   = "patient";
</script>
<?php
	if(count($dataMedicine)==0){
 		echo '<div align="center"><h3>Data is not exists</h3></div>';
	}
	$appointment = $patient;
    $walletPackage = getOnlyPackages($appointment['uhid']);
	include APPPATH . 'views/blocks/PushOrder/productBillDetails.php';

?>

<!--End of No data//-->
<?php include('confirm_all_medicine_modal.php'); ?>
<?php include('confirm_medicine_modal.php'); ?>
<?php include('confirm_discount_modal.php'); ?>
<?php include('confirm_medicine_barcode_modal.php'); ?>
<?php include('confirm_open_free_medicine_modal.php'); ?>
 <!--JQuery-->
<script>
	$( ".datepicker" ).datepicker({
		dateFormat: "yy-mm-dd", 
		changeYear: true,
		yearRange: "-80:+0",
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
	   		var qtyValue=selValue>20 ? 20 : selValue; 
    		for( var i = 1; i<=qtyValue; i++){
				$("#paid_medicine_qty").append("<option value='"+i+"'>"+i+"</option>");
	   		}	
	 	}else{
	  		$("#paid_medicine_qty").html("<option value=''>--Select--</option>");	
	 	}
  	});	
  
    $('#order_medicine_outer').on('click', '#cust_order_remove', function () { 
		var removeID=$(this).prop('class'); 
		$("#open_free_inner-"+removeID).remove();
    });

  	$("#show_hidden_form").click(function (){ 
		$(".Medicine_total").hide();
		$("#add_order_medicine").show();
	});

    $("#add_order_productdasdasdasd").click(function() { 
   		var qty=$("#paid_medicine_qty").val();
		var valueMedicine=$("#paid_medicine_id").val();
		var addedmedid=$('#added_medicine_id_'+valueMedicine).val();
		var doctorID=$("#sel_doctor_id").val();
		var dosage=$("#dosage").val();
		var frequency=$("#frequency").val();
		var days=$("#med_days").val();
		var remark=$("#remark").val();
		var roomAttendantID=$("#room_attendant_id").val();
		var savedMed=$("#saved_med_id_"+valueMedicine).val();
   		if(addedmedid!=valueMedicine  && savedMed!=valueMedicine){
   			if(valueMedicine>0 && qty>0 && days>0){
				$.ajax({
						url: "<?php echo base_url('admin/ajaxdata/add_pharmacist_medicine') ?>",
						type: "get",
						dataType: "json",
						data: {medicine_id:valueMedicine,doctor_id:doctorID, "ci_csrf_token" : ""},
						beforeSend: function(){
						$("#preloader").show();
					},
						success: function (response) {
						if(response){
							var medid=response['medicine']['id'];
							var medName=response['medicine']['name'];
							var medPrice=response['medicine']['price'];
							var NewTotal=medPrice*qty;
							var doctorID=response['doctor']['id'];
							var doctorName=response['doctor']['name'];
							var NewContent = '<div class="row mt-2 bg-light" id="open_free_inner-'+medid+'"><div class="col-md-2 mt-2"><input name="selected_medicine_id[]" type="hidden" id="added_medicine_id_'+medid+'" value="'+valueMedicine+'" /><input name="medicine_name[]" type="text" class="form-control" id="medicine_id" value="'+medName+'" disabled></div><div class="col-md-1 mt-2"><input name="qty['+medid+']" type="text" class="form-control" id="medqty" value="'+qty+'" readonly/></div><div class="col-md-2 mt-2"><input name="attendant_id['+medid+']" type="hidden" value="'+roomAttendantID+'" /><input name="doctor_id['+medid+']" type="hidden" value="'+doctorID+'" /><input name="doctor_name['+medid+']" type="text" class="form-control" id="medqty" value="'+doctorName+'" readonly /></div><div class="col-md-1 mt-2"><input name="dosage['+medid+']" type="text" class="form-control" id="dosage" value="'+dosage+'" readonly /></div><div class="col-md-1 mt-2"><input name="frequency['+medid+']" type="text" class="form-control" id="frequency" value="'+frequency+'" readonly /></div><div class="col-md-1 mt-2"><input name="days['+medid+']" type="text" class="form-control" id="days" value="'+days+'" readonly /></div><div class="col-md-2 mt-2"><input name="price[]" type="text" class="form-control" id="price" value="Rs. '+medPrice+' /item" disabled> <input name="remark['+medid+']" type="hidden" class="form-control" id="remark" value="'+remark+'" /></div><div class="col-md-2 mt-2"><input name="med_price" type="hidden" class="form-control" id="med_price_'+medid+'" value="'+NewTotal+'"><button type="button" title="Remove" id="cust_order_remove" class="'+medid+'"> <i class="fa fa-trash m-1"></i></button></div></div>';
						$("#order_medicine").append(NewContent);
						}
						},
						error: function(jqXHR, textStatus, errorThrown) {
						console.log(textStatus, errorThrown);
						}
					});
		}else{
			if(valueMedicine==''){
				$("#paid_medicine_id").focus();
			}
			if(qty==''){
				$("#paid_medicine_qty").focus();
			}
			if(days==''){
				$("#days").focus();
			}
		}
   }else{
	   alert('already added');
   }
});

$(document).on('change', '#selectPatientPackage', function(){
	let val = $(this).children('option:selected').val();
	var baseUrl = window.location.href.split('?')[0];
    var newUrl = baseUrl + '?selectedPack=' + val;
    window.location.href = newUrl;
})

$(document).on('change', '#selectPatientPackage', function(){
	let val = $(this).children('option:selected').val();
	var baseUrl = window.location.href.split('?')[0];
    var newUrl = baseUrl + '?selectedPack=' + val;
    window.location.href = newUrl;
})

$(document).on('click', '.applyWallet', function() {
    let selectedPack = $('.packageListOnMedicine .packageId:checked').map(function() {
        return $(this).val();
    }).get();
    
    if (selectedPack.length) {
        let redirect = selectedPack.join('_');
        window.location.href = `?selectedPackage=${btoa(redirect)}`;
    }
});


//*** Pos machine Code */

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
                // Skip fields inside hidden `.addMoreFields` elements
                if ($(this).closest(".addMoreFields").css("display") === "none") {
                    return; // Skip this field
                }

                if ($(this).val().trim() === "") {
                    isValid = false;

                    //console.log('obj', $(this));
                    // Highlight the field with a red border
                    $(this).css("border", "1px solid red");

                    // Add or show the error message
                    if (!$(this).next(".error-message").length) {
                        $(this).after('<span class="error-message" style="color: red; font-size: 12px;">This field is required</span>');
                    }
                } else {
                    // Reset the border and hide the error message if valid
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

						if(layout_id == 'non_product_medicine'){
							payment_type = 'non_medicine_order_fee';
						}else{
							payment_type = 'medicine_order_fee';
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
            var branch_id       	= "<?php echo $appointment['branch_id'] ? $appointment['branch_id'] : $patient['branch_id']; ?>";
            var uhid       			= "<?php echo $appointment['uhid'] ? $appointment['uhid']: $patient['uhid']; ?>";
            var contact_number      = "<?php echo $patientArr['contact_number']; ?>";
            var appointment_id      = "<?php echo $appointment['id'] ? $appointment['id'] : $patient['id']; ?>";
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
														if(layout_id == 'product_medicine'){
															$("#medicineForm").submit();   
														}else if(layout_id == 'non_product_medicine'){
															$("#nonmedicineForm").submit();   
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

/** Pos Machine */

  $("#add_medicine, #add_non_medicine").click(function () {
        var patientBranch = "<?php echo $patient['branch_id']; ?>";
        var LoginBranch   = "<?php echo $branchId; ?>";
       if(patientBranch!=LoginBranch){
        alert('The patient belongs to a different branch! please raise revisit in portal');
        return false;
       }
   });
</script>