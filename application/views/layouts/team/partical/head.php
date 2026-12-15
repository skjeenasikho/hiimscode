<meta charset="UTF-8">
<meta name="description" content="">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>Team Admin</title>
<link rel="icon" href="<?php echo base_url(); ?>public/riktheme/img/core-img/fav.jpg">
<link rel="stylesheet" href="<?php echo base_url(); ?>public/riktheme/style.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>public/css/custom.css">
<?php if($this->router->fetch_class()=="appointment" && $this->uri->segment(3) == 'index'){?>
    <link rel="stylesheet" href="<?php echo base_url(); ?>public/riktheme/daterangepicker/daterangepicker.css">
<?php } ?>
    <?php if($this->router->fetch_class()=="patient" && $this->uri->segment(3) == 'index'){?>
    <link rel="stylesheet" href="<?php echo base_url(); ?>public/riktheme/daterangepicker/daterangepicker.css">
<?php } ?>
    <?php if($this->router->fetch_class()=="patient" && $this->uri->segment(3) == 'daycare'){?>
        <link rel="stylesheet" href="<?php echo base_url(); ?>public/riktheme/daterangepicker/daterangepicker.css">
<?php } ?>

<link rel="stylesheet" href="<?php echo base_url(); ?>public/datepicker/jquery-ui.css">
<script src="<?php echo base_url(); ?>public/datepicker/jquery-1.10.2.js"></script>
<script src="<?php echo base_url(); ?>public/datepicker/jquery-ui.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/js/select2.min.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>public/riktheme/css/default-assets/datatables.bootstrap4.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>public/riktheme/css/default-assets/responsive.bootstrap4.css">
<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.css">
<script src="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
    label{
        margin-top: 10px;
    }
</style>
<?php
    if($this->session->userdata('user_type')=='request'){
        $this->session->sess_destroy();
        redirect('admin/login/index');
    }
    $userGroupID=$this->session->userdata('group_id');
    $group=array(10,11,12,19, VOPDGROUPID);
    if (!in_array($userGroupID, $group)) {
            $this->session->sess_destroy();
            redirect('team/login/index');
    }
?>