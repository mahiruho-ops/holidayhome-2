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
}
?>