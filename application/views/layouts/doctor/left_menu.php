<!--Left Menu-->
<?php
$ci =& get_instance();
$ci->load->database();
$doctorId=$this->session->userdata['id'];
$login_type=$this->session->userdata['login_type'];
$ci->load->model('Doctor_model');
// if($login_type=='doctor') {
$getDoctor = $ci->Doctor_model->get_doctor($doctorId);
$getManagerID = $getDoctor['manager_id'];
//}
?>
<nav>
    <ul class="sidebar-menu" data-widget="tree">
        <li class="sidemenu-user-profile d-flex align-items-center mb-10">
            <div class="user-thumbnail">
                <?php
				  if(is_file(APPPATH.'../public/'.$this->session->userdata['file_picture'])&&file_exists(APPPATH.'../public/'.$this->session->userdata['file_picture']))
				   {
				 ?>
					  <img src="<?php echo base_url().'public/'.$this->session->userdata['file_picture']?>" alt="">
				<?php
					}
					else
					{
				?>
					  <img class="border-radius-50" src="<?php echo base_url()?>public/uploads/guru.png">
				<?php
					}
				  ?>
            </div>
            <div class="user-content">
                <h6><?php echo $this->session->userdata['name']?></h6>
                <!--<span>Pro User</span>-->
            </div>
        </li>
        <li <?php if($this->router->fetch_class()=="doctor"){?> class="active" <?php }?>><a href="<?php echo site_url('doctor'); ?>"><i class="icon_lifesaver"></i> <span>Dashboard</span></a></li>
		<?php if($this->session->userdata['login_type']=='doctor'){ ?>
      <!--  -->
      <li class="treeview <?php if($menu_open==true){?>menu-open<?php }?>">
      <a href="javascript:void(0)"><i class="icon_table"></i> <span>Referral List</span> <i class="fa fa-angle-right"></i></a>
      <ul class="treeview-menu" <?php if($menu_open==true){?>style="display: block;"<?php }?>>
       <li <?php if($this->router->fetch_class()=="lead"){?>class="active"<?php }?>><a href="<?php echo site_url('doctor/lead'); ?>"><i class="icon_table"></i>New Request</a></li>
       <?php
       if($getManagerID==0 || $this->session->userdata['group_id']==1) { ?>
         <!-- <li><a href="#"><i class="fa fa-user font-24"></i> <span>Team</span></a></li> -->
         <li <?php if($this->router->fetch_class()=="team"){?> class="active" <?php }?>><a href="<?php echo site_url('doctor/team'); ?>"><i class="fa fa-user font-24"></i> <span>Team</span></a></li>
         <li <?php if($this->router->fetch_class()=="report"){?>class="active"<?php }?>><a href="<?php echo site_url('doctor/report'); ?>"><i class="icon_table"></i>Report</a></li>
       <?php
       }
       ?>
      </ul>
    </li>
    <!--  -->
	<li <?php if($this->router->fetch_method()=="branch_doctor_visit_list"){?>class="active"<?php }?>><a href="<?php echo site_url('doctor/lead/branch_doctor_visit_list'); ?>"><i class="icon_table"></i>Doctor Visit</a></li>	
	<li <?php if($this->router->fetch_method()=="daily_visit"){?>class="active"<?php }?>><a href="<?php echo site_url('doctor/patient/daily_visit'); ?>"><i class="icon_table"></i>My OPD Appointments</a></li>
		<?php } ?>
        <li <?php if($this->router->fetch_class()=="appointment" && $this->router->fetch_method()=="index"){?>class="active"<?php }?>><a href="<?php echo site_url('doctor/appointment/index'); ?>"><i class="icon_table"></i>Today Appoinment</a></li>
	    <li <?php if($this->router->fetch_method()=="appointment_history"){?>class="active"<?php }?>><a href="<?php echo site_url('doctor/appointment/appointment_history'); ?>"><i class="icon_table"></i>Appoinment History </a></li>
	    <li <?php if($this->router->fetch_class()=="patient" && $this->router->fetch_method()=="index"){?>class="active"<?php }?>><a href="<?php echo site_url('doctor/patient/index'); ?>"><i class="icon_table"></i>IPD</a></li>
		<li <?php if($this->router->fetch_method()=="daycare"){?>class="active"<?php }?>><a href="<?php echo site_url('doctor/patient/daycare'); ?>"><i class="icon_table"></i>Day Care</a></li>
		<li <?php if($this->router->fetch_method()=="discharge"){?>class="active"<?php }?>><a href="<?php echo site_url('doctor/patient/discharge'); ?>"><i class="icon_table"></i>Discharge Patient</a></li>
	    <li class="treeview <?php if($menu_open==true){?>menu-open<?php }?>">
			<a href="javascript:void(0)"><i class="icon_document_alt"></i> <span>Discount Approval</span> <i class="fa fa-angle-right"></i></a>
			<ul class="treeview-menu" <?php if($menu_open==true){?>style="display: block;"<?php }?>>
			 <li <?php if($this->router->fetch_class()=="Discount_approval" && $this->router->fetch_method()=="discountApproveByManager"){ echo 'class="active"'; } ?>><a href="<?php echo site_url('Discount_approval/discountApproveByApprover'); ?>"><i class="icon_table"></i> Discount Approval</a></li>
			 <?php /* <li <?php if($this->router->fetch_class()=="discount_approval"){?>class="active"<?php }?>><a href="<?php echo site_url('doctor/discount_approval'); ?>"><i class="icon_table"></i>Patient Discount</a></li> */ ?>
		     <li <?php if($this->router->fetch_class()=="order_discount_approval"){?>class="active"<?php }?>><a href="<?php echo site_url('doctor/discount_approval/order'); ?>"><i class="icon_table"></i>Order Discount</a></li>
			</ul>
		</li>
		<li <?php if ($this->router->fetch_method() == "discount_list") { ?>class="active"<?php } ?>><a href="<?php echo site_url('doctor/orders/discount'); ?>"><i class="icon_table"></i>Discount List</a></li>
		<li <?php if ($this->router->fetch_method() == "refund_approved") { ?>class="active"<?php } ?>><a href="<?php echo site_url('wallet/refund_approved'); ?>"><i class="icon_table"></i>Refund Approval</a></li>

		<li <?php if($this->router->fetch_class()=="dutychart"){?>class="active"<?php }?>><a href="<?php echo site_url('doctor/dutychart'); ?>"><i class="icon_table"></i>Duty Chart</a></li>
		<li <?php if($this->router->fetch_method()=="discharge"){?>class="active"<?php }?>><a href="<?php echo site_url('doctor/patient/patient_visit'); ?>"><i class="icon_table"></i>Patient Visit</a></li>
		  <?php
			 	$menu_open =  false;
				 if($this->router->fetch_class()=="feedback" || $this->router->fetch_class()=="fetch_method" || $this->router->fetch_class()=="fetch_method")
				 {
					$menu_open =  true;
				 }
				?>
			  <li class="treeview <?php if($menu_open==true){?>menu-open<?php }?>">
				<a href="javascript:void(0)"><i class="icon_document_alt"></i> <span>Feedback</span> <i class="fa fa-angle-right"></i></a>
				<ul class="treeview-menu" <?php if($menu_open==true){?>style="display: block;"<?php }?>>
				 <li <?php if($this->router->fetch_class()=="therapy_feedback"){?>class="active"<?php }?>><a href="<?php echo site_url('doctor/feedback/therapy'); ?>"><i class="icon_table"></i>Therapy Feedback</a></li>
				 <li <?php if($this->router->fetch_class()=="discharge_feedback"){?>class="active"<?php }?>><a href="<?php echo site_url('doctor/feedback/discharge'); ?>"><i class="icon_table"></i>Discharge Feedback</a></li>
				</ul>
			</li>

      <li class="treeview <?php if ($menu_open == true) { ?>menu-open<?php } ?>">
  			<a href="javascript:void(0)"><i class="icon_document_alt"></i> <span>VOPD</span> <i class="fa fa-angle-right"></i></a>
  			<ul class="treeview-menu" <?php if ($menu_open == true) { ?>style="display: block;" <?php } ?>>
  				<li <?php if ($this->router->fetch_method() == "index") { ?>class="active" <?php } ?>><a href="<?php echo site_url('doctor/vopd'); ?>"><i class="icon_table"></i>VOPD</a></li>
  				<li <?php if ($this->router->fetch_method() == "confirmed_vopds") { ?>class="active" <?php } ?>><a href="<?php echo site_url('doctor/vopd/confirmed_vopds'); ?>"><i class="icon_table"></i>Closed VOPD</a></li>
  			</ul>
  		</li>

      <?php if($this->session->userdata['group_id'] == 3) { ?>
        <li class="treeview <?php if ($menu_vopd_open == true &&  ($this->router->fetch_method() == "index" || $this->router->fetch_method() == "index")) { ?>menu-open<?php } ?>">
    			<a href="javascript:void(0)"><i class="icon_document_alt"></i> <span>CCM Followup</span> <i class="fa fa-angle-right"></i></a>
    			<ul class="treeview-menu" <?php if ($menu_vopd_open == true) { ?>style="display: block;" <?php } ?>>
    					<li <?php if ($this->router->fetch_class() == "ccmfollowup" && $this->router->fetch_method() == "index") { ?>class="active" <?php } ?>><a href="<?php echo site_url('doctor/ccmfollowup/index'); ?>"><i class="icon_table"></i>Followup</a></li>
          </ul>
    	</li>
		   <!-- <li <?php //if($this->router->fetch_class()=="index"){?>class="active"<?php //}?>><a href="<?php //echo site_url('team/ccmfollowup/index'); ?>"><i class="icon_table"></i><span >CCM Followup</span></a></li> -->
		  <?php } ?>
		   <?php if($this->session->userdata['id'] == 421) { ?>
		   <li <?php if($this->router->fetch_class()=="report"){?>class="active"<?php }?>><a href="<?php echo site_url('doctor/report/doctor_report'); ?>"><i class="icon_table"></i>Report</a></li>
		<?php } ?>
	</ul>
</nav>
<!--End of Left Menu//-->
