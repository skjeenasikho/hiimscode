<?php $balanceDisorder = $details; 
    $balanceFullHistory = $pastHistory;
    visitHistory(['visitHistory' => $balanceFullHistory, 'singleData' => true, 'sort' => ['Balance_disorders', 'coordinatien', 'pain_scale', 'diagnisis'], "sortInSide" => ['diagnisis' => ['provisional_Diagnosis', 'final_Diagnosis', 'line_treatment']] ]);
?>
<section class="mb-2">
    <label class=""><b>Balance disorders (संतुलन विकार)</b></label>
    <div class="row m-0">
        <?php 
            $BalanceLabel  = ['Sitting' => 'Sitting', 'Standing' => 'Standing', 'Walking' => 'Walking' ];
            foreach($BalanceLabel as $key => $value ){ ?>
                <div class='col-md-4'>
                        <label><?= $value ?><span class="text-danger"></span></label>
                        <select name='Balance_disorders[<?= $key ?>]' class='form-control' >
                            <option value=''>--select--</option>
                            <option value='normal' <?= ($balanceDisorder['Balance_disorders'][$key] ?? '') == 'normal' ? 'selected' : ''; ?>  >Normal</option>
                            <option value='good' <?= ($balanceDisorder['Balance_disorders'][$key] ?? '') == 'good' ? 'selected' : ''; ?> >Good</option>
                            <option value='poor' <?= ($balanceDisorder['Balance_disorders'][$key] ?? '') == 'poor' ? 'selected' : ''; ?> >Poor</option>
                            <option value='not_possible' <?= ($balanceDisorder['Balance_disorders'][$key] ?? '') == 'not_possible' ? 'selected' : ''; ?> >Not possible
                            </option> 
                            <option value='N/A' <?= ($balanceDisorder['Balance_disorders'][$key] ?? '') == 'N/A' ? 'selected' : ''; ?> >N/A</option>
                        </select>
                </div>
        <?php }
        ?>
    </div>
</section>
<section>
    <label for="coordinatien" class=""><b>Coordination (समन्वय)</b></label>
    <div class="row m-0">
        <?php  $coordinatien = $balanceDisorder['coordinatien']??[]; ?>
        <table class='table'>
            <tr>
                <thead>
                    <th>UPPER LIMBS:<span class="text-danger"></span></th>
                    <th>LOWER LIMBS :<span class="text-danger"></span></th>
                    <th>Comments:<span class="text-danger"></span></th>
                </thead>
                <tbody>
                <td>
                    Left Side: <span class="text-danger"></span>
                    <select  name="coordinatien[left_upper_limbs]" class="form-control">
                        <option value="">--select--</option>
                        <option value="good" <?= ( $coordinatien['left_upper_limbs']??'' == 'good' )?'selected':''; ?> >Good</option>
                        <option value="poor" <?= ( $coordinatien['left_upper_limbs']??'' == 'poor' )?'selected':''; ?> >Poor</option>
                        <option value="not_possible" <?= ( $coordinatien['left_upper_limbs']??'' == 'not_possible' )?'selected':''; ?> >Not possible</option>
                        <option value="N/A"  <?= (($coordinatien['left_upper_limbs']??'') == 'N/A')? 'selected':'' ?>>N/A</option>
                    </select>
                    Right Side: <span class="text-danger"></span>
                    <select  name="coordinatien[right_upper_limbs]" class="form-control">
                        <option value="">--select--</option>
                        <option value="good" <?= ( $coordinatien['right_upper_limbs']??'' == 'good' )?'selected':''; ?> >Good</option>
                        <option value="poor" <?= ( $coordinatien['right_upper_limbs']??'' == 'poor' )?'selected':''; ?> >Poor</option>
                        <option value="not_possible" <?= ( $coordinatien['right_upper_limbs']??'' == 'not_possible' )?'selected':''; ?> >Not possible</option>
                        <option value="N/A"  <?= (($coordinatien['right_upper_limbs']??'') == 'N/A')? 'selected':'' ?>>N/A</option>
                    </select>
                </td>
                <td>
                    Left Side:<span class="text-danger"></span>
                    <select  name="coordinatien[left_lower_limbs]" class="form-control">
                        <option value="">--select--</option>
                        <option value="good" <?= ( $coordinatien['left_lower_limbs']??'' == 'good' )?'selected':''; ?> >Good</option>
                        <option value="poor" <?= ( $coordinatien['left_lower_limbs']??'' == 'poor' )?'selected':''; ?> >Poor</option>
                        <option value="not_possible" <?= ( $coordinatien['left_lower_limbs']??'' == 'not_possible' )?'selected':''; ?> >Not possible</option>
                        <option value="N/A"  <?= (($coordinatien['left_lower_limbs']??'') == 'N/A')? 'selected':'' ?>>N/A</option>
                    </select>
                    Right Side:<span class="text-danger"></span>
                    <select  name="coordinatien[right_lower_limbs]" class="form-control">
                        <option value="">--select--</option>
                        <option value="good" <?= ( $coordinatien['right_lower_limbs']??'' == 'good' )?'selected':''; ?> >Good</option>
                        <option value="poor" <?= ( $coordinatien['right_lower_limbs']??'' == 'poor' )?'selected':''; ?> >Poor</option>
                        <option value="not_possible" <?= ( $coordinatien['right_lower_limbs']??'' == 'not_possible' )?'selected':''; ?> >Not possible</option>
                        <option value="N/A"  <?= (($coordinatien['right_lower_limbs']??'') == 'N/A')? 'selected':'' ?>>N/A</option>
                    </select>
                </td>
                <td><textarea type="text" required name="coordinatien[comment]"  class="form-control" ><?= $coordinatien['comment']??'' ?></textarea></td>
            </tr>
            </tbody>
        </table>
    </div>
</section>

<section>
    <label for="pain_scale" class=""><b>Pain Scale:</b></label>
    <div class="row m-0">
        <?php $painScale = $balanceDisorder['pain_scale']??[];  ?>
        <table class='table'>
            <tbody>
                <tr>
                    <td style="width: 30%;"><b>No Pain (कोई दर्द नहीं)</b></td>
                    <td style="width: 25%;"><span style='font-size:20px;'>&#128522;</span></td>
                    <td style="width: 25%;">0</td>
                    <td style="width: 20%;"><input type="checkbox"  name="pain_scale[no_pain]" <?= isCheckBoxChecked('no_pain', $painScale) ?> value="Yes" class="form-control" ></td>
                </tr>
                <tr>
                    <td><b>Mild (हल्का)</b></td>
                    <td><span style='font-size:20px;'>&#128522;</span></td>
                    <td>1-3</td>
                    <td><input type="checkbox"  name="pain_scale[mild]" <?= isCheckBoxChecked('mild', $painScale) ?> value="Yes" class="form-control" ></td>
                </tr>
                <tr>
                    <td><b>Moderate Severe (मध्यम गंभीर)</b></td>
                    <td><span style='font-size:20px;'>&#128528; &#128529;</span></td>
                    <td>4-6</td>
                    <td><input type="checkbox"  name="pain_scale[moderate_severe]" <?= isCheckBoxChecked('moderate_severe', $painScale) ?> value="Yes" class="form-control" >
                </tr>
                <tr>
                    <td><b>Very Severe (कड़ी से कड़ी)</b></td>
                    <td><span style='font-size:20px;'>&#128530;</span></td>
                    <td>7-9</td>
                    <td><input type="checkbox"  name="pain_scale[very_severe]" <?= isCheckBoxChecked('very_severe', $painScale) ?> value="Yes" class="form-control" ></td>
                </tr>
                <tr>
                    <td><b>Worst Possible (सबसे ख़राब संभव)</b></td>
                    <td><span style='font-size:20px;'>&#128557;</span></td>
                    <td>10</td>
                    <td><input type="checkbox"  name="pain_scale[worst_possible]" <?= isCheckBoxChecked('worst_possible', $painScale) ?> value="Yes" class="form-control" ></td>
                </tr>

            </tbody>
        </table>

        <table class='table'>
            <tr>
                <th>Provisional Diagnosis<span class="text-danger"></span></th>
                <th>Final Diagnosis<span class="text-danger"></span></th>
                <th>Line of Treatment<span class="text-danger"></span></th>
            </tr>
            <?php $diagnisis = $balanceDisorder['diagnisis']??[];; ?>
            <tr>
                <td><input type="text"  name="diagnisis[provisional_Diagnosis]" class="form-control" id="" value="<?= $diagnisis['provisional_Diagnosis']??'' ?>"/></td>
                <td><input type="text"  name="diagnisis[final_Diagnosis]" class="form-control" id="" value="<?= $diagnisis['final_Diagnosis']??'' ?>"/></td>
                <td><textarea  name="diagnisis[line_treatment]" class="form-control" ><?= $diagnisis['line_treatment']??'' ?></textarea></td>
            </tr>
        </table>
    </div>
    <label class="col-md-12"><b>Remarks</b></label>
    <div class="col-md-12">
        <textarea type='text' rows="6" name='balanceDisorder[summary_remark]' rows="1" class='form-control m-0'><?= ($balanceDisorder['balanceDisorder']['summary_remark']?? '') ?></textarea>
    </div>
</section>