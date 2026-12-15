<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/custombox/4.0.3/custombox.min.css" integrity="sha512-PM9ifWpnonqOGgdRGVGrqhgE8+tca/Rbgpx9VtNNR8BGCsWfT89Ccf1ooVNzQo7JDsIsZYp2SnXH+dSvuQdbrA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
/* Select2 multiple height auto */

.select2-selection.select2-selection--multiple.select2-selection--clearable{
    display: flex;
}
.select2-container--default .select2-selection--multiple {
    min-height: 38px;        /* Bootstrap input height */
    height: auto;
}

/* Selected items wrap ho sake */
.select2-container--default 
.select2-selection--multiple 
.select2-selection__rendered {
    display: flex;
    flex-wrap: wrap;
}

/* Individual selected item */
.select2-container--default 
.select2-selection--multiple 
.select2-selection__choice {
    margin-top: 4px;
}
</style>
<div class="row">
    <?php 
        $tiles = [
            [ 
                'icon' => '<i class="fa fa-id-card fa-3x jeenaTextColor"></i>',
                'text' => 'Total Card Assigned',
                'number' => $tiles['totalAssign']??0
            ],
            [ 
                'icon' => '<i class="fa fa-id-card fa-3x jeenaTextColor"></i>',
                'text' => 'Today Card Assigned',
                'number' => $tiles['todayAssign']??0
            ]

        ];
    ?>
    <div class="col-md-12">
        <div class="row">
            <?php 
                foreach($tiles as $key => $value){
                    $number = number_format($value['number']);
                    echo '<div class="col-md-6">
                            <div class="card stat-card" style="border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.08);">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>';
                    echo                "<h4 class='mb-1 font-weight-bold'>{$number}</h4>";
                    echo                "<p class='mb-0 text-muted'>{$value['text']}</p>";
                    echo            "</div>
                                    <div class='icon-wrap'>
                                        {$value['icon']}
                                    </div>
                                </div>
                            </div>
                        </div>";
                }
            
            ?>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="searchableCard" style='margin-bottom: 50px;'>
                            <h5 class="card-title" style="background: #f9fafb; padding: 7px 0px;">Find Card Details</h5>
                            <div class='form-group'>
                                <label>Card Number / UHID / Phone Number</label>
                                <div class='d-flex'>
                                    <input type='text' name='card_number' class='form-control cardNumber' oninput="onlyAlphaAndNumber(this)" style="border-radius: 5px 0px 0px 5px;" value='' />
                                    <button class="cardNumberButton" style='padding: 2px 16px;border: 1px solid #dbdbdb;margin: 0;'>
                                        <i class="fa fa-search" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="searchableCard" style='margin-bottom: 50px;'>
                            <h5 class="card-title" style="background: #f9fafb; padding: 7px 0px;">Import Card via Excel</h5>
                            <form action='<?= base_url('arogya/importCard') ?>' method='POST' enctype="multipart/form-data" >
                                <div class='form-group'>
                                    <label>Excel File</label>
                                    <div class='d-flex'>
                                        <input type='file' name='import' class='form-control' style="border-radius: 0px;" />
                                        <?php $type =  callModel('Arogya_model', 'allCardType');?>
                                        <select class='form-control' name="type" style="border-radius: 0px; border-left: 0px; border-right: 0px; ">
                                            <option value=''>--Card Type--</option>
                                            <?=  callModel('Arogya_model', 'allCardType');?>
                                        </select>
                                        <button class="" style='padding: 2px 16px;border: 1px solid #dbdbdb;margin: 0;'>
                                            <i class="fa fa-upload" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="addCardFeature">
                            <h5 class="card-title" style="background: #f9fafb; padding: 7px 0px;">Add Card</h5>
                            <form action='<?= base_url('arogya/addCard') ?>' method="POST">
                                <div class="d-flex" style="justify-content: space-between;">
                                    <div class='form-group w-100'>
                                        <label style='font-weight: 600;'>Start Number</label>
                                        <input type='text' name='start_number' class='form-control cardNumber' />
                                    </div>
                                    <div class="form-group text-center" style="margin: auto; padding: 0px; font-size: 16px; font-weight: 700; color: #0b6c4b;">TO</div>
                                    <div class='form-group w-100'>
                                        <label style='font-weight: 600;'>End Number</label>
                                        <input type='text' name='end_number' class='form-control cardNumber' />
                                    </div>
                                    
                                </div>
                                <div class="container w-100">
                                    <button type='submit' class='btn btn-success text-light' style='float: right;'>Save</button>
                                </div>
                            </form>
                        </div>
                        <!-- <div class="searchableCard" style='margin-bottom: 50px;'>
                            <h5 class="card-title" style="background: #f9fafb; padding: 7px 0px;">Import Camp record via Excel</h5>
                            <form action='<?= base_url('arogya/importCampDetails') ?>' method='POST' enctype="multipart/form-data" >
                                <div class='form-group'>
                                    <label>Excel File</label>
                                    <div class='d-flex'>
                                        <input type='file' name='import' class='form-control' style="border-radius: 0px;" />
                                        <button class="" style='padding: 2px 16px;border: 1px solid #dbdbdb;margin: 0;'>
                                            <i class="fa fa-upload" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>     -->
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card listbranchCard" style="">
                    <div class="card-body p-0">
                        <div class="p-3">
                            <div class='card-header p-0'>
                                <div class='header d-flex justify-content-between'>
                                    <h5 class='card-title w-50 py-1'>Branch-wise assigned</h5>
                                    <select id='branchcardAssign' multiple="multiple">
                                        <?php 
                                            if($countAssignByBranch){
                                                foreach($countAssignByBranch as $key =>  $value){
                                                    echo "<option value='{$value->id}'>{$value->name}</option>";
                                                }
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
        
                        <div class='branchListing' style="height: calc(100vh - 328px); overflow-y: auto;">
                            <ol>
                                <?php 
                                    if($countAssignByBranch){
                                        foreach($countAssignByBranch as $key =>  $value){
                                            $name = $value->name;
                                            $i = str_pad(((int)$key + 1), 2, '0', STR_PAD_LEFT);
                                            echo "<li class='d-flex justify-content-between' id='{$value->id}' style='padding: 4px 10px;'>
                                                    <div class='branchName'>
                                                        {$i}. <span style='padding-left: 15px;'> {$name}</span>
                                                    </div>
                                                    <div class='branchCardAssign'>
                                                        {$value->totalAssign}
                                                    </div>
                                                  </li>";
                                        }
                                    }
                                ?>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>    
        </div>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/custombox/4.0.3/custombox.min.js" integrity="sha512-gVIaVnvXgOhn93qR/PhWTnwwftSFUcIgZ0KdkuvrFiN4fDct6oQv/6KcoWoi00TKL/b9S3AI8WNTb+3dlpEq3w==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
    
</script>
<?php section('script') ?>
<script>
    $('#branchcardAssign').select2({
        placeholder: 'Select Branch',
        allowClear: true, 
        width: '100%'
    });
    $('#branchcardAssign').val(null).trigger('change');
    $(document).on('change', '#branchcardAssign', function () {
        let ids = $(this).val();
        let $items = $('.branchListing ol li');
        $items.addClass('d-none');
        $items.removeClass('d-flex');
        if (!ids || ids.includes('all')) {
            $items.removeClass('d-none');
            $items.addClass('d-flex');
            return;
        }
        ids.forEach(function (id) {
            $('#' + id).removeClass('d-none');
            $('#' + id).addClass('d-flex');
        });
    });

    $(document).on('click', '.cardNumberButton', function () {
        let cardNumber = $(this).siblings('.cardNumber');
        let isBack     = cardNumber.data('refferuhid');
        let number = cardNumber.val().trim();
        //let number = 'JSRP23592026';
        let numberRegex = /^\d{12}$/;
        let baseUrl = `<?= base_url('/') ?>`;
        let url = "";
        if (numberRegex.test(number)) {
            url = baseUrl + `arogya/cardLogs?card=` + btoa(number);
        } else {
            let contactRegex = /^\d{10}$/;
            if (contactRegex.test(number)) {
                url = baseUrl + `arogya/cardLogs?phone=` + btoa(number);
            } else {
                let reffer = '';
                if(typeof isBack != 'undefined' && isBack != '' ){
                    reffer = `&back=${isBack}` ;
                }
                url = baseUrl + `arogya/cardLogs?uhid=` + btoa(number) + reffer;
            }
        }

        if(number){
            function openNewModal() {
                var modal = new Custombox.modal({
                    content: {
                        target: url,
                        effect: 'blur',
                        fullscreen: true,
                    },
                    overlay: {
                        color: '#000',
                        opacity: 0.8
                    }
                });
                modal.open();
            }
            if ($('.custombox-overlay').length > 0) {
                Custombox.modal.close();
                setTimeout(function () {
                    openNewModal();
                }, 300);
            } else {
                openNewModal();
            }
        }
        
    });
    
    document.addEventListener('DOMContentLoaded', function () {
        document.addEventListener('click', function (e) {
            const arrow = e.target.closest('.arrow-icon');
            if (!arrow) {
                return;
            }
            e.preventDefault();
            e.stopPropagation();
            const row = arrow.closest('tr');
            if (!row) {
                return;
            }
            let detailRow = row.nextElementSibling;
            if (detailRow && detailRow.classList.contains('detail-row')) {
                detailRow.classList.toggle('d-none');
                if (detailRow.classList.contains('d-none')) {
                    arrow.classList.remove('fa-chevron-down');
                    arrow.classList.add('fa-chevron-right');
                } else {
                    arrow.classList.remove('fa-chevron-right');
                    arrow.classList.add('fa-chevron-down');
                }
                return;
            }
            if (detailRow && detailRow.classList.contains('detail-row-arogya')) {
                detailRow.classList.toggle('d-none');
                if (detailRow.classList.contains('d-none')) {
                    arrow.classList.remove('fa-chevron-down');
                    arrow.classList.add('fa-chevron-right');
                } else {
                    arrow.classList.remove('fa-chevron-right');
                    arrow.classList.add('fa-chevron-down');
                }
            }
        });
        const expandAll = document.getElementById('expandAll');
        if (expandAll) {
            expandAll.addEventListener('click', function () {
                document
                    .querySelectorAll('.detail-row, .detail-row-arogya')
                    .forEach(function (row) {
                        row.classList.remove('d-none');
                    });
                document
                    .querySelectorAll('.arrow-icon')
                    .forEach(function (arrow) {
                        arrow.classList.remove('fa-chevron-right');
                        arrow.classList.add('fa-chevron-down');
                    });
            });
        }
        const collapseAll = document.getElementById('collapseAll');
        if (collapseAll) {
            collapseAll.addEventListener('click', function () {
                document
                    .querySelectorAll('.detail-row, .detail-row-arogya')
                    .forEach(function (row) {
                        row.classList.add('d-none');
                    });
                document
                    .querySelectorAll('.arrow-icon')
                    .forEach(function (arrow) {
                        arrow.classList.remove('fa-chevron-down');
                        arrow.classList.add('fa-chevron-right');
                    });
            });
        }
    });

    $(document).on('click', '.assignPoints', function() {
        let { uhid, orderid } = $(this).data();

        Swal.fire({
            title: "Are you sure?",
            text: "",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes",
            cancelButtonText: "No",
            didOpen: () => {
                Swal.getContainer().style.zIndex = "99999";
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "POST",
                    url: "<?= base_url('arogya/manualAssignPoints') ?>",
                    data: { uhid: uhid, orderid: orderid },
                    beforeSend: function(jqXHR, settings) {
                        Swal.fire({
                            title: "Processing...",
                            text: "Please wait while we assign points.",
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            didOpen: () => {
                                Swal.getContainer().style.zIndex = "99999";
                                Swal.showLoading();
                            }
                        });
                    },
                    success: function(response) {
                        console.log(response, 'response');
                        let res = JSON.parse(response);
                        Swal.fire({
                            icon: (res?.status)? 'success' : 'error',
                            title: 'Points Assigned!',
                            text: res?.message,
                            timer: 2000,
                            showConfirmButton: false,
                            didOpen: () => {
                                Swal.getContainer().style.zIndex = "99999";
                            }
                        });
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Failed!',
                            text: 'Something went wrong while assigning points.',
                            didOpen: () => {
                                Swal.getContainer().style.zIndex = "99999";
                            }
                        });
                    },
                    complete: function(jqXHR, textStatus) {
                        // Complete callback
                    }
                });

            } else if (result.isDismissed) {
                Swal.fire({
                    title: "Changes are not saved",
                    text: "",
                    icon: "info",
                    didOpen: () => {
                        Swal.getContainer().style.zIndex = "99999";
                    }
                });
            }
        });
    });

    $(document).on('click', '.fa-fa-times', function() {
        let { uhid, orderid } = $(this).data();
        Swal.fire({
            title: "Are you sure?",
            text: "",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes",
            cancelButtonText: "No",
            didOpen: () => {
                Swal.getContainer().style.zIndex = "99999";
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "POST",
                    url: "<?= base_url('arogya/manualAssignWelcomePoint') ?>",
                    data: $.param($(this).data()),
                    beforeSend: function(jqXHR, settings) {
                        Swal.fire({
                            title: "Processing...",
                            text: "Please wait while we assign points.",
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            didOpen: () => {
                                Swal.getContainer().style.zIndex = "99999";
                                Swal.showLoading();
                            }
                        });
                    },
                    success: function(response) {
                        let res = JSON.parse(response);
                         Swal.fire({
                            icon: res?.status ? 'success' : 'error',
                            title: res?.status ? 'Success!' : 'Error!',
                            text: res?.message,
                            timer: 2000,
                            showConfirmButton: false,
                            didOpen: () => {
                                Swal.getContainer().style.zIndex = "99999";
                            }
                        });
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Failed!',
                            text: 'Something went wrong while assigning points.',
                            didOpen: () => {
                                Swal.getContainer().style.zIndex = "99999";
                            }
                        });
                    },
                    complete: function(jqXHR, textStatus) {
                        // Complete callback
                    }
                });

            } else if (result.isDismissed) {
                Swal.fire({
                    title: "Changes are not saved",
                    text: "",
                    icon: "info",
                    didOpen: () => {
                        Swal.getContainer().style.zIndex = "99999";
                    }
                });
            }
        });
    });

</script>

<?php end_section() ?>
