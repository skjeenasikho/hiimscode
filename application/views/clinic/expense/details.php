<a  href="<?php echo site_url('clinic/expense/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Expense'); ?></h5>
<!--Data display of expense with id--> 
<?php
	$c = $expense;
?> 
<table class="table table-striped table-bordered">         
	<tr><td>Branch</td><td><?php
	   $this->CI =& get_instance();
	   $this->CI->load->database();	
	   $this->CI->load->model('Branch_model');
	   $dataArr = $this->CI->Branch_model->get_branch($c['branch_id']);
	   echo $dataArr['name'];?>
	</td></tr>

   <tr><td>Category</td><td>
    <?php 
	 $this->CI->load->model('Expense_category_model'); 
	 $categoryArr = $this->CI->Expense_category_model->get_expense_category($c['category']); 
	 echo $categoryArr['category']; ?>
   </td></tr>

<tr><td>Title</td><td><?php echo $c['title']; ?></td></tr>

<tr><td>Amount</td><td><?php echo $c['amount']; ?></td></tr>

<tr><td>Bill Number</td><td><?php echo $c['bill_number']; ?></td></tr>

<tr><td>Bill Date</td><td><?php echo $c['bill_date']; ?></td></tr>

<tr><td>Remark</td><td><?php echo $c['remark']; ?></td></tr>

<tr><td>Added By</td><td>
 <?php 
	 $this->CI->load->model('Users_model'); 
	 $categoryArr = $this->CI->Users_model->get_users($c['added_by']); 
	 echo $categoryArr['name']; ?>
	</td></tr>


</table>
<!--End of Data display of expense with id//--> 