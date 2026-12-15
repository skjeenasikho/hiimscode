<!doctype html>
<html lang="en">


<head>
   <meta charset="UTF-8">
   <meta name="description" content="">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
   <!-- The above 4 meta tags *must* come first in the head; any other head content must come *after* these tags -->

   <!-- Title -->
   <title>Team Admin</title>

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
   <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.css">
   <script src="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.js"></script>
   <?php
   $userGroupID = $this->session->userdata('group_id');
   $group = array(10, 11, 12, 14);
   // if (!in_array($userGroupID, $group)) {
   //    $this->session->sess_destroy();
   //    redirect('team/login/index');
   // }
   ?>
</head>

<body>
   <div class="container">
      <?php
      $this->CI = &get_instance();
      $this->CI->load->database();
      ?>
      <div class="mt-3">
      <?php if ($this->session->flashdata('success')) { ?>
         <div class="alert alert-success text-center"><?php echo $this->session->flashdata('success'); ?></div>
      <?php } else if ($this->session->flashdata('error')) {  ?>
         <div class="alert alert-danger text-center"><?php echo $this->session->flashdata('error'); ?></div>
      <?php } else if ($this->session->flashdata('warning')) {  ?>
         <div class="alert alert-warning text-center"><?php echo $this->session->flashdata('warning'); ?></div>
      <?php } ?>
      <?php
      $this->session->unset_userdata('error');
      $this->session->unset_userdata('warning');
      $this->session->unset_userdata('success');
      ?>
      </div>
      <?php include("./application/views/" . $_view . ".php"); ?>
   </div>
</body>

<?php include("public/js/team_customjs.php");  ?>
<!-- Must needed plugins to the run this Template -->
<script src="<?php echo base_url(); ?>public/riktheme/js/jquery.min.js"></script>
<script src="<?php echo base_url(); ?>public/riktheme/js/popper.min.js"></script>
<script src="<?php echo base_url(); ?>public/riktheme/js/bootstrap.min.js"></script>
<script src="<?php echo base_url(); ?>public/riktheme/js/bundle.js"></script>

<!-- Active JS -->
<script src="<?php echo base_url(); ?>public/riktheme/js/default-assets/fullscreen.js"></script>
<script src="<?php echo base_url(); ?>public/riktheme/js/default-assets/active.js"></script>

<!-- These plugins only need for the run this page -->
<script src="<?php echo base_url(); ?>public/riktheme/js/default-assets/dashboard-chat.js"></script>

<!-- These plugins only need for the run this page -->
<script src="<?php echo base_url(); ?>public/riktheme/js/default-assets/jquery.datatables.min.js"></script>
<script src="<?php echo base_url(); ?>public/riktheme/js/default-assets/datatables.bootstrap4.js"></script>
<script src="<?php echo base_url(); ?>public/riktheme/js/default-assets/datatable-responsive.min.js"></script>
<script src="<?php echo base_url(); ?>public/riktheme/js/default-assets/responsive.bootstrap4.min.js"></script>
<script src="<?php echo base_url(); ?>public/riktheme/js/default-assets/datatable-button.min.js"></script>
<script src="<?php echo base_url(); ?>public/riktheme/js/default-assets/button.bootstrap4.min.js"></script>
<script src="<?php echo base_url(); ?>public/riktheme/js/default-assets/button.html5.min.js"></script>
<script src="<?php echo base_url(); ?>public/riktheme/js/default-assets/button.flash.min.js"></script>
<script src="<?php echo base_url(); ?>public/riktheme/js/default-assets/button.print.min.js"></script>
<script src="<?php echo base_url(); ?>public/riktheme/js/default-assets/datatables.keytable.min.js"></script>
<script src="<?php echo base_url(); ?>public/riktheme/js/default-assets/datatables.select.min.js"></script>
<script src="<?php echo base_url(); ?>public/riktheme/js/default-assets/demo.datatable-init.js"></script>
<script src="<?php echo base_url(); ?>public/riktheme/js/default-assets/dashboard-chat.js"></script>


</body>


</html>