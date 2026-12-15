<h5 class="font-20 mb-1">Pre Booking</h5>
<!--Form to save data-->
<?php $branchId=$this->session->userdata('login_branch');  ?>
<?php echo form_open_multipart('team/prebooking/index',array("class"=>"form-horizontal")); ?>
<div class="card">
   <div class="card-body">
	  <div class="form-group">
           <div class="row">
           <div class="col-md-3">
		   <label for="contact_number" class="control-label">Contact Number <span class="text-danger">*</span></label>
		   <input type="number" name="contact_number" value="<?php echo ($this->input->post('contact_number') ? $this->input->post('contact_number') : ''); ?>" class="form-control" id="pre_booking_contact_number" required>
		   <span class="error_input" id="phone_error"></span>
		   </div>
		    <div class="col-md-3">
		    <label for="email_address" class="control-label">Email Address</label>
           <input type="email" name="email_address" value="<?php echo ($this->input->post('email_address') ? $this->input->post('email_address') : ''); ?>" class="form-control" id="email_address">
		   </div>
		   <div class="col-md-6">
           <div class="row">
		    <div class="col-md-6">
		   <label for="Branch" class="control-label">Branch <span class="text-danger">*</span></label>
          <?php
             $this->CI =& get_instance();
             $this->CI->load->database();
             $this->CI->load->model('Branch_model');
             $dataArr = $this->CI->Branch_model->get_all_branch();
          ?>
          <select name="branch_id"  id="branch_id"  class="form-control select_branch_search" required>
            <option value="">--Select--</option>
            <?php
             for($i=0;$i<count($dataArr);$i++)
             {
            ?>
            <option value="<?=$dataArr[$i]['id']?>" <?php if($branchId==$dataArr[$i]['id']){ echo "selected";} ?>><?=$dataArr[$i]['name']?></option>
            <?php
             }
            ?>
          </select>
           </div>

		    <div class="col-md-6">
			<label for="Doctor" class="control-label">Doctor <span class="text-danger"></span></label>
			  <?php
				 $this->CI->load->model('Doctor_model');
                 if($branchId==0){
				 $dataArr = $this->CI->Doctor_model->get_active_doctor_list();
				 }else{
				 $dataArr = $this->CI->Doctor_model->get_branch_doctors($branchId);
				 }
			  ?>
			  <select name="doctor_id"  id="doctor_id"  class="form-control">
				<option value="">--Select--</option>
				<?php
				 for($i=0;$i<count($dataArr);$i++)
				 {
				?>
				<option value="<?=$dataArr[$i]['id']?>" <?php if($this->input->post('doctor_id')==$dataArr[$i]['id']){ echo "selected";} ?>><?=$dataArr[$i]['name']?></option>
				<?php
				 }
				?>
			  </select>
			 </div>
			  </div>
			  </div>
		   </div>
        </div>

           <div class="form-group">
             <div class="row">
           <div class="col-md-6">
		    <label for="Patient" class="control-label">Patient Name <span class="text-danger">*</span></label>
			 <div class="row">
			 <div class="col-md-3">
		   <select name="prefix"  id="prefix"  class="form-control" required>
            <option value="Mr">Mr</option>
            <option value="Mrs">Mrs</option>
			<option value="Ms">Ms.</option>
			<option value="Master">Master</option>
			<option value="Baby">Baby</option>
          </select>
		  </div>
		  <div class="col-md-9">
           <input type="text" name="patient" value="<?php echo ($this->input->post('patient') ? $this->input->post('patient') : ''); ?>" class="form-control" id="patient" required>
           </div>
		   </div>
		   </div>
		   <div class="col-md-6">
		   <label for="parent_name" class="control-label">Father's/Husband's Name <span class="text-danger"></span></label>
		   <input type="text" name="parent_name" value="<?php echo ($this->input->post('parent_name') ? $this->input->post('parent_name') : ''); ?>" class="form-control" id="parent_name">
		   </div>
		   </div>
           </div>
		     <div class="form-group">
             <div class="row">
            <div class="col-md-3">
		    <label for="gender" class="control-label">Gender <span class="text-danger">*</span></label>
            <select name="gender"  id="gender"  class="form-control" required>
			<option value="">--Select--</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
		  </select>
		   </div>
           <div class="col-md-3">
		    <label for="patient_age" class="control-label">Age <span class="text-danger">*</span></label>
           <input type="text" name="patient_age" value="<?php echo ($this->input->post('patient_age') ? $this->input->post('patient_age') : ''); ?>" class="form-control" id="patient_age" required>
		   </div>
		   <div class="col-md-3">
		    <label for="pin_code" class="control-label">Pin Code <span class="text-danger">*</span></label>
           <input type="text" name="pin_code" value="<?php echo ($this->input->post('pin_code') ? $this->input->post('pin_code') : ''); ?>" class="form-control" id="pin_code" required>
		   </div>
		   <div class="col-md-3">
		    <label for="country" class="control-label">Country <span class="text-danger">*</span></label>
             <?php
               $this->CI->load->model('Registration_model');
               $countryArr = $this->CI->Registration_model->get_all_country();
              ?>
               <select name="country"  id="patient_country"  class="form-control" required>
				<option value="">--Select--</option>
				<?php
				 for($i=0;$i<count($countryArr);$i++)
				 {
				?>
				 <option value="<?=$countryArr[$i]['country']?>" data-id="<?=$countryArr[$i]['id']?>" <?php if($countryArr[$i]['country']=='India'){ echo "selected";} ?>><?=$countryArr[$i]['country']?></option>
				<?php
				 }
				?>
			  </select>
		   </div>
		   </div>
           </div>
		    <div class="form-group">
             <div class="row">
			  <div class="col-md-3" id="patient_state_section">
		      <label for="state" class="control-label">State <span class="text-danger">*</span></label>
		      <?php
               $stateArr = $this->CI->Registration_model->get_all_india_states();
               ?>
               <select name="state"  id="patient_state"  class="form-control" required>
				<option value="">--Select--</option>
				<?php
				 for($i=0;$i<count($stateArr);$i++)
				 {
				?>
				 <option value="<?=$stateArr[$i]['name']?>" data-id="<?=$stateArr[$i]['id']?>"><?=$stateArr[$i]['name']?></option>
				<?php
				 }
				?>
			  </select>
		   </div>
            <div class="col-md-3">
		   <label for="city" class="control-label">City <span class="text-danger">*</span></label>
		   <select name="city"  id="patient_city"  class="form-control" required>
				<option value="">--Select--</option>
			  </select>
		   </div>
	    <div class="col-md-3">
		   <label for="tehsil" class="control-label">Tehsil <span class="text-danger">*</span></label>
		   <select name="tehsil"  id="patient_tehsil"  class="form-control" required>
				<option value="">--Select--</option>
			  </select>
		   </div>
	     <div class="col-md-3">
		   <label for="area" class="control-label">Area <span class="text-danger"></span></label>
		   <select name="area"  id="patient_area"  class="form-control">
				<option value="">--Select--</option>
			  </select>
		   </div>
		   </div>
           </div>

         <div class="form-group">
		  <div class="row">
		   <div class="col-md-3">
		    <label for="address" class="control-label">Address <span class="text-danger">*</span></label>
           <input type="text" name="address" value="<?php echo ($this->input->post('address') ? $this->input->post('address') : ''); ?>" class="form-control" id="address" required>
		   </div>
		    <div class="col-md-3">
            <label for="marital_status" class="control-label">Marital Status <span class="text-danger">*</span></label>
			 <select name="marital_status"  id="marital_status"  class="form-control" required>
				<option value="">--Select--</option>
				<option value="Single">Single</option>
				<option value="Married">Married</option>
				<option value="Other">Other</option>
			  </select>
         </div>
		 <div class="col-md-6">
			 <div class="form-group">
           <label for="Remarks" class="control-label">Addiction</label>
		    <div class="form_checkbox">
            <input name="addiction[]" id="ad_Checkbox1" class="ads_Checkbox" type="checkbox" value="Alcohol" /> Alcohol
			<input name="addiction[]" id="ad_Checkbox2" class="ads_Checkbox" type="checkbox" value="Smoking" /> Smoking
			<input name="addiction[]" id="ad_Checkbox3" class="ads_Checkbox" type="checkbox" value="Tobacco" /> Tobacco
			<input name="addiction[]" id="ad_Checkbox4" class="ads_Checkbox" type="checkbox" value="Drugs" /> Drugs
			<input name="addiction[]" id="ad_Checkbox5" class="ads_Checkbox" type="checkbox" value="Other" /> Other
			</div>
          </div>
		  </div>

		   </div>
           </div>
		    <div class="form-group mt-3">
		     <div class="row">
			<div class="col-md-3">
		    <div class="form-group">
          <label for="referral" class="control-label">Referral &nbsp; &nbsp;</label>
           <input name="referral" id="referral" type="radio" value="yes" /> Yes &nbsp;
		   <input name="referral" id="referral" type="radio" value="no" /> No
		   </div>
		   </div>
		   <div class="col-md-3" id="referral_section_doctor" style="display:none;">
		     <div class="form-group">
			  <?php
				 $this->CI->load->model('Doctor_model');
            	 $drDataArr = $this->CI->Doctor_model->get_all_doctor_list();
			  ?>
			  <select name="referral_doctor_id"  id="referral_doctor_id"  class="form-control">
				<option value="">--Select Referral Doctor--</option>
				<?php
				 for($i=0;$i<count($drDataArr);$i++)
				 {
				?>
				<option value="<?=$drDataArr[$i]['id']?>"><?=$drDataArr[$i]['name']?></option>
				<?php
				 }
				?>
				<option value="other">Other</option>
			  </select>
			 </div>
			 </div>
			  <div class="col-md-3" id="referral_section_other" style="display:none;">
			     <input type="text" name="referral_name" value="" class="form-control" id="referral_name" placeholder="Referral Name" />
			 </div>
			 <div class="col-md-3" id="referral_section_other2" style="display:none;">
			   <input type="text" name="referral_mobile" value="" class="form-control" id="referral_mobile" placeholder="Referral Mobile" />
		     </div>
          </div>
		    <div class="form-group">
			  <div class="row">
		       <div class="col-md-3">
				 <label for="patient_type" class="control-label">Patient Type</label>
				 <select name="patient_type"  id="patient_type"  class="form-control">
					<option value="NORMAL">NORMAL</option>
					<option value="CGHS">CGHS</option>
					<option value="DGHS">DGHS</option>
					<option value="CAPF">CAPF</option>
					<option value="RGHS">RGHS</option>
					<option value="Punjab Govt Employees">Punjab Govt Employees</option>
					<option value="Himachal Govt Employees">Himachal Govt Employees</option>
					<option value="TPA">TPA</option>
				  </select>
			   </div>
			    <div class="col-md-6" id="section_patient_type" style="display:none;">
				 <div class="row">
			   <div class="col-md-6">
				 <label for="patient_sub_type" class="control-label">Patient Sub Type</label>
				 <select name="patient_sub_type"  id="patient_sub_type"  class="form-control">
					<option value="">--Select--</option>
					<option value="IN Service">IN Service</option>
					<option value="Pensioner">Pensioner</option>
					<option value="Autonomous">Autonomous</option>
				  </select>
			  </div>
			  <div class="col-md-6">
				 <label for="benificiary_id" class="control-label">Benificiary ID</label>
				  <input type="text" name="benificiary_id" value="" class="form-control" id="benificiary_id" />
			  </div>

			</div>
			</div>
             <div class="col-md-6" id="section_patient_insurance" style="display:none;">
				 <div class="row">
			   <div class="col-md-6">
				 <label for="insurance_company" class="control-label">Insurance Company</label>
                <input type="text" name="insurance_company" value="" class="form-control" id="insurance_company" />

			  </div>
			  <div class="col-md-6">
				 <label for="ayush_covered" class="control-label">Ayush Covered</label>
				 <select name="ayush_covered"  id="ayush_covered"  class="form-control">
					<option value="">--Select--</option>
					<option value="Yes">Yes</option>
					<option value="No">No</option>
				  </select>
			  </div>

			</div>
			</div>
            </div>
		  </div>
      <div class="form-group">
         <div class="row">
           <div class="col-md-3">
           <label for="patient_diagnosis" class="control-label">Diagnosis <span class="text-danger">*</span></label>

        <?php
              $this->CI->load->model('Diagnosis_model');
              $categoryArr = $this->CI->Diagnosis_model->get_parent_diagnosis_list();
        // print_r($categoryArr);
           ?>
       <select name="diagnosis"  id="diagnose_category"  class="form-control" required>
             <option value="">--Select--</option>
             <?php
              for($i=0;$i<count($categoryArr);$i++)
              {
             ?>
             <option value="<?=$categoryArr[$i]['id']?>" <?php if($expense['name']==$categoryArr[$i]['id']){ echo "selected";} ?>><?=$categoryArr[$i]['name']?></option>
             <?php
              }
             ?>
           </select>
         </div>
           <div class="col-md-3">
            <label for="Category" class="col-md-8 control-label">Sub Diagnosis <span class="text-danger"></span></label>
           <!-- <div class="col-md-6"> -->
       <select name="sub_diagnosis"  id="sub_diagnosis"  class="form-control select_search">
             <option value="">--Select--</option>
           </select>
            <!-- </div> -->
            </div>
        </div>
        </div>
		   <div class="form-group">
		    <div class="row">
		   <div class="col-md-3">
          <label for="Remarks" class="control-label">Remarks</label>
           <textarea name="remarks" class="form-control" id="remarks"><?php echo ($this->input->post('remarks') ? $this->input->post('remarks') : ''); ?></textarea>
          </div>

          <div class="col-md-3">
          <label for="insurance_company" class="control-label">GST Number</label>
               <input type="text" name="gst_number" value="" class="form-control" id="gst_number" pattern="^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$">
          </div>
		  </div>
		  </div>
			<div class="form-group">
			 <div class="row" id="registration_type">
				<div class="col-md-1">
				  <input type="radio" id="type" name="type" value="opd" checked>
				  <label for="opd">OPD</label>
			   </div>
				 <div class="col-md-1">
				  <input type="radio" id="type" name="type" value="ipd">
				  <label for="ipd">IPD</label>
			  </div>
			  </div>
		</div>
		<div class="form-group" id="appointmentDateTime">
		  <div class="row">
			 <div class="col-md-4">
			  <div class="row">
              <div class="col-md-12">
			    <label for="date_app" class="control-label">Appointment Date <span class="text-danger">*</span></label>
			   </div>
			  <div class="col-md-12">
                 <input type="text" name="date_app"  id="date_app"  value="<?php echo ($this->input->post('date_app') ? $this->input->post('date_app') : date('Y-m-d')); ?>" class="form-control-static datepicker" autocomplete="off" required readonly>
                </div>
			 </div>
			</div>
            <div class="col-md-4">
          <label for="time_slot" class="control-label">Time Slot <span class="text-danger">*</span></label>
           <input type="time" name="time_slot" value="<?php echo ($this->input->post('time_slot') ? $this->input->post('time_slot') : date('H:i:s')); ?>" class="form-control" id="time_slot" required>
            </div>
		</div>
       </div>

	   <div class="form-group" id="preBookingPackage" style="display:none;">
		  <div class="row">
			 <div class="col-md-3">
			  <div class="row">
              <div class="col-md-12">
			    <label for="date_app" class="control-label">Select Package<span class="text-danger">*</span></label>
			   </div>
			  <div class="col-md-12">
                  <select name="package_id"  id="pre_booking_package_id"  class="form-control">
					<option value="">--Select--</option>
					<?php
					 if($branchId>0){
					  $this->CI->load->model('Package_model');
					  $branchPkgArr = $this->CI->Package_model->get_branch_package($branchId);
					  for($i=0;$i<count($branchPkgArr);$i++)
					  {
					  ?>
					  <option value="<?=$branchPkgArr[$i]['id']?>"><?=ucfirst($branchPkgArr[$i]['package'])?></option>
					  <?php
					  }
					  }
					 ?>
				  </select>
                </div>
			 </div>
			</div>
            <div class="col-md-3 mt-4">
             <label for="start_date" class="control-label">Start Date</label>
             <input type="text" name="start_date" value="" class="form-control-static pre_datepicker" autocomplete="off" id="start_date">
            </div>
			<div class="col-md-3 mt-4">
             <label for="end_date" class="control-label">End Date</label>
             <input type="text" name="end_date" value=""  class="form-control-static pre_end_datepicker" autocomplete="off" id="end_date">
            </div>
			<div class="col-md-2 mt-4">
             <div class="per_day_amount" id="pre_package_perday_amount" data="Per Day Amount Rs.0000"></div>
            </div>
		</div>
		</div>
		 <div class="form-group" id="preBookingAmount" style="display:none;">
		  <div class="row mt-5">
			<div class="col-md-2">
             <label for="price" class="control-label">Amount<span class="text-danger"></span></label>
             <input type="text" name="price" value="" class="form-control" id="price" >
            </div>
            <div class="col-md-2">
             <label for="package_day" class="control-label">Payment Mode</label>
              <select name="payment_mode"  id="appointment_payment_mode"  class="form-control">
				<option value="">--Select--</option>
				 <option value="online">Online</option>
				 <option value="offline">Offline(Cash)</option>
			  </select>
            </div>
			<div class="col-md-2">
             <label for="package_day" class="control-label">Payment Method</label>
              <select name="payment_method"  id="payment_method"  class="form-control">
				<option value="">--Select--</option>
				<option value="Paytm">Paytm</option>
				<option value="Google Pay">Google Pay</option>
				<option value="Phone Pay">Phone Pay</option>
				<option value="Netbanking">Netbanking </option>
				<option value="Bank Transfer">Bank Transfer</option>
				<option value="Debit cards">Debit cards</option>
				<option value="Credit Cards">Credit Cards</option>
                <option value="Other">Other</option>
			  </select>
            </div>
			<div class="col-md-2">
             <label for="package_day" class="control-label">Transation ID</label>
             <input type="text" name="transaction_id"  id="transaction_id"  value="" class="form-control">
            </div>
		</div>
       </div>



   </div>
</div>
<div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success" id="pre_registatrion_submit">Save</button>
    </div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->
<?php include('pre_booking_exist_patient_confirm_modal.php'); ?>
<?php include('pre_booking_exist_order_detail.php'); ?>
<!--JQuery-->
<script>
$('.select_search').select2();
$('.select_branch_search').select2();

	$( ".datepicker" ).datepicker({
	dateFormat: "yy-mm-dd",
	changeYear: true,
	changeMonth: true,
	minDate: 0,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
});

 	$(".pre_datepicker" ).datepicker({
	dateFormat: "yy-mm-dd",
	changeYear: true,
	changeMonth: true,
	minDate: 0,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
    onSelect: function(startDate, inst)
		 {
		  var endDate=$(".pre_end_datepicker").val();
		  if(new Date(startDate) > new Date(endDate))
			{
	        alert("Start Date must be less then end date");
		    $(".pre_datepicker").val('');
		   }
	    }
});

$(".pre_end_datepicker" ).datepicker({
	dateFormat: "yy-mm-dd",
	changeYear: true,
	changeMonth: true,
	minDate: 0,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
    onSelect: function(endDate, inst)
	 {
	 var startDate=$(".pre_datepicker").val();
	  if(new Date(endDate) < new Date(startDate))
		{
	     alert("End Date must be greater then start date");
		 $(".pre_end_datepicker").val('');
		}
	 }
});

	  //search exist patient by contact number

	   $("#pre_booking_contact_number").on('keyup', function() {
		var contactValue = $("#pre_booking_contact_number").val();
		if(contactValue.length > 9 && contactValue.length < 11){
		  $.ajax({
				url: "<?php echo base_url('admin/ajaxdata/check_pre_bboking_patient_exist') ?>",
				type: "get",
				dataType: "json",
				data: {contact_number:contactValue, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
				success: function (response) {
				      if(response){
				          var pid = response['pid'];
						  var name = response['patient'];
						  var branch_name = response['branch_name'];
						  var created_at = response['created_at']; 
				         $("#existRegistration table").append("<tr><td>"+pid+"</td><td>"+name+"</td><td>"+branch_name+"</td><td>"+created_at+"</td></tr>"); 
						 $('#preBookingPatientConfirmModal').modal('show');
						 $('#pre_registatrion_submit').attr('disabled','disabled');
					  }else{
					      $.ajax({
                				url: "<?php echo base_url('team/ajaxdata/check_kansoft_order_history_byphone') ?>",
                				type: "get",
                				dataType: "json",
                				data: {contact_number:contactValue, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
                				success: function (response) {
        				           if(response){
        				            var lastItem = response.reverse()[0];
        				              $('#patient').val(lastItem.customeR_NAME);
        				              $('#pin_code').val(lastItem.pincode);
        				              $('#patient_state').append('<option value="' + lastItem.state + '" selected>' + lastItem.state + '</option>');
        				              $('#patient_city').append('<option value="' + lastItem.district + '" selected>' + lastItem.district + '</option>');
        				              $('#patient_tehsil').append('<option value="' + lastItem.tehsil + '" selected>' + lastItem.tehsil + '</option>');
        				              $('#address').val(lastItem.customeR_ADDRESS);
        				             $.each(response, function(index, value) {
        				              //console.log(index+','+value['enquiry_No']);      
        				              $("#existOrderDetail table").append("<tr><td>"+value['enquiry_No']+"</td><td>"+value['orderNumber']+"</td><td>"+value['dispositioN_NAME']+"</td><td>"+value['cC_Name']+"</td><td>"+value['agent_remark']+"</td><td>"+value['aV_REMARK']+"</td><td>"+value['customeR_NAME']+"</td><td>"+value['district']+"</td><td>"+value['pincode']+"</td><td>"+value['orderPrice']+"</td><td>"+value['scheme_Name']+"</td><td>"+value['dealer_code']+"</td><td>"+value['schemeCode']+"</td><td>"+value['orderStatus']+"</td><td>"+value['orderDate']+"</td></tr>");
                                     });
                                     $('#preBookingPatientOrderConfirmModal').modal('show');
                			       }
    					 	  	  }
                    			});
					  }
					  
		  	  },
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});
			$("#pre_booking_contact_number").css('border', '1px solid #dbdbdb');
			$("#phone_error").html("");
	     }else{
		$("#pre_booking_contact_number").css('border', '1px solid red');
        $("#phone_error").html("Phone number must be 10 digits");
		 return false;
    	 }
      });
      
    $("#branch_id").change(function(){
       var valueSelected = this.value;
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
      
      });  
</script>
 			