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
		<th>DC ID</th>
		<th>Name</th>
		<th>Doctor</th>
		<th>Address</th>
		<th>Phone</th>
		<th>Sex</th>
		<th>Age</th>
		<th>Bloodgroup</th>
		<th>Type</th>
		<th>Admit Date</th>
		<th>Actions</th>
    </tr>
</thead>	
<tbody>	
	<?php $sr= 1;
	    foreach($patient as $c){ ?>
    <tr>
	     <td><?php echo $sr; ?></td>
		 <?php if($branchId==0){ ?>
		 <td><?php
		   $this->CI->load->model('Branch_model');
		   $dataArr = $this->CI->Branch_model->get_branch($c['branch_id']);
		   echo $dataArr['name'];?>
		 </td>
		 <?php } ?>
		  <td><a href="<?php echo site_url('admin/patient/details/'.$c['id']); ?>" target="_blank" title="view"><?php echo $c['uhid']; ?></a></td>
		  <td><?php echo $c['patient_id']; ?></td>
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
			<td><?php echo $patientArr['blood_group']; ?></td>
			<td><?php echo $patientArr['patient_type']; ?></td>
		    <td><?php echo date("d-m-Y h:i A", strtotime($c['created_at'])); ?></td>
		<td>
            <a href="<?php echo site_url('admin/patient/details/'.$c['id']); ?>" target="_blank" class="action-icon" title="view"> <i class="zmdi zmdi-eye"></i></a>
            <a href="<?php echo site_url('admin/patient/save/'.$c['id']); ?>" target="_blank" class="action-icon" title="edit"> <i class="zmdi zmdi-edit"></i></a>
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