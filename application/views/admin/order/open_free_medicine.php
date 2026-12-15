<a  href="<?php echo site_url('admin/orders/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1">Free Retail Sale Order</h5>
<!--Form to save data-->
<?php
$branchId=$this->session->userdata('login_branch');
?>
<?php echo form_open_multipart('admin/orders/open_free_medicine/',array("class"=>"form-horizontal")); ?>
<input type="hidden" name="branch_id" id="branch_id" value="<?php echo $branchId; ?>";
<div class="card">
   <div class="card-body"> 
<table class="table table-striped table-bordered">
    <tr>
		<th>Category</th>
		<th>Add Medicine</th>
		<th>QTY</th>
		<th>Tab/Cap/GM/ML QTY</th>
		<th></th>
	  </tr>
	 <tr class="hidden_form">
	    <td width="30%">
		    <?php 
             $this->CI->load->model('Medicine_model'); 
             $catDataArr = $this->CI->Medicine_model->get_branch_medicine_category($branchId); 
		   ?>
	        <select name="medicine_category" id="free_order_medicine_category" class="form-control select_search" required>
	           <option value="">---- Select ----</option> 
			    <?php  
				 for($i=0;$i<count($catDataArr);$i++) 
				 {  
				?> 
				<option value="<?=$catDataArr[$i]['category']?>"><?=ucfirst($catDataArr[$i]['category'])?></option> 
				<?php 
				 } 
				?> 			   
			</select>	
        </td>
		<td width="30%">
		    <select name="medicine_id" id="free_order_medicine_id" class="form-control select_search" required>
	           <option value="">---- Select ----</option> 
			</select>	
        </td>
		<td>
		    <select name="qty" id="free_order_qty2" class="form-control" required>
			<option value="">---- Select ----</option> 		   
		   </select>
	
        </td> 
		<td>
		    <input type="text" name="qty" id="item_qty" class="form-control" required>	
        </td> 
		<td><a href="#" class="btn btn-success" id="add_free_retail_order_mdicine">Add</a></td>		
    </tr>
</table>
 <div class="container-fluid mt-3 bg-light" id="free_order_medicine"></div>	
<div class="form-group mt-5" id="retail_sale_rewiew" style="display:none;">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success">Review Order</button>
    </div>
</div> 
<?php echo form_close(); ?>
<!--End of Form to save data//-->
<script>
$('#free_order_medicine').on('click', '#customer_order_remove', function () {
  var removeID=$(this).prop('class'); 
  $("#open_free_inner-"+removeID).remove();  
});
$(document).bind("contextmenu",function(e){
    return false;
});
</script>	
			