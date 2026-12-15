<?php 
$groupId=$this->session->userdata('group_id');
$dischargeArr = $this->CI->Patient_model->get_discharge_patient_details($patient['id']);

if($groupId == TPAGROUPID){?>
<a href="<?php echo site_url('clinic/patient/edit_bill_tpa/'.$invoice['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<?php }
$userGroupID=$this->session->userdata('group_id');
?>
<div class="padding_10 float_right">
<?php if(empty($dischargeArr) && $patient['type']=='ipd'){ ?>
<?php } ?>
<?php if($groupId == TPAGROUPID){?>
<button type="button" class="btn btn-info text-light medicineDropDown" iswallet="1" >Add Medicine</button>
<?php } ?>	

</div>
<div class="clearfix"></div>
<div class="padding_10">
<?php
$this->CI->load->model('Registration_model');
$patientArr = $this->CI->Registration_model->get_patient_registration($patient['patient_id']);
   
$this->CI->load->model('Configuration_model');
$configArr = $this->CI->Configuration_model->get_configuration();
$userPreviousEntryPermission = $this->CI->Configuration_model->get_user_previous_entry_permission();
   ?>
<span><b>Patient:</b> <?php echo $patientArr['patient'].'('.$patientArr['uhid'].')'; ?>  <b>Registeration Date:</b> <?php echo date("d-m-Y h:i A", strtotime($patient['created_at'])); ?></span>
</div>

<!--Data display of branch-->       
<table class="table table-striped table-bordered tbl_medicine">
    <tr>
	    <th align="left"><input type="checkbox" id="chkAll" /></th>
		<th>Medicine</th>
		<th>QTY</th>
		<th>Doctor</th>
		<th>Room Attendant</th>
		<th>Dosage</th>
		<th>Frequency</th>
		<th>Days</th>
		<th>remark</th>
		<th>Status</th>
		<th>Barcode</th>
		<th>Price</th>
		<th>Date</th>
		<th>Action</th>
    </tr>
	
	<tr class="open_free_medicine_hidden_form" style="display:none;">
	 <td></td>
	   <?php echo form_open_multipart('clinic/patient/add_open_medcine/'.$patient['id'],array("class"=>"form-horizontal")); ?>
		<td colspan="2">
		    <?php 
             $this->CI->load->model('Medicine_model'); 
             $dataArr = $this->CI->Medicine_model->get_branch_free_medicine($patient['branch_id']); 
	      ?>
	        <select name="open_medicine_id" id="open_medicine_id" class="form-control">
	           <option> - - - - Select - - - - </option> 
			    <?php  
				 for($i=0;$i<count($dataArr);$i++) 
				 {  
					if( checkWalletExist($patientArr['uhid']) && in_array($dataArr[$i]['prodcode'], RemoveFromWallet)){
						continue;
					}
				?> 
				<option value="<?=$dataArr[$i]['id']?>" data-id="<?=$dataArr[$i]['remaining_quantity']?>"><?=ucfirst($dataArr[$i]['name'])?> (<?=$dataArr[$i]['remaining_quantity']?>)</option> 
				<?php 
				 } 
				?> 			   
			   </select>	
        </td>
	    <td>
		   <select name="open_medicine_qty"  id="open_medicine_qty"  class="form-control" required style="width:70px;"> 
            <option value="">--Select--</option>           
          </select>
        </td> 
		<td colspan="2">
		<?php
		  $this->CI->load->model('Doctor_model');
		  $doctorArr = $this->CI->Doctor_model->get_branch_doctors($patient['branch_id']); 
		 ?>
            <select name="doctor_id"  id="doctor_id"  class="form-control" required> 
				<option value="">-- Select --</option> 
				<?php 
				 for($i=0;$i<count($doctorArr);$i++) 
				 {  
				?> 
				 <option value="<?=$doctorArr[$i]['id']?>" <?php if($doctorArr[$i]['id']==$patient['doctor_id']){ echo "selected"; } ?>><?=$doctorArr[$i]['name']?></option> 
				<?php 
				 } 
				?> 
			</select>
	    </td>
		<td>
			<!-- <input type="text" name="open_medicine_dosage" class="form-control" id="dosage" placeholder="00 mg" required>  -->
			<select name="open_medicine_dosage"  id="dosage"  class="form-control" required> 
				<option value="1-1-1">1-1-1</option> 
				<option value="1-0-1">1-0-1</option>
				<option value="1-1-0">1-1-0</option>
				<option value="0-1-1">0-1-1</option>
				<option value="0-0-1">0-0-1</option>
				<option value="1-0-0">1-0-0</option>
				<option value="2-2-2">2-2-2</option>
				<option value="2-0-2">2-0-2</option>
				<option value="0-0-2">0-0-2</option>
			</select>
		</td>
		<td>
			<!-- <input type="text" name="open_medicine_frequency" class="form-control" id="frequency" placeholder="0-0-0" required>  -->
		<select name="open_medicine_frequency"  id="frequency"  class="form-control" required> 
				<option value="1-Spoon">1 Spoon</option> 
				<option value="2-Spoon">2 Spoon</option>
				<option value="1/2-Spoon">1/2 Spoon</option>
				<option value="10-Mg">10 Mg</option>
				<option value="20-Mg">20 Mg</option>
				<option value="30-Mg">30 Mg</option>
				<option value="50-Mg">50 Mg</option>
				<option value="100-Mg">100 Mg</option>
				<option value="150-Mg">150-Mg</option>
				<option value="200-Mg">1200 Mg</option>
				<option value="250-Mg">250 Mg</option>
				<option value="300-Mg">300 Mg</option>
				<option value="500-Mg">500 Mg</option>
				<option value="1-Drop">1 Drop</option>
				<option value="2-Drop">2 Drop</option>
				<option value="3-Drop">3 Drop</option>
				<option value="4-Drop">4 Drop</option>
				<option value="5-Drop">5 Drop</option>
			</select>
	</td>
		<td><input type="number" name="open_medicine_days" class="form-control" id="for_days" required> </td>
		<td colspan="3"><input type="text" name="open_medicine_remark" class="form-control" id="remark" placeholder="remark"></td>
		<td><button type="submit" class="btn btn-success">Save</button></td>
		<?php echo form_close(); ?>
    </tr>
	 <tr class="hidden_form" style="display:none;">
	 <td></td>
	 <input type="hidden" name="medicine_type" class="form-control" id="medicine_type" value="paid">

		    <?php 
             $this->CI->load->model('Medicine_model'); 
             $dataArr = $this->CI->Medicine_model->get_branch_medicine($patient['branch_id']); 
	      ?>
	        <td style='display: none'>
        		  <select name="medicine_id" class="form-control medicineListingDropDown isWalletYes" required>
        				<option> - - - - Select - - - - </option> 
        				<?php  
        				for($i=0;$i<count($dataArr);$i++) { 
        					if(  $dataArr[$i]['isNonWallet'] ){
        						continue;
        					}
        				?> 
        					<option value="<?=$dataArr[$i]['id']?>" data-id="<?=$dataArr[$i]['remaining_quantity']?>"><?=ucfirst($dataArr[$i]['name'])?> (<?=$dataArr[$i]['remaining_quantity']?>)</option> 
        				<?php } ?> 			   
        			</select>
        	</td>
        	<td style='display: none'>
        			<select name="medicine_id"  class="form-control medicineListingDropDown isWalletNo" required>
        				<option>---- Select ----</option>
        				<?php
        					for($i=0;$i<count($dataArr);$i++){ 
        						if(  !$dataArr[$i]['isNonWallet'] ){
        							continue;
        						}
        						?>
        						<option value="<?=$dataArr[$i]['id']?>"  data-id="<?=$dataArr[$i]['remaining_quantity']?>">
        						<?=ucfirst($dataArr[$i]['name'])?> (<?=$dataArr[$i]['remaining_quantity']?>)</option>
        			<?php } ?>
        			</select>
         </td>
		 <td>
		    <select name="qty" id="paid_medicine_qty" class="form-control" style="width:70px;">
	            <option value="">--Select--</option> 		   
			   </select>
	
     </td> 
		<td>
		<?php
		  $this->CI->load->model('Doctor_model');
		  $doctorArr = $this->CI->Doctor_model->get_branch_doctors($patient['branch_id']); 
		 ?>
            <select name="doctor_id"  id="sel_doctor_id"  class="form-control" required> 
				<option value="">-- Select --</option> 
				<?php 
				 for($i=0;$i<count($doctorArr);$i++) 
				 {  
				?> 
				 <option value="<?=$doctorArr[$i]['id']?>" <?php if($doctorArr[$i]['id']==$patient['doctor_id']){ echo "selected"; } ?>><?=$doctorArr[$i]['name']?></option> 
				<?php 
				 } 
				?> 
			</select>
	    </td>

		<td>
		 <?php 
			    $this->CI->load->model('Nurse_model');
			    $dataArr = $this->CI->Nurse_model->get_branch_nurse($patient['branch_id']);
			  ?>
			  <select name="room_attendant_id"  id="room_attendant_id"  class="form-control"> 
				<option value="">-- Select --</option> 
				<?php 
				 for($i=0;$i<count($dataArr);$i++) 
				 {  
				?> 
				 <option value="<?=$dataArr[$i]['id']?>"><?=$dataArr[$i]['name']?></option> 
				<?php 
				 } 
				?> 
			  </select>
			  </td>
		<td>
			<!-- <input type="text" name="dosage" class="form-control" id="dosage" placeholder="00 mg" required>  -->
			<select name="dosage"  id="dosage"  class="form-control" required> 
				<option value="1-1-1">1-1-1</option> 
				<option value="1-0-1">1-0-1</option>
				<option value="1-1-0">1-1-0</option>
				<option value="0-1-1">0-1-1</option>
				<option value="0-0-1">0-0-1</option>
				<option value="1-0-0">1-0-0</option>
				<option value="2-2-2">2-2-2</option>
				<option value="2-0-2">2-0-2</option>
				<option value="0-0-2">0-0-2</option>
			</select>
		</td>
		<td>
			<!-- <input type="text" name="frequency" class="form-control" id="frequency" placeholder="0-0-0" required>  -->
			<select name="frequency"  id="frequency"  class="form-control" required> 
				<option value="1-Spoon">1 Spoon</option> 
				<option value="2-Spoon">2 Spoon</option>
				<option value="1/2-Spoon">1/2 Spoon</option>
				<option value="10-Mg">10 Mg</option>
				<option value="20-Mg">20 Mg</option>
				<option value="30-Mg">30 Mg</option>
				<option value="50-Mg">50 Mg</option>
				<option value="100-Mg">100 Mg</option>
				<option value="150-Mg">150-Mg</option>
				<option value="200-Mg">1200 Mg</option>
				<option value="250-Mg">250 Mg</option>
				<option value="300-Mg">300 Mg</option>
				<option value="500-Mg">300 Mg</option>
			</select>
		</td>
		<td><input type="number" name="days" class="form-control" id="days" required> </td>
		<td><input type="text" name="remark" class="form-control" id="remark"></td>
		<td><button type="button" ids="add_order_product" class="btn btn-success add_order_product">Add</button></td>
	
    </tr>
    <tr><td colspan="13">
	<div class="order_medicine_outer" id="order_medicine_outer">
	<?php echo form_open_multipart('clinic/patient/tpa_invoice_medicine/'.$invoice['id'],array("class"=>"form-horizontal")); ?>
	<div class="order_medicine ml-4" id="order_medicine"></div>
	<button type="submit" id="add_order_medicine" class="btn btn-success mt-1" style="display:none;">Save All</button>
	<?php echo form_close(); ?>
	</div>
	</td></tr>
	<?php  
	 $this->CI->load->model('Medicine_model');
	 $dataMedicine = $this->CI->Medicine_model->get_patient_invoice_medicine_list($invoice['id']);
	 $price_with_gst=0;
	 $medQty=0;
	foreach($dataMedicine as $c){ 
	if(($groupId == TPAGROUPID)){	
		$invoic_order_id =$c['invoice_id'];
	}		
	if(!empty($invoic_order_id)){	
	
	?>
    <tr>
	   <td>
	    <?php if($c['medicine_type']!='outside' && $c['status']=="pending" && $c['barcode_applicable']=="N"){ ?>
	     <input type="checkbox" name="med_status_change" value="<?php echo $c['id']; ?>" />
	    <?php }else{ ?>
	    <input type="hidden" id="saved_med_id_<?php echo $c['medicine_id']; ?>" name="saved_med_id_<?php echo $c['medicine_id']; ?>" value="<?php echo $c['medicine_id']; ?>" />
	    <?php } ?>
	    </td>
	 <td><?php  echo $c['medicine_name'] ? $c['medicine_name'] : 'N/A'; ?> </td>
	 <td><?php echo $c['qty']; $medQty+=$c['qty']; ?></td>
		<td><?php 
		  $this->CI->load->model('Doctor_model');
		  $doctorArr = $this->CI->Doctor_model->get_doctor($c['doctor_id']);
		   echo $doctorArr['name'] ? $doctorArr['name'] : 'N/A';
		  ?>
	 </td>
		<td>
		<?php 
		 $nurseArr = $this->CI->Nurse_model->get_nurse($c['room_attendant_id']);
		 echo isset($nurseArr['name']) && $nurseArr['name'] ? $nurseArr['name'] : 'N/A'; 
		 ?>
		 </td>
		 <td><?php echo $c['dosage']; ?></td>
		 <td><?php echo $c['frequency']; ?></td>
		 <td><?php echo $c['days']; ?></td>
		<td><?php echo $c['remark']; ?></td>
		 <td>
	    <?php if($c['medicine_type']!='outside'){
	      if($this->session->userdata('group_id')==14 || $this->session->userdata('group_id')==16|| $this->session->userdata('group_id')==TPAGROUPID){ 
	       if($c['status']=="pending"){ ?>
		      <?php if($c['barcode_applicable']=="Y"){ ?>
			  <?php $branch_id=$this->session->userdata('login_branch'); 
			    $barArr=array('patient_id'=>$patient['id'],'branch_id'=>$branch_id,'patient_medicine_id'=>$c['id'],'product_id'=>$c['product_id'],'qty'=>$c['qty'],'medicine_id'=>$c['medicine_id']); ?>
			    <button type="button" class="btn btn-outline-warning mb-2 mr-2" id="<?=$c['id'];?>" data-toggle="modal" data-target="#medicineBarcodeConfirmModal"><i class="ti-shine"></i> Barcode</button>
			   <?php }else{ ?>
	         <button type="button" class="btn btn-outline-warning mb-2 mr-2" id="<?=$c['id'];?>" data-toggle="modal" data-target="#medicineConfirmModal" onClick="patientMedicineConfirm(this.id)"><i class="ti-shine"></i> <?php echo ucfirst($c['status']); ?></button>
			   <?php }
			   }else{ ?>
		     <button type="button" class="btn btn-outline-success"><i class="ti-check"></i>  <?php echo ucfirst($c['status']); ?></button>  
	        <?php } ?>
	    <?php } else{ 
	          if($c['status']=="pending"){ ?>
			  <button type="button" class="btn btn-outline-warning mb-2 mr-2"><i class="ti-shine"></i>  <?php echo ucfirst($c['status']); ?></button>	
			  <?php }else{ ?>
	          <button type="button" class="btn btn-outline-success"><i class="ti-check"></i>  <?php echo ucfirst($c['status']); ?></button>	 
			 <?php  } 
			 } 
	        }else{ echo "N\A"; }
			 ?>
	  </td>
	   <td class="text-center"><?php echo $c['barcode_applicable']; ?></td>
	    <td class="text-center">
	  <?php echo $c['price_with_gst']."*".$c['qty']."=";
	        echo $medTotal=$c['price_with_gst']*$c['qty']; 
	            $price_with_gst+=$medTotal; ?>
	  </td>
		<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?> </td>
        <td>
		 <?php if($c['invoice_id']=="" && $c['order_id']==""){ ?>
		 <a href="<?php echo site_url('clinic/patient/medicine_edit/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a> 
		  <a href="<?php echo site_url('clinic/patient/remove_medicine/'.$c['id']); ?>" onclick="return confirm('Are you sure you want to delete?');" class="action-icon"> <i class="zmdi zmdi-delete"></i></a> 
		 <?php } ?>
		 </td>		
    </tr>
	<?php }  
} ?>
	<tr class="Medicine_total">
	<?php if($this->session->userdata('group_id')==14 || $this->session->userdata('group_id')==16 || $this->session->userdata('group_id')==TPAGROUPID){ ?>
	<td>
	<button type="button" class="btn btn-outline-warning mb-2 mr-2" id="<?=$c['id'];?>" data-toggle="modal" onClick="patientInvoiceAllMedicineConfirm()"><i class="fa fa-arrow-circle-right"></i></i></button>
	</td>
	<th class="text-right">Total Qty</th>
	<th><?php echo $medQty; ?></th>
	<th colspan="7"></th>
	<th>Total Price</th>
	<th><?php echo $price_with_gst; ?> </th>
	<th colspan="2"></th>
	<?php } ?>
	</tr>
</table>
<!--End of Data display of branch//--> 
<!--No data-->

<?php
if(count($dataMedicine)==0){
?>
 <div align="center"><h3>Data is not exists</h3></div>
<?php
}
?>
<div class="col-md-12 mt-5 mb-5" style="border:2px solid; background:#f1f3fa;"> 
	<div class="row">
	<?php include APPPATH."views/wallet/packageListingOnMedicine.php"; ?>
	<div class="col-md-<?= count($walletPackage) > 0 ?'8':'12' ?> p-0" style="background: #fff;" >
	<?php 
	 $this->CI->load->model('Package_model');
	 //$PatientMedicine = $this->CI->Medicine_model->get_patient_billing_medicine_list($patient['id']);
	   
	   $PatientMedicine = $this->CI->Medicine_model->getPatientSelectedMedicine($patient['id']);
	 
    	$productMedicines = $nonProductMedicine = [];
    	if($PatientMedicine){
    		
    		$nonProductMedicine = array_values(array_filter($PatientMedicine, function($value) {
    				return $value['isNonWallet'];
    		}));
    		
    		$productMedicines = array_values(array_filter($PatientMedicine, function($value) {
    			return !$value['isNonWallet'];
    		}));
    	}
	 
	 $this->CI->load->model('Patient_invoices_model');
	 $productBill = $this->CI->Patient_invoices_model->get_patient_product_invoices($patient['id']); 
	 $productOrder = $this->CI->Patient_model->get_patient_product_orders($patient['id']);	
	 
	    
	 if($nonProductMedicine){
	    $appointment = $patient;
	    include APPPATH . 'views/blocks/AddNonProduct.php';
	  }
	 if($groupId != TPAGROUPID){
	 ?>
	<h5>Product Bill Details</h5>
	<div class="form-check form-check-inline mb-2 ml-2">
		<input class="form-check-input" type="checkbox" id="toggleMedicineInfo" onchange="toggleColumn(['expiry', 'batch'])">
<label class="form-check-label" for="toggleMedicineInfo">Show Expiry Date & Batch No</label>
	</div>	
  <table class="table table-striped table-bordered">
    <tr>
		<th>Medicine</th>
		<th class="d-none" id="expiryHead">Expiry Date</th>
  		<th class="d-none" id="batchHead">Batch No</th>
		<th>HSN</th>
        <th>GST</th>		
		<th>Quantity</th>	
		<th>Rate</th>	
		<th>Discount</th>	
        <th>Amount</th>
        <th>Date</th>		
    </tr>
  <?php
	  $totalPayable = $productTotalPrice=0;
	  $taxSumArray = [];
	  if(!empty($productMedicines)){ 
	$combinedMedicines = [];

	foreach ($productMedicines as $medicine) {
		$medicineId = $medicine['medicine_id'];

		// Cast qty and total to numeric
		$qty = (int)$medicine['qty'];
		$totalWithGst = (float)$medicine['total_with_gst'];

		if (isset($combinedMedicines[$medicineId])) {
			$combinedMedicines[$medicineId]['qty'] += $qty;
			$combinedMedicines[$medicineId]['total_with_gst'] += $totalWithGst;
		} else {
			$medicine['qty'] = $qty;
			$medicine['total_with_gst'] = $totalWithGst;
			$combinedMedicines[$medicineId] = $medicine;
		}
	}	
	  foreach($combinedMedicines as $medicine){ ?>	
	<tr>
      <td> <?php echo $medicine['medicine_name'] ? $medicine['medicine_name'] : $medicine['outside_medicine_name']; ?> </td>
	  <td class="d-none expiryCol"><input type="text" autocomplete="off" class="outsideInput form-control-static datepicker1 textbox-d" name="expiry_date[<?php echo $medicine['medicine_id']?>][]" data-id="expiry_<?= $medicine['medicine_id'] ?>_<?= uniqid() ?>" readonly /></td>
  	  <td class="d-none batchCol"><input type="text" class="outsideInput" name="batch_no[<?php echo $medicine['medicine_id']?>][]" data-id="batch_<?= $medicine['medicine_id'] ?>_<?= uniqid() ?>" /></td>
	  <td> <?php echo $medicine['hsn_code']; ?> </td>
	  <td> <?php echo $medicine['gst_rate']; ?> </td>
	  <td> <?php echo $medicine['qty']; ?> </td>
	  <td> <?php echo $medicine['price_with_gst']; ?> </td>
	  <td> <?php echo $medicine['medicine_type']=='free' ? "100%" : "0%"; ?>  </td>
	  <td> <?php 
	     if($medicine['medicine_type']=='free'){
 			echo $withoutGSTotal=0;
		 }else{
	       echo $withoutGSTotal=$medicine['total_with_gst'];
		   if(isset($taxSumArray[$medicine['gst_rate']])){
			   $taxSumArray[$medicine['gst_rate']]+=$withoutGSTotal;
		   }
		 }	  
		 ?> 
	  </td>
	  <td><?php echo date("d-m-Y h:i A", strtotime($medicine['created_at']));  ?> </td>	
	 </tr>
	 <?php 
	  $orignalAmount = $productTotalPrice = $productTotalPrice + $withoutGSTotal;	   
     }
    ?>
	 <tr>
	 <th colspan="6" class="text-right   add-colspan"> Total Amount (₹)</th>
	 <td><span id="productTotal"><?php echo $productTotalPrice; ?></span></td>
	 </tr>
	  <?php $totalTax=0;
			  foreach($taxSumArray as $gst=>$taxSum){ 
			    $totalGST= $taxSum * ($gst / 100);
				$totalTax+=$totalGST;
			 ?> 
		    <tr>
                <td  colspan="6" class="text-center"><strong>Output CGST @<?php echo $gst/2; ?>%</strong></td>
    	        <td>
				<?php  $totalCgst=$totalGST/2; 
				       echo round($totalCgst, 2);
				?>
				</td>
            </tr>
			 <tr>
			    <td  colspan="6" class="text-center"><strong>Output SGST @<?php echo $gst/2; ?>%</strong></td>
    	        <td>
				<?php  $totalSgst=$totalGST/2; 
				      echo round($totalSgst, 2);
				?>
				</td>
            </tr>
			 <?php } ?>
	  <tr>
	  <th colspan="3" class="text-right  add-colspan"> 
	  <?php 
	    $disParams=array('patient_id'=>$patient['id'],'discount_type'=>'product','patient_type'=>'ipd');
	    $PatientDiscount = $this->CI->Patient_model->get_patient_discount($disParams); 
		$discount_percentage=$PatientDiscount['discount_percentage']??'';
	    $discount_fixed=$PatientDiscount['discount_fixed']??'';
		$discount_status=$PatientDiscount['status']??'';
	  ?>
	   <?php 
	    if($productTotalPrice>0) {
		  if(!empty($discount_status)) { 
	        if($discount_status=='pending' || $discount_status=='cancel'){ 
			echo '<span class="text-danger">Discount Approval '.ucfirst($discount_status).'</span>';
			}else{
            echo '<span class="text-success">Discount '.ucfirst($discount_status).'</span>';
			} 
	     }else{ ?>  
		  <button type="button" class="btn btn-outline-info btn-sm servicePatientDiscount"  data-from="pharma" data-type="product" id="<?= $patient['id']?>" data-toggle="modal" data-target="#clickDiscountConfirmModal">Add Discount</button>
		 <?php }
	    } 
	   ?>
	  </th>
	  <th colspan="3" class="text-right"> Discount Amount  <?php if(!empty($discount_percentage)) echo $discount_percentage."%"; ?> (₹)</th>
	 <td>
	  <?php if(!empty($discount_percentage)){ echo $_discount = $totalPayable= $productTotalPrice * ($discount_percentage / 100); }else{ echo $_discount = $discount_fixed; } ?> 
	  </td>
	 </tr>
	  <tr>
	 <th colspan="6"  class="text-right  add-colspan"> Payable Amount (₹)</th>
	 <td><?php if($discount_status=='approved') {
		         if($discount_percentage!='') {  
				    $totalPayableAmt = $totalPayable= $productTotalPrice - ($productTotalPrice * ($discount_percentage / 100));
		 	        echo $totalPayable;
				   //echo $totalPayable = $productTotalPrice - $totalDiscount ;
				 }
				 if($discount_fixed!='') {  
		 	      $totalPayableAmt = $totalPayable = $productTotalPrice - $discount_fixed;
		          echo $totalPayable;
	             }
			    }else{
				 echo $totalPayableAmt = $productTotalPrice;
			    }
	 ?> 
	 </td>
	 </tr>
	  <?php if($totalPayable>0 || $productTotalPrice>0) { ?>
	<?php  ?>
	<?php if($groupId != TPAGROUPID){?>	
	 <?php echo form_open_multipart('clinic/patient/print_patient_product_bill/'.$patient['id'] ,array("class"=>"form-horizontal","target"=>"_blank", 'id' => 'medicineForm')); ?>
	 <?php }else{?>
	  <?php echo form_open_multipart('clinic/patient/print_tpa_patient_product_bill/'.$patient['id'] ,array("class"=>"form-horizontal","target"=>"_blank", 'id' => 'medicineForm')); ?>
	  <?php } ?>
	  <?php }else{ ?>
	  <?php echo form_open_multipart('clinic/patient/print_patient_free_product_bill/'.$patient['id'] ,array("class"=>"form-horizontal","target"=>"_blank")); ?>
	   <?php } ?>
    	 <input type="hidden" name="patient_id" value="<?php echo $patient['id']; ?>">
		<tr>
			<?php include APPPATH."views/wallet/calculationForPurchase.php"; ?>
		</tr>
	 <tr>
	 <?php if($totalPayable>0 || $productTotalPrice>0) { 
			if(  !$walletPackage || ($outStanding > 0 && !$pendingAmount ) ){
				if($groupId != TPAGROUPID){
						$this->load->view('blocks/paymentTrRow', ['draftInvoice' => 'clinic/appointment/draft_invoice_medicine/', 'data' => $appointment, 'discount' => $PatientDiscount, 'layout' => 'product_medicine'  ]);
				}else{
					$this->load->view('blocks/paymentTrRowTpa', ['draftInvoice' => 'clinic/appointment/draft_invoice_medicine/', 'data' => $appointment, 'discount' => $PatientDiscount, 'layout' => 'product_medicine'  ]);
				}		
			} else{ ?>
				<input type="hidden" name="payment[payment_mode][]" value="wallet" />
				<input type="hidden" name="payment[payment_method][]" value="wallet" />
				<input type="hidden" name="payment[transaction_id][]" value="<?= 'wallet_'.time() ?>" />
				<input type="hidden" name="payment[order_date][]" value="<?php echo date('Y-m-d'); ?>" />
				<input type="hidden" name="payment[transation_date][]" value="<?php echo date('Y-m-d'); ?>" />
				<td  colspan="8" class="text-right">	 
					<?php 
						$provide = pendingWalletCheck($walletPackage, $finalAmount, $outStanding);
						if( !$provide ){ 
							echo '<input type="submit"  name="pushOrder" class="btn btn-info text-light" value="Print Inoice & Push Order" id="create_invoice_link">';		
						}else{
							noteForInstallment($provide);
						} 
					?>
				</td>
		<?php }
		}else{ ?>
		<td  colspan="8" class="text-right">	 
		<input type="submit" name="pushOrder" class="btn btn-info" id="create_invoice_link" value="Push Order"  onclick="return confirm('Are you sure?')">
		<?php } ?>
		<?php echo form_close(); ?>
		</td>
		</tr>
		<?php }else{ ?>
		<tr>
		<th colspan="7" class="text-center">Medicine Bill is not exists</th>
	</tr>
	<?php } ?>
</table>
</div>
<?php } ?>
<!--End of No data//-->
<!--Paid  product invoice listing start//-->
<?php 
	 if(!empty($productBill)){ ?>
	 <h5>Product Invoice Details</h5>
      <table class="table table-striped table-bordered">
       <tr>
		<th>UHID</th>
		<th>Order ID</th>
		<th>Invoice Id</th>
		<th>Amount</th>
		<th>Date</th>
		<th>Actions</th>
      </tr>
		<?php 
		 foreach($productBill as $key=>$c){ ?>
		 <tr>
		 <td><?php echo $c['uhid']; ?></td>
		 <td><?php echo $c['order_id']; ?></td>
		 <td><?php echo $c['company_initials']; ?>-<?php echo $c['year']; ?>-<?php echo $c['month']; ?>-<?php echo $c['serial_no']; ?></td>
		  <td><?php echo $c['amount_with_tax']; ?></td>
		 <td><?php echo $c['created']; ?></td>
		 <td>
		 <a href="<?php echo site_url('clinic/invoice/view_detail/'.$c['id']); ?>" target="_blank" class="action-icon" title="Print"> <i class="zmdi zmdi-eye"></i></a>
		 <a href="<?php echo site_url('clinic/orders/invoice/'.$c['order_id']); ?>" target="_blank" class="action-icon"> <i class="zmdi zmdi-print"></i></a>
		 <?php $invoiceDate=date('Y-m-d', strtotime($c['created'].' + '.$configArr['invoice_locked_days'].' days')); 
		   if($invoiceDate>=date('Y-m-d')){ ?>
		   <a href="<?php echo site_url('clinic/orders/edit_order/'.$c['order_id']); ?>" target="_blank" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>
		   <?php 
		     }else{ echo " Edit Locked"; }
		   ?>
		 </td>
		 <tr>
		 <?php } ?>
    </table>
	 <?php } ?>
<!--  product invoice listing end//-->
<!--Free  product invoice listing start//-->
<?php if($groupId != TPAGROUPID){?>
<?php 
	 if(!empty($productOrder)){ ?>
	 <h5>Product Order Details</h5>
      <table class="table table-striped table-bordered">
       <tr>
	    <th>Order ID</th>
		<th>Medicine Name</th>
		<th>QTY</th>
		<th>Amount(₹)</th>	
		<th>Date</th>
		
      </tr>
		<?php 
		 foreach($productOrder as $key=>$c){ ?>
		 <tr>
		 <td><?php echo $c['order_id']; ?></td>
		 <td><?php echo $c['medicine_name']; ?></td>
		 <td><?php echo $c['qty']; ?></td>
		 <td><?php echo $c['total_with_gst']; ?></td>
		 <td><?php echo $c['created_at']; ?></td>
		 <tr>
		 <?php } ?>
    </table>
	 <?php } ?>
<?php } ?>	 
<!--  Free product invoice listing end//-->
</div>
<!--End of No data//-->
<?php include('confirm_all_edit_tpa_medicine_modal.php'); ?>
<?php include('confirm_medicine_modal.php'); ?>
<?php include('confirm_discount_modal.php'); ?>
<?php include('confirm_medicine_barcode_modal.php'); ?>
<?php include('confirm_open_free_medicine_modal.php'); ?>
 <!--JQuery-->
<script>
	$( ".datepicker" ).datepicker({
		dateFormat: "yy-mm-dd", 
		changeYear: true,
		yearRange: "-80:+0",
		changeMonth: true,
		maxDate: 0,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
	});


$("#chkAll").click(function () { 
	$("input[name='med_status_change']").prop("checked", this.checked);
});

$("#medicine_id").change(function () {
 $("#medicine_qty option:selected").prop("selected", false);
});
  
$("#medicine_qty").change(function () {
        var selQty = this.value;
		var medQty = $('#medicine_id').find(':selected').data('id');
		if(selQty>medQty){
          alert("Selected quantity not available in stock");
		  $("#medicine_qty option:selected").prop("selected", false);
		}
    });
$("#medicine_id").change(function(){
	var selValue = $('#medicine_id option:selected').data('id');
	  $("#medicine_qty").html(""); 
	if(selValue>0){ 
	var qtyValue=selValue>20 ? 20 : selValue; 
    for( var i = 1; i<=qtyValue; i++){
		$("#medicine_qty").append("<option value='"+i+"'>"+i+"</option>");
	   }	
	 }else{
	  $("#medicine_qty").html("<option value=''>--Select--</option>");	
	 }
  });	

$("#paid_medicine_id").change(function(){
	var selValue = $('#paid_medicine_id option:selected').data('id');
	  $("#paid_medicine_qty").html(""); 
	if(selValue>0){ 
	var qtyValue=selValue>20 ? 20 : selValue; 
    for( var i = 1; i<=qtyValue; i++){
		$("#paid_medicine_qty").append("<option value='"+i+"'>"+i+"</option>");
	   }	
	 }else{
	  $("#paid_medicine_qty").html("<option value=''>--Select--</option>");	
	 }
  });	
  
  $('#order_medicine_outer').on('click', '#cust_order_remove', function () { 
        var removeID=$(this).prop('class'); 
        $("#open_free_inner-"+removeID).remove();
      });
	  
  	$("#show_hidden_form").click(function (){ 
	$(".Medicine_total").hide();
	$("#add_order_medicine").show();
	});
   $("#add_order_product").click(function() { 
   var qty=$("#medicine_qty").val();
   var valueMedicine=$("#medicine_id").val();
   var addedmedid=$('#added_medicine_id_'+valueMedicine).val();
   var doctorID=$("#sel_doctor_id").val();
   var dosage=$("#dosage").val();
   var frequency=$("#frequency").val();
   var days=$("#med_days").val();
   var remark=$("#remark").val();
   var roomAttendantID=$("#room_attendant_id").val();
   var savedMed=$("#saved_med_id_"+valueMedicine).val();
   if(addedmedid!=valueMedicine && savedMed!=valueMedicine){
   if(valueMedicine>0 && qty>0 && days>0){
   $.ajax({
		url: "<?php echo base_url('clinic/ajaxdata/add_clinic_pharmacist_medicine') ?>",
		type: "get",
		dataType: "json",
		data: {medicine_id:valueMedicine,doctor_id:doctorID, "ci_csrf_token" : ""},
		beforeSend: function(){
		$("#preloader").show();
	   },
		success: function (response) {
			  if(response){   
  				  var medid=response['medicine']['id'];
				  var medName=response['medicine']['name'];
				  var medPrice=response['medicine']['price'];
				  var NewTotal=medPrice*qty;
				  var doctorID=response['doctor']['id'];
				  var doctorName=response['doctor']['name'];
				 var NewContent = '<div class="row mt-2 bg-light" id="open_free_inner-'+medid+'"><div class="col-md-2 mt-2"><input name="selected_medicine_id[]" type="hidden" id="added_medicine_id_'+medid+'" value="'+valueMedicine+'" /><input name="medicine_name[]" type="text" class="form-control" id="medicine_id" value="'+medName+'" disabled></div><div class="col-md-1 mt-2"><input name="qty['+medid+']" type="text" class="form-control" id="medqty" value="'+qty+'" readonly/></div><div class="col-md-2 mt-2"><input name="attendant_id['+medid+']" type="hidden" value="'+roomAttendantID+'" /><input name="doctor_id['+medid+']" type="hidden" value="'+doctorID+'" /><input name="doctor_name['+medid+']" type="text" class="form-control" id="medqty" value="'+doctorName+'" readonly /></div><div class="col-md-1 mt-2"><input name="dosage['+medid+']" type="text" class="form-control" id="dosage" value="'+dosage+'" readonly /></div><div class="col-md-1 mt-2"><input name="frequency['+medid+']" type="text" class="form-control" id="frequency" value="'+frequency+'" readonly /></div><div class="col-md-1 mt-2"><input name="days['+medid+']" type="text" class="form-control" id="days" value="'+days+'" readonly /></div><div class="col-md-2 mt-2"><input name="price[]" type="text" class="form-control" id="price" value="Rs. '+medPrice+' /item" disabled> <input name="remark['+medid+']" type="hidden" class="form-control" id="remark" value="'+remark+'" /></div><div class="col-md-2 mt-2"><input name="med_price" type="hidden" class="form-control" id="med_price_'+medid+'" value="'+NewTotal+'"><button type="button" title="Remove" id="cust_order_remove" class="'+medid+'"> <i class="fa fa-trash m-1"></i></button></div></div>';
                $("#order_medicine").append(NewContent);
            }
		},
		error: function(jqXHR, textStatus, errorThrown) {
		   console.log(textStatus, errorThrown);
		}
	});
   }else{
	     if(valueMedicine==''){
		    $("#paid_medicine_id").focus();
		  }
		 if(qty==''){
		    $("#paid_medicine_qty").focus();
		 }
		 if(days==''){
		    $("#days").focus();
		 }
   }
   }else{
	   alert('already added');
   }
});		



$(document).on('change', '#selectPatientPackage', function(){
		let val = $(this).children('option:selected').val();
		var baseUrl = window.location.href.split('?')[0];
		var newUrl = baseUrl + '?selectedPack=' + val;
		window.location.href = newUrl;
	})

$('.select_search').select2();

</script>
<script>
	 $( ".datepicker1" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		minDate: 0,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
	});
// function toggleColumn(type) {
//   const show = document.getElementById('toggle' + type.charAt(0).toUpperCase() + type.slice(1)).checked;
//   document.getElementById(type + 'Head').classList.toggle('d-none', !show);

//   const cells = document.querySelectorAll('.' + type + 'Col');
//   cells.forEach(cell => {
//     cell.classList.toggle('d-none', !show);
//   });
//    const colspanThs = document.querySelectorAll('.add-colspan');
//   colspanThs.forEach(th => {
//     let currentColspan = parseInt(th.getAttribute('colspan')) || 0;
//     th.setAttribute('colspan', show ? currentColspan + 1 : currentColspan - 1);
//   });
// }
function toggleColumn(types) {
  // Allow passing a single string or an array of types
  if (!Array.isArray(types)) {
    types = [types];
  }

  const show = document.getElementById('toggleMedicineInfo').checked;

  types.forEach(type => {
    // Toggle the header visibility
    const head = document.getElementById(type + 'Head');
    if (head) {
      head.classList.toggle('d-none', !show);
    }

    // Toggle each column cell
    const cells = document.querySelectorAll('.' + type + 'Col');
    cells.forEach(cell => {
      cell.classList.toggle('d-none', !show);
    });

    // Adjust colspan for each .add-colspan th
    const colspanThs = document.querySelectorAll('.add-colspan');
    colspanThs.forEach(th => {
      let currentColspan = parseInt(th.getAttribute('colspan')) || 0;
      th.setAttribute('colspan', show ? currentColspan + 1 : currentColspan - 1);
    });
  });
}
</script>
<script>
  // 1️⃣ Grab references once
  const form           = document.getElementById('medicineForm');
  const toggleCheckbox = document.getElementById('toggleMedicineInfo');

  // 2️⃣ Helper: clone or update one visible <input> into a hidden field
  function syncHiddenField(visible) {
    // Only run if the “toggleMedicineInfo” checkbox is checked:
    if (!toggleCheckbox.checked) return;

    const sourceId = visible.getAttribute('data-id');
    if (!sourceId) return;

    // Find any existing hidden <input class="clonedInput" data-source-id="…">
    const existing = form.querySelector(
      `input.clonedInput[data-source-id="${sourceId}"]`
    );

    if (existing) {
      existing.value = visible.value;
    } else {
      // Create a brand‐new hidden input with the same name (e.g. “expiry_date[171837][]”)
      const hidden = document.createElement('input');
      hidden.type = 'hidden';
      hidden.name = visible.name;
      hidden.value = visible.value;
      hidden.classList.add('clonedInput');
      hidden.setAttribute('data-source-id', sourceId);
      form.appendChild(hidden);
    }
  }

  // 3️⃣ Attach “change” listener to any non‐datepicker .outsideInput
  document.querySelectorAll('.outsideInput:not(.datepicker1)').forEach(input => {
    input.addEventListener('input', function () {
      syncHiddenField(this);
    });
    input.addEventListener('change', function () {
      syncHiddenField(this);
    });
  });
document.querySelectorAll('.outsideInput.datepicker1').forEach(input => {
  const $input = $(input);

  // Initialize only if not already initialized
  if (!$input.hasClass('hasDatepicker')) {
    $input.datepicker({
      dateFormat: 'dd-mm-yy',
      onSelect: function(dateText) {
        input.value = dateText;
        syncHiddenField(input);
      }
    });
  } else {
    // If already initialized, just set or override onSelect
    $input.datepicker('option', 'onSelect', function(dateText) {
      input.value = dateText;
      syncHiddenField(input);
    });
  }
});
  // 4️⃣ For datepicker fields, hook into onSelect so picking a date also syncs
  document.querySelectorAll('.outsideInput.datepicker1').forEach(input => {
    // If you are already initializing datepicker elsewhere, just set onSelect now:
    if ($(input).data('datepicker')) {
      // jQuery UI already initialized: attach onSelect
      $(input).datepicker('option', 'onSelect', function(dateText) {
        // When a date is chosen, update the visible value then clone
        input.value = dateText;
        syncHiddenField(input);
      });
    } else {
      // If you need to initialize datepicker yourself here, do it this way:
      $(input).datepicker({
        dateFormat: 'dd-mm-yy', // (or whatever format you use)
        onSelect: function(dateText) {
          // dateText is the new value
          input.value = dateText;
          syncHiddenField(input);
        }
      });
    }

    // In case something else calls change() on the datepicker input:
    input.addEventListener('change', function() {
		const invalidDates = ['30-11--0001', '00-00-0000', '', null, undefined];
		if (invalidDates.includes(this.value.trim())) {
		this.value = '';
		}

      syncHiddenField(this);
    });
  });

</script>
