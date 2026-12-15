<!--Left Menu-->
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
                <h6><?php echo $this->session->userdata['name']; ?></h6>
                <!--<span>Pro User</span>-->
            </div>
        </li>
		 <li <?php if($this->router->fetch_class()=="team"){?> class="active" <?php }?>><a href="<?php echo site_url('team'); ?>"><i class="icon_lifesaver"></i> <span>Dashboard</span></a></li>
		 <li <?php $back = urlencode(base_url($_SERVER['REDIRECT_URL'])) ; if($this->router->fetch_class()=="FollowLeadsReact" && $this->router->fetch_method()=="index"){?>class="active"<?php }?>><a href="<?php echo site_url('team/FollowLeadsReact'); ?>"><i class="icon_phone"></i>Follow Up Leads</a></li>
		  <?php
			$menu_open =  false;
		     if($this->router->fetch_class()=="prebooking" || $this->router->fetch_method()=="active" || $this->router->fetch_method()=="confirmed" )
			 {
				$menu_open =  true;
			 }
			?>
			 <li <?php if($this->router->fetch_method()=="list"){?>class="active"<?php }?>><a href="<?php echo site_url('team/patient/list'); ?>"><i class="icon_table"></i>Patient</a></li>
		  <li class="treeview <?php if($menu_open==true){?>menu-open<?php }?>">
            <a href="javascript:void(0)"><i class="icon_document_alt"></i> <span>Pre Booking</span> <i class="fa fa-angle-right"></i></a>
            <ul class="treeview-menu" <?php if($menu_open==true){?>style="display: block;"<?php }?>>
				 <li <?php if($this->router->fetch_class()=="prebooking" && $this->router->fetch_method()=="index"){?>class="active"<?php }?>><a href="<?php echo site_url('team/prebooking'); ?>"><i class="icon_table"></i>Pre Booking</a></li>
				<li <?php if($this->router->fetch_class()=="prebooking" && $this->router->fetch_method()=="active"){?>class="active"<?php }?>><a href="<?php echo site_url('team/prebooking/active'); ?>"><i class="icon_table"></i>- OPD Active List</a></li>
				<li <?php if($this->router->fetch_class()=="prebooking" && $this->router->fetch_method()=="ipd_active"){?>class="active"<?php }?>><a href="<?php echo site_url('team/prebooking/ipd_active'); ?>"><i class="icon_table"></i>- IPD Active List</a></li>
				<li <?php if($this->router->fetch_class()=="prebooking" &&  $this->router->fetch_method()=="confirmed"){?>class="active"<?php }?>><a href="<?php echo site_url('team/prebooking/confirmed'); ?>"><i class="icon_table"></i>- Confirmed List</a></li>
			</ul>
        </li>

        <?php
    		$menu_vopd_open =  false;
    		if ($this->router->fetch_class() == "vopd") {
    			$menu_vopd_open = true;
    		}
    		?>
    		<li class="treeview <?php if ($menu_vopd_open == true &&  ($this->router->fetch_method() == "create" || $this->router->fetch_method() == "index")) { ?>menu-open<?php } ?>">
    			<a href="javascript:void(0)"><i class="icon_document_alt"></i> <span>Lead & VOPD</span> <i class="fa fa-angle-right"></i></a>
    			<ul class="treeview-menu" <?php if ($menu_vopd_open == true) { ?>style="display: block;" <?php } ?>>
    				<?php if ($this->session->userdata['group_id'] != 19) { ?>
    					<li <?php if ($this->router->fetch_class() == "vopd" && $this->router->fetch_method() == "create") { ?>class="active" <?php } ?>><a href="<?php echo site_url('team/vopd/create'); ?>"><i class="icon_table"></i>Lead Booking</a></li>
              <li <?php if ($this->router->fetch_class() == "vopd" &&  $this->router->fetch_method() == "index") { ?>class="active" <?php } ?>><a href="<?php echo site_url('team/vopd/'); ?>"><i class="icon_table"></i>- VOPD List</a></li>
              <li <?php if ($this->router->fetch_class() == "vopd" &&  $this->router->fetch_method() == "followup") { ?>class="active" <?php } ?>><a href="<?php echo site_url('team/vopd/followup'); ?>"><i class="icon_table"></i>- Followup</a></li>
            <?php } ?>

            <?php if ($this->session->userdata['group_id'] == 19) { ?>
                  <li <?php if ($this->router->fetch_class() == "vopd" &&  $this->router->fetch_method() == "vopd_paymant_unpaid") { ?>class="active" <?php } ?>><a href="<?php echo site_url('team/vopd/vopd_paymant_unpaid'); ?>"><i class="icon_table"></i>- Payment Unpaid</a></li> <!-- - VOPD List -->
                    <li <?php if ($this->router->fetch_class() == "vopd" &&  $this->router->fetch_method() == "vopd_paymant_paid") { ?>class="active" <?php } ?>><a href="<?php echo site_url('team/vopd/vopd_paymant_paid'); ?>"><i class="icon_table"></i>- Payment Paid</a></li>
            <?php } ?>
            <?php //if ($this->session->userdata['group_id'] == 11) { ?>
		                  <!-- <li <?php //if($this->router->fetch_class()=="vopd_report"){?>class="active"<?php //}?>><a href="<?php //echo site_url('team/report/vopd_report'); ?>"><i class="icon_table"></i><span >Report</span></a></li> -->
		        <?php //} ?>
          </ul>
    	</li>
      <?php if($this->session->userdata['group_id'] == 11) { ?>
        <li class="treeview <?php if ($menu_vopd_open == true &&  ($this->router->fetch_method() == "index" || $this->router->fetch_method() == "index")) { ?>menu-open<?php } ?>">
    			<a href="javascript:void(0)"><i class="icon_document_alt"></i> <span>CCM Followup</span> <i class="fa fa-angle-right"></i></a>
    			<ul class="treeview-menu" <?php if ($menu_vopd_open == true) { ?>style="display: block;" <?php } ?>>
    					<li <?php if ($this->router->fetch_class() == "ccmfollowup" && $this->router->fetch_method() == "index") { ?>class="active" <?php } ?>><a href="<?php echo site_url('team/ccmfollowup/index_new'); ?>"><i class="icon_table"></i>Followup</a></li>
              <li <?php if ($this->router->fetch_class() == "ccmfollowup" &&  $this->router->fetch_method() == "pending_followup") { ?>class="active" <?php } ?>><a href="<?php echo site_url('team/ccmfollowup/pending_followup_new'); ?>"><i class="icon_table"></i>- Pending Followup</a></li>
              <!-- li <?php //if ($this->router->fetch_class() == "ccmfollowup" &&  $this->router->fetch_method() == "ccm_followup_report") { ?>class="active" <?php //} ?>><a href="<?php //echo site_url('team/ccmfollowup/ccm_followup_report'); ?>"><i class="icon_table"></i>- Report</a></li-->
          </ul>
    	</li>
		   <!-- <li <?php //if($this->router->fetch_class()=="index"){?>class="active"<?php //}?>><a href="<?php //echo site_url('team/ccmfollowup/index'); ?>"><i class="icon_table"></i><span >CCM Followup</span></a></li> -->
		  <?php } ?>
    	<?php if($this->session->userdata['group_id'] == 11 || $this->session->userdata['group_id'] == 12 || $this->session->userdata['group_id'] == 19) { ?>
		   <li <?php if($this->router->fetch_class()=="vopd_report"){?>class="active"<?php }?>><a href="<?php echo site_url('team/report/vopd_report'); ?>"><i class="icon_table"></i><span >VOPD Report</span></a></li>
		<?php } ?>
		<?php if($this->session->userdata['group_id']==11){ ?>
        <li <?php if($this->router->fetch_class()=="appointment"){?>class="active"<?php }?>><a href="<?php echo site_url('team/appointment/index'); ?>"><i class="icon_table"></i>OPD follow up</a></li>
	    <li <?php if($this->router->fetch_class()=="patient" && $this->router->fetch_method()=="index"){?>class="active"<?php }?>><a href="<?php echo site_url('team/patient/index'); ?>"><i class="icon_table"></i>IPD follow up</a></li>
		<li <?php if($this->router->fetch_method()=="daycare"){?>class="active"<?php }?>><a href="<?php echo site_url('team/patient/daycare'); ?>"><i class="icon_table"></i>Day Care follow up</a></li>
		<li <?php if($this->router->fetch_method()=="report"){?>class="active"<?php }?>><a href="<?php echo site_url('team/report/index'); ?>"><i class="icon_table"></i>report follow up</a></li>
		<li <?php if($this->router->fetch_class()=="lead" && $this->router->fetch_method()=="index"){?>class="active"<?php }?>><a href="<?php echo site_url('team/lead/index'); ?>"><i class="icon_table"></i>Assign Lead</a></li>
		<li <?php if($this->router->fetch_class()=="lead" && $this->router->fetch_method()=="close"){?>class="active"<?php }?>><a href="<?php echo site_url('team/lead/close'); ?>"><i class="icon_table"></i>Close Lead</a></li>
		<?php }
		if($this->session->userdata['group_id']==10){ ?>
         <li <?php if($this->router->fetch_class()=="agentlead" && $this->router->fetch_method()=="index"){?>class="active"<?php }?>><a href="<?php echo site_url('team/agentlead/index'); ?>"><i class="icon_table"></i>Agent lead</a></li>
		 <li <?php if($this->router->fetch_class()=="agentlead" && $this->router->fetch_method()=="close"){?>class="active"<?php }?>><a href="<?php echo site_url('team/agentlead/close'); ?>"><i class="icon_table"></i>Agent Closed lead</a></li>
		<?php }   ?>

		 <?php if($this->session->userdata['group_id'] == 11) { ?>
      	  <li <?php if ($this->router->fetch_class() == "report" && $this->router->fetch_method() == "index") { ?>class="active" <?php } ?>><a href="<?php echo site_url('team/report/agent_report'); ?>"><i class="icon_table"></i>Report</a></li>
      	<?php } ?>
      	
	</ul>
</nav>
<!--End of Left Menu//-->
