<?php

 /**
 * Author: Amirul Momenin
 * Desc:Groups Controller
 *
 */
class Groups extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url')); 
		$this->load->database();  
		$this->load->model('Groups_model');
		$this->load->library('form_validation');

		if(! $this->session->userdata('validated')){
				redirect('admin/login/index');
		} 
        $userGroupID=$this->session->userdata('group_id');
		$group=array(1,2);
		if (!in_array($userGroupID, $group)) {
			$this->session->set_flashdata('warning', 'No Permission to access this page');
		    redirect('homecontroller/');	
		}		
    } 
	
    /**
	 * Index Page for this controller.
	 *@param $start - Starting of groups table's index to get query
	 *
	 */
    function index(){
        $data['groups'] = $this->Groups_model->get_limit_groups();		
        $data['_view'] = 'admin/groups/index';
        $this->load->view('layouts/admin/body',$data);
    }
	
	 /**
     * Save groups
	 *@param $id - primary key to update
	 *
     */
    function save($id=-1){   	
		$params = array(
				'name' => html_escape($this->input->post('name')),
                'description' => html_escape($this->input->post('description')),
				);		 	 
		$data['id'] = $id;
		//update		
        if(isset($id) && $id>0){
			$data['groups'] = $this->Groups_model->get_groups($id);
            if(isset($_POST) && count($_POST) > 0){   
                $this->form_validation->set_rules('name', 'Name', 'required|callback_name_check');
				if ($this->form_validation->run() == FALSE)
				{
					$data['_view'] = 'admin/groups/form';
					$this->load->view('layouts/admin/body',$data);
				}else{
					$this->Groups_model->update_groups($id,$params);
                	redirect('admin/groups/index');
				}
            }else{
                $data['_view'] = 'admin/groups/form';
                $this->load->view('layouts/admin/body',$data);
            }
        } //save
		else{
			if(isset($_POST) && count($_POST) > 0){   
               $this->form_validation->set_rules('name', 'Name', 'required|is_unique[groups.name]');
				if ($this->form_validation->run() == FALSE)
				{
					$data['groups'] = $this->Groups_model->get_groups($id);
					$data['_view']  = 'admin/groups/form';
					$this->load->view('layouts/admin/body',$data);
	
				}else{
					$groups_id = $this->Groups_model->add_groups($params);
					redirect('admin/groups/index');
				}
            }else{  
			    $data['groups'] = $this->Groups_model->get_groups(0);
                $data['_view'] = 'admin/groups/form';
                $this->load->view('layouts/admin/body',$data);
            }
		}
        
    } 
    
    public function name_check($name) {
		$id = $this->uri->segment(4);
	
		// Check if the name is unique among all records except the one being updated
		$is_unique = $this->Groups_model->is_name_unique_except($name, $id);
	
		if (!$is_unique) {
			$this->form_validation->set_message('name_check', 'The {field} is not unique.');
			return false;
		}
	
		return true;
	}
	
	/**
     * Details groups
	 * @param $id - primary key to get record
	 *
     */
	function details($id){
        $data['groups'] = $this->Groups_model->get_groups($id);
		$data['id'] = $id;
        $data['_view'] = 'admin/groups/details';
        $this->load->view('layouts/admin/body',$data);
	}
	
    /**
     * Deleting groups
	 * @param $id - primary key to delete record
	 *
     */
    function remove($id){
        $groups = $this->Groups_model->get_groups($id);

        // check if the groups exists before trying to delete it
        if(isset($groups['id'])){
            $this->Groups_model->delete_groups($id);
            redirect('admin/groups/index');
        }
        else
            show_error('The groups you are trying to delete does not exist.');
    }
	
    /**
     * Export groups
	 * @param $export_type - CSV or PDF type 
     */
	function export($export_type='CSV'){
	  if($export_type=='CSV'){	
		   // file name 
		   $filename = 'groups_'.date('Ymd').'.csv'; 
		   header("Content-Description: File Transfer"); 
		   header("Content-Disposition: attachment; filename=$filename"); 
		   header("Content-Type: application/csv; ");
		   // get data 
		   $this->db->order_by('id', 'desc');
		   $groupsData = $this->Groups_model->get_all_groups();
		   // file creation 
		   $file = fopen('php://output', 'w');
		   $header = array("Id","Name","Description"); 
		   fputcsv($file, $header);
		   foreach ($groupsData as $key=>$line){ 
			 fputcsv($file,$line); 
		   }
		   fclose($file); 
		   exit; 
	  }else if($export_type=='Pdf'){
		    $this->db->order_by('id', 'desc');
		    $groups = $this->db->get('groups')->result_array();
		   // get the HTML
			ob_start();
			include(APPPATH.'views/admin/groups/print_template.php');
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
}
//End of Groups controller