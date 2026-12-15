<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Medicine'); ?></h5>
<!--Action-->
<div>
	<div class="float_left padding_10">
		<!-- <i class="fa fa-download"></i> Export <select name="xeport_type" class="select"
		    onChange="window.open('<?php //echo site_url('admin/medicine/export'); ?>/'+this.value, '_blank')">
			<option>Select..</option>
			<option>Pdf</option>
			<option>CSV</option>
		</select> -->
	</div>

</div>
<!--End of Action//-->
   <div style="clear:both;"></div>
<!--Data display of medicine-->
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	    <th>#</th>
		<th>Branch</th>
		<th>Name</th>
		<th>Prodcode</th>
		<th>Category</th>
		<th>Price</th>
		<th>Quantity</th>
		<th>Remaining</th>
		<th>HSN Code</th>
		<th>GST Rate</th>
		<th>Is Active</th>
		<th>Created Date</th>
		<th>Actions</th>
    </tr>
</thead>
<tbody>
	<?php  $sr=1;
	    foreach($medicine as $c){ ?>
    <tr>
	    <td><?php echo $sr; ?> </td>
		<td><?php
		   $this->CI =& get_instance();
		   $this->CI->load->database();
		   $this->CI->load->model('Branch_model');
		   $dataArr = $this->CI->Branch_model->get_branch($c['branch_id']);
		   echo $dataArr['name'];?>
		</td>
		<td><?php echo $c['name']; ?></td>
		<td><?php echo $c['prodcode']; ?></td>
		<td><?php echo $c['category']; ?></td>
		<td><?php echo $c['price']; ?></td>
		<td><?php echo $c['quantity']; ?></td>
		<td><span class="btn <?php if($c['remaining_quantity']>9) echo 'btn-success'; else echo 'btn-danger'; ?>"><?php echo sprintf("%02d", $c['remaining_quantity']); ?></span></td>
		<td><?php echo $c['hsn_code']; ?></td>
		<td><?php echo $c['gst_rate']; ?></td>
		<td><?php echo $c['is_active']; ?></td>
		<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?></td>
		<td>
            <!--a href="<?php //echo site_url('admin/medicine/add_stock/'.$c['id']); ?>" class="action-icon" title="Add Stock"> <i class="fa fa-plus-circle"></i></a-->
			<a href="<?php echo site_url('admin/medicine/details/'.$c['id']); ?>"  class="action-icon" title="View"> <i class="zmdi zmdi-eye"></i></a>
            <!--a href="<?php //echo site_url('admin/medicine/save/'.$c['id']); ?>" class="action-icon" title="Edit"> <i class="zmdi zmdi-edit"></i></a-->
        </td>
    </tr>
	<?php $sr++; } ?>
</tbody>
</table>
<!--End of Data display of medicine//-->
