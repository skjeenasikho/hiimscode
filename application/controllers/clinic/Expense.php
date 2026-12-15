<?php

 /**
 * Author: Amirul Momenin
 * Desc:Expense Controller
 *
 */
class Expense extends CI_Controller{
    function __construct(){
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
		if(! $this->session->userdata('validated')){
				redirect('admin/login/index');
		}  
    } 
	
    /**
	 * Index Page for this controller.
	 *@param $start - Starting of expense table's index to get query
	 *
	 */
    function index(){
        $data['expense'] = $this->Expense_model->get_expense_list();
	    $data['_view'] = 'clinic/expense/index';
        $this->load->view('layouts/clinic/body',$data);
    }
	
	 /**
     * Save expense
	 *@param $id - primary key to update
	 *
     */
    function save($id=-1){ 
     	
		$params = array(
			'branch_id' => html_escape($this->input->post('branch_id')),
			'category' => html_escape($this->input->post('category')),
			'sub_category' => html_escape($this->input->post('sub_category')),
			'title' => html_escape($this->input->post('title')),
			'amount' => html_escape($this->input->post('amount')),
			'bill_number' => html_escape($this->input->post('bill_number')),
			'bill_date' => html_escape($this->input->post('bill_date')),
			'remark' => html_escape($this->input->post('remark')),
			);
		 		 
		$data['id'] = $id;
		//update		
        if(isset($id) && $id>0){
			$data['expense'] = $this->Expense_model->get_expense($id);
            if(isset($_POST) && count($_POST) > 0){   
                $this->Expense_model->update_expense($id,$params);
                redirect('clinic/expense/index');
            }else{
                $data['_view'] = 'clinic/expense/form';
                $this->load->view('layouts/clinic/body',$data);
            }
        } //save
		else{
			if(isset($_POST) && count($_POST) > 0){   
			    $userId=$this->session->userdata('id'); 
			    $params['added_by'] = $userId;
                $expense_id = $this->Expense_model->add_expense($params);
				if($expense_id>0){
				$expenseCategory=$this->Expense_category_model->get_expense_category($params['category']);
				//Admin logs start
				 $todayDate=date('Y-m-d h:i:s');
				 $title=$params['title'];
				 $category=$expenseCategory['category'];
				 $amount=$params['amount'];
				 $branchId=$params['branch_id'];
				 $notes="Admin <b>{{ADMIN_USER_NAME}}</b> has been Added expense to Category:-$category with Expense Title:-<b>{$title}</b> and Amount:-<b>{$amount}</b> created on Date:- {$todayDate}";
				 $logData=array('branch_id'=>$branchId,'log_title'=>'Expense Added','notes'=>$notes);
				 $this->Logs_model->write_logs($logData);
				
                redirect('clinic/expense/index');
				}
            }else{  
			    $data['expense'] = $this->Expense_model->get_expense(0);
                $data['_view'] = 'clinic/expense/form';
                $this->load->view('layouts/clinic/body',$data);
            }
		}
        
    } 
	
	/**
     * Details expense
	 * @param $id - primary key to get record
	 *
     */
	function details($id){
        $data['expense'] = $this->Expense_model->get_expense($id);
		$data['id'] = $id;
        $data['_view'] = 'admin/expense/details';
        $this->load->view('layouts/admin/body',$data);
	}
	
    /**
     * Deleting expense
	 * @param $id - primary key to delete record
	 *
     */
    function remove($id){
        $expense = $this->Expense_model->get_expense($id);

        // check if the expense exists before trying to delete it
        if(isset($expense['id'])){
            $this->Expense_model->delete_expense($id);
            redirect('admin/expense/index');
        }
        else
            show_error('The expense you are trying to delete does not exist.');
    }
	
}
//End of Expense controller