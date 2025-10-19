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

    public function test()
    {
        phpinfo();
    }
	public function index()
	{
		$date = date('Y-m-d');
		$cond = array('created' => $date);
		$data['news_list'] = $this->Home_model->get_result('news',$cond);

		date_default_timezone_set("Asia/Kolkata");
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
		$gold_condition = array('date' => date('Y-m-d'),'region' => 'chennai');
		$data['gold_data'] = $this->Home_model->get_result('gold_information',$gold_condition);
		$silver_condition = array('date' => date('Y-m-d'),'region' => 'chennai');
		$data['silver_data'] = $this->Home_model->get_result('silver_information',$silver_condition);

		$data['main_category'] = 'Home';
		$data['main_category_url'] = Base_path;

		$data['categories'] = $this->Home_model->get_result('category');
		$data['common_cities'] = $this->Home_model->get_result('common_cities',null,null,'city_name','ASC');
		
		$today_date = date('M d');
		$ipl_condition = "start_date_time LIKE '%".$today_date."%'";
		$data['today_ipl_matches'] = $this->Home_model->get_result('ipl_matches',$ipl_condition); 

		$this->load->view('home/index',$data);
		$this->load->view('footer');
	}

//     public function ad_page()
// 	{
// 		$this->load->view('ad_page');
// 		$this->load->view('footer');
// 	}
	
	public function about()
	{
		$data['main_category'] = 'About';
		$data['main_category_url'] = Base_path.'about';
		
		$data['common_cities'] = $this->Home_model->get_result('common_cities');

		$this->load->view('home/about',$data);
		$this->load->view('footer');
	}

	public function news()
	{
		$data['common_cities'] = $this->Home_model->get_result('common_cities');
		$this->load->view('news/news');
		$this->load->view('footer');
	}

	public function news_list()
	{
		$data['common_cities'] = $this->Home_model->get_result('common_cities');
		$data['main_category'] = 'Latest News';
		$data['main_category_url'] = Base_path.'news-list';

		$date = date('Y-m-d');
		$cond = array('created' => $date);
		$data['news_list'] = $this->Home_model->get_result('news',$cond);
		$this->load->view('news/news_list',$data);
		$this->load->view('footer');
	}

	public function news_view()
	{
		$id = $this->input->post('news_id');
		$cond = array('news_id' => $id);
		$list_cond = array('news_id' => $id);
		$date = date('Y-m-d');
		$list_cond = "news_id != '".$id."' AND created != ".$date;
		$data['news'] = $this->Home_model->get_result('news',$cond,'single');
		$data['news_list'] = $this->Home_model->get_result('news',$list_cond);
		$data['news_id'] = $id;
		echo $this->load->view('news/news_view',$data);
	}

	public function news_detail($id)
	{
		
		$cond = array('news_id' => $id);
		$list_cond = array('news_id' => $id);
		$date = date('Y-m-d');
		$list_cond = "news_id != '".$id."' AND created != ".$date;
		$data['news'] = $this->Home_model->get_result('news',$cond,'single');
		$data['news_list'] = $this->Home_model->get_result('news',$list_cond);
		$data['news_id'] = $id;
		$this->load->view('news/news_view',$data);
		$this->load->view('footer');
	}

	
	public function politics()
	{
		$data['main_category'] = 'Politics';
		$data['main_category_url'] = Base_path.'politics';

		$data['common_cities'] = $this->Home_model->get_result('common_cities');

		$date = date('Y-m-d');	
		$cond = array('created' => $date);	
		$data['news_list'] = $this->Home_model->get_result('news',$cond);
		$this->load->view('politics/politics',$data);
		$this->load->view('footer');
	}

	public function mla_list()
	{
		$data['main_category'] = 'Politics';
		$data['main_category_url'] = Base_path.'politics';
		$data['sub_category'] = 'MLA List';
		$data['sub_category_url'] = Base_path.'mla-list';
		$condition = array('year' => '2021-2026');
		$data['mla_list'] = $this->Home_model->get_result('politics_information',$condition);
		$this->load->view('politics/mla_list',$data);
		$this->load->view('footer');
	}

	public function collectors_list()
	{
		$data['main_category'] = 'Politics';
		$data['main_category_url'] = Base_path.'politics';
		$data['sub_category'] = 'Collectors List';
		$data['sub_category_url'] = Base_path.'tn-collectors';

		$cond = array('year' => '2021-2026');
		$data['collectors_list'] = $this->Home_model->get_result('tn_collectors',$cond);
		$data['common_cities'] = $this->Home_model->get_result('common_cities');
		$this->load->view('politics/collectors_list',$data);
		$this->load->view('footer');
	}

	function finance()
	{
	    date_default_timezone_set("Asia/Kolkata");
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
		$gold_condition = array('date' => date('Y-m-d'),'region' => 'chennai');
		$data['gold_data'] = $this->Home_model->get_result('gold_information',$gold_condition);
		$silver_condition = array('date' => date('Y-m-d'),'region' => 'chennai');
		$data['silver_data'] = $this->Home_model->get_result('silver_information',$silver_condition);


		$data['main_category'] = 'Finance';
		$data['main_category_url'] = Base_path.'finance';

		$data['common_cities'] = $this->Home_model->get_result('common_cities');

		$this->load->view('finance/finance',$data);
		$this->load->view('footer');
	}

	function petrol_city_wise_rates($type = null)
	{
	    date_default_timezone_set("Asia/Kolkata");
		if($type == 'petrol')
		{
			$data['main_category'] = 'Finance';
			$data['main_category_url'] = Base_path.'finance';
			$data['sub_category'] = 'Petrol Current Rate';
			$data['sub_category_url'] = Base_path.'petrol-rate-in-tamilnadu';

			$cond = array('date' => date('Y-m-d'));
			$data['petrol_diesel_data'] = $this->Home_model->get_result('petrol_information',$cond);
			$data['type'] = 'Petrol';
		}
		else if($type == 'diesel')
		{
			$data['main_category'] = 'Finance';
			$data['main_category_url'] = Base_path.'finance';
			$data['sub_category'] = 'Diesel Current Rate';
			$data['sub_category_url'] = Base_path.'diesel-rate-in-tamilnadu';
			
			$cond = array('date' => date('Y-m-d'));
			$data['petrol_diesel_data'] = $this->Home_model->get_result('diesel_information',$cond);
			$data['type'] = 'Diesel';
		}

		$data['common_cities'] = $this->Home_model->get_result('common_cities');

		$this->load->view('finance/petrol_diesel_city_list',$data);
		$this->load->view('footer');
	}

	function gold_silver_city_wise_rates($type = null)
	{
	    date_default_timezone_set("Asia/Kolkata");
		if($type == 'gold')
		{
			$data['main_category'] = 'Finance';
			$data['main_category_url'] = Base_path.'finance';
			$data['sub_category'] = 'Gold Current Rate';
			$data['sub_category_url'] = Base_path.'gold-rate-in-tamilnadu';

			$cond = array('date' => date('Y-m-d'));
			$data['gold_silver_data'] = $this->Home_model->get_result('gold_information',$cond);
			$data['type'] = 'Gold';
		}
		else if($type == 'silver')
		{
			$data['main_category'] = 'Finance';
			$data['main_category_url'] = Base_path.'finance';
			$data['sub_category'] = 'Silver Current Rate';
			$data['sub_category_url'] = Base_path.'silver-rate-in-tamilnadu';

			$cond = array('date' => date('Y-m-d'));
			$data['gold_silver_data'] = $this->Home_model->get_result('silver_information',$cond);
			$data['type'] = 'Silver';
		}
		$data['common_cities'] = $this->Home_model->get_result('common_cities');

		$this->load->view('finance/gold_silver_city_list',$data);
		$this->load->view('footer');
	}

	function nifty_sensex($type = null)
	{
	    date_default_timezone_set("Asia/Kolkata");
		if($type == 'nifty')
		{
			$data['main_category'] = 'Finance';
			$data['main_category_url'] = Base_path.'finance';
			$data['sub_category'] = 'Nifty Rate';
			$data['sub_category_url'] = Base_path.'nifty';

			$cond = array('date' => date('Y-m-d'));
			$data['nifty_sensex_data'] = $this->Home_model->get_result('nifty_information',$cond);
			$data['nifty_sensex_company_data'] = $this->Home_model->get_result('nifty_company_information',$cond);
			$data['type'] = 'NIFTY';
		}
		else if($type == 'sensex')
		{
			$data['main_category'] = 'Finance';
			$data['main_category_url'] = Base_path.'finance';
			$data['sub_category'] = 'Sensex Rate';
			$data['sub_category_url'] = Base_path.'sensex';

			$cond = array('date' => date('Y-m-d'));
			$data['nifty_sensex_data'] = $this->Home_model->get_result('sensex_information',$cond);
			$data['nifty_sensex_company_data'] = $this->Home_model->get_result('sensex_company_information',$cond);
			$data['type'] = 'SENSEX';
		}
		$data['common_cities'] = $this->Home_model->get_result('common_cities');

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

	      date_default_timezone_set("Asia/Kolkata");
	     
	      $count_cond = array('date' => date('Y-m-d'));
	      $count_result = $this->Home_model->get_result('notes_analytics',$count_cond,'single'); 
	      
	      	if(count($count_result) > 0)
			{
				$today_count = $count_result['today_count'] + 1;
				$update_count_cond = array('date' => date('Y-m-d'));
				$count_data = array('date' => date('Y-m-d'),'today_count' => $today_count);
				$note_counts = $this->Home_model->update_record('notes_analytics',$count_data,$update_count_cond);
			}
			else
			{
				$today_count = 1;
				$count_data = array('date' => date('Y-m-d'),'today_count' => $today_count);
				$note_counts = $this->Home_model->insert_record('notes_analytics',$count_data);
				
			}


	      if($hospitals != '')
	      {
	    	  $hosp_cond = "hospital_id IN (".$hospitals.")";
	      	  $hospital_notes = $this->Home_model->get_result('hospitals',$hosp_cond);  
	      	  $data['hospitals'] =	$hospital_notes;

	      	  $hosp_view_data = array('date' => date('Y-m-d'),'category' => 'Hospitals','notes' => json_encode($hospital_notes));
	      	  $note_info = $this->Home_model->insert_record('notes_analytics_info',$hosp_view_data);
	      	  
	      }

	      if($medicals != '')
	      {
	    	  $med_cond = "medical_id IN (".$medicals.")";
	      	  $medicals_notes = $this->Home_model->get_result('medicals',$med_cond);  
	      	  $data['medicals'] =	$medicals_notes;	

	      	  $med_view_data = array('date' => date('Y-m-d'),'category' => 'Medicals','notes' => json_encode($medicals_notes));
	      	  $note_info = $this->Home_model->insert_record('notes_analytics_info',$med_view_data);
	      }

	      if($labs != '')
	      {
	    	  $lab_cond = "lab_id IN (".$labs.")";
	      	  $labs_notes = $this->Home_model->get_result('lab_centres',$lab_cond);  
	      	  $data['labs'] = $labs_notes;	

	      	  $lab_view_data = array('date' => date('Y-m-d'),'category' => 'Labs','notes' => json_encode($labs_notes));
	      	  $note_info = $this->Home_model->insert_record('notes_analytics_info',$lab_view_data);
	      }

	      if($building_suppliers != '')
	      {
	    	  $build_cond = "build_sup_id IN (".$building_suppliers.")";
	      	  $building_suppliers_notes = $this->Home_model->get_result('building_material_suppliers',$build_cond);
	      	  $data['building_suppliers'] =  $building_suppliers_notes;

	      	  $build_view_data = array('date' => date('Y-m-d'),'category' => 'Building Material Suppliers','notes' => json_encode($building_suppliers_notes));
	      	  $note_info = $this->Home_model->insert_record('notes_analytics_info',$build_view_data);
	      }

	      if($electricians != '')
	      {
	    	  $elect_cond = "electrician_id IN (".$electricians.")";
	      	  $electricians_notes = $this->Home_model->get_result('electricians',$elect_cond);  
	      	  $data['electricians'] = $electricians_notes;

	      	  $elect_view_data = array('date' => date('Y-m-d'),'category' => 'Electricians','notes' => json_encode($electricians_notes));
	      	  $note_info = $this->Home_model->insert_record('notes_analytics_info',$elect_view_data);
	      }

	      if($painters != '')
	      {
	    	  $paint_cond = "painter_id IN (".$painters.")";
	      	  $painters_notes = $this->Home_model->get_result('painters',$paint_cond); 
	      	  $data['painters'] =  $painters_notes;	

	      	  $paint_view_data = array('date' => date('Y-m-d'),'category' => 'Painters','notes' => json_encode($painters_notes));
	      	  $note_info = $this->Home_model->insert_record('notes_analytics_info',$paint_view_data);
	      }
	    
	      if($plumbers != '')
	      {
	    	  $plumb_cond = "plumber_id IN (".$plumbers.")";
	      	  $plumbers_notes = $this->Home_model->get_result('plumbers',$plumb_cond); 
	      	  $data['plumbers'] =  $plumbers_notes;

	      	  $plumb_view_data = array('date' => date('Y-m-d'),'category' => 'Plumbers','notes' => json_encode($plumbers_notes));
	      	  $note_info = $this->Home_model->insert_record('notes_analytics_info',$plumb_view_data);
	      }

	      if($beauty_parlours != '')
	      {
	    	  $beauty_cond = "bp_id IN (".$beauty_parlours.")";
	      	  $beauty_parlours_notes = $this->Home_model->get_result('beauty_parlors',$beauty_cond);  
	      	  $data['beauty_parlors'] = $beauty_parlours_notes;

	      	  $beauty_view_data = array('date' => date('Y-m-d'),'category' => 'Parlors','notes' => json_encode($beauty_parlours_notes));
	      	  $note_info = $this->Home_model->insert_record('notes_analytics_info',$beauty_view_data);
	      }

	      if($cabs != '')
	      {
	    	  $cabs_cond = "cab_id IN (".$cabs.")";
	      	  $cabs_notes = $this->Home_model->get_result('cabs',$cabs_cond);  	
	      	  $data['cabs'] = $cabs_notes;

	      	  $cab_view_data = array('date' => date('Y-m-d'),'category' => 'Cabs','notes' => json_encode($cabs_notes));
	      	  $note_info = $this->Home_model->insert_record('notes_analytics_info',$cab_view_data);
	      }

	      if($catering_services != '')
	      {
	    	  $catering_services_cond = "cs_id IN (".$catering_services.")";
	      	  $catering_services_notes = $this->Home_model->get_result('catering_services',$catering_services_cond); 
	      	  $data['catering_services'] = $catering_services_notes; 	

	      	  $cat_view_data = array('date' => date('Y-m-d'),'category' => 'Catering Services','notes' => json_encode($catering_services_notes));
	      	  $note_info = $this->Home_model->insert_record('notes_analytics_info',$cat_view_data);
	      }

	      if($covering_jewellery_shops != '')
	      {
	    	  $covering_jewellery_shops_cond = "cjs_id IN (".$covering_jewellery_shops.")";
	      	  $covering_jewellery_shops_notes = $this->Home_model->get_result('covering_jwellery_shops',$covering_jewellery_shops_cond);  	
	      	  $data['covering_jewellery_shops'] = $covering_jewellery_shops_notes; 	

	      	  $cov_view_data = array('date' => date('Y-m-d'),'category' => 'Covering Jewellery','notes' => json_encode($covering_jewellery_shops_notes));
	      	  $note_info = $this->Home_model->insert_record('notes_analytics_info',$cov_view_data);
	      }

	      if($marriage_decorators != '')
	      {
	    	  $marriage_decorators_cond = "md_id IN (".$marriage_decorators.")";
	      	  $marriage_decorators_notes = $this->Home_model->get_result('marriage_decorators',$marriage_decorators_cond);
	      	  $data['marriage_decorators'] = $marriage_decorators_notes;  

	      	  $mar_dec_view_data = array('date' => date('Y-m-d'),'category' => 'Marriage Decorators','notes' => json_encode($marriage_decorators_notes));
	      	  $note_info = $this->Home_model->insert_record('notes_analytics_info',$mar_dec_view_data); 	
	      }

	      if($marriage_halls != '')
	      {
	    	  $marriage_halls_cond = "mh_id IN (".$marriage_halls.")";
	      	  $marriage_halls_notes = $this->Home_model->get_result('marriage_halls',$marriage_halls_cond);  
	      	  $data['marriage_halls'] = $marriage_halls_notes;   	

	      	  $mar_hall_view_data = array('date' => date('Y-m-d'),'category' => 'Marriage Halls','notes' => json_encode($marriage_halls_notes));
	      	  $note_info = $this->Home_model->insert_record('notes_analytics_info',$mar_hall_view_data); 		
	      }

	      if($matiromony_services != '')
	      {
	    	  $matiromony_services_cond = "mat_id IN (".$matiromony_services.")";
	      	  $matiromony_services_notes = $this->Home_model->get_result('matrimonial_services',$matiromony_services_cond);
	      	  $data['matiromony_services'] = $matiromony_services_notes;   	

	      	  $mat_view_data = array('date' => date('Y-m-d'),'category' => 'Matrimonial Services','notes' => json_encode($matiromony_services_notes));
	      	  $note_info = $this->Home_model->insert_record('notes_analytics_info',$mat_view_data); 	
	      }

	      if($photography != '')
	      {
	    	  $photography_cond = "photograph_id IN (".$photography.")";
	      	  $photography_notes = $this->Home_model->get_result('photographers',$photography_cond);  
	      	  $data['photography'] = $photography_notes;  	

	      	  $photo_view_data = array('date' => date('Y-m-d'),'category' => 'Photography','notes' => json_encode($photography_notes));
	      	  $note_info = $this->Home_model->insert_record('notes_analytics_info',$photo_view_data); 
	      }
	    
		    $data['main_category'] = 'Notes';
			$data['main_category_url'] = Base_path.'preview-download';
			$data['common_cities'] = $this->Home_model->get_result('common_cities');
	    	$this->load->view('home/preview_download',$data);
			$this->load->view('footer');

	}

    function ipl()
	{
	    date_default_timezone_set("Asia/Kolkata");
		
		$match_cond = "completed = 0";
		$ipl_matches = $this->Home_model->get_result('ipl_matches',$match_cond);  
		
		
		$ipl_overview = $this->Home_model->get_ipl_team_table_overview();  
		

		/*
		
		// Update Team Image 
			
		foreach($ipl_matches as $row)
		{
			$cond = 'team_name = "'.$row['team_2'].'"';
			$ipl_teams = $this->Home_model->get_result('ipl_teams',$cond);  
			$profile_image_1 = $ipl_teams[0]['image'];

			$match_id_1 = $row['match_id'];

			$update_cond = array('match_id' => $match_id_1);
			$update_data = array('team_2_img' => $profile_image_1);
			$update = $this->Home_model->update_record('ipl_matches',$update_data,$update_cond);

		}
		
		
		
		
		// Update Alias 
		
		foreach($ipl_matches as $row)
		{
		    $team_alias = str_replace(" ","-",strtolower($row['team_1']));
		    $match_id_1 = $row['match_id'];

			$update_cond = array('match_id' => $match_id_1);
			$update_data = array('team_1_alias' => $team_alias);
			$update = $this->Home_model->update_record('ipl_matches',$update_data,$update_cond);

		}
		
	
		
		// Update Match URL 
		
		foreach($ipl_matches as $mat)
		{
		    $match_id = $mat['match_id'];
 	
    		$data = json_decode(file_get_contents('https://www.livescore.com/_next/data/4qOa7SblXNVrn6chAVk8P/en/cricket/india/ipl/'.$mat['team_1_alias'].'-vs-'.$mat['team_2_alias'].'/'.$mat['ref_id'].'.json?sport=cricket&dateOrCategory=india&stage=ipl&matchName='.$mat['team_1_alias'].'-vs-'.$mat['team_2_alias'].'&eventId='.$mat['ref_id']));
    		 
    		 
    	//	  $match_url = 'https://www.livescore.com/_next/data/75jkYPz_HwqkRSxxG0cTv/en/cricket/ipl-t20/'.$mat['team_1_alias'].'-vs-'.$mat['team_2_alias'].'-in-'.$mat['city_alias'].'/'.$mat['team_1_alias'].'-vs-'.$mat['team_2_alias'].'/'.$mat['ref_id'].'.json?sport=cricket&dateOrCategory=intl-t20&stage='.$mat['team_1_alias'].'-v-'.$mat['team_2_alias'].'-in-'.$mat['city_alias'].'&matchName='.$mat['team_1_alias'].'-vs-'.$mat['team_2_alias'].'&eventId='.$mat['ref_id'];
    		  
    // 		 $data = json_decode(file_get_contents('https://prod-public-api.livescore.com/v1/api/app/innings/cricket/1158863?locale=en'));
    		 //https://prod-public-api.livescore.com/v1/api/app/stage/cricket/india/ipl/5.30?locale=en&MD=1 ( IPL 2024)
    		 
    		 $venue = $data->pageProps->initialEventData->event->venue;
    		 $city = $data->pageProps->initialEventData->event->venueCity;
    		 $city_alias = str_replace(" ","-",strtolower($city));
    		 
    		 $match_url = 'https://www.livescore.com/_next/data/4qOa7SblXNVrn6chAVk8P/en/cricket/ipl-t20/'.$mat['team_1_alias'].'-vs-'.$mat['team_2_alias'].'-in-'.$city_alias.'/'.$mat['team_1_alias'].'-vs-'.$mat['team_2_alias'].'/'.$mat['ref_id'].'.json?sport=cricket&dateOrCategory=intl-t20&stage='.$mat['team_1_alias'].'-v-'.$mat['team_2_alias'].'-in-'.$city_alias.'&matchName='.$mat['team_1_alias'].'-vs-'.$mat['team_2_alias'].'&eventId='.$mat['ref_id'];
    		 
    		$update_cond = array('match_id' => $match_id);
			$update_data = array('venue' => $venue,'city' => $city,'city_alias' => $city_alias,'match_url' => $match_url);
			$update = $this->Home_model->update_record('ipl_matches',$update_data,$update_cond);

          //  echo '<pre>';
          //  print_r($update_data);
		}
	    */
	    
		
		$ipl_teams = $this->Home_model->get_result('ipl_teams');  

		$data['ipl_matches'] = $ipl_matches;
		$data['ipl_teams'] = $ipl_teams;
		$data['ipl_overview'] = $ipl_overview;
		
		$count_cond = array('date' => date('Y-m-d'));
	    $count_result = $this->Home_model->get_result('ipl_analytics',$count_cond,'single'); 
	      
      	if(count($count_result) > 0)
		{
			$today_count = $count_result['today_count'] + 1;
			$update_count_cond = array('date' => date('Y-m-d'),'page' => 'IPL View');
			$count_data = array('date' => date('Y-m-d'),'today_count' => $today_count,'page' => 'IPL View');
			$note_counts = $this->Home_model->update_record('ipl_analytics',$count_data,$update_count_cond);
		}
		else
		{
			$today_count = 1;
			$count_data = array('date' => date('Y-m-d'),'today_count' => $today_count,'page' => 'IPL View');
			$note_counts = $this->Home_model->insert_record('ipl_analytics',$count_data);
			
		}
		

		$this->load->view('sports/ipl_view',$data);
		$this->load->view('footer');
	}

	function ipllive($match_id=null)
	{
	    date_default_timezone_set("Asia/Kolkata");		

        $batting_cond = "match_id IN (".$match_id.")";
	    $batting_score = $this->Home_model->get_result('ipl_bat_scorecard',$batting_cond); 
	    
	    $ipl_matches = $this->Home_model->get_result('ipl_matches');  
		
	    
	    $live_teams = [];
	    foreach($batting_score as $bat)
	    {
	        $live_teams[] = $bat['team'];
	    }
	    $live_teams = array_values(array_unique($live_teams));
	    
	    for($x = 0;$x < count($live_teams);$x++)
	    {
	        $bat_scorecard_cond = "match_id IN (".$match_id.") AND team = '".$live_teams[$x]."'";
	        $bat_score_card[] = $this->Home_model->get_result('ipl_bat_scorecard',$bat_scorecard_cond); 
	        
	        $bowl_scorecard_cond = "match_id IN (".$match_id.") AND team = '".$live_teams[$x]."'";
        	$bowl_score_card[] = $this->Home_model->get_result('ipl_bowl_scorecard',$bowl_scorecard_cond);  
	    }
	    

	    // $live_score_cond = "iss.match_id IN (".$match_id.") AND active_team = 'SAF 1ST'";
	    $live_score_cond = "iss.match_id IN (".$match_id.")";
	    $live_score_data = $this->Home_model->get_ipl_live_score($live_score_cond); 
	    
	    $bat_summary_cond = "iss.match_id IN (".$match_id.")";
	    $bat_summary_result = $this->Home_model->get_ipl_live_score($bat_summary_cond,'ALL'); 

	    $data['bat_score_card'] = $bat_score_card;
	    $data['bat_summary_result'] = $bat_summary_result;
	    $data['bowl_score_card'] = $bowl_score_card;
	    $data['live_score_data'] = $live_score_data;
	    $data['ipl_matches'] = $ipl_matches;
	    


        $count_cond = array('date' => date('Y-m-d'),'page' => 'IPL Live');
	    $count_result = $this->Home_model->get_result('ipl_analytics',$count_cond,'single'); 
	      
      	if(count($count_result) > 0)
		{
			$today_count = $count_result['today_count'] + 1;
			$update_count_cond = array('date' => date('Y-m-d'),'page' => 'IPL Live');
			$count_data = array('date' => date('Y-m-d'),'today_count' => $today_count,'page' => 'IPL Live');
			$note_counts = $this->Home_model->update_record('ipl_analytics',$count_data,$update_count_cond);
		}
		else
		{
			$today_count = 1;
			$count_data = array('date' => date('Y-m-d'),'today_count' => $today_count,'page' => 'IPL Live');
			$note_counts = $this->Home_model->insert_record('ipl_analytics',$count_data);
			
		}
		
		$this->load->view('sports/ipl_live',$data);
		$this->load->view('footer');
	}
	
	function remove_notes()
	{
		$this->session->sess_destroy();
		header("Location: ".Base_path);
	}

	function add_booking()
	{
		$cat_ref_id = $this->input->post('id');
		$cat_type = $this->input->post('type');

		$category_cond = "category_table_name = '".$cat_type."'";
	    $category_id_val = $this->Home_model->get_result('category',$category_cond,'single');

		$cat_id = $category_id_val['cat_id'];

		$book_date = $this->input->post('book_date');
		$person_name = $this->input->post('person_name');
		$person_mobile_no = $this->input->post('person_mobile_no');
		
		$booking_data = array('cat_id' => $cat_id,'cat_ref_id' => $cat_ref_id,'booking_date' => $book_date,'user_type' => 'user','active' => 0,'person_name' => $person_name,'conatct_no' => $person_mobile_no);
		
		$cond = array('cat_id' => $cat_id,'cat_ref_id' => $cat_ref_id,'booking_date' => $book_date,'active' => 1);
		$is_exists = $this->Home_model->get_result('bookings',$cond,'single'); 
		if(count($is_exists) > 0)
		{
			echo '2';
		}
		else
		{
			$booking = $this->Home_model->insert_record('bookings',$booking_data);
			echo '1';
		}

		
	}

	function category_cities()
	{
		$type = $this->input->post('type');
		$function = 'get_'.$type.'_cities';
		$cities = $this->Home_model->$function();  
		print_r(json_encode($cities));
	}



	function gold_rate_today()
	{
		$cities = array('india','madurai','coimbatore','chennai');
        date_default_timezone_set("Asia/Kolkata");
		for($a = 0; $a < count($cities); $a++)
		{
			if($cities[$a] == 'india')
		    {
		        $html = file_get_contents('https://www.goodreturns.in/gold-rates/#Today+24+Carat+Gold+Rate+Per+Gram+in+'.ucfirst($cities[$a]).'+%28INR%29');
		    }
		    else
		    {
		        $html = file_get_contents('https://www.goodreturns.in/gold-rates/'.$cities[$a].'.html#Today+24+Carat+Gold+Rate+Per+Gram+in+'.ucfirst($cities[$a]).'+%28INR%29');
		    }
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

						$cond = array('date' => $date,'gram	' => $gram,'carat' => $carat,'region' => trim($cities[$a]));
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
        date_default_timezone_set("Asia/Kolkata");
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

						$cond = array('date' => $date,'gram	' => $gram,'region' => trim($cities[$a]));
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
        date_default_timezone_set("Asia/Kolkata");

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

					$cond = array('date' => $date,'region' => trim($val[0]));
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
        date_default_timezone_set("Asia/Kolkata");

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

					$cond = array('date' => $date,'region' => trim($val[0]));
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
        date_default_timezone_set("Asia/Kolkata");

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
		$cond = array('date' => $date,'current' => trim($sensex_array[3]));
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
        date_default_timezone_set("Asia/Kolkata");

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
		$cond = array('date' => $date,'current' => trim($nifty_array[3]));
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


	function news_today()
	{

		// INDIAN EXPRESS //
        date_default_timezone_set("Asia/Kolkata");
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

	public function customer_enquiry_register($type = null)
	{

		$this->load->library('form_validation');
		$this->form_validation->set_rules('cust_name', 'Customer Name', 'required');
		//$this->form_validation->set_rules('cust_email', 'Customer Email', 'required|valid_email');
		$this->form_validation->set_rules('cust_mob_no', 'Customer Mobile No', 'required|regex_match[/^[0-9]{10}$/]');
		//$this->form_validation->set_rules('enquiry_desc', 'Enquiry', 'required');
		if ($this->form_validation->run() == FALSE) { 
	    	 $message= '<div class="text-danger"><ul>';
				$message.= validation_errors();
				$message.= '</ul></div>';
				echo '0| ' .$message;
	     } 
	     else 
	     { 

			$customer_data = $_POST;

			$customer_data_details = ['cust_name'=>$customer_data['cust_name'],'cust_mobile_no'=>$customer_data['cust_mob_no'],'cust_email'=>$customer_data['cust_email'],'enquiry_desc'=>$customer_data['enquiry_desc'],'enquiry_status' => 'pending'];
			$customer = $this->Home_model->insert_record('customer_enquiry',$customer_data_details);
			
			
			$this->load->library('email');
    
    		//SMTP & mail configuration
    		$config = array(
    		    'protocol'  => 'smtp',
    		    'smtp_host' => 'tcp://smtp.hostinger.in',
    		    'smtp_port' => 587,
    		    'smtp_user' => 'info@seemore.in',
    		    'smtp_pass' => 'dveCGuH8kU$',
    		    'mailtype'  => 'html',
    		    'charset'   => 'utf-8'
    		);
    		$this->email->initialize($config);
    		$this->email->set_mailtype("html");
    		$this->email->set_newline("\r\n");
    
    		//Email content
    		$name = $customer_data['cust_name'];
    		$email = $customer_data['cust_email'];
    		$subject = $customer_data['enquiry_desc'];
    		$message = $customer_data['enquiry_desc'];
    
    		if($name != '' && $message != '')
    		{
    			$htmlContent = '<h1>Customer Enquiry Details</h1>';
    			$htmlContent .= '<h3>Name : '.$name.'</h3>';
    			$htmlContent .= '<h3>Email : '.$email.'</h3>';
    			$htmlContent .= '<h3>Subject : '.$subject.'</h3>';
    			$htmlContent .= '<h3>Message : '.$message.'</h3>';
    
    			$this->email->to('info@seemore.in');
    			$this->email->from('info@seemore.in','SeeMore Customer Enquiry');
    			$this->email->subject('SeeMore Customer Enquiry');
    			$this->email->message($htmlContent);
    
    			//Send email
    			$this->email->send();
    		}
    		
			if(isset($customer))
			{
				echo '1| Thanks For your Enquiry. Will contact you soon.';
			}
			else
			{
				echo '1| Customer Enquiry Added Failed ';
			}
		}
	}

	public function customer_request_register($type = null)
	{

		$this->load->library('form_validation');
		$this->form_validation->set_rules('cust_name', 'Customer Name', 'required');
		//$this->form_validation->set_rules('cust_email', 'Customer Email', 'required|valid_email');
		$this->form_validation->set_rules('cust_mob_no', 'Customer Mobile No', 'required|regex_match[/^[0-9]{10}$/]');
		$this->form_validation->set_rules('enquiry_desc', 'Enquiry', 'required');
		if ($this->form_validation->run() == FALSE) { 
	    	 $message= '<div class="text-danger"><ul>';
				$message.= validation_errors();
				$message.= '</ul></div>';
				echo '0| ' .$message;
	     } 
	     else 
	     { 

			$customer_data = $_POST;

			$customer_data_details = ['cust_name'=>$customer_data['cust_name'],'cust_mobile_no'=>$customer_data['cust_mob_no'],'cust_email'=>$customer_data['cust_email'],'enquiry_desc'=>$customer_data['enquiry_desc'],'cust_address' => $customer_data['cust_address'],'cat_id' => $customer_data['cat_id'],'cat_city_alias' => $customer_data['cust_city_name'],'cat_city_name' => $customer_data['cust_city_name']];
			$customer = $this->Home_model->insert_record('customer_request',$customer_data_details);
			if(isset($customer))
			{
				echo '1| Thanks For your Request. Will contact you soon.';
			}
			else
			{
				echo '1| Customer Request Added Failed ';
			}
		}
	}

	function build_sitemaps()
	{
		$html = file_get_contents('https://www.seemore.in/sitemap.xml');
		$doc = DOMDocument::loadHTML($html);
        date_default_timezone_set("Asia/Kolkata");
        $file_name = 'sitemap.xml';
		$xpath = new DOMXPath($doc);

		$query = "//loc";
		$entries = $xpath->query($query);
		$date = date('Y-m-d');
		$map = '<urlset xmlns="https://www.sitemaps.org/schemas/sitemap/0.9">';

		foreach ($entries as $entry) {
			if($entry->nodeValue)
			{
				$map .= "\t\t<url>\n\t\t\t<loc>$entry->nodeValue</loc>\n";
				$map .= "\t\t\t<lastmod>$date</lastmod>\n";
				$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
				$map .= "\t\t\t<priority>0.8</priority>\n";
				$map .= "\t\t</url>\n\n";
				
			}
			
		}

		$map .= '</urlset>';

		$fh = fopen($file_name, 'w');
        fwrite($fh, $map);
        fclose($fh);

	}



	/* Crone Ends */


	function customer_enquiry()
	{
		$this->load->library('email');

		//SMTP & mail configuration
		$config = array(
		    'protocol'  => 'smtp',
		    'smtp_host' => 'tcp://smtp.hostinger.in',
		    'smtp_port' => 587,
		    'smtp_user' => 'info@seemore.in',
		    'smtp_pass' => 'dveCGuH8kU$',
		    'mailtype'  => 'html',
		    'charset'   => 'utf-8'
		);
		$this->email->initialize($config);
		$this->email->set_mailtype("html");
		$this->email->set_newline("\r\n");

		//Email content
		$name = $this->input->post('customer_name');
		$email = $this->input->post('customer_email');
		$subject = $this->input->post('subject');
		$message = $this->input->post('message');

		if($name != '' && $message != '')
		{
			$htmlContent = '<h1>Customer Enquiry Details</h1>';
			$htmlContent .= '<h3>Name : '.$name.'</h3>';
			$htmlContent .= '<h3>Email : '.$email.'</h3>';
			$htmlContent .= '<h3>Subject : '.$subject.'</h3>';
			$htmlContent .= '<h3>Message : '.$message.'</h3>';

			$this->email->to('info@seemore.in');
			$this->email->from('info@seemore.in','SeeMore Customer Enquiry');
			$this->email->subject('SeeMore Customer Enquiry');
			$this->email->message($htmlContent);

			//Send email
			$this->email->send();
		}
		echo 1;
		
	}

	function test_email()
	{
		$this->load->library('email');

		//SMTP & mail configuration
		$config = array(
		    'protocol'  => 'smtp',
		    'smtp_host' => 'tcp://smtp.hostinger.in',
		    'smtp_port' => 587,
		    'smtp_user' => 'info@seemore.in',
		    'smtp_pass' => 'dveCGuH8kU$',
		    'mailtype'  => 'html',
		    'charset'   => 'utf-8'
		);
		$this->email->initialize($config);
		$this->email->set_mailtype("html");
		$this->email->set_newline("\r\n");

		//Email content
		//$htmlContent = '<h1>Sending email via SMTP server</h1>';
		//$htmlContent .= '<p>This email has sent via SMTP server from CodeIgniter application.</p>';

       $htmlContent = '<!DOCTYPE html>
						<html lang="en">
						  <head>
						    <meta charset="utf-8">
						    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
						    <meta name="description" content="">
						    <meta name="author" content="">

						    <title>Pricing List</title>
						    <link href="https://fonts.googleapis.com/css?family=Roboto+Condensed:300,300i,400,400i,700,700i" rel="stylesheet">
						    <link href="<?php echo Base_path;?>assets/css/bootstrap/bootstrap.min.css" rel="stylesheet">
						    <link rel="stylesheet" href="<?php echo Base_path;?>assets/font-awesome-4.7.0/css/font-awesome.min.css">
						    <link rel="stylesheet" href="<?php echo Base_path;?>assets/css/animate/animate.min.css">
						    <link rel="stylesheet" href="<?php echo Base_path;?>assets/css/owl-carousel/owl.carousel.min.css">
						    <link rel="stylesheet" href="<?php echo Base_path;?>assets/css/owl-carousel/owl.theme.default.min.css">
						    <link rel="stylesheet" href="<?php echo Base_path;?>assets/css/fullcalendar.min.css">
						    <link rel="stylesheet" href="<?php echo Base_path;?>assets/css/semantic.min.css">
						    <link rel="stylesheet" href="<?php echo Base_path;?>assets/css/seemore.min.css">
						    <link rel="stylesheet" href="<?php echo Base_path;?>assets/css/mobiscroll.jquery.min.css">
						    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.10/css/select2.min.css" rel="stylesheet"/>
						    <!-- <link href="https://cdn.datatables.net/1.11.4/css/jquery.dataTables.min.css" rel="stylesheet"/> -->
						    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css"/>
						    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/rowreorder/1.2.8/css/rowReorder.dataTables.min.css"/>
						    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.3.0/css/responsive.dataTables.min.css"/>
						     
						  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-typeahead/2.11.2/jquery.typeahead.min.css"/>

						    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
						    <link rel="shortcut icon" href="<?php echo Base_path;?>assets/img/favicon.ico" />

						    <!-- Global Stylesheets -->
						    <link href="https://fonts.googleapis.com/css?family=Roboto+Condensed:300,300i,400,400i,700,700i" rel="stylesheet">
						    <link href="css/bootstrap/bootstrap.min.css" rel="stylesheet">
						    <link rel="stylesheet" href="font-awesome-4.7.0/css/font-awesome.min.css">
						    <link rel="stylesheet" href="css/animate/animate.min.css">
						    <link rel="stylesheet" href="css/owl-carousel/owl.carousel.min.css">
						    <link rel="stylesheet" href="css/owl-carousel/owl.theme.default.min.css">
						    <link rel="stylesheet" href="css/style.css">


						    <!-- Core Stylesheets -->
						    <link rel="stylesheet" href="css/pricing.css"> 
						  </head>

						  <body id="page-top">
						    <section id="price">  
						        <div class="container">
						            <span style="font-size:x-large;"> Thank you for contacting us.
						            <br><br><br> 
						            We appreciate your interest in our services and are happy to provide you with a quote.</span>
						            <br><br><br>
						                
						            <div class="row">
						                <table class="table table-bordered">
						                	<thead>
						                		<tr>
						                			<td style="padding: 8px;line-height: 1.42857143;vertical-align: top;border: 1px solid #333;width:150px;text-align:center"><h3>Standard<h3></td>
						                			<td style="padding: 8px;line-height: 1.42857143;vertical-align: top;border: 1px solid #333;width:150px;text-align:center"><h3>Business</h3></td>
						                			<td style="padding: 8px;line-height: 1.42857143;vertical-align: top;border: 1px solid #333;width:150px;text-align:center"><h3>Premium</h3></td>
						                		</tr>
						                	</thead>
						                	<tbody>
						                		<tr>
						                			<td style="padding: 8px;line-height: 1.42857143;vertical-align: top;border: 1px solid #333;width:150px;text-align:center"><h3>₹ 499 / Per Year</h3></td>
						                			<td style="padding: 8px;line-height: 1.42857143;vertical-align: top;border: 1px solid #333;width:150px;text-align:center"><h3>₹ 999 / Per Year</h3></td>
						                			<td style="padding: 8px;line-height: 1.42857143;vertical-align: top;border: 1px solid #333;width:150px;text-align:center"><h3>₹ 1999 / Per Year</h3></td>
						                		</tr>
						                	</tbody>
						                </table
						            </div>
						            <br><br>
						            <a href="https://www.seemore.in/pricing">Click Here to Join With Us</a>
						            <br><br>
						             <span style="font-size:large;">
						            Thank you for choosing us, and we look forward to serving you in the future.
						            <br><br>
						            Best regards,
						            <br>
						            Seemore.in
						            </span>
						        </div>
						    </section>
						  </body>
						</html>
						';

		$this->email->to('info@seemore.in');
		$this->email->from('info@seemore.in','Seemore.in');
		$this->email->subject('Seemore.in - Thank you for choosing us');
		$this->email->message($htmlContent);

		//Send email
		$this->email->send();
	}
	
	function test_crone()
	{
	    date_default_timezone_set("Asia/Kolkata");
		$date = date("Y-m-d");
	    $news_data = ['news_title' => 'Test','news_desc' => 'Test', 'created' => $date];
		$news = $this->Home_model->insert_record('news',$news_data);
	}
	
	function covid_centers()
	{
		date_default_timezone_set("Asia/Kolkata");
		$date = date("Y-m-d");

		$html = file_get_contents('https://covid.icmr.org.in/index.php/testing-facilities#22.3825880/117.8822900/0');
		$doc = DOMDocument::loadHTML($html);

		$xpath = new DOMXPath($doc);
		$news_title_array = array();
		$news_desc_array = array();
		

		$query = "div[@class='hs-place-summary']/h3";
		$entries = $xpath->query($query);
		print_r($entries);

		// foreach ($entries as $entry) {
		// 	$news_title = $entry->nodeValue;
		// 	array_push($news_title_array, $news_title);
		// }
	}

	function export_mla_list()
	{
				
		$row = 2;
		if (($handle = fopen("mla_list_2021.csv", "r")) !== FALSE) {
		    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
		        $num = count($data);
		        $row++;
		       // print_r($data);
		            echo '<br>';
		        for ($c=0; $c < $num; $c++) {
		            //echo $data[$c] . "<br />\n";


		           
		            $party = $data[3];
		            $name = $data[2];
		            $location = $data[1];
			    	//$profile_img = 'mla/'.$img[1];
			    	//$cond = array('pol_info_id' => $mlas['pol_info_id']);
			    	//$mla_data = array('party' => $data[4],'email' => $data[5],'profile_img' => $profile_img);
			    	
			    	//$mlas = $this->Home_model->insert_record('politics_information',$mla_data,$cond);	

		        }
		        if($data[0] < 10)
		        {
		        	$profile_img = 'mla/2021-2026/00'.$data[0].'.jpg';	
		        }
		        else if($data[0] < 100)
		        {
		        	$profile_img = 'mla/2021-2026/0'.$data[0].'.jpg';	
		        }
		        else
		        {
		        	$profile_img = 'mla/2021-2026/'.$data[0].'.jpg';
		        }
		         $mla_data = array('party' => $party,'name' => $name,'location' => $location,'profile_img' => $profile_img);
		         $mlas = $this->Home_model->insert_record('politics_information',$mla_data);	
		    }
		    fclose($handle);
		}
	}

	function export_mla_lists()
	{
		if (($handle = fopen("./uploads/collectors.csv", "r")) !== FALSE) {
		  while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
		    $num = count($data);
		   // echo "<p> $num fields in line $row: <br /></p>\n";
		    $row++;

		     
		  	 $result = $data[0];
		  	 $res = explode('@',$result);

		  	 $city = trim($res[1]);
		  	 $collector_name = trim($res[0]);
		  	 $info = str_replace("$"," ",$res[2]);
		  	 $information = $collector_name. ' '.$city.$info;

		  	 $mla_data = array('collector_name' => $collector_name,'city' => $city,'information' => $information,'year' => '2021-2026');
		  	 //$mlas = $this->Home_model->insert_record('tn_collectors',$mla_data);
		    // $cond = "location LIKE '%".$data[1]."%' AND year = '2021-2026'";
		    // $mlas = $this->Home_model->get_result('politics_information',$cond,'single');
		    // if(count($mlas) > 0)
		    // {
		    // 	$assets = $data[4];
		    // 	$cases = $data[5];
		    // 	$education = $data[6];
		    // 	$mla_cond = array('pol_info_id' => $mlas['pol_info_id']);
		    // 	$mla_data = array('assets' => $assets,'criminal_cases' => $cases,'qualification' => $education);

		    // 	echo $mlas['pol_info_id'].' -  ';
		    // 	echo '<pre>';
			   //  print_r($mla_data);
			   //  echo '</pre>';


		    // 	$mlas = $this->Home_model->update_record('politics_information',$mla_data,$mla_cond);	
		    // }
		    
		   
		  }
		}
	}

	function update_new_data()
	{
	    
	    $html = file_get_contents('https://www.healthfrog.in/chemists/medical-store/tamil-nadu/tirunelveli');
		$doc = DOMDocument::loadHTML($html);
		$xpath = new DOMXPath($doc);
		$query = "//div[@id='setrecord']/div/h3/a";
		$entries = $xpath->query($query);
		 print_r($entries);
		foreach ($entries as $entry) {
			 print_r($entry->nodeValue);
			$res = explode(',India', $entry->nodeValue);
			print_r($res);
			echo '<br><br>';

		}
		
		exit();

	    $columns = array('medical_id','alias','med_city_alias');
		$profile_data = $this->Home_model->get_selected_result('medicals',$columns);
	    $medicals_data = $this->Home_model->get_result('medicals');
	    foreach($medicals_data as $medical)
	    {
	        echo '<pre>';
	        print_r($medical['med_city_alias']);
    	       
    	    
            $html = file_get_contents('https://www.healthfrog.in/chemists/'.$medical['alias'].'-'.$medical['med_city_alias'].'-m4aafwkqp.html');
            echo 'https://www.healthfrog.in/chemists/'.$medical['alias'].'-'.$medical['med_city_alias'].'-m4aafwkqp.html';
            echo '<br>';
        	$doc = DOMDocument::loadHTML($html);
        	$xpath = new DOMXPath($doc);
        	$query = "//div[@class='listing detail']/p";
        	$entries = $xpath->query($query);
        	  print_r($entries);
        	  $i = 0;
        	  foreach ($entries as $entry) {
        	      if($i == 1)
        	      {
        	          
        	      $mobile_value = str_replace(' Edit','',$entry->nodeValue);
        	      $medical_contact_no = $mobile_value;
        	      echo $medical_contact_no;
        	      echo '<br>';
        	          
        	      }
        	      $i++;
        	  }
        	  $medical_id = $medical['medical_id'];
        	  $med_cond = array('medical_id' => $medical_id);
        	  $med_data = array('medical_contact_no' => $medical_contact_no);
        	  echo '<pre>';
        	  print_r($med_cond);
        	   echo '<pre>';
        	  print_r($med_data);
        	  //	$mlas = $this->Home_model->update_record('medicals',$med_data,$med_cond);
        	  die();
	    }
    	/*
    	$query1 = "//div[@class='map-wrap']/iframe";
    	$entries1 = $xpath->query($query1);
    	  print_r($entries1);
    	  $j = 0;
    	  foreach ($entries1 as $entry1) {
    	      echo '<pre>';
    	      print_r($entry1->attributes);
    	      $attributes = $entry1->attributes;
    	       foreach ($attributes as $att) {
    	           echo '<pre>';
    	             print_r($att);
    	       }
    	      //$mobile_value = str_replace(' Edit','',$entry->nodeValue);
    	      //$medical_contact_no = $mobile_value;
    	      //echo $medical_contact_no;
    	      //echo '<br>';
    	          
    	      $j++;
    	  }
		  */ 
		  exit();
		
		$html = file_get_contents('http://a2v.in/000/Carpenters/List-in-Tamilnadu.html');
		$doc = DOMDocument::loadHTML($html);
		$xpath = new DOMXPath($doc);
		$query = "//ul/li/a";
		$entries = $xpath->query($query);
		 // print_r($entries);
		$i = 1;
		foreach ($entries as $entry) {
			// print_r($entry->nodeValue);
			// $res = explode('IAS',$entry->nodeValue);
			$result = explode('-',$entry->nodeValue);
			print_r($result);
			echo '<br>';
			  echo $result[0].' | '.$result[1].' | '.$result[2].' | '.$result[3];
			  echo '<br>';

			   
			   $city_name = trim($result[0]);
			   $city_alias = str_replace(" ","-",strtolower($city_name));
			   if(preg_match('~[0-9]+~', $result[2]) ) 
			   {
			   		$address = '';
			   		$name = $result[1];
			   		$contact_no = $result[2];
			   		echo 'INside';
			   		echo '<br>';
			   }
			   else
			   {
			   		$address = $result[1];
			   		$name = $result[2];
			   		$contact_no = $result[3];
			   		echo 'OUtside';
			   		echo '<br>';
			   }	 
			  
			 
			$insert_data = array('carpenter' => trim($name),'city_name' => trim($city_name),'city_alias' => trim($city_alias),'carpenter_address' => trim($address),'carpenter_contact_no' => trim($contact_no));
			//$results = $this->Home_model->insert_record('carpenters',$insert_data);
			print_r($insert_data);


			echo $this->db->last_query();
			echo ';<br>';
			$i++;
		  // echo "Found: " . $entry->nodeValue->getAttribute("ul");
		}

		
	}


	function update_news()
	{
		
		$html = file_get_contents('https://tamil.news18.com/tamil-nadu/');
		$doc = DOMDocument::loadHTML($html);
		$xpath = new DOMXPath($doc);
		$query = "/div[@class='blog-list-blog']/a";
		$entries = $xpath->query($query);
		  print_r($entries);
		$i = 1;
		foreach ($entries as $entry) {
			// print_r($entry->nodeValue);
			// $res = explode('IAS',$entry->nodeValue);
			$result = explode('-',$entry->nodeValue);
			print_r($result);
			echo '<br>';
			  echo $result[0].' | '.$result[1].' | '.$result[2].' | '.$result[3];
			  echo '<br>';

			   
			   $city_name = trim($result[0]);
			   $city_alias = str_replace(" ","-",strtolower($city_name));
			   if(preg_match('~[0-9]+~', $result[2]) ) 
			   {
			   		$address = '';
			   		$name = $result[1];
			   		$contact_no = $result[2];
			   		echo 'INside';
			   		echo '<br>';
			   }
			   else
			   {
			   		$address = $result[1];
			   		$name = $result[2];
			   		$contact_no = $result[3];
			   		echo 'OUtside';
			   		echo '<br>';
			   }	 
			  
			 
			//$insert_data = array('carpenter' => trim($name),'city_name' => trim($city_name),'city_alias' => trim($city_alias),'carpenter_address' => trim($address),'carpenter_contact_no' => trim($contact_no));
			//$results = $this->Home_model->insert_record('carpenters',$insert_data);
			//print_r($insert_data);


			echo $this->db->last_query();
			echo ';<br>';
			$i++;
		  // echo "Found: " . $entry->nodeValue->getAttribute("ul");
		}

		
	}

	public function properties($city = null)
	{
		$data['common_cities'] = $this->Home_model->get_result('common_cities');
		$data['sub_category'] = 'Properties';
		$data['sub_category_url'] = Base_path.'properties';

		if($city != '')
		{
			$condition = array('city_alias' => $city);
		}
		$data['properties_list'] = $this->Home_model->get_properties($condition);
		$data['property_cities'] = $this->Home_model->get_properties_cities();

		if($city != '')
		{
			$data['prop_city_name'] = $data['properties_list'][0]['city_name'];

			$data['category_cities_url'] = Base_path.'properties-list-in-'.$city;
			$data['category_cities'] = 'Properties List in '.$data['properties_list'][0]['city_name'];
		}
		else
		{
			$data['category_cities_url'] = Base_path.'properties';
		}

		$data['common_cities'] = $this->Home_model->get_result('common_cities');
		
		$this->load->view('properties/properties_list',$data);
		$this->load->view('footer');
	}

	public function properties_view($city = null,$prop_alias=null)
	{
		$data['common_cities'] = $this->Home_model->get_result('common_cities');
		$data['sub_category'] = 'Properties';
		$data['sub_category_url'] = Base_path.'properties';

		if($city != '' && $prop_alias != '')
		{
			$condition = array('city_alias' => $city,'prop_alias' => $prop_alias);
		}
		$data['properties_list'] = $this->Home_model->get_properties($condition);
		

		if($city != '' && $prop_alias != '')
		{
			$data['prop_city_name'] = $data['properties_list'][0]['city_name'];

			$data['category_cities_url'] = Base_path.'properties-list-in-'.$city;
			$data['category_cities'] = 'Properties List in '.$data['properties_list'][0]['city_name'];
			$data['view_page_url'] = Base_path.'properties/'.$city.'/'.$prop_alias;
			$data['view_page'] = $data['properties_list'][0]['prop_name'];
			
		}

		$this->load->view('properties/properties_view',$data);
		$this->load->view('footer');
	}

	function getContact()
	{
		$prop_id = $this->input->post('prop_id');
		$mobile_no = $this->input->post('mobile_no');
		
		if($prop_id != '' && $mobile_no != '')
		{
			$prop_data = array('prop_id' => $prop_id,'mobile_no' => $mobile_no);
			$prop_contacts = $this->Home_model->insert_record('property_enquiry_contacts',$prop_data);
			echo 1;
		}

		
	}
		 
	function other_data()
	{
		date_default_timezone_set("Asia/Kolkata");
		$date = date("Y-m-d");

		$html = file_get_contents('https://c0dca492.caspio.com/dp/e11c700073938c9f009b401a9204?rnd=1664739596622');
		$doc = DOMDocument::loadHTML($html);
		$xpath = new DOMXPath($doc);
		$news_title_array = array();
		$news_desc_array = array();
		

		$query = "//div[@class='search-row_type']/h4/a";
		$entries = $xpath->query($query);
		echo '<pre>';
		print_r($doc);
	}

	
	public function construction()
	{
		$data['common_cities'] = $this->Home_model->get_result('common_cities');
		$date = date('Y-m-d');
		$cond = array('created' => $date);
		$data['news_list'] = $this->Home_model->get_result('news',$cond);
		$data['main_category'] = 'Construction';
		$data['main_category_url'] = Base_path.'construction';
		$this->load->view('construction/construction',$data);
		$this->load->view('footer');
	}

	public function construction_category_cities($category=null)
	{
		$data['common_cities'] = $this->Home_model->get_result('common_cities');
		$current_city = $this->session->userdata('current_city');
		if($current_city != '')
		{
			$com_city_cond = array('city_name' => $current_city);
			$current_city_data = $this->Home_model->get_result('common_cities',$com_city_cond,'single');
			$current_city = $current_city_data['city_alias'];
		}

		if($category == 'building_material_suppliers')
		{
			$data['main_category'] = 'Construction';
			$data['main_category_url'] = Base_path.'construction';
			$data['sub_category'] = 'Building Material Suppliers';
			$data['sub_category_url'] = Base_path.'building-material-suppliers';
			$data['building_material_suppliers_cities'] = $this->Home_model->get_building_material_suppliers_cities();

			if($current_city != '')
			{
			
				$condition = array('city_alias' => $current_city);
				$building_material_suppliers = $this->Home_model->get_result('building_material_suppliers',$condition);
				if(count($building_material_suppliers) > 0)
				{
					header("Location: ".Base_path.'building-material-suppliers-list-in-'.$current_city);
				}
				else
				{
					$this->session->unset_userdata('current_city');
					header("Location: ".Base_path.'building-material-suppliers');
				}
			}

				
		}
		else if($category == 'electricians')
		{
			$data['main_category'] = 'Construction';
			$data['main_category_url'] = Base_path.'construction';
			$data['sub_category'] = 'Electricians';
			$data['sub_category_url'] = Base_path.'electricians';
			$data['electricians_cities'] = $this->Home_model->get_electricians_cities();

			if($current_city != '')
			{
			
				$condition = array('elect_city_alias' => $current_city);
				$electricians = $this->Home_model->get_result('electricians',$condition);
				if(count($electricians) > 0)
				{
					header("Location: ".Base_path.'electricians-list-in-'.$current_city);
				}
				else
				{
					$this->session->unset_userdata('current_city');
					header("Location: ".Base_path.'electricians');
				}
			}
		}
		else if($category == 'painters')
		{
			$data['main_category'] = 'Construction';
			$data['main_category_url'] = Base_path.'construction';
			$data['sub_category'] = 'Painters';
			$data['sub_category_url'] = Base_path.'painters';
			$data['painters_cities'] = $this->Home_model->get_painters_cities();

			if($current_city != '')
			{
			
				$condition = array('city_alias' => $current_city);
				$painters = $this->Home_model->get_result('painters',$condition);
				if(count($painters) > 0)
				{
					header("Location: ".Base_path.'painters-list-in-'.$current_city);
				}
				else
				{
					$this->session->unset_userdata('current_city');
					header("Location: ".Base_path.'painters');
				}
			}
		}
		else if($category == 'plumbers')
		{
			$data['main_category'] = 'Construction';
			$data['main_category_url'] = Base_path.'construction';
			$data['sub_category'] = 'Plumbers';
			$data['sub_category_url'] = Base_path.'plumbers';
			$data['plumbers_cities'] = $this->Home_model->get_plumbers_cities();

			if($current_city != '')
			{
			
				$condition = array('plumb_city_alias' => $current_city);
				$plumbers = $this->Home_model->get_result('plumbers',$condition);
				if(count($plumbers) > 0)
				{
					header("Location: ".Base_path.'plumbers-list-in-'.$current_city);
				}
				else
				{
					$this->session->unset_userdata('current_city');
					header("Location: ".Base_path.'plumbers');
				}
			}
		}
		else if($category == 'building_design_planners')
		{
			$data['main_category'] = 'Construction';
			$data['main_category_url'] = Base_path.'construction';
			$data['sub_category'] = 'Building Design Planners';
			$data['sub_category_url'] = Base_path.'building-design-planners';
			$data['build_planners_cities'] = $this->Home_model->get_build_planners_cities();
			if($current_city != '')
			{
			
				$condition = array('city_alias' => $current_city);
				$build_planners = $this->Home_model->get_result('building_design_planners',$condition);
				if(count($build_planners) > 0)
				{
					header("Location: ".Base_path.'building-design-planners-list-in-'.$current_city);
				}
				else
				{
					$this->session->unset_userdata('current_city');
					header("Location: ".Base_path.'building-design-planners');
				}
			}
		}

		$data['category'] = $category;

		$this->load->view('construction/category_cities',$data);
		$this->load->view('footer');
	}

	public function construction_category($category=null,$city=null)
	{

		$data['common_cities'] = $this->Home_model->get_result('common_cities');

		$cat_cond = array('category_table_name' => $category);
		$category_data = $this->Home_model->get_result('category',$cat_cond);
		$current_category = str_replace('-in','',$category_data[0]['cat_view_url']);

		$current_category = $current_category;
		$data['current_category'] = $current_category;

		if($category == 'building_material_suppliers')
		{
			if($city != '')
			{
				$condition = array('city_alias' => $city);
				$orderby_cond = array('is_paid' => 'DESC');
				$data['building_material_suppliers'] = $this->Home_model->get_result('building_material_suppliers',$condition,null,'is_paid','DESC');
				if(empty($data['building_material_suppliers']))
				{
					$not_found = true;
				}
			}
			$cities = $data['building_material_suppliers'];
			$data['city_name'] = $cities[0]['city_name'];
			$data['city_alias'] = $cities[0]['city_alias'];

			$data['main_category'] = 'Construction';
			$data['main_category_url'] = Base_path.'construction';
			$data['sub_category'] = 'Building Material Suppliers';
			$data['sub_category_url'] = Base_path.'building-material-suppliers';
			$data['category_cities'] = 'Building Material Suppliers List In '.$cities[0]['city_name'];
			$data['category_cities_url'] = Base_path.'building-material-suppliers-list-in-'.$cities[0]['city_alias'];

			$cat_cond = ['category_table_name' => 'building_material_suppliers'];
			$selected = ['cat_id','category_table_name'];
			$category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
			$data['cat_id']	= $category_result[0]['cat_id'];
		}
		else if($category == 'electricians')
		{
			if($city != '')
			{
				$condition = array('elect_city_alias' => $city);
				$orderby_cond = array('is_paid' => 'DESC');
				$data['electricians'] = $this->Home_model->get_result('electricians',$condition,null,'is_paid','DESC');
				if(empty($data['electricians']))
				{
					$not_found = true;
				}
			}
			$cities = $data['electricians'];
			$data['city_name'] = $cities[0]['elect_city_name'];
			$data['city_alias'] = $cities[0]['elect_city_alias'];

			$data['main_category'] = 'Construction';
			$data['main_category_url'] = Base_path.'construction';
			$data['sub_category'] = 'Electricians';
			$data['sub_category_url'] = Base_path.'electricians';
			$data['category_cities'] = 'Electricians List In '.$cities[0]['elect_city_name'];
			$data['category_cities_url'] = Base_path.'electricians-list-in-'.$cities[0]['elect_city_alias'];

			$cat_cond = ['category_table_name' => 'electricians'];
			$selected = ['cat_id','category_table_name'];
			$category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
			$data['cat_id']	= $category_result[0]['cat_id'];
		}
		else if($category == 'painters')
		{
			if($city != '')
			{
				$condition = array('city_alias' => $city);
				$orderby_cond = array('is_paid' => 'DESC');
				$data['painters'] = $this->Home_model->get_result('painters',$condition,null,'is_paid','DESC');
				if(empty($data['painters']))
				{
					$not_found = true;
				}
			}
			$cities = $data['painters'];
			$data['city_name'] = $cities[0]['city_name'];
			$data['city_alias'] = $cities[0]['city_alias'];

			$data['main_category'] = 'Construction';
			$data['main_category_url'] = Base_path.'construction';
			$data['sub_category'] = 'Painters';
			$data['sub_category_url'] = Base_path.'painters';
			$data['category_cities'] = 'Painters List In '.$cities[0]['city_name'];
			$data['category_cities_url'] = Base_path.'painters-list-in-'.$cities[0]['city_alias'];

			$cat_cond = ['category_table_name' => 'painters'];
			$selected = ['cat_id','category_table_name'];
			$category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
			$data['cat_id']	= $category_result[0]['cat_id'];
		}
		else if($category == 'plumbers')
		{
			if($city != '')
			{
				$condition = array('plumb_city_alias' => $city);
				$orderby_cond = array('is_paid' => 'DESC');
				$data['plumbers'] = $this->Home_model->get_result('plumbers',$condition,null,'is_paid','DESC');
				if(empty($data['plumbers']))
				{
					$not_found = true;
				}
			}
			$cities = $data['plumbers'];
			$data['city_name'] = $cities[0]['plumb_city_name'];
			$data['city_alias'] = $cities[0]['plumb_city_alias'];

			$data['main_category'] = 'Construction';
			$data['main_category_url'] = Base_path.'construction';
			$data['sub_category'] = 'Plumbers';
			$data['sub_category_url'] = Base_path.'plumbers';
			$data['category_cities'] = 'Plumbers List In '.$cities[0]['plumb_city_name'];
			$data['category_cities_url'] = Base_path.'plumbers-list-in-'.$cities[0]['plumb_city_alias'];

			$cat_cond = ['category_table_name' => 'plumbers'];
			$selected = ['cat_id','category_table_name'];
			$category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
			$data['cat_id']	= $category_result[0]['cat_id'];
		}
		else if($category == 'building_design_planners')
		{
			if($city != '')
			{
				$condition = array('city_alias' => $city);
				$orderby_cond = array('is_paid' => 'DESC');
				$data['build_planners'] = $this->Home_model->get_result('building_design_planners',$condition,null,'is_paid','DESC');
				if(empty($data['build_planners']))
				{
					$not_found = true;
				}
			}
			$cities = $data['build_planners'];
			$data['city_name'] = $cities[0]['city_name'];
			$data['city_alias'] = $cities[0]['city_alias'];

			$data['main_category'] = 'Construction';
			$data['main_category_url'] = Base_path.'construction';
			$data['sub_category'] = 'Building Design Planners';
			$data['sub_category_url'] = Base_path.'building-design-planners';
			$data['category_cities'] = 'Building Design Planners List In '.$cities[0]['city_name'];
			$data['category_cities_url'] = Base_path.'building-design-planners-list-in-'.$cities[0]['city_alias'];

			$cat_cond = ['category_table_name' => 'building_design_planners'];
			$selected = ['cat_id','category_table_name'];
			$category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
			$data['cat_id']	= $category_result[0]['cat_id'];
		}

		$data['category'] = $category;
		$data['cat_id'] = $category_data[0]['cat_id'];

		if($not_found)
		{
			$this->load->view('404',$data);
			$this->load->view('footer');
		}
		else
		{
			$this->load->view('construction/category_result',$data);
			$this->load->view('footer');
		}
	}

	public function construction_category_view($category=null,$id=null,$city=null)
	{

		$data['common_cities'] = $this->Home_model->get_result('common_cities');

		$cat_cond = array('category_table_name' => $category);
		$category_data = $this->Home_model->get_result('category',$cat_cond);
		$current_category = str_replace('-in','',$category_data[0]['cat_view_url']);
		$data['category_id'] = $category_data[0]['cat_id'];
		$data['category_table_name'] = $category_data[0]['category_table_name'];
		$data['cat_ref_id'] = $category_data[0]['cat_ref_id'];

		$current_category = $current_category;
		$data['current_category'] = $current_category;

		$profile_id_data = explode('-',$id);
		$profile_id = $profile_id_data[0];
		$data['profile_id'] = $profile_id;
		$cat_gallery_cond = array('cat_id' => $category_data[0]['cat_id'],'profile_id' => $profile_id);
		$category_gallery_data = $this->Home_model->get_result('category_gallery',$cat_gallery_cond);
		$data['category_gallery'] = $category_gallery_data[0]['profile_image'];
		$data['category_gallery_path'] = Base_path.'admin/uploads/category/'.$category_data[0]['cat_id'].'/'.$profile_id;
		

		if($category == 'building_material_suppliers')
		{

			if($city != '' && $id != '')
			{
				$ids = explode('-',$id);
				$id = $ids[0];
				$condition = array('city_alias' => $city,'build_sup_id' => $id);
				$data['building_material_suppliers'] = $this->Home_model->get_result('building_material_suppliers',$condition,'single');
				$building_material_suppliers_condition = "city_alias = '".$city."' AND build_sup_id != ".$id;
				$data['city_building_material_suppliers'] = $this->Home_model->get_result('building_material_suppliers',$building_material_suppliers_condition);
				if(empty($data['building_material_suppliers']))
				{
					$not_found = true;
				}
				
				$city_condition = "city_alias != '".$city."'";
				$data['cities'] = $this->Home_model->get_building_material_suppliers_cities($city_condition);
				$elect_city_condition = "elect_city_alias = '".$city."'";
				$data['electricians'] = $this->Home_model->get_result('electricians',$elect_city_condition);
				$painters_city_condition = "city_alias = '".$city."'";
				$data['painters'] = $this->Home_model->get_result('painters',$painters_city_condition);
				$plumbers_city_condition = "plumb_city_alias = '".$city."'";
				$data['plumbers'] = $this->Home_model->get_result('plumbers',$plumbers_city_condition);

				$data['main_category'] = 'Construction';
				$data['main_category_url'] = Base_path.'construction';
				$data['sub_category'] = 'Building Material Suppliers';
				$data['sub_category_url'] = Base_path.'building-material-suppliers';
				$data['category_cities'] = 'Building Material Suppliers List In '.$city;
				$data['category_cities_url'] = Base_path.'building-material-suppliers-list-in-'.$city;
				$data['view_page'] = $build_material_supplier;
				$data['view_page_url'] = Base_path.$data['building_material_suppliers']['build_sup_id'].'-'.$data['building_material_suppliers']['alias'].'-building-material-suppliers-in-'.$city;
				$data['category'] = $category;


				$data['category_icon'] = 'fa-building';
				$data['category_title'] = $data['building_material_suppliers']['build_material_supplier'];
				$data['category_city_name'] = $data['building_material_suppliers']['city_name'];
				$data['category_city_alias'] = $data['building_material_suppliers']['city_alias'];
				$data['category_address'] = $data['building_material_suppliers']['supplier_address'];
				$data['category_contact'] = $data['building_material_suppliers']['supplier_contact_no'];
				
				$data['profile_image'] = Base_path.'assets/img/seemore_images/building_material_suppliers.png';
				$noted_building_suppliers = ltrim($this->session->userdata('building_suppliers'), ','); 
				if(strpos($noted_building_suppliers, $id) !== false)
                {
					$data['category_noted'] = 	1;
				}
				else
				{
					$data['category_noted'] = 	0;
				}	
				
				$data['is_paid'] = $data['building_material_suppliers']['is_paid'];
				$data['lat'] = $data['building_material_suppliers']['lat'];
				$data['lang'] = $data['building_material_suppliers']['lang'];
				$cat_id 	  =	$category_data[0]['cat_id'];
				$cat_ref_id	  =	$id;
				$profile_data = $this->Home_model->profile_count($cat_id,$cat_ref_id);
				if(isset($profile_data))
				{
					$profile_count	=	$profile_data->count;
					if($profile_count < 100)
					{
						$profile_count = $profile_count * 12;
					}
					else
					{
						$profile_count = $profile_count	* 6;
					}
				}
				else
				{
					$profile_count = substr(str_shuffle("0123456789"), 0, 3);
				}

				$data['profile_count']	= $profile_count;
				$data['category_notes_name'] = 'building_suppliers';
				$data['category_view_id'] = $id;

			}
		}
		else if($category == 'electricians')
		{
			if($city != '' && $id != '')
			{
				$ids = explode('-',$id);
				$id = $ids[0];
				$condition = array('elect_city_alias' => $city,'electrician_id' => $id);
				$data['electricians'] = $this->Home_model->get_result('electricians',$condition,'single');
				if(empty($data['electricians']))
				{
					$not_found = true;
				}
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

				$data['main_category'] = 'Construction';
				$data['main_category_url'] = Base_path.'construction';
				$data['sub_category'] = 'Electricians';
				$data['sub_category_url'] = Base_path.'electricians';
				$data['category_cities'] = 'Electricians List In '.$city;
				$data['category_cities_url'] = Base_path.'electricians-list-in-'.$city;
				$data['view_page'] = $electrician;
				$data['view_page_url'] = Base_path.$data['electricians']['electrician_id'].'-'.$data['electricians']['alias'].'-electricians-in-'.$city;

				$data['category'] = $category;
				$data['category_icon'] = 'fa-lightbulb-o';
				$data['category_title'] = $data['electricians']['electrician'];
				$data['category_city_name'] = $data['electricians']['elect_city_name'];
				$data['category_city_alias'] = $data['electricians']['elect_city_alias'];
				$data['category_address'] = $data['electricians']['elect_address'];
				$data['category_contact'] = $data['electricians']['elect_mobile_no'];
				$data['profile_image'] = Base_path.'assets/img/seemore_images/electrician.png';
				$noted_electricians = ltrim($this->session->userdata('electricians'), ','); 
				if(strpos($noted_electricians, $id) !== false)
                {
					$data['category_noted'] = 	1;
				}
				else
				{
					$data['category_noted'] = 	0;
				}	
				
				$data['is_paid'] = $data['electricians']['is_paid'];
				$data['lat'] = $data['electricians']['lat'];
				$data['lang'] = $data['electricians']['lang'];
				$cat_id 	  =	$category_data[0]['cat_id'];
				$cat_ref_id	  =	$id;
				$profile_data = $this->Home_model->profile_count($cat_id,$cat_ref_id);
				if(isset($profile_data))
				{
					$profile_count	=	$profile_data->count;
					if($profile_count < 100)
					{
						$profile_count = $profile_count * 12;
					}
					else
					{
						$profile_count = $profile_count	* 6;
					}
				}
				else
				{
					$profile_count = substr(str_shuffle("0123456789"), 0, 3);
				}

				$data['profile_count']	= $profile_count;
				$data['category_notes_name'] = 'electricians';
				$data['category_view_id'] = $id;
			}
		}
		else if($category == 'painters')
		{
			if($city != '' && $id != '')
			{
				$ids = explode('-',$id);
				$id = $ids[0];
				$condition = array('city_alias' => $city,'painter_id' => $id);
				$data['painters'] = $this->Home_model->get_result('painters',$condition,'single');
				if(empty($data['painters']))
				{
					$not_found = true;
				}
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

				$data['main_category'] = 'Construction';
				$data['main_category_url'] = Base_path.'construction';
				$data['sub_category'] = 'Painters';
				$data['sub_category_url'] = Base_path.'painters';
				$data['category_cities'] = 'Painters List In '.$city;
				$data['category_cities_url'] = Base_path.'painters-list-in-'.$city;
				$data['view_page'] = $painters;
				$data['view_page_url'] = Base_path.$data['painters']['painter_id'].'-'.$data['painters']['alias'].'-painters-in-'.$city;

				$data['category'] = $category;
				$data['category_icon'] = 'fa-paint-brush';
				$data['category_title'] = $data['painters']['painter'];
				$data['category_city_name'] = $data['painters']['city_name'];
				$data['category_city_alias'] = $data['painters']['city_alias'];
				$data['category_address'] = $data['painters']['painter_address'];
				$data['category_contact'] = $data['painters']['painter_contact_no'];
				$data['profile_image'] = Base_path.'assets/img/seemore_images/painters.png';
				$noted_painters = ltrim($this->session->userdata('painters'), ','); 
				if(strpos($noted_painters, $id) !== false)
                {
					$data['category_noted'] = 	1;
				}
				else
				{
					$data['category_noted'] = 	0;
				}	
				
				$data['is_paid'] = $data['painters']['is_paid'];
				$data['lat'] = $data['painters']['lat'];
				$data['lang'] = $data['painters']['lang'];
				$cat_id 	  =	$category_data[0]['cat_id'];
				$cat_ref_id	  =	$id;
				$profile_data = $this->Home_model->profile_count($cat_id,$cat_ref_id);
				if(isset($profile_data))
				{
					$profile_count	=	$profile_data->count;
					if($profile_count < 100)
					{
						$profile_count = $profile_count * 12;
					}
					else
					{
						$profile_count = $profile_count	* 6;
					}
				}
				else
				{
					$profile_count = substr(str_shuffle("0123456789"), 0, 3);
				}

				$data['profile_count']	= $profile_count;
				$data['category_notes_name'] = 'painters';
				$data['category_view_id'] = $id;

			}
		}
		else if($category == 'plumbers')
		{
			if($city != '' && $id != '')
			{
				$ids = explode('-',$id);
				$id = $ids[0];
				$condition = array('plumb_city_alias' => $city,'plumber_id' => $id);
				$data['plumbers'] = $this->Home_model->get_result('plumbers',$condition,'single');
				if(empty($data['plumbers']))
				{
					$not_found = true;
				}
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

				$data['main_category'] = 'Construction';
				$data['main_category_url'] = Base_path.'construction';
				$data['sub_category'] = 'Plumbers';
				$data['sub_category_url'] = Base_path.'plumbers';
				$data['category_cities'] = 'Plumbers List In '.$city;
				$data['category_cities_url'] = Base_path.'plumbers-list-in-'.$city;
				$data['view_page'] = $plumbers;
				$data['view_page_url'] = Base_path.$data['plumbers']['plumber_id'].'-'.$data['plumbers']['alias'].'-plumbers-in-'.$city;

				$data['category'] = $category;
				$data['category_icon'] = 'fa-bath';
				$data['category_title'] = $data['plumbers']['plumber'];
				$data['category_city_name'] = $data['plumbers']['plumb_city_name'];
				$data['category_city_alias'] = $data['plumbers']['plumb_city_alias'];
				$data['category_address'] = $data['plumbers']['plumb_address'];
				$data['category_contact'] = $data['plumbers']['plumb_mobile_no'];
				$data['profile_image'] = Base_path.'assets/img/seemore_images/plumber_1.png';
				$noted_plumbers = ltrim($this->session->userdata('plumbers'), ','); 
				if(strpos($noted_plumbers, $id) !== false)
                {
					$data['category_noted'] = 	1;
				}
				else
				{
					$data['category_noted'] = 	0;
				}		
				
				$data['is_paid'] = $data['plumbers']['is_paid'];
				$data['lat'] = $data['plumbers']['lat'];
				$data['lang'] = $data['plumbers']['lang'];
				$cat_id 	  =	$category_data[0]['cat_id'];
				$cat_ref_id	  =	$id;
				$profile_data = $this->Home_model->profile_count($cat_id,$cat_ref_id);
				if(isset($profile_data))
				{
					$profile_count	=	$profile_data->count;
					if($profile_count < 100)
					{
						$profile_count = $profile_count * 12;
					}
					else
					{
						$profile_count = $profile_count	* 6;
					}
				}
				else
				{
					$profile_count = substr(str_shuffle("0123456789"), 0, 3);
				}

				$data['profile_count']	= $profile_count;
				$data['category_notes_name'] = 'plumbers';
				$data['category_view_id'] = $id;
			}
		}
		else if($category == 'building_design_planners')
		{
			if($city != '' && $id != '')
			{
				$ids = explode('-',$id);
				$id = $ids[0];
				$condition = array('city_alias' => $city,'build_plan_id' => $id);
				$data['build_planners'] = $this->Home_model->get_result('building_design_planners',$condition,'single');
				if(empty($data['build_planners']))
				{
					$not_found = true;
				}
				$planner_condition = "city_alias = '".$city."' AND build_plan_id != ".$id;
				$data['city_planners'] = $this->Home_model->get_result('building_design_planners',$planner_condition);
				$city_condition = "city_alias != '".$city."'";
				$data['cities'] = $this->Home_model->get_build_planners_cities($city_condition);
				$build_city_condition = "city_alias = '".$city."'";
				$data['building_material_suppliers'] = $this->Home_model->get_result('building_material_suppliers',$build_city_condition);
				$elect_city_condition = "elect_city_alias = '".$city."'";
				$data['electricians'] = $this->Home_model->get_result('electricians',$elect_city_condition);
				$painters_city_condition = "city_alias = '".$city."'";
				$data['painters'] = $this->Home_model->get_result('painters',$painters_city_condition);
				$plumbers_city_condition = "plumb_city_alias = '".$city."'";
				$data['plumbers'] = $this->Home_model->get_result('plumbers',$plumbers_city_condition);

				$data['main_category'] = 'Construction';
				$data['main_category_url'] = Base_path.'construction';
				$data['sub_category'] = 'Building Design Planners';
				$data['sub_category_url'] = Base_path.'building-design-planners';
				$data['category_cities'] = 'Building Design Planners List In '.$city;
				$data['category_cities_url'] = Base_path.'building-design-planners-list-in-'.$city;
				$data['view_page'] = $plumbers;
				$data['view_page_url'] = Base_path.$data['build_planners']['build_plan_id'].'-'.$data['build_planners']['alias'].'-building-design-planners-in-'.$city;

				$data['category'] = $category;
				$data['category_icon'] = 'fa-bath';
				$data['category_title'] = $data['build_planners']['build_design_planner'];
				$data['category_city_name'] = $data['build_planners']['city_name'];
				$data['category_city_alias'] = $data['build_planners']['city_alias'];
				$data['category_address'] = $data['build_planners']['address'];
				$data['category_contact'] = $data['build_planners']['contact_no'];
				$data['profile_image'] = Base_path.'assets/img/seemore_images/build_planners.png';
				
				$noted_planners = ltrim($this->session->userdata('building_design_planners'), ','); 
				if(strpos($noted_planners, $id) !== false)
                {
					$data['category_noted'] = 	1;
				}
				else
				{
					$data['category_noted'] = 	0;
				}	


				$data['is_paid'] = $data['build_planners']['is_paid'];
				$data['lat'] = $data['build_planners']['lat'];
				$data['lang'] = $data['build_planners']['lang'];
				$cat_id 	  =	$category_data[0]['cat_id'];
				$cat_ref_id	  =	$id;
				$profile_data = $this->Home_model->profile_count($cat_id,$cat_ref_id);
				if(isset($profile_data))
				{
					$profile_count	=	$profile_data->count;
					if($profile_count < 100)
					{
						$profile_count = $profile_count * 1;
					}
					else
					{
						$profile_count = $profile_count	* 1;
					}
				}
				else
				{
					$profile_count = substr(str_shuffle("0123456789"), 0, 3);
				}

				$data['profile_count']	= $profile_count;
						
				$data['category_notes_name'] = 'building_design_planners';
				$data['category_view_id'] = $id;
			}
		}
		
		$data['category'] = $category;
		if($not_found)
		{
			$this->load->view('404',$data);
			$this->load->view('footer');
		}
		else
		{
			$this->load->view('construction/category_result_view',$data);
			$this->load->view('footer');
		}
	}


	public function healthcare()
	{
		$data['common_cities'] = $this->Home_model->get_result('common_cities');
		$date = date('Y-m-d');
		$cond = array('created' => $date);
		$data['news_list'] = $this->Home_model->get_result('news',$cond);
		$data['main_category'] = 'Healthcare';
		$data['main_category_url'] = Base_path.'healthcare';
		$this->load->view('healthcare/healthcare',$data);
		$this->load->view('footer');
	}

	public function healthcare_category_cities($category=null)
	{
		$data['common_cities'] = $this->Home_model->get_result('common_cities');
		$data['category'] = $category;
		$current_city = $this->session->userdata('current_city');
		if($current_city != '')
		{
			$com_city_cond = array('city_name' => $current_city);
			$current_city_data = $this->Home_model->get_result('common_cities',$com_city_cond,'single');
			$current_city = $current_city_data['city_alias'];
		}

		if($category == 'hospitals')
		{
			$data['main_category'] = 'Healthcare';
			$data['main_category_url'] = Base_path.'healthcare';
			$data['sub_category'] = 'Hospitals';
			$data['sub_category_url'] = Base_path.'hospitals';
			$data['hospital_cities'] = $this->Home_model->get_hospital_cities();

			if($current_city != '')
			{
				$condition = array('hospital_city_alias' => $current_city);
				$hospitals = $this->Home_model->get_result('hospitals',$condition);
				if(count($hospitals) > 0)
				{
					header("Location: ".Base_path.'hospital-list-in-'.$current_city);
				}
				else
				{
					$this->session->unset_userdata('current_city');
					header("Location: ".Base_path.'hospitals');
				}
			}


		}
		else if($category == 'medicals')
		{
			$data['main_category'] = 'Healthcare';
			$data['main_category_url'] = Base_path.'healthcare';
			$data['sub_category'] = 'Medicals';
			$data['sub_category_url'] = Base_path.'medicals';
			$data['medical_cities'] = $this->Home_model->get_medical_cities();

			if($current_city != '')
			{
				$condition = array('med_city_alias' => $current_city);
				$medicals = $this->Home_model->get_result('medicals',$condition);
				if(count($medicals) > 0)
				{
					header("Location: ".Base_path.'medicals-list-in-'.$current_city);
				}
				else
				{
					$this->session->unset_userdata('current_city');
					header("Location: ".Base_path.'medicals');
				}
			}
		}
		else if($category == 'lab_centers')
		{
			$data['main_category'] = 'Healthcare';
			$data['main_category_url'] = Base_path.'healthcare';
			$data['sub_category'] = 'Lab Centers';
			$data['sub_category_url'] = Base_path.'lab-centers';
			$data['lab_cities'] = $this->Home_model->get_lab_cities();

			if($current_city != '')
			{
				$condition = array('city_alias' => $current_city);
				$lab_centres = $this->Home_model->get_result('lab_centres',$condition);
				if(count($lab_centres) > 0)
				{
					header("Location: ".Base_path.'lab-centers-list-in-'.$current_city);
				}
				else
				{
					$this->session->unset_userdata('current_city');
					header("Location: ".Base_path.'lab-centers');
				}
			}
		}
		
		$this->load->view('healthcare/category_cities',$data);
		$this->load->view('footer');
	}

	public function healthcare_category($category=null,$city=null)
	{

		$data['common_cities'] = $this->Home_model->get_result('common_cities');

		if($category == 'lab_centers')
		{
			$cat_cond = array('category_table_name' => 'lab_centres');
		}
		else
		{
			$cat_cond = array('category_table_name' => $category);
		}
		
		$category_data = $this->Home_model->get_result('category',$cat_cond);
		$current_category = str_replace('-in','',$category_data[0]['cat_view_url']);

		if($current_category == 'address')
		{
			$current_category = 'hospital';
		}
		else if($current_category == 'contact-details')
		{
			$current_category = 'medicals';
		}
		else
		{
			$current_category = $current_category;
		}
		
		$data['current_category'] = $current_category;

		if($category == 'hospitals')
		{
			if($city != '')
			{
				$condition = array('hospital_city_alias' => $city);
				$orderby_cond = array('is_paid' => 'DESC');
				$data['hospitals'] = $this->Home_model->get_result('hospitals',$condition,null,'is_paid','DESC');
				$date = date('Y-m-d');
				$cond = array('created' => $date);
				$data['news_list'] = $this->Home_model->get_result('news',$cond);
				if(empty($data['hospitals']))
				{
					$not_found = true;
				}
			}
			$cities = $data['hospitals'];
			$data['city_name'] = $cities[0]['hospital_city_name'];
			$data['city_alias'] = $cities[0]['hospital_city_alias'];

			$data['main_category'] = 'Healthcare';
			$data['main_category_url'] = Base_path.'healthcare';
			$data['sub_category'] = 'Hospitals';
			$data['sub_category_url'] = Base_path.'hospitals';
			$data['category_cities'] = 'Hospitals List In '.$cities[0]['hospital_city_name'];
			$data['category_cities_url'] = Base_path.'hospital-list-in-'.$cities[0]['hospital_city_alias'];

			// $cat_cond = ['category_table_name' => 'hospitals'];
			// $selected = ['cat_id','category_table_name'];
			// $category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
			// $data['cat_id']	= $category_result[0]['cat_id'];
		}
		else if($category == 'medicals')
		{
			if($city != '')
			{
				$condition = array('med_city_alias' => $city);
				$orderby_cond = array('is_paid' => 'DESC');
				$data['medicals'] = $this->Home_model->get_result('medicals',$condition,null,'is_paid','DESC');
				if(empty($data['medicals']))
				{
					$not_found = true;
				}
			}
			$cities = $data['medicals'];
			$data['city_name'] = $cities[0]['med_city_name'];
			$data['city_alias'] = $cities[0]['med_city_alias'];+

			$data['main_category'] = 'Healthcare';
			$data['main_category_url'] = Base_path.'healthcare';
			$data['sub_category'] = 'Medicals';
			$data['sub_category_url'] = Base_path.'medicals';
			$data['category_cities'] = 'Medicals List In '.$cities[0]['med_city_name'];
			$data['category_cities_url'] = Base_path.'medicals-list-in-'.$cities[0]['med_city_alias'];

			// $cat_cond = ['category_table_name' => 'medicals'];
			// $selected = ['cat_id','category_table_name'];
			// $category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
			// $data['cat_id']	= $category_result[0]['cat_id'];
		}
		else if($category == 'lab_centers')
		{
			if($city != '')
			{
				$condition = array('city_alias' => $city);
				$orderby_cond = array('is_paid' => 'DESC');
				$data['labs'] = $this->Home_model->get_result('lab_centres',$condition,null,'is_paid','DESC');
				if(empty($data['labs']))
				{
					$not_found = true;
				}
			}
			$cities = $data['labs'];
			$data['city_name'] = $cities[0]['city_name'];
			$data['city_alias'] = $cities[0]['city_alias'];


			$data['main_category'] = 'Healthcare';
			$data['main_category_url'] = Base_path.'healthcare';
			$data['sub_category'] = 'Lab Centers';
			$data['sub_category_url'] = Base_path.'lab-centers';
			$data['category_cities'] = 'Lab Centers List In '.$cities[0]['city_name'];
			$data['category_cities_url'] = Base_path.'lab-centers-list-in-'.$cities[0]['city_alias'];

			// $cat_cond = ['category_table_name' => 'lab_centres'];
			// $selected = ['cat_id','category_table_name'];
			// $category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
			// $data['cat_id']	= $category_result[0]['cat_id'];
		}
		

		$data['category'] = $category;
		$data['cat_id'] = $category_data[0]['cat_id'];
        
		if($not_found)
		{
			$this->load->view('404',$data);
			$this->load->view('footer');
		}
		else
		{
			$this->load->view('healthcare/category_result',$data);
			$this->load->view('footer');
		}
	}

	public function healthcare_category_view($category=null,$id=null,$city=null)
	{

		$data['common_cities'] = $this->Home_model->get_result('common_cities');

		if($category == 'lab_centers')
		{
			$cat_cond = array('category_table_name' => 'lab_centres');
		}
		else
		{
			$cat_cond = array('category_table_name' => $category);
		}
		
		$category_data = $this->Home_model->get_result('category',$cat_cond);
		$current_category = str_replace('-in','',$category_data[0]['cat_view_url']);
		$data['category_id'] = $category_data[0]['cat_id'];
		$data['category_table_name'] = $category_data[0]['category_table_name'];
		$data['cat_ref_id'] = $category_data[0]['cat_ref_id'];
		
		if($current_category == 'address')
		{
			$current_category = 'hospital';
		}
		else if($current_category == 'contact-details')
		{
			$current_category = 'medicals';
		}
		else
		{
			$current_category = $current_category;
		}
		
		$data['current_category'] = $current_category;

		$profile_id_data = explode('-',$id);
		$profile_id = $profile_id_data[0];
		$data['profile_id'] = $profile_id;
		$cat_gallery_cond = array('cat_id' => $category_data[0]['cat_id'],'profile_id' => $profile_id);
		$category_gallery_data = $this->Home_model->get_result('category_gallery',$cat_gallery_cond);
		$data['category_gallery'] = $category_gallery_data[0]['profile_image'];
		$data['category_gallery_path'] = Base_path.'admin/uploads/category/'.$category_data[0]['cat_id'].'/'.$profile_id;

		if($category == 'hospitals')
		{
		
			if($city != '' && $id != '')
			{
				$ids = explode('-',$id);
				$id = $ids[0];
				$condition = array('hospital_city_alias' => $city,'hospital_id' => $id);
				$data['hospital'] = $this->Home_model->get_result('hospitals',$condition,'single');
				if(empty($data['hospital']))
				{
					$not_found = true;
				}
				$hosp_condition = "hospital_city_alias = '".$city."' AND hospital_id != ".$id;
				$data['city_hospitals'] = $this->Home_model->get_result('hospitals',$hosp_condition);
				$city_condition = "hospital_city_alias != '".$city."'";
				$data['cities'] = $this->Home_model->get_hospital_cities($city_condition);
				$lab_city_condition = "city_alias = '".$city."'";
				$data['lab_centres'] = $this->Home_model->get_result('lab_centres',$lab_city_condition);
				$med_city_condition = "med_city_alias = '".$city."'";
				$data['medicals'] = $this->Home_model->get_result('medicals',$med_city_condition);

				$data['main_category'] = 'Healthcare';
				$data['main_category_url'] = Base_path.'healthcare';
				$data['sub_category'] = 'Hospitals';
				$data['sub_category_url'] = Base_path.'hospitals';
				$data['category_cities'] = 'Hospitals List In '.$city;
				$data['category_cities_url'] = Base_path.'hospital-list-in-'.$city;
				$data['view_page'] = $hospital_name;
				$data['view_page_url'] = Base_path.$data['hospital']['hospital_id'].'-'.$data['hospital']['alias'].'-address-in-'.$data['hospital']['hospital_city_alias'];


				$data['category_icon'] = 'fa-hospital-o';
				$data['category_title'] = $data['hospital']['hospital'];
				$data['category_city_name'] = $data['hospital']['hospital_city_name'];
				$data['category_city_alias'] = $data['hospital']['hospital_city_alias'];
				$data['category_address'] = $data['hospital']['hospital_address'];
				$data['profile_image'] = Base_path.'assets/img/seemore_images/hospitals.png';
				$data['category_contact'] = '';
				$noted_hospitals = ltrim($this->session->userdata('hospitals'), ','); 
				if(strpos($noted_hospitals, $id) !== false)
                {
					$data['category_noted'] = 	1;
				}
				else
				{
					$data['category_noted'] = 	0;
				}		
				$data['is_paid'] = $data['hospital']['is_paid'];
				$data['lat'] = $data['hospital']['lat'];
				$data['lang'] = $data['hospital']['lang'];
				$cat_id 	  =	$category_data[0]['cat_id'];
				$cat_ref_id	  =	$id;
				$profile_data = $this->Home_model->profile_count($cat_id,$cat_ref_id);
				if(isset($profile_data))
				{
					$profile_count	=	$profile_data->count;
					if($profile_count < 100)
					{
						$profile_count = $profile_count * 12;
					}
					else
					{
						$profile_count = $profile_count	* 6;
					}
				}
				else
				{
					$profile_count = substr(str_shuffle("0123456789"), 0, 3);
				}

				$data['profile_count']	= $profile_count;
				$data['category_notes_name'] = 'hospitals';
				$data['category_view_id'] = $id;

			}
		}
		else if($category == 'medicals')
		{
			if($city != '' && $id != '')
			{
				$ids = explode('-',$id);
				$id = $ids[0];
				$condition = array('med_city_alias' => $city,'medical_id' => $id);
				$data['medical'] = $this->Home_model->get_result('medicals',$condition,'single');
				if(empty($data['medical']))
				{
					$not_found = true;
				}
				$hosp_condition = "med_city_alias = '".$city."' AND medical_id != ".$id;
				$data['city_medicals'] = $this->Home_model->get_result('medicals',$hosp_condition);
				$city_condition = "med_city_alias != '".$city."'";
				$data['cities'] = $this->Home_model->get_medical_cities($city_condition);
				$hosp_city_condition = "hospital_city_alias = '".$city."'";
				$data['hospitals'] = $this->Home_model->get_result('hospitals',$hosp_city_condition);
				$lab_city_condition = "city_alias = '".$city."'";
				$data['lab_centres'] = $this->Home_model->get_result('lab_centres',$lab_city_condition);

				$data['main_category'] = 'Healthcare';
				$data['main_category_url'] = Base_path.'healthcare';
				$data['sub_category'] = 'Medicals';
				$data['sub_category_url'] = Base_path.'medicals';
				$data['category_cities'] = 'Medicals List In '.$city;
				$data['category_cities_url'] = Base_path.'medicals-list-in-'.$city;
				$data['view_page'] = $medical_name;
				$data['view_page_url'] = Base_path.$data['medical']['medical_id'].'-'.$data['medical']['alias'].'-contact-details-in-'.$data['medical']['med_city_alias'];

				$data['category'] = $category;
				$data['category_icon'] = 'fa-plus-square';
				$data['category_title'] = $data['medical']['medical_name'];
				$data['category_city_name'] = $data['medical']['med_city_name'];
				$data['category_city_alias'] = $data['medical']['med_city_alias'];
				if($data['medical']['medical_desc'] != '')
				{
					$medical_desc = $data['medical']['medical_desc'];
				}
				else
				{
					$medical_desc = $data['medical']['medical_address'];
				}
				$data['category_address'] = $medical_desc;
				$data['category_contact'] = $data['medical']['medical_contact_no'];
				$data['profile_image'] = Base_path.'assets/img/seemore_images/medicals.png';
				$noted_medicals = ltrim($this->session->userdata('medicals'), ','); 
				if(strpos($noted_medicals, $id) !== false)
                {
					$data['category_noted'] = 	1;
				}
				else
				{
					$data['category_noted'] = 	0;
				}		
				$data['is_paid'] = $data['medical']['is_paid'];
				$data['lat'] = $data['medical']['lat'];
				$data['lang'] = $data['medical']['lang'];
				$cat_id 	  =	$category_data[0]['cat_id'];
				$cat_ref_id	  =	$id;
				$profile_data = $this->Home_model->profile_count($cat_id,$cat_ref_id);
				if(isset($profile_data))
				{
					$profile_count	=	$profile_data->count;
					if($profile_count < 100)
					{
						$profile_count = $profile_count * 12;
					}
					else
					{
						$profile_count = $profile_count	* 6;
					}
				}
				else
				{
					$profile_count = substr(str_shuffle("0123456789"), 0, 3);
				}

				$data['profile_count']	= $profile_count;
				$data['category_notes_name'] = 'medicals';
				$data['category_view_id'] = $id;
			}
		}
		else if($category == 'lab_centers')
		{
			if($city != '' && $id != '')
			{
				$ids = explode('-',$id);
				$id = $ids[0];
				$condition = array('city_alias' => $city,'lab_id' => $id);
				$data['lab'] = $this->Home_model->get_result('lab_centres',$condition,'single');
				if(empty($data['lab']))
				{
					$not_found = true;
				}
				$hosp_condition = "city_alias = '".$city."' AND lab_id != ".$id;
				$data['city_labs'] = $this->Home_model->get_result('lab_centres',$hosp_condition);
				$city_condition = "city_alias != '".$city."'";
				$data['cities'] = $this->Home_model->get_lab_cities($city_condition);
				$hosp_city_condition = "hospital_city_alias = '".$city."'";
				$data['hospitals'] = $this->Home_model->get_result('hospitals',$hosp_city_condition);
				$med_city_condition = "med_city_alias = '".$city."'";
				$data['medicals'] = $this->Home_model->get_result('medicals',$med_city_condition);
				

				$data['main_category'] = 'Healthcare';
				$data['main_category_url'] = Base_path.'healthcare';
				$data['sub_category'] = 'Lab Centers';
				$data['sub_category_url'] = Base_path.'lab-centers';
				$data['category_cities'] = 'Lab Centers List In '.$city;
				$data['category_cities_url'] = Base_path.'lab-centers-list-in-'.$city;
				$data['view_page'] = $data['lab']['lab_name'];
				$data['view_page_url'] = Base_path.$data['lab']['lab_id'].'-'.$data['lab']['alias'].'-lab-centers-in-'.$data['lab']['city_alias'];

				$data['category'] = $category;
				$data['category_icon'] = 'fa-medkit';
				$data['category_title'] = $data['lab']['lab_name'];
				$data['category_city_name'] = $data['lab']['city_name'];
				$data['category_city_alias'] = $data['lab']['city_alias'];
				$data['category_address'] = $data['lab']['lab_address'];
				$data['category_contact'] = '';
				$data['category_desc'] = $data['lab']['lab_description'];
				$data['profile_image'] = Base_path.'assets/img/seemore_images/labs.png';
				$noted_labs = ltrim($this->session->userdata('labs'), ','); 
				if(strpos($noted_labs, $id) !== false)
                {
					$data['category_noted'] = 	1;
				}
				else
				{
					$data['category_noted'] = 	0;
				}	
				
				$data['is_paid'] = $data['lab']['is_paid'];
				$data['lat'] = $data['lab']['lat'];
				$data['lang'] = $data['lab']['lang'];
				$cat_id 	  =	$category_data[0]['cat_id'];
				$cat_ref_id	  =	$id;
				$profile_data = $this->Home_model->profile_count($cat_id,$cat_ref_id);
				if(isset($profile_data))
				{
					$profile_count	=	$profile_data->count;
					if($profile_count < 100)
					{
						$profile_count = $profile_count * 12;
					}
					else
					{
						$profile_count = $profile_count	* 6;
					}
				}
				else
				{
					$profile_count = substr(str_shuffle("0123456789"), 0, 3);
				}

				$data['profile_count']	= $profile_count;
		
				$data['category_notes_name'] = 'labs';
				$data['category_view_id'] = $id;

			}
		}
		
		$data['category'] = $category;

		if($not_found)
		{
			$this->load->view('404',$data);
			$this->load->view('footer');
		}
		else
		{
			$this->load->view('healthcare/category_result_view',$data);
			$this->load->view('footer');
		}
	}

	public function wedding()
	{
		$data['common_cities'] = $this->Home_model->get_result('common_cities');
		$data['main_category'] = 'Wedding';
		$data['main_category_url'] = Base_path.'wedding';
		$date = date('Y-m-d');
		$cond = array('created' => $date);
		$data['news_list'] = $this->Home_model->get_result('news',$cond);
		$this->load->view('wedding/wedding',$data);
		$this->load->view('footer');
	}

	public function wedding_category_cities($category=null)
	{
		$data['common_cities'] = $this->Home_model->get_result('common_cities');
		$data['category'] = $category;
		$current_city = $this->session->userdata('current_city');
		if($current_city != '')
		{
			$com_city_cond = array('city_name' => $current_city);
			$current_city_data = $this->Home_model->get_result('common_cities',$com_city_cond,'single');
			$current_city = $current_city_data['city_alias'];
		}


		if($category == 'beauty_parlours')
		{
			$data['main_category'] = 'Wedding';
			$data['main_category_url'] = Base_path.'wedding';
			$data['sub_category'] = 'Beauty Parlour';
			$data['sub_category_url'] = Base_path.'beauty-parlour';
			$data['beauty_parlours_cities'] = $this->Home_model->get_beauty_parlours_cities();

			if($current_city != '')
			{
				$condition = array('city_alias' => $current_city);
				$beauty_parlors = $this->Home_model->get_result('beauty_parlors',$condition);
				if(count($beauty_parlors) > 0)
				{
					header("Location: ".Base_path.'beauty-parlour-list-in-'.$current_city);
				}
				else
				{
					$this->session->unset_userdata('current_city');
					header("Location: ".Base_path.'beauty-parlour');
				}
			}
		}
		else if($category == 'catering_services')
		{
			$data['main_category'] = 'Wedding';
			$data['main_category_url'] = Base_path.'wedding';
			$data['sub_category'] = 'Catering Services';
			$data['sub_category_url'] = Base_path.'catering-services';
			
			$data['catering_services_cities'] = $this->Home_model->get_catering_services_cities();

			if($current_city != '')
			{
				$condition = array('city_alias' => $current_city);
				$catering_services = $this->Home_model->get_result('catering_services',$condition);
				if(count($catering_services) > 0)
				{
					header("Location: ".Base_path.'catering-services-list-in-'.$current_city);
				}
				else
				{
					$this->session->unset_userdata('current_city');
					header("Location: ".Base_path.'catering-services');
				}
			}

		}
		else if($category == 'covering_jewellery_shops')
		{
			$data['main_category'] = 'Wedding';
			$data['main_category_url'] = Base_path.'wedding';
			$data['sub_category'] = 'Covering Jewellery Shops';
			$data['sub_category_url'] = Base_path.'covering-jewellery-shops';
			$data['covering_jewellery_shops_cities'] = $this->Home_model->get_covering_jewellery_shops_cities();


			if($current_city != '')
			{
				$condition = array('city_alias' => $current_city);
				$covering_jwellery_shops = $this->Home_model->get_result('covering_jwellery_shops',$condition);
				if(count($covering_jwellery_shops) > 0)
				{
					header("Location: ".Base_path.'covering-jewellery-shops-list-in-'.$current_city);
				}
				else
				{
					$this->session->unset_userdata('current_city');
					header("Location: ".Base_path.'covering-jewellery-shops');
				}
			}

		}
		else if($category == 'marriage_decorators')
		{
			$data['main_category'] = 'Wedding';
			$data['main_category_url'] = Base_path.'wedding';
			$data['sub_category'] = 'Marriage Decorators';
			$data['sub_category_url'] = Base_path.'marriage-decorators';
			$data['marriage_decorators_cities'] = $this->Home_model->get_marriage_decorators_cities();

			if($current_city != '')
			{
				$condition = array('city_alias' => $current_city);
				$marriage_decorators = $this->Home_model->get_result('marriage_decorators',$condition);
				if(count($marriage_decorators) > 0)
				{
					header("Location: ".Base_path.'marriage-decorators-list-in-'.$current_city);
				}
				else
				{
					$this->session->unset_userdata('current_city');
					header("Location: ".Base_path.'marriage-decorators');
				}
			}

		}
		else if($category == 'marriage_halls')
		{
			$data['main_category'] = 'Wedding';
			$data['main_category_url'] = Base_path.'wedding';
			$data['sub_category'] = 'Marriage Halls';
			$data['sub_category_url'] = Base_path.'marriage-halls';
			$data['marriage_halls_cities'] = $this->Home_model->get_marriage_halls_cities();

			if($current_city != '')
			{
				$condition = array('city_alias' => $current_city);
				$marriage_halls = $this->Home_model->get_result('marriage_halls',$condition);
				if(count($marriage_halls) > 0)
				{
					header("Location: ".Base_path.'marriage-halls-list-in-'.$current_city);
				}
				else
				{
					$this->session->unset_userdata('current_city');
					header("Location: ".Base_path.'marriage-halls');
				}
			}

		}
		else if($category == 'matiromony_services')
		{
			$data['main_category'] = 'Wedding';
			$data['main_category_url'] = Base_path.'wedding';
			$data['sub_category'] = 'Matiromony Services';
			$data['sub_category_url'] = Base_path.'matiromony-services';
			$data['matiromony_services_cities'] = $this->Home_model->get_matiromony_services_cities();
			
			if($current_city != '')
			{
				$condition = array('city_alias' => $current_city);
				$matrimonial_services = $this->Home_model->get_result('matrimonial_services',$condition);
				if(count($matrimonial_services) > 0)
				{
					header("Location: ".Base_path.'matiromony-services-list-in-'.$current_city);
				}
				else
				{
					$this->session->unset_userdata('current_city');
					header("Location: ".Base_path.'matiromony-services');
				}
			}

		}
		else if($category == 'photography')
		{
			$data['main_category'] = 'Wedding';
			$data['main_category_url'] = Base_path.'wedding';
			$data['sub_category'] = 'Photography';
			$data['sub_category_url'] = Base_path.'photography';
			$data['photography_cities'] = $this->Home_model->get_photography_cities();

			if($current_city != '')
			{
				$condition = array('city_alias' => $current_city);
				$photographers = $this->Home_model->get_result('photographers',$condition);
				if(count($photographers) > 0)
				{
					header("Location: ".Base_path.'photography-list-in-'.$current_city);
				}
				else
				{
					$this->session->unset_userdata('current_city');
					header("Location: ".Base_path.'photography');
				}
			}

		}
		else if($category == 'cabs')
		{
			$data['main_category'] = 'Wedding';
			$data['main_category_url'] = Base_path.'wedding';
			$data['sub_category'] = 'Cabs';
			$data['sub_category_url'] = Base_path.'cabs';
			$data['cabs_cities'] = $this->Home_model->get_cabs_cities();

			if($current_city != '')
			{
				$condition = array('cab_city_alias' => $current_city);
				$cabs = $this->Home_model->get_result('cabs',$condition);
				if(count($cabs) > 0)
				{
					header("Location: ".Base_path.'cabs-list-in-'.$current_city);
				}
				else
				{
					$this->session->unset_userdata('current_city');
					header("Location: ".Base_path.'cabs');
				}
			}

		}
		else if($category == 'astrologers')
		{
			$data['main_category'] = 'Wedding';
			$data['main_category_url'] = Base_path.'wedding';
			$data['sub_category'] = 'Astrologers';
			$data['sub_category_url'] = Base_path.'astrologers';
			$data['astrologers_cities'] = $this->Home_model->get_astrologers_cities();

			if($current_city != '')
			{
				$condition = array('city_alias' => $current_city);
				$cabs = $this->Home_model->get_result('astrologers',$condition);
				if(count($cabs) > 0)
				{
					header("Location: ".Base_path.'astrologers-list-in-'.$current_city);
				}
				else
				{
					$this->session->unset_userdata('current_city');
					header("Location: ".Base_path.'astrologers');
				}
			}

		}
		else if($category == 'furniture_dealers')
		{
			$data['main_category'] = 'Wedding';
			$data['main_category_url'] = Base_path.'wedding';
			$data['sub_category'] = 'Furniture Dealers';
			$data['sub_category_url'] = Base_path.'furniture-dealers';
			$data['furniture_dealers_cities'] = $this->Home_model->get_furniture_dealers_cities();

			if($current_city != '')
			{
				$condition = array('city_alias' => $current_city);
				$furniture_dealers = $this->Home_model->get_result('furniture_dealers',$condition);
				if(count($furniture_dealers) > 0)
				{
					header("Location: ".Base_path.'furniture-dealers-list-in-'.$current_city);
				}
				else
				{
					$this->session->unset_userdata('current_city');
					header("Location: ".Base_path.'furniture-dealers');
				}
			}

		}
		else if($category == 'readymade_shops')
		{
			$data['main_category'] = 'Wedding';
			$data['main_category_url'] = Base_path.'wedding';
			$data['sub_category'] = 'Readymade Shops';
			$data['sub_category_url'] = Base_path.'readymade-shops';
			$data['readymade_shops_cities'] = $this->Home_model->get_readymade_shops_cities();

			if($current_city != '')
			{
				$condition = array('city_alias' => $current_city);
				$readymade_shops = $this->Home_model->get_result('readymade_shops',$condition);
				if(count($readymade_shops) > 0)
				{
					header("Location: ".Base_path.'readymade-shops-list-in-'.$current_city);
				}
				else
				{
					$this->session->unset_userdata('current_city');
					header("Location: ".Base_path.'readymade-shops');
				}
			}

		}
		
		$this->load->view('wedding/category_cities',$data);
		$this->load->view('footer');
	}

	public function wedding_category($category=null,$city=null)
	{
		$data['category'] = $category;
		$data['common_cities'] = $this->Home_model->get_result('common_cities');

		if($category == 'beauty_parlours')
		{
			$cat_cond = array('category_table_name' => 'beauty_parlors');
		}
		else if($category == 'covering_jewellery_shops')
		{
			$cat_cond = array('category_table_name' => 'covering_jwellery_shops');
		}
		else if($category == 'matiromony_services')
		{
			$cat_cond = array('category_table_name' => 'matrimonial_services');
		}
		else if($category == 'photography')
		{
			$cat_cond = array('category_table_name' => 'photographers');
		}
		else if($category == 'astrologers')
		{
			$cat_cond = array('category_table_name' => 'astrologers');
		}
		else if($category == 'furniture_dealers')
		{
			$cat_cond = array('category_table_name' => 'furniture_dealers');
		}
		else if($category == 'readymade_shops')
		{
			$cat_cond = array('category_table_name' => 'readymade_shops');
		}
		else
		{
			$cat_cond = array('category_table_name' => $category);
		}
		$category_data = $this->Home_model->get_result('category',$cat_cond);
		$current_category = str_replace('-in','',$category_data[0]['cat_view_url']);

		$current_category = $current_category;
		$data['current_category'] = $current_category;
		
		if($category == 'beauty_parlours')
		{
			if($city != '')
			{
				$condition = array('city_alias' => $city);
				$orderby_cond = array('is_paid' => 'DESC');
				$data['beauty_parlours'] = $this->Home_model->get_result('beauty_parlors',$condition,null,'is_paid','DESC');
				if(empty($data['beauty_parlours']))
				{
					$not_found = true;
				}
			}
			$cities = $data['beauty_parlours'];
			$data['city_name'] = $cities[0]['city_name'];
			$data['city_alias'] = $cities[0]['city_alias'];

			$data['main_category'] = 'Wedding';
			$data['main_category_url'] = Base_path.'wedding';
			$data['sub_category'] = 'Beauty Parlour';
			$data['sub_category_url'] = Base_path.'beauty-parlour';
			$data['category_cities'] = 'Beauty Parlour List In '.$cities[0]['city_name'];
			$data['category_cities_url'] = Base_path.'beauty-parlour-list-in-'.$cities[0]['city_alias'];

			$cat_cond = ['category_table_name' => 'beauty_parlors'];
			$selected = ['cat_id','category_table_name'];
			$category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
			$data['cat_id']	= $category_result[0]['cat_id'];
		}
		else if($category == 'catering_services')
		{
			if($city != '')
			{
				$condition = array('city_alias' => $city);
				$orderby_cond = array('is_paid' => 'DESC');
				$data['catering_services'] = $this->Home_model->get_result('catering_services',$condition,null,'is_paid','DESC');
				if(empty($data['catering_services']))
				{
					$not_found = true;
				}
			}
			$cities = $data['catering_services'];
			$data['city_name'] = $cities[0]['city_name'];
			$data['city_alias'] = $cities[0]['city_alias'];
			$data['main_category'] = 'Wedding';
			$data['main_category_url'] = Base_path.'wedding';
			$data['sub_category'] = 'Catering Services';
			$data['sub_category_url'] = Base_path.'catering-services';
			$data['category_cities'] = 'Catering Services List In '.$cities[0]['city_name'];
			$data['category_cities_url'] = Base_path.'catering-services-list-in-'.$cities[0]['city_alias'];

			$cat_cond = ['category_table_name' => 'catering_services'];
			$selected = ['cat_id','category_table_name'];
			$category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
			$data['cat_id']	= $category_result[0]['cat_id'];

			$city_condition = array('city_alias' => $city);
			$data['beauty_parlours'] = $this->Home_model->get_result('beauty_parlors',$city_condition);
			$data['covering_jewellery_shops'] = $this->Home_model->get_result('covering_jwellery_shops',$city_condition);
			$data['marriage_decorators'] = $this->Home_model->get_result('marriage_decorators',$city_condition);
			$data['marriage_halls'] = $this->Home_model->get_result('marriage_halls',$city_condition);
			$data['matiromony_services'] = $this->Home_model->get_result('matrimonial_services',$city_condition);
		}
		else if($category == 'covering_jewellery_shops')
		{
			if($city != '')
			{
				$condition = array('city_alias' => $city);
				$orderby_cond = array('is_paid' => 'DESC');
				$data['covering_jewellery_shops'] = $this->Home_model->get_result('covering_jwellery_shops',$condition,null,'is_paid','DESC');
				if(empty($data['covering_jewellery_shops']))
				{
					$not_found = true;
				}
			}
			$cities = $data['covering_jewellery_shops'];
			$data['city_name'] = $cities[0]['city_name'];
			$data['city_alias'] = $cities[0]['city_alias'];

			$data['main_category'] = 'Wedding';
			$data['main_category_url'] = Base_path.'wedding';
			$data['sub_category'] = 'Covering Jewellery Shops';
			$data['sub_category_url'] = Base_path.'covering-jewellery-shops';
			$data['category_cities'] = 'Covering Jewellery Shops List In '.$cities[0]['city_name'];
			$data['category_cities_url'] = Base_path.'covering-jewellery-shops-list-in-'.$cities[0]['city_alias'];

			$cat_cond = ['category_table_name' => 'covering_jwellery_shops'];
			$selected = ['cat_id','category_table_name'];
			$category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
			$data['cat_id']	= $category_result[0]['cat_id'];
		}
		else if($category == 'marriage_decorators')
		{
			if($city != '')
			{
				$condition = array('city_alias' => $city);
				$orderby_cond = array('is_paid' => 'DESC');
				$data['marriage_decorators'] = $this->Home_model->get_result('marriage_decorators',$condition,null,'is_paid','DESC');
				if(empty($data['marriage_decorators']))
				{
					$not_found = true;
				}
			}
			$cities = $data['marriage_decorators'];
			$data['city_name'] = $cities[0]['city_name'];
			$data['city_alias'] = $cities[0]['city_alias'];

			$data['main_category'] = 'Wedding';
			$data['main_category_url'] = Base_path.'wedding';
			$data['sub_category'] = 'Marriage Decorators';
			$data['sub_category_url'] = Base_path.'marriage-decorators';
			$data['category_cities'] = 'Marriage Decorators List In '.$cities[0]['city_name'];
			$data['category_cities_url'] = Base_path.'marriage-decorators-list-in-'.$cities[0]['city_alias'];

			$cat_cond = ['category_table_name' => 'marriage_decorators'];
			$selected = ['cat_id','category_table_name'];
			$category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
			$data['cat_id']	= $category_result[0]['cat_id'];
		}
		else if($category == 'marriage_halls')
		{
			if($city != '')
			{
				$condition = array('city_alias' => $city);
				$orderby_cond = array('is_paid' => 'DESC');
				$data['marriage_halls'] = $this->Home_model->get_result('marriage_halls',$condition,null,'is_paid','DESC');
				if(empty($data['marriage_halls']))
				{
					$not_found = true;
				}
			}
			$cities = $data['marriage_halls'];
			$data['city_name'] = $cities[0]['city_name'];
			$data['city_alias'] = $cities[0]['city_alias'];

			$data['main_category'] = 'Wedding';
			$data['main_category_url'] = Base_path.'wedding';
			$data['sub_category'] = 'Marriage Halls';
			$data['sub_category_url'] = Base_path.'marriage-halls';
			$data['category_cities'] = 'Marriage Halls List In '.$cities[0]['city_name'];
			$data['category_cities_url'] = Base_path.'marriage-halls-list-in-'.$cities[0]['city_alias'];

			$cat_cond = ['category_table_name' => 'marriage_halls'];
			$selected = ['cat_id','category_table_name'];
			$category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
			$data['cat_id']	= $category_result[0]['cat_id'];
		}
		else if($category == 'matiromony_services')
		{
			if($city != '')
			{
				$condition = array('city_alias' => $city);
				$orderby_cond = array('is_paid' => 'DESC');
				$data['matiromony_services'] = $this->Home_model->get_result('matrimonial_services',$condition,null,'is_paid','DESC');
				if(empty($data['matiromony_services']))
				{
					$not_found = true;
				}
			}
			$cities = $data['matiromony_services'];
			$data['city_name'] = $cities[0]['city_name'];
			$data['city_alias'] = $cities[0]['city_alias'];

			$data['main_category'] = 'Wedding';
			$data['main_category_url'] = Base_path.'wedding';
			$data['sub_category'] = 'Matiromony Services';
			$data['sub_category_url'] = Base_path.'matiromony-services';
			$data['category_cities'] = 'Matiromony Services List In '.$cities[0]['city_name'];
			$data['category_cities_url'] = Base_path.'matiromony-services-list-in-'.$cities[0]['city_alias'];

			$cat_cond = ['category_table_name' => 'matrimonial_services'];
			$selected = ['cat_id','category_table_name'];
			$category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
			$data['cat_id']	= $category_result[0]['cat_id'];
		}
		else if($category == 'photography')
		{
			if($city != '')
			{
				$condition = array('city_alias' => $city);
				$orderby_cond = array('is_paid' => 'DESC');
				$data['photography'] = $this->Home_model->get_result('photographers',$condition,null,'is_paid','DESC');
				if(empty($data['photography']))
				{
					$not_found = true;
				}
				$date = date('Y-m-d');
				$cond = array('created' => $date);
				$data['news_list'] = $this->Home_model->get_result('news',$cond);
			}
			$cities = $data['photography'];
			$data['city_name'] = $cities[0]['city_name'];
			$data['city_alias'] = $cities[0]['city_alias'];

			$data['main_category'] = 'Wedding';
			$data['main_category_url'] = Base_path.'wedding';
			$data['sub_category'] = 'Photography';
			$data['sub_category_url'] = Base_path.'photography';
			$data['category_cities'] = 'Photography Services List In '.$cities[0]['city_name'];
			$data['category_cities_url'] = Base_path.'photography-list-in-'.$cities[0]['city_alias'];

			$cat_cond = ['category_table_name' => 'photographers'];
			$selected = ['cat_id','category_table_name'];
			$category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
			$data['cat_id']	= $category_result[0]['cat_id'];
		}
		else if($category == 'cabs')
		{
			if($city != '')
			{
				$cond = array('cab_city_alias' => $city);
				$orderby_cond = array('is_paid' => 'DESC');
				$data['city'] = ucfirst($city);
				$data['city_alias'] = $city;
				$data['city_name']		= $data['city'];
				$data['cabs'] = $this->Home_model->get_result('cabs',$cond,null,'is_paid','DESC');
				if(empty($data['cabs']))
				{
					$not_found = true;
				}
			}

			$data['main_category'] = 'Wedding';
			$data['main_category_url'] = Base_path.'wedding';
			$data['sub_category'] = 'Cabs';
			$data['sub_category_url'] = Base_path.'cabs';
			$data['category_cities'] = 'Cabs List In '.$city;
			$data['category_cities_url'] = Base_path.'cabs-list-in-'.$city;	

			$cat_cond = ['category_table_name' => 'cabs'];
			$selected = ['cat_id','category_table_name'];
			$category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
			$data['cat_id']	= $category_result[0]['cat_id'];
		}
		else if($category == 'astrologers')
		{
			if($city != '')
			{
				$cond = array('city_alias' => $city);
				$orderby_cond = array('is_paid' => 'DESC');
				$data['city'] = ucfirst($city);
				$data['city_alias'] = $city;
				$data['city_name']		= $data['city'];
				$data['astrologers'] = $this->Home_model->get_result('astrologers',$cond,null,'is_paid','DESC');
				if(empty($data['astrologers']))
				{
					$not_found = true;
				}
			}

			$data['main_category'] = 'Wedding';
			$data['main_category_url'] = Base_path.'wedding';
			$data['sub_category'] = 'Astrologers';
			$data['sub_category_url'] = Base_path.'astrologers';
			$data['category_cities'] = 'Astrologers List In '.$city;
			$data['category_cities_url'] = Base_path.'astrologers-list-in-'.$city;	

			$cat_cond = ['category_table_name' => 'astrologers'];
			$selected = ['cat_id','category_table_name'];
			$category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
			$data['cat_id']	= $category_result[0]['cat_id'];
		}
		else if($category == 'furniture_dealers')
		{
			if($city != '')
			{
				$cond = array('city_alias' => $city);
				$orderby_cond = array('is_paid' => 'DESC');
				$data['city'] = ucfirst($city);
				$data['city_alias'] = $city;
				$data['city_name']		= $data['city'];
				$data['furniture_dealers'] = $this->Home_model->get_result('furniture_dealers',$cond,null,'is_paid','DESC');
				if(empty($data['furniture_dealers']))
				{
					$not_found = true;
				}
			}

			$data['main_category'] = 'Wedding';
			$data['main_category_url'] = Base_path.'wedding';
			$data['sub_category'] = 'Furniture Dealers';
			$data['sub_category_url'] = Base_path.'furniture-dealers';
			$data['category_cities'] = 'Furniture Dealers List In '.$city;
			$data['category_cities_url'] = Base_path.'furniture-dealers-list-in-'.$city;	

			$cat_cond = ['category_table_name' => 'furniture_dealers'];
			$selected = ['cat_id','category_table_name'];
			$category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
			$data['cat_id']	= $category_result[0]['cat_id'];
		}
		else if($category == 'readymade_shops')
		{
			if($city != '')
			{
				$cond = array('city_alias' => $city);
				$orderby_cond = array('is_paid' => 'DESC');
				$data['city'] = ucfirst($city);
				$data['city_alias'] = $city;
				$data['city_name']		= $data['city'];
				$data['readymade_shops'] = $this->Home_model->get_result('readymade_shops',$cond,null,'is_paid','DESC');
				if(empty($data['readymade_shops']))
				{
					$not_found = true;
				}
			}

			$data['main_category'] = 'Wedding';
			$data['main_category_url'] = Base_path.'wedding';
			$data['sub_category'] = 'Readymade Shops';
			$data['sub_category_url'] = Base_path.'readymade-shops';
			$data['category_cities'] = 'Readymade Shops List In '.$city;
			$data['category_cities_url'] = Base_path.'readymade-shops-list-in-'.$city;	

			$cat_cond = ['category_table_name' => 'readymade_shops'];
			$selected = ['cat_id','category_table_name'];
			$category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
			$data['cat_id']	= $category_result[0]['cat_id'];
		}
		

		$data['category'] = $category;
        $data['cat_id'] = $category_data[0]['cat_id'];
        
		if($not_found)
		{
			$this->load->view('404',$data);
			$this->load->view('footer');
		}
		else
		{
			$this->load->view('wedding/category_result',$data);
			$this->load->view('footer');
		}
		
	}


	public function wedding_category_view($category=null,$id=null,$city=null)
	{

		$data['common_cities'] = $this->Home_model->get_result('common_cities');
		$data['category'] = $category;

		if($category == 'beauty_parlours')
		{
			$cat_cond = array('category_table_name' => 'beauty_parlors');
		}
		else if($category == 'covering_jewellery_shops')
		{
			$cat_cond = array('category_table_name' => 'covering_jwellery_shops');
		}
		else if($category == 'matiromony_services')
		{
			$cat_cond = array('category_table_name' => 'matrimonial_services');
		}
		else if($category == 'photography')
		{
			$cat_cond = array('category_table_name' => 'photographers');
		}
		else if($category == 'astrologers')
		{
			$cat_cond = array('category_table_name' => 'astrologers');
		}
		else if($category == 'furniture_dealers')
		{
			$cat_cond = array('category_table_name' => 'furniture_dealers');
		}
		else if($category == 'readymade_shops')
		{
			$cat_cond = array('category_table_name' => 'readymade_shops');
		}
		else
		{
			$cat_cond = array('category_table_name' => $category);
		}
		$category_data = $this->Home_model->get_result('category',$cat_cond);
		$current_category = str_replace('-in','',$category_data[0]['cat_view_url']);
		$data['category_id'] = $category_data[0]['cat_id'];
		$data['category_table_name'] = $category_data[0]['category_table_name'];
		$data['cat_ref_id'] = $category_data[0]['cat_ref_id'];

		$profile_id_data = explode('-',$id);
		$profile_id = $profile_id_data[0];
		$data['profile_id'] = $profile_id;
		$cat_gallery_cond = array('cat_id' => $category_data[0]['cat_id'],'profile_id' => $profile_id);
		$category_gallery_data = $this->Home_model->get_result('category_gallery',$cat_gallery_cond);
		$data['category_gallery'] = $category_gallery_data[0]['profile_image'];
		$data['category_gallery_path'] = Base_path.'admin/uploads/category/'.$category_data[0]['cat_id'].'/'.$profile_id;
	

		$current_category = $current_category;
		$data['current_category'] = $current_category;
		
		if($category == 'beauty_parlours')
		{
		
			if($city != '' && $id != '')
			{
				$ids = explode('-',$id);
				$id = $ids[0];
				$par_condition = array('city_alias' => $city,'bp_id' => $id);
				$data['beauty_parlours'] = $this->Home_model->get_result('beauty_parlors',$par_condition,'single');
				if(empty($data['beauty_parlours']))
				{
					$not_found = true;
				}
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
				$data['photography'] = $this->Home_model->get_result('photographers',$condition);
				$cab_cond = array('cab_city_alias' => $city);
				$data['cabs'] = $this->Home_model->get_result('cabs',$cab_cond);

				$data['main_category'] = 'Wedding';
				$data['main_category_url'] = Base_path.'wedding';
				$data['sub_category'] = 'Beauty Parlour';
				$data['sub_category_url'] = Base_path.'beauty-parlour';
				$data['category_cities'] = 'Beauty Parlours List In '.$city;
				$data['category_cities_url'] = Base_path.'beauty-parlour-list-in-'.$city;
				$data['view_page'] = $parlor_name;
				$data['view_page_url'] = Base_path.$data['beauty_parlours']['bp_id'].'-'.$data['beauty_parlours']['alias'].'-beauty-parlour-in-'.$city;



				$data['category_icon'] = 'fa-smile-o';
				$data['category_title'] = $data['beauty_parlours']['parlor_name'];
				$data['category_city_name'] = $data['beauty_parlours']['city_name'];
				$data['category_city_alias'] = $data['beauty_parlours']['city_alias'];
				$data['category_address'] = $data['beauty_parlours']['parlor_address'];
				$data['category_contact'] = $data['beauty_parlours']['parlor_contact_no'];
				$data['profile_image'] = Base_path.'assets/img/seemore_images/beauty_parlor.png';
				$noted_beauty_parlours = ltrim($this->session->userdata('beauty_parlours'), ','); 
				if(strpos($noted_beauty_parlours, $id) !== false)
                {
					$data['category_noted'] = 	1;
				}
				else
				{
					$data['category_noted'] = 	0;
				}		
				
				$data['is_paid'] = $data['beauty_parlours']['is_paid'];
				$data['lat'] = $data['beauty_parlours']['lat'];
				$data['lang'] = $data['beauty_parlours']['lang'];
				$cat_id 	  =	$category_data[0]['cat_id'];
				$cat_ref_id	  =	$id;
				$profile_data = $this->Home_model->profile_count($cat_id,$cat_ref_id);
				if(isset($profile_data))
				{
					$profile_count	=	$profile_data->count;
					if($profile_count < 100)
					{
						$profile_count = $profile_count * 12;
					}
					else
					{
						$profile_count = $profile_count	* 6;
					}
				}
				else
				{
					$profile_count = substr(str_shuffle("0123456789"), 0, 3);
				}

				$data['profile_count']	= $profile_count;	
				$data['category_notes_name'] = 'beauty_parlours';
				$data['category_view_id'] = $id;

			}
		}
		else if($category == 'catering_services')
		{
			if($city != '' && $id != '')
			{
				$ids = explode('-',$id);
				$id = $ids[0];
				$condition = array('city_alias' => $city,'cs_id' => $id);
				$data['catering_services'] = $this->Home_model->get_result('catering_services',$condition,'single');
				if(empty($data['catering_services']))
				{
					$not_found = true;
				}
				$catering_services_condition = "city_alias = '".$city."' AND cs_id != ".$id;
				$data['city_catering_services'] = $this->Home_model->get_result('catering_services',$catering_services_condition);
				$city_condition = "city_alias != '".$city."'";
				$data['cities'] = $this->Home_model->get_catering_services_cities($city_condition);

				$condition = array('city_alias' => $city);
				$data['marriage_decorators'] = $this->Home_model->get_result('marriage_decorators',$condition);
				$data['matiromony_services'] = $this->Home_model->get_result('matrimonial_services',$condition);
				$data['beauty_parlours'] = $this->Home_model->get_result('beauty_parlors',$condition);
				$data['covering_jewellery_shops'] = $this->Home_model->get_result('covering_jwellery_shops',$condition);
				$data['marriage_halls'] = $this->Home_model->get_result('marriage_halls',$condition);
				$data['photography'] = $this->Home_model->get_result('photographers',$condition);
				$cab_cond = array('cab_city_alias' => $city);
				$data['cabs'] = $this->Home_model->get_result('cabs',$cab_cond);

				$caterer_name = preg_replace('/[^\p{L}\p{N}\s]/u', '', $data['catering_services']['caterer_name']);
				$caterer_alias =strtolower(str_replace(' ','-',trim($caterer_name)));

				$data['main_category'] = 'Wedding';
				$data['main_category_url'] = Base_path.'wedding';
				$data['sub_category'] = 'Catering Services';
				$data['sub_category_url'] = Base_path.'catering-services';
				$data['category_cities'] = 'Catering Services List In '.$city;
				$data['category_cities_url'] = Base_path.'catering-services-list-in-'.$city;
				$data['view_page'] = $caterer_name;
				$data['view_page_url'] = Base_path.$data['catering_services']['cs_id'].'-'.$data['catering_services']['alias'].'-catering-services-in-'.$city;

				$data['category'] = $category;
				$data['category_icon'] = 'fa-cutlery';
				$data['category_title'] = $data['catering_services']['caterer_name'];
				$data['category_city_name'] = $data['catering_services']['city_name'];
				$data['category_city_alias'] = $data['catering_services']['city_alias'];
				$data['category_address'] = $data['catering_services']['caterer_address'];
				$data['category_contact'] = $data['catering_services']['caterer_contact_no'];
				$data['profile_image'] = Base_path.'assets/img/seemore_images/catering_services.png';
				$noted_medicals = ltrim($this->session->userdata('catering_services'), ','); 
				if(strpos($noted_medicals, $id) !== false)
                {
					$data['category_noted'] = 	1;
				}
				else
				{
					$data['category_noted'] = 	0;
				}		
				$data['is_paid'] = $data['catering_services']['is_paid'];
				$data['lat'] = $data['catering_services']['lat'];
				$data['lang'] = $data['catering_services']['lang'];
				$cat_id 	  =	$category_data[0]['cat_id'];
				$cat_ref_id	  =	$id;
				$profile_data = $this->Home_model->profile_count($cat_id,$cat_ref_id);
				if(isset($profile_data))
				{
					$profile_count	=	$profile_data->count;
					if($profile_count < 100)
					{
						$profile_count = $profile_count * 12;
					}
					else
					{
						$profile_count = $profile_count	* 6;
					}
				}
				else
				{
					$profile_count = substr(str_shuffle("0123456789"), 0, 3);
				}
				$data['profile_count']	= $profile_count;	
				$data['category_notes_name'] = 'catering_services';
				$data['category_view_id'] = $id;
			}
		}
		else if($category == 'covering_jewellery_shops')
		{
			if($city != '' && $id != '')
			{
				$ids = explode('-',$id);
				$id = $ids[0];
				$cjs_condition = array('city_alias' => $city,'cjs_id' => $id);
				$data['covering_jewellery_shops'] = $this->Home_model->get_result('covering_jwellery_shops',$cjs_condition,'single');
				if(empty($data['covering_jewellery_shops']))
				{
					$not_found = true;
				}
				$covering_jewellery_shops_condition = "city_alias = '".$city."' AND cjs_id != ".$id;
				$data['city_covering_jewellery_shops'] = $this->Home_model->get_result('covering_jwellery_shops',$covering_jewellery_shops_condition);
				$city_condition = "city_alias != '".$city."'";

				
				$condition = array('city_alias' => $city);
				$data['marriage_decorators'] = $this->Home_model->get_result('marriage_decorators',$condition);
				$data['matiromony_services'] = $this->Home_model->get_result('matrimonial_services',$condition);
				$data['beauty_parlours'] = $this->Home_model->get_result('beauty_parlors',$condition);
				$data['catering_services'] = $this->Home_model->get_result('catering_services',$condition);
				$data['marriage_halls'] = $this->Home_model->get_result('marriage_halls',$condition);
				$data['photography'] = $this->Home_model->get_result('photographers',$condition);
				$cab_cond = array('cab_city_alias' => $city);
				$data['cabs'] = $this->Home_model->get_result('cabs',$cab_cond);

				$data['main_category'] = 'Wedding';
				$data['main_category_url'] = Base_path.'wedding';
				$data['sub_category'] = 'Covering Jewellery Shops';
				$data['sub_category_url'] = Base_path.'covering-jewellery-shops';
				$data['category_cities'] = 'Covering Jewellery Shops List In '.$city;
				$data['category_cities_url'] = Base_path.'covering-jewellery-shops-list-in-'.$city;
				$data['view_page'] = $shop_name;
				$data['view_page_url'] = Base_path.$data['covering_jewellery_shops']['cjs_id'].'-'.$data['covering_jewellery_shops']['alias'].'-covering-jewellery-shops-in-'.$city;

				$data['category'] = $category;
				$data['category_icon'] = 'fa-diamond';
				$data['category_title'] = $data['covering_jewellery_shops']['shop_name'];
				$data['category_city_name'] = $data['covering_jewellery_shops']['city_name'];
				$data['category_city_alias'] = $data['covering_jewellery_shops']['city_alias'];
				$data['category_address'] = $data['covering_jewellery_shops']['shop_address'];
				$data['category_contact'] = $data['covering_jewellery_shops']['shop_contact_no'];
				$data['profile_image'] = Base_path.'assets/img/seemore_images/covering_jwellery.png';
				$data['category_desc'] = '';
				$noted_labs = ltrim($this->session->userdata('covering_jewellery_shops'), ','); 
				if(strpos($noted_labs, $id) !== false)
                {
					$data['category_noted'] = 	1;
				}
				else
				{
					$data['category_noted'] = 	0;
				}		
				$data['is_paid'] = $data['covering_jewellery_shops']['is_paid'];
				$data['lat'] = $data['covering_jewellery_shops']['lat'];
				$data['lang'] = $data['covering_jewellery_shops']['lang'];
				$cat_id 	  =	$category_data[0]['cat_id'];
				$cat_ref_id	  =	$id;
				$profile_data = $this->Home_model->profile_count($cat_id,$cat_ref_id);
				if(isset($profile_data))
				{
					$profile_count	=	$profile_data->count;
					if($profile_count < 100)
					{
						$profile_count = $profile_count * 12;
					}
					else
					{
						$profile_count = $profile_count	* 6;
					}
				}
				else
				{
					$profile_count = substr(str_shuffle("0123456789"), 0, 3);
				}
				$data['profile_count']	= $profile_count;	
				$data['category_notes_name'] = 'covering_jewellery_shops';
				$data['category_view_id'] = $id;

			}
		}
		else if($category == 'marriage_decorators')
		{
			if($city != '' && $id != '')
			{
				$ids = explode('-',$id);
				$id = $ids[0];
				$mrg_condition = array('city_alias' => $city,'md_id' => $id);
				$data['marriage_decorators'] = $this->Home_model->get_result('marriage_decorators',$mrg_condition,'single');
				if(empty($data['marriage_decorators']))
				{
					$not_found = true;
				}
				$marriage_decorators_condition = "city_alias = '".$city."' AND md_id != ".$id;
				$data['city_marriage_decorators'] = $this->Home_model->get_result('marriage_decorators',$marriage_decorators_condition);
				$city_condition = "city_alias != '".$city."'";
				$data['cities'] = $this->Home_model->get_marriage_decorators_cities($city_condition);

				$condition = array('city_alias' => $city);
				$data['covering_jewellery_shops'] = $this->Home_model->get_result('covering_jwellery_shops',$condition);
				$data['matiromony_services'] = $this->Home_model->get_result('matrimonial_services',$condition);
				$data['beauty_parlours'] = $this->Home_model->get_result('beauty_parlors',$condition);
				$data['catering_services'] = $this->Home_model->get_result('catering_services',$condition);
				$data['marriage_halls'] = $this->Home_model->get_result('marriage_halls',$condition);
				$data['photography'] = $this->Home_model->get_result('photographers',$condition);
				$cab_cond = array('cab_city_alias' => $city);
				$data['cabs'] = $this->Home_model->get_result('cabs',$cab_cond);

				$data['main_category'] = 'Wedding';
				$data['main_category_url'] = Base_path.'wedding';
				$data['sub_category'] = 'Marriage Decorators';
				$data['sub_category_url'] = Base_path.'marriage-decorators';
				$data['category_cities'] = 'Marriage Decorators List In '.$city;
				$data['category_cities_url'] = Base_path.'marriage-decorators-list-in-'.$city;
				$data['view_page'] = $decorator_name;
				$data['view_page_url'] = Base_path.$data['marriage_decorators']['md_id'].'-'.$data['marriage_decorators']['alias'].'-marriage-decorators-in-'.$city;

				$data['category'] = $category;
				$data['category_icon'] = 'fa-gift';
				$data['category_title'] = $data['marriage_decorators']['decorator_name'];
				$data['category_city_name'] = $data['marriage_decorators']['city_name'];
				$data['category_city_alias'] = $data['marriage_decorators']['city_alias'];
				$data['category_address'] = $data['marriage_decorators']['decorator_address'];
				$data['category_contact'] = $data['marriage_decorators']['decorator_contact_no'];
				$data['profile_image'] = Base_path.'assets/img/seemore_images/marriage_decoration.png';
				$data['category_desc'] = '';
				$noted_labs = ltrim($this->session->userdata('marriage_decorators'), ','); 
				if(strpos($noted_labs, $id) !== false)
                {
					$data['category_noted'] = 	1;
				}
				else
				{
					$data['category_noted'] = 	0;
				}		
				$data['is_paid'] = $data['marriage_decorators']['is_paid'];
				$data['lat'] = $data['marriage_decorators']['lat'];
				$data['lang'] = $data['marriage_decorators']['lang'];
				$cat_id 	  =	$category_data[0]['cat_id'];
				$cat_ref_id	  =	$id;
				$profile_data = $this->Home_model->profile_count($cat_id,$cat_ref_id);
				if(isset($profile_data))
				{
					$profile_count	=	$profile_data->count;
					if($profile_count < 100)
					{
						$profile_count = $profile_count * 12;
					}
					else
					{
						$profile_count = $profile_count	* 6;
					}
				}
				else
				{
					$profile_count = substr(str_shuffle("0123456789"), 0, 3);
				}
				$data['profile_count']	= $profile_count;	
				$data['category_notes_name'] = 'marriage_decorators';
				$data['category_view_id'] = $id;

			}
		}
		else if($category == 'marriage_halls')
		{
			if($city != '' && $id != '')
			{
				$ids = explode('-',$id);
				$id = $ids[0];
				$mrg_condition = array('city_alias' => $city,'mh_id' => $id);
				$data['marriage_halls'] = $this->Home_model->get_result('marriage_halls',$mrg_condition,'single');
				if(empty($data['marriage_halls']))
				{
					$not_found = true;
				}
				$marriage_halls_condition = "city_alias = '".$city."' AND mh_id != ".$id;
				$data['city_marriage_halls'] = $this->Home_model->get_result('marriage_halls',$marriage_halls_condition);
				$city_condition = "city_alias != '".$city."'";
				$data['cities'] = $this->Home_model->get_marriage_halls_cities($city_condition);
				
				$condition = array('city_alias' => $city);
				$data['covering_jewellery_shops'] = $this->Home_model->get_result('covering_jwellery_shops',$condition);
				$data['matiromony_services'] = $this->Home_model->get_result('matrimonial_services',$condition);
				$data['beauty_parlours'] = $this->Home_model->get_result('beauty_parlors',$condition);
				$data['catering_services'] = $this->Home_model->get_result('catering_services',$condition);
				$data['marriage_decorators'] = $this->Home_model->get_result('marriage_decorators',$condition);
				$data['photography'] = $this->Home_model->get_result('photographers',$condition);
				$cab_cond = array('cab_city_alias' => $city);
				$data['cabs'] = $this->Home_model->get_result('cabs',$cab_cond);

				$data['main_category'] = 'Wedding';
				$data['main_category_url'] = Base_path.'wedding';
				$data['sub_category'] = 'Marriage Halls';
				$data['sub_category_url'] = Base_path.'marriage-halls';
				$data['category_cities'] = 'Marriage Halls List In '.$city;
				$data['category_cities_url'] = Base_path.'marriage-halls-list-in-'.$city;
				$data['view_page'] = $marriage_hall;
				$data['view_page_url'] = Base_path.$data['marriage_halls']['mh_id'].'-'.$data['marriage_halls']['alias'].'-marriage-halls-in-'.$city;

				$data['category'] = $category;
				$data['category_icon'] = 'fa-building';
				$data['category_title'] = $data['marriage_halls']['marriage_hall'];
				$data['category_city_name'] = $data['marriage_halls']['city_name'];
				$data['category_city_alias'] = $data['marriage_halls']['city_alias'];
				$data['category_address'] = $data['marriage_halls']['hall_address'];
				$data['category_contact'] = $data['marriage_halls']['hall_contact_no'];
				$data['profile_image'] = Base_path.'assets/img/seemore_images/marriage_halls.png';
				$data['category_desc'] = $data['marriage_halls']['hall_desc'];
				$noted_labs = ltrim($this->session->userdata('marriage_halls'), ','); 
				if(strpos($noted_labs, $id) !== false)
                {
					$data['category_noted'] = 	1;
				}
				else
				{
					$data['category_noted'] = 	0;
				}	
				$data['is_paid'] = $data['marriage_halls']['is_paid'];
				$data['lat'] = $data['marriage_halls']['lat'];
				$data['lang'] = $data['marriage_halls']['lang'];
				$cat_id 	  =	$category_data[0]['cat_id'];
				$cat_ref_id	  =	$id;
				$profile_data = $this->Home_model->profile_count($cat_id,$cat_ref_id);
				if(isset($profile_data))
				{
					$profile_count	=	$profile_data->count;
					if($profile_count < 100)
					{
						$profile_count = $profile_count * 12;
					}
					else
					{
						$profile_count = $profile_count	* 6;
					}
				}
				else
				{
					$profile_count = substr(str_shuffle("0123456789"), 0, 3);
				}
				$data['profile_count']	= $profile_count;	
				$data['category_notes_name'] = 'marriage_halls';
				$data['category_view_id'] = $id;

			}
		}
		else if($category == 'matiromony_services')
		{
			if($city != '' && $id != '')
			{
				$ids = explode('-',$id);
				$id = $ids[0];
				$mat_condition = array('city_alias' => $city,'mat_id' => $id);
				$data['matiromony_services'] = $this->Home_model->get_result('matrimonial_services',$mat_condition,'single');
				if(empty($data['matiromony_services']))
				{
					$not_found = true;
				}
				$matiromony_services_condition = "city_alias = '".$city."' AND mat_id != ".$id;
				$data['city_matiromony_services'] = $this->Home_model->get_result('matrimonial_services',$matiromony_services_condition);
				$city_condition = "city_alias != '".$city."'";
				$data['cities'] = $this->Home_model->get_matiromony_services_cities($city_condition);

				$condition = array('city_alias' => $city);
				$data['covering_jewellery_shops'] = $this->Home_model->get_result('covering_jwellery_shops',$condition);
				$data['marriage_halls'] = $this->Home_model->get_result('marriage_halls',$condition);
				$data['beauty_parlours'] = $this->Home_model->get_result('beauty_parlors',$condition);
				$data['catering_services'] = $this->Home_model->get_result('catering_services',$condition);
				$data['marriage_decorators'] = $this->Home_model->get_result('marriage_decorators',$condition);
				$data['photography'] = $this->Home_model->get_result('photographers',$condition);
				$cab_cond = array('cab_city_alias' => $city);
				$data['cabs'] = $this->Home_model->get_result('cabs',$cab_cond);

				$data['main_category'] = 'Wedding';
				$data['main_category_url'] = Base_path.'wedding';
				$data['sub_category'] = 'Matiromony Services';
				$data['sub_category_url'] = Base_path.'matiromony-services';
				$data['category_cities'] = 'Matiromony Services List In '.$city;
				$data['category_cities_url'] = Base_path.'matiromony-services-list-in-'.$city;
				$data['view_page'] = $matrimonial_name;
				$data['view_page_url'] = Base_path.$data['matiromony_services']['mat_id'].'-'.$data['matiromony_services']['alias'].'-matiromony-services-in-'.$city;

				$data['category'] = $category;
				$data['category_icon'] = 'fa-slideshare';
				$data['category_title'] = $data['matiromony_services']['matrimonial_name'];
				$data['category_city_name'] = $data['matiromony_services']['city_name'];
				$data['category_city_alias'] = $data['matiromony_services']['city_alias'];
				$data['category_address'] = $data['matiromony_services']['matrimonial_address'];
				$data['category_contact'] = $data['matiromony_services']['matrimonial_contact_no'];
				$data['profile_image'] = Base_path.'assets/img/seemore_images/matrimony_services.png';
				$data['category_desc'] = '';
				$noted_labs = ltrim($this->session->userdata('matiromony_services'), ','); 
				if(strpos($noted_labs, $id) !== false)
                {
					$data['category_noted'] = 	1;
				}
				else
				{
					$data['category_noted'] = 	0;
				}		
				$data['is_paid'] = $data['matiromony_services']['is_paid'];
				$data['lat'] = $data['matiromony_services']['lat'];
				$data['lang'] = $data['matiromony_services']['lang'];
				$cat_id 	  =	$category_data[0]['cat_id'];
				$cat_ref_id	  =	$id;
				$profile_data = $this->Home_model->profile_count($cat_id,$cat_ref_id);
				if(isset($profile_data))
				{
					$profile_count	=	$profile_data->count;
					if($profile_count < 100)
					{
						$profile_count = $profile_count * 12;
					}
					else
					{
						$profile_count = $profile_count	* 6;
					}
				}
				else
				{
					$profile_count = substr(str_shuffle("0123456789"), 0, 3);
				}
				$data['profile_count']	= $profile_count;	
				$data['category_notes_name'] = 'matiromony_services';
				$data['category_view_id'] = $id;

			}
		}
		else if($category == 'photography')
		{
		  
			if($city != '' && $id != '')
			{
				$ids = explode('-',$id);
				$id = $ids[0];
				$conditions = array('city_alias' => $city,'photograph_id' => $id);
				$data['photography'] = $this->Home_model->get_result('photographers',$conditions,'single');
				if(empty($data['photography']))
				{
					$not_found = true;
				}
				$photography_condition = "city_alias = '".$city."' AND photograph_id != ".$id;
				$data['city_photography'] = $this->Home_model->get_result('photographers',$photography_condition);
				$city_condition = "city_alias != '".$city."'";
				$data['cities'] = $this->Home_model->get_photography_cities($city_condition);
				$photography = $data['photography'];
				$gal_condition = array('photographer_id' => $photography['photograph_id']);
				$data['photography_gallery'] = $this->Home_model->get_photography_gallery($gal_condition);

				$condition = array('city_alias' => $city);
				$data['covering_jewellery_shops'] = $this->Home_model->get_result('covering_jwellery_shops',$condition);
				$data['marriage_halls'] = $this->Home_model->get_result('marriage_halls',$condition);
				$data['beauty_parlours'] = $this->Home_model->get_result('beauty_parlors',$condition);
				$data['catering_services'] = $this->Home_model->get_result('catering_services',$condition);
				$data['marriage_decorators'] = $this->Home_model->get_result('marriage_decorators',$condition);
				$data['matiromony_services'] = $this->Home_model->get_result('matrimonial_services',$condition);
				$cab_cond = array('cab_city_alias' => $city);
				$data['cabs'] = $this->Home_model->get_result('cabs',$cab_cond);

				$data['main_category'] = 'Wedding';
				$data['main_category_url'] = Base_path.'wedding';
				$data['sub_category'] = 'Photography';
				$data['sub_category_url'] = Base_path.'photography';
				$data['category_cities'] = 'Photography Services List In '.$city;
				$data['category_cities_url'] = Base_path.'photography-list-in-'.$city;
				$data['view_page'] = $photographer_name;
				$data['view_page_url'] = Base_path.$data['photography']['photograph_id'].'-'.$data['photography']['alias'].'-photography-in-'.$city;

				$data['category'] = $category;
				$data['category_icon'] = 'fa-camera';
				$data['category_title'] = $data['photography']['photographer_name'];
				$data['category_city_name'] = $data['photography']['city_name'];
				$data['category_city_alias'] = $data['photography']['city_alias'];
				$data['category_address'] = $data['photography']['address'];
				$data['category_contact'] = $data['photography']['mobile_no'];
				$data['profile_image'] = Base_path.'assets/img/seemore_images/photography.png';
				$data['category_desc'] = $data['photography']['about'];
				$noted_labs = ltrim($this->session->userdata('photography'), ','); 
				if(strpos($noted_labs, $id) !== false)
                {
					$data['category_noted'] = 	1;
				}
				else
				{
					$data['category_noted'] = 	0;
				}		
				$data['is_paid'] = $data['photography']['is_paid'];
				$data['lat'] = $data['photography']['lat'];
				$data['lang'] = $data['photography']['lang'];
				$cat_id 	  =	$category_data[0]['cat_id'];
				$cat_ref_id	  =	$id;
				$profile_data = $this->Home_model->profile_count($cat_id,$cat_ref_id);
				if(isset($profile_data))
				{
					$profile_count	=	$profile_data->count;
					if($profile_count < 100)
					{
						$profile_count = $profile_count * 12;
					}
					else
					{
						$profile_count = $profile_count	* 6;
					}
				}
				else
				{
					$profile_count = substr(str_shuffle("0123456789"), 0, 3);
				}
				$data['profile_count']	= $profile_count;	
				$data['category_notes_name'] = 'photography';
				$data['category_view_id'] = $id;

			}


		}
		else if($category == 'cabs')
		{
			if($city != '' && $id != '')
			{
				$ids = explode('-',$id);
				$id = $ids[0];
				$condition = array('cab_city_alias' => $city,'cab_id' => $id);
				$data['cabs'] = $this->Home_model->get_result('cabs',$condition,'single');
				if(empty($data['cabs']))
				{
					$not_found = true;
				}

				$cab_condition = "cab_city_alias = '".$city."' AND cab_id != ".$id;
				$data['city_cabs'] = $this->Home_model->get_result('cabs',$cab_condition);


				$condition = array('city_alias' => $city);
				$data['covering_jewellery_shops'] = $this->Home_model->get_result('covering_jwellery_shops',$condition);
				$data['marriage_halls'] = $this->Home_model->get_result('marriage_halls',$condition);
				$data['beauty_parlours'] = $this->Home_model->get_result('beauty_parlors',$condition);
				$data['catering_services'] = $this->Home_model->get_result('catering_services',$condition);
				$data['marriage_decorators'] = $this->Home_model->get_result('marriage_decorators',$condition);
				$data['matiromony_services'] = $this->Home_model->get_result('matrimonial_services',$condition);
				$data['photography'] = $this->Home_model->get_result('photographers',$condition);
				
				$data['main_category'] = 'Wedding';
				$data['main_category_url'] = Base_path.'wedding';
				$data['sub_category'] = 'Cabs';
				$data['sub_category_url'] = Base_path.'cabs';
				$data['category_cities'] = 'Cabs List In '.$city;
				$data['category_cities_url'] = Base_path.'cabs-list-in-'.$city;
				$data['view_page'] = $photographer_name;
				$data['view_page_url'] = Base_path.$data['cabs']['cab_id'].'-'.$data['cabs']['alias'].'-cabs-in-'.$city;

				$data['category'] = $category;
				$data['category_icon'] = 'fa-cab';
				$data['category_title'] = $data['cabs']['cab_name'];
				$data['category_city_name'] = $data['cabs']['cab_city_name'];
				$data['category_city_alias'] = $data['cabs']['cab_city_alias'];
				$data['category_address'] = $data['cabs']['cab_address'];
				$data['category_contact'] = $data['cabs']['cab_mobile_no'];
				$data['profile_image'] = Base_path.'assets/img/seemore_images/cab.png';
				$data['category_desc'] = $data['cabs']['email'].'   '.$data['cabs']['website'];
				$noted_labs = ltrim($this->session->userdata('cabs'), ','); 
				if(strpos($noted_labs, $id) !== false)
                {
					$data['category_noted'] = 	1;
				}
				else
				{
					$data['category_noted'] = 	0;
				}		
				$data['is_paid'] = $data['cabs']['is_paid'];
				$data['lat'] = $data['cabs']['lat'];
				$data['lang'] = $data['cabs']['lang'];
				$cat_id 	  =	$category_data[0]['cat_id'];
				$cat_ref_id	  =	$id;
				$profile_data = $this->Home_model->profile_count($cat_id,$cat_ref_id);
				if(isset($profile_data))
				{
					$profile_count	=	$profile_data->count;
					if($profile_count < 100)
					{
						$profile_count = $profile_count * 12;
					}
					else
					{
						$profile_count = $profile_count	* 6;
					}
				}
				else
				{
					$profile_count = substr(str_shuffle("0123456789"), 0, 3);
				}
				$data['profile_count']	= $profile_count;	
				$data['category_notes_name'] = 'cabs';
				$data['category_view_id'] = $id;

			}
		}
		else if($category == 'astrologers')
		{
			if($city != '' && $id != '')
			{
				$ids = explode('-',$id);
				$id = $ids[0];
				$condition = array('city_alias' => $city,'ast_id' => $id);
				$data['astrologers'] = $this->Home_model->get_result('astrologers',$condition,'single');
				if(empty($data['astrologers']))
				{
					$not_found = true;
				}

				$ast_condition = "city_alias = '".$city."' AND ast_id != ".$id;
				$data['city_astrologers'] = $this->Home_model->get_result('astrologers',$ast_condition);


				$condition = array('city_alias' => $city);
				$data['covering_jewellery_shops'] = $this->Home_model->get_result('covering_jwellery_shops',$condition);
				$data['marriage_halls'] = $this->Home_model->get_result('marriage_halls',$condition);
				$data['beauty_parlours'] = $this->Home_model->get_result('beauty_parlors',$condition);
				$data['catering_services'] = $this->Home_model->get_result('catering_services',$condition);
				$data['marriage_decorators'] = $this->Home_model->get_result('marriage_decorators',$condition);
				$data['matiromony_services'] = $this->Home_model->get_result('matrimonial_services',$condition);
				$data['photography'] = $this->Home_model->get_result('photographers',$condition);
				//$data['cabs'] = $this->Home_model->get_result('cabs',$condition);
				
				$data['main_category'] = 'Wedding';
				$data['main_category_url'] = Base_path.'wedding';
				$data['sub_category'] = 'Astrologers';
				$data['sub_category_url'] = Base_path.'astrologers';
				$data['category_cities'] = 'Astrologers List In '.$city;
				$data['category_cities_url'] = Base_path.'astrologers-list-in-'.$city;
				$data['view_page'] = $astrologers_name;
				$data['view_page_url'] = Base_path.$data['astrologers']['ast_id'].'-'.$data['astrologers']['alias'].'-astrologers-in-'.$city;

				$data['category'] = $category;
				$data['category_icon'] = 'fa-user';
				$data['category_title'] = $data['astrologers']['astrologer_name'];
				$data['category_city_name'] = $data['astrologers']['city_name'];
				$data['category_city_alias'] = $data['astrologers']['city_alias'];
				$data['category_address'] = $data['astrologers']['address'];
				$data['category_contact'] = $data['astrologers']['contact'];
				$data['profile_image'] = Base_path.'assets/img/seemore_images/astrolgers.png';
				$data['category_desc'] = $data['astrologers']['email'].'   '.$data['astrologers']['website'];
				$noted_labs = ltrim($this->session->userdata('astrologers'), ','); 
				if(strpos($noted_labs, $id) !== false)
                {
					$data['category_noted'] = 	1;
				}
				else
				{
					$data['category_noted'] = 	0;
				}		
				$data['is_paid'] = $data['astrologers']['is_paid'];
				$data['lat'] = $data['astrologers']['lat'];
				$data['lang'] = $data['astrologers']['lang'];
				$cat_id 	  =	$category_data[0]['cat_id'];
				$cat_ref_id	  =	$id;
				$profile_data = $this->Home_model->profile_count($cat_id,$cat_ref_id);
				if(isset($profile_data))
				{
					$profile_count	=	$profile_data->count;
					if($profile_count < 100)
					{
						$profile_count = $profile_count * 12;
					}
					else
					{
						$profile_count = $profile_count	* 6;
					}
				}
				else
				{
					$profile_count = substr(str_shuffle("0123456789"), 0, 3);
				}
				$data['profile_count']	= $profile_count;	
				$data['category_notes_name'] = 'astrologers';
				$data['category_view_id'] = $id;

			}
		}
		else if($category == 'furniture_dealers')
		{
			if($city != '' && $id != '')
			{
				$ids = explode('-',$id);
				$id = $ids[0];
				$condition = array('city_alias' => $city,'fd_id' => $id);
				$data['furniture_dealers'] = $this->Home_model->get_result('furniture_dealers',$condition,'single');
				if(empty($data['furniture_dealers']))
				{
					$not_found = true;
				}

				$fd_condition = "city_alias = '".$city."' AND fd_id != ".$id;
				$data['city_furniture_dealers'] = $this->Home_model->get_result('furniture_dealers',$fd_condition);


				$condition = array('city_alias' => $city);
				$data['covering_jewellery_shops'] = $this->Home_model->get_result('covering_jwellery_shops',$condition);
				$data['marriage_halls'] = $this->Home_model->get_result('marriage_halls',$condition);
				$data['beauty_parlours'] = $this->Home_model->get_result('beauty_parlors',$condition);
				$data['catering_services'] = $this->Home_model->get_result('catering_services',$condition);
				$data['marriage_decorators'] = $this->Home_model->get_result('marriage_decorators',$condition);
				$data['matiromony_services'] = $this->Home_model->get_result('matrimonial_services',$condition);
				$data['photography'] = $this->Home_model->get_result('photographers',$condition);
				//$data['cabs'] = $this->Home_model->get_result('cabs',$condition);
				
				$data['main_category'] = 'Wedding';
				$data['main_category_url'] = Base_path.'wedding';
				$data['sub_category'] = 'Furniture Dealers';
				$data['sub_category_url'] = Base_path.'furniture-dealers';
				$data['category_cities'] = 'Furniture Dealers List In '.$city;
				$data['category_cities_url'] = Base_path.'furniture-dealers-list-in-'.$city;
				$data['view_page'] = $astrologers_name;
				$data['view_page_url'] = Base_path.$data['furniture_dealers']['fd_id'].'-'.$data['furniture_dealers']['alias'].'-furniture-dealers-in-'.$city;

				$data['category'] = $category;
				$data['category_icon'] = 'fa-user';
				$data['category_title'] = $data['furniture_dealers']['dealer_name'];
				$data['category_city_name'] = $data['furniture_dealers']['city_name'];
				$data['category_city_alias'] = $data['furniture_dealers']['city_alias'];
				$data['category_address'] = $data['furniture_dealers']['address'];
				$data['category_contact'] = $data['furniture_dealers']['contact'];
				$data['profile_image'] = Base_path.'assets/img/seemore_images/furniture_dealers.png';
				$data['category_desc'] = $data['furniture_dealers']['email'].'   '.$data['furniture_dealers']['website'];
				$noted_labs = ltrim($this->session->userdata('furniture_dealers'), ','); 
				if(strpos($noted_labs, $id) !== false)
                {
					$data['category_noted'] = 	1;
				}
				else
				{
					$data['category_noted'] = 	0;
				}		
				$data['is_paid'] = $data['furniture_dealers']['is_paid'];
				$data['lat'] = $data['furniture_dealers']['lat'];
				$data['lang'] = $data['furniture_dealers']['lang'];
				$cat_id 	  =	$category_data[0]['cat_id'];
				$cat_ref_id	  =	$id;
				$profile_data = $this->Home_model->profile_count($cat_id,$cat_ref_id);
				if(isset($profile_data))
				{
					$profile_count	=	$profile_data->count;
					if($profile_count < 100)
					{
						$profile_count = $profile_count * 12;
					}
					else
					{
						$profile_count = $profile_count	* 6;
					}
				}
				else
				{
					$profile_count = substr(str_shuffle("0123456789"), 0, 3);
				}
				$data['profile_count']	= $profile_count;	
				$data['category_notes_name'] = 'furniture_dealers';
				$data['category_view_id'] = $id;

			}
		}
		else if($category == 'readymade_shops')
		{
			if($city != '' && $id != '')
			{
				$ids = explode('-',$id);
				$id = $ids[0];
				$condition = array('city_alias' => $city,'rs_id' => $id);
				$data['readymade_shops'] = $this->Home_model->get_result('readymade_shops',$condition,'single');
				if(empty($data['readymade_shops']))
				{
					$not_found = true;
				}

				$fd_condition = "city_alias = '".$city."' AND rs_id != ".$id;
				$data['city_readymade_shops'] = $this->Home_model->get_result('readymade_shops',$fd_condition);


				$condition = array('city_alias' => $city);
				$data['covering_jewellery_shops'] = $this->Home_model->get_result('covering_jwellery_shops',$condition);
				$data['marriage_halls'] = $this->Home_model->get_result('marriage_halls',$condition);
				$data['beauty_parlours'] = $this->Home_model->get_result('beauty_parlors',$condition);
				$data['catering_services'] = $this->Home_model->get_result('catering_services',$condition);
				$data['marriage_decorators'] = $this->Home_model->get_result('marriage_decorators',$condition);
				$data['matiromony_services'] = $this->Home_model->get_result('matrimonial_services',$condition);
				$data['photography'] = $this->Home_model->get_result('photographers',$condition);
				//$data['cabs'] = $this->Home_model->get_result('cabs',$condition);
				
				$data['main_category'] = 'Wedding';
				$data['main_category_url'] = Base_path.'wedding';
				$data['sub_category'] = 'Readymade Shops';
				$data['sub_category_url'] = Base_path.'readymade-shops';
				$data['category_cities'] = 'Readymade Shops List In '.$city;
				$data['category_cities_url'] = Base_path.'readymade-shops-list-in-'.$city;
				$data['view_page'] = $astrologers_name;
				$data['view_page_url'] = Base_path.$data['readymade_shops']['rs_id'].'-'.$data['readymade_shops']['alias'].'-readymade-shops-in-'.$city;

				$data['category'] = $category;
				$data['category_icon'] = 'fa-user';
				$data['category_title'] = $data['readymade_shops']['shop_name'];
				$data['category_city_name'] = $data['readymade_shops']['city_name'];
				$data['category_city_alias'] = $data['readymade_shops']['city_alias'];
				$data['category_address'] = $data['readymade_shops']['address'];
				$data['category_contact'] = $data['readymade_shops']['contact'];
				$data['profile_image'] = Base_path.'assets/img/seemore_images/readymade_shops.png';
				$data['category_desc'] = $data['readymade_shops']['email'].'   '.$data['readymade_shops']['website'];
				$noted_labs = ltrim($this->session->userdata('readymade_shops'), ','); 
				if(strpos($noted_labs, $id) !== false)
                {
					$data['category_noted'] = 	1;
				}
				else
				{
					$data['category_noted'] = 	0;
				}		
				$data['is_paid'] = $data['readymade_shops']['is_paid'];
				$data['lat'] = $data['readymade_shops']['lat'];
				$data['lang'] = $data['readymade_shops']['lang'];
				$cat_id 	  =	$category_data[0]['cat_id'];
				$cat_ref_id	  =	$id;
				$profile_data = $this->Home_model->profile_count($cat_id,$cat_ref_id);
				if(isset($profile_data))
				{
					$profile_count	=	$profile_data->count;
					if($profile_count < 100)
					{
						$profile_count = $profile_count * 12;
					}
					else
					{
						$profile_count = $profile_count	* 6;
					}
				}
				else
				{
					$profile_count = substr(str_shuffle("0123456789"), 0, 3);
				}
				$data['profile_count']	= $profile_count;	
				$data['category_notes_name'] = 'readymade_shops';
				$data['category_view_id'] = $id;

			}
		}

		
		$data['category'] = $category;
		
		if($category == 'photography')
		{
		    echo $not_found;
			if($not_found)
			{
				$this->load->view('404',$data);
				$this->load->view('footer');
			}
			else
			{
				$this->load->view('wedding/photography_view',$data);
				$this->load->view('footer');
			}
		}
		else
		{
			if($not_found)
			{
				$this->load->view('404',$data);
				$this->load->view('footer');
			}
			else
			{
				$this->load->view('wedding/category_result_view',$data);
				$this->load->view('footer');
			}
		}

	}



	function currentLocation()
	{
		$city_alias = $this->input->post('city_alias');
		
		if($this->session->userdata($city_alias) !== '')
		{
			$this->session->set_userdata(['current_city' => ucfirst($city_alias)]);
		}
		else
		{
			$this->session->set_userdata(['current_city' => ucfirst($city_alias)]);
		}

		
	}

	function build_sitemaps_new()
	{
		$base_url_data = "https://www.seemore.in/,https://www.seemore.in/about,https://www.seemore.in/beauty-parlour,https://www.seemore.in/building-material-suppliers,https://www.seemore.in/cabs,https://www.seemore.in/catering-services,https://www.seemore.in/construction,https://www.seemore.in/covering-jewellery-shops,https://www.seemore.in/diesel-rate-in-tamilnadu,https://www.seemore.in/electricians,https://www.seemore.in/finance,https://www.seemore.in/gold-rate-in-tamilnadu,https://www.seemore.in/healthcare,https://www.seemore.in/hospitals,https://www.seemore.in/lab-centers,https://www.seemore.in/marriage-decorators,https://www.seemore.in/marriage-halls,https://www.seemore.in/matiromony-services,https://www.seemore.in/medicals,https://www.seemore.in/mla-list,https://www.seemore.in/news-list,https://www.seemore.in/nifty,https://www.seemore.in/painters,https://www.seemore.in/petrol-rate-in-tamilnadu,https://www.seemore.in/photography,https://www.seemore.in/plumbers,https://www.seemore.in/politics,https://www.seemore.in/properties,https://www.seemore.in/sensex,https://www.seemore.in/silver-rate-in-tamilnadu,https://www.seemore.in/tn-collectors,https://www.seemore.in/wedding";


		$base_data_values = explode(',', $base_url_data);
		
        date_default_timezone_set("Asia/Kolkata");
        $file_name = 'sitemap.xml';
		$date = date('Y-m-d');
		$map = '<urlset xmlns="https://www.sitemaps.org/schemas/sitemap/0.9">';
		
		foreach($base_data_values as $base_urls)
		{
			$map .= "\t\t<url>\n\t\t\t<loc>$base_urls</loc>\n";
			$map .= "\t\t\t<lastmod>$date</lastmod>\n";
			$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
			$map .= "\t\t\t<priority>0.8</priority>\n";
			$map .= "\t\t</url>\n\n";

		}


        $tables = array('beauty_parlors','building_material_suppliers','cabs','catering_services','covering_jwellery_shops','electricians','hospitals','lab_centres','marriage_decorators','marriage_halls','matrimonial_services','medicals','painters','photographers','plumbers','properties');
        foreach ($tables as $table) 
        {
        	if($table == 'hospitals')
        	{
        		$cities = $this->Home_model->get_hospital_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$url = 'https://www.seemore.in/hospital-list-in-'.trim($cities[$i]['hospital_city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>0.8</priority>\n";
						$map .= "\t\t</url>\n\n";
						
					}

					$cond = array('hospital_city_alias' => $cities[$i]['hospital_city_alias'],'is_delete' => 0);
					$columns = array('hospital_id','alias');
					$profile_data = $this->Home_model->get_selected_result($table,$columns,$cond);
					
					for($j = 0; $j < count($profile_data); $j++)
        			{
        				$profile_url = 'https://www.seemore.in/'.$profile_data[$j]['hospital_id'].'-'.$profile_data[$j]['alias'].'-address-in-'.trim($cities[$i]['hospital_city_alias']);

        				if($profile_url)
						{
							$map .= "\t\t<url>\n\t\t\t<loc>$profile_url</loc>\n";
							$map .= "\t\t\t<lastmod>$date</lastmod>\n";
							$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
							$map .= "\t\t\t<priority>0.8</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}

        			}
        		}
	        	
        	}
        	else if($table == 'medicals')
        	{
        		$cities = $this->Home_model->get_medical_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$url = 'https://www.seemore.in/medicals-list-in-'.trim($cities[$i]['med_city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>0.8</priority>\n";
						$map .= "\t\t</url>\n\n";
						
					}

					$cond = array('med_city_alias' => $cities[$i]['med_city_alias'],'is_delete' => 0);
					$columns = array('medical_id','alias');
					$profile_data = $this->Home_model->get_selected_result($table,$columns,$cond);
					
					for($j = 0; $j < count($profile_data); $j++)
        			{
        				$profile_url = 'https://www.seemore.in/'.$profile_data[$j]['medical_id'].'-'.$profile_data[$j]['alias'].'-contact-details-in-'.trim($cities[$i]['med_city_alias']);

        				if($profile_url)
						{
							$map .= "\t\t<url>\n\t\t\t<loc>$profile_url</loc>\n";
							$map .= "\t\t\t<lastmod>$date</lastmod>\n";
							$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
							$map .= "\t\t\t<priority>0.8</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}

        			}
        		}
        	}
        	else if($table == 'lab_centres')
        	{
        		$cities = $this->Home_model->get_lab_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$url = 'https://www.seemore.in/lab-centers-list-in-'.trim($cities[$i]['city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>0.8</priority>\n";
						$map .= "\t\t</url>\n\n";
						
					}

					$cond = array('city_alias' => $cities[$i]['city_alias'],'is_delete' => 0);
					$columns = array('lab_id','alias');
					$profile_data = $this->Home_model->get_selected_result($table,$columns,$cond);
					
					for($j = 0; $j < count($profile_data); $j++)
        			{
        				$profile_url = 'https://www.seemore.in/'.$profile_data[$j]['lab_id'].'-'.$profile_data[$j]['alias'].'-lab-centers-in-'.trim($cities[$i]['city_alias']);

        				if($profile_url)
						{
							$map .= "\t\t<url>\n\t\t\t<loc>$profile_url</loc>\n";
							$map .= "\t\t\t<lastmod>$date</lastmod>\n";
							$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
							$map .= "\t\t\t<priority>0.8</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}

        			}
        		}
        	}
        	else if($table == 'building_material_suppliers')
        	{
        		$cities = $this->Home_model->get_building_material_suppliers_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$url = 'https://www.seemore.in/building-material-suppliers-list-in-'.trim($cities[$i]['city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>0.8</priority>\n";
						$map .= "\t\t</url>\n\n";
						
					}

					$cond = array('city_alias' => $cities[$i]['city_alias'],'is_delete' => 0);
					$columns = array('build_sup_id','alias');
					$profile_data = $this->Home_model->get_selected_result($table,$columns,$cond);
					
					for($j = 0; $j < count($profile_data); $j++)
        			{
        				$profile_url = 'https://www.seemore.in/'.$profile_data[$j]['build_sup_id'].'-'.$profile_data[$j]['alias'].'-building-material-suppliers-in-'.trim($cities[$i]['city_alias']);

        				if($profile_url)
						{
							$map .= "\t\t<url>\n\t\t\t<loc>$profile_url</loc>\n";
							$map .= "\t\t\t<lastmod>$date</lastmod>\n";
							$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
							$map .= "\t\t\t<priority>0.8</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}

        			}

        		}
        	}
        	else if($table == 'electricians')
        	{
        		$cities = $this->Home_model->get_electricians_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$url = 'https://www.seemore.in/electricians-list-in-'.trim($cities[$i]['elect_city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>0.8</priority>\n";
						$map .= "\t\t</url>\n\n";
						
					}

					$cond = array('elect_city_alias' => $cities[$i]['elect_city_alias'],'is_delete' => 0);
					$columns = array('electrician_id','alias');
					$profile_data = $this->Home_model->get_selected_result($table,$columns,$cond);
					
					for($j = 0; $j < count($profile_data); $j++)
        			{
        				$profile_url = 'https://www.seemore.in/'.$profile_data[$j]['electrician_id'].'-'.$profile_data[$j]['alias'].'-electricians-in-'.trim($cities[$i]['elect_city_alias']);

        				if($profile_url)
						{
							$map .= "\t\t<url>\n\t\t\t<loc>$profile_url</loc>\n";
							$map .= "\t\t\t<lastmod>$date</lastmod>\n";
							$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
							$map .= "\t\t\t<priority>0.8</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}

        			}

        		}
        	}
        	else if($table == 'painters')
        	{
        		$cities = $this->Home_model->get_painters_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$url = 'https://www.seemore.in/painters-list-in-'.trim($cities[$i]['city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>0.8</priority>\n";
						$map .= "\t\t</url>\n\n";
						
					}

					$cond = array('city_alias' => $cities[$i]['city_alias'],'is_delete' => 0);
					$columns = array('painter_id','alias');
					$profile_data = $this->Home_model->get_selected_result($table,$columns,$cond);
					
					for($j = 0; $j < count($profile_data); $j++)
        			{
        				$profile_url = 'https://www.seemore.in/'.$profile_data[$j]['painter_id'].'-'.$profile_data[$j]['alias'].'-painters-in-'.trim($cities[$i]['city_alias']);

        				if($profile_url)
						{
							$map .= "\t\t<url>\n\t\t\t<loc>$profile_url</loc>\n";
							$map .= "\t\t\t<lastmod>$date</lastmod>\n";
							$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
							$map .= "\t\t\t<priority>0.8</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}

        			}

        		}
        	}
        	else if($table == 'plumbers')
        	{
        		$cities = $this->Home_model->get_plumbers_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$url = 'https://www.seemore.in/plumbers-list-in-'.trim($cities[$i]['plumb_city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>0.8</priority>\n";
						$map .= "\t\t</url>\n\n";
						
					}

					$cond = array('plumb_city_alias' => $cities[$i]['plumb_city_alias'],'is_delete' => 0);
					$columns = array('plumber_id','alias');
					$profile_data = $this->Home_model->get_selected_result($table,$columns,$cond);
					
					for($j = 0; $j < count($profile_data); $j++)
        			{
        				$profile_url = 'https://www.seemore.in/'.$profile_data[$j]['plumber_id'].'-'.$profile_data[$j]['alias'].'-plumbers-in-'.trim($cities[$i]['plumb_city_alias']);

        				if($profile_url)
						{
							$map .= "\t\t<url>\n\t\t\t<loc>$profile_url</loc>\n";
							$map .= "\t\t\t<lastmod>$date</lastmod>\n";
							$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
							$map .= "\t\t\t<priority>0.8</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}

        			}

        		}
        	}
        	else if($table == 'beauty_parlors')
        	{
        		$cities = $this->Home_model->get_beauty_parlours_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$url = 'https://www.seemore.in/beauty-parlour-list-in-'.trim($cities[$i]['city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>0.8</priority>\n";
						$map .= "\t\t</url>\n\n";
						
					}

					$cond = array('city_alias' => $cities[$i]['city_alias'],'is_delete' => 0);
					$columns = array('bp_id','alias');
					$profile_data = $this->Home_model->get_selected_result($table,$columns,$cond);
					
					for($j = 0; $j < count($profile_data); $j++)
        			{
        				$profile_url = 'https://www.seemore.in/'.$profile_data[$j]['bp_id'].'-'.$profile_data[$j]['alias'].'-beauty-parlour-in-'.trim($cities[$i]['city_alias']);

        				if($profile_url)
						{
							$map .= "\t\t<url>\n\t\t\t<loc>$profile_url</loc>\n";
							$map .= "\t\t\t<lastmod>$date</lastmod>\n";
							$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
							$map .= "\t\t\t<priority>0.8</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}

        			}

        		}
        	}
        	else if($table == 'cabs')
        	{
        		$cities = $this->Home_model->get_cabs_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$url = 'https://www.seemore.in/cabs-list-in-'.trim($cities[$i]['cab_city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>0.8</priority>\n";
						$map .= "\t\t</url>\n\n";
						
					}

					$cond = array('cab_city_alias' => $cities[$i]['cab_city_alias'],'is_delete' => 0);
					$columns = array('cab_id','alias');
					$profile_data = $this->Home_model->get_selected_result($table,$columns,$cond);
					
					for($j = 0; $j < count($profile_data); $j++)
        			{
        				$profile_url = 'https://www.seemore.in/'.$profile_data[$j]['cab_id'].'-'.$profile_data[$j]['alias'].'-cabs-in-'.trim($cities[$i]['cab_city_alias']);

        				if($profile_url)
						{
							$map .= "\t\t<url>\n\t\t\t<loc>$profile_url</loc>\n";
							$map .= "\t\t\t<lastmod>$date</lastmod>\n";
							$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
							$map .= "\t\t\t<priority>0.8</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}

        			}

        		}
        	}
        	else if($table == 'catering_services')
        	{
        		$cities = $this->Home_model->get_catering_services_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$url = 'https://www.seemore.in/catering-services-list-in-'.trim($cities[$i]['city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>0.8</priority>\n";
						$map .= "\t\t</url>\n\n";
						
					}

					$cond = array('city_alias' => $cities[$i]['city_alias'],'is_delete' => 0);
					$columns = array('cs_id','alias');
					$profile_data = $this->Home_model->get_selected_result($table,$columns,$cond);
					
					for($j = 0; $j < count($profile_data); $j++)
        			{
        				$profile_url = 'https://www.seemore.in/'.$profile_data[$j]['cs_id'].'-'.$profile_data[$j]['alias'].'-catering-services-in-'.trim($cities[$i]['city_alias']);

        				if($profile_url)
						{
							$map .= "\t\t<url>\n\t\t\t<loc>$profile_url</loc>\n";
							$map .= "\t\t\t<lastmod>$date</lastmod>\n";
							$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
							$map .= "\t\t\t<priority>0.8</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}

        			}

        		}
        	}
        	else if($table == 'covering_jwellery_shops')
        	{
        		$cities = $this->Home_model->get_covering_jewellery_shops_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$url = 'https://www.seemore.in/covering-jewellery-shops-list-in-'.trim($cities[$i]['city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>0.8</priority>\n";
						$map .= "\t\t</url>\n\n";
						
					}

					$cond = array('city_alias' => $cities[$i]['city_alias'],'is_delete' => 0);
					$columns = array('cjs_id','alias');
					$profile_data = $this->Home_model->get_selected_result($table,$columns,$cond);
					
					for($j = 0; $j < count($profile_data); $j++)
        			{
        				$profile_url = 'https://www.seemore.in/'.$profile_data[$j]['cjs_id'].'-'.$profile_data[$j]['alias'].'-covering-jewellery-shops-in-'.trim($cities[$i]['city_alias']);

        				if($profile_url)
						{
							$map .= "\t\t<url>\n\t\t\t<loc>$profile_url</loc>\n";
							$map .= "\t\t\t<lastmod>$date</lastmod>\n";
							$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
							$map .= "\t\t\t<priority>0.8</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}

        			}
        		}
        	}
        	else if($table == 'marriage_decorators')
        	{
        		$cities = $this->Home_model->get_marriage_decorators_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$url = 'https://www.seemore.in/marriage-decorators-list-in-'.trim($cities[$i]['city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>0.8</priority>\n";
						$map .= "\t\t</url>\n\n";
						
					}

					$cond = array('city_alias' => $cities[$i]['city_alias'],'is_delete' => 0);
					$columns = array('md_id','alias');
					$profile_data = $this->Home_model->get_selected_result($table,$columns,$cond);
					
					for($j = 0; $j < count($profile_data); $j++)
        			{
        				$profile_url = 'https://www.seemore.in/'.$profile_data[$j]['md_id'].'-'.$profile_data[$j]['alias'].'-marriage-decorators-in-'.trim($cities[$i]['city_alias']);

        				if($profile_url)
						{
							$map .= "\t\t<url>\n\t\t\t<loc>$profile_url</loc>\n";
							$map .= "\t\t\t<lastmod>$date</lastmod>\n";
							$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
							$map .= "\t\t\t<priority>0.8</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}

        			}

        		}
        	}
        	else if($table == 'marriage_halls')
        	{
        		$cities = $this->Home_model->get_marriage_halls_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$url = 'https://www.seemore.in/marriage-halls-list-in-'.trim($cities[$i]['city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>0.8</priority>\n";
						$map .= "\t\t</url>\n\n";
						
					}

					$cond = array('city_alias' => $cities[$i]['city_alias'],'is_delete' => 0);
					$columns = array('mh_id','alias');
					$profile_data = $this->Home_model->get_selected_result($table,$columns,$cond);
					
					for($j = 0; $j < count($profile_data); $j++)
        			{
        				$profile_url = 'https://www.seemore.in/'.$profile_data[$j]['mh_id'].'-'.$profile_data[$j]['alias'].'-marriage-halls-in-'.trim($cities[$i]['city_alias']);

        				if($profile_url)
						{
							$map .= "\t\t<url>\n\t\t\t<loc>$profile_url</loc>\n";
							$map .= "\t\t\t<lastmod>$date</lastmod>\n";
							$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
							$map .= "\t\t\t<priority>0.8</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}

        			}

        		}
        	}
        	else if($table == 'matrimonial_services')
        	{
        		$cities = $this->Home_model->get_matiromony_services_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$url = 'https://www.seemore.in/matiromony-services-list-in-'.trim($cities[$i]['city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>0.8</priority>\n";
						$map .= "\t\t</url>\n\n";
						
					}

					$cond = array('city_alias' => $cities[$i]['city_alias'],'is_delete' => 0);
					$columns = array('mat_id','alias');
					$profile_data = $this->Home_model->get_selected_result($table,$columns,$cond);
					
					for($j = 0; $j < count($profile_data); $j++)
        			{
        				$profile_url = 'https://www.seemore.in/'.$profile_data[$j]['mat_id'].'-'.$profile_data[$j]['alias'].'-matiromony-services-in-'.trim($cities[$i]['city_alias']);

        				if($profile_url)
						{
							$map .= "\t\t<url>\n\t\t\t<loc>$profile_url</loc>\n";
							$map .= "\t\t\t<lastmod>$date</lastmod>\n";
							$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
							$map .= "\t\t\t<priority>0.8</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}

        			}
        		}
        	}
        	else if($table == 'photographers')
        	{
        		$cities = $this->Home_model->get_photography_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$url = 'https://www.seemore.in/photography-list-in-'.trim($cities[$i]['city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>0.8</priority>\n";
						$map .= "\t\t</url>\n\n";
						
					}

					$cond = array('city_alias' => $cities[$i]['city_alias'],'is_delete' => 0);
					$columns = array('photograph_id','alias');
					$profile_data = $this->Home_model->get_selected_result($table,$columns,$cond);
					
					for($j = 0; $j < count($profile_data); $j++)
        			{
        				$profile_url = 'https://www.seemore.in/'.$profile_data[$j]['photograph_id'].'-'.$profile_data[$j]['alias'].'-photography-in-'.trim($cities[$i]['city_alias']);

        				if($profile_url)
						{
							$map .= "\t\t<url>\n\t\t\t<loc>$profile_url</loc>\n";
							$map .= "\t\t\t<lastmod>$date</lastmod>\n";
							$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
							$map .= "\t\t\t<priority>0.8</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}

        			}
        		}
        	}
        	else if($table == 'properties')
        	{
        		$cities = $this->Home_model->get_properties_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$url = 'https://www.seemore.in/properties-list-in-'.trim($cities[$i]['city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>0.8</priority>\n";
						$map .= "\t\t</url>\n\n";
						
					}

					$cond = array('city_id' => $cities[$i]['city_id'],'is_delete' => 0);
					$columns = array('prop_alias');
					$profile_data = $this->Home_model->get_selected_result($table,$columns,$cond);
					
					for($j = 0; $j < count($profile_data); $j++)
        			{
        				$profile_url = 'https://www.seemore.in/'.trim($cities[$i]['city_alias']).'/'.$profile_data[$j]['prop_alias'];

        				if($profile_url)
						{
							$map .= "\t\t<url>\n\t\t\t<loc>$profile_url</loc>\n";
							$map .= "\t\t\t<lastmod>$date</lastmod>\n";
							$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
							$map .= "\t\t\t<priority>0.8</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}

        			}
        		}
        	}

        	
        }


		$map .= '</urlset>';

	   $fh = fopen($file_name, 'w');
       fwrite($fh, $map);
       fclose($fh);
	}


	function sitemaps($category=null,$sub_category=null)
	{
		if($category == null)
		{
			$category_url_data = "beauty-parlour,building-material-suppliers,cabs,catering-services,covering-jewellery-shops,electricians,hospitals,lab-centers,marriage-decorators,marriage-halls,matiromony-services,medicals,painters,photography,plumbers,properties,banks,schools";

	        $category_url = array('beauty_parlors','building_material_suppliers','cabs','catering_services','covering_jwellery_shops','electricians','hospitals','lab_centres','marriage_decorators','marriage_halls','matrimonial_services','medicals','painters','photographers','plumbers','properties','banks','schools');

			$data['category_url_data'] = explode(',',$category_url_data);
			$data['category_url'] = explode(',',$category_url);

		}
		else
		{
			if($category == 'hospitals')
        	{
        		$cities = $this->Home_model->get_hospital_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$data['urls'][$i]['city_name'] = trim($cities[$i]['hospital_city_name']);
    				$data['urls'][$i]['city_url'] = 'https://www.seemore.in/hospital-list-in-'.trim($cities[$i]['hospital_city_alias']);
        		}
	        	
        	}
        	else if($category == 'medicals')
        	{
        		$cities = $this->Home_model->get_medical_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$data['urls'][$i]['city_name'] = trim($cities[$i]['med_city_name']);
    				$data['urls'][$i]['city_url'] = 'https://www.seemore.in/medicals-list-in-'.trim($cities[$i]['med_city_alias']);
					
        		}
        	}
        	else if($category == 'lab-centers')
        	{
        		$cities = $this->Home_model->get_lab_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$data['urls'][$i]['city_name'] = trim($cities[$i]['city_name']);
    				$data['urls'][$i]['city_url'] = 'https://www.seemore.in/lab-centers-list-in-'.trim($cities[$i]['city_alias']);
					
        		}
        	}
        	else if($category == 'building-material-suppliers')
        	{
        		$cities = $this->Home_model->get_building_material_suppliers_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$data['urls'][$i]['city_name'] = trim($cities[$i]['city_name']);
    				$data['urls'][$i]['city_url'] = 'https://www.seemore.in/building-material-suppliers-list-in-'.trim($cities[$i]['city_alias']);
					

        		}
        	}
        	else if($category == 'electricians')
        	{
        		$cities = $this->Home_model->get_electricians_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$data['urls'][$i]['city_name'] = trim($cities[$i]['elect_city_name']);
    				$data['urls'][$i]['city_url'] = 'https://www.seemore.in/electricians-list-in-'.trim($cities[$i]['elect_city_alias']);
					

        		}
        	}
        	else if($category == 'painters')
        	{
        		$cities = $this->Home_model->get_painters_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$data['urls'][$i]['city_name'] = trim($cities[$i]['city_name']);
    				$data['urls'][$i]['city_url'] = 'https://www.seemore.in/painters-list-in-'.trim($cities[$i]['city_alias']);
					

        		}
        	}
        	else if($category == 'plumbers')
        	{
        		$cities = $this->Home_model->get_plumbers_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$data['urls'][$i]['city_name'] = trim($cities[$i]['plumb_city_name']);
    				$data['urls'][$i]['city_url'] = 'https://www.seemore.in/plumbers-list-in-'.trim($cities[$i]['plumb_city_alias']);
					
        		}
        	}
        	else if($category == 'beauty-parlour')
        	{
        		$cities = $this->Home_model->get_beauty_parlours_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$data['urls'][$i]['city_name'] = trim($cities[$i]['city_name']);
    				$data['urls'][$i]['city_url'] = 'https://www.seemore.in/beauty-parlour-list-in-'.trim($cities[$i]['city_alias']);
					
        		}
        	}
        	else if($category == 'cabs')
        	{
        		$cities = $this->Home_model->get_cabs_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$data['urls'][$i]['city_name'] = trim($cities[$i]['cab_city_name']);
    				$data['urls'][$i]['city_url'] = 'https://www.seemore.in/cabs-list-in-'.trim($cities[$i]['cab_city_alias']);
					
        		}
        	}
        	else if($category == 'catering-services')
        	{
        		$cities = $this->Home_model->get_catering_services_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$data['urls'][$i]['city_name'] = trim($cities[$i]['city_name']);
    				$data['urls'][$i]['city_url'] = 'https://www.seemore.in/catering-services-list-in-'.trim($cities[$i]['city_alias']);
					

        		}
        	}
        	else if($category == 'covering-jewellery-shops')
        	{
        		$cities = $this->Home_model->get_covering_jewellery_shops_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$data['urls'][$i]['city_name'] = trim($cities[$i]['city_name']);
    				$data['urls'][$i]['city_url'] = 'https://www.seemore.in/covering-jewellery-shops-list-in-'.trim($cities[$i]['city_alias']);
					
        		}
        	}
        	else if($category == 'marriage-decorators')
        	{
        		$cities = $this->Home_model->get_marriage_decorators_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$data['urls'][$i]['city_name'] = trim($cities[$i]['city_name']);
    				$data['urls'][$i]['city_url'] = 'https://www.seemore.in/marriage-decorators-list-in-'.trim($cities[$i]['city_alias']);
					
        		}
        	}
        	else if($category == 'marriage-halls')
        	{
        		$cities = $this->Home_model->get_marriage_halls_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$data['urls'][$i]['city_name'] = trim($cities[$i]['city_name']);
    				$data['urls'][$i]['city_url'] = 'https://www.seemore.in/marriage-halls-list-in-'.trim($cities[$i]['city_alias']);
					

        		}
        	}
        	else if($category == 'matiromony-services')
        	{
        		$cities = $this->Home_model->get_matiromony_services_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$data['urls'][$i]['city_name'] = trim($cities[$i]['city_name']);
    				$data['urls'][$i]['city_url'] = 'https://www.seemore.in/matiromony-services-list-in-'.trim($cities[$i]['city_alias']);
					        		}
        	}
        	else if($category == 'photography')
        	{
        		$cities = $this->Home_model->get_photography_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$data['urls'][$i]['city_name'] = trim($cities[$i]['city_name']);
    				$data['urls'][$i]['city_url'] = 'https://www.seemore.in/photography-list-in-'.trim($cities[$i]['city_alias']);
        		}
        	}
        	else if($category == 'properties')
        	{
        		$cities = $this->Home_model->get_properties_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$data['urls'][$i]['city_name'] = trim($cities[$i]['city_name']);
    				$data['urls'][$i]['city_url'] = 'https://www.seemore.in/properties-list-in-'.trim($cities[$i]['city_alias']);
        		}
        	}
        	else if($category == 'banks')
        	{
        	    echo '$sub_category:'.$sub_category;
        	    if($sub_category != '')
        	    {
        	        $banks = $this->Home_model->get_bank_cities($sub_category);
            	    for($i = 0; $i < count($banks); $i++)
            		{
        				$data['urls'][$i]['city_name'] = trim($banks[$i]['city_name']);
        				$data['urls'][$i]['city_url'] = 'https://www.seemore.in/banks/'.trim($banks[$i]['banks_alias']).'-in-'.trim($banks[$i]['city_alias']);
    					
            		}
        	        
        	    }
        	    else
        	    {
        	        $banks = $this->Home_model->get_result('banks');
            	    for($i = 0; $i < count($banks); $i++)
            		{
            		    echo $banks[$i]['banks_alias'];
            		    echo '<br>';
        				$data['urls'][$i]['city_name'] = trim($banks[$i]['bank_name']);
        				$data['urls'][$i]['city_url'] = 'https://www.seemore.in/banks/'.trim($banks[$i]['banks_alias']);
    					
            		}
        	        
        	    }
        	    
        	    
        	    
        	}

        	$data['category'] = $category;
		}
        $this->load->view('home/sitemap_category_view',$data);
		$this->load->view('footer');


        	

	}

    function pricing()
	{
		$this->load->view('pricing',$data);
		$this->load->view('footer');
		
	} 

	function confirmPackage()
	{
		$customer_mobile_no = $this->input->post('mobile_no');
		$package = $this->input->post('package');
		if($package && $customer_mobile_no)
		{
			$customer_response_data = array('created_date' => date('Y-m-d'),'customer_mobile_no' => $customer_mobile_no,'package' => $package);
			$packages = $this->Home_model->insert_record('customer_response',$customer_response_data);
			echo true;
		}
		
	}
	
	public function banks()
	{
		$data['banks'] = $this->Home_model->get_result('banks');
		$data['main_category'] = 'Banks';
		$data['main_category_url'] = Base_path.'banks';

		$this->load->view('banks/banks',$data);
		$this->load->view('footer');
	}

	
	public function bank_cities($bank_alias=null)
	{
		if($bank_alias)
		{
			$data['bank_cities'] = $this->Home_model->get_bank_cities($bank_alias);

			$bank_name = $data['bank_cities'][0]['bank_name'];
			$bank_alias = $data['bank_cities'][0]['bank_alias'];
			$data['main_category'] = 'Banks';
			$data['main_category_url'] = Base_path.'banks';
			$data['sub_category'] = $bank_name;
			$data['sub_category_url'] = Base_path.'banks/'.$bank_alias;

			$this->load->view('banks/bank_cities',$data);
			$this->load->view('footer');
		}
	}

	public function bank_branches($bank_alias=null,$city_alias=null)
	{
		if($bank_alias && $city_alias)
		{
			$data['bank_branches'] = $this->Home_model->get_branches($bank_alias,$city_alias);
			
			$bank_name = $data['bank_branches'][0]['bank_name'];
			$bank_alias = $data['bank_branches'][0]['bank_alias'];
			$city_name = $data['bank_branches'][0]['city_name'];
			$city_alias = $data['bank_branches'][0]['city_alias'];
			$data['main_category'] = 'Banks';
			$data['main_category_url'] = Base_path.'banks';
			$data['sub_category'] = $bank_name.' List in '.$city_name;
			$data['sub_category_url'] = Base_path.'banks/'.$bank_alias.'-in-'.$city_alias;

			$this->load->view('banks/bank_branches',$data);
			$this->load->view('footer');
		}
	}

	
    public function bank_branches_view($alias=null)
	{
		$ids = explode('-', $alias);
		$id = $ids[0];
		$data['branch_info'] = $this->Home_model->get_branch_info($id);
		$data['category_title'] = $data['branch_info']['title'];
		$data['category_city_name'] = $data['branch_info']['city'];
		$data['location'] = $data['branch_info']['location'];
		$data['ifsc_code'] = $data['branch_info']['ifsc_code'];
		$data['bank'] = $data['branch_info']['bank'];
		$data['city'] = $data['branch_info']['city'];
		$data['state'] = $data['branch_info']['state'];
		$data['branch_code'] = $data['branch_info']['branch_code'];
		$data['branch_address'] = $data['branch_info']['branch_address'];
		$data['branch_contact'] = $data['branch_info']['branch_contact'];
		$data['about'] = $data['branch_info']['about'];
		$data['bank_img'] = $data['branch_info']['bank_img'];
		$data['branch'] = $data['branch_info']['branch'];
		$data['bank_name'] = $data['branch_info']['bank_name'];
		$data['city_name'] = $data['branch_info']['city_name'];
		$bank_name = $data['branch_info']['bank_name'];
		$bank_alias = $data['branch_info']['bank_alias'];
		$city_name = $data['branch_info']['city_name'];
		$city_alias = $data['branch_info']['city_alias'];
		$branch_name = $data['branch_info']['branch'];
		$bank_id = $data['branch_info']['bank_id'];

		
		$cat_cond = array('category_table_name' => 'bank_branches');
		$category_data = $this->Home_model->get_result('category',$cat_cond);
		$data['category_id'] = $category_data[0]['cat_id'];
		$data['category_table_name'] = $category_data[0]['category_table_name'];
		$data['cat_ref_id'] = $category_data[0]['cat_ref_id'];
		$data['category_view_id'] = $id;

		$city_id = $data['branch_info']['city_id'];
		$id_value = $id.'-'.$city_id.'-'.$bank_id;

		$data['other_branch_info'] = $this->Home_model->get_branch_info($id_value,'others');

		$data['main_category'] = 'Banks';
		$data['main_category_url'] = Base_path.'banks';
		$data['sub_category'] = $bank_name.' List in '.$city_name;
		$data['sub_category_url'] = Base_path.'banks/'.$bank_alias.'-in-'.$city_alias;
		$data['category_cities'] = $branch_name;
		$data['view_page_url'] = Base_path.'banks/'.$alias.'-branch-in-'.$city_alias;
		$data['profile_id'] = $id;

		$this->load->view('banks/branch_info',$data);
		$this->load->view('footer');
	}
	
	public function school_cities($city_alias=null,$sub_city_alias=null,$taluk_alias='')
	{
		if($city_alias != '' && $sub_city_alias == '' && $taluk_alias == '')
		{
			$cat_cond = ['city_alias' => $city_alias];
			$selected = ['city_id'];
			$city_result = $this->Home_model->get_selected_result('common_cities',$selected,$cat_cond,'single');
			$city_id = $city_result['city_id'];
			
			$data['school_cities'] = $this->Home_model->get_school_sub_cities($city_id);
			$data['main_category'] = 'Schools';
			$data['main_category_url'] = Base_path.'schools';
			$data['sub_category'] = 'Schools List in '.$city_alias;
			$data['sub_category_url'] = Base_path.'schools-list-in-'.$city_alias;
			$data['city_name'] = ucfirst($city_alias);
			$data['city_alias'] = $city_alias;
			$data['taluk_alias'] = '';
			$data['type'] = 'sub_city';
		}
		else if($city_alias != '' && $sub_city_alias != '' && $taluk_alias == '')
		{
			$cat_cond = ['city_alias' => $city_alias];
			$selected = ['city_id'];
			$city_result = $this->Home_model->get_selected_result('common_cities',$selected,$cat_cond,'single');
			$city_id = $city_result['city_id'];

			$cat_cond1 = ['school_sub_city_alias' => $sub_city_alias];
			$selected1 = ['sc_sub_city_id'];
			$city_result1 = $this->Home_model->get_selected_result('school_sub_cities',$selected1,$cat_cond1,'single');
			$sub_city_id = $city_result1['sc_sub_city_id'];
			

			$data['school_cities'] = $this->Home_model->get_school_taluk_clusters($city_id,$sub_city_id);
			$data['main_category'] = 'Schools';
			$data['main_category_url'] = Base_path.'schools';
			$data['sub_category'] = 'Schools List in '.$sub_city_alias;
			$data['sub_category_url'] = Base_path.'schools-list-in-'.$city_alias.'/'.$sub_city_alias;
			$data['city_name'] = ucfirst($sub_city_alias);
			$data['city_alias'] = $city_alias;
			$data['sub_city_alias'] = $sub_city_alias;
			$data['taluk_alias'] = '';
			$data['type'] = 'taluk';
		}
		else
		{
			$data['school_cities'] = $this->Home_model->get_school_cities();
			$data['main_category'] = 'Schools';
			$data['main_category_url'] = Base_path.'schools';
			$data['city_name'] = 'Tamil Nadu';
			$data['city_alias'] = '';
			$data['type'] = 'city';
		}
		
		$this->load->view('schools/school_cities',$data);
		$this->load->view('footer');
	
	}

	public function schools($city_alias=null,$sub_city_alias=null,$taluk_alias='')
	{
		$cat_cond = ['city_alias' => $city_alias];
		$selected = ['city_id'];
		$city_result = $this->Home_model->get_selected_result('common_cities',$selected,$cat_cond,'single');
		$city_id = $city_result['city_id'];

		$cat_cond1 = ['school_sub_city_alias' => $sub_city_alias];
		$selected1 = ['sc_sub_city_id'];
		$city_result1 = $this->Home_model->get_selected_result('school_sub_cities',$selected1,$cat_cond1,'single');
		$sub_city_id = $city_result1['sc_sub_city_id'];

		$cat_cond2 = ['school_taluk_alias' => $taluk_alias];
		$selected2 = ['sc_taluk_id','school_taluk_name'];
		$city_result2 = $this->Home_model->get_selected_result('school_taluk_clusters',$selected2,$cat_cond2,'single');
		$taluk_id = $city_result2['sc_taluk_id'];
		$taluk_name = $city_result2['school_taluk_name'];
		
		$data['schools'] = $this->Home_model->get_schools_list($city_id,$sub_city_id,$taluk_id);
		$data['main_category'] = 'Schools';
		$data['main_category_url'] = Base_path.'schools';
		$data['sub_category'] = 'Schools List in '.$taluk_name;
		$data['sub_category_url'] = Base_path.'schools/'.$city_alias.'-in-'.$city_alias;
		$data['city_name'] = ucfirst($city_alias);
		$data['city_alias'] = $city_alias;
		$data['sub_city_alias'] = $sub_city_alias;
		$data['taluk_alias'] = $taluk_alias;
		$data['type'] = 'schools';

      	$this->load->view('schools/school_result',$data);
		$this->load->view('footer');
	}

	

	public function school_view($alias=null,$city_alias=null,$sub_city_alias=null)
	{
		$ids = explode('-', $alias);
		$id = $ids[0];
		$data['school_data'] = $this->Home_model->get_school_data($id);
		$data['category_title'] = $data['school_data']['school_name'];
		$data['category_city_name'] = $data['school_data']['city_name'];
		$data['location'] = $data['school_data']['school_sub_city_name'];
		$data['school_acadamic'] = $data['school_data']['school_acadamic'];
		$data['rating'] = $data['school_data']['rating'];
		$data['city'] = $data['school_data']['city_name'];
		$data['lang'] = $data['school_data']['lang'];
		$data['about'] = $data['school_data']['about_school'];
		$data['lat'] = $data['school_data']['lat'];
		$data['infra_data'] = $data['school_data']['infra_data'];
		$data['info_data'] = $data['school_data']['info_data'];
		$data['city_name'] = $data['school_data']['city_name'];
		$data['address'] = $data['school_data']['address'];
		$sub_city_alias_val = $data['school_data']['school_sub_city_alias'];
		
		$school_name = $data['school_data']['school_name'];
		$school_alias = $data['school_data']['school_alias'];
		$city_name = $data['school_data']['city_name'];
		$city_alias = $data['school_data']['city_alias'];
		
		$cat_cond = array('category_table_name' => 'schools');
		$category_data = $this->Home_model->get_result('category',$cat_cond);
		$data['category_id'] = $category_data[0]['cat_id'];
		$data['category_table_name'] = $category_data[0]['category_table_name'];
		$data['cat_ref_id'] = $category_data[0]['cat_ref_id'];
		$data['category_view_id'] = $id;

		$city_id = $data['school_data']['common_city_id'];
		$sub_city_id = $data['school_data']['sub_city_id'];
		$id_value = $id.'-'.$sub_city_id;
		$data['current_category'] = 'schools';

		$data['other_school_data'] = $this->Home_model->get_school_data($id_value,'others');

		$data['main_category'] = 'Schools';
		$data['main_category_url'] = Base_path.'schools';
		$data['sub_category'] = 'Schools List in '.$city_name;
		$data['sub_category_url'] = Base_path.'schools-list-in-'.$city_alias;
		$data['category_cities'] = $school_name;
		$data['view_page_url'] = Base_path.$alias.'-school-in-'.$sub_city_alias_val.'-'.$city_alias;
		$data['profile_id'] = $id;

		$this->load->view('schools/school_view',$data);
		$this->load->view('footer');
	}
	
	public function whatsappMessage()
	{
		date_default_timezone_set("Asia/Kolkata");
        $date = date('Y-m-d');
        $dateTime = date('Y-m-d H:i:s');

        $category_id = $this->input->post('cat_id');
        $cat_ref_id = $this->input->post('cat_ref_id');
        $from_mobile_no = $this->input->post('from_mobile_no');
        $to_mobile_no = $this->input->post('to_mobile_no');
        $view_url = $this->input->post('view_url');
        $created_date = $dateTime;
        
        if(isset($_POST))
        {
            $res_data = array('date' => $date,'cat_id' => $category_id,'cat_ref_id' => $cat_ref_id,'date' => $date,'from_mobile_no' => $from_mobile_no,'to_mobile_no' => $to_mobile_no,'view_url' => $view_url,'created_date' => $dateTime);
            $this->db->insert('whatsapp_analytics_info', $res_data);
        }
	}
	
	public function business_request_register($type = null)
	{

		$customer_data = $_POST;

        if(isset($customer_data))
        {
            $customer_data_details = ['cat_id'=>$customer_data['business_category'],'other_category'=>$customer_data['other_category'],'city_id'=>$customer_data['business_city_id'],'other_city_name'=>$customer_data['other_city_name'],'owner_name' => $customer_data['owner_name'],'email' => $customer_data['cust_email'],'mobile_no' => $customer_data['cust_mob_no'],'address' => $customer_data['cust_address'],'description' => $customer_data['enquiry_desc'],'package' => $customer_data['package'],'business_name' => $customer_data['business_name'],'city_name' => $customer_data['business_city_name']];
    		$customer = $this->Home_model->insert_record('business_request',$customer_data_details);
    		if(isset($customer))
    		{
    			echo '1| Thanks For your Request. Will contact you soon.';
    		}
    		else
    		{
    			echo '1| Customer Request Added Failed ';
    		}
        }
		
	}
	
	public function not_found()
	{
		$data['main_category'] = '404';
		$data['main_category_url'] = Base_path.'404';

		$this->load->view('404',$data);
		$this->load->view('footer');
	}
	
	function updateAddressData()
	{
		$cat_cond = array('is_delete' => 0,'sub_city_address' => '');
		$table_data = $this->Home_model->get_result('medicals',$cat_cond);

		foreach($table_data as $row)
		{
			
			$sub_address_data = explode('<br>',$row['medical_desc']);
			$sub_address = explode(',',$sub_address_data[0]);
			// echo '<pre>';
			// print_r($row['ast_id']);
		//	 echo '<pre>';
		//	 print_r($sub_address);
			$update_id = $row['medical_id'];
			$update_cond = array('medical_id' => $update_id);
			if($sub_address[2] == ' ')
			{
			    $update_data = array('sub_city_address' => $sub_address[1]);
			    echo '<pre>';
			    print_r($update_data);
			    
			    $update = $this->Home_model->update_record('medicals',$update_data,$update_cond);
			}
			
			
		}
		
	}
	
	public function add_online_ads()
	{

		$this->load->library('form_validation');
		$this->form_validation->set_rules('cust_name', 'Customer Name', 'required');
		//$this->form_validation->set_rules('cust_email', 'Customer Email', 'required|valid_email');
		$this->form_validation->set_rules('cust_mob_no', 'Customer Mobile No', 'required|regex_match[/^[0-9]{10}$/]');
		$this->form_validation->set_rules('enquiry_desc', 'Enquiry', 'required');
		if ($this->form_validation->run() == FALSE) { 
	    	 $message= '<div class="text-danger"><ul>';
				$message.= validation_errors();
				$message.= '</ul></div>';
				echo '0| ' .$message;
	     } 
	     else 
	     { 

			$customer_data = $_POST;

			$customer_data_details = ['business_name'=>$customer_data['cust_name'],'business_contact_no'=>$customer_data['cust_mob_no'],'business_email'=>$customer_data['cust_email'],'business_desc'=>$customer_data['enquiry_desc'],'business_address' => $customer_data['cust_address'],'cat_id' => $customer_data['cat_id'],'cust_city_name' => $customer_data['cust_city_name']];
			$customer = $this->Home_model->insert_record('online_ads',$customer_data_details);
			 $insert_id = $this->db->insert_id();
			if(isset($customer))
			{

				echo '1|'.$insert_id;
			}
			else
			{
				echo '1| Customer Request Added Failed ';
			}
		}
	}

	public function update_online_ads()
	{
		$update_cond = array('ad_id' => $this->input->post('last_ad'));
		if($this->input->post('banner_id') == 1)
		{
			$banner = '1.jpg';
		}
		else if($this->input->post('banner_id') == 2)
		{
			$banner = '2.PNG';
		}
		else if($this->input->post('banner_id') == 3)
		{
			$banner = '3.jpg';
		}
		else if($this->input->post('banner_id') == 4)
		{
			$banner = '5.webp';
		}
		$update_data = array('banner' => $banner);
		$update = $this->Home_model->update_record('online_ads',$update_data,$update_cond);
		return 1;
	}


	public function online_ads()
	{
		$data['main_category'] = 'Online Ads in Tamil Nadu';
		$data['main_category_url'] = Base_path.'online-ads-in-tamilnadu';

		//$date = date('Y-m-d');
		$cond = array('status' => 1);
		$data['online_ads'] = $this->Home_model->get_online_ads();
		$this->load->view('home/online_ads',$data);
		$this->load->view('footer');
	}
	
	function getCinemas()
	{
		$html = file_get_contents('https://spicyonion.com/cinemas/theaters-in-ramanathapuram/');
		$doc = DOMDocument::loadHTML($html);
		
		$xpath = new DOMXPath($doc);
		$query = "//div[@class='card-body']";
		$entries = $xpath->query($query);
		
		foreach($entries as $entry)
		{
		   
		    $resultData = explode('<br>',trim($entry->nodeValue));
		     echo '<pre>';
		     print_r($resultData);
		}

	}
	
	function getBankData()
	{
	    
	    
	    $cond = "branch_contact = 'NA' AND bank_id = 1";
		$banks = $this->Home_model->get_result('bank_branch_info',$cond);
	
		
		$j = 1;
		foreach($banks as $bank)
	    {
    	    $code = substr($bank['ifsc_code'], -4);
    	    $bbi_id = $bank['bbi_id'];
    	     
    	   //echo '<pre>';
            //print_r($bank);
            $arrContextOptions=array(
              "ssl"=>array(
                    "verify_peer"=>false,
                    "verify_peer_name"=>false,
                ),
            );  
              $url = 'https://bankcontact.in/boi/'.$code.'.html';
              $response = file_get_contents($url, false, stream_context_create($arrContextOptions));
              
              
              $filename = $url;
              $handle = fopen($filename, "r");
              $fcontents = fread($handle, filesize($filename));
              fclose($handle);
              // echo $fcontents;


            //if($html)
            //{
               
                $doc = DOMDocument::loadHTML($response);
                $count = 1;
               	$xpath = new DOMXPath($doc);
        		$query = "//div[@class='m-content']/table/tr";
        		$entries = $xpath->query($query);
        		foreach($entries as $entry)
                {
                    
                    if($count == 4)
                    {
                        if($entry->nodeValue)
                        {
                            
                            $contact = explode('Phone',$entry->nodeValue);
                            $contact  = str_replace('-',' ',$contact[1]);
                            $branch_contact = $contact;
                            if($branch_contact != '')
            	            {
            	                $update_cond = array('bbi_id' => $bbi_id);
                	        	$update_data = array('branch_contact' => $branch_contact);
                	        	echo '<pre>';
                	        	print_r($update_data);
                	        	
        		                $update = $this->Home_model->update_record('bank_branch_info',$update_data,$update_cond);    
            	            }
                        }
                        
                    }
                   $count++;
                    
                }
            //}
            $j++;
	    }
	    
        die();
		
	//	echo '<pre>';
	//	print_r($banks);
	
	    $j = 1;
		foreach($banks as $bank)
	    {
	        if($j < 200)
	        {
    	        $code = $bank['ifsc_code'];
    	        $bbi_id = $bank['bbi_id'];
    	        
    	        $html = file_get_contents('https://cleartax.in/ifsc-code/indian-overseas-bank/tirunelveli/tirunelveli-town/'.$code.'/');
    	        
    	        if($html)
    	        {
    	            $doc = DOMDocument::loadHTML($html);
    	
                    
            		$xpath = new DOMXPath($doc);
            		$query = "//span[@class='font-semibold break-all']";
            		$entries = $xpath->query($query);
            	
            	    $i = 1;
            		foreach($entries as $entry)
            	    {
            	            if($i == 10)
            	            {
                	        	$branch_contact = $entry->nodeValue;
                	        	if($branch_contact != '')
                	            {
                	                $update_cond = array('bbi_id' => $bbi_id);
                    	        	$update_data = array('branch_contact' => $branch_contact);
            		                $update = $this->Home_model->update_record('bank_branch_info',$update_data,$update_cond);    
                	            }
                	        	
            	            }
            	            $i++;
            	    }
    	        }
    	        
    	    
	        }
	        $j++;
	        
	    }
	    
		
	}
	
	function profile($cat_alias=null,$profile_alias=null)
	{
		$profile_alias_data = explode('-',$profile_alias);
		$profile_id = $profile_alias_data[0];
		$cat_alias = $cat_alias.'-in';
		$cat_cond = array('cat_view_url' => $cat_alias);
		$cat_data = $this->Home_model->get_result('category',$cat_cond);

		$cat_id = $cat_data[0]['cat_id'];
		$cat_image = $cat_data[0]['cat_image'];

		if($cat_id && $profile_id)
		{
			$web_condition = array('profile_id' => $profile_id,'cat_id' => $cat_id);
			$website = $this->Home_model->get_result('websites',$web_condition);
			
			$data['website'] = $website;
			
			$ws_id = $website[0]['ws_id'];
			$cond = array('ws_id' => $ws_id);
			$data['website_services'] = $this->Home_model->get_result('website_services',$cond);
			$data['website_teams'] = $this->Home_model->get_result('website_teams',$cond);
			$data['website_gallery'] = $this->Home_model->get_result('website_gallery',$cond);

			$color_pallet_id = $website[0]['color_pallet_id'];
			$color_cond = array('wcp_id' => $color_pallet_id);
			$data['website_color_pallet'] = $this->Home_model->get_result('website_color_pallets',$color_cond);
			$data['cat_image'] = $cat_image;
			

		}
		
		$this->load->view('onepage',$data);
	}
}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */



