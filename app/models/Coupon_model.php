<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Coupon_model extends CI_Model
{

    public function __construct() {
        parent::__construct();
    }
    public function insert_coupon($data){
        $this->db->insert('coupon',$data);
        $id=$this->db->insert_id(); 
        if(!empty($this->input->post('groups'))){
            foreach($this->input->post('groups') as $key => $value){
                if($value != '3'){
                    $info=array(
                        'coupon_id' => $id,
                        'group_id' => $value,
                        'dept_id' => '0',
                        'client_id' => $this->Client_id,
                    );
                    $this->db->insert('groupDepartmentCoupon',$info);
                }
                else{
                    foreach($this->input->post('departments') as $val){
                        $info=array(
                            'coupon_id' => $id,
                            'group_id' => $value,
                            'dept_id' => $val,
                            'client_id' => $this->Client_id,
                        );
                        $this->db->insert('groupDepartmentCoupon',$info);
                    }
                    
                }
                
            }
        }
        else{
            $info=array(
                'coupon_id' => $id,
                'group_id' => '0',
                'dept_id' => '0',
                'client_id' => $this->Client_id,
            );
            $this->db->insert('groupDepartmentCoupon',$info);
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
    public function update_coupon($data,$id){
        if($this->db->update('coupon',$data,array('couponId' => $this->helper->decrypt_sha1($id)))){
            $this->db->delete('groupdepartmentcoupon',array('coupon_id' => $this->helper->decrypt_sha1($id)));
            if(!empty($this->input->post('groups'))){
                foreach($this->input->post('groups') as $key => $value){
                    if($value != '3'){
                        $info=array(
                            'coupon_id' => $this->helper->decrypt_sha1($id),
                            'group_id' => $value,
                            'dept_id' => '0',
                            'client_id' => $this->Client_id,
                        );
                        $this->db->insert('groupDepartmentCoupon',$info);
                    }
                    else{
                        foreach($this->input->post('departments') as $val){
                            $info=array(
                                'coupon_id' => $this->helper->decrypt_sha1($id),
                                'group_id' => $value,
                                'dept_id' => $val,
                                'client_id' => $this->Client_id,
                            );
                            $this->db->insert('groupDepartmentCoupon',$info);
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
                $this->db->insert('groupDepartmentCoupon',$info);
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
        $this->db->select('*')
        // ->select('select * from mcs_booking where mcs_booking.id=1 as book')
        ->from('coupon')
        ->join('groupdepartmentcoupon','groupdepartmentcoupon.coupon_id=coupon.couponId','left')
        ->where('group_id',$user_dtl->group_id)
        ->where('dept_id',$user_dtl->department_id)
        ->where('minimumBillingAmount<=',$amount)
        ->where('visibleToUser',1)
        ->where('effectiveDate<=',date("Y-m-d H:i:s"))
        ->where('expiryDate>=',date("Y-m-d H:i:s"))
        ->where('allowedPerUser!=',0)
        ->where('forNewUser!=',1)
        ->where('allowedPerUser > (select count(*) from mcs_booking where mcs_booking.coupon_id=mcs_coupon.couponId)', NULL, FALSE)
        ->where('coupon.client_id',$client_id);
        $q1=$this->db->get()->result();
        $q2=array();
        if($new_user){
            $this->db->select('*')
            // ->select('select * from mcs_booking where mcs_booking.id=1 as book')
            ->from('coupon')
            ->join('groupdepartmentcoupon','groupdepartmentcoupon.coupon_id=coupon.couponId','left')
            ->where('group_id',$user_dtl->group_id)
            ->where('dept_id',$user_dtl->department_id)
            ->where('minimumBillingAmount<=',$amount)
            ->where('visibleToUser',1)
            ->where('effectiveDate<=',date("Y-m-d H:i:s"))
            ->where('expiryDate>=',date("Y-m-d H:i:s"))
            // ->where('allowedPerUser!=',0)
            ->where('forNewUser',1)
            // ->where('allowedPerUser > (select count(*) from mcs_booking where mcs_booking.coupon_id=mcs_coupon.couponId)', NULL, FALSE)
            ->where('coupon.client_id',$client_id);
            $q2=$this->db->get()->result();
        }
        $q3=array();
        $this->db->select('*')
        // ->select('select * from mcs_booking where mcs_booking.id=1 as book')
        ->from('coupon')
        ->join('groupdepartmentcoupon','groupdepartmentcoupon.coupon_id=coupon.couponId','left')
        ->where('group_id',$user_dtl->group_id)
        ->where('dept_id',$user_dtl->department_id)
        ->where('minimumBillingAmount<=',$amount)
        ->where('visibleToUser',1)
        ->where('effectiveDate<=',date("Y-m-d H:i:s"))
        ->where('expiryDate>=',date("Y-m-d H:i:s"))
        ->where('allowedPerUser',0)
        // ->where('forNewUser',1)
        // ->where('allowedPerUser > (select count(*) from mcs_booking where mcs_booking.coupon_id=mcs_coupon.couponId)', NULL, FALSE)
        ->where('coupon.client_id',$client_id);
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
}
?>