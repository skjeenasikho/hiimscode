<?php

 /**
 * Author: Amirul Momenin
 * Desc:Medicine Controller
 *
 */
class Medicine extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url')); 
		$this->load->database();  
		$this->load->model('Medicine_model');
		$this->load->model('Branch_model');
		$this->load->model('Kansoft_api_model');
		if(! $this->session->userdata('validated')){
				redirect('admin/login/index');
		}
       	
    } 
	
    /**
	 * Index Page for this controller.
	 *@param $start - Starting of medicine table's index to get query
	 *
	 */
    function index(){
	    $data['medicine'] = $this->Medicine_model->get_limit_medicine();
	    $data['_view'] = 'clinic/medicine/index';
        $this->load->view('layouts/clinic/body',$data);
    }
	
	 /**
     * Save medicine
	 *@param $id - primary key to update
	 *
     */
    function save($id=-1){   		
		$params = array(
				'branch_id' => html_escape($this->input->post('branch_id')),
				'name' => html_escape($this->input->post('name')),
				'prodcode' => html_escape($this->input->post('prodcode')),
				'category' => html_escape($this->input->post('category')),
				'price' => html_escape($this->input->post('price')),
				'quantity' => html_escape($this->input->post('quantity')),
				'remaining_quantity' => html_escape($this->input->post('quantity')),
				'hsn_code' => html_escape($this->input->post('hsn_code')),
				'gst_rate' => html_escape($this->input->post('gst_rate')),
			);
		 
		 
		$data['id'] = $id;
		//update		
        if(isset($id) && $id>0){
			$data['medicine'] = $this->Medicine_model->get_medicine($id);
            if(isset($_POST) && count($_POST) > 0){  
                $this->Medicine_model->update_medicine($id,$params);
                redirect('clinic/medicine/index');
            }else{
                $data['_view'] = 'clinic/medicine/form';
                $this->load->view('layouts/clinic/body',$data);
            }
        } //save
		else{
			if(isset($_POST) && count($_POST) > 0){   
                $medicine_id = $this->Medicine_model->add_medicine($params);
				if(!empty($medicine_id)){
				$params=array('quantity' => html_escape($this->input->post('quantity')), 'price' => html_escape($this->input->post('price')));	
				$params['medicine_id'] =$medicine_id; 	
                $params['added_by']=$this->session->userdata('id');				
                $result=$this->Medicine_model->add_medicine_stock($params);
				}
                redirect('clinic/medicine/index');
            }else{  
			    $data['medicine'] = $this->Medicine_model->get_medicine(0);
                $data['_view'] = 'clinic/medicine/form';
                $this->load->view('layouts/clinic/body',$data);
            }
		}
        
    } 
	
	/**
     * Details medicine
	 * @param $id - primary key to get record
	 *
     */
	function details($id){
        $data['medicine'] = $this->Medicine_model->get_medicine($id);
		$data['id'] = $id;
        $data['_view'] = 'clinic/medicine/details';
        $this->load->view('layouts/clinic/body',$data);
	}
	
    /**
     * Deleting medicine
	 * @param $id - primary key to delete record
	 *
     */
    function remove($id){
        $medicine = $this->Medicine_model->get_medicine($id);

        // check if the medicine exists before trying to delete it
        if(isset($medicine['id'])){
            $this->Medicine_model->delete_medicine($id);
            redirect('clinic/medicine/index');
        }
        else
            show_error('The medicine you are trying to delete does not exist.');
    }
	
    /**
     * Export medicine
	 * @param $export_type - CSV or PDF type 
     */
	function export($export_type='CSV'){
	  if($export_type=='CSV'){	
		   // file name 
		   $filename = 'medicine_'.date('Ymd').'.csv'; 
		   header("Content-Description: File Transfer"); 
		   header("Content-Disposition: attachment; filename=$filename"); 
		   header("Content-Type: application/csv; ");
		   // get data 
		   $this->db->order_by('id', 'desc');
		   $medicineData = $this->Medicine_model->get_all_medicine();
		   // file creation 
		   $file = fopen('php://output', 'w');
		   $header = array("Id","Branch Id","Product ID","Name","Prodcode","Category","Sub Category","Price","Quantity","Remaining Quantity","HSN Code","GST Rate","S Tax","C Tax","CESS Tax","Barcode Applicable","Is Active","Is Mapped","Created Date","Updated Date"); 
		   fputcsv($file, $header);
		   foreach ($medicineData as $key=>$line){ 
			 fputcsv($file,$line); 
		   }
		   fclose($file); 
		   exit; 
	  }else if($export_type=='Pdf'){
		    $this->db->order_by('id', 'desc');
		    $medicine = $this->db->get('medicine')->result_array();
		   // get the HTML
			ob_start();
			include(APPPATH.'views/clinic/medicine/print_template.php');
			$html = ob_get_clean();
			include(APPPATH."third_party/mpdf60/mpdf.php");					
			$mpdf=new mPDF('','A4'); 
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
			$stylesheet = file_get_contents(APPPATH."third_party/mpdf60/lang2fonts.css");
			$mpdf->WriteHTML($stylesheet,1);
			$mpdf->WriteHTML($html);
			//$mpdf->AddPage();
			$mpdf->Output($filePath);
			$mpdf->Output();
			//$mpdf->Output( $filePath,'S');
			exit;	
	  }
	   
	}
	
	 /**
     * Save medicine
	 *@param $id - primary key to update
	 *
     */
    function add_stock($id=-1){   			
		$params = array(
				'price' => html_escape($this->input->post('price')),
				'quantity' => html_escape($this->input->post('quantity')),
			);
		 
		$data['id'] = $id;
		//update		
        if(isset($id) && $id>0){
			$data['medicine'] = $this->Medicine_model->get_medicine($id);
            if(isset($_POST) && count($_POST) > 0){  
			  if(!empty($data['medicine'])){
                $params['medicine_id'] =$data['medicine']['id']; 	
                $params['added_by']=$this->session->userdata('id');				
                $result=$this->Medicine_model->add_medicine_stock($params);
				if($result){
					
					$newQuantity=$data['medicine']['quantity']+$params['quantity'];
					$newQuantityRem=$data['medicine']['remaining_quantity']+$params['quantity'];
					$newPrice=$params['price'];
					$stock=array('quantity'=>$newQuantity,'remaining_quantity'=>$newQuantityRem,'price'=>$newPrice);
				    $this->Medicine_model->update_medicine($id,$stock);
				}
				 
                redirect('clinic/medicine/index');
			  }
            }else{
                $data['_view'] = 'clinic/medicine/add_stock';
                $this->load->view('layouts/clinic/body',$data);
            }
        } //save
		else{
	        redirect('clinic/medicine/index');
            
		}
        
    } 
	
	
	/**
	 * Pharmacy Dashboard for patient medicine controller.
	 *@param $start - Starting of medicine table's index to get query
	 *
	 */
    function dashboard(){
		$userGroup=$this->session->userdata['group_id'];
	    $data['patient'] = $this->Medicine_model->get_dashboard_patient_medicine();	
        $data['_view'] = 'clinic/medicine/dashboard';
        $this->load->view('layouts/clinic/body',$data);
		
    }
	
	public function branchstock(){
		if(isset($_POST) && count($_POST) > 0){
		   $branchID=html_escape($this->input->post('branch_id'));
		   $updateType = html_escape($this->input->post('update_type'));
  
		  if($updateType=='stock'){
			 $this->Branch_model->updateBranchCurrentStock($branchID);
			 $this->session->set_flashdata('success', 'Stock Updated successfully');
             redirect('clinic/medicine/branchstock');
		  }elseif($updateType=='product'){
			//$this->Branch_model->updateBranchProduct($branchID);
            $this->session->set_flashdata('success', 'Medicine Updated successfully');
            redirect('clinic/medicine/branchstock');
		  }
		  elseif($updateType=='service'){
			//$this->Branch_model->updateBranchService($branchID);
            $this->session->set_flashdata('success', 'Service Updated successfully');
            redirect('clinic/medicine/branchstock');
		  }
		}else{
	     $data['_view'] = 'clinic/medicine/stock_form';
         $this->load->view('layouts/clinic/body',$data);
		}
	}	
	
}
//End of Medicine controller