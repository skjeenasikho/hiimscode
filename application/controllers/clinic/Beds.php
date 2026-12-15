<?php

 /**
 * Author: Amirul Momenin
 * Desc:Disease Controller
 *
 */
class Beds extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url')); 
		$this->load->database();  
		$this->load->model('Room_model');
		$this->load->model('Beds_model');
		if(! $this->session->userdata('validated')){
			redirect('admin/login/index');
		} 
       	
    } 
	
    /**
	 * Index Page for this controller.
	 *@param $start - Starting of disease table's index to get query
	 *
	 */
    function index(){
        $data['beds'] = $this->Beds_model->get_limit_bed();		
        $data['_view'] = 'clinic/beds/index';
        $this->load->view('layouts/clinic/body',$data);
    }
	
	 /**
     * Save room
	 *@param $id - primary key to update
	 *
     */
    function save($id=-1){   		 	
		$params = array(
		'branch_id' => html_escape($this->input->post('branch_id')),
		'floor_id' => html_escape($this->input->post('floor_id')),
		 'room_id' => html_escape($this->input->post('room_id')),
		 'bed_number' => html_escape($this->input->post('bed_number'))
		 );
		 
		$data['id'] = $id;
		//update		
        if(isset($id) && $id>0){
			$data['bed'] = $this->Beds_model->get_bed($id);
		    if(isset($_POST) && count($_POST) > 0){  
                $this->Beds_model->update_bed($id,$params);
				$this->session->set_flashdata('success', 'Bed Updated successfully');
                redirect('clinic/beds/save/'.$id);
            }else{
                $data['_view'] = 'clinic/beds/update_form';
                $this->load->view('layouts/clinic/body',$data);
            }
        } //save
		else{
			if(isset($_POST) && count($_POST) > 0){ 
			    $bedDetails = $this->Beds_model->check_room_bed_exist($params['room_id'],$params['bed_number']);
				if(empty($bedDetails)){
					$roomDetails = $this->Room_model->get_room($params['room_id']);
					$bedCapacity=$roomDetails['bed_capacity'];
					$roomCount = $this->Beds_model->room_beds_count($params['room_id']);
					$totalAddedBeds=$roomCount['booked'] + $roomCount['available'];
					if($totalAddedBeds < $bedCapacity){
					 $bed_id = $this->Beds_model->add_bed($params);
					 $this->session->set_flashdata('success', 'Bed Added successfully');
					 redirect('clinic/beds/save');					
					}else{
					 $this->session->set_flashdata('error', 'Error! No space available for new Bed in this room ');
					 redirect('clinic/beds/save');	
					}
				}else{
					$bedNumber=$bedDetails['bed_number'];
                    $this->session->set_flashdata('error', "Error! Bed Number $bedNumber already added in this room");
					 redirect('clinic/beds/save');
				}					
			    
            }else{  
			    $data['_view'] = 'clinic/beds/form';
                $this->load->view('layouts/clinic/body',$data);
            }
		}
        
    } 
	
	/**
     * Details room
	 * @param $id - primary key to get record
	 *
     */
	function details($id){
        $data['room'] = $this->Room_model->get_room($id);
		$data['id'] = $id;
        $data['_view'] = 'clinic/room/details';
        $this->load->view('layouts/clinic/body',$data);
	}
	
    /**
     * Deleting room
	 * @param $id - primary key to delete record
	 *
     */
    function remove($id){
        $room = $this->Room_model->get_room($id);

        // check if the room exists before trying to delete it
        if(isset($room['id'])){
            $this->Room_model->delete_room($id);
            redirect('clinic/room/index');
        }
        else
            show_error('The room you are trying to delete does not exist.');
    }
	
	/**
     * Search room
	 * @param $start - Starting of room table's index to get query
     */
	function search(){
		if($this->input->post()){		
			$this->session->unset_userdata('room_id');		
			 $room_id =$this->input->post('room_id');
			$_SESSION['room_id'] = $room_id;
			 $branch_id =$this->input->post('branch_id');
			$_SESSION['branch_id'] = $branch_id;
			 $floor_id =$this->input->post('floor_id');
			$_SESSION['floor_id'] = $floor_id;
		}else{		
			$room_id = $_SESSION['room_id'];
			$branch_id = $_SESSION['branch_id'];
			$floor_id = $_SESSION['floor_id'];
		}		
				
		if(!empty($room_id))
        $this->db->where('room_id', $room_id);
	    if(!empty($key)){
     	$this->db->or_like('bed_number', $key, 'both');
	    }
		$this->db->order_by('id', 'desc');		      
        $data['beds'] = $this->db->get('beds')->result_array();
		$db_error = $this->db->error();
		if (!empty($db_error['code'])){
			echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
			exit;
		}	
		$data['room_id'] = $room_id;
		$data['branch_id'] = $branch_id;
		$data['floor_id'] = $floor_id;
		$data['_view'] = 'clinic/beds/index';
        $this->load->view('layouts/clinic/body',$data);
	}
	
    /**
     * Export room
	 * @param $export_type - CSV or PDF type 
     */
	function export($export_type='CSV'){
	  if($export_type=='CSV'){	
		   // file name 
		   $filename = 'disease_'.date('Ymd').'.csv'; 
		   header("Content-Description: File Transfer"); 
		   header("Content-Disposition: attachment; filename=$filename"); 
		   header("Content-Type: application/csv; ");
		   // get data 
		   $this->db->order_by('id', 'desc');
		   $diseaseData = $this->Room_model->get_all_room();
		   // file creation 
		   $file = fopen('php://output', 'w');
		   $header = array("Id","Name","Description","X","Y"); 
		   fputcsv($file, $header);
		   foreach ($diseaseData as $key=>$line){ 
			 fputcsv($file,$line); 
		   }
		   fclose($file); 
		   exit; 
	  }else if($export_type=='Pdf'){
		    $this->db->order_by('id', 'desc');
		    $room = $this->db->get('room')->result_array();
		   // get the HTML
			ob_start();
			include(APPPATH.'views/clinic/room/print_template.php');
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
	 * bed status as per filter.
	 *@param $start - Starting of disease table's index to get query
	 *
	 */
    function status($param){ 
	    $selBranch=$this->uri->segment('5');
	    $data['beds'] = $this->Beds_model->get_bed_status($param,$selBranch);
		if($param=='occupied'){
	     $data['_view'] = 'clinic/beds/beds_occupied';
		}elseif($param=='ready'){
		 $data['_view'] = 'clinic/beds/beds_ready';
        }elseif($param=='cleaning'){
		 $data['_view'] = 'clinic/beds/beds_cleaning';
        }
		
		$this->load->view('layouts/clinic/body',$data);
    }
	
	 /**
	 * bed under cleaning.
	 *@param $start - Starting of disease table's index to get query
	 *
	 */
    function cleaning(){ 
	    $data['beds'] = $this->Beds_model->get_under_cleaning_beds();
		//print_r($data['beds']); die;
		$data['_view'] = 'clinic/beds/under_cleaning_beds';
    	$this->load->view('layouts/clinic/body',$data);
    }
	
	/**
	 * bed under cleaning to available change.
	 *
	 */
	function cleaning_beds_update(){
	  $bed_cleaning_id =html_escape($this->input->post('bed_cleaning_id'));
	  $beds_arry = explode (",", $bed_cleaning_id);	  
	  foreach($beds_arry as $bedID){
	   $params = array(
		 'available' => 'yes',
	   );
	   $this->Beds_model->cleaning_beds_update($bedID,$params);
	  }  
     $db_error = $this->db->error();
	if (!empty($db_error['code'])){
		echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
		exit;
	}	 
	 $this->session->set_flashdata('success', 'Beds Status Updated successfully');
	 redirect('clinic/beds/cleaning/');
	}
	
}
//End of Room controller