<a href="<?php echo site_url('clinic/prebooking/confirmed'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<!--Data display of appointment with id--> 
<?php
	$c = $patient;
?> 
<div class="clearfix"></div>
 <div class="form-group"> 
 <div class="row">		
<div class="col-md-4"> 
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Pre Booking Patient Detail'); ?></h5>
<table class="table table-striped table-bordered">   
            <tr><th>Booking ID</th><td><?php echo $c['id'];  ?></td></tr>
		    <tr><th width="220">Branch</th><td><?php echo $c['branch_name']; ?></td></tr>
            <tr><th>Doctor</td><th><?php echo $c['doctor_name']; ?></td></tr>
			<tr><th>Booking Type</th><td> <?php echo ucfirst($c['booking_type']); ?></td></tr>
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
            <tr><th>Booking Status</th><td><?php echo ucfirst($c['status']); ?></td></tr>			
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
	 </table>
	 </div>
	  <!--Patient payment details start here--> 
	 <div class="col-md-4">
	 <h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Patient Payment Detail '); ?></h5>
	 <?php  
		   $this->CI->load->model('Payment_model');
		   $dataPayment = $this->CI->Payment_model->get_patient_pre_booking_payment($c['id']); 
		?>	
	  <table class="table table-striped table-bordered">   
            <tr><th>Title</th><td><?php echo $dataPayment['title']; ?></td></tr>	 
            <tr><th>Price</th><td><?php echo $dataPayment['Price']; ?></td></tr>
			<tr><th>Status</th><td><?php echo ucfirst($dataPayment['status']); ?></td></tr> 	
			<tr><th>Mode</th><td><?php echo ucfirst($dataPayment['mode']); ?></td></tr> 	
			<tr><th>Payment Method</th><td><?php echo $dataPayment['payment_method']; ?></td></tr>
			<tr><th>Transaction ID</th><td><?php echo $dataPayment['transaction_id']; ?></td></tr>
			<tr><th>Response Data</th><td><?php echo $dataPayment['ayush_covered']; ?></td></tr>	
			<tr><th>Transaction Date</th><td><?php echo $dataPayment['transaction_date']; ?></td></tr>
			<tr><th>Expired Date</th><td><?php echo $dataPayment['expire_date']; ?></td></tr>
			<tr><th>Remark</th><td><?php echo $dataPayment['remark']; ?></td></tr>
		    <tr><th>Payment Front URL</th><td><?php echo $dataPayment['payment_url']; ?></td></tr>
      </table>
	  </div>
	   <!--Patient payment details end here-->
	  </div>
	</div>
