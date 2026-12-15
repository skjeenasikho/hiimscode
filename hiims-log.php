<?php 
	ob_start();
	ob_flush();
?>
<!DOCTYPE html>
<html>
	<head>
		<title>Hiims Error Log</title>
		<meta charset="UTF-8">
		<meta name="description" content="">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		<link rel="icon" href="https://hiims.test/public/riktheme/img/core-img/fav.jpg">
	    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
	   <style>
		body{padding-top:20px;background-color:#f1f5f9}.card{border:0;border-radius:.5rem;box-shadow:0 2px 4px rgba(0,0,20,.08),0 1px 2px rgba(0,0,20,.08)}.rounded-bottom{border-bottom-left-radius:.375rem!important;border-bottom-right-radius:.375rem!important}.avatar-xxl{height:7.5rem;width:7.5rem}.nav-lt-tab{border-top:1px solid var(--dashui-border-color)}.px-4{padding-left:1rem!important;padding-right:1rem!important}.avatar-sm{height:2rem;width:2rem}.nav-lt-tab .nav-item{margin:-.0625rem 1rem 0}.nav-lt-tab .nav-item .nav-link{border-radius:0;border-top:2px solid transparent;color:var(--dashui-gray-600);font-weight:500;padding:1rem 0}.pt-20{padding-top:8rem!important}.avatar-xxl.avatar-indicators:before{bottom:5px;height:16%;right:17%;width:16%}.avatar-online:before{background-color:#198754}.avatar-indicators:before{border:2px solid #FFF;border-radius:50%;bottom:0;content:"";display:table;height:30%;position:absolute;right:5%;width:30%}.avatar-xxl{height:7.5rem;width:7.5rem}.mt-n10{margin-top:-3rem!important}.me-2{margin-right:.5rem!important}.align-items-end{align-items:flex-end!important}.rounded-circle{border-radius:50%!important}.border-2{--dashui-border-width:2px}.border{border:1px solid #dcdcdc!important}.py-6{padding-bottom:1.5rem!important;padding-top:1.5rem!important}.bg-gray-300{--dashui-bg-opacity:1;background-color:#cbd5e1!important}.mb-6{margin-bottom:1.5rem!important}.align-items-center{align-items:center!important}.mb-4{margin-bottom:1rem!important}.mb-8{margin-bottom:2rem!important}.shadow-none{box-shadow:none!important}.card>.list-group:last-child{border-bottom-left-radius:.5rem;border-bottom-right-radius:.5rem;border-bottom-width:0}.card>.list-group:first-child{border-top-left-radius:.5rem;border-top-right-radius:.5rem;border-top-width:0}.card>.list-group{border-bottom:inherit;border-top:inherit}
	   </style>

		<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
		<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
		<script>
			$( document ).delegate( ".delete-log", "click", function() {
				Swal.fire({
				title: "Do you want to delete this log file?",
				showDenyButton: false,
				showCancelButton: true,
				confirmButtonText: "Delete",
				}).then((result) => {
				/* Read more about isConfirmed, isDenied below */
				if (result.isConfirmed) {
					//var url = $(location).attr('href');
					$("#delete_log_file").trigger('click');

					//Swal.fire("Saved!", "", "success");
				} else if (result.isDenied) {
					Swal.fire("Changes are not saved", "", "info");
				}
				});
			});

		
			$(document).ready(function() {
				// Bind change event to #log-date element
				$("#log-date").change(function() {
					// Display alert when the value changes
					if($(this).val() !=''){
						$(document).find('.delete-log').removeClass('d-none').addClass('d-inline');
					}else{
						$(document).find('.delete-log').removeClass('d-inline').addClass('d-none');
					}
				});
			});
		</script>
   </head>
<body>


	<div class="container-fluid">
		<div class="row align-items-center">
			<div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
			
			<div class="card rounded-bottom smooth-shadow-sm">
				<div class="d-flex align-items-center justify-content-center
				pt-4 pb-6 px-4">
					<h2>Hiims Software Error Logs</h2>
				</div>
			
			</div>
			
		</div>
		<!-- page content -->
		<div class="py-6">
				<div class="row">
					<div class="offset-lg-1 col-lg-10 col-md-12 col-12">
						<form>
							<div class="row align-items-center mb-6">
								<div class="col-lg-6 col-md-12 col-12">
									<!-- form -->
									<?php
										$projects = [
											'pwp' => [
												'name' => 'Hiims',
												'log' => 'application/logs/',
											],
											/*'awi' => [
												'name' => 'API',
												'log' => '../../private/api/0.1/logs/',
											],*/
										];

											$project 	= filter_input(INPUT_GET, 'p', FILTER_SANITIZE_STRING);
											$date 		= filter_input(INPUT_GET, 'd', FILTER_SANITIZE_STRING);
											$delete 	= filter_input(INPUT_GET, 'a', FILTER_SANITIZE_STRING);
										?>
										<select name ="p" class="form-control"> 
											<option value="">--- Select Project ---</option> 
											<?php 
												if(!empty($projects)) {
													foreach($projects as $id => $data) {
														$selected = '';
														if($project == $id) {
															$selected = ' selected';
														}
														?>
														<option value="<?php echo $id; ?>" <?php echo $selected; ?>><?php echo $data['name']; ?></option>
														<?php
													}
												}
											?>
										</select>

									
								</div>
								<div class="col-lg-6 col-md-12 col-12">
									<input type="submit" class="btn btn-primary" value="Submit" />
									<?php if(!empty($project)){ ?>
										<a href="hiims-log.php" class="btn btn-danger">Reset</a>
									<?php } ?>	
								</div>
							</div>
						</form>
					</div>
					<?php					
						if(empty($project) || !isset($projects[$project])) {
							exit;
						}

					$files = glob($projects[$project]['log'] . 'log-*.php');

					if(empty($files)) {
						?>
							<div class="offset-lg-1 col-lg-10 col-md-12 col-12">
								<div class="row align-items-center mb-6">
									<div class="col-lg-12 col-md-12 col-12">
										<p class="text-center"><?php echo $projects[$project]['name']; ?> : No log file found.</p>
									</div>
								</div>
							</div>

						<?php
						exit;
					}
					if(!empty($files)) {
						foreach($files as $id => $data) {
							unset($files[$id]);
							$id = substr($data, strpos($data, '/log-') + 5, 10);
							$files[$id] = $data;
						}
					}
				?>

				<div class="offset-lg-1 col-lg-10 col-md-12 col-12">
				<!-- row -->
					<form>
						<div class="row align-items-center mb-6">
							<div class="col-lg-6 col-md-12 col-12">
								<!-- form -->
								<input type="hidden" name="p", value="<?php echo $project; ?>">
									<select name ="d" id="log-date" class="form-control"> 
										<option value="">--- Select Log Date ---</option> 
										<?php 
											if(!empty($files)) {
												foreach($files as $id => $data) {
													$selected = '';
													if($date == $id) {
														$selected = ' selected';
													}
													?>
													<option value="<?php echo $id; ?>" <?php echo $selected; ?>><?php echo $id; ?></option>
													<?php
												}
											}
										?>
									</select>

								
							</div>
							<div class="col-lg-6 col-md-12 col-12">
								<input type="submit" class="btn btn-primary" value="Display" /> 
								<a class="delete-log btn btn-danger <?php if(isset($_REQUEST['d']) && !empty($_REQUEST['d'])) { echo 'd-inline';  }else { echo 'd-none'; } ?>" href="javascript:;">Delete</a>
								<input type="submit" class="btn btn-danger d-none" id="delete_log_file"  name="a" value="Delete" /> 
							</div>
						</div>
					</form>
					
				</div>
				<?php
					if(empty($date) || !isset($files[$date])) {
						exit;
					}
				?>

			
				</div>
				<!-- hr -->
				
				<?php if(isset($files[$date]) && !empty($files[$date])){ ?>
					<div class="mb-8">
					<!-- card -->
					<div class="card bg-gray-300 shadow-none mb-4">
						<!-- card body -->
						<div class="card-body">
						<div class="d-flex justify-content-between
							align-items-center">
							<div>
								<h5 class="mb-0"><?php echo $_REQUEST['d']; ?></h5>
							</div>
							
						</div>
						</div>
					</div>
					<!-- card -->
					<div class="card">
						<!-- list group -->
						<ul class="list-group list-group-flush">
						<?php
							$itemsPerPage = 50; // Number of items per page
							$page 		  = isset($_GET['page']) ? $_GET['page'] : 1; // Current page number, default to 1 if not provided
							$lines 		  = explode("\n", file_get_contents($files[$date]));

							// Filter and prepare data for pagination
							$data = [];
							$skipped = false;
							foreach ($lines as $line) {
								if ($skipped) {
									$line = trim($line);
									if (!empty($line)) {
										$data[] = $line;
									}
								}
								$skipped = true;
							}

							// Calculate pagination
							$totalItems 		= count($data);
							$totalPages 		= ceil($totalItems / $itemsPerPage);
							$offset 			= ($page - 1) * $itemsPerPage;
							$currentPageItems 	= array_slice($data, $offset, $itemsPerPage);

								// Display items for the current page
								$i = 0;
								foreach ($currentPageItems as $line) {
									$i++;
									?>
									<li class="list-group-item p-3">
										<div class="d-flex justify-content-between align-items-center">
											<div class="d-flex align-items-center">
												<div class="ms-3">
													<p class="mb-0 font-weight-medium"><?php echo $i; ?>.) <?php echo $line; ?></p>
												</div>
											</div>
										</div>
									</li>
									<?php
								}
							?>
						</ul>
					</div>

					<?php 
						// Pagination links
						$p 			= trim($_REQUEST['p']);
						$d 			= trim($_REQUEST['d']);
						echo "<nav aria-label='Page navigation' class='mt-2'>";
						echo "<ul class='pagination'>";
						// First page link
						if ($page > 1) {
							echo "<li class='page-item'><a class='page-link' href='?p=$p&d=$d&page=1'>First</a></li>";
						}
						// Previous page link
						if ($page > 1) {
							echo "<li class='page-item'><a class='page-link' href='?p=$p&d=$d&page=" . ($page - 1) . "'>Previous</a></li>";
						}
						$firstRecord = ($page - 1) * $itemsPerPage + 1;
						$lastRecord = min($page * $itemsPerPage, $totalPages);
						echo "<li class='page-item disabled'><span class='page-link'>Showing $firstRecord to $lastRecord of $totalPages records</span></li>";

						// Page numbers
					
						$startPage 	= max(1, $page - 2);
						$endPage 	= min($totalPages, $page + 2);
						for ($i = $startPage; $i <= $endPage; $i++) {
							if ($i == $page) {
								echo "<li class='page-item active' aria-current='page'><span class='page-link'>$i</span></li>";
							} else {
								echo "<li class='page-item'><a class='page-link' href='?p=$p&d=$d&page=$i'>$i</a></li>";
							}
						}
						// Next page link
						if ($page < $totalPages) {
							echo "<li class='page-item'><a class='page-link' href='?page=" . ($page + 1) . "'>Next</a></li>";
						}
						// Last page link
						if ($page < $totalPages) {
							echo "<li class='page-item'><a class='page-link' href='?p=$p&d=$d&page=$totalPages'>Last</a></li>";
						}
						echo "</ul>";
						echo "</nav>";
						?>
 						
					
					</div>
				<?php } ?>
			
				</div>
			</div>
			
			</div>
		</div>
	</div>
	<?php
		if($delete == 'Delete') {
			@unlink($files[$date]);
			echo '<p>', $projects[$project]['name'], ' : Log file deleted (', $date, ').</p>';
			header('location:hiims-log.php');
			exit;
		}
	?>



</body>


</html>


