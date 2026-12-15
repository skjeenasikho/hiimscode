<div class="padding_10 float_right">
<?php if($prebooking['status']!='confirm'){ ?>
<a href="<?php echo site_url('team/prebooking/send_address_sms/'.$prebooking['id']); ?>" onclick="return confirm('Are you sure?')" class="btn btn-info">Send Address</a>
<a href="<?php echo site_url('team/prebooking/active_edit/'.$prebooking['id']); ?>" class="btn btn-success mr-3">Edit</a>	
<?php }else{ echo "<span class='btn-success px-2'>Booking Confirmed</span>"; }?>
</div>
<a href="<?php echo site_url('team/prebooking/active'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<!--Data display of appointment with id--> 
<?php 
	$c = $prebooking;	
?> 
<div class="clearfix"></div>
 <div class="form-group"> 
 <div class="row">		
<div class="col-md-4"> 
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Pre Booking Patient Detail'); ?></h5>
<table class="table table-striped table-bordered">   
           <tr><th>Pre Booking ID</th><td><?php echo $c['id'];  ?></td></tr>
		    <tr><th width="220">Branch</th><td><?php echo $c['branch_name'];?></td></tr>
            <tr><th>Doctor</td><th><?php  echo $c['doctor_name'];?></td></tr>
            <?php if($c['booking_type']=='opd'){ ?>			
		    <tr><th>Appointment Date</th><td><?php echo date("d-m-Y", strtotime($c['appointment_date']));  ?></td></tr>
		    <tr><th>Time</th><td><?php echo $c['appointment_time']; ?></td></tr>
			<?php }else{  
			 $this->CI->load->model('Package_model');
		     $packageArr = $this->CI->Package_model->get_package($c['package_id']);
			?>
			<tr><th>Package</th><td><?php echo $packageArr['package'];  ?></td></tr>
			<tr><th>Package Price</th><td><?php echo $packageArr['price'];  ?></td></tr>
		    <tr><th>Start Date</th><td><?php echo date("d-m-Y", strtotime($c['package_start_date'])); ?></td></tr>
			<tr><th>End Date</th><td><?php echo date("d-m-Y", strtotime($c['package_end_date'])); ?></td></tr>
			<?php } ?>
			
            <tr><th>Remark</th><td><?php echo $c['remark']; ?></td></tr>			
			<tr><th>Created Date</th><td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?></td></tr>								
	  </table>
	</div>
	<div class="col-md-4">
	<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Patient Details'); ?></h5> 
	<table class="table table-striped table-bordered">  
            <tr><th>Patient</th><td><?php echo $c['patient']; ?></td></tr>
			<tr><th>Father's/Husband's Name</th><td><?php echo $c['parent_name']; ?></td></tr>
			<tr><th>Gender</th><td><?php echo $c['gender']; ?></td></tr>
			<tr><th>Age</th><td><?php echo $c['age']; ?></td></tr>
			<tr><th>Contact Number</th><td><?php echo $c['contact_number']; ?></td></tr>
			<tr><th>Pin Code</th><td><?php echo $c['pin_code']; ?></td></tr>
			<tr><th>Address</th><td><?php echo $c['address']; ?></td></tr>
			<tr><th>Area</th><td><?php if(!empty($c['area_id'])) { echo $c['area'].'('.$c['area_id'].')'; } ?></td></tr>
			<tr><th>Tehsil</th><td><?php echo $c['tehsil']; ?></td></tr>
			<tr><th>City</th><td><?php echo $c['city']; ?></td></tr>
			<tr><th>State</th><td><?php echo $c['state']; ?></td></tr>	
            <tr><th>Marital Status</th><td><?php echo $c['marital_status']; ?></td></tr>	 
            <tr><th>Patient Type</th><td><?php echo $c['patient_type'] ? $c['patient_type'] : 'N\A'; ?></td></tr>
			<tr><th>Patient Sub Type</th><td><?php echo $c['patient_sub_type'] ? $c['patient_sub_type'] : 'N\A'; ?></td></tr> 	
			<tr><th>Benificiary ID</th><td><?php echo $c['benificiary_id'] ? $c['benificiary_id'] : 'N\A'; ?></td></tr>
			<tr><th>Insurance Company</th><td><?php echo $c['insurance_company'] ? $c['insurance_company'] : 'N\A'; ?></td></tr>
			<tr><th>Ayush Covered</th><td><?php echo $c['ayush_covered'] ? $c['ayush_covered'] : 'N\A'; ?></td></tr>	
			<tr><th>Addiction</th><td><?php echo implode(', ', unserialize($c['addiction']));  ?></td></tr>		    			
	 </table>
	 </div>
	 <!--Patient Pre Booking payment details start here--> 
	 <div class="col-md-4">
	<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Payment Detail'); ?></h5>
	 <table class="table table-striped table-bordered">   
            <tr><th>Booking Price</th><td><?php echo $c['price']; ?></td></tr>
			<tr><th>Status</th><td><?php echo ucfirst($c['payment_status']); ?></td></tr> 	
			<tr><th>Mode</th><td><?php echo ucfirst($c['mode']); ?></td></tr> 	
			<tr><th>Payment Method</th><td><?php echo $c['payment_method']; ?></td></tr>
			<tr><th>Transaction ID</th><td><?php echo $c['transaction_id']; ?></td></tr>
			<tr><th>Response Data</th><td><?php echo $c['patient_payment']; ?></td></tr>	
			<tr><th>Transaction Date</th><td><?php echo $c['transaction_date']; ?></td></tr>
			<tr><th>Link Expired</th><td><?php echo $c['expire_date']; ?></td></tr>
		    <tr><th>Payment Link</th><td><?php echo $c['payment_url']; ?></td></tr>
			 <?php if(!empty($c['receipt_url'])){ ?>
			  <tr><th>Reciept</th><td><a href="<?php echo base_url().'public/'.$c['receipt_url']; ?>" target="blank"><img src="<?php echo base_url().'public/'.$c['receipt_url']; ?>" width="150" height="120"></a></td></tr>
			 <?php } ?>
	  </table>
	  <?php if($c['payment_status']=='unpaid'){ ?>
	   <a href="<?php echo site_url('team/prebooking/prebooking_send_payment_link/'.$c['id']); ?>" onclick="return confirm('Are you sure you want resend link?');" class="btn btn-success float_right">Send Payment Link</a>
	  <?php } ?>
	  </div>
	    <!--Patient Pre Booking payment details end here-->
	  </div>
 
	</div>
