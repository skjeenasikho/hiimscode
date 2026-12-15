<?php

 /**
 * Author: Amirul Momenin
 * Desc:Appointment Controller
 *
 */

/**
* Note: This file may contain artifacts of previous malicious infection.
* However, the dangerous code has been removed, and the file is now safe to use.
*/

//End of Appointment controller

class Test extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('form_validation');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->library('sendsmslib');
		$this->load->library('Shorturl');
		$this->load->library('Whatsappmessages');
		$this->load->library('S3buckets');
         $this->load->library('Wp_CampaginMessage');
		$this->load->helper(array('cookie', 'url')); 
		$this->load->database();  
		$this->load->model('Patient_model');
        $this->load->model('Services_model');
        $this->load->model('Order_model');
        $this->load->model('Registration_model');
    } 
    
    function gate(){
          $this->db->where('is_photo_aws', 'no');
          $this->db->order_by('id', 'ASC');
          $this->db->limit(1);
          $result = $this->db->get('patient_entry')->result_array();
          //pre($result);
          if($result){
              foreach($result as $res){
               if($res['profile_pic']){      
               $fileName=$res['profile_pic'];          
               $awsFolder='hiims/gate/'; 
               $uploadedFilePath='https://admin.hiims.in/public/entry/'.$fileName;
               $deleteFilePath = $_SERVER['DOCUMENT_ROOT'].'/public/entry/'.$fileName;
               $response=$this->s3buckets->uploadUrlS3Buckets($uploadedFilePath,$awsFolder);
                 if($response->success==1){
                   $imageName = $response->data->fileName;
                      $this->db->where('id', $res['id']);
                      $this->db->update('patient_entry', [
                            'profile_pic' => $imageName,
                            'is_photo_aws' => 'yes' 
                        ]);
            		 unlink($deleteFilePath);
                  }else{
                    $this->db->where('id', $res['id']);
                    $this->db->update('patient_entry', [
                            'is_photo_aws' => 'failed' 
                        ]);
                 }
                // echo $res['created_at']."<br>"; 
                // echo $uploadedFilePath."<br>";
               }else{
                    $this->db->where('id', $res['id']);
                    $this->db->update('patient_entry', [
                            'is_photo_aws' => 'failed' 
                        ]);
               }
            }
          }
    }

    

    function photo(){
          $this->db->where('is_aws', 'no');
          $this->db->order_by('id', 'ASC');
          $this->db->limit(100);
          $result = $this->db->get('patient_photo')->result_array();
          if($result){
              foreach($result as $res){
               if($res['photo']){ 
               $fileName=$res['photo'];       
               $awsFolder='hiims/patient_photo/'; 
               $uploadedFilePath='https://admin.hiims.in/public/patientPhoto/'.$fileName;
               $deleteFilePath = $_SERVER['DOCUMENT_ROOT'].'/public/patientPhoto/'.$fileName;
               $response=$this->s3buckets->uploadUrlS3Buckets($uploadedFilePath,$awsFolder);
               pre($response);
             
                        if($response->success==1){
                         $imageName = $response->data->fileName;
                            $this->db->where('id', $res['id']);
                            $this->db->update('patient_photo', [
                                    'photo' => $imageName,
                                    'is_aws' => 'yes' 
                                ]);
                            unlink($deleteFilePath);
                        }else{
                            $this->db->where('id', $res['id']);
                            $this->db->update('patient_photo', [
                                    'is_aws' => 'failed' 
                                ]);
                        }
                // echo $res['created_at']."<br>"; 
                // echo $uploadedFilePath."<br>";
               }else{
                    $this->db->where('id', $res['id']);
                    $this->db->update('patient_photo', [
                            'is_aws' => 'failed' 
                        ]);
               }
            }
          }
    }

function consent(){
    $patientID=base64_encode(100250);
    $consentLink=FRONT_WEB_URL.'/desclaimer/patient/'.$patientID;
    $sender = 'HIIMSH';
    //$shortLink=$this->shorturl->generateShortUrl($consentLink,$sender);
     $shortLink='https://j1i.in/SHUDHI/l7M3';
    $patientName='Sandeep Kumar';
    $patientId='JSDB54452022';
    $message="Dear $patientName your registration has been done, unique UHID number is $patientId. Please confirm your consent by clinking on this link $shortLink. Thanks team Hiims.";
    $mobile = 8427619381;
    $tempId=1007554335460818219;
    $response=$this->sendsmslib->sendSmsHiims($mobile, $message,$tempId, $sender);
    pre($response);
    }

   public function check_server_time()
{
    // PHP / Web Server time
    $phpTime = date('Y-m-d H:i:s');

    // PHP timezone
    $phpTimezone = date_default_timezone_get();

    // MySQL server time
    $mysql = $this->db
        ->query("SELECT NOW() AS mysql_time, @@global.time_zone AS global_timezone, @@session.time_zone AS session_timezone")
        ->row_array();

    echo '<pre>';

    echo "PHP / Server Time   : " . $phpTime . PHP_EOL;
    echo "PHP Timezone        : " . $phpTimezone . PHP_EOL;

    echo "MySQL Time          : " . $mysql['mysql_time'] . PHP_EOL;
    echo "MySQL Global TZ     : " . $mysql['global_timezone'] . PHP_EOL;
    echo "MySQL Session TZ    : " . $mysql['session_timezone'] . PHP_EOL;

    echo '</pre>';
    echo date('H:i:s');
    exit;
}

function sforder(){
$this->db->where_in('order_id', [441177333, 441949333, 4420437433]);
    $this->db->where('status','success');
    $result = $this->db->get('saleforce_order_list')->result_array();
    echo $this->db->last_query();
    pre($result); 
    die;
    foreach($result as $res){
         $this->db->where('id', $res['order_id']);
         $this->db->where('(sf_order_id IS NULL OR sf_order_id = 0)', null, false);
         $this->db->update('orders', [
                            'api_source' => 'H2S',
                            'sf_order_id' => $res['saleforce_order_id'],
                            'saleforce_crone' => 'yes'
                        ]);
        echo $res['order_id'].'='.$res['saleforce_order_id']."<br>";                
    }
}

public function panchakarma_service() {
		$branchId = 1;

		$minPrice = 500;
        $maxPrice = 900;
        $step     = 100;

		$productRow = $this->db
            ->select('MAX(CAST(product_id AS UNSIGNED)) AS max_product_id', false)
            ->get('services')
            ->row();

		$nextProductId = ((int) ($productRow->max_product_id ?? 0)) + 1;

		// Existing Panchkarma prices
        $existingPrices = [];

		$existing = $this->db
            ->select('price')
            ->where('branch_id', $branchId)
            ->where('name', 'Panchkarma Services')
            ->get('services')
            ->result();

        foreach ($existing as $row) {
            $existingPrices[(int) $row->price] = true;
        }

		// ksort($existingPrices);
		// pre($existingPrices);exit;

		$insertData = [];
		$nextProdCode = 193;
		for ($price = $minPrice; $price <= $maxPrice; $price += $step) {

            // Already exists — do not touch it
            if (isset($existingPrices[(int) $price])) {
                continue;
            }

            $insertData[] = [
                'branch_id'          => $branchId,
                'product_id'         => (string) $nextProductId,
                'name'               => 'Panchkarma Services',
                'prodcode'           => 'PS-10-' . $nextProdCode,
                'category'           => 'Panchakarma1',
                'sub_category'       => 'Panchakarma',
                'price'              => $price,
                'hsn_code'           => '999311',
                'gst_rate'           => 0,
                's_tax'              => 0,
                'c_tax'              => 0,
                'cess_tax'           => 0,
                'stock_group'        => null,
                'stock_unit'         => null,
                'duration'           => 0,
                'main_category'      => null,
                'barcode_applicable' => 'N',
                'is_active'          => 'Y',
                'is_product_mapped'  => 'Y',
                'is_billing'         => 'Y',
                'created_at'         => date('Y-m-d H:i:s'),
                'updated_at'         => date('Y-m-d H:i:s'),
            ];

            $nextProductId++;
            $nextProdCode++;
        }

        if (!empty($insertData)) {
            $this->db->insert_batch('services', $insertData);
			pre("Done");
			exit;
        }

		pre("No Data");
	}

    public function copy_panchakarma_service()
	{
		$sourceBranchId = 1;

		// Example if called without parameter
		$targetBranchIds = [2, 3, 6, 7, 8, 9, 11, 12, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 28, 33, 36, 38, 42, 43, 46, 50, 51, 55, 65, 71, 73, 74, 75, 76, 77, 79, 80, 81, 82, 84, 87, 88, 89, 91, 95, 100, 104, 106, 107, 111, 112, 113, 115, 116, 117, 119, 120, 122, 123, 124, 127, 128, 130, 139, 141, 142, 144, 147, 151, 153, 155, 156, 157, 160, 162, 163, 166, 167, 169, 171, 172, 177, 178, 182, 183, 184, 185, 186, 187, 190, 191, 193, 197, 199, 201, 202, 203, 207, 209, 212, 214, 218, 219, 220, 221, 222, 223, 224, 225, 226, 228, 230, 231, 232, 233, 236, 238, 240, 241, 242, 243, 245, 246, 247, 248, 249, 250, 251, 253, 254, 255, 256, 257, 258, 259, 260, 261, 262, 263, 264, 266, 267, 268, 269, 271, 272, 273, 274, 275, 276, 278, 279, 280, 281, 282, 283, 284, 285];
		// $targetBranchIds = [275];
		// echo count($targetBranchIds);
		// pre($targetBranchIds);exit;
		

		// Get master services from branch 1
		$masterServices = $this->db
			->where('branch_id', $sourceBranchId)
			->where('name', 'Panchkarma Services')
			->where('category', 'Panchakarma1')
			->order_by('id', 'ASC')
			->get('services')
			->result_array();

		if (empty($masterServices)) {
			echo 'No Panchakarma services found in master branch.';
			return;
		}

		$totalInserted = 0;

		foreach ($targetBranchIds as $targetBranchId) {

			$targetBranchId = (int) $targetBranchId;

			// Invalid target branch
			if ($targetBranchId <= 0 || $targetBranchId == $sourceBranchId) {
				continue;
			}

			// Get existing prices in target branch
			$existingPrices = [];

			$existing = $this->db
				->select('price')
				->where('branch_id', $targetBranchId)
				->where('name', 'Panchkarma Services')
				->where('category', 'Panchakarma1')
				->get('services')
				->result();

			foreach ($existing as $row) {
				$existingPrices[(int) $row->price] = true;
			}

			$insertData = [];

			foreach ($masterServices as $service) {

				$price = (int) $service['price'];

				// Already exists in target branch
				if (isset($existingPrices[$price])) {
					continue;
				}

				// Copy master record
				$service['branch_id'] = $targetBranchId;

				// Don't copy primary key
				unset($service['id']);

				$insertData[] = $service;

				// Prevent duplicate prices within this batch
				$existingPrices[$price] = true;
			}

			// Insert services for this branch
			if (!empty($insertData)) {
				$this->db->insert_batch('services', $insertData);
				$totalInserted += count($insertData);
			}

			echo 'Branch ' . $targetBranchId . ': Inserted ' . count($insertData) . " services.<br>";
		}

		echo '<br><strong>Total inserted: ' . $totalInserted . '</strong>';
	}

     function pendingdischarge(){  
       $userId=$this->session->userdata('id');
       $group_id=$this->session->userdata('group_id');	
       $patient_id=html_escape($this->input->post('patient_id'));
       $data = [
        '166932Z' => '2026-08-12',
        '164483Z' => '2026-08-14',
        '164249Z' => '2026-08-04',
        '164224Z' => '2026-08-04'
    ];

  

	pre($data);
       foreach ($data as $key => $value) {
       $result = $this->db->where('patient_id', $key)->get('patient_discharge')->row_array();
       //pre($result);
       if(empty($result)){               
       $patient=$this->Patient_model->get_patient($key);
       //pre($patient); die;
	   $params = array(
			 'patient_id' => $key,
			 'branch_id' => $patient['branch_id'],
			 'uhid'=> $patient['uhid'],
			 'remark' => "",
			 'discharge_date' => $value,
			 'discharged_by' => 509,
			 'group_id' => 1,
		);
     		 $this->Patient_model->add_patient_discharge($params);
     		 if($patient['status']='active'){
     		 $disParams=array('status'=>'inactive');
     		 $this->Patient_model->update_patient($patient['id'],$disParams);
     		 }
		 echo $patient['uhid']." Discharged Successfuly<br>"; 
        }
       }
	 }

  function sms(){

    $PTID=base64_encode(100250);
    $feedbackLink = FRONT_WEB_URL.'/feedback/discharge_feedback/'.$PTID;
    $sender = 'SHUDHI';
    //$shortLink=$this->shorturl->generateShortUrl($feedbackLink,$sender);
    
    $shortLink='https://j1i.in/SHUDHI/l7M322';
    //$patientName='Sandeep Kumar';
    //$patientId='JSDB54452022';
    $message="Hi, we hope you're doing well and feeling better after discharge. Share feedback: $shortLink. Help: 9583995834 - Jeena Sikho HiiMS";
    //$message="Your treatment invoice is ready. View it here: $shortLink. Wishing you good health and a healthy life ahead - Jeena Sikho HiiMS";
	$mobile = 8528130680;
    //$mobile = 9056024483;
    $tempId=1777179482503394864;
    $result=$this->sendsmslib->sendSmsHiims($mobile, $message, $tempId, $sender);
    // $response = Wp_CampaginMessage::sendMessage([  
    //             'campaignType' => 'feedback', 
	// 			'campaignName' => 'post_discharge_feedback1', 
	// 			'destination' => trim($mobile), 
	// 			'templateParams' =>  [ $shortLink, 9583995834 ]  
	// 		]);
    pre($result);
   }

   function sfregistration(){
    $uhid_array = [JSPN86412026, JSPI6562026, JSDB52682026, JSHA73652025, JSDB52682026, JSSR34232026, MEEJ174152026, MEEJ172412026, JSRC54712026, MEEJ173492026, JSPI6482026, FARD6272026, JSPN76272026, JSJR16512026, JSTS65162026, JSTS65152026, MEEJ172902026, DWDL30962026, MEEJ172842026, JSPI6412026, JSMR10082024, MEEJ172702026, MEEJ159342026, MEEJ159342026, MEEJ172522026, JSNI41782026, JSJB1472024, JSMF1062026, JSBL69552026, JSPI5172026, JSCJ31552026, JSCJ31522026, MEEJ143632026, JSKL57322025, JSJR16322026, MEEJ161052026, JSBP022026, DWDL30802026, MEEJ172162026, MEEJ172072026, MEEJ172032026, FARD19742026, RDCG5362026, MEEJ171802026, MEEJ148732026, MEEJ166972026, MEEJ171522026, MEEJ171432026, FARD16302026, JSDR88612026, NODU83212026, JSTS53162026, JSPC3412026, JSPC3392026, JSVO11242026, JSAS7562026, JSMF2762026, MEEJ147922026, MEEJ147922026, MLND5902025, MEEJ167472026, JSTS53162026, MEEJ168962026, MEEJ168482026, MEEJ168142026, JSTS53162026, MEEJ256332025, JSMA3482026, DWDL24312026, MEEJ149912026, MEEJ151282026, JSJI88342026, FARD21112026, JSRX3392026, FARD21092026, FARD21072026, FARD31872025, MEEJ236972025, JSTS54942026, JSNI41292026, JSPI6132026, JSCJ29122026, JSCJ29132026, FARD20912026, MEEJ165132026, JSSF69512025, JSSF69512025, JSJP22192024, FARD15252026, FARD9322026, JSTS61362026, JSSF69512025, JSSF69512025, JSSF69512025, JSAS18042024, JSPI6042026, JSPI6052026, JSPI6062026, JSAS2252026, JSAS39562026, JSPN74892026, JSTS53162026, JSTS60502026, SFDL66122026, JSVO19282026, JSVO11242026, MEEJ160432026, JSPN79142026, JSRV092026, PVDL4982026, JSVO24152025, DWDL26312026, JSPI5902026, JSCJ26982026, JSPI5842026, JSPI5852026, JSSF70862025, JSCJ26652026, JSPI5822026, JSRV4532024, JSPN76272026, JSPN74642026, JSPN76272026, LCKW14942024, JSBV36192026, JSNI38732026, JSPN75392026, JSCJ25162026, JSPN75572026, JSPN75492026, JSPN75372026, JSPN75352026, JSPN75342026, JSPN75322026, JSPN75292026, JSPN75172026, JSPN75152026, JSPN74962026, JSPN74892026, JSPN74842026, JSPN74692026, JSPN74642026, JSPN74622026, JSDB54032026, JSDB54032026, JSMU12942026, DWDL26672026, JSMU12942026, JSMU12942026, JSVO8692026, JSMF1062026, MEEJ147922026, MEEJ147922026, JSJR14002026, MEEJ147922026, JSCJ24312026, MEEJ151012026, MEEJ151022026, MEEJ151012026, MEEJ151012026, MEEJ151022026, DWDL26472026, JSCJ23412026, DWDL26312026, DWDL26192026, DWDL26292026, JSPN71942026, JSRV2242024, JSSI16172026, JSPI5512026, DWDL26162026, JSTS53162026, DWDL26122026, DWDL26112026, JSGN85902026, JSNM602022, DWDL25932026, JSNM78682026, JSNM78682026, JSTS53162026, JSTS53162026, JSTS53162026, JSSF23592025, MEEJ141582026, MEEJ141582026, JSPI5242026, JSDB54032026, JSDB54032026, JSPN67462026, MLND2722023, JSNU38732026, MEEJ136612026, JSPI5162026, JSPI5172026, JSMA3482026, JSPI4212026, SLBL43562026, NODU10992026, JSSF24312025, SLBL43562026, SLBL43562026, JSPI5052026, JSPI4972026, JSPI4882026, JSAM55692026, JSDB59862026, JSDB59862026, JSMF2912026, MEEJ136612026, JSPI4762026, JSPI4772026, JSMF1062026, JSSF43312025, JSHA75042026, JSHA75042026, MEEJ230312025, JSHA75042026, JSHA75042026, JSHA75042026, JSHA75042026, LCKW94352026, LCKW94352026, JSSF23592025, JSPI4622026, JSHA75042026, JSDB52682026, JSDB52682026, JSDB52682026, JSHA75042026, JSPI4512026, JSDB54032026, JSDB54032026, JSDB54032026, JSDB54032026, JSRR79192026, JSGN85902026, JSCN8392026, JSSF70862025, JSPN7272026, JSPI3712026, JSNM9912023, JSPI4362026, JSPI4272026, JSPI4262026, JSMA3482026, JSHM9082023, JSPI4212026, JSPI4102026, JSHA72262026, JSPI3992026, JSGN84872026, JSPN44242026, JSNA5042026, JSPI3712026, JSMF1062026, JSSF70912025, JSSF24312025, JSSF19612025, JSSF19692025, JSMF2912026, JSPI3712026, JSNM53122026, JSNM53122026];
    $this->db->select('t1.*');
    $this->db->from('saleforce_registration_list t1');
    $this->db->join(
        "saleforce_registration_list t2",
        "t1.parent_uhid = t2.parent_uhid AND t2.status = 'success'",
        'left'
    );
    $this->db->where('t1.status', 'failed');
    $this->db->where_in('t1.parent_uhid', $uhid_array);
    $this->db->where('t2.parent_uhid IS NULL', null, false);
    $this->db->order_by('t1.id', 'DESC');
    $this->db->group_by('t1.parent_uhid');
    $result = $this->db->get()->result_array();
   pre($result);

  }

    function pincode($orderId){ 
    $order=$this->Order_model->get_order($orderId);
     if(isset($_POST) && count($_POST) > 0){
             $areaID = html_escape($this->input->post('area_id'));
             if($order['area_id']!=$areaID){
             $payloadData = json_decode($order['payload_data']);
             $payloadData->AREA_ID=$areaID;
             $OrderData=array('area_id'=>$areaID,'payload_data'=>json_encode($payloadData));
             $updStatus=$this->Order_model->update_order($orderId,$OrderData);
             $params=array('area_id'=>$areaID);
             $status = $this->db->where('uhid', $order['patient_uhid'])->update('registration', $params);
             echo "order updated successfully";
             }else{
               echo "The Area ID is the same as the selected Area ID.";  
             }
        }else{ 
    if(!empty($order)){
        $result = $this->db->where('pincode',$order['pin_code'])->get('area')->result_array();
        echo  "Area ".$order['patient_uhid']." &nbsp; &nbsp; ".$order['customer_name']."<br>"; 
        echo  "Area ".$order['area']."(".$order['area_id'].")";  
        ?> 
        <br><br>
        <?php echo form_open_multipart('admin/test/pincode/'.$orderId,array("class"=>"form-horizontal")); ?>
        <div class="form-group">
        <select name="area_id"  id="area_id"  class="form-control" required> 
                <option value="">--Select area--</option> 
                <?php 
                for($i=0;$i<count($result);$i++) 
                {  
                ?> 
                <option value="<?=$result[$i]['id']?>"><?=$result[$i]['name']."-".$result[$i]['id']?></option> 
                <?php 
                } 
                ?> 
            </select>
            <button type="submit"  id="submit" class="btn btn-success" ');" onclick="return confirm('Are you sure you want to submit?');">submit</button>
            </div>
            <?php echo form_close(); ?>
        <?php
        //print_r($result);
        }else{
        echo "No order detail found";
      }
    }
  }

  function update_disease() {
    // $data = $this->db->select('id, name, code')->get('disease_master_new')->result_array();
    $data = $this->db->select('id, parent_id, name, code')->get('disease_master_subcategory')->result_array();
    // $data = $this->db->select('id, name, code')->where('status', 'active')->limit(21)->get('diagnosis')->result_array();

    // pre($data);exit;

    $count = $rows = 0;
    $ins = [];
    foreach($data as $d) {
        $ins[] = [
            'name' => $d['name'],
            'parent_id' => $d['parent_id'],
            'type' => 'agent',
            'sort' => $count,
            'code' => $d['code']
        ];
        // $this->db->where('code', $d['code'])->update('diagnosis', ['parent_id' => $d['parent_id']]);
        // $this->db->where('category_code', $d['code'])->update('disease_master_subcategory', ['parent_id' => $d['id']]);
        // $rows += $this->db->affected_rows();
        
        $count++;
    }

    $this->db->insert_batch('diagnosis', $ins);
    $rows = $this->db->affected_rows();

    // echo $count;
    echo $rows;

  }


  function razorpayqr(){
    $url = 'https://api.razorpay.com/v1/payments/qr_codes';
    $keyId     = trim('rzp_live_U2LHdmrTNgrLPR');
    $keySecret = trim('VC4rrONQA4SzWOwQMB5f6Xzf');
    $data = [
        "type" => "upi_qr",
        "name" => "Sandeep",
        "usage" => "single_use",
        "fixed_amount" => true,
        "payment_amount" => 30000,
        "description" => "For Store 1",
        //"customer_id" => "JS_R5se84c5LTOD",
        "close_by" => time() + 3600,
        "notes" => [
            "purpose" => "Test UPI QR Code notes"
        ]
    ];

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_USERPWD => $keyId . ':' . $keySecret,
    CURLOPT_HTTPAUTH => CURLAUTH_BASIC,
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'Accept: application/json'
    ],
    CURLOPT_POSTFIELDS => json_encode($data),
    CURLOPT_CONNECTTIMEOUT => 15,
    CURLOPT_TIMEOUT => 30
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);
echo "HTTP Code: " . $httpCode . "<br>";

if ($curlError) {
    echo "cURL Error: " . $curlError;
} else {
    echo "<pre>";
    print_r(json_decode($response, true));
    echo "</pre>";
}

    


  }

//   public function phpinfo() {
//     echo phpinfo();
//   }
}