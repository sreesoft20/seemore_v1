<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Sitemaps_model extends CI_Model {

public function get_results($table=null,$select_values=null)
{
	$this->db->select($select_values);
    // if(isset($condition))
    // {
    //     $this->db->where($condition);
    // }
    $this->db->from($table);
    // $this->db->group_by($group_by);
    $query = $this->db->get()->result_array();
    return $query;
}


}

?>