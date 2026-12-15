<a href="<?php echo $previous_url; ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<!--Data display of appointment with id-->
<?php
$c = $leads;
$getAddedBy = $c['added_by'];
// $getAddedByUser = $this->CI->Userlead_model->get_lead_added_by($getAddedBy);
$this->db->select('doctor.id, doctor.name');
$this->db->where('id', $getAddedBy);
$getAddedByUser = $this->db->get('doctor')->row_array();
?>
</div>
<div class="clearfix"></div>
<div class="form-group p-5">
	<div class="row">
		<div class="col-md-6">
			<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_', ' ', 'Request Detail'); ?></h5>
			<table class="table table-striped table-bordered">
				<tr>
					<th>REQ ID</th>
					<td><?php echo $c['id'];  ?></td>
				</tr>
				<tr>
					<th width="220">Branch</th>
					<td><?php echo $c['branch_name']; ?></td>
				</tr>
				<tr>
					<th>Patient</th>
					<td><?php echo $c['patient_name']; ?></td>
				</tr>
				<tr>
					<th>Added By</th>
					<td><?php echo $getAddedByUser['name']; ?></td>
				</tr>
				<tr>
					<th>Father's/Husband's Name</th>
					<td><?php echo $c['parent_name']; ?></td>
				</tr>
				<tr>
					<th>Gender</th>
					<td><?php echo $c['gender']; ?></td>
				</tr>
				<tr>
					<th>Age</th>
					<td><?php echo $c['age']; ?></td>
				</tr>
				<tr>
					<th>Contact Number</th>
					<td><?php echo $c['contact_number']; ?></td>
				</tr>
			</table>
		</div>
		<div class="col-md-6 mt-5">
			<table class="table table-striped table-bordered">
				<tr>
					<th>Address</th>
					<td><?php echo $c['address']; ?></td>
				</tr>
				<tr>
					<th>Patient Type</th>
					<td><?php echo $c['patient_type'] ? $c['patient_type'] : 'N \ A'; ?></td>
				</tr>
				<tr>
					<th>Patient Sub Type</th>
					<td><?php echo $c['patient_sub_type'] ? $c['patient_sub_type'] : 'N \ A'; ?></td>
				</tr>
				<tr>
					<th>Benificiary ID</th>
					<td><?php echo $c['benificiary_id'] ? $c['benificiary_id'] : 'N \ A'; ?></td>
				</tr>
				<tr>
					<th>Remark</th>
					<td><?php echo $c['remark']; ?></td>
				</tr>
				<tr>
					<th>Approximate Stayed Days</th>
					<td><?php echo $c['no_of_days'] ?: 'N \ A'; ?></td>
				</tr>
				<tr>
					<th>Approximate Payment Amount</th>
					<td><?php echo $c['payment_amount'] ?: 'N \ A'; ?></td>
				</tr>
				<tr>
					<th>Payment Image</th>
					<td>
						<?php if($c['payment_image']) {
							if($c['is_aws'] == 'yes') {
								$path = awsBucketUrl . 'referral_payment/';
							} else {
								$path = base_url("public/uploads/referral_payment/");
							}
							echo '<a target="_blank" href="' . $path . $c['payment_image'] . '" class="action-icon" title="View"><i class="zmdi zmdi-eye"></i></a>';
						} else {
							echo "Not Added";
						} ?>
					</td>
				</tr>
			</table>
		</div>
	</div>
</div>
<!--End of Data display of leads with id//-->