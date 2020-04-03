<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Coupon_model extends CI_Model
{

    public function __construct() {
        parent::__construct();
    }
    public function insert_coupon($data){
        $this->db->insert('coupon',$data);
        $id=$this->db->insert_id(); 
        if(!empty($this->input->post('users'))){
            foreach ($this->input->post('users') as $user_key => $user_value) {
                $user_info = array(
                    'coupon_id' => $id , 
                    'user_id' => $user_value, 
                    'client_id' => $this->Client_id , 
                );
                $this->db->insert('usercoupon',$user_info);
            }
        }
        if(!empty($this->input->post('groups'))){
            foreach($this->input->post('groups') as $key => $value){
                if($value != '3'){
                    $info=array(
                        'coupon_id' => $id,
                        'group_id' => $value,
                        'dept_id' => '0',
                        'client_id' => $this->Client_id,
                    );
                    $this->db->insert('groupdepartmentcoupon',$info);
                }
                else{
                    foreach($this->input->post('departments') as $val){
                        $info=array(
                            'coupon_id' => $id,
                            'group_id' => $value,
                            'dept_id' => $val,
                            'client_id' => $this->Client_id,
                        );
                        $this->db->insert('groupdepartmentcoupon',$info);
                    }
                    
                }
                
            }
        }else{
            $info=array(
                'coupon_id' => $id,
                'group_id' => '0',
                'dept_id' => '0',
                'client_id' => $this->Client_id,
            );
            $this->db->insert('groupdepartmentcoupon',$info);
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
    public function get_coupon_dept($id){
        $this->db->select('dept_id')
        ->from('groupdepartmentcoupon')
        ->where('coupon_id',$this->helper->decrypt_sha1($id));
        $q=$this->db->get();
        return $q->result();
    }
    public function get_coupon_user($id){
        $this->db->select('user_id')
        ->from('usercoupon')
        ->where('coupon_id',$this->helper->decrypt_sha1($id));
        $q=$this->db->get();
        return $q->result();
    }
    public function update_coupon($data,$id){
        if($this->db->update('coupon',$data,array('couponId' => $this->helper->decrypt_sha1($id)))){
            $this->db->delete('groupdepartmentcoupon',array('coupon_id' => $this->helper->decrypt_sha1($id)));
            $this->db->delete('usercoupon',array('coupon_id' => $this->helper->decrypt_sha1($id)));
            if(!empty($this->input->post('users'))){
                foreach ($this->input->post('users') as $user_key => $user_value) {
                    $user_info = array(
                        'coupon_id' => $this->helper->decrypt_sha1($id) , 
                        'user_id' => $user_value, 
                        'client_id' => $this->Client_id , 
                    );
                    $this->db->insert('usercoupon',$user_info);
                }
            }
            if(!empty($this->input->post('groups'))){
                foreach($this->input->post('groups') as $key => $value){
                    if($value != '3'){
                        $info=array(
                            'coupon_id' => $this->helper->decrypt_sha1($id),
                            'group_id' => $value,
                            'dept_id' => '0',
                            'client_id' => $this->Client_id,
                        );
                        $this->db->insert('groupdepartmentcoupon',$info);
                    }
                    else{
                        foreach($this->input->post('departments') as $val){
                            $info=array(
                                'coupon_id' => $this->helper->decrypt_sha1($id),
                                'group_id' => $value,
                                'dept_id' => $val,
                                'client_id' => $this->Client_id,
                            );
                            $this->db->insert('groupdepartmentcoupon',$info);
                        }
                        
                    }
                    
                }
            }
            else{
                $info=array(
                    'coupon_id' => $this->helper->decrypt_sha1($id),
                    'group_id' => '0',
                    'dept_id' => '0',
                    'client_id' => $this->Client_id,
                );
                $this->db->insert('groupdepartmentcoupon',$info);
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
        $where_condition = '(group_id = "'.$user_dtl->group_id.'" OR group_id="0")';

        // for normal user and allowed per user is limited
        // $dt='0';
        $this->db->select('*')
        ->from('coupon')
        ->join('groupdepartmentcoupon','groupdepartmentcoupon.coupon_id=coupon.couponId','left')
        ->or_where($where_condition)    
        ->where('dept_id',$user_dtl->department_id)
        ->where('minimumBillingAmount<=',$amount)
        ->where('visibleToUser',1)
        ->where('effectiveDate<=',date("Y-m-d H:i:s"))
        ->where('expiryDate>=',date("Y-m-d H:i:s"))
        ->where('allowedPerUser!=',0)
        ->where('forNewUser!=',1)
        ->where('allowedPerUser > (select count(*) from mcs_booking where mcs_booking.coupon_id=mcs_coupon.couponId and mcs_booking.user_id="'.$user_dtl->id.'")', NULL, FALSE)
        ->where('coupon.client_id',$client_id);
        if($user_dtl->group_id!='5'){
            // $dt="10";
            $this->db->where('coupon.client_id',$user_dtl->client_id);
        }
        // echo $dt;
        $q1=$this->db->get()->result();
        
        // only for new user

        $q2=array();
        if($new_user){
            $this->db->select('*')
            ->from('coupon')
            ->join('groupdepartmentcoupon','groupdepartmentcoupon.coupon_id=coupon.couponId','left')
            ->or_where($where_condition)
            ->where('dept_id',$user_dtl->department_id)
            ->where('minimumBillingAmount<=',$amount)
            ->where('visibleToUser',1)
            ->where('effectiveDate<=',date("Y-m-d H:i:s"))
            ->where('expiryDate>=',date("Y-m-d H:i:s"))
            ->where('allowedPerUser!=',0)
            ->where('forNewUser',1)
            ->where('coupon.client_id',$client_id);
            if($user_dtl->group_id!='5'){
                $this->db->where('coupon.client_id',$user_dtl->client_id);
            }
            $q2=$this->db->get()->result();
        }

        // for normal user and allowed per user is unlimited
        
        $q3=array();
        $this->db->select('*')
        ->from('coupon')
        ->join('groupdepartmentcoupon','groupdepartmentcoupon.coupon_id=coupon.couponId','left')
        ->or_where($where_condition)
        ->where('dept_id',$user_dtl->department_id)
        ->where('minimumBillingAmount<=',$amount)
        ->where('visibleToUser',1)
        ->where('effectiveDate<=',date("Y-m-d H:i:s"))
        ->where('expiryDate>=',date("Y-m-d H:i:s"))
        ->where('allowedPerUser',0)
        ->where('forNewUser!=',1)
        ->where('coupon.client_id',$client_id);
        if($user_dtl->group_id!='5'){
            $this->db->where('coupon.client_id',$user_dtl->client_id);
        }
        $q3=$this->db->get()->result();
        $res=array_merge( $q1, $q2,$q3 );
        return $res;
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