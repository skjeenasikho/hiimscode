<?php
$branchId=$this->session->userdata('login_branch');

$this->CI->load->model('Configuration_model');
$configArr = $this->CI->Configuration_model->get_configuration();
?>

<div class="row" style="padding-bottom:10px;">
	 <div class="col align-self-end">
	 	<a href="<?php echo site_url('admin/orders/pending'); ?>" class="btn btn-success float_right ml-5">Refresh</a>	
	 </div>
</div>
<div class="row">	
	<div class="col-md-4">
	<h5 class="font-20 mb-1"><?php echo str_replace('_',' ','All Pending Orders'); ?></h5>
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
	<th>Order No</th>	
	<th>Patient UHID</th>	
	<th>Customer Name</th>
	<th>Type</th>
	<th>Sell Type</th>
	<th>Payment Mode</th>
	<th>Order Price</th>
	<th>Discount</th>
	<th>Status</th>
	<th>Delivery Status</th>
	<th>Update</th>
	<th>Created At</th>
	<th>Actions</th>
    </tr>
</thead>
<tbody>		
	<?php $sr= 1;
	  foreach($order as $c){ ?>
    <tr>
    <td><?php echo $sr; ?>
	<?php  if($branchId==0){ ?>
	<td><?php echo $c['branch_name']; ?></td>
	<?php } ?>
    <td><?php echo $c['id']; ?></td>
	<td><?php echo $c['patient_uhid']; ?></td>
	<td><?php echo $c['customer_name']; ?></td>
	<td><?php echo ucfirst($c['order_type']); ?></td>
	<td><?php echo ucfirst($c['sell_type']); ?></td>
	<td><?php echo ucfirst($c['payment_mode']); ?></td>
	<td><?php echo ucfirst($c['order_price']); ?></td>
	<td><?php echo ucfirst($c['discount']); ?></td>
    <td><span class="btn <?php if($c['status']=='1') echo 'btn-success'; else echo 'btn-warning'; ?>"><?php echo $c['status']==1 ? 'Success' : 'Pending'; ?></span>
	<?php if($c['delivery_status']!='RTO'){
		     if($c['delivery_status']!='cancelled'){
		          if($c['discount']>0 && $c['order_type']!='retail' && empty($c['discount_approved_by'])){
			        echo "Discount Approval";	 
			       }else{
					if( !in_array(_allSession('group_id'), [VIEWGROUP])){
	                	 if($c['status']!='1') { echo '<br><a href="'.site_url('admin/orders/push_order/'.$c['id']).'"target="blannk">Push Again</a>'; }
					}
			      }
		    }
	      }
		  ?>
	</td>	
	<td> <span class="<?php if($c['delivery_status']=='RTO' || $c['delivery_status']=='cancelled') echo 'text-danger'; ?>"><?php echo ucwords($c['delivery_status']); ?></span>  </td>
	<td><?php if($c['update_order_id']){ if($c['update_status']==1) echo "Success"; else echo "Failed"; } ?></td>
	<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at'])); ?></td>
		<td>
         	<a href="<?php echo site_url('admin/orders/details/'.$c['id']); ?>"  class="action-icon" target="blank" title="View"> <i class="zmdi zmdi-eye"></i></a>
			<?php  if($c['delivery_status']!='cancelled'){  ?>
			<a href="<?php echo site_url('admin/orders/invoice/'.$c['id']); ?>" target="blank" class="action-icon" title="Print Invoice"> <i class="zmdi zmdi-print"></i></a>
			<?php } ?>
	   </td>
    </tr>
	<?php $sr++; } ?>	
</table>
<!--End of Data display of order//--> 
<!--JQuery-->
<script>
	$( ".datepicker" ).datepicker({
		dateFormat: "yy-mm-dd", 
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(startDate, inst) 
		 { 
		 $("#toDateMain").show();
		 $('#toDateMain1').hide();
		 var newDate = new Date(startDate);
		 //newDate.setMonth(newDate.getMonth() - 1);
		 var formattedDate =  newDate.getFullYear()+ "-" + newDate.getMonth() + "-" + newDate.getDate();
		 $("#to_date").html(formattedDate);
	    }
	});
</script> 

