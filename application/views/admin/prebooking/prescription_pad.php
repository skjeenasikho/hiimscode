<style>
@page { margin: 0mm; }
</style>
<img style="max-width:100%;" src="https://hiims.in/assets/img/pdf-invoice.jpg" alt="logo">
<div class="row font-22 mt-20">		      
  <div class="col-md-6  mt-10 px-5"><b>Reg No. </b> <?php echo $appointment_detail['uhid']; ?></div>
  <div class="col-md-6  mt-10 px-5"><b>Branch: </b> <?php echo $appointment_detail['name']; ?></div>
</div>  
  
<div class="row font-22 mt-20">		      
  <div class="col-md-6  mt-20 px-5"> 
    <?php echo $DoctorArr['name']; ?>
  </div>
  <div class="col-md-6  mt-20"> 
    <?php echo $appointment_detail['patient']; ?>  
	<br>Mobile No: <?php echo $appointment_detail['contact_number']; ?>  
	<br>Age: <?php echo $appointment_detail['age']; ?>
    <br>
    Address: <?php echo $appointment_detail['address']; ?>
    <br>
    <?php if(!empty($appointment_detail['city'])) echo "City: ".$appointment_detail['city']; ?>  
	State: <?php echo $appointment_detail['state']; ?>
  </div> 
</div>
		