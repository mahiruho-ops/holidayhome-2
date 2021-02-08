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
	public function search()
	{
		$this->helper->decrypt_get();
		// var_dump($this->input->get()); die();
		$hotel_id = $this->input->get('hotel_id');
		$cityId = $this->input->get('city');
		$stateId = $this->input->get('state');
		$checkin = $this->input->get('checkin');
		$checkout = $this->input->get('checkout');
		$searchTerm = $this->input->get('searchString');
		$dateRange = $this->input->get('daterange');
		$filter = $this->input->get('filter');
		$this->form_validation->set_data($this->input->get());
		if(empty($hotel_id))
		{

			$this->form_validation->set_rules('state',"Location",'required',array('required'=>'Please select location from search list.'));
		}
		$this->form_validation->set_rules('checkin',"Arrival-Departure",'required',array('required'=>"Please select check in  & check out dates."));
		// var_dump($this->form_validation->run(),$hotel_id,$cityId);die();
		if($this->form_validation->run()===true)
		{
			if(!empty($hotel_id))
			{
				//var_dump($this->helper->buildGetQuery($_GET));die();
				redirect("booking/hotel?" . $this->helper->buildGetQuery($_GET));
			}
			else{
				// var_dump($stateId,$cityId,$checkin,$checkout,$this->Client_id);
				// die();
				$this->data['hotels'] = $this->Booking_Model->search_hotel($stateId,$cityId,$checkin,$checkout,0,$filter);
			}
		}
		$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
		$this->data['hotel_category'] = $this->Hotel->get_hotel_category();
		$this->page_userconstruct('hotels_list' , $this->data);
	}
	public function search_hotel(){
		//var_dump($this->input->get('filter')); die();
		// $enc_city = $this->helper->encrypt_sha1($cityId);
		// var_dump($enc_city,$cityId,$this->helper->decrypt_sha1($enc_city),$this->helper->decrypt_sha1($cityId));die();


		$hotel_id = set_value_get('hotel_id');
		$cityId = set_value_get('city');
		$stateId = set_value_get('state');
		$checkin = set_value_get('checkin',get_cookie('checkin'));
		$checkout = set_value_get('checkout',get_cookie('checkout'));
		$searchString = set_value_get('searchString');
		$daterange = set_value_get('daterange',get_cookie('daterange'));
		$filter = $this->input->get('filter');

		$checkin = empty($checkin) ? date('Y-m-d') : $checkin;
		$checkout = empty($checkout) ? date('Y-m-d', strtotime(' +1 day')) : $checkout;
		if(empty($searchString) && !empty($hotel_id))
		{
			$searchString = $this->input->get('hotel_name'); 
		}

		$daterange = empty($daterange) ? date('D, d M', strtotime($checkin)) . ' - ' . date('D, d M', strtotime($checkout)) : $daterange;
		
		//var_dump($query);die();

		set_cookie("hotel_id",$hotel_id,86400);
		set_cookie("city",$cityId,86400);
		set_cookie("state",$stateId,86400);
		set_cookie("checkin",$checkin,86400);
		set_cookie("checkout",$checkout,86400);
		set_cookie("searchString",$searchString,86400);
		set_cookie("daterange",$daterange,86400);

		$query = array(
			'hotel_id' => $hotel_id,
			'city' => $cityId,
			'state' => $stateId,
			'checkin' => $checkin,
			'checkout' => $checkout,
			'searchString'=> $searchString,
			'daterange' => $daterange,
			'filter' => $filter
		);
		redirect("search?". $this->helper->buildGetQuery($query));

		//var_dump(get_cookie("daterange"),$_COOKIE); die();
		
		
	}
	public function booking_hotel(){
		// var_dump($_GET);
		// die();
		if($this->session->userdata('failed_booking')){
			$this->session->unset_userdata(array('failed_booking'));
			redirect("mybooking/");
		}
		$this->helper->decrypt_get();
		$this->helper->getToPost();
		$checkin =  set_value_get('checkin',get_cookie('checkin'));
		$checkout =  set_value_get('checkout',get_cookie('checkout'));
		$checkin = empty($checkin) ? date('Y-m-d') : $checkin;
		$checkout = empty($checkout) ? date('Y-m-d', strtotime(' +1 day')) : $checkout;
		$this->data['checkOutDate'] =$checkout;
		$this->data['checkInDate'] = $checkin;
		$this->data['hotel_id'] = $_GET['hotel_id'];
		$this->data['hotel'] = $this->Booking_Model->hotel_summary($_GET['hotel_id'], $checkin, $checkout);
		if(isset($this->data['hotel']['error'])){
			
				if($this->data['hotel']['error']==0){
					$this->session->set_flashdata('error','You can not book ('.$this->data['hotel']['data']->hotel_name.') before '.$this->data['hotel']['data']->booking_before_day.' days  !');
					redirect($_SERVER['HTTP_REFERER']);
				}
			
		}
		//$this->data['get_users']=$this->Booking_Model->get_user();
		$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $this->page_userconstruct('booking_hotel_detail', $this->data);
	}
	public function checkout(){
		if ( ! $this->loggedIn) {
            redirect('login');
        }
		if($this->input->post('total_amount')<=0){
			redirect($_SERVER['HTTP_REFERER']);
		}
		$user_data = array(
			'user_id' => $this->input->post('user_id')
		);
		$booking = array(
			'hotel_id' 				=> $this->input->post('hotel_id'), 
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
					'hotel_id' => $this->input->post('hotel_id') , 
					'room_id' => $exp_not_select_room[$i] , 
					'room_type' => $room_types_value['category_id'] , 
					'rate' => $room_types_value['base_price'] , 
					'canceled' => 0,
					'create_date' => date("Y-m-d H:i:s"),
					'update_date' => date("Y-m-d H:i:s")
				);
			}
		}
		$hotel = $this->Booking_Model->hotel_summary($this->input->post('hotel_id'), $this->input->post('checkin_date'), $this->input->post('checkout_date'));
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

	function pay_through_link($order_id)
	{
		/*$data_result = array(
                            'user_id' => $user_id,
                            'amount' => $booking['pay_amount'] ,
                            'order_id' => $booking_id_data['order_id'],
                            'payment_method' => $booking['payment_mode'], 
                            'booking_id' => $booking_id_data['booking_id'] ,
                            'client_id' => $booking_id_data['client_id']
                        );*/
        //var_dump($this);die();
        // $this->session->unset_userdata('link_order_id');
        unset($_SESSION['link_order_id']);
        $booking = $this->Booking_Model->get_booking_detail_by_order_id($order_id);
        //$booked_for = $this->site->getUser($booking->user_id);
        $rooms=$this->Booking_Model->getBookedRoomByBookingId($booking->id);
        $payments=$this->Payment_Model->getSuccessfullPaymentDetail($booking->id);
        $hotel = $this->Booking_Model->get_hotel_details($booking->hotel_id,1);
        $this->data['booking'] = $booking;
        //$this->data['booked_for'] = $booked_for;
        $this->data['rooms'] =$rooms;
        $this->data['payments'] = $payments;
        $this->data['hotel'] = $hotel;
        $this->data['header'] = 'headerLink';
        $this->data['footer'] = 'footerLink';
		$this->page_userconstruct('booking/pay_through_link',$this->data);
	}

	public function pay()
	{
		$_SESSION['link_order_id'] = $this->input->post('order_id');
		$this->session->set_userdata('link_order_id',$this->input->post('order_id'));
		$result = $this->input->post();
		unset($result['token']);
		$data_result = $this->helper->buildGetQuery($result);
		$this->session->set_userdata(array('failed_booking'=>$result['booking_id']));
					redirect("Payment_Controller/make_payment/?".$data_result);
	}
}