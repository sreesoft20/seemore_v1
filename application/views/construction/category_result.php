<!DOCTYPE html>
<html lang="en">

  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="Title" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta name="description" content="Seemore - Common Search Engine, <?php echo $sub_category;?> in <?php echo $city_name;?>.You can search latest news,wedding information,construction information,healthcare information.">
    <meta name="keywords" content="Seemore, common search, local search, healthcare, hospitals, medicals, lab centers, wedding, beauty parlours, cabs , catering services,covering jwellery shops, marriage decorators, marriage halls,matiromony services,photography,construction,building material suppliers,electricians,painters,plumbers,political information, search services, local businesses, city yellow pages, indian search engine, online yellow pages" />
    <meta name="author" content="">
    <title><?php echo $sub_category;?> in <?php echo $city_name;?> -Seemore - Common Search Engine, <?php echo $sub_category;?> in <?php echo $city_name;?>, Latest News, Healthcare, Wedding, Construction, Politics Information</title>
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
    margin: 0 auto;
    border-bottom: 5px solid #2196f3;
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
    </style>
  </head>
  <?php $this->load->view('header');?>
  <body id="page-top">
    <div id="home-p" class="home-p bg-chathams text-center">
      <div class="container">
        <h1>Our list Of <?php echo $sub_category;?> in <?php echo $city_name;?></h1>
      </div>
    </div> 

   <?php $this->load->view('home/customer_request',$data);?>
   
    <section id="faq-p1" class="team-p1">
      <div class="container">
        <?php $this->load->view('home/breadcrumb');?>
        <div class="row">
          <div class="col-md-12">
            <div class="faq-p1-cont">
              <div class="service-h-tab"> 
                <h2><b><?php echo $sub_category;?> List In <?php echo $city_name;?></b></h2>



                <div class="tab-content" id="nav-tabContent">
                    <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab"> 
                      
                   <?php 
                  if($category == 'building_material_suppliers')
                  { 
                      if(isset($building_material_suppliers)){
                        $i = 0;
                      foreach ($building_material_suppliers as $val) {
                        if($i < 25){

                          $cat_cond = ['category_table_name' => $category];
                          $selected = ['cat_id'];
                          $category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
                          $cat_id = $category_result[0]['cat_id'];
                          $profile_id = $val['build_sup_id'];
                          $cat_gallery_cond = array('cat_id' => $cat_id,'profile_id' => $val['build_sup_id']);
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
                            $category_gallery_profile_img = Base_path.'assets/img/seemore_images/building_material_suppliers.png';
                          }
                          $data['profile_image'] = $category_gallery_profile_img;

                          $data['category_list_logo'] = 'fa-building';
                          $data['category_result_title'] = $val['build_material_supplier'];
                          $data['category_result_sub_city_address'] = $val['sub_city_address'];
                          $data['category_result_city']  = $city_name;
                          $data['category_view_url']  = base_url().''.$val['build_sup_id'].'-'.$val['alias'].'-building-material-suppliers-in-'.$val['city_alias'];
                          $data['i'] = $i;
                          $data['is_paid'] = $val['is_paid'];
                          
                          $this->load->view('construction/category_result_sub_view',$data);

                        $i++;
                          }
                        }
                      }
                  }
                  else if($category == 'electricians')
                  {  
                    if(isset($electricians)){
                        $j = 0;
                      foreach ($electricians as $val) {
                        if($j < 25){

                          $cat_cond = ['category_table_name' => $category];
                          $selected = ['cat_id'];
                          $category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
                          $cat_id = $category_result[0]['cat_id'];
                          $profile_id = $val['electrician_id'];
                          $cat_gallery_cond = array('cat_id' => $cat_id,'profile_id' => $val['electrician_id']);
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
                            $category_gallery_profile_img = Base_path.'assets/img/seemore_images/electrician.png';
                          }
                          $data['profile_image'] = $category_gallery_profile_img;
                          

                          $data['category_list_logo'] = 'fa-lightbulb-o';
                          $data['category_result_title'] = $val['electrician'];
                          $data['category_result_sub_city_address'] = $val['elect_address'];
                          $data['category_result_city']  = $city_name;
                          $data['category_view_url']  = base_url().''.$val['electrician_id'].'-'.$val['alias'].'-electricians-in-'.$val['elect_city_alias'];
                          $data['i'] = $i;
                          $data['is_paid'] = $val['is_paid'];
                          
                          $this->load->view('construction/category_result_sub_view',$data);
                        $j++;
                          }
                        }
                      }
                  }
                  else if($category == 'painters')
                  {  
                    if(isset($painters)){
                        $k = 0;
                      foreach ($painters as $val) {
                        if($k < 25){

                              $cat_cond = ['category_table_name' => $category];
                              $selected = ['cat_id'];
                              $category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
                              $cat_id = $category_result[0]['cat_id'];
                              $profile_id = $val['painter_id'];
                              $cat_gallery_cond = array('cat_id' => $cat_id,'profile_id' => $val['painter_id']);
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
                                $category_gallery_profile_img = Base_path.'assets/img/seemore_images/painters.png';
                              }
                              $data['profile_image'] = $category_gallery_profile_img;
                              

                              $data['category_list_logo'] = 'fa-paint-brush';
                              $data['category_result_title'] = $val['painter'];
                              $data['category_result_sub_city_address'] = $val['painter_address'];
                              $data['category_result_city']  = $city_name;
                              $data['category_view_url']  = base_url().''.$val['painter_id'].'-'.$val['alias'].'-painters-in-'.$val['city_alias'];
                              $data['i'] = $i;
                              $data['is_paid'] = $val['is_paid'];
                              
                              $this->load->view('construction/category_result_sub_view',$data);
                        $k++;
                          }
                        }
                      }
                  }
                  else if($category == 'plumbers')
                  {  
                    if(isset($plumbers)){
                        $k = 0;
                      foreach ($plumbers as $val) {
                        if($k < 25){
                          
                              $cat_cond = ['category_table_name' => $category];
                              $selected = ['cat_id'];
                              $category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
                              $cat_id = $category_result[0]['cat_id'];
                              $profile_id = $val['plumber_id'];
                              $cat_gallery_cond = array('cat_id' => $cat_id,'profile_id' => $val['plumber_id']);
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
                                $category_gallery_profile_img = Base_path.'assets/img/seemore_images/plumber_1.png';
                              }
                              $data['profile_image'] = $category_gallery_profile_img;
                              

                              $data['category_list_logo'] = 'fa-bath';
                              $data['category_result_title'] = $val['plumber'];
                              $data['category_result_sub_city_address'] = $val['plumb_address'];
                              $data['category_result_city']  = $city_name;
                              $data['category_view_url']  = base_url().''.$val['plumber_id'].'-'.$val['alias'].'-plumbers-in-'.$val['plumb_city_alias'];
                              $data['i'] = $i;
                              $data['is_paid'] = $val['is_paid'];
                              
                              $this->load->view('construction/category_result_sub_view',$data);
                        $k++;
                          }
                        }
                      }
                  }
                  else if($category == 'building_design_planners')
                  {  
                    if(isset($build_planners)){
                        $k = 0;
                      foreach ($build_planners as $val) {
                        if($k < 25){
                          
                              $cat_cond = ['category_table_name' => $category];
                              $selected = ['cat_id'];
                              $category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
                              $cat_id = $category_result[0]['cat_id'];
                              $profile_id = $val['build_plan_id'];
                              $cat_gallery_cond = array('cat_id' => $cat_id,'profile_id' => $val['build_plan_id']);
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
                                $category_gallery_profile_img = Base_path.'assets/img/seemore_images/build_planners.png';
                              }
                              $data['profile_image'] = $category_gallery_profile_img;
                              

                              $data['category_list_logo'] = 'fa-bath';
                              $data['category_result_title'] = $val['build_design_planner'];
                              $data['category_result_sub_city_address'] = $val['address'];
                              $data['category_result_city']  = $city_name;
                              $data['category_view_url']  = base_url().''.$val['build_plan_id'].'-'.$val['alias'].'-building-design-planners-in-'.$val['city_alias'];
                              $data['i'] = $i;
                              $data['is_paid'] = $val['is_paid'];
                              
                              $this->load->view('construction/category_result_sub_view',$data);
                        $k++;
                          }
                        }
                      }
                  }
                  ?>
                    </div>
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
