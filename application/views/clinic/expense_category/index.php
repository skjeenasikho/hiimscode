<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Expense_category'); ?></h5>
<!--Action-->
<div>
	<div class="float_left padding_10">
		<a href="<?php echo site_url('clinic/expense_category/save'); ?>"
			class="btn btn-success">Add</a>
	</div>
</div>
<!--End of Action//--> 
   <div style="clear:both;"></div>  
<!--Data display of expense_category-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	     <th>#</th>
		<th>Category</th>
		<th>Description</th>
        <th>Parent</th>		
		<th>Actions</th>
    </tr>
</thead>
<tbody>		
	<?php $sr=1;
       $this->load->model('Expense_category_model'); 	
	   foreach($expense_category as $c){ ?>
    <tr>
	    <td><?php echo $sr; ?> </td>
		<td><?php echo $c['category']; ?></td>
		<td><?php echo $c['description']; ?></td>	
		<td><?php
         $parentCat=$this->Expense_category_model->get_expense_category($c['parent_category']); 
		 if(!empty($parentCat)) { echo $parentCat['category']; }else{ echo "N\A"; }
		?>
		</td>
		<td>
            <a href="<?php echo site_url('clinic/expense_category/details/'.$c['id']); ?>"  class="action-icon"> <i class="zmdi zmdi-eye"></i></a>
            <a href="<?php echo site_url('clinic/expense_category/save/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>
        </td>		
    </tr>
	<?php $sr++; } ?>
</thead>	
</table>
<!--End of Data display of expense_category//--> 