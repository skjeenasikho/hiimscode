<?php
defined('BASEPATH') or exit('No direct script access allowed');
class ApiV4_model extends CI_Model
{

    /**
     * Get All Data from this method.
     *
     * @return Response
     */
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Get All Data from this method.
     *
     * @return Response
     */


    function getRetailSalesOrder($responseData)
    {
        $this->db->select('orders.id,DATE_FORMAT(orders.created_at,"%d-%m-%Y") as order_date, orders.patient_uhid, orders.customer_name, orders.quantity, orders.order_price, orders.discount, orders.advance_amount,orders.recieved_amount,orders.due_amount,orders.payment_mode,orders.payment_method,orders.payment_date,orders.sell_type, orders.response_id, b.id as branch_id, b.name as branch_name, b.branch_user, orders.order_type, orders.delivery_status, orders.remark, orders.delivery_status, orders.patient_type, pp.remark as payment_remark,orders.doctor_name,orders.patient_admit_type as patient_type,orders.contact_no,orders.sf_order_id,r.uhid as p_uhid,orders.patient_admit_type,doctor.name as curnt_doctor, doctor.emp_id as doctorJSId, order_wallet.id as wallet_invoice_id,order_wallet.outstandingAmount,orders.resale_id,orders.last_contact,patient_invoices.patient_id,patient_invoices.patient_type as patient_type_invoice,patient.patient_opd_id,opdoctor.name as opd_doctor, opdoctor.emp_id as opdDoctorJsId, franchise.name as franchise_name, orders.transactionid, orders.payment,patient_invoices.year,patient_invoices.month,patient_invoices.serial_no,patient_invoices.company_initials, orders.arogya_points');
        $this->db->join('branch as b', 'b.id=orders.branch_id', 'LEFT');
        $this->db->join('patient_payment as pp', 'pp.order_id = orders.id', 'LEFT');
        $this->db->join('registration as r', 'r.uhid = orders.patient_uhid', 'LEFT');
        $this->db->join('doctor', 'doctor.id = orders.doctor_id', 'LEFT');
        $this->db->join("(SELECT * FROM patient_wallet_invoices WHERE transaction = 1 GROUP BY order_id) AS order_wallet", "order_wallet.order_id = orders.id", "LEFT", false);
        $this->db->join('patient_invoices', 'patient_invoices.order_id = orders.id', 'LEFT');
        $this->db->join('patient', 'patient.id = patient_invoices.patient_id', 'LEFT');
        $this->db->join('appointment', 'appointment.id = patient.patient_opd_id', 'LEFT');
        $this->db->join('doctor as opdoctor', 'opdoctor.id=appointment.doctor_id', 'LEFT');
        $this->db->join('branch as franchise', 'franchise.id=orders.franchise_id', 'LEFT');
        if ($responseData['order_date']) {
            $this->db->where('orders.created_at >=', $responseData['order_date'] . " 00:00:00");
            $this->db->where('orders.created_at <=', $responseData['order_date'] . " 23:59:59");
        }
        $this->db->where('orders.order_type', 'retail');
        $this->db->group_start();
        $this->db->where('orders.delivery_status', 'delivered');
        $this->db->or_where('orders.delivery_status', 'pending');
        $this->db->or_where('orders.delivery_status', 'new');
        $this->db->group_end();
        $this->db->order_by('orders.id', 'desc');
        $result = $this->db->get('orders')->result_array();
        // echo $this->db->last_query();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function getRetailSalesOrder1($responseData)
    {
        $this->db->select('orders.id, DATE_FORMAT(orders.created_at,"%d-%m-%Y") as order_date,
            orders.patient_uhid, orders.customer_name, orders.quantity, orders.order_price,
            orders.discount, orders.advance_amount, orders.recieved_amount, orders.due_amount,
            orders.payment_mode, orders.payment_method, orders.payment_date, orders.sell_type,
            orders.response_id, b.id as branch_id, b.name as branch_name, b.branch_user,
            orders.order_type, orders.delivery_status, orders.remark, orders.delivery_status, 
            orders.patient_type, pp.remark as payment_remark, orders.doctor_name,
            orders.patient_admit_type as patient_type, orders.contact_no, orders.sf_order_id,
            r.uhid as p_uhid, orders.patient_admit_type, doctor.name as curnt_doctor,
            doctor.emp_id as doctorJSId, order_wallet.id as wallet_invoice_id,
            order_wallet.outstandingAmount, orders.resale_id, orders.last_contact,
            patient_invoices.patient_id, patient_invoices.patient_type as patient_type_invoice,
            patient.patient_opd_id, opdoctor.name as opd_doctor, opdoctor.emp_id as opdDoctorJsId,
            franchise.name as franchise_name, orders.transactionid, orders.payment,
            patient_invoices.year, patient_invoices.month, patient_invoices.serial_no,
            patient_invoices.company_initials, orders.arogya_points');
        $this->db->join('branch as b', 'b.id = orders.branch_id', 'LEFT');
        $this->db->join('patient_payment as pp', 'pp.order_id = orders.id', 'LEFT');
        $this->db->join('registration as r', 'r.uhid = orders.patient_uhid', 'LEFT');
        $this->db->join('doctor', 'doctor.id = orders.doctor_id', 'LEFT');
        $this->db->join("(SELECT * FROM patient_wallet_invoices WHERE transaction = 1 GROUP BY order_id) AS order_wallet", "order_wallet.order_id = orders.id", "LEFT", false);
        $this->db->join('patient_invoices', 'patient_invoices.order_id = orders.id', 'LEFT');
        $this->db->join('patient', 'patient.id = patient_invoices.patient_id', 'LEFT');
        $this->db->join('appointment', 'appointment.id = patient.patient_opd_id', 'LEFT');
        $this->db->join('doctor as opdoctor', 'opdoctor.id=appointment.doctor_id', 'LEFT');
        $this->db->join('branch as franchise', 'franchise.id=orders.franchise_id', 'LEFT');
        if ($responseData['order_date']) {
            $this->db->where('orders.created_at >=', $responseData['order_date'] . " 00:00:00");
            $this->db->where('orders.created_at <=', $responseData['order_date'] . " 23:59:59");
        }
        $this->db->where('orders.order_type', 'retail');
        $this->db->where_in('orders.delivery_status', ['delivered', 'pending', 'new']);
        $this->db->order_by('orders.id', 'desc');
        $result = $this->db->get('orders')->result_array();
        // echo $this->db->last_query();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }

        foreach ($result as &$val) {
            // payment parse
            $parsePayment = parsePayment($val['payment'], $val['payment_mode'], $val['payment_method'], $val['transactionid'], ($val['recieved_amount'] ?? ''));
            // payment parse

            $val['payment_mode']   = $parsePayment['mode'];
            $val['payment_method'] = $parsePayment['method'];
            $val['transactionid']  = $parsePayment['txn'];
            $val['rzp_rrn']        = $parsePayment['rrn'];
            $val['rzp_mode']       = $parsePayment['rzp_mode'];
            $val['split_amount']   = $parsePayment['amount'];
            $val['rzp_amount']     = $parsePayment['rzp_amount'];
            $val['payu_amount']    = $parsePayment['payu_amount'];
            $val['offline_cash']   = $parsePayment['offline_cash'];
            $val['other_amount']   = $parsePayment['other_cash'];
        }
        unset($val);

        return $result;
    }

    function get_clinic_visit_patient_data($params)
    {
        $startDate = date('Y-m-d 00:00:00', strtotime($params['start_date']));
        $endDate = date('Y-m-d 23:59:59', strtotime($params['end_date']));
        $this->db->select('appointment.id as opdId, appointment.branch_id, appointment.uhid, appointment.created_at, registration.patient, registration.gender, registration.age, registration.patient_type as reg_patient_panel,registration.pin_code, branch.name as branch_name, patient_invoices.order_price, patient.type, patient_invoices_patient.order_price as servicesOrderPrice, doctor.name as opdDoc, ipdDoc.name as ipdDoc, diagnosis.name as diagnosis_name, ipdUhidCount, opdUhidCount')
            ->join("(SELECT SUM(patient_invoices.amount_with_tax) as order_price, patient_id, patient_type FROM patient_invoices where ( created >= '{$startDate}' AND created <= '{$endDate}' ) AND patient_type = 'opd' GROUP BY patient_id) as patient_invoices", 'patient_invoices.patient_id = appointment.id', 'left')
            ->join('branch', 'branch.id = appointment.branch_id', 'left')
            ->join('registration', 'registration.uhid = appointment.uhid', 'left')
            ->join("(SELECT patient_opd_id , branch_id, id, type, doctor_id FROM patient GROUP BY patient_opd_id) as patient", 'patient.patient_opd_id = appointment.id', 'left')
            ->join("(SELECT count(uhid) as ipdUhidCount, uhid FROM patient GROUP BY uhid) as ipdPatientCount", 'ipdPatientCount.uhid = appointment.uhid', 'left')
            ->join("(SELECT count(uhid) as opdUhidCount, uhid FROM appointment GROUP BY uhid) as opdPatientCount", 'opdPatientCount.uhid = appointment.uhid', 'left')
            ->join("(SELECT branch_id, SUM(patient_invoices.amount_with_tax) as order_price, patient_id, patient_type FROM patient_invoices where patient_type = 'non_opd' AND ( created >= '{$startDate}' AND created <= '{$endDate}' ) GROUP BY patient_id) as patient_invoices_patient", 'patient_invoices_patient.patient_id = patient.id AND patient_invoices_patient.branch_id = patient.branch_id', 'left')
            ->join('doctor', 'appointment.doctor_id = doctor.id', 'left')
            ->join('doctor as ipdDoc', 'patient.doctor_id = ipdDoc.id', 'left')
            ->join('diagnosis', 'diagnosis.id=appointment.diagnosis', 'LEFT');

        $this->db->where("appointment.created_at BETWEEN '{$startDate}' AND '{$endDate}'");
        //$this->db->group_by('appointment.uhid');
        $result = $this->db->get('appointment');
        $result = $result->result_array();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function get_clinic_visit_patient_data1($params)
    {
        $startDate = date('Y-m-d 00:00:00', strtotime($params['start_date']));
        $endDate = date('Y-m-d 23:59:59', strtotime($params['end_date']));
        $this->db->select('appointment.id as opdId, appointment.branch_id, appointment.uhid,
                appointment.created_at, appointment.pre_booking, registration.patient,
                registration.contact_number, registration.gender, registration.age,
                registration.city, registration.state, registration.patient_type as reg_patient_panel,
                registration.pin_code, branch.name as branch_name, patient_invoices.order_price,
                IFNULL(patient.type, "opd") AS type, patient_invoices_patient.order_price as servicesOrderPrice,
                doctor.name as opdDoc, ipdDoc.name as ipdDoc, diagnosis.name as diagnosis_name,
                ipdUhidCount, opdUhidCount, pref.source, pref.source_selected, pref.referral_name')
            ->join("(SELECT SUM(patient_invoices.amount_with_tax) as order_price, patient_id, patient_type FROM patient_invoices where ( created >= '{$startDate}' AND created <= '{$endDate}' ) AND patient_type = 'opd' GROUP BY patient_id) as patient_invoices", 'patient_invoices.patient_id = appointment.id', 'left')
            ->join('branch', 'branch.id = appointment.branch_id', 'left')
            ->join('registration', 'registration.uhid = appointment.uhid', 'left')
            ->join("(SELECT patient_opd_id , branch_id, id, type, doctor_id FROM patient GROUP BY patient_opd_id) as patient", 'patient.patient_opd_id = appointment.id', 'left')
            ->join("(SELECT count(uhid) as ipdUhidCount, uhid FROM patient GROUP BY uhid) as ipdPatientCount", 'ipdPatientCount.uhid = appointment.uhid', 'left')
            ->join("(SELECT count(uhid) as opdUhidCount, uhid FROM appointment GROUP BY uhid) as opdPatientCount", 'opdPatientCount.uhid = appointment.uhid', 'left')
            ->join("(SELECT branch_id, SUM(patient_invoices.amount_with_tax) as order_price, patient_id, patient_type FROM patient_invoices where patient_type = 'non_opd' AND ( created >= '{$startDate}' AND created <= '{$endDate}' ) GROUP BY patient_id) as patient_invoices_patient", 'patient_invoices_patient.patient_id = patient.id AND patient_invoices_patient.branch_id = patient.branch_id', 'left')
            ->join('doctor', 'appointment.doctor_id = doctor.id', 'left')
            ->join('doctor as ipdDoc', 'patient.doctor_id = ipdDoc.id', 'left')
            ->join('patient_referral as pref', 'pref.uhid=appointment.uhid', 'LEFT')
            ->join('diagnosis', 'diagnosis.id=appointment.diagnosis', 'LEFT');

        $this->db->where("appointment.created_at BETWEEN '{$startDate}' AND '{$endDate}'");
        //$this->db->group_by('appointment.uhid');
        $result = $this->db->get('appointment');
        $result = $result->result_array();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function get_patient_discharge_report_data($params)
    {

        $this->db->select('patient_discharge.*,registration.patient,registration.gender,registration.address,registration.city,registration.state');
        $this->db->join('registration', 'registration.uhid=patient_discharge.uhid', 'LEFT');
        if ($params['start_date'] && $params['end_date']) {

            $this->db->where('patient_discharge.created_at >=', $params['start_date'] . " 00:00:00");
            $this->db->where('patient_discharge.created_at <=', $params['end_date'] . " 23:59:59");
        }

        $this->db->order_by('patient_discharge.id', 'desc');
        $result = $this->db->get('patient_discharge')->result_array();
        // echo $this->db->last_query(); die;
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function get_js_health_card_issue_data($POST, $count = 0)
    {
        $startDate = date('Y-m-d 00:00:00', strtotime($POST['start_date']));
        $endDate   = date('Y-m-d 23:59:59', strtotime($POST['end_date']));
        $this->db->select('arogya_card_assign.*, registration.patient as patientName, branch.name as branchName, arogya_patient_points.coins');
        if (!$count) {
            $this->db->select('redeem, earned');
            $this->db->join('registration', 'registration.uhid = arogya_card_assign.uhid')
                ->join('arogya_patient_points', 'arogya_patient_points.uhid = arogya_card_assign.uhid', 'left')
                ->join("(SELECT SUM(CASE WHEN entry = 'credit' THEN coins ELSE 0 END ) as redeem, 
								SUM(CASE WHEN entry = 'debit' THEN coins ELSE 0 END) as earned,
								uhid 
								FROM arogya_point_transaction GROUP BY uhid) as arogya_point_transaction", 'arogya_point_transaction.uhid = arogya_card_assign.uhid', 'left')
                ->join('branch', 'branch.id = arogya_card_assign.branch_id', 'left');
        }

        $this->db->group_start()
            ->where('arogya_card_assign.assign_date >=', $startDate)
            ->where('arogya_card_assign.assign_date <=', $endDate)
            ->group_end();

        if (!$count) {
            $return = $this->db->group_by('arogya_card_assign.card')->get('arogya_card_assign')->result();
        } else {
            $return = $this->db->count_all_results('arogya_card_assign');
        }
        return $return;
    }

    function getRetailSalesOrderDetail($responseData)
    {
        $this->db->select('orders.id, DATE_FORMAT(orders.created_at,"%d-%m-%Y") as order_date,
            orders.patient_uhid, orders.customer_name, orders.sell_type, orders.transactionid,
            orders.payment_mode, orders.payment_method, orders.payment_date, orders.response_id,
            orders.discount, orders.payment, orders.arogya_points, orders.doctor_name,
            order_product.medicine_name, order_product.hsn_code, order_product.prodcode,
            order_product.quantity, order_product.price, order_product.discount,
            order_product.final_price, order_product.gst_rate, branch.branch_user as branch_user,
            branch.name as branch_name, services.category as service_category,
            services.sub_category as service_sub_category, 
            doctor.name as doctorName
        ');


        // patient_invoices.year,
        // patient_invoices.month, patient_invoices.serial_no, 
        // patient_invoices.company_initials, 
        $this->db->join('branch', 'branch.id=orders.branch_id', 'LEFT');
        $this->db->join('doctor', 'doctor.id = orders.doctor_id', 'LEFT');
        $this->db->join('order_product', 'order_product.order_id=orders.id', 'LEFT');
        $this->db->join('services', 'services.product_id = order_product.product_id AND services.branch_id = orders.branch_id', 'LEFT');
        // $this->db->join('patient_invoices', 'patient_invoices.order_id = orders.id', 'LEFT');
        // $this->db->join("(SELECT invoice_id, discount_remark FROM patient_discount GROUP BY invoice_id) as patient_discount", 'patient_discount.invoice_id = patient_invoices.id', 'LEFT');

        $this->db->where('order_product.status !=', 'returned');
        if ($responseData['order_date']) {
            $this->db->where('orders.created_at >=', $responseData['order_date'] . " 00:00:00");
            $this->db->where('orders.created_at <=', $responseData['order_date'] . " 23:59:59");
        }
        $this->db->where('orders.order_type', 'retail');
        $this->db->where_in('orders.delivery_status', ['delivered', 'pending', 'new']);
        $this->db->group_by('order_product.id');
        $this->db->order_by('orders.id', 'desc');
        $result = $this->db->get('orders')->result_array();
        // echo $this->db->last_query();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }

        $orderIds = array_column($result, 'id');

        $invoiceMap = [];

        if (!empty($orderIds)) {

            $invoiceRows = $this->db->select('
                order_id,
                year,
                month,
                serial_no,
                company_initials
            ')
                ->from('patient_invoices')
                ->where_in('order_id', $orderIds)
                ->get()
                ->result_array();

            foreach ($invoiceRows as $inv) {
                $invoiceMap[$inv['order_id']] = $inv;
            }
        }

        $paymentCache = [];
        foreach ($result as &$val) {

            if (!isset($paymentCache[$val['id']])) {
                $paymentCache[$val['id']] = parsePayment($val['payment'], $val['payment_mode'], $val['payment_method'], $val['transactionid'], ($val['recieved_amount'] ?? ''));
            }
            $parsePayment = $paymentCache[$val['id']];
            // // payment parse
            // $parsePayment = parsePayment($val['payment'], $val['payment_mode'], $val['payment_method'], $val['transactionid'], ($val['recieved_amount'] ?? ''));
            // // payment parse

            $inv = $invoiceMap[$val['id']] ?? [];


            $val['company_initials'] = $inv['company_initials'] ?? '';
            $val['year'] = $inv['year'] ?? '';
            $val['month'] = $inv['month'] ?? '';
            $val['serial_no'] = $inv['serial_no'] ?? '';

            $val['payment_mode']   = $parsePayment['mode'];
            $val['payment_method'] = $parsePayment['method'];
            $val['transactionid']  = $parsePayment['txn'];
            $val['rzp_rrn']        = $parsePayment['rrn'];
            $val['rzp_mode']       = $parsePayment['rzp_mode'];
            $val['split_amount']   = $parsePayment['amount'];
            $val['rzp_amount']     = $parsePayment['rzp_amount'];
            $val['payu_amount']    = $parsePayment['payu_amount'];
            $val['offline_cash']   = $parsePayment['offline_cash'];
            $val['other_amount']   = $parsePayment['other_cash'];
        }
        unset($val);

        return $result;
    }

    function doctor_referral($responseData)
    {
        $this->db->select('user_leads.uhid, user_leads.branch_id, user_leads.created_at,
            user_leads.patient_name, user_leads.contact_number, user_leads.gender,
            user_leads.address, user_leads.status, user_leads.alternate_number,
            user_leads.source_of_reference, doctor.name, doctor.emp_id,
            doctor.phone as doctornumber, doctor.bank_name, doctor.account_number,
            doctor.ifsc_code, DocBranch.name as docBranch, branch.name as clinicName,
            DATE_FORMAT(registration.created_at,"%Y-%m-%d") as registration_date,
            doctor_referral_amount_list.advance_amount, doctor_referral_amount_list.advance_amount_status,
            doctor_referral_amount_list.pending_amount, doctor_referral_amount_list.status as pending_amount_status,
            appointment.patient_id as appointment_patient_id, patient.type as pt_patient_type,
            confirm_branch.name as confirm_branch_name');

        $this->db->from('user_leads');

        $this->db->join('doctor', 'doctor.id = user_leads.added_by', 'LEFT');
        $this->db->join('branch as DocBranch', 'DocBranch.id = doctor.branch_id', 'LEFT');
        $this->db->join('registration', 'registration.uhid = user_leads.uhid', 'LEFT');

        if ($responseData['confirmed_type'] == 'confirmed') {
            $this->db->join('branch', 'branch.id = registration.branch_id', 'LEFT');
        } else {
            $this->db->join('branch', 'branch.id = user_leads.branch_id', 'LEFT');
        }

        $this->db->join('doctor_referral_amount_list', 'doctor_referral_amount_list.uhid = registration.uhid', 'LEFT');
        $this->db->join('appointment', 'appointment.uhid = user_leads.uhid AND appointment.status = "active"', 'LEFT');
        $this->db->join('patient', 'patient.uhid = user_leads.uhid', 'LEFT');
        $this->db->join('branch as confirm_branch', 'confirm_branch.id = user_leads.confirm_branch_id', 'LEFT');

        $this->db->where('user_leads.added_by_doctor_or_champ', 'doctor');

        if (!empty($responseData['added_by'])) {
            $this->db->where('user_leads.added_by', $responseData['added_by']);
        }

        $startDate = date('Y-m-d 00:00:00', strtotime($responseData['referral_date']));
        $endDate   = date('Y-m-d 23:59:59', strtotime($responseData['referral_date']));

        $this->db->where('user_leads.created_at >=', $startDate);
        $this->db->where('user_leads.created_at <=', $endDate);

        if ($responseData['confirmed_type'] == 'confirmed') {
            $this->db->where('user_leads.status', 'confirmed');
            $this->db->group_by('user_leads.uhid');
        }

        $this->db->order_by('user_leads.created_at', 'ASC');

        $rows = $this->db->get()->result_array();

        // =========================
        // STEP 2: INVOICE SUMMARY QUERY (FAST)
        // =========================

        $invoiceMap = [];

        $uhids = array_unique(array_column($rows, 'uhid'));

        if (!empty($uhids)) {

            $invoiceRows = $this->db->select("
                pi.uhid,
                o.branch_id,

                SUM(CASE WHEN pi.payment_type = 'service'
                    THEN pi.amount_with_tax ELSE 0 END) AS service_price,

                SUM(CASE WHEN pi.payment_type = 'product'
                    THEN pi.amount_with_tax - COALESCE(o.discount,0) ELSE 0 END) AS product_price,

                SUM(CASE WHEN pi.payment_type = 'consultation'
                    THEN pi.amount_with_tax ELSE 0 END) AS consultant_price
            ", false)
                ->from('patient_invoices pi')
                ->join('orders o', 'o.id = pi.order_id', 'INNER')
                ->where_in('pi.uhid', $uhids)
                ->group_by(['pi.uhid', 'o.branch_id'])
                ->get()
                ->result_array();

            foreach ($invoiceRows as $inv) {
                $key = $inv['uhid'] . '_' . $inv['branch_id'];

                $invoiceMap[$key] = [
                    'service_price'    => (float) $inv['service_price'],
                    'product_price'    => (float) $inv['product_price'],
                    'consultant_price' => (float) $inv['consultant_price'],
                ];
            }
        }

        // =========================
        // STEP 3: FORMAT RESULT (SAME OUTPUT)
        // =========================

        $contactAccess = [275, 695, 837, 509, 1695, 2172];

        $result = [];

        foreach ($rows as $element) {

            $treatment_start = !empty($element['uhid']) ? 1 : 0;

            $patient_type = "---";
            if ($element['appointment_patient_id']) {
                $patient_type = "OPD";
            } elseif ($element['pt_patient_type'] == "ipd") {
                $patient_type = "IPD";
            } elseif ($element['pt_patient_type'] == "day_care") {
                $patient_type = "DAY CARE";
            }

            $advanceAmountStatus = $element['advance_amount'] ? $element['advance_amount_status'] : '';
            $pendingAmountStatus = $element['pending_amount'] ? $element['pending_amount_status'] : '';

            $sourceOfReference = $element['source_of_reference']
                ? ucwords(str_replace('_', ' ', trim($element['source_of_reference'])))
                : '';

            $key = $element['uhid'] . '_' . ($element['branch_id'] ?? '');

            $invoice = $invoiceMap[$key] ?? [];

            $service     = $invoice['service_price'] ?? 0;
            $product     = $invoice['product_price'] ?? 0;
            $consultant  = $invoice['consultant_price'] ?? 0;

            $totalAmount = $service + $product + $consultant;
            $commission  = $totalAmount / 100 * 5;

            $result[] = [
                'date' => date("d-m-Y", strtotime($element['created_at'])),
                'registration_date' => $element['registration_date'],
                'source_of_reference' => $sourceOfReference,
                'doctor_name' => $element['name'],
                'docBranch' => $element['docBranch'],
                'emp_id' => $element['emp_id'],
                'doctornumber' => $element['doctornumber'],
                'bank_name' => $element['bank_name'],
                'account_number' => $element['account_number'],
                'ifsc_code' => $element['ifsc_code'],

                'patient_name' => $element['patient_name'],
                'uhid' => $element['uhid'],

                'contact_number' => in_array(($responseData['user_id'] ?? []), $contactAccess)
                    ? (strlen($element['contact_number']) > 5
                        ? substr($element['contact_number'], -5)
                        : $element['contact_number'])
                    : '-----------',

                'gender' => $element['gender'],
                'address' => $element['address'],
                'clinic_name' => $element['confirm_branch_name'] ?: $element['clinicName'],

                'patient_type' => $patient_type,
                'confirmed' => ($element['status'] == 'confirmed') ? 1 : 0,
                'treatment_started' => $treatment_start,

                'advance_amount' => $element['advance_amount'],
                'advance_amount_status' => $advanceAmountStatus,

                'total_amount' => $totalAmount,
                'service_price' => $service,
                'product_price' => $product,
                'consultant_price' => $consultant,
                'commission' => $commission,

                'pending_amount' => $element['pending_amount'],
                'pending_amount_status' => $pendingAmountStatus,

                'alternate_number' => in_array(($responseData['user_id'] ?? []), $contactAccess)
                    ? (strlen($element['alternate_number']) > 5
                        ? substr($element['alternate_number'], -5)
                        : $element['alternate_number'])
                    : '-----------',
            ];
        }

        return $result;
    }


    function getChandanLabOrder($responseData)
    {
        $this->db->select('dso.id,dso.patient_id,dso.uhid,dso.patient_admit as patient_admit_type,dso.quantity,dso.final_amount as amount,dso.external_visit_no as chandan_lab_id,dso.created_at,b.name as branch_name');
        $this->db->join('branch as b', 'b.id=dso.branch_id', 'LEFT');
        if ($responseData['order_date']) {
            $this->db->where('dso.created_at >=', $responseData['order_date'] . " 00:00:00");
            $this->db->where('dso.created_at <=', $responseData['order_date'] . " 23:59:59");
        }
        $this->db->order_by('dso.id', 'desc');
        $result = $this->db->get('diagnostic_service_orders dso')->result_array();
        // echo $this->db->last_query();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    public function therapy_tracker($responseData)
    {

        $this->db->select('patient_services.id,
            patient_services.status,
            branch.name as branchName,
            patient_services.uhid,
            registration.patient, 
            registration.gender,
            patient_services.patient_type,
            patient_services.service_name,
            patient_services.service_price,
            users.name as therapist_name, 
            therapy_room.room_number,
            patient_services.time_slot,
            patient_services.end_time,
            services.duration, 
            addedBy.name as addedByName,
            groups.name as groupName, 
            patient_services.created_at');
        $this->db->join('users', 'users.id=patient_services.therapist_id', 'left');
        $this->db->join('users as addedBy', 'addedBy.id=patient_services.added_by', 'left');
        $this->db->join('branch', 'branch.id=patient_services.branch_id', 'left');
        $this->db->join('services', 'services.id=patient_services.service_id', 'left');
        $this->db->join('doctor', 'doctor.id=patient_services.doctor_id', 'left');
        $this->db->join('registration', 'registration.uhid=patient_services.uhid', 'left');
        $this->db->join('therapy_room', 'therapy_room.id=patient_services.room', 'left');
        $this->db->join('groups', 'groups.id=patient_services.group_id ', 'left');
        $this->db->where('services.main_category', 'Panchakarma');

        $startDate = date('Y-m-d 00:00:00', strtotime($responseData['therapy_date']));
        $endDate = date('Y-m-d 23:59:59', strtotime($responseData['therapy_date']));

        $this->db->where('patient_services.created_at >=', $startDate);
        $this->db->where('patient_services.created_at <=', $endDate);

        $this->db->order_by('id', 'desc');
        $result = $this->db->get('patient_services')->result_array();

        foreach ($result as &$row) {

            // Use created_at if time_slot is empty
            if (empty($row['time_slot']) || $row['time_slot'] == '0000-00-00 00:00:00') {
                $row['time_slot'] = $row['created_at'];
            }

            $endTime = !empty($row['end_time'])
                ? $row['end_time']
                : date('Y-m-d H:i:s', strtotime($row['time_slot'] . " +{$row['duration']} minutes"));

            $row['duration'] =
                date('Y-m-d', strtotime($row['time_slot'])) . ' ' .
                date('H:i', strtotime($row['time_slot'])) . ' to ' .
                date('H:i', strtotime($endTime));
        }

        return $result;
    }

    public function feedback($responseData, $table, $select)
    {
        $common = [
            'branch.name as branchName',
            'registration.patient as patientName',
            "{$table}.created_at feedback_date"
        ];
        $common = array_merge($select, $common);

        $this->db->select($common);
        $this->db->join("registration", "registration.uhid = {$table}.uhid");
        
        if($table == 'therapy_feedback') {
            $this->db->join("branch", "branch.id = therapy_feedback.branch_id");
            $this->db->join('users', 'users.id = therapy_feedback.therapist_id', 'left');
        } else if($table == 'discharge_feedbacks') {
            $this->db->join("patient", "patient.id = discharge_feedbacks.patient_id");
            $this->db->join('branch', 'branch.id = patient.branch_id');
        } else {
            $this->db->join('appointment', 'appointment.id = opd_feedback.patient_id');
            $this->db->join('branch', 'branch.id = appointment.branch_id');
        }

        $startDate = date('Y-m-d 00:00:00', strtotime($responseData['date']));
        $endDate = date('Y-m-d 23:59:59', strtotime($responseData['date']));

        $this->db->group_start();
        $this->db->where("{$table}.created_at >=", $startDate);
        $this->db->where("{$table}.created_at <=", $endDate);
        $this->db->group_end();

        $this->db->order_by("{$table}.id", 'desc');
        $result = $this->db->get($table)->result_array();

        foreach ($result as &$row) {
            $row['therapy']       = $row['therapy'] ?? '';
            $row['therapy_date']  = $row['therapy_date'] ?? '';
            $row['therapistName'] = $row['therapistName'] ?? '';
            $row['branchName']    = $row['branchName'] ?? '';
            $row['questionType']  = $row['questionType'] ?? '';
            $row['answer']        = json_decode($row['answer']);
        }

        return $result;
    }

    public function getPatientFeedback($responseData){
         $table  = 'patient_feedback';
                    $select = [
                        "{$table}.id",
                        "{$table}.overallRating as rating",
                        "{$table}.uhid",
                        "{$table}.question",
                        "{$table}.answer",
                        "{$table}.remarks as comment",
                        "{$table}.feedback_type as type",
                        "branch.name as branchName",
                        "registration.patient as patientName",
                        "{$table}.created_at feedback_date"
                    ];
        

        $this->db->select($select);
        $this->db->join("registration", "registration.uhid = {$table}.uhid");
        
        if($responseData['type'] == 'opd') {
             $this->db->join("appointment", "appointment.id = {$table}.patient_id");
            $this->db->join("branch", "branch.id = appointment.branch_id");
        } else {
            $this->db->join("patient", "patient.id = {$table}.patient_id");
            $this->db->join("branch", "branch.id = patient.branch_id");
        }
        $this->db->where("{$table}.feedback_type", trim($responseData['type']));
        $startDate = date('Y-m-d 00:00:00', strtotime($responseData['date']));
        $endDate = date('Y-m-d 23:59:59', strtotime($responseData['date']));
        $this->db->group_start();
        $this->db->where("{$table}.created_at >=", $startDate);
        $this->db->where("{$table}.created_at <=", $endDate);
        $this->db->group_end();

        $this->db->order_by("{$table}.id", 'desc');
        $result = $this->db->get($table)->result_array();
        foreach ($result as &$row) {
            $row['answer'] = json_decode($row['answer'], true);
        }
        //echo $this->db->last_query();
        $db_error = $this->db->error();
		if(!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
        return $result;
    }

}
