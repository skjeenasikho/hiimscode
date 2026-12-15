<a  href="<?php echo site_url('clinic/diet/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php if($id<0){echo "Save";}else { echo "Update";} echo " "; echo str_replace('_',' ','Diet'); ?></h5>
<!--Form to save data-->
<?php echo form_open_multipart('clinic/diet/save/'.$diet['id'],array("class"=>"form-horizontal")); ?>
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
             $branchArr = $this->CI->Branch_model->get_clinic_access_branch_list(); 
          ?> 
          <select name="branch_id"  id="branch_id"  class="form-control" required> 
            <option value="">--Select--</option> 
            <?php 
             for($i=0;$i<count($branchArr);$i++) 
             {  
            ?> 
            <option value="<?=$branchArr[$i]['id']?>" <?php if($this->input->post('branch_id')==$branchArr[$i]['id']){ echo "selected";} ?>><?=$branchArr[$i]['name']?></option> 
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
           <label for="diet" class="col-md-4 control-label">Diet</label> 
          <div class="col-md-8"> 
           <input  name="diet"  id="diet"  class="form-control" value="<?php echo ($this->input->post('diet') ? $this->input->post('diet') : $diet['diet']); ?>"> 
          </div> 
           </div>
<div class="form-group"> 
          <label for="remark" class="col-md-4 control-label">Remark</label> 
          <div class="col-md-8"> 
           <input type="text" name="remark" value="<?php echo ($this->input->post('remark') ? $this->input->post('remark') : $diet['remark']); ?>" class="form-control" id="remark" /> 
          </div> 
           </div>

   </div>
</div>
<div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success"><?php if(empty($diet['id'])){?>Save<?php }else{?>Update<?php } ?></button>
    </div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->	
 			