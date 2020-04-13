<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Hotel extends CI_Model 
{
	public function __construct(){
       parent::__construct();
	}
	
	public function get_hotel_category(){
		return $this->db->get('category')->result();
	}
}

?>