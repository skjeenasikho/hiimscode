<script>
  //search exist patient by contact number
   $("#lead_contact_number").on('keyup', function() {
	var contactValue = $("#lead_contact_number").val();
	if(contactValue.length > 9 && contactValue.length < 11){
	  $.ajax({
			url: "<?php echo base_url('request/ajaxdata/check_clinic_lead_exist') ?>",
			type: "get",
			dataType: "json",
			data: {contact_number:contactValue, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
			success: function (response) {
				  if(response){
            var currentDate = new Date().toISOString().slice(0, 10); // Get current date in 'YYYY-MM-DD' format
            var contactCreatedAt = response['created_at']; //"2023-08-29"; // Assuming the created_at date is stored in an HTML element with ID 'contactNumberData_created_at'
            contactCreatedAt = contactCreatedAt.split(' ')[0];
            var date1 = new Date(contactCreatedAt);
            var date2 = new Date(currentDate);

            var diff = date2.getTime() - date1.getTime();
            var days = Math.floor(diff / (1000 * 60 * 60 * 24));
            // alert(days);
            if(days <= 90) {
                $("#lead_contact_number").css('border', '1px solid red');
                $("#phone_error").html("Request is already added with this mobile number! Please try with different number");
                $('#leadSubmit').attr('disabled','disabled');
            } else {
                $('#leadSubmit').removeAttr('disabled');
            }
				  }else{
					$('#leadSubmit').removeAttr('disabled');
				  }
		  },
			error: function(jqXHR, textStatus, errorThrown) {
			   console.log(textStatus, errorThrown);
			}
		});
		$("#lead_contact_number").css('border', '1px solid #dbdbdb');
		$("#phone_error").html("");
	 }else{
	$("#lead_contact_number").css('border', '1px solid red');
	$("#phone_error").html("Phone number must be 10 digits");
	 return false;
	 }
  });

$("#appointment_state_name").change(function(){
	   var valueSelected = this.value;
	   $.ajax({
			url: "<?php echo base_url('request/ajaxdata/get_state_clinic_branch') ?>",
			type: "get",
			dataType: "json",
			data: {state_name:valueSelected, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
			success: function (response) {
				  if(response){
					  $("#clinic_branch_id").html("<option value=''>--Select--</option>");
					  var arraylen = response.length;
					  for( var i = 0; i<arraylen; i++){
					   var id = response[i]['id'];
					   var name = response[i]['name'];
					   $("#clinic_branch_id").append("<option value='"+id+"'>"+name+"</option>");
					 }
				  }else{
				   $("#clinic_branch_id").html("<option value=''>--Select--</option>");
				  }

			},
			error: function(jqXHR, textStatus, errorThrown) {
			   console.log(textStatus, errorThrown);
			}
		});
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
$(document).ready(function(){
     $("#health_card_type").change(function(){
	   var valueSelected = this.value;
	     if (valueSelected!='NORMAL'){
		  if(valueSelected!=''){
            if (valueSelected=='DGHS'){
             $('#health_card_subtype').show();
			 $('#health_card_number').hide();
		     $("#health_card_subtype").attr('required', false);
			 $("#health_card_number").attr('required', false);
		   }else{
		     $("#health_card_subtype").attr('required', true);
	         $("#health_card_number").attr('required', true);
	         $('#health_card_subtype').show();
			 $('#health_card_number').show();
		   }
		  }
		 }else{
		    $('#health_card_subtype').hide();
		    $('#health_card_number').hide();
		    $("#health_card_subtype").attr('required', false);
		    $("#health_card_number").attr('required', false);
	     }
   });
});
</script>
