<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8">
</head>
<body>
<style>
table tr td{
  border: 1px solid #c9c7c7;
  font-size:16px;
}
@page { margin:5mm 0; }
</style> 
    <div class="container" style="border: 1px solid #c9c7c7; padding:20px 0px 0px 0px; max-width: 800px; margin:0 auto; font-family: system-ui;">
    
        <table width="100%" style="">
          <tr>
            <td width="20%" style=" border:none; padding-left:24px;"><img src="<?php echo base_url('public/uploads/logo11.png'); ?>" alt="Hiims"></td>
            <td width="60%" style="text-align:center; border:none;">
                <p style="font-size:22px;font-weight: 700;letter-spacing: 1px; margin:5px 0px;"><?php if($branchArr['firm_name']){ echo $branchArr['firm_name']; }else{ echo "JEENA SIKHO LIFECARE LTD"; } ?></p>
                <p style="font-size:14.8px;font-weight: 500;letter-spacing: .5px; margin:5px 0px;">
				<?php if($branchArr['tehsil']==$branchArr['district']){ $tehDist=$branchArr['district']; }else{ $tehDist=$branchArr['tehsil'].', '.$branchArr['district']; } ?>
				 <?php echo $branchArr['address'].', '.$branchArr['area'].', '.$tehDist.', '.$branchArr['state'].'('.$branchArr['pin_code'].')'; ?>
        		</p>
            </td>
			<td width="20%" style=" border:none; padding-left:24px;"><img src="<?php echo base_url('public/uploads/nabh.jpg'); ?>" alt="NABH" style="width:150px;"></td>
          </tr>
        </table>        
        
        <h3 style="text-align:center; font-size: 20px;font-weight: 700;letter-spacing: .6px; padding:5px 0px 0px 0px;">Payment Reciept</h3>
              
        <table width="100%" style="border-collapse: collapse;font-size:14.2px;letter-spacing: .5px;">
          <tr style="">
            <td width="100%" style=" padding: 12px;  border-left: none;"><strong>Reciept Date:</strong> <?php echo date("d-m-Y", strtotime($appPaymentArr['transaction_date']));  ?><br></td>
            <!--<td width="20%" rowspan="2" style="padding: 10px;">Invoice NO.<br></td>
            <td width="20%" rowspan="2" style="padding: 10px; border-right: none;">8765B43537866<br></td> -->
          </tr>
          <tr style="">
            <td style=" padding: 12px; border-left: none;"><span><strong>Patient UHID: </strong><?php echo $appointment['uhid']; ?></td>
          </tr>
        </table>
	    
        <table width="100%">
            <td style=" border:none;">
                <tr>
                  <td style=" border:none; padding: 0px 12px;">
                    <span style="font-size: 20px;font-weight: 700;letter-spacing: .6px; margin-bottom: 5px;display: block;">Customer Details</span>
                    <strong>Name: </strong><?php echo $appPatientArr['patient']; ?> 
					<br>
                     <strong> Address: </strong><?php echo $appPatientArr['address']; ?><br>
                     <strong>City:</strong> <?php echo $appPatientArr['city']; ?>  <br>
                     <strong>State:</strong> <?php echo $appPatientArr['state']; ?><br>
                    <p style="font-size: 15.2px;"><strong>Phone Number: </strong> <?php echo $appPatientArr['contact_number']; ?></p>
                  </td>
                </tr>
            </td>
        </table>   
    
        <table width="100%" style="border-collapse: collapse;">
           <tr style="font-size: 16px;font-weight: 700;letter-spacing: .3px;">
             <td width="80%" style=" padding: 15px;  border-left: none;">Item Name</td>
             <td width="20%" style=" padding: 15px;  border-right: none;">Amount</td>
           </tr>
           <tr style="font-weight: 400; padding: 5px; ">
             <td style="font-size: 12.8px; border-left: none; border-bottom:none; padding: 7px 15px;letter-spacing: .3px;">Consultation Fee</td>
             <td style="font-size: 12.8px; padding: 5px 15px; border-bottom:none; border-right: none;">₹<?php 
                  $payableAmount = applyAndDiscountOnConsultant(['appointment' => $appointment, 'calculation' => true ]);
                  if($payableAmount > 0){
                      $finalAmount = $payableAmount;
                  }
                  echo $appointment['doctor_fee']; ?>
             </td>
           </tr>
           
        </table>
    		 
                <table width="100%" style="padding:20px 0px; border-collapse: collapse;">
                <tr>
                  <td width="80%" style="font-size:17px; border-left: none; border-right: 1px solid #c9c7c7; text-align: right; padding:12px;"><strong>Total Amount: </strong></td>
                  <td width="20%" style="font-size:17px; border-left: none; border-right: none; padding:12px;" >₹<?php echo $appointment['doctor_fee']; ?></td>
                </tr>  
                <tr>
                  <td width="80%" style="font-size:17px; border-left: none; border-right: 1px solid #c9c7c7; text-align: right; padding:12px;"><strong>Discount: </strong></td>
                  <td width="20%" style="font-size:17px; border-left: none; border-right: none; padding:12px;" >₹<?php echo (isset($finalAmount))? $appointment['doctor_fee'] - $finalAmount: 0; ?></td>
                </tr>  
                <tr>
                 <td width="80%" style="font-size:16.2px; border-left: none; border-right: 1px solid #c9c7c7; text-align: right; padding:12px;"><strong>Tax:  </strong></td>
                  <td width="20%" style="font-size:16.2px; border-left: none; border-right: none; padding:12px;" >₹0.00</td>   
                </tr>
                <tr>
                   <td width="80%" style="font-size:16.2px; border-left: none; border-bottom:none; border-right: 1px solid #c9c7c7; text-align: right; padding:12px;"><strong>Sub-Total:  </strong></td>
                  <td width="20%" style="font-size:16.2px; border-left: none; border-bottom:none; border-right: none; padding:12px;" >₹<?php echo $finalAmount??$appointment['doctor_fee'];; ?></td>

                  </tr>             
        </table>			
    </div>
</body>
</html>
