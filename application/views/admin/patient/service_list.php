<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.8/js/select2.min.js" defer></script>
<script src= "https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"> </script>

<?php
if($patient['status']=='active'){ ?>
<a href="<?php echo site_url('admin/patient/bill/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back to Bill</a>
<?php }else{ ?>
<a href="<?php echo site_url('admin/patient/bill/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back to Bill</a>
<?php } 
$userGroupID=$this->session->userdata('group_id');
if(in_array($userGroupID, [0, 2, 5, 7, 8]) || __superAdmin() ){
?>
<div class="padding_10 float_right">
<button type="button" class="btn btn-info text-white" id="show_hidden_form">Add Service</button>
</div>
<?php } ?>
<div class="clearfix"></div>
<div class="padding_10">
<?php 
   $groupId=$this->session->userdata('group_id');
   $this->CI->load->model('Registration_model');
   $patientArr = $this->CI->Registration_model->get_patient_registration($patient['patient_id']);


   $this->CI->load->model('Therapy_model');
   $dataTherapy = $this->CI->Therapy_model->get_patient_service_single_list($patient['id']);
   $patientTherapy = $this->CI->Therapy_model->get_patient_service_track_list($patient['id']);
?>
<span><b>Patient:</b> <?php echo $patientArr['patient'].'('.$patientArr['uhid'].')'; ?>  <b>Registeration Date:</b> <?php echo date("d-m-Y h:i A", strtotime($patient['created_at'])); ?></span>
</div>
<!--Form to save data-->
<div class="hidden_form" style="display:none;">
<?php echo form_open_multipart('admin/patient/service_list/'.$patient['id'],array("class"=>"form-horizontal")); 
?>
<input type="hidden" name="alreadyAddedServices" value="<?= count($dataTherapy) ?>" />
<input type="hidden" name="patient_branch_id" id="patient_branch_id" value="<?php echo $patient['branch_id']; ?>">
<div class="card">
 <div class="card-body">  
 <div class="row">		
  <div class="col-md-12"> 
    <input type='hidden' id='hidden_patient_type' value='<?= $patient['type']??''?>' />
   <h5 class="font-20 mt-15 mb-1">Add Service</h5> 
    <div id="tab3" class="tab">
        <div id="registeration">
         <table id="addregisteration" width="100%">
           <tr class="clonetr2">
              <th> Service Category:</th>
              <th>Services:</th>
              <th>No of Service:</th>
              <th>Doctor:</th>
              <th>Therapist:</th>
              <th>Time Slot:</th>
              <th>Remarks:</th>
            </tr>
            <tr class="addservices">
                <td>
                    <?php 
                        $this->CI->load->model('Therapy_model');
                        $serviceDataArr = $this->CI->Therapy_model->get_service_category_list($patient['branch_id']);
                    ?>
                    <select name="service_subcategory[]"  id="therapy_category" onchange="getcurrentvalue(this);"  class="form-control cst-size therapy_category " required> 
                        <option value="">--Select--</option> 
                        <?php 
                             for($i=0;$i< count($serviceDataArr); $i++){  
                        ?> 
                            <option value="<?=$serviceDataArr[$i]['category'] ?>"><?=$serviceDataArr[$i]['category']?></option> 
                        <?php }  ?> 
                    </select>
                </td>
                <td>
                  <select name="service_id[]"  id="therapy_id"  class="form-control therapy_id select_search " onchange="getCatBytherapiest(this);" required> 
                  
                    <option value="">--Select--</option> 
        	      </select> 
                </td>
                <td>
                    <select name="total_service[]"  id="total_therapy"  class="form-control cst-size" required> 
                        <option value="">--Select--</option>
                        <?php
                            for($i=1;$i<=20;$i++){
                                echo '<option value="'.$i.'">'.$i.'</option>';
                            }
                        ?>						
                    </select>
                </td>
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
                <td class='therapistList'>
                    <select name='therapist_id[]' class='form-control therapist_id'>
                        <option value=''>--Select--</option>
                    </select>
                </td>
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
<!--Data display of branch-->
<?php if((($patient['type'] == 'ipd') || ($patient['type'] == 'day_care'))) { // && in_array(getBranch(), THERAPY_BRANCH) ?>
    <h5>Patient Services</h5>
<?php } ?>
<table class="table table-striped table-bordered" id="serviceList">
    <tr>
		<th class="text-center"><input type="checkbox" id="checkAll"></th>
		<th>Service</th>
		<th>Category</th>
		<th>Doctor</th>
		<th>Price</th>
		<th>Status</th>
		<th>Created Date</th>
		<th>Action</th>
    </tr>
	<?php  $srno=1;
	  
    $totalPrice=0;
    foreach($dataTherapy as $c) { ?>
        <tr class="serviceListTr">
            <td class="text-center">
                <?php if($c['added_to_bill'] == 0) { ?>
                    <input type="checkbox" name="services[]" value="<?= $c['id'] ?>">
                <?php } else { ?>
                    #
                <?php } ?>
            </td>
            <td>
                <?php echo $c['service_name'];?>
            </td>
            <td>
                <?php echo ucfirst($c['service_subcategory']); ?>
            </td>
            <td>
                <?php
                    $this->CI->load->model('Doctor_model');
                    $doctorArr = $this->CI->Doctor_model->get_doctor($c['doctor_id']);
                    echo $doctorArr['name'];
                ?>
            </td>
            <td>
                <?php echo ucfirst($c['service_price']); ?>
            </td>
            <td>
                <span class="btn  btn-sm <?php if($c['status']=='completed') echo 'btn-success'; else echo 'btn-danger'; ?>"><?php echo ucfirst($c['status']); ?></span>
            </td>
            <td>
                <?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?>
            </td>
            <td>
                <a href="<?php echo site_url('admin/patient/service_edit/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>
                <?php if($c['added_to_bill'] == 0) { ?>
                    <a id="therapy_del_<?=$c['id']?>" href="<?php echo site_url('admin/patient/service_delete/'.$c['id']); ?>" onClick="therapy_delete(this.id); return false;" class="action-icon"> <i class="zmdi zmdi-delete"></i></a>
                <?php } ?>
            </td>
        </tr>
	<?php 
        $totalPrice += $c['service_price'];
        $srno++; 
    } ?>
	<?php if(!empty($totalPrice)){ ?>
	    <tr>
            <td class="text-center"><button type="button" id="deleteServices" class="action-icon"><i class="zmdi zmdi-delete"></i></button></td>
            <td colspan="3" style="text-align:right; font-weight:bold;">Total Price</td>
            <td colspan="4" style="font-weight:bold;"><?php echo $totalPrice; ?></td>
        </tr>
	<?php } ?>
</table>

<?php  if((($patient['type'] == 'ipd') || ($patient['type'] == 'day_care'))) { // && in_array(getBranch(), THERAPY_BRANCH) ?>
<h5>Patient Therapies</h5>
<table class="table table-striped table-bordered" id="therapyList">
    <tr>
        <th>#</th>
        <th>Service</th>
        <th>Category</th>
        <th>Therapist</th>
        <th>Price</th>
        <th>Added To Bill</th>
        <th>Status</th>
        <th>Created Date</th>
        <th>Action</th>
    </tr>
    <?php if(!empty($patientTherapy)) {
        $t_total = 0;
        $t_comp = [];
        foreach($patientTherapy as $key => $val):
            if($val['added_to_bill'] == 0) {
                $t_total += $val['service_price'];
            }
            $t_comp[] = ($val['status'] == 'completed'); ?>
            <tr>
                <td><?= ($key + 1) ?></td>
                <td>
                    <?= $val['service_name'] ?>
                </td>
                <td>
                    <?= $val['service_subcategory'] ?>
                </td>
                <td>
                    <?= $val['therapist_name'] ?>
                </td>
                <td>
                    <?= $val['service_price'] ?>
                </td>
                <td>
                    <?= $val['added_to_bill'] == 1 ? 'Y' : 'N' ?>
                </td>
                <td>
                    <span class="btn  btn-sm <?php if($val['status'] == 'completed') echo 'btn-success'; else echo 'btn-danger'; ?>"><?php echo ucfirst($val['status']); ?></span>
                </td>
                <td>
                    <?php echo date("d-m-Y h:i A", strtotime($val['created_at']));  ?>
                </td>
                <td>
                    <a href="javascript:;" onClick="patient_therapy_delete('<?= $val['id'] ?>', '<?= $val['status'] ?>');" class="action-icon"> <i class="zmdi zmdi-delete"></i></a>
                </td>
            </tr>
        <?php endforeach; ?>
        <tr>
            <td colspan="3"></td>
            <th>Pending Amount</th>
            <th><?= $t_total ?></th>
            <td colspan="4">
                <?php if(in_array(false, $t_comp)) { ?>
                    <div class="alert alert-danger mb-0">
                        Some of therapies are pending. Please verify status.
                    </div>
                <?php } else { 
                    if($t_total > 0) { $basePatientId = base64_encode($patient['id']); ?>
                        <a href='<?= base_url("admin/patient/add_therapy_to_bill/{$basePatientId}") ?>' class="btn btn-info text-light addTherapyToBill">Add Therapies To Bill</a>
                    <?php } else { ?>
                        <div class="alert alert-success mb-0 py-1">
                            All therapies added to bill
                        </div>
                <?php } } ?>
            </td>
        </tr>
    <?php } else { ?>
        <tr>
            <td colspan="10">
                <div class="alert alert-warning mb-0">
                    No therapies have been added for this patient.
                    Kindly confirm with the <b>therapist</b> or <b>receptionist</b> whether the patient has received any therapy before proceeding with billing.
                </div>
            </td>
        </tr>
    <?php } ?>
</table>
<?php } ?>
<!--End of Data display of branch//--> 

<?php include('therapy_completed_modal.php'); ?>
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
        let showQty = `<?= MAX_ADDABLE_SERVICES ?>`
        Swal.fire({ title: "Error", text: `You can only add up to ${showQty} services.`, icon: "error" });
    	return false;
    }
})

onchange="getCatBytherapiest(this);"
$(".addservice").click(function() {
    var newRow = $("<tr class='addservices_" + rowIndex + "'></tr>");
    var newCell1 = $("<select name='service_subcategory[]'  id='therapy_category_" + rowIndex + "' onchange='getcurrentvalue(this)' data-id='" + rowIndex + "' class=form-control cst-size therapy_category' required> <option value=''>--Select--</option><?php  for($i=0;$i<count($serviceDataArr);$i++){ ?> <option value='<?=$serviceDataArr[$i]["category"] ?>'><?=$serviceDataArr[$i]['category']?></option><?php  }  ?> </select></td>");
    var newCell2 = $("<td><select name='service_id[]' id='therapy_id_" + rowIndex + "' onchange='getCatBytherapiest(this);' class='form-control therapy_id select_search' required><option value=''>--Select--</option></select></td>");
    var newCell3 = $("<td><select name='total_service[]'  id='total_therapy_" + rowIndex + "'  class='form-control cst-size' required> <option value=''>--Select--</option> <?php for($i=1;$i<=10;$i++){ echo '<option value='.$i.'> '.$i.' </option>'; } ?> </select></td>");
    var newCell4 = $("<td><select name='doctor_id[]'  id='doctor_id_" + rowIndex + "'  class='form-control cst-size' required> <option value=''>--Select--</option> <?php for($i=0;$i<count($dataArr);$i++) { ?>  <option value='<?=$dataArr[$i]["id"]?>' <?php if($patient['doctor_id']==$dataArr[$i]['id']){ echo 'selected';} ?>><?=$dataArr[$i]['name']?></option> <?php  }  ?> </select></td>");
    var newCell5 = $("<td><input type='datetime-local' id='time_slot_" + rowIndex + "' name='time_slot[]' value='<?php echo date("Y-m-d"); ?>' class='form-control cst-size'></td>");
    var newCell6 = $("<td> <textarea name='remark[]' class='form-control cst-size' id='remark_" + rowIndex + "' rows='1'></textarea></td>");
    var newCell7 = $("<td> <i class='fa fa-trash-o' id='trsh_data_" + rowIndex + "' onclick='SomeDeleteRowFunction(this);' style='font-size:24px'></i></td>");

    var newCell8 = $(`<td class='therapistList'>
                    <select name='therapist_id[]' class='form-control therapist_id'>
                        <option value=''>--Select--</option>
                    </select>
                </td>`);

    newRow.append(newCell1);
    newRow.append(newCell2);
    newRow.append(newCell3);
    newRow.append(newCell4);
    newRow.append(newCell8);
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
    var patient_branch_id=$("#patient_branch_id").val();  	   
		if(category!=''){
            console.log("<?= $patient['type'] ?>");
		   $.ajax({
				url: "<?php echo base_url('admin/ajaxdata/get_service_by_category') ?>",
				type: "get",
				dataType: "json",
				data: {category:category,branch_id:patient_branch_id, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>", patient_type: "<?= $patient['type'] ?>"},
				success: function (response) {
				if(response){
					  //console.log(response);
					  $("#therapy_id_"+ count_id).html("<option value=''>--Select--</option>");
					  var arraylen = response.length;
					  for( var i = 0; i<arraylen; i++){
					    var id = response[i]['id'];
					    var medicine_name = response[i]['name'] + ' (' + Number(response[i]['price'])+')';
                        $("#therapy_id_"+ count_id).append(`<option data-main_cat='${response[i]['main_category']}'  value='${id}'>${medicine_name}</option>`);
					 }
				  }else{
				   $("#therapy_id_"+ count_id).html("<option value=''>--Select--</option>");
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

function getCatBytherapiest(event){
    let {main_cat} = $(event).children('option:selected').data();
    $(event).closest('tr').find("td.therapistList select").html('<option value="">Empty</option>');
    $(event).closest('tr').find("td.therapistList select").prop('required', false);
    if(main_cat == 'Panchakarma'){
        getServicecatByTherapist(event);
    }
}
</script>
<?php
$therapistList = selectQuery([
    'table' => 'users',
    'where' => [
        'status' => 'active',
        'branch_id' => getBranch(),
        'group_id' => 9
    ],
    'multiRows' => true,
    'select' => 'name, id'
]);
?>
<script>
function getServicecatByTherapist(element) {
    $(element).closest('tr').find("td.therapistList select").prop('required', true);
    let therapistList = <?php echo json_encode($therapistList); ?>;
    let $select = $(element).closest('tr').find("td.therapistList select");
    $select.empty().append("<option value=''>--Select--</option>");
    therapistList.forEach(t => {
        $select.append(`<option value='${t.id}'>${t.name}</option>`);
    });
}

function patient_therapy_delete(id, status) {
    if(status == 'completed') {
        Swal.fire({
            title: "Error",
            text: `You can only delete pending services.`,
            icon: "error"
        });
        return;
    } else if(status == 'pending') {
        Swal.fire({
            title: "Confirm Therapy Deletion",
            html: `
                This therapy has <strong>not been marked as completed</strong>.<br><br>
                <strong>Have you confirmed with the therapist that this therapy was not given to the patient?</strong><br><br>
                If the therapy was not given, you can proceed with deleting it.
            `,
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, Delete",
            cancelButtonText: "Cancel"
        }).then((r) => {
            if(r.isConfirmed) {
                $.ajax({
                    url: "<?= base_url('admin/patient/patient_therapy_delete') ?>",
                    type: "POST",
                    dataType: "JSON",
                    data: {id},
                    success: function(res) {
                        if(res.status == true) {
                            location.reload();
                            return;
                        }
                        Swal({
                            title: "Error",
                            text: res.message,
                            icon: "error"
                        });
                    }
                });
            }
        });
    }
}


$(document).on('click', '.addTherapyToBill', function(e){
    e.preventDefault();
    let btn = $(this);
    btn.prop('disabled', true);
    Swal.fire({
        title: "Are you sure?",
        text: "To add these therapies to bill as panchkarma services.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes, Add",
        cancelButtonText: "Cancel"
    }).then((r) => {
        if(r.isConfirmed) {
            window.location.href = $(this).attr('href');
        } else {
            btn.prop('disabled', false);
        }
    });
})

function add_therapy_to_bill(id) {
    Swal.fire({
            title: "Are you sure?",
            text: "To add these therapies to bill as panchkarma services.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, Add",
            cancelButtonText: "Cancel"
        }).then((r) => {
            if(r.isConfirmed) {
                $.ajax({
                    url: "<?= base_url('admin/patient/add_therapy_to_bill') ?>",
                    type: "POST",
                    dataType: "JSON",
                    data: {id},
                    success: function(res) {
                        if(res.status == true) {
                            location.reload();
                            return;
                        }
                        Swal.fire({
                            title: "Error",
                            text: res.message,
                            icon: "error"
                        });
                    }
                });
            }
        });
}

// check/uncheck all inputs
$('#checkAll').on('change', function() {
    $('input[name="services[]"]').prop('checked', this.checked);
});

// Keep #checkAll state updated when individual checkbox changes
$(document).on('change', 'input[name="services[]"]', function() {
    const total = $('input[name="services[]"]').length;
    const checked = $('input[name="services[]"]:checked').length;

    $('#checkAll').prop('checked', total > 0 && total === checked);
});

$('#deleteServices').on('click', function() {

    const services = $('input[name="services[]"]:checked').map(function() {
        return this.value;
    }).get();

    if (services.length === 0) {
        Swal.fire({
            title: 'Warning',
            text: 'Please select at least one service.',
            icon: 'warning'
        });
        return;
    }

    Swal.fire({
        title: 'Are you sure?',
        text: 'Selected service(s) will be deleted.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete',
        cancelButtonText: 'Cancel'
    }).then((result) => {

        if (!result.isConfirmed) {
            return;
        }

        $.ajax({
            url: '<?= base_url("admin/patient/service_multi_delete") ?>',
            type: 'POST',
            data: {
                services: services
            },
            dataType: 'json',
            success: function(response) {
                // Backend sets flashdata
                location.reload();
            },
            error: function() {
                Swal.fire({
                    title: 'Error',
                    text: 'Something went wrong. Please try again.',
                    icon: 'error'
                });
            }
        });

    });
});
</script>