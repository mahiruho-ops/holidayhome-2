<?php

use Razorpay\Api\Api;

defined('BASEPATH') OR exit('No direct script access allowed');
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
            redirect('admin/login');
		}
		$hotel_id = $this->input->post('hotel_id');
		$cityId = $this->input->post('city');
		$stateId = $this->input->post('state');
		$checkin = $this->input->post('checkin');
		$checkout = $this->input->post('checkout');
		$searchTerm = $this->input->post('searchString');
		$dateRange = $this->input->post('daterange');
		
		$this->form_validation->set_rules('state',"Location",'required',array('required'=>'Please select location from search list.'));
		$this->form_validation->set_rules('checkin',"Arrival-Departure",'required',array('required'=>"Please select  check in  & check out dates."));
		if($this->form_validation->run()===true)
		{
			if(!empty($hotel_id))
			{
				redirect("admin/booking/hotel?" . $this->helper->buildGetQuery($_POST));
			}
			else{
				$this->data['hotels'] = $this->Booking_Model->search_hotel($stateId,$cityId,$checkin,$checkout,$this->Client_id);
			}

		}
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('admin/booking/search'), 'page' => lang('Hotel Booking')));
        $meta = array('page_title' => 'Hotel Booking', 'bc' => $bc);
        $this->data['state']=$this->Hotel_Model->getStatedata();
        $this->page_construct('booking/booking', $meta, $this->data);
	}
	
	public function add_user($aditional_data){
		$aditional_data=array(
			'first_name'=>'joy',
			'last_name'=>'saha',
			'address'=>'kolkata',
			'phone'=>'9876543234',
			'gender'=>'male',
			'state'=>36,
			'city'=>641,
			'pincode'=>34567845,
			'email'=>'hello@gmail.com',
		);
		print_r($this->Booking_Model->add_user($aditional_data));
		die();
	}
	
	public function hotel()
	{
		$this->helper->decrypt_get();
		$this->helper->getToPost();
		// $this->data['checkInDate'] = $this->sma->hrsd($_GET['checkin']);
		// $this->data['checkOutDate'] = $this->sma->hrsd($_GET['checkout']);

		$this->data['checkInDate'] = $_GET['checkin'];
		$this->data['checkOutDate'] = $_GET['checkout'];

		$this->data['hotel_id'] = $this->helper->encrypt_sha1($_GET['hotel_id']);

		
		//$this->data['hotel'] = $this->Hotel_details($_GET['hotel_id'], $_GET['checkin'], $_GET['checkout']);
		$this->data['hotel'] = $this->Booking_Model->hotel_summary($_GET['hotel_id'], $_GET['checkin'], $_GET['checkout']);
		$this->data['get_users']=$this->Booking_Model->get_user();
		
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('admin/booking/details'), 'page' => lang('Hotel Details')));
		$meta = array('page_title' => 'Hotel Details', 'bc' => $bc);
		
        $this->page_construct('booking/hotel', $meta, $this->data);

	}
	public function checkout(){

		
		// print_r($hotel);
		// print_r($this->input->get("room_types"));
		// $room_dtl = $this->input->get("room_types");
		// arsort($room_dtl);
		// // print_r($room_dtl);
		// foreach ($room_dtl as $hotel_key => $hotel_value) {
		// 	print_r($hotel_value);
		// 	print_r("<br>");
		// 	print_r("Room Availabel = ");
		// 	print_r(unserialize(base64_decode($hotel_value['avaibleRooms'])));
		// 	// print_r($value->avaibleRooms);
		// 	// foreach ($hotel_value as $key => $value) {
		// 		// print_r($value->avaibleRooms);
		// 		# code...
		// 	// }
		// }
		// die();
		$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('admin/booking/details'), 'page' => lang('Hotel Details')));
		$meta = array('page_title' => 'Hotel Details', 'bc' => $bc);
		$hotel_id = $this->helper->decrypt_sha1($this->input->get("hotel_id"));
		$this->data['hotel_id'] = $hotel_id;
		$this->data['hotel_detail'] = $this->Booking_Model->get_hotel_details($hotel_id);
		$this->data['hotel_images'] = $this->Booking_Model->hotel_images($hotel_id);
		
		$this->data['checkin_date'] = $this->input->get("checkin_date");
		$this->data['checkout_date'] = $this->input->get("checkout_date");
		$user = $this->input->get('user');
		if($user['user_id']==0)
		{

		}
		$this->data['user_dtl'] = ($this->input->get('user')['user_id']==0?(object)$this->input->get('user'):$this->Booking_Model->get_booking_user($this->input->get('user')['user_id']));
		$this->data['room_dtl'] = $this->Booking_Model->get_room_details_by_get_data($this->input->get('roomTypes'));
		$this->data['tax']=$this->Booking_Model->select_tax();
        $this->page_construct('booking/checkout', $meta, $this->data);
	}
	public function checkout_payment()
	{
		if($this->input->post("hotel_id") && $this->input->post("checkin_date") && $this->input->post("checkout_date")){
			if($this->input->post("user")["user_id"]==0){
				$user_data = $this->input->post("user");
			}else{
				$user_data = $this->input->post("user");
			}
			// print_r("<pre>");
				$booking = array(
					'hotel_id' => $this->input->post('hotel_id') , 
					'total_amount' => $this->input->post('total_amount'),
					'coupon_id' => $this->input->post('coupon'),
					'coupon_discount' => $this->input->post('coupon_discount_amount'),
					'discount_amount' => $this->input->post('addition_discount'),
					'gross_amount' => $this->input->post('gross_amount'),
					'pay_amount' => $this->input->post('pay_amount'),
					'create_date' => date("Y-m-d H:i:s"),
					'update_date' => date("Y-m-d H:i:s"),
					'payment_mode' => $this->input->post('payment_mode'),
				);
			foreach ($this->input->post('room') as $booking_key => $booking_value) {
				foreach ($booking_value['room_id'] as $key => $value) {
					$booking_room_data[] = array(
						'from_date' => $this->input->post("checkin_date") , 
						'to_date' => $this->input->post("checkout_date") , 
						'hotel_id' => $this->input->post("hotel_id") , 
						'room_id' => $value , 
						'room_type' => $booking_key , 
						'rate' => $booking_value['rate'] , 
						'canceled' => 0,
						'create_date' => date("Y-m-d H:i:s"),
						'update_date' => date("Y-m-d H:i:s")
					);
				}
			}
			$result = $this->Booking_Model->booking($user_data,$booking,$booking_room_data);
			if($result['error']==0 && $result['booking_id']!='' && $result['booking_id'] >0){
				$this->session->set_flashdata('message','Hotel Booked Successfully, Id is'.$result['booking_id'].' !');
				redirect("Booking_Controller/booking_details/".$this->helper->encrypt_sha1($result['booking_id']));
			}
		}
	}
	public function booking_extra_feature($booking_id){
		if ( ! $this->loggedIn) {
            redirect('login');
        }
		if($this->input->post('submit')){

			foreach ($this->input->post('description') as $key => $value) {
				$data[$key]=array(
					'booking_id'=> $booking_id,
					'description'=> $value,
					'price'=> $this->input->post('price')[$key],
					'create_by'=> $this->session->userdata('user_id') ,
					'create_date'=> date('Y-m-d H:i:s'),
					'client_id'=> $this->Client_id,
				);
			}
			// echo "<pre>";
			// print_r($data);
			// die();
		}
		if($this->input->post('submit') && $this->Booking_Model->insert_extra_expances($data)){
			$this->session->set_flashdata('message','data Inserted Successfully !');
			redirect($_SERVER['HTTP_REFFERER']);
		}
		else{
		$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('admin/booking/details'), 'page' => lang('Hotel Details')));
		$meta = array('page_title' => 'Hotel Details', 'bc' => $bc);
		
		$this->page_construct('booking/extra_charges', $meta, $this->data);
		}
	}

	public function edit_booking_extra_feature($booking_id){
		if ( ! $this->loggedIn) {
            redirect('login');
		}
		$booking_id=$this->helper->decrypt_sha1($booking_id);
		if($this->input->post('submit') && $this->Booking_Model->insert_extra_expances($booking_id)){
			
			$this->session->set_flashdata('message','Extra Expenses Inserted Successfully !');
			redirect($_SERVER['HTTP_REFFERER']);
		}
		else{
		$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
		$this->data['expances']=$this->Booking_Model->get_expances($booking_id);
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('admin/booking/details'), 'page' => lang('Hotel Details')));
		$meta = array('page_title' => 'Hotel Details', 'bc' => $bc);
		
		$this->page_construct('booking/edit_extra_charges', $meta, $this->data);
		}
	}
	public function get_autocomplete(){
		if(isset($_GET['term'])){
			$res=$this->Booking_Model->get_all_expenses($_GET['term']);
		}
        foreach ($res as $row) {
            $arr_res[] = array(
                'label'			=> $row->description,
            );
        }
		echo json_encode($arr_res);
	}
	// public function Hotel_detail($hotel_id=39, $checkin_date='2020-02-19', $checkOut_date='2020-02-29'){
	// 	$hotel_dtl= $this->Booking_Model->get_hotel_details($hotel_id);
	// 	$result=array();
	// 	if(!empty($hotel_dtl)){
	// 		$amenities=$this->Booking_Model->get_hotel_amenities($hotel_id);
	// 		$hotel_cat = $this->Offer_Condition_Model->get_hotel_category($hotel_id);
	// 		$hotel_img = $this->Booking_Model->hotel_images($hotel_id);
	// 		// print_r($amenities);
	// 		// die();
	// 		$room_count= $this->Booking_Model->get_total_room_count($hotel_id);
	// 		$res=array();
	// 		foreach ($hotel_cat as $key => $value) {
	// 			$avail_room=$this->Booking_Model->search_room_by_hotle_and_room_type($hotel_id,$value->cat_id,$checkin_date,$checkOut_date);
	// 			if(!empty($avail_room)){
	// 				$price_offer=$this->Offer_Condition_Model->getRoomsPriceWithOffer($hotel_id,$value->cat_id);
	// 				$facility=$this->Booking_Model->get_facility_byCat($value->cat_id);
	// 				$room_cat_dtl=$this->Booking_Model->get_cat_dtl($value->cat_id);
	// 				$res[$key]->price_rule_detail=$price_offer;
	// 				$res[$key]->category_detail=$room_cat_dtl;
	// 				$res[$key]->available_room=$avail_room;
	// 				$res[$key]->faclity=$facility;
	// 			}
	// 		}
	// 		$result['hotel_detail']=$hotel_dtl;
	// 		$result['hotel_images']=$hotel_img;
	// 		$result['amenities']=$amenities;
	// 		$result['room_count']=$room_count;
	// 		$result['available_detail']=$res;
	// 		echo "<pre>";
	// 		print_r($result);
	// 		die();
	// 		return $result;
	// 	}
	// 	else{
	// 		return array('msg' => 'oops ! This Hotel Is Not Active');
	// 	}
	// }
	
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
	public function get_razorpay_order_id_curl()
    {
        $url = 'https://api.razorpay.com/v1/orders';
        $ch = curl_init($url);
		curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
		curl_setopt($ch, CURLOPT_PROXYUSERPWD, "rzp_test_LslSff1SYhm6qV:9qCWVeX6FJfXTGKLeB9oyg6K");
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_POST, true);
       
        $data = ['amount'=>'5000', 'currency'=>'INR','receipt'=>'order_123456','payment_capture'=>'0'];
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
		
		
        $result = curl_exec($ch);
		curl_close($ch);
		print_r($result);
	}
	
	public function get_razorpay_order_id()
	{
		$this->load->library('razor');
		$razorpayOrder = $this->razor->create_order("rzp_test_LslSff1SYhm6qV","9qCWVeX6FJfXTGKLeB9oyg6K",5000,"1063");
		// $razorpayOrder = $this->Booking_Model->get_razorpay_order_id();
		// echo "<pre>";
		// print_r($razorpayOrder);
	}

	public function booking_detail($id){
		$booking_detail=$this->Booking_Model->get_booking_dtl($id);
		$success_room_detail=$this->Booking_Model->get_success_room_detail($id);
		$canceled_room_detail=$this->Booking_Model->get_canceled_room_detail($id);
		$success_payment_detail=$this->Booking_Model->get_success_payment_detail($id);
		$failed_payment_detail=$this->Booking_Model->failed_payment_detail($id);
		$user_detail=$this->Booking_Model->get_user_dtl($booking_detail->user_id);
		$hotel_detail=$this->Booking_Model->get_hotel_detail_by_booking($booking_detail->hotel_id);
		$hotel_images=$this->Booking_Model->get_hotel_images_by_booking($booking_detail->hotel_id);
		echo "<pre>";
		print_r($booking_detail);
		print_r($success_room_detail);
		print_r($canceled_room_detail);
		print_r($success_payment_detail);
		print_r($failed_payment_detail);
		print_r($user_detail);
		print_r($hotel_detail);
		print_r($hotel_images);
		die();
	}

	public function list_booking(){
		$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => 'List'));
            $meta = array('page_title' => 'Coupon List', 'bc' => $bc);
            $this->page_construct('booking/list_booking', $meta, $this->data);
	}
}