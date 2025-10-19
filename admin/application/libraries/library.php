<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Library
{
    function __construct()
    {
        $this->obj =& get_instance();
        $this->CI =& get_instance();
    }

    function get_alias($alias=null,$type=null)
    {
        $alias_res = strtolower(str_replace(' ','-',preg_replace('/[^\p{L}\p{N}\s]/u', '', $alias)));
        echo $alias_res.' - '.$type;
    }

    function get_table_data_value($table=null,$column_id=null,$column_val=null,$selected_column=null)
    {
        $this->CI->db->select($selected_column);
        $this->CI->db->where($column_id,$column_val);
        $this->CI->db->from($table);
        $this->CI->db->join('common_cities','common_cities.city_id = '.$table.'.common_city_id','left');
        $result = $this->CI->db->get()->row();
        return $result;
    }

    function get_profile_table_data($table=null,$column_id=null,$column_val=null,$selected_column=null,$cat_id=null)
    {
       $this->CI->db->select('MONTHNAME(category_analytics_info.created_date) MONTH,YEAR(category_analytics_info.created_date) Year,SUM(category_analytics_info.count) as COUNT,'.$selected_column);
        $this->CI->db->where($column_id,$column_val);
        $this->CI->db->where('category_analytics_info.cat_id',$cat_id);
        $this->CI->db->from($table);
        $this->CI->db->join('common_cities','common_cities.city_id = '.$table.'.common_city_id','left');
        $this->CI->db->join('category_analytics_info','category_analytics_info.cat_ref_id = '.$table.'.'.$column_id,'left');
        $this->CI->db->group_by('YEAR(category_analytics_info.created_date),MONTH(category_analytics_info.created_date)');
        $this->CI->db->order_by('YEAR(category_analytics_info.created_date),MONTH(category_analytics_info.created_date)','DESC');
        $result = $this->CI->db->get()->result_array();
        return $result;
    }
    
    function get_selected_result($table=null,$column=null,$condition=null,$single=null)
    {
        $this->CI->db->select($column);
        if(isset($condition))
        {
            $this->CI->db->where($condition);
        }
        $this->CI->db->from($table);
        if(isset($single))
        {
            $query = $this->CI->db->get()->row_array();
        }
        else
        {
            $query = $this->CI->db->get()->result_array();
        }
        
        return $query;
    }

}
?>