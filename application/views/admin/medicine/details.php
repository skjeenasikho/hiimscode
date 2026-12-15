<a  href="<?php echo site_url('admin/medicine/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Medicine'); ?></h5>
<!--Data display of medicine with id--> 
<?php
	$c = $medicine;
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
		<tr><td>Quantity</td><td><?php echo $c['quantity']; ?></td></tr>
		<tr><td>Remaining Quantity</td><td><?php echo $c['remaining_quantity']; ?></td></tr>
		<tr><td>HSN Code</td><td><?php echo $c['hsn_code']; ?></td></tr>
		<tr><td>GST Rate</td><td><?php echo $c['gst_rate']; ?></td></tr>
		<tr><td>Barcode Applicable	</td><td><?php echo $c['barcode_applicable']; ?></td></tr>
		<tr><td>Is Active</td><td><?php echo $c['is_active']; ?></td></tr>
		<tr><td>Created Date</td><td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?></td></tr>
	</table>

<!--Data display of medicine Stock-->   
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Medicine Stock Details'); ?></h5>    
<table class="table table-striped table-bordered">
    <tr>
	    <th>#</th>		
		<th>Quantity</th>
		<th>Price</th>
		<th>Added Date</th>
    </tr>
	<?php  $sr=1;
	    $this->CI->load->model('Medicine_model');
		$stockDataArr = $this->CI->Medicine_model->get_medicine_stock($c['id']);
	    foreach($stockDataArr as $c){ ?>
    <tr>
	    <td><?php echo $sr; ?> </td>		
		<td><?php echo $c['quantity']; ?></td>
		<td><?php echo $c['price']; ?></td>
		<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?></td>
    </tr>
	<?php $sr++; } ?>
</table>
<?php
	if(count($stockDataArr)==0){
?>
 <div align="center"><h3>Data is not exists</h3></div>
<?php
	}
?>
<!--End of Data display of medicine stock//--> 