<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * 
 */
class Booking_Controller extends MY_Controller
{
	function __construct()
	{
		parent :: __construct();
        $this->lang->load('auth', $this->Settings->user_language);
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters($this->config->item('error_start_delimiter', 'ion_auth'), $this->config->item('error_end_delimiter', 'ion_auth'));
        $this->load->library('ion_auth');
        $this->check_permission();
	}

	public function search_hotel(){
		if ( ! $this->loggedIn) {
            redirect('login');
        }
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('admin/booking/search'), 'page' => lang('Hotel Booking')));
        $meta = array('page_title' => 'Hotel Booking', 'bc' => $bc);
        $this->data['state']=$this->Hotel_Model->getStatedata();
        $this->page_construct('booking/booking', $meta, $this->data);
	}
	public function check_hotel_details_availibility($hotel_id=null, $checkin_date=null, $checkOut_date=null){
		$hotel_dtl= $this->Booking_model->get_hotel_detail($hotel_id);
		if(!empty($hotel_dtl)){
			$amenities=$this->Booking_model->get_hotel_amenities($hotel_id);
			$hotel_cat = $this->Offer_Condition_Model->get_hotel_category($hotel_id);
			$room_count= $this->Booking_model->get_total_room_count($hotel_id);
		}
		else{
			return array('msg' => 'This Hotel Is Not Active');
		}
	}
	// public function index(){
 //        if ( ! $this->loggedIn) {
 //            redirect('login');
 //        }
 //        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
 //        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('Booking'), 'page' => lang('Hotel Booking')));
 //        $meta = array('page_title' => 'Hotel Booking', 'bc' => $bc);
 //        $this->page_construct('booking/booking', $meta, $this->data);
	// }
	
	// function get_autocomplete(){
	// 	if (isset($_GET['term'])) {
	// 		  $result = $this->Home_Model->search_location($_GET['term']);
	// 		//   print_r($result);
	// 		//   die();
	// 	   	if (count($result) > 0) {
	// 	    foreach ($result as $row)
	// 	     	$arr_result[] = array(
	// 				'label'			=> $row->address,
	// 				// 'description'	=> $row->blog_description,
	// 			);
	// 	     	echo json_encode($arr_result);
	// 	   	}
	// 	}
	// }
}