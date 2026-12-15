<div class="modal fade" id="paymentLinkAccessModal" tabindex="-1" role="dialog" aria-labelledby="paymentLinkAccessModal" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="paymentLinkAccessModal">Send Payment Link</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="<?= base_url('wallet/sendWalletPaymentLink') ?>" method="POST" >
        <?php crsfToken(); ?>
        <div class="modal-body">
            <div class="form-group">
                <div class="col-auto">
                    <label class="" for="inlineFormInputGroup">Package</label>
                    <div class="input-group mb-2">
                      <select class="form-control" name="package" style="height: 2.4rem;" required >
                          <option value="">---Select---</option>
                          <?php 
                            if( $package ){
                              foreach($package as $key => $value){
                                echo "<option value='{$value->id}'>{$value->type}</option>";  
                              }
                            }
                          ?>
                      </select>
                    </div>
                </div>
            </div>
            <?php if( in_array('doctor_Access', $access) ){ ?>
                      <div class="form-group">
                          <div class="col-auto">
                              <label class="" for="inlineFormInputGroup">Doctor</label>
                              <div class="input-group mb-2">
                                <select class="js-example-basic-single form-control" style="height: 2.4rem;" name="doctor_id" required>
                                      <option value="">--Select--</option>
                                            <?php if( $doctors ){
                                                      foreach($doctors as $key => $value){ ?>
                                                        <option value="<?= $value->id ?>"><?= "{$value->name}" ?></option>
                                            <?php } } ?>
                                </select>
                              </div>
                          </div>
                      </div>
            <?php } ?>
            <div class="form-group">
                <div class="col-auto">
                    <label class="" for="inlineFormInputGroup">Mobile Number</label>
                    <div class="input-group mb-2">
                        <div class="input-group-prepend">
                        <div class="input-group-text">+91</div>
                        </div>
                        <input type="hidden" name="patient_id" value="<?= $uid; ?>" >
                        <input type="text" class="form-control" name="mobile_number" value="<?= $contact_number ?>" id="mobileNumber" style="height: 2.4rem;" placeholder="Mobile Number" required >
                    </div>
                    <small id="emailHelp" class="form-text text-muted">Send a link on your mobile and select a package for medicines.</small>
                </div>
            </div>
        </div>
        <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary">Send</button>
        </div>
      </form>
    </div>
  </div>
</div>
<script>

    let phoneInput = document.getElementById('mobileNumber');
    phoneInput.addEventListener('input', function (e) {
    let x = e.target.value.replace(/\D/g, '').match(/(\d{0,3})(\d{0,3})(\d{0,4})/);
        e.target.value = !x[2] ? x[1] : '(' + x[1] + ') ' + x[2] + (x[3] ? '-' + x[3] : '');
    });
    phoneInput.value = phoneInput.value.replace(/\D/g, '');

    document.addEventListener('DOMContentLoaded', function (e) {
        let phoneInput = document.getElementById('mobileNumber');
        let x = phoneInput.value.replace(/\D/g, '').match(/(\d{0,3})(\d{0,3})(\d{0,4})/);
        phoneConvertValue = `(${x[1]}) ${x[2]}-${x[3]}`;
        phoneInput.value = phoneConvertValue; 
    });


    

</script>
