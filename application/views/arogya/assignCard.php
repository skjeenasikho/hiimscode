<?php if( (in_array(_allSession('group_id'), [5, 8, 13, 16]) && !in_array(getBranch(), [0, 272, 270, 259, 252, 247, 509])) && arogyaEarnSource([]) ){ ?>
<div class="modal fade" id="assignCardToPatient" tabindex="-1" role="dialog" aria-labelledby="assignCardToPatientTitle" aria-hidden="true"  data-backdrop="static" data-keyboard="false">
    <form action="<?= base_url('arogya/assignCardToPatient') ?>" method="POST">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Assign Swadeshi Health Card to patient</h5>
            </div>
            <div class="modal-body">
                    <input type="hidden" name="details" value="<?= htmlspecialchars(json_encode($param), ENT_QUOTES, 'UTF-8')  ?>" />
                    <?php healthCardInput($CI = &get_instance()); ?>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success text-light">Submit</button>
            </div>
            </div>
        </div>
    </form>
</div>
<?php section('script') ?>
<script>
    $('#assignCardToPatient').modal({
        backdrop: 'static',
        keyboard: false
    });
</script>
<?php end_section() ?>
<?php } ?>