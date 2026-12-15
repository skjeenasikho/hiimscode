<table class="table table-striped table-bordered">
    <tr>
		<th>Services <span class="font-12">(therapy)</span></th>
		<th>Used</th>	
		<th>Total Amount</th>	
	    <th>Created Date</th>			
    </tr>
  <?php
	 //print_r($PatientExtraTherapy);
	 $pcareTotalPrice=0;
	  if(!empty($PatientExtraTherapy)){  
	 $therapyTotalPrice=0;  
	 foreach($PatientExtraTherapy as $extraTherapy){
    ?>
	<tr>
     <td><?php echo $extraTherapy['therapy_name'].' (Rs.'.$extraTherapy['therapy_price'].')'; ?></td>
	 <td> <?php echo $extraTherapy['therapy_price']." X ".$extraTherapy['total']; ?> </td>
	 <td> <?php echo $therapyTotal=$extraTherapy['total']*$extraTherapy['therapy_price']; ?> </td>
	 <td><?php echo date("d-m-Y h:i A", strtotime($extraTherapy['created_at']));  ?> </td>	
	 </tr>
	 <?php $therapyTotalPrice = $therapyTotalPrice + $therapyTotal;
	 }
	 ?>
	 <tr>
	 <th colspan="3" class="text-right"> Total Amount (₹)</th>
	 <td><span id="serviceTotal"><?php echo $pcareTotalPrice + $therapyTotalPrice; ?></span></td>
	 </tr>
	  <tr>
	 <th colspan="2" class="text-right"> 
	  <?php 
	    $dissParams=array('patient_id'=>$appointment['id'],'discount_type'=>'service','patient_type'=>'opd');
	    $PatientSerDiscount = $this->CI->Patient_model->get_patient_discount($dissParams);  
		$discount_ser_percentage=$PatientSerDiscount['discount_percentage'];
		$discount_ser_fixed=$PatientSerDiscount['discount_fixed'];
		$discount_ser_status=$PatientSerDiscount['status'];
	  ?>
	  <?php if(!empty($discount_ser_status)) { 
	        if($discount_ser_status=='pending' || $discount_ser_status=='cancel'){ 
			echo '<span class="text-danger">Discount Approval '.ucfirst($discount_ser_status).'</span>';
			}else{
            echo '<span class="text-success">Discount '.ucfirst($discount_ser_status).'</span>';
			} 
	   }else{ 
	    ?>
	    <button type="button" class="btn btn-outline-info btn-sm servicePatientDiscount" page-type="bill" page-type="bill" id="<?= $appointment['id']?>" data-from="account" data-type="service" data-toggle="modal" data-target="#clickDiscountConfirmModal">Add Discount</button>
	   <?php 
	   } 
	   ?>
	  </th>
	 <th class="text-right">
      <?php $productP = $totalPrice=$pcareTotalPrice + $therapyTotalPrice; ?> 	 
	  Discount 	<?php if(!empty($discount_ser_percentage)) echo $discount_ser_percentage."%"; ?> (₹)
	  </th>
	 <td><?php if(!empty($discount_ser_percentage)){ echo $totalPrice * ($discount_ser_percentage / 100); }else{ echo $discount_ser_fixed; } ?>  </td>
	 </tr>
	  <tr>
	 <th colspan="3" class="text-right"> Payable Amount (₹)</th>
	 <td><?php  if($discount_ser_status=='approved') {
		         if($discount_ser_percentage!='') { 
                   echo $totalPayable= $totalPrice - ($totalPrice * ($discount_ser_percentage / 100));
		 	       //echo $totalPayable = $totalPrice - $totalDiscount ;
	             }
				 if($discount_ser_fixed!='') {  
		 	      $totalPayable = $totalPrice - $discount_ser_fixed;
		          echo $totalPayable;
	             }
			    }else{
				 echo $totalPrice;
			    }
	 ?> </td>
	 </tr>
	
	 <!--Form start to appointment invoice data-->
	 <?php echo form_open_multipart('admin/appointment/print_opd_patient_panel_care_bill/'.$appointment['id'],array("class"=>"form-horizontal","target"=>"_blank")); ?>
	  <tr>
	  <td colspan='1'></td>
	  <td> Invoice Date <input type="text" name="invoice_date" value="<?php echo date('Y-m-d'); ?>" class="form-control-static datepicker" id="invoice_date" /> </td>
	  <td>
	  <button type="submit" class="btn btn-info" id="create_invoice_link" onclick="return confirm('Are you sure? You want to create the invoice')"><i class="fa fa-print"></i> Create & Print Inoice</button>
	  </td>
	 </tr>
	  <?php echo form_close(); ?>
   <!--Form closed to appointment invoice data-->
	 <?php }else{ ?>
	
	 <tr>
	 <th colspan="7" class="text-center">Service is not exists</th>
	</tr>
	<?php } ?>
	</table>