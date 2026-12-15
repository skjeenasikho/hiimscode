<h5 class="font-20 mb-1">Pre Booking</h5>
<?php 
//echo "<pre>";
//print_r($leadData);
?>
<?php if($leadData['patient_status']=='inactive' || $leadData['patient_status']==''){ ?>
 <div class="form-group"> 
      <div class="panel-group mb-50" id="accordion" role="tablist" aria-multiselectable="true">
        <div class="panel panel-default">
            <div class="panel-heading" role="tab" id="headingOne">
               <h4 class="panel-title">
                 <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                   <i class="more-less fa fa-plus"></i>Last Visit Details
				 </a>
                </h4>
            </div>
            <div id="collapseOne" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
             <div class="panel-body">
			 <div class="form-group"> 
			   <?php 
		       $this->CI->load->model('Appointment_model'); 
               $revPatientArr = $this->CI->Appointment_model->get_last_appointment($leadData['id']);			   
			   $this->CI->load->model('Patient_model'); 
               $patientVisitArr = $this->CI->Patient_model->get_patient_visit_detail($leadData['id']); 
			   if(!empty($revPatientArr)){
			   ?>
			   <table class="table table-striped table-bordered">
				<tr>
				<th>Doctor</th>
				<th>Appointment Date</th>
				<th>Time</th>
                <th>Diagnosis</th>				
				</tr>
				<?php 
				  foreach($revPatientArr as $c){ ?>
				<tr>
				<td><?php
				   $this->CI->load->model('Doctor_model');
				   $dataArr = $this->CI->Doctor_model->get_doctor($c['doctor_id']);
				   echo $dataArr['name'];?>
			    </td>
			    <td><?php echo date("d-m-Y", strtotime($c['date_app'])); ?></td>
			    <td><?php echo $c['time_slot']; ?></td>
				 <td><?php echo $c['diagnosis']; ?></td>
			   </tr>
				  <?php } ?>
			   </table>
			   <?php }elseif(!empty($patientVisitArr)){
				 ?>
			   <table class="table table-striped table-bordered">
				<tr>
				<th>Doctor</th>
				<th>Type</th>
				<th>Date</th>
				</tr>
				<?php 
				  foreach($patientVisitArr as $c){ ?>
				<tr>
				<td><?php
				   $this->CI->load->model('Doctor_model');
				   $dataArr = $this->CI->Doctor_model->get_doctor($c['doctor_id']);
				   echo $dataArr['name'];?>
			    </td>
				 <td><?php echo strtoupper($c['type']); ?></td>
			    <td><?php echo date("d-m-Y", strtotime($c['created_at'])); ?></td>
			   </tr>
				  <?php } ?>
			   </table>   
			   <?php }else{  echo "No record found";  } ?>
			 </div>
            </div>
          </div>
	     </div>
        </div>
      </div>

<?php }else{
	echo "Patient Active in ".strtoupper($leadData['patient_admit_type']);
	 ?>
	 <a href="<?php echo site_url('team/patient/details/'.$leadData['patient_id']); ?>" id="revisit_patient" target="_blank" class="btn btn-info">CLICK HERE</a>
	 <?php 	
   }
 if($leadData['patient_status']=='inactive' || $leadData['patient_status']==''){ 
?>
<!--Form to save data-->
<?php $branchId=$this->session->userdata('login_branch');  ?>
<?php echo form_open_multipart('team/prebooking/lead',array("class"=>"form-horizontal")); ?>
 <input type="hidden" name="patient_id" value="<?php echo $leadData['id']; ?>" class="form-control" id="patient_id"> 
 <input type="hidden" name="uhid" value="<?php echo $leadData['uhid']; ?>" class="form-control" id="uhi"> 
<div class="card">
   <div class="card-body">  
	  <div class="form-group"> 
           <div class="row">	
           <div class="col-md-3"> 
		   <label for="contact_number" class="control-label">Contact Number <span class="text-danger">*</span></label> 
		   <input type="number" name="contact_number" value="<?php echo ($this->input->post('contact_number') ? $this->input->post('contact_number') : $leadData['contact_number']); ?>" class="form-control" id="register_contact_number" required> 
		   <span class="error_input" id="phone_error"></span>
		   </div>
		    <div class="col-md-3"> 
		    <label for="email_address" class="control-label">Email Address</label> 			
           <input type="email" name="email_address" value="<?php echo ($this->input->post('email_address') ? $this->input->post('email_address') : $leadData['email_address']); ?>" class="form-control" id="email_address">        
		   </div>
		   <div class="col-md-6"> 
           <div class="row">
		    <div class="col-md-6"> 			 
		   <label for="Branch" class="control-label">Branch <span class="text-danger">*</span></label> 
          <?php 
             $this->CI->load->model('Branch_model'); 
             $dataArr = $this->CI->Branch_model->get_all_branch(); 
          ?> 
          <select name="branch_id"  id="branch_id"  class="form-control" required> 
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
			<label for="Doctor" class="control-label">Doctor <span class="text-danger">*</span></label> 
			  <?php 
				 $this->CI->load->model('Doctor_model');
                 if($branchId==0){				 
				 $dataArr = $this->CI->Doctor_model->get_active_doctor_list(); 
				 }else{
				 $dataArr = $this->CI->Doctor_model->get_branch_doctors($branchId); 	 
				 }
			  ?> 
			  <select name="doctor_id"  id="doctor_id"  class="form-control" required> 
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
		  <div class="col-md-12">
           <input type="text" name="patient" value="<?php echo ($this->input->post('patient') ? $this->input->post('patient') : $leadData['patient']); ?>" class="form-control" id="patient" required> 
           </div>
		   </div>
		   </div>
		   <div class="col-md-6"> 
		   <label for="parent_name" class="control-label">Father's/Husband's Name <span class="text-danger">*</span></label> 
		   <input type="text" name="parent_name" value="<?php echo ($this->input->post('parent_name') ? $this->input->post('parent_name') : $leadData['parent_name']); ?>" class="form-control" id="parent_name" required> 
		   </div>
		   </div> 
           </div>
		     <div class="form-group"> 
             <div class="row">	
            <div class="col-md-3"> 
		    <label for="gender" class="control-label">Gender <span class="text-danger">*</span></label> 			
            <select name="gender"  id="gender"  class="form-control" required> 
			<option value="">--Select--</option>
            <option value="Male" <?php if($leadData['gender']=='Male') echo "selected"; ?>>Male</option> 
            <option value="Female" <?php if($leadData['gender']=='Female') echo "selected"; ?>>Female</option> 
		  </select>
		   </div>			 
           <div class="col-md-3"> 
		    <label for="patient_age" class="control-label">Age <span class="text-danger">*</span></label> 			
           <input type="text" name="patient_age" value="<?php echo ($this->input->post('patient_age') ? $this->input->post('patient_age') : $leadData['age']); ?>" class="form-control" id="patient_age" required>        
		   </div>
		   <div class="col-md-3"> 
		    <label for="pin_code" class="control-label">Pin Code <span class="text-danger">*</span></label> 			
           <input type="text" name="pin_code" value="<?php echo ($this->input->post('pin_code') ? $this->input->post('pin_code') : $leadData['pin_code']); ?>" class="form-control" id="pin_code" required>        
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
				 <option value="<?=$stateArr[$i]['name']?>" data-id="<?=$stateArr[$i]['id']?>"  <?php if($stateArr[$i]['name']==$leadData['state']) echo "selected"; ?>><?=$stateArr[$i]['name']?></option> 
				<?php 
				 } 
				?> 
			  </select> 		
		   </div>	
            <div class="col-md-3"> 
		   <label for="city" class="control-label">City <span class="text-danger">*</span></label> 
		   <select name="city"  id="patient_city"  class="form-control" required> 
				 <option value="<?=$leadData['city']?>"><?=$leadData['city']?></option> 
			  </select>		  
		   </div>
	    <div class="col-md-3"> 
		   <label for="tehsil" class="control-label">Tehsil <span class="text-danger">*</span></label> 
		   <select name="tehsil"  id="patient_tehsil"  class="form-control" required> 
				<option value="<?=$leadData['tehsil']?>"><?=$leadData['tehsil']?></option> 
			  </select>		   
		   </div>
	     <div class="col-md-3"> 
		   <label for="area" class="control-label">Area <span class="text-danger">*</span></label> 
		   <select name="area"  id="patient_area"  class="form-control" required> 
				<?php $areaArr = $this->CI->Registration_model->get_area_by_pincode($leadData['pin_code']); ?>
				<option value="">--Select--</option> 
				<?php for($i=0;$i<count($areaArr);$i++) 
				    {  
				 ?> 
				 <option value="<?=$areaArr[$i]['id']?>" data-id="<?=$areaArr[$i]['name']?>" <?php if($leadData['area_id']==$areaArr[$i]['id']) echo "selected"; ?>><?=$areaArr[$i]['name']?></option> 
				<?php } ?> 
			  </select>		 
		   </div>		           		 
		   </div> 
           </div>
           
         <div class="form-group"> 
		  <div class="row">	
		   <div class="col-md-3"> 
		    <label for="address" class="control-label">Address <span class="text-danger">*</span></label> 			
           <input type="text" name="address" value="<?php echo ($this->input->post('address') ? $this->input->post('address') : $leadData['address']); ?>" class="form-control" id="address" required>        
		   </div>		  
		    <div class="col-md-3"> 
            <label for="marital_status" class="control-label">Marital Status <span class="text-danger">*</span></label>       
			 <select name="marital_status"  id="marital_status"  class="form-control" required> 
				<option value="">--Select--</option>
				<option value="Single" <?php if($leadData['marital_status']=='Single') echo "selected";  ?>>Single</option> 
				<option value="Married" <?php if($leadData['marital_status']=='Married') echo "selected";  ?>>Married</option> 
				<option value="Other" <?php if($leadData['marital_status']=='Other') echo "selected";  ?>>Other</option> 
			  </select>
         </div> 
		 <div class="col-md-6">
			 <div class="form-group"> 
           <label for="Remarks" class="control-label">Addiction</label> 
		    <div class="form_checkbox"> <?php $addiction=unserialize($leadData['addiction']); ?>
            <input name="addiction[]" id="ad_Checkbox1" class="ads_Checkbox" type="checkbox" value="Alcohol" <?php if(in_array('Alcohol',$addiction)) echo 'checked'; ?>> Alcohol
			<input name="addiction[]" id="ad_Checkbox2" class="ads_Checkbox" type="checkbox" value="Smoking" <?php if(in_array('Smoking',$addiction)) echo 'checked'; ?>> Smoking
			<input name="addiction[]" id="ad_Checkbox3" class="ads_Checkbox" type="checkbox" value="Tobacco" <?php if(in_array('Tobacco',$addiction)) echo 'checked'; ?>> Tobacco
			<input name="addiction[]" id="ad_Checkbox4" class="ads_Checkbox" type="checkbox" value="Drugs" <?php if(in_array('Drugs',$addiction)) echo 'checked'; ?>> Drugs
			<input name="addiction[]" id="ad_Checkbox5" class="ads_Checkbox" type="checkbox" value="Other" <?php if(in_array('Other',$addiction)) echo 'checked'; ?>> Other
			</div>
          </div>
		  </div>		 
		 
		   </div> 
           </div>	
		    <div class="form-group mt-3"> 	    	  
		   <div class="form-group"> 
		    <div class="row">	
		     <div class="col-md-3"> 
		    <label for="patient_diagnosis" class="control-label">Diagnosis <span class="text-danger">*</span></label> 
           <?php 
               $this->CI->load->model('Diagnosis_model'); 
               $diagnosisArr = $this->CI->Diagnosis_model->get_diagnosis_list();
            ?>	
               <select name="patient_diagnosis"  id="patient_diagnosis"  class="form-control" required> 
				<option value="">--Select--</option> 
				<?php 
				 for($i=0;$i<count($diagnosisArr);$i++) 
				 {  
				?> 
				 <option value="<?=$diagnosisArr[$i]['name']?>"><?=$diagnosisArr[$i]['name']?></option> 
				<?php 
				 } 
				?> 
			  </select> 
			   <input type="text" name="diagnosis_other"  id="diagnosis_other" value="" class="form-control my-2" placeholder="Diagnosis" style="display:none;"> 
		   </div>
		   <div class="col-md-9"> 
          <label for="Remarks" class="control-label">Remarks</label> 
           <textarea name="remarks" class="form-control" id="remarks"><?php echo ($this->input->post('remarks') ? $this->input->post('remarks') : ''); ?></textarea> 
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
                 <input type="text" name="date_app"  id="date_app"  value="<?php echo ($this->input->post('date_app') ? $this->input->post('date_app') : ''); ?>" class="form-control-static datepicker" autocomplete="off" required> 
                </div>
			 </div>
			</div> 
            <div class="col-md-4">
          <label for="time_slot" class="control-label">Time Slot <span class="text-danger">*</span></label>       
           <input type="text" name="time_slot" value="<?php echo ($this->input->post('time_slot') ? $this->input->post('time_slot') : ''); ?>" class="form-control" id="time_slot" required> 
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
		 <div class="form-group" id="preBookingAmount" > 
		  <div class="row mt-5">	
			<div class="col-md-2">
             <label for="price" class="control-label">Amount<span class="text-danger">*</span></label>       
             <input type="text" name="price" value="" class="form-control" id="price" required> 
            </div> 
           
		</div>
       </div>     	   

   </div>
</div>
<div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success">Save</button>
    </div>
</div>
<?php echo form_close(); ?>
 <?php } ?>
<!--End of Form to save data//-->	
<!--JQuery-->
<script>	
$(".datepicker" ).datepicker({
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
</script>  			