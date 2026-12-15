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
            if ($this->uri->uri_string() != 'clinic/profile/reset_password') {
                echo '<script>
                    $(document).ready(function() {
                        $("#passwordExpireModal").modal("show");
                    });
                </script>';
            }
    
        // CASE 2: Password will expire within next 3 days -> daily warning
        } elseif ($daysLeft >= 0 && $daysLeft <= 3) {
            if ($this->uri->uri_string() != 'clinic/profile/reset_password') {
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
    $data['type'] = 'clinic';
    $this->load->view('password_reset_modal',$data); 
    ?>
    <!-- ======================================
    ********* Page Wrapper Area End ***********
    ======================================= -->
	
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
    <!-- <script src="<?php echo base_url(); ?>public/riktheme/js/default-assets/dashboard-chat.js"></script> -->
	
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/js/select2.min.js"></script>
    
    <?php 
        $public = base_url('public/datepicker');
        echo  "<script type='text/javascript' src='{$public}/momentByJsdelivr.js'></script>";
        echo  "<script type='text/javascript' src='{$public}/datepickerByJsdelivr.js'></script>";
        echo  "<link rel='stylesheet' type='text/css' href='{$public}/datepickerByJsdelivr.css' />";
    
    ?>
	
    <?php if($this->router->fetch_method()=='ipd_Shift_process'){ ?>
	<!-- These plugins only need for the run this page -->
    <script src="<?php echo base_url(); ?>public/riktheme/js/default-assets/smartwizard.js"></script>
    <script src="<?php echo base_url(); ?>public/riktheme/js/default-assets/form-wizard-custom.js"></script>
	<?php } ?>

    <?php if($this->router->fetch_class()=="report"){
		   include("public/js/reportjs.php"); 
	   }else{
		  include("public/js/clinic_customjs.php");
	   }
    ?>

    <script src="<?= base_url('/public/js/datatable.js') ?> "></script>
    
    <?php include APPPATH. '../public/js/common.php' ?>
	
	<script>
	    $(document).on('click','.customPopup', function(){
	var oldIcon = $(this).html();
	var currentThis = this;
	if( $(this).hasClass('dropdown-item') ){
	    oldIcon = '<i class="fa fa-ellipsis-v"></i>';
	    currentThis =$(this).closest('.dropdown-menu').siblings('.ellipsisButton');
	}

	let loader = `<i class="fa fa-spinner fa-spin" aria-hidden="true"></i>`
	let {url, id} = $(this).data();
	$.ajax({
	    url:`<?= base_url('/'); ?>${url}`,
	    method: 'GET',
	    data: { id: id },
	    context: currentThis,
	    beforeSend: function(){
		$(currentThis).html(loader)
	    },
	    complete: function(){
		$(currentThis).html(oldIcon)
	    },
	    error: (error) => console.log( error ),
	    success: (html) => {
		$('#bootstrapPopup').html(html);
		$('#bootstrapPopup').modal({
		    backdrop: 'static',
		    keyboard: false
		});
	    }

	})
})

        $('.datepickersMedicine').daterangepicker({
                singleDatePicker: true,
                showDropdowns: true,
                minYear: 1940,
                maxYear: parseInt(moment().format('YYYY'),10),
                maxDate: moment(),
                autoApply: true,
                "drops": "up",
                locale: {
                    format: 'DD-MM-YYYY'
                } 
        });
	</script>
    <?php if (isset($ViewScript)) echo $ViewScript; ?>
    <script>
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.min.js"></script>
    <?php

if( !empty($this->session->flashdata('success_flash')) ){ ?>
    <script>
        $.toast({
            heading: 'Success',
            text: `<?= $this->session->flashdata('success_flash') ?>`,
            hideAfter: false,
            icon: 'success',
            position: 'top-right',
            hideAfter: 3000
        })
    </script>
<?php }

if( !empty($this->session->flashdata('error_flash')) ){ ?>
    <script>
        $.toast({
            heading: 'Error',
            text: `<?= $this->session->flashdata('error_flash') ?>`,
            hideAfter: false,
            icon: 'error',
            position: 'top-right',
            hideAfter: 3000
        })
    </script>
<?php } ?>

<?php if (isset($ViewScript)) echo $ViewScript; ?>
<?php if (function_exists('yield_section')) { /* template_helper */  yield_section('script'); } ?>
	
</body>
</html>