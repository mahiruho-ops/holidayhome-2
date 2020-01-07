<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Scheme extends MY_Controller
{
	function __construct()
	{
		parent:: __construct();
		$this->lang->load('auth', $this->Settings->user_language);
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters($this->config->item('error_start_delimiter', 'ion_auth'), $this->config->item('error_end_delimiter', 'ion_auth'));
        $this->load->library('ion_auth');
        $this->check_permission();
	}
	public function insert_scheme()
	{
		// $data=substr(md5(uniqid(rand(),true)),0,8);
		// echo $data;
		// die();
		$this->form_validation->set_rules('scheme_id','Scheme Id','required|trim');
		$this->form_validation->set_rules('scheme_name','Scheme Name','required|trim');
		$this->form_validation->set_rules('scheme_number','Scheme Number','required|trim');
		$this->form_validation->set_rules('utili_approach','Utilization Approach','required|trim');
		$this->form_validation->set_rules('bank_name','Bank Name','required|trim');
		$this->form_validation->set_rules('branch_name','Branch Name','required|trim');
		$this->form_validation->set_rules('account_no','Account No','required|trim');
		if($this->form_validation->run()==true)
		{
			$data=array(
				'scheme_auto_gen_id' 	=> $this->input->post('scheme_id'),
				'scheme_name' 			=> $this->input->post('scheme_name'),
				'scheme_number' 		=> $this->input->post('scheme_number'),
				'utilization_approach' 	=> $this->input->post('utili_approach'),
				'bank_id' 				=> $this->input->post('bank_name'),
				'branch_id' 			=> $this->input->post('branch_name'),
				'bank_account_id' 		=> $this->input->post('account_no'),
				// 'parent_id' 			=> $this->input->post('parent_id'),
			);
		}
		if($this->form_validation->run()==true && $this->Scheme_model->insert_scheme_master($data))
		{
			$this->session->set_flashdata('message', "Scheme Inserted successfully.");
			redirect($_SERVER["HTTP_REFERER"]);
		}
		else
		{
			$this->data['scheme']=$this->Scheme_model->get_scheme_dtl();
			$this->data['auto_gen_id']=substr(md5(uniqid(rand(),true)),0,8);
			$this->data['sel_bank'] = $this->Bank_Model->select_bank();
			$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
			$bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => lang('Add_Scheme')));
        	$meta = array('page_title' => lang('Add_Scheme'), 'bc' => $bc);
			$this->page_construct('scheme/add_scheme',$meta,$this->data);
		}
	}
	public function list_scheme()
	{
		// echo "string";
		$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
		$bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => lang('List_Scheme')));
    	$meta = array('page_title' => lang('List_Scheme'), 'bc' => $bc);
		$this->page_construct('scheme/list_scheme',$meta,$this->data);
	}
	public function edit_scheme($id)
	{
		// echo $id;
		$this->form_validation->set_rules('scheme_id','Scheme Id','required|trim');
		$this->form_validation->set_rules('scheme_name','Scheme Name','required|trim');
		$this->form_validation->set_rules('scheme_number','Scheme Number','required|trim');
		$this->form_validation->set_rules('utili_approach','Utilization Approach','required|trim');
		$this->form_validation->set_rules('bank_name','Bank Name','required|trim');
		$this->form_validation->set_rules('branch_name','Branch Name','required|trim');
		$this->form_validation->set_rules('account_no','Account No','required|trim');
		if($this->form_validation->run()==true)
		{
			$data=array(
				'scheme_auto_gen_id' 	=> $this->input->post('scheme_id'),
				'scheme_name' 			=> $this->input->post('scheme_name'),
				'scheme_number' 		=> $this->input->post('scheme_number'),
				'utilization_approach' 	=> $this->input->post('utili_approach'),
				'bank_id' 				=> $this->input->post('bank_name'),
				'branch_id' 			=> $this->input->post('branch_name'),
				'bank_account_id' 		=> $this->input->post('account_no'),
				// 'parent_id' 			=> $this->input->post('parent_id'),
			);
		}
		if($this->form_validation->run()==true && $this->Scheme_model->update_scheme_master($data,$id))
		{
			$this->session->set_flashdata('message', "Scheme Updated successfully.");
			redirect($_SERVER["HTTP_REFERER"]);
		}
		else
		{
			$this->data['scheme']=$this->Scheme_model->get_scheme_dtl();
			$this->data['id'] = $id;
			$this->data['scheme_dtl']=$this->Scheme_model->get_scheme_info($id);
			$this->data['sel_bank'] = $this->Bank_Model->select_bank();
			$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
			$bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => lang('Edit_Scheme')));
    		$meta = array('page_title' => lang('Edit_Scheme'), 'bc' => $bc);
			$this->page_construct('scheme/edit_scheme',$meta,$this->data);
		}
		
	}
	public function delete_scheme($id)
	{
		// echo $id;
		// die();
		if($this->Scheme_model->delete_scheme($id))
		{
			$this->session->set_flashdata('message', "Scheme Deleted successfully.");
			redirect($_SERVER["HTTP_REFERER"]);
		}
	}
}
?>