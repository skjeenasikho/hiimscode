<style media="screen">
  .c-margin-l {
    margin-right:20px;
  }
</style>
<div class="row padding_10 d-flex justify-content-between">
  <div class="col-md-3">
    <span class="font-20 mb-1">Investigation Required</span>
  </div>
  <?php
  // print_r($patient);
   ?>
  <div class="col-md-6">
    <a href="
			<?php echo site_url('doctor/patient/print_investigation_required/'.$patient['id']); ?>" id="investigation_required_print_btn" target="_blank" class="btn btn-info float-right">
      <i class="fa fa-print"></i> Print </a>

      <a href="<?php echo site_url('doctor/vopd/video_detail/'.$patient['id']); ?>" class="btn btn-success float-right c-margin-l"><i class="arrow_left"></i> Back</a>
  </div>
</div>
<!--Form to save data-->
<?php echo form_open_multipart('doctor/patient/investigation_save', array("class" => "form-horizontal")); ?>
 <div class="container">
  <div class="row">
    <div class="card">
      <div class="card-body">
        <div class="form-group">
          <input type="hidden" name="uhid" id="uhid" value="<?php echo $patient['uhid']; ?>">
          <input type="hidden" name="patient_id" id="patient_id" value="<?php echo $patient['patient_id']; ?>">
          <div class="row">
            <div class="col-md-12">
              <b>
                <label for="name" class="control-label">Name:</label> <?php echo $patient['patient']; ?> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; <label for="contact_number" class="control-label">Mob:</label> <?php echo $patient['contact_number']; ?> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; <label for="age" class="control-label">Age:</label> <?php echo $patient['age']; ?> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; <label for="gender" class="control-label">Sex:</label> <?php echo $patient['gender']; ?> </b>
            </div>
          </div>
          <div class="leftdiv">
          	     <?php $LFT1=unserialize($patient['LFT']); ?>
                 <input type="hidden" name="patient_name" value="<?php echo $patient['patient']; ?>">
                 <input type="hidden" name="patient_contact_number" value="<?php echo $patient['contact_number']; ?>">
          	      <input type="checkbox" id="LFT" name="LFT" onClick="selectAll1(this)" value="LFT" <?php if(!empty($LFT1))echo "checked"; ?>>
            <label class="form-group" for="LFT">LIVER FUNCTION TEST(LFT)</label>
            <ul>
              <li>
                <input type="checkbox" name="LFT[]" value="Total Bilirubin" <?php if(in_array("Total Bilirubin" ,$LFT1)){ echo "checked";} ?>> 1.Total Bilirubin
              </li>
              <li>
                <input type="checkbox" name="LFT[]" value="Direct Bilirubin, Indirect Bilirubin" <?php if(in_array("Direct Bilirubin, Indirect Bilirubin" ,$LFT1)){ echo "checked";} ?>> 2.Direct Bilirubin, Indirect Bilirubin
              </li>
              <li>
                <input type="checkbox" name="LFT[]" value="Total Protein" <?php if(in_array("Total Protein" ,$LFT1)){ echo "checked";} ?>> 3.Total Protein
              </li>
              <li>
                <input type="checkbox" name="LFT[]" value="Albumin" <?php if(in_array("Albumin" ,$LFT1)){ echo "checked";} ?>> 4.Albumin
              </li>
              <li>
                <input type="checkbox" name="LFT[]" value="SGOT(Serum Glutamic Oxalocetic)Ast(Aspartate Transaminase)" <?php if(in_array("SGOT(Serum Glutamic Oxalocetic)Ast(Aspartate Transaminase)" ,$LFT1)){ echo "checked";} ?>> 5.SGOT(Serum Glutamic Oxalocetic)Ast(Aspartate Transaminase)
              </li>
              <li>
                <input type="checkbox" name="LFT[]" value="SGPT(Serum Transaminase)Alt(Alanine Transaminase)"<?php if(in_array("SGPT(Serum Transaminase)Alt(Alanine Transaminase)" ,$LFT1)){ echo "checked";} ?>> 6.SGPT(Serum Transaminase)Alt(Alanine Transaminase)
              </li>
              <li>
                <input type="checkbox" name="LFT[]" value="Alkaline Phosphates" <?php if(in_array("Alkaline Phosphates" ,$LFT1)){ echo "checked";} ?>> 7.Alkaline Phosphates
              </li>
              <li>
                <input type="checkbox" name="LFT[]" value="GGT(gamma Glutamyl transferase" <?php if(in_array("GGT(gamma Glutamyl transferase" ,$LFT1)){ echo "checked";} ?>> 8.GGT(gamma Glutamyl transferase
              </li>
            </ul>

            <?php $LP1=unserialize($patient['LP']); ?> <input type="checkbox" id="LP" name="LP" onClick="selectAll2(this)" value="LP" <?php if(!empty($LP1))echo "checked"; ?>>
            <label class="form-group" for="LP">LIPID PROFILE</label>
            <ul>
              <li>
                <input type="checkbox" name="LP[]" value="S. Cholesterol" <?php if(in_array("S. Cholesterol" ,$LP1)){ echo "checked";} ?>> 1. S. Cholesterol
              </li>
              <li>
                <input type="checkbox" name="LP[]" value="S. Triglycerides" <?php if(in_array("S. Triglycerides" ,$LP1)){ echo "checked";} ?>> 2. S. Triglycerides
              </li>
              <li>
                <input type="checkbox" name="LP[]" value="HDL Cholesterol" <?php if(in_array("HDL Cholesterol" ,$LP1)){ echo "checked";} ?>> 3. HDL Cholesterol
              </li>
              <li>
                <input type="checkbox" name="LP[]" value="LDL Cholesterol" <?php if(in_array("LDL Cholesterol" ,$LP1)){ echo "checked";} ?>> 4. LDL Cholesterol
              </li>
            </ul>

            <?php $RT1=unserialize($patient['RT']); ?>
            <input type="checkbox" id="RT" name="RT" onClick="selectAll3(this)" value="RT" <?php if(!empty($RT1))echo "checked"; ?>>
            <label class="form-group" for="RT">RENAL TEST</label>
            <ul>
              <li style="font-weight: bold;">
                <input type="checkbox" name="RT[]" value="Renal Function Test (RFT)" <?php if(in_array("Renal Function Test (RFT)" ,$RT1)){ echo "checked";} ?>>  1. Renal Function Test (RFT)
              </li>
              <li>
                <input type="checkbox" name="RT[]" value="Creatinine" <?php if(in_array("Creatinine" ,$RT1)){ echo "checked";} ?>> 1. Creatinine
              </li>
              <li>
                <input type="checkbox" name="RT[]" value="Blood Uria" <?php if(in_array("Blood Uria" ,$RT1)){ echo "checked";} ?>> 2. Blood Uria
              </li>
              <li>
                <input type="checkbox" name="RT[]" value="Uric Acid" <?php if(in_array("Uric Acid" ,$RT1)){ echo "checked";} ?>> 3. Uric Acid
              </li>
              <li>
                <input type="checkbox" name="RT[]" value="Albumin-Globulin Ratio" <?php if(in_array("Albumin-Globulin Ratio" ,$RT1)){ echo "checked";} ?>> 4. Albumin-Globulin Ratio
              </li>
              <li style="font-weight: bold;">
                <input type="checkbox" name="RT[]" value="Serum Electrolytes" <?php if(in_array("Serum Electrolytes" ,$RT1)){ echo "checked";} ?>> 2. Serum Electrolytes
              </li>
              <li>
                <input type="checkbox" name="RT[]" value="Sodium (Na)" <?php if(in_array("Sodium (Na)" ,$RT1)){ echo "checked";} ?>> 1. Sodium (Na)
              </li>
              <li>
                <input type="checkbox" name="RT[]" value="Potassium (K')" <?php if(in_array("Potassium (K')" ,$RT1)){ echo "checked";} ?>> 2. Potassium (K')
              </li>
              <li>
                <input type="checkbox" name="RT[]" value="Chloride (CI)" <?php if(in_array("Chloride (CI)" ,$RT1)){ echo "checked";} ?>> 3. Chloride (CI)
              </li>
              <li>
                <input type="checkbox" name="RT[]" value="Magnesium (Mg)" <?php if(in_array("Magnesium (Mg)" ,$RT1)){ echo "checked";} ?>> 4. Magnesium (Mg)
              </li>
              <li>
                <input type="checkbox" name="RT[]" value="iPTH" <?php if(in_array("iPTH" ,$RT1)){ echo "checked";} ?>>  5. iPTH.
              </li>
              <li style="font-weight: bold;">
                <input type="checkbox" name="RT[]" value="GFR" <?php if(in_array("GFR" ,$RT1)){ echo "checked";} ?>> 3. GFR
              </li>
              <li style="font-weight: bold;">
                <input type="checkbox" name="RT[]" value="24HR URINE PROTEIN" <?php if(in_array("24HR URINE PROTEIN" ,$RT1)){ echo "checked";} ?>> 4. 24HR URINE PROTEIN
              </li>
              <li style="font-weight: bold;">
                <input type="checkbox" name="RT[]" value="MICRO ALBUMINURIA URINE EXAMINATION" <?php if(in_array("MICRO ALBUMINURIA URINE EXAMINATION" ,$RT1)){ echo "checked";} ?>> 5. MICRO ALBUMINURIA URINE EXAMINATION
              </li>
            </ul>
            <?php $UE1=unserialize($patient['UE']); ?>
            <input type="checkbox" id="UE" name="UE" onClick="selectAll4(this)" value="UE" <?php if(!empty($UE1))echo "checked"; ?>>
            <label class="form-group" for="UE">URINE EXAMINATION</label>
            <ul>
              <li style="font-weight: bold;">
                <input type="checkbox" name="UE[]" value="Routine Examination" <?php if(in_array("Routine Examination" ,$UE1)){ echo "checked";} ?>> 1. Routine Examination
              </li>
              <li>
                <input type="checkbox" name="UE[]" value="Colour" <?php if(in_array("Colour" ,$UE1)){ echo "checked";} ?>> 1. Colour
              </li>
              <li>
                <input type="checkbox" name="UE[]" value="PH" <?php if(in_array("PH" ,$UE1)){ echo "checked";} ?>> 2. PH
              </li>
              <li>
                <input type="checkbox" name="UE[]" value="Ketone Bodies" <?php if(in_array("Ketone Bodies" ,$UE1)){ echo "checked";} ?>> 3. Ketone Bodies
              </li>
              <li>
                <input type="checkbox" name="UE[]" value="Glucose" <?php if(in_array("Glucose" ,$UE1)){ echo "checked";} ?>> 4. Glucose
              </li>
              <li>
                <input type="checkbox" name="UE[]" value="Proteins" <?php if(in_array("Proteins" ,$UE1)){ echo "checked";} ?>> 5. Proteins
              </li>
              <li>
                <input type="checkbox" name="UE[]" value="Blood" <?php if(in_array("Blood" ,$UE1)){ echo "checked";} ?>> 6. Blood
              </li>
              <li>
                <input type="checkbox" name="UE[]" value="Epithelial Cells" <?php if(in_array("Epithelial Cells" ,$UE1)){ echo "checked";} ?>> 7. Epithelial Cells
              </li>
              <li>
                <input type="checkbox" name="UE[]" value="Pus Cells" <?php if(in_array("Pus Cells" ,$UE1)){ echo "checked";} ?>> 8. Pus Cells
              </li>
              <li>
                <input type="checkbox" name="UE[]" value="RBC (Red Blood Cells)" <?php if(in_array("RBC (Red Blood Cells)" ,$UE1)){ echo "checked";} ?>> 9. RBC (Red Blood Cells)
              </li>
              <li>
                <input type="checkbox" name="UE[]" value="Crystals" <?php if(in_array("Crystals" ,$UE1)){ echo "checked";} ?>> 10. Crystals
              </li>
              <li>
                <input type="checkbox" name="UE[]" value="Turbidity" <?php if(in_array("Turbidity" ,$UE1)){ echo "checked";} ?>>  11. Turbidity
              </li>
            </ul>

            <?php $DIABETES1=unserialize($patient['DIABETES']); ?>
            <input type="checkbox" id="DIABETES" name="DIABETES" onClick="selectAll5(this)" value="DIABETES" <?php if(!empty($DIABETES1))echo "checked"; ?>>
            <label class="form-group" for="DIABETES">DIABETES</label>
            <ul>
              <li>
                <input type="checkbox" name="DIABETES[]" value="C-Peptide" <?php if(in_array("C-Peptide" ,$DIABETES1)){ echo "checked";} ?>> 1. C-Peptide
              </li>
              <li>
                <input type="checkbox" name="DIABETES[]" value="FBS, PP, RBS" <?php if(in_array("FBS, PP, RBS" ,$DIABETES1)){ echo "checked";} ?>> 2. FBS, PP, RBS
              </li>
              <li>
                <input type="checkbox" name="DIABETES[]" value="HbA,C" <?php if(in_array("HbA,C" ,$DIABETES1)){ echo "checked";} ?>> 3. HbA,C
              </li>
              <li>
                <input type="checkbox" name="DIABETES[]" value="Fructosamine" <?php if(in_array("Fructosamine" ,$DIABETES1)){ echo "checked";} ?>> 4. Fructosamine
              </li>
              <li>
                <input type="checkbox" name="DIABETES[]" value="Urine (Sugar Ketone Bodies)" <?php if(in_array("Urine (Sugar Ketone Bodies)" ,$DIABETES1)){ echo "checked";} ?>> 5. Urine (Sugar Ketone Bodies)
              </li>
            </ul>

            <?php $CARDIOLOGY1=unserialize($patient['CARDIOLOGY']); ?>
            <input type="checkbox" id="" name="CARDIOLOGY" onClick="selectAll6(this)" value="CARDIOLOGY" <?php if(!empty($CARDIOLOGY1))echo "checked"; ?>>
            <label class="form-group" for="CARDIOLOGY">CARDIOLOGY</label>
            <ul>
              <li>
                <input type="checkbox" name="CARDIOLOGY[]" value="Apolipoprotein A1 & B" <?php if(in_array("Apolipoprotein A1 & B" ,$CARDIOLOGY1)){ echo "checked";} ?>> 1. Apolipoprotein A1 & B
              </li>
              <li>
                <input type="checkbox" name="CARDIOLOGY[]" value="HS-CRP" <?php if(in_array("HS-CRP" ,$CARDIOLOGY1)){ echo "checked";} ?>> 2. HS-CRP
              </li>
              <li>
                <input type="checkbox" name="CARDIOLOGY[]" value="CPK-MB" <?php if(in_array("CPK-MB" ,$CARDIOLOGY1)){ echo "checked";} ?>> 3. CPK-MB
              </li>
              <li>
                <input type="checkbox" name="CARDIOLOGY[]" value="Lipo Protein (a)" <?php if(in_array("Lipo Protein (a)" ,$CARDIOLOGY1)){ echo "checked";} ?>> 4. Lipo Protein (a)
              </li>
              <li>
                <input type="checkbox" name="CARDIOLOGY[]" value="Troponine I & T" <?php if(in_array("Troponine I & T" ,$CARDIOLOGY1)){ echo "checked";} ?>> 5. Troponine I & T
              </li>
              <li>
                <input type="checkbox" name="CARDIOLOGY[]" value="PTI" <?php if(in_array("PTI" ,$CARDIOLOGY1)){ echo "checked";} ?>> 6. PTI
              </li>
              <li>
                <input type="checkbox" name="CARDIOLOGY[]" value="Lipid Profile S. Cholesterol S. Triglycerides HDL- LDL" <?php if(in_array("Lipid Profile S. Cholesterol S. Triglycerides HDL- LDL" ,$CARDIOLOGY1)){ echo "checked";} ?>> 7. Lipid Profile S. Cholesterol S. Triglycerides HDL- LDL
              </li>
              <li>
                <input type="checkbox" name="CARDIOLOGY[]" value="ECG" <?php if(in_array("ECG" ,$CARDIOLOGY1)){ echo "checked";} ?>> 8. ECG
              </li>
              <li>
                <input type="checkbox" name="CARDIOLOGY[]" value="Echocardiography" <?php if(in_array("Echocardiography" ,$CARDIOLOGY1)){ echo "checked";} ?>> 9. Echocardiography
              </li>
              <li>
                <input type="checkbox" name="CARDIOLOGY[]" value="TMT" <?php if(in_array("TMT" ,$CARDIOLOGY1)){ echo "checked";} ?>> 10. TMT
              </li>
              <li>
                <input type="checkbox" name="CARDIOLOGY[]" value="Angiography" <?php if(in_array("Angiography" ,$CARDIOLOGY1)){ echo "checked";} ?>>1 1. Angiography
              </li>
            </ul>
          </div>

          <div class="centerdiv">
          <?php $RAD1=unserialize($patient['RAD']); ?>
          <input type="checkbox" id="RAD" name="RAD" onClick="selectAll7(this)" value="RAD" <?php if(!empty($RAD1))echo "checked"; ?>>
            <label class="form-group" for="RAD">RHEUMATOLOGY/AUTOIMMUNE DISORDER</label>
            <ul>
              <li>
                <input type="checkbox" name="RAD[]" value="Anti-CCP(Anti-Cyclic Citrullinated Peptide)" <?php if(in_array("Anti-CCP(Anti-Cyclic Citrullinated Peptide)" ,$RAD1)){ echo "checked";} ?>> 1. Anti-CCP(Anti-Cyclic Citrullinated Peptide)
              </li>
              <li>
                <input type="checkbox" name="RAD[]" value="ANA (Anti Nuclear Antibody)" <?php if(in_array("ANA (Anti Nuclear Antibody)" ,$RAD1)){ echo "checked";} ?>> 2. ANA (Anti Nuclear Antibody)
              </li>
              <li>
                <input type="checkbox" name="RAD[]" value="CRP C-Reactive Protein Qualitative / Quantitative" <?php if(in_array("CRP C-Reactive Protein Qualitative / Quantitative" ,$RAD1)){ echo "checked";} ?>> 3. CRP C-Reactive Protein Qualitative / Quantitative
              </li>
              <li>
                <input type="checkbox" name="RAD[]" value="ESR" <?php if(in_array("ESR" ,$RAD1)){ echo "checked";} ?>> 4. ESR
              </li>
              <li>
                <input type="checkbox" name="RAD[]" value="HLAB27" <?php if(in_array("HLAB27" ,$RAD1)){ echo "checked";} ?>> 5. HLAB27
              </li>
              <li>
                <input type="checkbox" name="RAD[]" value="Rheumatoid Factor (RF)" <?php if(in_array("Rheumatoid Factor (RF)" ,$RAD1)){ echo "checked";} ?>> 6. Rheumatoid Factor (RF) <br> - Qualitative / Qualitative
              </li>
              <li>
                <input type="checkbox" name="RAD[]" value="Uric Acid" <?php if(in_array("Uric Acid" ,$RAD1)){ echo "checked";} ?>> 7. Uric Acid
              </li>
              <li>
                <input type="checkbox" name="RAD[]" value="C3 & C4 Complement" <?php if(in_array("C3 & C4 Complement" ,$RAD1)){ echo "checked";} ?>> 8. C3 & C4 Complement
              </li>
              <li style="font-weight: bold;">
                <input type="checkbox" name="RAD[]" value="Prostate" <?php if(in_array("Prostate" ,$RAD1)){ echo "checked";} ?>> Prostate
              </li>
              <li>
                <input type="checkbox" name="RAD[]" value="-PSA" <?php if(in_array("-PSA" ,$RAD1)){ echo "checked";} ?>>-PSA
              </li>
              <li>
                <input type="checkbox" name="RAD[]" value="-Uroflowmetry" <?php if(in_array("-Uroflowmetry" ,$RAD1)){ echo "checked";} ?>>-Uroflowmetry
              </li>
            </ul>

            <?php $SE1=unserialize($patient['SE']); ?>
            <input type="checkbox" id="SE" name="SE" onClick="selectAll8(this)" value="SE" <?php if(!empty($SE1))echo "checked"; ?>>
            <label class="form-group" for="SE">STOOL EXAMINATION</label>
            <ul>
              <li style="font-weight: bold;">
                <input type="checkbox" name="SE[]" value="Routine" <?php if(in_array("Routine" ,$SE1)){ echo "checked";} ?>> 1. Routine
              </li>
              <li>
                <input type="checkbox" name="SE[]" value="Colour" <?php if(in_array("Colour" ,$SE1)){ echo "checked";} ?>> 1. Colour <input type="checkbox" name="SE[]" value="Consistency" <?php if(in_array("Consistency" ,$SE1)){ echo "checked";} ?>> 2.Consistency
              </li>
              <li><input type="checkbox" name="SE[]" value="Odour" <?php if(in_array("Odour" ,$SE1)){ echo "checked";} ?>> 3. Odour</li>
               <li> <input type="checkbox" name="SE[]" value="Presence Of Mucusr" <?php if(in_array("Presence Of Mucusr" ,$SE1)){ echo "checked";} ?>> 4. Presence Of Mucusr</li>
              <li><input type="checkbox" name="SE[]" value="Stool For Occult Blood" <?php if(in_array("Stool For Occult Blood" ,$SE1)){ echo "checked";} ?>> 5. Stool For Occult Blood</li>
              	<li><input type="checkbox" name="SE[]" value="Bile" <?php if(in_array("Bile" ,$SE1)){ echo "checked";} ?>> 6. Bile</li>
              	<li><input type="checkbox" name="SE[]" value="WBC"<?php if(in_array("WBC" ,$SE1)){ echo "checked";} ?>> 7.WBC</li>
              	<li> <input type="checkbox" name="SE[]" value="PH" <?php if(in_array("PH" ,$SE1)){ echo "checked";} ?>> 8.PH</li>
              	<li><input type="checkbox" name="SE[]" value="Ova Cyst"<?php if(in_array("Ova Cyst" ,$SE1)){ echo "checked";} ?>> 9.Ova Cyst</li>
              <li style="font-weight: bold;">
                <input type="checkbox" name="SE[]" value="Culture Find Out Bacteria Immunology (IgM/IgG)" <?php if(in_array("Culture Find Out Bacteria Immunology (IgM/IgG)" ,$SE1)){ echo "checked";} ?>> 2. Culture Find Out Bacteria Immunology (IgM/IgG)
              </li>
              <li>
                <input type="checkbox" name="SE[]" value="Torch Toxoplasma - Rubella CMV (Cytomegalovirus) Herpes Zika Virus (recently Added)" <?php if(in_array("Torch Toxoplasma - Rubella CMV (Cytomegalovirus) Herpes Zika Virus (recently Added)" ,$SE1)){ echo "checked";} ?>> 1. Torch Toxoplasma - Rubella CMV (Cytomegalovirus) Herpes Zika Virus (recently Added)
              </li>
              <li>
                <input type="checkbox" name="SE[]" value="Dengue IgG/IgM" <?php if(in_array("Dengue IgG/IgM" ,$SE1)){ echo "checked";} ?>> 2. Dengue IgG/IgM
              </li>
              <li>
                <input type="checkbox" name="SE[]" value="Chikunguniya IgG/IgM" <?php if(in_array("Chikunguniya IgG/IgM" ,$SE1)){ echo "checked";} ?>> 3. Chikunguniya IgG/IgM
              </li>
              <li>
                <input type="checkbox" name="SE[]" value="Hepatitis A/B/C/D/E" <?php if(in_array("Hepatitis A/B/C/D/E" ,$SE1)){ echo "checked";} ?>> 4. Hepatitis A/B/C/D/E
              </li>
              <li>
                <input type="checkbox" name="SE[]" value="- Hbsag - Hepatities B" <?php if(in_array("- Hbsag - Hepatities B" ,$SE1)){ echo "checked";} ?>>- Hbsag - Hepatities B
              </li>
              <li>
                <input type="checkbox" name="SE[]" value="AFP (alpha-fetoprotein)" <?php if(in_array("AFP (alpha-fetoprotein)" ,$SE1)){ echo "checked";} ?>> 5. AFP (alpha-fetoprotein)
              </li>
              <li><input type="checkbox" name="SE[]" value="HIV" <?php if(in_array("HIV" ,$SE1)){ echo "checked";} ?>> 6. HIV</li>
            </ul>

             <?php $GDI1=unserialize($patient['GDI']); ?>
              <input type="checkbox" id="GDI" name="GDI" onClick="selectAll9(this)" value="GDI" <?php if(!empty($GDI1))echo "checked"; ?>>
                    <label class="form-group" for="GDI">GENETIC DISEASE INVESTIGATIONS</label>
                    <span>(During Pregnancy)</span>
                    <ul>
                    	<li><input type="checkbox" name="GDI[]" value="Dual Screen" <?php if(in_array("Dual Screen" ,$GDI1)){ echo "checked";} ?>>Dual Screen</li>
                    	<li><input type="checkbox" name="GDI[]" value="Triple Screen" <?php if(in_array("Triple Screen" ,$GDI1)){ echo "checked";} ?>>Triple Screen</li>
                    	<li><input type="checkbox" name="GDI[]" value="Quadruple Screen" <?php if(in_array("Quadruple Screen" ,$GDI1)){ echo "checked";} ?>>Quadruple Screen</li>
                    	<li><input type="checkbox" name="GDI[]" value="G6PD" <?php if(in_array("G6PD" ,$GDI1)){ echo "checked";} ?>>G6PD</li>
                    	</ul>

                    	<?php $HP1=unserialize($patient['HP']); ?>
                    	<input type="checkbox" id="HP" name="HP" onClick="selectAll10(this)" value="HP" <?php if(!empty($HP1))echo "checked"; ?>>
                    	<label class="form-group" for="HP">HORMONE PROFILE</label>
						<ul>
						<li><input type="checkbox" name="HP[]" value="LH " <?php if(in_array("LH " ,$HP1)){ echo "checked";} ?>> (1) LH </li>
						<li><input type="checkbox" name="HP[]" value="FSH" <?php if(in_array("FSH" ,$HP1)){ echo "checked";} ?>> (2) FSH </li>
						<li><input type="checkbox" name="HP[]" value="Prolactin" <?php if(in_array("Prolactin" ,$HP1)){ echo "checked";} ?>> (3) Prolactin</li>
						<li><input type="checkbox" name="HP[]" value="Estradiol" <?php if(in_array("Estradiol" ,$HP1)){ echo "checked";} ?>> (4) Estradiol </li>
						<li><input type="checkbox" name="HP[]" value="Testosterone" <?php if(in_array("Testosterone" ,$HP1)){ echo "checked";} ?>> (5) Testosterone </li>
						<li><input type="checkbox" name="HP[]" value="Progesterone" <?php if(in_array("Progesterone" ,$HP1)){ echo "checked";} ?>> (6) Progesterone</li>
						<li><input type="checkbox" name="HP[]" value="AMH" <?php if(in_array("AMH" ,$HP1)){ echo "checked";} ?>> (7) AMH</li>
						<li><input type="checkbox" name="HP[]" value="B-HCG" <?php if(in_array("B-HCG" ,$HP1)){ echo "checked";} ?>>(8) B-HCG</li>
						</ul>

                    <?php $ENDOCRINOLOGY1=unserialize($patient['ENDOCRINOLOGY']); ?>
                    <input type="checkbox" id="ENDOCRINOLOGY" name="ENDOCRINOLOGY" onClick="selectAll11(this)" value="ENDOCRINOLOGY"  <?php if(!empty($ENDOCRINOLOGY1))echo "checked"; ?>>
                    <label class="form-group" for="ENDOCRINOLOGY">ENDOCRINOLOGY</label>
                    <ul>
                    	<li><input type="checkbox" name="ENDOCRINOLOGY[]" value="TSH, T3, T4" <?php if(in_array("TSH, T3, T4" ,$ENDOCRINOLOGY1)){ echo "checked";} ?>> (1) TSH, T3, T4</li>
                    	<li><input type="checkbox" name="ENDOCRINOLOGY[]" value="Anti TPO" <?php if(in_array("Anti TPO" ,$ENDOCRINOLOGY1)){ echo "checked";} ?>> (2) Anti TPO</li>
                    	<li><input type="checkbox" name="ENDOCRINOLOGY[]" value="Thyroglobulin" <?php if(in_array("Thyroglobulin" ,$ENDOCRINOLOGY1)){ echo "checked";} ?>> (3) Thyroglobulin </li>
                    	<li><input type="checkbox" name="ENDOCRINOLOGY[]" value="AMH" <?php if(in_array("AMH" ,$ENDOCRINOLOGY1)){ echo "checked";} ?>> (4) AMH</li>
                    	<li><input type="checkbox" name="ENDOCRINOLOGY[]" value="PTH" <?php if(in_array("PTH" ,$ENDOCRINOLOGY1)){ echo "checked";} ?>> (5) PTH</li>
                    	</ul>

                    	<?php $SA1=unserialize($patient['SA']); ?>
                    	<input type="checkbox" id="SA" name="SA" onClick="selectAll12(this)" value="SA" <?php if(!empty($SA1))echo "checked"; ?>>
                    	<label class="form-group" for="SA" <?php echo $checked; ?>>SEMEN ANALYSIS</label>
                    	<ul>
                    		<li><input type="checkbox" name="SA[]" value="Sperm Count" <?php if(in_array("Sperm Count" ,$SA1)){ echo "checked";} ?>> (1) Sperm Count</li>
                    		<li><input type="checkbox" name="SA[]" value="Motility" <?php if(in_array("Motility" ,$SA1)){ echo "checked";} ?>> (2) Motility</li>
                    		<li><input type="checkbox" name="SA[]" value="Morphology" <?php if(in_array("Morphology" ,$SA1)){ echo "checked";} ?>> (3) Morphology</li>
                    		<li><input type="checkbox" name="SA[]" value="Volume" <?php if(in_array("Volume" ,$SA1)){ echo "checked";} ?>> (4) Volume</li>
                    		<li><input type="checkbox" name="SA[]" value="Colour" <?php if(in_array("Colour" ,$SA1)){ echo "checked";} ?>> (5) Colour</li>
                    		<li><input type="checkbox" name="SA[]" value="Fructose Level" <?php if(in_array("Fructose Level" ,$SA1)){ echo "checked";} ?>> (6) Fructose Level</li>
                    		<li><input type="checkbox" name="SA[]" value="PH" <?php if(in_array("PH" ,$SA1)){ echo "checked";} ?>> (7) PH</li>
                    	</ul>
           </div>
          <div class="rightdiv">
          	<?php $NEUROLOGY1=unserialize($patient['NEUROLOGY']); ?>
          	<input type="checkbox" id="NEUROLOGY" name="NEUROLOGY" onClick="selectAll13(this)" value="NEUROLOGY" <?php if(!empty($NEUROLOGY1))echo "checked"; ?>>
          	<label class="form-group" for="NEUROLOGY">NEUROLOGY</label>
          	<ul>
          		<li><input type="checkbox" name="NEUROLOGY[]" value="Valproic Acid" <?php if(in_array("Valproic Acid" ,$NEUROLOGY1)){ echo "checked";} ?>> (1) Valproic Acid </li>
          		<li><input type="checkbox" name="NEUROLOGY[]" value="Phenytoin" <?php if(in_array("Phenytoin" ,$NEUROLOGY1)){ echo "checked";} ?>> (2) Phenytoin </li>
          		<li><input type="checkbox" name="NEUROLOGY[]" value="Vit B12 Hematocrit" <?php if(in_array("Vit B12 Hematocrit" ,$NEUROLOGY1)){ echo "checked";} ?>> (3) Vit B12 Hematocrit</li>
          		</ul>

          		<?php $HEMATOCRIT1=unserialize($patient['HEMATOCRIT']); ?>
          		<input type="checkbox" id="HEMATOCRIT" name="HEMATOCRIT" onClick="selectAll14(this)" value="HEMATOCRIT"  <?php if(!empty($HEMATOCRIT1))echo "checked"; ?>>
          		<label class="form-group" for="HEMATOCRIT">HEMATOCRIT</label>
          		<ul>
          			<li><input type="checkbox" name="HEMATOCRIT[]" value="HB" <?php if(in_array("HB" ,$HEMATOCRIT1)){ echo "checked";} ?>> (1) HB</li>
          			<li><input type="checkbox" name="HEMATOCRIT[]" value="MCV" <?php if(in_array("MCV" ,$HEMATOCRIT1)){ echo "checked";} ?>> (2) MCV</li>
          			<li><input type="checkbox" name="HEMATOCRIT[]" value="TLC" <?php if(in_array("TLC" ,$HEMATOCRIT1)){ echo "checked";} ?>> (3) TLC </li>
          			<li><input type="checkbox" name="HEMATOCRIT[]" value="Platelet Count" <?php if(in_array("Platelet Count" ,$HEMATOCRIT1)){ echo "checked";} ?>> (4) Platelet Count</li>
          			<li><input type="checkbox" name="HEMATOCRIT[]" value="CBC & ESR" <?php if(in_array("CBC & ESR" ,$HEMATOCRIT1)){ echo "checked";} ?>> (5) CBC & ESR</li>
          			</ul>

          			<?php $DEFICIENCIES1=unserialize($patient['DEFICIENCIES']); ?>
          			<input type="checkbox" id="DEFICIENCIES" name="DEFICIENCIES" onClick="selectAll15(this)" value="DEFICIENCIES" <?php if(!empty($DEFICIENCIES1))echo "checked"; ?>>
          			<label class="form-group" for="DEFICIENCIES">DEFICIENCIES</label>
          			<ul>
          				<li><input type="checkbox" name="DEFICIENCIES[]" value="Vit B12" <?php if(in_array("Vit B12" ,$DEFICIENCIES1)){ echo "checked";} ?>> (1) Vit B12</li>
          				<li><input type="checkbox" name="DEFICIENCIES[]" value="Vit D3" <?php if(in_array("Vit D3" ,$DEFICIENCIES1)){ echo "checked";} ?>> (2) Vit D3</li>
          				<li><input type="checkbox" name="DEFICIENCIES[]" value="Ca" <?php if(in_array("Ca" ,$DEFICIENCIES1)){ echo "checked";} ?>> (3) Ca<sup>+2</sup></li>
          				<li><input type="checkbox" name="DEFICIENCIES[]" value="Serum Iron" <?php if(in_array("Serum Iron" ,$DEFICIENCIES1)){ echo "checked";} ?>> (4) Serum Iron</li>
          				<li><input type="checkbox" name="DEFICIENCIES[]" value="Serum Ferritin" <?php if(in_array("Serum Ferritin" ,$DEFICIENCIES1)){ echo "checked";} ?>> (5) Serum Ferritin</li>
          				</ul>

          				<?php $TUBERCULOSIS1=unserialize($patient['TUBERCULOSIS']); ?>
          				<input type="checkbox" id="TUBERCULOSIS" name="TUBERCULOSIS" onClick="selectAll16(this)" value="TUBERCULOSIS" <?php if(!empty($TUBERCULOSIS1))echo "checked"; ?>>
          				<label class="form-group" for="TUBERCULOSIS">TUBERCULOSIS</label>
          				<ul>
          					<li><input type="checkbox" name="TUBERCULOSIS[]" value="Mantoux Test" <?php if(in_array("Mantoux Test" ,$TUBERCULOSIS1)){ echo "checked";} ?>> (1) Mantoux Test</li>
          					<li><input type="checkbox" name="TUBERCULOSIS[]" value="AFB-Sptum" <?php if(in_array("AFB-Sptum" ,$TUBERCULOSIS1)){ echo "checked";} ?>> (2) AFB-Sptum</li>
          					</ul>

          					<?php $ALLERGY1=unserialize($patient['ALLERGY']); ?>
          					<input type="checkbox" id="ALLERGY" name="ALLERGY" onClick="selectAll17(this)" value="ALLERGY"<?php if(!empty($ALLERGY1))echo "checked"; ?>>
          					<label class="form-group" for="ALLERGY">ALLERGY</label>
					<ul>
						<li><input type="checkbox" name="ALLERGY[]" value="IgE" <?php if(in_array("IgE" ,$ALLERGY1)){ echo "checked";} ?>> (1) IgE</li>
						<li><input type="checkbox" name="ALLERGY[]" value="Lactate Intolerance (Milk Allergy)" <?php if(in_array("Lactate Intolerance (Milk Allergy)" ,$ALLERGY1)){ echo "checked";} ?>> (2) Lactate Intolerance (Milk Allergy) </li>
						<li><input type="checkbox" name="ALLERGY[]" value="TTG (Wheat Allergy)" <?php if(in_array("TTG (Wheat Allergy)" ,$ALLERGY1)){ echo "checked";} ?>> (3) TTG (Wheat Allergy) </li>
						<li><input type="checkbox" name="ALLERGY[]" value="Widal Test" <?php if(in_array("Widal Test" ,$ALLERGY1)){ echo "checked";} ?>> (4) Widal Test</li>
						<li><input type="checkbox" name="ALLERGY[]" value="MP Slide" <?php if(in_array("MP Slide" ,$ALLERGY1)){ echo "checked";} ?>> (5) MP Slide</li>
						</ul>

						<?php $TM1=unserialize($patient['TM']); ?>
						<input type="checkbox" id="TM" name="TM" onClick="selectAll18(this)" value="TM"<?php if(!empty($TM1))echo "checked"; ?>>
						<label class="form-group" for="TM">TUMOUR MARKER</label>
						<ul>
							<li><input type="checkbox" name="TM[]" value="CEA" <?php if(in_array("CEA" ,$TM1)){ echo "checked";} ?>> (1) CEA</li>
							<li><input type="checkbox" name="TM[]" value="CA-125" <?php if(in_array("CA-125" ,$TM1)){ echo "checked";} ?>> (2) CA-125</li>
							<li><input type="checkbox" name="TM[]" value="CA-1 5.3" <?php if(in_array("CA-1 5.3" ,$TM1)){ echo "checked";} ?>> (3) CA-1 5.3</li>
							<li><input type="checkbox" name="TM[]" value="CA 1 9.9" <?php if(in_array("CA 1 9.9" ,$TM1)){ echo "checked";} ?>> (4) CA 1 9.9</li>
							<li><input type="checkbox" name="TM[]" value="AFP" <?php if(in_array("AFP" ,$TM1)){ echo "checked";} ?>> (5) AFP</li>
							<li><input type="checkbox" name="TM[]" value="HCG" <?php if(in_array("HCG" ,$TM1)){ echo "checked";} ?>> (6) HCG </li>
							<li><input type="checkbox" name="TM[]" value="AMA" <?php if(in_array("AMA" ,$TM1)){ echo "checked";} ?>> (7) AMA</li>
							</ul>

                    <?php $RADIOLOGY1=unserialize($patient['RADIOLOGY']); ?>
                    <input type="checkbox" id="RADIOLOGY" name="RADIOLOGY" onClick="selectAll19(this)" value="RADIOLOGY" <?php if(!empty($RADIOLOGY1))echo "checked"; ?>>
                    <label class="form-group" for="RADIOLOGY">RADIOLOGY</label>
                    <ul>
               <li><input type="checkbox" name="RADIOLOGY[]" value="X-Ray B/L Digital" <?php if(in_array("X-Ray B/L Digital" ,$RADIOLOGY1)){ echo "checked";} ?>> 1. X-Ray B/L Digital </li>
              <li><input type="checkbox" name="RADIOLOGY[]" value="- USG-Whole Abdomen (TAS)" <?php if(in_array("- USG-Whole Abdomen (TAS)" ,$RADIOLOGY1)){ echo "checked";} ?>> 2.- USG-Whole Abdomen (TAS)</li>
              <li><input type="checkbox" name="RADIOLOGY[]" value="-Transvaginal (TVS)" <?php if(in_array("-Transvaginal (TVS)" ,$RADIOLOGY1)){ echo "checked";} ?>>-Transvaginal (TVS)</li>
              <li><input type="checkbox" name="RADIOLOGY[]" value="Follicular Study" <?php if(in_array("Follicular Study" ,$RADIOLOGY1)){ echo "checked";} ?>> 3. Follicular Study</li>
              <li><input type="checkbox" name="RADIOLOGY[]" value="Colour Doppler" <?php if(in_array("Colour Doppler" ,$RADIOLOGY1)){ echo "checked";} ?>> 4. Colour Doppler</li>
              <li><input type="checkbox" name="RADIOLOGY[]" value="Echocardiography" <?php if(in_array("Echocardiography" ,$RADIOLOGY1)){ echo "checked";} ?>> 5. Echocardiography</li>
              <li><input type="checkbox" name="RADIOLOGY[]" value="Biopsy (small/Large)" <?php if(in_array("Biopsy (small/Large)" ,$RADIOLOGY1)){ echo "checked";} ?>> 6. Biopsy (small/Large)</li>
              <li><input type="checkbox" name="RADIOLOGY[]" value="FNAC" <?php if(in_array("FNAC" ,$RADIOLOGY1)){ echo "checked";} ?>> 7. FNAC</li>
              <li><input type="checkbox" name="RADIOLOGY[]" value="Pap Smear" <?php if(in_array("Pap Smear" ,$RADIOLOGY1)){ echo "checked";} ?>> 8. Pap Smear </li>
              <li><input type="checkbox" name="RADIOLOGY[]" value="CT Scan" <?php if(in_array("CT Scan" ,$RADIOLOGY1)){ echo "checked";} ?>> 9. CT Scan</li>
              <li><input type="checkbox" name="RADIOLOGY[]" value="MRI" <?php if(in_array("MRI" ,$RADIOLOGY1)){ echo "checked";} ?>> 10. MRI</li>
              <li><input type="checkbox" name="RADIOLOGY[]" value="Pet Scan" <?php if(in_array("Pet Scan" ,$RADIOLOGY1)){ echo "checked";} ?>> 11. Pet Scan</li>
              <li><input type="checkbox" name="RADIOLOGY[]" value="Endoscopy" <?php if(in_array("Endoscopy" ,$RADIOLOGY1)){ echo "checked";} ?>> 12. Endoscopy</li>
              <li><input type="checkbox" name="RADIOLOGY[]" value="Colonoscopy" <?php if(in_array("Colonoscopy" ,$RADIOLOGY1)){ echo "checked";} ?>> 14. Colonoscopy</li>
              <li><input type="checkbox" name="RADIOLOGY[]" value="Sigmoidoscopy" <?php if(in_array("Sigmoidoscopy" ,$RADIOLOGY1)){ echo "checked";} ?>> 15. Sigmoidoscopy</li>
              <li><input type="checkbox" name="RADIOLOGY[]" value="HSG" <?php if(in_array("HSG" ,$RADIOLOGY1)){ echo "checked";} ?>> 16. HSG </li>
              <li><input type="checkbox" name="RADIOLOGY[]" value="PNS" <?php if(in_array("PNS" ,$RADIOLOGY1)){ echo "checked";} ?>> 17. PNS</li>
              <li><input type="checkbox" name="RADIOLOGY[]" value="TMT" <?php if(in_array("TMT" ,$RADIOLOGY1)){ echo "checked";} ?>> 18. TMT</li>
              <li><input type="checkbox" name="RADIOLOGY[]" value="ECG" <?php if(in_array("ECG" ,$RADIOLOGY1)){ echo "checked";} ?>> 19. ECG</li>
              <li><input type="checkbox" name="RADIOLOGY[]" value="EEG" <?php if(in_array("EEG" ,$RADIOLOGY1)){ echo "checked";} ?>> 20. EEG</li>
              <li><input type="checkbox" name="RADIOLOGY[]" value="MRCP" <?php if(in_array("MRCP" ,$RADIOLOGY1)){ echo "checked";} ?>> 21. MRCP</li>
              <li><input type="checkbox" name="RADIOLOGY[]" value="FIBROSCAN" <?php if(in_array("FIBROSCAN" ,$RADIOLOGY1)){ echo "checked";} ?>> 22. FIBROSCAN</li>
            </ul>
         </div>
       </div>
        <div class="form-group">
          <label for="remarks">REMARKS</label>
          <textarea name="remarks" id="remarks"><?php echo ($this->input->post('remarks') ? $this->input->post('remarks') : $patient['remarks']); ?></textarea>
      </div>
     <div class="form-group">
     	<div class="col-sm-offset-4 col-sm-8">
           <button type="submit" id="validation" class="btn btn-success"><?php if(empty($patient['id'])){?>Save<?php }else{?>Save<?php } ?></button>
       </div>
      </div>
     </div>
   </div>
  </div>
 </div>
<style>
  .form-group label {
    font-size: 14px;
    font-weight: bold;
  }

  .form-group {
    margin-bottom: 0px;
    padding-top: 12px;
  }

  ul {
    padding-left: 13px;
    font-size: 11px;
  }

  li {
    padding-top: 5px;
  }

  .leftdiv {
    width: 35%;
    float: left;
  }

  .centerdiv {
    width: 35%;
    float: left;
  }

  .rightdiv {
    width: 30%;
    float: right;
  }

  textarea {
    width: 90%;
    height: 150px;
    padding: 12px 20px;
    box-sizing: border-box;
    border: 2px solid #ccc;
    border-radius: 4px;
    background-color: #f8f8f8;
    font-size: 16px;
    resize: no;
  }
</style>
<script>
	$('#validation').click(function(){
		if ($('input[type=checkbox]').filter(':checked').length < 1) {
        alert("Please Check at least one Investigation");
        return false;
        }
	})
</script>
