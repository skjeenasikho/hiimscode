<?php 
$panels = ['TPA', 'TPA (Private Insurance)'];
$groupId=$this->session->userdata('group_id');
$dischargeArr = $this->CI->Patient_model->get_discharge_patient_details($patient['id']);
//if($groupId != TPAGROUPID){
if (!in_array($patient['patient_panel'], $panels, true)) {	
if(empty($dischargeArr)){
?>
<a  href="<?php echo site_url('clinic/patient/details/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<?php 
}else{ ?>
<a  href="<?php echo site_url('clinic/patient/discharge_details/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<?php } 
}
if(in_array($patient['patient_panel'], $panels)) {
//if($groupId == TPAGROUPID){?>
<a href="<?php echo site_url('clinic/patient/bill_tpa/' . $patient['id']); ?>" class="btn btn-info mb-10"><i
        class="arrow_left"></i>Back to Bill</a>
<div class="clearfix"></div>        
<a href="<?php echo site_url('clinic/patient/details/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back to detail</a>        
<?php }
$userGroupID=$this->session->userdata('group_id');
$branchId=$this->session->userdata('login_branch'); 
?>
<div class="padding_10 float_right">
<?php if(empty($dischargeArr) && $patient['type']=='ipd'){ 
	if (!in_array($patient['patient_panel'], $panels, true)) {
	//if(($groupId != TPAGROUPID)){
	 ?>
<button type="button" class="btn btn-info" id="show_open_medicine_hidden_form">Add Open Free Medicine</button>
<?php } ?>
<?php } ?>
<?php //if($groupId == TPAGROUPID){

if (in_array($patient['patient_panel'], $panels)) {
	//if($patient['patient_panel']=='TPA' || $patient['patient_panel']=='TPA (Private Insurance)'){
?>
<button type="button" class="btn btn-info text-light medicineDropDown" iswallet="1" >Add Medicine</button>
<?php } ?>
<?php //if(($groupId != TPAGROUPID)){
if (!in_array($patient['patient_panel'], $panels, true)) {
	?>
<button type="button" class="btn btn-info text-light medicineDropDown" iswallet="1" id="add_medicine">Add Medicine</button>
<button type="button" class="btn btn-info text-light medicineDropDown" iswallet="0" id="add_non_medicine">Add Non Medicine</button>
<?php } ?>
</div>
<div class="clearfix"></div>
<div class="padding_10">
<?php
$this->CI->load->model('Registration_model');
$patientAgDetails = $patientArr = $this->CI->Registration_model->get_patient_registration($patient['patient_id']);
   
$this->CI->load->model('Configuration_model');
$configArr = $this->CI->Configuration_model->get_configuration();
$userPreviousEntryPermission = $this->CI->Configuration_model->get_user_previous_entry_permission();
   ?>
<span><b>Patient:</b> <?php echo $patientArr['patient'].'('.$patientArr['uhid'].')'; ?>  <b>Registeration Date:</b> <?php echo date("d-m-Y h:i A", strtotime($patient['created_at'])); ?></span>
<?php 
	$arogyaCoins = coins($patientArr); 
	echo $arogyaCoins['html'];
?>
</div>
<?php
$CI =& get_instance();
$CI->load->model('Branch_model');

$branchName = '';
if (!empty($patientArr['branch_id'])) {
    $branch = $CI->Branch_model->get_branch($patient['branch_id']);
    if (!empty($branch)) {
        $branchName = $branch['name'];
    }
}
$CI =& get_instance();
$group_id = $CI->session->userdata('group_id');
$paymentTypeMap = [
    16 => 'medicine_order_fee',
    25 => 'service_order_fee',
    13 => 'consultancy_fee',
];
$paymentType = isset($paymentTypeMap[$group_id]) ? $paymentTypeMap[$group_id] : '';
?>
<script>
    var UHID          = "<?php echo $patientArr['uhid']; ?>";
    var patientName   = "<?php echo addslashes($patientArr['patient']); ?>";
    var patientPhone  = "<?php echo $patientArr['contact_number']; ?>";
    var payableAmount = "<?php echo $payableAmount; ?>";
    var branch        = "<?php echo $branchName; ?>";
    var paymentType   = "<?php echo $paymentType; ?>";
    var reference_id     = "<?php echo $patient['id']; ?>";
    var reference_type   = "patient";
</script>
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
	   <input type="hidden" name="medBranchId" id="medBranchId" value="<?=$branch['branch_user']?>">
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
				<option value="<?=$dataArr[$i]['id']?>" data-id="<?=$dataArr[$i]['remaining_quantity']?>"  data-product-id="<?=$dataArr[$i]['product_id']?>"><?=ucfirst($dataArr[$i]['name'])?></option> 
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
        					<option value="<?=$dataArr[$i]['id']?>" data-id="<?=$dataArr[$i]['remaining_quantity']?>" data-product-id="<?=$dataArr[$i]['product_id']?>"><?=ucfirst($dataArr[$i]['name'])?></option> 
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
        						<option value="<?=$dataArr[$i]['id']?>"  data-id="<?=$dataArr[$i]['remaining_quantity']?>" data-product-id="<?=$dataArr[$i]['product_id']?>">
        						<?=ucfirst($dataArr[$i]['name'])?></option>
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
	<?php echo form_open_multipart('clinic/patient/medicine/'.$patient['id'],array("class"=>"form-horizontal")); ?>
	<div class="order_medicine ml-4" id="order_medicine"></div>
	<button type="submit" id="add_order_medicine" class="btn btn-success mt-1" style="display:none;">Save All</button>
	<?php echo form_close(); ?>
	</div>
	</td></tr>
	<?php  
	 $this->CI->load->model('Medicine_model');
	 $dataMedicine = $this->CI->Medicine_model->get_patient_medicine_list($patient['id']);
	 $price_with_gst=0;
	 $medQty=0;
	foreach($dataMedicine as $c){ 
	if (in_array($patient['patient_panel'], $panels)) {
	 //if(($groupId == TPAGROUPID)){	
		$invoic_order_id =$c['invoice_id'];
	}else{
		$invoic_order_id =$c['order_id'];
	}
	if(empty($invoic_order_id)){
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
			//   $this->session->userdata('group_id')==TPAGROUPID){
	      if($this->session->userdata('group_id')==14 || $this->session->userdata('group_id')==16 ||  
		in_array($patient['patient_panel'], $panels)) {	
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
		 <!--a href="<?php //echo site_url('clinic/patient/medicine_edit/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a--> 
		  <a href="<?php echo site_url('clinic/patient/remove_medicine/'.$c['id']); ?>" onclick="return confirm('Are you sure you want to delete?');" class="action-icon"> <i class="zmdi zmdi-delete"></i></a> 
		 <?php } ?>
		 </td>		
    </tr>
	<?php }  } ?>
	<tr class="Medicine_total">
	<?php 
	//$this->session->userdata('group_id')==TPAGROUPID){ 
	if($this->session->userdata('group_id')==14 || $this->session->userdata('group_id')==16  || 
	in_array($patient['patient_panel'], $panels)) {	
		?>
	<td>
	<button type="button" class="btn btn-outline-warning mb-2 mr-2" id="<?=$c['id'];?>" data-toggle="modal" onClick="patientAllMedicineConfirm()"><i class="fa fa-arrow-circle-right"></i></i></button>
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

$opedFreeMedicine = $this->CI->Medicine_model->get_patient_open_medicine_list($patient['id']);
?>
<?php //if(($groupId != TPAGROUPID)){
	if (!in_array($patient['patient_panel'], $panels, true)) {
	?>
<div class="col-md-12 mt-5 mb-5" style="border:2px solid; background:#f1f3fa;"> 
<h5>Patient Open Free medicine Details</h5>
<!--Data display of branch-->       
<table class="table table-striped table-bordered tbl_medicine">
    <tr>
	  <th>Medicine</th>
		<th>QTY</th>
		<th>Doctor</th>
		<th>Dosage</th>
		<th>Frequency</th>
		<th>Days</th>
		<th>Type</th>
		<th>remark</th>
		<th>Status</th>
		<th>Date</th>
        <th>Action</th>		
    </tr>
	<?php 
	 if(!empty($opedFreeMedicine)){ 
	  foreach($opedFreeMedicine as $openMedicine){ ?>
	<tr>
	  <td><?php echo $openMedicine['medicine_name']; ?></td>
	  <td><?php echo $openMedicine['qty']; ?></td>
	  <td><?php echo $openMedicine['doctor_name']; ?></td>
	  <td><?php echo $openMedicine['dosage']; ?></td>
	  <td><?php echo $openMedicine['frequency']; ?></td>
	  <td><?php echo $openMedicine['days']; ?></td>
	  <td><?php echo ucfirst($openMedicine['patient_type']); ?></td>
	  <td><?php echo $openMedicine['remark']; ?></td>
	  <td>
	  <?php if($openMedicine['status']=="pending" && $this->session->userdata('group_id')==16){ ?>
		   <button type="button" class="btn btn-outline-warning mb-2 mr-2" id="<?=$openMedicine['id'];?>" data-toggle="modal" data-target="#openFreeMedicineConfirmModal" onClick="patientOpenFreeMedicineConfirm(this.id)"><i class="ti-shine"></i> <?php echo ucfirst($openMedicine['status']); ?></button>
	  <?php }else{ 
	           if($openMedicine['status']=="pending"){
			     echo '<button type="button" class="btn btn-outline-warning"><i class="ti-shine"></i> '.ucfirst($openMedicine['status']).'</button>';
			    }else{			   
	             echo '<button type="button" class="btn btn-outline-success"><i class="ti-check"></i> '.ucfirst($openMedicine['status']).'</button>';
			    }
	        } ?>
	   </td>
	  
	  <td><?php echo date("d-m-Y h:i A", strtotime($openMedicine['created_at']));  ?></td>
	   <td>
		 <?php if($openMedicine['status']=="pending"){ ?>
		 <a href="<?php echo site_url('clinic/patient/open_free_medicine_edit/'.$openMedicine['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a> 
		 <a href="<?php echo site_url('clinic/patient/open_free_medicine_delete/'.$openMedicine['id']); ?>" class="action-icon" onclick="return confirm('Are you sure?');"> <i class="zmdi zmdi-delete"></i></a> 
		 <?php }else{ echo 'N/A'; } ?>
		 </td>	
	<tr>
	  <?php } 
	 }	  ?>
</table>	
</div>
<?php

}

?>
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
	 
	    
	 $medicine_priduct_ids = [];
	 if($nonProductMedicine){
	    $appointment = $patient;
	    include APPPATH . 'views/blocks/AddNonProduct.php';
	  }
	if (!in_array($patient['patient_panel'], $panels, true)) {  
	//if($groupId != TPAGROUPID){	  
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
		$medicine_priduct_ids[] = $medicine['product_id'];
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
	  $productP = $orignalAmount = $productTotalPrice = $productTotalPrice + $withoutGSTotal;	   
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
				if($discount_status == 'pending') {
					echo '<a href="javascript:;" data-url="Discount_approval/discount_approvers" data-id="' . $PatientDiscount['id'] . '" class="action-icon customPopup ml-1" title="View approver"> <i class="zmdi zmdi-eye"></i></a>';
				}
			}else{
            	echo '<span class="text-success">Discount '.ucfirst($discount_status).'</span>';
			} 
	     }else{ 
			 /*<button type="button" class="btn btn-outline-info btn-sm servicePatientDiscount"  data-from="pharma" data-type="product" id="<?= $patient['id']?>" data-toggle="modal" data-target="#clickDiscountConfirmModal">Add Discount</button>*/
			?>  
		  <a href='javascript:;' class="btn btn-outline-info customPopup" data-url="admin/Discount_approval/discount_popup" data-id="<?=  htmlspecialchars(json_encode(['patient_discount_id' => $patient['id'], 'patient_discount_type' => 'product', 'total_amount' => $productTotalPrice??0 ,  'discount_from' => 'pharma', 'patient_type' => (segment(2) == 'appointment'?'opd': 'ipd'  )])) ?>" >Add Discount</a>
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
		         if($discount_percentage) {  
				    $totalPayableAmt = $totalPayable= $productTotalPrice - ($productTotalPrice * ($discount_percentage / 100));
		 	        echo $totalPayable;
				   //echo $totalPayable = $productTotalPrice - $totalDiscount ;
				 } else {  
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
	  <?php 
	 if (!in_array($patient['patient_panel'], $panels, true)) { 
	  //if($groupId != TPAGROUPID){
	   ?>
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
				if (!in_array($patient['patient_panel'], $panels, true)) {
				//if($groupId != TPAGROUPID){
				if( (!isset($GET_Arogya['__arogya_apply']) || !$GET_Arogya['__arogya_apply']) || $outStanding > 0  ){
					$this->load->view('blocks/paymentTrRow', ['draftInvoice' => 'clinic/appointment/draft_invoice_medicine/', 'data' => $appointment, 'discount' => $PatientDiscount, 'layout' => 'product_medicine', 'medicine_priduct_ids' => $medicine_priduct_ids]);
				}else{ ?>
					<td colspan="8" class="text-right">
						<input type="hidden" name="payment[payment_mode][]" value="arogya_points" />
						<input type="hidden" name="payment[payment_method][]" value="arogya_points" />
						<input type="hidden" name="payment[transaction_id][]" value="<?= 'arogya_'.time() ?>" />	
						<input type="hidden" name="payment[order_date][]" value="<?php echo date('Y-m-d'); ?>" />
						<input type="hidden" name="payment[transation_date][]" value="<?php echo date('Y-m-d'); ?>" />
						<input type="submit"  name="pushOrder" class="btn btn-info text-light" value="Print Inoice & Push Order" id="create_invoice_link">
					</td>
				<?php }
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
<?php 
if (!in_array($patient['patient_panel'], $panels, true)) {
//if($groupId != TPAGROUPID){
?>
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
<?php include('confirm_all_medicine_modal.php'); ?>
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

  /** Pos Machine */

		$(document).delegate('.payment_method', "change", function() {    
            var val 		= $(this).val();
			var layout_id   = $(this).attr('data-layout');
			var formid 		= $(this).parent().parent().parent().parent().parent().find('form').attr('id');

			//console.log('layout_id',layout_id,'formid',formid);

            if(val == 'razarpay_pos_mancine'){
                $("#order_payment_mode_"+layout_id).val('online').change();
                $("#orderbtn_"+layout_id).hide();
                $("#Razarpaybtn_"+layout_id).show();
                //$("#"+formid).removeAttr('target');
            }else{
                $("#orderbtn_"+layout_id).show();
                $("#Razarpaybtn_"+layout_id).hide();
                //$("#"+formid).attr('target','_blank');
            }
        });

        $(document).delegate(".pushOrder", "click", function() {
			var layout_id 	= $(this).attr('data-layout');



            let isValid 	= true;

            $("#paymentContainer").find("input[required], select[required]").each(function() {
                // Skip fields inside hidden `.addMoreFields` elements
                if ($(this).closest(".addMoreFields").css("display") === "none") {
                    return; // Skip this field
                }

                if ($(this).val().trim() === "") {
                    isValid = false;

                    //console.log('obj', $(this));
                    // Highlight the field with a red border
                    $(this).css("border", "1px solid red");

                    // Add or show the error message
                    if (!$(this).next(".error-message").length) {
                        $(this).after('<span class="error-message" style="color: red; font-size: 12px;">This field is required</span>');
                    }
                } else {
                    // Reset the border and hide the error message if valid
                    $(this).css("border", "");
                    $(this).next(".error-message").remove();
                }
            });


            if (isValid) {
                if (confirm("Are you sure?")) {
                    // Add your action logic here
					var payment_type;
                    var payment_method = $("#payment_method_"+layout_id).val();
                    if(payment_method == 'razarpay_pos_mancine'){
                        var amount = $("#amount_"+layout_id).val();

						if(layout_id == 'non_product_medicine'){
							payment_type = 'non_medicine_order_fee';
						}else{
							payment_type = 'medicine_order_fee';
						}
                        RazarpayPosMachineInitiated(amount,layout_id,payment_type);
                    }
                } else {
                    console.log("Action cancelled.");
                }
            }
        });



        function RazarpayPosMachineInitiated(amount,layout_id,payment_type){
            
            var payment_method     = $("#payment_method_"+layout_id).val();
            var amount          	= amount;
            var branch_id       	= "<?php echo $appointment['branch_id'] ? $appointment['branch_id'] : $patient['branch_id']; ?>";
            var uhid       			= "<?php echo $appointment['uhid'] ? $appointment['uhid']: $patient['uhid']; ?>";
            var contact_number      = "<?php echo $patientArr['contact_number']; ?>";
            var appointment_id      = "<?php echo $appointment['id'] ? $appointment['id'] : $patient['id']; ?>";
            <?php /*var payment_type      	= "<?php echo $payment_type ? $payment_type : "medicine_order_fee"?>"; */ ?>
            var patient_type      	= "<?php echo $type; ?>";

            $.ajax({
                url: "<?php echo base_url('admin/ajaxdata/generate_pos_manchine_service_request') ?>",
                type: "post",
                //dataType: "json",
                data: {'payment_method':payment_method, "ci_csrf_token" : "","amount":amount,"branch_id":branch_id,"uhid":uhid,"contact_number":contact_number,"appointment_id":appointment_id,'payment_type':payment_type,'patient_type':patient_type},
                success: function(response) {

                    console.log('response',response);
                    if (response.error) {
                        Swal.fire({
                            title: "Payment Request Failed",
                            text:  response.error,
                            icon: "error"
                        })
                    } else if (response.success) {

                        let p2pRequestId 	= response.p2pRequestId;

                        let paymentCheckInterval = setInterval(function() {
                            // Use the promise and handle success and failure
                            check_pos_manchine_payment_status(p2pRequestId, payment_method, amount, branch_id,appointment_id,payment_type,patient_type)
                                .then(function(responsedata) {
                                                
                                    if (typeof responsedata === 'string') {
                                        var jsonResponse = JSON.parse(responsedata); 
                                        if (jsonResponse) {
                                            let resultInfo 					= jsonResponse.status;
                                            let txnId 						= jsonResponse.txnId;
                                            let abstractPaymentStatus 		= jsonResponse.abstractPaymentStatus;

                                            if (abstractPaymentStatus === 'SUCCESS') {
                                                // Cancel the interval when payment is successful
                                                clearInterval(paymentCheckInterval);

                                                $('#countdownModal_'+layout_id).modal('hide');
                                                $("#transaction_id_"+layout_id).val(txnId);
                                                $("#payment_payload_"+layout_id).val(responsedata);
                                                Swal.fire({
                                                    title: "Payment successfully captured.",
                                                    text: '',
                                                    icon: "success",
                                                    timer: 5000, // 5 seconds
                                                    timerProgressBar: true, // Show progress bar for the timer
                                                    willClose: () => {
                                                        // Automatically submit the form when the alert closes
														if(layout_id == 'product_medicine'){
															$("#medicineForm").submit();   
														}else if(layout_id == 'non_product_medicine'){
															$("#nonmedicineForm").submit();   
														}

														// if form is submit then 1 sec the main page reload
														setTimeout(function () {
															window.location.reload();
														}, 2000);
                                                 }
                                                });
                                            }else if (abstractPaymentStatus == 'FAILED') {
                                                // Cancel the interval when payment fails
                                                clearInterval(paymentCheckInterval);
                                                Swal.fire({
                                                    title: "Payment Failed",
                                                    text: responsedata.errorMessage,
                                                    icon: "error",
                                                    timer: 3000, // 5 seconds
                                                    timerProgressBar: true, // Show progress bar for the timer
                                                    willClose: () => {
                                                        window.location.reload();
                                                    }
                                                }).then((result) => {
                                                    if (result.isConfirmed) {
                                                        window.location.reload();
                                                    }
                                                });
                                                $('.countdownModal').modal('hide');
                                            } 
                                        }
                                    }
                                })
                                .catch(function(error) {
                                    console.log('Error:', error);
                                    // Handle the error here
                                });
                        }, 10000); // 10000 milliseconds = 10 seconds


                        if (response.success && p2pRequestId !='') {
                            Swal.fire({
                                title: "Payment has been initiated",
                                text: " Kindly complete the process at your earliest convenience.",
                                icon: "success",
                                timer: 2000, // 5 seconds
                                timerProgressBar: true, // Show progress bar for the timer
                                willClose: () => {
                                    showCountdownModal();
                                }
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    showCountdownModal();
                                }
                            });

                        } else {
                            Swal.fire({
                                title: "Payment Request Failed",
                                text: resultInfo.resultMsg,
                                icon: "error"
                            })
                        }
                    } else {
                        Swal.fire({
                            title: "Payment Request Failed",
                            text: response.message,
                            icon: "error"
                        })
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    alert("AJAX Error: " + textStatus + ": " + errorThrown);
                }
            });
        }


        function check_pos_manchine_payment_status(origP2pRequestId, val, amount, branch_id,appointment_id,payment_type,patient_type) {
            return new Promise(function(resolve, reject) {
                $.ajax({
                    url: "<?php echo base_url('admin/ajaxdata/generate_pos_manchine_payment_status') ?>",
                    type: "post",
                    data: {
                        'payment_method': val,
                        "ci_csrf_token": "",
                        "amount": amount,
                        "branch_id": branch_id,
                        "origP2pRequestId": origP2pRequestId,
                        "appointment_id": appointment_id,
                        "payment_type": payment_type,
                        "patient_type": patient_type,
                    },
                    success: function(response) {
                        resolve(response); // Resolve the promise with the response
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        reject("AJAX Error: " + textStatus + ": " + errorThrown); // Reject the promise if there's an error
                    }
                });
            });
        }


        

        let countdownInterval;

        function showCountdownModal() {
		const countdownTime = 170;
		let timeLeft = countdownTime;

		$('.countdownModal').modal({
			backdrop:'static',
			keyboard: false  
		});

		clearInterval(countdownInterval);

		countdownInterval = setInterval(() => {
			if (timeLeft <= 0) {
				clearInterval(countdownInterval);
					$('.countdownModal').modal('hide');
				} else {
					timeLeft--;
					updateCountdown(timeLeft, countdownTime);
				}
			}, 1000);
        }

        function updateCountdown(timeLeft, countdownTime) {
            const minutes = Math.floor(timeLeft / 60);
            const seconds = timeLeft % 60;
            $('.countdownTimer').text(
                `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`
            );

            // Progress percentage increases from 0% to 100%
            const progressPercentage = ((countdownTime - timeLeft) / countdownTime) * 100;
            $('.progressBar').css('width', `${progressPercentage}%`);
        }
        /** Pos Machine */

        $(document).on('click', '.retry-button', function() {
            var amount 		= $(this).attr('data-amount');
			var layout_id 	= $(this).attr('data-layout');
            $("#order_payment_mode_"+layout_id).val('online');
            $("#payment_method_"+layout_id).val('razarpay_pos_mancine');
            $("#amount_"+layout_id).val(amount);
            $("#orderbtn_"+layout_id).hide();
            $("#Razarpaybtn_"+layout_id).show();
		});
        
		$(document).on('click', '.addpaymenttoorder-btn', function() {
			var amount 				= $(this).attr('data-amount');
			var layout_id 			= $(this).attr('data-layout');
			var razarpay_receipt 	= $(this).attr('data-razarpay_receipt');
			var transaction_id 	= $(this).attr('data-transaction_id');
            $("#order_payment_mode_"+layout_id).val('online');
            $("#payment_method_"+layout_id).val('razarpay_pos_mancine');
            $("#amount_"+layout_id).val(amount);
            $("#orderbtn_"+layout_id).show();
            $("#Razarpaybtn_"+layout_id).hide();
			$("#payment_payload_"+layout_id).val(razarpay_receipt);
			$("#transaction_id_"+layout_id).val(transaction_id);
			$("#upload_receipt_"+layout_id).removeClass('d-none');
		});

/** Pos Machine */
$("#add_medicine, #add_non_medicine").click(function () {
        var patientBranch = "<?php echo $patient['branch_id']; ?>";
        var LoginBranch   = "<?php echo $branchId; ?>";
       if(patientBranch!=LoginBranch){
        alert('The patient belongs to a different branch! please raise revisit in portal');
        return false;
       }
   });

   async function checkMedicine() {

		var branchID = $("#medBranchId").val();
		var productIds = <?= json_encode($medicine_priduct_ids) ?>;
		var appointment = <?= $patient['id'] ?>;

		// console.log("Checking medicine stock:", branchID, productIds);

		// Get realtime stock
		const response = await getProductQuantityMultiple(
			productIds,
			branchID
		);

		// console.log("Final Multiple Quantity Response:", response);

		if (!response || !response.data) {
			return false;
		}

		// Check cart quantity against realtime quantity
		const result = await $.ajax({
			url: "<?= base_url('admin/Ajaxdata/checkMedicineStock') ?>",
			type: "POST",
			dataType: "json",
			data: {
				appointment_id: appointment,
				stock_data: JSON.stringify(response.data)
			}
		});

		// console.log("Stock Check:", result);

		if (result.status && result.items.length > 0) {

			var unavailableItems = result.items;

			let html = `
				<div style="text-align:left; font-size:13px;
					color:#555; max-height:300px; overflow-y:auto;
				">
			`;

			$.each(unavailableItems, function(index, item) {

				let isOutOfStock = parseInt(item.available_qty) <= 0;

				html += `
					<div style="padding:10px 12px; margin-bottom:8px;
						border:1px solid #e5e5e5; border-radius:6px; background:#fafafa;
					">
						<div style="font-size:13px; font-weight:600;
							color:#333; margin-bottom:5px;
						">
							${item.product_name}
						</div>

						<div style="display:flex; gap:18px;
							font-size:12px; color:#666;
						">
							<span>
								Required:
								<strong style="color:#333;">${item.added_qty}</strong>
							</span>

							<span>
								Available:
								<strong style="color:${isOutOfStock ? '#dc3545' : '#d97706'};">
									${item.available_qty}
								</strong>
							</span>
						</div>

						<div style="margin-top:5px; font-size:12px;
							color:#dc3545;
						">
							${item.message}
						</div>
					</div>
				`;

			});

			html += `
				</div>

				<div style="margin-top:8px; padding:7px 10px; background:#fff8e1;
					border-radius:5px; font-size:14px; color:#795548; text-align:left;
				">
					Please update the medicine quantity before continuing.
				</div>
			`;

			await Swal.fire({
				title: 'Medicine Stock Changed',
				html: html,
				confirmButtonText: 'OK',
				allowOutsideClick: false
			});

			return false;
		}

		// Stock is OK
		return true;
	}
</script>
