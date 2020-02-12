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
    public function get_hotel_details($hotel_id){
        // die('hi');
        $this->db->select('*')
        ->from('hotel_master')
        ->where('id',$hotel_id)
        ->where('status','Active');
        $q=$this->db->get();
        // print_r($q->row());
        // die();
        return $q->row();
    } 
    public function get_facility_byCat($cat_id){
        $this->db->select('*')
        ->from('category_facility')
        ->join('facility','facility.id = category_facility.cat_id','left')
        ->where('cat_id',$cat_id);
        $q=$this->db->get();
        return $q->result();
    }
    public function search_room_by_hotle_and_room_type($hotel_id,$room_type,$checkInDate,$checkOutDate){
        $room = $this->search_room($checkInDate,$checkOutDate,$hotel_id);
        $this->db->select()
        ->from('room_type')
        ->where_in('room_id',explode(",",$room->room_ide))
        ->where('room_type',$room_type);
        $query = $this->db->get()->result();
        return $query;
    }
    public function search_hotel($state,$city,$from_date,$to_date){
        
        print_r("State = ".$state."<br>");
        print_r("City = ".$city."<br>");
        print_r("CheckIn Date = ".$from_date."<br>");
        print_r("CheckOut Date = ".$to_date."<br>");
        $status_condition = 1;
        print_r("<pre>");

        $this->db->select('id,hotel_name')
        ->from('hotel_master')
        ->where(array('state'=>$state,'city'=>$city,'status'=>"Active",'client_id'=>$this->Client_id));
        $query = $this->db->get()->result();

        foreach ($query as $key => $value) {
            $query[$key]->room=$this->search_room($from_date,$to_date,$value->id,$status_condition);
            // $this->db->select('GROUP_CONCAT(mcs_room.id SEPARATOR ",") as room_ide,room.hotel_id as hotel_id,room.client_id as client_id,booking.booking_date as booking_date,booking.leaving_date as leaving_date')
            // ->from('room')
            // ->join('booking_room','room.id=booking_room.room_id','left')
            // ->join('booking','booking_room.booking_id=booking.id','left')
            // ->where(array('room.hotel_id'=>$value->id));
            // if ($status_condition == 1) {
            //     $this->db->where(array('room.status!='=>"Blocked"));
            // }
            // $this->db->where('booking.booking_date')
            // ->where('booking.leaving_date')
            // ->or_where($where_condition);
            // $room_query = $this->db->get()->row();
            // $query[$key] = $value;
            // $query[$key]->room_ide = $room_query->room_ide;
            // print_r($room_query->room_ide."<br>");
            // // $this->db->select_min('price');
            // // $this->db->from('room_type');
            // // $this->db->where_in('room_type.room_id',explode(",", $room_query->room_ide));
            // // $room_price_condition = $this->db->get()->row();
            // // $price = $this->db->get_where("room_type",array('price'=>$room_price_condition->price))->row();
            // // print_r($this->db->last_query()."<br><br>");
            // print_r($price);
            
            // $query[$key]->room_id = $price->room_id;
            // $query[$key]->room_type = $price->room_type;
            // $query[$key]->room_min_price = $price->price;
            // // $query[$key]->room_query->min_price=$price->price;
            // // $query[$key]->room_query->room_type=$price->room_type;
            // // // $query[$key]->room[0]->room_ide
        }
        print_r($query);
        die();
        // $where_condition = '(booking_date <= "'.$from_date.'" OR leaving_date >= "'.$to_date.'") AND (booking_date >= "'.$to_date.'" OR leaving_date <= "'.$from_date.'")';
        // $this->db->select('room.hotel_id as hotel_id,hotel_name,(select min(price) from mcs_room_type where hotel_id=mcs_hotel_master.id and client_id='.$this->Client_id.') as min_price,(select room_id from mcs_room_type WHERE hotel_id=mcs_hotel_master.id AND mcs_room_type.price=min_price) as room_ide,(select room_no from mcs_room WHERE hotel_id=mcs_hotel_master.id and id= room_ide) as room_no,(select room_type from mcs_room_type WHERE hotel_id=mcs_hotel_master.id AND room_id = room_ide AND price = min_price and client_id = 1) as room_types,(select name from mcs_category WHERE mcs_category.id = room_types) as room_category_name,room.status,booking.booking_date as booking_date,booking.leaving_date as leaving_date')
        // ->from('room')
        // ->join('hotel_master','room.hotel_id=hotel_master.id','left')
        // ->join('room_type','room.id=room_type.room_id','left')
        // ->join('booking_room','booking_room.room_id=room.id','left')
        // ->join('booking','booking_room.booking_id=booking.id','left')
        // ->where(array('room.client_id' => $this->Client_id))
        // ->where('booking.booking_date')
        // ->where('booking.leaving_date')
        // ->where('room.status!=',"Blocked")
        // ->where(array('hotel_master.state'=>$state,'hotel_master.city'=>$city))
        // ->or_where($where_condition)
        // ->group_by('hotel_master.id');
        // $query = $this->db->get()->result();
        // foreach ($query as $key => $value) {
        //     $query[$key]=$value;
        //     $query[$key]->image = $this->db->get_where('hotel_image',array('hotel_id'=>$value->hotel_id))->result();
        // }
        // return $query ; 
    }
    public function search_room($from_date,$to_date,$hotel_id,$status_condition=0){
        // print_r($hotel_details);
        $where_condition = '(booking_date <= "'.$from_date.'" OR leaving_date >= "'.$to_date.'") AND (booking_date >= "'.$to_date.'" OR leaving_date <= "'.$from_date.'") AND booking.hotel_id = "'.$hotel_id.'"';
        $this->db->select('GROUP_CONCAT(mcs_room.id SEPARATOR ",") as room_ide,room.hotel_id as hotel_id,room.client_id as client_id,booking.booking_date as booking_date,booking.leaving_date as leaving_date')
        ->from('room')
        ->join('booking_room','room.id=booking_room.room_id','left')
        ->join('booking','booking_room.booking_id=booking.id','left')
        ->where(array('room.hotel_id'=>$hotel_id));
        if ($status_condition == 1) {
            $this->db->where(array('room.status!='=>"Blocked"));
        }
        $this->db->where('booking.booking_date')
        ->where('booking.leaving_date')
        ->or_where($where_condition);
        $room_query = $this->db->get()->row();
        // print_r($this->db->last_query()."<br>");
        // print_r($room_query);
        // $query[$key] = $value;
        // $query[$key]->room_ide = $room_query->room_ide;
        // print_r($room_query->room_ide."<br>");
        // // $this->db->select_min('price');
        // // $this->db->from('room_type');
        // // $this->db->where_in('room_type.room_id',explode(",", $room_query->room_ide));
        // // $room_price_condition = $this->db->get()->row();
        // // $price = $this->db->get_where("room_type",array('price'=>$room_price_condition->price))->row();
        // // print_r($this->db->last_query()."<br><br>");
        // print_r($room_query);
        // print_r($room_query->room_ide);
        $price = $this->search_room_price($room_query->room_ide);
        // print_r($price);
        // die();
        $room_query->price = $price;
        
        // $query[$key]->room_id = $price->room_id;
        // $query[$key]->room_type = $price->room_type;
        // $query[$key]->room_min_price = $price->price;
        // $query[$key]->room_query->min_price=$price->price;
        // $query[$key]->room_query->room_type=$price->room_type;
        // // $query[$key]->room[0]->room_ide
        // die();
        return $room_query;

    }
    public function search_room_price($room_ides){
        $this->db->select('id,hotel_id,room_id,room_type,GROUP_CONCAT(mcs_room_type.room_type SEPARATOR ",") as room_types')
        ->from('room_type')
        ->where_in('room_id',explode(",", $room_ides));
        $room = $this->db->get()->row();


        $this->db->select('min(price) as price')
        ->from('hotel_category')
        ->where('hotel_id',$room->hotel_id)
        ->where_in('cat_id',explode(",", $room->room_types));
        $min_price = $this->db->get()->row();
        // print_r($min_price->price);
        // die();
        $this->db->select('id,hotel_id,cat_id,price,create_date,created_by,update_date,updated_by,client_id')
        ->from("hotel_category")
        ->where('hotel_id',$room->hotel_id)
        ->where_in('cat_id',explode(",", $room->room_types))
        ->where('price',$min_price->price);
        $room_min_price = $this->db->get()->row();



        // print_r($this->db->last_query());
        // print_r($room_min_price);
        // // print_r($this->db->last_query());
        // print_r($room);
        // die();
        // print_r($room_ides);
        return $room_min_price;
    }
}
