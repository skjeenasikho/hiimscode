<a  href="<?php echo site_url('doctor/patient/opd_details/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<div class="padding_10">
<?php
   $this->CI->load->model('Registration_model');
   $patientArr = $this->CI->Registration_model->get_patient_registration($patient['id']);
   ?>
<span><b>Patient:</b> <?php echo $patientArr['patient'].'('.$patientArr['uhid'].')'; ?>  <b>Admit Date:</b> <?php echo date("d-m-Y h:i A", strtotime($patient['created_at'])); ?></span>
</div>
<div class="clearfix"></div>
<div class="card">
 <div class="card-body">  
     <!--Data display of branch-->       
<table class="table table-striped table-bordered">
    <tr>
		<th>Payment Type</th>
		<th>Price</th>
		<th>Mode</th>
		<th>Transation ID</th>
		<th>Date</th>	
		<th>Status</th>
     	<th>remark</th>
		<th>Date</th>
    </tr>
	<?php  
	 $this->CI->load->model('Payment_model');
	 $dataBill = $this->CI->Payment_model->get_opd_patient_payment($patient['id']);  
	foreach($dataBill as $c){ ?>
    <tr>
		<td><?php 
		 $catArr = $this->CI->Payment_category_model->get_payment_category($c['payment_category_id']); 
		 echo $catArr['category']; ?>
	 </td>
		 <td><?php echo $c['Price']; ?></td>
		 <td><?php echo $c['mode'] ? ucfirst($c['mode']) : "N\A"; ?></td>
		 <td><?php echo $c['transaction_id'] ? $c['transaction_id'] : "N\A"; ?></td>
		 <td><?php echo $c['transaction_date']!='0000-00-00' ? $c['transaction_date'] : "N\A"; ?></td>		
		 <td><span class="btn <?php if($c['status']=='paid') echo 'btn-success'; else echo 'btn-danger'; ?>"><?php echo ucfirst($c['status']); ?></span></td>
		 <td><?php echo $c['remark']; ?></td>
		 <td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?> </td>		
    </tr>
	<?php } ?>
</table>
<!--End of Data display of branch//--> 
<?php 
	 $dataBalanceBill = $this->CI->Payment_model->get_opd_patient_balance_payment($patient['id']);  
?>
<div class="clearfix"></div>
<?php if(!empty($dataBalanceBill['price'])){ ?>	 
  <div class="row mt-20"> 
  <div class="font-weight-bold">Balance: <?php echo $dataBalanceBill['price'] ? $dataBalanceBill['price']." Rs" : ""; ?></div>
  </div>
<?php } ?>	 
<!--No data-->
<?php
	if(count($dataBill)==0){
?>
 <div align="center"><h3>Data is not exists</h3></div>
<?php
	}
?>
<!--End of No data//-->
 
</div>
</div>


