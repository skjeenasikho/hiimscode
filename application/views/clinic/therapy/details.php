<a  href="<?php echo site_url('clinic/therapy/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Therapy'); ?></h5>
<!--Data display of company with id--> 
<?php
	$c = $therapy;
?> 
<table class="table table-striped table-bordered">         
<tr><td>Branch</td><td>
<?php
	   $this->CI->load->model('Branch_model');
	   $dataArr = $this->CI->Branch_model->get_branch($c['branch_id']);
	   echo $dataArr['name'];?>
</td></tr>

<tr><td>Medicine Name</td><td><?php echo $c['medicine_name']; ?></td></tr>

<tr><td>Price</td><td><?php echo $c['price']; ?></td></tr>

<tr><td>Product Code</td><td><?php echo $c['product_code']; ?></td></tr>

<tr><td>HSN Code</td><td><?php echo $c['hsn_code']; ?></td></tr>

<tr><td>Category</td><td><?php echo $c['category']; ?></td></tr>

<tr><td>Status</td><td><?php echo $c['status']; ?></td></tr>

<tr><td>Create At</td><td><?php echo date("d-m-Y h:i A", strtotime($c['created_at'])); ?></td></tr>

</table>
<!--End of Data display of package with id//--> 