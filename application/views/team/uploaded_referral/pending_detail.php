<?php
// print('<pre>');
// print_r($pending_ccm_followup);
// print('</pre>');
 ?>
 <a  href="<?php echo site_url('team/ccmfollowup/pending_followup'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
 <h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','CCM Followup'); ?></h5>
 <!--Data display of branch with id-->
 <?php
 	$c = $pending_ccm_followup;
 ?>
 <table class="table table-striped table-bordered">
 <tr><td>Clinic Name</td><td><?php echo $c['clinic_name']; ?></td></tr>

 <tr><td>Doctor Name</td><td><?php echo $c['doctor_name']; ?></td></tr>

 <tr><td>Emp ID</td><td><?php echo $c['emp_id']; ?></td></tr>

 <tr><td>Patient Name</td><td><?php echo $c['patient_name']; ?></td></tr>

 <tr><td>Contact Number</td><td><?php echo $c['contact_no']; ?></td></tr>

 <tr><td>Delivered Date</td><td><?php echo $c['delivered_date']; ?></td></tr>

 <tr><td>Order Status</td><td><?php echo $c['order_status']; ?></td></tr>

 <tr><td>Scheme Name</td><td><?php echo $c['scheme_name']; ?></td></tr>

 <tr><td>COD Amount</td><td><?php echo $c['cod_amount']; ?></td></tr>

 <tr><td>Doctor Remarks</td><td><?php echo $c['doctor_remarks']; ?></td></tr>

 <tr><td>Created At</td><td><?php echo date('d, M Y', strtotime($c['created_at'])); ?></td></tr>

 </table>
 <!--End of Data display of branch with id//-->
