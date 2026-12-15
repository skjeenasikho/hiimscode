<?php 
    $chandanButtonGroup = [3, 4, 5, 7, 8, 13, 16, 25];
    if((chandanLabClientId() && in_array(_allSession('group_id'), $chandanButtonGroup) ) || !getBranch() ){ ?>
        <a href='<?= base_url("diagnosticServices/addReport/{$c['id']}?active=". segment(2) ."&back=").backUrl() ?>' class="btn btn-secondary mr-1">Lab Test <i class="fa fa-flask" aria-hidden="true"></i></a>
<?php } ?>

