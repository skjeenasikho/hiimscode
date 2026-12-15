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

    <!--<li class="nav-item dropdown">
        <button type="button" class="btn dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="icon_lightbulb_alt" aria-hidden="true"></i> <span class="active-status"></span></button>
        <div class="dropdown-menu dropdown-menu-right">
            <div class="top-notifications-area">
                <div class="notifications-heading">
                    <div class="heading-title">
                        <h6>Notifications</h6>
                    </div>
                    <span>5 New</span>
                </div>

                <div class="notifications-box" id="notificationsBox">
                    <a href="#" class="dropdown-item"><i class="ti-face-smile bg-success"></i><span>We've got something for you!</span></a>
                    <a href="#" class="dropdown-item"><i class="zmdi zmdi-notifications-active bg-danger"></i><span>Domain names expiring on Tuesday</span></a>
                    <a href="#" class="dropdown-item"><i class="ti-check"></i><span>Your commissions has been sent</span></a>
                    <a href="#" class="dropdown-item"><i class="ti-heart bg-success"></i><span>You sold an item!</span></a>
                    <a href="#" class="dropdown-item"><i class="ti-bolt bg-warning"></i><span>Security alert for your linked Google account</span></a>
                    <a href="#" class="dropdown-item"><i class="ti-face-smile bg-success"></i><span>We've got something for you!</span></a>
                    <a href="#" class="dropdown-item"><i class="zmdi zmdi-notifications-active bg-danger"></i><span>Domain names expiring on Tuesday</span></a>
                    <a href="#" class="dropdown-item"><i class="ti-check"></i><span>Your commissions has been sent</span></a>
                    <a href="#" class="dropdown-item"><i class="ti-heart bg-success"></i><span>You sold an item!</span></a>
                    <a href="#" class="dropdown-item"><i class="ti-bolt bg-warning"></i><span>Security alert for your linked Google account</span></a>
                </div>
            </div>
        </div>
    </li>-->
    <style>
        .yoo-ex-nav-label {
            position: absolute;
            font-size: 11px;
            color: rgba(255, 255, 255, .9);
            background-color: #f44336;
            line-height: 1.4em;
            padding: 0 4px;
            border-radius: 50%;
            top: 5px;
            right: 0;
            transform: translateX(15%);
            z-index: 2;
            min-width: 15px;
        }

        .yoo-nofify-title {
            font-size: 16px;
            margin-bottom: 0;
            padding: 12px 15px;
            border-bottom: 1px solid #eaeaea;
            display: flex;
            justify-content: space-between;
            font-weight: 500;
        }

        .yoo-dropdown {
            width: 325px !important;
            padding: 10px 0px !important;
            transition: all 0.4s ease 0s;
            border-radius: 4px !important;
            z-index: 6;
            box-shadow: rgb(0 0 0 / 20%) 0px 1px 3px;
            top: 0px;
            left: 0px;
        }

        .yoo-nofify-list-in {
            display: flex;
            padding: 13px 15px;
            position: relative;
            transition: all .3s ease;
            border-bottom: 1px solid #eaeaea;
        }

        .yoo-nofify-text-head {
            font-size: 16px;
            margin-bottom: 1px;
            font-weight: 400;
            line-height: 1.2em;
        }

        .yoo-nofify-icon {
            flex: none;
            height: 40px;
            width: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            font-size: 21px;
            overflow: hidden;
        }

        .yoo-purple-box {
            background-color: #ff4081;
            color: #fff;
        }

        .yoo-notify-time {
            color: rgba(0, 0, 0, .38);
            line-height: 1em;
            font-size: 14px;
        }

        .yoo-btn.yoo-style2 {
            font-size: 12px;
            text-transform: uppercase;
            font-weight: 500;
            color: rgba(0, 0, 0, .6);
            padding: 11px 15px 10px;
            width: 100%;
            padding: 8px 15px 7px;
            background-color: rgba(0, 0, 0, .02);
        }

        .yoo-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all .3s ease;
            cursor: pointer;
        }
    </style>
    <?php

    $this->CI->load->model('Video_model');
    $UserGroupID = $this->session->userdata('group_id');

    if (in_array($UserGroupID, [10, 11, 19])) {

        $request          = ['status' => 'open'];
        $notificationText = 'Payment pending for';

        if ($UserGroupID == 10) {
            $request['read_by_agent'] = '0';
        }

        if ($UserGroupID == 11) {
            $request['status'] = 'inprogress';
            $notificationText  = 'Expert not assigned to';
        }

        $openVideo   = $this->CI->Video_model->get_agent_prebooking_video($request);
    ?>
    <li class="nav-item dropdown">
        <button type="button" class="btn dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="ti-bell text-default" aria-hidden="true"></i>
            <?php if (count($openVideo)) { ?><span class="yoo-ex-nav-label"><?= count($openVideo) ?></span> <?php } ?>
        </button>
        <div class="dropdown-menu dropdown-menu-right yoo-dropdown">
            <!-- User Profile Area -->
            <div class="user-profile-area p-0">
                <div class="profile-thumbnail d-inline">
                    <h2 class="yoo-nofify-title">Notification</h2>
                </div>
                <?php
                for ($i = 0; $i < count($openVideo); $i++) {
                    if ($i < 5) {
                ?>
                        <a href="<?php echo site_url('team/vopd/detail/' . $openVideo[$i]['id']); ?>" class="yoo-nofify-list-in">
                            <div class="yoo-nofify-icon yoo-purple-box">
                                <i class="ti-bell text-default"></i>
                            </div>
                            <div class="yoo-nofify-text">
                                <h3 class="yoo-nofify-text-head"><?= $notificationText ?> <?= $openVideo[$i]['patient'] ?> </h3>
                                <span class="yoo-notify-time"><?= $openVideo[$i]['created_at'] ?></span>
                            </div>
                        </a>
                    <?php
                    }
                }
                if (count($openVideo) >= 5) {
                    ?>
                    <a href="<?php echo site_url('team/vopd?payment_status=unpaid'); ?>" class="yoo-btn yoo-style2">View All</a>
                <?php } ?>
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
			  <img class="border-radius-50" src="<?php echo base_url()?>public/uploads/no_image.jpg">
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
					      <img class="border-radius-50" src="<?php echo base_url()?>public/uploads/no_image.jpg">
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
                <a href="<?php echo site_url('team/profile/index'); ?>" class="dropdown-item"><i class="ti-user text-default" aria-hidden="true"></i> My profile</a>
                <a href="<?php echo site_url('team/login/do_logout'); ?>" class="dropdown-item"><i class="ti-unlink text-warning" aria-hidden="true"></i> Sign-out</a>
            </div>
        </div>
    </li>
</ul>
