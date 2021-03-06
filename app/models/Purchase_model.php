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
        if($this->db->insert('purchases',$purchase_data))
        {
            $purchase_id = $this->db->insert_id();
            $this->site->updateReference('purchase');
            foreach ($purchase_items as $item) {
                $item['purchase_id'] = $purchase_id;
                $this->db->insert('purchase_items',$item);
            }
            return true;
        }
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

    public function editPurchase($id,$purchase_data,$purchase_items)
    {
        if($this->db->update('purchases',$purchase_data,array('id'=>$id)))
        {
            $this->db->delete('purchase_items',array('purchase_id'=>$id));
            foreach ($purchase_items as $item) {
                $item['purchase_id'] = $id;
                $this->db->insert('purchase_items',$item);
            }
            return true;
        }
        return false;
    }
}
