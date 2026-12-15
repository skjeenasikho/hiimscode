
<div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLongTitle">IVF Shifting</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <form action="<?= base_url('admin/appointment/hospitalShifting') ?>" class="form-horizontal" enctype="multipart/form-data" method="post" accept-charset="utf-8">
        <div class="modal-body">
            <?php crsfToken(); ?>
            <?php 
                if($patient){
                    foreach($patient as $key => $value){
                        echo "<input name='{$key}' value='{$value}' type='hidden' />";
                    }
                }
            ?>
            <div class="form-group">
                <label>Hospitals</label>
                <select class="form-control" name="ivf_hospital_id" required>
                    <option value="">--Select--</option>
                    <?php 
                        if($hospitals){
                            foreach($hospitals as $key => $value){
                                echo "<option value='{$value->id}'>{$value->name}</option>";
                            }
                        }
                    ?>
                </select>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary text-light" data-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary text-light">Submit</button>
        </div>
        </form>
    </div>
</div>