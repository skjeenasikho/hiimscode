<a  href="<?php echo site_url('admin/therapy/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php if($id<0){echo "Save";}else { echo "Update";} echo " "; echo str_replace('_',' ','Therapy'); ?></h5>
<!--Form to save data-->
<?php echo form_open_multipart('admin/therapy/save/'.$therapy['id'],array("class"=>"form-horizontal")); ?>
<div class="card">
   <div class="card-body">    
        <div class="form-group"> 
          <?php 
            $userGroupID=$this->session->userdata('group_id');
			$branchId=$this->session->userdata('login_branch'); 
			if($branchId==0){
		   ?>
		    <div class="col-md-8"> 			 
		   <label for="Branch" class="control-label">Branch</label> 
          <?php 
             $this->CI->load->model('Branch_model'); 
             $branchArr = $this->CI->Branch_model->get_all_branch(); 
          ?> 
          <select name="branch_id"  id="branch_id"  class="form-control" required disabled> 
            <option value="">--Select--</option> 
            <?php 
             for($i=0;$i<count($branchArr);$i++) 
             {  
            ?> 
            <option value="<?=$branchArr[$i]['id']?>" <?php if($therapy['branch_id']==$branchArr[$i]['id']){ echo "selected";} ?>><?=$branchArr[$i]['name']?></option> 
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
           <label for="medicine_name" class="col-md-4 control-label">Therapy</label> 
          <div class="col-md-8"> 
           <input  name="medicine_name"  id="medicine_name"  class="form-control" value="<?php echo ($this->input->post('medicine_name') ? $this->input->post('medicine_name') : $therapy['medicine_name']); ?>" required> 
          </div> 
           </div>
<div class="form-group"> 
          <label for="price" class="col-md-4 control-label">Price</label> 
          <div class="col-md-8"> 
           <input type="text" name="price" value="<?php echo ($this->input->post('price') ? $this->input->post('price') : $therapy['price']); ?>" class="form-control" id="price" required> 
          </div> 
           </div>
<div class="form-group"> 
          <label for="product_code" class="col-md-4 control-label">Product Code</label> 
          <div class="col-md-8"> 
           <input type="text" name="product_code" value="<?php echo ($this->input->post('product_code') ? $this->input->post('product_code') : $therapy['product_code']); ?>" class="form-control" id="product_code" required> 
          </div> 
           </div>
<div class="form-group"> 
          <label for="hsn_code" class="col-md-4 control-label">HSN Code</label> 
          <div class="col-md-8"> 
           <input type="text" name="hsn_code" value="<?php echo ($this->input->post('hsn_code') ? $this->input->post('hsn_code') : $therapy['hsn_code']); ?>" class="form-control" id="hsn_code" required> 
          </div> 
           </div>		   
<div class="form-group"> 
          <label for="category" class="col-md-4 control-label">Category</label> 
          <div class="col-md-8"> 
		  <select name="category"  id="category"  class="form-control" required> 
            <option value="">--Select--</option>           
            <option value="panchkarma" <?php if($therapy['category']=='panchkarma'){ echo "selected";} ?>>Panchkarma</option> 
            <option value="naturopathy" <?php if($therapy['category']=='naturopathy'){ echo "selected";} ?>>Naturopathy</option> 
          </select> 
		    </div> 
           </div>
        <?php if($userGroupID=1){ ?>   
        <div class="form-group"> 
          <label for="status" class="col-md-4 control-label">Status</label> 
          <div class="col-md-8"> 
		  <select name="status"  id="status"  class="form-control" required> 
            <option value="active" <?php if($therapy['status']=='active'){ echo "selected";} ?>>Active</option> 
            <option value="inactive" <?php if($therapy['status']=='inactive'){ echo "selected";} ?>>Inactive</option> 
          </select> 
		    </div> 
           </div>
           <?php } ?>
   </div>
</div>
<div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success"><?php if(empty($therapy['id'])){?>Save<?php }else{?>Update<?php } ?></button>
    </div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->	
 			