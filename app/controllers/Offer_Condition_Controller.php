<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * 
 */
class Offer_Condition_Controller extends MY_Controller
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
            redirect('admin/login');
        }
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $bc = array(array('link' => base_url('admin'), 'page' => lang('home')), array('link' => site_url('offer-condition'), 'page' => lang('Client Offer')), array('link' => '#', 'page' => 'List'));
        $meta = array('page_title' => 'Client Offer List', 'bc' => $bc);
        $this->page_construct('offer_condition/list_condition', $meta, $this->data);
    }
    public function create_condition(){
        if ( ! $this->loggedIn) {
            redirect('admin/login');
        }
        
        $this->form_validation->set_rules('offer_name', "Name", 'required');
        $this->form_validation->set_rules('offer_from', "Effective Date", 'required');
        $this->form_validation->set_rules('offer_to', "Expiry Date", 'required');
        // $this->form_validation->set_rules("room_type[]", lang("Room Type"), "required");
        // $this->form_validation->set_rules("hotel[]", lang("Hotel"), "required");
        if($this->form_validation->run() === true)
        {
        	$data = array(
        		'name' 					=> $this->input->post('offer_name') , 
        		'discount_from' 		=> $this->sma->fld($this->input->post('offer_from')) , 
        		'discount_to' 			=> $this->sma->fld($this->input->post('offer_to')) , 
        		'description' 			=> $this->input->post('offer_condition') , 
        		'rate_in_amount' 		=> $this->input->post('offer_rate_amount') , 
        		'rate_in_percentage' 	=> $this->input->post('offer_rate_percentage') , 
                'status' 				=> $this->input->post('offer_status') , 
                'add_discount'          => $this->input->post('add_discount'),
        		'create_date' 			=> date("Y-m-d H:i:s") , 
        		'create_by' 			=> $this->session->userdata('user_id') , 
        		'update_date' 			=> date('Y-m-d H:i:s') , 
        		'update_by' 			=> $this->session->userdata('user_id') , 
                'client_id'             => $this->Client_id , 
            );

            $hotels = $this->input->post('hotel_name');
            $room_types = $this->input->post('room_type');
            $hotel_room_types = array_combine($hotels,$room_types);
            

        }
        if($this->form_validation->run() === true && $this->Offer_Condition_Model->insert_condition($data,$hotel_room_types))
        {
            $this->session->set_flashdata("message","New rule created successfully");
            redirect(site_url("admin/offer-condition"));
        }
        else
        {
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $bc = array(array('link' => base_url('admin'), 'page' => lang('home')), array('link' => '#', 'page' => lang('Price Rules')));
            $meta = array('page_title' => lang('Add New Rule'), 'bc' => $bc);
            $this->data['sel_room_type'] = $this->Category_Model->select_category();
            $this->data['hotels'] = $this->Hotel_Model->hotelsLocationWise();
            $this->page_construct('offer_condition/create_condition', $meta, $this->data);
        }
    }
    public function modify_condition($id){
        if ( ! $this->loggedIn) {
            redirect('admin/login');
        }
        $this->form_validation->set_rules('offer_name', lang("Offer Name"), 'required');
        $this->form_validation->set_rules('offer_from', lang("Offer From"), 'required');
        $this->form_validation->set_rules('offer_to', lang("Offer To"), 'required');
        if($this->form_validation->run() === true)
        { 
            $data = array(
                'name'                  => $this->input->post('offer_name') , 
                'discount_from'         => $this->sma->fld($this->input->post('offer_from')) , 
                'discount_to'           => $this->sma->fld($this->input->post('offer_to')) , 
                'description'             => $this->input->post('offer_condition') , 
                'rate_in_amount'        => $this->input->post('offer_rate_amount') , 
                'rate_in_percentage'    => $this->input->post('offer_rate_percentage') , 
                'client_id'             => $this->Client_id , 
                'status'                => $this->input->post('offer_status') , 
                'add_discount'          => $this->input->post('add_discount'),
                'create_date'           => date("Y-m-d H:i:s") , 
                'create_by'             => $this->session->userdata('user_id') , 
                'update_date'           => date('Y-m-d H:i:s') , 
                'update_by'             => $this->session->userdata('user_id') , 
            );
            $hotels = $this->input->post('hotel_name');
            $room_types = $this->input->post('room_type');
            $hotel_room_types = array_combine($hotels,$room_types);
        }
        if($this->form_validation->run() === true && $this->Offer_Condition_Model->update_condition($data,$id,$hotel_room_types))
        {
            $this->session->set_flashdata("message","Price Rule Updated Successfully ");
            redirect(site_url("admin/offer-condition"));
        }
        else
        {
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $bc = array(array('link' => base_url('admin'), 'page' => lang('home')), array('link' => '#', 'page' => lang('Price Rule')));
            $meta = array('page_title' => lang('Add Category'), 'bc' => $bc);
            $this->data['id'] = $id;
            $this->data['sel_room_type'] = $this->Category_Model->select_category();
            $this->data['get_offer_condition'] = $this->Offer_Condition_Model->select_condition_by_id($id);
            $this->data['get_offer_room_type'] = $this->Offer_Condition_Model->selecet_condtion_room_type_by_id($id);
            $this->data['get_hotel'] = $this->Hotel_Model->select_hotel();
            $this->data['hotels'] = $this->Hotel_Model->hotelsLocationWise();
            $this->page_construct('offer_condition/update_condition', $meta, $this->data);
        }
    }
    public function remove_condition($id){
        if ( ! $this->loggedIn) {
            redirect('admin/login');
        }
        if($id!='' && !empty($id))
        {
            $this->Offer_Condition_Model->delete_condition($id);
            $this->session->set_flashdata("message","Client Offer Condition Deleted Successfully ");
            redirect(site_url("admin/offer-condition"));
        }
    }

    public function getRoomsPriceWithOffer($hotelId=39,$roomId=20,$categoryId=20)
    {
        return $this->Offer_Condition_Model->getRoomsPriceWithOffer($hotelId,$roomId,$categoryId);
        // echo "<pre>";
        // print_r($price);
        // die();
    }

    public function get_offer_price_by_hotel($hotel_id=39){
        $this->db->select('*')
        ->from('room_type')
        ->where('hotel_id',$hotel_id);
        $q=$this->db->get()->result();
        $res=array();
        foreach ($q as $key => $value) {
            $res[$key]=$this->Offer_Condition_Model->getRoomsPriceWithOffer($value->hotel_id,$value->room_id,$value->room_type);
            
        }
        print_r("<pre>");
        print_r($res);
        die();

    }
    //http://localhost/HolidayHome/Offer_Condition_Controller/getRoomsPriceWithOffer?hotelId=39&roomId=0&categoryId=20
}
?>