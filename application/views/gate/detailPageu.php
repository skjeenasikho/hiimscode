<div class="form_wrapper">
    <div class="container patient_wraper patient_details">
        <h1 class="page_head">Detail</h1>

        <div class="row">
            <?php if(!empty($visitor['patient_name'])){ ?>
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                <h3>Patient Name</h3>
                <h4 class="word-wrap"><?php echo $visitor['patient_name'];?></h4>
            </div>
            <?php } 
                if(!empty($visitor['patient_phone_number'])){
            ?>
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                <h3>Contact Number</h3>
                <h4><?php echo $visitor['patient_phone_number'];?></h4>
            </div>
            <?php } 
                if(!empty($visitor['patient_uhid'])){
            ?>
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                <h3>Patient Uhid</h3>
                <h4><?php echo $visitor['patient_uhid'];?></h4>
            </div>
            <?php } ?>
        </div>

        <div class="row">
            <?php if(!empty($visitor['visitor_name'])){ ?>
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                <h3>Visitor Name</h3>
                <h4 class="word-wrap"><?php echo $visitor['visitor_name'];?></h4>
            </div>
            <?php } 
                if(!empty($visitor['visitor_contact_number'])){
            ?>
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                <h3>Visitor contact Number</h3>
                <h4><?php echo $visitor['visitor_contact_number'];?></h4>
            </div>
            <?php } 
                if(!empty($visitor['visitor_type'])){
					if($visitor['visitor_type'] != 'Other Patient'){
            ?>
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                <h3>Patient Type</h3>
                <h4><?php echo $visitor['visitor_type'];?></h4>
            </div>
			<?php } }?>
        </div>

        <div class="row">
            <?php if(!empty($visitor['visitor_aadhar_card_no'])){ ?>
                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                    <h3>Aadhar No.</h3>
                    <h4><?php echo $visitor['visitor_aadhar_card_no'];?></h4>
                </div>
            <?php } 
                if(!empty($visitor['visitor_passport_number'])){
            ?>
                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                    <h3>Passport</h3>
                    <h4><?php echo $visitor['visitor_passport_number'];?></h4>
                </div>
            <?php } 
                if(!empty($visitor['visitor_national_id'])){
            ?>
                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                    <h3>National Id</h3>
                    <h4><?php echo $visitor['visitor_national_id'];?></h4>
                </div>
            <?php } ?>
            
            <?php if(!empty($visitor['visitor_pin_code'])){ ?>
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                <h3>Pin Code</h3>
                <h4><?php echo $visitor['visitor_pin_code'];?></h4>
            </div>
            <?php } ?>
        </div>

        <div class="row">
            <?php if(!empty($visitor['visitor_address'])){ ?>
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                <h3>Address</h3>
                <h4 class="word-wrap"><?php echo $visitor['visitor_address'];?></h4>
            </div>
            <?php } 
                if(!empty($visitor['visitor_city'])){
            ?>
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                <h3>City</h3>
                <h4><?php echo $visitor['visitor_city'];?></h4>
            </div>
            <?php } 
                if(!empty($visitor['visitor_tehsil'])){
            ?>
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                <h3>Tehsil</h3>
                <h4><?php echo $visitor['visitor_tehsil'];?></h4>
            </div>
            <?php } ?>
        </div>

        <div class="row">
            <?php if(!empty($visitor['visitor_state'])){ ?>
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                <h3>State</h3>
                <h4><?php echo $visitor['visitor_state'];?></h4>
            </div>
            <?php } 
                if(!empty($visitor['visitor_country'])){
            ?>
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                <h3>Country</h3>
                <h4><?php echo $visitor['visitor_country'];?></h4>
            </div>
            <?php } 
                if(!empty($visitor['visitor_purpose'])){
            ?>
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                <h3>Visitor Purpose</h3>
                <h4 class="word-wrap"><?php echo $visitor['visitor_purpose'];?></h4>
            </div>
            <?php } ?>
        </div>

        <div class="row">
            <?php if(!empty($visitor['patient_building'])){ ?>
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                <h3>Building</h3>
                <h4><?php echo $visitor['patient_building'];?></h4>
            </div>
            <?php } 
                if(!empty($visitor['patient_room_no'])){
            ?>
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                <h3>Room No</h3>
                <h4><?php echo $visitor['patient_room_no'];?></h4>
            </div>
            <?php } 
                if(!empty($visitor['patient_bed_no'])){
            ?>
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                <h3>Bed No</h3>
                <h4><?php echo $visitor['patient_bed_no'];?></h4>
            </div>
            <?php } ?>
        </div>

        <div class="row">
            <?php if ($visitor['aadhar_photo'] != ''): ?>
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                <h3>Aadhar Card Image</h3>                
                <h4>
                    <a href="#" data-toggle="modal" data-target="#aadharModal">
                        <img width="150" src="<?= $visitor['aadhar_photo'] ?>" alt="Aadhar Image">
                    </a>
                </h4>                
            </div>
            <?php endif; ?>
            <?php if ($visitor['vehicle_photo'] != ''): ?>
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                <h3>Vehicle Image</h3>                
                    <h4>
                        <a href="#" data-toggle="modal" data-target="#vehicleModal">
                            <img width="150" src="<?= $visitor['vehicle_photo'] ?>" alt="Vehicle Image">
                        </a>
                    </h4>                
            </div>
            <?php endif; ?>
        </div>

        
        <div class="modal fade" id="aadharModal" tabindex="-1" role="dialog" aria-labelledby="aadharModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title" id="aadharModalLabel">Aadhar</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"> <!-- Bootstrap 4 -->
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body text-center">
                        <img id="modalImage" src="" class="img-fluid" alt="Aadhar Image">
                    </div>

                </div>
            </div>
        </div>

        <div class="modal fade" id="vehicleModal" tabindex="-1" role="dialog" aria-labelledby="vehicleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title" id="aadharModalLabel">Vehicle</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"> <!-- Bootstrap 4 -->
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body text-center">
                        <img id="vehicleModalImage" src="" class="img-fluid" alt="Vehicle Image">
                    </div>

                </div>
            </div>
        </div>


    </div>
</div>    

<script>
  $(document).on('click', 'a[data-target="#aadharModal"] img', function() {
    var src = $(this).attr('src');
    $('#modalImage').attr('src', src);
  });

  $(document).on('click', 'a[data-target="#vehicleModal"] img', function() {
    var src = $(this).attr('src');
    $('#vehicleModalImage').attr('src', src);
  });
</script>