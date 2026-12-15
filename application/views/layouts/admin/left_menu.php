<?php
$groupId=$this->session->userdata('group_id');
$ci =& get_instance();
$ci->load->database();
$ci->load->model('Groups_model');
$getUserGroup = $ci->Groups_model->get_groups($groupId);
?> 
<!--Left Menu-->
<nav>
    <ul class="sidebar-menu custom-left-menu" data-widget="tree">
        <li class="sidemenu-user-profile d-flex align-items-center">
            <div class="user-thumbnail">
                <img class="border-radius-50" src="<?php echo base_url()?>public/uploads/guru.png">
            </div>
            <div class="user-content">
                <h6><?php echo $this->session->userdata['name']; ?></h6>
                <small><?php echo $getUserGroup['name'] ? '('.$getUserGroup['name'].')'  : ''; ?></small>
            </div>
        </li>
        <li <?php if($this->router->fetch_class()=="homecontroller"){?>
            class="active" <?php }?>><a href="<?php echo site_url('homecontroller'); ?>"><i class="icon_lifesaver"></i> <span>Home</span></a></li>
        <?php if(!in_array($groupId, [33, 35])) { ?>
            <li <?php if($this->router->fetch_class()=="dashboardcontroller"){?>
            class="active" <?php }?>><a href="<?php echo site_url('dashboardcontroller'); ?>"><i class="icon_lifesaver"></i> <span>Dashboard</span></a></li>
        <?php
            $userGroup=$this->session->userdata['group_id'];
            $userId=$this->session->userdata['id'];
            $menu_open =  false;
            if($this->router->fetch_class()=="users"  || $this->router->fetch_class()=="groups"  || $this->router->fetch_class()=="package" || $this->router->fetch_class()=="diet" || $this->router->fetch_class()=="diagnosis")
            {
            $menu_open =  true;
            }
            ?>
        <?php
            if($userGroup==5){
				$menu_open =  false;
				if($this->router->fetch_class()=="medicine"){
					$menu_open =  true;
				}
				
				$getPatientMedicineCount = array();
				$remainingQuantityOfMedicine = array();
				$countPatientMedicine = count($getPatientMedicineCount);
				$countRemainingQuantityOfMedicine = count($remainingQuantityOfMedicine); ?>
				<li <?php if($this->router->fetch_class()=="medicine" && $this->router->fetch_method()=="dashboard"){ ?>
						class="active"<?php }?>>
						<a href="<?php echo site_url('admin/medicine/dashboard'); ?>"><i class="icon_table"></i>
							Medicine Dashboard
						<?php
							if($countPatientMedicine>0) {
								echo "<span class='c-pharmacist-noti'>".$countPatientMedicine."</span>";
							} 
						?>
					</a>
				</li>
      <?php } 
            if($userGroup==9){
            	$menu_open =  false;
               	if($this->router->fetch_class()=="therapy"){
            		$menu_open =  true;
            	}
        ?>
        		<li <?php if($this->router->fetch_class()=="therapy" && $this->router->fetch_method()=="dashboard"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/therapy/dashboard'); ?>"><i class="icon_table"></i>Therapy Dashboard</a></li>
		<?php } 
			if($userGroup==1){
				$menu_open_settings =  false;
		     	if($this->router->fetch_class()=="module_settings")
			 	{
					$menu_open_settings =  true;
			 	}
				if($this->router->fetch_class()=="razarpayposmachine")
			 	{
					$menu_open_settings =  true;
			 	}
				if($this->router->fetch_class()=="icicipos")
			 	{
					$menu_open_settings =  true;
			 	}
				if($this->router->fetch_class()=="Discount_approval")
			 	{
					$menu_open_settings =  true;
			 	}
		  	}
		
			if ($userGroup != 15 && $userId != '1093') { 
            if ($userGroup != 23 && $userId != '1093') {
            ?>
        <li class="treeview <?php if ($menu_open == true || $menu_open_settings == true) { ?>menu-open<?php } ?>">
            <a href="javascript:void(0)"><i class="icon_document_alt"></i> <span>Settings</span> <i class="fa fa-angle-right"></i></a>
            <ul class="treeview-menu" <?php if($menu_open==true  || $menu_open_settings == true){?>style="display: block;"<?php }?>>
                <!-- Super admin only id 1 -->
                 <?php if(in_array((int)$userGroup, [7,20], true)){?>
                    <li <?php if($this->router->fetch_class()=="therapy"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/therapy/index'); ?>">- Therapy</a></li>
                    <li <?php if($this->router->fetch_class()=="lab_tests"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/lab_tests/index'); ?>">- Lab Tests</a></li>
                <?php } ?> 
                <?php if ($userGroup == 1 && in_array($userId, [509, 111, 1094, 1086, 1092, 1106])){ ?>
                <li <?php if($this->router->fetch_class()=="configuration" && $this->router->fetch_method()=="index"){ echo 'class="active"'; }?>><a href="<?php echo site_url('admin/configuration/index'); ?>">- Configuration</a></li>
                <li <?php if($this->router->fetch_class()=="network"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/branch/network'); ?>">- Branch IP Network</a></li>
                <li <?php if($this->router->fetch_class()=="Discount_approval" && $this->router->fetch_method()=="discountApproveByManager"){ echo 'class="active"'; } ?>><a href="<?php echo site_url('admin/Discount_approval/discountApproveByManager'); ?>">- Discount Approval</a></li>
                <li <?php if($this->router->fetch_class()=="add_member"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/branch/add_member'); ?>">- Add Member Permission</a></li>
                <?php /* <li <?php if($this->router->fetch_class()=="configuration" && $this->router->fetch_method()=="approval"){ echo 'class="active"'; } ?>><a href="<?php echo site_url('admin/configuration/approval'); ?>">- Discount Approval</a></li> */ ?>
                <li <?php if($this->router->fetch_class()=="wallet" && $this->router->fetch_method()=="refundapproval"){ echo 'class="active"'; } ?>><a href="<?php echo site_url('wallet/refundapproval'); ?>">- Refund Approval</a></li>
                <li <?php if($this->router->fetch_class()=="users"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/users/index'); ?>">- Users</a></li>
                <li <?php if($this->router->fetch_class()=="groups"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/groups/index'); ?>">- Groups</a></li>
                <li <?php if($this->router->fetch_class()=="agent_dialer_access"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/agent_dialer_access/index'); ?>">- Dialer Access</a></li>
                <li <?php if($this->router->fetch_class()=="panel"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/panel/index'); ?>">- Panel</a></li>
                <!--li <?php if($this->router->fetch_class()=="HimmsPackage"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/HimmsPackage/index'); ?>">- Hiims Package</a></li-->
                <li <?php if($this->router->fetch_class()=="branch"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/branch/stock'); ?>">- Stock/Product</a></li>
                <li <?php if($this->router->fetch_class()=="therapy"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/therapy/index'); ?>">- Therapy</a></li>
                <!-- <li <?php if($this->router->fetch_class()=="tpa_therapy"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/therapy/tpa_list'); ?>">- TPA Therapy</a></li> -->
                <li <?php if($this->router->fetch_class()=="lab_tests"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/lab_tests/index'); ?>">- Lab Tests</a></li>
                <li <?php if($this->router->fetch_class()=="package"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/package/index'); ?>">- Package</a></li>
                <li <?php if($this->router->fetch_class()=="field_user_list"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/users/field_user_list'); ?>">- Field Users</a></li>
                <li <?php if($this->router->fetch_class()=="sms"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/sms/index'); ?>">- SMS</a></li>
                <li <?php if($this->router->fetch_class()=="report_category"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/diagnosis/report_category'); ?>">- Medical Report Category</a></li>
                <li <?php if($this->router->fetch_class()=="notifications"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/notifications/index'); ?>">- Notifications</a></li>
                <li <?php if($this->router->fetch_class()=="kra"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/kra/licenses_noc_types'); ?>">- Licenses / NOC Types</a></li>
                <li <?php if($this->router->fetch_class()=="configuration" && $this->router->fetch_method()=="jatayu_config"){ echo 'class="active"'; }?>><a href="<?php echo site_url('admin/configuration/jatayu_config'); ?>">- Jatayu Configuration</a></li>
                <?php }  ?>
                <?php if($userGroup==1 || $userGroup==2 || $userGroup==22){ ?>
                <li <?php if($this->router->fetch_class()=="diet"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/diet/index'); ?>">- Diet</a></li>
                <li <?php if($this->router->fetch_class()=="diagnosis"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/diagnosis/index'); ?>">- Diagnosis</a></li>
                <?php }  ?>
                <?php if( $userGroup==17  ||  in_array(_allSession('id'), [1970, 1971,2021]) ){ ?>
                <li <?php if($this->router->fetch_class()=="users"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/users/index'); ?>">- Users</a></li>
                <?php } ?>
                <?php  if($userGroup == 1) { ?>
                <li <?php if($this->router->fetch_class()=="razarpayposmachine"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/razarpayposmachine/index'); ?>">- Razarpay Pos Machine</a></li>
                <li <?php if($this->router->fetch_class()=="icicipos"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/icicipos'); ?>">- ICICI Pos Machine</a></li>
				<li <?php if($this->router->fetch_class()=="module_settings"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/module_settings/index'); ?>">- Module Settings</a></li>
                <li <?php if($this->router->fetch_class()=="netsuite"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/netsuite/index'); ?>">- Netsuite History</a></li>
                <?php } ?>
                <?php  if($userGroup == 5) { ?>
                <li <?php if($this->router->fetch_class()=="branch"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/branch/stock'); ?>">- Stock/Product</a></li>
                <?php } ?>
            </ul>
        </li>
        <?php }  ?>
        
        <?php } 


        if( in_array($userGroup, [5])){
                    $userEmail = secure_encode($this->session->userdata['email'],'hiims-warehouse-email');
                    $url 	      = WAREHOUSE_URL.'/authuser/'.$userEmail;
                ?>
                <li><a href="<?php echo $url; ?>" target="_blank"><i class="icon_lifesaver"></i> Po Request</a></li>
        <?php } 


            if( $userId== '509' ){ 
            	?>
        <li class="treeview <?php if ($menu_open == true) { ?>menu-open<?php } ?>">
            <a href="javascript:void(0)"><i class="icon_document_alt"></i> <span>Saleforce Api Logs</span> <i class="fa fa-angle-right"></i></a>
            <ul class="treeview-menu" <?php if($menu_open==true){?>style="display: block;"<?php }?>>
                <li <?php if($this->router->fetch_class()=="SalesForceApi" && $this->router->fetch_method()=="index"){ echo 'class="active"'; }?>><a href="<?php echo site_url('admin/SalesForceApi/apilog'); ?>">- All Api Logs</a></li>
                <li <?php if($this->router->fetch_class()=="SalesForceApi" && $this->router->fetch_method()=="index"){ echo 'class="active"'; }?>><a href="<?php echo site_url('admin/SalesForceApi/index'); ?>">- Registration Logs</a></li>
                <li <?php if($this->router->fetch_class()=="SalesForceApi" && $this->router->fetch_method()=="prebooking"){ echo 'class="active"'; }?>><a href="<?php echo site_url('admin/SalesForceApi/prebooking'); ?>">- Prebooking Logs</a></li>
                <li <?php if($this->router->fetch_class()=="SalesForceApi" && $this->router->fetch_method()=="order"){ echo 'class="active"'; }?>><a href="<?php echo site_url('admin/SalesForceApi/order'); ?>">- Order Logs</a></li>
                <li <?php if($this->router->fetch_class()=="SalesForceApi" && $this->router->fetch_method()=="order_registration_update"){ echo 'class="active"'; }?>><a href="<?php echo site_url('admin/SalesForceApi/order_registration_update'); ?>">- Order & Registration Update</a></li>
            </ul>
        </li>
        <?php } 
            if( $userGroup== VOPDGROUPID ){ ?>
        <li <?php if($this->router->fetch_class()=="registration" && $this->router->fetch_method()=="vopd"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/registration/vopd'); ?>"><i class="icon_table"></i>Registration</a></li>
        <?php } ?>
        <li class="treeview <?php if($menu_open==true){?>menu-open<?php }?>">
             <a href="javascript:void(0)"><i class="fa fa-gift" aria-hidden="true"></i> <span>Voucher</span> <i class="fa fa-angle-right"></i></a>
            <ul class="treeview-menu" <?php if($menu_open==true){?>style="display: block;"<?php }?>>
                <li><a href="<?php echo site_url('voucher'); ?>"><i class="icon_table"></i>Search</a></li>
                <li><a href="<?php echo site_url('voucher/history'); ?>"><i class="icon_table"></i>History</a></li>
            </ul>
        </li>
        <?php if(in_array($userGroup, [1, 2, 35])) { ?>
            <li <?php if($this->router->fetch_class()=="Discount_approval" && $this->router->fetch_method()=="discountApproveByManager"){ echo 'class="active"'; } ?>><a href="<?php echo site_url('Discount_approval/discountApproveByApprover'); ?>"><i class="icon_tag"></i> Discount Approval</a></li>
        <?php } ?>
        <!-- Super admin id 1 Branch Admin id 2 Receptionist id 8 and Clinic Receptionist id 13 -->
        <?php if( in_array($userGroup, [1, 2, 8, 13, 5, VIEWGROUP])){
				$menu_open =  false;
				if($this->router->fetch_class()=="lead" || $this->router->fetch_method()=="active"){
					$menu_open =  true;
				}
				$getActiveLeads=array();
				$countActiveLeadsNotification = count($getActiveLeads);
        ?>
        <li class="treeview <?php if($menu_open==true){?>menu-open<?php }?>">
            <a href="javascript:void(0)"><i class="icon_document_alt"></i> <span>Lead Request</span> <i class="fa fa-angle-right"></i>
            <?php if($countActiveLeadsNotification>0) { echo "<span class='c-new c-m-left-minus'>New</span>"; } ?>
            </a>
            <ul class="treeview-menu" <?php if($menu_open==true){?>style="display: block;"<?php }?>>
                <?php if($userGroup == 1) { ?>
                <li <?php if($this->router->fetch_class()=="lead" &&  $this->router->fetch_method()=="create"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/lead/create'); ?>"><i class="icon_table"></i>- Camp Referral</a></li>
                <?php } ?>
                <li <?php if($this->router->fetch_class()=="lead" && $this->router->fetch_method()=="active"){?>class="active"<?php }?>>
                    <a href="<?php echo site_url('admin/lead/active'); ?>"><i class="icon_table"></i>- Active Leads
                    <?php
                        if($countActiveLeadsNotification>0) {
                          echo "<span class='c-count-red'>".$countActiveLeadsNotification."</span>";
                        }
                        ?>
                    </a>
                </li>
                <li <?php if($this->router->fetch_class()=="lead" &&  $this->router->fetch_method()=="confirmed"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/lead/confirmed'); ?>"><i class="icon_table"></i>- Confirmed Leads</a></li>
                <li <?php if($this->router->fetch_class()=="lead" &&  $this->router->fetch_method()=="shifted"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/lead/shifted'); ?>"><i class="icon_table"></i>- Shifted Leads</a></li>
            </ul>
        </li>
        <?php
            if($userGroup == 1 || $userGroup == 2 || $userGroup == 5) { ?>
        <li class="treeview <?php if($menu_open==true){?>menu-open<?php }?>">
            <a href="javascript:void(0)"><i class="icon_table"></i> <span>Referral List</span> <i class="fa fa-angle-right"></i></a>
            <ul class="treeview-menu" <?php if($menu_open==true){?>style="display: block;"<?php }?>>
                <li <?php if($this->router->fetch_class() == "report" && $this->router->fetch_method()=="doctor_refferal_report"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/report/doctor_refferal_report'); ?>"><i class="icon_table"></i>Report</a></li>
            </ul>
        </li>
        <?php
            }
            
            if($userGroup == 1) { ?>
        <li class="treeview <?php if($menu_open==true){?>menu-open<?php }?>">
            <a href="javascript:void(0)"><i class="icon_table"></i> <span>Referral Amount</span> <i class="fa fa-angle-right"></i></a>
            <ul class="treeview-menu" <?php if($menu_open==true){?>style="display: block;"<?php }?>>
                <li <?php if($this->router->fetch_class() == "lead" && $this->router->fetch_method()=="get_all_unpaid_referral_users"){ ?>class="active"<?php } ?>><a href="<?php echo site_url('admin/lead/get_all_unpaid_referral_users'); ?>"><i class="icon_table"></i>Unpaid Amount</a></li>
                <li <?php if($this->router->fetch_class() == "lead" && $this->router->fetch_method()=="get_all_paid_referral_users"){?>class="active"<?php } ?>><a href="<?php echo site_url('admin/lead/get_all_paid_referral_users'); ?>"><i class="icon_table"></i>Paid Amount</a></li>
            </ul>
        </li>
        <?php
            }
            ?>
        <li <?php if($this->router->fetch_class()=="registration" && $this->router->fetch_method()=="index"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/registration/index'); ?>"><i class="icon_table"></i>Registration</a></li>
        <?php
            $menu_open =  false;
                if($this->router->fetch_class()=="prebooking" || $this->router->fetch_method()=="active")
             {
            	$menu_open =  true;
             }
            ?>
        <?php if (!in_array($userGroup, [15, 17])) { ?>
        <li class="treeview <?php if ($menu_open == true) { ?>menu-open<?php } ?>">
            <a href="javascript:void(0)"><i class="icon_document_alt"></i> <span>Pre Booking</span> <i class="fa fa-angle-right"></i></a>
            <ul class="treeview-menu" <?php if ($menu_open == true) { ?>style="display: block;"<?php } ?>>
                <li <?php if ($this->router->fetch_class() == "registration" && $this->router->fetch_method() == "prebooking") { ?>class="active"<?php } ?>><a href="<?php echo site_url('admin/registration/prebooking'); ?>"><i class="icon_table"></i>Pre Booking</a></li>
                <li <?php if ($this->router->fetch_class() == "prebooking" && $this->router->fetch_method() == "active") { ?>class="active"<?php } ?>><a href="<?php echo site_url('admin/prebooking/active'); ?>"><i class="icon_table"></i>- OPD Pre Booking</a></li>
                <li <?php if ($this->router->fetch_class() == "ipd_prebooking" && $this->router->fetch_method() == "active") { ?>class="active"<?php } ?>><a href="<?php echo site_url('admin/prebooking/ipd_active'); ?>"><i class="icon_table"></i>- IPD Pre Booking</a></li>
                <li <?php if ($this->router->fetch_class() == "prebooking" && $this->router->fetch_method() == "confirmed") { ?>class="active"<?php } ?>><a href="<?php echo site_url('admin/prebooking/confirmed'); ?>"><i class="icon_table"></i>- Confirmed List</a></li>
            </ul>
        </li>
        <?php } ?>
        <?php } ?>
        <?php
            $menu_open =  false;
			if($this->router->fetch_class()=="appointment" || $this->router->fetch_class()=="patient" || $this->router->fetch_method()=="daycare" || $this->router->fetch_method()=="search"){
				$menu_open =  true;
			}
        ?>
			<li class="treeview <?php if ($menu_open == true) { ?>menu-open<?php } ?>">
				<a href="javascript:void(0)"><i class="icon_document_alt"></i> <span>Patient</span> <i class="fa fa-angle-right"></i></a>
				<ul class="treeview-menu" <?php if ($menu_open == true) { ?>style="display: block;"<?php } ?>>
					<li <?php if ($this->router->fetch_class() == "appointment") { ?>class="active"<?php } ?>><a href="<?php echo site_url('admin/appointment/index'); ?>"><i class="icon_table"></i>- OPD</a></li>
					<?php if ($userGroup != 23) { ?>
					<li <?php if ($this->router->fetch_class() == "patient" && $this->router->fetch_method() == "index") { ?>class="active"<?php } ?>><a href="<?php echo site_url('admin/patient/index'); ?>"><i class="icon_table"></i>- IPD</a></li>
					<li <?php if ($this->router->fetch_method() == "daycare") { ?>class="active"<?php } ?>><a href="<?php echo site_url('admin/patient/daycare'); ?>"><i class="icon_table"></i>- Day Care</a></li>
					<li <?php if ($this->router->fetch_method() == "discharge_list") { ?>class="active"<?php } ?>><a href="<?php echo site_url('admin/patient/discharge_list'); ?>"><i class="icon_table"></i>- Discharge List</a></li>
					<?php if(in_array($userGroup, [1, 2])) { ?>
					<li <?php if ($this->router->fetch_method() == "discount_approval") { ?>class="active"<?php } ?>><a href="<?php echo site_url('Discount_approval/discountApproveByApprover'); ?>"><i class="icon_table"></i>- Discount Approval</a></li>
					<?php }
						}
						?>
					<li <?php if ($this->router->fetch_method() == "refund_approved") { ?>class="active"<?php } ?>><a href="<?php echo site_url('wallet/refund_approved'); ?>"><i class="icon_table"></i>- Refund Approval</a></li>
                    <li <?php if($this->router->fetch_method() == "list") { ?>class="active"<?php } ?>><a href="<?php echo site_url('wallet/list'); ?>"><i class="icon_table"></i>- Wallet List</a></li>
                    <?php if (in_array($userGroup, [20, 8, 1, 32, 7, 17]) || $userId == 110) { ?>
                        <li class="<?php echo ($this->router->fetch_method() == 'therapy_tracker') ? 'active' : ''; ?>">
                            <a href="<?php echo site_url('admin/patient/therapy_tracker'); ?>">
                                <i class="icon_table"></i>- Therapy Tracker
                            </a>
                        </li>
                    <?php }

                    $wpDaccess = [509];
                    if(in_array(_allSession('id'), DISCOUNTAPPROVALACCESS)){ ?>
                        <li <?php if($this->router->fetch_class()=="configuration" && $this->router->fetch_method()=="approval"){ echo 'class="active"'; } ?>><a href="<?php echo site_url('admin/discount_approval/discountApproveByManager'); ?>"><i class="fa fa-whatsapp" style='font-size: 19px;' aria-hidden="true"></i>- Discount Approval</a></li>
                    <?php 
                        }
                    ?>
				</ul>
			</li>
            <?php 
                include APPPATH . 'views/arogya/menu.php';
                echo admin\arogya\Menu::showMenu(['group_id' => _allSession('group_id'), 'id' => _allSession('id')]);
            ?>
        <?php if ( $userGroup != 23) { ?>
        <li class="treeview <?php if ($menu_open == true) { ?>menu-open<?php } ?>">
            <a href="javascript:void(0)"><i class="icon_document_alt"></i> <span>Crm Leads</span> <i class="fa fa-angle-right"></i></a>
            <ul class="treeview-menu" <?php if ($menu_open == true) { ?>style="display: block;" <?php } ?>>
                <li <?php if ($this->router->fetch_class() == "vopd" && $this->router->fetch_method() == "index") { ?>class="active" <?php } ?>><a href="<?php echo site_url('admin/vopd/index'); ?>"><i class="icon_table"></i>- Active Crm</a></li>
                <li <?php if ($this->router->fetch_class() == "vopd" && $this->router->fetch_method() == "confirmed_leads") { ?>class="active" <?php } ?>><a href="<?php echo site_url('admin/vopd/confirmed_leads'); ?>"><i class="icon_table"></i>- Confirmed Crm</a></li>
            </ul>
        </li>
        <?php } ?>
        <!-- Super admin id 1 Branch Admin id 2 -->
        <?php
            if(in_array($userGroup, [1, VIEWGROUP])){ if($this->router->fetch_class()=='doctor'){ $menu_open =  true; } ?>
        <li class="treeview <?php if($menu_open==true){ echo 'menu-open'; } ?>">
            <a href="javascript:void(0)"><i class="icon_document_alt"></i> <span>Doctor</span> <i class="fa fa-angle-right"></i></a>
            <ul class="treeview-menu" <?php if($menu_open==true){?>style="display: block;"<?php }?>>
                <li <?php if($this->router->fetch_method()=="doctor"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/doctor/index'); ?>"><i class="icon_table"></i>Doctor</a></li>
                <li <?php if($this->router->fetch_method()=="camp_doctor"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/doctor/camp_doctor'); ?>"><i class="icon_table"></i>Camp Doctor</a></li>
                <li <?php if($this->router->fetch_method()=="branch_doctor_visit_list"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/doctor/branch_doctor_visit_list'); ?>"><i class="icon_table"></i>Doctor Visit</a></li>	
            </ul>
        </li>
        <li <?php if($this->router->fetch_class()=="nurse"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/nurse/index'); ?>"><i class="icon_table"></i>Nurse</a></li>
        <li <?php if($this->router->fetch_class()=="department"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/department/index'); ?>"><i class="icon_table"></i>Department</a></li>
        <!-- Super admin id 1 Branch Admin id 2 and Pharmacist id 5 Receptionist id 8 -->
        <?php }  
        if (in_array($userGroup, [1, 2, 5, 7, 8, 17, 22, 24, 27, VIEWGROUP]) && _allSession('id') != 703 ) { ?>
        <li <?php if($this->router->fetch_class()=="masterReport" && $this->router->fetch_method()=="index"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/masterReport/index'); ?>"><i class="icon_table"></i><span >Master Report</span></a></li>
        <!--li <?php if($this->router->fetch_class()=="report" && $this->router->fetch_method()=="index"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/report/index'); ?>"><i class="icon_table"></i><span >Report</span></a></li-->
        <?php } 
            if(_allSession('id') == 509 ){ ?>
        <li class="treeview <?php if($this->router->fetch_class() == 'ReportViewer'){ echo 'menu-open'; } ?>">
            <a href="javascript:;"><i class="icon_document_alt"></i> <span>Reports Listing</span> <i class="fa fa-angle-right"></i></a>
            <ul class="treeview-menu" <?php if($this->router->fetch_class() == 'ReportViewer') { ?>style="display: block;"<?php } ?>>
                <li <?php if($this->router->fetch_method() == 'retail_sales') { echo "class='active'"; } ?>><a href="<?php echo site_url('admin/ReportViewer/retail_sales'); ?>"><i class="icon_table"></i>Retail sales</a></li>
            </ul>
        </li>

        <li <?php if($this->router->fetch_class()=="report" && $this->router->fetch_method()=="index"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/report/index'); ?>"><i class="icon_table"></i><span >Report</span></a></li>
        <?php }
            if(in_array($userGroup, [1, 2, 8, VIEWGROUP])){ ?>
        <li <?php if($this->router->fetch_class()=="disease"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/disease/index'); ?>"><i class="icon_table"></i>Disease</a></li>
        <?php
            $menu_open =  false;
               if($this->router->fetch_class()=="room")
              {
            $menu_open =  true;
              }
            ?>
        <li class="treeview <?php if($menu_open==true){?>menu-open<?php }?>">
            <a href="javascript:void(0)"><i class="icon_document_alt"></i> <span>Room</span> <i class="fa fa-angle-right"></i></a>
            <ul class="treeview-menu" <?php if($menu_open==true){?>style="display: block;"<?php }?>>
                <li <?php if($this->router->fetch_class()=="room"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/room/index'); ?>"><i class="icon_table"></i>Room</a></li>
                <li <?php if($this->router->fetch_class()=="room" && $this->router->fetch_method()=="cleaning"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/room/opd_room'); ?>"><i class="icon_table"></i>OPD Room</a></li>
            </ul>
        </li>
        <?php }
            if( in_array($userGroup, [1, 2, 8, 15]) || in_array(_allSession('id'), [1970, 1971]) ){
            $menu_open =  false;
              if($this->router->fetch_class()=="beds")
             {
            $menu_open =  true;
             }
            ?>
        <li class="treeview <?php if($menu_open == true){?>menu-open<?php }?>" >
            <a href="javascript:void(0)"><i class="icon_document_alt"></i> <span>Beds</span> <i class="fa fa-angle-right"></i></a>
            <ul class="treeview-menu" <?php if($menu_open==true){?>style="display: block;"<?php }?>>
                <li <?php if($this->router->fetch_class()=="beds"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/beds/index'); ?>"><i class="icon_table"></i>Beds</a></li>
                <li <?php if($this->router->fetch_class()=="beds" && $this->router->fetch_method()=="cleaning"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/beds/cleaning'); ?>"><i class="icon_table"></i>Under Cleaning</a></li>
            </ul>
        </li>
        <?php  }
            if( in_array($userGroup, [1, 2, 5, 7, 17, VIEWGROUP])){
            $menu_open =  false;
              if($this->router->fetch_class()=="orders")
             {
            $menu_open =  true;
             }
            ?>
        <li class="treeview <?php if($menu_open==true){?>menu-open<?php }?>">
            <a href="javascript:void(0)"><i class="icon_document_alt"></i> <span>Orders</span> <i class="fa fa-angle-right"></i></a>
            <ul class="treeview-menu" <?php if($menu_open==true){?>style="display: block;"<?php }?>>
                <li <?php if($this->router->fetch_class()=="status"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/orders/due_amount'); ?>"><i class="icon_table"></i>Due Amount</a></li>
                <li <?php if($this->router->fetch_class()=="status"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/orders/status'); ?>"><i class="icon_table"></i>Order Status</a></li>
                <li <?php if($this->router->fetch_class()=="orders" && $this->router->fetch_method()=="index"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/orders/index'); ?>"><i class="icon_table"></i>All Orders</a></li>

                
                
                <?php  if($userGroup==1 || $userGroup==2 || $userGroup==5 || $userGroup==8){ ?>
                <li <?php if($this->router->fetch_class()=="orders" && $this->router->fetch_method()=="open_free_medicine"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/orders/open_free_medicine'); ?>"><i class="icon_table"></i>Open Free Medicine</a></li>
                <li <?php if($this->router->fetch_class()=="orders" && $this->router->fetch_method()=="create_order"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/orders/create_order'); ?>"><i class="icon_table"></i>Create Product Orders</a></li>
                <?php }
                    /*
                                if($userGroup==1 || $userGroup==2 || $userGroup==5 || $userGroup==7){				?>
                <li <?php if($this->router->fetch_class()=="orders" && $this->router->fetch_method()=="create_service_order"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/orders/create_service_order'); ?>"><i class="icon_table"></i>Create Service Orders</a></li>
                <?php } */ ?>
                <li <?php if($this->router->fetch_class()=="orders" && $this->router->fetch_method()=="pending"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/orders/pending'); ?>"><i class="icon_table"></i>Pending Orders</a></li>
                <li <?php if($this->router->fetch_class()=="orders" && $this->router->fetch_method()=="otherBranchRefundOrder"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/orders/otherBranchRefundOrder'); ?>"><i class="icon_table"></i>Other Branch RTO</a></li>
                <li <?php if($this->router->fetch_class()=="orders" && $this->router->fetch_method()=="refund_order"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/orders/refundListing'); ?>"><i class="icon_table"></i>Refund Orders</a></li>
                <li <?php if ($this->router->fetch_method() == "discount_approval") { ?>class="active"<?php } ?>><a href="<?php echo site_url('admin/discount_approval/order'); ?>"><i class="icon_table"></i>Discount Approval</a></li>
                 <?php if ($userGroup == 7 || $userGroup==1 || $userGroup==32) { ?> 
				<li <?php if ($this->router->fetch_method() == "draft_services") { ?>class="active"<?php } ?>><a href="<?php echo site_url('admin/orders/draft_services'); ?>"><i class="icon_table"></i>Draft Services</a></li>
				<?php } 
                    include APPPATH . 'views/diagnosticServices/menu.php';
                    echo admin\diagnosticServices\Menu::showlistItem(['group_id' => _allSession('group_id'), 'id' => _allSession('id')]);
                ?>
            </ul>
        </li>
        <li class="treeview <?php if($menu_open==true){?>menu-open<?php }?>">
            <a href="javascript:void(0)"><i class="icon_document_alt"></i> <span>Reviews Gift</span> <i class="fa fa-angle-right"></i></a>
            <ul class="treeview-menu" <?php if($menu_open==true){?>style="display: block;"<?php }?>>
                <li><a href="<?php echo site_url('voucher/reviewGift'); ?>"><i class="icon_table"></i>Add Gift</a></li>
                <li><a href="<?php echo site_url('voucher/giftHistory'); ?>"><i class="icon_table"></i>History</a></li>
            </ul>
        </li>
        <?php } if( in_array($userId, [509, 2354]) || (in_array(getBranch(), [250, 283, 84, 222, 155, 51, 251, 228, 166, 266,256, 273, 7, 249, 230, 25, 271, 242, 288, 157, 274, 28]) && in_array($userGroup, [2]))) { //1, 2, 5, 7, 8 ?>
        <!-- KRA -->
        <li class="treeview <?php if( strtolower($this->router->fetch_class()) == 'kra' || strtolower($this->router->fetch_class()) == 'expense') { ?>menu-open<?php }?>">
            <a href="javascript:void(0)"><i class="icon_document_alt"></i> <span>KRA</span> <i class="fa fa-angle-right"></i></a>
            <ul class="treeview-menu" <?php if( strtolower($this->router->fetch_class()) == 'kra' || strtolower($this->router->fetch_class()) == 'expense') {?>style="display: block;"<?php }?>>
                <li><a href="<?php echo site_url('admin/kra/daily_cash_list'); ?>"><i class="icon_table"></i>Daily Cash</a></li>
                <!-- <li><a href="<?php echo site_url('admin/kra/grievance'); ?>"><i class="icon_table"></i>Grievance TAT</a></li>
                <li><a href="<?php echo site_url('admin/kra/licenses_noc'); ?>"><i class="icon_table"></i>Licenses/NOC</a></li> -->
                <li><a href="<?php echo site_url('admin/expense/index'); ?>"><i class="icon_table"></i>Expense</a></li>
            </ul>
        </li>
        <?php } if($userGroup==1){
             ?>
        <li <?php if($this->router->fetch_class()=="branch"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/branch/index'); ?>"><i class="icon_table"></i>Branch</a></li>
        <?php } ?>
        <?php  if (in_array($userGroup, [1, 8, 7, 32]) || $userId == '110'){
             ?>
        <li <?php if ($this->router->fetch_method() == "pending_discharge_list") { ?>class="active"<?php } ?>><a href="<?php echo site_url('admin/patient/pending_discharge_list'); ?>"><i class="icon_document_alt"></i>Discharge Pending  (<label id="pendingCountLeftMenu" style="margin-bottom:0; display:inline;">
            <?php 
                $pending_discharge_count = $this->session->userdata('pendingDischargeCount');
                if (!empty($pending_discharge_count) && $pending_discharge_count > 0): 
                    echo $pending_discharge_count;
                else:
                    echo 0;
                endif;
            ?>
        </label>)</a></li>
        <!-- <li <?php if ($this->router->fetch_method() == "referral") { ?>class="active"<?php } ?>><a href="<?php echo site_url('admin/doctor/referral'); ?>"><i class="icon_document_alt"></i>Doctor Referral </a></li> -->
        <?php } ?>  
        <!-- Super admin id 1 Branch Admin id 2 and Pharmacist id 5 -->
        <?php
            if($userGroup==1 || $userGroup==2 || $userGroup==5 || $userGroup==17){
            $menu_open =  false;
               if($this->router->fetch_class()=="medicine" || $this->router->fetch_class()=="medicine_category" || $this->router->fetch_class()=="medicinepayment")
            {
            $menu_open =  true;
            }
            ?>
        <li class="treeview <?php if($menu_open==true){?>menu-open<?php }?>">
            <a href="javascript:void(0)"><i class="icon_document_alt"></i> <span>Medicine/Services</span> <i class="fa fa-angle-right"></i>
            <?php if($countRemainingQuantityOfMedicine>0) { echo "<span class='c-new c-m-left'>New</span>"; } ?>
            </a>
            <ul class="treeview-menu" <?php if($menu_open==true){?>style="display: block;"<?php }?>>
                <li <?php if($this->router->fetch_class()=="medicine"){?>class="active"<?php }?>>
                    <a href="<?php echo site_url('admin/medicine/index'); ?>"><i class="icon_table"></i>
                    Medicine
                    <?php
                        if($countRemainingQuantityOfMedicine>0) { ?>
                    <a href='<?php echo site_url('admin/medicine/remaining_quantity'); ?>' class='custom-pharmacist-link'>
                    <span class='c-pharmacist-noti'>
                    <?php echo $countRemainingQuantityOfMedicine; ?>
                    </span>
                    </a>
                    <?php
                        }
                        ?>
                    </a>
                </li>
                <li <?php if($this->router->fetch_class()=="services"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/services/index'); ?>"><i class="icon_table"></i>Services</a></li>
                <?php if($userGroup==1) { ?>
                <li <?php if($this->router->fetch_class()=="room"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/services/room'); ?>"><i class="icon_table"></i>Therapy Room</a></li>
                <?php } ?>
            </ul>
        </li>
        <?php } ?>
        <!-- Super admin id 1 Branch Admin id 2 and Accountant id 7 -->
        <?php
            if($userGroup==1 || $userGroup==2 || $userGroup==7){
            ?>
        <li <?php if($this->router->fetch_class()=="payment"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/payment/index'); ?>"><i class="icon_table"></i>Payment</a></li>
        <?php
            $menu_open =  false;
                if($this->router->fetch_class()=="expense" || $this->router->fetch_class()=="expense_category")
             {
            	$menu_open =  true;
             } /*
            ?>
        <li class="treeview <?php if($menu_open==true){?>menu-open<?php }?>">
            <a href="javascript:void(0)"><i class="icon_document_alt"></i> <span>Expense</span> <i class="fa fa-angle-right"></i></a>
            <ul class="treeview-menu" <?php if($menu_open==true){?>style="display: block;"<?php }?>>
                <li <?php if($this->router->fetch_class()=="expense"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/expense/index'); ?>"><i class="icon_table"></i>Expense</a></li>
                <li <?php if($this->router->fetch_class()=="expense_category"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/expense_category/index'); ?>"><i class="icon_table"></i>Expense Category</a></li>
            </ul>
        </li>
        <?php */ } ?>
        <!-- Super admin id 1 Branch Admin id 2 -->
        <?php if( in_array($userGroup, [1, 2])){ 
            $menu_open =  false;
            if($this->router->fetch_class()=="feedback" || $this->router->fetch_class()=="fetch_method" || $this->router->fetch_class()=="fetch_method")
            {
            $menu_open =  true;
            }
            ?>
        <li class="treeview <?php if($menu_open==true){?>menu-open<?php }?>">
            <a href="javascript:void(0)"><i class="icon_document_alt"></i> <span>Feedback</span> <i class="fa fa-angle-right"></i></a>
            <ul class="treeview-menu" <?php if($menu_open==true){?>style="display: block;"<?php }?>>
                <li><a href="<?php echo site_url('admin/feedback/patient/therapy'); ?>"><i class="icon_table"></i>Therapy Feedback</a></li>
                <li><a href="<?php echo site_url('admin/feedback/patient/discharge'); ?>"><i class="icon_table"></i>Discharge Feedback</a></li>
                <li><a href="<?php echo site_url('admin/feedback/patient/opd'); ?>"><i class="icon_table"></i>OPD Feedback</a></li>
                <li><a href="<?php echo site_url('admin/feedback/patient/ipd'); ?>"><i class="icon_table"></i>IPD Feedback</a></li>
            </ul>
        </li>
        <?php $menu_open =  false; } ?>
        <?php if($userGroup==1){ ?>
        <li <?php if( $this->router->fetch_method()=="index"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/dutychart/index'); ?>"><i class="icon_table"></i>Duty Chart</a></li>
        <li <?php if( $this->router->fetch_method()=="revenueApproveList"){?>class="active"<?php }?>><a href="<?php echo site_url('homecontroller/revenueApproveList'); ?>"><i class="icon_table"></i>Revenue Status</a></li>
        <?php }elseif($userGroup==15 || $userGroup==2 ){ ?>
        <li <?php if( $this->router->fetch_method()=="index"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/dutychart/index'); ?>"><i class="icon_table"></i>Duty Chart</a></li>
        <?php }
            if($userGroup==23 || $userGroup==1 || $userGroup==8){
            ?>
        <li <?php if($this->router->fetch_class() == "patiententry" && $this->router->fetch_method()=="patient_details"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/patiententry/patient_details'); ?>"><i class="icon_table"></i>Patient Entry</a></li>
         <?php if($userGroup==1){  ?>
         <li class="treeview <?php if($menu_open==true){?>menu-open<?php }?>">
            <a href="javascript:void(0)"><i class="icon_document_alt"></i> <span>Logs</span> <i class="fa fa-angle-right"></i></a>
            <ul class="treeview-menu" <?php if($menu_open==true){?>style="display: block;"<?php }?>>
                <li <?php if($this->router->fetch_class()=="userlogs"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/logs/userlogs'); ?>"><i class="icon_table"></i>User Logs</a></li>
               </ul>
         </li>
        <?php } } if($userGroup==20){ ?>
        <li <?php if($this->router->fetch_class() == "therapy" && $this->router->fetch_method()=="therapy_list"){?>class="active"<?php }?>><a href="<?php echo site_url('admin/therapy/therapy_list'); ?>"><i class="icon_table"></i>Today Therapy List</a></li>
        <?php } 
        }if (in_array($userId, [837, 395, 2455, 509])){ 
        $menu_open = ($this->router->fetch_class() == 'doctor');
        ?>
        <li class="treeview <?php if($menu_open==true){?>menu-open<?php }?>">
            <a href="javascript:void(0)"><i class="icon_document_alt"></i> <span>Doctor Referral</span> <i class="fa fa-angle-right"></i></a>
            <ul class="treeview-menu" <?php if($menu_open==true){?>style="display: block;"<?php }?>>
                <li <?php if ($this->router->fetch_method() == "referral") { ?>class="active"<?php } ?>><a href="<?php echo site_url('admin/doctor/referral'); ?>"><i class="icon_document_alt"></i>Referral </a></li>
                <li <?php if ($this->router->fetch_method() == "shift_branch") { ?>class="active"<?php } ?>><a href="<?php echo site_url('admin/doctor/shift_branch'); ?>"><i class="icon_document_alt"></i>Shift Branch </a></li>
            </ul>
         </li>
        <?php } ?>
        <?php if(in_array($groupId, [35]) || in_array($userId, [2455])) { ?>
            <li <?php if($this->router->fetch_class()=="Discount_approval" && $this->router->fetch_method()=="discountApproveByManager"){ echo 'class="active"'; } ?>><a href="<?php echo site_url('Discount_approval/discountApproveByApprover'); ?>"><i class="icon_tag"></i> Discount Approval</a></li>
        <?php } ?>
    </ul>
</nav>
<!--End of Left Menu//-->
