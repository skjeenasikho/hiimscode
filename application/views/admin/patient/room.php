<a  href="<?php echo site_url('admin/patient/details/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<div class="padding_10 float_right">
<button type="button" class="btn btn-info" id="show_hidden_form">Add Room</button>
</div>
<div class="clearfix"></div>
<div class="padding_10">
<?php
   $this->CI->load->model('Registration_model');
   $patientArr = $this->CI->Registration_model->get_patient_registration($patient['patient_id']);
   ?>
<span><b>Patient:</b> <?php echo $patientArr['patient'].'('.$patientArr['uhid'].')'; ?>  <b>Registeration Date:</b> <?php echo date("d-m-Y h:i A", strtotime($patient['created_at'])); ?></span>
</div>
<!--Data display of branch-->       
<table class="table table-striped table-bordered">
    <tr>
		<th>Building</th>
		<th>Floor</th>
		<th>Room</th>
		<th>Bed No.</th>
		<th>Nurse</th>
		<th>Attendant Bed No.</th>
		<th>remark</th>
		<th>Status</th>
		<th>Allotment Date</th>
    </tr>
		 <tr class="hidden_form" style="display:none;">
	   <?php echo form_open_multipart('admin/patient/room/'.$patient['id'],array("class"=>"form-horizontal")); ?>
	   <input type="hidden" name="branch_id" class="form-control" id="beds_branch_id" value="<?=$patient['branch_id'];?>">
	   	<td>
		   <?php 
             $this->CI->load->model('Building_model'); 
             $dataBuildingArr = $this->CI->Building_model->get_all_branch_building($patient['branch_id']); 
			 if(!empty($dataBuildingArr)){
	      ?> 
          <select name="building_id"  id="search_building_id"  class="form-control" required> 
            <option value="">--Select--</option> 
            <?php 
             for($i=0;$i<count($dataBuildingArr);$i++) 
             {  
            ?> 
            <option value="<?=$dataBuildingArr[$i]['id']?>"><?=ucfirst($dataBuildingArr[$i]['name'])?></option> 
            <?php 
             } 
            ?> 
          </select> 
	      <?php }else{  echo '<input type="hidden" name="building_id"  value="0">';  } ?>
        </td>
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
		
		
		<td>
			<!-- <input type="text" name="remark" class="form-control" id="remark"> -->
			<select name="bed_number_attend"  id="bed_number_attend"  class="form-control" > 
			  <option value="">--Select--</option> 
		   </select>
		</td>
		<td><button type="submit" class="btn btn-success">Save</button></td>
		<?php echo form_close(); ?>
    </tr>
	<?php  
	 $this->CI->load->model('Room_model');
	 $dataRoom = $this->CI->Room_model->get_patient_room_list($patient['id']);
	foreach($dataRoom as $c){ ?>
    <tr>
		<td><?php 
			if(isset($c['building_id']) && !empty($c['building_id'])){
				$this->CI->load->model('Building_model');
				$buildingArr = $this->CI->Building_model->get_building($c['building_id']);
				echo $buildingArr['name'];
			}
		  ?>
	    </td>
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
		 <td>
		<?php 
			$attendedArr = $this->CI->Patient_model->show_attendent_patient($c['bed_number_attend']);
			$atend_id = $c['bed_number_attend'];
            if($attendedArr == ""){
    	?>
    		 
    		 <div class="edit_attended_form">
        		 <?php echo form_open_multipart('admin/patient/attended_status_changed/'.$patient['id'],array("class"=>"form-horizontal d-flex" )); ?>
            		    <input type="hidden" value= "<?php echo $patient['id']; ?>" name="id" id ="id">
            		   <select name="bed_number_attend"  id="bed_number_attend" style="width:99px;margin-left: -5px; margin-right: 1px;" class="form-control" > 
            			  <option value="">--Select--</option> 
            			  <?php 
            			        $attendedArrroom = $this->CI->Patient_model->get_available_beds_by_roomss($roomArr['id']);
            			        foreach($attendedArrroom as $bedsData){
            			    ?>
            			        <option value="<?php echo $bedsData['id']; ?>"><?php echo $bedsData['bed_number']; ?></option>
            			    <?php } ?>
            		   </select>
            		   <button type="submit" class="btn btn-success edit_attended" style="float:right;"><i class="fa fa-save"></i></button>
        		   <?php echo form_close(); ?>
        		 
    	    </div>
    	    <?php }else{ ?>
        	    <?php echo form_open_multipart('admin/patient/attended_status_changed/'.$patient['id'],array("class"=>"form-horizontal d-flex" )); ?>
        	            <input type="hidden" value= "<?php echo $patient['id']; ?>" name="id" id ="id">
        	            <input type="hidden" name="bed_number_attend" value="" >
            		 <?php echo ucfirst($attendedArr['bed_number']); ?> 
            		    <button type="submit" class="btn btn-primary edit_attended" onclick="return confirm('Are you sure want to delete attended bed?')" style="margin-left: 18px;float:right;"><i class="fa fa-trash"></i></button>
            		
            	<?php echo form_close(); ?>
        	<?php } ?>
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
<script>
    $(document).ready(function() {
     $("#bed_number").change(function() {
        var selectedValue = $(this).val();
        if (selectedValue !== "") {
          $("#bed_number_attend option").show();
          $("#bed_number_attend option[value='" + selectedValue + "']").hide();
        } else {
          $("#bed_number_attend option").show();
        }
      });
      
      $("#bed_number_attend").change(function() {
        var selectedValue = $(this).val();
        if (selectedValue !== "") {
          $("#bed_number option").show();
          $("#bed_number option[value='" + selectedValue + "']").hide();
        } else {
          $("#bed_number option").show();
        }
      });
     
      
    });

	 //get bed number by room id
	 $("#beds_room_id").change(function(){
		   var roomValue = $('#beds_room_id').val();
		//    alert(roomValue);
		  if(roomValue>0){
		   $.ajax({
				url: "<?php echo base_url('admin/ajaxdata/get_available_beds_by_room') ?>",
				type: "get",
				dataType: "json",
				data: {room_id:roomValue, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
				success: function (response) {
					  if(response){
						  //console.log(response);
					      $("#bed_number").html("<option value=''>--Select--</option>");
						 $("#bed_number_attend").html("<option value=''>--Select--</option>");
					      var arraylen = response.length;
						  for( var i = 0; i<arraylen; i++){
						   var id = response[i]['id'];
						   var bed_number = response[i]['bed_number'];
						   $("#bed_number").append("<option value='"+id+"'>"+bed_number+"</option>");
						  $("#bed_number_attend").append("<option value='"+id+"'>"+bed_number+"</option>");
						 }
					  }else{
					   $("#bed_number").html("<option value=''>--Select--</option>");
					   $("#bed_number_attend").html("<option value=''>--Select--</option>");
					  }

				},
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});
		  }

      });
</script>
<!--End of No data//-->
			