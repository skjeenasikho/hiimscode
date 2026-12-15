<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Medicine_category'); ?></h5>
<!--Action-->
<div>
	<div class="float_left padding_10">
		<a href="<?php echo site_url('clinic/medicine_category/save'); ?>"
			class="btn btn-success">Add</a>
	</div>
</div>
<!--End of Action//--> 
  <div style="clear:both;"></div>     
<!--Data display of medicine_category-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	    <th>#</th>
		<th>Category</th>
        <th>Description</th>
		<th>Actions</th>
    </tr>
</thead>
<tbody>		
	<?php $sr=1; 
	    foreach($medicine_category as $c){ ?>
    <tr>
	   <td><?php echo $sr; ?> </td>
	   <td><?php echo $c['category']; ?></td>
       <td><?php echo $c['description']; ?></td>
	   <td>
            <a href="<?php echo site_url('clinic/medicine_category/details/'.$c['id']); ?>"  class="action-icon"> <i class="zmdi zmdi-eye"></i></a>
            <a href="<?php echo site_url('clinic/medicine_category/save/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>
       </td>
    </tr>
	<?php  $sr++; } ?>
</tbody>	
</table>
<!--End of Data display of medicine_category//--> 

<!--No data-->
<?php
	if(count($medicine_category)==0){
?>
 <div align="center"><h3>Data is not exists</h3></div>
<?php
	}
?>
<!--End of No data//-->

