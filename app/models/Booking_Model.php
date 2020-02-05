<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Booking_Model extends CI_Model
{

    public function __construct() {
        parent::__construct();
    }

    function search_blog($title){
        $this->db->like('DistrictName', $title , 'both');
        $this->db->order_by('DistrictName', 'ASC');
        $this->db->limit(10);
        return $this->db->get('city')->result();
    }
}
