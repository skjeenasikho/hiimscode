<div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
        <form action='<?= base_url('admin/services/addRoom') ?>' method='post'>
            <?php $isEdit =  $edit[0]??'' ?>
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle"><?= ($isEdit)?'Edit Room': 'Add Room' ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <?php
                    if($isEdit){
                        echo "<input type='hidden' value='{$isEdit['id']}' name='id' />";
                    }
                    $branchId = getBranch();
                    if($branches && !$branchId){
                        echo '<div class="form-group">
                                <label for="exampleFormControlSelect1">Branch</label>
                                  <select class="form-control selectbranch" name="branch_id" required>;
                                        <option>--Select Branch</option>';
                                        foreach($branches as $value){
                                            $selected = ($value['id'] == $isEdit['branch_id']) ? 'selected' : '';
                                            echo  "<option value='{$value['id']}' {$selected}>{$value['name']}</option>";
                                        }
                                echo '</select>';
                            echo '</div>';
                    }else{
                        echo "<input type='hidden' name='branch_id' value='{$branchId}' />";
                    }
                ?>
                <div class="form-group">
                    <label for="">Building</label>
                    <input required class="form-control" name='building' value='Panchkarama' readonly  >
                </div>
                <div class="form-group">
                    <label for="">Room No.</label>
                    <input required class="form-control" name='room_number' value="<?= $isEdit['room_number']??'' ?>">
                </div>
                <div class="form-group">
                    <label for="">Gender Cat.</label>
                    <select class="form-control" name='gender_category' required>
                        <option value=''>--Select--</option>
                        <option value='male' <?= (isset($isEdit['gender_category']) && $isEdit['gender_category'] == 'male' ) ? 'selected' : ''; ?> >Male</option>
                        <option value='female' <?= (isset($isEdit['gender_category']) && $isEdit['gender_category'] == 'female' ) ? 'selected' : ''; ?> >Female</option>
                        <option value='both' <?= (isset($isEdit['gender_category']) && $isEdit['gender_category'] == 'both' ) ? 'selected' : ''; ?> >Both</option>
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
<script>
    $('.selectbranch').select2({
        dropdownParent: $('#bootstrapPopup')
    })
</script>