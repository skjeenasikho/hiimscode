<div class="form_wrapper">
    <div class="container patient_wraper patient_details">
        <h1 class="page_head">Detail</h1>
        <div class="row">
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                <h3>Name</h3>
                <h4 class="word-wrap"><?php echo $patient['name'];?></h4>
            </div>
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                <h3>Contact Number</h3>
                <h4><?php echo $patient['contact_no'];?></h4>
            </div>
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                <h3>Indian/Foreigner/Nepal</h3>
                <h4><?php echo $patient['nationality'];?></h4>
            </div>
        </div>

        <div class="row">

            <?php if(!empty($patient['aadhar_card_no'])){ ?>
                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                    <h3>Aadhar No.</h3>
                    <h4><?php echo $patient['aadhar_card_no'];?></h4>
                </div>
            <?php }
                if(!empty($patient['passport_number'])){
            ?>    
                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                    <h3>Passport</h3>
                    <h4><?php echo $patient['passport_number'];?></h4>
                </div>
            <?php }
                if(!empty($patient['national_id'])){
            ?>  
                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                    <h3>National Id</h3>
                    <h4><?php echo $patient['national_id'];?></h4>
                </div>
            <?php } 
                if(!empty($patient['pin_code'])){
            ?>
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                <h3>Pin Code</h3>
                <h4><?php echo $patient['pin_code'];?></h4>
            </div>
            <?php } 
                if(!empty($patient['area'])){
            ?>
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                <h3>Area</h3>
                <h4><?php echo $patient['area'];?></h4>
            </div>
            <?php } ?>
        </div>
        
        <div class="row">
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                <h3>Address</h3>
                <h4 class="word-wrap"><?php echo $patient['patient_address'];?></h4>
            </div>
            <?php if(!empty($patient['city'])){ ?>
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                <h3>City</h3>
                <h4><?php echo $patient['city'];?></h4>
            </div>
            <?php } 
                if(!empty($patient['tehsil'])){
            ?>
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                <h3>Tehsil</h3>
                <h4><?php echo $patient['tehsil'];?></h4>
            </div>
            <?php } ?>
        </div>

        <div class="row">
            <?php if(!empty($patient['state'])){ ?>
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                <h3>State</h3>
                <h4><?php echo $patient['state'];?></h4>
            </div>
            <?php } 
                if(!empty($patient['country'])){
            ?>
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                <h3>Country</h3>
                <h4><?php echo $patient['country'];?></h4>
            </div>
            <?php } 
                if(!empty($patient['email_address'])){
            ?>
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                <h3>Email Address</h3>
                <h4 class="word-wrap"><?php echo $patient['email_address'];?></h4>
            </div>
            <?php } ?>
        </div>

        <div class="row">
            <?php if(!empty($patient['marital_status'])){ ?>
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                <h3>Marital Status</h3>
                <h4><?php echo $patient['marital_status'];?></h4>
            </div>
            <?php } 
                if(!empty($patient['patient_type'])){
            ?>
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                <h3>Patient Type</h3>
                <h4><?php echo $patient['patient_type'];?></h4>
            </div>
            <?php } 
                if(!empty($patient['occupation'])){
            ?>
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                <h3>Occupation</h3>
                <h4 class="word-wrap"><?php echo $patient['occupation'];?></h4>
            </div>
            <?php } ?>
        </div>
		
        <?php if(!empty($patient['age'])){ ?>
		<div class="row">
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                <h3>Age</h3>
                <h4><?php echo $patient['age'];?></h4>
            </div>
        </div>
        <?php } ?>

        <?php if($visitors) {
            foreach($visitors as $visitor){?>
        <div class="row">
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                <h3>Visitor Name</h3>
                <h4><?php echo $visitor['visitor_name'];?></h4>
            </div>

            <?php if(!empty($visitor['visitor_aadhar_card_no'])){ ?>
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                <h3>Visitor Aadhar card</h3>
                <h4><?php echo $visitor['visitor_aadhar_card_no'];?></h4>
            </div>
            <?php } 
                if(!empty($visitor['visitor_passport_number'])){
            ?>
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                <h3>Visitor Passport Number</h3>
                <h4><?php echo $visitor['visitor_passport_number'];?></h4>
            </div>
            <?php } 
                if(!empty($visitor['visitor_national_id'])){
            ?>
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                <h3>Visitor National ID</h3>
                <h4><?php echo $visitor['visitor_national_id'];?></h4>
            </div>
            <?php } ?>
        </div>
        <?php } } ?>

        
        <div class="row">
            <?php if ($patient['aadhar_photo'] != ''): ?>
                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                    <h3>Aadhar Card Image</h3>                
                        <h4>
                            <a href="#" data-toggle="modal" data-target="#aadharModal">
                                <img width="150" src="<?= $patient['aadhar_photo'] ?>" alt="Aadhar Image">
                            </a>
                        </h4>                    
                </div>
            <?php endif; ?>

            <?php if ($patient['vehicle_photo'] != ''): ?>
                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                    <h3>Vehicle Image</h3>
                        <h4>
                            <a href="#" data-toggle="modal" data-target="#vehicleModal">
                                <img width="150" src="<?= $patient['vehicle_photo'] ?>" alt="Vehicle Image">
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