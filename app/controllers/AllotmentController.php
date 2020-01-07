<?php defined('BASEPATH') OR exit('No direct script access allowed');

class AllotmentController extends MY_Controller
{

    function __construct()
    {

        parent::__construct();
        $this->lang->load('auth', $this->Settings->user_language);
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters($this->config->item('error_start_delimiter', 'ion_auth'), $this->config->item('error_end_delimiter', 'ion_auth'));
        $this->load->library('ion_auth');
        $this->check_permission();
        $this->upload_path = 'assets/uploads/allotment/';
        // $this->thumbs_path = 'assets/uploads/thumbs/';
        // $this->image_types = 'gif|jpg|jpeg|png|tif';
        $this->digital_file_types = 'zip|psd|ai|rar|pdf|doc|docx|xls|xlsx|ppt|pptx|gif|jpg|jpeg|png|tif|txt|application/octet-stream';
        $this->allowed_file_size = '5120';
    }
    public function index()
    {
        
    }
    public function Insert_allotment()
    {
        // $n=20;
        // $sum=0;
        // for($i=1,$j=1;$i<=$n;$i++)
        // {

        // if($i%5==0)
        // {
        // echo $sum." ";
        // $r=$i/5;
        // $j=$i-($r-1);
        // // echo $r.' ';
        // $sum=0;
        // }
        // else
        // {
        // $sum+=$j;
        // echo $j." ";
        // $j++;
        // }
        // }
        // die();
        $this->form_validation->set_rules('allotment_order', 'Allotment/Order', 'required');
        if($this->form_validation->run() == true)
        {
            // echo "<pre>";
            // print_r($_POST);
            // die();
            $data = array(
                    'allot_order'           => $this->input->post('allotment_order') , 
                    'allot_order_date'      => $this->sma->fsd($this->input->post('order_date')).date(" H:i:s") , 
                    'allot_source'          => $this->input->post('source') , 
                    'allot_bank_name'       => $this->input->post('bank_name') , 
                    'allot_branch'       	=> $this->input->post('branch_name') ,
                    'allot_account'       	=> $this->input->post('account_no') ,
                    'allot_payment_mode'    => $this->input->post('payment_mode') , 
                    'allot_payment_ref_no'  => $this->input->post('payemt_ref_no') , 
                    'allot_credit_date'     => $this->sma->fsd($this->input->post('credit_date')).date(" H:i:s") , 
                    'allot_total_amount'    => $this->input->post('amount') ,
                    'parliament_assembly'    => $this->input->post('parliament_assembly') ,
                    'uc_status'    			=> 'Not Generated' , 
                    'scheme_type' 			=> $this->input->post('scheme_type'),
                    'by_transfer' => 'no',
                ); 
            if($_FILES["files"]["error"] != 4)
            {
                $config['upload_path'] = $this->upload_path;
                $config['allowed_types'] = $this->digital_file_types;
                $config['max_size'] = $this->allowed_file_size;
                $config['overwrite'] = false;
                $config['encrypt_name'] = true;
                $this->load->library('upload',$config);
                if($this->upload->do_upload('files'))
                {
                    $data['allot_file']=$this->upload->data('file_name');
                }
            }
        }
        if($this->form_validation->run() == true && $this->Allotment_Model->Insert_allotment($data))
        {
            $this->session->set_flashdata('message', "Allotment Inserted Successfully ! ");
            redirect($_SERVER["HTTP_REFERER"]);
        }
        else
        {
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['scheme']=$this->Scheme_model->get_scheme_dtl_allot();
            $this->data['sel_bank'] = $this->Bank_Model->select_bank();
            $this->data['message'] = $this->session->flashdata('message');
            $bc = array(array('link' => base_url(), 'page' => lang('home')),array('link' => '#', 'page' => lang('Add_Allotment')));
            $meta = array('page_title' => lang('Add_Allotment'), 'bc' => $bc);
            $this->page_construct('allotment/create_allotment', $meta, $this->data);
        }
    }
    public function list_allotment()
    {
        // print_r($this->input->post('val'));
        // print_r($_POST);
        // die();
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $this->data['message'] = $this->session->flashdata('message');
        $this->data['scheme_detail'] = $this->Scheme_model->get_scheme_dtl();
        $this->data['purpose_detail'] = $this->Allotment_Model->get_all_purpose();
        $this->data['fy_detail'] = $this->Allotment_Model->get_all_fy();
        // echo "<pre>";
        // print_r($this->data['purpose_detail']);
        // die();
        $bc = array(array('link' => base_url(),'page' => lang('Home')), array('link' => '#', 'page' => lang('List_allotment')));
        $meta = array('page_title' => lang('List_allotment'), 'bc' => $bc);
        $this->page_construct('allotment/list_allotment', $meta, $this->data);
    }
    public function generate_uc($allotment_id)
    {
        $this->form_validation->set_rules('uc_template', 'Template', 'required');
        if($this->form_validation->run()==true && $this->Allotment_Model->generate_uc($allotment_id))
        {
            // $data=array(
            //     'template_name' => $this->input->post('uc_template'),
            //     'allotment_id' => $allotment_id,
            // );
            // $this->Allotment_Model->generate_uc($allotment_id);
            // $template=$this->Allotment_Model->get_template($uc_id);
            $template=$this->input->post('uc_template');
            redirect(base_url(''.$template.'/'.$allotment_id.'/'.$template));
        }
        else
        {
            $this->data['message'] = $this->session->flashdata('message');
            $this->data['allotment_dtl']=$this->Allotment_Model->get_allotment_info($allotment_id);
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['uc_scheme'] = $this->Allotment_Model->get_alloted_scheme($allotment_id);
            $this->data['id'] = $allotment_id;
            $bc = array(array('link' => base_url(), 'page' => lang('home')),array('link' => '#', 'page' => lang('Generate_Uc')));
            $meta = array('page_title' => lang('Generate_Uc'), 'bc' => $bc);
            $this->page_construct('allotment/generate_uc', $meta, $this->data);
        }
    }
    public function sr_330A($allotment_id=NULL,$template=NULL)
    {
        $this->form_validation->set_rules('scheme_name', 'Scheme Name', 'required');
        if($this->form_validation->run()==true)
        {
            $data=array(
                'allotment_id' => $allotment_id,
                'template_name' => $template,
                'scheme_name' => $this->input->post('scheme_name'),
                'utilization_duration' => $this->input->post('utilization_duration'),
                'order_no' => $this->input->post('order_no'),
                'order_date' => $this->input->post('order_date'),
                'scheme_name2' => $this->input->post('scheme_name2'),
                'utilization_duration2' => $this->input->post('utilization_duration2'),
                'financial_year' => $this->input->post('financial_year'),
                'total_allotment_amount' => $this->input->post('total_allotment_amount'),
                'utilization_duration3' => $this->input->post('utilization_duration3'),
                'financial_year2' => $this->input->post('financial_year2'),
                'previous_year_amount' => $this->input->post('previous_year_amount'),
                'total_scheme_amount' => $this->input->post('total_scheme_amount'),
                'remaining_balance' => $this->input->post('remaining_balance'),
                'total_scheme_amount2' => $this->input->post('total_scheme_amount2'),
                'total_utilised_amount' => $this->input->post('total_utilised_amount'),
                'margin_amount' => $this->input->post('margin_amount'),
            );
        }
        if($this->form_validation->run()==true && $this->Allotment_Model->insert_uc_info_sr330a($data,$allotment_id))
        {
            // echo "string";
            $this->session->set_flashdata('message', "Uc Generated Successfully ! ");
            redirect('list-uc');
        }
        else
        {
            $this->data['allotment']=$this->Allotment_Model->get_allotment_info($allotment_id);
            $this->data['allotment_scheme']=$this->Allotment_Model->get_alloted_scheme_for_uc($allotment_id);
            $this->data['message'] = $this->session->flashdata('message');
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['message'] = $this->session->flashdata('message');
            $bc = array(array('link' => base_url(), 'page' => lang('home')),array('link' => '#', 'page' => lang('Add_Allotment')));
            $meta = array('page_title' => lang('Add_Allotment'), 'bc' => $bc);
            $this->page_construct('allotment/sr_330_A', $meta, $this->data);
        }
    }
    public function beup($allotment_id=NULL,$template=NULL)
    {
        $this->form_validation->set_rules('scheme_name', 'Scheme Name', 'required');
        if($this->form_validation->run()==true)
        {
            // echo "<pre>";
            // print_r($_POST);
            // die();
            $data=array(
                'allotment_id' => $allotment_id,
                'template_name' => $template,
                'scheme_name' => $this->input->post('scheme_name'),
                // 'utilization_duration' => $this->input->post('utilization_duration'),
                'order_no' => $this->input->post('order_no'),
                'order_date' => $this->input->post('order_date'),
                'scheme_name2' => $this->input->post('scheme_name_2'),
                // 'utilization_duration2' => $this->input->post('utilization_duration2'),
                'financial_year' => $this->input->post('financial_year'),
                'total_allotment_amount' => $this->input->post('total_allotment_amount'),
                'scheme_name3' => $this->input->post('scheme_name_3'),
                // 'financial_year2' => $this->input->post('financial_year2'),
                // 'previous_year_amount' => $this->input->post('previous_year_amount'),
                // 'total_scheme_amount' => $this->input->post('total_scheme_amount'),
                'remaining_balance' => $this->input->post('remaining_balance'),
                // 'total_scheme_amount2' => $this->input->post('total_scheme_amount2'),
                // 'total_utilised_amount' => $this->input->post('total_utilised_amount'),
                // 'margin_amount' => $this->input->post('margin_amount'),
                'cheque_no' => $this->input->post('cheque_no'),
                'cheque_date' => $this->input->post('cheque_date'),
            );
        }
        if($this->form_validation->run()==true && $this->Allotment_Model->insert_uc_info_beup($data,$allotment_id))
        {
            $this->session->set_flashdata('message', "Uc Generated Successfully ! ");
            redirect('list-uc');
        }
        else
        {
            $this->data['allotment']=$this->Allotment_Model->get_allotment_info($allotment_id);
            $this->data['allotment_scheme']=$this->Allotment_Model->get_alloted_scheme_for_uc($allotment_id);
            $this->data['message'] = $this->session->flashdata('message');
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['message'] = $this->session->flashdata('message');
            $bc = array(array('link' => base_url(), 'page' => lang('home')),array('link' => '#', 'page' => lang('Add_Allotment')));
            $meta = array('page_title' => lang('Add_Allotment'), 'bc' => $bc);
            $this->page_construct('allotment/beup', $meta, $this->data);
        }
    }
    public function gfr_19a($allotment_id=NULL,$template=NULL)
    {
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $this->data['message'] = $this->session->flashdata('message');
        $bc = array(array('link' => base_url(), 'page' => lang('home')),array('link' => '#', 'page' => lang('Add_Allotment')));
        $meta = array('page_title' => lang('Add_Allotment'), 'bc' => $bc);
        $this->page_construct('allotment/gfr_19_A', $meta, $this->data);
    }
    public function mp_lad_75($allotment_id=NULL,$template=NULL)
    {
        $this->form_validation->set_rules('scheme_name', 'Scheme Name', 'required');
        if($this->form_validation->run()==true)
        {
        	// echo "<pre>";
        	// print_r($_POST);
        	// die();
            $data=array(
                'allotment_id' => $allotment_id,
                'template_name' => $template,
                'scheme_name' => $this->input->post('scheme_name'),
                // 'utilization_duration' => $this->input->post('utilization_duration'),
                'order_no' => $this->input->post('order_no'),
                'order_date' => $this->input->post('order_date'),
                'scheme_name2' => $this->input->post('scheme_name2'),
                'scheme_name3' => $this->input->post('scheme_name3'),
                'financial_year' => $this->input->post('financial_year'),
                'total_allotment_amount' => $this->input->post('total_allotment_amount'),
                'neft_date' => $this->input->post('neft_date'),
                // 'financial_year2' => $this->input->post('financial_year2'),
                // 'previous_year_amount' => $this->input->post('previous_year_amount'),
                // 'total_scheme_amount' => $this->input->post('total_scheme_amount'),
                'remaining_balance' => $this->input->post('remaining_balance'),
                // 'total_scheme_amount2' => $this->input->post('total_scheme_amount2'),
                // 'total_utilised_amount' => $this->input->post('total_utilised_amount'),
                // 'margin_amount' => $this->input->post('margin_amount'),
            );
        }
        if($this->form_validation->run()==true && $this->Allotment_Model->insert_uc_info_mp_lad_75($data,$allotment_id))
        {
            // echo "string";
            $this->session->set_flashdata('message', "Uc Generated Successfully ! ");
            redirect('list-uc');
        }
        else
        {
            $this->data['allotment']=$this->Allotment_Model->get_allotment_info($allotment_id);
            $this->data['allotment_scheme']=$this->Allotment_Model->get_alloted_scheme_for_uc($allotment_id);
            $this->data['message'] = $this->session->flashdata('message');
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['message'] = $this->session->flashdata('message');
            $bc = array(array('link' => base_url(), 'page' => lang('home')),array('link' => '#', 'page' => lang('Add_Allotment')));
            $meta = array('page_title' => lang('Add_Allotment'), 'bc' => $bc);
            $this->page_construct('allotment/mp_lad_75', $meta, $this->data);
        }
    }
    public function mp_lad_25($allotment_id=NULL,$template=NULL)
    {
        $this->form_validation->set_rules('scheme_name', 'Scheme Name', 'required');
        if($this->form_validation->run()==true)
        {
            $data=array(
                'allotment_id' => $allotment_id,
                'template_name' => $template,
                'scheme_name' => $this->input->post('scheme_name'),
                // 'utilization_duration' => $this->input->post('utilization_duration'),
                'order_no' => $this->input->post('order_no'),
                'order_date' => $this->input->post('order_date'),
                'scheme_name2' => $this->input->post('scheme_name2'),
                'scheme_name3' => $this->input->post('scheme_name3'),
                'financial_year' => $this->input->post('financial_year'),
                'total_allotment_amount' => $this->input->post('total_allotment_amount'),
                // 'utilization_duration3' => $this->input->post('utilization_duration3'),
                // 'financial_year2' => $this->input->post('financial_year2'),
                // 'previous_year_amount' => $this->input->post('previous_year_amount'),
                // 'total_scheme_amount' => $this->input->post('total_scheme_amount'),
                'remaining_balance' => $this->input->post('remaining_balance'),
                // 'total_scheme_amount2' => $this->input->post('total_scheme_amount2'),
                // 'total_utilised_amount' => $this->input->post('total_utilised_amount'),
                // 'margin_amount' => $this->input->post('margin_amount'),
            );
            // echo "<pre>";
            // print_r($_POST);
            // die();
        }
        if($this->form_validation->run()==true && $this->Allotment_Model->insert_uc_info_mp_lad_25($data,$allotment_id))
        {
            // echo "string";
            $this->session->set_flashdata('message', "Uc Generated Successfully ! ");
            redirect('list-uc');
        }
        else
        {
            $this->data['allotment']=$this->Allotment_Model->get_allotment_info($allotment_id);
            $this->data['allotment_scheme']=$this->Allotment_Model->get_alloted_scheme_for_uc($allotment_id);
            $this->data['message'] = $this->session->flashdata('message');
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['message'] = $this->session->flashdata('message');
            $bc = array(array('link' => base_url(), 'page' => lang('home')),array('link' => '#', 'page' => lang('Add_Allotment')));
            $meta = array('page_title' => lang('Add_Allotment'), 'bc' => $bc);
            $this->page_construct('allotment/mp_lad_25', $meta, $this->data);
        }
    }
    public function list_uc()
    {
        // $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
    	$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $this->data['message'] = $this->session->flashdata('message');
        $bc = array(array('link' => base_url(),'page' => lang('Home')), array('link' => '#', 'page' => lang('List_UC')));
        $meta = array('page_title' => lang('List_UC'), 'bc' => $bc);
        $this->page_construct('allotment/list_uc', $meta, $this->data);
    }
    public function view_uc($uc_id)
    {
    	$template = $this->Allotment_Model->get_template($uc_id);
    	$this->data['uc_detail'] = $this->Allotment_Model->get_uc_info($uc_id);
    	$this->data['uc_scheme'] = $this->Allotment_Model->get_uc_scheme($uc_id);
        $bc = array(array('link' => base_url(), 'page' => lang('home')),array('link' => '#', 'page' => lang('Add_Allotment')));
        $meta = array('page_title' => lang('Add_Allotment'), 'bc' => $bc);
        $this->page_construct('allotment/view_'.$template, $meta, $this->data);
    }
    public function fund_transfer($allotment_id)
    {
        // die($allotment_id);
        $this->form_validation->set_rules('allotment_order', 'Allotment/Order No', 'required');
        if($this->form_validation->run() == true)
        {
            // echo "<pre>";
            // print_r($_POST);
            // die();
            $data = array(
                    'allot_order'           => $this->input->post('allotment_order') , 
                    'allot_order_date'      => $this->sma->fsd($this->input->post('order_date')).date(" H:i:s") , 
                    'allot_source'          => $this->input->post('source') , 
                    'allot_bank_name'       => $this->input->post('bank_name') , 
                    'allot_branch'          => $this->input->post('branch_name') ,
                    'allot_account'         => $this->input->post('account_no') ,
                    'allot_payment_mode'    => $this->input->post('payment_mode') , 
                    'allot_payment_ref_no'  => $this->input->post('payemt_ref_no') , 
                    'allot_credit_date'     => $this->sma->fsd($this->input->post('credit_date')).date(" H:i:s") , 
                    'allot_total_amount'    => $this->input->post('amount') ,
                    // 'parliament_assembly'   => $this->input->post('parliament_assembly') ,
                    'uc_status'             => 'Not Generated' , 
                    'scheme_type'           => $this->input->post('scheme_type'),
                    'by_transfer' => 'yes'
                ); 
            if($_FILES["files"]["error"] != 4)
            {
                $config['upload_path'] = $this->upload_path;
                $config['allowed_types'] = $this->digital_file_types;
                $config['max_size'] = $this->allowed_file_size;
                $config['overwrite'] = false;
                $config['encrypt_name'] = true;
                $this->load->library('upload',$config);
                if($this->upload->do_upload('files'))
                {
                    $data['allot_file']=$this->upload->data('file_name');
                }
            }
        }
        if($this->form_validation->run() == true && $this->Allotment_Model->transfer_allotment($data))
        {
            $this->session->set_flashdata('message', "Allotment Transfer Successfully ! ");
            redirect($_SERVER["HTTP_REFERER"]);
        }
        else
        {
            $this->data['alloment_detail']=$this->Allotment_Model->get_allotment_info($allotment_id);
            $this->data['alloment_scheme_detail']=$this->Allotment_Model->get_alloted_scheme_info($allotment_id);
            $this->data['scheme']=$this->Scheme_model->get_scheme_dtl_allot();
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['message'] = $this->session->flashdata('message');
            $bc = array(array('link' => base_url(), 'page' => lang('home')),array('link' => '#', 'page' => lang('Fund_Transfer')));
            $meta = array('page_title' => lang('Fund_Transfer'), 'bc' => $bc);
            $this->page_construct('allotment/fund_transfer', $meta, $this->data);
        }
    }
    public function view_allotment($allotment_id)
    {
        // echo $allotment_id;
        $this->data['alloment_detail']=$this->Allotment_Model->get_allotment_info($allotment_id);
        $this->data['alloment_scheme_detail']=$this->Allotment_Model->get_alloted_scheme_info($allotment_id);

        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $this->data['message'] = $this->session->flashdata('message');
        $bc = array(array('link' => base_url(), 'page' => lang('home')),array('link' => '#', 'page' => lang('View_Allotment')));
        $meta = array('page_title' => lang('View_Allotment'), 'bc' => $bc);
        $this->page_construct('allotment/view_allotment', $meta, $this->data);
    }
}
