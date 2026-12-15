<h5 class="font-20 mb-1">Confirm Request</h5>
<!--Form to save data-->
<?php echo form_open_multipart('clinic/lead/registration/'.$lead['id'],array("class"=>"form-horizontal")); ?>
<div class="card">
   <div class="card-body">
	  <div class="form-group">
           <div class="row">
           <div class="col-md-3">
		   <label for="contact_number" class="control-label">Contact Number <span class="text-danger">*</span></label>
		   <input type="text" name="contact_number" value="<?php echo ($this->input->post('contact_number') ? $this->input->post('contact_number') : $lead['contact_number']); ?>" class="form-control" id="register_contact_number"  oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="10" required>
		   <span class="error_input" id="phone_error"></span>
		   </div>
		   <div class="col-md-3">
            <label for="aadhar_card_no" class="control-label">Aadhar Card No</label>
			 <input type="number" name="aadhar_card_no" value="<?php echo ($this->input->post('aadhar_card_no') ? $this->input->post('aadhar_card_no') : ''); ?>" class="form-control" id="aadhar_card_no"/>
			 <span class="error_input" id="adhar_error"></span>
         </div>
		   <div class="col-md-6">
           <div class="row">
		   <?php
			$branchId=$this->session->userdata('login_branch');
            if($branchId==0){ $colClass='col-md-4'; }else{ $colClass='col-md-6'; }
			if($branchId==0){
		   ?>
		    <div class="<?php echo $colClass; ?>">
		   <label for="Branch" class="control-label">Branch <span class="text-danger">*</span></label>
          <?php
             $this->CI =& get_instance();
             $this->CI->load->database();
             $this->CI->load->model('Branch_model');
             $dataArr = $this->CI->Branch_model->get_clinic_access_branch_list();
          ?>
          <select name="branch_id"  id="branch_id"  class="form-control" required>
            <option value="">--Select--</option>
            <?php
             for($i=0;$i<count($dataArr);$i++)
             {
            ?>
            <option value="<?=$dataArr[$i]['id']?>" <?php if($this->input->post('branch_id')==$dataArr[$i]['id']){ echo "selected";} ?>><?=$dataArr[$i]['name']?></option>
            <?php
             }
            ?>
          </select>
           </div>
		   <?php }else{ ?>
	       <input name="branch_id" type="hidden" value="<?php echo $branchId;?>">
	       <?php } ?>

		    <div class="<?php echo $colClass; ?>">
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
			  <div class="<?php echo $colClass; ?>">
			  <label for="Doctor" class="control-label">Doctor OPD Fee's <span class="text-danger">*</span></label>
			  <input type="text" name="doctor_fee" value="" class="form-control" id="doctor_fee" required>
			  </div>
			  </div></div>
		   </div>
        </div>

           <div class="form-group">
             <div class="row">
           <div class="col-md-6">
		    <label for="Patient" class="control-label">Patient Name <span class="text-danger">*</span></label>
			 <div class="row">
			 <div class="col-md-3">
		   <select name="prefix"  id="prefix"  class="form-control" required>
            <option value="">----Select----</option>
			<option value="Mr">Mr</option>
            <option value="Mrs">Mrs</option>
			<option value="Ms">Ms.</option>
			<option value="Master">Master</option>
			<option value="Baby">Baby</option>
			<option value="">None</option>
          </select>
		  </div>
		  <div class="col-md-9">
           <input type="text" name="patient" value="<?php echo ($this->input->post('patient') ? $this->input->post('patient') : $lead['patient_name']); ?>" class="form-control" id="patient" required>
           </div>
		   </div>
		   </div>
		   <div class="col-md-6">
		   <label for="parent_name" class="control-label">Father's/Husband's Name/C/O <span class="text-danger">*</span></label>
		   <input type="text" name="parent_name" value="<?php echo ($this->input->post('parent_name') ? $this->input->post('parent_name') : $lead['parent_name']); ?>" class="form-control" id="parent_name" required>
		   </div>
		   </div>
           </div>
		     <div class="form-group">
             <div class="row">
            <div class="col-md-3">
		    <label for="gender" class="control-label">Gender <span class="text-danger">*</span></label>
            <select name="gender"  id="gender"  class="form-control" required>
			<option value="">--Select--</option>
            <option value="Male" <?php if($lead['gender']=='male') echo "selected"; ?>>Male</option>
            <option value="Female" <?php if($lead['gender']=='female') echo "selected"; ?>>Female</option>
		  </select>
		   </div>
           <div class="col-md-3">
		    <label for="patient_age" class="control-label">Age <span class="text-danger">*</span></label>
           <input type="text" name="patient_age" value="<?php echo ($this->input->post('patient_age') ? $this->input->post('patient_age') : $lead['age']); ?>" class="form-control" id="patient_age" required>
		   </div>
		   <div class="col-md-3">
		    <label for="pin_code" class="control-label">Pin Code <span class="text-danger">*</span></label>
           <input type="text" name="pin_code" value="<?php echo ($this->input->post('pin_code') ? $this->input->post('pin_code') : ''); ?>" class="form-control" id="pin_code" oninput="this.value=this.value.replace(/[^0-9]/g,'');" autocomplete="off" required>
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
			  </select>
		   </div>
	    <div class="col-md-3">
		   <label for="tehsil" class="control-label">Tehsil <span class="text-danger">*</span></label>
		   <select name="tehsil"  id="patient_tehsil"  class="form-control" required>
			  </select>
		   </div>
	     <div class="col-md-3">
		   <label for="area" class="control-label">Area <span class="text-danger">*</span></label>
		   <select name="area"  id="patient_area"  class="form-control" required>
			 <option value="">--Select--</option>
			</select>
		   </div>
		   </div>
           </div>

         <div class="form-group">
		  <div class="row">
		   <div class="col-md-3">
		    <label for="address" class="control-label">Address <span class="text-danger">*</span></label>
           <input type="text" name="address" value="<?php echo ($this->input->post('address') ? $this->input->post('address') : $lead['address']); ?>" class="form-control" id="address" required>
		   </div>
           <div class="col-md-3">
		    <label for="email_address" class="control-label">Email Address</label>
           <input type="email" name="email_address" value="<?php echo ($this->input->post('email_address') ? $this->input->post('email_address') : $lead['email']); ?>" class="form-control" id="email_address">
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
		   <div class="col-md-3">
            <label for="occupation" class="control-label">Occupation <span class="text-danger">*</span></label>
			<input type="text" name="occupation" value="<?php echo ($this->input->post('occupation') ? $this->input->post('occupation') : ''); ?>" class="form-control" id="occupation" required>
          </div>
		   </div>
           </div>
		<div class="form-group">
		  <div class="row">
		  <div class="col-md-3">
            <label for="whatsapp_no" class="control-label">Whatsapp No</label> <input type="checkbox" id="copyContact" name="copyContact" value="1"> Same as conatct number
			<input type="text" name="whatsapp_no" value="<?php echo ($this->input->post('whatsapp_no') ? $this->input->post('whatsapp_no') : ''); ?>" class="form-control" id="whatsapp_no">
          </div>

          <?php
              if(!empty($lead['field_user_name'])) {
                  $referralUserName = $lead['field_user_name'];
              } else if(!empty($lead['doctor_name'])) {
                  $referralUserName = $lead['doctor_name'];
              } else {
                  $referralUserName = 'N\A';
              }
              ?>
              <div class="col-md-3">
                 <label for="added_by" class="control-label">Refer By<span class="text-danger">*</span></label>
       			     <input type="text" name="refer_by" value="<?php echo ($this->input->post('refer_by') ? $this->input->post('refer_by') : $referralUserName); ?>" class="form-control" id="added_by">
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
		    <div class="form-group">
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
					<option value="NORMAL" <?php if($lead['patient_type']=='NORMAL') echo 'selected'; ?>>NORMAL</option>
					<option value="CGHS" <?php if($lead['patient_type']=='CGHS') echo 'selected'; ?>>CGHS</option>
					<option value="DGHS" <?php if($lead['patient_type']=='DGHS') echo 'selected'; ?>>DGHS</option>
					<option value="CAPF" <?php if($lead['patient_type']=='CAPF') echo 'selected'; ?>>CAPF</option>
					<option value="RGHS" <?php if($lead['patient_type']=='RGHS') echo 'selected'; ?>>RGHS</option>
					<option value="NDMC" <?php if($lead['patient_type']=='NDMC') echo 'selected'; ?>>NDMC</option>
                    <option value="DDA" <?php if($lead['patient_type']=='DDA') echo 'selected'; ?>>DDA</option>
                    <option value="CBSE" <?php if($lead['patient_type']=='CBSE') echo 'selected'; ?>>CBSE</option>
                    <option value="ECHS" <?php if($lead['patient_type']=='ECHS') echo 'selected'; ?>>ECHS</option>
                    <option value="DJB" <?php if($lead['patient_type']=='DJB') echo 'selected'; ?>>DJB</option>
					<option value="Punjab Govt Employees" <?php if($lead['patient_type']=='Punjab Govt Employees') echo 'selected'; ?>>Punjab Govt Employees</option>
					<option value="Himachal Govt Employees" <?php if($lead['patient_type']=='Himachal Govt Employees') echo 'selected'; ?>>Himachal Govt Employees</option>
					<option value="TPA" <?php if($lead['patient_type']=='TPA') echo 'selected'; ?>>TPA</option>
					<option value="BIS" <?php if($patientArr['patient_type']=='BIS'){ echo "selected";} ?>>BIS</option>
                    <option value="CWC" <?php if($patientArr['patient_type']=='CWC'){ echo "selected";} ?>>CWC</option>
					<option value="CBSE" <?php if($patientArr['patient_type']=='CBSE'){ echo "selected";} ?>>CBSE</option>
				  </select>
			   </div>
			    <div class="col-md-6" id="section_patient_type" <?php if($lead['patient_type']=='NORMAL') echo 'style="display:none"'; ?>>
				 <div class="row">
			   <div class="col-md-4">
				 <label for="patient_sub_type" class="control-label">Patient Sub Type</label>
				 <select name="patient_sub_type"  id="patient_sub_type"  class="form-control">
					<option value="">--Select--</option>
					<option value="IN Service" <?php if($lead['patient_sub_type']=='IN-Service') echo 'selected'; ?>>IN Service</option>
					<option value="Pensioner" <?php if($lead['patient_sub_type']=='Pensioner') echo 'selected'; ?>>Pensioner</option>
					<option value="Autonomous" <?php if($lead['patient_sub_type']=='Autonomous') echo 'selected'; ?>>Autonomous</option>
				  </select>
			  </div>
               <div class="col-md-4">
				 <label for="scheme_type" class="control-label">Type</label>
				 <select name="scheme_type"  id="scheme_type"  class="form-control">
					<option value="">--Select--</option>
					<!-- <option value="cash">Cash</option>
					<option value="credit">Credit</option> -->
					<option value="Reimbursement">Reimbursement</option>
					<option value="Cashless">Cashless</option>
				  </select>
			  </div>
			  <div class="col-md-4">
				 <label for="benificiary_id" class="control-label">Benificiary ID</label>
				  <input type="text" name="benificiary_id" value="<?php echo $lead['benificiary_id']; ?>" class="form-control" id="benificiary_id" />
			  </div>

			</div>
			</div>
             <div class="col-md-6" id="section_patient_insurance" style="display:none;">
				 <div class="row">
			   <div class="col-md-4">
				 <label for="insurance_company" class="control-label">Insurance Company</label>
                <input type="text" name="insurance_company" value="" class="form-control" id="insurance_company" />
			  </div>
			  <div class="col-md-4">
				 <label for="ayush_covered" class="control-label">Ayush Covered</label>
				 <select name="ayush_covered"  id="ayush_covered"  class="form-control">
					<option value="">--Select--</option>
					<option value="Yes">Yes</option>
					<option value="No">No</option>
				  </select>
			  </div>
			  <div class="col-md-4">
				 <label for="scheme_type" class="control-label">Type</label>
				 <select name="scheme_type2"  id="scheme_type2"  class="form-control">
					<option value="">--Select--</option>
					<!-- <option value="cash">Cash</option>
					<option value="credit">Credit</option> -->
					<option value="Reimbursement">Reimbursement</option>
					<option value="Cashless">Cashless</option>
				  </select>
			  </div>
			</div>
			</div>
             <div class="col-md-3">
				<label for="Attachment" class="control-label">Attachment <span class="small">(max size 2mb each file)</span></label>
			    <input type="file" name="attachment[]"  id="attachment" value="<?php echo ($this->input->post('attachment') ? $this->input->post('attachment') : ''); ?>" class="form-control-file" multiple>
			   </div>
		    </div>
		  </div>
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
		      <div class="tabs">
			  <ul class="tabs-list">
				 <li class="active"><a href="#tab1">Medical Details</a></li>
				 <li ><a href="#tab2">Family Details</a></li>
			  </ul>
			  <div id="tab1" class="tab active">
				    <div class="form-group">
					 <div class="row">
					   <div class="col-md-4">
						 <label for="height" class="control-label">Height (in cms)</label>
					     <input type="text" name="height" value="<?php echo ($this->input->post('height') ? $this->input->post('height') : ''); ?>" class="form-control" id="height" />
					   </div>
					   <div class="col-md-4">
					     <label for="weight" class="control-label">Weight</label>
					     <input type="text" name="weight" value="<?php echo ($this->input->post('weight') ? $this->input->post('weight') : ''); ?>" class="form-control" id="weight" />
					   </div>
						<div class="col-md-4">
					      <label for="father" class="control-label">Blood Group</label>
					        <select name="bloodgroup" id="bloodgroup" class="form-control">
								<option value="">--- Select ----</option>
								<option value="A+">A+</option>
								<option value="A-">A-</option>
								<option value="B+">B+</option>
								<option value="B-">B-</option>
								<option value="O+">O+</option>
								<option value="O-">O-</option>
								<option value="AB+">AB+</option>
								<option value="AB-">AB-</option>
							</select>
					   </div>
				   </div>
				   </div>
				    <div class="form-group">
					 <div class="row">
					   <div class="col-md-4">
						 <label for="allergies" class="control-label">Allergies</label>
					     <input type="text" name="allergies" value="<?php echo ($this->input->post('allergies') ? $this->input->post('allergies') : ''); ?>" class="form-control" id="allergies" />
					   </div>
					   <div class="col-md-4">
					     <label for="surgeries" class="control-label">Any Surgeries</label>
					     <input type="text" name="surgeries" value="<?php echo ($this->input->post('surgeries') ? $this->input->post('surgeries') : ''); ?>" class="form-control" id="surgeries" />
					   </div>
						<div class="col-md-4">
					      <label for="diet_type" class="control-label">Diet Type <span class="text-danger">*</span></label>
					     <select name="diet_type" id="diet_type" class="form-control" required>
								<option value="">--- Select ----</option>
								<option value="Veg">Veg</option>
								<option value="Non-Veg">Non-Veg</option>
							</select>
					   </div>
				   </div>
				   </div>
				    <div class="form-group">
					 <div class="row">
					   <div class="col-md-4">
						 <label for="blood_pressure" class="control-label">Blood Pressure</label>
					     <input type="text" name="blood_pressure" value="<?php echo ($this->input->post('blood_pressure') ? $this->input->post('blood_pressure') : ''); ?>" class="form-control" id="blood_pressure" placeholder="SYS-DIA" />
					   </div>
					   <div class="col-md-4">
					     <label for="sugar_level" class="control-label">Sugar Level</label>
					     <input type="text" name="sugar_level" value="<?php echo ($this->input->post('sugar_level') ? $this->input->post('sugar_level') : ''); ?>" class="form-control" id="sugar_level" />
					   </div>
						<div class="col-md-4">
					      <label for="temperature" class="control-label">Temperature</label>
					     <input type="text" name="temperature" value="<?php echo ($this->input->post('temperature') ? $this->input->post('temperature') : ''); ?>" class="form-control" id="temperature" />
					   </div>
				   </div>
				   </div>
			  </div>
			  <div id="tab2" class="tab">
				 <div class="form-group">
					 <div class="row">
					   <div class="col-md-3">
						 <label for="guardian_name" class="control-label">Father's/Guardian's Name</label>
					     <input type="text" name="guardian_name" value="<?php echo ($this->input->post('guardian_name') ? $this->input->post('guardian_name') : ''); ?>" class="form-control" id="guardian_name" />
					   </div>
					   <div class="col-md-2">
					     <label for="guardian_mobile" class="control-label">Father's/Guardian's Mobile</label>
					     <input type="text" name="guardian_mobile" value="<?php echo ($this->input->post('guardian_mobile') ? $this->input->post('guardian_mobile') : ''); ?>" class="form-control" id="guardian_mobile" />
					   </div>
					   <div class="col-md-1">
					     <label for="guardian_age" class="control-label">Age</label>
					     <input type="text" name="guardian_age" value="<?php echo ($this->input->post('guardian_age') ? $this->input->post('guardian_age') : ''); ?>" class="form-control" id="guardian_age" />
					   </div>
						<div class="col-md-2">
					      <label for="guardian_occupation" class="control-label">Occupation</label>
					     <input type="text" name="guardian_occupation" value="<?php echo ($this->input->post('guardian_occupation') ? $this->input->post('guardian_occupation') : ''); ?>" class="form-control" id="guardian_occupation" />
					   </div>
					   <div class="col-md-4">
					      <label for="guardian_medical_history" class="control-label">Medical History</label>
					     <input type="text" name="guardian_medical_history" value="<?php echo ($this->input->post('guardian_medical_history') ? $this->input->post('guardian_medical_history') : ''); ?>" class="form-control" id="guardian_medical_history" />
					   </div>
				   </div>
				   </div>
				    <div class="form-group">
					 <div class="row">
					   <div class="col-md-3">
						 <label for="guardian_name2" class="control-label">Mother's Name</label>
					     <input type="text" name="guardian_name2" value="<?php echo ($this->input->post('guardian_name2') ? $this->input->post('guardian_name2') : ''); ?>" class="form-control" id="guardian_name2" />
					   </div>
					   <div class="col-md-2">
					     <label for="guardian_mobile2" class="control-label">Mother's Mobile</label>
					     <input type="text" name="guardian_mobile2" value="<?php echo ($this->input->post('guardian_mobile2') ? $this->input->post('guardian_mobile2') : ''); ?>" class="form-control" id="guardian_mobile2" />
					   </div>
					   <div class="col-md-1">
					     <label for="guardian_age2" class="control-label">Age</label>
					     <input type="text" name="guardian_age2" value="<?php echo ($this->input->post('guardian_age2') ? $this->input->post('guardian_age2') : ''); ?>" class="form-control" id="guardian_age2" />
					   </div>
						<div class="col-md-2">
					      <label for="guardian_occupation2" class="control-label">Occupation</label>
					     <input type="text" name="guardian_occupation2" value="<?php echo ($this->input->post('guardian_occupation2') ? $this->input->post('guardian_occupation2') : ''); ?>" class="form-control" id="guardian_occupation2" />
					   </div>
					   <div class="col-md-4">
					      <label for="guardian_medical_history2" class="control-label">Medical History</label>
					     <input type="text" name="guardian_medical_history2" value="<?php echo ($this->input->post('guardian_medical_history2') ? $this->input->post('guardian_medical_history2') : ''); ?>" class="form-control" id="guardian_medical_history2" />
					   </div>
				   </div>
				   </div>
				   <div class="form-group">
					 <div class="row">
					   <div class="col-md-3">
						 <label for="spouse_name" class="control-label">Spouse's Name</label>
					     <input type="text" name="spouse_name" value="<?php echo ($this->input->post('spouse_name') ? $this->input->post('spouse_name') : ''); ?>" class="form-control" id="spouse_name"/>
					   </div>
					    <div class="col-md-2">
					     <label for="spouse_mobile" class="control-label">Spouse's Mobile</label>
					     <input type="text" name="spouse_mobile" value="<?php echo ($this->input->post('spouse_mobile') ? $this->input->post('spouse_mobile') : ''); ?>" class="form-control" id="spouse_mobile" />
					   </div>
					   <div class="col-md-1">
					     <label for="spouse_age" class="control-label">Age</label>
					     <input type="text" name="spouse_age" value="<?php echo ($this->input->post('spouse_age') ? $this->input->post('spouse_age') : ''); ?>" class="form-control" id="spouse_age" />
					   </div>
					 	<div class="col-md-2">
					      <label for="spouse_occupation" class="control-label">Occupation</label>
					     <input type="text" name="spouse_occupation" value="<?php echo ($this->input->post('spouse_occupation') ? $this->input->post('spouse_occupation') : ''); ?>" class="form-control" id="spouse_occupation" />
					   </div>
					    <div class="col-md-4">
					      <label for="spouse_medical_history" class="control-label">Medical History</label>
					     <input type="text" name="spouse_medical_history" value="<?php echo ($this->input->post('spouse_medical_history') ? $this->input->post('spouse_medical_history') : ''); ?>" class="form-control" id="spouse_medical_history" />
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
					   <input type="text" name="family_address" value="<?php echo ($this->input->post('family_address') ? $this->input->post('family_address') : ''); ?>" class="form-control" id="family_address" />
					   </div>
					   <div class="col-md-4">
					   <label for="family_city" class="control-label">City</label>
					   <input type="text" name="family_city" value="<?php echo ($this->input->post('family_city') ? $this->input->post('family_city') : ''); ?>" class="form-control" id="family_city" />
					   </div>
						<div class="col-md-4">
					   <label for="family_state" class="control-label">State</label>
					    <select name="family_state" id="family_state" class="form-control">
							<option value="">---- Select ----</option>
							<option value="Andhra Pradesh">Andhra Pradesh</option>
							<option value="Andaman and Nicobar Islands">Andaman and Nicobar Islands</option>
							<option value="Arunachal Pradesh">Arunachal Pradesh</option>
							<option value="Assam">Assam</option>
							<option value="Bihar">Bihar</option>
							<option value="Chandigarh">Chandigarh</option>
							<option value="Chhattisgarh">Chhattisgarh</option>
							<option value="Dadar and Nagar Haveli">Dadar and Nagar Haveli</option>
							<option value="Daman and Diu">Daman and Diu</option>
							<option value="Delhi">Delhi</option>
							<option value="Lakshadweep">Lakshadweep</option>
							<option value="Puducherry">Puducherry</option>
							<option value="Goa">Goa</option>
							<option value="Gujarat">Gujarat</option>
							<option value="Haryana">Haryana</option>
							<option value="Himachal Pradesh">Himachal Pradesh</option>
							<option value="Jammu and Kashmir">Jammu and Kashmir</option>
							<option value="Jharkhand">Jharkhand</option>
							<option value="Karnataka">Karnataka</option>
							<option value="Kerala">Kerala</option>
							<option value="Madhya Pradesh">Madhya Pradesh</option>
							<option value="Maharashtra">Maharashtra</option>
							<option value="Manipur">Manipur</option>
							<option value="Meghalaya">Meghalaya</option>
							<option value="Mizoram">Mizoram</option>
							<option value="Nagaland">Nagaland</option>
							<option value="Odisha">Odisha</option>
							<option value="Punjab">Punjab</option>
							<option value="Rajasthan">Rajasthan</option>
							<option value="Sikkim">Sikkim</option>
							<option value="Tamil Nadu">Tamil Nadu</option>
							<option value="Telangana">Telangana</option>
							<option value="Tripura">Tripura</option>
							<option value="Uttar Pradesh">Uttar Pradesh</option>
							<option value="Uttarakhand">Uttarakhand</option>
							<option value="West Bengal">West Bengal</option>
						</select>
					   </div>
					   </div>
				   </div>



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
			   <div class="col-md-2">
				  <input type="radio" id="type" name="type" value="day_care">
				  <label for="ipd">Day Care</label>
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
                 <input type="text" name="date_app"  id="date_app"  value="<?php echo ($this->input->post('date_app') ? $this->input->post('date_app') : $lead['appointment_date']); ?>" class="form-control-static datepicker" autocomplete="off" required>
                </div>
			 </div>
			</div>
            <div class="col-md-4">
          <label for="time_slot" class="control-label">Time Slot <span class="text-danger">*</span></label>
           <input type="text" name="time_slot" value="<?php echo ($this->input->post('time_slot') ? $this->input->post('time_slot') : ''); ?>" class="form-control" id="time_slot" required>
            </div>
		</div>
       </div>
       <div class="row mt-5">
			 <div class="col-md-4">
			    <label for="registration_date" class="control-label">Registration Date<span class="text-danger">*</span></label><br>
                <input type="text" name="registration_date"  id="registration_date"  value="<?php echo date('Y-m-d'); ?>" class="form-control-static reg_datepicker" readonly required>
             </div>
		     <div class="col-md-4">
               <label for="registration_time" class="control-label">Time<span class="text-danger">*</span></label>
               <input type="text" name="registration_time" value="<?php echo date('H:i:s'); ?>" class="form-control" id="registration_time" required>
            </div>
		</div>

   </div>
</div>
<div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success">Confirm & Save</button>
    </div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->
<!--JQuery-->
<script>
	$( ".datepicker" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		maxDate:0,
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(date_app, inst)
		 {
		  var registration_date=$(".reg_datepicker").val();
		  if(new Date(date_app) < new Date(registration_date))
			{
	        alert("Appointment Date must be greate or equal then registration date");
		    $(".datepicker").val('');
		   }
	    }
	});

	$( ".reg_datepicker" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		maxDate:0,
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(registration_date, inst)
		 {
		  var appt_date=$(".datepicker").val();
		  if(new Date(appt_date) < new Date(registration_date))
			{
	        alert("Registration Date must be less or equal then appontment date");
		    $(".reg_datepicker").val('');
		   }
	    }
	});
</script>
