<div class="padding_10">
<a href="<?php echo site_url('clinic/patient/payment_detail'); ?>" class="btn btn-success float_right">Refresh</a>
</div>
<div class="padding_10 float_right" style="clear: both;">
<a class="mb-3" href="<?php echo site_url('public/panel_payment_sample_file.xlsx'); ?>">Sample excel file</a> <br>   <br>
<?php echo form_open_multipart('clinic/patient/panel_payment_excel_upload/',array("class"=>"form-horizontal","id"=>"payment_detail")); ?>
 <i class="fa fa-upload"></i> Upload Excel <input type="file" name="camp_file" value="" required="">
 <button type="submit" name="submit" class="btn btn-sm btn-success" onclick="return confirm('Are you sure?')">Upload</button> 
<?php echo form_close(); ?>
</div> 
<div class="row">
	<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Panel Patient Payment Details '); ?></h5>
	<p class="search-error" id="searchError">Please Select at least one input field.</p>
</div>
<!--Action-->
	<?php echo form_open_multipart('clinic/patient/payment_detail/',array("class"=>"form-horizontal","id"=>"payment_detail")); ?>
	    <input type="hidden" name="patient_search" value="search">
	 	   <div  class="float_left padding_10">
			<ul class="left-side-navbar d-flex align-items-center">
				<li class="mr-15">
				   Discharged From <input name="from_date" type="text" value="<?php echo $this->input->post('from_date');?>" autocomplete="off" class="form-control-static datepicker">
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
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap panelPatient">
<thead>
    <tr>
		<th>#</th>
		<th>Patient ID</th>
		<th class="no-sort">UHID</th>
		<th class="no-sort">Patient</th>
		<th>DC Date</th>
		<th>Bill Amt</th>
		<th>Recieve Date</th>
		<th>Revieve Amt</th>
		<th>TDS</th>
		<th>UTR Number</th>
		<th>Action</th>
		<th>Panel</th>
    </tr>
</thead>
<tbody>
	<?php $sr=1;
	 foreach($patient as $c){ ?>
	<tr>
	    <td><?php echo $sr; ?> </td>
	    <td><?php echo $c['patient_id']; ?></td>
	    <td><?php echo $c['uhid']; ?></td>
	    <td><?php echo $c['patient_name']; ?></td>
	  	<td><?php echo $c['discharge_date']=='0000-00-00' ? '' : $c['discharge_date'];  ?> </td>
		<td><?php echo $c['bill_amount']>0 ? $c['bill_amount'] : '' ;?> </td>
		<td><?php echo $c['recieve_date']=='0000-00-00' ? '' : $c['recieve_date']; ?></td>
		<td><?php echo $c['recieve_amount'] ? $c['recieve_amount'] : ''; ?></td>
		<td><?php echo $c['tds_amount']>0 ? $c['tds_amount'] : ''; ?></td>
		<td><?php echo $c['utr_number']; ?></td>
		<td>
		<a href="#" id="pppm" data-id="<?=$c['patient_id']?>" data-uhid="<?=$c['uhid']?>" data-toggle="modal" data-target="#PanelPatientPaymentModal" class="action-icon" title="Edit"><i class="zmdi zmdi-edit"></i></a><br>
		</td>
		<td><?php echo $c['patient_panel']; ?></td>
    </tr>
	<?php $sr++; } ?>
</tbody>
</table>
<!--End of Data display of branch//-->
<!--No data-->
<?php
	if(count($patient)==0){
?>
 <div align="center"><h3>Data is not exists</h3></div>
<?php
	}
?>
<?php include('panel_patient_payment_modal.php'); ?>
<!--End of No data//-->
<!--JQuery-->
<script>
	$( ".datepicker" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		maxDate: '0', 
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
        //dtrange.setDate(dtrange.getDate() + 9);
        if(new Date(dtrange) < new Date(endDate))
         {
         alert("You can select maximum 1 month date range");
         $('.to_datepicker').val('');
        }
	 }
});


  $('.panelPatient a#pppm').on('click', function() {
    var dataId=$(this).data('id');
    var dataUhid=$(this).attr('data-uhid');
      $.ajax({
				url: "<?php echo base_url('clinic/ajaxdata/get_panel_patient_payment_details') ?>",
				type: "get",
				dataType: "json",
				data: {patient_id:dataId,uhid:dataUhid, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
				success: function (response) {
					  if(response){
					      console.log(response);
					      
					      var patient_uhid=response['uhid'];
					      	$("#patient_name").html(patient_uhid);
					      	$("#hidden_patient_id").val(response['patient_id']);
					      	$("#hidden_patient_uhid").val(patient_uhid);
					      	$("#upload_date").val(response['upload_date']);
					      	$("#upload_amount").val(response['upload_amount']);
					      	$("#recieve_date").val(response['recieve_date']);
					      	$("#recieve_amount").val(response['recieve_amount']);
					      	$("#tds_amount").val(response['tds_amount']);
					      	$("#utr_number").val(response['utr_number']);
					      	$("#remark").val(response['remark']);
					      
					  }

				},
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});
    
  });
      
        



</script>

