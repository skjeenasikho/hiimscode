<?php 
$mmbMedicine = mmbMedicine;
if(isset($PatientMedicine) && $PatientMedicine ){
    $prodcode = array_map(function($value) use($mmbMedicine) {
        return (in_array($value['prodcode'], $mmbMedicine))? 1: 0;
    }, $PatientMedicine);

    if( in_array(1, $prodcode) ){
        echo '<tr>
            <td colspan="6" style="font-weight: 700">
                <div class="d-flex float-right">
                    <label>Has the doctor pitched "Madhumeh Mukt Bharat" program to the patient? <span class="text-danger">*</span></label>
                    <label style="margin-left: 10px;">Yes
                        <input type="radio" name="doctorPitch" required value="1" >
                    </label>
                    <label style="margin-left: 10px;">No
                        <input type="radio" name="doctorPitch" required value="0" >
                    </label>
                </div>		
            </td>
        </tr>';
    }
} 
?>