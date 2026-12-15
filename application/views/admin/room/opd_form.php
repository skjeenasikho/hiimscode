<a  href="<?php echo site_url('admin/room/opd_room'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php if($id<0){echo "Save";}else { echo "Update";} echo " "; echo str_replace('_',' ','Room'); ?></h5>
<!--Form to save data-->
<?php echo form_open_multipart('admin/room/opd_save/'.$opd_room['id'],array("class"=>"form-horizontal")); ?>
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
			  <select name="branch_id"  id="branch_id"  class="form-control" required <?php if($opd_room['branch_id']) echo 'disabled'?>> 
				<option value="">--Select--</option> 
				<?php 
				 for($i=0;$i<count($dataArr);$i++) 
				 {  
				?> 
				 <option value="<?=$dataArr[$i]['id']?>"><?=$dataArr[$i]['name']?></option> 
				<?php 
				 } 
				?> 
			  </select>
          </div>
         <?php }else{ ?>
	       <input name="branch_id" type="hidden" value="<?php echo $branchId;?>">
	       <?php } ?>		  
       </div>            
		<div class="form-group"> 
          <label for="room_no" class="col-md-4 control-label">Room Number</label> 
          <div class="col-md-8"> 
           <input type="test" name="room_no" value="<?php echo ($this->input->post('room_no') ? $this->input->post('room_no') : $opd_room['room_no']); ?>" class="form-control" id="room_no" required> 
          </div> 
           </div>
		    <div class="form-group"> 
          <label for="status" class="col-md-4 control-label">Status</label> 
          <div class="col-md-8"> 
			  <select name="status"  id="status"  class="form-control" required> 
				 <option value="active" <?php if($opd_room['status']=='active') echo 'selected'; ?>>Active</option> 
				 <option value="inactive" <?php if($opd_room['status']=='inactive') echo 'selected'; ?>>Inactive</option> 
			  </select>
          </div>
       </div> 

   </div>
</div>
<div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success"><?php if(empty($opd_room['id'])){?>Save<?php }else{?>Update<?php } ?></button>
    </div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->	
