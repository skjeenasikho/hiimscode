</div>

                <!-- Footer Area -->

            </div>
        </div>
    </div>
    
    <div class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" id="bootstrapPopup"></div>
<?php  
        $passwordExpire = $this->session->userdata('password_expire');
        $today      = strtotime(date('Y-m-d'));
        $expireDate = strtotime(date('Y-m-d', strtotime($passwordExpire)));
        $daysLeft   = ($expireDate - $today) / 86400; // difference in days
        // CASE 1: Password already expired -> force reset
        if (empty($passwordExpire) || $expireDate < $today) {
            if ($this->uri->uri_string() != 'doctor/profile/reset_password') {
                echo '<script>
                    $(document).ready(function() {
                        $("#passwordExpireModal").modal("show");
                    });
                </script>';
            }
    
        // CASE 2: Password will expire within next 3 days -> daily warning
        } elseif ($daysLeft >= 0 && $daysLeft <= 3) {
            if ($this->uri->uri_string() != 'doctor/profile/reset_password') {
                echo '<script>
                    $(document).ready(function() {
                        $("#passwordExpireModal").modal("show");
                    });
                </script>';
              $expireDate = strtotime(date('Y-m-d', strtotime($passwordExpire)) . ' +3 days');
              $expireDate2 = date('Y-m-d', $expireDate);
              $this->session->set_userdata(['password_expire' => $expireDate2]);  
            }
        }
        $data['passwordExpire'] = !empty($passwordExpire) ? date('d-m-Y', strtotime($passwordExpire)) : '';
        $data['type'] = 'doctor';
        $this->load->view('password_reset_modal', $data);   
    ?>

    <!-- ======================================
    ********* Page Wrapper Area End ***********
    ======================================= -->

    <!-- Must needed plugins to the run this Template -->

    <script src="<?php echo base_url(); ?>public/riktheme/js/jquery.min.js"></script>
    <script src="<?php echo base_url(); ?>public/riktheme/js/bundle.js"></script>
    <script src="<?php echo base_url(); ?>public/riktheme/js/popper.min.js"></script>
    <script src="<?php echo base_url(); ?>public/riktheme/js/bootstrap.min.js"></script>
    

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
    <!-- <script src="<?php echo base_url(); ?>public/riktheme/js/default-assets/dashboard-chat.js"></script> -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/js/select2.min.js"></script>

    <?php  include("public/js/customjs.php");  ?>
    <?php include("public/js/reportjs.php");  ?>

    <script src="<?php echo base_url(); ?>public/js/datatable.js"></script>
    <?php 
        $public = base_url('public/datepicker');
        echo  "<script type='text/javascript' src='{$public}/momentByJsdelivr.js'></script>";
        echo  "<script type='text/javascript' src='{$public}/datepickerByJsdelivr.js'></script>";
        echo  "<link rel='stylesheet' type='text/css' href='{$public}/datepickerByJsdelivr.css' />";
    ?>
    <?php
       
    if($this->router->fetch_class()=="appointment" && $this->uri->segment(3) == 'appointment_history'){
        ?>
        <script src="<?php echo base_url(); ?>public/riktheme/moment/moment.min.js"></script>
        <script src="<?php echo base_url(); ?>public/riktheme/daterangepicker/daterangepicker.js"></script>
        <script src="<?= base_url('/public/js/doctor/all_appointment_history.js') ?> "></script>
    <?php } ?> 
    <?php
       
    if($this->router->fetch_class()=="lead" && $this->uri->segment(3) == 'branch_doctor_visit_list'){
        ?>
        <script src="<?php echo base_url(); ?>public/riktheme/moment/moment.min.js"></script>
        <script src="<?php echo base_url(); ?>public/riktheme/daterangepicker/daterangepicker.js"></script>
        <script src="<?= base_url('/public/js/doctor/all_branch_doctor_visit.js') ?> "></script>
    <?php } ?> 
    <?php include APPPATH. '../public/js/common.php' ?>
    
    <script>
        $(function() {
            var currentYear = moment().year();
            $('input[name="Time_slot[]"]').daterangepicker({
                singleDatePicker: true,
                showDropdowns: false,
                timePicker: true,
                timePicker24Hour: false,
                timePickerSeconds: false,
                startDate: moment(), 
                minYear: currentYear,
                maxYear: currentYear + 1,
                locale: {
                format: 'YYYY-MM-DD HH:mm:ss' // display date and time
                }
            });
        });
    </script>
    <?php if (function_exists('yield_section')) { /* template_helper */  yield_section('script'); } ?>

    <?php include(VIEWPATH . 'discount_approval/socketjs.php'); ?>
</body>


</html>
