<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Day Care Patient'); ?></h5>
    <div style="clear:both;"></div>   
<!--Data display of patient-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	    <th>#</th>
		<?php if($branchId==0){ ?>
		<th>Branch</th>
		<?php } ?>
		<th>UHID</th>
		<th>Name</th>
		<th>Doctor</th>
		<th>Phone</th>
		<th>Sex</th>
		<th>Age</th>
		<th>Type</th>
		<th>Prescribed Days</th>
		<th>Received</th>
		<th>Last therapy date</th>	
		<th>Admit Date</th>
		<th>Actions</th>
    </tr>
</thead>	
<tbody>	
	<?php $sr= 1;
	$this->CI->load->model('Registration_model');
	 $this->CI->load->model('Doctor_model');
	 $this->CI->load->model('Therapy_model');
	    foreach($patient as $c){ 
	    $plannerArr = $this->CI->Therapy_model->get_patient_therapy_planner_detail($c['uhid']);
	    ?>
    <tr>
	     <td><?php echo $sr; ?></td>
		 <?php if($branchId==0){ ?>
		 <td><?php
		   $this->CI->load->model('Branch_model');
		   $dataArr = $this->CI->Branch_model->get_branch($c['branch_id']);
		   echo $dataArr['name'];?>
		 </td>
		 <?php } ?>
		  <td><a href="<?php echo site_url('clinic/patient/details/'.$c['id']); ?>" target="_blank" title="view"><?php echo $c['uhid']; ?></a></td>
	    	<td>
			<?php
			   
			   $patientArr = $this->CI->Registration_model->get_patient_registration($c['patient_id']);
			   echo $patientArr['patient'];?>
		   </td>	
		   <td><?php
			  
			   $dataArr = $this->CI->Doctor_model->get_doctor($c['doctor_id']);
			   echo $dataArr['name'];?>
			</td>
			<td><?php echo "XXXXX".substr($patientArr['contact_number'], 5, 12); ?></td>
			<td><?php echo $patientArr['gender']; ?></td>
			<td><?php echo $patientArr['age']; ?></td>
			<td><?php echo $patientArr['patient_type']; ?></td>
			<td><?php echo $plannerArr['prescribed_days'] ? $plannerArr['prescribed_days'] : 'N\A'; ?></td>
		    <td><?php if($plannerArr['day_number']==NULL){
			 echo "N\A"; 
		  } else{ echo $plannerArr['day_number'];
		  }?></td>
		    <td><?php 
		      if($plannerArr['therapy_date']=='0000-00-00' || $plannerArr['therapy_date']==NULL){
				   echo "N\A"; 
			    }else{ echo date("d-m-Y", strtotime($plannerArr['therapy_date'])); } ?>
		    </td>
		    <td><?php echo date("d-m-Y", strtotime($c['created_at'])); ?></td>
		<td>
            <a href="<?php echo site_url('clinic/patient/details/'.$c['id']); ?>" target="_blank" class="action-icon" title="view"> <i class="zmdi zmdi-eye"></i></a>
            <a href="<?php echo site_url('clinic/patient/save/'.$c['id']); ?>" target="_blank" class="action-icon" title="edit"> <i class="zmdi zmdi-edit"></i></a>
        </td>
    </tr>
	<?php $sr++; } ?>
</tbody>		
</table>
<!--End of Data display of patient//--> 

<!--JQuery-->
<script>
	$( ".datepicker" ).datepicker({
		dateFormat: "yy-mm-dd", 
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(startDate, inst) 
		 { 
		  var endDate=$(".to_datepicker").val();
		  if(new Date(startDate) > new Date(endDate))
			{ 
	        alert("Start Date must be less then end date"); 
		    $(".datepicker").val('');
		   }
	    }
	});
	
	$( ".to_datepicker" ).datepicker({	
	dateFormat: "yy-mm-dd", 
	changeYear: true,
	changeMonth: true,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',	
    onSelect: function(endDate, inst) 
	 { 
	 var startDate=$(".datepicker").val();
	  if(new Date(endDate) < new Date(startDate))
		{ 
	     alert("End Date must be greater then start date"); 
		 $(".to_datepicker").val('');
		}
	 }		
});
</script>  