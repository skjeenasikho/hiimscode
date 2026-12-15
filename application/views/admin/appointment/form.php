<a href="<?php echo site_url('admin/appointment/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<div class="clearfix"></div>
<h5 class="font-20 mt-15 mb-1"><?php if($id<0){echo "Save";}else { echo "Update";} echo " "; echo str_replace('_',' ','Appointment Details'); ?></h5>

<!--Form to save appointment data-->
<?php echo form_open_multipart('admin/appointment/save/'.$appointment['id'],array("class"=>"form-horizontal")); ?>
<input type="hidden" name="branch_id"  value="<?php echo $appointment['branch_id']; ?>" class="form-control"/> 
<div class="card">
   <div class="card-body"> 
    <h5 class="font-20 mt-15 mb-1"><?php if($id<0){echo "Save";}else { echo "Update";} echo " "; echo str_replace('_',' ','Appointment'); ?></h5>    
   <div class="row">		
      <div class="col-md-4">   
        <div class="form-group"> 
          <label for="Doctor" class="col-md-8 control-label">Doctor</label> 
          <div class="col-md-12"> 
		  <?php 
			   $this->CI->load->model('Doctor_model');
			    $dataArr = $this->CI->Doctor_model->get_branch_doctors($appointment['branch_id']);
			  ?>
			  <select name="doctor_id"  id="doctor_id"  class="form-control" required> 
				<option value="">--Select--</option> 
				<?php 
				 for($i=0;$i<count($dataArr);$i++) 
				 {  
				?> 
				 <option value="<?=$dataArr[$i]['id']?>" <?php if($appointment['doctor_id']==$dataArr[$i]['id']){ echo "selected";} ?>><?=$dataArr[$i]['name']?></option> 
				<?php 
				 } 
				?> 
			  </select>
           </div> 
          </div>
		</div>
        <div class="col-md-4"> 		 
		   <div class="form-group" id="appointmentDateTime"> 
		   <label for="Date App" class="col-md-8 control-label">Appointment Date</label> 
            <div class="col-md-12"> 
           <input type="text" name="date_app"  id="date_app"  value="<?php echo ($this->input->post('date_app') ? $this->input->post('date_app') : $appointment['date_app']); ?>" class="form-control-static datepicker" required readonly/> 
            </div> 
           </div>
		</div>
        <div class="col-md-4"> 		  
          <div class="form-group"> 
          <label for="Time Slot" class="col-md-8 control-label">Time</label> 
            <div class="col-md-12"> 
            <input type="text" name="time_slot" value="<?php echo ($this->input->post('time_slot') ? $this->input->post('time_slot') : $appointment['time_slot']); ?>" class="form-control" id="time_slot" /> 
           </div> 
           </div>
		</div>
        </div>
		<div class="row">
        <div class="col-md-4"> 		 
		   <div class="form-group"> 
          <label for="blood_pressure" class="col-md-8 control-label">Blood Pressure</label> 
          <div class="col-md-12"> 
           <input type="text" name="blood_pressure" value="<?php echo ($this->input->post('blood_pressure') ? $this->input->post('blood_pressure') : $appointment['blood_pressure']); ?>" class="form-control" id="blood_pressure" /> 
          </div> 
           </div>	
		</div>
        <div class="col-md-4"> 		  
		  <div class="form-group"> 
          <label for="sugar_level" class="col-md-8 control-label">Sugar Level</label> 
          <div class="col-md-12"> 
           <input type="text" name="sugar_level" value="<?php echo ($this->input->post('sugar_level') ? $this->input->post('sugar_level') : $appointment['sugar_level']); ?>" class="form-control" id="sugar_level" /> 
          </div> 
          </div>
        </div>
        <div class="col-md-4"> 		   
		  <div class="form-group"> 
           <label for="temperature" class="col-md-8 control-label">Temperature</label> 
          <div class="col-md-12"> 
           <input type="text" name="temperature" value="<?php echo ($this->input->post('temperature') ? $this->input->post('temperature') : $appointment['temperature']); ?>" class="form-control" id="temperature" /> 
          </div> 
          </div>
		</div>
        </div>
		<div class="row"> 
		<!--div class="col-md-4"> 
		  <div class="form-group"> 
          <label for="status" class="col-md-8 control-label">Status</label> 
           <div class="col-md-12">
              <select name="status"  id="status"  class="form-control" required>
             	<option value="Active" <?php //if($appointment['status']=="Active"){ echo "selected";} ?>>Active</option> 
				<option value="Inactive" <?php //if($appointment['status']=="Inactive"){ echo "Inactive";} ?>>In Active</option> 
			  </select>		  
            </div> 
           </div>
        </div-->
		  <div class="col-md-4">   
        <div class="form-group"> 
          <label for="Doctor" class="col-md-8 control-label">Diagnosis <span class="text-danger">*</span></label> 
          <div class="col-md-12"> 
		  <?php
              $this->CI->load->model('Diagnosis_model');
              $categoryArr = $this->CI->Diagnosis_model->get_diagnosis_list();
           ?>
            <select name="diagnosis"  id="diagnose_category"  class="form-control" required>
             <option value="">--Select--</option>
             <?php
              for($i=0;$i<count($categoryArr);$i++)
              {
             ?>
             <option value="<?=$categoryArr[$i]['id']?>" <?php if($appointment['diagnosis']==$categoryArr[$i]['id']){ echo "selected";} ?>><?=$categoryArr[$i]['name']?></option>
             <?php
              }
             ?>
           </select>
           </div> 
          </div>
		</div>
        <div class="col-md-4"> 		   
		<div class="form-group"> 
          <label for="remark" class="col-md-8 control-label">Remark</label> 
          <div class="col-md-12"> 
           <textarea name="remark" class="form-control" id="remark" rows="5"><?php echo ($this->input->post('remark') ? $this->input->post('remark') : $appointment['remark']); ?></textarea> 
          </div> 
         </div>
		</div>
		</div>
	   <div class="row"> 
	   <div class="col-md-4">
	       <div class="form-group">
			<div class="col-sm-offset-4 col-sm-8">
				<button type="submit" class="btn btn-success"><?php if(empty($appointment['id'])){?>Save<?php }else{?>Update<?php } ?></button>
			</div>
           </div>
        </div>
        </div>	 
   </div>
   </div>
   <?php echo form_close(); ?>
   <!--Form closed to appointment data-->
   
 <!--Form start to save patient data-->
<?php echo form_open_multipart('admin/appointment/patient_save/'.$appointment['id'],array("class"=>"form-horizontal")); ?>
     <?php
	   $this->CI->load->model('Registration_model');
	   $patientArr = $this->CI->Registration_model->get_patient_registration($appointment['patient_id']);
	   ?>
			   
   <div class="card">
   <div class="card-body">
    <h5 class="font-20 mt-15 mb-1"><?php if($id<0){echo "Save";}else { echo "Update";} echo " "; echo str_replace('_',' ','Patient Details'); ?></h5>    
    <div class="row">
    <div class="col-md-4"> 
	  <div class="form-group"> 
          <label for="patient" class="col-md-8 control-label">Patient's Name</label> 
          <div class="col-md-12"> 
           <input type="text" name="patient" value="<?php echo ($this->input->post('patient') ? $this->input->post('patient') : $patientArr['patient']); ?>" class="form-control" id="patient" required   oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g, '');" maxlength="100" /> 
          </div> 
           </div>
		   	<div class="form-group"> 
          <label for="parent_name" class="col-md-8 control-label">Father's/Husband's Name</label> 
          <div class="col-md-12"> 
           <input type="text" name="parent_name" value="<?php echo ($this->input->post('parent_name') ? $this->input->post('parent_name') : $patientArr['parent_name']); ?>" class="form-control" id="parent_name"   oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g, '');" maxlength="100" /> 
          </div> 
           </div>
		   	<div class="form-group"> 
          <label for="gender" class="col-md-8 control-label">Gender</label> 
          <div class="col-md-12"> 
		   <select name="gender"  id="gender"  class="form-control" required> 
	        <option value="Male" <?php if($patientArr['gender']=="Male"){ echo "selected";} ?>>Male</option> 
            <option value="Female" <?php if($patientArr['gender']=="Female"){ echo "selected";} ?>>Female</option> 
		  </select>
	      </div> 
           </div>
		   	<div class="form-group"> 
          <label for="age" class="col-md-8 control-label">Age</label> 
          <div class="col-md-12"> 
           <input type="number" name="age" value="<?php echo ($this->input->post('age') ? $this->input->post('age') : $patientArr['age']); ?>" class="form-control" id="age"  min="1" oninput="validity.valid||(value='');" max="120" maxlength="3"/> 
          </div> 
           </div>
		   	<div class="form-group"> 
          <label for="contact_number" class="col-md-8 control-label">Contact Number</label> 
          <div class="col-md-12"> 
           <input type="text" name="contact_number" value="<?php echo ($this->input->post('contact_number') ? $this->input->post('contact_number') : $patientArr['contact_number']); ?>" class="form-control" id="contact_number"  oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="10" readonly/> 
          </div> 
           </div>
		   	<div class="form-group"> 
          <label for="Address" class="col-md-8 control-label">Address</label> 
          <div class="col-md-12"> 
           <input type="text" name="address" value="<?php echo ($this->input->post('address') ? $this->input->post('address') : $patientArr['address']); ?>" class="form-control" id="address" maxlength="250" /> 
          </div> 
           </div>
		   
		<div class="form-group"> 
          <label for="city" class="col-md-8 control-label">City</label> 
          <div class="col-md-12"> 
           <input type="text" name="city" value="<?php echo ($this->input->post('city') ? $this->input->post('city') : $patientArr['city']); ?>" class="form-control" id="city" maxlength="70" /> 
          </div> 
           </div>
		
			   	
	</div>
	<div class="col-sm-4">
	<div class="form-group"> 
          <label for="state" class="col-md-8 control-label">State</label> 
          <div class="col-md-12"> 
           <input type="text" name="state" value="<?php echo ($this->input->post('state') ? $this->input->post('state') : $patientArr['state']); ?>" class="form-control" id="state" maxlength="70" /> 
          </div> 
           </div>
	<div class="form-group"> 
          <label for="marital_status" class="col-md-8 control-label">Marital Status</label> 
          <div class="col-md-12"> 
		      <select name="marital_status"  id="marital_status"  class="form-control" required> 
			    <option value="Single" <?php if($patientArr['marital_status']=="Single"){ echo "selected";} ?>>Single</option> 
				<option value="Married" <?php if($patientArr['marital_status']=="Married"){ echo "selected";} ?>>Married</option> 
				<option value="Other" <?php if($patientArr['marital_status']=="Other"){ echo "selected";} ?>>Other</option> 
			  </select>
          </div> 
           </div> 
	<div class="form-group"> 
          <label for="aadhar_card_no" class="col-md-8 control-label">Aadhar Card No</label> 
          <div class="col-md-12"> 
           <input type="text" name="aadhar_card_no" value="<?php echo ($this->input->post('aadhar_card_no') ? $this->input->post('aadhar_card_no') : $patientArr['aadhar_card_no']); ?>" class="form-control" id="aadhar_card_no"  oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="12"/> 
          </div> 
           </div>
	<div class="form-group"> 
          <label for="aadhar_card_no" class="col-md-8 control-label">Email</label> 
          <div class="col-md-12"> 
            <input type="email" name="email_address" value="<?php echo ($this->input->post('email_address') ? $this->input->post('email_address') : $patientArr['email_address']); ?>" class="form-control" id="email_address"/> 
          </div> 
           </div>
		<div class="form-group"> 
          <label for="occupation" class="col-md-8 control-label">Occupation</label> 
          <div class="col-md-12"> 
           <input type="text" name="occupation" value="<?php echo ($this->input->post('occupation') ? $this->input->post('occupation') : $patientArr['occupation']); ?>" class="form-control" id="occupation"   oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g, '');" maxlength="70"/> 
          </div> 
           </div>
	 <div class="form-group"> 
			 <div class="form-group"> 
           <label for="Remarks" class="col-md-8 control-label">Addiction</label> 
		    <div class="form_checkbox col-md-12">
			<?php //$addiction=unserialize($patientArr['addiction']); ?>
      <?php
					$addiction = unserialize($patientArr['addiction']);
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
		 <div class="form-group">
			 <label for="patient_type" class="col-md-8 control-label">Patient Type</label>
          <div class="col-md-12"> 			 
            <?php
             $this->CI->load->model('Branch_model');
				     $panelArr = $this->CI->Branch_model->get_all_panel();
             ?> 
			    <select name="patient_type"  id="patient_type"  class="form-control"> 
				  <?php
				  for($i=0;$i<count($panelArr);$i++){
					?><option value="<?=$panelArr[$i]['name']?>"><?=$panelArr[$i]['name']?></option>
					<?php }	?>			
			    </select>
			   </div>
		   </div> 
			 <div class="form-group">
				 <label for="patient_sub_type" class="col-md-8 control-label">Patient Sub Type</label> 
                  <div class="col-md-12"> 				 
				   <select name="patient_sub_type"  id="patient_sub_type"  class="form-control"> 
					<option value="">--Select--</option>
					<option value="IN Service" <?php if($patientArr['patient_sub_type']=='IN Service'){ echo "selected";} ?>>IN Service</option>
					<option value="Pensioner" <?php if($patientArr['patient_sub_type']=='Pensioner'){ echo "selected";} ?>>Pensioner</option> 
					<option value="Autonomous" <?php if($patientArr['patient_sub_type']=='Autonomous'){ echo "selected";} ?>>Autonomous</option> 
				   </select>
				  </div>
			  </div> 
			  <div class="form-group">
				 <label for="benificiary_id" class="col-md-8 control-label">Benificiary ID</label> 
                  <div class="col-md-12"> 				 
				  <input type="text" name="benificiary_id" value="<?php echo ($this->input->post('benificiary_id') ? $this->input->post('benificiary_id') : $patientArr['benificiary_id']); ?>" class="form-control" id="benificiary_id" /> 
			  </div>   
		     </div>
			  <div class="form-group"   id="attachment_box">
				<label for="Attachment" class="col-md-8 control-label">New Attachment <span class="small">(max size 2mb)</span></label> 
				 <div class="col-md-12">
			    <input type="file" name="attachment[]"  id="attachment" value="<?php echo ($this->input->post('attachment') ? $this->input->post('attachment') : ''); ?>" class="form-control-file" multiple> 
			   <br><?php if($patientArr['attachment']){			
			         $attachment=unserialize($patientArr['attachment']); 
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
		 <div class="col-md-4"> 
		  <div class="form-group"> 
          <label for="insurance_company" class="col-md-8 control-label">Insurance Company</label> 
          <div class="col-md-12"> 
           <input type="text" name="insurance_company" value="<?php echo ($this->input->post('insurance_company') ? $this->input->post('insurance_company') : $patientArr['insurance_company']); ?>" class="form-control" id="insurance_company" /> 
          </div> 
           </div>
		<div class="form-group"> 
          <label for="ayush_covered" class="col-md-8 control-label">Ayush Covered</label> 
          <div class="col-md-12"> 
		   <select name="ayush_covered"  id="ayush_covered"  class="form-control"> 
					<option value="">--Select--</option>
					<option value="Yes" <?php if($patientArr['ayush_covered']=='Yes'){ echo "selected";} ?>>Yes</option>
					<option value="No" <?php if($patientArr['ayush_covered']=='No'){ echo "selected";} ?>>No</option> 
				   </select>
		  </div> 
         </div>
		  <div class="form-group"> 
          <label for="height" class="col-md-8 control-label">Height   (in feet ' inches") Ex: 5'8"</label> 
          <div class="col-md-12"> 
           <input type="text" name="height" value="<?php echo ($this->input->post('height') ? $this->input->post('height') : $patientArr['height']); ?>" class="form-control" id="height"   oninput="this.value = this.value.replace(/[^0-9.'&quot;]/g, '');" maxlength="8" /> 
          </div> 
           </div>
		<div class="form-group"> 
          <label for="weight" class="col-md-8 control-label">Weight</label> 
          <div class="col-md-12"> 
           <input type="text" name="weight" value="<?php echo ($this->input->post('weight') ? $this->input->post('weight') : $patientArr['weight']); ?>" class="form-control" id="weight"   oninput="this.value=this.value.replace(/[^0-9.]/g,'');" maxlength="8" /> 
          </div> 
           </div>
		 <div class="form-group"> 
          <label for="	blood_group" class="col-md-8 control-label">Blood Group</label> 
          <div class="col-md-12"> 
		   <select name="blood_group" id="blood_group" class="form-control">
		        <option value="">--Select--</option>
				<option value="A+" <?php if($patientArr['blood_group']=="A+"){ echo "selected";} ?>>A+</option>
				<option value="A-" <?php if($patientArr['blood_group']=="A-"){ echo "selected";} ?>>A-</option>
				<option value="B+" <?php if($patientArr['blood_group']=="B+"){ echo "selected";} ?>>B+</option>
				<option value="B-" <?php if($patientArr['blood_group']=="B-"){ echo "selected";} ?>>B-</option>
				<option value="O+" <?php if($patientArr['blood_group']=="O+"){ echo "selected";} ?>>O+</option>
				<option value="O-" <?php if($patientArr['blood_group']=="O-"){ echo "selected";} ?>>O-</option>
				<option value="AB+" <?php if($patientArr['blood_group']=="AB+"){ echo "selected";} ?>>AB+</option>
				<option value="AB-" <?php if($patientArr['blood_group']=="AB-"){ echo "selected";} ?>>AB-</option>						
			</select>
          </div> 
           </div>
		 <div class="form-group"> 
          <label for="allergies" class="col-md-8 control-label">Allergies</label> 
          <div class="col-md-12"> 
           <!-- <input type="text" name="allergies" value="<?php //echo ($this->input->post('allergies') ? $this->input->post('allergies') : $patientArr['allergies']); ?>" class="form-control" id="allergies" />  -->
           <?php
						$selectedAllergy = $this->input->post('allergies') ? $this->input->post('allergies') : $patientArr['allergies'];
						?>
						<select name="allergies" id="allergies" class="form-control" required>
							<option value="">--- Select ----</option>
							<option value="yes" <?= ($selectedAllergy === 'yes') ? 'selected' : '' ?>>Yes</option>
							<option value="no" <?= ($selectedAllergy === 'no') ? 'selected' : '' ?>>No</option>
						</select>
          </div> 
           </div>
		<div class="form-group"> 
          <label for="surgeries" class="col-md-8 control-label">Surgeries</label> 
          <div class="col-md-12"> 
           <!-- <input type="text" name="surgeries" value="<?php //echo ($this->input->post('surgeries') ? $this->input->post('surgeries') : $patientArr['surgeries']); ?>" class="form-control" id="surgeries" /> -->
           <?php
							$selectedSurgery = $this->input->post('surgeries') ? $this->input->post('surgeries') : $patientArr['surgeries'];
						?>
						<select name="surgeries" id="surgeries" class="form-control" required>
							<option value="">--- Select ----</option>
							<option value="yes" <?= ($selectedSurgery === 'yes') ? 'selected' : '' ?>>Yes</option>
							<option value="no" <?= ($selectedSurgery === 'no') ? 'selected' : '' ?>>No</option>
						</select> 
          </div> 
           </div>	
		<div class="form-group"> 
          <label for="diet_type" class="col-md-8 control-label">Diet Type</label> 
          <div class="col-md-12"> 
		   <select name="diet_type" id="diet_type" class="form-control" required>
		        <option value="Veg" <?php if($patientArr['diet_type']=="Veg"){ echo "selected";} ?>>Veg</option>
				<option value="Non-Veg" <?php if($patientArr['diet_type']=="Non-Veg"){ echo "selected";} ?>>Non-Veg</option>
				<option value="Vegetarian" <?php if($patientArr['diet_type']=="Vegetarian"){ echo "selected";} ?>>Vegetarian</option>
				<option value="Non Vegetarian" <?php if($patientArr['diet_type']=="Non Vegetarian"){ echo "selected";} ?>>Non Vegetarian</option>
				<option value="Eggetarian" <?php if($patientArr['diet_type']=="Eggetarian"){ echo "selected";} ?>>Eggetarian</option>
				<option value="Vegan" <?php if($patientArr['diet_type']=="Vegan"){ echo "selected";} ?>>Vegan</option>
				<option value="Others" <?php if($patientArr['diet_type']=="Others"){ echo "selected";} ?>>Others</option>
			</select>
          </div> 
           </div>
		 
		 </div>
     </div>
	  <h5 class="font-20 mt-15 mb-1">Family Details</h5>
	 <div class="row">	
        <div class="col-md-2">	 
	     <div class="form-group"> 
          <label for="guardian_name" class="col-md-12 control-label">Father/Guardian</label> 
          <div class="col-md-12"> 
           <input type="text" name="guardian_name" value="<?php echo ($this->input->post('guardian_name') ? $this->input->post('guardian_name') : $patientArr['guardian_name']); ?>" class="form-control" id="guardian_name"  oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g, '');"  maxlength="70" /> 
          </div> 
        </div>
		</div>
		 <div class="col-md-2">
		<div class="form-group"> 
          <label for="guardian_mobile" class="col-md-8 control-label">Mobile</label> 
          <div class="col-md-12"> 
           <input type="text" name="guardian_mobile" value="<?php echo ($this->input->post('guardian_mobile') ? $this->input->post('guardian_mobile') : $patientArr['guardian_mobile']); ?>" class="form-control" id="guardian_mobile"  oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="10"/> 
          </div> 
        </div>
		</div>
		 <div class="col-md-2">
		<div class="form-group"> 
          <label for="guardian_age" class="col-md-8 control-label">Age</label> 
          <div class="col-md-12"> 
           <input type="number" name="guardian_age" value="<?php echo ($this->input->post('guardian_age') ? $this->input->post('guardian_age') : $patientArr['guardian_age']); ?>" class="form-control" id="guardian_age"   oninput="validity.valid||(value='');" maxlength="3" min="1" max="120"  /> 
          </div> 
        </div>
		</div>
		 <div class="col-md-3">
		<div class="form-group"> 
          <label for="guardian_occupation	" class="col-md-8 control-label">Occupation	</label> 
          <div class="col-md-12"> 
           <input type="text" name="guardian_occupation" value="<?php echo ($this->input->post('guardian_occupation') ? $this->input->post('guardian_occupation') : $patientArr['guardian_occupation']); ?>" class="form-control" id="guardian_occupation"   oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g, '');" maxlength="70" /> 
          </div> 
        </div>
		</div>
		 <div class="col-md-3">
		<div class="form-group"> 
          <label for="guardian_medical_history" class="col-md-8 control-label">Medical History	</label> 
          <div class="col-md-12"> 
           <input type="text" name="guardian_medical_history" value="<?php echo ($this->input->post('guardian_medical_history') ? $this->input->post('guardian_medical_history') : $patientArr['guardian_medical_history']); ?>" class="form-control" id="guardian_medical_history"    oninput="this.value = this.value.replace(/[^a-zA-Z0-9\s]/g, '');"  maxlength="250" /> 
          </div> 
        </div>
	  </div>
	  </div>
	   <div class="row">	
        <div class="col-md-2">	 
	     <div class="form-group"> 
          <label for="guardian_name2" class="col-md-12 control-label">Mother/Guardian</label> 
          <div class="col-md-12"> 
           <input type="text" name="guardian_name2" value="<?php echo ($this->input->post('guardian_name2') ? $this->input->post('guardian_name2') : $patientArr['guardian_name2']); ?>" class="form-control" id="guardian_name2"  oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g, '');"  maxlength="70" /> 
          </div> 
        </div>
		</div>
		 <div class="col-md-2">
		<div class="form-group"> 
          <label for="guardian_mobile2" class="col-md-8 control-label">Mobile</label> 
          <div class="col-md-12"> 
           <input type="text" name="guardian_mobile2" value="<?php echo ($this->input->post('guardian_mobile2') ? $this->input->post('guardian_mobile2') : $patientArr['guardian_mobile2']); ?>" class="form-control" id="guardian_mobile2"  oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="10"/> 
          </div> 
        </div>
		</div>
		 <div class="col-md-2">
		<div class="form-group"> 
          <label for="guardian_age2" class="col-md-8 control-label">Age</label> 
          <div class="col-md-12"> 
           <input type="number" name="guardian_age2" value="<?php echo ($this->input->post('guardian_age2') ? $this->input->post('guardian_age2') : $patientArr['guardian_age2']); ?>" class="form-control" id="guardian_age2"   oninput="validity.valid||(value='');" maxlength="3" min="1" max="120"  /> 
          </div> 
        </div>
		</div>
		 <div class="col-md-3">
		<div class="form-group"> 
          <label for="guardian_occupation2" class="col-md-8 control-label">Occupation</label> 
          <div class="col-md-12"> 
           <input type="text" name="guardian_occupation2" value="<?php echo ($this->input->post('guardian_occupation2') ? $this->input->post('guardian_occupation2') : $patientArr['guardian_occupation2']); ?>" class="form-control" id="guardian_occupation2"    oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g, '');" maxlength="70"/> 
          </div> 
        </div>
		</div>
		 <div class="col-md-3">
		<div class="form-group"> 
          <label for="guardian_medical_histor2y" class="col-md-8 control-label">Medical History</label> 
          <div class="col-md-12"> 
           <input type="text" name="guardian_medical_history2" value="<?php echo ($this->input->post('guardian_medical_history2') ? $this->input->post('guardian_medical_history2') : $patientArr['guardian_medical_history2']); ?>" class="form-control" id="guardian_medical_history2"    oninput="this.value = this.value.replace(/[^a-zA-Z0-9\s]/g, '');"  maxlength="250" /> 
          </div> 
        </div>
	  </div>
	  </div>
	   <div class="row"> 
	    <div class="col-md-2">
	     <div class="form-group"> 
          <label for="spouse_name" class="col-md-12 control-label">Spouse's Name</label> 
          <div class="col-md-12"> 
           <input type="text" name="spouse_name" value="<?php echo ($this->input->post('spouse_name') ? $this->input->post('spouse_name') : $patientArr['spouse_name']); ?>" class="form-control" id="spouse_name"  oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g, '');" maxlength="100" /> 
          </div> 
        </div>
		</div>
		 <div class="col-md-2">
		<div class="form-group"> 
          <label for="spouse_mobile" class="col-md-8 control-label">Mobile</label> 
          <div class="col-md-12"> 
           <input type="text" name="spouse_mobile" value="<?php echo ($this->input->post('spouse_mobile') ? $this->input->post('spouse_mobile') : $patientArr['spouse_mobile']); ?>" class="form-control" id="spouse_mobile"  oninput="this.value=this.value.replace(/[^0-9]/g,'');"  maxlength="10"/> 
          </div> 
        </div>
		</div>
		<div class="col-md-2">
		<div class="form-group"> 
          <label for="spouse_age" class="col-md-8 control-label">Age</label> 
          <div class="col-md-12"> 
           <input type="number" name="spouse_age" value="<?php echo ($this->input->post('spouse_age') ? $this->input->post('spouse_age') : $patientArr['spouse_age']); ?>" class="form-control" id="spouse_age" oninput="validity.valid||(value='');" maxlength="3" min="1" max="120" /> 
          </div> 
        </div>
		</div>
		<div class="col-md-3">
		<div class="form-group"> 
          <label for="spouse_occupation" class="col-md-8 control-label">Occupation</label> 
          <div class="col-md-12"> 
           <input type="text" name="spouse_occupation" value="<?php echo ($this->input->post('spouse_occupation') ? $this->input->post('spouse_occupation') : $patientArr['spouse_occupation']); ?>" class="form-control" id="spouse_occupation"   oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g, '');" maxlength="70" /> 
          </div> 
        </div>
		</div>
		<div class="col-md-3">
	    <div class="form-group"> 
          <label for="guardian_medical_history2" class="col-md-8 control-label">Medical History	</label> 
          <div class="col-md-12"> 
           <input type="text" name="guardian_medical_history2" value="<?php echo ($this->input->post('guardian_medical_history2') ? $this->input->post('guardian_medical_history2') : $patientArr['guardian_medical_history2']); ?>" class="form-control" id="guardian_medical_history2"    oninput="this.value = this.value.replace(/[^a-zA-Z0-9\s]/g, '');"  maxlength="250"  /> 
          </div> 
         </div>
		</div>
	  </div>
	   <div class="row"> 
	   <div class="col-md-3">
	    <div class="form-group"> 
          <label for="family_address" class="col-md-8 control-label">Family Address</label> 
          <div class="col-md-12"> 
           <input type="text" name="family_address" value="<?php echo ($this->input->post('family_address') ? $this->input->post('family_address') : $patientArr['family_address']); ?>" class="form-control" id="family_address"  maxlength="200"/> 
          </div> 
        </div>
		</div>
		<div class="col-md-3">
		<div class="form-group"> 
          <label for="family_city" class="col-md-8 control-label">City</label> 
          <div class="col-md-12"> 
           <input type="text" name="family_city" value="<?php echo ($this->input->post('family_city') ? $this->input->post('family_city') : $patientArr['family_city']); ?>" class="form-control" id="family_city"    oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g, '');"  maxlength="70" /> 
          </div> 
        </div>
		</div>
		<div class="col-md-3">
		<div class="form-group"> 
          <label for="family_state" class="col-md-8 control-label">State</label> 
          <div class="col-md-12"> 
           <input type="text" name="family_state" value="<?php echo ($this->input->post('family_state') ? $this->input->post('family_state') : $patientArr['family_state']); ?>" class="form-control" id="family_state"   oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g, '');"  maxlength="70" /> 
          </div> 
        </div>
	   </div>
	  </div>
	 
	   <div class="row"> 
	  <div class="col-md-12">
	   <div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success"><?php if(empty($patientArr['id'])){?>Save<?php }else{?>Update<?php } ?></button>
    </div>
	</div>
	</div>
</div>
	 
 
 
 
</div>
</div>	
<?php echo form_close(); ?>
<?php include('confirm_modal.php'); ?>
<?php include('patient_document_modal.php'); ?>
<!--End of Form to save data//-->	
<!--JQuery-->
<script>
	$( ".datepicker" ).datepicker({
		dateFormat: "yy-mm-dd", 
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		minDate:0,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
	});
  $(document).ready(function() {
		//$("body").on("contextmenu",function(){
		//return false;
		//}); 
		$('#ad_Checkbox5').change(function() {
			if ($(this).is(':checked')) {
				$('#other_addiction_box').show();
			} else {
				$('#other_addiction_box').hide();
				$('input[name="addiction_other"]').val('');
			}
    	});
		
		 function toggleAttachmentBox() {
        var selected = $('#patient_type').val().trim().toUpperCase();
        if (selected === 'NORMAL') {
            $('#attachment_box').hide();
        } else {
            $('#attachment_box').show();
        }
    }

    // Initial check on page load
    toggleAttachmentBox();

    // Trigger on change
    $('#patient_type').change(function () {
        toggleAttachmentBox();
    });

	});
</script> 
			