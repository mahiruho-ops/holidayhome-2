<?php defined('BASEPATH') OR exit('No direct script access allowed');
class DateOfBirth extends MY_Controller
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
    public function insert_dob_details()
    {
        // echo "<pre>";
        // print_r($_POST);
        // die();
        // $this->form_validation->set_rules('register_no', 'Date of Register', 'required');
        // $this->form_validation->set_rules('page_no', 'Page no', 'required');
        // $this->form_validation->set_rules('thana', 'Thana name', 'required');
        // $this->form_validation->set_rules('year', 'Year', 'required');
        // $this->form_validation->set_rules('district', 'District name', 'required');
        // $this->form_validation->set_rules('location', 'Location name', 'required');
        if(!empty($this->input->post('submit')))
        {
            foreach ($this->input->post('reg_sl_no') as $key => $value) {
                $data[]=array(
                    'register_no'           => $this->input->post('register_no') ,
                    'page_no'               => $this->input->post('page_no'),
                    'thana'                 => $this->input->post('thana'),
                    'year'                  => $this->input->post('year'),
                    'district'              => $this->input->post('district') ,
                    'location'              => $this->input->post('location'),

                    'reg_sl_no'             => $this->input->post('reg_sl_no')[$key] ,
                    // 'reg_sl_date'           => $this->sma->fsd($this->input->post('reg_sl_date')[$key]),
                    'dt_of_register'        => $this->sma->fsd($this->input->post('dt_of_register')[$key]),
                    'dt_of_birth'           => $this->sma->fsd($this->input->post('dt_of_birth')[$key]) ,
                    'sex'                   => $this->input->post('sex')[$key] ,
                    'child_name'            => $this->input->post('child_name')[$key] ,
                    'birth_place'           => $this->input->post('birth_place')[$key] ,
                    'addrs'                 => $this->input->post('addrs')[$key] ,
                    'father_name'           => $this->input->post('father_name')[$key] ,
                    'father_literacy'       => $this->input->post('father_literacy')[$key] ,
                    'father_occupation'     => $this->input->post('father_occupation')[$key] ,
                    'father_nationality'    => $this->input->post('father_nationality')[$key] ,
                    'father_religion'       => $this->input->post('father_religion')[$key] ,
                    'mother_name'           => $this->input->post('mother_name')[$key] ,
                    'mother_literacy'       => $this->input->post('mother_literacy')[$key] ,
                    'mother_occupation'     => $this->input->post('mother_occupation')[$key] ,
                    'mother_nationality'    => $this->input->post('mother_nationality')[$key] ,
                    'mother_religion'       => $this->input->post('mother_religion')[$key] ,
                    'mother_complt_age'     => $this->input->post('mother_complt_age')[$key] ,
                    'ordr_of_birth'         => $this->input->post('ordr_of_birth')[$key] ,
                    'atten_of_delivery'     => $this->input->post('atten_of_delivery')[$key] ,
                    'informant_cont'        => $this->input->post('informant_cont')[$key] ,
                    'remarks'               => $this->input->post('remarks')[$key] ,
                );
            }
        // echo "<pre>";
        // print_r($data);
        // die();
        }
        if(!empty($this->input->post('submit')) && $this->DOB_Model->insert_dob_details($data))
        {
            // echo "hello";
            // die();
            $this->session->set_flashdata('message', "Date of Birth Details Inserted Successfully ! ");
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
            $this->page_construct('dob/create_dob_detail', $meta, $this->data);
        }
        // echo "string";
    }
    // ==============================
    public function list_dob_info()
    {
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $this->data['message'] = $this->session->flashdata('message');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('bank'), 'page' => lang('Bank')), array('link' => '#', 'page' => lang('List_Bank')));
        $meta = array('page_title' => lang('List_Bank'), 'bc' => $bc);
        $this->page_construct('dob/list_dob_detail', $meta, $this->data);
    }
    // ==============================
    public function view_dob_details($id)
    {
        $this->data['id'] = $id;
        $this->data['dob_info']=$this->DOB_Model->get_dob_info($id);
        // echo "<pre>";
        // print_r($this->data['dob_info']);
        // die();
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('bank'), 'page' => lang('Bank')), array('link' => '#', 'page' => lang('List_Bank')));
        $meta = array('page_title' => lang('List_Bank'), 'bc' => $bc);
        $this->page_construct('dob/view_dob_item', $meta, $this->data);
    }
    // =============================
    
    public function update_dob_details($id)
    {
        $this->form_validation->set_rules('register_no', 'Register no', 'required');
        $this->form_validation->set_rules('page_no', 'Page no', 'required');
        $this->form_validation->set_rules('thana', 'Thana Name', 'required');
        $this->form_validation->set_rules('year', 'Year', 'required');
        $this->form_validation->set_rules('district', 'District', 'required');
        $this->form_validation->set_rules('location', 'Location', 'required');
        if($this->form_validation->run() == true)
        {
            $data = array(
                    'register_no'           => $this->input->post('register_no'),
                    'page_no'               => $this->input->post('page_no') ,
                    'thana'                 => $this->input->post('thana'),
                    'year'                  => $this->input->post('year'),
                    'district'              => $this->input->post('district') ,
                    'location'              => $this->input->post('location'),

                    'reg_sl_no'             => $this->input->post('reg_sl_no'),
                    // 'reg_sl_date'           => $this->sma->fsd($this->input->post('reg_sl_date')),
                    'dt_of_register'        => $this->sma->fsd($this->input->post('dt_of_register')),
                    'dt_of_birth'           => $this->sma->fsd($this->input->post('dt_of_birth')) ,
                    'sex'                   => $this->input->post('sex') ,
                    'child_name'            => $this->input->post('child_name') ,
                    'birth_place'           => $this->input->post('birth_place') ,
                    'addrs'                 => $this->input->post('addrs') ,
                    'father_name'           => $this->input->post('father_name') ,
                    'father_literacy'       => $this->input->post('father_literacy') ,
                    'father_occupation'     => $this->input->post('father_occupation') ,
                    'father_nationality'    => $this->input->post('father_nationality') ,
                    'father_religion'       => $this->input->post('father_religion') ,
                    'mother_name'           => $this->input->post('mother_name'),
                    'mother_literacy'       => $this->input->post('mother_literacy') ,
                    'mother_occupation'     => $this->input->post('mother_occupation') ,
                    'mother_nationality'    => $this->input->post('mother_nationality') ,
                    'mother_religion'       => $this->input->post('mother_religion') ,
                    'mother_complt_age'     => $this->input->post('mother_complt_age') ,
                    'ordr_of_birth'         => $this->input->post('ordr_of_birth') ,
                    'atten_of_delivery'     => $this->input->post('atten_of_delivery'),
                    'informant_cont'        => $this->input->post('informant_cont') ,
                    'remarks'               => $this->input->post('remarks') ,
                );   
            // echo "<pre>";
            // print_r($data);
            // die();
        }
        if($this->form_validation->run() == true && $this->DOB_Model->update_dob_details($data,$id))
        {
            // echo "hello";
            // die();
            $this->session->set_flashdata('message', "Date of Birth Details Updated Successfully ! ");
            redirect(base_url('list-dob'));
        }
        else
        {
        // echo "error";
        // die();
            // $this->data['scheme']=$this->Scheme_model->get_scheme_dtl();
            $this->data['id'] = $id;
            $this->data['dob_info']=$this->DOB_Model->get_dob_info($id);
            // print_r($this->data['dob_info']);
            // die();
            // $this->data['sel_bank'] = $this->Bank_Model->select_bank();
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['message'] = $this->session->flashdata('message');
            $this->data['user_list'] = $user_list;
            $this->data['modal_js'] = $this->site->modal_js();
            $this->page_construct('dob/edit_dob_detail', $meta, $this->data);
        }
        // echo "string";
    }
    public function delete_dob($id)
    {
        // echo $id;
        // die();
        // $this->DOB_Model->delete_dob_details($id);
        // redirect($_SERVER['HTTP_REFERER']);
        if($this->DOB_Model->delete_dob_details($id))
        {
            $this->session->set_flashdata('message', "Date of Birth Deleted successfully.");
            redirect($_SERVER["HTTP_REFERER"]);
        }
    }
    // public function nationality_list($id)
    // {
        
    //     if($this->DOB_Model->delete_dob_details($id))
    //     {
    //         $this->session->set_flashdata('message', "Date of Birth Deleted successfully.");
    //         redirect($_SERVER["HTTP_REFERER"]);
    //     }
    // }

}
