<!--Data display of patient with id-->
<?php
	$c = $patient;
?>
<div class="padding_10 float_right">
<a href="<?php echo site_url('team/patient/form/'.$c['uhid']); ?>" class="btn btn-info">Patient Form</a>
<a href="<?php echo site_url('team/patient/report/'.$c['uhid']); ?>" class="btn btn-info">Patient Report</a>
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
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Patient Detail '); ?></h5>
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
		<tr><th>Patient</th><td><?php echo $c['patient'];?></td></tr>
        <tr><th>Father's/Husband's Name</th><td><?php echo $c['parent_name']; ?></td></tr>
		<tr><th>Gender</th><td><?php echo $c['gender']; ?></td></tr>
		<tr><th>Age</th><td><?php echo $c['age']; ?></td></tr>
		<tr><th>Contact Number</th><td><?php echo "XXXXXXX" . substr($c['contact_number'], 7, 12); ?></td></tr>
		<tr><th>Address</th><td><?php echo $c['address']; ?></td></tr>
		<tr><th>City</th><td><?php echo $c['city']; ?></td></tr>
		<tr><th>State</th><td><?php echo $c['state']; ?></td></tr>
	</table>
	</div>
	<div class="col-md-4  mt-20  pt-1">
    <table class="table table-striped table-bordered mt-20">
		<tr><th>Patient Type</th><td><?php echo $c['patient_type'] ? $c['patient_type'] : 'N\A'; ?></td></tr>
		<tr><th>Patient Sub Type</th><td><?php echo $c['patient_sub_type'] ? $c['patient_sub_type'] : 'N\A'; ?></td></tr>
		<tr><th>Benificiary ID</th><td><?php echo $c['benificiary_id'] ? $c['benificiary_id'] : 'N\A'; ?></td></tr>
		<tr><th>Insurance Company</th><td><?php echo $c['insurance_company'] ? $c['insurance_company'] : 'N\A'; ?></td></tr>
		<tr><th>Ayush Covered</th><td><?php echo $c['ayush_covered'] ? $c['ayush_covered'] : 'N\A'; ?></td></tr>
		<tr><th>Marital Status</th><td><?php echo $c['marital_status']; ?></td></tr>
		<tr><th>Aadhar Card No</th><td><?php echo $c['aadhar_card_no']; ?></td></tr>
	    <tr><th>Occupation</th><td><?php echo $c['occupation']; ?></td></tr>
		<tr><th>Addtction</th><td><?php echo implode(', ', unserialize($c['addiction']));  ?></td></tr>
        <tr><th>Height</th><td><?php echo $c['height']; ?></td></tr>
		<tr><th>Weight</th><td><?php echo $c['weight']; ?></td></tr>
	    </table>
	   </div>
	   <div class="col-md-4 mt-20  pt-1">
	    <table class="table table-striped table-bordered mt-20">
	    <tr><th>Blood Group</th><td><?php echo $c['blood_group']; ?></td></tr>
		<tr><th>Allergies</th><td><?php echo $c['allergies']; ?></td></tr>
		<tr><th>Surgeries</th><td><?php echo $c['surgeries']; ?></td></tr>
		<tr><th>Diet Type</th><td><?php echo $c['diet_type']; ?></td></tr>
		<tr><th>Remark</th><td><?php echo $c['remark']; ?></td></tr>
           <tr><th>Created At</th><td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?></td></tr>
	   </table>
       </div>
	    </div>
	</div>
