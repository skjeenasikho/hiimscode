<h5 class="font-20 mt-15 mb-1">Shifted Request</h5>
<div style="clear:both;"></div>
<?php
// print('<pre>');
// print_r($leads);
// print('</pre>');
$branchID=$this->session->userdata('login_branch');
echo "branch: ".$branchID;
?>
<!--Data display of appointment-->
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	    <th>#</th>
		<th>Req. ID</th>
		<th>Patient</th>
		<th>Contact</th>
		<th>Branch</th>
		<th>Gender</th>
		<th>City</th>
		<th>State</th>
        <th>Referral User</th>
		<th>Created At</th>
		<th data-orderable="false">Actions</th>
    </tr>
</thead>
<tbody>
	<?php $sr=1;
	   foreach($leads as $c){
		?>
    <tr>
	    <td><?php echo $sr; ?></td>
		<td><a href="<?php echo site_url('admin/lead/detail/'.$c['id']); ?>" title="view"><?php echo $c['id']; ?></a></td>
		<td><?php echo $c['patient_name']; ?></td>
		<td><?php echo  "XXXXX".substr($c['contact_number'], 5, 12); ?></td>
		<td><?php echo $c['branch_name']; ?></td>
		<td><?php echo $c['gender']; ?></td>
		<td><?php echo $c['city']; ?></td>
		<td><?php echo $c['state']; ?></td>
		<td>
          <?php
          if(!empty($c['field_user_name'])) {
              $referralUserName = $c['field_user_name'];
          } else if(!empty($c['doctor_name'])) {
              $referralUserName = $c['doctor_name'];
          } else {
              $referralUserName = 'N\A';
          }

          if(!empty($c['user_group_name'])) {
              $referralGroupName = $c['user_group_name'];
          } else {
              $referralGroupName = 'Doctor';
          }
          echo $referralUserName.' <small>('.$referralGroupName.')</small>';
          ?>
        </td>
		<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?></td>
		<td>
		    <a href="<?php echo site_url('admin/lead/detail/'.$c['id']); ?>" class="action-icon" title="view"> <i class="zmdi zmdi-eye"></i></a>
			<?php if(!in_array(_allSession('group_id'), [VIEWGROUP]) ){ ?>
			<a href="<?php echo site_url('admin/registration/index/?no='.$c['contact_number']); ?>" class="action-icon" title="confirm"> <i class="zmdi zmdi-check"></i></a>
			<?php } ?>
	    </td>
    </tr>
	<?php $sr++; } ?>
</tbody>
</table>
<!--End of Data display of appointment//-->
