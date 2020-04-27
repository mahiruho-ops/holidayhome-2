<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Userquery_Model extends CI_Model
{
    public function insert_query($id,$token_id,$data){
        $this->db->insert("users_query_msg",$data);
        $insert_id = $this->db->insert_id();
        if(!empty($insert_id)){
            $result = $this->update_query($id,$token_id);
            $data = array(
                'result' => $result ,
                'status' =>true
            );
            return $data;
        }
    }
    public function update_query($id,$token_id){
        $this->db->update('users_query',array('update_date'=>date("Y-m-d H:i:s")),array('id'=>$id,'token_id'=>$token_id));
        $row = $this->db->affected_rows();
        if($row>0){
            $result = $this->get_user_email($id,$token_id);
            return $result;
        }
    }
    public function get_user_email($id,$token_id){
        $this->db->select('first_name,last_name,email')
        ->from('users_query')
        ->where(array('id'=>$id,'token_id'=>$token_id));
        $query = $this->db->get()->row();
        return $query;
    }
    public function sel_querys($id,$token_id){
        $this->db->select('*')
        ->from('users_query')
        ->join('users_query_msg','users_query.id=users_query_msg.query_id','left');
        $this->db->where(array('query_id'=>$id,'users_query_msg.token_id'=>$token_id));
        $query = $this->db->get()->result();
        foreach ($query as $key => $value) {
            $user = $this->db->get_where('users',array('id' =>$value->create_by))->row();
            if(count($user)>0){
                $query[$key]->first_name = $user->first_name;
                $query[$key]->last_name = $user->last_name;
                $query[$key]->email = $user->email;
                $query[$key]->contact = $user->phone;
            }
        }
        return $query;
    }
    public function close_query($id,$token_id){
        $this->db->update('users_query',array('update_date'=>date("Y-m-d H:i:s"),'status'=>"Close"),array('id'=>$id,'token_id'=>$token_id));
        return true;
    }
}

