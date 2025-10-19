<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Home_model extends CI_Model {

public function insert_record($table=null,$data=null)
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

public function delete_record($condition=null,$table=null)
{
    $this->db->where($condition);
    $this->db->delete($table);
}
public function get_result($table=null,$condition=null,$single=null,$order_by_column=null,$order_by=null)
{
    $this->db->select('*');
	if(isset($condition))
	{
		$this->db->where($condition);
	}
    $this->db->from($table);
    
    
    if(isset($order_by))
    {
       $this->db->order_by($order_by_column,$order_by);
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

public function get_building_material_suppliers_cities($condition=null)
{
    $this->db->select('city_name,city_alias');
    if(isset($condition))
    {
        $this->db->where($condition);
    }
    $this->db->from('building_material_suppliers');
    $this->db->group_by('city_alias');
    $query = $this->db->get()->result_array();
    return $query;
}

public function get_building_design_planners_cities($condition=null)
{
    $this->db->select('city_name,city_alias');
    if(isset($condition))
    {
        $this->db->where($condition);
    }
    $this->db->from('building_design_planners');
    $this->db->group_by('city_alias');
    $query = $this->db->get()->result_array();
    return $query;
}


public function get_electricians_cities($condition=null)
{
    $this->db->select('elect_city_name,elect_city_alias');
    if(isset($condition))
    {
        $this->db->where($condition);
    }
    $this->db->from('electricians');
    $this->db->group_by('elect_city_alias');
    $query = $this->db->get()->result_array();
    return $query;
}

public function get_painters_cities($condition=null)
{
    $this->db->select('city_name,city_alias');
    if(isset($condition))
    {
        $this->db->where($condition);
    }
    $this->db->from('painters');
    $this->db->group_by('city_alias');
    $query = $this->db->get()->result_array();
    return $query;
}

public function get_plumbers_cities($condition=null)
{
    $this->db->select('plumb_city_name,plumb_city_alias');
    if(isset($condition))
    {
        $this->db->where($condition);
    }
    $this->db->from('plumbers');
    $this->db->group_by('plumb_city_alias');
    $query = $this->db->get()->result_array();
    return $query;
}

public function get_build_planners_cities($condition=null)
{
    $this->db->select('city_name,city_alias');
    if(isset($condition))
    {
        $this->db->where($condition);
    }
    $this->db->from('building_design_planners');
    $this->db->group_by('city_alias');
    $query = $this->db->get()->result_array();
    return $query;
}

public function get_beauty_parlours_cities($condition=null)
{
    $this->db->select('city_name,city_alias');
    if(isset($condition))
    {
        $this->db->where($condition);
    }
    $this->db->from('beauty_parlors');
    $this->db->group_by('city_alias');
    $query = $this->db->get()->result_array();
    return $query;
}

public function get_catering_services_cities($condition=null)
{
    $this->db->select('city_name,city_alias');
    if(isset($condition))
    {
        $this->db->where($condition);
    }
    $this->db->from('catering_services');
    $this->db->group_by('city_alias');
    $query = $this->db->get()->result_array();
    return $query;
}

public function get_covering_jewellery_shops_cities($condition=null)
{
    $this->db->select('city_name,city_alias');
    if(isset($condition))
    {
        $this->db->where($condition);
    }
    $this->db->from('covering_jwellery_shops');
    $this->db->group_by('city_alias');
    $query = $this->db->get()->result_array();
    return $query;
}

public function get_marriage_decorators_cities($condition=null)
{
    $this->db->select('city_name,city_alias');
    if(isset($condition))
    {
        $this->db->where($condition);
    }
    $this->db->from('marriage_decorators');
    $this->db->group_by('city_alias');
    $query = $this->db->get()->result_array();
    return $query;
}

public function get_marriage_halls_cities($condition=null)
{
    $this->db->select('city_name,city_alias');
    if(isset($condition))
    {
        $this->db->where($condition);
    }
    $this->db->from('marriage_halls');
    $this->db->group_by('city_alias');
    $query = $this->db->get()->result_array();
    return $query;
}

public function get_matiromony_services_cities($condition=null)
{
    $this->db->select('city_name,city_alias');
    if(isset($condition))
    {
        $this->db->where($condition);
    }
    $this->db->from('matrimonial_services');
    $this->db->group_by('city_alias');
    $query = $this->db->get()->result_array();
    return $query;
}

public function get_photography_cities($condition=null)
{
    $this->db->select('city_name,city_alias');
    if(isset($condition))
    {
        $this->db->where($condition);
    }
    $this->db->from('photographers');
    $this->db->group_by('city_alias');
    $query = $this->db->get()->result_array();
    return $query;
}

public function get_photography_gallery($condition=null)
{
    $this->db->select('*');
    if(isset($condition))
    {
        $this->db->where($condition);
    }
    $this->db->from('photo_gallery');
    $query = $this->db->get()->result_array();
    return $query;
}

public function get_hospital_cities($condition=null)
{
    $this->db->select('hospital_city_name,hospital_city_alias');
    if(isset($condition))
    {
        $this->db->where($condition);
    }
    $this->db->from('hospitals');
    $this->db->group_by('hospital_city_alias');
    $query = $this->db->get()->result_array();
    return $query;
}

public function get_medical_cities($condition=null)
{
    $this->db->select('med_city_name,med_city_alias');
    if(isset($condition))
    {
        $this->db->where($condition);
    }
    $this->db->from('medicals');
    $this->db->group_by('med_city_alias');
    $query = $this->db->get()->result_array();
    return $query;
}

public function get_lab_cities($condition=null)
{
    $this->db->select('city_name,city_alias');
    if(isset($condition))
    {
        $this->db->where($condition);
    }
    $this->db->from('lab_centres');
    $this->db->group_by('city_alias');
    $query = $this->db->get()->result_array();
    return $query;
}

public function get_cabs_cities($condition=null)
{
    $this->db->select('cab_city_name,cab_city_alias');
    if(isset($condition))
    {
        $this->db->where($condition);
    }
    $this->db->from('cabs');
    $this->db->group_by('cab_city_alias');
    $query = $this->db->get()->result_array();
    return $query;
}

public function get_cabs($condition=null)
{
    $this->db->select('*');
    if(isset($condition))
    {
        $this->db->where($condition);
    }
    $this->db->from('cabs');
    $query = $this->db->get()->result_array();
    return $query;
}

public function get_astrologers_cities($condition=null)
{
    $this->db->select('city_name,city_alias');
    if(isset($condition))
    {
        $this->db->where($condition);
    }
    $this->db->from('astrologers');
    $this->db->group_by('city_alias');
    $query = $this->db->get()->result_array();
    return $query;
}

public function get_astrologers($condition=null)
{
    $this->db->select('*');
    if(isset($condition))
    {
        $this->db->where($condition);
    }
    $this->db->from('astrologers');
    $query = $this->db->get()->result_array();
    return $query;
}

public function get_furniture_dealers_cities($condition=null)
{
    $this->db->select('city_name,city_alias');
    if(isset($condition))
    {
        $this->db->where($condition);
    }
    $this->db->from('furniture_dealers');
    $this->db->group_by('city_alias');
    $query = $this->db->get()->result_array();
    return $query;
}

public function get_furniture_dealers($condition=null)
{
    $this->db->select('*');
    if(isset($condition))
    {
        $this->db->where($condition);
    }
    $this->db->from('furniture_dealers');
    $query = $this->db->get()->result_array();
    return $query;
}

public function get_readymade_shops_cities($condition=null)
{
    $this->db->select('city_name,city_alias');
    if(isset($condition))
    {
        $this->db->where($condition);
    }
    $this->db->from('readymade_shops');
    $this->db->group_by('city_alias');
    $query = $this->db->get()->result_array();
    return $query;
}

public function get_readymade_shops($condition=null)
{
    $this->db->select('*');
    if(isset($condition))
    {
        $this->db->where($condition);
    }
    $this->db->from('readymade_shops');
    $query = $this->db->get()->result_array();
    return $query;
}

public function get_duplicates()
{
    $sql = "SELECT photograph_id,photographer_name, COUNT( photographer_alias )   duplicates,GROUP_CONCAT(photograph_id) as user_ids
            FROM photographers
            GROUP BY photographer_alias
            HAVING duplicates >1  
            ORDER BY `photographers`.`photograph_id` ASC";
    $query = $this->db->query($sql)->result();
    return $query;
}

public function get_halls()
{
     $sql = "SELECT * 
            FROM marriage_halls
            WHERE marriage_hall > 0";
    $query = $this->db->query($sql)->result();
    return $query;
}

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


public function get_properties($condition=null)
{
    $this->db->select("p.*,pc.city_name,pc.city_alias");
    if(isset($condition))
    {
        $this->db->where($condition);
    }
    $this->db->from('properties as p');
    $this->db->join('prop_cities as pc','pc.city_id = p.city_id','left');
    $query = $this->db->get()->result_array();
    return $query;
}

public function get_properties_cities($condition=null)
{
    $this->db->select("p.city_id,pc.city_name,pc.city_alias");
    if(isset($condition))
    {
        $this->db->where($condition);
    }
    $this->db->from('properties as p');
    $this->db->join('prop_cities as pc','pc.city_id = p.city_id','left');
    $this->db->group_by('p.city_id');
    $query = $this->db->get()->result_array();
    return $query;
}

public function get_ipl_live_score($condition=null,$bulk=null)
{
    $this->db->select("iss.*,iss.match_id,im.team_1,im.team_1_img,im.team_2,im.team_2_img,start_date_time");
    if(isset($condition))
    {
        $this->db->where($condition);
    }
    $this->db->from('ipl_score_summary as iss');
    $this->db->join('ipl_matches as im','im.ref_id = iss.match_id','left');
    $this->db->group_by('ball_by_ball');
    $this->db->order_by('summary_id','DESC');
    if($bulk != '')
    {
         $query = $this->db->get()->result_array();
    }
    else
    {
         $query = $this->db->get()->row();
    }
   
    return $query;
}

public function get_ipl_team_table_overview()
{
    $this->db->select("ipl_overview.*,ipl_teams.image");
    $this->db->from('ipl_overview');
    $this->db->join('ipl_teams','ipl_teams.team_name = ipl_overview.team','left');
    $this->db->order_by('position','ASC');
    $query = $this->db->get()->result_array();
    return $query;
}

public function get_bank_cities($bank_alias=null)
{
    $sql = "SELECT common_cities.city_id,common_cities.city_name,common_cities.city_alias,bank_name,bank_alias FROM banks
            LEFT JOIN bank_cities_mapping ON bank_cities_mapping.bank_id = banks.bank_id
            LEFT JOIN common_cities ON common_cities.city_id = bank_cities_mapping.city_id ";
            
    if($bank_alias)
    {
       $sql .=  " WHERE bank_alias = '".$bank_alias."'";
    }

    $sql .=" ORDER BY common_cities.city_name ASC";

    $query = $this->db->query($sql)->result_array();
    return $query;
}

public function get_branches($bank_alias=null,$city_alias=null)
{
    $sql = "SELECT bb_id,branch_name,branch_alias,common_cities.city_id,common_cities.city_name,common_cities.city_alias,bank_branches.bank_id,ifsc_code,bank_name,bank_alias,city_name,city_alias FROM bank_branches
            LEFT JOIN common_cities ON common_cities.city_id = bank_branches.city_id
            LEFT JOIN banks ON banks.bank_id = bank_branches.bank_id ";
            
    if($bank_alias)
    {
       $sql .=  " WHERE banks.bank_alias = '".$bank_alias."' AND city_alias = '".$city_alias."'";
    }

    $sql .=" ORDER BY branch_name ASC";

    $query = $this->db->query($sql)->result_array();
    return $query;
}

public function get_branch_info($id=null,$others=null)
{
    $sql = "SELECT bank_branch_info.*,bank_branches.ifsc_code,bank_name,bank_alias,city_name,city_alias,bank_img,branch_alias,branch_name 
            FROM bank_branch_info
            LEFT JOIN bank_branches ON bank_branches.bb_id = bank_branch_info.bb_id
            LEFT JOIN common_cities ON common_cities.city_id = bank_branch_info.city_id
            LEFT JOIN banks ON banks.bank_id = bank_branch_info.bank_id ";
            
    if(!empty($others))
    {
        $id_val = explode('-',$id);
        $ids = $id_val[0];
        $city_id = $id_val[1];
        $bank_id = $id_val[2];

       $sql .=  " WHERE bank_branch_info.bb_id != '".$id."' AND bank_branch_info.city_id = '".$city_id."' AND bank_branch_info.bank_id = '".$bank_id."'";
    }
    else
    {
       $sql .=  " WHERE bank_branch_info.bb_id = '".$id."'";
    }


    if(!empty($others))
    {
        $query = $this->db->query($sql)->result_array();
    }
    else
    {
        $query = $this->db->query($sql)->row_array();
    }
    return $query;
}

public function get_school_cities($start=null,$end=null)
{
    $sql = "SELECT sc_city_id,common_cities.city_id,common_cities.city_name,common_cities.city_alias FROM school_cities
            LEFT JOIN common_cities ON common_cities.city_id = school_cities.common_city_id ";
            
    $sql .=" ORDER BY common_cities.city_name ASC ";
    
    if($start != '' && $end != '')
    {
        $sql .=" LIMIT ".$start.",".$end."";
    }

    $query = $this->db->query($sql)->result_array();
    return $query;
}

public function get_school_sub_cities($city_id=null)
{
    $sql = "SELECT sc_sub_city_id as city_id,school_sub_city_name as city_name,school_sub_city_alias as city_alias FROM school_sub_cities
            LEFT JOIN common_cities ON common_cities.city_id = school_sub_cities.city_id ";
            
    if($city_id)
    {
        $sql .=  " WHERE school_sub_cities.city_id = '".$city_id."'";
    }
    $sql .=" ORDER BY school_sub_city_name ASC";

    $query = $this->db->query($sql)->result_array();
    return $query;
}

public function get_school_taluk_clusters($city_id=null,$sub_city_id=null)
{
    $sql = "SELECT sc_taluk_id as city_id,school_taluk_name as city_name,school_taluk_alias as city_alias,common_cities.city_alias as main_city_alias,school_sub_city_alias FROM school_taluk_clusters
            LEFT JOIN school_sub_cities ON school_sub_cities.sc_sub_city_id = school_taluk_clusters.sub_city_id 
            LEFT JOIN common_cities ON common_cities.city_id = school_sub_cities.city_id ";
            
    if($sub_city_id)
    {
        $sql .=  " WHERE school_taluk_clusters.sub_city_id = '".$sub_city_id."' AND school_sub_cities.city_id = '".$city_id."'";
    }
    $sql .=" ORDER BY school_taluk_name ASC";

    $query = $this->db->query($sql)->result_array();
    return $query;
}


public function get_schools_list($city_id=null,$sub_city_id=null,$taluk_id=null)
{
    $sql = "SELECT schools.*,sc_taluk_id as city_id,school_taluk_name as city_name,school_taluk_alias as city_alias FROM schools
            LEFT JOIN school_sub_cities ON school_sub_cities.sc_sub_city_id = schools.sub_city_id 
            LEFT JOIN common_cities ON common_cities.city_id = school_sub_cities.city_id 
            LEFT JOIN school_taluk_clusters ON school_taluk_clusters.sc_taluk_id = schools.taluk_id ";
            
    if($taluk_id)
    {
        $sql .=  " WHERE school_taluk_clusters.sub_city_id = '".$sub_city_id."' AND school_sub_cities.city_id = '".$city_id."' AND schools.taluk_id = '".$taluk_id."'";
    }
    $sql .=" ORDER BY school_name ASC";

    $query = $this->db->query($sql)->result_array();
    return $query;
}

public function get_school_data($id=null,$others=null)
{
    $sql = "SELECT schools.*,school_information.info_data,school_infrastructure.infra_data,school_sub_city_name,school_sub_cities.school_sub_city_alias,common_cities.city_name,common_cities.city_alias,school_taluk_alias
            FROM schools
            LEFT JOIN common_cities on common_cities.city_id = schools.common_city_id
            LEFT JOIN school_infrastructure on school_infrastructure.school_id = schools.school_id
            LEFT JOIN school_information on school_information.school_id = schools.school_id
            LEFT JOIN school_sub_cities on school_sub_cities.sc_sub_city_id = schools.sub_city_id
            LEFT JOIN school_taluk_clusters on school_taluk_clusters.sc_taluk_id = schools.taluk_id";
            
    if(!empty($others))
    {
        $id_val = explode('-',$id);
        $ids = $id_val[0];
        $sub_city_id = $id_val[1];
        
       $sql .=  " WHERE schools.school_id != '".$id."' AND schools.sub_city_id = '".$sub_city_id."'";
    }
    else if(!empty($id))
    {
       $sql .=  " WHERE schools.school_id = '".$id."'";
    }


    if(!empty($others))
    {
        $query = $this->db->query($sql)->result_array();
    }
    else if(!empty($id))
    {
        $query = $this->db->query($sql)->row_array();
    }
    else
    {
        $query = $this->db->query($sql)->result_array();
    }
    return $query;
}


public function get_city_school_data($city_id=null)
{
    $sql = "SELECT schools.school_id,school_alias,school_sub_cities.school_sub_city_alias,common_cities.city_alias,school_taluk_alias
            FROM schools
            LEFT JOIN common_cities ON common_cities.city_id = schools.common_city_id
            LEFT JOIN school_infrastructure ON school_infrastructure.school_id = schools.school_id
            LEFT JOIN school_information ON school_information.school_id = schools.school_id
            LEFT JOIN school_sub_cities ON school_sub_cities.sc_sub_city_id = schools.sub_city_id
            LEFT JOIN school_taluk_clusters ON school_taluk_clusters.sc_taluk_id = schools.taluk_id 
             ";
            
    if(!empty($city_id))
    {
       $sql .=  " WHERE schools.common_city_id = '".$city_id."'";
    }

    $query = $this->db->query($sql)->result_array();
    return $query;
}

public function get_city_school_crone_data($city_id=null)
{
    $sql = "SELECT schools.school_id,school_alias,school_sub_cities.school_sub_city_alias,common_cities.city_alias
            FROM schools
            LEFT JOIN common_cities ON common_cities.city_id = schools.common_city_id
            LEFT JOIN school_sub_cities ON school_sub_cities.sc_sub_city_id = schools.sub_city_id ";
            
    if(!empty($city_id))
    {
       $sql .=  " WHERE schools.common_city_id = '".$city_id."'";
    }

    $query = $this->db->query($sql)->result_array();
    return $query;
}


public function profile_count($cat_id,$cat_ref_id)
{
    $sql = "SELECT SUM(count) as count FROM `category_analytics_info` WHERE cat_id = $cat_id AND cat_ref_id = $cat_ref_id";
    $query = $this->db->query($sql)->row();
    return $query;
}

public function get_online_ads()
{
    $this->db->select("online_ads.*,category.category_table_name");
    $this->db->from('online_ads');
    $this->db->join('category','category.cat_id = online_ads.cat_id','left');
    $this->db->where('status',1);
    $this->db->order_by('ad_id','DESC');
    $query = $this->db->get()->result_array();
    return $query;
}

}

?>