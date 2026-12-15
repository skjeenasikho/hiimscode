<a href="<?php echo site_url('admin/expense/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_', ' ', 'Expense'); ?></h5>
<!--Data display of expense with id-->
<?php
$c = $expense;
?>
<table class="table table-striped table-bordered">
	<?php if (getBranch() == 0) { ?>
		<tr>
			<th width="30%">Branch</th>
			<td width="70%"><?php
							$this->CI = &get_instance();
							$this->CI->load->database();
							$this->CI->load->model('Branch_model');
							$dataArr = $this->CI->Branch_model->get_branch($c['branch_id']);
							echo $dataArr['name']; ?>
			</td>
		</tr>
	<?php } ?>

	<?php /* <tr><td>Category</td><td>
    <?php 
	 $this->CI->load->model('Expense_category_model'); 
	 $categoryArr = $this->CI->Expense_category_model->get_expense_category($c['category']); 
	 echo $categoryArr['category']; ?>
   </td></tr> */ ?>

	<tr>
		<th width="30%">Expense Type</th>
		<td width="70%"><?php echo $c['title']; ?></td>
	</tr>

	<tr>
		<th width="30%">Category</th>
		<td width="70%"><?php echo $c['category']; ?></td>
	</tr>

	<tr>
		<th width="30%">Amount</th>
		<td width="70%"><?php echo $c['amount']; ?></td>
	</tr>

	<?php /* <tr>
		<td width="30%">Bill Number</td>
		<td width="70%"><?php echo $c['bill_number']; ?></td>
	</tr> */ ?>

	<tr>
		<th width="30%">Bill Date</th>
		<td width="70%"><?php echo $c['bill_date']; ?></td>
	</tr>

	<tr>
		<th width="30%">Remark</th>
		<td width="70%"><?php echo $c['remark']; ?></td>
	</tr>

	<tr>
		<th width="30%">Added By</th>
		<td width="70%">
			<?php
			$this->CI->load->model('Users_model');
			$categoryArr = $this->CI->Users_model->get_users($c['added_by']);
			echo $categoryArr['name']; ?>
		</td>
	</tr>

	<th>Document Image</th>
	<td>
		<?php if ($c['file']['file_name']) {
			if ($c['file']['is_aws'] == 'yes') {
				$path = awsBucketUrl . 'expense/';
			} else {
				$path = base_url("public/uploads/expense/");
			}
			echo '<a target="_blank" href="' . $path . $c['file']['file_name'] . '" class="action-icon" title="View"><i class="zmdi zmdi-eye"></i></a>';
		} else {
			echo "Not Added";
		} ?>
	</td>


</table>
<!--End of Data display of expense with id//-->