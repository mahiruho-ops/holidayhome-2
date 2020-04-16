<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * 
 */
class Category_Controller extends MY_Controller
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
            redirect('admin/login');
        }
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $bc = array(array('link' => base_url('admin'), 'page' => lang('home')), array('link' => site_url('admin/category'), 'page' => lang('Room Types')), array('link' => '#', 'page' => 'List'));
        $meta = array('page_title' => 'Room Type List', 'bc' => $bc);
        $this->page_construct('category/list_category', $meta, $this->data);
    }
    public function create_category(){
        if ( ! $this->loggedIn) {
            redirect('admin/login');
        }
        $this->form_validation->set_rules('category_name', lang("Category Name"), 'required');
        
        if($this->form_validation->run() === true)
        { 
            $data = array(
                'name'          => $this->input->post('category_name') , 
                'client_id'     => $this->Client_id, 
                'create_date'   => date('Y-m-d H:i:s'), 
                'create_by'     => $this->session->userdata('user_id'),
                'update_date'   => date('Y-m-d H:i:s'),
                'update_by'     => $this->session->userdata('user_id'),
            );
        }
        if($this->form_validation->run() === true && $this->Category_Model->insert_category($data))
        {
            $this->session->set_flashdata("message","New Room Type Created Successfully ");
            redirect(AUTHOR_URL."category");
        }
        else
        {
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $bc = array(array('link' => base_url('admin'), 'page' => lang('home')),array('link'=>base_url('admin/category'),'page'=>"Room Types"), array('link' => '#', 'page' => lang('New Room Type')));
            $meta = array('page_title' => lang('New Room Type'), 'bc' => $bc);
            $this->data['sel_facility'] = $this->Facility_Model->select_facility();
            $this->page_construct('category/create_category', $meta, $this->data);
        }
    }
    public function modify_category($id){
        if ( ! $this->loggedIn) {
            redirect('admin/login');
        }
        $this->form_validation->set_rules('category_name', lang("Facility Name"), 'required');
        if($this->form_validation->run() === true)
        { 
            $data = array(
                'name'          => $this->input->post('category_name') , 
                'update_date'   => date('Y-m-d H:i:s'),
                'update_by'     => $this->session->userdata('user_id'),
            );
        }
        if($this->form_validation->run() === true && $this->Category_Model->update_category($data,$id))
        {
            $this->session->set_flashdata("message","Room Type Updated Successfully ");
            redirect(AUTHOR_URL."category");
        }
        else
        {
            $this->data['id'] = $id;
            $sel_cat = $this->Category_Model->select_category_by_id($id);
            $this->data['sel_category'] = $sel_cat;
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $bc = array(array('link' => base_url('admin'), 'page' => lang('home')),array('link'=>base_url('admin/category'),'page'=>'Room Types'), array('link' => '#', 'page' => $sel_cat->name));
            $meta = array('page_title' => lang('Update Room Type'), 'bc' => $bc);
            $this->data['sel_facility'] = $this->Facility_Model->select_facility();
            $this->page_construct('category/update_category', $meta, $this->data);
        }
    }
    public function remove_category($id){
        if ( ! $this->loggedIn) {
            redirect('admin/login');
        }
        if($id!='' && !empty($id))
        {
            $this->Category_Model->delete_category($this->helper->decrypt_sha1($id));
            $this->session->set_flashdata("message","Room Type Deleted Successfully !");
            redirect(AUTHOR_URL."category");            
        }
    }
    public function show_category($id){
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $bc = array(array('link' => base_url('admin'), 'page' => lang('home')), array('link' => '#', 'page' => lang('View Room Types')));
        $meta = array('page_title' => lang('Update Room Type'), 'bc' => $bc);
        $this->data['id'] = $id;
        $this->data['sel_category'] = $this->Category_Model->select_room_category_by_id($this->helper->decrypt_sha1($id));
        $this->page_construct('category/show_category', $meta, $this->data);
    }
}