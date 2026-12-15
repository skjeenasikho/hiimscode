<style media="screen">
	.custom-bg-class {
		background: #1983bd85;
    color: #fff;
	}
	.ccm-database{
	    background-color:#28a745;
	    border-color:#28a745;
	}
	.ccm-database span {
    color: #fff;
}
</style>
<div class="">
	<a href="<?php echo site_url('doctor/ccmfollowup/index'); ?>" class="btn btn-success float_right mb-2">Refresh</a>
</div>
<h5 class="font-20 mb-1"><?php echo str_replace('_', ' ', 'CCM Followup List'); ?></h5>
<?php
$UserGroupID = $this->session->userdata('group_id');
$status = $_GET['status'] ?? '';
// print('<pre>');
// print_r($ccm_followup);
// print('</pre>');
?>

<div style="clear:both;"></div>
<!--Data display of appointment-->
<table id="state-saving-datatable-ccm" class="table activate-select dt-responsive nowrap">
	<div class="form-group">
		<div class="row">

		</div>
	</div>
	<thead>
		<tr>
			<!--<th>#</th>-->
			<th>Id</th>
			<th>Patient Name</th>
			<th>Contact</th>
			<th>Delivered Date</th>
			<th>Expert Name</th>
			<th>Emp ID</th>
			<th>Scheme Name</th>
			<th>Order Status</th>
			<th>COD Amount</th>
			<th>Created at</th>

			<th data-orderable="false">Actions</th>
		</tr>
	</thead>
	<tbody>
		<?php
		$this->CI->load->model('Doctor_model');
		if(isset($ccm_followup)) {
				$i=1;
				foreach($ccm_followup as $key=>$val) {
						$getDoctorId = $val['doctor_id'];
						if($getDoctorId != 0) {
							$getDoctorNameById = $this->CI->Doctor_model->get_doctor($getDoctorId);
							// print_r($getDoctorName);
							$getDoctorName = $getDoctorNameById['name'];
						} else {
							$getDoctorName = "";
						}

						if(!empty($val['doctor_remarks'])) {
								$bgColorClass = "custom-bg-class";
						} else {
								$bgColorClass = "";
						}
					 ?>
					<tr class="<?php echo $bgColorClass; ?>">
						<!--<td></td>-->
						<td>
							<a href="<?php echo site_url('doctor/ccmfollowup/view/'.$val['id']); ?>" class="action-icon custom-id-link" title="view"><?php echo $i; ?></a>
						</td>
						<td><?php echo $val['patient_name']; ?></td>
						<td><?php echo "XXXXX" . substr($val['contact_no'], 5, 12); ?></td>
						<td><?php echo $val['delivered_date']; ?></td>
						<td><?php echo $getDoctorName; ?></td>
						<td><?php echo $val['emp_id']; ?></td>
						<td><?php echo $val['scheme_name'];  ?></td>
						<?php
						if($val['order_status'] == 'Delivered') {
							 $bgColor = 'background-color: #49be25;';
						} else {
							$bgColor = 'background-color: #2596be;';
						}
						?>
						<td><span class="label label-default text-white" style="<?php echo $bgColor; ?>"><?php echo $val['order_status']; ?></span></td>
						<td><?php echo $val['cod_amount']; ?></td>
						<td><?php echo date("d, M Y", strtotime($val['created_at'])); ?></td>
						<td>
							<a href="<?php echo site_url('doctor/ccmfollowup/view/'.$val['id']); ?>" class="action-icon" title="view"> <i class="zmdi zmdi-eye"></i></a>
							<a href="<?php echo site_url('doctor/ccmfollowup/edit/'.$val['id']); ?>" class="action-icon" title="History"> <i class="zmdi zmdi-edit"></i>
						</a>
						</td>
					</tr>
				<?php $i++;
				}
		} else { ?>
				<tr>
					<td colspan="14" style="text-align: center;">Sorry, No Data Found.</td>
				</tr>
		<?php
		} ?>
	</tbody>
</table>
<!--End of Data display of appointment//-->
<script>
	$("#datepicker").datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		// showOn: 'button',
		// buttonText: 'Show Date',
		// buttonImageOnly: true,
		// buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(startDate, inst) {
			var endDate = $("#to_datepicker").val();
			if (new Date(startDate) > new Date(endDate)) {
				alert("Start Date must be less then end date");
				$("#datepicker").val('');
			}
			$("#start_date").val(startDate);
			$(this).change();
		}
	});

	$("#to_datepicker").datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		// showOn: 'button',
		// buttonText: 'Show Date',
		// buttonImageOnly: true,
		// buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(endDate, inst) {
			var startDate = $("#datepicker").val();
			if (new Date(endDate) < new Date(startDate)) {
				alert("End Date must be greater then start date");
				$("#to_datepicker").val('');
			}
			$("#end_date").val(endDate);
			$(this).change();
		}
	});
</script>
