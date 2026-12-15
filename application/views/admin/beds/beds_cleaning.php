<h5>Under Cleaning Beds</h5>
<div class="row">
<?php foreach($beds as $bed){ ?> 
    <div class="col-12 col-sm-6 col-md-6 col-xl-3">
		<div class="bed_cleaning">
			<div class="border-custom">
				<div class="row">
					<div class="col-6 px-1">
						<h5>Room No : <span><?php echo $bed['room_number']; ?></span></h5>
					</div>
					<div class="col-6 px-1">
						<h5>Bed No : <span><?php echo $bed['bed_number']; ?></span></h5>
					</div>
				</div>
			</div>
			<img src="<?php echo base_url().'public/uploads/under_cleaning.png'; ?>">
		</div>
	</div>
<?php } ?>	
</div>	

