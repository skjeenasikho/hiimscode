<?php

class ReportViewer extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library(['session']);
        $this->load->model(['Report_master_model', 'My_Model']);
        $this->load->helper(['url', 'date', 'form']);
        if (! $this->session->userdata('validated')) {
            redirect('admin/login/index');
        }
    }

    public function retail_sales()
    {
        $data['branch'] = [];
        if (!getBranch()) {
            $data['branch'] = $this->My_Model->fetchAll('branch', ['branch_status' => 'active'], 'id, name', ['id', 'DESC']);
        }

        $data['_view'] = 'admin/report_tables/retail_sales';
        $this->load->view('layouts/admin/body', $data);
    }

    public function retail_sales_list()
    {
        $branchId = $this->input->post('branch');
        $startTime = microtime(true);
        $endTime = microtime(true);
        if ($branchId <= 0) {
            $json_data = [
                "draw"            => intval($this->input->post('draw')),
                "recordsTotal"    => 0,
                "recordsFiltered" => 0,
                "data"            => [],
                "timeTaken"       => $endTime - $startTime
            ];
            echo json_encode($json_data);
            exit;
        }

        $date = $this->input->post('date');

        if (!empty($date)) { // date

            $dates = explode(' - ', $date);

            if (count($dates) == 2) {

                $fromDate = date('Y-m-d', strtotime($dates[0]));
                $toDate = date('Y-m-d', strtotime($dates[1]));
            }
        }

        $params = [
            'branch_id'   => $branchId,
            'uhid'        => null,
            'contact_no'  => null,
            'report_date' => 'other',
            'start_date'  => $fromDate ?? date('Y-m-d'),
            'end_date'    => $toDate ?? date('Y-m-d'),
            'start'       => $this->input->post('start'),
            'length'      => $this->input->post('length'),
        ];

        $data = [];
        $list = $this->Report_master_model->get_retail_sales_report_export($params);
        if ($list) {
            foreach ($list as $element) {
                // payment parse
                $parsePayment = parsePayment($element['payment'], $element['payment_mode'], $element['payment_method'], $element['transactionid'], ($element['recieved_amount'] ?? ''));
                // payment parse
                $payment_modes = explode(',', $parsePayment['mode']);
                $payment_methods = explode(',', $parsePayment['method']);
                $payment_txns = explode(',', $parsePayment['txn']);
                $payment_amount = explode(',', $parsePayment['amount']);
                $modes_h = $method_h = $trans_h = $split_h = '<ul>';

                foreach ($payment_modes as $key => $val) {
                    $modes_h .= '<li>' . ($payment_modes[$key] ?? '-') . '</li>';
                    $method_h .= '<li>' . ($payment_methods[$key] ?? '-') . '</li>';
                    $trans_h .= '<li>' . ($payment_txns[$key] ?? '-') . '</li>';
                    $split_h .= '<li>' . ($payment_amount[$key] ?? '-') . '</li>';
                }

                $modes_h .= '</ul>';
                $method_h .= '</ul>';
                $trans_h .= '</ul>';
                $split_h .= '</ul>';

                $doctorname = $element['curnt_doctor'] ?: $element['doctor_name'];
                $orderNumber = !empty($element['resale_id']) ? $element['id'] . " (999)" : $element['id'];

                $discount_type = '';
                if (isset($element['discount']) && !empty($element['discount'])) {
                    $valuediscount = $element['order_price'] - $element['discount'];
                    $discount_type = ($valuediscount > 0) ? 'Cash' : 'Trade';
                }

                if ($element['sell_type'] == 'product') {
                    $sellType = 'P';
                } elseif ($element['sell_type'] == 'service') {
                    if (in_array($element['order_price'], [300, 500]) && ($element['service_category'] == 'CONSULTANCY')) {
                        $sellType = 'C';
                    } else {
                        $sellType = 'S';
                    }
                } else {
                    $sellType = '';
                }

                $discount = $arogyaPoints = 0;
                if ($element['arogya_points'] > 0) {
                    $arogyaPoints = $element['discount'];
                } else {
                    $discount = $element['discount'];
                }

                $data[] = [
                    $orderNumber,
                    $element['order_date'],
                    $element['patient_uhid'],
                    $element['customer_name'],
                    $element['quantity'],
                    $element['order_price'] + $element['discount'],
                    $discount,
                    $arogyaPoints,
                    $element['advance_amount'],
                    $element['order_price'],
                    $element['recieved_amount'],
                    $element['due_amount'],
                    $modes_h,
                    $method_h,
                    $trans_h,
                    $parsePayment['rrn'],
                    $parsePayment['rzp_mode'],
                    $split_h,
                    $parsePayment['rzp_amount'],
                    $parsePayment['payu_amount'],
                    $parsePayment['offline_cash'],
                    $parsePayment['other_cash'],
                    $element['payment_date'],
                    $doctorname,
                    $element['doctorJSId'] ?? '',
                    // $element['branch_name'],
                    $element['order_type'],
                    $element['delivery_status'],
                    $element['remark'],
                    $sellType,
                    $element['wallet_invoice_id'] ? 'yes' : '',
                    $element['outstandingAmount'],
                    $element['payment_remark'],
                    $element['patient_type'],
                    $element['response_id'],
                    $element['company_initials'] . '/' . $element['year'] . '/' . $element['month'] . '/' . $element['serial_no'],
                    $element['contact_no'],
                    ($element['patient_type_invoice'] == 'non-opd') ? $element['opd_doctor'] : $doctorname,
                    ($element['patient_type_invoice'] == 'non-opd') ? $element['opdDoctorJsId'] : $element['doctorJsId'],
                    $element['franchise_name'],
                    $discount_type,
                    $element['sf_order_id']
                ];
            }
        }

        $totalRecord = $this->Report_master_model->get_retail_sales_report_export_count($params);

        $json_data = [
            "draw"            => intval($_GET['draw']),
            "recordsTotal"    => $totalRecord,
            "recordsFiltered" => $totalRecord,
            "data"            => $data,
            "timeTaken"       => $endTime - $startTime
        ];
        echo json_encode($json_data);
    }
}
