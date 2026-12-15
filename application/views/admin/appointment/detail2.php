<!--Data display of appointment with id-->
<?php
	$c = $appointment;
	 $this->CI->load->model('Registration_model');
	 $patientArr = $this->CI->Registration_model->get_patient_registration($c['patient_id']);
     $getPatientName = $patientArr['patient'];
	 $getPatientUhid = $patientArr['uhid'];
?>
<a href="<?php echo site_url('admin/appointment/details/'.$c['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>


<div class="clearfix"></div>
 <div class="form-group">
 <div class="row">
	<div class="col-md-6">
	<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Patient Details'); ?></h5>
	<table class="table table-striped table-bordered">
            <tr><th>Patient</th><td>
			<?php
			   $url_uhid = "https://web.hiims.in/home/get_patient_details/".base64_encode($patientArr['uhid']);
			   echo wordwrap($patientArr['patient'], 50, "<br>\n", true); ?>
		    </td></tr>
			<tr><th>Father's/Husband's Name</th><td><?php echo wordwrap($patientArr['parent_name'], 50, "<br>\n", true); ?></td></tr>
			<tr><th>Gender</th><td><?php echo $patientArr['gender']; ?></td></tr>
			<tr><th>Pin Code</th><td><?php echo $patientArr['pin_code']; ?></td></tr>
			<tr><th>Address</th><td><?php echo wordwrap($patientArr['address'], 50, "<br>\n", true); ?></td></tr>
	 </table>
	 </div>
	 <div class="col-md-6 mt-20  pt-1">
	 <table class="table table-striped table-bordered mt-20">
          	<tr><th>Tehsil</th><td><?php echo $patientArr['tehsil']; ?></td></tr>
			<tr><th>City</th><td><?php echo $patientArr['city']; ?></td></tr>
			<tr><th>State</th><td><?php echo $patientArr['state']; ?></td></tr>
			<tr><th>Occupation</th><td><?php echo $patientArr['occupation']; ?></td></tr>
	  </table>
	  </div>
	  </div>
	</div>
<div class="panel-group mb-10" id="accordion" role="tablist" aria-multiselectable="true">
        <div class="panel panel-default">
            <div class="panel-heading highlighted_tab" role="tab" id="headingOne">
                <h4 class="panel-title">
                    <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                        <i class="more-less fa fa-plus"></i>
                         Current Medicine
                    </a>
                </h4>
            </div>
            <div id="collapseOne" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                <div class="panel-body">
				     <div class="form-group">
					 <div class="row">
					<div class="col-md-12">
                      <table class="table table-striped table-bordered">
						<tr><th>Medicine</th><th>Med Name <span class="small">(if not in stock)</span></th><th>By Doctor</th><th>Dosage</th><th>Frequency</th><th>Days</th><th>Type</th><th>remark</th><th>Status</th><th>Date</th></tr>
						<?php
						 $this->CI->load->model('Medicine_model');
			             $patientMedArr = $this->CI->Medicine_model->get_patient_medicine_list($appointment['id']);
			             //$patientMedArr=array();
			             if(!empty($patientMedArr)){
						 foreach($patientMedArr as $c){
						?>
						<tr>
						 <td><?php echo $c['medicine_name'] ? $c['medicine_name'] : 'N/A'; ?></td>
						 <td><?php echo $c['outside_medicine_name'] ? $c['outside_medicine_name'] : 'N/A'; ?></td>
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
						 <?php }  
						  } 
						 ?>
				      </table>
				   </div>
				 </div>
                </div>
            </div>
        </div>
	</div>
</div>	

<?php include_once APPPATH . 'views/blocks/viewAllMedicine.php'; ?>

<div class="panel-group mb-10" id="accordion" role="tablist" aria-multiselectable="true">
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
						 $dataHistory = $this->CI->Appointment_model->get_patient_history($appointment['uhid']);
						 //$dataHistory=array();
						 if(!empty($dataHistory)){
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
					<?php } 
					}
					?>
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
<div class="panel-group mb-10" id="accordion" role="tablist" aria-multiselectable="true">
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
						<tr><th>Order ID</th><th>Total Amount</th><th>Discount</th><th>Order Amount</th><th>Date</th><th>Action</th></tr>
						<?php
						 $this->CI->load->model('Patient_invoices_model');
	                     $patientBill = $this->CI->Order_model->get_patient_all_order_invoice_list($appointment['uhid']);
	                     //$patientBill=array();
	                     if(!empty($patientBill)){
	 					foreach($patientBill as $c){ ?>
						<tr>
					     <td><?php echo $c['id']; ?></td>
		                 <td><?php echo $c['order_price'] + $c['discount']; ?></td>
		                 <td><?php echo $c['discount']; ?></td>
		                 <td><?php echo $c['order_price']; ?></td>
						 <td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?> </td>
						 <td><a href="<?php echo site_url('admin/orders/invoice/'.$c['id']); ?>" class="action-icon" target="_blank" title="Print"> <i class="zmdi zmdi-print"></i></a></td>
					</tr>
					<?php } 
					}
					?>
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
            <div class="panel-heading highlighted_tab" role="tab" id="headingOne">
                <h4 class="panel-title">
                    <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseFour" aria-expanded="true" aria-controls="collapseFour">
                        <i class="more-less fa fa-plus"></i>
                         Family Details
                    </a>
                </h4>
            </div>
            <div id="collapseFour" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                <div class="panel-body">
				     <div class="form-group">
					 <div class="row">
					<div class="col-md-3">
                      <table class="table table-striped table-bordered">
						<tr><th width="220">Father's/Guardian's Name</th><td><?php echo $patientArr['guardian_name']; ?></td></tr>
						<tr><th>Mobile</th><td><?php echo $patientArr['guardian_mobile']; ?></td></tr>
						<tr><th>Age</th><td><?php echo $patientArr['guardian_age']; ?></td></tr>
						<tr><th>Occupation</th><td><?php echo $patientArr['guardian_occupation']; ?></td></tr>
						<tr><th>Medical History</th><td><?php echo $patientArr['guardian_medical_history']; ?></td></tr>
				      </table>
				   </div>
				   <div class="col-md-3">
                      <table class="table table-striped table-bordered">
						<tr><th width="220">Mother's Name</th><td><?php echo $patientArr['guardian_name']; ?></td></tr>
						<tr><th>Mobile</th><td><?php echo $patientArr['guardian_mobile']; ?></td></tr>
						<tr><th>Age</th><td><?php echo $patientArr['guardian_age']; ?></td></tr>
						<tr><th>Occupation</th><td><?php echo $patientArr['guardian_occupation']; ?></td></tr>
						<tr><th>Medical History</th><td><?php echo $patientArr['guardian_medical_history2']; ?></td></tr>
				      </table>
				   </div>
				   <div class="col-md-3">
                      <table class="table table-striped table-bordered">
						<tr><th>Spouse's Name</th><td><?php echo $patientArr['spouse_name']; ?></td></tr>
						<tr><th>Mobile</th><td><?php echo $patientArr['spouse_mobile']; ?></td></tr>
						<tr><th>Age</th><td><?php echo $patientArr['spouse_age']; ?></td></tr>
						<tr><th>Occupation</th><td><?php echo $patientArr['spouse_occupation']; ?></td></tr>
						<tr><th>Medical History</th><td><?php echo $patientArr['spouse_medical_history']; ?></td></tr>
				      </table>
				   </div>
				   <div class="col-md-3">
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
            <div class="panel-heading highlighted_tab" role="tab" id="headingOne">
                <h4 class="panel-title">
                    <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseFive" aria-expanded="true" aria-controls="collapseFive">
                        <i class="more-less fa fa-plus"></i>
                         Report
                    </a>
                </h4>
            </div>
            <div id="collapseFive" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                <div class="panel-body">
				     <div class="form-group">
					 <div class="row">
					<div class="col-md-12">
                      <table class="table table-striped table-bordered">
						<tr><th>Report Title</th><th>Report Image</th><th>remark</th><th>Date</th></tr>
						<?php
						   $this->CI->load->model('Appointment_model');
						   $dataReport = $this->CI->Appointment_model->get_opd_patient_report_list($appointment['id']);
						   //$dataReport=array();
						   if(!empty($dataReport)){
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
						<?php } 
						}
						?>
				      </table>
				   </div>
				 </div>
                </div>
            </div>
        </div>
	</div>
</div>
<!--End of Data display of patient log history with uhid//-->
<div class="panel-group mb-10" id="accordion" role="tablist" aria-multiselectable="true">
        <div class="panel panel-default">
            <div class="panel-heading highlighted_tab" role="tab" id="headingOne">
                <h4 class="panel-title">
                    <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseSix" aria-expanded="true" aria-controls="collapseSix">
                        <i class="more-less fa fa-plus"></i> Patient Log History
                    </a>
                </h4>
            </div>
            <div id="collapseSix" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                <div class="panel-body">
				     <div class="form-group">
					 <div class="row">
					<div class="col-md-12">
                      <table class="table table-striped table-bordered">
						<tr><th>Log Title</th><th>Branch</th><th>Description</th><th>Added By</th><th>Date</th></tr>
						<?php
                         $this->CI->load->model('Logs_model');
						 $logHistory = $this->CI->Logs_model->get_patient_log_history($appointment['uhid']);
						//$logHistory=array();
						if(!empty($logHistory)){
						foreach($logHistory as $c){ ?>
						<tr>
					     <td><?php echo $c['log_title']; ?></td>
						 <td><?php echo $c['branch_name']; ?></td>
						 <td><?php echo $c['notes']; ?></td>
						 <td><?php echo $c['added_by']; ?></td>
						 <td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?> </td>
					</tr>
					<?php } } ?>
		            </table>
		             <!--No data-->
						<?php if(count($logHistory)==0){ ?>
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
<!--End of Data display of patient  log history//-->
<script type="text/javascript">
  // print an image
  function ImagetoPrint(source,getPatientName,getPatientUhid){
    return "<html><head><script>function step1(){\n" +
           "setTimeout('step2()', 10);}\n" +
           "function step2(){window.print();window.close()}\n" +
           "</scri"+"pt></head><body onload='step1()'>\n" +
           "<img src='" + source + "'/><p>NAME: " + getPatientName + "</p><p>UHID: " + getPatientUhid + "</p></body></html>";  
  }
</script>
