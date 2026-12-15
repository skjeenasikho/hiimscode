<a href="<?php echo site_url('admin/appointment/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>

<!--Data display of appointment with id--> 
<?php
	$c = $appointment;
?> 
<div class="padding_10 float_right">
<?php if( in_array($userGroup, [1, 8, VIEWGROUP]) ){ ?>
		<a href="<?= base_url("doctor/PatientInitialForm?uhid={$c['uhid']}&aid={$c['id']}&patient_id={$c['patient_id']}&back=").backUrl() ?>" class="btn btn-success text-light p-1">IAF</a>
<?php } ?>
<?php if($c['status']=='inactive') { ?>
<a href="<?php echo site_url('admin/appointment/inactive_opd_bill/'.$c['id']); ?>" class="btn btn-info">Bill Detail</a>
<?php } ?>
<?php
    $walletAccess = WalletAccess;
    $paymentLinkAccess = $walletAccess;
	$back = urlencode(site_url($_SERVER['REDIRECT_URL']));
	if( empty($_SERVER['REDIRECT_URL']) ){
		$back = urlencode(site_url($_SERVER['SCRIPT_PATH']));
	}
    $siteUrl = site_url("wallet?uid={$c['uhid']}&back={$back}");
    // if( in_array($userGroup,$walletAccess) ){
    		
    // }
?>
<?= "<a href='{$siteUrl}' class='btn btn-info mr-1' style='background:#ffd248; color: black;'>Wallet</a>"; ?>
</div>
<div class="clearfix"></div>
 <div class="form-group"> 
 <div class="row">		
<div class="col-md-4"> 
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Appointment Detail'); ?></h5>
<table class="table table-striped table-bordered">   
            <tr><th>UHID</th><td><?php echo $c['uhid'];  ?></td></tr>
			<tr><th>OPD ID</th><td><?php echo $c['id'];  ?></td></tr>
		    <tr><th width="220">Branch</th><td><?php
			   $this->CI->load->model('Branch_model');
			   $branchArr = $this->CI->Branch_model->get_branch($c['branch_id']);
			   echo $branchArr['name'];?>
			</td></tr>
            <tr><th>Doctor</td><th><?php
			   $this->CI->load->model('Doctor_model');
			   $dataArr = $this->CI->Doctor_model->get_doctor($c['doctor_id']);
			   echo $dataArr['name'];
			   
			    $this->CI->load->model('Diagnosis_model');
			   $d = $this->CI->Diagnosis_model->get_diagnosis($c['diagnosis']);
			   $sd = $this->CI->Diagnosis_model->get_diagnosis($c['sub_diagnosis']);
			   ?>
			</td></tr>
			<tr><th>Doctor OPD Fee</th><td><?php echo $c['doctor_fee'];  ?></td></tr>
			<tr><th>Entry Fee</th><td><?php echo $c['entry_fee'];  ?></td></tr>
		    <tr><th>Date App</th><td><?php echo date("d-m-Y", strtotime($c['date_app']));  ?></td></tr>
		    <tr><th>Time Slot</th><td><?php echo $c['time_slot']; ?></td></tr>
            <tr><th>Blood Pressure</th><td><?php echo $c['blood_pressure']; ?></td></tr>
			<tr><th>Sugar Level</th><td><?php echo $c['sugar_level']; ?></td></tr>
			<tr><th>Diagnosis</th><td><?php echo $d['name']; ?></td></tr>
			<tr><th>Disease</th><td><?php echo $sd['name']; ?></td></tr>
			<tr><th>Temperature</th><td><?php echo $c['temperature']; ?></td></tr>
            <tr><th>Remark</th><td><?php echo $c['remark']; ?></td></tr>			
			<tr><th>Created Date</th><td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?></td></tr>								
	  </table>
	  <h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Referral Detail '); ?></h5>
<?php  
   $this->CI->load->model('Registration_model');
   $dataReferral = $this->CI->Registration_model->get_patient_referral($c['uhid']);
?>	
<table class="table table-striped table-bordered">
    <tr><th>Source</th><td><?php echo $dataReferral['source'] ? $dataReferral['source'] : 'N\A'; ?></td></tr>         
    <tr><th>Sub Source</th><td><?php echo $dataReferral['source_selected'] ? $dataReferral['source_selected'] : 'N\A'; ?></td></tr>  
	<tr><th>Referral Doctor</th><td><?php echo $dataReferral['doctor_name'] ? $dataReferral['doctor_name'] : 'N\A'; ?></td></tr>         
	<tr><th width="220">Referral Name</th><td><?php echo $dataReferral['referral_name'] ? $dataReferral['referral_name'] : 'N\A'; ?></td></tr>
	<tr><th>Mobile</th><td><?php echo $dataReferral['referral_mobile'] ? $dataReferral['referral_mobile'] : 'N\A'; ?></td></tr>
</table>
	</div>
	<div class="col-md-4">
	<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Patient Details'); ?></h5> 
	<table class="table table-striped table-bordered">  
            <tr><th>Patient</th><td>
			<?php
			   $this->CI->load->model('Registration_model');
			   $patientArr = $this->CI->Registration_model->get_patient_registration($c['patient_id']);
			   echo $patientArr['patient']; ?>
		    </td></tr>
			<tr><th>Father's/Husband's Name</th><td><?php echo $patientArr['parent_name']; ?></td></tr>
			<tr><th>Gender</th><td><?php echo $patientArr['gender']; ?></td></tr>
			<tr><th>Age</th><td><?php echo $patientArr['age']; ?></td></tr>
			<tr><th>Contact Number</th><td><?php echo  "XXXXX".substr($patientArr['contact_number'], 5, 12); ?></td></tr>
			<tr><th>Pin Code</th><td><?php echo $patientArr['pin_code']; ?></td></tr>
			<tr><th>Address</th><td><?php echo $patientArr['address']; ?></td></tr>
			<tr><th>Area</th><td><?php if(!empty($patientArr['area_id'])) { echo $patientArr['area'].'('.$patientArr['area_id'].')'; } ?></td></tr>
			<tr><th>Tehsil</th><td><?php echo $patientArr['tehsil']; ?></td></tr>
			<tr><th>City</th><td><?php echo $patientArr['city']; ?></td></tr>
			<tr><th>State</th><td><?php echo $patientArr['state']; ?></td></tr>
			<tr><th>Marital Status</th><td><?php echo $patientArr['marital_status']; ?></td></tr>
			<tr><th>Aadhar Card No</th><td><?php echo $patientArr['aadhar_card_no']; ?></td></tr>	
			<tr><th>Patient Type</th><td><?php echo $patientArr['patient_type'] ? $patientArr['patient_type'] : 'N\A'; ?></td></tr>
			<tr><th>Patient Sub Type</th><td><?php echo $patientArr['patient_sub_type'] ? $patientArr['patient_sub_type'] : 'N\A'; ?></td></tr>
				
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
	 <?php HealthCardImage($patientArr); ?>
	 <table class="table table-striped table-bordered mt-20">            		    
            <?php if($c['patient_ipd_id']){ ?>	
             <tr><th>Patient IPD ID</th><td><?php echo ucfirst($c['patient_ipd_id']); ?></td></tr>
			<?php } ?>	
			<tr><th>Benificiary ID</th><td><?php echo $patientArr['benificiary_id'] ? $patientArr['benificiary_id'] : 'N\A'; ?></td></tr>
			<tr><th>Insurance Company</th><td><?php echo $patientArr['insurance_company'] ? $patientArr['insurance_company'] : 'N\A'; ?></td></tr>
			<tr><th>Ayush Covered</th><td><?php echo $patientArr['ayush_covered'] ? $patientArr['ayush_covered'] : 'N\A'; ?></td></tr>	
			<tr><th>Occupation</th><td><?php echo $patientArr['occupation']; ?></td></tr>
			<tr><th>Addiction</th><td><?php echo implode(', ', unserialize($patientArr['addiction']));  ?></td></tr>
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
					<div class="col-md-3"> 
                      <table class="table table-striped table-bordered">         
						<tr><th width="220">Father's/Guardian's Name</th><td><?php echo $patientArr['guardian_name']; ?></td></tr>
						<tr><th>Mobile</th><td><?php echo $patientArr['guardian_mobile']; ?></td></tr>
						<tr><th>Age</th><td><?php echo $patientArr['guardian_age']; ?></td></tr>
						<tr><th>Occupation</th><td><?php echo $patientArr['guardian_occupation']; ?></td></tr>
						<tr><th>Medical History</th><td><?php echo $patientArr['guardian_medical_history']; ?></td></tr>
				      </table>
				   </div>
				   <div class="col-md-3"> 
                      <table class="table table-striped table-bordered">         
						<tr><th width="220">Mother's Name</th><td><?php echo $patientArr['guardian_name']; ?></td></tr>
						<tr><th>Mobile</th><td><?php echo $patientArr['guardian_mobile']; ?></td></tr>
						<tr><th>Age</th><td><?php echo $patientArr['guardian_age']; ?></td></tr>
						<tr><th>Occupation</th><td><?php echo $patientArr['guardian_occupation']; ?></td></tr>
						<tr><th>Medical History</th><td><?php echo $patientArr['guardian_medical_history2']; ?></td></tr>
				      </table>
				   </div>
				   <div class="col-md-3"> 
                      <table class="table table-striped table-bordered">         
						<tr><th>Spouse's Name</th><td><?php echo $patientArr['spouse_name']; ?></td></tr>
						<tr><th>Mobile</th><td><?php echo $patientArr['spouse_mobile']; ?></td></tr>
						<tr><th>Age</th><td><?php echo $patientArr['spouse_age']; ?></td></tr>
						<tr><th>Occupation</th><td><?php echo $patientArr['spouse_occupation']; ?></td></tr>
						<tr><th>Medical History</th><td><?php echo $patientArr['spouse_medical_history']; ?></td></tr>
				      </table>
				   </div>
				   <div class="col-md-3"> 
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
						<tr><th>Medicine</th><th>Med Name <span class="small">(if not in stock)</span></th><th>By Doctor</th><th>Dosage</th><th>Frequency</th><th>Days</th><th>Type</th><th>remark</th><th>Status</th><th>Date</th></tr>
						<?php 
						 $this->CI->load->model('Medicine_model');
			             $patientMedArr = $this->CI->Medicine_model->get_patient_medicine_list($appointment['id']);
						 foreach($patientMedArr as $c){ 
						?>
						<tr>
						 <td><?php echo $c['medicine_name'] ? $c['medicine_name'] : 'N/A'; ?></td>
						 <td><?php echo $c['outside_medicine_name'] ? $c['outside_medicine_name'] : 'N/A'; ?></td>
						 <td><?php 
							  $this->CI->load->model('Doctor_model');
							  $doctorArr = $this->CI->Doctor_model->get_doctor($c['doctor_id']);
							   echo $doctorArr['name'] ? $doctorArr['name'] : 'N/A';
							  ?>
						 </td>
						<td><?php echo $c['dosage']; ?></td>
						<td><?php echo $c['frequency']; ?></td>
						<td><?php echo $c['days']; ?></td>
						<td><?php echo ucfirst($c['medicine_type']); ?></td>
						<td><?php echo $c['remark']; ?></td>
						<td><?php echo $c['medicine_type']!='outside' ? ucfirst($c['status']) : 'N\A'; ?></td>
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
							    $reportType = pathinfo($c['report_image'], PATHINFO_EXTENSION);
							    if($reportType=='pdf'){
								?>
								<a href="<?php echo base_url().'public/'.$c['report_image']?>" target="_blank">
								<img src="<?php echo base_url().'public/uploads/pdf-logo.jpg'; ?>" class="picture_50x50 img_patient_report">
								</a>
								<?php }else{ ?>
							    <img src="<?php echo base_url().'public/'.$c['report_image']?>" class="picture_50x50 img_patient_report" data-toggle="modal" data-target="#patientReportModal" onClick="patientReportClick(this.id)" id="reportModal_<?= $c['id']?>">
							   <?php
								 }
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
<div class="panel-group mb-10" id="accordion" role="tablist" aria-multiselectable="true">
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
						<tr><th>Chief Complaint</th><th>Associated Complaint</th><th>General H/O</th><th>Stress</th><th>Bowel</th><th>Appetate</th><th>Micturition</th><th>Sleep</th><th>Medicine History</th><th>Diagnose</th><th>K/C/O</th><th>Gyne/obs</th><th>M/C</th><th>Date</th></tr>		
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
						 <td><?php echo $c['k_c_o']; ?></td>
						 <td><?php echo $c['gyne_obs']; ?></td>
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
<!--End of Data display of patient log history with uhid//--> 
<div class="panel-group mb-10" id="accordion" role="tablist" aria-multiselectable="true">
        <div class="panel panel-default">
            <div class="panel-heading" role="tab" id="headingOne">
                <h4 class="panel-title">
                    <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseNine" aria-expanded="true" aria-controls="collapseNine">
                        <i class="more-less fa fa-plus"></i> Patient Log History
                    </a>
                </h4>
            </div>
            <div id="collapseNine" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                <div class="panel-body">
				     <div class="form-group"> 
					 <div class="row">		
					<div class="col-md-12"> 
                      <table class="table table-striped table-bordered">         
						<tr><th>Log Title</th><th>Branch</th><th>Description</th><th>Added By</th><th>Date</th></tr>		
						<?php 						
                         $this->CI->load->model('Logs_model');
						 $logHistory = $this->CI->Logs_model->get_patient_log_history($appointment['uhid']);
						foreach($logHistory as $c){ ?>
						<tr>
					     <td><?php echo $c['log_title']; ?></td>
						 <td><?php echo $c['branch_name']; ?></td>
						 <td><?php echo $c['notes']; ?></td>
						 <td><?php echo $c['added_by']; ?></td>
						 <td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?> </td>		
					</tr>
					<?php } ?>
		            </table>
		             <!--No data-->
						<?php if(count($logHistory)==0){ ?>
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
<!--End of Data display of patient  log history//--> 
<?php include('confirm_modal.php'); ?>
<?php include('patient_document_modal.php'); ?>
<?php include('patient_shifted_modal.php'); ?>