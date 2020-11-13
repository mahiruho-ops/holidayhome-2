<?php
    Defined('BASEPATH') OR exit('No direct script access allowed');

    class Taxes extends MY_Controller
    {
        function __construct()
        {
            parent:: __construct();
            if (!$this->loggedIn) {
                $this->session->set_userdata('requested_page', $this->uri->uri_string());
                $this->sma->md('login');
            }
            // $this->check_permission();
            $this->lang->load('auth', $this->Settings->user_language);
             $this->load->library('form_validation');
            $this->load->library('datatables');
            $this->load->model('Tax_model');
            
        }

        public function index()
        {
            $this->data['taxes'] = $this->Tax_model->getAllTaxes();
            $bc = array(array('link' => site_url('admin'), 'page' => lang('home')), array('link' => 'taxes', 'page' => 'Taxes'));
            $meta = array('page_title' => 'Taxes', 'bc' => $bc);
            $this->page_construct('taxes/index', $meta, $this->data);
        }

        public function create()
        {
            $this->form_validation->set_rules('name', 'Tax name', 'required|max_length[50]');
            $this->form_validation->set_rules('effective_date', 'Effective Date', 'required');
            $this->form_validation->set_rules('expiry_date', 'Expiry Date', 'required');
            $this->form_validation->set_rules('min_amount', 'Minimum Amount', 'required|numeric|greater_than_equal_to[0]');
            $this->form_validation->set_rules('max_amount', 'Maximum Amount', 'numeric|greater_than_equal_to[0]');
            $this->form_validation->set_rules('tax_percentage', 'Tax percentage', 'required|numeric|less_than_equal_to[100]|greater_than_equal_to[0]');

            if($this->form_validation->run() == true)
            {
                $data = $this->input->post();
                $data['effective_date'] = $this->sma->cidf($this->input->post('effective_date'));
                $data['expiry_date'] = $this->sma->cidf($this->input->post('expiry_date'));
                $data['max_amount'] = empty($data['max_amount']) || 0 ? null:$data['max_amount'];
            }
            if($this->form_validation->run() == true && $this->Tax_model->createTax($data,$this->Client_id))
            {
                $this->session->set_flashdata('message', "Tax created Successfully ! ");
                redirect('taxes');
            }
            else
            {
                $bc = array(array('link' => site_url('admin'), 'page' => lang('home')), array('link' => 'taxes', 'page' => 'Taxes'), array('link' => '#', 'page' => 'Create Tax'));
                $meta = array('page_title' => 'New Tax', 'bc' => $bc);
                $this->page_construct('taxes/create', $meta, $this->data);
            }
        }
        public function update($id)
        {
            $this->form_validation->set_rules('name', 'Tax name', 'required|max_length[50]');
            $this->form_validation->set_rules('effective_date', 'Effective Date', 'required');
            $this->form_validation->set_rules('expiry_date', 'Expiry Date', 'required');
            $this->form_validation->set_rules('min_amount', 'Minimum Amount', 'required|numeric|greater_than_equal_to[0]');
            $this->form_validation->set_rules('max_amount', 'Maximum Amount', 'numeric|greater_than_equal_to[0]');
            $this->form_validation->set_rules('tax_percentage', 'Tax percentage', 'required|numeric|less_than_equal_to[100]|greater_than_equal_to[0]');

            if($this->form_validation->run() == true)
            {
                $data = $this->input->post();
                $data['effective_date'] = $this->sma->cidf($this->input->post('effective_date'));
                $data['expiry_date'] = $this->sma->cidf($this->input->post('expiry_date'));
                $data['max_amount'] = empty($data['max_amount']) || 0 ? null:$data['max_amount'];
            }
            if($this->form_validation->run() == true && $this->Tax_model->updateTax($data,$id))
            {
                $this->session->set_flashdata('message', "Tax update Successfully ! ");
                redirect('taxes');
            }
            else
            {
                $this->data['tax'] = $this->Tax_model->getTax($id);
                
                $bc = array(array('link' => site_url('admin'), 'page' => lang('home')), array('link' => 'taxes', 'page' => 'Taxes'), array('link' => '#', 'page' => 'Update Tax'));
                $meta = array('page_title' => 'Update Tax', 'bc' => $bc);
                $this->page_construct('taxes/update', $meta, $this->data);
            }
        }
    }
?>