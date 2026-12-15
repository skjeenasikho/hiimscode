<ul class="right-side-content d-flex align-items-center">
    <!--<li class="nav-item dropdown">
        <button type="button" class="btn dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img class="border-radius-none" src="<?php echo base_url(); ?>public/riktheme/img/core-img/l3.jpg" alt=""></button>
        <div class="dropdown-menu language-dropdown dropdown-menu-right">
            <a href="#" class="dropdown-item"><img src="<?php echo base_url(); ?>public/riktheme/img/core-img/l1.jpg" alt=""> IND</a>
            <a href="#" class="dropdown-item"><img src="<?php echo base_url(); ?>public/riktheme/img/core-img/l2.jpg" alt=""> LOP</a>
            <a href="#" class="dropdown-item"><img src="<?php echo base_url(); ?>public/riktheme/img/core-img/l3.jpg" alt=""> KYI</a>
            <a href="#" class="dropdown-item"><img src="<?php echo base_url(); ?>public/riktheme/img/core-img/l4.jpg" alt=""> RTY</a>
        </div>
    </li>-->
    <!-- Full Screen Mode -->
    <!--<li class="full-screen-mode ml-1">
        <a href="javascript:" id="fullScreenMode"><i class="zmdi zmdi-fullscreen"></i></a>
    </li>-->

    <!--<li class="nav-item dropdown">
        <button type="button" class="btn dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="icon_globe-2" aria-hidden="true"></i></button>

        <div class="dropdown-menu dropdown-menu-right">
            <div class="top-message-area">
                <div class="top-message-heading">
                    <div class="heading-title">
                        <h6>Messages</h6>
                    </div>
                    <span>5 New</span>
                </div>
                <div class="message-box" id="messageBox">
                    <a href="#" class="dropdown-item">
                        <i class="zmdi zmdi-email-open"></i>
                        <span class="message-text">
                            <span>6-hour video course on Angular</span>
                            <span>3 min ago</span>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </li>-->

<?php
$ci =& get_instance();
$ci->load->database();
$doctorId=$this->session->userdata['id'];
$login_type=$this->session->userdata['login_type'];
$ci->load->model('Appointment_model');
$ci->load->model('Patient_model');
$ci->load->model('Registration_model');
$ci->load->model('Video_model');
if($login_type=='doctor') {
   $getAppointment = $ci->Appointment_model->get_today_doctor_appointment();
   $countAppointmentNotification = count($getAppointment);


   $UserGroupID = $this->session->userdata('group_id');
   $request          = ['status' => 'assigned'];
   $notificationText = 'You have assigned';
   $openVideo   = $ci->Video_model->get_doctor_prebooking_video($request);

   $discountNotification = $ci->db->select('message')
                ->limit(3)
                ->order_by('id', 'desc')
                ->get_where('discount_notifications', ['user_id' => $doctorId, 'is_read' => 0])
                ->result_array();
?>
    <li class="nav-item dropdown notification-dropdown">
        <button type="button" class="btn dropdown-toggle notification-toggle"
            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="icon_lightbulb_alt" aria-hidden="true"></i>

            <span class="active-status"></span>
        </button>

        <div class="dropdown-menu dropdown-menu-right notification-menu">
            <div class="top-notifications-area">
                <div class="notifications-heading">
                    <div class="heading-title">
                        <h6>Notifications</h6>
                    </div>
                    <span><?php //echo $countAppointmentNotification; ?> New</span>
                </div>

                <div class="notifications-box notification-list" id="notificationsBox">
                    <?php
                    if($countAppointmentNotification > 0) { ?>
                        <!-- <p class="c-notification-heading">Appointment</p> -->
                        <?php
                        foreach($getAppointment as $c){
                            $patientArr = $ci->Registration_model->get_patient_registration($c['patient_id']);
                            ?>
                            <a href="<?php echo site_url('doctor/appointment/details/'.$c['id']); ?>" class="dropdown-item"><i class="zmdi zmdi-notifications-active bg-danger"></i><span><?php echo $patientArr['patient']." Added in Appointment"; ?></span></a>
                            <?php
                        }
                    }
                    if (count($openVideo) > 0) {

                        for ($i = 0; $i < count($openVideo); $i++) {
                            if ($i < 5) {
                            ?>
                                <a href="<?php echo site_url('doctor/vopd/video_detail/' . $openVideo[$i]['id']); ?>" class="dropdown-item">
                                    <i class="zmdi zmdi-notifications-active bg-danger"></i>

                                    <span><?= $notificationText . ' ' . $openVideo[$i]['patient'] . ' ' . $openVideo[$i]['created_at'] ?></span>

                                </a>
                        <?php
                            }
                        }
                    }

                    // Ipd Notification
                    $getIpdPatients = $ci->Patient_model->get_limit_doctor_patient_notification();
                        $countIpdNotification = count($getIpdPatients);
                    if($countIpdNotification > 0) {
                        ?>
                        <!-- <p class="c-notification-heading">IPD</p> -->
                        <?php
                        foreach($getIpdPatients as $ipd){
                            ?>
                            <a href="<?php echo site_url('doctor/patient/details/'.$ipd['id']); ?>" class="dropdown-item"><i class="zmdi zmdi-notifications-active bg-danger"></i><span><?php echo $ipd['patient_name']." Added in IPD"; ?></span></a>
                            <?php
                        }
                        }

                        // Day Care Notification
                        $daycarePatitents = $ci->Patient_model->get_doctor_daycare_patient_notification();
                        $countDayCareNotification = count($daycarePatitents);
                        if($countDayCareNotification > 0) { ?>
                        <!-- <p class="c-notification-heading">Day Care</p> -->
                        <?php
                            foreach($daycarePatitents as $dayCare){
                            //echo $dayCare['patient_name'];
                            ?>
                            <a href="<?php echo site_url('doctor/patient/details/'.$dayCare['id']); ?>" class="dropdown-item"><i class="zmdi zmdi-notifications-active bg-danger"></i><span><?php echo $dayCare['patient_name']." Added in Day Care"; ?></span></a>
                            <?php
                        }
                        }
                    ?>

                    <?php foreach ($discountNotification as $pen): ?>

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
                    <!-- <a href="#" class="dropdown-item"><i class="ti-face-smile bg-success"></i><span>We've got something for you!</span></a>
                    <a href="#" class="dropdown-item"><i class="ti-check"></i><span>Your commissions has been sent</span></a>
                    <a href="#" class="dropdown-item"><i class="ti-heart bg-success"></i><span>You sold an item!</span></a>
                    <a href="#" class="dropdown-item"><i class="ti-bolt bg-warning"></i><span>Security alert for your linked Google account</span></a>
                    <a href="#" class="dropdown-item"><i class="ti-face-smile bg-success"></i><span>We've got something for you!</span></a>
                    <a href="#" class="dropdown-item"><i class="zmdi zmdi-notifications-active bg-danger"></i><span>Domain names expiring on Tuesday</span></a>
                    <a href="#" class="dropdown-item"><i class="ti-check"></i><span>Your commissions has been sent</span></a>
                    <a href="#" class="dropdown-item"><i class="ti-heart bg-success"></i><span>You sold an item!</span></a>
                    <a href="#" class="dropdown-item"><i class="ti-bolt bg-warning"></i><span>Security alert for your linked Google account</span></a> -->
                </div>
            </div>
        </div>
    </li>
<?php } ?>
    <li class="nav-item dropdown">
        <button type="button" class="btn dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
         <?php
		  if(is_file(APPPATH.'../public/'.$this->session->userdata['file_picture'])&&file_exists(APPPATH.'../public/'.$this->session->userdata['file_picture']))
		   {
		 ?>
			  <img class="border-radius-50" src="<?php echo base_url().'public/'.$this->session->userdata['file_picture']?>" alt="">
		<?php
			}
			else
			{
		?>
			  <img class="border-radius-50" src="<?php echo base_url()?>public/uploads/user-profile-avatar.png">
		<?php
			}
		  ?>
        </button>
        <div class="dropdown-menu dropdown-menu-right">
            <!-- User Profile Area -->
            <div class="user-profile-area">
                <div class="user-profile-heading">
                    <!-- Thumb -->
                    <div class="profile-thumbnail">
                    <?php
					  if(is_file(APPPATH.'../public/'.$this->session->userdata['file_picture'])&&file_exists(APPPATH.'../public/'.$this->session->userdata['file_picture']))
					   {
					 ?>
					      <img class="border-radius-50" src="<?php echo base_url().'public/'.$this->session->userdata['file_picture']?>" alt="">
					<?php
						}
						else
						{
					?>
					      <img class="border-radius-50" src="<?php echo base_url()?>public/uploads/user-profile-avatar.png">
					<?php
						}
					  ?>
                    </div>
                    <!-- Profile Text -->
                    <div class="profile-text">
                        <h6><?php echo $this->session->userdata['first_name']?> <?php echo $this->session->userdata['last_name']?></h6>
                        <!--<span><?php echo $this->session->userdata['first_name']?></span>-->
                    </div>
                </div>
                <a href="<?php echo site_url('doctor/profile/index'); ?>" class="dropdown-item"><i class="ti-user text-default" aria-hidden="true"></i> My profile</a>
                <a href="<?php echo site_url('doctor/profile/reset_password'); ?>" class="dropdown-item"><i class="ti-lock text-default" aria-hidden="true"></i> Reset Password</a>
                <a href="<?php echo site_url('doctor/login/do_logout'); ?>" class="dropdown-item"><i class="ti-unlink text-warning" aria-hidden="true"></i> Sign-out</a>
            </div>
        </div>
    </li>
</ul>
