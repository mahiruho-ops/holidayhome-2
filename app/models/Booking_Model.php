<?php defined('BASEPATH') or exit('No direct script access allowed');
class Booking_Model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }
    public $room_combination_data = array();

    public function search_location($title){
        $this->db->select('concat(hotel_name ,"," ,DistrictName,"," ,StateName,"," ,country) as address');
        $this->db->from('hotel_master');
        $this->db->join('state', 'hotel_master.state=state.StCode', 'left');
        $this->db->join('city', 'hotel_master.city=city.DistCode', 'left');
        $this->db->like('concat(hotel_name ,"," ,DistrictName,"," ,StateName,"," ,country)', $title, 'match');
        $this->db->limit(10);
        return $this->db->get()->result();
    }
    public function get_hotel_details($hotel_id){
        $this->db->select('hotel_master.*,state.stateName,city.DistrictName as cityName')
            ->from('hotel_master')
            ->join('city','city.DistCode=hotel_master.city','left')
            ->join('state','state.StCode=hotel_master.state','left')
            ->where('id', $hotel_id);
            //->where('status', 'Active');
        $q = $this->db->get();
        return $q->row_array();
    }

    public function get_facility_byCat($cat_id){
        $this->db->select('category_facility.*, facility.name, facility.price')
            ->from('category_facility')
            ->join('facility', 'facility.id = category_facility.facility_id', 'left')
            ->where('cat_id', $cat_id);
        $q = $this->db->get();
        return $q->result_array();
    }

    public function search_hotel($state, $city, $CheckIn, $CheckOut,$client_id=0){
        
        $this->db->select('hotel_master.*,state.stateName,city.DistrictName as cityName')
        ->from('hotel_master')
        ->join('city','city.DistCode=hotel_master.city','left')
        ->join('state','state.StCode=hotel_master.state','left');
        if(!empty($client_id) && $client_id !=0)
        {
            $this->db->where('client_id',$client_id);
        }
        if(!empty($city))
        {
            $this->db->where(array('state'=>$state,'city'=>$city));
        }
        else{
            $this->db->where(array('state'=>$state));
        }
        $this->db->where('status','Active');
        $hotels = $this->db->get()->result_array();
        
        foreach ($hotels as $key => &$hotel) {
            $categories = $this->availbleRoomsForHotel($hotel['id'],$CheckIn, $CheckOut);
            $urlArray = array(
                'hotel_id'=>$hotel['id'],
                'checkin'=>$CheckIn,
                'checkout'=>$CheckOut
            );
            $hotel['url'] = site_url('admin/booking/hotel?') . $this->helper->buildGetQuery($urlArray);
            $hotel['categories']= $categories;
            if(count($categories) >0)
            {
                $allPriceRules = array_column($categories,'price_rule');

                $hotel['min_price'] = min(array_column($allPriceRules,"new_price"));
            }
            $hotel['hotel_images'] = $this->hotel_images($hotel['id']);
            $hotel['amenities'] = $this->get_hotel_amenities($hotel['id']);
        }
        return $hotels;
    }

    public function hotel_summary($hotel_id,$checkIn,$checkOut)
    {
        $hotel = array(
            'room_types' => $this->availbleRoomsForHotel($hotel_id,$checkIn,$checkOut),
            'hotel_images' => $this->hotel_images($hotel_id),
            'amenities' => $this->get_hotel_amenities($hotel_id),
            'hotel_detail'=>$this->get_hotel_details($hotel_id),
            'room_count'=>$this->get_total_room_count($hotel_id)
        );

        if(count($hotel['room_types'])>0)
        {
            foreach($hotel['room_types'] as $category_id => &$category)
            {
                $category['category_detail'] = $this->get_cat_dtl($category_id,$hotel_id);
                $category['faclities'] = $this->get_facility_byCat($category_id);
            }
        }
        return $hotel;
    }

    public function getBookedRoomForHotel($hotel_id,$checkIn,$checkOut)
    {
        $this->db->where("(from_date between '$checkIn' and '$checkOut' or to_date between '$checkIn' and '$checkOut')")
        ->where('hotel_id',$hotel_id)
        ->where('canceled',0);
        $bookedRoomForThisHotel = $this->db->get('booking_room')->result_array();
        return $bookedRoomForThisHotel;
    }

    public function availbleRoomsForHotel($hotel_id,$checkIn,$checkOut,$category_id=0,$include_blocked_room=false)
    {
        $bookedRoomForThisHotel= $this->getBookedRoomForHotel($hotel_id,$checkIn,$checkOut);
        $bookedRoomIds = array_column($bookedRoomForThisHotel,"room_id");

        if(count($bookedRoomIds)> 0)
        {
            $this->db->where_not_in('room.id',$bookedRoomIds);
        }
        $this->db->where('status!=','Hold')
        ->where('room.hotel_id',$hotel_id)
        ->join('room_type','room_type.room_id=room.id')
        //->group_by('room.id')
        //->select('room.*,group_concat(room_type) as categories');
        ->select('room.*,room_type.room_type as category_id');
        if(!$include_blocked_room)
        {
            $this->db->where('status!=','Blocked');
        }
        if($category_id !=0)
        {
            $this->db->where('room_type.room_type',$category_id);
        }
        $availableRoomsForThisHotel = $this->db->get('room')->result_array();
        $categories= array();
        if(count($availableRoomsForThisHotel) >0)
        {
            $distinctCategories = array_unique(array_column($availableRoomsForThisHotel,'category_id'));
            foreach($distinctCategories as $category_id)
            {
                $priceRule = $this->Offer_Condition_Model->getRoomsPriceWithOffer($hotel_id,$category_id);
                $param = array(
                    'categories'=>&$categories,
                    'priceRule'=>$priceRule,
                    'category_id'=>$category_id
                );
                array_walk($availableRoomsForThisHotel,function($room,$key,$params){
                    // extract($params);
                    $categories = &$params['categories'];
                    $priceRule = $params['priceRule'];
                    $category_id = $params['category_id'];
                    if($room['category_id']==$category_id)
                    {
                        $categories[$category_id]['price_rule'] = (array)$priceRule;
                        $categories[$category_id]['available_rooms'][] = $room;
                    }
                },$param);
                //array_walk($availableRoomsForThisHotel,array($this,"setPriceInAvailableRoom"),array('category_id'=>$category_id,'price_rule'=>$priceRule));
            }
        }
        return $categories;
    }
    private function setPriceInAvailableRoom(&$room,$key,$params)
    {
        if($room['category_id']==$params['category_id'])
        {
            $room['price'] = $params['price_rule']->new_price;
            $room['priceRule'] = (array)$params['price_rule'];
        }
    }
    public function search_room($CheckIn,$CheckOut,$hotel_id,$status_condition=NULL){

        





        $where_condition = '(booking_date <= "'.$CheckIn.'" OR leaving_date >= "'.$CheckOut.'") AND (booking_date >= "'.$CheckOut.'" OR leaving_date <= "'.$CheckIn.'") AND booking.hotel_id = "'.$hotel_id.'"';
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
        // $room_combination = $this->search_room_combination($room_query->room_ide,$room);
        // $exp_arr = explode(",",$room_query->room_ide);
        // $arr = $exp_arr;
        // $r = $no_of_booking_room; 
        // $n = sizeof($arr); 
        // $this->printRoomCombination($arr, $n, $r);
        // $room_combination = $this->room_combination_data;
        // $match_room_condition = $this->match_room_combination_by_condition($room_combination,$no_of_adult,$no_of_child,$hotel_id);
        // $this->room_combination_data = array();
        // print_r($arr);
        //$this->printCombination($arr, $n, $r);
        // print_r($room_query);
        //die();
        // $price = $this->search_room_price($room_query->room_ide);
        // $room_query->price = $price;
        return $room_query;
    }
    public function printRoomCombination($arr, $n, $r) 
    { 
        $data = Array(); 
       $this->combinationUtil($arr, $data, 0, $n - 1, 0, $r);
    } 
    function combinationUtil($arr, $data, $start, $end, $index, $r) 
    { 
        if ($index == $r) 
        { 
            for ($j = 0; $j < $r; $j++) {
                $data[$j];
            }
            array_push($this->room_combination_data,$data);
        } 
        for ($i = $start; $i <= $end && $end - $i + 1 >= $r - $index; $i++) { 
            $data[$index] = $arr[$i]; 
            $this->combinationUtil($arr, $data, $i + 1, $end, $index + 1, $r); 
        } 
    } 
    public function match_room_combination_by_condition($room_combination,$no_of_adult,$no_of_child,$hotel_id){
        print_r("Room Combination = ");
        print_r($room_combination);
        print_r("<br>");
        print_r("Number of Adult = ".$no_of_adult."<br>");
        print_r("Number of Child = ".$no_of_child."<br>");
        print_r("Hotel Id = ".$hotel_id."<br>");
        foreach ($room_combination as $room_combination_key => $room_combination_value) {
            // print_r($room_combination_value);
            $this->db->select('id,hotel_id,GROUP_CONCAT(DISTINCT mcs_room_type.room_id SEPARATOR ",") as room_id,room_type,GROUP_CONCAT(DISTINCT mcs_room_type.room_type SEPARATOR ",") as room_types')
            ->from('room_type')
            ->where('hotel_id',$hotel_id)
            ->where_in('room_id',$room_combination_value);
            $room = $this->db->get();
            print_r($room->result());
            // print_r($this->db->last_query());
            
        }
        die();

    }
    // public function search_room_combination($arr,$room){
    //     // $arr = array(1, 2, 3, 4, 5); 
    //     // $r = 3; 
    //     // $n = sizeof($arr); 
    //     // printCombination($arr, $n, $r); 
    // }
    // public function search_room_price($room_combination){
    //     // print_r($room_combination);
    //     foreach ($room_combination as $room_combination_key => $room_combination_value) {
    //         // print_r($room_combination_value);
    //         // $this->db->select()
    //         // ->from('room_type')
    //         // ->where_in("room_id",$room_combination_value);
    //         // $get_room
    //     }
    //     die();
        // $this->db->select('id,hotel_id,room_id,room_type,GROUP_CONCAT(mcs_room_type.room_type SEPARATOR ",") as room_types')
        //     ->from('room_type')
        //     ->where_in('room_id', explode(",", $room_ides));
        // $room = $this->db->get()->row();
        // $this->db->select('min(price) as price')
        //     ->from('hotel_category')
        //     ->where('hotel_id', $room->hotel_id)
        //     ->where_in('cat_id', explode(",", $room->room_types));
        // $min_price = $this->db->get()->row();
        // $this->db->select('id,hotel_id,cat_id,price,create_date,create_by,update_date,update_by,client_id')
        //     ->from("hotel_category")
        //     ->where('hotel_id', $room->hotel_id)
        //     ->where_in('cat_id', explode(",", $room->room_types))
        //     ->where('price', $min_price->price);
        // $room_min_price = $this->db->get()->row();
        // return $room_min_price;
    // }
    public function search_room_by_hotle_and_room_type($hotel_id, $room_type, $checkInDate, $checkOutDate){
        $room = $this->search_room($checkInDate, $checkOutDate, $hotel_id);
        $this->db->select('room_type.id as id,room_type.hotel_id as hotel_id,room_id,room_type,price,room_type.create_by as create_by,room_type.create_date as create_date,room_type.client_id as client_id,room.room_no as room_no')
            ->from('room_type')
            ->join('room','room_type.room_id=room.id','left')
            ->where_in('room_id', explode(",", $room->room_ide))
            ->where('room_type', $room_type);
        $query = $this->db->get()->result();
        return $query;

    }
    public function get_hotel_detail($hotel_id){
        $this->db->select('*')
            ->from('hotel_master');
            //->where('status', 'Active');
        $q = $this->db->get();
        return $q->row_array();
    }
    public function get_total_room_count($hotel_id){
        $this->db->select('*')
            ->from('room')
            ->where('hotel_id', $hotel_id);
        $q = $this->db->get();
        return count($q->result());
    }
    public function get_hotel_amenities($hotel_id){
        $this->db->select('hotel_amenities.*,amenities.amenity_name')
            ->from('hotel_amenities')
            ->join('amenities', 'amenities.id=hotel_amenities.amenity_id', 'left')
            ->where('hotel_id', $hotel_id);
        $q = $this->db->get();
        return $q->result_array();
    }
    public function get_cat_dtl($cat_id,$hotel_id=0)
    {
        $this->db->from('category')
        ->where('category.id', $cat_id);
        if($hotel_id!=0)
        {
            $this->db->join("hotel_category","hotel_category.cat_id=category.id and hotel_category.hotel_id=$hotel_id",'left')
            ->select('category.*,hotel_category.id as hotel_category_id,hotel_category.price,adult_capacity,child_capacity');
        }
        $q = $this->db->get();
        return $q->row_array();
    }
    public function hotel_images($hotel_id)
    {
        return $this->db->get_where('hotel_image', array('hotel_id' => $hotel_id))->result_array();
    }
    public function add_user($additional_data)
    {

        // $username = strtolower($this->input->post('first_name')) . rand(1000, 9999);
        $username = strtolower($additional_data['first_name']) . rand(1000, 9999);
        $email = $additional_data['email'];
        $password = $this->random_strings(8);
        $notify = FALSE;
        // print_r($username);
        // die();
        // $additional_data = array(
        //     'first_name' => $this->input->post('first_name'),
        //     'last_name' => $this->input->post('last_name'),
        //     'address' => $this->input->post('address'),
        //     'phone' => $this->input->post('phone'),
        //     'gender' => $this->input->post('gender'),
        //     'group_id' => 5,
        //     'department_id' => 0,
        //     'client_id' => $this->helper->decrypt_sha1($this->session->userdata('client_id')),
        //     'state' => $this->input->post('state'),
        //     'city' => $this->input->post('city'),
        //     'pincode' => $this->input->post('pincode'),
        //     'd_o_b' => ($this->input->post('d_o_b') ? $this->sma->fsd($this->input->post('d_o_b')) : ''),
        // );
        $additional_data['group_id'] = 5;
        $additional_data['department_id']=0;
        $additional_data['client_id'] = $this->helper->decrypt_sha1($this->session->userdata('client_id'));
       
        $active = 1;
        if($this->check_userName($username)){
            $user_id = $this->ion_auth->register($username, $password, $email, $additional_data, $active, $notify);
            // print_r($ide);
            // print_r($this->ion_auth->register($username, $password, $email, $additional_data, $active, $notify));
            // die(); 
            if(isset($user_id)){
                $res= array('error' => 0,'msg'=>'User Created Successfully',"user_id"=>$user_id);
                return $res;
            }
        }
        else{
            $res=array('error'=>1,'msg' => 'Username Field must be unique');
            return $res;
        }
    }
    function check_userName($username){
        $this->db->select('*')
        ->from('users')
        ->where('username',$username);
        $q=$this->db->get()->row();
        if(count($q)>0){
            return 0;
        }
        else{
            return 1;
        }
    }
    public function random_strings($length_of_string)
    {

        // String of all alphanumeric character
        $str_result = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';

        // Shufle the $str_result and returns substring
        // of specified length
        return substr(str_shuffle($str_result),
            0, $length_of_string);
    }
    public function get_user(){
        $this->db->select('*')
        ->from('users')
        ->where_in('group_id',array('3','5'));
        $q=$this->db->get();
        return $q->result();
    }
    public function insert_extra_expances($booking_id){
        // $this->db->insert_batch('booking_extra_expances',$data);
        // return true;
        // $booking_id=$this->helper->decrypt_sha1($booking_id);
        foreach ($this->input->post('description') as $key => $value) {
            if($this->input->post('expances_id')[$key]=='0'){
                $data=array(
                    'booking_id'=> $booking_id,
                    'description'=> $value,
                    'price'=> $this->input->post('price')[$key],
                    'rate'=> $this->input->post('rate')[$key],
                    'quantity'=> $this->input->post('quantity')[$key],
                    'create_by'=> $this->session->userdata('user_id') ,
                    'update_by'=> $this->session->userdata('user_id') ,
                    'create_date'=> date('Y-m-d H:i:s'),
                    'update_date'=> date('Y-m-d H:i:s'),
                    'client_id'=> $this->Client_id,
                );
                $this->db->insert('booking_extra_expances',$data);
            }
            else{
                $data=array(
                    // 'booking_id'=> $booking_id,
                    'description'=> $value ,
                    'price'=> $this->input->post('price')[$key] ,
                    'rate'=> $this->input->post('rate')[$key] ,
                    'quantity'=> $this->input->post('quantity')[$key] ,
                    // 'create_by'=> $this->session->userdata('user_id') ,
                    'update_by'=> $this->session->userdata('user_id') ,
                    // 'create_date'=> date('Y-m-d H:i:s'),
                    'update_date'=> date('Y-m-d H:i:s') ,
                    'client_id'=> $this->Client_id ,
                );
                $this->db->update('booking_extra_expances',$data,array('booking_id'=> $booking_id,'id' => $this->input->post('expances_id')[$key]));
            }
            
        }
        return true;
    }
    public function get_expances($booking_id){
        $this->db->select('*')
        ->from('booking_extra_expances')
        ->where('booking_id',$booking_id);
        $q=$this->db->get();
        return $q->result();
    }
    public function delete_expances($booking_id){
        $this->db->delete('booking_extra_expances',array('booking_id'=>$booking_id));
        return true;
    }
    public function get_booking_user($user_id){
        $this->db->select('users.id as user_id,first_name,last_name,phone,gender,address,DistrictName as cityName,StateName as stateName,pincode,email')
        ->from('users')
        ->join('city','users.city=city.DistCode','left')
        ->join('state','users.state=state.StCode','left')
        ->where(array('users.id'=>$user_id));
        $result = $this->db->get_where()->row();
        return $result;
    }
    public function get_room_details_by_get_data($room_types){
        arsort($room_types);
        $data = array();
        $rooms_list = array();
        foreach ($room_types as $room_types_key => $room_types_value) {
            $data[$room_types_key]->price = $room_types_value['price'];
            $data[$room_types_key]->roomCount = $room_types_value['roomCount'];
            $data[$room_types_key]->categoryname= $room_types_value['name'];
            $data[$room_types_key]->total_room_price = $room_types_value['price'] * $room_types_value['roomCount'];
            $available_rooms = unserialize(base64_decode($room_types_value['available_rooms']));
                foreach ($available_rooms as $available_rooms_key => $available_rooms_value) {
                    $rooms_list[$available_rooms_key]->room_id = $available_rooms_value['id'];
                    $rooms_list[$available_rooms_key]->room_no = $available_rooms_value['room_no'];
                }
            $data[$room_types_key]->room = $rooms_list;
            $rooms_list = array();
        }
        return $data;
    }
    public function select_tax(){
        $query = $this->db->get('other_charges')->result();
        return $query;
    }
    public function get_all_expenses($like){
        $this->db->select('*')
        ->from('booking_extra_expances')
        ->like('description',$like,'after');
        $q=$this->db->get();
        return $q->result();
    }
    public function booking($userdata,$booking,$booking_room_data){
        if($userdata['user_id']!=0){
            $user_id = $userdata['user_id'];
        }else{
            unset($userdata['user_id']);
            $user_result = $this->add_user($userdata);
            if($user_result['error']==0 && isset($user_result['user_id'])){
                $user_id = $user_result['user_id'];
            }
        }
        if($user_id!=''){
            $booking_id_data = $this->_booking($booking,$user_id);
            if($booking_id_data['booking_id']!='' && $booking_id_data['booking_id'] > 0){
                if($this->_booking_room($booking_id_data['booking_id'],$booking_room_data)){
                    if($booking['payment_mode']=="cash"){
                        $payment = array(
                            'booking_id' => $booking_id_data['booking_id'] , 
                            'amount' => $booking['pay_amount'],
                            'payment_mode' => $booking['payment_mode'],
                            'create_by' => $this->session->userdata("user_id"),
                            'create_date' => date('Y-m-d H:i:s'),
                            'update_by' => $this->session->userdata('user_id'),
                        );
                        $this->db->insert('booking_payment',$payment);
                        $return_data = array(
                            'error' => 0,
                            'booking_id' => $booking_id_data['booking_id'] , 
                        );
                        return $return_data;
                    }else{
                        $data = array(
                            'user_id' => $user_id,
                            'amount' => $booking['pay_amount'] ,
                            'order_id' => $booking_id_data['order_id'],
                            'payment_method' => $booking['payment_mode'], 
                        );
                        $data_result = $this->helper->buildGetQuery($data);
                        redirect("Payment_Controller/make_payment/?".$data_result);
                    }
                }
            }
        }
        return true;
    }
    public function _booking($bookingdata,$user_id){
        $client_id = $this->_client($bookingdata['hotel_id']);
        $bookingdata['client_id'] = $client_id->client_id;
        $bookingdata['create_by'] = $this->session->userdata('user_id');
        $bookingdata['update_by'] = $this->session->userdata('user_id');
        $bookingdata['user_id'] = $user_id;
        $bookingdata['order_id'] = $this->random_strings(5).strtotime(date('Y-m-d H:i:s'));
        if($bookingdata['payment_mode']=="Cash"){
            if($bookingdata['pay_amount']!=$bookingdata['gross_amount']){
                $bookingdata['status'] ="Hold";
            }else{
                $bookingdata['status'] ="Booked";
            }
        }else{
            $bookingdata['status'] = "Canceled";
        }
        unset($bookingdata['payment_mode']);
        unset($bookingdata['pay_amount']);
        $this->db->insert('booking',$bookingdata);
        $booking_id = $this->db->insert_id();
        $data = array(
            'order_id' => $bookingdata['order_id'] , 
            'booking_id' => $booking_id , 
        );
        return $data;
    }
    public function _booking_room($booking_id,$bookingroomdata){
        $client_id = $this->_client($bookingroomdata[0]['hotel_id']);
        foreach ($bookingroomdata as $bookingroomdata_key => $bookingroomdata_value) {
            $booking_room[] = array(
                'booking_id'    => $booking_id,
                'from_date'     => $bookingroomdata_value['from_date']." ".$client_id->checkin_time ,
                'to_date'       => $bookingroomdata_value['to_date']." ".$client_id->checkout_time ,
                'hotel_id'      => $bookingroomdata_value['hotel_id'] ,
                'room_id'       => $bookingroomdata_value['room_id'] ,
                'room_type'     => $bookingroomdata_value['room_type'] ,
                'rate'          => $bookingroomdata_value['rate'] ,
                'canceled'      => $bookingroomdata_value['canceled'] ,
                'create_date'   => $bookingroomdata_value['create_date'],
                'create_by'     => $this->session->userdata('user_id') ,
                'update_date'   => $bookingroomdata_value['update_date'],
                'update_by'     => $this->session->userdata('user_id') ,
                'client_id'     => $client_id->client_id , 
            );
        }
        $this->db->insert_batch('booking_room',$booking_room);
        return true;
    }
    public function _client($hotel_id){
        return $this->db->get_where('hotel_master',array('id'=>$hotel_id))->row();
    }
    public function get_client_detail($id){
        // echo $id;
        $this->db->select('*')
        ->from('client')
        ->where('id',$id);
        $q=$this->db->get();
        return $q->row();
    }
    public function get_booking_detail($order_id){
        $this->db->select('*')
        ->from('booking')
        ->where('order_id',$order_id);
        $q=$this->db->get();
        return $q->row();
    }
    public function total_paid_booking_amount($booking_id){
        $this->db->select_sum('amount')
        ->from('booking_payment')
        ->where('booking_id',$booking_id)
        ->where('failed',0);
        $q=$this->db->get();
        return $q->row()->amount;
    }
    public function paytm_transaction_control(){
        $oder_id=explode('_',$this->input->post('ORDERID'));
        $booking_dtl=$this->get_booking_detail($oder_id[0]);
        $txn_dtl=serialize($this->input->post());
        $data=array(
            'booking_id' => $booking_dtl->id,
            'amount' => $this->input->post('TXNAMOUNT'),
            'payment_mode' => 'Paytm',
            'transaction_id' => $this->input->post('TXNID'),
            'payment_order_id' => $this->input->post('ORDERID'),
            'response' => $txn_dtl,
            'create_by' => $this->session->userdata('user_id'),
            'create_date' => date('Y-m-d H:i:s'),
            'update_by' => $this->session->userdata('user_id'),
            'update_date' => date('Y-m-d H:i:s'),
        );
        if ($_POST["STATUS"] == "TXN_SUCCESS" && $this->db->insert('booking_payment',$data)) {
            // echo "<b>Transaction status is success</b>" . "<br/>";
            $total_paid_amnt=$this->total_paid_booking_amount($booking_dtl->id);
            $total_paid_amnt+=$this->input->post('TXNAMOUNT');
            if($total_paid_amnt==$booking_dtl->gross_amount){
                // $this->db->update('booking',array('status'=>'Booked'),array('id'=>$booking_dtl->id));
                $this->updateBookingStatus($booking_dtl->id,'Booked');
            }
            else{
                // $this->db->update('booking',array('status'=>'Hold'),array('id'=>$booking_dtl->id));
                $this->updateBookingStatus($booking_dtl->id,'Hold');
            }
            //Process your transaction here as success transaction.
            //Verify amount & order id received from Payment gateway with your application's order id and amount.
        } 
        return $booking_dtl->id;
    }

    public function updateBookingStatus($booking_id,$status)
    {
        $where = array("booking_id"=>$booking_id,'canceled'=>0);
        $toUpdate = array('canceled'=>($status=="Canceled"?1:0));

        if($this->db->update('booking_room',$toUpdate,$where))
        {
            $this->db->update('booking',array('status'=>$status),array('id'=>$booking_id));
        }
    }
    public function razorpapy_transaction_control(){
        // $oder_id=explode('_',$this->input->post('ORDERID'));
        $booking_dtl=$this->get_booking_detail($this->input->post('order_id'));
        $txn_dtl=serialize($this->input->post());
        $data=array(
            'booking_id' => $booking_dtl->id,
            'amount' => $this->input->post('amount'),
            'payment_mode' => 'Razorpay',
            'transaction_id' => $this->input->post('razorpay_payment_id'),
            'payment_order_id' => $this->input->post('razorpay_order_id'),
            'response' => $txn_dtl,
            'create_by' => $this->session->userdata('user_id'),
            'create_date' => date('Y-m-d H:i:s'),
            'update_by' => $this->session->userdata('user_id'),
            'update_date' => date('Y-m-d H:i:s'),
        );
        if ($this->db->insert('booking_payment',$data)) {
            // echo "<b>Transaction status is success</b>" . "<br/>";
            $total_paid_amnt=$this->total_paid_booking_amount($booking_dtl->id);
            $total_paid_amnt+=$this->input->post('amount');
            if($total_paid_amnt==$booking_dtl->gross_amount){
                // $this->db->update('booking',array('status'=>'Booked'),array('id'=>$booking_dtl->id));
                $this->updateBookingStatus($booking_dtl->id,'Booked');
            }
            else{
                // $this->db->update('booking',array('status'=>'Hold'),array('id'=>$booking_dtl->id));
                $this->updateBookingStatus($booking_dtl->id,'Hold');
            }
            //Process your transaction here as success transaction.
            //Verify amount & order id received from Payment gateway with your application's order id and amount.
        } 
        return $booking_dtl->id;
    }
    public function get_user_dtl($id){
        $this->db->select('*')
        ->from('users')
        ->join('state','state.StCode=users.state','left')
        ->join('city','city.DistCode=users.city','left')
        ->where('id',$id);
        $q=$this->db->get();
        return $q->row();
    }
    public function get_booking_dtl($booking_id){
        $this->db->select('*')
        ->from('booking')
        ->where('id',$booking_id);
        $q=$this->db->get();
        return $q->row();
    }
    public function get_success_room_detail($booking_id){
        $this->db->select('*')
        ->from('booking_room')
        
        ->join('category','category.id=booking_room.room_type','left')
        ->join('room','room.id=booking_room.room_id','left')
        ->where('booking_id',$booking_id)
        ->where('canceled',0);
        $q=$this->db->get();
        return $q->result();
    }
    public function get_canceled_room_detail($booking_id){
        $this->db->select('*')
        ->from('booking_room')
        
        ->join('category','category.id=booking_room.room_type','left')
        ->join('room','room.id=booking_room.room_id','left')
        ->where('booking_id',$booking_id)
        ->where('canceled',1);
        $q=$this->db->get();
        return $q->result();
    }
    public function get_success_payment_detail($booking_id){
        $this->db->select('*')
        ->from('booking_payment')
        ->where('booking_id',$booking_id)
        ->where('failed',0);
        $q=$this->db->get();
        return $q->result();
    }
    public function failed_payment_detail($booking_id){
        $this->db->select('*')
        ->from('booking_payment')
        ->where('booking_id',$booking_id)
        ->where('failed',1);
        $q=$this->db->get();
        return $q->result();
    }
    public function get_hotel_detail_by_booking($hotel_id){
        $this->db->select('hotel_master.*,state.stateName,city.DistrictName as cityName')
            ->from('hotel_master')
            ->join('city','city.DistCode=hotel_master.city','left')
            ->join('state','state.StCode=hotel_master.state','left')
            ->where('id', $hotel_id);
            //->where('status', 'Active');
        $q = $this->db->get();
        return $q->row();
    }
    public function get_hotel_images_by_booking($hotel_id){
        $this->db->select('*')
        ->from('hotel_image')
        ->where('hotel_id',$hotel_id);
        // ->where('failed',1);
        $q=$this->db->get();
        return $q->result();
    }

}
