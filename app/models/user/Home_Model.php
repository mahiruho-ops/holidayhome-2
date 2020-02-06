<?php
defined('BASEPATH') OR exit('No direct script access allowed');
// error_reporting(0);
class Home_Model extends CI_Model 
{
	public function __construct(){
       parent::__construct();
    }

	public function get_hotels(){
		$this->db->select('*')
		->from('hotel_master');
		$this->db->join('hotel_image', 'hotel_master.id=hotel_image.hotel_id');
		$get = $this->db->get();
		// echo "<pre>";
		// print_r($get->result());
		// die();
		return $get->result();
	}
	public function get_room(){
		$this->db->select('*')
		->from('room');
		$get = $this->db->get();
		return $get->result();
	}
	public function get_room_facility(){
		$this->db->select('*')
		->from('facility');
		$get = $this->db->get();
		return $get->result();
	}
	public function get_client_offer(){
		$this->db->select('*')
		->from('client_offer_condition');
		$get = $this->db->get();
		return $get->result();
	}

	// Start Autocomplete search bar //
	public function search_location($location){
		$this->db->select('concat(hotel_name ,"," ,DistrictName,"," ,StateName,"," ,country) as address, hotel_name, DistrictName, StateName');
        $this->db->from('hotel_master');
        $this->db->join('state', 'hotel_master.state=state.StCode');
        $this->db->join('city', 'hotel_master.city=city.DistCode');
        $this->db->like('concat(hotel_name ,"," ,DistrictName,"," ,StateName,"," ,country)', $location , 'match');
        $this->db->or_like('hotel_name', $location , 'match');
        // $this->db->like('hotel_master.hotel_name', $location , 'match');
        $this->db->limit(10);
        return $this->db->get()->result();
	}
	// End Autocomplete search bar //
}

?>