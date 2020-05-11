<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Coupon_model extends CI_Model
{

    public function __construct() {
        parent::__construct();
    }
    public function insert_coupon($data,$users,$groups){
        $this->db->insert('coupon',$data);
        $id=$this->db->insert_id(); 
        if(!empty($users)){
            foreach ($users as $user_key => $user_value) {
                $user_info = array(
                    'coupon_id' => $id , 
                    'user_id' => $user_value, 
                    'client_id' => $this->Client_id , 
                );
                $this->db->insert('usercoupon',$user_info);
            }
        }
        if(!empty($groups)){
            foreach($groups as $group_id => $value){
                if(isset($value['departments']))
                {
                    foreach ($value['departments'] as $department) {
                        $info=array(
                            'coupon_id' => $id,
                            'group_id' => $group_id,
                            'dept_id' => $department,
                            'client_id' => $this->Client_id,
                        );
                        $this->db->insert('groupdepartmentcoupon',$info);
                    }
                }
                else
                {
                    $info=array(
                        'coupon_id' => $id,
                        'group_id' => $group_id,
                        'dept_id' => 0,
                        'client_id' => $this->Client_id,
                    );
                    $this->db->insert('groupdepartmentcoupon',$info);
                }
            }
        }
        return true;
    }
    public function get_coupon_detail($id){
        $this->db->select('*')
        ->from('coupon')
        ->where('couponId',$this->helper->decrypt_sha1($id));
        $q=$this->db->get();
        return $q->row();
    }
    public function get_coupon_group($id){
        $this->db->distinct();
        $this->db->select('group_id')
        ->from('groupdepartmentcoupon')
        ->where('coupon_id',$this->helper->decrypt_sha1($id));
        $q=$this->db->get();
        return $q->result();
    }
    public function get_coupon_group_dept($id){
        $this->db->select('group_id')
        ->from('groupdepartmentcoupon')
        ->where('coupon_id',$this->helper->decrypt_sha1($id))
        ->group_by('group_id');
        $q=$this->db->get()->result();
        foreach ($q as $key => $value) {
            $this->db->select('dept_id')
            ->from('groupdepartmentcoupon')
            ->where(array('group_id'=>$value->group_id,'coupon_id'=>$this->helper->decrypt_sha1($id)));
            $dept = $this->db->get()->result_array();
            $q[$key]->dept = $dept;
        }
        return $q;
    }
    public function get_coupon_user($id){
        $this->db->select('user_id')
        ->from('usercoupon')
        ->where('coupon_id',$this->helper->decrypt_sha1($id));
        $q=$this->db->get();
        return $q->result();
    }
    public function update_coupon($data,$id,$users,$groups){
        //var_dump($data,$id,$users,$groups);die();
        if($this->db->update('coupon',$data,array('couponId' => $this->helper->decrypt_sha1($id)))){
            $this->db->delete('groupdepartmentcoupon',array('coupon_id' => $this->helper->decrypt_sha1($id)));
            $this->db->delete('usercoupon',array('coupon_id' => $this->helper->decrypt_sha1($id)));

            if(!empty($users)){
                foreach ($users as $user_key => $user_value) {
                    $user_info = array(
                        'coupon_id' => $this->helper->decrypt_sha1($id) , 
                        'user_id' => $user_value, 
                        'client_id' => $this->Client_id , 
                    );
                    $this->db->insert('usercoupon',$user_info);
                }
            }
            if(!empty($groups)){
                foreach($groups as $group_id => $value){
                    if(isset($value['departments']))
                    {
                        foreach ($value['departments'] as $department) {
                            $info=array(
                                'coupon_id' => $this->helper->decrypt_sha1($id),
                                'group_id' => $group_id,
                                'dept_id' => $department,
                                'client_id' => $this->Client_id,
                            );
                            $this->db->insert('groupdepartmentcoupon',$info);
                        }
                    }
                    else
                    {
                        $info=array(
                            'coupon_id' => $this->helper->decrypt_sha1($id),
                            'group_id' => $group_id,
                            'dept_id' => 0,
                            'client_id' => $this->Client_id,
                        );
                        $this->db->insert('groupdepartmentcoupon',$info);
                    }
                }
            }
            return true;
        }
    }

    function get_user_info($user_id){
        $this->db->select('*')
        ->from('users')
        ->where('id',$user_id);
        $q=$this->db->get();
        return $q->row();
    }
    function get_client_byHotel($hotel_id){
        $this->db->select('*')
        ->from('hotel_master')
        ->where('id',$hotel_id);
        $q=$this->db->get();
        return $q->row()->client_id;
    }
    function get_availableCoupon($user_dtl,$client_id,$amount,$new_user){
        //var_dump($user_dtl,isset($user_dtl->id));die();
        $where_condition = '(group_id = "'.$user_dtl->group_id.'" OR group_id="0")';

        $this->db->select("coupon.*,group_id,dept_id")->from('coupon')
        ->join('groupdepartmentcoupon','groupdepartmentcoupon.coupon_id=coupon.couponId and groupdepartmentcoupon.client_id=coupon.client_id' ,'left');
        if(isset($user_dtl->id))
        {
            $this->db->join('usercoupon','usercoupon.coupon_id=coupon.couponId and usercoupon.user_id=' . $user_dtl->id,'left')
            ->join('booking','booking.coupon_id=coupon.couponId and booking.user_id='. $user_dtl->id,'left')
            ->select("usercoupon.user_id,count({$this->db->dbprefix('booking')}.coupon_id) as uses")
            ->group_by('booking.coupon_id');
        }
        else
        {
            $this->db->select('0 as user_id,0 as uses');
        }
        $this->db->where('visibleToUser',1)
        ->where('effectiveDate<=',date("Y-m-d H:i:s"))
        ->where('expiryDate>=',date("Y-m-d H:i:s"))
        ->where('minimumBillingAmount<=',$amount)
        ->where('coupon.client_id',$client_id)
        ->where("(group_id = $user_dtl->group_id or group_id is null)")
        ->where('(dept_id = '.$user_dtl->department_id.' or dept_id=0 or dept_id is null)');
        
        if(!$new_user)
        {
            $this->db->where('forNewUser!=',1);
        }
        $coupons = $this->db->get()->result();
        //var_dump($this->db->last_query());die();
        $result = array();
        if($coupons && count($coupons) >0)
        {
            foreach ($coupons as $key => $coupon) {
                if($coupon->allowedPerUser > $coupon->uses || $coupon->allowedPerUser == 0)
                {
                    $result[] = $coupon;
                }
                else if(isset($user_dtl->id) && $coupon->repetition_day > 0)
                {
                    $toDate= date_create(date("Y-m-d 23:59:59"));
                    $fromDate = date_create(date("Y-m-d"));
                    date_sub($fromDate,date_interval_create_from_date_string($coupon->repetition_day . " days"));
                    $this->db->from('booking')
                    ->where("create_date between '".date_format($fromDate,'Y-m-d H:i:s')."' and '".date_format($toDate,'Y-m-d H:i:s')."'")
                    ->where("coupon_id",$coupon->couponId)
                    ->where('user_id',$user_dtl->id);
                    $uses = $this->db->count_all_results();
                    if($uses < $coupon->repetition_day)
                    {
                        $result[] = $coupon;
                    }
                    //var_dump($toDate,$fromDate,$q,$this->db->last_query());
                }
            }
        }
        return $result;
    }
    function check_new_user($user_id){
        $this->db->select('*')
        ->from('booking')
        ->where('user_id',$user_id);
        $q=$this->db->get()->result();
        if(count($q)>0){
            return 0;
        }
        else{
            return 1;
        }
    }
    public function check_coupon_details_by_id($id){
        return $this->db->get_where('coupon',array('couponId'=>$id))->row();
    }
    public function delect_coupon($id){
        $check_coupen_use = $this->Check_coupon_uses($id);
        if($check_coupen_use>0){
            return FALSE;
        }else{
            $this->db->delete('coupon',array('couponId'=>$id));
            return true;
        }
    }
    public function Check_coupon_uses($id){
        $data = $this->db->get_where('booking',array('coupon_id'=>$id))->num_rows();
        return $data;
    }
    public function select_coupon_by_id($id){
        $this->db->select()
        ->from('coupon')
        ->where('couponId',$id);
        $query = $this->db->get()->row();
        $query->coupon_group = $this->coupon_group_department($id);
        return $query;
    }
    public function coupon_group_department($id){
        $this->db->select('groupdepartmentcoupon.id as id,coupon_id,groups.name as group_name,group_id,group_concat(mcs_departments.name,"") as dept_name,dept_id,')
        ->from('groupdepartmentcoupon')
        ->join('groups','groupdepartmentcoupon.group_id=groups.id','left')
        ->join('departments','groupdepartmentcoupon.dept_id=departments.id','left')
        ->where('coupon_id',$id)
        ->group_by('group_id');
        $query = $this->db->get()->result();
        return $query;
    }
}
?>