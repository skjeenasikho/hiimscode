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
        <table class="table table-striped table-bordered dt-responsive nowrap" id="dischargeFeedbackTable" style='margin-top: -1px !important;'>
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
                    <th>Question</th>
                    <th>Answer</th>
                    <th>Overall Rating</th>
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
                            <td><?php 
                                    for($star = 1; $star < 6; $star++){
                                        if($value['overallRating'] >= $star){
                                            echo '<i class="fa fa-star starColor" aria-hidden="true"></i>';
                                        }else{
                                            echo '<i class="fa fa-star" aria-hidden="true"></i>';
                                        }
                                    }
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
<script>
    $('#branchSelection').select2();
    $('#branchSelection').on('select2:select', function (e) {
        let url = new URL(window.location.href);
        let branchId = $(this).val(); 
        url.searchParams.set("branch_id", branchId);
        window.location.href = url.toString();
    });
</script>