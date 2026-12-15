<!DOCTYPE html>
<html lang="en">
    <?php 
        include_once APPPATH . 'views/layouts/team/partical/head.php'; 
        include_once APPPATH . "views/team/dailer/style.php";
    ?>
    <body>
        <div class="containers p-2">
            <input type="hidden" id="desposition" value="<?= htmlspecialchars(json_encode(DISPOSITION), ENT_QUOTES, 'UTF-8') ?>" >
                <div class="row">
                    <div class="col-md-9">
                        <?php include_once APPPATH . "views/team/dailer/createDesposition.php" ?>
                    </div>
                    <div class="col-md-3">
                        <?php include_once APPPATH . "views/team/dailer/frame.php" ?>
                    </div>
                </div>
                <div class="" id="kansoftPreOrder"></div>
                <div class="row">
                    <div class="col-md-9">
                        <ul class="nav nav-pills" id="pills-tab" role="tablist" style="display: inline-flex; margin: 0; padding: 0; background: #fff; box-shadow: rgba(0, 0, 0, 0.05) 0px 0px 0px 1px, rgb(209, 213, 219) 0px 0px 0px 1px inset;">
                            <li class="nav-item">
                                <a class="nav-link " style="border-radius: 0px; border-left: 1px solid rgb(209, 213, 219);" id="pills-kansofthistory-tab" data-toggle="pill" href="#pills-kansofthistory" role="tab" aria-controls="pills-kansofthistory" aria-selected="true">KanSoft History</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" style="border-radius: 0px; border-left: 1px solid rgb(209, 213, 219);" id="pills-profile-tab" data-toggle="pill" onclick="followupDatatable()" href="#pills-myFollowup" role="tab" aria-controls="pills-profile" aria-selected="false">My Follow Up</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" style="border-radius: 0px; border-left: 1px solid rgb(209, 213, 219);" id="pills-contact-tab" data-toggle="pill" href="#pills-prebooklist" role="tab" aria-controls="pills-contact" aria-selected="false">Hospital Bookings</a>
                            </li>
                        </ul>
                        <div class="tab-content" id="pills-tabContent" style="padding: 0px;">
                            <div class="tab-pane fade" id="pills-kansofthistory" role="tabpanel" aria-labelledby="ppills-kansofthistory-tab"> 
                                <div class="card" style="padding: 8px 15px 0px 15px;"><?= tableSkalton(7, 7) ?></div>
                            </div>
                            <div class="tab-pane fade show active" id="pills-myFollowup" role="tabpanel" aria-labelledby="pills-profile-tab">
                                <div class="card">
                                    <div class="card-body">
                                        <?php include_once APPPATH . "views/team/dailer/myFollowup.php" ?>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="pills-prebooklist" role="tabpanel" aria-labelledby="pills-contact-tab">
                                <div class="card">
                                    <div class="card-body">
                                        <?php include_once APPPATH . "views/team/dailer/prebooklist.php" ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <ul class="nav nav-pills" id="pills-tab" role="tablist" style="display: inline-flex; margin: 0; padding: 0; background: #fff; box-shadow: rgba(0, 0, 0, 0.05) 0px 0px 0px 1px, rgb(209, 213, 219) 0px 0px 0px 1px inset;">
                            <li class="nav-item">
                                <a class="nav-link active" style="border-radius: 0px; border-left: 1px solid rgb(209, 213, 219);" id="pills-history" data-toggle="pill" href="#pills-patientlist" role="tab" aria-controls="pills-home" aria-selected="true">Today Call Logs</a>
                            </li>
                        </ul>
                        <div class="tab-content" id="pills-tabContent" style="padding: 0px;">
                            <div class="tab-pane fade show active" id="pills-patientlist" role="tabpanel" aria-labelledby="pills-history-tab"> 
                                <div class="card">
                                    <div class="card-body" id="callLogs" style="max-height: 60vh; padding: 9px 0px; overflow-y: auto;">
                                        <ul class="call-history-ul">
                                            <?php  
                                                if (isset($callHistroy) && !empty($callHistroy) ) { 
                                                    foreach($callHistroy as $value){ 
                                                        $response = isJson($value->response);
                                                        ?>
                                            <li>
                                                <div class="callerImg mr-2">
                                                    <img src="<?= base_url('team/FollowLeads/callListIcon') ?>" style="width: 30px" />
                                                </div>
                                                <div class="callDetail">
                                                    <div class="callerName">
                                                        New caller
                                                    </div>
                                                    <span class='text-primary callerNumber' data-id='<?= base64_encode($value->to_call) ?>'><?= $value->to_call ?> </span>
                                                </div>
                                                <div class="callDuration" >
                                                    <div class="numbers"><span><?= $response['duration']??'00:00:00' ?></span></div>
                                                </div>
                                                <div class="telephoneImg mr-2 returnCallByAgant cursor-pointer" phone="">
                                                    <div class="callDialericon text-center cursor-pointer returnCallByAgant cursor-pointer" phone="<?= base64_encode($value->to_call) ?>">
                                                        <img src="<?= base_url('team/FollowLeads/telephoneIcon') ?>" style="width: 20px" />
                                                    </div>
                                                </div>
                                            </li>
                                            <?php } 
                                                }else{ ?>
                                                <li id="notFoundLi">
                                                    <div class="callerImg mr-2">
                                                        <img src="<?= base_url('team/FollowLeads/callListIcon') ?>" style="width: 30px" />
                                                    </div>
                                                    <div class="callDetail">
                                                        <div class="callerName">
                                                            No Record Found
                                                        </div>
                                                    </div>
                                                </li>
                                                
                                            <?php } ?>
                                        </ul>
                                    </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                
            </div>
        </div>
        <?php 
            include_once APPPATH . 'views/layouts/team/partical/script.php'; 
            include_once APPPATH . "views/team/dailer/script.php";
            include_once APPPATH . "views/team/dailer/datatable.php";
        ?>
</body>
</html>