<?php

class Icicipos extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(['ICICI_pos_model']);
        $this->load->database();
        $this->load->library(['form_validation', 'session']);
        $this->load->helper(['url', 'date', 'form']);

        if (! $this->session->userdata('validated')) {
            redirect('admin/login/index');
        }
    }

    public function index()
    {
        $data['data']  = $this->ICICI_pos_model->getMachines();
        $data['_view'] = 'admin/icici_pos/index';
        $this->load->view('layouts/admin/body', $data);
    }

    public function machine_users()
    {
        $data['machine_id'] = $this->input->get('id');
        $data['users'] = $this->ICICI_pos_model->getMachineUsers($data['machine_id']);
        // pre($data);exit;
        $this->load->view('admin/icici_pos/machine_users', $data);
    }

    public function update_machine_user_status()
    {
        $userId = $this->input->post('user_id');
        $status = $this->input->post('status');
        $machineId = $this->input->post('machine_id');

        if ($userId && $machineId) {
            $this->ICICI_pos_model->updateMachineUserStatus($machineId, $userId, $status);
            echo json_encode(['success' => true]);
            exit;
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
            exit;
        }
    }

    public function add()
    {
        $data['type']      = 'add';
        $data['_view']     = 'admin/icici_pos/add';

        $this->load->view('layouts/admin/body', $data);
    }

    public function edit($id = -1)
    {
        if ($id <= 0) {
            return redirect('admin/icicipos');
        }

        $data['data'] = $this->ICICI_pos_model->getMachineById($id);
        if (empty($data['data'])) {
            return redirect('admin/icicipos');
        }

        $data['type']      = 'edit';
        $data['_view']     = 'admin/icici_pos/add';

        $this->load->view('layouts/admin/body', $data);
    }

    public function save()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->form_validation->set_rules([
                [
                    'field' => 'branch_id',
                    'label' => 'Branch',
                    'rules' => 'required|numeric'
                ],
                [
                    'field' => 'group_id',
                    'label' => 'Group',
                    'rules' => 'required|numeric'
                ],
                [
                    'field' => 'm_id',
                    'label' => 'Machine Mid',
                    'rules' => 'required|min_length[5]|max_length[30]'
                ],
                [
                    'field' => 't_id',
                    'label' => 'Machine Tid',
                    'rules' => 'required|min_length[5]|max_length[30]'
                ],
                [
                    'field' => 'deviceId',
                    'label' => 'Device ID',
                    'rules' => 'required|min_length[5]|max_length[30]'
                ],
            ]);

            /*
			    form validation fail
			*/
            if ($this->form_validation->run() == FALSE) {
                $data['_view'] = 'admin/icici_pos/add';
                $data['validation_errors'] = validation_errors();
                $this->load->view('layouts/admin/body', $data);
            }

            $id = $this->input->post('id');
            if ($id > 0) {
                $this->ICICI_pos_model->updateMachine($id, $this->input->post());
            } else {
                $check = $this->ICICI_pos_model->checkMachineExists($this->input->post());
                if ($check) {
                    _setAlert('error_flash', 'Machine already exists.', 1);
                }
                $this->ICICI_pos_model->addMachine($this->input->post());
            }

            _setAlert('success_flash', 'Data updated successfully.');
            return redirect('admin/icicipos');
        }

        return redirect('admin/icicipos');
    }

    public function clear_cache()
    {
        $this->ICICI_pos_model->delete_cache_icici('icici_ec_private_key_pem.pem');
        $this->ICICI_pos_model->delete_cache_icici('icici_token.cache');

        echo json_encode([
            'success' => true,
            'message' => 'ICICI cache cleared successfully.'
        ]);
    }

    public function test($mid, $tid)
    {
        $data = $this->ICICI_pos_model->pushTxnV2WithToken($mid, $tid, "1", 0001);

        // $data = $this->ICICI_pos_model->generateToken();
        // $data = $this->ICICI_pos_model->pushTxnV2("EP000565", "1", 0001);

        pre($data);
    }

    public function check($mid, $tid, $id, $bill) {
        $data = $this->ICICI_pos_model->getTxnStatusV2($mid, $tid, $id, $bill);

        pre($data);
    }
}
