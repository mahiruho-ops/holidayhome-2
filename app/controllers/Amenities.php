<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Amenities extends MY_Controller
{
	function __construct()
	{
		parent :: __construct();
		if ( ! $this->loggedIn) {
            redirect('admin/login');
		}
        $this->load->library('form_validation');
        $this->check_permission();
	}

	public function add()
	{
		$this->form_validation->set_rules('amenity_name', lang("Amenity Name"), 'required');
        if($this->form_validation->run() === true)
        { 
            $data = array(
                'amenity_name'        => $this->input->post('amenity_name') ,
                'description'		=> $this->input->post('description'),
                'create_date'       => date('Y-m-d H:i:s'), 
                'created_by'         => $this->session->userdata('user_id') ,
                'update_date'       => date('Y-m-d H:i:s'), 
                'updated_by'         => $this->session->userdata('user_id') ,
                'client_id'         => $this->Client_id,
            );       
        }
        if($this->form_validation->run() === true && $this->Hotel_Model->insert_amenity($data))
        {
            $this->session->set_flashdata("message","New amenity added Successfully ");
            redirect($_SERVER["HTTP_REFERER"]);
        }
        else
        {
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['message'] = $this->session->flashdata('message');
            $this->data['modal_js'] = $this->site->modal_js();
            $this->load->view($this->theme . 'amenities/add', $this->data);
        }
	}

	public function index(){
        
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => "Amenities"));
        $meta = array('page_title' => 'Amenities', 'bc' => $bc);
        $this->page_construct('amenities/index', $meta, $this->data);
    }
    public function edit(){
        $id = $this->input->get_post('id');
        $this->form_validation->set_rules('amenity_name', "Name", 'required');
        if($this->form_validation->run() === true)
        { 
            $data = array(
                'amenity_name'      => $this->input->post('amenity_name') ,
                'description'		=> $this->input->post('description'),
                'update_date'       => date('Y-m-d H:i:s'), 
                'updated_by'         => $this->session->userdata('user_id') ,
            );  
        }
        if($this->form_validation->run() === true && $this->Hotel_Model->update_aminity($data,$this->helper->decrypt_sha1($id)))
        {
            $this->session->set_flashdata("message","Amenity Update Successfully ");
            redirect($_SERVER["HTTP_REFERER"]);
        }
        else
        {
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['message'] = $this->session->flashdata('message');
            $this->data['modal_js'] = $this->site->modal_js();
            $this->data['amenity'] = $this->Hotel_Model->amenity($this->helper->decrypt_sha1($id));
            $this->data['id'] = $id;
            $this->load->view($this->theme . 'amenities/edit', $this->data);
        }
    }
}