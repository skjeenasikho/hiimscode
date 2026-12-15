<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Patient'); ?></h5>
<div style="clear:both;"></div>    
<!--Data display of patient-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	    <th>#</th>	
		<th>UHID</th>
		<th>Name</th>
		<th>Doctor</th>
		<th>Address</th>
		<th>Phone</th>
		<th>Sex</th>
		<th>Age</th>
		<th>Type</th>
		<th>Admit Date</th>
		<th>Actions</th>
    </tr>
</thead>
<tbody>		
	<?php $sr=1;
	   foreach($patient as $c){ 
	   	     $regDate=date("d-m-Y", strtotime($c['created_at']));
			 $today=date("d-m-Y");
			 $diff = strtotime($today) - strtotime($regDate);
             $totalDays=round($diff / 86400);
	  	    ?>
			<?php //if($totalDays==6 || $totalDays==7) echo 'bgcolor="#FAEBD7"'; ?>
		 <tr <?php if (!empty($c['package_end_date']) && $c['package_end_date'] <= date('Y-m-d')) echo 'bgcolor="#FAEBD7"'; ?>> 
	     <td><?php echo $sr; ?>	</td>	
		 <td><a href="<?php echo site_url('admin/patient/details/'.$c['id']); ?>" target="_blank" title="view"><?php echo $c['uhid']; ?></a></td>		
	    	<td>
			<?php
			   $this->CI->load->model('Registration_model');
			   $patientArr = $this->CI->Registration_model->get_patient_registration($c['patient_id']);
			   echo $patientArr['patient'];?>
		   </td>		
			<td><?php
			   $this->CI->load->model('Doctor_model');
			   $dataArr = $this->CI->Doctor_model->get_doctor($c['doctor_id']);
			   echo $dataArr['name'];?>
			</td>
			<td><?php echo $patientArr['address']; ?></td>
			<td><?php echo "XXXXX".substr($patientArr['contact_number'], 5, 12); ?></td>
			<td><?php echo $patientArr['gender']; ?></td>
			<td><?php echo $patientArr['age']; ?></td>
			<td><?php echo $patientArr['patient_type']; ?></td>
		    <td><?php echo date("d-m-Y h:i A", strtotime($c['created_at'])); ?>
			</td>
		<td>
		    <a href="#"  class="action-icon make_vip_patient" id="<?=$c['id']?>" data-id="<?=$c['id']?>" data-toggle="modal" data-target="#clickVipConfirmModal">
			<?php if($c['vip']=='yes'){ 
			echo '<i id="vip_patient_icon_'.$c['id'].'" class="fa fa-star text-warning font-22" title="VIP Patient"></i>';
			}else{
            echo '<i id="vip_patient_icon_'.$c['id'].'" class="fa fa-star-o text-warning font-22" title="Normal Patient"></i>';
			} ?>
			</a>

            <a href="<?php echo site_url('admin/patient/details/'.$c['id']); ?>" target="_blank" class="action-icon" title="view"> <i class="zmdi zmdi-eye"></i></a>
            <a href="<?php echo site_url('admin/patient/save/'.$c['id']); ?>" target="_blank" class="action-icon" title="edit"> <i class="zmdi zmdi-edit"></i></a>
			
        </td>
    </tr>
	<?php $sr++; } ?>
</tbody>		
</table>
<!--End of Data display of patient//--> 

<?php include('vip_confirm_modal.php'); ?>
