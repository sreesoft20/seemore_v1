<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Crone extends CI_Controller {
	public function __construct() {
        parent::__construct();
        $this->load->model(array('Home_model'));
    }

    

	function gold_rate_today()
	{
		date_default_timezone_set("Asia/Kolkata");
		
		$date = date('Y-m-d H:i:s');
		
		
			 $html = file_get_contents('https://www.thangamayil.com');
			 
        	 $doc = DOMDocument::loadHTML($html);

		   
			$xpath = new DOMXPath($doc);
			$query = "//span[@class='price']";
			$entries = $xpath->query($query);
			
			$date = date('Y-m-d');
		
		     
			$i = 1;
		    foreach ($entries as $entry) {
		        	echo '<pre>';
		        	if($i == 1){
            			$gold_gram = 18;
		        	}
		        	if($i == 2){
            			$gold_gram = 22;
		        	}
		        	if($i == 3){
            			$gold_gram = 24;
		        	}
		        	if($i == 4){
            			$silver_gram = 22;
            			$silver_rate = explode('₹',$entry->nodeValue);
            			$silver_rate_val = $silver_rate[1];
            			$gram = array('1','8','10');
            			for($k = 0; $k < count($gram); $k++)
					    {
					        $silver_rate_val = $gram[$k] * $silver_rate_val;
            			    $silver_data = ['date' => $date,'gram' => $gram[$k], 'today_rate' => $silver_rate_val,'region' => 'chennai'];
            			    
            			    $silver_cond = array('date' => $date,'gram' => $gram[$k], 'region' => 'chennai');
    						$is_silver_exists = $this->Home_model->get_result('silver_information',$silver_cond,'single'); 
    						if(count($is_silver_exists) > 0)
    						{
    							$update_sil_cond = array('silver_info_id' => $is_silver_exists['silver_info_id']);
    							$silver_info = $this->Home_model->update_record('silver_information',$silver_data,$update_sil_cond);
    						}
    						else
    						{
    							$silver_info = $this->Home_model->insert_record('silver_information',$silver_data);	
    						}
    						
					    }
		        	}
		        	else
		            {
		            	$gold_rate_val = explode('₹',$entry->nodeValue);
		            	$gold_data = ['date' => $date,'carat' => $gold_gram,'today_rate' => $gold_rate_val[1],'region' => 'chennai'];
		            	
		            	$gold_cond = array('date' => $date,'carat' => $gold_gram,'region' => 'chennai');
            			$is_gold_exists = $this->Home_model->get_result('gold_information',$gold_cond,'single'); 
            			if(count($is_gold_exists) > 0)
            			{
            			    $update_cond = array('gold_info_id' => $is_gold_exists['gold_info_id']);
            				$gold_info = $this->Home_model->update_record('gold_information',$gold_data,$update_cond);
            			}
            			else
            			{
            			    
            				$gold_info = $this->Home_model->insert_record('gold_information',$gold_data);	
            			}
            			
            			
		                
		            }
		           
				$i++;
		    }
		    
		    
		   /*
		   
			foreach ($entries as $entry) {
				
				if($i == 1){

						$value = $entry->nodeValue;
						$gold = explode('= Rs.',$value[0]);
						$gold_rate_val = trim($gold[1]); 
						$silver = explode('= Rs.',$value[1]);
						$silver_rate_val = trim($silver[1]); 
						$platinum = explode('= Rs.',$value[2]);
						$platinum_rate = trim($platinum[1]); 
						
						
    				
    				    $carat = '22';
						$gram = array('1','8','10','100');
						$date = date('Y-m-d');
						
						
				
				        for($k = 0; $k < count($gram); $k++)
					    {
					        $gold_rate = $gold_rate_val * $gram[$k];
					        $gold_data = ['date' => $date,'gram' => $gram[$k],'carat' => $carat,'today_rate' => $gold_rate,'region' => 'chennai'];
					        
					        
					        $silver_rate = $silver_rate_val * $gram[$k];
					        $silver_data = ['date' => $date,'bgram' => $gram[$k],'today_rate' => $silver_rate,'region' => 'chennai'];
					        
                			$gold_cond = array('date' => $date,'gram' => $gram[$k],'carat' => $carat,'region' => 'chennai');
    						$is_gold_exists = $this->Home_model->get_result('gold_information',$gold_cond,'single'); 
    						if(count($is_gold_exists) > 0)
    						{
    						    $update_cond = array('gold_info_id' => $is_gold_exists['gold_info_id']);
    							$gold_info = $this->Home_model->update_record('gold_information',$gold_data,$update_cond);
    						}
    						else
    						{
    						    
    							$gold_info = $this->Home_model->insert_record('gold_information',$gold_data);	
    						}
    						
    						
    						
    						$silver_cond = array('date' => $date,'gram' => $gram[$k],'region' => 'chennai');
    						$is_silver_exists = $this->Home_model->get_result('silver_information',$silver_cond,'single'); 
    						if(count($is_silver_exists) > 0)
    						{
    							$update_sil_cond = array('silver_info_id' => $is_silver_exists['silver_info_id']);
    							$silver_info = $this->Home_model->update_record('silver_information',$silver_data,$update_sil_cond);
    						}
    						else
    						{
    							$silver_info = $this->Home_model->insert_record('silver_information',$silver_data);	
    						}
    						
    						
					    }   
					
				}	
				$i++;	
				

			}
			
			*/
	}
	

/*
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

*/

	function petrol_rate_today()
	{
    	$html = file_get_contents('https://www.ndtv.com/fuel-prices/petrol-price-in-tamil-nadu-state');
		$doc = DOMDocument::loadHTML($html);

		date_default_timezone_set("Asia/Kolkata");

		$xpath = new DOMXPath($doc);

        
        
		$query = "//table[@class='font-16 color-blue short-nm']/tbody/tr";
		$entries = $xpath->query($query);
		
	
		$i = 1;
		foreach ($entries as $entry) {
					$val = array_filter(explode(' ₹/L',$entry->nodeValue));
					
                    $string = preg_replace('/\s+/', '', $val);
                	$price = (float) filter_var($string[0], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
				    $names = explode($price,$string[0]);
				  	$rate = $price;
					$city = $names[0];
					
					$date = date('Y-m-d');

					$gold_data = ['date' => $date,'today_price' => trim($rate),'region' => $city];
    
                    if($rate != 0)
                    {
                        $cond = array('date' => $date,'region' => $city);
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
		$html = file_get_contents('https://www.ndtv.com/fuel-prices/diesel-price-in-tamil-nadu-state');
		$doc = DOMDocument::loadHTML($html);

		date_default_timezone_set("Asia/Kolkata");

		$xpath = new DOMXPath($doc);

        
        
		$query = "//table[@class='font-16 color-blue short-nm']/tbody/tr";
		$entries = $xpath->query($query);
		
	
		$i = 1;
		foreach ($entries as $entry) {
					$val = array_filter(explode(' ₹/L',$entry->nodeValue));
					
                    $string = preg_replace('/\s+/', '', $val);
                	$price = (float) filter_var($string[0], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
				    $names = explode($price,$string[0]);
				  	$rate = $price;
					$city = $names[0];
					
					$date = date('Y-m-d');

					$gold_data = ['date' => $date,'today_price' => trim($rate),'region' => $city];
    
        
                    if($rate != 0)
                    {
                        $cond = array('date' => $date,'region' => $city);
    					$is_exists = $this->Home_model->get_result('diesel_information',$cond,'single'); 
    					if(count($is_exists) > 0)
    					{
    						$update_cond = array('petrol_info_id' => $is_exists['petrol_info_id']);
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
	 
		date_default_timezone_set("Asia/Kolkata");   
		$date = date('Y-m-d');
			
// 		https://json.bselivefeeds.indiatimes.com/ET_Community/liveindices?outputtype=json&indexid=2369&exchange=1&company=true&pagesize=1
		$nifty_url = file_get_contents('https://etmarketsapis.indiatimes.com/ET_Stats/getIndexByIds?pagesize=30&exchange=47&sortby=currentprice&sortorder=desc&indexid=2365&company=true&marketcap=&pageno=1');

        
        $nifty_res = json_decode($nifty_url)->searchresult[0];
        
        $sensex_data = ['date' => $date,'open' => $nifty_res->openIndexValue,'high' => $nifty_res->highIndexValue,'low' => $nifty_res->lowIndexValue,'current' => $nifty_res->currentIndexValue,'change' => $nifty_res->changeValue,'prev_day_close' => $nifty_res->closeIndexValue];
        
        
        $cond = array('date' => $date);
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
		
       
        
        
        // SENSEX COMPANY INFORMATION //
		
        $sensex_company_result = $nifty_res->companies;
        
        if(isset($sensex_company_result))
        {
            for($x = 0; $x < count($sensex_company_result); $x++)
            {
                $sensex_comp_data = ['date' => $date,'companyName' => $sensex_company_result[$x]->companyName,'lastTradedPrice' => $sensex_company_result[$x]->current,'netChange' => $sensex_company_result[$x]->change,'percentChange' => $sensex_company_result[$x]->percentChange,'volume' => $sensex_company_result[$x]->volumeInLacs,'totalTradedValue_Crs' => $sensex_company_result[$x]->turnover,'monthlyPercentageChange' => $sensex_company_result[$x]->monthChange,'yearlyPercentageChange' => $sensex_company_result[$x]->yearChange];
                
                $comp_cond = array('date' => $date,'companyName' => $sensex_company_result[$x]->companyName);
        		$is_comp_exists = $this->Home_model->get_result('sensex_company_information',$comp_cond,'single'); 
        		if(count($is_comp_exists) > 0)
        		{
        			$update_comp_cond = array('sci_id' => $is_comp_exists['sci_id']);
        			$sensex_comp_info = $this->Home_model->update_record('sensex_company_information',$sensex_comp_data,$update_comp_cond);
        		
        		}
        		else
        		{
        			$sensex_comp_info = $this->Home_model->insert_record('sensex_company_information',$sensex_comp_data);	
        		}
                
            }
            
        }
        
        // SENSEX COMPANY INFORMATION //
        
        /*
        
        	
	    $html = file_get_contents('https://economictimes.indiatimes.com/indices/nifty_50_companies');
		$doc = DOMDocument::loadHTML($html);


		$xpath = new DOMXPath($doc);

        $query = "//div[@class='dataList']/ul/li";
//  		$query = "/div[@class='topMarkbox']/div";
		$entries = $xpath->query($query);
		
		echo '<pre>';
		print_r($entries);
	
		
		$i = 1;
		$j = 1;
		$sensex_array = array();
		foreach ($entries as $entry) {
		    
		    
		echo '<pre>';
		print_r($entry);
	//	die();
	
		    if($i < 12)
		    {
		    	echo '<pre>';
	        	//print_r($entry);
	        	$string = $entry->nodeValue;
	        	echo '<pre>';
	        	//print_r($string);
	        	
	        	/*
	        	$price = (float) filter_var($string, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
				$names = explode($price,$string);
				echo '<pre>';
	        	print_r($price);
	        	echo '<pre>';
	        	print_r($names[1]);
	        	$str_value = $price.''.$names[1];
	        	$str_count = strlen($str_value);
	        	echo '<pre>';
	        	
	        	print_r($str_value);
	        	print_r($str_count);
	        	
	        	print_r($names[0]);
	        	
	        	$result = substr($str_value, -7, -5);
	        	
	        	
	        	$nifty_array[$j][] = $string;
	        	if($i == 11)
	            {
	                $i = 1;
	                $j++;
	            }
	            
	            
		    }
			$i++;
			echo '<pre>';
	        
		}
		print_r($nifty_array);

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
		*/
	}

	function nifty_today()
	{
		date_default_timezone_set("Asia/Kolkata");   
		$date = date('Y-m-d');
		
// 		https://json.bselivefeeds.indiatimes.com/ET_Community/liveindices?outputtype=json&indexid=2369&exchange=1&company=true&pagesize=1
		$nifty_url = file_get_contents('https://json.bselivefeeds.indiatimes.com/ET_Community/liveindices?outputtype=json&indexid=2369&exchange=1&company=true&pagesize=50&sortby=percentchange&sortorder=desc&callback=objIndices.getDataCB&language=&old=17014.35');



    
        $json = explode('objIndices.getDataCB(',$nifty_url);
        $js_val = substr($json[1], 0, -2);
        
        
        $nifty_res = json_decode($js_val)->searchresult->index;
        
        
        $nifty_data = ['date' => $date,'open' => $nifty_res->indexvalue->openprice,'high' => $nifty_res->indexvalue->highprice,'low' => $nifty_res->indexvalue->lowprice,'current' => $nifty_res->indexvalue->lastvalue,'change' => $nifty_res->indexvalue->changevalue,'prev_day_close' => $nifty_res->indexvalue->previousclose];
        
        $cond = array('date' => $date);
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
		
		
		// NIFTY Company INFORMATION //
		
		
		
        $nifty_company_result = json_decode($js_val)->searchresult->response;
        
        if(isset($nifty_company_result))
        {
            for($x = 0; $x < count($nifty_company_result); $x++)
            {
                $nifty_comp_data = ['date' => $date,'companyName' => $nifty_company_result[$x]->companyName,'lastTradedPrice' => $nifty_company_result[$x]->lastTradedPrice,'netChange' => $nifty_company_result[$x]->netChange,'percentChange' => $nifty_company_result[$x]->percentChange,'volume' => $nifty_company_result[$x]->volume,'totalTradedValue_Crs' => $nifty_company_result[$x]->totalTradedValue_Crs,'monthlyPercentageChange' => $nifty_company_result[$x]->monthlyPercentageChange,'yearlyPercentageChange' => $nifty_company_result[$x]->yearlyPercentageChange];
                
                $comp_cond = array('date' => $date,'companyName' => $nifty_company_result[$x]->companyName);
        		$is_comp_exists = $this->Home_model->get_result('nifty_company_information',$comp_cond,'single'); 
        		if(count($is_comp_exists) > 0)
        		{
        			$update_comp_cond = array('nci_id' => $is_comp_exists['nci_id']);
        			$nifty_comp_info = $this->Home_model->update_record('nifty_company_information',$nifty_comp_data,$update_comp_cond);
        		
        		}
        		else
        		{
        			$nifty_comp_info = $this->Home_model->insert_record('nifty_company_information',$nifty_comp_data);	
        		}
                
            }
        }
       
        
        	// NIFTY Company INFORMATION //
		
		
		
        /*
	    $html = file_get_contents('https://economictimes.indiatimes.com/indices/nifty_50_companies');
		$doc = DOMDocument::loadHTML($html);


		$xpath = new DOMXPath($doc);

        $query = "//div[@class='dataList']/ul/li";
//  		$query = "/div[@class='topMarkbox']/div";
		$entries = $xpath->query($query);
		
		echo '<pre>';
		print_r($entries);
	
		
		$i = 1;
		$j = 1;
		$sensex_array = array();
		foreach ($entries as $entry) {
		    
		    
		echo '<pre>';
		print_r($entry);
	//	die();
	
		    if($i < 12)
		    {
		    	echo '<pre>';
	        	//print_r($entry);
	        	$string = $entry->nodeValue;
	        	echo '<pre>';
	        	//print_r($string);
	        	
	        
	        	
	        	
	        	$nifty_array[$j][] = $string;
	        	if($i == 11)
	            {
	                $i = 1;
	                $j++;
	            }
	            
	            
		    }
			$i++;
			echo '<pre>';
	        
		}
		print_r($nifty_array);
        die();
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
		*/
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
	//	$html = file_get_contents('https://tamil.news18.com/tamil-nadu/');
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

    /*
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
		$map = '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

    
		foreach ($entries as $entry) {
			if($entry->nodeValue)
			{
			  	$map .= "\t\t<url>\n\t\t\t<loc>$entry->nodeValue</loc>\n";
				$map .= "\t\t\t<lastmod>$date</lastmod>\n";
				$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
				$map .= "\t\t\t<priority>1.0</priority>\n";
				$map .= "\t\t</url>\n\n";
			}
			
		}

		$map .= '</urlset>';

		$fh = fopen($file_name, 'w');
        fwrite($fh, $map);
        fclose($fh);

	}
	*/
	
	function build_sitemaps()
	{
		
		$base_url_data = "https://www.seemore.in/,https://www.seemore.in/about,https://www.seemore.in/beauty-parlour,https://www.seemore.in/building-material-suppliers,https://www.seemore.in/cabs,https://www.seemore.in/catering-services,https://www.seemore.in/construction,https://www.seemore.in/covering-jewellery-shops,https://www.seemore.in/diesel-rate-in-tamilnadu,https://www.seemore.in/electricians,https://www.seemore.in/finance,https://www.seemore.in/gold-rate-in-tamilnadu,https://www.seemore.in/healthcare,https://www.seemore.in/hospitals,https://www.seemore.in/lab-centers,https://www.seemore.in/marriage-decorators,https://www.seemore.in/marriage-halls,https://www.seemore.in/matiromony-services,https://www.seemore.in/medicals,https://www.seemore.in/mla-list,https://www.seemore.in/news-list,https://www.seemore.in/nifty,https://www.seemore.in/painters,https://www.seemore.in/building-design-planners,https://www.seemore.in/petrol-rate-in-tamilnadu,https://www.seemore.in/photography,https://www.seemore.in/plumbers,https://www.seemore.in/politics,https://www.seemore.in/properties,https://www.seemore.in/sensex,https://www.seemore.in/silver-rate-in-tamilnadu,https://www.seemore.in/tn-collectors,https://www.seemore.in/wedding,https://www.seemore.in/sitemap,https://www.seemore.in/sitemap/beauty-parlour,https://www.seemore.in/sitemap/building-material-suppliers,https://www.seemore.in/sitemap/cabs,https://www.seemore.in/sitemap/catering-services,https://www.seemore.in/sitemap/covering-jewellery-shops,https://www.seemore.in/sitemap/electricians,https://www.seemore.in/sitemap/hospitals,https://www.seemore.in/sitemap/lab-centers,https://www.seemore.in/sitemap/marriage-decorators,https://www.seemore.in/sitemap/marriage-halls,https://www.seemore.in/sitemap/matiromony-services,https://www.seemore.in/sitemap/medicals,https://www.seemore.in/sitemap/photography,https://www.seemore.in/sitemap/plumbers,https://www.seemore.in/sitemap/properties,https://www.seemore.in/sports/cricket/ipl/,https://www.seemore.in/sitemap/banks,https://www.seemore.in/astrologers,https://www.seemore.in/furniture-dealers,https://www.seemore.in/readymade-shops,https://www.seemore.in/online-ads-in-tamilnadu,https://www.seemore.in/schools";



        date_default_timezone_set("Asia/Kolkata");
      	//$date1 = date('Y-m-dTH:i:sP', time());
      	$date = date('Y-m-d');

		$base_data_values = explode(',', $base_url_data);
		$file_name = 'sitemaps/lists-sitemap.xml';
        $map = '<urlset xmlns="https://www.sitemaps.org/schemas/sitemap/0.9">';
		
		foreach($base_data_values as $base_urls)
		{
			$map .= "\t\t<url>\n\t\t\t<loc>$base_urls</loc>\n";
			$map .= "\t\t\t<lastmod>$date</lastmod>\n";
			$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
			$map .= "\t\t\t<priority>1.0</priority>\n";
			$map .= "\t\t</url>\n\n";

		}



	   $map .= '</urlset>';

	   $fh = fopen($file_name, 'w');
       fwrite($fh, $map);
       fclose($fh);


        $tables = array('beauty_parlors','building_material_suppliers','building_design_planners','cabs','catering_services','covering_jwellery_shops','electricians','hospitals','lab_centres','marriage_decorators','marriage_halls','matrimonial_services','medicals','painters','building_design_planners','photographers','plumbers','properties','banks','astrologers','furniture_dealers','readymade_shops','schools');
        foreach ($tables as $table) 
        {
        	if($table == 'hospitals')
        	{
        		$file_name = 'sitemaps/hospitals-sitemap.xml';
        		$map = '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
		
        		$cities = $this->Home_model->get_hospital_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$url = 'https://www.seemore.in/hospital-list-in-'.trim($cities[$i]['hospital_city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>1.0</priority>\n";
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
							$map .= "\t\t\t<priority>1.0</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}

        			}
        		}
	        	
	        	$map .= '</urlset>';


			   $fh = fopen($file_name, 'w');
		       fwrite($fh, $map);
		       fclose($fh);

        	}
        	else if($table == 'medicals')
        	{
        		$file_name = 'sitemaps/medicals-sitemap.xml';
        		$map = '<urlset xmlns="https://www.sitemaps.org/schemas/sitemap/0.9">';
		
        		$cities = $this->Home_model->get_medical_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$url = 'https://www.seemore.in/medicals-list-in-'.trim($cities[$i]['med_city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>1.0</priority>\n";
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
							$map .= "\t\t\t<priority>1.0</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}

        			}
        		}

        		$map .= '</urlset>';


			   $fh = fopen($file_name, 'w');
		       fwrite($fh, $map);
		       fclose($fh);
        	}
        	else if($table == 'lab_centres')
        	{
        		$file_name = 'sitemaps/lab-centers-sitemap.xml';
        		$map = '<urlset xmlns="https://www.sitemaps.org/schemas/sitemap/0.9">';
		
        		$cities = $this->Home_model->get_lab_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$url = 'https://www.seemore.in/lab-centers-list-in-'.trim($cities[$i]['city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>1.0</priority>\n";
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
							$map .= "\t\t\t<priority>1.0</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}

        			}
        		}

        		$map .= '</urlset>';


			   $fh = fopen($file_name, 'w');
		       fwrite($fh, $map);
		       fclose($fh);
        	}
        	else if($table == 'building_material_suppliers')
        	{
        		$file_name = 'sitemaps/building-material-suppliers-sitemap.xml';
        		$map = '<urlset xmlns="https://www.sitemaps.org/schemas/sitemap/0.9">';
		
        		$cities = $this->Home_model->get_building_material_suppliers_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$url = 'https://www.seemore.in/building-material-suppliers-list-in-'.trim($cities[$i]['city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>1.0</priority>\n";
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
							$map .= "\t\t\t<priority>1.0</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}

        			}

        		}

        		$map .= '</urlset>';


			   $fh = fopen($file_name, 'w');
		       fwrite($fh, $map);
		       fclose($fh);
        	}
        	else if($table == 'building_design_planners')
        	{
        		$file_name = 'sitemaps/building-design-planners-sitemap.xml';
        		$map = '<urlset xmlns="https://www.sitemaps.org/schemas/sitemap/0.9">';
		
        		$cities = $this->Home_model->get_building_design_planners_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$url = 'https://www.seemore.in/building-design-planners-list-in-'.trim($cities[$i]['city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>1.0</priority>\n";
						$map .= "\t\t</url>\n\n";
						
					}

					$cond = array('city_alias' => $cities[$i]['city_alias'],'is_delete' => 0);
					$columns = array('build_plan_id','alias');
					$profile_data = $this->Home_model->get_selected_result($table,$columns,$cond);
					
					for($j = 0; $j < count($profile_data); $j++)
        			{
        				$profile_url = 'https://www.seemore.in/'.$profile_data[$j]['build_plan_id'].'-'.$profile_data[$j]['alias'].'-building-design-planners-in-'.trim($cities[$i]['city_alias']);

        				if($profile_url)
						{
							$map .= "\t\t<url>\n\t\t\t<loc>$profile_url</loc>\n";
							$map .= "\t\t\t<lastmod>$date</lastmod>\n";
							$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
							$map .= "\t\t\t<priority>1.0</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}

        			}

        		}

        		$map .= '</urlset>';


			   $fh = fopen($file_name, 'w');
		       fwrite($fh, $map);
		       fclose($fh);
        	}
        	else if($table == 'electricians')
        	{
        		$file_name = 'sitemaps/electricians-sitemap.xml';
        		$map = '<urlset xmlns="https://www.sitemaps.org/schemas/sitemap/0.9">';
		
        		$cities = $this->Home_model->get_electricians_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$url = 'https://www.seemore.in/electricians-list-in-'.trim($cities[$i]['elect_city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>1.0</priority>\n";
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
							$map .= "\t\t\t<priority>1.0</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}

        			}

        		}
        		$map .= '</urlset>';


			   $fh = fopen($file_name, 'w');
		       fwrite($fh, $map);
		       fclose($fh);
        	}
        	else if($table == 'painters')
        	{
        		$file_name = 'sitemaps/painters-sitemap.xml';
        		$map = '<urlset xmlns="https://www.sitemaps.org/schemas/sitemap/0.9">';
		
        		$cities = $this->Home_model->get_painters_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$url = 'https://www.seemore.in/painters-list-in-'.trim($cities[$i]['city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>1.0</priority>\n";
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
							$map .= "\t\t\t<priority>1.0</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}

        			}

        		}

        		$map .= '</urlset>';


			   $fh = fopen($file_name, 'w');
		       fwrite($fh, $map);
		       fclose($fh);
        	}
        	else if($table == 'plumbers')
        	{
        		$file_name = 'sitemaps/plumbers-sitemap.xml';
        		$map = '<urlset xmlns="https://www.sitemaps.org/schemas/sitemap/0.9">';
		
        		$cities = $this->Home_model->get_plumbers_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$url = 'https://www.seemore.in/plumbers-list-in-'.trim($cities[$i]['plumb_city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>1.0</priority>\n";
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
							$map .= "\t\t\t<priority>1.0</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}

        			}

        		}

        		$map .= '</urlset>';


			   $fh = fopen($file_name, 'w');
		       fwrite($fh, $map);
		       fclose($fh);
        	}
        	else if($table == 'building_design_planners')
        	{
        		$file_name = 'sitemaps/building_design_planners-sitemap.xml';
        		$map = '<urlset xmlns="https://www.sitemaps.org/schemas/sitemap/0.9">';
		
        		$cities = $this->Home_model->get_build_planners_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$url = 'https://www.seemore.in/building-design-planners-list-in-'.trim($cities[$i]['city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>1.0</priority>\n";
						$map .= "\t\t</url>\n\n";
						
					}

					$cond = array('city_alias' => $cities[$i]['city_alias'],'is_delete' => 0);
					$columns = array('build_plan_id','alias');
					$profile_data = $this->Home_model->get_selected_result($table,$columns,$cond);
					
					for($j = 0; $j < count($profile_data); $j++)
        			{
        				$profile_url = 'https://www.seemore.in/'.$profile_data[$j]['build_plan_id'].'-'.$profile_data[$j]['alias'].'-building-design-planners-in-'.trim($cities[$i]['city_alias']);

        				if($profile_url)
						{
							$map .= "\t\t<url>\n\t\t\t<loc>$profile_url</loc>\n";
							$map .= "\t\t\t<lastmod>$date</lastmod>\n";
							$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
							$map .= "\t\t\t<priority>1.0</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}

        			}

        		}

        		$map .= '</urlset>';


			   $fh = fopen($file_name, 'w');
		       fwrite($fh, $map);
		       fclose($fh);
        	}
        	else if($table == 'beauty_parlors')
        	{
        		$file_name = 'sitemaps/beauty-parlour-sitemap.xml';
        		$map = '<urlset xmlns="https://www.sitemaps.org/schemas/sitemap/0.9">';
		
        		$cities = $this->Home_model->get_beauty_parlours_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$url = 'https://www.seemore.in/beauty-parlour-list-in-'.trim($cities[$i]['city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>1.0</priority>\n";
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
							$map .= "\t\t\t<priority>1.0</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}

        			}

        		}

        		$map .= '</urlset>';


			   $fh = fopen($file_name, 'w');
		       fwrite($fh, $map);
		       fclose($fh);
        	}
        	else if($table == 'cabs')
        	{
        		$file_name = 'sitemaps/cabs-sitemap.xml';
        		$map = '<urlset xmlns="https://www.sitemaps.org/schemas/sitemap/0.9">';
		
        		$cities = $this->Home_model->get_cabs_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$url = 'https://www.seemore.in/cabs-list-in-'.trim($cities[$i]['cab_city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>1.0</priority>\n";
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
							$map .= "\t\t\t<priority>1.0</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}

        			}

        		}

        		$map .= '</urlset>';


			   $fh = fopen($file_name, 'w');
		       fwrite($fh, $map);
		       fclose($fh);
        	}
        	else if($table == 'catering_services')
        	{
        		$file_name = 'sitemaps/catering-services-sitemap.xml';
        		$map = '<urlset xmlns="https://www.sitemaps.org/schemas/sitemap/0.9">';
		
        		$cities = $this->Home_model->get_catering_services_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$url = 'https://www.seemore.in/catering-services-list-in-'.trim($cities[$i]['city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>1.0</priority>\n";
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
							$map .= "\t\t\t<priority>1.0</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}

        			}

        		}
        		$map .= '</urlset>';


			   $fh = fopen($file_name, 'w');
		       fwrite($fh, $map);
		       fclose($fh);
        	}
        	else if($table == 'covering_jwellery_shops')
        	{
        		$file_name = 'sitemaps/covering-jewellery-shops-sitemap.xml';
        		$map = '<urlset xmlns="https://www.sitemaps.org/schemas/sitemap/0.9">';
		
        		$cities = $this->Home_model->get_covering_jewellery_shops_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$url = 'https://www.seemore.in/covering-jewellery-shops-list-in-'.trim($cities[$i]['city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>1.0</priority>\n";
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
							$map .= "\t\t\t<priority>1.0</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}

        			}
        		}
        		$map .= '</urlset>';


			   $fh = fopen($file_name, 'w');
		       fwrite($fh, $map);
		       fclose($fh);
        	}
        	else if($table == 'marriage_decorators')
        	{
        		$file_name = 'sitemaps/marriage-decorators-sitemap.xml';
        		$map = '<urlset xmlns="https://www.sitemaps.org/schemas/sitemap/0.9">';
		
        		$cities = $this->Home_model->get_marriage_decorators_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$url = 'https://www.seemore.in/marriage-decorators-list-in-'.trim($cities[$i]['city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>1.0</priority>\n";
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
							$map .= "\t\t\t<priority>1.0</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}

        			}

        		}

        		$map .= '</urlset>';


			   $fh = fopen($file_name, 'w');
		       fwrite($fh, $map);
		       fclose($fh);
        	}
        	else if($table == 'marriage_halls')
        	{
        		$file_name = 'sitemaps/marriage-halls-sitemap.xml';
        		$map = '<urlset xmlns="https://www.sitemaps.org/schemas/sitemap/0.9">';
		
        		$cities = $this->Home_model->get_marriage_halls_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$url = 'https://www.seemore.in/marriage-halls-list-in-'.trim($cities[$i]['city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>1.0</priority>\n";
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
							$map .= "\t\t\t<priority>1.0</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}

        			}

        		}
        		$map .= '</urlset>';


			   $fh = fopen($file_name, 'w');
		       fwrite($fh, $map);
		       fclose($fh);
        	}
        	else if($table == 'matrimonial_services')
        	{
        		$file_name = 'sitemaps/matiromony-services-sitemap.xml';
        		$map = '<urlset xmlns="https://www.sitemaps.org/schemas/sitemap/0.9">';
		
        		$cities = $this->Home_model->get_matiromony_services_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$url = 'https://www.seemore.in/matiromony-services-list-in-'.trim($cities[$i]['city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>1.0</priority>\n";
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
							$map .= "\t\t\t<priority>1.0</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}

        			}
        		}
        		$map .= '</urlset>';


			   $fh = fopen($file_name, 'w');
		       fwrite($fh, $map);
		       fclose($fh);
        	}
        	else if($table == 'photographers')
        	{
        		$file_name = 'sitemaps/photography-sitemap.xml';
        		$map = '<urlset xmlns="https://www.sitemaps.org/schemas/sitemap/0.9">';
		
        		$cities = $this->Home_model->get_photography_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$url = 'https://www.seemore.in/photography-list-in-'.trim($cities[$i]['city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>1.0</priority>\n";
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
							$map .= "\t\t\t<priority>1.0</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}

        			}
        		}
        		$map .= '</urlset>';


			   $fh = fopen($file_name, 'w');
		       fwrite($fh, $map);
		       fclose($fh);
        	}
        	else if($table == 'astrologers')
        	{
        		$file_name = 'sitemaps/astrologers-sitemap.xml';
        		$map = '<urlset xmlns="https://www.sitemaps.org/schemas/sitemap/0.9">';
		
        		$cities = $this->Home_model->get_astrologers_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$url = 'https://www.seemore.in/astrologers-list-in-'.trim($cities[$i]['city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>1.0</priority>\n";
						$map .= "\t\t</url>\n\n";
						
					}

					$cond = array('city_alias' => $cities[$i]['city_alias'],'is_delete' => 0);
					$columns = array('ast_id','alias');
					$profile_data = $this->Home_model->get_selected_result($table,$columns,$cond);
					
					for($j = 0; $j < count($profile_data); $j++)
        			{
        				$profile_url = 'https://www.seemore.in/'.$profile_data[$j]['ast_id'].'-'.$profile_data[$j]['alias'].'-astrologers-in-'.trim($cities[$i]['city_alias']);

        				if($profile_url)
						{
							$map .= "\t\t<url>\n\t\t\t<loc>$profile_url</loc>\n";
							$map .= "\t\t\t<lastmod>$date</lastmod>\n";
							$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
							$map .= "\t\t\t<priority>1.0</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}

        			}

        		}
        		$map .= '</urlset>';


			   $fh = fopen($file_name, 'w');
		       fwrite($fh, $map);
		       fclose($fh);
        	}
        	else if($table == 'furniture_dealers')
        	{
        		$file_name = 'sitemaps/furniture-dealers-sitemap.xml';
        		$map = '<urlset xmlns="https://www.sitemaps.org/schemas/sitemap/0.9">';
		
        		$cities = $this->Home_model->get_furniture_dealers_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$url = 'https://www.seemore.in/furniture-dealers-list-in-'.trim($cities[$i]['city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>1.0</priority>\n";
						$map .= "\t\t</url>\n\n";
						
					}

					$cond = array('city_alias' => $cities[$i]['city_alias'],'is_delete' => 0);
					$columns = array('fd_id','alias');
					$profile_data = $this->Home_model->get_selected_result($table,$columns,$cond);
					
					for($j = 0; $j < count($profile_data); $j++)
        			{
        				$profile_url = 'https://www.seemore.in/'.$profile_data[$j]['fd_id'].'-'.$profile_data[$j]['alias'].'-furniture-dealers-in-'.trim($cities[$i]['city_alias']);

        				if($profile_url)
						{
							$map .= "\t\t<url>\n\t\t\t<loc>$profile_url</loc>\n";
							$map .= "\t\t\t<lastmod>$date</lastmod>\n";
							$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
							$map .= "\t\t\t<priority>1.0</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}

        			}

        		}
        		$map .= '</urlset>';


			   $fh = fopen($file_name, 'w');
		       fwrite($fh, $map);
		       fclose($fh);
        	}
        	else if($table == 'readymade_shops')
        	{
        		$file_name = 'sitemaps/readymade-shops-sitemap.xml';
        		$map = '<urlset xmlns="https://www.sitemaps.org/schemas/sitemap/0.9">';
		
        		$cities = $this->Home_model->get_readymade_shops_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$url = 'https://www.seemore.in/readymade-shops-list-in-'.trim($cities[$i]['city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>1.0</priority>\n";
						$map .= "\t\t</url>\n\n";
						
					}

					$cond = array('city_alias' => $cities[$i]['city_alias'],'is_delete' => 0);
					$columns = array('rs_id','alias');
					$profile_data = $this->Home_model->get_selected_result($table,$columns,$cond);
					
					for($j = 0; $j < count($profile_data); $j++)
        			{
        				$profile_url = 'https://www.seemore.in/'.$profile_data[$j]['rs_id'].'-'.$profile_data[$j]['alias'].'-readymade-shops-in-'.trim($cities[$i]['city_alias']);

        				if($profile_url)
						{
							$map .= "\t\t<url>\n\t\t\t<loc>$profile_url</loc>\n";
							$map .= "\t\t\t<lastmod>$date</lastmod>\n";
							$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
							$map .= "\t\t\t<priority>1.0</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}

        			}

        		}
        		$map .= '</urlset>';


			   $fh = fopen($file_name, 'w');
		       fwrite($fh, $map);
		       fclose($fh);
        	}
        	else if($table == 'properties')
        	{
        		$file_name = 'sitemaps/properties-sitemap.xml';
        		$map = '<urlset xmlns="https://www.sitemaps.org/schemas/sitemap/0.9">';
		
        		$cities = $this->Home_model->get_properties_cities();
        		for($i = 0; $i < count($cities); $i++)
        		{
    				$url = 'https://www.seemore.in/properties-list-in-'.trim($cities[$i]['city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>1.0</priority>\n";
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
							$map .= "\t\t\t<priority>1.0</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}

        			}
        		}
        		$map .= '</urlset>';


			   $fh = fopen($file_name, 'w');
		       fwrite($fh, $map);
		       fclose($fh);
        	}
        	else if($table == 'banks')
        	{
        		$file_name = 'sitemaps/banks-sitemap.xml';
        		$map = '<urlset xmlns="https://www.sitemaps.org/schemas/sitemap/0.9">';
		
        		$banks = $this->Home_model->get_result('banks');
        		
        		foreach($banks as $b)
        		{
        			$bank_alias = $b['bank_alias'];

        			if(!empty($bank_alias))
        			{
        				$url = 'https://www.seemore.in/banks/'.trim($bank_alias);
        			}

					if(!empty($url))
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>1.0</priority>\n";
						$map .= "\t\t</url>\n\n";
						
					}

					$cities = $this->Home_model->get_bank_cities($bank_alias);
	        		for($i = 0; $i < count($cities); $i++)
	        		{

	    				$url = 'https://www.seemore.in/banks/'.$bank_alias.'-in-'.trim($cities[$i]['city_alias']);
						if($url)
						{
							$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
							$map .= "\t\t\t<lastmod>$date</lastmod>\n";
							$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
							$map .= "\t\t\t<priority>1.0</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}

						$profile_data = $this->Home_model->get_branches($bank_alias,$cities[$i]['city_alias']);
						
						for($j = 0; $j < count($profile_data); $j++)
	        			{
	        				$profile_url = 'https://www.seemore.in/banks/'.$profile_data[$j]['bb_id'].'-'.$profile_data[$j]['branch_alias'].'-branch-in-'.trim($profile_data[$j]['city_alias']);

	        				if($profile_url)
							{
								$map .= "\t\t<url>\n\t\t\t<loc>$profile_url</loc>\n";
								$map .= "\t\t\t<lastmod>$date</lastmod>\n";
								$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
								$map .= "\t\t\t<priority>1.0</priority>\n";
								$map .= "\t\t</url>\n\n";
								
							}

	        			}
	        		}

        		}
        		$map .= '</urlset>';
                $fh = fopen($file_name, 'w');
		       fwrite($fh, $map);
		       fclose($fh);

        	}
        	else if($table == 'schools')
        	{
        		$file_name = 'schools-sitemap.xml';
        		$map = '<urlset xmlns="https://www.sitemaps.org/schemas/sitemap/0.9">';
		
        		$cities = $this->Home_model->get_school_cities();
        		
        		foreach($cities as $b)
        		{
        			$city_alias = $b['city_alias'];
        			$city_id    = $b['city_id'];

        			if(!empty($city_alias))
        			{
        				$url = 'https://www.seemore.in/schools-list-in-'.trim($city_alias);
        			}

					if(!empty($url))
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>1.0</priority>\n";
						$map .= "\t\t</url>\n\n";
						
					}

					if(!empty($city_alias))
        			{
        				$url = 'https://www.seemore.in/sitemaps/'.trim($city_alias).'-sitemap.xml';
        			}

					if(!empty($url))
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>1.0</priority>\n";
						$map .= "\t\t</url>\n\n";
						
					}

				}

				$map .= '</urlset>';

			   $fh = fopen($file_name, 'w');
		       fwrite($fh, $map);
		       fclose($fh);


        	}

        	
        }

        $sitemap_tables = array('lists','beauty-parlour','building-material-suppliers','cabs','catering-services','covering-jewellery-shops','electricians','hospitals','lab-centres','marriage-decorators','marriage-halls','matiromony-services','medicals','painters','photography','plumbers','properties','banks','astrologers','furniture-dealers','readymade-shops','schools');


        $file_name = 'sitemap.xml';
        $map = '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
		
        foreach ($sitemap_tables as $site_table) 
        {
        	$map .= "<sitemap>
						<loc>https://www.seemore.in/sitemaps/".$site_table."-sitemap.xml</loc>
						<lastmod>".$date."</lastmod>
					</sitemap>";

        }

        $cities = $this->Home_model->get_school_cities();
        		
		foreach($cities as $b)
		{
			$city_alias = $b['city_alias'];
			$map .= "<sitemap>
						<loc>https://www.seemore.in/sitemaps/".$city_alias."-schools-sitemap.xml</loc>
						<lastmod>".$date."</lastmod>
					</sitemap>";

		}


       $map .= "</sitemapindex>";
	   $fh = fopen($file_name, 'w');
       fwrite($fh, $map);
       fclose($fh);

	}
	
	function cities_build_sitemap_1()
	{


        date_default_timezone_set("Asia/Kolkata");
       
		$cities = $this->Home_model->get_school_cities(0,2);
        		
		foreach($cities as $b)
		{
			$city_alias = $b['city_alias'];
			$city_id    = $b['city_id'];

			$file_name = 'sitemaps/'.$city_alias.'-schools-sitemap.xml';
			$date = date('Y-m-d');
			$map = '<urlset xmlns="https://www.sitemaps.org/schemas/sitemap/0.9">';
			
				
				$sub_cities = $this->Home_model->get_school_sub_cities($city_id);
				for($i = 0; $i < count($sub_cities); $i++)
				{

					$url = 'https://www.seemore.in/schools-list-in-'.trim($city_alias).'/'.trim($sub_cities[$i]['city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>1.0</priority>\n";
						$map .= "\t\t</url>\n\n";
						
					}

					$cluster_data = $this->Home_model->get_school_taluk_clusters($city_id,$sub_cities[$i]['city_id']);

					for($j = 0; $j < count($cluster_data); $j++)
					{
						$cluster_url = 'https://www.seemore.in/schools-list-in-'.$cluster_data[$j]['main_city_alias'].'/'.$cluster_data[$j]['school_sub_city_alias'].'/'.trim($cluster_data[$j]['city_alias']);

						if($cluster_url)
						{
							$map .= "\t\t<url>\n\t\t\t<loc>$cluster_url</loc>\n";
							$map .= "\t\t\t<lastmod>$date</lastmod>\n";
							$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
							$map .= "\t\t\t<priority>1.0</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}


					}


				}


			$cities_schools = $this->Home_model->get_city_school_crone_data($city_id);
			for($j = 0; $j < count($cities_schools); $j++)
			{

				$url = 'https://www.seemore.in/'.trim($cities_schools[$j]['school_id']).'-'.trim($cities_schools[$j]['school_alias']).'-school-in-'.trim($cities_schools[$j]['school_sub_city_alias']).'-'.trim($cities_schools[$j]['city_alias']);
				if($url)
				{
					$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
					$map .= "\t\t\t<lastmod>$date</lastmod>\n";
					$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
					$map .= "\t\t\t<priority>1.0</priority>\n";
					$map .= "\t\t</url>\n\n";
					
				}
			}


			$map .= '</urlset>';
			$fh = fopen($file_name, 'w');
	       fwrite($fh, $map);
	       fclose($fh);

		}


		
	}
	
	function cities_build_sitemap_2()
	{


        date_default_timezone_set("Asia/Kolkata");
       
		$cities = $this->Home_model->get_school_cities(3,7);
        		
		foreach($cities as $b)
		{
			$city_alias = $b['city_alias'];
			$city_id    = $b['city_id'];

			$file_name = 'sitemaps/'.$city_alias.'-schools-sitemap.xml';
			$date = date('Y-m-d');
			$map = '<urlset xmlns="https://www.sitemaps.org/schemas/sitemap/0.9">';
			
				
				$sub_cities = $this->Home_model->get_school_sub_cities($city_id);
				for($i = 0; $i < count($sub_cities); $i++)
				{

					$url = 'https://www.seemore.in/schools-list-in-'.trim($city_alias).'/'.trim($sub_cities[$i]['city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>1.0</priority>\n";
						$map .= "\t\t</url>\n\n";
						
					}

					$cluster_data = $this->Home_model->get_school_taluk_clusters($city_id,$sub_cities[$i]['city_id']);

					for($j = 0; $j < count($cluster_data); $j++)
					{
						$cluster_url = 'https://www.seemore.in/schools-list-in-'.$cluster_data[$j]['main_city_alias'].'/'.$cluster_data[$j]['school_sub_city_alias'].'/'.trim($cluster_data[$j]['city_alias']);

						if($cluster_url)
						{
							$map .= "\t\t<url>\n\t\t\t<loc>$cluster_url</loc>\n";
							$map .= "\t\t\t<lastmod>$date</lastmod>\n";
							$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
							$map .= "\t\t\t<priority>1.0</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}


					}


				}


			$cities_schools = $this->Home_model->get_city_school_crone_data($city_id);
			for($j = 0; $j < count($cities_schools); $j++)
			{

				$url = 'https://www.seemore.in/'.trim($cities_schools[$j]['school_id']).'-'.trim($cities_schools[$j]['school_alias']).'-school-in-'.trim($cities_schools[$j]['school_sub_city_alias']).'-'.trim($cities_schools[$j]['city_alias']);
				if($url)
				{
					$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
					$map .= "\t\t\t<lastmod>$date</lastmod>\n";
					$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
					$map .= "\t\t\t<priority>1.0</priority>\n";
					$map .= "\t\t</url>\n\n";
					
				}
			}


			$map .= '</urlset>';
			$fh = fopen($file_name, 'w');
	       fwrite($fh, $map);
	       fclose($fh);

		}


		
	}
	
	function cities_build_sitemap_3()
	{


        date_default_timezone_set("Asia/Kolkata");
       
		$cities = $this->Home_model->get_school_cities(8,15);
        		
		foreach($cities as $b)
		{
			$city_alias = $b['city_alias'];
			$city_id    = $b['city_id'];

			$file_name = 'sitemaps/'.$city_alias.'-schools-sitemap.xml';
			$date = date('Y-m-d');
			$map = '<urlset xmlns="https://www.sitemaps.org/schemas/sitemap/0.9">';
			
				
				$sub_cities = $this->Home_model->get_school_sub_cities($city_id);
				for($i = 0; $i < count($sub_cities); $i++)
				{

					$url = 'https://www.seemore.in/schools-list-in-'.trim($city_alias).'/'.trim($sub_cities[$i]['city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>1.0</priority>\n";
						$map .= "\t\t</url>\n\n";
						
					}

					$cluster_data = $this->Home_model->get_school_taluk_clusters($city_id,$sub_cities[$i]['city_id']);

					for($j = 0; $j < count($cluster_data); $j++)
					{
						$cluster_url = 'https://www.seemore.in/schools-list-in-'.$cluster_data[$j]['main_city_alias'].'/'.$cluster_data[$j]['school_sub_city_alias'].'/'.trim($cluster_data[$j]['city_alias']);

						if($cluster_url)
						{
							$map .= "\t\t<url>\n\t\t\t<loc>$cluster_url</loc>\n";
							$map .= "\t\t\t<lastmod>$date</lastmod>\n";
							$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
							$map .= "\t\t\t<priority>1.0</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}


					}


				}


			$cities_schools = $this->Home_model->get_city_school_crone_data($city_id);
			for($j = 0; $j < count($cities_schools); $j++)
			{

				$url = 'https://www.seemore.in/'.trim($cities_schools[$j]['school_id']).'-'.trim($cities_schools[$j]['school_alias']).'-school-in-'.trim($cities_schools[$j]['school_sub_city_alias']).'-'.trim($cities_schools[$j]['city_alias']);
				if($url)
				{
					$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
					$map .= "\t\t\t<lastmod>$date</lastmod>\n";
					$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
					$map .= "\t\t\t<priority>1.0</priority>\n";
					$map .= "\t\t</url>\n\n";
					
				}
			}


			$map .= '</urlset>';
			$fh = fopen($file_name, 'w');
	       fwrite($fh, $map);
	       fclose($fh);

		}


		
	}
	
	function cities_build_sitemap_4()
	{


        date_default_timezone_set("Asia/Kolkata");
       
		$cities = $this->Home_model->get_school_cities(16,20);
        		
		foreach($cities as $b)
		{
			$city_alias = $b['city_alias'];
			$city_id    = $b['city_id'];

			$file_name = 'sitemaps/'.$city_alias.'-schools-sitemap.xml';
			$date = date('Y-m-d');
			$map = '<urlset xmlns="https://www.sitemaps.org/schemas/sitemap/0.9">';
			
				
				$sub_cities = $this->Home_model->get_school_sub_cities($city_id);
				for($i = 0; $i < count($sub_cities); $i++)
				{

					$url = 'https://www.seemore.in/schools-list-in-'.trim($city_alias).'/'.trim($sub_cities[$i]['city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>1.0</priority>\n";
						$map .= "\t\t</url>\n\n";
						
					}

					$cluster_data = $this->Home_model->get_school_taluk_clusters($city_id,$sub_cities[$i]['city_id']);

					for($j = 0; $j < count($cluster_data); $j++)
					{
						$cluster_url = 'https://www.seemore.in/schools-list-in-'.$cluster_data[$j]['main_city_alias'].'/'.$cluster_data[$j]['school_sub_city_alias'].'/'.trim($cluster_data[$j]['city_alias']);

						if($cluster_url)
						{
							$map .= "\t\t<url>\n\t\t\t<loc>$cluster_url</loc>\n";
							$map .= "\t\t\t<lastmod>$date</lastmod>\n";
							$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
							$map .= "\t\t\t<priority>1.0</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}


					}


				}


			$cities_schools = $this->Home_model->get_city_school_crone_data($city_id);
			for($j = 0; $j < count($cities_schools); $j++)
			{

				$url = 'https://www.seemore.in/'.trim($cities_schools[$j]['school_id']).'-'.trim($cities_schools[$j]['school_alias']).'-school-in-'.trim($cities_schools[$j]['school_sub_city_alias']).'-'.trim($cities_schools[$j]['city_alias']);
				if($url)
				{
					$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
					$map .= "\t\t\t<lastmod>$date</lastmod>\n";
					$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
					$map .= "\t\t\t<priority>1.0</priority>\n";
					$map .= "\t\t</url>\n\n";
					
				}
			}


			$map .= '</urlset>';
			$fh = fopen($file_name, 'w');
	       fwrite($fh, $map);
	       fclose($fh);

		}


		
	}
	
	function cities_build_sitemap_5()
	{


        date_default_timezone_set("Asia/Kolkata");
       
		$cities = $this->Home_model->get_school_cities(21,25);
        		
		foreach($cities as $b)
		{
			$city_alias = $b['city_alias'];
			$city_id    = $b['city_id'];

			$file_name = 'sitemaps/'.$city_alias.'-schools-sitemap.xml';
			$date = date('Y-m-d');
			$map = '<urlset xmlns="https://www.sitemaps.org/schemas/sitemap/0.9">';
			
				
				$sub_cities = $this->Home_model->get_school_sub_cities($city_id);
				for($i = 0; $i < count($sub_cities); $i++)
				{

					$url = 'https://www.seemore.in/schools-list-in-'.trim($city_alias).'/'.trim($sub_cities[$i]['city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>1.0</priority>\n";
						$map .= "\t\t</url>\n\n";
						
					}

					$cluster_data = $this->Home_model->get_school_taluk_clusters($city_id,$sub_cities[$i]['city_id']);

					for($j = 0; $j < count($cluster_data); $j++)
					{
						$cluster_url = 'https://www.seemore.in/schools-list-in-'.$cluster_data[$j]['main_city_alias'].'/'.$cluster_data[$j]['school_sub_city_alias'].'/'.trim($cluster_data[$j]['city_alias']);

						if($cluster_url)
						{
							$map .= "\t\t<url>\n\t\t\t<loc>$cluster_url</loc>\n";
							$map .= "\t\t\t<lastmod>$date</lastmod>\n";
							$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
							$map .= "\t\t\t<priority>1.0</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}


					}


				}


			$cities_schools = $this->Home_model->get_city_school_crone_data($city_id);
			for($j = 0; $j < count($cities_schools); $j++)
			{

				$url = 'https://www.seemore.in/'.trim($cities_schools[$j]['school_id']).'-'.trim($cities_schools[$j]['school_alias']).'-school-in-'.trim($cities_schools[$j]['school_sub_city_alias']).'-'.trim($cities_schools[$j]['city_alias']);
				if($url)
				{
					$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
					$map .= "\t\t\t<lastmod>$date</lastmod>\n";
					$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
					$map .= "\t\t\t<priority>1.0</priority>\n";
					$map .= "\t\t</url>\n\n";
					
				}
			}


			$map .= '</urlset>';
			$fh = fopen($file_name, 'w');
	       fwrite($fh, $map);
	       fclose($fh);

		}


		
	}
	
	function cities_build_sitemap_6()
	{


        date_default_timezone_set("Asia/Kolkata");
       
		$cities = $this->Home_model->get_school_cities(26,30);
        		
		foreach($cities as $b)
		{
			$city_alias = $b['city_alias'];
			$city_id    = $b['city_id'];

			$file_name = 'sitemaps/'.$city_alias.'-schools-sitemap.xml';
			$date = date('Y-m-d');
			$map = '<urlset xmlns="https://www.sitemaps.org/schemas/sitemap/0.9">';
			
				
				$sub_cities = $this->Home_model->get_school_sub_cities($city_id);
				for($i = 0; $i < count($sub_cities); $i++)
				{

					$url = 'https://www.seemore.in/schools-list-in-'.trim($city_alias).'/'.trim($sub_cities[$i]['city_alias']);
					if($url)
					{
						$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
						$map .= "\t\t\t<lastmod>$date</lastmod>\n";
						$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
						$map .= "\t\t\t<priority>1.0</priority>\n";
						$map .= "\t\t</url>\n\n";
						
					}

					$cluster_data = $this->Home_model->get_school_taluk_clusters($city_id,$sub_cities[$i]['city_id']);

					for($j = 0; $j < count($cluster_data); $j++)
					{
						$cluster_url = 'https://www.seemore.in/schools-list-in-'.$cluster_data[$j]['main_city_alias'].'/'.$cluster_data[$j]['school_sub_city_alias'].'/'.trim($cluster_data[$j]['city_alias']);

						if($cluster_url)
						{
							$map .= "\t\t<url>\n\t\t\t<loc>$cluster_url</loc>\n";
							$map .= "\t\t\t<lastmod>$date</lastmod>\n";
							$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
							$map .= "\t\t\t<priority>1.0</priority>\n";
							$map .= "\t\t</url>\n\n";
							
						}


					}


				}


			$cities_schools = $this->Home_model->get_city_school_crone_data($city_id);
			for($j = 0; $j < count($cities_schools); $j++)
			{

				$url = 'https://www.seemore.in/'.trim($cities_schools[$j]['school_id']).'-'.trim($cities_schools[$j]['school_alias']).'-school-in-'.trim($cities_schools[$j]['school_sub_city_alias']).'-'.trim($cities_schools[$j]['city_alias']);
				if($url)
				{
					$map .= "\t\t<url>\n\t\t\t<loc>$url</loc>\n";
					$map .= "\t\t\t<lastmod>$date</lastmod>\n";
					$map .= "\t\t\t<changefreq>weekly</changefreq>\n";
					$map .= "\t\t\t<priority>1.0</priority>\n";
					$map .= "\t\t</url>\n\n";
					
				}
			}


			$map .= '</urlset>';
			$fh = fopen($file_name, 'w');
	       fwrite($fh, $map);
	       fclose($fh);

		}


		
	}


	function news_test()
	{

		echo 'test';
		
		$html = file_get_contents('https://www.ndtv.com/tamil-nadu-news/page-1');
		$html = file_get_contents('https://www.ndtv.com/latest');
		$doc = DOMDocument::loadHTML($html);
		print_r($doc);
		$xpath = new DOMXPath($doc);
		$query = "//div[@class='new_storylising_contentwrap']";
		$entries = $xpath->query($query);
		

		
		foreach ($entries as $entry) {
			// $news_res = explode('|',$entry->nodeValue);
			// $news_title = $news_res[0];
			// $news_result = explode('2020, ',$news_res[1]);
			// $news_desc = $news_result[1];
			
			// $news_data = ['news_title' => trim($news_title),'news_desc' => trim($news_desc), 'created' => $date];
			// $news = $this->Home_model->insert_record('news',$news_data);
		}

		// NDTV  //


		// // Load the HTML page
		// $html = file_get_contents('https://www.news18.com/newstopics/tamil-nadu.html');
		// $doc = DOMDocument::loadHTML($html);
		// $xpath = new DOMXPath($doc);
		// $query = "//li[@style='float:none;']/h2/a";
		// $entries = $xpath->query($query);
		// // print_r($entries);

		// $news_title_array = array();
		// $news_desc_array = array();
		
		// foreach ($entries as $entry) {
		// 	// print_r($entry->nodeValue);
		// 	$news_title = $entry->nodeValue;
		// 	array_push($news_title_array, $news_title);
		// }

		// $query1 = "//li[@style='float:none;']/p";
		// $entries1 = $xpath->query($query1);

		// foreach ($entries1 as $entry1) {
		// 	print_r($entry1->nodeValue);
		// 	$news_desc = $entry1->nodeValue;
		// 	array_push($news_desc_array, $news_desc);
			
		// }

		// for($x=0; $x < count($news_title_array); $x++)
		// {
		// 	$news_data = ['news_title' => trim($news_title_array[$x]),'news_desc' => trim($news_desc_array[$x]), 'created' => $date];
		// 	$news = $this->Home_model->insert_record('news',$news_data);
		// }

	}

     function other_data()
	{
	    ini_set('max_execution_time', 0);
	    date_default_timezone_set("Asia/Kolkata");
		$date = date("Y-m-d");

        $cities = $this->Home_model->get_result('cities');
        
        
       
            $city_name = $row['city_name'];
            $city_alias = $row['city_alias'];
            
            for($z = 1; $z < 20; $z++)
            {
        		$html = file_get_contents('https://www.nxtdial.com/Villupuram/Furniture-Dealers&p='.$z);
        	//	https://www.nxtdial.com/Tirunelveli/Readymade%20Garment%20Retailers&p=2
        		$doc = DOMDocument::loadHTML($html);
        		$xpath = new DOMXPath($doc);
        	
        	    
        		$query1 = "//div[@class='result-list-text']/h3/a";
        		$entries = $xpath->query($query);
        		$entries1 = $xpath->query($query1);
        		
        		$redymade_shops = array();
        		$i = 0;
        		$j = 0;
        		$k = 0;
        		
        		if(count($entries1) > 0)
        	    {
            		foreach ($entries1 as $entry1) {
            
            			    $name = $entry1->nodeValue;
            				$redymade_shops['dealer_name'] = $name;
            				$title = $entry1->getAttribute("title");
            				$redymade_shops['dealer_title'] = $title;
            				$a = $entry1->getAttribute("href");
            				$redymade_shops['href'] = $a;
            				
            				$link = ltrim($a, '..');
            				
            				$html2 = file_get_contents('https://www.nxtdial.com/'.$link);
                    		$doc2 = DOMDocument::loadHTML($html2);
                    		$xpath2 = new DOMXPath($doc2);
                    	
                    		$query2 = "//dl[@class='dl-horizontal']/dd";
                    		$entries2 = $xpath2->query($query2);
                    		$query3 = "//dd[@class='space']";
                    		$entries3 = $xpath2->query($query2);
                    		
                    		$your_array = array();
                    		
            		       // print_r($entries2[0]);
            		        for($l = 0; $l < count($entries2); $l++)
            		        {
            		            array_push($your_array,$entries2[$l]->nodeValue);
            		            
            		        }
            		       	
            		       	$redymade_shops['timing'] = $your_array[count($your_array)-2];
            		       	$redymade_shops['website'] = $your_array[count($your_array)-3];
            		       	
            		       	
            		       	if(count($your_array) == 5)
            		       	{
            		       	    $contacts = $your_array[count($your_array)-5].','.$your_array[count($your_array)-4];
            		       	}
            		       	if(count($your_array) == 6)
            		       	{
            		       	    $contacts = $your_array[count($your_array)-6].','.$your_array[count($your_array)-5];
            		       	}
            		       	if(count($your_array) == 7)
            		       	{
            		       	    $contacts = $your_array[count($your_array)-7].','.$your_array[count($your_array)-6].','.$your_array[count($your_array)-5];
            		       	}
            		       	if(count($your_array) == 8)
            		       	{
            		       	    $contacts = $your_array[count($your_array)-8].','.$your_array[count($your_array)-7].','.$your_array[count($your_array)-6].','.$your_array[count($your_array)-5];
            		       	    $redymade_shops['address'] = $your_array[count($your_array)-5];
            		       	}
            		       	else
            		       	{
            		       	    $redymade_shops['address'] = $your_array[count($your_array)-4];
            		       	}
            		       	
            		       	$redymade_shops['contact'] = $contacts;
            		       	
            		       	$redymade_shops['city_name'] = 'Villupuram';
            		       	
            		       	$redymade_shops['city_alias'] = 'villupuram';
            			    
            				
            	    	$i++;
            	    	
            	    		//print_r($redymade_shops);
            	    	    $cond = array('dealer_name' => $name,'dealer_title' => $title,'city_name' => $redymade_shops['city_name']);
    						$is_exists = $this->Home_model->get_result('furniture_dealers',$cond,'single'); 
    						if(count($is_exists) == 0)
    						{
                	    	    $results = $this->Home_model->insert_record('furniture_dealers',$redymade_shops);
    						}
            		}
        	    }
            }
        
    	
	}
	
	function other_data_test()
	{
	    $html = file_get_contents('https://www.tamilvandi.com/timings');
		$doc = DOMDocument::loadHTML($html);
		$xpath = new DOMXPath($doc);
	
	    
		$query1 = "//div[@class='mesh-layout']/div";
		$entries = $xpath->query($query);
		$entries1 = $xpath->query($query1);
		echo '<pre>';
		print_r($entries1);
	  
	    	foreach ($entries1 as $entry1) {
	    	    	echo '<pre>';
		            print_r($entry1);
	    	}
	}
	
	function tamil_news_today()
	{

         $char = date("M");
         
		// INDIAN EXPRESS //
		date_default_timezone_set("Asia/Kolkata");
		$date = date("Y-m-d");
        $j=0;
        for($i = 1; $i < 3; $i++)
        {
    		$html = file_get_contents('https://tamil.asianetnews.com/tamilnadu/page-'.$i);
    		$doc = DOMDocument::loadHTML($html);
    		$xpath = new DOMXPath($doc);
    		$news_title_array = array();
    		$news_desc_array = array();
    		
    
    		$query = "//div[@class='web-category-posts']/div/div";
    		$entries = $xpath->query($query);
    		
    		foreach ($entries as $entry) {
        	    
            		$news_title = $entry->nodeValue;
            		$news_title_res = explode('Oct',$news_title);
            	
            		$news_title_val = $news_title_res[0];
            		
            		if (!strstr($news_title_val, 'googletag') && !strstr($news_title_val, '12345678Next') && !strstr($news_title_val, 'Tamil Nadu News')) 
            		{
        			    array_push($news_title_array, $news_title_val);
        			    //$news_title_array[$j]['title'] = $news_title_val;
        			    
        			   
        			    
                    	/*
        			    $query1 = "//div[@class='web-category-posts']/div/div/div/div/p/a";
                		$entries1 = $xpath->query($query1);
                		
                		foreach ($entries1 as $entry1) {
                    	    
                    		$href = $entry1->getAttribute("href");
                            $html1 = file_get_contents('https://tamil.asianetnews.com'.$href);
                    	    $doc1 = DOMDocument::loadHTML($html1);
                	    	$xpath1 = new DOMXPath($doc1);
                	    	
                	    	$query1 = "//div[@class='web-summary']";
                    		$entries2 = $xpath1->query($query1);
                    		
                    		
                    		foreach ($entries2 as $entry2) {
                    		    $news_desc = iconv('UTF-8', 'ISO-8859-1//TRANSLIT//IGNORE', $entry2->nodeValue);
                    		    $news_title_array[$j]['$news_desc'] = trim($news_desc);
                    		}
                    		
                    		
        		
                    		
                    	    $query2 = "//div[@class='PostBody postbodyneww']/p";
                    		$entries3 = $xpath1->query($query2);
                    		
                    		
                    		foreach ($entries3 as $entry3) {
                    		    $news_long_desc = iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $entry3->nodeValue);
                    		    $news_title_array[$j]['$news_long_desc'] = $news_long_desc;
                    		}
                            
                		}
                		*/
                	
                		
            		}
    			   
        		 $j++;
    		}
    		
    		for($x=0; $x < count($news_title_array); $x++)
    		{
               // echo '<pre>';
                //print_r($news_title_array[$x]);
    			$news_data = ['news_title' => trim($news_title_array[$x]), 'created' => $date];
    			$news = $this->Home_model->insert_record('news',$news_data);
    		}
        }
        
        
	}


	function pincode_data()
	{
    	date_default_timezone_set("Asia/Kolkata");
		$html = file_get_contents('http://1min.in/indiapost/pincode/627358');
		$doc = DOMDocument::loadHTML($html);
		$xpath = new DOMXPath($doc);
		$query = "//div[@class='listing_detail']/table/thead/tr";
		$entries = $xpath->query($query);
		
		foreach ($entries as $entry1) 
		{
			$sub_city_places = explode(' Post Office',$entry1->nodeValue);
			$sub_cities['627358'][] = trim($sub_city_places[1]);
		 }
		echo '<pre>';
		print_r($sub_cities);
		
	}

	function live_score_data()
	{
	    /*
    	date_default_timezone_set("Asia/Kolkata");
		$html = file_get_contents('https://sports.ndtv.com/cricket/ind-vs-aus-scorecard-live-cricket-score-australia-in-india-3-odi-series-2023-3rd-odi-inau03222023219598');
		$doc = DOMDocument::loadHTML($html);
		$xpath = new DOMXPath($doc);
		$query = "//table[@class='ful_scr-tbl']";
		$entries = $xpath->query($query);
		
		foreach ($entries as $entry1) 
		{
			echo '<pre>';
			print_r($entry1);
		
			// $sub_city_places = explode(' Post Office',$entry1->nodeValue);
			// $sub_cities['627358'][] = trim($sub_city_places[1]);
		 }
		 
		echo '<pre>';
		print_r($entries);
        */

		date_default_timezone_set("Asia/Kolkata");
		$html = file_get_contents('https://www.livescore.com/en/cricket/intl-t20/afghanistan-v-pakistan-in-uae/afghanistan-vs-pakistan/914163/');
		$doc = DOMDocument::loadHTML($html);
		$xpath = new DOMXPath($doc);
		$query = "//div[@class='Sp']";
		$entries = $xpath->query($query);
		
		$query3 = "//div[@id='match-row__914163__status-comment']";
		$entries3 = $xpath->query($query3);
		
		
		
		foreach ($entries as $entry1) 
		{
		    if(strpos($entry1->nodeValue, "Afghanistan") !== false)
		    {
		        $outPut[] = str_replace('Afghanistan','Afghanistan ',$entry1->nodeValue);
		    }
		    else if(strpos($entry1->nodeValue, "Pakistan") !== false)
		    {
		        $outPut[] = str_replace('Pakistan','Pakistan ',$entry1->nodeValue);
		    }
			
			
		}
		echo '<pre>';
		print_r($entries3);
		
		$live_score = implode(',',$outPut);
		//echo json_encode($live_score);
		
		$html1 = file_get_contents('https://www.livescore.com/en/cricket/intl-t20/afghanistan-v-pakistan-in-uae/afghanistan-vs-pakistan/914163/summary/');
		$doc1 = DOMDocument::loadHTML($html1);
		$xpath1 = new DOMXPath($doc1);
		$query1 = "//div[@data-testid='summary-item-1']";
		$entries1 = $xpath1->query($query1);
		
		$html2 = file_get_contents('https://www.livescore.com/en/cricket/intl-t20/afghanistan-v-pakistan-in-uae/afghanistan-vs-pakistan/914163/summary/');
		$doc2 = DOMDocument::loadHTML($html2);
		$xpath2 = new DOMXPath($doc2);
		$query2 = "//div[@id='summary-score-1']";
		$entries2 = $xpath2->query($query2);
		
		echo '<pre>';
		print_r($entries2);
		
		foreach ($entries1 as $entry2) 
		{
			$ball_by_ball = $entry2->nodeValue;
		}
		
		foreach ($entries2 as $entry3) 
		{
			$summary = $entry3->nodeValue;
		}
		
		foreach ($entries3 as $entry4) 
		{
			$comment = $entry4->nodeValue;
		}
		
		
		$summary_data['score'] = $live_score;
		$summary_data['ball_by_ball'] = $ball_by_ball;
		$summary_data['summary'] = $summary;
		$summary_data['comment'] = $comment;
		
		$cond = $summary_data;
		$is_exists = $this->Home_model->get_result('ipl_score_summary',$cond,'single'); 
		
		if(count($is_exists) == 0)
		{
		    $results = $this->Home_model->insert_record('ipl_score_summary',$summary_data);
		}
		
		
	}
	
	function live_ipl_data()
	{
	    date_default_timezone_set("Asia/Kolkata");
	    $today_date = date('M d');
	    $time = date("H:i");
		$ipl_condition = "start_date_time LIKE '%".$today_date."%'";
		$today_ipl_matches = $this->Home_model->get_result('ipl_matches',$ipl_condition); 
		
		$match_count = count($today_ipl_matches);
		
		if($match_count == 1)
		{
		    $match_start_url = $today_ipl_matches[0]['match_start_url'];
		    $match_url = $today_ipl_matches[0]['match_url'];
		    $matchId   = $today_ipl_matches[0]['ref_id'];
		    $today_match_url = $match_start_url.TODAY_MATCH_TOKEN.$match_url;
		    
		    $team_1_alias = $today_ipl_matches[0]['team_1_alias'];
		    $team_2_alias = $today_ipl_matches[0]['team_2_alias'];
		  
		    $summary_url = 'https://www.livescore.com/_next/data/'.TODAY_SUMMARY_TOKEN.'/en/cricket/india/ipl/'.$team_1_alias.'-vs-'.$team_2_alias.'/'.$matchId.'/summary.json?sport=cricket&dateOrCategory=india&stage=ipl&matchName='.$team_1_alias.'-vs-'.$team_2_alias.'&eventId='.$matchId;
		    
		    
		    defined('TODAY_MATCH_URL') OR define('TODAY_MATCH_URL',$match_start_url.TODAY_MATCH_TOKEN.$match_url);
            defined('TODAY_MATCH_ID') OR define('TODAY_MATCH_ID',$matchId);
		    
		}
		else
	    {
	        if($time > '15:31' && $time < '19:30')
	        {
	            $match_start_url = $today_ipl_matches[0]['match_start_url'];
		        $match_url = $today_ipl_matches[0]['match_url'];
		        $matchId   = $today_ipl_matches[0]['ref_id'];
		        $matchCount = 0;
	        }
	        else if($time > '19:30' || $time < '23:30')
	        {
	            $match_start_url = $today_ipl_matches[1]['match_start_url'];
		        $match_url = $today_ipl_matches[1]['match_url'];
		        $matchId   = $today_ipl_matches[1]['ref_id'];
		        $matchCount = 1;
	        }
	        
	        $today_match_url = $match_start_url.TODAY_MATCH_TOKEN.$match_url;
	        
	        $team_1_alias = $today_ipl_matches[$matchCount]['team_1_alias'];
		    $team_2_alias = $today_ipl_matches[$matchCount]['team_2_alias'];
		  
		    $summary_url = 'https://www.livescore.com/_next/data/'.TODAY_SUMMARY_TOKEN.'/en/cricket/india/ipl/'.$team_1_alias.'-vs-'.$team_2_alias.'/'.$matchId.'/summary.json?sport=cricket&dateOrCategory=india&stage=ipl&matchName='.$team_1_alias.'-vs-'.$team_2_alias.'&eventId='.$matchId;
		    
	        defined('TODAY_MATCH_URL') OR define('TODAY_MATCH_URL',$match_start_url.TODAY_MATCH_TOKEN.$match_url);
            defined('TODAY_MATCH_ID') OR define('TODAY_MATCH_ID',$matchId);
	    }
	  
		
	//	https://www.livescore.com/_next/data/rBZqXyzFUTFIHBhe08WFB/en/cricket/india/ipl/kolkata-knight-riders-vs-royal-challengers-bangalore/1459377/summary.json?sport=cricket&dateOrCategory=india&stage=ipl&matchName=kolkata-knight-riders-vs-royal-challengers-bangalore&eventId=1459373
	// $matchURL = $match_start_url.TODAY_MATCH_TOKEN.$match_url;
	
	  //  https://www.livescore.com/_next/data/rBZqXyzFUTFIHBhe08WFB/en/cricket/india/ipl/kolkata-knight-riders-vs-royal-challengers-bangalore-in-kolkata/kolkata-knight-riders-vs-royal-challengers-bangalore/1459377.json?sport=cricket&dateOrCategory=intl-t20&stage=kolkata-knight-riders-v-royal-challengers-bangalore-in-kolkata&matchName=kolkata-knight-riders-vs-royal-challengers-bangalore&eventId=1459377
	    
	 
		//https://www.livescore.com/_next/data/rBZqXyzFUTFIHBhe08WFB/en/cricket/india/ipl/kolkata-knight-riders-vs-royal-challengers-bangalore/1459377/summary.json?sport=cricket&dateOrCategory=india&stage=ipl&matchName=kolkata-knight-riders-vs-royal-challengers-bangalore&eventId=1459377
		
		
		
	//	 $matchId = $today_ipl_matches[1]['ref_id'];
		
	     $ipl_data = json_decode(file_get_contents('https://prod-public-api.livescore.com/v1/api/app/innings/cricket/'.$matchId.'?locale=en'));
	   
	   // echo '<pre>';
	   // print_r($ipl_data);
	     
	    
	     $active_team = str_replace(' 1ST INN','',$ipl_data->SDInn[1]->Ti);
	     $team_1 = $today_ipl_matches[$matchCount]['team_1'];
	     $team_2 = $today_ipl_matches[$matchCount]['team_2'];
	     
	     $ball = 1;
	     
	    
    	   //  $team_1_ball_by_ball  = $ipl_data->SDInn[0]->Com[$ball]->Ov;
    	   //  $team_2_ball_by_ball  = $ipl_data->SDInn[1]->Com[$ball]->Ov;
    	     $team_1_ball_by_ball  = $ipl_data->SDInn[0]->Ov;
    	     $team_2_ball_by_ball  = $ipl_data->SDInn[1]->Ov;
    	     
    	     if(strpos($team_1_ball_by_ball, '.') !== false || strpos($team_2_ball_by_ball, '.') !== false) 
    	     { 
        	     if($team_2_ball_by_ball)
            	 {
            	    $summary  = $ipl_data->SDInn[1]->Com[1]->Sv;
            	    $comment  = $ipl_data->SDInn[1]->Com[1]->T;
            	    $active_team = str_replace(' 1ST INN','',$ipl_data->SDInn[1]->Ti);
            	    $ball_by_ball  = $ipl_data->SDInn[1]->Com[$ball]->Ov;
            	    $team_2_wk = $ipl_data->SDInn[1]->Wk;
        	        $team_2_score = $ipl_data->SDInn[1]->Pt;
        	     
        	        $team_1_wk = $ipl_data->SDInn[0]->Wk;
            	    $team_1_score = $ipl_data->SDInn[0]->Pt;
            	     
            	 }
            	 else
            	 {
            	     $summary  = $ipl_data->SDInn[0]->Com[1]->Sv;
            	     $comment  = $ipl_data->SDInn[0]->Com[1]->T;
            	     //$ball_by_ball  = $ipl_data->SDInn[0]->Com[$ball]->Ov;
            	     $ball_by_ball  = $ipl_data->SDInn[0]->Com[1]->Ov;
            	     $active_team = str_replace(' 1ST INN','',$ipl_data->SDInn[0]->Ti);
            	     $team_1_wk = $ipl_data->SDInn[0]->Wk;
            	     $team_1_score = $ipl_data->SDInn[0]->Pt;
        	     
            	 }
            	 
        	     if($summary)
        	     {
            	     $scorecard_data['match_id'] = $matchId;
                     $scorecard_data['active_team'] = $active_team;
                     $scorecard_data['ball_by_ball'] = $ball_by_ball;
                     $scorecard_data['summary'] = $summary;
                     $scorecard_data['team_1'] = $team_1;                 //
                     $scorecard_data['team_2'] = $team_2;                 //
                     $scorecard_data['team_1_score'] = $team_1_score;     //
                     $scorecard_data['team_2_score'] = $team_2_score;     //
                     $scorecard_data['team_1_wickets'] = $team_1_wk;      //
                     $scorecard_data['team_2_wickets'] = $team_2_wk;      //
                     $scorecard_data['comment'] = $comment;
        	     
                 
                     $scorecard_condition['match_id'] = $matchId;
                     $scorecard_condition['ball_by_ball'] = $ball_by_ball;
                     $scorecard_condition['summary'] = $summary;
                     $scorecard_condition['active_team'] = $active_team;
                     
            	     
            	    $cond = $scorecard_condition;
            		$is_exists = $this->Home_model->get_result('ipl_score_summary',$scorecard_condition,'single'); 
            	    
            		if(count($is_exists) == 0)
            		{
            		    $results = $this->Home_model->insert_record('ipl_score_summary',$scorecard_data);   
            		     
            		}
            		else
            		{
            		    if($commetData[$i]->scoreDescription != 'End of over')
            		    {
                		    $updateID = $is_exists['summary_id'];
                		    $update_cond = array('summary_id' => $updateID);
                			$update_info = $this->Home_model->update_record('ipl_score_summary',$scorecard_data,$update_cond);
            		    }
            		}
        	     }
    	    }
		
		
	    /*
	    date_default_timezone_set("Asia/Kolkata");
		$html = file_get_contents('https://www.livescore.com/en/cricket/india/ipl/fixtures');
		$doc = DOMDocument::loadHTML($html);
		$xpath = new DOMXPath($doc);
		$query = "//div[@class='Mp']";
		$entries = $xpath->query($query);
		
		echo '<pre>';
		print_r($entries);
		
		$summary_list = array();
		foreach ($entries as $entry1) 
		{
			echo '<pre>';
			print_r($entry1);
			/*
			if(is_numeric($entry1->nodeValue) != 1)
			{
			    $player = $entry1->nodeValue;
			    
			}
			
			if(is_numeric($entry1->nodeValue) == 1)
			{
			    $summary_list[$player][] = $entry1->nodeValue;
			    
			}
			
		
		 }
		 
		 
		 $data = json_decode(file_get_contents('https://prod-public-api.livescore.com/v1/api/app/stage/cricket/india/ipl/5.30?MD=1'));
		 echo '<pre>';
		 //print_r($data->Stages[0]->Events);
		 
		 for($x = 0; $x < count($data->Stages[0]->Events); $x++)
		 {
		     
		     $match_id = $data->Stages[0]->Events[$x]->Eid;
		     $team_1 = $data->Stages[0]->Events[$x]->T1[0]->Nm;
		     $team_2 = $data->Stages[0]->Events[$x]->T2[0]->Nm;
		     $date_time = $data->Stages[0]->Events[$x]->Esd;
		     
		     $date=date_create($date_time);
             $match_time  = date_format($date,"M d h:i A");
            

		     $team_data[$x]['ref_id'] = $match_id;
		     $team_data[$x]['team_1'] = $team_1;
		     $team_data[$x]['team_2'] = $team_2;
		     $team_data[$x]['date'] = $match_time;
		     
		   
		     
		 }
		 
		 foreach($team_data as $row)
		 {
		     $results = $this->Home_model->insert_record('ipl_matches',$row);
		 }
		  
		 */
		 
		 

        
		 
		// $data = json_decode(file_get_contents($today_match_url));
		 
		 $data = json_decode(file_get_contents($summary_url));
		 
		 
// 		 echo '<pre>';
// 		 print_r($data->pageProps->initialEventData->event);

		 
		 ///  Batting   //
		 
		 //$matchId = $data->pageProps->adsTargeting->matchId;
		 $team_1 = $data->pageProps->initialEventData->event->innings[0]->name;
		 //echo $team_1;
		 $batsmen_team_1 = $data->pageProps->initialEventData->event->innings[0]->batsmen;
		 
		 
		 for($x = 0;$x < count($batsmen_team_1);$x++)
		 {
		     $batter = $batsmen_team_1[$x]->personName;
		     $R = $batsmen_team_1[$x]->runs;
		     $B = $batsmen_team_1[$x]->balls;
		     $fours = $batsmen_team_1[$x]->fours;
		     $sixes = $batsmen_team_1[$x]->sixes;
		     $status_1 = $batsmen_team_1[$x]->status;
		     $strikeRate = $batsmen_team_1[$x]->strikeRate;
		     
		     $bat_score_card['match_id'] = $matchId;
		     $bat_score_card['team'] = $team_1;
		     $bat_score_card['batter'] = $batter;
		     $bat_score_card['R'] = $R;
		     $bat_score_card['B'] = $B;
		     $bat_score_card['4S'] = $fours;
		     $bat_score_card['6S'] = $sixes;
		     $bat_score_card['status'] = $status_1;
		     $bat_score_card['S/R'] = $strikeRate;
		     
		     //echo '<pre>';
		     //print_r($bat_score_card);
		     
		     $bat_condition['match_id'] = $matchId;
		     $bat_condition['team'] = $team_1;
		     $bat_condition['batter'] = $batter;
		     
		    $cond = $bat_condition;
    		$is_exists = $this->Home_model->get_result('ipl_bat_scorecard',$bat_condition,'single'); 
    	
    		if(count($is_exists) == 0)
    		{
    		     $results = $this->Home_model->insert_record('ipl_bat_scorecard',$bat_score_card);
    		}
    		else
    		{
    		    $updateID = $is_exists['bat_score_id'];
    		    $update_cond = array('bat_score_id' => $updateID);
    			$update_info = $this->Home_model->update_record('ipl_bat_scorecard',$bat_score_card,$update_cond);
    			
    		}
		     
		 }
		 
		 
		 $team_2 = $data->pageProps->initialEventData->event->innings[1]->name;
		 //echo $team_2;
		 $batsmen_team_2 = $data->pageProps->initialEventData->event->innings[1]->batsmen;
		 
		 for($y = 0;$y < count($batsmen_team_2);$y++)
		 {
		     $batter = $batsmen_team_2[$y]->personName;
		     $R = $batsmen_team_2[$y]->runs;
		     $B = $batsmen_team_2[$y]->balls;
		     $fours = $batsmen_team_2[$y]->fours;
		     $sixes = $batsmen_team_2[$y]->sixes;
		     $status_2 = $batsmen_team_2[$y]->status;
		     $strikeRate = $batsmen_team_2[$y]->strikeRate;
		     
		     $bat_score_card_1['match_id'] = $matchId;
		     $bat_score_card_1['team'] = $team_2;
		     $bat_score_card_1['batter'] = $batter;
		     $bat_score_card_1['R'] = $R;
		     $bat_score_card_1['B'] = $B;
		     $bat_score_card_1['4S'] = $fours;
		     $bat_score_card_1['6S'] = $sixes;
		     $bat_score_card_1['status'] = $status_2;
		     $bat_score_card_1['S/R'] = $strikeRate;
		     
		    // echo '<pre>';
		     //print_r($bat_score_card_1);
		     
		     $bat_condition['match_id'] = $matchId;
		     $bat_condition['team'] = $team_2;
		     $bat_condition['batter'] = $batter;
		     
		    $cond = $bat_condition;
    		$is_exists = $this->Home_model->get_result('ipl_bat_scorecard',$bat_condition,'single'); 
    	
    		if(count($is_exists) == 0)
    		{
    		     $results = $this->Home_model->insert_record('ipl_bat_scorecard',$bat_score_card_1);
    		}
    		else
    		{
    		    $updateID = $is_exists['bat_score_id'];
    		    $update_cond = array('bat_score_id' => $updateID);
    			$update_info_1 = $this->Home_model->update_record('ipl_bat_scorecard',$bat_score_card_1,$update_cond);
    		}
		     
		 }
		 
		 ///  Batting   //
		 
		 
		 
		 
		 
		 ///  Bowling   //
		 
		 
		 $bowlers_team_1 = $data->pageProps->initialEventData->event->innings[0]->bowlers;
		 for($x = 0;$x < count($bowlers_team_1);$x++)
		 {
		     $bowler = $bowlers_team_1[$x]->personName;
		     $overs = $bowlers_team_1[$x]->overs;
		     $maidens = $bowlers_team_1[$x]->maidens;
		     $runs = $bowlers_team_1[$x]->runs;
		     $wickets = $bowlers_team_1[$x]->wickets;
		     $noBalls = $bowlers_team_1[$x]->noBalls;
		     $wides = $bowlers_team_1[$x]->wides;
		     $economyRate = $bowlers_team_1[$x]->economyRate;
		     
		     $bowl_score_card['match_id'] = $matchId;
		     $bowl_score_card['team'] = $team_1;
		     $bowl_score_card['bowler'] = $bowler;
		     $bowl_score_card['O'] = $overs;
		     $bowl_score_card['M'] = $maidens;
		     $bowl_score_card['R'] = $runs;
		     $bowl_score_card['W'] = $wickets;
		     $bowl_score_card['NB'] = $noBalls;
		     $bowl_score_card['WD'] = $wides;
		     $bowl_score_card['E/R'] = $economyRate;
		     
		     //echo '<pre>';
		     //print_r($bowl_score_card);
		     
		     $bowl_condition['match_id'] = $matchId;
		     $bowl_condition['team'] = $team_1;
		     $bowl_condition['bowler'] = $bowler;
		     
		    $cond = $bat_condition;
    		$is_exists = $this->Home_model->get_result('ipl_bowl_scorecard',$bowl_condition,'single'); 
    	
    		if(count($is_exists) == 0)
    		{
    		     $results = $this->Home_model->insert_record('ipl_bowl_scorecard',$bowl_score_card);
    		}
    		else
    		{
    		    $updateID = $is_exists['bowl_summary_id'];
    		    $update_cond = array('bowl_summary_id' => $updateID);
    			$update_info = $this->Home_model->update_record('ipl_bowl_scorecard',$bowl_score_card,$update_cond);
    		}
		     
		 }
		 
		 
		 $bowlers_team_2 = $data->pageProps->initialEventData->event->innings[1]->bowlers;
		 for($x = 0;$x < count($bowlers_team_2);$x++)
		 {
		     $bowler = $bowlers_team_2[$x]->personName;
		     $overs = $bowlers_team_2[$x]->overs;
		     $maidens = $bowlers_team_2[$x]->maidens;
		     $runs = $bowlers_team_2[$x]->runs;
		     $wickets = $bowlers_team_2[$x]->wickets;
		     $noBalls = $bowlers_team_2[$x]->noBalls;
		     $wides = $bowlers_team_2[$x]->wides;
		     $economyRate = $bowlers_team_2[$x]->economyRate;
		     
		     $bowl_score_card_1['match_id'] = $matchId;
		     $bowl_score_card_1['team'] = $team_2;
		     $bowl_score_card_1['bowler'] = $bowler;
		     $bowl_score_card_1['O'] = $overs;
		     $bowl_score_card_1['M'] = $maidens;
		     $bowl_score_card_1['R'] = $runs;
		     $bowl_score_card_1['W'] = $wickets;
		     $bowl_score_card_1['NB'] = $noBalls;
		     $bowl_score_card_1['WD'] = $wides;
		     $bowl_score_card_1['E/R'] = $economyRate;
		     
		    // echo '<pre>';
		     //print_r($bowl_score_card_1);
		     
		     $bowl_condition['match_id'] = $matchId;
		     $bowl_condition['team'] = $team_2;
		     $bowl_condition['bowler'] = $bowler;
		     
		    $cond = $bat_condition;
    		$is_exists = $this->Home_model->get_result('ipl_bowl_scorecard',$bowl_condition,'single'); 
    	
    		if(count($is_exists) == 0)
    		{
    		     $results = $this->Home_model->insert_record('ipl_bowl_scorecard',$bowl_score_card_1);
    		}
    		else
    		{
    		    $updateID = $is_exists['bowl_summary_id'];
    		    $update_cond = array('bowl_summary_id' => $updateID);
    			$update_info = $this->Home_model->update_record('ipl_bowl_scorecard',$bowl_score_card_1,$update_cond);
    		}
		     
		 }
		 
		 
	     ///  Bowling   //
	     
	     //  Score Card  ///
	     
	     
	     
	     
	     $commetData = $data->pageProps->initialEventData->event->inningComments;
	     $homeTeamName = $data->pageProps->initialEventData->event->homeTeamName;
		 $awayTeamName = $data->pageProps->initialEventData->event->awayTeamName;
		 $homeInning1Runs = $data->pageProps->initialEventData->event->homeInning1Runs;
		 $awayInning1Runs = $data->pageProps->initialEventData->event->awayInning1Runs;
		 $homeInning1Wickets = $data->pageProps->initialEventData->event->homeInning1Wickets;
		 $awayInning1Wickets = $data->pageProps->initialEventData->event->awayInning1Wickets;
		 $lastComment     = $data->pageProps->initialEventData->event->lastComment;
		 if($data->pageProps->initialEventData->event->innings[1]->name)
		 {
		     $active_team = str_replace(' 1ST','',$data->pageProps->initialEventData->event->innings[1]->name);
		 }
		 else
		 {
		     $active_team = str_replace(' 1ST','',$data->pageProps->initialEventData->event->innings[0]->name);
		 }
		 
// 		 echo '<pre>';
// 		 print_r($data->pageProps->initialEventData->event->innings);
		
	     for($i = 3; $i > 0; $i--)
	     {
	         
	         $scorecard_data['match_id'] = $matchId;
	         $scorecard_data['active_team'] = $active_team;
	         $scorecard_data['ball_by_ball'] = $commetData[$i]->overs;
	         $scorecard_data['summary'] = $commetData[$i]->score;
	         $scorecard_data['team_1'] = $homeTeamName;
	         $scorecard_data['team_2'] = $awayTeamName;
	         $scorecard_data['team_1_score'] = $homeInning1Runs;
	         $scorecard_data['team_2_score'] = $awayInning1Runs;
	         $scorecard_data['team_1_wickets'] = $homeInning1Wickets;
	         $scorecard_data['team_2_wickets'] = $awayInning1Wickets;
	         $scorecard_data['comment'] = $lastComment;
	         
	         
	         $scorecard_condition['match_id'] = $matchId;
	         $scorecard_condition['ball_by_ball'] = $commetData[$i]->overs;
	         $scorecard_condition['summary'] = $commetData[$i]->score;
	         $scorecard_condition['active_team'] = $active_team;
	         
		     
		    $cond = $scorecard_condition;
    		$is_exists = $this->Home_model->get_result('ipl_score_summary',$scorecard_condition,'single'); 
    	
    		if(count($is_exists) == 0)
    		{
    		    if($commetData[$i]->scoreDescription != 'End of over')
    		    {
    		        $results = $this->Home_model->insert_record('ipl_score_summary',$scorecard_data);   
    		    }
    		     
    		}
    		else
    		{
    		    if($commetData[$i]->scoreDescription != 'End of over')
    		    {
        		    $updateID = $is_exists['summary_id'];
        		    $update_cond = array('summary_id' => $updateID);
        			$update_info = $this->Home_model->update_record('ipl_score_summary',$scorecard_data,$update_cond);
    		    }
    		}
	         
	         
	     }
	     
	     
	     
	     
	     
	     // Score Card ///
	     
		 
		 
		 /*
		date_default_timezone_set("Asia/Kolkata");
		$html = file_get_contents('https://www.livescore.com/en/cricket/intl-t20/afghanistan-v-pakistan-in-uae/afghanistan-vs-pakistan/914163/');
		$doc = DOMDocument::loadHTML($html);
		$xpath = new DOMXPath($doc);
		$query = "//table[@class='dg']/tbody/tr/td";
		$entries = $xpath->query($query);
		
		$summary_list = array();
		
		
		    
		foreach ($entries as $entry1) 
		{
		    echo '<pre>';
	        print_r($entry1);
	     
		    echo '<pre>';
		    print_r($entry1->nodeValue);
			echo '<pre>';
			if(is_numeric($entry1->nodeValue) != 1)
			{
			    $player = $entry1->nodeValue;
			    
			}
			
			if(is_numeric($entry1->nodeValue) == 1)
			{
			    if((strpos($entry1->nodeValue, "not out") !== false))
		        {
		            $player_value = str_replace('not out',' ',$entry1->nodeValue);
		            $summary_list[$player][] = $player_value;
		        }
		        else if((strpos($entry1->nodeValue, "Array") !== false))
		        {
		            $player_value = str_replace('Array',' ',$entry1->nodeValue);
		            $summary_list[$player][] = $player_value;
		        }
		        else
		        {
		            $player_value = $entry1->nodeValue;
		            $summary_list[$player][] = $player_value;
		        }
		        
			}
			
		
	        echo '<pre>';
	        print_r($summary_list);
	        $cond = $summary_list;
    		$is_exists = $this->Home_model->get_result('ipl_bat_scorecard',$cond,'single'); 
    		
    		if(count($is_exists) == 0)
    		{
    		    $results = $this->Home_model->insert_record('ipl_bat_scorecard',$summary_data);
    		}
    		
		    echo '<pre>';
		    print_r($is_exists);
		
		 }
		 
	
		
		foreach ($summary_list as $player => $value) 
		{
		    	
		       if(count($value) > 5)
		       {
		           echo 'bowl';
		           echo '<pre>';
    		       print_r($player);
    		       print_r($value);
		       }
		       else
		       {
		           echo 'bat';
		           echo '<pre>';
    		       print_r($player);
    		       print_r($value);
		       }
		       
		       
		}
		*/
		
		 $this->load->library('library');
		 $match_id = $matchId;
         $live_score_cond = "iss.match_id IN (".$match_id.")";
         $live_score_data = $this->library->get_ipl_live_score($live_score_cond);
         echo json_encode($live_score_data);
         
         /*
         $data['live_score_data'] = $live_score_data;
         echo $this->load->view('sports/current_live_score',$data);
         */
		 
	}
	
	function upldatOverview()
	{
	     $count = 0;
	    $matches = $this->Home_model->get_result('ipl_matches'); 
	    foreach($matches as $mat)
	    {
	       $match_url = 'https://www.livescore.com/_next/data/75jkYPz_HwqkRSxxG0cTv/en/cricket/ipl-t20/'.$mat['team_1_alias'].'-vs-'.$mat['team_2_alias'].'-in-'.$mat['city_alias'].'/'.$mat['team_1_alias'].'-vs-'.$mat['team_2_alias'].'/'.$mat['ref_id'].'.json?sport=cricket&dateOrCategory=intl-t20&stage='.$mat['team_1_alias'].'-v-'.$mat['team_2_alias'].'-in-'.$mat['city_alias'].'&matchName='.$mat['team_1_alias'].'-vs-'.$mat['team_2_alias'].'&eventId='.$mat['ref_id'];
	        
	           
    	    /*
    	    $match_id = $mat['ref_id'];
    	    echo 'https://www.livescore.com/en/cricket/india/ipl/'.$mat['team_1_alias'].'-vs-'.$mat['team_2_alias'].'/'.$match_id.'/info/';
    	    echo '<br>';
    	    
    	    date_default_timezone_set("Asia/Kolkata");
    		$html = file_get_contents('https://www.livescore.com/en/cricket/india/ipl/'.$mat['team_1_alias'].'-vs-'.$mat['team_2_alias'].'/'.$match_id.'/info/');
    		$doc = DOMDocument::loadHTML($html);
    		$xpath = new DOMXPath($doc);
    		$query = "//div[@class='sg']";
    		$entries = $xpath->query($query);
    		
    		
    		$match_data = array();
    		$i = 0;
    		
    		foreach ($entries as $entry1) 
    		{
    		    if($i == 3 || $i == 5 || $i == 6 )
    		    {
    		    	if($i == 3)
        		    {
        		        $date = date_create($entry1->nodeValue);
                        $end_date_time  = date_format($date,"M d h:i A");
            		//	$match_data['end_date_time'] = $end_date_time;
        		    }
        		
        		    if($i == 5)
        		    {
        		        $city = $entry1->nodeValue;
        		        $city_alias = strtolower(str_replace( array(' ', ','), '-', $entry1->nodeValue));
        		        $match_data['city'] = $city;
        		        $match_data['city_alias'] = $city_alias;
        		        
        		    }
        		    
        		    if($i == 6)
        		    {
        		        $venue = $entry1->nodeValue;
        		        $match_data['venue'] = $venue;
        		        
        		    }
        		    
        		  
    		    }
    			$i++;
    		
    		 }
    		 print_r($match_data);
    		*/
    		 
    		 $update_cond = array('ref_id' => $mat['ref_id']);
    		 $match_data = array('match_url' => $match_url);
        	 $match_info = $this->Home_model->update_record('ipl_matches',$match_data,$update_cond);
        	 echo $this->db->last_query();
        	 $count++;
        	 
	       
        	 
	    }
    		
		
	}
	
	
	function updateIPLTableData()
	{
	     $data = json_decode(file_get_contents('https://www.livescore.com/_next/data/CcjpOp-wBWefPK2gumtIY/en/cricket/india/ipl/rajasthan-royals-vs-delhi-capitals/904143/table.json'));
	     /*
	     $tableData = $data->pageProps->initialEventData->event->tables->league;
	     $tableResultData = array_filter((array)$tableData);
	     
	     echo '<pre>';
	     print_r($tableResultData);
	     */
     	$html = file_get_contents('https://www.indiacricketschedule.com/p/ipl-t20-points-table.html');
		$doc = DOMDocument::loadHTML($html);
		$xpath = new DOMXPath($doc);
		$query = "//table[@class='ics-stats-table']/tbody/tr/td";
		$entries = $xpath->query($query);
		
		
		$team_data = array();
		$i = 1;
		$j = 0;
		foreach ($entries as $entry1) 
		{
		     
		   // if($j != 1)
		   // {
    		    if($i % 2 == 0)
    		    {
    		        if(is_numeric($entry1->nodeValue) != 1)
    			    {
    			        
    			        $start = '(';
    			        $end  = ')';
    			        $replacement = '';
    			        $str = $entry1->nodeValue;
    			         $replacement = $start . $replacement . $end;
    
                        $start = preg_quote($start, '/');
                        $end = preg_quote($end, '/');
                        $regex = "/({$start})(.*?)({$end})/";
                    
                        $value = preg_replace($regex,$replacement,$str);
                        $team = trim(str_replace('()','',$value));
                        
                        
    			    }
    		    }
    		    
    		   
    		    if($i % 8 == 0)
    		    {
    		    	$j = 1;
        		  
    		    }
    		
    		     $team_data[$team][] = $entry1->nodeValue;
    		    
		   // }
		    $i++;
		    $j++;
		 }
		 
		 
		 $pos = 1;
		 foreach($team_data as $key => $val)
		 {
		     echo $key;
		     echo '<br>';
		     if($key)
		     {
		         $team_result_data['team'] = $key;
    		     $team_result_data['matches'] = $val[1];
    		     $team_result_data['won'] = $val[2];
    		     $team_result_data['lost'] = $val[3];
    		     $team_result_data['ties'] = $val[4];
    		     $team_result_data['net_run_rate'] = $val[5];
    		     $team_result_data['points'] = $val[6];
    		     $team_result_data['position'] = $pos;
    		     
    		     echo '<pre>';
    		     print_r($team_result_data);
    		     
		     	$team_cond = array('team' => $key);
				$is_exists = $this->Home_model->get_result('ipl_overview',$team_cond,'single'); 
				if(count($is_exists) > 0)
				{
				    $update_cond = array('io_id' => $is_exists['io_id']);
					$team_info = $this->Home_model->update_record('ipl_overview',$team_result_data,$update_cond);
				}
				else
				{
				    
					$team_info = $this->Home_model->insert_record('ipl_overview',$team_result_data);	
				}
				
		        $pos++;
		     }
		   
		 }
	}
	
	function updateURLData()
	{
	    echo date('Y m d H:i');
	    $match_cond = array('completed' => 0);
		$matchs = $this->Home_model->get_result('ipl_matches',$match_cond,'single'); 
		echo '<pre>';
		print_r($matchs);
		echo $matchs['match_id'];
		echo $matchs['start_date_time'];
		if(strpos($matchs['start_date_time'], '03:30') !== false) 
		{
            $update_cond = array('match_id' => $matchs['match_id']);
            $team_result_data = array('completed' => 1);
			$match_info = $this->Home_model->update_record('ipl_matches',$team_result_data,$update_cond);
		
		}
		
		
    	$match_cond = array('completed' => 0);
    	$matchs = $this->Home_model->get_result('ipl_matches',$match_cond,'single'); 
    	echo '<pre>';
    	print_r($matchs['match_url']);
    	
    	$match_url = $matchs['match_url'];
    	$match_url_data = explode('=',$matchs['match_url']);
    	$match_url_id = $match_url_data[5];
    	echo $match_url;
    	echo '<br>';
    	echo '<pre>';
    	print_r($match_url_data);
    	print_r($match_url_id);
    	print_r($match_url);
    	echo '<br>';
    	
    	define('TODAY_MATCH_URL',$match_url);
    	define('TODAY_MATCH_ID',$match_url_id);
    	
		
		
	}
	
	
	function updateSchoolData()
	{
	    
       
        $sql = "SELECT sc_taluk_id,school_sub_city_alias,school_city_alias,school_taluk_alias,sub_city_id,common_city_id FROM `school_sub_cities`
                JOIN school_cities ON school_cities.common_city_id = school_sub_cities.city_id
                JOIN school_taluk_clusters ON school_taluk_clusters.sub_city_id = school_sub_cities.sc_sub_city_id";
        $result_data = $this->db->query($sql)->result_array();
        
        $school_result_data = array();
        
        foreach($result_data as $row)
        {   
            
            if($row['sc_taluk_id'] >= 3961 && $row['sc_taluk_id'] <= 4094)
            {
                echo $row['sc_taluk_id'];
                echo '<br>';
            
            	$html = file_get_contents('https://schools.org.in/tamil-nadu/'.$row['school_city_alias'].'/'.$row['school_sub_city_alias'].'/'.$row['school_taluk_alias']);
        		echo 'https://schools.org.in/tamil-nadu/'.$row['school_city_alias'].'/'.$row['school_sub_city_alias'].'/'.$row['school_taluk_alias'];
                echo '<br>';
            
        		$doc = DOMDocument::loadHTML($html);
        		$xpath = new DOMXPath($doc);
        		$query = "//table[@class='table table-striped']/tr/td/a";
        		$entries = $xpath->query($query);
        		
        		foreach ($entries as $entry1) 
                {
        		   // echo $entry1->nodeValue.' - '.$entry1->getAttribute("href");
        		    $ref_url = $entry1->getAttribute("href");
        		    $school_name = $entry1->nodeValue;
        		    $alias = explode('/',$ref_url);
        		    $school_alias = str_replace('.html','',$alias[count($alias)-1]);
        		    $school_data = array('school_name' => $school_name,'school_alias' => $school_alias,'ref_url' => $ref_url,'taluk_id' => $row['sc_taluk_id'],'sub_city_id' =>  $row['sub_city_id'],'common_city_id' => $row['common_city_id']);
        		   
        		    //$this->db->insert('schools', $school_data); 
        		   
                }
                
        		 /*
        	     $tableData = $data->pageProps->initialEventData->event->tables->league;
        	     $tableResultData = array_filter((array)$tableData);
        	     
        	     echo '<pre>';
        	     print_r($tableResultData);
        	     
        	   
        		    $cities_cond = array('city_id' => $city1['common_city_id']);
        		    $sub_cities = $this->Home_model->get_result('school_sub_cities',$cities_cond); 
            	    foreach ($sub_cities as $sub_city1) 
            		{
        		    
                    		   
                         	$html = file_get_contents('https://schools.org.in/tamil-nadu/'.$city1['school_city_alias'].'/'.$sub_city1['school_sub_city_alias']);
                    		$doc = DOMDocument::loadHTML($html);
                    		$xpath = new DOMXPath($doc);
                    		$query = "//table[@class='table table-striped']/tr/td/a";
                    		$entries = $xpath->query($query);
                    		
                    		echo '<pre>';
                    		print_r($entries);
                    // 		$team_data = array();
                    // 		$i = 1;
                    // 		$j = 0;
                    		foreach ($entries as $entry1) 
                    		{
                        		     $values = explode('Schools in ',$entry1->nodeValue);
                        		     $val = $values[1];
                        		     $cityAlias = trim(strtolower($val));
                        		     $cityName = str_replace('Cluster ','',$val);
                        		     $cityAlias = str_replace(' ','-',$cityAlias);
                        		     $cityAlias = str_replace('-cluster','',$cityAlias);
                        		  	 $taluk_data = array('sub_city_id' => $sub_city1['sc_sub_city_id'],'school_taluk_name' => $cityName,'school_taluk_alias' => $cityAlias);
                        			// $team_info = $this->Home_model->insert_record('school_taluk_clusters',$taluk_data);
                        			 
                    		     /*
                    		   // if($j != 1)
                    		   // {
                        		    if($i % 2 == 0)
                        		    {
                        		        if(is_numeric($entry1->nodeValue) != 1)
                        			    {
                        			        
                        			        $start = '(';
                        			        $end  = ')';
                        			        $replacement = '';
                        			        $str = $entry1->nodeValue;
                        			         $replacement = $start . $replacement . $end;
                        
                                            $start = preg_quote($start, '/');
                                            $end = preg_quote($end, '/');
                                            $regex = "/({$start})(.*?)({$end})/";
                                        
                                            $value = preg_replace($regex,$replacement,$str);
                                            $team = trim(str_replace('()','',$value));
                                            
                                            
                        			    }
                        		    }
                        		    
                        		   
                        		    if($i % 8 == 0)
                        		    {
                        		    	$j = 1;
                            		  
                        		    }
                        		
                        		     $team_data[$team][] = $entry1->nodeValue;
                        		    
                    		   // }
                    		   
                    		    //$i++;
                    		    //$j++;
                        }
            		
        		 }
        		 */
            }
        }
		 
		 /*
		 $pos = 1;
		 foreach($team_data as $key => $val)
		 {
		     echo $key;
		     echo '<br>';
		     if($key)
		     {
		         $team_result_data['team'] = $key;
    		     $team_result_data['matches'] = $val[1];
    		     $team_result_data['won'] = $val[2];
    		     $team_result_data['lost'] = $val[3];
    		     $team_result_data['ties'] = $val[4];
    		     $team_result_data['net_run_rate'] = $val[5];
    		     $team_result_data['points'] = $val[6];
    		     $team_result_data['position'] = $pos;
    		     
    		     echo '<pre>';
    		     print_r($team_result_data);
    		     
		     	$team_cond = array('team' => $key);
				$is_exists = $this->Home_model->get_result('ipl_overview',$team_cond,'single'); 
				if(count($is_exists) > 0)
				{
				    $update_cond = array('io_id' => $is_exists['io_id']);
					$team_info = $this->Home_model->update_record('ipl_overview',$team_result_data,$update_cond);
				}
				else
				{
				    
					$team_info = $this->Home_model->insert_record('ipl_overview',$team_result_data);	
				}
				
		        $pos++;
		     }
		   
		 }
		 */
	    
	}
	
	function updateSchoolInfoData()
	{
	    
	    echo 'test';
	    
       /*
        $sql = "SELECT sc_taluk_id,school_taluk_alias FROM `school_taluk_clusters` WHERE school_taluk_alias LIKE '%cent-%';";
        $result_data = $this->db->query($sql)->result_array();
        foreach($result_data as $val)
    	{
    	     $res = str_replace('cent-','cent_',$val['school_taluk_alias']);
    	     $team_result_data = array('school_taluk_alias' => $res);
    	     $update_cond = array('sc_taluk_id' => $val['sc_taluk_id']);
			 $team_info = $this->Home_model->update_record('school_taluk_clusters',$team_result_data,$update_cond);
    	     
    	}
        
        
         $sql = "SELECT * FROM `schools` WHERE is_updated = 0";
         $result_data = $this->db->query($sql)->result_array();
         
         foreach($result_data as $val)
    	 {
    	    
    	        $html = file_get_contents('https://schools.org.in/'.$val['ref_url']);
                $doc = DOMDocument::loadHTML($html);
        		$xpath = new DOMXPath($doc);
        		$query = "//p";
        		$entries = $xpath->query($query);
        		
        		$i = 0;
        		
        		foreach ($entries as $entry1) 
                {
                    if($i == 0)
        		    {
        		        $school_data['rating'] = $entry1->nodeValue;    
        		    }
        		    else
        		    {
        		        $school_data['about_school'] = $entry1->nodeValue;    
        		    }
        		    
        		    $i++;
                }
                
                $query1 = "//ul/li[@class='list-group-item list-group-item-light']";
        		$entries1 = $xpath->query($query1);
        		$count = 0;
        		foreach ($entries1 as $entry2) 
                {
                    $info_data = explode(':',$entry2->nodeValue);
        		    $school_info_data['info_category'][$count] = $info_data[0];
        		    $school_info_data['info_value'][$count] = $info_data[1];
        		    $count++;
                }
                
                $query2 = "//ul/li[@class='list-group-item']";
        		$entries2 = $xpath->query($query2);
        		$count1 = 0;
        		foreach ($entries2 as $entry3) 
                {
                    $infra_data = explode(':',$entry3->nodeValue);
        		    $school_infra_data['infra_category'][$count1] = $infra_data[0];
        		    $school_infra_data['infra_value'][$count1] = $infra_data[1];
        		    $count1++;
        		    
                }
                
                $query3 = "//h5";
        		$entries3 = $xpath->query($query3);
        		
        		$count2 = 0;
        		foreach ($entries3 as $entry4) 
                {
                    if($count2 == 1)
                    {
                        $acadamic_data = explode('Academic - ',$entry4->nodeValue);   
                        $school_data['school_acadamic'] = $acadamic_data[1];
                    }
                    $count2++;
                }
                
                $query4 = "//h4";
        		$entries4 = $xpath->query($query4);
        		
        		$count3 = 0;
        		foreach ($entries4 as $entry5) 
                {
                    if($count3 == 4)
                    {
                       $school_data['address'] = trim($entry5->nodeValue);
                    }
                    $count3++;
                }
                
                
                $query5 = "//script";
        		$entries5 = $xpath->query($query5);
                $count4 = 1;
                foreach ($entries5 as $res) 
                {
                    if($count4 == 13)
                    {
                        $map_data = explode('uluru = {',$res->nodeValue);
                        $map_datas = explode('};',$map_data[1]);
                        $map_data_1 = $map_datas[0];
                        $map_data_2 = explode(',',$map_data_1);
                        
                        $lat = str_replace('lat:','',$map_data_2[0]);
                        $lang = trim(str_replace('lng:','',$map_data_2[1]));
                        $school_data['lat'] = trim($lat);
                        $school_data['lang'] = trim($lang);
                    }
                    $count4++;
                }
                
                $school_data['is_updated'] = 1;
                
                
                
                
                $team_cond = array('school_id' => $val['school_id']);
				$is_exists = $this->Home_model->get_result('schools',$team_cond,'single'); 
				if(count($is_exists) > 0)
				{
				    $update_cond = array('school_id' => $val['school_id']);
					$team_info = $this->Home_model->update_record('schools',$school_data,$update_cond);
					
					if(count($school_info_data['info_category']) > 0)
					{
					    for($x = 0;$x < count($school_info_data['info_category']);$x++)
					    {
					        $school_info_datas = array('school_id' => $val['school_id'],'info_category' => $school_info_data['info_category'][$x],'info_value' => $school_info_data['info_value'][$x]);
					        $team_info = $this->Home_model->insert_record('school_information',$school_info_datas);	
					    }
					}
					
					if(count($school_infra_data['infra_category']) > 0)
					{
					    for($y = 0;$y < count($school_infra_data['infra_category']);$y++)
					    {
					        $school_infra_datas = array('school_id' => $val['school_id'],'infra_category' => $school_infra_data['infra_category'][$y],'infra_value' => $school_infra_data['infra_value'][$y]);
					        $team_infra = $this->Home_model->insert_record('school_infrastructure',$school_infra_datas);	
					    }
					}
				}
                 
    	     }
    	     
    	 */
    	 
               
    //           $team_cond = array('school_id' => $val['school_id'],'is_updated' => 0);
				// $is_exists = $this->Home_model->get_result('schools',$team_cond,'single'); 
				// if(count($is_exists) > 0)
				// {
				//     $update_cond = array('school_id' => $val['school_id']);
				// 	$team_info = $this->Home_model->update_record('schools',$school_data,$update_cond);
				// }
				// else
				// {
				    
				// 	$team_info = $this->Home_model->insert_record('ipl_overview',$school_data);	
				// }
				
        
	}
	
	function updateSchoolInfoDatas()
	{
	     $sql = "SELECT * FROM `schools` WHERE is_updated = 0";
         $result_data = $this->db->query($sql)->result_array();
         
         
         foreach($result_data as $val)
    	 {
    	    
    	        $html = file_get_contents('https://schools.org.in/'.$val['ref_url']);
                $doc = DOMDocument::loadHTML($html);
        		$xpath = new DOMXPath($doc);
        		$query = "//p";
        		$entries = $xpath->query($query);
        		
        		$i = 0;
        		
        		foreach ($entries as $entry1) 
                {
                    if($i == 0)
        		    {
        		        $school_data['rating'] = $entry1->nodeValue;    
        		    }
        		    else
        		    {
        		        $school_data['about_school'] = $entry1->nodeValue;    
        		    }
        		    
        		    $i++;
                }
                
                $query1 = "//ul/li[@class='list-group-item list-group-item-light']";
        		$entries1 = $xpath->query($query1);
        		$count = 0;
        		foreach ($entries1 as $entry2) 
                {
                    $info_data = explode(':',$entry2->nodeValue);
        		    $school_info_data[trim($info_data[0])] = trim($info_data[1]);
        		    $count++;
                }
                
                $school_info_value = json_encode($school_info_data);
                
                $query2 = "//ul/li[@class='list-group-item']";
        		$entries2 = $xpath->query($query2);
        		$count1 = 0;
        		foreach ($entries2 as $entry3) 
                {
                    $infra_data = explode(':',$entry3->nodeValue);
        		    $school_infra_data[trim($infra_data[0])] = trim($infra_data[1]);
        		    $count1++;
        		    
                }
                
                $school_infra_value = json_encode($school_infra_data);
                 
                $query3 = "//h5";
        		$entries3 = $xpath->query($query3);
        		
        		$count2 = 0;
        		foreach ($entries3 as $entry4) 
                {
                    if($count2 == 1)
                    {
                        $acadamic_data = explode('Academic - ',$entry4->nodeValue);   
                        $school_data['school_acadamic'] = $acadamic_data[1];
                    }
                    $count2++;
                }
                
                $query4 = "//h4";
        		$entries4 = $xpath->query($query4);
        		
        		$count3 = 0;
        		foreach ($entries4 as $entry5) 
                {
                    if($count3 == 4)
                    {
                       $school_data['address'] = trim($entry5->nodeValue);
                    }
                    $count3++;
                }
                
                
                $query5 = "//script";
        		$entries5 = $xpath->query($query5);
                $count4 = 1;
                foreach ($entries5 as $res) 
                {
                    if($count4 == 13)
                    {
                        $map_data = explode('uluru = {',$res->nodeValue);
                        $map_datas = explode('};',$map_data[1]);
                        $map_data_1 = $map_datas[0];
                        $map_data_2 = explode(',',$map_data_1);
                        
                        $lat = str_replace('lat:','',$map_data_2[0]);
                        $lang = trim(str_replace('lng:','',$map_data_2[1]));
                        $school_data['lat'] = trim($lat);
                        $school_data['lang'] = trim($lang);
                    }
                    $count4++;
                }
                
                $school_data['is_updated'] = 1;
                
                
                
                
                $team_cond = array('school_id' => $val['school_id']);
				$is_exists = $this->Home_model->get_result('schools',$team_cond,'single'); 
				if(count($is_exists) > 0)
				{
				    $update_cond = array('school_id' => $val['school_id']);
					$team_info = $this->Home_model->update_record('schools',$school_data,$update_cond);
					
					if($school_info_value)
					{
					    $school_info_datas = array('school_id' => $val['school_id'],'info_data' => $school_info_value);
					    $team_info = $this->Home_model->insert_record('school_information',$school_info_datas);	
					    
					}
					
					if($school_infra_value)
					{
				        $school_infra_datas = array('school_id' => $val['school_id'],'infra_data' => $school_infra_value);
				        $team_infra = $this->Home_model->insert_record('school_infrastructure',$school_infra_datas);	
				        
					}
				}
                 
    	     }
    	     	
        
	}
	
	function updateBankData()
	{
	    $html = file_get_contents('https://www.infoqik.com/banks/tamil-nadu');
        $doc = DOMDocument::loadHTML($html);
		$xpath = new DOMXPath($doc);
		//$query = "//div[@class='card-columns col-sm ']/a";
		$query = "//p[@class='card-text']";
		$entries = $xpath->query($query);
		echo '<pre>';
		print_r($entries);
		foreach ($entries as $entry) 
        {
            //$ref_url = $entry->getAttribute("href");
            //echo $ref_url;
            echo '<br>';
            $bank_cities =  str_replace(' (Tamil Nadu) Bank List','',$entry->nodeValue);
            echo '<pre>';
            print_r($bank_cities);
            echo '<br>';
            /*
            $info_data = explode(':',$entry->nodeValue);
		    $school_info_data['info_category'][$count] = $info_data[0];
		    $school_info_data['info_value'][$count] = $info_data[1];
		    $count++;
		    */
        }
	}
	
	
	


}