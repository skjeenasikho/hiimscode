<h5 class="font-20 mt-15 mb-1">Profile</h5>
<table class="table table-striped table-bordered">
		<tr><td>Email</td><td><?php echo $users['email'] ?></td></tr>  
        <tr><td> Name</td><td><?php echo $users['name'] ?></td></tr>      
        <tr><td>File Picture</td><td>
		     <?php
				if(is_file(APPPATH.'../public/'.$users['img_url'])&&file_exists(APPPATH.'../public/'.$users['img_url']))
				{
			 ?>
			  <img src="<?php echo base_url().'public/'.$users['img_url']?>" style="width:100px;height:100px;">
			  <?php
				}
				else
				{
			?>
            <img src="<?php echo base_url()?>public/uploads/no_image.jpg" style="width:100px;height:100px;">
            <?php		
				}
			  ?>	
        </td></tr>
        <tr><td>Phone No</td><td><?php echo $users['phone_no'] ?></td></tr>
        <tr><td>Address</td><td><?php echo $users['address'] ?></td></tr>
        <tr><td>Fee</td><td><?php echo $users['opd_fee'] ?></td></tr>
		 <tr><td>Department</td><td><?php 
		 $this->CI->load->model('Department_model');
	     $dataArr = $this->CI->Department_model->get_department($users['department']);
	     echo $dataArr['name'];?>
	    </td></tr>
	    	<tr><td>Bank Name</td><td><?php echo ucfirst($users['bank_name']); ?></td></tr>
		<tr><td>Account Number</td><td><?php echo $users['account_number']; ?></td></tr>
		<tr><td>IFSC Code</td><td><?php echo $users['ifsc_code']; ?></td></tr>
        <tr><td>Status</td><td><?php echo $users['status'] ?></td></tr>
	    </tr>
</table>