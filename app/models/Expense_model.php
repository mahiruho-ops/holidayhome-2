<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Expense_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function getExpenseByID($id)
    {
    	$this->db->join('expense_categories','expense_categories.id=expenses.category_id')
    	->select('expenses.*,expense_categories.name');
        $q = $this->db->get_where('expenses', array('expenses.id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }
    public function getExpenses($client_id=1)
    {
    	$this->db->join('expense_categories','expense_categories.id=expenses.category_id');
    	
    	$this->db->join('users','users.id=expenses.created_by')
    	->select('expenses.*,users.first_name,users.last_name,expense_categories.name');
    	$q = $this->db->get_where('expenses',array('expenses.client_id'=>$client_id));
    	//echo $this->db->last_query();die();
    	return $q->result();
    }

    public function addExpense($data = array())
    {
        if ($this->db->insert('expenses', $data)) {
            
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

    public function getExpenseCategories($client_id=1)
    {

        
    //    $user_id = $this->session->userdata('user_id');
        $this->db->where('client_id',$client_id);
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
}