<div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel"><?= ($GET['id'])?'Update Status': 'Add Branch'; ?> </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <form action='<?= base_url('arogya/saveBranchCoinRule') ?>' method="POST">
            <?php crsfToken() ?>
            <input type='hidden' value='<?= $details->id??0 ?>' name='id' />
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label>Branch<span class='text-danger'>*</span></label>
                            <select class="popupSelect2 form-control" name="branch_id">
                                <option value=''>--Select--</option>
                                <?php 
                                    if($allBranch){
                                        foreach($allBranch as $value){
                                            $selected = ($details->branch_id == $value['id'])?'selected': '';   
                                            echo "<option {$selected} value='{$value['id']}'>{$value['name']}</option>";
                                        }
                                    }
                                ?>
                            </select>
                        </div>
                    </div>
                    <?php if(isset($details) && $details ){ ?>
                        <div class="col-md-4">
                            <?php onOffSwitch(($details->status??false)); ?>
                        </div>
                    <?php } ?>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary text-light" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary text-light">Save</button>
            </div>
        </form>
    </div>
</div>

