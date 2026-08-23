<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notification_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
	}

	public function get_notifications_for_role($role, $user_id = NULL, $limit = 20)
	{
		$this->db->from('notifications');
		$this->db->group_start();
		$this->db->where('target_role', 'all');
		$this->db->or_where('target_role', $role);
		if ($user_id) {
			$this->db->or_where('user_id', $user_id);
		}
		$this->db->group_end();

		$this->db->order_by('created_at', 'DESC');
		$this->db->limit($limit);
		return $this->db->get()->result();
	}

	public function get_unread_count($role, $user_id = NULL)
	{
		$this->db->from('notifications');
		$this->db->where('is_read', 0);
		$this->db->group_start();
		$this->db->where('target_role', 'all');
		$this->db->or_where('target_role', $role);
		if ($user_id) {
			$this->db->or_where('user_id', $user_id);
		}
		$this->db->group_end();

		return $this->db->count_all_results();
	}

	public function send_notification($data)
	{
		$this->db->insert('notifications', $data);
		return $this->db->insert_id();
	}

	public function mark_as_read($id)
	{
		$this->db->where('id', $id)->update('notifications', ['is_read' => 1]);
		return TRUE;
	}

	public function mark_all_as_read($role)
	{
		$this->db->group_start();
		$this->db->where('target_role', 'all');
		$this->db->or_where('target_role', $role);
		$this->db->group_end();
		$this->db->update('notifications', ['is_read' => 1]);
		return TRUE;
	}
}
