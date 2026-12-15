<a  href="<?php echo site_url('admin/room/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php if($id<0){echo "Save";}else { echo "Update";} echo " "; echo str_replace('_',' ','Room'); ?></h5>
<!--Form to save data-->
<?php echo form_open_multipart('admin/room/save/'.$room['id'],array("class"=>"form-horizontal")); ?>
<div class="card">
   <div class="card-body">
 <div class="form-group"> 
        <?php
		  $branchId=$this->session->userdata('login_branch'); 
		  if($branchId==0){
		?>	
          <label for="branch_id" class="col-md-4 control-label">Branch</label> 
          <div class="col-md-8"> 
		  <?php 
 		        $this->CI->load->model('Branch_model');
			    $dataArr = $this->CI->Branch_model->get_all_branch();
			  ?>
			  <select name="branch_id"  id="branch_building"  class="form-control" required <?php if($room['branch_id']) echo 'disabled'?>> 
				<option value="">--Select--</option> 
				<?php 
				 for($i=0;$i<count($dataArr);$i++) 
				 {  
				?> 
				 <option value="<?=$dataArr[$i]['id']?>" <?= $room['branch_id'] == $dataArr[$i]['id'] ? 'selected' : '' ?>><?=$dataArr[$i]['name']?></option> 
				<?php 
				 } 
				?> 
			  </select>
          </div>
         <?php }else{ ?>
	       <input name="branch_id" type="hidden" value="<?php echo $branchId;?>">
	       <?php } ?>		  
       </div>      
	   <div class="form-group" id="branchBuildingMain"> 
          <label for="building_id" class="col-md-4 control-label">Building</label> 
          <div class="col-md-8"> 
			<?php 
 		        $this->CI->load->model('Building_model');
			    $buildingArr = $this->CI->Building_model->get_all_branch_building($room['branch_id']);
				if($buildingArr){
			  ?>
			  <select name="building_id"  id="building_id"  class="form-control"  <?php //if($room['building_id']) echo 'disabled'?>> 
			  <option value="">--Select--</option>
			  <?php 
				 for($i=0;$i<count($buildingArr);$i++) 
				 {  
				?> 
				 <option value="<?=$buildingArr[$i]['id']?>" <?= $room['building_id'] == $buildingArr[$i]['id'] ? 'selected' : '' ?>><?=$buildingArr[$i]['name']?></option> 
				<?php 
				 } 
				?> 
			  </select>
			  <?php }else{ ?>
               <select name="building_id"  id="building_id"  class="form-control"> 
			    <option value="">--Select--</option>
			  </select>
				<?php } ?>
          </div> 
           </div> 
      <div class="form-group"> 
          <label for="floor_id" class="col-md-4 control-label">Floor</label> 
          <div class="col-md-8"> 
		  <?php 							
			    $this->CI->load->model('Room_model');
			    $dataArr = $this->CI->Room_model->get_all_floor();
			  ?>
			  <select name="floor_id"  id="floor_id"  class="form-control" required <?php //if($room['floor_id']) echo 'disabled'?>> 
				<option value="">--Select--</option> 
				<?php 
				 for($i=0;$i<count($dataArr);$i++) 
				 {  
				?> 
				 <option value="<?=$dataArr[$i]['id']?>" <?= $room['floor_id'] == $dataArr[$i]['id'] ? 'selected' : '' ?>><?=$dataArr[$i]['floor']?></option> 
				<?php 
				 } 
				?> 
			  </select>
          </div> 
           </div>   
        <div class="form-group"> 
          <label for="room_type" class="col-md-4 control-label">Room Type</label> 
          <div class="col-md-8"> 
            <select name="room_type"  id="room_type"  class="form-control" required <?php //if($room['id']) echo 'disabled'?>> 
			  <option value="">---- Select Room Type ----</option>
			   <option value="private" <?php if($room['room_type']=="private"){ echo "selected";} ?>>Private</option> 
				<option value="semi-private" <?php if($room['room_type']=="semi-private"){ echo "selected";} ?>>Semi Private</option>
                <option value="general-ward" <?php if($room['room_type']=="general-ward"){ echo "selected";} ?>>General Ward</option> 
				<option value="vip" <?php if($room['room_type']=="vip"){ echo "selected";} ?>>VIP</option>
				<option value="emergency" <?php if($room['room_type']=="emergency"){ echo "selected";} ?>>Emergency</option> 
				<option value="staff" <?php if($room['room_type']=="staff"){ echo "selected";} ?>>Staff</option> 
				<option value="medical" <?php if($room['room_type']=="medical"){ echo "selected";} ?>>Medical</option>  
				<option value="cottage" <?php if($room['room_type']=="cottage"){ echo "selected";} ?>>Cottage</option>
				<option value="panchakarma" <?php if($room['room_type']=="panchakarma"){ echo "selected";} ?>>Panchakarma</option>
				<option value="hall" <?php if($room['room_type']=="hall"){ echo "selected";} ?>>Hall</option>
			  </select> 
          </div> 
           </div>
        <div class="form-group"> 
          <label for="bed_capacity	" class="col-md-4 control-label">Bed Capacity</label> 
          <div class="col-md-8"> 
           <input type="number" name="bed_capacity" value="<?php echo ($this->input->post('bed_capacity') ? $this->input->post('bed_capacity') : $room['bed_capacity']); ?>" class="form-control" id="bed_capacity" required> 
          </div> 
           </div>
		    <div class="form-group"> 
          <label for="room_number	" class="col-md-4 control-label">Room Number</label> 
          <div class="col-md-8"> 
           <input type="test" name="room_number" value="<?php echo ($this->input->post('room_number') ? $this->input->post('room_number') : $room['room_number']); ?>" class="form-control" id="room_number" required> 
          </div> 
           </div>
		 <div class="form-group"> 
          <label for="room_toilet" class="col-md-4 control-label">Room Tiolet Sheet</label> 
          <div class="col-md-8"> 
            <select name="room_toilet"  id="room_toilet"  class="form-control" required> 
			  <option value="">---- Select Sheet Type ----</option>
			   <option value="indian" <?php if($room['room_toilet']=="indian"){ echo "selected";} ?>>Indian</option> 
				<option value="western" <?php if($room['room_toilet']=="western"){ echo "selected";} ?>>Western</option>
                <option value="both" <?php if($room['room_toilet']=="both"){ echo "selected";} ?>>Both</option> 				
			  </select> 
          </div> 
           </div>
		    <div class="form-group"> 
          <label for="room_number" class="col-md-4 control-label">Room Photos <span class="small">(max size 2mb each file)</span></label> 
          <div class="col-md-8">
           <div class="p-2">
           <div class="row">
		   <?php if($room['room_images']){
			$i=1;   
			$attachment=unserialize($room['room_images']); 
				 foreach($attachment as $key => $docAttachment){
					echo '<div class="col-md-2" id="form_room_inside_image_'.$i.'"><div class="thumb_border">';
					echo '<a href="#" data-path="'.$docAttachment.'" data-id="'.$room['id'].'" id="room_inside_image_'.$i.'" onClick="roomImageClick(this.id)">X</a>';
				    echo '<img src="'.base_url().'public/'.$docAttachment.'" class="picture_120x120 m-1">';
					echo '</div></div>'; 
				  $i++; 
				  }
			  }			
			?>	
          </div>			
           <input type="file" name="attachment[]"  id="attachment" value="" class="form-control-file" multiple> 
          </div> 
          </div> 
           </div>
		    <div class="form-group"> 
          <label for="room_toilet" class="col-md-4 control-label">Status</label> 
          <div class="col-md-8">
            <select name="status"  id="status"  class="form-control" required> 
			  	<option value="active" <?php if($room['status']=="active"){ echo "selected";} ?>>Active</option>
                <option value="inactive" <?php if($room['status']=="inactive"){ echo "selected";} ?>>Inactive</option> 				
			  </select> 
          </div> 
           </div>
   </div>
</div>
<div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success"><?php if(empty($room['id'])){?>Save<?php }else{?>Update<?php } ?></button>
    </div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->
<script>
	   $("#branch_building").change(function(){
		   var valueSelected = this.value;
		   $.ajax({
				url: "<?php echo base_url('admin/ajaxdata/get_branch_building') ?>",
				type: "get",
				dataType: "json",
				data: {branch_id:valueSelected, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
				success: function (response) {  
					  if(response.length>0){
						  $("#branchBuildingMain").show();
					      $("#building_id").html("<option value=''>--Select--</option>");
					      var arraylen = response.length;
						  for( var i = 0; i<arraylen; i++){
						   var id = response[i]['id'];
						   var name = response[i]['name'];
						   $("#building_id").append("<option value='"+id+"'>"+name+"</option>");
						 }
					  }else{ 
					   $("#branchBuildingMain").hide();
					  }

				},
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});

         //alert("Value has been changed to: "+$(this).val());
		 //get_doctor
      });
	 </script> 	
