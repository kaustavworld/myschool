<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Setting_model extends CI_Model {

	protected $table = 'system_settings';

	public function __construct()
	{
		parent::__construct();
	}

	public function get_all()
	{
		$settings = [];
		$rows = $this->db->get($this->table)->result();
		foreach ($rows as $row) {
			$settings[$row->setting_key] = $row->setting_value;
		}
		return $settings;
	}

	public function get($key, $default = NULL)
	{
		$row = $this->db->get_where($this->table, ['setting_key' => $key])->row();
		return $row ? $row->setting_value : $default;
	}

	public function update_settings($data)
	{
		foreach ($data as $key => $value) {
			$exists = $this->db->get_where($this->table, ['setting_key' => $key])->row();
			if ($exists) {
				$this->db->where('setting_key', $key)->update($this->table, ['setting_value' => $value]);
			} else {
				$this->db->insert($this->table, ['setting_key' => $key, 'setting_value' => $value]);
			}
		}
		return TRUE;
	}
}
