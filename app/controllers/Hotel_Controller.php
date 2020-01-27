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
        $this->form_validation->set_rules('addrs_line1', lang("Address Line 1"), 'required');
        if($this->form_validation->run() === true)
        { 
            $data = array(
                'hotel_name'        => $this->input->post('hotel_name') , 
                'addrs_line1'       => $this->input->post('addrs_line1') ,
                'addrs_line2'       => $this->input->post('addrs_line2') ,
                'city'              => $this->input->post('city') ,
                'state'             => $this->input->post('state') ,
                'pin_code'          => $this->input->post('pin_code') ,
                'latitude'          => $this->input->post('latitude') ,
                'longitude'         => $this->input->post('longitude') ,
                'contact'           => $this->input->post('contact') ,
                'create_date'       => $this->sma->fsd($this->input->post('create_date')) ,
                'create_by'         => $this->input->post('create_by') ,
                'update_date'       => $this->sma->fsd($this->input->post('update_date')) ,
                'update_by'         => $this->input->post('update_by') ,
                'status'         => $this->input->post('status') ,
                'client_id'         => $this->Client_id,
            );

            // echo "<pre>";
            // print_r($data);
            // die();
            
        }
        if($this->form_validation->run() === true && $this->HotelMaster_Model->insert_hotel($data))
        {
            $this->session->set_flashdata("message","Hotel Inserted Successfully ");
            redirect(site_url("hotel"));
        }
        else
        {
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => lang('Hotel')));
            $meta = array('page_title' => lang('Add Hotel'), 'bc' => $bc);
            $this->page_construct('hotel/create_hotel', $meta, $this->data);
        }
    }
    public function modify_facility($id){
        if ( ! $this->loggedIn) {
            redirect('login');
        }
        $this->form_validation->set_rules('facility_name', lang("Facility Name"), 'required');
        $this->form_validation->set_rules('facility_price', lang("Facility Price"), 'required');
        if($this->form_validation->run() === true)
        { 
            $data = array(
                'name'          => $this->input->post('facility_name') , 
                'price'         => $this->input->post('facility_price') ,
            );
        }
        if($this->form_validation->run() === true && $this->Facility_Model->update_facility($data,$id))
        {
            $this->session->set_flashdata("message","Facility Updated Successfully ");
            redirect(site_url("facility"));
        }
        else
        {
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => lang('Facility')));
            $meta = array('page_title' => lang('Add Facility'), 'bc' => $bc);
            $this->data['id'] = $id;
            $this->data['sel_facility'] = $this->Facility_Model->select_facility_by_id($id);
            $this->page_construct('facility/update_facility', $meta, $this->data);
        }
    }
    public function remove_facility($id){
        if ( ! $this->loggedIn) {
            redirect('login');
        }
        if($id!='' && !empty($id))
        {
            $this->Facility_Model->delete_facility($id);
            $this->session->set_flashdata("message","Facility Deleted Successfully ".$id." !");
            redirect(site_url("facility"));            
        }
    }
}