<?php
// session/user data (cleaned)
$loginUser = $this->session->userdata();
$loginUserId = $this->session->userdata('id');
if (isset($loginUser['login_branch']) && $loginUser['login_branch'] == 0 && isset($branch_id)) {
    $loginUser['login_branch'] = $branch_id;
}
$UserGroupID = $this->session->userdata('group_id');
if($UserGroupID==TPAGROUPID && $loginUserId == TPAUSERID){
?>
 <div class="row card-box-main w-75 mb-3">
 <div class="col-md-4 offset-md-6">
 <div style="font-size:12px;" class="mb-1">Choose a branch to see dashboard insights.</div>     
 <?php echo form_open_multipart('clinicmain/dashboard/',array("class"=>"form-horizontal")); ?>
 <?php
	   $this->CI->load->model('Branch_model');
	   $dataArrBracnh = $this->CI->Branch_model->get_all_branch();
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
</div>	  
</div>	
<?php } ?>
<style>
.cst-heading {
  font-size: 10px;   
  font-weight: 600;  
}
</style>
<div class="clearfix"></div>
<?php if($branch_id>0){ ?>
<div class="row card-box-main">
  <div class="col-12">
    <div class="card">
      <div class="card-body cst-card-body">
        <div class="row text-center">
		  <!-- Sales per day -->
          <div class="col-12 col-sm-6 col-md-4 col-lg-2 mb-3 d-flex">
            <div class="card w-100 h-100 p-3 d-flex flex-column align-items-center justify-content-center cst-container">
              <h6 class="cst-heading mb-1">Sales (Today)</h6>
              <a href="#" class="text-success total_revenue font-weight-bold" data-toggle="modal" data-target="#totalMedicine" target="_blank">
                <?php  
						$this->CI->load->model('Dashboard_model');
						$tody_tpa_sales = $this->CI->Dashboard_model->today_tpa_patient_sales($branch_id);
						if ($tody_tpa_sales > 0) {
							echo number_format($tody_tpa_sales['total'], 2);
						}else {
							echo 0;
						}
				?>
              </a>
            </div>
          </div>

          <!-- Sales per month -->
          <div class="col-12 col-sm-6 col-md-4 col-lg-2 mb-3 d-flex">
            <div class="card w-100 h-100 p-3 d-flex flex-column align-items-center justify-content-center cst-container">
              <h6 class="cst-heading mb-1">Sales (This Month)</h6>
              <a href="#" class="text-success yesterday_revenue font-weight-bold" data-toggle="modal" data-target="#yesterday_revenue" target="_blank">
                <?php  
						$this->CI->load->model('Dashboard_model');
						$tody_tpa_sales = $this->CI->Dashboard_model->month_tpa_patient_sales($branch_id);
						if ($tody_tpa_sales > 0) {
							echo number_format($tody_tpa_sales['total'], 2);
						}else {
							echo 0;
						}
				?>
              </a>
            </div>
          </div>
		
		  <!-- Requests raised per day -->
          <div class="col-12 col-sm-6 col-md-4 col-lg-2 mb-3 d-flex">
            <div class="card w-100 h-100 p-3 d-flex flex-column align-items-center justify-content-center cst-container">
              <h6 class="cst-heading mb-1">Enrollments (Today)</h6>
              <a href="#" class="text-success today_revenue font-weight-bold" data-toggle="modal" data-target="#today_revenue" target="_blank">
                <?php  
						$this->CI->load->model('Dashboard_model');
						$request_per_day = $this->CI->Dashboard_model->get_request_per_day_patient_count($branch_id);
						if ($request_per_day > 0) {
							echo $request_per_day;
						}else {
							echo 0;
						}
				?>
              </a>
            </div>
          </div>

          <!-- Requests raised per location -->
          <div class="col-12 col-sm-6 col-md-4 col-lg-2 mb-3 d-flex">
            <div class="card w-100 h-100 p-3 d-flex flex-column align-items-center justify-content-center cst-container">
              <h6 class="cst-heading mb-1">Total discharge pending cases</h6>
              <a href="#" class="text-success location_requests font-weight-bold" data-toggle="modal" data-target="#location_requests" target="_blank">
                <?php  
						$this->CI->load->model('Dashboard_model');
						$request_per_day = $this->CI->Dashboard_model->get_discharge_pending_case_count($branch_id);
						if ($request_per_day > 0) {
							echo $request_per_day;
						}else {
							echo 0;
						}
				?>
              </a>
            </div>
          </div>

          <!-- Total pending cases -->
          <div class="col-12 col-sm-6 col-md-4 col-lg-2 mb-3 d-flex">
            <div class="card w-100 h-100 p-3 d-flex flex-column align-items-center justify-content-center cst-container">
              <h6 class="cst-heading mb-1">Total billing pending cases</h6>
              <a href="#" class="text-success pending_cases font-weight-bold" data-toggle="modal" data-target="#pending_cases" target="_blank">
                <?php  
						$this->CI->load->model('Dashboard_model');
						$request_per_day = $this->CI->Dashboard_model->get_billing_pending_case_count($branch_id);
						if ($request_per_day > 0) {
							echo $request_per_day;
						}else {
							echo 0;
						}
				?>
              </a>
            </div>
          </div>

        </div> 
      </div>
    </div>
  </div>
</div>
<?php } ?>
