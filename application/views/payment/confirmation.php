<!DOCTYPE html>
<html lang="en">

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
	<style media="screen">
	#load{
		width:100%;
		height:100%;
		position:fixed;
		z-index:9999;
		background:url(https://admin.hiims.in/public/loderss.gif) no-repeat center center rgb(32 29 29 / 98%);
	}
	</style>
</head>

<body data-background="<?php echo base_url('/public/images/survey.jpg'); ?>" style="background-image: url(&quot;survey.jpg&quot;);">
	</div>
	<div id="load"></div>
	<div class="card-body">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-lg-8 col-xl-6">
					<div class="box">
						<!-- <img src="https://web.hiims.in/public/images/panch.jpg" alt="hiims" class="banner-img"> -->
						<img src="https://web.hiims.in/public/images/panch1.jpg" alt="hiims" class="banner-img1">

						<h1 id="title" class="text-center">Hiims Patient Prebooking </h1>

						<div class="container mt-3">
							<div class="row">
								<div class="col-md-12">
									<div class="card">
										<h5 class="card-header bg-success text-white">Checkout Confirmation</h5>
										<div class="card-body">
											<form action="<?php echo $action; ?>/_payment" method="post" id="payuForm" name="payuForm">
												<input type="hidden" name="key" value="<?php echo $mkey; ?>" />
												<input type="hidden" name="hash" value="<?php echo $hash; ?>" />
												<input type="hidden" name="txnid" value="<?php echo $tid; ?>" />
												<div class="form-group">
													<label class="control-label">Total Payable Amount</label>
													<input class="form-control" name="amount" value="<?php echo $amount; ?>" readonly />
												</div>
												<div class="form-group">
													<label class="control-label">Your Name</label>
													<input class="form-control" name="firstname" id="firstname" value="<?php echo $name; ?>" readonly />
												</div>
												<div class="form-group">
													<label class="control-label">Email</label>
													<input class="form-control" name="email" id="email" value="<?php echo $mailid; ?>" readonly />
												</div>
												<div class="form-group">
													<label class="control-label">Phone</label>
													<input class="form-control" name="phone" value="<?php echo $phoneno; ?>" readonly />
												</div>
												<div class="form-group">
													<label class="control-label"> Booking Info</label>
													<input class="form-control" name="productinfo" value="<?php echo $productinfo; ?>" readonly>
												</div>
												<div class="form-group">
													<label class="control-label">Address</label>
													<textarea class="form-control" name="address1" readonly><?php echo $address; ?></textarea>
												</div>
												<div class="form-group">
													<input name="surl" value="<?php echo $sucess; ?>" size="64" type="hidden" />
													<input name="furl" value="<?php echo $failure; ?>" size="64" type="hidden" />
													<!--for test environment comment  service provider   -->
													<input type="hidden" name="service_provider" value="payu_paisa" size="64" />
													<input name="curl" value="<?php echo $cancel; ?> " type="hidden" />
												</div>
												<div class="form-group float-right">
													<input type="submit" value="Pay Now" class="btn btn-success" />
												</div>
											</form>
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
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>
	<script>
	document.onreadystatechange = function () {
	var state = document.readyState
	// alert(state);
	if (state == 'complete') {
			setTimeout(function(){
					$("#payuForm").submit();
					document.getElementById('interactive');
				 // document.getElementById('load').style.visibility="hidden";
			},500);
	}
}

	$(document).ready(function() {
		// alert("hello");
		// $("#payuForm").submit();
	});
		$('.rating input').change(function() {
			var $radio = $(this);
			$('.rating .selected').removeClass('selected');
			$radio.closest('label').addClass('selected');
		});
	</script>
</body>

</html>
