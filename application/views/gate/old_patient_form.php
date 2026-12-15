<div class="form_wrapper">
    
    <div class="container form-card old_patient_wrap">
        <h1 class="page_head">Revisit Patient</h1>
        <h2 class="sub_heading">Please fill in any one of the options given below.</h2>

        <?php echo form_open('gate/gate/revisitPatient/',array("class"=>"form-horizontal", "id"=>"patient_revisit")); ?>

            <?= form_error('contact_number', '<span class="text-danger">', '</span>') ?>

            <!-- Radio Buttons with radio on right -->
            <div class="form-row">
                <div class="form-group col-md-12">
                    <label>Contact Number</label>
                    <input type="text" name="contact_number" value="<?= set_value('contact_number'); ?>" placeholder="Enter Contact Number" class="form-control" id="register_contact_number" oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="10">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-12">
                    <label>Aadhar Card Number</label>
                    <input type="text" name="aadhar_card_no" value="<?= set_value('aadhar_card_no'); ?>" class="form-control" placeholder="Aadhar Card Number" id="aadhar_card_no" maxlength="12" />
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-12">
                    <label>UHID</label>
                    <input type="text" class="form-control" name="uhid" value="<?= set_value('uhid'); ?>" placeholder="Enter UHID" />
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-12">
                    <label>Booking ID</label>
                    <input type="text" class="form-control" name="booking_id" value="<?= set_value('booking_id'); ?>" placeholder="Enter Booking ID" />
                </div>
            </div>
            <!--div class="form-row">
                <div class="form-group col-md-12">
                    <label>Referral ID</label>
                    <input type="text" class="form-control" name="referral_id" value="<?= set_value('referral_id'); ?>" placeholder="Enter Referral ID" />
                </div>
            </div-->
            
            <button type="submit" class="btn submit-btn btn-block mt-3">Submit</button>

        <?php echo form_close(); ?>

    </div>
</div>
<style>.input-loader {position: absolute;top: 39px;right: 9px;width: 25px;height: 26px;display: none;}
input.error {border-color: red;}label.error {color: #FF6347;font-weight: bold;}</style>
<script>
    $(document).ready(function() {

        $.validator.addMethod("noSpaceOnly", function(value, element) {
            return this.optional(element) || $.trim(value).length > 0;
        }, "This field cannot contain only spaces.");

        $("#patient_revisit").validate({
            rules: {
                contact_number: {
                    minlength: 10,
                    maxlength: 10
                },
                aadhar_card_no:{
                    digits: true,
                    minlength: 12,
                    maxlength: 12
                },
                uhid:{
                    noSpaceOnly: true
                },
                booking_id:{
                    noSpaceOnly: true
                },
                referral_id:{
                    noSpaceOnly: true
                }
            },
            messages: {
                contact_number: {
                    stringpattern: true,
                },
                aadhar_card_no:{
                    digits: "Please enter numbers only."
                }
            },
            onkeyup: function(element) {
                this.element(element);
                if (!this.element(element)) {
                    $(element).focus();
                }
            }
        });
    });
</script>