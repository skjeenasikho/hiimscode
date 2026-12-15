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
	  <td><?php echo $openMedicine['doctor_name']; ?></td>
	  <td><?php echo $openMedicine['dosage']; ?></td>
	  <td><?php echo $openMedicine['frequency']; ?></td>
	  <td><?php echo $openMedicine['days']; ?></td>
	  <td><?php echo ucfirst($openMedicine['patient_type']); ?></td>
	  <td><?php echo $openMedicine['remark']; ?></td>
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
		 <a href="<?php echo site_url('admin/patient/open_free_medicine_edit/'.$openMedicine['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a> 
		 <a href="<?php echo site_url('admin/patient/open_free_medicine_delete/'.$openMedicine['id']); ?>" class="action-icon" onclick="return confirm('Are you sure?');"> <i class="zmdi zmdi-delete"></i></a> 
		 <?php }else{ echo 'N/A'; } ?>
		 </td>	
	<tr>
	  <?php } 
	 }	  ?>
</table>