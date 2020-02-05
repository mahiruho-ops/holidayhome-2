<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Coupon_model extends CI_Model
{

    public function __construct() {
        parent::__construct();
    }
    public function insert_coupon($data){
        $this->db->insert('coupon',$data);
        $id=$this->db->insert_id(); 
        foreach($this->input->post('groups') as $key => $value){
            if($value != '3'){
                $info=array(
                    'coupon_id' => $id,
                    'group_id' => $value,
                    'dept_id' => '0',
                );
                $this->db->insert('groupDepartmentCoupon',$info);
            }
            else{
                foreach($this->input->post('departments') as $val){
                    $info=array(
                        'coupon_id' => $id,
                        'group_id' => $value,
                        'dept_id' => $val,
                    );
                    $this->db->insert('groupDepartmentCoupon',$info);
                }
                
            }
            
        }
        return true;
    }
}
?>