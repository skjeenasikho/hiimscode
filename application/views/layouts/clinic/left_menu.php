<!--Left Menu-->
<?php
$groupId=$this->session->userdata('group_id');
$ci =& get_instance();
$ci->load->database();
$ci->load->model('Groups_model');
$getUserGroup = $ci->Groups_model->get_groups($groupId);
?> 
<nav>
    <ul class="sidebar-menu" data-widget="tree">
        <li class="sidemenu-user-profile d-flex align-items-center">
            <div class="user-thumbnail">
					  <img class="border-radius-50" src="<?php echo base_url()?>public/uploads/guru.png">
            </div>
            <div class="user-content">
                <h6><?php echo $this->session->userdata['name']; ?></h6>
				<small><?php echo $getUserGroup['name'] ? '('.$getUserGroup['name'].')'  : ''; ?></small>
            </div>
        </li>
        	<?php if($groupId==25){ ?>
		 <li <?php if($this->router->fetch_class()=="clinicmain" && $this->router->fetch_method()=="index"){ echo	'class="active"'; } ?>>
		   <a href="<?php echo site_url('clinicmain/index'); ?>"><i class="icon_lifesaver"></i> <span>Select Branch</span></a>
		 </li>
		 <?php } ?>
		<?php if($groupId==14){ ?>
		 <li <?php if($this->router->fetch_class()=="clinicmain" && $this->router->fetch_method()=="index"){ echo	'class="active"'; } ?>>
		   <a href="<?php echo site_url('clinicmain/index'); ?>"><i class="icon_lifesaver"></i> <span>Select Branch</span></a>
		 </li>
		  <li <?php if($this->router->fetch_method()=="field_user_list"){ echo	'class="active"'; } ?>>
		   <a href="<?php echo site_url('clinicmain/field_user_list'); ?>"><i class="icon_lifesaver"></i> <span>Field User List</span></a>
		 </li>
		  <li <?php if($this->router->fetch_method()=="therapy_list"){ echo	'class="active"'; } ?>>
		   <a href="<?php echo site_url('clinicmain/therapy_list'); ?>"><i class="icon_lifesaver"></i> <span>Today Therapy List</span></a>
		 </li>
		 <li <?php if($this->router->fetch_method()=="ipd_therapy_list"){ echo	'class="active"'; } ?>>
		   <a href="<?php echo site_url('clinicmain/ipd_therapy_list'); ?>"><i class="icon_lifesaver"></i> <span>Today IPD Therapy List</span></a>
		 </li>
		 <li <?php if($this->router->fetch_method()=="today_therapy_list"){ echo	'class="active"'; } ?>>
		   <a href="<?php echo site_url('clinicmain/today_therapy_list'); ?>"><svg width="30px" height="20px" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg" fill="#fff" stroke="#fff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <title>new-rectangle</title> <g id="Layer_2" data-name="Layer 2"> <g id="invisible_box" data-name="invisible box"> <rect width="48" height="48" fill="none"></rect> </g> <g id="icons_Q2" data-name="icons Q2"> <path d="M44,14H4a2,2,0,0,0-2,2V32a2,2,0,0,0,2,2H44a2,2,0,0,0,2-2V16A2,2,0,0,0,44,14ZM17.3,29H14.8l-3-5-.7-1.3h0V29H8.7V19h2.5l3,5,.6,1.3h.1s-.1-1.2-.1-1.6V19h2.5Zm9.1,0H18.7V19h7.6v2H21.2v1.8h4.4v2H21.2v2.1h5.2Zm10.9,0H34.8l-1-4.8c-.2-.8-.4-1.9-.4-1.9h0s-.2,1.1-.3,1.9L32,29H29.6L26.8,19h2.5l1,4.2a20.1,20.1,0,0,1,.5,2.5h0l.5-2.4,1-4.3h2.3l.9,4.3.5,2.4h0l.5-2.5,1-4.2H40Z"></path> </g> </g> </g></svg><span class='text-light'> Today Therapy List</span></a>
		 </li>
		  <li class="treeview <?php if($menu_open==true){?>menu-open<?php }?>">
            <a href="javascript:void(0)"><i class="icon_document_alt"></i> <span>Settings</span> <i class="fa fa-angle-right"></i></a>
            <ul class="treeview-menu" <?php if($menu_open==true){?>style="display: block;"<?php }?>>
			    <!-- clinic admin only id 1 -->
				  <!-- clinic admin id 1 Branch Admin id 2 and Receptionist id 13 -->
				<li <?php if($this->router->fetch_class()=="therapy"){?>class="active"<?php }?>><a href="<?php echo site_url('clinic/therapy/index'); ?>">- Therapy</a></li>
				<li <?php if($this->router->fetch_class()=="package"){?>class="active"<?php }?>><a href="<?php echo site_url('clinic/package/index'); ?>">- Package</a></li>
           </ul>
        </li>
		<?php } ?>
		<li <?php if($this->router->fetch_method()=="dashboard"){ echo	'class="active"'; } ?>>
		 <a href="<?php echo site_url('clinicmain'); ?>"><i class="icon_lifesaver"></i> <span>Home</span></a>
		 </li>
        <li <?php if($this->router->fetch_method()=="dashboard"){ echo	'class="active"'; } ?>>
		 <a href="<?php echo site_url('clinicmain/dashboard'); ?>"><i class="icon_lifesaver"></i> <span>Dashboard</span></a>
		 </li>
		 <?php if($groupId==16){
                $userEmail = secure_encode($this->session->userdata['email'],'hiims-warehouse-email');
                $url = WAREHOUSE_URL.'/authuser/'.$userEmail;
                ?>
                <li><a href="<?php echo $url; ?>" target="_blank"><i class="icon_lifesaver"></i> Po Request</a></li>
        <?php } ?>

         <?php if($groupId==13 || $groupId==16) { ?>
            <li <?php if($this->router->fetch_method()=="therapy_list_for_reception"){ echo	'class="active"'; } ?>>
              <a href="<?php echo site_url('clinicmain/therapy_list_for_reception'); ?>"><i class="icon_lifesaver"></i> <span>Today Therapy List</span></a>
            </li>
		 <?php  } ?>
		<?php if($groupId!=TPAGROUPID) { ?>  
		<li <?php if($this->router->fetch_class()=="voucher" ){?>class="active"<?php }?>><a href="<?php echo site_url('voucher'); ?>"><i class="icon_table"></i>Voucher</a></li>
        <?php } ?>
		<?php
		 if($groupId!=16){
			$menu_open =  false;
		     if($this->router->fetch_class()=="lead" || $this->router->fetch_method()=="active")
			 {
				$menu_open =  true;
			 }

       $ci =& get_instance();
       $ci->load->database();
       $ci->load->model('Userlead_model');
       $groupID = $this->session->userdata['group_id'];
       $branchID = $this->session->userdata['login_branch'];
       $getActiveLeadsNotification = $ci->Userlead_model->get_branch_active_leads_notifications($branchID);
       $countActiveLeadsNotification = count($getActiveLeadsNotification);
       //echo "Count: ".$countActiveLeadsNotification." Group id: ".$groupID. " Branch id: ".$branchID;
       if($countActiveLeadsNotification>0) {
         $cDisplay = 'display: -webkit-box';
       } else {
         $cDisplay = 'display: flex';
       }
			?>

		  <li class="treeview <?php if($menu_open==true){?>menu-open<?php }?>">
            <a href="javascript:void(0)"><i class="icon_document_alt"></i> <span>Referral Request</span> <i class="fa fa-angle-right"></i>
              <?php if($countActiveLeadsNotification>0) { echo "<span class='c-new'>New</span>"; } ?>
            </a>
            <ul class="treeview-menu" <?php if($menu_open==true){?>style="display: block;"<?php }?>>
				<li <?php if($this->router->fetch_class()=="lead" && $this->router->fetch_method()=="active"){?>class="active"<?php }?>>
          <a href="<?php echo site_url('clinic/lead/active'); ?>" style="<?php echo $cDisplay; ?>"><i class="icon_table"></i>- Active Leads
            <?php
              if($countActiveLeadsNotification>0) {
                echo "<span class='c-count-red'>".$countActiveLeadsNotification."</span>";
              }
            ?>
          </a>
        </li>
				<li <?php if($this->router->fetch_class()=="lead" &&  $this->router->fetch_method()=="confirmed"){?>class="active"<?php }?>><a href="<?php echo site_url('clinic/lead/confirmed'); ?>"><i class="icon_table"></i>- Confirmed Leads</a></li>
			</ul>
        </li>
       	<?php }
		   if($groupId==13 || $groupId==17 || $groupId==14){
		?>
        <li <?php if($this->router->fetch_class()=="registration" && $this->router->fetch_method()=="index"){?>class="active"<?php }?>><a href="<?php echo site_url('clinic/registration/index'); ?>"><i class="icon_table"></i>Registration</a></li>
		 <?php
			$menu_open =  false;
		     if($this->router->fetch_class()=="prebooking" || $this->router->fetch_method()=="active")
			 {
				$menu_open =  true;
			 }
			?>

		  <li class="treeview <?php if($menu_open==true){?>menu-open<?php }?>">
            <a href="javascript:void(0)"><i class="icon_document_alt"></i> <span>Pre Booking</span> <i class="fa fa-angle-right"></i></a>
            <ul class="treeview-menu" <?php if($menu_open==true){?>style="display: block;"<?php }?>>
				 <li <?php if($this->router->fetch_class()=="registration" && $this->router->fetch_method()=="prebooking"){?>class="active"<?php }?>><a href="<?php echo site_url('clinic/registration/prebooking'); ?>"><i class="icon_table"></i>Pre Booking</a></li>
				<li <?php if($this->router->fetch_class()=="prebooking" && $this->router->fetch_method()=="active"){?>class="active"<?php }?>><a href="<?php echo site_url('clinic/prebooking/active'); ?>"><i class="icon_table"></i>- Pre Booking List</a></li>
				<li <?php if($this->router->fetch_class()=="prebooking" &&  $this->router->fetch_method()=="confirmed"){?>class="active"<?php }?>><a href="<?php echo site_url('clinic/prebooking/confirmed'); ?>"><i class="icon_table"></i>- Confirmed List</a></li>
			</ul>
        </li>
		<li class="treeview <?php if($menu_open==true){?>menu-open<?php }?>">
             <a href="javascript:void(0)"><i class="fa fa-gift" aria-hidden="true"></i> <span>Voucher</span> <i class="fa fa-angle-right"></i></a>
            <ul class="treeview-menu" <?php if($menu_open==true){?>style="display: block;"<?php }?>>
                <li><a href="<?php echo site_url('voucher'); ?>"><i class="icon_table"></i>Search</a></li>
                <li><a href="<?php echo site_url('voucher/history'); ?>"><i class="icon_table"></i>History</a></li>
            </ul>
        </li>
		  <?php
		  }
			$menu_open =  false;
		     if($this->router->fetch_class()=="appointment" || $this->router->fetch_class()=="patient" || $this->router->fetch_method()=="daycare" || $this->router->fetch_method()=="search")
			 {
				$menu_open =  true;
			 }
			?>
		 <li class="treeview <?php if($menu_open==true){?>menu-open<?php }?>">
            <a href="javascript:void(0)"><i class="icon_document_alt"></i> <span>Patient</span> <i class="fa fa-angle-right"></i></a>
            <ul class="treeview-menu" <?php if($menu_open==true){?>style="display: block;"<?php }?>>
			<?php if($groupId==TPAGROUPID){ ?>
    			<li <?php if ($this->router->fetch_method() == "tpa_opd") { ?>class="active"<?php } ?>><a href="<?php echo site_url('clinic/appointment/tpa_opd'); ?>"><i class="icon_table"></i>- TPA OPD</a></li>	
			    <li <?php if ($this->router->fetch_method() == "tpa") { ?>class="active"<?php } ?>><a href="<?php echo site_url('clinic/patient/tpa'); ?>"><i class="icon_table"></i>- TPA IPD</a></li>
    			<li <?php if($this->router->fetch_method()=="tpa_discharge_list"){?>class="active"<?php }?>><a href="<?php echo site_url('clinic/patient/tpa_discharge_list'); ?>"><i class="icon_table"></i>- Discharge List</a></li>
    			<?php } ?>
				<?php if($groupId!=TPAGROUPID){ ?>
				<li <?php if($this->router->fetch_class()=="appointment"){?>class="active"<?php }?>><a href="<?php echo site_url('clinic/appointment/index'); ?>"><i class="icon_table"></i>- OPD</a></li>
				<li <?php if($this->router->fetch_class()=="patient" && $this->router->fetch_method()=="index"){?>class="active"<?php }?>><a href="<?php echo site_url('clinic/patient/index'); ?>"><i class="icon_table"></i>- IPD</a></li>
				<li <?php if($this->router->fetch_method()=="daycare"){?>class="active"<?php }?>><a href="<?php echo site_url('clinic/patient/daycare'); ?>"><i class="icon_table"></i>- Day Care</a></li>
				<li <?php if($this->router->fetch_method()=="discharge_list"){?>class="active"<?php }?>><a href="<?php echo site_url('clinic/patient/discharge_list'); ?>"><i class="icon_table"></i>- Discharge List</a></li>
				
				<?php if($groupId==14){ ?>
				<li <?php if($this->router->fetch_method()=="payment_detail"){?>class="active"<?php }?>><a href="<?php echo site_url('clinic/patient/payment_detail'); ?>"><i class="icon_table"></i>- Payment Recieve List</a></li>
				<?php } ?>
				<li <?php if($this->router->fetch_method()=="discount_approval"){?>class="active"<?php }?>><a href="<?php echo site_url('clinic/discount_approval'); ?>"><i class="icon_table"></i>- Discount Approval</a></li>
				<li <?php if($this->router->fetch_class()=="wallet" && $this->router->fetch_method()=="refund_approved"){ echo 'class="active"'; } ?>><a href="<?php echo site_url('wallet/refund_approved'); ?>"><i class="icon_table"></i>- Refund Approval</a></li>
				<li <?php if($this->router->fetch_method()=="get_file_status"){?>class="active"<?php }?>><a href="<?php echo site_url('clinic/appointment/get_file_status'); ?>"><i class="icon_table"></i>- File Status</a></li>
				<?php if(in_array($groupId, [20, 8, 1, 32, 13, 16]) || $userId == '110') { ?>
					<li <?php if($this->router->fetch_method() == "therapy_tracker") { ?>class="active"<?php } ?>><a href="<?php echo site_url('admin/patient/therapy_tracker'); ?>"><i class="icon_table"></i>- Therapy Tracker</a></li>
				<?php } ?>
				<?php } ?>
			</ul>
        </li>
        <li <?php if($this->router->fetch_class()=="report"){?>class="active"<?php }?>><a href="<?php echo site_url('clinic/report/index'); ?>"><i class="icon_table"></i>Report</a></li>
        <!-- Super admin id 1 Branch Admin id 2 -->
	     <?php if($groupId!=13 && $groupId!=TPAGROUPID){ ?>
		  <?php if($groupId!=16){ ?>
		   <li <?php if($this->router->fetch_class()=="doctor"){?>class="active"<?php }?>><a href="<?php echo site_url('clinic/doctor/index'); ?>"><i class="icon_table"></i>Doctor</a></li>
		   <li <?php if($this->router->fetch_class()=="nurse"){?>class="active"<?php }?>><a href="<?php echo site_url('clinic/nurse/index'); ?>"><i class="icon_table"></i>Nurse</a></li>
		   <?php } ?>
		<?php
		 	$menu_open =  false;
		     if($this->router->fetch_class()=="medicine" || $this->router->fetch_class()=="medicine_category" || $this->router->fetch_class()=="medicinepayment")
			 {
				$menu_open =  true;
			 }
			?>
		<li class="treeview <?php if($menu_open==true){?>menu-open<?php }?>">
            <a href="javascript:void(0)"><i class="icon_document_alt"></i> <span>Medicine</span> <i class="fa fa-angle-right"></i></a>
            <ul class="treeview-menu" <?php if($menu_open==true){?>style="display: block;"<?php }?>>
				<li <?php if($this->router->fetch_class()=="medicine"){?>class="active"<?php }?>><a href="<?php echo site_url('clinic/medicine/index'); ?>"><i class="icon_table"></i>Medicine</a></li>
			</ul>
        </li>
		 <?php
		    $menu_open =  false;
		     if($this->router->fetch_class()=="orders")
			   {
				$menu_open =  true;
			   }
			?>
			<li class="treeview <?php if($menu_open==true){?>menu-open<?php }?>">
            <a href="javascript:void(0)"><i class="icon_document_alt"></i> <span>Orders</span> <i class="fa fa-angle-right"></i></a>
            <ul class="treeview-menu" <?php if($menu_open==true){?>style="display: block;"<?php }?>>
				<li <?php if($this->router->fetch_class()=="status"){?>class="active"<?php }?>><a href="<?php echo site_url('clinic/orders/status'); ?>"><i class="icon_table"></i>Order Status</a></li>
				<li <?php if($this->router->fetch_class()=="orders" && $this->router->fetch_method()=="index"){?>class="active"<?php }?>><a href="<?php echo site_url('clinic/orders/index'); ?>"><i class="icon_table"></i>All Orders</a></li>
				<li <?php if($this->router->fetch_class()=="orders" && $this->router->fetch_method()=="open_free_medicine"){?>class="active"<?php }?>><a href="<?php echo site_url('clinic/orders/open_free_medicine'); ?>"><i class="icon_table"></i>Open Free Medicine</a></li>
				<li <?php if($this->router->fetch_class()=="orders" && $this->router->fetch_method()=="create_order"){?>class="active"<?php }?>><a href="<?php echo site_url('clinic/orders/create_order'); ?>"><i class="icon_table"></i>Create Orders</a></li>
				<li <?php if($this->router->fetch_class()=="orders" && $this->router->fetch_method()=="pending"){?>class="active"<?php }?>><a href="<?php echo site_url('clinic/orders/pending'); ?>"><i class="icon_table"></i>Pending Orders</a></li>
				<li <?php if($this->router->fetch_class()=="orders" && $this->router->fetch_method()=="otherBranchRefundOrder"){?>class="active"<?php }?>><a href="<?php echo site_url('clinic/orders/otherBranchRefundOrder'); ?>"><i class="icon_table"></i>Other Branch RTO</a></li>
				<li <?php if($this->router->fetch_class()=="orders" && $this->router->fetch_method()=="refund_order"){?>class="active"<?php }?>><a href="<?php echo site_url('clinic/orders/refundListing'); ?>"><i class="icon_table"></i>Refund Orders</a></li>
				<li <?php if ($this->router->fetch_method() == "discount_approval") { ?>class="active"<?php } ?>><a href="<?php echo site_url('clinic/discount_approval/order'); ?>"><i class="icon_table"></i>Discount Approval</a></li>
			    <?php if ($groupId == 25) { ?>
				<li <?php if ($this->router->fetch_method() == "draft_services") { ?>class="active"<?php } ?>><a href="<?php echo site_url('clinic/orders/draft_services'); ?>"><i class="icon_table"></i>Draft Services</a></li>
				<?php } ?>
			</ul>
        </li>

		<li class="treeview <?php if($menu_open==true){?>menu-open<?php }?>">
            <a href="javascript:void(0)"><i class="icon_document_alt"></i> <span>Reviews Gift</span> <i class="fa fa-angle-right"></i></a>
			<ul class="treeview-menu" <?php if($menu_open==true){?>style="display: block;"<?php }?>>
				<li><a href="<?php echo site_url('voucher/reviewGift'); ?>"><i class="icon_table"></i>Add Gift</a></li>
				<li><a href="<?php echo site_url('voucher/giftHistory'); ?>"><i class="icon_table"></i>History</a></li>
			</ul>
		</li>

   <?php } ?>
   <?php if($groupId==13){ ?>
 <li <?php if($this->router->fetch_class()=="room"){?>class="active"<?php }?>><a href="<?php echo site_url('clinic/room/index'); ?>"><i class="icon_table"></i>Room</a></li>
		   <?php
			 $menu_open =  false;
		     if($this->router->fetch_class()=="beds")
			   {
				$menu_open =  true;
			   }
			?>
			<li class="treeview <?php if($menu_open==true){?>menu-open<?php }?>">
            <a href="javascript:void(0)"><i class="icon_document_alt"></i> <span>Beds</span> <i class="fa fa-angle-right"></i></a>
            <ul class="treeview-menu" <?php if($menu_open==true){?>style="display: block;"<?php }?>>
				<li <?php if($this->router->fetch_class()=="beds"){?>class="active"<?php }?>><a href="<?php echo site_url('clinic/beds/index'); ?>"><i class="icon_table"></i>Beds</a></li>
				<li <?php if($this->router->fetch_class()=="beds" && $this->router->fetch_method()=="cleaning"){?>class="active"<?php }?>><a href="<?php echo site_url('clinic/beds/cleaning'); ?>"><i class="icon_table"></i>Under Cleaning</a></li>
			</ul>
        </li>
 <?php } ?>
  <?php if($groupId==16){ ?>
				<li <?php if($this->router->fetch_class()=="branchstock"){?>class="active"<?php }?>><a href="<?php echo site_url('clinic/medicine/branchstock'); ?>"><i class="icon_table"></i> Stock/Medicine</a></li>
                <?php } ?>
	</ul>
</nav>
<!--End of Left Menu//-->
