<div class="padding_10">
	 <a href="<?php echo site_url('clinic/beds/cleaning'); ?>" class="btn btn-success float_right">Refresh</a>	
</div>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Under Cleaning Beds'); ?></h5>
<!--Data display of room-->       
<table class="table table-striped table-bordered">
    <tr>
	    <th align="left"><input type="checkbox" id="chkAll" /></th>
		<th>Branch</th>
		<th>Room Type</th>
		<th>Room Number</th>
		<th>Bed Number</th>	
		<th>Status</th>
    </tr>
	<?php  $sr=1;
	    array_multisort(array_column($beds, 'available'), SORT_DESC, array_column($beds, 'room_id'), SORT_DESC,  $beds);	    	
	    foreach($beds as $c){ ?>
    <tr> 
	    <td><input type="checkbox" name="bed_status_change" value="<?php echo $c['id']; ?>" /> </td>
		<td><?php echo $c['branch_name']; ?> </td> 
	    <td><?php echo ucfirst($c['room_type']); ?></td>
		 <td><?php echo $c['room_number']; ?> </td>
		<td><?php echo ucfirst($c['bed_number']); ?></td>
		<td><span class="btn <?php if($c['available']=='yes') echo 'btn-success'; else echo 'btn-danger'; ?>"><?php echo ucfirst($c['available']); ?><span></td>	
    </tr>
	<?php $sr++; } ?>
	<tr>
	
	<td>
	<button type="button" class="btn btn-outline-warning mb-2 mr-2" id="<?=$c['id'];?>" data-toggle="modal" onClick="AllCleaningBedsConfirm()"><i class="fa fa-arrow-circle-right"></i></i></button>
	</td>
	
	</tr>
</table>
<!--End of Data display of room//--> 

<!--No data-->
<?php
	if(count($beds)==0){
?>
 <div align="center"><h3>Data is not exists</h3></div>
<?php
	}
?>
<!--End of No data//-->

<!--Pagination-->
<?php
	echo $link;
?>
<!--End of Pagination//-->
<?php include('confirm_all_cleaning_beds_modal.php'); ?>
<script>
$('.select_search').select2();

$("#chkAll").click(function () { 
	$("input[name='bed_status_change']").prop("checked", this.checked);
});
</script>

