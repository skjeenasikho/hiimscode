<h5>Occupied Beds</h5>
<div class="row">
<?php foreach($beds as $bed){  
if($bed['status']=='active'){ ?>  
    <div class="col-12 col-sm-6 col-md-6 col-xl-3">
		<div class="bed_occup">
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
			<h6>UHID : <span><?php echo $bed['uhid']; ?></span></h6>
			<h6>Patient Name : <span><?php echo $bed['patient_name']; ?></span></h6>
			<h6>Age : <span><?php echo $bed['age']; ?> </span>Gender : <span><?php echo $bed['gender']; ?></span></h6>
			<h6>Disease : <span><?php echo $bed['disease']; ?></h6>
			<h6>IPD Doctor : <span><?php echo $bed['doctor_name']; ?></span></h6>
			<h6>Patient Type : <span><?php echo $bed['patient_type']; ?></span></h6>
			<h6>Admission Date : <span><?php echo date("d-m-Y h:i A", strtotime($bed['admission_date'])); ?></span></h6>
			<h6>Room Type : <span><?php echo $bed['room_type']; ?></span></h6>
		</div>
	</div>
<?php }
} 
?>	
</div>	

