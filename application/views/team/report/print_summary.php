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
<!--Data display of patient-->  
<style>
.container-fluid {
    width: 100%;
    display: block;
    margin: 0px auto;
    border: 1px solid #ccc;
    padding: 20px;
	font-family: sans-serif;
}
.card p{font-size:13.6px; letter-spacing:.6px; font-weight: 600;}
.card1 p{font-size:12.2px; letter-spacing:.5px; font-weight: 900; color:#000;}
.card1 .card1-p{font-size:12.4px; letter-spacing:.5px; font-weight: 900; color:#000; }
.card1, .card2 span {
    font-size: 13.6px;
    letter-spacing: .6px;
    line-height: 25px;
    color: #848383;
}

.card3 span{
    font-size: 15.4px;
    font-weight: 600;
    letter-spacing: .6px;
	color:#494848c2;
}
.sub-card4 p{font-size: 15.4px; letter-spacing:.7px; padding:5px 0px; margin:0px;}
.card5 p{
    font-size: 16.4px;
    letter-spacing: .7px;
	color:#494848c2;
	line-height:28px;
}
.sub-card5 p{margin:0px;}
.sub-card5 span{font-weight:500;}
.sub-card5 {float: right; }
.medi-text{font-size: 15.4px;
    font-weight: 600;
    letter-spacing: .6px;
	color:#494848c2;}
table tr td{font-size:14px;}
.cont-end p {
    line-height: 29px;
    letter-spacing: .4px;
}
</style>
<?php 
$this->CI =& get_instance();
$this->CI->load->database();	
$this->CI->load->model('Doctor_model');
$dataArr = $this->CI->Doctor_model->get_doctor($patient['doctor_id']);		  
?>
<div class="container-fluid">
<table width="100%">
	<tr>
	<td width="15%"><img src="<?=base_url()?>public/uploads/hiims-Logo.png"></td>
	<td width="70%" style="text-align:center; line-height:24px; font-size:13px;"><strong>HOSPITAL & INSTITUTE OF INTEGRATED MEDICAL SCIENCES</strong><br>Chandigarh - Delhi Highway, Back Side of Jugraj Dhaba, Opp. Halidiram, Derabassi. 9872447723</td>
	<td width="15%"><img src="<?=base_url()?>public/uploads/Shuddhi-Logo.png"></td>
	</tr>
</table>
<table style="font-size:12.8px;">
	<tr width="100%">
	<td width="10%">UHID:</td>
	<td width="22%"><?=$patient['uhid'];?></td>
	<td width="7%">IPD</td>
	<td width="22%"><?=$patient['patient_id'];?></td>
	<td width="12%">Bed No:</td>
	<td width="25%"><?=$patient['bed_number'];?></td>
	<td width="9%">Date</td>
	<td width="17%"><?=date('d-m-Y');?></td>
	</tr>
</table>
<div class="card1" style=" border:1px solid #ccc; border-radius:10px; margin-top:10px;">
    <div style=" padding:10px;">
	<span style="padding-right:5px;">Patient’s Name:&nbsp; </span>
	<span class="card1-p"  style="margin-right:15px;"><?=$patient['patient'];?>&nbsp; &nbsp; &nbsp; </span>
	<span style="padding-right:5px;"> Age:&nbsp; </span>
	<span class="card1-p"> <?=$patient['age'];?>&nbsp; &nbsp; &nbsp; </span>
	<span style="padding-right:5px;"> Sex:&nbsp; </span>
	<span class="card1-p"> <?=$patient['gender'];?>&nbsp; &nbsp; &nbsp; </span>
	<span style="padding-right:5px;"> W/o, S/o, D/o:&nbsp; </span>
	<span class="card1-p"> <?=$patient['parent_name'];?>&nbsp; &nbsp; &nbsp; </span>
	<span style="padding-right:5px;"> Address:&nbsp; </span>
	<span class="card1-p"> <?=$patient['address'];?>&nbsp; &nbsp; &nbsp; </span>
	<span style="padding-right:5px;"> City:&nbsp; </span>
	<span class="card1-p"> <?=$patient['city'];?>&nbsp; &nbsp; &nbsp; </span>
	<span style="padding-right:5px;"> Pin Code:&nbsp; </span>
    <span class="card1-p">176043&nbsp; &nbsp; &nbsp; </span>
	<span style="padding-right:5px;"> Date of Admission:&nbsp; </span>
	<span class="card1-p"><?php echo date("d-m-Y", strtotime($patient['registration_date'])); ?>&nbsp; &nbsp; &nbsp; </span>
	<span style="padding-right:5px;"> Date of Discharge:&nbsp;  </span>
	<span class="card1-p"><?php echo date("d-m-Y", strtotime($patient['created_at'])); ?> &nbsp; &nbsp;</span>
	<span style="padding-right:5px;"> Time of Admission:&nbsp;  </span>
	<span class="card1-p"><?php echo date(" h:i A", strtotime($patient['registration_date'])); ?> &nbsp; &nbsp; &nbsp; </span>
	<span style="padding-right:5px;"> Time of Discharge:&nbsp; </span>
	<span class="card1-p"><?php echo date("h:i A", strtotime($patient['created_at'])); ?> &nbsp; &nbsp; &nbsp; </span>
	<p style="padding: 5px 0px 0px 0px; margin:0px;">
	 <span style="padding-right:5px; font-size: 14.4px;"> (Chief Consultant)  &nbsp;&nbsp;</span>	
	 <span style='font-size: 14.2px;'> <?php echo $dataArr['name']; ?> </span>
	</p>
	</div>	
  </div>
<div class="card2" style=" margin-top:0px;">
    <div style=" padding:15px;">
	<span class="text-heading" style="padding-right:5px; font-size:15px !important; color:#000;"> Chief Complaint and History :</span>
	<span style="line-height:24px;"> <?=$patient['chief_complaint'];?></span><br><br>
	<span style="padding-right:5px; font-size:15px !important; color:#000;"> Past Medical History :</span>
	<span style="line-height:24px;"> <?=$patient['medicine_history'];?></span><br><br>
	<span style="padding-right:5px; font-size:15px !important; color:#000;"> Family History </span><br>
	<?php if(!empty($patient['guardian_medical_history']) || !empty($patient['guardian_medical_history2']) || !empty($patient['spouse_medical_history'])){ ?>
	<?php if(!empty($patient['guardian_medical_history'])){ ?>
	<span style="line-height:24px;  color:#333;"> <?=$patient['guardian_name'];?></span>: &nbsp;<span style="line-height:24px;"> <?=$patient['guardian_medical_history'];?></span><br>
	<?php } if(!empty($patient['guardian_medical_history2'])){ ?>
	<span style="line-height:24px;  color:#333;"> <?=$patient['guardian_name2'];?></span>: &nbsp;<span style="line-height:24px;"> <?=$patient['guardian_medical_history2'];?></span><br>
	<?php } if(!empty($patient['spouse_medical_history'])){ ?>
	<span style="line-height:24px; color:#333;"> <?=$patient['spouse_name'];?></span>: &nbsp;<span style="line-height:24px;"> <?=$patient['spouse_medical_history'];?></span>
	<?php } 
	}else{ echo "N\A"; }?>
	</div>
</div>
<div class="card3" style=" margin-top:0px; padding-left:15px;">
	<p><span style=" padding:0px 5px 0px 0px; font-size:15px !important; color:#000;"> Investigation : </span><span style="padding-right:5px;"> <?=$patient['investigation'];?></span></p>
	<p style=" padding:0px; margin:0px;"><span style="padding-right:5px; font-size:15px !important; color:#000;">Panchkarma Procedure : </span><span style="padding-right:5px;"> <?=$patient['panchkarma_procedure'];?></span><p>
	<p style=" padding:0px; margin:0px;"><span style="padding-right:5px; font-size:15px !important; color:#000;"> Diagnosis and Treatment Summary : </span><span style="padding-right:5px;"> <?=$patient['diagnose_treatment'];?></span><p>
</div>
<div class="card4">
	<div style=" padding:0px 15px 15px 15px; align-items: center;">
		<p style="margin-top:0px;"><span style="padding-right:5px; font-size:15px !important; color:#000;"> Diet Advise on Discharge : </span><span style="padding-right:5px;"> <?=$patient['diet_advise'];?></span><p>
		<p style="margin-top:20px;"><span style="padding-right:5px;">Follow up: </span><span style="padding-right:5px;"> <?=$patient['follow_up'];?></span><p>
		<div class="sub-card4">
			<p>1. When to Obtain Emergency Call </p>
			<p style='font-size: 12.4px;' class='medi-text'> 1) ............. </p>
			<p style='font-size: 12.4px;' class='medi-text'> 2) .............</p>
		</div>
		<div class="sub-card4">
			<p>2. Medicine After Discharge </p>
			<?php 
			$this->CI =& get_instance();
			$this->CI->load->database();	
			$this->CI->load->model('Medicine_model');
			$medicineArr = $this->CI->Medicine_model->get_patient_medicine_list($patient['patient_id']);
			$sr=A;
			foreach($medicineArr as $c){
			if(!empty($c['medicine_id'])){
			$medicineData = $this->CI->Medicine_model->get_medicine($c['medicine_id']);
			 echo "<p style='font-size: 12.4px;' class='medi-text'> $sr) ".$medicineData['name']." &nbsp;  &nbsp; Days:".$c['days']."</p>";
			}else{
			 echo "<p style='font-size: 12.4px;' class='medi-text'> $sr) ".$c['medicine_name']." &nbsp;  &nbsp; Days:".$c['days']."</p>";	
			}
			$sr++; 
			}
			?>
		</div>
	</div>
 </div>
<table style="font-size:12.8px;" class="cont-end" width="100%">
    <tr>
    <td width="50%"><div style="width:45%">
		<p>Other discharge grounds (If any) - DAMA/LAMA/DOPR Condition at time of discharge </p>
		<span><span style="padding-right:5px;"> <?=$patient['discharge_remark'];?></span></span>
	</td>
    <td width="50%" align="right"><div class="sub-card5" style="width:50%">
		<p>
			<span>Name</span>
			<span>..................</span>
		</p>
		<p>
			<span>Sign</span>
			<span>..................</span>
		</p>
		<p>
			<span>Date</span>
			<span>..................</span>
		</p>
	</td>
    </tr>
</table>
    </div>
<!--End of Data display of patient//--> 