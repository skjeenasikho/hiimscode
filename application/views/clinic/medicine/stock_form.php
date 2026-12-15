<h5 class="font-20 mt-15 mb-1">Update Stock/Products/Service</h5>
<!--Form to save data-->
<?php echo form_open_multipart('clinic/medicine/branchstock/',array("class"=>"form-horizontal","id"=>"myform")); ?>
<div class="card">
   <div class="card-body">   
         <?php 
         $branchId=$this->session->userdata('login_branch');
            if($branchId==0){
           ?> 
        <div class="form-group"> 
          <label for="System Vendor" class="col-md-4 control-label">Branch <span class="text-danger">*</span></label> 
          <div class="col-md-8"> 
           <?php 
             $this->CI->load->model('Branch_model'); 
             $dataArr = $this->CI->Branch_model->get_api_active_branch(); 
           ?> 
           <select name="branch_id"  id="branch_id"  class="form-control select_search" required> 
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
           </div>
           <?php }else{ ?>
	       <input name="branch_id" type="hidden" value="<?php echo $branchId;?>">
	       <?php } ?>
          <div class="form-group"> 
          <label for="update_type" class="col-md-4 control-label">Update Type <span class="text-danger">*</span></label> 
          <div class="col-md-8"> 
          <select name="update_type"  id="update_type"  class="form-control" required> 
            <option value="">--Select--</option> 
            <option value="stock">Stock</option> 
            <option value="product">Product</option>
            <option value="service">Service</option>
          </select> 
          </div> 
           </div>

   </div>
</div>
<div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" onclick="return confirm('Do you really want to Update Stock/Product?');" class="btn btn-success">Submit</button>
    </div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->
<script>
$(document).ready(function(){
  $("#myform").on("submit", function(){
    $(".hiims-loader").show();
  });//submit
});//document ready

$('.select_search').select2();
</script>	
 <div id="preloader" class="hiims-loader" style="display:none;">
   <div class="spinner-border m-2" role="status"><span class="sr-only">Loading...</span></div>
</div>