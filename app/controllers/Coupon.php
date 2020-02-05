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
            $this->load->model('Coupon_model');
        }

        public function create()
        {
            $this->form_validation->set_rules('coupon_id', 'Coupon Code', 'required|max_length[10]');
            $this->form_validation->set_rules('effectiveDate', 'Effective Date', 'required');
            $this->form_validation->set_rules('expiryDate', 'Expiry Date', 'required');
            $this->form_validation->set_rules('minimumBillingAmount', 'Minimum Bill Amount', 'required');
            $this->form_validation->set_rules('discountType', 'Discount Type', 'required');
            $this->form_validation->set_rules('discountValue', 'Discount Amount', 'required');
            if($this->form_validation->run() == true)
            {
                $data = array(
                    'couponCode' => $this->input->post('coupon_id') , 
                    'effectiveDate' => $this->sma->fld($this->input->post('effectiveDate')) , 
                    'expiryDate' => $this->sma->fld($this->input->post('expiryDate')) , 
                    'discountType' => $this->input->post('discountType') , 
                    'discountValue' => $this->input->post('discountValue') , 
                    'maximumDiscount' => $this->input->post('maximumDiscount') , 
                    'minimumBillingAmount' => $this->input->post('minimumBillingAmount') , 
                    'visibleToUser' => $this->input->post('visible_to_user') , 
                    'allowedPerUser' => $this->input->post('allowed_per_user') , 
                    'forNewUser' => $this->input->post('for_new_user') , 
                    'createdBy' => $this->session->userdata('user_id') , 
                    'createdOn' =>  date('Y-m-d H:i:s'), 
                    'updatedBy' => $this->session->userdata('user_id') , 
                    'updatedOn' =>  date('Y-m-d H:i:s'), 
                    'description' => $this->input->post('description') , 
                ); 
                // echo "<pre>";
                // print_r($data);
                // print_r($_POST);
                // die();  
            }
            if($this->form_validation->run() == true && $this->Coupon_model->insert_coupon($data))
            {
                $this->session->set_flashdata('message', "Coupon Inserted Successfully ! ");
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
                    $group_array[$group->id] = $group->description;
                    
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