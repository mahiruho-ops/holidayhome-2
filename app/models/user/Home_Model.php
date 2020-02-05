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
}

?>