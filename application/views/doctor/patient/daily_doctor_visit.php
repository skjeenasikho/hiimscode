<div class="card">
<div class="card-body">
<!--Data display of branch-->       
<table  id="basic-datatable_wrapper" class="table activate-select dt-responsive nowrap">
    <tr>
		<th>#</th>
		<th width="130">UHID</th>
		<th width="160">Patient</th>
		<th colspan="10">Visit Date</th>
		
    </tr>
	<?php  $sr=1;
	$this->load->model('Doctor_model');
	foreach($patient as $c){ ?>
    <tr class="w-100">
	    <td><?php echo $sr; ?></td>
    	<td><a href="<?php echo site_url('doctor/patient/doctor_visit/'.$c['id']); ?>" title="view" target="_blank"><?php echo $c['uhid']; ?></a></td>
		<td><?php echo $c['patient_name']; ?></td>	
		<?php
   	     $doctor_visit=$this->Doctor_model->chcek_daily_doctor_visit($c['id']); 
		  $begin = new DateTime($c['start_date']);
		  $end   = new DateTime($c['end_date']);
		  for($i = $begin; $i <= $end; $i->modify('+1 day')){
		  if(!empty($doctor_visit)){
		     $checkDate = in_array($i->format("Y-m-d"), array_column($doctor_visit, 'created_at'));
			  if($checkDate==true){
			    echo "<td><span class='btn-success daily_visit_box'>".$i->format("d-M")."&nbsp; &nbsp;<input type='checkbox' checked disabled></span></td>";
			  }else{
				if($i->format("Y-m-d")<date("Y-m-d"))  
				 echo "<td><span class='btn-danger daily_visit_box'>".$i->format("d-M")."&nbsp; &nbsp;<input type='checkbox' disabled></span></td>";
			    else
				 echo "<td>".$i->format("d-M")."&nbsp; &nbsp;<input type='checkbox' disabled></td>";   
			  }
		   }else{	  
		       if($i->format("Y-m-d")<date("Y-m-d"))  
				echo "<td><span class='btn-danger daily_visit_box'>".$i->format("d-M")."&nbsp; &nbsp;<input type='checkbox' disabled></span></td>";
			   else
				echo "<td>".$i->format("d-M")."&nbsp; &nbsp;<input type='checkbox' disabled></td>";
               		
		   }
		  }
		 ?>
    </tr>
	
	<?php $sr++; } ?>
</table>
</div>
</div>
<!--End of Data display of branch//--> 
<!--No data-->
<?php
	if(count($patient)==0){
?>
 <div align="center"><h3>Data is not exists</h3></div>
<?php
	}
?>
<!--End of No data//-->
<style>
.daily_visit_box{
 padding: 5px 8px;
border-radius: 4px;	
margin: 2px 0px;
display: flex;
}

</style>
			