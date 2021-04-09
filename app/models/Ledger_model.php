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
                'data'  =>  array('classification' => $root_group->classification),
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
                'data'  =>  array('classification' => $child_group->classification),
                'sub'   =>  $this->getSubLedgerGroups($child_group->id)
            );
            
        }
        return $result; 
    }

    public function getLedgerGroup($id)
    {
        return $this->db->get_where('acnt_ledger_group',array('id'=>$id))->row();
    }

    public function getLedgerGroupByName($group_name)
    {
        $group = $this->db->get_where('acnt_ledger_group',array('ledger_group_name'=>$group_name))->row();
        if(!empty($group))
        {
            $group->sub = $this->getSubLedgerGroups($group->id);

        }
        return $group;
    }

    public function add_group($data)
    {
       
        if($this->db->insert('acnt_ledger_group',$data))
        {
            return true;
        }
        $this->session->set_flashdata('error','Something went wrong.');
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

    public function addLedger($data)
    {
        if($this->db->insert('acnt_ledger',$data))
        {
            return true;
        }
        return false;
    }
    public function getLedger($id)
    {
        $this->db->select('acnt_ledger.*,acnt_ledger_group.ledger_group_name,acnt_ledger_group.classification')
        ->from('acnt_ledger')
        ->join('acnt_ledger_group','acnt_ledger.ledger_group_id=acnt_ledger_group.id')
        ->where('acnt_ledger.id',$id);
        return $this->db->get()->row();
    }

    public function updateLedger($data,$id)
    {
        if($this->db->update('acnt_ledger',$data,array('id'=>$id)))
        {
            return true;
        }
        return false;
    }

    public function getLedgers($ledger_group_name='')
    {
        $this->db->select('acnt_ledger.*,acnt_ledger_group.ledger_group_name')
        ->from('acnt_ledger')
        ->join('acnt_ledger_group','acnt_ledger.ledger_group_id=acnt_ledger_group.id');
        if($ledger_group_name)
        {
            $this->db->where('acnt_ledger_group.ledger_group_name',$ledger_group_name);
        }
        $q = $this->db->get();
        return $q->result();
    }  

    public function getLedgerByGroup($group_id)
    {
        return $this->db->get_where('acnt_ledger',array('ledger_group_id'=>$group_id))->result();
    }  

    public function searchLedger($term,$limit=10,$exclude=null)
    {
        $this->db->select("*,concat(ledger_name,' (Cur Bal: ',closing_balance,')') as text,concat(ledger_name,' (Curr. bal. - ',closing_balance,')') as label")
        
        ->like('ledger_name',$term);

        if(!empty($exclude))
        {
            if(is_array($exclude) && count($exclude) > 0)
            {
                $this->db->where_not_in('id',$exclude);
            }
            else{
                $this->db->where('id !=',$exclude);
            }
        }

        return $this->db->get('acnt_ledger',$limit)->result_array();
    }

    public function getLedgerTransaction($ledger_id,$fromDate,$toDate)
    {
        $this->db->select('acnt_trasaction_record.*,debit.ledger_name as debit_ledger_name,credit.ledger_name as credit_ledger_name');
        $this->db->group_start();
        $this->db->where('debit_ledger',$ledger_id)
        ->or_where('credit_ledger',$ledger_id);
        $this->db->group_end();
        $this->db->order_by('acnt_trasaction_record.id')
        ->where("txn_date between '$fromDate' and '$toDate'")
        ->join('acnt_ledger as debit','debit.id=acnt_trasaction_record.debit_ledger')
        ->join('acnt_ledger as credit','credit.id=acnt_trasaction_record.credit_ledger');
        $q = $this->db->get('acnt_trasaction_record');

        //echo $this->db->last_query();
        return $q->result();
    }
    public function getOpeningBalance($ledger_id,$dt)
    {
        $this->db->where('txn_date <', $dt)->order_by('id','desc')
        ->group_start();
        $this->db->where('debit_ledger',$ledger_id)
        ->or_where('credit_ledger',$ledger_id);
        $this->db->group_end();

        $q = $this->db->get('acnt_trasaction_record',1);
        if($q->num_rows() > 0)
        {
            $row = $q->row();
            
            return $row->debit_ledger==$ledger_id ? $row->debit_closing : $row->credit_closing;
        }
        else
        {
            return $this->db->get_where('acnt_ledger',array('id'=>$ledger_id))->row()->opening_balance;
        }
    }
}
