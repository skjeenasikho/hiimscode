<link rel="stylesheet"
	href="<?php echo base_url(); ?>public/css/custom.css">
<h3 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Video Consultation Status Report_'); ?></h3>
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
              <th>Patient Name</th>
              <th>Phone Number</th>
              <th>DOB</th>
              <th>Gender</th>
              <th>Doctor</th>
              <th>User Agent</th>
              <th>Currency</th>
              <th>Amount</th>
              <th>Payment Status</th>
              <th>Transaction id</th>
              <th>Payment Date</th>
              <th>Mode of Amount</th>
              <th>District</th>
              <th>State</th>
              <th>Address</th>
              <th>Closer Status</th>
							<th>Closer Sub Status</th>
              <th>Date</th>
     </tr>
     <?php $sr=1;
      foreach($empInfo as $c){ ?>
    <tr>
          <td><?php echo $sr; ?></td>
          <td><?php echo $c['patient']; ?></td>
          <td><?php echo $c['contact_number']; ?></td>
          <td><?php echo $c['patient']; ?></td>
          <td><?php echo $c['gender']; ?></td>
          <td><?php echo $c['doctor_name']; ?></td>
          <td><?php echo $c['added_by_user']; ?></td>
          <td>INR</td>
          <td><?php echo $c['Price']; ?></td>
          <td><?php echo $c['payment_status']; ?></td>
          <td><?php echo $c['transaction_id']; ?></td>
          <td><?php echo $c['payment_date']; ?></td>
          <td><?php echo $c['mode']; ?></td>
          <td><?php echo $c['tehsil']; ?></td>
          <td><?php echo $c['state']; ?></td>
          <td><?php echo $c['address']; ?></td>
          <td><?php echo $c['video_status']; ?></td>
					<td><?php echo $c['video_sub_status']; ?></td>
          <td><?php echo $c['created_at']; ?></td>

    </tr>
     <?php $sr++;
      }
     ?>
</table>
