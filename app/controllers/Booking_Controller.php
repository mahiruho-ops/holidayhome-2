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
		if ( ! $this->loggedIn) {
            redirect('admin/login');
		}
        $this->lang->load('auth', $this->Settings->user_language);
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters($this->config->item('error_start_delimiter', 'ion_auth'), $this->config->item('error_end_delimiter', 'ion_auth'));
        $this->load->library('ion_auth');
		$this->load->model('Payment_Model');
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
		$this->form_validation->set_rules('checkin',"Arrival-Departure",'required',array('required'=>"Please select check in  & check out dates."));

		$user_hotel = $this->site->getUserHotel();
		if(!empty($hotel_id) && count($user_hotel) > 0)
		{
			$hotel_id_list = implode(',', $user_hotel);
			//var_dump($hotel_id_list);die();
			$this->form_validation->set_rules('hotel_id','Location',"in_list[$hotel_id_list]",array(
				//'required'=>'Please select location from search list.',
				'in_list'=>'You do not have access to selected hotel. Please select another hotel'
			));
		}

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
		//var_dump($this->data['hotels'][0]['hotel_images']);die();
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link'=>AUTHOR_URL.'booking/list','page'=>'Bookings'), array('link' => site_url('admin/booking/search'), 'page' => lang('Hotel Booking')));
        $meta = array('page_title' => 'Hotel Booking', 'bc' => $bc);
        $this->data['state']=$this->Hotel_Model->getStatedata();
        $this->page_construct('booking/booking', $meta, $this->data);
	}

	public function validate_room_type($roomTypes)
	{
		 // var_dump($roomTypes);
		// die();
		$this->form_validation->set_message('validate_room_type','You must select atleast one room');
		return false;
	}
	
	public function hotel()
	{
		if ( ! $this->loggedIn) {
            redirect('admin/login');
		}
		$this->form_validation->set_rules('customer_type','Customer Type','required',array('required'=>'You must select type of customer.'));
		if(!empty($_POST['customer_type']))
		{
			if($this->input->post('customer_type')=='existing')
			{
				$this->form_validation->set_rules('user[user_id]',"Customer",'required',array('required'=>'Please select a customer.'));
			}
			elseif ($this->input->post('customer_type')=='new') {
				$this->form_validation->set_rules('user[first_name]','First name','required');
				$this->form_validation->set_rules('user[last_name]','Last name','required');
				$this->form_validation->set_rules('user[phone]','Phone','required');
				$this->form_validation->set_rules('user[email]','Email','valid_email');
				$this->form_validation->set_rules('user[gender]','Gender','required');
				$this->form_validation->set_rules('user[state]','State','required');
				$this->form_validation->set_rules('user[city]','City','required');
				$this->form_validation->set_rules('user[pincode]','Pincode','required');
				$this->form_validation->set_rules('user[address]','Address','required');
				$this->form_validation->set_rules('user[pfno]', "PF no", 'trim|is_unique[users.pf_no]');
        		$this->form_validation->set_rules('user[share_account_no]', "Share account no", 'trim|is_unique[users.share_account_no]');
			}
		}

		if(empty($this->input->post('roomTypes')) || max(array_column($this->input->post('roomTypes'),'roomCount')) <= 0)
		{
			
			$this->form_validation->set_rules('roomTypes','Room Type','callback_validate_room_type');
			
		}
		if($this->form_validation->run() === true)
		{
			$data = $this->helper->buildGetQuery($this->input->post(),0);
			//var_dump($this->input->post(),$data);die();
			redirect('admin/booking/step1?'.$data);
		}
		else{
			//var_dump($_SERVER,$this->input->get());die();
			$this->helper->decrypt_get();
			$this->helper->getToPost();
			
			if(!$this->site->isHotelAllowed($_GET['hotel_id']))
			{
				$this->session->set_flashdata('error',"You do not have access to this hotel.");
				redirect('admin/booking/search');
			}

			$this->data['checkInDate'] = $_GET['checkin'];
			$this->data['checkOutDate'] = $_GET['checkout'];
			$this->data['hotel_id'] = $this->helper->encrypt_sha1($_GET['hotel_id']);
			$this->data['hotel'] = $this->Booking_Model->hotel_summary($_GET['hotel_id'], $_GET['checkin'], $_GET['checkout'],0,true);
			//hotel_detail

			if(isset($this->data['hotel']['error']) && $this->data['hotel']['error']=='advance_booking_error'){
				$this->session->set_flashdata('error',"Only <strong>{$this->data['hotel']['advance_booking_day']} days</strong> of advance booking is allowed for <strong>{$this->data['hotel']['hotel_detail']['hotel_name']}</strong>");
				redirect($_SERVER['HTTP_REFERER']);
			}

			//$this->data['get_users']=$this->Booking_Model->get_user();
	        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
	        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('admin/booking/details'), 'page' => lang('Hotel Details')));
			$meta = array('page_title' => 'Hotel Details', 'bc' => $bc);
	        $this->page_construct('booking/hotel', $meta, $this->data);
		}
	}
	public function checkout(){
		if ( ! $this->loggedIn) {
            redirect('admin/login');
		}
		//var_dump($_SERVER,$this->helper->decrypt_sha1($this->input->get("hotel_id")));
		//var_dump($this->input->get());die();
		if($this->session->userdata('failed_booking')){
			$booking_id = $this->session->userdata('failed_booking');
			$this->session->unset_userdata(array('failed_booking'));
			$this->session->set_flashdata('error','Hotel Booking Incompleted, Id is'.$booking_id.' !');
			redirect(AUTHOR_URL.'booking/view?id='.$this->helper->encrypt_sha1($booking_id,true));
		}
		// $this->form_validation->set_rules('user[]',"Customer",'required',array('required'=>'You must select a customer.'));
		// $this->form_validation->set_rules('roomTypes','Room type','required',array('required'=>'You must select atleast a room'));
		// var_dump($this->input->get('roomTypes'),max(array_column($this->input->get('roomTypes'),'roomCount')),$this->input->post('roomTypes'),$this->form_validation->run(),validation_errors());die();

		if(empty($this->input->get('roomTypes')) || max(array_column($this->input->get('roomTypes'),'roomCount')) <= 0)
		{
			$this->session->set_flashdata('error','You must select atleast one room');
			redirect($_SERVER['HTTP_REFERER']);
		}
		$_POST['daterange'] = $_GET['daterange'];
		$_POST['searchString'] = $_GET['searchString'];
		$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('admin/booking/details'), 'page' => lang('Hotel Details')));
		$meta = array('page_title' => 'Hotel Details', 'bc' => $bc);
		$hotel_id = $this->helper->decrypt_sha1($this->input->get("hotel_id"));
		$this->data['hotel_id'] = $hotel_id;
		$this->data['hotel_detail'] = $this->Booking_Model->get_hotel_details($hotel_id);
		$this->data['hotel_images'] = $this->Booking_Model->hotel_images($hotel_id);
		$this->data['checkin_date'] = $this->input->get("checkin");
		$this->data['checkout_date'] = $this->input->get("checkout");
		$this->data['taxes'] = $this->site->getValidTaxes($this->Client_id);
		$user;
		if($this->input->get('customer_type') == 'existing')
			$user = $this->site->getUser($this->input->get('user')['user_id']);
		else if ($this->input->get('customer_type') == 'new') {
			$user = (object)$this->input->get('user');
			$user->user_id = 0;
		}
		//$user = $this->input->get('user');
		//var_dump($user);die();
		$this->data['user_dtl'] = $user;
		// $this->data['user_dtl'] = (empty($user['user_id'])?(object)$this->input->get('user'):$this->site->getUser($this->input->get('user')['user_id']));
		$this->data['room_dtl'] = $this->Booking_Model->get_room_details_by_get_data($this->input->get('roomTypes'),$user);
		$this->data['tax']=$this->Booking_Model->select_tax($hotel_id);
		//var_dump($this->data['tax']);die();
		$this->data['loggedInUser'] = $this->site->getUser();
		//var_dump($this->data);die();
        $this->page_construct('booking/checkout', $meta, $this->data);
	}
	public function final_review()
	{
		if ( ! $this->loggedIn) {
            redirect('admin/login');
		}
		

		$data = $this->input->post();
		$this->data['back_path'] = $_POST['back_path'];
		//var_dump($data['back_path'],$_POST['back_path']);
		unset($data['back_path']);
		if(empty($data['user']['user_id']))
		{
			$data['user'] = $data['user'];
		}
		else
			$data['user'] = (array)$this->site->getUser($data['user']['user_id']);

		$data['hotel_detail'] = $this->Booking_Model->get_hotel_details($data['hotel_id']);
		$data['hotel_images'] = $this->Booking_Model->hotel_images($data['hotel_id']);

		$this->data['booking_data'] = $data;

		$bc = array(array('link' => base_url(), 'page' => lang('home')),array('link' => site_url('admin/booking/list'), 'page' => lang('Bookings')),array('link' =>"#", 'page' => lang('Review')));
		$meta = array('page_title' => 'Final Review', 'bc' => $bc);
		
		$this->page_construct('booking/final_review', $meta, $this->data);
			
	}
	public function checkout_payment()
	{
		//var_dump($this->input->post('room'));die();
		if ( ! $this->loggedIn) {
            redirect('admin/login');
		}
		if($this->input->post("hotel_id") && $this->input->post("checkin_date") && $this->input->post("checkout_date"))
		{
			$user_data = $this->input->post("user");
			$booking = array(
				'hotel_id' 				=> $this->input->post('hotel_id') , 
				'from_date' 			=> $this->input->post("checkin_date") ,
				'to_date' 				=> $this->input->post("checkout_date") ,
				'total_room_amount' 	=> $this->input->post('all_room_price'),
				'tax_amount' 			=> $this->input->post('gst_price'),
				'additional_tax' 		=> $this->input->post('total_tax_charge'),
				'total_amount' 			=> $this->input->post('bill_amount'),
				'coupon_id' 			=> $this->input->post('coupon'),
				'coupon_discount' 		=> $this->input->post('coupon_discount_amount'),
				'discount_amount' 		=> $this->input->post('additional_discount'),
				'gross_amount' 			=> $this->input->post('gross_amount'),
				'pay_amount' 			=> $this->input->post('pay_amount'),
				'create_date' 			=> date("Y-m-d H:i:s"),
				'update_date' 			=> date("Y-m-d H:i:s"),
				'payment_mode' 			=> $this->input->post('payment_mode'),
				'sd' 					=> $this->input->post('sd'),
				'emergency_contact'		=> $this->input->post('emergency_contact'),
				'emergency_contact_no'	=> $this->input->post('emergency_contact_no'),
				'sms_mobile'			=> $this->input->post('sms_mobile'),
			);
			$kyc = $this->input->post('kyc');
			$room_count = count($this->input->post('room'));
			foreach ($this->input->post('room') as $booking_key => $booking_value) {
				$exp_not_select_room = explode(',',$booking_value['not_select_room']);
				if($booking_value['room_ids']){
					foreach ($booking_value['room_ids'] as $key => $value) {
						$booking_room_data[] = array(
							'from_date' => $this->input->post("checkin_date") , 
							'to_date' => $this->input->post("checkout_date") , 
							'hotel_id' => $this->input->post("hotel_id") , 
							'room_id' => $value , 
							'room_type' => $booking_key , 
							'rate' => $booking_value['rate'] , 
							'canceled' => 0,
							'create_date' => date("Y-m-d H:i:s"),
							'update_date' => date("Y-m-d H:i:s"),
							'caution_money'=> $booking_value['caution_money'],
							'gst_value'=> $booking_value['gst_value'],
							'gst_rate'=> $booking_value['gst_rate']
						);
					}
				}else{
					for ($i=0; $i < $booking_value['room_count'] ; $i++) { 
						$booking_room_data[] = array(
							'from_date' => $this->input->post("checkin_date") , 
							'to_date' => $this->input->post("checkout_date") , 
							'hotel_id' => $this->input->post("hotel_id") , 
							'room_id' => $exp_not_select_room[$i] , 
							'room_type' => $booking_key , 
							'rate' => $booking_value['rate'] , 
							'canceled' => 0,
							'create_date' => date("Y-m-d H:i:s"),
							'update_date' => date("Y-m-d H:i:s"),
							'caution_money'=> $booking_value['caution_money'],
							'gst_value'=> $booking_value['gst_value'],
							'gst_rate'=> $booking_value['gst_rate']
						);
					}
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
			//var_dump($user_data,$booking,$booking_room_data); die();
			if (!array_diff($booking_rooms,$match)) 
			{
				$result = $this->Booking_Model->booking($user_data,$booking,$booking_room_data,$kyc);
				if($this->input->post('payment_mode')=="cash"){
					if($result['error']==0 && $result['booking_id']!='' && $result['booking_id'] >0){
						$this->session->set_flashdata('message','Hotel Booked Successfully, Id is'.$result['booking_id'].' !');
						redirect(AUTHOR_URL.'booking/view?id='.$this->helper->encrypt_sha1($result['booking_id'],true));
					}
				}else
				{
						//if($this->input->post('payment_mode')=="pay_through_link")
					$url = base_url("pay/{$result['order_id']}");
					$message = "<p>Please click on the link given below to make payment.<br/>" . $url."</p>";
					if(!$this->sma->send_email($this->input->post('link_email'),"Payment link",$message,"holidayhome@mahiruho.com","Holiday Home"))
					{
						$this->session->set_flashdata("error","Email not sent");
						//show_error($this->email->print_debugger());
					}

					//send email

					
					// $config = Array(
					// 	'protocol' => 'smtp',
					// 	'smtp_host' => 'mail.mahiruho.com',
					// 	'smtp_port' => 465,
					// 	'smtp_user' => 'holidayhome@mahiruho.com',
					// 	'smtp_pass' => '1-1Xa3{^@f)a',
					// 	'mailtype' => 'html',
					// 	'charset' => 'iso-8859-1',
					// 	'wordwrap' => TRUE
					// );
					// $this->load->library('email', $config);
					// $this->email->set_newline("\r\n");
					// $this->email->from('holidayhome@mahiruho.com');
					// $this->email->to($this->input->post('link_email'));
					// $this->email->subject("Payment Link");
					// $this->email->message("Please click on the link given below to make payment.\r\n" . $url);
					
					redirect(AUTHOR_URL.'booking/view?id='.$this->helper->encrypt_sha1($result['booking_id'],true));
				}
				// else{
				// 	$data_result = $this->helper->buildGetQuery($result);
				// 	$this->session->set_userdata(array('failed_booking'=>$result['booking_id']));
				// 	redirect("Payment_Controller/make_payment/?".$data_result);
				// }
			}else{
				$this->session->set_flashdata('error','Room is not Available !');
				redirect(AUTHOR_URL.'booking/search'); 
			}
		}
	}
	public function generate_approval_request()
	{
		//var_dump($this->input->post('room'));die();
		if ( ! $this->loggedIn) {
            redirect('admin/login');
		}
		if($this->input->post("hotel_id") && $this->input->post("checkin_date") && $this->input->post("checkout_date"))
		{
			$user_data = $this->input->post("user");
			$booking = array(
				'hotel_id' 				=> $this->input->post('hotel_id') , 
				'from_date' 			=> $this->input->post("checkin_date") ,
				'to_date' 				=> $this->input->post("checkout_date") ,
				'total_room_amount' 	=> $this->input->post('all_room_price'),
				'tax_amount' 			=> $this->input->post('gst_price'),
				'additional_tax' 		=> $this->input->post('total_tax_charge'),
				'total_amount' 			=> $this->input->post('bill_amount'),
				'coupon_id' 			=> $this->input->post('coupon'),
				'coupon_discount' 		=> $this->input->post('coupon_discount_amount'),
				'discount_amount' 		=> $this->input->post('additional_discount'),
				'gross_amount' 			=> $this->input->post('gross_amount'),
				'pay_amount' 			=> $this->input->post('pay_amount'),
				'create_date' 			=> date("Y-m-d H:i:s"),
				'update_date' 			=> date("Y-m-d H:i:s"),
				//'payment_mode' 			=> $this->input->post('payment_mode'),
				'sd' 					=> $this->input->post('sd'),
				'status'				=> 'Waiting for approval',
				'booking_type'			=> $this->input->post('booking_type'),
				'payment_mode'			=> empty($_POST['payment_mode']) ? 'cash' : $this->input->post('payment_mode'),
				'management_room'		=> $this->input->post('management_room'),
				'by_management'			=> isset($user_data['is_management']) ? $user_data['is_management'] : 0,
				'emergency_contact'		=> $this->input->post('emergency_contact'),
				'emergency_contact_no'	=> $this->input->post('emergency_contact_no'),
				'sms_mobile'			=> $this->input->post('sms_mobile'),
			);
			$kyc = $this->input->post('kyc');
			$room_count = count($this->input->post('room'));
			foreach ($this->input->post('room') as $booking_key => $booking_value) {
				$exp_not_select_room = explode(',',$booking_value['not_select_room']);
				if($booking_value['room_ids']){
					foreach ($booking_value['room_ids'] as $key => $value) {
						$booking_room_data[] = array(
							'from_date' => $this->input->post("checkin_date") , 
							'to_date' => $this->input->post("checkout_date") , 
							'hotel_id' => $this->input->post("hotel_id") , 
							'room_id' => $value , 
							'room_type' => $booking_key , 
							'rate' => $booking_value['rate'] , 
							'canceled' => 0,
							'create_date' => date("Y-m-d H:i:s"),
							'update_date' => date("Y-m-d H:i:s"),
							'caution_money'=> $booking_value['caution_money'],
							'gst_value'=> $booking_value['gst_value'],
							'gst_rate'=> $booking_value['gst_rate']
						);
					}
				}else{
					for ($i=0; $i < $booking_value['room_count'] ; $i++) { 
						$booking_room_data[] = array(
							'from_date' => $this->input->post("checkin_date") , 
							'to_date' => $this->input->post("checkout_date") , 
							'hotel_id' => $this->input->post("hotel_id") , 
							'room_id' => $exp_not_select_room[$i] , 
							'room_type' => $booking_key , 
							'rate' => $booking_value['rate'] , 
							'canceled' => 0,
							'create_date' => date("Y-m-d H:i:s"),
							'update_date' => date("Y-m-d H:i:s"),
							'caution_money'=> $booking_value['caution_money'],
							'gst_value'=> $booking_value['gst_value'],
							'gst_rate'=> $booking_value['gst_rate']
						);
					}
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
			//var_dump($user_data,$booking,$booking_room_data); die();
			if (!array_diff($booking_rooms,$match)) 
			{
				$result = $this->Booking_Model->add_booking($user_data,$booking,$booking_room_data,$kyc);
				if($result != 0)
				{
					redirect(AUTHOR_URL.'booking/view?id=' . $this->helper->encrypt_sha1($result,true)); 
				}
				else
				{
					$this->session->set_flashdata('error','Something went wrong...!');
					redirect(AUTHOR_URL.'booking/search'); 	
				}
			}else{
				$this->session->set_flashdata('error','Room is not Available !');
				redirect(AUTHOR_URL.'booking/search'); 
			}
		}
	}
	public function booking_extra_feature($booking_id){
		$booking_id = $this->input->get_post('id');
		$order_id = $this->input->get('order_id');
		//var_dump($booking_id,$this->helper->decrypt_sha1($booking_id));die();
		$this->form_validation->set_rules('room_no',"Room Number",'required');
		$this->form_validation->set_rules('order_date',"Order Date",'required');
		if($this->form_validation->run()===true)
		{
			foreach ($this->input->post('description') as $key => $value) {
				$data[$key]=array(
					'booking_id'=> $this->helper->decrypt_sha1($booking_id),
					'room_id'=>$this->input->post('room_no'),
					'order_date'=>$this->sma->cidf($this->input->post('order_date')),
					'description'=> $value,
					'rate'=> $this->input->post('rate')[$key],
					'quantity'=> $this->input->post('quantity')[$key],
					'gst'=>$this->input->post('gst')[$key],
					'total_amount'=>$this->input->post('amount')[$key],
					'create_by'=> $this->session->userdata('user_id') ,
					'create_date'=> date('Y-m-d H:i:s'),
					'client_id'=> $this->Client_id,
				);
			}
		}
		if($this->form_validation->run()===true && $this->Booking_Model->insert_extra_expances($data)){
			$this->session->set_flashdata('message','Expanse added successfully.');
			redirect(AUTHOR_URL."booking/view?id=".urlencode($booking_id));
			
		}else{
			$this->data['id'] = $booking_id;
			$this->data['sel_room'] = $this->Booking_Model->select_room_by_booking_id($this->helper->decrypt_sha1($booking_id));
			$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
			$bc = array(array('link' => base_url(), 'page' => lang('home')),array('link' => site_url('admin/booking/list'), 'page' => lang('Bookings')),array('link' => site_url('admin/booking/view?id='.urlencode($booking_id)), 'page' => $order_id), array('link' =>"#", 'page' => lang('Add expenses')));
			$meta = array('page_title' => 'Add expenses', 'bc' => $bc);
			
			$this->page_construct('booking/extra_charges', $meta, $this->data);
		}
	}

	public function edit_booking_extra_feature($booking_id){
		if ( ! $this->loggedIn) {
            redirect('admin/login');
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
	public function booking_detail(){
		$id = $this->input->get_post('id');
		$decrypted_id = $this->helper->decrypt_sha1($id);
		$this->data['booking']=$this->Booking_Model->get_booking_detail($decrypted_id);
		$booking_detail = $this->data['booking'];
		$this->data['success_room_detail']=$this->Booking_Model->getBookedRoomByBookingId($decrypted_id);
		//$this->data['canceled_room_detail']=$this->Booking_Model->getCanceledRoomByBookingId($decrypted_id);
		//$this->data['success_payment_detail']=$this->Payment_Model->getSuccessfullPaymentDetail($decrypted_id);
		//$this->data['failed_payment_detail']=$this->Payment_Model->getFailedPaymentDetail($decrypted_id);
		$this->data['booked_for']=$this->site->getUser($booking_detail->user_id);
		$this->data['hotel']=$this->Booking_Model->get_hotel_details($booking_detail->hotel_id,1);
		$this->data['hotel_images']=$this->Booking_Model->hotel_images($booking_detail->hotel_id);
		$this->data['sel_checkin_details'] = $this->Booking_Model->select_booking_checkin_detail_by_id($decrypted_id);
		//$this->data['sel_extea_exp'] = $this->Booking_Model->select_extra_exp_detail_by_id($decrypted_id);
		$this->data['facilities'] = $this->Booking_Model->get_booking_facility($decrypted_id);
		$this->data['kyc'] = $this->Booking_Model->get_kyc_detail($decrypted_id);
		$this->data['id'] = urlencode($id);
		$bc = array(array('link' => base_url('admin'), 'page' => lang('home')), array('link' => site_url('admin/booking/list'), 'page' => lang('Bookings')),array('link'=>'#','page'=>$booking_detail->order_id));
		$meta = array('page_title' => "Booking #$booking_detail->order_id", 'bc' => $bc);
		
		$this->page_construct('booking/booking_detail', $meta, $this->data);

	}

	public function modify(){
		$id = $this->input->get_post('id');
		$decrypted_id = $this->helper->decrypt_sha1($id);
		$this->data['booking']=$this->Booking_Model->get_booking_detail($decrypted_id);
		$booking_detail = $this->data['booking'];
		
		$this->form_validation->set_rules('checkin',"Arrival-Departure",'required',array('required'=>"Please select check in  & check out dates."));
		if($this->form_validation->run() === true && $this->Booking_Model->rescheduleBooking($booking_detail,$this->input->post('checkin'), $this->input->post('checkout')))
		{
			$this->session->set_flashdata('message','Request for rescheduling placed successfully');
			redirect(AUTHOR_URL.'booking/view?id=' . $booking_detail->id); 
			//var_dump($available_rooms,$rooms,$booking_room_data);die();

		}
		
		$this->data['hotel']=$this->Booking_Model->get_hotel_details($booking_detail->hotel_id,1);
		$this->data['booked_for']=$this->site->getUser($booking_detail->user_id);
		$this->data['hotel_images']=$this->Booking_Model->hotel_images($booking_detail->hotel_id);
		
		
		
		
		$this->data['id'] = urlencode($id);
		$bc = array(array('link' => base_url('admin'), 'page' => lang('home')), array('link' => site_url('admin/booking/list'), 'page' => lang('Bookings')),array('link'=>'#','page'=>$booking_detail->order_id));
		$meta = array('page_title' => "Booking #$booking_detail->order_id", 'bc' => $bc);
		
		$this->page_construct('booking/modify', $meta, $this->data);

	}

	public function caution_money_adjustment()
	{
		$id = $this->input->get_post('id');
		$decrypted_id = $this->helper->decrypt_sha1($id);
		$this->data['booking']=$this->Booking_Model->get_booking_detail($decrypted_id);
		$booking_detail = $this->data['booking'];
		$this->data['caution_money_data'] = $this->Booking_Model->get_caution_money_data($decrypted_id);



		$this->form_validation->set_rules('refund_to','Refund To','required');
		if($this->form_validation->run()===true)
		{
			$data = array(
				'booking_id'		=>	$decrypted_id,
				'deposited_amount'	=>	$booking_detail->sd,
				'refunded_amount'	=>	$this->input->post('refunded_amount'),
				'refunded_to'			=>	$this->input->post('refund_to'),
				'created_by'			=> $this->session->userdata('user_id') ,
				'created_on'		=> date('Y-m-d H:i:s')
			);
		}
		if($this->form_validation->run()===true && $this->Booking_Model->adjust_caution_money($data))
		{
			$this->session->set_flashdata('message','Caution money adjustment done successfully!');
			redirect(AUTHOR_URL."booking/sd-adjustment?id=".urlencode($id));
		}
		else
		{
			$this->data['success_room_detail']=$this->Booking_Model->getBookedRoomByBookingId($decrypted_id);
			$this->data['rooms']=$this->Booking_Model->getBookingRooms($decrypted_id);
			$this->data['success_payment_detail']=$this->Payment_Model->getSuccessfullPaymentDetail($decrypted_id);
			//$this->data['failed_payment_detail']=$this->Payment_Model->getFailedPaymentDetail($decrypted_id);
			$this->data['booked_for']=$this->site->getUser($booking_detail->user_id);
			$this->data['hotel']=$this->Booking_Model->get_hotel_details($booking_detail->hotel_id,1);
			$this->data['hotel_images']=$this->Booking_Model->hotel_images($booking_detail->hotel_id);
			$this->data['sel_checkin_details'] = $this->Booking_Model->select_booking_checkin_detail_by_id($decrypted_id);
			//$this->data['sel_extea_exp'] = $this->Booking_Model->select_extra_exp_detail_by_id($decrypted_id);
			$facilities = $this->Booking_Model->get_booking_facility($decrypted_id,1,1);
			$this->data['damage_facility'] = array_column($facilities, 'damaged_status','room_no');
			//var_dump($damage_facility,$this->data['rooms']);die();
			//var_dump($facilities,array_column($facilities, 'damaged_status','room_no'));die();
			$this->data['id'] = $id;
			$bc = array(array('link' => base_url('admin'), 'page' => lang('home')), array('link' => site_url('admin/booking/list'), 'page' => lang('Bookings')),array('link'=>'#','page'=>$booking_detail->order_id));
			$meta = array('page_title' => "Booking #$booking_detail->order_id", 'bc' => $bc);
			
			$this->page_construct('booking/caution_money_adjustment', $meta, $this->data);		
		}
	}

	public function approve(){
		// if($this->Admin)
		// {
			$id = $this->helper->decrypt_sha1($this->input->get('id'));
			$booking = $this->Booking_Model->get_booking_detail($decrypted_id);
			if($this->Booking_Model->updateBookingStatus($id,($booking->booking_type=='general'?'Incomplete':"Booked")))
			{
				$this->session->set_flashdata('message','Booking approved');	
			}
			else
			{
				$this->session->set_flashdata('error','Failed... Try again!');
			}
			redirect($_SERVER['HTTP_REFERER']);
		// }
	}
	public function reject()
	{
		// if($this->Admin)
		// {
			$id = $this->helper->decrypt_sha1($this->input->post('id'));
			if($this->Booking_Model->updateBookingStatus($id,'Rejected'))
			{
				$this->session->set_flashdata('message','Booking rejected');
			}
			else{
				$this->session->set_flashdata('error','Failed... Try again!');	
			}

			redirect($_SERVER['HTTP_REFERER']);
		// }	
	}
	public function index(){
		if ( ! $this->loggedIn) {
            redirect('admin/login');
		}
		$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
		$this->data['hotels'] =  $this->Booking_Model->get_hotels_for_booking_list();
		$bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => 'List'));
		$meta = array('page_title' => 'Booking List', 'bc' => $bc);
		$this->page_construct('booking/booking_search', $meta, $this->data);
	}
	public function cancel_booking(){
		//var_dump($this->input->post());die();
		$id = $this->input->get_post('id');

        if($_POST['submit']){
        	$booking_id = $this->helper->decrypt_sha1($this->input->post('id'));
        	$status = "Canceled";
        	$this->Booking_Model->updateBookingStatus($booking_id,$status,$this->input->post('submit'));
        	$this->session->set_flashdata('message','Booking Canceled Successfully !');
        	redirect(AUTHOR_URL.'booking/view/?id='.urlencode($id));
        }else{
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['id'] = $id;
            $this->data['message'] = $this->session->flashdata('message');
            $this->data['modal_js'] = $this->site->modal_js();
            $this->load->view($this->theme . 'booking/booking_cancel', $this->data);
        }
	}
	public function pay_booking_due(){
		$id = $this->input->get_post('id');
		$gross_amount = $this->input->get_post('gross_amount');
		$paid_amount = $this->input->get_post('paid_amount');
		$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $this->data['id'] = $id;
        $this->data['gross_amount'] = $this->helper->decrypt_sha1($gross_amount);
        $this->data['paid_amount'] = $this->helper->decrypt_sha1($paid_amount);
        $this->data['message'] = $this->session->flashdata('message');
        $this->data['modal_js'] = $this->site->modal_js();
        $this->load->view($this->theme . 'booking/booking_due_pay', $this->data);
	}
	public function get_booking_due_amount(){
		$id = $this->input->get_post('id');
		if($this->input->post('pay_amount')=='')
		{
			$this->session->set_flashdata('error','Due Amount Required!');
			redirect($_SERVER['HTTP_REFERER']);
		}
		if($this->input->post('payment_mode')==''){
			$this->session->set_flashdata('error','Payment Mode Required!');
			redirect($_SERVER['HTTP_REFERER']);
		}
        $data = array(
        	'booking_id' 	=> $this->helper->decrypt_sha1($this->input->post('id')) , 
        	'amount' 		=> str_replace( ',', '', $this->input->post('pay_amount')) , 
        	'payment_mode' 	=> $this->input->post('payment_mode') , 
        );
        $booking_id = $this->helper->decrypt_sha1($this->input->post('id'));
        $result = $this->Booking_Model->booking_due_pay($booking_id,$data);
        if($this->input->post('payment_mode')=="cash"){
			if($result['error']==0 && $result['booking_id']!='' && $result['booking_id'] >0){
				$this->session->set_flashdata('message','Hotel Booked Successfully, Id is '.$result['booking_id'].' !');
				redirect($_SERVER['HTTP_REFERER']);
			}
		}else{
			$data_result = $this->helper->buildGetQuery($result);
			redirect("Payment_Controller/make_payment/?".$data_result);
		}
	}
	public function booking_checkin(){
		//var_dump($this->input->post(),$_FILES['checkin']);die();
		$id = $this->input->get_post('id');
		$booking_id = $this->helper->decrypt_sha1($id);
		$this->form_validation->set_message('matches', '{field} must match with KYC detail entered at the time of booking.');
		$this->form_validation->set_rules('checkin_date',"CheckIn Date",'required');
		$this->form_validation->set_rules('checkin[]',"Contact detail",'required',array('required'=>"You must enter detail for at least one guest."));
		if(!empty($this->input->post('checkin')))
			$this->form_validation->set_rules('primary_contact',"Primary Contact",'required',array('required'=>"You must select one guest as primary contact"));
		$primary_contact = $this->input->post('primary_contact');
		if($primary_contact != null)
		{
			if(!empty($_POST['kyc_name']))
			{
				$this->form_validation->set_rules('kyc_name','KYC Name','required');

				$this->form_validation->set_rules("checkin[$primary_contact][name]",'Primary contact\'s name','required|matches[kyc_name]');
			}
			else
			{
				$this->form_validation->set_rules("checkin[$primary_contact][name]",'Primary contact\'s name','required');	
			}
			if(!empty($_POST['kyc_document_type']))
			{
				$this->form_validation->set_rules('kyc_document_type','KYC Document type','required');
				$this->form_validation->set_rules("checkin[$primary_contact][id_type]",'Primary contact\'s Document Type','required|matches[kyc_document_type]');
			}
			else
			{
				$this->form_validation->set_rules("checkin[$primary_contact][id_type]",'Primary contact\'s Document Type','required');	
			}
			if(!empty($_POST['kyc_document_no']))
			{
				$this->form_validation->set_rules('kyc_document_no','KYC Document no','required');
				$this->form_validation->set_rules("checkin[$primary_contact][id_no]",'Primary contact\'s ID no','required|matches[kyc_document_no]');
			}else
			{
				$this->form_validation->set_rules("checkin[$primary_contact][id_no]",'Primary contact\'s ID no','required');
			}
			
			if(empty($_FILES['checkin']['name'][$primary_contact]['image']))
			{
				$this->form_validation->set_rules("checkin[$primary_contact][image]",'Primary Contact','required',array('required'=>'A passport size photo copy of Primary contact is required'));
			}
			if(empty($_FILES['checkin']['name'][$primary_contact]['documentimage']))
			{
				$this->form_validation->set_rules("checkin[$primary_contact][documentimage]",'Primary Contact','required',array('required'=>'Primary contact\'s document scan copy is required'));
			}
		}
		
		if($this->form_validation->run()===true)
		{
		//var_dump($this->form_validation->run(),$this->input->post(),validation_errors(),$_FILES['checkin']);
			$checkin_date = $this->sma->cidf($this->input->post('checkin_date'));
			foreach ($this->input->post('checkin') as $key => $value) {
				
				$data[$key] = array(
					'htoel_id' => $this->input->post('hotel_id'),
					'booking_id' => $booking_id , 
					'checkin_date' => $checkin_date , 
					'name' => $value['name'], 
					'age' => $value['age'] , 
					'contact' => $value['contact'], 
					'id_type' => $value['id_type'], 
					'id_no' => $value['id_no'], 
					'create_date' => date('Y-m-d') , 
					'create_by' => $this->session->userdata('user_id'),
				);
			}
			$data_image = array();
            $i=0;
            //  Start Multiple Image Upload  //
            foreach ($_FILES['checkin']['name'] as $key => $value) {
            	//var_dump($key,$value);die();
            	foreach ($value as $inputName => $fileName) {
	                if(!empty($fileName)){
	                    $_FILES['file']['name']       = $fileName;
	                    $_FILES['file']['type']       = $_FILES['checkin']['type'][$key][$inputName];
	                    $_FILES['file']['tmp_name']   = $_FILES['checkin']['tmp_name'][$key][$inputName];
	                    $_FILES['file']['error']      = $_FILES['checkin']['error'][$key][$inputName];
	                    $_FILES['file']['size']       = $_FILES['checkin']['size'][$key][$inputName];

	                    // File upload configuration
	                    $config['upload_path'] = 'assets/uploads/kyc_image/';
	                    $config['allowed_types'] = 'jpg|jpeg|png|gif';
	                    $config['overwrite'] = FALSE;
	                    $config['remove_spaces'] = TRUE;
	                    $config['encrypt_name'] = true;
	                    // $type_name = explode("/",$_FILES['pro_image']['type'][$key]);
	                    // $image_name = rand(0,99999).date('YmdHis').".".$type_name[1];
	                    // $config['file_name'] = $image_name;

	                    // Load and initialize upload library
	                    $this->load->library('upload', $config);
	                    $this->upload->initialize($config);

	                    // Upload file to server
	                    if (!$this->upload->do_upload('file')) {
	                        $error = array('error' => $this->upload->display_errors());
	                        $this->session->set_flashdata("error","Something went wrong ! File Type error in Image !!");
	                    } else {

	                        $data[$key][$inputName] = $this->upload->data('file_name');
	                    }
	                }
            	}
            }
			
			
			//var_dump($data);die();
			$this->Booking_Model->insert_checkin_details($checkin_date,$booking_id,$data);
			$this->session->set_flashdata('message','Checked in Successfully!');
			redirect(AUTHOR_URL.'booking/view?id='.urlencode($id));
			
			
		}
		$this->data['id'] = $id;
		$kyc = $this->Booking_Model->get_kyc_detail($booking_id);
		if(!empty($kyc))
		{
			$this->data['kyc_data'] = array(
				'kyc_name'	=> $kyc->name,
				'kyc_document_type' => $kyc->document_type,
				'kyc_document_no' =>$kyc->document_no
			);
		}
		
		$booking_detail = $this->Booking_Model->get_booking_detail($this->helper->decrypt_sha1($id));

		$currentDate = new DateTime();
		$checkin_time = new DateTime($booking_detail->from_date);
		$checkout_time = new DateTime($booking_detail->to_date);
		// if(!($currentDate >=$checkin_time && $currentDate <$checkout_time))
		// {
		// 	$this->session->set_flashdata('error','Checkin for this booking is not possible at this time');
		// 	redirect($_SERVER['HTTP_REFERER']);
		// }

		//if()
		$this->data['booked_for']=$this->site->getUser($booking_detail->user_id);
		$this->data['hotel']=$this->Booking_Model->get_hotel_details($booking_detail->hotel_id,1);
		$this->data['sel_person'] = $this->Booking_Model->get_total_person_of_booking_rooms($this->helper->decrypt_sha1($id));
		$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
		//var_dump($this->data['error'],validation_errors());die();
		$bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('admin/booking/list'), 'page' => lang('Booking')),array('link' => site_url('admin/booking/view?id='.urlencode($id)), 'page' => $this->data['sel_person']->order_id),array('link' =>"#", 'page' => lang('Hotel CheckIn')));
		$meta = array('page_title' => 'Hotel CheckIn', 'bc' => $bc);
		$this->page_construct('booking/booking_checkin', $meta, $this->data);
	}
	public function get_checkin(){
		$id = $this->input->get_post('id');
		$this->form_validation->set_rules('checkin_date',"CheckIn Date",'required');
		var_dump($this->input->post());die();
		if($this->form_validation->run()===true)
		{
			$checkin_date = $this->sma->cidf($this->input->post('checkin_date'));
			$booking_id = $this->helper->decrypt_sha1($this->input->post('id'));
			foreach ($this->input->post('name') as $key => $value) {
				if($this->input->post('name')[$key]!=''){
					$data[$key] = array(
						'htoel_id' => $this->input->post('hotel_id'),
						'booking_id' => $booking_id , 
						'checkin_date' => $checkin_date , 
						'name' => $this->input->post('name')[$key] , 
						'age' => $this->input->post('age')[$key] , 
						'contact' => $this->input->post('contact')[$key] , 
						'id_type' => $this->input->post('id_type')[$key] , 
						'id_no' => $this->input->post('id_no')[$key] , 
						'create_date' => date('Y-m-d') , 
						'create_by' => $this->session->userdata('user_id'),
					);
				}
			}
			//var_dump($data);die();
			$this->Booking_Model->insert_checkin_details($checkin_date,$booking_id,$data);
			$this->session->set_flashdata('message','Checked in Successfully!');
			redirect(AUTHOR_URL.'booking/view?id='.urlencode($id));
			
		}else{
			$this->session->set_flashdata('error',"You can"."'"."t enter Check_In Date before Booking DateTime and after Booking DateTime !");
			$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
			redirect($_SERVER['HTTP_REFERER']);
		}
	}
	public function booking_checkout(){
		$id = $this->input->get_post('id');
		$checkout_date = $this->input->get_post('checkout_date');
		$booking_id = $this->helper->decrypt_sha1($id);
		// $this->form_validation->set_rules('pay_amount',"Pay Amount",'required',array('required'=>"Please Enter Pay Amount."));
		//var_dump($this->form_validation->run(),!$this->input->post());die();
		if($this->input->post())
		{
			$payment = array(
				'booking_id' => $booking_id , 
				'amount' => 0 , 
				'payment_mode' => 'cash' , 
				'create_by' => $this->session->userdata("user_id"),
				'create_date' => date('Y-m-d H:i:s'),
				'update_by' => $this->session->userdata('user_id'),
				'update_date' => date('Y-m-d H:i:s'),
			);
			$booking_room = array(
				'checkout_time' => date('Y-m-d H:i:s',strtotime($checkout_date)) , 
				'update_date' => date('Y-m-d H:i:s') , 
				'update_by' => $this->session->userdata('user_id') , 
			);
		}
		if($this->input->post() && $this->Booking_Model->pay_and_checkout($booking_id,$booking_room,$payment)){
			$this->session->set_flashdata('message','Checkout processed Successfully!');
			redirect(AUTHOR_URL.'booking/invoice?id='.urlencode($id));
		}
		else{
			
			$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
			$this->data['booking']=$this->Booking_Model->get_booking_detail($booking_id);
			$this->data['room_detail']=$this->Booking_Model->get_room_details_by_booking_id($booking_id);
			$this->data['success_payment_detail']=$this->Payment_Model->getSuccessfullPaymentDetail($booking_id);
			$this->data['sel_extea_exp'] = $this->Booking_Model->select_extra_exp_detail_by_id($booking_id);
			$this->data['booked_for']=$this->site->getUser($this->data['booking']->user_id);
			$this->data['hotel']=$this->Booking_Model->get_hotel_details($this->data['booking']->hotel_id,1);
			$this->data['hotel_images']=$this->Booking_Model->hotel_images($this->data['booking']->hotel_id);
			$this->data['id'] = $id;
			$this->data['checkout_date'] = date('Y-m-d H:i:s',$checkout_date);
			$bc = array(array('link' => base_url(), 'page' => lang('home')),  array('link' => site_url('admin/booking/list'), 'page' => lang('Booking')),array('link' => site_url('admin/booking/view?id='.urlencode($id)), 'page' => $this->data['booking']->order_id), array('link' => '#', 'page' => lang('Checkout')));
			$meta = array('page_title' => 'Hotel Booking', 'bc' => $bc);
			$this->page_construct('booking/pay_and_checkout', $meta, $this->data);
		}
	}
	public function checkout_date(){
		$id = $this->input->get_post('id');
		$this->form_validation->set_rules('checkout_date',"Departure Date",'required',array('required'=>"Please select check out date."));
		if($this->form_validation->run()===true)
		{
			if(!empty($id))
			{
				$checkout_date = strtotime($this->sma->cidf($this->input->post('checkout_date')));
				redirect(AUTHOR_URL."booking/checkout?id=".urlencode($id)."&checkout_date=".$checkout_date);
			}

		}
		$this->data['id'] = $id;
		$this->data['checkout_date'] = $checkout_date;
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => "#", 'page' => lang('Hotel Booking')));
        $meta = array('page_title' => 'Hotel Booking', 'bc' => $bc);
        $this->page_construct('booking/checkout', $meta, $this->data);
	}
	public function invoice(){
		$id = $this->input->get_post('id'); 
		$decrypted_id = $this->helper->decrypt_sha1($id);
		$this->data['booking']=$this->Booking_Model->get_booking_detail($decrypted_id);
		$booking_detail = $this->data['booking'];
		$this->data['booked_for']=$this->site->getUser($booking_detail->user_id);
		$this->data['hotel']=$this->Booking_Model->get_hotel_details($booking_detail->hotel_id,1);
		$this->data['room_detail']=$this->Booking_Model->get_room_details_by_booking_id($decrypted_id);
		$this->data['hotel_images'] = $this->Booking_Model->hotel_images($booking_detail->hotel_id);
		$this->data['success_payment_detail']=$this->Payment_Model->getSuccessfullPaymentDetail($decrypted_id);
		$this->data['sel_extea_exp'] = $this->Booking_Model->select_extra_exp_detail_by_id($decrypted_id);
		$this->data['id'] = $id;
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
		$bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('admin/booking/list'), 'page' => lang('Booking')), array('link' => site_url('admin/booking/view?id='.urlencode($id)), 'page' => $booking_detail->order_id), array('link' => "#", 'page' => lang('Invoice')));
        $meta = array('page_title' => 'Hotel Booking', 'bc' => $bc);
        $this->page_construct('booking/invoice', $meta, $this->data);
	}
	public function update_booking_extra_feature(){
		$id = $this->input->get_post('id');
		$booking_id = $this->input->get_post('booking_id');
		$order_id = $this->input->get('order_id');
		$this->form_validation->set_rules('room_no',"Room Number",'required');
		$this->form_validation->set_rules('order_date',"Order Date",'required');
		$this->form_validation->set_rules('description',"Description",'required');
		if($this->form_validation->run()===true)
		{
			$data=array(
				'booking_id'=> $this->helper->decrypt_sha1($booking_id),
				'room_id'=>$this->input->post('room_no'),
				'order_date'=>$this->sma->cidf($this->input->post('order_date')),
				'description'=> $this->input->post('description'),
				'rate'=> $this->input->post('rate'),
				'quantity'=> $this->input->post('quantity'),
				'gst'=>$this->input->post('gst'),
				'total_amount'=>$this->input->post('amount'),
				'update_by'=> $this->session->userdata('user_id') ,
				'update_date'=> date('Y-m-d H:i:s'),
			);
		}
		if($this->form_validation->run()===true && $this->Booking_Model->update_extra_expances($data,$this->helper->decrypt_sha1($id),$this->helper->decrypt_sha1($booking_id))){
			$this->session->set_flashdata('message','data updated Successfully !');
			redirect(AUTHOR_URL.'booking/view?id='.urlencode($booking_id));
			
		}else{
			$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
			$this->data['id'] = $id;
			$this->data['booking_id'] = $booking_id;
			$this->data['sel_room'] = $this->Booking_Model->select_room_by_booking_id($this->helper->decrypt_sha1($booking_id));
			$this->data['sel_exp'] = $this->Booking_Model->select_extra_expenses_by_id($this->helper->decrypt_sha1($id),$this->helper->decrypt_sha1($booking_id));
			$bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('admin/booking/list'), 'page' => lang('Bookings')), array('link' => site_url('admin/booking/view?id='.urlencode($booking_id)), 'page' => $order_id), array('link' => "#", 'page' => lang('Edit Extra Expenses')));
			$meta = array('page_title' => 'Hotel Booking', 'bc' => $bc);
			$this->page_construct('booking/update_extra_charge', $meta, $this->data);
		}
	}
	public function incomplete_booking(){
		$id = $this->input->get_post('id');
		$order_id = $this->input->get_post('order_id');
		$this->form_validation->set_rules('payment_mode',"Payment Mode",'required');
		if($this->form_validation->run()===true)
		{
			$user_data = $this->input->post('user_id');
			$payment = array(
				'booking_id' => $this->helper->decrypt_sha1($this->input->post('booking_id')) , 
				'amount' => $this->input->post('pay_amount'),
				'payment_mode' => $this->input->post('payment_mode'),
				'create_by' => $this->session->userdata("user_id"),
				'create_date' => date('Y-m-d H:i:s'),
				'update_by' => $this->session->userdata('user_id'),
			);
			$gross_amount = $this->input->post('gross_amount');
		}
		if ($this->form_validation->run()===true) {
			if($this->input->post('payment_mode')=='cash'){
				$result = $this->Booking_Model->incomplete_payment($user_data,$payment,$gross_amount,$this->helper->decrypt_sha1($this->input->post('booking_id')));
				if($result['error']==0 && $result['booking_id']!='' && $result['booking_id'] >0){
					$this->session->set_flashdata('message','Hotel Booked Successfully, Id is'.$result['booking_id'].' !');
					redirect(AUTHOR_URL.'booking/view?id='.urlencode($this->input->post('booking_id')),true);
				}
			}
			elseif($this->input->post('payment_mode')=="bank")
				{

					$url = base_url("pay/{$order_id}");
					$message = "<p>Please click <a href='$url'>here</a> to make payment.</p>";
					if(!$this->sma->send_email($this->input->post('link_email'),"Payment link",$message,"holidayhome@mahiruho.com","Holiday Home"))
					{
						$this->session->set_flashdata("error","Email not sent");
						//show_error($this->email->print_debugger());
					}
					else{
						$this->session->set_flashdata("message","Payment link sent successfully");
					}
					//send email

					
					// $config = Array(
					// 	'protocol' => 'smtp',
					// 	'smtp_host' => 'mail.mahiruho.com',
					// 	'smtp_port' => 465,
					// 	'smtp_user' => 'holidayhome@mahiruho.com',
					// 	'smtp_pass' => '1-1Xa3{^@f)a',
					// 	'mailtype' => 'html',
					// 	'charset' => 'iso-8859-1',
					// 	'wordwrap' => TRUE
					// );
					// $this->load->library('email', $config);
					// $this->email->set_newline("\r\n");
					// $this->email->from('holidayhome@mahiruho.com');
					// $this->email->to($this->input->post('link_email'));
					// $this->email->subject("Payment Link");
					// $this->email->message("Please click on the link given below to make payment.\r\n" . $url);
					
					redirect(AUTHOR_URL.'booking/view?id='.urlencode($this->input->post('booking_id')),true);
				}else{
				$result = array(
					'user_id' => $user_data,
					'amount' => $this->input->post('pay_amount') ,
					'order_id' => $this->helper->decrypt_sha1($this->input->post('order_id')),
					'payment_method' => $this->input->post('payment_mode'), 
					'booking_id' => $this->helper->decrypt_sha1($this->input->post('booking_id')) ,
					'client_id' => $this->input->post('client_id')
				);
				$data_result = $this->helper->buildGetQuery($result);
				$this->session->set_userdata(array('failed_booking'=>$result['booking_id']));
				redirect("Payment_Controller/make_payment/?".$data_result);
			}
		} else {
			$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
			$this->data['booking_id'] = $id;
			$this->data['order_id'] = $order_id;
			$this->data['booking']=$this->Booking_Model->get_booking_detail($this->helper->decrypt_sha1($id));
			$booking_detail = $this->data['booking'];
			$this->data['success_room_detail']=$this->Booking_Model->getBookedRoomByBookingId($this->helper->decrypt_sha1($id));
			$this->data['booked_for']=$this->site->getUser($booking_detail->user_id);
			$this->data['hotel']=$this->Booking_Model->get_hotel_details($booking_detail->hotel_id,1);
			$this->data['hotel_images']=$this->Booking_Model->hotel_images($booking_detail->hotel_id);
			$bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('admin/booking/list'), 'page' => lang('Bookings')), array('link' => site_url('admin/booking/view?id='.urlencode($id)), 'page' => $order_id), array('link' => "#", 'page' => lang('Incomplete Booking')));
			$meta = array('page_title' => 'Hotel Booking', 'bc' => $bc);
			$this->page_construct('booking/incomplete_booking', $meta, $this->data);
		}
		
	}

	public function booking_receipt()
	{
		$id = $this->input->get_post('id');
		$decrypted_id = $this->helper->decrypt_sha1($id);
		$booking = $this->Booking_Model->get_booking_detail($decrypted_id);
		$rooms=$this->Booking_Model->getBookedRoomNos($decrypted_id,1);
		// var_dump($rooms);die();
		$booked_for=$this->site->getUser($booking->user_id);
		$hotel=$this->Booking_Model->get_hotel_details($booking->hotel_id,1);
		$kyc = $this->Booking_Model->get_kyc_detail($decrypted_id);
		$data = array(
			'customer_name' 	=> !empty($kyc->name) ? $kyc->name : "$booked_for->first_name $booked_for->last_name",
			'room_no' 			=> implode(',', array_column($rooms, 'room_no')),
			'from_date'			=> $this->sma->hrsd($booking->from_date),
			'to_date'			=> $this->sma->hrsd($booking->to_date),
			'hotel_name'		=> $hotel->hotel_name,
			'hotel_city'		=> $hotel->cityName,
			'checkin_time'		=> $hotel->checkin_time,
			'checkout_time'		=> $hotel->checkout_time,
			'user_name'			=> "$booked_for->first_name $booked_for->last_name",
			'pfno'				=> empty($booked_for->pfno)?'NA':$booked_for->pfno,
			'share_account_no'	=> empty($booked_for->share_account_no)?'NA':$booked_for->share_account_no,
			'address'			=> "$booked_for->address, $booked_for->city, $booked_for->state, Pin - $booked_for->pincode",
			'booking_date'		=> date('d-m-Y', strtotime($booking->create_date)),
			'sms_mobile'		=> $booking->sms_mobile,
			'emergency_contact'	=> $booking->emergency_contact,
			'emergency_contact_no'=>$booking->emergency_contact_no,
			'booking_ref'		=> $booking->order_id,
			'rooms'				=> array_column($rooms, 'room_no'),
			'caution_money'		=> $this->sma->formatMoney($booking->sd),
			'amount'			=> $this->sma->formatMoney($booking->gross_amount),//
			'mode'				=> strtoupper($booking->payment_mode),//
			'amount_in_words'	=> strtoupper(numberTowords((float)$booking->gross_amount))

		);

		$this->load->view($this->theme . 'booking_receipt',$data);
	}

	public function money_receipt()
	{
		$id = $this->input->get_post('id');
		$decrypted_id = $this->helper->decrypt_sha1($id);
		$booking = $this->Booking_Model->get_booking_detail($decrypted_id);
		$rooms=$this->Booking_Model->getBookedRoomNos($decrypted_id,1);
		$booked_for=$this->site->getUser($booking->user_id);
		$hotel=$this->Booking_Model->get_hotel_details($booking->hotel_id,1);
		$kyc = $this->Booking_Model->get_kyc_detail($decrypted_id);
		$data = array(
			'customer_name' 	=> !empty($kyc->name) ? $kyc->name : "$booked_for->first_name $booked_for->last_name",
			'room_no' 			=> implode(',', array_column($rooms, 'room_no')),//
			'from_date'			=> $this->sma->hrsd($booking->from_date),//
			'to_date'			=> $this->sma->hrsd($booking->to_date),//
			'hotel_name'		=> $hotel->hotel_name,//
			'hotel_city'		=> $hotel->cityName,//
			'checkin_time'		=> $hotel->checkin_time,
			'checkout_time'		=> $hotel->checkout_time,
			'user_name'			=> "$booked_for->first_name $booked_for->last_name",//
			'pfno'				=> empty($booked_for->pfno)?'NA':$booked_for->pfno,
			'share_account_no'	=> empty($booked_for->share_account_no)?'NA':$booked_for->share_account_no,
			'address'			=> "$booked_for->address, $booked_for->city, $booked_for->state, Pin - $booked_for->pincode",
			'booking_date'		=> date('d-m-Y', strtotime($booking->create_date)),//,
			'amount'			=> $this->sma->formatMoney($booking->gross_amount),//
			'mode'				=> strtoupper($booking->payment_mode),//
			'amount_in_words'	=> strtoupper(numberTowords((float)$booking->gross_amount))
		);

		$this->load->view($this->theme . 'money_receipt',$data);
	}
}