<div class="padding_10">
		   <a href="<?php echo site_url('clinic/doctor/index'); ?>" class="btn btn-success float_right">Refresh</a>	
	</div>
	<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Doctor'); ?></h5>
<!--Action-->
<div> 
	<!--div class="float_left padding_10">
		<a href="<?php echo site_url('clinic/doctor/save'); ?>"
			class="btn btn-success">Add</a>
	</div-->
	<?php echo form_open_multipart('clinic/doctor/search/',array("class"=>"form-horizontal")); ?>
	<?php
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
				 <option value="<?=$dataArrBracnh[$i]['id']?>" <?php if($branch_id==$dataArrBracnh[$i]['id']){ echo "selected";} ?>><?=$dataArrBracnh[$i]['name']?></option> 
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
<!--Data display of doctor-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	<th>#</th> 
	<th>Branch</th>
	<th>Photo</th>
	<th>Name</th>
	<th>Email/Username</th>
	<th>OPD Fee</th>
	<th>Phone</th>
	<th>Department</th>
	<th>Status</th>
	<th>Created At</th>
	<th>Actions</th>
    </tr>
</thead>
<tbody>		
	<?php $sr= 1;
	  foreach($doctor as $c){ ?>
    <tr>
    <td><?php echo $sr; ?>
	<td><?php
	   $this->CI->load->model('Branch_model');
	   $dataArr = $this->CI->Branch_model->get_branch($c['branch_id']);
	   echo $dataArr['name'];?>
   </td>
   <td><?php
	if(is_file(APPPATH.'../public/'.$c['img_url'])&&file_exists(APPPATH.'../public/'.$c['img_url']))
	{
	?>
	<img src="<?php echo base_url().'public/'.$c['img_url']?>" class="picture_50x50">
	<?php
	}
	else
	{
	?>
	<img src="<?php echo base_url()?>public/uploads/no_image.jpg" class="picture_50x50">
	<?php		
	}
	?>	
	</td>
	<td><?php echo $c['name']; ?></td>
	<td><?php echo $c['email']; ?></td>
	<td><?php echo $c['opd_fee'] ? "Rs.".$c['opd_fee'] : ""; ?></td>
	<td><?php echo $c['phone']; ?></td>
	<td><?php
	   $this->CI->load->model('Department_model');
	   $deptDataArr = $this->CI->Department_model->get_department($c['department']);
	   echo $deptDataArr['name'];?>
	</td>	
	<td><span class="btn <?php if($c['status']=='active') echo 'btn-success'; else echo 'btn-danger'; ?>"><?php echo ucfirst($c['status']); ?></span></td>
	<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at'])); ?></td>
		<td>
            <a href="<?php echo site_url('clinic/doctor/details/'.$c['id']); ?>"  class="action-icon"> <i class="zmdi zmdi-eye"></i></a>
            <!--a href="<?php echo site_url('clinic/doctor/save/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a-->
            <!--a href="<?php echo site_url('clinic/doctor/password/'.$c['id']); ?>"  class="action-icon"><i class="fa fa-key"></i></a-->
		</td>
    </tr>
	<?php $sr++; } ?>
</thead>	
</table>
<!--End of Data display of doctor//--> 

