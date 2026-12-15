<?php

class Kra extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library(['form_validation', 'session']);
        $this->load->model(['Kra_Model', 'My_Model']);
        $this->load->helper(['url', 'date']);
        if (! $this->session->userdata('validated')) {
            redirect('admin/login/index');
        }
    }

    protected function compressUpload($fieldName, $uploadPath, $quality = 80)
    {
        if (empty($_FILES[$fieldName]['name'])) {
            return false;
        }

        $folder = trim($uploadPath, '/');
        $localPath = 'public/uploads/' . $folder . '/';
        $directory = FCPATH . $localPath;

        if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
            throw new Exception('Unable to create upload directory.');
        }

        $originalName = $_FILES[$fieldName]['name'];
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        $filename = time() . '_' . bin2hex(random_bytes(6)) . '_'
            . preg_replace(
                '/[^A-Za-z0-9_-]/',
                '_',
                pathinfo($originalName, PATHINFO_FILENAME)
            )
            . '.' . $ext;

        $config = [
            'upload_path'   => $directory,
            'allowed_types' => 'jpg|jpeg|png',
            'file_name'     => $filename,
            'overwrite'     => false,
        ];

        $this->load->library('upload');
        $this->upload->initialize($config);

        if (!$this->upload->do_upload($fieldName)) {
            throw new Exception(
                strip_tags($this->upload->display_errors())
            );
        }

        $uploadData = $this->upload->data();
        $filePath = $uploadData['full_path'];

        // Smart quality decision.
        $sizeMB = filesize($filePath) / 1024 / 1024;

        if ($sizeMB > 2) {
            $quality = 50;
        } elseif ($sizeMB > 1) {
            $quality = 65;
        } else {
            $quality = 80;
        }

        $this->compressImage($filePath, $quality);

        // Default to the compressed local file.
        $result = [
            'path'   => $uploadData['file_name'],
            'is_aws' => 'no',
        ];

        if(defined('DEV')) {
            return $result;
        }

        try {
            $this->load->library('S3buckets');

            $awsFolder = 'hiims/' . $folder . '/';

            $response = $this->s3buckets->uploadS3Buckets(
                $filePath,
                $uploadData['file_name'],
                $awsFolder
            );

            if (
                isset($response->success)
                && (int) $response->success === 1
                && !empty($response->data->fileName)
            ) {
                $result = [
                    'path'   => $response->data->fileName,
                    'is_aws' => 'yes',
                ];

                // Remove the local copy only after successful AWS upload.
                if (is_file($filePath) && !unlink($filePath)) {
                    log_message(
                        'error',
                        'Unable to remove local upload: ' . $filePath
                    );
                }
            }
        } catch (\Throwable $e) {
            log_message(
                'error',
                'AWS upload failed; local file retained: '
                . $e->getMessage()
            );
        }

        return $result;
    }

    protected function compressImage($source, $quality = 70)
    {
        if (!file_exists($source)) {
            return false;
        }

        $info = getimagesize($source);

        if (!$info || !isset($info['mime'])) {
            return false;
        }

        switch ($info['mime']) {

            case 'image/jpeg':
            case 'image/jpg':

                $image = imagecreatefromjpeg($source);
                imagejpeg($image, $source, $quality);
                imagedestroy($image);
                break;

            case 'image/png':

                $image = imagecreatefrompng($source);

                // PNG compression (0-9)
                $pngQuality = (int) round((100 - $quality) / 10);

                // preserve transparency
                imagealphablending($image, false);
                imagesavealpha($image, true);

                imagepng($image, $source, $pngQuality);
                imagedestroy($image);
                break;
        }

        return true;
    }

    public function daily_cash()
    {
        $data['type'] = 'Add';
        $data['branch'] = [];
        if (!getBranch()) {
            $data['branch'] = $this->My_Model->fetchAll('branch', ['branch_status' => 'active'], 'id, name', ['id', 'DESC']);
        }
        $data['_view'] = 'admin/kra/daily_cash';
        $this->load->view('layouts/admin/body', $data);
    }

    public function daily_cash_edit($id = 0)
    {
        if ($id <= 0 || !is_numeric($id) || !in_array($this->session->userdata('id'), [509, 111, 1094])) {
            return redirect('admin/kra/daily_cash_list');
        }

        $data['branch'] = [];
        if (!getBranch()) {
            $data['branch'] = $this->My_Model->fetchAll('branch', ['branch_status' => 'active'], 'id, name', ['id', 'DESC']);
        }

        $data['kra_data']  = $this->My_Model->fetchOne('daily_cash_deposit', ['id' => $id], 'id, branch_id, collection, deposit, bank, deposit_datetime, delay_reason, deposit_slip, is_aws');
        $data['type']  = 'Edit';
        $data['_view'] = 'admin/kra/daily_cash';
        $this->load->view('layouts/admin/body', $data);
    }

    public function daily_cash_save()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            /*
				validation rules
			*/
            $this->form_validation->set_rules([
                [
                    'field' => 'collection',
                    'label' => 'Collection',
                    'rules' => 'required|numeric'
                ],
                [
                    'field' => 'deposit',
                    'label' => 'Deposit',
                    'rules' => 'required|numeric'
                ],
                [
                    'field' => 'bank',
                    'label' => 'Bank',
                    'rules' => 'required|trim'
                ],
                [
                    'field' => 'date',
                    'label' => 'Date',
                    'rules' => 'required'
                ],
                [
                    'field' => 'time',
                    'label' => 'Time',
                    'rules' => 'required'
                ]
            ]);

            /*
			    form validation fail
			*/
            if ($this->form_validation->run() == FALSE) {

                $firstError = current(
                    array_filter([
                        strip_tags(form_error('collection')),
                        strip_tags(form_error('deposit')),
                        strip_tags(form_error('bank')),
                        strip_tags(form_error('date')),
                        strip_tags(form_error('time'))
                    ])
                );

                _setAlert('error_flash', $firstError, 1);
            }

            $id = (int) $this->input->post('id');
            if ($id > 0) {
                $prev = $this->My_Model->fetchOne('daily_cash_deposit', ['id' => $id], 'id, branch_id, collection, deposit, bank, deposit_datetime, delay_reason, deposit_slip');
                if (empty($prev)) {
                    _setAlert(
                        'error_flash',
                        'Something Went Wrong.',
                        1
                    );
                }
            }

            /*
				image required validation
			*/
            if (($id <= 0) && empty($_FILES['payment_image']['name'])) {

                _setAlert(
                    'error_flash',
                    'Deposit slip image is required.',
                    1
                );
            }

            $data['branch_id'] = $this->input->post('branch_id') ?: getBranch();
            $data['collection'] = $this->input->post('collection');
            $data['deposit'] = $this->input->post('deposit');
            $data['bank'] = trim($this->input->post('bank'));

            $data['deposit_datetime'] = date(
                'Y-m-d H:i:s',
                strtotime($this->input->post('date') . ' ' . $this->input->post('time'))
            );

            $data['delay_reason'] = trim($this->input->post('delay_reason'));

            if (!empty($_FILES['payment_image']['name'])) {
                $uploaded = $this->compressUpload('payment_image', 'images/daily_cash', 80);

                if ($uploaded !== false) {
                    $data['deposit_slip'] = $uploaded['path'];
                    $data['is_aws'] = $uploaded['is_aws'];
                }
            }

            if ($id > 0) {

                $this->db->trans_begin();

                $this->My_Model->edit(['id' => $id], 'daily_cash_deposit', $data);
                $ins = true;

                $log_data['user_id'] = $this->session->userdata('id');

                $log_data['daily_cash_id'] = $prev->id;
                $log_data['branch_id'] = $prev->branch_id;
                $log_data['collection'] = $prev->collection;
                $log_data['deposit'] = $prev->deposit;
                $log_data['bank'] = $prev->bank;
                $log_data['deposit_datetime'] = $prev->deposit_datetime;
                $log_data['delay_reason'] = $prev->delay_reason;
                $log_data['deposit_slip'] = $prev->deposit_slip;

                $log_data['updated_branch_id'] = $data['branch_id'];
                $log_data['updated_collection'] = $data['collection'];
                $log_data['updated_deposit'] = $data['deposit'];
                $log_data['updated_bank'] = $data['bank'];
                $log_data['updated_deposit_datetime'] = $data['deposit_datetime'];
                $log_data['updated_delay_reason'] = $data['delay_reason'];
                $log_data['updated_deposit_slip'] = $data['deposit_slip'] ?? 'not updated';

                $this->My_Model->add('daily_cash_deposit_update_logs', $log_data);

                if ($this->db->trans_status() === FALSE) {

                    $this->db->trans_rollback();
                    _setAlert('error', 'Server Error! Failed to edit details.', 1);
                    return;
                }

                $this->db->trans_commit();

                _setAlert('success_flash', 'Data updated successfully.');
                return redirect('admin/kra/daily_cash_list');
            } else {
                $data['added_by'] = $this->session->userdata('id');
                $ins = $this->My_Model->add('daily_cash_deposit', $data);
            }

            if ($ins > 0) {
                _setAlert('success_flash', 'Data added successfully.', 1);
            } else {
                _setAlert('error_flash', 'Something wrong try again.', 1);
            }
        } else {
            return redirect('admin/kra/daily_cash_list');
        }
    }

    public function daily_cash_list()
    {
        $data['_view'] = 'admin/kra/daily_cash_list';
        $this->load->view('layouts/admin/body', $data);
    }

    public function daily_cash_listDatatable()
    {
        $branchId = getBranch();
        $startTime = microtime(true);
        $opd = $this->Kra_Model->get_daily_cash_list($branchId, $_GET);
        $endTime = microtime(true);

        $loginUserID = $this->session->userdata('id');

        $data = [];
        if ($opd) {
            foreach ($opd as $key => $value) {

                if($value->is_aws == 'yes') {
                    $image = awsBucketUrl . 'images/daily_cash/';
                } else {
                    $image = base_url('public/uploads/images/daily_cash/');
                }
                $action = "<a class='action-icon view_image' title='View' href='javascript:;' data-url='" . $image . $value->deposit_slip . "'><i class='zmdi zmdi-eye'></i></a>";

                if (in_array($loginUserID, [509, 111, 1094])) {
                    $action .= "<a class='action-icon ml-1' title='Edit' href='" . base_url('admin/kra/daily_cash_edit/' . $value->id) . "'><i class='zmdi zmdi-edit'></i></a>";
                }

                $added_by = $value->added_by;
                if ($value->added_by_id == $loginUserID) {
                    $added_by = 'You';
                } else if (in_array($value->added_by_id, [509, 111, 1094])) {
                    $added_by = 'Super Admin';
                }

                $d = [
                    ($_GET['start'] + 1 + $key),
                    $added_by,
                    $value->collection,
                    $value->deposit,
                    $value->bank,
                    date("d-m-Y h:i:s", strtotime($value->deposit_datetime)),
                    $value->delay_reason ?: 'N/A',
                    date("d-m-Y h:i:s", strtotime($value->created_at)),
                    $action
                ];

                if ($branchId <= 0) {
                    $newValue = $value->branch_name ?: 'Admin';
                    array_splice($d, 1, 0, $newValue);
                }

                $data[] = $d;
            }
        }

        $totalRecord = $this->Kra_Model->get_daily_cash_list($branchId, $_GET, true);

        $json_data = [
            "draw"            => intval($_GET['draw']),
            "recordsTotal"    => $totalRecord,
            "recordsFiltered" => $totalRecord,
            "data"            => $data,
            "timeTaken"       => $endTime - $startTime
        ];
        echo json_encode($json_data);
    }

    public function daily_cash_export()
    {
        $branchId = getBranch();
        $request = $this->input->get();

        // no pagination in export
        $request['length'] = -1;
        $request['start']  = 0;

        $records = $this->Kra_Model->get_daily_cash_list($branchId, $request);

        if (empty($records)) {
            _setAlert('error_flash', 'No data found to export.', 1);
        }

        $filename = 'daily_cash_' . time() . '.csv';

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $file = fopen('php://output', 'w');

        $header = [
            '#',
            'Added By',
            'Collection',
            'Deposit',
            'Bank',
            'Deposit Date & Time',
            'Delay Reason',
            'Created At'
        ];

        if ($branchId <= 0) {
            $newValue = 'Branch';
            array_splice($header, 1, 0, $newValue);
        }

        fputcsv($file, $header);

        foreach ($records as $key => $row) {

            $added_by = $row->added_by;
            if (in_array($row->added_by_id, [509, 111, 1094])) {
                $added_by = 'Super Admin';
            }

            $d = [
                $key + 1,
                $added_by,
                $row->collection,
                $row->deposit,
                $row->bank,
                date('d-m-Y h:i:s', strtotime($row->deposit_datetime)),
                $row->delay_reason,
                date('d-m-Y h:i:s', strtotime($row->created_at))
            ];

            if ($branchId <= 0) {
                $newValue = $row->branch_name ?: 'Admin';
                array_splice($d, 1, 0, $newValue);
            }

            fputcsv($file, $d);
        }

        fclose($file);
        exit;
    }

    public function grievance()
    {
        $data['_view'] = 'admin/kra/grievance';
        $this->load->view('layouts/admin/body', $data);
    }

    public function grievance_listDatatable()
    {
        $branchId = getBranch();
        $user_id = $this->session->userdata('id');
        $startTime = microtime(true);
        $opd = $this->Kra_Model->grievance_list($branchId, $_GET, false, $user_id);
        $endTime = microtime(true);

        $data = [];
        if ($opd) {
            foreach ($opd as $key => $value) {

                $status = $value->status;
                if ($status == 1) {
                    $status_text = '<button type="button" class="btn btn-outline-info mr-0"><i class="ti-check"></i>  Completed</button>  ';
                    $icon = 'eye';
                } else {
                    $status_text = '<button type="button" class="btn btn-outline-warning mr-0"><i class="ti-shine"></i>  Pending</button>  ';
                    $icon = 'edit';
                }

                $resolution_tat = '<span style="visibility: hidden;">N/A</span>';
                if (!empty($value->resolution_datetime)) {
                    $start = strtotime($value->complaint_datetime);
                    $end   = strtotime($value->resolution_datetime);

                    $diff = $end - $start;

                    $days    = floor($diff / 86400);
                    $hours   = floor(($diff % 86400) / 3600);
                    $minutes = floor(($diff % 3600) / 60);
                    $seconds = $diff % 60;

                    $tat = '';

                    if ($days > 0) {
                        $tat .= $days . ' Day ';
                    }

                    if ($hours > 0) {
                        $tat .= $hours . ' Hour ';
                    }

                    if ($minutes > 0) {
                        $tat .= $minutes . ' Min';
                    }

                    if (empty(trim($tat))) {
                        $tat = $seconds . ' Sec';
                    }

                    $tat = trim($tat);

                    $resolution_tat = date("d-m-Y h:i A", strtotime($value->resolution_datetime)) . '<br><small class="text-success">Solved in ' . $tat . '</small>';
                }

                $added_by = $value->added_by;
                if ($value->added_by_id == $user_id) {
                    $added_by = 'You';
                } else if (in_array($value->added_by_id, [509, 111, 1094])) {
                    $added_by = 'Super Admin';
                }

                $action = '';
                if (($user_id == $value->added_by_id) && ($status != 1) && !in_array($user_id, [509, 111, 1094])) {
                    $action = "<a class='action-icon' title='View' href='" . base_url('admin/kra/view_grievance/' . $value->id) . "'><i class='zmdi zmdi-eye'></i></a>";
                } else if (in_array($user_id, [509, 111, 1094])) {
                    $action = "<a class='action-icon' title='Edit' href='" . base_url('admin/kra/edit_grievance/' . $value->id) . "'><i class='zmdi zmdi-edit'></i></a>";
                } else {
                    $action = "<a class='action-icon' title='Edit' href='" . base_url('admin/kra/resolve_grievance/' . $value->id) . "'><i class='zmdi zmdi-{$icon}'></i></a>";
                }

                $rowClass = '';

                if ($status == 0 && !empty($value->complaint_datetime) && (time() - strtotime($value->complaint_datetime)) > 86400) {
                    $rowClass = 'grievance-overdue';
                }

                $d = [
                    ($_GET['start'] + 1 + $key),
                    $value->name,
                    $value->uhid,
                    $added_by,
                    $value->concerned_person,
                    date("d-m-Y h:i A", strtotime($value->complaint_datetime)),
                    'Within 24hrs',
                    $resolution_tat,
                    $status_text,
                    $action
                ];

                if ($branchId <= 0) {
                    $newValue = $value->branch_name ?: 'Admin';
                    array_splice($d, 1, 0, $newValue);
                }

                // $data[] = $d;
                $row = ['DT_RowClass' => $rowClass];

                foreach ($d as $k => $v) {
                    $row[$k] = $v;
                }

                $data[] = $row;
            }
        }

        $totalRecord = $this->Kra_Model->grievance_list($branchId, $_GET, true);

        $json_data = [
            "draw"            => intval($_GET['draw']),
            "recordsTotal"    => $totalRecord,
            "recordsFiltered" => $totalRecord,
            "data"            => $data,
            "timeTaken"       => $endTime - $startTime
        ];
        echo json_encode($json_data);
    }

    public function add_grievance()
    {
        $data['type'] = 'add';
        $loginUserID = $this->session->userdata('id');
        $branchId = getBranch();

        $data['users'] = $data['branch'] = [];
        if ($branchId <= 0) {
            $data['branch'] = $this->My_Model->fetchAll('branch', ['branch_status' => 'active'], 'id, name', ['id', 'DESC']);
        } else {
            $data['users'] = $this->My_Model->fetchAll('users', ['branch_id' => $branchId, 'status' => 'active', 'id !=' => $loginUserID], 'id, name', ['name', 'ASC']);
        }

        $data['_view'] = 'admin/kra/add_grievance';
        $this->load->view('layouts/admin/body', $data);
    }

    public function add_grievance_save()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $this->form_validation->set_rules([
                [
                    'field' => 'uhid',
                    'label' => 'Patient UHID/Employee ID',
                    'rules' => 'required|trim'
                ],
                [
                    'field' => 'name',
                    'label' => 'Patient/Employee Name',
                    'rules' => 'required|trim|min_length[2]'
                ],
                [
                    'field' => 'concerned_person',
                    'label' => 'Concerned Person',
                    'rules' => 'required|numeric'
                ],
                [
                    'field' => 'concerned_department',
                    'label' => 'Concerned Department',
                    'rules' => 'required'
                ],
                [
                    'field' => 'date',
                    'label' => 'Complaint Date',
                    'rules' => 'required'
                ],
                [
                    'field' => 'time',
                    'label' => 'Complaint Time',
                    'rules' => 'required'
                ],
                [
                    'field' => 'complaint',
                    'label' => 'Complaint',
                    'rules' => 'required|trim|min_length[10]|max_length[255]'
                ]
            ]);

            if ($this->form_validation->run() == FALSE) {

                $firstError = current(
                    array_filter([
                        strip_tags(form_error('uhid')),
                        strip_tags(form_error('name')),
                        strip_tags(form_error('concerned_person')),
                        strip_tags(form_error('concerned_department')),
                        strip_tags(form_error('date')),
                        strip_tags(form_error('time')),
                        strip_tags(form_error('complaint'))
                    ])
                );

                _setAlert('error_flash', $firstError, 1);
            }

            $data['branch_id']            = $this->input->post('branch_id') ?: getBranch();
            $data['uhid']                 = trim($this->input->post('uhid'));
            $data['name']                 = trim($this->input->post('name'));
            $data['added_by']             = $this->session->userdata('id');
            $data['concerned_person']     = $this->input->post('concerned_person');
            $data['concerned_department'] = trim($this->input->post('concerned_department'));
            $data['complaint']            = trim($this->input->post('complaint'));

            $data['complaint_datetime'] = date(
                'Y-m-d H:i:s',
                strtotime($this->input->post('date') . ' ' . $this->input->post('time'))
            );

            $ins = $this->My_Model->add('grievance_resolution_tat', $data);

            if ($ins > 0) {

                _setAlert('success_flash', 'Data added successfully.', 0);
                return redirect('admin/kra/grievance');
            } else {

                _setAlert('error_flash', 'Something wrong try again.', 1);
            }
        }

        return redirect('admin/kra/grievance');
    }

    public function resolve_grievance_save()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $this->form_validation->set_rules([
                [
                    'field' => 'id',
                    'label' => 'ID',
                    'rules' => 'required'
                ],
                [
                    'field' => 'res_date',
                    'label' => 'Resolution Date',
                    'rules' => 'required'
                ],
                [
                    'field' => 'res_time',
                    'label' => 'Resolution Time',
                    'rules' => 'required'
                ],
                [
                    'field' => 'remarks',
                    'label' => 'Resolution Remarks',
                    'rules' => 'required|trim|min_length[10]|max_length[255]'
                ]
            ]);

            if ($this->form_validation->run() == FALSE) {

                $firstError = current(
                    array_filter([
                        strip_tags(form_error('res_date')),
                        strip_tags(form_error('res_time')),
                        strip_tags(form_error('remarks'))
                    ])
                );

                _setAlert('error_flash', $firstError, 1);
            }

            $data['remarks'] = trim($this->input->post('remarks'));

            $data['resolution_datetime'] = date(
                'Y-m-d H:i:s',
                strtotime($this->input->post('res_date') . ' ' . $this->input->post('res_time'))
            );

            $data['status'] = '1';

            $ins = $this->My_Model->edit(['id' => $this->input->post('id')], 'grievance_resolution_tat', $data);

            if ($ins > 0) {

                _setAlert('success_flash', 'Data updated successfully.', 0);
                return redirect('admin/kra/grievance');
            } else {

                _setAlert('error_flash', 'Something wrong try again.', 1);
            }
        }

        return redirect('admin/kra/grievance');
    }

    public function resolve_grievance($id = 0)
    {
        if ($id <= 0 || !is_numeric($id)) {
            return redirect('admin/kra/grievance');
        }

        $loginUserID = $this->session->userdata('id');
        $branchId = getBranch();
        // if($branchId > 0) {
        //     $where['concerned_person'] = $loginUserID;
        // }
        $where['id'] = $id;

        $data['data'] = $this->My_Model->fetchOne('grievance_resolution_tat', $where, 'id, branch_id, uhid, name, complaint, complaint_datetime, resolution_datetime, concerned_person, concerned_department, remarks');

        if (empty($data['data'])) {
            return redirect('admin/kra/grievance');
        }

        $data['type'] = 'resolve';

        $data['users'] = $data['branch'] = [];
        if ($branchId <= 0) {
            $data['branch'] = $this->My_Model->fetchAll('branch', ['branch_status' => 'active'], 'id, name', ['id', 'DESC']);
        } else {
            $data['users'] = $this->My_Model->fetchAll('users', ['branch_id' => $branchId, 'status' => 'active'], 'id, name', ['name', 'ASC']);
        }

        $data['_view'] = 'admin/kra/add_grievance';
        $this->load->view('layouts/admin/body', $data);
    }

    public function view_grievance($id = 0)
    {
        if ($id <= 0 || !is_numeric($id)) {
            return redirect('admin/kra/grievance');
        }

        $data['data'] = $this->Kra_Model->grievance_view($id);

        if (empty($data['data'])) {
            return redirect('admin/kra/grievance');
        }

        $data['type'] = 'view';
        $data['branch'] = $this->My_Model->fetchAll('branch', ['branch_status' => 'active'], 'id, name', ['id', 'DESC']);

        $data['_view'] = 'admin/kra/add_grievance';
        $this->load->view('layouts/admin/body', $data);
    }

    public function edit_grievance($id = 0)
    {
        if ($id <= 0 || !is_numeric($id)) {
            return redirect('admin/kra/grievance');
        }

        $data['data'] = $this->Kra_Model->grievance_view($id);

        if (empty($data['data'])) {
            return redirect('admin/kra/grievance');
        }

        $data['type'] = 'edit';

        $data['users'] = $data['branch'] = [];
        $data['branch'] = $this->My_Model->fetchAll('branch', ['branch_status' => 'active'], 'id, name', ['id', 'DESC']);

        $data['_view'] = 'admin/kra/add_grievance';
        $this->load->view('layouts/admin/body', $data);
    }

    public function edit_grievance_save()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $this->form_validation->set_rules([
                [
                    'field' => 'id',
                    'label' => 'ID',
                    'rules' => 'required'
                ],
                [
                    'field' => 'branch_id',
                    'label' => 'Branch',
                    'rules' => 'required|numeric'
                ],
                [
                    'field' => 'uhid',
                    'label' => 'Patient UHID/Employee ID',
                    'rules' => 'required|trim'
                ],
                [
                    'field' => 'name',
                    'label' => 'Patient/Employee Name',
                    'rules' => 'required|trim|min_length[2]'
                ],
                [
                    'field' => 'concerned_person',
                    'label' => 'Concerned Person',
                    'rules' => 'required|numeric'
                ],
                [
                    'field' => 'concerned_department',
                    'label' => 'Concerned Department',
                    'rules' => 'required'
                ],
                [
                    'field' => 'complaint',
                    'label' => 'Complaint',
                    'rules' => 'required|trim|min_length[10]|max_length[255]'
                ],
                [
                    'field' => 'remarks',
                    'label' => 'Resolution Remarks',
                    'rules' => 'trim|min_length[10]|max_length[255]'
                ]
            ]);


            if ($this->form_validation->run() == FALSE) {

                $firstError = current(
                    array_filter([
                        strip_tags(form_error('branch_id')),
                        strip_tags(form_error('uhid')),
                        strip_tags(form_error('name')),
                        strip_tags(form_error('concerned_person')),
                        strip_tags(form_error('concerned_department')),
                        strip_tags(form_error('complaint')),
                        strip_tags(form_error('remarks'))
                    ])
                );

                _setAlert('error_flash', $firstError, 1);
            }

            $data['branch_id']            = $this->input->post('branch_id') ?: getBranch();
            $data['uhid']                 = trim($this->input->post('uhid'));
            $data['name']                 = trim($this->input->post('name'));
            $data['concerned_person']     = $this->input->post('concerned_person');
            $data['concerned_department'] = trim($this->input->post('concerned_department'));
            $data['complaint']            = trim($this->input->post('complaint'));
            $data['remarks']              = trim($this->input->post('remarks'));

            $ins = $this->My_Model->edit(['id' => $this->input->post('id')], 'grievance_resolution_tat', $data);

            if ($ins > 0) {

                _setAlert('success_flash', 'Data updated successfully.', 0);
                return redirect('admin/kra/grievance');
            } else {

                _setAlert('error_flash', 'Cannot update same data.', 1);
            }
        }

        return redirect('admin/kra/grievance');
    }

    public function grievance_export()
    {
        $branchId = getBranch();
        $user_id = $this->session->userdata('id');
        $request = $this->input->get();

        // no pagination in export
        $request['length'] = -1;
        $request['start']  = 0;

        $records = $this->Kra_Model->grievance_list($branchId, $request, false, $user_id);

        if (empty($records)) {
            _setAlert('error_flash', 'No data found to export.', 1);
        }

        $filename = 'grievance_resolution_TAT_' . time() . '.csv';

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $file = fopen('php://output', 'w');

        $header = [
            '#',
            'Patient/Employee Name',
            'UHID/Employee Id',
            'Added By',
            'Concerned Person',
            'Concerned Department',
            'Complaint',
            'Complaint Date & Time',
            'Remarks',
            'Resolution Date & Time',
            'Grievance Resolution TAT',
            'Status'
        ];

        if ($branchId <= 0) {
            $newValue = 'Branch';
            array_splice($header, 1, 0, $newValue);
        }

        fputcsv($file, $header);

        $departments = [
            'billing'           => 'Billing',
            'insurance'         => 'Insurance',
            'nursing_care'      => 'Nursing Care',
            'therapy_related'   => 'Therapy Related',
            'housekeeping'      => 'Housekeeping',
            'clinical_care'     => 'Clinical Care',
            'staff_behavior'    => 'Staff Behavior',
            'human_resources'   => 'Human Resources',
            'administrative'    => 'Administrative',
            'support_services'  => 'Support Services (Lab, Pharmacy, Diet)',
            'miscellaneous'     => 'Miscellaneous'
        ];

        foreach ($records as $key => $row) {

            $status_text = ($row->status == 1) ? 'Completed' : 'Pending';

            $tat = '';

            if (
                $row->status == 1 &&
                !empty($row->complaint_datetime) &&
                !empty($row->resolution_datetime)
            ) {
                $start = strtotime($row->complaint_datetime);
                $end   = strtotime($row->resolution_datetime);

                $diff = $end - $start;

                $days    = floor($diff / 86400);
                $hours   = floor(($diff % 86400) / 3600);
                $minutes = floor(($diff % 3600) / 60);
                $seconds = $diff % 60;

                $tat = '';

                if ($days > 0) {
                    $tat .= $days . ' Day ';
                }

                if ($hours > 0) {
                    $tat .= $hours . ' Hour ';
                }

                if ($minutes > 0) {
                    $tat .= $minutes . ' Min';
                }

                if (empty(trim($tat))) {
                    $tat = $seconds . ' Sec';
                }

                $tat = trim($tat);
            }

            $added_by = $row->added_by;
            if (in_array($row->added_by_id, [509, 111, 1094])) {
                $added_by = 'Super Admin';
            }

            $d = [
                $key + 1,
                $row->name,
                $row->uhid,
                $added_by,
                $row->concerned_person,
                $departments[$row->concerned_department] ?? 'UNKNOWN',
                $row->complaint,
                date("d-m-Y h:i:s", strtotime($row->complaint_datetime)),
                $row->remarks,
                !empty($row->resolution_datetime) ? date("d-m-Y h:i:s", strtotime($row->resolution_datetime)) : '',
                $tat,
                $status_text,
            ];

            if ($branchId <= 0) {
                $newValue = $row->branch_name ?: 'Admin';
                array_splice($d, 1, 0, $newValue);
            }

            fputcsv($file, $d);
        }

        fclose($file);
        exit;
    }

    public function get_branch_users()
    {
        $branchId = $this->input->post('branch_id');

        $data = $this->My_Model->fetchAll('users', ['branch_id' => $branchId, 'status' => 'active'], 'id, name', ['id', 'DESC']);

        echo json_encode([
            'status' => true,
            'data' => $data
        ]);
    }

    public function licenses_noc()
    {
        $data['_view'] = 'admin/kra/licenses_noc';
        $this->load->view('layouts/admin/body', $data);
    }

    public function licenses_noc_listDatatable()
    {
        $branchId = getBranch();
        $user_id = $this->session->userdata('id');
        $startTime = microtime(true);
        $opd = $this->Kra_Model->licenses_noc_list($branchId, $_GET, false);
        $endTime = microtime(true);

        $data = [];
        if ($opd) {
            $statusses = [
                'not_due'   =>    'Not Due',
                'pending'   =>    'Pending',
                'applied'   =>    'Applied',
                'renewed'   =>    'Renewed',
                'rejected'  =>    'Rejected',
            ];
            foreach ($opd as $key => $value) {

                $today = date('Y-m-d');
                $expiry = $value->expiry_date;
                $daysLeft = (strtotime($expiry) - strtotime($today)) / 86400;

                $rowClass = '';
                $extraLabel = '';

                if ($daysLeft < 0) {
                    $rowClass = 'table-danger';   // OVERDUE → RED
                    $extraLabel = ' <span class="badge badge-danger">OVERDUE</span>';
                } elseif ($daysLeft <= 30) {
                    $rowClass = 'table-warning';  // DUE SOON → YELLOW
                    if($daysLeft == 0) {
                        $text = 'DUE TODAY';
                    } else {
                        $text = 'DUE IN ' . (int)$daysLeft . ' DAYS';
                    }
                    $extraLabel = ' <span class="badge badge-warning">' . $text . '</span>';
                }

                $status = $statusses[$value->status] ?? 'UNKNOWN';
                $status_text = '<button type="button" class="btn btn-outline-info mr-0"><i class="ti-info-alt"></i> ' . $status . '</button>  <br>'. $extraLabel;

                $action = '';
                if (in_array($user_id, [509, 111, 1094]) || (_allSession('group_id') == 2)) {
                    $action = "<a class='action-icon' title='Edit' href='" . base_url('admin/kra/license_noc/edit/' . $value->id) . "'><i class='zmdi zmdi-edit'></i></a>";
                } else {
                    $action = "<a class='action-icon' title='View' href='" . base_url('admin/kra/license_noc/view/' . $value->id) . "'><i class='zmdi zmdi-eye'></i></a>";
                }

                $d = [
                    ($_GET['start'] + 1 + $key),
                    $value->type,
                    $value->number,
                    $value->issued_by,
                    $value->expiry_date,
                    $status_text,
                    $action
                ];

                if ($branchId <= 0) {
                    $newValue = $value->branch_name ?: 'Admin';
                    array_splice($d, 1, 0, $newValue);
                }

                // $data[] = $d;
                $row = ['DT_RowClass' => $rowClass];

                foreach ($d as $k => $v) {
                    $row[$k] = $v;
                }

                $data[] = $row;
            }
        }

        $totalRecord = $this->Kra_Model->licenses_noc_list($branchId, $_GET, true);

        $json_data = [
            "draw"            => intval($_GET['draw']),
            "recordsTotal"    => $totalRecord,
            "recordsFiltered" => $totalRecord,
            "data"            => $data,
            "timeTaken"       => $endTime - $startTime
        ];
        echo json_encode($json_data);
    }

    public function add_licenses_noc()
    {
        $data['type'] = 'add';
        $branchId = getBranch();

        $data['branch'] = [];
        if ($branchId <= 0) {
            $data['branch'] = $this->My_Model->fetchAll('branch', ['branch_status' => 'active'], 'id, name', ['id', 'DESC']);
        }

        $data['l_types'] = $this->My_Model->fetchAll('license_noc_types', ['status' => 1], 'id, title');

        $data['_view'] = 'admin/kra/add_licenses_noc';
        $this->load->view('layouts/admin/body', $data);
    }

    public function licenses_noc_save()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $this->form_validation->set_rules([
                [
                    'field' => 'type',
                    'label' => 'License Type',
                    'rules' => 'required|numeric'
                ],
                [
                    'field' => 'number',
                    'label' => 'License Number',
                    'rules' => 'required|trim'
                ],
                [
                    'field' => 'issued_by',
                    'label' => 'Issued Authority',
                    'rules' => 'required|trim'
                ],
                [
                    'field' => 'issued_date',
                    'label' => 'Issued Date',
                    'rules' => 'required'
                ],
                [
                    'field' => 'expiry_date',
                    'label' => 'Expiry Date',
                    'rules' => 'required'
                ]
            ]);

            if ($this->form_validation->run() == FALSE) {

                $firstError = current(
                    array_filter([
                        strip_tags(form_error('type')),
                        strip_tags(form_error('number')),
                        strip_tags(form_error('issued_by')),
                        strip_tags(form_error('issued_date')),
                        strip_tags(form_error('expiry_date')),
                    ])
                );

                _setAlert('error_flash', $firstError, 1);
            }

            $id = $this->input->post('id');
            if ($id <= 0) {
                $check  = $this->My_Model->fetchOne('license_noc_renewals', ['number' => $this->input->post('number')], 'id');
                if (!empty($check)) {
                    _setAlert('error_flash', 'License number already exists.', 1);
                }
            }

            $data['branch_id']        = $this->input->post('branch_id') ?: getBranch();
            $data['type']             = $this->input->post('type');
            $data['number']           = $this->input->post('number');
            $data['issued_by']        = trim($this->input->post('issued_by'));
            $data['issued_date']      = date('Y-m-d', strtotime($this->input->post('issued_date')));
            $data['expiry_date']      = date('Y-m-d', strtotime($this->input->post('expiry_date')));
            $data['status']           = $this->input->post('status');
            $data['remarks']          = trim($this->input->post('remarks'));

            if ($id > 0) {
                $this->My_Model->edit(['id' => $id], 'license_noc_renewals', $data);
                $ins = true;
            } else {
                $data['added_by'] = $this->session->userdata('id');
                $ins = $this->My_Model->add('license_noc_renewals', $data);
            }

            if ($ins > 0) {

                _setAlert('success_flash', 'Data saved successfully.', 0);
                return redirect('admin/kra/licenses_noc');
            } else {

                _setAlert('error_flash', 'Something wrong try again.', 1);
            }
        }

        return redirect('admin/kra/licenses_noc');
    }

    public function license_noc($type = '', $id = -1)
    {
        if ($id <= 0 || !is_numeric($id) || empty($type) || !in_array($type, ['view', 'edit'])) {
            return redirect('admin/kra/licenses_noc');
        }

        $data['data'] = $this->Kra_Model->licenses_noc_view($id);

        if (empty($data['data'])) {
            return redirect('admin/kra/licenses_noc');
        }

        $data['type'] = $type;
        $data['branch'] = $this->My_Model->fetchAll('branch', ['branch_status' => 'active'], 'id, name', ['id', 'DESC']);

        if ($type == 'edit') {
            $data['l_types'] = $this->My_Model->fetchAll('license_noc_types', ['status' => 1], 'id, title');
        } else {
            $data['data']->type = $this->My_Model->fetchOne('license_noc_types', ['id' => $data['data']->type], 'title')->title;
        }

        $data['_view'] = 'admin/kra/add_licenses_noc';
        $this->load->view('layouts/admin/body', $data);
    }

    public function licenses_noc_export()
    {
        $branchId = getBranch();
        $request = $this->input->get();

        // no pagination in export
        $request['length'] = -1;
        $request['start']  = 0;

        $records = $this->Kra_Model->licenses_noc_list($branchId, $_GET, false);

        if (empty($records)) {
            _setAlert('error_flash', 'No data found to export.', 1);
        }

        $filename = 'licenses_noc_' . time() . '.csv';

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $file = fopen('php://output', 'w');

        $header = [
            '#',
            'License Type',
            'License Number',
            'Issued Authority',
            'Expiry Date',
            'Due',
            'Status ',
            'Remarks'
        ];

        if ($branchId <= 0) {
            $newValue = 'Branch';
            array_splice($header, 1, 0, $newValue);
        }

        fputcsv($file, $header);

        $statusses = [
            'not_due'   =>    'Not Due',
            'pending'   =>    'Pending',
            'applied'   =>    'Applied',
            'renewed'   =>    'Renewed',
            'rejected'  =>    'Rejected',
        ];

        foreach ($records as $key => $row) {

            $today = date('Y-m-d');
            $daysLeft = (int)((strtotime($row->expiry_date) - strtotime($today)) / 86400);

            $dueText = '--';

            if ($daysLeft < 0) {
                $dueText = 'OVERDUE';
            } elseif ($daysLeft <= 30) {
                if ($daysLeft == 0) {
                    $dueText = 'DUE TODAY';
                } else {
                    $dueText = 'DUE IN ' . $daysLeft . ' DAYS';
                }
            }

            $d = [
                $key + 1,
                $row->type,
                $row->number,
                $row->issued_by,
                $row->expiry_date,
                $dueText,
                $statusses[$row->status] ?? 'UNKNOWN',
                $row->remarks,
            ];

            if ($branchId <= 0) {
                $newValue = $row->branch_name ?: 'Admin';
                array_splice($d, 1, 0, $newValue);
            }

            fputcsv($file, $d);
        }

        fclose($file);
        exit;
    }

    public function licenses_noc_types()
    {
        $data['_view'] = 'admin/kra/licenses_noc_types';
        $this->load->view('layouts/admin/body', $data);
    }

    public function licenses_noc_types_listDatatable()
    {
        $startTime = microtime(true);
        $opd = $this->Kra_Model->licenses_noc_types_list($_GET, false);
        $endTime = microtime(true);

        $data = [];
        if ($opd) {
            foreach ($opd as $key => $value) {

                if ($value->status == 1) {
                    $status_text = '<button type="button" class="btn btn-outline-success mr-0"><i class="ti-check"></i> Active</button>  ';
                } else {
                    $status_text = '<button type="button" class="btn btn-outline-danger mr-0"><i class="ti-close"></i> Inactive</button>  ';
                }

                $action = "<a class='action-icon' title='Edit' href='" . base_url('admin/kra/edit_licenses_noc_types/' . $value->id) . "'><i class='zmdi zmdi-edit'></i></a>";

                $d = [
                    ($_GET['start'] + 1 + $key),
                    $value->title,
                    $status_text,
                    $action
                ];

                $data[] = $d;
            }
        }

        $totalRecord = $this->Kra_Model->licenses_noc_types_list($_GET, true);

        $json_data = [
            "draw"            => intval($_GET['draw']),
            "recordsTotal"    => $totalRecord,
            "recordsFiltered" => $totalRecord,
            "data"            => $data,
            "timeTaken"       => $endTime - $startTime
        ];
        echo json_encode($json_data);
    }

    public function add_licenses_noc_types()
    {
        $data['type'] = 'add';
        $data['_view'] = 'admin/kra/add_licenses_noc_types';
        $this->load->view('layouts/admin/body', $data);
    }

    public function edit_licenses_noc_types($id = -1)
    {
        if ($id <= 0 || !is_numeric($id)) {
            return redirect('admin/kra/licenses_noc_types');
        }

        $data['type'] = 'edit';
        $data['data'] = $this->My_Model->fetchOne('license_noc_types', ['id' => $id], 'id, title, status');

        $data['_view'] = 'admin/kra/add_licenses_noc_types';
        $this->load->view('layouts/admin/body', $data);
    }

    public function licenses_noc_types_save()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $this->form_validation->set_rules([
                [
                    'field' => 'title',
                    'label' => 'Title',
                    'rules' => 'required|trim'
                ]
            ]);

            if ($this->form_validation->run() == FALSE) {

                $firstError = current(
                    array_filter([
                        strip_tags(form_error('title'))
                    ])
                );

                _setAlert('error_flash', $firstError, 1);
            }

            $id = $this->input->post('id');
            if ($id <= 0) {
                $check  = $this->My_Model->fetchOne('license_noc_types', ['title' => trim($this->input->post('title'))], 'id');
                if (!empty($check)) {
                    _setAlert('error_flash', 'Title already exists.', 1);
                }
            }

            $data['title']  = trim($this->input->post('title'));
            $data['status'] = $this->input->post('status');
            
            if ($id > 0) {
                $this->My_Model->edit(['id' => $id], 'license_noc_types', $data);
                $ins = true;
            } else {
                $ins = $this->My_Model->add('license_noc_types', $data);
            }

            if ($ins > 0) {

                _setAlert('success_flash', 'Data saved successfully.', 0);
                return redirect('admin/kra/licenses_noc_types');
            } else {

                _setAlert('error_flash', 'Something wrong try again.', 1);
            }
        }

        return redirect('admin/kra/licenses_noc_types');
    }
}
