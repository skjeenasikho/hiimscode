<style>
.col-sm-2-5 {
    flex: 0 0 19.833333%;
    max-width: 15.833333%;
}	
.popover {
    max-width: none !important;
    width: auto !important;
	white-space: nowrap;
	background-color:rgb(204, 238, 221);
}
.popover .px-1 {
    padding-right: 0.85rem !important;
}
.popover span{
	font-weight: 600;
	font-size: 20px !important;
	margin-top: 2px;
}
.popover a {
    font-size: 12px !important;
    display: inline-block;
    margin-right: 14px; /* optional spacing between links */
    text-decoration: none;
}
.popover .ipd_dashborad{
	max-width: 15.29% !important;
}
.popover .opd_dashborad{
	max-width: 15.29% !important;
}

.popover.govt-popover-fix {
  /*transform: translateX(238px) !important;	*/
  transform: translate3d(238px, 725px, 0px) !important; 
  top: 0px !important;
  left: 0px !important;
  background-color:rgb(204, 238, 221);
}

.popover.govt-popover-fix .arrow {
  left: 128px !important;
}

.arrow-link::after {
  content: "▼";   /* or "⬇" for thicker */
  font-size: 14px;
  color: green;
  font-weight: bold;
  display: inline-block;
  margin-left: 5px;
}
#govt-opd-dashboard.popover.bs-popover-bottom .arrow {
    left: 128px !important;
}

.popover .govt-opd-arrow {
  border-right-color: #007bff !important; /* Example */
  border-width: 10px; /* Example arrow size */
  left: 128px !important;
}
</style>
<?php 
$loginUser=$this->session->userdata; 
$loginUserId=$this->session->userdata(); 
$loginUserId=$this->session->userdata('id');
$loginGroupID= $this->session->userdata('group_id'); 
//$branch_id=$this->session->userdata('login_branch'); 

$getUserData = $this->CI->Dashboard_model->getAllUserIdForGraph($loginUserId);
// if($branchId==0){
// $branchId=$branch_id;	
// }
if($loginUser['login_branch']==0){
$loginUser['login_branch']=$branch_id;	
}


$UserGroupID=$this->session->userdata('group_id');
?>
<a href="<?php echo site_url('homecontroller/display_all_doctorwise')?>" target="_blank" class="add_show_patient_schedule" style="float:right;">Mishu Beds Status</a>
<a href="<?php echo site_url('homecontroller/show_token_wise_opd_patient')?>" target="_blank" class="add_show_patient_schedule" style="float:right;">Show Patient Token</a>
<a href="<?php echo site_url('homecontroller/display_patient_doctorwise')?>" target="_blank" class="add_show_patient_schedule" style="float:right;">Show Active Patient</a>
<a href="<?php echo site_url('homecontroller/display_therapy_schedule')?>" target="_blank" class="add_show_patient_schedule" style="float:right;">Therapy Schedule</a>
<div class="clearfix"></div>
<?php
if( in_array($UserGroupID, [1, 17, VIEWGROUP])){
?>
 <div class="row card-box-main w-75 mb-3">
 <div class="col-sm-6 col-md-6 col-xl-3">
 <?php echo form_open_multipart('homecontroller/search/',array("class"=>"form-horizontal")); ?>
 <?php
	   $this->CI->load->model('Branch_model');
	   $dataArrBracnh = $this->CI->Branch_model->get_all_branch();
	   //print_r($dataArrBracnh); die;
	?>
	 <select name="branch_id"  id="search_branch_id"  class="form-control select_search"> 
		<option value="0">--Select Branch--</option> 
		<?php 
		 for($i=0;$i<count($dataArrBracnh);$i++) 
		 {  ?> 
		 <option value="<?=$dataArrBracnh[$i]['id']?>" <?php if($branch_id==$dataArrBracnh[$i]['id']){ echo "selected";} ?>><?=$dataArrBracnh[$i]['name']?></option> 
		<?php } ?> 
    </select>
	 <?php echo form_close(); ?>
</div>	  
</div>	
<?php }
$branchId = (!empty($branch_id) && $branch_id > 0) 
            ? $branch_id 
            : $loginUser['login_branch'];

			

?>
<div class="row card-box-main">
      <!-- <div class="col-12 col-sm-6 col-md-6 col-xl-3">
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
					<h2 class="text-dark font-14 mb-0">Total</h2>
					<div class="text-success font-weight-bold d-flex justify-content-between align-items-center">
						<span class="font-22"> 						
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
	</div> -->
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
				<h4 class="card-title">New Registration</h4>
				<div class="overlay"></div>	
				<div class="d-flex justify-content-between align-items-center">
					<h2 class="text-dark font-14 mb-0">Total</h2>
					<div class="text-success font-weight-bold d-flex justify-content-between align-items-center">
						<span class="font-22"> 						
							 <?php 
							$this->CI->load->model('Dashboard_model');
							echo $this->CI->Dashboard_model->count_today_registration($branchId);   			  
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
				<h4 class="card-title">Today Appointment</h4>
				<div class="d-flex justify-content-between align-items-center">
					<h2 class="text-dark font-14 mb-0">Total</h2>
					<div class="text-success font-weight-bold d-flex justify-content-between align-items-center">
						<span class="font-22"> 
							 <?php echo $this->CI->Dashboard_model->count_today_appointment($branchId); ?>
						</span>
						</div>
					</div>
				 </div>
				<div class="dash_read_more"><a href="<?php echo site_url('admin/appointment/dashboard/today/'.$branch_id); ?>" target="_blank"><button>Read more</button></a></div>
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
					<h2 class="text-dark font-14 mb-0">Total</h2>
					<div class="text-success font-weight-bold d-flex justify-content-between align-items-center">
						<span class="font-22"> 
						 <?php echo $this->CI->Dashboard_model->count_yesterday_appointment($branchId); ?>
						</span>
					 </div>
					</div>					 
				</div>
				<div class="dash_read_more"><a href="<?php echo site_url('admin/appointment/dashboard/yesterday/'.$branch_id); ?>" target="_blank"><button>Read more</button></a></div>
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
					<h2 class="text-dark font-14 mb-0">Total</h2>
					<div class="text-success font-weight-bold d-flex justify-content-between align-items-center">
						<span class="font-22"> 
							<?php echo $this->CI->Dashboard_model->count_all_daycare($branchId); ?>
						</span>
					</div>
					</div>
				</div>
				<div class="dash_read_more"><a href="<?php echo site_url('admin/patient/all_daycare/'.$branch_id); ?>" target="_blank"><button>Read more</button></a></div>
				</div>
			</div>
		</div>
	</div>
	</div>
	<div class="row card-box-main">
      <div class="col-12 col-sm-6 col-md-6 col-xl-3">
		<div class="card " id="card-box">
				<div class="elms-animation">
					<span class="one"></span>
					<span class="two"></span>
					<span class="three"></span>
					<span class="four"></span>
				</div>
			<div class="card-body " style="padding:20px 5px;">
			<div class="row">
			<div class="col-sm-2">
			     <i class="fa fa-users mr-1 font-30"></i>
				</div>
				<div class="col-sm-8">
				<h4 class="card-title font-10">Total Active IPD Patient</h4>
				<div class="d-flex justify-content-between align-items-center">
					<h2 class="text-dark font-14 mb-0">Total</h2>
					<div class="text-success font-weight-bold d-flex justify-content-between align-items-center">
						<span class="font-22"> 
							  <?php echo $this->CI->Dashboard_model->count_ipd_patient($branchId); ?>
						</span>
			 	 	  </div>
					</div>
				</div>
				<div class="col-sm-2 px-1">
				<?php $vip=$this->CI->Dashboard_model->count_vip_patient($branchId,'all'); ?>
				<i class="fa fa-star<?php if($vip==0) echo '-o'; ?> text-warning font-20" title="VIP"></i> <span class="font-12 bold">VIP</span>
				 <div class="font-12 text-center"><?php echo $vip; ?></div>
				</div>
				<div class="dash_read_more"><a href="<?php echo site_url('admin/patient/dashboard/all/'.$branch_id); ?>" target="_blank"><button>Read more</button></a></div>
				</div>
			</div>
		</div>
	</div>
	<div class="col-12 col-sm-6 col-md-6 col-xl-3">
		<div class="card " id="card-box">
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
					<h2 class="text-dark font-14 mb-0">Total</h2>
					<div class="text-success font-weight-bold d-flex justify-content-between align-items-center">
						<span class="font-22"> 
							 <?php echo $this->CI->Dashboard_model->count_yeasterday_ipd_patient($branchId); ?>
						</span>
					</div>
					</div>
				</div>
				<div class="col-sm-2 px-1">
				<?php $vip2=$this->CI->Dashboard_model->count_vip_patient($branchId,'yesterday'); ?>
				<i class="fa fa-star<?php if($vip2==0) echo '-o'; ?> text-warning font-20" title="VIP"></i> <span class="font-12 bold">VIP</span>
				 <div class="font-12 text-center"><?php echo $vip2; ?></div>
				</div>
				<div class="dash_read_more"><a href="<?php echo site_url('admin/patient/dashboard/yesterday/'.$branch_id); ?>" target="_blank"><button>Read more</button></a></div>
				</div>
			</div>
		</div>
	</div>
	<div class="col-12 col-sm-6 col-md-6 col-xl-3 ">
		<div class="card " id="card-box">
				<div class="elms-animation">
					<span class="one"></span>
					<span class="two"></span>
					<span class="three"></span>
					<span class="four"></span>
				</div>
			<div class="card-body">
			<div class="row h-100">
			<div class="col-sm-2">
			     <i class="fa fa-users mr-1 font-30"></i>
				</div>
				<div class="col-sm-8">
				<h4 class="card-title">Today IPD Patient </h4> 
				<div class="d-flex justify-content-between align-items-center">
					<h2 class="text-dark font-14 mb-0">Total</h2>
					<div class="text-success font-weight-bold d-flex justify-content-between align-items-center">
						<span class="font-22"> 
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
				<div class="dash_read_more"><a href="<?php echo site_url('admin/patient/index/'.$branch_id); ?>" target="_blank"><button>Read more</button></a></div>
				</div>
			</div>
		</div>
	</div>
	<div class="col-12 col-sm-6 col-md-6 col-xl-3 ">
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
					<h2 class="text-dark font-14 mb-0">Total</h2>
					<div class="text-success font-weight-bold d-flex justify-content-between align-items-center">
						<span class="font-22"> 
							<?php echo $this->CI->Dashboard_model->count_today_daycare($branchId); ?>
						</span>
					</div>
					</div>
				</div>
				<div class="dash_read_more"><a href="<?php echo site_url('admin/patient/daycare/'.$branch_id); ?>" target="_blank"><button>Read more</button></a></div>
				</div>
			</div>
		</div>
	</div>
	</div>
	<div class="row">
    	<div class="col-12 col-sm-6 col-md-6 col-xl-6">
		<div class="card">
			<div class="card-body">
			<div class="row">
				<div class="col-sm-12">
				<div class="row text-center">
			      <div class="col-sm-4 px-1 border-right">	
				   <i class="fa fa-user-md mr-1 font-30  mb-3"></i> 				   
					<h2 class="text-dark font-14 mb-0">Doctor Total</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center mt-1">
						<span class="font-22"> 
							<?php 
								$doctor_url = "/";
								$nurse_url = "/";
								$therapist_url = "/";
								if($loginGroupID == 1){
									$doctor_url = site_url('admin/doctor/index/'.$branch_id);
									$nurse_url = site_url('admin/nurse/index/'.$branch_id);
									$therapist_url = site_url('admin/doctor/therapist_list/'.$branch_id);
								}else{
									$doctor_url = site_url('admin/doctor/doctor_list/'.$branch_id);
									$nurse_url = site_url('admin/nurse/nurse_list/'.$branch_id);
									$therapist_url = site_url('admin/doctor/therapist_list/'.$branch_id);
								}
							?>
							<a href="<?php echo $doctor_url; ?>" class="text-success" target="_blank">
							<?php echo $this->CI->Dashboard_model->count_total_doctor($branchId); ?>
							</a>
						</span>
					</div>
					</div>
					<div class="col-sm-4 px-1 border-right">
                    <i class="fa fa-user-md mr-1 font-30 mb-3"></i>					
					<h2 class="text-dark font-14 mb-0">Nurse Total</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center mt-1">
						<span class="font-22"> 
						  <a href="<?php echo $nurse_url; ?>" class="text-success" target="_blank">
						    <?php echo $this->CI->Dashboard_model->count_total_nurse($branchId); ?>
						 </a>
						</span>
					</div>
					</div>
					<div class="col-sm-4 px-1">	
					<i class="fa fa-user mr-1 font-30 mb-3"></i>
					<h2 class="text-dark font-14 mb-0">Therapist Total</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center mt-1">
						<span class="font-22">
                          <a href="<?php echo $therapist_url;?>" class="text-success" target="_blank">						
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

     <div class="col-12 col-sm-6 col-md-6 col-xl-6">
		<div class="card">
			<div class="card-body">
			<div class="row">
			<div class="col-sm-1">
			    <i class="fa fa-hospital-o mr-1 font-30"></i>
				</div>
				<div class="col-sm-11">
				<h4 class="card-title ">Hospital Room and Bed Status<?php
					if( in_array($UserGroupID, [1, 32, VIEWGROUP])){?>
									<a href="<?php echo base_url('admin/beds/export_bed_dashboard_excel'); ?>" title="Download Excel">
							<i class="fa fa-file-excel-o" style="font-size:20px;color:green;margin-left:10px;"></i>
						</a>
				<?php } ?></h4>
				
				</div>
				<div class="col-sm-12 mt-3">
				<div class="row text-center">
				<?php $branch_id ? $branch_id : ''; ?>

				<?php 
					
					$categories = [
						'Private'         => 'private',
						'Private Share'   => 'private-share',
						'Semi-Private'    => 'semi-private',
						'General Ward'    => 'general-ward',
						'General Ward2'   => 'general-ward2',
						'VIP'             => 'vip',
						'Emergency'       => 'emergency',
						'Staff'           => 'staff',
						'Medical'         => 'medical',
						'Cottage'         => 'cottage',
						'Panchakarma'     => 'panchakarma',
						'Hall'            => 'hall'
					];
					$room_categories = [
						'Private'         => 'private',
						'Private Share'   => 'private_share',
						'Semi-Private'    => 'semi_private',
						'General Ward'    => 'general_ward',
						'General Ward2'   => 'general_ward2',
						'VIP'             => 'vip',
						'Emergency'       => 'emergency',
						'Staff'           => 'staff',
						'Medical'         => 'medical',
						'Cottage'         => 'cottage',
						'Panchakarma'     => 'panchakarma',
						'Hall'            => 'hall'
					];					
					
					$counts = $this->CI->Dashboard_model->get_all_bed_room_type_status($branchId);
					//$counts = $this->CI->Dashboard_model->get_bed_category_counts($branchId, 'no');
					$totalPopover = '<div class="card-body">';
					foreach ($room_categories as $label => $slug) {
						$count = isset($counts[0][$slug]) ? $counts[0][$slug] : 0; 
						$totalPopover .= '<a href="#" class="text-dark font-12 mb-0 ipd_dashborad px-1 border-right">'
										. $label . '<br><span class="text-success justify-content-between align-items-center">'
										. $count . '</span></a>';
					}
					$totalPopover .= '</div>';
					?>
					<!-- <div class="row text-center"><div class="ipd_dashborad px-1 border-right"> -->
					<div class="col-sm-2-5 px-1 border-right" 
						data-toggle="popover" 
						data-placement="bottom" 
						data-html="true" 
						data-content="<?php echo htmlspecialchars($totalPopover, ENT_QUOTES, 'UTF-8'); ?>">    
						<!-- <img src="<?php echo base_url(); ?>public/uploads/total.jpg" alt="occupied"> -->
						<h2 class="text-dark font-12  mb-3">Total Rooms</h2>
						<div class="text-success font-weight-bold justify-content-between align-items-center">
							<span class="font-22"> 
								<a href="<?php echo site_url('admin/room/total_list/'.$branch_id); ?>" class="text-success" target="_blank">
									<?php $room_count = $this->CI->Dashboard_model->get_count_room_hospital($branchId);
										  echo $room_count; 
									?>
								</a>     
							</span>
						</div>
					</div>
					<?php
					$counts = $this->CI->Dashboard_model->get_bed_category_counts($branchId, 'no');

					$occupiedPopover = '<div class="card-body">';
					foreach ($categories as $label => $slug) {
						$count = isset($counts[$slug]) ? $counts[$slug] : 0; 
						$occupiedPopover .= '<a href="#" class="text-dark font-12 mb-0 ipd_dashborad px-1 border-right">'
										. $label . '<br><span class="text-success justify-content-between align-items-center">'
										. $count . '</span></a>';
					}
					$occupiedPopover .= '</div>';
					?>
					<!-- <div class="row text-center"><div class="ipd_dashborad px-1 border-right"> -->
					<div class="col-sm-2-5 px-1 border-right" 
						data-toggle="popover" 
						data-placement="bottom" 
						data-html="true" 
						data-content="<?php echo htmlspecialchars($occupiedPopover, ENT_QUOTES, 'UTF-8'); ?>">    
						<!-- <img src="<?php echo base_url(); ?>public/uploads/occupied.png" alt="occupied"> -->
						<h2 class="text-dark font-12  mb-0">Occupied Beds</h2>
						<div class="text-success font-weight-bold justify-content-between align-items-center">
							<span class="font-22"> 
								<a href="<?php echo site_url('admin/beds/status/occupied/'.$branch_id); ?>" class="text-success" target="_blank">
									<?php echo $this->CI->Dashboard_model->count_bed_status($branchId,'no'); ?>
								</a>     
							</span>
						</div>
					</div>
					<?php 
				#'.site_url('admin/beds/occupied/private/' . $branch_id) . '	
					
					$counts = $this->CI->Dashboard_model->get_bed_category_counts($branchId, 'yes');

					$readyPopover = '<div class="card-body">';
					foreach ($categories as $label => $slug) {
						$count = isset($counts[$slug]) ? $counts[$slug] : 0; 
						$readyPopover .= '<a href="#" class="text-dark font-12 mb-0 ipd_dashborad px-1 border-right">'
										. $label . '<br><span class="text-success justify-content-between align-items-center">'
										. $count . '</span></a>';
					}
					$readyPopover .= '</div>';

				?>
					<div class="col-sm-2-5 px-1 border-right"  data-toggle="popover" data-placement="bottom" data-html="true" data-content="<?php echo htmlspecialchars($readyPopover, ENT_QUOTES, 'UTF-8'); ?>">	
					<!-- <img src="<?php echo base_url(); ?>public/uploads/ready_to_move.png" alt="ready to move"> -->
					<h2 class="text-dark font-12  mb-0">Ready to Move</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-22"> 
						 <a href="<?php echo site_url('admin/beds/status/ready/'.$branch_id); ?>" class="text-success" target="_blank">
							<?php echo $this->CI->Dashboard_model->count_bed_status($branchId,'yes'); ?>
						 </a>	
						</span>
					</div>
					</div>
				<?php
					$counts = $this->CI->Dashboard_model->get_bed_category_counts($branchId, 'cleaning');

					$cleaningPopover = '<div class="card-body">';
					foreach ($categories as $label => $slug) {
						$count = isset($counts[$slug]) ? $counts[$slug] : 0; 
						$cleaningPopover .= '<a href="#" class="text-dark font-12 mb-0 ipd_dashborad px-1 border-right">'
										. $label . '<br><span class="text-success justify-content-between align-items-center">'
										. $count . '</span></a>';
					}
					$cleaningPopover .= '</div>';
				?>

					<div class="col-sm-2-5 px-1 border-right"  data-toggle="popover" data-placement="bottom" data-html="true" data-content="<?php echo htmlspecialchars($cleaningPopover, ENT_QUOTES, 'UTF-8'); ?>">	
					<!-- <img src="<?php //echo base_url(); ?>public/uploads/cleaning.png" alt="cleaning"> -->
					<h2 class="text-dark font-12  mb-3">Cleaning</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-22"> 
						  <a href="<?php echo site_url('admin/beds/status/cleaning/'.$branch_id); ?>" class="text-success" target="_blank">
							<?php echo $this->CI->Dashboard_model->count_bed_status($branchId,'cleaning'); ?>
						  </a>	
						</span>
					</div>
					</div>
					<?php 
					// $dischargePopover = '<div class="card-body">';
					// foreach ($categories as $label => $slug) {
					// 	$count = $this->CI->Dashboard_model->count_today_category_discharge($branchId, $slug);
					// 	$dischargePopover .= '<a href="#" class="text-dark font-12  mb-0 ipd_dashborad px-1 border-right">' 
					// 						. $label . '<br><span class="text-success justify-content-between align-items-center">' 
					// 						. $count . '</span></a>';
					// }
					// $dischargePopover .= '</div>'; 
					
					$counts = $this->CI->Dashboard_model->get_today_discharge_counts($branchId);

					$dischargePopover = '<div class="card-body">';
					foreach ($categories as $label => $slug) {
						$count = isset($counts[$slug]) ? $counts[$slug] : 0;
						$dischargePopover .= '<a href="#" class="text-dark font-12 mb-0 ipd_dashborad px-1 border-right">'
										. $label . '<br><span class="text-success justify-content-between align-items-center">'
										. $count . '</span></a>';
					}
					$dischargePopover .= '</div>'; 
				?>
					
					<div class="col-sm-2-5 px-1 border-right"  data-toggle="popover" data-placement="bottom" data-html="true" data-content="<?php echo htmlspecialchars($dischargePopover, ENT_QUOTES, 'UTF-8'); ?>">	
					<!-- <img src="<?php //echo base_url(); ?>public/uploads/today_discharge.png" alt="today discharge"> -->
					<h2 class="text-dark font-12  mb-0">Total Discharge</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-22"> 
						  <a href="<?php echo site_url('admin/patient/today_discharge/'.$branch_id); ?>" class="text-success" target="_blank">
							<?php echo $this->CI->Dashboard_model->count_today_discharge($branchId); ?>
						  </a>	
						</span>
					</div>
					</div>
					<div class="col-sm-2-5 px-1 border-right"  data-toggle="popover" data-placement="bottom" data-html="true" data-content="">	
					<!-- <img src="<?php echo base_url(); ?>public/uploads/reserved.png" alt="Reserved"> -->
					<h2 class="text-dark font-12  mb-3">Reserved</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-22"> 
						  <a href="<?php echo site_url('admin/beds/status/reserved/'.$branch_id); ?>" class="text-success" target="_blank">
							 <?php echo $this->CI->Dashboard_model->count_bed_status($branchId,'reserved'); ?>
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
	<div class="col-6 col-sm-6 col-md-6 col-xl-6">
		<div class="card">
			<div class="card-body">
			<div class="row">
			<div class="col-sm-1">
			    <i class="fa fa-users mr-1 font-30 "></i>
				</div>
				<div class="col-sm-11">
				<h4 class="card-title font-14">Today OPD Patient</h4>
				</div>
				<div class="col-sm-12 mt-3">
				<div class="row text-center">
			      <div class="col-sm-2 px-1 border-right">	
					<h2 class="text-dark font-12  mb-0">Normal</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-22"> 
						   <a href="<?php echo site_url('admin/appointment/dashboard_opd/normal/'.$branch_id); ?>" class="text-success" target="_blank">
							 <?php echo $this->CI->Dashboard_model->count_opd_patient_type($branchId,'NORMAL'); ?>
							</a> 
						</span>
					</div>
					</div>
					<?php 
					$govtcategories = [
						'CGHS'         => 'CGHS',
						'DGHS'         => 'DGHS',
						'CAPF'         => 'CAPF',
						'RGHS'         => 'RGHS',
						'NDMC'    	   => 'NDMC',
						'DDA'   	   => 'DDA',
						'CBSE'   	   => 'CBSE',
						'ECHS'         => 'ECHS',
						'DJB'          => 'DJB',
					];
					// $govtPopover = '<div class="card-body">';
					// foreach ($govtcategories as $label => $slug) {
					// 	$count = $this->CI->Dashboard_model->count_opd_patient_type($branchId, $slug);
					// 	$govtPopover .= '<a href="#" class="text-dark font-12  mb-0 opd_dashborad px-1 border-right">' 
					// 						. $label . '<br><span class="text-success justify-content-between align-items-center">' 
					// 						. $count . '</span></a>';
					// }

					$counts = $this->CI->Dashboard_model->get_opd_patient_type_counts($branchId);

					$govtPopover = '<div class="card-body">';
					foreach ($govtcategories as $label => $slug) {
						$count = isset($counts[$slug]) ? $counts[$slug] : 0;
						$govtPopover .= '<a href="#" class="text-dark font-12 mb-0 opd_dashborad px-1 border-right">'
									. $label . '<br><span class="text-success justify-content-between align-items-center">'
									. $count . '</span></a>';
					}

					$govtPopover .= '</div>';
					?>
					<div class="col-sm-2  px-2 border-right govt-opd-dashboard" data-toggle="popover" 
						data-placement="bottom" 
						data-html="true" 
						data-content="<?php echo htmlspecialchars($govtPopover, ENT_QUOTES, 'UTF-8'); ?>">	
					<h2 class="text-dark font-12  mb-0">Govt Emp</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-22"> 
						  <a href="<?php echo site_url('admin/appointment/dashboard_opd/govt/'.$branch_id); ?>" class="text-success arrow-link" target="_blank">
							<?php echo $this->CI->Dashboard_model->count_opd_patient_type($branchId,'GOVT'); ?>
						  </a>
						  <!-- <span style="color: green; font-size: 18px;">&#8595;</span>	 -->
						</span>
					</div>
					</div>
					<div class="col-sm-2  px-1 border-right">	
					<h2 class="text-dark font-12  mb-0">Re-Visit/Old</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-22"> 
							<a href="<?php echo site_url('admin/appointment/dashboard_opd/revisit/'.$branch_id); ?>" class="text-success" target="_blank">
							<?php echo $this->CI->Dashboard_model->count_opd_patient_type($branchId,'revisit'); ?>
							</a>
						</span>
					</div>
					</div>
					<div class="col-sm-2  px-1 border-right">	
					<h2 class="text-dark font-12  mb-0">Advance</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-22"> 
							<a href="<?php echo site_url('admin/appointment/dashboard_opd/tpa/'.$branch_id); ?>" class="text-success" target="_blank">
							0<?php //echo $this->CI->Dashboard_model->count_opd_patient_type($branchId,'TPA'); ?>
							</a>
						</span>
					</div>
					</div>
					<div class="col-sm-2  px-1 border-right">	
					<h2 class="text-dark font-12  mb-0">Pre Booking</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-22"> 
							<a href="<?php echo site_url('admin/appointment/dashboard_opd/prebooking/'.$branch_id); ?>" class="text-success" target="_blank">
							<?php echo $this->CI->Dashboard_model->count_opd_patient_type($branchId,'prebooking'); ?>
							</a>
						</span>
					</div>
					</div>
					<div class="col-sm-2  px-1 border-right">	
					<h2 class="text-dark font-12  mb-0">TPA</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-22"> 
							<a href="<?php echo site_url('admin/appointment/dashboard_opd/tpa/'.$branch_id); ?>" class="text-success" target="_blank">
							<?php echo $this->CI->Dashboard_model->count_opd_patient_type($branchId,'TPA'); ?>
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
	<div class="col-6 col-sm-6 col-md-6 col-xl-6">
		<div class="card">
			<div class="card-body">
			<div class="row">
			<div class="col-sm-1">
			    <i class="fa fa-users mr-1 font-30 "></i>
				</div>
				<div class="col-sm-11">
				<h4 class="card-title font-14">IPD Active Patient</h4>
				</div>
				<div class="col-sm-12 mt-3">
				<div class="row text-center">
			      <div class="col-sm-2 px-1 border-right">	
					<h2 class="text-dark font-12  mb-0">Normal</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-22"> 
						   <a href="<?php echo site_url('admin/patient/dashboard/normal/'.$branch_id); ?>" class="text-success" target="_blank">
							 <?php echo $this->CI->Dashboard_model->count_patient_type($branchId,'NORMAL'); ?>
							</a> 
						</span>
					</div>
					</div>
					<?php 
					
					$govtcategories = [
						'CGHS'         => 'CGHS',
						'DGHS'         => 'DGHS',
						'CAPF'         => 'CAPF',
						'RGHS'         => 'RGHS',
						'NDMC'    	   => 'NDMC',
						'DDA'   	   => 'DDA',
						'CBSE'   	   => 'CBSE',
						'ECHS'         => 'ECHS',
						'DJB'          => 'DJB',
					];
					// $govtIPDPopover = '<div class="card-body">';
					// foreach ($govtcategories as $label => $slug) {
					// 	$count = $this->CI->Dashboard_model->count_patient_type($branchId, $slug);
					// 	$slug_lowercase = strtolower($slug);
					// 	$govt_site_url =  site_url('admin/patient/dashboard/').$slug_lowercase;
					// 	$govtIPDPopover .= '<a href="'.$govt_site_url.'" class="text-dark font-12  mb-0 ipd_dashborad px-1 border-right">' 
					// 						. $label . '<br><span class="text-success justify-content-between align-items-center">' 
					// 						. $count . '</span></a>';
					// }
					$counts = $this->CI->Dashboard_model->get_patient_type_counts($branchId);
					$govtIPDPopover = '<div class="card-body">';
					foreach ($govtcategories as $label => $slug) {
						$count = isset($counts[$slug]) ? $counts[$slug] : 0;
						$slug_lowercase = strtolower($slug);
						$govt_site_url = site_url('admin/patient/dashboard/') . $slug_lowercase;

						$govtIPDPopover .= '<a href="'.$govt_site_url.'" class="text-dark font-12 mb-0 ipd_dashborad px-1 border-right">'
										. $label . '<br><span class="text-success justify-content-between align-items-center">'
										. $count . '</span></a>';
					}

					$govtIPDPopover .= '</div>';
					?>
					<div class="col-sm-2  px-2 border-right govt-ipd-dashboard" data-toggle="popover" 
						data-placement="bottom" 
						data-html="true" 
						data-content="<?php echo htmlspecialchars($govtIPDPopover, ENT_QUOTES, 'UTF-8'); ?>">	
					<h2 class="text-dark font-12  mb-0">Govt Emp</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-22"> 
						  <a href="<?php echo site_url('admin/patient/dashboard/govt/'.$branch_id); ?>" class="text-success arrow-link" target="_blank">
							<?php echo $this->CI->Dashboard_model->count_patient_type($branchId,'GOVT'); ?>
						  </a>	
						</span>
					</div>
					</div>
					<div class="col-sm-2  px-1 border-right">	
					<h2 class="text-dark font-12  mb-0">Re-Visit/Old</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-22"> 
							<a href="<?php echo site_url('admin/patient/dashboard/revisit/'.$branch_id); ?>" class="text-success" target="_blank">
							<?php echo $this->CI->Dashboard_model->count_patient_type($branchId,'revisit'); ?>
							</a>
						</span>
					</div>
					</div>
					<div class="col-sm-2  px-1 border-right">	
					<h2 class="text-dark font-12  mb-0">Advance</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-22"> 
							<a href="#<?php //echo site_url('admin/patient/dashboard/tpa'); ?>" class="text-success" target="_blank">
							0<?php //echo $this->CI->Dashboard_model->count_patient_type($branchId,'Advance'); ?>
							</a>
						</span>
					</div>
					</div>
					<div class="col-sm-2  px-1 border-right">	
					<h2 class="text-dark font-12  mb-0">Pre Booking</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-22"> 
							<a href="<?php echo site_url('admin/patient/dashboard/prebooking/'.$branch_id); ?>" class="text-success" target="_blank">
							<?php echo $this->CI->Dashboard_model->count_patient_type($branchId,'prebooking'); ?>
							</a>
						</span>
					</div>
					</div>
					<div class="col-sm-2  px-1 border-right">	
					<h2 class="text-dark font-12  mb-0">TPA</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-22"> 
							<a href="<?php echo site_url('admin/patient/dashboard/tpa/'.$branch_id); ?>" class="text-success" target="_blank">
							<?php echo $this->CI->Dashboard_model->count_patient_type($branchId,'TPA'); ?>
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
    <!--<div class="col-12 col-sm-12 col-md-12 col-xl-12">
		<div class="card">
			<div class="card-body">
			<div class="row">
			<div class="col-sm-1">
			    <i class="fa fa-users mr-1 font-30 "></i>
				</div>
				<div class="col-sm-11">
				<h4 class="card-title font-14">IPD Patient</h4>
				</div>
				<div class="col-sm-12 mt-3">
				<div class="row text-center">
			      <div class="ipd_dashborad px-1 border-right">	
					<h2 class="text-dark font-12  mb-0">Normal</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-22"> 
						   <a href="<?php echo site_url('admin/patient/dashboard/normal'); ?>" class="text-success" target="_blank">
							 <?php echo $this->CI->Dashboard_model->count_patient_type($branchId,'NORMAL'); ?>
							</a> 
						</span>
					</div>
					</div>
					<div class="ipd_dashborad px-1 border-right">	
					<h2 class="text-dark font-12  mb-0">CGHS</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-22"> 
						 <a href="<?php echo site_url('admin/patient/dashboard/cghs'); ?>" class="text-success" target="_blank">
							<?php echo $this->CI->Dashboard_model->count_patient_type($branchId,'CGHS'); ?>
						 </a>
						</span>
					</div>
					</div>
					<div class="ipd_dashborad px-1 border-right">	
					<h2 class="text-dark font-12 mb-0">DGHS</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-22"> 
						 <a href="<?php echo site_url('admin/patient/dashboard/dghs'); ?>" class="text-success" target="_blank">
							<?php echo $this->CI->Dashboard_model->count_patient_type($branchId,'DGHS'); ?>
						 </a>
						</span>
					</div>
					</div>
					<div class="ipd_dashborad px-1 border-right">	
					<h2 class="text-dark font-12  mb-0">CAPF</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-22"> 
						  <a href="<?php echo site_url('admin/patient/dashboard/capf'); ?>" class="text-success" target="_blank">
							<?php echo $this->CI->Dashboard_model->count_patient_type($branchId,'CAPF'); ?>
						  </a>	
						</span>
					</div>
					</div>
					<div class="ipd_dashborad px-1 border-right">	
					<h2 class="text-dark font-12 mb-0">RGHS</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-22"> 
						  <a href="<?php echo site_url('admin/patient/dashboard/rhgs'); ?>" class="text-success" target="_blank">
							 <?php echo $this->CI->Dashboard_model->count_patient_type($branchId,'RGHS'); ?>
						  </a> 
						</span>
					</div>
					</div>
					<div class="ipd_dashborad px-1 border-right">	
					<h2 class="text-dark font-12  mb-0">TPA</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-22"> 
							<a href="<?php echo site_url('admin/patient/dashboard/tpa'); ?>" class="text-success" target="_blank">
							<?php echo $this->CI->Dashboard_model->count_patient_type($branchId,'TPA'); ?>
							</a>
						</span>
					</div>
					</div>
					<div class="ipd_dashborad px-1 border-right">	
					<h2 class="text-dark font-12  mb-0">Govt Emp</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-22"> 
						  <a href="<?php echo site_url('admin/patient/dashboard/govt'); ?>" class="text-success" target="_blank">
							<?php echo $this->CI->Dashboard_model->count_patient_type($branchId,'GOVT'); ?>
						  </a>	
						</span>
					</div>
					</div>

                            <div class="ipd_dashborad px-1 border-right">	
					<h2 class="text-dark font-12  mb-0">NDMC</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-22"> 
						  <a href="<?php echo site_url('admin/patient/dashboard/govt'); ?>" class="text-success" target="_blank">
							<?php echo $this->CI->Dashboard_model->count_patient_type($branchId,'GOVT'); ?>
						  </a>	
						</span>
					</div>
					</div>

					<div class="ipd_dashborad px-1 border-right">	
					<h2 class="text-dark font-12  mb-0">DDA</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-22"> 
						  <a href="<?php echo site_url('admin/patient/dashboard/govt'); ?>" class="text-success" target="_blank">
							<?php echo $this->CI->Dashboard_model->count_patient_type($branchId,'GOVT'); ?>
						  </a>	
						</span>
					</div>
					</div>

					<div class="ipd_dashborad px-1 border-right">	
					<h2 class="text-dark font-12  mb-0">CBSE</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-22"> 
						  <a href="<?php echo site_url('admin/patient/dashboard/govt'); ?>" class="text-success" target="_blank">
							<?php echo $this->CI->Dashboard_model->count_patient_type($branchId,'GOVT'); ?>
						  </a>	
						</span>
					</div>
					</div>

					<div class="ipd_dashborad px-1 border-right">	
					<h2 class="text-dark font-12  mb-0">ECHS</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-22"> 
						  <a href="<?php echo site_url('admin/patient/dashboard/govt'); ?>" class="text-success" target="_blank">
							<?php echo $this->CI->Dashboard_model->count_patient_type($branchId,'GOVT'); ?>
						  </a>	
						</span>
					</div>
					</div>

					<div class="ipd_dashborad px-1">	
					<h2 class="text-dark font-12  mb-0">DJB</h2>
					<div class="text-success font-weight-bold justify-content-between align-items-center">
						<span class="font-22"> 
						  <a href="<?php echo site_url('admin/patient/dashboard/govt'); ?>" class="text-success" target="_blank">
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
	</div> -->
	<?php if($getUserData['revenue_status'] == 'approved'){?>
	 <!-- add Revenue  -->
	 <div class="col-12 col-sm-6 col-md-6 col-xl-6">
		<div class="card">
			<div class="card-body cst-card-body" style="">
			<div class="row">
			<div class="col-sm-1">
			    
				</div>
				<div class="col-sm-11">
				</div>
				<div class="col-sm-12">
				<div class="row text-center">
			      <div class="col-sm-4 px-1 border-right cst-container">	
				  <img src="https://www.freeiconspng.com/uploads/rupees-symbol-png-9.png" width="350" alt="" class="custom-img" />				   
					<h1 class="cst-heading mb-0">Total <br>Revenue</h1>
					<div class="text-success font-weight-bold justify-content-between align-items-center mt-1">
						<span class="font-24"> 
							<a href="#" class="text-success total_revenue" target="_blank"  data-toggle="modal" data-target="#totalMedicine">
							<?php       
								$total_revenue = $this->CI->Dashboard_model->total_revenue($branchId);
						 		if ($total_revenue > 0) {
						 			echo number_format($total_revenue['total'], 2);
						 		}else {
						 			echo 0;
						 		}
							?>
							</a>
						</span>
					</div>
					</div>
					<div class="col-sm-4 px-1 border-right cst-container">
					<img src="https://www.freeiconspng.com/uploads/rupees-symbol-png-9.png" width="350" alt="" class="custom-img" />					
					<h1 class="cst-heading mb-0">Yesterday<br>Revenue</h1>
					<div class="text-success font-weight-bold justify-content-between align-items-center mt-1">
						<span class="font-24"> 
						  <a href="#" class="text-success yesterday_revenue" target="_blank" data-toggle="modal" data-target="#yesterday_revenue">
						   <?php 
						   		$yesterday_prices = $this->CI->Dashboard_model->yesterday_revenue($branchId);
						   		if ($yesterday_prices['total'] > 0) {
						   			echo number_format($yesterday_prices['total'],2);
						   		}else{
						   			echo 0;
						   		}
								
							?>
						 </a>
						</span>
					</div>
					</div>
					<div class="col-sm-4 px-1 cst-container" >	
					<img src="https://www.freeiconspng.com/uploads/rupees-symbol-png-9.png" width="350" alt="" class="custom-img" />
					<h1 class="cst-heading mb-0">Today <br> Revenue</h1>
					<div class="text-success font-weight-bold justify-content-between align-items-center mt-1">
						<span class="font-24">
                          <a href="#" class="text-success today_revenue" target="_blank" data-toggle="modal" data-target="#today_revenue">						
							
							<?php 
						   		$today_prices = $this->CI->Dashboard_model->today_revenue($branchId);
						   		if ($today_prices['total'] > 0) {
						   			echo number_format($today_prices['total'],2);
						   		}else{
						   			echo 0;
						   		}
								
							?>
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
	<?php }  if($getUserData['revenue_status'] == 'approved'){ ?> 
	<div class="col-12 col-sm-6 col-md-6 col-xl-6">
		<div class="card">
			<div class="card-body" >
			<div class="row">
				<div class="col-sm-12">
				<div class="dropdown" style="float: right;height: 4px;">
						
						<form method="post">
						    <select name='data_show' id="data_show" >
								<option value="week" <?php if(isset($_POST['data_show']) && $_POST['data_show'] == 'week'){echo "selected";}else{ echo ""; }?>>Day</option>
								<option value="month" <?php if(isset($_POST['data_show']) && $_POST['data_show'] == 'month'){echo "selected";}else{ echo ""; }?>>Week</option>
								<option value="year" <?php if(isset($_POST['data_show']) && $_POST['data_show'] == 'year'){echo "selected";}else{ echo ""; } ?>>Month</option>
						   	</select>
						</form>
							
						
					</div>
 					<div class="container">
 						<canvas id="myChart"></canvas>
 						<canvas id="myChart1" style="display: none;"></canvas> 
 						<canvas id="myChart2" style="display: none;"></canvas> 
 						<canvas id="myChart3" style="display: none;"></canvas>
					</div>
				</div>				 
				</div>
			</div>
		</div>
	</div>
     <?php } ?> 
</div>
<div class="modal fade" id="yesterday_revenue" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"> Yesterday Top 10 Medicine Revenue</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="container">
        	<div><canvas id="showData"></canvas></div>
			
		</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="totalMedicine" role="dialog">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
        	<h4 class="modal-title" >Top 10 Medicine Revenue</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          
        </div>
        <div class="modal-body">
        	<div class="chartWrapper">
    			<div class="chartContainer" >
            		<canvas id="totalMData"></canvas>
            	</div>
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Today Modal -->
<div class="modal fade" id="today_revenue" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg " role="document" width="900">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"> Today Top 10 Medicine Revenue</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="container">
			<div><canvas id="todayData"></canvas></div>
		</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
    </div>
  </div>
</div>
 <!-- Modal -->

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.3/Chart.min.js"></script>
<script>
	$('.total_revenue').click(function(){
		var branch_id = $('#search_branch_id').val();
		$.ajax({
			url: "<?php echo base_url(); ?>homecontroller/getTotalMedicine",
		    method: "POST",
		    data:{branch_id:branch_id},
		    success: function(data) {
		    	var medicine = [];
			    var price = [];
		    	var medicine_name = [];

		    	var obj = JSON.parse(data);
				for (var i in obj) {
					medicine.push(obj[i][0]);
					price.push(obj[i][1]);
					medicine_name.push(obj[i][2]);
				}
				
	            var ctx = document.getElementById('totalMData').getContext('2d');
	            var totalMData = new Chart(ctx, {
	                type: 'pie',
	                
	                data: {
	                    // labels:  medicine_name,
	                    labels1 : medicine,
	                    datasets: [{
	                        label: 'Product-Sale',
	                        data: price,
	                        backgroundColor: ["#0074D9", "#FF4136", "#2ECC40", "#FF851B", "#7FDBFF", "#B10DC9", "#FFDC00", "#001f3f", "#39CCCC", "#01FF70"],
	                        borderColor: 'white',
	                        barPercentage: 0.9,
      						categoryPercentage: 1,
      						borderWidth: 1
	                    }]
	                },
	                options: {
	                     
	                    legend: {
				          display: false,
				          position: 'bottom',
				          fullWidth: true
					    },
	                    responsive: true,
 						scales: {

					        xAxes: [{
					        	 barThickness: 40,
					            ticks: {
						            
						            callback: function (value) {
						              	return (value) + '%'; 
						             },
						            fontFamily: "'Open Sans Bold', sans-serif",
					                fontSize:8,
					                format: {
					                    style: 'percent'
					                }
						         },
				            	gridLines: {
				                  display: false
				                },
					            stacked: true
					        }]
					       
					    },
					    tooltips: {
						    callbacks: {
						      label: function(tooltipItem, data) 
						        {
						           const title = data.labels1[tooltipItem.index];
						           const dataset = data.datasets[tooltipItem.datasetIndex];
						           const value = dataset.data[tooltipItem.index]; 
						           return title + ': ' + Number(value).toFixed(2) + "%";    
						        }
						    }
						},
						hover: {
							mode: 'index',
							intersect: false
						}
	                 

	                }
	            });

		    }
		});
	});

	//today data 

	$('.today_revenue').click(function(){
		var branch_id = $('#search_branch_id').val();
		$.ajax({
			url: "<?php echo base_url(); ?>homecontroller/getTodayMedicine",
		    method: "POST",
		    data:{branch_id:branch_id},
		    success: function(data) {
		    	var medicine = [];
			    var price = [];
		    	var medicine_name = [];

		    	var obj = JSON.parse(data);
				for (var i in obj) {
					medicine.push(obj[i][0]);
					price.push(obj[i][1]);
					medicine_name.push(obj[i][2]);
				}
				
	            var ctx = document.getElementById('todayData').getContext('2d');
	            var todayData = new Chart(ctx, {
	                type: 'pie',
	                
	                data: {
	                    // labels:  medicine_name,
	                    labels1 : medicine,
	                    datasets: [{
	                        label: 'Product-Sale',
	                        data: price,
	                        backgroundColor: ["#0074D9", "#FF4136", "#2ECC40", "#FF851B", "#7FDBFF", "#B10DC9", "#FFDC00", "#001f3f", "#39CCCC", "#01FF70"],
	                        borderColor: 'white',
	                        barPercentage: 0.9,
      						categoryPercentage: 1,
      						borderWidth: 1
	                    }]
	                },
	                options: {
	                     
	                    legend: {
				          display: false,
				          position: 'bottom',
				          fullWidth: true
					    },
	                    responsive: true,
 						scales: {

					        xAxes: [{
					        	 barThickness: 40,
					            ticks: {
						            
						            callback: function (value) {
						              	return (value) + '%'; 
						             },
						            fontFamily: "'Open Sans Bold', sans-serif",
					                fontSize:8,
					                format: {
					                    style: 'percent'
					                }
						         },
				            	gridLines: {
				                  display: false
				                },
					            stacked: true
					        }]
					       
					    },
					    tooltips: {
						    callbacks: {
						      label: function(tooltipItem, data) 
						        {
						           const title = data.labels1[tooltipItem.index];
						           const dataset = data.datasets[tooltipItem.datasetIndex];
						           const value = dataset.data[tooltipItem.index]; 
						           return title + ': ' + Number(value).toFixed(2) + "%";    
						        }
						    }
						},
						hover: {
							mode: 'index',
							intersect: false
						}
	                 

	                }
	            });

		    }
		});
	});
	$('.yesterday_revenue').click(function(){
		var branch_id = $('#search_branch_id').val();
		$.ajax({
			url: "<?php echo base_url(); ?>homecontroller/getYesterdayMedicine",
		    method: "POST",
		    data:{branch_id:branch_id},
		    success: function(data) {
		    	var medicine = [];
			    var price = [];
		    	var medicine_name = [];

		    	var obj = JSON.parse(data);
				for (var i in obj) {
					medicine.push(obj[i][0]);
					price.push(obj[i][1]);
					medicine_name.push(obj[i][2]);
				}
				
	            var ctx = document.getElementById('showData').getContext('2d');
	            var showData = new Chart(ctx, {
	                type: 'pie',
	                
	                data: {
	                    // labels:  medicine_name,
	                    labels1 : medicine,
	                    datasets: [{
	                        label: 'Product-Sale',
	                        data: price,
	                        backgroundColor: ["#0074D9", "#FF4136", "#2ECC40", "#FF851B", "#7FDBFF", "#B10DC9", "#FFDC00", "#001f3f", "#39CCCC", "#01FF70"],
	                        borderColor: 'white',
	                        barPercentage: 0.9,
      						categoryPercentage: 1,
      						borderWidth: 1
	                    }]
	                },
	                options: {
	                     
	                    legend: {
				          display: false,
				          position: 'bottom',
				          fullWidth: true
					    },
	                    responsive: true,
 						scales: {

					        xAxes: [{
					        	 barThickness: 40,
					            ticks: {
						            
						            callback: function (value) {
						              	return (value) + '%'; 
						             },
						            fontFamily: "'Open Sans Bold', sans-serif",
					                fontSize:8,
					                format: {
					                    style: 'percent'
					                }
						         },
				            	gridLines: {
				                  display: false
				                },
					            stacked: true
					        }]
					       
					    },
					    tooltips: {
						    callbacks: {
						      label: function(tooltipItem, data) 
						        {
						           const title = data.labels1[tooltipItem.index];
						           const dataset = data.datasets[tooltipItem.datasetIndex];
						           const value = dataset.data[tooltipItem.index]; 
						           return title + ': ' + Number(value).toFixed(2) + "%";    
						        }
						    }
						},
						hover: {
							mode: 'index',
							intersect: false
						}
	                 

	                }
	            });

		    }
		});
	});
$(document).ready(function(){
	// setTimeout(function(){  
	// 	location.reload();  
	// },600000); 

	

   $('#data_show').change(function(){
   		var curdata = $(this).val();
   		var branch_id = $('#search_branch_id').val();
   		
   			$.ajax({
			        url: "<?php echo base_url(); ?>homecontroller/dataGetByAjax",
			        method: "POST",
			        data:{curdata:curdata,branch_id:branch_id},
			        success: function(data) {
			            var category = [];
			            var value1 = [];
			            var value2 = [];
			            if(curdata == 'week'){
			            	$('#myChart3').hide();
				   			$('#myChart').hide();
				   			$('#myChart1').show();
				   			$('#myChart2').hide();
			            var myChartdiv='myChart1';	
			            }else if(curdata == 'month'){
							$('#myChart3').hide();
				   			$('#myChart').hide();
				   			$('#myChart1').hide();
				   			$('#myChart2').show();
			            	 var myChartdiv='myChart2';
			            }else if(curdata == 'year'){
			            	$('#myChart3').show();
				   			$('#myChart').hide();
				   			$('#myChart1').hide();
				   			$('#myChart2').hide();
			            	 var myChartdiv='myChart3';
			            }
			            // Parse the JSON data
			            var obj = JSON.parse(data);
			            
			            // Extract the data from the JSON object
			            for (var i in obj) {
			                category.push(obj[i][0]);
			                value1.push(obj[i][1]);
			                value2.push(obj[i][2]);
			            }
			            // Create the chart
			            var ctx = document.getElementById(myChartdiv).getContext('2d');
			            var myChart1 = new Chart(ctx, {
			                type: 'bar',
			                data: {
			                    labels: category,
			                    datasets: [{
			                        label: 'Product-Sale',
			                        data: value1,
			                        backgroundColor: '#42f2f5',
			                        borderColor: 'rgba(255, 99, 132, 1)',
			                        borderWidth: 1
			                    }, {
			                        label: 'Service-Sale',
			                        data: value2,
			                        backgroundColor: '#981ebd',
			                        borderColor: 'rgba(54, 162, 235, 1)',
			                        borderWidth: 1
			                      
			                    }]
			                },
			                options: {
			                    scales: {
			                        yAxes: [{
			                            ticks: {
			                                beginAtZero: true
			                            }
			                        }]
			                    }
			                 

			                }
			            });
			        },
			        error: function(data) {
			            console.log(data);
			        }
		    	});
   		
   			
   			
   });
// //for default data show week wise 
var branch_id = $('#search_branch_id').val();
 $.ajax({
    url: "<?php echo base_url(); ?>homecontroller/dataGetByAjax",
    method: "POST",
    data:{branch_id:branch_id},
    success: function(data) {
        var category = [];
        var value1 = [];
        var value2 = [];

        // Parse the JSON data
        var obj = JSON.parse(data);
        
        // Extract the data from the JSON object
        for (var i in obj) {
            category.push(obj[i][0]);
            value1.push(obj[i][1]);
            value2.push(obj[i][2]);
        }
        // Create the chart
        var ctx = document.getElementById('myChart').getContext('2d');
        var myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: category,
                datasets: [{
                    label: 'Product-Sale',
                    data: value1,
                    backgroundColor: '#42f2f5',
                    borderColor: 'rgba(255, 99, 132, 1)',
                    borderWidth: 1
                }, {
                    label: 'Service-Sale',
                    data: value2,
                    backgroundColor: '#981ebd',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true
                        }
                    }]
                },
                
            }
        });
    },
    error: function(data) {
        console.log(data);
    }
});

});
$('.select_search').select2();
$('#search_branch_id').on('select2:select', function (e) {
    this.form.submit();
});

$(document).ready(function () {

  const govtEmpEl = document.querySelector('.govt-opd-dashboard');

  new bootstrap.Popover(govtEmpEl, {
    container: 'body',
    trigger: 'manual',
    html: true,
    placement: 'bottom', // can be anything, we’ll override later
  });

  // When popover is inserted
  $(document).on('inserted.bs.popover', '.govt-opd-dashboard', function () {
    const $popover = $('.popover').last();

    if ($popover.length) {
      // Wait a frame so Popper applies styles, then override
      requestAnimationFrame(() => {
        $popover[0].style.position = 'absolute';
        $popover[0].style.top = '726px';
        $popover[0].style.left = '238px';
        $popover[0].style.transform = 'none'; // kill translate3d

		$popover.find('.arrow').addClass('govt-opd-arrow');
      });
    }
  });

	// Show popover on hover
	$(document).on('mouseenter', '.govt-opd-dashboard', function () {
	$(this).popover('show');
	});

	// Hide only when mouse leaves both the trigger and popover
	$(document).on('mouseleave', '.govt-opd-dashboard', function () {
	const _this = this;
	setTimeout(function () {
		if (!$('.popover:hover').length) {
		$(_this).popover('hide');
		}
	}, 200);
	});

});



</script>