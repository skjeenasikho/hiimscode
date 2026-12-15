<style>
    .child .dtr-details li{
        display: flex;
        border-bottom: 1px solid #c8c8c8 !important;
    }

    .child .dtr-details{
        width: 100%;
    }

    .child .dtr-details li span.dtr-title{
        min-width : 120px !important;
    }

    .child{
        padding-bottom: 35px;
    }
    .starColor{
        color: #f9b054;
    }

</style>
<div class='row mb-4'>
    <div class="selectBranch col-md-6">
        <div class='d-flex'>
            <div class='w-100'>
                <label class='mr-3'>Date</label>
                <input name="dates" class="form-control" />
            </div>
            <div class='w-100 ml-5'>
                <?php if(!getBranch()){ ?>
                <label class='mr-3'>Branch</label>
                <select class='form-control' id='branchSelection'>
                    <option value=''>All</option>
                    <?php 
                        if($branch){
                            foreach($branch as $value){
                                $selected = ($_GET['branch_id'] == $value['id'] )?'selected':'';
                                echo "<option {$selected} value='{$value['id']}'>{$value['name']}</option>";
                            }
                        }
                    ?>
                </select>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<div class='row'>
    <div class='col-md-12'>
        <table class="table table-striped table-bordered dt-responsive nowrap" id="therapyFeedbackTable" style='margin-top: -1px !important;'>
            <thead>
                <tr>
                    <th>#</th>
                    <?php 
                        if(!getBranch()){
                            echo '<th>Branch</th>';
                        }
                    ?>
                    <th>Rating</th>
                    <th>Patient Name</th>
                    <th>UHID</th>
                    <th>Therapy</th>
                    <th>Therapist</th>	
                    <th>Therapy Date</th>
                    <th>Question</th>
                    <th>Answer</th>
                    <th>Channal</th>
                    <th>Comment</th>
                    <th>Created Date</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    $i=1;
                    foreach($feedback as $key => $value){  ?>
                        <tr>
                            <td><?= $i ?></td>
                            <td><?= $value['branchName'] ?></td>
                            <td><?php 
                                    for($star = 1; $star < 6; $star++){
                                        if($value['rating'] >= $star){
                                            echo '<i class="fa fa-star starColor" aria-hidden="true"></i>';
                                        }else{
                                            echo '<i class="fa fa-star" aria-hidden="true"></i>';
                                        }
                                    }
                                ?>
                            </td>
                            <td><?= $value['patientName'] ?></td>
                            <td><?= $value['uhid'] ?></td>
                            <td><?= $value['therapy'] ?></td>
                            <td><?= $value['therapistName']??'N/A' ?></td>
                            <td><?= $value['therapy_date'] ?></td>
                            <td><?= $value['question'] ?></td>
                            <td><?php 
                                    $answer = json_decode($value['answer']);
                                    echo "<ul>";
                                        foreach($answer as $ansKey => $ansVal){
                                            $ansKey = str_replace(['_', 'and', 'slash'], [' ', '&', '/'], $ansKey);
                                            $ansVal = ucfirst($ansVal);
                                            echo "<li>{$ansKey} : {$ansVal}</li>";
                                        }
                                    echo "</ul>";

                                     
                                ?>
                            </td>
                            <td><?= ($value['channel'])?'Whatsapp': 'SMS'; ?></td>
                            <td><?= $value['comment']??'N/A' ?></td>
                            <td><?= date('Y-m-d', strtotime($value['created_at'])); ?></td>
                        </tr>
                <?php
                    $i++;
                    }
                ?> 
            </tbody>
            </table>
    </div>
</div>
<?php section('script') ?>
<script>
    var limitDays = 3;
    var start = moment().subtract(limitDays, 'days');
    var end = moment();
    var Url = new URL(window.location.href);
    var dateParam = Url.searchParams.get("date");

    if (dateParam) {
        var dates = dateParam.split("__");
        if (dates.length === 2) {
            start = moment(dates[0], "YYYY-MM-DD");
            end   = moment(dates[1], "YYYY-MM-DD");
        }
    }
    $('input[name="dates"]').daterangepicker({
        autoUpdateInput: false,
        locale: {
            format: 'MMMM D, YYYY'
        },
        startDate: start,
        endDate: end,
        ranges: {
            'Today': [moment(), moment()],
            'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
            'Last 7 Days': [moment().subtract(6, 'days'), moment()],
            'Last 30 Days': [moment().subtract(29, 'days'), moment()],
            'This Month': [moment().startOf('month'), moment().endOf('month')],
            'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        }
    }, cb);
    
    cb(start, end);
    
    
    function cb(start, end) {
        $('input[name="dates"]').val(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
    }
    $('input[name="dates"]').on('apply.daterangepicker', function(ev, picker) {
        let startDate = picker.startDate.format('YYYY-MM-DD');
        let endDate   = picker.endDate.format('YYYY-MM-DD');
        window.location.href = `${Url.origin}${Url.pathname}?date=${startDate}__${endDate}`
    });
    var dateExport = "";
    if(dateParam){
        dateExport = Url.search;
    }

    if($('#therapyFeedbackTable').length){
		$('#therapyFeedbackTable').DataTable({
			searching: true,  
			ordering: false,
			lengthChange: false  ,
			responsive: true,
			initComplete: function () {
				$("#therapyFeedbackTable_filter").closest('.row').find('div:eq(0)').prepend(
					`<a style='font-size: 0.88em; margin-right:10px;' 
						href='<?= base_url('/') ?>admin/feedback/therapyFeedbackExport${dateExport}' 
						id='therapyExport' 
						class='btn btn-success'>
						Export
					</a>
                    <a style='font-size: 0.88em; margin-right:10px;' 
						href='<?= base_url('/') ?>admin/feedback/therapiestRatingReport${dateExport}' 
						id='therapiestExport' 
						class='btn btn-success'>
						Therapiest Rating Report
					</a>`
				);
			}   
		});
	}

    $('#branchSelection').select2();
    $('#branchSelection').on('select2:select', function (e) {
        let url = new URL(window.location.href);
        let branchId = $(this).val(); 
        url.searchParams.set("branch_id", branchId);
        window.location.href = url.toString();
    });
</script>
<?php end_section() ?>