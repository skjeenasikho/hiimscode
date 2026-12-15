<a href="<?php echo site_url('admin/configuration/approval'); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<h5 class="font-20 mt-15 mb-1"><?php if($id<0){echo "Save";}else { echo "Update";} echo " "; echo str_replace('_',' ','Discount Approval Configuration'); ?></h5>
<!--Form to save data-->
<?php echo form_open_multipart('admin/configuration/approval_save/'.$configuration['id'],array("class"=>"form-horizontal")); ?>
<div class="card">
   <div class="card-body">   
         <div class="form-group"> 
          <label for="Company Name" class="col-md-4 control-label">Branch</label> 
          <div class="col-md-8"> 
           <?php 
             $this->CI->load->model('Branch_model'); 
             $branchArr = $this->CI->Branch_model->get_all_branch(); 
          ?> 
          <select name="branch_id"  id="branch_id"  class="form-control select_search" required> 
            <option value="">--Select--</option> 
            <?php 
             for($i=0;$i<count($branchArr);$i++) 
             {  
            ?> 
            <option value="<?=$branchArr[$i]['id']?>" <?php if($configuration['branch_id']==$branchArr[$i]['id']){ echo "selected";} ?>><?=$branchArr[$i]['name']?></option> 
            <?php 
             } 
            ?> 
          </select>  
          </div> 
         </div>      
        <div class="form-group"> 
          <label for="Company Name" class="col-md-4 control-label">Configuration discount approval username</label> 
          <div class="col-md-8"> 
           <input type="text" name="discount_approval_username" value="<?php echo ($this->input->post('discount_approval_username') ? $this->input->post('discount_approval_username') : $configuration['discount_approval_username']); ?>" class="form-control" id="discount_approval_username" required> 
          </div> 
         </div>
         <div class="form-group"> 
          <label for="Status" class="col-md-4 control-label">Status</label> 
          <div class="col-md-8"> 
           <select name="status"  id="status"  class="form-control select_search" required> 
            <option value="">--Select--</option> 
            <option value="active" <?php if($configuration['status']=='active'){ echo "selected";} ?>>Active</option> 
            <option value="inactive" <?php if($configuration['status']=='inactive'){ echo "selected";} ?>>InActive</option>
          </select>  
          </div> 
         </div>
   </div>
   <div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success"><?php if(empty($configuration['id'])){?>Save<?php }else{?>Update<?php } ?></button>
    </div>
</div>
</div>

<?php echo form_close(); ?>
<!--End of Form to save data//-->	
<!--JQuery-->
<script>
$('.select_search').select2();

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