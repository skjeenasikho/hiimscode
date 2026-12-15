<?php 
defined('BASEPATH') OR exit('No direct script access allowed');
trait DoctorsTrait{

    function checkDoctorDraft($doctorId){
        $startedDate = date('Y-m-d', strtotime('2025-03-26'));
        $draftLimit = 50;
        $result = get_instance()->db->select('appointment.id, appointment.doctor_id, totalFillUp')->from('appointment')
				->join("(SELECT count(id) as totalFillUp, appointment_id FROM initial_assessment_form group by appointment_id ) as init", 'init.appointment_id = appointment.id', 'left')
				->where(['date_app >' => $startedDate, 'doctor_id' => $doctorId ])
				->get()->result();
        $asign = 0;
        if($result){
            foreach($result as $key => $value){
                if($value->totalFillUp < 5){
                    $asign++;
                }					
            }
        }
        if($asign > $draftLimit){
            return json_encode(['status' => 1, 'message' => '', 'pending' => $asign ]);
            //return json_encode(['status' => 1, 'message' => 'has 50 incomplete drafts for Initial Assessment Form. Kindly ask the doctor to complete the forms to get assigned new patients.', 'pending' => $asign]);
        }else{
            return json_encode(['status' => 1, 'message' => '', 'pending' => $asign ]);
        }
    }

}