<link rel="stylesheet"
	href="<?php echo base_url(); ?>public/css/custom.css"> 
<h3 class="font-20 mt-15 mb-1"><?php echo 'Retail Sales Report'; ?></h3>
<hr>
<!--*************************************************
*********mpdf header footer page no******************
****************************************************-->
<htmlpageheader name="firstpage" class="hide">
</htmlpageheader>

<htmlpageheader name="otherpages" class="hide">
    <span class="float_left"></span>
    <span  class="padding_5"> &nbsp; &nbsp; &nbsp;
     &nbsp; &nbsp; &nbsp;</span>
    <span class="float_right"></span>         
</htmlpageheader>      
<sethtmlpageheader name="firstpage" value="on" show-this-page="1" />
<sethtmlpageheader name="otherpages" value="on" /> 
   
<htmlpagefooter name="myfooter"  class="hide">                          
     <div align="center">
               <br><span class="padding_10">Page {PAGENO} of {nbpg}</span> 
     </div>
</htmlpagefooter>    

<sethtmlpagefooter name="myfooter" value="on" />
<!--*************************************************
*********#////mpdf header footer page no******************
****************************************************-->
<!--Data display of department-->    
<table   cellspacing="3" cellpadding="3" class="table" align="center">
    <tr>
		<th align="left">S No.</th>
		<th align="left">INVOICE</th>
		<th align="left">UHID</th>
		<th align="left">PATIENT NAME</th>	
		<th align="left">SERVICE NAME</th>
		<th align="left">PRODUCT CODE</th>
		<th align="left">ADDRESS</th>
		<th align="left">DISTRICT</th>	
		<th align="left">TEHSIL</th>
		<th align="left">AREA</th>
		<th align="left">PIN CODE</th>
		<th align="left">PRICE</th>	
		<th align="left">QUANTITY</th>
		<th align="left">FINAL PRICE</th>
		<th align="left">ORDER DISCOUNT</th>
		<th align="left">ORDER PRICE</th>
		<th align="left">CLINIC</th>
		<th align="left">DOCTOR</th>
		<th align="left">DOCTOR REMARKS</th>	
		<th align="left">THERAPIST NAME</th>	
		<th align="left">PATIENT TYPE</th>	
	</tr>
	<?php $sr=1;
	    foreach($allData as $c){ 
	 				if ($c['price'] > 0) {
		        		$final_amount = $c['price'] * $c['quantity'];
		        	}else{
		        		$final_amount = 'N/A';
		        	}

		        	if ($c['final_amount'] > 0) {
		        		$order_amount = $c['final_amount'];
		        	}else{
		        		$order_amount = 'N/A';
		        	}
		        	$invoice = $c['invoice'];
	        		$uhid = $c['uhid'];
	        		if ($c['patientName']) {
	        			$patientName = $c['patientName'];
	        		}else{
	        			$patientName ='N/A';
	        		}
	        		if ($c['serviceName']) {
	        			$serviceName = $c['serviceName'];
	        		}else{
	        			$serviceName ='Consultation(fee)';
	        		}
	        		if ($c['prodcode']) {
	        			$prodcode = $c['prodcode'];
	        		}else{
	        			$prodcode ='N/A';
	        		}
	        		if ($c['quantity']) {
	        			$quantity = $c['quantity'];
	        		}else{
	        			$quantity =1;
	        		}
	        		if ($c['address']) {
	        			$address = $c['address'];
	        		}else{
	        			$address ='N/A';
	        		}
	        		if ($c['city']) {
	        			$city = $c['city'];
	        		}else{
	        			$city ='N/A';
	        		}
	        		if ($c['tehsil']) {
	        			$tehsil = $c['tehsil'];
	        		}else{
	        			$tehsil ='N/A';
	        		}
	        		if ($c['pin_code']) {
	        			$pin_code = $c['pin_code'];
	        		}else{
	        			$pin_code ='N/A';
	        		}
	        		if ($c['area']) {
	        			$area = $c['area'];
	        		}else{
	        			$area ='N/A';
	        		}
	        		if ($c['price']) {
	        			$price = $c['price'];
	        		}else{
	        			$price ='N/A';
	        		}
	        		if ($c['discount']) {
	        			$discount = $c['discount'];
	        		}else{
	        			$discount ='N/A';
	        		}
	        		if ($c['clinicName']) {
	        			$clinicName = $c['clinicName'];
	        		}else{
	        			$clinicName ='N/A';
	        		}
	        		if ($c['doctor_name']) {
	        			$doctor_name = $c['doctor_name'];
	        		}else{
	        			$doctor_name ='N/A';
	        		}
	        		if ($c['doctor_remark']) {
	        			$doctor_remark = $c['doctor_remark'];
	        		}else{
	        			$doctor_remark ='N/A';
	        		}
	        		if ($c['the_therapist_name']) {
	        			$the_therapist_name = $c['the_therapist_name'];
	        		}else{
	        			$the_therapist_name ='N/A';
	        		}
	        		if ($c['patient_type']) {
	        			$patient_type = $c['patient_type'];
	        		}else{
	        			$patient_type ='N/A';
	        		}
	?>
			    <tr>
		
					<td><?php echo $sr; ?></td>
					<td><?php echo $invoice; ?></td>
					<td><?php echo $uhid; ?></td>
					<td><?php echo $patientName; ?></td>
					<td><?php echo $serviceName; ?></td>	
					<td><?php echo $prodcode; ?></td>
					<td><?php echo $address; ?></td>
					<td><?php echo $city; ?></td>
					<td><?php echo $tehsil; ?></td>
					<td><?php echo $area; ?></td>
					<td><?php echo $pin_code; ?></td>
					<td><?php echo $price; ?></td>
					<td><?php echo $quantity; ?></td>
					<td><?php echo $final_amount; ?></td>	
					<td><?php echo $discount; ?></td>
					<td><?php echo $order_amount; ?></td>
					<td><?php echo $clinicName; ?></td>
					<td><?php echo $doctor_name; ?></td>
					<td><?php echo $doctor_remark; ?></td>
					<td><?php echo $the_therapist_name; ?></td>
					<td><?php echo $patient_type; ?></td>
				</tr>
	<?php 	
				$sr++; 
	 		 
	    }
	?>
</table>
<!--End of Data display of report Data//--> 