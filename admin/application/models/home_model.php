<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Home_model extends CI_Model {

public function check_login($userdata)
{
	$this->db->select('*');
    $this->db->where($userdata);
    $this->db->from('users');
    $query = $this->db->get()->row_array();
    return $query;

}


public function insert_record($table,$data)
{
	$this->db->insert($table, $data);
    $last_id= $this->db->insert_id();
    return $last_id;
}

public function update_record($table,$data,$condition)
{
    $this->db->where($condition);   
    if ($this->db->update($table, $data)) {
        return 1;
    } else {
        return 0;
    }
}

public function get_result($table=null,$condition=null,$single=null,$order_by_field=null,$order_by=null)
{
	$this->db->select('*');
	if(isset($condition))
	{
		$this->db->where($condition);
	}
    $this->db->from($table);

    if(isset($order_by))
    {
        $this->db->order_by($order_by_field, $order_by);
    }
    
    if(isset($single))
    {
    	$query = $this->db->get()->row_array();
    }
    else
    {
    	$query = $this->db->get()->result_array();
    }
    
    return $query;
}

public function get_selected_result($table=null,$column=null,$condition=null,$single=null)
{
    $this->db->select($column);
    if(isset($condition))
    {
        $this->db->where($condition);
    }
    $this->db->from($table);
    if(isset($single))
    {
        $query = $this->db->get()->row_array();
    }
    else
    {
        $query = $this->db->get()->result_array();
    }
    
    return $query;
}

public function get_modules()
{
	$this->db->select('*');
    $this->db->from('emp_module');
    $query = $this->db->get()->result_array();
    return $query;
}


public function get_roles($role=null)
{
	$this->db->select('*');
	if(isset($role))
    {
    	$this->db->where('rol_id',$role);	
    }
    $this->db->from('emp_roles');
    if(isset($role))
    {
    	$query = $this->db->get()->row_array();
    }
    else
    {
    	$query = $this->db->get()->result_array();	
    }
    return $query;
}

public function update_roles($table,$data,$condition)
{
	$this->db->where($condition);	
    if ($this->db->update($table, $data)) {
        return 1;
    } else {
        return 0;
    }
}

public function is_already_exist($table=null,$condition=null)
{
    $this->db->select('*');
    $this->db->where($condition);   
    $this->db->from($table);
    $query = $this->db->get()->row_array();
    return $query;
}

public function get_customer_requests($condition=null)
{
    $this->db->select("cr.*,c.category_table_name");
    if(isset($condition))
    {
        $this->db->where($condition);
    }
    $this->db->from('customer_request as cr');
    $this->db->join('category as c','c.cat_id = cr.cat_id','left');
    $this->db->order_by('created_date','DESC');
    $query = $this->db->get()->result_array();
    return $query;
}


public function get_properties($condition=null)
{
    $this->db->select("p.*,pc.city_name");
    if(isset($condition))
    {
        $this->db->where($condition);
    }
    $this->db->from('properties as p');
    $this->db->join('prop_cities as pc','pc.city_id = p.city_id','left');
    $query = $this->db->get()->result_array();
    return $query;
}

public function get_last_table_id($table=null,$column=null)
{
    $this->db->select("MAX(".$column.")+1 as max_id");
    $this->db->from($table);
    $query = $this->db->get()->row();
    return $query;
}

public function get_property_enquiry($condition=null)
{
    $this->db->select("p.prop_name,pc.city_name,pec.mobile_no,pec.created_date");
    if(isset($condition))
    {
        $this->db->where($condition);
    }
    $this->db->from('properties as p');
    $this->db->join('property_enquiry_contacts as pec','pec.prop_id = p.prop_id','left');
    $this->db->join('prop_cities as pc','pc.city_id = p.city_id','left');
    $query = $this->db->get()->result_array();
    return $query;
}

public function get_photography()
{
    $this->db->select('*');
    if(isset($condition))
    {
        $this->db->where($condition);
    }
    $this->db->from('photo_gallery');
    //$this->db->limit(300,5416);
    $query = $this->db->get()->result_array();
    return $query;
}

public function get_category_analytics($date)
{
    $sql = "SELECT cai_id,cai.cat_id,cai.cat_ref_id,category_table_name,SUM(count) as row_count,view_url,cai.cat_id,date FROM category_analytics_info as cai
            JOIN category as cat ON cat.cat_id = cai.cat_id
            WHERE cai.date = '".$date."'
            GROUP BY cai.cat_id,cai.date ORDER BY row_count DESC";
    $query = $this->db->query($sql)->result();
    return $query;

}

public function get_category_ranking_analytics($date)
{
    $sql = "SELECT cai_id,cai.cat_id,cai.cat_ref_id,category_table_name,cc.city_name,count as row_count,count(*) as cat_count,view_url,cai.cat_id,date FROM category_analytics_info as cai
            JOIN category as cat ON cat.cat_id = cai.cat_id
            JOIN category_city_mapping as cm ON cm.cat_id = cai.cat_id AND cm.cat_ref_id = cai.cat_ref_id
            JOIN common_cities as cc ON cc.city_id = cm.city_id
            WHERE cai.date = '".$date."'
            GROUP BY cai.cat_id,cai.date,cm.city_id ORDER BY cat_count DESC";
    $query = $this->db->query($sql)->result();
    return $query;

}

public function get_city_category_analytics($date,$cat_id,$cat_table,$cat_ref_id)
{
    $sql = "SELECT cai_id,cai.cat_id,cai.cat_ref_id,cat.cat_ref_id as column_name,category_table_name,count as row_count,view_url,cai.cat_id,date,common_city_id,cc.city_name,count(*) as cat_count FROM category_analytics_info as cai
        LEFT JOIN category as cat ON cat.cat_id = cai.cat_id
        LEFT JOIN ".$cat_table."  ON ".$cat_table.".".$cat_ref_id." = cai.cat_ref_id
        LEFT JOIN common_cities as cc ON cc.city_id = ".$cat_table.".common_city_id
        WHERE cai.cat_id = '".$cat_id."' AND cai.date = '".$date."' GROUP BY common_city_id  ORDER BY cat_count DESC";
    $query = $this->db->query($sql)->result();
    return $query;

}

public function get_city_wise_category_analytics($date,$cat_id,$cat_table,$cat_ref_id,$cat_ref_name,$city_id)
{
    $sql = "SELECT cai_id,cai.cat_id,cai.cat_ref_id,cat.cat_ref_id as column_name,category_table_name,count as row_count,cai.view_url,cai.cat_id,date,common_city_id,cc.city_name,$cat_table.$cat_ref_name as profile_name FROM category_analytics_info as cai
        LEFT JOIN category as cat ON cat.cat_id = cai.cat_id
        LEFT JOIN ".$cat_table."  ON ".$cat_table.".".$cat_ref_id." = cai.cat_ref_id
        LEFT JOIN common_cities as cc ON cc.city_id = ".$cat_table.".common_city_id
        WHERE cai.cat_id = '".$cat_id."' AND cai.date = '".$date."' AND common_city_id = '".$city_id."' ";
    $query = $this->db->query($sql)->result();
    return $query;

}

public function get_most_visited_data()
{
    $sql = "SELECT cai_id,c.cat_id,cai.cat_ref_id,category_table_name,cat_ref_name,c.cat_ref_id as cat_ref_ids,count,date,view_url FROM `category_analytics_info` as cai 
            JOIN category as c ON c.cat_id = cai.cat_id
            WHERE date = CURRENT_DATE AND count != 1
            ORDER BY count DESC LIMIT 0,100";
    $query = $this->db->query($sql)->result();
    return $query;

}

public function get_most_visited_profiles()
{
    $sql = "SELECT count(*) as count_val,cai_id,c.cat_id,cai.cat_ref_id,category_table_name,cat_ref_name,c.cat_ref_id as cat_ref_ids,count,date,view_url FROM `category_analytics_info` as cai 
            JOIN category as c ON c.cat_id = cai.cat_id
            WHERE count != 1
            GROUP BY c.cat_ref_id,cai.cat_ref_id
            ORDER BY count_val DESC";
    $query = $this->db->query($sql)->result();
    return $query;

}


public function get_whatsapp_data()
{
    $sql = "SELECT wai_id,wai.cat_id,GROUP_CONCAT(DISTINCT from_mobile_no) as from_mobile_no,GROUP_CONCAT(DISTINCT to_mobile_no) as to_mobile_no,view_url,created_date,category_table_name,wai.cat_ref_id,cat_ref_name,count(*) as count FROM `whatsapp_analytics_info` as wai
        LEFT JOIN category ON category.cat_id = wai.cat_id
        WHERE date = CURRENT_DATE 
        GROUP BY wai.cat_ref_id
        ORDER BY count DESC";
            
    $query = $this->db->query($sql)->result();
    return $query;
}

public function getRankingAnalytics()
{
    $sql = "SELECT category_analytics_info.cat_id,category.cat_ref_id as column_name,category_analytics_info.cat_ref_id,SUM(category_analytics_info.count) as total_count,category_table_name,cat_ref_name FROM category_analytics_info 
        LEFT JOIN category ON category.cat_id = category_analytics_info.cat_id
        GROUP BY category_analytics_info.cat_ref_id,category_analytics_info.cat_id ORDER BY total_count DESC LIMIT 0,1000";
    
    $query = $this->db->query($sql)->result();
    return $query;

}

public function get_daily_analytics($date=null)
{
    $sql = "SELECT SUM(count) as counts,date FROM `category_analytics_info` ";
    if($date)
    {
        $sql .= " WHERE date = '$date'";
    }
    $sql.= " GROUP BY date ORDER BY date DESC";
    $query = $this->db->query($sql)->result();
    return $query;
}


public function getTopSearch()
{
    $sql = "SELECT count(cai.created_date) as val,cai.cai_id,cai.cat_id,cai.cat_ref_id,c.cat_ref_id as column_name,category_table_name,cat_ref_name,view_url,SUM(count) as count,cai.created_date,c.contact_no FROM `category_analytics_info` as cai JOIN category as c ON c.cat_id = cai.cat_id 
        WHERE cai.cat_id NOT IN(16,13) GROUP BY cat_ref_id,cat_id ORDER BY `count` DESC LIMIT 0,500";
    $query = $this->db->query($sql)->result();
    return $query;
}


public function get_websites($condition=null)
{
    $this->db->select("w.home_title,w.ws_alias,c.category_table_name,ws_id,cat_view_url,profile_id,cc.city_name");
    if(isset($condition))
    {
        $this->db->where($condition);
    }
    $this->db->from('websites as w');
    $this->db->join('category as c','c.cat_id = w.cat_id','left');
    $this->db->join('common_cities as cc','cc.city_id = w.profile_city_id','left');
    $query = $this->db->get()->result_array();
    return $query;
}

/*
public function get_bookings($type=null,$type_ref_id=null,$condition=null)
{
    $this->db->select("booking_date as start");
    if(isset($condition))
    {
        $this->db->where($condition);
    }
    $this->db->from('bookings as b');
    $this->db->join($type, $type.'.'.$type_ref_id .'= b.cat_ref_id','left');
    $this->db->where('b.active',1);
    $query = $this->db->get()->result_array();
    return $query;
}
*/

}

?>