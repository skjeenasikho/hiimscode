<?php 
$UserGroupID=$this->session->userdata('group_id');
$branchId=$this->session->userdata('login_branch');
if($UserGroupID==14 || $UserGroupID==13){
?>
 <div class="row card-box-main w-75 mb-3">
 <div class="col-sm-6 col-md-6 col-xl-3">
 <?php 
 $branchId=$this->session->userdata('login_branch');
 if($branchId==0){
?>
<?php echo form_open_multipart('clinic/search/',array("class"=>"form-horizontal")); ?>
 <?php
	   $this->CI->load->model('Branch_model');
	   $dataArrBracnh = $this->CI->Branch_model->get_clinic_access_branch_list();
	?>
	 <select name="branch_id"  id="search_branch_id"  class="form-control"> 
		<option value="">--Select Branch--</option> 
		<?php 
		 for($i=0;$i<count($dataArrBracnh);$i++) 
		 {  ?> 
		 <option value="<?=$dataArrBracnh[$i]['id']?>" <?php if($branch_id==$dataArrBracnh[$i]['id']){ echo "selected";} ?>><?=$dataArrBracnh[$i]['name']?></option> 
		<?php } ?> 
    </select>
 <?php echo form_close(); ?>
<?php } ?>
</div>	  
</div>	
<?php } ?>
<div class="row card-box-main">
      <div class="col-12 col-sm-6 col-md-6 col-xl-3">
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
				<h4 class="card-title">Total Appointment</h4>
				<div class="overlay"></div>	
				<div class="d-flex justify-content-between align-items-center">
					<h2 class="text-dark font-18 mb-0">Total</h2>
					<div class="text-success font-weight-bold d-flex justify-content-between align-items-center">
						<span class="font-30"> 						
							 <?php  
							$this->CI->load->model('Dashboard_model');
							echo $this->CI->Dashboard_model->count_all_appointment($branchId);   			  
							?>
						</span>
						</div>								
					</div>				
				 </div>
				 <div class="dash_read_more"><a href="#" target="_blank"><button>Read more</button></a></div>
				</div>
			</div>
			 
		</div>
	</div>


	<div class="col-12 col-sm-6 col-md-6 col-xl-3">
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
				<h4 class="card-title">Yesterday Appointment</h4>
				<div class="d-flex justify-content-between align-items-center">
					<h2 class="text-dark font-18 mb-0">Total</h2>
					<div class="text-success font-weight-bold d-flex justify-content-between align-items-center">
						<span class="font-30"> 
						 <?php echo $this->CI->Dashboard_model->count_yesterday_appointment($branchId); ?>
						</span>
					 </div>
					</div>					 
				</div>
				<div class="dash_read_more"><a href="<?php echo site_url('clinic/appointment/dashboard/yesterday'); ?>" target="_blank"><button>Read more</button></a></div>
				</div>
			</div>
		</div>
	</div>
	<div class="col-12 col-sm-6 col-md-6 col-xl-3">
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
							 <?php echo $this->CI->Dashboard_model->count_today_appointment($branchId); ?>
						</span>
						</div>
					</div>
				 </div>
				<div class="dash_read_more"><a href="<?php echo site_url('clinic/appointment/index'); ?>" target="_blank"><button>Read more</button></a></div>
			 </div>
			</div>
		</div>
	</div>
	<div class="col-12 col-sm-6 col-md-6 col-xl-3">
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
				<h4 class="card-title">Total Daycare Patient</h4>
				<div class="d-flex justify-content-between align-items-center">
					<h2 class="text-dark font-18 mb-0">Total</h2>
					<div class="text-success font-weight-bold d-flex justify-content-between align-items-center">
						<span class="font-30"> 
							<?php echo $this->CI->Dashboard_model->count_all_daycare($branchId); ?>
						</span>
					</div>
					</div>
				</div>
				<div class="dash_read_more"><a href="<?php echo site_url('clinic/patient/all_daycare'); ?>" target="_blank"><button>Read more</button></a></div>
				</div>
			</div>
		</div>
	</div>
	</div>
	<div class="row card-box-main">
      <div class="col-12 col-sm-6 col-md-6 col-xl-3">
		<div class="card" id="card-box">
				<div class="elms-animation">
					<span class="one"></span>
					<span class="two"></span>
					<span class="three"></span>
					<span class="four"></span>
				</div>
			<div class="card-body" style="padding:20px 5px;">
			<div class="row">
			<div class="col-sm-2">
			     <i class="fa fa-users mr-1 font-30"></i>
				</div>
				<div class="col-sm-8">
				<h4 class="card-title">Total Active IPD Patient</h4>
				<div class="d-flex justify-content-between align-items-center">
					<h2 class="text-dark font-18 mb-0">Total</h2>
					<div class="text-success font-weight-bold d-flex justify-content-between align-items-center">
						<span class="font-30"> 
							  <?php echo $this->CI->Dashboard_model->count_ipd_patient($branchId); ?>
						</span>
			 	 	  </div>
					</div>
				</div>
				<div class="col-sm-2 pr-2">
				<?php $vip=$this->CI->Dashboard_model->count_vip_patient($branchId,'all'); ?>
				<i class="fa fa-star<?php if($vip==0) echo '-o'; ?> text-warning font-20" title="VIP"></i> <span class="font-12 bold">VIP</span>
				 <div class="font-12 text-center"><?php echo $vip; ?></div>
				</div>
				<div class="dash_read_more"><a href="<?php echo site_url('clinic/patient/dashboard/all'); ?>" target="_blank"><button>Read more</button></a></div>
				</div>
			</div>
		</div>
	</div>
	<div class="col-12 col-sm-6 col-md-6 col-xl-3">
		<div class="card" id="card-box" >
				<div class="elms-animation">
					<span class="one"></span>
					<span class="two"></span>
					<span class="three"></span>
					<span class="four"></span>
				</div>
			<div class="card-body" style="padding:20px 5px;">
			<div class="row">
			<div class="col-sm-2">
			     <i class="fa fa-users mr-1 font-30"></i>
				</div>
				<div class="col-sm-8">
				<h4 class="card-title">Yesterday IPD Patient</h4>
				<div class="d-flex justify-content-between align-items-center">
					<h2 class="text-dark font-18 mb-0">Total</h2>
					<div class="text-success font-weight-bold d-flex justify-content-between align-items-center">
						<span class="font-30"> 
							 <?php echo $this->CI->Dashboard_model->count_yeasterday_ipd_patient($branchId); ?>
						</span>
					</div>
					</div>
				</div>
				<div class="col-sm-2 pr-2">
				<?php $vip2=$this->CI->Dashboard_model->count_vip_patient($branchId,'yesterday'); ?>
				<i class="fa fa-star<?php if($vip2==0) echo '-o'; ?> text-warning font-20" title="VIP"></i> <span class="font-12 bold">VIP</span>
				 <div class="font-12 text-center"><?php echo $vip2; ?></div>
				</div>
				<div class="dash_read_more"><a href="<?php echo site_url('clinic/patient/dashboard/yesterday'); ?>" target="_blank"><button>Read more</button></a></div>
				</div>
			</div>
		</div>
	</div>
	<div class="col-12 col-sm-6 col-md-6 col-xl-3">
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
				<div class="col-sm-8">
				<h4 class="card-title">Today IPD Patient </h4> 
				<div class="d-flex justify-content-between align-items-center">
					<h2 class="text-dark font-18 mb-0">Total</h2>
					<div class="text-success font-weight-bold d-flex justify-content-between align-items-center">
						<span class="font-30"> 
							 <?php echo $this->CI->Dashboard_model->count_today_ipd_patient($branchId); ?>
						</span>
					</div>
				  </div>
				</div>
				<div class="col-sm-2 px-1">
				<?php $vip3=$this->CI->Dashboard_model->count_vip_patient($branchId,'today'); ?>
				<i class="fa fa-star<?php if($vip3==0) echo '-o'; ?> text-warning font-20" title="VIP"></i> <span class="font-12 bold">VIP</span>
				 <div class="font-12 text-center"><?php echo $vip3; ?></div>
				</div>
				<div class="dash_read_more"><a href="<?php echo site_url('clinic/patient/index'); ?>" target="_blank"><button>Read more</button></a></div>
				</div>
			</div>
		</div>
	</div>
	<div class="col-12 col-sm-6 col-md-6 col-xl-3">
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
				<h4 class="card-title">Today Daycare Patient</h4>
				<div class="d-flex justify-content-between align-items-center">
					<h2 class="text-dark font-18 mb-0">Total</h2>
					<div class="text-success font-weight-bold d-flex justify-content-between align-items-center">
						<span class="font-30"> 
							<?php echo $this->CI->Dashboard_model->count_today_daycare($branchId); ?>
						</span>
					</div>
					</div>
				</div>
				<div class="dash_read_more"><a href="<?php echo site_url('clinic/patient/daycare'); ?>" target="_blank"><button>Read more</button></a></div>
				</div>
			</div>
		</div>
	</div>
	</div>
	<div class="row">
    	<div class="col-12 col-sm-6 col-md-6 col-xl-4">
		<div class="card">
			<div class="card-body">
			<div class="row">
				<div class="col-sm-12">
				<div class="row text-center">
			      <div class="col-sm-4 px-1 border-right">	
				   <i class="fa fa-user-md mr-1 font-30  mb-4"></i> 				   
					<h2 class="text-dark font-13 mb-0">Doctor Total</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center mt-1">
						<span class="font-24"> 
							<a href="<?php echo site_url('clinic/doctor/index'); ?>" class="text-success" target="_blank">
							<?php echo $this->CI->Dashboard_model->count_total_doctor($branchId); ?>
							</a>
						</span>
					</div>
					</div>
					<div class="col-sm-4 px-1 border-right">
                    <i class="fa fa-user-md mr-1 font-30 mb-4"></i>					
					<h2 class="text-dark font-13 mb-0">Nurse Total</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center mt-1">
						<span class="font-24"> 
						  <a href="<?php echo site_url('clinic/nurse/index'); ?>" class="text-success" target="_blank">
						    <?php echo $this->CI->Dashboard_model->count_total_nurse($branchId); ?>
						 </a>
						</span>
					</div>
					</div>
					<div class="col-sm-4 px-1">	
					<i class="fa fa-user mr-1 font-30 mb-4"></i>
					<h2 class="text-dark font-13 mb-0">Therapist Total</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center mt-1">
						<span class="font-24">
                          <a href="#" class="text-success" target="_blank">						
							<?php echo $this->CI->Dashboard_model->count_total_therapist($branchId); ?>
						  </a>
						</span>
					</div>
					</div>
				  </div>
                 </div>				 
				</div>
			</div>
		</div>
	</div>
    <div class="col-12 col-sm-6 col-md-6 col-xl-8">
		<div class="card">
			<div class="card-body">
			<div class="row">
			<div class="col-sm-1">
			    <i class="fa fa-users mr-1 font-30 "></i>
				</div>
				<div class="col-sm-11">
				<h4 class="card-title font-21">Patient Pannel Type</h4>
				</div>
				<div class="col-sm-12 mt-3">
				<div class="row text-center">
			         <div class="ipd_dashborad px-1 border-right">	
					<h2 class="text-dark font-12 mb-0">Normal</h2>
					  <div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-24"> 
						   <a href="<?php echo site_url('clinic/patient/dashboard/normal'); ?>" class="text-success" target="_blank">
							 <?php echo $this->CI->Dashboard_model->count_patient_type($branchId,'NORMAL'); ?>
							</a> 
						</span>
					  </div>
					</div>
					<div class="ipd_dashborad px-1 border-right">	
					<h2 class="text-dark font-12 mb-0">CGHS</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-24"> 
						 <a href="<?php echo site_url('clinic/patient/dashboard/cghs'); ?>" class="text-success" target="_blank">
							<?php echo $this->CI->Dashboard_model->count_patient_type($branchId,'CGHS'); ?>
						 </a>
						</span>
					</div>
					</div>
					<div class="ipd_dashborad px-1 border-right">	
					<h2 class="text-dark font-12 mb-0">DGHS</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-24"> 
						 <a href="<?php echo site_url('clinic/patient/dashboard/dghs'); ?>" class="text-success" target="_blank">
							<?php echo $this->CI->Dashboard_model->count_patient_type($branchId,'DGHS'); ?>
						 </a>
						</span>
					</div>
					</div>
					<div class="ipd_dashborad px-1 border-right">	
					<h2 class="text-dark font-12 mb-0">CAPF</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-24"> 
						  <a href="<?php echo site_url('clinic/patient/dashboard/capf'); ?>" class="text-success" target="_blank">
							<?php echo $this->CI->Dashboard_model->count_patient_type($branchId,'CAPF'); ?>
						  </a>	
						</span>
					</div>
					</div>
					<div class="ipd_dashborad px-1 border-right">	
					<h2 class="text-dark font-12 mb-0">RGHS</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-24"> 
						  <a href="<?php echo site_url('clinic/patient/dashboard/rhgs'); ?>" class="text-success" target="_blank">
							 <?php echo $this->CI->Dashboard_model->count_patient_type($branchId,'RGHS'); ?>
						  </a> 
						</span>
					</div>
					</div>
					<div class="ipd_dashborad px-1 border-right">	
					<h2 class="text-dark font-12 mb-0">TPA</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-24"> 
							<a href="<?php echo site_url('clinic/patient/dashboard/tpa'); ?>" class="text-success" target="_blank">
							<?php echo $this->CI->Dashboard_model->count_patient_type($branchId,'TPA'); ?>
							</a>
						</span>
					</div>
					</div>
					<div class="ipd_dashborad px-1 border-right">	
					<h2 class="text-dark font-12 mb-0">Govt Emp</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-24"> 
						  <a href="<?php echo site_url('clinic/patient/dashboard/govt'); ?>" class="text-success" target="_blank">
							<?php echo $this->CI->Dashboard_model->count_patient_type($branchId,'GOVT'); ?>
						  </a>	
						</span>
					</div>
					</div>

					<div class="ipd_dashborad px-1 border-right">	
					<h2 class="text-dark font-12  mb-0">NDMC</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-24"> 
						  <a href="<?php echo site_url('clinic/patient/dashboard/govt'); ?>" class="text-success" target="_blank">
							<?php echo $this->CI->Dashboard_model->count_patient_type($branchId,'GOVT'); ?>
						  </a>	
						</span>
					</div>
					</div>

					<div class="ipd_dashborad px-1 border-right">	
					<h2 class="text-dark font-12  mb-0">DDA</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-24"> 
						  <a href="<?php echo site_url('clinic/patient/dashboard/govt'); ?>" class="text-success" target="_blank">
							<?php echo $this->CI->Dashboard_model->count_patient_type($branchId,'GOVT'); ?>
						  </a>	
						</span>
					</div>
					</div>

					<div class="ipd_dashborad px-1 border-right">	
					<h2 class="text-dark font-12  mb-0">CBSE</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-24"> 
						  <a href="<?php echo site_url('clinic/patient/dashboard/govt'); ?>" class="text-success" target="_blank">
							<?php echo $this->CI->Dashboard_model->count_patient_type($branchId,'GOVT'); ?>
						  </a>	
						</span>
					</div>
					</div>

					<div class="ipd_dashborad px-1 border-right">	
					<h2 class="text-dark font-12  mb-0">ECHS</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-24"> 
						  <a href="<?php echo site_url('clinic/patient/dashboard/govt'); ?>" class="text-success" target="_blank">
							<?php echo $this->CI->Dashboard_model->count_patient_type($branchId,'GOVT'); ?>
						  </a>	
						</span>
					</div>
					</div>

					<div class="ipd_dashborad px-1">	
					<h2 class="text-dark font-12  mb-0">DJB</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-24"> 
						  <a href="<?php echo site_url('clinic/patient/dashboard/govt'); ?>" class="text-success" target="_blank">
							<?php echo $this->CI->Dashboard_model->count_patient_type($branchId,'GOVT'); ?>
						  </a>	
						</span>
					</div>
					</div>
					</div>
					
					
					</div>
				</div>
			</div>
		</div>
	</div>

</div>
<script>
setTimeout(function(){  
       location.reload();  
   },600000);  
</script>
