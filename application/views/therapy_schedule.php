    <!-- Date input field -->
<?php echo form_open_multipart('homecontroller/display_therapy_schedule',array("class"=>"form-horizontal")); ?> 
    <input type="date" id="selected-date" value="<?php  if($selected_data){ echo $selected_data; }else{ echo date('Y-m-d'); } ?>" name="date">
    <input type="submit" name="submit" class="btn btn-primary">
<?php echo form_close(); ?>

<div class="table-responsive">
    
  <table class="table table-bordered table-hover" style="text-align:center;" class="scroll">
    <thead>
      <tr>
        <th style="background-color: #ebc398; color: black; font-weight: 700;">Therapist</th>
         <?php
            foreach($time_slots as $times){
                $time = sprintf("%02d", $times + 1);
        ?>
            <th style="background-color: #ebc398; color: black; font-weight: 700;"><?php echo $times.'-'.$time; ?></th>
       <?php } ?>
      </tr>
      </tr>
    </thead>

    <tbody id="table_body">
   <?php
        foreach($alltherapist as $therapydetails){
   ?>
      <tr>
        <td style="color: black;font-weight: 700;background-color: #d4f2fc;"><?php echo $therapydetails['name']; ?></td>
        <?php 
           foreach($time_slots as $times){
                    $params = array(
                      'id' =>  $therapydetails['id'],
                      'time'=> $times,
                      'datess' => $selected_data
                    );
                    $time = sprintf("%02d", $times + 1);
                    $getTherapistbyId = $this->CI->Dashboard_model->get_all_therapy_by_therapist($params);
                    $date=date_create($getTherapistbyId['time_slot']);
                    $format = date_format($date,"Y-m-d");
                   
                    if($getTherapistbyId['total_therapy'] > 0 ){
               ?>
                        <td style="background-color: #f9f9f9;;color: black;font-weight: 700;"><a href="<?php echo base_url('homecontroller/therapist_list/').$getTherapistbyId['therapist_id'].'-'.$times.'-'.$time.'-'.$format; ?>"><?php echo $getTherapistbyId['total_therapy']; ?></a></td>
                <?php }else{ ?>
                        <td style="background-color: #e8f5cb;color: black;font-weight: 700;">-</td>
        <?php } } ?>
      </tr>
   <?php  } ?>
    
    </tbody>

  </table>

  </div>


