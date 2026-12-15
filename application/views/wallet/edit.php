
<div class="modal-dialog modal-dialog-centered" role="document">
   <div class="modal-content">
      <div class="modal-header">
         <h5 class="modal-title" id="exampleModalLongTitle">Edit</h5>
         <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
         </button>
      </div>
      <form action="<?= base_url('wallet/paymentDepositEdit') ?>" class="form-horizontal walletPaymentForm" enctype="multipart/form-data" method="post" accept-charset="utf-8">
         <div class="modal-body">
            <?php crsfToken(); ?>
            <input type="hidden" name="id" value="<?= $view->id; ?>" />
            <div class="row">
               <div class="col-md-12 ">
                     <div class="form-group">
                        <label for="price" class="col-md-8 control-label">Cam Offer</label>
                        <div class="col-md-12">
                           <select class="form-control" name="campaign">
                              <option value="">--Select--</option>
                              <option value="yes" <?= ($view->pwcampaign == 'yes')?'selected' : '' ?> >Yes</option>
                              <option value="no"  <?= ($view->pwcampaign == 'no')? 'selected' : '' ?> >No</option>
                           </select>
                           
                        </div>
                     </div>
               </div>
            </div>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Save</button>
         </div>
      </form>
   </div>
</div>
