<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Purchases_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function getProductNames($term, $limit = 5,$user_permission_id=null)
    {
        //OR code LIKE '%" . $term . "%' OR  concat(name, ' (', code, ')') LIKE '%" . $term . "%'
        // $this->db->where("type = 'standard' AND (name LIKE '" . $term . "%' )");
        // $this->db->limit($limit);
        $query = "select sma_products.*,
ifnull((SELECT sum(sma_warehouses_products.quantity) from sma_warehouses_products, sma_purchase_items where sma_warehouses_products.batch_no = sma_purchase_items.batch_no AND sma_warehouses_products.product_id = swp.product_id and sma_purchase_items.expiry<=now()),0) expired,
(ifnull(sum(swp.quantity),0) - (select expired)) avlbl_qty,
(select ifnull(sum(balance_qty),0) from sma_purchase_order_items where product_id=sma_products.id) undelivered
from sma_products
left join sma_warehouses_products swp on (swp.product_id = sma_products.id)
where type = 'standard' AND name LIKE '" . $term . "%' ";
//echo $query;
        if($user_permission_id->user_access=='admin' || $user_permission_id->user_access=='user'){
           if($user_permission_id->user_permission->all_ids != ''){
            $array = (array)$user_permission_id->user_permission->all_ids;
                $user_permission = explode(',', $array[0]);
                $this->db->where_in('user_id', $user_permission);

                $query .= " and sma_products.user_id in(".$array[0].")";
            }
        }

        $query .= " group by sma_products.id LIMIT 0, " . $limit;
        //echo $query;
        $q = $this->db->query($query);
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }
     public function getProductNamesBySupplier($supplier_id)
    {
       

        $query = "select sma_products.*,
ifnull((SELECT sum(sma_warehouses_products.quantity) from sma_warehouses_products, sma_purchase_items where sma_warehouses_products.batch_no = sma_purchase_items.batch_no AND sma_warehouses_products.product_id = swp.product_id and sma_purchase_items.expiry<=now()),0) expired,
(ifnull(sum(swp.quantity),0) - (select expired)) avlbl_qty,
(select ifnull(sum(balance_qty),0) from sma_purchase_order_items where product_id=sma_products.id) undelivered
from sma_products
left join sma_warehouses_products swp on (swp.product_id = sma_products.id)
where  (supplier1 = " . $supplier_id . " OR supplier2 = " . $supplier_id . " OR supplier3=" . $supplier_id . " OR supplier4 = " . $supplier_id . " OR supplier5 = " . $supplier_id . ") group by sma_products.id";
       // echo   $query;  
        $q = $this->db->query($query);
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }
    public function getExpiredProductBySupplierAndExpDate($supplier_id,$date)
    {
        // if($date == '')
        // {
        //     $date = 'NOW()';
        // }
        $this->db->select('purchases.reference_no,purchases.date,purchase_items.*')
        ->from('purchase_items')
        ->join('purchases','purchases.id = purchase_items.purchase_id')
        ->where(array('purchases.supplier_id'=>$supplier_id));
        if($date == '')
            $this->db->where('expiry <= NOW()');
        else
            $this->db->where(array('expiry <='=> $date));
        $this->db->where('expiry !=','0000-00-00');
        $this->db->where('quantity_balance >', 0);
        $q = $this->db->get();
        //echo $this->db->last_query(); die();
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }
    public function getPurchaseOrder()
    {

        $query = "SELECT sma_purchase_order.*, sma_companies.name FROM `sma_purchase_order`, sma_companies where sma_purchase_order.supplier_id = sma_companies.id";
        
        $q = $this->db->query($query);
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }
    public function getPurchaseOrderById($id)
    {

        $query = "SELECT sma_purchase_order.*, sma_companies.name FROM `sma_purchase_order`, sma_companies where sma_purchase_order.supplier_id = sma_companies.id";
        
            $query .= " and sma_purchase_order.po_no = '" . $id . "'";
        $q = $this->db->query($query);
       if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }
     
    
    public function getAllProducts()
    {
        $q = $this->db->get('products');
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function getProductByID($id)
    {
        $q = $this->db->get_where('products', array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function getProductsByCode($code)
    {
        $this->db->select('*')->from('products')->like('code', $code, 'both');
        $q = $this->db->get();
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
    }

    public function getProductByCode($code)
    {
        $q = $this->db->get_where('products', array('code' => $code), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function getProductByName($name)
    {
        $q = $this->db->get_where('products', array('name' => $name), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function getAllPurchases()
    {
        $q = $this->db->get('purchases');
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
    }

    public function getAllPurchaseItems($purchase_id)
    {

        $this->db->select('purchase_items.*,DATE_FORMAT(sma_purchase_items.expiry, "%m/%Y") as expiry_show , tax_rates.code as tax_code, tax_rates.name as tax_name, tax_rates.rate as tax_rate, products.unit, products.details as details, product_variants.name as variant, units.name as unit_name')
            ->join('products', 'products.id=purchase_items.product_id', 'left')
            ->join('product_variants', 'product_variants.id=purchase_items.option_id', 'left')
            ->join('tax_rates', 'tax_rates.id=purchase_items.tax_rate_id', 'left')
            ->join('units','units.id=purchase_items.product_unit_id','left')
            ->group_by('purchase_items.id')
            ->order_by('id', 'asc');
        $q = $this->db->get_where('purchase_items', array('purchase_id' => $purchase_id));

        //echo $this->db->last_query();
       // die();
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }
    public function getAllExpiryItems($expiry_id)
    {

        $this->db->select('expiry_items.*,DATE_FORMAT(sma_expiry_items.expiry_date, "%m/%Y") as expiry_show , tax_rates.code as tax_code, tax_rates.name as tax_name, tax_rates.rate as tax_rate, units.name as unit_name, purchases.reference_no as invoice_no, purchases.date as invoice_date')
            ->join('purchases', 'purchases.id = expiry_items.purchase_id','left')
            ->join('products', 'products.id=expiry_items.product_id', 'left')
            ->join('tax_rates', 'tax_rates.id=expiry_items.tax_id', 'left')
            ->join('units','units.id=expiry_items.unit','left')
            ->group_by('expiry_items.id')
            ->order_by('id', 'asc');
        $q = $this->db->get_where('expiry_items', array('expiry_items.expiry_id' => $expiry_id));

        //echo $this->db->last_query();
       // die();
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }
    public function getAllOrderItems($po_no)
    {
//         $q = $this->db->query("select sma_purchase_order_items.*,sma_products.name,
// ifnull((select sma_categories.name from sma_categories where sma_categories.id = sma_products.category_id),'') category,
// ifnull((select sma_categories.name from sma_categories where sma_categories.id = sma_products.subcategory_id),'') subcategory,
// sma_products.gname, sma_products.alert_quantity,sma_products.tax_rate gst,
// sma_units.name unit,
// ifnull((SELECT sum(sma_warehouses_products.quantity) from sma_warehouses_products, sma_purchase_items where sma_warehouses_products.batch_no = sma_purchase_items.batch_no AND sma_warehouses_products.product_id = swp.product_id and sma_purchase_items.expiry<=now()),0) expired,
// (ifnull(sum(swp.quantity),0) - (SELECT expired)) avlbl_qty
// from sma_purchase_order_items
// LEFT join sma_products on (sma_purchase_order_items.product_id = sma_products.id)
// left join sma_warehouses_products swp on (swp.product_id = sma_purchase_order_items.product_id)
// left join sma_units on (sma_units.id = sma_products.purchase_unit)
// where sma_purchase_order_items.po_no='".$po_no."' group by sma_purchase_order_items.product_id");

        $q = $this->db->query("select sma_purchase_order_items.*,sma_products.name,
ifnull((select sma_categories.name from sma_categories where sma_categories.id = sma_products.category_id),'') category,
ifnull((select sma_categories.name from sma_categories where sma_categories.id = sma_products.subcategory_id),'') subcategory,
sma_products.gname, sma_products.alert_quantity,sma_products.tax_rate gst, sma_products.unit, sma_products.sale_unit, sma_products.purchase_unit,
ifnull((SELECT sum(sma_warehouses_products.quantity) from sma_warehouses_products, sma_purchase_items where sma_warehouses_products.batch_no = sma_purchase_items.batch_no AND sma_warehouses_products.product_id = swp.product_id and sma_purchase_items.expiry<=now()),0) expired,
(ifnull(sum(swp.quantity),0) - (SELECT expired)) avlbl_qty
from sma_purchase_order_items
LEFT join sma_products on (sma_purchase_order_items.product_id = sma_products.id)
left join sma_warehouses_products swp on (swp.product_id = sma_purchase_order_items.product_id)
where sma_purchase_order_items.po_no='".$po_no."' group by sma_purchase_order_items.product_id");
        
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }


    public function getItemByID($id)
    {
        $q = $this->db->get_where('purchase_items', array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function getTaxRateByName($name)
    {
        $q = $this->db->get_where('tax_rates', array('name' => $name), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function getPurchaseByID($id)
    {
        $q = $this->db->get_where('purchases', array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }
    public function getPurchaseByReference($reference_no,$supplier_id,$user_id,$id = NULL)
    {
        $this->db->where(array('reference_no' => $reference_no,'supplier_id'=>$supplier_id,'deleted'=>0));
        if($user_permission_id->user_permission->all_ids)
            $this->db->where_in('created_by',$user_permission_id->user_permission->all_ids);
        if($id)
            $this->db->where(array('id!='=>$id));
        $q = $this->db->get('purchases',1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }
    public function getExpiryByID($id)
    {
        $q = $this->db->get_where('expiry', array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function getProductOptionByID($id)
    {
        $q = $this->db->get_where('product_variants', array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function getProductWarehouseOptionQty($option_id, $warehouse_id)
    {
        $q = $this->db->get_where('warehouses_products_variants', array('option_id' => $option_id, 'warehouse_id' => $warehouse_id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function addProductOptionQuantity($option_id, $warehouse_id, $quantity, $product_id)
    {
        if ($option = $this->getProductWarehouseOptionQty($option_id, $warehouse_id)) {
            $nq = $option->quantity + $quantity;
            if ($this->db->update('warehouses_products_variants', array('quantity' => $nq), array('option_id' => $option_id, 'warehouse_id' => $warehouse_id))) {
                return TRUE;
            }
        } else {
            if ($this->db->insert('warehouses_products_variants', array('option_id' => $option_id, 'product_id' => $product_id, 'warehouse_id' => $warehouse_id, 'quantity' => $quantity))) {
                return TRUE;
            }
        }
        return FALSE;
    }

    public function resetProductOptionQuantity($option_id, $warehouse_id, $quantity, $product_id)
    {
        if ($option = $this->getProductWarehouseOptionQty($option_id, $warehouse_id)) {
            $nq = $option->quantity - $quantity;
            if ($this->db->update('warehouses_products_variants', array('quantity' => $nq), array('option_id' => $option_id, 'warehouse_id' => $warehouse_id))) {
                return TRUE;
            }
        } else {
            $nq = 0 - $quantity;
            if ($this->db->insert('warehouses_products_variants', array('option_id' => $option_id, 'product_id' => $product_id, 'warehouse_id' => $warehouse_id, 'quantity' => $nq))) {
                return TRUE;
            }
        }
        return FALSE;
    }

    public function getOverSoldCosting($product_id)
    {
        $q = $this->db->get_where('costing', array('overselling' => 1));
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

   /* public function addPurchase($data, $items)
    {
         
        if ($this->db->insert('purchases', $data)) {
            $purchase_id = $this->db->insert_id();
            // if ($this->site->getReference('po') == $data['reference_no']) {
            //     $this->site->updateReference('po');
            // }

            if ($this->site->getReference('lot') == $data['lot_no']) {
                $this->site->updateReference('lot');

            }
            //die(0);
            $i = 1;
            foreach ($items as $item) {
               // $batch_no = $item['batch_no'];
               // $item['batch_no'] .= '/'.$i;
                $item['purchase_id'] = $purchase_id;
                $this->db->insert('purchase_items', $item);
                
                if ($this->Settings->update_cost) {
                    $this->db->update('products', array('cost' => $item['real_unit_cost']), array('id' => $item['product_id']));
                }
                // if($item['option_id']) {
                //     $this->db->update('product_variants', array('cost' => $item['real_unit_cost']), array('id' => $item['option_id'], 'product_id' => $item['product_id']));
                // }
                if ($data['status'] == 'received' || $data['status'] == 'returned') {
                    $this->updateAVCO(array('product_id' => $item['product_id'], 'warehouse_id' => $item['warehouse_id'], 'quantity' => $item['quantity'], 'cost' => $item['real_unit_cost'], 'lot_no' => $item['lot_no'], 'batch_no' => $item['batch_no'], 'mrp' => $item['mrp'], 'status' => $data['status']));
                    $rcv_operator = "+";
                    $bal_operator = "-";
                    if($data['status'] == 'returned'){
                        $rcv_operator = "-";
                        $bal_operator = "+";
                    }
                    $query = "update sma_purchase_order_items set received_qty = (received_qty ".$rcv_operator . $item['quantity']."), balance_qty = (balance_qty ".$bal_operator . $item['quantity'].") where po_no = '".$data['po_no']."' and product_id=" . $item['product_id'];
                    $this->db->query($query);

                    $query = "update sma_purchase_order set status='partial' where po_no='".$data['po_no']."'";
                    $this->db->query($query);
                }
                if ($data['status'] == 'pending' || $data['status'] == 'ordered') {
                    $this->updateAVCO(array('product_id' => $item['product_id'], 'warehouse_id' => $item['warehouse_id'], 'quantity' => 0, 'cost' => $item['real_unit_cost'], 'lot_no' => $item['lot_no'], 'batch_no' => $item['batch_no'], 'mrp' => $item['mrp'], 'status' => $data['status']));
                }

            }
             // if($this->site->getReference('batch') == $batch_no){
             //        $this->site->updateReference('batch');    
             //    }

            if ($data['status'] == 'returned') {
                $this->db->update('purchases', array('return_purchase_ref' => $data['return_purchase_ref'], 'surcharge' => $data['surcharge'],'return_purchase_total' => $data['grand_total'], 'return_id' => $purchase_id), array('id' => $data['purchase_id']));
            }

            if ($data['status'] == 'received' || $data['status'] == 'returned') {
                $this->site->syncQuantity(NULL, $purchase_id);
            }
            return true;
        }
        return false;
    }
    public function updateAVCO($data)
    {
        $wp_details = $this->getWarehouseProductQuantity($data['warehouse_id'], $data['product_id'], $data['lot_no'], $data['batch_no']);
        if ($wp_details) {
            $total_cost = (($wp_details->quantity * $wp_details->avg_cost) + ($data['quantity'] * $data['cost']));
            if($data['status'] == 'received')
                $total_quantity = $wp_details->quantity + $data['quantity'];
            elseif ($data['returned']) {
                $total_quantity = $wp_details->quantity - $data['quantity'];
            }
            if (!empty($total_quantity)) {
                $avg_cost = ($total_cost / $total_quantity);
                $this->db->update('warehouses_products', array('avg_cost' => $avg_cost, 'status' => $data['status'], 'quantity'=>$total_quantity), array('product_id' => $data['product_id'], 'warehouse_id' => $data['warehouse_id'], 'lot_no' => $data['lot_no'], 'batch_no' => $data['batch_no']));
            }
        } else {
            $this->db->insert('warehouses_products', array('product_id' => $data['product_id'], 'warehouse_id' => $data['warehouse_id'], 'avg_cost' => $data['cost'], 'quantity' => $data['quantity'], 'lot_no' => $data['lot_no'], 'batch_no' => $data['batch_no'], 'mrp' => (empty($data['mrp'])?0:$data['mrp']), 'status' => $data['status']));
        }
    }*/
    public function add_stock_field($product_id,$user_id,$stock_update,$operator='+',$stock_info=null)
    {
        $sql = "INSERT INTO `sma_stock_calculator` (`id`, `product_id`, `user_id`, `date_time_string`, `stock_update`, `operator`,stock_info) VALUES (NULL, '".$product_id."', '".$user_id."', now(), '".$stock_update."', '".$operator."','".$stock_info."')";
        if($this->db->query($sql)){
            return $this->db->insert_id();           
        }else{
            return false;
        }
 
    }
     private function getBalanceQuantity($product_id, $warehouse_id = NULL, $purchase_id = NULL) {
        $this->db->select('SUM(COALESCE(quantity_balance, 0)) as stock', False);
        $this->db->where('product_id', $product_id)->where('quantity_balance !=', 0);
        if ($warehouse_id) {
            $this->db->where('warehouse_id', $warehouse_id);
        }
        if($purchase_id)
        {
            $this->db->where('id', $purchase_id);
        }
        $this->db->group_start()->where('status', 'received')->or_where('status', 'partial')->or_where('status','returned')->group_end();
        $q = $this->db->get('purchase_items');
        //echo  $this->db->last_query();
        if ($q->num_rows() > 0) {
            $data = $q->row();
            return $data->stock;
        }
        return 0;
    }
    public function addExpiry($data,$items)
    {
        if($this->db->insert('expiry',$data))
        {
            $expiry_id = $this->db->insert_id();
            foreach ($items as $item) {
                $item['expiry_id'] = $expiry_id;
                $this->db->insert('expiry_items',$item);
                $pur_item = $this->getItemByID($item['purchase_item_id']);
                if($pur_item){
                    $quantity_balance = (float)$pur_item->quantity_balance - (float)$item['quantity'];
                    $this->db->update('purchase_items',array('quantity_balance'=>$quantity_balance),array('id'=>$item['purchase_item_id']));
                    $balance_qty = $this->getBalanceQuantity($item['product_id']);
                    $this->db->update('warehouses_products', array('quantity' => $quantity_balance), array('product_id' => $item['product_id'], 'purchase_id' => $item['purchase_item_id']));
                        //log_message('debug', $this->db->last_query() , false);  
                    $this->db->update('products', array('quantity' => $balance_qty), array('id' => $item['product_id']));
                }
            }
            return true;
        }
        return false;
    }
    public function addPurchase($data, $items)
    {
        // var_dump($items);
        // die();
        if ($this->db->insert('purchases', $data)) {
            $purchase_id = $this->db->insert_id();
            if ($this->site->getReference('po') == $data['reference_no']) {
                $this->site->updateReference('po');
            }
            foreach ($items as $item) {
                $item['purchase_id'] = $purchase_id;
                
                $hsn = $item['hsn'];
                unset($item['hsn']);

                $this->db->insert('purchase_items', $item);
                $item_id = $this->db->insert_id();

                if ($this->Settings->update_cost && $item['status'] !='returned') {
                    //'tax_rate' => $item['tax_rate_id'],
                    $update_item = array('cost' => $item['real_unit_cost'],'hsn'=>$hsn,'price'=>$item['mrp']);
                    $taxObject = $this->site->getTaxRateByID($item['tax_rate_id']);
                    if($taxObject)
                    {
                        if($taxObject->gst_check)
                            $update_item['tax_rate'] = $item['tax_rate_id'];
                    }
                    $this->db->update('products', $update_item, array('id' => $item['product_id']));
                }
                if($item['option_id']) {
                    $this->db->update('product_variants', array('cost' => $item['real_unit_cost']), array('id' => $item['option_id'], 'product_id' => $item['product_id']));
                }
               // var_dump($data);
                
                $item_id = $data['status'] == 'returned' ? $item['purchase_item_id'] : $item_id;
                if ($data['status'] == 'received' || $data['status'] == 'returned') {

                    $this->updateAVCO(array(
                        'product_id' => $item['product_id'], 
                        'warehouse_id' => $item['warehouse_id'], 
                        'quantity' => $item['quantity'], 
                        'batch_no' => $item['batch_no'],
                        'purchase_id' => $item_id,
                        'cost' => $item['real_unit_cost'],
                        'mrp' => $item['mrp']
                        ));
                        
                }
                //--------------------------------

                //--------------------------------
            }
           // die();
           //return true;
            if ($data['status'] == 'returned') {
                $this->db->update('purchases', array('return_purchase_ref' => $data['return_purchase_ref'], 'surcharge' => $data['surcharge'],'return_purchase_total' => $data['grand_total'], 'return_id' => $purchase_id), array('id' => $data['purchase_id']));
            }

            if ($data['status'] == 'received' || $data['status'] == 'returned') {
                $this->site->syncQuantity(NULL, $purchase_id);
            }
            return true;
        }
        return false;
    }
    public function updateAVCO($data)
    {
       //var_dump($data); //die();
       // var_dump($this->getWarehouseProductQuantity($data['warehouse_id'], $data['product_id'],'','', $data['purchase_id']);
        //die();
        //echo '<pre>';
        //var_dump($data);
        if ($wp_details = $this->getWarehouseProductQuantity($data['warehouse_id'], $data['product_id'], $data['purchase_id'])) {
            $total_cost = (($wp_details->quantity * $wp_details->avg_cost) + ($data['quantity'] * $data['cost']));
            $total_quantity = $wp_details->quantity + $data['quantity'];
           // var_dump($total_quantity);
            if (!empty($total_quantity)) {
                $avg_cost = ($total_cost / $total_quantity);

                $this->db->update('warehouses_products', array('avg_cost' => $avg_cost), array('product_id' => $data['product_id'],'purchase_id' => $data['purchase_id']));
               // echo 'update';
             // echo $this->db->last_query();
               //var_dump($data);
            }
        } else {
            $d = array('product_id' => $data['product_id'], 'warehouse_id' => $data['warehouse_id'],'batch_no' => $data['batch_no'], 'avg_cost' => $data['cost'], 'quantity' => $data['quantity'],
                'purchase_id' => $data['purchase_id'], 'mrp' => ($data['mrp']==null?0:$data['mrp'])
                );
            //var_dump($d);
         
            $this->db->insert('warehouses_products', $d); 
           //echo $this->db->last_query();
        }
       //die(); 
    }
    public function addPurchaseOrder($data, $items)
    {
         //var_dump($data, $items);
        // die(0);
        if ($this->db->insert('purchase_order', $data)) {
            $purchase_id = $this->db->insert_id();
            
            //die(0);
            $i = 1;
            foreach ($items as $item) {
                
                //$item['purchase_id'] = $purchase_id;
                $this->db->insert('purchase_order_items', $item);
                

            }
             if($this->site->getReference('batch') == $batch_no){
                    $this->site->updateReference('batch');    
                }

            if ($data['status'] == 'returned') {
                $this->db->update('purchases', array('return_purchase_ref' => $data['return_purchase_ref'], 'surcharge' => $data['surcharge'],'return_purchase_total' => $data['grand_total'], 'return_id' => $purchase_id), array('id' => $data['purchase_id']));
            }

            if ($data['status'] == 'received' || $data['status'] == 'returned') {
                $this->site->syncQuantity(NULL, $purchase_id);
            }
            return true;
        }
        return false;
    }
    public function updateWarehouse($data)
    {
        if(count($data)>0){
            foreach ($data as $key => $value) {
                //echo $value->id;
                if(!empty($value->id)){
                    $this->db->delete('warehouses_products', array('purchase_id' => $value->id));
                }
            }
        }
        return true;
    }
    public function updatePurchase($id, $data, $items = array())
    {
        //echo '<pre>';
        $opurchase = $this->getPurchaseByID($id);
        $oitems = $this->getAllPurchaseItems($id);
        //var_dump($items);
        
        //die();
        if ($this->db->update('purchases', $data, array('id' => $id)) && $this->db->delete('purchase_items', array('purchase_id' => $id)) && $this->updateWarehouse($oitems)) {
            $purchase_id = $id;
          // echo $id;
           
            
            //die();
            foreach ($items as $k=>$item) {
                //update for purchase id
                $item['purchase_id'] = $id;

              //  var_dump($item);
                //die();
                $hsn = $item['hsn'];
                unset($item['hsn']);
                $this->db->insert('purchase_items', $item);
                $item_id = $this->db->insert_id();
                //$item['purchase_id'] = $item_id;
                if ($this->Settings->update_cost) {
                    //'tax_rate' => $item['tax_rate_id'],
                    $update_item = array('cost' => $item['real_unit_cost'],'hsn'=>$hsn,'price'=>$item['mrp']);
                    $taxObject = $this->site->getTaxRateByID($item['tax_rate_id']);
                    if($taxObject)
                    {
                        if($taxObject->gst_check)
                            $update_item['tax_rate'] = $item['tax_rate_id'];
                    }
                    $this->db->update('products', $update_item, array('id' => $item['product_id']));
                }
                if ($data['status'] == 'received' || $data['status'] == 'partial') {
                   // var_dump($item);
                    //update for purchase item id
                    $item['purchase_id'] = $item_id;
                    $items[$k] = (object)$item;
                    $this->updateAVCO(array('product_id' => $item['product_id'], 'warehouse_id' => $item['warehouse_id'], 'quantity' => $item['quantity'], 'cost' => $item['real_unit_cost'], 'lot_no' => $data['lot_no'], 'batch_no' => $item['batch_no'], 'mrp' => $item['mrp'], 'status' => $data['status']
                        , 'purchase_id' => $item_id));
                }
            }
            
            $items = (object)$items;
            //var_dump($items);
            $this->site->syncQuantity(NULL, NULL, $items);
             $this->site->syncQuantity(NULL, $id);
            /*$this->site->syncQuantity(NULL, NULL, $oitems);
            if ($data['status'] == 'received' || $data['status'] == 'partial') {
                $this->site->syncQuantity(NULL, $id);
                foreach ($oitems as $oitem) {
                    $this->updateAVCO(array('product_id' => $oitem->product_id, 'warehouse_id' => $oitem->warehouse_id, 'quantity' => (0-$oitem->quantity), 'cost' => $oitem->real_unit_cost, 'lot_no' => $oitem->lot_no, 'batch_no' => $oitem->batch_no, 'mrp' => $oitem->mrp, 'status' => $data['status']
                        ));
                }
            }*/
            $this->site->syncPurchasePayments($id);
            return true;
        }

        return false;
    }
    public function updatePurchaseOrder($id, $data, $items = array())
    {
        $opurchase = $this->getPurchaseByID($id);
        $oitems = $this->getAllPurchaseItems($id);
        // var_dump($items);
        // die();
        if ($this->db->update('purchase_order', $data, array('po_no' => $id)) && $this->db->delete('purchase_order_items', array('po_no' => $id))) {
            $purchase_id = $id;
            foreach ($items as $item) {
                //$item['purchase_id'] = $id;
                $this->db->insert('purchase_order_items', $item);
                
            }
           
            return true;
        }

        return false;
    }

    public function updateStatus($id, $status, $note)
    {
        // $purchase = $this->getPurchaseByID($id);
        $items = $this->site->getAllPurchaseItems($id);

        if ($this->db->update('purchases', array('status' => $status, 'note' => $note), array('id' => $id))) {
            foreach ($items as $item) {
                $qb = $status == 'completed' ? ($item->quantity_balance + ($item->quantity - $item->quantity_received)) : $item->quantity_balance;
                $qr = $status == 'completed' ? $item->quantity : $item->quantity_received;
                $this->db->update('purchase_items', array('status' => $status, 'quantity_balance' => $qb, 'quantity_received' => $qr), array('id' => $item->id));
                $this->updateAVCO(array('product_id' => $item->product_id, 'warehouse_id' => $item->warehouse_id, 'quantity' => $item->quantity, 'cost' => $item->real_unit_cost));
            }
            $this->site->syncQuantity(NULL, NULL, $items);
            return true;
        }
        return false;
    }
    public function checkWithSale($id)  
    {
        $q = $this->db->query("SELECT count(id) as cnt FROM {$this->db->dbprefix('sale_items')} WHERE {$this->db->dbprefix('sale_items')}.purchase_item_id in (select {$this->db->dbprefix('purchase_items')}.id from {$this->db->dbprefix('purchase_items')}, {$this->db->dbprefix('purchases')} where {$this->db->dbprefix('purchase_items')}.purchase_id = {$this->db->dbprefix('purchases')}.id and {$this->db->dbprefix('purchases')}.id={$id}) and {$this->db->dbprefix('sale_items')}.deleted=0");
        log_message('debug',$this->db->last_query());
        $row = $q->row();
        return $row->cnt;

    }
    public function deletePurchase($id)
    {
        $purchase = $this->getPurchaseByID($id);
        $purchase_items = $this->site->getAllPurchaseItems($id);
        if ($this->db->update('purchase_items',array('deleted'=>1), array('purchase_id' => $id)) && $this->db->update('purchases',array('deleted'=>1), array('id' => $id))) {
            $this->db->update('payments',array('deleted'=>1), array('purchase_id' => $id));
            if ($purchase->status == 'received' || $purchase->status == 'partial') {

                foreach ($purchase_items as $oitem) {
                    
                    // $this->updateAVCO(array('product_id' => $oitem->product_id, 'warehouse_id' => $oitem->warehouse_id, 'quantity' => (0-$oitem->quantity), 
                    //     'cost' => $oitem->real_unit_cost, 
                    //     'lot_no' => $oitem->lot_no, 
                    //     'batch_no' => $oitem->lot_no, 
                    //     'purchase_id' => $oitem->id,
                    //     'status' => 'delete'));

                    $this->db->update('warehouses_products',array('deleted'=>1), array('purchase_id'=>$oitem->id));

                    //echo $this->db->last_query();
                   // die();
                    // $received = $oitem->quantity_received ? $oitem->quantity_received : $oitem->quantity;
                    // if ($oitem->quantity_balance < $received) {
                    //     $clause = array('purchase_id' => NULL, 'transfer_id' => NULL, 'product_id' => $oitem->product_id, 'warehouse_id' => $oitem->warehouse_id, 'option_id' => $oitem->option_id);
                    //     if ($pi = $this->site->getPurchasedItem($clause)) {
                    //         $quantity_balance = $pi->quantity_balance + ($oitem->quantity_balance - $received);
                    //         $this->db->update('purchase_items', array('quantity_balance' => $quantity_balance), $clause);
                    //     } else {
                    //         $clause['quantity'] = 0;
                    //         $clause['item_tax'] = 0;
                    //         $clause['quantity_balance'] = ($oitem->quantity_balance - $received);
                    //         $this->db->insert('purchase_items', $clause);
                    //     }
                    // }
                }
            }
            $this->site->syncQuantity(NULL, NULL, $purchase_items);
            return true;
        }
        return FALSE;
    }

    public function getWarehouseProductQuantity($warehouse_id, $product_id, $purchase_id=NULL)
    {
        $arr = array(
                'warehouse_id'  => $warehouse_id,
                'product_id'    => $product_id,
                'purchase_id'    => $purchase_id,
            );
        // if(!is_null($lot_no))
        // {
        //     $arr = array(
        //         'warehouse_id'  => $warehouse_id,
        //         'product_id'    => $product_id,
        //         'lot_no'        => $lot_no
        //     );
        // }
        // if(!is_null($batch_no)){
        //     $arr = array(
        //         'warehouse_id'  => $warehouse_id,
        //         'product_id'    => $product_id,
        //         'lot_no'        => $lot_no,
        //         'batch_no'      => $batch_no
        //     );   
        // }
        $q = $this->db->get_where('warehouses_products', $arr, 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function getPurchasePayments($purchase_id)
    {
        $this->db->order_by('id', 'asc');
        $q = $this->db->get_where('payments', array('purchase_id' => $purchase_id));
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
    }

    public function getPaymentByID($id)
    {
        $q = $this->db->get_where('payments', array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }

        return FALSE;
    }

    public function getPaymentsForPurchase($purchase_id)
    {
        $this->db->select('payments.date, payments.paid_by, payments.amount, payments.reference_no, users.first_name, users.last_name, type')
            ->join('users', 'users.id=payments.created_by', 'left');
        $q = $this->db->get_where('payments', array('purchase_id' => $purchase_id));
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function addPayment($data = array())
    {
        if ($this->db->insert('payments', $data)) {
            if ($this->site->getReference('pay') == $data['reference_no']) {
                $this->site->updateReference('ppay');
            }
            $this->site->syncPurchasePayments($data['purchase_id']);
            return true;
        }
        return false;
    }

    public function updatePayment($id, $data = array())
    {
        if ($this->db->update('payments', $data, array('id' => $id))) {
            $this->site->syncPurchasePayments($data['purchase_id']);
            return true;
        }
        return false;
    }

    public function deletePayment($id)
    {
        $opay = $this->getPaymentByID($id);
        if ($this->db->delete('payments', array('id' => $id))) {
            $this->site->syncPurchasePayments($opay->purchase_id);
            return true;
        }
        return FALSE;
    }

    public function getProductOptions($product_id)
    {
        $q = $this->db->get_where('product_variants', array('product_id' => $product_id));
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function getProductVariantByName($name, $product_id)
    {
        $q = $this->db->get_where('product_variants', array('name' => $name, 'product_id' => $product_id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function getExpenseByID($id)
    {
        $q = $this->db->get_where('expenses', array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function addExpense($data = array())
    {
        if ($this->db->insert('expenses', $data)) {
            if ($this->site->getReference('ex') == $data['reference']) {
                $this->site->updateReference('ex');
            }
            return true;
        }
        return false;
    }

    public function updateExpense($id, $data = array())
    {
        if ($this->db->update('expenses', $data, array('id' => $id))) {
            return true;
        }
        return false;
    }

    public function deleteExpense($id)
    {
        if ($this->db->delete('expenses', array('id' => $id))) {
            return true;
        }
        return FALSE;
    }

    public function getQuoteByID($id)
    {
        $q = $this->db->get_where('quotes', array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function getAllQuoteItems($quote_id)
    {
        $q = $this->db->get_where('quote_items', array('quote_id' => $quote_id));
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function getReturnByID($id)
    {
        $q = $this->db->get_where('return_purchases', array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function getAllReturnItems($return_id)
    {
        $this->db->select('return_purchase_items.*, products.details as details, product_variants.name as variant')
            ->join('products', 'products.id=return_purchase_items.product_id', 'left')
            ->join('product_variants', 'product_variants.id=return_purchase_items.option_id', 'left')
            ->group_by('return_purchase_items.id')
            ->order_by('id', 'asc');
        $q = $this->db->get_where('return_purchase_items', array('return_id' => $return_id));
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
    }

    public function getPurcahseItemByID($id)
    {
        $q = $this->db->get_where('purchase_items', array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function returnPurchase($data = array(), $items = array())
    {

        $purchase_items = $this->site->getAllPurchaseItems($data['purchase_id']);

        if ($this->db->insert('return_purchases', $data)) {
            $return_id = $this->db->insert_id();
            if ($this->site->getReference('rep') == $data['reference_no']) {
                $this->site->updateReference('rep');
            }
            foreach ($items as $item) {
                $item['return_id'] = $return_id;
                $this->db->insert('return_purchase_items', $item);

                if ($purchase_item = $this->getPurcahseItemByID($item['purchase_item_id'])) {
                    if ($purchase_item->quantity == $item['quantity']) {
                        $this->db->delete('purchase_items', array('id' => $item['purchase_item_id']));
                    } else {
                        $nqty = $purchase_item->quantity - $item['quantity'];
                        $bqty = $purchase_item->quantity_balance - $item['quantity'];
                        $rqty = $purchase_item->quantity_received - $item['quantity'];
                        $tax = $purchase_item->unit_cost - $purchase_item->net_unit_cost;
                        $discount = $purchase_item->item_discount / $purchase_item->quantity;
                        $item_tax = $tax * $nqty;
                        $item_discount = $discount * $nqty;
                        $subtotal = $purchase_item->unit_cost * $nqty;
                        $this->db->update('purchase_items', array('quantity' => $nqty, 'quantity_balance' => $bqty, 'quantity_received' => $rqty, 'item_tax' => $item_tax, 'item_discount' => $item_discount, 'subtotal' => $subtotal), array('id' => $item['purchase_item_id']));
                    }

                }
            }
            $this->calculatePurchaseTotals($data['purchase_id'], $return_id, $data['surcharge']);
            $this->site->syncQuantity(NULL, NULL, $purchase_items);
            $this->site->syncQuantity(NULL, $data['purchase_id']);
            return true;
        }
        return false;
    }

    public function calculatePurchaseTotals($id, $return_id, $surcharge)
    {
        $purchase = $this->getPurchaseByID($id);
        $items = $this->getAllPurchaseItems($id);
        if (!empty($items)) {
            $total = 0;
            $product_tax = 0;
            $order_tax = 0;
            $product_discount = 0;
            $order_discount = 0;
            foreach ($items as $item) {
                $product_tax += $item->item_tax;
                $product_discount += $item->item_discount;
                $total += $item->net_unit_cost * $item->quantity;
            }
            if ($purchase->order_discount_id) {
                $percentage = '%';
                $order_discount_id = $purchase->order_discount_id;
                $opos = strpos($order_discount_id, $percentage);
                if ($opos !== false) {
                    $ods = explode("%", $order_discount_id);
                    $order_discount = (($total + $product_tax) * (Float)($ods[0])) / 100;
                } else {
                    $order_discount = $order_discount_id;
                }
            }
            if ($purchase->order_tax_id) {
                $order_tax_id = $purchase->order_tax_id;
                if ($order_tax_details = $this->site->getTaxRateByID($order_tax_id)) {
                    if ($order_tax_details->type == 2) {
                        $order_tax = $order_tax_details->rate;
                    }
                    if ($order_tax_details->type == 1) {
                        $order_tax = (($total + $product_tax - $order_discount) * $order_tax_details->rate) / 100;
                    }
                }
            }
            $total_discount = $order_discount + $product_discount;
            $total_tax = $product_tax + $order_tax;
            $grand_total = $total + $total_tax + $purchase->shipping - $order_discount + $surcharge;
            $data = array(
                'total' => $total,
                'product_discount' => $product_discount,
                'order_discount' => $order_discount,
                'total_discount' => $total_discount,
                'product_tax' => $product_tax,
                'order_tax' => $order_tax,
                'total_tax' => $total_tax,
                'grand_total' => $grand_total,
                'return_id' => $return_id,
                'surcharge' => $surcharge
            );

            if ($this->db->update('purchases', $data, array('id' => $id))) {
                return true;
            }
        } else {
            $this->db->delete('purchases', array('id' => $id));
        }
        return FALSE;
    }

    public function getExpenseCategories()
    {
        $q = $this->db->get('expense_categories');
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function getExpenseCategoryByID($id)
    {
        $q = $this->db->get_where("expense_categories", array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    //Gaurav *************************************************************************************

    public function addPurchaseCsv($data, $items)
    {
        if($this->db->insert('purchase_temp', $data))
        {
            $purchase_id = $this->db->insert_id();
            foreach($items as $item)
            {
                $item['purchase_id'] = $purchase_id;
                $this->db->insert('purchase_items_temp',$item);
            }
            return true;
        }
        return false;
    }
    
    public function get_purchase_temp($user_permission_id)
    {
        
       //$user_permission_id = json_decode($this->controller_permission());
       $uid = explode(',', $user_permission_id->user_permission->all_ids);
       //var_dump($uid);
        $this->db->select('*')->where('status',0);
        $this->db->where_in('created_by',$uid);
         $q =$this->db->get('purchase_temp');
        //echo $this->db->last_query();
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return false;
    }
    public function get_purchase_temp_by_invoice($invoiceNo,$user_permission_id)
    {

        $this->db->select('*')->where('reference_no',trim($invoiceNo));
       // $user_permission_id = json_decode($this->controller_permission());

          //$this->db->get_where('purchase_temp',array('invoiceNo'=>$invoiceNo));
        $uid = explode(',', $user_permission_id->user_permission->all_ids);
            
        
         $this->db->where_in('created_by',$uid);
         $q =$this->db->get('purchases');
        
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return false;
    }

    public function get_purchase_items_temp($id)
    {
        
        $q = $this->db->get_where('purchase_items_temp',array('purchase_id'=>$id,'status'=>0));
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return false;
    }

    public function get_supplier_by_name_and_user_id($name,$gst, $user_id)
    {
        if(!empty($gst))
        {
            $this->db->where(array('group_name'=>'supplier',"trim(lower(replace(vat_no,' ','')))="=> strtolower(preg_replace('/\s+/', '',$gst))));
            $this->db->where_in('user_id',$user_id);
            $q = $this->db->get('companies', 1);
            if($q->num_rows() > 0)
                return $q->row();
            return false;
        }
        $this->db->where(array('group_name'=>'supplier',"TRIM(LOWER(DELETE_DOUBLE_SPACES(name)))=" => strtolower(preg_replace('/\s+/', ' ',$name))));
        $this->db->where_in('user_id',$user_id);
        $q = $this->db->get('companies', 1);
        if($q->num_rows() > 0)
            return $q->row();
        return false;
    }

    public function update_status_purchase_temp($id)
    {

        if ($this->db->update('purchase_temp', array('status'=>1), array('id' => (int)$id))) {
            return true;
        }
        return false;
     
    }
    public function update_status_purchase_items_temp($id)
    {

        if ($this->db->update('purchase_items_temp', array('status'=>1), array('id' => (int)$id))) {
            return true;
        }
        return false;
     
    }
    public function getProductByNameAndUser($name,$user_id = null)
    {
        //var_dump($name, $user_id); die();
        $this->db->where(array("TRIM(LOWER(DELETE_DOUBLE_SPACES(name)))=" => strtolower(preg_replace('/\s+/', ' ',$name))));
        if($user_id)
            $this->db->where_in('user_id', $user_id);
        $q = $this->db->get('products',1);
        //echo $this->db->last_query(); die();
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

     public function getTaxRateByNameAndRate($name,$rate, $uid = null)
    {
        $this->db->where(array("TRIM(LOWER(DELETE_DOUBLE_SPACES(name)))=" => strtolower(preg_replace('/\s+/', ' ',$name)),'rate'=>$rate));
        if($uid)
            $this->db->where_in('user_id', $uid);
        $q = $this->db->get('tax_rates', 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

   

}
