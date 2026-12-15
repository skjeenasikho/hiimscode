<!DOCTYPE html>
<html lang="en">
  <head>
      <title>Order Invoice Bill Reciept</title>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
	   <style>
	     @import url('https://fonts.googleapis.com/css2?family=Open+Sans:wght@500&family=Poppins:wght@200;300;400;500;600&display=swap');
     .top-header{
      font-family: 'Open Sans', sans-serif;
      font-family: 'Poppins', sans-serif;
     }
    .top-header h4 {
    width:130px;
    font-size: 16px;
    text-align:center;
    border-bottom:2px solid #000;
    margin: 0px auto;
    }
    table, th {
      border: 1px solid #000;
      border-collapse: collapse;
    }
    th{
        font-size:14px;
         font-weight:bold;
          padding:5px;
    }
    td{
        padding:5px 0px;
        border-right:1px solid #000;
        text-align: center;
        font-size:13px;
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
            <?php
        $branchId=$this->session->userdata('login_branch');
        // print_r($getCurrentBranch); echo "<br>"; die;
            ?>
      <div class="container">
     <div class="top-header" style=" border:1px solid #000; padding:10px 30px 0px 0px; text-align:center; ">
             <div class="container">
                 <div class="row">
                    <div class="col-md-12">
                         <h4 style="letter-spacing:.4px;"> <?php if($invoiceDetail['payment_type']=='product'){ echo 'TAX'; } ?> INVOICE</h4>
                         
                          <table class="logo-table" style="border:none;" border="none">
                       <tr style="border:none">
                         <td style="border:none">
                            <img style="max-width: 150px; margin-left:20px; " src="public\uploads\shuddhi_logo.png" alt="logo">
                          </td>
                         <td style="border:none">
                            <h2 style="line-height: 10px; color:#120573; font-family: 'Open Sans', sans-serif; margin-bottom:-10px;"> <?php if($invoiceDetail['firm_name']){ echo $invoiceDetail['firm_name']; }else{ echo "JEENA SIKHO LIFECARE LTD"; } ?> </h2>
                        
                          </td>
                          <?php
                          if(!empty($getCurrentBranch['branch_logo'])) { ?>
                             <td style="border:none">
                               <img style="max-width: 120px; height; 100px; margin-left:20px;" src="public\<?php echo $getCurrentBranch['branch_logo']; ?>" alt="logo">
                             </td>
                         <?php
                          } ?>
                       </tr>
                      </table>
                          <p style="margin-top: -20px; width:50%; text-align:center; color:#120573; margin-left:auto; margin-right:auto; font-size:12px; line-height:17px; font-family: 'Open Sans', sans-serif;">
                              <?php echo $invoiceDetail['branch_address'].', '.$invoiceDetail['branch_area']; ?><br>
                           Tehsil-<?php echo $invoiceDetail['branch_tehsil']; ?> &nbsp; Distt-<?php echo $invoiceDetail['branch_district'].' ('.$invoiceDetail['branch_pincode'].')'; ?></span>
                         </p>
                    </div>
                 </div>
             </div>
       </div>
        
        <div class="row" style=" border-left:1px solid #000; border-right:1px solid #000; line-height:25px;">
         <p style="text-align: center; margin: 0px auto;"><span style="font-size:12px; font-weight:600; color:#120573; ">GSTIN/UIN : <strong><?php echo $invoiceDetail['gst_number']; ?></strong></span></p>
       </div>
   </div>

   <div class="detail" width="100%" style="border:1px solid #000;">
         <div class="row">
             <div class="col-md-6" width="50%" style=" padding:0px 15px; line-height:16px; float:left;">
                <p style="padding:-8px 0px 2px 0px; font-size:11px;"> Dated: <?php echo date("d-M-Y", strtotime($invoiceDetail['created'])); ?></p>
                
                <?php if($invoiceDetail['patient_uhid'] == ""){ $contact = $invoiceDetail['dierect_contact']; $patient_name = $invoiceDetail['patient_name']; }else{ $contact = $invoiceDetail['contactNo']; $patient_name = $invoiceDetail['pat_name']; } ?>
                <p style="line-height:20px; font-size:11px;"> Name: <?php echo $patient_name; ?><br>
                Father/Husband Name: <?php echo $invoiceDetail['parent_name']; ?><br>
                <?php if($invoiceDetail['patient_uhid'] == ""){ $address = $invoiceDetail['client_address']; }else{ $address = $invoiceDetail['patient_address'].', '.$invoiceDetail['patient_area'].', '.$invoiceDetail['patient_tehsil'].', '.$invoiceDetail['patient_city'].', '.$invoiceDetail['patient_state'].'('.$invoiceDetail['patient_pin_code'].')'; } ?>
                Address : <?php echo $address; ?>
				 </p>
             </div>
             <div class="col-md-6" width="10%" style=" padding:0px 15px; line-height:16px; float:left;">
                
             </div>
             <div class="col-md-6" width="30%" style="font-size:12px; line-height: 24px; float: right;">
                <p style="padding:-8px 0px 0px 0px; font-size:11px;" > Invoice: <?php echo $invoiceSrNumber; ?></p>
                <?php if($invoiceDetail['patient_uhid'] == ""){ $sex = $invoiceDetail['Ogender']; }else{ $sex = $invoiceDetail['gender']; } ?>
                <p style="line-height:16px; font-size:11px;">Sex: <?php echo $sex; ?></p>
                <p style=" font-size:11px; line-height:16px; padding-top:-10px;">UHID : <?php echo $invoiceDetail['uhid']; ?><br>
                 Order No.: <?php echo $invoiceDetail['order_id']; ?></strong><br>
			     Card No.: <?php echo $invoiceDetail['benificiary_id'] ? $invoiceDetail['benificiary_id'] : 'N\A'; ?> <br>
			     <?php if($invoiceDetail['patientGSTNumber']){ ?>
				  GST Number : <?php echo $invoiceDetail['patientGSTNumber']; ?><br> 
				 <?php } ?>
                 State Name : <?php echo $invoiceDetail['branch_state']; ?>, Code : <?php echo $invoiceDetail['state_code']; ?> <br>
                 </p>
             </div>
         </div>
    </div>



        <table width="100%" >
            <tr style="background: #c2fafc;">  
                <th width="10%">Sr. No.</th>
                <th width="20%" style="text-align: left; padding-left:15px;">Product Name</th>
                <th width="15%">HSN Code</th>
                <th width="10%">Barcode</th>
                <th width="15%">Item code</th>
             </tr>

                <?php  
			 $sr=1;
			 foreach($invoiceDetail['invoiceProduct'] as $Medicine){ 
			  if($Medicine['status']!='returned'){
			  ?>
			  <tr style="border:1px solid #000;">
			  <td style="text-align: center; border-right: 1px solid #000;"><?php echo $sr; ?></td>
			  <td style="text-align: left; border-right: 1px solid #000; padding-left:15px;"><?php echo $Medicine['medicine_name']; ?></td>
			  <td style="text-align: center; border-right: 1px solid #000;"><?php echo $Medicine['hsn_code']; ?> </td>
			  <td style="text-align: center; border-right: 1px solid #000;"><?php echo $Medicine['barcode']; ?></td>
			  <td style="text-align: center; border-right: 1px solid #000;"><?php echo $Medicine['prodcode']; ?> </td>
			  </tr>
			 <?php  $sr++; 
			  } 
			 }
			  ?>
			</table>

			<table width="100%" >
            <tr style="background: #c2fafc;">       
                <th width="10%">Sr. No.</th>
                <th width="40%" style="text-align: left; padding-left:15px;">Description of Services</th>
                <th width="15%">Unit Price</th>
                <th width="15%">Quantity</th>
                <th width="15%">GST Tax</th>
                <th width="15%">GST Amt</th>
                <th width="10%">Amount</th>
             </tr>

             <?php  
			 $sr=1;
			 foreach($invoiceDetail['invoiceProduct'] as $Medicine){ 
			  if($Medicine['status']!='returned'){
			  ?>
			 <tr style="border:1px solid #000;">
			  <td style="text-align: center; border-right: 1px solid #000;"><?php echo $sr; ?></td>
			  <td style="text-align: left; border-right: 1px solid #000; padding-left:15px;"><?php echo $Medicine['medicine_name']; ?></td>
			  <td style="text-align: center; border-right: 1px solid #000;"> <?php echo $Medicine['unit_price']; ?> </td>
			  <td style="text-align: center; border-right: 1px solid #000;"><?php echo $Medicine['quantity']; ?></td>
			  <td style="text-align: center; border-right: 1px solid #000;"><?php echo $Medicine['gst_rate']; ?> </td>
			  <td style="text-align: center; border-right: 1px solid #000;"><?php echo $Medicine['gst_price']; ?></td>
		      <td style="text-align: center; border-right: 1px solid #000;"><?php echo $Medicine['quantity']*$Medicine['unit_price']; ?></td>			 
			 </tr>
			 <?php 
			   $totalUnitPrice+=$Medicine['unit_price'];
			   $totalDiscount+=$Medicine['discount'];
			   $totalGSTPrice+=$Medicine['gst_price'];
			   $sr++; 
			   }
			  } 
			  ?>
			 <tr style="border:1px solid #000;">
                <td colspan="6" class="row" style="border:1px solid #000; font-size:16px; text-align: right; padding-right:15px;">Total ₹</td>
                <td  style="border:1px solid #000; font-size:16px;" class="row"><strong><?php echo $totalUnitPrice; ?></strong></td>
            </tr>

            <tr style="border:1px solid #000;">
                <td  colspan="6" class="row" style="border:1px solid #000;  font-size:16px; text-align: right; padding-right:15px;">Discount</td>
				<td class="row" style="border:1px solid #000; font-weight:bold; font-size:16px;"><?php echo $totalDiscount; ?></td>
            <tr>

            <tr style="border:1px solid #000;">
                <td  colspan="6" class="row" style="border:1px solid #000; font-size:16px; text-align: right; padding-right:15px;">HSN/SAC</td>
                <td style="font-size:16px; font-weight:bold; border:1px solid #000;">
                <?php  echo $totalGSTPrice;	?>
             </td>
            </tr>
             <tr style="font-size: 11px;">
                <td  colspan="6" style="text-align:left; padding: 5px 10px; border-bottom:none;"><strong>SGST Tax</strong></td>
                <td style="border-bottom:none; text-align:center;"><?php  echo number_format($totalGSTPrice/2,2);	?></td>
            </tr>
            <tr style="font-size: 11px;">
                <td  colspan="6" style="text-align:left; padding: 5px 10px; border-bottom:none;"><strong>CGST Tax</strong></td>
                <td style="border-bottom:none; text-align:center;"><?php  echo number_format($totalGSTPrice/2,2);	?></td>
            </tr>
            <tr style="border:1px solid #000;">
                <td  colspan="6" class="row" style="border:1px solid #000; font-size:16px;  text-align: right; padding-right:15px;">Payable  Total ₹</td>
                <td style="font-size:16px; font-weight:bold; border:1px solid #000;">
                <?php echo $totalPayablePrice=$totalUnitPrice -  $totalDiscount; ?>
             </td>
            </tr>
			</table>
         
         <table width="100%" style="border-collapse: collapse;">
            <tr>
                <td width="55%" style="font-size:12px; text-align: left; padding-left:5px;">        
                  <p>
                 <?php
                   $number =$totalPayablePrice;
                   $no = floor($number);
                   $point = round($number - $no, 2) * 100;
                   $hundred = null;
                   $digits_1 = strlen($no);
                   $i = 0;
                   $str = array();
                   $words = array('0' => '', '1' => 'one', '2' => 'two',
                    '3' => 'three', '4' => 'four', '5' => 'five', '6' => 'six',
                    '7' => 'seven', '8' => 'eight', '9' => 'nine',
                    '10' => 'ten', '11' => 'eleven', '12' => 'twelve',
                    '13' => 'thirteen', '14' => 'fourteen',
                    '15' => 'fifteen', '16' => 'sixteen', '17' => 'seventeen',
                    '18' => 'eighteen', '19' =>'nineteen', '20' => 'twenty',
                    '30' => 'thirty', '40' => 'forty', '50' => 'fifty',
                    '60' => 'sixty', '70' => 'seventy',
                    '80' => 'eighty', '90' => 'ninety');
                   $digits = array('', 'hundred', 'thousand', 'lakh', 'crore');
                   while ($i < $digits_1) {
                     $divider = ($i == 2) ? 10 : 100;
                     $number = floor($no % $divider);
                     $no = floor($no / $divider);
                     $i += ($divider == 10) ? 1 : 2;
                     if ($number) {
                        $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
                        $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
                        $str [] = ($number < 21) ? $words[$number] .
                            " " . $digits[$counter] . $plural . " " . $hundred
                            :
                            $words[floor($number / 10) * 10]
                            . " " . $words[$number % 10] . " "
                            . $digits[$counter] . $plural . " " . $hundred;
                     } else $str[] = null;
                  }
                  $str = array_reverse($str);
                  $result = implode('', $str);
                  $points = ($point) ? $words[$point / 10] . " " .$words[$point = $point % 10] : '';
                  if($points){
                  echo "<b>Amount (in words): </b>".$result . "and " . $points . " paise"." only.";
                  }else{
                   echo "<b>Amount (in words): </b>".$result ." only.";      
                  }
					?>
				 </p>
                </td>
            </tr>
        </table>
        <?php if($invoiceDetail['payment_type']=='product'){ ?>
        <div style="clear: both;"></div>
       	<h5 style="text-align: center;"> <strong>HSN SUMMARY </strong></h5>
       	<div style="clear: both;"></div>
       	 <table width="100%" style="font-size: 11px;">
       	 	<tr style=" padding: 5px 10px; background:#d0ebff;">
       	 		<th style="text-align:center;">HSN Code</th>
       	 		<th style="text-align:center;">Taxable Value</th>
       	 		<th style="text-align:center;">GST Tax</th>
       	 		<th style="text-align:center;">GST %</th>
       	 		<th style="text-align:center;">Amount</th>
       	 	</tr>
       	 	<?php  
			 $hsn = array();
			 $hsnFinalArray = array();
			 foreach($invoiceDetail['invoiceProduct'] as $Medicine){ 
			  if($Medicine['status']!='returned'){
			    if(!in_array($Medicine['hsn_code'], $hsn)){
                  $hsn[] = $Medicine['hsn_code'];
                  $hsnFinalArray[$Medicine['hsn_code']] = array('hsn_code' => $Medicine['hsn_code'], 'unit_price' => $Medicine['unit_price'], 'gst_rate' => $Medicine['gst_rate'],'gst_price' => $Medicine['gst_price']);
                }else{
                  $hsnFinalArray[$Medicine['hsn_code']]['unit_price'] += $Medicine['unit_price'];
                  $hsnFinalArray[$Medicine['hsn_code']]['gst_price'] += $Medicine['gst_price'];
                }
			  } 
		   }
		   //Final HSN Array
		   
		  foreach($hsnFinalArray as $Medicine){ 
			  ?>
			 <tr style="border:1px solid #000;">
			  <td style="text-align:left; padding: 5px 10px; font-size: 10px;"><?php echo $Medicine['hsn_code']; ?></td>
			  <td style="text-align:center; font-size: 10px;"><?php echo $Medicine['unit_price']-$Medicine['gst_price']; ?> </td>
			  <td style="text-align:center; font-size: 10px;"><?php echo $Medicine['gst_price']; ?></td>
			  <td style="text-align:center; font-size: 10px;"><?php echo $Medicine['gst_rate']; ?> </td>
			  <td style="text-align:center; font-size: 10px;"><?php echo $Medicine['unit_price']; ?></td>
		   	 </tr>
			 <?php } ?> 
	   	</table>
       	<?php } ?>
         <table width="100%" style="border-collapse: collapse;">
            <tr>
                <td width="55%" style="font-size:12px; padding:20px 15px; line-height:24px; border-right: 1px solid #cccccc9c;">        
                 <p></p>  THIS IS COMPUTER GENERATED INVOICE HENCE REQUIRES NO SIGNATURE.</p>
                 <?= ($invoiceDetail['payment_type']=='product')?'<p style="text-align:center;"><span style="text-transform: uppercase;"><strong>NOTE:-</strong> Medicines will be returned or replaced only at the same branch from where they were purchased.</span></p>':''; ?>
                </td>
                <td width="45%" style="font-size:11px; line-height: 20px;  padding:25px 15px; text-align: end;">
                  <p style="padding-top:20px;"><strong>For <?php echo $getCurrentBranch['firm_name_bill_footer']; ?></strong></p>
                 <br>
                 <br>
                 <br>
                </td>
            </tr>
        </table>

 </div><!-- container -->
<!-- partial -->
