


<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Settings_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function updateLogo($photo)
    {
        $logo = array('logo' => $photo);
        if ($this->db->update('settings', $logo)) {
            return true;
        }
        return false;
    }

    public function updateLoginLogo($photo)
    {
        $logo = array('logo2' => $photo);
        if ($this->db->update('settings', $logo)) {
            return true;
        }
        return false;
    }

    public function getSettings()
    {
        $q = $this->db->get('settings');
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function getDateFormats()
    {
        $q = $this->db->get('date_format');
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function newContact($data)
    {
        if ($this->db->insert('contacts', $data)) {
            return true;
        }
        return false;
    }
    public function updateContact($data,$id)
    {
        $this->db->where('id',$id);
        if ($this->db->update('contacts', $data)) {
            return true;
        }
        return false;
    }

    public function deleteContact($id)
    {
        $this->db->where('id',$id);
        if($this->db->delete('contacts'))
        {
            return true;
        }
        return false;
    }

    public function updateSetting($data)
    {
        $this->db->where('setting_id', 1);
        if ($this->db->update('settings', $data)) {
            return true;
        }
        return false;
    }

    public function addTaxRate($data)
    {
        if ($this->db->insert('tax_rates', $data)) {
            return true;
        }
        return false;
    }
    public function addTaxRateReturnId($data)
    {
        if ($this->db->insert('tax_rates', $data)) {
            return $this->db->insert_id();
        }
        return false;
    }

    public function updateTaxRate($id, $data = array())
    {
        $this->db->where('id', $id);
        if ($this->db->update('tax_rates', $data)) {
            return true;
        }
        return false;
    }

    public function getAllTaxRates()
    {
        $q = $this->db->get('tax_rates');
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function getTaxRateByID($id)
    {
        $q = $this->db->get_where('tax_rates', array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    /*Added By Sangita*/
    public function addTaxRateHSN($data)
    {
        if ($this->db->insert('tax_rates_hsn', $data)) {
            return true;
        }
        return false;
    }

    public function updateTaxRateHSN($id, $data = array())
    {
        $this->db->where('id', $id);
        if ($this->db->update('tax_rates_hsn', $data)) {
            return true;
        }
        return false;
    }

    public function getAllTaxRatesHSN()
    {
        $q = $this->db->get('tax_rates_hsn');
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function getTaxRateByIDHSN($id)
    {
        $q = $this->db->get_where('tax_rates_hsn', array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }
    /*Added By Sangita*/

    public function addWarehouse($data)
    {
        if ($this->db->insert('warehouses', $data)) {
            return true;
        }
        return false;
    }

    public function updateWarehouse($id, $data = array())
    {
        $this->db->where('id', $id);
        if ($this->db->update('warehouses', $data)) {
            return true;
        }
        return false;
    }

    public function getAllWarehouses()
    {
        $q = $this->db->get('warehouses');
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function getWarehouseByID($id)
    {
        $q = $this->db->get_where('warehouses', array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function deleteTaxRate($id)
    {
        if ($this->db->delete('tax_rates', array('id' => $id))) {
            return true;
        }
        return FALSE;
    }

    public function deleteInvoiceType($id)
    {
        if ($this->db->delete('invoice_types', array('id' => $id))) {
            return true;
        }
        return FALSE;
    }

    public function deleteWarehouse($id)
    {
        if ($this->db->delete('warehouses', array('id' => $id)) && $this->db->delete('warehouses_products', array('warehouse_id' => $id))) {
            return true;
        }
        return FALSE;
    }

    public function addCustomerGroup($data)
    {
        if ($this->db->insert('customer_groups', $data)) {
            return true;
        }
        return false;
    }

    public function updateCustomerGroup($id, $data = array())
    {
        $this->db->where('id', $id);
        if ($this->db->update('customer_groups', $data)) {
            return true;
        }
        return false;
    }

    public function getAllCustomerGroups()
    {
        $q = $this->db->get('customer_groups');
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function getCustomerGroupByID($id)
    {
        $q = $this->db->get_where('customer_groups', array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function deleteCustomerGroup($id)
    {
        if ($this->db->delete('customer_groups', array('id' => $id))) {
            return true;
        }
        return FALSE;
    }

    public function getGroups()
    {
        $this->db->where('id >', 4);
        $q = $this->db->get('groups');
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function getGroupByID($id)
    {
        $q = $this->db->get_where('groups', array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function getGroupPermissions($id)
    {
        $q = $this->db->get_where('permissions', array('group_id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function GroupPermissions($id)
    {
        $q = $this->db->get_where('permissions', array('group_id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->result_array();
        }
        return FALSE;
    }

    public function updatePermissions($id, $data = array())
    {
        //$implodeArray = implode(', ', $data);
        foreach($data as $key=>$val){
            if(isset($str)){
                 $str .= ', `'.$key.'`=\''.$val.'\'';
            }else{
                $str = '`'.$key.'`=\''.$val.'\'';
            }
           
        }
        //print_r($str);
        //$data = array('products-index'=>"1");
        //echo "UPDATE `sma_permissions` SET  $str  WHERE  `sma_permissions`.`group_id` =$id;";exit;
        $this->db->query("UPDATE `sma_permissions` SET  $str  WHERE  `sma_permissions`.`group_id` =$id;");
        //$this->db->update('permissions', $data, array('group_id' => $id));
        //echo $this->db->last_query();
        //exit;
        return true;
        
        
//        if ($this->db->update('permissions', $data, array('group_id' => $id)) && $this->db->update('users', array('show_price' => $data['products-price'], 'show_cost' => $data['products-cost']), array('group_id' => $id))) {
//            return true;
//        }
//        return false;
    }

    public function addGroup($data)
    {
        if ($this->db->insert("groups", $data)) {
            $gid = $this->db->insert_id();
            $this->db->insert('permissions', array('group_id' => $gid));
            return $gid;
        }
        return false;
    }

    public function updateGroup($id, $data = array())
    {
        $this->db->where('id', $id);
        if ($this->db->update("groups", $data)) {
            return true;
        }
        return false;
    }


    public function getAllCurrencies()
    {
        $q = $this->db->get('currencies');
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function getCurrencyByID($id)
    {
        $q = $this->db->get_where('currencies', array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function addCurrency($data)
    {
        if ($this->db->insert("currencies", $data)) {
            return true;
        }
        return false;
    }

    public function addCapital($data)
    {
        if ($this->db->insert("capital", $data)) {
            return true;
        }
        return false;
    }
    public function updateCurrency($id, $data = array())
    {
        $this->db->where('id', $id);
        if ($this->db->update("currencies", $data)) {
            return true;
        }
        return false;
    }

    public function deleteCurrency($id)
    {
        if ($this->db->delete("currencies", array('id' => $id))) {
            return true;
        }
        return FALSE;
    }

        public function deleteCapital($id)
    {
        if ($this->db->delete("capital", array('id' => $id))) {
            return true;
        }
        return FALSE;
    }
    
    public function getParentCategories()
    {
        $this->db->where('parent_id', NULL)->or_where('parent_id', 0);
        $q = $this->db->get("categories");
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }
    public function getParentCategories_foradmin($user_permission_id=null)
    {

        
        $this->db->where('parent_id', NULL)->or_where('parent_id', 0);
        if($user_permission_id->user_access=='admin' || $user_permission_id->user_access=='user'){
           if($user_permission_id->user_permission->all_ids != ''){
            $array = (array)$user_permission_id->user_permission->all_ids;
                $user_permission = explode(',', $array[0]);
                
                $this->db->where_in('user_id', $user_permission);
            }
        }
        $q = $this->db->get("categories");
        
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }
    public function getCategoryByID($id)
    {
        $q = $this->db->get_where("categories", array('id' => $id), 1);
        
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function getCategoryByCode($code)
    {
        $q = $this->db->get_where('categories', array('code' => $code), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function addCategory($data)
    {
        if ($this->db->insert("categories", $data)) {
            return true;
        }
        return false;
    }

    public function addCategories($data)
    {
      //  $this->db->set($data);
        //echo '<pre>';
        //var_dump($data);
        if ($this->db->insert_batch('categories', $data)) {
            return true;
        }
        return false;
        // echo $this->db->last_query();
    }

    public function updateCapital($id, $data = array())
    {
        if ($this->db->update("capital", $data, array('id' => $id))) {
            return true;
        }
        return false;
    }
    
    public function updateCategory($id, $data = array())
    {
        if ($this->db->update("categories", $data, array('id' => $id))) {
            return true;
        }
        return false;
    }

    public function deleteCategory($id)
    {
        if ($this->db->delete("categories", array('id' => $id))) {
            return true;
        }
        return FALSE;
    }

    public function getPaypalSettings()
    {
        $q = $this->db->get('paypal');
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function updatePaypal($data)
    {
        $this->db->where('id', '1');
        if ($this->db->update('paypal', $data)) {
            return true;
        }
        return FALSE;
    }

    public function getSkrillSettings()
    {
        $q = $this->db->get('skrill');
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function updateSkrill($data)
    {
        $this->db->where('id', '1');
        if ($this->db->update('skrill', $data)) {
            return true;
        }
        return FALSE;
    }

    public function checkGroupUsers($id)
    {
        $q = $this->db->get_where("users", array('group_id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function deleteGroup($id)
    {
        if ($this->db->delete('groups', array('id' => $id))) {
            return true;
        }
        return FALSE;
    }

    public function addVariant($data)
    {
        if ($this->db->insert('variants', $data)) {
            return true;
        }
        return false;
    }

    public function updateVariant($id, $data = array())
    {
        $this->db->where('id', $id);
        if ($this->db->update('variants', $data)) {
            return true;
        }
        return false;
    }

    public function getAllVariants()
    {
        $q = $this->db->get('variants');
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function getVariantByID($id)
    {
        $q = $this->db->get_where('variants', array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function deleteVariant($id)
    {
        if ($this->db->delete('variants', array('id' => $id))) {
            return true;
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

    public function getExpenseCategoryByCode($code)
    {
        $q = $this->db->get_where("expense_categories", array('code' => $code), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function addExpenseCategory($data)
    {
        if ($this->db->insert("expense_categories", $data)) {
            return true;
        }
        return false;
    }

    public function addExpenseCategories($data)
    {
        if ($this->db->insert_batch("expense_categories", $data)) {
            return true;
        }
        return false;
    }

    public function updateExpenseCategory($id, $data = array())
    {
        if ($this->db->update("expense_categories", $data, array('id' => $id))) {
            return true;
        }
        return false;
    }

    public function hasExpenseCategoryRecord($id)
    {
        $this->db->where('category_id', $id);
        return $this->db->count_all_results('expenses');
    }

    public function deleteExpenseCategory($id)
    {
        if ($this->db->delete("expense_categories", array('id' => $id))) {
            return true;
        }
        return FALSE;
    }

    public function addUnit($data)
    {
        if ($this->db->insert("units", $data)) {
            return true;
        }
        return false;
    }

    public function addUnitReturnId($data)
    {
        if ($this->db->insert("units", $data)) {
            return $this->db->insert_id();
        }
        return false;
    }

    public function updateUnit($id, $data = array())
    {
        if ($this->db->update("units", $data, array('id' => $id))) {
            return true;
        }
        return false;
    }

    public function deleteUnit($id)
    {
        if ($this->db->delete("units", array('id' => $id))) {
            $this->db->delete("units", array('base_unit' => $id));
            return true;
        }
        return FALSE;
    }

    public function addPriceGroup($data)
    {
        if ($this->db->insert('price_groups', $data)) {
            return true;
        }
        return false;
    }

    public function updatePriceGroup($id, $data = array())
    {
        $this->db->where('id', $id);
        if ($this->db->update('price_groups', $data)) {
            return true;
        }
        return false;
    }

    public function getAllPriceGroups()
    {
        $q = $this->db->get('price_groups');
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function getPriceGroupByID($id)
    {
        $q = $this->db->get_where('price_groups', array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function deletePriceGroup($id)
    {
        if ($this->db->delete('price_groups', array('id' => $id)) && $this->db->delete('product_prices', array('price_group_id' => $id))) {
            return true;
        }
        return FALSE;
    }

    public function setProductPriceForPriceGroup($product_id, $group_id, $price)
    {
        if ($this->getGroupPrice($group_id, $product_id)) {
            if ($this->db->update('product_prices', array('price' => $price), array('price_group_id' => $group_id, 'product_id' => $product_id))) {
                return true;
            }
        } else {
            if ($this->db->insert('product_prices', array('price' => $price, 'price_group_id' => $group_id, 'product_id' => $product_id))) {
                return true;
            }
        }
        return FALSE;
    }

    public function getGroupPrice($group_id, $product_id)
    {
        $q = $this->db->get_where('product_prices', array('price_group_id' => $group_id, 'product_id' => $product_id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function getProductGroupPriceByPID($product_id, $group_id)
    {
        $pg = "(SELECT {$this->db->dbprefix('product_prices')}.price as price, {$this->db->dbprefix('product_prices')}.product_id as product_id FROM {$this->db->dbprefix('product_prices')} WHERE {$this->db->dbprefix('product_prices')}.product_id = {$product_id} AND {$this->db->dbprefix('product_prices')}.price_group_id = {$group_id}) GP";

        $this->db->select("{$this->db->dbprefix('products')}.id as id, {$this->db->dbprefix('products')}.code as code, {$this->db->dbprefix('products')}.name as name, GP.price", FALSE)
        // ->join('products', 'products.id=product_prices.product_id', 'left')
        ->join($pg, 'GP.product_id=products.id', 'left');
        $q = $this->db->get_where('products', array('products.id' => $product_id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function updateGroupPrices($data = array())
    {
        foreach ($data as $row) {
            if ($this->getGroupPrice($row['price_group_id'], $row['product_id'])) {
                $this->db->update('product_prices', array('price' => $row['price']), array('product_id' => $row['product_id'], 'price_group_id' => $row['price_group_id']));
            } else {
                $this->db->insert('product_prices', $row);
            }
        }
        return true;
    }

    public function deleteProductGroupPrice($product_id, $group_id)
    {
        if ($this->db->delete('product_prices', array('price_group_id' => $group_id, 'product_id' => $product_id))) {
            return TRUE;
        }
        return FALSE;
    }

    public function getBrandByName($name)
    {
        $q = $this->db->get_where('brands', array('name' => $name), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function addBrand($data)
    {
        if ($this->db->insert("brands", $data)) {
            return true;
        }
        return false;
    }

    public function addBrands($data)
    {
        if ($this->db->insert_batch('brands', $data)) {
            return true;
        }
        return false;
    }

    public function updateBrand($id, $data = array())
    {
        if ($this->db->update("brands", $data, array('id' => $id))) {
            return true;
        }
        return false;
    }

    public function deleteBrand($id)
    {
        if ($this->db->delete("brands", array('id' => $id))) {
            return true;
        }
        return FALSE;
    }

    function unitCreate()
    {
        $q = $this->db->query('SELECT * FROM `sma_units` where id=51 or base_unit = 51');
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $unitData[] = $row;
            }
            
        }

        $q = $this->db->query('SELECT * FROM `sma_users` where id in (20,16,21,22,23,24,25,27,28,29,30,32,33,34,36,37,38,39)');
        if($q->num_rows() > 0)
        {
            foreach (($q->result()) as $row) {
                $users[] = $row;
            }
        }
        $newUnit = array();
        foreach ($users as $user ) {
            foreach ($unitData as $unit) {
                
                unset($unit->id);

                $unit->code = strtolower($user->username . '_' . $unit->name);
                $unit->user_id = $user->id;
                $newUnit[] = $unit;
               // var_dump($unit);
            }
        }
       // die();
        return $newUnit;

    }
    public function menu_tree()
    {
        $menu = array();
        $this->db->select('id,menu_name,active')
        ->from('menu');
        $query = $this->db->get();
        foreach ($query->result() as $menu_key => $menu_value) 
        {
            $menu[] = $menu_value;
            $this->db->select('submenu_id,submenu_name,active')
            ->from('submenu')
            ->where('menu_id',$menu_value->id)
            ->where('active',1)
            ->order_by('menu_order','asc');
            $submenu = $this->db->get()->result();
            $menu_value->child = $submenu; 
        }
        return $menu;
    }
    public function create_user_permission($data,$id)
    {
        //var_dump($data);die();
        $check_permission_menu  = $this->db->get_where('permissions',array('user_id'=>$id))->result();
        if($check_permission_menu>0)
        {
            $this->db->delete('permissions',array('user_id'=>$id));
        }
        $user_id = $id;
        if ($data['id']==$user_id) 
        {
            unset($data['id']);
            foreach ($data as $key => $value) {
                $exp_menu = explode("_", $key);
                if($value=="active")
                {
                    $exp_menu = explode("_", $key);
                    if(count($exp_menu)<=2)
                    {
                        $data = array(
                            'user_id' => $user_id,
                            'menu_id' => $exp_menu[1] , 
                        );
                        $this->db->insert('permissions',$data);
                    }
                    if(count($exp_menu)>2 && count($exp_menu)<=4)
                    {
                        $data = array(
                                'user_id' => $user_id,
                                'menu_id' => $exp_menu[1] ,
                                'submenu_id' => $exp_menu[3] , 
                            );
                        $this->db->insert('permissions',$data);
                    }
                }
            }
            return true;
        }
    }
    public function update_group_permission($data,$id)
    {
        //var_dump($data);die();
        if ($data['id']==$id) 
        {
            
            $group = array(
                'name'=>$data['groupName'],
                'description'=>$data['groupName']
            );
            $this->db->where('id',$id);
            $this->db->update('groups',$group);
            unset($data['id']);
            unset($data['groupName']);
            $this->db->delete('group_permission',array('group_id'=>$id));
            foreach ($data as $key => $value) {
                
                $exp_menu = explode("_", $key);
                
                if(count($exp_menu)>2 && count($exp_menu)<=4)
                {
                    $data = array(
                            'group_id' => $id,
                            'menu_id' => $exp_menu[1] ,
                            'submenu_id' => $exp_menu[3] , 
                        );
                    $this->db->insert('group_permission',$data);
                }
                
            }
            return true;
        }
    }
    public function newGroup($data)
    {
        //var_dump($data);die();
        // if ($data['id']==$id) 
        // {
        // }
        $group = array(
            'name'=>$data['groupName'],
            'description'=>$data['groupName']
        );
        $this->db->insert('groups',$group);
        $id = $this->db->insert_id();
        unset($data['groupName']);
        //$this->db->delete('group_permission',array('group_id'=>$id));
        foreach ($data as $key => $value) {
            
            $exp_menu = explode("_", $key);
            
            if(count($exp_menu)>2 && count($exp_menu)<=4)
            {
                $data = array(
                        'group_id' => $id,
                        'menu_id' => $exp_menu[1] ,
                        'submenu_id' => $exp_menu[3] , 
                    );
                $this->db->insert('group_permission',$data);
            }
            
        }
        return true;
    }
    public function select_permission_menu($id)
    {
        $permission_menu = array();
        $this->db->select('id,menu_id')
        ->from('permissions')
        ->where('user_id',$id)
        ->group_by('menu_id');
        $query = $this->db->get();
        foreach ($query->result() as $menu_key => $menu_value) 
        {
            $permission_menu[] = $menu_value;
            $this->db->select('submenu_id')
            ->from('permissions')
            ->where('menu_id',$menu_value->menu_id)
            ->where('user_id',$id)
            ->where('submenu_id!=','0');
            $submenu = $this->db->get()->result();
            $menu_value->child = $submenu; 
        }
        return $permission_menu;
    }

    public function activeGroupPermissions($id)
    {
        $permission_menu = array();
        $this->db->select('id,menu_id')
        ->from('group_permission')
        ->where('group_id',$id)
        ->group_by('menu_id');
        $query = $this->db->get();
        foreach ($query->result() as $menu_key => $menu_value) 
        {
            $permission_menu[] = $menu_value;
            $this->db->select('submenu_id')
            ->from('group_permission')
            ->where('menu_id',$menu_value->menu_id)
            ->where('group_id',$id)
            ->where('submenu_id!=','0');
            $submenu = $this->db->get()->result();
            $menu_value->child = $submenu; 
        }
        return $permission_menu;
    }
    public function select_user_by_id($id){
        return $this->db->get_where('users',array('id'=>$id))->row();
    }

}
