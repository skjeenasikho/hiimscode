<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.8/js/select2.min.js" defer></script>
<script src= "https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"> </script>

<a href="<?php echo site_url('clinic/patient/details/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<?php  
$userGroupID=$this->session->userdata('group_id');
if( $userGroupID==2 || $userGroupID==5 || $userGroupID==7 || $userGroup==8 || $userGroupID==TPAGROUPID){
     $this->CI->load->model('Patient_attendant_model');
     $dataAttendant = $this->CI->Patient_attendant_model->get_by_patient_attendant($patient['id']);

?>
<div class="padding_10 float_right">
    <?php 
        if(count($dataAttendant) > 0){
    ?>
    <button type="button" class="btn btn-info text-white" id="show_hidden_form">Add Service</button>
    <?php } ?>
    <!-- Attendant button -->
    <?php 
        if(count($dataAttendant) < 1){
    ?> 
    <button type="button" class="btn btn-primary text-white ml-2" id="show_attendant_form">Add Attendant</button>
    <?php } ?>
</div>
<?php } ?>

<div class="clearfix"></div>
<div class="padding_10">
<?php 
   $groupId=$this->session->userdata('group_id');
   $this->CI->load->model('Registration_model');
   $patientArr = $this->CI->Registration_model->get_patient_registration($patient['patient_id']);

   $this->CI->load->model('Therapy_model');
   $dataTherapy = $this->CI->Therapy_model->get_attendant_patient_service_single_list($patient['id']);
   
   $this->CI->load->model('Patient_invoices_model');
   $attendantServiceBill = $this->CI->Patient_invoices_model->get_patient_attendant_tpa_services_invoices($patient['id']);
?>
<span><b>Patient:</b> <?php echo $patientArr['patient'].'('.$patientArr['contact_number'].')'; ?>  <b>Registeration Date:</b> <?php echo date("d-m-Y h:i A", strtotime($patient['created_at'])); ?></span>
</div>
<!--Form to save data-->
<div class="hidden_form" style="display:none;">
<?php echo form_open_multipart('clinic/patient/attendant_service_tpa_list/'.$patient['id'],array("class"=>"form-horizontal")); 
?>
<input type="hidden" name="alreadyAddedServices" value="<?= count($dataTherapy) ?>" />
<input type="hidden" name="patient_branch_id" id="patient_branch_id" value="<?php echo $patient['branch_id']; ?>">
<div class="card">
 <div class="card-body">  
 <div class="row">		
  <div class="col-md-12"> 
   <h5 class="font-20 mt-15 mb-1">Add Service</h5> 
    <div id="tab3" class="tab">
        <div id="registeration">
         <table id="addregisteration" width="100%">
           <tr class="clonetr2">
              <th> Service Category:</th>
              <th>Services:</th>
              <th>No of Service:</th>
              <!-- <th>Doctor:</th> -->
              <th>Time Slot:</th>
              <th>Remarks:</th>
            </tr>
            <tr class="addservices">
                <td>
                    <?php 
                        $this->CI->load->model('Therapy_model');
                        $serviceDataArr = $this->CI->Therapy_model->get_therapy_category_list($patient['branch_id']);
                    ?>
                    <select name="service_subcategory[]"  id="therapy_tpa_category" onchange="getcurrentvalue(this)" class="form-control cst-size therapy_category " required> 
                        <option value="">--Select--</option> 
                        <option value="room rent">Room rent</option> 
                    </select>
                </td>
                <td>
                  <select name="service_id[]"  id="therapy_tpa_id"  class="form-control therapy_id select_search" required> 
                    <option value="">--Select--</option> 
        	      </select> 
                </td>
                <td>
                    <select name="total_service[]"  id="total_therapy"  class="form-control cst-size" required> 
                        <option value="">--Select--</option>
                        <?php
                            for($i=1;$i<=10;$i++){
                                echo '<option value="'.$i.'">'.$i.'</option>';
                            }
                        ?>						
                    </select>
                </td>
                <?php /*
                <td>
                     <?php 
        			   $this->CI->load->model('Doctor_model');
        			    $dataArr = $this->CI->Doctor_model->get_branch_doctors($patient['branch_id']);
        			 ?>
        			 <select name="doctor_id[]"  id="doctor_id"  class="form-control cst-size" required> 
        				<option value="">--Select--</option> 
        				<?php 
            				 for($i=0;$i<count($dataArr);$i++) 
            				 {  
        				?> 
        				        <option value="<?=$dataArr[$i]['id']?>" <?php if($patient['doctor_id']==$dataArr[$i]['id']){ echo "selected";} ?>><?=$dataArr[$i]['name']?></option> 
        				<?php 
        				     } 
        				?> 
        			 </select>
                </td>
                 */ ?>
                <td>
                    <input type="datetime-local" id="time_slot" name="time_slot[]" value="<?php echo date("Y-m-d"); ?>" class="form-control cst-size">
                </td>
                <td>
                    <textarea name="remark[]" class="form-control cst-size" id="remark" rows="1"></textarea> 
                </td>
                
          </tr>
         </table>
         <button type="submit" class="btn btn-success" style="float:right;margin-top: 10px;">Save</button>
         <input type="button" class="addservice mt-3 text-info font-weight-bold" style="border: none; background: none; " value=" + Add More Service"/>
        </div>
    </div>
        
   </div>	 
 </div>
</div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->	
</div>
<!-- Attendant Form (hidden) -->
<div class="hidden_attendant_form" style="display:none; margin-top:15px;">
  <?php echo form_open_multipart('clinic/patient/add_attendant/'.$patient['id'], array("class"=>"form-horizontal")); ?>
    <input type="hidden" name="patient_id" value="<?php echo $patient['id']; ?>">
    <input type="hidden" name="uhid" value="<?php echo isset($patientArr['uhid']) ? $patientArr['uhid'] : ''; ?>">
    <input type="hidden" name="branch_id" value="<?php echo $patient['branch_id']; ?>">
    
    <div class="card">
      <div class="card-body">
        <h5 class="font-20 mt-15 mb-1">Add Attendant</h5>
        <div class="row">
          <div class="col-md-4">
            <label for="att_name">Name</label>
            <input type="text" name="name" id="att_name" class="form-control" required />
          </div>
          <div class="col-md-2">
            <label for="att_age">Age</label>
            <input type="text" name="age" id="att_age" maxlength="2" class="form-control"  oninput="this.value = this.value.replace(/[^0-9]/g, '');" title="Only numeric digits allowed"/>
          </div>
          <div class="col-md-2">
            <label for="att_gender">Gender</label>
            <select name="gender" id="att_gender" class="form-control">
              <option value="">--Select--</option>
              <option value="male">Male</option>
              <option value="female">Female</option>
              <option value="other">Other</option>
            </select>
          </div>
          <div class="col-md-4">
            <label for="att_address">Address</label>
            <input type="text" name="address" id="att_address" class="form-control" />
          </div>
        </div>
    <div class="row mt-3">
        <div class="col-md-2">
            <label for="att_contact">Phone No</label>
            <input type="text" name="contact_number" id="att_contact" class="form-control" />
        </div>        
        <div class="col-md-2">
            <label for="att_contact">Relation</label>        
            <select name="relation" id="relation" class="form-control" required>
                <option value="">-- Select --</option>
                <?php
                $relations = ['Father','Mother','Spouse','Brother','Sister','Son','Daughter','Relative','Other'];
                foreach ($relations as $r) {
                    $selected = set_value('relation', isset($attendant['relation']) ? $attendant['relation'] : '') == $r ? 'selected' : '';
                    echo "<option value='{$r}' {$selected}>{$r}</option>";
                }
                ?>
            </select> 
        </div>
    </div>                            
        <div class="row mt-3">
          <div class="col-md-12 text-right">
            <button type="submit" class="btn btn-success">Save Attendant</button>
            <button type="button" id="cancel_attendant" class="btn btn-secondary">Cancel</button>
          </div>
        </div>
      </div>
    </div>

  <?php echo form_close(); ?>
</div>
<!-- End Attendant Form -->

<!--Data display of branch-->       
<table class="table table-striped table-bordered" id="serviceList">
    <tr>
		<th>#</th>
		<th>Service</th>
		<th>Category</th>
		<th>Price</th>
		<th>Status</th>
		<th>Created Date</th>
		<th>Action</th>
    </tr>
	<?php  $srno=1;
	  $totalPrice=0;
	  foreach($dataTherapy as $c){ ?>
    <tr class="serviceListTr">
	    <td><?php echo $srno; ?></td>
		<td><?php echo $c['service_name'];?> </td>
		<td><?php echo ucfirst($c['service_category']); ?></td>
		<td><?php echo ucfirst($c['service_price']); ?></td>
		<td><span class="btn  btn-sm <?php if($c['status']=='completed') echo 'btn-success'; else echo 'btn-danger'; ?>"><?php echo ucfirst($c['status']); ?></span></td>
		<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?> </td>
        <td>
		<a id="therapy_del_<?=$c['id']?>" href="<?php echo site_url('clinic/patient/attendant_service_tpa_delete/'.$c['id']); ?>" onClick="therapy_delete(this.id); return false;" class="action-icon"> <i class="zmdi zmdi-delete"></i></a>
	    </td>		
    </tr>
	<?php $totalPrice+=$c['service_price']; $srno++; } ?>
	<?php if(!empty($totalPrice)){ ?>
	<tr><td colspan="4" style="text-align:right; font-weight:bold;">Total Price</td><td colspan="4" style="font-weight:bold;"><?php echo $totalPrice; ?></td></tr>
	<?php } ?>
</table>

<table class="table table-striped table-bordered" id="attendantList">
    <tr>
        <th>#</th>
        <th>Attendant Name</th>
        <th>Age</th>
        <th>Gender</th>
        <th>Address</th>
        <th>Relation</th>
        <th>Phone no</th>
        <th>Created Date</th>
        <th>Action</th>
    </tr>

    <?php
    $srno = 1;
    if (!empty($dataAttendant)) {
        foreach ($dataAttendant as $a) { ?>
            <tr class="attendantListTr">
                <td><?php echo $srno; ?></td>
                <td><?php echo ucfirst($a['name']); ?></td>
                <td><?php echo $a['age']; ?></td>
                <td><?php echo ucfirst($a['gender']); ?></td>
                <td><?php echo !empty($a['address']) ? ucfirst($a['address']) : '-'; ?></td>
                <td><?php echo !empty($a['relation']) ? ucfirst($a['relation']) : '-'; ?></td>
                <td><?php echo $a['contact_number']; ?></td>
                <td><?php echo date("d-m-Y h:i A", strtotime($a['created_at'])); ?></td>
                <td>
                    <a href="<?php echo site_url('clinic/patient/attendant_edit/' . $a['id']); ?>" class="action-icon">
                        <i class="zmdi zmdi-edit"></i>
                    </a>
                    <a id="attendant_del_<?= $a['id'] ?>" href="<?php echo site_url('clinic/patient/attendant_delete/' . $a['id']); ?>" onClick="attendant_delete(this.id); return false;" class="action-icon">
                        <i class="zmdi zmdi-delete"></i>
                    </a>
                </td>
            </tr>
        <?php
            $srno++;
        }
    } else { ?>
        <tr>
            <td colspan="8" class="text-center text-danger">No attendants found.</td>
        </tr>
    <?php } ?>
</table>


<div class="row">
    <!--  Pattient service listing start for Panel patient-->
    <div class="col-md-12 mt-5" >
        <?php
			$this->CI->load->model('Therapy_model');
			$AttendantExtraService = $this->CI->Therapy_model->get_attendant_patient_service($patient['id']);
            $UserGroupID = $this->session->userdata('group_id');
			if ($UserGroupID != 13) {
				?>
        <h5>Attendant bill </h5>
        <table class="table table-striped table-bordered">
            <tr>
                <th colspan="2">Services</th>
                <th>Category</th>
                <th>QTY/Days</th>
                <th>Total Amount</th>
                <th>Created Date</th>
            </tr>
            <?php
                    if (!empty($AttendantExtraService)) {
						$therapyTotalPrice = 0;
						foreach ($AttendantExtraService as $extraService) {
							?>
            <tr>
                <td colspan="2">
                    <?php echo $extraService['service_name'] . ' (Rs.' . $extraService['service_price'] . ')'; ?>
                </td>
                <td><?php echo $extraService['service_category']; ?></td>
                <td> <?php echo $extraService['service_price'] . " X " . $extraService['total']; ?> </td>
                <td> <?php echo $ServiceTotal = $extraService['total'] * $extraService['service_price']; ?> </td>
                <td><?php echo date("d-m-Y h:i A", strtotime($extraService['created_at'])); ?> </td>
            </tr>
            <?php $ServiceTotalPrice = $ServiceTotalPrice + $ServiceTotal;
						}
						?>
            <tr>
                <th colspan="4" class="text-right"> Total Amount (₹)</th>
                <td><span id="serviceTotal"><?php echo $ServiceTotalPrice; ?></span></td>
            </tr>
            <?php /*
            <tr>
                
                <th colspan="3" class="text-right">
                    <?php
								$dissParamsservice = array('patient_id' => $patient['id'], 'discount_type' => 'service', 'patient_type' => 'ipd');
								$PatientSerDiscountService = $this->CI->Patient_model->get_patient_discount($dissParamsservice);
                                $discount_ser_percentage_service = $PatientSerDiscountService['discount_percentage'];
								$discount_ser_fixed_service = $PatientSerDiscountService['discount_fixed'];
								$discount_ser_status_service = $PatientSerDiscountService['status'];
								?>
                    <?php if (!empty($discount_ser_status_service)) {
									if ($discount_ser_status_service == 'pending' || $discount_ser_status_service == 'cancel') {
										echo '<span class="text-danger">Discount Approval ' . ucfirst($discount_ser_status_service) . '</span>';
									} else {
										echo '<span class="text-success">Discount ' . ucfirst($discount_ser_status_service) . '</span>';
									}
								} else { ?>
                    <!-- <button type="button" class="btn btn-outline-info btn-sm servicePatientDiscount"
                        id="<?= //$patient['id'] ?>" data-from="account" data-type="service" data-toggle="modal"
                        data-target="#clickDiscountConfirmModal">Add Discount</button> -->
                    <?php } ?>
                </th> 
                <th class="text-right">
                    <?php $totalPrice = $ServiceTotalPrice; ?>
                    Discount <?php if (!empty($discount_ser_percentage_service))
									echo $discount_ser_percentage_service . "%"; ?> (₹)
                </th>
                <td><?php if (!empty($discount_ser_percentage_service)) {
								echo $totalPrice * ($discount_ser_percentage_service / 100);
							} else {
								echo $discount_ser_fixed_service;
							} ?>
                </td>
            </tr>
            */ ?>
            <tr>
                <th colspan="4" class="text-right"> Payable Amount (₹)</th>
                <td><?php if ($discount_ser_status_service == 'approved') {
								if ($discount_ser_percentage_service != '') {
									echo $totalPayable = $totalPrice - ($totalPrice * ($discount_ser_percentage_service / 100));
									//echo $totalPayable = $totalPrice - $totalDiscount ;
								}
								if ($discount_ser_fixed_service != '') {
									$totalPayable = $totalPrice - $discount_ser_fixed_service;
									echo $totalPayable;
								}
							} else {
								echo $totalPrice;
							}
							?> </td>
            </tr>
          
            <?php } else { ?>
            <tr>
                <th colspan="7" class="text-center">Service is not exists</th>
            </tr>
            <?php } ?>
            
            

             <?php if(!empty($AttendantExtraService)) {    ?>
                

            <!--Form start to appointment invoice data-->
            <?php echo form_open_multipart('clinic/patient/print_tpa_attendant_patient_service_bill/' . $patient['id'], array("class" => "form-horizontal", "target" => "_blank")); ?>
            <tr>
                <td colspan='5'></td>
                <td>
                    <label for="invoice_date" class="control-label">Invoice Date<span
                            class="text-danger">*</span></label><br>
                    <input type="text" name="invoice_date" value="<?php echo date('Y-m-d'); ?>"
                        class="form-control-static datepicker mb-3" id="invoice_date" readonly required> <br>
                    <input type="submit" name="submitInvoice" class="btn btn-info" value="Create & Print Invoice"
                        id="create_invoice_link" onclick="return confirm('Are you sure?')">
                </td>
            </tr>
            <?php echo form_close(); ?>
            <?php } ?>
        </table>
        <?php } ?>
    </div>    
</div>    
<div class="col-md-12 mt-5 pt-1" >
                    <?php
			if (!empty($attendantServiceBill)) { 
                
                
                ?>
        <h5>Service Invoice Details</h5>
        <table class="table table-striped table-bordered">
            <tr>
                <!-- <input type="checkbox" id="chkAll" /> -->
                <th>UHID</th>
                <th>Amount(₹)</th>
                <th>Invoice Id</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
            <?php //echo form_open_multipart('clinic/patient/print_all_service_bill/' . $patient['id'], array("class" => "form-horizontal", "target" => "_blank")); ?>
            <?php
				foreach ($attendantServiceBill as $key => $c) { 
                    $isDelete = $this->CI->Patient_model->is_tpa_invoice_softdeleted($c['id']);
                    ?>
            <tr>
                <td><?php echo $isDelete.'sevie'; echo $c['uhid']; ?></td>
                <td><?php echo $c['amount_with_tax']; ?></td>
                <td><?php echo $c['company_initials']; ?>-<?php echo $c['year']; ?>-<?php echo $c['month']; ?>-<?php echo $c['serial_no']; ?></td>
                <td><?php echo date("d-m-Y h:i A", strtotime($c['created'])); ?></td>
                <td>
                    <?php if ($c['status'] == 'cancelled') {
									echo '<span class="text-danger">Cancelled</span>';
								} else { 
                          if(isset($c['order_id']) && !empty($c['order_id'])){?>      
                    <a href="<?php echo site_url('clinic/invoice/tpa_attendant_service_export/' . $c['id']); ?>" target="_blank"
                        class="action-icon"> <i class="zmdi zmdi-print"></i></a>
                       <?php }else{
                        if (!$isDelete) {
                        ?>
                            <a href="<?php echo site_url('clinic/invoice/tpa_attendant_service_export/' . $c['id']); ?>" target="_blank"
                            class="action-icon"> <i class="zmdi zmdi-print"></i></a>
                        <?php }
                        }
                    } ?>
                     <a href="<?php echo site_url('clinic/patient/edit_attendant_bill_tpa/' . $c['id']); ?>" target="_blank"
                        class="action-icon"> <i class="zmdi zmdi-edit"></i></a>
                </td>
            </tr>
            <?php if ($c['discount_amount']) { ?>
            <tr>
                <td colspan="5">
                    <h5>Invoice Dicount Details</h5>
            </tr>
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
            <!-- <tr>
                <td><input type="submit" class="btn btn-info" value="Print All"
                        onClick="return patientAllInvoiceConfirm()"></td>
            </tr> -->
            <?php //echo form_close(); ?>
        </table>
        <?php } ?>

        </div>
<!--End of Data display of branch//--> 

<?php //include('therapy_completed_modal.php'); ?>
<?php include('confirm_delete_modal.php'); ?>

<script>
function therapy_delete(id){
	 var href = $('#'+id).attr('href');
	 $('#dataConfirmOK').attr('href', href);
	 $('#dataConfirmModal').modal({show:true});
	 return true;
}

function selectRefresh() {
$('.select_search').select2({
    //-^^^^^^^^--- update here
    tags: true,
    placeholder: "Select an Option",
    allowClear: true,
    width: '100%'
  });
}
	var rowIndex = 1;

$(document).on('change', 'select[name="total_service[]"]', function(){
    let count = $('#serviceList').find('.serviceListTr').length
    let qty   = 0;
    $('select[name="total_service[]"]').each(function(i, v){
            qty += parseInt( $(this).val() != '' && !isNaN($(this).val())?$(this).val(): 0);
    })
    let totalServices = parseInt(count) + parseInt(qty);
    if(totalServices > `<?= MAX_ADDABLE_SERVICES ?>`){
        $(this).val('');
        Swal.fire({ title: "Error", text: "You can only add up to 100 services.", icon: "error" });
    	return false;
    }
})

$(".addservice").click(function() {
    var newRow = $("<tr class='addservices_" + rowIndex + "'></tr>");
    var newCell1 = $("<select name='service_subcategory[]'  id='therapy_tpa_category_" + rowIndex + "' onchange='getcurrentvalue(this)' data-id='" + rowIndex + "' class=form-control cst-size therapy_category' required> <option value=''>--Select--</option><option value='room rent'>Room rent</option></select></td>");
    var newCell2 = $("<td><select name='service_id[]'  id='therapy_tpa_id_" + rowIndex + "'  class='form-control therapy_id select_search' required> <option value=''>--Select--</option> </select></td>");
    var newCell3 = $("<td><select name='total_service[]'  id='total_therapy_" + rowIndex + "'  class='form-control cst-size' required> <option value=''>--Select--</option> <?php for($i=1;$i<=10;$i++){ echo '<option value='.$i.'> '.$i.' </option>'; } ?> </select></td>");
    <?php /* var newCell4 = $("<td><select name='doctor_id[]'  id='doctor_id_" + rowIndex + "'  class='form-control cst-size' required> <option value=''>--Select--</option> <?php for($i=0;$i<count($dataArr);$i++) { ?>  <option value='<?=$dataArr[$i]["id"]?>' <?php if($patient['doctor_id']==$dataArr[$i]['id']){ echo 'selected';} ?>><?=$dataArr[$i]['name']?></option> <?php  }  ?> </select></td>");
     */ ?>
    var newCell5 = $("<td><input type='datetime-local' id='time_slot_" + rowIndex + "' name='time_slot[]' value='<?php echo date("Y-m-d"); ?>' class='form-control cst-size'></td>");
    var newCell6 = $("<td> <textarea name='remark[]' class='form-control cst-size' id='remark_" + rowIndex + "' rows='1'></textarea></td>");
    var newCell7 = $("<td> <i class='fa fa-trash-o' id='trsh_data_" + rowIndex + "' onclick='SomeDeleteRowFunction(this);' style='font-size:24px'></i></td>");
    newRow.append(newCell1);
    newRow.append(newCell2);
    newRow.append(newCell3);
    //newRow.append(newCell4);
    newRow.append(newCell5);
    newRow.append(newCell6);
    newRow.append(newCell7);
    $("#addregisteration").append(newRow);
    selectRefresh();
  rowIndex++;
});

$(document).ready(function() {
    selectRefresh();
});

function getcurrentvalue(del){
    var category = $(del).val();
    var count_id = $(del).attr('data-id');
    	if(category!=''){
		   $.ajax({
				url: "<?php echo base_url('clinic/ajaxdata/get_tpa_therapy_by_category') ?>",
				type: "get",
				dataType: "json",
				data: {category:category, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
				success: function (response) {
				if(response){
					  //console.log(response);
					  $("#therapy_tpa_id_"+ count_id).html("<option value=''>--Select--</option>");
					  var arraylen = response.length;
					  for( var i = 0; i<arraylen; i++){
					    var id = response[i]['id'];
					    var medicine_name = response[i]['medicine_name'];
					    $("#therapy_tpa_id_"+ count_id).append("<option value='"+id+"'>"+medicine_name+"</option>");
					 }
				  }else{
				   $("#therapy_tpa_id_"+ count_id).html("<option value=''>--Select--</option>");
				  }
		   	    },
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});
		}	
}


function SomeDeleteRowFunction(btndel) {
    if (typeof(btndel) == "object") {
        $(btndel).closest("tr").remove();
    } else {
        return false;
    }
}

// Attendant form toggle
$(document).ready(function(){
  // show/hide attendant form
  $('#show_attendant_form').on('click', function(){
    // hide service form if visible
    $('.hidden_form').hide();
    $('.hidden_attendant_form').toggle();
    // scroll to attendant form
    $('html, body').animate({ scrollTop: $('.hidden_attendant_form').offset().top - 60 }, 300);
  });

  // cancel attendant
  $('#cancel_attendant').on('click', function(){
    $('.hidden_attendant_form').hide();
  });

  // If you want to hide attendant form when clicking show_hidden_form
  $('#show_hidden_form').on('click', function(){
    $('.hidden_attendant_form').hide();
  //  $('.hidden_form').toggle();
   // $('html, body').animate({ scrollTop: $('.hidden_form').offset().top - 60 }, 300);
  });

  // Basic client-side validation before submitting attendant form
  $('.hidden_attendant_form form').on('submit', function(e){
    var name = $('#att_name').val().trim();
    if(name === ''){
      e.preventDefault();
      alert('Please enter attendant name.');
      $('#att_name').focus();
      return false;
    }
    // allowed to submit — server should still validate.
  });
});
function attendant_delete(id) {
    if (confirm("Are you sure you want to delete this attendant?")) {
        window.location.href = $('#' + id).attr('href');
    }
}
</script>