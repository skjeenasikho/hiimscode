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
            if ($this->uri->uri_string() != 'admin/profile/reset_password') {
                echo '<script>
                    $(document).ready(function() {
                        $("#passwordExpireModal").modal("show");
                    });
                </script>';
            }
    
        // CASE 2: Password will expire within next 3 days -> daily warning
        } elseif ($daysLeft >= 0 && $daysLeft <= 3) {
            if ($this->uri->uri_string() != 'admin/profile/reset_password') {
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
        $data['type'] = 'admin';
        $this->load->view('password_reset_modal', $data);   
    ?>
    <!-- ======================================
    ********* Page Wrapper Area End ***********
    ======================================= -->

    <!-- Must needed plugins to the run this Template -->
	<script src="<?php echo base_url(); ?>public/riktheme/js/jquery.min.js"></script>
    <script src="<?php echo base_url(); ?>public/riktheme/js/popper.min.js"></script>
    <script src="<?php echo base_url(); ?>public/riktheme/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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
 
    <script src="<?php echo base_url(); ?>public/js/jquery.marquee.js"></script>
    
    
   
    
	<?php 
    
    if($this->router->fetch_method()=='ipd_Shift_process'){ ?>
	<!-- These plugins only need for the run this page -->
    <script src="<?php echo base_url(); ?>public/riktheme/js/default-assets/smartwizard.js"></script>
    <script src="<?php echo base_url(); ?>public/riktheme/js/default-assets/form-wizard-custom.js"></script>
	<?php } ?>
	
	<?php   
    
         if($this->router->fetch_class()=="report"){
	 	   include("public/js/reportjs.php"); 
	    }else{
	 	  include("public/js/customjs.php");
	    }
	
	
	//if( in_array($this->uri->segment(2), ['appointment', 'patient'])  && in_array($this->uri->segment(3), ['index', 'discharge_list']) ){
        
         $public = base_url('public/datepicker');
         echo  "<script type='text/javascript' src='{$public}/momentByJsdelivr.js'></script>";
         echo  "<script type='text/javascript' src='{$public}/datepickerByJsdelivr.js'></script>";
         echo  "<link rel='stylesheet' type='text/css' href='{$public}/datepickerByJsdelivr.css' />";
    //}
	
	
	?>
	    <script>var base_url = "<?= base_url('') ?>";</script>

	<?php if($this->router->fetch_class()=="orders" && $this->uri->segment(3) == 'due_amount'){?>
        <script src="<?php echo base_url(); ?>public/riktheme/moment/moment.min.js"></script>
        <script src="<?php echo base_url(); ?>public/riktheme/daterangepicker/daterangepicker.js"></script>
        <script src="<?= base_url('/public/js/order/due_amount.js') ?> "></script>
    <?php } ?>
    <?php if($this->router->fetch_class()=="orders" && $this->uri->segment(3) == 'index'){?>
        <script src="<?php echo base_url(); ?>public/riktheme/moment/moment.min.js"></script>
        <script src="<?php echo base_url(); ?>public/riktheme/daterangepicker/daterangepicker.js"></script>
        <script src="<?= base_url('/public/js/order/all_order.js') ?> "></script>
    <?php } ?>
    
    <?php if($this->router->fetch_class()=="prebooking" && $this->uri->segment(3) == 'active'){?>
        <script src="<?php echo base_url(); ?>public/riktheme/moment/moment.min.js"></script>
        <script src="<?php echo base_url(); ?>public/riktheme/daterangepicker/daterangepicker.js"></script>
        <script src="<?= base_url('/public/js/prebooking/all_opd_prebooking.js') ?> "></script>
    <?php } ?>
    <?php if($this->router->fetch_class()=="prebooking" && $this->uri->segment(3) == 'ipd_active'){?>
        <script src="<?php echo base_url(); ?>public/riktheme/moment/moment.min.js"></script>
        <script src="<?php echo base_url(); ?>public/riktheme/daterangepicker/daterangepicker.js"></script>
        <script src="<?= base_url('/public/js/prebooking/all_ipd_prebooking.js') ?> "></script>
    <?php } ?>    
    
    <?php if($this->router->fetch_class()=="SalesForceApi" && $this->uri->segment(3) == 'index'){?>
        <script src="<?php echo base_url(); ?>public/riktheme/moment/moment.min.js"></script>
        <script src="<?php echo base_url(); ?>public/riktheme/daterangepicker/daterangepicker.js"></script>
        <script src="<?= base_url('/public/js/api_logs/all_registration.js') ?> "></script>
    <?php } ?>
	

    <?php if($this->router->fetch_class()=="SalesForceApi" && $this->uri->segment(3) == 'prebooking'){?>
        <script src="<?php echo base_url(); ?>public/riktheme/moment/moment.min.js"></script>
        <script src="<?php echo base_url(); ?>public/riktheme/daterangepicker/daterangepicker.js"></script>
        <script src="<?= base_url('/public/js/api_logs/all_pre_booking.js') ?> "></script>
    <?php } ?>

    <?php if($this->router->fetch_class()=="SalesForceApi" && $this->uri->segment(3) == 'order'){?>
        <script src="<?php echo base_url(); ?>public/riktheme/moment/moment.min.js"></script>
        <script src="<?php echo base_url(); ?>public/riktheme/daterangepicker/daterangepicker.js"></script>
        <script src="<?= base_url('/public/js/api_logs/all_order.js') ?> "></script>
    <?php } ?>

    <?php if($this->router->fetch_class()=="SalesForceApi" && $this->uri->segment(3) == 'apilog'){?>
        <script src="<?php echo base_url(); ?>public/riktheme/moment/moment.min.js"></script>
        <script src="<?php echo base_url(); ?>public/riktheme/daterangepicker/daterangepicker.js"></script>
        <script src="<?= base_url('/public/js/api_logs/all_api_logs.js') ?> "></script>
    <?php } ?>
    <?php if($this->router->fetch_class()=="doctor" && $this->uri->segment(3) == 'branch_doctor_visit_list'){?>
        <script src="<?php echo base_url(); ?>public/riktheme/moment/moment.min.js"></script>
        <script src="<?php echo base_url(); ?>public/riktheme/daterangepicker/daterangepicker.js"></script>
        <script src="<?= base_url('/public/js/branch/all_branch_doctor_visit.js') ?> "></script>
    <?php } ?>
    <?php if($this->router->fetch_class()=="doctor" && $this->uri->segment(3) == 'branch_visiting'){
        ?>
        <script src="<?php echo base_url(); ?>public/riktheme/moment/moment.min.js"></script>
        <script src="<?php echo base_url(); ?>public/riktheme/daterangepicker/daterangepicker.js"></script>
        <script src="<?= base_url('/public/js/branch/all_branch_doctor_visit.js') ?> "></script>
    <?php } ?>
	<?php if($this->router->fetch_class()=="beds" && $this->uri->segment(3) == 'status' && $this->uri->segment(4) == 'occupied'){?>
        <script src="<?php echo base_url(); ?>public/riktheme/moment/moment.min.js"></script>
        <script src="<?php echo base_url(); ?>public/riktheme/daterangepicker/daterangepicker.js"></script>
        <script src="<?= base_url('/public/js/beds/all_bed_occupied.js') ?> "></script>
    <?php } ?>
    <?php if($this->router->fetch_class()=="beds" && $this->uri->segment(3) == 'status' && $this->uri->segment(4) == 'ready'){?>
        <script src="<?php echo base_url(); ?>public/riktheme/moment/moment.min.js"></script>
        <script src="<?php echo base_url(); ?>public/riktheme/daterangepicker/daterangepicker.js"></script>
        <script src="<?= base_url('/public/js/beds/all_bed_ready.js') ?> "></script>
    <?php } ?>
    <?php if($this->router->fetch_class()=="beds" && $this->uri->segment(3) == 'status' && $this->uri->segment(4) == 'cleaning'){?>
        <script src="<?php echo base_url(); ?>public/riktheme/moment/moment.min.js"></script>
        <script src="<?php echo base_url(); ?>public/riktheme/daterangepicker/daterangepicker.js"></script>
        <script src="<?= base_url('/public/js/beds/all_bed_cleaning.js') ?> "></script>
    <?php } ?>

    <?php 
    if($this->router->fetch_class()=="room" && $this->uri->segment(3) == 'total_list'){
        ?>
        <script src="<?php echo base_url(); ?>public/riktheme/moment/moment.min.js"></script>
        <script src="<?php echo base_url(); ?>public/riktheme/daterangepicker/daterangepicker.js"></script>
        <script src="<?= base_url('/public/js/room/all_total_room.js') ?> "></script>
    <?php } ?>
    <?php if($this->router->fetch_class()=="beds" && $this->uri->segment(3) == 'status' && $this->uri->segment(4) == 'reserved'){?>
        <script src="<?php echo base_url(); ?>public/riktheme/moment/moment.min.js"></script>
        <script src="<?php echo base_url(); ?>public/riktheme/daterangepicker/daterangepicker.js"></script>
        <script src="<?= base_url('/public/js/beds/all_bed_reserved.js') ?> "></script>
    <?php } ?>
    <?php if($this->router->fetch_class()=="appointment" && $this->uri->segment(3) == 'dashboard_opd'){?>
        <script src="<?php echo base_url(); ?>public/riktheme/moment/moment.min.js"></script>
        <script src="<?php echo base_url(); ?>public/riktheme/daterangepicker/daterangepicker.js"></script>
        <script src="<?= base_url('/public/js/dashboard/all_opd_patient.js') ?> "></script>
    <?php } ?>
	<script src="<?= base_url('/public/js/datatable.js') ?> "></script>
     <?php include APPPATH. '../public/js/common.php' ?>
	
    <!--<script src="<?= base_url('node_modules/socket.io/client-dist/socket.io.js') ?> "></script>-->
    
    <script>
        // let audio = new Audio(`<?= base_url('public/chat-tone.mp3') ?>`);
        // audio.muted = true;
    
        // let socketFooter = io.connect( `<?= WS_HOST ?>`,{ transports: ['websocket']  } );
        // let receiver_id = `<?= $this->session->userdata('id'); ?>`
    
        // socketFooter.on('chat message', function (msg) { 
        //     let jsonMessage = JSON.parse(msg);
        //     if( typeof jsonMessage.msg !== 'undefined' && receiver_id == jsonMessage.receiver_id ){
        //         Notification.requestPermission().then(function(permission) {
        //             new Notification(jsonMessage.name, { body: jsonMessage.msg });
        //         });
                
        //         setTimeout(function(){
        //             let countMsg = `<?= getUnredMessage() ?>`;
        //             console.log('countMsg', countMsg  )
        //             $('.headerMessages').children('.icon-button').remove('icon-button__badge');
        //             let count = `<span class='icon-button__badge'>${countMsg}</span>`;
        //             $('.headerMessages').children('.icon-button').append(count);
        //         },2000);
        //         audio.play()
        //         .then(() => { audio.muted = false; })
        //         .catch(error => { console.error('Failed to play audio:', error); });
        //     }
        // })

        const serverDate = moment('<?= date('d-m-Y') ?>', 'DD-MM-YYYY');

        $('.datepickersPermissionMedicine').daterangepicker({
            singleDatePicker: true,
            showDropdowns: true,
            minYear: 1940,
            maxYear: parseInt(moment().format('YYYY'),10),
            startDate: serverDate.clone(),
            maxDate: serverDate.clone(),
            autoApply: true,
            "drops": "up",
            locale: {
                format: 'DD-MM-YYYY'
            },
            isInvalidDate: function(date) {
                const allowedDates = [`<?= (isset(orderDateChangePermission()['date'])?orderDateChangePermission()['date']:date('d-m-Y') ) ?>`, `<?= date('d-m-Y') ?>`];
                const formatted = date.format('DD-MM-YYYY');
                return !allowedDates.includes(formatted); // return true = disable
            }
        });


        function checkAlphaNNumber(el) {
            el.value = el.value.replace(/[^a-zA-Z0-9]/g, '');
        }

        let actionOnVoucher = document.querySelector('.actionOnVoucher');
        if(actionOnVoucher){
            actionOnVoucher.addEventListener('click', function(){
                if(this.innerText == 'Remove'){
                    window.location.href = `<?= base_url('voucher/remove') ?>`;
                }else{
                    let phoneRegex = /^\d{8,20}$/;
                    let couponRegex = /^[A-Za-z0-9]+$/;
                    let voucherValue = this.offsetParent.firstElementChild.value.trim();
                    if(phoneRegex.test(voucherValue)){
                        var code = 'phonenumber';
                    }else{
                        var code = 'vouchercode';
                    }
                    window.location.href = `<?= base_url('voucher') ?>?${code}=${voucherValue}&HTTP_REFERER=<?= urlencode($_SERVER['REQUEST_URI']) ?>`;
                }
                
            });
        }
    	
    </script>

    <?php if((_allSession('group_id') == 2) && ($this->router->fetch_class() == "homecontroller")) { // license \ NOC due popup 
    $CI =& get_instance();
    $CI->load->model('Kra_Model');
    $pendings = $CI->Kra_Model->dueLicenses();
    if($pendings['status'] == true) {
    ?>
    <script>
        // $(document).ready(function() {
        const today = new Date().toISOString().split('T')[0];
        const viewedDate = localStorage.getItem('viewed_date');

        if (viewedDate !== today) {

            Swal.fire({
                icon: 'info',
                title: "<?= $pendings['message'] ?>",
                showCancelButton: true,
                confirmButtonText: 'View',
                cancelButtonText: 'Close',
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33'
            }).then((result) => {

                if (result.isConfirmed) {
                    // mark as viewed for today (both confirm & cancel)
                    localStorage.setItem('viewed_date', today);
                    window.location.href = "<?= base_url('admin/kra/licenses_noc') ?>";
                }

            });

        }
        // });
    </script>
    <?php } } ?>

    <script>
        const $swalGlobal = (icon, message) => {
                Swal.fire({
                    toast: true,
                    position: "top-right",
                    icon: icon,
                    title: message,
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true
                });
        };
        <?php if( !empty($this->session->flashdata('success_flash')) ){ ?>
                $swalGlobal('success', `<?= $this->session->flashdata('success_flash') ?>`)    
        <?php } ?>
        <?php if( !empty($this->session->flashdata('error_flash')) ){ ?>
                $swalGlobal('error', `<?= $this->session->flashdata('error_flash') ?>`) 
        <?php } ?>
    </script>

    <?php if (isset($ViewScript)) echo $ViewScript; ?>
    <?php if (function_exists('yield_section')) { /* template_helper */  yield_section('script'); } ?>

    <?php if(in_array(_allSession('group_id'), [2, 35])) {  include(VIEWPATH . 'discount_approval/socketjs.php'); } ?>
</body>
</html>