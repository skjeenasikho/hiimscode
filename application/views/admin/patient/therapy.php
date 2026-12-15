<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.8/js/select2.min.js" defer></script>

<a href="<?php echo site_url('admin/patient/details/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<?php 
$userGroupID=$this->session->userdata('group_id');
if($userGroupID==2 || $userGroupID==8 || $userGroupID==9 || $userGroupID==15 || $userGroupID==20){
?>
<div class="padding_10 float_right">
<button type="button" class="btn btn-info text-white" id="show_hidden_form">Add Therapy</button>
<a href="<?php echo site_url('admin/patient/download_patient_naturopathy_staff_sheet/'.$patient['id']); ?>" class="btn btn-info">Naturopathy Staff Sheet <i class="zmdi zmdi-download"></i></a>
</div>
<?php } ?>
<div class="clearfix"></div>
<div class="padding_10">
<?php
    $this->CI->load->model('Registration_model');
    $patientArr = $this->CI->Registration_model->get_patient_registration($patient['patient_id']);
    
    $this->CI->load->model('Users_model'); 
    $therapistManagerArr = $this->CI->Users_model->get_users_therapist_manager();
?>
<span><b>Patient:</b> <?php echo $patientArr['patient'].'('.$patientArr['uhid'].')'; ?>  <b>Registeration Date:</b> <?php echo date("d-m-Y h:i A", strtotime($patient['created_at'])); ?></span>
</div>
<!--Form to save data-->
<div class="hidden_form" style="display:none;">
<?php echo form_open_multipart('admin/patient/therapy/'.$patient['id'],array("class"=>"form-horizontal")); ?>
<input type="hidden" name="patient_branch_id" id="patient_branch_id" value="<?php echo $patient['branch_id']; ?>">
<div class="card">
    <div class="card-body">  
        <div class="row">		
            <div class="col-md-12"> 
                <h5 class="font-20 mt-15 mb-1">Add Therapy</h5>  
                <div id="therapy">
                    <table id="addtherapies" width="100%">
                        <tr class="clonetr2">
                          <th>Doctor:</th>
                          <th>Therapy:</th>
                          <th>No of Therapy/Naturopathy:</th>
                          <?php if(count($therapistManagerArr)!=1 || $userGroupID==20){ ?>
                          <th>Therapist:</th>
                          <?php } ?>
                          <th>Time slot:</th>
                          <th>Remarks:</th>
                        </tr>
                        <tr class="addtherapies">
                            <td>
                                <?php 
                    			   $this->CI->load->model('Doctor_model');
                    			    $doctordataArr = $this->CI->Doctor_model->get_branch_doctors($patient['branch_id']);
                    			  ?>
                    			  <select name="doctor_id[]"  id="doctor_id"  class="form-control" required> 
                    				<option value="">--Select--</option> 
                    				<?php 
                        				 for($i=0;$i<count($doctordataArr);$i++) 
                        				 {  
                    				?> 
                    				    <option value="<?=$doctordataArr[$i]['id']?>" <?php if($patient['doctor_id']==$doctordataArr[$i]['id']){ echo "selected";} ?>><?=$doctordataArr[$i]['name']?></option> 
                    				<?php 
                    				    } 
                    				?> 
                    			  </select>
                            </td>
                            <td>
                                  <?php 
                    			    $this->CI->load->model('Therapy_model');
                    			    $dataArr = $this->CI->Therapy_model->get_all_therapy_services($patient['branch_id']);
                    			  ?>
                    			  <select name="therapy_id[]"  id="therapy_id"  class="form-control select_search" required> 
                    				<option value="">--Select--</option> 
                    				<?php 
                        				 for($i=0;$i<count($dataArr);$i++) 
                        				 {  
                    				?> 
                    				    <option value="<?=$dataArr[$i]['id']?>" <?php if($patient['therapy_id']==$dataArr[$i]['id']){ echo "selected";} ?>><?=$dataArr[$i]['name']?></option> 
                    				<?php 
                    				    } 
                    				?> 
                    			  </select>
                            </td>
                            <td>
                                <select name="total_therapy[]"  id="total_therapy"  class="form-control" required> 
                                    <option value="">--Select--</option>
                                    <?php
                            			for($i=1;$i<=10;$i++){
                                            echo '<option value="'.$i.'">'.$i.'</option>';
                            			}
                                    ?>						
                                </select> 
                            </td>
                            <?php 
                                     $loginUserID=$this->session->userdata('id');
                        		     if(count($therapistManagerArr)==0 || $userGroupID==20){
                        			  $therapistArr = $this->CI->Users_model->get_users_therapist();
                        			 }elseif(count($therapistManagerArr)==1){
                        			  $managerArr=$therapistManagerArr;	
                        			 }else{
                                      $therapistArr=$therapistManagerArr; 
                        			 }
                                    if(!empty($therapistArr)){  
                    	        ?>
                    	         <td>
                        		<select name="therapist_id[]"  id="therapist_id"  class="form-control" required> 
                                    <option value="">--Select--</option> 
                        	        <?php 
                                        for($i=0;$i<count($therapistArr);$i++) 
                                        {  
                                    ?> 
                                        <option value="<?=$therapistArr[$i]['id']?>" <?php if($therapistArr[$i]['id']==$loginUserID) echo "selected";?>><?=ucfirst($therapistArr[$i]['name'])?></option> 
                                    <?php 
                                        } 
                                    ?> 
                                </select> 
                                 </td>
                                <?php }else{ if(!empty($managerArr)){ ?> 
                                 <input type="hidden" name="therapist_id[]" class="form-control" id="therapist_id" value="<?php echo $managerArr[0]['id']; ?>" > 
                    		 <?php } } ?>
                    	
                            <td id="app">
                                <input type="datetime-local" id="time_slot"   name="time_slot[]" value="<?php echo date("Y-m-d h:i A"); ?>" class="form-control cst-size time_slots" required>
                            </td>
                            <td>
                                <textarea name="remark[]" class="form-control" id="remark" rows="1"></textarea> 
                            </td>
            
                        </tr>
                    </table>
                    <button type="submit" class="btn btn-success" style="float:right;margin-top: 10px;">Save</button>
                    <input type="button" class="addtherapy mt-3 text-info font-weight-bold" style="border: none; background: none; " value=" + Add More Therapy"/>
                </div>
            </div>
        </div>
    </div>
</div>

<?php echo form_close(); ?>

<!--End of Form to save data//-->	
</div>
<!--Data display of branch-->       
<table class="table table-striped table-bordered">
    <tr>
		<th>#</th>
		<th>Therapy</th>
		<th>Category</th>
		<th>Doctor</th>
		<th>Doctor Remark</th>
		<th>Therapist</th>		
		<th>Therapist Remark</th>
		<th>Status</th>
		<th>Therapy Date</th>
		<th>Completed By</th>
		<td>Staff Sheet</td>
		<th>Created Date</th>
		<th>Action</th>
    </tr>
	<?php  $srno=1;
	  $this->CI->load->model('Patient_model');
	  $dataTherapy = $this->CI->Patient_model->get_patient_therapy_services($patient['id']);
// 	  echo "<pre>";
// 	  print_r($dataTherapy); 
// 	  die;
	  foreach($dataTherapy as $c){ ?>
    <tr>
	    <td><?php echo $srno; ?></td>
		<td><?php echo $c['service_name']; ?> </td>
		<td><?php echo ucfirst($c['service_subcategory']); ?></td>
		<td><?php
		   $this->CI->load->model('Doctor_model');
		   $doctorArr = $this->CI->Doctor_model->get_doctor($c['doctor_id']);
		   echo $doctorArr['name'];?>
		</td>
		<td><?php echo $c['doctor_remark']; ?></td>
		<td><?php
		   $this->CI->load->model('Users_model');
		   $therapistArr = $this->CI->Users_model->get_users($c['therapist_id']);
		   echo $therapistArr['name'];?>
		 </td>				
		<td><?php echo $c['therapist_remark']; ?></td>
		<td><span class="btn  btn-sm <?php if($c['status']=='completed') echo 'btn-success'; else echo 'btn-danger'; ?>"><?php echo ucfirst($c['status']); ?></span></td>
		<td><?php echo $c['time_slot']; ?></td>	
		<td>
		  <?php
    		   $compUserArr = $this->CI->Users_model->get_users($c['completed_by']);
    		   echo $compUserArr['name'];
		   ?>
		 </td>
		<td>
		<?php if($c['status']=='completed' && $c['therapy_category']=='naturopathy'){ 
		      $this->CI->load->model('Therapy_model');
		      $thrapyCount = $this->CI->Therapy_model->count_naturopathy($c['id']);
		 ?>
			<?php if($thrapyCount>0){ ?>
			    <span class="btn btn-success btn-sm">Success</span>
			<?php }else{ ?>
				<span class="btn btn-danger btn-sm">Pending</span>
			<?php } 
			}else{ echo "N/A"; } 
			?>
		</td>
		<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?> </td>
        <td>
		<?php
        $groupId=$this->session->userdata('group_id');
        if($groupId !=20){ ?>
		
        <?php  $loginId=$this->session->userdata('id');
		  	if($c['status']=='pending' && $loginId ==$c['therapist_id']) { 
    	    ?>
            <a href="#" class="action-icon" id="<?=$c['id']?>" data-toggle="modal" onClick="patientTherapyClick(this.id)" data-target="#clickTherapyModal" title="Complete"> <i class="zmdi zmdi-caret-right-circle"></i></a>
    		<a href="<?php echo site_url('admin/patient/therapy_edit/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>
    		<?php }else{ ?>
    		 <?php if($c['therapy_category']=='naturopathy'){ ?>
             <a href="<?php echo site_url('admin/patient/naturopathy_staff_sheet/'.$c['id']); ?>" class="action-icon"><i class="zmdi zmdi-file-text"></i></a> 
    	<?php } 
		   }
		
		$group=array(1,2,8);
		if (in_array($groupId, $group)) {
		?>		
		<a id="therapy_del_<?=$c['id']?>" href="<?php echo site_url('admin/patient/therapy_delete/'.$c['id']); ?>" onClick="therapy_delete(this.id); return false;" class="action-icon"> <i class="zmdi zmdi-delete"></i></a>
		<?php } ?>
        <?php }else{ ?>
            <a id="therapy_del_<?=$c['id']?>" href="<?php echo site_url('admin/patient/therapy_delete/'.$c['id']); ?>" onClick="therapy_delete(this.id); return false;" class="action-icon"> <i class="zmdi zmdi-delete"></i></a>
		    <a href="<?php echo site_url('admin/patient/therapy_edit/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>
            <a href="#" class="action-icon" id="<?=$c['id']?>" data-toggle="modal" onClick="patientTherapyClick(this.id)" data-target="#clickTherapyModal" title="Complete"> <i class="zmdi zmdi-caret-right-circle"></i></a>
		
        <?php } ?>
	    </td>		
    </tr>
	<?php $srno++; } ?>
</table>
<!--End of Data display of branch//--> 

<?php include('therapy_completed_modal.php'); ?>
<?php include('confirm_delete_modal.php'); ?>
<?php 
    $loginUserID=$this->session->userdata('id');
    $this->CI->load->model('Users_model'); 
    $therapistManagerArr = $this->CI->Users_model->get_users_therapist_manager();
    if(count($therapistManagerArr)==0){
     $therapistArr = $this->CI->Users_model->get_users_therapist();
    }elseif(count($therapistManagerArr)>1){
     $therapistArr=$therapistManagerArr; 
    }
?>

<script>

function therapy_delete(id){
	 var href = $('#'+id).attr('href');
	 $('#dataConfirmOK').attr('href', href);
	 $('#dataConfirmModal').modal({show:true});
	return true;
}
function selectRefresh() {
    $('.select_search').select2({
        // update here
        placeholder: "Select an Option",
        allowClear: true,
        width: '100%'
      });
    }
var rowIndex = 1;
$(".addtherapy").click(function() {
  var newRow = $("<tr class='addtherapies_" + rowIndex + "'></tr>");
  var newCell1 = $("<td><select name='doctor_id[]'  id='doctor_id_" + rowIndex + "'  data-id='" + rowIndex + "' class='form-control' required><option value=''>--Select--</option><?php for($i=0;$i<count($doctordataArr);$i++){  ?> <option value='<?=$doctordataArr[$i]["id"]?>' <?php if($patient['doctor_id']==$doctordataArr[$i]['id']){ echo 'selected';} ?>><?=$doctordataArr[$i]['name']?></option><?php }  ?> </select> </td>");
  var newCell2 = $("<td><select name='therapy_id[]'  id='therapy_id_" + rowIndex + "'  class='form-control select_search' required><option value=''>--Select--</option> <?php for($i=0;$i<count($dataArr);$i++) { ?> <option value='<?=$dataArr[$i]['id']?>' <?php if($patient['therapy_id']==$dataArr[$i]['id']){ echo 'selected';} ?>><?=$dataArr[$i]['name']?></option> <?php  }  ?> </select></td>");
  var newCell3 = $("<td><select name='total_therapy[]'  id='total_therapy_" + rowIndex + "'  class='form-control' required> <option value=''>--Select--</option> <?php for($i=1;$i<=10;$i++){ echo '<option value='.$i.'>'.$i.'</option>'; } ?> </select> </td>");
 <?php if(count($therapistManagerArr)==1){ ?>
  var newCell4 = $("<input type='hidden' id='therapist_id_" + rowIndex + "' name='therapist_id[]'  value='<?=$therapistManagerArr[0]['id']; ?>' class='form-control'>");
  <?php }else{ ?>
  var newCell4 = $("<td><select name='therapist_id[]'  id='therapist_id_" + rowIndex + "'  class='form-control' > <option value=''>--Select--</option> <?php for($i=0;$i<count($therapistArr);$i++) {  ?>  <option value='<?=$therapistArr[$i]['id']; ?>' <?php if($therapistArr[$i]['id']==$loginUserID) echo 'selected';?>><?=ucfirst($therapistArr[$i]['name'])?></option> <?php } ?>  </select> </td>");
 <?php } ?>
  var newCell5 = $("<td><input type='datetime-local' id='time_slot_" + rowIndex + "' name='time_slot[]' class='time_slots' value='' class='form-control cst-size' required></td>");
  var newCell6 = $("<td> <textarea name='remark[]' class='form-control cst-size' id='remark_" + rowIndex + "' rows='1'></textarea></td>");
  var newCell7 = $("<td> <i class='fa fa-trash-o' id='trsh_data_" + rowIndex + "' onclick='SomeDeleteRowFunction(this);' style='font-size:24px' ></i></td>");
  newRow.append(newCell1);
  newRow.append(newCell2);
  newRow.append(newCell3);
  newRow.append(newCell4);
  newRow.append(newCell5);
  newRow.append(newCell6);
  newRow.append(newCell7);
    $("#addtherapies").append(newRow);
    
    $('#time_slot_'+ rowIndex).change(function() {
        //console.log('abc');
        var inputDate = $(this).val();
        var time = inputDate.slice(-5,-3);
        if (time < 07 || time > 19) {
            alert('Date/time must be between 7am and 7pm');
            $(this).val('');
        } 
    });
    
    selectRefresh();
   
   rowIndex++;
  
  
  });
   
    $(document).ready(function() {
          selectRefresh();
    });
    function SomeDeleteRowFunction(btndel) {
        if (typeof(btndel) == "object") {
            $(btndel).closest("tr").remove();
        } else {
            return false;
        }
    }
    $('.time_slots').on('change', function() {
        var inputDate = $(this).val();
        var time = inputDate.slice(-5,-3);
        if (time < 07 || time > 19) {
            alert('Date/time must be between 7am and 7pm');
            $(this).val('');
        } 
    });
   
 
</script>