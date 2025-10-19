<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Home extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -  
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in 
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see http://codeigniter.com/user_guide/general/urls.html
	 */
	 public function __construct() {
        parent::__construct();
        $this->load->model(array('Home_model'));
    }

	public function index()
	{
		$data['news_list'] = $this->Home_model->get_result('news');
		$this->load->view('header');
		$this->load->view('home/index',$data);
		$this->load->view('footer');
	}

	public function about()
	{
		$this->load->view('header');
		$this->load->view('home/about');
		$this->load->view('footer');
	}

	public function news()
	{
		$this->load->view('header');
		$this->load->view('news/news');
		$this->load->view('footer');
	}

	public function news_list()
	{
		$data['news_list'] = $this->Home_model->get_result('news');
		$this->load->view('header');
		$this->load->view('news/news_list',$data);
		$this->load->view('footer');
	}

	public function news_view($id)
	{
		$id = base64_decode($id);
		$cond = array('news_id' => $id);
		$list_cond = array('news_id' => $id);
		$date = date('Y-m-d');
		$list_cond = "news_id != '".$id."' AND created != ".$date;
		$data['news'] = $this->Home_model->get_result('news',$cond,'single');
		$data['news_list'] = $this->Home_model->get_result('news',$list_cond);
		$data['news_id'] = $id;
		$this->load->view('header');
		$this->load->view('news/news_view',$data);
		$this->load->view('footer');
	}


	public function construction()
	{
		$data['news_list'] = $this->Home_model->get_result('news');
		$this->load->view('header');
		$this->load->view('construction/construction',$data);
		$this->load->view('footer');
	}

	public function building_material_suppliers_cities()
	{
		$data['building_material_suppliers_cities'] = $this->Home_model->get_building_material_suppliers_cities();
		$this->load->view('header');
		$this->load->view('construction/building_material_suppliers_cities',$data);
		$this->load->view('footer');
	}

	public function building_material_suppliers($city=null)
	{
		if($city != '')
		{
			$condition = array('city_alias' => $city);
			$data['building_material_suppliers'] = $this->Home_model->get_result('building_material_suppliers',$condition);
		}
		$cities = $data['building_material_suppliers'];
		$data['city_name'] = $cities[0]['city_name'];
		$data['city_alias'] = $cities[0]['city_alias'];
		$this->load->view('header');
		$this->load->view('construction/building_material_suppliers_list',$data);
		$this->load->view('footer');
	}

	public function building_material_suppliers_view($id=null,$city=null)
	{
		if($city != '' && $id != '')
		{
			$condition = array('city_alias' => $city,'build_sup_id' => $id);
			$data['building_material_suppliers'] = $this->Home_model->get_result('building_material_suppliers',$condition,'single');
			$building_material_suppliers_condition = "city_alias = '".$city."' AND build_sup_id != ".$id;
			$data['city_building_material_suppliers'] = $this->Home_model->get_result('building_material_suppliers',$building_material_suppliers_condition);
			$city_condition = "city_alias != '".$city."'";
			$data['cities'] = $this->Home_model->get_building_material_suppliers_cities($city_condition);
			$elect_city_condition = "elect_city_alias = '".$city."'";
			$data['electricians'] = $this->Home_model->get_result('electricians',$elect_city_condition);
			$painters_city_condition = "city_alias = '".$city."'";
			$data['painters'] = $this->Home_model->get_result('painters',$painters_city_condition);
			$plumbers_city_condition = "plumb_city_alias = '".$city."'";
			$data['plumbers'] = $this->Home_model->get_result('plumbers',$plumbers_city_condition);
		}
		
		$this->load->view('header',$data);
		$this->load->view('construction/building_material_suppliers_view',$data);
		$this->load->view('footer');
	}

	public function electricians_cities()
	{
		$data['electricians_cities'] = $this->Home_model->get_electricians_cities();
		$this->load->view('header');
		$this->load->view('construction/electricians_cities',$data);
		$this->load->view('footer');
	}

	public function electricians($city=null)
	{
		if($city != '')
		{
			$condition = array('elect_city_alias' => $city);
			$data['electricians'] = $this->Home_model->get_result('electricians',$condition);
		}
		$cities = $data['electricians'];
		$data['city_name'] = $cities[0]['elect_city_name'];
		$data['city_alias'] = $cities[0]['elect_city_alias'];
		$this->load->view('header');
		$this->load->view('construction/electricians_list',$data);
		$this->load->view('footer');
	}

	public function electricians_view($id=null,$city=null)
	{
		if($city != '' && $id != '')
		{
			$condition = array('elect_city_alias' => $city,'electrician_id' => $id);
			$data['electricians'] = $this->Home_model->get_result('electricians',$condition,'single');
			$electricians_condition = "elect_city_alias = '".$city."' AND electrician_id != ".$id;
			$data['city_electricians'] = $this->Home_model->get_result('electricians',$electricians_condition);
			$city_condition = "elect_city_alias != '".$city."'";
			$data['cities'] = $this->Home_model->get_electricians_cities($city_condition);
			$build_city_condition = "city_alias = '".$city."'";
			$data['building_material_suppliers'] = $this->Home_model->get_result('building_material_suppliers',$build_city_condition);
			$painters_city_condition = "city_alias = '".$city."'";
			$data['painters'] = $this->Home_model->get_result('painters',$painters_city_condition);
			$plumbers_city_condition = "plumb_city_alias = '".$city."'";
			$data['plumbers'] = $this->Home_model->get_result('plumbers',$plumbers_city_condition);
		}
		
		$this->load->view('header',$data);
		$this->load->view('construction/electricians_view',$data);
		$this->load->view('footer');
	}

	public function painters_cities()
	{
		$data['painters_cities'] = $this->Home_model->get_painters_cities();
		$this->load->view('header');
		$this->load->view('construction/painters_cities',$data);
		$this->load->view('footer');
	}

	public function painters($city=null)
	{
		if($city != '')
		{
			$condition = array('city_alias' => $city);
			$data['painters'] = $this->Home_model->get_result('painters',$condition);
		}
		$cities = $data['painters'];
		$data['city_name'] = $cities[0]['city_name'];
		$data['city_alias'] = $cities[0]['city_alias'];
		$this->load->view('header');
		$this->load->view('construction/painters_list',$data);
		$this->load->view('footer');
	}

	public function painters_view($id=null,$city=null)
	{
		if($city != '' && $id != '')
		{
			$condition = array('city_alias' => $city,'painter_id' => $id);
			$data['painters'] = $this->Home_model->get_result('painters',$condition,'single');
			$painters_condition = "city_alias = '".$city."' AND painter_id != ".$id;
			$data['city_painters'] = $this->Home_model->get_result('painters',$painters_condition);
			$city_condition = "city_alias != '".$city."'";
			$data['cities'] = $this->Home_model->get_painters_cities($city_condition);
			$build_city_condition = "city_alias = '".$city."'";
			$data['building_material_suppliers'] = $this->Home_model->get_result('building_material_suppliers',$build_city_condition);
			$elect_city_condition = "elect_city_alias = '".$city."'";
			$data['electricians'] = $this->Home_model->get_result('electricians',$elect_city_condition);
			$plumbers_city_condition = "plumb_city_alias = '".$city."'";
			$data['plumbers'] = $this->Home_model->get_result('plumbers',$plumbers_city_condition);
		}
		
		$this->load->view('header',$data);
		$this->load->view('construction/painters_view',$data);
		$this->load->view('footer');
	}
	
	public function plumbers_cities()
	{
		$data['plumbers_cities'] = $this->Home_model->get_plumbers_cities();
		$this->load->view('header');
		$this->load->view('construction/plumbers_cities',$data);
		$this->load->view('footer');
	}

	public function plumbers($city=null)
	{
		if($city != '')
		{
			$condition = array('plumb_city_alias' => $city);
			$data['plumbers'] = $this->Home_model->get_result('plumbers',$condition);
		}
		$cities = $data['plumbers'];
		$data['city_name'] = $cities[0]['plumb_city_name'];
		$data['city_alias'] = $cities[0]['plumb_city_alias'];
		$this->load->view('header');
		$this->load->view('construction/plumbers_list',$data);
		$this->load->view('footer');
	}

	public function plumbers_view($id=null,$city=null)
	{
		if($city != '' && $id != '')
		{
			$condition = array('plumb_city_alias' => $city,'plumber_id' => $id);
			$data['plumbers'] = $this->Home_model->get_result('plumbers',$condition,'single');
			$plumbers_condition = "plumb_city_alias = '".$city."' AND plumber_id != ".$id;
			$data['city_plumbers'] = $this->Home_model->get_result('plumbers',$plumbers_condition);
			$city_condition = "plumb_city_alias != '".$city."'";
			$data['cities'] = $this->Home_model->get_plumbers_cities($city_condition);
			$build_city_condition = "city_alias = '".$city."'";
			$data['building_material_suppliers'] = $this->Home_model->get_result('building_material_suppliers',$build_city_condition);
			$elect_city_condition = "elect_city_alias = '".$city."'";
			$data['electricians'] = $this->Home_model->get_result('electricians',$elect_city_condition);
			$painters_city_condition = "city_alias = '".$city."'";
			$data['painters'] = $this->Home_model->get_result('painters',$painters_city_condition);
		}
		
		$this->load->view('header',$data);
		$this->load->view('construction/plumbers_view',$data);
		$this->load->view('footer');
	}

	public function wedding()
	{
		$data['news_list'] = $this->Home_model->get_result('news');
		$this->load->view('header');
		$this->load->view('wedding/wedding',$data);
		$this->load->view('footer');
	}

	public function beauty_parlours_cities()
	{
		$data['beauty_parlours_cities'] = $this->Home_model->get_beauty_parlours_cities();
		$this->load->view('header');
		$this->load->view('wedding/beauty_parlours_cities',$data);
		$this->load->view('footer');
	}

	public function beauty_parlours($city=null)
	{
		if($city != '')
		{
			$condition = array('city_alias' => $city);
			$data['beauty_parlours'] = $this->Home_model->get_result('beauty_parlors',$condition);
		}
		$cities = $data['beauty_parlours'];
		$data['city_name'] = $cities[0]['city_name'];
		$data['city_alias'] = $cities[0]['city_alias'];
		$this->load->view('header');
		$this->load->view('wedding/beauty_parlours_list',$data);
		$this->load->view('footer');
	}

	public function beauty_parlours_view($id=null,$city=null)
	{
		if($city != '' && $id != '')
		{
			$par_condition = array('city_alias' => $city,'bp_id' => $id);
			$data['beauty_parlours'] = $this->Home_model->get_result('beauty_parlors',$par_condition,'single');
			$beauty_parlours_condition = "city_alias = '".$city."' AND bp_id != ".$id;
			$data['city_beauty_parlours'] = $this->Home_model->get_result('beauty_parlors',$beauty_parlours_condition);
			$city_condition = "city_alias != '".$city."'";
			$data['cities'] = $this->Home_model->get_beauty_parlours_cities($city_condition);

			$condition = array('city_alias' => $city);
			$data['marriage_decorators'] = $this->Home_model->get_result('marriage_decorators',$condition);
			$data['matiromony_services'] = $this->Home_model->get_result('matrimonial_services',$condition);
			$data['catering_services'] = $this->Home_model->get_result('catering_services',$condition);
			$data['covering_jewellery_shops'] = $this->Home_model->get_result('covering_jwellery_shops',$condition);
			$data['marriage_halls'] = $this->Home_model->get_result('marriage_halls',$condition);
		}
		
		$this->load->view('header',$data);
		$this->load->view('wedding/beauty_parlours_view',$data);
		$this->load->view('footer');
	}

	public function catering_services_cities()
	{
		$data['catering_services_cities'] = $this->Home_model->get_catering_services_cities();
		$this->load->view('header');
		$this->load->view('wedding/catering_services_cities',$data);
		$this->load->view('footer');
	}

	public function catering_services($city=null)
	{
		if($city != '')
		{
			$condition = array('city_alias' => $city);
			$data['catering_services'] = $this->Home_model->get_result('catering_services',$condition);
		}
		$cities = $data['catering_services'];
		$data['city_name'] = $cities[0]['city_name'];
		$data['city_alias'] = $cities[0]['city_alias'];
		$this->load->view('header');
		$this->load->view('wedding/catering_services_list',$data);
		$this->load->view('footer');
	}

	public function catering_services_view($id=null,$city=null)
	{
		if($city != '' && $id != '')
		{
			$condition = array('city_alias' => $city,'cs_id' => $id);
			$data['catering_services'] = $this->Home_model->get_result('catering_services',$condition,'single');
			$catering_services_condition = "city_alias = '".$city."' AND cs_id != ".$id;
			$data['city_catering_services'] = $this->Home_model->get_result('catering_services',$catering_services_condition);
			$city_condition = "city_alias != '".$city."'";
			$data['cities'] = $this->Home_model->get_catering_services_cities($city_condition);

			$condition = array('city_alias' => $city);
			$data['beauty_parlours'] = $this->Home_model->get_result('beauty_parlors',$condition);
			$data['covering_jewellery_shops'] = $this->Home_model->get_result('covering_jwellery_shops',$condition);
			$data['marriage_decorators'] = $this->Home_model->get_result('marriage_decorators',$condition);
			$data['marriage_halls'] = $this->Home_model->get_result('marriage_halls',$condition);
			$data['matiromony_services'] = $this->Home_model->get_result('matrimonial_services',$condition);
		}
		
		$this->load->view('header',$data);
		$this->load->view('wedding/catering_services_view',$data);
		$this->load->view('footer');
	}

	public function covering_jewellery_shops_cities()
	{
		$data['covering_jewellery_shops_cities'] = $this->Home_model->get_covering_jewellery_shops_cities();
		$this->load->view('header');
		$this->load->view('wedding/covering_jewellery_shops_cities',$data);
		$this->load->view('footer');
	}

	public function covering_jewellery_shops($city=null)
	{
		if($city != '')
		{
			$condition = array('city_alias' => $city);
			$data['covering_jewellery_shops'] = $this->Home_model->get_result('covering_jwellery_shops',$condition);
		}
		$cities = $data['covering_jewellery_shops'];
		$data['city_name'] = $cities[0]['city_name'];
		$data['city_alias'] = $cities[0]['city_alias'];
		$this->load->view('header');
		$this->load->view('wedding/covering_jewellery_shops_list',$data);
		$this->load->view('footer');
	}

	public function covering_jewellery_shops_view($id=null,$city=null)
	{
		if($city != '' && $id != '')
		{
			$cjs_condition = array('city_alias' => $city,'cjs_id' => $id);
			$data['covering_jewellery_shops'] = $this->Home_model->get_result('covering_jwellery_shops',$cjs_condition,'single');
			$covering_jewellery_shops_condition = "city_alias = '".$city."' AND cjs_id != ".$id;
			$data['city_covering_jewellery_shops'] = $this->Home_model->get_result('covering_jwellery_shops',$covering_jewellery_shops_condition);
			$city_condition = "city_alias != '".$city."'";

			$condition = array('city_alias' => $city);
			$data['cities'] = $this->Home_model->get_covering_jewellery_shops_cities($city_condition);
			$data['beauty_parlours'] = $this->Home_model->get_result('beauty_parlors',$condition);
			$data['catering_services'] = $this->Home_model->get_result('catering_services',$condition);
			$data['marriage_decorators'] = $this->Home_model->get_result('marriage_decorators',$condition);
			$data['marriage_halls'] = $this->Home_model->get_result('marriage_halls',$condition);
			$data['matiromony_services'] = $this->Home_model->get_result('matrimonial_services',$condition);
			$data['city_alias'] = $city;
		}
		
		$this->load->view('header',$data);
		$this->load->view('wedding/covering_jewellery_shops_view',$data);
		$this->load->view('footer');
	}

	public function marriage_decorators_cities()
	{
		$data['marriage_decorators_cities'] = $this->Home_model->get_marriage_decorators_cities();
		$this->load->view('header');
		$this->load->view('wedding/marriage_decorators_cities',$data);
		$this->load->view('footer');
	}

	public function marriage_decorators($city=null)
	{
		if($city != '')
		{
			$condition = array('city_alias' => $city);
			$data['marriage_decorators'] = $this->Home_model->get_result('marriage_decorators',$condition);
		}
		$cities = $data['marriage_decorators'];
		$data['city_name'] = $cities[0]['city_name'];
		$data['city_alias'] = $cities[0]['city_alias'];
		$this->load->view('header');
		$this->load->view('wedding/marriage_decorators_list',$data);
		$this->load->view('footer');
	}

	public function marriage_decorators_view($id=null,$city=null)
	{
		if($city != '' && $id != '')
		{
			$mrg_condition = array('city_alias' => $city,'md_id' => $id);
			$data['marriage_decorators'] = $this->Home_model->get_result('marriage_decorators',$mrg_condition,'single');
			$marriage_decorators_condition = "city_alias = '".$city."' AND md_id != ".$id;
			$data['city_marriage_decorators'] = $this->Home_model->get_result('marriage_decorators',$marriage_decorators_condition);
			$city_condition = "city_alias != '".$city."'";
			$data['cities'] = $this->Home_model->get_marriage_decorators_cities($city_condition);

			$condition = array('city_alias' => $city);
			$data['beauty_parlours'] = $this->Home_model->get_result('beauty_parlors',$condition);
			$data['matiromony_services'] = $this->Home_model->get_result('matrimonial_services',$condition);
			$data['catering_services'] = $this->Home_model->get_result('catering_services',$condition);
			$data['covering_jewellery_shops'] = $this->Home_model->get_result('covering_jwellery_shops',$condition);
			$data['marriage_halls'] = $this->Home_model->get_result('marriage_halls',$condition);
		}
		
		$this->load->view('header',$data);
		$this->load->view('wedding/marriage_decorators_view',$data);
		$this->load->view('footer');
	}

	public function marriage_halls_cities()
	{
		$data['marriage_halls_cities'] = $this->Home_model->get_marriage_halls_cities();
		$this->load->view('header');
		$this->load->view('wedding/marriage_halls_cities',$data);
		$this->load->view('footer');
	}

	public function marriage_halls($city=null)
	{
		if($city != '')
		{
			$condition = array('city_alias' => $city);
			$data['marriage_halls'] = $this->Home_model->get_result('marriage_halls',$condition);
		}
		$cities = $data['marriage_halls'];
		$data['city_name'] = $cities[0]['city_name'];
		$data['city_alias'] = $cities[0]['city_alias'];
		$this->load->view('header');
		$this->load->view('wedding/marriage_halls_list',$data);
		$this->load->view('footer');
	}

	public function marriage_halls_view($id=null,$city=null)
	{
		if($city != '' && $id != '')
		{
			$mrg_condition = array('city_alias' => $city,'mh_id' => $id);
			$data['marriage_halls'] = $this->Home_model->get_result('marriage_halls',$mrg_condition,'single');
			$marriage_halls_condition = "city_alias = '".$city."' AND mh_id != ".$id;
			$data['city_marriage_halls'] = $this->Home_model->get_result('marriage_halls',$marriage_halls_condition);
			$city_condition = "city_alias != '".$city."'";
			$data['cities'] = $this->Home_model->get_marriage_halls_cities($city_condition);
			$condition = array('city_alias' => $city);
			$data['beauty_parlours'] = $this->Home_model->get_result('beauty_parlors',$condition);
			$data['marriage_decorators'] = $this->Home_model->get_result('marriage_decorators',$condition);
			$data['catering_services'] = $this->Home_model->get_result('catering_services',$condition);
			$data['covering_jewellery_shops'] = $this->Home_model->get_result('covering_jwellery_shops',$condition);
			$data['matiromony_services'] = $this->Home_model->get_result('matrimonial_services',$condition);
		}
		
		$this->load->view('header',$data);
		$this->load->view('wedding/marriage_halls_view',$data);
		$this->load->view('footer');
	}

	public function matiromony_services_cities()
	{
		$data['matiromony_services_cities'] = $this->Home_model->get_matiromony_services_cities();
		$this->load->view('header');
		$this->load->view('wedding/matrimony_services_cities',$data);
		$this->load->view('footer');
	}

	public function matiromony_services($city=null)
	{
		if($city != '')
		{
			$condition = array('city_alias' => $city);
			$data['matiromony_services'] = $this->Home_model->get_result('matrimonial_services',$condition);
		}
		$cities = $data['matiromony_services'];
		$data['city_name'] = $cities[0]['city_name'];
		$data['city_alias'] = $cities[0]['city_alias'];
		$this->load->view('header');
		$this->load->view('wedding/matrimony_services_list',$data);
		$this->load->view('footer');
	}

	public function matiromony_services_view($id=null,$city=null)
	{
		if($city != '' && $id != '')
		{
			$mat_condition = array('city_alias' => $city,'mat_id' => $id);
			$data['matiromony_services'] = $this->Home_model->get_result('matrimonial_services',$mat_condition,'single');
			$matiromony_services_condition = "city_alias = '".$city."' AND mat_id != ".$id;
			$data['city_matiromony_services'] = $this->Home_model->get_result('matrimonial_services',$matiromony_services_condition);
			$city_condition = "city_alias != '".$city."'";
			$data['cities'] = $this->Home_model->get_matiromony_services_cities($city_condition);

			$condition = array('city_alias' => $city);
			$data['beauty_parlours'] = $this->Home_model->get_result('beauty_parlors',$condition);
			$data['marriage_decorators'] = $this->Home_model->get_result('marriage_decorators',$condition);
			$data['catering_services'] = $this->Home_model->get_result('catering_services',$condition);
			$data['covering_jewellery_shops'] = $this->Home_model->get_result('covering_jwellery_shops',$condition);
			$data['marriage_halls'] = $this->Home_model->get_result('marriage_halls',$condition);

		}
		
		$this->load->view('header',$data);
		$this->load->view('wedding/matrimony_services_view',$data);
		$this->load->view('footer');
	}

	public function photography_cities()
	{
		$data['photography_cities'] = $this->Home_model->get_photography_cities();
		$this->load->view('header');
		$this->load->view('wedding/photography_cities',$data);
		$this->load->view('footer');
	}

	public function photography($city=null)
	{
		if($city != '')
		{
			$condition = array('city_alias' => $city);
			$data['photography'] = $this->Home_model->get_result('photographers',$condition);
			$data['news_list'] = $this->Home_model->get_result('news');
		}
		$cities = $data['photography'];
		$data['city_name'] = $cities[0]['city_name'];
		$data['city_alias'] = $cities[0]['city_alias'];
		$this->load->view('header');
		$this->load->view('wedding/photography_list',$data);
		$this->load->view('footer');
	}

	public function photography_view($id=null,$city=null)
	{
		if($city != '' && $id != '')
		{
			$condition = array('city_alias' => $city,'photograph_id' => $id);
			$data['photography'] = $this->Home_model->get_result('photographers',$condition,'single');
			$photography_condition = "city_alias = '".$city."' AND photograph_id != ".$id;
			$data['city_photography'] = $this->Home_model->get_result('photographers',$photography_condition);
			$city_condition = "city_alias != '".$city."'";
			$data['cities'] = $this->Home_model->get_photography_cities($city_condition);
			$photography = $data['photography'];
			$gal_condition = array('photographer_id' => $photography['photograph_id']);
			$data['photography_gallery'] = $this->Home_model->get_photography_gallery($gal_condition);
		}
		
		$this->load->view('header',$data);
		$this->load->view('wedding/photography_view',$data);
		$this->load->view('footer');
	}

	public function healthcare()
	{
		$data['news_list'] = $this->Home_model->get_result('news');
		$this->load->view('header');
		$this->load->view('healthcare/healthcare',$data);
		$this->load->view('footer');
	}

	public function medical_cities()
	{
		$data['medical_cities'] = $this->Home_model->get_medical_cities();
		$this->load->view('header');
		$this->load->view('healthcare/medical_cities',$data);
		$this->load->view('footer');
	}

	public function medicals($city=null)
	{
		if($city != '')
		{
			$condition = array('med_city_alias' => $city);
			$data['medicals'] = $this->Home_model->get_result('medicals',$condition);
		}
		$cities = $data['medicals'];
		$data['city_name'] = $cities[0]['med_city_name'];
		$data['city_alias'] = $cities[0]['med_city_alias'];
		$this->load->view('header');
		$this->load->view('healthcare/medical_list',$data);
		$this->load->view('footer');
	}

	public function medical_view($id=null,$city=null)
	{
		if($city != '' && $id != '')
		{
			$condition = array('med_city_alias' => $city,'medical_id' => $id);
			$data['medical'] = $this->Home_model->get_result('medicals',$condition,'single');
			$hosp_condition = "med_city_alias = '".$city."' AND medical_id != ".$id;
			$data['city_medicals'] = $this->Home_model->get_result('medicals',$hosp_condition);
			$city_condition = "med_city_alias != '".$city."'";
			$data['cities'] = $this->Home_model->get_medical_cities($city_condition);
			$hosp_city_condition = "hospital_city_alias = '".$city."'";
			$data['hospitals'] = $this->Home_model->get_result('hospitals',$hosp_city_condition);
			$lab_city_condition = "city_alias = '".$city."'";
			$data['lab_centres'] = $this->Home_model->get_result('lab_centres',$lab_city_condition);
			
		}
		
		$this->load->view('header',$data);
		$this->load->view('healthcare/medical_view',$data);
		$this->load->view('footer');
	}

	public function hospital_cities()
	{
		$data['hospital_cities'] = $this->Home_model->get_hospital_cities();
		$this->load->view('header');
		$this->load->view('healthcare/hospital_cities',$data);
		$this->load->view('footer');
	}

	public function hospitals($city=null)
	{
		if($city != '')
		{
			$condition = array('hospital_city_alias' => $city);
			$data['hospitals'] = $this->Home_model->get_result('hospitals',$condition);
			$data['news_list'] = $this->Home_model->get_result('news');
		}
		$cities = $data['hospitals'];
		$data['city_name'] = $cities[0]['hospital_city_name'];
		$data['city_alias'] = $cities[0]['hospital_city_alias'];
		$this->load->view('header');
		$this->load->view('healthcare/hospital_list',$data);
		$this->load->view('footer');
	}

	public function hospital_view($id=null,$city=null)
	{
		if($city != '' && $id != '')
		{
			$condition = array('hospital_city_alias' => $city,'hospital_id' => $id);
			$data['hospital'] = $this->Home_model->get_result('hospitals',$condition,'single');
			$hosp_condition = "hospital_city_alias = '".$city."' AND hospital_id != ".$id;
			$data['city_hospitals'] = $this->Home_model->get_result('hospitals',$hosp_condition);
			$city_condition = "hospital_city_alias != '".$city."'";
			$data['cities'] = $this->Home_model->get_hospital_cities($city_condition);
			$lab_city_condition = "city_alias = '".$city."'";
			$data['lab_centres'] = $this->Home_model->get_result('lab_centres',$lab_city_condition);
			$med_city_condition = "med_city_alias = '".$city."'";
			$data['medicals'] = $this->Home_model->get_result('medicals',$med_city_condition);
		}
		
		$this->load->view('header',$data);
		$this->load->view('healthcare/hospital_view',$data);
		$this->load->view('footer');
	}

	public function lab_centers_cities()
	{
		$data['lab_cities'] = $this->Home_model->get_lab_cities();
		$this->load->view('header');
		$this->load->view('healthcare/lab_cities',$data);
		$this->load->view('footer');
	}

	public function lab_centers($city=null)
	{
		if($city != '')
		{
			$condition = array('city_alias' => $city);
			$data['labs'] = $this->Home_model->get_result('lab_centres',$condition);
		}
		$cities = $data['labs'];
		$data['city_name'] = $cities[0]['city_name'];
		$data['city_alias'] = $cities[0]['city_alias'];
		$this->load->view('header');
		$this->load->view('healthcare/labs_list',$data);
		$this->load->view('footer');
	}

	public function lab_centers_view($id=null,$city=null)
	{
		if($city != '' && $id != '')
		{
			$condition = array('city_alias' => $city,'lab_id' => $id);
			$data['lab'] = $this->Home_model->get_result('lab_centres',$condition,'single');
			$hosp_condition = "city_alias = '".$city."' AND lab_id != ".$id;
			$data['city_labs'] = $this->Home_model->get_result('lab_centres',$hosp_condition);
			$city_condition = "city_alias != '".$city."'";
			$data['cities'] = $this->Home_model->get_lab_cities($city_condition);
			$hosp_city_condition = "hospital_city_alias = '".$city."'";
			$data['hospitals'] = $this->Home_model->get_result('hospitals',$hosp_city_condition);
			$med_city_condition = "med_city_alias = '".$city."'";
			$data['medicals'] = $this->Home_model->get_result('medicals',$med_city_condition);
		}
		
		$this->load->view('header',$data);
		$this->load->view('healthcare/lab_view',$data);
		$this->load->view('footer');
	}

	public function cabs_cities($city = null)
	{
		if($city != '')
		{
			$cond = array('cab_city_alias' => $city);
			$data['city'] = ucfirst($city);
			$data['city_alias'] = $city;
			$data['cabs_list'] = $this->Home_model->get_cabs($cond);
			$this->load->view('header');
			$this->load->view('transport/cabs_list',$data);
			$this->load->view('footer');
		}
		else
		{
			$data['cabs_cities'] = $this->Home_model->get_cabs_cities();
			$this->load->view('header');
			$this->load->view('transport/cabs_cities',$data);
			$this->load->view('footer');
		}
		
	}

	public function politics()
	{
		$data['news_list'] = $this->Home_model->get_result('news');
		$this->load->view('header');
		$this->load->view('politics/politics',$data);
		$this->load->view('footer');
	}

	public function mla_list()
	{
		$data['mla_list'] = $this->Home_model->get_result('politics_information');
		$this->load->view('header');
		$this->load->view('politics/mla_list',$data);
		$this->load->view('footer');
	}

	public function collectors_list()
	{
		$data['collectors_list'] = $this->Home_model->get_result('tn_collectors');
		$this->load->view('header');
		$this->load->view('politics/collectors_list',$data);
		$this->load->view('footer');
	}

	function finance()
	{
		$petrol_condition = array('date' => date('Y-m-d'),'region' => 'chennai');
		$petrol_rate = $this->Home_model->get_result('petrol_information',$petrol_condition,'single');
		$data['current_petrol_rate'] = $petrol_rate['today_price'];
		$diesel_rate = $this->Home_model->get_result('diesel_information',$petrol_condition,'single');
		$data['current_diesel_rate'] = $diesel_rate['today_price'];
		$nifty_condition = array('date' => date('Y-m-d'));
		$nifty_rate = $this->Home_model->get_result('nifty_information',$nifty_condition,'single');
		$data['current_nifty_rate'] = $nifty_rate['current'];
		$data['current_nifty_change'] = $nifty_rate['change'];
		$sensex_rate = $this->Home_model->get_result('sensex_information',$nifty_condition,'single');
		$data['current_sensex_rate'] = $sensex_rate['current'];
		$data['current_sensex_change'] = $sensex_rate['change'];
		$gold_condition = array('date' => date('Y-m-d'),'carat' => 24,'region' => 'chennai');
		$data['gold_data'] = $this->Home_model->get_result('gold_information',$gold_condition);
		$silver_condition = array('date' => date('Y-m-d'),'region' => 'chennai');
		$data['silver_data'] = $this->Home_model->get_result('silver_information',$silver_condition);


		$this->load->view('header');
		$this->load->view('finance/finance',$data);
		$this->load->view('footer');
	}

	function petrol_city_wise_rates($type = null)
	{
		if($type == 'petrol')
		{
			$cond = array('date' => date('Y-m-d'));
			$data['petrol_diesel_data'] = $this->Home_model->get_result('petrol_information',$cond);
			$data['type'] = 'Petrol';
		}
		else if($type == 'diesel')
		{
			$cond = array('date' => date('Y-m-d'));
			$data['petrol_diesel_data'] = $this->Home_model->get_result('diesel_information',$cond);
			$data['type'] = 'Diesel';
		}
		$this->load->view('header');
		$this->load->view('finance/petrol_diesel_city_list',$data);
		$this->load->view('footer');
	}

	function gold_silver_city_wise_rates($type = null)
	{
		if($type == 'gold')
		{
			$cond = array('date' => date('Y-m-d'));
			$data['gold_silver_data'] = $this->Home_model->get_result('gold_information',$cond);
			$data['type'] = 'Gold';
		}
		else if($type == 'silver')
		{
			$cond = array('date' => date('Y-m-d'));
			$data['gold_silver_data'] = $this->Home_model->get_result('silver_information',$cond);
			$data['type'] = 'Silver';
		}
		$this->load->view('header');
		$this->load->view('finance/gold_silver_city_list',$data);
		$this->load->view('footer');
	}

	function nifty_sensex($type = null)
	{
		if($type == 'nifty')
		{
			$cond = array('date' => date('Y-m-d'));
			$data['nifty_sensex_data'] = $this->Home_model->get_result('nifty_information',$cond);
			$data['type'] = 'NSE NIFTY';
		}
		else if($type == 'sensex')
		{
			$cond = array('date' => date('Y-m-d'));
			$data['nifty_sensex_data'] = $this->Home_model->get_result('sensex_information',$cond);
			$data['type'] = 'SENSEX';
		}
		$this->load->view('header');
		$this->load->view('finance/nifty_sensex_view',$data);
		$this->load->view('footer');
	}

	function storeNotes()
	{
		$category = $this->input->post('category');
		$category_id = $this->input->post('category_id');
		// $mobile_no = $this->input->post('mobile_no');
		
		if($this->session->userdata($category) !== '')
		{
			if(strpos($this->session->userdata($category), $category_id) === false)
            {
            	$category_id = $this->session->userdata($category).','.$category_id;
				$this->session->set_userdata([$category => $category_id]);
            }
		}
		else
		{
			if(strpos($this->session->userdata($category), $category_id) === false)
            {
				$category_id = $category_id;
				$this->session->set_userdata([$category => $category_id]);
				
			}
		}

		
	}

	function preview_download()
	{
		  $hospitals = ltrim($this->session->userdata('hospitals'), ','); 
	      $medicals = ltrim($this->session->userdata('medicals'), ','); 
	      $labs = ltrim($this->session->userdata('labs'), ','); 
	      $building_suppliers = ltrim($this->session->userdata('building_suppliers'), ','); 
	      $electricians = ltrim($this->session->userdata('electricians'), ','); 
	      $painters = ltrim($this->session->userdata('painters'), ','); 
	      $plumbers = ltrim($this->session->userdata('plumbers'), ','); 
	      $beauty_parlours = ltrim($this->session->userdata('beauty_parlours'), ','); 
	      $cabs = ltrim($this->session->userdata('cabs'), ','); 
	      $catering_services = ltrim($this->session->userdata('catering_services'), ','); 
	      $covering_jewellery_shops = ltrim($this->session->userdata('covering_jewellery_shops'), ','); 
	      $marriage_decorators = ltrim($this->session->userdata('marriage_decorators'), ','); 
	      $marriage_halls = ltrim($this->session->userdata('marriage_halls'), ','); 
	      $matiromony_services = ltrim($this->session->userdata('matiromony_services'), ','); 
	      $photography = ltrim($this->session->userdata('photography'), ','); 

	      if($hospitals != '')
	      {
	    	  $hosp_cond = "hospital_id IN (".$hospitals.")";
	      	  $hospital_notes = $this->Home_model->get_result('hospitals',$hosp_cond);  
	      	  $data['hospitals'] =	$hospital_notes;
	      }

	      if($medicals != '')
	      {
	    	  $med_cond = "medical_id IN (".$medicals.")";
	      	  $medicals_notes = $this->Home_model->get_result('medicals',$med_cond);  
	      	  $data['medicals'] =	$medicals_notes;	
	      }

	      if($labs != '')
	      {
	    	  $lab_cond = "lab_id IN (".$labs.")";
	      	  $labs_notes = $this->Home_model->get_result('lab_centres',$lab_cond);  
	      	  $data['labs'] = $labs_notes;	
	      }

	      if($building_suppliers != '')
	      {
	    	  $build_cond = "build_sup_id IN (".$building_suppliers.")";
	      	  $building_suppliers_notes = $this->Home_model->get_result('building_material_suppliers',$build_cond);
	      	  $data['building_suppliers'] =  $building_suppliers_notes;
	      }

	      if($electricians != '')
	      {
	    	  $elect_cond = "electrician_id IN (".$electricians.")";
	      	  $electricians_notes = $this->Home_model->get_result('electricians',$elect_cond);  
	      	  $data['electricians'] = $electricians_notes;
	      }

	      if($painters != '')
	      {
	    	  $paint_cond = "painter_id IN (".$painters.")";
	      	  $painters_notes = $this->Home_model->get_result('painters',$paint_cond); 
	      	  $data['painters'] =  $painters_notes;	
	      }
	    
	      if($plumbers != '')
	      {
	    	  $plumb_cond = "plumber_id IN (".$plumbers.")";
	      	  $plumbers_notes = $this->Home_model->get_result('plumbers',$plumb_cond); 
	      	  $data['plumbers'] =  $plumbers_notes;
	      }

	      if($beauty_parlours != '')
	      {
	    	  $beauty_cond = "bp_id IN (".$beauty_parlours.")";
	      	  $beauty_parlours_notes = $this->Home_model->get_result('beauty_parlors',$beauty_cond);  
	      	  $data['beauty_parlors'] = $beauty_parlours_notes;
	      }

	      if($cabs != '')
	      {
	    	  $cabs_cond = "cab_id IN (".$cabs.")";
	      	  $cabs_notes = $this->Home_model->get_result('cabs',$cabs_cond);  	
	      	  $data['cabs'] = $cabs_notes;
	      }

	      if($catering_services != '')
	      {
	    	  $catering_services_cond = "cs_id IN (".$catering_services.")";
	      	  $catering_services_notes = $this->Home_model->get_result('catering_services',$catering_services_cond); 
	      	  $data['catering_services'] = $catering_services_notes; 	
	      }

	      if($covering_jewellery_shops != '')
	      {
	    	  $covering_jewellery_shops_cond = "cjs_id IN (".$covering_jewellery_shops.")";
	      	  $covering_jewellery_shops_notes = $this->Home_model->get_result('covering_jwellery_shops',$covering_jewellery_shops_cond);  	
	      	  $data['covering_jewellery_shops'] = $covering_jewellery_shops_notes; 	
	      }

	      if($marriage_decorators != '')
	      {
	    	  $marriage_decorators_cond = "md_id IN (".$marriage_decorators.")";
	      	  $marriage_decorators_notes = $this->Home_model->get_result('marriage_decorators',$marriage_decorators_cond);
	      	  $data['marriage_decorators'] = $marriage_decorators_notes;   	
	      }

	      if($marriage_halls != '')
	      {
	    	  $marriage_halls_cond = "mh_id IN (".$marriage_halls.")";
	      	  $marriage_halls_notes = $this->Home_model->get_result('marriage_halls',$marriage_halls_cond);  
	      	  $data['marriage_halls'] = $marriage_halls_notes;   		
	      }

	      if($matiromony_services != '')
	      {
	    	  $matiromony_services_cond = "mat_id IN (".$matiromony_services.")";
	      	  $matiromony_services_notes = $this->Home_model->get_result('matrimonial_services',$matiromony_services_cond);
	      	  $data['matiromony_services'] = $matiromony_services_notes;   	
	      }

	      if($photography != '')
	      {
	    	  $photography_cond = "photograph_id IN (".$photography.")";
	      	  $photography_notes = $this->Home_model->get_result('photographers',$photography_cond);  
	      	  $data['photography'] = $photography_notes;  	
	      }
	    
	     	$this->load->view('header');
			$this->load->view('home/preview_download',$data);
			$this->load->view('footer');

	}




	/* Crone Starts */



	function gold_rate_today()
	{
		$cities = array('madurai','coimbatore','chennai');

		for($a = 0; $a < count($cities); $a++)
		{
			$html = file_get_contents('https://www.goodreturns.in/gold-rates/'.$cities[$a].'.html#Today+24+Carat+Gold+Rate+Per+Gram+in+'.ucfirst($cities[$a]).'+%28INR%29');
			$doc = DOMDocument::loadHTML($html);


			$xpath = new DOMXPath($doc);
			$query = "//div[@class='gold_silver_table right-align-content']/table/tr";
			$entries = $xpath->query($query);
			$i = 1;
			foreach ($entries as $entry) {
				
				if($i != 1 && $i != 6)
				{

						$value = explode('gram',$entry->nodeValue);
						$gram = $value[0];
						$val = array_filter(explode('₹',$value[1]));
						
						if($i < 6)
						{
							$carat = 22;
						}
						else
						{
							$carat = 24;
						}
						
						$date = date('Y-m-d');

						$gold_data = ['date' => $date,'gram	' => $gram,'carat' => $carat,'today_rate' => trim($val[1]),'yesterday_rate' => trim($val[2]),'region' => $cities[$a]];

						$cond = array('date' => $date,'gram	' => $gram,'carat' => $carat,'region' => $cities[$a]);
						$is_exists = $this->Home_model->get_result('gold_information',$cond,'single'); 
						if(count($is_exists) > 0)
						{
							$update_cond = array('gold_info_id' => $is_exists['gold_info_id']);
							$gold_info = $this->Home_model->update_record('gold_information',$gold_data,$update_cond);
						}
						else
						{
							$gold_info = $this->Home_model->insert_record('gold_information',$gold_data);	
						}
						
				}
				$i++;	

			}
		}
	}

	function silver_rate_today()
	{
		$cities = array('madurai','coimbatore','chennai');

		for($a = 0; $a < count($cities); $a++)
		{
			$html = file_get_contents('https://www.goodreturns.in/silver-rates/'.$cities[$a].'.html');
			$doc = DOMDocument::loadHTML($html);


			$xpath = new DOMXPath($doc);
			$query = "//div[@class='gold_silver_table right-align-content']/table/tr";
			$entries = $xpath->query($query);
			$i = 1;
			foreach ($entries as $entry) {
				
				if($i != 1 && $i != 6)
				{

						$value = explode('gram',$entry->nodeValue);
						$gram = $value[0];
						$val = array_filter(explode('₹',$value[1]));
						
						$date = date('Y-m-d');
						$silver_data = ['date' => $date,'gram	' => $gram,'today_rate' => trim($val[1]),'yesterday_rate' => trim($val[2]),'region' => $cities[$a]];

						$cond = array('date' => $date,'gram	' => $gram,'region' => $cities[$a]);
						$is_exists = $this->Home_model->get_result('silver_information',$cond,'single'); 
						if(count($is_exists) > 0)
						{
							$update_cond = array('silver_info_id' => $is_exists['silver_info_id']);
							$gold_info = $this->Home_model->update_record('silver_information',$silver_data,$update_cond);
						}
						else
						{
							$gold_info = $this->Home_model->insert_record('silver_information',$silver_data);	
						}
						
				}
				$i++;	

			}
		}
	}

	function petrol_rate_today()
	{
		$html = file_get_contents('https://www.goodreturns.in/petrol-price-in-tamil-nadu-s30.html');
		$doc = DOMDocument::loadHTML($html);


		$xpath = new DOMXPath($doc);
		$query = "//div[@class='gold_silver_table']/table/tr";
		$entries = $xpath->query($query);
		$i = 1;
		foreach ($entries as $entry) {
			
			if($i != 1 && $i != 6)
			{
					$val = array_filter(explode('₹',$entry->nodeValue));
					$gold_data = $val[0].','.$val[1].','.$val[2].' id: '.$i;
					
					$date = date('Y-m-d');

					$gold_data = ['date' => $date,'today_price' => trim($val[1]),'yesterday_price' => trim($val[2]),'region' => trim($val[0])];

					$cond = array('date' => $date,'region' => $val[0]);
					$is_exists = $this->Home_model->get_result('petrol_information',$cond,'single'); 
					if(count($is_exists) > 0)
					{
						$update_cond = array('petrol_info_id' => $is_exists['petrol_info_id']);
						$gold_info = $this->Home_model->update_record('petrol_information',$gold_data,$update_cond);
					}
					else
					{
						$gold_info = $this->Home_model->insert_record('petrol_information',$gold_data);	
					}
					
			}
			$i++;	

		}
	}

	function diesel_rate_today()
	{
		$html = file_get_contents('https://www.goodreturns.in/diesel-price-in-tamil-nadu-s30.html');
		$doc = DOMDocument::loadHTML($html);


		$xpath = new DOMXPath($doc);
		$query = "//div[@class='gold_silver_table']/table/tr";
		$entries = $xpath->query($query);
		$i = 1;
		foreach ($entries as $entry) {
			
			if($i != 1 && $i != 6)
			{
					$val = array_filter(explode('₹',$entry->nodeValue));
					$gold_data = $val[0].','.$val[1].','.$val[2].' id: '.$i;
					
					$date = date('Y-m-d');

					$gold_data = ['date' => $date,'today_price' => trim($val[1]),'yesterday_price' => trim($val[2]),'region' => trim($val[0])];

					$cond = array('date' => $date,'region' => $val[0]);
					$is_exists = $this->Home_model->get_result('diesel_information',$cond,'single'); 
					if(count($is_exists) > 0)
					{
						$update_cond = array('diesel_info_id' => $is_exists['diesel_info_id']);
						$gold_info = $this->Home_model->update_record('diesel_information',$gold_data,$update_cond);
					}
					else
					{
						$gold_info = $this->Home_model->insert_record('diesel_information',$gold_data);	
					}
					
			}
			$i++;	

		}
	}

	function sensex_today()
	{
		$html = file_get_contents('https://www.goodreturns.in/bse/');
		$doc = DOMDocument::loadHTML($html);


		$xpath = new DOMXPath($doc);

		$query = "//tr/td";
		$entries = $xpath->query($query);
		$i = 1;
		$sensex_array = array();
		foreach ($entries as $entry) {
			if($entry->nodeValue != '' && $i != 1)
			{
				if($i % 2 != 0)
				{
					array_push($sensex_array, trim($entry->nodeValue));
				}
			}
			$i++;
		}

		$date = date('Y-m-d');
		$sensex_data = ['date' => $date,'open' => $sensex_array[0],'high' => $sensex_array[1],'low' => $sensex_array[2],'current' => $sensex_array[3],'change' => $sensex_array[4],'prev_day_close' => $sensex_array[5]];
		$cond = array('date' => $date,'current' => $sensex_array[3]);
		$is_exists = $this->Home_model->get_result('sensex_information',$cond,'single'); 
		if(count($is_exists) > 0)
		{
			$update_cond = array('sensex_id' => $is_exists['sensex_id']);
			$sensex_info = $this->Home_model->update_record('sensex_information',$sensex_data,$update_cond);
		}
		else
		{
			$sensex_info = $this->Home_model->insert_record('sensex_information',$sensex_data);	
		}	
	}

	function nifty_today()
	{
		$html = file_get_contents('https://www.goodreturns.in/nse/');
		$doc = DOMDocument::loadHTML($html);


		$xpath = new DOMXPath($doc);

		$query = "//tr/td";
		$entries = $xpath->query($query);
		$i = 1;
		$nifty_array = array();
		foreach ($entries as $entry) {
			if($entry->nodeValue != '' && $i != 1)
			{
				if($i % 2 != 0)
				{
					array_push($nifty_array, trim($entry->nodeValue));
				}
			}
			$i++;
		}

		$date = date('Y-m-d');
		$nifty_data = ['date' => $date,'open' => $nifty_array[0],'high' => $nifty_array[1],'low' => $nifty_array[2],'current' => $nifty_array[3],'change' => $nifty_array[4],'prev_day_close' => $nifty_array[5]];
		$cond = array('date' => $date,'current' => $nifty_array[3]);
		$is_exists = $this->Home_model->get_result('nifty_information',$cond,'single'); 
		if(count($is_exists) > 0)
		{
			$update_cond = array('nifty_id' => $is_exists['nifty_id']);
			$nifty_info = $this->Home_model->update_record('nifty_information',$nifty_data,$update_cond);
		}
		else
		{
			$nifty_info = $this->Home_model->insert_record('nifty_information',$nifty_data);	
		}	
	}

	// function import()
	// {
	// 	// $city_population = "https://en.wikipedia.org/wiki/List_of_cities_in_Tamil_Nadu_by_population";

	// 	// $petrol_url = "https://economictimes.indiatimes.com/wealth/fuel-price/petrol";
	// 	// $diesel_url = "https://economictimes.indiatimes.com/wealth/fuel-price/diesel";
	// 	// $gold_url = "https://www.bankbazaar.com/gold-rate-india.html";
	// 	// $url = 'http://a2v.in/0-Verified-Customer/Marriage-Halls/tn.html';
	// 	// $content = file_get_contents($url);
	// 	// print_r($content);
	// 	ini_set('max_execution_time', '6000');
	// 	$row = 1;
	// 	$city_array = array();
	// 	// print_r($handle = fopen("./uploads/taxi_1.csv", "r"));
	// 	if (($handle = fopen("./uploads/cities.csv", "r")) !== FALSE) {
	// 	  while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
	// 	    $num = count($data);
	// 	   // echo "<p> $num fields in line $row: <br /></p>\n";
	// 	    $row++;
	// 	    // for ($c=1; $c < $num; $c++) {
	// 	    	$res = explode('/', $data[0]);
	// 	    	$alias = $res[6];
	// 	    	// echo $alias;
	// 	    	array_push($city_array, $alias);

	// 	  //   	$html = file_get_contents('https://www.healthfrog.in/chemists/medical-store/tamil-nadu/'.$alias);
	// 			// $doc = DOMDocument::loadHTML($html);
	// 			// $xpath = new DOMXPath($doc);
	// 			// $query = "//div[@id='setrecord']";
	// 			// $entries = $xpath->query($query);
	// 			// // print_r($entries);
	// 			// foreach ($entries as $entry) {
	// 			// 	// print_r($entry->nodeValue);
	// 			// 	$res = explode(',India', $entry->nodeValue);
	// 			// 	print_r($res);
	// 			// 	echo '<br><br>';

	// 			// }

	// 	  //   	$name = $data[0];
	// 	  //   	$city = $data[2];
	// 	  //   	$city_alias = trim(strtolower(str_replace(" ","-",$city)));;
	// 	  //   	// echo $city.' - ';
	// 	  //   	$html = file_get_contents($data[1]);
	// 			// $dom = new DOMDocument;
	// 			// @$dom->loadHTML($html);
	// 			// $links = $dom->getElementsByTagName('dd');
	// 			// $hospital_address = '';
	// 			// foreach ($links as $link){
	// 			//     $hospital_address .= $link->nodeValue.'<br>';
	// 			// }

	// 			// $hospital_data = ['hospital' => $name,'hospital_city_name' => $city,'hospital_city_alias' => $city_alias,'hospital_address' => $hospital_address];
	// 			// $hospital = $this->Home_model->insert_record('hospitals',$hospital_data);
	// 			// echo $hospital_address;
	// 	   //  	if( strpos( $data[$c], ';' ) !== false) {
	// 	   //  		// $d = explode(';',$data[$c]);
	// 	   //  		$res = str_replace(";"," ",trim($data[$c]));
	// 	   //  		$result = explode('-',$res);

	// 	   //  		if($result[3] != '')
	// 	   //  		{
	// 	   //  			$elect_city_name = trim($result[0]);
	// 		  //   		$elect_city_alias = trim(strtolower(str_replace(" ","-",$elect_city_name)));
	// 		  //   		$electrician = trim($result[2]);
	// 		  //   		$elect_address = trim($result[1]);
	// 		  //   		$elect_mobile_no = trim($result[3]);
	// 	   //  		}
	// 	   //  		else
	// 	   //  		{
	// 	   //  			$elect_city_name = trim($result[0]);
	// 		  //   		$elect_city_alias = trim(strtolower(str_replace(" ","-",$elect_city_name)));
	// 		  //   		$electrician = trim($result[1]);
	// 		  //   		$elect_address = '';
	// 		  //   		$elect_mobile_no = trim($result[2]);
	// 	   //  		}
		    		

	// 	   //  		$elect_data = ['plumber' => $electrician,'plumb_city_name' => $elect_city_name,'plumb_city_alias' => $elect_city_alias,'plumb_address' => $elect_address,'plumb_mobile_no' => $elect_mobile_no];
	// 				// $electrician = $this->Home_model->insert_record('plumbers',$elect_data);
	// 	   //  	}
	// 	   //  	else
	// 	   //  	{
	// 	   //  		$res = $data[$c];
	// 	   //  		$result = explode('-',$res);
	// 	   //  		if($result[3] != '')
	// 	   //  		{
	// 	   //  			$elect_city_name = trim($result[0]);
	// 		  //   		$elect_city_alias = trim(strtolower(str_replace(" ","-",$elect_city_name)));
	// 		  //   		$electrician = trim($result[2]);
	// 		  //   		$elect_address = trim($result[1]);
	// 		  //   		$elect_mobile_no = trim($result[3]);
	// 	   //  		}
	// 	   //  		else
	// 	   //  		{
	// 	   //  			$elect_city_name = trim($result[0]);
	// 		  //   		$elect_city_alias = trim(strtolower(str_replace(" ","-",$elect_city_name)));
	// 		  //   		$electrician = trim($result[1]);
	// 		  //   		$elect_address = '';
	// 		  //   		$elect_mobile_no = trim($result[2]);
	// 	   //  		}

	// 	   //  		$elect_data = ['plumber' => $electrician,'plumb_city_name' => $elect_city_name,'plumb_city_alias' => $elect_city_alias,'plumb_address' => $elect_address,'plumb_mobile_no' => $elect_mobile_no];
	// 				// $electrician = $this->Home_model->insert_record('plumbers',$elect_data);
	// 	   //  	}
		        
	// 	    // }
	// 	  }
	// 	  fclose($handle);
	// 	};

	// 	// print_r($city_array);
	// 	for($j=0 ; $j < count($city_array); $j++)
	// 	{
	// 		$html = file_get_contents('https://www.healthfrog.in/chemists/medical-store/tamil-nadu/'.$city_array[$j]);
	// 			$doc = DOMDocument::loadHTML($html);
	// 			$xpath = new DOMXPath($doc);
	// 			$query = "//div[@id='setrecord']";
	// 			$entries = $xpath->query($query);
	// 			// print_r($entries);
	// 			foreach ($entries as $entry) {
	// 				// print_r($entry->nodeValue);
	// 				$res = explode(',India', $entry->nodeValue);
	// 				for($k=0; $k < count($res); $k++)
	// 				{
	// 					$med_data = ['med_city_name' => ucfirst($city_array[$j]),'med_city_alias' => $city_array[$j],'medical_desc' => $res[$k]];
	// 					$med = $this->Home_model->insert_record('medicals',$med_data);
	// 				}

	// 			}
	// 	}
				



	// 	// $json = json_decode($content, true);

	// 	// foreach($json['data']['weather'] as $item) {
	// 	//     print $item['date'];
	// 	//     print ' - ';
	// 	//     print $item['weatherDesc'][0]['value'];
	// 	//     print ' - ';
	// 	//     print '<img src="' . $item['weatherIconUrl'][0]['value'] . '" border="0" alt="" />';
	// 	//     print '<br>';
	// 	// }
		
	// }

	// function hospitals_data()
	// {
	// 	// $ch = curl_init();
	//   // curl_setopt($ch, CURLOPT_URL,'https://www.medicineindia.org/hospitals-details/4050/a-a-hospital');
	//   // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	//   // // curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post));
	//   // $response = curl_exec($ch);
	//   // // $result = json_decode($response);
	//   // $doc = DOMDocument::loadHTML($response);
	//   // $xpath = new DOMXPath($doc);
	//   // $query = "//section[@id='main']";
	//   // $entries = $xpath->query($query);

	//   // print_r($entries);
	//   // curl_close($ch); // Close the connection
	//   // $new=   $result->status;
	// 	// $url = 'http://a2v.in/0-Verified-Customer/Marriage-Halls/tn.html';
	// 	// $content = file_get_contents($url);
	// 	// print_r($content);
	// 	// $json = json_decode($content, true);


	// 	// $html = file_get_contents('https://www.tn.gov.in/collectors');
	// 	// $doc = DOMDocument::loadHTML($html);
	// 	// $xpath = new DOMXPath($doc);
	// 	// $query = "//div[@class='dist_connent']";
	// 	// $entries = $xpath->query($query);
	// 	// // print_r($entries);
	// 	// $i = 1;
	// 	// foreach ($entries as $entry) {
	// 	// 	// print_r($entry->nodeValue);
	// 	// 	// $res = explode('IAS',$entry->nodeValue);
	// 	// 	$name = str_replace('[at]','@',$entry->nodeValue);
	// 	// 	   $names = str_replace('[dot]','.',$name);
	// 	// 	   $info = str_replace(' ;','',$names);
	// 	// 	   print_r($info);

	// 	// 	$cond = array('collector_id' => $i);
	// 	// 	$collector_data = array('information' => trim($info));
	// 	// 	$collectors = $this->Home_model->update_record('tn_collectors',$collector_data,$cond);
	// 	// 	echo $this->db->last_query();
	// 	// 	echo ';<br>';
	// 	// 	$i++;
	// 	//   // echo "Found: " . $entry->nodeValue->getAttribute("ul");
	// 	// }

		
	// }

	function news_todayt()
	{



		// INDIAN EXPRESS //

		$date = date("Y-m-d");

		$html = file_get_contents('https://www.newindianexpress.com/topic/Tamil_Nadu?per_page=1');
		$doc = DOMDocument::loadHTML($html);
		$xpath = new DOMXPath($doc);
		$news_title_array = array();
		$news_desc_array = array();
		

		$query = "//div[@class='search-row_type']/h4/a";
		$entries = $xpath->query($query);
		foreach ($entries as $entry) {
			$news_title = $entry->nodeValue;
			array_push($news_title_array, $news_title);
		}

		$query1 = "//div[@class='search-row_type']/p";
		$entries1 = $xpath->query($query1);
		foreach ($entries1 as $entry1) {
			$news_desc = $entry1->nodeValue;
			array_push($news_desc_array, $news_desc);
		}
		for($x=0; $x < count($news_title_array); $x++)
		{

			$news_data = ['news_title' => trim($news_title_array[$x]),'news_desc' => trim($news_desc_array[$x]), 'created' => $date];
			$news = $this->Home_model->insert_record('news',$news_data);
		}


		// INDIAN EXPRESS  //


		// NDTV //

		$html = file_get_contents('https://www.ndtv.com/tamil-nadu-news/page-1');
		$html = file_get_contents('https://www.ndtv.com/latest');
		$doc = DOMDocument::loadHTML($html);
		$xpath = new DOMXPath($doc);
		$query = "//div[@class='new_storylising_contentwrap']";
		$entries = $xpath->query($query);
		foreach ($entries as $entry) {
			$news_res = explode('|',$entry->nodeValue);
			$news_title = $news_res[0];
			$news_result = explode('2020, ',$news_res[1]);
			$news_desc = $news_result[1];
			
			$news_data = ['news_title' => trim($news_title),'news_desc' => trim($news_desc), 'created' => $date];
			$news = $this->Home_model->insert_record('news',$news_data);
		}

		// NDTV  //


		// Load the HTML page
		$html = file_get_contents('https://www.news18.com/newstopics/tamil-nadu.html');
		$doc = DOMDocument::loadHTML($html);
		$xpath = new DOMXPath($doc);
		$query = "//li[@style='float:none;']/h2/a";
		$entries = $xpath->query($query);
		// print_r($entries);

		$news_title_array = array();
		$news_desc_array = array();
		
		foreach ($entries as $entry) {
			// print_r($entry->nodeValue);
			$news_title = $entry->nodeValue;
			array_push($news_title_array, $news_title);
		}

		$query1 = "//li[@style='float:none;']/p";
		$entries1 = $xpath->query($query1);

		foreach ($entries1 as $entry1) {
			print_r($entry1->nodeValue);
			$news_desc = $entry1->nodeValue;
			array_push($news_desc_array, $news_desc);
			
		}

		for($x=0; $x < count($news_title_array); $x++)
		{
			$news_data = ['news_title' => trim($news_title_array[$x]),'news_desc' => trim($news_desc_array[$x]), 'created' => $date];
			$news = $this->Home_model->insert_record('news',$news_data);
		}

	}

	// function photographers_list()
	// {

	// 	ini_set('max_execution_time', '10000');
	// 	$city_array = $this->Home_model->get_result('cities');
	// 	for($x=0 ; $x < count($city_array); $x++)
	// 	{
	// 		for($y=1; $y <= 5; $y++)
	// 		{
	// 			$html = file_get_contents('https://photographers.canvera.com/'.$city_array[$x]['city_alias'].'#residing/page-'.$y);
	// 			$doc = DOMDocument::loadHTML($html);
	// 			$xpath = new DOMXPath($doc);
	// 			$query = "//button[@class='btn btn-primary']";
	// 			$entries = $xpath->query($query);
	// 			// print_r($entries);
	// 			$i = 1;
	// 			foreach ($entries as $entry) 
	// 			{
	// 				$photographor = $entry->getAttribute("data-company");
	// 				$referer = explode('/',$entry->getAttribute("data-referrer"));
	// 				$city = $referer[1];
	// 				$alias = $referer[2];
	// 				$ref = $entry->getAttribute("data-id");

	// 				$html1 = file_get_contents('https://photographers.canvera.com'.$entry->getAttribute("data-referrer").'#profile-info');
	// 				$doc1 = DOMDocument::loadHTML($html1);
	// 				$xpath1 = new DOMXPath($doc1);
	// 				$query1 = "//a[@class='category-image']";
	// 				$entries1 = $xpath1->query($query1);

	// 				$query2 = "//p[@itemprop='address']";
	// 				$entries2 = $xpath1->query($query2);

	// 				$query3 = "//div[@class='price-value']";
	// 				$entries3 = $xpath1->query($query3);

	// 				$query4 = "//p[@itemprop='description']";
	// 				$entries4 = $xpath1->query($query4);

	// 				$query5 = "//li[@class='ratings']";
	// 				$entries5 = $xpath1->query($query5);

	// 				// print_r($entries2);
	// 				foreach ($entries2 as $entry2) {
	// 					$address = $entry2->nodeValue;
	// 				}

	// 				foreach ($entries3 as $entry3) {
	// 					$price = str_replace(',','',$entry3->textContent);
	// 				}

	// 				foreach ($entries4 as $entry4) {
	// 					$about = $entry4->nodeValue;
	// 				}

	// 				foreach ($entries5 as $entry5) {
	// 					$rating = $entry5->nodeValue;
	// 				}

	// 				// foreach ($entries1 as $entry1) {
	// 				// 	for($j=1; $j < 11; $j++)
	// 				// 	{
	// 				// 		$gallery = $entry1->getAttribute("data-original");
	// 				// 	}
	// 				// }


	// 				$photo_data = array('photographer_name' => trim($photographor),'address' => trim($address),'city' => trim($city),'photographer_alias' => trim($alias),'rating' => trim($rating),'about' => trim($about),'price' => trim($price));
	// 				// print_r($photo_data);
	// 				if($photographor != '')
	// 				{
	// 					$photographers_id = $this->Home_model->insert_record('photographers',$photo_data);
						
	// 					foreach ($entries1 as $entry1) {
							
	// 							$gallery_image = $entry1->getAttribute("data-original");
	// 							$gal_data = array('photographer_id' => $photographers_id,'image_url' => $gallery_image);
	// 							$gallery_id = $this->Home_model->insert_record('photo_gallery',$gal_data);
	// 					}
	// 				}
					
	// 				$i++;
	// 			}
	// 		  // echo "Found: " . $entry->nodeValue->getAttribute("ul");
	// 		}
	// 	}

	// }

	// function test_post()
	// {

	// 	ini_set('max_execution_time', '6000');
	// 	$row = 1;
	// 	$city_array = array();
	// 	// print_r($handle = fopen("./uploads/taxi_1.csv", "r"));
	// 	if (($handle = fopen("./uploads/cities.csv", "r")) !== FALSE) {
	// 	  while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
	// 	    $num = count($data);
	// 	   // echo "<p> $num fields in line $row: <br /></p>\n";
	// 	    $row++;
	// 	    // for ($c=1; $c < $num; $c++) {
	// 	    	$res = explode('/', $data[0]);
	// 	    	$alias = $res[6];
	// 	    	// echo $alias;
	// 	    	array_push($city_array, $alias);

	// 	  }
	// 	}


	// 	$count = 0;
	// 	$medical_names = array();
	// 	$medical_description = array();
	// 	$city_alias_values = array();
	// 	$city_name_values = array();

	// 	$ch = curl_init();
	// 	for($j=0 ; $j < count($city_array); $j++)
	// 	{
	// 		for($x=0; $x < 15; $x++)
	// 		{
	// 			curl_setopt($ch, CURLOPT_URL,"https://www.healthfrog.in/importlisting.html");
	// 			curl_setopt($ch, CURLOPT_POST, 1);
	// 			curl_setopt($ch, CURLOPT_POSTFIELDS,
	// 			            "page=".$x."&mcatid=chemists&keyword=medical-store&state=tamil-nadu&city=".$city_array[$j]);
	// 			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	// 			$server_output = curl_exec($ch);
	// 			if($server_output !== '')
	// 			{
	// 				$dom = new DOMDocument;
	// 				@$dom->loadHTML($server_output);
	// 				$links = $dom->getElementsByTagName('h3');
	// 				$desc = $dom->getElementsByTagName('p');

	// 				foreach ($links as $link){
	// 					echo $count;
	// 					echo '<br>';
	// 					print_r($city_array[$j]);
	// 					echo '<br><br>';
	// 					$count++;
	// 					$medical_name =  $link->nodeValue;
	// 					$city_name_val = str_replace("-"," ",$city_array[$j]);
	// 					$city_name = ucfirst($city_name_val);
	// 					array_push($medical_names, $medical_name);
	// 					array_push($city_alias_values, $city_array[$j]);
	// 					array_push($city_name_values, $city_name);
	// 				}

	// 				foreach ($desc as $des){
	// 					$medical_desc =  $des->nodeValue;
	// 					array_push($medical_description, $medical_desc);
	// 				}


	// 			}
				
	// 		}
			
			
	// 	}

	// 	// for($y=0; $y < count($medical_names); $y++)
	// 	// {
	// 	// 	$medical_data = ['med_city_name' => $city_name_values[$y],'med_city_alias' => $city_alias_values[$y],'medical_name' => $medical_names[$y],'medical_desc' => $medical_description[$y]];
	// 	// 	$medicals = $this->Home_model->insert_record('medicals',$medical_data);
	// 	// }
		
	// 	curl_close ($ch);

	// 	// Further processing ...
	// 	// if ($server_output == "OK") { ... } else { ... }
	// }

	// function lab_test()
	// {
	// 	ini_set('max_execution_time', '20000');
	// 	// $row = 1;
	// 	// $city_array = array();
	// 	// print_r($handle = fopen("./uploads/taxi_1.csv", "r"));
	// 	// if (($handle = fopen("./uploads/all_city_labs.csv", "r")) !== FALSE) {
	// 	//   while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
	// 	//     $num = count($data);
	// 	//    // echo "<p> $num fields in line $row: <br /></p>\n";
	// 	//     $row++;
	// 	//     // for ($c=1; $c < $num; $c++) {
		    
	// 	//     $pincode = substr($data[1], -7);
	//  //    	$res = explode('/', $data[3]);
	//  //    	$city_alias = $res[5];
	//  //    	$city_name = ucfirst($city_alias);
	//  //    	$lab_name = $data[0];
	//  //    	$lab_alias = str_replace('.html','',$res[6]);
	//  //    	$lab_address = $data[1];

	//  //    	$lab_data = array('lab_name' => $lab_name,'lab_alias' => $lab_alias, 'lab_address' => $lab_address, 'city_alias' => $city_alias,'city_name' => $city_name,'lab_pincode' => $pincode);
	//  //    	print_r($lab_data);
	//  //    	echo '<br>';
	//  //    	if($lab_alias != '')
	//  //    	{
	//  //    		$lab = $this->Home_model->insert_record('lab_centres',$lab_data);	
	//  //    	}
			
	    	

	// 	//   }
	// 	// }

	// 	$condition = array('lab_description' => NULL);
	// 	$lab_array = $this->Home_model->get_result('lab_centres',$condition);
	// 	foreach ($lab_array as $val) 
	// 	{
	// 			$html = file_get_contents('https://www.diagnosticcentres.in/diagnostic-centres/tamil-nadu/'.$val['city_alias'].'/'.$val['lab_alias'].'.html');
	// 			$doc = DOMDocument::loadHTML($html);
	// 			$xpath = new DOMXPath($doc);
	// 			$query = "//div[@class='blog_details buisness-left']";
	// 			$entries = $xpath->query($query);

	// 			foreach ($entries as $entry){
	// 			    echo $entry->nodeValue.'<br>';
	// 			}

	// 			if($entry->nodeValue != '')
	// 			{
	// 				$cond = array('lab_alias' => $val['lab_alias']);
	// 			    $lab_data = array('lab_description' => trim($entry->nodeValue));
	// 			    $labs = $this->Home_model->update_record('lab_centres',$lab_data,$cond);	
	// 			}
					

	// 	}

	// 	// $lab_array = $this->Home_model->get_result('lab_centres');
	// 	// foreach ($lab_array as $val) {
	// 	// 	print_r($val['lab_alias']);
			

	// 	// 	$html = file_get_contents('https://www.diagnosticcentres.in/diagnostic-centres/tamil-nadu/'.$val['city_alias'].'/'.$val['lab_alias'].'html');
	// 	// 	$dom = new DOMDocument;
	// 	// 		@$dom->loadHTML($html);
	// 	// 		$entries = $dom->getElementsByTagName("div[@class='blog_details ']");
	// 	// 		// $doc = DOMDocument::loadHTML($html);
	// 	// 		// $xpath = new DOMXPath($doc);
	// 	// 		// $query = "//div[@class='blog_details ']";
	// 	// 		// $entries = $xpath->query($query);

	// 	// 		foreach ($links as $link){
	// 	// 		    echo $link->nodeValue.'<br>';
	// 	// 		}

	// 	// 		// foreach ($entries as $entry) 
	// 	// 		// {
	// 	// 		// 	// $lab_contact_no = $entry->nodeValue;
					
	// 	// 		// 	print_r($entry);
	// 	// 		// 	echo '<br>';
	// 	// 		// }
	// 	// }
		


	// 	// $count = 0;
	// 	// $labs = array();
	// 	// $lab_names = array();
	// 	// $lab_info = array();
	// 	// $medical_description = array();
	// 	// $city_alias_values = array();
	// 	// $city_name_values = array();

	// 	// $ch = curl_init();
	// 	// 	$k = 1;
	// 	// 	for($j=0 ; $j < 2; $j++)
	// 	// 	{
				
	// 	// 		$html = file_get_contents('https://www.diagnosticcentres.in/diagnostic-centres/tamil-nadu/'.$city_array[$j].'.html');
	// 	// 		$doc = DOMDocument::loadHTML($html);
	// 	// 		$xpath = new DOMXPath($doc);
	// 	// 		$query = "//div[@class='city_browse_con_total ']";
	// 	// 		$entries = $xpath->query($query);

	// 	// 		$query1 = "//h2";
	// 	// 		$entries1 = $xpath->query($query1);

	// 	// 		// print_r($lab_head);
	// 	// 			// echo '<br>';
	// 	// 		$city_name = strtoupper(str_replace('-', ' ', $city_array[$j]));
	// 	// 		// $i = 1;
	// 	// 		foreach ($entries1 as $entry1) 
	// 	// 		{
	// 	// 			$lab_name = $entry1->nodeValue;
	// 	// 			// echo $k.' - '.$lab_name;
	// 	// 			// echo '<br>';

	// 	// 			array_push($lab_names,$lab_name);
	// 	// 			// $lab_data = array('lab_name' => $lab_name,'city_alias' => $city_array[$j],'city_name' => $city_name);
	// 	// 			// $lab = $this->Home_model->insert_record('lab_centres',$lab_data);
	// 	// 			// $k++;
	// 	// 		}

				
	// 	// 		foreach ($entries as $entry) 
	// 	// 		{
	// 	// 			$lab_address = $entry->nodeValue;
					
	// 	// 			array_push($lab_info,$lab_address);
	// 	// 			// $cond = array('lab_id' => $k);
	// 	// 	    	// $lab_data = array('lab_address' => trim($lab_address));
	// 	// 	    	// $mlas = $this->Home_model->update_record('lab_centres',$lab_data,$cond);	
	// 	// 			// $k++;
	// 	// 		}

				
	// 	// 		// print_r($lab_names);
	// 	// 		// print_r($lab_info);

	// 	// 		for($s = 0; $s < count($lab_names); $s++)
	// 	// 		{
	// 	// 			echo $s.' - '.$lab_names[$s].' - '.$lab_info[$s];
	// 	// 			echo '<br>';
	// 	// 		}
				
				
	// 	// 	}
	// 	// // for($y=0; $y < count($medical_names); $y++)
	// 	// // {
	// 	// // 	$medical_data = ['med_city_name' => $city_name_values[$y],'med_city_alias' => $city_alias_values[$y],'medical_name' => $medical_names[$y],'medical_desc' => $medical_description[$y]];
	// 	// // 	$medicals = $this->Home_model->insert_record('medicals',$medical_data);
	// 	// // }
		
	// 	// curl_close ($ch);
	// }


	// function test_caterers()
	// {
	// 	$ch = curl_init();
	// 	// $html = file_get_contents('https://www.justdial.com/Tirunelveli/Caterers-For-Wedding/nct-10083400/page-3');
	// 	// $doc = DOMDocument::loadHTML($html);
	// 	// $xpath = new DOMXPath($doc);
	// 	// $query = "//div[@class='store-details sp-detail']";
	// 	// $entries = $xpath->query($query);

	// 	ini_set('max_execution_time', '6000');
		
	// 	curl_setopt($ch, CURLOPT_URL,"https://www.justdial.com/Tirunelveli/Caterers-For-Wedding/nct-10083400/page-1");
	// 	// curl_setopt($ch, CURLOPT_POST, 1);
	// 	curl_setopt($ch, CURLOPT_SSL_CIPHER_LIST, 'DEFAULT');
	// 	// curl_setopt($ch, CURL_SSLVERSION_TLSv1_1,TRUE);
	// 	curl_setopt($ch, CURLOPT_POSTFIELDS,
	// 	            "national_search=0&act=pagination_new&city=Tirunelveli&search=Caterers%20For%20Wedding&where=&catid=0&psearch=&prid=&page=1&SID=&mntypgrp=0&toknbkt=&bookDate=&jdsrc=&median_latitude=8.724240836057&median_longitude=77.747004901956&ncatid=10083400&mncatname=Caterers%20For%20Wedding&dcity=Tirunelveli&pncode=999999&htlis=0");
	// 	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	// 	$server_output = curl_exec($ch);
	// 	$result = json_decode($server_output);

		
	// 	echo 'Res: ';
	// 	print_r($$server_output);
	// 	// foreach ($server_output as $entry) 
	// 	// {
	// 	// 	print_r($entry);
	// 	// 	echo '<br>';
	// 	// }
	// }


	// function test_photographers_list()
	// {
	// 	ini_set('max_execution_time', '20000');
	// 	$ch = curl_init();

	// 	$city_array = $this->Home_model->get_result('cities');
	// 	for($x=1 ; $x < count($city_array); $x++)
	// 	{
			
	// 		for($k = 1; $k < 10; $k++)
	// 		{
	// 			curl_setopt($ch, CURLOPT_URL,"https://photographers.canvera.com/getphjson?photographer_url=/".$city_array[$x]['city_alias']."&location=&categoryFilter=&budget=&tab=all&isCategory=false&categoryName=&withoutimage=false&withoutbudget=false&sortbyprice=&sortbydefault=false&sortbytopview=false&sortbypopularity=true&sortbyuserratings=&p=".$k."&includeVideographer=no");
	// 			curl_setopt($ch, CURLOPT_POST, 1);
	// 			curl_setopt($ch, CURLOPT_POSTFIELDS,
	// 			            "photographer_url=/".$city_array[$x]['city_alias']."&location=&categoryFilter=&budget=&tab=all&isCategory=false&categoryName=&withoutimage=false&withoutbudget=false&sortbyprice=&sortbydefault=false&sortbytopview=false&sortbypopularity=true&sortbyuserratings=&p=".$k."&includeVideographer=no");
	// 			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	// 			$server_output = curl_exec($ch);
	// 			if($server_output !== '')
	// 			{

	// 				for($i=0; $i < 20; $i++)
	// 				{

	// 						$result = json_decode($server_output);
	// 						$photographer_name = trim($result->photographers[$i]->company);
	// 						$alias_data = explode('/',$result->photographers[$i]->companyUrl);
	// 						$company_alias = $alias_data[2];
	// 						$photographer_alias = trim($company_alias);
	// 						$ref = trim($result->photographers[$i]->photographerId);
	// 						$address = trim($result->photographers[$i]->businessAddress->lineOne);
	// 						$area_name = trim($result->photographers[$i]->businessAddress->areaName);
	// 						$pincode = trim($result->photographers[$i]->businessAddress->pinCode);
	// 						$mobile_no = trim($result->photographers[$i]->businessAddress->mobileNum);
	// 						$city = trim($result->photographers[$i]->businessAddress->city->cityName);
	// 						$city_alias = trim($result->photographers[$i]->businessAddress->city->formedURL);
	// 						$latitude = trim($result->photographers[$i]->businessAddress->latitude);
	// 						$longitude = trim($result->photographers[$i]->businessAddress->longitude);
	// 						$average_budget = trim($result->photographers[$i]->averageBudget);
	// 						$photoandvideography_budget = trim($result->photographers[$i]->categoryNodeList[0]->photoandvideographyBudget);
	// 						$videography_budget = trim($result->photographers[$i]->categoryNodeList[0]->videographyBudget);
	// 						$rating = trim($result->photographers[$i]->ratingsAndReviewsVO->numRatings);
	// 						$overall_rating = trim($result->photographers[$i]->ratingsAndReviewsVO->overallRating);
							
							
							

	// 						$photo_data = array('photographer_name' => $photographer_name,'address' => $address,'city' => $city,'photographer_alias' => $photographer_alias,'rating' => $rating,'average_budget' => $average_budget,'ref' => $ref,'area_name' => $area_name,'pincode' => $pincode,'mobile_no' => $mobile_no,'city_alias' => $city_alias,'latitude' => $latitude,'longitude' => $longitude,'photoandvideography_budget' => $photoandvideography_budget,'videography_budget' => $videography_budget,'overall_rating' => $overall_rating);
	// 						// print_r($photo_data);
	// 						if($photographer_name != '')
	// 						{
	// 							$photographers_id = $this->Home_model->insert_record('photographers',$photo_data);
								
	// 							$gallery = $result->photographers[$i]->contentList;
	// 							$image_server = '//d3btuubl2bvm9d.cloudfront.net/images';
	// 							for($a = 0; $a < 4; $a++)
	// 							{
	// 								$type = trim($result->photographers[$i]->contentList[$a]->contentType);
	// 								$image_url = trim($image_server.$result->photographers[$i]->contentList[$a]->midSizeContentLocation);
	// 								// print_r($result->photographers[$i]->contentList[$a]->photographerId);
								
	// 								$gal_data = array('photographer_id' => $photographers_id,'image_url' => $image_url,'type' => $type);
	// 									$gallery_id = $this->Home_model->insert_record('photo_gallery',$gal_data);
	// 							}
	// 						}

	// 						print_r($photographer_name);
	// 						echo '<br><br><br>';
	// 				}	

	// 				echo '<br><br><br><br>-------------------------------<br><br><br><br>';

	// 			}
	// 		}
	// 	}
	// }

	// function export_mla_list()
	// {
	// 	ini_set('max_execution_time', '6000');
	// 	$row = 2;
	// 	$city_array = array();
	// 	// print_r($handle = fopen("./uploads/taxi_1.csv", "r"));
	// 	if (($handle = fopen("./uploads/mla_list_5.csv", "r")) !== FALSE) {
	// 	  while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
	// 	    $num = count($data);
	// 	   // echo "<p> $num fields in line $row: <br /></p>\n";
	// 	    $row++;

	// 	    $cond = "location LIKE '%".strtoupper($data[1])."%'";
	// 	    $mlas = $this->Home_model->get_result('politics_information',$cond,'single');
	// 	    if(count($mlas) > 0)
	// 	    {
	// 	    	$img = explode('/',$data[7]);
	// 	    	$profile_img = 'mla/'.$img[1];
	// 	    	$cond = array('pol_info_id' => $mlas['pol_info_id']);
	// 	    	$mla_data = array('contact_no' => $data[4],'email' => $data[5],'profile_img' => $profile_img);
	// 	    	$mlas = $this->Home_model->update_record('politics_information',$mla_data,$cond);	
	// 	    }
		    
	// 	    // if($row !== 3)
	// 	    // {
	// 	    // 	$mla_data = array('name' => $data[0],'location' => $data[1],'party' => $data[2],'criminal_cases' => $data[3],'qualification' => $data[4],'assets' => $data[5],'liabilities' => $data[6]);
	// 	    // 	$mlas = $this->Home_model->insert_record('politics_information',$mla_data);	
	// 	    // }
	// 	    echo ' ---- ';
	// 	    print_r($data[1]);
	// 	    echo '<br>';
	// 	  }
	// 	}
	// }

	// function city_list()
	// {
	// 	$row = 2;
	// 	$city_array = array();
	// 	// print_r($handle = fopen("./uploads/taxi_1.csv", "r"));
	// 	if (($handle = fopen("./uploads/cities_list.csv", "r")) !== FALSE) {
	// 	  while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
	// 	    $num = count($data);
	// 	   // echo "<p> $num fields in line $row: <br /></p>\n";
	// 	    $row++;

	// 	    // $cond = "location LIKE '%".$data[1]."%'";
	// 	    // $mlas = $this->Home_model->get_result('politics_information',$cond,'single');
	// 	    // if(count($mlas) > 0)
	// 	    // {
	// 	    // 	$img = explode('/',$data[7]);
	// 	    // 	$profile_img = 'mla/'.$img[1];
	// 	    // 	$cond = array('pol_info_id' => $mlas['pol_info_id']);
	// 	    // 	$mla_data = array('contact_no' => $data[4],'email' => $data[5],'profile_img' => $profile_img);
	// 	    // 	$mlas = $this->Home_model->update_record('politics_information',$mla_data,$cond);	
	// 	    // }
		    
	// 	    // if($row !== 3)
	// 	    // {
	// 	    	echo $city_name = $data[0];
	// 	    	echo ' ---- ';
	// 	    	echo $city_alias = str_replace(' ','-',strtolower($city_name));
	// 	    	$city_data = array('city_name' => $city_name,'city_alias' => $city_alias);
	// 	    	$cities = $this->Home_model->insert_record('cities',$city_data);	
	// 	    // }
		    
	// 	    // print_r($data[1]);
	// 	    echo '<br>';
	// 	  }
	// 	}
	// }

	// function cab_export()
	// {
	// 	ini_set('max_execution_time', '6000');
	// 	$cab_array = array();
	// 	for($i = 1 ; $i < 7; $i++)
	// 	{
	// 		$html = file_get_contents('http://www.taxi.in/states/31-Tamil-Nadu?page='.$i);
	// 		$doc = DOMDocument::loadHTML($html);
	// 		$xpath = new DOMXPath($doc);
	// 		$nodes = $xpath->query('//a/@href');
	// 		foreach($nodes as $href) {

	// 			if( strpos( $href->nodeValue, 'businesses' ) !== false) 
	// 			{
	// 			    array_push($cab_array, $href->nodeValue);
	// 			}
	// 		}
	// 		$cab_values = array_filter(array_unique($cab_array,SORT_REGULAR));
	// 	}
		

	// 	$test = implode(',',$cab_values);
	// 	$cabs = explode(',',$test);

	// 	for($j=113; $j < count($cabs); $j++)
	// 	{
	// 		$html1 = file_get_contents('http://www.taxi.in'.$cabs[$j]);
	// 		$doc1 = DOMDocument::loadHTML($html1);
	// 		$xpath1 = new DOMXPath($doc1);
	// 		$query1 = "//table[@class='taxi-info']";
	// 		$cab = $xpath1->query($query1);

	// 		$query2 = "//h1[@itemprop='name']";
	// 		$title = $xpath1->query($query2);
	// 		// print_r($entries);

	// 		foreach ($title as $t) {
	// 			$cab_name = $t->nodeValue;
	// 		}
	// 		foreach ($cab as $c) 
	// 		{
	// 			$res = explode(':',$c->nodeValue);
	// 			$cab_mobile_no = trim(str_replace('City','',$res[1]));
	// 			$cab_city_name = trim(str_replace('State','',$res[2]));
	// 			$cab_city_alias = trim(strtolower(str_replace(' ','-',$cab_city_name)));
	// 			$cab_address = trim(str_replace('Email','',$res[4]));
	// 			$email = str_replace('Website','',$res[5]);
	// 			$website = $res[6].':'.$res[7];
	// 		}

	// 		$cab_data = array('cab_name' => $cab_name,'cab_mobile_no' => $cab_mobile_no, 'cab_city_name' => $cab_city_name ,'cab_city_alias' => $cab_city_alias, 'cab_address' => $cab_address, 'email' => $email, 'website' => $website);
	// 		$cab_res = $this->Home_model->insert_record('cabs',$cab_data);
			
	// 	}

	// }

	// function remove_duplicates()
	// {
	// 	$duplicates = $this->Home_model->get_duplicates();	
	// 	// print_r($duplicates);
	// 	foreach ($duplicates as $val) {
			
	// 		$user_ids = explode(',',$val->user_ids);
	// 		for($i=0; $i < count($user_ids); $i++)
	// 		{
	// 			if($val->photograph_id != $user_ids[$i])
	// 			{
	// 				echo $val->photograph_id.' - '.$user_ids[$i];
	// 				$cond = array('photograph_id' => $user_ids[$i]);
	// 				$gall_cond = array('photographer_id' => $user_ids[$i]);
	// 				$duplicates = $this->Home_model->delete_record($cond,'photographers');
	// 				$gallery = $this->Home_model->delete_record($gall_cond,'photo_gallery');	
	// 			}
	// 		}
	// 		echo '<br>';
	// 	}
	// }

	// function stock_exchange()
	// {
	// 	$html = file_get_contents('https://www.nseindia.com/market-data/pre-open-market-cm-and-emerge-market');
	// 	$doc = DOMDocument::loadHTML($html);
	// 	$xpath = new DOMXPath($doc);
	// 	$query = "//table[@id='livePreTable']";
	// 	$entries = $xpath->query($query);
	// 	foreach ($entries as $entry) {
	// 		print_r($entry);
	// 		// $news_res = explode('|',$entry->nodeValue);
	// 		// $news_title = $news_res[0];
	// 		// $news_result = explode('2020, ',$news_res[1]);
	// 		// $news_desc = $news_result[1];
			
	// 		// $news_data = ['news_title' => trim($news_title),'news_desc' => trim($news_desc), 'created' => $date];
	// 		// $news = $this->Home_model->insert_record('news',$news_data);
	// 	}
	// }

	// function test_data()
	// {
	// 	// ini_set('max_execution_time', '6000');
	// 	// $row = 1;
	// 	// $painter_array = array();
	// 	// // print_r($handle = fopen("./uploads/taxi_1.csv", "r"));
	// 	// if (($handle = fopen("./uploads/matiromony_1.csv", "r")) !== FALSE) {
	// 	//   while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
	// 	//     $num = count($data);
	// 	//    // echo "<p> $num fields in line $row: <br /></p>\n";
	// 	//     $row++;
	// 	//     // for ($c=1; $c < $num; $c++) {
	// 	//     	$res = explode('-', $data[0]);
	// 	//     	print_r($res);
	// 	//     	$city_name = str_replace('"','',$res[0]);
	// 	//     	$city_alias = strtolower($city_name);
	// 	//     	if($res[3] != '')
	// 	//     	{
	// 	//     		$address = $res[1];
	// 	// 	    	$parlor = $res[2];
	// 	// 	    	$contact_no = $res[3];
	// 	//     	}
	// 	//     	else
	// 	//     	{
	// 	//     		$address = '';
	// 	// 	    	$parlor = $res[1];
	// 	// 	    	$contact_no = $res[2];
	// 	//     	}
		    	
	// 	//     	print_r($city_name.' - '.$city_alias.' - '.$parlor.' - '.$address.' - '.$contact_no);
	// 	//     	$parlor_data = ['matrimonial_name' => $parlor,'city_name' => $city_name,'city_alias' => $city_alias,'matrimonial_address' => $address,'matrimonial_contact_no' => $contact_no];
	// 	// 		$parlors = $this->Home_model->insert_record('matrimonial_services',$parlor_data);
	// 	//     	// echo $row;
	// 	//     	// array_push($painter_array, $alias);
	// 	//     // }
	// 	//   }
	// 	// }

	// 	// $parlors = $this->Home_model->get_halls();
	// 	// for($i=0; $i < count($parlors); $i++)
	// 	// {
	// 	// 	// $val = $parlors[$i]->hall_contact_no.','.$parlors[$i]->marriage_hall;
	// 	// 	$data = array('marriage_hall' => $parlors[$i]->hall_address,'hall_address' => '');
	// 	// 	// print_r($data);
	// 	// 	// echo '<br>';
	// 	// 	$cond = array('mh_id' => $parlors[$i]->mh_id);
	// 	// 	$collectors = $this->Home_model->update_record('matrimonial_services',$data,$cond);	
	// 	// }
		
			
	// }

	function test_email()
	{
		$this->load->library('email');

		//SMTP & mail configuration
		$config = array(
		    'protocol'  => 'smtp',
		    'smtp_host' => 'ssl://smtp.hostinger.in',
		    'smtp_port' => 465,
		    'smtp_user' => 'info@sreesoft.in',
		    'smtp_pass' => 'uNnC41WWo>2',
		    'mailtype'  => 'html',
		    'charset'   => 'utf-8'
		);
		$this->email->initialize($config);
		$this->email->set_mailtype("html");
		$this->email->set_newline("\r\n");

		//Email content
		$htmlContent = '<h1>Sending email via SMTP server</h1>';
		$htmlContent .= '<p>This email has sent via SMTP server from CodeIgniter application.</p>';

		$this->email->to('info@sreesoft.in');
		$this->email->from('sreebalaji20@gmail.com','MyWebsite');
		$this->email->subject('How to send email via SMTP server in CodeIgniter');
		$this->email->message($htmlContent);

		//Send email
		$this->email->send();
	}
	

}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */