<!-- Open Modal -->
<div class="modal modal-danger fade" id="modal_popup_file_stat">

    <div class="modal-dialog modal-sm">

        <!-- create form to change user status -->
    	<form action="<?php echo base_url(); ?>clinic/appointment/patient_file_status_changed" method="post">
	     	 <div class="modal-content">

		        <div class="modal-header" style="height: 150px; width:100%;">

				<?php if($group_id == 13){ ?>
		          	<h4 style="margin-top: 10px;text-align: center; margin-bottom: 10px;">Are you sure, do you want to Send this file status?</h4>
				<?php }else if($group_id == 14) {?>
					<h4 style="margin-top: 10px;text-align: center; margin-bottom: 10px;">Are you sure, do you want to change the file status?</h4>
				<?php } ?>
                   <!-- getting value in hidden field with the hep of ID's -->
					<input type="hidden" name="id" id="file_status_id" >
					<input type="hidden" name="file_status" id="file_status" >

		        </div>

		        <div class="modal-footer">

		            <button type="button"  class="btn btn-danger pull-left smarty-vik" data-dismiss="modal">No</button>

		            <button type="submit"  name="submit" class="btn btn-success smarty-vik">Yes</button>

		        </div>

	        </div>

        </form>

    </div>

 </div>

<!-- End Modal -->
<div class="padding_10">
		   <a href="<?php echo site_url('clinic/appointment/get_file_status'); ?>" class="btn btn-success float_right">Refresh</a>
</div>
<div class="row">
	<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Appointment'); ?></h5>
  <p class="search-error" id="searchError">Please Select at least one input field.</p>
</div>
<!--Action-->
<div>
	<?php echo form_open_multipart('clinic/appointment/file_stat_search/',array("class"=>"form-horizontal","id"=>"fileMovementForm")); ?>
	  <?php
	    $branchId=$this->session->userdata('login_branch');
	    ?>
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
			  <select name="doctor_id"  id="search_doctor_id"  class="form-control">
				<option value="">--Select doctor--</option>
				<?php
				 for($i=0;$i<count($dataArr);$i++)
				 {
				?>
				 <option value="<?=$dataArr[$i]['id']?>" <?php if($doctor_id==$dataArr[$i]['id']){ echo "selected";} ?>><?=$dataArr[$i]['name']?></option>
				<?php
				 }
				?>
			  </select>
			  </div>
      <div  class="float_left">
			<ul class="left-side-navbar d-flex align-items-center">
				<li>
				   <label class="label-3">UHID</label> <input name="uhid" type="text" value="<?php echo $this->input->post('uhid'); ?>" autocomplete="off" class="form-control-static input-d" >
				</li>
				<li>
				  <label class="label-4" > Contact No.</label> <input name="contact_number" type="text" value="<?php echo $this->input->post('contact_number'); ?>" autocomplete="off" class="form-control-static input-d">
				</li>
			</ul>
			<ul class="left-side-navbar d-flex align-items-center mt-2 mb-2">
				<li>
				   <label class="label-5" > Date From </label><input name="from_date" type="text" value="<?php echo $this->input->post('from_date'); ?>" autocomplete="off" class="form-control-static datepicker input-d" >
				</li>
				<li>
				   <label  class="label-6">To</label> <input name="to_date" type="text" value="<?php echo $this->input->post('to_date'); ?>" autocomplete="off" class="form-control-static to_datepicker input-d">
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
<!--Data display of appointment-->


<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	    <th>#</th>
		<th>UHID</th>
		<th>Patient</th>
        <th>Doctor Name</th>
        <th>Patient Type</th>
		<th data-orderable="false">City</th>
		<th data-orderable="false">File Status</th>
		<th data-orderable="false">Payment Status</th>

    </tr>
</thead>
<tbody>
	<?php $sr=1;
	foreach ($get_status as $c) {

		if ($c['panel_uhid']) {

			?>
        <tr>
	    <td><?php echo $sr; ?></td>
		<td><?php echo $c['uhid']; ?></td>
		<td><?php echo $c['patient_name']; ?></td>
		<td><?php echo $c['doctor_name']; ?></td>
		<td><?php echo $c['patient_type']; ?></td>
		<td><?php echo $c['city']; ?></td>
		<?php if($c['patient_type'] != 'NORMAL'){ ?>
		<td>
		<?php if ($group_id == 14 && $group_id != 13) { ?>

			<?php if($c['file_status'] == 'pending' && $c['file_status'] != 'submitted'){ ?>
				<button class="btn btn-danger file_stat" style="     width: 108px;color: white!important; border-radius: 14px!important; padding: 4px 20px; " uid="<?php echo $c['panel_id']; ?>"  ustatus="<?php echo $c['file_status']; ?>" disabled>Pending</button>
			<?php	}else if ($c['file_status'] == 'received' && $c['file_status'] == 'submitted') { ?>
					<button class="btn btn-info file_stat" style="     width: 108px;color: white!important; border-radius: 14px!important; padding: 4px 20px;" uid="<?php echo $c['panel_id']; ?>"  ustatus="<?php echo $c['file_status']; ?>" >Received</button>
			<?php } else if ($c['file_status'] == 'submitted') { ?>
					<button class="btn btn-success file_stat" style="     width: 108px;color: white!important; border-radius: 14px!important; padding: 4px 20px;" uid="<?php echo $c['panel_id']; ?>"  ustatus="<?php echo $c['file_status']; ?>" disabled>Submitted</button>
			<?php } else if($c['file_status'] == 'send' && $c['file_status'] != 'submitted') { ?>
				<button class="btn btn-info file_stat" style="    width: 108px; color: white!important; border-radius: 14px!important; padding: 4px 20px;" uid="<?php echo $c['panel_id']; ?>"  ustatus="<?php echo $c['file_status']; ?>" >Send</button>
			<?php }else{ ?>
				<button class="btn btn-primary file_stat" style="     width: 108px;color: white!important; border-radius: 14px!important; padding: 4px 20px;" uid="<?php echo $c['panel_id']; ?>"  ustatus="<?php echo $c['file_status']; ?>" >Received</button>
			<?php	} ?>

			<?php }
			?>

		<?php if ($group_id == 13) { ?>

			<?php if ($c['file_status'] == 'pending' && $c['file_status'] != 'submitted') { ?>
				<button class="btn btn-danger file_stat" style="width: 108px;color: white!important; border-radius: 14px!important; padding: 4px 20px; " uid="<?php echo $c['panel_id']; ?>"  ustatus="<?php echo $c['file_status']; ?>" >Pending</button>
			<?php } else if ($c['file_status'] == 'received') {  ?>
					<button class="btn btn-primary file_stat" style="  width: 108px; color: white!important; border-radius: 14px!important; padding: 4px 20px;" uid="<?php echo $c['panel_id']; ?>"  ustatus="<?php echo $c['file_status']; ?>" disabled>Received</button>
				<?php } else if ($c['file_status'] == 'submitted') {  ?>
					<button class="btn btn-success file_stat" style="     width: 108px; color: white!important; border-radius: 14px!important; padding: 4px 20px;" uid="<?php echo $c['panel_id']; ?>"  ustatus="<?php echo $c['file_status']; ?>" disabled>Submitted</button>
				<?php }else { ?>
					<button class="btn btn btn-info file_stat" style="     width: 108px;color: white!important; border-radius: 14px!important; padding: 4px 20px; " uid="<?php echo $c['panel_id']; ?>"  ustatus="<?php echo $c['file_status']; ?>" disabled>Send</button>
				<?php } ?>

		<?php 	}
		?>
	</td>
	<td>
		<?php

		if ($group_id == 13) {
			if ($c['payment_status'] == 'pending' || $c['payment_status'] == '') {
				?>

					<p class="" style=" color: red!important; "> <?php echo $c['payment_status']; ?></p>
			<?php } else{?>
				<p class="" style=" color: green!important; "> <?php echo $c['payment_status']; ?></p>
			<?php }
		} else if ($group_id == 14) {
			if ($c['payment_status'] == 'pending' || $c['payment_status'] == '') {
				?>
			<button class="btn btn-danger user_status" style=" color: white!important; border-radius: 14px!important; padding: 4px 20px;" uid="<?php echo $c['panel_id']; ?>"  ustatus="<?php echo $c['payment_status']; ?>" >Pending</button>
		<?php } else if ($c['payment_status'] == 'received') { ?>
			<button class="btn btn-success user_status" style=" color: white!important; border-radius: 14px!important; padding: 4px 20px;" uid="<?php echo $c['panel_id']; ?>"  ustatus="<?php echo $c['payment_status']; ?>" disabled>Received</button>
		<?php } else { ?>
			<button class="btn btn-danger user_status" style=" color: white!important; border-radius: 14px!important; padding: 4px 20px;" uid="<?php echo $c['panel_id']; ?>"  ustatus="<?php echo $c['payment_status']; ?>" >Pending</button>
		<?php	}
		}
		?>
	</td>
	<?php }else{ ?>
		<td></td>
		<td></td>
	<?php } ?>




    </tr>
	<?php } $sr++;

	}
    ?>
</tbody>
</table>

<!--End of Data display of appointment//-->
<!-- modal start -->
<div class="modal modal-danger fade" id="modal_popup">

    <div class="modal-dialog modal-sm">

        <!-- create form to change user status -->
    	<form action="<?php echo base_url(); ?>clinic/appointment/user_status_changed" method="post">
	     	 <div class="modal-content">

		        <div class="modal-header" style="height: 200px;">

		          	<h4 style="margin-top: 50px;text-align: center;">Are you sure, do you change Payment status?</h4>

                   <!-- getting value in hidden field with the hep of ID's -->
					<input type="hidden" name="id" id="user_id" >
					<input type="hidden" name="status" id="user_status" >

		        </div>

		        <div class="modal-footer">

		            <button type="button" class="btn btn-danger pull-left smarty-vik" data-dismiss="modal">No</button>

		            <button type="submit" name="submit" class="btn btn-success smarty-vik">Yes</button>

		        </div>

	        </div>

        </form>

    </div>

 </div>
<!-- Modal End -->
<!--JQuery-->


<script>
$('#fileMovementForm').click(function() {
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
	var dtrange=new Date(startDate);
	 dtrange.setMonth(dtrange.getMonth() + 1);
	  if(new Date(dtrange) < new Date(endDate))
		{
	     alert("You can select maximun 1 month date range");
		 $(".to_datepicker").val('');
		}
	 }
});


$(document).on('click','.user_status',function(){

	var id = $(this).attr('uid'); //get attribute value in variable
    // alert(id);
	var status = $(this).attr('ustatus'); //get attribute value in variable
	var uhid = $('#user_id').val(id); //pass attribute value in ID
	var ustatus = $('#user_status').val(status);  //pass attribute value in ID
	//alert(status);
	$('#modal_popup').modal({backdrop: 'static', keyboard: true, show: true}); //show modal popup

});
$(document).on('click','.file_stat',function(){

var id = $(this).attr('uid'); //get attribute value in variable
// alert(id);
var status = $(this).attr('ustatus'); //get attribute value in variable
var uhid = $('#file_status_id').val(id); //pass attribute value in ID
var ustatus = $('#file_status').val(status);  //pass attribute value in ID
//alert(status);
$('#modal_popup_file_stat').modal({backdrop: 'static', keyboard: true, show: true}); //show modal popup

});



</script>
