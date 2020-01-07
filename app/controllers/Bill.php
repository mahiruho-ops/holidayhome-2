<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Bill extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->lang->load('auth', $this->Settings->user_language);
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters($this->config->item('error_start_delimiter', 'ion_auth'), $this->config->item('error_end_delimiter', 'ion_auth'));
        $this->load->library('ion_auth');
        $this->check_permission();
        $this->upload_path = 'assets/uploads/raise_bill/';
        $this->digital_file_types = 'zip|psd|ai|rar|pdf|doc|docx|xls|xlsx|ppt|pptx|gif|jpg|jpeg|png|tif|txt|application/octet-stream';
        $this->allowed_file_size = '5120';
    }
    public function index()
    {
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $this->data['message'] = $this->session->flashdata('message');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('list-bill'), 'page' => lang('Bill')), array('link' => '#', 'page' => lang('List_Bill')));
        $meta = array('page_title' => lang('List_Bill'), 'bc' => $bc);
        $this->page_construct('bill/list_bill', $meta, $this->data);
    }
    public function Insert_bill()
    {
        $this->form_validation->set_rules('supplier_name', 'Supplier Name', 'required');
        $this->form_validation->set_rules('bill_amount',"Bill Amount",'required');
        if($this->form_validation->run() == true)
        {
            if($this->input->post('add_amount'))
            {
                $add_amount = "Yes";
            }
            else
            {
                $add_amount = "No";
            }
            if($this->input->post('dynamic_bill'))
            {
                $dynamic_bill = "Yes";
            }
            else
            {
                $dynamic_bill = "No";
            }
            $work_order = array(
                'work_order_no'             => $this->input->post('work_order') , 
                'work_order_date'           => $this->sma->fsd($this->input->post('work_order_date')) , 
                'tax_condition'             => $this->input->post('work_order_tax') , 
                'work_order_amount'         => $this->input->post('work_order_amount') , 
                'amount_type'               => $this->input->post('amount_type') , 
                'extra_amount_condition'    => $add_amount , 
                'extra_amount'              => ($this->input->post('ext_work_order_amount')?$this->input->post('ext_work_order_amount'):"0"),
                'dynamic_bill'              => $dynamic_bill , 
                'tender_number'             => $this->input->post('tender_number')?$this->input->post('tender_number'):"" ,
                'tender_date'               => $this->input->post('tender_date')?$this->sma->fsd($this->input->post('tender_date')):"" ,
                'work_completion_date'      => $this->input->post('work_completion_date')?$this->sma->fsd($this->input->post('work_completion_date')):"" ,
                'g_o_no'                    => $this->input->post('g_o_no'),
                'm_b_no'                    => $this->input->post('m_b_no'),
                'supplier_id'               => $this->input->post('supplier_name') , 
                'ward_number'               => $this->input->post('ward_number'),
            );
            if($this->input->post('add_sd'))
            {
                $work_order['add_sd'] = "Yes";
                $work_order['sd_percentage'] = $this->input->post('sd_percentage');
                $work_order['sd_amount'] = $this->input->post('sd_amount');
                $work_order['min_locking_month'] = $this->input->post('min_locking_month');
                $work_order['frequency_instalment'] = $this->input->post('frequency_instalment');
            }
            else
            {
                $work_order['add_sd'] = "No";
            }
            if($this->input->post('add_pwd_bill'))
            {
                $work_order['add_pwd_bill'] = "Yes";
            }
            else
            {
                $work_order['add_pwd_bill'] = "No";
            }
            $bill_data = array(
                'supplier_name'         => $this->input->post('supplier_name') , 
                'supplier_code'         => $this->input->post('supplier_code') , 
                'supplier_bill_no'      => $this->input->post('supplier_bill') , 
                'supplier_bill_date'    => $this->sma->fsd($this->input->post('supplier_bill_date')).date(" H:i:s") , 
                'bill_received_no'      => $this->input->post('received_no') , 
                'bill_received_date'    => $this->sma->fsd($this->input->post('received_date')).date(" H:i:s") ,
                'bill_amount'           => $this->input->post('bill_amount') , 
                'particulars'           => $this->input->post('particulars') , 
                'tax_amount'            => $this->input->post('tax_amount') , 
                'gross_amount'          => $this->input->post('gross_amount') , 
                'remarks'               => $this->input->post('remarks') ,
                'create_date'           => date("Y-m-d H:i:s"), 
                'create_date'           => date('Y-m-d H:i:s'),
            );
            $number_of_files_uploaded = count($_FILES['bill_files']['name']);
            if($number_of_files_uploaded > 0)
            {
                for($i = 0; $i < $number_of_files_uploaded; $i++){
                    $_FILES['file']['name']     = $_FILES['bill_files']['name'][$i];
                    $_FILES['file']['type']     = $_FILES['bill_files']['type'][$i];
                    $_FILES['file']['tmp_name'] = $_FILES['bill_files']['tmp_name'][$i];
                    $_FILES['file']['error']     = $_FILES['bill_files']['error'][$i];
                    $_FILES['file']['size']     = $_FILES['bill_files']['size'][$i];
                    
                    // Load and initialize upload library
                    $config['upload_path'] = $this->upload_path;
                    $config['allowed_types'] = $this->digital_file_types;
                    $config['max_size'] = $this->allowed_file_size;
                    $config['overwrite'] = false;
                    $config['encrypt_name'] = true;
                    $this->load->library('upload', $config);
                    $this->upload->initialize($config);
                    
                    // Upload file to server
                    if($this->upload->do_upload('file')){
                        // Uploaded file data
                        $fileData = $this->upload->data();
                        $raise_bill_file[$i]['raise_bill_file'] = $fileData['file_name'];
                        $raise_bill_file[$i]['create_date'] = date("Y-m-d H:i:s");
                    }
                }
            }
        }
        if($this->form_validation->run() == true)
        {
            $id = $this->Bill_Model->Insert_raisebill($work_order,$bill_data,$raise_bill_file);
            $this->session->set_flashdata('message', "Bill ( ".$id." ) Inserted Successfully ! ");
            redirect($_SERVER["HTTP_REFERER"]);
        }
        else
        {
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['message'] = $this->session->flashdata('message');
            $this->data['sel_party'] = $this->Party_model->select_all_party();
            $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('bank'), 'page' => lang('Bill')), array('link' => '#', 'page' => lang('Add_Raise_Bill')));
            $meta = array('page_title' => lang('Add_Raise_Bill'), 'bc' => $bc);
            $this->page_construct('bill/create_raise_bill', $meta, $this->data);
        }
    }
    public function Update_raise_bill($id)
    {
        $this->form_validation->set_rules('supplier_name', 'Supplier Name', 'required');
        $this->form_validation->set_rules('bill_amount',"Bill Amount",'required');
        if($this->form_validation->run() == true)
        {
            if($this->input->post('add_amount'))
            {
                $add_amount = "Yes";
            }
            else
            {
                $add_amount = "No";
            }
            if($this->input->post('dynamic_bill'))
            {
                $dynamic_bill = "Yes";
            }
            else
            {
                $dynamic_bill = "No";
            }
            $work_order = array(
                'work_order_no'             => $this->input->post('work_order') , 
                'work_order_date'           => $this->sma->fsd($this->input->post('work_order_date')) , 
                'tax_condition'             => $this->input->post('work_order_tax') , 
                'work_order_amount'         => $this->input->post('work_order_amount') , 
                'amount_type'               => $this->input->post('amount_type') , 
                'extra_amount_condition'    => $add_amount , 
                'extra_amount'              => ($this->input->post('ext_work_order_amount')?$this->input->post('ext_work_order_amount'):"0"),
                'dynamic_bill'              => $dynamic_bill , 
                'tender_number'             => $this->input->post('tender_number')?$this->input->post('tender_number'):"" ,
                'tender_date'               => $this->input->post('tender_date')?$this->sma->fsd($this->input->post('tender_date')):"" ,
                'work_completion_date'      => $this->input->post('work_completion_date')?$this->sma->fsd($this->input->post('work_completion_date')):"" ,
                'g_o_no'                    => $this->input->post('g_o_no'),
                'm_b_no'                    => $this->input->post('m_b_no'),
                'supplier_id'               => $this->input->post('supplier_name') , 
                'ward_number'               => $this->input->post('ward_number'),
            );
            if($this->input->post('add_sd'))
            {
                $work_order['add_sd'] = "Yes";
                $work_order['sd_percentage'] = $this->input->post('sd_percentage');
                $work_order['sd_amount'] = $this->input->post('sd_amount');
                $work_order['min_locking_month'] = $this->input->post('min_locking_month');
                $work_order['frequency_instalment'] = $this->input->post('frequency_instalment');
            }
            else
            {
                $work_order['add_sd'] = "No";
            }
            if($this->input->post('add_pwd_bill'))
            {
                $work_order['add_pwd_bill'] = "Yes";
            }
            else
            {
                $work_order['add_pwd_bill'] = "No";
            }
            $work_order_id = $this->input->post('work_order_id');
            $uploaded_Work_order_files = $this->input->post('uploaded_Work_order_files');
            $bill_data = array(
                'supplier_name'         => $this->input->post('supplier_name') , 
                'supplier_code'         => $this->input->post('supplier_code') , 
                'supplier_bill_no'      => $this->input->post('supplier_bill') , 
                'supplier_bill_date'    => $this->sma->fsd($this->input->post('supplier_bill_date')).date(" H:i:s") , 
                'bill_received_no'      => $this->input->post('received_no') , 
                'bill_received_date'    => $this->sma->fsd($this->input->post('received_date')).date(" H:i:s") ,
                'bill_amount'           => $this->input->post('bill_amount') , 
                'particulars'           => $this->input->post('particulars') , 
                'tax_amount'            => $this->input->post('tax_amount') , 
                'gross_amount'          => $this->input->post('gross_amount') , 
                'remarks'               => $this->input->post('remarks') ,
                'work_order_no'         => $this->input->post('work_order') ,
                'create_date'           => date("Y-m-d H:i:s"), 
                'create_date'           => date('Y-m-d H:i:s'),
            );
            // die();
            $uploaded_raise_bill_files = $this->input->post("uploaded_raise_bill_files");
            $number_of_files_uploaded = count($_FILES['bill_files']['name']);
            //  Start Bill File Uploaded //
            for($i = 0; $i < $number_of_files_uploaded; $i++)
            {
                $_FILES['file']['name']     = $_FILES['bill_files']['name'][$i];
                $_FILES['file']['type']     = $_FILES['bill_files']['type'][$i];
                $_FILES['file']['tmp_name'] = $_FILES['bill_files']['tmp_name'][$i];
                $_FILES['file']['error']     = $_FILES['bill_files']['error'][$i];
                $_FILES['file']['size']     = $_FILES['bill_files']['size'][$i];
                if($_FILES['file']['name']!='')
                {
                    // Load and initialize upload library
                    $config['upload_path'] = $this->upload_path;
                    $config['allowed_types'] = $this->digital_file_types;
                    $config['max_size'] = $this->allowed_file_size;
                    $config['overwrite'] = false;
                    $config['encrypt_name'] = true;
                    $this->load->library('upload', $config);
                    $this->upload->initialize($config);
                    // Upload file to server
                    if($this->upload->do_upload('file')){
                        // Uploaded file data
                        $fileData = $this->upload->data();
                        $raise_bill_file[$i]['raise_bill_file'] = $fileData['file_name'];
                        $raise_bill_file[$i]['create_date'] = date("Y-m-d H:i:s");
                    }
                }
            }
            // End Bill File Uploaded //
        }
        if($this->form_validation->run() == true)
        {
            $id = $this->Bill_Model->Edit_raise_bill($id,$bill_data,$uploaded_raise_bill_files,$raise_bill_file,$work_order,$work_order_id,$uploaded_Work_order_files);
            $this->session->set_flashdata('message', "Bill ( ".$id." ) Updated Successfully ! ");
            redirect(base_url('list-bill'));
        }
        else
        {
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['message'] = $this->session->flashdata('message');
            $this->data['sel_party'] = $this->Party_model->select_all_party();
            $this->data['sel_bill'] = $this->Bill_Model->select_update_raise_bill_id($id);
            // print_r("<pre>");
            // print_r($this->data['sel_bill']);
            // die();
            $this->data['id'] = $id;
            $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('bank'), 'page' => lang('Bill')), array('link' => '#', 'page' => lang('Edit_Raise_Bill')));
            $meta = array('page_title' => lang('Edit_Raise_Bill'), 'bc' => $bc);
            $this->page_construct('bill/edit_raise_bill', $meta, $this->data);
        }
    }
    public function Change_bill_status($id)
    {
    	$this->form_validation->set_rules('status', 'Status', 'required');
    	$this->form_validation->set_rules('comment', 'Comment', 'required');
        if($this->form_validation->run() == true)
        {
        	$bill_status = array(
                'bill_id'       => $id ,
                'status'        => $this->input->post('status') ,
                'comment'		=> $this->input->post('comment'),
                'create_date'   => date("Y-m-d H:i:s"),
                'create_user'   => $this->session->userdata('user_id'),     
            );
        }
        if($this->form_validation->run() == true && $this->Bill_Model->Insert_bill_status($bill_status,$id))
        {
            $this->session->set_flashdata('message', "Bill Status Change Successfully ! ");
            redirect($_SERVER["HTTP_REFERER"]);
        }
        else
        {
            $this->data['id'] = $id;
            $this->data['comment'] = array('name' => 'comment',
                    'id' => 'comment',
                    'type' => 'textarea',
                    'class' => 'form-control',
                    'required' => 'required',
                    'value' => $this->form_validation->set_value('comment'),
                );
            $this->data['sel_status'] = $this->Bill_Model->Select_bill_status($id);
            $this->data['modal_js'] = $this->site->modal_js();
            $this->load->view($this->theme . 'bill/bill_status', $this->data);
        }
    }
    public function View_raise_bill($id)
    {
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $this->data['message'] = $this->session->flashdata('message');
        $this->data['sel_bill'] = $this->Bill_Model->select_raise_bill_id($id);
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('bank'), 'page' => lang('Bill')), array('link' => '#', 'page' => lang('View_Raise_Bill')));
        $meta = array('page_title' => lang('View_Raise_Bill'), 'bc' => $bc);
        $this->page_construct('bill/view_raise_bill', $meta, $this->data);
    }
    public function check_bill($id)
    {
        $this->form_validation->set_rules('pay_now', 'Pay Amount', 'required');
        if($this->form_validation->run() == true)
        {
            $pay_data = array(
                'raise_bill'            => $id,
                'pay_amount'            => $this->input->post('pay_now') , 
                'current_pay_amount'    => $this->input->post('current_pay_amount'),
                'create_user'           => $this->session->userdata('user_id'),
                'create_date'           => date("Y-m-d H:i:s"),
                'remarks'               => $this->input->post('remarks'),
            );
            $sd_deduction_amount = $this->input->post('sd_amount_deduct');
        }
        if($this->form_validation->run() == true && $this->Bill_Model->Insert_verify_bill($pay_data,$id,$sd_deduction_amount))
        {
            $this->session->set_flashdata('message', "Bill (".$id.") has been Appreoved Successfully ! ");
            if($this->input->post('add_pwd_bill')=="No")
            {
                redirect('list-verify');
            }
            if($this->input->post('add_pwd_bill')=='Yes')
            {
                redirect('list-apv-pwd-bill');
            }
        }
        else
        {
            $this->data['id'] = $id;
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['message'] = $this->session->flashdata('message');
            $this->data['sel_scheme'] = $this->Scheme_model->get_scheme_dtl();
            $this->data['sel_deduction'] = $this->Deduction_model->select_deduction();
            $this->data['sel_bill'] = $this->Bill_Model->select_raise_bill_id($id);
            $this->data['sel_previous_bill'] = $this->Bill_Model->select_previous_bill_by_supplier_id($this->data['sel_bill']->supplier_name);
            $this->data['sel_bill_status'] = $this->Bill_Model->Select_raise_bill_status($id);
            $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('bank'), 'page' => lang('Bill')), array('link' => '#', 'page' => lang('Add_Verify_Bill')));
            $meta = array('page_title' => lang('Verify_Bill'), 'bc' => $bc);
            $this->page_construct('bill/verify_bill', $meta, $this->data);
        }
    }
    public function Verify()
    {
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $this->data['message'] = $this->session->flashdata('message');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('list-verify'), 'page' => lang('Approve Bill')), array('link' => '#', 'page' => lang('List_Approve_Bill')));
        $meta = array('page_title' => lang('List_Approve_Bill'), 'bc' => $bc);
        $this->page_construct('bill/list_verify_bill', $meta, $this->data);
    }
    public function Future_pay($id)
    {
        $check_update_permission = $this->Bill_Model->Bill_update_permission($id);
        if($check_update_permission=="No")
        {
            $this->session->set_flashdata('error', "This Bill (".$id.") is Full paid ! ");
            redirect("list-verify");
        }
        $this->form_validation->set_rules('pay_now', 'Pay Amount', 'required');
        if($this->form_validation->run() == true)
        {
            $pay_data = array(
                'raise_bill'            => $id,
                'pay_amount'            => $this->input->post('pay_now') , 
                'current_pay_amount'    => $this->input->post('current_pay_amount'),
                'create_user'           => $this->session->userdata('user_id'),
                'create_date'           => date("Y-m-d H:i:s"),
            );
        }
        if($this->form_validation->run() == true && $this->Bill_Model->Insert_verify_bill($pay_data,$id))
        {
            $this->session->set_flashdata('message', "Bill (".$id.") has been Re Pay Successfully ! ");
            redirect(base_url('list-verify'));
        }
        else
        {
            $this->data['id'] = $id;
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['message'] = $this->session->flashdata('message');
            $this->data['sel_deduction'] = $this->Deduction_model->select_deduction();
            $this->data['sel_bill'] = $this->Bill_Model->select_raise_bill_id($id);
            $this->data['sel_pay_amount'] = $this->Bill_Model->Select_bill_pay_id($id);
            $this->data['sel_scheme'] = $this->Scheme_model->get_scheme_dtl();
            $this->data['sel_bill_status'] = $this->Bill_Model->Select_raise_bill_status($id);
            $this->data['sel_previous_bill'] = $this->Bill_Model->select_previous_bill_by_supplier_id($this->data['sel_bill']->supplier_name);
            $this->data['sel_allot_scheme'] = $this->Scheme_model->get_allot_scheme_dtl($this->data['sel_bill']->work_order_id,$this->data['sel_bill']->work_order_no,$this->data['sel_bill']->supplier_name);
            $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('bank'), 'page' => lang('Bill')), array('link' => '#', 'page' => lang('Add_Verify_Bill')));
            $meta = array('page_title' => lang('Verify_Bill'), 'bc' => $bc);
            $this->page_construct('bill/re_pay_bill', $meta, $this->data);
        }
    }
    public function Issue_cheque_list($id)
    {
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $this->data['message'] = $this->session->flashdata('message');
        $this->data['modal_js'] = $this->site->modal_js();
        $this->data['id'] = $id;
        $this->data['sel_pay'] = $this->Bill_Model->Select_payment($id);
        $this->load->view($this->theme . 'bill/cheque_issue_list', $this->data);
    }
    public function Generate_Multiple_Cheque()
    {
        $id = $this->input->get('val');
        $permission = $this->Bill_Model->check_vendor_detail($id);
        if($permission==='false')
        {
            $this->session->set_flashdata('error', "Please select same vendor and same bank account");
            echo '<script type="text/javascript">window.location.href="list-verify";</script>';
        }
        if($permission == 'true')
        {
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['message'] = $this->session->flashdata('message');
            $this->data['sel_cheque'] = $this->Bill_Model->select_single_cheque($id);
            $this->data['id'] = $id;
            $this->data['modal_js'] = $this->site->modal_js();
            $this->load->view($this->theme . 'bill/cheque_generate_single', $this->data);
        }
    }
    public function Generate_Single_Cheque()
    {
        $this->form_validation->set_rules('cheque_number', 'Cheque Number', 'required');
        if($this->form_validation->run() == true){
            $data = array(
                'verify_scheme_id'      => $this->input->post('verify_scheme_id') , 
                'raise_bill'            => $this->input->post('raise_bill') , 
                'verify_bill'           => $this->input->post('verify_bill') , 
                'allotment_scheme_id'   => $this->input->post('allotment_scheme_id') , 
                'allotment_id'          => $this->input->post('allotment_id') , 
                'bill_number'           => $this->input->post('bill_number') , 
                'supplier_bill_no'      => $this->input->post('supplier_bill_no') , 
                'party_name'            => $this->input->post('party_name') , 
                'scheme_name'           => $this->input->post('scheme_name') , 
                'account_no'            => $this->input->post('account_no') , 
                'pay_amount'            => $this->input->post('pay_amount') , 
                'cheque_number'         => $this->input->post('cheque_number') , 
                'supplier_id'           => $this->input->post('supplier_id'),
                'create_date'           => date("Y-m-d H:i:s"),
                'status'                => 'Not Delivered',
            );
        }
        if($this->form_validation->run() == true && $this->Bill_Model->Generate_single_Cheque_Details($data,$id))
        {
            $this->session->set_flashdata('message', "Cheque Generated Successfully ID of ".$id." ! ");
            redirect(base_url('list-verify'));
        }
        else
        {
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['message'] = $this->session->flashdata('message');
            $this->data['sel_cheque'] = $this->Bill_Model->select_single_cheque($id);
            // $this->data['id'] = $id;
            $this->data['modal_js'] = $this->site->modal_js();
            $this->load->view($this->theme . 'bill/cheque_generate_single', $this->data);
        }
    }
    public function Generate_Cheque($id)
    {
        $this->form_validation->set_rules('cheque_number[]', 'Cheque Number', 'required');
        if($this->form_validation->run() == true)
        {
            foreach ($this->input->post('cheque_number') as $key => $value) 
            {
                $data[] = array(
                    'verify_scheme_id'      => $this->input->post('verify_scheme_id')[$key] , 
                    'raise_bill'            => $this->input->post('raise_bill')[$key] , 
                    'verify_bill'           => $this->input->post('verify_bill')[$key] , 
                    'allotment_scheme_id'   => $this->input->post('allotment_scheme_id')[$key] , 
                    'allotment_id'          => $this->input->post('allotment_id')[$key] , 
                    'bill_number'           => $this->input->post('bill_number')[$key] , 
                    'supplier_bill_no'      => $this->input->post('supplier_bill_no')[$key] , 
                    'party_name'            => $this->input->post('party_name')[$key] , 
                    'scheme_name'           => $this->input->post('scheme_name')[$key] , 
                    'account_no'            => $this->input->post('account_no')[$key] , 
                    'pay_amount'            => $this->input->post('pay_amount')[$key] , 
                    'cheque_number'         => $this->input->post('cheque_number')[$key] , 
                    'supplier_id'			=> $this->input->post('supplier_id')[$key],
                    'create_date'			=> date("Y-m-d H:i:s"),
                    'status'                => 'Not Delivered',
                );
            }
        }
        if($this->form_validation->run() == true && $this->Bill_Model->Generate_Cheque_Details($data,$id))
        {
            $this->session->set_flashdata('message', "Cheque Generated Successfully ID of ".$id." ! ");
            redirect(base_url('list-verify'));
        }
        else
        {
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['message'] = $this->session->flashdata('message');
            $this->data['modal_js'] = $this->site->modal_js();
            $this->data['id'] = $id;
            $this->data['sel_cheque'] = $this->Bill_Model->Select_Cheque($id);
            $this->load->view($this->theme . 'bill/cheque_generate', $this->data);
        }
    }
    public function cheque()
    {
    	$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $this->data['message'] = $this->session->flashdata('message');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('list-cheque'), 'page' => lang('Cheque')), array('link' => '#', 'page' => lang('List_Cheque')));
        $meta = array('page_title' => lang('List_Cheque'), 'bc' => $bc);
        $this->page_construct('bill/list_cheque', $meta, $this->data);
    }
    public function Deliver_Cheque()
    {
        if(isset($_REQUEST['Print_cheque']))
        {
            $val = $this->input->post('val');
            $first_supplier_account = '';
            $condition='';
            if($this->input->post('val'))
            {
                foreach ($this->input->post('val') as $key => $value) 
                {
                    $query = $this->db->get_where('cheque_generate',array('cg_id' => $value))->row();
                    if($key==0)
                    {
                        $first_supplier_id = $query->account_no;
                    }
                    if($first_supplier_id!=$query->account_no)
                    {
                        $this->session->set_flashdata('error', "Please Select Same Bank Account for Multiple Cheque printing ! ");
                        redirect($_SERVER["HTTP_REFERER"]);
                    }
                }
            }
            $this->data['sel_cheque'] = $this->Bill_Model->select_multiple_cheque($val);
            $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('bank'), 'page' => lang('Bill')), array('link' => '#', 'page' => lang('Add_Verify_Bill')));
            $meta = array('page_title' => lang('Verify_Bill'), 'bc' => $bc);
            $this->page_construct('bill/print_cheque', $meta, $this->data);
        }
        elseif(isset($_REQUEST['Deliver_cheque']))
        {
        	if($this->input->post('val')!='')
        	{
        		foreach ($this->input->post('val') as $key => $value) 
                {
                    $query = $this->db->get_where('cheque_generate',array('cg_id' => $value))->row();
                    if($key==0)
                    {
                        $first_supplier_id = $query->supplier_id;
                    }
                    if($query->status==='Not Delivered')
                    {
                    }
                    else
                    {
                    	$this->session->set_flashdata('error', "Please Select only Not Delivered cheque ! ");
	                        redirect($_SERVER["HTTP_REFERER"]);
                    }
                }
                $this->Grant_deliver_cheque($this->input->post('val'));
        	}
        	else
        	{
        		$this->session->set_flashdata('error', "Please Select any ! ");
        		redirect($_SERVER["HTTP_REFERER"]);
        	}          
        }
        else
        {
        	redirect('list-cheque');
        }
    }
    public function Grant_deliver_cheque($id)
    {
    	if(isset($_REQUEST['submit']))
    	{
            $val = $this->input->post('val');
            $id = $this->input->post('val');
    		$this->form_validation->set_rules('party_name', 'Cheque Number', 'required');
    		$this->form_validation->set_rules('contact_person_name', 'Contact Person Name', 'required');
            $this->form_validation->set_rules('contact_no', 'Contact Number', 'required');
            $this->form_validation->set_rules('contact_person_id', 'Contact Person Id', 'required');
	        if($this->form_validation->run() == true)
	        {
	            $data = array(
	                'party_name' => $this->input->post('party_name') , 
	                'contact_person_name' => $this->input->post('contact_person_name') , 
	                'contact_no' => $this->input->post('contact_no') , 
	                'contact_person_id' => $this->input->post('contact_person_id') , 
	                'deliver_date' => date("Y-m-d H:i:s") , 
                );
	        }
	        if($this->form_validation->run() == true && $this->Bill_Model->Delivered_Cheque($data,$val))
	        {
	            $this->session->set_flashdata('message', "Cheque Delivered Successfully of (".$this->input->post('contact_person_name').") ! ");
	            redirect(base_url('list-cheque'));
	        }
	        else
	        {
	            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
	            $this->data['message'] = $this->session->flashdata('message');
	            $this->data['val'] = $id;
	            $this->data['sel_cheque'] = $this->Bill_Model->select_multiple_cheque($val);
	            $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('bank'), 'page' => lang('Bill')), array('link' => '#', 'page' => lang('Add_Verify_Bill')));
	            $meta = array('page_title' => lang('Verify_Bill'), 'bc' => $bc);
	            $this->page_construct('bill/cheque_deliver', $meta, $this->data);
	        }
    	}
    	else
    	{
            if ($id=="") {
                redirect(base_url('list-cheque'));
            }
            $this->data['id'] = $id;
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['message'] = $this->session->flashdata('message');
            $this->data['val'] = $id;
            $this->data['sel_cheque'] = $this->Bill_Model->select_multiple_cheque($id);
            $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('bank'), 'page' => lang('Bill')), array('link' => '#', 'page' => lang('Add_Verify_Bill')));
            $meta = array('page_title' => lang('Verify_Bill'), 'bc' => $bc);
            $this->page_construct('bill/cheque_deliver', $meta, $this->data);
        }
    }
    public function SD_list()
    {
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $this->data['message'] = $this->session->flashdata('message');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('bank'), 'page' => lang('Bill')), array('link' => '#', 'page' => lang('Add_Verify_Bill')));
        $meta = array('page_title' => lang('Verify_Bill'), 'bc' => $bc);
        $this->page_construct('bill/list_sd', $meta, $this->data);
    }
    public function Pwd_Bill()
    {
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $this->data['message'] = $this->session->flashdata('message');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('list-bill'), 'page' => lang('Bill')), array('link' => '#', 'page' => lang('List_Bill')));
        $meta = array('page_title' => lang('List_Bill'), 'bc' => $bc);
        $this->page_construct('bill/list_pwd_bill', $meta, $this->data);
    }
    public function Pwd_Approved_Bill()
    {
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $this->data['message'] = $this->session->flashdata('message');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('list-verify'), 'page' => lang('Approve Bill')), array('link' => '#', 'page' => lang('List_Approve_Bill')));
        $meta = array('page_title' => lang('List_Approve_Bill'), 'bc' => $bc);
        $this->page_construct('bill/list_pwd_verify_bill', $meta, $this->data);
    }
    public function Insert_SD_Payment($id)
    {
        $this->form_validation->set_rules('party_name', 'Cheque Number', 'required');
        if($this->form_validation->run() == true)
        {
            $data = array(
                'party_name' => $this->input->post('party_name') , 
                'contact_person_name' => $this->input->post('contact_person_name') , 
                'contact_no' => $this->input->post('contact_no') , 
                'contact_person_id' => $this->input->post('contact_person_id') , 
                'deliver_date' => date("Y-m-d H:i:s",strtotime($this->input->post('deliver_date'))) , 
            );
        }
        if($this->form_validation->run() == true && $this->Bill_Model->Delivered_Cheque($data,$val))
        {
            $this->session->set_flashdata('message', "Cheque Delivered Successfully of (".$this->input->post('contact_person_name').") ! ");
            redirect(base_url('list-cheque'));
        }
        else
        {
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['message'] = $this->session->flashdata('message');
            $this->data['id'] = $id;
            $this->data['sel_sd'] = $this->Bill_Model->select_sd_detail($id);
            $this->data['sel_sd_pay'] = $this->Bill_Model->select_sd_pay($id);
            $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('bank'), 'page' => lang('Bill')), array('link' => '#', 'page' => lang('Add_Verify_Bill')));
            $meta = array('page_title' => lang('Verify_Bill'), 'bc' => $bc);
            $this->page_construct('bill/refund_sd', $meta, $this->data);
        }
    }
    public function Insert_Pay_sd($id,$amount,$iteration)
    {
        $this->form_validation->set_rules('cheque_number', 'Cheque Number', 'required');
        if($this->form_validation->run() == true)
        {
            $data = array(
                'work_order_id'     => $id,
                'bank_name'         => $this->input->post('bank_name') , 
                'branch_name'       => $this->input->post('branch_name') , 
                'account_no'        => $this->input->post('account_no') , 
                'amount'            => $this->input->post('pay_amount') , 
                'cheque_no'         => $this->input->post('cheque_number') , 
                'iteration'         => $iteration,
                'status'            => 'Not Delivered' , 
                'create_date'       => date('Y-m-d H:i:s') ,
            );
        }
        if($this->form_validation->run() == true && $this->Bill_Model->Pay_Sd($data,$id))
        {
            $this->session->set_flashdata('message', "Cheque Generated Successfully ID of ".$id." ! ");
            redirect($_SERVER['HTTP_REFERER']);
        }
        else
        {
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['message'] = $this->session->flashdata('message');
            $this->data['modal_js'] = $this->site->modal_js();
            $this->data['id'] = $id;
            $this->data['amount'] = $amount;
            $this->data['iteration'] = $iteration;
            $this->data['sel_bank'] = $this->Bank_Model->select_bank();
            $this->load->view($this->theme . 'bill/pay_sd', $this->data);
        }
    }
    public function View_sd_cheque($id)
    {
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $this->data['message'] = $this->session->flashdata('message');
        $this->data['id'] = $id;
        $this->data['sel_cheque'] = $this->Bill_Model->Select_SD_cheque_id($id);
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('bank'), 'page' => lang('Bill')), array('link' => '#', 'page' => lang('Print SD Cheque')));
        $meta = array('page_title' => lang('Verify_Bill'), 'bc' => $bc);
        $this->page_construct('bill/print_sd_cheque', $meta, $this->data);
    }
    public function Insert_approved($id)
    {
        $this->form_validation->set_rules('approved', 'Approved', 'required');
        if ($this->form_validation->run() == TRUE) 
        {
            $data = array(
                'status'        => $this->input->post('approved') , 
                'create_date'   => date("Y-m-d H:i:s"),
                'create_user'   => $this->session->userdata('user_id'), 
            );
        }
        if ($this->form_validation->run() == TRUE && $this->Bill_Model->Insert_bill_status($data,$id)) 
        {
            $this->session->set_flashdata('message', 'Bill Approved 1st level Successfully !');
            redirect("list-bill");       
        } 
        else 
        {
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['message'] = $this->session->flashdata('message');
            // $this->data['sel_bill'] = $this->Bill_Model->select_raise_bill_id($id);
            $this->data['sel_bill'] = $this->Bill_Model->select_update_raise_bill_id($id);
            $this->data['id'] = $id;
            $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('bank'), 'page' => lang('Bill')), array('link' => '#', 'page' => lang('Add_Raise_Bill')));
            $meta = array('page_title' => lang('Add_Raise_Bill'), 'bc' => $bc);
            $this->page_construct('bill/approved_bill', $meta, $this->data);
        }
    }
}
