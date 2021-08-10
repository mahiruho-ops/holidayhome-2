<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * 
 */
class Facility_Controller extends MY_Controller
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
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' =>'#', 'page' => "Facilites"));
        $meta = array('page_title' => 'Facilities', 'bc' => $bc);
        $this->page_construct('facility/list_facility', $meta, $this->data);
    }
    public function create_facility(){
        if ( ! $this->loggedIn) {
            redirect('login');
        }
        $this->form_validation->set_rules('facility_name', lang("Facility Name"), 'required|is_unique[facility.name]');
        //$this->form_validation->set_rules('facility_price', lang("Facility Price"), 'required');
        $this->form_validation->set_rules('facility_type', lang("Facility Type"), 'required');
        //$this->form_validation->set_rules('facility_description', lang("Facility Description"), 'required' );
        
        if($this->form_validation->run() === true)
        { 
            $data = array(
                'name'          => $this->input->post('facility_name') , 
                // 'opening_quantity'  => $this->input->post('opening_quantity'),
                // 'quantity'  => $this->input->post('opening_quantity'),
                // 'opening_quantity_date' => $this->sma->toDbDate($this->input->post('opening_quantity_date')),
                // 'opening_quantity_value' => $this->input->post('opening_quantity_value'),
                // 'price'         => $this->input->post('facility_price') ,
                'type'          => $this->input->post('facility_type') , 
                // 'description'   => $this->input->post('facility_description') ,
                'client_id'     => $this->Client_id, 
                'create_date'   => date('Y-m-d H:i:s'), 
                'create_by'     => $this->session->userdata('user_id'),
                'update_date'   => date('Y-m-d H:i:s'),
                'update_by'     => $this->session->userdata('user_id'),
            );
        }
        if($this->form_validation->run() === true && $this->Facility_Model->insert_facility($data))
        {
            $this->session->set_flashdata("message","Facility Inserted Successfully ");
            redirect(AUTHOR_URL."facility");
        }
        else
        {
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => AUTHOR_URL.'facility', 'page' => lang('Facilities')), array('link'=>'#','page'=>'Add Facility'));
            $meta = array('page_title' => lang('Add Facility'), 'bc' => $bc);
            $this->page_construct('facility/create_facility', $meta, $this->data);
        }
    }
    public function modify_facility(){
        $id = $this->input->get_post('id');
        $this->data['sel_facility'] = $this->Facility_Model->select_facility_by_id($id);

        if($this->data['sel_facility']->name != $this->input->post('facility_name'))
        {
            $this->form_validation->set_rules('facility_name', lang("Facility Name"), 'required|is_unique[facility.name]');
        }
        //$this->form_validation->set_rules('facility_price', lang("Facility Price"), 'required');
        $this->form_validation->set_rules('facility_type', lang("Facility Type"), 'required');
        //$this->form_validation->set_rules('facility_description', lang("Facility Description"), 'required' );
        
        if($this->form_validation->run() === true)
        { 
            $data = array(
                'name'          => $this->input->post('facility_name') , 
                // 'opening_quantity'  => $this->input->post('opening_quantity'),
                // 'opening_quantity_date' => $this->sma->toDbDate($this->input->post('opening_quantity_date')),
                // 'opening_quantity_value' => $this->input->post('opening_quantity_value'),
                
                'type'          => $this->input->post('facility_type'), 
                // 'description'   => $this->input->post('facility_description') ,
                'update_date'   => date('Y-m-d H:i:s'),
                'update_by'     => $this->session->userdata('user_id'),
            );
        }
        if($this->form_validation->run() === true && $this->Facility_Model->update_facility($data,$id))
        {
            $this->session->set_flashdata("message","Facility Updated Successfully ");
            redirect(AUTHOR_URL."facility");
        }
        else
        {
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['id'] = $id;
            $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => AUTHOR_URL.'facility', 'page' => "Facilities"),array('link'=>'#','page'=>$this->data['sel_facility']->name));
            $meta = array('page_title' => $this->data['sel_facility']->name, 'bc' => $bc);
            $this->page_construct('facility/update_facility', $meta, $this->data);
        }
    }
    public function remove_facility(){
        $id = $this->input->get_post('id');
        if($id!='' && !empty($id))
        {
            $this->Facility_Model->delete_facility($id);
            $this->session->set_flashdata("message","Facility Deleted Successfully !");
            redirect(AUTHOR_URL."facility");            
        }
    }
}