
<div class="padding_10">
	<a href="<?php echo site_url('clinicmain/therapy_bulk_bill'); ?>" class="btn btn-success float_right">Refresh</a>
</div>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Today Therapy List'); ?></h5>
<div class="clearfix"></div>
<!--Data display of branch-->
<div>
	<table class="table activate-select dt-responsive nowrap dtHorizontalExample" style="width: max-content;">
		<thead>
			<tr>
			<th><input type="checkbox" class="chk_boxes" label="check all"/> Check all</th>
			<th>#</th>
		    <th>UHID</th>
			<th>Branch</th>
			<th>Paitent</th>
			<th>Total Therapy</th>
		    <th>Date</th>
		  </tr>
		</thead>
		<tbody>
		  	<?php
			$j=1;
			 foreach($therapy as $c){
				 $dsid = $c['uhid'];
				 $products[$dsid][] = $c;
			$j++;
			 }
			 $productsarray = array_values($products);
			 // echo count($productsarray);
			 $arrayList=array_slice($productsarray,0,15);
			 $k=1;
			 
			 echo form_open_multipart('clinicmain/therapy_bulk_bill_proceed',array("class"=>"form-horizontal"));
			 foreach($arrayList as $key => $val) {
				  $getTotal = count($val);
				  $ids = array_column($val, 'id');
				  $thIds = implode(', ', $ids);
				  ?>
				  <input type="hidden" name="therapyIds_<?php echo $val[0]['patient_id']; ?>" value="<?php echo $thIds; ?>">
				  <input type="hidden" name="patient_type_<?php echo $val[0]['patient_id']; ?>" value="<?php echo $val[0]['patient_type']; ?>">
				 <tr>
				    <td><input type="checkbox" name="patientIds[]" class="chk_boxes1" id="chk_boxes1" value="<?php echo $val[0]['patient_id']; ?>"></td> 
				   <td><?php echo $k; ?></td>
		 		   <td style="vertical-align: top;"><a href="<?php echo site_url('clinicmain/therapy_detail/'.$val[0]['uhid'].'/'.$val[0]['id']); ?>"><?php echo $val[0]['uhid']; ?></a></td>
				   <td><span title="<?php echo $val[0]['branch_name']; ?>"><?php echo substr($val[0]['branch_name'], 0, 20);   ?></span></td>
		 	       <td><?php echo $val[0]['patient']; ?></td>
				   <td style="vertical-align: top;"><?php  echo $getTotal; ?></td>
				   <td><?php echo date("d-m-Y", strtotime($val[0]['created_at'])); ?></td>
			</tr><?php
				$k++;
			}
			?>
          <tr><td colspan="7"><input type="submit" id="btn_procees" class="btn btn-success" value="Proceed"></td></tr>
          </form>
		</tbody>
	</table>
</div>
<!-- Modal -->
<script type="text/javascript">
    $(document).ready(function() {
    $('.chk_boxes').click(function() {
        $('.chk_boxes1').prop('checked', this.checked);
    });
    
    $('#btn_procees').click(function () {
     checked = $("input[type=checkbox]:checked").length;
        if(!checked) {
            alert("You must check at least one checkbox.");
            return false;
        }else{
         if(confirm('Do you really want to proceed?')) {
          return true;
          }
          return false;
        }
   });

});
</script>
