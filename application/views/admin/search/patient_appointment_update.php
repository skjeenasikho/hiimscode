<h5 class="font-20 mt-15 mb-1">Patient Panel</h5>
<h5 class='font-16 mt-15 mb-1'><?php echo $patient['patient'].'('.$patient['uhid'].')'; ?></h5>
<h5 class='font-16 mb-1'>Panel: <?php echo $patient['patient_panel']; ?></h5>
<h5 class='font-16 mb-1'>Appointment Date: <?php echo $patient['date_app']; ?></h5>
<!--Form to save data-->
<?php if($productBill>0){ 
    echo "<h5 class='font-16 mt-15 mb-1' style='color:red'>Patient Medicine/Service bill has been created that's why date can not be changed</h5>";
}else{ 
?>
<?php echo form_open_multipart('admin/search/patient_appointment_update/'.$id,array("class"=>"form-horizontal")); ?>
<input type="hidden" name="uhid" value="<?php echo $patient['uhid']; ?>">
<input type="hidden" name="patientType" value="<?php echo $patientType; ?>">
<div class="card">
   <div class="card-body"> 
         <div class="form-group"> 
	      <label for="floor_id" class="col-md-4 control-label">Change Appointment Date</label>
          <div class="col-md-8"> 
	    	<input type="text" name="date_app"  id="date_app"  value="<?php echo ($patient['date_app'] ? $patient['date_app'] : date('Y-m-d')); ?>" class="form-control-static datepicker" autocomplete="off" required readonly>
		   </div> 
          </div> 
   </div>
</div>
<div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success">Update</button>
    </div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->
<?php } ?>
<script>
	 $( ".datepicker" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
	});
	</script>