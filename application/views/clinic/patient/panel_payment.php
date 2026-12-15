<a  href="<?php echo site_url('clinic/patient/details/'.$patient['patient_id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<div class="row">
  	<h5 class="font-20 mt-15 mb-10"><?php echo str_replace('_',' ','Panel Patient Payment Details '); ?></h5>
</div>
</div>
<!--End of Action//-->
 <div style="clear:both;"></div>
<!--Data display of branch-->
<table id="state" class="table activate-select dt-responsive nowrap panelPatient">
<thead>
    <tr>
		<th>Patient ID</th>
		<th class="no-sort">UHID</th>
		<th class="no-sort">Patient</th>
		<th>DC Date</th>
		<th>Bill Amt</th>
		<th>Upload Amt</th>
		<th>Upload Date</th>
		<th>Recieve Date</th>
		<th>Revieve Amt</th>
		<th>Action</th>
		<th>Panel</th>
    </tr>
</thead>
<tbody>
    <?php if(!empty($patient)){ ?>
	<tr>
	    <td><?php echo $patient['patient_id']; ?></td>
	    <td><?php echo $patient['uhid']; ?></td>
	    <td><?php echo $patient['patient_name']; ?></td>
	  	<td><?php echo $patient['discharge_date']=='0000-00-00' ? '' : $patient['discharge_date'];  ?> </td>
		<td><?php echo $patient['bill_amount']>0 ? $patient['bill_amount'] : '' ;?> </td>
		<td><?php echo $patient['upload_amount']; ?></td>
		<td><?php echo $patient['upload_date']=='0000-00-00' ? '' : $patient['upload_date']; ?></td>
		<td><?php echo $patient['recieve_date']=='0000-00-00' ? '' : $patient['recieve_date']; ?></td>
		<td><?php echo $patient['recieve_amount'] ? $patient['recieve_amount'] : ''; ?></td>
		<td><?php echo $patient['patient_panel']; ?></td>
		<td>
		<a href="#" id="pppm" data-id="<?=$patient['patient_id']?>" data-uhid="<?=$patient['uhid']?>" data-toggle="modal" data-target="#PanelPatientPaymentModal" class="action-icon" title="Edit"><i class="zmdi zmdi-edit"></i></a><br>
		</td>
    </tr>
    	<tr>
    	<td><b>TDS:</b> <?php echo $patient['tds_amount']>0 ? $patient['tds_amount'] : ''; ?></td>
		<td><b>UTR Number:</b> <?php echo $patient['utr_number']; ?></td>
	    <td colspan="10"><b>Remark: </b><?php echo $patient['remark']; ?></td>
	    </tr>
	 <?php }else{ ?>  
	 	<tr>
	    <td colspan="10"><b>No Data Found</b></td>
	    </tr>
	    <?php } ?>
</tbody>
</table>
<!--End of Data display of branch//-->
<!--No data-->
<?php include('panel_patient_payment_update_modal.php'); ?>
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
</script>

