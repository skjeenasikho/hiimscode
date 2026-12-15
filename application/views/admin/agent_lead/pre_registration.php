<h5 class="font-20 mb-1">Confirm Request</h5>
<!--Form to save data-->
<?php //echo form_open_multipart('admin/lead/registration/'.$pre_registration['id'],array("class"=>"form-horizontal")); ?>
<?php echo form_open_multipart('admin/vopd/pre_booking_confirm/'.$pre_registration['id'],array("class"=>"form-horizontal")); ?>
<?php
// print('<pre>');
// print_r($pre_registration);
// print('</pre>');
// print('<pre>');
// print_r($_POST);
// print('</pre>');
// echo "<br>";
// echo "price: ".$_POST['appointment_price'];
?>
<input type="hidden" name="payment_status" value="<?php echo $_POST['payment_status']; ?>">
<input type="hidden" name="payment_mode" value="<?php echo $_POST['payment_mode']; ?>">
<input type="hidden" name="payment_method" value="<?php echo $_POST['payment_method']; ?>">
<input type="hidden" name="appointment_price" value="<?php echo $_POST['appointment_price']; ?>">
<input type="hidden" name="transaction_id" value="<?php echo $_POST['transaction_id']; ?>">
<input type="hidden" name="transation_date" value="<?php echo $_POST['transation_date']; ?>">
<input type="hidden" name="payment_remark" value="<?php echo $_POST['payment_remark']; ?>">
<div class="card">
   <div class="card-body">
	  <div class="form-group">
           <div class="row">
           <div class="col-md-3">
		   <label for="contact_number" class="control-label">Contact Number <span class="text-danger">*</span></label>
		   <input type="text" name="contact_number" value="<?php echo ($this->input->post('contact_number') ? $this->input->post('contact_number') : $pre_registration['contact_number']); ?>" class="form-control" id="register_contact_number"  oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="10" required>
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
      if(empty($pre_registration['branch_id']) || $pre_registration['branch_id'] == 0) {
          $getBranchID = $pre_registration['clinic_branch_id'];
          // echo "branch id: ".$getBranchID;
      } else if(!empty($pre_registration['branch_id']) || $pre_registration['branch_id'] != 0) {
          $getBranchID = $pre_registration['branch_id'];
          // echo "branch id aa: ".$getBranchID;
      } else {
          $getBranchID = $this->session->userdata('login_branch');
          // echo "branch id bb: ".$getBranchID;
      }
            if($branchId==0){ $colClass='col-md-4'; }else{ $colClass='col-md-6'; }
			if($branchId==0){
		   ?>
		    <div class="<?php echo $colClass; ?>">
		   <label for="Branch" class="control-label">Branch <span class="text-danger">*</span></label>
          <?php
             $this->CI =& get_instance();
             $this->CI->load->database();
             $this->CI->load->model('Branch_model');
             $dataArr = $this->CI->Branch_model->get_all_branch();
          ?>
          <select name="branch_id"  id="branch_id"  class="form-control" required>
            <option value="">--Select--</option>
            <?php
             for($i=0;$i<count($dataArr);$i++)
             {
            ?>
            <option value="<?=$dataArr[$i]['id']?>" <?php if($getBranchID==$dataArr[$i]['id']){ echo "selected";} ?>><?=$dataArr[$i]['name']?></option>
            <?php
             }
            ?>
          </select>
           </div>
		   <?php }else{ ?>
	       <input name="branch_id" type="hidden" value="<?php echo $getBranchID;?>">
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
				<option value="<?=$dataArr[$i]['id']?>" <?php if($pre_registration['doctor_id']==$dataArr[$i]['id']){ echo "selected";} ?>><?=$dataArr[$i]['name']?></option>
				<?php
				 }
				?>
			  </select>
			 </div>
			  <div class="<?php echo $colClass; ?>">
			  <label for="Doctor" class="control-label">Doctor OPD Fee's <span class="text-danger">*</span></label>
			  <input type="text" name="doctor_fee" value="<?php echo ($this->input->post('doctor_fee') ? $this->input->post('doctor_fee') : $pre_registration['doctor_fee']); ?>" class="form-control" id="doctor_fee" required>
			  </div>
			  </div></div>
		   </div>
        </div>

           <div class="form-group">
             <div class="row">
           <div class="col-md-6">
             <?php 	//echo "price: ".$this->input->post('appointment_price'); ?>
		    <label for="Patient" class="control-label">Patient Name <span class="text-danger">*</span></label>
			 <div class="row">
			 <div class="col-md-3">
		   <select name="prefix"  id="prefix"  class="form-control" required>
            <option value="">----Select----</option>
			<option value="Mr" <?php if($pre_registration['prefix'] == "Mr") { echo "selected"; } ?>>Mr</option>
            <option value="Mrs" <?php if($pre_registration['prefix'] == "Mrs") { echo "selected"; } ?>>Mrs</option>
			<option value="Ms" <?php if($pre_registration['prefix'] == "Ms") { echo "selected"; } ?>>Ms.</option>
			<option value="Master" <?php if($pre_registration['prefix'] == "Master") { echo "selected"; } ?>>Master</option>
			<option value="Baby" <?php if($pre_registration['prefix'] == "Baby") { echo "selected"; } ?>>Baby</option>
          </select>
		  </div>
		  <div class="col-md-9">
           <input type="text" name="patient" value="<?php echo ($this->input->post('patient') ? $this->input->post('patient') : $pre_registration['patient']); ?>" class="form-control" id="patient" required>
           </div>
		   </div>
		   </div>
		   <div class="col-md-6">
		   <label for="parent_name" class="control-label">Father's/Husband's Name/C/O <span class="text-danger">*</span></label>
		   <input type="text" name="parent_name" value="<?php echo ($this->input->post('parent_name') ? $this->input->post('parent_name') : $pre_registration['parent_name']); ?>" class="form-control" id="parent_name" required>
		   </div>
		   </div>
           </div>
		     <div class="form-group">
             <div class="row">
            <div class="col-md-3">
		    <label for="gender" class="control-label">Gender <span class="text-danger">*</span></label>
            <select name="gender"  id="gender"  class="form-control" required>
			<option value="">--Select--</option>
            <option value="Male" <?php if($pre_registration['gender']=='Male') echo "selected"; ?>>Male</option>
            <option value="Female" <?php if($pre_registration['gender']=='Female') echo "selected"; ?>>Female</option>
		  </select>
		   </div>
           <div class="col-md-3">
		    <label for="patient_age" class="control-label">Age <span class="text-danger">*</span></label>
           <input type="text" name="patient_age" value="<?php echo ($this->input->post('patient_age') ? $this->input->post('patient_age') : $pre_registration['age']); ?>" class="form-control" id="patient_age" required>
		   </div>
		   <div class="col-md-3">
		    <label for="pin_code" class="control-label">Pin Code <span class="text-danger">*</span></label>
           <input type="text" name="pin_code" value="<?php echo ($this->input->post('pin_code') ? $this->input->post('pin_code') : $pre_registration['pin_code']); ?>" class="form-control" id="pin_code" oninput="this.value=this.value.replace(/[^0-9]/g,'');" autocomplete="off" required>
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
				 <option value="<?=$countryArr[$i]['country']?>" data-id="<?=$countryArr[$i]['id']?>" <?php if($pre_registration['country']==$countryArr[$i]['country']){ echo "selected";} //if($countryArr[$i]['country']=='India'){ echo "selected";} ?>><?=$countryArr[$i]['country']?></option>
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
               // echo $pre_registration['state'];
               // print('<pre>');
               // print_r($stateArr);
               // print('</pre>');
               ?>
               <select name="state"  id="patient_state"  class="form-control" required>
				<option value="">--Select--</option>
				<?php
				 for($i=0;$i<count($stateArr);$i++)
				 {
				?>
				 <option value="<?=$stateArr[$i]['name']?>" data-id="<?=$stateArr[$i]['id']?>" <?php if($pre_registration['state']==$stateArr[$i]['name']){ echo "selected";} ?>><?=$stateArr[$i]['name']?></option>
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
           <input type="text" name="address" value="<?php echo ($this->input->post('address') ? $this->input->post('address') : $pre_registration['address']); ?>" class="form-control" id="address" required>
		   </div>
           <div class="col-md-3">
		    <label for="email_address" class="control-label">Email Address</label>
           <input type="email" name="email_address" value="<?php echo ($this->input->post('email_address') ? $this->input->post('email_address') : $pre_registration['email_address']); ?>" class="form-control" id="email_address">
		   </div>
		    <div class="col-md-3">
            <label for="marital_status" class="control-label">Marital Status <span class="text-danger">*</span></label>
			 <select name="marital_status"  id="marital_status"  class="form-control" required>
				<option value="">--Select--</option>
				<option value="Single" <?php if($pre_registration['marital_status'] == "Single") { echo "selected"; } ?>>Single</option>
				<option value="Married" <?php if($pre_registration['marital_status'] == "Married") { echo "selected"; } ?>>Married</option>
				<option value="Other" <?php if($pre_registration['marital_status'] == "Other") { echo "selected"; } ?>>Other</option>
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
			<input type="text" name="whatsapp_no" value="<?php echo ($this->input->post('whatsapp_no') ? $this->input->post('whatsapp_no') : $pre_registration['whatsapp_no']); ?>" class="form-control" id="whatsapp_no">
          </div>

			<div class="col-md-6">
			 <div class="form-group">
           <label for="Remarks" class="control-label">Addiction</label>
		    <div class="form_checkbox">
          <?php
          if($pre_registration['addiction'] == "N;") { ?>
            <input name="addiction[]" id="ad_Checkbox1" class="ads_Checkbox" type="checkbox" value="Alcohol" /> Alcohol
            <input name="addiction[]" id="ad_Checkbox2" class="ads_Checkbox" type="checkbox" value="Smoking" /> Smoking
            <input name="addiction[]" id="ad_Checkbox3" class="ads_Checkbox" type="checkbox" value="Tobacco" /> Tobacco
            <input name="addiction[]" id="ad_Checkbox4" class="ads_Checkbox" type="checkbox" value="Drugs" /> Drugs
            <input name="addiction[]" id="ad_Checkbox5" class="ads_Checkbox" type="checkbox" value="Other" /> Other
            <?php
          } else {
            $addiction=unserialize($pre_registration['addiction']);?>
            <input name="addiction[]" id="ad_Checkbox1" class="ads_Checkbox" type="checkbox" value="Alcohol" <?php if(in_array("Alcohol" ,$addiction)){ echo "checked";} ?> /> Alcohol
      			<input name="addiction[]" id="ad_Checkbox2" class="ads_Checkbox" type="checkbox" value="Smoking" <?php if(in_array("Smoking" ,$addiction)){ echo "checked";} ?> /> Smoking
      			<input name="addiction[]" id="ad_Checkbox3" class="ads_Checkbox" type="checkbox" value="Tobacco" <?php if(in_array("Tobacco" ,$addiction)){ echo "checked";} ?> /> Tobacco
      			<input name="addiction[]" id="ad_Checkbox4" class="ads_Checkbox" type="checkbox" value="Drugs" <?php if(in_array("Drugs" ,$addiction)){ echo "checked";} ?> /> Drugs
      			<input name="addiction[]" id="ad_Checkbox5" class="ads_Checkbox" type="checkbox" value="Other" <?php if(in_array("Other" ,$addiction)){ echo "checked";} ?> /> Other

            <?php
            // $addiction = array();
          }
          ?>

			</div>
          </div>
		  </div>
         </div>
		   </div>

		    <div class="form-group">
			  <div class="row">
          <?php
          $this->CI =& get_instance();
          $this->CI->load->database();
          $this->CI->load->model('Branch_model');
          $agentId = $pre_registration['added_by'];
          $agentName = $this->CI->Video_model->getAgentNameById($agentId);

          if(!empty($pre_registration['added_by'])) {
              $getAgentName = $agentName['name'];
          } else if(!empty($agentName['doctor_name'])) {
              $getAgentName = $agentName['doctor_name'];
          } else {
              $getAgentName = 'N\A';
          }
          ?>
          <div class="col-md-3">
             <label for="added_by" class="control-label">Refer By<span class="text-danger">*</span></label>
             <input type="hidden" name="added_by" value="<?php echo $pre_registration['added_by']; ?>">
   			     <input type="text" name="added_by_name" value="<?php echo ($this->input->post('added_by') ? $this->input->post('added_by') : $getAgentName); ?>" class="form-control" id="added_by">
          </div>

		       <div class="col-md-3">
				 <label for="patient_type" class="control-label">Patient Type</label>
				 <select name="patient_type"  id="patient_type"  class="form-control">
					<option value="NORMAL" <?php if($pre_registration['patient_type']=='NORMAL') echo 'selected'; ?>>NORMAL</option>
					<option value="CGHS" <?php if($pre_registration['patient_type']=='CGHS') echo 'selected'; ?>>CGHS</option>
					<option value="DGHS" <?php if($pre_registration['patient_type']=='DGHS') echo 'selected'; ?>>DGHS</option>
					<option value="CAPF" <?php if($pre_registration['patient_type']=='CAPF') echo 'selected'; ?>>CAPF</option>
					<option value="RGHS" <?php if($pre_registration['patient_type']=='RGHS') echo 'selected'; ?>>RGHS</option>
					<option value="NDMC" <?php if($pre_registration['patient_type']=='NDMC') echo 'selected'; ?>>NDMC</option>
          <option value="DDA" <?php if($pre_registration['patient_type']=='DDA') echo 'selected'; ?>>DDA</option>
          <option value="CBSE" <?php if($pre_registration['patient_type']=='CBSE') echo 'selected'; ?>>CBSE</option>
          <option value="ECHS" <?php if($pre_registration['patient_type']=='ECHS') echo 'selected'; ?>>ECHS</option>
          <option value="DJB" <?php if($pre_registration['patient_type']=='DJB') echo 'selected'; ?>>DJB</option>
					<option value="Punjab Govt Employees" <?php if($pre_registration['patient_type']=='Punjab Govt Employees') echo 'selected'; ?>>Punjab Govt Employees</option>
					<option value="Himachal Govt Employees" <?php if($pre_registration['patient_type']=='Himachal Govt Employees') echo 'selected'; ?>>Himachal Govt Employees</option>
					<option value="TPA" <?php if($pre_registration['patient_type']=='TPA') echo 'selected'; ?>>TPA</option>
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
                <input type="text" name="insurance_company" value="<?php echo ($this->input->post('insurance_company') ? $this->input->post('insurance_company') : $pre_registration['insurance_company']); ?>" class="form-control" id="insurance_company" />
			  </div>
			  <div class="col-md-4">
				 <label for="ayush_covered" class="control-label">Ayush Covered</label>
				 <select name="ayush_covered"  id="ayush_covered"  class="form-control">
					<option value="">--Select--</option>
					<option value="Yes" <?php if($pre_registration['ayush_covered'] == "Yes") { echo "selected"; } ?>>Yes</option>
					<option value="No" <?php if($pre_registration['ayush_covered'] == "No") { echo "selected"; } ?>>No</option>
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
				 <option value="<?=$diagnosisArr[$i]['name']?>" <?php if($diagnosisArr[$i]['name']==$pre_registration['diagnosis']) echo "selected"; ?>><?=$diagnosisArr[$i]['name']?></option>
				<?php
				 }
				?>
			  </select>
			   <input type="text" name="diagnosis_other"  id="diagnosis_other" value="" class="form-control my-2" placeholder="Diagnosis" style="display:none;">
		   </div>
		   <div class="col-md-9">
          <label for="Remarks" class="control-label">Remarks</label>
           <textarea name="remarks" class="form-control" id="remarks"><?php echo ($this->input->post('remarks') ? $this->input->post('remarks') : $pre_registration['remark']); ?></textarea>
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
					     <input type="text" name="height" value="<?php echo ($this->input->post('height') ? $this->input->post('height') : $pre_registration['height']); ?>" class="form-control" id="height" />
					   </div>
					   <div class="col-md-4">
					     <label for="weight" class="control-label">Weight</label>
					     <input type="text" name="weight" value="<?php echo ($this->input->post('weight') ? $this->input->post('weight') : $pre_registration['weight']); ?>" class="form-control" id="weight" />
					   </div>
						<div class="col-md-4">
					      <label for="father" class="control-label">Blood Group</label>
					        <select name="bloodgroup" id="bloodgroup" class="form-control">
								<option value="">--- Select ----</option>
								<option value="A+" <?php if($pre_registration['blood_group'] == "A+") { echo "selected"; } ?>>A+</option>
								<option value="A-" <?php if($pre_registration['blood_group'] == "A-") { echo "selected"; } ?>>A-</option>
								<option value="B+" <?php if($pre_registration['blood_group'] == "B+") { echo "selected"; } ?>>B+</option>
								<option value="B-" <?php if($pre_registration['blood_group'] == "B-") { echo "selected"; } ?>>B-</option>
								<option value="O+" <?php if($pre_registration['blood_group'] == "O+") { echo "selected"; } ?>>O+</option>
								<option value="O-" <?php if($pre_registration['blood_group'] == "O-") { echo "selected"; } ?>>O-</option>
								<option value="AB+" <?php if($pre_registration['blood_group'] == "AB+") { echo "selected"; } ?>>AB+</option>
								<option value="AB-" <?php if($pre_registration['blood_group'] == "AB-") { echo "selected"; } ?>>AB-</option>
							</select>
					   </div>
				   </div>
				   </div>
				    <div class="form-group">
					 <div class="row">
					   <div class="col-md-4">
						 <label for="allergies" class="control-label">Allergies</label>
					     <input type="text" name="allergies" value="<?php echo ($this->input->post('allergies') ? $this->input->post('allergies') : $pre_registration['allergies']); ?>" class="form-control" id="allergies" />
					   </div>
					   <div class="col-md-4">
					     <label for="surgeries" class="control-label">Any Surgeries</label>
					     <input type="text" name="surgeries" value="<?php echo ($this->input->post('surgeries') ? $this->input->post('surgeries') : $pre_registration['surgeries']); ?>" class="form-control" id="surgeries" />
					   </div>
						<div class="col-md-4">
					      <label for="diet_type" class="control-label">Diet Type <span class="text-danger">*</span></label>
					     <select name="diet_type" id="diet_type" class="form-control" required>
								<option value="">--- Select ----</option>
								<option value="Veg" <?php if($pre_registration['diet_type'] == "Veg") { echo "selected"; } ?>>Veg</option>
								<option value="Non-Veg" <?php if($pre_registration['diet_type'] == "Non-Veg") { echo "selected"; } ?>>Non-Veg</option>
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
          <?php
          // echo "booking_type: ".$pre_registration['lead_type'];
            if($pre_registration['lead_type'] == "clinic") {
                $checked = "checked";
            } else {
              $checked = "";
            }

            if($pre_registration['booking_type'] == "ipd") {
                $checked1 = "checked";
            } else {
              $checked1 = "";
            }

            if($pre_registration['booking_type'] == "day_care") {
                $checked2 = "checked";
            } else {
              $checked2 = "";
            }

            // if($pre_registration['booking_type'] == "cure@72_hrs") {
            //     $checked3 = "checked";
            // } else {
            //   $checked3 = "";
            // }
          ?>
				  <input type="radio" id="type" name="type" value="opd" class='opd_ipd' <?php echo $checked; ?>>
				  <label for="opd">OPD</label>
			   </div>
				 <div class="col-md-1">
				  <input type="radio" id="type" name="type" value="ipd" class='opd_ipd' <?php echo $checked1; ?>>
				  <label for="ipd">IPD</label>
			  </div>
			   <div class="col-md-2">
				  <input type="radio" id="type" name="type" value="day_care" class='opd_ipd' <?php echo $checked2; ?>>
				  <label for="day_care">Day Care</label>
			  </div>
        <!-- <div class="col-md-2">
         <input type="radio" id="type" name="type" value="cure@72_hrs" class='opd_ipd' <?php //echo $checked3; ?>>
         <label for="cure@72_hrs">Cure@72 HRS</label>
       </div> -->
			  </div>
		</div>
    <?php
    // echo "advance date: ".$_POST['appointment_date']."<br>";
    // echo "advance time: ".$_POST['appointment_time']."<br>";
     ?>
		<div class="form-group" id="appointmentDateTime">
		  <div class="row">
			 <div class="col-md-4">
			  <div class="row">
              <div class="col-md-12">
			    <label for="date_app" class="control-label">Appointment Date <span class="text-danger">*</span></label>
			   </div>
			  <div class="col-md-12">
                 <input type="text" name="date_app"  id="date_app"  value="<?php echo ($this->input->post('date_app') ? $this->input->post('date_app') : $_POST['appointment_date']); ?>" class="form-control-static datepicker" autocomplete="off" required>
                </div>
			 </div>
			</div>
            <div class="col-md-4">
          <label for="time_slot" class="control-label">Time Slot <span class="text-danger">*</span></label>
           <input type="text" name="time_slot" value="<?php echo ($this->input->post('time_slot') ? $this->input->post('time_slot') : $_POST['appointment_time']); ?>" class="form-control" id="time_slot" required>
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
// getTypeChecked = $('.opd_ipd option:selected');
  // $(function() {
  //       checkedVal = $(".opd_ipd:checked").val();
  //       if(checkedVal == "opd"){
  //           $('#appointmentDateTime').show();
  //       } else if(checkedVal == "ipd" || checkedVal == "day_care" || checkedVal == "cure@72_hrs") {
  //           $('#appointmentDateTime').hide();
  //       }
  //   });

	$( ".datepicker" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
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


  var stateValue = $('#patient_state option:selected').data("id");
  // alert(stateValue);
  if (stateValue) {
    $.ajax({
      url: "<?php echo base_url('admin/ajaxdata/get_districts_by_state') ?>",
      type: "get",
      dataType: "json",
      data: {
        state_id: stateValue,
        "<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
      },
      success: function(response) {
        if (response) {
          $("#patient_city").html("<option value=''>--Select--</option>");
          var arraylen = response.length;
          for (var i = 0; i < arraylen; i++) {
            var city_name = response[i]['name'];
            var getSelectedCity = '<?php echo $pre_registration['city']; ?>';
            // alert(city_name+ ' selected city: ' +getSelectedCity);
            var city_id = response[i]['id'];
            if(city_name==getSelectedCity){
                var sel = "selected";
            } else {
              sel = "";
            }
            $("#patient_city").append("<option value='" + city_name + "' data-id='" + city_id + "' "+sel+">" + city_name + "</option>");
          }
        } else {
          $('#patient_city').val();
        }
      },
      error: function(jqXHR, textStatus, errorThrown) {
        console.log(textStatus, errorThrown);
      }
    });
  }


  // get tehsil
  $(document).ajaxStop(function() {
  // place code to be executed on completion of last outstanding ajax call here
  var cityValue = $('#patient_city option:selected').data("id");
  // alert($('#patient_city').find(':selected').attr('data-id'));
  // alert(cityValue);
  if (cityValue) {
    $.ajax({
      url: "<?php echo base_url('admin/ajaxdata/get_tehsil_by_district') ?>",
      type: "get",
      dataType: "json",
      data: {
        city_id: cityValue,
        "<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
      },
      success: function(response) {
        if (response) {
          $("#patient_tehsil").html("<option value=''>--Select--</option>");
          var arraylen = response.length;
          for (var i = 0; i < arraylen; i++) {
            var tehsil_name = response[i]['name'];
            var getSelectedTehsil = '<?php echo $pre_registration['tehsil']; ?>';
            if(tehsil_name==getSelectedTehsil){
                var sel1 = "selected";
            } else {
                var sel1 = "";
            }
            var tehsil_id = response[i]['id'];
            $("#patient_tehsil").append("<option value='" + tehsil_name + "' data-id='" + tehsil_id + "' "+sel1+">" + tehsil_name + "</option>");
          }
        } else {
          $('#patient_tehsil').val();
        }
      },
      error: function(jqXHR, textStatus, errorThrown) {
        console.log(textStatus, errorThrown);
      }
    });
  }

  // $(document).ajaxStop(function() {
  // get Area
  $.ajax({
    //...your options
    complete: function(){
      var tehsilValue = $('#patient_tehsil option:selected').data("id");
      // alert(tehsilValue);
      if (tehsilValue) {
        $.ajax({
          url: "<?php echo base_url('admin/ajaxdata/get_area_by_tehsil') ?>",
          type: "get",
          dataType: "json",
          data: {
            tehsil_id: tehsilValue,
            "<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
          },
          success: function(response) {
            if (response) {
              $("#patient_area").html("<option value=''>--Select--</option>");
              var arraylen = response.length;
              for (var i = 0; i < arraylen; i++) {
                var area_name = response[i]['name'];
                var getSelectedArea = '<?php echo $pre_registration['area']; ?>';
                if(area_name==getSelectedArea){
                    var sel2 = "selected";
                } else {
                    var sel2 = "";
                }
                var area_id = response[i]['id'];
                $("#patient_area").append("<option value='" + area_id + "' data-id='" + area_name + "' "+sel2+">" + area_name + "</option>");
              }
            } else {
              $('#patient_area').val();
            }
          },
          error: function(jqXHR, textStatus, errorThrown) {
            console.log(textStatus, errorThrown);
          }
        });
      }
    }
});

// });
});




</script>
