<div class="container-fluid">
	<div class="row">
		<div class="col-md-12">
		   <div class="row">
		      <div class="col-md-3">
		         <div class="card">
		            <div class="card-body">
		               <div class="row">
		                  <div class="col-sm-2 col-2">
		                     <i class="fa fa-users mr-1 font-30"></i>
		                  </div>
		                  <div class="col-sm-10 col-10">
		                     <h4 class="card-title">Today Request</h4>
		                     <div class="d-flex justify-content-between align-items-center">
		                        <h2 class="text-dark font-18 mb-0">Total</h2>
		                        <div class="text-success font-weight-bold d-flex justify-content-between align-items-center">
		                           <span class="font-30"> 
		                           <?php
		                              $this->CI->load->model('Userlead_model'); 
		                                    $countTodayLead = $this->CI->Userlead_model->get_count_lead('today');
		                                    echo $countTodayLead;
		                              ?>
		                           </span>
		                        </div>
		                        <a href="<?php echo site_url('request/lead/today_request'); ?>">Read more</a>
		                     </div>
		                  </div>
		               </div>
		            </div>
		         </div>
		      </div>
		      <div class="col-md-3">
		         <div class="card">
		            <div class="card-body">
		               <div class="row">
		                  <div class="col-sm-2 col-2">
		                     <i class="fa fa-users mr-1 font-30"></i>
		                  </div>
		                  <div class="col-sm-10 col-10">
		                     <h4 class="card-title"><?php echo date('F'); ?> Request</h4>
		                     <div class="d-flex justify-content-between align-items-center">
		                        <h2 class="text-dark font-18 mb-0">Total</h2>
		                        <div class="text-success font-weight-bold d-flex justify-content-between align-items-center">
		                           <span class="font-30"> 
		                           <?php
		                              $countMonthlyLead = $this->CI->Userlead_model->get_count_lead('monthly');
		                                 echo $countMonthlyLead;
		                              ?>
		                           </span>
		                        </div>
		                        <a href="<?php echo site_url('request/lead/monthly_request'); ?>">Read more</a>
		                     </div>
		                  </div>
		               </div>
		            </div>
		         </div>
		      </div>
		      <div class="col-md-3">
		         <div class="card">
		            <div class="card-body">
		               <div class="row">
		                  <div class="col-sm-2 col-2">
		                     <i class="fa fa-users mr-1 font-30"></i>
		                  </div>
		                  <div class="col-sm-10 col-10">
		                     <h4 class="card-title">Clinic Visited</h4>
		                     <div class="d-flex justify-content-between align-items-center">
		                        <h2 class="text-dark font-18 mb-0">Total</h2>
		                        <div class="text-success font-weight-bold d-flex justify-content-between align-items-center">
		                           <span class="font-30"> 
		                           <?php
		                              $countConfirmedLead = $this->CI->Userlead_model->get_count_lead('confirmed');
		                                 echo $countConfirmedLead;
		                              ?>
		                           </span>
		                        </div>
		                        <a href="<?php echo site_url('request/lead/confirmed_request'); ?>">Read more</a>
		                     </div>
		                  </div>
		               </div>
		            </div>
		         </div>
		      </div>
		      <div class="col-md-3">
		         <div class="card">
		            <div class="card-body">
		               <div class="row">
		                  <div class="col-sm-2 col-2">
		                     <i class="fa fa-users mr-1 font-30"></i>
		                  </div>
		                  <div class="col-sm-10 col-10">
		                     <h4 class="card-title">Treatment Start</h4>
		                     <div class="d-flex justify-content-between align-items-center">
		                        <h2 class="text-dark font-18 mb-0">Total</h2>
		                        <div class="text-success font-weight-bold d-flex justify-content-between align-items-center">
		                           <span class="font-30"> 
		                           <?php
		                              $treatmentStartLead = $this->CI->Userlead_model->get_count_treatment_start_lead();
		                                 echo $treatmentStartLead;
		                              ?>
		                           </span>
		                        </div>
		                        <a href="<?php echo site_url('request/lead/treatment_start'); ?>">Read more</a>
		                     </div>
		                  </div>
		               </div>
		            </div>
		         </div>
		      </div>
		   </div>
		</div>
		<div class="col-md-12">
		   <div class="row">
		      <div class="col-md-3">
		         <div class="card">
		            <div class="card-body">
		               <div class="row">
		                  <div class="col-sm-2 col-2">
		                     <i class="fa fa-users mr-1 font-30"></i>
		                  </div>
		                  <div class="col-sm-10 col-10">
		                     <h4 class="card-title">Total Request</h4>
		                     <div class="d-flex justify-content-between align-items-center">
		                        <h2 class="text-dark font-18 mb-0">Total</h2>
		                        <div class="text-success font-weight-bold d-flex justify-content-between align-items-center">
		                           <span class="font-30"> 
		                           <?php
		                              $this->CI->load->model('Userlead_model'); 
		                                    $countTodayLead = $this->CI->Userlead_model->get_count_lead('all');
		                                    echo $countTodayLead;
		                              ?>
		                           </span>
		                        </div>
		                        <a href="<?php echo site_url('request/lead/all_request'); ?>">Read more</a>
		                     </div>
		                  </div>
		               </div>
		            </div>
		         </div>
		      </div>
			 </div>
            </div>			 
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
		                     $leads = $this->CI->Userlead_model->get_today_leads();		
		                     $sr=1; 
		                       foreach($leads as $c){
		                     ?>
		                  <tr>
		                     <td><?php echo $sr; ?></td>
		                     <td><a href="<?php echo site_url('request/lead/detail/'.$c['id']); ?>" title="view"><?php echo $c['id']; ?></a></td>
		                     <td><?php echo $c['patient_name']; ?></td>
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
		                        <a href="<?php echo site_url('request/lead/detail/'.$c['id']); ?>" class="action-icon" title="view"> <i class="zmdi zmdi-eye"></i></a>
		                        <?php if($c['status']=='active'){ ?>
		                        <a href="<?php echo site_url('request/lead/edit/'.$c['id']); ?>" class="action-icon" title="view"> <i class="zmdi zmdi-edit"></i></a>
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
	</div>
</div>