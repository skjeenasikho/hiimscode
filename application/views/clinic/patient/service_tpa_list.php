<?php 
$groupId=$this->session->userdata('group_id');
$this->CI->load->model('Registration_model');
$panels = ['TPA', 'TPA (Private Insurance)'];
$patientArr = $this->CI->Registration_model->get_patient_registration($patient['patient_id']);

?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.8/js/select2.min.js" defer></script>
<script src= "https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"> </script>

<a href="<?php echo site_url('clinic/patient/bill_tpa/' . $patient['id']); ?>" class="btn btn-info mb-10"><i
        class="arrow_left"></i>Back to Bill</a>
<div class="clearfix"></div>        
<a href="<?php echo site_url('clinic/patient/details/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back to detail</a>        

<?php  
$userGroupID=$this->session->userdata('group_id');

if( $userGroupID==2 || $userGroupID==5 || $userGroupID==7 || $userGroup==8 || (in_array($patientArr['patient_type'], $panels))){
?>
<div class="padding_10 float_right">
<button type="button" class="btn btn-info text-white" id="show_hidden_form">Add Service</button>
</div>
<?php } ?>
<div class="clearfix"></div>
<div class="padding_10">
<?php 
   


   $this->CI->load->model('Therapy_model');
   $dataTherapy = $this->CI->Therapy_model->get_patient_therapy_single_list($patient['id']);

   ?>
<span><b>Patient:</b> <?php echo $patientArr['patient'].'('.$patientArr['contact_number'].')'; ?>  <b>Registeration Date:</b> <?php echo date("d-m-Y h:i A", strtotime($patient['created_at'])); ?></span>
</div>
<!--Form to save data-->
<div class="hidden_form" style="display:none;">
<?php echo form_open_multipart('clinic/patient/service_tpa_list/'.$patient['id'],array("class"=>"form-horizontal")); 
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
              <th>Category:</th>
              <th>Services:</th>
              <th>price/service</th>
              <th>Service Quantity</th>
              <th>Doctor</th>
              <th>Time Slot</th>
              <th>Remarks</th>
            </tr>
            <tr class="addservices">
                <td>
                    <?php 
                        $this->CI->load->model('Therapy_model');
                        $serviceDataArr = $this->CI->Therapy_model->get_therapy_category_list($patient['branch_id']);
                        //  id="service_therapy_category"
                    ?>
                    
                    <select name="service_subcategory[]" id="therapy_tpa_category" onchange="getcurrentvalue(this)" class="form-control cst-size therapy_category " required> 
                        <option value="">--Select--</option> 
                        <?php 
                            for($i=0;$i<count($serviceDataArr);$i++) 
                            {  
                            ?> 
                            <option value="<?=$serviceDataArr[$i]['category']?>"><?=$serviceDataArr[$i]['category']?></option> 
                            <?php 
                            } 
                            ?> 
                        <!-- <option value="consultancy">Consultancy</option> 
                        <option value="panchkarma">Panchkarma</option> 
                        <option value="room rent">Room rent</option>  -->
                    </select>
                </td>
                <td>
                     <!-- <select name="service_id"  id="therapy_id"  class="form-control select_search" required> 
                        <option value="">--Select--</option> 
                    </select>  -->
                   <select name="service_id[]"  id="therapy_tpa_id"  class="form-control therapy_id select_search " required> 
                    <option value="">--Select--</option> 
        	      </select>  
                </td>
                <td><input type="number" name="tpa_therapy_price[]" id="tpa_therapy_price" value="" min="1" max="99999" autocomplete="off" class="form-control cst-size" style="display:none;"></td>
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
<table class="table table-striped table-bordered" id="serviceList">
    <tr>
		<th>#</th>
		<th>Service</th>
		<th>Category</th>
		<th>Doctor</th>
		<th>Price</th>
		<th>Status</th>
		<th>Created Date</th>
		<th>Action</th>
    </tr>
	<?php  $srno=1;
	  
	  //print_r(dataDiet); die;
	  $totalPrice=0;
	  foreach($dataTherapy as $c){ ?>
    <tr class="serviceListTr">
	    <td><?php echo $srno; ?></td>
		<td><?php echo $c['therapy_name'];?> </td>
		<td><?php echo ucfirst($c['therapy_category']); ?></td>
		<td><?php
		   $this->CI->load->model('Doctor_model');
		   $doctorArr = $this->CI->Doctor_model->get_doctor($c['doctor_id']);
		   echo $doctorArr['name'];?>
		</td>
		<td><?php echo ucfirst($c['therapy_price']); ?></td>
		<td><span class="btn  btn-sm <?php if($c['status']=='completed') echo 'btn-success'; else echo 'btn-danger'; ?>"><?php echo ucfirst($c['status']); ?></span></td>
		<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?> </td>
        <td>
		<!--<a href="<?php //echo site_url('clinic/patient/therapy_edit/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>-->
		<a id="therapy_del_<?=$c['id']?>" href="<?php echo site_url('clinic/patient/therapy_tpa_delete/'.$c['id']); ?>" onClick="therapy_delete(this.id); return false;" class="action-icon"> <i class="zmdi zmdi-delete"></i></a>
	    </td>		
    </tr>
	<?php $totalPrice+=$c['therapy_price']; $srno++; } ?>
	<?php if(!empty($totalPrice)){ ?>
	<tr><td colspan="4" style="text-align:right; font-weight:bold;">Total Price</td><td colspan="4" style="font-weight:bold;"><?php echo $totalPrice; ?></td></tr>
	<?php } ?>
</table>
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
        Swal.fire({ title: "Error", text: `You can only add up to <?= MAX_ADDABLE_SERVICES ?> services.`, icon: "error" });
    	return false;
    }
})

$(".addservice").click(function() {
    var newRow = $("<tr class='addservices_" + rowIndex + "'></tr>");
    var newCell1 = $("<select name='service_subcategory[]'  id='therapy_tpa_category_" + rowIndex + "' onchange='getcurrentvalue(this)' data-id='" + rowIndex + "' class=form-control cst-size therapy_category' required> <option value=''>--Select--</option><option value='panchkarma'>Panchkarma</option><option value='Other'>Other</option></select></td>");
    var newCell2 = $("<td><select name='service_id[]'  id='therapy_tpa_id_" + rowIndex + "'  class='form-control therapy_id select_search' required> <option value=''>--Select--</option> </select></td>");
    var newCell3 = $("<td><input type='number' name='tpa_therapy_price[]'  id='tpa_therapy_price_" + rowIndex + "'  class='form-control cst-size'  min='1' max='99999' autocomplete='off' style='display:none;'></td>");
    var newCell4 = $("<td><select name='total_service[]'  id='total_therapy_" + rowIndex + "'  class='form-control cst-size' required> <option value=''>--Select--</option> <?php for($i=1;$i<=10;$i++){ echo '<option value='.$i.'> '.$i.' </option>'; } ?> </select></td>");
    var newCell5 = $("<td><select name='doctor_id[]'  id='doctor_id_" + rowIndex + "'  class='form-control cst-size' required> <option value=''>--Select--</option> <?php for($i=0;$i<count($dataArr);$i++) { ?>  <option value='<?=$dataArr[$i]["id"]?>' <?php if($patient['doctor_id']==$dataArr[$i]['id']){ echo 'selected';} ?>><?=$dataArr[$i]['name']?></option> <?php  }  ?> </select></td>");
    var newCell6 = $("<td><input type='datetime-local' id='time_slot_" + rowIndex + "' name='time_slot[]' value='<?php echo date("Y-m-d"); ?>' class='form-control cst-size'></td>");
    var newCell7 = $("<td> <textarea name='remark[]' class='form-control cst-size' id='remark_" + rowIndex + "' rows='1'></textarea></td>");
    var newCell8 = $("<td> <i class='fa fa-trash-o' id='trsh_data_" + rowIndex + "' onclick='SomeDeleteRowFunction(this);' style='font-size:24px'></i></td>");
    newRow.append(newCell1);
    newRow.append(newCell2);
    newRow.append(newCell3);
    newRow.append(newCell4);
    newRow.append(newCell5);
    newRow.append(newCell6);
    newRow.append(newCell7);
    newRow.append(newCell8);
    $("#addregisteration").append(newRow);
    selectRefresh();
  rowIndex++;
});

$(document).ready(function() {
    selectRefresh();
});

//get_tpa_therapy_by_category
//add branch id in data and get therapy according to branch
function getcurrentvalue(del){
    console.log('delete current value'+del);
    var category = $(del).val();
    var count_id = $(del).attr('data-id');
    	if(category!=''){
		   $.ajax({
				url: "<?php echo base_url('clinic/ajaxdata/get_therapy_by_category') ?>",
				type: "get",
				dataType: "json",
				data: {category:category,branch_id: "<?php echo $patient['branch_id']; ?>", "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
				success: function (response) {
				if(response){
					  //console.log(response);
					  $("#therapy_tpa_id_"+ count_id).html("<option value=''>--Select--</option>");
					  var arraylen = response.length;
					  for( var i = 0; i<arraylen; i++){
					    var id = response[i]['id'];
					    //var medicine_name = response[i]['medicine_name'];
					    var medicine_name = response[i]['medicine_name'] +" ("+response[i]['price']+")";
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
			if(category=='Other'){
			    if(count_id>0)
			    $("#tpa_therapy_price_"+ count_id).show();
			    else
			    $('#tpa_therapy_price').show();
			    
			}else{
			   if(count_id>0) 
			   $("#tpa_therapy_price_"+ count_id).hide();
			   else
			   $('#tpa_therapy_price').hide();
			   
			}
		}	
}


function SomeDeleteRowFunction(btndel) {
    if (typeof(btndel) == "object") {
        $(btndel).closest("tr").remove();
    } else {
        return false;
    }
}
</script>