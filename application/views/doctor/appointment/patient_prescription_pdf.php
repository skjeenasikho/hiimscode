<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medicine Care</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">
</head>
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
      body,p,div {
          font-family: "Roboto", sans-serif;
          line-height:20px;
    }

</style>

<body>
    <div
        style="position: relative;max-width: 1000px; margin: 20px auto; background-color: #fff;padding: 20px; border:1px solid #000">
        <table border="0" cellpadding="0" cellspacing="0" width="100%" style="border-bottom: 0;">
            <tbody>
                <tr>
                    <td style="margin-bottom:20px;">
                        <img src="<?php echo base_url('public/uploads/shuddhi_logo.png'); ?>" width="120" height="auto" alt="Logo">
                    </td>
                    <td style="padding:10px; text-align:center;">
                        <h1 style="text-align: center;font-size: 26px; color:#E78823; margin:0;padding-bottom:10px;"><?php echo $prescription['branch_firm_name']; ?></h1>
                        <p style="font-size: 11px; text-align: center;margin: 0;margin-bottom:5px;line-height:20px;"><?php echo $prescription['branch_address']; ?>, 
                            <?php echo $prescription['branch_area']; ?>, <?php echo $prescription['branch_tehsil']; ?>, <?php echo $prescription['branch_district']; ?> ,
                            <?php echo $prescription['branch_state']; ?>-<?php echo $prescription['branch_pin_code']; ?> </p>
                        <p style="font-size: 11px; text-align: center;margin: 0;line-height:20px">PH.<?php echo $prescription['branch_phone']; ?></p>
                    </td>
                    <td>
                        <img src="<?php echo base_url('public/uploads/nabh.jpg'); ?>" width="100" height="auto" alt="Logo">
                    </td>
                </tr>
         
            </tbody>
        </table>

        <table style="width:100%">
                   <tr>
                    <td bgcolor="#fff" style="font-size: 12px;width:50%;line-height:24px;">
                        <div style="padding-bottom:25px;"><strong>Name : </strong> <?php echo $prescription['patient_name']; ?></div>
                        <div style="margin-bottom:15px;"><strong>W/O, D/O, S/O : </strong> <?php echo $prescription['parent_name']; ?></div>
                        <div style="margin-bottom:15px;"><strong>Age :</strong> <?php echo $prescription['age']; ?></div>
                        <div style="margin-bottom:15px;"><strong>Gender :</strong> <?php echo $prescription['gender']; ?></div>
                    </td>
                    <td bgcolor="#fff" style="font-size: 12px;width:50%;line-height:24px;">
                        <p style="padding-bottom:20px;"><strong>Dr. :</strong></strong> <?php echo $prescription['doctor_name']; ?> </p>
                        <p style="margin-bottom:12px;"><strong>UHID No. : </strong> <?php echo $prescription['uhid']; ?></p>
                        <p style="margin-bottom:15px;"><strong>OPD No. : </strong> <?php echo $prescription['id']; ?></p>
                    </td>
                </tr>
        </table>
        <div style="font-size:14px;margin-bottom:12px;margin-top:12px;"><strong>Medicine Care Plan</strong></div>
        <table class="table-border" bgcolor="#fff"
            style="border:1px solid #000;padding:15px; font-size: 12px;width: 100%;">
            <tbody>
                <tr>
                    <th align="left" style="padding:5px;">Medicine Name</th>
                    <th align="left" style="padding:5px;">Risks</th>
                    <th align="left" style="padding:5px;">Benefits</th>
                    <th align="left" style="padding:5px;">Alternative</th>
                </tr>
                <tr><td>
               <?php 
                if(!empty($prescription['caredata'])){
                    $presData=json_decode($prescription['caredata']['medicine_care_plan']);
                    if(!empty($presData->medicine)){
                    foreach($presData->medicine as $key=>$caredata){
                      echo "<tr>";
                      echo "<td style='padding:10px;line-height:19px;'>$caredata</td>";
                      echo "<td style='padding:10px;line-height:19px;'>".$presData->risk[$key]."</td>";
                      echo "<td style='padding:10px;line-height:19px;'>".$presData->benefits[$key]."</td>";
                      echo "<td style='padding:10px;line-height:19px;'>".$presData->alternative[$key]."</td>";
                      echo "</tr>";
                    }
                  }else{
                      echo "<tr><td style='height:200px;'></td>
                      <td style='height:200px;'></td>
                      <td style='height:200px;'></td>
                      <td style='height:200px;'></td>
                      </tr>";
                  }
                }else{
                      echo "<tr><td style='height:200px;'></td>
                      <td style='height:200px;'></td>
                      <td style='height:200px;'></td>
                      <td style='height:200px;'></td>
                      </tr>";
                  }
                 ?>
                 </td></tr>
            </tbody>
        </table>
        <?php if(!empty($prescription['caredata']['outcome'])){ ?> 
        <div style="font-size:12px;margin-bottom:15px;margin-top:15px;"><strong>Outcome : </strong><?php echo !empty($prescription['caredata']['outcome']) ? trim($prescription['caredata']['outcome']) : ''; ?></div>
        <?php }else{ ?>
        <div style="font-size:12px;margin-bottom:15px;margin-top:15px; height:50px;"><strong>Outcome : </strong></div>
        <?php } 
        if(!empty($prescription['caredata']['pathya'])){
        ?>
        <div class="min-height" style="font-size:12px;margin-bottom:15px;"><strong>Pathya : </strong><?php echo !empty($prescription['caredata']['pathya']) ? trim($prescription['caredata']['pathya']) : ''; ?></div>
        <?php }else{ ?>
        <div class="min-height" style="font-size:12px;margin-bottom:15px;height:50px;"><strong>Pathya : </strong></div>
        <?php } 
        if(!empty($prescription['caredata']['apathya'])){ ?>
        <div style="font-size:12px;margin-bottom:15px;"><strong>Apathya :</strong><?php echo !empty($prescription['caredata']['apathya']) ? trim($prescription['caredata']['apathya']) : ''; ?></div>
        <?php } else{ ?>
        <div style="font-size:12px;margin-bottom:15px;height:50px;"><strong>Apathya :</strong></div>
        <?php } 
        if(!empty($prescription['caredata']['preventive_measures'])){ ?>
        <div style="font-size:12px;margin-bottom:15px;"><strong>Preventive Measures: </strong><?php echo !empty($prescription['caredata']['preventive_measures']) ? trim($prescription['caredata']['preventive_measures']) : ''; ?></div>
        <?php }else{ ?>
        <div style="font-size:12px;margin-bottom:15px;height:50px;"><strong>Preventive Measures: </strong></div>
        <?php } ?>
        <div style="font-size:12px;margin-bottom:15px;height:50px;"><strong>Patient Consent: </strong></div>
    </div>
</body>

</html>