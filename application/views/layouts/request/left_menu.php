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
					  <img class="border-radius-50" src="<?php echo base_url()?>public/uploads/guru-manish-ji.png">
				<?php		
					}
				  ?>
            </div>
            <div class="user-content">
                <h6><?php echo $this->session->userdata['name']; ?></h6>
                <!--<span>Pro User</span>-->
            </div>
        </li>
		 <li <?php if($this->router->fetch_class()=="request"){?> class="active" <?php }?>><a href="<?php echo site_url('request'); ?>"><i class="icon_lifesaver"></i> <span>Dashboard</span></a></li>
		<li <?php if($this->router->fetch_class()=="lead"){?>class="active"<?php }?>><a href="<?php echo site_url('request/lead'); ?>"><i class="icon_table"></i>New Request</a></li>
        <?php if($this->session->userdata['group_id']==1 ){ ?>	
         <li <?php if($this->router->fetch_class()=="team"){?> class="active" <?php }?>><a href="<?php echo site_url('request/team'); ?>"><i class="fa fa-user font-24"></i> <span>Team</span></a></li>
		 <li <?php if($this->router->fetch_class()=="report"){?>class="active"<?php }?>><a href="<?php echo site_url('request/report'); ?>"><i class="icon_table"></i>Report</a></li>
		 <?php } ?> 
</nav>
<!--End of Left Menu//-->