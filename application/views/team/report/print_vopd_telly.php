<link rel="stylesheet"
	href="<?php echo base_url(); ?>public/css/custom.css">
<h3 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Video Consultation Tally Report_'); ?></h3>
<hr>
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
<table   cellspacing="3" cellpadding="3" class="table" align="center">
    <tr>
              <th>S No.</th>
              <th>Voucher Type</th>
              <th>Voucher No</th>
              <th>Voucher Date</th>
              <th>Ref No</th>
              <th>Patient Name</th>
              <th>Address_1</th>
              <th>Address_2</th>
              <th>State</th>
              <th>Sales Ledger Name</th>
              <th>Amount</th>
              <th>Discount</th>
              <th>Net Amount</th>
              <th>Narration</th>
     </tr>
     <?php $sr=1;
      foreach($empInfo as $c){ ?>
    <tr>
          <td><?php echo $sr; ?></td>
          <td>Consultancy sales</td>
            <td></td>
            <td><?php echo date("d-m-Y", strtotime($c['created_at'])); ?></td>
            <td></td>
            <td><?php echo $c['patient']; ?></td>
            <td><?php echo $c['address']; ?></td>
            <td></td>
            <td><?php echo $c['state']; ?></td>
            <td></td>
            <td><?php echo $c['Price']; ?></td>
            <td></td>
            <td><?php echo $c['Price']; ?></td>
            <td><?php echo $c['payment_method']; ?></td>
    </tr>
     <?php $sr++;
      }
     ?>
</table>
