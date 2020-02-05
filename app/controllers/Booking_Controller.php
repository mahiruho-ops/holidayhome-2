<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * 
 */
class Booking_Controller extends MY_Controller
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
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('Booking'), 'page' => lang('Hotel Booking')));
        $meta = array('page_title' => 'Hotel Booking', 'bc' => $bc);
        $this->page_construct('booking/booking', $meta, $this->data);
	}

	 // public function ajaxPro()
  //   {
  //       $query = $this->input->get('query');
  //       $this->db->like('city', $query);
  //       echo "string";
  //       die();
  //       $data = $this->db->get("city")->result();
  //       echo json_encode( $data);
  //   }
	// function get_autocomplete(){
 //        if (isset($_GET['term'])) {
 //            $result = $this->blog_model->search_blog($_GET['term']);
 //            if (count($result) > 0) {
 //            foreach ($result as $row)
 //                $arr_result[] = $row->blog_title;
 //                echo json_encode($arr_result);
 //            }
 //        }
 //    }
	function get_autocomplete(){
		if (isset($_GET['term'])) {
		  	$result = $this->Booking_Model->search_blog($_GET['term']);
		  	// print_r($result);
		  	// die();
		   	if (count($result) > 0) {
		    foreach ($result as $row)
		     	$arr_result[] = array(
					'label'			=> $row->blog_title,
					'description'	=> $row->blog_description,
				);
		     	echo json_encode($arr_result);
		   	}
		}
	}
}