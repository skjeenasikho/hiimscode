<ul class="right-side-content d-flex align-items-center">
  <?php
    $ci =& get_instance();
    $ci->load->database();
    $ci->load->model('Therapy_model');
    $ci->load->model('Registration_model');

    $groupID = $this->session->userdata['group_id'];
    $branchID = $this->session->userdata['login_branch'];
    // echo "group: ".$groupID." branch: ".$branchID;
    if($groupID == 9) { // group id 9 == Therapist
    $getTherapistNotification = $ci->Therapy_model->get_dashboard_patient_therapy_notification();
    $countTherapistNotification = count($getTherapistNotification); ?>
    <li class="nav-item dropdown">
        <button type="button" class="btn dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="icon_lightbulb_alt" aria-hidden="true"></i> <span class="active-status"></span></button>
        <div class="dropdown-menu dropdown-menu-right">
            <div class="top-notifications-area">
                <div class="notifications-heading">
                    <div class="heading-title">
                        <h6>Notifications</h6>
                    </div>
                    <span><?php echo $countTherapistNotification; ?> New</span>
                </div>

                <div class="notifications-box" id="notificationsBox">
                  <?php
                  if($countTherapistNotification > 0) { ?>
                     <!-- <p class="c-notification-heading">Appointment</p> -->
                     <?php
                      foreach($getTherapistNotification as $therapist){
                        $patientRegID = $therapist['apt_id'] ? $therapist['apt_id'] : $therapist['pt_id'];
                        $patientArr = $ci->Registration_model->get_patient_registration($patientRegID);
                        if($therapist['patient_type']=='opd'){ ?>
                            <a href="<?php echo site_url('admin/appointment/therapy/'.$therapist['patient_id']); ?>" class="dropdown-item"><i class="zmdi zmdi-notifications-active bg-danger"></i><span><?php echo $patientArr['patient']." Added in Service ".$therapist['service_name']; ?></span></a>
                            <?php
                        } else { ?>
                            <a href="<?php echo site_url('admin/patient/therapy/'.$therapist['patient_id']); ?>" class="dropdown-item"><i class="zmdi zmdi-notifications-active bg-danger"></i><span><?php echo $patientArr['patient']." Added in Service ".$therapist['service_name']; ?></span></a>
                            <?php
                        }
                      }
                   }
                   ?>
                 </div>
               </div>
             </div>
        </li>
    <?php
      }
    ?>
    <?php $UserGroupID = $this->session->userdata('group_id'); 
    $pendingCount = $this->session->userdata('pendingDischargeCount');
    ?>

    <?php if ((in_array($UserGroupID, [1, 8, 7, 32]) ||  $userId == '110')  && !empty($pendingCount) && ($pendingCount > 0) && ($UserGroupID != 35)): ?>
    <li class="nav-item dropdown" >
        <button id="small-chat" type="button" class="btn dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> 
            <a class="open-small-chat pulse">
                <i class="zmdi zmdi-comment-more" aria-hidden="true"></i>
            </a> 
            <span class="active-status"></span>
        </button> 
        <div class="dropdown-menu dropdown-menu-right">
            <div class="top-notifications-area">
                <div class="notifications-heading">
                    <div class="heading-title">
                        <h6>Notifications</h6>
                    </div>
                    <span id="pendingCountLabel"><?php echo $pendingCount ?> New</span>
                </div>
                <div class="notifications-box" style="height:150px !important; overflow-y: auto; ">
                    <?php 
                        if( in_array($UserGroupID, [7]) ){
                            //library
                            $this->load->library('CommonQueries');
                            $dischargeNotification = CommonQueries::doctorDischargeNotify(getBranch());
    
                            if($dischargeNotification){
                               foreach($dischargeNotification as $key => $value){
                                    $meta = json_decode($value['meta_value'], true);
                                    $baseUrl = base_url("admin/patient/details/{$value['post_id']}");
                                    echo "<a href='{$baseUrl}' class='dropdown-item' style='font-size: 12px;'>
                                                <span>{$meta['doctor_name']} has approved the discharge of {$value['patient']}.</span>
                                            </a>";
                                }
                            }
                        }
                    ?>

                    <a href="<?php echo base_url('admin/patient/pending_discharge_list'); ?>" class="dropdown-item" style='font-size: 12px;'>
                        <i class="ti-face-smile bg-success"></i>
                        <span>* Pending Discharge Patients : <span id="pendingCountText"><?php echo $pendingCount ?></span></span>
                    </a>
                </div>
            </div>
        </div>
    </li>
    <?php endif; 
        if(in_array($UserGroupID, [2, 35])):
            $pendingCount = $ci->db->select('message')
                ->limit(3)
                ->order_by('id', 'desc')
                ->get_where('discount_notifications', ['user_id' => $userId, 'is_read' => 0])
                ->result_array();
        ?>
    <li class="nav-item dropdown notification-dropdown">
        <button id="small-chat" type="button" class="btn dropdown-toggle notification-toggle"
            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <a class="open-small-chat pulse">
                <i class="zmdi zmdi-comment-more notification-icon" aria-hidden="true"></i>
            </a>

            <span class="active-status"></span>
        </button>

        <div class="dropdown-menu dropdown-menu-right notification-menu">
            <div class="top-notifications-area">

                <div class="notifications-heading">
                    <div class="heading-title">
                        <h6>Notifications</h6>
                    </div>
                </div>

                <div class="notifications-box">

                    <div class="notification-list">

                        <?php if (!empty($pendingCount)): ?>

                            <?php foreach ($pendingCount as $pen): ?>

                                <a
                                    href="<?= base_url('Discount_approval/discountApproveByApprover'); ?>"
                                    class="dropdown-item notification-item"
                                >
                                    <i class="ti-info-alt bg-info"></i>

                                    <span>
                                        <?= $pen['message'] ?>
                                    </span>
                                </a>

                            <?php endforeach; ?>

                            <span
                                class="align-items-center justify-content-center w-100 d-flex py-1 text-info notification-view-all"
                                style="gap: 4px;"
                            >
                                <i class="ti-eye"></i>

                                <a
                                    href="<?= base_url('Discount_approval/discountApproveByApprover'); ?>"
                                    style="font-size: 13px;"
                                >
                                    View All
                                </a>
                            </span>

                        <?php else: ?>

                            <span class="notification-empty w-100 text-center d-block py-1">
                                No new notifications
                            </span>

                        <?php endif; ?>

                    </div>

                </div>
            </div>
        </div>
    </li>
    <?php endif; ?>
    <?php /*$pendingCount = $this->session->userdata('pendingDischargeCount');?>
    <?php if (!empty($pendingCount) && $pendingCount > 0): ?>
      <!-- class="icon_lightbulb_alt"    -->
    <li class="nav-item dropdown" >
                             <button id="small-chat" type="button" class="btn dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> 
                                <a class="open-small-chat pulse"><i class="zmdi zmdi-comment-more" aria-hidden="true"></i></a> <span class="active-status"></span>
                             </button> 
                            <div class="dropdown-menu dropdown-menu-right">
                                <!-- Top Notifications Area -->
                                <div class="top-notifications-area">
                                    <!-- Heading -->
                                    <div class="notifications-heading">
                                        <div class="heading-title">
                                            <h6>Notifications</h6>
                                        </div>
                                        <span><?php echo $pendingCount ?> New</span>
                                    </div>

                                    <div class="notifications-box" id="notificationsBox" style="height:94px !important;">
                                        <a href="<?php echo base_url('admin/patient/pending_discharge_list'); ?>" class="dropdown-item"><i class="ti-face-smile bg-success"></i><span>* Pending Discharge Patients : <?php echo $pendingCount ?></span></a>
                                    </div>
                                </div>
                            </div>
                        </li>
<?php endif; */?>
    <li class="nav-item dropdown">
        <button type="button" class="btn dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
			  <img class="border-radius-50" src="<?php echo base_url()?>public/uploads/user-profile-avatar.png">
        </button>
        <div class="dropdown-menu dropdown-menu-right">
            <!-- User Profile Area -->
            <div class="user-profile-area">
                <div class="user-profile-heading">
                    <!-- Thumb -->
                    <div class="profile-thumbnail">
                        <img class="border-radius-50" src="<?php echo base_url()?>public/uploads/user-profile-avatar.png">
					  </div>
                    <!-- Profile Text -->
                    <div class="profile-text">
                        <h6><?php echo $this->session->userdata['name']?></h6>
                        <!--<span><?php echo $this->session->userdata['name']?></span>-->
                    </div>
                </div>
                <a href="<?php echo site_url('admin/profile/index'); ?>" class="dropdown-item"><i class="ti-user text-default" aria-hidden="true"></i> My profile</a>
                <a href="<?php echo site_url('admin/profile/reset_password'); ?>" class="dropdown-item"><i class="ti-lock text-default" aria-hidden="true"></i> Reset password</a>
                <a href="<?php echo site_url('admin/login/do_logout'); ?>" class="dropdown-item"><i class="ti-unlink text-warning" aria-hidden="true"></i> Sign-out</a>
            </div>
        </div>
    </li>
</ul>
