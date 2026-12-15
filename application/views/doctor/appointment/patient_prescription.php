
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">


<style>
    .table-border table,
    .table-border th,
    .table-border td {
        border: 1px solid #D4D4D4;
        border-collapse: collapse;
          font-family: "Roboto", sans-serif;
    }

    table,
    th,
    td {
        border-collapse: collapse;
          font-family: "Roboto", sans-serif;
    }
    .select2-container--default .select2-selection--single{
        height:40px !important;
        min-width:200px !important;
    }
    tr#careDataList td{
        padding:5px;
    }
    body,p,div {
          font-family: "Roboto", sans-serif;
    }
    textarea {
    padding:5px;
     }
    textarea:focus-visible {
    outline: none;
    }
    .select2-container--default .select2-selection--single {
    border: none;
}
</style>
    
    <div style="position: relative;max-width: 1000px; margin: 50px auto; background-color: #fff;padding: 20px 40px; border:1px solid #000"> 
     <div style="max-width: 100px; margin: 0; padding: 0; float:right;"><a href="/doctor/appointment/prescription_pdf/<?php echo $prescription['id']; ?>" target="blank" class="btn btn-info">VIEW PDF</a></div>
         <table border="0" cellpadding="0" cellspacing="0" width="100%" style="border-bottom: 0;">
            <tbody>
                <tr>
                    <td style="width:15%">
                        <img src="<?php echo base_url('public/uploads/shuddhi_logo.png'); ?>" width="180" height="auto" alt="Logo">
                    </td>
                    <td style="padding:10px;">
                        <h1 style="text-align: center;font-size: 36px; color:#E78823; margin:0;margin-bottom:5px;"><?php echo $prescription['branch_firm_name']; ?></h1>
                        <p style="font-size: 14px; text-align: center;margin: 0;margin-bottom:5px;line-height: 20px;"><?php echo $prescription['branch_address']; ?>, 
                            <?php echo $prescription['branch_area']; ?>, <?php echo $prescription['branch_tehsil']; ?>, <?php echo $prescription['branch_district']; ?> ,
                            <?php echo $prescription['branch_state']; ?>-<?php echo $prescription['branch_pin_code']; ?> </p>
                        <p style="font-size: 14px; text-align: center;margin: 0;line-height: 20px;">PH.<?php echo $prescription['branch_phone']; ?></p>
                    </td>
                    <td style="width:12%">
                        <img src="<?php echo base_url('public/uploads/nabh.jpg'); ?> " width="120" height="auto" alt="Logo">
                    </td>
                </tr>
      
            </tbody>
        </table>
        <table style="width:100%">
            <tr>
                     
                    <td bgcolor="#fff" style="font-size: 16px; width:50%">
                        <p style="margin-bottom:12px;"><strong>Name :</strong> <?php echo $prescription['patient_name']; ?></p>
                        <p style="margin-bottom:12px;"><strong>W/O, D/O, S/O : </strong> <?php echo $prescription['parent_name']; ?></p>
                        <p style="margin-bottom:12px;"><strong>Age :</strong> <?php echo $prescription['age']; ?></p>
                        <p style="margin-bottom:15px;"><strong>Gender :</strong> <?php echo $prescription['gender']; ?></p>
                    </td>
                    <td bgcolor="#fff" style="font-size: 16px;width:50%">
                        <p style="margin-bottom:12px;"><strong>Dr. : </strong><?php echo $prescription['doctor_name']; ?></p>
                        <p style="margin-bottom:12px;"><strong>UHID No. : </stron> <?php echo $prescription['uhid']; ?></p>
                        <p style="margin-bottom:15px;"><strong>OPD No. : </strong> <?php echo $prescription['id']; ?></p>
                    </td>
                </tr>
           
        </table>
        <div style="font-size:20px;margin-bottom:12px;margin-top:12px;"><strong>Medicine Care Plan</strong></div>
       <?php echo form_open_multipart('doctor/appointment/prescription/'.$prescription['id'] ,array("class"=>"form-horizontal formMedicine")); ?>
        <input type="hidden" name="patient_uhid" value="<?php echo $prescription['uhid']; ?>">
        <input type="hidden" name="doctor_id" value="<?php echo $prescription['doctor_id']; ?>">
        <table class="table-border" bgcolor="#fff" id="prescriptiontable"
            style="border:1px solid #000;padding:15px; font-size: 15px;width: 100%;">
            <tbody>
                <tr>
                    <th align="center" style="padding:10px;">Medicine Name*</th>
                    <th align="center" style="padding:10px;">Risks*</th>
                    <th align="center" style="padding:10px;">Benefits*</th>
                    <th align="center" style="padding:10px;">Alternative</th>
                    <th></th>
                </tr>
                <?php 
                if(!empty($prescription['caredata'])){
                    $presData=json_decode($prescription['caredata']['medicine_care_plan']);
                    foreach($presData->medicine as $key=>$caredata){
                      echo "<tr id='careDataList_".$key."'>";
                      echo "<td style='padding:10px;'><input type='hidden' name='medicine[]' value='".$caredata."'>$caredata</td>";
                      echo "<td style='padding:10px;'><textarea style='border: none;resize: none;' name='risk[]' id='risk'>".$presData->risk[$key]."</textarea></td>";
                      echo "<td style='padding:10px;'><textarea style='border: none;resize: none;' name='benefits[]' id='benefits'>".$presData->benefits[$key]."</textarea></td>";
                      echo "<td style='padding:10px;'><textarea style='border: none;resize: none;' name='alternative[]' id='alternative'>".$presData->alternative[$key]."</textarea></td>";
                      echo "<td style='padding:10px;'><button style='border:none' type='button' title='Remove' id='medicine_remove' class='careDataList_".$key."'> <i class='fa fa-trash m-1'></i></button></td>";
                      echo "</tr>";
                    }
                  }
                 ?>
                <tr id="lastRow">
                    <td>
                     <?php
                      $this->CI->load->model('Medicine_model');
                      $dataArr = $this->CI->Medicine_model->get_branch_medicine($prescription['branch_id']);
        	         ?>
        	        <select name="medicine[]" id="pres_medicine" class="form-control select_search" required>
        	           <option value='0'>---- Select ----</option>
        			    <?php
        				 for($i=0;$i<count($dataArr);$i++)
        				 {
        				?>
        				<option value="<?=$dataArr[$i]['name']?>" data-id="<?=$dataArr[$i]['id']?>"><?=ucfirst($dataArr[$i]['name'])?> (<?=$dataArr[$i]['remaining_quantity']?>)</option>
        				<?php
        				 }
        				?>
        			   </select>
			        </td>
                    <td><textarea style='border: none;resize: none;' name="risk[]" id="risk"></textarea></td>
                    <td><textarea style='border: none;resize: none;' name="benefits[]" id="benefits"></textarea></td>
                    <td><textarea style='border: none;resize: none;' name="alternative[]" id="alternative"></textarea></td>
                    <td></td>
                </tr>
            </tbody>
        </table>
        <div style="width:100%; margin:6px 0; text-align:right;">
            <input style=" max-width:300px; padding:5px 15px" type="button" value="Add more.." onclick="addNewRow()" />
        </div>
        <div style="font-size:14px;margin-bottom:5px;;width:100%; padding:10px">
            <strong>Outcome:</strong><br>
            <textarea  style="padding:10px; width:100%" name="outcome" rows="3" cols="100"><?php echo !empty($prescription['caredata']['outcome']) ? trim($prescription['caredata']['outcome']) : ''; ?></textarea>
        </div>
         <div style="font-size:14px;margin-bottom:5px;width:100%; padding:10px">
            <strong>Pathya: </strong><br>
            <textarea  style="padding:10px; width:100%" name="pathya" rows="3" cols="100"><?php echo !empty($prescription['caredata']['pathya']) ? trim($prescription['caredata']['pathya']) : ''; ?></textarea>
            </div>
        <div style="font-size:14px;margin-bottom:5pxwidth:100%; padding:10px">
            <strong>Apathya:</strong><br>
            <textarea  style="padding:10px; width:100%" name="apathya" rows="3" cols="100"><?php echo !empty($prescription['caredata']['apathya']) ? trim($prescription['caredata']['apathya']) : ''; ?></textarea>
            </div>
          <div style="font-size:14px;margin-bottom:5px;width:100%; padding:10px">
            <strong>Preventive Measures:</strong><br>
            <textarea style="padding:10px; width:100%" name="preventive" rows="3" cols="100"><?php echo !empty($prescription['caredata']['preventive_measures']) ? trim($prescription['caredata']['preventive_measures']) : ''; ?></textarea>
            </div>
          <div style="font-size:14px;margin-bottom:5px;width:100%; padding:10px"> 
            <input type="submit" name="submitPresc" class="btn btn-info" value="save Changes" >
            <div style="max-width: 100px; margin: 0; padding: 0; float:right;"><a href="/doctor/appointment/prescription_pdf/<?php echo $prescription['id']; ?>" target="blank" class="btn btn-info">VIEW PDF</a></div>
          </div>    
    </div>
<?php echo form_close(); ?>
<script>
$('.select_search').select2();
function addNewRow(){
   // $(this).find(':selected').attr('data-id')
  var selDataid = $('#prescriptiontable option:selected').attr('data-id');
  var selMedicine = $('#prescriptiontable option:selected').val();
  var getRisk = $('#prescriptiontable #risk').val();
  var getBenefits = $('#prescriptiontable #benefits').val();
  var getAlternative = $('#prescriptiontable #alternative').val();
  if(selMedicine!=0 && getRisk!='' && getBenefits!=''){
  var str ='<tr id='+selDataid+'><td><textarea name="medicine[]" hidden>'+selMedicine+'</textarea>'+selMedicine+'</td><td><textarea name="risk[]">'+getRisk+'</textarea></td><td><textarea name="benefits[]">'+getBenefits+'</textarea></td><td><textarea name="alternative[]">'+getAlternative+'</textarea></td><td><button type="button" title="Remove" id="medicine_remove" class="'+selDataid+'"> <i class="fa fa-trash m-1"></i></button></td></tr>';
  $('#prescriptiontable tr:last').before(str);
  $('#lastRow #risk').val('');
  $('#lastRow #benefits').val('');
  $('#lastRow #alternative').val('');
  }else{
      alert('Please select/enter mandatory Field');
      return false;
  }
}
$('#prescriptiontable').on('click', '#medicine_remove', function () { 
      var removeID=$(this).prop('class'); 
      $("#"+removeID).remove();
    });
    
</script>