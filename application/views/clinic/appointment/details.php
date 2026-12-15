<a href="<?php echo site_url('clinic/appointment/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<?php 
$UserGroupID=$this->session->userdata('group_id');
$c = $appointment;
$this->CI->load->model('Registration_model');
$patientArr = $this->CI->Registration_model->get_patient_registration($c['patient_id']);	

$this->CI->load->model('Branch_model'); 
$branchArr = $this->CI->Branch_model->get_branch($c['branch_id']);
if($UserGroupID!=16){ 
if($branchArr['type']=='hospital'){ ?> 
<a href="#" class="btn btn-info" id="shift_ipd_<?=$appointment['id']?>" data-id="<?=$appointment['id']?>" data-uhid="<?php echo $appointment['uhid']; ?>" data-type="ipd" data-toggle="modal" data-target="#clickPatientShiftedModal" onClick="clickPatientShiftedModal(this.id)">Shift to IPD<i class="arrow_right"></i></a>
<a href="#" class="btn btn-info" id="shift_daycare_<?=$appointment['id']?>" data-id="<?=$appointment['id']?>" data-uhid="<?php echo $appointment['uhid']; ?>" data-type="day_care" data-toggle="modal" data-target="#clickPatientShiftedModal" onClick="clickPatientShiftedModal(this.id)">Shift to DayCare<i class="arrow_right"></i></a>
<?php }elseif($branchArr['type']=='day_care'){ ?>
<a href="#" class="btn btn-info" id="shift_daycare_<?=$appointment['id']?>" data-id="<?=$appointment['id']?>" data-uhid="<?php echo $appointment['uhid']; ?>" data-type="day_care" data-toggle="modal" data-target="#clickPatientShiftedModal" onClick="clickPatientShiftedModal(this.id)">Shift to DayCare<i class="arrow_right"></i></a>
<?php } } ?>

<div class="padding_10 float_right">
<?php if($UserGroupID==13 || $UserGroupID==14){ ?>
<a href="<?php echo site_url('clinic/appointment/form/'.$c['id']); ?>" class="btn btn-info">Patient Form</a>
<?php } ?>    
<?php /* if($UserGroupID!=16){ 
if($patientArr['patient_type']=='NORMAL' || $patientArr['patient_type']=='Normal'){ ?>
<a href="<?php echo site_url('clinic/appointment/service_therapy/'.$c['id']); ?>" class="btn btn-info">Therapy</a>
<?php }else{ ?>
<a href="<?php echo site_url('clinic/appointment/therapy_planner/'.$c['id']); ?>" class="btn btn-info">Therapy Planner</a>
<a href="<?php echo site_url('clinic/appointment/therapy/'.$c['id']); ?>" class="btn btn-info">Therapy</a>
<?php } } */ ?>
<a href="<?php echo site_url('clinic/appointment/medicine/'.$c['id']); ?>" class="btn btn-info">Medicine</a>
<a href="<?php echo site_url('clinic/appointment/report/'.$c['id']); ?>" class="btn btn-info">Report</a>
<a href="<?= base_url("doctor/PatientInitialForm?uhid={$c['uhid']}&aid={$c['id']}&patient_id={$c['patient_id']}&back=").backUrl() ?>" class="btn btn-success text-light p-1">IAF</a>
<!-- <a href="<?php echo site_url("clinic/appointment/initial_assessment_form/{$c['id']}?iaf=".encrypt($c['uhid'])."&back=".encrypt($_SERVER['REQUEST_URI'])); ?>" class="btn btn-info">History</a> -->
<!-- <a href="<?php echo site_url('clinic/appointment/history/'.$c['id']); ?>" class="btn btn-info">History</a> -->
<a href="<?php echo site_url('clinic/appointment/download/'.$c['id']); ?>" class="btn btn-info" id="download">Download</a>
<?php //if($UserGroupID==14 || $UserGroupID==16 || $UserGroupID==18 || $userGroupID==25){ ?> 
<a href="<?php echo site_url('clinic/appointment/bill/'.$c['id']); ?>" class="btn btn-info">Bill Detail</a>
<?php //} ?>
<?php if($userGroup==13){ ?>
<a href="<?php echo site_url('clinic/appointment/diet_plan/'.$c['id']); ?>" class="btn btn-info">Diet Plan</a>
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
	include APPPATH. "views/diagnosticServices/button.php";
?>

<a href="<?php echo site_url("wallet/patientFiles?uhid={$c['uhid']}&back={$back}"); ?>" class="btn btn-info">Patient Files</a>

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
			   echo $branchArr['name'];?>
			</td></tr>
            <tr><th>Doctor</td><th><?php
			   $this->CI->load->model('Doctor_model');
			   $dataArr = $this->CI->Doctor_model->get_doctor($c['doctor_id']);
			   echo $dataArr['name'];
			   
			   $this->CI->load->model('Diagnosis_model');
			   $d = $this->CI->Diagnosis_model->get_diagnosis($c['diagnosis']);
			   ?>
			</td></tr>
			<tr><th>Patient Panel</th><td><?php echo $c['patient_panel']; ?></td></tr>
			<!--tr><th>Doctor OPD Fee</th><td><?php echo $c['doctor_fee'];  ?></td></tr-->
			<!--tr><th>Entry Fee</th><td><?php echo $c['entry_fee'];  ?></td></tr-->
		    <tr><th>Date App</th><td><?php echo date("d-m-Y", strtotime($c['date_app']));  ?></td></tr>
		    <tr><th>Time Slot</th><td><?php echo $c['time_slot']; ?></td></tr>
            <tr><th>Blood Pressure</th><td><?php echo $c['blood_pressure']; ?></td></tr>
			<tr><th>Sugar Level</th><td><?php echo $c['sugar_level']; ?></td></tr>
			<tr><th>Diagnosis</th><td><?php echo $d['name']; ?></td></tr>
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
            <tr><th>Patient</th><td><?php echo $patientArr['patient']; ?></td></tr>
			<tr><th>Father's/Husband's Name</th><td><?php echo $patientArr['parent_name']; ?></td></tr>
			<tr><th>Gender</th><td><?php echo $patientArr['gender']; ?></td></tr>
			<tr><th>Age</th><td><?php echo $patientArr['age']; ?></td></tr>
			<tr><th>Contact Number</th><td><?php echo "XXXXX".substr($patientArr['contact_number'], 5, 12); ?></td></tr>
			<tr><th>Pin Code</th><td><?php echo $patientArr['pin_code']; ?></td></tr>
			<tr><th>Address</th><td><?php echo $patientArr['address']; ?></td></tr>
			<tr><th>Area</th><td><?php if(!empty($patientArr['area_id'])) { echo $patientArr['area'].'('.$patientArr['area_id'].')'; } ?></td></tr>
			<tr><th>Tehsil</th><td><?php echo $patientArr['tehsil']; ?></td></tr>
			<tr><th>City</th><td><?php echo $patientArr['city']; ?></td></tr>
			<tr><th>State</th><td><?php echo $patientArr['state']; ?></td></tr>
			<tr><th>Marital Status</th><td><?php echo $patientArr['marital_status']; ?></td></tr>
			<tr><th>Aadhar Card No</th><td><?php echo "XXXXXXX".substr($patientArr['aadhar_card_no'],7,12); ?></td></tr>	
			<tr><th>Registred Patient Type</th><td><?php echo $patientArr['patient_type'] ? $patientArr['patient_type'] : 'N\A'; ?></td></tr>
			<tr><th>Patient Sub Type</th><td><?php echo $patientArr['patient_sub_type'] ? $patientArr['patient_sub_type'] : 'N\A'; ?></td></tr>
			<tr><th>Referral Clinic</th><td><?php echo $patientArr['referral_clinic'] ? $patientArr['referral_clinic'] : 'N\A'; ?></td></tr>
			<tr><th>Lead Source</th><td><?php echo $patientArr['source'] ? $patientArr['source'] : 'N\A'; ?></td></tr>
				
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
	 
	 
	 <?php
		$this->CI->load->model('Wallet_model');
		$wallet = $this->CI->Wallet_model->getOnlyPackage($patientArr['uhid']);
			   
		if( $wallet ){ 
		    if( $wallet->pwrm == 0 ){
		        $trcolor = "alert alert-danger";
		    }elseif( $wallet->pwrm < 500 ){
		        $trcolor = "alert alert-warning";
		    }else{
		        $trcolor = "alert alert-success";
		    }
		} ?>
	 
	 </div>
	 <div class="col-md-4 mt-20  pt-1">
	 <table class="table table-striped table-bordered mt-20">            		    
            <?php if($c['patient_ipd_id']){ ?>	
             <tr><th>Patient IPD ID</th><td><?php echo ucfirst($c['patient_ipd_id']); ?></td></tr>
			<?php } ?>	
			<tr><th>Scheme Type</th><td><?php echo $patientArr['scheme_type'] ? $patientArr['scheme_type'] : 'N\A'; ?></td></tr>
			<tr><th>Benificiary ID</th><td><?php echo $patientArr['benificiary_id'] ? $patientArr['benificiary_id'] : 'N\A'; ?></td></tr>
			<tr><th>Insurance Company</th><td><?php echo $patientArr['insurance_company'] ? $patientArr['insurance_company'] : 'N\A'; ?></td></tr>
			<tr><th>Ayush Covered</th><td><?php echo $patientArr['ayush_covered'] ? $patientArr['ayush_covered'] : 'N\A'; ?></td></tr>	
			<tr><th>Occupation</th><td><?php echo $patientArr['occupation']; ?></td></tr>
			<tr><th>Addiction</th><td><?php echo implode(',',unserialize($patientArr['addiction'])); ?></td></tr>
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
<div class="padding_10 text-center">
<a href="<?php echo site_url('clinic/appointment/detail2/'.$c['id']); ?>" class="btn btn-info">More Details <i class="arrow_right"></i></a>
</div>

<?php include('confirm_modal.php'); ?>
<?php include('patient_document_modal.php'); ?>
<?php include('patient_shifted_modal.php'); ?>