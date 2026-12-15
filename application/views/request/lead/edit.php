<h5 class="font-20 mb-1">Update Request</h5>
<!--Form to save data-->
<?php echo form_open_multipart('request/lead/edit/'.$lead['id'],array("class"=>"form-horizontal")); ?>
 <!-- Main Content Area -->
<div class="main-content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12 col-lg-6">
				<div class="card">
					<div class="card-body">
					<div class="rating-header"><h5>Personal Details</h5></div>
					<div class="row mt-3">	
					 <div class="col-md-12"> 
					   <label for="contact_number" class="control-label">Contact Number<span class="text-danger">*</span></label> 
					   <input type="number" name="contact_number" value="<?php echo ($this->input->post('contact_number') ? $this->input->post('contact_number') : $lead['contact_number']); ?>" class="form-control" id="lead_contact_number" autocomplete="off" maxlength="10" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" required> 
					   <span class="error_input" id="phone_error"></span>
					  </div>
					  <div class="col-md-12 mt-3"> 
						<label for="alternate_number" class="control-label">Alternate Number</label> 			
					   <input type="number" name="alternate_number" value="<?php echo ($this->input->post('alternate_number') ? $this->input->post('alternate_number') : $lead['alternate_number']); ?>" class="form-control" id="register_contact_number"  oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" maxlength="10">       
					  </div>
					 </div>
					<div class="row mt-3">
					<div class="col-md-12"> 
						<label for="full_name" class="control-label">Full Name <span class="text-danger">*</span></label> 			
					   <input type="text" name="full_name" value="<?php echo ($this->input->post('full_name') ? $this->input->post('full_name') : $lead['patient_name']); ?>" class="form-control" id="full_name" required>        
					 </div>
					 </div>
					 <div class="row mt-3">
					  <div class="col-md-4">
					  <label for="gender" class="control-label">Prents <span class="text-danger">*</span></label> 
					   <select class="form-control" id="parent_prefix" name="parent_prefix">
                        <option value="S/O" <?php if($lead['parent_prefix']=='S/O') echo 'selected'; ?>>S/O</option>
                        <option value="D/O" <?php if($lead['parent_prefix']=='D/O') echo 'selected'; ?>>D/O</option>
                        <option value="W/O" <?php if($lead['parent_prefix']=='W/O') echo 'selected'; ?>>W/O</option>
						<option value="C/O" <?php if($lead['parent_prefix']=='C/O') echo 'selected'; ?>>C/O</option>
					    <option value="F/O" <?php if($lead['parent_prefix']=='F/O') echo 'selected'; ?>>F/O</option>
                       </select>
					 </div>
					 <div class="col-md-8"> 
						<label for="parent_name" class="control-label"> </label> 			
					   <input type="text" name="parent_name" value="<?php echo ($this->input->post('parent_name') ? $this->input->post('parent_name') : $lead['parent_name']); ?>" class="form-control mt-2" id="parent_name" placeholder="Parent Name" required>        
					 </div>
					 </div>
					<div class="row mt-3">
					 <div class="col-md-6"> 
						<label for="gender" class="control-label">Gender <span class="text-danger">*</span></label> 			
						<select name="gender"  id="gender"  class="form-control" required> 
						<option value="">--Select--</option>
						<option value="male" <?php if($lead['gender']=='male') echo 'selected'; ?>>Male</option> 
						<option value="female" <?php if($lead['gender']=='female') echo 'selected'; ?>>Female</option>
					  </select>
					   </div>
					    <div class="col-md-6"> 
						<label for="patient_age" class="control-label">Age <span class="text-danger">*</span></label> 			
					   <input type="text" name="patient_age" value="<?php echo ($this->input->post('patient_age') ? $this->input->post('patient_age') : $lead['age']); ?>" class="form-control" id="patient_age" required>        
					 </div>
					</div>
			<div class="row mt-3">	
		     <div class="col-md-12"> 
		      <label for="address" class="control-label">Address <span class="text-danger">*</span></label> 			
              <input type="text" name="address" rows="2" value="<?php echo ($this->input->post('address') ? $this->input->post('address') : $lead['address']); ?>" class="form-control" id="address" required> </div>
			</div>		   
		   </div>
		</div>
	</div>
	<div class="col-12 col-lg-6">
		<div class="card">
			<div class="card-body">
				<div class="rating-header">
					<h5>Appointment Details</h5>
				</div>
             <div class="row">
			   <div class="col-md-12 mt-3"> 
				  <label for="appointment_state" class="control-label">State <span class="text-danger">*</span></label> 
				  <?php 
				   $stateArr = $this->CI->Registration_model->get_all_india_states();
				   ?>	
				   <select name="appointment_state"  id="appointment_state_name"  class="form-control" required> 
					<option value="">--Select--</option> 
					<?php 
					 for($i=0;$i<count($stateArr);$i++) 
					 {  
					?> 
					 <option value="<?=$stateArr[$i]['name']?>" data-id="<?=$stateArr[$i]['id']?>" <?php if($lead['appointment_state']==$stateArr[$i]['name']) echo "selected"; ?>><?=$stateArr[$i]['name']?></option> 
					<?php 
					 } 
					?> 
				  </select> 		
			   </div>
			    <div class="col-md-12 mt-3"> 
				  <label for="branch_id" class="control-label">Clinic <span class="text-danger">*</span></label> 
				  <?php 
				   $this->CI->load->model('Branch_model'); 
				   $clinicBranchArr = $this->CI->Branch_model->get_all_branch();
				   ?>	
				   <select name="branch_id"  id="clinic_branch_id"  class="form-control" required> 
					<option value="">--Select--</option> 
					<?php 
					 for($i=0;$i<count($clinicBranchArr);$i++) 
					 {  
					?> 
					 <option value="<?=$clinicBranchArr[$i]['id']?>" <?php if($lead['branch_id']==$clinicBranchArr[$i]['id']) echo "selected"; ?>><?=$clinicBranchArr[$i]['name']?></option> 
					<?php 
					 } 
					?> 
				  </select> 		
			   </div>
			    <div class="col-md-12 mt-3"> 
			     <label for="health_card_type" class="control-label">Health Card Type <span class="text-danger">*</span></label> 
			     <select class="form-control" id="health_card_type" name="health_card_type" required>
                      <option value="">Select</option>
                      <option value="NORMAL" <?php if($lead['patient_type']=='NORMAL') echo "selected"; ?>>Normal OPD</option>
                      <option value="CGHS" <?php if($lead['patient_type']=='CGHS') echo "selected"; ?>>CGHS</option>
                      <option value="CAPF" <?php if($lead['patient_type']=='CAPF') echo "selected"; ?>>CAPF</option>
                      <option value="DGHS" <?php if($lead['patient_type']=='DGHS') echo "selected"; ?>>DGHS</option>
                      <option value="NDMC" <?php if($lead['patient_type']=='NDMC') echo "selected"; ?>>NDMC</option>
                      <option value="RGHS" <?php if($lead['patient_type']=='RGHS') echo "selected"; ?>>RGHS</option>
                      <option value="DDA" <?php if($lead['patient_type']=='DDA') echo "selected"; ?>>DDA</option>
                      <option value="CBSE" <?php if($lead['patient_type']=='CBSE') echo "selected"; ?>>CBSE</option>
                      <option value="ECHS" <?php if($lead['patient_type']=='ECHS') echo "selected"; ?>>ECHS</option>
                      <option value="DJB" <?php if($lead['patient_type']=='DJB') echo "selected"; ?>>DJB</option>
                    </select>	 
			   </div>
			   </div>
			   <div class="row"> 
			   <div class="col-md-12 mt-3" id="health_card_subtype" <?php if($lead['patient_type']=='NORMAL') echo 'style="display:none"'; ?>>
			         <label for="health_card_subtype" class="control-label">Card Sub Type <span class="text-danger">*</span></label>
                    <select class="form-control" id="health_card_subtype" name="health_card_subtype">
					<option value="IN-Service" <?php if($lead['patient_sub_type']=='IN-Service') echo 'selected'; ?>>IN Service</option>
					<option value="Pensioner" <?php if($lead['patient_sub_type']=='Pensioner') echo 'selected'; ?>>Pensioner</option> 
					<option value="Autonomous" <?php if($lead['patient_sub_type']=='Autonomous') echo 'selected'; ?>>Autonomous</option> 
				    </select>
                  </div>
				<div class="col-md-12  mt-3" id="health_card_number" style="display:none">
                 <label for="health_card_number" class="control-label">Health Card Number</label>       
                 <input type="text" name="health_card_number" value="<?php echo $lead['benificiary_id']; ?>" class="form-control" autocomplete="off" id="health_card_number"> 
               </div> 
              </div>
			  <div class="row">	
			   <div class="col-md-12 mt-3"> 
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
				 <option value="<?=$diagnosisArr[$i]['name']?>" <?php if($diagnosisArr[$i]['name']==$lead['diagnosis']) echo "selected"; ?>><?=$diagnosisArr[$i]['name']?></option> 
				<?php 
				 } 
				?> 
			  </select> 
			   <input type="text" name="diagnosis_other"  id="diagnosis_other" value="" class="form-control my-2" placeholder="Diagnosis" style="display:none;"> 
		   </div>
		    </div>
              <div class="row">			  
			   <div class="col-md-12  mt-3">
                <label for="appointment_date" class="control-label">Appointment Date</label>       
                <input type="text" name="appointment_date" value="<?php echo date("d-m-Y", strtotime($lead['appointment_date'])); ?>" class="form-control-static datepicker" autocomplete="off" id="appointment_date" readonly required> 
              </div>
			</div>
			<div class="row mt-3">	
		    <div class="col-md-12"> 
		      <label for="remark" class="control-label">Remarks</label> 			
              <textarea name="remark" rows="4" class="form-control" id="remark"><?php echo ($this->input->post('remark') ? $this->input->post('remark') : $lead['remark']); ?></textarea> </div>
			</div>	
			<div class="row">	
			<div class="form-group mt-5">
				<div class="col-sm-offset-4 col-sm-8">
					<button type="submit" id="leadSubmit" class="btn btn-success">Update</button>
				</div>
			</div>
			</div>
			</div>
		</div>
	</div>
</div>
</div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->	
<!--JQuery-->
<script>	
$(".datepicker" ).datepicker({
	dateFormat: 'dd-mm-yy', 
	changeYear: true,
	//changeMonth: true,
	minDate: 0,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',    	
});
</script>  			