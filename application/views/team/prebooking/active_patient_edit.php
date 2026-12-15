<a href="<?php echo site_url('team/prebooking/active'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<!--Data display of appointment with id--> 
<?php 
   if($prebooking['status']=='confirm'){
	 $this->session->set_flashdata('error', "Error! Patient Pre Booking Confirmed. You can not Edit");
     redirect('team/prebooking/active_detail/'.$prebooking['id']);   
   }
	$c = $prebooking;
	$UserGroupID=$this->session->userdata('group_id');
?> 
<div class="clearfix"></div>
 <div class="form-group"> 
<?php echo form_open_multipart('team/prebooking/active_edit/'.$c['id'],array("class"=>"form-horizontal")); ?>
<input type="hidden" name="contact_number"  id="contact_number"  value="<?php echo $c['contact_number']; ?>" class="form-control-static">
<input type="hidden" name="booking_type"  id="booking_type"  value="<?php echo $c['booking_type']; ?>" class="form-control-static">
 <div class="row">		
<div class="col-md-4"> 
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Pre Booking Appointment Detail'); ?></h5>
    <table class="table table-striped table-bordered">   
           <tr><th>Booking ID</th><td><?php echo $c['id']; ?></td></tr>
		    <tr><th width="220">Branch</th><td><?php echo $c['branch_name']; ?></td></tr>
            <tr><th>Doctor</td><th><?php echo $c['doctor_name']; ?></td></tr>	
			<tr><th>Booking Type</th><td> <?php echo ucfirst($c['booking_type']); ?></td></tr>
			<?php if($c['booking_type']=='opd'){ ?>
		     <tr><th>Appointment  Date</th><td><input type="text" name="date_app"  id="date_app"  value="<?php echo $c['appointment_date'];  ?>" class="form-control-static datepicker" autocomplete="off"></td></tr>
		    <tr><th>Time Slot</th><td><input type="text" name="date_time"  id="date_time"  value="<?php echo $c['appointment_time']; ?>" class="form-control-static" autocomplete="off"></td></tr>
			<?php }else{ ?>
			<tr><th>Package</th><td>
			    <select name="package_id"  id="prebooking_package_id"  class="form-control"> 
					<option value="">--Select--</option> 
					<?php 
					  $this->CI->load->model('Package_model'); 
					  $branchPkgArr = $this->CI->Package_model->get_branch_package($c['branch_id']); 
					  for($i=0;$i<count($branchPkgArr);$i++) 
					  {  
					  ?> 
					  <option value="<?=$branchPkgArr[$i]['id']?>" <?php if($c['package_id']==$branchPkgArr[$i]['id']) echo 'selected'; ?>><?=ucfirst($branchPkgArr[$i]['package'])?></option> 
					  <?php 
					  } 
					 ?> 
				  </select>  
			 <tr><th>Start Date</th><td><input type="text" name="start_date"  id="package_start_date" class="form-control-static package_start_date" value="<?php if($c['package_start_date']!='0000-00-00') echo $c['package_start_date']; else echo date('Y-m-d'); ?>"></td></tr>
			<tr><th>End Date</th><td><input type="text" name="end_date"  id="package_end_date" class="form-control-static package_end_date" value="<?php if($c['package_end_date']!='0000-00-00') echo $c['package_end_date']; else echo date('Y-m-d');  ?>"></td></tr>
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
     </table>
	 </div>
	 <!--Patient Pre Booking payment details start here--> 
	 <div class="col-md-4">
	<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Payment Detail'); ?></h5>
	<?php  
		$this->CI->load->model('Payment_model');
		$dataPayment = $this->CI->Payment_model->get_patient_pre_booking_payment($c['id']); 	
	 ?>	
	 <input type="hidden" name="payment_id"  id="payment_id"  value="<?php echo $dataPayment['id']; ?>" class="form-control">
	 <input type="hidden" name="payment_url"  id="payment_url"  value="<?php echo $dataPayment['payment_url']; ?>" class="form-control">
	 <table class="table table-striped table-bordered">   
            <tr><th>Title</th><td><?php echo $dataPayment['title']; ?></td></tr>	
            <?php if($dataPayment['status']=='unpaid'){ ?>			
            <tr><th>Price</th><td><input type="text" name="price"  id="price"  value="<?php echo $dataPayment['Price']; ?>" class="form-control" autocomplete="off"> </td></tr>
			<?php }else{ ?>
			 <tr><th>Price</th><td><?php echo $dataPayment['Price']; ?></td></tr>
			<?php } echo $UserGroupID; if($UserGroupID==11 || $UserGroupID==12){ 
			    if($dataPayment['status']=='unpaid'){ ?>
		          <tr><th>Status</th><td> 
			       <select name="payment_status"  id="payment_status"  class="form-control"> 
					<option value="paid" <?php if($dataPayment['status']=='paid'){ echo "selected"; } ?>>Paid</option>
					<option value="unpaid" <?php if($dataPayment['status']=='unpaid'){ echo "selected"; } ?>>Unpaid</option> 
				  </select> </td></tr>
				<?php } }else{ ?> 
			<tr><th>Status</th><td><?php echo ucfirst($dataPayment['status']); ?></td></tr> 	
			<?php } ?>	
			<tr><th>Mode</th><td><?php echo ucfirst($dataPayment['mode']); ?></td></tr> 	
			<tr><th>Payment Method</th><td><?php echo $dataPayment['payment_method']; ?></td></tr>
			<tr><th>Transaction ID</th><td><?php echo $dataPayment['transaction_id']; ?></td></tr>
			<tr><th>Response Data</th><td><?php if(!empty($dataPayment['response_data'])){ ?><a href="#" data-toggle="modal" data-target="#clickResponseDataModal">Click Here</a><?php } ?></td></tr>	
			<tr><th>Transaction Date</th><td><?php echo $dataPayment['transaction_date']; ?></td></tr>
			<tr><th>Expired Date</th><td><?php echo $dataPayment['expire_date']; ?></td></tr>
			<tr><th>Remark</th><td><?php echo $dataPayment['remark']; ?></td></tr>
		    <tr><th>Payment Front URL</th><td><?php echo $dataPayment['payment_url']; ?></td></tr>
			 <?php if($dataPayment['status']=='unpaid'){ ?>	
			  <tr><th>Upload Reciept<br><span class="small">(max file size 2mb)<br>jpg | jpeg | png | pdf</span></th><td><input type="file" name="payment_reciept"  id="payment_reciept"  value="" class="form-control"></td></tr>
			 <?php } if(!empty($dataPayment['receipt_url'])){ ?>
			  <tr><th>Reciept</th><td><a href="<?php echo base_url().'public/'.$dataPayment['receipt_url']; ?>" target="blank"><img src="<?php echo base_url().'public/'.$dataPayment['receipt_url']; ?>" width="150" height="120"></a></td></tr>
			 <?php } ?>
			 
			 
      </table>
	  <input type="submit" name="preEditSubmit" value="Update" class="btn btn-sm btn-success float_left">
	  </div>
	   <?php echo form_close(); ?>
	    <!--Patient Pre Booking payment details end here-->
	  </div>
	</div>
	
<?php include('response_data_modal.php'); ?>	
<script>	
$(".datepicker" ).datepicker({
	dateFormat: "yy-mm-dd", 
	changeYear: true,
	changeMonth: true,
	minDate: 0,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',    	
});	

$(".package_start_date" ).datepicker({
	dateFormat: "yy-mm-dd", 
	changeYear: true,
	changeMonth: true,
	minDate: 0,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif', 
    onSelect: function(startDate, inst) 
		 { 
		  var endDate=$(".package_end_date").val();
		  if(new Date(startDate) > new Date(endDate))
			{ 
	        alert("Start Date must be less then end date"); 
		    $(".package_start_date").val('');
		   }
	    }   	
});
  
$(".package_end_date" ).datepicker({	
	dateFormat: "yy-mm-dd", 
	changeYear: true,
	changeMonth: true,
	minDate: 0,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',	
    onSelect: function(endDate, inst) 
	 { 
	 var startDate=$(".package_start_date").val();
	  if(new Date(endDate) < new Date(startDate))
		{ 
	     alert("End Date must be greater then start date"); 
		 $(".package_end_date").val('');
		}
	 }		
});
</script>