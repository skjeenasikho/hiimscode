<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','History'); ?></h5>
<!--Action-->
<div>
	<div class="float_left padding_10">
		<a href="<?php echo site_url('clinic/history/save'); ?>"
			class="btn btn-success">Add</a>
	</div>
	<div  class="float_right padding_10">
		<ul class="left-side-navbar d-flex align-items-center">
			<li class="hide-phone app-search mr-15">
                <?php echo form_open_multipart('clinic/history/search/',array("class"=>"form-horizontal")); ?>
                    <input name="key" type="text"
				value="<?php echo isset($key)?$key:'';?>" placeholder="Search..."
				class="form-control">
				<button type="submit" class="mr-0">
					<i class="fa fa-search"></i>
				</button>
                <?php echo form_close(); ?>
            </li>
		</ul>
	</div>
</div>
<!--End of Action//--> 
   
<!--Data display of history-->       
<table class="table table-striped table-bordered">
    <tr>
		<th>Branch</th>
		<th>history Name</th>
		<th>Price</th>
		<th>Day</th>
		<th>Remark</th>
		<th>Created At</th>
		<th>Actions</th>
    </tr>
	<?php foreach($history as $c){ ?>
    <tr>
		<td>
		<?php
		   $this->CI->load->model('Branch_model');
		   $dataArr = $this->CI->Branch_model->get_branch($c['branch_id']);
		   echo $dataArr['name'];?>
		 </td>
		<td><?php echo $c['package']; ?></td>
		<td>₹ <?php echo $c['price']; ?></td>
		<td><?php echo $c['day']; ?></td>
		<td><?php echo $c['remark']; ?></td>
		<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at'])); ?></td>
		<td>
            <a href="<?php echo site_url('clinic/history/details/'.$c['id']); ?>"  class="action-icon"> <i class="zmdi zmdi-eye"></i></a>
            <a href="<?php echo site_url('clinic/history/save/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>
        </td>
    </tr>
	<?php } ?>
</table>
<!--End of Data display of package//--> 

<!--No data-->
<?php
	if(count($history)==0){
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
