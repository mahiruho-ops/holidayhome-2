<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Party extends MY_Controller
{
	function __construct()
	{
		parent:: __construct();
		$this->lang->load('auth', $this->Settings->user_language);
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters($this->config->item('error_start_delimiter', 'ion_auth'), $this->config->item('error_end_delimiter', 'ion_auth'));
        $this->load->model('auth_model');
        $this->load->library('ion_auth');
	}
	public function insert_party()
	{
		$this->form_validation->set_rules('sname','Name','trim|required');
		$this->form_validation->set_rules('cop_name','Contact Person Name','trim|required');
		$this->form_validation->set_rules('contact_no','Contact No','trim|required');
		// $this->form_validation->set_rules('email_id','Email Id','trim|required|valid_email');
		$this->form_validation->set_rules('address','Address','trim|required');
		if($this->form_validation->run()==true)
		{
			// print_r($category);
			// print_r($_POST);
			// die();
			$data=array(
				'party_name' => $this->input->post('sname'),
				'contact_person_name' => $this->input->post('cop_name'),
				'contact_no' => $this->input->post('contact_no'),
				'email_id' => $this->input->post('email_id'),
				'address' => $this->input->post('address'),
				'pan_no' => $this->input->post('pan_no'),
				'gstin' => $this->input->post('gstin'),
				'tl_no' => $this->input->post('tl_no'),
				'party_auto_id' => substr(md5(uniqid(rand(),true)),0,8),
			);
			if(!empty($_FILES['pan_files']['name']))
			{
				$config['encrypt_name'] = TRUE;
				$config['upload_path']          = './assets/uploads/party_master_files/';
                $config['allowed_types']        = 'gif|jpg|png|jpeg';
                $config['overwrite'] = false;
                $this->load->library('upload', $config);
				if(!$this->upload->do_upload('pan_files'))
				{
					
					$this->session->set_flashdata('error','Something Went Wrong! Image Not Uploaded');
					redirect(site_url('add-party'));
				}
				else
				{
					$data['pan_image']=$this->upload->data('file_name');
				}
			}
			if(!empty($_FILES['gst_files']['name']))
			{
				$config['encrypt_name'] = TRUE;
				$config['upload_path']          = './assets/uploads/party_master_files/';
                $config['allowed_types']        = 'gif|jpg|png|jpeg';
                $config['overwrite'] = false;
                $this->load->library('upload', $config);
				if(!$this->upload->do_upload('gst_files'))
				{
					// $data['gstin_image']=$this->upload->data('file_name');
					$this->session->set_flashdata('error','Something Went Wrong! Image Not Uploaded');
					redirect(site_url('add-party'));
				}
				else
				{
					$data['gstin_image']=$this->upload->data('file_name');
				}
			}
			if(!empty($_FILES['trade_license_files']['name']))
			{
				$config['encrypt_name'] = TRUE;
				$config['upload_path']          = './assets/uploads/party_master_files/';
                $config['allowed_types']        = 'gif|jpg|png|jpeg';
                $config['overwrite'] = false;
                $this->load->library('upload', $config);
				if(!$this->upload->do_upload('trade_license_files'))
				{
					$data['tl_image']=$this->upload->data('file_name');
					$this->session->set_flashdata('error','Something Went Wrong! Image Not Uploaded');
					redirect(site_url('add-party'));
				}
				else
				{
					$data['tl_image']=$this->upload->data('file_name');
				}
			}
		}
		if($this->form_validation->run()==true && $this->Party_model->insert_party($data))
		{
			$this->session->set_flashdata('message','Data Inserted Successfully !');
			redirect($_SERVER["HTTP_REFERER"]);
		}
		else
		{
			$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
			$this->data['sel_cat'] = $this->Party_model->select_category();
			$bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => lang('Add_Vendor')));
    		$meta = array('page_title' => lang('Add_Vendor'), 'bc' => $bc);
			$this->page_construct('party/add_party',$meta,$this->data);	
		}
		
	}
	public function list_party()
	{
		$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $this->data['message'] = $this->session->flashdata('message');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('bank'), 'page' => lang('Bank')), array('link' => '#', 'page' => lang('List_Vendor')));
        $meta = array('page_title' => lang('List_Vendor'), 'bc' => $bc);
        $this->page_construct('party/list_party', $meta, $this->data);
	}
	public function edit_party($id)
	{
		$this->form_validation->set_rules('sname','Name','trim|required');
		$this->form_validation->set_rules('cop_name','Contact Person Name','trim|required');
		$this->form_validation->set_rules('contact_no','Contact No','trim|required');
		// $this->form_validation->set_rules('email_id','Email Id','trim|required');
		$this->form_validation->set_rules('address','Address','trim|required');
		if($this->form_validation->run()==true)
		{
			$data=array(
				'party_name' => $this->input->post('sname'),
				'contact_person_name' => $this->input->post('cop_name'),
				'contact_no' => $this->input->post('contact_no'),
				'email_id' => $this->input->post('email_id'),
				'address' => $this->input->post('address'),
				'pan_no' => $this->input->post('pan_no'),
				'gstin' => $this->input->post('gstin'),
				'tl_no' => $this->input->post('tl_no'),

			);
			if(!empty($_FILES['pan_files']['name']))
			{
				$config['encrypt_name'] = TRUE;
				$config['upload_path']          = './assets/uploads/party_master_files/';
                $config['allowed_types']        = 'gif|jpg|png|jpeg';
                $config['overwrite'] = false;
                $this->load->library('upload', $config);
				if(!$this->upload->do_upload('pan_files'))
				{
					$this->session->set_flashdata('error','Something Went Wrong! Image Not Uploaded');
					redirect(site_url('list-party'));
				}
				else
				{
					$data['pan_image']=$this->upload->data('file_name');
					unlink('assets/uploads/party_master_files/'.$this->input->post('pan_image'));
				}
			}
			if(!empty($_FILES['gst_files']['name']))
			{
				$config['encrypt_name'] = TRUE;
				$config['upload_path']          = './assets/uploads/party_master_files/';
                $config['allowed_types']        = 'gif|jpg|png|jpeg';
                $config['overwrite'] = false;
                $this->load->library('upload', $config);
				if(!$this->upload->do_upload('gst_files'))
				{
					
					$this->session->set_flashdata('error','Something Went Wrong! Image Not Uploaded');
					redirect(site_url('add-party'));
				}
				else
				{
					$data['gstin_image']=$this->upload->data('file_name');
					unlink('assets/uploads/party_master_files/'.$this->input->post('gstin_image'));
				}
			}
			if(!empty($_FILES['trade_license_files']['name']))
			{
				$config['encrypt_name'] = TRUE;
				$config['upload_path']          = './assets/uploads/party_master_files/';
                $config['allowed_types']        = 'gif|jpg|png|jpeg';
                $config['overwrite'] = false;
                $this->load->library('upload', $config);
				if(!$this->upload->do_upload('trade_license_files'))
				{
					
					$this->session->set_flashdata('error','Something Went Wrong! Image Not Uploaded');
					redirect(site_url('add-party'));
				}
				else
				{
					$data['tl_image']=$this->upload->data('file_name');
					unlink('assets/uploads/party_master_files/'.$this->input->post('tl_image'));
				}
			}
		}
		if($this->form_validation->run()==true && $this->Party_model->update_party($data,$id))
		{
			$this->session->set_flashdata('message','Data Updated Successfully !');
			redirect($_SERVER["HTTP_REFERER"]);
		}
		else
		{
			$this->data['party_dtl']=$this->Party_model->get_party_info($id);
			$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
			$this->data['sel_cat'] = $this->Party_model->select_category();
			$this->data['sel_party_allot_Cat'] = $this->Party_model->select_allot_category($id);
			$bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => lang('Edit_Vendor')));
    		$meta = array('page_title' => lang('Edit_Vendor'), 'bc' => $bc);
			$this->page_construct('party/edit_party',$meta,$this->data);	
		}
	}
	public function delete_party($id)
	{
		$info=$this->Party_model->get_party_info($id);
		if($this->Party_model->delete_party($id))
        {
        	unlink('assets/uploads/party_master_files/'.$info->tl_image);
        	unlink('assets/uploads/party_master_files/'.$info->pan_image);
        	unlink('assets/uploads/party_master_files/'.$info->gstin_image);
            $this->session->set_flashdata('message','Party Deleted Succesfully !');
            redirect(base_url('list-party'));
        }
	}
	public function Insert_category()
	{
		$this->form_validation->set_rules('category_name', 'Category Name', 'required');
        if($this->form_validation->run() == true)
        {
            $data = array(
                    'name'         => $this->input->post('category_name') ,
                );       
        }
        if($this->form_validation->run() == true && $this->Party_model->insert_category($data))
        {
            $this->session->set_flashdata('message', "Category Inserted Successfully ! ");
            redirect($_SERVER["HTTP_REFERER"]);
        }
        else
        {
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['message'] = $this->session->flashdata('message');
            $this->data['modal_js'] = $this->site->modal_js();
            $this->load->view($this->theme . 'party/create_category', $this->data);
        }
	}
}
?>