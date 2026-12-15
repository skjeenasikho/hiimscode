<style media="screen">
img.img.img-responsive.custom-call {
	width: 20%;
	margin-left: 8px;
}

.api-form {
	display: inline-block;
}

.dialer-button {
	background-image: url('https://admin.hiims.in/public/uploads/phone-call-icon.png');
  background-repeat: no-repeat;
  /* background-position: 0% 0%; */
  height: 25px;
  width: 25px;
  border: none;
  background-size: cover;
  margin-left: 10px;
  margin-top: 3px;
}

.custom-margin {
	top: -7px;
  position: relative;
}
</style>
<div class="">
	<a href="<?php echo site_url('team/vopd'); ?>" class="btn btn-success float_right mb-2">Refresh</a>
</div>
<h5 class="font-20 mb-1"><?php echo str_replace('_', ' ', 'Consultations List'); ?></h5>
<?php
$UserGroupID = $this->session->userdata('group_id');
$currentUserID = $this->session->userdata('id');
$status = $_GET['status'] ?? '';
// print('<pre>');
// print_r($prebooking);
// print('</pre>');
?>

<div style="clear:both;"></div>
<!--Data display of appointment-->
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
	<div class="form-group">
		<?php echo form_open('team/vopd', array("class" => "form-horizontal")); ?>
		<div class="row">
			<div class="col-md-3">
				<label for="parent_name" class="control-label">Phone Number</label>
				<input type="hidden" id="is_visible" value="<?php if ($UserGroupID != 10) {
																echo true;
															} ?>">
				<input type="text" name="phone_number" value="" class="form-control searchFields" id="searchByPhone">
			</div>
			<div class="col-md-3">
				<label for="parent_name" class="control-label">Start Date</label>
				<input type="text" name="datepicker" value="" class="form-control searchFields" id="datepicker" >
				<input type="hidden" name="start_date" value="" class="form-control searchFields" id="start_date" >
				<input type="hidden" name="status" value="<?= $status ?>" class="form-control searchFields" id="status" >
			</div>
			<div class="col-md-3">
				<label for="parent_name" class="control-label">End Date</label>
				<input type="text" name="to_datepicker" value="" class="form-control searchFields" id="to_datepicker" >
				<input type="hidden" name="end_date" value="" class="form-control searchFields" id="end_date" >
			</div>
			<div class="col-md-3">
        <input type="submit" name="submit" value="Search" class="btn btn-success custom-search">
      </div>
		</div>
		<?php echo form_close(); ?>
	</div>
	<thead>
		<tr>
			<th>#</th>
			<th>Id</th>
			<th>Name</th>
			<th>Contact</th>
			<th>Diagnosis</th>
			<th>Preferred Date/Time</th>
			<th>Expert Name</th>
			<th>Report</th>
			<th>Status</th>
			<th>Created At</th>
			<th>Payment Status</th>
			<th>Created By</th>

			<th data-orderable="false">Actions</th>
		</tr>
	</thead>
	<tbody>
		<?php
		if(isset($prebooking)) {
			$ci =& get_instance();
			$ci->load->database();

				$i=1;
				foreach($prebooking as $key=>$val) {
					$getDoctorId = $val['doctor_id'];
						if($getDoctorId != 0) {

							$ci->load->model('Doctor_model');
							$getDoctorNameById = $ci->Doctor_model->get_doctor($getDoctorId);
							// print_r($getDoctorName);
							$getDoctorName = $getDoctorNameById['name'];
						} else {
							$getDoctorName = "";
						}

						$ci->load->model('AgentDialerAccess_model');
						$dialerAccess = $ci->AgentDialerAccess_model->get_users($currentUserID);
						// print('<pre>');
						// print_r($dialerAccess);
						// print('</pre>');
						$getServerLocalIPAddress = $dialerAccess['server_local_ip_address'];
						$serverIPAddress = $dialerAccess['server_ip_address'];
						$serverUsername = $dialerAccess['server_username'];
						 ?>
					<tr>
						<td></td>
						<td>
							<a href="<?php echo site_url('team/vopd/detail/'.$val['id']); ?>" class="action-icon custom-id-link" title="view"><?php echo $i; ?></a>
						</td>
						<td><?php echo $val['patient']; ?></td>
						<td>
							<span class="custom-margin"><?php echo "XXXXX" . substr($val['contact_number'], 5, 12); ?></span>
							<?php
							if(!empty($getServerLocalIPAddress) && !empty($serverIPAddress) && !empty($serverUsername)) {
									echo form_open_multipart('team/vopd/dialer_call_api', array("class" => "form-horizontal api-form", "target" => "")); ?>
										<input type="hidden" name="agent_id" value="<?php echo $currentUserID; ?>">
										<input type="hidden" name="patient_contact_number" value="<?php echo $val['contact_number']; ?>">
										<input type="hidden" name="redirect_url" value="team/vopd">
										<!-- <img class="img img-responsive custom-call" src="<?php //echo site_url(); ?>/public/uploads/phone-call-icon.png" /> -->
										<button type="submit" class="dialer-button" title="Call using Dialer">
											<!-- <img class="img img-responsive custom-call" src="<?php //echo site_url(); ?>/public/uploads/phone-call-icon.png" /> -->
											<!-- <span>Submit</span> -->
										</button>
							<?php
									echo form_close();
							}
							 ?>

						<?php  ?>
						</td>
						<td><?php echo $val['diagnosis']; ?></td>
						<td><?php echo $val['date_app']." ".$val['time_slot']; ?></td>
						<td><?php echo $getDoctorName; ?></td>
						<td><?php if (!empty(json_decode($val['patient_report']))) {
              foreach (json_decode($val['patient_report']) as $key1 => $value) { ?>
                  <a href="<?php echo base_url() . 'public/' . $value; ?>" target="blank" width="70" height="50">File<?= ++$key1 ?></a>
                <?php } ?>
            <?php } else { ?>

            <?php }  ?></td>
						<?php
						if($val['video_status'] == 'closed') {
							 $bgColor = 'background-color: #49be25;';
						} else if($val['video_status'] == 'assigned') {
							 $bgColor = 'background-color: #be2596;';
						} else if($val['video_status'] == 'open') {
							 $bgColor = 'background-color: #2596be;';
						} else if($val['video_status'] == 'inprogress') {
							 $bgColor = 'background-color: #9925be;';
						} else {
							$bgColor = 'background-color: #2596be;';
						}
						?>
						<td><span class="label label-default text-white" style="<?php echo $bgColor; ?>"><?php echo $val['video_status']; ?></span></td>
						<td><?php echo date("d-m-Y", strtotime($val['created_at'])); ?></td>
						<td><?php echo $val['payment_status']; ?></td>
            <td><?php echo $val['added_by_user']; ?></td>
						<td>
							<a href="<?php echo site_url('team/vopd/detail/'.$val['id']); ?>" class="action-icon" title="view"> <i class="zmdi zmdi-eye"></i></a>
							<a href="<?php echo site_url('team/vopd/history/'.$val['id']); ?>" class="action-icon" title="view"> <i class="fa fa-history" aria-hidden="true"></i>
						</a>

						<a href="<?php echo site_url('team/vopd/sms_history/'.$val['id']); ?>" class="action-icon" title="Sms History">
							<i class="fa fa-commenting-o" aria-hidden="true"></i>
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
