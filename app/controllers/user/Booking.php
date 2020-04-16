<?php  defined('BASEPATH') OR exit('No direct script access allowed');
class Booking extends MY_Controller
{
	function __construct()
    {
        // Initialization of class
        parent::__construct();

        // load the model
		$this->load->model('user/Home_Model');
		$this->load->model('user/Hotel');
		$this->load->library('form_validation');
    }
	// public function index(){
	// 	$data['hotel'] = $this->Home_Model->get_hotels();
	// 	$data['room'] = $this->Home_Model->get_room();
	// 	$data['room_facility'] = $this->Home_Model->get_room_facility();
	// 	$data['client_offer'] = $this->Home_Model->get_client_offer();
 //        $this->page_userconstruct('welcome', $data);
	// }

	// public function about(){
 //        $this->page_userconstruct('about');
	// }
	// public function contact(){
	// 	$this->page_userconstruct('contact');
	// }
	// public function destination(){
	// 	$this->page_userconstruct('destination');
	// }
	public function search_hotel(){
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
				redirect("booking/hotel?" . $this->helper->buildGetQuery($_POST));
			}
			else{
				$this->data['hotels'] = $this->Booking_Model->search_hotel($stateId,$cityId,$checkin,$checkout,$this->Client_id);
			}
		}
		$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
		$this->data['hotel_category'] = $this->Hotel->get_hotel_category();
		$this->page_userconstruct('hotels_list' , $this->data);
	}
	public function booking_hotel($data){
		if($this->session->userdata('failed_booking')){
			$this->session->unset_userdata(array('failed_booking'));
			redirect("mybooking/");
		}
		$this->helper->decrypt_get();
		$this->helper->getToPost();
		$this->data['checkInDate'] = $_GET['checkin'];
		$this->data['checkOutDate'] = $_GET['checkout'];
		$this->data['hotel_id'] = $this->helper->encrypt_sha1($_GET['hotel_id']);
		$this->data['hotel'] = $this->Booking_Model->hotel_summary($_GET['hotel_id'], $_GET['checkin'], $_GET['checkout']);
		if($this->data['hotel']['error']==0){
			$this->session->set_flashdata('error','You can not book ('.$this->data['hotel']['data']->hotel_name.') before '.$this->data['hotel']['data']->booking_before_day.' days  !');
			redirect($_SERVER['HTTP_REFERER']);
		}
		$this->data['get_users']=$this->Booking_Model->get_user();
		$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $this->page_userconstruct('booking_hotel_detail', $this->data);
	}
	public function checkout(){
		if($this->input->post('total_amount')>0){
		}else{
			redirect($_SERVER['HTTP_REFERER']);
		}
		$user_data = array(
			'user_id' => $this->input->post('user_id')
		);
		$booking = array(
			'hotel_id' 				=> $this->helper->decrypt_sha1($this->input->post('hotel_id')) , 
			'from_date' 			=> $this->input->post("checkin_date") ,
			'to_date' 				=> $this->input->post("checkout_date") ,
			'total_room_amount' 	=> $this->input->post('all_room_price'),
			// 'tax_percentage'		=> $this->input->post('gst'),
			'tax_amount' 			=> $this->input->post('total_gst'),
			'additional_tax' 		=> $this->input->post('service_charge'),
			'total_amount' 			=> $this->input->post('total_amount'),
			'coupon_id' 			=> $this->input->post('coupon'),
			'coupon_discount' 		=> $this->input->post('coupon_discount_amount'),
			'gross_amount' 			=> $this->input->post('gross_amount'),
			'discount_amount' 		=> $this->input->post('additional_discount'),
			'pay_amount' 			=> $this->input->post('pay_amount'),
			'create_date' 			=> date("Y-m-d H:i:s"),
			'update_date' 			=> date("Y-m-d H:i:s"),
			'payment_mode' 			=> $this->input->post('payment_mode'),
		);
		foreach ($this->input->post('roomTypes') as $room_types_key => $room_types_value) {
			$exp_not_select_room = explode(',',$room_types_value['not_select_room']);
			for ($i=0; $i < $room_types_value['roomCount']; $i++) { 
				$booking_room_data[] = array(
					'from_date' => $this->input->post("checkin_date") , 
					'to_date' => $this->input->post("checkout_date") , 
					'hotel_id' => $this->helper->decrypt_sha1($this->input->post('hotel_id')) , 
					'room_id' => $exp_not_select_room[$i] , 
					'room_type' => $room_types_value['category_id'] , 
					'rate' => $room_types_value['base_price'] , 
					'canceled' => 0,
					'create_date' => date("Y-m-d H:i:s"),
					'update_date' => date("Y-m-d H:i:s")
				);
			}
		}
		$hotel = $this->Booking_Model->hotel_summary($this->helper->decrypt_sha1($this->input->post('hotel_id')), $this->input->post('checkin_date'), $this->input->post('checkout_date'));
		$available_rooms = array();
		$i=0;
		foreach ($hotel['room_types'] as $hotel_key => $hotel_value) {
			foreach ($hotel_value['available_rooms'] as $available_rooms_key => $available_rooms_value) {
				$available_rooms[$i]=$available_rooms_value['id'];
				$i++;
			}
		}
		$booking_rooms = array_column($booking_room_data,'room_id');
		$match = array_intersect($available_rooms, $booking_rooms);
		if (!array_diff($booking_rooms,$match)) 
		{
			$result = $this->Booking_Model->booking($user_data,$booking,$booking_room_data);
			if($this->input->post('payment_mode')=="cash"){
			// 	if($result['error']==0 && $result['booking_id']!='' && $result['booking_id'] >0){
			// 		$this->session->set_flashdata('message','Hotel Booked Successfully, Id is'.$result['booking_id'].' !');
			// 		redirect(AUTHOR_URL.'booking/view/'.$this->helper->encrypt_sha1($result['booking_id']));
			// 	}
			}else{
				$data_result = $this->helper->buildGetQuery($result);
				$this->session->set_userdata(array('failed_booking'=>$result['booking_id']));
				redirect("user/Payment/make_payment/?".$data_result);
			}
		}
		else{
			$this->session->set_flashdata('error','Room is not Available !');
			redirect($_SERVER['HTTP_REFERER']); 
		}
	}
	// // public function hotels_list(){
	// // 	// echo "<pre>";
	// // 	// print_r($_POST);
	// // 	// die();
	// // 	// if ($this->input->post('submit')!='') {
	// // 		// die("HI");
	// // 		// $date=explode('-',$this->input->post('daterange'));
	// // 		// $data = array(
	// // 		// 	'location' => $this->input->post('location'),
	// // 		// 	'startdate' => $date[0],
	// // 		// 	'enddate' => $date[1],
	// // 		// 	'person' => $this->input->post('person'),
	// // 		// 	'child' => $this->input->post('child'),
 // //   //          );
	// // 	// echo "<pre>";
	// // 	// print_r($data);
	// // 	// die();
	// // 	// } 
	// // 	// if(!empty($this->input->post('submit')) && $this->Home_Model->search_hotels($data)){
	// // 		// echo "dgzdsgvz";
	// // 		// die();
	// // 		// redirect('hotels_list');
	// // 	// }else {
	// // 		// echo "pages";
	// // 		// die();
	// // 		$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
	// // 		$this->data['get_hotel'] = $this->Home_Model->get_hotels();
	// // 		$this->data['get_facilities'] = $this->Home_Model->get_room_facility();
	// // 		$this->data['get_room'] = $this->Home_Model->get_room();
	// // 		$this->data['get_category'] = $this->Home_Model->get_category();
	// // 		// echo "<pre>";
	// // 		// print_r($this->data['get_hotel']);
	// // 		// die();
	// // 		$this->page_userconstruct('hotels_list' , $this->data);
	// // 	// }
		
		
	// // }
	// // public function tour_details($id){
	// // 	// $id = $id;
	// // 	$this->data['get_hotel_by_id'] = $this->Home_Model->get_hotel_by_id($id);
	// // 	$this->data['get_facilities'] = $this->Home_Model->get_room_facility();
	// // 	$this->data['get_room'] = $this->Home_Model->get_room();
	// // 	$this->data['get_category'] = $this->Home_Model->get_category();
	// // 	$this->page_userconstruct('tour_details', $this->data);
	// // }
	// public function user_login(){
	// 	// $data['footer']='false';
	// 	$this->page_userconstruct('login');
	// }
	// public function user_signup(){
	// 	// $data['header']=true;
	// 	// $data['footer']='false';
	// 	$this->page_userconstruct('signup');
	// }
	// public function get_autocomplete(){
	// 	if (isset($_GET['term'])) {
			
	// 		  $result = $this->site->search_location($_GET['term']);
	// 		  $res = $this->Home_Model->search_state_city($_GET['term']);
	// 		  $final_res=array_merge($result,$res);
	// 		  // echo "<pre>";
	// 		  // print_r($res);
	// 		  // die();
	// 	   	if (count($final_res) > 0) {
	// 	    foreach ($final_res as $row)
	// 	     	$arr_result[] = array(
	// 				'label'			=> $row->address,
	// 				'id'			=> array('hotel_id'=>$row->hotel_id,'state_id'=>$row->stateID,'city_id'=>$row->cityID),
	// 			);
	// 	     	echo json_encode($arr_result);
	// 	   	}
	// 	  //  	foreach ($res as $row)
	// 	  //    	$arr_res[] = array(
	// 			// 	'label'			=> $row->address,
	// 			// 	'id'			=> array('hotel_id'=>'','state_id'=>$row->stateID,'city_id'=>$row->cityID),
	// 			// );
	// 	  //    	echo json_encode($arr_res);
	// 	  //  	}
	// 	  //  	$final_res=array_merge($arr_result,$arr_res);
	// 	  //  	echo json_encode($final_res);
	// 	}
	// }

}