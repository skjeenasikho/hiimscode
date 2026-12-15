<?php
/**
 * Author: Sandeep Kumar
 * Desc:Branch Model
 */
class Branch_model extends CI_Model
{
	protected $branch = 'branch';
	
    function __construct(){
        parent::__construct();
    }
	
    /** Get branch by id
	 *@param $id - primary key to get record
	 *
     */
    function get_branch($id){
        $result = $this->db->get_where('branch',array('id'=>$id))->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    } 
	
    /** Get all branch
	 *
     */
    function get_all_branch(){
		$this->db->where('branch_status','active');
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('branch')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    
      function get_all_branch_sales_force(){
		//$this->db->where('branch_status','inactive');
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('branch')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	/** Get limit branch
	 *@param $limit - limit of query , $start - start of db table index to get query
	 *
     */
    function get_limit_branch(){
		$this->db->order_by('id', 'desc');
        $result = $this->db->get('branch')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
    /** Count branch rows
	 *
     */
	function get_count_branch(){
       $result = $this->db->from("branch")->count_all_results();
	   $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
    /** function to add new branch
	 *@param $params - data set to add record
	 *
     */
    function add_branch($params){
        $this->db->insert('branch',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }
	
    /** function to update branch
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_branch($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('branch',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	
    /** function to delete branch
	 *@param $id - primary key to delete record
	 *
     */
    function delete_branch($id){
        $status = $this->db->delete('branch',array('id'=>$id));
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
	
		/**
     * Details branch
	 * @param $id - primary key to get record
	 *
     */
	function get_branch_code($branchId){
		$this->db->select('branch_code');
		$this->db->where('id',$branchId);	
	    $this->db->order_by('id', 'desc');
		$this->db->limit(1);
        $result = $this->db->get('branch')->row_array();
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result['branch_code'];	
	}
	
	    /** Get all branch
	 *
     */
    function get_network_list(){
		$this->db->select('branch_ip.*, branch.name as branch_name');
		$this->db->join('branch', 'branch.id=branch_ip.branch_id', 'LEFT'); 
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('branch_ip')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
			/**
     * Details branch
	 * @param $id - primary key to get record
	 *
     */
	function get_network_byid($id){
		$this->db->select('branch_ip.*, branch.name as branch_name');
		$this->db->join('branch', 'branch.id=branch_ip.branch_id', 'LEFT'); 
		$this->db->where('branch_ip.id',$id);			
	    $result = $this->db->get('branch_ip')->row_array();
		//echo $this->db->last_query();
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;	
	}
	
	    /** function to add new branch IP
	 *@param $params - data set to add record
	 *
     */
    function add_network($params){
        $this->db->insert('branch_ip',$params);
        $id = $this->db->insert_id();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $id;
    }
	
	  /** function to update ip network branch
	 *@param $id - primary key to update record,$params - data set to add record
	 *
     */
    function update_network($id,$params){
        $this->db->where('id',$id);
        $status = $this->db->update('branch_ip',$params);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $status;
    }
    
    /**
     * check IP already added to databsae
	 * @param $id - primary key to get record
	 *
     */
	function get_network_by_ipaddress($ip){
		$this->db->where('branch_ip.networkips',$ip);			
	    $result = $this->db->from("branch_ip")->count_all_results();
		//echo $this->db->last_query();
	    $db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;	
	}
	
	function get_clinic_access_branch_list(){
		$getUserBranch=$this->get_clinic_config_access_branch();
		$branchIds=explode(",",$getUserBranch['branch_ids']);
		$this->db->where_in('id',$branchIds);
		//$this->db->where('status', 'active');
		$result = $this->db->get('branch')->result_array();
		//echo "<pre>"; print_r($result);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	
	function get_clinic_config_access_branch(){
		$UserID=$this->session->userdata('id');
		$this->db->where('user_id',$UserID);
	    $result = $this->db->get('user_branch_access')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
	}
	
	 /** Get all clinic branch
	 *
     */
    function get_all_clinic_branch(){
		$this->db->where('branch_status','active');
		$this->db->where('type', 'clinic');
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('branch')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
		 /** Get all panel
	 *
     */
    function get_all_panel(){
        $this->db->where('status','active');
        $this->db->order_by('id', 'asc');
        $result = $this->db->get('panel')->result_array();
		// print_r( $result);
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
    
     function get_api_active_branch(){
		$this->db->where('branch_status','active');
		$this->db->where('status','active');
        $this->db->order_by('id', 'desc');
        $result = $this->db->get('branch')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	
	//get branch current stock bi branch id
 public function updateBranchCurrentStock($branchID){ 
    $data = ['productId'=>0];
	$method= "POST";
	$url = WAREHOUSE_API_URL.'/product/GetCurrentStock';
    /* Init cURL resource */
     $branch = $this->get_branch($branchID);
	 $branch_id=$branchID;
	 $branch_user=trim($branch['branch_user']);
     $user_password=trim($branch['user_password']);
     $branchUser=base64_encode("$branch_user:$user_password");
	 //$branchUser="BRANCH.DERABASSI:123456";
	 $result=$this->warehosue_push_request($url,$method,$data,$branchUser); 
	 $products=json_decode($result);
	  if(!empty($products->data)){
	 	$medicineArray = $this->Kansoft_api_model->get_medicine_by_branch_id($branch_id);
	   foreach($products->data as $product){ 
	    //$medicine = $this->Kansoft_api_model->get_medicine_by_branch_productid($product->productId,$branch_id);
		   $medkey=array_search($product->productId, array_column($medicineArray, 'product_id'));
	       if($product->productId==$medicineArray[$medkey]['product_id']){
		    $params=array();
	    	if($medicineArray[$medkey]['price']!=$product->productPrice){
			 $params['price']=$product->productPrice;
			}
			if($medicineArray[$medkey]['remaining_quantity']!=$product->stockQuantity){
			 $params['quantity']=$product->stockQuantity;
			 $params['remaining_quantity']=$product->stockQuantity;
			}
			if(!empty($params)){
		     $medicine = $this->Kansoft_api_model->update_branch_medicine($product->productId,$branch_id,$params);	
			}
			if($product->barcode_Applicable==true && !empty($product->barcodeDetails)){
				
				$ksBarcodeArray = json_decode(json_encode($product->barcodeDetails), true);
			     $getBarcodeDetails = $this->Kansoft_api_model->get_medicine_barcode_list($product->productId,$branch_id);
				 if(!empty($getBarcodeDetails)){
				 foreach($getBarcodeDetails as $barcodeDetial){
				  $key=array_search($barcodeDetial['barcode'], array_column($ksBarcodeArray, 'barcode'));
                   if(!is_numeric($key)){
				     $barcode=$barcodeDetial['barcode'];	
					 $params=array('status'=>'inactive','patient_medicine_id'=>'0','order_id'=>'0');
				     $this->Kansoft_api_model->update_medicine_status_by_barcode($product->productId,$barcode,$params); 
                    }					 
				   }
				 }
				 if(!empty($product->barcodeDetails)){
				  foreach($product->barcodeDetails as $barcodeDetial){
				   $getBarcode = $this->Kansoft_api_model->get_medicine_barcode($product->productId,$branch_id,$barcodeDetial->barcode);	
				   //echo $getBarcode['barcode']."==".$barcodeDetial->barcode; 
				    if($getBarcode['barcode']==''){
					 $barparams=array();	
					 $barparams['branch_id']=$branch_id;
					 $barparams['product_id']=$product->productId;
					 $barparams['barcode']=$barcodeDetial->barcode;
					 $barcode = $this->Kansoft_api_model->add_medicine_barcode($barparams);
				    }else{
					  if($getBarcode['status']=='inactive'){
						 $params=array('status'=>'active','patient_medicine_id'=>'0','order_id'=>'0');  
                        $this->Kansoft_api_model->update_medicine_status_by_barcode($product->productId,$barcodeDetial->barcode,$params); 
					  }						  
					}
			       } 
				 }
	     }	}
	  }
    }
	}
	
	public function updateBranchProduct($branchID){  
	//$this->Kansoft_api_model->cron_logs("Get All Hospital Product"); 	
    //$allBranch=$this->Kansoft_api_model->get_active_hospital_branch(); 	
  	$data = ['Product'=>'product'];
	$method= "POST";
	$url = WAREHOUSE_API_URL.'/product/GetAllProduct';
    $branch = $this->get_branch($branchID);
    /* Init cURL resource */
      $branch_id=$branchID;
	  $branch_user=trim($branch['branch_user']);
      $user_password=trim($branch['user_password']);
      $branchUser=base64_encode("$branch_user:$user_password");
	  //$branchUser="BRANCH.DERABASSI:123456";
	  $result=$this->warehosue_push_request($url,$method,$data,$branchUser); 
	  $products=json_decode($result);
	  $branchMedicine = $this->Kansoft_api_model->get_medicine_by_branch_id($branch_id);
	 
	  foreach($products->data as $product){  
	    //$medicine = $this->Kansoft_api_model->get_medicine_by_branch_productid($product->producT_ID,$branch_id);
		//print_r($medicine); die;
		$key = array_search($product->producT_ID, array_column($branchMedicine, 'product_id'));
		if(is_numeric($key)){
		 $medicine=$branchMedicine[$key];
		}else{
		 $medicine='';	
		}
		if(empty($medicine)){
		    $params = array(
			'branch_id' => $branch_id,
			'product_id' => $product->producT_ID,
			'name' => $product->producT_NAME,
			'prodcode' => $product->shorT_NAME,
			'price' => $product->producT_PRICE,
			'barcode_applicable' => $product->barcode_Applicable,
			'hsn_code' => $product->hsnCode,
			'category' => $product->category,
			'sub_category' => $product->subCategory,
			'gst_rate' => $product->i_TAX,
			's_tax' => $product->s_TAX,
			'c_tax' => $product->c_TAX,
			'cess_tax' => $product->cesS_TAX,
			'is_active' => $product->iS_ACTIVE,
			'is_product_mapped' => $product->isProductMapped
		   );		
		   $medicine = $this->Kansoft_api_model->add_branch_medicine($params);	
		 }else{
			$params=array(); 
			if($medicine['name']!=$product->producT_NAME){
			 $params['name']=$product->producT_NAME;
			}
            if($medicine['prodcode']!=$product->shorT_NAME){
			 $params['prodcode']=$product->shorT_NAME;
			}			
			if($medicine['price']!=$product->producT_PRICE){
			 $params['price']=$product->producT_PRICE;
			}
			if($medicine['barcode_applicable']!=$product->barcode_Applicable){
			 $params['barcode_applicable']=$product->barcode_Applicable;
			}
			if($medicine['hsn_code']!=$product->hsnCode){
			 $params['hsn_code']=$product->hsnCode;
			}
			if($medicine['category']!=$product->category){
			 $params['category']=$product->category;
			}
			if($medicine['sub_category']!=$product->subCategory){
			 $params['sub_category']=$product->subCategory;
			}
			if($medicine['gst_rate']!=$product->i_TAX){
			 $params['gst_rate']=$product->i_TAX;
			}
			if($medicine['s_tax']!=$product->s_TAX){
			 $params['s_tax']=$product->s_TAX;
			}
			if($medicine['c_tax']!=$product->c_TAX){
			 $params['c_tax']=$product->c_TAX;
			}
			if($medicine['cess_tax']!=$product->cesS_TAX){
			 $params['cess_tax']=$product->cesS_TAX;
			}
	        if($service['is_active']!=$product->iS_ACTIVE){
			 $params['is_active']=$product->iS_ACTIVE;
			}	
		   if($service['is_product_mapped']!=$product->isProductMapped){
			 $params['is_product_mapped']=$product->isProductMapped;
			}
            if(!empty($params)){			
		    $medicine = $this->Kansoft_api_model->update_branch_medicine($product->producT_ID,$branch_id,$params);	
			}		   
		 }
	   
	   }
	
	}
	
	public function updateBranchService($branchID){  
  	$data = ['Product'=>'Service'];
	$method= "POST";
	$url = WAREHOUSE_API_URL.'/product/GetAllProduct';
    $branch = $this->get_branch($branchID);
    /* Init cURL resource */
      $branch_id=$branchID;
	  $branch_user=trim($branch['branch_user']);
      $user_password=trim($branch['user_password']);
      $branchUser=base64_encode("$branch_user:$user_password");
	  //$branchUser="BRANCH.DERABASSI:123456";
	  $result=$this->warehosue_push_request($url,$method,$data,$branchUser); 
	  $products=json_decode($result);
	  $branchService = $this->Kansoft_api_model->get_services_by_branch_id($branch_id);
	  //echo "<pre>";
	  //print_r($products); 
	  foreach($products->data as $product){  
	    //$medicine = $this->Kansoft_api_model->get_medicine_by_branch_productid($product->producT_ID,$branch_id);
		//print_r($medicine); die;
		$key = array_search($product->producT_ID, array_column($branchService, 'product_id'));
		if(is_numeric($key)){
		 $medicine=$branchService[$key];
		}else{
		 $medicine='';	
		}
		if(empty($medicine)){
		    $params = array(
			'branch_id' => $branch_id,
			'product_id' => $product->producT_ID,
			'name' => $product->producT_NAME,
			'prodcode' => $product->shorT_NAME,
			'price' => $product->producT_PRICE,
			'barcode_applicable' => $product->barcode_Applicable,
			'hsn_code' => $product->hsnCode,
			'category' => $product->category,
			'sub_category' => $product->subCategory,
			'gst_rate' => $product->i_TAX,
			's_tax' => $product->s_TAX,
			'c_tax' => $product->c_TAX,
			'cess_tax' => $product->cesS_TAX,
			'is_active' => $product->iS_ACTIVE,
			'is_product_mapped' => $product->isProductMapped
		   );		
		   $medicine = $this->Kansoft_api_model->add_branch_services($params);	
		 }else{
			$params=array(); 
			if($medicine['name']!=$product->producT_NAME){
			 $params['name']=$product->producT_NAME;
			}
            if($medicine['prodcode']!=$product->shorT_NAME){
			 $params['prodcode']=$product->shorT_NAME;
			}			
			if($medicine['price']!=$product->producT_PRICE){
			 $params['price']=$product->producT_PRICE;
			}
			if($medicine['barcode_applicable']!=$product->barcode_Applicable){
			 $params['barcode_applicable']=$product->barcode_Applicable;
			}
			if($medicine['hsn_code']!=$product->hsnCode){
			 $params['hsn_code']=$product->hsnCode;
			}
			if($medicine['category']!=$product->category){
			 $params['category']=$product->category;
			}
			if($medicine['sub_category']!=$product->subCategory){
			 $params['sub_category']=$product->subCategory;
			}
			if($medicine['gst_rate']!=$product->i_TAX){
			 $params['gst_rate']=$product->i_TAX;
			}
			if($medicine['s_tax']!=$product->s_TAX){
			 $params['s_tax']=$product->s_TAX;
			}
			if($medicine['c_tax']!=$product->c_TAX){
			 $params['c_tax']=$product->c_TAX;
			}
			if($medicine['cess_tax']!=$product->cesS_TAX){
			 $params['cess_tax']=$product->cesS_TAX;
			}
	        if($medicine['is_active']!=$product->iS_ACTIVE){
			 $params['is_active']=$product->iS_ACTIVE;
			}	
			if($medicine['is_product_mapped']!=$product->isProductMapped){
			 $params['is_product_mapped']=$product->isProductMapped;
			}
            if(!empty($params)){			
		    $medicine = $this->Kansoft_api_model->update_branch_services($product->producT_ID,$branch_id,$params);	
			}		   
		 }
	   
	   }
	 
	
	}
	
	 public function kansoft_api_request($url=null,$method=null,$data=null,$branchUser=null){ 
		$ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);  
		curl_setopt($ch, CURLOPT_TIMEOUT, 30);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER,true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, array(
				'Content-Type:application/json'
			));
		curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
		curl_setopt($ch, CURLOPT_USERPWD, $branchUser);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
		
		$result=curl_exec($ch);
		curl_close($ch);
		return $result;	
    }

	

	public function get_branch_by_id($branch_id){
        return $this->db->where('id', $branch_id)->get('branch')->row();
    }

	function get_clinic_branch_byuserID($userid){
        $this->db->where('user_id',$userid);
        $this->db->order_by('id', 'desc');
        return $this->db->get('user_branch_access')->row_array();
        
    }
	 /** Get all branch
	 *
     */
    function get_all_branch_tally($search = null)
	{
		$this->db->select('id, branch_user as company_name');
		$this->db->from('branch');
		$this->db->where('branch_status', 'active');

		// ✅ Search filter if provided
		if (!empty($search)) {
			$this->db->like('branch_user', $search);
			//$this->db->where('branch_user', $search);
		}

		$this->db->order_by('id', 'desc');
		$result = $this->db->get()->result_array();

		// ✅ Error handling
		$db_error = $this->db->error();
		if (!empty($db_error['code'])) {
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}

		return $result;
	}

	function validate_branch_user($branchUser,$userPassword){
		$this->db->where('branch_user', $branchUser);
        $this->db->where('user_password', $userPassword);	
        $result = $this->db->get('branch')->row_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }

   public function warehosue_push_request($url=null,$method=null,$data=null,$branchUser=null){
		$ch = curl_init($url);
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
		curl_setopt($ch, CURLOPT_TIMEOUT, 300);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER,true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, array(
				'Content-Type:application/json'
			));
		curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
		curl_setopt($ch, CURLOPT_USERPWD, $branchUser);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
		curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json',
            'Authorization: Basic '.$branchUser
        ));

		$result=curl_exec ($ch);

		curl_close($ch);
		return $result;
    }

	public function updateBranchCurrentStock_warehouse($branchID){ 
        $data = ['productId'=>0];
    	$method= "POST";
    	$url = WAREHOUSE_URL.'/api/product/GetCurrentStock';
        /* Init cURL resource */
         $branch = $this->get_branch($branchID);
    	 $branch_id=$branchID;
    	 $branch_user=trim($branch['branch_user']);
         $user_password=trim($branch['user_password']);
         $branchUser = base64_encode("$branch_user:$user_password");
    	 //$branchUser="BRANCH.DERABASSI:123456";
    	 $result=$this->warehosue_push_request($url,$method,$data,$branchUser); 
    	
    	 $products=json_decode($result);
    	 pre($products); die;
    	
    	
    	  if(!empty($products->data)){
    	 	$medicineArray = $this->Warehouse_api_model->get_medicine_by_branch_id($branch_id);
    	  
    	   foreach($products->data as $product){ 
    	    //$medicine = $this->Kansoft_api_model->get_medicine_by_branch_productid($product->productId,$branch_id);
    		   $medkey=array_search($product->productId, array_column($medicineArray, 'product_id'));
    		   
    	       if($product->productId==$medicineArray[$medkey]['product_id']){
    		    $params=array();
    	    	if($medicineArray[$medkey]['price']!=$product->productPrice){
    			 $params['price']=$product->productPrice;
    			}
    			if($medicineArray[$medkey]['remaining_quantity']!=$product->stockQuantity){
    			 $params['quantity']=$product->stockQuantity;
    			 $params['remaining_quantity']=$product->stockQuantity;
    			}
    			if(!empty($params)){
    		     $medicine = $this->Warehouse_api_model->update_branch_medicine($product->productId,$branch_id,$params);	
    			}
    			if($product->barcode_Applicable==true && !empty($product->barcodeDetails)){
    				
    				$ksBarcodeArray = json_decode(json_encode($product->barcodeDetails), true);
    			     $getBarcodeDetails = $this->Warehouse_api_model->get_medicine_barcode_list($product->productId,$branch_id);
    				 if(!empty($getBarcodeDetails)){
    				 foreach($getBarcodeDetails as $barcodeDetial){
    				  $key=array_search($barcodeDetial['barcode'], array_column($ksBarcodeArray, 'barcode'));
                       if(!is_numeric($key)){
    				     $barcode=$barcodeDetial['barcode'];	
    					 $params=array('status'=>'inactive','patient_medicine_id'=>'0','order_id'=>'0');
    				     $this->Warehouse_api_model->update_medicine_status_by_barcode($product->productId,$barcode,$params); 
                        }					 
    				   }
    				 }
    				 if(!empty($product->barcodeDetails)){
    				  foreach($product->barcodeDetails as $barcodeDetial){
    				   $getBarcode = $this->Warehouse_api_model->get_medicine_barcode($product->productId,$branch_id,$barcodeDetial->barcode);	
    				   //echo $getBarcode['barcode']."==".$barcodeDetial->barcode; 
    				    if($getBarcode['barcode']==''){
    					 $barparams=array();	
    					 $barparams['branch_id']=$branch_id;
    					 $barparams['product_id']=$product->productId;
    					 $barparams['barcode']=$barcodeDetial->barcode;
    					 $barcode = $this->Warehouse_api_model->add_medicine_barcode($barparams);
    				    }else{
    					  if($getBarcode['status']=='inactive'){
    						 $params=array('status'=>'active','patient_medicine_id'=>'0','order_id'=>'0');  
                            $this->Warehouse_api_model->update_medicine_status_by_barcode($product->productId,$barcodeDetial->barcode,$params); 
    					  }						  
    					}
    			       } 
    				 }
    	     }	}
    	  }
        }
	}

	public function updateBranchProduct_warehouse($branchID){  
	//$this->Kansoft_api_model->cron_logs("Get All Hospital Product"); 	
    //$allBranch=$this->Kansoft_api_model->get_active_hospital_branch(); 	
  	$data = ['Product'=>'product'];
	$method= "POST";
	$url = WAREHOUSE_URL.'/api/product/GetAllProduct';
    $branch = $this->get_branch($branchID);
    /* Init cURL resource */
      $branch_id=$branchID;
	  $branch_user=trim($branch['branch_user']);
      $user_password=trim($branch['user_password']);
      $branchUser = base64_encode("$branch_user:$user_password");
	  //$branchUser="BRANCH.DERABASSI:123456";
	  $result=$this->warehosue_push_request($url,$method,$data,$branchUser); 
	  $products=json_decode($result);
	  
	  $branchMedicine = $this->Warehouse_api_model->get_medicine_by_branch_id($branch_id);
	  //echo "<pre>";
	  //print_r($products); 
	  foreach($products->data as $product){  
	    //$medicine = $this->Kansoft_api_model->get_medicine_by_branch_productid($product->producT_ID,$branch_id);
		//print_r($medicine); die;
		$key = array_search($product->producT_ID, array_column($branchMedicine, 'product_id'));
		if(is_numeric($key)){
		 $medicine=$branchMedicine[$key];
		}else{
		 $medicine='';	
		}
		if(empty($medicine)){
		    $params = array(
			'branch_id' => $branch_id,
			'product_id' => $product->producT_ID,
			'name' => $product->producT_NAME,
			'prodcode' => $product->shorT_NAME,
			'price' => $product->producT_PRICE,
			'barcode_applicable' => $product->barcode_Applicable,
			'hsn_code' => $product->hsnCode,
			'category' => $product->category,
			'sub_category' => $product->subCategory,
			'gst_rate' => $product->i_TAX,
			's_tax' => $product->s_TAX,
			'c_tax' => $product->c_TAX,
			'cess_tax' => $product->cesS_TAX,
			'is_active' => $product->iS_ACTIVE,
			'is_product_mapped' => $product->isProductMapped
		   );		
		   $medicine = $this->Warehouse_api_model->add_branch_medicine($params);	
		 }else{
			$params=array(); 
			if($medicine['name']!=$product->producT_NAME){
			 $params['name']=$product->producT_NAME;
			}
            if($medicine['prodcode']!=$product->shorT_NAME){
			 $params['prodcode']=$product->shorT_NAME;
			}			
			if($medicine['price']!=$product->producT_PRICE){
			 $params['price']=$product->producT_PRICE;
			}
			if($medicine['barcode_applicable']!=$product->barcode_Applicable){
			 $params['barcode_applicable']=$product->barcode_Applicable;
			}
			if($medicine['hsn_code']!=$product->hsnCode){
			 $params['hsn_code']=$product->hsnCode;
			}
			if($medicine['category']!=$product->category){
			 $params['category']=$product->category;
			}
			if($medicine['sub_category']!=$product->subCategory){
			 $params['sub_category']=$product->subCategory;
			}
			if($medicine['gst_rate']!=$product->i_TAX){
			 $params['gst_rate']=$product->i_TAX;
			}
			if($medicine['s_tax']!=$product->s_TAX){
			 $params['s_tax']=$product->s_TAX;
			}
			if($medicine['c_tax']!=$product->c_TAX){
			 $params['c_tax']=$product->c_TAX;
			}
			if($medicine['cess_tax']!=$product->cesS_TAX){
			 $params['cess_tax']=$product->cesS_TAX;
			}
	        if($service['is_active']!=$product->iS_ACTIVE){
			 $params['is_active']=$product->iS_ACTIVE;
			}	
		   if($service['is_product_mapped']!=$product->isProductMapped){
			 $params['is_product_mapped']=$product->isProductMapped;
			}
            if(!empty($params)){			
		    $medicine = $this->Warehouse_api_model->update_branch_medicine($product->producT_ID,$branch_id,$params);	
			}		   
		 }
	   
	   }
	
	}


	public function updateBranchService_warehouse($branchID){  
  	$data = ['Product'=>'service'];
	$method= "POST";
	$url = WAREHOUSE_URL.'/api/product/GetAllProduct';
    $branch = $this->get_branch($branchID);
    /* Init cURL resource */
      $branch_id=$branchID;
	  $branch_user=trim($branch['branch_user']);
      $user_password=trim($branch['user_password']);
      $branchUser = base64_encode("$branch_user:$user_password");
	  //$branchUser="BRANCH.DERABASSI:123456";
	  $result=$this->warehosue_push_request($url,$method,$data,$branchUser); 
	  $products=json_decode($result);
	  $branchService = $this->Warehouse_api_model->get_services_by_branch_id($branch_id);
	  //echo "<pre>";
	  //print_r($products); 
	  foreach($products->data as $product){  
	    //$medicine = $this->Kansoft_api_model->get_medicine_by_branch_productid($product->producT_ID,$branch_id);
		//print_r($medicine); die;
		$key = array_search($product->producT_ID, array_column($branchService, 'product_id'));
		if(is_numeric($key)){
		 $medicine=$branchService[$key];
		}else{
		 $medicine='';	
		}
		if(empty($medicine)){
		    $params = array(
			'branch_id' => $branch_id,
			'product_id' => $product->producT_ID,
			'name' => $product->producT_NAME,
			'prodcode' => $product->shorT_NAME,
			'price' => $product->producT_PRICE,
			'barcode_applicable' => $product->barcode_Applicable,
			'hsn_code' => $product->hsnCode,
			'category' => $product->category,
			'sub_category' => $product->subCategory,
			'gst_rate' => $product->i_TAX,
			's_tax' => $product->s_TAX,
			'c_tax' => $product->c_TAX,
			'cess_tax' => $product->cesS_TAX,
			'is_active' => $product->iS_ACTIVE,
			'is_product_mapped' => $product->isProductMapped
		   );		
		   $medicine = $this->Warehouse_api_model->add_branch_services($params);	
		 }else{
			$params=array(); 
			if($medicine['name']!=$product->producT_NAME){
			 $params['name']=$product->producT_NAME;
			}
            if($medicine['prodcode']!=$product->shorT_NAME){
			 $params['prodcode']=$product->shorT_NAME;
			}			
			if($medicine['price']!=$product->producT_PRICE){
			 $params['price']=$product->producT_PRICE;
			}
			if($medicine['barcode_applicable']!=$product->barcode_Applicable){
			 $params['barcode_applicable']=$product->barcode_Applicable;
			}
			if($medicine['hsn_code']!=$product->hsnCode){
			 $params['hsn_code']=$product->hsnCode;
			}
			if($medicine['category']!=$product->category){
			 $params['category']=$product->category;
			}
			if($medicine['sub_category']!=$product->subCategory){
			 $params['sub_category']=$product->subCategory;
			}
			if($medicine['gst_rate']!=$product->i_TAX){
			 $params['gst_rate']=$product->i_TAX;
			}
			if($medicine['s_tax']!=$product->s_TAX){
			 $params['s_tax']=$product->s_TAX;
			}
			if($medicine['c_tax']!=$product->c_TAX){
			 $params['c_tax']=$product->c_TAX;
			}
			if($medicine['cess_tax']!=$product->cesS_TAX){
			 $params['cess_tax']=$product->cesS_TAX;
			}
	        if($medicine['is_active']!=$product->iS_ACTIVE){
			 $params['is_active']=$product->iS_ACTIVE;
			}	
			if($medicine['is_product_mapped']!=$product->isProductMapped){
			 $params['is_product_mapped']=$product->isProductMapped;
			}
            if(!empty($params)){			
		    $medicine = $this->Warehouse_api_model->update_branch_services($product->producT_ID,$branch_id,$params);	
			}		   
		 }
	   
	   }
	 
	
	}

	function get_branch_payu_data($id){
        $this->db->select('payu_mid, payu_salt, payu_key');
		$this->db->where('id',$id);			
	    $result = $this->db->get('branch')->row_array();
	   	$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}
		return $result;
    }
	
	
}
