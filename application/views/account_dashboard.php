<?php $loginUser=$this->session->userdata; ?>
<div class="row">
      <div class="col-12 col-sm-6 col-md-6 col-xl-4">
		<div class="card">
			<div class="card-body">
			<div class="row">
			<div class="col-sm-2">
			    <i class="fa fa-stethoscope mr-1 font-30"></i>
				</div>
				<div class="col-sm-10">
				<h4 class="card-title">Today OPD</h4>
				<div class="d-flex justify-content-between align-items-center">
					<h2 class="text-dark font-18 mb-0">Total</h2>
					<div class="text-success font-weight-bold d-flex justify-content-between align-items-center">
						<span class="font-30"> 
							 <?php 
							$this->CI->load->model('Dashboard_model');
							echo $this->CI->Dashboard_model->count_today_appointment($loginUser['login_branch']);   			  
							?>
						</span>
							</div>
							<a href="<?php echo site_url('admin/appointment/index'); ?>">Read more...</a>
					</div>
				</div>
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
				<div class="col-sm-10">
				<h4 class="card-title">Active IPD Patient</h4>
				<div class="d-flex justify-content-between align-items-center">
					<h2 class="text-dark font-18 mb-0">Total</h2> 
					<div class="text-success font-weight-bold d-flex justify-content-between align-items-center">
						<span class="font-30"> 
							 <?php echo $this->CI->Dashboard_model->count_ipd_patient($loginUser['login_branch']); ?>
						</span>
						
							</div>
						<a href="<?php echo site_url('admin/patient/index'); ?>">Read more...</a>
					</div>
				</div>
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
				<div class="col-sm-10">
				<h4 class="card-title">Active Day Care Patient</h4>
				<div class="d-flex justify-content-between align-items-center">
					<h2 class="text-dark font-18 mb-0">Total</h2>
					<div class="text-success font-weight-bold d-flex justify-content-between align-items-center">
						<span class="font-30"> 
							 <?php echo $this->CI->Dashboard_model->count_all_daycare($loginUser['login_branch']); ?>
						</span>
							</div>
							<a href="<?php echo site_url('admin/patient/daycare'); ?>">Read more...</a>
					</div>
				</div>
				</div>
			</div>
		</div>
	</div>
</div>