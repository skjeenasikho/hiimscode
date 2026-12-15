<?php $loginUser=$this->session->userdata; ?>
<div class="row card-box-main">
      <div class="col-12 col-sm-6 col-md-6 col-xl-4">
		<div class="card" id="card-box">
				<div class="elms-animation">
					<span class="one"></span>
					<span class="two"></span>
					<span class="three"></span>
					<span class="four"></span>
				</div>
			<div class="card-body">
			<div class="row">
			<div class="col-sm-2">
			    <i class="fa fa-stethoscope mr-1 font-30"></i>
				</div>
				<div class="col-sm-10">
				<h4 class="card-title">Today Appointment</h4>
				<div class="d-flex justify-content-between align-items-center">
					<h2 class="text-dark font-18 mb-0">Total</h2>
					<div class="text-success font-weight-bold d-flex justify-content-between align-items-center">
						<span class="font-30">
							 <?php
							$this->CI->load->model('Dashboard_model');
							echo $this->CI->Dashboard_model->get_count_doctor_appointment();
							?>
						</span>
							</div>
					</div>
				</div>
				 <div class="dash_read_more"><a href="<?php echo site_url('doctor/appointment/index'); ?>" target="_blank"><button>Read more</button></a></div>
				</div>
			</div>
		</div>
	</div>

    <div class="col-12 col-sm-6 col-md-6 col-xl-4">
		<div class="card" id="card-box">
				<div class="elms-animation">
					<span class="one"></span>
					<span class="two"></span>
					<span class="three"></span>
					<span class="four"></span>
				</div>
			<div class="card-body">
			<div class="row">
			<div class="col-sm-2">
			    <i class="fa fa-users mr-1 font-30"></i>
				</div>
				<div class="col-sm-10">
				<h4 class="card-title">Total IPD Patient</h4>
				<div class="d-flex justify-content-between align-items-center">
					<h2 class="text-dark font-18 mb-0">Total</h2>
					<div class="text-success font-weight-bold d-flex justify-content-between align-items-center">
						<span class="font-30">
							 <?php
							echo $TotalDoctor = $this->CI->Dashboard_model->get_count_doctor_patient();
							?>
						</span>
							</div>
					</div>
				</div>
				 <div class="dash_read_more"><a href="<?php echo site_url('doctor/patient/index'); ?>" target="_blank"><button>Read more</button></a></div>
				</div>
			</div>
		</div>
	</div>
	    <div class="col-12 col-sm-6 col-md-6 col-xl-4">
		<div class="card" id="card-box">
				<div class="elms-animation">
					<span class="one"></span>
					<span class="two"></span>
					<span class="three"></span>
					<span class="four"></span>
				</div>
			<div class="card-body">
			<div class="row">
			<div class="col-sm-2">
			    <i class="fa fa-users mr-1 font-30"></i>
				</div>
				<div class="col-sm-10">
				<h4 class="card-title">Total DayCare Patient</h4>
				<div class="d-flex justify-content-between align-items-center">
					<h2 class="text-dark font-18 mb-0">Total</h2>
					<div class="text-success font-weight-bold d-flex justify-content-between align-items-center">
						<span class="font-30">
							 <?php
							echo $TotalDoctor = $this->CI->Dashboard_model->get_count_doctor_daycare_patient();
							?>
						</span>
							</div>
					</div>
				</div>
				 <div class="dash_read_more"><a href="<?php echo site_url('doctor/patient/daycare'); ?>" target="_blank"><button>Read more</button></a></div>
				</div>
			</div>
		</div>
	</div>

  <!--  -->
<div class="col-12 col-sm-6 col-md-6 col-xl-4">
 <div class="card" id="card-box">
   <div class="elms-animation">
     <span class="one"></span>
     <span class="two"></span>
     <span class="three"></span>
     <span class="four"></span>
   </div>
 <div class="card-body">
 <div class="row">
 <div class="col-sm-2">
     <i class="fa fa-users mr-1 font-30"></i>
   </div>
   <div class="col-sm-10">
   <h4 class="card-title">Today Request</h4>
   <div class="d-flex justify-content-between align-items-center">
     <h2 class="text-dark font-18 mb-0">Total</h2>
     <div class="text-success font-weight-bold d-flex justify-content-between align-items-center">
       <span class="font-30">
          <?php
          $this->CI->load->model('Userlead_model');
                $countTodayLead = $this->CI->Userlead_model->get_count_doctor_lead('today');
                echo $countTodayLead;
         ?>
       </span>
         </div>
     </div>
   </div>
    <div class="dash_read_more"><a href="<?php echo site_url('doctor/lead/today_doctor_request'); ?>" target="_blank"><button>Read more</button></a></div>
   </div>
 </div>
 </div>
</div>

<div class="col-12 col-sm-6 col-md-6 col-xl-4">
 <div class="card" id="card-box">
   <div class="elms-animation">
     <span class="one"></span>
     <span class="two"></span>
     <span class="three"></span>
     <span class="four"></span>
   </div>
 <div class="card-body">
 <div class="row">
 <div class="col-sm-2">
     <i class="fa fa-users mr-1 font-30"></i>
   </div>
   <div class="col-sm-10">
   <h4 class="card-title"><?php echo date('F'); ?> Request</h4>
   <div class="d-flex justify-content-between align-items-center">
     <h2 class="text-dark font-18 mb-0">Total</h2>
     <div class="text-success font-weight-bold d-flex justify-content-between align-items-center">
       <span class="font-30">
          <?php
          $countMonthlyLead = $this->CI->Userlead_model->get_count_doctor_lead('monthly');
             echo $countMonthlyLead;
         ?>
       </span>
         </div>
     </div>
   </div>
    <div class="dash_read_more"><a href="<?php echo site_url('doctor/lead/monthly_doctor_request'); ?>" target="_blank"><button>Read more</button></a></div>
   </div>
 </div>
 </div>
</div>

<div class="col-12 col-sm-6 col-md-6 col-xl-4">
 <div class="card" id="card-box">
   <div class="elms-animation">
     <span class="one"></span>
     <span class="two"></span>
     <span class="three"></span>
     <span class="four"></span>
   </div>
 <div class="card-body">
 <div class="row">
 <div class="col-sm-2">
     <i class="fa fa-users mr-1 font-30"></i>
   </div>
   <div class="col-sm-10">
   <h4 class="card-title">Clinic Visited</h4>
   <div class="d-flex justify-content-between align-items-center">
     <h2 class="text-dark font-18 mb-0">Total</h2>
     <div class="text-success font-weight-bold d-flex justify-content-between align-items-center">
       <span class="font-30">
          <?php
          $countConfirmedLead = $this->CI->Userlead_model->get_count_doctor_lead('confirmed');
             echo $countConfirmedLead;
         ?>
       </span>
         </div>
     </div>
   </div>
    <div class="dash_read_more"><a href="<?php echo site_url('doctor/lead/confirmed_doctor_request'); ?>" target="_blank"><button>Read more</button></a></div>
   </div>
 </div>
 </div>
</div>

<div class="col-12 col-sm-6 col-md-6 col-xl-4">
 <div class="card" id="card-box">
   <div class="elms-animation">
     <span class="one"></span>
     <span class="two"></span>
     <span class="three"></span>
     <span class="four"></span>
   </div>
 <div class="card-body">
 <div class="row">
 <div class="col-sm-2">
     <i class="fa fa-users mr-1 font-30"></i>
   </div>
   <div class="col-sm-10">
   <h4 class="card-title">Treatment Start</h4>
   <div class="d-flex justify-content-between align-items-center">
     <h2 class="text-dark font-18 mb-0">Total</h2>
     <div class="text-success font-weight-bold d-flex justify-content-between align-items-center">
       <span class="font-30">
          <?php
          $treatmentStartLead = $this->CI->Userlead_model->get_doctor_count_treatment_start_lead();
             echo $treatmentStartLead;
         ?>
       </span>
         </div>
     </div>
   </div>
    <div class="dash_read_more"><a href="<?php echo site_url('doctor/lead/treatment_start'); ?>" target="_blank"><button>Read more</button></a></div>
   </div>
 </div>
 </div>
</div>


<div class="col-12 col-sm-6 col-md-6 col-xl-4">
 <div class="card" id="card-box">
   <div class="elms-animation">
     <span class="one"></span>
     <span class="two"></span>
     <span class="three"></span>
     <span class="four"></span>
   </div>
 <div class="card-body">
 <div class="row">
 <div class="col-sm-2">
     <i class="fa fa-users mr-1 font-30"></i>
   </div>
   <div class="col-sm-10">
   <h4 class="card-title">Total Request</h4>
   <div class="d-flex justify-content-between align-items-center">
     <h2 class="text-dark font-18 mb-0">Total</h2>
     <div class="text-success font-weight-bold d-flex justify-content-between align-items-center">
       <span class="font-30">
          <?php
          $this->CI->load->model('Userlead_model');
                $countTodayLead = $this->CI->Userlead_model->get_count_doctor_lead('all');
                echo $countTodayLead;
         ?>
       </span>
         </div>
     </div>
   </div>
    <div class="dash_read_more"><a href="<?php echo site_url('doctor/lead/all_request'); ?>" target="_blank"><button>Read more</button></a></div>
   </div>
 </div>
 </div>
</div>

<!-- VOPD Start -->
<!-- <div class="row vopd-row"> -->
	<div class="col-12 col-sm-6 col-md-6 col-xl-4 d-none">
		<div class="card">

			<div class="card-body">
				<h4 class="card-title mb-3 text-center">VOPD</h4>
				<div class="row">
					<div class="col-md-6">
						<div class="row">
							<div class="col-sm-12">
								<i class="fa fa-users mr-1 font-30"></i>
								<h4 class="card-title d-inline-block" style="color: #2596be;">Open</h4>
							</div>

							<div class="col-sm-12">
								<div class="">
									<h2 class="text-dark font-18 mb-0">Total
										<span class=" text-success">
											<?php echo $this->CI->Video_model->count_doctor_vopd('open'); ?>
										</span>
									</h2>
									<div class="text-success font-weight-bold  justify-content-between align-items-center">
										<a href="<?php echo site_url('doctor/vopd?status=open'); ?>">Read more</a>
									</div>
								</div>
							</div>
						</div>

					</div>
					<div class="col-md-6">
						<div class="row">
							<div class="col-sm-12">
								<i class="fa fa-users mr-1 font-30"></i>
								<h4 class="card-title d-inline-block" style="color: #9925be;">In progress</h4>
							</div>

							<div class="col-sm-12">
								<div class="">
									<h2 class="text-dark font-18 mb-0">Total
										<span class=" text-success">
											<?php echo $this->CI->Video_model->count_doctor_vopd('inprogress'); ?>
										</span>
									</h2>
									<div class="text-success font-weight-bold  justify-content-between align-items-center">
										<a href="<?php echo site_url('doctor/vopd?status=inprogress'); ?>">Read more</a>
									</div>
								</div>
							</div>
						</div>
					</div>

				</div>
			</div>
		</div>
	</div>
	<div class="col-12 col-sm-6 col-md-6 col-xl-4 d-none">
		<div class="card">
			<div class="card-body">
				<h4 class="card-title mb-3 text-center">VOPD</h4>
				<div class="row">
					<div class="col-md-6">
						<div class="row">
							<div class="col-sm-12">
								<i class="fa fa-users mr-1 font-30"></i>
								<h4 class="card-title d-inline-block" style="color: #be2596;">Assigned</h4>
							</div>

							<div class="col-sm-12">
								<div class="">
									<h2 class="text-dark font-18 mb-0">Total
										<span class=" text-success">
											<?php echo $this->CI->Video_model->count_doctor_vopd('assigned'); ?>
										</span>
									</h2>
									<div class="text-success font-weight-bold  justify-content-between align-items-center">
										<a href="<?php echo site_url('doctor/vopd?status=assigned'); ?>">Read more</a>
									</div>
								</div>
							</div>
						</div>

					</div>
					<div class="col-md-6">
						<div class="row">
							<div class="col-sm-12">
								<i class="fa fa-users mr-1 font-30"></i>
								<h4 class="card-title d-inline-block">Overdue</h4>
							</div>

							<div class="col-sm-12">
								<div class="">
									<h2 class="text-dark font-18 mb-0">Total
										<span class=" text-success">
											<?php echo $this->CI->Video_model->count_doctor_vopd('overdue'); ?>
										</span>
									</h2>
									<div class="text-success font-weight-bold  justify-content-between align-items-center">
										<a href="<?php echo site_url('doctor/vopd?status=overdue'); ?>">Read more</a>
									</div>
								</div>
							</div>
						</div>
					</div>

				</div>
			</div>
		</div>
	</div>


  <div class="col-12 col-sm-6 col-md-6 col-xl-4 d-none">
		<div class="card">
			<div class="card-body">
				<h4 class="card-title mb-3 text-center">VOPD</h4>
				<div class="row">
					<div class="col-md-6">
						<div class="row">
							<div class="col-sm-12">
								<i class="fa fa-users mr-1 font-30"></i>
								<h4 class="card-title d-inline-block"  style="color: #49be25;">closed</h4>
							</div>

							<div class="col-sm-12">
								<div class="">
									<h2 class="text-dark font-18 mb-0">Total
										<span class=" text-success">
											<?php echo $this->CI->Video_model->count_doctor_vopd('closed'); ?>
										</span>
									</h2>
									<div class="text-success font-weight-bold  justify-content-between align-items-center">
										<a href="<?php echo site_url('doctor/vopd?status=closed'); ?>">Read more</a>
									</div>
								</div>
							</div>
						</div>

					</div>
					<div class="col-md-6">
						<div class="row">
							<div class="col-sm-12">
								<i class="fa fa-users mr-1 font-30"></i>
								<h4 class="card-title d-inline-block" style="color: #2596be;">Reopen</h4>
							</div>

							<div class="col-sm-12">
								<div class="">
									<h2 class="text-dark font-18 mb-0">Total
										<span class=" text-success">
											<?php echo $this->CI->Video_model->count_doctor_vopd('reopen'); ?>
										</span>
									</h2>
									<div class="text-success font-weight-bold  justify-content-between align-items-center">
										<a href="<?php echo site_url('doctor/vopd?status=reopen'); ?>">Read more</a>
									</div>
								</div>
							</div>
						</div>
					</div>

				</div>
			</div>
		</div>
	</div>

<!-- </div> -->
<!-- VOPD Close -->

<div class="col-md-12">
  <div class="card">
        <div class="card-body">
           <h5 class="font-60 mb-1">Today Request</h5>
           <div style="clear:both;"></div>
           <!--Data display of appointment-->
           <table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
              <thead>
                 <tr>
                    <th>#</th>
                    <th>Req. ID</th>
                    <th>Patient</th>
                    <th>Added By</th>
                    <th>Contact</th>
                    <th>Branch</th>
                    <th>Gender</th>
                    <th>City</th>
                    <th>State</th>
                    <?php if($this->session->userdata('group_id')==1){ ?>
                    <th>Added By</th>
                    <?php } ?>
                    <th>Created At</th>
                    <th data-orderable="false">Actions</th>
                 </tr>
              </thead>
              <tbody>
                 <?php
                    $this->CI->load->model('Userlead_model');
                    $leads = $this->CI->Userlead_model->get_today_doctor_leads();
                    $sr=1;
                      foreach($leads as $c){
                        $getAddedBy = $c['added_by'];
                        // $getAddedByUser = $this->CI->Userlead_model->get_lead_added_by($getAddedBy);
                        $this->db->select('doctor.id, doctor.name');
           						  $this->db->where('id',$getAddedBy);
           						  $getAddedByUser = $this->db->get('doctor')->row_array();
                    ?>
                 <tr>
                    <td><?php echo $sr; ?></td>
                    <td><a href="<?php echo site_url('doctor/lead/detail/'.$c['id']); ?>" title="view"><?php echo $c['id']; ?></a></td>
                    <td><?php echo $c['patient_name']; ?></td>
                    <td><?php echo $getAddedByUser['name']; ?></td>
                    <td><?php echo  "XXXXX".substr($c['contact_number'], 5, 12); ?></td>
                    <td><?php echo $c['branch_name']; ?></td>
                    <td><?php echo $c['gender']; ?></td>
                    <td><?php echo $c['city']; ?></td>
                    <td><?php echo $c['state']; ?></td>
                    <?php if($this->session->userdata('group_id')==1){ ?>
                    <td><?php echo ucfirst($c['field_user_name']); ?><br><small>(<?php echo $c['group_name']; ?>)</small></td>
                    <?php } ?>
                    <td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?></td>
                    <td>
                       <a href="<?php echo site_url('doctor/lead/detail/'.$c['id']); ?>" class="action-icon" title="view"> <i class="zmdi zmdi-eye"></i></a>
                       <?php if($c['status']=='active'){ ?>
                       <a href="<?php echo site_url('doctor/lead/edit/'.$c['id']); ?>" class="action-icon" title="view"> <i class="zmdi zmdi-edit"></i></a>
                       <?php } ?>
                    </td>
                 </tr>
                 <?php $sr++; } ?>
              </tbody>
           </table>
           <!--End of Data display of appointment//-->
        </div>
  </div>
</div>
<!--  -->

</div>
