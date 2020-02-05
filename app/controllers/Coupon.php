<?php
    Defined('BASEPATH') OR exit('No direct script access allowed');

    class Coupon extends MY_Controller
    {
        function __construct()
        {
            parent:: __construct();
            if (!$this->loggedIn) {
                $this->session->set_userdata('requested_page', $this->uri->uri_string());
                $this->sma->md('login');
            }
            $this->lang->load('auth', $this->Settings->user_language);
            $this->load->library('form_validation');
            $this->load->library('datatables');
            $this->load->model('Site');
        }

        public function create()
        {
            $this->form_validation->set_rules('couponCode', 'Coupon Code', 'required');
            if($this->form_validation->run() == true)
            {
                $data = array(
                        'couponCode' => $this->input->post('couponCode') , 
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
                $groups = $this->site->getGroups();
                $group_array = array();
                foreach($groups as $group)
                {
                    $group_array[$group->name] = $group->description;
                }
                $this->data['groups'] = $group_array;
                $departments = $this->site->getDepartments();
                $department_array = array();
                foreach($departments as $department)
                {
                    $department_array[$department->id] = $department->name;
                }
                $this->data['departments'] = $department_array;
                $bc = array(array('link' => site_url('admin'), 'page' => lang('home')), array('link' => site_url('admin/coupons'), 'page' => lang('Coupons')), array('link' => '#', 'page' => lang('Create_Coupon')));
                $meta = array('page_title' => lang('Coupons'), 'bc' => $bc);
                $this->page_construct('coupon/create', $meta, $this->data);
            }
        }
    }
?>