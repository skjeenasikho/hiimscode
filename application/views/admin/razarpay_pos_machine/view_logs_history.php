<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Details'); ?></h5>
<table class="table table-striped table-bordered">
<tr><td>Branch</td><td><?php echo $details->bname; ?></td></tr>
<tr><td>Patient</td><td><?php echo $details->patient; ?></td></tr>
<tr><td>Patient Uhid</td><td><?php echo $details->patient_uhid; ?></td></tr>
<tr><td>Amount</td><td>₹<?php echo $details->amount; ?></td></tr>
<tr><td>Transcation ID</td><td><?php echo $details->txnId; ?></td></tr>
<tr><td>Transcation Date</td><td><?php echo $details->created_at ?></td></tr>
<tr><td>Role</td><td><?php echo $details->gname; ?></td></tr>
<tr><td>Payment Type</td><td><?php echo $details->payment_type; ?></td></tr>
<tr><td>Status</td><td><?php echo $details->payment_status; ?></td></tr>
<tr><td>Bank Details</td>
<td><?php $ff =  json_decode($details->payload); 
 //pre($ff);

//echo '<strong>Message: </strong>' . $ff->message . '</br>';
echo '<strong>Card Type: </strong>' . $ff->paymentCardType . '</br>';
echo '<strong>Card Brand: </strong>' . $ff->paymentCardBrand . '</br>';
echo '<strong>Bank: </strong>' . $ff->acquirerCode . '</br>';
echo '<strong>Payer Name: </strong>' . $ff->payerName . '</br>';
echo '<strong>Payment Mode: </strong>' . $ff->paymentMode;
?></td>
 

</tr>
</table>