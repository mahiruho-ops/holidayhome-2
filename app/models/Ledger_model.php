<?php defined('BASEPATH') or exit('No direct script access allowed');
//error_reporting(0);
class Ledger_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function getAllLedgerGroups(){
        $q = $this->db->get_where('acnt_ledger_group',array('parent_ledger_group_id'=>0));
        $root_groups =  $q->result();  
        $i = 0;
        $result = array();
        foreach ($root_groups as $root_group) {
            $result[] = array(
                'id'    =>  $root_group->id,
                'text'  =>  $root_group->ledger_group_name,
                'sub'   =>  $this->getSubLedgerGroups($root_group->id)
            );

        }
        return $result;
    }

    public function getSubLedgerGroups($id)
    {

        $child = $this->db->get_where('acnt_ledger_group',array('parent_ledger_group_id'=>$id));
        $child_groups = $child->result();
        $result = array();
        $i=0;
        foreach($child_groups as $child_group){
 
            $result[] = array(
                'id'    =>  $child_group->id,
                'text'  =>  $child_group->ledger_group_name,
                'sub'   =>  $this->getSubLedgerGroups($child_group->id)
            );
            
        }
        return $result; 
    }

    public function getLedger($id)
    {
        return $this->db->get_where('acnt_ledger_group',array('id'=>$id))->row();
    }

    public function add_group($data)
    {
        if($this->db->insert('acnt_ledger_group',$data))
        {
            return true;
        }
        return false;
    }

    public function updateLedgerGroup($data,$id)
    {
        if($this->db->update('acnt_ledger_group',$data,array('id'=>$id)))
        {
            return true;
        }
        return false;
    }
    
}
