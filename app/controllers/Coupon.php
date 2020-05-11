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
            $this->check_permission();
            $this->lang->load('auth', $this->Settings->user_language);
            $this->load->library('form_validation');
            $this->load->library('datatables');
            $this->load->model('Site');
            $this->load->model('Coupon_model');
        }
        public function index(){
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $bc = array(array('link' => base_url('admin'), 'page' => lang('home')), array('link' => site_url('admin/coupon/list'), 'page' => lang('Coupons')), array('link' => '#', 'page' => 'List'));
            $meta = array('page_title' => 'Coupon List', 'bc' => $bc);
            $this->page_construct('coupon/list', $meta, $this->data);
        }
        public function create()
        {
            // var_dump($this->input->post());
            // die();
            $this->form_validation->set_rules('coupon_id', 'Coupon Code', 'required|max_length[10]|is_unique[coupon.couponCode]');
            $this->form_validation->set_rules('effectiveDate', 'Effective Date', 'required');
            $this->form_validation->set_rules('expiryDate', 'Expiry Date', 'required');
            $this->form_validation->set_rules('minimumBillingAmount', 'Minimum Bill Amount', 'required|numeric');
            $this->form_validation->set_rules('discountType', 'Discount Type', 'required');
            $this->form_validation->set_rules('discountValue', 'Discount Amount', 'required|numeric');
            if($this->form_validation->run() == true)
            {
                $data = array(
                    'couponCode' => strtoupper($this->input->post('coupon_id')) , 
                    'effectiveDate' => $this->sma->cidf($this->input->post('effectiveDate')) , 
                    'expiryDate' => $this->sma->cidf($this->input->post('expiryDate')) , 
                    'discountType' => $this->input->post('discountType') , 
                    'discountValue' => $this->input->post('discountValue') , 
                    'maximumDiscount' => $this->input->post('maximumDiscount') , 
                    'minimumBillingAmount' => $this->input->post('minimumBillingAmount') , 
                    'visibleToUser' => empty($this->input->post('visible_to_user'))?'0':$this->input->post('visible_to_user'), 
                    'allowedPerUser' => $this->input->post('allowed_per_user') , 
                    'forNewUser' => empty($this->input->post('for_new_user'))?'0':$this->input->post('for_new_user') , 
                    'createdBy' => $this->session->userdata('user_id') , 
                    'createdOn' =>  date('Y-m-d H:i:s'), 
                    'updatedBy' => $this->session->userdata('user_id') , 
                    'updatedOn' =>  date('Y-m-d H:i:s'), 
                    'description' => $this->input->post('description'), 
                    'client_id' => $this->Client_id, 
                    'repetition_day' => empty($this->input->post('repetition_day'))?'0':$this->input->post('repetition_day') ,
                );
                $users = array();
                $groups = array();
                if($this->input->post('userOrGroup') == 'user')
                {
                    $users = $this->input->post('users');
                }
                if($this->input->post('userOrGroup') == 'group')
                {
                    $groups = $this->input->post('groups');
                }
            }
            if($this->form_validation->run() == true && (count($users) > 0 || count($groups) > 0 ) && $this->Coupon_model->insert_coupon($data,$users,$groups))
            {
                $this->session->set_flashdata('message', "Coupon Inserted Successfully ! ");
                redirect(AUTHOR_URL.'coupon/list');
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
                $this->data['allGroups'] = $groups;
                $users = $this->site->getUsers();
                $user_array = array();
                foreach ($users as $user_key => $user_value) {
                    $user_array[$user_value->user_id] = $user_value->first_name." ".$user_value->last_name." ( ".$user_value->group_name." )";
                }
                $this->data['users'] = $user_array;
                $bc = array(array('link' => site_url('admin'), 'page' => lang('home')), array('link' => site_url('admin/coupon/list'), 'page' => lang('Coupons')), array('link' => '#', 'page' => lang('Create_Coupon')));
                $meta = array('page_title' => lang('Coupons'), 'bc' => $bc);
                $this->page_construct('coupon/create', $meta, $this->data);
            }
        }
        public function edit()
        {
            $id = $this->input->get_post('id');
            $this->data['id'] = $id;
            $unique='';
            if(!empty($this->input->post('coupon_id'))){
                if($this->input->post('coupon_id')!=$this->input->post('old_coupon_code')){
                    $unique='|is_unique[coupon.couponCode]';
                }
            }
            $this->form_validation->set_rules('coupon_id', 'Coupon Code', 'required|max_length[10]'.$unique);
            $this->form_validation->set_rules('effectiveDate', 'Effective Date', 'required');
            $this->form_validation->set_rules('expiryDate', 'Expiry Date', 'required');
            $this->form_validation->set_rules('minimumBillingAmount', 'Minimum Bill Amount', 'required|numeric');
            $this->form_validation->set_rules('discountType', 'Discount Type', 'required');
            $this->form_validation->set_rules('discountValue', 'Discount Amount', 'required|numeric');
            if($this->form_validation->run() == true)
            {
                $data = array(
                    'couponCode' => strtoupper($this->input->post('coupon_id')) , 
                    'effectiveDate' => $this->sma->cidf($this->input->post('effectiveDate')) , 
                    'expiryDate' => $this->sma->cidf($this->input->post('expiryDate')) , 
                    'discountType' => $this->input->post('discountType') , 
                    'discountValue' => $this->input->post('discountValue') , 
                    'maximumDiscount' => $this->input->post('maximumDiscount') , 
                    'minimumBillingAmount' => $this->input->post('minimumBillingAmount') , 
                    'visibleToUser' => empty($this->input->post('visible_to_user'))?'0':$this->input->post('visible_to_user'), 
                    'allowedPerUser' => $this->input->post('allowed_per_user') , 
                    'forNewUser' => empty($this->input->post('for_new_user'))?'0':$this->input->post('for_new_user') , 
                    'updatedBy' => $this->session->userdata('user_id') , 
                    'updatedOn' =>  date('Y-m-d H:i:s'), 
                    'description' => $this->input->post('description'), 
                    'client_id' => $this->Client_id, 
                    'repetition_day' => empty($this->input->post('repetition_day'))?'0':$this->input->post('repetition_day') ,
                );
                $users = array();
                $groups = array();
                if($this->input->post('userOrGroup') == 'user')
                {
                    $users = $this->input->post('users');
                }
                if($this->input->post('userOrGroup') == 'group')
                {
                    $groups = $this->input->post('groups');
                }
            }
            if($this->form_validation->run() == true && (count($users) > 0 || count($groups) > 0 ) && $this->Coupon_model->update_coupon($data,$id,$users,$groups))
            {
                $this->session->set_flashdata('message', "Coupon Updated Successfully ! ");
                redirect(AUTHOR_URL.'coupon/list');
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
                $this->data['allGroups'] = $groups;
                $users = $this->site->getUsers();
                $user_array = array();
                foreach ($users as $user_key => $user_value) {
                    $user_array[$user_value->user_id] = $user_value->first_name." ".$user_value->last_name." ( ".$user_value->group_name." )";
                }
                $this->data['users'] = $user_array;              
                $this->data['coupon_dtl'] = $this->Coupon_model->get_coupon_detail($id);
                $this->data['coupon_group'] = $this->Coupon_model->get_coupon_group($id);
                $this->data['coupon_group_dept'] = $this->Coupon_model->get_coupon_group_dept($id);
                $this->data['coupon_user'] = $this->Coupon_model->get_coupon_user($id);
                // print_r("<pre>");
                // print_r($this->data['coupon_dtl']);
                // die();
                $bc = array(array('link' => site_url('admin'), 'page' => lang('home')), array('link' => base_url('admin/coupon/list'), 'page' => 'Coupons'),array('link'=>'#','page'=>$this->data['coupon_dtl']->couponCode));
                $meta = array('page_title' => lang('Coupons'), 'bc' => $bc);
                $this->page_construct('coupon/edit', $meta, $this->data);
            }
        }
        public function check_coupon_for_user(){
            $details=array('user_id'=>39,'hotel_id'=>39,'amount'=>1400);
            //var_dump($details);die();

            $user_id=$details['user_id'];
            $hotel_id=$details['hotel_id'];
            $amount=$details['amount'];
            $user_dtl=array();
            if($user_id==0){
                $new_user=1;
                $user_dtl['group_id']=5;
                $user_dtl['department_id']=0;
                $user_dtl=(object)$user_dtl;
            }
            else{
                $new_user=$this->Coupon_model->check_new_user($user_id);
            
                $user_dtl=$this->Coupon_model->get_user_info($user_id);
            }
            
            $client_id=$this->Coupon_model->get_client_byHotel($hotel_id);
            $available_coupon=$this->Coupon_model->get_availableCoupon($user_dtl,$client_id,$amount,$new_user);
            print_r($available_coupon);

        }
        public function delete(){
            $id = $this->input->get_post('id');
            $data = $this->Coupon_model->delect_coupon($this->helper->decrypt_sha1($id));
            if($data===false){
                $this->session->set_flashdata('error', "This coupon can not be deleted. Because it is already used ! ");
                redirect(AUTHOR_URL.'coupon/list');
            }else{
                $this->session->set_flashdata('message', "Coupon Deleted Successfully ! ");
                redirect(AUTHOR_URL.'coupon/list');
            }
        }
        public function show(){
            $id = $this->input->get_post('id');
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
            $this->data['sel_coupon'] = $this->Coupon_model->select_coupon_by_id($this->helper->decrypt_sha1($id));
            $bc = array(array('link' => site_url('admin'), 'page' => lang('home')), array('link' => site_url('admin/coupons'), 'page' => lang('Coupons')), array('link' => '#', 'page' => lang('View_Coupon')));
            $meta = array('page_title' => lang('Coupons'), 'bc' => $bc);
            $this->page_construct('coupon/view', $meta, $this->data);
        }
    }
?>