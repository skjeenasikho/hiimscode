<!--Data display of appointment with id-->
<?php
// print('<pre>');
// print_r($registration);
// print('</pre>');
// echo "<br><hr><br>";
// print('<pre>');
// print_r($patient);
// print('</pre>');
?>
<div class="row mb-1">
    <div class="col-md-6">
        <h5 class="font-20 "><?php echo str_replace('_', ' ', 'Consultation History'); ?></h5>
    </div>
    <div class="col-md-6">
        <a href="<?php echo site_url('doctor/vopd'); ?>" class="btn btn-success float-right"><i class="arrow_left"></i> Back</a>
    </div>
    <!--Data display of appointment with id-->
</div>
<div class="clearfix"></div>
<div class="form-group">
    <div class="row">
        <div class="col-md-12">
            <!-- <h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_', ' ', 'Consultation History'); ?></h5> -->
            <?php
            $count = 1;
            foreach ($patient as $key => $c1) {
              ?>
                <div class="accordion mb-2" id="accordionExample">
                    <div class="cards">
                        <div class="border card-header p-0 w-15" id="headingOne">
                            <button class="btn w-100" type="button" data-toggle="collapse" data-target="#tag<?= $count ?>" aria-expanded="true" aria-controls="tag<?= $count ?>">
                                <?php echo  date("M d, Y", strtotime($key)); ?><span> <i class="fa fa-angle-down"></i></span>
                            </button>
                        </div>
                    </div>
                    <div id="tag<?= $count ?>" class="collapse" aria-labelledby="headingOne" data-parent="#accordionExample">

                        <table class=" table table-striped table-bordered">
                            <thead>
                                <th>Edited By</th>
                                <th>Status</th>
                                <th>Date</th>

                            </thead>
                            <tbody>
                                <?php
                                $timeData = [];
                                foreach (array_reverse($c1) as $c) {

                                    if (isset($timeData[date("H:m", strtotime($c['created_at']))])) {

                                        array_push($timeData[date("H:m", strtotime($c['created_at']))], $c);
                                    } else {

                                        $timeData[date("H:m", strtotime($c['created_at']))] = $c;
                                    }

                                    if(!empty($c['doctor_name'])) {
                                      $userName = $c['doctor_name'];
                                    } else if(empty($c['doctor_name']) && empty($c['name'])) {
                                      $userName = "Patient";
                                    } else {
                                      $userName = $c['name'];
                                    }
                                ?>
                                    <tr>
                                        <td><?php echo $userName ?? 'Doctor' ?></td>
                                        <td><?php echo $c['text'] ?? '' ?></td>
                                        <td><?php echo !empty($c['created_at']) ? date("d-m-Y H:m a", strtotime($c['created_at'])) : ''  ?></td>
                                    </tr>
                                <?php  }  ?>
                            </tbody>

                        </table>
                    </div>
                </div>




            <?php
                $count++;
            } ?>

        </div>

        <!--Patient payment details end here-->
    </div>
</div>
