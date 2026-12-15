<div class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" id="bootstrapPopup"></div>
<script>var baseUrl = "<?= base_url('') ?>";</script>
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
<script src="<?php echo base_url(); ?>public/riktheme/moment/moment.min.js"></script>
<script src="<?php echo base_url(); ?>public/riktheme/daterangepicker/daterangepicker.js"></script>
<?php if($this->router->fetch_class()=="appointment" && $this->uri->segment(3) == 'index'){?>
    <script src="<?php echo base_url(); ?>public/riktheme/moment/moment.min.js"></script>
    <script src="<?php echo base_url(); ?>public/riktheme/daterangepicker/daterangepicker.js"></script>
<?php } ?>
    
<?php if($this->router->fetch_class()=="patient" && $this->uri->segment(3) == 'index'){?>
    <script src="<?php echo base_url(); ?>public/riktheme/moment/moment.min.js"></script>
    <script src="<?php echo base_url(); ?>public/riktheme/daterangepicker/daterangepicker.js"></script>
<?php } ?>
    
<?php if($this->router->fetch_class()=="patient" && $this->uri->segment(3) == 'daycare'){?>
    <script src="<?php echo base_url(); ?>public/riktheme/moment/moment.min.js"></script>
    <script src="<?php echo base_url(); ?>public/riktheme/daterangepicker/daterangepicker.js"></script>
<?php } ?>
<?php 
    include("public/js/team_customjs.php");  
    
?>