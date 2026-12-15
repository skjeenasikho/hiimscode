<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function get_branch_packages(valueSelected) {
		    $.ajax({
				url: "<?php echo base_url('admin/ajaxdata/get_branch_package') ?>",
				type: "get",
				dataType: "json",
				data: {branch_id:valueSelected, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
				success: function (response) {
					  if(response){
					      $("#pre_booking_package_id").html("<option value=''>--Select--</option>");
					      var arraylen = response.length;
						  for( var i = 0; i<arraylen; i++){
						   var id = response[i]['id'];
						   var name = response[i]['package'];
						   $("#pre_booking_package_id").append("<option value='"+id+"'>"+name+"</option>");
						 }
					  }else{
					   $("#pre_booking_package_id").html("<option value=''>--Select--</option>");
					  }

				},
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});
    }

$(document).ready(function(){
       $("#branch_id").change(function(){
		   var valueSelected = this.value;
		   $.ajax({
				url: "<?php echo base_url('admin/ajaxdata/get_branch_doctors') ?>",
				type: "get",
				dataType: "json",
				data: {branch_id:valueSelected, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
				success: function (response) {
					  if(response){
					      $("#doctor_id").html("<option value=''>--Select--</option>");
					      var arraylen = response.length;
						  for( var i = 0; i<arraylen; i++){
						   var id = response[i]['id'];
						   var name = response[i]['name'];
						   $("#doctor_id").append("<option value='"+id+"'>"+name+"</option>");
						    get_branch_packages(valueSelected);
						 }
					  }else{
					   $("#doctor_id").html("<option value=''>--Select--</option>");
					  }

				},
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});

         //alert("Value has been changed to: "+$(this).val());
		 //get_doctor
      });

	 $("#pre_booking_package_id").change(function(){
		var valueSelected = this.value;
		  $.ajax({
				url: "<?php echo base_url('admin/ajaxdata/get_package_details') ?>",
				type: "get",
				dataType: "json",
				data: {package_id:valueSelected, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
				success: function (response) {
					  if(response){
					      $("#pre_package_perday_amount").html('Per Day Amount Rs.'+response['price']);

					  }else{
					   $("#pre_package_perday_amount").html("");
					  }

				},
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});

	 });


	  $("#search_branch_id").change(function() {
        this.form.submit();
      });

	    $("#search_doctor_id").change(function() {
        this.form.submit();
      });


    $("#password").on('keyup', function() {
		var passwordLength = $("#password").val().length;
		if(passwordLength < 5 || passwordLength > 16){
		 $("#CheckPasswordlength").html("Password length should be min 5 and max 16").css("color", "red");
	    }else{
		$("#CheckPasswordlength").html("");
		 return true;
    	 }
      });


  $("#confirm_password").on('keyup', function() {
        var password = $("#password").val();
        var confirmPassword = $("#confirm_password").val();
        if (password != confirmPassword)
          $("#CheckPasswordMatch").html("Password does not match !").css("color", "red");
	    else
          $("#CheckPasswordMatch").html("Password match !").css("color", "green");
      });

	 $("form#passwordForm").submit(function(e) {
		  var password = $("#password").val();
          var confirmPassword = $("#confirm_password").val();
		  if(password.length < 5 || confirmPassword.length > 16 || password != confirmPassword){
             e.preventDefault();
             return false;
	    }else{
			return true;
		}
    });


 $('#show_hidden_form').click(function() {
      $('.hidden_form').toggle("slide");
	  $('.open_free_medicine_hidden_form').hide();
    });

 $('#show_open_medicine_hidden_form').click(function() {
      $('.open_free_medicine_hidden_form').toggle("slide");
	  $('.hidden_form').hide();
    });

 $('#revisit_appointment').click(function() {
      $('.hidden_revisit_appointment_form').toggle("slide");
	  $('.hidden_revisit_patient_form').hide();
    });

	$('#revisit_patient, #revisit_daycare').click(function() {
	  var type = $(this).attr("data");
	  $("#patient_type").val(type);
      $('.hidden_revisit_patient_form').toggle("slide");
	   $('.hidden_revisit_appointment_form').hide();
    });

	  //get price by payment category
	   $("#payment_category_id").change(function(){
		   var valueSelected = this.value;
		   $.ajax({
				url: "<?php echo base_url('admin/ajaxdata/get_payment_category_price') ?>",
				type: "get",
				dataType: "json",
				data: {payment_category_id:valueSelected, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
				success: function (response) {
					  if(response){
					      $("#paymentCategoryPrice").val(response["c_price"]);
					    }else{
					    $("#paymentCategoryPrice").val("");
					   }
				},
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});

       });

	    //get price by payment category
	   $("#payment_sub_category_id").change(function(){
		   var valueSelected = this.value;
		   $.ajax({
				url: "<?php echo base_url('admin/ajaxdata/get_payment_category_price') ?>",
				type: "get",
				dataType: "json",
				data: {payment_category_id:valueSelected, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
				success: function (response) {
					  if(response){
					      $("#paymentCategoryPrice").val(response["c_price"]);
					    }else{
					    $("#paymentCategoryPrice").val("");
					   }
				},
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});

       });

	    //get payment sub category by parent id
	    $("#payment_category_id").change(function(){
		   var valueSelected = this.value;
		   $.ajax({
				url: "<?php echo base_url('admin/ajaxdata/get_payment_sub_category_by_parent') ?>",
				type: "get",
				dataType: "json",
				data: {payment_cat_id:valueSelected, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
				success: function (response) {
					  if(response){
						  //console.log(response);
					      $("#payment_sub_category_id").html("<option value=''>--Select--</option>");
					      var arraylen = response.length;
						  for( var i = 0; i<arraylen; i++){
						   var id = response[i]['id'];
						   var category = response[i]['category'];
						   $("#payment_sub_category_id").append("<option value='"+id+"'>"+category+"</option>");
						 }
					  }else{
					   $("#payment_sub_category_id").html("<option value=''>--Select--</option>");
					  }

				},
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});


      });

     $("#online_payment_section #payment_mode").change(function(){
	   var valueSelected = this.value;
	     if (valueSelected=='offline'){
		  $("#transaction_id").attr('required', false);
	      $('#online_trnsation_id').hide();
		  $("#payment_method").attr('required', false);
	      $('#online_payment_method').hide();
		 }else{
	  	  $('#online_trnsation_id').show();
		  $("#transaction_id").attr('required', true);
		  $('#online_payment_method').show();
		  $("#payment_method").attr('required', true);
	     }
   });

	 //get room id by branch and floor
	    $("#beds_branch_id, #search_floor_id").change(function(){
		   var branchValue = $('#beds_branch_id').val();
		   var floorValue = $('#search_floor_id').val();
		  if(branchValue>0 && floorValue>0){
		   $.ajax({
				url: "<?php echo base_url('admin/ajaxdata/get_room_by_brancfloor') ?>",
				type: "get",
				dataType: "json",
				data: {branch_id:branchValue, floor_id:floorValue, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
				success: function (response) {
					  if(response){
						  //console.log(response);
					      $("#beds_room_id").html("<option value=''>--Select--</option>");
					      var arraylen = response.length;
						  for( var i = 0; i<arraylen; i++){
						   var id = response[i]['id'];
						   var room_type = response[i]['room_type'];
						   var room_number = response[i]['room_number'];
						   $("#beds_room_id").append("<option value='"+id+"'>"+room_type+"("+room_number+")"+"</option>");
						 }
					  }else{
					   $("#beds_room_id").html("<option value=''>--Select--</option>");
					  }

				},
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});
		  }

      });

      $("#beds_branch_id, #search_floor_id, #beds_room_id").change(function() {
		   var branchValue = $('#beds_branch_id').val();
		   var floorValue = $('#search_floor_id').val();
		   var roomValue = $('#beds_room_id').val();
		   if(branchValue>0 && floorValue>0 && roomValue>0){
             $('#bed_search').submit();
		   }else{
			 if(branchValue>0){
			$("#search_floor_id").css({"border-color":"red"});
			 }else{
			 $("#beds_branch_id").css({"border-color":"red"});
			 }
		   }
      });


 //get bed number by room id
	    $("#beds_room_id").change(function(){
		   var roomValue = $('#beds_room_id').val();
		  if(roomValue>0){
		   $.ajax({
				url: "<?php echo base_url('admin/ajaxdata/get_available_beds_by_room') ?>",
				type: "get",
				dataType: "json",
				data: {room_id:roomValue, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
				success: function (response) {
					  if(response){
						  //console.log(response);
					      $("#bed_number").html("<option value=''>--Select--</option>");
					      var arraylen = response.length;
						  for( var i = 0; i<arraylen; i++){
						   var id = response[i]['id'];
						   var bed_number = response[i]['bed_number'];
						   $("#bed_number").append("<option value='"+id+"'>"+bed_number+"</option>");
						 }
					  }else{
					   $("#bed_number").html("<option value=''>--Select--</option>");
					  }

				},
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});
		  }

      });

	  //search exist patient by contact number

	   $("#register_contact_number").on('keyup', function() {
		var contactValue = $("#register_contact_number").val();
		if (contactValue && parseInt(contactValue.charAt(0)) > 5) {
		if(contactValue.length > 9 && contactValue.length < 11){
		  $.ajax({
				url: "<?php echo base_url('clinic/ajaxdata/check_register_patient_exist') ?>",
				type: "get",
				dataType: "json",
				data: {contact_number:contactValue, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
				success: function (response) {
				      $('#regSubmit').removeAttr("disabled");
					  if(response.length>0){
						 //existRegistration
							$("#existRegistration table tr:nth-child(2)").remove();
						  	var arraylen = response.length;
						   	for( var i = 0; i<arraylen; i++){
								var pid = response[i]['pid'];
								var uhid = response[i]['uhid'];
								var name = response[i]['patient'];
								var branch_name = response[i]['branch_name'];
								var created_at = response[i]['created_at'];

								let liHtml = `<tr><td>${uhid}</td><td>${name}</td><td>${branch_name}</td>`;
								if (response[i] && response[i]['todayAlreadyRevisit'] !== null && response[i]['todayAlreadyRevisit'] !== undefined && response[i]['todayAlreadyRevisit']) {
									let appointmentUrl = '<?php echo base_url(); ?>clinic/appointment/details/'+response[i]['appointment_id'];
									liHtml += `<td><a href='${appointmentUrl}'>Visit</a></td>`;
								}else{ 
									//liHtml += `<td><a href='${set_base_url}${pid}'>revisit</a></td></tr>`;	
									liHtml += `<td><a href='patient/${pid}'>revisit</a></td>`;	
								}
								liHtml += `</tr>`;
								$("#existRegistration table").append(liHtml);
						   }
						 $('#existPatientConfirmModal').modal('show');
						 $('#linkAddMember').attr("href", "add_member/"+pid);
						 $('#regSubmit').attr('disabled','disabled');
						  //var base_url = '<?php echo base_url();?>';
						 //location.href = base_url+'clinic/registration/patient/'+contactValue;
					  }
					  if(response['id']>0){
						 var base_url = '<?php echo base_url();?>';
						 location.href = base_url+'clinic/lead/registration/'+response['id'];
					  }

					patientReferral(response, contactValue);
					  
		  	  },
			  error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});
			$("#register_contact_number").css('border', '1px solid #dbdbdb');
			$("#phone_error").html("");
	     }else{
		$("#register_contact_number").css('border', '1px solid red');
        $("#phone_error").html("Phone number must be 10 digits");
		 return false;
    	 }
		 }else{
		 $("#register_contact_number").css('border', '1px solid red');
         $("#phone_error").html("Phone number must start with 6, 7, 8 or 9");
		 return false;   
		}
      });

	  	const patientReferral = (result, number) => {
			$('select[name=referral_name]').children().remove();
			$('input[name=referral_uhid]').remove();
			$('input[name=referral_mobile]').val('');
		  	if(!result || result == null){
				$('#source, #patient') .val('');
				$.ajax({
					url: `<?= base_url('arogya/patientRefferalWeb') ?>`,
					method: 'POST',
					beforeSend: function() {
						$('.loaderSection').css({'display': 'flex'});
					},
					data: {number: number},
					success: function(response) {
						if (!response || response.trim() === '') {
							console.log('Response is empty');
							return;
						}
						let details = JSON.parse(response);
						if(details?.status){
							$('#source') .val('patient_referral');
							$('#referral_section_other, #referral_section_other2').show();
							$('input[name=referral_mobile]').prop('readonly', true);
							let referral_mobile = document.getElementById('referral_mobile');
							referral_mobile.value = details.by_phone;
							$("#patient").val(details?.name);
							checkIsPatientLoyal(referral_mobile)
						}
					},
					error: function(jqXHR, textStatus, errorThrown) {
						console.log(textStatus, errorThrown);
					},
					complete: function(){
						$('.loaderSection').css({'display': 'none'});
					}

				})
			}
	    }

    $(document).on('click', '#linkAddMember', function(e) {

			e.preventDefault();

			var href = $(this).attr('href');  // e.g., "add_member/529861"
			var registrationId = href.split('/')[1]; // extract 529861

			$.ajax({
				url: "<?php echo base_url('admin/ajaxdata/check_member_permission'); ?>",
				type: "POST",
				data: { registration_id: registrationId },
				dataType: "json",
				success: function(response) {
					if (response.allowed) {
						window.location.href = href; // allow navigation
					} else {
						Swal.fire({
							icon: 'warning',
							title: 'Access Denied',
							text: 'You don’t have permission',
							confirmButtonText: 'OK'
						});
					}
				},
				error: function() {
					Swal.fire({
						icon: 'error',
						title: 'Error',
						text: 'Something went wrong while checking permission.',
						confirmButtonText: 'OK'
					});
				}
			});
		});
	   //search exist patient by adhar card number
	   $("#aadhar_card_no").on('keyup', function() {
		var adharValue = $("#aadhar_card_no").val();
		  if(adharValue.length!=12){
			$("#aadhar_card_no").css('border', '1px solid red');
			$("#adhar_error").html("Adhar number must be 12 digits");
			return flase;
		  }else{
			 $.ajax({
				url: "<?php echo base_url('admin/ajaxdata/check_register_patient_exist_by_adhar') ?>",
				type: "get",
				dataType: "json",
				data: {adhar_number:adharValue, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
				success: function (response) {
					  if(response){
						 var contactValue=response['contact_number'];
						 location.href = 'patient/'+contactValue;
					  }
		  	  },
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});
			$("#aadhar_card_no").css('border', '1px solid #dbdbdb');
			$("#adhar_error").html("");
		  }
		 });

	   //get bed number by room id
	    $("#doctor_id").change(function(){
		   var doctorId = $('#doctor_id').val();
		  if(doctorId>0){
		   $.ajax({
				url: "<?php echo base_url('admin/ajaxdata/get_doctor_opd_fee') ?>",
				type: "get",
				dataType: "json",
				data: {doctor_id:doctorId, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
				success: function (response) {
					  if(response){
						 $("#doctor_fee").val(response['opd_fee']);
					  }else{
					   $("#doctor_fee").val("");
					  }
		   	},
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});
		  }

      });


    $('input[name=referral]').click(function(){
         //check to see if this is the yes option
         if ($(this).val()=='yes') {
             $('#referral_section_doctor').show();
         }else{
		  $('#referral_section_doctor').hide();
          $('#referral_section_other').hide();
		  $('#referral_section_other2').hide();
		 }
     });

	$("#referral_doctor_id").change(function(){
	  var referralValue = $('#referral_doctor_id').val();
	    if(referralValue=='other'){
		  $('#referral_section_other').show();
          $('#referral_section_other2').show();
	    }else{
		  $('#referral_section_other').hide();
		  $('#referral_section_other2').hide();
	    }
    });

$('input[name=referral]').click(function(){
         //check to see if this is the yes option
         if ($(this).val()=='yes') {
			// alert('gvf');
             $('#source_section').show();
         }else{
		  $('#source_section').hide();
		 }
     });


	$("#source").change(function(){
	  var referralValue = $('#source').val();
			if(referralValue=='tv'){
				$('#tv').show();
				$('#newspaper').hide ();
				$('#social_Media').hide();
				$('#doctor').hide();
				$('#referral_section_other').hide();
                $('#referral_section_other2').hide();
                $("#sel_tv").attr('required', true);
                $("#sel_newspaper").attr('required', false);
                $("#sel_social_Media").attr('required', false);
        	}else if(referralValue=='newspaper'){
				$('#newspaper').show ();
				$('#tv').hide();
				$('#social_Media').hide();
				$('#doctor').hide();
				$('#referral_section_other').hide();
                $('#referral_section_other2').hide();
                $("#sel_newspaper").attr('required', true);
                $("#sel_tv").attr('required', false);
                $("#sel_social_Media").attr('required', false);
			}else if(referralValue=='Social_Media'){
				$('#social_Media').show();
				$('#newspaper').hide ();
				$('#tv').hide();
				$('#doctor').hide();
				$('#referral_section_other').hide();
                $('#referral_section_other2').hide();
                $("#sel_newspaper").attr('required', false);
                $("#sel_tv").attr('required', false);
                $("#sel_social_Media").attr('required', true);
			}else if(referralValue=='doctor'){
				$('#doctor').show();
				$('#social_Media').hide();
				$('#newspaper').hide ();
				$('#tv').hide();
				$('#referral_section_other').hide();
                $('#referral_section_other2').hide();
                $("#sel_newspaper").attr('required', false);
                $("#sel_tv").attr('required', false);
                $("#sel_social_Media").attr('required', false);
			}else if(referralValue=='patient_referral'){
			    $('#referral_section_other').show();
                $('#referral_section_other2').show();
		        $('#doctor').hide();
				$('#social_Media').hide();
				$('#newspaper').hide ();
				$('#tv').hide();
				$("#sel_newspaper").attr('required', false);
                $("#sel_tv").attr('required', false);
                $("#sel_social_Media").attr('required', false);
		  }else{
		       $('#referral_section_other').hide();
                $('#referral_section_other2').hide();
		        $('#doctor').hide();
				$('#social_Media').hide();
				$('#newspaper').hide ();
				$('#tv').hide(); 
				$("#sel_newspaper").attr('required', false);
                $("#sel_tv").attr('required', false);
                $("#sel_social_Media").attr('required', false);
		   }
    });


$("#patient_type").change(function(){
	  var referralValue = $('#patient_type').val();
	    if(referralValue!='NORMAL'){
		  if( ['TPA', 'TPA (Private Insurance)'].includes(referralValue)){
				$('#section_patient_insurance').show();
				$("#ayush_covered").attr('required', true);
				$("#scheme_type2").attr('required', true);
				$('#section_patient_type').hide();
				$("#patient_sub_type").attr('required', false);
				$("#patient_sub_type").attr('required', false);
				$("#scheme_type").attr('required', false);
				$('#sec_consultancy_fee').show();
				$('#sec_doctor_fee').hide();
		    }else{
				$('#section_patient_type').show();
				$('#section_patient_insurance').hide();
				$("#patient_sub_type").attr('required', true);
				$("#patient_sub_type").attr('required', true);
				$("#ayush_covered").attr('required', false);
				$("#scheme_type").attr('required', true);
				$("#scheme_type2").attr('required', false);
				$('#sec_consultancy_fee').hide();
				$('#sec_doctor_fee').show();
		    }
        }else{
		  $('#section_patient_type').hide();
		  $("#patient_sub_type").attr('required', false);
          $("#patient_sub_type").attr('required', false);
		  $("#ayush_covered").attr('required', false);
		  $("#scheme_type").attr('required', false);
		  $("#scheme_type2").attr('required', false);
		  $('#sec_consultancy_fee').show();
		  $('#sec_doctor_fee').hide();
	    }

    });

	$("#appointment_payment_mode").change(function(){
	  var paymentMode = $('#appointment_payment_mode').val();
	  if(paymentMode=='offline'){
		   $('#appointment_transaction_id').hide();
           $("#transaction_id").attr('required', false);
           $('#online_payment_method').hide();
           $("#payment_method").attr('required', false);
	  }else{
		   $('#appointment_transaction_id').show();
		   $("#transaction_id").attr('required', true);
		   $('#online_payment_method').show();
           $("#payment_method").attr('required', true);
	  }

	});

	 $(document).on("click", ".make_vip_patient", function() {
		  var vipid=$(this).attr("id");
   	     $('body').find('#vip_patient_id').attr('value', vipid);
		});

	 $(document).on("click", ".servicePatientDiscount", function() {
		  var patient_id=$(this).attr("id");
		  var disType=$(this).attr("data-type");
		  var disFrom=$(this).attr("data-from");
		  $('#patient_discount_id').val(patient_id);
		  $('#patient_discount_type').val(disType);
		  $('#discount_from').val(disFrom);
          if(disType=='product'){
          	var TotalPrice = $('#productTotal').text();
	      }else{
			var TotalPrice = $('#serviceTotal').text();
		  }
          $('#total_amount').val(TotalPrice);
		});

	 $( "#discountSubmit" ).click(function() {
		  var discountPercentage=$('#discount_percentage').val();
		  var discountFixed=$('#discount_fixed').val();
		 if(discountPercentage=='' && discountFixed==''){
          $('#discount_add_error').html("Select or Add discount");
		  return false;
         }
     });


	  $(".approvalPatientDiscount" ).click(function() { 
		  var discount_id=$(this).attr("id");
		   var disPer=$(this).attr("data-per");
		   var disFixed=$(this).attr("data-fixed");
		   if(disPer!=''){
			$('#app_discount_percentage').val(disPer);
            $('#app_discount_fixed').hide();
			$('#app_discount_percentage').show();
		   }
          if(disFixed!=''){
            $('#app_discount_fixed').val(disFixed);
			$('#app_discount_percentage').hide();
			$('#app_discount_fixed').show();
		   }
		  $('#app_discount_id').val(discount_id);

		});


     $('#therapy_category').change(function(){
       var category=$("#therapy_category").val();
       var patient_branch_id=$("#patient_branch_id").val();
		  if(category!=''){
		   $.ajax({
				url: "<?php echo base_url('clinic/ajaxdata/get_therapy_by_category') ?>",
				type: "get",
				dataType: "json",
				data: {category:category,branch_id:patient_branch_id, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
				success: function (response) {
				if(response){
					  //console.log(response);
					  $("#therapy_id").html("<option value=''>--Select--</option>");
					  var arraylen = response.length;
					  for( var i = 0; i<arraylen; i++){
					   var id = response[i]['id'];
					   var medicine_name = response[i]['medicine_name'];
					   $("#therapy_id").append("<option value='"+id+"'>"+medicine_name+"</option>");
					 }
				  }else{
				   $("#therapy_id").html("<option value=''>--Select--</option>");
				  }
		   	    },
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});
		  }

	 });
	 
	  $('#therapy_planner_category').change(function(){
       var category=$("#therapy_category").val();
       var patient_id=$("#patient_id").val();
		  if(category!=''){
		   $.ajax({
				url: "<?php echo base_url('clinic/ajaxdata/get_therapy_by_planner') ?>",
				type: "get",
				dataType: "json",
				data: {category:category,patient_id:patient_id, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
				success: function (response) {
				if(response){
					  //console.log(response);
					  $("#therapy_id").html("<option value=''>--Select--</option>");
					  var arraylen = response.length;
					  for( var i = 0; i<arraylen; i++){
					   var id = response[i]['therapy_id'];
					   var medicine_name = response[i]['therapy_name'];
					   var qty = response[i]['qty'];
					   $("#therapy_id").append(`<option data-qty='${qty}' value='${id}'>${medicine_name}</option>`);
					 }
				  }else{
				   $("#therapy_id").html("<option value=''>--Select--</option>");
				  }
		   	    },
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});
		  }

	 });
	 

  $("#patient_country").change(function(){
	  var countryValue = $('#patient_country option:selected').data("id");
	       $.ajax({
				url: "<?php echo base_url('admin/ajaxdata/get_state_by_country') ?>",
				type: "get",
				dataType: "json",
				data: {country_id:countryValue, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
				success: function (response) {
				if(response){	console.log(response);
					 $("#patient_state").html("<option value=''>--Select--</option>");
					  var arraylen = response.length;
					  for( var i = 0; i<arraylen; i++){
					   var state_name = response[i]['name'];
					    var state_id = response[i]['id'];
					   $("#patient_state").append("<option value='"+state_name+"' data-id='"+state_id+"'>"+state_name+"</option>");
					  }
				  }else{
				    $('#patient_state').val();
				  }
		   	    },
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});
    });

  $("#patient_state").change(function(){
	  var stateValue = $('#patient_state option:selected').data("id");
	      if(stateValue){
	       $.ajax({
				url: "<?php echo base_url('admin/ajaxdata/get_districts_by_state') ?>",
				type: "get",
				dataType: "json",
				data: {state_id:stateValue, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
				success: function (response) {
				if(response){
					 $("#patient_city").html("<option value=''>--Select--</option>");
					  var arraylen = response.length;
					  for( var i = 0; i<arraylen; i++){
					   var city_name = response[i]['name'];
					   var city_id = response[i]['id'];
					   $("#patient_city").append("<option value='"+city_name+"' data-id='"+city_id+"'>"+city_name+"</option>");
					  }
				  }else{
				    $('#patient_city').val();
				  }
		   	    },
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});
	      }
    });

	  $("#patient_city").change(function(){
	  var cityValue = $('#patient_city option:selected').data("id");
	      if(cityValue){
	       $.ajax({
				url: "<?php echo base_url('admin/ajaxdata/get_tehsil_by_district') ?>",
				type: "get",
				dataType: "json",
				data: {city_id:cityValue, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
				success: function (response) {
				if(response){
					 $("#patient_tehsil").html("<option value=''>--Select--</option>");
					  var arraylen = response.length;
					  for( var i = 0; i<arraylen; i++){
					   var tehsil_name = response[i]['name'];
					   var tehsil_id = response[i]['id'];
					   $("#patient_tehsil").append("<option value='"+tehsil_name+"' data-id='"+tehsil_id+"'>"+tehsil_name+"</option>");
					  }
				  }else{
				    $('#patient_tehsil').val();
				  }
		   	    },
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});
	      }
    });

 $("#patient_tehsil").change(function(){
	  var tehsilValue = $('#patient_tehsil option:selected').data("id");
	      if(tehsilValue){
	       $.ajax({
				url: "<?php echo base_url('admin/ajaxdata/get_area_by_tehsil') ?>",
				type: "get",
				dataType: "json",
				data: {tehsil_id:tehsilValue, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
				success: function (response) {
				if(response){
					 $("#patient_area").html("<option value=''>--Select--</option>");
					  var arraylen = response.length;
					  for( var i = 0; i<arraylen; i++){
					   var area_name = response[i]['name'];
					   var area_id = response[i]['id'];
					   $("#patient_area").append("<option value='"+area_id+"' data-id='"+area_name+"'>"+area_name+"</option>");
					  }
				  }else{
				    $('#patient_area').val();
				  }
		   	    },
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});
	      }
    });

 $("#pin_code").on('keyup', function() {
		var pinCode = $("#pin_code").val();
		  if(pinCode.length==6){
			   $.ajax({
				url: "<?php echo base_url('admin/ajaxdata/get_detail_by_pincode') ?>",
				type: "get",
				dataType: "json",
				data: {pinCode:pinCode, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
				success: function (response) {
				if(response){
					var state=response['area'][0]['state_name'];
					var district_name=response['area'][0]['districts_name'];
					var tehsil_name=response['area'][0]['tehsil_name'];
					 $('#patient_state').val(state).prop('selected', true);

					 $("#patient_city").html("<option value=''>--Select--</option>");
					  var arraylen = response['districts'].length;
					  for( var i = 0; i<arraylen; i++){
					   var city_name = response['districts'][i]['name'];
					   var city_id = response['districts'][i]['id'];
					   $("#patient_city").append("<option value='"+city_name+"' data-id='"+city_id+"'>"+city_name+"</option>");
					  }
					   $('#patient_city').val(district_name).prop('selected', true);

					  $("#patient_tehsil").html("<option value=''>--Select--</option>");
					  var arraylen = response['tehsil'].length;
					  for( var i = 0; i<arraylen; i++){
					   var tehName = response['tehsil'][i]['name'];
					   var tehId = response['tehsil'][i]['id'];
					   $("#patient_tehsil").append("<option value='"+tehName+"' data-id='"+tehId+"'>"+tehName+"</option>");
					  }
					   $('#patient_tehsil').val(tehsil_name).prop('selected', true);

					   $("#patient_area").html("<option value=''>--Select--</option>");
					  var arraylen = response['area'].length;
					  for( var i = 0; i<arraylen; i++){
					   var areaName = response['area'][i]['name'];
					    var areaId = response['area'][i]['id'];
					   $("#patient_area").append("<option value='"+areaId+"' data-id='"+areaName+"'>"+areaName+"</option>");
					  }
				  }else{
				    $('#patient_state').val();
				  }
		   	    },
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});
		  }
		 });

    $("#outstock_medicine_name").change(function(){
	   var medicineValue = $('#outstock_medicine_name').val();
     if(medicineValue!=''){
	 $("#medicine_type").html("<option value='outside'>   Out Side   </option>");
	 }else{
	  $("#medicine_type").html("");
	 $("#medicine_type").append("<option value='free'>  Free (included in package)   </option>");
     $("#medicine_type").append("<option value='paid'>  Paid   </option>");
	 }
    });

	$("#user_group_id").change(function(){
	   var valueSelected = this.value;
	     if (valueSelected==10){
		  $("#agent_manager_id").attr('required', true);
          $('#agent_manager_sec').show();
		 }else{
	  	  $('#agent_manager_sec').hide();
		  $("#agent_manager_id").attr('required', false);
	     }
   });


 $(document).on("click", ".shifted_patient", function() {
		  var shifted_patient_id=$(this).attr("id");
		   var shifted_patient_uhid=$(this).attr("data-uhid");
		   var shifted_patient_type=$(this).attr("data-type");
		   if(shifted_patient_id!=''){
			$('#patient_shift_id').val(shifted_patient_id);
            $('#patient_shift_uhid').val(shifted_patient_uhid);
            $('#patient_shifted_to').val(shifted_patient_type);
		   }
		});


$("#create_invoice_link").click(function(){
  setTimeout(function() {
	 $("#create_invoice_link").prop('disabled', true);
	 $("#create_invoice_link").removeAttr('href');
	 $('#create_invoice_link').removeAttr('onclick');
  }, 1500);

});

  $("#nursing_note_vitals").change(function(){
	   var vitalValue = $('#nursing_note_vitals').val();
     if(vitalValue=='PENDING'){
	 $("#vitals_specify").show();
	 $( "#vitals_specify" ).focus();
	 $("#vitals_specify").attr('required', true);
	  $("#nursing_note_vitals").attr('required', false);
	 }else{
	 $("#vitals_specify").hide();
     $("#vitals_specify").attr('required', false);
     $("#nursing_note_vitals").attr('required', true);
	 }
    });

	 $("#nursing_note_therapy").change(function(){
	   var therapyValue = $('#nursing_note_therapy').val();
     if(therapyValue=='PENDING'){
	 $("#therapy_specify").show();
	 $( "#therapy_specify" ).focus();
	 $("#therapy_specify").attr('required', true);
	 $("#nursing_note_therapy").attr('required', false);
	 }else{
	 $("#therapy_specify").hide();
     $("#therapy_specify").attr('required', false);
     $("#nursing_note_therapy").attr('required', true);
	 }
    });

	 $("#nursing_note_medication").change(function(){
	   var medicationValue = $('#nursing_note_medication').val();
     if(medicationValue=='PENDING'){
	 $("#medication_specify").show();
	 $( "#medication_specify" ).focus();
	 $("#medication_specify").attr('required', true);
	 $("#nursing_note_medication").attr('required', false);
	 }else{
	 $("#medication_specify").hide();
     $("#medication_specify").attr('required', false);
     $("#nursing_note_medication").attr('required', true);
	 }
    });

	 $("#nursing_doctor_round").change(function(){
	   var doctorRoundValue = $('#nursing_doctor_round').val();
     if(doctorRoundValue=='PENDING'){
	 $("#doctor_round_specify").show();
	 $( "#doctor_round_specify" ).focus();
	 $("#doctor_round_specify").attr('required', true);
	 $("#nursing_doctor_round").attr('required', false);
	 }else{
	 $("#doctor_round_specify").hide();
     $("#doctor_round_specify").attr('required', false);
     $("#nursing_doctor_round").attr('required', true);
	 }
    });

 $("#patient_diagnosis").change(function(){
	 var diagValue = $('#patient_diagnosis').val();
     if(diagValue=='OTHERS'){
	  $("#diagnosis_other").show();
	  $( "#diagnosis_other" ).focus();
	  $("#diagnosis_other").attr('required', true);
	  $("#patient_diagnosis").attr('required', false);
	 }else{
	  $("#diagnosis_other").hide();
      $("#diagnosis_other").attr('required', false);
      $("#patient_diagnosis").attr('required', true);
	 }
    });

	$("#patient_diagnosis_ipd").change(function(){
	 var diagValue = $('#patient_diagnosis_ipd').val();
     if(diagValue=='OTHERS'){
	  $("#diagnosis_other_ipd").show();
	  $( "#diagnosis_other_ipd" ).focus();
	  $("#diagnosis_other_ipd").attr('required', true);
	  $("#patient_diagnosis_ipd").attr('required', false);
	 }else{
	  $("#diagnosis_other_ipd").hide();
      $("#diagnosis_other_ipd").attr('required', false);
      $("#patient_diagnosis_ipd").attr('required', true);
	 }
    });

   $("#expense_category").change(function(){
		   var valueSelected = this.value;
		   $.ajax({
				url: "<?php echo base_url('admin/ajaxdata/get_expense_subcategory') ?>",
				type: "get",
				dataType: "json",
				data: {expense_category:valueSelected, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
				success: function (response) {
					  if(response){
					      $("#expense_sub_category").html("<option value=''>--Select--</option>");
					      var arraylen = response.length;
						  for( var i = 0; i<arraylen; i++){
						   var id = response[i]['id'];
						   var name = response[i]['category'];
						   $("#expense_sub_category").append("<option value='"+id+"'>"+name+"</option>");
						 }
					  }else{
					   $("#expense_sub_category").html("<option value=''>--Select--</option>");
					  }

				},
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});

         //alert("Value has been changed to: "+$(this).val());
		 //get_doctor
      });

//product barcode applied code
var barcodeArr = new Array();
$('#product_barcode_modal .product_barcode').each(function(index){
	 var total=$('.product_barcode').length;
     var barcodeid = $(this).attr('id');
          $("#"+barcodeid).change(function(){
		   var valueSelected = this.value;
		   var branchId = $('#branch_id').val();
		   var productId = $('#product_id').val();
		   $.ajax({
				url: "<?php echo base_url('admin/ajaxdata/get_medicine_barcode') ?>",
				type: "get",
				dataType: "json",
				data: {branch_id:branchId,product_id:productId,barcode:valueSelected, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
				success: function (response) {
					  if(response>0){
						   $("#status_"+barcodeid).html("Valid Barcode").css('color', '#008000');
						   if(index === total - 1){
						      if(jQuery.inArray(valueSelected, barcodeArr) != -1) {
								$("#status_"+barcodeid).html("Barcode already used above").css('color', '#ff0000');
                                $('#barcodeSubmit').attr("disabled",true);
							  }else{
							   $('#barcodeSubmit').removeAttr("disabled");
							  }
							}
							barcodeArr.push(valueSelected);
					  }else{
					    $("#status_"+barcodeid).html("Invalid Barcode").css('color', '#ff0000');
					  }

				},
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});

      });
   });

   $("#add_order_mdicine").click(function() {
   var qty=$("#order_qty").val();
   var valueMedicine=$("#order_medicine_id").val();
   var addedmedid=$('#added_medicine_id').val();
   if(addedmedid!=valueMedicine){
   if(valueMedicine>0 && qty>0){
   $.ajax({
		url: "<?php echo base_url('admin/ajaxdata/get_medicine_byid') ?>",
		type: "get",
		dataType: "json",
		data: {medicine_id:valueMedicine, "ci_csrf_token" : ""},
		beforeSend: function(){
		$("#preloader").show();
	   },
		success: function (response) {
			  if(response){
			       var medid=response['id'];
				  var medName=response['name'];
				  var medPrice=response['price'];
				  var NewTotal=medPrice*qty;
				 var NewContent = '<div class="row mt-3 bg-light" id="open_free_inner-'+medid+'"><div class="col-md-4 mt-2"><input name="selected_medicine_id[]" type="hidden" id="added_medicine_id" value="'+valueMedicine+'" /><input name="medicine_name[]" type="text" class="form-control" id="medicine_id" value="'+medName+'" disabled></div><div class="col-md-3 mt-2"><input name="selected_qty[]" type="text" class="form-control" id="qty" value="'+qty+'" readonly></div><div class="col-md-3 mt-2"><input name="price[]" type="text" class="form-control" id="price" value="Rs. '+medPrice+' /item" disabled></div><div class="col-md-2 mt-2"><input name="med_price" type="hidden" class="form-control" id="med_price_'+medid+'" value="'+NewTotal+'"><button type="button" title="Remove" id="cust_order_remove" class="'+medid+'"> <i class="fa fa-trash m-1"></i></button></div></div>';
                $("#order_medicine").append(NewContent);
				var last_total=$("#order_total").val();
				var order_total=Number(last_total) + Number(NewTotal);
				$("#order_total").val(order_total);
				$("#payable_amount").val(order_total);
				$("#recieved_amount").val(order_total);
			    $("#orderGrandTotal").html('Total Rs. '+order_total);
               $('#retail_sale_rewiew').show();
			  }
		},
		error: function(jqXHR, textStatus, errorThrown) {
		   console.log(textStatus, errorThrown);
		}
	});
   }else{
	     if(valueMedicine==''){
		    $("#order_medicine_id").focus();
		  }
		 if(qty==''){
		    $("#order_qty").focus();
		 }
   }
   }else{
	   alert('already added');
   }
});

   $("#free_order_medicine_category").change(function(){
		   var valueSelected = this.value;
		    var branchId = $('#branch_id').val();
		   $.ajax({
				url: "<?php echo base_url('admin/ajaxdata/get_category_medicine') ?>",
				type: "get",
				dataType: "json",
				data: {medicine_category:valueSelected,branch_id:branchId, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
				success: function (response) {
					  if(response){
					      $("#free_order_medicine_id").html("<option value=''>--Select--</option>");
					      var arraylen = response.length;
						  for( var i = 0; i<arraylen; i++){
						   var id = response[i]['id'];
						   var name = response[i]['name'];
						   $("#free_order_medicine_id").append("<option value='"+id+"'>"+name+"</option>");
						 }
					  }else{
					   $("#free_order_medicine_id").html("<option value=''>--Select--</option>");
					  }

				},
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});

      });

	  //get medicine quantity on change medicine dropdown
	     $("#free_order_medicine_id").change(function(){
		   var valueSelected = this.value;
		   $.ajax({
				url: "<?php echo base_url('admin/ajaxdata/get_medicine_quantity_byid') ?>",
				type: "get",
				dataType: "json",
				data: {medicine_id:valueSelected, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
				success: function (response) {
					  if(response){
					      $("#free_order_qty2").html("<option value=''>--Select--</option>");
					      var quantity = response.remaining_quantity;
					      if(quantity>10){ qty=20 }else{ qty=quantity; }
						  for( var i = 1; i<=qty; i++){
						   $("#free_order_qty2").append("<option value='"+i+"'>"+i+"</option>");
						 }
					  }else{
					   $("#free_order_qty2").html("<option value=''>--Select--</option>");
					  }

				},
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});

      });

  $("#add_free_retail_order_mdicine").click(function() {
   var qty=$("#free_order_qty2").val();
   var valueMedicine=$("#free_order_medicine_id").val();
   var addedmedid=$('#added_medicine_id').val();
   var itemQty=$('#item_qty').val();
   if(addedmedid!=valueMedicine){
   if(valueMedicine>0 && itemQty>0 && qty>0){
   $.ajax({
		url: "<?php echo base_url('admin/ajaxdata/get_medicine_byid') ?>",
		type: "get",
		dataType: "json",
		data: {medicine_id:valueMedicine, "ci_csrf_token" : ""},
		beforeSend: function(){
		$("#preloader").show();
	   },
		success: function (response) {
			  if(response){
				  var medid=response['id'];
				  var medName=response['name'];
				  var medPrice=response['price'];
				 var NewContent = '<div class="row mt-3 bg-light" id="open_free_inner-'+medid+'"><div class="col-md-4 mt-2"><input name="selected_medicine_id[]" type="hidden" id="added_medicine_id" value="'+valueMedicine+'" /><input name="medicine_name[]" type="text" class="form-control" id="medicine_id" value="'+medName+'" disabled></div><div class="col-md-3 mt-2"><input name="selected_qty[]" type="text" class="form-control" id="qty" value="'+qty+'" readonly></div><div class="col-md-3 mt-2"><input name="item_qty[]" type="text" class="form-control" id="item_qty" value="'+itemQty+'" readonly></div><div class="col-md-2 mt-2"><button type="button" title="Remove" id="customer_order_remove" class="'+medid+'"> <i class="fa fa-trash m-1"></i></button></div></div>';
                $("#free_order_medicine").append(NewContent);
				$('#retail_sale_rewiew').show();
			  }
		},
		error: function(jqXHR, textStatus, errorThrown) {
		   console.log(textStatus, errorThrown);
		}
	});
   }else{
	     if(valueMedicine==''){
		    $("#order_medicine_id").focus();
		  }
		  if(qty==''){
			 $("#free_order_qty2").focus();
		  }
		 if(itemQty==''){
		    $("#item_qty").focus();
		 }
   }
   }else{
	   alert('already added');
   }
});



 $("#open_medicine_id").change(function(){
	var selValue = $('#open_medicine_id option:selected').data('id');
	  $("#open_medicine_qty").html("");
	if(selValue>0){
	   var qtyValue=selValue>20 ? 20 : selValue; 
    for( var i = 1; i<=selValue; i++){
		$("#open_medicine_qty").append("<option value='"+i+"'>"+i+"</option>");
	   }
	 }else{
	  $("#open_medicine_qty").html("<option value=''>--Select--</option>");
	 }
  });

 $("#free_order_medicine_id").change(function() {
   var valueMedicine=$("#free_order_medicine_id").val();
   if(valueMedicine>0){
   $.ajax({
		url: "<?php echo base_url('admin/ajaxdata/get_medicine_byid') ?>",
		type: "get",
		dataType: "json",
		data: {medicine_id:valueMedicine, "ci_csrf_token" : ""},
		beforeSend: function(){
		$("#preloader").show();
	   },
		success: function (response) {
			  if(response){
				  var barcodApplicable=response['barcode_applicable'];
				   $("#free_order_qty").html("");
				   if(barcodApplicable=='Y'){
					 for( var i = 1; i<=1; i++){
						   $("#free_order_qty").html("<option value='"+i+"'>"+i+"</option>");
						 }
				  }else{
					  for( var i = 1; i<=5; i++){
						   $("#free_order_qty").append("<option value='"+i+"'>"+i+"</option>");
						 }
				  }
			  }
		},
		error: function(jqXHR, textStatus, errorThrown) {
		   console.log(textStatus, errorThrown);
		}
	});
   }
});


	   $("#create_order_phone").on('keyup', function() {
		var contactValue = $("#create_order_phone").val();
		if(contactValue.length > 9 && contactValue.length < 11){
		  $.ajax({
				url: "<?php echo base_url('admin/ajaxdata/check_customer_order_exist') ?>",
				type: "get",
				dataType: "json",
				data: {contact_number:contactValue, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
				success: function (response) {
					  if(response){
						 location.href = "<?php echo base_url('clinic/orders/create_order/') ?>"+contactValue;
					  }
		  	  },
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});
			$("#create_order_phone").css('border', '1px solid #dbdbdb');
			$("#phone_error").html("");
	     }else{
		$("#create_order_phone").css('border', '1px solid red');
        $("#phone_error").html("Phone number must be 10 digits");
		 return false;
    	 }
      });
$("#confirm_order").click(function(){
 $('<div id="preloader" class="hiims-loader"></div>').prependTo('body');
});

$("#product_update_barcode_modal .product_update_barcode").change(function(){
   var valueSelected = this.value;
   var branchId = $('#branch_id').val();
   var productId = $('#product_id').val();
	   $.ajax({
			url: "<?php echo base_url('admin/ajaxdata/get_medicine_barcode') ?>",
			type: "get",
			dataType: "json",
			data: {branch_id:branchId,product_id:productId,barcode:valueSelected, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
			success: function (response) {
				  if(response>0){
					  $("#status_barcode").html("Valid Barcode").css('color', '#008000');
					    $('#updBarcodeSubmit').removeAttr("disabled");
					  }else{
						$("#status_barcode").html("Invalid Barcode").css('color', '#ff0000');
						$('#updBarcodeSubmit').attr("disabled",true);
					  }

			},
			error: function(jqXHR, textStatus, errorThrown) {
			   console.log(textStatus, errorThrown);
			}
		});

  });

  $("#updateNewDiscount").change(function(){
   var discountValue = Number(this.value);
   var payablePrice = Number($('#updatePayablePrice').val());
       if(discountValue==payablePrice){
		$("#confirm_update_order").prop('disabled', false);
		$("#extraPaymentDetail").hide();
	   }else if(discountValue > payablePrice){
		if(payablePrice>0){
		  $("#confirm_update_order").prop('disabled', true);
		  alert('Discount value must be less OR equal to total amount');
          $('#updateNewDiscount').val('');
		 }
	   }else{
	    $("#confirm_update_order").prop('disabled', false);
	    $("#extraPaymentDetail").show();
	   }

  });


 $('#service_therapy_category').change(function(){
       var category=$("#service_therapy_category").val();
       var patient_branch_id=$("#patient_branch_id").val();
	   var hidden_patient_type=$("#hidden_patient_type").val();
		  if(category!=''){
		   $.ajax({
				url: "<?php echo base_url('admin/ajaxdata/get_service_by_category') ?>",
				type: "get",
				dataType: "json",
				data: {category:category,branch_id:patient_branch_id, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>", patient_type: `${hidden_patient_type}`},
				success: function (response) {
				if(response){
					  //console.log(response);
					  $("#therapy_id").html("<option value=''>--Select--</option>");
					  var arraylen = response.length;
					  for( var i = 0; i<arraylen; i++){
					   var id = response[i]['id'];
					   var medicine_name = response[i]['name'];
					   $("#therapy_id").append("<option value='"+id+"'>"+medicine_name+"</option>");
					 }
				  }else{
				   $("#therapy_id").html("<option value=''>--Select--</option>");
				  }
		   	    },
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});
		  }

	 });

	 	   //get bed number by room id
	$("#add_member_patient").change(function(){
	  var patient_name = $('#add_member_patient').val();
	  var contact_number = $('#contact_number').val();
		  if(patient_name){
		   $.ajax({
				url: "<?php echo base_url('clinic/ajaxdata/get_patient_member_name') ?>",
				type: "get",
				dataType: "json",
				data: {contact_number:contact_number,patient_name:patient_name, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
				success: function (response) {
					  if(response){
						$("#add_member_error").html("Patient name already added with this number ! You can <a href='../patient/"+response['id']+"'>revisit</a> now").css("color", "red");
                        $('#regSubmit').attr('disabled','disabled');
					  }else{
					    $("#add_member_error").html("");
					    $('#regSubmit').removeAttr('disabled');
					  }
		   	},
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});
		  }

      });

});


  $(".tabs-list li a").click(function(e){
     e.preventDefault();
  });

  $(".tabs-list li").click(function(){
     var tabid = $(this).find("a").attr("href");
     $(".tabs-list li,.tabs div.tab").removeClass("active");   // removing active class from tab

     $(".tab").hide();   // hiding open tab
     $(tabid).show();    // show tab
     $(this).addClass("active"); //  adding active class to clicked tab

  });


   $("#copyAddress").change(function(){
	    var valueSelected = this.value;
         if ($(this).is(':checked')){
			var address=$('#address').val();
			var city=$('#city').val();
			var state=$('#state').val();
			$('#family_address').val(address);
			$('#family_city').val(city);
			$('#family_state').val(state);
		  }
		  else{
			$('#family_address, #family_city, #family_state').val('');
		  }
 });
   $("#copyContact").change(function(){
	    var valueSelected = this.value;
         if ($(this).is(':checked')){
			var contactNumber=$('#register_contact_number').val();
			$('#whatsapp_no').val(contactNumber);
		  }
		  else{
			$('#whatsapp_no').val('');
		  }
 });


  $("#registration_type  input[type=radio]").change(function(){
	   var valueSelected = this.value;
	     if (valueSelected=='ipd' || valueSelected=='day_care'){
		  $("#date_app, #time_slot").attr('required', false);
          $("#pre_booking_package_id, #start_date, #end_date").attr('required', true);
	      $('#appointmentDateTime').hide();
		  $('#preBookingPackage').show();
		 }else{
		  $('#appointmentDateTime').show();
		   $('#preBookingPackage').hide();
	      $("#pre_booking_package_id, #start_date, #end_date").attr('required', false);
		 }
 });

$("#field_user").change(function(){
	var referralValue = $('#field_user').val();
	if(referralValue!='1'){
		$("#section_manager_id").show();
		$('#section_manager_id').attr('required', true);
		}else{
		$("#section_manager_id").hide();
		$('#section_manager_id').attr('required', false);
		}
});

 function patientReportExportDateChange(id,report){
	  var valueSelected = $("#"+id).val();
	     if (valueSelected=='date_range'){
		  $("#report_start_date"+report).attr('required', true);
		   $("#report_end_date"+report).attr('required', true);
          $("#report_date_range"+report).show();
		 }else{
	  	  $("#report_date_range"+report).hide();
		  $("#report_start_date"+report).attr('required', false);
          $("#report_end_date"+report).attr('required', false);
	     }

 }

 function patientReportClick(id)
	{
	 var report = $('#'+id).attr('src');

     $("#modal_patient_report").attr("src", report);
	 //$('<p>'+report+'</p>').appendTo('#modal_patient_report');
	}
    function patientProgressClick(id)
	{
	 var report = $('#'+id).attr('src');
	 console.log(report+"reportdsfsdfsfdsfd");
	 $("#modal_patient_progress").attr("src", report);
	}
	function confirmModalClick(id)
	{
	 var url = $('#'+id).attr('href');
     var text=$('#'+id).attr("data-text");
	 $("#modal_text").text(text);
	 $("#modal_shift").attr("href", url);
	}

	function patientMedicineConfirm(id)
	{
	 $('#patient_medicine_id').val(id);
	}

 function patientOpenFreeMedicineConfirm(id)
	{
	 $('#patient_open_medicine_id').val(id);
	}

	function patientAllMedicineConfirm()
	{
	   if (!$('input[name=med_status_change]:checked').length > 0) {
        alert("Check Medicine atleast one");
	    $('#allMedicineConfirmModal').modal("hide");
        return false;
       }else{
		  var medicineID = [];
		 $('#allMedicineConfirmModal').modal('show');
		 $.each(jQuery("input[name='med_status_change']:checked"), function() {
		  medicineID.push(jQuery(this).val());
		});
		$('#patient_all_medicine_id').val(medicineID);
	   }

	}

 function toggleIcon(e) {
    $(e.target)
        .prev('.panel-heading')
        .find(".more-less")
        .toggleClass('fa-plus fa-minus');
}
$('.panel-group').on('hidden.bs.collapse', toggleIcon);
$('.panel-group').on('shown.bs.collapse', toggleIcon);


 function patientDocunemtClick(id)
  {
	 var document = $('#'+id).attr('src');
     $("#modal_patient_document").attr("src", document);
  }

 function patientTherapyClick(id)
  {
	 $("#cpmpleted_therapy_id").val(id);
  }

function clickPatientShiftedModal(id){
	    var shifted_patient_id=$('#'+id).attr("data-id");
		var shifted_patient_type=$('#'+id).attr("data-type");
		if(shifted_patient_id!=''){
		  $('#patient_shift_id').val(shifted_patient_id);
          $('#patient_shifted_to').val(shifted_patient_type);
		 }
}

function AllCleaningBedsConfirm()
{
	   if (!$('input[name=bed_status_change]:checked').length > 0) {
        alert("Check atleast one Bed");
	    $('#AllCleaningBedsConfirm').modal("hide");
        return false;
       }else{
		  var bedsID = [];
		 $('#AllCleaningBedsConfirm').modal('show');
		 $.each(jQuery("input[name='bed_status_change']:checked"), function() {
		  bedsID.push(jQuery(this).val());
		});
		$('#bed_cleaning_id').val(bedsID);
	   }
	}

 //get bed number by room id
function roomImageClick(imgid){
	        var roomId = $('#'+imgid).attr("data-id");
		   var imagePath = $('#'+imgid).attr("data-path");
		  if(imagePath){
		   $.ajax({
				url: "<?php echo base_url('admin/ajaxdata/delete_room_image') ?>",
				type: "get",
				dataType: "json",
				data: {room_id:roomId,image_path:imagePath, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
				success: function (response) {
					  if(response){
						  $("#form_"+imgid).hide();
					  }

				},
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});
		  }

   }

	 $("#search_panel_id").change(function() {
			 this.form.submit();
		 });


 $("#diagnose_category").change(function(){
			var valueSelected = this.value;
			$.ajax({
			 url: "<?php echo base_url('admin/ajaxdata/get_diagnosis_subcategory') ?>",
			 type: "get",
			 dataType: "json",
			 data: {diagnose_category:valueSelected, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
			 success: function (response) {
					 if(response){
							 $("#sub_diagnosis").html("<option value=''>--Select--</option>");
							 var arraylen = response.length;
						 for( var i = 0; i<arraylen; i++){
							var id = response[i]['id'];
							var name = response[i]['name'];
							$("#sub_diagnosis").append("<option value='"+id+"'>"+name+"</option>");
						}
					 }else{
						$("#sub_diagnosis").html("<option value=''>--Select--</option>");
					 }

			 },
			 error: function(jqXHR, textStatus, errorThrown) {
					console.log(textStatus, errorThrown);
			 }
		 });

				//alert("Value has been changed to: "+$(this).val());
		//get_doctor
});

  $("#registration_type  input[type=radio]").change(function(){
	   var valueSelected = this.value;
	     if (valueSelected=='ipd' || valueSelected=='day_care'){
		  $("#date_app, #time_slot").attr('required', false);
          $("#pre_booking_package_id, #start_date, #end_date").attr('required', true);
	      $('#appointmentDateTime').hide();
		  $('#preBookingPackage').show();
		  $('#preBookingAmount').show();
		 }else{
		  $('#appointmentDateTime').show();
		  $('#preBookingPackage').hide();
		  $('#preBookingAmount').hide();
	      $("#pre_booking_package_id, #start_date, #end_date").attr('required', false);
		 }
 });
 
  $(document).on('click', '.medicineDropDown', function(){
			let type = $(this).attr('iswallet');
			if( type == '1' ){
				$('.isWalletYes').parent('td').show();
				$('.isWalletNo').parent('td').hide();
				$('.isWalletYes').select2();
				$('.hidden_form').attr('type-medicine', 'isWalletYes');
			}else{
				$('.isWalletYes').parent('td').hide();
				$('.isWalletNo').parent('td').show();
				$('.isWalletNo').select2();
				$('.hidden_form').attr('type-medicine', 'isWalletNo');
			}
			$(".Medicine_total").hide();
			$("#add_order_medicine").show();
			$('.hidden_form').toggle("slide");
			$('.open_free_medicine_hidden_form').hide();
		})

		// $(document).on("change", ".medicineListingDropDown", function(){
		// 	let selValue = $(this).children('option:selected').data('id');
		// 	$(this).closest('.hidden_form').find("#paid_medicine_qty").html("");
		// 	if(selValue>0){
		// 		var qtyValue=selValue>15 ? 15 : selValue; 
		// 		for( var i = 1; i<=qtyValue; i++){
		// 			$(this).closest('.hidden_form').find("#paid_medicine_qty").append("<option value='"+i+"'>"+i+"</option>");			
		// 		}
		// 	}else{
		// 		$(this).closest('.hidden_form').find("#paid_medicine_qty").show_hidden_form("<option value=''>--Select--</option>");
		// 	}
		// });

     //websocket function call New
           $(document).on("change", ".medicineListingDropDown", function () {
            var branchID = $("#medBranchId").val();
            let productID = $(this).find('option:selected').data('product-id');
            let $row = $(this).closest('.hidden_form');
            let $qtyDropdown = $row.find("#paid_medicine_qty");
            $qtyDropdown.prop('disabled', true).html("<option value=''>Loading...</option>");
            let isResolved = false;
            function populateQtyDropdown(quantity) {
                if (isResolved) return; 
                isResolved = true;
                $qtyDropdown.prop('disabled', false);
                if (quantity > 0) {
                    $qtyDropdown.html("<option value=''>--Select--</option>");
                    var qtyValue = quantity > 100 ? 100 : quantity;
                    for (var i = 1; i <= qtyValue; i++) {
                        $qtyDropdown.append("<option value='" + i + "'>" + i + "</option>");
                    }
                } else {
                    $qtyDropdown.html("<option value=''>Out of Stock</option>");
                }
            }
              
            //function call from warehousesocketapi.js
                getProductQuantity(productID, branchID, function (response) { 
                if (response) {
                    clearTimeout(wsTimeout);
                    populateQtyDropdown(response.quantity);
                    return;
                }else{
                    if (isResolved) return;
                    // function call from warehousesocketapi.js
                    getProductQuantityAPI(productID, branchID, function (response) {
                        if (response) {  
                            clearTimeout(wsTimeout);
                            populateQtyDropdown(response.quantity);
                            return;
                        }else{
                            if (!isResolved) {
                                isResolved = true;
                                $qtyDropdown.prop('disabled', false)
                                            .html("<option value=''>Unavailable</option>");
                            }
                        }
                    });
                }
            });

            const wsTimeout = setTimeout(() => {
             if(isResolved) return;
                getProductQuantityAPI(productID, branchID, function (response) {
                    if (response) {
                        populateQtyDropdown(response.quantity);
                    } else {
                        if (!isResolved) {
                            isResolved = true;
                            $qtyDropdown.prop('disabled', false)
                                        .html("<option value=''>Unavailable</option>");
                        }
                    }
                });
            }, 4000);
        });

		$(document).on('click', '.add_order_product', function(){
			let closestForm = $(this).closest('.hidden_form');
			let whichType = closestForm.attr('type-medicine');

			var qty=  $(closestForm).find("#paid_medicine_qty").val();
			var valueMedicine  = $(closestForm).find(`.${whichType}`).children('option:selected').val();
			var addedmedid     = $(closestForm).find('#added_medicine_id_'+valueMedicine).val();
			var doctorID       = $(closestForm).find("#sel_doctor_id").val();
			var dosage         = $(closestForm).find("#dosage").val();
			var frequency      = $(closestForm).find("#frequency").val();
			var days           = $(closestForm).find("#days").val();
			var remark         = $(closestForm).find("#remark").val();
			var savedMed       = $(closestForm).find("#saved_med_id_"+valueMedicine).val();

			if(addedmedid!=valueMedicine && savedMed!=valueMedicine){
				if(valueMedicine>0 && qty>0 && days>0){
					$.ajax({
							url: "<?php echo base_url('clinic/ajaxdata/add_clinic_pharmacist_medicine') ?>",
							type: "get",
							dataType: "json",
							data: {medicine_id:valueMedicine,doctor_id:doctorID, "ci_csrf_token" : ""},
							beforeSend: function(){
							$("#preloader").show();
						},
							success: function (response) {
								console.log(response, 'response');
							if(response){
								var medid=response['medicine']['id'];
								var medName=response['medicine']['name'];
								var medPrice=response['medicine']['price'];
								var NewTotal=medPrice*qty;
								var doctorID=response['doctor']['id'];
								var doctorName=response['doctor']['name'];
								var NewContent = '<div class="row mt-2 bg-light" id="open_free_inner-'+medid+'"><div class="col-md-2 mt-2"><input name="selected_medicine_id[]" type="hidden" id="added_medicine_id_'+medid+'" value="'+valueMedicine+'" /><input name="medicine_name[]" type="text" class="form-control" id="medicine_id" value="'+medName+'" disabled></div><div class="col-md-1 mt-2"><input name="qty['+medid+']" type="text" class="form-control" id="medqty" value="'+qty+'" readonly/></div><div class="col-md-2 mt-2"><input name="doctor_id['+medid+']" type="hidden" value="'+doctorID+'" /><input name="doctor_name['+medid+']" type="text" class="form-control" id="medqty" value="'+doctorName+'" readonly /></div><div class="col-md-1 mt-2"><input name="dosage['+medid+']" type="text" class="form-control" id="dosage" value="'+dosage+'" readonly /></div><div class="col-md-1 mt-2"><input name="frequency['+medid+']" type="text" class="form-control" id="frequency" value="'+frequency+'" readonly /></div><div class="col-md-1 mt-2"><input name="days['+medid+']" type="text" class="form-control" id="days" value="'+days+'" readonly /></div><div class="col-md-2 mt-2"><input name="price[]" type="text" class="form-control" id="price" value="Rs. '+medPrice+' /item" disabled> <input name="remark['+medid+']" type="hidden" class="form-control" id="remark" value="'+remark+'" /></div><div class="col-md-2 mt-2"><input name="med_price" type="hidden" class="form-control" id="med_price_'+medid+'" value="'+NewTotal+'"><button type="button" title="Remove" id="cust_order_remove" class="'+medid+'"> <i class="fa fa-trash m-1"></i></button></div></div>';

								$("#order_medicine").append(NewContent);

							}
							},
							error: function(jqXHR, textStatus, errorThrown) {
							console.log(textStatus, errorThrown);
							}
						});
				}else{
					if(valueMedicine==''){
						$(closestForm).find("#paid_medicine_id").focus();
					}
					if(qty==''){
						$(closestForm).find("#paid_medicine_qty").focus();
					}
					if(days==''){
						$(closestForm).find("#days").focus();
					}
				}
			}else{
				alert('already added');
			}
		});

	$(document).on('click', 'input[name="confirmOrder"]', async function(e){
		e.preventDefault(); 
		let isRequired = false;
		let current = $(this);
		let table = $(this).closest('table');
		table.find('.required').each(function(index, value) {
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
		table.find('input, select').css({ border: '1px solid #ced4da' });
		let paymentMethod = table.find('.payment_method').val();
		var layout_id = $(this).attr('data-layout');
		if(layout_id == 'product_medicine'){
			// check medicine stock before confirm
			const stockOk = await checkMedicine();
			if (!stockOk) {
				return;
			}

			confirmBill({
				current: this,
				layout_id: layout_id,
				formId: '#medicineForm',
				payment_method:  paymentMethod,
			});
		}else if(layout_id == 'non_product_medicine'){
			// check medicine stock before confirm
			const stockOk = await checkMedicine();
			if (!stockOk) {
				return;
			}

			confirmBill({
				current: this,
				layout_id: layout_id,
				formId: '#nonmedicineForm',
				payment_method:  paymentMethod
			});
		}else if(layout_id == 'patientServices'){
			confirmBill({
				current: this,
				layout_id: layout_id,
				formId: '#medicineForm',
				payment_method:  paymentMethod
			});
		}else if(layout_id == 'serviceFormClinic'){
			confirmBill({
				current: this,
				layout_id: layout_id,
				formId: '#serviceFormClinic',
				payment_method:  paymentMethod
			});
		}
	});

	function confirmBill(parameter) {
		let discountVal = 0;
		let discount = $(parameter.formId).closest('table').find('.discountApply');
		let jsHealthPoints = $(parameter.formId).closest('table').find('.jsHealthDeduction').text().trim() || 0;

		if (discount.length > 0) {
			$.each(discount, function(index, element) {
				let value = parseFloat($(element).text().trim());
				if (!isNaN(value)) {
					discountVal += value;
				}
			});
		}
		let sendData = encodeURIComponent(JSON.stringify({
			layout_id: parameter.layout_id,
			formId: parameter.formId,
			patient_id: '<?= segment(4) ?>', // make sure PHP is parsing this
			discount: discountVal,
			payment_method: parameter.payment_method,
			jsHealthPoints: jsHealthPoints,
			serveFrom: window.location.href
		}));
		serverModal({
			id: sendData,
			url: 'admin/appointment/billConfirm'
		})
		
	}

	function serverModal(param){
		let {url, id} = param;
		$.ajax({
			url:`<?= base_url('/') ?>${url}`,
			method: 'GET',
			data: { id: id },
			error: (error) => console.log( error ),
			success: (html) => {
			$('#bootstrapPopup').html(html);
			$('#bootstrapPopup').modal({
				backdrop: 'static',
				keyboard: false
			});
			}

		})
	}
	//get_tpa_therapy_by_category
	$('#therapy_tpa_category').change(function(){
			var category=$("#therapy_tpa_category").val();
			var patient_branch_id=$("#patient_branch_id").val();
		  if(category!=''){
		   $.ajax({
				url: "<?php echo base_url('clinic/ajaxdata/get_therapy_by_category') ?>",
				type: "get",
				dataType: "json",
				data: {category:category,branch_id:patient_branch_id, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
				success: function (response) {
				if(response){
					  //console.log(response);
					  $("#therapy_tpa_id").html("<option value=''>--Select--</option>");
					  var arraylen = response.length;
					  for( var i = 0; i<arraylen; i++){
					   var id = response[i]['id'];
					   //var medicine_name = response[i]['medicine_name'];
					   var medicine_name = response[i]['medicine_name']+" ("+response[i]['price']+")";
					   $("#therapy_tpa_id").append("<option value='"+id+"'>"+medicine_name+"</option>");
					 }
				  }else{
				   $("#therapy_tpa_id").html("<option value=''>--Select--</option>");
				  }
		   	    },
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});
		  }

	 });
	 $(document).on("click", ".serviceMedicinePatientDiscount", function() {
		  var patient_id=$(this).attr("id");
		  var disType=$(this).attr("data-type");
		  var disFrom=$(this).attr("data-from");
		  $('#patient_medicine_discount_id').val(patient_id);
		  $('#patient_medicine_discount_type').val(disType);
		  $('#medicine_discount_from').val(disFrom);
          if(disType=='product'){
          	var TotalPrice = $('#productTotal').text();
	      }else{
			var TotalPrice = $('#serviceTotal').text();
		  }
          $('#medicine_total_amount').val(TotalPrice);
		});
		function patientInvoiceAllMedicineConfirm()
	{
	   if (!$('input[name=med_status_change]:checked').length > 0) {
        alert("Check Medicine atleast one");
	    $('#allMedicineInoviceConfirmModal').modal("hide");
        return false;
       }else{
		  var medicineID = [];
		 $('#allMedicineInoviceConfirmModal').modal('show');
		 $.each(jQuery("input[name='med_status_change']:checked"), function() {
		  medicineID.push(jQuery(this).val());
		});
		$('#patient_all_medicine_id').val(medicineID);
	   }

	}
	
	const $swal = (icon, message) => {
		Swal.fire({
			toast: true,
			position: "top",
			icon: icon,
			title: message,
			showConfirmButton: false,
			timer: 3000,
			timerProgressBar: true
		});
	};

	function validateJsHealthCard(event){
		let number = event.value;
		if(number.length == 12){
			$.ajax({
				url: `<?= base_url('/arogya/validateJsHealthCard') ?>`,
				method: 'GET',
				data: {healthcard: number},
				error: (error) => console.log(error),
				success: (data) => {	
					let response  = JSON.parse(data)
					$('#jshealth_card_no_error').text('');
					if(!response.success){
						$swal('error', response.message)
						$('#jshealth_card_no_error').text(response.message);
						return true;
					}else{
						$swal('success', response.message)
						return true;
					}
				}
			})
		}
	}

	function validateDiscountCard(event){
		let number = event.value;
		event.removeAttribute('name');
		if(number.length == 12){
			let token = event.getAttribute('data-ptoken');
			$.ajax({
				url: `<?= base_url('/arogya/validateDiscountCard') ?>`,
				method: 'GET',
				data: {healthcard: number, token: token },
				error: (error) => console.log(error),
				success: (data) => {	
					let response  = JSON.parse(data)
					$('#jshealth_card_no_error').text('');
					if(!response.success){
						$swal('error', response.message)
						$('#jshealth_card_no_error').text(response.message);
						return true;
					}else{
						event.setAttribute('name', 'jshealth_card_no');
						$swal('success', response.message)
						return true;
					}
				}
			})
		}
	}

	function checkIsPatientLoyal(event){
		let number = event.value;
		let register_contact_number = $('#register_contact_number').val();
		$('input[name=referral_uhid]').remove();
		$('select[name=referral_name]').children().remove();
		if(number.length == 10){
			if(register_contact_number == number ){
				Swal.fire({
					icon: "error",
					title: "Oops...",
					text: `You are using the same mobile number for registration and referral. Please enter a different number.`,
				});
				$('#referral_mobile').val('');
				return false;	
			}
			$.ajax({
				url: "<?= base_url('arogya/checkIsPatientLoyal') ?>",
				method: "GET",
				data: {number: number},
				beforeSend: function() {
					$('body').append(`<div class="modal fade" id="loaderPopup" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
							<div class="modal-dialog modal-sm modal-dialog-centered">
								<div class="modal-content">
								<div class="modal-body text-center">
									<div><i class="fa fa-circle-o-notch fa-spin fa-2x"></i></div>
									<div>Loading</div>
								</div>
								</div>
							</div>
						</div>`);
						$('#loaderPopup').modal('show');
				},
				success: function (response) {
					let data = JSON.parse(response);
					if(!data.success){
						$('#referral_name').html(`<option value=''>--Refferl Name--</option>`);
						Swal.fire({
							icon: "error",
							title: "Oops...",
							text: `${data.message}`,
						});
						$('#referral_mobile').val('');
						return false;	
					}
					if(data.patient){	
						let option = "";
						$.each(data.patient, function(index, value){
							option += `<option value='${value.patient}' data-uhid='${value.uhid}'>${value.patient}</option>`;
						});
						$('#referral_name').html(option);
						$('#referral_name').closest('div').append(`<input type='hidden' value='${data.patient[0].uhid}' name='referral_uhid' />`)
					}
				},
				complete: function(){
					$('#loaderPopup').modal('hide');
					$('#loaderPopup').on('hidden.bs.modal', function () {
						$(this).remove();
					});
				}
			});
		}
	}
 
</script>
