<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
    <link rel="stylesheet" href="<?php echo base_url(); ?>public/css/gatestyle.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

    <script src="<?php echo base_url(); ?>public/riktheme/js/jquery.min.js"></script>
    <script src="<?php echo base_url(); ?>public/riktheme/js/popper.min.js"></script>
    <script src="<?php echo base_url(); ?>public/riktheme/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/additional-methods.js"></script>

    <title>Gate</title>
  </head>
  <body>
    <?php $loginUser=$this->session->userdata['name']; ?>
    <div class="form_wrapper">
        <div class="form_header">
          <div class="d-flex gap-2 mb-2">
            <div class="back_btn">
              <?php if(segment(2) != ''){ ?>
                <a href="<?php echo site_url('/homecontroller'); ?>" >Home</a>
                <a href="javascript:void(0)" onclick="history.back()">Back</a>
              <?php } ?>
            </div>
          </div>
             <div class="logout_wrap">
                <h3>Welcome <span class="user_name"><?php echo $loginUser; ?></span></h3>
                 <div class="logout_btn"><a href="<?php echo site_url('admin/login/do_logout'); ?>">Log Out</a></div>
             </div>
        </div>