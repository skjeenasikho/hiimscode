<?php 
    $treatmentFullHistory = $pastHistory;
    #09-05-2026 (Pass treat in Treatment case)
    visitHistory(['visitHistory' => $treatmentFullHistory, 'type' => 'col', 'sort' => ['Medicine', 'qty', 'Frequency', 'Dosage' , 'Days', 'Remarks'], 'treat' => true]);
?>
<section id="medicineSection">
    <?php 
        //$Treatment = $details;
        //$Treatment = multipleJsonRecord($Treatment??[]);
        function multipleJsonRecordTreatment($jsonEncode) {
            $data = [];
            
            if (is_string($jsonEncode)) {
                $jsonDecode = json_decode($jsonEncode);
            } else {
                $jsonDecode = json_decode(json_encode($jsonEncode));
            }
            
            if ($jsonDecode) {
                foreach ($jsonDecode as $key => $value) {
                    // Keep Treatment separate (don't restructure it)
                    if ($key === 'Treatment' || $key === 'panchKarmaCurrent') {
                        $data[$key] = (array)$value;
                    }
                    // Restructure everything else
                    else {
                        foreach ($value as $childKey => $childValue) {
                            if ($childValue) {
                                $data[$key][$childKey] = $childValue;
                            }
                        }
                    }
                }
                $data = array_filter($data);
            }
            return $data;
        }
        $TreatmentJson = $details;
        $treatmentProcessed = multipleJsonRecordTreatment($TreatmentJson ?? []);
        $treatmentSummary = $treatmentProcessed['Treatment'] ?? [];
        $medicineData = $treatmentProcessed['Treatment_Medicine'] ?? [];
        $medicineRows = multipleJsonRecord($medicineData);
        $Treatment = $medicineRows;
        $x = 0;   
        do{ 
            ?>
            <div class="row m-0"> 
                <?php 
                    if(!$x){
                        echo '<label for="panch_karma" class="col-md-12 control-label"><b>Treatment (इलाज)</b></label>';
                    }
                ?>
                <div class="col-md-3 medicineDropDown">
                    <?php if(!$x){ echo '<label>Medicine</label>'; }  ?>
                    <select class=" selectToolDropdown initSelect2 form-control add-medicine-initial" id="paid_medicine_id" name="Medicine[]" onchange="addQtyByProduct(this)">
                        <option value="">--Select--</option>
                        <?php 
                            if($medicine){
                                foreach($medicine as $key => $value){
                                    $label = str_replace('_',' ',$key);
                                    echo "<optgroup label='{$label}'>";
                                    foreach($value as $childKey => $childValue){
                                        $selected = "";
                                        $medicineSelected = explode('__', $Treatment[$x]['Medicine']);
                                        if( isset($medicineSelected[0]) && $childValue->id == $medicineSelected[0] ){
                                            $selected = "selected";
                                        }
                                        echo "<option value=\"{$childValue->id}__{$childValue->name}\" labelType=\"{$label}\" qty=\"{$childValue->remaining_quantity}\" price=\"{$childValue->price}\" {$selected}>{$childValue->name}</option>";
                                    }
                                    echo "</optgroup>";
                                }
                            }
                        ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <?php if(!$x){ echo '<label>QTY</label>'; }  ?>
                    <select class="form-control add-medicine-initial" name="qty[]">
                        <option value="">--Select--</option>
                        <?php 
                            if(isset($Treatment[$x]['qty'])){
                                echo "<option selected value='{$Treatment[$x]['qty']}'>{$Treatment[$x]['qty']}</option>";
                            }
                        ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <?php 
                        $treatDos = [
                            "1-1-1","1-0-1","1-1-0","0-1-1",
                            "0-0-1","1-0-0","2-2-2","2-0-2","0-0-2"
                        ]; 
                    ?>
                    <?php if(!$x){ echo '<label>Frequency</label>'; }  ?>
                    <select name="Frequency[]" id="frequency" class="form-control">
                        <option value="">--select--</option>
                        <?php 
                            foreach($treatDos as $value){
                                $selected = "";
                                if( isset($Treatment[$x]['Frequency']) && $value == $Treatment[$x]['Frequency'] ){
                                    $selected = "selected";
                                }
                                echo "<option {$selected} value='{$value}'>{$value}</option>";
                            }
                        ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <?php 
                        $treatFreq = [
                            "Tablet", "1/4", "1/2-Spoon :2.5ml","1-Spoon :5ml","2-Spoon :10ml", "3-Spoon :15ml",
                            "4-Spoon :20ml","10-Mg",
                            "20-Mg","30-Mg","50-Mg","100-Mg","150-Mg",
                            "200-Mg","250-Mg","300-Mg","500-Mg"];
                            
                            $drop = [];

                            for($dropI = 1; $dropI <= 8;$dropI++){
                                $drop[] = 5 * $dropI. " Drop";
                            }
                            
                            $treatFreq = array_merge($treatFreq,$drop);
                            
                    ?>
                    <?php if(!$x){ echo '<label>Dosage</label>'; }  ?>
                    <select name="Dosage[]" id="dosage" class="form-control" >
                        <option value="">--select--</option>
                        <?php 
                            foreach($treatFreq as $value){
                                $selected = "";
                                if( isset($Treatment[$x]['Dosage']) && $value == $Treatment[$x]['Dosage'] ){
                                    $selected = "selected";
                                }
                                echo "<option {$selected} value='{$value}'>{$value}</option>";
                            }
                        ?>
                    </select>
                </div>
                <div class="col-md-1 form-group <?= $x?'d-flex':''; ?>">
                    <?php if(!$x){ echo '<label>Days</label>'; }  ?>
                    <input type="text" class="form-control mt-0" name="Days[]" value="<?= $Treatment[$x]['Days']??'' ?>" >
                </div>
                <div class="col-md-2 form-group <?= $x?'d-flex':''; ?>">
                    <?php if(!$x){ echo '<label>Remarks</label>'; }  ?>
                    <input type="text" class="form-control mt-0" name="Remarks[]" value="<?= $Treatment[$x]['Remarks']??'' ?>" >
                    <?php if($x){
                            echo '<div class="trash-col bg-danger p-1 removeClone rounded-right"><i class="fa fa-trash  text-light" aria-hidden="true"></i></div>';
                    } ?>
                </div>
            </div>
        <?php $x++; }while($x < count($Treatment));
    ?>

    <button type="button" class="addMoreTr text-info font-weight-bold" style="border: none; background: none; ">+ Add</button>
    <label class="col-md-12"><b>Remarks</b></label>
    <div class="col-md-12">
        <textarea type='text' rows="6" name='Treatment[summary_remark]' rows="1" class='form-control m-0'><?= ($treatmentSummary['summary_remark']?? '') ?></textarea>
    </div>
</section>