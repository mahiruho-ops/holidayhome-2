<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Booking_Model extends CI_Model
{

    public function __construct() {
        parent::__construct();
    }

    function search_location($title){
        $this->db->select('concat(hotel_name ,"," ,DistrictName,"," ,StateName,"," ,country) as address');
        $this->db->from('hotel_master');
        $this->db->join('state', 'hotel_master.state=state.StCode','left');
        $this->db->join('city', 'hotel_master.city=city.DistCode', 'left');
        $this->db->like('concat(hotel_name ,"," ,DistrictName,"," ,StateName,"," ,country)', $title , 'match');
        $this->db->limit(10);
        return $this->db->get()->result();
    }
}
