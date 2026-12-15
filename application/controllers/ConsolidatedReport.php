<?php

/**
 * Author: Sandeep Kumar
 * Desc:Department Controller
 *
 */
//  error_reporting(E_ALL);
// ini_set('display_errors', 1);

class ConsolidatedReport extends CI_Controller
{
    protected string $layout;
    function __construct()
    {
        parent::__construct();
        $this->load->helper('form');
        $this->load->library('session');
        $this->load->helper(array('cookie', 'url', 'custom_helper'));
        $this->load->database();
        $this->load->model('Report_master_model');
        $this->load->model('Doctor_model');
        $this->load->model('My_Model');

        $clinicGroup = [14, 16];

        if ($this->session->userdata('login_type') == 'doctor') {
            $this->layout = 'doctor';
        } elseif (in_array($this->session->userdata('group_id'), $clinicGroup)) {
            $this->layout = 'clinic';
        } else {
            $this->layout = 'admin';
        }
    }

    public function index()
    {
        if (! $this->session->userdata('validated')) {
            redirect('admin/login/index');
        }

        $today = date('Y-m-d');
        $user_id = _allSession('id');
        $group_id = _allSession('group_id');
        $login_type = _allSession('login_type');
        $where = [];
        if($user_id != 509) {
            if ($group_id == 2) {
                $where = ['cr.first_approver' => $user_id];
            } else if ($login_type == 'doctor') {
                $where = ['cr.second_approver' => $user_id, 'first_status' => 1];
            } else {
                $where = ['cr.user_id' => $user_id];
            }
        }

        $data['reports'] = $this->db->select('cr.*, users.name user_name, branch.name branch_name')
            ->join('users', 'users.id = cr.user_id')
            ->join('branch', 'branch.id = cr.branch_id')
            ->where($where)
            ->where('DATE(cr.created_at)', $today)
            ->order_by('id', 'DESC')
            ->get('consolidated_report cr')->result_array();

        $data['_view'] = 'consolidated_report/index';
        $this->load->view("layouts/{$this->layout}/body", $data);
    }

    public function getBranchManagers()
    {
        $id = $this->input->get('id') ?: 0;
        if ($id <= 0) {
            echo "";
        }

        $data = $this->My_Model->fetchAll('users', ['status' => 'active', 'branch_id' => $id, 'group_id' => 2], ['id', 'name']);
        $html = '';
        foreach ($data as $d) {
            $html .= "<option value='{$d->id}'>{$d->name}</option>";
        }

        echo $html;
    }

    public function getBranchDoctors()
    {
        $id = $this->input->get('id') ?: 0;
        if ($id <= 0) {
            echo "";
        }

        $data = $this->My_Model->fetchAll('doctor', ['status' => 'active', 'branch_id' => $id], ['id', 'name']);
        $html = '';
        foreach ($data as $d) {
            $html .= "<option value='{$d->id}'>{$d->name}</option>";
        }

        echo $html;
    }

    public function queue_report()
    {
        $branch_id = $this->input->post('branch_id');
        $report = $this->input->post('report');
        $report_date = $this->input->post('report_date');
        $manager = $this->input->post('manager');
        $doctor = $this->input->post('doctor');
        $date_range = $report_date . ' - ' . $report_date;
        $date_range = date('Y-m-1') . ' - ' . date('Y-m-d');

        if ($report == 'opd_consolidated') {
            $totalRecord = $this->Report_master_model->get_opd_consolidate($branch_id, ['date' => $date_range], true);
        } else if ($report == 'ipd_daycare_consolidated') {
            $totalRecord = $this->Report_master_model->get_ipd_daycare_consolidate($branch_id, ['date' => $date_range], true);
        } else {
            _setAlert('error', 'Error! No Report Found.', 1);
        }
        if ($totalRecord <= 0) {
            _setAlert('error', 'Error! No Record Found! Try with diffrent date', 1);
        }

        $check = $this->db->select('id')
            ->where('branch_id', $branch_id)
            ->where('report_type', $report)
            ->where('from_date', $report_date)
            ->where('DATE(created_at)', date('Y-m-d'))
            ->where('is_download !=', 2)
            ->group_start()
            ->where('first_status', 0)
            ->or_where('second_status', 0)
            ->group_end()
            ->get('consolidated_report')
            ->row_array();
        if (!empty($check)) {
            _setAlert('error', 'Report already queued or downloaded', 1);
        }

        $ins = [
            'user_id' => _allSession('id'),
            'role_id' => _allSession('group_id'),
            'report_type' => $report,
            'branch_id' => $branch_id,
            'from_date' => $report_date,
            'to_date' => $report_date,
            'first_approver' => $manager,
            'second_approver' => $doctor,
        ];
        $this->db->insert('consolidated_report', $ins);

        _setAlert('success_flash', 'Report sent for approval', 1);
    }

    public function report_table()
    {
        $id = $this->input->get('id') ?: 0;
        if ($id <= 0) {
            echo "Preview Not Available";
            exit;
        }

        $check = $this->db->select('user_id, branch_id, from_date, to_date, first_approver,
            second_approver, report_type, first_status, second_status, first_updated, second_updated,
            first_remarks, second_remarks')
            ->where('id', $id)->get('consolidated_report')->row_array();

        if ($check <= 0) {
            echo "Preview Not Available";
            exit;
        }

        $group_id = _allSession('group_id');
        $login_type = _allSession('login_type');

        $userID = $check['user_id'];
        $managerID = $check['first_approver'];
        $doctorID = $check['second_approver'];
        $first_status = $check['first_status'];
        $second_status = $check['second_status'];
        $first_updated = $check['first_updated'];
        $second_updated = $check['second_updated'];
        $first_remarks = $check['first_remarks'];
        $second_remarks = $check['second_remarks'];
        $branchId = $check['branch_id'];
        $date_range = $check['from_date'] . ' - ' . $check['to_date'];
        $date_range = date('Y-m-1') . ' - ' . date('Y-m-d');

        $branch = $this->db->select('name')->where('id', $branchId)->get('branch')->row();
        $branchName = $branch->name ?? 'All Branches';

        $user = $this->db->select('name, emp_id')->where('id', $userID)->get('users')->row();
        $userName = $user->name ?? '';
        $userJS   = $user->emp_id ?? '';

        $manager = $this->db->select('name, emp_id')->where('id', $managerID)->get('users')->row();
        $manName = $manager->name ?? '';
        $manJS   = $manager->emp_id ?? '';

        $doctor = $this->db->select('name, emp_id')->where('id', $doctorID)->get('doctor')->row();
        $docName = $doctor->name ?? '';
        $docJS   = $doctor->emp_id ?? '';

        $date = date('d M Y', strtotime($check['from_date']));

        $html = "<style>
        .nowrap {
            white-space: nowrap;
        }
        @media print {
            #rep_table {
                display: none !important;
            }
        }
        </style>
        <h6>
            " . htmlspecialchars($branchName) . " - " . htmlspecialchars($date) . "
            <button type='button' class='btn float-right' data-dismiss='modal'><i class='ti ti-close'></i></button>
        </h6>
        <table class='table table-responsive table-bordered' id='rep_table'>";

        if ($check['report_type'] == 'opd_consolidated') {
            $html .= $this->opd_report($branchId, $date_range, $userName, $userJS, $manName, $manJS, $docName, $docJS, $first_status, $second_status, $first_updated, $second_updated, $first_remarks, $second_remarks, $group_id, $login_type, $id);
        } else if ($check['report_type'] == 'ipd_daycare_consolidated') {
            $html .= $this->ipd_daycare_report($branchId, $date_range, $userName, $userJS, $manName, $manJS, $docName, $docJS, $first_status, $second_status, $first_updated, $second_updated, $first_remarks, $second_remarks, $group_id, $login_type, $id);
        } else {
            echo "Preview Not Available";
            exit;
        }

        $html .= "</table>
            <script>
                $('#update_status_form').on('submit', function () {
                    $(this).find('button[type=\"submit\"]').prop('disabled', true);
                });
            </script>";
        echo $html;
    }

    private function opd_report($branchId, $date_range, $userName, $userJS, $manName, $manJS, $docName, $docJS, $first_status, $second_status, $first_updated, $second_updated, $first_remarks, $second_remarks, $group_id, $login_type, $id)
    {
        $records = $this->Report_master_model->get_opd_consolidate($branchId, ['date' => $date_range]);
        $headers = [
            'Invoice Date',
            'Invoice Number',
            'Patient Name',
            'UHID',
            'Patient Status ( Old/New )',
            'Invoice Value',
            'Discount',
            'JS Health Point',
            'Final Price',
            'Discount Approved By'
        ];

        $html = "<tr>";
        foreach ($headers as $header) {
            $html .= "<th class='nowrap'>{$header}</th>";
        }
        $html .= "</tr>";

        $invoiceValueTotal = 0;
        $discountTotal     = 0;
        $pointsTotal       = 0;
        $finalTotal        = 0;

        foreach ($records as $row) {

            if ((float) $row->arogya_points > 0) {
                $row->discount = 0;
            }

            $invoiceValueTotal += (float) $row->order_price;
            $discountTotal     += (float) $row->discount;
            $pointsTotal       += (float) $row->arogya_points;
            $finalTotal        += (float) $row->final_price;
            $patient            = ($row->visits > 1) ? 'NEW' : 'OLD';

            $html .= "<tr>
                        <td>{$row->invoice_date}</td>
                        <td>{$row->invoice_number}</td>
                        <td>{$row->patient_name}</td>
                        <td>{$row->uhid}</td>
                        <td>{$patient}</td>
                        <td>{$row->order_price}</td>
                        <td>{$row->discount}</td>
                        <td>{$row->arogya_points}</td>
                        <td>{$row->final_price}</td>
                        <td>{$row->discount_approved_by}</td>
                    </tr>";
        }

        $html .= "<tr>
                    <th></th>
                    <th></th>
                    <th colspan='3'>TOTAL</th>
                    <th>{$invoiceValueTotal}</th>
                    <th>{$discountTotal}</th>
                    <th>{$pointsTotal}</th>
                    <th>{$finalTotal}</th>
                    <th></th>
                </tr>";

        $html .= "<tr><th colspan='20' class='p-3'></th></tr>";

        $html .= "<tr>
                    <th colspan='3'>Prepared By</th>
                    <th colspan='3'>First Approval By</th>
                    <th colspan='4'>Second Approval By</th>
                </tr>";

        $html .= "<tr>
                    <td colspan='3'><b>Emp ID:</b> {$userJS} {$userName}</td>
                    <td colspan='3'><b>Emp ID:</b> {$manJS} {$manName}</td>
                    <td colspan='4'><b>Emp ID:</b> {$docJS} {$docName}</td>
                </tr>";

        if ($first_status == 1) {
            $first_status = '<b>Approved On: </b>' . $first_updated . '<br><b>Remarks: </b>' . $first_remarks;
        } else if ($first_status == 2) {
            $first_status = '<b>Rejected On: </b>' . $first_updated . '<br><b>Remarks: </b>' . $first_remarks;
        } else {
            if ($group_id == 2) {
                $first_status = '
                <form action="' . base_url('ConsolidatedReport/update_status/1') . '" method="post" id="update_status_form">
                    <input type="hidden" name="id" value="' . $id . '">
                    <div class="d-flex justify-content-center" style="gap: 8px;">
                        <div>
                            <input type="radio" name="status" id="first_status_1" value="1" checked>
                            <label for="first_status_1">Approve</label>
                        </div>
                        <div>
                            <input type="radio" name="status" id="first_status_2" value="2">
                            <label for="first_status_2">Reject</label>
                        </div>
                    </div>
                    <input type="text" class="form-control" name="remarks" placeholder="Enter remarks">
                    <button type="submit" class="btn btn-info text-light mt-2" style="float: right;">Submit</button>
                </form>
                ';
            } else {
                $first_status = '<b>Status: </b><label class="badge bg-warning text-dark">Pending</label>';
            }
        }

        if ($second_status == 1) {
            $second_status = '<b>Approved On: </b>' . $second_updated . '<br><b>Remarks: </b>' . $second_remarks;
        } else if ($second_status == 2) {
            $second_status = '<b>Rejected On: </b>' . $second_updated . '<br><b>Remarks: </b>' . $second_remarks;
        } else {
            if ($login_type == 'doctor') {
                $second_status = '
                <form action="' . base_url('ConsolidatedReport/update_status/2') . '" method="post" id="update_status_form">
                    <input type="hidden" name="id" value="' . $id . '">
                    <div class="d-flex justify-content-center" style="gap: 8px;">
                        <div>
                            <input type="radio" name="status" id="second_status_1" value="1" checked>
                            <label for="second_status_1">Approve</label>
                        </div>
                        <div>
                            <input type="radio" name="status" id="second_status_2" value="2">
                            <label for="second_status_2">Reject</label>
                        </div>
                    </div>
                    <input type="text" class="form-control" name="remarks" placeholder="Enter remarks">
                    <button type="submit" class="btn btn-info text-light mt-2" style="float: right;">Submit</button>
                </form>
                ';
            } else {
                $second_status = '<b>Status: </b><label class="badge bg-warning text-dark">Pending</label>';
            }
        }

        $html .= "<tr>
                    <td colspan='3'></td>
                    <td colspan='3'>{$first_status}</td>
                    <td colspan='4'>{$second_status}</td>
                </tr>";

        return $html;
    }

    private function ipd_daycare_report($branchId, $date_range, $userName, $userJS, $manName, $manJS, $docName, $docJS, $first_status, $second_status, $first_updated, $second_updated, $first_remarks, $second_remarks, $group_id, $login_type, $id)
    {
        $records = $this->Report_master_model->get_ipd_daycare_consolidate($branchId, ['date' => $date_range]);
        $headers = [
            'Invoice Date',
            'Invoice Number',
            'Patient Name',
            'UHID',
            'IPD/DC',
            'Number of Days Patient Enrolled',
            'Number of Days Patient Stay',
            'Price Per Day',
            'Invoice Value',
            'Discount',
            'JS Health Point',
            'Final Price',
            'Room/Ward Type',
            'Bed No',
            'Discount Approved By',
            'Remark'
        ];

        $html = "<tr>";
        foreach ($headers as $header) {
            $html .= "<th class='nowrap'>{$header}</th>";
        }
        $html .= "</tr>";

        $invoiceValueTotal = 0;
        $discountTotal     = 0;
        $pointsTotal       = 0;
        $finalTotal        = 0;

        foreach ($records as $row) {

            if ((float) $row->arogya_points > 0) {
                $row->discount = 0;
            }

            $invoiceValueTotal += (float) $row->order_price;
            $discountTotal     += (float) $row->discount;
            $pointsTotal       += (float) $row->arogya_points;
            $finalTotal        += (float) $row->final_price;

            $html .= "<tr>
                        <td>{$row->invoice_date}</td>
                        <td>{$row->invoice_number}</td>
                        <td>{$row->patient_name}</td>
                        <td>{$row->uhid}</td>
                        <td>{$row->ipd_dc}</td>
                        <td>{$row->enrolled_days}</td>
                        <td>{$row->stay_days}</td>
                        <td>{$row->price_per_day}</td>
                        <td>{$row->order_price}</td>
                        <td>{$row->discount}</td>
                        <td>{$row->arogya_points}</td>
                        <td>{$row->final_price}</td>
                        <td>{$row->room_ward_type}</td>
                        <td>{$row->bed_no}</td>
                        <td>{$row->discount_approved_by}</td>
                        <td>{$row->remark}</td>
                    </tr>";
        }

        $html .= "<tr>
                    <th></th>
                    <th></th>
                    <th></th>
                    <th></th>
                    <th colspan='4'>TOTAL</th>
                    <th>{$invoiceValueTotal}</th>
                    <th>{$discountTotal}</th>
                    <th>{$pointsTotal}</th>
                    <th>{$finalTotal}</th>
                    <th></th>
                    <th></th>
                    <th></th>
                    <th></th>
                </tr>";

        $html .= "<tr><th colspan='20' class='p-3'></th></tr>";

        $html .= "<tr>
                    <th colspan='5'>Prepared By</th>
                    <th colspan='5'>First Approval By</th>
                    <th colspan='6'>Second Approval By</th>
                </tr>";

        $html .= "<tr>
                    <td colspan='5'><b>Emp ID:</b> {$userJS} {$userName}</td>
                    <td colspan='5'><b>Emp ID:</b> {$manJS} {$manName}</td>
                    <td colspan='6'><b>Emp ID:</b> {$docJS} {$docName}</td>
                </tr>";

        if ($first_status == 1) {
            $first_status = '<b>Approved On: </b>' . $first_updated . '<br><b>Remarks: </b>' . $first_remarks;
        } else if ($first_status == 2) {
            $first_status = '<b>Rejected On: </b>' . $first_updated . '<br><b>Remarks: </b>' . $first_remarks;
        } else {
            if ($group_id == 2) {
                $first_status = '
                <form action="' . base_url('ConsolidatedReport/update_status/1') . '" method="post" id="update_status_form">
                    <input type="hidden" name="id" value="' . $id . '">
                    <div class="d-flex justify-content-center" style="gap: 8px;">
                        <div>
                            <input type="radio" name="status" id="first_status_1" value="1" checked>
                            <label for="first_status_1">Approve</label>
                        </div>
                        <div>
                            <input type="radio" name="status" id="first_status_2" value="2">
                            <label for="first_status_2">Reject</label>
                        </div>
                    </div>
                    <input type="text" class="form-control" name="remarks" placeholder="Enter remarks">
                    <button type="submit" class="btn btn-info text-light mt-2" style="float: right;">Submit</button>
                </form>
                ';
            } else {
                $first_status = '<b>Status: </b><label class="badge bg-warning text-dark">Pending</label>';
            }
        }

        if ($second_status == 1) {
            $second_status = '<b>Approved On: </b>' . $second_updated . '<br><b>Remarks: </b>' . $second_remarks;
        } else if ($second_status == 2) {
            $second_status = '<b>Rejected On: </b>' . $second_updated . '<br><b>Remarks: </b>' . $second_remarks;
        } else {
            if ($login_type == 'doctor') {
                $second_status = '
                <form action="' . base_url('ConsolidatedReport/update_status/2') . '" method="post" id="update_status_form">
                    <input type="hidden" name="id" value="' . $id . '">
                    <div class="d-flex justify-content-center" style="gap: 8px;">
                        <div>
                            <input type="radio" name="status" id="second_status_1" value="1" checked>
                            <label for="second_status_1">Approve</label>
                        </div>
                        <div>
                            <input type="radio" name="status" id="second_status_2" value="2">
                            <label for="second_status_2">Reject</label>
                        </div>
                    </div>
                    <input type="text" class="form-control" name="remarks" placeholder="Enter remarks">
                    <button type="submit" class="btn btn-info text-light mt-2" style="float: right;">Submit</button>
                </form>
                ';
            } else {
                $second_status = '<b>Status: </b><label class="badge bg-warning text-dark">Pending</label>';
            }
        }

        $html .= "<tr>
                    <td colspan='5'></td>
                    <td colspan='5'>{$first_status}</td>
                    <td colspan='6'>{$second_status}</td>
                </tr>";

        return $html;
    }

    public function update_status($id)
    {
        $id = (int) $id;
        $login_type = _allSession('login_type');
        if ($login_type != 'doctor') {
            $msg = '_flash';
        } else {
            $msg = '';
        }

        $status = (int) $this->input->post('status');
        $reportId = (int) $this->input->post('id');
        $remarks = trim(html_escape($this->input->post('remarks')));

        // Validate request
        if (!in_array($id, [1, 2], true) || !in_array($status, [1, 2], true)) {
            _setAlert('error' . $msg, 'Something Went Wrong.', 0);
            redirect('ConsolidatedReport');
        }

        // Get report
        $check = $this->db->select('id, first_approver, second_approver')
            ->where('id', $reportId)
            ->get('consolidated_report')
            ->row_array();

        if (empty($check)) {
            _setAlert('error' . $msg, 'No Data Found.', 0);
            redirect('ConsolidatedReport');
        }

        $userId = _allSession('id');

        // Determine approver and fields based on approval level
        if ($id == 1) {
            $approverId = $check['first_approver'];
            $statusField = 'first_status';
            $updatedField = 'first_updated';
            $remarkField = 'first_remarks';
        } else {
            $approverId = $check['second_approver'];
            $statusField = 'second_status';
            $updatedField = 'second_updated';
            $remarkField = 'second_remarks';
        }

        // Permission check
        if ($userId != $approverId) {
            _setAlert('error' . $msg, "You Don't have permission to update status.", 0);
            redirect('ConsolidatedReport');
        }

        // Update status
        $this->db->set([
            $statusField => $status,
            $updatedField => date('Y-m-d H:i:s'),
            $remarkField => $remarks
        ])
            ->where('id', $reportId)
            ->update('consolidated_report');

        if ($id == 2 && $status == 1) {
            $this->report_create($reportId);
        }

        _setAlert('success' . $msg, 'Status updated successfully.', 0);
        redirect('ConsolidatedReport');
    }

    public function report_create($id)
    {
        $data = $this->db->get_where('consolidated_report', ['id' => $id])->row_array();

        $this->db->update('consolidated_report', ['is_download' => 1, 'queue_start_time' => date('Y-m-d H:i:s')], ['id' => $id]);

        if ($data['report_type'] == 'opd_consolidated') {
            $res = $this->opd_consolidated_report($data);
        } else {
            $res = $this->ipd_daycare_consolidated_report($data);
        }

        $this->db->update('consolidated_report', ['is_download' => 2, 'queue_end_time' => date('Y-m-d H:i:s'), 'file_url' => $res['filename']], ['id' => $id]);

        return;
    }

    public function opd_consolidated_report($data)
    {
        $userID = $data['user_id'] ?? '';
        $managerID = $data['first_approver'];
        $doctorID = $data['second_approver'];
        $first_status = $data['first_status'];
        $second_status = $data['second_status'];
        $first_updated = $data['first_updated'];
        $second_updated = $data['second_updated'];
        $first_remarks = $data['first_remarks'];
        $second_remarks = $data['second_remarks'];
        $branchId   = $data['branch_id'] ?? 0;
        $report_date = $data['report_date'] ?? null;
        $start_date = $data['from_date'] ?? null;
        $end_date   = $data['to_date'] ?? null;

        // if ($report_date == 'today') {
        // 	$date_range = date('Y-m-d') . ' - ' . date('Y-m-d');
        // } elseif ($report_date == 'yesterday') {
        // 	$yesterday = date('Y-m-d', strtotime('yesterday'));
        // 	$date_range = $yesterday . ' - ' . $yesterday;
        // } else {
        $date_range = $start_date . ' - ' . $end_date;
        $date_range = date('Y-m-1') . ' - ' . date('Y-m-d');
        // }

        $records = $this->Report_master_model->get_opd_consolidate($branchId, ['date' => $date_range]);

        /*
		* Branch name
		*/
        $branch = $this->db->select('name')->where('id', $branchId)->get('branch')->row();
        $branchName = $branch->name ?? 'All Branches';

        /*
		* User name
		*/
        $user = $this->db->select('name, emp_id')->where('id', $userID)->get('users')->row();
        $userName = $user->name;
        $userJS = $user->emp_id;

        /*
		* Manager name
		*/
        $manager = $this->db->select('name, emp_id')->where('id', $managerID)->get('users')->row();
        $manName = $manager->name ?? '';
        $manJS   = $manager->emp_id ?? '';

        /*
		* Doctor name
		*/
        $doctor = $this->db->select('name, emp_id')->where('id', $doctorID)->get('doctor')->row();
        $docName = $doctor->name ?? '';
        $docJS   = $doctor->emp_id ?? '';

        /*
		* Load PHPExcel
		*/
        $this->load->library('excel');
        $objPHPExcel = new PHPExcel();
        $objPHPExcel->setActiveSheetIndex(0);
        $sheet = $objPHPExcel->getActiveSheet();
        $sheet->setTitle('OPD Consolidated Report');

        /*
		* ============================
		* TITLE
		* ============================
		*/
        $sheet->mergeCells('A1:J1');

        $sheet->setCellValue('A1', $branchName . ' - ' . date('d M Y', strtotime($start_date)));

        $sheet->getStyle('A1')->getFont()->setBold(true);
        $sheet->getStyle('A1')->getFont()->setSize(14);

        $sheet->getStyle('A1')->getAlignment()
            ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)
            ->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        $sheet->getRowDimension(1)->setRowHeight(25);

        /*
		* ============================
		* HEADER
		* ============================
		*/

        $headers = [
            'Invoice Date',
            'Invoice Number',
            'Patient Name',
            'UHID',
            'Patient Status ( Old/New )',
            'Invoice Value',
            'Discount',
            'JS Health Point',
            'Final Price',
            'Discount Approved By'
        ];

        $col = 'A';

        foreach ($headers as $header) {

            $sheet->setCellValue($col . '2', $header);

            $col++;
        }

        $sheet->getStyle('A2:J2')->getFont()->setBold(true);

        $sheet->getStyle('A2:J2')->getAlignment()
            ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)
            ->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        $sheet->getStyle('A2:J2')->getAlignment()->setWrapText(true);

        /*
		* ============================
		* DATA
		* ============================
		*/

        $rowNumber = 3;

        $invoiceValueTotal = 0;
        $discountTotal     = 0;
        $pointsTotal       = 0;
        $finalTotal        = 0;

        foreach ($records as $row) {

            if ($row->arogya_points > 0) {
                $row->discount = 0;
            }

            $invoiceValueTotal += (float) $row->order_price;
            $discountTotal     += (float) $row->discount;
            $pointsTotal       += (float) $row->arogya_points;
            $finalTotal        += (float) $row->final_price;

            $sheet->setCellValue('A' . $rowNumber, $row->invoice_date);
            $sheet->setCellValue('B' . $rowNumber, $row->invoice_number);
            $sheet->setCellValue('C' . $rowNumber, $row->patient_name);
            $sheet->setCellValue('D' . $rowNumber, $row->uhid);
            $sheet->setCellValue('E' . $rowNumber, ($row->visits > 1) ? 'NEW' : 'OLD');
            $sheet->setCellValue('F' . $rowNumber, $row->order_price);
            $sheet->setCellValue('G' . $rowNumber, $row->discount);
            $sheet->setCellValue('H' . $rowNumber, $row->arogya_points);
            $sheet->setCellValue('I' . $rowNumber, $row->final_price);
            $sheet->setCellValue('J' . $rowNumber, $row->discount_approved_by);

            $rowNumber++;
        }

        /*
		* ============================
		* TOTAL
		* ============================
		*/

        $totalRow = $rowNumber;

        $sheet->setCellValue('C' . $totalRow, 'TOTAL');

        $sheet->setCellValue('F' . $totalRow, $invoiceValueTotal);
        $sheet->setCellValue('G' . $totalRow, $discountTotal);
        $sheet->setCellValue('H' . $totalRow, $pointsTotal);
        $sheet->setCellValue('I' . $totalRow, $finalTotal);

        $sheet->getStyle('A' . $totalRow . ':J' . $totalRow)
            ->getFont()
            ->setBold(true);

        $sheet->getStyle('A' . $totalRow . ':J' . $totalRow)
            ->getAlignment()
            ->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        /*
		* ============================
		* APPROVAL SECTION
		* ============================
		*/

        $labelRow = $totalRow + 2;
        $nameRow  = $labelRow + 1;

        /*
		* Merge columns
		*/

        // $sheet->mergeCells('A' . $labelRow . ':B' . $labelRow);
        // $sheet->mergeCells('C' . $labelRow . ':D' . $labelRow);
        // $sheet->mergeCells('E' . $labelRow . ':F' . $labelRow);
        // $sheet->mergeCells('G' . $labelRow . ':J' . $labelRow);

        // $sheet->mergeCells('A' . $nameRow . ':B' . $nameRow);
        // $sheet->mergeCells('C' . $nameRow . ':D' . $nameRow);
        // $sheet->mergeCells('E' . $nameRow . ':F' . $nameRow);
        // $sheet->mergeCells('G' . $nameRow . ':J' . $nameRow);

        /*
        * Merge label cells
        */
        $sheet->mergeCells('A' . $labelRow . ':C' . $labelRow);
        $sheet->mergeCells('D' . $labelRow . ':F' . $labelRow);
        $sheet->mergeCells('G' . $labelRow . ':J' . $labelRow);

        /*
        * Merge name/status cells
        */
        $sheet->mergeCells('A' . $nameRow . ':C' . $nameRow);
        $sheet->mergeCells('D' . $nameRow . ':F' . $nameRow);
        $sheet->mergeCells('G' . $nameRow . ':J' . $nameRow);

        /*
		* Labels
		*/

        $sheet->setCellValue('A' . $labelRow, 'Prepared By');
        $sheet->setCellValue('D' . $labelRow, 'First Approval By');
        $sheet->setCellValue('G' . $labelRow, 'Second Approval By');

        /*
		* Employee names
		*
		* Replace these variables with your actual employee names
		*/

        $preparedBy = "Emp ID: {$userJS} {$userName}";
        $firstBy    = "Emp ID: {$manJS} {$manName}";
        $secondBy   = "Emp ID: {$docJS} {$docName}";

        /*
        * Status information
        */
        if ($first_status == 1) {
            $firstStatus = "Approved On: {$first_updated}\nRemarks: {$first_remarks}";
        } elseif ($first_status == 2) {
            $firstStatus = "Rejected On: {$first_updated}\nRemarks: {$first_remarks}";
        } else {
            $firstStatus = "Status: Pending";
        }

        if ($second_status == 1) {
            $secondStatus = "Approved On: {$second_updated}\nRemarks: {$second_remarks}";
        } elseif ($second_status == 2) {
            $secondStatus = "Rejected On: {$second_updated}\nRemarks: {$second_remarks}";
        } else {
            $secondStatus = "Status: Pending";
        }

        /*
        * Set values
        */
        $sheet->setCellValue(
            'A' . $nameRow,
            $preparedBy
        );

        $sheet->setCellValue(
            'D' . $nameRow,
            $firstBy . "\n" . $firstStatus
        );

        $sheet->setCellValue(
            'G' . $nameRow,
            $secondBy . "\n" . $secondStatus
        );

        // /*
		// * Approval formatting
		// */

        // $sheet->getStyle('A' . $labelRow . ':J' . $labelRow)
        //     ->getFont()
        //     ->setBold(true);

        // $sheet->getStyle('A' . $labelRow . ':J' . $nameRow)
        //     ->getAlignment()
        //     ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)
        //     ->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        $sheet->getStyle('A' . $labelRow . ':J' . $labelRow)
            ->getFont()
            ->setBold(true);

        $sheet->getStyle('A' . $labelRow . ':J' . $nameRow)
            ->getAlignment()
            ->setHorizontal(
                PHPExcel_Style_Alignment::HORIZONTAL_CENTER
            )
            ->setVertical(
                PHPExcel_Style_Alignment::VERTICAL_CENTER
            )
            ->setWrapText(true);

        /*
        * Row height
        */
        $sheet->getRowDimension($nameRow)->setRowHeight(70);

        /*
		* ============================
		* BORDERS
		* ============================
		*/

        $borderStyle = [
            'borders' => [
                'allborders' => [
                    'style' => PHPExcel_Style_Border::BORDER_THIN
                ]
            ]
        ];

        $sheet->getStyle('A2:J' . $totalRow)
            ->applyFromArray($borderStyle);

        $sheet->getStyle(
            'A' . $labelRow . ':J' . $nameRow
        )->applyFromArray($borderStyle);


        /*
		* ============================
		* COLUMN WIDTH
		* ============================
		*/

        $widths = [
            'A' => 15,
            'B' => 18,
            'C' => 25,
            'D' => 18,
            'E' => 22,
            'F' => 15,
            'G' => 15,
            'H' => 17,
            'I' => 15,
            'J' => 25
        ];

        foreach ($widths as $column => $width) {
            $sheet->getColumnDimension($column)->setWidth($width);
        }

        /*
		* ============================
		* SAVE FILE
		* ============================
		*/

        $filename = 'opd_consolidated_report_' . time() . '.xlsx';

        $filepath = FCPATH . 'public/uploads/report_queue/' . $filename;

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');

        $objWriter->save($filepath);

        return [
            'status' => true,
            'message' => 'Excel generated successfully',
            'filename' => $filename
        ];
    }

    public function ipd_daycare_consolidated_report($data)
    {
        $userID     = $data['user_id'] ?? '';
        $managerID = $data['first_approver'];
        $doctorID = $data['second_approver'];
        $first_status = $data['first_status'];
        $second_status = $data['second_status'];
        $first_updated = $data['first_updated'];
        $second_updated = $data['second_updated'];
        $first_remarks = $data['first_remarks'];
        $second_remarks = $data['second_remarks'];
        $branchId   = $data['branch_id'] ?? 0;
        $report_date = $data['report_date'] ?? null;
        $start_date = $data['from_date'] ?? null;
        $end_date   = $data['to_date'] ?? null;

        // if ($report_date == 'today') {
        // 	$date_range = date('Y-m-d') . ' - ' . date('Y-m-d');
        // } elseif ($report_date == 'yesterday') {
        // 	$yesterday = date('Y-m-d', strtotime('yesterday'));
        // 	$date_range = $yesterday . ' - ' . $yesterday;
        // } else {
        $date_range = $start_date . ' - ' . $end_date;
        $date_range = date('Y-m-1') . ' - ' . date('Y-m-d');
        // }

        $records = $this->Report_master_model->get_ipd_daycare_consolidate($branchId, ['date' => $date_range]);

        /*
		* ============================
		* BRANCH NAME
		* ============================
		*/
        $branch = $this->db
            ->select('name')
            ->where('id', $branchId)
            ->get('branch')
            ->row();

        $branchName = $branch->name ?? 'All Branches';

        /*
		* ============================
		* USER NAME
		* ============================
		*/
        $user = $this->db->select('name, emp_id')->where('id', $userID)->get('users')->row();
        $userName = $user->name ?? '';
        $userJS   = $user->emp_id ?? '';

        /*
		* Manager name
		*/
        $manager = $this->db->select('name, emp_id')->where('id', $managerID)->get('users')->row();
        $manName = $manager->name ?? '';
        $manJS   = $manager->emp_id ?? '';

        /*
		* Doctor name
		*/
        $doctor = $this->db->select('name, emp_id')->where('id', $doctorID)->get('doctor')->row();
        $docName = $doctor->name ?? '';
        $docJS   = $doctor->emp_id ?? '';

        /*
		* ============================
		* LOAD PHPExcel
		* ============================
		*/
        $this->load->library('excel');
        $objPHPExcel = new PHPExcel();
        $objPHPExcel->setActiveSheetIndex(0);
        $sheet = $objPHPExcel->getActiveSheet();
        $sheet->setTitle('IPD Daycare Consolidated');

        /*
		* ============================
		* TITLE
		* ============================
		*/
        $sheet->mergeCells('A1:P1');

        $sheet->setCellValue('A1', $branchName . ' - ' . date('M Y', strtotime($start_date)));

        $sheet->getStyle('A1')->getFont()->setBold(true);
        $sheet->getStyle('A1')->getFont()->setSize(14);

        $sheet->getStyle('A1')->getAlignment()
            ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)
            ->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        $sheet->getRowDimension(1)->setRowHeight(25);

        /*
		* ============================
		* HEADER
		* ============================
		*/
        $headers = [
            'Invoice Date',
            'Invoice Number',
            'Patient Name',
            'UHID',
            'IPD/DC',
            'Number of Days Patient Enrolled',
            'Number of Days Patient Stay',
            'Price Per Day',
            'Invoice Value',
            'Discount',
            'JS Health Point',
            'Final Price',
            'Room/Ward Type',
            'Bed No',
            'Discount Approved By',
            'Remark'
        ];

        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '2', $header);
            $col++;
        }

        /*
		* Header formatting
		*/
        $sheet->getStyle('A2:P2')->getFont()->setBold(true);

        $sheet->getStyle('A2:P2')
            ->getAlignment()
            ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)
            ->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER)
            ->setWrapText(true);

        $sheet->getRowDimension(2)->setRowHeight(35);

        /*
		* ============================
		* DATA
		* ============================
		*/
        $rowNumber = 3;

        $invoiceValueTotal = 0;
        $discountTotal     = 0;
        $pointsTotal       = 0;
        $finalTotal        = 0;

        foreach ($records as $row) {

            if ((float) $row->arogya_points > 0) {
                $row->discount = 0;
            }

            $invoiceValueTotal += (float) $row->order_price;
            $discountTotal     += (float) $row->discount;
            $pointsTotal       += (float) $row->arogya_points;
            $finalTotal        += (float) $row->final_price;

            /*
			* Excel data
			*/
            $sheet->setCellValue('A' . $rowNumber, $row->invoice_date);
            $sheet->setCellValue('B' . $rowNumber, $row->invoice_number);
            $sheet->setCellValue('C' . $rowNumber, $row->patient_name);
            $sheet->setCellValue('D' . $rowNumber, $row->uhid);
            $sheet->setCellValue('E' . $rowNumber, $row->ipd_dc);
            $sheet->setCellValue('F' . $rowNumber, $row->enrolled_days);
            $sheet->setCellValue('G' . $rowNumber, $row->stay_days);
            $sheet->setCellValue('H' . $rowNumber, $row->price_per_day);
            $sheet->setCellValue('I' . $rowNumber, $row->order_price);
            $sheet->setCellValue('J' . $rowNumber, $row->discount);
            $sheet->setCellValue('K' . $rowNumber, $row->arogya_points);
            $sheet->setCellValue('L' . $rowNumber, $row->final_price);
            $sheet->setCellValue('M' . $rowNumber, $row->room_ward_type);
            $sheet->setCellValue('N' . $rowNumber, $row->bed_no);
            $sheet->setCellValue('O' . $rowNumber, $row->discount_approved_by);
            $sheet->setCellValue('P' . $rowNumber, $row->remark ?? '');

            $rowNumber++;
        }

        /*
		* ============================
		* TOTAL
		* ============================
		*/
        $totalRow = $rowNumber;

        $sheet->setCellValue('C' . $totalRow, 'TOTAL');
        $sheet->setCellValue('I' . $totalRow, $invoiceValueTotal);
        $sheet->setCellValue('J' . $totalRow, $discountTotal);
        $sheet->setCellValue('K' . $totalRow, $pointsTotal);
        $sheet->setCellValue('L' . $totalRow, $finalTotal);

        /*
		* Total formatting
		*/
        $sheet->getStyle('A' . $totalRow . ':P' . $totalRow)
            ->getFont()
            ->setBold(true);

        $sheet->getStyle('A' . $totalRow . ':P' . $totalRow)
            ->getAlignment()
            ->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        /*
		* ============================
		* APPROVAL SECTION
		* ============================
		*/
        $labelRow = $totalRow + 2;
        $nameRow  = $labelRow + 1;

        /*
        * ============================
        * MERGE APPROVAL LABELS
        *
        * A:E  - Prepared By
        * F:J  - First Approval By
        * K:P  - Second Approval By
        * ============================
        */
        $sheet->mergeCells('A' . $labelRow . ':E' . $labelRow);
        $sheet->mergeCells('F' . $labelRow . ':J' . $labelRow);
        $sheet->mergeCells('K' . $labelRow . ':P' . $labelRow);

        /*
        * ============================
        * MERGE APPROVAL DETAILS
        * ============================
        */
        $sheet->mergeCells('A' . $nameRow . ':E' . $nameRow);
        $sheet->mergeCells('F' . $nameRow . ':J' . $nameRow);
        $sheet->mergeCells('K' . $nameRow . ':P' . $nameRow);

        /*
		* Merge employee names
		*/
        // $sheet->mergeCells('A' . $nameRow . ':B' . $nameRow);
        // $sheet->mergeCells('C' . $nameRow . ':D' . $nameRow);
        // $sheet->mergeCells('E' . $nameRow . ':F' . $nameRow);
        // $sheet->mergeCells('G' . $nameRow . ':P' . $nameRow);

        /*
		* Labels
		*/
        $sheet->setCellValue('A' . $labelRow, 'Prepared By');
        $sheet->setCellValue('F' . $labelRow, 'First Approval By');
        $sheet->setCellValue('K' . $labelRow, 'Second Approval By');

        /*
		* Employee names
		*/
        $preparedBy = "Emp ID: {$userJS} {$userName}";
        $firstBy    = "Emp ID: {$manJS} {$manName}";
        $secondBy   = "Emp ID: {$docJS} {$docName}";

        // $sheet->setCellValue('A' . $nameRow, $preparedBy);
        // $sheet->setCellValue('C' . $nameRow, $checkBy1);
        // $sheet->setCellValue('E' . $nameRow, $checkBy2);
        // $sheet->setCellValue('G' . $nameRow, $approvedBy);

        /*
        * ============================
        * FIRST APPROVAL STATUS
        * ============================
        */
        if ((int) $first_status === 1) {

            $firstStatus = "Approved On: {$first_updated}\nRemarks: {$first_remarks}";

        } elseif ((int) $first_status === 2) {

            $firstStatus = "Rejected On: {$first_updated}\nRemarks: {$first_remarks}";

        } else {

            $firstStatus = "Status: Pending";
        }

        /*
        * ============================
        * SECOND APPROVAL STATUS
        * ============================
        */
        if ((int) $second_status === 1) {

            $secondStatus = "Approved On: {$second_updated}\nRemarks: {$second_remarks}";

        } elseif ((int) $second_status === 2) {

            $secondStatus = "Rejected On: {$second_updated}\nRemarks: {$second_remarks}";

        } else {

            $secondStatus = "Status: Pending";
        }

        /*
        * ============================
        * SET APPROVAL DETAILS
        * ============================
        */
        $sheet->setCellValue(
            'A' . $nameRow,
            $preparedBy
        );

        $sheet->setCellValue(
            'F' . $nameRow,
            $firstBy . "\n" . $firstStatus
        );

        $sheet->setCellValue(
            'K' . $nameRow,
            $secondBy . "\n" . $secondStatus
        );

        /*
        * ============================
        * APPROVAL FORMATTING
        * ============================
        */
        $sheet->getStyle('A' . $labelRow . ':P' . $labelRow)
            ->getFont()
            ->setBold(true);

        $sheet->getStyle('A' . $labelRow . ':P' . $nameRow)
            ->getAlignment()
            ->setHorizontal(
                PHPExcel_Style_Alignment::HORIZONTAL_CENTER
            )
            ->setVertical(
                PHPExcel_Style_Alignment::VERTICAL_CENTER
            )
            ->setWrapText(true);

        $sheet->getRowDimension($labelRow)->setRowHeight(25);
        $sheet->getRowDimension($nameRow)->setRowHeight(70);

        /*
		* ============================
		* BORDERS
		* ============================
		*/
        $borderStyle = [
            'borders' => [
                'allborders' => [
                    'style' => PHPExcel_Style_Border::BORDER_THIN
                ]
            ]
        ];


        /*
		* Report table borders
		*/
        $sheet->getStyle('A2:P' . $totalRow)->applyFromArray($borderStyle);


        /*
		* Approval borders
		*/
        $sheet->getStyle('A' . $labelRow . ':P' . $nameRow)->applyFromArray($borderStyle);

        /*
		* ============================
		* COLUMN WIDTH
		* ============================
		*/
        $widths = [
            'A' => 15, // Invoice Date
            'B' => 20, // Invoice Number
            'C' => 25, // Patient Name
            'D' => 18, // UHID
            'E' => 12, // IPD/DC
            'F' => 25, // Enrolled Days
            'G' => 25, // Stay Days
            'H' => 18, // Price Per Day
            'I' => 15, // Invoice Value
            'J' => 15, // Discount
            'K' => 17, // JS Health Point
            'L' => 15, // Final Price
            'M' => 20, // Room/Ward Type
            'N' => 15, // Bed No
            'O' => 25, // Discount Approved By
            'P' => 30  // Remark
        ];

        foreach ($widths as $column => $width) {
            $sheet->getColumnDimension($column)->setWidth($width);
        }


        /*
		* ============================
		* ALIGNMENT
		* ============================
		*/
        $sheet->getStyle('A3:P' . $totalRow)
            ->getAlignment()
            ->setVertical(
                PHPExcel_Style_Alignment::VERTICAL_CENTER
            );


        /*
		* Wrap long text columns
		*/
        $sheet->getStyle('C3:P' . $totalRow)
            ->getAlignment()
            ->setWrapText(true);


        /*
		* ============================
		* SAVE FILE
		* ============================
		*/
        $filename = 'ipd_daycare_consolidated_report_' . time() . '.xlsx';
        $filepath = FCPATH . 'public/uploads/report_queue/' . $filename;

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        $objWriter->save($filepath);

        return [
            'status'  => true,
            'message' => 'Excel generated successfully',
            'filename' => $filename
        ];
    }
}
