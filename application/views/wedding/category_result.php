<!DOCTYPE html>
<html lang="en">

  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="Title" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta name="description" content="Seemore - Common Search Engine, <?php echo $sub_category;?> in <?php echo $city_name;?>,News, Healthcare, Wedding, Construction, Politics Information.">
    <meta name="keywords" content="Seemore, common search, local search, healthcare, hospitals, medicals, lab centers, wedding, beauty parlours, cabs , catering services,covering jwellery shops, marriage decorators, marriage halls,matiromony services,photography,construction,building material suppliers,electricians,painters,plumbers,political information, search services, local businesses, city yellow pages, indian search engine, online yellow pages" />
    <meta name="author" content="">
    <title><?php echo $sub_category;?> in <?php echo $city_name;?> - Seemore - Common Search Engine, <?php echo $sub_category;?> in <?php echo $city_name;?>, Latest News, Healthcare, Wedding, Construction, Politics Information</title>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "LocalBusiness",
      "serviceType": "<?php echo $sub_category;?> List in <?php echo $city_name;?>",
      "provider": {
        "@type": "Website",
        "name": "<?php echo $sub_category;?> List in <?php echo $city_name;?> - seemore.in",
        "url": "<?php echo $sub_category_url;?>"
      },
      "description": "<?php echo $sub_category;?> List in <?php echo $city_name;?> - Find list of the best <?php echo $sub_category;?> in tamilnadu along with their contact details for your reference.",
      "areaServed": {
        "@type": "Category",
        "name": "<?php echo $sub_category;?>"
      }
    }
    </script>
    <meta property="og:title" content="Seemore - Common Search News, <?php echo $sub_category;?> in <?php echo $city_name;?>, Healthcare, Wedding, Construction, Politics Information" />
    <meta property="og:type" content="Website" />
    <meta property="og:url" content="https://www.seemore.in/" />
    <meta property="og:image" content="<?php echo base_url();?>assets/img/favicon.ico" />
    <meta property="og:description" content="Seemore - Common Search Engine, <?php echo $sub_category;?> in <?php echo $city_name;?>,News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information." />
    <meta property="al:ios:url" content="seemore://" />
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/favicon.ico" >
    <link rel=icon type="image/ico" href="<?php echo base_url();?>assets/img/favicon.ico" />
    <link rel="canonical" href="<?php echo $category_cities_url;?>" />
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-86333015-3"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    
      gtag('config', 'UA-86333015-3');
    </script>
    <style type="text/css">
  
.service-item {
    text-align: left !important;
}

.content
{
    padding: 10px;
    background: #fff;
/*  margin: 0 auto;*/
    border-bottom: 2px solid #2196f3;
    border-right: 2px solid #2196f3;
    border-top: 2px solid #2196f3;
    border-left: 2px solid #2196f3;
    width: 100% !important;
}

.content h4
{
  text-align: center !important;
}

.content h6
{
   font-weight: 700 !important;
   padding-bottom: 25px !important;
   text-align: center !important;
}

.nav-horizontal-scroll ul {
    height: 60px important;
}
    </style>
  </head>
  <?php $this->load->view('header');?>
  <body id="page-top">
    <div id="home-p" class="home-p bg-chathams text-center">
      <div class="container">
        <h1><?php echo $sub_category;?> in <?php echo $city_name;?> - Seemore</h1>
      </div>
    </div> 

   <?php $this->load->view('home/customer_request',$data);?>
   
    <section id="faq-p1" class="team-p1">
      <div class="container">
        <?php echo $this->load->view('home/breadcrumb');?>
        <div class="row">
          <div class="col-md-12">
            <div class="faq-p1-cont">
              <div class="service-h-tab"> 
                <h2><b><?php echo $sub_category;?> List In <?php echo $city_name;?></b></h2>



               <div class="row">       
                   <?php 
                  if($category == 'beauty_parlours')
                  { 
                      if(isset($beauty_parlours)){
                        $i = 0;
                      foreach ($beauty_parlours as $val) {
                        if($i < 25){

                          $cat_cond = ['category_table_name' => $category];
                          $selected = ['cat_id'];
                          $category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
                          $cat_id = $category_result[0]['cat_id'];
                          $profile_id = $val['bp_id'];
                          $cat_gallery_cond = array('cat_id' => $cat_id,'profile_id' => $val['bp_id']);
                          $category_gallery_data = $this->Home_model->get_result('category_gallery',$cat_gallery_cond);
                          $category_gallery = $category_gallery_data[0]['profile_image'];
                          $category_gallery_path = Base_path.'admin/uploads/category/'.$cat_id.'/'.$profile_id.'/';
                          $category_gallery_result = explode(',',$category_gallery);
                          $category_gallery_profile_img = $category_gallery_path.$category_gallery_result[0];
                         
                          if($category_gallery)
                          {
                            $category_gallery_profile_img = $category_gallery_profile_img;
                          }
                          else
                          {
                            $category_gallery_profile_img = Base_path.'assets/img/seemore_images/beauty_parlor.png';
                          }
                          $data['profile_image'] = $category_gallery_profile_img;
                          

                          $data['category_list_logo'] = 'fa-smile-o';
                          $data['category_result_title'] = $val['parlor_name'];
                          $data['category_result_city']  = $city_name;
                          $data['category_view_url']  = base_url().''.$val['bp_id'].'-'.$val['alias'].'-beauty-parlour-in-'.$val['city_alias'];
                          $data['i'] = $i;
                          $data['is_paid'] = $val['is_paid'];
                          
                          $this->load->view('wedding/category_result_sub_view',$data);

                        $i++;
                          }
                        }
                      }
                  }
                  else if($category == 'catering_services')
                  {  
                    if(isset($catering_services)){
                        $j = 0;
                      foreach ($catering_services as $val) {
                        if($j < 25){

                          $cat_cond = ['category_table_name' => $category];
                          $selected = ['cat_id'];
                          $category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
                          $cat_id = $category_result[0]['cat_id'];
                          $profile_id = $val['cs_id'];
                          $cat_gallery_cond = array('cat_id' => $cat_id,'profile_id' => $val['cs_id']);
                          $category_gallery_data = $this->Home_model->get_result('category_gallery',$cat_gallery_cond);
                          $category_gallery = $category_gallery_data[0]['profile_image'];
                          $category_gallery_path = Base_path.'admin/uploads/category/'.$cat_id.'/'.$profile_id.'/';
                          $category_gallery_result = explode(',',$category_gallery);
                          $category_gallery_profile_img = $category_gallery_path.$category_gallery_result[0];
                         
                          if($category_gallery)
                          {
                            $category_gallery_profile_img = $category_gallery_profile_img;
                          }
                          else
                          {
                            $category_gallery_profile_img = Base_path.'assets/img/seemore_images/catering_services.png';
                          }
                          $data['profile_image'] = $category_gallery_profile_img;
                          

                          $data['category_list_logo'] = 'fa-cutlery';
                          $data['category_result_title'] = $val['caterer_name'];
                          $data['category_result_city']  = $city_name;
                          $data['category_view_url']  = base_url().''.$val['cs_id'].'-'.$val['alias'].'-catering-services-in-'.$val['city_alias'];
                          $data['i'] = $i;
                          $data['is_paid'] = $val['is_paid'];

                          $this->load->view('wedding/category_result_sub_view',$data);
                        $j++;
                          }
                        }
                      }
                  }
                  else if($category == 'covering_jewellery_shops')
                  {  
                    if(isset($covering_jewellery_shops)){
                        $k = 0;
                      foreach ($covering_jewellery_shops as $val) {
                        if($k < 25){
                               $cat_cond = ['category_table_name' => $category];
                              $selected = ['cat_id'];
                              $category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
                              $cat_id = $category_result[0]['cat_id'];
                              $profile_id = $val['cjs_id'];
                              $cat_gallery_cond = array('cat_id' => $cat_id,'profile_id' => $val['cjs_id']);
                              $category_gallery_data = $this->Home_model->get_result('category_gallery',$cat_gallery_cond);
                              $category_gallery = $category_gallery_data[0]['profile_image'];
                              $category_gallery_path = Base_path.'admin/uploads/category/'.$cat_id.'/'.$profile_id.'/';
                              $category_gallery_result = explode(',',$category_gallery);
                              $category_gallery_profile_img = $category_gallery_path.$category_gallery_result[0];
                             
                              if($category_gallery)
                              {
                                $category_gallery_profile_img = $category_gallery_profile_img;
                              }
                              else
                              {
                                $category_gallery_profile_img = Base_path.'assets/img/seemore_images/covering_jwellery.png';
                              }
                              $data['profile_image'] = $category_gallery_profile_img;
                              

                              $data['category_list_logo'] = 'fa-diamond';
                              $data['category_result_title'] = $val['shop_name'];
                              $data['category_result_city']  = $city_name;
                              $data['category_view_url']  = base_url().''.$val['cjs_id'].'-'.$val['alias'].'-covering-jewellery-shops-in-'.$val['city_alias'];
                              $data['i'] = $i;
                              $data['is_paid'] = $val['is_paid'];
                              
                              $this->load->view('wedding/category_result_sub_view',$data);
                        $k++;
                          }
                        }
                      }
                  }
                  else if($category == 'marriage_decorators')
                  {  
                    if(isset($marriage_decorators)){
                        $k = 0;
                      foreach ($marriage_decorators as $val) {
                        if($k < 25){

                              $cat_cond = ['category_table_name' => $category];
                              $selected = ['cat_id'];
                              $category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
                              $cat_id = $category_result[0]['cat_id'];
                              $profile_id = $val['md_id'];
                              $cat_gallery_cond = array('cat_id' => $cat_id,'profile_id' => $val['md_id']);
                              $category_gallery_data = $this->Home_model->get_result('category_gallery',$cat_gallery_cond);
                              $category_gallery = $category_gallery_data[0]['profile_image'];
                              $category_gallery_path = Base_path.'admin/uploads/category/'.$cat_id.'/'.$profile_id.'/';
                              $category_gallery_result = explode(',',$category_gallery);
                              $category_gallery_profile_img = $category_gallery_path.$category_gallery_result[0];
                             
                              if($category_gallery)
                              {
                                $category_gallery_profile_img = $category_gallery_profile_img;
                              }
                              else
                              {
                                $category_gallery_profile_img = Base_path.'assets/img/seemore_images/marriage_decoration.png';
                              }
                              $data['profile_image'] = $category_gallery_profile_img;
                              

                              $data['category_list_logo'] = 'fa-gift';
                              $data['category_result_title'] = $val['decorator_name'];
                              $data['category_result_city']  = $city_name;
                              $data['category_view_url']  = base_url().''.$val['md_id'].'-'.$val['alias'].'-marriage-decorators-in-'.$val['city_alias'];
                              $data['i'] = $i;
                              $data['is_paid'] = $val['is_paid'];
                              
                              $this->load->view('wedding/category_result_sub_view',$data);
                        $k++;
                          }
                        }
                      }
                  }
                  else if($category == 'marriage_halls')
                  {  
                    if(isset($marriage_halls)){
                        $j = 0;
                      foreach ($marriage_halls as $val) {
                        if($j < 25){

                          $cat_cond = ['category_table_name' => $category];
                          $selected = ['cat_id'];
                          $category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
                          $cat_id = $category_result[0]['cat_id'];
                          $profile_id = $val['mh_id'];
                          $cat_gallery_cond = array('cat_id' => $cat_id,'profile_id' => $val['mh_id']);
                          $category_gallery_data = $this->Home_model->get_result('category_gallery',$cat_gallery_cond);
                          $category_gallery = $category_gallery_data[0]['profile_image'];
                          $category_gallery_path = Base_path.'admin/uploads/category/'.$cat_id.'/'.$profile_id.'/';
                          $category_gallery_result = explode(',',$category_gallery);
                          $category_gallery_profile_img = $category_gallery_path.$category_gallery_result[0];
                         
                          if($category_gallery)
                          {
                            $category_gallery_profile_img = $category_gallery_profile_img;
                          }
                          else
                          {
                            $category_gallery_profile_img = Base_path.'assets/img/seemore_images/marriage_halls.png';
                          }
                          $data['profile_image'] = $category_gallery_profile_img;
                          
                          $data['category_list_logo'] = 'fa-building';
                          $data['category_result_title'] = $val['marriage_hall'];
                          $data['category_result_city']  = $city_name;
                          $data['category_view_url']  = base_url().''.$val['mh_id'].'-'.$val['alias'].'-marriage-halls-in-'.$val['city_alias'];
                          $data['i'] = $i;
                          $data['is_paid'] = $val['is_paid'];
                          
                          $this->load->view('wedding/category_result_sub_view',$data);
                        $j++;
                          }
                        }
                      }
                  }
                  else if($category == 'matiromony_services')
                  {  
                    if(isset($matiromony_services)){
                        $k = 0;
                      foreach ($matiromony_services as $val) {
                        if($k < 25){
                              $cat_cond = ['category_table_name' => 'matrimonial_services'];
                              $selected = ['cat_id'];
                              $category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
                              $cat_id = $category_result[0]['cat_id'];
                              $profile_id = $val['mat_id'];
                              $cat_gallery_cond = array('cat_id' => $cat_id,'profile_id' => $val['mat_id']);
                              $category_gallery_data = $this->Home_model->get_result('category_gallery',$cat_gallery_cond);
                              $category_gallery = $category_gallery_data[0]['profile_image'];
                              $category_gallery_path = Base_path.'admin/uploads/category/'.$cat_id.'/'.$profile_id.'/';
                              $category_gallery_result = explode(',',$category_gallery);
                              $category_gallery_profile_img = $category_gallery_path.$category_gallery_result[0];
                             
                              if($category_gallery)
                              {
                                $category_gallery_profile_img = $category_gallery_profile_img;
                              }
                              else
                              {
                                $category_gallery_profile_img = Base_path.'assets/img/seemore_images/matrimony_services.png';
                              }
                              $data['profile_image'] = $category_gallery_profile_img;
                              

                              $data['category_list_logo'] = 'fa-slideshare';
                              $data['category_result_title'] = $val['matrimonial_name'];
                              $data['category_result_city']  = $city_name;
                              $data['category_view_url']  = base_url().''.$val['mat_id'].'-'.$val['alias'].'-matiromony-services-in-'.$val['city_alias'];
                              $data['i'] = $i;
                              $data['is_paid'] = $val['is_paid'];

                              $this->load->view('wedding/category_result_sub_view',$data);
                        $k++;
                          }
                        }
                      }
                  }
                  else if($category == 'photography')
                  {  
                    if(isset($photography)){
                        $k = 0;
                      foreach ($photography as $val) {
                        if($k < 25){
                              $data['category_list_logo'] = 'fa-camera';
                              $data['category_result_title'] = $val['photographer_name'];
                              $data['category_result_city']  = $city_name;
                              $data['category_view_url']  = base_url().''.$val['photograph_id'].'-'.$val['alias'].'-photography-in-'.$val['city_alias'];
                              $data['i'] = $i;
                              $data['is_paid'] = $val['is_paid'];
                              $data['profile_image'] = Base_path.'assets/img/seemore_images/photography.png';

                              $this->load->view('wedding/category_result_sub_view',$data);
                        $k++;
                          }
                        }
                      }
                  }
                  else if($category == 'cabs')
                  {  
                    if(isset($cabs)){
                        $k = 0;
                      foreach ($cabs as $val) {
                        if($k < 25){
                              $cat_cond = ['category_table_name' => $category];
                              $selected = ['cat_id'];
                              $category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
                              $cat_id = $category_result[0]['cat_id'];
                              $profile_id = $val['cab_id'];
                              $cat_gallery_cond = array('cat_id' => $cat_id,'profile_id' => $val['cab_id']);
                              $category_gallery_data = $this->Home_model->get_result('category_gallery',$cat_gallery_cond);
                              $category_gallery = $category_gallery_data[0]['profile_image'];
                              $category_gallery_path = Base_path.'admin/uploads/category/'.$cat_id.'/'.$profile_id.'/';
                              $category_gallery_result = explode(',',$category_gallery);
                              $category_gallery_profile_img = $category_gallery_path.$category_gallery_result[0];
                             
                              if($category_gallery)
                              {
                                $category_gallery_profile_img = $category_gallery_profile_img;
                              }
                              else
                              {
                                $category_gallery_profile_img = Base_path.'assets/img/seemore_images/cab.png';
                              }
                              $data['profile_image'] = $category_gallery_profile_img;
                              

                              $data['category_list_logo'] = 'fa-cab';
                              $data['category_result_title'] = $val['cab_name'];
                              $data['category_result_city']  = $city_name;
                              $data['category_view_url']  = base_url().''.$val['cab_id'].'-'.$val['alias'].'-cabs-in-'.$val['cab_city_alias'];
                              $data['i'] = $i;
                              $data['is_paid'] = $val['is_paid'];
                              
                              $this->load->view('wedding/category_result_sub_view',$data);
                        $k++;
                          }
                        }
                      }
                  }
                  else if($category == 'astrologers')
                  {  
                    if(isset($astrologers)){
                        $k = 0;
                      foreach ($astrologers as $val) {
                        if($k < 25){
                              $cat_cond = ['category_table_name' => $category];
                              $selected = ['cat_id'];
                              $category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
                              $cat_id = $category_result[0]['cat_id'];
                              $profile_id = $val['ast_id'];
                              $cat_gallery_cond = array('cat_id' => $cat_id,'profile_id' => $val['ast_id']);
                              $category_gallery_data = $this->Home_model->get_result('category_gallery',$cat_gallery_cond);
                              $category_gallery = $category_gallery_data[0]['profile_image'];
                              $category_gallery_path = Base_path.'admin/uploads/category/'.$cat_id.'/'.$profile_id.'/';
                              $category_gallery_result = explode(',',$category_gallery);
                              $category_gallery_profile_img = $category_gallery_path.$category_gallery_result[0];
                             
                              if($category_gallery)
                              {
                                $category_gallery_profile_img = $category_gallery_profile_img;
                              }
                              else
                              {
                                $category_gallery_profile_img = Base_path.'assets/img/seemore_images/astrolgers.png';
                              }
                              $data['profile_image'] = $category_gallery_profile_img;
                              

                              $data['category_list_logo'] = 'fa-user';
                              $data['category_result_title'] = $val['astrologer_name'];
                              $data['category_result_city']  = $city_name;
                              $data['category_view_url']  = base_url().''.$val['ast_id'].'-'.$val['alias'].'-astrologers-in-'.$val['city_alias'];
                              $data['i'] = $i;
                              $data['is_paid'] = $val['is_paid'];
                              
                              $this->load->view('wedding/category_result_sub_view',$data);
                        $k++;
                          }
                        }
                      }
                  }
                  else if($category == 'furniture_dealers')
                  {  
                    if(isset($furniture_dealers)){
                        $k = 0;
                      foreach ($furniture_dealers as $val) {
                        if($k < 25){
                              $cat_cond = ['category_table_name' => $category];
                              $selected = ['cat_id'];
                              $category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
                              $cat_id = $category_result[0]['cat_id'];
                              $profile_id = $val['fd_id'];
                              $cat_gallery_cond = array('cat_id' => $cat_id,'profile_id' => $val['fd_id']);
                              $category_gallery_data = $this->Home_model->get_result('category_gallery',$cat_gallery_cond);
                              $category_gallery = $category_gallery_data[0]['profile_image'];
                              $category_gallery_path = Base_path.'admin/uploads/category/'.$cat_id.'/'.$profile_id.'/';
                              $category_gallery_result = explode(',',$category_gallery);
                              $category_gallery_profile_img = $category_gallery_path.$category_gallery_result[0];
                             
                              if($category_gallery)
                              {
                                $category_gallery_profile_img = $category_gallery_profile_img;
                              }
                              else
                              {
                                $category_gallery_profile_img = Base_path.'assets/img/seemore_images/furniture_dealers.png';
                              }
                              $data['profile_image'] = $category_gallery_profile_img;
                              

                              $data['category_list_logo'] = 'fa-user';
                              $data['category_result_title'] = $val['dealer_name'];
                              $data['category_result_city']  = $city_name;
                              $data['category_view_url']  = base_url().''.$val['fd_id'].'-'.$val['alias'].'-furniture-dealers-in-'.$val['city_alias'];
                              $data['i'] = $i;
                              $data['is_paid'] = $val['is_paid'];
                              
                              $this->load->view('wedding/category_result_sub_view',$data);
                        $k++;
                          }
                        }
                      }
                  }
                  else if($category == 'readymade_shops')
                  {  
                    if(isset($readymade_shops)){
                        $k = 0;
                      foreach ($readymade_shops as $val) {
                        if($k < 25){
                              $cat_cond = ['category_table_name' => $category];
                              $selected = ['cat_id'];
                              $category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
                              $cat_id = $category_result[0]['cat_id'];
                              $profile_id = $val['rs_id'];
                              $cat_gallery_cond = array('cat_id' => $cat_id,'profile_id' => $val['rs_id']);
                              $category_gallery_data = $this->Home_model->get_result('category_gallery',$cat_gallery_cond);
                              $category_gallery = $category_gallery_data[0]['profile_image'];
                              $category_gallery_path = Base_path.'admin/uploads/category/'.$cat_id.'/'.$profile_id.'/';
                              $category_gallery_result = explode(',',$category_gallery);
                              $category_gallery_profile_img = $category_gallery_path.$category_gallery_result[0];
                             
                              if($category_gallery)
                              {
                                $category_gallery_profile_img = $category_gallery_profile_img;
                              }
                              else
                              {
                                $category_gallery_profile_img = Base_path.'assets/img/seemore_images/readymade_shops.png';
                              }
                              $data['profile_image'] = $category_gallery_profile_img;
                              

                              $data['category_list_logo'] = 'fa-user';
                              $data['category_result_title'] = $val['shop_name'];
                              $data['category_result_city']  = $city_name;
                              $data['category_view_url']  = base_url().''.$val['rs_id'].'-'.$val['alias'].'-readymade-shops-in-'.$val['city_alias'];
                              $data['i'] = $i;
                              $data['is_paid'] = $val['is_paid'];
                              
                              $this->load->view('wedding/category_result_sub_view',$data);
                        $k++;
                          }
                        }
                      }
                  }
                  ?>
                  </div>
                  <div class="row">   
                  </div>
              </div>
            </div>
          </div>
        </div>
      </div>      
    </section>  
  <?php echo $this->load->view('home/new_customer_form');?>
  </body>
</html>
