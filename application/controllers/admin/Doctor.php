<?php

/**
 * Author: Sandeep Kumar
 * Desc:Doctor Controller
 *
 */
class Doctor extends CI_Controller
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
		$this->load->model('Doctor_model');
		$this->load->model('Branch_model');
		$this->load->model('Logs_model');
		if (! $this->session->userdata('validated')) {
			redirect('admin/login/index');
		}
		$userGroupID = $this->session->userdata('group_id');
		$group = array(1, 2, 8, 32, VIEWGROUP);
		if (!in_array($userGroupID, $group)) {
			$this->session->set_flashdata('warning', 'No Permission to access this page');
			redirect('homecontroller/');
		}
	}

	/**
	 * Index Page for this controller.
	 *@param $start - Starting of doctor table's index to get query
	 *
	 */
	function index()
	{
		$branch_id = $this->uri->segment(4);
		$data['doctor'] = $this->Doctor_model->get_limit_doctor($branch_id);
		$data['_view'] = 'admin/doctor/index';
		$this->load->view('layouts/admin/body', $data);
	}

	/**
	 * Save doctor
	 *@param $id - primary key to update
	 *
	 */
	function save($id = -1)
	{
		$img_url = "";

		$doctorType = html_escape($this->input->post('doctor_type'));
		if ($doctorType == "manager") {
			$managerID = 0;
		} else if ($doctorType == "team") {
			$getManagerID = html_escape($this->input->post('set_manager_team'));
			$managerID = $getManagerID;
		} else {
			$managerID = NULL;
		}

		$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'img_url' => $img_url,
			'emp_id' => trim(html_escape(trim($this->input->post('emp_id')))),
			'name' => html_escape(trim($this->input->post('name'))),
			'email' => trim(html_escape(trim($this->input->post('email')))),
			'address' => html_escape($this->input->post('address')),
			'city' => html_escape($this->input->post('city')),
			'phone' => trim(html_escape(trim($this->input->post('phone')))),
			'alt_phone' => html_escape($this->input->post('alt_phone')),
			'department' => html_escape($this->input->post('department')),
			'opd_fee' => html_escape(trim($this->input->post('opd_fee'))),
			'login_type' => html_escape($this->input->post('login_type')),
			'experience' => html_escape($this->input->post('experience')),
			'manager_id' => $managerID,
			'bank_name' => html_escape(trim($this->input->post('bank_name'))),
			'account_number' => html_escape(trim($this->input->post('account_number'))),
			'ifsc_code' => html_escape(trim($this->input->post('ifsc_code'))),
			'nabh' => html_escape($this->input->post('nabh')),
		);

		if (isset($_POST) && count($_POST) > 0) {
			if (!empty($attachment)) {
				$params['attachment'] = serialize($attachment);
			}

			if (strlen($_FILES['img_url']['name']) > 0 && $_FILES['img_url']['size'] > 0) {
				$image = time() . '-doc-' . $_FILES["img_url"]['name'];
				$config['upload_path']          = "./public/uploads/images/doctor";
				$config['allowed_types']        = "gif|jpg|jpeg|png";
				$config['max_size']             = 1000;
				$config['max_width']            = 2000;
				$config['max_height']           = 1600;
				$config['file_name'] = $image;
				$this->load->library('upload', $config);
				if (!$this->upload->do_upload('img_url')) {
					$error = array('error' => $this->upload->display_errors());
					$this->session->set_flashdata('error', $error['error']);
					redirect('admin/doctor/save');
				} else {
					$upload_data = $this->upload->data();
					$report_image = "uploads/images/doctor/" . $upload_data['file_name'];
					$params['img_url'] = $report_image;
				}
			} else {
				unset($params['img_url']);
			}
		}



		$data['id'] = $id;
		$password = html_escape($this->input->post('password'));
		//update
		if (isset($id) && $id > 0) {
			$data['doctor'] = $this->Doctor_model->get_doctor($id);
			if (isset($_POST) && count($_POST) > 0) {
				$doctorExist = $this->db->get_where('doctor', array('email' => $params['email'], 'id !=' => $id))->row();
				if (empty($doctorExist)) {
					$params['status'] = html_escape($this->input->post('status'));
					if (!empty($password)) {
						$params['password'] = md5($password);
					}


					if (!empty($_FILES['attachment']['name']) && count(array_filter($_FILES['attachment']['name'])) > 0) {
						$attachment = unserialize($data['doctor']['attachment']);

						$fileCount = count($_FILES['attachment']['name']);
						for ($i = 0; $i < $fileCount; $i++) {
							$_FILES['file']['name']     = time() . '-doc' . $i . '-' . $_FILES['attachment']['name'][$i];
							$_FILES['file']['type']     = $_FILES['attachment']['type'][$i];
							$_FILES['file']['tmp_name'] = $_FILES['attachment']['tmp_name'][$i];
							$_FILES['file']['error']     = $_FILES['attachment']['error'][$i];
							$_FILES['file']['size']     = $_FILES['attachment']['size'][$i];

							$config['upload_path']          = "./public/uploads/images/doctor";
							$config['allowed_types']        = "jpg|jpeg|png|pdf";
							$config['max_size']             = 4056;

							$this->load->library('upload', $config);
							if (!$this->upload->do_upload('file')) {
								$error = array('error' => $this->upload->display_errors());
								$this->session->set_flashdata('error', $error['error']);
							} else {
								$upload_data = $this->upload->data();
								$report_image = "uploads/images/doctor/" . $upload_data['file_name'];
								$attachment[] = $report_image;
							}
						}
					}


					if (!empty($attachment)) {
						$params['attachment'] = serialize($attachment);
					}

					$queli = html_escape($this->input->post('qualification'));
					$colg = html_escape($this->input->post('college'));
					$comyear = html_escape($this->input->post('completion_years'));
					$eduArray1 = array();
					foreach ($queli as $key => $value) {
						if (!empty($value)) {
							$value1 = $colg[$key];
							$value2 = $comyear[$key];
							$education = array('value1' => $value, 'value2' => $value1, 'value3' => $value2);
							$eduArray[] = array_merge($eduArray1, $education);
						}
					}
					$params['education'] = serialize($eduArray);

					$special = html_escape($this->input->post('specialization'));
					$speArray1 = array();
					foreach ($special as $key => $value) {
						if (!empty($value)) {
							$specialize = array('value1' => $value);
							$speArray[] = array_merge($speArray1, $specialize);
						}
					}
					$params['specialization'] = serialize($speArray);


					$crnumber = html_escape($this->input->post('council_registeration_number'));
					$cname = html_escape($this->input->post('council_name'));
					$regyear = html_escape($this->input->post('registration_years'));
					$regArray1 = array();
					foreach ($crnumber as $key => $value) {
						if (!empty($value)) {
							$value1 = $cname[$key];
							$value2 = $regyear[$key];
							$registeration = array('value1' => $value, 'value2' => $value1, 'value3' => $value2);
							$regArray[] = array_merge($regArray1, $registeration);
						}
					}
					$params['registeration'] = serialize($regArray);

					$this->Doctor_model->update_doctor($id, $params);

					//user logs
					$todayDate = date('Y-m-d h:i:s');
					$oldUserData = json_encode($data['doctor']);
					$newUserData = json_encode($params);
					$notes = "Admin<b> {{ADMIN_USER_NAME}} </b>has been updated doctor data:-{$oldUserData} and replace with:- {$newUserData} on Date:- {$todayDate}";
					$logData = array('log_title' => 'doctor update', 'description' => $notes);
					$this->Logs_model->write_user_logs($logData);

					$this->session->set_flashdata('success', 'successfully updated');
					redirect('admin/doctor/index');
				} else {
					$this->session->set_flashdata('error', 'User Email already exist');
					redirect('admin/doctor/index');
				}
			} else {
				$data['_view'] = 'admin/doctor/edit';
				$this->load->view('layouts/admin/body', $data);
			}
		} //save
		else {
			if (isset($_POST) && count($_POST) > 0) {

				if (!empty($_FILES['attachment']['name']) && count(array_filter($_FILES['attachment']['name'])) > 0) {

					$fileCount = count($_FILES['attachment']['name']);
					for ($i = 0; $i < $fileCount; $i++) {
						$_FILES['file']['name']     = time() . '-doc' . $i . '-' . $_FILES['attachment']['name'][$i];
						$_FILES['file']['type']     = $_FILES['attachment']['type'][$i];
						$_FILES['file']['tmp_name'] = $_FILES['attachment']['tmp_name'][$i];
						$_FILES['file']['error']     = $_FILES['attachment']['error'][$i];
						$_FILES['file']['size']     = $_FILES['attachment']['size'][$i];

						$config['upload_path']          = "./public/uploads/images/doctor";
						$config['allowed_types']        = "jpg|jpeg|png|pdf";
						$config['max_size']             = 4056;

						$this->load->library('upload', $config);
						if (!$this->upload->do_upload('file')) {
							$error = array('error' => $this->upload->display_errors());
							$this->session->set_flashdata('error', $error['error']);
							//redirect('admin/registration/index/');
						} else {
							$upload_data = $this->upload->data();
							$report_image = "uploads/images/doctor/" . $upload_data['file_name'];
							$attachment[] = $report_image;
						}
					}
				}

				if (!empty($attachment)) {
					$params['attachment'] = serialize($attachment);
				}

				//    die;

				$result = $this->db->get_where('doctor', array('email' => $params['email']))->num_rows();
				$employee_id = $this->db->get_where('doctor', array('emp_id' => $params['emp_id']))->num_rows();
				if ($result == 0) {
					if ($employee_id == 0) {
						if (!empty($password)) {
							$params['password'] = md5($password);
						}
						$queli = html_escape($this->input->post('qualification'));
						$colg = html_escape($this->input->post('college'));
						$comyear = html_escape($this->input->post('completion_years'));
						$eduArray1 = array();
						foreach ($queli as $key => $value) {
							$value1 = $colg[$key];
							$value2 = $comyear[$key];
							$education = array('value1' => $value, 'value2' => $value1, 'value3' => $value2);
							if ($education) {
								$eduArray[] = array_merge($eduArray1, $education);
								//$this->Doctor_model->add_doctor_info($education);
							}
						}
						$params['education'] = serialize($eduArray);

						$special = html_escape($this->input->post('specialization'));
						$speArray1 = array();
						foreach ($special as $key => $value) {
							$specialize = array('value1' => $value);
							// print_r($specialize);
							// die;
							if ($specialize) {
								$speArray[] = array_merge($speArray1, $specialize);
							}
						}
						$params['specialization'] = serialize($speArray);

						$crnumber = html_escape($this->input->post('council_registeration_number'));
						$cname = html_escape($this->input->post('council_name'));
						$regyear = html_escape($this->input->post('completion_years'));
						$regArray1 = array();
						foreach ($crnumber as $key => $value) {
							$value1 = $cname[$key];
							$value2 = $regyear[$key];
							$registeration = array('value1' => $value, 'value2' => $value1, 'value3' => $value2);
							// print_r($registeration);
							// die;
							if ($registeration) {
								$regArray[] = array_merge($regArray1, $registeration);
							}
						}
						$params['registeration'] = serialize($regArray);
						// ...................................................................................
						$doctor_id = $this->Doctor_model->add_doctor($params);
						$todayDate = date('Y-m-d h:i:s');
						$notes = "Admin<b> {{ADMIN_USER_NAME}} </b>has been added new doctor with ID:-{$doctor_id} and User name:- {$params['name']} on Date:- {$todayDate}";
						$logData = array('log_title' => 'New doctor register', 'description' => $notes);
						$this->Logs_model->write_user_logs($logData);
						redirect('admin/doctor/index');
					} else {
						$this->session->set_flashdata('error', 'Employee Id already exist');
						redirect('admin/doctor/save');
					}
				} else {
					$this->session->set_flashdata('error', 'User Email already exist');
					redirect('admin/doctor/save');
				}
			} else {
				$data['doctor'] = $this->Doctor_model->get_doctor(0);
				$data['_view'] = 'admin/doctor/form';
				$this->load->view('layouts/admin/body', $data);
			}
		}
	}

	/**
	 * Details doctor
	 * @param $id - primary key to get record
	 *
	 */
	function details($id)
	{
		$data['doctor'] = $this->Doctor_model->get_doctor($id);
		$data['id'] = $id;
		$data['_view'] = 'admin/doctor/details';
		$this->load->view('layouts/admin/body', $data);
	}

	/**
	 * Deleting doctor
	 * @param $id - primary key to delete record
	 *
	 */
	function remove($id)
	{
		$doctor = $this->Doctor_model->get_doctor($id);

		// check if the doctor exists before trying to delete it
		if (isset($doctor['id'])) {
			$this->Doctor_model->delete_doctor($id);
			redirect('admin/doctor/index');
		} else
			show_error('The doctor you are trying to delete does not exist.');
	}


	/**
	 * Export doctor
	 * @param $export_type - CSV or PDF type
	 */
	function export($export_type = 'CSV')
	{
		if ($export_type == 'CSV') {
			$filename = 'doctor_' . date('Ymd') . '.csv';
			header("Content-Description: File Transfer");
			header("Content-Disposition: attachment; filename=$filename");
			header("Content-Type: text/csv; charset=utf-8");

			$doctorData = $this->db
				->select('doctor.*, branch.name AS branchName, department.name AS departmentName')
				->join('branch', 'branch.id = doctor.branch_id', 'left')
				->join('department', 'department.id = doctor.department', 'left')
				->get('doctor')
				->result();

			$file = fopen('php://output', 'w');
			$header = ["Id", "Branch", "Name", "Emp ID", "Email", "Address", "Phone", "Department", "Status"];
			fputcsv($file, $header);
			foreach ($doctorData as $line) {
				fputcsv($file, [
					$line->id,
					$line->branchName,
					$line->name,
					$line->emp_id,
					$line->email,
					$line->address,
					$line->phone,
					$line->departmentName,
					$line->status
				]);
			}
			fclose($file);
			exit;
		} else if ($export_type == 'Pdf') {

			$this->db->order_by('id', 'desc');
			$doctor = $this->db->get('doctor')->result_array();
			// get the HTML
			ob_start();
			include(APPPATH . 'views/admin/doctor/print_template.php');
			$html = ob_get_clean();
			include(APPPATH . "third_party/mpdf60/mpdf.php");
			$mpdf = new mPDF('', 'A4');
			//$mpdf=new mPDF('c','A4','','',32,25,27,25,16,13);
			//$mpdf->mirrorMargins = true;
			$mpdf->SetDisplayMode('fullpage');
			//==============================================================
			$mpdf->autoScriptToLang = true;
			$mpdf->baseScript = 1;	// Use values in classes/ucdn.php  1 = LATIN
			$mpdf->autoVietnamese = true;
			$mpdf->autoArabic = true;
			$mpdf->autoLangToFont = true;
			$mpdf->setAutoBottomMargin = 'stretch';
			$stylesheet = file_get_contents(APPPATH . "third_party/mpdf60/lang2fonts.css");
			$mpdf->WriteHTML($stylesheet, 1);
			$mpdf->WriteHTML($html);
			//$mpdf->AddPage();
			$mpdf->Output($filePath);
			$mpdf->Output();
			//$mpdf->Output( $filePath,'S');
			exit;
		}
	}

	/**
	 * Password change doctor
	 * @param $id - primary key to delete record
	 *
	 */
	function password($id)
	{
		if (isset($_POST) && count($_POST) > 0) {
			$password = $this->security->xss_clean($this->input->post('password'));
			$confirm_password = $this->security->xss_clean($this->input->post('confirm_password'));
			if ($password == $confirm_password) {
				$params = array('password' => md5($password));
				$this->Doctor_model->update_doctor($id, $params);
				$this->session->set_flashdata('success', 'Password has been updated successfully');
				redirect('admin/doctor/index');
			} else {
				$this->session->set_flashdata('error', 'Error! Password not update! Please try again');
				// redirect('admin/doctor/index');
				redirect($_SERVER['HTTP_REFERER']);
			}
		} else {
			$data['doctor'] = $this->Doctor_model->get_doctor($id);
			$data['id'] = $id;
			$data['_view'] = 'admin/doctor/password';
			$this->load->view('layouts/admin/body', $data);
		}
	}

	/**
	 * Search doctor
	 * @param $start - Starting of doctor table's index to get query
	 */
	function search()
	{
		if ($this->input->post()) {
			$branch_id = $this->input->post('branch_id');
			$_SESSION['branch_id'] = $branch_id;
		} else {
			$key = $_SESSION['key'];
			$branch_id = $_SESSION['branch_id'];
		}

		if (!empty($branch_id)) {
			$this->db->where('branch_id', $branch_id);
		}

		$this->db->order_by('id', 'desc');
		$data['doctor'] = $this->db->get('doctor')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		$data['branch_id'] = $branch_id;
		$data['_view'] = 'admin/doctor/index';
		$this->load->view('layouts/admin/body', $data);
	}

	/**
	 * camp doctor monthly listing
	 *@param $id - primary key to update
	 *
	 */
	public function camp_doctor()
	{
		$data['doctor'] = $this->Doctor_model->get_camp_doctor();
		$data['_view'] = 'admin/doctor/camp_doctor';
		$this->load->view('layouts/admin/body', $data);
	}

	/**
	 * Save campdoctor
	 *@param $id - primary key to update
	 *
	 */
	function camp_doctor_save($id = -1)
	{
		if (isset($id) && $id > 0) {
			$data['camp_detail'] = $this->Doctor_model->get_camp_detail($id);
			if (isset($_POST) && count($_POST) > 0) {
				$params = array(
					'branch_id' => html_escape($this->input->post('branch_id')),
					'doctor_id' => html_escape($this->input->post('doctor_id')),
					'discount_percentage' => html_escape($this->input->post('discount_percentage')),
					'description' => html_escape($this->input->post('description')),
					'disease_reversal_camp' => ($this->input->post('disease_reversal_camp') === 'yes') ? 'true' : 'false',
					'camp_date' => html_escape($this->input->post('camp_date')),
					'camp_address' => html_escape($this->input->post('camp_address')),
					'status' => ($this->input->post('status') === 'true') ? 'true' : 'false',
				);
				$branchData = $this->Branch_model->get_branch($params['branch_id']);
				if ($branchData) {
					$params['branch_name'] = $branchData['name'];
				}
				$doctorData = $this->Doctor_model->get_doctor($params['doctor_id']);
				if ($doctorData) {
					$params['doctor_name'] = $doctorData['name'];
					$params['emp_id'] = $doctorData['emp_id'];
				}
				if ($params) {
					$result = $this->Doctor_model->update_camp_doctor($id, $params);
					$this->session->set_flashdata('success', 'Camp detail updated Successfully');
					redirect('admin/doctor/camp_doctor');
				}
			} else {
				$data['branch'] = $this->Branch_model->get_all_branch();
				$data['doctor'] = $this->Doctor_model->get_active_doctor_list();
				$data['_view'] = 'admin/doctor/camp_doc_form';
				$this->load->view('layouts/admin/body', $data);
			}
		} else {
			if (isset($_POST) && count($_POST) > 0) {
				$params = array(
					'branch_id' => html_escape($this->input->post('branch_id')),
					'doctor_id' => html_escape($this->input->post('doctor_id')),
					'discount_percentage' => html_escape($this->input->post('discount_percentage')),
					'description' => html_escape($this->input->post('description')),
					'disease_reversal_camp' => ($this->input->post('disease_reversal_camp') === 'yes') ? 'true' : 'false',
					'camp_date' => html_escape($this->input->post('camp_date'))
				);
				$branchData = $this->Branch_model->get_branch($params['branch_id']);
				if ($branchData) {
					$params['branch_name'] = $branchData['name'];
				}
				$doctorData = $this->Doctor_model->get_doctor($params['doctor_id']);
				if ($doctorData) {
					$params['doctor_name'] = $doctorData['name'];
					$params['emp_id'] = $doctorData['emp_id'];
				}
				$strCode = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
				$params['discount_code'] = substr(str_shuffle($strCode), 0, 6);
				if ($params) {
					$result = $this->Doctor_model->add_camp_doctor($params);
					$this->session->set_flashdata('success', 'Camp Doctor added Successfully');
					redirect('admin/doctor/camp_doctor');
				}
			} else {
				$data['branch'] = $this->Branch_model->get_all_branch();
				$data['doctor'] = $this->Doctor_model->get_active_doctor_list();
				//print_r($data['branch']);
				$data['_view'] = 'admin/doctor/camp_doc_form';
				$this->load->view('layouts/admin/body', $data);
			}
		}
	}

	public function upload_camp_file()
	{
		if (isset($_POST) && count($_POST) > 0) {
			$path = "./public/uploads/images/";
			require_once APPPATH . "/third_party/PHPExcel.php";
			$config['upload_path'] = $path;
			$config['allowed_types'] = 'xlsx|xls|csv';
			$config['remove_spaces'] = TRUE;
			$this->load->library('upload', $config);
			$this->upload->initialize($config);
			if (!$this->upload->do_upload('camp_file')) {
				$error = array('error' => $this->upload->display_errors());
			} else {
				$data = array('upload_data' => $this->upload->data());
			}
			if (empty($error)) {
				if (!empty($data['upload_data']['file_name'])) {
					$import_xls_file = $data['upload_data']['file_name'];
				} else {
					$import_xls_file = 0;
				}
				$inputFileName = $path . $import_xls_file;
				try {
					$inputFileType = PHPExcel_IOFactory::identify($inputFileName);
					$objReader = PHPExcel_IOFactory::createReader($inputFileType);
					$objPHPExcel = $objReader->load($inputFileName);
					$allDataInSheet = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);
					//print_r($allDataInSheet);
					$strCode = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
					$flag = true;
					foreach ($allDataInSheet as $key => $value) {
						if ($flag) {
							$headArray = $value;
							$flag = false;
							continue;
						}
						if (!empty($value['A']) && !empty($value['D'])) {
							//$inserdata['branch_id'] = trim($value['A']);
							//$inserdata['emp_id'] = trim($value['D']);

							$branchData = $this->Branch_model->get_branch(trim($value['A']));
							if ($branchData) {
								$inserdata['branch_id'] = trim($value['A']);
								$inserdata['branch_name'] = $branchData['name'];
							}
							$doctorData = $this->Doctor_model->get_doctor_by_empid(trim($value['D']));
							if ($doctorData) {
								$inserdata['doctor_id'] = $doctorData['id'];
								$inserdata['doctor_name'] = $doctorData['name'];
								$inserdata['emp_id'] = trim($value['D']);
							}

							$inserdata['discount_percentage'] = trim($value['E']);
							$inserdata['discount_code'] = substr(str_shuffle($strCode), 0, 6);
							$campDate = explode('/', trim($value['F']));
							$campDate = $campDate[2] . '-' . $campDate[1] . '-' . $campDate[0];
							$inserdata['camp_date'] = trim($campDate);
							$result = $this->Doctor_model->add_camp_doctor($inserdata);
							if ($result) {
								unset($inserdata);
							}
						}
					}
					$this->session->set_flashdata('success', 'Camp Detail added successfuly');
					redirect('admin/doctor/camp_doctor');
				} catch (Exception $e) {
					die('Error loading file "' . pathinfo($inputFileName, PATHINFO_BASENAME)
						. '": ' . $e->getMessage());
				}
			} else {
				echo $error['error'];
			}
		} else {
			$this->session->set_flashdata('error', 'No Data Found');
			redirect('admin/doctor/camp_doctor');
		}
	}

	/**
	 * Search doctor
	 * @param $start - Starting of doctor table's index to get query
	 */
	function camp_search()
	{
		if ($this->input->post()) {
			$camp_month = $this->input->post('camp_month');
			if (!empty($camp_month)) {
				$campMonth = explode('-', $camp_month);
				$lastDay = date('Y-m-t', strtotime("$campMonth[0]-$campMonth[1]-01"));
				$this->db->where('camp_date >=', date("$campMonth[0]-$campMonth[1]-01"));
				$this->db->where('camp_date <=', date($lastDay));
			}
			$this->db->order_by('camp_date', 'asc');
			$data['doctor'] = $this->db->get('camp_doctors')->result_array();
			$db_error = $this->db->error();
			if (!empty($db_error['code'])) {
				echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
				exit;
			}

			$data['_view'] = 'admin/doctor/camp_doctor';
			$this->load->view('layouts/admin/body', $data);
		}
	}
	function branch_visiting()
	{
		$loginUserID = $this->session->userdata('id');
		if (isset($_POST) && count($_POST) > 0) {
			$visit_date = html_escape($this->input->post('visit_date'));
			$params = array(
				'doctor_id' => html_escape($this->input->post('doctor_id')),
				'branch_id' => html_escape($this->input->post('branch_id')),
				'visit_branch_id' => html_escape($this->input->post('visiting_branch_id')),
				'added_by' =>  $loginUserID,
				'visit_date' => date("Y-m-d", strtotime($visit_date)),
				'remarks' => html_escape($this->input->post('remarks')),
			);
			$visit_id = $this->Doctor_model->add_doctor_visit_branch($params);
			if ($visit_id) {
				$this->session->set_flashdata('success', 'Branch Visit Added Successfully');
				redirect('admin/doctor/branch_doctor_visit_list');
			}
		} else {
			$data['_view'] = 'admin/doctor/branch_visiting';
			$this->load->view('layouts/admin/body', $data);
		}
	}

	/**
	 * Branch doctor visit  date listing
	 *@param $start - Starting of appointment table's index to get query
	 *
	 */
	function branch_doctor_visit_list()
	{
		$this->load->model('Branch_model');
		$data['branchs'] = $this->Branch_model->get_all_branch();
		//$data['pending'] = json_decode($this->checkDoctorDraft(_allSession('id')));
		$data['_view'] = 'admin/doctor/branch_doctor_visit_list';
		$this->load->view('layouts/admin/body', $data);
	}

	function all_branch_doctor_visit_datatable()
	{
		$this->load->model('Doctor_model');
		$branch_id  =   $this->session->userdata('login_branch');
		$userGroupID = $this->session->userdata('group_id');
		$loginUserID = $this->session->userdata('id');
		$columns    =   [
			0 => "id",
			1 => "doctor_name",
			1 => "doctor_branch_name",
			2 => "visit_branch_name",
			3 => "visit_date",
			4 => "created_at",
			5 => "action",
		];
		$all_branch_doctor_visit 	=  $this->Doctor_model->get_all_branch_doctor_visit_datatable($loginUserID, $_REQUEST, $columns);

		$requestData 	=  $_REQUEST;
		$data			=  array();
		$i 			= $requestData['start'];

		if ($all_branch_doctor_visit['result']) {
			foreach ($all_branch_doctor_visit['result'] as $key => $value) {
				$i++;
				$nestedData['id']               =   $i;



				$visitDate = $value['visit_date']; // Assuming this is in 'Y-m-d' format
				$today = date('Y-m-d');

				$isPastOrToday = strtotime($visitDate) < strtotime($today);

				if ($isPastOrToday) {
					$editBtn = '<button class="btn btn-secondary btn-sm" disabled title="Cannot edit today or past visits">Edit</button>';
				} else {
					$editBtn = '<a href="' . site_url('admin/doctor/edit_branch_visiting/' . $value['id']) . '" class="btn btn-primary btn-sm" title="Edit">Edit</a>';
				}
				// Combine both
				$actionButtons = $editBtn;
				$nestedData['doctor_branch_name']       =   $value['doctor_branch_name'] ? $value['doctor_branch_name'] : '';
				$nestedData['doctor_name']       =   $value['doctor_name'] ? $value['doctor_name'] : '';
				$nestedData['visit_branch_name']       =   $value['visit_branch_name'] ? $value['visit_branch_name'] : '';
				$nestedData['visit_date']       =   date("d-m-Y", strtotime($value['visit_date'])) ? date("d-m-Y", strtotime($value['visit_date'])) : '';
				$nestedData['created_at']       =   date("d-m-Y h:i A", strtotime($value['created_at'])) ? date("d-m-Y h:i A", strtotime($value['created_at'])) : '';
				$nestedData['action']           =   $actionButtons;
				$data[]                         =   $nestedData;
			}
		}
		$json_data = array(
			"draw"            => intval($requestData['draw']),
			"recordsTotal"    => $all_branch_doctor_visit['totalRecord'],
			"recordsFiltered" => $all_branch_doctor_visit['totalRecord'],
			"data"            => $data
		);
		echo json_encode($json_data);
	}

	function edit_branch_visiting($id)
	{
		$loginUserID = $this->session->userdata('id');

		// Load existing visit record
		$data['visit'] = $this->Doctor_model->get_doctor_visit_branch($id);

		// Check if the record exists
		if (!$data['visit']) {
			show_404();
		}

		// Handle form submission
		if ($_POST && count($_POST) > 0) {
			$visit_date = html_escape($this->input->post('visit_date'));
			$params = array(
				//'doctor_id' => html_escape($this->input->post('doctor_id')),
				//'branch_id' => html_escape($this->input->post('branch_id')),
				'visit_branch_id' => html_escape($this->input->post('visit_branch_id')),
				'visit_date' => date("Y-m-d", strtotime($visit_date)),
				'remarks' => html_escape($this->input->post('remarks')),
			);

			$this->Doctor_model->update_doctor_visit_branch($id, $params);
			$this->session->set_flashdata('success', 'Branch Visit Updated Successfully');
			redirect('admin/doctor/branch_doctor_visit_list');
		} else {
			// Load form view for editing
			$data['_view'] = 'admin/doctor/edit_branch_visiting'; // Create this view file
			$this->load->view('layouts/admin/body', $data);
		}
	}
	/**
	 * Index Page for this controller.
	 *@param $start - Starting of doctor table's index to get query
	 *
	 */
	function therapist_list()
	{
		$branch_id = $this->uri->segment(4);
		$data['therapist'] = $this->Doctor_model->get_limit_therapist($branch_id);
		$data['_view'] = 'admin/doctor/therapist_list';
		$this->load->view('layouts/admin/body', $data);
	}
	/**
	 * Search therapist
	 * @param $start - Starting of doctor table's index to get query
	 */
	function search_therapist()
	{
		if ($this->input->post()) {
			$branch_id = $this->input->post('branch_id');
			//$_SESSION['branch_id'] = $branch_id;
		} else {
			$key = $_SESSION['key'];
			//$branch_id = $_SESSION['branch_id'];
		}

		if (!empty($branch_id)) {
			$this->db->where('branch_id', $branch_id);
		}
		$this->db->where('group_id', 9);
		$this->db->order_by('id', 'desc');
		$data['therapist'] = $this->db->get('users')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		$data['branch_id'] = $branch_id;
		$data['_view'] = 'admin/doctor/therapist_list';
		$this->load->view('layouts/admin/body', $data);
	}
	/**
	 * Export therapist
	 * @param $export_type - CSV or PDF type
	 */
	function export_therapist($export_type = 'CSV')
	{
		if ($export_type == 'CSV') {
			// file name
			$filename = 'therapist_' . date('Ymd') . '.csv';
			header("Content-Description: File Transfer");
			header("Content-Disposition: attachment; filename=$filename");
			header("Content-Type: application/csv; ");
			// get data
			$this->db->order_by('id', 'desc');
			$therapistData = $this->Doctor_model->get_csv_export_therapist();
			// file creation
			$file = fopen('php://output', 'w');
			$header = array("Id", "Branch", "Name", "Emp ID", "Email", "Phone");
			fputcsv($file, $header);
			foreach ($therapistData as $key => $line) {
				fputcsv($file, $line);
			}
			fclose($file);
			exit;
		} else if ($export_type == 'Pdf') {
			$this->db->where('group_id', 9);
			$this->db->order_by('id', 'desc');
			$therapist = $this->db->get('users')->result_array();
			// get the HTML
			ob_start();
			include(APPPATH . 'views/admin/doctor/print_therapist_template.php');
			$html = ob_get_clean();
			include(APPPATH . "third_party/mpdf60/mpdf.php");
			$mpdf = new mPDF('', 'A4');
			//$mpdf=new mPDF('c','A4','','',32,25,27,25,16,13);
			//$mpdf->mirrorMargins = true;
			$mpdf->SetDisplayMode('fullpage');
			//==============================================================
			$mpdf->autoScriptToLang = true;
			$mpdf->baseScript = 1;	// Use values in classes/ucdn.php  1 = LATIN
			$mpdf->autoVietnamese = true;
			$mpdf->autoArabic = true;
			$mpdf->autoLangToFont = true;
			$mpdf->setAutoBottomMargin = 'stretch';
			$stylesheet = file_get_contents(APPPATH . "third_party/mpdf60/lang2fonts.css");
			$mpdf->WriteHTML($stylesheet, 1);
			$mpdf->WriteHTML($html);
			//$mpdf->AddPage();
			$mpdf->Output($filePath);
			$mpdf->Output();
			//$mpdf->Output( $filePath,'S');
			exit;
		}
	}
	/**
	 * Index Page for this controller.
	 *@param $start - Starting of doctor table's index to get query
	 *
	 */
	function doctor_list()
	{
		$branch_id = $this->uri->segment(4);
		$data['doctor'] = $this->Doctor_model->get_limit_active_doctor($branch_id);
		$data['_view'] = 'admin/doctor/doctor_list';
		$this->load->view('layouts/admin/body', $data);
	}
	/**
	 * Search therapist
	 * @param $start - Starting of doctor table's index to get query
	 */
	function search_doctor()
	{
		if ($this->input->post()) {
			$branch_id = $this->input->post('branch_id');
			//$_SESSION['branch_id'] = $branch_id;
		} else {
			$key = $_SESSION['key'];
			//$branch_id = $_SESSION['branch_id'];
		}

		if (!empty($branch_id)) {
			$this->db->where('branch_id', $branch_id);
		}
		$this->db->where('status', 'active');
		$this->db->order_by('id', 'desc');
		$data['doctor'] = $this->db->get('doctor')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		$data['branch_id'] = $branch_id;
		$data['_view'] = 'admin/doctor/doctor_list';
		$this->load->view('layouts/admin/body', $data);
	}
	/**
	 * Export doctor
	 * @param $export_type - CSV or PDF type
	 */
	function export_active_doctor($export_type = 'CSV')
	{
		if ($export_type == 'CSV') {

			// file name
			$filename = 'doctor_' . date('Ymd') . '.csv';
			header("Content-Description: File Transfer");
			header("Content-Disposition: attachment; filename=$filename");
			header("Content-Type: application/csv; ");
			// get data
			//$this->db->order_by('id', 'desc');
			$doctorData = $this->Doctor_model->get_csv_active_export_doctor();
			// file creation
			$file = fopen('php://output', 'w');
			$header = array("Id", "Branch", "Name", "Emp ID", "Email", "Address", "Phone", "Department");
			fputcsv($file, $header);
			foreach ($doctorData as $key => $line) {
				fputcsv($file, $line);
			}
			fclose($file);
			exit;
		} else if ($export_type == 'Pdf') {
			$branchId = $this->session->userdata('login_branch');
			if (!empty($branchId)) {
				$this->db->where('branch_id', $branchId);
			}
			$this->db->where('status', 'active');
			$this->db->order_by('id', 'desc');
			$doctor = $this->db->get('doctor')->result_array();
			// get the HTML
			ob_start();
			include(APPPATH . 'views/admin/doctor/print_template.php');
			$html = ob_get_clean();
			include(APPPATH . "third_party/mpdf60/mpdf.php");
			$mpdf = new mPDF('', 'A4');
			//$mpdf=new mPDF('c','A4','','',32,25,27,25,16,13);
			//$mpdf->mirrorMargins = true;
			$mpdf->SetDisplayMode('fullpage');
			//==============================================================
			$mpdf->autoScriptToLang = true;
			$mpdf->baseScript = 1;	// Use values in classes/ucdn.php  1 = LATIN
			$mpdf->autoVietnamese = true;
			$mpdf->autoArabic = true;
			$mpdf->autoLangToFont = true;
			$mpdf->setAutoBottomMargin = 'stretch';
			$stylesheet = file_get_contents(APPPATH . "third_party/mpdf60/lang2fonts.css");
			$mpdf->WriteHTML($stylesheet, 1);
			$mpdf->WriteHTML($html);
			//$mpdf->AddPage();
			$mpdf->Output($filePath);
			$mpdf->Output();
			//$mpdf->Output( $filePath,'S');
			exit;
	  }

	}

	public function referral()
	{
		$this->load->model('My_Model');
		$this->load->model('Userlead_model');

		if ($this->input->method() == 'post') {

			$redirect = 'admin/doctor/referral';

			$contactNumber = $this->input->post('contact_number');
			if ($contactNumber) {
				$contactNumberData = $this->Userlead_model->check_exist_user_by_contact_number($contactNumber);
				$currentDate = date('Y-m-d');
				$date1 = strtotime($contactNumberData['created_at']);
				$date2 = strtotime($currentDate);
				$diff = $date2 - $date1;
				$days = floor($diff / (60 * 60 * 24));
				if ($days < 90) {
					if (!empty($contactNumberData)) {
						$reqID = $contactNumberData['id'];
						$ContactNumber = $contactNumberData['contact_number'];
						$this->session->set_flashdata('warning', "Patient already Added with request ID $reqID and Contact number $ContactNumber");
						redirect($redirect);
					}
				}
			}

			$healthCardNumber = $this->input->post('health_card_number');
			if ($healthCardNumber) {
				$healthCardData = $this->Userlead_model->check_exist_user_by_health_card_number($healthCardNumber);
				if (!empty($healthCardData)) {
					$reqID = $healthCardData['id'];
					$contactNumber = $healthCardData['contact_number'];
					$this->session->set_flashdata('warning', "Patient already Added with request ID $reqID and Contact number $contactNumber");
					redirect($redirect);
				}
			}

			$doctor_id = $this->input->post('doctor_id');
			$userData = $this->Doctor_model->get_doctor($doctor_id);
			if ($userData) {
				if ($userData['manager_id'] > 0) {
					$ins['manager_id'] = $userData['manager_id'];
				} else {
					$ins['manager_id'] = $userData['id'];
				}
			}

			$branch_id = $this->input->post('branch_id');
			$branch = $this->My_Model->fetchOne('branch', ['id' => $branch_id], 'state');

			$ins = [
				'branch_id' => $branch_id,
				'added_by' => $doctor_id,
				'patient_name' => html_escape($this->input->post('patient_name')),
				'parent_prefix' => $this->input->post('parent_prefix'),
				'parent_name' => html_escape($this->input->post('parent_name')),
				'gender' => $this->input->post('gender'),
				'age' => $this->input->post('age'),
				'contact_number' => $contactNumber,
				'alternate_number' => $this->input->post('alternate_number'),
				'address' => html_escape($this->input->post('address')),
				'appointment_state' => $branch->state,
				'patient_type' => $this->input->post('health_card_type'),
				'patient_sub_type' => $this->input->post('health_card_subtype'),
				'benificiary_id' => $healthCardNumber,
				'appointment_date' => date("Y-m-d", strtotime($this->input->post('appointment_date'))),
				'source_of_reference' => $this->input->post('source_of_reference'),
				'remark' => $this->input->post('remark'),
				'added_by_doctor_or_champ' => 'doctor',
				'created_by' => _allSession('id'),
			];

			// pre($ins);exit;

			$registration_id = $this->Userlead_model->add_user_leads($ins);
			if ($registration_id) {
				$this->session->set_flashdata('success', 'Patient Request Added Successfully');
				redirect($redirect);
			} else {
				$this->session->set_flashdata('error', 'Failed To Add Patient Request');
				redirect($redirect);
			}
		}

		$data['branch'] = $this->My_Model->fetchAll('branch', ['branch_status' => 'active'], 'id, name');
		$data['_view'] = 'admin/doctor/referral';
		$this->load->view('layouts/admin/body', $data);
	}

	public function shift_branch()
	{ //get_patient_registration_by_uhid
		$this->load->model('My_Model');
		$this->load->model('Userlead_model');
		
		if ($this->input->method() == 'post') {

			// pre($_POST);exit;

			$redirect = 'admin/doctor/shift_branch';

			$loginUserID = _allSession('id');
			
			$r_branch_id = $this->input->post('r_branch_id');
			$branch_id = $this->input->post('branch_id');

			if($r_branch_id == $branch_id) {
				$this->session->set_flashdata('error', 'Cannot shift in same branch');
				redirect($redirect);
			}
			$doctor_id = $this->input->post('doctor_id');
			$uhid = $this->input->post('uhid');
			$shifted_remark = html_escape($this->input->post('shifted_remark'));

			$this->load->model('Registration_model');
			$getPatientData = $this->Registration_model->get_patient_registration_by_uhid($uhid);
			if(empty($getPatientData)) {
				$this->session->set_flashdata('error', 'Patient UHID Not found');
				redirect($redirect);
			}

			$getBranch = $this->Branch_model->get_branch($branch_id);
			$BranchName = $getBranch['name'];
			$todayDate = date("Y-m-d");

			$appointment = $this->db->select('id, diagnosis, date_app, uhid')->get_where('appointment', ['date_app' => $todayDate, 'uhid' => $uhid])->row_array();
			if($appointment) {
				$this->load->model('Appointment_model');

				$ShiftBranchName = $BranchName;
				$params = array('status' => 'inactive', 'remark' => "patient shift to $ShiftBranchName via userId: $loginUserID");
				$this->Appointment_model->update_appointment($appointment['id'], $params);
			}
			
			$userLeadData = array(
				'branch_id' => $branch_id,
				'patient_name' => $getPatientData['patient'],
				'parent_name' => $getPatientData['parent_name'],
				'gender' => $getPatientData['gender'],
				'age' => $getPatientData['age'],
				'contact_number' => $getPatientData['contact_number'],
				'pin_code' => $getPatientData['pin_code'],
				'address' => $getPatientData['address'],
				'area_id' => $getPatientData['area_id'],
				'area' => $getPatientData['area'],
				'tehsil' => $getPatientData['tehsil'],
				'city' => $getPatientData['city'],
				'state' => $getPatientData['state'],
				'country' => $getPatientData['country'],
				'appointment_state' => $getPatientData['state'],
				'patient_type' => $getPatientData['patient_type'],
				'patient_sub_type' => $getPatientData['patient_sub_type'],
				'diagnosis' => $appointment['diagnosis'],
				'appointment_date' => $appointment['date_app'],
				'remark' => $shifted_remark,
				'status' => 'shifted',
				'uhid' => $appointment['uhid'],
				'added_by' => $doctor_id,
				'added_by_doctor_or_champ' => 'doctor',
				'manager_id' => $loginUserID
			);

			$checkUserLeads = $this->Userlead_model->get_userlead_by_number($getPatientData['contact_number']);
			if ($checkUserLeads) {
				$addReferralData = $this->Userlead_model->update_user_leads($checkUserLeads['id'], $userLeadData);
			} else {
				$addReferralData = $this->Userlead_model->add_user_leads($userLeadData);
			}

			if ($addReferralData) {
				$this->session->set_flashdata('success', 'Patient Branch Shifted Successfully');
				redirect($redirect);
			} else {
				$this->session->set_flashdata('error', 'Failed To Shift Branch');
				redirect($redirect);
			}
		}

		$data['branch'] = $this->My_Model->fetchAll('branch', ['branch_status' => 'active'], 'id, name');
		$data['_view'] = 'admin/doctor/shift_branch';
		$this->load->view('layouts/admin/body', $data);
	}

}
//End of Doctor controller
