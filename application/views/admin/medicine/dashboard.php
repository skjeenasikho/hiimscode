<div class="padding_10">
<a href="<?php echo site_url('admin/medicine/dashboard'); ?>" class="btn btn-success float_right">Refresh</a>
</div>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Medicine Pending Patient List'); ?></h5>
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
		<th>Gender</th>
		<th>Type</th>
		<th>Admit Date</th>
		<th>Actions</th>
    </tr>
 </thead>
  <tbody>
	<?php $sr=1;
	    usort($patient,'date_compare');
	    foreach($patient as $c){ 
		 $patientRegID=$c['apt_id'] ? $c['apt_id'] : $c['pt_id'];
		?>
      <tr>
	     <td><?php echo $sr; ?></td>
		  	<td>
			<?php
			   $this->CI->load->model('Registration_model');
			   $patientArr = $this->CI->Registration_model->get_patient_registration($patientRegID);
			   ?>
			   <?php if($c['patient_type']=='opd'){ ?>
              <a href="<?php echo site_url('admin/appointment/medicine/'.$c['patient_id']); ?>" target="_blank" title="view"><?php echo $patientArr['uhid']; ?></a>
		       <?php }else{ ?>
			  <a href="<?php echo site_url('admin/patient/medicine/'.$c['patient_id']); ?>" target="_blank" title="view"> <?php echo $patientArr['uhid']; ?></a>
		     <?php } ?>
		   </td>
           <td><?php echo $patientArr['patient']; ?></td>		   
		   <td><?php
			   $this->CI->load->model('Doctor_model');
			   $dataArr = $this->CI->Doctor_model->get_doctor($c['doctor_id']);
			   echo $dataArr['name'];?>
			</td>
			<td><?php echo $patientArr['address']; ?></td>
			<td><?php echo  "XXXXX".substr($patientArr['contact_number'], 5, 12); ?></td>
			<td><?php echo $patientArr['gender']; ?></td>
			<td><?php echo ucfirst($c['patient_type']); ?></td>
		    <td><?php echo date("d-m-Y h:i A", strtotime($c['created_at'])); ?></td>
		<td>
		<?php if($c['patient_type']=='opd'){ ?>
            <a href="<?php echo site_url('admin/appointment/medicine/'.$c['patient_id']); ?>" target="_blank" class="action-icon" title="view"> <i class="zmdi zmdi-eye"></i></a>
		<?php }else{ ?>
			<a href="<?php echo site_url('admin/patient/medicine/'.$c['patient_id']); ?>" target="_blank" class="action-icon" title="view"> <i class="zmdi zmdi-eye"></i></a>
		<?php } ?>
        </td>
    </tr>
	<?php $sr++; } ?>
 </tbody>	
</table>
<!--End of Data display of patient//--> 

<!--No data-->
<?php
	if(count($patient)==0){
?>
 <div align="center"><h3>Data is not exists</h3></div>
<?php
	}

function date_compare($array1, $array2){
	$ad = strtotime($array1['created_at']);
	$bd = strtotime($array2['created_at']);
	return ($bd-$ad);
}
?>
<!--End of No data//-->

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