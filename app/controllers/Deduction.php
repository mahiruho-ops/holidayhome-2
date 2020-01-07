<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Deduction extends MY_Controller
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
    public function insert_deduction()
    {
    	$this->form_validation->set_rules('deduction_name','Name','trim|required');
    	if($this->form_validation->run()==true)
    	{
    		$data=array(
    			'deduction_name' => $this->input->post('deduction_name'),
    			'deduction_percent' => $this->input->post('deduction_percent'),
    			'deduction_amount' => $this->input->post('deduction_amount'),
    		);
    	}
    	if($this->form_validation->run()==true && $this->Deduction_model->insert_deduction($data))
    	{
    		$this->session->set_flashdata('message','Deduction Inserted Succesfully !');
    		redirect($_SERVER["HTTP_REFERER"]);
    	}
    	else
    	{
    		$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['message'] = $this->session->flashdata('message');
            $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => lang('Add_Deduction')));
            $meta = array('page_title' => lang('Add_Deduction'), 'bc' => $bc);
            $this->page_construct('deduction/insert_deduction', $meta, $this->data);
        }
    }
    public function list_deduction()
    {
    	$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $this->data['message'] = $this->session->flashdata('message');
        $bc = array(array('link' => base_url(), 'page' => lang('home')),array('link' => '#', 'page' => lang('List_Deduction')));
        $meta = array('page_title' => lang('List_Deduction'), 'bc' => $bc);
        $this->page_construct('deduction/list_deduction', $meta, $this->data);
    }
    public function edit_deduction($id)
    {
        $this->form_validation->set_rules('deduction_name','Name','trim|required');
        if($this->form_validation->run()==true)
        {
            $data=array(
                'deduction_name' => $this->input->post('deduction_name'),
                'deduction_percent' => $this->input->post('deduction_percent'),
                'deduction_amount' => $this->input->post('deduction_amount'),
            );
        }
        if($this->form_validation->run()==true && $this->Deduction_model->update_deduction($data,$id))
        {
            $this->session->set_flashdata('message','Deduction Updated Succesfully !');
            redirect($_SERVER["HTTP_REFERER"]);
        }
        else
        {
            $this->data['deduction']=$this->Deduction_model->get_deduction_info($id);
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['message'] = $this->session->flashdata('message');
            $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => lang('Edit_Deduction')));
            $meta = array('page_title' => lang('Edit_Deduction'), 'bc' => $bc);
            $this->page_construct('deduction/edit_deduction', $meta, $this->data);
        }
    }
    public function delete_deduction($id)
    {
        if($this->Deduction_model->delete_deduction($id))
        {
            $this->session->set_flashdata('message','Deduction Deleted Succesfully !');
            redirect(base_url('list-deduction'));
        }
    }
}
?>