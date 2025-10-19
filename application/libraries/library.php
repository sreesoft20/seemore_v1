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

    function calculate_count($category_id,$category_table_name,$cat_ref_id,$category_view_id,$view_url)
    {
        date_default_timezone_set("Asia/Kolkata");
        $date = date('Y-m-d');
        $dateTime = date('Y-m-d H:i:s');

        $condition = array('cat_id' => $category_id,'cat_ref_id' =>$category_view_id,'date' => $date);
        $this->CI->db->select('count(cai_id) as count,cai_id');
        if(isset($condition))
        {
            $this->CI->db->where($condition);
        }
        $this->CI->db->from('category_analytics_info');

        $category_data = $this->CI->db->get()->row_array();
        
        if($category_data['count'] > 0)
        {
            $count = $category_data['count']+1;
            $update_condition = array('cai_id' => $category_data['cai_id']);
            $update_data = array('count' => $count,'created_date' => $dateTime);
            $this->CI->db->where($update_condition);   
            $this->CI->db->update('category_analytics_info', $update_data);
        }
        else
        {
            if($category_id && $category_view_id)
            {
                $res_data = array('cat_id' => $category_id,'cat_ref_id' =>$category_view_id,'date' => $date,'count' => 1,'view_url' => $view_url,'created_date' => $dateTime);
                $this->CI->db->insert('category_analytics_info', $res_data);
            }
            
        }
        
        
    }
    
    function get_ipl_live_score($condition=null)
    {
        $this->CI->db->select("iss.*,iss.match_id,im.team_1,im.team_1_img,im.team_2,im.team_2_img,start_date_time");
        if(isset($condition))
        {
            $this->CI->db->where($condition);
        }
        $this->CI->db->from('ipl_score_summary as iss');
        $this->CI->db->join('ipl_matches as im','im.ref_id = iss.match_id','left');
        $this->CI->db->order_by('summary_id','DESC');
        $query = $this->CI->db->get()->row();
        return $query;
    }
    
    function ipl_matches()
    {
        $this->CI->db->select("*");
        $this->CI->db->from('ipl_matches');
        $this->CI->db->where('completed',0);
        $query = $this->CI->db->get()->result_array();
        return $query;
    }
    
    function today_ipl_matches()
    {
        $today_date = date('M d');
        $condition = "start_date_time LIKE '%".$today_date."%'";
         
        $this->CI->db->select("*");
        $this->CI->db->from('ipl_matches');
        $this->CI->db->where($condition);
        $this->CI->db->where('completed',0);
        $query = $this->CI->db->get()->result_array();
        return $query;
    }
    
   
	    
    
    function get_result($table=null,$condition=null,$single=null,$order_by_column=null,$order_by=null)
    {
        $this->CI->db->select('*');
        if(isset($condition))
        {
            $this->CI->db->where($condition);
        }
        $this->CI->db->from($table);
        
        
        if(isset($order_by))
        {
           $this->CI->db->order_by($order_by_column,$order_by);
        }
        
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