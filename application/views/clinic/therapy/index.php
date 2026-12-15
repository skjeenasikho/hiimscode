<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Therapy'); ?></h5>
<!--Action-->
<div>
	<div class="float_left padding_10">
		<a href="<?php echo site_url('clinic/therapy/save'); ?>"
			class="btn btn-success">Add</a>
	</div>
	<?php echo form_open_multipart('clinic/therapy/search/',array("class"=>"form-horizontal")); ?>
	<?php
	  $UserGroupID=$this->session->userdata('group_id');
	  $branchId=$this->session->userdata('login_branch'); 
	  if($branchId==0){
    ?>
	<div class="float_right padding_10">
	<?php
		   $this->CI->load->model('Branch_model');
		   $dataArrBracnh = $this->CI->Branch_model->get_clinic_access_branch_list();
		   //print_r($dataArrBracnh);
		?>
		 <select name="branch_id"  id="search_branch_id"  class="form-control"> 
				<option value="">--Select Branch--</option> 
				<?php 
				 for($i=0;$i<count($dataArrBracnh);$i++) 
				 {  
				?> 
				 <option value="<?=$dataArrBracnh[$i]['id']?>" <?php if($this->input->post('branch_id')==$dataArrBracnh[$i]['id']){ echo "selected";} ?>><?=$dataArrBracnh[$i]['name']?></option> 
				<?php 
				 } 
				?> 
			  </select>
	 </div>
	 <?php }else{ ?>
	       <input name="branch_id" id="search_branch_id" type="hidden" value="<?php echo $branchId;?>">
	       <?php } ?>
		<?php echo form_close(); ?>   
</div>
<!--End of Action//--> 
    <div style="clear:both;"></div>    
<!--Data display of therapy-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
		<th>Branch</th>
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
	<?php  
	 $this->CI->load->model('Branch_model');
	 foreach($therapy as $c){ 
	?>
    <tr>
		<td>
		<?php
		   $dataArr = $this->CI->Branch_model->get_branch($c['branch_id']);
		   echo $dataArr['name'];?>
		 </td>
		<td><?php echo $c['medicine_name']; ?></td>
		<td>₹ <?php echo $c['price']; ?></td>
		<td><?php echo $c['product_code']; ?></td>
		<td><?php echo $c['hsn_code']; ?></td>
		<td><?php echo ucfirst($c['category']); ?></td>
		<td><?php echo ucfirst($c['status']); ?></td>
		<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at'])); ?></td>
		<td>
            <a href="<?php echo site_url('clinic/therapy/details/'.$c['id']); ?>"  class="action-icon"> <i class="zmdi zmdi-eye"></i></a>
            <?php if($UserGroupID==1){ ?>
            <a href="<?php echo site_url('clinic/therapy/save/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>
            <?php } ?>
        </td>
    </tr>
	<?php } ?>
</thead>	
</table>
<!--End of Data display of therapy//--> 

