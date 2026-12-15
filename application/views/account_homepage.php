<?php 
$loginUser=$this->session->userdata; 
?>
<div class="row card-box-main">
      <div class="col-12 col-sm-12 col-md-12 col-xl-12">
			<div class="card" id="card-box">
			<div class="card-body">
			  <div class="row">
			   <div class="col-sm-10">
				<h1 class="card-title">Welcome</h1>
				<div class="overlay"></div>	
				<div class="d-flex justify-content-between align-items-center">
				<h2 class="text-dark font-14 mb-0"><?php echo $loginUser['name']; ?></h2>
			   </div>				
			  </div>
		     </div>
		     </div>
		     </div>
		 	<div class="row">
				<div class="col-sm-6 text-center">
			    <b class="cst-heading font-20">Today Sales</b>
				 <div class="row text-center">
			      <div class="col-sm-3 px-1 cst-container">	
				  	<b class="cst-heading font-16">Consultancy</b>
					<div class="text-success font-weight-bold justify-content-between align-items-center mt-1">
						<span class="font-12"><i class="fa fa-inr"></i> 
							<?php       
								// $consultancy_price = $this->CI->Dashboard_model->today_consultancy_sales($loginUser['login_branch']);
						 		// if ($consultancy_price > 0) {
						 		// 	echo number_format($consultancy_price['total'], 2);
						 		// }else {
						 		// 	echo 0;
						 		// }
								$consultancy_price = array_sum(array_column($this->CI->Dashboard_model->today_consultancy_sales_new($loginUser['login_branch']), 'order_price'));
								//$consultancy_price = $this->CI->Dashboard_model->today_consultancy_sales($loginUser['login_branch']);
						 		if ($consultancy_price > 0) {
						 			echo number_format($consultancy_price, 2);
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
						   		$service_price = $this->CI->Dashboard_model->today_service_sales($loginUser['login_branch']);
						   		if ($service_price['total'] > 0) {
						   		    $serviceTotal=$service_price['total']-$consultancy_price;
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
						   		$product_prices = $this->CI->Dashboard_model->today_product_sales($loginUser['login_branch']);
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
						   		$today_prices = $this->CI->Dashboard_model->today_revenue($loginUser['login_branch']);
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
			  </div>
			</div>
		</div>
		<?php if ($this->session->flashdata('notification_message')): ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
Swal.fire({
 //   title: "<? //$this->session->flashdata('notification_title') ?>",
  //  text: "<? // $this->session->flashdata('notification_message') ?>",
	title: <?= json_encode(html_entity_decode($this->session->flashdata('notification_title'))) ?>,
    text: <?= json_encode(html_entity_decode($this->session->flashdata('notification_message'))) ?>,
 
   // icon: "info"
});
</script>
<?php endif; ?>


