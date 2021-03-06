<?php defined('BASEPATH') OR exit('No direct script access allowed');
//ini_set('display_errors',0);
class Site extends CI_Model
{

    public function __construct() {
        parent::__construct();
    }

    public function get_setting() {
        $q = $this->db->get('settings');
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function getDateFormat($id) {
        $q = $this->db->get_where('date_format', array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function getAllCompanies($group_name, $uid = null) {
        if($uid)
        {
            $this->db->where_in('user_id',$uid);
        }
        $q = $this->db->get_where('companies', array('group_name' => $group_name));
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function getCompanyByID($id) {
        $q = $this->db->get_where('companies', array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function get_contact_details()
    {
        return $this->db->get('contacts')->result();
        
    }

    public function getUser($id = NULL) {
        if (!$id) {
            $id = $this->session->userdata('user_id');
        }
        $this->db->select("users.*,users.id as user_id,users.state as stateName,users.city as cityName,groups.name as groupName,concat({$this->db->dbprefix("users")}.first_name,' ',{$this->db->dbprefix("users")}.last_name) as fullName")
        ->join('groups','groups.id=users.group_id','left');
        
        $q = $this->db->get_where('users', array('users.id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }
    public function isShareholderUser($user)
    {
        if(isset($user->is_shareholder) && $user->is_shareholder &&  !empty($user->share_account_no))
        {
            return true;
        }
        return false;
    }
    public function searchUser($term,$limit = 10) {
        
        $this->db->select("users.*,users.id as user_id,users.state as stateName,users.city as cityName,groups.name as groupName,concat({$this->db->dbprefix("users")}.first_name,' ',ifnull({$this->db->dbprefix("users")}.last_name,'')) as fullName")
        ->join('groups','groups.id=users.group_id','left');
        
        $this->db->like('first_name',$term, 'after')
        ->or_like('last_name',$term,'after')
        ->or_like('phone',$term)
        ->or_where('share_account_no',$term)
        ->or_where('pf_no',$term)
        ->or_where('email',$term)
        ->limit($limit)
        ->from('users');

        $q = $this->db->get();
        //var_dump($q->result());die();
        $result = array();
        foreach ($q->result() as $row) {
            $text = $row->fullName;
            $text = ($row->is_management ? "(M) ": "") . $text;
            $text .= (!empty($row->phone) ? ", (P)$row->phone" : "");
            $text .= (!empty($row->pf_no) ? ", (PF)$row->pf_no" : "");
            $text .= (!empty($row->share_account_no) ? ", (SA)$row->share_account_no" : "");
            $result[] = array(
                'id' => $row->id,
                'text' => $text
            );
        }

       
        return $result;
    }
     public function getUserall($id = NULL) {
        
        $this->db->select("users.id as id , first_name, last_name, email,phone,concat(" . $this->db->dbprefix('groups') . ".description,if(".$this->db->dbprefix('users').".id=".ROOT_ADMIN_ID.",' | Site Admin','')) as name, active")
            ->from("users")
            ->join('groups', 'users.group_id=groups.id', 'left')
            ->group_by('users.id');
        $q= $this->db->get();
        // print_r("<pre>");
        // print_r($q->result());
        // die();
        // $q = $this->db->get_where('users', array('users.id' => $id), 1);
        // if ($q->num_rows() > 0) {
            // return $q->row();
        // }

        return $q->result();
    }
    public function getUserName($id=NULL)   
    {
        $row = $this->getUser($id);
        if($row)
            return $row->first_name . ' '. $row->last_name . ' (' . $row->department_name . ')';
        return false;
    }
   public function getUserByDepartment($id = NULL, $output = TRUE) {
        if ($id) {
            $this->db->where('department_id',$id);
        }
        $q = $this->db->get_where('users',array('users.id !='=>$this->session->userdata('user_id')));
        if ($q->num_rows() > 0) {
            if($output)
                return $q->result_array();
            else
                return $q->result();
        }
        return FALSE;
    }
    public function modal_js() {
        return '<script type="text/javascript">' . file_get_contents($this->data['assets'] . 'js/modal.js') . '</script>';
    }

    public function getReference($field) {

        
        $q = $this->db->get_where('order_ref', array('client_id' => $this->Client_id), 1); 
        if ($q->num_rows() > 0) {
            $ref = $q->row();
            switch ($field) {
                case 'purchase':
                    $prefix = $this->Settings->purchase_prefix;
                    // $ref_no = $ref->purchase;
                    break;
                case 'sale':
                    $prefix = $this->Settings->sales_prefix;
                    // $ref_no = $ref->sale;
                    break;
                default:
                    // $ref_no = '';
                    $prefix ='';
            }

            $ref_no = (!empty($prefix)) ? $prefix . '/' : '';

            //$year = date('Y');

            if ($this->Settings->reference_format == 1) {

                $ref_no .= date('Y') . "/" . sprintf("%04s", $ref->{$field});

            } elseif ($this->Settings->reference_format == 2) {

                $ref_no .= date('Y') . "/" . date('m') . "/" . sprintf("%04s", $ref->{$field});

                //$ref_no .= date('Y') . "/" . sprintf("%04s", $ref->{$field});

            } elseif ($this->Settings->reference_format == 3) {

                $ref_no .= sprintf("%04s", $ref->{$field});

            } else {

                $ref_no .= $this->getRandomReference();

            }



            return $ref_no;
        }
        return FALSE;
    }


    
    public function updateReference($field) {
       
        $q = $this->db->get_where('order_ref', array('client_id' => $this->Client_id), 1);
        if ($q->num_rows() > 0) {
            $ref = $q->row();
            $this->db->update('order_ref', array($field => $ref->{$field} + 1), array('client_id' => $this->Client_id));
            return TRUE;
        }
        return FALSE;
    }
    public function getRandomReference($len = 12) {
        $result = '';
        for ($i = 0; $i < $len; $i++) {
            $result .= mt_rand(0, 9);
        }

        // if ($this->getSaleByReference($result)) {
        //     $this->getRandomReference();
        // }

        return $result;
    }

    public function checkPermissions() {
        $q = $this->db->get_where('permissions', array('user_id' => $this->session->userdata('user_id')), 1);
        if ($q->num_rows() > 0) {
            return $q->result_array();
        }
        return FALSE;
    }

    public function getNotifications() {
        $date = date('Y-m-d H:i:s', time());
        $this->db->where("from_date <=", $date);
        $this->db->where("till_date >=", $date);
        // if (!$this->Owner) {
        //     if ($this->Supplier) {
        //         $this->db->where('scope', 4);
        //     } elseif ($this->Customer) {
        //         $this->db->where('scope', 1)->or_where('scope', 3);
        //     } elseif (!$this->Customer && !$this->Supplier) {
        //         $this->db->where('scope', 2)->or_where('scope', 3);
        //     }
        // }
        $q = $this->db->get("notifications");
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
    }

    public function getUpcomingEvents() {
        $dt = date('Y-m-d');
        $this->db->where('start >=', $dt)->order_by('start')->limit(5);
        if ($this->Settings->restrict_calendar) {
            $this->db->where('user_id', $this->session->userdata('user_id'));
        }

        $q = $this->db->get('calendar');

        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function getUserGroup($user_id = false) {
        if (!$user_id) {
            $user_id = $this->session->userdata('user_id');
        }
        $group_id = $this->getUserGroupID($user_id);
        $q = $this->db->get_where('groups', array('id' => $group_id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function getGroups($onlyCustom = false)
    {
        if($onlyCustom)
            $this->db->where('inbuilt',0);
        $q = $this->db->get('groups');
        return $q->result();
    }

    public function getGroupByName($group_name)
    {
        $q = $this->db->get_where('groups',array('name'=>$group_name));
        return $q->row();
    }

    public function allGroupPermission()
    {
        $this->db->select('groups.name,groups.description,groups.id as group_id,menu.menu_name,menu.id as menu_id,submenu.submenu_id,submenu.submenu_name')
        ->from('groups')
        ->join('group_permission','group_permission.group_id=groups.id','left')
        ->join('menu','group_permission.menu_id=menu.id','left')
        ->join('submenu','group_permission.submenu_id=submenu.submenu_id and group_permission.menu_id=submenu.menu_id','left')
        ->where('groups.deleted',0);
        //echo $this->db->get_compiled_select();die();
        $q = $this->db->get();
        return $q->result();
    }

    public function getUserHotels($id)
    {
        $q = $this->db->get_where('user_hotel',array('user_id'=>$id));
        $hotels = array();
        foreach($q->result() as $hotel)
        {
            $hotels[] = $hotel->hotel_id;
        }
        return $hotels;
    }

    public function getUserGroupID($user_id = false) {
        $user = $this->getUser($user_id);
        return $user->group_id;
    }

    // to get visitors by name, or mobile, or email
    function getVisitors($term=null)
    {
        if($term)
            $this->db->like('name',$term,'after')->or_like('mobile',$term,'after')->or_like('email',$term,'after');
        $q = $this->db->get('visitors');
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    function getVisitorById($id)
    {
        $q = $this->db->get_where('visitors',array('id'=>$id),1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    function addVisitor($data)
    {
        if($this->db->insert('visitors',$data))
        {
            return $this->db->insert_id();
        }
        return FALSE;
    }

    function updateVisitor($data,$id)
    {
        if($this->db->update('visitors',$data,array('id'=>$id)))
        {
            return TRUE;
        }
        return FALSE;
    }
    function checkVisitor($data)
    {
        $q = $this->db->get_where('visitors',array('name'=>$data['name'],'mobile'=>$data['mobile']),1);
        if($q->num_rows() > 0)
        {
            $row = $q->row();
            if($data['email'] && $row->email != $data['email'])
                $this->db->update('visitors',array('email'=>$data['email']),array('id'=>$row->id));
            return $row->id;
        }else{
            return $this->addVisitor($data);
        }
    }
    

    function getDocumentTypes($id=null)
    {
        if($id)
            $this->db->where('id',$id)->limit(1);
        $q = $this->db->get('document_types');
        if($q->num_rows() > 0){
            if($q->num_rows() > 1)
            {
                foreach ($q->result() as $row) {
                    $data[] = $row;
                }
                return $data;
            }
            return $q->row();
        }
        return FALSE;
    }

    function getDocumentTypesByCode($code)
    {
        $q = $this->db->get_where('document_types',array('code'=>$code),1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }
    function get_menu_dlt() 
    {
        $this->db->select()
        ->where('active',1)
        ->from('menu');
        $menu = $this->db->get();
        foreach ($menu->result() as $key => $menu_val) {
            $data[]=$menu_val;
            $this->db->select()
            ->from('submenu')
            ->where('menu_id',$menu_val->id)
            ->where("status","Not_Action")
            ->where("active",1)
            ->order_by('menu_order','asc');
            $sub_menu = $this->db->get();
            $menu_val->child =$sub_menu->result();
        }
        return $data;
        if($this->session->userdata('group_id')==1)
        {
            $this->db->select()
            ->where('active',1)
            ->from('menu');
            $menu = $this->db->get();
            foreach ($menu->result() as $key => $menu_val) {
                $data[]=$menu_val;
                $this->db->select()
                ->from('submenu')
                ->where('menu_id',$menu_val->id)
                ->where("status","Not_Action")
                ->where("active",1)
                ->order_by('menu_order','asc');
                $sub_menu = $this->db->get();
                $menu_val->child =$sub_menu->result();
            }
            return $data;
        }
        else
        {
            $this->db->select()
            ->from('permissions')
            ->where('user_id',$this->session->userdata('user_id'));
            $query = $this->db->get()->result();
            foreach ($query as $key => $permission_menu) 
            {
                if($permission_menu->submenu_id==0)
                {
                    $this->db->select()
                    ->from("menu")
                    ->where('id',$permission_menu->menu_id);
                    $menu = $this->db->get()->result();
                    foreach ($menu as $key => $menu_val) 
                    {
                        $data[] = $menu_val;
                        $menu_val->child=$this->submenu($permission_menu->menu_id);
                    }
                }
            }
            return $data;
        }
    }
    public function submenu($id)
    {
        $this->db->select('submenu.submenu_id,submenu.menu_id,li_id,href,i_class,submenu_name,status')
        ->from('permissions')
        ->join('submenu','submenu.submenu_id=permissions.submenu_id')
        ->where('user_id',$this->session->userdata('user_id'))
        ->where('permissions.menu_id',$id)
        ->where('submenu.status','Not_Action')
        ->order_by('menu_order','asc');
        $data = $this->db->get()->result();
        return $data;
    }
    
    public function getStates($value="id"){
        if($value=="text")
            $this->db->select('StateName as id');
        else
            $this->db->select('Stcode as id');
        
        $query = $this->db->select('StateName as text')->get('state');
        
        return $query->result();
    }

    public function getCities($stateId,$value="id")
    {
        if($value=="text")
            $this->db->select('DistrictName as id');
        else
            $this->db->select('DistCode as id');
        $query = $this->db->select('DistrictName as text')->get_where('city',array('StCode'=>$stateId));
        return $query->result();
    }
    public function getCitiesByName($stateName,$value="id")
    {
        $stateName = urldecode($stateName);
        if($value=="text")
            $this->db->select('DistrictName as id');
        else
            $this->db->select('DistCode as id');
        $query = $this->db->select('DistrictName as text')
        ->join('state','state.Stcode=city.StCode')->get_where('city',array('state.StateName'=>$stateName));
        // echo $this->db->last_query();
        // die();
        return $query->result();
    }

    public function getUserHotel($user_id=null)
    {
        if (!$user_id) {
            $user_id = $this->session->userdata('user_id');
        }

        $q = $this->db->select('hotel_id')->get_where('user_hotel',array('user_id'=>$user_id))->result_array();
        $result = array();

        if(count($q) > 0)
            $result = array_column($q, 'hotel_id');

        // var_dump($result);die();
        return $result;
    }

    public function isHotelAllowed($hotel_id, $user_id=null)
    {
        $user_hotel = $this->getUserHotel($user_id);
        if(count($user_hotel) > 0)
        {
            return in_array($hotel_id, $user_hotel);
        }
        return true;
    }

    // Start Autocomplete search bar //
	public function search_location($location,$client_id=0){
        if(empty($location))
        {
            return array();
        }
        else {
            $location = strtolower($location);
        }
        $user_hotel = $this->getUserHotel();
		$this->db->select('hotel_name as result, hotel_master.id as hotelId,city.DistCode as cityId, state.StCode as stateId');
        $this->db->from('hotel_master');
        $this->db->join('state', 'hotel_master.state=state.StCode');
        $this->db->join('city', 'hotel_master.city=city.DistCode');
        if($client_id !=0)
        {
            $this->db->where('hotel_master.client_id',$client_id);
        }
        if(count($user_hotel) > 0)
        {
            $this->db->where_in('hotel_master.id',$user_hotel);
        }
        $this->db->group_start();
        $this->db->like('lower(hotel_name)', $location , 'match')
        ->or_like('lower(addrs)',$location,'after')
        ->or_like('lower(DistrictName)',$location,'after')
        ->or_like('lower(StateName)',$location,'after');
        $this->db->group_end();
        $this->db->limit(10);
        $result = $this->db->get()->result_array();
       // echo $this->db->last_query();die();
        return $result;
	}

	public function search_state_city($location){
        if(empty($location))
        {
            return array();
        }
        else {
            $location = strtolower($location);
        }
        $this->db->select('concat(DistrictName,", ",StateName) as result, "" as hotelId, city.DistCode as cityId,state.StCode as stateId')
        ->join('state','state.StCode=city.StCode')
        ->like('lower(DistrictName)',$location,'after')->limit(10);
        $cityResult = $this->db->get('city')->result_array();

		$this->db->select('StateName as result, "" as hotelId, "" as cityId, state.StCode as stateID');
        $this->db->from('state');
        $this->db->like('lower(StateName)', $location , 'after');
        $this->db->limit(10);
        $stateResult = $this->db->get()->result_array();
        return array_merge($cityResult,$stateResult);
	}
    // End Autocomplete search bar //
    
    public function getCityStateName($cityId,$stateId)
    {
        $this->db->select('DistrictName as cityName,StateName')
        ->join('state','state.StCode=city.StCode')
        ->where('DistCode',$cityId)
        ->where('StCode',$stateId)
        ->from('city');
        return $this->db->get()->row();
    }
    public function getUsers(){
        $this->db->select("users.id as user_id,first_name,last_name,groups.name as group_name")
        ->from('users')
        ->join('groups','groups.id=users.group_id','left');
        $query = $this->db->get();
        return $query->result();
    }
    public function search_extra_expenses($data,$client_id){
        if(empty($data))
        {
            return array();
        }
        else {
            $data = strtolower($data);
        }
        $this->db->select('description');
        $this->db->from('booking_extra_expances');
        $this->db->where("client_id",$client_id);
        $this->db->like('lower(description)', $data , 'match');
        $this->db->limit(10);
        $result = $this->db->get()->result_array();
        return $result;
	}

    public function getValidTaxes($client_id)
    {
        $currentDate = date('Y-m-d');
        $this->db->where("'$currentDate' between effective_date and expiry_date")
        ->from('tax');
        $q = $this->db->get();
        return $q->result();
    }
}
