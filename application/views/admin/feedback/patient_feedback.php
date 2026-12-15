<?php
$branch_login = (!getBranch());
?>
<style>
    .starColor{
        color: #f9b054;
    }
</style>
<div class="card shadow">
    <div class="card-header d-flex justify-content-between">
        <h5 class="mb-0"><?= ucfirst($slug) ?> Feedback</h5>
        <div class="row col-md-9">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" id="feedback_globalSearch" style="max-width: 500px;" placeholder="Search UHID, Patient Name, Requester Name">
            </div>
            <div class="col-md-4">
                <input type="text" id="feedback_filterDate" class="form-control" />
            </div>
            <div class="text-right">
                <a href="#" id="feedback_export" class="btn btn-success">Export</a>
                <a href="#" id="feedback_consolidate_export" class="btn btn-success">Consolidate Export</a>
            </div>
        </div>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped dt-responsive" id="feedbackDatatable">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <?php if ($branch_login) { ?>
                        <th scope="col">Branch</th>
                    <?php } ?>
                    <th scope="col">Overall Rating</th>
                    <th scope="col">Patient Name</th>
                    <th scope="col">Patient UHID</th>
                    <th scope="col">Question</th>
                    <th scope="col">Answer</th>
                    <th scope="col">Channel</th>
                    <th scope="col">Comment</th>
                    <th scope="col">Created Date</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>
</div>

<script>
    $(document).ready(function() {
        let table;
        let start = moment();
        let end = moment();

        function cb(start, end) {

            let days = end.diff(start, 'days');

            if (days > 31) {
                alert('Maximum date range allowed is 31 days');
                return;
            }

            $('#feedback_filterDate').val(
                start.format('MMMM D, YYYY') +
                ' - ' +
                end.format('MMMM D, YYYY')
            );

            // reload only after datatable initialized
            if (table) {
                table.ajax.reload();
            }
        }

        $('#feedback_filterDate').daterangepicker({

            autoUpdateInput: false,

            locale: {
                format: 'MMMM D, YYYY'
            },

            startDate: start,
            endDate: end,

            maxSpan: {
                days: 31
            },

            ranges: {
                'Today': [moment(), moment()],
                'Yesterday': [
                    moment().subtract(1, 'days'),
                    moment().subtract(1, 'days')
                ],
                'Last 7 Days': [
                    moment().subtract(6, 'days'),
                    moment()
                ],
                'Last 30 Days': [
                    moment().subtract(29, 'days'),
                    moment()
                ],
                'This Month': [
                    moment().startOf('month'),
                    moment().endOf('month')
                ],
                'Last Month': [
                    moment().subtract(1, 'month').startOf('month'),
                    moment().subtract(1, 'month').endOf('month')
                ]
            }

        }, cb);

        // default value set
        cb(start, end);

        table = $('#feedbackDatatable').DataTable({

            processing: true,
            serverSide: true,
            ordering: false,
            searching: false,
            lengthChange: false,

            ajax: {

                url: "<?= base_url('admin/Feedback/patient_feedback') ?>",

                type: "GET",

                data: function(d) {

                    d.date =
                        $('#feedback_filterDate').val();

                    d.search_text =
                        $('#feedback_globalSearch').val();

                    d.slug =
                        "<?= $slug ?>";
                }
            },

            columns: [{
                    data: 0
                },
                {
                    data: 1
                },
                {
                    data: 2
                },
                {
                    data: 3
                },
                {
                    data: 4
                },
                {
                    data: 5
                },
                {
                    data: 6
                },
                {
                    data: 7
                },
                {
                    data: 8
                }
                <?php if ($branch_login) { ?>,
                    {
                        data: 9
                    }
                <?php } ?>
            ]
        });

        // search
        $('#feedback_globalSearch').on('keyup', function() {

            let val = $(this).val().trim();

            if ((val.length === 0) || (val.length >= 3)) {
                table.ajax.reload();
            }
        });
    });
</script>

<script>
$(document).on('click', '#feedback_export', function(e) {
    e.preventDefault();

    const params = $.param({
        slug: <?= json_encode($slug) ?>,
        search_text: $('#feedback_globalSearch').val().trim(),
        date: $('#feedback_filterDate').val().trim()
    });

    window.location.href =
        <?= json_encode(site_url('admin/Feedback/export_patient_feedback')) ?>
        + '?' + params;
});
$(document).on('click', '#feedback_consolidate_export', function(e) {
    e.preventDefault();

    const $btn = $(this);

    if ($btn.data('loading')) {
        return;
    }

    const originalHtml = $btn.html();

    $btn.data('loading', true)
        .addClass('disabled')
        .attr('aria-disabled', 'true')
        .html('<i class="fa fa-spinner fa-spin"></i> Generating...');

    $.ajax({
        url: <?= json_encode(site_url('admin/Feedback/feedback_consolidate_report')) ?>,
        type: 'GET',
        dataType: 'json',
        data: {
            slug: <?= json_encode($slug) ?>,
            date: $('#feedback_filterDate').val().trim()
        },

        success: function(response) {

            if (response.status && response.filename) {

                $btn.html(
                    '<i class="fa fa-download"></i> Downloading...'
                );

                // Use secured CI3 controller instead of public file URL
                const downloadUrl =
                    <?= json_encode(site_url('admin/Feedback/download_feedback_report')) ?> +
                    '?file=' + encodeURIComponent(response.filename);

                const link = document.createElement('a');

                link.href = downloadUrl;
                link.style.display = 'none';

                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);

            } else {
                alert(response.message || 'Unable to generate report.');
            }
        },

        error: function(xhr) {
            const message =
                (xhr.responseJSON && xhr.responseJSON.message) ||
                'Something went wrong while generating report.';

            alert(message);
        },

        complete: function() {
            $btn.data('loading', false)
                .removeClass('disabled')
                .removeAttr('aria-disabled')
                .html(originalHtml);
        }
    });
});
</script>