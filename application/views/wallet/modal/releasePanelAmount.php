<div class="modal-dialog modal-dialog-centered" style='width: 500px !important' role="document">
    <div class="modal-content">
        <form action="<?= base_url('wallet/releasePanelAmount') ?>" method="POST">
            <?php crsfToken(); ?>
            <input type="hidden" name="id" value="<?= $GET['id']??0 ?>">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Release Patient Amount</h5>
                <button type="button" class="close close_btn" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
               <div class="row">
                  <div class="col-md-12">
                     <label class="" for="inlineFormInputGroup">Amount <span class="cred">*</span></label>
                     <div class="form-group mb-2">
                           <input type="text" name="release_amount" class="form-control required" required oninput='onlyNumberWithPoint(this, "<?= $wallet->remaning_amount??0 ?>" )' >
                     </div>
                  </div>
               </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary close_btn text-light" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary" id="adv_save text-light">Save</button>
            </div>
        </form>
    </div>
  </div>

