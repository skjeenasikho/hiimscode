<!doctype html>
<html lang="en">


<head>
    <meta charset="UTF-8">
    <meta name="description" content="">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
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
	 
	<?php 	
	  if($this->session->userdata('user_type')=='request'){
		  $this->session->sess_destroy();
		  redirect('admin/login/index');	 
	  }
	  $userGroupID=$this->session->userdata('group_id'); 
		$group=array(3,4,10,11,12);
		if (in_array($userGroupID, $group)) {
			 $this->session->sess_destroy();
		     redirect('admin/login/index');	
		}

		if ($userGroupID==13 || $userGroupID==14 || $userGroupID==16){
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
        <div >
            <!-- Desktop Logo -->
           

            

        <!-- Page Content -->
        <div class="">
            <!-- Top Header Area -->
            <header class="">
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
						     <a href="<?php echo site_url('homecontroller'); ?>"><img src="<?php echo base_url().'public/'.$file_company_logo?>"></a>
						    <?php
							}
							else
							{
						    ?>
						     <a href="<?php echo site_url('homecontroller'); ?>"><img src="<?php echo base_url(); ?>public/uploads/hiims-logo.png" alt="Mobile Logo"></a>
						    <?php		
							}
						    ?>
                    </div>

                    
                </div>

                <div class="right-side-navbar d-flex align-items-center justify-content-end">
                    <!-- Mobile Trigger -->
                    

                    <!-- Top Bar Nav -->
                    
                </div>
            </header>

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
								
                
<?php
include("./application/views/".$_view.".php"); 
include("footer.php");
 ?>
