<!DOCTYPE html>
<html lang="en">
  <head>
      <title>Patient Care Bill Reciept</title>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
	   <style>
     @import url('https://fonts.googleapis.com/css2?family=Open+Sans:wght@500&family=Poppins:wght@200;300;400;500;600&display=swap');
    .top-header{
      font-family: 'Open Sans', sans-serif;
      font-family: 'Poppins', sans-serif;
     }
   .top-header h4 {
    width:110px;
    text-align:center;
    border-bottom:2px solid #000;
    margin: 0px auto;
    }
    table, th {
      border: 1px solid #000;
      border-collapse: collapse;
    }
    th{
        font-size:12px;
          padding:5px;
    }
    td{
        padding:5px 0px;
        border-right:1px solid #000;
        text-align: center;
        font-size:11px;
    }
    table {
      width: 100%;
    }
    </style>
</head>
<body>
<!--*************************************************
*********mpdf header footer page no******************
****************************************************-->
<htmlpageheader name="firstpage" class="hide">
</htmlpageheader>

<htmlpageheader name="otherpages" class="hide">
    <span class="float_left"></span>
    <span  class="padding_5"> &nbsp; &nbsp; &nbsp;
     &nbsp; &nbsp; &nbsp;</span>
    <span class="float_right"></span>         
</htmlpageheader>      
<sethtmlpageheader name="firstpage" value="on" show-this-page="1" />
<sethtmlpageheader name="otherpages" value="on" /> 
   
<htmlpagefooter name="myfooter"  class="hide">                          
     <div align="center">
               <br><span class="padding_10">Page {PAGENO} of {nbpg}</span> 
     </div>
</htmlpagefooter>    

<sethtmlpagefooter name="myfooter" value="on" />
<!--*************************************************
*********#////mpdf header footer page no******************
****************************************************-->
<!--Data display of patient--> 
<?php 
$totalInvoice=count($allInvoiceArray); 
$num_count = 0;
foreach($allInvoiceArray as $invoiceArray){ ?>
<div class="container">
     <div class="top-header" style=" border:1px solid #000; padding:10px 30px 0px 0px; text-align:center; ">
             <div class="container">
                 <div class="row">
                    <div class="col-md-12">
                         <h4 style="letter-spacing:.4px;"> Bill of Supply</h4>
                         <h2 style="line-height:10px; color:#120573; font-family:'Open Sans', sans-serif; margin-bottom:-10px;"><?php if($invoiceArray['branchDetail']['firm_name']){ echo $invoiceArray['branchDetail']['firm_name']; }else{ echo "JEENA SIKHO LIFECARE LTD"; } ?></h2>
                         <p style="width:50%; text-align:center; color:#120573; margin-left:auto; margin-right:auto; font-size:12px; line-height:17px; font-family: 'Open Sans', sans-serif;">
                           <?php echo $invoiceArray['branchDetail']['address']; ?><br>
                            Tehsil-<?php echo $invoiceArray['branchDetail']['tehsil']; ?>&nbsp; Distt-<?php echo $invoiceArray['branchDetail']['district']; ?>, <?php echo $invoiceArray['branchDetail']['state']; ?></span>
                         </p>
                    </div>
                 </div>
             </div>
       </div>
	    <div class="row" style=" border-left:1px solid #000; border-right:1px solid #000; line-height:25px;">
         <p style="text-align: center; margin: 0px auto;"><span style="font-size:12px; font-weight:600; color:#120573; ">GSTIN/UIN : <strong><?php echo $invoiceArray['branchDetail']['gst_number']; ?></strong></span></p>
       </div>
</div>

<div class="detail" width="100%" style="border:1px solid #000;">
         <div class="row">
             <div class="col-md-6" width="50%" style=" padding:0px 15px; line-height:12px; float:left;">
                <p style="padding:-8px 0px 0px 0px; font-size:11px;"> Dated: <?php echo date("d-M-Y", strtotime($invoiceArray['invoiceDetail']['created'])); ?></p>
                <p style="line-height:20px; font-size:11px;"> Name: <?php echo $invoiceArray['invoiceDetail']['patient_name']; ?><br>
                 Phone No.: <?php echo $invoiceArray['patientDetail']['contact_number']; ?><br>
				 Father/Husband Name: <?php echo $invoiceArray['patientDetail']['parent_name']; ?><br>
                 Address : <?php echo $invoiceArray['patientDetail']['address'].', '.$invoiceArray['patientDetail']['area'].', '.$invoiceArray['patientDetail']['tehsil'].', '.$invoiceArray['patientDetail']['city'].', '.$invoiceArray['patientDetail']['state'].'('.$invoiceArray['patientDetail']['pin_code'].')'; ?>
				 </p>
             </div>
             <div class="col-md-6" width="15%" style=" padding:0px 15px; line-height:16px; float:left;">
                
             </div>
             <div class="col-md-6" width="25%" style="font-size:12px; line-height: 15px; float: right;">
               <p style="padding:-8px 0px 0px 0px; font-size:11px;">Invoice No: <?php echo $invoiceArray['invoiceSrNumber']; ?></p>
				<p style="line-height:16px; font-size:11px; ">Sex: <?php echo $invoiceArray['patientDetail']['gender']; ?></p>
                <p style=" font-size:11px; line-height:16px; padding-top:-10px;">Age: <?php echo $invoiceArray['patientDetail']['age']; ?><br>
				 UHID : <?php echo $invoiceArray['invoiceDetail']['uhid']; ?><br>
				 IPD No. : <?php echo $invoiceArray['invoiceDetail']['patient_id']; ?><br>
			     Card No.: <?php echo $invoiceArray['patientDetail']['benificiary_id'] ? $invoiceArray['patientDetail']['benificiary_id'] : 'N\A'; ?> <br>
                 State Name : <?php echo $invoiceArray['branchDetail']['state']; ?>, Code : <?php echo $invoiceArray['branchDetail']['state_code']; ?><br>
                 </p>
             </div>
         </div>
    </div>
	
	
		      
       <table width="100%" >
            <tr style="background: #c2fafc;">
			   <th width="10%" class="column-header">Sr. No.</th>
			    <th colspan="2" width="25%" class="column-header">Description of Services</th>
                <th width="15%" class="column-header">Code</th>
				<th width="15%" class="column-header">QTY/Day</th>
                <th width="10%" class="column-header">Rate</th>
                <th width="15%" class="column-header">Amount</th>
            </tr>
			  <?php  $therapyTotalPrice=0; 
              $srno=1;			  
			  foreach($invoiceArray['PatientTherapy'] as $ExtraTherapy){ ?>
	          <tr style="border:1px solid #000;">
			  <td class="row"><?php echo $srno; ?></td>
                <td colspan="2" class="row"><?php echo $ExtraTherapy['therapy_name']; ?></td>
				<td colspan="1" class="row"><?php echo $ExtraTherapy['hsn_code']; ?></td>
                <td class="row"><?php echo $ExtraTherapy['total']; ?></td>
                <td class="row"><?php echo $ExtraTherapy['therapy_price']; ?></td>
                <td class="row"><?php echo $therapyTotal=$ExtraTherapy['total']*$ExtraTherapy['therapy_price']; ?></td>
            </tr>
			<?php $therapyTotalPrice = $therapyTotalPrice + $therapyTotal;
			$srno++;
			  } 
			 ?>
            <tr style="border:1px solid;">
			<td colspan="4"  style=" padding-left:15px;  border-right: 1px solid #000;"></td>
       	   <td colspan="2" style="border-right: 1px solid #000; padding-left:15px;"> Total Amount ₹ </td>
            <td style="border:1px solid;" class="row"> <?php echo $pcareTotalPrice + $therapyTotalPrice; ?></td>
            </tr>
    	    <tr>
			<td colspan="4"  style=" padding-left:15px; border-bottom:1px solid; border-right: 1px solid #000;"></td>
       	   <td colspan="2" style="border-bottom:1px solid; border-right: 1px solid #000; padding-left:15px;"> Discount ₹ </td>
                <?php if($invoiceArray['patientDiscount']['discount_percentage']){
				 echo $invoiceArray['patientDiscount']['discount_percentage']."%";
			    } ?></td>
                <td  class="row" style="border:1px solid;">
				 <?php $totalPrice=$pcareTotalPrice + $therapyTotalPrice;				 
				if(!empty($invoiceArray['patientDiscount'])){ 	 
			      if($invoiceArray['patientDiscount']['discount_percentage']){
				   echo $totalPrice * ($invoiceArray['patientDiscount']['discount_percentage'] / 100);
			      }else{
                   echo $invoiceArray['patientDiscount']['discount_fixed']; 
			      }
				}else{ echo 0; }
			    ?>
			    </td>
            </tr>
    	   
		
       	 <tr>
          <td colspan="4"  style=" padding-left:15px; border-right: 1px solid #000; text-align:left;"> Bank Name : <?php echo $invoiceArray['branchDetail']['bank_name']; ?> </td>
       	   <td colspan="2" style="border-right: 1px solid #000; padding-left:15px; border-bottom: 1px solid #000; "> SGST@ 0.00</td>
       	   <td style="text-align: center; border-right: 1px solid #000; border-bottom: 1px solid #000; padding-left:15px;">0.00</td>
       	 </tr>

       	  <tr>
       	   
            <td colspan="4" style=" padding-left:15px;  border-right: 1px solid #000; text-align:left;"> A/C No. : <?php echo $invoiceArray['branchDetail']['acc_no']; ?> </td>
       	   <td colspan="2" style="border-right: 1px solid #000; border-bottom: 1px solid #000; padding-left:15px;"> CGST@ 0.00</td>
       	   <td style="text-align: center; border-right: 1px solid #000; border-bottom: 1px solid #000; padding-left:15px;">0.00</td>
       	 </tr>

       	 <tr>
       	   
            <td colspan="4"  style=" padding-left:15px;  border-right: 1px solid #000; text-align:left;"> Ifsc Code : <?php echo $invoiceArray['branchDetail']['ifsc_code']; ?></td>
       	   <td colspan="2" style="border-right: 1px solid #000; padding-left:15px; border-bottom: 1px solid #000; "> IGST@  0.00</td>
       	   <td style="border-right: 1px solid #000; border-bottom: 1px solid #000; padding-left:15px;">0.00</td>
       	 </tr>

            <tr>
           
            <td colspan="4"  style=" padding-left:15px;  border-right: 1px solid #000; text-align:left;"> Branch Name: <?php echo $invoiceArray['branchDetail']['bank_branch_name']; ?> </td>  </td>
       	   <td colspan="2" style="border-right: 1px solid #000; padding-left:15px; border-bottom: 1px solid #000;">Payable  Total ₹</td>
       	   <td style="text-align: center; border-right: 1px solid #000; border-bottom: 1px solid #000; padding-left:15px; "><?php 
				if(!empty($invoiceArray['patientDiscount'])){ 	 
			    if($invoiceArray['patientDiscount']['discount_percentage']!=''){
                   echo $totalPayable= $totalPrice - ($totalPrice * ($invoiceArray['patientDiscount']['discount_percentage'] / 100));
		 	       //echo $totalPayable = $totalPrice - $totalDiscount ;
	             }
				  if($invoiceArray['patientDiscount']['discount_fixed']!=''){
				 
		 	      $totalPayable = $totalPrice - $invoiceArray['patientDiscount']['discount_fixed'];
		          echo $totalPayable;
	             }
				 }else{
					 echo $totalPayable=$totalPrice;
				 }
			   ?>                 
            </td>
       	 </tr>
		 
		</table>            
        <table width="100%" style="border-collapse: collapse;">
            <tr>
                <td width="55%" style="font-size:10px; padding:10px 15px 20px; line-height:15px; border-right: 1px solid #cccccc9c; text-align:left;"> 
				<p>
                 <?php 
					$number=$totalPayable;
					$words = array(
					'0'=> '' ,'1'=> 'one' ,'2'=> 'two' ,'3' => 'three','4' => 'four','5' => 'five',
					'6' => 'six','7' => 'seven','8' => 'eight','9' => 'nine','10' => 'ten',
					'11' => 'eleven','12' => 'twelve','13' => 'thirteen','14' => 'fouteen','15' => 'fifteen',
					'16' => 'sixteen','17' => 'seventeen','18' => 'eighteen','19' => 'nineteen','20' => 'twenty',
					'30' => 'thirty','40' => 'fourty','50' => 'fifty','60' => 'sixty','70' => 'seventy',
					'80' => 'eighty','90' => 'ninty'
					);

					//First find the length of the number
					$number_length = strlen($number);
					//Initialize an empty array
					$number_array = array(0,0,0,0,0,0,0,0,0);
					$received_number_array = array();

					//Store all received numbers into an array
					for($i=0;$i<$number_length;$i++){
					$received_number_array[$i] = substr($number,$i,1);
					}

					//Populate the empty array with the numbers received - most critical operation
					for($i=9-$number_length,$j=0;$i<9;$i++,$j++){
					$number_array[$i] = $received_number_array[$j];
					}

					$number_to_words_string = "";
					//Finding out whether it is teen ? and then multiply by 10, example 17 is seventeen, so if 1 is preceeded with 7 multiply 1 by 10 and add 7 to it.
					for($i=0,$j=1;$i<9;$i++,$j++){
					if($i==0 || $i==2 || $i==4 || $i==7){
					if($number_array[$j]==0 || $number_array[$i] == "1"){
					$number_array[$j] = intval($number_array[$i])*10+$number_array[$j];
					$number_array[$i] = 0;
					}
					}
					}
					$value = "";
					for($i=0;$i<9;$i++){
					if($i==0 || $i==2 || $i==4 || $i==7){
					$value = $number_array[$i]*10;
					}
					else{
					$value = $number_array[$i];
					}
					if($value!=0) { $number_to_words_string.= $words["$value"]." "; }
					if($i==1 && $value!=0){ $number_to_words_string.= "Crores "; }
					if($i==3 && $value!=0){ $number_to_words_string.= "Million "; }
					if($i==5 && $value!=0){ $number_to_words_string.= "Thousand "; }
					if($i==6 && $value!=0){ $number_to_words_string.= "Hundred "; }
					}
					if($number_length>9){ $number_to_words_string = "Sorry This does not support more than 99 Crores"; }
					echo  "<b>Amount (in words): </b>".ucwords(strtolower($number_to_words_string)." Only.");
					?>
				 </p>	<br>			
                  THIS IS COMPUTER GENERATED INVOICE HENCE REQUIRES NO SIGNATURE.
                </td>
                <td width="45%" style="padding:15px 15px 0px 15px; text-align: end;">
                  <p style="line-height:25px;"><strong>FOR JEENA SIKHO LIFE CARE LTD.</strong></p>
                 <br>
                 <br>
                 <br>
                </td>
            </tr>
        </table>

 
    </div><!-- container -->
    <?php 
	$num_count = $num_count + 1;
    if ($num_count < $totalInvoice) {
      echo '<div style="page-break-before: always;"></div> ';
    } ?>	
	 
<?php } ?>
<!-- partial -->


