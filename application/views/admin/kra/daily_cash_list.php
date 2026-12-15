<style>
    table.dataTable th {
        border-right: 1px solid #e3eaef;
        border-left: 1px solid #e3eaef;
    }

    table.dataTable td {
        border-right: 1px solid #e3eaef;
        border-left: 1px solid #e3eaef;
        text-align: center;
        height: 25px;
    }

    table.dataTable td.child {
        text-align: justify;
    }

    table.dataTable {
        border-collapse: separate;
        empty-cells: hide;
    }

    .SerachDatatableFilter span {
        position: absolute;
        right: 0;
        z-index: 2;
        top: 0px;
        padding: 7px;
        background: transparent;
        color: black;
        cursor: pointer;

    }

    .SerachDatatableFilter input:focus {
        border: 1px solid #dbdbdb;
    }

    .SerachDatatableFilter input {
        padding-right: 28px;
        padding-left: 5px;

    }

    .form-group.has-search.position-relative.SerachDatatableFilter {
        margin-bottom: 2px;
    }

    #opdDatatable_filter {
        display: none !important;
    }

    .table thead th {
        vertical-align: top !important;
    }

    .img-modal {
        display: none;
        position: fixed;
        inset: 0;
        background: rgb(74 74 74 / 95%);
        /* full dark overlay */
        z-index: 99999;
        justify-content: center;
        align-items: center;
    }

    .img-modal img {
        max-width: 90%;
        max-height: 95%;
        object-fit: contain;
    }

    /* close button top-right */
    .close-btn {
        position: absolute;
        top: 15px;
        right: 25px;
        font-size: 35px;
        color: #fff;
        cursor: pointer;
        font-weight: bold;
        z-index: 100000;
    }
</style>
<?php
$branch_login = (!getBranch());
?>

<div class="row">
    <div class="col-md-12">
        <h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_', ' ', 'Daily Cash Deposit'); ?></h5>
    </div>

    <div class="col-md-12">
        <div class='pt-4 pb-4'>
            <div class="row">

                <div class="col-md-4">
                    <label>Search</label>
                    <input type="text" id="daily_cash_list_globalSearch" class="form-control" placeholder="Search <?php if ($branch_login) { echo "branch,";} ?> collection, bank, slip...">
                </div>

                <div class="col-md-4">
                    <div class="selectBranch">
                        <label>Date</label>
                        <input type="text" id="daily_cash_list_filterDate" class="form-control" />
                    </div>
                </div>

                <div class="col-md-4 d-flex align-items-end">
                    <button class="btn btn-success text-light" id="daily_cash_list_resetFilters">Reset <i class="fa fa-refresh"></i></button>
                    <?php /* <button class="btn btn-success text-light" id="daily_cash_list_export">Export <i class="fa fa-file-excel-o"></i></button> */ ?>
                    <a class="btn btn-info text-light" href="<?= base_url('admin/kra/daily_cash') ?>">Add <i class="fa fa-plus"></i></a>
                </div>

            </div>
        </div>
    </div>
</div>



<!--End of Action//-->
<div style="clear:both;"></div>

<table id="daily_cash_listDatatable" class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>#</th>
            <?php if ($branch_login) { ?>
                <th>Branch</th>
            <?php } ?>
            <th>Added By</th>
            <th>Collected Cash</th>
            <th>Deposited Cash</th>
            <th>Bank Name</th>
            <th>Deposit Date & Time</th>
            <th>Delay Reason</th>
            <th>Created At</th>
            <th>Deposit Slip</th>
        </tr>
    </thead>
    <tbody></tbody>
</table>

<div style="clear:both;"></div>

<div id="imageModal" class="img-modal">
    <span class="close-btn">&times;</span>

    <img id="modalImage" src="" alt="Preview">
</div>

<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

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

            $('#daily_cash_list_filterDate').val(
                start.format('MMMM D, YYYY') +
                ' - ' +
                end.format('MMMM D, YYYY')
            );

            // reload only after datatable initialized
            if (table) {
                table.ajax.reload();
            }
        }

        $('#daily_cash_list_filterDate').daterangepicker({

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

        table = $('#daily_cash_listDatatable').DataTable({

            processing: true,
            serverSide: true,
            ordering: false,
            searching: false,
            lengthChange: false,

            ajax: {

                url: "<?= base_url('admin/kra/daily_cash_listDatatable') ?>",

                type: "GET",

                data: function(d) {

                    d.date =
                        $('#daily_cash_list_filterDate').val();

                    d.search_text =
                        $('#daily_cash_list_globalSearch').val();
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
        $('#daily_cash_list_globalSearch').on('keyup', function () {

            let val = $(this).val().trim();

            if ((val.length === 0) || (val.length >= 3)) {
                table.ajax.reload();
            }

        });

        // reset
        $('#daily_cash_list_resetFilters').click(function() {

            $('#daily_cash_list_globalSearch').val('');

            start = moment();
            end = moment();

            cb(start, end);
        });

        $('#daily_cash_list_export').click(function() {

            let date = $('#daily_cash_list_filterDate').val();

            let search_text = $('#daily_cash_list_globalSearch').val();

            let url =
                "<?= base_url('admin/kra/daily_cash_export') ?>?" +
                $.param({
                    date: date,
                    search_text: search_text
                });

            window.location.href = url;
        });

    });

    $(document).on('click', '.view_image', function() {
        let url = $(this).data('url');

        $('#modalImage')
            .off('error')
            .on('error', function () {
                $(this).attr(
                    'src',
                    '<?= base_url('public/uploads/no_image.jpg') ?>'
                );
            })
            .attr('src', url);

        $('#imageModal')
            .css('display', 'flex') // important for centering
            .hide()
            .fadeIn();
    });

    // close button
    $(document).on('click', '.close-btn', function() {
        $('#imageModal').fadeOut();
    });

    // close on outside click
    $(document).on('click', '#imageModal', function(e) {
        if (e.target.id === 'imageModal') {
            $(this).fadeOut();
        }
    });
</script>