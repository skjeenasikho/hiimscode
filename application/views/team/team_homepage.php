<?php $loginUser=$this->session->userdata; ?>
<div class="row">
      <div class="col-12 col-sm-6 col-md-6 col-xl-4">
		<div class="card">
			<div class="card-body">
			<div class="row">
			<div class="col-sm-2">
			    <i class="fa fa-users mr-1 font-30"></i>
				</div>
				<?php
				  $groupId=$this->session->userdata('group_id');
				  $this->CI->load->model('Agent_followup_model');
				  if($groupId==10){
				  ?>
				<div class="col-sm-10">
				<h4 class="card-title">Today Followup</h4>
				<div class="d-flex justify-content-between align-items-center">
					<h2 class="text-dark font-18 mb-0">Total</h2>
					<div class="text-success font-weight-bold d-flex justify-content-between align-items-center">
						<span class="font-30">
							<?php echo $this->CI->Agent_followup_model->count_today_my_follow_up(); ?>
						</span>
					 </div>
					 <a href="<?php echo site_url('team/agentlead/index'); ?>">Read more</a>
					</div>
				</div>
				  <?php }else{ ?>
				  <div class="col-sm-10">
				<h4 class="card-title">OPD Followup</h4>
				<div class="d-flex justify-content-between align-items-center">
					 <a href="<?php echo site_url('team/appointment/index'); ?>">Read more</a>
					</div>
				</div>
				  <?php } ?>
				</div>
			</div>
		</div>
	</div>

    <div class="col-12 col-sm-6 col-md-6 col-xl-4">
		<div class="card">
			<div class="card-body">
			<div class="row">
			<div class="col-sm-2">
			    <i class="fa fa-users mr-1 font-30"></i>
				</div>
				<?php  if($groupId==10){ ?>
				<div class="col-sm-10">
				<h4 class="card-title">Open Followup</h4>
				<div class="d-flex justify-content-between align-items-center">
					<h2 class="text-dark font-18 mb-0">Total</h2>
					<div class="text-success font-weight-bold d-flex justify-content-between align-items-center">
						<span class="font-30">
						<?php
						   echo $this->CI->Agent_followup_model->count_total_open_follow_up();
						  ?>
						</span>
					</div>
					<a href="<?php echo site_url('team/agentlead/index'); ?>">Read more</a>
					</div>
				</div>
				 <?php }else{ ?>
				  <div class="col-sm-10">
				<h4 class="card-title">IPD Followup</h4>
				<div class="d-flex justify-content-between align-items-center">
					 <a href="<?php echo site_url('team/patient/index'); ?>">Read more</a>
					</div>
				</div>
				  <?php } ?>
				</div>
			</div>
		</div>
	</div>
       <div class="col-12 col-sm-6 col-md-6 col-xl-4">
		<div class="card">
			<div class="card-body">
			<div class="row">
			<div class="col-sm-2">
			    <i class="fa fa-users mr-1 font-30"></i>
				</div>
				<?php  if($groupId==10){ ?>
				<div class="col-sm-10">
				<h4 class="card-title">Closed Followup</h4>
				<div class="d-flex justify-content-between align-items-center">
					<h2 class="text-dark font-18 mb-0">Total</h2>
					<div class="text-success font-weight-bold d-flex justify-content-between align-items-center">
						<span class="font-30">
						<?php
						   echo $this->CI->Agent_followup_model->count_my_closed_follow_up();
						  ?>
						</span>
						</div>
						<a href="<?php echo site_url('team/agentlead/close'); ?>">Read more</a>
					</div>
				</div>
				 <?php }else{ ?>
				  <div class="col-sm-10">
				<h4 class="card-title">Daycare Followup</h4>
				<div class="d-flex justify-content-between align-items-center">
					 <a href="<?php echo site_url('team/patient/daycare'); ?>">Read more</a>
					</div>
				</div>
				  <?php } ?>
				</div>
			</div>
		</div>
	</div>


</div>
<div class="row vopd-row">
	<div class="col-12 col-sm-6 col-md-6 col-xl-4">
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
											<?php echo $this->CI->Video_model->count_vopd('open'); ?>
										</span>
									</h2>
									<div class="text-success font-weight-bold  justify-content-between align-items-center">
										<a href="<?php echo site_url('team/vopd?status=open'); ?>">Read more</a>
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
											<?php echo $this->CI->Video_model->count_vopd('inprogress'); ?>
										</span>
									</h2>
									<div class="text-success font-weight-bold  justify-content-between align-items-center">
										<a href="<?php echo site_url('team/vopd?status=inprogress'); ?>">Read more</a>
									</div>
								</div>
							</div>
						</div>
					</div>

				</div>
			</div>
		</div>
	</div>
	<div class="col-12 col-sm-6 col-md-6 col-xl-4">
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
											<?php echo $this->CI->Video_model->count_vopd('assigned'); ?>
										</span>
									</h2>
									<div class="text-success font-weight-bold  justify-content-between align-items-center">
										<a href="<?php echo site_url('team/vopd?status=assigned'); ?>">Read more</a>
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
											<?php echo $this->CI->Video_model->count_vopd('overdue'); ?>
										</span>
									</h2>
									<div class="text-success font-weight-bold  justify-content-between align-items-center">
										<a href="<?php echo site_url('team/vopd?status=overdue'); ?>">Read more</a>
									</div>
								</div>
							</div>
						</div>
					</div>

				</div>
			</div>
		</div>
	</div>
	<div class="col-12 col-sm-6 col-md-6 col-xl-4">
		<div class="card">
			<div class="card-body">
				<h4 class="card-title mb-3 text-center">VOPD</h4>
				<div class="row">
					<div class="col-md-12">
						<div class="row">
							<div class="col-sm-12">
								<i class="fa fa-users mr-1 font-30"></i>
								<h4 class="card-title d-inline-block" style="color: #49be25;">closed</h4>
							</div>
							<div class="col-sm-12">
								<div class="">
									<h2 class="text-dark font-18 mb-0">Total
										<span class=" text-success">
											<?php echo $this->CI->Video_model->count_vopd('closed'); ?>
										</span>
									</h2>
									<div class="text-success font-weight-bold  justify-content-between align-items-center">
										<a href="<?php echo site_url('team/vopd?status=closed'); ?>">Read more</a>
									</div>
								</div>
							</div>
						</div>

					</div>


				</div>
			</div>
		</div>
	</div>

</div>
