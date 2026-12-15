<style>
@media print {

    body * {
        visibility: hidden;
    }

    .content__inner,
    .content__inner * {
        visibility: visible;
    }

    .content__inner {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        font-size: x-large;
    }

    #print {
        display: none !important;
    }

    .card {
        border: 1px solid #ddd !important;
        page-break-inside: avoid;
    }

    .card-header {
        background: #f8f9fa !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    .badge {
        border: 1px solid #000;
        color: #000 !important;
    }

    .badge-success {
        background-color: #28a745 !important;
        color: #fff !important;
        border: 1px solid #28a745 !important;

        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    .badge-danger {
        background-color: #dc3545 !important;
        color: #fff !important;
        border: 1px solid #dc3545 !important;

        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    .ecaps-page-content {
        margin-left: 0;
        padding-top: 0;
    }

    .row {
        display: flex;
    }

    .col-md-3 {
        -ms-flex: 0 0 50%;
        flex: 0 0 50%;
        max-width: 50%;
    }
}

</style>
<h5 class="font-20 mt-15 mb-3">
    IPD Shift Process Preview
    <a href="<?= base_url('admin/patient/index') ?>" class="btn btn-info float-right"><i class="arrow_left"></i> Back to Listing</a>
</h5>
<!--Form to save data-->

<div class="card">
    <div class="card-body">
        <div class="content">
            <!--content inner-->
            <div class="content__inner">
                <div class="container">
                    <!-- Admission & Consent Details -->
                    <div class="card mb-3">
                        <div class="card-header bg-light">
                            <strong>Admission & Consent Details</strong>
                        </div>

                        <div class="card-body">
                            <div class="row">

                                <div class="col-md-3 mb-3">
                                    <small class="text-muted d-block">Patient Name</small>
                                    <strong><?= $details['patient'] ?></strong>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <small class="text-muted d-block">UHID</small>
                                    <strong><?= $details['uhid'] ?></strong>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <small class="text-muted d-block">Admission Date</small>
                                    <strong><?= date('d M Y', strtotime($details['start_date'])) ?></strong>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <small class="text-muted d-block">Tentative Discharge Date</small>
                                    <strong><?= date('d M Y', strtotime($details['end_date'])) ?></strong>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <small class="text-muted d-block">Package Amount (Per Day)</small>
                                    <strong>
                                        ₹ <?= number_format($details['package_price']) ?>
                                    </strong>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <small class="text-muted d-block">No. of Days Admitted</small>
                                    <strong><?= $details['total_days'] ?> Days</strong>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <small class="text-muted d-block">Total Package Amount</small>
                                    <strong class="text-success">
                                        ₹ <?= number_format($details['package_price'] * $details['total_days']) ?>
                                    </strong>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <small class="text-muted d-block">Department</small>
                                    <strong>IPD</strong>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <small class="text-muted d-block">Attendant Name</small>
                                    <strong><?= $details['attendant_name'] ?></strong>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <small class="text-muted d-block">Attendant Contact</small>
                                    <strong><?= $details['attendant_contact'] ?></strong>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <small class="text-muted d-block">Consent Date & Time</small>
                                    <strong>
                                        <?= !empty($details['consent_datetime'])
                                            ? date('d M Y, h:i A', strtotime($details['consent_datetime']))
                                            : '-' ?>
                                    </strong>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- Wallet & Package Summary -->
                    <div class="card mb-3">
                        <div class="card-header bg-light">
                            <strong>Wallet & Package Summary</strong>
                        </div>

                        <div class="card-body">
                            <div class="row">

                                <div class="col-md-3 mb-3">
                                    <small class="text-muted d-block">Wallet Package</small>
                                    <strong><?= $details['type'] ?></strong>
                                </div>


                                <div class="col-md-3 mb-3">
                                    <small class="text-muted d-block">Wallet Package Amount</small>
                                    <strong>
                                        ₹ <?= $details['amount'] ? number_format($details['amount'], 2) : $details['remaining_amount'] ?>
                                    </strong>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <small class="text-muted d-block">Available Wallet Balance</small>
                                    <strong>
                                        ₹ <?= $details['remaining_amount'] ?>
                                    </strong>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <small class="text-muted d-block">Package Status</small>
                                    <?php if($details['status'] == 1) { 
                                        $class = 'success';
                                        $text = 'Active';
                                    } else { 
                                        $class = 'error';
                                        $text = 'Inactive';
                                    } ?>
                                    <span class="badge badge-<?= $class ?>"><?= $text ?></span>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <!-- print -->
            <div class="container">
                <a href="javascript:;" class="btn btn-info float-right" id="print"><i class="fa fa-file"></i> Print</a>
            </div>
        </div>
    </div>
</div>
<!--End of Form to save data//-->

<script>
    // $('#print').on('click', function () {

    //     let printContents = $('.content__inner').html();
    //     let originalContents = $('body').html();

    //     $('body').html(printContents);

    //     window.print();

    //     $('body').html(originalContents);

    //     location.reload(); // restore JS events/plugins
    // });
    $('#print').on('click', function () {
    window.print();
});
</script>