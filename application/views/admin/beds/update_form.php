<a  href="<?php echo site_url('admin/beds/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php if($id<0){echo "Save";}else { echo "Update";} echo " "; echo str_replace('_',' ','Bed'); ?></h5>
<!--Form to save data-->
<?php echo form_open_multipart('admin/beds/save/'.$bed['id'],array("class"=>"form-horizontal")); ?>
<div class="card">
   <div class="card-body"> 
         <div class="form-group"> 
		  <?php 																																										
			    $this->CI->load->model('Branch_model');
			    $branchArr = $this->CI->Branch_model->get_branch($bed['branch_id']);
			  ?>
		<input type="hidden" name="branch_id" value="<?php echo $bed['branch_id']; ?>" class="form-control" id="beds_branch_id" /> 	  
          <label for="floor_id" class="col-md-4 control-label font-weight-bold"><?=$branchArr['name']?> </label> 
		  </div>
         <div class="form-group"> 
		 
          <label for="floor_id" class="col-md-4 control-label">Floor</label>
          <div class="col-md-8"> 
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
				 <option value="<?=$dataArr[$i]['id']?>" <?php if($bed['floor_id']==$dataArr[$i]['id']) echo 'selected'?>><?=$dataArr[$i]['floor']?></option> 
				<?php 
				 } 
				?> 
			  </select>
           </div> 
          </div> 
        <div class="form-group"> 
          <label for="room_id" class="col-md-4 control-label">Room Type</label> 
           <div class="col-md-8"> 
		  <?php 																																							
			    $this->CI->load->model('Room_model');
			    $roomArr = $this->CI->Room_model->get_room_by_branch_floor($bed['branch_id'],$bed['floor_id']);
			  ?>
			  <select name="room_id" id="beds_room_id" class="form-control" required> 
				<option value="">--Select--</option> 
				<?php 
				 for($i=0;$i<count($roomArr);$i++) 
				 {  
				?> 
				 <option value="<?=$roomArr[$i]['id']?>" <?php if($bed['room_id']==$roomArr[$i]['id']) echo 'selected'?>><?=$roomArr[$i]['room_type']?>(<?=$roomArr[$i]['room_number']?>)</option> 
				<?php 
				 } 
				?> 
			  </select>
          </div> 
           </div>
          <div class="form-group"> 
           <label for="bed_number" class="col-md-4 control-label">Bed Number</label> 
            <div class="col-md-8"> 
              <input type="text" name="bed_number" value="<?php echo ($this->input->post('bed_number') ? $this->input->post('bed_number') : $bed['bed_number']); ?>" class="form-control" id="bed_number" /> 
          </div> 
         </div>
		 <div class="form-group"> 
           <label for="status" class="col-md-4 control-label">Status</label> 
            <div class="col-md-8">
				 <select name="status" id="status" class="form-control" required> 
					<option value="active" <?php if ($bed['status'] == 'active') echo 'selected'; ?>>Active</option>
					<option value="inactive" <?php if ($bed['status'] == 'inactive') echo 'selected'; ?>>Inactive</option>  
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
<!--JQuery-->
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