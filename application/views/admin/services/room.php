<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Therapy Room'); ?></h5>
<a href="<?php echo site_url('admin/services/room'); ?>" class="btn btn-success float_right" title="Refresh"> Refresh</a>
<div style="clear:both;"></div>
 <?php
	$branchId=$this->session->userdata('login_branch');
	if($branchId==0){?>
		<?php echo form_open_multipart('admin/services/room',array("class"=>"form-horizontal")); ?>
			<div class="float_right padding_10">
				<?php
					$this->CI->load->model('Branch_model');
					$dataArrBracnh = $this->CI->Branch_model->get_all_branch();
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
       <?php echo form_close(); ?>
		<div class="float_left"><a href='javasript:;' data-url='admin/services/addRoom' data-id='' class="btn btn-success customPopup" title="Add"> ADD</a></div>
	<?php } ?>
<div style="clear:both;"></div>
<!--Data display of services-->
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	    <th>#</th>
		<th>Branch</th>
		<th>Building</th>
		<th>Room No.</th>
		<th>Gender Category</th>
		<th>Status</th>
		<th>Actions</th>
    </tr>
</thead>
<tbody>
	<?php  $sr=1;
	    foreach($services as $c){ ?>
    <tr>
	    <td><?php echo $sr; ?> </td>
		<td><?php echo $c['branch_name']; ?></td>
		<td><?php echo $c['building']; ?></td>
		<td><?php echo $c['room_number']; ?></td>
		<td><?php echo ucfirst($c['gender_category']); ?></td>
		<td><?php echo ucfirst($c['status']); ?></td>
		<td>
         <a href='javascript:;' data-url="admin/services/addRoom" data-id='<?= $c['id'] ?>' class="action-icon customPopup" title="Edit"> <i class="zmdi zmdi-edit"></i></a>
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
