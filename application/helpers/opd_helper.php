<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('generate_opd_token')) {
    function generate_opd_token($params) {
        $CI =& get_instance();
        $CI->load->model('Patient_entry_model');
        $CI->load->model('Appointment_model');

        $todayDay = date('d');

        // Fetch tokens
        $appDateOpd = $CI->Patient_entry_model->get_pat_entry_opd_token_exist($params['branch_id'], $params['type']);
        $regAppData = $CI->Appointment_model->get_branch_last_appoinment_maxtoken($params['branch_id']);

        // 1) OPD‐entry count for today (or zero)
        $opdCount = (!empty($appDateOpd) && $appDateOpd['date_app'] == $todayDay)
                    ? (int)$appDateOpd['opd_token']
                    : 0;

        // 2) last‐appointment count for today (or zero)
        $regCount = 0;
        if (!empty($regAppData) && !empty($regAppData['date_app'])) {
            $parts = explode('-', $regAppData['date_app']);
            if (isset($parts[2]) && $parts[2] == $todayDay) {
                $regCount = (int)$regAppData['token'];
            }
        }

        // 3) Pick the higher one (or 0) and +1 → your new opd_token
        $params['opd_token'] = max($opdCount, $regCount) + 1;

        return $params['opd_token'];
    }
}

if (!function_exists('removeTitleFromName')) {
    function removeTitleFromName($name)
    {
        // Titles you want to ignore
        // $titles = ['Mr', 'Mrs', 'Ms', 'Master', 'Baby'];

        // // Remove common titles from name
        // foreach ($titles as $title) {
        //     $name = preg_replace('/\b' . preg_quote($title, '/') . '\b/i', '', $name);
        // }

        // // Remove extra spaces
        // $name = preg_replace('/\s+/', ' ', $name);

        // return trim($name);

        $titles = ['Mr', 'Mrs', 'Ms', 'Master', 'Baby'];
        $name = preg_replace('/\b(' . implode('|', $titles) . ')\b\.?/i', '', $name); // Remove titles with or without dot
        $name = preg_replace('/\s+/', ' ', trim($name)); // Remove extra spaces
        return trim($name);
    }
}

if (!function_exists('get_tokens_for_today_by_contact')) {
    function get_tokens_for_today_by_contact($branchId, $contactNumber)
    {
        $CI =& get_instance(); // Get CodeIgniter instance
        $CI->load->model('Appointment_model'); // Load the model

        return $CI->Appointment_model->get_all_tokens_by_contact_today($branchId, $contactNumber);
    }
}


