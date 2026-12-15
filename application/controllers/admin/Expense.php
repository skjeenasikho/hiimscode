<?php

/**
 * Author: Amirul Momenin
 * Desc:Expense Controller
 *
 */
class Expense extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url'));
		$this->load->database();
		$this->load->model('Expense_model');
		$this->load->model('Expense_category_model');
		$this->load->model('Logs_model');
		if (! $this->session->userdata('validated')) {
			redirect('admin/login/index');
		}
	}

	/**
	 * Index Page for this controller.
	 *@param $start - Starting of expense table's index to get query
	 *
	 */
	function index()
	{
		$data['_view'] = 'admin/expense/index';
		$this->load->view('layouts/admin/body', $data);
	}

	function expense_list()
	{
        $branchId = getBranch();
        $startTime = microtime(true);
        // $opd = $this->Kra_Model->get_daily_cash_list($branchId, $_GET);
        $opd = $this->Expense_model->get_expense_list($branchId, $_GET);
        $endTime = microtime(true);

        $loginUserID = _allSession('id');

        $data = [];
        if ($opd) {
            foreach ($opd as $key => $value) { 

                $action = "<a class='action-icon' title='View' href='" . site_url('admin/expense/details/' . $value['id']) . "'><i class='zmdi zmdi-eye'></i></a>";

                if (in_array($loginUserID, [509, 111, 1094])) {
                    $action .= "<a class='action-icon ml-1' title='Edit' href='" . base_url('admin/expense/save/' . $value['id']) . "'><i class='zmdi zmdi-edit'></i></a>";
                }

                $added_by = $value['added_by'];
				if (in_array($value['added_by_id'], [509, 111, 1094])) {
                    $added_by = 'Super Admin';
                }

                $d = [
                    ($_GET['start'] + 1 + $key),
                    $value['title'],
                    $value['category'],
                    $value['amount'],
                    date("d-m-Y", strtotime($value['bill_date'])),
                    $value['remark'] ?: 'N/A',
                    $added_by,
                    $action
                ];

                if ($branchId <= 0) {
                    $newValue = $value['branch_name'] ?: 'Admin';
                    array_splice($d, 1, 0, $newValue);
                }

                $data[] = $d;
            }
        }

        $totalRecord = $this->Expense_model->get_expense_list($branchId, $_GET, true);

        $json_data = [
            "draw"            => intval($_GET['draw']),
            "recordsTotal"    => $totalRecord,
            "recordsFiltered" => $totalRecord,
            "data"            => $data,
            "timeTaken"       => $endTime - $startTime
        ];
        echo json_encode($json_data);
    }

	/**
	 * Save expense
	 *@param $id - primary key to update
	 *
	 */
	public function save($id = -1)
	{
		$data['id'] = $id;

		// ============================================================
		// EDIT
		// ============================================================
		if ($id > 0) {

			$data['expense'] = $this->Expense_model->get_expense($id);

			if (!$this->input->post()) {
				$data['_view'] = 'admin/expense/form';
				return $this->load->view('layouts/admin/body', $data);
			}

			$expense = $this->input->post('expense');

			$params = [
				'branch_id' => html_escape(
					$this->input->post('branch_id') ?: getBranch()
				),
				'title' => html_escape($expense[0]['title'] ?? ''),
				'category' => html_escape($expense[0]['category'] ?? ''),
				'amount' => html_escape($expense[0]['amount'] ?? 0),
				'bill_date' => html_escape($expense[0]['bill_date'] ?? ''),
				'remark' => html_escape($expense[0]['remark'] ?? ''),
			];

			$this->Expense_model->update_expense($id, $params);

			// ------------------------------------------------------------
			// Upload document during edit
			// ------------------------------------------------------------
			if (
				isset($_FILES['expense']['name'][0]['document']) &&
				!empty($_FILES['expense']['name'][0]['document'])
			) {
				$document = $this->upload_expense_document(0);

				if ($document) {
					$this->Expense_model->add_expense_document([
						'expense_id' => $id,
						'file_name'  => $document['file_name'],
						'file_path'  => $document['file_path'],
						'file_type'  => $document['file_type'],
						'file_size'  => $document['file_size'],
						'is_aws'     => $document['is_aws'],
						'added_by'   => $this->session->userdata('id'),
					]);
				}
			}

			_setAlert('success_flash', 'Data updated successfully');

			return redirect('admin/expense/index');
		}


		// ============================================================
		// ADD FORM
		// ============================================================
		if (!$this->input->post()) {

			$data['_view'] = 'admin/expense/form';

			return $this->load->view('layouts/admin/body', $data);
		}


		// ============================================================
		// ADD EXPENSES
		// ============================================================

		$expenses = $this->input->post('expense');

		if (empty($expenses) || !is_array($expenses)) {
			_setAlert('error_flash', 'Please add at least one expense.');
			return redirect('admin/expense/save');
		}

		$branchId = $this->input->post('branch_id') ?: getBranch();
		$branchId = html_escape($branchId);

		$addedBy = $this->session->userdata('id');

		// ============================================================
		// DATABASE TRANSACTION
		// ============================================================

		$this->db->trans_start();

		foreach ($expenses as $index => $expense) {

			$params = [
				'branch_id' => $branchId,
				'title'     => html_escape($expense['title'] ?? ''),
				'category'  => html_escape($expense['category'] ?? ''),
				'amount'    => html_escape($expense['amount'] ?? 0),
				'bill_date' => html_escape($expense['bill_date'] ?? ''),
				'remark'    => html_escape($expense['remark'] ?? ''),
				'added_by'  => $addedBy,
			];

			// --------------------------------------------------------
			// Save expense
			// --------------------------------------------------------

			$expenseId = $this->Expense_model->add_expense($params);

			if (!$expenseId) {
				continue;
			}

			// --------------------------------------------------------
			// Upload document for this expense
			//
			// expense[0] -> document[0]
			// expense[1] -> document[1]
			// --------------------------------------------------------

			if (
				isset($_FILES['expense']['name'][$index]['document']) &&
				!empty($_FILES['expense']['name'][$index]['document'])
			) {

				$document = $this->upload_expense_document($index);

				if ($document) {

					$this->Expense_model->add_expense_document([
						'expense_id' => $expenseId,
						'file_name'  => $document['file_name'],
						'file_path'  => $document['file_path'],
						'file_type'  => $document['file_type'],
						'file_size'  => $document['file_size'],
						'is_aws'     => $document['is_aws'],
						'added_by'   => $addedBy,
					]);
				}
			}
		}

		$this->db->trans_complete();

		// ============================================================
		// RESULT
		// ============================================================

		if ($this->db->trans_status() === false) {

			_setAlert('error_flash', 'Unable to save expense.');

			return redirect('admin/expense/save');
		}

		_setAlert('success_flash', 'Data saved successfully');

		return redirect('admin/expense/index');
	}

	private function upload_expense_document($index)
	{
		if (
			!isset($_FILES['expense']['name'][$index]['document']) ||
			empty($_FILES['expense']['name'][$index]['document'])
		) {
			return false;
		}

		$file = [
			'name'     => $_FILES['expense']['name'][$index]['document'],
			'type'     => $_FILES['expense']['type'][$index]['document'],
			'tmp_name' => $_FILES['expense']['tmp_name'][$index]['document'],
			'error'    => $_FILES['expense']['error'][$index]['document'],
			'size'     => $_FILES['expense']['size'][$index]['document'],
		];

		if ($file['error'] !== UPLOAD_ERR_OK) {
			return false;
		}

		// ============================================================
		// S3 UPLOAD
		// ============================================================

		$this->load->library('S3buckets');

		$awsFolder      = 'hiims/expense/';
		$uploadedFilePath = $file['tmp_name'];
		$fileName       = $file['name'];

		if(defined('DEV')) {
			$response = (object) ["success" => 0];
        } else {
			$response = $this->s3buckets->uploadS3Buckets(
				$uploadedFilePath,
				$fileName,
				$awsFolder
			);
		}

		if ($response->success == 1) {

			return [
				'file_name' => $response->data->fileName,
				'file_path' => $awsFolder . $response->data->fileName,
				'file_type' => $file['type'],
				'file_size' => $file['size'],
				'is_aws'    => 'yes',
			];
		}


		// ============================================================
		// LOCAL UPLOAD FALLBACK
		// ============================================================

		$uploadPath = FCPATH . 'public/uploads/expense/';

		// Create directory if it doesn't exist
		if (!is_dir($uploadPath)) {
			mkdir($uploadPath, 0755, true);
		}

		$config['upload_path']   = $uploadPath;
		$config['allowed_types'] = 'jpg|jpeg|png|gif|pdf|webp';
		$config['max_size']      = 10240; // 10MB
		$config['file_name']     = time() . '_' . uniqid();

		$this->load->library('upload', $config);

		// CI Upload library expects the file in $_FILES
		$_FILES['expense_document'] = $file;

		if (!$this->upload->do_upload('expense_document')) {

			log_message(
				'error',
				'Expense document upload failed: ' .
				$this->upload->display_errors('', '')
			);

			return false;
		}

		$uploadData = $this->upload->data();

		return [
			'file_name' => $uploadData['file_name'],
			'file_path' => 'public/uploads/expense/' . $uploadData['file_name'],
			'file_type' => $uploadData['file_type'],
			'file_size' => $uploadData['file_size'],
			'is_aws'    => 'no',
		];
	}

	/**
	 * Details expense
	 * @param $id - primary key to get record
	 *
	 */
	function details($id)
	{
		$data['expense'] = $this->Expense_model->get_expense($id);
		$data['id'] = $id;
		$data['_view'] = 'admin/expense/details';
		$this->load->view('layouts/admin/body', $data);
	}

	/**
	 * Deleting expense
	 * @param $id - primary key to delete record
	 *
	 */
	function remove($id)
	{
		$expense = $this->Expense_model->get_expense($id);

		// check if the expense exists before trying to delete it
		if (isset($expense['id'])) {
			$this->Expense_model->delete_expense($id);
			redirect('admin/expense/index');
		} else
			show_error('The expense you are trying to delete does not exist.');
	}
}
//End of Expense controller