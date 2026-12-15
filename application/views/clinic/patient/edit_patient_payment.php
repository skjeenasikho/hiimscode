<a href="<?php echo site_url('clinic/patient/bill/'.$pid); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<div class="clearfix"></div>
<!--Form to save data-->
<div>
<?php echo form_open_multipart('clinic/patient/edit_patient_payment/'.$pid.'/'.$patient_payment['id'],array("class"=>"form-horizontal")); ?>
<div class="card mt-3">
 <div class="card-body">  
 <div class="row">		
  <div class="col-md-6"> 
   <h5 class="font-20 mt-15 mb-1">Payment Details</h5>   
        <div class="form-group "> 
          <label for="price" class="col-md-8 control-label">Pirce</label> 
          <div class="col-md-10"> 
           <input type="text" name="price" value="<?php echo $patient_payment['Price']; ?>" class="form-control" id="paymentCategoryPrice" required> 
          </div> 
           </div>
          <div class="form-group"> 
          <label for="remark" class="col-md-8 control-label">Remark</label> 
          <div class="col-md-10 mt-1"> 
           <textarea name="remark" class="form-control" id="remark" rows="5"><?php echo $patient_payment['remark']; ?></textarea> 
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
				 <option value="online" <?php if($patient_payment['mode']=='online') echo 'selected'; ?>>Online</option> 
				 <option value="offline" <?php if($patient_payment['mode']=='offline') echo 'selected'; ?>>Offline</option> 			
			  </select>
          </div> 
           </div>
		   <div class="form-group" id="online_payment_method"> 
          <label for="payment_method" class="col-md-8 control-label">Payment Method</label> 
          <div class="col-md-10"> 
            <select name="payment_method"  id="payment_method"  class="form-control"> 
				<option value="">--Select--</option> 
				<option value="Paytm" <?php if($patient_payment['payment_method']=='Paytm') echo 'selected'; ?>>Paytm</option> 
				<option value="Google Pay" <?php if($patient_payment['payment_method']=='Google Pay') echo 'selected'; ?>>Google Pay</option>
				<option value="Phone Pay" <?php if($patient_payment['payment_method']=='Phone Pay') echo 'selected'; ?>>Phone Pay</option>
				<option value="Netbanking" <?php if($patient_payment['payment_method']=='Netbanking') echo 'selected'; ?>>Netbanking </option>
				<option value="Bank Transfer" <?php if($patient_payment['payment_method']=='Bank Transfer') echo 'selected'; ?>>Bank Transfer</option>
				<option value="Debit cards" <?php if($patient_payment['payment_method']=='Debit cards') echo 'selected'; ?>>Debit cards</option>
				<option value="Credit Cards" <?php if($patient_payment['payment_method']=='Credit Cards') echo 'selected'; ?>>Credit Cards</option>
                <option value="Other" <?php if($patient_payment['payment_method']=='Other') echo 'selected'; ?>>Other</option>				
			  </select>
          </div> 
           </div>
	   <div class="form-group" id="online_trnsation_id"> 
          <label for="transaction_id" class="col-md-8 control-label">Transation/Reciept ID </label> 
          <div class="col-md-10"> 
           <input type="text" name="transaction_id"  id="transaction_id"  value="<?php echo $patient_payment['transaction_id']; ?>" class="form-control">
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
</div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->	
</div>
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