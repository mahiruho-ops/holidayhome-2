<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
* Author : Gaurav Singh
* Company : MCS
*/
class Tasks_model extends CI_Model
{
	
	function __construct()
	{
		parent::__construct();
	}

	public function getSubjects($term="")
	{
		$q = $this->db->select('subject')->distinct()->like('subject',$term)->get('tasks');
		$data = array();
		if($q->num_rows() > 0)
		{
			foreach (($q->result()) as $row) {
                $data[] = $row->subject;
            }
		}
		return $data;
	}

	function addTask($source_info,$task_info,$sub_task_info,$file_info,$forward_info){
		$visitor_id = $this->site->checkVisitor($source_info);
		if($visitor_id)
		{
			$task_info['visitor_id'] = $visitor_id;
			if($this->db->insert('tasks',$task_info))
			{
				$task_id = $this->db->insert_id();
				// print_r($task_id);
				// die();
				$this->site->updateReference('task');
				$sub_task_info['task_id'] = $task_id;
				$this->addSubTask($sub_task_info,$file_info);
				if($forward_info != "")
				{
					$forward_info['task_id'] = $task_id;
					 return $this->forward($forward_info);
				}
				$this->checkSubject($task_info['dt_id'],$task_info['subject']);
				return $task_id;
			}else{
				return false;
			}
			//return true;
		}else{
			return false;
		}
	}
	function checkSubject($dt_type,$subject)
	{
		$q = $this->db->get_where('subjects',array('document_types'=>$dt_type,'subject'=>trim($subject)),1);
		if($q->num_rows() == 0)
		{
			$this->db->insert('subjects',array('document_types'=>$dt_type,'subject'=>$subject));
		}
	}
	function updateTask($data,$task_id)
	{
		if($this->db->update('tasks',$data,array('id'=>$task_id))){
			$this->checkSubject($data['dt_id'],$data['subject']);
			return true;
		}
		return false;
	}
	function uppdateTaskVisitor($source_info,$task_id=null)
	{
		$visitor_id = $this->site->checkVisitor($source_info);
		if($visitor_id && !empty($task_id))
		{
			$this->db->update('tasks',array('visitor_id'=>$visitor_id),array('id'=>$task_id));
		}
		return $visitor_id;
	}
	function addSubTask($sub_task_info,$file_info)
	{
		if($this->db->insert('task_items',$sub_task_info)){
			$task_item_id = $this->db->insert_id();
			foreach ($file_info as $file) {
				$file['task_item_id'] = $task_item_id;
				$this->db->insert('task_files',$file);
			}
			return $task_item_id;
		}
		return false;
	}
	function deleteTask($task_id)
	{
		if($this->db->update('tasks',array('canceled'=>1),array('id'=>$task_id)))
		{
			return $this->db->update('task_movement',array('canceled'=>1),array('task_id'=>$task_id));
		}
		return false;
	}
	function deleteTaskItem($item)
	{
		if(is_object($item)){
			if($this->db->delete('task_items',array('id'=>$item->id))){
				$this->db->delete('task_files',array('task_item_id'=>$item->id));
			    
				foreach ($item->files as $file) {
			        unlink('./assets/uploads/' . $file->current_name);
			    }
			    return true;
			}
			return true;
		}
		return false;
	}
	function cancel_forward($tm_id)
	{
		$this->db->update('task_movement',array('canceled'=>1),array('id'=>$tm_id));
	}
	function forward($forward_info,$tm=null)
	{
		if($this->db->insert('task_movement',$forward_info))
		{
			$forward_id = $this->db->insert_id();
			if(!empty($forward_info['note'])){
				$chat = array(
					'forward_id' => $forward_id,
					'sender' => $forward_info['from_user_id'],
					'message' => $forward_info['note'],
				);
				$this->chat($chat);
			}
			if($tm)
			{
				$this->db->update('task_movement',array('status'=>'forwarded'),array('id'=>$tm->id));
			}
			return $forward_id;
		}
		return false;
	}
	function chat($chat)
	{
		$this->db->insert('chat',$chat);
	}
	function update_forward($forward_data,$tm,$task_id=null)
	{
		if(!is_object($tm))
			$tm = $this->task_permission($task_id,$tm);
		if($tm)
		{
			if($tm->to_user_id){
                $this->cancel_forward($tm->id);
             	 return $this->forward($forward_data);
            }else{
            	$arr = array(
            		'to_user_id' => $forward_data['to_user_id'],
            		'to_user_name'=> $forward_data['to_user_name'],
            		'status' => 'pending',
            		'note' => $forward_data['note'],
            		'entry_date' => $forward_data['entry_date'],
            	);
            	$this->db->update('task_movement',$arr,array('id'=>$tm->id));
            	if(!empty($forward_data['note'])){
					$chat = array(
						'forward_id' => $tm->id,
						'sender' => $forward_data['from_user_id'],
						'message' => $forward_data['note'],
					);
					$this->chat($chat);
				}
            	return $tm->id;
            }
		}
		return false;
	}
	function get_task_movement($task_id,$tm_id=null)
	{
		if(!empty($tm_id))
			$this->db->where('task_movement.id',$tm_id);
		$this->db->select('task_movement.*,users.department_id,departments.name as to_department_name,u_from.department_id as from_department_id,d_from.name as from_department_name,tasks.file_id')
		->join('tasks','tasks.id=task_movement.task_id')
		->join('users','users.id = task_movement.to_user_id','left')
		->join('users u_from','u_from.id=task_movement.from_user_id','left')
		->join('departments','departments.id=users.department_id','left')
		->join('departments d_from','d_from.id=u_from.department_id')
		->order_by('task_movement.id','desc')->order_by('task_movement.entry_date','desc');
		$q = $this->db->get_where('task_movement',array('task_id'=>$task_id));
		if($q->num_rows() > 0)
		{
			if(!empty($tm_id))
				return $q->row();
			return $q->result();
		}
		return false;
	}
	function get_task_items($task_id,$task_item_id=null)
	{
		$this->db->select("task_items.*,concat({$this->db->dbprefix('users')}.first_name, ' ', {$this->db->dbprefix('users')}.last_name) added_by",false)
		->join('users','users.id=task_items.user_id')->order_by('receive_date','desc');
		if(!empty($task_item_id))
			$this->db->where('task_items.id',$task_item_id);
		$q = $this->db->get_where('task_items',array('task_id'=>$task_id));
		if($q->num_rows())
		{
			$task_items = $q->result();
			foreach ($task_items as $task_item) {
				$q = $this->db->get_where('task_files',array('task_item_id'=>$task_item->id));
				$task_item->files = $q->result();
			}
			return $task_items;
		}
		return false;
	}
	function task_detail($task_id)
	{
		$this->db->select("tasks.*,concat({$this->db->dbprefix('users')}.first_name, ' ', {$this->db->dbprefix('users')}.last_name) as created_by,visitors.name,visitors.mobile,visitors.email,visitors.address",false)
		->join('users','users.id=tasks.user_id')
		->join('visitors','visitors.id=tasks.visitor_id');
		$q = $this->db->get_where('tasks',array('tasks.id'=>$task_id),1);
		// var_dump($this->db->last_query()); die();
		if($q->num_rows() > 0)
		{
			$task = $q->row();
			$task->movements = $this->get_task_movement($task_id);
			$task->items = $this->get_task_items($task_id);
			return $task;
		}
		return false;
	}
	function get_chats($tm_id)
	{	
		$this->db->order_by('date_time','asc');
		$q = $this->db->get_where('chat',array('forward_id'=>$tm_id));
		if($q->num_rows() > 0)
		{
			return $q->result();
		}
		return false;
	}
	function task_permission($task_id,$tm_id=null,$level_check = false)
	{
		$permission = false;
        if(!empty($tm_id)){
            $tm = $this->get_task_movement($task_id,$tm_id);
            if($tm)
            {
                $permission = $tm->from_user_id == $this->session->userdata('user_id') && ($tm->status == 'rejected' || $tm->status == 'pending' || empty($tm->status)) ? $tm : false;
                if($permission)
                {
                	if($level_check)
	                    $permission = $tm->level == 1 ? $tm : false;
            	}
            }
        }
        else{
        	$tm = $this->get_task_movement($task_id);
        	if($tm)
        	{
        		if(count($tm) == 1)
        		{
        			$permission = $tm->from_user_id == $this->session->userdata('user_id') && ($tm->status=='rejected' || $tm->status == 'pending' || empty($tm->status)) ? $tm : false;
        		}
        	}
        }
        return $permission;
	}
	function task_permission_assignie($task_id,$tm_id,$status='accepted')
	{
		$permission = false;
		$tm = $this->get_task_movement($task_id,$tm_id);
		if($tm)
		{
			$permission = $tm->canceled == 0 && $tm->status == $status ? $tm : false;
		}
		return $permission;
	}
	function change_status($tm_id,$status,$note=null)
	{
		if($this->db->update('task_movement',array('status'=>$status),array('id'=>$tm_id)))
		{
			if(!empty($note)){
				$chat = array(
					'forward_id' => $tm_id,
					'sender' => $this->session->userdata('user_id'),
					'message' => $note,
				);
				$this->chat($chat);
			}
			return true;
		}
		return false;
	}
	function owned_by($task_id)
	{
		$this->db->where("level=(select max(level) from {$this->db->dbprefix('task_movement')} where task_id={$task_id} and canceled=0)")
		->where(array('canceled'=>0,'task_id'=>$task_id));
		$q = $this->db->get('task_movement',1);
		if($q->num_rows() > 0)
		{
			$row = $q->row();
			if(empty($row->status) || $row->status == 'pending' || $row->status == 'rejected')
				return $row->from_user_id;
			else
				return $row->to_user_id;
		}
		return false;
	}
	function created_by($task_id)
	{
		$q = $this->db->get_where('tasks',array('id'=>$task_id),1);
		if($q->num_rows() > 0)
		{
			$row = $q->row();
			return $row->user_id;
		}
		return false;
	}
	function task_date_editable($task_id)
	{
		$q = $this->db->get_where('task_movement',array('task_id'=>$task_id,'level'=>1,'canceled'=>0));
		if($q->num_rows() > 0)
		{
			$row = $q->row();
			return $row->entry_date;
		}
		return false;
	}
	function cancel_forward_only($tm)
	{
		if(is_object($tm) && $tm->canceled == 0)
		{
			if($this->db->update('task_movement',array('canceled'=>1),array('id'=>$tm->id)))
			{
				if($tm->level > 1)
				{
					$this->db->update('task_movement',array('status'=>'accepted'),array('task_id'=>$tm->task_id,'level'=>((int)$tm->level - 1),'canceled'=>0,'to_user_id'=>$this->session->userdata('user_id')));
				}else
				{
					$arr = array(
						'task_id' => $tm->task_id,
						'from_user_id' => $tm->from_user_id,
						'from_user_name' => $tm->from_user_name,
						'level' => 1,
						'entry_date' => $tm->entry_date,
						'user_id' => $tm->user_id
					);
					$this->db->insert('task_movement',$arr);
				}
				return true;
			}
		}
		return false;
	}
	function close($task_id,$tm,$data)
	{
		if($this->db->update('tasks',$data,array('id'=>$task_id)))
		{
			if($tm->from_user_id == $this->session->userdata('user_id') && !empty($tm->to_user_id))
				$this->cancel_forward_only($tm);
			return true;
		}
		return false;
	}
	function get_task_details($ids)
	{
		$this->db->select("tasks.id,date_format({$this->db->dbprefix('tasks')}.date,'%d/%m/%Y %H:%i') as date,concat({$this->db->dbprefix('users')}.first_name,' ',{$this->db->dbprefix('users')}.last_name,' (',{$this->db->dbprefix('departments')}.name,')') as created_by,tasks.reference_no,tasks.file_id,visitors.name as visitor_name,visitors.mobile,tasks.subject,ifnull(max({$this->db->dbprefix('task_movement')}.level),'1') as level,tasks.status,ifnull(concat(u.first_name,' ',u.last_name,' (',d.name,')'),'N/A') as closed_by,ifnull(date_format({$this->db->dbprefix('tasks')}.closing_time,'%d/%m/%Y %H:%i'),'N/A') as closing_time,ifnull({$this->db->dbprefix('tasks')}.closing_remark,'N/A') as closing_remark",false)
		->join('visitors','visitors.id=tasks.visitor_id')
		->join('users','users.id=tasks.user_id')
		->join('departments','departments.id=users.department_id')
		->join('users u','u.id=tasks.closed_by','left')
		->join('departments d','d.id=u.department_id','left')
		->join('task_movement','task_movement.task_id=tasks.id','left')
		->group_by('tasks.id')
		->where_in('tasks.id',$ids)
		->where('task_movement.canceled',0);
		$q = $this->db->get('tasks');
		if($q->num_rows() > 0)
		{
			return $q->result();
		}
		return false;
	}
	function get_source($field='mobile',$term=null)
	{
		$field1 = 'name';
		if($field=='name')
			$field1='mobile';
		if(!empty($term)){
		$this->db->select("id,visitors.name,visitors.mobile,visitors.email")
				->like("visitors.{$field}",$term);
				$this->db->last_query();
				$q = $this->db->get('visitors');
				// echo $this->db->last_query();die();
				if($q->num_rows() > 0){
					foreach (($q->result()) as $row) {
						$pr[] = array('label'=>$row->{$field} . ' (' . $row->{$field1} . ')' ,'name'=>$row->name, 'email'=>$row->email,'mobile'=>$row->mobile,'id'=>$row->id);
					}
				}else{
					$pr[] = array('label'=>'No result found','value'=>$term,'id'=>'0');
				}
				return $pr;
		}
		return false;
	}
	function add_subtask($task,$count=1)
	{
		//$task = $this->task_detail($id);
		
		if($task && $task->canceled == 0 && $task->status == 'open')
		{
			$user_id = $this->session->userdata('user_id');
			$user_name = $task->created_by;
			if($user_id != $task->user_id){
				$user = $this->site->getUser();
				$user_name = $user->first_name . ' ' . $user->last_name;
			}
			$suffix = $task->child_suffix;
			for ($i=1; $i <= $count; $i++) { 
				$task_arr = array(
					"date" => $task->date,
					"file_id" => $task->file_id . '/' . $suffix,
					"visitor_id"=>$task->visitor_id,
					"dt_id" => $task->dt_id,
					"subject" => $task->subject,
					"reference_no" => $task->reference_no,
					"user_id" => $user_id,
					"parent_id" => $task->id,
				);
				if($this->db->insert('tasks',$task_arr))
				{
					$task_id = $this->db->insert_id();
					$movement_arr = array(
						'task_id' => $task_id,
						'from_user_id' => $user_id,
						'from_user_name' => $user_name,
						'level' => 1,
						'user_id' => $user_id,
						'entry_date' => $task->date,
					);
					$this->db->insert('task_movement',$movement_arr);
					$suffix++;
					if($task->items && count($task->items) > 0)
					{
						foreach ($task->items as $item) {
							$item_arr = array(
								'task_id' => $task_id,
								'receive_date' => $item->receive_date,
								'file_type' => $item->file_type,
								'attachments' => $item->attachments,
								'reference_no' => $item->reference_no,
								'user_id' => $user_id,
							);
							if($this->db->insert('task_items',$item_arr))
							{
								$item_id = $this->db->insert_id();
								if($item->files && count($item->files) > 0)
								{
									foreach ($item->files as $file) {
										$file_arr = array(
											"task_item_id" => $item_id,
											"original_name" => $file->original_name,
											"size" => $file->size,
											"current_name" => $file->current_name,
											"extension" => $file->extension,
											"is_image" => $file->is_image
										);
										$this->db->insert('task_files',$file_arr);
									}
								}
							}
						}
					}
				}
			}
			$this->db->update('tasks',array('child_suffix'=>$suffix),array('id'=>$task->id));
			return true;
		}
		return false;
	}

	function getClientSuggestion($term,$limit=10)
	{
		$this->db->select('id,concat(name,"(",mobile,")") as text')
		->like('name',$term,'after')
		->or_like('mobile',$term,'after')
		->from('visitors');
		$q = $this->db->get();
		if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return false;
	}

	function getUserSuggestion($term,$department_id=NULL,$limit=10)
	{
		if($department_id)
			$this->db->where('department_id',$department_id);
		$this->db->select('users.id,concat(first_name," ",last_name,"(",phone,")") as text')
		->like('first_name',$term,'after')
		->or_like('last_name',$term,'after')
		->or_like('phone',$term,'after')
		->from('users');
		$q = $this->db->get();
		if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return false;
	}
	public function print_token($id)
	{
		$this->db->select('vs.name,subject,file_id,tsk.entry_date')
		->from('task_movement')
		->join('tasks as tsk','tsk.id=task_movement.task_id','left')
		->join('visitors as vs','vs.id=tsk.visitor_id')
		->where('task_movement.id',$id);
		$query = $this->db->get();
		return $query->row();
	}
}
?>