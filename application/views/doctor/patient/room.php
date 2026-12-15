<a  href="<?php echo site_url('doctor/patient/details/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<div class="padding_10 float_right">
<button type="button" class="btn btn-info" id="show_hidden_form">Add Room</button>
</div>
<div class="clearfix"></div>
<div class="padding_10">
<?php
   $this->CI->load->model('Registration_model');
   $patientArr = $this->CI->Registration_model->get_patient_registration($patient['patient_id']);
   ?>
<span><b>Patient:</b> <?php echo $patientArr['patient'].'('.$patientArr['contact_number'].')'; ?>  <b>Admit Date:</b> <?php echo date("d-m-Y h:i A", strtotime($patient['created_at'])); ?></span>
</div>
<!--Data display of branch-->       
<table class="table table-striped table-bordered">
    <tr>
		<th>Floor</th>
		<th>Room Type</th>
		<th>Bed No.</th>
		<th>Attendant</th>
		<th>remark</th>
		<th>Status</th>
		<th>Allotment Date</th>
    </tr>
		 <tr class="hidden_form" style="display:none;">
	   <?php echo form_open_multipart('doctor/patient/room/'.$patient['id'],array("class"=>"form-horizontal")); ?>
	   <input type="hidden" name="branch_id" class="form-control" id="beds_branch_id" value="<?=$patient['branch_id'];?>">
	   
	    <td>
		   <?php 
             $this->CI->load->model('Room_model'); 
             $dataArr = $this->CI->Room_model->get_all_floor(); 
	      ?> 
          <select name="floor_id"  id="search_floor_id"  class="form-control" required> 
            <option value="">--Select--</option> 
            <?php 
             for($i=0;$i<count($dataArr);$i++) 
             {  
            ?> 
            <option value="<?=$dataArr[$i]['id']?>"><?=ucfirst($dataArr[$i]['floor'])?></option> 
            <?php 
             } 
            ?> 
          </select> 
	
        </td>
		<td>
		   <?php 
             $this->CI->load->model('Room_model'); 
             $dataArr = $this->CI->Room_model->get_all_room(); 
	      ?> 
          <select name="room_id"  id="beds_room_id"  class="form-control" required> 
            <option value="">--Select--</option> 
            <?php 
             for($i=0;$i<count($dataArr);$i++) 
             {  
            ?> 
            <option value="<?=$dataArr[$i]['id']?>"><?=ucfirst($dataArr[$i]['room_type'])?> (<?=$dataArr[$i]['room_number']?>)</option> 
            <?php 
             } 
            ?> 
          </select> 
	
        </td>
		<td>
		   <select name="bed_number"  id="bed_number"  class="form-control" required> 
            <option value="">--Select--</option> 
           </select> 
	
        </td>
		<td>
		 <?php 
			    $this->CI->load->model('Nurse_model');
			    $dataArr = $this->CI->Nurse_model->get_branch_nurse($patient['branch_id']);
			  ?>
			  <select name="room_attendant_id"  id="room_attendant_id"  class="form-control" required> 
				<option value="">--Select--</option> 
				<?php 
				 for($i=0;$i<count($dataArr);$i++) 
				 {  
				?> 
				 <option value="<?=$dataArr[$i]['id']?>" <?php if($patient['room_attendant_id']==$dataArr[$i]['id']){ echo "selected";} ?>><?=$dataArr[$i]['name']?></option> 
				<?php 
				 } 
				?> 
			  </select>
			  </td>
		
		
		<td><input type="text" name="remark" class="form-control" id="remark"></td>
		<td><button type="submit" class="btn btn-success">Save</button></td>
		<?php echo form_close(); ?>
    </tr>
	<?php  
	 $this->CI->load->model('Room_model');
	 $dataRoom = $this->CI->Room_model->get_patient_room_list($patient['id']);
	foreach($dataRoom as $c){ ?>
    <tr>
	  <td><?php 
		 $floorArr = $this->CI->Room_model->get_floor($c['floor_id']);
		 echo $floorArr['floor']; ?>
	    </td>
		<td><?php 
		 $roomArr = $this->CI->Room_model->get_room($c['room_id']);
		 echo ucfirst($roomArr['room_type'])." (".$roomArr['room_number'].")"; ?>
	     </td>
		<td><?php 
		 $bedArr = $this->Beds_model->get_bed($c['bed_number']);
		 echo ucfirst($bedArr['bed_number']); ?>
		</td>
		<td>
		<?php 
		 $nurseArr = $this->CI->Nurse_model->get_nurse($c['room_attendant_id']);
		 echo ucfirst($nurseArr['name']); ?>
		 </td>
		<td><?php echo $c['remark']; ?></td>
		<td><?php echo ucfirst($c['status']); ?></td>
		<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?> </td>		
    </tr>
	<?php } ?>
</table>
<!--End of Data display of branch//--> 
<!--No data-->
<?php
	if(count($dataRoom)==0){
?>
 <div align="center"><h3>Data is not exists</h3></div>
<?php
	}
?>
<!--End of No data//-->
			