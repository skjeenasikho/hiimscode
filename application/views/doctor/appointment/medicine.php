<a  href="<?php echo site_url('doctor/appointment/details/'.$appointment['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<div class="padding_10 float_right">
<button type="button" class="btn btn-info" id="show_hidden_form">Add Medicine</button>
</div>
<div class="clearfix"></div>
<div class="padding_10">
<?php  
   $this->CI->load->model('Registration_model');
   $patientArr = $this->CI->Registration_model->get_patient_registration($appointment['patient_id']);
   ?>
<span><b>Patient:</b> <?php echo $patientArr['patient'].'('.$patientArr['uhid'].')'; ?>  <b>Admit Date:</b> <?php echo date("d-m-Y h:i A", strtotime($appointment['created_at'])); ?></span>
</div>
<!--Data display of branch-->       
<table class="table table-striped table-bordered">
    <tr>
		<th>Medicine</th>
		<th>Med Name <span class="small">(if not in stock)</span></th>
		<th>QTY</th>
		<th>By Doctor</th>
		<th>Dosage</th>
		<th>Frequency</th>
		<th>Days</th>
		<th>remark</th>
		<th>Status</th>
		<th>Date</th>
        <th>Action</th>		
    </tr>
		 <tr class="hidden_form" style="display:none;">
	 <?php echo form_open_multipart('doctor/appointment/medicine/'.$appointment['id'],array("class"=>"form-horizontal")); ?>
	 <input type="hidden" name="medicine_type"  id="medicine_type"  value="paid">
		<td>
		    <?php 
             $this->CI->load->model('Medicine_model'); 
             $dataArr = $this->CI->Medicine_model->get_branch_medicine($appointment['branch_id']); 
	      ?>
	        <select name="medicine_id" id="medicine_id" class="form-control select_search" required>
	           <option>---- Select ----</option> 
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
		<?php
		  $this->CI->load->model('Doctor_model');
		  $doctorArr = $this->CI->Doctor_model->get_branch_doctors($appointment['branch_id']); 
		 ?>
            <select name="doctor_id"  id="doctor_id"  class="form-control" required> 
				<option value="">---- Select ----</option> 
				<?php 
				 for($i=0;$i<count($doctorArr);$i++) 
				 {  
				?> 
				  <option value="<?=$doctorArr[$i]['id']?>" <?php if($appointment['doctor_id']==$doctorArr[$i]['id']) echo "selected"; ?> ><?=$doctorArr[$i]['name']?></option> 
				<?php 
				 } 
				?> 
			</select>
	    </td>
		<td><input type="text" name="dosage" class="form-control" id="dosage" placeholder="00 mg" required> </td>
		<td><input type="text" name="frequency" class="form-control" id="frequency" placeholder="0-0-0" required> </td>
		<td><input type="text" name="days" class="form-control" id="days" required> </td>
		<td><input type="text" name="remark" class="form-control" id="remark"></td>
		<td><button type="submit" class="btn btn-success">Save</button></td>
		<?php echo form_close(); ?>
    </tr>
	<?php 
	 $this->CI->load->model('Medicine_model');
	 $dataMedicine = $this->CI->Medicine_model->get_opd_patient_medicine_list($appointment['id']);
	foreach($dataMedicine as $c){ ?>
    <tr>
	 <td><?php echo $c['medicine_name']; ?> </td>
	 <td><?php echo $c['outside_medicine_name'] ? $c['outside_medicine_name'] : 'N/A'; ?></td>
	  <td><?php echo $c['qty']; ?></td>
		<td><?php 
		  $this->CI->load->model('Doctor_model');
		  $doctorArr = $this->CI->Doctor_model->get_doctor($c['doctor_id']);
		   echo $doctorArr['name'] ? $doctorArr['name'] : 'N/A';
		  ?>
	 </td>		
	 <td><?php echo $c['dosage']; ?></td>
	 <td><?php echo $c['frequency']; ?></td>
	 <td><?php echo $c['days']; ?></td>
	 <td><?php echo $c['remark']; ?></td>
	 <td> <?php  if($c['medicine_type']!='outside'){
		 if($c['status']=="pending"){ ?>
		  <button type="button" class="btn btn-outline-warning mb-2 mr-2"><i class="ti-shine"></i>  <?php echo ucfirst($c['status']); ?></button>	
		  <?php }else{ ?>
		  <button type="button" class="btn btn-outline-info mb-2 mr-2"><i class="ti-check"></i>  <?php echo ucfirst($c['status']); ?></button>	 
		 <?php  } 
		   }else{ echo "N\A"; }
		   ?>
	</td>
	 <td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?> </td>	
	 <td><a href="<?php echo site_url('doctor/appointment/medicine_edit/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a> </td>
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
<script>
$('.select_search').select2();
</script>			