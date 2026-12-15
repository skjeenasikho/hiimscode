<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','TPA Therapy'); ?></h5>
<!--Action-->
<div>
	<div class="float_left padding_10">
		<a href="<?php echo site_url('admin/therapy/tpa_save'); ?>"
			class="btn btn-success">Add</a>
	</div>
	<?php echo form_open_multipart('admin/therapy/tpa_search/',array("class"=>"form-horizontal")); ?>
	<?php
	  $branchId=$this->session->userdata('login_branch'); 
	  if($branchId==0){
    ?>
	<div class="float_right padding_10">
	<?php
		//    $this->CI->load->model('Branch_model');
		//    $dataArrBracnh = $this->CI->Branch_model->get_all_branch();
		?>
		  <!-- <select name="branch_id"  id="search_branch_id"  class="form-control select_search"> 
				<option value="">--Select Branch--</option>  -->
				<?php 
				//  for($i=0;$i<count($dataArrBracnh);$i++) 
				//  {  
				?> 
				 <!-- <option value="<? //$dataArrBracnh[$i]['id']?>" <?php //if($this->input->post('branch_id')==$dataArrBracnh[$i]['id']){ echo "selected";} ?>><? //$dataArrBracnh[$i]['name']?></option>  -->
				<?php 
				 //} 
				?> 
			  <!-- </select>  -->
	 </div>
	 <?php }else{ ?>
	      <!-- <input name="branch_id" id="search_branch_id" type="hidden" value="<?php //echo $branchId;?>"> -->
	       <?php } ?>
		<?php echo form_close(); ?>   
</div>
<!--End of Action//--> 
    <div style="clear:both;"></div>    
<!--Data display of therapy-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
		<th>Therapy</th>
		<th>Price</th>
		<th>Product Code</th>
		<th>HSN Code</th>
		<th>Category</th>
		<th>Status</th>
		<th>Created At</th>
		<th>Actions</th>
    </tr>
</thead>
<tbody>		
	<?php foreach($therapy as $c){ 
		if($c['therapy_id'] == 0){
			$medicineName = $c['medicine_name'];
			$productCode = $c['product_code']; 
			$hsnCode = $c['hsn_code'];
		}else{
			$medicineName = $c['medicine_name_therapy'];
			$productCode = $c['product_code_therapy']; 
			$hsnCode = $c['hsn_code_therapy'];
		}
		
		
		?>
    <tr>
		<td><?php 
		
		echo $medicineName; ?></td>
		<td>₹ <?php echo $c['price']; ?></td>
		<td><?php echo $productCode; ?></td>
		<td><?php echo $hsnCode; ?></td>
		<td><?php echo ucfirst($c['category']); ?></td>
		<td><?php echo ucfirst($c['status']); ?></td>
		<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at'])); ?></td>
		<td>
            <a href="<?php echo site_url('admin/therapy/tpa_details/'.$c['id']); ?>"  class="action-icon"> <i class="zmdi zmdi-eye"></i></a>
            <a href="<?php echo site_url('admin/therapy/tpa_save/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>
        </td>
    </tr>
	<?php } ?>
</thead>	
</table>
<!--End of Data display of therapy//--> 
<script>
$('.select_search').select2();
$('#search_branch_id').on('select2:select', function (e) {
    this.form.submit();
});
</script>
