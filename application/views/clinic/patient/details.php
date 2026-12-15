<?php 
$c = $patient;
$this->CI->load->model('Registration_model');
$patientArr = $this->CI->Registration_model->get_patient_registration($c['patient_id']);
?>
<?php $groupId=$this->session->userdata('group_id'); ?>
<?php if($groupId != TPAGROUPID){?>
<a  href="<?php echo site_url('clinic/patient/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<?php }else{
if($patientArr['patient_type']=='TPA' || $patientArr['patient_type']=='TPA (Private Insurance)'){	
?>
<a  href="<?php echo site_url('clinic/patient/tpa'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<?php }
} ?>
<?php if($groupId != TPAGROUPID){?>
<a  href="<?php echo site_url('clinic/patient/photo/'.$patient['id']); ?>" class="btn btn-info text-white">Take Photo</a>
<?php } ?>
<!--Data display of patient with id--> 
<?php
$UserGroupID=$this->session->userdata('group_id');
$branchId=$this->session->userdata('login_branch');
$this->CI->load->model('Branch_model');
$dataArrBracnh = $this->CI->Branch_model->get_clinic_branch_byuserID($this->session->userdata('id'));
$branchIds = explode(",", $dataArrBracnh['branch_ids']); 
$this->CI->load->model('Branch_model');
$branchArr = $this->CI->Branch_model->get_branch($c['branch_id']);
if($UserGroupID!=16){ ?> 
<div class="float_right mt-n4">
<?php 
if(!in_array($patientArr['patient_type'], $panels, true)) {
//if($groupId != TPAGROUPID){
if($branchArr['type']=='hospital'){ ?> 	
<a href="#" class="btn btn-info shifted_patient" id="<?=$c['id']?>" data-uhid="<?php echo $c['uhid']; ?>" data-type="day_care" data-toggle="modal" data-target="#clickShiftedConfirmModal">Shift to Daycare</a>
<?php } } ?> 
<?php
//$this->CI->load->model('Patient_invoices_model');
//$serviceBill = $this->CI->Patient_invoices_model->get_patient_services_invoices($c['id']);  
if($UserGroupID==13 || $UserGroupID==14 || $UserGroupID==16 || $userGroupID==25){
?> 
<a href="<?php echo site_url('clinic/patient/discharge/'.$c['id']); ?>" class="btn btn-danger" id="discharge_ipd_<?=$c['id']?>" data-toggle="modal" data-target="#clickConfirmModal">Discharge</a> 
<?php } 
} 
?>
</div>
<div class="clearfix"></div>
<div class="float_right">
<?php if($UserGroupID==13 || $UserGroupID==14){ ?>
<a href="<?php echo site_url('clinic/patient/form/'.$c['id']); ?>" class="btn btn-info my-1">Patient Form</a>
<?php } ?>    
<?php if($UserGroupID!=16){ 
if($patientArr['patient_type']=='NORMAL' || $patientArr['patient_type']=='Normal'){ ?>
<a href="<?php echo site_url('clinic/patient/service_therapy/'.$c['id']); ?>" class="btn btn-info my-1">Therapy</a>
<?php }else{ if($c['therapy_approval']=='yes'){ ?>
<?php if($groupId != TPAGROUPID){?>
<a href="<?php echo site_url('clinic/patient/therapy_planner/'.$c['id']); ?>" class="btn btn-info my-1">Therapy Planner</a>
<a href="<?php echo site_url('clinic/patient/therapy/'.$c['id']); ?>" class="btn btn-info my-1">Therapy</a>
<?php } ?>
<?php }else{ if (in_array($branchId, $branchIds)) { ?>
<?php if($groupId != TPAGROUPID){?>
  <a href="<?php echo site_url('clinic/patient/therapy_approval/'.$c['id']); ?>" class="btn btn-danger" id="approval_id_<?=$c['id']?>" data-toggle="modal" data-target="#clickConfirmTherapyModal" title="need approval from admin">therapy approval pending</a> 
  <?php } ?>
  <?php }else { 
	if($groupId != TPAGROUPID){
	echo '<a href="#" class="btn btn-danger" title="need approval from admin">therapy approval pending</a> '; }  } } ?>
<?php } ?>

<?php if($groupId != TPAGROUPID){?>
<a href="<?php echo site_url('clinic/patient/nursing_note/'.$c['id']); ?>" class="btn btn-info my-1">Nursing Note</a>
<a href="<?php echo site_url('clinic/patient/package/'.$c['id']); ?>" class="btn btn-info my-1">Package</a> 
<a href="<?php echo site_url('clinic/patient/diet/'.$c['id']); ?>" class="btn btn-info my-1">Diet</a>
<a href="<?php echo site_url('clinic/patient/room/'.$c['id']); ?>" class="btn btn-info my-1">Room</a>
<a href="<?php echo site_url('clinic/patient/doctor_visit/'.$c['id']); ?>" class="btn btn-info my-1">Doctor Visit</a>
<?php } ?>
<?php } ?>
<?php //if($userGroupID==TPAGROUPID){ 
	if($patientArr['patient_type']=='TPA' || $patientArr['patient_type']=='TPA (Private Insurance)'){
	?>
<a href="<?php echo site_url('clinic/patient/attendant_bill/'.$c['id']); ?>" class="btn btn-info my-1">Attendant Bill</a>
<a href="<?php echo site_url('clinic/patient/lab_tpa/'.$c['id']); ?>" class="btn btn-info my-1">Lab Detail</a>
<?php } ?>
<a href="<?php echo site_url('clinic/patient/medicine/'.$c['id']); ?>" class="btn btn-info my-1">Medicine</a>
<?php if($groupId != TPAGROUPID){?>
<a href="<?php echo site_url('clinic/patient/report/'.$c['id']); ?>" class="btn btn-info my-1">Report</a>
<a href="<?php echo site_url('clinic/patient/download/'.$c['id']); ?>" class="btn btn-info my-1">Download</a>
<?php } ?>

<?php //if($userGroupID==TPAGROUPID){ 
	if($patientArr['patient_type']=='TPA' || $patientArr['patient_type']=='TPA (Private Insurance)'){
	?>
<a href="<?php echo site_url('clinic/patient/bill_tpa/'.$c['id']); ?>" class="btn btn-info my-1">Bill Detail</a>
<?php
 $this->CI->load->model('Diagnosis_model');
 $pdisDetail = $this->CI->Patient_model->getPatientSoftDischarge($c['id'],'tpa_discharge');
if(empty($pdisDetail)){ ?>
<a href="#" class="btn btn-danger my-1 softDischargeBtn" data-url="<?php echo site_url('clinic/patient/softdischarge/'.$c['id']); ?>">  Discharge</a>
<?php }
 }else{ ?>
<?php if (in_array($UserGroupID, [14, 16, 18, 25])) { ?>
<a href="<?php echo site_url('clinic/patient/bill/'.$c['id']); ?>" class="btn btn-info my-1">Bill Detail</a>
<?php } ?>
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
<?php if($groupId != TPAGROUPID){?>
<a href="<?php echo site_url("wallet/patientFiles?uhid={$c['uhid']}&back={$back}"); ?>" class="btn btn-info">Patient Files</a>
<?php } ?>

<?= "<a href='{$siteUrl}' class='btn btn-info mr-1' style='background:#ffd248; color: black;'>Wallet</a>"; ?>

</div>
<div class="clearfix"></div>
<div class="form-group"> 
 <div class="row">		
<div class="col-md-4"> 
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','IPD Detail '); ?></h5>
<table class="table table-striped table-bordered">
        <tr><th>UHID</th><td><?php echo $c['uhid']; ?></td></tr>         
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
		<tr><th>Diagnosis</th><td><?php echo $d['name']; ?></td></tr>
		<tr><th>Patient Type</th><td><?php echo $c['patient_panel']; ?></td></tr>
		<tr><th>Remark</th><td><?php echo $c['remark']; ?></td></tr>
		<?php if($c['patient_opd_id']){ ?>	
		 <tr><th>Patient OPD ID</th><td><?php echo ucfirst($c['patient_opd_id']); ?></td></tr>
		<?php } ?>	
		<tr><th>Consent</th><td><?php if($c['disclaimer']==1){ echo "Yes"; }else{ echo "No"; } ?></td></tr>
		<tr><th>Created At</th><td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?></td></tr>
			
		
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
            <tr><th>Patient</th>
		   <td><?php echo $patientArr['patient'];?>
			   </td></tr>
            <tr><th>Father's/Husband's Name</th><td><?php echo $patientArr['parent_name']; ?></td></tr>
			<tr><th>Gender</th><td><?php echo $patientArr['gender']; ?></td></tr>
			<tr><th>Contact Number</th><td><?php echo "XXXXX".substr($patientArr['contact_number'], 5, 12); ?></td></tr>
			<tr><th>Marital Status</th><td><?php echo $patientArr['marital_status']; ?></td></tr>
			<tr><th>Pin Code</th><td><?php echo $patientArr['pin_code']; ?></td></tr>
			<tr><th>Address</th><td><?php echo $patientArr['address']; ?></td></tr>
			<tr><th>Area</th><td><?php if(!empty($patientArr['area_id'])) { echo $patientArr['area'].'('.$patientArr['area_id'].')'; } ?></td></tr>
			<tr><th>Tehsil</th><td><?php echo $patientArr['tehsil']; ?></td></tr>
			<tr><th>City</th><td><?php echo $patientArr['city']; ?></td></tr>
			<tr><th>State</th><td><?php echo $patientArr['state']; ?></td></tr>
			<tr><th>Registred Patient Type</th><td><?php echo $patientArr['patient_type'] ? $patientArr['patient_type'] : 'N\A'; ?></td></tr>
			<tr><th>Patient Sub Type</th><td><?php echo $patientArr['patient_sub_type'] ? $patientArr['patient_sub_type'] : 'N\A'; ?></td></tr>
			<tr><th>Benificiary ID</th><td><?php echo $patientArr['benificiary_id'] ? $patientArr['benificiary_id'] : 'N\A'; ?> </td></tr>
            <tr><th>Scheme Type</th><td><?php echo $patientArr['scheme_type'] ? $patientArr['scheme_type'] : 'N\A';  if($patientArr['patient_type']=='TPA') echo '<a href="#" class="btn btn-info float_right" data-type="day_care" data-toggle="modal" data-target="#clickSchemeTypeModal"><i class="zmdi zmdi-edit"></i></a>'; ?></td></tr>			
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
		<?php if(!empty($c['patient_opd_id'])){ ?>
		<?php if($groupId != TPAGROUPID){?>
		 <a target="blank" href="<?php echo site_url('clinic/patient/opd_details/'.$c['patient_opd_id']); ?>" class="btn-medium btn-info p-1 float-right" style="margin-top:-12px;">Patient OPD Details</a>
		<?php } ?>	
		<?php } ?>	
	   <table class="table table-striped table-bordered mt-20">
	   <tr><th>Insurance Company</th><td><?php echo $patientArr['insurance_company'] ? $patientArr['insurance_company'] : 'N\A'; ?></td></tr>
	   <tr><th>Ayush Covered</th><td><?php echo $patientArr['ayush_covered'] ? $patientArr['ayush_covered'] : 'N\A'; ?></td></tr>	
	   <tr><th>Aadhar Card No</th><td><?php echo "XXXXXXX".substr($patientArr['aadhar_card_no'],7,12); ?></td></tr>
	   <tr><th>Occupation</th><td><?php echo $patientArr['occupation']; ?></td></tr>
	   <tr><th>Addtction</th><td><?php echo implode(', ', unserialize($patientArr['addiction']));  ?></td></tr>
	    <tr><th>Age</th><td><?php echo $patientArr['age']; ?></td></tr>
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
	
<div class="padding_10 text-center">
<a href="<?php echo site_url('clinic/patient/detail2/'.$c['id']); ?>" class="btn btn-info">More Details <i class="arrow_right"></i></a>
</div>

<?php include('patient_shifted_modal.php'); ?>
<?php include('discharge_modal.php'); ?>
<?php include('patient_document_modal.php'); ?>
<?php include('therapy_approval_modal.php'); ?>
<?php include('soft_discharge_modal.php'); ?>
<?php include('scheme_type_modal.php'); ?>
<script>
$(document).on('click', '.softDischargeBtn', function (e) {
    e.preventDefault();
    var url = $(this).attr('data-url');
    $('#confirmDischargeBtn').attr('href', url);
    $('#softDischargeConfirmModal').modal('show');
});
</script>