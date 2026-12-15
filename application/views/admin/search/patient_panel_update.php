<h5 class="font-20 mt-15 mb-1">Patient Panel</h5>
<h5 class='font-16 mt-15 mb-1'><?php echo $patient['patient'].'('.$patient['uhid'].')'; ?></h5>
<h5 class='font-16 mb-1'>Panel: <?php echo $patient['patient_panel']; ?></h5>
<!--Form to save data-->
<?php if($productBill>0 && $patient['patient_panel'] ){ 
    echo "<h5 class='font-16 mt-15 mb-1' style='color:red'>Patient Medicine/Service bill has been created that's why Panel can not be change</h5>"; 
}else{ 
$panelArray=array('NORMAL','CGHS','DGHS','CAPF','RGHS','NDMC','DJB','DDA','TPA','BIS','CWC','CBSE','Air India','MMTC','ECHS');
?>
<?php echo form_open_multipart('admin/search/patient_panel_update/'.$id,array("class"=>"form-horizontal")); ?>
<input type="hidden" name="uhid" value="<?php echo $patient['uhid']; ?>">
<input type="hidden" name="patientType" value="<?php echo $patientType; ?>">
<div class="card">
   <div class="card-body"> 
         <div class="form-group"> 
	      <label for="floor_id" class="col-md-4 control-label">Patient Panel</label>
          <div class="col-md-8"> 
	    	 <select name="patient_panel"  id="patient_panel"  class="form-control" required>
	    	     <option value="">Select Patient Panel</option>
	    	     <?php foreach($panelArray as $panel){
	    	        if ($panel == $patient['patient_panel']) { $selected='selected'; }else{ $selected=''; }  
	    	        echo  "<option value='".$panel."'".$selected.">".$panel."</option>"; 
	    	      }
	    	     ?>
			  </select>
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