<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Expense'); ?></h5>
<!--Action-->
<div>
	<div class="float_left padding_10">
		<a href="<?php echo site_url('clinic/expense/save'); ?>"
			class="btn btn-success">Add</a>
	</div>
</div>
<!--End of Action//--> 
    <div style="clear:both;"></div>  
<!--Data display of expense-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	    <th>#</th>
		<th>Branch</th>
		<th>Category</th>
		<th>Sub Category</th>
		<th>Title <small>(Item Name)</small></th>
		<th>Amount</th>
		<th>Bill Number</th>
		<th>Bill Date</th>
		<th>Remark</th>
		<th>Added By</th>
		<th>Actions</th>
    </tr>
</thead>
<tbody>		
	<?php $sr=1;
	   foreach($expense as $c){ ?>
    <tr>
	    <td><?php echo $sr; ?> </td>
		<td><?php echo $c['branch_name']; ?></td>
		<td><?php echo $c['category_name']; ?></td>
		<td><?php echo $c['sub_category_name'] ? $c['sub_category_name'] : 'N\A'; ?></td>
		<td><?php echo $c['title']; ?></td>
		<td><?php echo $c['amount']; ?></td>
		<td><?php echo $c['bill_number']; ?></td>
		<td><?php echo $c['bill_date']; ?></td>
		<td><?php echo $c['remark']; ?></td>
		<td>
		 <?php 
		 $this->CI->load->model('Users_model'); 
		 $categoryArr = $this->CI->Users_model->get_users($c['added_by']); 
		 echo $categoryArr['name']; ?>
		 </td>
		<td>
            <a href="<?php echo site_url('clinic/expense/details/'.$c['id']); ?>"  class="action-icon"> <i class="zmdi zmdi-eye"></i></a>
            <a href="<?php echo site_url('clinic/expense/save/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>
        </td>
    </tr>
	<?php $sr++; } ?>
</thead>	
</table>
<!--End of Data display of expense//--> 
