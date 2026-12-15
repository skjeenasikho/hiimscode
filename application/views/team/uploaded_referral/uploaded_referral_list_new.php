<style media="screen">
	.custom-bg-class {
		background: #1983bd85;
    color: #fff;
	}
</style>
<div class="">
	<a href="<?php echo site_url('team/ccmfollowup/index_new'); ?>" class="btn btn-success float_right mb-2">Refresh</a>
</div>
<h5 class="font-20 mb-1"><?php echo str_replace('_', ' ', 'CCM Followup List'); ?></h5>
<?php
$UserGroupID = $this->session->userdata('group_id');
$status = $_GET['status'] ?? '';
// print('<pre>');
// print_r($ccm_followup);
// print('</pre>');
?>
<p class="search-error text-center text-danger" id="searchError" style="display:none; margin:0px;">please select/enter atleast one value</p>
<div class="form-group">
	<?php echo form_open('team/ccmfollowup/index_new', array("class" => "form-horizontal", "id"=>"searchPatient")); ?>
	<div class="row">
		<div class="col-md-3">

		</div>
		<div class="col-md-3">
			<label for="parent_name" class="control-label">Start Date</label>
			<input type="text" name="datepicker" value="" class="form-control searchFields" id="datepicker" required>
			<input type="hidden" name="start_date" value="" class="form-control searchFields" id="start_date" >
		</div>
		<div class="col-md-3">
			<label for="parent_name" class="control-label">End Date</label>
			<input type="text" name="to_datepicker" value="" class="form-control searchFields" id="to_datepicker" required>
			<input type="hidden" name="end_date" value="" class="form-control searchFields" id="end_date" >
		</div>
		<div class="col-md-3">
			<input type="submit" name="submit" value="Search" class="btn btn-success custom-search" id="searchFollowupSubmit">
		</div>
	</div>
	<?php echo form_close(); ?>
</div>
<div style="clear:both;"></div>
<!--Data display of appointment-->
<table id="ccm-followup-datatable" class="table activate-select dt-responsive nowrap">
	<div class="form-group">
		<?php echo form_open_multipart('team/ccmfollowup/upload_referral_data', array("class" => "form-horizontal")); ?>
		<div class="row">
			<div class="col-md-3">
			</div>
			<div class="col-md-4">
				<!-- <label for="parent_name" class="control-label">Phone Number</label> -->
				<i class="fa fa-upload"></i> Upload Excell <input type="file" name="ccm_followup_excell" value="" required>
			</div>
			<div class="col-md-3">
				<button type="submit" name="submit" class="btn btn-sm btn-success">Upload</button>
			</div>
			<!-- <div class="col-md-3">
				<label for="parent_name" class="control-label">End Date</label>
				<input type="text" name="to_datepicker" value="" class="form-control searchFields" id="to_datepicker" >
				<input type="hidden" name="end_date" value="" class="form-control searchFields" id="end_date" >
			</div> -->
			<!-- <div class="col-md-3">
        <input type="submit" name="submit" value="Search" class="btn btn-success custom-search">
      </div> -->
		</div>
		<?php echo form_close(); ?>
		<?php
		// 		$this->db->select('ccm_followup.*');
	  //     $this->db->where('MONTH(created_at)', date('m'));
	  //     $this->db->where('YEAR(created_at)', date('Y'));
	  //     $this->db->get("ccm_followup")->result_array();
   	// 		echo $this->db->last_query();
		// echo "Date: ".date('m')." year: ".date('Y');
		?>
	</div>
	<thead>
		<tr>
			<th>#</th>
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
    <?php	/*<tbody>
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
						<td></td>
						<td>
							<a href="<?php echo site_url('team/ccmfollowup/view/'.$val['id']); ?>" class="action-icon custom-id-link" title="view"><?php echo $i; ?></a>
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
							<a href="<?php echo site_url('team/ccmfollowup/view/'.$val['id']); ?>" class="action-icon" title="view"> <i class="zmdi zmdi-eye"></i></a>
							<!-- <a href="<?php //echo site_url('team/ccmfollowup/edit/'.$val['id']); ?>" class="action-icon" title="History"> <i class="zmdi zmdi-edit"></i> -->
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
	</tbody>*/ ?>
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


	$('#searchFollowupSubmit').click(function() {
	var els = $('#searchPatient :input').filter(function() {
	    return this.value !== "" && this.value !== "0";
	});
	if(els.length <= 0) {
		$('#searchError').show();
		return false;
	} else {
		$('#searchError').hide('');
		return true;
	}
});
</script>
