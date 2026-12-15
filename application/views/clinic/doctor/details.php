<a  href="<?php echo site_url('clinic/doctor/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Doctor'); ?></h5>
<!--Data display of doctor with id--> 
<?php
	$c = $doctor;
?> 
<table class="table table-striped table-bordered">         
		<tr><td>Branch</td><td><?php
		   $this->CI =& get_instance();
		   $this->CI->load->database();	
		   $this->CI->load->model('Branch_model');
		   $dataArr = $this->CI->Branch_model->get_branch($c['branch_id']);
		   echo $dataArr['name'];?>
		</td></tr>

        <tr><td>Profile Photo</td><td><?php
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
		</td></tr>

		<tr><td>Name</td><td><?php echo $c['name']; ?></td></tr>

		<tr><td>Email</td><td><?php echo $c['email']; ?></td></tr>

		<tr><td>Address</td><td><?php echo $c['address']; ?></td></tr>

		<tr><td>Phone</td><td><?php echo $c['phone']; ?></td></tr>

		<tr><td>Department</td>
		  <td><?php
		   $this->CI->load->model('Department_model');
		   $deptDataArr = $this->CI->Department_model->get_department($c['department']);
		   echo $deptDataArr['name'];?>
		   </td>
		</tr>

		<tr><td>Status</td><td><?php echo ucfirst($c['status']); ?></td></tr>

		<tr><td>Created At</td><td><?php echo date("d-m-Y h:i A", strtotime($c['created_at'])); ?></td></tr>

</table>
<!--End of Data display of doctor with id//--> 