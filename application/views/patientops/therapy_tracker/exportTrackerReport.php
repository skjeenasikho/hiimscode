<div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">Export Therapy Tracker Report</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <form action='<?= base_url('patientops/tracker/exportTrackerReport') ?>' method='POST'>
            <div class="modal-body">
                
                <?php if(isset($allBranch)){ ?>
                        <div class='form-group'>
                            <label>Report Type</label>
                            <select class='form-control' name='report_type'> 
                                <option value='Month_wise_Report'>Month wise Report</option>
                                <option value='Day_wise_Report'>Day wise Report</option>
                            </select>
                        </div>
                        <div class='form-group'>
                            <label>Branch</label>
                            <select class='form-control globalSelect2' name='branch_id'>
                                <option value=''>All</option>
                                <?php 
                                    foreach($allBranch as $key => $value){
                                        echo "<option value='{$value['id']}'>{$value['name']}</option>";
                                    }
                                ?>
                            </select>
                        </div>
                <?php }else{
                    $branchId = getBranch();
                    echo "<input type='hidden' name='branch_id' value='{$branchId}' />";
                } ?>
                <div class='form-group'>
                    <div class="selectBranch w-100">
                        <label class='m-0'>Date</label>
                        <input name="dates" class="form-control w-100 ml-0" />
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary text-light">Generate</button>
                <button type="button" class="btn btn-secondary text-light" data-dismiss="modal">Close</button>
            </div>
        </form>
    </div>

    <script>
        $('.globalSelect2').select2();
        (function () {
            const format = 'MMMM D, YYYY';
            const limitDate = moment('<?= html_escape($limitDate) ?>', 'YYYY-MM-DD', true);
            const today = moment().endOf('day');
            const dateInput = $('#bootstrapPopup input[name="dates"]');

            if (!limitDate.isValid()) {
                console.error('Invalid therapy tracker limit date.');
                return;
            }

            dateInput.daterangepicker({
                autoUpdateInput: false,
                minDate: moment('02-11-2026', 'DD-MM-YYYY'),
                maxSpan: {
                    months: 3
                },
                startDate: today,
                endDate: today,
                locale: {
                    format: format
                }
            }, function (start, end) {
                dateInput.val(start.format(format) + ' - ' + end.format(format));
            });

            dateInput.val(today.format(format) + ' - ' + today.format(format));
        })();
    </script>

</div>