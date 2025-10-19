<!DOCTYPE html>
<html lang="en">

  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="Title" content="<?php echo $sub_category;?> - Seemore" />
    <meta name="description" content="Find list of the best <?php echo $sub_category;?> in <?php echo $city_name;?> along with their contact details for your reference.">
    <meta name="keywords" content="Seemore, common search, local search, healthcare, <?php echo $sub_category;?>, medicals, lab centers,<?php echo $city_name;?> <?php echo $sub_category;?>,<?php echo $city_name;?> hospital address,<?php echo $city_name;?> hospital contact details,hospital near <?php echo $city_name;?>" />
    <meta name="author" content="">
    <title><?php echo $sub_category;?> - Seemore</title>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "School",
      "name": "<?php echo $sub_category;?>, <?php echo $city_name;?>",
      "description": "<?php echo $sub_category;?> is a school in <?php echo $city_name;?>, Tamil Nadu. Find contact details and additional information.",
      "provider": {
        "@type": "Organization",
        "name": "<?php echo $sub_category;?> School Listing - seemore.in",
        "url": "<?php echo $category_cities_url;?>"
      },
      "address": {
        "@type": "PostalAddress",
        "addressLocality": "<?php echo $city_name;?>",
        "addressRegion": "Tamil Nadu",
        "addressCountry": "IN"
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
        <h1><?php echo $sub_category;?>  - Seemore</h1>
      </div>
    </div> 

    <section id="faq-p1" class="team-p1">
      <div class="container">
        <?php $this->load->view('home/breadcrumb');?>
        <div class="row">
          <div class="col-md-12">
            <div class="faq-p1-cont">
              <div class="service-h-tab"> 
                <h2><b><?php echo $sub_category;?></b></h2>



                <div class="tab-content" id="nav-tabContent">
                    <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab"> 
                      
                   <?php 
                  
                      if(isset($schools)){
                        $i = 0;
                      foreach ($schools as $val) {
                        if($i < 25){

                          $cat_cond = ['category_table_name' => $category];
                          $selected = ['cat_id'];
                          $category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
                          $cat_id = $category_result[0]['cat_id'];
                          $profile_id = $val['school_id'];
                          $cat_gallery_cond = array('cat_id' => $cat_id,'profile_id' => $val['school_id']);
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
                            $category_gallery_profile_img = Base_path.'assets/img/seemore_images/schools.png';
                          }
                          $profile_image = $category_gallery_profile_img;

                          $category_list_logo = 'fa-hospital-o';
                          $category_result_title = $val['school_name'];
                          $category_result_city  = $city_name;
                          $category_view_url  = base_url().''.$val['school_id'].'-'.$val['school_alias'].'-school-in-'.$sub_city_alias.'-'.$city_alias;
                          $is_paid = $val['is_paid'];

                         ?>
                         <div class="content <?php if($is_paid == 1){ echo 'bg-starship'; } ?>">
                          <div class="row">
                            <div class="col-md-3 text-center">
                              <div <?php if($profile_image == ''){ ?> class="" <?php } ?>> 
                                <?php if($profile_image == ''){ ?>
                                 <img src="https://www.seemore.in/assets/img/seemore_images/schools.png" height="50" width="70" class="responsive" alt="<?php echo $category_result_title;?>">
                                <?php }else{?>
                                  <div class="service-item-icon"> 
                                    <img src="<?php echo $profile_image;?>" height="50" width="75" class="responsive" alt="<?php echo $category_result_title;?>">
                                  </div>
                                <?php } ?>
                              </div>
                               
                            </div>
                            <div class="p-3 col-md-6">
                              <h4><?php echo $category_result_title;?></h4>
                              <h6><?php echo $category_result_city;?></h6>
                              <h6><?php echo $val['school_acadamic'];?></h6>
                              <!-- <div class="ml-5 mt-2 rate" id="ratings_<?php echo $i;?>">
                                  <input type="radio" id="star5_<?php echo $i;?>" name="rate_<?php echo $i;?>" value="5" />
                                  <label for="star5" title="text">5 stars</label>
                                  <input type="radio" id="star4_<?php echo $i;?>" name="rate_<?php echo $i;?>" value="4" />
                                  <label for="star4" title="text">4 stars</label>
                                  <input type="radio" id="star3_<?php echo $i;?>" name="rate_<?php echo $i;?>" value="3" checked/>
                                  <label for="star3" title="text">3 stars</label>
                                  <input type="radio" id="star2_<?php echo $i;?>" name="rate_<?php echo $i;?>" value="2" />
                                  <label for="star2" title="text">2 stars</label>
                                  <input type="radio" id="star1_<?php echo $i;?>" name="rate_<?php echo $i;?>" value="1" />
                                  <label for="star1" title="text">1 star</label>
                                </div> -->
                            </div>
                            <div class="p-3 col-md-3 text-center">
                              <a href="<?php echo $category_view_url;?>">
                                 <button class="custom-btn btn-11 float-center" id="contact" style="background: #0aa1b9;"><b> Contact Details</b></button>
                               </a>

                            </div>
                          </div> 
                        </div> 


                         <?php

                        $i++;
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
