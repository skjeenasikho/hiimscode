<!--Data display of appointment with id--> 
<?php
	$c = $appointment;
	$back = encrypt($_SERVER['REQUEST_URI']);
?> 
<div class="padding_10 float_right">
<!-- <a href='<?php echo site_url("doctor/appointment/initial_assessment_form/{$c['id']}?iaf=".encrypt($c['uhid']) )."&back={$back}"; ?>' class="btn btn-info">Initial Assessment Form</a> -->
 <a href="<?= base_url("doctor/PatientInitialForm?uhid={$c['uhid']}&aid={$c['id']}&patient_id={$c['patient_id']}&back=").backUrl() ?>" class="btn btn-success text-light p-1">IAF</a>
<a  href="<?php echo site_url('doctor/patient/opd_medicine/'.$c['id']); ?>" class="btn btn-info">Medicine</a>
<a  href="<?php echo site_url('doctor/patient/opd_report/'.$c['id']); ?>" class="btn btn-info">Report</a>
<a  href="<?php echo site_url('doctor/patient/opd_bill/'.$c['id']); ?>" class="btn btn-info" style="display:none;">Bill Detail</a>
</div>
<div class="clearfix"></div>
 <div class="form-group"> 
 <div class="row">		
<div class="col-md-4"> 
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Appointment Details'); ?></h5>
<table class="table table-striped table-bordered">         
		<tr><th width="220">Branch</th><td><?php
			   $this->CI->load->model('Branch_model');
			   $dataArr = $this->CI->Branch_model->get_branch($c['branch_id']);
			   echo $dataArr['name'];?>
			</td></tr>
           
           <tr><th>Doctor</td><th><?php
			   $this->CI->load->model('Doctor_model');
			   $dataArr = $this->CI->Doctor_model->get_doctor($c['doctor_id']);
			   echo $dataArr['name'];?>
			</td></tr>
			<tr><th>Doctor OPD Fee</th><td><?php echo $dataArr['opd_fee'];  ?></td></tr>
		    <tr><th>Date App</th><td><?php echo date("d-m-Y", strtotime($c['date_app']));  ?></td></tr>
		    <tr><th>Time Slot</th><td><?php echo $c['time_slot']; ?></td></tr>
			<tr><th>Blood Pressure</th><td><?php echo $c['blood_pressure']; ?></td></tr>
			<tr><th>Sugar Level</th><td><?php echo $c['sugar_level']; ?></td></tr>
			<tr><th>Temperature</th><td><?php echo $c['temperature']; ?></td></tr>
            <?php if($c['patient_ipd_id']){ ?>	
             <tr><th>Patient IPD ID</th><td><?php echo ucfirst($c['patient_ipd_id']); ?></td></tr>
			<?php } ?>
			<tr><th>Created Date</th><td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?></td></tr>
			<tr><th>Last Updated</th><td><?php echo date("d-m-Y h:i A", strtotime($c['updated_at'])); ?></td></tr>				
		
</table>
</div>
<div class="col-md-4">
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Patient Details'); ?></h5> 
         <table class="table table-striped table-bordered">    
            <tr><th>Patient</th><td>
			 <?php
			   $this->CI->load->model('Registration_model');
			   $patientArr = $this->CI->Registration_model->get_patient_registration($c['patient_id']);
			   echo $patientArr['patient'];?>
			 </td></tr>
			<tr><th>Father's/Husband's Name</th><td><?php echo $patientArr['parent_name']; ?></td></tr>
			<tr><th>Gender</th><td><?php echo $patientArr['gender']; ?></td></tr>
			<tr><th>Age</th><td><?php echo $patientArr['age']; ?></td></tr>
			<tr><th>Contact Number</th><td><?php echo "XXXXX".substr($patientArr['contact_number'], 5, 12); ?></td></tr>
			<tr><th>Address</th><td><?php echo $patientArr['address']; ?></td></tr>
			<tr><th>City</th><td><?php echo $patientArr['city']; ?></td></tr>
			<tr><th>State</th><td><?php echo $patientArr['state']; ?></td></tr>
			<tr><th>Marital Status</th><td><?php echo $patientArr['marital_status']; ?></td></tr>
			<tr><th>Aadhar Card No</th><td><?php echo $patientArr['aadhar_card_no']; ?></td></tr>
			<tr><th>Occupation</th><td><?php echo $patientArr['occupation']; ?></td></tr>
            <tr><th>Addiction</th><td><?php echo implode(', ', unserialize($patientArr['addiction']));  ?></td></tr>
			 </table>
      </div>			
     <div class="col-md-4 mt-20  pt-1">  
     <table class="table table-striped table-bordered mt-20  pt-1">	 
			<tr><th width="220">Height</th><td><?php echo $patientArr['height']; ?></td></tr>
			<tr><th>Weight</th><td><?php echo $patientArr['weight']; ?></td></tr>
			<tr><th>Blood Group</th><td><?php echo $patientArr['blood_group']; ?></td></tr>
			<tr><th>Allergies</th><td><?php echo $patientArr['allergies']; ?></td></tr>
			<tr><th>Surgeries</th><td><?php echo $patientArr['surgeries']; ?></td></tr>
			<tr><th>Diet Type</th><td><?php echo $patientArr['diet_type']; ?></td></tr>
			<tr><th>Status</th><td><?php echo ucfirst($c['status']); ?></td></tr>
			<tr><th>Remarks</th><td><?php echo $c['remarks']; ?></td></tr>				
          </table>
    </div>
   </div>
 </div>
 
<div class="panel-group mb-50" id="accordion" role="tablist" aria-multiselectable="true">
	<div class="panel panel-default">
		<div class="panel-heading" role="tab" id="headingOne">
			<h4 class="panel-title">
				<a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
					<i class="more-less fa fa-plus"></i>
					Family Details
				</a>
			</h4>
		</div>
		<div id="collapseOne" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
			<div class="panel-body">
				 <div class="form-group"> 
				 <div class="row">		
				<div class="col-md-4"> 
				  <table class="table table-striped table-bordered">         
					<tr><th width="220">Father's/Guardian's Name</th><td><?php echo $patientArr['guardian_name']; ?></td></tr>
					<tr><th>Mobile</th><td><?php echo $patientArr['guardian_mobile']; ?></td></tr>
					<tr><th>Age</th><td><?php echo $patientArr['guardian_age']; ?></td></tr>
					<tr><th>Occupation</th><td><?php echo $patientArr['guardian_occupation']; ?></td></tr>
				  </table>
			   </div>
			   <div class="col-md-4"> 
				  <table class="table table-striped table-bordered">         
					<tr><th>Spouse Name</th><td><?php echo $patientArr['spouse_name']; ?></td></tr>
					<tr><th>Mobile</th><td><?php echo $patientArr['spouse_mobile']; ?></td></tr>
					<tr><th>Age</th><td><?php echo $patientArr['spouse_age']; ?></td></tr>
					<tr><th>Occupation</th><td><?php echo $patientArr['spouse_occupation']; ?></td></tr>
				  </table>
			   </div>
			   <div class="col-md-4"> 
				  <table class="table table-striped table-bordered">         
					<tr><th>Family Address</th><td><?php echo $patientArr['family_address']; ?></td></tr>
					<tr><th>City</th><td><?php echo $patientArr['family_city']; ?></td></tr>
					<tr><th>State</th><td><?php echo $patientArr['family_state']; ?></td></tr>							
				  </table>
			   </div>
			 </div>
			</div>
		</div>
	</div>
</div>
</div>
 
<!--End of Data display of appointment with id//--> 