<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Diagnosis'); ?></h5>
<!--Action-->
<div class="float_left padding_10">
	<a href="<?php echo site_url('admin/diagnosis/save'); ?>" class="btn btn-success">Add</a>
</div>
<!--End of Action//--> 
<div class="float_right padding_10">
<select name="status" id="status" class="form-select form-control w-100">
    <option value="">Select Status</option>
    <option value="active" <?php if($status == 'active'){ echo 'selected';} ?>
>Active</option>
    <option value="inactive" <?php if($status == 'inactive'){ echo 'selected';} ?>>Inactive</option>
</select>
</div>
 <div style="clear:both;"></div>     
<!--Data display of diagnosis-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	    <th>#</th>
		<th>Name</th>
		<th>Status</th>
		<th>Type</th>
     	<th>Actions</th>
    </tr>
</thead>
<tbody>		
	<?php  $sr=1; 
	 foreach($diagnosis as $c){ ?>
    <tr>
		<td><?php echo $sr; ?> </td>
		<td><?php echo $c['name']; ?></td>
		<td><?php echo ucfirst($c['status']); ?></td>
		<td><?php echo ucfirst($c['type']); ?></td>

     	<td>
            <a href="<?php echo site_url('admin/diagnosis/save/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>
			<?php /*<a id="diagnosis_del" href="<?php echo site_url('admin/diagnosis/remove/'.$c['id']); ?>" data-toggle="modal" class="action-icon"> <i class="zmdi zmdi-delete"></i></a>*/ ?>
        </td>
    </tr>
	<?php $sr++; } ?>
</tbody>	
</table>
<!--End of Data display of diagnosis//--> 

<!--No data-->
<?php
	if(count($diagnosis)==0){
?>
 <div align="center"><h3>Data is not exists</h3></div>
<?php
}
?>
<!--End of No data//-->
<script>
$(document).ready(function() {
	$('#diagnosis_del').click(function() {
		var href = $('#diagnosis_del').attr('href');
		 $('#dataConfirmOK').attr('href', href);
		 $('#dataConfirmModal').modal({show:true});
		return false;
	});
	
	$(document).delegate('#status', "change", function() {
        var status = $(this).val();
        if(status !=''){
            window.location.href = "<?php echo site_url(); ?>/admin/diagnosis/index/"+status;
        }
        
    });
    
});
</script>
<!-- Modal DELETE CONFIRM START -->
<div id="dataConfirmModal" class="modal fade">
	<div class="modal-dialog modal-confirm">
		<div class="modal-content">
			<div class="modal-header flex-column">
				<div class="icon-box">
					<i class="material-icons"><i class="fa fa-times" aria-hidden="true"></i></i>
				</div>						
				<h4 class="modal-title w-100">Are you sure?</h4>	
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
			</div>
			<div class="modal-body">
				<p>Do you really want to delete this diagnosis?</p>
			</div>
			<div class="modal-footer justify-content-center">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
				<a id="dataConfirmOK" href=""><button type="button" class="btn btn-danger">Confirm</button></a>
			</div>
		</div>
	</div>
</div> 
<!-- Modal END -->
