<a  href="<?php echo site_url('admin/package/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php if($id<0){echo "Save";}else { echo "Update";} echo " "; echo str_replace('_',' ','Package'); ?></h5>
<!--Form to save data-->
<?php echo form_open_multipart('admin/package/save/'.$package['id'],array("class"=>"form-horizontal")); ?>
<div class="card">
   <div class="card-body">    
        <div class="form-group"> 
          <?php
			$branchId=$this->session->userdata('login_branch'); 
			if($branchId==0){
		   ?>
		    <div class="col-md-8"> 			 
		   <label for="Branch" class="control-label">Branch</label> 
          <?php 
             $this->CI->load->model('Branch_model'); 
             $branchArr = $this->CI->Branch_model->get_all_branch(); 
          ?> 
          <select name="branch_id"  id="branch_id"  class="form-control" required> 
            <option value="">--Select--</option> 
            <?php 
             for($i=0;$i<count($branchArr);$i++) 
             {  
            ?> 
            <option value="<?=$branchArr[$i]['id']?>" <?php if($package['branch_id']==$branchArr[$i]['id']){ echo "selected";} ?>><?=$branchArr[$i]['name']?></option> 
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
           <label for="package" class="col-md-4 control-label">Package</label> 
          <div class="col-md-8"> 
           <input  name="package"  id="package"  class="form-control" value="<?php echo ($this->input->post('package') ? $this->input->post('package') : $package['package']); ?>"> 
          </div> 
           </div>
<div class="form-group"> 
          <label for="price" class="col-md-4 control-label">Price</label> 
          <div class="col-md-8"> 
           <input type="text" name="price" value="<?php echo ($this->input->post('price') ? $this->input->post('price') : $package['price']); ?>" class="form-control" id="price" /> 
          </div> 
           </div>
<div class="form-group"> 
          <label for="day" class="col-md-4 control-label">Days</label> 
          <div class="col-md-8"> 
           <input type="text" name="day" value="<?php echo ($this->input->post('day') ? $this->input->post('day') : $package['day']); ?>" class="form-control" id="day" /> 
          </div> 
           </div>
<div class="form-group"> 
          <label for="remark" class="col-md-4 control-label">Remark</label> 
          <div class="col-md-8"> 
           <input type="text" name="remark" value="<?php echo ($this->input->post('remark') ? $this->input->post('remark') : $package['remark']); ?>" class="form-control" id="remark" /> 
          </div> 
           </div>
 <div class="form-group"> 
          <label for="remark" class="col-md-4 control-label">Status</label> 
          <div class="col-md-8"> 
            <select name="status"  id="status"  class="form-control" required> 
            <option value="active" <?php if($package['status']=='active'){ echo "selected";} ?>>Active</option> 
            <option value="inactive" <?php if($package['status']=='inactive'){ echo "selected";} ?>>Inactive</option>
            </select>
     </div> 
</div>
   </div>
</div>
<div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success"><?php if(empty($package['id'])){?>Save<?php }else{?>Update<?php } ?></button>
    </div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->	
 			