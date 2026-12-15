<form action='<?= base_url("diagnosticServices/saveReport") ?>' method="POST" >
    <input type='hidden' name='patient_id' value='<?= segment(3) ?>' >
    <input type='hidden' name='uhid' value='<?= $patient->uhid??'' ?>' >
    <input type='hidden' name='patient_admit' value='<?= $_GET['active']??'' ?>' >
    <table class='table table-bordered'>
        <thead class="table-active">
            <tr>
            <th>Name</th>
            <th class='d-none'>Quantity</th>
            <th>Group</th>
            <th>Sub Category</th>
            <th>Rate</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class='reportSelectedTd'>
                <select class='labTestReport' name="report[]" id="parentLabTestReport">
                    <option value=''>--Select--</option>
                    <?php 
                    if($listing){
                        foreach($listing as $key => $value){
                        $dataType = "";
                        foreach($value as $childKey => $childvalue){
                            if(in_array($childKey,  ['created_at', 'updated_at'])){
                            continue;
                            }
                            $dataType .= "data-{$childKey}= '{$childvalue}' ";
                        }
                        echo "<option value='{$value->id}' {$dataType} >{$value->itemName}</option>";
                        }
                    }
                    ?>
                </select>
                </td>
                <td class='d-none'>
                <span class='qty'><select name='qty[]'><option value='1'>1</option></select></span>
                </td>
                <td>
                <span class='grpName'>N/A</span>
                </td>
                <td>
                <span class='subCatName'>N/A</span>
                </td>
                <td class='p-0'>
                <div class='lastReportTd d-flex' style='justify-content: space-between;'>
                    <div class='rate pl-1'>N/A</div>
                    <button style='padding: 5px; !important;' class='btn btn-danger trDeleteAccess m-0 d-none'><i class='fa fa-trash text-light'></i></button>
                </div>
                </td>
            </tr>
        </tbody>
    </table>
    <div class='form-footer d-flex' style="justify-content: space-between;">
        <p type="button" class='text-secondary m-0 addMore' style="padding: 0px 5px;">Add More <i class="fa fa-plus" aria-hidden="true"></i></p>
        <button type="submit" class='btn btn-success text-light'>Save</button>
    </div>
</form>