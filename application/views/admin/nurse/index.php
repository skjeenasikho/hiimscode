<div class="padding_10">
		   <a href="<?php echo site_url('admin/nurse/index'); ?>" class="btn btn-success float_right">Refresh</a>	
	</div>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Nurse'); ?></h5>
<!--Action-->
<?php  $userId=$this->session->userdata['id']; ?>
<div>
	<?php if (in_array($userId, [509, 111])){ ?>
	<div class="float_left padding_10">
		<a href="<?php echo site_url('admin/nurse/save'); ?>"
			class="btn btn-success">Add</a>
	</div>
	<div class="float_left padding_10">
		<i class="fa fa-download"></i> Export <select name="xeport_type" class="select"
			onChange="window.location='<?php echo site_url('admin/nurse/export'); ?>/'+this.value">
			<option>Select..</option>
			<option>Pdf</option>
			<option>CSV</option>
		</select>
	</div>
	<?php } ?>
	<?php echo form_open_multipart('admin/nurse/search/',array("class"=>"form-horizontal")); ?>
	<?php
	  $branchId=$this->session->userdata('login_branch'); 
	  if($branchId==0){
    ?>
	<div class="float_right padding_10">
	<?php
		   $this->CI->load->model('Branch_model');
		   $dataArrBracnh = $this->CI->Branch_model->get_all_branch();
		   //print_r($dataArrBracnh);
		?>
		 <select name="branch_id"  id="search_branch_id"  class="form-control select_search"> 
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
	     <input name="branch_id" type="hidden" value="<?php echo $branchId;?>">
	     <?php } ?>
	<?php echo form_close(); ?>
</div>
<!--End of Action//--> 
     <div style="clear:both;"></div>  
<!--Data display of nurse-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	    <th>#</th>
		<th>Branch</th>
		<th>Img Url</th>
		<th>Name</th>
		<th>Email</th>
		<th>Address</th>
		<th>Phone</th>
		<th>Emp ID</th>
		<th>Status</th>
		<th>Actions</th>
    </tr>
</thead>
<tbody>		
	<?php $sr=1;
	    foreach($nurse as $c){ ?>
    <tr>
	    <td><?php echo $sr; ?></td>
		<td><?php
		   $this->CI =& get_instance();
		   $this->CI->load->database();	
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
		<td><?php echo $c['address']; ?></td>
		<td><?php echo $c['phone']; ?></td>
		<td><?php echo $c['emp_id']; ?></td>
		<td><span class="btn <?php if($c['status']=='active') echo 'btn-success'; else echo 'btn-danger'; ?>"><?php echo ucfirst($c['status']); ?></span></td>	
		<td>
            <a href="<?php echo site_url('admin/nurse/details/'.$c['id']); ?>"  class="action-icon"> <i class="zmdi zmdi-eye"></i></a>
			<?php if (in_array($userId, [509, 111])){ ?>
				<a href="<?php echo site_url('admin/nurse/save/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>
				<a href="<?php echo site_url('admin/nurse/password/'.$c['id']); ?>"  class="action-icon"><i class="fa fa-key"></i></a>
			<?php } ?>
        </td>
    </tr>
	<?php $sr++; } ?>
</thead>		
</table>
<!--End of Data display of nurse//--> 
<script>
$('.select_search').select2();

$('#search_branch_id').on('select2:select', function (e) {
    this.form.submit();
});
</script>
