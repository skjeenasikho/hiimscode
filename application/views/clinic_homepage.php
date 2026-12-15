<?php 
$UserGroupID=$this->session->userdata('group_id');
$branch_id=$this->session->userdata('login_branch');
if($UserGroupID==14 || $UserGroupID==18 || $UserGroupID==25 || $UserGroupID==TPAGROUPID){
?>
 <div class="row card-box-main w-75 mb-3">
 <div class="col-md-4 offset-md-6">
 <?php echo form_open_multipart('clinicmain/dashboard/',array("class"=>"form-horizontal","id"=>"branchSubmit")); ?>
 <?php
	   $this->CI->load->model('Branch_model');
	   $dataArrBracnh = $this->CI->Branch_model->get_clinic_access_branch_list();
	?>
	 <select name="branch_id"  id="search_branch_id"  class="form-control selPanelBranch"> 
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

<?php if($branch_id>0){ ?>

	<div class="row">
				<div class="col-sm-8 text-center">
			   <b class="cst-heading font-20">Today Sales</b>
				 <div class="row text-center">
			      <div class="col-sm-3 px-1 cst-container">	
				  	<b class="cst-heading font-16">Consultancy</b>
					<div class="text-success font-weight-bold justify-content-between align-items-center mt-1">
						<span class="font-12"><i class="fa fa-inr"></i> 
							<?php       
							    $this->CI->load->model('Dashboard_model');
								$consultancy_price = $this->CI->Dashboard_model->today_consultancy_sales($branch_id);
						 		if ($consultancy_price > 0) {
						 			echo number_format($consultancy_price['total'], 2);
						 		}else {
						 			echo 0;
						 		}
							?>
						</span>
					</div>
					</div>
					<div class="col-sm-3 px-1 cst-container">
					<b class="cst-heading font-16">Service</b>
					<div class="text-success font-weight-bold justify-content-between align-items-center mt-1">
						<span class="font-12"><i class="fa fa-inr"></i> 
						   <?php 
						   		$service_price = $this->CI->Dashboard_model->today_service_sales($branch_id);
						   		if ($service_price['total'] > 0) {
						   		    $serviceTotal=$service_price['total']-$consultancy_price['total'];
						   			echo number_format($serviceTotal,2);
						   		}else{
						   			echo 0;
						   		}
								
							?>
					   </span>
					</div>
					</div>
					<div class="col-sm-3 px-1 cst-container">
					<b class="cst-heading font-16">Product</b>
					<div class="text-success font-weight-bold justify-content-between align-items-center mt-1">
						<span class="font-12"><i class="fa fa-inr"></i> 
						   <?php 
						   		$product_prices = $this->CI->Dashboard_model->today_product_sales($branch_id);
						   		if ($product_prices['total'] > 0) {
						   			echo number_format($product_prices['total'],2);
						   		}else{
						   			echo 0;
						   		}
								
							?>
					   </span>
					</div>
					</div>
					<div class="col-sm-3 px-1 cst-container" >	
					<b class="cst-heading font-16">Total</b>
					<div class="text-success font-weight-bold justify-content-between align-items-center mt-1">
						<span class="font-12"><i class="fa fa-inr"></i>
                        	<?php 
						   		$today_prices = $this->CI->Dashboard_model->today_revenue($branch_id);
						   		if ($today_prices['total'] > 0) {
						   			echo number_format($today_prices['total'],2);
						   		}else{
						   			echo 0;
						   		}
								
							?>
						</span>
					  </div>
            		</div>
            	  </div>
            	</div>
				<div class="col-lg-4">
						<div class="card border-0 shadow-sm supportSection">
							<div class="card-body p-0">
								<div class="mb-4 px-3">
									<div class="d-flex align-items-center mb-2">
										<div class="py-3 pr-3">
											<i class="fa fa-headphones fa-lg" aria-hidden="true"></i>
										</div>
										<h6 class="mb-0 fw-bold">SUPPORT LEVEL 1</h6>
									</div>
									<p class="mb-0">
										<div>Support team: 08634410636</div>
										<small class="text-muted">(From Monday to Sunday 9:00am to 6:00pm)</small>
									</p>
									<p class="mb-1">
										Email us:
										<a href="#" class="text-secondary text-decoration-none">
											hiims.coordinator@jeenasikho.com
										</a>
									</p>
									<p class="mb-1">Ankit Katyarmal : 9056558329</p>
									<p class="mb-1">Pradeep Saxena : 9876555981</p>
								</div>
								<hr class="m-0">
								<!-- SUPPORT LEVEL 2 -->
								<div class="mb-4 px-3">
									<div class="d-flex align-items-center">
										<div class="py-3 pr-3">
											<i class="fa fa-users" aria-hidden="true"></i>
										</div>
										<h6 class="mb-0 fw-bold">SUPPORT LEVEL 2</h6>
									</div>
									<p class="mb-1">Yatin Goyal : 7087994350</p>
								</div>
								<div class="mb-4 ">
									<div class="d-flex align-items-center  alert alert-warning">
										<div class="mr-3">
											<i class="fa fa-phone fa-lg" aria-hidden="true"></i>
										</div>
										<small class="fw-semibold font-12">
											If there is no response, kindly call the below mentioned number.
										</small>
									</div>
									<div class="px-3">
										<p class="mb-1">Dr. Kanika Gaur : 9056024483</p>
										<!-- <p class="mb-0">Surinder Kamboj : 9056441242</p> -->
									</div>
								</div>
								<!-- ALERT BOX -->
								<div class="mb-4 ">
									<div class="d-flex align-items-center  alert alert-warning">
										<div class="mr-3">
											<i class="fa fa-phone fa-lg" aria-hidden="true"></i>
										</div>
										<small class="fw-semibold font-12">
											Internet related issues
										</small>
									</div>
									<h6 class="ml-3 fw-bold">IT Helpdesk</h6>
									<div class="px-3">
										<p class="mb-1">IT Support : 9115404340</p>
									</div>
								</div>
								<!-- TPA ALERT BOX -->
								<div class="mb-4">
									<div class="d-flex align-items-center  alert alert-warning">
										<div class="mr-3">
											<i class="fa fa-phone fa-lg" aria-hidden="true"></i>
										</div>
										<small class="fw-semibold font-12">
											TPA-related query
										</small>
									</div>
									<h6 class="ml-3 fw-bold">TPA Helpdesk</h6>
									<div class="d-flex align-items-center px-3">
										<div class="py-1 pr-1">
											<i class="fa fa-headphones fa-lg" aria-hidden="true"></i>
										</div>
										<h7 class="mb-0 fw-bold">SUPPORT LEVEL 1</h7>
									</div>
									<div class="px-3">
										<p class="mb-1">Mr. Bhupender : 9289400341</p>
										<p class="mb-0">Email us : tpa.billing@jeenasikho.com</p>
										
									</div>
									<div class="d-flex align-items-center px-3">
										<div class="py-1 pr-1">
											<i class="fa fa-headphones fa-lg" aria-hidden="true"></i>
										</div>
										<h7 class="mb-0 fw-bold">SUPPORT LEVEL 2</h7>
									</div>
									<div class="px-3">
										<p class="mb-0">Dr. Sunil : 8800316556</p>
										
									</div>
								</div>
							</div>

						</div>
					</div>
			  </div>

<?php } ?>
<div class="row">
				<!--div class="col-sm-12" style="margin-top:1%"><img src="<?php //echo base_url(); ?>public/happy-new-years-25.gif" style="width:700px; height:600px;"></div-->
				</div>
<script>
    $('.selPanelBranch').select2();
    $('.selPanelBranch').on('change', function () {
    $('#branchSubmit').submit();
    });
</script>