<div class="padding_10">
	<a href="<?php echo site_url('admin/patient/index'); ?>" class="btn btn-success float_right">Refresh</a>
	</div>
	<div class="row">
		<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Patient'); ?></h5>
		<p class="search-error" id="searchError">Please Select at least one input field.</p>
	</div>
<!--Action-->
<div>
	<div class="float_right padding_10" style="display:none;">
		<i class="fa fa-download"></i> Export <select name="xeport_type" class="select"
			onChange="window.open('<?php echo site_url('admin/patient/export'); ?>/'+this.value, '_blank')">
			<option>Select..</option>
			<option>Pdf</option>
			<option>CSV</option>
		</select>
	</div>
	<?php echo form_open_multipart('admin/patient/search/',array("class"=>"form-horizontal","id"=>"ipdForm")); ?>
	 <?php
	    $branchId=$this->session->userdata('login_branch');
		if($branchId==0){
	   ?>
		<div class="float_left padding_10">
		<?php
		   $this->CI->load->model('Branch_model');
		   $dataArrBracnh = $this->CI->Branch_model->get_all_branch();
		   //print_r($dataArrBracnh);
		?>
		 <select name="branch_id"  id="search_branch_id"  class="form-control globalSelect2">
				<option value="">--Select Branch--</option>
				<?php
				 for($i=0;$i<count($dataArrBracnh);$i++)
				 {
				?>
				 <option value="<?=$dataArrBracnh[$i]['id']?>" <?php if($branch_id==$dataArrBracnh[$i]['id']){ echo "selected";} ?>><?=$dataArrBracnh[$i]['name']?></option>
				<?php
				 }
				?>
			  </select>
	    </div>
	    <?php }else{ ?>
	       <input name="branch_id" type="hidden" value="<?php echo $branchId;?>">
	    <?php } ?>
	     <div class="float_left padding_10">
	     <?php
			   $this->CI->load->model('Doctor_model');
			    $branchID=$branchId==0 ? $branch_id : $branchId;
			    if(!empty($branchID)){
				$dataArr = $this->CI->Doctor_model->get_branch_doctors($branchID);
			   }else{
			    $dataArr = $this->CI->Doctor_model->get_all_doctor();
			   }
			  ?>
			  <select name="doctor_id"  id="search_doctor_id"  class="form-control globalSelect2">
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
			  </div>
		  <div  class="float_left">
			<ul class="left-side-navbar d-flex align-items-center">
				<li>
				   <label class="label-3">UHID</label> <input name="uhid" type="text" value="<?php echo $this->input->post('uhid'); ?>" autocomplete="off" class="form-control-static textbox-d " >
				</li>
				<li>
				  <label class="label-4" > Contact No.</label> <input name="contact_number" type="text" value="<?php echo $this->input->post('contact_number'); ?>" autocomplete="off" class="form-control-static textbox-d ">
				</li>
			</ul>
			<ul class="left-side-navbar d-flex align-items-center mt-2 mb-2">
				<li>
				   <label class="label-5" > Date From </label><input name="from_date" type="text" value="<?php echo $this->input->post('from_date'); ?>" autocomplete="off" class="form-control-static datepicker textbox-d" >
				</li>
				<li>
				   <label  class="label-6">To</label> <input name="to_date" type="text" value="<?php echo $this->input->post('to_date'); ?>" autocomplete="off" class="form-control-static to_datepicker textbox-d">
				</li>
			</ul>
	    </div>
	  <div class="float_left pl-10 pt-4">
	<button type="submit" class="mr-0 btn btn-sm btn-success float_left mt-3 ml-3">Search</button>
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
		<?php if($branchId==0){ ?>
		<th>Branch</th>
		<?php } ?>
		<th>UHID</th>
		<th>IPD ID</th>
		<th>Name</th>
		<th>Doctor</th>
		<th>Room</th>
		<th>Bed</th>
		<th>Type</th>
		<th>Sex</th>
		<th>Age</th>
		<th>Bloodgroup</th>
		<th>Consent</th>
		<th>Admit Date</th>
		<th>Actions</th>
    </tr>
</thead>
<tbody>
	<?php $sr=1;
	    $this->CI->load->model('Branch_model');
	   foreach($patient as $c){
	   	    //  $regDate=date("d-m-Y", strtotime($c['created_at']));
			//  $today=date("d-m-Y");
			//  $diff = strtotime($today) - strtotime($regDate);
            //  $totalDays=round($diff / 86400);
	  	    ?>
		 <tr <?php if (!empty($c['package_end_date']) && $c['package_end_date'] <= date('Y-m-d')) echo 'bgcolor="#FAEBD7"'; ?>>
	     <td><?php echo $sr; ?>
		 <?php if($branchId==0){ ?>
		 <td><?php echo $c['branch_name']; ?>
		 </td>
		 <?php } ?>
		 <td><a href="<?php echo site_url('admin/patient/details/'.$c['id']); ?>" target="_blank" title="view"><?php echo $c['uhid']; ?></a></td>
		 <td><?php echo $c['id']; ?></td>
	    	<td><?php echo $c['patient_name'];?></td>
			<td><?php echo $c['doctor_name'];?></td>
			<td><?php echo $c['room_type'] ? $c['room_type'].'('.$c['room_number'].')' : 'N/A'; ?></td>
			<td><?php echo $c['bed_number'] ? $c['bed_number'] : 'N/A'; ?></td>
			<td><?php echo $c['patient_type']; ?></td>
			<td><?php echo $c['gender']; ?></td>
			<td><?php echo $c['age']; ?></td>
			<td><?php echo $c['blood_group']; ?></td>
			<td><?php echo $c['disclaimer']==0 ? "No" : "Yes"; ?></td>
		    <td><?php echo date("d-m-Y h:i A", strtotime($c['created_at'])); ?>
			</td>
		<td>
		    <a href="#"  class="action-icon make_vip_patient" id="<?=$c['id']?>" data-id="<?=$c['id']?>" data-toggle="modal" data-target="#clickVipConfirmModal">
			<?php if($c['vip']=='yes'){
			echo '<i id="vip_patient_icon_'.$c['id'].'" class="fa fa-star text-warning font-22" title="VIP Patient"></i>';
			}else{
            echo '<i id="vip_patient_icon_'.$c['id'].'" class="fa fa-star-o text-warning font-22" title="Normal Patient"></i>';
			} ?>
			</a>

            <a href="<?php echo site_url('admin/patient/details/'.$c['id']); ?>" target="_blank" class="action-icon" title="view"> <i class="zmdi zmdi-eye"></i></a>
            <!--a href="<?php //echo site_url('admin/patient/save/'.$c['id']); ?>" target="_blank" class="action-icon" title="edit"> <i class="zmdi zmdi-edit"></i></a-->
            <!-- <a href="<?php echo site_url('admin/patient/patient_form/'.$c['id']); ?>" target="_blank" class="action-icon" title="Patient form"> <i class="zmdi zmdi-download"></i></a> -->
            <?php
				if(!empty($c['patient_opd_id'])) { ?>
					<?php $uhidEnc = encrypt($c['uhid']); ?>
					<a href='<?php echo site_url("doctor/PatientInitialForm/pdf/?aid={$c['patient_opd_id']}&patient_id={$c['id']}&uhid={$uhidEnc}"); ?>' target="blank" class="action-icon" title="patient form"> <i class="zmdi zmdi-download"></i></a>
				<?php
				}
			?>

        </td>
    </tr>
	<?php $sr++; } ?>
</tbody>
</table>
<!--End of Data display of patient//-->

<?php include('vip_confirm_modal.php'); ?>
<!--JQuery-->
<script>
$('#ipdForm').click(function() {
	// $this = $(this);
	var els = $('#ipdForm :input').filter(function() {
			// alert("fffff");
	    return this.value !== "" && this.value !== "0";
			// return false;
	});
	// alert(els.length);
	if(els.length <= 1 || els.length <= 0) {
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
		onSelect: function(startDate, inst)
		 {
		  var endDate=$(".to_datepicker").val();
		  if(new Date(startDate) > new Date(endDate))
			{
	        alert("Start Date must be less then end date");
		    $(".datepicker").val('');
		   }
	    }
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
	  if(new Date(endDate) < new Date(startDate))
		{
	     alert("End Date must be greater then start date");
		 $(".to_datepicker").val('');
		}
	 }
});
</script>
