<div class="padding_10">
		   <a href="<?php echo site_url('doctor/appointment/appointment_history'); ?>" class="btn btn-success float_right">Refresh</a>	
	</div>
	<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Appointment History'); ?></h5>
<!--Action-->
<div>  
	<div class="float_right padding_10" style="display:none;">		    
	<i class="fa fa-download"></i> Export <select name="xeport_type" class="select"
			onChange="window.open('<?php echo site_url('doctor/appointment/export'); ?>/'+this.value, '_blank')">	
			<option>Select..</option>
			<option>Pdf</option>
			<option>CSV</option>
		</select>
	</div>
	<?php echo form_open_multipart('doctor/appointment/search_history/',array("class"=>"form-horizontal")); ?>  	
	 <div class="float_left padding_10">
	     <?php   
		       $branchID=$this->session->userdata('login_branch'); 
			   $login_type=$this->session->userdata('login_type');	
			    echo '<input name="branch_id" type="hidden" value="'.$branchID.'">';
			    if(!empty($branchID)  && $login_type=='nurse'){
				$this->CI->load->model('Doctor_model');	
				$dataArr = $this->CI->Doctor_model->get_branch_doctors($branchID); 
			   ?>
			   <select name="doctor_id"  id="search_doctor_id"  class="form-control"> 
				<option value="">--Select doctor--</option> 
				<?php 
				 for($i=0;$i<count($dataArr);$i++) 
				 {  
				?> 
				 <option value="<?=$dataArr[$i]['id']?>" <?php if($doctor_id==$dataArr[$i]['id']){ echo "selected";} ?>><?=$dataArr[$i]['name']?></option> 
				<?php 
				 } 
				?> 
			  </select>
			   <?php }else{ 
		      $doctorId=$this->session->userdata('id');
		      echo '<input name="doctor_id" type="hidden" value="'.$doctorId.'">'; 
		      } ?>
			  </div>
			   <div  class="float_left padding_10">
			<ul class="left-side-navbar d-flex align-items-center">
				<li class="mr-15">               
				   Date From <input name="from_date" type="text" value="<?php echo isset($key)?$this->input->post('from_date'):'';?>" class="form-control-static datepicker">
				</li>
				<li>               
				   to <input name="to_date" type="text" value="<?php echo isset($key)?$this->input->post('to_date'):'';?>" class="form-control-static to_datepicker">
				</li>
			</ul>
	    </div>
	<div  class="float_left padding_10">
		<ul class="left-side-navbar d-flex align-items-center">
			<li class="hide-phone app-search mr-15">               
                    <input name="key" type="text"
				value="<?php echo isset($key)?$this->input->post('key'):'';?>" placeholder="Search by patient details..."
				class="form-control">
			        
            </li>
		</ul>
	</div>
	  <div  class="float_left padding_10">
	    <button type="submit" class="mr-0 btn btn-success float_left">Search</button>  
       </div>
	 <?php echo form_close(); ?>
</div>
<!--End of Action//--> 
   
<!--Data display of appointment-->       
<table class="table table-striped table-bordered">
    <tr>
	    <th>#</th>
		<th>UHID</th>
		<th>Patient</th>
		<th>Doctor</th>
		<th>App Date</th>
		<th>App Time</th>
		<th>Gender</th>
		<th>Age</th>
		<th>Contact</th>
		<th>City</th>
		<th>State</th>
		<th>Created At</th>
		<th>Actions</th>
    </tr>
	<?php @$record_num = end($this->uri->segment_array()); 
	      $sr= $record_num>0 ? $record_num+1 : 1;
	  foreach($appointment as $c){ ?>
    <tr>
	    <td><?php echo $sr; ?></td>
		<td><?php echo $c['uhid']; ?></td>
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
		<td><?php echo date("d-m-Y", strtotime($c['date_app'])); ?></td>
		<td><?php echo $c['time_slot']; ?></td>
		<td><?php echo $patientArr['gender']; ?></td>
		<td><?php echo $patientArr['age']; ?></td>
		<td><?php echo $patientArr['contact_number']; ?></td>
		<td><?php echo $patientArr['city']; ?></td>
		<td><?php echo $patientArr['state']; ?></td>
		<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?></td>
		<td>
		     <?php
		    $this->CI->load->model('Payment_model');
		    $patientPaymentArr = $this->CI->Payment_model->get_patient_appointment_payment($c['id'],$c['date_app']);
		    if(empty($patientPaymentArr)){
			  echo '<span class="text-danger" title="payment Pending">Cancel</a>'; 
		    }else{ ?> 
            <a href="<?php echo site_url('doctor/appointment/history_details/'.$c['id']); ?>"  class="action-icon" title="view"> <i class="zmdi zmdi-eye"></i></a>
			<?php } ?>
        </td>
    </tr>
	<?php $sr++; } ?>
</table>
<!--End of Data display of appointment//--> 

<!--No data-->
<?php
	if(count($appointment)==0){
?>
 <div align="center"><h3>Data is not exists</h3></div>
<?php
	}
?>
<!--End of No data//-->

<!--Pagination-->
<?php
	echo $link;
?>
<!--End of Pagination//-->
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
	  if(new Date(endDate) <= new Date(startDate))
		{ 
	     alert("End Date must be greater then start date"); 
		 $(".to_datepicker").val('');
		}
	 }		
});
</script>  
