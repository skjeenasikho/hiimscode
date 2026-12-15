<a  href="<?php echo site_url('admin/patient/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<!--Data display of patient with id-->
<?php

	$c = $patient;
	$this->CI->load->model('Registration_model');
	$patientArr = $this->CI->Registration_model->get_patient_registration($c['patient_id']);
    $getPatientName = $patientArr['patient'];
	$getPatientUhid = $patientArr['uhid'];
	 
	$this->CI->load->model('Branch_model');
	$branchArr = $this->CI->Branch_model->get_branch($c['branch_id']);
?>
<?php if($userGroup==2 || $userGroup==7){ ?>
<div class="float_right mt-n1">
<?php if($branchArr['type']=='hospital'){ ?> 	
<a href="#" class="btn btn-info shifted_patient" id="<?=$c['id']?>" data-uhid="<?php echo $c['uhid']; ?>" data-type="day_care" data-toggle="modal" data-target="#clickShiftedConfirmModal">Shift to Daycare</a>
<?php }
//$this->CI->load->model('Patient_invoices_model');
//$serviceBill = $this->CI->Patient_invoices_model->get_patient_services_invoices($c['id']);
//if(!empty($serviceBill)){
?>
<a href="<?php echo site_url('admin/patient/discharge/'.$c['id']); ?>" class="btn btn-danger" id="discharge_ipd_<?=$c['id']?>" data-toggle="modal" data-target="#clickConfirmModal">Discharge</a>
<?php //} ?>
</div>
<?php } ?>

<div class="clearfix"></div>
<div class="float_right">
<?php include APPPATH . '/views/blocks/IPDMedicine/EnableServiceBilling.php'; ?>
<?php if($userGroup==1 || $userGroup==2 || $userGroup==8 || $userGroup==22) { ?>
<a href="<?php echo site_url('admin/patient/form/'.$c['id']); ?>" class="btn btn-info my-1">Patient Form</a>
<a href="<?php echo site_url('admin/patient/diet/'.$c['id']); ?>" class="btn btn-info my-1">Diet</a>
<?php } ?>
<?php if($userGroup==1 || $userGroup==2 || $userGroup==9 || $userGroup==15 || $userGroup==17 || $userGroup==20) { ?>
<?php if($patientArr['patient_type']=='NORMAL' || $patientArr['patient_type']=='TPA (Private Insurance)'){ ?>
	<a href="<?php echo site_url('admin/patient/therapy/'.$c['id']); ?>" class="btn btn-info my-1">Therapy</a>
	<?php }else{
	 if($branchArr['is_panel']=='no' || !in_array($patientArr['patient_type'], unserialize($branchArr['panel']))){ ?>
	  <a href="<?php echo site_url('admin/patient/therapy/'.$c['id']); ?>" class="btn btn-info my-1">Therapy</a>
	  <?php }else{ ?>
	<a href="<?php echo site_url('admin/patient/panel_therapy/'.$c['id']); ?>" class="btn btn-info my-1">Therapy</a>
 <?php } } } ?>
<?php if($userGroup==1 || $userGroup==2 || $userGroup==7 || $userGroup==8 || $userGroup==15) { ?>
<a href="<?php echo site_url('admin/patient/nursing_note/'.$c['id']); ?>" class="btn btn-info my-1">Nursing Note</a>
<a href="<?php echo site_url('admin/patient/package/'.$c['id']); ?>" class="btn btn-info my-1">Package</a>
<a href="<?php echo site_url('admin/patient/room/'.$c['id']); ?>" class="btn btn-info my-1">Room</a>
<a href="<?php echo site_url('admin/patient/doctor_visit/'.$c['id']); ?>" class="btn btn-info my-1">Doctor Visit</a>
<?php } ?>
<?php if($userGroup==1 || $userGroup==2 || $userGroup==5 || $userGroup==8 || $userGroup==17) { ?>
<a href="<?php echo site_url('admin/patient/medicine/'.$c['id']); ?>" class="btn btn-info my-1">Medicine</a>
<?php }  if($userGroup !=17){?>
<a href="<?php echo site_url('admin/patient/report/'.$c['id']); ?>" class="btn btn-info my-1">Report</a>
<a href="<?php echo site_url('admin/patient/history/'.$c['id']); ?>" class="btn btn-info my-1">History</a>
<?php } ?>
<?php if($userGroup==1 || $userGroup==2 || $userGroup==5 || $userGroup==7 || $userGroup==8 || $userGroup==15 || $userGroup==17 || $userGroup==32) { ?>
<a href="<?php echo site_url('admin/patient/bill/'.$c['id']); ?>" class="btn btn-info my-1">Bill Detail</a>
<?php } ?>
<?php if($userGroup==7 || $userGroup==8 || $userGroup==3) { ?>
<a href="<?php echo site_url('admin/patient/patient_pdf_file/'.$c['id']); ?>" class="btn btn-info my-1">Patient File</a>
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
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','IPD Detail '); ?></h5>
<table class="table table-striped table-bordered">
        <tr><th>UHID</th><td><?php echo $c['uhid']; ?></td></tr>
		<tr><th width="220">Branch</th><td><?php echo $branchArr['name'];?></td></tr>
            <tr><th>Doctor</td><th><?php
			   $this->CI->load->model('Doctor_model');
			   $dataArr = $this->CI->Doctor_model->get_doctor($c['doctor_id']);
			   echo $dataArr['name'];

			   $this->CI->load->model('Diagnosis_model');
			   $d = $this->CI->Diagnosis_model->get_diagnosis($c['diagnosis']);
			   $sd = $this->CI->Diagnosis_model->get_diagnosis($c['sub_diagnosis']);
			 ?>
			</td></tr>
			<tr><th>Diagnosis</th><td><?php echo $d['name']; ?></td></tr>
			<tr><th>Disease</th><td><?php echo $sd['name']; ?></td></tr>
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
		   <td>
		   <?php
			   $url_uhid = "https://web.hiims.in/home/get_patient_details/".base64_encode($patientArr['uhid']);
			   echo $patientArr['patient'];?>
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

	   </div>
	   <div class="col-md-4 mt-3  pt-1">
		   <?php if(!empty($c['patient_opd_id'])){ ?>
		   <a target="blank" href="<?php echo site_url('admin/patient/opd_details/'.$c['patient_opd_id']); ?>" class="btn-medium btn-info p-1 float-right" style="margin-top:-12px;">Patient OPD Details</a>
		   <?php } 
		   ?>
		<?php HealthCardImage($patientArr); ?>
		<?php 
			$doctorDischarge = selectQuery([
                     'table' => 'meta', 
                     'where' => [ 'post_id' => $c['id'], 'meta_key' => 'doctor_discharge'],
					 'select' => 'meta_value' 
         	]);
			if($doctorDischarge){
				echo "<div style='background: #f1f3fa; margin-top: 20px; padding: 10px; border: 1px solid #e3eaef;'>
						<p class='text-danger m-0'>{$dataArr['name']} has approved the discharge of this patient.</p>
					</div>";
			}
		?>
		

	   <table class="table table-striped table-bordered mt-20">
	    <tr><th>Patient Type</th><td><?php echo $patientArr['patient_type'] ? $patientArr['patient_type'] : 'N\A'; ?></td></tr>
		<tr><th>Patient Sub Type</th><td><?php echo $patientArr['patient_sub_type'] ? $patientArr['patient_sub_type'] : 'N\A'; ?></td></tr>
		<tr><th>Benificiary ID</th><td><?php echo $patientArr['benificiary_id'] ? $patientArr['benificiary_id'] : 'N\A'; ?></td></tr>    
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
 <a href="<?php echo site_url('admin/patient/detail2/'.$c['id']); ?>" class="btn btn-info">More Details <i class="arrow_right"></i></a>
</div>	
<?php include('patient_shifted_modal.php'); ?>
<?php include('discharge_modal.php'); ?>
<?php include('patient_document_modal.php'); ?>
<script type="text/javascript">
  // print an image
  function ImagetoPrint(source,getPatientName,getPatientUhid){
    return "<html><head><script>function step1(){\n" +
           "setTimeout('step2()', 10);}\n" +
           "function step2(){window.print();window.close()}\n" +
           "</scri"+"pt></head><body onload='step1()'>\n" +
           "<img src='" + source + "'/><p>NAME: " + getPatientName + "</p><p>UHID: " + getPatientUhid + "</p></body></html>";  
  }

</script>
