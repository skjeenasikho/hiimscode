<a  href="<?php echo site_url('admin/services/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Service'); ?></h5>
<!--Data display of service with id--> 
<?php
	$c = $services;
?> 
    <table class="table table-striped table-bordered">         
         <tr><td>Branch</td><td><?php
	      $this->CI->load->model('Branch_model');
	      $dataArr = $this->CI->Branch_model->get_branch($c['branch_id']);
	      echo $dataArr['name'];?>
		</td></tr>
		<tr><td>Name</td><td><?php echo $c['name']; ?></td></tr>
		<tr><td>Prodcode</td><td><?php echo $c['prodcode']; ?></td></tr>
		<tr><td>Category</td><td><?php echo $c['category']; ?></td></tr>
		<tr><td>Price</td><td><?php echo $c['price']; ?></td></tr>
		<tr><td>Hsn Code</td><td><?php echo $c['hsn_code']; ?></td></tr>
		<tr><td>Gst Rate</td><td><?php echo $c['gst_rate']; ?></td></tr>
		<tr><td>S Tax</td><td><?php echo $c['s_tax']; ?></td></tr>
		<tr><td>C Tax</td><td><?php echo $c['c_tax']; ?></td></tr>
		<tr><td>Cess Tax</td><td><?php echo $c['cess_tax']; ?></td></tr>
		<tr><td>Duration</td><td><?php echo $c['duration']; ?></td></tr>
		<tr><td>barcode Applicable</td><td><?php echo $c['barcode_applicable']; ?></td></tr>
		<tr><td>Is Active</td><td><?php echo $c['is_active']; ?></td></tr>
	    <tr><td>Is Mapped</td><td><?php echo $c['is_product_mapped']; ?></td></tr>
		<tr><td>Created Date</td><td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?></td></tr>
	</table>
 
<!--End of Data display of services stock//--> 