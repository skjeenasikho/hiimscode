<?php

require_once APPPATH . 'traits/DoctorsTrait.php';
// require_once('/home/adminhiims/public_html/web.hiims.in/application/libraries/Wp_CampaginMessage.php');

class PatientInitialForm extends CI_Controller
{

	use DoctorsTrait;

	function __construct()
	{

		parent::__construct();
		$this->load->helper(['cookie', 'url', 'form', 'comman_helper','template_helper']);
		$this->load->library(['session', 'sendsmslib', 'Shorturl']);
		$this->load->model(['My_Model']);
		if (!$this->session->userdata('validated')) {
			redirect('doctor/login/index');
		}
	}

	function index()
	{
		
		

		$data['panchKarma'] = My_Model::findWhere('services', ['branch_id' => getBranch(), 'sub_category !=' => 'Consultancy' ]);
		$data['therapists'] = $this->db->select('id, group_id, name')->where('branch_id', getBranch())
												->where_in('group_id', [9, 20])->get('users')->result();

		$data['patientDetails'] = My_Model::findWhere('registration', ['uhid' => $_GET['uhid']], false, ['gender', 'patient', 'uhid']);

		

		
		$currentDetails = My_Model::findWhere('initial_assessment_form', ['uhid' => $_GET['uhid'], 'patient_id' => $_GET['patient_id'], 'appointment_id' => $_GET['aid']], true, ['*'], ['created_at', 'desc']);
		
		$initialAllDetails = My_Model::findWhere('initial_assessment_form', ['uhid' => $_GET['uhid']], true, ['*'], ['created_at', 'desc']);

		$branchId = getBranch();

		if(getBranch() == 0){
			$branchId = $currentDetails[0]->branch_id;
		}
		
		$medicine = My_Model::findWhere('medicine', [
			'branch_id' => $branchId,
			'is_active' => 'Y',
			'remaining_quantity >' => 0
		], true, '', ['name', 'asc']);

		$data['medicine'] = [];
		if ($medicine) {
			foreach ($medicine as $key => $value) {
				$data['medicine'][str_replace(' ', '_', ucfirst($value->category))][] = $value;
			}
		}
		
		$data['initialAllDetails'] = $data['currentDetails'] = [];
		if ($currentDetails) {
			foreach ($currentDetails as $key => $value) {
				$data['currentDetails'][$value->header] = $value;
			}
		}

		if ($initialAllDetails) {
			foreach ($initialAllDetails as $value) {
				$data['initialAllDetails'][$value->header][date('d-m-Y', strtotime($value->created_at))] = $value;
			}
		}

		$segments = explode('/', trim(parse_url($_GET['back'], PHP_URL_PATH), '/'));
		$body = 'doctor';
		if (array_search('admin', $segments) !== false ) {
			$body = 'admin';
		}
		if(array_search('clinic', $segments) !== false){
			$body = 'clinic';
		}
		$data['bodyType'] = $segments;
		$data['_view'] = 'doctor/patientInitial/index';
		$this->load->view("layouts/{$body}/body", $data);
	}

	function iafPatientPerception(){

		$data['patientDetails'] = $this->db->select('appointment.*, registration.patient as patientName')->from('appointment')
									->join('registration', 'registration.uhid = appointment.uhid')
									->where(['appointment.id' => $_GET['aid'] ])
									->get()->row();


		$details = $this->db->where(['appointment.uhid' => $_GET['uhid'], 'appointment.id' => $_GET['aid']])->join('branch', 'branch.id = appointment.branch_id', 'inner')
			->join('registration', 'registration.uhid = appointment.uhid', 'inner')
			->get('appointment')->row_array();

		$fullHistory = $this->db->where(['uhid' => $_GET['uhid']])->get('initial_assessment_form')->result();
		$fullHistoryDetails = [];
		if ($fullHistory) {
			foreach ($fullHistory as $key => $value) {
				$json = json_decode($value->meta_value);
				if ($json) {
					foreach ($json as $jsonKey => $jsonValue) {
						$fullHistoryDetails[$value->header][$jsonKey][date('d-m-Y', strtotime($value->created_at))] = $jsonValue;
					}
				}
			}
		}

		$data['fullHistoryDetails'] = $fullHistoryDetails;

		$segments = explode('/', trim(parse_url($_GET['back'], PHP_URL_PATH), '/'));
		$body = 'doctor';
		if (array_search('admin', $segments) !== false ) {
			$body = 'admin';
		}
		if(array_search('clinic', $segments) !== false){
			$body = 'clinic';
		}
		$data['bodyType'] = $segments;
		$data['_view'] = 'doctor/patientInitial/iafPatientPerception';
		$this->load->view("layouts/{$body}/body", $data);
	}

	function submitFollowupDate(){
		$POST = $_POST;
		$this->db->insert('meta', ['post_id' => $POST['post_id'], 'meta_key' => 'initialFollowupDate', 
									'meta_value' => $POST['followupDate']  ]);
		redirect("doctor/PatientInitialForm/iafPerciptionPdf?uhid={$POST['uhid']}&aid={$POST['post_id']}");
	}

	function iafPerciptionPdf(){
		$GET = $_GET;
		ini_set('max_execution_time', 0);
		ini_set('memory_limit', '2048M');
		ob_start();
		$uhid = $_GET['uhid'];

		$details = $this->db->select('appointment.*, branch.name as branchName, branch.address as branchAdress, branch.district as branchDistrict, branch.pin_code as branchPincode, registration.patient as patientName, registration.parent_name, branch.branch_logo, doctor.name as doctorName, doctor.education, doctor.registeration, registration.age as patientAge, registration.gender as patientGender')
					->where(['appointment.uhid' => $uhid, 'appointment.id' => $_GET['aid']])
					->join('branch', 'branch.id = appointment.branch_id', 'inner')
					->join('registration', 'registration.uhid = appointment.uhid', 'inner')
					->join('doctor', 'doctor.id = appointment.doctor_id', 'inner')
					->get('appointment')->row_array();

		$fullHistory = $this->db->where(['uhid' => $uhid, 'appointment_id' => $_GET['aid'] ])->get('initial_assessment_form')->result();

		$meta = $this->db->where(['post_id' => $_GET['aid'] ])->get('meta')->row_array();
		
		$fullHistoryDetails = [];
		if ($fullHistory) {
			foreach ($fullHistory as $key => $value) {
				$json = json_decode($value->meta_value);
				if ($json) {
					foreach ($json as $jsonKey => $jsonValue) {
						$fullHistoryDetails[$value->header][$jsonKey][date('d-m-Y', strtotime($value->created_at))] = $jsonValue;
					}
				}
			}
		}


		include(APPPATH . 'views/doctor/patientInitial/iafPerciptionPdf.php');
		$html = ob_get_clean();
		include(APPPATH . "third_party/mpdf60/mpdf.php");
		$mpdf = new mPDF('', 'A4');
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->autoScriptToLang = true;
		$mpdf->autoVietnamese = true;
		$mpdf->autoArabic = true;
		$mpdf->autoLangToFont = true;
		$mpdf->setAutoBottomMargin = 'stretch';
		$stylesheet = file_get_contents(APPPATH . "third_party/mpdf60/lang2fonts.css");
		$mpdf->setFooter('{PAGENO}');
		$mpdf->WriteHTML($stylesheet, 1);
		$mpdf->WriteHTML($html);
		$mpdf->Output($filePath);
		//$mpdf->Output();
		exit;
	}

	function save()
	{	
		$details = $_POST['details'];
		$data = [
			'branch_id' => getBranch(),
			'doctor_id' => (_allSession('group_id') == 8)?0:_allSession('id'),
			'added_by' => _allSession('id'),
			'fillup' => $details['fillup'] ?? 1
		];
		$where = [
			'header' => $details['header'],
			'patient_id' => $details['patient_id'],
			'uhid' => $details['uhid'],
			'appointment_id' => $details['aid']

		];
		$imageExist = false;
		if(isset($_POST['tongueList']['image']) && $_POST['tongueList']['image'] ){
			$imageExist = $_POST['tongueList']['image'];
		}
		$data = array_merge($data, $where);
		unset($_POST['details']);

		if ($data['header'] == 'Tongue_Pulse_Eyes_Nails' && !$imageExist) {
			if (!empty($_FILES['tongueList']['name'])) {
				foreach ($_FILES['tongueList'] as $key => $value) {
					$_FILES['tongueList'][$key] = $value['image'];
				}
				$path = "public/uploads/images/initail_assesment";
				$config['upload_path'] = "./" . $path;
				$config['allowed_types'] = '*';
				$this->load->library('upload');

				$config['file_name'] = 'tonuge_' . time();
				$this->upload->initialize($config);
				if (!$this->upload->do_upload('tongueList')) {
					$error = $this->upload->display_errors();
					echo json_encode(['status' => 0, 'error' => $error]);
					exit();
				} else {
					$uploadData = $this->upload->data();
					$image = "{$path}/{$uploadData['file_name']}";
				}
				if (!empty($image)) {
					$_POST['tongueList']['tongue_image'] = $image;
				}
			}
		}

		if($imageExist){
			$_POST['tongueList']['tongue_image'] = $imageExist;
		}


		$data = array_merge($data, ['meta_value' => json_encode($_POST)]);
		if ($data['header'] == 'Treatment') {
			//$this->Treatment($data);
			$summaryRemark = $_POST['Treatment'] ?? (object)[];
			// Remove Treatment from POST
			unset($_POST['Treatment']);

			$result = [
				'Treatment_Medicine' => $_POST,
				'Treatment' => $summaryRemark
			];
			$data = array_merge($data, ['meta_value' => json_encode($result)]);
			$this->Treatment($data);
			$_POST = $result;
		}
		if ($data['header'] == 'Panchkarma_Therapies') {
			//$this->Therapies($data);
			$summaryRemark = $_POST['panchKarmaCurrent'] ?? (object)[];
			// Remove Treatment from POST
			unset($_POST['panchKarmaCurrent']);

			$result1 = [
				'Panchkarma_Therapies' => $_POST,
				'panchKarmaCurrent' => $summaryRemark
			];
			//echo "<pre>";print_r($result1);die;
			$data = array_merge($data, ['meta_value' => json_encode($result1)]);
			$this->Therapies($data);
			$_POST = $result1;
		}

		$exist = My_Model::findWhere('initial_assessment_form', $where, false);
		if ($exist) {
			My_Model::edit($where, 'initial_assessment_form', ['fillup' => $details['fillup'] ?? 1, 'meta_value' => json_encode($_POST)]);
			echo json_encode(['status' => true, 'tab' => $details['header']]);
		} else {
			if (My_Model::add('initial_assessment_form', $data)) {
				echo json_encode(['status' => true, 'tab' => $details['header']]);
				
				if($details['header'] == 'Ayurvedic_Therapies' ){
					// #09-05-2026 (Start - Mark doctor checked for appointment )
					My_Model::edit(['id' => $where['appointment_id']], 'appointment', ['doctor_checked' => 'yes']);
					// #09-05-2026 (End - Mark doctor checked for appointment )

					$patient = My_Model::fetchOne('registration', ['uhid' => $details['uhid'] ], 'contact_number, patient');
					if($patient){
						//require_once FCPATH. '/public_html/web.hiims.in/application/libraries/Wp_CampaginMessage.php';
						
						$details = ['branch_id' => getBranch(), 'doctor_id' => (_allSession('group_id') == 8)?0:_allSession('id'), 'added_by' => _allSession('id'), 'name' => $patient->patient, 'uhid' => $details['uhid'], 'patient_id' => $details['patient_id'], 'aid' => $details['aid'] ];
						$encrypt   = encrypt(http_build_query($details));
						$url       = "https://admin.hiims.in/web.hiims.in/feedback/yourFeedback?patientDetails={$encrypt}";
						$shortLink = $this->shorturl->generateShortUrl($url);
						Wp_CampaginMessage::sendMessage([   
							'campaignName' => 'hiimsfeedbackform', 
							'destination' => trim($patient->contact_number), 
							'templateParams' =>  [ $details['uhid'], $patient->patient, $shortLink ]  
						]);
						$sender = 'SHUDHI';
						$shortLink=$this->shorturl->generateShortUrl($url, 'SHUDHI');
						$message="Your invoice for treatment at Shuddhi HiiMS Hospital is ready. You can view it here $shortLink Thanks Team Shuddhi HiiMS ";
						$tempId=1707174307643400388;
						@$this->sendsmslib->sendSmsHiims($patient->contact_number, $message, $tempId, $sender);
					}
				}

			} else {
				echo json_encode(['status' => false, 'tab' => $details['header']]);
			}
		}
	}

	function Treatment($data)
	{
		if ($data) {
			$metaValue = json_decode($data['meta_value'], true);
			if ($metaValue) {
				$medicineArray = [];
				for ($i = 0; $i < count($metaValue['Treatment_Medicine']['Medicine']); $i++) {
					$id = explode('__', $metaValue['Treatment_Medicine']['Medicine'][$i]);
					$medicineArray[$id[0]]['id'] = $id[0];
					$medicineArray[$id[0]]['qty'] = $metaValue['Treatment_Medicine']['qty'][$i];
					$medicineArray[$id[0]]['Frequency'] = $metaValue['Treatment_Medicine']['Frequency'][$i];
					$medicineArray[$id[0]]['Days'] = $metaValue['Treatment_Medicine']['Days'][$i];
					$medicineArray[$id[0]]['Dosage'] = $metaValue['Treatment_Medicine']['Dosage'][$i];
				}
				$ids = array_column($medicineArray, 'id');
				$medicine = $this->db->where_in('id', $ids)->get('medicine')->result();
				$this->db->delete('patient_medicine', ['patient_id' => $data['appointment_id'], 'invoice_id' => NULL, 'order_id' => null, 'added_by' => $data['added_by']]);
				if ($medicine) {
					$sessionData = _allSession();
					$insertMedicine = [];
					foreach ($medicine as $key => $value) {
						$medAmount = $value->price * $medicineArray[$value->id]['qty'];
						$medAmountGST = number_format($value->price - ($value->price * (100 / (100 + $value->gst_rate))), 2);
						$GSTTotalPrice = number_format($medAmount - ($medAmount * (100 / (100 + $value->gst_rate))), 2);
						$insertMedicine = [
							'patient_id' => $data['appointment_id'],
							'medicine_id' => $value->id,
							'qty' => $medicineArray[$value->id]['qty'],
							'medicine_name' => $value->name,
							'price_with_gst' => $value->price,
							'price_without_gst' => ($value->price - $medAmountGST),
							'total_with_gst' => $medAmount,
							'total_without_gst' => $medAmount - $GSTTotalPrice,
							'gst_rate' => $value->gst_rate,
							'gst_price' => $GSTTotalPrice,
							'prodcode' => $value->prodcode,
							'hsn_code' => $value->hsn_code,
							'product_id' => $value->product_id,
							'barcode_applicable' => $value->barcode_applicable,
							'added_by' => $sessionData['id'],
							'group_id' => $sessionData['group_id'],
							'patient_type' => 'opd',
							'doctor_id' => $data['added_by'],
							'dosage' => $medicineArray[$value->id]['Dosage'],
							'frequency' => $medicineArray[$value->id]['Frequency'],
							'days' => $medicineArray[$value->id]['Days'],
							'medicine_type' => 'paid'
						];
						$this->db->insert('patient_medicine', $insertMedicine);
					}
				}
			}
		}
	}

	function Therapies($data){
		$metaValue = json_decode($data['meta_value'], true);
		if( $metaValue ){
			$therapyArray = [];
			for ($i = 0; $i < count($metaValue['Panchkarma_Therapies']['Therapy']); $i++) {
				$id = explode('__', $metaValue['Panchkarma_Therapies']['Therapy'][$i]);
				$therapiestId = explode('__', $metaValue['Panchkarma_Therapies']['Therapist'][$i]);
				$therapyArray[$id[0]]['id'] = $id[0];
				$therapyArray[$id[0]]['qty'] = $metaValue['Panchkarma_Therapies']['qty'][$i];
				$therapyArray[$id[0]]['Therapist'] = $therapiestId[0]??0;
			}
			$ids = array_column($therapyArray, 'id');
			$therapy     = $this->db->where_in('id',$ids)->get('services')->result();
			$this->db->delete('patient_services', ['patient_id' => $data['appointment_id'], 'invoice_id' => NULL, 'order_id' => null, 'added_by' => $data['added_by'], 'status' => 'pending']);
			$sessionData = $this->session->userdata();
			$insertId = [];
			if( $therapy ){
				$insertTherapy = [];
				foreach($therapy as $key => $value){
					if( isset($therapyArray[$value->id]) ){
							for($i = 0; $i < $therapyArray[$value->id]['qty']; $i++ ){
							$insertTherapy = [
								'patient_id' => $data['appointment_id'], 'uhid' => $data['uhid'],
								'branch_id' => $data['branch_id'], 'doctor_id' => $data['doctor_id'],
								'therapist_id' => $therapyArray[$value->id]['Therapist']??0, 'service_id' => $value->id,
								'product_id' => $value->product_id, 'service_name' => $value->name,
								'service_price' => $value->price, 'prodcode' => $value->prodcode,
								'hsn_code' => $value->hsn_code, 'service_category' => $value->category,
								'service_subcategory' => $value->sub_category, 'patient_type' => 'opd',
								'added_by' => $sessionData['id'], 'group_id' => $sessionData['group_id']
							];
							$this->db->insert('patient_services', $insertTherapy);
						}
					}
					
				}
			}
			return $insertId;
		}
	}


	function pdf()
	{
		ini_set('max_execution_time', 0);
		ini_set('memory_limit', '2048M');
		ob_start();
		$uhid = decrypt($_GET['uhid']);

		$details = $this->db->select('appointment.*,registration.*,  branch.*, branch.name as branchName, branch.address as branchAddress, branch.phone_number as branchPhone, branch.district as branchDistrict')
						->join('branch', 'branch.id = appointment.branch_id', 'inner')
						->join('registration', 'registration.uhid = appointment.uhid', 'inner')
						->where(['appointment.uhid' => $uhid, 'appointment.id' => $_GET['aid']])
						->get('appointment')->row_array();
		$fullHistory = $this->db->where(['uhid' => $uhid])->get('initial_assessment_form')->result();
		$fullHistoryDetails = [];
		if ($fullHistory) {
			foreach ($fullHistory as $key => $value) {
				$json = json_decode($value->meta_value);
				if ($json) {
					foreach ($json as $jsonKey => $jsonValue) {
						$fullHistoryDetails[$value->header][$jsonKey][date('d-m-Y', strtotime($value->created_at))] = $jsonValue;
					}
				}
			}
		}


		include(APPPATH . 'views/doctor/patientInitial/pdf.php');
		$html = ob_get_clean();
		include(APPPATH . "third_party/mpdf60/mpdf.php");
		$mpdf = new mPDF('', 'A4');
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->autoScriptToLang = true;
		$mpdf->autoVietnamese = true;
		$mpdf->autoArabic = true;
		$mpdf->autoLangToFont = true;
		$mpdf->setAutoBottomMargin = 'stretch';
		$stylesheet = file_get_contents(APPPATH . "third_party/mpdf60/lang2fonts.css");
		$mpdf->setFooter('{PAGENO}');
		$mpdf->WriteHTML($stylesheet, 1);
		$mpdf->WriteHTML($html);
		$mpdf->Output($filePath);
		//$mpdf->Output();
		exit;
	}

	function checkDoctorInitialForm()
	{
		echo $this->checkDoctorDraft($_POST['docId']);
	}
}