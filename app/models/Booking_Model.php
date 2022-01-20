<?php defined('BASEPATH') or exit('No direct script access allowed');
//error_reporting(0);
class Booking_Model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }
    public $room_combination_data = array();

    public function get_hotel_details($hotel_id,$object=false){
        // (select image from {$this->db->dbprefix('hotel_image')} where {$this->db->dbprefix('hotel_image')}.hotel_id={$this->db->dbprefix('booking')}.hotel_id limit 1) as image
        $this->db->select('hotel_master.*,state.stateName,city.DistrictName as cityName,image')
            ->from('hotel_master')
            ->join('city','city.DistCode=hotel_master.city','left')
            ->join('state','state.StCode=hotel_master.state','left')
            ->join('hotel_image','hotel_image.hotel_id=hotel_master.id','left')
            ->where('hotel_master.id', $hotel_id)
            ->group_by('hotel_master.id');
        $q = $this->db->get();
        if(!$object)
            return $q->row_array();
        else
            return $q->row();
    }

    public function get_facility_byCat($cat_id){
        $this->db->select('category_facility.*, facility.name, facility.price')
            ->from('category_facility')
            ->join('facility', 'facility.id = category_facility.facility_id', 'left')
            ->where('cat_id', $cat_id);
        $q = $this->db->get();
        return $q->result_array();
    }

    public function get_booking_facility($booking_id,$damaged_only=0,$return_array=0)
    {
        $this->db->select('booking_room_facility.*, facility.name, facility.price,category.name as categoryName,room.room_no')
        ->from('booking_room_facility')
        ->join('category','category.id=booking_room_facility.room_type_id')
        ->join('room','room.id=booking_room_facility.room_id')
        ->join('facility','facility.id=booking_room_facility.facility_id')
        ->where('booking_room_facility.booking_id',$booking_id);
        if($damaged_only)
        {
            $this->db->where('booking_room_facility.damaged_status',1);
        }
        $q = $this->db->get();
        if($return_array)
        {
            return $q->result_array();
        }
        return $q->result();   
    }

    public function search_hotel($state, $city, $CheckIn, $CheckOut,$client_id=0,$filter=null){
        $date1 = date_create(date("Y-m-d", strtotime($CheckIn)));
        $date2 = date_create(date("Y-m-d"));
        $diff = date_diff($date1,$date2);
        $user_hotel = $this->site->getUserHotel();
        $this->db->select('hotel_master.*,state.stateName,city.DistrictName as cityName')
        ->from('hotel_master')
        ->join('city','city.DistCode=hotel_master.city','left')
        ->join('state','state.StCode=hotel_master.state','left')
        ->join('room_type','room_type.hotel_id=hotel_master.id','inner');
        //->where("booking_before_day >",$diff->days);
        if(count($user_hotel) > 0)
        {
            $this->db->where_in('hotel_master.id',$user_hotel);
        }
        if(!empty($client_id) && $client_id !=0)
        {
            $this->db->where('hotel_master.client_id',$client_id);
        }
        if(!empty($city))
        {
            $this->db->where(array('state'=>$state,'city'=>$city));
        }
        else{
            $this->db->where(array('state'=>$state));
        }
        if($filter && isset($filter) && !empty($filter['roomType'])){
            $this->db->where_in('room_type.room_type',$filter['roomType']);
        }
        $this->db->group_by('hotel_master.id');
        $this->db->where('status','Active');
        $hotels = $this->db->get()->result_array();
       // var_dump($hotels);die();
        $result = array();
        foreach ($hotels as $key => &$hotel) {
            $restriction_days = $this->Settings->advance_booking_days;
            //var_dump($restriction_days);
            if(!empty($hotel['booking_before_day']) && $hotel['booking_before_day'] > 0)
            {
                $restriction_days = $hotel['booking_before_day'];
            }
            //var_dump($diff,$restriction_days);
            if($diff->days > $restriction_days)
            {
                continue;
            }
            $categories = $this->availbleRoomsForHotel($hotel['id'],$CheckIn, $CheckOut);
            $urlArray = array(
                'hotel_id'=>$hotel['id'],
                'checkin'=>$CheckIn,
                'checkout'=>$CheckOut
            );
            $hotel['url'] = site_url('admin/booking/hotel?') . $this->helper->buildGetQuery($urlArray);
            $hotel['public_url'] = site_url('booking/hotel?') . $this->helper->buildGetQuery($urlArray);
            $hotel['categories']= $categories;
            if(count($categories) >0)
            {
                $allPriceRules = array_column($categories,'price_rule');

                $hotel['min_price'] = min(array_column($allPriceRules,"new_price"));
            }
            $hotel['hotel_images'] = $this->hotel_images($hotel['id']);
            $hotel['amenities'] = $this->get_hotel_amenities($hotel['id']);
            $hotel['client_details'] = $this->get_hotel_client($hotel['client_id']);
            $result[] = $hotel;
        }
        return $result;
    }
    public function get_hotel_client($client_id){
        return $this->db->get_where('client',array('id'=>$client_id))->row();
    }

    public function hotel_summary($hotel_id,$checkIn,$checkOut)
    {
        $checkinDate = date_create(date("Y-m-d", strtotime($checkIn)));
        $currentDate = date_create(date("Y-m-d"));
        $diff = date_diff($checkinDate,$currentDate);
        
        $hotel_detail=$this->get_hotel_details($hotel_id);
        $restriction_days = $this->Settings->advance_booking_days;
            //var_dump($restriction_days);
        if(!empty($hotel_detail['booking_before_day']) && $hotel_detail['booking_before_day'] > 0)
        {
            $restriction_days = $hotel_detail['booking_before_day'];
        }
            //var_dump($diff,$restriction_days);
            
        if($diff->days > $restriction_days)
        {
            $hotel = array(
                'error' => "advance_booking_error", 
                'hotel_detail'=>$hotel_detail,
                'advance_booking_day'=>$restriction_days
            );
            return $hotel;   
        }
        $hotel = array(
            'room_types' => $this->availbleRoomsForHotel($hotel_id,$checkIn,$checkOut,0,true),
            'hotel_images' => $this->hotel_images($hotel_id),
            'amenities' => $this->get_hotel_amenities($hotel_id),
            'hotel_detail'=>$hotel_detail,
            'room_count'=>$this->get_total_room_count($hotel_id)
        );

        if(count($hotel['room_types'])>0)
        {
            foreach($hotel['room_types'] as $category_id => &$category)
            {
                $category['category_detail'] = $this->get_category_detail($category_id,$hotel_id);
                $category['faclities'] = $this->get_facility_byCat($category_id);
            }
        }
        return $hotel;
    }

    public function getBookedRoomForHotel($hotel_id,$checkIn,$checkOut)
    {
        $this->db->select('booking_room.*')
        ->where("((date({$this->db->dbprefix('booking_room')}.from_date) between '$checkIn' and DATE_SUB('$checkOut', INTERVAL 1 DAY) or DATE_SUB(date({$this->db->dbprefix('booking_room')}.to_date), INTERVAL 1 DAY) between '$checkIn' and DATE_SUB('$checkOut', INTERVAL 1 DAY)) or ('$checkIn' between date({$this->db->dbprefix('booking_room')}.from_date) and DATE_SUB(date({$this->db->dbprefix('booking_room')}.to_date), INTERVAL 1 DAY)))")
        ->where('booking_room.hotel_id',$hotel_id)
        ->where('canceled',0)
        ->join('booking',"booking.id=booking_room.booking_id and booking.status not in ('CheckOut','Canceled','Rejected')");
        // ->where("booking.status not in ('CheckOut','Canceled','Rejected')");
        $bookedRoomForThisHotel = $this->db->get('booking_room')->result_array();
        //echo $this->db->last_query();var_dump($this->db->last_query(),$bookedRoomForThisHotel);die();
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
        ->select('room.id,room.room_no,room.status,MIN(mcs_room_type.parity) AS min_parity,(SELECT mcs_room_type.id FROM mcs_room_type WHERE mcs_room_type.room_id = mcs_room.id AND mcs_room_type.parity =(SELECT MIN(mcs_room_type.parity) FROM mcs_room_type WHERE mcs_room_type.room_id = mcs_room.id limit 1) limit 1) AS room_type_id,(SELECT room_type FROM `mcs_room_type` WHERE mcs_room_type.id=room_type_id limit 1)as category_id');
        if(!$include_blocked_room)
        {
            $this->db->where('status!=','Blocked');
        }
        if($category_id !=0)
        {
            $this->db->where('room_type.room_type',$category_id);
        }
        $this->db->where('room.status!=','Hold');
        $this->db->group_by('room.id');
        $availableRoomsForThisHotel = $this->db->get('room')->result_array();
        //var_dump($availableRoomsForThisHotel,$this->db->last_query());die();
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
                    $categories = &$params['categories'];
                    $priceRule = $params['priceRule'];
                    $category_id = $params['category_id'];
                    if($room['category_id']==$category_id)
                    {
                        $categories[$category_id]['price_rule'] = (array)$priceRule;
                        $categories[$category_id]['available_rooms'][] = $room;
                    }
                },$param);
            }
        }
        // var_dump(array_column($categories, 'available_rooms'));die();
        return $categories;
    }

    public function availbleRooms($hotel_id,$checkIn,$checkOut,$category_id=0,$include_blocked_room=false)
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
        ->select('room.id,room.room_no,room.status,MIN(mcs_room_type.parity) AS min_parity,(SELECT mcs_room_type.id FROM mcs_room_type WHERE mcs_room_type.room_id = mcs_room.id AND mcs_room_type.parity =(SELECT MIN(mcs_room_type.parity) FROM mcs_room_type WHERE mcs_room_type.room_id = mcs_room.id limit 1) limit 1) AS room_type_id,(SELECT room_type FROM `mcs_room_type` WHERE mcs_room_type.id=room_type_id limit 1)as category_id');
        if(!$include_blocked_room)
        {
            $this->db->where('status!=','Blocked');
        }
        if($category_id !=0)
        {
            $this->db->where('room_type.room_type',$category_id);
        }
        $this->db->where('room.status!=','Hold');
        $this->db->group_by('room.id');
        return $this->db->get('room')->result_array();
    }
   
    public function getAvailableRooms($client_id,$startDate, $endDate)
    {
        // var_dump($startDate,$endDate);die();
        $q = $this->db->get_where('hotel_master',array('client_id'=>$client_id));
        $hotels = $q->result();
        foreach($hotels as $hotel)
        {
            $hotel->available_rooms = $this->availbleRooms($hotel->id,$startDate, $endDate);
        }
        return $hotels;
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
    public function get_category_detail($cat_id,$hotel_id=0)
    {
        $this->db->from('category')
        ->where('category.id', $cat_id);
        if($hotel_id!=0)
        {
            $this->db->join("hotel_category","hotel_category.cat_id=category.id and hotel_category.hotel_id=$hotel_id",'left')
            ->select('category.*,hotel_category.id as hotel_category_id,hotel_category.price,adult_capacity,child_capacity,hotel_category.shareholder_price,hotel_category.staff_price');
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
        $username = strtolower($additional_data['first_name']) . rand(1000, 9999);
        $email = $additional_data['email'];
        $password = $this->random_strings(8);
        $notify = FALSE;
        $additional_data['group_id'] = $this->site->getGroupByName('member')->id;
        $additional_data['department_id']=0;
        $additional_data['client_id'] = $this->session->userdata('client_id')?$this->helper->decrypt_sha1($this->session->userdata('client_id')):0;
       
        $active = 1;
        if($this->check_userName($username)){
            $user_id = $this->ion_auth->register($username, $password, $email, $additional_data, $active, $notify);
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
        ->from('users');
        $q=$this->db->get();
        return $q->result();
    }
    public function insert_extra_expances($data){
        $this->db->insert_batch('booking_extra_expances',$data);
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
    
    public function get_room_details_by_get_data($room_types,$user=null){
        arsort($room_types);
        // var_dump($room_types,$user);die();
        $data = array();
        $rooms_list = array();
        foreach ($room_types as $room_types_key => $room_types_value) {
            //var_dump($room_types_value);
            $data[$room_types_key] = new stdClass();
            $data[$room_types_key]->category_id = $room_types_value['category_id'];
            $price = 0;
            if($user != null)
            {
                //var_dump($this->site->isShareholderUser($user));die();
                if($this->site->isShareholderUser($user) && $user->is_employee)
                {
                    $price = $room_types_value['shareholder_price'] < $room_types_value['staff_price'] ? $room_types_value['shareholder_price'] : $room_types_value['staff_price'];
                    
                }
                elseif($this->site->isShareholderUser($user))
                {
                    $price = $room_types_value['shareholder_price'];
                }
                elseif($user->is_employee)
                {
                    $price = $room_types_value['staff_price'];   
                }
            }
            if(!empty($price) && $price != 0)
            {
                $room_types_value['price'] = $price;
            }

            $data[$room_types_key]->price = $room_types_value['price'];
            $data[$room_types_key]->roomCount = $room_types_value['roomCount'];
            $data[$room_types_key]->categoryname= $room_types_value['name'];
            $data[$room_types_key]->total_room_price = $room_types_value['price'] * $room_types_value['roomCount'];
            $available_rooms = unserialize($room_types_value['available_rooms']);
            //var_dump($available_rooms);
                foreach ($available_rooms as $available_rooms_key => $available_rooms_value) {
                    $rooms_list[$available_rooms_key] = new stdClass();
                    $rooms_list[$available_rooms_key]->room_id = $available_rooms_value['id'];
                    $rooms_list[$available_rooms_key]->room_no = $available_rooms_value['room_no'];
                    $rooms_list[$available_rooms_key]->status = $available_rooms_value['status'];
                }
            $data[$room_types_key]->room = $rooms_list;
            $rooms_list = array();
            //var_dump($data[$room_types_key]->room);
        }
        //var_dump($data);
        return $data;
    }
    public function select_tax($hotel_id = 0){
        //var_dump($hotel_id);die();
        $this->db->where('hotel_id',$hotel_id);
        //->or_where('hotel_id',0);
        $query = $this->db->get('other_charges');
        $result = $query->result();
        if(count($result) == 0)
        {
            $q = $this->db->get_where('other_charges',array('hotel_id'=>0));
            return $q->result();
        }
        return $result;
    }
    public function get_all_expenses($like){
        $this->db->select('*')
        ->from('booking_extra_expances')
        ->like('description',$like,'after');
        $q=$this->db->get();
        return $q->result();
    }
    public function incomplete_payment($user_data,$payment,$gross_amount,$booking_id){
        if($user_data!=''){
            if($this->db->insert('booking_payment',$payment)){
                if($payment['pay_amount']!=$gross_amount){
                    $bookingdata['status'] ="Hold";
                }else{
                    $bookingdata['status'] ="Booked";
                }
                $this->db->update('booking',$bookingdata,array('id'=>$booking_id));
                $return_data = array(
                    'error' => 0,
                    'booking_id' => $booking_id , 
                );
                return $return_data;
            }
        }
    }
    public function booking($userdata,$booking,$booking_room_data,$kyc=array()){
        if(!empty($userdata['user_id'])){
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
                    //insert kyc detail
                    if(!empty($kyc)){
                        $kyc['booking_id'] = $booking_id_data['booking_id'];
                        $this->db->insert('booking_kyc',$kyc);
                    }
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

                        $data_result = array(
                            'user_id' => $user_id,
                            'amount' => $booking['pay_amount'] ,
                            'order_id' => $booking_id_data['order_id'],
                            'payment_method' => $booking['payment_mode'], 
                            'booking_id' => $booking_id_data['booking_id'] ,
                            'client_id' => $booking_id_data['client_id']
                        );
                        return $data_result;
                    }
                }
            }
        }
        return true;
    }

    public function add_booking($userdata,$booking,$booking_room_data,$kyc=array()){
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
                    //insert kyc detail
                    if(!empty($kyc)){
                        $kyc['booking_id'] = $booking_id_data['booking_id'];
                        $this->db->insert('booking_kyc',$kyc);
                    }
                    return $booking_id_data['booking_id'];
                }
            }
        }
        return 0;
    }


    
    public function _booking($bookingdata,$user_id){
        $client_id = $this->get_hotel_details($bookingdata['hotel_id'],1);
        $bookingdata['from_date']=$bookingdata['from_date']." ".$client_id->checkin_time;
        $bookingdata['to_date']=$bookingdata['to_date']." ".$client_id->checkout_time;
        $bookingdata['client_id'] = $client_id->client_id;
        $bookingdata['create_by'] = $this->session->userdata('user_id');
        $bookingdata['update_by'] = $this->session->userdata('user_id');
        $bookingdata['user_id'] = $user_id;
        $bookingdata['order_id'] = $this->random_strings(5).strtotime(date('Y-m-d H:i:s'));
        //$bookingdata['gross_amount'] = $bookingdata['gross_amount'];
        //var_dump($bookingdata,empty($bookingdata['status']));die();
        if(empty($bookingdata['status']))
        {
            if($bookingdata['payment_mode']=="cash"){
                if($bookingdata['pay_amount']!=$bookingdata['gross_amount']){
                    $bookingdata['status'] ="Hold";
                }else{
                    $bookingdata['status'] ="Booked";
                }
            }else{
                $bookingdata['status'] = "Incomplete";
            }
        }
        //unset($bookingdata['payment_mode']);
        unset($bookingdata['pay_amount']);
        $this->db->insert('booking',$bookingdata);
        $booking_id = $this->db->insert_id();
        $data = array(
            'order_id' => $bookingdata['order_id'] , 
            'booking_id' => $booking_id , 
            'client_id' => $client_id->client_id
        );
        return $data;
    }
    public function _booking_room($booking_id,$bookingroomdata){
        $client_id = $this->get_hotel_details($bookingroomdata[0]['hotel_id'],1);
        $booking_room = array();
        $facility_data = array();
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
                'create_date'   => $bookingroomdata_value['create_date'] ,
                'create_by'     => $this->session->userdata('user_id') ,
                'update_date'   => $bookingroomdata_value['update_date'] ,
                'update_by'     => $this->session->userdata('user_id'),
                'caution_money'=> $bookingroomdata_value['caution_money'],
                'gst_value'=> $bookingroomdata_value['gst_value'],
                'gst_rate'=> $bookingroomdata_value['gst_rate'],
                'client_id'     => $client_id->client_id , 
            );
            $faclities = $this->get_facility_byCat($bookingroomdata_value['room_type']);
            //var_dump($faclities);die();
            foreach ($faclities as $facility) {
                $facility_data[] = array(
                    'booking_id' => $booking_id,
                    'facility_id'=> $facility['facility_id'],
                    'room_id'    => $bookingroomdata_value['room_id'],
                    'room_type_id'=> $bookingroomdata_value['room_type'],
                    'rate' => $facility['price'],
                    'create_date'=>date('Y-m-d')
                );
            }

        }
        $this->db->insert_batch('booking_room',$booking_room);
        if($facility_data && count($facility_data) > 0)
        {
            $this->db->insert_batch('booking_room_facility',$facility_data);
        }
        return true;
    }
    public function get_client_detail($id){
        $this->db->select('*')
        ->from('client')
        ->where('id',$id);
        $q=$this->db->get();
        return $q->row();
    }
    public function get_booking_detail_by_order_id($order_id){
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
        $booking_dtl=$this->get_booking_detail_by_order_id($oder_id[0]);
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
            // $total_paid_amnt+=$this->input->post('TXNAMOUNT');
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

    public function updateBookingStatus($booking_id,$status,$full_refund = false)
    {
        // var_dump($booking_id,$status); die();
        $this->db->trans_begin();
        //$booking = $this->db->get_where('booking')
        $where = array("booking_id"=>$booking_id,'canceled'=>0);
        $toUpdate = array('canceled'=>($status=="Canceled"?1:0));
        if($this->db->update('booking_room',$toUpdate,$where))
        {
            $this->db->update('booking',array('status'=>$status),array('id'=>$booking_id));
        }
       
        if ($this->db->trans_status() === FALSE)
        {
            $this->db->trans_rollback();
        }
        else
        {
            $this->db->trans_commit();
            if($status == "Canceled")
            {
                $this->db->where(array('booking_id'=>$booking_id,'payment_mode'=>'razorpay','failed'=>0,'refund_status'=>'np'))
                ->order_by('id','desc')
                ->limit(1);
                $payment = $this->db->get('booking_payment')->row();
                if($payment)
                {
                    $this->load->library('Razor');
                    $client_dtl=$this->Booking_Model->get_client_detail($this->Client_id);
                    $refund = array();
                    if($full_refund)
                    {
                        $refund = $this->razor->fullRefund($client_dtl->razorpay_dataKey,$client_dtl->razorpay_secret_key,$payment->transaction_id);
                        
                        //var_dump($refund);die();
                    }
                    else
                    {
                        $booking = $this->db->get_where('booking',array('id'=>$booking_id))->row();
                        if($booking)
                        {
                            $refund = $this->razor->refund($client_dtl->razorpay_dataKey,$client_dtl->razorpay_secret_key,($booking->sd)*100,$payment->transaction_id);
                            //var_dump($refund);die();
                        }
                    }
                    if(!empty($refund) && isset($refund['id']) && isset($refund['status']) && $refund['status'] == 'processed')
                    {
                        $refund_data = array(
                            'refund_status' => $full_refund ? 'full refund processed' : 'sd refund processed',
                            'refund_amount' => ($refund['amount'])/100,
                            'refund_id'     => $refund['id']
                        );
                        $this->db->update('booking_payment',$refund_data,array('transaction_id'=>$refund['payment_id']));
                        $this->session->set_flashdata('warning','Refund of '.$this->sma->formatMoney(($refund['amount'])/100).' processed successfully.');
                    }
                }

            }
            return true;
        }
        
        return false;
    }
    public function razorpapy_transaction_control(){
        $booking_dtl=$this->get_booking_detail_by_order_id($this->input->post('order_id'));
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
            // $total_paid_amnt+=$this->input->post('amount');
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
    
    public function get_booking_detail($booking_id){
        $this->db->select('*')
        ->from('booking')
        ->where('id',$booking_id);
        $q=$this->db->get();
        return $q->row();
    }
    public function getBookedRoomByBookingId($booking_id,$return_array=false){
        $this->db->select('*,count(room_type) as n_o_r,GROUP_CONCAT(room_no) AS room_nos')
        ->from('booking_room')
        ->join('category','category.id=booking_room.room_type','left')
        ->join('room','room.id=booking_room.room_id','left')
        ->where('booking_id',$booking_id)
        ->where('canceled',0)
        ->group_by('room_type');
        $q=$this->db->get();
        if($return_array)
        {
            return $q->result_array();
        }
        return $q->result();
    }

    public function getBookedRoomNos($booking_id, $return_array=false)
    {
        $this->db->select('booking_room.*,room.room_no')
        ->from('booking_room')
        ->join('room','booking_room.room_id=room.id and booking_room.hotel_id=room.hotel_id')
        ->where('booking_id',$booking_id)
        ->where('canceled',0);
        $q=$this->db->get();
        if($return_array)
        {
            return $q->result_array();
        }
        return $q->result();
    }
    public function getBookingRooms($booking_id)
    {
        $this->db->select('booking_room.*,category.name,room.room_no')
        ->from('booking_room')
        ->join('category','category.id=booking_room.room_type','left')
        ->join('room','room.id=booking_room.room_id','left')
        ->where('booking_id',$booking_id)
        ->where('canceled',0);
        
        $q=$this->db->get();
        //echo $this->db->last_query();die();
        return $q->result();   
    }
    public function getCanceledRoomByBookingId($booking_id){
        $this->db->select('*')
        ->from('booking_room')
        
        ->join('category','category.id=booking_room.room_type','left')
        ->join('room','room.id=booking_room.room_id','left')
        ->where('booking_id',$booking_id)
        ->where('canceled',1);
        $q=$this->db->get();
        return $q->result();
    }
    public function get_hotels_for_booking_list(){
        
        if($this->session->userdata('group_id')=='6'){
            $this->db->select('*')
            ->from('users')
            ->where('id',$this->session->userdata('user_id'));
            $q=$this->db->get();
            $hotel_id=$q->row()->hotel_id;
            
        }
        $this->db->select('*')
        ->from('hotel_master')
        ->where('client_id',$this->Client_id);
        if($this->session->userdata('group_id')=='6'){
            $this->db->where('hotel_id',$hotel_id);
        }
        $query=$this->db->get();
        return $query->result();
        
    }
    public function booking_due_pay($booking_id,$data){
        $booking_result = $this->get_booking_detail($booking_id);
        if($data['payment_mode']=="cash"){
            $payment = array(
                'booking_id' => $booking_id , 
                'amount' => $data['amount'],
                'payment_mode' => $data['payment_mode'],
                'create_by' => $this->session->userdata("user_id"),
                'create_date' => date('Y-m-d H:i:s'),
                'update_by' => $this->session->userdata('user_id'),
            );
            $this->db->insert('booking_payment',$payment);
            $return_data = array(
                'error' => 0,
                'booking_id' => $booking_id , 
            );
            return $return_data;
        }else{
            $data_result = array(
                'user_id' => $booking_result->user_id,
                'amount' => $data['amount'] ,
                'order_id' => $booking_result->order_id,
                'payment_method' => $data['payment_mode'], 
                'booking_id' => $booking_id ,
            );
            return $data_result;
        }
    }
    public function get_user_booking($user_id){
        $this->db->select("*,booking.id as booking_id, (select image from {$this->db->dbprefix('hotel_image')} where {$this->db->dbprefix('hotel_image')}.hotel_id={$this->db->dbprefix('booking')}.hotel_id limit 1) as image")
        ->from('booking')
        ->join('hotel_master','hotel_master.id=booking.hotel_id','left')
        ->join('state','state.StCode=hotel_master.state','left')
        ->join('city','city.DistCode=hotel_master.city','left')
        ->where('user_id',$user_id);
        $q=$this->db->get();
        return $q->result();
    }
    public function get_total_person_of_booking_rooms($id){
        $query = $this->db->query('SELECT *,mcs_booking_room.hotel_id as hotel_id,SUM(adult_capacity) AS adult,SUM(child_capacity) AS child,(SUM(adult_capacity) + SUM(child_capacity)) AS total_person,(select sum(amount) from mcs_booking_payment where booking_id='.$id.') as total_pay_amount FROM `mcs_booking_room` LEFT JOIN mcs_booking ON mcs_booking.id = mcs_booking_room.booking_id LEFT JOIN mcs_hotel_category ON mcs_hotel_category.hotel_id = mcs_booking_room.hotel_id LEFT JOIN `mcs_hotel_master` ON `mcs_booking_room`.`hotel_id` = `mcs_hotel_master`.`id` LEFT JOIN `mcs_city` ON `mcs_hotel_master`.`city` = `mcs_city`.`DistCode` LEFT JOIN `mcs_state` ON `mcs_hotel_master`.`state` = `mcs_state`.`StCode` LEFT JOIN `mcs_users` ON `mcs_booking`.`user_id` = `mcs_users`.`id` WHERE booking_id = '.$id.' AND mcs_booking_room.room_type = mcs_hotel_category.cat_id')->row();
        $query->image = $this->db->get_where('hotel_image',array('hotel_id'=>$query->hotel_id))->row_array();
        return $query;
    }
    public function insert_checkin_details($checkin_date,$booking_id,$data){
        if($this->db->update('booking_room',array('checkin_time'=>$checkin_date),array('booking_id'=>$booking_id)))
        {
            $this->db->update('booking',array('status'=>'CheckIn','update_date'=>$checkin_date),array('id'=>$booking_id));
            $this->db->insert_batch('checkin_details',$data);
            return true;
        }
    }
    public function select_booking_checkin_detail_by_id($id){
        $query = $this->db->get_where('checkin_details',array('booking_id'=>$id))->result();
        return $query;
    }
    public function select_extra_exp_detail_by_id($id){
        $this->db->select('booking_extra_expances.id as id,booking_id,room_id,description,total_amount,booking_extra_expances.create_by as create_by,booking_extra_expances.create_date as create_date,booking_extra_expances.client_id as client_id,rate,gst,quantity,order_date,booking_extra_expances.update_by as update_by,booking_extra_expances.update_date as update_date,room_no')
        ->from('booking_extra_expances')
        ->join('room','booking_extra_expances.room_id=room.id')
        ->where('booking_id',$id);
        $query = $this->db->get()->result();
        return $query;
    }
    public function select_room_by_booking_id($id){
        $this->db->select('room.id as id,room_no')
        ->from('booking_room')
        ->join('room','booking_room.room_id=room.id')
        ->where('booking_id',$id);
        $query = $this->db->get()->result();
        return $query;
    }
    public function get_room_details_by_booking_id($id){
        $this->db->select('booking_room.id as id,booking_id,from_date,to_date,hotel_name,room_no,name as room_type,rate,booking_room.checkin_time as checkin_time,booking_room.checkout_time as checkout_time,canceled,booking_room.client_id as client_id,booking_room.create_date as create_date,booking_room.create_by as create_by,booking_room.update_date as update_date,booking_room.update_by as update_by,hotel_master.checkin_time as hotel_checkin_time,hotel_master.checkout_time as hotel_checkout_time')
        ->from('booking_room')
        ->join('hotel_master','booking_room.hotel_id=hotel_master.id')
        ->join('category','booking_room.room_type=category.id','left')
        ->join('room','booking_room.room_id=room.id','left')
        ->where('booking_id',$id);
        $query = $this->db->get()->result();
        return $query;
    }
    public function pay_and_checkout($booking_id,$booking_room,$payment){
        $this->db->update('booking',array('status'=>'CheckOut','update_date'=>date('Y-m-d H:i:s')),array('id'=>$booking_id));
        if($this->db->affected_rows()>0){
            $update_room = $this->update_room_checkout($booking_id,$booking_room);
            if($update_room>0){
                if($payment['amount']>0){
                    $this->insert_payment($payment);
                    return true;
                }
                return true;
            }
        }else{
            return false;
        }
    }
    public function update_room_checkout($booking_id,$booking_room,$payment){
        $this->db->update('booking_room',$booking_room,array('booking_id'=>$booking_id));
        return $this->db->affected_rows();
    }
    public function insert_payment($payment){
        $this->db->insert('booking_payment',$payment);
        return true;
    }
    public function select_extra_expenses_by_id($id,$booking_id){
        $query = $this->db->get_where('booking_extra_expances',array('id'=>$id,'booking_id'=>$booking_id))->row();
        return $query;
    }
    public function update_extra_expances($data,$id,$booking_id){
        $this->db->update('booking_extra_expances',$data,array('id'=>$id,'booking_id'=>$booking_id));
        return true;
    }

    public function toggle_booking_facility($id)
    {
        $this->db->set('damaged_status','!damaged_status',false)->where('id',$id);
        if($this->db->update('booking_room_facility'))
        {
            //echo $this->db->last_query();
            return true;
        }
        return false;
    }

    public function adjust_caution_money($data)
    {
        if($this->db->insert('caution_money',$data))
        {
            return true;
        }
        return false;
    }

    public function get_caution_money_data($id)
    {
        $q = $this->db->get_where('caution_money',array('booking_id'=>$id));
        return $q->row();
    }

    public function get_kyc_detail($booking_id)
    {
        $q = $this->db->get_where('booking_kyc',array('booking_id'=>$booking_id));
        return $q->row();
    }


    public function getCashBookings()
    {
        $this->db->where('payment_mode','cash')
        ->where('transfer_to_bank',0)
        ->where_not_in('status',array('Waiting for approval','Rejected','Incomplete'));
        $q = $this->db->get('booking');
        return $q->result_array();
    }

    public function rescheduleBooking($booking_detail,$checkin,$checkout)
    {
        $checkin = $this->sma->toDbDate($checkin);
        $checkout = $this->sma->toDbDate($checkout);
        // var_dump($checkin,$checkout);die();
        $rooms=$this->Booking_Model->getBookedRoomNos($booking_detail->id);
        $hotel = $this->Booking_Model->hotel_summary($booking_detail->hotel_id, $checkin, $checkout);
        //var_dump($hotel);die();
        $available_rooms = array();
        $i=0;
        foreach ($hotel['room_types'] as $hotel_key => $hotel_value) {
            foreach ($hotel_value['available_rooms'] as $available_rooms_key => $available_rooms_value) {
                $available_rooms[$hotel_key][]=$available_rooms_value['id'];
                $i++;
            }
        }
        $booking_room_data=array();
        $facility_data = array();
        $all_ok = true;
        // var_dump($available_rooms,$rooms);
        foreach ($rooms as $room) {
            if(isset($available_rooms[$room->room_type]) and count($available_rooms[$room->room_type]) > 0)
            {
                $room_data = array(
                    'room_type' => $room->room_type,
                    // 'room_id'   => in_array($room->room_id, $available_rooms[$room->room_type]) ? $room->room_id : $available_rooms[$room->room_type][0],
                    'booking_id' =>  $booking_detail->id,
                    'from_date' =>  $checkin . " ". $hotel['hotel_detail']['checkin_time'],
                    'to_date' => $checkout . " " . $hotel['hotel_detail']['checkout_time'],
                    'hotel_id' =>  $booking_detail->hotel_id ,
                    'rate' => $room->rate,
                    'caution_money' =>  $room->caution_money, 
                    'gst_rate' =>  $room->gst_rate, 
                    'gst_value' =>  $room->gst_value,
                    'client_id' =>  $room->client_id ,
                    'create_date' => $room->create_date, 
                    'create_by' =>  $room->create_by, 
                    'update_date' => date("Y-m-d H:i:s"),
                    'update_by' =>  $this->session->userdata('user_id')
                );
                if(($room_key = array_search($room->room_id, $available_rooms[$room->room_type])) !== false)
                {
                    $room_data['room_id'] = $room->room_id;
                    unset($available_rooms[$room->room_type][$room_key]);
                }
                else
                {
                    $first_key = array_keys($available_rooms[$room->room_type])[0];
                    //var_dump($first_key);
                    $room_data['room_id'] = $available_rooms[$room->room_type][$first_key];
                    unset($available_rooms[$room->room_type][$first_key]);
                }
                //var_dump($available_rooms);
                $booking_room_data[] = $room_data;
                $faclities = $this->get_facility_byCat($room->room_type);
               
                foreach ($faclities as $facility) {
                    $facility_data[] = array(
                        'booking_id' => $booking_detail->id,
                        'facility_id'=> $facility['facility_id'],
                        'room_id'    => $room_data['room_id'],
                        'room_type_id'=> $room_data['room_type'],
                        'rate' => $facility['price'],
                        'create_date'=>date('Y-m-d')
                    );
                }
                // unset($available_rooms[$room->room_type][0]);
            }else
            {
                $all_ok = false;
                break;
            }
        }
        //die();
        if($all_ok)
        {
            $this->db->trans_begin();
            $update_data = array(
                'status'            => 'Waiting for approval',
                'update_date'       => date("Y-m-d H:i:s"),
                'update_by'         => $this->session->userdata('user_id'),
                'approval_reason'   => 'Rescheduling',
                'from_date'         => $checkin . " ". $hotel['hotel_detail']['checkin_time'],
                'to_date'           => $checkout . " " . $hotel['hotel_detail']['checkout_time']
            );
            //var_dump($booking_detail,$update_data,$booking_room_data,$facility_data);die();
            $this->db->update('booking',$update_data,array('id'=>$booking_detail->id));
            $this->db->update('booking_room',array('canceled'=>1),array('booking_id'=>$booking_detail->id));
            $this->db->delete('booking_room_facility',array('booking_id'=>$booking_detail->id));
            $this->db->insert_batch('booking_room',$booking_room_data);
            if($facility_data && count($facility_data) > 0)
            {
                $this->db->insert_batch('booking_room_facility',$facility_data);
            }

            
            
            if ($this->db->trans_status() === FALSE)
            {
                    $this->db->trans_rollback();
            }
            else
            {
                    $this->db->trans_commit();
                    return true;
            }
            $this->session->set_flashdata('error','Something went wrong!!!');
            return false;
        }
        $this->session->set_flashdata('error','Rooms are not available. Please try another date.');
        return false;
    }
}
