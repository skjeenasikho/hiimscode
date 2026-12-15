<style>
    .patient-summary-page {
        background: #f5f7fa;
        padding: 20px;
    }

    .summary-card {
        border: 0;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        margin-bottom: 20px;
    }

    .summary-card .card-header {
        background: #fff;
        border-bottom: 1px solid #eee;
        padding: 15px 20px;
    }

    .patient-header {
        display: flex;
        align-items: center;
    }

    .patient-name {
        font-size: 22px;
        font-weight: 600;
        margin-bottom: 4px;
        text-transform: capitalize;
    }

    .patient-meta {
        color: #6c757d;
        font-size: 14px;
    }

    .summary-stat {
        padding: 15px;
        border-radius: 7px;
        background: #f8f9fa;
        height: 100%;
    }

    .summary-stat .label {
        color: #6c757d;
        font-size: 13px;
    }

    .summary-stat .value {
        font-size: 20px;
        font-weight: 600;
        margin-top: 5px;
        color: #000;
    }

    /* Visit */
    .visit-card {
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        margin-bottom: 15px;
        overflow: hidden;
        background: #fff;
    }

    .visit-header {
        padding: 15px 20px;
        cursor: pointer;
        background: #fff;
    }

    .visit-header:hover {
        background: #fafafa;
    }

    .visit-title {
        font-weight: 600;
        font-size: 16px;
        color: #000;
    }

    .visit-date {
        color: #6c757d;
        font-size: 13px;
    }

    .visit-body {
        border-top: 1px solid #eee;
        padding: 20px;
        background: #fafbfc;
    }

    .section-title {
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 12px;
        color: #343a40;
    }

    .info-box {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 6px;
        padding: 12px;
        height: 100%;
    }

    .info-label {
        font-size: 12px;
        color: #6c757d;
        margin-bottom: 3px;
    }

    .info-value {
        font-size: 14px;
        font-weight: 500;
        color: #000;
    }

    .table td,
    .table th {
        vertical-align: middle;
        font-size: 13px;
    }

    .table thead th {
        background: #f8f9fa;
        border-top: 0;
    }

    .badge-opd {
        background: #e7f1ff;
        color: #007bff;
    }

    .badge-ipd {
        background: #e8f7ee;
        color: #198754;
    }

    .badge-daycare {
        background: #fff4df;
        color: #d68910;
    }

    .badge-success-light {
        background: #e8f7ee;
        color: #198754;
    }

    .badge-danger-light {
        background: #fdeaea;
        color: #dc3545;
    }

    .timeline {
        position: relative;
    }

    .timeline-item {
        position: relative;
        padding-left: 30px;
        margin-bottom: 20px;
    }

    .timeline-item:before {
        content: '';
        position: absolute;
        left: 7px;
        top: 20px;
        bottom: -20px;
        width: 2px;
        background: #dee2e6;
    }

    .timeline-item:last-child:before {
        display: none;
    }

    .timeline-dot {
        position: absolute;
        left: 0;
        top: 5px;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background: #007bff;
        border: 3px solid #dceeff;
    }

    .sticky-summary {
        position: sticky;
        top: 15px;
    }
</style>


<div class="patient-summary-page">

    <!-- ================= PATIENT HEADER ================= -->
    <div class="card summary-card">

        <div class="card-body">

            <div class="row align-items-center">

                <div class="col-md-5">

                    <div class="patient-header">

                        <div>
                            <div class="patient-name text-dark">
                                <?= $regData['name'] ?>
                            </div>

                            <div class="patient-meta">
                                UHID: <strong><?= $regData['uhid'] ?></strong>
                                <!-- &nbsp; | &nbsp;
                                Patient ID: <strong>10235</strong> -->
                            </div>

                            <div class="patient-meta">
                                <?= $regData['gender'] ?> | <?= $regData['age'] ?> Years | <?= $regData['contact_number'] ?>
                            </div>
                        </div>

                    </div>

                </div>

                <div class="col-md-7">

                    <div class="row">

                        <div class="col-md-3">
                            <div class="summary-stat">
                                <div class="label">OPD Visits</div>
                                <div class="value"><?= count($opdListing) ?></div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="summary-stat">
                                <div class="label">IPD Admissions</div>
                                <div class="value"><?= count($ipdListing) ?></div>
                            </div>
                        </div>

                        <?php if (!empty($amount['wallet_amount'])): ?>
                            <div class="col-md-3">
                                <div class="summary-stat">
                                    <div class="label">Wallet</div>
                                    <div class="value"><?= $amount['wallet_amount']['remaining_amount'] ?></div>
                                </div>
                            </div>
                        <?php endif;
                        if (!empty($amount['health_points'])):
                        ?>
                            <div class="col-md-3">
                                <div class="summary-stat">
                                    <div class="label">Health Points</div>
                                    <div class="value"><?= $amount['health_points']['coins'] ?></div>
                                </div>
                            </div>
                        <?php endif; ?>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- ================= REGISTRATION ================= -->
    <div class="card summary-card">

        <div class="card-header">
            <strong class="text-dark">
                <i class="fa fa-id-card mr-2"></i>
                Registration Details
            </strong>
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-3">
                    <div class="info-box">
                        <div class="info-label">Registration Date</div>
                        <div class="info-value"><?= date('d M Y h:i A', strtotime($regData['registration_date'])) ?></div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="info-box">
                        <div class="info-label">Branch Name</div>
                        <div class="info-value"><?= $regData['branch_name'] ?></div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="info-box">
                        <div class="info-label">Father / Husband Name</div>
                        <div class="info-value"><?= $regData['parent_name'] ?></div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="info-box">
                        <div class="info-label">Blood Group</div>
                        <div class="info-value"><?= $regData['blood_group'] ?: 'N/A' ?></div>
                    </div>
                </div>

            </div>

            <div class="row mt-3">

                <div class="col-md-9">
                    <div class="info-box">
                        <div class="info-label">Address</div>
                        <div class="info-value">
                            <?= $regData['address'] ?>, <?= $regData['area'] ?>, <?= $regData['tehsil'] ?>, <?= $regData['city'] ?>, <?= $regData['pin_code'] ?>, <?= $regData['state'] ?>, <?= $regData['country'] ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="info-box">
                        <div class="info-label">Marital Status</div>
                        <div class="info-value">
                            <?= $regData['marital_status'] ?: 'N/A' ?>
                        </div>
                    </div>
                </div>

            </div>

            <div class="row mt-3">

                <div class="col-md-3">
                    <div class="info-box">
                        <div class="info-label">Occupation</div>
                        <div class="info-value">
                            <?= $regData['occupation'] ?: 'N/A' ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="info-box">
                        <div class="info-label">Height</div>
                        <div class="info-value">
                            <?= $regData['height'] ?: 'N/A' ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="info-box">
                        <div class="info-label">Weight</div>
                        <div class="info-value">
                            <?= $regData['weight'] ?: 'N/A' ?>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="info-box">
                        <div class="info-label">Allergies</div>
                        <div class="info-value">
                            <?= $regData['allergies'] ?: 'N/A' ?>
                        </div>
                    </div>
                </div>

            </div>

            <div class="row mt-3">

                <div class="col-md-3">
                    <div class="info-box">
                        <div class="info-label">Surgeries</div>
                        <div class="info-value">
                            <?= $regData['surgeries'] ?: 'N/A' ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="info-box">
                        <div class="info-label">Diet Type</div>
                        <div class="info-value">
                            <?= $regData['diet_type'] ?: 'N/A' ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="info-box">
                        <div class="info-label">Patient Type</div>
                        <div class="info-value">
                            <?= $regData['patient_type'] ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="info-box">
                        <div class="info-label">Patient Sub-type</div>
                        <div class="info-value">
                            <?= $regData['patient_sub_type'] ?: 'N/A' ?>
                        </div>
                    </div>
                </div>

            </div>

            <div class="row mt-3">

                <div class="col-md-3">
                    <div class="info-box">
                        <div class="info-label">WhatsApp Number</div>
                        <div class="info-value">
                            <?= $regData['whatsapp_no'] ?: 'N/A' ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="info-box">
                        <div class="info-label">Email Address</div>
                        <div class="info-value">
                            <?= $regData['email_address'] ?: 'N/A' ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="info-box">
                        <div class="info-label">Aadhar Card No.</div>
                        <div class="info-value">
                            <?= $regData['aadhar_card_no'] ?: 'N/A' ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="info-box">
                        <div class="info-label">Status</div>
                        <div class="info-value">
                            <span class="badge badge-<?= ($regData['status'] == 'active') ? 'success' : 'danger' ?>-light">
                                <?= $regData['status'] ?>
                            </span>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>


    <!-- ================= OPD VISITS ================= -->
    <div class="card summary-card">

        <div class="card-header d-flex justify-content-between align-items-center">

            <strong class="text-dark">
                <i class="fa fa-stethoscope mr-2"></i>
                OPD Visits
            </strong>

            <span class="badge badge-opd">
                <?= count($opdListing) ?> Visits
            </span>

        </div>

        <div class="card-body">

            <div id="opdVisits">

                <?php foreach($opdListing as $key => $opd): ?>

                <!-- ========== OPD VISIT <?= $key + 1 ?> ========== -->
                <div class="visit-card">

                    <div class="visit-header"
                        data-toggle="collapse"
                        data-target="#opdVisit<?= $key + 1 ?>">

                        <div class="row align-items-center">

                            <div class="col-md-4">

                                <span class="badge badge-opd mr-2">
                                    OPD
                                </span>

                                <span class="visit-title">
                                    OPD Visit #<?= $opd['id'] ?>
                                </span>

                            </div>

                            <div class="col-md-3 visit-date">
                                <?= date('d M Y', strtotime($opd['appointment_date'])) ?> | <?= date('H:i A', strtotime($opd['appointment_time'])) ?>
                            </div>

                            <div class="col-md-3">
                                Doctor: <strong class="text-dark"><?= $opd['doctor_name'] ?></strong>
                            </div>

                            <div class="col-md-2 text-right">

                                <span class="badge badge-<?= ($opd['status'] == 'active') ? 'success' : 'danger' ?>-light">
                                    <?= $opd['status'] ?>
                                </span>

                            </div>

                        </div>

                    </div>


                    <div id="opdVisit<?= $key + 1 ?>"
                        class="collapse">

                        <div class="visit-body">


                            <!-- Visit Information -->

                            <div class="section-title">
                                Visit Details
                            </div>

                            <div class="row mb-4">

                                <div class="col-md-3">
                                    <div class="info-box">
                                        <div class="info-label">
                                            Branch
                                        </div>
                                        <div class="info-value">
                                            <?= $opd['branch_name'] ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="info-box">
                                        <div class="info-label">
                                            Doctor Fee
                                        </div>
                                        <div class="info-value">
                                            <?= $opd['doctor_fee'] ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="info-box">
                                        <div class="info-label">
                                            Patient Panel
                                        </div>
                                        <div class="info-value">
                                            <?= $opd['patient_panel'] ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="info-box">
                                        <div class="info-label">
                                            Diagnosis
                                        </div>
                                        <div class="info-value">
                                            <?= $opd['diagnosis'] ?>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="row mb-4">

                                <div class="col-md-3">
                                    <div class="info-box">
                                        <div class="info-label">
                                            Blood Pressure
                                        </div>
                                        <div class="info-value">
                                            <?= $opd['blood_pressure'] ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="info-box">
                                        <div class="info-label">
                                            Sugar Level
                                        </div>
                                        <div class="info-value">
                                            <?= $opd['sugar_level'] ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="info-box">
                                        <div class="info-label">
                                            Temprature
                                        </div>
                                        <div class="info-value">
                                            <?= $opd['temperature'] ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="info-box">
                                        <div class="info-label">
                                            Prebooking
                                        </div>
                                        <div class="info-value">
                                            <?= $opd['pre_booking'] ?>
                                        </div>
                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <?php endforeach; ?>

            </div>

        </div>

    </div>


    <!-- ================= IPD VISITS ================= -->
    <div class="card summary-card">

        <div class="card-header d-flex justify-content-between align-items-center">

            <strong class="text-dark">
                <i class="fa fa-bed mr-2"></i>
                IPD Admissions
            </strong>

            <span class="badge badge-ipd">
                <?= count($ipdListing) ?> Admissions
            </span>

        </div>


        <div class="card-body">

            <?php foreach($ipdListing as $key => $ipd): ?>

            <!-- IPD VISIT <?= $key + 1 ?> -->

            <div class="visit-card">

                <div class="visit-header"
                    data-toggle="collapse"
                    data-target="#ipdVisit<?= $key + 1 ?>">

                    <div class="row align-items-center">

                        <div class="col-md-4">

                            <span class="badge badge-ipd mr-2">
                                IPD
                            </span>

                            <span class="visit-title">
                                Admission #<?= $ipd['id'] ?>
                            </span>

                        </div>

                        <div class="col-md-3 visit-date">
                            <?= date('d M Y', strtotime($ipd['start_date'])) ?> - <?= date('d M Y', strtotime($ipd['end_date'])) ?>
                        </div>

                        <div class="col-md-3">
                            Doctor: <strong>Dr. Rajesh Sharma</strong>
                        </div>

                        <div class="col-md-2 text-right">

                            <span class="badge badge-success-light">
                                Discharged
                            </span>

                        </div>

                    </div>

                </div>


                <div id="ipdVisit<?= $key + 1 ?>"
                    class="collapse show">

                    <div class="visit-body">


                        <!-- Admission -->

                        <div class="section-title">
                            Admission Details
                        </div>

                        <div class="row mb-4">

                            <div class="col-md-2">
                                <div class="info-box">
                                    <div class="info-label">
                                        Building
                                    </div>
                                    <div class="info-value">
                                        Main Block
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="info-box">
                                    <div class="info-label">
                                        Floor
                                    </div>
                                    <div class="info-value">
                                        2nd Floor
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="info-box">
                                    <div class="info-label">
                                        Room
                                    </div>
                                    <div class="info-value">
                                        Room 204
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="info-box">
                                    <div class="info-label">
                                        Bed
                                    </div>
                                    <div class="info-value">
                                        Bed 12
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="info-box">
                                    <div class="info-label">
                                        Admission
                                    </div>
                                    <div class="info-value">
                                        01 Jun 2026
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="info-box">
                                    <div class="info-label">
                                        Discharge
                                    </div>
                                    <div class="info-value">
                                        10 Jun 2026
                                    </div>
                                </div>
                            </div>

                        </div>


                        <!-- IPD Package -->

                        <div class="section-title">
                            Package Details
                        </div>

                        <div class="info-box mb-4">

                            <div class="row">

                                <div class="col-md-3">
                                    <div class="info-label">
                                        Package
                                    </div>
                                    <div class="info-value">
                                        Premium IPD Package
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="info-label">
                                        Duration
                                    </div>
                                    <div class="info-value">
                                        10 Days
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="info-label">
                                        Package Price
                                    </div>
                                    <div class="info-value">
                                        £1,500
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="info-label">
                                        Doctor
                                    </div>
                                    <div class="info-value">
                                        Dr. Rajesh Sharma
                                    </div>
                                </div>

                            </div>

                        </div>


                        <!-- IPD Orders -->

                        <div class="section-title">
                            Orders & Services
                        </div>

                        <div class="table-responsive">

                            <table class="table table-bordered table-sm">

                                <thead>

                                    <tr>
                                        <th>Date</th>
                                        <th>Type</th>
                                        <th>Service / Product</th>
                                        <th>Doctor</th>
                                        <th>Qty</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                    </tr>

                                </thead>

                                <tbody>

                                    <tr>

                                        <td>
                                            01 Jun 2026
                                        </td>

                                        <td>
                                            Consultation
                                        </td>

                                        <td>
                                            IPD Consultation
                                        </td>

                                        <td>
                                            Dr. Rajesh Sharma
                                        </td>

                                        <td>
                                            1
                                        </td>

                                        <td>
                                            £100
                                        </td>

                                        <td>
                                            <span class="badge badge-success">
                                                Completed
                                            </span>
                                        </td>

                                    </tr>

                                    <tr>

                                        <td>
                                            02 Jun 2026
                                        </td>

                                        <td>
                                            Service
                                        </td>

                                        <td>
                                            Physiotherapy
                                        </td>

                                        <td>
                                            -
                                        </td>

                                        <td>
                                            2
                                        </td>

                                        <td>
                                            £100
                                        </td>

                                        <td>
                                            <span class="badge badge-success">
                                                Completed
                                            </span>
                                        </td>

                                    </tr>

                                    <tr>

                                        <td>
                                            03 Jun 2026
                                        </td>

                                        <td>
                                            Medicine
                                        </td>

                                        <td>
                                            Antibiotic
                                        </td>

                                        <td>
                                            -
                                        </td>

                                        <td>
                                            10
                                        </td>

                                        <td>
                                            £150
                                        </td>

                                        <td>
                                            <span class="badge badge-success">
                                                Dispensed
                                            </span>
                                        </td>

                                    </tr>

                                </tbody>

                            </table>

                        </div>


                        <!-- IPD Daily Summary -->

                        <div class="section-title mt-4">
                            Day-wise IPD Summary
                        </div>

                        <div class="table-responsive">

                            <table class="table table-bordered table-sm">

                                <thead>

                                    <tr>
                                        <th>Day</th>
                                        <th>Date</th>
                                        <th>Room Rent</th>
                                        <th>Doctor Consultancy</th>
                                        <th>Therapy</th>
                                        <th>Total</th>
                                    </tr>

                                </thead>

                                <tbody>

                                    <tr>
                                        <td>Day 1</td>
                                        <td>01 Jun 2026</td>
                                        <td>£100</td>
                                        <td>£50</td>
                                        <td>£25</td>
                                        <td><strong>£175</strong></td>
                                    </tr>

                                    <tr>
                                        <td>Day 2</td>
                                        <td>02 Jun 2026</td>
                                        <td>£100</td>
                                        <td>£50</td>
                                        <td>£25</td>
                                        <td><strong>£175</strong></td>
                                    </tr>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

            </div>

            <?php endforeach; ?>

            <!-- IPD VISIT 2 -->

            <div class="visit-card">

                <div class="visit-header"
                    data-toggle="collapse"
                    data-target="#ipdVisit2">

                    <div class="row align-items-center">

                        <div class="col-md-4">

                            <span class="badge badge-ipd mr-2">
                                IPD
                            </span>

                            <span class="visit-title">
                                Admission #IPD-5002
                            </span>

                        </div>

                        <div class="col-md-3 visit-date">
                            15 Jan 2026 - 20 Jan 2026
                        </div>

                        <div class="col-md-3">
                            Doctor: <strong>Dr. Amit Kumar</strong>
                        </div>

                        <div class="col-md-2 text-right">

                            <span class="badge badge-success-light">
                                Discharged
                            </span>

                        </div>

                    </div>

                </div>


                <div id="ipdVisit2"
                    class="collapse">

                    <div class="visit-body">

                        <div class="section-title">
                            Admission Details
                        </div>

                        <div class="row">

                            <div class="col-md-3">
                                <div class="info-box">
                                    <div class="info-label">
                                        Room
                                    </div>
                                    <div class="info-value">
                                        Room 102
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="info-box">
                                    <div class="info-label">
                                        Bed
                                    </div>
                                    <div class="info-value">
                                        Bed 4
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="info-box">
                                    <div class="info-label">
                                        Admission
                                    </div>
                                    <div class="info-value">
                                        15 Jan 2026
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="info-box">
                                    <div class="info-label">
                                        Discharge
                                    </div>
                                    <div class="info-value">
                                        20 Jan 2026
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

            </div>


        </div>

    </div>


    <!-- ================= DAYCARE ================= -->
    <div class="card summary-card">

        <div class="card-header">
            <strong class="text-dark">
                <i class="fa fa-calendar mr-2"></i>
                Daycare Visits
            </strong>
        </div>

        <div class="card-body">

            <div class="visit-card">

                <div class="visit-header"
                    data-toggle="collapse"
                    data-target="#daycareVisit1">

                    <div class="row">

                        <div class="col-md-4">
                            <span class="badge badge-daycare">
                                Daycare
                            </span>

                            <strong class="ml-2">
                                Panchkarma Session #DC-1001
                            </strong>
                        </div>

                        <div class="col-md-3">
                            18 Jun 2026
                        </div>

                        <div class="col-md-3">
                            Package: Panchkarma
                        </div>

                        <div class="col-md-2 text-right">
                            <span class="badge badge-success">
                                Completed
                            </span>
                        </div>

                    </div>

                </div>

                <div id="daycareVisit1"
                    class="collapse">

                    <div class="visit-body">

                        <div class="section-title">
                            Package Details
                        </div>

                        <div class="row mb-4">

                            <div class="col-md-4">
                                <div class="info-box">
                                    <div class="info-label">
                                        Package
                                    </div>
                                    <div class="info-value">
                                        Panchkarma Detox Package
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="info-box">
                                    <div class="info-label">
                                        Duration
                                    </div>
                                    <div class="info-value">
                                        7 Days
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="info-box">
                                    <div class="info-label">
                                        Amount
                                    </div>
                                    <div class="info-value">
                                        £700
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="section-title">
                            Panchkarma Services
                        </div>

                        <table class="table table-bordered">

                            <thead>
                                <tr>
                                    <th>Service</th>
                                    <th>Date</th>
                                    <th>Therapist</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>

                                <tr>
                                    <td>Abhyanga</td>
                                    <td>18 Jun 2026</td>
                                    <td>Therapist 1</td>
                                    <td>
                                        <span class="badge badge-success">
                                            Completed
                                        </span>
                                    </td>
                                </tr>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- ================= ORDERS HISTORY ================= -->
    <div class="card summary-card">

        <div class="card-header">

            <strong class="text-dark">
                <i class="fa fa-shopping-cart mr-2"></i>
                Orders History
            </strong>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered">

                    <thead>

                        <tr>
                            <th>Date</th>
                            <th>Visit</th>
                            <th>Type</th>
                            <th>Service / Product</th>
                            <th>Qty</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>

                    </thead>

                    <tbody>

                        <tr>
                            <td>20 Jun 2026</td>
                            <td>OPD-1001</td>
                            <td>Medicine</td>
                            <td>Paracetamol 500mg</td>
                            <td>10</td>
                            <td>£20</td>
                            <td>
                                <span class="badge badge-success">
                                    Dispensed
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <td>03 Jun 2026</td>
                            <td>IPD-5001</td>
                            <td>Service</td>
                            <td>Physiotherapy</td>
                            <td>2</td>
                            <td>£100</td>
                            <td>
                                <span class="badge badge-success">
                                    Completed
                                </span>
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    <!-- ================= WALLET ================= -->
    <div class="card summary-card">

        <div class="card-header">

            <strong>
                <i class="fa fa-wallet mr-2"></i>
                Wallet History
            </strong>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered">

                    <thead>

                        <tr>
                            <th>Date</th>
                            <th>Transaction</th>
                            <th>Reference</th>
                            <th>Credit</th>
                            <th>Debit</th>
                            <th>Balance</th>
                        </tr>

                    </thead>

                    <tbody>

                        <tr>

                            <td>
                                20 Jun 2026
                            </td>

                            <td>
                                Wallet Recharge
                            </td>

                            <td>
                                TXN123456
                            </td>

                            <td class="text-success">
                                +£500
                            </td>

                            <td>
                                -
                            </td>

                            <td>
                                £750
                            </td>

                        </tr>

                        <tr>

                            <td>
                                20 Jun 2026
                            </td>

                            <td>
                                OPD Payment
                            </td>

                            <td>
                                OPD-1001
                            </td>

                            <td>
                                -
                            </td>

                            <td class="text-danger">
                                -£50
                            </td>

                            <td>
                                £700
                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    <!-- ================= HEALTH POINTS ================= -->
    <div class="card summary-card">

        <div class="card-header">

            <strong class="text-dark">
                <i class="fa fa-star mr-2"></i>
                Health Points History
            </strong>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered">

                    <thead>

                        <tr>
                            <th>Date</th>
                            <th>Description</th>
                            <th>Reference</th>
                            <th>Credit</th>
                            <th>Debit</th>
                            <th>Balance</th>
                        </tr>

                    </thead>

                    <tbody>

                        <tr>

                            <td>
                                20 Jun 2026
                            </td>

                            <td>
                                OPD Consultation
                            </td>

                            <td>
                                OPD-1001
                            </td>

                            <td class="text-success">
                                +100
                            </td>

                            <td>
                                -
                            </td>

                            <td>
                                1,250
                            </td>

                        </tr>

                        <tr>

                            <td>
                                15 Jun 2026
                            </td>

                            <td>
                                Redeemed for Service
                            </td>

                            <td>
                                SRV-1001
                            </td>

                            <td>
                                -
                            </td>

                            <td class="text-danger">
                                -50
                            </td>

                            <td>
                                1,150
                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    <!-- ================= LAB HISTORY ================= -->
    <div class="card summary-card">

        <div class="card-header">

            <strong>
                <i class="fa fa-flask mr-2"></i>
                Laboratory History
            </strong>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered">

                    <thead>

                        <tr>
                            <th>Date</th>
                            <th>Visit</th>
                            <th>Test</th>
                            <th>Doctor</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Report</th>
                        </tr>

                    </thead>

                    <tbody>

                        <tr>

                            <td>
                                20 Jun 2026
                            </td>

                            <td>
                                OPD-1001
                            </td>

                            <td>
                                Complete Blood Count
                            </td>

                            <td>
                                Dr. Amit Kumar
                            </td>

                            <td>
                                £30
                            </td>

                            <td>
                                <span class="badge badge-success">
                                    Completed
                                </span>
                            </td>

                            <td>
                                <button class="btn btn-sm btn-outline-primary">
                                    View Report
                                </button>
                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>