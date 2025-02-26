<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Calendar_model extends CI_Model
{

    public function __construct() {
        parent::__construct();
    }

    public function getEvents($start, $end) {
        $user_id = $this->session->userdata('user_id');
        $group_id = $this->session->userdata('group_id');
        $hotel_id = $this->session->userdata('hotel_id');
        if(!empty($hotel_id))
        {
            $this->db->where('booking.hotel_id',$hotel_id);
            
        }
        $this->db->where('booking.client_id',$this->Client_id);
        $this->db->select("concat({$this->db->dbprefix('users')}.first_name,' ',{$this->db->dbprefix('users')}.last_name) as title")
        ->select('booking.id, booking.from_date as start, booking.to_date as end, hotel_master.hotel_name as description, "green" as color')
        ->join('users','users.id=booking.user_id','left')
        ->join('hotel_master','hotel_master.id=booking.hotel_id','left');

        //$this->db->select('id, title, start, end, description, color');
        $this->db->where('from_date >=', $start)->where('from_date <=', $end);
        // if ($this->Settings->restrict_calendar) {
        //     $this->db->where('user_id', $this->session->userdata('user_id'));
        // }

        $q = $this->db->get('booking');

        if ($q->num_rows() > 0) {
            foreach (($q->result_array()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;

    }

    public function GetAvailableRooms($hotel_id,$start, $end ,$interval_day = 1)
    {
        $begin = new DateTime($start);
        $end = new DateTime($end);
        //$end = $end->modify( '+1 day' ); 

        $interval = new DateInterval('P1D');
        $daterange = new DatePeriod($begin, $interval ,$end);
        $result = array();
        foreach($daterange as $date){
            //echo $date->format("Ymd") . "<br>";
            // var_dump($begin,$end,$date->format("Y-m-d"), $date->modify('+1 day')->format("Y-m-d"),$date);die();
            $intervalString = "+".$interval_day." day";
            //var_dump($intervalString);
            $categories = $this->Booking_Model->availbleRoomsForHotel($hotel_id,$date->format("Y-m-d"), $date->modify($intervalString)->format("Y-m-d"));
            $date->modify('-'.$interval_day.' day');
            // var_dump($categories);die();
            if(count($categories) > 0)
            {
                foreach($categories as $cat_id => $category)
                {
                    if(count($category["available_rooms"]) > 0)
                    {
                        $result[] = array(
                            "color"=>"green",
                            // "description"=>'description',
                            "end"=>$date->format("Y-m-d"),
                            "start"=>$date->format("Y-m-d"),
                            "title"=>$this->Category_Model->CategoryName($cat_id) . " - ".join(array_column($category['available_rooms'],'room_no'),", "),
                            "description"=>join(array_column($category['available_rooms'],'room_no'),", ")
                        );

                    }
                     //var_dump($category);
                }
            }

        }
        
        // var_dump($result);die();
        return $result;
    }

    public function getEventByID($id)
    {
        $q = $this->db->get_where('calendar', array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function addEvent($data = array()) {
        if ($this->db->insert('calendar', $data)) {
            return true;
        }
        return false;
    }

    public function updateEvent($id, $data = array()) {
        if ($this->db->update('calendar', $data, array('id' => $id))) {
            return true;
        }
        return false;
    }

    public function deleteEvent($id) {
        if ($this->db->delete('calendar', array('id' => $id))) {
            return true;
        }
        return FALSE;
    }

}
