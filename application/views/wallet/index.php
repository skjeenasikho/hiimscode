<?php  

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

$this->load->view('wallet/style'); ?>

<div class="wallet-container">
    <div class="row mb-4">
        <div class="col-sm-offset-4 col-md-12" >
            <a href="<?= $_GET['back'] ?>" class="btn btn-info border-less badge-info text-light" >
                <i class="arrow_left" aria-hidden="true"></i>  Back
            </a>
            <?php 
                if(!in_array(_allSession('group_id'), [VIEWGROUP])){
                    // if( in_array('add',$access) ){
                    //     echo '<button type="button" class="border-less badge-success btn btn-success  float-right " data-toggle="modal" data-target="#walletAddCenter">
                    //             Add
                    //         </button>';   
                    // }
                    if( $alreadyPurchase ){ 
                        if( in_array('online',$access) ){
                            echo '<button type="button" class=" btn btn-info float-right text-light " data-toggle="modal" data-target="#paymentLinkAccessModal">
                                    Online Payment
                                </button>';   
                        }  
                    }
                        
                    if( in_array('createOrder',$access) ){
                        
                        $uhid = encrypt($_GET['uid']);
                        $back = urlencode($_SERVER['REQUEST_URI']);
                        echo "<a href='wallet/generateOrder?uhid={$uhid}&back={$back}' class='border-less badge-danger btn btn-info float-right mr-2'>
                                Create Order
                            </a>";   
                    }

                    if( !empty($patientPackage) && end($patientPackage)->smit_status != 'SUCCESS' && !empty(end($patientPackage)->smit_status)  ){
                        $smitId = end($patientPackage)->id;
                        $url = base_url("wallet/smitFitTryToPush?wallet_id=$smitId");
                        echo "<a type='button' class='btn btn-success float-right text-light' href='{$url}'>
                                    Push Again
                                </a>";
                    }
                }
                ?>
            
        </div>
    </div>
    <?php $this->load->view('wallet/form',['access' => $access]); ?>
    <?php $this->load->view('wallet/list'); ?>
    <?php $this->load->view('wallet/sendLink',['uid' => $_GET['uid'],'contact_number' => $name->contact_number, 'access' => $access ]); ?>
</div>

<?php $this->load->view('wallet/script');?>

<div id="countdownModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="countdownModal" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">    
                <h4 class="modal-title">Payment Status</h4>
            </div>
            <div class="modal-body">
                <p>Payment is in process. Following is the time <span id="countdownTimer">2:50 min</span>   remaining to complete.</p>
                <div class="progress">
                    <div
                    id="progressBar"
                    class="progress-bar progress-bar-success"
                    role="progressbar"
                    style="width: 0%;">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<input type='hidden' value='<?= getBranch() ?>' id='vopdBranchId' />
<?= initTailDatatable() ?>

<?php 
    $createOrder = false;
    if( in_array('createOrder',$access) ){
        $createOrder = true;
    }
?>

<script>
    // initDatatable({ selector: '#patient-wallet-package', url: 'wallet/table', orderColumn: [1, 'desc'],   
    //      ordering: false, searching: false, bLengthChange: false, animation: true, 
    //      urlString: {"callbackFunction": 'packageList', 'uhid': "<?= $_GET['uid'] ?> ", 'back': "<?= urlencode($_SERVER['REQUEST_URI']) ?>" },
    //      getDatatableRows: function(data){
    //         if(data && ($('#vopdBranchId').val() == 247) ){
    //             for (let element of data) {
    //                 if(element[3].includes('Madhumeh Mukt Bharat') && (!element[12] ) ){
    //                     let inputDate = new Date(element[9]);
    //                     inputDate.setDate(inputDate.getDate() + 30);
    //                     let currentStamp = new Date().getTime();
    //                     if(currentStamp > inputDate.getTime()){
    //                         Swal.fire({
    //                             title: "Has the patient returned CGM Reader?",
    //                             showDenyButton: true,
    //                             confirmButtonText: "Yes",
    //                             denyButtonText: `No`,
    //                             customClass: {
    //                                 popup: 'mmbReturnReader',
    //                             },
                                
    //                         }).then((result) => {
    //                             let status = null;
    //                             if (result.isConfirmed) {
    //                                 status = 1;
    //                             } else if (result.isDenied) {
    //                                 status = 0;
    //                             }
    //                             if(status){
    //                                 $.ajax({
    //                                     url: `<?= base_url('wallet/isReaderReturnStatus') ?>`,
    //                                     method: 'POST',
    //                                     data: { walletId: element[1].replace('#', ''), isReaderReturn: status},
    //                                     error: () => console.log(error)
    //                                 })
    //                             }
    //                         });
    //                     }
    //                 }
    //             }
    //         }
    //      }
    //  });




    //  initDatatable({ selector: '#patient-wallet-refund', url: 'wallet/table', orderColumn: [1, 'desc'],   
    //      ordering: false, searching: false, bLengthChange: false, animation: true, 
    //      urlString: {"callbackFunction": 'refundList', 'uhid': "<?= $_GET['uid'] ?>", 'back': "<?= urlencode($_SERVER['REQUEST_URI']) ?>" }
    //  });

    let orderMedicine = $("#patient-wallet-medicine").DataTable({
        "serverSide": true,
        processing: true,
        stateSave: true,
        "ordering": false,
        "searching": false,
        "bLengthChange": false,
        order: [1, 'desc'],
        "ajax": {
            "url": `${baseUrl}/wallet/table`,
            "type": "GET",
            "data": {
                "callbackFunction": 'orderList',
                'uhid': "<?= $_GET['uid'] ?>",
                'access': "<?= $createOrder ?>",
                'back': "<?= urlencode($_SERVER['REQUEST_URI']) ?>"
            }
        },
        "rowCallback": function(row, data, index) {
            let count = $(data[0]).attr('count-child');
            if(typeof count != 'undefined'){
                $(row).children('td').eq(0).attr('rowspan', (parseInt(count) + 1));
                $(row).children('td').eq(1).attr('rowspan', (parseInt(count) + 1));
                $(row).children('td').eq(2).attr('rowspan', (parseInt(count) + 1));
                $(row).children('td').slice(3, 12).remove();
            }else{
                $(row).children('td').slice(0, 3).remove();
            }
        },
        "initComplete": function() {
            $('#patient-wallet-medicine').closest('.card').find('.skeleton').remove();
            $('td[rowspan="3"]').each(function() {
                $(this).css({ 'border-bottom': '1px solid #28a745' });
            });
            $('#patient-wallet-medicine').show();
        },
        "language": {
            "paginate": {
                "previous": '<i class="fa fa-chevron-left" aria-hidden="true"></i>',
                "next": '<i class="fa fa-chevron-right" aria-hidden="true"></i>'
            }
        }
    });
</script>
<?php 

// $CI =& get_instance();

// echo "<pre>";

// foreach ($CI->db->queries as $key => $query) {
//     echo ($key + 1) . ". " . $query . PHP_EOL;
//     echo "Time: " . $CI->db->query_times[$key] . " sec";
//     echo PHP_EOL . str_repeat("-", 80) . PHP_EOL;
// }

// echo "</pre>";

?>
