<a  href="<?php echo site_url('doctor/patient/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<!--Data display of patient with id-->
<?php
	$c = $patient;
	$back = urlencode(base_url($_SERVER['REDIRECT_URL'])); 
    if( empty($_SERVER['REDIRECT_URL']) ){
        $back = urlencode(base_url($_SERVER['SCRIPT_PATH']));
    }
    $siteUrl = site_url("wallet?uid={$c['uhid']}&back={$back}");
?>
<div class="padding_10 float_right">
<a href="<?php echo site_url('doctor/patient/nursing_note/'.$c['id']); ?>" class="btn btn-info">Progress Note</a>
<?php if($c['patient_panel']=='NORMAL'){ ?>
<a href="<?php echo site_url('doctor/patient/therapy/'.$c['id']); ?>" class="btn btn-info">Therapy</a>
<?php }else{ ?>
<a href="<?php echo site_url('doctor/patient/panel_therapy/'.$c['id']); ?>" class="btn btn-info">Therapy</a>
<?php } ?>
<a href="<?php echo site_url('doctor/patient/package/'.$c['id']); ?>" class="btn btn-info">Package</a>
<a href="<?php echo site_url('doctor/patient/diet/'.$c['id']); ?>" class="btn btn-info">Diet</a>
<a href="<?php echo site_url('doctor/patient/room/'.$c['id']); ?>" class="btn btn-info">Room</a>
<a href="<?php echo site_url('doctor/patient/medicine/'.$c['id']); ?>" class="btn btn-info">Medicine</a>
<a href="<?php echo site_url('doctor/patient/report/'.$c['id']); ?>" class="btn btn-info">Report</a>
<a href="<?= base_url("doctor/PatientInitialForm?uhid={$c['uhid']}&aid={$c['id']}&patient_id={$c['patient_id']}&back=").backUrl() ?>" class="btn btn-info">IAF</a>
<a href="<?php echo site_url('doctor/patient/doctor_visit/'.$c['id']); ?>" class="btn btn-info">Doctor Visit</a>
<a href="<?php echo site_url('doctor/patient/bill/'.$c['id']); ?>" class="btn btn-info">Bill Detail</a>
<!-- <a href="<?php //echo site_url('doctor/patient/discharge_summary/'.$c['id']); ?>" class="btn btn-info">Discharge Summary</a> -->
<a href="<?php echo site_url("wallet/patientFiles?uhid={$c['uhid']}&back={$back}"); ?>" class="btn btn-info">Patient Files</a>
<?= "<a href='{$siteUrl}' class='btn btn-info mr-1' style='background:#ffd248; color: black;'>Wallet</a>"; ?>


</div>
<div class="clearfix"></div>
<div class="form-group">
 <div class="row">
<div class="col-md-4">
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','IPD Detail '); ?></h5>
<table class="table table-striped table-bordered">
        <tr><th>UHID</th><td><?php echo $c['uhid']; ?></td></tr>
		<tr><th width="220">Branch</th><td><?php
			   $this->CI->load->model('Branch_model');
			   $branchArr = $this->CI->Branch_model->get_branch($c['branch_id']);
			   echo $branchArr['name'];?>
			</td></tr>
            <tr><th>Doctor</td><th><?php
			   $this->CI->load->model('Doctor_model');
			   $dataArr = $this->CI->Doctor_model->get_doctor($c['doctor_id']);
			   echo $dataArr['name'];?>
			</td></tr>
		    <tr><th>Remark</th><td><?php echo $c['remark']; ?></td></tr>
            <?php if($c['patient_opd_id']){ ?>
             <tr><th>Patient OPD ID</th><td><?php echo ucfirst($c['patient_opd_id']); ?></td></tr>
			<?php } ?>
			<tr><th>Created At</th><td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?></td></tr>

	</table>
	</div>
	<div class="col-md-4">
	 <h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Patient Details'); ?></h5>
    <table class="table table-striped table-bordered">
            <tr><th>Patient</th>
		   <td>
		   <?php
			   $this->CI->load->model('Registration_model');
			   $patientArr = $this->CI->Registration_model->get_patient_registration($c['patient_id']);
			   echo $patientArr['patient'];?>
			   </td></tr>
             <tr><th>Father's/Husband's Name</th><td><?php echo $patientArr['parent_name']; ?></td></tr>
			<tr><th>Gender</th><td><?php echo $patientArr['gender']; ?></td></tr>
			<tr><th>Age</th><td><?php echo $patientArr['age']; ?></td></tr>
			<tr><th>Contact Number</th><td><?php echo "XXXXX".substr($patientArr['contact_number'], 5, 12); ?></td></tr>
			<tr><th>Address</th><td><?php echo $patientArr['address']; ?></td></tr>
			<tr><th>City</th><td><?php echo $patientArr['city']; ?></td></tr>
			<tr><th>State</th><td><?php echo $patientArr['state']; ?></td></tr>
			<tr><th>Patient Type</th><td><?php echo $patientArr['patient_type'] ? $patientArr['patient_type'] : 'N\A'; ?></td></tr>
			<tr><th>Patient Sub Type</th><td><?php echo $patientArr['patient_sub_type'] ? $patientArr['patient_sub_type'] : 'N\A'; ?></td></tr>
			<tr><th>Benificiary ID</th><td><?php echo $patientArr['benificiary_id'] ? $patientArr['benificiary_id'] : 'N\A'; ?></td></tr>
            <tr><th>Insurance Company</th><td><?php echo $patientArr['insurance_company'] ? $patientArr['insurance_company'] : 'N\A'; ?></td></tr>
			<tr><th>Ayush Covered</th><td><?php echo $patientArr['ayush_covered'] ? $patientArr['ayush_covered'] : 'N\A'; ?></td></tr>
			<?php if($patientArr['attachment']){
			echo '<tr><th>Attachment</th><td>';
			$attachment=unserialize($patientArr['attachment']);
				 foreach($attachment as $key => $docAttachment){
					 $extension = pathinfo($docAttachment, PATHINFO_EXTENSION);
					 if($extension=='pdf'){
						 echo '<a href="'.base_url().'public/'.$docAttachment.'" target="_blank" class="picture_50x50 m-1"><i class="fa fa-file-pdf-o" style="font-size:34px; color:red"></i></a>';
					 }else{
				        echo '<img src="'.base_url().'public/'.$docAttachment.'" class="picture_50x50 m-1 img_patient_document" data-toggle="modal" data-target="#patientDocumentModal" onClick="patientDocunemtClick(this.id)" id="documentModal_'. $key.'">';
					 }
				  }
			  echo '</td></tr>';
			  }
			?>


	   </table>
	   </div>
	   <div class="col-md-4 mt-20  pt-1">
		<?php if(!empty($c['patient_opd_id'])){ ?>
		 <a target="blank" href="<?php echo site_url('doctor/patient/opd_details/'.$c['patient_opd_id']); ?>" class="btn-medium btn-info p-1 float-right" style="margin-top:-12px;">Patient OPD Details</a>
		<?php } ?>
	   <table class="table table-striped table-bordered mt-20">
	    <tr><th>Marital Status</th><td><?php echo $patientArr['marital_status']; ?></td></tr>
		<tr><th>Aadhar Card No</th><td><?php echo $patientArr['aadhar_card_no']; ?></td></tr>
	    <tr><th>Occupation</th><td><?php echo $patientArr['occupation']; ?></td></tr>
	    <tr><th>Addtction</th><td><?php echo implode(', ', unserialize($patientArr['addiction']));  ?></td></tr>
        <tr><th>Height</th><td><?php echo $patientArr['height']; ?></td></tr>
		<tr><th>Weight</th><td><?php echo $patientArr['weight']; ?></td></tr>
		<tr><th>Blood Group</th><td><?php echo $patientArr['blood_group']; ?></td></tr>
		<tr><th>Allergies</th><td><?php echo $patientArr['allergies']; ?></td></tr>
		<tr><th>Surgeries</th><td><?php echo $patientArr['surgeries']; ?></td></tr>
		<tr><th>Diet Type</th><td><?php echo $patientArr['diet_type']; ?></td></tr>
		<tr><th>Remark</th><td><?php echo $patientArr['remark']; ?></td></tr>
	   </table>
       </div>
	    </div>
	</div>
 <div class="panel-group mb-10" id="accordion" role="tablist" aria-multiselectable="true">
        <div class="panel panel-default">
            <div class="panel-heading highlighted_tab" role="tab" id="headingOne">
                <h4 class="panel-title">
                    <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                        <i class="more-less fa fa-plus"></i> Medicine
                    </a>
                </h4>
            </div>
            <div id="collapseOne" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                <div class="panel-body">
				     <div class="form-group">
					<div class="row">
					 <div class="col-md-12">
                      <table class="table table-striped table-bordered">
						<tr><th>Medicine</th><th>By Doctor</th><th>By Room Attendant</th><th>Dosage</th><th>Frequency</th><th>Days</th><th>Type</th><th>remark</th><th>Status</th><th>Date</th></tr>
						<?php
							 $this->CI->load->model('Medicine_model');
							 //$dataFreeMedicine=$this->CI->Medicine_model->get_patient_open_medicine_list($patient['id']);
							 $dataFreeMedicine=$this->CI->Medicine_model->get_patient_detail_open_medicine_list($patient['id']);
							 if(!empty($dataFreeMedicine)){
							 foreach($dataFreeMedicine as $cc){ ?>
							<tr>
							 <td><?php echo $cc['medicine_name'] ? $cc['medicine_name'] : 'N/A'; ?></td>
								<td><?php echo $cc['doctor_name'] ? $cc['doctor_name'] : 'N/A'; ?> </td>
								<td>N/A</td>
								<td><?php echo $cc['dosage']; ?></td>
								<td><?php echo $cc['frequency']; ?></td>
								<td><?php echo $cc['days']; ?></td>
								<td>Open</td>
								<td><?php echo $cc['remark']; ?></td>
								<td><?php echo $cc['medicine_type']!='outside' ? ucfirst($cc['status']) : 'N\A'; ?></td>
								<td><?php echo date("d-m-Y h:i A", strtotime($cc['created_at']));  ?> </td>
							</tr>
							 <?php
							 }
							 }

							//$dataMedicine = $this->CI->Medicine_model->get_patient_medicine_list($patient['id']);
							$dataMedicine = $this->CI->Medicine_model->get_patient_detail_medicine_list($patient['id']);
							if(!empty($dataMedicine)){
							foreach($dataMedicine as $c){ ?>
							<tr>
								<!-- <td><?php
								  //$this->CI->load->model('Medicine_model');
								  //$medicineArr = $this->CI->Medicine_model->get_medicine($c['medicine_id']);
								  //echo $medicineArr['name'];
									?>
							 </td> -->
							 <td><?php echo $c['medicine_name'] ? $c['medicine_name'] : 'N/A'; ?></td>
								<td><?php
								  //$this->CI->load->model('Doctor_model');
								  //$doctorArr = $this->CI->Doctor_model->get_doctor($c['doctor_id']);
								  //echo $doctorArr['name'] ? $doctorArr['name'] : 'N/A';
								  echo $c['doctor_name'] ? $c['doctor_name'] : 'N/A';
								  ?>
							 </td>
								<td>
								<?php
								 //$this->CI->load->model('Nurse_model');
								 //$nurseArr = $this->CI->Nurse_model->get_nurse($c['room_attendant_id']);
								 //echo $nurseArr['name'] ? $nurseArr['name'] : 'N/A';
								 echo $c['nurse_name'] ? $c['nurse_name'] : 'N/A';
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
							 <?php }
							 }
							 ?>
				       </table>
					  <!--No data-->
						<?php if(count($dataMedicine)==0){ ?>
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
<div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
        <div class="panel panel-default">
            <div class="panel-heading highlighted_tab" role="tab" id="headingOne">
                <h4 class="panel-title">
                    <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
                        <i class="more-less fa fa-plus"></i> Patient History
                    </a>
                </h4>
            </div>
            <div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                <div class="panel-body">
				     <div class="form-group">
					 <div class="row">
					<div class="col-md-12">
                      <table class="table table-striped table-bordered">
						<tr><th>Chief Complaint</th><th>Associated Complaint</th><th>General H/O</th><th>Stress</th><th>Bowel</th><th>Appetate</th><th>Micturition</th><th>Sleep</th><th>Medicine History</th><th>Diagnose</th><th>K/C/O</th><th>Gyne/obs</th><th>M/C</th><th>Date</th></tr>
						<?php
						 $this->CI->load->model('Doctor_model');
						 $dataHistory = $this->CI->Appointment_model->get_patient_history($patient['uhid']);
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
<!--End of Data display of appointment with id//-->
<div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
        <div class="panel panel-default">
            <div class="panel-heading highlighted_tab" role="tab" id="headingOne">
                <h4 class="panel-title">
                    <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="true" aria-controls="collapseThree">
                        <i class="more-less fa fa-plus"></i> Order History
                    </a>
                </h4>
            </div>
            <div id="collapseThree" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                <div class="panel-body">
				     <div class="form-group">
					 <div class="row">
					<div class="col-md-12">
                      <table class="table table-striped table-bordered">
						<tr><th>Order ID</th><th>Invoice ID</th><th>Amount</th><th>Date</th><th>Action</th></tr>
						<?php
						 $this->CI->load->model('Patient_invoices_model');
	                     $patientBill = $this->CI->Patient_invoices_model->get_patient_all_invoice_list($appointment['uhid']);
	 					foreach($patientBill as $c){ ?>
						<tr>
					     <td><?php echo $c['order_id']; ?></td>
		                 <td><?php echo $c['company_initials']; ?>-<?php echo $c['year']; ?>-<?php echo $c['month']; ?>-<?php echo $c['serial_no']; ?></td>
		                 <td><?php echo $c['amount_with_tax']; ?></td>
						 <td><?php echo date("d-m-Y h:i A", strtotime($c['created']));  ?> </td>
						 <td><a href="<?php echo site_url('doctor/orders/details/'.$c['order_id']); ?>" class="action-icon" target="_blank" title="Print"> <i class="zmdi zmdi-eye"></i></a></td>
					</tr>
					<?php } ?>
		            </table>
		             <!--No data-->
						<?php if(count($patientBill)==0){ ?>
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
 <div class="panel-group mb-10" id="accordion" role="tablist" aria-multiselectable="true">
        <div class="panel panel-default">
            <div class="panel-heading" role="tab" id="headingOne">
                <h4 class="panel-title">
                    <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseFour" aria-expanded="true" aria-controls="collapseFour">
                        <i class="more-less fa fa-plus"></i> Family Details
                    </a>
                </h4>
            </div>
            <div id="collapseFour" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                <div class="panel-body">
				     <div class="form-group">
					 <div class="row">
					<div class="col-md-4">
                      <table class="table table-striped table-bordered">
						<tr><th width="220">Father's/Guardian's Name</th><td><?php echo $patientArr['guardian_name']; ?></td></tr>
						<tr><th>Mobile</th><td><?php echo $patientArr['guardian_mobile']; ?></td></tr>
						<tr><th>Age</th><td><?php echo $patientArr['guardian_age']; ?></td></tr>
						<tr><th>Occupation</th><td><?php echo $patientArr['guardian_occupation']; ?></td></tr>
				      </table>
				   </div>
				   <div class="col-md-4">
                      <table class="table table-striped table-bordered">
						<tr><th>Spouse Name</th><td><?php echo $patientArr['spouse_name']; ?></td></tr>
						<tr><th>Mobile</th><td><?php echo $patientArr['spouse_mobile']; ?></td></tr>
						<tr><th>Age</th><td><?php echo $patientArr['spouse_age']; ?></td></tr>
						<tr><th>Occupation</th><td><?php echo $patientArr['spouse_occupation']; ?></td></tr>
				      </table>
				   </div>
				   <div class="col-md-4">
                      <table class="table table-striped table-bordered">
						<tr><th>Family Address</th><td><?php echo $patientArr['family_address']; ?></td></tr>
						<tr><th>City</th><td><?php echo $patientArr['family_city']; ?></td></tr>
						<tr><th>State</th><td><?php echo $patientArr['family_state']; ?></td></tr>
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
                    <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseFive" aria-expanded="true" aria-controls="collapseFive">
                        <i class="more-less fa fa-plus"></i> Package
                    </a>
                </h4>
            </div>
            <div id="collapseFive" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                <div class="panel-body">
				     <div class="form-group">
					 <div class="row">
					  <?php
					   $this->CI->load->model('Package_model');
					   //$patientPkgArr = $this->CI->Package_model->get_patient_package($patient['id']);
					   $patientPkgArr = $this->CI->Package_model->get_patient_detail_package($patient['id']);
					   ?>
					<div class="col-md-12">
                      <table class="table table-striped table-bordered">
						<tr><th>Package</th><th>Doctor</th><th>Remark</th><th>Date</th></tr>
						<?php foreach($patientPkgArr as $c) { ?>
						<tr>
						 <td><?php
							 //$packageArr = $this->CI->Package_model->get_package($c['package_id']);
							 //echo $packageArr['package'].' (Rs.'.$packageArr['price'].')'; ?>
							 <?php echo $c['package_name'].' (Rs.'.$c['package_price'].')'; ?>
							</td>
							<td><?php
							   //$this->CI->load->model('Doctor_model');
							   //$dataArr = $this->CI->Doctor_model->get_doctor($c['doctor_id']);
							   //echo $dataArr['name'];
							   echo $c['doctor_name'];?>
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
<div class="panel-group mb-10" id="accordion" role="tablist" aria-multiselectable="true">
        <div class="panel panel-default">
            <div class="panel-heading" role="tab" id="headingOne">
                <h4 class="panel-title">
                    <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseSix" aria-expanded="true" aria-controls="collapseSix">
                        <i class="more-less fa fa-plus"></i> Diet
                    </a>
                </h4>
            </div>
            <div id="collapseSix" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                <div class="panel-body">
				     <div class="form-group">
					 <div class="row">
                       <?php
					   $this->CI->load->model('Diet_model');
					   //$patientDietArr = $this->CI->Diet_model->get_patient_diet($patient['id']);
					   $patientDietArr = $this->CI->Diet_model->get_patient_detail_diet($patient['id']);
					   ?>
					<div class="col-md-12">
                      <table class="table table-striped table-bordered">
						<tr>
							<!-- <th>Diet</th><th>Doctor</th><th>Remark</th><th>Date</th> -->
							<th>Diet</th><th>Diet Schedule</th><th>Instruction</th><th>Date</th>
						</tr>
						<?php foreach($patientDietArr as $c) { ?>
						<tr>
						 <td><?php
							 //$packageArr = $this->CI->Diet_model->get_diet($c['diet_id']);
							 //echo $packageArr['diet']; ?>
							 <?php
									if (!empty($c['diet_detail_info'])) {
										foreach ($c['diet_detail_info'] as $diet) {
											echo $diet['diet'] . '<br>'; // or use $diet['diet'] if that's the column name
										}
									} else {
										echo 'No diet info';
									}
            					?>
							</td>
							<td><?php
							   //$this->CI->load->model('Doctor_model');
							   //$dataArr = $this->CI->Doctor_model->get_doctor($c['doctor_id']);
							   //echo $dataArr['name'];
							   echo $c['diet_schedule'];  ?>
							</td>
							<td><?php //echo $c['remark']; 
							echo $c['instruction']; ?></td>
							<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?> </td>
                            </tr>
						<?php } ?>
				       </table>
					  <!--No data-->
						<?php if(count($patientDietArr)==0){ ?>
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
<div class="panel-group mb-10" id="accordion" role="tablist" aria-multiselectable="true">
        <div class="panel panel-default">
            <div class="panel-heading" role="tab" id="headingOne">
                <h4 class="panel-title">
                    <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseSeven" aria-expanded="true" aria-controls="collapseSeven">
                        <i class="more-less fa fa-plus"></i> Room
                    </a>
                </h4>
            </div>
            <div id="collapseSeven" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                <div class="panel-body">
				     <div class="form-group">
					 <div class="row">
					<?php
					   $this->CI->load->model('Room_model');
					   //$patientDietArr = $this->CI->Room_model->get_patient_room_list($patient['id']);
					   $patientDietArr = $this->CI->Room_model->get_patient_detail_room_list($patient['id']);
					   ?>
					 <div class="col-md-12">
                      <table class="table table-striped table-bordered">
						<tr><th>Floor</th><th>Room Type</th><th>Bed No.</th><th>Attendant</th><th>remark</th><th>Allotment Date</th></tr>
						<?php foreach($patientDietArr as $c) { ?>
						<tr>
						  <td><?php
							 //$floorArr = $this->CI->Room_model->get_floor($c['floor_id']);
							 //echo $floorArr['floor'];
							  echo $c['floor']; 
							 ?>
							</td>
							<td><?php
							// $roomArr = $this->CI->Room_model->get_room($c['room_id']);
							// echo ucfirst($roomArr['room_type'])." (".$roomArr['room_number'].")";
							echo ucfirst($c['room_type'])." (".$c['room_number'].")";  ?>
							 </td>
							<td><?php
							 //$this->CI->load->model('Beds_model');
							 //$bedArr = $this->Beds_model->get_bed($c['bed_number']);
							 //echo ucfirst($bedArr['bed_number']);
							 echo ucfirst($c['bed_number']); ?>
							</td>
							<td>
							<?php
							 //$this->CI->load->model('Nurse_model');
							 //$nurseArr = $this->CI->Nurse_model->get_nurse($c['room_attendant_id']);
							 //echo ucfirst($nurseArr['name']); 
							 echo ucfirst($c['name']);
							 ?>
							 </td>
							<td><?php echo $c['remark']; ?></td>
							<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?> </td>
						</tr>
						<?php } ?>
				       </table>
					  <!--No data-->
						<?php if(count($patientDietArr)==0){ ?>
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
<div class="panel-group mb-10" id="accordion" role="tablist" aria-multiselectable="true">
        <div class="panel panel-default">
            <div class="panel-heading" role="tab" id="headingOne">
                <h4 class="panel-title">
                    <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseEight" aria-expanded="true" aria-controls="collapseEight">
                        <i class="more-less fa fa-plus"></i> Report
                    </a>
                </h4>
            </div>
            <div id="collapseEight" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                <div class="panel-body">
				     <div class="form-group">
					 <div class="row">
					<div class="col-md-12">
                      <table class="table table-striped table-bordered">
						<tr><th>Report Title</th><th>Report Image</th><th>remark</th><th>Date</th></tr>
		                 <?php
							 $this->CI->load->model('Patient_model');
							 $dataReport = $this->CI->Patient_model->get_patient_report($patient['id']);
							foreach($dataReport as $c){ ?>
							<tr>
								<td><?php echo $c['report_name']; ?></td>
								<td>
								<?php
								if(is_file(APPPATH.'../public/'.$c['report_image']) && file_exists(APPPATH.'../public/'.$c['report_image']))
									{
							       $reportType = pathinfo($c['report_image'], PATHINFO_EXTENSION);
								   if($reportType=='pdf'){
								  ?>
								  <a href="<?php echo base_url().'public/'.$c['report_image']?>" target="_blank">
								  <img src="<?php echo base_url().'public/uploads/pdf-logo.jpg'; ?>" class="picture_50x50 img_patient_report">
								  </a>
								  <?php }else{ ?>
								  <img src="<?php echo base_url().'public/'.$c['report_image']?>" class="picture_50x50 img_patient_report" data-toggle="modal" data-target="#patientReportModal" onClick="patientReportClick(this.id)" id="reportModal_<?= $c['id']?>">
								  <?php
								   }
									}
									else
									{
								?>
								<img src="<?php echo base_url()?>public/uploads/no_image.jpg" class="picture_50x50">
								<?php
									}
								  ?>
								 </td>
								<td><?php echo $c['remark']; ?></td>
								<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?> </td>
							</tr>
							<?php } ?>
						   </table>
					   <!--No data-->
						<?php if(count($dataReport)==0){ ?>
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
<div class="panel-group  mb-50" id="accordion" role="tablist" aria-multiselectable="true">
        <div class="panel panel-default">
            <div class="panel-heading" role="tab" id="headingOne">
                <h4 class="panel-title">
                    <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseNine" aria-expanded="true" aria-controls="collapseNine">
                        <i class="more-less fa fa-plus"></i> Doctor Visit
                    </a>
                </h4>
            </div>
            <div id="collapseNine" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                <div class="panel-body">
				     <div class="form-group">
					 <div class="row">
					<div class="col-md-12">
                      <table class="table table-striped table-bordered">
							<tr><th>Doctor</th><th>Room Attendant</th><th>BP</th><th>Sugar</th><th>Pulse</th><th>Spo2</th><th>Temp</th><th>R/R</th><th>Abdominal Girth</th><th>Pain Scoring</th><th>Motion History</th><th>Intake</th><th>Output</th><th>Remark</th><th>Date</th></tr>
						<?php
						 $this->CI->load->model('Doctor_model');
						 $dataVisit = $this->CI->Doctor_model->get_patient_doctor_visit($patient['id']);
						foreach($dataVisit as $c){ ?>
						<tr>
					   <td><?php
						  $this->CI->load->model('Doctor_model');
						  $doctorArr = $this->CI->Doctor_model->get_doctor($c['doctor_id']);
						   echo $doctorArr['name'] ? $doctorArr['name'] : 'N/A';
						  ?>
					   </td>
						<td>
						<?php
						if($c['room_attendant_id']){
						 $this->CI->load->model('Nurse_model');
						 $nurseArr = $this->CI->Nurse_model->get_nurse($c['room_attendant_id']);
						 echo $nurseArr['name'] ? $nurseArr['name'] : 'N/A';
						}else{ echo 'N/A'; }
						 ?>
						 </td>
						<td><?php echo $c['bp']; ?></td>
						 <td><?php echo $c['sugar']; ?></td>
						 <td><?php echo $c['pulse']; ?></td>
						 <td><?php echo $c['spo2']; ?></td>
						 <td><?php echo $c['temperature']; ?></td>
						 <td><?php echo $c['r_r']; ?></td>
						 <td><?php echo $c['abdominal_girth']; ?></td>
						 <td><?php echo $c['pain_scoring']; ?></td>
						 <td><?php echo $c['motion_history']; ?></td>
						 <td><?php echo $c['intake']; ?></td>
						 <td><?php echo $c['output']; ?></td>
						<td><?php echo $c['remark']; ?></td>
						<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?> </td>
					</tr>
					<?php } ?>
		            </table>
		             <!--No data-->
						<?php if(count($dataVisit)==0){ ?>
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
<!--End of Data display of patient with id//-->

<!-- Modal start-->
<div class="modal fade" id="patientDocumentModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Patient Document</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
	    <img id="modal_patient_document" src="" />
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
<!-- Modal end-->
