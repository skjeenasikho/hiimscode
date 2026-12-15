<style media="screen">
table.table.activate-select.dt-responsive.nowrap {
  overflow-x: scroll;
  max-width: 100%;
  display: block;
  white-space: nowrap;
}

.c-search-lable {
  float: right;
display: inline-block;
width: auto;
padding: 0.25rem 0.5rem;
border-radius: 0.2rem;
line-height: 1.5;
}

.c-form-control {
  border: 1px solid #dbdbdb;
}

.c-form-control:focus,.c-form-control:visited {
    border-color: #ff4081;
    box-shadow: none;
}

.c-float-right {
  float: right;
}

::-webkit-scrollbar{
    height: 6px;
    width: 6px;
    background: gray;
}

/* Track */
::-webkit-scrollbar-track {
  background: #f1f1f1;
}

/* Handle */
::-webkit-scrollbar-thumb {
  background: #888;
}

/* Handle on hover */
::-webkit-scrollbar-thumb:hover {
  background: #555;
}

::-webkit-scrollbar-thumb:horizontal{
    background: #000;
    border-radius: 10px;
}
</style>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Track Order'); ?></h5>
<div style="clear:both;"></div>
<!--Data display of branch-->
<?php $branchId=$this->session->userdata('login_branch');
$UserGroupID = $this->session->userdata('group_id');
// echo "Group: ".$UserGroupID;
// print('<pre>');
// print_r($order_detail);
// print('</pre>');
 ?>
 <div class="row">
    <div class="col-sm-12 col-md-6">

    </div>

    <div class="col-sm-12 col-md-6">
      <label class="c-search-lable">
        Search:
        <input type="text" id="myCustomSearch" class="c-form-control" name="custom_search" value="" placeholder="">
      </label>
    </div>
  </div>
 <!-- <table id="state-saving-datatable" class="table activate-select dt-responsive nowrap"> -->
 <table id="myCustomTable" class="table activate-select dt-responsive nowrap table-striped">
   <thead>
 		<tr>
      <th>#</th>
      <th>Enquiry No.</th>
 			<th>Order No.</th>
      <th>Customer Name</th>
      <th>CC Name</th>
      <th>Disposition Name</th>
      <th>Agent Username</th>
 			<!-- <th>Contact</th> -->
      <!-- <th>Address</th> -->
      <th>Country</th>
 			<th>Pincode</th>
      <th>Quantity</th>
 			<th>Order Price</th>
      <th>Discount</th>
      <th>Delcharge</th>
      <th>Warehouse</th>
 			<th>Scheme Name</th>
 			<th>Scheme Code</th>
 			<th>Order Status</th>
      <th>Channel Name</th>
      <th>AV Name</th>
      <th>AV Remark</th>
      <th>Agent Remark</th>
      <th>Courier</th>
      <th>AwbNo</th>
      <th>EDP Date</th>
      <th>Dealer Code</th>
      <th>Shipping Charges</th>
      <!-- <th>Disposition ID</th> -->
      <th>Sale ID</th>
      <th>Refund Amount</th>
      <th>Refund Date</th>
      <th>Refund Remark</th>
      <th>Refund Status</th>
      <th>Refund Reason</th>
      <th>Refund Mode</th>
      <!-- <th>Invoice URL</th> -->
 			<th>Created At</th>
 			<!-- <th data-orderable="false">Actions</th> -->
 		</tr>
 	</thead>
  <tbody>

    <?php
    if(!empty($order_detail)){
        $sr=1;
         $totalOrder=count($order_detail->data);
         foreach($order_detail->data as $orderDetail){
           $getAddress = $orderDetail->customeR_ADDRESS.", ".$orderDetail->state.", ".$orderDetail->district.", ".$orderDetail->tehsil;
           if(!empty($orderDetail->orderDate)) {
             $getOrderDate = date("d M, Y", strtotime($orderDetail->orderDate));
           } else {
             $getOrderDate = "";
           }

           if(!empty($orderDetail->edP_Date)) {
             $getEdPDate = date("d M, Y", strtotime($orderDetail->edP_Date));
           } else {
             $getEdPDate = "";
           }

           if(!empty($orderDetail->refund_Date)) {
             $getRefundDate = date("d M, Y", strtotime($orderDetail->refund_Date));
           } else {
             $getRefundDate = "";
           }

           ?>
           <tr>
             <td><?php echo $sr; ?></td>
             <td><?php echo $orderDetail->enquiry_No; ?></td>
             <?php
             if($orderDetail->orderStatus == "ENQUIRY") { ?>
               <td>----</td>
             <?php
             } else { ?>
                 <td><?php echo $orderDetail->orderNumber; ?></td>
             <?php
             } ?>
             <td><?php echo $orderDetail->customeR_NAME; ?></td>
             <td><?php echo $orderDetail->cC_Name; ?></td>
             <td><?php echo $orderDetail->dispositioN_NAME; ?></td>
             <td><?php echo $orderDetail->agenT_USERNAME; ?></td>
             <!-- <td><?php //echo "XXXXX" . substr($orderDetail->contacT_NO, 5, 12); ?></td> -->
             <!-- <td><?php //echo $getAddress; ?></td> -->
             <td><?php echo $orderDetail->country; ?></td>
             <td><?php echo $orderDetail->pincode; ?></td>
             <td><?php echo $orderDetail->quantity; ?></td>
             <td><?php echo $orderDetail->orderPrice; ?></td>
             <td><?php echo $orderDetail->discount; ?></td>
             <td><?php echo $orderDetail->delcharge; ?></td>
             <td><?php echo $orderDetail->warehouse; ?></td>
             <td><?php echo $orderDetail->scheme_Name; ?></td>
             <td><?php echo $orderDetail->schemeCode; ?></td>
             <td><?php echo $orderDetail->orderStatus; ?></td>
             <td><?php echo $orderDetail->channel_Name; ?></td>
             <td><?php echo $orderDetail->aV_Name; ?></td>
             <td><?php echo $orderDetail->aV_REMARK; ?></td>
             <td><?php echo $orderDetail->agent_remark; ?></td>
             <td><?php echo $orderDetail->courier; ?></td>
             <td><?php echo $orderDetail->awbNo; ?></td>
             <td><?php echo $getEdPDate; ?></td>
             <td><?php echo $orderDetail->dealer_code; ?></td>
             <td><?php echo $orderDetail->shipping_Charges; ?></td>
             <!-- <td><?php //echo $orderDetail->dispositionId; ?></td> -->
             <td><?php echo $orderDetail->saleId; ?></td>
             <td><?php echo $orderDetail->refund_Amount; ?></td>
             <td><?php echo $getRefundDate; ?></td>
             <td><?php echo $orderDetail->refund_Remark; ?></td>
             <td><?php echo $orderDetail->refund_Status; ?></td>
             <td><?php echo $orderDetail->refund_reason; ?></td>
             <td><?php echo $orderDetail->refund_mode; ?></td>
             <?php
               if($orderDetail->invoiceURL != ""){ ?>
                   <!-- <td><a href="<?php //echo $orderDetail->invoiceURL; ?>" target="blank">Invoice</a></td> -->
               <?php
               } else { ?>
                   <!-- <td></td> -->
               <?php
               }
               ?>
             <td><?php echo $getOrderDate; ?></td>
           </tr>
           <?php
           $sr++;
         }
     } else { ?>
       <tr><td td colspan="18" style="text-align:center;">Sorry, No Data Found.</td></tr>
     <?php
     }
      ?>

  </tbody>
 </table>
<!--End of Data display of branch//-->
<!-- Pagination Start -->
<div id="pagination" class="c-float-right"></div>
<!-- Pagination End -->

<script src="https://cdnjs.cloudflare.com/ajax/libs/simplePagination.js/1.6/jquery.simplePagination.min.js"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/simplePagination.js/1.6/simplePagination.min.css">
<script>
$(document).ready(function(){
  $("#myCustomSearch").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $("#myCustomTable tbody tr").filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
  });
});


var setItemsOnPage = 20;
$("#myCustomTable tbody tr").slice(setItemsOnPage).hide();
		$('#pagination').pagination({
			// Total number of items present
			// in wrapper class
			items: <?php echo $totalOrder; ?>,
			// Items allowed on a single page
			itemsOnPage: setItemsOnPage,
			onPageClick: function (noofele) {
				$("#myCustomTable tbody tr").hide()
					.slice(setItemsOnPage*(noofele-1),
					setItemsOnPage+ setItemsOnPage* (noofele - 1)).show();
			}
		});
</script>
