<?php defined('BASEPATH') or exit('No direct script access allowed');
//error_reporting(0);
class Purchase_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function addPurchase($purchase_data,$purchase_items)
    {
        $this->db->trans_begin();
        if($this->db->insert('purchases',$purchase_data))
        {
            $purchase_id = $this->db->insert_id();
            $this->site->updateReference('purchase');
            foreach ($purchase_items as $item) {
                $item['purchase_id'] = $purchase_id;
                $this->db->insert('purchase_items',$item);
                $this->db->set('quantity',"quantity + " . $item['quantity'],false)
                ->where('id',$item['item_id']);
                $this->db->update('facility');
            }
        }
        if ($this->db->trans_status() === FALSE)
        {
                $this->db->trans_rollback();
        }
        else
        {
                $this->db->trans_commit();
                return true;
        }
        $this->session->set_flashdata('error','Something went wrong!!!');
        return false;
    }

    public function getPurchase($id)
    {
        $this->db
        ->select('purchases.*,acnt_ledger.ledger_name')
        ->from('purchases')
        ->join('acnt_ledger','acnt_ledger.id=purchases.ledger_id')
        ->where('purchases.id',$id);
        $purchase = $this->db->get()->row();

        if(count($purchase) > 0)
        {
            $purchase->items = $this->db->get_where('purchase_items',array('purchase_id'=>$id))->result();
        }

        return $purchase;
    }

    public function getPurchaseItems($id)   
    {
        return $this->db->get_where('purchase_items',array('purchase_id'=>$id))->result();
    }

    public function editPurchase($id,$purchase_data,$purchase_items)
    {
        $this->db->trans_begin();
        if($this->db->update('purchases',$purchase_data,array('id'=>$id)))
        {
            $purchased_items = $this->getPurchaseItems($id);
            foreach ($purchased_items as $old_item) {
                $this->db->set('quantity',"quantity - " . $old_item->quantity,false)
                ->where('id',$old_item->item_id);
                $this->db->update('facility');
            }
            $this->db->delete('purchase_items',array('purchase_id'=>$id));
            foreach ($purchase_items as $item) {
                $item['purchase_id'] = $id;
                $this->db->insert('purchase_items',$item);
                $this->db->set('quantity',"quantity + " . $item['quantity'],false)
                ->where('id',$item['item_id']);
                $this->db->update('facility');
            }
            
        }
        if ($this->db->trans_status() === FALSE)
        {
                $this->db->trans_rollback();
        }
        else
        {
                $this->db->trans_commit();
                return true;
        }
        $this->session->set_flashdata('error','Something went wrong!!!');
        return false;
    }

    public function getDueBills($ledger_id='')
    {
        $this->db->where('grand_total > paid')
        ->where('client_id',$this->Client_id);
        if(!empty($ledger_id))
        {
            $this->db->where('ledger_id',$ledger_id);
        }

        $q = $this->db->get('purchases');
        //echo $this->db->last_query();die();
        return $q->result_array();
    }
}
