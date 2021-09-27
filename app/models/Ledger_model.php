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
        
        ->like('ledger_name',$term)->order_by('ledger_name');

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
        //var_dump($q->result());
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

    public function getLedgerTotalForClassification($classification,$from_date,$to_date,$from_date2,$to_date2,$return_array = 0)
    {   
        $qry = "CALL `classification_wise_balance`('$classification', '$from_date  00:00:00.000000', '$to_date  00:00:00.000000','$from_date2  00:00:00.000000', '$to_date2  00:00:00.000000');";
        $q = $this->db->query($qry);
        $res;
        if($return_array)
            $res = $q->result_array();
        else
            $res = $q->result();

        $q->next_result(); 
        $q->free_result(); 
        return $res;
    }

    public function getDepreciation($from_date,$to_date,$from_date2,$to_date2)
    {
        $groups = $this->getAllGroupsUnderGroup('FIXED ASSESTS');
        $group_ids = implode(',', $groups);
        $qry = "CALL `depriciation`('$group_ids', '$from_date  00:00:00.000000', '$to_date  00:00:00.000000','$from_date2  00:00:00.000000', '$to_date2  00:00:00.000000');";
        $q = $this->db->query($qry);
        $res = $q->result_array();
        $q->next_result(); 
        $q->free_result(); 
        return $res;
    }

    public function getFixedAssetNetBlockValue($from_date,$to_date,$from_date2,$to_date2)
    {
        $dep = $this->getDepreciation($from_date,$to_date,$from_date2,$to_date2);
        $value1 = array_sum(array_column($dep, 'net_block_as_on_to_date'));
        $value2 = array_sum(array_column($dep, 'net_block_as_on_to_date2'));
        return array(
            'result1' => $value1,
            'result2' => $value2,
            'depriciation'=>$dep
        );
    }

    public function getLedgerTotalForGroup($group_name,$from_date,$to_date,$from_date2,$to_date2,$return_array = 0)
    {   
        //$this->load->model('Ledger_model');
        $group = $this->Ledger_model->getLedgerGroupByName($group_name);
        //var_dump($group);die();
        if(!empty($group))
        {
            $group_ids = $group->id;
            if(count($group->sub) > 0)
            {

                $group_ids .= $this->concatGroupIds($group->sub);
            }
            $qry = "CALL `group_wise_balance`('$group_ids', '$from_date  00:00:00.000000', '$to_date  00:00:00.000000','$from_date2  00:00:00.000000', '$to_date2  00:00:00.000000');";
            $q = $this->db->query($qry);
            $res;
            if($return_array)
                $res = $q->result_array();
            else
                $res = $q->result();
            $q->next_result(); 
            $q->free_result(); 
            return $res;
        }
        return false;

    }

    public function getAllGroupsUnderGroup($group_name)
    {
        $group = $this->getLedgerGroupByName($group_name);
        if(!empty($group))
        {
            $group_ids = $group->id;
            if(count($group->sub) > 0)
            {

                $group_ids .= $this->concatGroupIds($group->sub);
            }
            // var_dump($group_ids);die();
            return explode(',',$group_ids);
        }
        return false;
    }


    private function concatGroupIds($groups)
    {
        // $group_ids = "";
        foreach ($groups as $group) {
         //var_dump($group);
            $group_ids = "," . $group['id'];
            if(!empty($group['sub']) && count($group['sub']) > 0)
            {
                $group_ids .= $this->concatGroupIds($group['sub']);
            }
        }
        return $group_ids;
    }

   
    public function getGroupBalance($group_name)
    {
        //var_dump($group_name);die();
        $ledgers = $this->asOnDateBalanceOfLedgerUnderGroup($group_name,date('Y-m-d'),1);
        //var_dump($ledgers);die();
        return array_sum(array_column($ledgers, 'balance'));
    }

    public function asOnDateBalanceOfLedgerUnderGroup($group_name,$dt,$return_array=0)
    {
        $groups = $this->getAllGroupsUnderGroup($group_name);
        if(!empty($groups))
        {
            $this->db->where_in('ledger_group_id',$groups);
            $q = $this->db->get('acnt_ledger');
            $ledgers;
            if($return_array)
                $ledgers = $q->result_array();
            else
                $ledgers = $q->result();
            // var_dump($ledgers,!empty($ledgers),$dt);die();

            if(!empty($ledgers))
            {
                foreach ($ledgers as &$ledger) {
                    if(!$return_array)
                        $ledger->balance = $this->getOpeningBalance($ledger->id,$dt);
                    else
                        $ledger['balance'] = $this->getOpeningBalance($ledger['id'],$dt);
                }
                // var_dump($ledgers);
                return $ledgers;
            }
        }
        return false;;
    }

    public function isLedgerInGroup($group_name,$ledger_group_id='',$ledger_id='')
    {
        $groups = $this->getAllGroupsUnderGroup($group_name);
        if(!empty($ledger_group_id))
        {
            return in_array($ledger_group_id, $groups);
        }
        elseif(!empty($ledger_id))
        {
            $ledger = $this->getLedger($ledger_id);
            return in_array($ledger->ledger_group_id, $groups);
        }
        return false;
    }
}
