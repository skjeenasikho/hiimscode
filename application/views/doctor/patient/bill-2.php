<a  href="<?php echo site_url('doctor/patient/details/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<div class="padding_10 float_right">
<button type="button" class="btn btn-info" id="show_hidden_form">Add/Update Bill</button>
</div>
<div class="clearfix"></div>
<div class="padding_10">
<?php
   $this->CI->load->model('Registration_model');
   $patientArr = $this->CI->Registration_model->get_patient_registration($patient['patient_id']);
   ?>
<span><b>Patient:</b> <?php echo $patientArr['patient'].'('.$patientArr['contact_number'].')'; ?>  <b>Admit Date:</b> <?php echo date("d-m-Y h:i A", strtotime($patient['created_at'])); ?></span>
</div>
<!--Form to save data-->
<div class="hidden_form" style="display:none;">
<?php echo form_open_multipart('doctor/patient/bill/'.$patient['id'],array("class"=>"form-horizontal")); ?>
<div class="card">
 <div class="card-body">  
 <div class="row">		
  <div class="col-md-6"> 
   <h5 class="font-20 mt-15 mb-1">Bill Details</h5>   
        <div class="form-group"> 
           <label for="payment_category_id" class="col-md-8 control-label">Payment Type</label> 
          <div class="col-md-10"> 
          <?php 
             $this->CI->load->model('Payment_category_model'); 
             $dataArr = $this->CI->Payment_category_model->get_all_parent_payment_category(); 
	      ?> 
          <select name="payment_category_id"  id="payment_category_id"  class="form-control" required> 
            <option value="">--Select--</option> 
            <?php 
             for($i=0;$i<count($dataArr);$i++) 
             {  
            ?> 
            <option value="<?=$dataArr[$i]['id']?>"><?=ucfirst($dataArr[$i]['category'])?></option> 
            <?php 
             } 
            ?> 
          </select> 
         </div> 
           </div>
		    <div class="form-group"> 
           <label for="payment_sub_category_id" class="col-md-8 control-label">Payment Sub</label> 
          <div class="col-md-10"> 
          <select name="payment_sub_category_id"  id="payment_sub_category_id"  class="form-control"> 
            <option value="">--Select--</option> 
          </select> 
         </div> 
           </div>
        <div class="form-group "> 
          <label for="price" class="col-md-8 control-label">Pirce</label> 
          <div class="col-md-10"> 
           <input type="text" name="price" value="" class="form-control" id="paymentCategoryPrice" required> 
          </div> 
           </div>
          <label for="status" class="col-md-8 control-label">Status</label> 
    	<div class="form-group"> 
          <div class="col-md-10"> 
			   <select name="status"  id="payment_status"  class="form-control" required> 
				<option value="">--Select--</option> 
				 <option value="paid">Paid</option> 
				 <option value="unpaid">Unpaid</option> 			
			  </select>
          </div> 
           </div>
		   
       </div>
       <div class="col-md-6"> 
	   <div id="online_payment_section">	   
	    <div class="form-group mt-20"> 
          <label for="payment_mode" class="col-md-8 control-label">Mode of Payment</label> 
          <div class="col-md-10"> 
			   <select name="payment_mode"  id="payment_mode"  class="form-control" required> 
				<option value="">--Select--</option> 
				 <option value="online">Online</option> 
				 <option value="offline">Offline</option> 			
			  </select>
          </div> 
           </div>
	    <div class="form-group"> 
          <label for="transaction_date" class="col-md-8 control-label">Bill Date</label> 
          <div class="col-md-10"> 
           <input type="text" name="transaction_date"  id="transaction_date"  value="" class="form-control-static datepicker" required>
          </div> 
           </div>
		 <div class="form-group"> 
          <label for="transaction_id" class="col-md-8 control-label">Transation/Reciept ID </label> 
          <div class="col-md-10"> 
           <input type="text" name="transaction_id"  id="transaction_id"  value="" class="form-control" required>
          </div> 
           </div>
	</div> 
	   <div class="form-group"> 
          <label for="remark" class="col-md-8 control-label">Remark</label> 
          <div class="col-md-10 mt-1"> 
           <textarea name="remark" class="form-control" id="remark" rows="5"></textarea> 
          </div> 
           </div>
		
		
	</div>
 </div>
</div>
</div>

<div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success">Save</button>
    </div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->	
</div>
<!--Data display of branch-->       
<table class="table table-striped table-bordered">
    <tr>
		<th>Payment Type</th>
		<th>Price</th>
		<th>Mode</th>
		<th>Transation ID</th>
		<th>Bill Date</th>	
		<th>Status</th>
		<th>remark</th>
		<th>Date</th>
    </tr>
	<?php  
	 $this->CI->load->model('Payment_model');
	 $dataBill = $this->CI->Payment_model->get_patient_payment($patient['id']);  
	foreach($dataBill as $c){ ?>
    <tr>
		<td><?php 
		 $roomArr = $this->CI->Payment_category_model->get_payment_category($c['payment_category_id']);
		 echo $roomArr['category']; ?>
	 </td>
		<td><?php echo $c['Price'] ? $c['Price'] : ""; ?></td>
	    <td><?php echo $c['mode'] ? ucfirst($c['mode']) : "N\A"; ?></td>
		<td><?php echo $c['transaction_id'] ? $c['transaction_id'] : "N\A"; ?></td>
		<td><?php echo $c['transaction_date'] ? $c['transaction_date'] : "N\A"; ?></td>		
		<td><span class="btn <?php if($c['status']=='paid') echo 'btn-success'; else echo 'btn-danger'; ?>"><?php echo ucfirst($c['status']); ?></span></td>
		<td><?php echo $c['remark']; ?></td>
		<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?> </td>		
    </tr>
	<?php } ?>
</table>

<!--End of Data display of Bill Details//--> 
		   
<!--No data-->
<?php
	if(count($dataBill)==0){
?>
 <div align="center"><h3>Data is not exists</h3></div>
<?php
	}
?>
<!--End of No data//-->
<!--Paid  invoice listing start//-->
<?php 
	 $this->CI->load->model('Patient_invoices_model');
	 $pdataBill = $this->CI->Patient_invoices_model->get_patient_invoices($appointment['patient_id']); 
	 if(!empty($pdataBill)){ ?>
      <table class="table table-striped table-bordered">
       <tr>
		<th>Amount</th>
		<th>Order Id</th>
		<th>Invoice Id</th>
		<th>Date</th>
		<th>Actions</th>
      </tr>
		<?php 
		 foreach($pdataBill as $key=>$c){ ?>
		 <tr>
		 <td><?php echo $c['amount_with_tax']; ?></td>
		 <td><?php echo $c['payment_id']; ?></td>
		 <td><?php echo $c['company_initials']; ?>-<?php echo $c['year']; ?>-<?php echo $c['month']; ?>-<?php echo $c['serial_no']; ?></td>
		 <td><?php echo $c['created']; ?></td>
		 <td><a href="<?php echo site_url('doctor/invoice/export/'.$c['id']); ?>" target="_blank" class="action-icon"> <i class="zmdi zmdi-eye"></i></a></td>
		 <tr>
		 <?php } ?>
    </table>
	 <?php } ?>
<!--  invoice listing end//-->	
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
	});
</script>