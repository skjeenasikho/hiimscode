<?php 

function __printTableNutritional($args){
    extract($args);
    if(isset($fullHistoryDetails) && $fullHistoryDetails ){
        echo "<div class='col-md-{$colSize['md']} col-md-{$colSize['sm']}'>";
        echo "<div class='card same-height bg-light border-light'>";
        echo "<div class='card-body'>";
        if(isset($title)){
            echo "<h6 style='background: #003366;
                    color: #fff;
                    display: inline-grid;
                    font-size: 16px;
                    padding: 7px;
                    margin-bottom: 0;'>{$title}</h6>";    
        }
        foreach($fullHistoryDetails as $key => $value){
            if (isset($sort)) {
                $value = (array)($value);
                uksort($value, function ($a, $b) use ($sort) {
                    return array_search($a, $sort) - array_search($b, $sort);
                });
            }
            //echo "<p style='background: #36454F; color: #fff; padding: 2px; font-size: 10px;'>{$key}</p>";

            if(isset($statusCheck)){
                $yesOrNo = reset(array_values($statusCheck));
                if($yesOrNo == 'no'){
                    echo "<span>".ucfirst($yesOrNo)."</span>" ;
                    continue;
                }
            }

            if(isset($image) && isset($value->tongue_image) && $value->tongue_image ){ 
                $img = base_url($value->tongue_image);
                echo "<img src='{$img}' height='200px' width='100%' />";
            }

            echo '<table class="table">';
            if(isset($column)){
                $chunk = array_chunk((array)$value, $column, true);
                foreach($chunk as $chunkValue){

                    echo "<tr>";
                    foreach($chunkValue as $chunkChildkey => $chunkChildValue){
                        $chunkChildkey = str_replace(['_', 'bracketStart', 'bracketClose'], [' ','(', ')'], $chunkChildkey);
                        echo  "<td>{$chunkChildkey} : {$chunkChildValue}</td>";
                    }
                    echo "</tr>";
                        
                }
                
            }else{
                if(isset($axesType) && $axesType == 'x' ){
                    echo '<tr>';
                    
                    foreach($value as $childKey => $childValue){
                        $childKey = str_replace('_', ' ', ucfirst($childKey));
                        if(isset($label)){
                            $childKey = $label[$childKey];
                        }
                        echo "<td><strong>{$childKey}</strong></td>";
                    }
                    echo '</tr>';
                    echo '<tr>';
                    foreach($value as $childKey => $childValue){

                        if(isset($medicine)){
                            $childValue = preg_replace('/^.*?__/', '', $childValue);
                        }

                        if(isset($childValue->dropdown)){
                            $childValue->dropdown = ucfirst($childValue->dropdown);
                        }
                        if(isset($childValue->dropdown)){
                            $childValue->dropdown = ucfirst($childValue->dropdown);
                            if(!$childValue->dropdown){$childValue->dropdown = '---'; }
                            echo "<td>{$childValue->dropdown}</td>";
                        }else{
                            if(is_array($childValue) || is_object($childValue) ){
                                if(isset($multiListType) ){
                                    $ul = "<ul>";
                                    foreach($childValue as $valueList){
                                        $ul .= "<li>{$valueList}</li>";
                                    }
                                    $ul .= "</ul>";
                                    $childValue = $ul;
                                }else{
                                    $childValue = implode('<br/>', $childValue);
                                }
                            }

                            if(!$childValue){$childValue = '---'; }
                            echo "<td>{$childValue}</td>";
                        }
                    }
                    echo '</tr>';

                } else if(isset($axesType) && $axesType == 'x-multi'){
    // ✅ One header row + multiple data rows
    echo '<tr>';
    foreach($value as $childKey => $childValue){
        $childKey = str_replace('_', ' ', ucfirst($childKey));
        if(isset($label)){ $childKey = $label[$childKey]; }
        echo "<td><strong>{$childKey}</strong></td>";
    }
    echo '</tr>';

    // find row count from first array field
    $rowCount = 0;
    foreach($value as $v){ if(is_array($v)){ $rowCount = count($v); break; } }

    for($i = 0; $i < $rowCount; $i++){
        echo '<tr>';
        foreach($value as $childKey => $childVal){
            $cellVal = is_array($childVal) ? ($childVal[$i] ?? '') : $childVal;
            // strip medicine prefix
            if(isset($medicine) && is_string($cellVal)){
                $cellVal = preg_replace('/^.*?__/', '', $cellVal);
            }
            if(!$cellVal){ $cellVal = '---'; }
            echo "<td>{$cellVal}</td>";
        }
        echo '</tr>';
    }
} else{
                    foreach($value as $childKey => $childValue){
                        if(isset($image) && isset($childKey) && $childKey == 'tongue_image'){ 
                            continue;
                        }
                        $childKey = str_replace('_', ' ', ucfirst($childKey));
                        if(isset($childValue->dropdown)){
                            $childValue->dropdown = ucfirst($childValue->dropdown);
                        }
                        echo '<tr>';
                        if(isset($label)){
                            $childKey = $label[$childKey];
                        }
                        echo "<td><strong>{$childKey}</strong></td>";
                        if(isset($childValue->dropdown)){
                            
                            $childValue->dropdown = ucfirst($childValue->dropdown);
                            if(!$childValue->dropdown){$childValue->dropdown = '---'; }
                            echo "<td>{$childValue->dropdown}</td>";
                        }else{
                            if(is_array($childValue) || is_object($childValue) ){
                                if(isset($multiListType) ){
                                    $ul = "<ul>";
                                    foreach($childValue as $valueList){
                                        $ul .= "<li>{$valueList}</li>";
                                    }
                                    $ul .= "</ul>";
                                    $childValue = $ul;
                                }else{
                                    $childValue = implode('<br/>', $childValue);
                                }
                            }
                            if(!$childValue){$childValue = '---'; }
                            echo "<td>{$childValue}</td>";
                        }
                        if(isset($childValue->remark)){
                            if(!$childValue->remark){$childValue->remark = '---'; }
                            echo "<td>{$childValue->remark}</td>";
                        }
                        echo '</tr>';
                    }

                }

            }
            echo '</table>';    
            
        }
        echo "</div></div>";
        echo "</div>";
    }    
}
?>
<style>
    .same-height {
        display: flex;
        flex-direction: column;
        height: 95%;
    }

    .row.d-flex {
        display: flex;
        flex-wrap: wrap;
    }

    .row.d-flex > [class*="col-"] {
  display: flex;
}

.row.d-flex > [class*="col-"] > .card {
    flex: 1;
}

</style>
<div class="containerAsses">
    <div class="row">
        <div class="col-md-12 pl-0">
            <div class="title-assessment py-2">
                <a href="<?= $_GET['back'] ?? '' ?>" class="btn btn-success text-light"><i class="fa fa-arrow-left"
                        aria-hidden="true"></i> Back</a>
            </div>
            <div class="content-assessment-card">
                <div class="card-body pt-0" style='padding-left: 5px; padding-right: 5px;'>
                      
                    <div class="content row d-flex">
                    <?php 
                        __printTableNutritional([ 'title' => 'Tongue(जीभ)', 'fullHistoryDetails' => $fullHistoryDetails['Tongue_Pulse_Eyes_Nails']['tongueList']??[], 'image' => true, 'colSize' => ['md' => 6, 'sm' => 6 ] ]);

                        echo "<div class='mb-4'></div>";

                        __printTableNutritional([ 'title' => 'Diagnosis' , 'fullHistoryDetails' => $fullHistoryDetails['Balance_disorders']['diagnisis']??[], 'axesType' => 'y', 'sort' => ['provisional_Diagnosis', 'final_Diagnosis', 'line_treatment'], 'colSize' => ['md' => 6, 'sm' => 6 ]]);

                        echo "<div class='mb-4'></div>";
                        
                        //__printTableNutritional([ 'title' => 'Treatment (इलाज)' , 'fullHistoryDetails' => multipleJsonRecord($fullHistoryDetails['Treatment'])??[], 'axesType' => 'x', 'medicine' => true, 'sort' => ['medicine', 'qty', 'Dosage', 'Frequency', 'Days', 'Remarks'], 'colSize' => ['md' => 12, 'sm' => 12 ] ]);
                       // Flatten date-keyed Treatment_Medicine
                $treatmentRaw = $fullHistoryDetails['Treatment']['Treatment_Medicine'] ?? [];
                $treatmentFlat = [];
                foreach($treatmentRaw as $dateRecord){
                    foreach((array)$dateRecord as $field => $values){
                        if(is_array($values)){
                            $treatmentFlat[$field] = array_merge($treatmentFlat[$field] ?? [], $values);
                        }
                    }
                }

                // Sort fields in correct order
                $sortOrder = ['Medicine', 'qty', 'Dosage', 'Frequency', 'Days', 'Remarks'];
                uksort($treatmentFlat, function($a, $b) use ($sortOrder){
                    return array_search($a, $sortOrder) - array_search($b, $sortOrder);
                });

                __printTableNutritional([ 
                    'title'              => 'Treatment (इलाज)', 
                    'fullHistoryDetails' => [$treatmentFlat],  // ✅ single item so table renders once
                    'axesType'           => 'x-multi',          // ✅ new mode
                    'medicine'           => true, 
                    'colSize'            => ['md' => 12, 'sm' => 12] 
                ]);
                        
                    ?>

                    

                    </div>
                </div>
                
            </div>
        </div>
    </div>
    <div class='row justify-content-end'>
        <div class="col-md-6 col-sm-6 col-xs-12">
            <div class="card">
                <div class='card-body'>
                    <div class="form-group">
                        <form method='post' action="<?= base_url('doctor/PatientInitialForm/submitFollowupDate') ?>">
                            <label>Followup Date</label>
                            <input name='followupDate' readonly class='globalDatePick form-control' />
                            <input name='post_id'  value='<?= $_GET['aid'] ?>' type="hidden" />
                            <input name='uhid'  value='<?= $_GET['uhid'] ?>' type="hidden" />
                            <div id="submitButton" class="mt-2" ></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class='mt-5'></div>
</div>

<script>
$('#paid_medicine_id').select2();
let toggleIcon = document.querySelectorAll('.toggleIcon');
if (toggleIcon) {
    toggleIcon.forEach(function(value) {
        value.addEventListener('click', function() {
            if (value.firstElementChild) {
                value.firstElementChild.classList.toggle('rotate-down');
            }
            let container = value.parentElement.nextElementSibling;
            container.classList.toggle('d-none')
            container.classList.toggle('show')
        })
    })
}
</script>
<?php section('script') ?>
<script>
    appendDatePick({oldDate: true, top: true, fieldEmpty: true});

    $('.globalDatePick').on('apply.daterangepicker', function(ev, picker) {
        $('#submitButton').html('');
        if(picker?.startDate){
            let html = `<button class='btn btn-success text-light' style="float: right;" type='submit'>Save</button>`;
            $('#submitButton').html(html);
        }        

    })

</script>
<?php end_section() ?>