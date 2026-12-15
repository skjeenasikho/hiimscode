<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HIIMS Admin</title>
    <link rel="icon" href="<?= base_url() ?>public/riktheme/img/core-img/fav.jpg">
    <style>
        table th{
            font-size: 11px;
            text-align: start;
        }
        table td{
            font-size: 11px;
            text-align: start;
        }
        h5 {
            font-size: 10px;
        }
        ul li{
            font-size: 11px;
        }
    </style>
</head>
<body>
    <div class="top_header" style="padding:-20px; border-bottom: 1px solid black; padding-bottom: 0px;">
        <div class="leftDiv" style="width: 20%; float: left; padding-left:15px;">
            <?php if(!empty($details['branch_logo'])) { ?>
                    <img style="max-width: 200px; margin-left:-20px; margin-top:-30px;" src="<?php echo site_url().'public/'.$details['branch_logo']; ?>" alt="logo">
            <?php } else { ?>
                <img style="max-width: 130px; margin-left:0px; margin-top:0px;" src="<?= base_url('public\uploads\shuddhi_logo.png') ?>" alt="logo">
            <?php
            }
            ?>
        </div>
        <div class="rightDiv" style="width: 70%; float: left; padding-left: 15px">
            <img style="max-width: 500px; " src="<?= base_url('public\uploads\jeenasikho_lifecare.jpeg') ?>" >
            <p style="text-align:center; padding-top:-20px; font-size: 14px; line-height: 20px; font-weight: 700; "><?php echo $details['branchAdress']; ?>, <?php echo $details['branchDistrict']; ?></p>
        </div>
    </div>
        <div class="outerDiv" style=" border-top:2px solid #bbb;">
            <div class="leftDiv" style="width: 20%; float: left;  padding-right:15px; padding-top:30px;">
                 <div id="nav">
                    <h5 style="color:#292929;  padding-left:-10px; font-weight:bold;">ORTHOCARE</h5>
                    <ul style="margin-left: 0; margin-right: 0; padding-left:0px; color:#474747;">
                       <li>Joint pain</li>
                       <li>Cervical Pain</li>
                       <li>Low Back Ache</li>
                    </ul>

                    <h5 style="color:#292929;  padding-top:10px; padding-left:-10px; font-weight:bold;">PANCHKARMA</h5>
                    <ul style="margin-left: 0; margin-right: 0; padding-left:0px; color:#474747;">
                       <li>Detoxification </li>
                       <li>Rejuvenation </li>
                       <!--li>Shirodhara,Shiro Basti, Shiro Pichu </li-->
                       <li>Kati Basti</li>
                       <li>Prishta Basti</li>
                       <li>Janu Basti</li>
                       <li>Akshi Tarpana </li>
                       <li>Nasya </li>
                       <li>Abhyanga  </li>
                       <li>Swedanam  </li>
                    </ul>

                    <h5 style="color:#292929;  padding-top:1px; padding-left:-10px; font-weight:bold;">GASTOCARE </h5>
                    <ul style="margin-left: 0; margin-right: 0; padding-left:0px; color:#474747;">
                       <li>Acidity</li>
                       <li>Constipation </li>
                       <li>Liver Treatment</li>
                    </ul>
                    <h5 style="color:#292929;  padding-top:1px; padding-left:-10px; font-weight:bold;">KIDNEY DISEASE </h5>
                    <h5 style="color:#292929;  padding-top:1px; padding-left:-10px; font-weight:bold;">FACILITY </h5>
                    <ul style="margin-left: 0; margin-right: 0; padding-left:0px; color:#474747; ">
                    <?php if($branchArr['type']=='clinic'){ ?>
                    <li>OPD</li>
                    <li>Daycare</li>
                    <?php }else{ ?>
                    <li>OPD</li>
                    <li>IPD</li>
                    <li>Daycare</li>
                    <?php } ?>
                      </ul>
                    <h5 style="color:#292929;  padding-top:1px; padding-left:-10px; font-weight:bold;">DIP DIET</h5>
                    <h5 style="color:#292929;  padding-top:1px; padding-left:-10px; font-weight:bold;">ALKALINE WATER / DETOX WATER</h5>
                    <h5 style="color:#292929;  padding-top:1px; padding-left:-10px; font-weight:bold;">EARTHING BY ZVT</h5>
                    <h5 style="color:#292929;  padding-top:1px; padding-left:-10px; font-weight:bold;">HEAT THERAPY BY LLWHI</h5>
                    <h5 style="color:#292929;  padding-top:1px; padding-left:-10px; font-weight:bold;">SUNLIGHT EXPOSURE</h5>
                    <h5 style="color:#292929;  padding-top:1px; padding-left:-10px; font-weight:bold;">NO FOOD AFTER SUNSET</h5>
                 </div>
            </div>
.
            <div class="rightDiv" style="width:70%; float: left; padding-left:25px; border-left:2px solid #bbb;">
                <div style='width: 100%; text-align:right;'><p style="font-size: 10px; margin: 0;">Date :- <?= $details['created_at'] ?></p></div>
                <div style="margin-top: 10px;">
                    <table style="width: 100%; font-size: 12px; border-collapse: collapse;">
                        <tbody>
                            <tr>
                                <td style="width: 20%; font-weight: bold;">Name</td>
                                <td><?= $details['patientName'] ?? 'N/A'; ?></td>
                                <td style="text-align: right;">
                                        <span><?= $details['doctorName'] ?? ''; ?></span>
                                </td>
                            </tr>
                            <tr>
                                <td style="font-weight: bold;">W/o,D/o,S/o</td>
                                <td><?= $details['parent_name'] ?? 'N/A'; ?></td>
                                <td style="text-align: right;">
                                        <span>
                                            <?php 
                                                $education = unserialize($details['education']);
                                                echo $values = implode(', ', array_filter(array_merge(...array_map('array_values', $education))));
                                            ?>
                                        </span>
                                </td>
                            </tr>
                            <tr>
                                <td style="font-weight: bold;">UHID</td>
                                <td><?= $details['uhid'] ?? 'N/A'; ?></td>
                            </tr>
                            <tr>
                                <td style="font-weight: bold;">Age</td>
                                <td><?= $details['patientAge'] ?? 'N/A'; ?></td>
                            </tr>
                            <tr>
                                <td style="font-weight: bold;">Gender</td>
                                <td><?= $details['patientGender'] ?? 'N/A'; ?></td>
                            </tr>
                            <tr>
                                <td style="font-weight: bold;">B.P</td>
                                <td><?= trim($details['blood_pressure'])?$details['blood_pressure']: 'N/A'; ?></td>
                            </tr>
                            <tr>
                                <td style="font-weight: bold;">Sugar Level</td>
                                <td><?= trim($details['sugar_level'])?$details['sugar_level']: 'N/A'; ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <?php
                    function __printTableNutritional($args){
    extract($args);
    if(isset($fullHistoryDetails) && $fullHistoryDetails){
        if(isset($title)){
            echo "<h6 style='background: #003366; color: #fff; padding: 1px; width: 100%;'>{$title}</h6>";    
        }
        foreach($fullHistoryDetails as $key => $value){
            if(isset($sort)){
                $value = (array)($value);
                uksort($value, function($a, $b) use ($sort){
                    return array_search($a, $sort) - array_search($b, $sort);
                });
            }

            if(isset($statusCheck)){
                $yesOrNo = reset(array_values($statusCheck));
                if($yesOrNo == 'no'){
                    echo "<span>".ucfirst($yesOrNo)."</span>";
                    continue;
                }
            }

            if(isset($image) && isset($value->tongue_image) && $value->tongue_image){ 
                $img = base_url($value->tongue_image);
                echo "<img src='{$img}' height='200px' width='100%' />";
            }

            echo '<table style="width: 100%; border-collapse: collapse;">';

            if(isset($column)){
                $chunk = array_chunk((array)$value, $column, true);
                foreach($chunk as $chunkValue){
                    echo "<tr>";
                    foreach($chunkValue as $chunkChildkey => $chunkChildValue){
                        $chunkChildkey = str_replace(['_', 'bracketStart', 'bracketClose'], [' ', '(', ')'], $chunkChildkey);
                        if(is_array($chunkChildValue) || is_object($chunkChildValue)){
                            $chunkChildValue = implode('<br/>', (array)$chunkChildValue); // ✅ fixed
                        }
                        echo "<td style='border: 1px solid #000; padding: 5px;'>{$chunkChildkey} : {$chunkChildValue}</td>";
                    }
                    echo "</tr>";
                }

            }else{
                if(isset($axesType) && $axesType == 'x'){
                    echo '<tr>';
                    foreach($value as $childKey => $childValue){
                        $childKey = str_replace('_', ' ', ucfirst($childKey));
                        if(isset($label)){ $childKey = $label[$childKey]; }
                        echo "<td style='border: 1px solid #000; padding: 5px;'><strong>{$childKey}</strong></td>";
                    }
                    echo '</tr>';

                    echo '<tr>';
                    foreach($value as $childKey => $childValue){
                        if(isset($medicine) && is_string($childValue)){
                            $childValue = preg_replace('/^.*?__/', '', $childValue);
                        }
                        if(is_object($childValue) && isset($childValue->dropdown)){
                            $childValue->dropdown = ucfirst($childValue->dropdown);
                            if(!$childValue->dropdown){ $childValue->dropdown = '---'; }
                            echo "<td style='border: 1px solid #000; padding: 5px;'>{$childValue->dropdown}</td>";
                        }else{
                            if(is_array($childValue) || is_object($childValue)){
                                if(isset($multiListType)){
                                    $ul = "<ul>";
                                    foreach($childValue as $valueList){
                                        $ul .= "<li>{$valueList}</li>";
                                    }
                                    $ul .= "</ul>";
                                    $childValue = $ul;
                                }else{
                                    $childValue = implode('<br/>', (array)$childValue); // ✅ fixed
                                }
                            }
                            if(!$childValue){ $childValue = '---'; }
                            echo "<td style='border: 1px solid #000; padding: 5px;'>{$childValue}</td>";
                        }
                    }
                    echo '</tr>';

                }else if(isset($axesType) && $axesType == 'x-multi'){ // ✅ new block
                    echo '<tr>';
                    foreach($value as $childKey => $childValue){
                        $childKey = str_replace('_', ' ', ucfirst($childKey));
                        if(isset($label)){ $childKey = $label[$childKey]; }
                        echo "<td style='border: 1px solid #000; padding: 5px; background: #f0f0f0;'><strong>{$childKey}</strong></td>";
                    }
                    echo '</tr>';

                    $rowCount = 0;
                    foreach($value as $v){ if(is_array($v)){ $rowCount = count($v); break; } }

                    for($i = 0; $i < $rowCount; $i++){
                        echo '<tr>';
                        foreach($value as $childKey => $childVal){
                            $cellVal = is_array($childVal) ? ($childVal[$i] ?? '') : $childVal;
                            if(isset($medicine) && is_string($cellVal)){
                                $cellVal = preg_replace('/^.*?__/', '', $cellVal);
                            }
                            if(!$cellVal){ $cellVal = '---'; }
                            echo "<td style='border: 1px solid #000; padding: 5px;'>{$cellVal}</td>";
                        }
                        echo '</tr>';
                    }

                }else{
                    foreach($value as $childKey => $childValue){
                        if(isset($image) && isset($childKey) && $childKey == 'tongue_image'){
                            continue;
                        }
                        $childKey = str_replace('_', ' ', ucfirst($childKey));
                        if(is_object($childValue) && isset($childValue->dropdown)){
                            $childValue->dropdown = ucfirst($childValue->dropdown);
                        }
                        echo '<tr>';
                        if(isset($label)){ $childKey = $label[$childKey]; }
                        echo "<td style='border: 1px solid #000; padding: 5px;'><strong>{$childKey}</strong></td>";
                        if(is_object($childValue) && isset($childValue->dropdown)){
                            $childValue->dropdown = ucfirst($childValue->dropdown);
                            if(!$childValue->dropdown){ $childValue->dropdown = '---'; }
                            echo "<td style='border: 1px solid #000; padding: 5px;'>{$childValue->dropdown}</td>";
                        }else{
                            if(is_array($childValue) || is_object($childValue)){
                                if(isset($multiListType)){
                                    $ul = "<ul>";
                                    foreach($childValue as $valueList){
                                        $ul .= "<li>{$valueList}</li>";
                                    }
                                    $ul .= "</ul>";
                                    $childValue = $ul;
                                }else{
                                    $childValue = implode('<br/>', (array)$childValue); // ✅ fixed
                                }
                            }
                            if(!$childValue){ $childValue = '---'; }
                            echo "<td style='border: 1px solid #000; padding: 5px;'>{$childValue}</td>";
                        }
                        if(is_object($childValue) && isset($childValue->remark)){
                            if(!$childValue->remark){ $childValue->remark = '---'; }
                            echo "<td style='border: 1px solid #000; padding: 5px;'>{$childValue->remark}</td>";
                        }
                        echo '</tr>';
                    }
                }
            }
            echo '</table>';
        }
    }    
} 
                    function __printTableNutritional123($args){
                        extract($args);
                        if(isset($fullHistoryDetails) && $fullHistoryDetails ){
                            if(isset($title)){
                                echo "<h6 style='background: #003366; color: #fff; padding: 1px; width: 100%;'>{$title}</h6>";    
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

                                echo '<table style="width: 100%; border-collapse: collapse;">';
                                if(isset($column)){
                                    $chunk = array_chunk((array)$value, $column, true);
                                    foreach($chunk as $chunkValue){

                                        echo "<tr>";
                                        foreach($chunkValue as $chunkChildkey => $chunkChildValue){
                                            $chunkChildkey = str_replace(['_', 'bracketStart', 'bracketClose'], [' ','(', ')'], $chunkChildkey);
                                            echo  "<td style='border: 1px solid #000; padding: 5px;'>{$chunkChildkey} : {$chunkChildValue}</td>";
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
                                            echo "<td style='border: 1px solid #000; padding: 5px;'><strong>{$childKey}</strong></td>";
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
                                                echo "<td style='border: 1px solid #000; padding: 5px;'>{$childValue->dropdown}</td>";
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
                                                echo "<td style='border: 1px solid #000; padding: 5px;'>{$childValue}</td>";
                                            }
                                        }
                                        echo '</tr>';
            
                                    }else{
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
                                            echo "<td style='border: 1px solid #000; padding: 5px;'><strong>{$childKey}</strong></td>";
                                            if(isset($childValue->dropdown)){
                                                
                                                $childValue->dropdown = ucfirst($childValue->dropdown);
                                                if(!$childValue->dropdown){$childValue->dropdown = '---'; }
                                                echo "<td style='border: 1px solid #000; padding: 5px;'>{$childValue->dropdown}</td>";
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
                                                echo "<td style='border: 1px solid #000; padding: 5px;'>{$childValue}</td>";
                                            }
                                            if(isset($childValue->remark)){
                                                if(!$childValue->remark){$childValue->remark = '---'; }
                                                echo "<td style='border: 1px solid #000; padding: 5px;'>{$childValue->remark}</td>";
                                            }
                                            echo '</tr>';
                                        }
            
                                    }
            
                                }
                                echo '</table>';    
                                
                            }
                        }    
                    }
                
                __printTableNutritional([ 'title' => 'Tongue(जीभ)', 'fullHistoryDetails' => $fullHistoryDetails['Tongue_Pulse_Eyes_Nails']['tongueList']??[], 'image' => true ]);



                __printTableNutritional([ 'title' => 'Pulse(नाडी)',  'fullHistoryDetails' => $fullHistoryDetails['Tongue_Pulse_Eyes_Nails']['pulse']??[], 'axesType' => 'x' ]);

                __printTableNutritional([ 'title' => 'Diagnosis' , 'fullHistoryDetails' => $fullHistoryDetails['Balance_disorders']['diagnisis']??[], 'axesType' => 'x', 'sort' => ['provisional_Diagnosis', 'final_Diagnosis', 'line_treatment']]);

                ?>
                
            </div>
        </div>
        <div style="page-break-after: always;"></div>
        <div>
            <?php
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
                    'sort'               => ['Medicine', 'qty', 'Dosage', 'Frequency', 'Days', 'Remarks']
                ]);

                //__printTableNutritional([ 'title' => 'Treatment (इलाज)' , 'fullHistoryDetails' => multipleJsonRecord($fullHistoryDetails['Treatment'])??[], 'axesType' => 'x', 'medicine' => true, 'sort' => ['medicine', 'qty', 'Dosage', 'Frequency', 'Days', 'Remarks'] ]);
            ?>
        </div>
        <div style='margin-top: 1rem; text-align: right;'>
            <h5 style="clear:both; float:right;">NEXT CONSULTATION DATE: <?= $meta['meta_value'] ?></h5>
        </div> 
        <div>
            <b style="border-bottom: 1px solid black;">PATIENT CONSENT - </b><p>डॉक्टर ने मुझे मेरी बीमारी और उसकी चिकित्सा के बारे में पूरी तरह से समझा दिया है। हम सब कुछ समझते हुए, हमारे मरीज़ अपनी चिकित्सा करवाना चाहते हैं और इसके लिए सहमति देते हैं।</p>   
        </div>

</body>
</html>