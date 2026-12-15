<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
    <title>Points Not Credit</title>
  </head>
  <body>
    <div class='container'>
        <?php if($this->session->flashdata('set_success')){ ?>
            <div class="alert alert-success" style="width:30%;" role="alert">
                <?= $this->session->flashdata('set_success') ?>
            </div>
        <?php } ?>
        <div class="d-flex justify-content-between my-3">
            <h5 class="h5">Add Points</h5>
            <div class="calander">
                <div class="form-group">
                    <label>Date</label>
                    <input type="text" class="form-control" name="birthday" value="<?= $_GET['date']??date('Y-m-d') ?>" />
                </div>
            </div>
        </div>
        <table class="table table-sm table-bordered table-striped" style="max-height:300px; overflow-y:auto;" >
            <thead class="sticky-top">
                <tr>
                    <th>Order Id</th>
                    <th>Branch</th>
                    <th>Patient Name</th>
                    <th>Patient UHID</th>
                    <th>Sell Type</th>
                    <th>Order Price</th>
                    <th>Patient Admit</th>
                    <th>Created</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    if(isset($list[0])){
                        foreach($list as $value){ ?>
                            <tr>
                                <td><?= $value->id ?></td>
                                <td><?= $value->branchName ?></td>
                                <td><?= $value->patientName ?></td>
                                <td><?= $value->uhid ?></td>
                                <td><?= $value->sell_type ?></td>
                                <td><?= $value->order_price ?></td>
                                <td><?= $value->patient_type ?></td>
                                <td><?= date('Y-m-d', strtotime($value->created_at)) ?></td>
                                <td><a class='btn btn-success' href="<?= base_url('arogya/autoAddPoints/'. $value->uhid) ?>" >Add</a></td>
                            </tr>    
                <?php
                        }
                    }
                ?>
            </tbody>
        </table>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/jquery/latest/jquery.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <script>
        setTimeout(() => {
            let alert = document.querySelector('.alert');
            if(alert){
                alert.remove();
            }
        }, 3000);
        $(function() {
            $('input[name="birthday"]').daterangepicker({
                singleDatePicker: true,
                showDropdowns: true,
                startDate: "<?= $_GET['date'] ?? date('Y-m-d') ?>",
                locale: {
                    format: 'YYYY-MM-DD'
                },
                minYear: 1901,
                maxYear: parseInt(moment().format('YYYY'),10)
            }, function(start) {

                var selectedDate = start.format('YYYY-MM-DD');

                window.location.href = "<?= base_url('arogya/autoAddPoints?date=') ?>" + selectedDate;

            });
        });
    </script>
  </body>
</html>
