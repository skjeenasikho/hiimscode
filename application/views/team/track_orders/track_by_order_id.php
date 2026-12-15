<?php
// print('<pre>');
// print_r($order_detail);
// print('</pre>');

$orderDetail = $order_detail;
?>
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
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Track Order by Order ID'); ?></h5>
<div style="clear:both;"></div>
<!--Data display of branch-->
<?php $branchId=$this->session->userdata('login_branch');
$UserGroupID = $this->session->userdata('group_id');
// echo "Group: ".$UserGroupID;
// print('<pre>');
// print_r($orderDetail);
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
    if(!empty($orderDetail->data)){
        $sr=1;
         // $totalOrder=count($order_detail->data);
         // foreach($order_detail->data as $orderDetail){
           $getAddress = $orderDetail->data->customeR_ADDRESS.", ".$orderDetail->data->state.", ".$orderDetail->data->district.", ".$orderDetail->data->tehsil;
           // $getOrderDate = date("d M, Y", strtotime($orderDetail->data->orderDate));
           if(!empty($orderDetail->data->orderDate)) {
             $getOrderDate = date("d M, Y", strtotime($orderDetail->data->orderDate));
           } else {
             $getOrderDate = "";
           }

           if(!empty($orderDetail->data->edP_Date)) {
             $getEdPDate = date("d M, Y", strtotime($orderDetail->data->edP_Date));
           } else {
             $getEdPDate = "";
           }

           if(!empty($orderDetail->data->refund_Date)) {
             $getRefundDate = date("d M, Y", strtotime($orderDetail->data->refund_Date));
           } else {
             $getRefundDate = "";
           } ?>
           <tr>
           <td><?php echo $sr; ?></td>
           <td><?php echo $orderDetail->data->enquiry_No; ?></td>
           <?php
           if($orderDetail->data->orderStatus == "ENQUIRY") { ?>
             <td>----</td>
           <?php
           } else { ?>
               <td><?php echo $orderDetail->data->orderNumber; ?></td>
           <?php
           } ?>


           <td><?php echo $orderDetail->data->customeR_NAME; ?></td>
           <td><?php echo $orderDetail->data->cC_Name; ?></td>
           <td><?php echo $orderDetail->data->dispositioN_NAME; ?></td>
           <td><?php echo $orderDetail->data->agenT_USERNAME; ?></td>
           <!-- <td><?php //echo "XXXXX" . substr($orderDetail->data->contacT_NO, 5, 12); ?></td> -->
           <!-- <td><?php //echo $getAddress; ?></td> -->
           <td><?php echo $orderDetail->data->country; ?></td>
           <td><?php echo $orderDetail->data->pincode; ?></td>
           <td><?php echo $orderDetail->data->quantity; ?></td>
           <td><?php echo $orderDetail->data->orderPrice; ?></td>
           <td><?php echo $orderDetail->data->discount; ?></td>
           <td><?php echo $orderDetail->data->delcharge; ?></td>
           <td><?php echo $orderDetail->data->warehouse; ?></td>
           <td><?php echo $orderDetail->data->scheme_Name; ?></td>
           <td><?php echo $orderDetail->data->schemeCode; ?></td>
           <td><?php echo $orderDetail->data->orderStatus; ?></td>
           <td><?php echo $orderDetail->data->channel_Name; ?></td>
           <td><?php echo $orderDetail->data->aV_Name; ?></td>
           <td><?php echo $orderDetail->data->aV_REMARK; ?></td>
           <td><?php echo $orderDetail->data->agent_remark; ?></td>
           <td><?php echo $orderDetail->data->courier; ?></td>
           <td><?php echo $orderDetail->data->awbNo; ?></td>
           <td><?php echo $getEdPDate; ?></td>
           <td><?php echo $orderDetail->data->dealer_code; ?></td>
           <td><?php echo $orderDetail->data->shipping_Charges; ?></td>
           <!-- <td><?php //echo $orderDetail->data->dispositionId; ?></td> -->
           <td><?php echo $orderDetail->data->saleId; ?></td>
           <td><?php echo $orderDetail->data->refund_Amount; ?></td>
           <td><?php echo $getRefundDate; ?></td>
           <td><?php echo $orderDetail->data->refund_Remark; ?></td>
           <td><?php echo $orderDetail->data->refund_Status; ?></td>
           <td><?php echo $orderDetail->data->refund_reason; ?></td>
           <td><?php echo $orderDetail->data->refund_mode; ?></td>
           <?php
             if($orderDetail->data->invoiceURL != ""){ ?>
                 <!-- <td><a href="<?php //echo $orderDetail->data->invoiceURL; ?>" target="blank">Invoice</a></td> -->
             <?php
             } else { ?>
                 <!-- <td></td> -->
             <?php
             }
             ?>
           <td><?php echo $getOrderDate; ?></td>
           <?php
     } else {
       echo '<tr><td td colspan="18" style="text-align:center;">Sorry, No Data Found.</td></tr>';
     }
      ?>

  </tbody>
 </table>
<!--End of Data display of branch//-->
<?php //$c = $order_detail; ?>
    <!-- <div class="padding_10 float_right">

    </div>
    <div class="clearfix"></div>
    <div class="form-group">
     <div class="row">
    <div class="col-md-4">
      <h5 class="font-20 mt-15 mb-1"><?php //echo str_replace('_',' ','Order Detail '); ?></h5>
      <table class="table table-striped table-bordered">
          <tr><th>Customer Id</th><td><?php //echo $c->data->customerId; ?></td></tr>
          <tr><th>Order Number</td><th><?php
  		    //echo $c->data->orderNumber; ?>
      		</td></tr>
      		<tr><th width="220">Branch</th><td><?php
      		   //echo $c->data->courier;?>
      		</td></tr>

      		<tr><th>Patient</th><td><?php //echo $c->data->customeR_NAME;?></td></tr>
          <tr><th>Contact Number</th><td><?php //echo "XXXXX" . substr($c->data->contacT_NO, 5, 12); ?></td></tr>
          <tr><th>Customer Address</th><td><?php //echo $c->data->customeR_ADDRESS; ?></td></tr>
      		<tr><th>State</th><td><?php //echo $c->data->state; ?></td></tr>
      		<tr><th>District</th><td><?php //echo $c->data->district; ?></td></tr>
      		<tr><th>Tehsil</th><td><?php //echo $c->data->tehsil; ?></td></tr>
      		<tr><th>Pincode</th><td><?php //echo $c->data->pincode; ?></td></tr>
          <tr><th>Country</th><td><?php //echo $c->data->country; ?></td></tr>
      	</table>
    	</div>
    	<div class="col-md-4  mt-20  pt-1">
        <table class="table table-striped table-bordered mt-20">
      		<tr><th>Order Date</th><td><?php //echo $c->data->orderDate; ?></td></tr>
      		<tr><th>Delcharge</th><td><?php //echo $c->data->delcharge; ?></td></tr>
      		<tr><th>Discount</th><td><?php //echo $c->data->discount; ?></td></tr>
      		<tr><th>Order Price</th><td><?php //echo $c->data->orderPrice ? $c->data->orderPrice : 'N\A'; ?></td></tr>
      		<tr><th>Scheme</th><td><?php //echo $c->data->scheme ? $c->data->scheme : 'N\A'; ?></td></tr>
      		<tr><th>Scheme Code</th><td><?php //echo $c->data->schemeCode; ?></td></tr>

      	  <tr><th>Courier</th><td><?php //echo $c->data->courier; ?></td></tr>
      		<tr><th>Awb No</th><td><?php //echo $c->data->awbNo;  ?></td></tr>
    	  </table>
    	 </div>
    	   <div class="col-md-4 mt-20  pt-1">
    	    <table class="table table-striped table-bordered mt-20">
      	    <tr><th>Order Status</th><td><?php //echo $c->data->orderStatus; ?></td></tr>
        		<tr><th>Disposition Id</th><td><?php //echo $c->data->dispositionId; ?></td></tr>
        		<tr><th>Sale Id</th><td><?php //echo $c->data->saleId; ?></td></tr>
        		<tr>
              <th>Invoice URL</th>
                <?php
                // if(!empty($c->data->invoiceURL)) {
                //     $invUrl = $c->data->invoiceURL;
                // } else {
                //     $invUrl = "";
                // }
                ?>
              <td>
              <a href="<?php //echo $invUrl; ?>" target="_blank">Invoice</a>
            </td>
           </tr>

    	   </table>
        </div>
    	</div>
    </div> -->
    <script>
        $(document).ready(function(){
          $("#myCustomSearch").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            $("#myCustomTable tbody tr").filter(function() {
              $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
          });
        });
  </script>
