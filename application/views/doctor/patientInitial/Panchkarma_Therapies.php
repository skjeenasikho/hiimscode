<?php 
    $panchKarmaFullHistory = $pastHistory;
    visitHistory(['visitHistory' => $panchKarmaFullHistory, 'type' => 'col']);
?>
<section id="panchkarmaSection">
    <?php 
        //$panchKarmaCurrent = $details;
        //$panchKarmaCurrent = multipleJsonRecord($panchKarmaCurrent??[]);
        function multipleJsonRecordPanchkarma($jsonEncode) {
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
        $panchKarmaCurrentJson = $details;
        $panchKarmaCurrentProcessed = multipleJsonRecordPanchkarma($panchKarmaCurrentJson ?? []);
        $panchKarmaCurrentSummary = $panchKarmaCurrentProcessed['panchKarmaCurrent'] ?? [];
        $therapiesData = $panchKarmaCurrentProcessed['Panchkarma_Therapies'] ?? [];
        $therapiesRows = multipleJsonRecord($therapiesData);
        $panchKarmaCurrent = $therapiesRows;
        $x = 0;   
        do{ 
            ?>
            <div class="row m-0"> 
                <?php 
                    if(!$x){
                        echo '<label for="panch_karma" class="col-md-12 control-label"><b>Panchkarma Therapies (पंचकर्म चिकित्सा)</b></label>';
                    }
                ?>
                <div class="col-md-4 panchkarmaDropDown">
                    <?php if(!$x){ echo '<label>Therapy</label>'; }  ?>
                    <select class="globalSelect2 selectToolDropdown initTherapySelect2 form-control add-medicine-initial" id="paid_panchkarma_id" name="Therapy[]" onchange="checkTherapy(this)" >
                        <option value="">--Select--</option>
                        <?php 
                            if($panchKarma){
                                foreach($panchKarma as $key => $value){
                                    $selected = "";
                                    $TherapySelected = explode('__', $panchKarmaCurrent[$x]['Therapy']);
                                    if( isset($TherapySelected[0]) && $value->id == $TherapySelected[0] ){
                                        $selected = "selected";
                                    }
                                    echo "<option {$selected} value='{$value->id}__{$value->name}'>{$value->name}</option>";
                                }
                            }
                        ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <?php if(!$x){ echo '<label>No of Therapy or Naturopathy</label>'; }  ?>
                    <select class="form-control add-medicine-initial" name="qty[]">
                        <option value="">--Select--</option>
                        <?php 
                            for($i = 1; $i <= 10; $i++){
                                $selected = "";
                                if( isset($panchKarmaCurrent[$x]['qty']) && $panchKarmaCurrent[$x]['qty'] == $i ){
                                    $selected = "selected";
                                }
                                echo "<option {$selected} value='{$i}'>{$i}</option>";
                            }
                        ?>
                    </select>
                </div>

                <div class="col-md-4 <?= $x?'d-flex':''; ?>">
                    <?php if(!$x){ echo '<label>Therapist</label>'; }  ?>
                    <select name="Therapist[]" id="Therapist" class="form-control">
                        <option value="">--select--</option>
                        <?php 
                            foreach($therapists as $value){
                                $selected = "";
                                $TherapiestSelected = explode('__', $panchKarmaCurrent[$x]['Therapist']);
                                if( isset($TherapiestSelected[0]) && $value->id == $TherapiestSelected[0] ){
                                    $selected = "selected";
                                }
                                echo "<option {$selected} value='{$value->id}__{$value->name}'>{$value->name}</option>";
                            }
                        ?>
                    </select>
                    <?php if($x){
                            echo '<div class="trash-col bg-danger p-1 removeClone rounded-right"><i class="fa fa-trash  text-light" aria-hidden="true"></i></div>';
                    } ?>
                </div>
            </div>
        <?php $x++; }while($x < count($panchKarmaCurrent));
    ?>
    <button type="button" class="addMoreTr text-info font-weight-bold" style="border: none; background: none; ">+ Add</button>

    <label class="col-md-12"><b>Remarks</b></label>
    <div class="col-md-12">
        <textarea type='text' rows="6" name='panchKarmaCurrent[summary_remark]' rows="1" class='form-control m-0'><?= ($panchKarmaCurrentSummary['summary_remark']?? '') ?></textarea>
    </div>
</section>