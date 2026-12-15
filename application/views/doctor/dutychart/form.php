<style>
    .form-control {
    border-color: #dbdbdb;
    padding: 5px!important;
}
</style>
<a href="<?php echo site_url('doctor/dutychart/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List </a>
<h5 class="font-20 mt-15 mb-1"> <?php if($id<0){echo "Save";}else { echo "Update";} echo " "; echo str_replace('_',' ','Duty Chart'); ?> </h5>
<!--Form to save data--> <?php echo form_open_multipart('doctor/dutychart/save/'.$user_id,array("class"=>"form-horizontal")); ?> <div class="card">
  <div class="card-body">
    <div class="form-group mb-5">
      <div class="row">
        <div class="col-md-4">
          <label for="Name" class="font-weight-bold">Name: </label>
          <?php echo $dutyuser['name']; ?>
        </div>
        <div class="col-md-4">
          <label for="Name" class="font-weight-bold">Emp ID: </label>
          <?php echo $dutyuser['emp_id']; ?>
        </div>
        <div class="col-md-4">
        <label for="email_address" class="font-weight-bold">Contact Number: </label> 			
        <?php echo $dutyuser['phone']; ?>        
		   </div>
      </div>
    </div>
	  <div class="row">
	  <div class="col">
	 <?php 
		 $shift=json_decode($ugerDuty['shift'],true);
	       $shiftHour=json_decode($ugerDuty['shift_hour'],true);    
	       $lastDay=date('t');
		   for($i=1;$i<=$lastDay;$i++){ 
		    $longdate=date('Y-m-'.$i);
			$weekDay=date('D', strtotime($longdate));
			if($weekDay=="Mon"){
			 echo '</div><div class="col">';
			}
		  ?>
		  <div class="row mb-3">
		  <div class="col-md-7">
		  <div class="text-center mt-2"><?php echo date($i.'-m-Y')." (".$weekDay.")"; ?></div>
		  </div>
		   <div class="col-md-5">
		   <?php if($weekDay=="Mon"){ ?>
		   <div class="text-center mb-1 mt-n4">All <input id="weekCheck_<?php echo $i; ?>" type="checkbox" value="<?php echo $i; ?>" onclick="getvalue(this.id);"></div>
		   <?php } ?>
		  <div class="text-center">
           	 <select id="shift_<?php echo $i; ?>" name='shift[<?php echo $i; ?>]' class="form-control">
			      <option value=''> ----- </option>
				  <option value='M' <?php if($shift[$i]=='M') echo "selected"; ?>>M</option>
				  <option value='E' <?php if($shift[$i]=='E') echo "selected"; ?>>E</option>
				  <option value='D' <?php if($shift[$i]=='D') echo "selected"; ?>>D</option>
				  <option value='N' <?php if($shift[$i]=='N') echo "selected"; ?>>N</option>
				  <option value='WO' <?php if($shift[$i]=='WO') echo "selected"; ?>>WO</option>
				  <option value='M+E' <?php if($shift[$i]=='M+E') echo "selected"; ?>>M+E</option>
				  <option value='D+N' <?php if($shift[$i]=='D+N') echo "selected"; ?>>D+N</option>
				  <option value='G' <?php if($shift[$i]=='G') echo "selected"; ?>>G</option>
				  <option value='other' <?php if($shift[$i]=='other') echo "selected"; ?>>Other</option>
				 </select>
             </div>				
			 <div class="text-center"> 
				<input type='number' class="form-control" id="hour_<?php echo $i; ?>" name='hour[<?php echo $i; ?>]' value="<?=$shiftHour[$i]?>" style='width:80px' class='mt-1'>   
        	</div>
			</div>
			</div>
   <?php }  ?>
	</div>	 
	</div>	
 <div class="form-group mb-5">
      <div class="row">
      <div class="col-md-4">Room No: <input type="text" name="duty_room" class="form-control" value="<?=$ugerDuty['room_no']?>"></div>
    </div>
</div>	
  </div>
</div>
<!-- end card-body -->
<div class="form-group">
  <div class="col-sm-offset-4 col-sm-8">
    <button type="submit" class="btn btn-success"> <?php if(empty($dutyuser['id'])){?>Save <?php }else{?>Update <?php } ?> </button>
  </div>
</div>
</div>
<!-- end card--> <?php echo form_close(); ?>
<!--End of Form to save data//-->
<script>
function getvalue(week_id){ 
  var wkDate=parseInt($('#'+week_id).val());
  const isCheckedWeek = $("#" + week_id).is(":checked");
  if(isCheckedWeek==true){
	if(wkDate>0){
	 var monShift=$('#shift_'+wkDate).val();
	 var monHour=$('#hour_'+wkDate).val();
	    if(monShift!='' || monHour!=''){
		  for( var i = wkDate+1; i<=wkDate+6; i++){
			$('#shift_'+i+' option[value="'+monShift+'"]').attr("selected", "selected");
		    $("#hour_"+i).val(monHour);
	      }
	    }else{
		 alert('Please select Monday shift and working hour'); 
		 return false;
	    }
	}
  }else{
	  for( var i = wkDate; i<=wkDate+7; i++){
		$('#shift_'+i+' option[value=""]').attr("selected", "selected");
	    $("#hour_"+i).val("");
	   }  	  
  }
}
</script>