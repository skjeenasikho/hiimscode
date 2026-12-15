<?php

 /**
 * Author: Amirul Momenin
 * Desc:Expense_category Controller
 *
 */
class Expense_category extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url'); 
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->helper(array('cookie', 'url')); 
		$this->load->database();  
		$this->load->model('Expense_category_model');
		if(! $this->session->userdata('validated')){
				redirect('admin/login/index');
		}  
    } 
	
    /**
	 * Index Page for this controller.
	 *@param $start - Starting of expense_category table's index to get query
	 *
	 */
    function index(){
        $data['expense_category'] = $this->Expense_category_model->get_limit_expense_category();
        $data['_view'] = 'clinic/expense_category/index';
        $this->load->view('layouts/clinic/body',$data);
    }
	
	 /**
     * Save expense_category
	 *@param $id - primary key to update
	 *
     */
    function save($id=-1){   		
		
		$params = array(
				'category' => html_escape($this->input->post('category')),
				'parent_category' => html_escape($this->input->post('parent_category')),
				'description' => html_escape($this->input->post('description')),
				);
		 
		 
		$data['id'] = $id;
		//update		
        if(isset($id) && $id>0){
			$data['expense_category'] = $this->Expense_category_model->get_expense_category($id);
            if(isset($_POST) && count($_POST) > 0){   
                $this->Expense_category_model->update_expense_category($id,$params);
                redirect('clinic/expense_category/index');
            }else{
                $data['_view'] = 'clinic/expense_category/form';
                $this->load->view('layouts/clinic/body',$data);
            }
        } //save
		else{
			if(isset($_POST) && count($_POST) > 0){   
                $expense_category_id = $this->Expense_category_model->add_expense_category($params);
                redirect('clinic/expense_category/index');
            }else{  
			    $data['expense_category'] = $this->Expense_category_model->get_expense_category(0);
                $data['_view'] = 'clinic/expense_category/form';
                $this->load->view('layouts/clinic/body',$data);
            }
		}
        
    } 
	
	/**
     * Details expense_category
	 * @param $id - primary key to get record
	 *
     */
	function details($id){
        $data['expense_category'] = $this->Expense_category_model->get_expense_category($id);
		$data['id'] = $id;
        $data['_view'] = 'clinic/expense_category/details';
        $this->load->view('layouts/clinic/body',$data);
	}
	
    /**
     * Deleting expense_category
	 * @param $id - primary key to delete record
	 *
     */
    function remove($id){
        $expense_category = $this->Expense_category_model->get_expense_category($id);

        // check if the expense_category exists before trying to delete it
        if(isset($expense_category['id'])){
            $this->Expense_category_model->delete_expense_category($id);
            redirect('clinic/expense_category/index');
        }
        else
            show_error('The expense_category you are trying to delete does not exist.');
    }
	
}
//End of Expense_category controller