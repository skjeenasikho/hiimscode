<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Phone Number</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <style>
        body {
            background-color: #f5f6f8;
        }

        #pageLoader {
            position: fixed;
            width: 100%;
            height: 100%;
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            top: 0;
            background: #000;
            opacity: .4;
        }
        .loader {
            font-weight: bold;
            font-family: sans-serif;
            font-size: 30px;
            animation: l1 1s linear infinite alternate;
            color: white;
        }
        .loader:before {
            content:"Processing..."
        }
        @keyframes l1 {to{opacity: 0}}

        .card-header-custom {
            background: linear-gradient(90deg, #0b6c4b, #f3f3f3);
            font-weight: 600;
        }

        .status-badge {
            padding: 2px 10px;
            border-radius: 3px;
            font-size: 13px;
        }

        .status-delivered {
            background-color: #d4edda;
            color: #198754;
        }

        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        .table > :not(caption) > * > * {
            padding: 0.3rem .3rem;
            background-color: var(--bs-table-bg);
            border-bottom-width: 1px;
            box-shadow: inset 0 0 0 9999px var(--bs-table-accent-bg);
        }
        .upload-box, textarea{
            height: 145px;
        }
        .upload-box {
            border: 1px solid #ced4da;
            border-radius: 1px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
            background: #f9f9f9;
        }

        .upload-box input {
            display: none;
        }

        .upload-box span {
            color: #666;
        }

        .upload-box img {
            height: 100%;
            object-fit: cover;
            display: none;
        }
        p{
            margin: 0;
        }
    </style>

</head>
<body>
    <div id="pageLoader">
        <div class="loader"></div>
    </div>
    <div class='container my-4' id="container" style="width: 900px;">
        <?php if($this->session->flashdata('set_error')): ?>
            <div class="alert alert-danger d-flex align-items-center" id="alertMsg" role="alert">
                <div>
                    <?= $this->session->flashdata('set_error') ?>
                </div>
            </div>
        <?php endif; ?>
        <?php if($this->session->flashdata('set_success')): ?>
            <div class="alert alert-success d-flex align-items-center" id="alertMsg" role="alert">
                <div>
                    <?= $this->session->flashdata('set_success') ?>
                </div>
            </div>
        <?php endif; ?>
        <div id='innerHtml'>
            <div class='card'>
                <div class='card-body' id='card-body'>
                <?php if(isset($details)){ ?>
                    <div class="card shadow-sm mb-4">
                        <div class="card-header card-header-custom text-light">
                            Patient Details
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-3 fw-semibold">Name</div>
                                <div class="col-md-9"><?= $details->patient??'NA'; ?></div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-3 fw-semibold">Contact Number</div>
                                <div class="col-md-9">
                                    <span class="badge bg-warning text-dark fs-6"><?= $details->contact_number??'NA'; ?></span>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3 fw-semibold">Patient Type</div>
                                <div class="col-md-9"><?= $details->patient_type??'NA'; ?></div>
                            </div>
                        </div>
                    </div>
                        <?php 
                            if(isset($details->orderHistory) && $details->orderHistory){
                                $orderDetails = json_decode($details->orderHistory); 
                                if($orderDetails){ ?>

                                    <div class="card shadow-sm">
                                        <div class="card-header card-header-custom text-light">
                                            Order Details
                                        </div>
                                        <div class="card-body p-0">
                                            <div class="table-responsive">
                                                <table class="table table-hover align-middle mb-0">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th>UHID</th>
                                                            <th>Order ID</th>
                                                            <th>Contact</th>
                                                            <th>Price</th>
                                                            <th>Status</th>
                                                            <th>Created Date</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach($orderDetails as $key => $value){ ?>
                                                                <tr>
                                                                    <td><?= $value->uhid ?></td>
                                                                    <td><?= $value->order_id ?></td>
                                                                    <td><?= $value->contact_no ?></td>
                                                                    <td><?= $value->order_price ?></td>
                                                                    <td><?= ($value->delivery_status == 'delivered')?
                                                                                "<span class='status-badge status-delivered'>Delivered</span>":
                                                                                "<span class='status-badge status-pending'>{$value->delivery_status}</span>"  ?></td>
                                                                    <td><?= $value->created_at ?></td>
                                                                </tr>
                                                        <?php } ?>
                                                    </tbody>
                                                </table>
                                            </div>

                                            <!-- Bottom Form -->


                                        </div>
                                    </div>
                            <?php } ?>
                        <?php } ?>

                    <div class="updatePhoneContainer">
                        <div class="p-3 border-top bg-light">
                            <form id="updatePhone" action='<?= base_url('arogya/phoneNumberChangeProcess') ?>' method="POST" enctype="multipart/form-data" >
                                <input type='hidden' value="<?= $details->uhid ?>" name='uhid' />
                                <div class="row g-2 align-items-center">
                                    <div class="col-md-6">
                                        <div>
                                            <label>Reason<span class='text-danger'>*</span></label>
                                            <textarea class='form-control' name="reason" placeholder="Reason to Change Contact Number"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <label>Current Contact No.</label>
                                                <div style="display: flex;">
                                                    <div style="width: 30%;">
                                                        <select id="countryCode" class="form-control" required="" style="border-right: none;
                                                            border-radius: 0;" disabled>
                                                            <option value="ind">IND</option>
                                                            <option value="other">Other</option>
                                                        </select>
                                                    </div>
                                                    <input class="form-control " name="old" readonly value="<?= $details->contact_number ?>" style="border-left: none;
                                                            border-radius: 0;" />
                                                </div>
                                            </div>
                                            <div class="col-md-12 text-center" style="padding: 17px;">
                                                ⇄
                                            </div>
                                            <div class="col-md-12">
                                                <label>New Contact No.</label>
                                                <div style="display: flex;">
                                                    <div style="width: 30%;">
                                                        <select id="countryCode" class="form-control" required="" style="border-right: none;
                                                            border-radius: 0;">
                                                            <option value="ind">IND</option>
                                                            <option value="other">Other</option>
                                                        </select>
                                                    </div>
                                                    <input class="form-control " name="new" value="" style="border-left: none;
                                                            border-radius: 0;" oninput="onlyNumber(this)" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12 text-end">
                                        <button class='btn btn-success' type='submit' style="border-radius: 0; padding: 5px; margin: 0;">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php } ?>
                </div>
            </div>
        </div>
    </div>    


    
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
<script>
    function onlyNumber(event, maxNumber = 10){
        let val = event.value.replace(/[^0-9]/g, '');
        return event.value = event.value.replace(/[^0-9]/g, '').slice(0, maxNumber);
    }

    document.addEventListener("DOMContentLoaded", function () {
        let alertMsg = document.querySelector('#alertMsg');
        if (alertMsg && alertMsg.classList.contains('alert-success')) {
            setTimeout(function () {
                alertMsg.remove();
                window.close();
            }, 5000);
        }
    });

    let updatePhone = document.querySelector('#updatePhone');
    if(updatePhone){
        updatePhone.addEventListener('submit', function(e) {
            document.querySelector('#pageLoader').style.display = 'flex';
        });
    }



</script>

</html>