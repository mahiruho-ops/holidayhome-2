<?php  defined('BASEPATH') OR exit('No direct script access allowed');
class Home extends MY_Controller
{
	function __construct()
    {
        // Initialization of class
        parent::__construct();

        // load the model
		$this->load->model('user/Home_Model');
    }
	public function index(){
		$data['hotel'] = $this->Home_Model->get_hotels();
		$data['room'] = $this->Home_Model->get_room();
		$data['room_facility'] = $this->Home_Model->get_room_facility();
		$data['client_offer'] = $this->Home_Model->get_client_offer();
        $this->page_userconstruct('welcome', $data);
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
	public function hotels_list(){
		// echo "<pre>";
		// print_r($_POST);
		// die();
		if (!empty($this->input->post('submit'))) {
			$data = array(
				'location' => $this->input->post('location'),
				'arrival' => $this->input->post('arrival'),
				'departure' => $this->input->post('departure'),
				'person' => $this->input->post('person'),
				'child' => $this->input->post('child'),
            );
		// echo "<pre>";
		// print_r($data);
		// die();
		} 
		if(!empty($this->input->post('submit')) && $this->Home_Model->search_hotels()){
			echo "dgzdsgvz";
			die();
			redirect('hotels_list');
		}else {
			// echo "pages";
			// die();
			$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
			$this->data['get_hotel'] = $this->Home_Model->get_hotels();
			$this->data['get_facilities'] = $this->Home_Model->get_room_facility();
			$this->data['get_room'] = $this->Home_Model->get_room();
			$this->data['get_category'] = $this->Home_Model->get_category();
			// echo "<pre>";
			// print_r($this->data['get_hotel']);
			// die();
			$this->page_userconstruct('hotels_list' , $this->data);
		}
		
		
	}
	public function tour_details($id){
		// $id = $id;
		$this->data['get_hotel_by_id'] = $this->Home_Model->get_hotel_by_id($id);
		$this->data['get_facilities'] = $this->Home_Model->get_room_facility();
		$this->data['get_room'] = $this->Home_Model->get_room();
		$this->data['get_category'] = $this->Home_Model->get_category();
		$this->page_userconstruct('tour_details', $this->data);
	}
	public function user_login(){
		// $data['footer']='false';
		$this->page_userconstruct('login');
	}
	public function user_signup(){
		// $data['header']=true;
		// $data['footer']='false';
		$this->page_userconstruct('signup');
	}
	public function get_autocomplete(){
		if (isset($_GET['term'])) {
			  $result = $this->Home_Model->search_location($_POST['term']);
			  // print_r($result);
			  // die();
		   	if (count($result) > 0) {
		    foreach ($result as $row)
		     	$arr_result[] = array(
					'label'			=> $row->address,
				);
		     	echo json_encode($arr_result);
		   	}
		}
	}

}