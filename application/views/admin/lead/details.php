<a href="<?php echo $previous_url; ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<!--Data display of appointment with id--> 
<?php
	$c = $leads;
?> 
</div>
<div class="clearfix"></div>
 <div class="form-group p-5"> 
 <div class="row">		
<div class="col-md-6"> 
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Request Detail'); ?></h5>
  <table class="table table-striped table-bordered">   
		<tr><th>REQ ID</th><td><?php echo $c['id'];  ?></td></tr>
		<tr><th width="220">Branch</th><td><?php echo $c['branch_name']; ?></td></tr>
		<tr><th>Patient</th><td><?php echo $c['patient_name']; ?></td></tr>
		<tr><th>Father's/Husband's Name</th><td><?php echo $c['parent_name']; ?></td></tr>
		<tr><th>Gender</th><td><?php echo $c['gender']; ?></td></tr>
		<tr><th>Age</th><td><?php echo $c['age']; ?></td></tr>
		<tr><th>Contact Number</th><td><?php echo "XXXXX".substr($c['contact_number'], 5, 12); ?></td></tr>
		<tr><th>Pin Code</th><td><?php echo $c['pin_code']; ?></td></tr>
		<tr><th>Address</th><td><?php echo $c['address']; ?></td></tr>
  </table>
</div>
<div class="col-md-6 mt-5"> 
  <table class="table table-striped table-bordered">   
		<tr><th>Area</th><td><?php if(!empty($c['area_id'])) { echo $c['area'].'('.$c['area_id'].')'; } ?></td></tr>
		<tr><th>Tehsil</th><td><?php echo $c['tehsil']; ?></td></tr>
		<tr><th>City</th><td><?php echo $c['city']; ?></td></tr>
		<tr><th>State</th><td><?php echo $c['state']; ?></td></tr>
		<tr><th>Patient Type</th><td><?php echo $c['patient_type'] ? $c['patient_type'] : 'N\A'; ?></td></tr>
		<tr><th>Patient Sub Type</th><td><?php echo $c['patient_sub_type'] ? $c['patient_sub_type'] : 'N\A'; ?></td></tr>
		<tr><th>Benificiary ID</th><td><?php echo $c['benificiary_id'] ? $c['benificiary_id'] : 'N\A'; ?></td></tr>
		<tr><th>Diagnosis</th><td><?php echo $c['diagnosis'] ? $c['diagnosis'] : 'N\A'; ?></td></tr>
		<tr><th>Remark</th><td><?php echo $c['remark']; ?></td></tr>			
  </table>
</div>
</div>
</div>
<!--End of Data display of leads with id//--> 
