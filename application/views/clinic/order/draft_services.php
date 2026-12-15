<?php
$branchId=$this->session->userdata('login_branch');
$this->CI->load->model('Configuration_model');
$configArr = $this->CI->Configuration_model->get_configuration();
?>

<div class="row" style="padding-bottom:10px;">
	 <div class="col align-self-end">
	 	<a href="<?php echo site_url('clinic/orders/pending'); ?>" class="btn btn-success float_right ml-5">Refresh</a>	
	 </div>
</div>
<div>
	<div class="float_left padding_10">
		<i class="fa fa-download"></i> Export <select name="xeport_type" class="select"
			onChange="window.open('<?php echo site_url('admin/orders/get_unbilled_service_export'); ?>/'+this.value, '_blank')">
			<option>Select..</option>
			<option>CSV</option>
		</select>
	</div>
</div>
<!--End of Action//--> 
   <div style="clear:both;"></div> 
<div class="row">	
	<div class="col-md-4">
	<h5 class="font-20 mb-1"><?php echo str_replace('_',' ','IPD Draft billing'); ?></h5>
    </div>
</div>	
    <div style="clear:both;"></div>   
<!--Data display of doctor-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	<th>#</th>
    <?php  if($branchId==0){ ?>	
	<th>Branch</th>
	<?php } ?>
	<th>UHID</th>
	<th>Name</th>
	<th>Patient Type</th>
	<th>Advance Amount</th>
	<th>Draft Amount</th>
	<th>Balance Amt</th>


    </tr>
</thead>
<tbody>		
	<?php $sr= 1;
	  foreach($unbilledData as $c){ 
	  $BalanceAmount = $c['advance_amount'] - $c['draft_amount'];
	  ?>
    <tr>
    <td><?php echo $sr; ?>
	<?php  if($branchId==0){ ?>
	<td><?php echo $c['branch_name']; ?></td>
	<?php } ?>
	<td><?php echo $c['uhid']; ?></td>
	<td><?php echo $c['patient_name']; ?></td>
	<td><?php echo $c['patient_type']; ?></td>
	<td><?php echo $c['advance_amount']??0; ?></td>
	<td><?php echo $c['draft_amount']??0; ?></td>
	<td> <?php if ($BalanceAmount < 0) { ?>
        <span class="text-danger"><?php echo $BalanceAmount; ?></span>
    <?php } else { ?>
        <span class="text-success"><?php echo $BalanceAmount; ?></span>
    <?php } ?></td>
    </tr>
	<?php $sr++; } ?>	
</table
<!--End of Data display of order//--> 


