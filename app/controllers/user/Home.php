<?php  defined('BASEPATH') OR exit('No direct script access allowed');
class Home extends MY_Controller
{
	function __construct()
    {
        // Initialization of class
        parent::__construct();

        // load the model
		$this->load->model('user/Home_Model');
		$this->load->library('form_validation');
		// print_r($_SESSION);
		// die();
    }
	public function index(){
		$data['hotel'] = $this->Home_Model->get_hotels();
		$data['room'] = $this->Home_Model->get_room();
		$data['room_facility'] = $this->Home_Model->get_room_facility();
		$data['client_offer'] = $this->Home_Model->get_client_offer();
		$this->page_userconstruct('welcome', $data);
		// print_r($_SESSION);
		// die();
	}

	public function about(){
        $this->page_userconstruct('about');
	}
	public function contact(){
		$this->page_userconstruct('contact');
	}
	public function destination(){
		$this->page_userconstruct('destination');
	}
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
		$this->page_userconstruct('hotels_list' , $this->data);
	}
	public function booking_hotel($data){
		$this->helper->decrypt_get();
		$this->helper->getToPost();

		$this->data['checkInDate'] = $_GET['checkin'];
		$this->data['checkOutDate'] = $_GET['checkout'];

		$this->data['hotel_id'] = $this->helper->encrypt_sha1($_GET['hotel_id']);

		$this->data['hotel'] = $this->Booking_Model->hotel_summary($_GET['hotel_id'], $_GET['checkin'], $_GET['checkout']);
		$this->data['get_users']=$this->Booking_Model->get_user();

		$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        // $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('admin/booking/details'), 'page' => lang('Hotel Details')));
		// $meta = array('page_title' => 'Hotel Details', 'bc' => $bc);
		
        // $this->page_userconstruct('hotel', $meta, $this->data);
        $this->page_userconstruct('hotel_detail', $this->data);
		// print_r($_GET);
		// print_r("<br>");
		// print_r("<pre>");
		// print_r($this->data);
		// die();
	}
	// public function hotels_list(){
	// 	// echo "<pre>";
	// 	// print_r($_POST);
	// 	// die();
	// 	// if ($this->input->post('submit')!='') {
	// 		// die("HI");
	// 		// $date=explode('-',$this->input->post('daterange'));
	// 		// $data = array(
	// 		// 	'location' => $this->input->post('location'),
	// 		// 	'startdate' => $date[0],
	// 		// 	'enddate' => $date[1],
	// 		// 	'person' => $this->input->post('person'),
	// 		// 	'child' => $this->input->post('child'),
 //   //          );
	// 	// echo "<pre>";
	// 	// print_r($data);
	// 	// die();
	// 	// } 
	// 	// if(!empty($this->input->post('submit')) && $this->Home_Model->search_hotels($data)){
	// 		// echo "dgzdsgvz";
	// 		// die();
	// 		// redirect('hotels_list');
	// 	// }else {
	// 		// echo "pages";
	// 		// die();
	// 		$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
	// 		$this->data['get_hotel'] = $this->Home_Model->get_hotels();
	// 		$this->data['get_facilities'] = $this->Home_Model->get_room_facility();
	// 		$this->data['get_room'] = $this->Home_Model->get_room();
	// 		$this->data['get_category'] = $this->Home_Model->get_category();
	// 		// echo "<pre>";
	// 		// print_r($this->data['get_hotel']);
	// 		// die();
	// 		$this->page_userconstruct('hotels_list' , $this->data);
	// 	// }
		
		
	// }
	// public function tour_details($id){
	// 	// $id = $id;
	// 	$this->data['get_hotel_by_id'] = $this->Home_Model->get_hotel_by_id($id);
	// 	$this->data['get_facilities'] = $this->Home_Model->get_room_facility();
	// 	$this->data['get_room'] = $this->Home_Model->get_room();
	// 	$this->data['get_category'] = $this->Home_Model->get_category();
	// 	$this->page_userconstruct('tour_details', $this->data);
	// }
	public function user_login(){
		// $data['footer']='false';
		// print_r($_SERVER['HTTP_REFERER']);
		// die();
        if ($_SERVER['HTTP_REFERER']!=base_url('login/')) {
			// echo "fff";
			// print_r(base_url('login/'));
			// echo "<br>";
			// print_r($_SERVER['HTTP_REFERER']);
			// die();
            $this->session->set_userdata('requested_front_page', $_SERVER['HTTP_REFERER']);
		}
		else{
			// echo "ddaad";
			// die();
			$this->session->set_userdata('requested_front_page','');
		}
		$this->data['error'] = validation_errors()?validation_errors():$this->session->flashdata('error');
        $this->data['message'] = $this->session->flashdata('message');
		$this->page_userconstruct('login',$this->data);
	}
	public function user_signup(){
		// $data['header']=true;
		// $data['footer']='false';
		$this->page_userconstruct('signup');
	}
	public function get_autocomplete(){
		if (isset($_GET['term'])) {
			
			  $result = $this->site->search_location($_GET['term']);
			  $res = $this->Home_Model->search_state_city($_GET['term']);
			  $final_res=array_merge($result,$res);
			  // echo "<pre>";
			  // print_r($res);
			  // die();
		   	if (count($final_res) > 0) {
		    foreach ($final_res as $row)
		     	$arr_result[] = array(
					'label'			=> $row->address,
					'id'			=> array('hotel_id'=>$row->hotel_id,'state_id'=>$row->stateID,'city_id'=>$row->cityID),
				);
		     	echo json_encode($arr_result);
		   	}
		  //  	foreach ($res as $row)
		  //    	$arr_res[] = array(
				// 	'label'			=> $row->address,
				// 	'id'			=> array('hotel_id'=>'','state_id'=>$row->stateID,'city_id'=>$row->cityID),
				// );
		  //    	echo json_encode($arr_res);
		  //  	}
		  //  	$final_res=array_merge($arr_result,$arr_res);
		  //  	echo json_encode($final_res);
		}
	}

}