<div class="padding_10">
   <a href="<?php echo site_url('doctor/dutychart/index'); ?>" class="btn btn-success float_right">Refresh</a>	
</div>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Duty Roaster'); ?></h5>
<?php if(!empty($shiftMonth)){ $dutyMonth=$shiftMonth; }else{  $dutyMonth=date('m-Y'); } ?>
<!--Action-->
<div>
    	<div class="float_left padding_10">
	<a class="mb-2" href="<?php echo base_url(); ?>public/duty_roaster.xlsx" class=" float_left text-success">Sample excel file</a><br>
	   <?php echo form_open_multipart('doctor/dutychart/upload_duty/',array("class"=>"form-horizontal")); ?>
		<i class="fa fa-upload"></i> Upload Excell <input type="file" name="duty_excell" value="" required>
		<button type="submit" name="submit" class="btn btn-sm btn-success">Upload</button> 
        <?php echo form_close(); ?>			
	</div>
	  <div class="float_right">
	  <?php echo form_open_multipart('doctor/dutychart/search/',array("class"=>"form-horizontal mt-2")); ?>
		<ul class="left-side-navbar d-flex align-items-center">
			<li>               
			   <label class="label-3">Select Month</label>
			   <select name="duty_month"  id="duty_month" class="form-control-static input-d"> 
				<?php
				  $this->CI->load->model('Dutychart_model');
				  $dataArrMonth = $this->CI->Dutychart_model->get_all_dutychart_month();
				 for($i=0;$i<count($dataArrMonth);$i++) 
				 {  
				?> 
				 <option value="<?=$dataArrMonth[$i]['shift_month']?>" <?php if($dutyMonth==$dataArrMonth[$i]['shift_month']){ echo "selected";} ?>>
				 <?=date("M-Y", strtotime('01-'.$dataArrMonth[$i]['shift_month']))?></option> 
				<?php 
				 } 
				?> 
			</select>
			</li>
			<li>               
			  <label class="label-4" > Emp ID.</label> <input name="emp_id" type="text" value="<?php echo $this->input->post('emp_id'); ?>" autocomplete="off" class="form-control-static input-d">
			</li>
			</li>
		<div class="float_left pl-10">
			<button type="submit" class="mr-0 btn btn-sm btn-success float_left ml-3">Search</button>  
		</div>	
	  </li>
		</ul>
	  <?php echo form_close(); ?>			
	</div>
	

</div>
<!--End of Action//--> 
   <div style="clear:both;"></div>    
<!--Data display of branch-->  
<style>
.wrapper1, .wrapper2 { width: 100%; overflow-x: scroll; overflow-y: hidden; }
.wrapper1 { height: 20px; }
.wrapper2 {}
.div1 { height: 20px; }
.div2 { overflow: none; }

.input-d {
    padding: 6px;
}
</style>
<h5 class="font-20 mt-15 mb-1 text-center"><?php echo date('F', strtotime('01-'.$dutyMonth)).' Duty Roaster'; ?></h5>     
<div class="wrapper1">
	<div class="div1"></div>
</div>
<div class="wrapper2">
<div class="div2" id="fixTableHead">
<table id="state-saving" class="table dt-responsive table-bordered">
<thead>
    <tr>
	    <th>#</th>
		<th>Emp Name</th>
		<th>Emp ID</th>
		<th>DESIGNATION</th>
		<th>Room No</th>
		<?php 
		  $lastDay=date('t');
		  for($i=1;$i<=$lastDay;$i++){ 
             $longdate=date('Y-m-'.$i);
			 $weekDay=date('D', strtotime($longdate));
			 echo "<th data-orderable='false' class='text-center'>$i <br>";
			 if($weekDay=='Sun'){
				echo '<span class="text-danger font-weight-bold">'.$weekDay.'</span>';
			 }else{
			   if($i==date('d')){
                echo '<span class="btn-success p-1">'.$weekDay.'</span>';
			   }else{				   
			    echo $weekDay;
               } 			   
			 }
			 echo "</th>"; 
		   } 
		 ?>
    <td>Action</td>		 
    </tr>
</thead>
<tbody>	    
	<?php $sr=1;
	foreach($doctor as $doc){ ?>
	<tr>
	<td><?php echo $sr; ?></td>
	<td><a href="<?php echo site_url('doctor/dutychart/save/doc_'.$doc['id']); ?>"><?php echo $doc['name']; ?></a></td>
	<td><?php echo $doc['emp_id']; ?></td>
	<td>Doctor</td>
	<?php 
	     //$dutyMonth=date('m-Y');
		 $this->CI->load->model('Dutychart_model');
	     $uderDuty = $this->CI->Dutychart_model->get_user_monthly_duty_chart($doc['id'],$dutyMonth,'DOCTOR');
		 echo '<td>'.$uderDuty['room_no'].'</td>';
		 $shift=json_decode($uderDuty['shift'], true);
		  $shiftHour=json_decode($uderDuty['shift_hour'], true);
		  $lastDay=date('t');
		  for($i=1;$i<=$lastDay;$i++){
            echo "<td>";
			if($shift[$i]=="WO"){ 
			  echo '<span class="text-danger  font-weight-bold">'.$shift[$i].'</span>'; 
			 }else{ 
			  echo $shift[$i];
              echo "<br>".$shiftHour[$i];
			 }
			echo "</td>";             
			} 
		 ?>
    <td><a href="<?php echo site_url('doctor/dutychart/save/doc_'.$doc['id']); ?>" class="action-icon"><i class="zmdi zmdi-edit"></i></a></td>		 
	</tr>
	<?php $sr++; } 
	
	//nurse listing start here
	
	foreach($nurse as $nur){ ?>
	<tr>
	<td><?php echo $sr; ?></td>
	<td><a href="<?php echo site_url('doctor/dutychart/save/nur_'.$nur['id']); ?>"><?php echo $nur['name']; ?></a></td>
	<td><?php echo $nur['emp_id']; ?></td>
	<td>Nurse</td>
	<?php 
	     //$dutyMonth=date('m-Y');
		 $this->CI->load->model('Dutychart_model');
	     $uderDuty = $this->CI->Dutychart_model->get_user_monthly_duty_chart($nur['id'],$dutyMonth,'NURSE');
		  echo '<td>'.$uderDuty['room_no'].'</td>';
		  $shift=json_decode($uderDuty['shift'], true);
		  $shiftHour=json_decode($uderDuty['shift_hour'], true);
		  $lastDay=date('t');
		  for($i=1;$i<=$lastDay;$i++){
            echo "<td>";
			if($shift[$i]=="WO"){ 
			  echo '<span class="text-danger font-weight-bold">'.$shift[$i].'</span>'; 
			 }else{ 
			  echo $shift[$i];
              echo "<br>".$shiftHour[$i];
			 }
			echo "</td>";             
			} 
		 ?>
    <td><a href="<?php echo site_url('doctor/dutychart/save/nur_'.$nur['id']); ?>" class="action-icon"><i class="zmdi zmdi-edit"></i></a></td>		 
	</tr>
	<?php $sr++; } 
	
	//User listing start here
	
	foreach($users as $user){ ?>
	<tr>
	<td><?php echo $sr; ?></td>
	<td><a href="<?php echo site_url('doctor/dutychart/save/user_'.$user['id']); ?>"><?php echo $user['name']; ?></a></td>
	<td><?php echo $user['emp_id']; ?></td>
	<td><?php echo $user['group_name']; ?></td>
	<?php 
	     //$dutyMonth=date('m-Y');
		 $this->CI->load->model('Dutychart_model');
	     $uderDuty = $this->CI->Dutychart_model->get_user_monthly_duty_chart($user['id'],$dutyMonth,'USER');
		  echo '<td>'.$uderDuty['room_no'].'</td>';
		  $shift=json_decode($uderDuty['shift'], true);
		  $shiftHour=json_decode($uderDuty['shift_hour'], true);
		  $lastDay=date('t');
		  for($i=1;$i<=$lastDay;$i++){
            echo "<td>";
			if($shift[$i]=="WO"){ 
			  echo '<span class="text-danger font-weight-bold">'.$shift[$i].'</span>'; 
			 }else{ 
			  echo $shift[$i];
              echo "<br>".$shiftHour[$i];
			 }
			echo "</td>";             
			} 
		 ?>
    <td><a href="<?php echo site_url('doctor/dutychart/save/user_'.$user['id']); ?>" class="action-icon"><i class="zmdi zmdi-edit"></i></a></td>		 
	</tr>
	<?php $sr++; } ?>
</tbody>		
</table>
</div>
</div>
<!--End of Data display of Duty Roaster//--> 

<script>
 $(function () {
    $('.wrapper1').on('scroll', function (e) {
        $('.wrapper2').scrollLeft($('.wrapper1').scrollLeft());
    }); 
    $('.wrapper2').on('scroll', function (e) {
        $('.wrapper1').scrollLeft($('.wrapper2').scrollLeft());
    });
});
$(window).on('load', function (e) {
    $('.div1').width($('table').width());
    $('.div2').width($('table').width());
});
</script>

<style>
    #fixTableHead {
      overflow-y: auto;
      max-height: 600px;
    }
    #fixTableHead thead th {
      position: sticky;
      top: 0;
      background: #ABDD93;
    }
    table {
      border-collapse: collapse;        
      width: 100%;
    }
  </style>
