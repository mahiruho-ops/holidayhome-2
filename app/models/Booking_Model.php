<?php defined('BASEPATH') or exit('No direct script access allowed');
class Booking_Model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function search_location($title)
    {
        $this->db->select('concat(hotel_name ,"," ,DistrictName,"," ,StateName,"," ,country) as address');
        $this->db->from('hotel_master');
        $this->db->join('state', 'hotel_master.state=state.StCode', 'left');
        $this->db->join('city', 'hotel_master.city=city.DistCode', 'left');
        $this->db->like('concat(hotel_name ,"," ,DistrictName,"," ,StateName,"," ,country)', $title, 'match');
        $this->db->limit(10);
        return $this->db->get()->result();
    }
    public function get_hotel_details($hotel_id)
    {
        $this->db->select('*')
            ->from('hotel_master')
            ->where('id', $hotel_id)
            ->where('status', 'Active');
        $q = $this->db->get();
        return $q->row();
    }

    public function get_facility_byCat($cat_id)
    {
        $this->db->select('*')
        ->from('category_facility')
        ->join('facility', 'facility.id = category_facility.facility_id', 'left')
        ->where('cat_id', $cat_id);
        $q = $this->db->get();
        return $q->result();
    }

    public function search_hotel($state, $city, $CheckIn, $CheckOut)
    {
        $status_condition = 1;
        $this->db->select('id,hotel_name')
            ->from('hotel_master')
            ->where(array('state' => $state, 'city' => $city, 'status' => "Active", 'client_id' => $this->Client_id));
        $query = $this->db->get()->result();

        foreach ($query as $key => $value) {
            $room = $this->search_room($CheckIn, $CheckOut, $value->id, $status_condition);
            $query[$key]->room_ide = $room->room_ide;
            $query[$key]->cat_id = $room->price->cat_id;
            $query[$key]->price = $room->price->price;
        }
        return $query;
    }
    public function search_room($CheckIn, $CheckOut, $hotel_id, $status_condition = null)
    {
        $where_condition = '(booking_date <= "' . $CheckIn . '" OR leaving_date >= "' . $CheckOut . '") AND (booking_date >= "' . $CheckOut . '" OR leaving_date <= "' . $CheckIn . '") AND booking.hotel_id = "' . $hotel_id . '"';
        $this->db->select('GROUP_CONCAT(mcs_room.id SEPARATOR ",") as room_ide,room.hotel_id as hotel_id,room.client_id as client_id,booking.booking_date as booking_date,booking.leaving_date as leaving_date')
            ->from('room')
            ->join('booking_room', 'room.id=booking_room.room_id', 'left')
            ->join('booking', 'booking_room.booking_id=booking.id', 'left')
            ->where(array('room.hotel_id' => $hotel_id));
        if ($status_condition == 1) {
            $this->db->where(array('room.status!=' => "Blocked"));
        }
        $this->db->where('booking.booking_date')
            ->where('booking.leaving_date')
            ->or_where($where_condition);
        $room_query = $this->db->get()->row();
        $price = $this->search_room_price($room_query->room_ide);
        $room_query->price = $price;
        return $room_query;

    }
    public function search_room_price($room_ides)
    {
        $this->db->select('id,hotel_id,room_id,room_type,GROUP_CONCAT(mcs_room_type.room_type SEPARATOR ",") as room_types')
            ->from('room_type')
            ->where_in('room_id', explode(",", $room_ides));
        $room = $this->db->get()->row();
        $this->db->select('min(price) as price')
            ->from('hotel_category')
            ->where('hotel_id', $room->hotel_id)
            ->where_in('cat_id', explode(",", $room->room_types));
        $min_price = $this->db->get()->row();
        $this->db->select('id,hotel_id,cat_id,price,create_date,created_by,update_date,updated_by,client_id')
            ->from("hotel_category")
            ->where('hotel_id', $room->hotel_id)
            ->where_in('cat_id', explode(",", $room->room_types))
            ->where('price', $min_price->price);
        $room_min_price = $this->db->get()->row();
        return $room_min_price;
    }
    public function search_room_by_hotle_and_room_type($hotel_id, $room_type, $checkInDate, $checkOutDate)
    {
        $room = $this->search_room($checkInDate, $checkOutDate, $hotel_id);
        $this->db->select()
            ->from('room_type')
            ->where_in('room_id', explode(",", $room->room_ide))
            ->where('room_type', $room_type);
        $query = $this->db->get()->result();
        return $query;

    }
    public function get_hotel_detail($hotel_id)
    {
        $this->db->select('*')
            ->from('hotel_master')
            ->where('status', 'Active');
        $q = $this->db->get();
        return $q->row();
    }
    public function get_total_room_count($hotel_id)
    {
        $this->db->select('*')
            ->from('room')
            ->where('hotel_id', $hotel_id);
        $q = $this->db->get();
        return count($q->result());
    }
    public function get_hotel_amenities($hotel_id)
    {
        $this->db->select('*')
        ->from('hotel_amenities')
        ->join('amenities','amenities.id=hotel_amenities.amenity_id','left')
        ->where('hotel_id',$hotel_id);
        $q=$this->db->get();
        return $q->result();
    }
    public function get_cat_dtl($cat_id){
        $this->db->select('*')
        ->from('category')
        ->where('id',$cat_id);
        $q=$this->db->get();
        return $q->row();
    }
    public function hotel_images($hotel_id){
        return $this->db->get_where('hotel_image',array('hotel_id'=>$hotel_id))->result();
    }
}
