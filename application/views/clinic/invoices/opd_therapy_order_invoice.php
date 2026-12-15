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

    <div class="container">
     <div class="top-header" style=" border:1px solid #000; padding:10px 30px 0px 0px; text-align:center; ">
             <div class="container">
                 <div class="row">
                    <div class="col-md-12">
                         <h4 style="letter-spacing:.4px;"> TAX INVOICE</h4>
                         <h2 style="line-height: 10px; color:#120573; font-family: 'Open Sans', sans-serif; margin-bottom:-10px;"> JEENA SIKHO LIFECARE LTD. </h2>
                         <p style="width:50%; text-align:center; color:#120573; margin-left:auto; margin-right:auto; font-size:12px; line-height:17px; font-family: 'Open Sans', sans-serif;">
                              <?php echo $invoiceDetail['branch_address'].', '.$invoiceDetail['branch_area']; ?><br>
                  Tehsil-<?php echo $invoiceDetail['branch_tehsil']; ?> &nbsp; Distt-<?php echo $invoiceDetail['branch_district']; ?></span>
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
             <div class="col-md-6" width="50%" style=" padding:0px 15px; line-height:12px; float:left;">
                <p style="padding:-8px 0px 0px 0px; font-size:11px;"> Dated: <?php echo date("d-M-Y", strtotime($invoiceDetail['created'])); ?></p>
                <p style="line-height:20px; font-size:11px; "> Name: <?php echo $invoiceDetail['patient_name']; ?><br>
				 Father/Husband Name: <?php echo $invoiceDetail['parent_name']; ?><br>
                 Phone No.: <?php echo $invoiceDetail['contact_number']; ?><br>
                 Address : <?php echo $invoiceDetail['address'].', '.$invoiceDetail['area'].', '.$invoiceDetail['tehsil'].', '.$invoiceDetail['city'].', '.$invoiceDetail['state'].'('.$invoiceDetail['pin_code'].')'; ?>   
			   </p>
             </div>
             <div class="col-md-6" width="15%" style=" padding:0px 15px; line-height:16px; float:left;">
                
             </div>
             <div class="col-md-6" width="25%" style="font-size:12px; line-height: 15px; float: right;">
                <p style="line-height:16px; font-size:11px; ">Sex: <?php echo $invoiceDetail['gender']; ?></p>
			    <p style=" font-size:11px; line-height:16px; padding-top:-10px;">Age: <?php echo $invoiceDetail['age']; ?><br>
				UHID : <?php echo $invoiceDetail['uhid']; ?><br>
				OPD No. : <?php echo $invoiceDetail['patient_id']; ?><br>
			     Card No.: <?php echo $invoiceDetail['benificiary_id'] ? $invoiceDetail['benificiary_id'] : 'N\A'; ?> <br>
                 State Name : <?php echo $invoiceDetail['branch_state']; ?>, Code : <?php echo $invoiceDetail['state_code']; ?><br>
                 </p>
             </div>
         </div>
    </div>



        <table width="100%" >
            <tr style="background: #c2fafc;">
                <th width="10%">Sr. No.</th>
                <th width="20%" style="text-align: left; padding-left:15px;">Description of Services</th>
                <th width="15%">Code</th>
                <th width="15%">Unit Price</th>
                <th width="10%">Quantity</th>
                <th width="15%">Amount</th>
             </tr>
              <?php  
             $sr=1;
             foreach($invoiceDetail['invoiceProduct'] as $Therapy){ 
              ?>
              <tr style="border:1px solid #000;">
                <td style="text-align: center; border-right: 1px solid #000;"><?php echo $sr; ?></td>
                <td style="text-align: left; border-right: 1px solid #000; padding-left:15px;"><?php echo $Therapy['therapy_name']; ?></td>
                <td style="text-align: center; border-right: 1px solid #000; padding-left:15px;"><?php echo $Therapy['hsn_code']; ?></td>
                <td style="text-align: center; border-right: 1px solid #000;"><?php echo $Therapy['therapy_price']; ?></td>
                <td style="text-align: center; border-right: 1px solid #000;"><?php echo $Therapy['total']; ?> </td>
                <td style="text-align: center; border-right: 1px solid #000;"><?php echo $totalPrice=$Therapy['total']*$Therapy['therapy_price']; ?></td>
               </tr>
            <?php 
               $totalTherapyPrice+=$Therapy['total']*$Therapy['therapy_price'];
               $sr++; 
             }
              ?>

            <tr style="border:1px solid #000;">
       	 	<td colspan="3"  style=" padding-left:15px;  border-right: 1px solid #000;"></td>
       	   <td colspan="2" style="border-right: 1px solid #000; padding-left:15px;"> Total Amount ₹ </td>
       	   <td style="text-align: center; border-right: 1px solid #000; padding-left:15px;"> <?php echo $totalTherapyPrice; ?></td>
       	 </tr>


          <tr>
            <td colspan="3"  style=" padding-left:15px;  border-right: 1px solid #000;"></td>
       	   <td colspan="2" style="border-right: 1px solid #000; padding-left:15px; border-bottom: 1px solid #000; "> Discount</td>
       	   <td style="border-right: 1px solid #000; border-bottom: 1px solid #000; padding-left:15px;"> 
		   <?php if(!empty($invoiceDetail['discount_percentage'])) echo $invoiceDetail['discount_percentage']."%"; ?>
            <?php 
                if($invoiceDetail['discount_status']=='approved'){
                    if($invoiceDetail['discount_percentage']!='' || $invoiceDetail['discount_fixed']!=''){               
                      if($invoiceDetail['discount_percentage']){
                        echo $discount=$invoiceDetail['amount_with_tax'] * ($invoiceDetail['discount_percentage'] / 100);
                       }else{
                        $discount = $invoiceDetail['discount_fixed'];
                        echo "₹ ".$invoiceDetail['discount_fixed']; 
                       }
                    }else{ 
                    echo $invoiceDetail['discount'] ? $invoiceDetail['discount'] : 0;
                    $discount=0; 
                    }
                }else{
                    echo $discount=0;
                }
                ?>
            </td>
       	 </tr>

       	 <tr>
          <td colspan="3"  style=" padding-left:15px; border-right: 1px solid #000; text-align:left;"> Bank Name : <?php echo $invoiceDetail['bank_name']; ?> </td>
       	   <td colspan="2" style="border-right: 1px solid #000; padding-left:15px; border-bottom: 1px solid #000; "> SGST@ 0.00</td>
       	   <td style="text-align: center; border-right: 1px solid #000; border-bottom: 1px solid #000; padding-left:15px;">0.00</td>
       	 </tr>

       	  <tr>
       	   
            <td colspan="3" style=" padding-left:15px;  border-right: 1px solid #000; text-align:left;"> A/C No. : <?php echo $invoiceDetail['acc_no']; ?> </td>
       	   <td colspan="2" style="border-right: 1px solid #000; border-bottom: 1px solid #000; padding-left:15px;"> CGST@ 0.00</td>
       	   <td style="text-align: center; border-right: 1px solid #000; border-bottom: 1px solid #000; padding-left:15px;">0.00</td>
       	 </tr>

       	 <tr>
       	   
            <td colspan="3"  style=" padding-left:15px;  border-right: 1px solid #000; text-align:left;"> Ifsc Code : <?php echo $invoiceDetail['ifsc_code']; ?></td>
       	   <td colspan="2" style="border-right: 1px solid #000; padding-left:15px; border-bottom: 1px solid #000; "> IGST@  0.00</td>
       	   <td style="border-right: 1px solid #000; border-bottom: 1px solid #000; padding-left:15px;">0.00</td>
       	 </tr>

            <tr>
           
            <td colspan="3"  style=" padding-left:15px;  border-right: 1px solid #000; text-align:left;"> Branch Name: <?php echo $invoiceDetail['branch_name']; ?> </td>  </td>
       	   <td colspan="2" style="border-right: 1px solid #000; padding-left:15px; border-bottom: 1px solid #000;">Payable  Total ₹</td>
       	   <td style="text-align: center; border-right: 1px solid #000; border-bottom: 1px solid #000; padding-left:15px; "><?php echo $totalTherapyPrice-$discount;  ?>                   
            </td>
       	 </tr>
       	 <tr>                   	  
       	 </tr>               	 
        </table>            
        <table width="100%" style="border-collapse: collapse;">
            <tr>
                <td width="55%" style="font-size:10px; padding:20px 15px; line-height:15px; border-right: 1px solid #cccccc9c;">        
                  THIS IS COMPUTER GENERATED INVOICE HENCE REQUIRES NO SIGNATURE.
                </td>
                <td width="45%" style="font-size:10px; line-height: 15px;  padding:25px 15px; text-align: end;">
                  <p><strong>FOR JEENA SIKHO LIFE CARE LTD.<?php echo $billArry['branchDetail']['name']; ?></strong></p>
                 <br>
                 <br>
                 <br>
                </td>
            </tr>
        </table>

 </div><!-- container -->
 </body>
</html>
<!-- partial -->
