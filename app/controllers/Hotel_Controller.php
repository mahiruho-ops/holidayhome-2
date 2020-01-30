<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * 
 */
class Hotel_Controller extends MY_Controller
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
    public function index(){
        if ( ! $this->loggedIn) {
            redirect('login');
        }
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('hotel'), 'page' => lang('Hotel Master')), array('link' => '#', 'page' => 'List'));
        $meta = array('page_title' => 'Hotel List', 'bc' => $bc);
        $this->page_construct('hotel/list_hotel', $meta, $this->data);
    }
    public function create_hotel(){

        // echo "<pre>";
        // print_r($_POST);
        // die();

        if ( ! $this->loggedIn) {
            redirect('login');
        }
        $this->form_validation->set_rules('hotel_name', lang("Hotel Name"), 'required');
        $this->form_validation->set_rules('addrs', lang("Address"), 'required');
        if($this->form_validation->run() === true)
        { 
            // print_r("<pre>");
            // print_r($this->session->userdata());
            // die();
            $data = array(
                'hotel_name'        => $this->input->post('hotel_name') , 
                'addrs'             => $this->input->post('addrs') ,
                'streat'            => $this->input->post('streat') ,
                'city'              => $this->input->post('city') ,
                'state'             => $this->input->post('state') ,
                'country'           => $this->input->post('country') ,
                'pin_code'          => $this->input->post('pin_code') ,
                'latitude'          => $this->input->post('latitude') ,
                'longitude'         => $this->input->post('longitude') ,
                'contact'           => $this->input->post('contact') ,
                
                'create_date'       => date('Y-m-d H:i:s'), 
                'create_by'         => $this->session->userdata('user_id') ,
                'update_date'       => date('Y-m-d H:i:s'), 
                'update_by'         => $this->session->userdata('user_id') ,
                'client_id'         => $this->Client_id,

                'status'            => $this->input->post('status') ,
            );

            // echo "<pre>";
            // print_r($data);
            // die();
            
        }
        if($this->form_validation->run() === true && $this->Hotel_Model->insert_hotel($data))
        {
            $this->session->set_flashdata("message","Hotel Inserted Successfully ");
            redirect(site_url("hotel"));
        }
        else
        {
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => lang('Hotel')));
            $meta = array('page_title' => lang('Add Hotel'), 'bc' => $bc);
            $this->data['state']=$this->Hotel_Model->getStatedata();
            $this->page_construct('hotel/create_hotel', $meta, $this->data);
        }
    }
    public function modify_hotel($id){
        if ( ! $this->loggedIn) {
            redirect('login');
        }
        $this->form_validation->set_rules('hotel_name', lang("Hotel Name"), 'required');
        $this->form_validation->set_rules('addrs', lang("Address"), 'required');
        if($this->form_validation->run() === true)
        { 
            $data = array(
                'hotel_name'        => $this->input->post('hotel_name') , 
                'addrs'             => $this->input->post('addrs') ,
                'streat'            => $this->input->post('streat') ,
                'city'              => $this->input->post('city') ,
                'state'             => $this->input->post('state') ,
                'country'           => $this->input->post('country') ,
                'pin_code'          => $this->input->post('pin_code') ,
                'latitude'          => $this->input->post('latitude') ,
                'longitude'         => $this->input->post('longitude') ,
                'contact'           => $this->input->post('contact') ,
                
                'create_date'       => date('Y-m-d H:i:s'), 
                'create_by'         => $this->session->userdata('user_id') ,
                'update_date'       => date('Y-m-d H:i:s'), 
                'update_by'         => $this->session->userdata('user_id') ,
                'client_id'         => $this->Client_id,

                'status'            => $this->input->post('status') ,
            );
            
            // echo "<pre>";
            // print_r($data);
            // die();
        }
        if($this->form_validation->run() === true && $this->Hotel_Model->update_hotel($data,$id))
        {
            $this->session->set_flashdata("message","Hotel Updated Successfully ");
            redirect(site_url("hotel"));
        }
        else
        {
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => lang('Hotel')));
            $meta = array('page_title' => lang('Update Hotel'), 'bc' => $bc);
            $this->data['id'] = $id;
            $this->data['get_hotel'] = $this->Hotel_Model->select_hotel_by_id($id);
            $this->data['state']=$this->Hotel_Model->getStatedata();
            $this->page_construct('hotel/update_hotel', $meta, $this->data);
        }
    }
    public function remove_hotel($id){
        // echo "<pre>";
        // print_r($id);
        // die();
        if ( ! $this->loggedIn) {
            redirect('login');
        }
        if($id!=''&& !empty($id))
        {
            // echo "<pre>";
            // print_r($id);
            // die();
            $this->Hotel_Model->delete_hotel($id);
            $this->session->set_flashdata("message","Hotel Deleted Successfully");
            redirect(site_url("hotel"));
        }
    }
}