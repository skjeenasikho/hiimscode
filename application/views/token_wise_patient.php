<?php /*
<style>
    .container-fluid {
        width: 100%;
        padding-right: 0px;
        padding-left: 0px;
        margin-right: auto;
        margin-left: auto;
    }

    .row {
        display: -ms-flexbox;
        display: flex;
        -ms-flex-wrap: wrap;
        flex-wrap: wrap;
        margin-right: -5px;
        margin-left: -5px;
    }

    table,
    th,
    td {
        border: 2px solid black;
        font-size: 15px;
    }

    .cst-m {
        color: black;
        font-size: 25px;
        font-weight: 700;
        vertical-align: middle;
        font-family: serif;
        color: #fff;
        background: linear-gradient(357deg, #740009, #C0504D);

    }

    td.text-center.cst-c {
        color: black;
        font-weight: 700;
        background-color: #d4f2fc;

    }

    td.text-center.cst-n {
        color: black;
        font-weight: 700;
        font-size: 11px;
        background-color: #e8f5cb;

    }

    .cst-del {
        background-color: #ffe89c;
        color: black;
        font-weight: 600;

    }

    .table {
        width: 100%;
        color: #6c757d;
        box-shadow: 0 5px 3px gray;
    }

    .table th {
        padding: 10px;
        vertical-align: top;
        border-top: 1px solid #e3eaef;
        font-size: 18px;
        line-height: 19px;
        font-weight: 700;
        text-align: left;
    }

    .table td {
        padding: 5px;
        vertical-align: top;
        font-size: 15px;
        line-height: 18px;
        font-weight: 800;
        color: #333;
        text-align: left;
        background-color: #fffbf6;
    }

    td.text-center.cst-n {
        color: black;
        font-weight: 700;
        font-size: 9px;
        background-color: #e8f5cb;
    }

    .token_row {
        border-bottom: 1px solid #e3eaef;
        padding: 7px 5px;
    }

    .token_row_odd {
        border-bottom: 1px solid #e3eaef;
        padding: 7px 5px;
        background: #F2DDDC;
    }

    .pdl {
        padding-left: 28px;
    }
</style>
<?php
$loginUserbranchId = $this->session->userdata('login_branch');
$loginUserId = $this->session->userdata('id');
$getUserData = $this->CI->Dashboard_model->getAllUserIdForGraph($loginUserId);
if ($loginUser['login_branch'] == 0) {
    $loginUser['login_branch'] = $branch_id;
}
$UserGroupID = $this->session->userdata('group_id');
if ($UserGroupID == 1 || $UserGroupID == 17) {
?>
    <div class="row card-box-main w-75 mb-3 mt-2">
        <div class="col-sm-6 col-md-6 col-xl-3">
            <?php echo form_open_multipart('homecontroller/show_token_wise_opd_patient/', array("class" => "form-horizontal")); ?>
            <?php
            $this->CI->load->model('Branch_model');
            $dataArrBracnh = $this->CI->Branch_model->get_all_branch();
            ?>
            <select name="branch_id" id="search_branch_id" class="form-control">
                <option value="">--Select Branch--</option>
                <?php
                for ($i = 0; $i < count($dataArrBracnh); $i++) {  ?>
                    <option value="<?= $dataArrBracnh[$i]['id'] ?>" <?php if ($branch_id == $dataArrBracnh[$i]['id']) {
                                                                        echo "selected";
                                                                    } ?>><?= $dataArrBracnh[$i]['name'] ?></option>
                <?php } ?>
            </select>
            <?php echo form_close(); ?>
        </div>
        <div class="col-sm-6 col-md-6 col-xl-6 d-flex">
            <!-- <h4 class=" ml-auto mr-auto">Today IPD / Daycare Patients</h4> -->
        </div>
    </div>
    <?php if (empty($branch_id)) { ?>
        <div class="alert alert-warning text-center" style="font-weight: bold; font-size: 14px;">
            Please select a branch to view patient data.
        </div>
    <?php return;
    } ?>
<?php } ?>
<?php
$perRow = 22;
$totalToken = count($get_token);
$totalColumn = ceil($totalToken / $perRow);
?>
<table class="table table-bordered" id="myTable">
    <thead>
        <tr>
            <?php for ($head = 1; $head <= $totalColumn; $head++) { ?>
                <th class="cst-m">
                    <div class="row">
                        <div class="col-md-1 text-center">Token</div>
                        <div class="col-md-4 pdl">Patient</div>
                        <div class="col-md-3">Doctor</div>
                        <div class="col-md-2">OPD</div>
                        <div class="col-md-2">Waiting</div>
                    </div>
                </th>
            <?php } ?>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>
                <?php
                $i = 1;
                foreach ($get_token as $c) {
                    $waitingTime = $i * 20;
                    date_default_timezone_set("Asia/Kolkata");
                    $currentDateTime = date('Y-m-d H:i:s');
                    $addingFiveMinutes = strtotime($currentDateTime . " + $waitingTime minutes");
                    $getDateTime = date("F d, Y H:i:s", $addingFiveMinutes);
                    $opdRoom = $this->CI->Dashboard_model->get_doctor_selected_opd($c['branch_id'], $c['doctor_id']);
                ?>
                    <div class="row <?php if ($i % 2 == 0) {
                                        echo 'token_row_odd';
                                    } else {
                                        echo 'token_row';
                                    } ?>">
                        <div class="col-md-1 text-center"><?= $c['token']; ?></div>
                        <div class="col-md-4 pdl"><?= $c['patient']; ?></div>
                        <div class="col-md-3"><?= $c['name']; ?></div>
                        <div class="col-md-2"><?= $opdRoom['opd_room_no'] ? $opdRoom['opd_room_no'] : '----'; ?></div>
                        <div class="col-md-2"><span id="time-counter_<?php echo $i; ?>" class="text-center text-black"></div>
                    </div>
                    <?php if ($i == $perRow) {
                        echo '</td><td>';
                        $i = 0;
                    } ?>
                    <script>
                        var countDownDate_<?php echo $i; ?> = new Date("<?php echo $getDateTime; ?>").getTime();
                        var x_<?php echo $i; ?> = setInterval(function() {
                            var now_<?php echo $i; ?> = new Date().getTime();
                            var distance_<?php echo $i; ?> = countDownDate_<?php echo $i; ?> - now_<?php echo $i; ?>;
                            var hours_<?php echo $i; ?> = Math.floor((distance_<?php echo $i; ?> % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                            var minutes_<?php echo $i; ?> = Math.floor((distance_<?php echo $i; ?> % (1000 * 60 * 60)) / (1000 * 60));
                            var seconds_<?php echo $i; ?> = Math.floor((distance_<?php echo $i; ?> % (1000 * 60)) / 1000);
                            document.getElementById("time-counter_<?php echo $i; ?>").innerHTML = hours_<?php echo $i; ?> + ":" +
                                minutes_<?php echo $i; ?> + ":" + seconds_<?php echo $i; ?>;
                            if (distance_<?php echo $i; ?> < 0) {
                                clearInterval(x_<?php echo $i; ?>);
                                document.getElementById("time-counter_<?php echo $i; ?>").innerHTML = "WAIT";
                            }
                        }, 1000);
                    </script>
                <?php $i++;
                } ?>
            </td>
        </tr>
    </tbody>
</table>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.0/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.min.js"></script>

<script type="text/javascript">
    
// setInterval( function () {
//     $.get("<?php // echo base_url('homecontroller/ajax_token_wise_opd_patient'); ?>", function (data) {
//         var result = JSON.parse(data);
//          $('#myTable tbody').html('');
//         var rowIndex = 1;
//         $.each(result, function (i, item) {
//             $('#myTable tbody <tr><td>').append('<div class="row"><div class="col-md-3 text-center">' +item.token + '</div><div class="col-md-3">' + item.patient + '</div><div class="col-md-3">' + item.name + '</div><div class="col-md-3"><img src="https://dev.hiims.in/hiimsdev/public/loderss.gif" style="width: 100px;height: 20px;"></div>');
//             rowIndex++;
//         });
//     });

// }, 120000);

    setInterval(function() {
        // reload the page
        location.reload();
    }, 200000); // 3600000 milliseconds = 1 hour
</script>
<script>
    $('#search_branch_id').change(function() {
        $(this).closest('form').submit();
    });
</script>
*/ ?>


<?php #12-05-2026 (Start) 
?>
<style>
    .container-fluid {
        width: 100%;
        padding-right: 0px;
        padding-left: 0px;
        margin-right: auto;
        margin-left: auto;
    }
    .row {
        display: -ms-flexbox;
        display: flex;
        -ms-flex-wrap: wrap;
        flex-wrap: wrap;
        margin-right: -5px;
        margin-left: -5px;
    }
    table,
    th,
    td {
        border: 1px solid #ccc;
        border-collapse: collapse;
    }

    .doctor-queue {
        display: grid;
        gap: 2px;
        align-items: start;
    }

    /* 1 doctor */
    .doctor-queue.one-column {
        grid-template-columns: 1fr;
    }

    /* 2 doctors */
    .doctor-queue.two-column {
        grid-template-columns: repeat(2, 1fr);
    }

    /* 3 or more */
    .doctor-queue.three-column {
        grid-template-columns: repeat(3, 1fr);
    }

    .doctor-name {
        color: #fff;
        background: linear-gradient(357deg, #740009, #C0504D);
    }

    th,
    td {
        text-align: center;
        padding: 10px;
        color: black;
    }

    .blink {
        animation: blink-animation 1s infinite;
    }

    @keyframes blink-animation {
        0% {
            background: #ffcc00;
        }

        50% {
            background: #fff;
        }

        100% {
            background: #ffcc00;
        }
    }

    .serving-row {
        background: #d4edda;
        font-weight: bold;
    }
    
    .serving-row th {
        color: #155724 !important;
    }
</style>

<?php
# for Admins
$UserGroupID = $this->session->userdata('group_id');
if ($UserGroupID == 1 || $UserGroupID == 17) { ?>
    <div class="row card-box-main w-75 mb-3 mt-2">
        <div class="col-sm-6 col-md-6 col-xl-3">
            <?php echo form_open_multipart('homecontroller/show_token_wise_opd_patient/', array("class" => "form-horizontal")); ?>
            <?php
            $this->CI->load->model('Branch_model');
            $dataArrBracnh = $this->CI->Branch_model->get_all_branch();
            ?>
            <select name="branch_id" id="search_branch_id" class="form-control">
                <option value="">--Select Branch--</option>
                <?php
                for ($i = 0; $i < count($dataArrBracnh); $i++) {  ?>
                    <option value="<?= $dataArrBracnh[$i]['id'] ?>" <?php if ($branch_id == $dataArrBracnh[$i]['id']) {
                                                                        echo "selected";
                                                                    } ?>><?= $dataArrBracnh[$i]['name'] ?></option>
                <?php } ?>
            </select>
            <?php echo form_close(); ?>
        </div>
        <div class="col-sm-6 col-md-6 col-xl-6 d-flex">
        </div>
    </div>
    <?php if (empty($branch_id)) { ?>
        <div class="alert alert-warning text-center w-100" style="font-weight: bold; font-size: 14px;">
            Please select a branch to view patient data.
        </div>
    <?php return;
    } 
}

    $doctorQueues = [];

    foreach ($get_token as $token) {

        $doctorId = $token['doctor_id'];

        $doctorQueues[$doctorId][] = $token;
    }

    $doctorCount = count($doctorQueues);

    $gridClass = '';

    if ($doctorCount <= 1) {
        $gridClass = 'one-column';
    } elseif ($doctorCount == 2) {
        $gridClass = 'two-column';
    } else {
        $gridClass = 'three-column';
    }

    // pre($doctorQueues);
?>

<div class='doctor-queue <?= $gridClass ?>'>
    <?php
    $serving_ids = [];
    
    foreach ($doctorQueues as $doctorId => $patients) {

        echo "<table>
            <tr>
                <th colspan='3' class='doctor-name'>{$patients[0]['name']} " . (($patients[0]['opd_room_no'] ?? '') ? '( ' . $patients[0]['opd_room_no'] . ' )' : '') . "</th>
            </tr>
            <tr>
                <th>Token</th>
                <th>Patient</th>
                <th>Waiting Time</th>
            </tr>";

        $position = 1;

        foreach ($patients as $patient) {
            // Stop after 10 patients
            if ($position > 10) break;

            $isServing = ($position == 1);
            $isNext    = ($position == 2);

            $waitingMinutes = ($position - 1) * 20;

            if ($isServing) {
                $serving_ids[] = $patient['app_id'];
                echo "<tr class='serving-row'>
                        <th colspan='3'>
                            NOW SERVING: {$patient['token']} - {$patient['patient']}
                        </th>
                    </tr>";
            } else {
                echo "<tr class='" . ($isNext ? 'blink' : '') . "'>
                            <td>{$patient['token']}</td>
                            <td>{$patient['patient']}</td>
                            <td><span class='countdown'>{$waitingMinutes}:00</span> minutes</td>
                        </tr>";
            }

            $position++;
        }

        echo "</table>";
    }

    ?>
</div>

<script>
    document.querySelectorAll('.countdown').forEach(function(el) {

        var timeParts = el.innerText.split(':');

        // Get total minutes
        var minutes = parseInt(timeParts[0]);

        // Convert to seconds
        let totalSeconds = minutes * 60;

        // Start from previous second
        totalSeconds--;

        let timer = setInterval(function() {

            // Calculate hours, minutes, seconds
            let hours = Math.floor(totalSeconds / 3600);

            let mins = Math.floor((totalSeconds % 3600) / 60);

            let secs = totalSeconds % 60;

            // Add leading zero
            mins = mins < 10 ? '0' + mins : mins;
            secs = secs < 10 ? '0' + secs : secs;

            // Display format
            let displayTime = '';

            if (hours > 0) {
                displayTime = hours + ':' + mins + ':' + secs;
            } else {
                displayTime = mins + ':' + secs;
            }

            el.innerHTML = displayTime;

            totalSeconds--;

            // Stop timer
            if (totalSeconds < 0) {
                clearInterval(timer);
                el.innerHTML = 'WAIT';
            }

        }, 1000);

    });
</script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.0/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.min.js"></script>

<script>
    $('#search_branch_id').change(function() {
        $(this).closest('form').submit();
    });

    setInterval(function() {
        // reload the page
        location.reload();
    }, 200000);

    function check_appointment_status() {
        $.ajax({
            url: "<?php echo base_url('homecontroller/check_appointment_status'); ?>",
            method: "POST",
            dataType: "json",
            data: {
                serving_ids: <?php echo json_encode($serving_ids); ?>
            },
            success: function(response) {
                if (response === true) {
                    location.reload();
                }
            }
        });
    }

    setInterval(check_appointment_status, 30000); // Check every 30 seconds
</script>


<?php #12-05-2026 (End) ?>