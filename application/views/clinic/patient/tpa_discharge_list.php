<div class="padding_10">
<a href="<?php echo site_url('clinic/patient/tpa_discharge_list'); ?>" class="btn btn-success float_right">Refresh</a>
</div>
<div class="row">
	<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Discharge Patient'); ?></h5>
	<p class="search-error" id="searchError">Please Select at least one input field.</p>
</div>
<!--Action-->
	<?php echo form_open_multipart('clinic/patient/search_tpa_discharge/',array("class"=>"form-horizontal","id"=>"dischargeForm")); ?>
	 <div class="float_left padding_10">
	     
			 
		  </div>
			<div class="col-md-4">
				<input type="hidden" name="getpatienttype" value="<?php echo $_POST['panel_id']; ?>">
			</div>
		   <div  class="float_left padding_10">
			<ul class="left-side-navbar d-flex align-items-center">
				<li class="mr-15">
				   Date From <input name="from_date" type="text" value="<?php echo $this->input->post('from_date');?>" autocomplete="off" class="form-control-static datepicker">
				</li>
				<li class="mr-15">
				   to <input name="to_date" type="text" value="<?php echo $this->input->post('to_date');?>" autocomplete="off" class="form-control-static to_datepicker">
				</li>
				<li>
				   UHID <input name="uhid" type="text" value="<?php echo $this->input->post('uhid');?>" autocomplete="off" class="form-control-static">
				</li>
			</ul>
	    </div>
	  <div  class="float_left padding_10">
	    <button type="submit" class="mr-0 btn btn-sm btn-success float_left">Search</button>
       </div>
	 <?php echo form_close(); ?>
</div>
<!--End of Action//-->
 <div style="clear:both;"></div>
<!--Data display of branch-->
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
		<th>#</th>
		<th>UHID</th>
		<th>Patient</th>
		<th>Parent Name</th>
		<th>Discharged by</th>
		<th>Discharged Date</th>
		<th>File Status</th>
		<th>Action</th> 
    </tr>
</thead>
<tbody>
	<?php $sr=1;
	 foreach($patient as $c){ ?>
	<tr>
	    <td><?php echo $sr; ?> </td>
	    <td>
		   <?php
			 $this->CI->load->model('Registration_model');
			 $patientArr = $this->CI->Registration_model->get_patient_registration($c['patient_id']);
			 echo $patientArr['uhid'];
			 ?>
        </td>
		<td><?php echo $patientArr['patient'];?> </td>
		<td><?php echo $patientArr['parent_name']; ?></td>
		<td>
		<?php
			 $this->CI->load->model('Users_model');
			 $userArr = $this->CI->Users_model->get_users($c['discharged_by']);
			 echo $userArr['name'];
			 ?>
		</td>
		<td><?php echo $c['discharge_date'];  ?> </td>
		<td style="color:blue;"><?php echo $c['file_status']; ?></td>
		<td>
		    <a href="<?php echo site_url('clinic/patient/discharge_details/'.$c['patient_ipd_id']); ?>" target="_blank" class="action-icon" title="view"><i class="zmdi zmdi-eye"></i></a>
				<br>
		   <a href="#" data-id="<?=$c['id']?>" data-uhid="<?=$patientArr['uhid']?>" 
				class="action-icon ppppm" title="Add panel payment">
				<i class="zmdi zmdi-balance-wallet"></i>
				</a> 
		<!-- <a href="<?php //echo site_url('clinic/patient/discharge_details/'.$c['patient_ipd_id']); ?>" target="_blank" class="action-icon" title="view"><i class="zmdi zmdi-eye"></i></a><br>
		<a href="<?php //echo site_url('clinic/patient/discharge_summary/'.$c['patient_ipd_id']); ?>"  class="action-icon" title="print view" target="_blank"><i class="zmdi zmdi-print"></i></a> -->

		</td>
    </tr>
	<?php $sr++; } ?>
</tbody>
</table>
<?php include('panel_tpa_patient_payment_modal.php'); ?>
<!--End of Data display of branch//-->
<!--No data-->
<?php
	if(count($patient)==0){
?>
 <div align="center"><h3>Data is not exists</h3></div>
<?php
	}
?>
<!--End of No data//-->
<!--JQuery-->
<script>
$('#dischargeForm').click(function() {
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
	 }
});
$(document).on('click', 'a.ppppm', function(e) {
	
	var dataId=$(this).data('id');
    var dataUhid=$(this).attr('data-uhid');
	
	$.ajax({
    url: "<?php echo base_url('clinic/ajaxdata/get_tpa_panel_patient_payment_details') ?>",
	type: "post",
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
