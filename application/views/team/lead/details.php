<a href="<?php echo site_url('team/lead/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<!--Data display of appointment with id--> 
<?php 
	$c = $lead;
?> 

<br><br>
	  
<div class="form-group"> 
<div class="row">		
<div class="col-md-12"> 
	<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Follow Up'); ?></h5> 
	<div class="padding_10 float_right">
	<span type="button" class="btn btn-sm btn-info" id="<?=$c['id'];?>" data-id="<?=$c['id'];?>" data-uhid="<?=$c['uhid'];?>" data-toggle="modal" onClick="closeagentFollowupLead(this)">Close Lead</span>
    </div>
	  <table class="table table-striped table-bordered">         
		<tr><th>Date</th><th>remark</th><th>Completed date</th><th>Status</th></tr>
		<?php 
		 $this->CI->load->model('Agent_followup_model');
		 $pfollowup = $this->CI->Agent_followup_model->get_patient_followup($c['id']); 
		 foreach( $pfollowup as  $followup){
		 ?>
		 <tr>
		  <td><?php echo date("d-m-Y", strtotime($followup['followup_date']));  ?></td>
		  <td><?php echo $followup['remark']; ?></td>
		  <td><?php echo $followup['completed_date'] ? date("d-m-Y", strtotime($followup['completed_date'])) : 'N\A';  ?></td>
		  <td><?php echo ucfirst($followup['status']); ?>
		  </td>
		 </tr>
		 <?php } ?>
	  </table>
   </div>
 </div>
</div>
	  
<div class="clearfix"></div>
 <div class="form-group"> 
 <div class="row">		
	<div class="col-md-6">
	<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Patient Details'); ?></h5> 
	<table class="table table-striped table-bordered"> 
      <tr><th>UHID</th><td><?php echo $c['uhid']; ?></td></tr>       
		<tr><th width="220">Branch</th><td><?php echo $c['branch_name'];?></td></tr>
		<tr><th>Doctor</td><th><?php
		   $this->CI->load->model('Doctor_model');
		   $dataArr = $this->CI->Doctor_model->get_doctor($c['doctor_id']);
		   echo $dataArr['name'];?>
		</td></tr>	
		<tr><th>Patient</th><td><?php echo $c['patient']; ?></td></tr>
		<tr><th>Father's/Husband's Name</th><td><?php echo $patientArr['parent_name']; ?></td></tr>
		<tr><th>Gender</th><td><?php echo $c['gender']; ?></td></tr>
		<tr><th>Age</th><td><?php echo $c['age']; ?></td></tr>
		<tr><th>Contact Number</th><td><?php echo  "XXXXX".substr($c['contact_number'], 5, 12); ?></td></tr>
		<tr><th>Email</th><td><?php echo $c['email']; ?></td></tr>
		<tr><th>Pin Code</th><td><?php echo $c['pin_code']; ?></td></tr>
		<tr><th>Address</th><td><?php echo $c['address']; ?></td></tr>
		<tr><th>City</th><td><?php echo $c['city']; ?></td></tr>
		<tr><th>State</th><td><?php echo $c['state']; ?></td></tr>
		
	 </table>
	 </div>
	 <div class="col-md-6 mt-20  pt-1">
	 <table class="table table-striped table-bordered mt-20"> 
            <tr><th>Patient Type</th><td><?php echo $c['patient_type'] ? ucfirst($c['patient_type']) : 'N\A'; ?></td></tr>	 
            <tr><th>Marital Status</th><td><?php echo $c['marital_status']; ?></td></tr>
			<tr><th>Aadhar Card No</th><td><?php echo $c['aadhar_card_no']; ?></td></tr>
			<tr><th>Occupation</th><td><?php echo $c['occupation']; ?></td></tr>
			<tr><th>Addiction</th><td><?php echo implode(', ', unserialize($c['addiction']));  ?></td></tr>			
			<tr><th width="220">Height</th><td><?php echo $c['height']; ?></td></tr>
			<tr><th>Weight</th><td><?php echo $c['weight']; ?></td></tr>
			<tr><th>Blood Group</th><td><?php echo $c['blood_group']; ?></td></tr>
			<tr><th>Allergies</th><td><?php echo $c['allergies']; ?></td></tr>
			<tr><th>Surgeries</th><td><?php echo $c['surgeries']; ?></td></tr>
			<tr><th>Diet Type</th><td><?php echo $c['diet_type']; ?></td></tr>	
      </table>
	  </div>
	  </div>
	</div>
	
	<!--- patient followup logs --->
	
	<div class="panel-group mb-10" id="accordion_followup_logs" role="tablist" aria-multiselectable="true">
	        
	        <div class="panel panel-default">
            <div class="panel-heading" role="tab" id="headingOne">
                <h4 class="panel-title">
                    <a role="button" data-toggle="collapse" data-parent="#accordion_followup_logs" href="#collapsefollowup_logs" aria-expanded="true" aria-controls="collapseTwo">
                        <i class="more-less fa fa-plus"></i>
                         Lead Logs
                    </a>
                </h4>
            </div>
            <div id="collapsefollowup_logs" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                <div class="panel-body">
				     <div class="form-group"> 
					 <div class="row">		
					<div class="col-md-12"> 
                      <table class="table table-striped table-bordered">         
						<tr><th>S.No.</th><th>Patient Name</th><th>Uhid</th><th>Assign Date</th><th>Time</th><th>Remark</th><th>Added By</th><th>Assign To</th><th>Status</th></tr>
						<?php 
						    if($lead_logs){
						        $i = 1;
						        foreach($lead_logs as $log){
						        ?>
						
						        
						        <tr>
						            <td><?php echo $i; ?></td>
						            <td><?php echo $log['patient']; ?></td>
						            <td><?php echo $log['uhid']; ?></td>
						            <td><?php echo date('d-m-Y',strtotime($log['assign_date'])); ?></td>
                                    <td><?php echo date('h:i:s A', strtotime($log['created_at'])); ?></td>
						            <td><?php echo $log['remark']; ?></td>
						            <td><?php echo $log['assignUserName']; ?></td>
						            <td><?php echo $log['assignToUserName']; ?></td>
						            <td><?php echo ucfirst($log['status']); ?></td>

						        </tr>
						<?php $i++; } } else { ?>
						        <tr><td colspan="8" align="center">No Record Found!</td></tr>
						<?php } ?>
				      </table>
				   </div>
				 </div>
                </div>
            </div>
        </div>
	</div>

	    
    </div>
	<!--- patient followup logs --->
<div class="panel-group mb-10" id="accordion" role="tablist" aria-multiselectable="true">
        <div class="panel panel-default">
            <div class="panel-heading" role="tab" id="headingOne">
                <h4 class="panel-title">
                    <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
                        <i class="more-less fa fa-plus"></i>
                         Medicine
                    </a>
                </h4>
            </div>
            <div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                <div class="panel-body">
				     <div class="form-group"> 
					 <div class="row">		
					<div class="col-md-12"> 
                      <table class="table table-striped table-bordered">         
						<tr><th>Medicine</th><th>Med Name <span class="small">(if not in stock)</span></th><th>By Doctor</th><th>Dosage</th><th>Frequency</th><th>Days</th><th>Type</th><th>remark</th><th>Status</th><th>Date</th></tr>
						<?php 
						$this->CI->load->model('Agent_followup_model');
						 if($c['patient_type']=='opd'){
					     $pid = $this->CI->Agent_followup_model->get_patient_appointment_detail($c['uhid']); 
						 }else{
					     $pid = $this->CI->Agent_followup_model->get_patient_detail($c['uhid']); 
						 }
						 $this->CI->load->model('Medicine_model');
			             $patientMedArr = $this->CI->Medicine_model->get_patient_medicine_list($pid['id']);
						 foreach($patientMedArr as $c){ 
						?>
						<tr>
						<td><?php 
						 $this->CI->load->model('Medicine_model');
						 $medicineArr = $this->CI->Medicine_model->get_medicine($c['medicine_id']);  
						 echo $medicineArr['name']; ?>
						 </td>
						 <td><?php echo $c['medicine_name'] ? $c['medicine_name'] : 'N/A'; ?></td>
						 <td><?php 
							  $this->CI->load->model('Doctor_model');
							  $doctorArr = $this->CI->Doctor_model->get_doctor($c['doctor_id']);
							   echo $doctorArr['name'] ? $doctorArr['name'] : 'N/A';
							  ?>
						 </td>				
						<td><?php echo $c['dosage']; ?></td>
						<td><?php echo $c['frequency']; ?></td>
						<td><?php echo $c['days']; ?></td>
						<td><?php echo ucfirst($c['medicine_type']); ?></td>
						<td><?php echo $c['remark']; ?></td>
						<td><?php echo $c['medicine_type']!='outside' ? ucfirst($c['status']) : 'N\A'; ?></td>
						<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?> </td>	
						</tr>
						 <?php } ?>
				      </table>
				   </div>
				 </div>
                </div>
            </div>
        </div>
	</div>
</div>
<div class="panel-group mb-10" id="accordion" role="tablist" aria-multiselectable="true">
        <div class="panel panel-default">
            <div class="panel-heading" role="tab" id="headingOne">
                <h4 class="panel-title">
                    <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="true" aria-controls="collapseThree">
                        <i class="more-less fa fa-plus"></i> Patient History
                    </a>
                </h4>
            </div>
            <div id="collapseThree" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                <div class="panel-body">
				     <div class="form-group"> 
					 <div class="row">		
					<div class="col-md-12"> 
                      <table class="table table-striped table-bordered">         
						<tr><th>Chief Complaint</th><th>Associated Complaint</th><th>General H/O</th><th>Stress</th><th>Bowel</th><th>Appetate</th><th>Micturition</th><th>Sleep</th><th>Medicine History</th><th>Diagnose</th><th>K/C/O</th><th>Gyne/obs</th><th>M/C</th><th>Date</th></tr>		
						<?php 
						 $this->CI->load->model('Appointment_model');
						 $dataHistory = $this->CI->Appointment_model->get_patient_history($pid['uhid']);
						foreach($dataHistory as $c){ ?>
						<tr>
					     <td><?php echo $c['chief_complaint']; ?></td>
						 <td><?php echo $c['associated_complaint']; ?></td>
						 <td><?php echo $c['general_ho']; ?></td>
						 <td><?php echo $c['stress']; ?></td>
						 <td><?php echo $c['bowel']; ?></td>
						 <td><?php echo $c['appetate']; ?></td>
						 <td><?php echo $c['micturition']; ?></td>
						 <td><?php echo $c['sleep']; ?></td>
						 <td><?php echo $c['medicine_history']; ?></td>
						 <td><?php echo $c['diagnose']; ?></td>
						 <td><?php echo $c['k_c_o']; ?></td>
						 <td><?php echo $c['gyne_obs']; ?></td>
						 <td><?php echo $c['female_mc'] ? $c['female_mc'] : 'N\A'; ?></td>
						 <td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?> </td>		
					</tr>
					<?php } ?>
		            </table>
		             <!--No data-->
						<?php if(count($dataHistory)==0){ ?>
						 <div align="center"><h5>Data is not exists</h5></div>
						<?php }	?>
						<!--End of No data//-->
				   </div>			
				 </div>
                </div>
            </div>
        </div>
	</div>
</div>

<?php if($c['patient_type']!='opd'){ ?>
<div class="panel-group mb-50" id="accordion" role="tablist" aria-multiselectable="true">
        <div class="panel panel-default">
            <div class="panel-heading" role="tab" id="headingOne">
                <h4 class="panel-title">
                    <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseFour" aria-expanded="true" aria-controls="collapseFour">
                        <i class="more-less fa fa-plus"></i> Package
                    </a>
                </h4>
            </div>
            <div id="collapseFour" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                <div class="panel-body">
				     <div class="form-group"> 
					 <div class="row">	
					  <?php
					   $this->CI->load->model('Package_model');
					   $patientPkgArr = $this->CI->Package_model->get_patient_package($pid['id']);
					   ?>					 
					<div class="col-md-12"> 
                      <table class="table table-striped table-bordered">         
						<tr><th>Package</th><th>Doctor</th><th>Remark</th><th>Date</th></tr>
						<?php foreach($patientPkgArr as $c) { ?>
						<tr>
						 <td><?php
							 $packageArr = $this->CI->Package_model->get_package($c['package_id']);
							 echo $packageArr['package'].' (Rs.'.$packageArr['price'].')'; ?>
							</td>
							<td><?php
							   $this->CI->load->model('Doctor_model');
							   $dataArr = $this->CI->Doctor_model->get_doctor($c['doctor_id']);
							   echo $dataArr['name'];?>
							</td>
							<td><?php echo $c['remark']; ?></td>
							<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?> </td>
                          </tr>							
						<?php } ?>
				       </table>
					  <!--No data-->
						<?php if(count($patientPkgArr)==0){ ?>
						 <div align="center"><h5>Data is not exists</h5></div>
						<?php }	?>
						<!--End of No data//-->
				   </div>
				  
				 </div>
                </div>
            </div>
        </div>
	</div>
</div>
<?php } ?>
<!--End of Data display of appointment with id//--> 
<?php include('close_agent_lead_followup_modal.php'); ?>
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
	
	$( ".followup_datepicker" ).datepicker({
		dateFormat: "yy-mm-dd", 
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		minDate: 0,
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
	});	
	
	 
</script>  

