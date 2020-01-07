<?php defined('BASEPATH') OR exit('No direct script access allowed');

class DateOfDeath extends MY_Controller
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
    

    // =============================
    public function insert_dod_details()
    {
        if(!empty($this->input->post('submit')))
        {
        // echo "<pre>";
        // print_r($_POST);
        // die();
            foreach ($this->input->post('register_no') as $key => $value) {
                $data[]=array(
                    'register_no'           => $this->input->post('register_no')[$key],
                    'page_no'               => $this->input->post('page_no')[$key],
                    'sl_no'                 => $this->input->post('sl_no')[$key],
                    'registration_no'       => $this->input->post('registration_no')[$key],
                    'dt_of_register'        => $this->sma->fsd($this->input->post('dt_of_register')[$key]),
                    'dt_of_birth'           => $this->sma->fsd($this->input->post('dt_of_birth')[$key]),
                    'body_name'             => $this->input->post('body_name')[$key],
                    'father_or_hsbnd'       => $this->input->post('father_or_hsbnd')[$key],
                    'father_name'           => $this->input->post('father_name')[$key],
                    'place_of_death'        => $this->input->post('place_of_death')[$key] ,
                    'age'                   => $this->input->post('age')[$key] ,

                    'gender'                => $this->input->post('gender')[$key] ,
                    'marital_status'        => $this->input->post('marital_status')[$key] ,
                    'occupation'            => $this->input->post('occupation')[$key] ,
                    'religion'              => $this->input->post('religion')[$key] ,
                    'nationality'           => $this->input->post('nationality')[$key] ,
                    'prmnent_addrs'         => $this->input->post('prmnent_addrs')[$key] ,

                    'cause_of_death'        => $this->input->post('cause_of_death')[$key] ,
                    'medical_certified'     => $this->input->post('medical_certified')[$key] ,
                    'medical_atntion_rcvd'  => $this->input->post('medical_atntion_rcvd')[$key] ,
                    'informant_name'        => $this->input->post('informant_name')[$key] ,
                    'informant_cont'        => $this->input->post('informant_cont')[$key],
                    'informant_addrs'       => $this->input->post('informant_addrs')[$key] ,
                );
            }

        // echo "<pre>";
        // print_r($data);
        // die();
        }

        if(!empty($this->input->post('submit')) && $this->DOD_Model->insert_dod_details($data))
        {

            // echo "hello";
            // die();
            $this->session->set_flashdata('message', "Date of Death Details Inserted Successfully ! ");
            redirect($_SERVER["HTTP_REFERER"]);
        }
        else
        {

            // echo "error";
            // die();
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['message'] = $this->session->flashdata('message');
            $this->data['user_list'] = $user_list;
            $this->data['modal_js'] = $this->site->modal_js();
            $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('bank'), 'page' => lang('Bank')), array('link' => '#', 'page' => lang('List_Bank')));
            $meta = array('page_title' => lang('List_Bank'), 'bc' => $bc);
            $this->page_construct('dod/create_dod_detail', $meta, $this->data);
        }
        // echo "string";
    }

    // ==============================


    public function list_dod_info()
    {
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $this->data['message'] = $this->session->flashdata('message');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('bank'), 'page' => lang('Bank')), array('link' => '#', 'page' => lang('List_Bank')));
        $meta = array('page_title' => lang('List_Bank'), 'bc' => $bc);
        $this->page_construct('dod/list_dod_detail', $meta, $this->data);
    }

    // ==============================


    public function view_dod_details($id)
    {
        $this->data['id'] = $id;
        $this->data['dod_info']=$this->DOD_Model->get_dod_info($id);
        // echo "<pre>";
        // print_r($this->data['dod_info']);
        // die();
        
        $this->page_construct('dod/view_dod_item', $meta, $this->data);
    }

    // =============================

    public function update_dod_details($id)
    {
        $this->form_validation->set_rules('register_no', 'Register no', 'required');
        $this->form_validation->set_rules('page_no', 'Page no', 'required');
        $this->form_validation->set_rules('sl_no', 'Sl no', 'required');
        $this->form_validation->set_rules('registration_no', 'Registration no', 'required');
        $this->form_validation->set_rules('dt_of_register', 'Date of register', 'required');
        $this->form_validation->set_rules('dt_of_birth', 'Date of Birth', 'required');
        $this->form_validation->set_rules('body_name', 'body name', 'required');

        if($this->form_validation->run() == true)
        {
            $data = array(
                    'register_no'           => $this->input->post('register_no'),
                    'page_no'               => $this->input->post('page_no'),
                    'sl_no'                 => $this->input->post('sl_no'),
                    'registration_no'       => $this->input->post('registration_no'),
                    'dt_of_register'        => $this->sma->fsd($this->input->post('dt_of_register')),
                    'dt_of_birth'           => $this->sma->fsd($this->input->post('dt_of_birth')),
                    'body_name'             => $this->input->post('body_name'),
                    'father_or_hsbnd'       => $this->input->post('father_or_hsbnd'),
                    'father_name'           => $this->input->post('father_name'),
                    'place_of_death'        => $this->input->post('place_of_death'),
                    'age'                   => $this->input->post('age'),

                    'gender'                => $this->input->post('gender'),
                    'marital_status'        => $this->input->post('marital_status'),
                    'occupation'            => $this->input->post('occupation'),
                    'religion'              => $this->input->post('religion'),
                    'nationality'           => $this->input->post('nationality'),
                    'prmnent_addrs'         => $this->input->post('prmnent_addrs'),

                    'cause_of_death'        => $this->input->post('cause_of_death'),
                    'medical_certified'     => $this->input->post('medical_certified'),
                    'medical_atntion_rcvd'  => $this->input->post('medical_atntion_rcvd'),
                    'informant_name'        => $this->input->post('informant_name'),
                    'informant_cont'        => $this->input->post('informant_cont'),
                    'informant_addrs'       => $this->input->post('informant_addrs'),
                );   

            // echo "<pre>";
            // print_r($data);
            // die();
        }

        if($this->form_validation->run() == true && $this->DOD_Model->update_dod_details($data,$id))
        {

            // echo "hello";
            // die();
            $this->session->set_flashdata('message', "Date of Death Details Updated Successfully ! ");
            redirect(base_url('list-dod'));
        }
        else
        {

        // echo "error";
        // die();
            $this->data['id'] = $id;
            $this->data['dod_info']=$this->DOD_Model->get_dod_info($id);

            // print_r($this->data['dod_info']);

            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['message'] = $this->session->flashdata('message');
            $this->data['user_list'] = $user_list;
            $this->data['modal_js'] = $this->site->modal_js();

            $this->page_construct('dod/edit_dod_detail', $meta, $this->data);
        }
        // echo "string";
    }


    public function delete_dod($id)
    {
        // echo $id;
        // die();
        // $this->dod_Model->delete_dod_details($id);
        // redirect($_SERVER['HTTP_REFERER']);

        if($this->DOD_Model->delete_dod_details($id))
        {
            $this->session->set_flashdata('message', "Date of Death Deleted successfully.");
            redirect($_SERVER["HTTP_REFERER"]);
        }
    }

    public function get_registration_dtl()
    {
        $this->data['getvalue'] = $getvalue;
        echo $this->data['getvalue'];
        die();
        // 'getvalue' => $this->input->post('getvalue'),
        // $data['getvalue'] = $this->DOD_Model->get_registration_info($data,$id);
        // $this->load->view('add-dod',$data); 
    }


}
