<div class="">
	<a href="<?php echo site_url('team/vopd'); ?>" class="btn btn-success float_right mb-2">Refresh</a>
</div>
<h5 class="font-20 mb-1"><?php echo str_replace('_', ' ', 'Consultations List'); ?></h5>
<?php
$UserGroupID = $this->session->userdata('group_id');
?>

<div style="clear:both;"></div>
<!--Data display of appointment-->
<table id="state-saving-datatables" class="table activate-select dt-responsive nowrap">
<input type="text" id="searchByPhone">
<input type="text" id="myInputTextField">
	<thead>
		<tr>
			<th>Id</th>
			<th>Name</th>
			<th>Amount</th>
			<th>Report</th>
			<th>Phone No</th>
			<th>Gender</th>
			<th class="d-none">number</th>
			<?php if ($UserGroupID != 11) { ?>
				<th>Disease</th>
			<?php } ?>
			<th>Preferred Date & Time</th>
			<th>Expert Name</th>
			<?php if ($UserGroupID == 11) { ?>
				<th>Payment Status</th>
			<?php } ?>
			<th>Status</th>
			<th>Created</th>
			<th data-orderable="false">Actions</th>
		</tr>
	</thead>
	<tbody>
		<?php $sr = 1;
		foreach ($prebooking as $c) {
		?>
			<tr>
				<td><a href="<?php echo site_url('team/vopd/detail/' . $c['id']); ?>" title="view"><?php echo $c['video_id']; ?></a></td>
				<td><?php echo $c['patient']; ?></td>
				<td><?php echo $c['Price']; ?></td>
				<?php if ($c['patient_report']) { ?>
					<td><a href="<?php echo base_url() . 'public/' . $c['patient_report']; ?>" target="blank">View</a></td>
				<?php } else { ?>
					<td>N\A</td>
				<?php } ?>
				<td>
					<?php
					$mobnum = $c['contact_number'];
					for ($i = 4; $i < 7; $i++) {
						$mobnum = substr_replace($mobnum, "*", $i, 1);
					}
					echo $mobnum;
					?>
				</td>
				<td class="d-none"><?php echo $c['contact_number']; ?></td>
				<td><?php echo $c['gender']; ?></td>
				<?php if ($UserGroupID != 11) { ?>
					<td><?php echo $c['diagnosis']; ?></td>
				<?php } ?>
				<td>
					<?php if ($c['video_status'] == 'inprogress') {
						echo 'Payment Pending';
					} else {
						echo $c['date_app'] . ' ' . $c['time_slot'];
					} ?>
				</td>
				<td><?php echo $c['doctor_name']; ?></td>
				<?php if ($UserGroupID == 11) { ?>
					<td><?php echo ucfirst($c['payment_status']); ?></td>
				<?php } ?>
				<td>
					<?php $status = 'Open';
					$bgColor = "#2596be";
					if ($c['video_status'] == 'assigned') {
						$status = 'Assigned';
						$bgColor = "#be2596";
					} else if ($c['video_status'] == 'inprogress') {
						$status = "In-progress";
						$bgColor = "#9925be";
					} else if ($c['video_status'] == 'closed') {
						$status = "closed";
						$bgColor = "#49be25";
					} ?>
					<span class="label label-default text-white" style="background-color: <?= $bgColor ?>; "><?= $status ?></span>
				</td>
				<td><?php echo $c['created_at']; ?></td>
				<td>
					<a href="<?php echo site_url('team/vopd/detail/' . $c['id']); ?>" class="action-icon" title="view"> <i class="zmdi zmdi-eye"></i></a>
				</td>
			</tr>
		<?php $sr++;
		} ?>
	</tbody>
</table>
<!--End of Data display of appointment//-->