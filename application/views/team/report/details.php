<!--Data display of patient with id--> 
<?php
	$c = $patient;
?> 	
<div class="clearfix"></div>
<div class="form-group"> 
 <div class="row">		
<div class="col-md-4"> 
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','IPD Detail '); ?></h5>
<table class="table table-striped table-bordered">   
        <tr><th>UHID</th><td><?php echo $c['uhid']; ?></td></tr>       
		<tr><th width="220">Branch</th><td><?php
			   $this->CI->load->model('Branch_model');
			   $branchArr = $this->CI->Branch_model->get_branch($c['branch_id']);
			   echo $branchArr['name'];?>
			</td></tr> 
            <tr><th>Doctor</td><th><?php
			   $this->CI->load->model('Doctor_model');
			   $dataArr = $this->CI->Doctor_model->get_doctor($c['doctor_id']);
			   echo $dataArr['name'];?>
			</td></tr>
		    <tr><th>Remark</th><td><?php echo $c['remark']; ?></td></tr>
            <?php if($c['patient_opd_id']){ ?>	
             <tr><th>Patient OPD ID</th><td><?php echo ucfirst($c['patient_opd_id']); ?></td></tr>
			<?php } ?>	
			<tr><th>Created At</th><td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?></td></tr>
		
	</table>
	</div>
	<div class="col-md-4">
	 <h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Patient Details'); ?></h5> 
    <table class="table table-striped table-bordered">
            <tr><th>Patient</th>
		   <td>
		   <?php
			   $this->CI->load->model('Registration_model');
			   $patientArr = $this->CI->Registration_model->get_patient_registration($c['patient_id']);
			   echo $patientArr['patient'];?>
			   </td></tr>
             <tr><th>Father's/Husband's Name</th><td><?php echo $patientArr['parent_name']; ?></td></tr>
			<tr><th>Gender</th><td><?php echo $patientArr['gender']; ?></td></tr>
			<tr><th>Age</th><td><?php echo $patientArr['age']; ?></td></tr>
			<tr><th>Contact Number</th><td><?php echo  "XXXXX".substr($patientArr['contact_number'], 5, 12); ?></td></tr>
			<tr><th>Address</th><td><?php echo $patientArr['address']; ?></td></tr>
			<tr><th>City</th><td><?php echo $patientArr['city']; ?></td></tr>
			<tr><th>State</th><td><?php echo $patientArr['state']; ?></td></tr>
			<tr><th>Patient Type</th><td><?php echo $patientArr['patient_type'] ? $patientArr['patient_type'] : 'N\A'; ?></td></tr>
			<tr><th>Patient Sub Type</th><td><?php echo $patientArr['patient_sub_type'] ? $patientArr['patient_sub_type'] : 'N\A'; ?></td></tr>
			<tr><th>Benificiary ID</th><td><?php echo $patientArr['benificiary_id'] ? $patientArr['benificiary_id'] : 'N\A'; ?></td></tr>
            <tr><th>Insurance Company</th><td><?php echo $patientArr['insurance_company'] ? $patientArr['insurance_company'] : 'N\A'; ?></td></tr>
			<tr><th>Ayush Covered</th><td><?php echo $patientArr['ayush_covered'] ? $patientArr['ayush_covered'] : 'N\A'; ?></td></tr>			
			<?php if($patientArr['attachment']){
			echo '<tr><th>Attachment</th><td>';
			$attachment=unserialize($patientArr['attachment']); 
				 foreach($attachment as $key => $docAttachment){
					 $extension = pathinfo($docAttachment, PATHINFO_EXTENSION);
					 if($extension=='pdf'){
						 echo '<a href="'.base_url().'public/'.$docAttachment.'" target="_blank" class="picture_50x50 m-1"><i class="fa fa-file-pdf-o" style="font-size:34px; color:red"></i></a>';
					 }else{	
				        echo '<img src="'.base_url().'public/'.$docAttachment.'" class="picture_50x50 m-1 img_patient_document" data-toggle="modal" data-target="#patientDocumentModal" onClick="patientDocunemtClick(this.id)" id="documentModal_'. $key.'">';
					 }
				  }
			  echo '</td></tr>';
			  }			
			?>
			
				
	   </table>
	   </div>
	   <div class="col-md-4 mt-20  pt-1">		
		<?php if(!empty($c['patient_opd_id'])){ ?>
		 <a target="blank" href="<?php echo site_url('doctor/patient/opd_details/'.$c['patient_opd_id']); ?>" class="btn-medium btn-info p-1 float-right" style="margin-top:-12px;">Patient OPD Details</a>
		<?php } ?>	
	   <table class="table table-striped table-bordered mt-20">
	    <tr><th>Marital Status</th><td><?php echo $patientArr['marital_status']; ?></td></tr>
		<tr><th>Aadhar Card No</th><td><?php echo $patientArr['aadhar_card_no']; ?></td></tr>
	    <tr><th>Occupation</th><td><?php echo $patientArr['occupation']; ?></td></tr>
	    <tr><th>Addtction</th><td><?php echo implode(', ', unserialize($patientArr['addiction']));  ?></td></tr>
        <tr><th>Height</th><td><?php echo $patientArr['height']; ?></td></tr>
		<tr><th>Weight</th><td><?php echo $patientArr['weight']; ?></td></tr>
		<tr><th>Blood Group</th><td><?php echo $patientArr['blood_group']; ?></td></tr>
		<tr><th>Allergies</th><td><?php echo $patientArr['allergies']; ?></td></tr>
		<tr><th>Surgeries</th><td><?php echo $patientArr['surgeries']; ?></td></tr>
		<tr><th>Diet Type</th><td><?php echo $patientArr['diet_type']; ?></td></tr>
		<tr><th>Remark</th><td><?php echo $patientArr['remark']; ?></td></tr>
	   </table>
       </div>
	    </div>
	</div>

