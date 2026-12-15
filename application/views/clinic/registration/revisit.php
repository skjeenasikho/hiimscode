<?php 
$branchId=$this->session->userdata('login_branch'); 
$patientBranchID='';

?>
<h5 class="font-20 mb-1">Registration</h5>
<div class="padding_10 float_right">
<?php if($patient['address']!='' && $patient['area_id']!='' && $patient['doctor_id']!=''){ ?>
<?php if($patient['patient_status']=='inactive' || $patient['patient_status']==''){ ?>
<a href="#" id="revisit_appointment" class="btn btn-info">Add Appointment</a>
<?php if($opdPatient['patient_opd_status']=='active'){ echo 'Patient Active in OPD'; 
if($branchId==$opdPatient['app_branch_id']){ 
$patientBranchID=$opdPatient['app_branch_id'];
echo '<a href="'.site_url('admin/appointment/details/'.$opdPatient['id']).'">Check Detail</a>'; }
}else{ 
if($branchId==$patient['pt_branch_id']){ 
$patientBranchID=$patient['pt_branch_id'];
?> 
<!--a href="#" id="revisit_patient" data="ipd" class="btn btn-info">Add to IPD</a-->
<!--a href="#" id="revisit_daycare" data="day_care" class="btn btn-info">Add to Daycare</a-->
<?php } } ?>
<?php }else{
	echo "Patient Active in ".strtoupper($patient['patient_admit_type']);
	if($branchId==$patient['pt_branch_id']){ ?> 
	 <a href="<?php echo site_url('clinic/patient/details/'.$patient['patient_id']); ?>" id="revisit_patient" target="_blank" class="btn btn-info">CLICK HERE</a>
	 <?php
    }
   }
}else{
echo '<span class="text-danger">Please update patient petails to add the appointment</span>';
}	
?>
</div>
<div class="clearfix"></div>
<!--Form to save New Appointment data-->
<div class="hidden_revisit_appointment_form" style="display:none;">
<?php echo form_open_multipart('clinic/registration/add_revisit_appointment/'.$patient['id'],array("class"=>"form-horizontal")); ?>
<input type="hidden" name="branch_id" value="<?php echo $branchId; ?>" class="form-control" id="branch_id">
<div class="card">
 <div class="card-body">  
 <div class="row">		
  <div class="col-md-6"> 
      <h5 class="font-20 mt-15 mb-1">Add Appointment</h5>   
        <div class="form-group"> 
           <label for="doctor_id" class="col-md-8 control-label">Doctor</label> 
          <div class="col-md-10"> 
			  <?php 
			    $this->CI->load->model('Doctor_model');
				$doctorArr = $this->CI->Doctor_model->get_branch_doctors($branchId); 	 
			  ?> 
			  <select name="doctor_id"  id="doctor_id"  class="form-control" required> 
				<option value="">--Select--</option> 
				<?php 
				 for($i=0;$i<count($doctorArr);$i++) 
				 {  
				?> 
				<option value="<?=$doctorArr[$i]['id']?>" <?php if($patient['doctor_id']==$doctorArr[$i]['id']){ echo "selected";} ?>><?=$doctorArr[$i]['name']?></option> 
				<?php 
				 } 
				?> 
			  </select> 		 
         </div> 
           </div>
		  <div class="form-group"> 
		  <?php if($patient['patient_type']=='NORMAL' || $patient['branch_id']==270 ){ ?>
		    		<div id="sec_consultancy_fee">

			  			<label for="consultancy_id" class="col-md-8 control-label">Doctor Consultancy Fee</label> 
			  <?php 
			  $this->CI->load->model('Therapy_model');
			  $constArray=$this->CI->Therapy_model->get_all_consultancy_services()
			  ?>
			  <div class="col-md-10">
			   <select name="consultancy_id"  id="consultancy_id" class="form-control">
				<option value="">--Select--</option> 
				<?php 
				 for($i=0;$i<count($constArray);$i++) 
				 {  
				?> 
				<option value="<?=$constArray[$i]['id']?>" <?php if($this->input->post('consultancy_id')==$constArray[$i]['id']){ echo "selected";} ?>><?=$constArray[$i]['name']?></option> 
				<?php 
				 } 
				?> 
			  </select> 
			  </div>
			  </div>
		  <?php }else{ ?>
			  <div id="sec_doctor_fee">
			   <div class="col-md-3">  
			  <label for="Doctor" class="col-md-8 control-label">Doctor Consultancy Fee</label>
              <div class="col-md-10">			  
			  <input type="text" name="doctor_fee" value="0" class="form-control" id="doctor_fee"> 
			  </div>
			 </div>
			 </div>
		  <?php } ?>
          </div>
		  

		  	<div class="form-group">
				<?php healthCardInput($this, 'revisit', $patient) ?>
          	</div>


         <div class="form-group"> 
			    <label for="date_app" class="col-md-8 control-label">Appointment Date</label> 
				 <div class="col-md-10" id="appointmentDateTime"> 
			     <input type="text" name="date_app"  id="date_app"  value="" class="form-control-static datepicker" autocomplete="off" required> 
				 </div>
		    </div>	
	      <div class="form-group"> 
           <label for="time_slot" class="col-md-8 control-label">Time Slot</label> 
           <div class="col-md-10">		   
           <input type="time" name="time_slot" value="" class="form-control" id="time_slot" required> 
		   </div>
           </div>

		   	<?php if($patient['branch_id']==270){ ?>
            	<div class="form-group">
           			<label for="time_slot" class="col-md-8 control-label">Patient Panel <span class="text-danger">*</span></label>
           			<div class="col-md-10">
						<?php
							$this->CI->load->model('Branch_model');
							$panelArr = $this->CI->Branch_model->get_all_panel();
						?>
						<select name="patient_type"  id="patient_type" class="form-control patient_type" required>
							<option value="">--Select--</option>
							<?php for($i=0;$i<count($panelArr);$i++){	?>
								<option value="<?=$panelArr[$i]['name']?>"><?=$panelArr[$i]['name']?></option>
					<?php }	?>
						</select>
		   			</div>
           </div>
           <?php } ?>
		   
       </div>
      <div class="col-md-6 mt-20">
	   <div class="form-group mt-20"> 
           <label for="doctor_fee" class="col-md-8 control-label mt-1">Blood Pressure<span class="text-danger">*</span></label> 
          <div class="col-md-10"> 
          <input type="text" name="blood_pressure" value="" class="form-control" id="blood_pressure" placeholder="SYS-DIA" required />        
         </div> 
           </div>
        <div class="form-group "> 
           <label for="entry_fee" class="col-md-8 control-label">Sugar Level<span class="text-danger">*</span></label> 
          <div class="col-md-10"> 
          <input type="text" name="sugar_level" value="" class="form-control" id="sugar_level" required /> 
         </div> 
          </div>
		   <div class="form-group"> 
           <label for="doctor_fee" class="col-md-8 control-label">Temperature<span class="text-danger">*</span></label> 
          <div class="col-md-10"> 
           <input type="text" name="temperature" value="" class="form-control" id="temperature" required /> 
         </div> 
           </div>
		 <div class="form-group"> 
              <label for="patient_diagnosis" class="col-md-8 control-label">Diagnosis<span class="text-danger">*</span></label>
            <div class="col-md-10">			  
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
				 <option value="<?=$diagnosisArr[$i]['id']?>"><?=$diagnosisArr[$i]['name']?></option> 
				<?php 
				 } 
				?> 
			  </select> 
			   <input type="text" name="diagnosis_other"  id="diagnosis_other" value="" class="form-control my-2" placeholder="Diagnosis" style="display:none;"> 
              </div>
         </div>		 
       <div class="form-group"> 
          <label for="remark" class="col-md-8 control-label">Remark</label> 
          <div class="col-md-10 mt-1"> 
           <textarea name="remark" class="form-control" id="remark" rows="5"></textarea> 
          </div> 
           </div>
		   
     </div>
   </div>
 </div>
<div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
      <button type="submit" id="appointment_revisit" class="btn btn-success">Save</button>
    </div>
</div>
</div>

<?php echo form_close(); ?>
<!--End of Form to save data//-->	
</div>
<!--Form to save New Appointment data-->
<div class="hidden_revisit_patient_form" style="display:none;">
<?php echo form_open_multipart('clinic/registration/add_revisit_patient/'.$patient['id'],array("class"=>"form-horizontal")); ?>
<input type="hidden" name="patient_type" value="" class="form-control" id="patient_type">
<input type="hidden" name="branch_id" value="<?php echo $branchId; ?>" class="form-control" id="branch_id">
<div class="card">
 <div class="card-body">  
 <div class="row">		
  <div class="col-md-6"> 
      <h5 class="font-20 mt-15 mb-1">Add Patient</h5>   
        <div class="form-group"> 
           <label for="doctor_id" class="col-md-8 control-label">Doctor</label> 
          <div class="col-md-10"> 
			  <?php 
			    $this->CI->load->model('Doctor_model');
				$doctorArr = $this->CI->Doctor_model->get_branch_doctors($branchId); 	 
			  ?> 
			  <select name="doctor_id"  id="doctor_id"  class="form-control" required> 
				<option value="">--Select--</option> 
				<?php 
				 for($i=0;$i<count($doctorArr);$i++) 
				 {  
				?> 
				<option value="<?=$doctorArr[$i]['id']?>" <?php if($patient['doctor_id']==$doctorArr[$i]['id']){ echo "selected";} ?>><?=$doctorArr[$i]['name']?></option> 
				<?php 
				 } 
				?> 
			  </select> 		 
         </div> 
           </div>
		  
          <div class="form-group "> 
           <label for="entry_fee" class="col-md-8 control-label">Entery Fee</label> 
           <div class="col-md-10"> 
           <input type="text" name="entry_fee" value="" class="form-control" id="entry_fee">
           </div> 
          </div>
           <div class="form-group"> 
              <label for="patient_diagnosis" class="col-md-8 control-label">Diagnosis <span class="text-danger">*</span></label>
            <div class="col-md-10">			  
           <?php 
               $this->CI->load->model('Diagnosis_model'); 
               $diagnosisArr = $this->CI->Diagnosis_model->get_diagnosis_list();
            ?>	
               <select name="patient_diagnosis"  id="patient_diagnosis_ipd"  class="form-control" required> 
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
			   <input type="text" name="diagnosis_other"  id="diagnosis_other_ipd" value="" class="form-control my-2" placeholder="Diagnosis" style="display:none;"> 
              </div>
         </div>	
	   
		   
       </div>
      <div class="col-md-6 mt-20">
	   <div class="form-group mt-20"> 
          <label for="remark" class="col-md-8 control-label">Remark</label> 
          <div class="col-md-10 mt-1"> 
           <textarea name="remark" class="form-control" id="remark" rows="5"></textarea> 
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
</div>

<?php echo form_close(); ?>
<!--End of Form to save data//-->	
</div>  

<!--Form to save data-->
<?php echo form_open_multipart('clinic/registration/revisit_update/'.$patient['id'],array("class"=>"form-horizontal")); ?>
<div class="card">
   <div class="card-body"> 
    <!-- last visit details  -->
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
               $revPatientArr = $this->CI->Appointment_model->get_last_appointment($patient['id']);			   
			   $this->CI->load->model('Patient_model'); 
               $patientVisitArr = $this->CI->Patient_model->get_patient_visit_detail($patient['id']); 
			   if(!empty($revPatientArr)){
			   ?>
			   <table class="table table-striped table-bordered">
				<tr>
				<th>Doctor</th>
				<th>Appointment Date</th>
				<th>Time</th>
				<th>Status</th>
				<th>Action</th>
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
				<td><?php if($c['status']=='active'){ echo '<span class="text-success">Active</span>'; }else{ echo '<span class="text-danger">Inactive</span>'; } ?></td>
				<td><?php if($branchId==$patientBranchID){ ?>
				   <a href="<?php echo site_url('clinic/appointment/details/'.$c['id']); ?>" target="_blank" title="view">Check Details</a> 
				   <?php } ?>
				   </td>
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
   
	  <div class="form-group"> 
           <div class="row">	
           <div class="col-md-3"> 
		   <label for="contact_number" class="control-label">Contact Number  <span class="text-danger">*</span></label> 
		   <input type="text" name="contact_number" value="<?php echo ($this->input->post('contact_number') ? $this->input->post('contact_number') : $patient['contact_number']); ?>" class="form-control" id="register_contact_number" required  oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="10" /> 
		   </div>
		   <div class="col-md-3"> 
            <label for="aadhar_card_no" class="control-label">Aadhar Card No</label>       
			 <input type="text" name="aadhar_card_no" value="<?php echo ($this->input->post('aadhar_card_no') ? $this->input->post('aadhar_card_no') : $patient['aadhar_card_no']); ?>" class="form-control" id="aadhar_card_no"   oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="12" /> 
           </div>
		   <?php
			 $branchId=$this->session->userdata('login_branch'); 
			if($branchId==0){
		   ?>
		    <div class="col-md-3"> 
		   <label for="Branch" class="control-label">Branch</label> 
          <?php 
             $this->CI->load->model('Branch_model'); 
             $dataArr = $this->CI->Branch_model->get_clinic_access_branch_list(); 
          ?> 
          <select name="branch_id"  id="branch_id"  class="form-control" required> 
            <option value="">--Select--</option> 
            <?php 
             for($i=0;$i<count($dataArr);$i++) 
             {  
            ?> 
            <option value="<?=$dataArr[$i]['id']?>" <?php if($patient['branch_id']==$dataArr[$i]['id']){ echo "selected";} ?>><?=$dataArr[$i]['name']?></option> 
            <?php 
             } 
            ?> 
          </select> 
           </div> 
		    <?php }else{ ?>
	       <input name="branch_id" type="hidden" value="<?php echo $branchId;?>">
	       <?php } ?>
		    <div class="col-md-3"> 
			<label for="Doctor" class="control-label">Doctor</label> 
			  <?php 
				 $this->CI->load->model('Doctor_model');
                 if($branchId==0){				 
				 $dataArr = $this->CI->Doctor_model->get_all_doctor(); 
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
				<option value="<?=$dataArr[$i]['id']?>" <?php if($patient['doctor_id']==$dataArr[$i]['id']){ echo "selected";} ?>><?=$dataArr[$i]['name']?></option> 
				<?php 
				 } 
				?> 
			  </select> 
			 </div>
		   </div> 
        </div>
       
           <div class="form-group"> 
             <div class="row">	
          <div class="col-md-3"> 
		    <label for="Patient" class="control-label">UHID</label> 	
           <input type="text" value="<?php echo $patient['uhid']; ?>" class="form-control" disabled> 
		   </div>			 
           <div class="col-md-3"> 
		    <label for="Patient" class="control-label">Patient Name  <span class="text-danger">*</span></label> 	
           <input type="text" name="patient" value="<?php echo ($this->input->post('patient') ? $this->input->post('patient') : $patient['patient']); ?>" class="form-control" id="patient" required    oninput="this.value=this.value.replace(/[^a-zA-Z \s]/g, '');"  maxlength="100"/> 
		   </div>
		   <div class="col-md-3"> 
		   <label for="parent_name" class="control-label">Father's/Husband's Name  <span class="text-danger">*</span></label> 
		   <input type="text" name="parent_name" value="<?php echo ($this->input->post('parent_name')) ? $this->input->post('parent_name') : (($patient['parent_name'] != 'Not Available') ? $patient['parent_name'] : ''); ?>" class="form-control" id="parent_name" required   oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g, '');"    maxlength="100" /> 
		   </div>
		   <div class="col-md-3"> 
            <label for="occupation" class="control-label">Occupation</label>       
			<input type="text" name="occupation" value="<?php echo ($this->input->post('occupation') ? $this->input->post('occupation') : $patient['occupation']); ?>" class="form-control" id="occupation"   oninput="this.value=this.value.replace(/[^a-zA-Z \s]/g, '');" maxlength="70" /> 
         </div> 
		   </div> 
           </div>
		     <div class="form-group"> 
             <div class="row">	
            <div class="col-md-3"> 
		    <label for="gender" class="control-label">Gender  <span class="text-danger">*</span></label> 			
            <select name="gender"  id="gender"  class="form-control" required> 
			<option value="">--Select--</option>
            <option value="Male" <?php if($patient['gender']=='Male'){ echo "selected";} ?>>Male</option> 
            <option value="Female" <?php if($patient['gender']=='Female'){ echo "selected";} ?>>Female</option> 
		  </select>
		   </div>			 
           <div class="col-md-3"> 
		    <label for="patient_age" class="control-label">Age  <span class="text-danger">*</span></label> 			
           <input type="number" name="patient_age" value="<?php echo ($this->input->post('patient_age') ? $this->input->post('patient_age') : $patient['age']); ?>" class="form-control" id="patient_age" required       oninput="validity.valid||(value='');" maxlength="3" min="1" max="120"  />        
		   </div>
		    <div class="col-md-3"> 
		    <label for="pin_code" class="control-label">Pin Code  <span class="text-danger">*</span></label> 			
           <input type="text" name="pin_code" value="<?php echo ($this->input->post('pin_code') ? $this->input->post('pin_code') : $patient['pin_code']); ?>" class="form-control" id="pin_code" required   oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="6" />        
		   </div>
		     <div class="col-md-3"> 
		    <label for="address" class="control-label">Country <span class="text-danger">*</span></label> 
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
				 <option value="<?=$stateArr[$i]['name']?>" data-id="<?=$stateArr[$i]['id']?>" <?php if($patient['state']==$stateArr[$i]['name']) echo "selected"; ?>><?=$stateArr[$i]['name']?></option> 
				<?php 
				 } 
				?> 
			  </select> 		
		   </div>
		    <div class="col-md-3"> 
		   <label for="city" class="control-label">City <span class="text-danger">*</span></label> 
		   <select name="city"  id="patient_city"  class="form-control" required> 
				 <option value="<?=$patient['city']?>"><?=$patient['city']?></option> 
			  </select>		  
		   </div>
		    <div class="col-md-3"> 
		   <label for="tehsil" class="control-label">Tehsil <span class="text-danger">*</span></label> 
		   <select name="tehsil"  id="patient_tehsil"  class="form-control" required> 
				 <option value="<?=$patient['tehsil']?>"><?=$patient['tehsil']?></option> 
			  </select>		   
		   </div>
	     <div class="col-md-3"> 
		   <label for="area" class="control-label">Area <span class="text-danger">*</span></label> 
		   <select name="area_id"  id="patient_area"  class="form-control" required> 
				<?php $areaArr = $this->CI->Registration_model->get_area_by_pincode($patient['pin_code']); ?>
				<option value="">--Select--</option> 
				<?php for($i=0;$i<count($areaArr);$i++) 
				    {  
				 ?> 
				 <option value="<?=$areaArr[$i]['id']?>" data-id="<?=$areaArr[$i]['name']?>" <?php if($patient['area_id']==$areaArr[$i]['id']) echo "selected"; ?>><?=$areaArr[$i]['name']?></option> 
				<?php } ?> 
			  </select>		 
		   </div>
		   
		   </div> 
           </div>
		    <div class="form-group"> 
             <div class="row">
            <div class="col-md-3"> 
		    <label for="address" class="control-label">Address</label> 			
           <input type="text" name="address" value="<?php echo ($this->input->post('address') ? $this->input->post('address') : $patient['address']); ?>" class="form-control" id="address" required  maxlength="250" />        
		   </div>			 
		    <div class="col-md-3"> 
            <label for="marital_status" class="control-label">Marital Status</label>       
			 <select name="marital_status"  id="marital_status"  class="form-control" required> 
				<option value="">--Select--</option>
				<option value="Single" <?php if($patient['marital_status']=='Single'){ echo "selected";} ?>>Single</option> 
				<option value="Married" <?php if($patient['marital_status']=='Married'){ echo "selected";} ?>>Married</option> 
				<option value="Other" <?php if($patient['marital_status']=='Other'){ echo "selected";} ?>>Other</option> 
			  </select>
         </div> 
		   <div class="col-md-3"> 
		    <label for="email_address" class="control-label">Email Address</label> 			
           <input type="text" name="email_address" value="<?php echo ($this->input->post('email_address') ? $this->input->post('email_address') : $patient['email_address']); ?>" class="form-control" id="email_address"   oninput="this.value = this.value.replace(/[^a-zA-Z0-9@._]/g, '');" maxlength="70" />        
		   </div>
		   <div class="col-md-3"> 
            <label for="whatsapp_no" class="control-label">Whatsapp No</label> <input type="checkbox" id="copyContact" name="copyContact" value="1"> Same as conatct number       
			<input type="text" name="whatsapp_no" value="<?php echo ($this->input->post('whatsapp_no') ? $this->input->post('whatsapp_no') : $patient['whatsapp_no']); ?>" class="form-control" id="whatsapp_no"   oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="10" /> 
          </div> 
		   </div> 
           </div>
           
         <div class="form-group"> 
		  <div class="row">	
			<div class="col-md-6">
			 <div class="form-group"> 
           <label for="Remarks" class="control-label">Addiction</label> 
		    <div class="form_checkbox">
				<?php //$addiction=unserialize($patient['addiction']); ?>
				<?php
					$addiction = unserialize($patient['addiction']);
					$standardAddictions = ['Alcohol', 'Smoking', 'Tobacco', 'Drugs', 'Other'];

					// Find if there are any non-standard values (custom values)
					$customAddictions = array_diff($addiction, $standardAddictions);

					// If there's a custom value, we assume it's the 'Other' text
					$addictionOtherValue = '';
					if (!empty($customAddictions)) {
						$addictionOtherValue = reset($customAddictions); // Take first custom value
						$addiction[] = 'Other'; // Mark 'Other' checkbox as checked
					}
			?>
            <input name="addiction[]" id="ad_Checkbox1" class="ads_Checkbox" type="checkbox" value="Alcohol" <?php if(in_array("Alcohol" ,$addiction)){ echo "checked";} ?>> Alcohol
			<input name="addiction[]" id="ad_Checkbox2" class="ads_Checkbox" type="checkbox" value="Smoking" <?php if(in_array("Smoking" ,$addiction)){ echo "checked";} ?>> Smoking
			<input name="addiction[]" id="ad_Checkbox3" class="ads_Checkbox" type="checkbox" value="Tobacco" <?php if(in_array("Tobacco" ,$addiction)){ echo "checked";} ?>> Tobacco
			<input name="addiction[]" id="ad_Checkbox4" class="ads_Checkbox" type="checkbox" value="Drugs" <?php if(in_array("Drugs" ,$addiction)){ echo "checked";} ?>> Drugs
			<input name="addiction[]" id="ad_Checkbox5" class="ads_Checkbox" type="checkbox" value="Other" <?php if(in_array("Other" ,$addiction)){ echo "checked";} ?>> Other
			</div>
			<div id="other_addiction_box"
				style="display: <?php echo in_array('Other',$addiction) ? 'block':'none'; ?>; margin-top:10px;">
			<input type="text"
					name="addiction_other"
					class="form-control"
					placeholder="Please specify"
					oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g,'');"
					value="<?php echo htmlspecialchars($addictionOtherValue, ENT_QUOTES, 'UTF-8'); ?>" />
			</div>
          </div>
			</div>
           </div>
		   </div>
		   <div class="form-group">
			  <div class="row">	
		       <div class="col-md-3"> 
				 <label for="patient_type" class="control-label">Patient Type</label>  
                 <?php 
				  $this->CI->load->model('Order_model');
                  $patientOrder=$this->CI->Order_model->fetch_order_patient_uhid($patient['uhid']);	
				  if(!empty($patientOrder)){ $disable='disabled'; }else { $disable=''; }
				 
				  $panelArr = $this->CI->Branch_model->get_all_panel();
             	 ?>				  
				 <select name="patient_type"  id="patient_type"  class="form-control" <?=$disable?>> 
					<?php for($i=0;$i<count($panelArr);$i++){	?>
					 <option value="<?=$panelArr[$i]['name']?>" <?php if($panelArr[$i]['name']==$patient['patient_type']){ echo "selected";} ?>><?=$panelArr[$i]['name']?></option>
					<?php }	?>
				  </select>
			   </div> 
			    <div class="col-md-9" id="section_patient_type"> 
				 <div class="row">	
			   <div class="col-md-3"> 
				 <label for="patient_sub_type" class="control-label">Patient Sub Type</label>       
				 <select name="patient_sub_type"  id="patient_sub_type"  class="form-control"> 
					<option value="">--Select--</option>
					<option value="IN Service" <?php if($patient['patient_sub_type']=='IN Service'){ echo "selected";} ?>>IN Service</option>
					<option value="Pensioner" <?php if($patient['patient_sub_type']=='Pensioner'){ echo "selected";} ?>>Pensioner</option> 
					<option value="Autonomous" <?php if($patient['patient_sub_type']=='Autonomous'){ echo "selected";} ?>>Autonomous</option> 
				  </select>
			  </div> 
			  <div class="col-md-3">
				 <label for="benificiary_id" class="control-label">Benificiary ID</label> 		  
				  <input type="text" name="benificiary_id" value="<?php echo ($this->input->post('benificiary_id') ? $this->input->post('benificiary_id') : $patient['benificiary_id']); ?>" class="form-control" id="benificiary_id" /> 
			  </div>
			  <div class="col-md-3">
				 <label for="scheme_type" class="control-label">Scheme Type</label>       
				 <select name="scheme_type"  id="scheme_type"  class="form-control"> 
					<!--option value="cash" <?php //if($patient['scheme_type']=='cash') echo 'selected'; ?>>Cash</option-->
					<!--option value="credit" <?php //if($patient['scheme_type']=='credit') echo 'selected'; ?>>Credit</option--> 
					<option value="Reimbursement" <?php if($patient['scheme_type']=='Reimbursement') echo 'selected'; ?>>Reimbursement</option>
					<option value="Cashless" <?php if($patient['scheme_type']=='Cashless') echo 'selected'; ?>>Cashless</option> 
				  </select>
			  </div>
			  <div class="col-md-3" id="attachment_box"> 
				<label for="Attachment" class="control-label">New Attachment <span class="small">(max size 2mb each file)</span></label> 
			    <input type="file" name="attachment[]"  id="attachment" value="<?php echo ($this->input->post('attachment') ? $this->input->post('attachment') : ''); ?>" class="form-control-file" multiple> 
			   <br><?php if($patient['attachment']){			
			         $attachment=unserialize($patient['attachment']); 
				       foreach($attachment as $key => $docAttachment){
						 $extension = pathinfo($docAttachment, PATHINFO_EXTENSION);
						 if($extension=='pdf'){
						 echo '<a href="'.base_url().'public/'.$docAttachment.'" target="_blank" class="picture_50x50 m-1"><i class="fa fa-file-pdf-o" style="font-size:34px; color:red"></i></a>';
						 }else{						
				         echo '<img src="'.base_url().'public/'.$docAttachment.'" class="picture_50x50 m-1 img_patient_document" data-toggle="modal" data-target="#patientDocumentModal" onClick="patientDocunemtClick(this.id)" id="documentModal_'. $key.'">';
						 }
					 }			
			      }			
			    ?>
			  </div> 
			</div>
			</div>			   
		    </div>
		  </div>
		    <div class="form-group"> 
          <label for="Remarks" class="control-label">Remarks</label> 
           <textarea name="remarks" class="form-control"  oninput="this.value = this.value.replace(/[^a-zA-Z0-9\s]/g, '');" id="remarks"><?php echo ($this->input->post('remarks') ? $this->input->post('remarks') : $patient['remarks']); ?></textarea> 
          </div>
		   	<div class="form-group">
			  <div class="row">	
		       <div class="col-md-3"> 
		       <label for="insurance_company" class="control-label">GST Number</label> 
                <input type="text" name="gst_number" value="<?php echo ($this->input->post('gst_number') ? $this->input->post('gst_number') : $patient['gst_number']); ?>" class="form-control" id="gst_number" pattern="^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$"   oninput="this.value = this.value.replace(/[^a-zA-Z0-9\s]/g, '');"  maxlength="70"> 
		       </div>
		       </div>
		   </div>
		   <div class="form-group">
		      <div class="tabs">
			  <ul class="tabs-list">
				 <li class="active"><a href="#tab1">Medical Details</a></li>
				 <li ><a href="#tab2">Family Details</a></li>				 
			  </ul>
			  <div id="tab1" class="tab active">
				    <div class="form-group"> 
					 <div class="row">	 
					   <div class="col-md-4"> 
						 <label for="height" class="control-label">Height (in feet ' inches") Ex: 5'8"
</label> 			
					     <input type="text" name="height" value="<?php echo ($this->input->post('height') ? $this->input->post('height') : $patient['height']); ?>" class="form-control" id="height"  oninput="this.value = this.value.replace(/[^0-9.'&quot;]/g, '');" maxlength="8" 
/>        
					   </div>
					   <div class="col-md-4"> 
					     <label for="weight" class="control-label">Weight</label>
					     <input type="text" name="weight" value="<?php echo ($this->input->post('weight') ? $this->input->post('weight') : $patient['weight']); ?>" class="form-control" id="weight"  oninput="this.value=this.value.replace(/[^0-9.]/g,'');" maxlength="8" /> 
					   </div>
						<div class="col-md-4"> 
					      <label for="father" class="control-label">Blood Group</label> 
					        <select name="bloodgroup" id="bloodgroup" class="form-control">
								<option value="">--- Select ----</option>
								<option value="A+" <?php if($patient['blood_group']=='A+'){ echo "selected";} ?>>A+</option>
								<option value="A-" <?php if($patient['blood_group']=='A-'){ echo "selected";} ?>>A-</option>
								<option value="B+" <?php if($patient['blood_group']=='B+'){ echo "selected";} ?>>B+</option>
								<option value="B-" <?php if($patient['blood_group']=='B-'){ echo "selected";} ?>>B-</option>
								<option value="O+" <?php if($patient['blood_group']=='O+'){ echo "selected";} ?>>O+</option>
								<option value="O-" <?php if($patient['blood_group']=='O-'){ echo "selected";} ?>>O-</option>
								<option value="AB+" <?php if($patient['blood_group']=='AB+'){ echo "selected";} ?>>AB+</option>
								<option value="AB-" <?php if($patient['blood_group']=='AB-'){ echo "selected";} ?>>AB-</option>						
							</select>
					   </div>
				   </div> 
				   </div>
				    <div class="form-group"> 
					 <div class="row">	 
					   <div class="col-md-4"> 
						 <label for="allergies" class="control-label">Allergies</label> 			
					     <?php
						$selectedAllergy = $this->input->post('allergies') ? $this->input->post('allergies') : $patient['allergies'];
						?>
						<select name="allergies" id="allergies" class="form-control" required>
							<option value="">--- Select ----</option>
							<option value="yes" <?= ($selectedAllergy === 'yes') ? 'selected' : '' ?>>Yes</option>
							<option value="no" <?= ($selectedAllergy === 'no') ? 'selected' : '' ?>>No</option>
						</select>       
					   </div>
					   <div class="col-md-4"> 
					     <label for="surgeries" class="control-label">Any Surgeries</label> 
					     <?php
							$selectedSurgery = $this->input->post('surgeries') ? $this->input->post('surgeries') : $patient['surgeries'];
						?>
						<select name="surgeries" id="surgeries" class="form-control" required>
							<option value="">--- Select ----</option>
							<option value="yes" <?= ($selectedSurgery === 'yes') ? 'selected' : '' ?>>Yes</option>
							<option value="no" <?= ($selectedSurgery === 'no') ? 'selected' : '' ?>>No</option>
						</select>
					   </div>
						<div class="col-md-4"> 
					      <label for="diet_type" class="control-label">Diet Type</label> 
					     <select name="diet_type" id="diet_type" class="form-control" required>
								<option value="">--- Select ----</option>
								<option value="Veg" <?php if($patient['diet_type']=='Veg'){ echo "selected";} ?>>Veg</option>
								<option value="Non-Veg" <?php if($patient['diet_type']=='Non-Veg'){ echo "selected";} ?>>Non-Veg</option>
							</select>
					   </div>
				   </div> 
				   </div>
				   <div class="form-group">
					 <div class="row">
					   <div class="col-md-4">
						 <label for="pulse" class="control-label">PULSE</label>
					     <input type="text" name="pulse" value="<?php echo ($this->input->post('pulse') ? $this->input->post('pulse') : ''); ?>" class="form-control" id="pulse" placeholder="pulse"   maxlength="10"/>
					   </div>
					   <div class="col-md-4">
					     <label for="spo2" class="control-label">SPO2</label>
					     <input type="text" name="spo2" value="<?php echo ($this->input->post('spo2') ? $this->input->post('spo2') : ''); ?>" class="form-control" id="spo2" oninput="this.value = this.value.replace(/[^a-zA-Z0-9/.\s]/g, '');"  maxlength="10" />
					   </div>
				   </div>
				   </div>
			  </div>
			  <div id="tab2" class="tab">
				 <div class="form-group"> 
					 <div class="row">	 
					   <div class="col-md-3"> 
						 <label for="guardian_name" class="control-label">Father's/Guardian's Name</label> 			
					     <input type="text" name="guardian_name" value="<?php echo ($this->input->post('guardian_name') ? $this->input->post('guardian_name') : $patient['guardian_name']); ?>" class="form-control" id="guardian_name"  oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g, '');"    maxlength="100"/>        
					   </div>
					   <div class="col-md-3"> 
					     <label for="guardian_mobile" class="control-label">Father's/Guardian's Mobile</label> 
					     <input type="text" name="guardian_mobile" value="<?php echo ($this->input->post('guardian_mobile') ? $this->input->post('guardian_mobile') : $patient['guardian_mobile']); ?>" class="form-control" id="guardian_mobile"  oninput="this.value=this.value.replace(/[^0-9]/g,'');"  maxlength="10"/> 
					   </div>
					   <div class="col-md-3"> 
					     <label for="guardian_age" class="control-label">Age</label> 
					     <input type="number" name="guardian_age" value="<?php echo ($this->input->post('guardian_age') ? $this->input->post('guardian_age') : $patient['guardian_age']); ?>" class="form-control" id="guardian_age" /> 
					   </div>
						<div class="col-md-3"> 
					      <label for="guardian_occupation" class="control-label">Occupation</label> 
					     <input type="text" name="guardian_occupation" value="<?php echo ($this->input->post('guardian_occupation') ? $this->input->post('guardian_occupation') : $patient['guardian_occupation']); ?>" class="form-control" id="guardian_occupation"    oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g, '');"  maxlength="70" /> 
					   </div>
				   </div> 
				   </div>
				   <div class="form-group"> 
					 <div class="row">	 
					   <div class="col-md-3"> 
						 <label for="spouse_name" class="control-label">Spouse's Name</label> 			
					     <input type="text" name="spouse_name" value="<?php echo ($this->input->post('spouse_name') ? $this->input->post('spouse_name') : $patient['spouse_name']); ?>" class="form-control" id="spouse_name"  oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g, '');"   maxlength="70"/>        
					   </div>
					    <div class="col-md-3"> 
					     <label for="spouse_mobile" class="control-label">Spouse's Mobile</label> 
					     <input type="text" name="spouse_mobile" value="<?php echo ($this->input->post('spouse_mobile') ? $this->input->post('spouse_mobile') : $patient['spouse_mobile']); ?>" class="form-control" id="spouse_mobile"  oninput="this.value=this.value.replace(/[^0-9]/g,'');"   maxlength="10" /> 
					   </div>
					   <div class="col-md-3"> 
					     <label for="spouse_age" class="control-label">Age</label> 
					     <input type="number" name="spouse_age" value="<?php echo ($this->input->post('spouse_age') ? $this->input->post('spouse_age') : $patient['spouse_age']); ?>" class="form-control" id="spouse_age"   oninput="validity.valid||(value='');" maxlength="3" min="1" max="120"  /> 
					   </div>
					 	<div class="col-md-3"> 
					      <label for="spouse_occupation" class="control-label">Occupation</label> 
					     <input type="text" name="spouse_occupation" value="<?php echo ($this->input->post('spouse_occupation') ? $this->input->post('spouse_occupation') : $patient['spouse_occupation']); ?>" class="form-control" id="spouse_occupation"   oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g, '');" maxlength="70" /> 
					   </div>
				   </div> 
				   </div>
				   
				  <div class="form-group"> 
                    <label for="Patient" class="control-label">Family Address</label> <input type="checkbox" id="copyAddress" name="copyAddress" value="1"> Copy Same Address
                    </div>				  
                    <div class="form-group"> 
					 <div class="row">	 
					   <div class="col-md-4"> 
						<label for="family_address" class="control-label">Address</label> 			
					   <input type="text" name="family_address" value="<?php echo ($this->input->post('family_address') ? $this->input->post('family_address') : $patient['family_address']); ?>" class="form-control" id="family_address"  maxlength="250" />        
					   </div>
					   <div class="col-md-4"> 
					   <label for="family_city" class="control-label">City</label> 
					   <input type="text" name="family_city" value="<?php echo ($this->input->post('family_city') ? $this->input->post('family_city') : $patient['family_city']); ?>" class="form-control" id="family_city"  oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g, '');"   maxlength="70" /> 
					   </div>
						<div class="col-md-4"> 
					   <label for="family_state" class="control-label">State</label> 
					   <input type="text" name="family_state" value="<?php echo ($this->input->post('family_state') ? $this->input->post('family_state') : $patient['family_state']); ?>" class="form-control" id="family_state"   oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g, '');"  maxlength="70" /> 
					   </div>
					   </div> 
				   </div>



			  </div>
			
			</div>
		
		   </div>		
	

   </div>
</div>
<div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success">Update</button>
    </div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->
<?php include('patient_document_modal.php'); ?>	
<!--JQuery-->
<script>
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

$('#revisit_appointment').click(function (){
    var areid=$("#patient_area option:selected" ).val();
    if(areid==''){
     alert('Area updation is mandatory in case of revisited patient');
     $('#appointment_revisit').css("display", "none");
      $("#patient_area").focus();
      
     $('html, body').animate({
        scrollTop: $("#section_patient_type").offset().top
     }, 2000);
    
    }
});	
$(document).ready(function() {
		$("body").on("contextmenu",function(){
		return false;
		}); 
		$('#ad_Checkbox5').change(function() {
			if ($(this).is(':checked')) {
				$('#other_addiction_box').show();
			} else {
				$('#other_addiction_box').hide();
				$('input[name="addiction_other"]').val('');
			}
    	});
}); 

$(document).ready(function() {
	function toggleAttachmentBox(current = null) {
		let selected = '';
		if (current) {
			selected = $(current).find('option:selected').val();
		} else {
			selected = $('select[id=patient_type]').find('option:selected').val();
		}
		selected = (selected || '').trim().toUpperCase();
		if (selected === 'NORMAL') {
			if($('.jsHealthCardNotActive').length === 0){
				$('.jsRequired').html('*');
				$('input[id=jshealth_card_no]').prop('required', true);
				$('input[id=jshealth_card_no]').prop('readonly', false);
			}
			$('#attachment_box').hide();
		} else {
			if(selected !== ''){
				if($('.jsHealthCardNotActive').length === 0){
					$('.jsRequired').html('');
					$('input[id=jshealth_card_no]').prop('required', false);
					$('input[id=jshealth_card_no]').prop('readonly', true);
				}
			}
			$('#attachment_box').show();
		}
	}

	toggleAttachmentBox();	

	$(document).on('change', '#patient_type', function () {
		toggleAttachmentBox(this);
	});
});

</script> 			