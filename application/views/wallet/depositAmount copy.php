<div class="modal-dialog" role="document" style="width: 40%;">
    <div class="modal-content">
        <form action="<?= base_url('wallet/depositPendingAmount') ?>" method="POST">
            <?php crsfToken(); ?>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Deposit Pending Amount</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" value="<?= $pending->id ?>" >
                <div class="form-group">
                    <div class="col-auto">
                        <label class="" for="inlineFormInputGroup">Pending</label>
                        <div class="input-group mb-2">
                            <input type="text" name="pendingAmount" class="form-control" style="height: 2rem;" readonly value="<?= $pending->pending ?>"  >
                        </div>
                    </div>

                    <div class="col-auto">
                        <label class="" for="inlineFormInputGroup">Deposit <span class="cred">*</span></label>
                        <div class="input-group mb-2">
                            <input type="text" name="depositAmount" class="form-control" style="height: 2rem;" required onkeypress="validate(event)" >
                        </div>
                    </div>
                    <div class="col-auto">
                        <label class="" for="inlineFormInputGroup">Due</label>
                        <div class="input-group mb-2">
                            <input type="text" name="dueAmount" class="form-control" style="height: 2rem;" readonly   >
                        </div>
                    </div>

                    <div class="col-auto"> 
                        <div class="row">
                            <div class="col-md-6">
                                <label class="" for="inlineFormInputGroup">Payment Method<span class="cred">*</span></label>
                                <div class="input-group mb-2">
                                    <select name="payment_method" id="payment_method" class="form-control payment_method" required>
                                        <option value="">--Select--</option>
                                        <?php 
                                            foreach( WALLET_PAYMENT_TYPE as $key => $value ){
                                                echo "<option value='{$value}'>{$value}</option>";
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="" for="inlineFormInputGroup">Transactiion</label>
                                <div class="input-group mb-2">
                                    <input type="text" name="transaction" class="form-control" style="height: 2rem;" >
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-auto">
                        <label class="" for="inlineFormInputGroup">Remark</label>
                        <textarea class="form-control" name="remark"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
  </div>