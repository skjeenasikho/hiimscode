<ul class="right-side-content d-flex align-items-center">
  <?php
    $ci =& get_instance();
    $ci->load->database();
    $ci->load->model('Prebooking_model');
    $ci->load->model('Userlead_model');
    $groupID = $this->session->userdata['group_id'];
    $branchID = $this->session->userdata['login_branch'];
    if($groupID == 13) { // Group id 13 == Clinic Receptionist
    $getPrebookingNotification = $ci->Prebooking_model->get_branch_prebooking_list_notification();
    $countPrebookingNotification = count($getPrebookingNotification);
    ?>
    <li class="nav-item dropdown">
        <button type="button" class="btn dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="icon_lightbulb_alt" aria-hidden="true"></i> <span class="active-status"></span></button>
        <div class="dropdown-menu dropdown-menu-right">
            <div class="top-notifications-area">
                <div class="notifications-heading">
                    <div class="heading-title">
                        <h6>Notifications</h6>
                    </div>
                    <span><?php echo $countPrebookingNotification; ?> New</span>
                </div>

                <div class="notifications-box" id="notificationsBox">
                  <?php
                  if($countPrebookingNotification > 0) { ?>
                     <!-- <p class="c-notification-heading">Appointment</p> -->
                     <?php
                      foreach($getPrebookingNotification as $preeboking){
                       ?>
                        <a href="<?php echo site_url('clinic/prebooking/active_detail/'.$preeboking['id']); ?>" class="dropdown-item"><i class="zmdi zmdi-notifications-active bg-danger"></i><span><?php echo $preeboking['patient']." Added in Prebooking"; ?></span></a>
                      <?php
                      }
                   }
                   ?>
                </div>
            </div>
        </div>
    </li><?php
    }
    ?>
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
                <a href="<?php echo site_url('clinic/profile/index'); ?>" class="dropdown-item"><i class="ti-user text-default" aria-hidden="true"></i> My profile</a>
                <a href="<?php echo site_url('clinic/profile/reset_password'); ?>" class="dropdown-item"><i class="ti-lock text-default" aria-hidden="true"></i> Reset password</a>
                <a href="<?php echo site_url('admin/login/do_logout'); ?>" class="dropdown-item"><i class="ti-unlink text-warning" aria-hidden="true"></i> Sign-out</a>
            </div>
        </div>
    </li>
</ul>
