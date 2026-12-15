<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Services'); ?></h5>
 <?php
	$branchId=$this->session->userdata('login_branch');
	if($branchId==0){
	?>
	<?php echo form_open_multipart('admin/services/search/',array("class"=>"form-horizontal")); ?>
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
				 <option value="<?=$dataArrBracnh[$i]['id']?>" <?php if($this->input->post('branch_id')==$dataArrBracnh[$i]['id']){ echo "selected";} ?>><?=$dataArrBracnh[$i]['name']?></option>
				<?php
				 }
				?>
			  </select>
      </div>
<div class="float_left">
        <ul class="left-side-navbar d-flex align-items-center mt-2 mb-2">
        	<li>
        		<label  class="label-7" style="margin-left: 30px;">Export</label>
        		<select name="export_expence_data" id="exportExpenceData" class="form-control-static to_datepicker input-d" style="margin-left: 10px; height: 30px;" required>
        			<option value="">-- Export --</option>
        			<option value="Pdf">Pdf</option>
        			<option value="CSV">CSV</option>
        		</select>
        	</li>
        	<li>
        	<button type="submit" class="mr-0 btn btn-sm btn-success float_left mt-3 ml-3" style="margin-top: -3px !important;">Search</button>
        	</li>

        </ul>
	  </div>
	 <?php echo form_close(); ?>
	<?php } ?>
	 <div style="clear:both;"></div>
<!--Action-->
<!-- <div>
	<div class="float_left padding_10">
		<i class="fa fa-download"></i> Export <select name="xeport_type" class="select"
		    onChange="window.open('<?php echo site_url('admin/services/export'); ?>/'+this.value, '_blank')">
			<option>Select..</option>
			<option>Pdf</option>
			<option>CSV</option>
		</select>
	</div>

</div> -->
<!--End of Action//-->
   <div style="clear:both;"></div>
<!--Data display of services-->
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	    <th>#</th>
		<th>Branch</th>
		<th>Name</th>
		<th>Product ID</th>
		<th>Prodcode</th>
		<th>Category</th>
		<th>Price</th>
		<th>Hsn Code</th>
		<th>Duration</th>
		<th>Is Active</th>
		<th>Is Mapped</th>
		<th>Created Date</th>
		<th>Actions</th>
    </tr>
</thead>
<tbody>
	<?php  $sr=1;
	    foreach($services as $c){ ?>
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
		<td><?php echo $c['product_id']; ?></td>
		<td><?php echo $c['prodcode']; ?></td>
		<td><?php echo $c['category']; ?></td>
		<td><?php echo $c['price']; ?></td>
		<td><?php echo $c['hsn_code']; ?></td>
		<td><?php echo $c['duration']; ?></td>
		<td><?php echo $c['is_active']; ?></td>
		<td><?php echo $c['is_product_mapped']; ?></td>
		<td><?php echo date("d-m-Y", strtotime($c['created_at']));  ?></td>
		<td>
            <!--a href="<?php //echo site_url('admin/services/add_stock/'.$c['id']); ?>" class="action-icon" title="Add Stock"> <i class="fa fa-plus-circle"></i></a-->
			<a href="<?php echo site_url('admin/services/details/'.$c['id']); ?>"  class="action-icon" title="View"> <i class="zmdi zmdi-eye"></i></a>
            <!--a href="<?php //echo site_url('admin/services/save/'.$c['id']); ?>" class="action-icon" title="Edit"> <i class="zmdi zmdi-edit"></i></a-->
        </td>
    </tr>
	<?php $sr++; } ?>
</tbody>
</table>
<!--End of Data display of services//-->
<script>
$('.select_search').select2();

$('#search_branch_id').on('select2:select', function (e) {
    this.form.submit();
});
</script>
