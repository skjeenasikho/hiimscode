<link rel="stylesheet" href="<?php echo base_url(); ?>public/css/custom.css"> 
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
<!--Data display of appointment--> 
<style>
table tr td{
  border: 1px solid #c9c7c7;
}
@page { margin:5mm; }
</style> 
    <div class="container" style="border: 1px solid #c9c7c7; padding:20px 0px; max-width: 800px; margin:0 auto; font-family: system-ui;">
    
        <table width="100%" style="">
          <tr>
            <td width="25%" style=" border:none;"><img style="max-width: 150px; margin-left:20px;" src="https://hiims.in/assets/img/logo11.png" alt="Hiims"></td>
            <td width="75%" style="text-align:center; border:none;">
                <p style="font-size:22px;font-weight: 700;letter-spacing: 1px; margin:5px 0px;">Jeena Sikho Lifecare Limited</p>
                <p style="font-size:14.8px;font-weight: 500;letter-spacing: .5px; margin:5px 0px;">
				 ( Regd Office: Zirakpur SCO 11 Kalgidhar Enclave, Baltana 01762-531531 )
        		</p>
            </td>
          </tr>
        </table>        
        
        <h3 style="text-align:center; font-size: 20px;font-weight: 700;letter-spacing: .6px; padding:5px 0px 0px 0px;">Invoice Reciept</h3>
              
        <table width="100%" style="border-collapse: collapse;font-size:14.2px;letter-spacing: .5px;">
          <tr style="">
            <td width="100%" style=" padding: 12px;  border-left: none;"><strong>Invoice Date:</strong> <?php echo date("d-m-Y", strtotime($patient_invoices['created']));  ?><br></td>
            <td width="20%" rowspan="2" style="padding: 10px;">Invoice NO.<br></td>
            <td width="20%" rowspan="2" style="padding: 10px; border-right: none;"><?php echo $patient_invoices['company_initials']."-".$patient_invoices['year']."-".$patient_invoices['month']."-".$patient_invoices['serial_no']; ?><br></td> 
          </tr>
          <tr style="">
            <td style=" padding: 12px; border-left: none;"><span><strong>Patient UHID: </strong><?php echo $patient_invoices['uhid']; ?></td>
          </tr>
	    </table>
    		 
        <table width="100%" style="padding:20px 0px; border-collapse: collapse;">
                <tr>
                  <td style="font-size:16.2px; border-left: none; border-right: none; padding:12px;"><strong>GST : </strong><span style="float: right;"> <?php echo $patient_invoices['gst_amount'] ? "₹ ".$patient_invoices['gst_amount'] : 'N\A'; ?></span></td>    
                </tr>
                <tr>
                  <td style="font-size:16.2px; border-left: none; border-right: none; padding:12px;"><strong>Total Amount: </strong><span style="float: right;">₹ <?php echo $patient_invoices['amount_with_tax']; ?></span></td>    
                </tr>             
        </table>			
    </div>
<!--End of Data display of appointment//--> 