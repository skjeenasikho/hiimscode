<div class="padding_10">
	<a href="<?php echo site_url('doctor/patient/index'); ?>" class="btn btn-success float_right">Refresh</a>
	</div>
<div class="row">
	<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Patient'); ?></h5>
	<p class="search-error" id="searchError">Please Select at least one input field.</p>
</div>
<!--Action-->
<div>
	<div class="float_right padding_10" style="display:none;">
		<i class="fa fa-download"></i> Export <select name="xeport_type" class="select"
			onChange="window.open('<?php echo site_url('doctor/patient/export'); ?>/'+this.value, '_blank')">
			<option>Select..</option>
			<option>Pdf</option>
			<option>CSV</option>
		</select>
	</div>
	<?php echo form_open_multipart('doctor/patient/search/',array("class"=>"form-horizontal","id"=>"ipdForm")); ?>
	  <div class="float_left padding_10">
	     <?php
		   $branchID=$this->session->userdata('login_branch');
		   $login_type=$this->session->userdata('login_type');
		   echo '<input name="branch_id" type="hidden" value="'.$branchID.'">';
			if(!empty($branchID) && $login_type=='nurse'){
			$this->CI->load->model('Doctor_model');
			$dataArr = $this->CI->Doctor_model->get_branch_doctors($branchID);
			?>
		  <select name="doctor_id"  id="search_doctor_id"  class="form-control">
			<option value="">--Select doctor--</option>
			<?php
			 for($i=0;$i<count($dataArr);$i++)
			 {
			?>
			 <option value="<?=$dataArr[$i]['id']?>" <?php if(@$doctor_id==$dataArr[$i]['id']){ echo "selected";} ?>><?=$dataArr[$i]['name']?></option>
			<?php
			 }
			?>
		  </select>
		   <?php }else{
		     $doctorId=$this->session->userdata('id');
		     echo '<input name="doctor_id" type="hidden" value="'.$doctorId.'">';
		   } ?>
		  </div>
		   <div  class="float_left padding_10">
			<ul class="left-side-navbar d-flex align-items-center">
				<li class="mr-15">
				   Date From <input name="from_date" type="text" value="<?php echo $this->input->post('from_date');?>" class="form-control-static datepicker">
				</li>
				<li class="mr-15">
				   to <input name="to_date" type="text" value="<?php echo $this->input->post('to_date');?>" class="form-control-static to_datepicker">
				</li>
				<li>
				   UHID <input name="uhid" type="text" value="<?php echo $this->input->post('uhid');?>" class="form-control-static">
				</li>
			</ul>
	    </div>
	    <div  class="float_left padding_10">
	    <button type="submit" class="mr-0 btn btn-success float_left">Search</button>
       </div>
	 <?php echo form_close(); ?>
</div>
<!--End of Action//-->
     <div style="clear:both;"></div>
<!--Data display of patient-->
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	    <th>#</th>
		<th>UHID</th>
		<th>REG ID</th>
		<th>Name</th>
		<th>Doctor</th>
		<th>Room Number</th>
		<th>Bed</th>
		<th>Address</th>
		<th>Phone</th>
		<th>Type</th>
		<th>Sex</th>
		<th>Age</th>
		<th data-orderable="false">Bloodgroup</th>
		<th>Admit Date</th>
		<th data-orderable="false">Actions</th>
    </tr>
</thead>
<tbody>
	<?php $sr=1;
	   foreach($patient as $c){
	     $regDate=date("d-m-Y", strtotime($c['created_at']));
		 $today=date("d-m-Y");
		 $diff = strtotime($today) - strtotime($regDate);
         $totalDays=round($diff / 86400);
		?>
      <tr <?php if($totalDays==6 || $totalDays==7) echo 'bgcolor="#FAEBD7"'; ?>>
	     <td><?php echo $sr; ?>
		 <td><a href="<?php echo site_url('doctor/patient/details/'.$c['id']); ?>" title="view"><?php echo $c['uhid']; ?></a></td>
		 <td><?php echo $c['patient_id']; ?></td>
	   	 <td><?php  echo $c['patient_name'];?> </td>
		 <td><?php echo $c['doctor_name'];?></td>
		 <td><?php echo $c['room_number'] ? $c['room_number'] . ' (' . $c['room_type'] . ')' : 'N/A'; ?></td>
		 <td><?php echo $c['bed_number'] ? $c['bed_number'] : 'N/A'; ?></td>
		 <td><?php echo $c['address']; ?></td>
		 <td><?php echo "XXXXX".substr($c['contact_number'], 5, 12); ?></td>
		 <td><?php echo $c['patient_type']; ?></td>
		 <td><?php echo $c['gender']; ?></td>
		 <td><?php echo $c['age']; ?></td>
		 <td><?php echo $c['blood_group']; ?></td>
		 <td><?php echo date("d-m-Y h:i A", strtotime($c['created_at'])); ?></td>
		 <td>
		    <a href="#"  class="action-icon make_vip_patient" id="<?=$c['id']?>" data-id="<?=$c['id']?>" data-toggle="modal" data-target="#clickVipConfirmModal">
			<?php if($c['vip']=='yes'){
			echo '<i id="vip_patient_icon" class="fa fa-star text-warning font-22" title="VIP Patient"></i>';
			}else{
            echo '<i id="vip_patient_icon" class="fa fa-star-o text-warning font-22" title="Normal Patient"></i>';
			} ?>
			</a>
            <a href="<?php echo site_url('doctor/patient/details/'.$c['id']); ?>"  class="action-icon" title="view"> <i class="zmdi zmdi-eye"></i></a>

						<?php
						if(!empty($c['patient_opd_id'])) { ?>
							<a href='<?php echo site_url("doctor/appointment/patient_form/{$c['patient_opd_id']}?iaf=".encrypt($c['uhid'])); ?>' target="blank" class="action-icon" title="patient form"> <i class="zmdi zmdi-download"></i></a>
							<!-- <a href="<?php echo site_url('doctor/appointment/patient_form/'.$c['patient_opd_id']); ?>" target="_blank" class="action-icon" title="Patient form"> <i class="zmdi zmdi-download"></i></a> -->
						<?php
						}
						 ?>
						 <a target='_blank' href="<?php echo site_url('doctor/patient/discharge_summary/'.$c['id']); ?>" class="action-icon" title="Patient form"><i class='fa  fa-eject' title='Discharge'></i></a>
						<!--a href="<?php //echo site_url('doctor/patient/save/'.$c['id']); ?>" class="action-icon" title="edit"> <i class="zmdi zmdi-edit"></i></a-->
        </td>
    </tr>
	<?php $sr++; } ?>
</tbody>
</table>
<!--End of Data display of patient//-->

<!--No data-->
<?php
	if(count($patient)==0){
?>
 <div align="center"><h3>Data is not exists</h3></div>
<?php
	}
?>
<!--End of No data//-->

<!--Pagination-->
<?php
	echo $link;
?>
<!--End of Pagination//-->
<?php include('vip_confirm_modal.php'); ?>
<!--JQuery-->
<script>
$('#ipdForm').click(function() {
	// $this = $(this);
	var els = $('input[type=text]').filter(function() {
			// alert("fffff");
	    return this.value !== "" && this.value !== "0";
			// return false;
	});
	// alert(els.length);
	if(els.length <= 0) {
		// alert("please select one");
		$('#searchError').show();
		return false;
	} else {
		$('#searchError').hide();
		return true;
	}
});

	$( ".datepicker" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
	});

	$( ".to_datepicker" ).datepicker({
	dateFormat: "yy-mm-dd",
	changeYear: true,
	changeMonth: true,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
    onSelect: function(endDate, inst)
	 {
	 var startDate=$(".datepicker").val();
	  if(new Date(endDate) <= new Date(startDate))
		{
	     alert("End Date must be greater then start date");
		 $(".to_datepicker").val('');
		}
	 }
});
</script>
