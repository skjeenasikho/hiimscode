<!DOCTYPE html>
<html lang="en" >
<head>
   <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <meta name="description" content="" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <title>HIIMS</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
	<link href="https://fonts.googleapis.com/css2?family=Kanit:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="<?php echo base_url(); ?>public/css/style.css"> 
</head>
<body data-background="<?php echo base_url('/public/images/survey.jpg'); ?>" style="background-image: url(&quot;survey.jpg&quot;);">
</div>
<div class="card-body">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-8 col-xl-6">
				<div class="box">
					<img src="<?php echo base_url('public/images/panch.jpg'); ?>" alt="hiims" class="banner-img" >
					<img src="<?php echo base_url('public/images/panch1.jpg'); ?>" alt="hiims" class="banner-img1" >
					
						<h1 id="title" class="text-center">Hiims Patient Prebooking	</h1>
						
						<div class="container mt-3">
							<div class="row">
								<div class="col-md-12">
									<div class="card">
										<h5 class="card-header bg-success text-white">Invoice Details</h5>
										<div class="card-body">
											<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
											<thead>
												<tr>
												 <th>Payment Status</th><td><?php echo $invoice_details['status']; ?></td>
												</tr>
												<tr>
												 <th>Pre Booking Price</th><td><?php echo $invoice_details['Price']; ?></td>
												</tr>
												<tr>
												 <th>Transaction ID</th><td><?php echo $invoice_details['transaction_id']; ?></td>
												</tr>
												<tr>
												 <th>Transaction Date</th><td><?php echo $invoice_details['created_at']; ?></td>
												</tr>
												<tr>
												 <th>Patient Name</th><td><?php echo $invoice_details['patient']; ?></td>
												</tr>
												<tr>
												 <th>Contact Number</th><td><?php echo $invoice_details['contact_number']; ?></td>
												</tr>
												<tr>
												 <th>Email Address</th><td><?php echo $invoice_details['email_address']; ?></td>
												</tr>
												
											</thead>
												
											</table>
										</div>
									</div>
																	   
								</div>
								<div class="col-md-2"></div>
							</div>
					</div>  	
					
				</div>
			</div>
		</div>
	</div>
</div>
<!-- partial -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<script>
	$('.rating input').change(function () {
  var $radio = $(this);
  $('.rating .selected').removeClass('selected');
  $radio.closest('label').addClass('selected');
});
</script>
</body>
</html>
