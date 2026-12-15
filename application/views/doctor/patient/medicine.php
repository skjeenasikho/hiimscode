<a  href="<?php echo site_url('doctor/patient/details/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<div class="padding_10 float_right">
<button type="button" class="btn btn-info" id="show_open_medicine_hidden_form">Add Open Free Medicine</button>
<button type="button" class="btn btn-info" id="show_hidden_form">Add Medicine</button>
</div>
<div class="clearfix"></div>
<div class="padding_10">
<?php
   $this->CI->load->model('Registration_model');
   $patientArr = $this->CI->Registration_model->get_patient_registration($patient['patient_id']);
   ?>
<span><b>Patient:</b> <?php echo $patientArr['patient'].'('.$patientArr['uhid'].')'; ?>  <b>Admit Date:</b> <?php echo date("d-m-Y h:i A", strtotime($patient['created_at'])); ?></span>
</div>
<!--Data display of branch-->       
<table class="table table-striped table-bordered tbl_medicine">
    <tr>
		<th>Medicine</th>
		<th>Med Name <span class="small">(if not in stock)</span></th>
		<th>QTY</th>
		<th>By Doctor</th>
		<th>By Room Attendant</th>
		<th>Dosage</th>
		<th>Frequency</th>
		<th>Days</th>
		<th>remark</th>
		<th>Status</th>
		<th>Date</th>
		<th>Action</th>
    </tr>
	<tr class="open_free_medicine_hidden_form" style="display:none;">
	   <?php echo form_open_multipart('doctor/patient/add_open_medcine/'.$patient['id'],array("class"=>"form-horizontal")); ?>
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
				?> 
					<option value="<?=$dataArr[$i]['id']?>" data-id="<?=$dataArr[$i]['remaining_quantity']?>"><?=ucfirst($dataArr[$i]['name'])?> (<?=$dataArr[$i]['remaining_quantity']?>)</option> 
				<?php 
				 } 
				?> 			   
			   </select>	
        </td>
	    <td>
		   <select name="open_medicine_qty"  id="open_medicine_qty"  class="form-control" required> 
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
		<td><input type="text" name="open_medicine_days" class="form-control" id="for_days" required> </td>
		<td colspan="3"><input type="text" name="open_medicine_remark" class="form-control" id="remark" placeholder="remark"></td>
		<td><button type="submit" class="btn btn-success">Save</button></td>
		<?php echo form_close(); ?>
    </tr>
	 <tr class="hidden_form" style="display:none;">
	 <?php echo form_open_multipart('doctor/patient/medicine/'.$patient['id'],array("class"=>"form-horizontal")); ?>
	  <input type="hidden" name="medicine_type"  id="medicine_type"  class="form-control" value="paid"> 
		<td>
		    <?php 
             $this->CI->load->model('Medicine_model'); 
             $dataArr = $this->CI->Medicine_model->get_branch_medicine($patient['branch_id']); 
	      ?>
	        <select name="medicine_id" id="medicine_id" class="form-control select_search" required>
	           <option>---Select---</option> 
			    <?php  
				 for($i=0;$i<count($dataArr);$i++) 
				 {  
				?> 
				<option value="<?=$dataArr[$i]['id']?>"><?=ucfirst($dataArr[$i]['name'])?> (<?=$dataArr[$i]['remaining_quantity']?>)</option> 
				<?php 
				 } 
				?> 			   
			   </select>
	
     </td>
	 <td><input type="text" name="medicine_name" class="form-control" id="outstock_medicine_name"> </td>
	  <td>
		    <select name="qty" id="qty" class="form-control" style="width:60px;">
	            <?php  
				 for($i=1;$i<11;$i++) 
				 {  
				?> 
				<option value="<?=$i?>"><?=$i?></option> 
				<?php } ?> 			   
			   </select>
	
     </td>
		<td>
		<?php $userData=$this->session->userdata; 
		  $this->CI->load->model('Doctor_model');
		  $doctorArr = $this->CI->Doctor_model->get_branch_doctors($patient['branch_id']); 
		 ?>
            <select name="doctor_id"  id="doctor_id"  class="form-control" required> 
				<option value="">--Select--</option> 
				<?php 
				 for($i=0;$i<count($doctorArr);$i++) 
				 {  
				?> 
				 <option value="<?=$doctorArr[$i]['id']?>" <?php if($userData['group_id']==3 && $userData['id']==$doctorArr[$i]['id']) echo "selected='selected'"; ?>><?=$doctorArr[$i]['name']?></option> 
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
				<option value="">--Select--</option> 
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
			<!-- <input type="text" name="dosage" class="form-control" id="dosage" placeholder="00 mg" required> -->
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
				<option value="500-Mg">500 Mg</option>
				<option value="1-Drop">1 Drop</option>
				<option value="2-Drop">2 Drop</option>
				<option value="3-Drop">3 Drop</option>
				<option value="4-Drop">4 Drop</option>
				<option value="5-Drop">5 Drop</option>
			</select>
		</td>
		<td><input type="text" name="days" class="form-control" id="for_days" required> </td>
		<td><input type="text" name="remark" class="form-control" id="remark"></td>
		<td><button type="submit" class="btn btn-success">Save</button></td>
		<?php echo form_close(); ?>
    </tr>
	<?php  
	 $this->CI->load->model('Medicine_model');
	 $dataMedicine = $this->CI->Medicine_model->get_patient_medicine_list($patient['id']);
	foreach($dataMedicine as $c){ ?>
    <tr>
	    <td><?php 
		  $this->CI->load->model('Medicine_model');
		  $medicineArr = $this->CI->Medicine_model->get_medicine($c['medicine_id']);
		  echo $medicineArr['name'];
			?>
	 </td>
	 <td><?php echo $c['medicine_name'] ? $c['medicine_name'] : 'N/A'; ?></td>
	  <td><?php echo $c['qty']; ?></td>
		<td><?php 
		  $this->CI->load->model('Doctor_model');
		  $doctorArr = $this->CI->Doctor_model->get_doctor($c['doctor_id']);
		   echo $doctorArr['name'] ? $doctorArr['name'] : 'N/A';
		  ?>
	 </td>
		<td>
		<?php 
		 $nurseArr = $this->CI->Nurse_model->get_nurse($c['room_attendant_id']);
		 echo $nurseArr['name'] ? $nurseArr['name'] : 'N/A'; 
		 ?>
		 </td>
		 <td><?php echo $c['dosage']; ?></td>
		 <td><?php echo $c['frequency']; ?></td>
		 <td><?php echo $c['days']; ?></td>
		 <td><?php echo $c['remark']; ?></td>
		  <td> <?php 
		  if($c['medicine_type']!='outside'){
            if($c['status']=="pending"){ ?>
			  <button type="button" class="btn btn-outline-warning mb-2 mr-2"><i class="ti-shine"></i>  <?php echo ucfirst($c['status']); ?></button>	
			  <?php }else{ ?>
			  <button type="button" class="btn btn-outline-info mb-2 mr-2"><i class="ti-check"></i>  <?php echo ucfirst($c['status']); ?></button>	 
			 <?php  }
           }else{ echo "N\A"; }
			 ?>
	    </td>
		<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?> </td>
        <td><a href="<?php echo site_url('doctor/patient/medicine_edit/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a> </td>		 
    </tr>
	<?php } ?>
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
<!--End of No data//-->
<?php

$opedFreeMedicine = $this->CI->Medicine_model->get_patient_open_medicine_list($patient['id']);
?>
<div class="col-md-12 mt-5 mb-5" style="border:2px solid; background:#f1f3fa;"> 
<h5>Patient Open Free medicine Details</h5>
<!--Data display of branch-->       
<table class="table table-striped table-bordered tbl_medicine">
    <tr>
	  <th>Medicine</th>
		<th>QTY</th>
		<th>By Doctor</th>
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
	  <td><?php echo $openMedicine['doctor_id']; ?></td>
	  <td><?php echo $openMedicine['dosage']; ?></td>
	  <td><?php echo $openMedicine['frequency']; ?></td>
	  <td><?php echo $openMedicine['days']; ?></td>
	  <td><?php echo $openMedicine['remark']; ?></td>
	  <td><?php echo ucfirst($openMedicine['patient_type']); ?></td>
	  <td>
	  <?php if($openMedicine['status']=="pending" && $this->session->userdata('group_id')==5){ ?>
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
		 <a href="<?php echo site_url('doctor/patient/open_free_medicine_edit/'.$openMedicine['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a> 
		 <?php }else{ echo 'N/A'; } ?>
		 </td>	
	<tr>
	  <?php } 
	 }	  ?>
</table>	
</div>
<script>
$('.select_search').select2();
</script>




	   