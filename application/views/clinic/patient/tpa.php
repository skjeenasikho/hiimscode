<style>
    .padding_2{
        padding:2px;
    }
</style>
<?php $groupId=$this->session->userdata('group_id'); ?>
<div class="padding_10">
<a href="<?php echo site_url('clinic/patient/tpa'); ?>" class="btn btn-success float_right">Refresh</a>
</div>
<div class="row">
	<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','TPA Patient'); ?></h5>
	<p class="search-error" id="searchError">Please Select at least one input field.</p>
</div>
<!--Action-->
<div>
	<?php echo form_open_multipart('clinic/patient/search_tpa/',array("class"=>"form-horizontal",'id'=>"tpaForm")); ?>
	 <?php
	    $branchId=$this->session->userdata('login_branch');
		if($branchId==0){
	   ?>
		<div class="float_left padding_2">
		<?php
		   $this->CI->load->model('Branch_model');
		   $dataArrBracnh = $this->CI->Branch_model->get_all_branch();
		   //print_r($dataArrBracnh);
		?>
		 <select name="branch_id"  id="search_branch_id"  class="form-control">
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
		 <div class="float_left padding_2">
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
				   <label class="label-3">UHID</label> <input name="uhid" type="text" value="<?php echo $this->input->post('uhid'); ?>" autocomplete="off" class="form-control-static textbox-d " >
				</li>
				<li>
				  <label class="label-4"> Contact No.</label> <input name="contact_number" type="text" value="<?php echo $this->input->post('contact_number'); ?>" autocomplete="off" class="form-control-static textbox-d ">
				</li>
			</ul>
			<ul class="left-side-navbar d-flex align-items-center mt-2 mb-2">
				<li>
				   <label class="label-5"> Date From </label><input name="from_date" type="text" value="<?php echo $this->input->post('from_date'); ?>" autocomplete="off" class="form-control-static datepicker textbox-d" >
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
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap panelPatient">
<thead>
    <tr>
	    <th>#</th>
		<th>Branch</th>
		<th>UHID</th>
		<th>REG ID</th>
		<th>Name</th>
		<th>Doctor</th>
		<th>Address</th>
		<th>Phone</th>
		<th>Sex</th>
		<th>Age</th>
		<th>Bloodgroup</th>
		<th>Type</th>
		<th>Admit Date</th>
		<th>Actions</th>
    </tr>
</thead>
<tbody>
	<?php $sr= 1;
	    foreach($patient as $c){ 
			$patienturl = site_url('clinic/patient/details/'.$c['id']);
			if($groupId != TPAGROUPID){
				$patienturl = site_url('admin/patient/details/'.$c['id']);
			} 
			?>
    <tr>
	      <td><?php echo $sr; ?></td>
		  <td><?php echo $c['branch_name'];?></td>
		  <td><a href="<?php echo $patienturl; ?>" target="_blank" title="view"><?php echo $c['uhid']; ?></a></td>
		  <td><?php echo $c['patient_id']; ?></td>
	      <td><?php echo $c['patient_name'];?></td>
		  <td><?php echo $c['doctor_name'];?></td>
		  <td><?php echo $c['address']; ?></td>
		  <td><?php echo "XXXXX".substr($c['contact_number'], 5, 12); ?></td>
		  <td><?php echo $c['gender']; ?></td>
		  <td><?php echo $c['age']; ?></td>
		  <td><?php echo $c['blood_group']; ?></td>
		  <td><?php echo $c['patient_type']; ?></td>
		  <td><?php echo date("d-m-Y h:i A", strtotime($c['created_at'])); ?></td>
		  <td>
			<!-- <a href="#" data-id="<?php //$c['patient_id']?>" data-uhid="<?php //$c['uhid']?>" data-toggle="modal" data-target="#PanelPatientPaymentModal" class="action-icon ppppm" title="
			Add panel payment"><i class="zmdi zmdi-balance-wallet"></i></a> -->
			<!--<a href="#" data-id="<?=$c['patient_id']?>" data-uhid="<?=$c['uhid']?>" -->
			<!--	class="action-icon ppppm" title="Add panel payment">-->
			<!--	<i class="zmdi zmdi-balance-wallet"></i>-->
			<!--	</a>-->
			
			<!--<br>-->
            <a href="<?php echo $patienturl; ?>" target="_blank" class="action-icon" title="view"> <i class="zmdi zmdi-eye"></i></a>
         </td>
    </tr>
	<?php $sr++; } ?>
</tbody>
</table>
<?php include('panel_tpa_patient_payment_modal.php'); ?>
<!--End of Data display of patient//-->

<!--JQuery-->
<script>
$('#daycareForm').click(function() {
	// $this = $(this);
	var els = $('#daycareForm :input').filter(function() {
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
//$('.panelPatient a.ppppm').on('click', function() {
$(document).on('click', 'a.ppppm', function(e) {
	
	var dataId=$(this).data('id');
    var dataUhid=$(this).attr('data-uhid');
	
	$.ajax({
    url: "<?php echo base_url('clinic/ajaxdata/get_tpa_panel_patient_payment_details') ?>",
	type: "get",
	dataType: "json",
	data: {patient_id:dataId,uhid:dataUhid, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
    success: function(response) {
        if (!response) {
            alert('Empty response from server');
            return;
        }
		if (response.status === 'not_discharged') {
            alert(response.message || 'Patient is not discharged yet');
            return;
        }
		if (response.status === 'error') {
            alert(response.message || 'Server error');
            return;
        }
		if (response.status === 'ok' && response.data) {
            var d = response.data;
            var patient_uhid = d.uhid || '';
			$("#patient_name").html(patient_uhid);
            $("#hidden_patient_id").val(d.patient_id || '');
            $("#hidden_patient_uhid").val(patient_uhid);
            $("#upload_date").val(d.upload_date || '');
            $("#upload_amount").val(d.upload_amount || '');
            $("#recieve_date").val(d.recieve_date || '');
            $("#recieve_amount").val(d.recieve_amount || '');
            $("#tds_amount").val(d.tds_amount || '');
            $("#utr_number").val(d.utr_number || '');
            $("#remark").val(d.remark || '');
			// Show modal only if data exists
            $('#PanelPatientPaymentModal').modal('show');
        }
    },
    error: function(jqXHR, textStatus, errorThrown) {
        console.error('AJAX error:', textStatus, errorThrown, jqXHR.responseText);
        alert('Ajax error: ' + textStatus);
    }
});
    
  });
</script>
