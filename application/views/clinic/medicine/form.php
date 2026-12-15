<a  href="<?php echo site_url('clinic/medicine/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php if($id<0){echo "Save";}else { echo "Update";} echo " "; echo str_replace('_',' ','Medicine'); ?></h5>
<!--Form to save data-->
<?php echo form_open_multipart('clinic/medicine/save/'.$medicine['id'],array("class"=>"form-horizontal")); ?>
<div class="card">
   <div class="card-body">
          <?php
		  $branchId=$this->session->userdata('login_branch'); 
		  if($branchId==0){
		?>	   
        <div class="form-group"> 
         <label for="Branch" class="col-md-4 control-label">Branch</label> 
         <div class="col-md-8"> 
          <?php 
             $this->CI->load->model('Branch_model'); 
             $dataArr = $this->CI->Branch_model->get_clinic_access_branch_list(); 
          ?> 
          <select name="branch_id"  id="branch_id"  class="form-control"/> 
            <option value="">--Select--</option> 
            <?php 
             for($i=0;$i<count($dataArr);$i++) 
             {  
            ?> 
            <option value="<?=$dataArr[$i]['id']?>" <?php if($medicine['branch_id']==$dataArr[$i]['id']){ echo "selected";} ?>><?=$dataArr[$i]['name']?></option> 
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
          <label for="Name" class="col-md-4 control-label">Name</label> 
          <div class="col-md-8"> 
           <input type="text" name="name" value="<?php echo ($this->input->post('name') ? $this->input->post('name') : $medicine['name']); ?>" class="form-control" id="name" /> 
          </div> 
           </div>
<div class="form-group"> 
          <label for="Prodcode" class="col-md-4 control-label">Prodcode</label> 
          <div class="col-md-8"> 
           <input type="text" name="prodcode" value="<?php echo ($this->input->post('prodcode') ? $this->input->post('prodcode') : $medicine['prodcode']); ?>" class="form-control" id="prodcode" /> 
          </div> 
           </div>
<div class="form-group"> 
          <label for="Category" class="col-md-4 control-label">Category</label> 
          <div class="col-md-8"> 
		    <?php 
             $this->CI->load->model('Medicine_category_model'); 
             $dataArr = $this->CI->Medicine_category_model->get_all_medicine_category(); 
          ?> 
          <select name="category"  id="category"  class="form-control"/> 
            <option value="">--Select--</option> 
            <?php 
             for($i=0;$i<count($dataArr);$i++) 
             {  
            ?> 
            <option value="<?=$dataArr[$i]['category']?>" <?php if($medicine['category']==$dataArr[$i]['category']){ echo "selected";} ?>><?=$dataArr[$i]['category']?></option> 
            <?php 
             } 
            ?> 
          </select> 
		    </div> 
           </div>
<div class="form-group"> 
          <label for="Price" class="col-md-4 control-label">Price</label> 
          <div class="col-md-8"> 
           <input type="text" name="price" value="<?php echo ($this->input->post('price') ? $this->input->post('price') : $medicine['price']); ?>" class="form-control" id="price" /> 
          </div> 
           </div>
<div class="form-group"> 
    <?php if(empty($medicine['quantity'])) { ?>
          <label for="Quantity" class="col-md-4 control-label">Quantity</label> 
          <div class="col-md-8"> 
           <input type="text" name="quantity" value="<?php echo ($this->input->post('quantity') ? $this->input->post('quantity') : $medicine['quantity']); ?>" class="form-control" id="quantity" /> 
          </div> 
           </div>
      <?php }else{ 
           echo '<input type="hidden" name="quantity" value="'.$medicine["quantity"].'" class="form-control" id="quantity" />';
	     } ?>
<div class="form-group"> 
          <label for="hsn_code" class="col-md-4 control-label">HSN Code</label> 
          <div class="col-md-8"> 
           <input type="text" name="hsn_code" value="<?php echo ($this->input->post('hsn_code') ? $this->input->post('hsn_code') : $medicine['hsn_code']); ?>" class="form-control" id="hsn_code" /> 
          </div> 
           </div>
<div class="form-group"> 
          <label for="gst_rate" class="col-md-4 control-label">GST Rate</label> 
          <div class="col-md-8"> 
           <input type="text" name="gst_rate" value="<?php echo ($this->input->post('gst_rate') ? $this->input->post('gst_rate') : $medicine['gst_rate']); ?>" class="form-control" id="gst_rate" /> 
          </div> 
           </div>

   </div>
</div>
<div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success"><?php if(empty($medicine['id'])){?>Save<?php }else{?>Update<?php } ?></button>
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