<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Bank extends MY_Controller
{

    function __construct()
    {

        parent::__construct();
        $this->lang->load('auth', $this->Settings->user_language);
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters($this->config->item('error_start_delimiter', 'ion_auth'), $this->config->item('error_end_delimiter', 'ion_auth'));
        $this->load->library('ion_auth');
        $this->check_permission();
    }
    public function insert_bank()
    {
        $this->form_validation->set_rules('bank_name', 'Bank Name', 'required');
        if($this->form_validation->run() == true)
        {
            $data = array(
                    'bank_name' => $this->input->post('bank_name') , 
                );   
        }
        if($this->form_validation->run() == true && $this->Bank_Model->insert_bank($data))
        {
            $this->session->set_flashdata('message', "Bank Inserted Successfully ! ");
            redirect($_SERVER["HTTP_REFERER"]);
        }
        else
        {
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['message'] = $this->session->flashdata('message');
            $this->data['user_list'] = $user_list;
            $this->data['modal_js'] = $this->site->modal_js();
            $this->load->view($this->theme . 'bank/create_bank', $this->data);
        }
    }
    public function insert_branch()
    {
        $this->form_validation->set_rules('bank_name', 'Bank Name', 'required');
        $this->form_validation->set_rules('branch_name', 'Branch Name', 'required');
        $this->form_validation->set_rules('ifsc_code', 'IFSC Code', 'required');
        $this->form_validation->set_rules('address', "Address", 'required');
        if($this->form_validation->run() == true)
        {
            $data = array(
                    'bank_name'         => $this->input->post('bank_name') , 
                    'branch_name'       => $this->input->post('branch_name') , 
                    'branch_contact'    => $this->input->post('contact') , 
                    'branch_IFSC_code'  => $this->input->post('ifsc_code') , 
                    'branch_address'    => $this->input->post('address') , 
                );       
        }
        if($this->form_validation->run() == true && $this->Bank_Model->insert_branch($data))
        {
            $this->session->set_flashdata('message', "Branch Inserted Successfully ! ");
            redirect($_SERVER["HTTP_REFERER"]);
        }
        else
        {
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['message'] = $this->session->flashdata('message');
            $this->data['sel_bank'] = $this->Bank_Model->select_bank();
            $this->data['modal_js'] = $this->site->modal_js();
            $this->load->view($this->theme . 'bank/create_branch', $this->data);
        }
    }
    public function insert_account()
    {
        $this->form_validation->set_rules('bank_name', "Bank Name", 'trim|required');
        $this->form_validation->set_rules('branch_name', "Branch Name", 'trim|required');
        $this->form_validation->set_rules('address',"Branch Address",'trim|required');
        $this->form_validation->set_rules('contact',"Contact",'trim|numeric');
        $this->form_validation->set_rules('account_no',"Bank Account No",'trim|required|numeric');
        $this->form_validation->set_rules('name',"Name",'trim|required');
        if ($this->form_validation->run() == true) {
            
            $data = array(
                'bank_name'             => $this->input->post('bank_name') , 
                'branch_name'           => $this->input->post('branch_name') , 
                'address'               => $this->input->post('address') , 
                'contact'               => $this->input->post('contact') , 
                'account_no'            => $this->input->post('account_no') , 
                'account_holder_name'   => $this->input->post('name') , 
            );
        }
        if($this->form_validation->run() == true && $this->Bank_Model->insert_bank_detail($data)){
            $this->session->set_flashdata('message', "Bank Details Inserted Successfully ! ");
            redirect($_SERVER["HTTP_REFERER"]);
        }
        else{

            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['message'] = $this->session->flashdata('message');
            $this->data['sel_bank'] = $this->Bank_Model->select_bank();
            $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('bank'), 'page' => lang('Bank')), array('link' => '#', 'page' => lang('Add_Bank')));
            $meta = array('page_title' => lang('Add_Bank'), 'bc' => $bc);
            $this->page_construct('bank/create_bank_detail', $meta, $this->data);
        }
    }
    public function list_bank_info()
    {
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $this->data['message'] = $this->session->flashdata('message');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('bank'), 'page' => lang('Bank')), array('link' => '#', 'page' => lang('List_Bank')));
        $meta = array('page_title' => lang('List_Bank'), 'bc' => $bc);
        $this->page_construct('bank/list_bank_detail', $meta, $this->data);
    }
    public function edit_bank($id)
    {
        $this->form_validation->set_rules('bank_name', "Bank Name", 'trim|required');
        $this->form_validation->set_rules('branch_name', "Branch Name", 'trim|required');
        $this->form_validation->set_rules('address',"Branch Address",'trim|required');
        $this->form_validation->set_rules('contact',"Contact",'trim|numeric');
        $this->form_validation->set_rules('account_no',"Bank Account No",'trim|required|numeric');
        $this->form_validation->set_rules('name',"Name",'trim|required');
        if ($this->form_validation->run() == true) {
            
            $data = array(
                'bank_name'             => $this->input->post('bank_name') , 
                'branch_name'           => $this->input->post('branch_name') , 
                'address'               => $this->input->post('address') , 
                'contact'               => $this->input->post('contact') , 
                'account_no'            => $this->input->post('account_no') , 
                'account_holder_name'   => $this->input->post('name') , 
            );
        }
        if($this->form_validation->run() == true && $this->Bank_Model->edit_bank_detail($data,$id)){
            $this->session->set_flashdata('message', "Bank Details Updated Successfully ! ");
            redirect(base_url('bank'));
        }
        else{

            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['message'] = $this->session->flashdata('message');
            $this->data['sel_bank'] = $this->Bank_Model->select_bank();
            $this->data['bank_details']=$this->Bank_Model->get_bank_info($id);
            $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('bank'), 'page' => lang('Bank')), array('link' => '#', 'page' => lang('Edit_Bank')));
            $meta = array('page_title' => lang('Edit_Bank'), 'bc' => $bc);
            $this->page_construct('bank/edit_bank_detail', $meta, $this->data);
        }
    }
    public function delete_bank($id)
    {
        $this->Bank_Model->delete_bank($id);
        redirect($_SERVER['HTTP_REFERER']);

    }

    // =============================
    public function insert_dob_details()
    {
        $this->form_validation->set_rules('dt_of_register', 'Date of Register', 'required');
        $this->form_validation->set_rules('dt_of_birth', 'Date of Birth', 'required');
        $this->form_validation->set_rules('sex', 'sex', 'required');


        // $this->form_validation->set_rules('child_name', 'Child Name', 'required');
        // $this->form_validation->set_rules('addrs', 'Address', 'required');
        // $this->form_validation->set_rules('father_name', 'Father Name', 'required');
        // $this->form_validation->set_rules('father_literacy', 'Father Literacy', 'required');
        // $this->form_validation->set_rules('father_occupation', 'Father Occupation', 'required');

        if($this->form_validation->run() == true)
        {
            $data = array(
                    'dt_of_register' => $this->input->post('dt_of_register') ,
                    'dt_of_birth' => $this->input->post('dt_of_birth') ,
                    'sex' => $this->input->post('sex') ,
                    'child_name' => $this->input->post('child_name') ,
                    'birth_place' => $this->input->post('birth_place') ,
                    'addrs' => $this->input->post('addrs') ,
                );   
        }

        echo "<pre>";
        print_r($data);
        die();

        if($this->form_validation->run() == true && $this->Bank_Model->insert_dob_details($data))
        {
            $this->session->set_flashdata('message', "Bank Inserted Successfully ! ");
            redirect($_SERVER["HTTP_REFERER"]);
        }
        else
        {
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['message'] = $this->session->flashdata('message');
            $this->data['user_list'] = $user_list;
            $this->data['modal_js'] = $this->site->modal_js();
            $this->load->view($this->theme . 'bank/create_bank_detail', $this->data);
        }
    }
}
