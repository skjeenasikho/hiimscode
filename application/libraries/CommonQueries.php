<?php 

final class CommonQueries
{
    private static $CI;

    private static function db()
    {
        if (!self::$CI) {
            self::$CI =& get_instance();
            self::$CI->load->database();
        }

        return self::$CI->db;
    }

    static function  doctorDischargeNotify($branch){
        $dischargeNotification = self::db()->select('meta_value, post_id, registration.patient')
                                    ->from('meta')
                                    ->join('patient', 'patient.id = meta.post_id', 'inner')
                                    ->join('registration', 'registration.uhid = patient.uhid', 'inner')
                                    ->where('patient.branch_id', $branch)
                                    ->where('meta.created_at >=', date('Y-m-d 00:00:00') )
                                    ->where('meta.created_at <=', date('Y-m-d 23:59:59') )
                                    ->where('meta.meta_key', 'doctor_discharge' )
                                    ->order_by('meta.created_at', 'DESC')
                                    ->get()->result_array();
        return $dischargeNotification;
    }
}