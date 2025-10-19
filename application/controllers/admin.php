<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Admin extends CI_Controller {

	 public function __construct() {
        parent::__construct();
        $this->load->model(array('Home_model'));
    }

	public function index()
	{
		// $date = date('Y-m-d');
		// $cond = array('created' => $date);
		// $data['news_list'] = $this->Home_model->get_result('news',$cond);
		// $this->load->view('home/index',$data);
		// $this->load->view('footer');
	}

	public function addCategoryDetails()
	{
		$this->load->view('admin/addCategoryDetails');
		$this->load->view('footer');
	}

	function addContactDetails()
	{


		$type = $this->input->post('type');
		$city_name = $this->input->post('city');
		$city_alias = $this->input->post('city_alias');
		$name = $this->input->post('name');
		$contact_no = $this->input->post('contact_no');
		$address = $this->input->post('address');
		
		$address .= " <br> Contact No:  ".$contact_no;

		if($type == 'hospital')
		{
			$data = array('hospital' => $name,'hospital_city_name' => $city_name,'hospital_city_alias' => $city_alias,'hospital_address' => $address,'is_delete' => 1);
			$table = 'hospitals';
			$condition = array('hospital' => $name,'hospital_city_name' => $city_name);
		}
		else if($type == 'medical')
		{
			$data = array('medical_name' => $name,'med_city_name' => $city_name,'med_city_alias' => $city_alias,'medical_desc' => $address,'is_delete' => 1);
			$table = 'medicals';
			$condition = array('medical_name' => $name,'med_city_name' => $city_name);
		}
		else if($type == 'lab')
		{
			$lab_description = $name.'<br><br> Address:'.$address.'<br><br> Phone: '.$contact_no;
			$alias = str_replace(' ','-',$name);
			$data = array('lab_name' => $name,'lab_alias' => $alias,'city_name' => $city_name,'city_alias' => $city_alias,'lab_centres' => $address, 'lab_description' => $lab_description,'is_delete' => 1);
			$table = 'lab_centres';
			$condition = array('lab_name' => $name,'city_name' => $city_name);
		}
		else if($type == 'building_material_suppliers')
		{
			$data = array('build_material_supplier' => $name,'med_city_name' => $city_name,'med_city_alias' => $city_alias,'supplier_address' => $address,'supplier_contact_no' => $contact_no,'is_delete' => 1);
			$table = 'building_material_suppliers';
			$condition = array('build_material_supplier' => $name,'med_city_name' => $city_name);
		}
		else if($type == 'electricians')
		{
			$data = array('electrician' => $name,'elect_city_name' => $city_name,'elect_city_alias' => $city_alias,'elect_address' => $address,'elect_mobile_no' => $contact_no,'is_delete' => 1);
			$table = 'electricians';
			$condition = array('electrician' => $name,'elect_city_name' => $city_name);
		}
		else if($type == 'painters')
		{
			$data = array('painter' => $name,'city_name' => $city_name,'city_alias' => $city_alias,'painter_address' => $address,'painter_contact_no' => $contact_no,'is_delete' => 1);
			$table = 'painters';
			$condition = array('painter' => $name,'city_name' => $city_name);
		}
		else if($type == 'plumbers')
		{
			$data = array('plumber' => $name,'plumb_city_name' => $city_name,'plumb_city_alias' => $city_alias,'plumb_address' => $address,'plumb_contact_no' => $contact_no,'is_delete' => 1);
			$table = 'plumbers';
			$condition = array('plumber' => $name,'plumb_city_name' => $city_name);
		}
		else if($type == 'beauty_parlours')
		{
			$data = array('parlor_name' => $name,'city_name' => $city_name,'city_alias' => $city_alias,'parlor_address' => $address,'parlor_contact_no' => $contact_no,'is_delete' => 1);
			$table = 'beauty_parlors';
			$condition = array('parlor_name' => $name,'city_name' => $city_name);
		}
		else if($type == 'cabs')
		{
			$data = array('cab_name' => $name,'cab_city_name' => $city_name,'cab_city_alias' => $city_alias,'cab_address' => $address,'cab_contact_no' => $contact_no,'is_delete' => 1);
			$table = 'cabs';
			$condition = array('cab_name' => $name,'cab_city_name' => $city_name);
		}
		else if($type == 'catering_services')
		{
			$data = array('caterer_name' => $name,'city_name' => $city_name,'city_alias' => $city_alias,'caterer_address' => $address,'caterer_contact_no' => $contact_no,'is_delete' => 1);
			$table = 'catering_services';
			$condition = array('caterer_name' => $name,'city_name' => $city_name);
		}
		else if($type == 'covering_jewellery_shops')
		{
			$data = array('shop_name' => $name,'city_name' => $city_name,'city_alias' => $city_alias,'shop_address' => $address,'shop_contact_no' => $contact_no,'is_delete' => 1);
			$table = 'covering_jwellery_shops';
			$condition = array('shop_name' => $name,'city_name' => $city_name);
		}
		else if($type == 'marriage_decorators')
		{
			$data = array('decorator_name' => $name,'city_name' => $city_name,'city_alias' => $city_alias,'decorator_address' => $address,'decorator_contact_no' => $contact_no,'is_delete' => 1);
			$table = 'marriage_decorators';
			$condition = array('decorator_name' => $name,'city_name' => $city_name);
		}
		else if($type == 'marriage_halls')
		{
			$data = array('marriage_hall' => $name,'city_name' => $city_name,'city_alias' => $city_alias,'hall_address' => $address,'hall_contact_no' => $contact_no,'is_delete' => 1);
			$table = 'marriage_halls';
			$condition = array('marriage_hall' => $name,'city_name' => $city_name);
		}
		else if($type == 'matiromony_services')
		{
			$data = array('matrimonial_name' => $name,'city_name' => $city_name,'city_alias' => $city_alias,'matrimonial_address' => $address,'matrimonial_contact_no' => $contact_no,'is_delete' => 1);
			$table = 'matrimonial_services';
			$condition = array('matrimonial_name' => $name,'city_name' => $city_name);
		}
		else if($type == 'photography')
		{
			$data = array('photographer_name' => $name,'city_name' => $city_name,'city_alias' => $city_alias,'address' => $address,'mobile_no' => $contact_no,'is_delete' => 1);
			$table = 'photographers';
			$condition = array('photographer_name' => $name,'city_name' => $city_name);
		}

		$is_exists = $this->Home_model->get_result($table,$condition);
		if(count($is_exists) > 0)
		{
			echo '0';
		}
		else
		{
			$results = $this->Home_model->insert_record($table,$data);	
			if($results != '')
			{
				echo '1';
			}
		}
		

	}
}