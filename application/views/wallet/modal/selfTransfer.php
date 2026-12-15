
<div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLongTitle">Self Transfer</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <form action="<?= base_url('wallet/selfTransferSubmit') ?>" class="form-horizontal" enctype="multipart/form-data" method="post" accept-charset="utf-8">
            <div class="modal-body">
                <?= $html ?>
            </div>
            <div class="modal-footer">
               <button type="button" class="btn btn-secondary text-light" data-dismiss="modal">Close</button>
               <button type="submit" class="btn btn-primary text-light">Transfer</button>
            </div>
         </form>
      </div>
   </div>