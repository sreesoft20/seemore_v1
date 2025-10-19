<!DOCTYPE html>
<html lang="en">

  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="Title" content="<?php echo $sub_category;?> list in <?php echo $city_name;?> - Seemore" />
    <meta name="description" content="Find list of the best <?php echo $sub_category;?> in <?php echo $city_name;?> along with their contact details for your reference.">
    <meta name="keywords" content="Seemore, common search, local search, healthcare, <?php echo $sub_category;?>, medicals, lab centers,<?php echo $city_name;?> <?php echo $sub_category;?>,<?php echo $city_name;?> hospital address,<?php echo $city_name;?> hospital contact details,hospital near <?php echo $city_name;?>" />
    <meta name="author" content="">
    <title><?php echo $sub_category;?> list in <?php echo $city_name;?> - Seemore</title>
     <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "LocalBusiness",
      "name": "<?php echo $sub_category;?> in <?php echo $city_name;?> - Directory",
      "description": "<?php echo $sub_category;?> List in <?php echo $city_name;?> - Find contact details of the best <?php echo $sub_category;?> in Tamil Nadu for your reference.",
      "provider": {
        "@type": "Organization",
        "name": "<?php echo $sub_category;?> List in <?php echo $city_name;?>",
        "url": "<?php echo $sub_category_url;?>"
      },
      "areaServed": {
        "@type": "Place",
        "name": "<?php echo $city_name;?>, Tamil Nadu, India"
      }
    }
    
    </script>
    <meta property="og:title" content="<?php echo $sub_category;?> list in <?php echo $city_name;?> - Seemore" />
    <meta property="og:type" content="Website" />
    <meta property="og:url" content="https://www.seemore.in/" />
    <meta property="og:image" content="<?php echo base_url();?>assets/img/favicon.ico" />
    <meta property="og:description" content="Find list of the best <?php echo $sub_category;?> in <?php echo $city_name;?> along with their contact details for your reference." />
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
    </style>
  </head>
  <?php $this->load->view('header');?>
  <body id="page-top">
    <div id="home-p" class="home-p bg-chathams text-center">
      <div class="container">
        <h1 class="wow fadeInUp" data-wow-delay="0.1s"><?php echo $sub_category;?> list in <?php echo $city_name;?> - Seemore</h1>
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



                <div class="row">
                          
                   <?php 
                  if($category == 'hospitals')
                  { 
                      if(isset($hospitals)){
                        $i = 0;
                      foreach ($hospitals as $val) {
                       // if($i < 25){

                          $cat_cond = ['category_table_name' => $category];
                          $selected = ['cat_id'];
                          $category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
                          $cat_id = $category_result[0]['cat_id'];
                          $profile_id = $val['hospital_id'];
                          $cat_gallery_cond = array('cat_id' => $cat_id,'profile_id' => $val['hospital_id']);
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
                            $category_gallery_profile_img = Base_path.'assets/img/seemore_images/hospitals.png';
                          }
                          $data['profile_image'] = $category_gallery_profile_img;

                          $data['category_list_logo'] = 'fa-hospital-o';
                          $data['category_result_title'] = $val['hospital'];
                          $data['category_result_sub_city_address'] = $val['sub_city_address'];
                          $data['category_result_city']  = $city_name;
                          $data['category_view_url']  = base_url().''.$val['hospital_id'].'-'.$val['alias'].'-address-in-'.$val['hospital_city_alias'];
                          $data['i'] = $i;
                          $data['is_paid'] = $val['is_paid'];

                          $this->load->view('healthcare/category_result_sub_view',$data);

                        $i++;
                      //    }
                        }
                      }
                  }
                  else if($category == 'medicals')
                  {  
                    if(isset($medicals)){
                        $j = 0;
                      foreach ($medicals as $val) {
                        if($j < 25){

                          $cat_cond = ['category_table_name' => $category];
                          $selected = ['cat_id'];
                          $category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
                          $cat_id = $category_result[0]['cat_id'];
                          $profile_id = $val['medical_id'];
                          $cat_gallery_cond = array('cat_id' => $cat_id,'profile_id' => $val['medical_id']);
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
                            $category_gallery_profile_img = Base_path.'assets/img/seemore_images/medicals.png';
                          }
                          $data['profile_image'] = $category_gallery_profile_img;
                          

                          $data['category_list_logo'] = 'fa-plus-square';
                          $data['category_result_title'] = $val['medical_name'];
                          $data['category_result_sub_city_address'] = $val['sub_city_address'];
                          $data['category_result_city']  = $city_name;
                          $data['category_view_url']  = base_url().''.$val['medical_id'].'-'.$val['alias'].'-contact-details-in-'.$val['med_city_alias'];
                          $data['i'] = $i;
                          $data['is_paid'] = $val['is_paid'];
                          
                          $this->load->view('healthcare/category_result_sub_view',$data);
                        $j++;
                          }
                        }
                      }
                  }
                  else if($category == 'lab_centers')
                  {  
                    if(isset($labs)){
                        $k = 0;
                      foreach ($labs as $val) {
                        if($k < 25){
                              $cat_cond = ['category_table_name' => $category];
                              $selected = ['cat_id'];
                              $category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
                              $cat_id = $category_result[0]['cat_id'];
                              $profile_id = $val['lab_id'];
                              $cat_gallery_cond = array('cat_id' => $cat_id,'profile_id' => $val['lab_id']);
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
                                $category_gallery_profile_img = Base_path.'assets/img/seemore_images/labs.png';
                              }
                              $data['profile_image'] = $category_gallery_profile_img;
                              
                              
                              $data['category_list_logo'] = 'fa-medkit';
                              $data['category_result_title'] = $val['lab_name'];
                              $data['category_result_sub_city_address'] = $val['sub_city_address'];
                              $data['category_result_city']  = $city_name;
                              $data['category_view_url']  = base_url().''.$val['lab_id'].'-'.$val['alias'].'-lab-centers-in-'.$val['city_alias'];
                              $data['i'] = $i;
                              $data['is_paid'] = $val['is_paid'];
                              
                              $this->load->view('healthcare/category_result_sub_view',$data);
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
    </section>  
  <?php echo $this->load->view('home/new_customer_form');?>
  </body>
</html>
