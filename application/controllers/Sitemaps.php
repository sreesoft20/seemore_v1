<?php
class Sitemaps extends CI_Controller
{
    function __construct()
    {
        parent::__construct();   
        $this->load->helper('google_sitemap'); //Load Plugin
		ini_set('memory_limit', '2048M');
    }
    
 //    function buildindex()
 //    {
	// 	$this->load->helper('directory');
	// 	$map = directory_map(sitemap_url,2);
	// 	$xmlName = "sitemap";
	// 	$sitemapindex = new google_sitemap;
		
	// 	foreach ($map as $k => $fileName)
	// 	{			
	// 		if (!is_array($fileName))
	// 		{
	// 			if (substr_compare($fileName, '.xml' , -strlen('.xml'), strlen('.xml')) === 0)
	// 			{
	// 				if ($fileName <> 'sitemap.xml')
	// 				{
	// 					$item = new google_sitemap_item(base_url()."sitemaps/".$fileName,date('c',filemtime(sitemap_url.$fileName)), 'daily', '1.0' );
	// 					$sitemapindex->add_item($item);
	// 				}
	// 			}
	// 		}
	// 		else if(is_array($fileName))
	// 		{
	// 			for($i=0;$i<count($fileName);$i++)
	// 			{
	// 				if (!is_array($fileName[$i]))
	// 				{
	// 					if (substr_compare($fileName[$i], '.xml' , -strlen('.xml'), strlen('.xml')) === 0)
	// 					{
	// 						if ($fileName[i] <> 'sitemap.xml')
	// 						{
	// 							$item = new google_sitemap_item(base_url()."sitemaps/".$k."/".$fileName[$i],date('c',filemtime(sitemap_url.$k."/".$fileName[$i])), 'daily', '1.0' );
	// 							$sitemapindex->add_item($item);
	// 						}
	// 					}
	// 				}
	// 			}
	// 		}
	// 	}

	// 	$this->buildsitemapindex($sitemapindex, $xmlName);

	// 	 //Let's Ping google
 //        //$this->_pingGoogleSitemaps("http://spicyonion.com/sitemap.xml");
 //    }
	
	// function buildmovie()
 //    {
 //        $this->load->model('sitemap_model');
 //        $moviealias = $this->sitemap_model->getMovieAlias();  
	// 	$xmlName = "movie-sitemap";  
		
 //        $i = 1; $j = 1;
                        
 //        $sitemap = new google_sitemap; //Create a new Sitemap Object
		
	// 	$item = new google_sitemap_item(base_url()."movie/",date("Y-m-d"), 'daily', '0.8' );
	// 	$sitemap->add_item($item);
				
	// 	$item = new google_sitemap_item(base_url()."movie/latest-tamil-movies/",date("Y-m-d"), 'daily', '0.8' );
	// 	$sitemap->add_item($item);
		
	// 	$item = new google_sitemap_item(base_url()."movie/upcoming-tamil-movies/",date("Y-m-d"), 'daily', '0.8' );
	// 	$sitemap->add_item($item);
		
	// 	$item = new google_sitemap_item(base_url()."movie/recent-tamil-movies/",date("Y-m-d"), 'daily', '0.8' );
	// 	$sitemap->add_item($item);
                  
 //        if($moviealias->num_rows() > 0)
 //        {
 //            foreach ($moviealias->result() as $row)
 //            {
 //                $item = new google_sitemap_item(base_url()."movie/".$row->movieAlias."/",date("Y-m-d"), 'weekly', '0.8' ); //Create a new Item
 //                if($i > 30000)
 //                {
 //                    $this->buildsitemap($sitemap, $xmlName.'-'.$j);    
 //                    $sitemap = new google_sitemap; //Create a new Sitemap Object
 //                    $sitemap->add_item($item);
 //                    $i = 1;    
 //                    $j++;
 //                }
 //                else
 //                {
 //                    $sitemap->add_item($item); //Append the item to the sitemap object  
 //                }
 //                $i++;
 //            }
 //        }
		
	// 	$this->buildsitemap($sitemap, $xmlName.'-'.$j);
 //    }
	
	function build_hospitals($sitemap = NULL, $xmlName = NULL)
	{
		$this->load->model('sitemaps_model');
		$select_values = array('hospital','hospital_id','hospital_city_alias');
		$hospitalalias = $this->sitemaps_model->get_results('hospitals',$select_values);  
		// echo '<pre>';
		// print_r($hospitalalias);
		// echo '</pre>';

		// $hospital_alias = preg_replace('/[^\p{L}\p{N}\s]/u', '', $val['hospital']);

		$xmlName = "hospitals-sitemap";  
		
        $i = 1; $j = 1;
                        
        $sitemap = new google_sitemap; //Create a new Sitemap Object
		
		// $item = new google_sitemap_item(base_url()."movie/",date("Y-m-d"), 'daily', '0.8' );
		// $sitemap->add_item($item);
				
		// $item = new google_sitemap_item(base_url()."movie/latest-tamil-movies/",date("Y-m-d"), 'daily', '0.8' );
		// $sitemap->add_item($item);
		
		// $item = new google_sitemap_item(base_url()."movie/upcoming-tamil-movies/",date("Y-m-d"), 'daily', '0.8' );
		// $sitemap->add_item($item);
		
		// $item = new google_sitemap_item(base_url()."movie/recent-tamil-movies/",date("Y-m-d"), 'daily', '0.8' );
		// $sitemap->add_item($item);
                  
        if(count($hospitalalias) > 0)
        {
            foreach ($hospitalalias as $row)
            {
            	$hospital_alias = preg_replace('/[^\p{L}\p{N}\s]/u', '', $row['hospital']);
            	$hosp_alias = strtolower(str_replace(' ','-',$hospital_alias));

                $item = new google_sitemap_item(base_url().$row['hospital_id']."-".$hosp_alias."-hospital-in-".$row['hospital_city_alias']."/",date("Y-m-d"), 'weekly', '0.8' ); //Create a new Item
                if($i > 30000)
                {
                    $this->buildsitemap($sitemap, $xmlName.'-'.$j);    
                    $sitemap = new google_sitemap; //Create a new Sitemap Object
                    $sitemap->add_item($item);
                    $i = 1;    
                    $j++;
                }
                else
                {
                    $sitemap->add_item($item); //Append the item to the sitemap object  
                }
                $i++;
            }
        }
		
		$this->buildsitemap($sitemap, $xmlName.'-'.$j);

	}

	function buildsitemapindex($sitemap = NULL, $xmlName = NULL)
	{
		$sitemap->buildsitemapindex(sitemap_index_url.$xmlName.".xml"); 
		echo $xmlName.' Sitemap Successfully generated';
	}
	
    function buildsitemap($sitemap = NULL, $xmlName = NULL)
    {
        $sitemap->build(sitemap_url.$xmlName.".xml"); //Build it...		
        $data = implode("", file(sitemap_url.$xmlName.".xml"));
        $gzdata = gzencode($data, 9); //Let's compress it to gz
        $fp = fopen(sitemap_url.$xmlName.".xml.gz", "w");
        fwrite($fp, $gzdata);
        fclose($fp);
        echo $xmlName.' Sitemap Successfully generated<br>';
    }
}