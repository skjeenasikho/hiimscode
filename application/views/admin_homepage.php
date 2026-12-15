<style>.supportSection p { font-size: 13px !important; }</style>
<div class="row card-box-main">
    <div class="col-12 col-sm-12 col-md-12 col-xl-12">
		<div class="card" id="card-box">
			<div class="card-body">
			 	<div class="row">
			   		<div class="col-md-3">
						<div class="d-flex">
							<div class="bg-secondary text-white" style="padding: 4px 10px;border-radius: 50%;margin-right: 15px;"><i class="fa fa-user" style="font-size: 30px; color: #fff;"></i></div>
							<div>
								<h6 class="text-secondary" style="font-size: 12px; letter-spacing: 1px;">Welcome</h6>
								<h2 class="font-14 mb-0 font-weight-bold" style="letter-spacing: 1px;"><?php echo _allSession('name'); ?></h2>
							</div>
						</div>
			  		</div>
					<div class="col-md-9">
						<div class="d-flex" style="justify-content: end; align-items: first baseline;">
							<i class="fa fa-calendar mr-2" aria-hidden="true"></i>
							<p><?= date('d M Y | l') ?></p>
						</div>
					</div>
		     	</div>
		    </div>
		</div>
		<?php 
			if( _allSession('group_id') != 33){ ?>
		 		<div class="row">
					<div class="col-md-8">
						<section class="section">
							<div class="row g-3 <?php if(!$categoryPayment){ echo "m-0"; } ?>">
								<?php 
									$html = "";
									if($categoryPayment){
										foreach($categoryPayment as $key => $value){ 
											$keyValue = str_replace('_', ' ', $key);
											echo   "<div class='col-4 col-sm-6 col-lg-4' style='padding-right: 10px; padding-left: 10px;'>
														<div class='card'>
															<div class='card-header d-flex' style='justify-content: space-between;'>
																<h5 style='font-size: 14px;font-weight: bold;'>{$keyValue}</h5>
															</div>
															<div class='card-body' style='padding-top: 5px;'>
																<p class='m-0'>Total</p>
																<h4 style='font-size: 13px; color: #2e7d32; font-weight: bold;'>₹{$value['total']}</h4>";
																if(isset($value['subCat']) && $value['subCat']){
																	$jsonCat = [];
    																$jsonCat[] = ['Category', 'Sales'];
																	foreach ($value['subCat'] as $subkey => $subvalue) {
																		$subvalue = round($subvalue, 2);
																		echo "<div class='d-flex justify-content-between py-2 border-bottom'>
																		<span class='text-secondary'>{$subkey}</span>
																		<span class='fw-bold text-dark' style='font-size: 13px;'>₹{$subvalue}</span>
																		</div>";
																		
																		$jsonCat[] = [$subkey, $subvalue];
																	}
																}
																
																$json = json_encode($jsonCat, JSON_NUMERIC_CHECK);
																$backUrl = backUrl();
																$href = base_url('homecontroller/paymentList');
														   echo "<div>
																	<div class='piechart' style='width: 100%;' pie='{$json}' ></div>
																</div>
															</div>
															<hr class='m-0' />
															<div class='p-2 text-center'>
																<a href='{$href}?mode={$key}&back={$backUrl}' class='' style='font-size: 11px;font-weight: bold; color: #161537;'><i class='fa fa-eye' aria-hidden='true'></i> View All</a>
															</div>
														</div>
													</div>";
										}
									}else{ ?>
									<?php /*
											<div class="col-md-12 text-center">
												<b class="cst-heading font-20">Today Sales</b>
												<div class="row text-center">
													<div class="col-sm-3 px-1 cst-container">	
														<b class="cst-heading font-16">Consultancy</b>
														<div class="text-success font-weight-bold justify-content-between align-items-center mt-1">
															<span class="font-12"><i class="fa fa-inr"></i> 
																<?php       
																	$consultancy_price = array_sum(array_column($this->CI->Dashboard_model->today_consultancy_sales_new(getBranch()), 'order_price'));
																	//$consultancy_price = $this->CI->Dashboard_model->today_consultancy_sales(getBranch());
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
																	$service_price = $this->CI->Dashboard_model->today_service_sales(getBranch());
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
																	$product_prices = $this->CI->Dashboard_model->today_product_sales(getBranch());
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
																	$today_prices = $this->CI->Dashboard_model->today_revenue(getBranch());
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
											*/ ?>
										<style>
											.today-sales-widget {
												background: #fff;
												border-radius: 6px;
												border: 1px solid #e9ecef;
												box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
												overflow: hidden;
												margin-bottom: 2rem;
											}

											.today-sales-header {
												padding: 14px 16px;
												border-bottom: 1px solid #eee;
												background: #fafafa;
											}

											.today-sales-title {
												font-size: 18px;
												font-weight: 700;
												margin: 0;
												color: #343a40;
											}

											.today-sales-subtitle {
												font-size: 12px;
												color: #6c757d;
												margin-top: 3px;
											}

											.today-sales-card {
												position: relative;
												background: #fff;
												border: 1px solid #edf0f2;
												border-radius: 4px;
												padding: 16px;
												height: 100%;
												transition: all 0.2s ease;
											}

											.today-sales-card:hover {
												box-shadow: 0 4px 12px rgba(0, 0, 0, 0.07);
												transform: translateY(-1px);
											}

											.today-sales-card-inner {
												display: flex;
												align-items: center;
												justify-content: space-between;
											}

											.today-sales-card-label {
												font-size: 13px;
												font-weight: 600;
												color: #6c757d;
												margin-bottom: 5px;
											}

											.today-sales-card-value {
												font-size: 22px;
												font-weight: 700;
												color: #212529;
												line-height: 1.2;
											}

											.today-sales-card-icon {
												width: 44px;
												height: 44px;
												border-radius: 10px;
												display: flex;
												align-items: center;
												justify-content: center;
												font-size: 18px;
												background: #f1f3f5;
											}

											.today-sales-card.consultancy .today-sales-card-icon {
												color: #fd7e14;
												background: #fff3e8;
											}

											.today-sales-card.service .today-sales-card-icon {
												color: #198754;
												background: #e9f7ef;
											}

											.today-sales-card.product .today-sales-card-icon {
												color: #0d6efd;
												background: #eaf2ff;
											}

											.today-sales-card.total {
												background: linear-gradient(135deg, #f8f9fa, #ffffff);
											}

											.today-sales-card.total .today-sales-card-icon {
												color: #6f42c1;
												background: #f1eaff;
											}

											.today-sales-card.total .today-sales-card-value {
												color: #6f42c1;
												font-size: 24px;
											}

											.today-sales-card-footer {
												margin-top: 10px;
												padding-top: 8px;
												border-top: 1px dashed #e5e5e5;
												font-size: 11px;
												color: #8a8f94;
											}

											.sales-total-info {
												display: flex;
												align-items: center;
												gap: 10px;
												font-size: 12px;
												color: #6c757d;
											}

											.sales-total-info strong {
												color: #212529;
											}

											@media (max-width: 768px) {
												.sales-total-info {
													display: none;
												}
											}
										</style>

										<?php
											// Calculate today's sales once
											$consultancy_price = array_sum(
												array_column(
													$this->CI->Dashboard_model->today_consultancy_sales_new(getBranch()),
													'order_price'
												)
											);

											$service_price = $this->CI->Dashboard_model->today_service_sales(getBranch());
											$service_total = max(0, ($service_price['total'] ?? 0) - $consultancy_price);

											$product_prices = $this->CI->Dashboard_model->today_product_sales(getBranch());
											$product_total = $product_prices['total'] ?? 0;

											$today_prices = $this->CI->Dashboard_model->today_revenue(getBranch());
											$total_sales = $today_prices['total'] ?? 0;
										?>

										<div class="today-sales-widget">

											<!-- Header -->
											<div class="today-sales-header">
												<h5 class="today-sales-title">
													<i class="fa fa-line-chart mr-1"></i>
													Today Sales
												</h5>
												<div class="today-sales-subtitle">
													Today's sales overview by consultancy, service and product
												</div>
											</div>

											<!-- Sales Cards -->
											<div class="p-2">
												<div class="row m-0">

													<!-- Consultancy -->
													<div class="col-md-4 px-1 mb-2">
														<div class="today-sales-card consultancy">
															<div class="today-sales-card-inner">
																<div>
																	<div class="today-sales-card-label">
																		Consultancy Sales
																	</div>
																	<div class="today-sales-card-value">
																		<span class="font-12">
																			<i class="fa fa-inr"></i>
																		</span>
																		<span>
																			<?= number_format($consultancy_price, 2) ?>
																		</span>
																	</div>
																</div>
																<div class="today-sales-card-icon">
																	<i class="fa fa-user-md"></i>
																</div>
															</div>
															<div class="today-sales-card-footer">
																Revenue generated from consultancy
															</div>
														</div>
													</div>

													<!-- Service -->
													<div class="col-md-4 px-1 mb-2">
														<div class="today-sales-card service">
															<div class="today-sales-card-inner">
																<div>
																	<div class="today-sales-card-label">
																		Service Sales
																	</div>
																	<div class="today-sales-card-value">
																		<span class="font-12">
																			<i class="fa fa-inr"></i>
																		</span>
																		<span>
																			<?= number_format($service_total, 2) ?>
																		</span>
																	</div>
																</div>
																<div class="today-sales-card-icon">
																	<i class="fa fa-cogs"></i>
																</div>
															</div>
															<div class="today-sales-card-footer">
																Revenue generated from services
															</div>
														</div>
													</div>

													<!-- Product -->
													<div class="col-md-4 px-1 mb-2">
														<div class="today-sales-card product">
															<div class="today-sales-card-inner">
																<div>
																	<div class="today-sales-card-label">
																		Product Sales
																	</div>
																	<div class="today-sales-card-value">
																		<span class="font-12">
																			<i class="fa fa-inr"></i>
																		</span>
																		<span>
																			<?= number_format($product_total, 2) ?>
																		</span>
																	</div>
																</div>
																<div class="today-sales-card-icon">
																	<i class="fa fa-shopping-cart"></i>
																</div>
															</div>
															<div class="today-sales-card-footer">
																Revenue generated from products
															</div>
														</div>
													</div>

													<!-- Total Sales - Next Row -->
													<div class="col-md-12 px-1 mb-2">
														<div class="today-sales-card total">
															<div class="today-sales-card-inner">
																<div>
																	<div class="today-sales-card-label">
																		Total Sales
																	</div>
																	<div class="today-sales-card-value">
																		<span class="font-12">
																			<i class="fa fa-inr"></i>
																		</span>
																		<span>
																			<?= number_format($total_sales, 2) ?>
																		</span>
																	</div>
																</div>
																<div class="sales-total-info">
																	<span class="mr-3">
																		<i class="fa fa-user-md"></i>
																		Consultancy:
																		<strong>₹<?= number_format($consultancy_price, 2) ?></strong>
																	</span>
																	<span class="mr-3">
																		<i class="fa fa-cogs"></i>
																		Service:
																		<strong>₹<?= number_format($service_total, 2) ?></strong>
																	</span>
																	<span>
																		<i class="fa fa-shopping-cart"></i>
																		Product:
																		<strong>₹<?= number_format($product_total, 2) ?></strong>
																	</span>
																</div>
															</div>
															<div class="today-sales-card-footer">
																Combined today's sales
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
								<?php			
									}
								?>

							</div>
						</section>

                       
				<?php if(_allSession('login_branch') == 0 && !in_array(_allSession('group_id'), [33, 35])) {   ?>
					<?php /* <div class="row text-center mt-1">
				     	<b class="cst-heading font-20 w-100">Monthly Retail Sales</b>
				      	<div class="col-sm-3 px-1">	
							<?php if(_allSession('login_branch')==0) {
							$this->CI->load->model('Branch_model');
							$dataArrBracnh = $this->CI->Branch_model->get_all_branch();
							//print_r($dataArrBracnh); die;
							?>
								<select name="branch_id"  id="dashBranchId"  class="form-control select_search"> 
									<option value="0">--Select Branch--</option> 
									<?php 
									for($i=0;$i<count($dataArrBracnh);$i++) 
									{  ?> 
									<option value="<?=$dataArrBracnh[$i]['id']?>" <?php if($branch_id==$dataArrBracnh[$i]['id']){ echo "selected";} ?>><?=$dataArrBracnh[$i]['name']?></option> 
									<?php } ?> 
								</select>
							<?php } ?>
                        </div>
                        <div class="col-sm-3 px-1"></div>
                        <div class="col-sm-3 px-1">	
							<select name="month" id="dashMonth" class="form-control">
								<?php
								// Current month number
								$currentMonth = date('n'); // 1 = Jan, 12 = Dec
							
								// Loop from current month down to January
								for ($i = $currentMonth; $i >= 1; $i--) {
									$monthName = date('F', mktime(0, 0, 0, $i, 1));
									$monthValue = str_pad($i, 2, '0', STR_PAD_LEFT);
									echo "<option value='$monthValue'>$monthName</option>";
								}
								?>
							</select>
                        </div>
                        <div class="col-sm-3 px-1">
							<select name="year" id="dashYear" class="form-control">
								<?php
								$currentYear = date('Y');
							
								// 2022 to current year
								for ($year = $currentYear; $year >= 2022; $year--) {
									echo "<option value='$year'>$year</option>";
								}
								?>
							</select>
						</div>
                 	</div>

					<div class="row text-center mb-5">
						<div class="col-sm-4 px-1 cst-container">
							<b class="cst-heading font-16">Service</b>
							<div class="text-success font-weight-bold justify-content-between align-items-center mt-1">
								<span class="font-12"><i class="fa fa-inr"></i> 
									<span id="serviceTotal">
										<?php 
											$service_price = $this->CI->Dashboard_model->monthly_service_sales(_allSession('login_branch'));
											if ($service_price['total'] > 0) {
												echo number_format($service_price['total'],2);
											}else{
												echo 0;
											}
										?>
									</span>	
								</span>
							</div>
						</div>
					
						<div class="col-sm-4 px-1 cst-container">
							<b class="cst-heading font-16">Product</b>
							<div class="text-success font-weight-bold justify-content-between align-items-center mt-1">
								<span class="font-12"><i class="fa fa-inr"></i>
								<span id="productTotal">	
									<?php 
											$product_prices = $this->CI->Dashboard_model->monthly_product_sales($loginUser['login_branch']);
											if ($product_prices['total'] > 0) {
												echo number_format($product_prices['total'],2);
											}else{
												echo 0;
											}
											
										?>
									</span>
								</span>
							</div>
						</div>

						<div class="col-sm-4 px-1 cst-container" >	
							<b class="cst-heading font-16">Total Sales</b>
							<div class="text-success font-weight-bold justify-content-between align-items-center mt-1">
								<span class="font-12"><i class="fa fa-inr"></i>
									<span id="totalSales">
										<?php	echo number_format($service_price['total']+$product_prices['total'],2);	?>
									</span>
								</span>
							</div>
						</div>
                  	</div> */ ?>

					<style>
						.monthly-sales-widget {
							background: #fff;
							border-radius: 6px;
							border: 1px solid #e9ecef;
							box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
							overflow: hidden;
							margin-bottom: 2rem;
						}

						.monthly-sales-header {
							padding: 14px 16px;
							border-bottom: 1px solid #eee;
							background: #fafafa;
						}

						.monthly-sales-title {
							font-size: 18px;
							font-weight: 700;
							margin: 0;
							color: #343a40;
						}

						.monthly-sales-filters {
							margin-top: 12px;
						}

						.sales-filter {
							height: 38px;
							border-radius: 7px;
							border: 1px solid #dfe3e7;
							font-size: 13px;
							background: #fff;
						}

						.sales-card {
							position: relative;
							background: #fff;
							border: 1px solid #edf0f2;
							border-radius: 4px;
							padding: 16px;
							height: 100%;
							transition: all 0.2s ease;
						}

						.sales-card:hover {
							box-shadow: 0 4px 12px rgba(0, 0, 0, 0.07);
							transform: translateY(-1px);
						}

						.sales-card-inner {
							display: flex;
							align-items: center;
							justify-content: space-between;
						}

						.sales-card-label {
							font-size: 13px;
							font-weight: 600;
							color: #6c757d;
							margin-bottom: 5px;
						}

						.sales-card-value {
							font-size: 20px;
							font-weight: 700;
							color: #212529;
							line-height: 1.2;
						}

						.sales-card-icon {
							width: 44px;
							height: 44px;
							border-radius: 10px;
							display: flex;
							align-items: center;
							justify-content: center;
							font-size: 18px;
							background: #f1f3f5;
						}

						.sales-card.service .sales-card-icon {
							color: #198754;
							background: #e9f7ef;
						}

						.sales-card.product .sales-card-icon {
							color: #0d6efd;
							background: #eaf2ff;
						}

						.sales-card.total {
							background: linear-gradient(135deg, #f8f9fa, #ffffff);
						}

						.sales-card.total .sales-card-icon {
							color: #6f42c1;
							background: #f1eaff;
						}

						.sales-card.total .sales-card-value {
							color: #6f42c1;
							font-size: 20px;
						}

						.sales-card-footer {
							margin-top: 10px;
							padding-top: 8px;
							border-top: 1px dashed #e5e5e5;
							font-size: 11px;
							color: #8a8f94;
						}
					</style>

					<div class="monthly-sales-widget">
						<!-- Header -->
						<div class="monthly-sales-header">

							<div class="d-flex justify-content-between align-items-center flex-wrap">
								<div>
									<h5 class="monthly-sales-title">
										<i class="fa fa-line-chart mr-1"></i>
										Monthly Retail Sales
									</h5>
									<small class="text-muted">
										Sales overview by service and product
									</small>
								</div>
							</div>

							<!-- Filters -->
							<div class="row monthly-sales-filters">
								<?php if (_allSession('login_branch') == 0) { ?>

									<div class="col-sm-3 px-1">
										<?php
											$this->CI->load->model('Branch_model');
											$dataArrBracnh = $this->CI->Branch_model->get_all_branch();
										?>
										<select name="branch_id" id="dashBranchId"
											class="form-control select_search sales-filter">
											<option value="0">-- Select Branch --</option>

											<?php foreach ($dataArrBracnh as $branch) { ?>

												<option value="<?= $branch['id'] ?>" <?= ($branch_id == $branch['id']) ? 'selected' : '' ?>>
													<?= htmlspecialchars($branch['name']) ?>
												</option>
											<?php } ?>
										</select>
									</div>
								<?php } else { ?>
									
									<div class="col-sm-3 px-1"></div>
								<?php } ?>

								<div class="col-sm-3 px-1"></div>

								<!-- Month -->
								<div class="col-sm-3 px-1">
									<select name="month" id="dashMonth" class="form-control sales-filter">
										<?php
										$currentMonth = date('n');
										for ($i = $currentMonth; $i >= 1; $i--) {

											$monthName  = date('F', mktime(0, 0, 0, $i, 1));
											$monthValue = str_pad($i, 2, '0', STR_PAD_LEFT);
											echo "<option value='{$monthValue}'>{$monthName}</option>";
										}
										?>
									</select>
								</div>

								<!-- Year -->
								<div class="col-sm-3 px-1">
									<select name="year" id="dashYear" class="form-control sales-filter">
										<?php
										$currentYear = date('Y');
										for ($year = $currentYear; $year >= 2022; $year--) {
											echo "<option value='{$year}'>{$year}</option>";
										}
										?>
									</select>
								</div>
							</div>
						</div>

						<!-- Sales Cards -->
						<div class="py-2 px-1">
							<div class="row m-0">
								<!-- Service -->
								<div class="col-md-4 px-1 mb-2">
									<div class="sales-card service">
										<div class="sales-card-inner">
											<div>
												<div class="sales-card-label">
													Service Sales
												</div>
												<div class="sales-card-value">
													<span class="font-12">
														<i class="fa fa-inr"></i>
													</span>
													<span id="serviceTotal">
														<?php
														$service_price = $this->CI->Dashboard_model->monthly_service_sales(_allSession('login_branch'));
														echo ($service_price['total'] > 0) ? number_format($service_price['total'], 2) : '0.00';
														?>
													</span>
												</div>
											</div>

											<div class="sales-card-icon">
												<i class="fa fa-cogs"></i>
											</div>
										</div>

										<div class="sales-card-footer">
											Revenue generated from services
										</div>
									</div>
								</div>

								<!-- Product -->
								<div class="col-md-4 px-1 mb-2">
									<div class="sales-card product">
										<div class="sales-card-inner">
											<div>
												<div class="sales-card-label">
													Product Sales
												</div>
												<div class="sales-card-value">
													<span class="font-12">
														<i class="fa fa-inr"></i>
													</span>
													<span id="productTotal">
														<?php
														$product_prices = $this->CI->Dashboard_model->monthly_product_sales(_allSession('login_branch'));
														echo ($product_prices['total'] > 0) ? number_format($product_prices['total'], 2) : '0.00';
														?>
													</span>
												</div>
											</div>

											<div class="sales-card-icon">
												<i class="fa fa-shopping-cart"></i>
											</div>
										</div>

										<div class="sales-card-footer">
											Revenue generated from products
										</div>
									</div>
								</div>

								<!-- Total -->
								<div class="col-md-4 px-1 mb-2">
									<div class="sales-card total">
										<div class="sales-card-inner">
											<div>
												<div class="sales-card-label">
													Total Sales
												</div>
												<div class="sales-card-value">
													<span class="font-12">
														<i class="fa fa-inr"></i>
													</span>
													<span id="totalSales">
														<?= number_format(($service_price['total'] ?? 0) + ($product_prices['total'] ?? 0), 2) ?>
													</span>
												</div>
											</div>

											<div class="sales-card-icon">
												<i class="fa fa-bar-chart"></i>
											</div>
										</div>

										<div class="sales-card-footer">
											Combined service & product sales
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				<?php } ?>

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
										<small class="text-muted">(From Monday to Saturday 9:00am to 6:00pm)</small>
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
	</div>
</div>
<?php 
	if ($this->session->flashdata('notification_message')): ?>
		<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
		<script>
			Swal.fire({
				title: "<?= $this->session->flashdata('notification_title') ?>",
				text: "<?= $this->session->flashdata('notification_message') ?>",
			});
		</script>
<?php endif; ?>
<?php section('script') ?>
<!-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> -->
 <?php if($categoryPayment){ ?>
		<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
		<script type="text/javascript">

			google.charts.load('current', {'packages':['corechart']});
			google.charts.setOnLoadCallback(initCharts);
			function initCharts(){

				let piecharts = document.querySelectorAll('.piechart');
				let options = {
					enableInteractivity: true,
					isHtml: false,
					is3D: true,
					legend: {
						position: 'bottom',
						alignment: 'center'
					},
					chartArea: {
						width: '100%',
						height: '85%'
					},
					colors: [
						'#f5f5f5',
						'#bdbdbd',
						'#66bb6a',
						'#2e7d32'
					],
					animation: {
						duration: 0
					}
				};

				piecharts.forEach(function(el){
					try {
						let dataJson = JSON.parse(el.getAttribute('pie'));
						let data = google.visualization.arrayToDataTable(dataJson);
						let chart = new google.visualization.PieChart(el);
						chart.draw(data, options);
					} catch(e){
						console.error('Invalid pie data', el, e);
					}

			});
			}
		</script>
 <?php } ?>
 
<?php end_section() ?>

