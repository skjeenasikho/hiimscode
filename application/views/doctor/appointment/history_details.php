<a href="<?php echo site_url('doctor/appointment/appointment_history'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>

<!--Data display of appointment with id-->
<?php
	$c = $appointment;
	$getAppointmentId = $c['id'];

	$appDate=date("Y-m-d", strtotime($c['date_app']));
	$fromDate = date("Y-m-d",strtotime("-7 days"));
	$back = urlencode(base_url($_SERVER['REDIRECT_URL'])); 
	if( empty($_SERVER['REDIRECT_URL']) ){
	$back = urlencode(base_url($_SERVER['SCRIPT_PATH']));
	}

	$siteUrl = site_url("wallet?uid={$c['uhid']}&back={$back}");

?>

<div class="padding_10 float_right">
	<!-- <a href="https://portal.smit.fit/#/userList/<?= $c['uhid'] ?>" target="_blank" class="btn btn-info">Smit fit</a> -->
	<div class="dropdown" style="float: left;">
		<button class="btn btn-success dropdown-toggle text-light" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
			Smitfit
		</button>
		<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
			<a class="dropdown-item" href="https://portal.smit.fit/#/userList/<?= $c['uhid'] ?>" target="_blank">Login</a>
		</div>
	</div>
	<!--a href="#" id="branchShifting" class="btn btn-info">Branch Shifting</a-->
<?php
if($appDate>$fromDate){ ?>
<a href="<?php echo site_url('doctor/appointment/report/'.$c['id']); ?>" class="btn btn-info">Report</a>
<!-- <a href="<?php echo site_url('doctor/appointment/history/'.$c['id']); ?>" class="btn btn-info">History</a> -->
<?php } ?>

<?php // NEW IAF
if (!empty($clinicalIafExists)): ?>

    <a href="<?= base_url("doctor/appointment/viewClinicalAssessment/{$c['id']}") ?>"
       class="btn btn-success text-light p-1">
        IAF
    </a>

<?php else: ?>

    <a href="<?= base_url("doctor/PatientInitialForm?uhid={$c['uhid']}&aid={$c['id']}&patient_id={$c['patient_id']}&back=") . backUrl() ?>"
       class="btn btn-success text-light p-1">
        IAF
    </a>

<?php endif; ?>
<a href="<?php echo site_url("wallet/patientFiles?uhid={$c['uhid']}&back={$back}"); ?>" class="btn btn-info">Patient Files</a>
<?= "<a href='{$siteUrl}' class='btn btn-info mr-1' style='background:#ffd248; color: black;'>Wallet</a>"; ?>
</div>
<div class="clearfix"></div>
 <div class="form-group">
	<?php 
		if($cgmReader){
			echo '<div class="alert alert-danger mb-0 d-inline" role="alert">
					The CGM Reader has not yet been returned by the patient.
				</div>';
		}
	?>
 <div class="row">
<div class="col-md-4">
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Appointment Detail'); ?></h5>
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
			<tr><th>Doctor OPD Fee</th><td><?php echo $c['doctor_fee'];  ?></td></tr>
			<tr><th>Entry Fee</th><td><?php echo $c['entry_fee'];  ?></td></tr>
		    <tr><th>Date App</th><td><?php echo date("d-m-Y", strtotime($c['date_app']));  ?></td></tr>
		    <tr><th>Time Slot</th><td><?php echo $c['time_slot']; ?></td></tr>
            <tr><th>Blood Pressure</th><td><?php echo $c['blood_pressure']; ?></td></tr>
			<tr><th>Sugar Level</th><td><?php echo $c['sugar_level']; ?></td></tr>
			<tr><th>Temperature</th><td><?php echo $c['temperature']; ?></td></tr>
            <tr><th>Remark</th><td><?php echo $c['remark']; ?></td></tr>
			<tr><th>Created Date</th><td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?></td></tr>
	  </table>
	</div>
	<div class="col-md-4">
	<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Patient Details'); ?></h5>
	<table class="table table-striped table-bordered">
            <tr><th>Patient</th><td>
			<?php
			   $this->CI->load->model('Registration_model');
			   $patientArr = $this->CI->Registration_model->get_patient_registration($appointment['patient_id']);
			   echo $patientArr['patient']; ?>
		    </td></tr>
			<tr><th>Father's/Husband's Name</th><td><?php echo $patientArr['parent_name']; ?></td></tr>
			<tr><th>Gender</th><td><?php echo $patientArr['gender']; ?></td></tr>
			<tr><th>Age</th><td><?php echo $patientArr['age']; ?></td></tr>
			<tr><th>Contact Number</th><td><?php echo "XXXXX".substr($patientArr['contact_number'], 5, 12); ?></td></tr>
			<tr><th>Address</th><td><?php echo $patientArr['address']; ?></td></tr>
			<tr><th>City</th><td><?php echo $patientArr['city']; ?></td></tr>
			<tr><th>State</th><td><?php echo $patientArr['state']; ?></td></tr>
			<tr><th>Marital Status</th><td><?php echo $patientArr['marital_status']; ?></td></tr>
			<tr><th>Addiction</th><td><?php echo implode(', ', unserialize($patientArr['addiction']));  ?></td></tr>
			<tr><th>Patient Type</th><td><?php echo $patientArr['patient_type'] ? $patientArr['patient_type'] : 'N\A'; ?></td></tr>
			<tr><th>Patient Sub Type</th><td><?php echo $patientArr['patient_sub_type'] ? $patientArr['patient_sub_type'] : 'N\A'; ?></td></tr>
			<tr><th>Benificiary ID</th><td><?php echo $patientArr['benificiary_id'] ? $patientArr['benificiary_id'] : 'N\A'; ?></td></tr>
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
	 <table class="table table-striped table-bordered mt-20">
            <?php if($c['patient_ipd_id']){ ?>
             <tr><th>Patient IPD ID</th><td><?php echo ucfirst($c['patient_ipd_id']); ?></td></tr>
			<?php } ?>
			<tr><th>Aadhar Card No</th><td><?php echo $patientArr['aadhar_card_no']; ?></td></tr>
			<tr><th>Occupation</th><td><?php echo $patientArr['occupation']; ?></td></tr>
			<tr><th width="220">Height</th><td><?php echo $patientArr['height']; ?></td></tr>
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
<div class="panel-group mb-10" id="accordion" role="tablist" aria-multiselectable="true">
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
<div class="panel-group mb-10" id="accordion" role="tablist" aria-multiselectable="true">
        <div class="panel panel-default">
            <div class="panel-heading" role="tab" id="headingOne">
                <h4 class="panel-title">
                    <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
                        <i class="more-less fa fa-plus"></i>
                         Medicine
                    </a>
                </h4>
            </div>
            <div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                <div class="panel-body">
				     <div class="form-group">
					 <div class="row">
					<div class="col-md-12">
                      <table class="table table-striped table-bordered">
						<tr><th>Medicine</th><th>Med Name <span class="small">(if not in stock)</span></th><th>By Doctor</th><th>Dosage</th><th>Frequency</th><th>Days</th><th>remark</th><th>Date</th></tr>
						<?php
						 $this->CI->load->model('Medicine_model');
			             $patientMedArr = $this->CI->Medicine_model->get_patient_medicine_list($appointment['id']);
						 foreach($patientMedArr as $c){
						?>
						<tr>
						<td><?php
						 $this->CI->load->model('Medicine_model');
						 $medicineArr = $this->CI->Medicine_model->get_medicine($c['medicine_id']);
						 echo $medicineArr['name']; ?>
						 </td>
						<td><?php echo $c['medicine_name'] ? $c['medicine_name'] : 'N/A'; ?></td>
						 <td><?php
							  $this->CI->load->model('Doctor_model');
							  $doctorArr = $this->CI->Doctor_model->get_doctor($c['doctor_id']);
							   echo $doctorArr['name'] ? $doctorArr['name'] : 'N/A';
							  ?>
						 </td>
						<td><?php echo $c['dosage']; ?></td>
						<td><?php echo $c['frequency']; ?></td>
						<td><?php echo $c['days']; ?></td>
						<td><?php echo $c['remark']; ?></td>
						<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?> </td>
						</tr>
						 <?php } ?>
				      </table>
				   </div>
				 </div>
                </div>
            </div>
        </div>
	</div>
</div>
<div class="panel-group mb-10" id="accordion" role="tablist" aria-multiselectable="true">
        <div class="panel panel-default">
            <div class="panel-heading" role="tab" id="headingOne">
                <h4 class="panel-title">
                    <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="true" aria-controls="collapseThree">
                        <i class="more-less fa fa-plus"></i>
                         Report
                    </a>
                </h4>
            </div>
            <div id="collapseThree" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                <div class="panel-body">
				     <div class="form-group">
					 <div class="row">
					<div class="col-md-12">
                      <table class="table table-striped table-bordered">
						<tr><th>Report Title</th><th>Report Image</th><th>remark</th><th>Date</th></tr>
						<?php
						   $this->CI->load->model('Appointment_model');
						   $dataReport = $this->CI->Appointment_model->get_opd_patient_report_list($appointment['id']);
						   foreach($dataReport as $c){ ?>
						   <tr>
							<td><?php echo $c['report_name']; ?></td>
							<td>
							<?php
							if(is_file(APPPATH.'../public/'.$c['report_image']) && file_exists(APPPATH.'../public/'.$c['report_image']))
								{
							 ?>

							  <img src="<?php echo base_url().'public/'.$c['report_image']?>" class="picture_50x50 img_patient_report" data-toggle="modal" data-target="#patientReportModal" onClick="patientReportClick(this.id)" id="reportModal_<?= $c['id']?>">
							  <?php
								}
								else
								{
							?>
							<img src="<?php echo base_url()?>public/uploads/no_image.jpg" class="picture_50x50">
							<?php
								}
							  ?>
							 </td>
							<td><?php echo $c['remark']; ?></td>
							<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?> </td>
						   </tr>
						<?php } ?>
				      </table>
				   </div>
				 </div>
                </div>
            </div>
        </div>
	</div>
</div>
<div class="panel-group mb-50" id="accordion" role="tablist" aria-multiselectable="true">
        <div class="panel panel-default">
            <div class="panel-heading" role="tab" id="headingOne">
                <h4 class="panel-title">
                    <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseEight" aria-expanded="true" aria-controls="collapseSeven">
                        <i class="more-less fa fa-plus"></i> Patient History
                    </a>
                </h4>
            </div>
            <div id="collapseEight" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                <div class="panel-body">
				     <div class="form-group">
					 <div class="row">
					<div class="col-md-12">
                      <table class="table table-striped table-bordered">
						<tr><th>Chief Complaint</th><th>Associated Complaint</th><th>General H/O</th><th>Stress</th><th>Bowel</th><th>Appetate</th><th>Micturition</th><th>Sleep</th><th>Medicine History</th><th>Diagnose</th><th>M/C</th><th>Date</th></tr>
						<?php
						 $this->CI->load->model('Doctor_model');
						 $dataHistory = $this->CI->Appointment_model->get_patient_history($appointment['uhid']);
						foreach($dataHistory as $c){ ?>
						<tr>
					     <td><?php echo $c['chief_complaint']; ?></td>
						 <td><?php echo $c['associated_complaint']; ?></td>
						 <td><?php echo $c['general_ho']; ?></td>
						 <td><?php echo $c['stress']; ?></td>
						 <td><?php echo $c['bowel']; ?></td>
						 <td><?php echo $c['appetate']; ?></td>
						 <td><?php echo $c['micturition']; ?></td>
						 <td><?php echo $c['sleep']; ?></td>
						 <td><?php echo $c['medicine_history']; ?></td>
						 <td><?php echo $c['diagnose']; ?></td>
						 <td><?php echo $c['female_mc'] ? $c['female_mc'] : 'N\A'; ?></td>
						 <td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?> </td>
					</tr>
					<?php } ?>
		            </table>
		             <!--No data-->
						<?php if(count($dataHistory)==0){ ?>
						 <div align="center"><h5>Data is not exists</h5></div>
						<?php }	?>
						<!--End of No data//-->
				   </div>
				 </div>
                </div>
            </div>
        </div>
	</div>
</div>
<!--End of Data display of appointment with id//-->
<?php include('confirm_modal.php'); ?>
<!-- Modal start-->
<div class="modal fade" id="patientDocumentModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Patient Document</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
	    <img id="modal_patient_document" src="" />
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
<!-- Modal end-->
<!-- Branch Shifting Modal -->
<div class="modal fade" id="branchShiftingModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Shift Branch</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
			<?php echo form_open_multipart('doctor/appointment/shift_branch',array("class"=>"form-horizontal")); ?>
			<input type="hidden" name="appointment_id" id="" class="form-control" value="<?php echo $getAppointmentId; ?>">
		 	<input type="hidden" name="patient_shift_id" id="patient_shift_id" class="form-control" value="<?php echo $patientArr['id']; ?>">
			<input type="hidden" name="patient_shifted_to" id="patient_shifted_to" class="form-control" value="opd">
			<input type="hidden" name="shifted_doctor_id" class="form-control" value="<?php echo $c['doctor_id']; ?>">
			<div class="modal-header flex-column">
          <p class="mt-20 text-center">Please Select Branch before shift this patient</p>
				  <div class="form-group w-100 mt-20">
						<?php
					   $this->CI->load->model('Branch_model');
					   $clinicBranchArr = $this->CI->Branch_model->get_all_branch();
					   ?>
				      <select name="shift_branch_id" id="branch_id" class="form-control select_search" required="">
						<option value="">--Select Branch--</option>
						<?php
						for($i=0;$i<count($clinicBranchArr);$i++)
						{ if($clinicBranchArr[$i]['id']!=$branchArr['id']){
					    ?>
						<option value="<?=$clinicBranchArr[$i]['id']?>"><?=$clinicBranchArr[$i]['name']?></option>
					   <?php } } ?>
					  </select>
					  </div>
				   <div class="form-group mt-20">
						<label class="float-center" for="shifted_remark">Enter Remark</label>
						<textarea class="form-control" name="shifted_remark" id="shifted_remark" cols="60" rows="4"></textarea>
					</div>
					</div>
			   <div class="modal-footer justify-content-center">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
				<button type="submit" id="discountSubmit" class="btn btn-success">Shift Branch</button>
			</div>
			<?php echo form_close(); ?>
      </div>
    </div>
  </div>
</div>
<script>
$(".select_search").select2({
    dropdownParent: $('#branchShiftingModal')
});

$('document').ready(function() {
  $('#branchShifting').click(function(e) {
		e.preventDefault();
    $('#branchShiftingModal').modal('show');
  });
});
</script>
