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
    public function search_hotel($state,$city,$from_date,$to_date){
        print_r("<pre>");
        print_r($state."<br>");
        print_r($city."<br>");
        print_r($from_date."<br>");
        print_r($to_date."<br>");
        $this->db->select('id,hotel_name')
        ->from('hotel_master')
        ->where(array('status'=>"Active",'state'=>$state,'city'=>$city,'client_id'=>$this->Client_id));
        $query = $this->db->get()->result();
        foreach ($query as $key => $value) {
            $query[$key]=$value;
            // $this->db->select('room.id as id,room.hotel_id as hotel_id,room.room_no,status,(select min(price) from mcs_room_type where room_id=mcs_room.id group by room_id) as room_price,')
            // ->from('room')
            // ->join('booking_room','room.id=booking_room.room_id','left')
            // // ->where('room.hotel_id',$value->id)
            // // ->where('room.client_id',$this->Client_id)
            // // ->where('status!=','Blocked');
            // ->where(array('room.hotel_id'=>$value->id,'status!='=>'Blocked','room.client_id'=>$this->Client_id));
            // $query[$key]->room = $this->db->get()->result();
        }
        print_r($query);
        // print_r("hello");
        die();
    }
}
