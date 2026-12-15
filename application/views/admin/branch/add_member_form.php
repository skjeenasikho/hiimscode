<a  href="<?php echo site_url('admin/branch/add_member'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php if($id<0){echo "Save";}else { echo "Update";} echo " "; echo str_replace('_',' ','Add Member'); ?></h5>
<!--Form to save data-->
<?php echo form_open_multipart('admin/branch/add_member_save/'.$branchip['id'],array("class"=>"form-horizontal")); ?>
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
           <select name="branch_id"  id="branch_permission_id"  class="form-control" <?php if($branchId==0) echo 'required'; ?>> 
            <option value="">--Select--</option> 
            <?php 
             for($i=0;$i<count($dataArr);$i++) 
             {  
            ?> 
            <option value="<?=$dataArr[$i]['id']?>" <?php if($permissionid['branch_id']==$dataArr[$i]['id']){ echo "selected";} ?>><?=$dataArr[$i]['name']?></option> 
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
          <label for="contact_no" class="col-md-4 control-label">Phone No</label> 
          <div class="col-md-8"> 
           <input type="text" name="contact_no" value="<?php echo ($this->input->post('contact_no') ? $this->input->post('contact_no') : $permissionid['contact_no']); ?>" class="form-control" id="contact_no" maxlength="10"/> 
          </div> 
           </div>
	 </div>
</div>
<div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success" id="submitBtn"><?php if(empty($branchip['id'])){?>Save<?php }else{?>Update<?php } ?></button>
    </div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->

<script>
  $("#submitBtn").click(function (e) {
    var phone = $("#contact_no").val();
    var phonePattern = /^[6-9]\d{9}$/; // Indian 10-digit mobile
    if (!phonePattern.test(phone)) {
        e.preventDefault(); // stop form submit
        alert("Please enter a valid 10-digit mobile number");
        $("#contact_no").focus();
        return false;
    }else{
      return true;
    }
    
});
</script>
			