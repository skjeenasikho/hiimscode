<a  href="<?php echo site_url('admin/branch/network'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php if($id<0){echo "Save";}else { echo "Update";} echo " "; echo str_replace('_',' ','Branch Network'); ?></h5>
<!--Form to save data-->
<?php echo form_open_multipart('admin/branch/network_save/'.$branchip['id'],array("class"=>"form-horizontal")); ?>
<div class="card">
   <div class="card-body">    
          <div class="form-group"> 
		 <?php
			$branchId=$this->session->userdata('login_branch'); 
			if($branchId==0){
		   ?>
           <label for="Branch" class="col-md-4 control-label">Branch</label> 
           <div class="col-md-8"> 
           <?php 
             $this->CI->load->model('Branch_model'); 
             $dataArr = $this->CI->Branch_model->get_all_branch(); 
           ?> 
           <select name="branch_id"  id="search_branch_id"  class="form-control select_search" <?php if($branchId==0) echo 'required'; ?>> 
            <option value="">--Select--</option> 
            <?php 
             for($i=0;$i<count($dataArr);$i++) 
             {  
            ?> 
            <option value="<?=$dataArr[$i]['id']?>" <?php if($branchip['branch_id']==$dataArr[$i]['id']){ echo "selected";} ?>><?=$dataArr[$i]['name']?></option> 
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
          <label for="networkip" class="col-md-4 control-label">IP Network</label> 
          <div class="col-md-8"> 
           <input type="text" name="networkip" value="<?php echo ($this->input->post('networkip') ? $this->input->post('networkip') : $branchip['networkips']); ?>" class="form-control" id="networkip" /> 
          </div> 
           </div>
		<?php if($id>0) { ?>   
       <div class="form-group"> 
          <label for="status" class="col-md-4 control-label">Status</label> 
          <div class="col-md-8"> 
		   <select name="status"  id="status"  class="form-control"/> 
            <option value="">--Select--</option> 
            <option value="active" <?php if($branchip['status']=='active'){ echo "selected";} ?>>Active</option> 
            <option value="inactive" <?php if($branchip['status']=='inactive'){ echo "selected";} ?>>Inactive</option>
          </select> 
		 </div> 
        </div>
		<?php }else{ ?>
		  <input name="status" type="hidden" value="active">
		<?php } ?>
   </div>
</div>
<div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success"><?php if(empty($branchip['id'])){?>Save<?php }else{?>Update<?php } ?></button>
    </div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->
	<script>
  $('.select_search').select2();
</script>	