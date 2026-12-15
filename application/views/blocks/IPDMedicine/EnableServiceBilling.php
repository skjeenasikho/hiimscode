<?php 
    if(isset($hideButton) && $hideButton ){ ?>
        <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
        <div class="modal-dialog" role="document" id="enableServiceBilling">
            <div class="modal-content">
                <form action="<?= base_url('admin/patient/enableServiceBilling') ?>" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Enable Service Billing</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Billing Date</label>
                            <input type="text" class="form-control" name="billingDate" value="" />
                            <input type='hidden' name='ipdPatientId' value="<?= $GET['id'] ?>"
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary text-light" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary text-light">Save</button>
                    </div>
                </form>
            </div>
        </div>
        <script type="text/javascript" src="https://cdn.jsdelivr.net/jquery/latest/jquery.min.js"></script>
        <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
        <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
        <script>
            $(function() {
                $('input[name="billingDate"]').daterangepicker({
                    singleDatePicker: true,
                    showDropdowns: true,
                    minYear: 2025,
                    maxYear: parseInt(moment().format('YYYY'), 10),
                    maxDate: moment(),
                }, function(start, end, label) {
                });
            });
        </script>
    <?php }else{ 
        if($c['type'] == 'ipd'){
            if(in_array(_allSession('id'), [1094, 509])){ ?>
                <button class='btn btn-info text-light customPopup' data-id="<?= $c['id'] ?>" data-url="admin/patient/enableServiceBilling">Enable Service Billing</button> 
        <?php }
         } 
    }

