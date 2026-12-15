<a  href="<?php echo site_url('clinic/expense/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php if($id<0){echo "Save";}else { echo "Update";} echo " "; echo str_replace('_',' ','Expense'); ?></h5>
<!--Form to save data-->
<?php echo form_open_multipart('clinic/expense/save/'.$expense['id'],array("class"=>"form-horizontal")); ?>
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
             $dataArr = $this->CI->Branch_model->get_clinic_access_branch_list(); 
          ?> 
          <select name="branch_id"  id="branch_id"  class="form-control"/> 
            <option value="">--Select--</option> 
            <?php 
             for($i=0;$i<count($dataArr);$i++) 
             {  
            ?> 
            <option value="<?=$dataArr[$i]['id']?>" <?php if($expense['branch_id']==$dataArr[$i]['id']){ echo "selected";} ?>><?=$dataArr[$i]['name']?></option> 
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
          <label for="Category" class="col-md-4 control-label">Category</label> 
          <div class="col-md-8"> 
		   <?php 
             $this->CI->load->model('Expense_category_model'); 
             $categoryArr = $this->CI->Expense_category_model->get_parent_category_list(); 
			 //print_r($categoryArr);
          ?> 
		  <select name="category"  id="expense_category"  class="form-control" required> 
            <option value="">--Select--</option> 
            <?php 
             for($i=0;$i<count($categoryArr);$i++) 
             {  
            ?> 
            <option value="<?=$categoryArr[$i]['id']?>" <?php if($expense['category']==$categoryArr[$i]['id']){ echo "selected";} ?>><?=$categoryArr[$i]['category']?></option> 
            <?php 
             } 
            ?> 
          </select> 
          </div> 
           </div>
	<div class="form-group"> 
          <label for="Category" class="col-md-4 control-label">Sub Category</label> 
          <div class="col-md-8"> 
		  <select name="sub_category"  id="expense_sub_category"  class="form-control"> 
            <option value="">--Select--</option> 
          </select> 
          </div> 
           </div>   
        <div class="form-group"> 
          <label for="title" class="col-md-4 control-label">Title <small>(Item Name)</small></label> 
          <div class="col-md-8"> 
           <input type="text" name="title" value="<?php echo ($this->input->post('title') ? $this->input->post('title') : $expense['title']); ?>" class="form-control" id="title" required> 
          </div> 
           </div>
		<div class="form-group"> 
          <label for="Amount" class="col-md-4 control-label">Amount</label> 
          <div class="col-md-8"> 
           <input type="text" name="amount" value="<?php echo ($this->input->post('amount') ? $this->input->post('amount') : $expense['amount']); ?>" class="form-control" id="amount" required> 
          </div> 
           </div>
		<div class="form-group"> 
          <label for="bill_number" class="col-md-4 control-label">Bill Number</label> 
          <div class="col-md-8"> 
           <input type="text" name="bill_number" value="<?php echo ($this->input->post('bill_number') ? $this->input->post('bill_number') : $expense['bill_number']); ?>" class="form-control" id="bill_number" required> 
          </div> 
           </div>   
       
		<div class="form-group"> 
          <label for="bill_date" class="col-md-4 control-label">Bill Date</label> 
          <div class="col-md-8"> 
           <input type="text" name="bill_date" value="<?php echo ($this->input->post('bill_date') ? $this->input->post('bill_date') : $expense['bill_date']); ?>" class="form-control-static datepicker" id="bill_date" required> 
          </div> 
           </div>
		  <div class="form-group"> 
          <label for="remark" class="col-md-4 control-label">Remark</label> 
          <div class="col-md-8"> 
           <input type="text" name="remark" value="<?php echo ($this->input->post('remark') ? $this->input->post('remark') : $expense['remark']); ?>" class="form-control" id="remark" /> 
          </div> 
           </div> 
   
   </div>
</div>
<div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success"><?php if(empty($expense['id'])){?>Save<?php }else{?>Update<?php } ?></button>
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