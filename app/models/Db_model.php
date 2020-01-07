<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Db_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function getLatestSales()
    {
        if ($this->Settings->restrict_user && !$this->Owner && !$this->Admin) {
            $this->db->where('created_by', $this->session->userdata('user_id'));
        }
        $this->db->order_by('id', 'desc');
        $q = $this->db->get("sales", 5);
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
    }

    public function getLastestQuotes()
    {
        if ($this->Settings->restrict_user && !$this->Owner && !$this->Admin) {
            $this->db->where('created_by', $this->session->userdata('user_id'));
        }
        $this->db->order_by('id', 'desc');
        $q = $this->db->get("quotes", 5);
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
    }

    public function getLatestPurchases()
    {
        if ($this->Settings->restrict_user && !$this->Owner && !$this->Admin) {
            $this->db->where('created_by', $this->session->userdata('user_id'));
        }
        $this->db->order_by('id', 'desc');
        $q = $this->db->get("purchases", 5);
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
    }

    public function getLatestTransfers()
    {
        if ($this->Settings->restrict_user && !$this->Owner && !$this->Admin) {
            $this->db->where('created_by', $this->session->userdata('user_id'));
        }
        $this->db->order_by('id', 'desc');
        $q = $this->db->get("transfers", 5);
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
    }

    public function getLatestCustomers()
    {
        $this->db->order_by('id', 'desc');
        $q = $this->db->get_where("companies", array('group_name' => 'customer'), 5);
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
    }

    public function getLatestSuppliers()
    {
        $this->db->order_by('id', 'desc');
        $q = $this->db->get_where("companies", array('group_name' => 'supplier'), 5);
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
    }

    public function getChartData()
    {
        $myQuery = "
        SELECT COALESCE(c.days,f.days) as days, COALESCE(c.created,0) as created, COALESCE(f.forwarded,0) as forwarded from (
SELECT date(entry_date) as days, count(*) as created FROM {$this->db->dbprefix('task_movement')} where entry_date >= date_sub(now(), INTERVAL 7 day) and level = 1 and canceled = 0 and user_id = 1 GROUP by date(entry_date) ) c
LEFT JOIN (
     SELECT date(entry_date) as days, count(*) as forwarded from {$this->db->dbprefix('task_movement')} WHERE entry_date >= date_sub(now(), INTERVAL 7 day) and from_user_id = 1 and to_user_id is NOT null and canceled = 0 GROUP by date(entry_date)
) f
on c.days = f.days
UNION ALL
SELECT COALESCE(c.days,f.days) as days, COALESCE(c.created,0) as created, COALESCE(f.forwarded,0) as forwarded from (
SELECT date(entry_date) as days, count(*) as created FROM {$this->db->dbprefix('task_movement')} where entry_date >= date_sub(now(), INTERVAL 7 day) and level = 1 and canceled = 0 and user_id = 1 GROUP by date(entry_date) ) c
RIGHT JOIN (
     SELECT date(entry_date) as days, count(*) as forwarded from {$this->db->dbprefix('task_movement')} WHERE entry_date >= date_sub(now(), INTERVAL 7 day) and from_user_id = 1 and to_user_id is NOT null and canceled = 0 GROUP by date(entry_date)
) f
on c.days = f.days
WHERE c.days is null order by days";
        $q = $this->db->query($myQuery);
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }
    public function getChartData2($id)
    {
        $arr = array();
        $query = "SELECT date_format(date, '%b-%Y') as days, count(*) as created FROM {$this->db->dbprefix('tasks')} where date >= DATE_FORMAT(NOW() ,'%Y-%m-01') and canceled = 0 and user_id = $id GROUP by date_format(date, '%b-%Y')";
        $q = $this->db->query($query);
        $arr['created'] = $q->result_array();

        $query = "SELECT date_format(entry_date, '%b-%Y') as days, count(*) as forwarded from {$this->db->dbprefix('task_movement')} WHERE entry_date >= DATE_FORMAT(NOW() ,'%Y-%m-01') and from_user_id = $id and to_user_id is NOT null and canceled = 0 GROUP by date_format(entry_date, '%b-%Y')";
        $q = $this->db->query($query);
        $arr['forwarded'] = $q->result_array();

        $query = "SELECT date_format(entry_date, '%b-%Y') as days, count(*) as forwarded_pending from {$this->db->dbprefix('task_movement')} WHERE entry_date >= DATE_FORMAT(NOW() ,'%Y-%m-01') and from_user_id = $id and to_user_id is NOT null and canceled = 0 and status = 'pending' GROUP by date_format(entry_date, '%b-%Y')";
        $q = $this->db->query($query);
        $arr['forwarded_pending'] = $q->result_array();

        $query = "SELECT date_format(entry_date, '%b-%Y') as days, count(*) as forwarded_accepted from {$this->db->dbprefix('task_movement')} WHERE entry_date >= DATE_FORMAT(NOW() ,'%Y-%m-01') and from_user_id = $id and to_user_id is NOT null and canceled = 0 and status = 'accepted' GROUP by date_format(entry_date, '%b-%Y')";
        $q = $this->db->query($query);
        $arr['forwarded_accepted'] = $q->result_array();

        $query = "SELECT date_format(entry_date, '%b-%Y') as days, count(*) as forwarded_rejected from {$this->db->dbprefix('task_movement')} WHERE entry_date >= DATE_FORMAT(NOW() ,'%Y-%m-01') and from_user_id = $id and to_user_id is NOT null and canceled = 0 and status = 'rejected' GROUP by date_format(entry_date, '%b-%Y')";
        $q = $this->db->query($query);
        $arr['forwarded_rejected'] = $q->result_array();

        $query = "SELECT date_format(entry_date, '%b-%Y') as days, count(*) as forwarded_forwarded from {$this->db->dbprefix('task_movement')} WHERE entry_date >= DATE_FORMAT(NOW() ,'%Y-%m-01') and from_user_id = $id and to_user_id is NOT null and canceled = 0 and status = 'forwarded' GROUP by date_format(entry_date, '%b-%Y')";
        $q = $this->db->query($query);
        $arr['forwarded_forwarded'] = $q->result_array();

        $query = "SELECT date_format(entry_date, '%b-%Y') as days, count(*) as received from {$this->db->dbprefix('task_movement')} WHERE entry_date >= DATE_FORMAT(NOW() ,'%Y-%m-01') and to_user_id = $id and canceled = 0 GROUP by date_format(entry_date, '%b-%Y')";
        $q = $this->db->query($query);
        $arr['received'] = $q->result_array();

        $query = "SELECT date_format(entry_date, '%b-%Y') as days, count(*) as received_pending from {$this->db->dbprefix('task_movement')} WHERE entry_date >= DATE_FORMAT(NOW() ,'%Y-%m-01') and to_user_id = $id and canceled = 0 and status = 'pending' GROUP by date_format(entry_date, '%b-%Y')";
        $q = $this->db->query($query);
        $arr['received_pending'] = $q->result_array();

        $query = "SELECT date_format(entry_date, '%b-%Y') as days, count(*) as received_accepted from {$this->db->dbprefix('task_movement')} WHERE entry_date >= DATE_FORMAT(NOW() ,'%Y-%m-01') and to_user_id = $id and canceled = 0 and status = 'accepted' GROUP by date_format(entry_date, '%b-%Y')";
        $q = $this->db->query($query);
        $arr['received_accepted'] = $q->result_array();

        $query = "SELECT date_format(entry_date, '%b-%Y') as days, count(*) as received_rejected from {$this->db->dbprefix('task_movement')} WHERE entry_date >= DATE_FORMAT(NOW() ,'%Y-%m-01') and to_user_id = $id and canceled = 0 and status = 'rejected' GROUP by date_format(entry_date, '%b-%Y')";
        $q = $this->db->query($query);
        $arr['received_rejected'] = $q->result_array();

        $query = "SELECT date_format(entry_date, '%b-%Y') as days, count(*) as received_forwarded from {$this->db->dbprefix('task_movement')} WHERE entry_date >= DATE_FORMAT(NOW() ,'%Y-%m-01') and to_user_id = $id and canceled = 0 and status = 'forwarded' GROUP by date_format(entry_date, '%b-%Y')";
        $q = $this->db->query($query);
        $arr['received_forwarded'] = $q->result_array();

        $query = "SELECT date_format(closing_time, '%b-%Y') as days, count(*) as closed from {$this->db->dbprefix('tasks')} WHERE closing_time >= DATE_FORMAT(NOW() ,'%Y-%m-01') and (closed_by = $id or user_id= $id) and canceled = 0 and status = 'closed' GROUP by date_format(closing_time, '%b-%Y')";
        $q = $this->db->query($query);
        $arr['closed'] = $q->result_array();
        return $arr;

    }
    public function getChartDataDateWise($id,$date)
    {
        $arr = array();
        $query = "SELECT date(entry_date) as days, count(*) as created FROM {$this->db->dbprefix('task_movement')} where date(entry_date) = '$date' and level = 1 and canceled = 0 and user_id = $id GROUP by date(entry_date)";
        $q = $this->db->query($query);
        $arr['created'] = $q->result_array();

        $query = "SELECT date(entry_date) as days, count(*) as forwarded from {$this->db->dbprefix('task_movement')} WHERE date(entry_date) = '$date' and from_user_id = $id and to_user_id is NOT null and canceled = 0 GROUP by date(entry_date)";
        $q = $this->db->query($query);
        $arr['forwarded'] = $q->result_array();

        $query = "SELECT date(entry_date) as days, count(*) as forwarded_pending from {$this->db->dbprefix('task_movement')} WHERE date(entry_date) = '$date' and from_user_id = $id and to_user_id is NOT null and canceled = 0 and status = 'pending' GROUP by date(entry_date)";
        $q = $this->db->query($query);
        $arr['forwarded_pending'] = $q->result_array();

        $query = "SELECT date(entry_date) as days, count(*) as forwarded_accepted from {$this->db->dbprefix('task_movement')} WHERE date(entry_date) = '$date' and from_user_id = $id and to_user_id is NOT null and canceled = 0 and status = 'accepted' GROUP by date(entry_date)";
        $q = $this->db->query($query);
        $arr['forwarded_accepted'] = $q->result_array();

        $query = "SELECT date(entry_date) as days, count(*) as forwarded_rejected from {$this->db->dbprefix('task_movement')} WHERE date(entry_date) = '$date' and from_user_id = $id and to_user_id is NOT null and canceled = 0 and status = 'rejected' GROUP by date(entry_date)";
        $q = $this->db->query($query);
        $arr['forwarded_rejected'] = $q->result_array();

        $query = "SELECT date(entry_date) as days, count(*) as forwarded_forwarded from {$this->db->dbprefix('task_movement')} WHERE date(entry_date) = '$date' and from_user_id = $id and to_user_id is NOT null and canceled = 0 and status = 'forwarded' GROUP by date(entry_date)";
        $q = $this->db->query($query);
        $arr['forwarded_forwarded'] = $q->result_array();

        $query = "SELECT date(entry_date) as days, count(*) as received from {$this->db->dbprefix('task_movement')} WHERE date(entry_date) = '$date' and to_user_id = $id and canceled = 0 GROUP by date(entry_date)";
        $q = $this->db->query($query);
        $arr['received'] = $q->result_array();

        $query = "SELECT date(entry_date) as days, count(*) as received_pending from {$this->db->dbprefix('task_movement')} WHERE date(entry_date) = '$date' and to_user_id = $id and canceled = 0 and status = 'pending' GROUP by date(entry_date)";
        $q = $this->db->query($query);
        $arr['received_pending'] = $q->result_array();

        $query = "SELECT date(entry_date) as days, count(*) as received_accepted from {$this->db->dbprefix('task_movement')} WHERE date(entry_date) = '$date' and to_user_id = $id and canceled = 0 and status = 'accepted' GROUP by date(entry_date)";
        $q = $this->db->query($query);
        $arr['received_accepted'] = $q->result_array();

        $query = "SELECT date(entry_date) as days, count(*) as received_rejected from {$this->db->dbprefix('task_movement')} WHERE date(entry_date) = '$date' and to_user_id = $id and canceled = 0 and status = 'rejected' GROUP by date(entry_date)";
        $q = $this->db->query($query);
        $arr['received_rejected'] = $q->result_array();

        $query = "SELECT date(entry_date) as days, count(*) as received_forwarded from {$this->db->dbprefix('task_movement')} WHERE date(entry_date) = '$date' and to_user_id = $id and canceled = 0 and status = 'forwarded' GROUP by date(entry_date)";
        $q = $this->db->query($query);
        $arr['received_forwarded'] = $q->result_array();

        $query = "SELECT date(closing_time) as days, count(*) as closed from {$this->db->dbprefix('tasks')} WHERE date(closing_time) = '$date' and (closed_by = $id or user_id= $id) and canceled = 0 and status = 'closed' GROUP by date(closing_time)";
        $q = $this->db->query($query);
        $arr['closed'] = $q->result_array();
        return $arr;

    }
    public function getTaskCount($status = 'all')
    {
        //$this->db->select('count(*)');
        if($status == 'open')
            $this->db->where('status','open');
        elseif ($status == 'close') {
            $this->db->where('status','closed');
        }
        $this->db->from('tasks');
        return $this->db->count_all_results();
    }
    public function getNotAssignedTask()
    {
        $this->db->where('to_user_id is null')->where('tasks.canceled',0)->from('task_movement')
        ->join('tasks','tasks.id=task_movement.task_id')->where('tasks.status','open');
        // $q = $this->db->get();
        // die($this->db->last_query());
        return $this->db->count_all_results();
    }
    public function getStockValue()
    {
        $allowed_users = $this->allowed_users;

        if($allowed_users->user_permission->all_ids)
            $uid = " where user_id in (" . $allowed_users->user_permission->all_ids . ") ";
        $q = $this->db->query("SELECT SUM(qty*price) as stock_by_price, SUM(qty*cost) as stock_by_cost
        FROM (
            Select sum(COALESCE(" . $this->db->dbprefix('warehouses_products') . ".quantity, 0)) as qty, price, cost
            FROM " . $this->db->dbprefix('products') . "
            JOIN " . $this->db->dbprefix('warehouses_products') . " ON " . $this->db->dbprefix('warehouses_products') . ".product_id=" . $this->db->dbprefix('products') . ".id
            {$uid}
            GROUP BY " . $this->db->dbprefix('warehouses_products') . ".id ) a");
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function getBestSeller($start_date = NULL, $end_date = NULL)
    {
        if (!$start_date) {
            $start_date = date('Y-m-d', strtotime('first day of this month')) . ' 00:00:00';
        }
        if (!$end_date) {
            $end_date = date('Y-m-d', strtotime('last day of this month')) . ' 23:59:59';
        }

        $this->db
            ->select("product_name, product_code")
            ->select_sum('quantity')
            ->from('sale_items')
            ->join('sales', 'sales.id = sale_items.sale_id', 'left')
            ->where('date >=', $start_date)
            ->where('date <', $end_date)
            ->group_by('product_name, product_code')
            ->order_by('sum(quantity)', 'desc')
            ->limit(10);
        $q = $this->db->get();
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

}
