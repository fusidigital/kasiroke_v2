<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class provider_model extends CI_Model
{

	var $table = '';

	function __construct()
    {
        // Call the Model constructor
        parent::__construct();
        $this->table = 'tbl_provider';
    }

    function getdata($where=array())
    {
    	$this->db->select("*");
    	$this->db->from($this->table) ;
    	$this->db->order_by("provider_id","DESC");
    	$this->db->where($where);
    	$result = $this->db->get();
    	//echo $this->db->last_query();die();
    	return $result ; 
    }

    function getdata_join($where=array())
    {
    	$this->db->from($this->table);
    	$this->db->join('tbl_provider_categories', 'tbl_provider_categories.provider_categories_id = tbl_provider.provider_provider_categories_id', 'left');
    	$this->db->where($where);
    	return $this->db->get();
    }

	function insert($arg) 
	{
		$query = $this->db->insert($this->table, $arg);
		return $query;
	}

	function update($arg, $uid) 
	{
		$query = $this->db->where('provider_id', $uid)->update($this->table, $arg);
		return $query;
	}

	function delete($arg) 
	{
		$query = $this->db->where('provider_id', $arg)->delete($this->table);
		return $query;
	}
}