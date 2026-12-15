<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8">
</head>
<body>
<style>
table tr td{
  border: 1px solid #c9c7c7;
}
@page { margin:5mm 0; }
</style> 
    <div class="container" style="border: 1px solid #c9c7c7; padding:20px 0px; max-width: 800px; margin:0 auto; font-family: system-ui;">
        <table width="100%" style="">
          <tr>
            <td width="25%" style=" border:none;"><img style="max-width: 150px; margin-left:20px;" src="https://hiims.in/assets/img/hiims-logo.png" alt="Hiims"></td>
            <td width="75%" style="text-align:center; border:none;">
                <p style="font-size:22px;font-weight: 700;letter-spacing: 1px; margin:5px 0px;">Jeena Sikho Lifecare Limited</p>
                <p style="font-size:14.8px;font-weight: 500;letter-spacing: .5px; margin:5px 0px;">
				<?php echo $branchArr['address'].', '.$branchArr['area'].', '.$branchArr['tehsil'].', '.$branchArr['district'].', '.$branchArr['state']; ?>
				</p>
            </td>
          </tr>
        </table>                
        <h3 style="text-align:center; font-size: 20px;font-weight: 700;letter-spacing: .6px; padding:5px 0px 0px 0px;">Payment Reciept</h3>
              
        <table width="100%" style="border-collapse: collapse;font-size:14.2px;letter-spacing: .5px;">
          <tr style="">
            <td width="100%" style=" padding: 12px;  border-left: none;"><strong>Bill Date:</strong> <?php echo date("d-m-Y", strtotime($booking_payment['transaction_date']));  ?><br></td>
            <!--<td width="20%" rowspan="2" style="padding: 10px;">Invoice NO.<br></td>
            <td width="20%" rowspan="2" style="padding: 10px; border-right: none;">8765B43537866<br></td> -->
          </tr>
          <tr style="">
            <td style=" padding: 12px; border-left: none;"><span><strong>Patient UHID: </strong><?php echo $appointment_detail['uhid']; ?></td>
          </tr>
        </table>
	    
        <table width="100%">
            <td style=" border:none;">
                <tr>
                  <td style=" border:none; padding: 0px 5px;">
                    <span style="font-size: 20px;font-weight: 700;letter-spacing: .6px; margin-bottom: 5px;display: block;">Customer Details</span>
                    <?php echo $appointment_detail['patient']; ?> 
                    <?php echo $appointment_detail['address']; ?>
                     City: <?php echo $appointment_detail['city']; ?>  State: <?php echo $appointment_detail['state']; ?><br>
                    <p style="font-size: 15.2px;"><strong>Phone Number: </strong> <?php echo $appointment_detail['contact_number']; ?></p>
                  </td>
                </tr>
            </td>
        </table>   
    
        <table width="100%" style="border-collapse: collapse;">
           <tr style="font-size: 12.4px;font-weight: 700;letter-spacing: .3px;">
             <td width="40%" style=" padding: 15px 10px;  border-left: none;">Item Name</td>
             <td width="20%" style=" padding: 15px 10px;"></td>
             <td width="20%" style=" padding: 15px 10px;"></td>
             <td width="20%" style=" padding: 15px 10px;  border-right: none;">Amount</td>
           </tr>
           <tr style="font-weight: 400; padding: 5px;">
             <td style="font-size: 12.8px; border-left: none;padding: 7px 10px;letter-spacing: .3px;">Consultation Fee</td>
             <td style="font-size: 12.8px; padding: 5px 10px;"></td>
             <td style="font-size: 12.8px; padding: 5px 10px;"></td>
             <td style="font-size: 12.8px; padding: 5px 10px; border-right: none;">₹<?php echo $booking_payment['Price']; ?></td>
           </tr>
           
        </table>
    		 
        <table width="100%" style="padding:20px 0px; border-collapse: collapse;">
                <tr>
                  <td style="font-size:16.2px; border-left: none; border-right: none; padding:12px;"><strong>Sub-total: </strong><span style="float: right;" >₹<?php echo $booking_payment['Price']; ?></span></td>
                </tr>  
                <tr>
                  <td style="font-size:16.2px; border-left: none; border-right: none; padding:12px;"><strong>Tax: </strong><span style="float: right;">₹0.00</span></td>    
                </tr>
                <tr>
                  <td style="font-size:16.2px; border-left: none; border-right: none; padding:12px;"><strong>Total Amount: </strong><span style="float: right;">₹<?php echo $booking_payment['Price']; ?></span></td>    
                </tr>             
        </table>			
    </div>
</body>
</html>
