<a  href="<?php echo site_url('admin/patient/opd_details/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<div class="padding_10">
<?php
   $this->CI->load->model('Registration_model');
   $patientArr = $this->CI->Registration_model->get_patient_registration($patient['patient_id']);
   ?>
<span><b>Patient:</b> <?php echo $patientArr['patient'].'('.$patientArr['uhid'].')'; ?>  <b>Registeration Date:</b> <?php echo date("d-m-Y h:i A", strtotime($patient['created_at'])); ?></span>
</div>
<div class="clearfix"></div>
<div class="card">
 <div class="card-body">  
     <!--Data display of branch-->       
<table class="table table-striped table-bordered">
    <tr>
		<th>Payment Title</th>
		<th>Price</th>
		<th>Mode</th>
		<th>Transation ID</th>
		<th>Date</th>	
		<th>Status</th>
     	<th>remark</th>
		<th>Date</th>
    </tr>
	<?php  
	 $this->CI->load->model('Payment_model');
	 $dataBill = $this->CI->Payment_model->get_opd_patient_payment($patient['id']);  
	foreach($dataBill as $c){ ?>
    <tr>
		 <td><?php echo $c['title']; ?></td>
		 <td><?php echo $c['Price']; ?></td>
		 <td><?php echo $c['mode'] ? ucfirst($c['mode']) : "N\A"; ?></td>
		 <td><?php echo $c['transaction_id'] ? $c['transaction_id'] : "N\A"; ?></td>
		 <td><?php echo $c['transaction_date']!='0000-00-00' ? $c['transaction_date'] : "N\A"; ?></td>		
		 <td><span class="btn <?php if($c['status']=='paid') echo 'btn-success'; else echo 'btn-danger'; ?>"><?php echo ucfirst($c['status']); ?></span></td>
		 <td><?php echo $c['remark']; ?></td>
		 <td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?> </td>		
    </tr>
	<?php } ?>
</table>
<!--End of Data display of branch//--> 

<?php
$productBill = $this->CI->Patient_invoices_model->get_opd_patient_product_invoices($patient['id']);
?>	 
<!--Paid product invoice listing start//-->
<?php 
	if(!empty($productBill)){ ?>
	<div class="col-md-12 mt-5 pt-1" style="border:2px solid; background:#f1f3fa;"> 
	 <h5>Product Bill Details</h5>
      <table class="table table-striped table-bordered">
       <tr>
	    <th>UHID</th>
		<th>Order ID</th>
		<th>Invoice Id</th>
		<th>Date</th>
		<th>Actions</th>
      </tr>
		<?php  
		 foreach($productBill as $key=>$c){ ?>
		 <tr>
		 <td><?php echo $c['uhid']; ?></td>
		 <td><?php echo $c['order_id']; ?></td>
		<td><?php echo $c['company_initials']; ?>-<?php echo $c['year']; ?>-<?php echo $c['month']; ?>-<?php echo $c['serial_no']; ?></td>
		 <td><?php echo date("d-m-Y h:i A", strtotime($c['created'])); ?></td>
		 <td>		
		 <a href="<?php echo site_url('admin/invoice/view_detail/'.$c['invoice_id']); ?>" target="_blank" class="action-icon" title="Print"> <i class="zmdi zmdi-eye"></i></a>
		 <?php $orderDetail=$this->CI->Order_model->get_order($c['order_id']); 
		  if($orderDetail['delivery_status']=='cancelled'){ echo '<span class="text-danger">'.ucfirst('cancelled').'</span>'; }else{ 
		  ?>
		  <a href="<?php echo site_url('admin/orders/invoice/'.$c['order_id']); ?>" class="action-icon" target="_blank" title="Print"> <i class="zmdi zmdi-print"></i></a>
		  <?php } ?>
		 </td>
		 </tr>
		<?php } ?>
    </table>
	</div>
	 <?php } ?> 
	 
<?php 
$this->CI->load->model('Patient_invoices_model');
$serviceBill = $this->CI->Patient_invoices_model->get_opd_patient_services_invoices($patient['id']); 
?>
<?php 
if(!empty($serviceBill)){ ?>
<div class="col-md-12 mt-5 pt-1" style="border:2px solid; background:#f1f3fa;">
	 <h5>Service Invoice Details</h5>
      <table class="table table-striped table-bordered">
       <tr>
		<th>UHID</th>
		<th>Amount(₹)</th>
		<th>GST Amount(₹)</th>
		<th>Invoice Id</th>
		<th>Order Id</th>
		<th>Date</th>
		<th>Actions</th>
      </tr>
		<?php 
		 foreach($serviceBill as $key=>$c){ ?>
		 <tr>
		 <td><?php echo $c['uhid']; ?> </td>
		 <td><?php echo $c['amount_with_tax']; ?></td>
		 <td><?php echo $c['gst_amount'] ? $c['gst_amount'] : 'N\A'; ?></td>
		 <td><?php echo $c['company_initials']; ?>-<?php echo $c['year']; ?>-<?php echo $c['month']; ?>-<?php echo $c['serial_no']; ?></td>
		 <td><?php echo $c['order_id']; ?></td>
		 <td><?php echo date("d-m-Y h:i A", strtotime($c['created'])); ?></td>
		 <td>
		 <?php if($c['order_status']=='cancelled'){ echo '<span class="text-danger">Cancelled</span>'; }else{ ?> 
		 <a href="<?php echo site_url('admin/orders/invoice/'.$c['order_id']); ?>" target="_blank" class="action-icon"> <i class="zmdi zmdi-print"></i></a>
		 <?php } ?>
		 </td>
		 </tr>
		     <?php if($c['discount_amount']){  ?>
			 <tr><td colspan="5"><h5>Invoice Dicount Details</h5></tr>
			 <tr>
			 <th>Amount(₹)</th>
			 <th>approver_name</th>
			 <th>approver_mobile</th>
			 <th>approver_role</th>
			 <th colspan="2">Remark</th>		
		     </tr>
			 <tr>
			 <td><?php echo $c['discount_amount']; ?></td>
			 <td><?php echo $c['approver_name']; ?></td>
			 <td><?php echo $c['approver_mobile']; ?></td>
			 <td><?php echo $c['approver_role']; ?></td>
			 <td colspan="2"><?php echo $c['remark']; ?></td>
			 </tr>
			 <?php } ?>
		 <?php } ?>
    </table>
 </div>
<?php } ?>
<!--  product invoice listing end//-->	
</div>
</div>


