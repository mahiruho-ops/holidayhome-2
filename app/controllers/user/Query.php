<?php  defined('BASEPATH') OR exit('No direct script access allowed');
class Query extends MY_Controller
{
	function __construct()
    {
        // Initialization of class
        parent::__construct();
		if ( ! $this->loggedIn) {
            redirect(base_url());
            print_r("if");
		}
        // load the model
		$this->load->model('user/Query_Model');
		$this->load->library('form_validation');
    }
	public function index(){
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $this->data['list_query'] = $this->Query_Model->query_list();
        $this->data['header'] = 'headerHome';
		$this->page_userconstruct('query_list' , $this->data);
    }
    public function reply($id,$token_id){
        $id = $this->input->get_post('id');
        $token_id = $this->input->get_post('token_id');
        $this->form_validation->set_rules('query',"Message",'required');
		if($this->form_validation->run()===true){
            $id = $this->helper->decrypt_sha1($id);
            $token_id = $this->helper->decrypt_sha1($token_id);
            $data = array(
                'query_id'          => $id , 
                'token_id'          => $token_id , 
                'query'             => $this->input->post('query') , 
                'create_date'       => date("Y-m-d H:i:s") , 
            );
            $config['upload_path']   = 'assets/uploads/user_query_image/'; 
			$config['allowed_types'] = 'jpg|jpeg|png|gif|xlsx|xls|pdf'; 
			$config['overwrite'] = FALSE;
			$config['remove_spaces'] = TRUE;
			$type_name = explode(".",$_FILES['userfile']['name']);
			$image_name = rand(0,99999).date('YmdHis').".".$type_name[1];
			$config['file_name'] = $image_name;
			$this->load->library('upload', $config);
			$this->upload->initialize($config);
			if ( ! $this->upload->do_upload()) {
				$error = array('error' => $this->upload->display_errors());
			}
			else { 
				$data['upd_file'] = $image_name;
            }
		}
		if($this->form_validation->run()===true && $this->Query_Model->insert_query($id,$token_id,$data)){
            $this->session->set_flashdata('message','Reply Successfully against Token ID ('.$token_id.') !');
            redirect(base_url("query"));
		}
		else{
            $this->data['id'] = $id;
            $this->data['token_id'] = $token_id;
            $this->data['sel_msgs'] = $this->Query_Model->sel_querys($this->helper->decrypt_sha1($id),$this->helper->decrypt_sha1($token_id));
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->page_userconstruct('query_reply' , $this->data);
		}
    }
    public function query_view($id,$token_id){
        $id = $this->input->get_post('id');
        $token_id = $this->input->get_post('token_id');
        $this->data['sel_msgs'] = $this->Query_Model->sel_querys($this->helper->decrypt_sha1($id),$this->helper->decrypt_sha1($token_id));
		$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
		$this->page_userconstruct('query_view', $this->data);
    }

}