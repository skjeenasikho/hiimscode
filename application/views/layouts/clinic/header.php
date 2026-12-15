<!doctype html>
<html lang="en">


<head>
    <meta charset="UTF-8">
    <meta name="description" content="">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="base_url" content="<?= base_url('/'); ?>">
    <meta name="<?= $this->security->get_csrf_token_name() ?>" content="<?= $this->security->get_csrf_hash() ?>">
    <!-- The above 4 meta tags *must* come first in the head; any other head content must come *after* these tags -->

    <!-- Title -->
    <title>HIIMS Admin</title>

    <!-- Favicon -->
    <link rel="icon" href="<?php echo base_url(); ?>public/riktheme/img/core-img/fav.jpg">

    <!-- Master Stylesheet [If you remove this CSS file, your file will be broken undoubtedly.] -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>public/riktheme/style.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>public/css/custom.css">    
    
    <link rel="stylesheet" href="<?php echo base_url(); ?>public/datepicker/jquery-ui.css">
	<script src="<?php echo base_url(); ?>public/datepicker/jquery-1.10.2.js"></script>
    <script src="<?php echo base_url(); ?>public/datepicker/jquery-ui.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/js/select2.min.js"></script>
	<link rel="stylesheet" href="<?php echo base_url(); ?>public/riktheme/css/default-assets/datatables.bootstrap4.css">
	 <link rel="stylesheet" href="<?php echo base_url(); ?>public/riktheme/css/default-assets/responsive.bootstrap4.css">	 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.css"/>
    <script src="<?php echo base_url(); ?>public/js/warehousesocketapi.js?v=1"></script>
	<?php 
      if($this->session->userdata('user_type')=='request'){
		  $this->session->sess_destroy();
		  redirect('admin/login/index');	 
	  } 	
	 $userGroupID=$this->session->userdata('group_id');
		$group=array(13,14,16,18,25,TPAGROUPID);
		if (!in_array($userGroupID, $group)){
			 $this->session->sess_destroy();
		     redirect('admin/login/index');	
		}	
         $branchId=$this->session->userdata('login_branch');
		 $clinicmain=$this->router->fetch_class();
		if($branchId==0 && $clinicmain!='clinicmain' && $userGroupID != TPAGROUPID){
			 $this->session->set_flashdata('warning', 'Please select Branch First');
		     redirect('clinicmain');
	   }	
	  
	?>
</head>

<body>
    <!-- Preloader -->
    <div id="preloader" class="hiims-loader">
	   <div class="spinner-border m-2" role="status"><span class="sr-only">Loading...</span></div>
	</div>

    <!-- ======================================
    ******* Page Wrapper Area Start **********
    ======================================= -->
    <div class="ecaps-page-wrapper">
        <!-- Sidemenu Area -->
        <?php if(segment(1) !== 'doctor' && segment(2) !== 'PatientInitialForm'){ ?>
        <div class="ecaps-sidemenu-area">
            <!-- Desktop Logo -->
            <div class="ecaps-logo mb-3">
                <a href="<?php echo site_url('clinicmain'); ?>"><img class="desktop-logo" src="<?php echo base_url(); ?>public/uploads/shuddhi_img.png" alt="Shuddhi"> <img class="small-logo" src="<?php echo base_url(); ?>public/uploads/hiims-logo.png" alt="Shuddhi"></a>
		    </div>

            <!-- Side Nav -->
            <div class="ecaps-sidenav" id="ecapsSideNav">
                <!-- Side Menu Area -->
                <div class="side-menu-area">
                    <!-- Sidebar Menu -->
                    <?php
					   include("left_menu.php"); 
					?>
                </div>
            </div>
        </div>

        <!-- Page Content -->
        <div class="ecaps-page-content">
            <!-- Top Header Area -->
            <header class="top-header-area d-flex align-items-center justify-content-between">
                <div class="left-side-content-area d-flex align-items-center">
                    <!-- Mobile Logo -->
                    <div class="mobile-logo mr-3 mr-sm-4">
                        <?php
							 $this->CI =& get_instance(); 
							 $this->CI->load->database();  
							 $this->CI->load->model('Company_model'); 
							 $dataArr = $this->CI->Company_model->get_all_company(); 
							 $file_company_logo = $dataArr[0]['file_company_logo'];
                          if(is_file(APPPATH.'../public/'.$file_company_logo)&&file_exists(APPPATH.'../public/'.$file_company_logo))
							{
						    ?>
						     <a href="<?php echo site_url('clinic'); ?>"><img src="<?php echo base_url().'public/'.$file_company_logo?>"></a>
						    <?php
							}
							else
							{
						    ?>
						     <a href="<?php echo site_url('clinic'); ?>"><img src="<?php echo base_url(); ?>public/uploads/shuddhi_logo.png" alt="Shuddhi"></a>
						    <?php		
							}
						    ?>
                    </div>

                    <!-- Triggers -->
                    <div class="ecaps-triggers mr-1 mr-sm-3">
                        <div class="menu-collasped" id="menuCollasped">
                            <i class="zmdi zmdi-menu"></i>
                        </div>
                        <div class="mobile-menu-open" id="mobileMenuOpen">
                            <i class="zmdi zmdi-menu"></i>
                        </div>
                    </div>
                     <!-- Left Side Nav -->
                   <ul class="left-side-navbar d-flex mt-3">
                        <li class="hide-phone app-search mr-15">
						<?php echo form_open_multipart('clinic/search/index',array("class"=>"form-horizontal d-flex justify-content-center")); ?>
                                <div class="form-group">
                                <input name="search" type="text" placeholder="Search..." value="<?php echo $this->input->post('search'); ?>" class="form-control" required> 
                                </div>
                               <select name="select_option" class="form-control select-group ml-1 mr-1" required>
								  <option value="">Choose...</option>
								  <option value="uhid" <?php if($this->input->post('select_option')=='uhid') echo 'selected'; ?>>UHID</option>
								  <option value="phone" <?php if($this->input->post('select_option')=='phone') echo 'selected'; ?>>Contact No</option>
								  <option value="patient_name" <?php if($this->input->post('select_option')=='patient_name') echo 'selected'; ?>>Patient Name</option>
								  <option value="order_number" <?php if($this->input->post('select_option')=='order_number') echo 'selected'; ?>>Order Number</option>
							   </select>
                                <button type="submit" class="mr-0 button-design" ><i class="fa fa-search"></i></button>
                            <?php echo form_close(); ?>
                        </li>
                    </ul>
                </div>

                <div class="right-side-navbar d-flex align-items-center justify-content-end">
                    <marquee scrollamount="3" style="color:red">Area updation is mandatory in case of revisited patient</marquee>
					<div class="login_branch">
 					<?php  $this->CI->load->model('Users_model');
						   $dataArrBracnh = $this->CI->Users_model->get_users_branch();
						   echo $dataArrBracnh['name'];
					?>
					</div>
                    <!-- Mobile Trigger -->
                    <div class="right-side-trigger" id="rightSideTrigger">
                        <i class="ti-align-left"></i>
                    </div>

                    <!-- Top Bar Nav -->
                    <?php
					   include("topbarnav.php");
					?>
                </div>
            </header>

            <?php } ?>

            <!-- Main Content Area -->
            <div class="main-content">
                <div class="container-fluid">
				<?php if($this->session->flashdata('success')){ ?>
					<div class="alert alert-success text-center"><?php echo $this->session->flashdata('success'); ?></div>
				<?php }else if($this->session->flashdata('error')){  ?>
					<div class="alert alert-danger text-center"><?php echo $this->session->flashdata('error'); ?></div>
				<?php }else if($this->session->flashdata('warning')){  ?>
					<div class="alert alert-warning text-center"><?php echo $this->session->flashdata('warning'); ?></div>
				<?php } ?>
								
                