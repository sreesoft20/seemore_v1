<!DOCTYPE html>
<html lang="en">
  <head>
     <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="Title" content="<?php echo $category_title;?> - Hospitals -  Hospitals in <?php echo $category_city_name;?> - Seemore" />
    <meta name="description" content="<?php echo $category_title;?>  Hospitals in <?php echo $category_city_name;?>.  View  Contact Number, Ratings & Reviews, Clinic Address.">
    <meta name="keywords" content="<?php echo $category_title;?> <?php echo $category_city_name;?>, Contact number, Phone number, Address, Map, <?php echo $category_title;?> <?php echo $category_city_name;?>,Hospital near me" />
    <meta name="author" content="">
    <title><?php echo $category_title;?> - Hospitals -  Hospitals in <?php echo $category_city_name;?> - Seemore</title>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Pharmacy",
      "name": "<?php echo $category_title;?>",
      "url": "<?php echo $view_page_url;?>",
      "telephone": "<?php echo $category_contact;?>",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "<?php echo $category_address;?>",
        "addressLocality": "<?php echo $category_city_name;?>",
        "addressRegion": "Tamil Nadu",
        "addressCountry": "IN"
      }
    }
    </script>
    <meta property="og:title" content="<?php echo $category_title;?> - Hospitals -  Hospitals in <?php echo $category_city_name;?> - Seemore" />
    <meta property="og:type" content="Website" />
    <meta property="og:url" content="https://www.seemore.in/" />
    <meta property="og:image" content="<?php echo base_url();?>assets/img/favicon.ico" />
    <meta property="og:description" content="<?php echo $category_title;?>  Hospitals in <?php echo $category_city_name;?>.  View  Contact Number, Ratings & Reviews, Clinic Address." />
    <meta property="al:ios:url" content="seemore://" />
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/favicon.ico" >
    <link rel=icon type="image/ico" href="<?php echo base_url();?>assets/img/favicon.ico" />
    <link rel="canonical" href="<?php echo $view_page_url;?>" />
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-86333015-3"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    
      gtag('config', 'UA-86333015-3');
    </script>
    <style type="text/css">
      
    .head_title a{
      color: white;
    }

    .nav-horizontal-scroll ul li {
      min-width: 50% !important;
    }

    .service-padding
    {
      background-color: #e9ecef;
    }
    
    
    .paid_view
    {
      box-shadow: 3px 3px 10px 1px rgba(158,158,158,.68);
      border: 20px solid transparent;
      padding: 15px;
      background-color: cornsilk;
      border-image: url(<?php echo base_url();?>assets/img/banners/66.jpg) 50 round;
    }


/* Slider */


/* wraps entire slider */
.slider-wrapper {
  overflow: hidden;
  width: 100%;
  position: relative;
}

.slider-nav {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  text-align: center;
  margin: 0;
  padding: 1%;
  background: rgba(0,0,0,0.6);
  color: #fff;
}

/* slider controls*/
.control {
  position: absolute;
  top: 50%;
  width: 20px;
  height: 10px;
  color: #fff;
  font-size: 3rem;
  padding: 0;
  margin: 0;
  line-height: 5px;
}

.prev,
.next {
  cursor: pointer;
  transition: all 0.2s ease;
  -webkit-touch-callout: none;
  -webkit-user-select: none;
  -khtml-user-select: none;
  -moz-user-select: none;
  -ms-user-select: none;
   user-select: none;
  background: rgba(0,0,0,0.3);
  padding: 1rem;
}

.prev {
  left: 1.1rem;
}

.next {
  right: 1.1rem;
}

.prev:hover,
.next:hover {
  transform: scale(1.5,1.5);
}

.slider-container {
  /* 
  n variable holds number of images to make .container wide enough 
  to hold all its image children 
  that still have the same width as its parent
  */
  display: flex;
  align-items: center;
  overflow-y: hidden;
  width: 100%; /* fallback */
  width: calc(var(--n)*100%);
  height: 31vw; 
  max-height: 100vh;
  transform: translate(calc(var(--i, 0)/var(--n)*-100% + var(--tx, 0px)));
}

/* transition animation for the slider */
.smooth { 
  /* f computes actual animation duration via JS */
  transition: transform calc(var(--f, 1)*.5s) ease-out; 
}

/* images for the slider */
.sliderImage {
  width: 100%; /* can't take this out either as it breaks Chrome */
  width: calc(100%/var(--n));
  pointer-events: none;
}

/* Slider */

    </style>
  </head>
 <?php $this->load->view('header');?>
 <?php
    $this->load->library('library');
    $result = $this->library->calculate_count($category_id,$category_table_name,$cat_ref_id,$category_view_id,$view_page_url);
  ?>
  <body id="page-top">
    <?php if($is_paid != 1){ ?> 
    <div id="home-p" class="home-p construction_banner text-center">
      <div class="container">
        <h1 class="wow fadeInUp" data-wow-delay="0.1s"><?php echo $category_title;?> in <?php echo $category_city_name;?> - Seemore</h1>
      </div>
    </div>
      <nav class="nav-horizontal-scroll about-content-box mobile_view">
        <ul>
          <?php if(count($hospitals) > 0){?>
            <li data-page="one" <?php if($category == 'hospitals'){ ?> class="nav-active bg-chathams" <?php } ?>>
              <span>
                <a href="<?php echo base_url();?>hospital-list-in-<?php echo $category_city_alias;?>" class="bloc-icon">
                    <img src="https://www.seemore.in/assets/img/seemore_images/hospitals.png" height="35" width="35" class="responsive" alt="Hospitals">
                    <p class="text-muted" style="font-size:xx-small;font-weight: bolder;">Hospitals</p></i>
                </a>
              </span>
            </li>
          <?php } ?>
          <?php if(count($medicals) > 0){?>
          <li data-page="one" <?php if($category == 'medicals'){ ?> class="nav-active bg-chathams" <?php } ?>>
            <span>
              <a href="<?php echo base_url();?>medicals-list-in-<?php echo $category_city_alias;?>" class="bloc-icon">
                  <img src="https://www.seemore.in/assets/img/seemore_images/medicals.png" height="35" width="35" class="responsive" alt="Medicals">
                  <p class="text-muted" style="font-size:xx-small;font-weight: bolder;">Medicals</p></i>
              </a>
            </span>
          </li>
          <?php } ?>
          <?php if(count($lab_centres) > 0){?>
          <li data-page="one" <?php if($category == 'lab_centers'){ ?> class="nav-active bg-chathams" <?php } ?>>
            <span>
              <a href="<?php echo base_url();?>lab-centers-list-in-<?php echo $category_city_alias;?>" class="bloc-icon">
                  <img src="https://www.seemore.in/assets/img/seemore_images/labs.png" height="35" width="35" class="responsive" alt="Lab Centers">
                  <p class="text-muted" style="font-size:xx-small;font-weight: bolder;">Lab Centers</p></i>
              </a>
            </span>
          </li>
          <?php } ?>
        </ul>
      </nav>
    <?php }else{ ?> 
      <h4 class="text-center"><?php echo $category_title;?> in <?php echo $category_city_name;?></h4>
      
    <?php  } ?>
    <section <?php if($is_paid != 1){ ?> id="comp-offer" <?php } ?>  class="team-p2">
      <div class="container">
        <?php $this->load->view('home/breadcrumb');?>

        <div class="row">
           
           
            <div class="cities col-md-<?php if($is_paid == 1){ ?>12 <?php }else{ ?>8 <?php } ?> col-sm-12" style="display:block;">
                <div class="team-p2-cont text-center <?php if($is_paid == 1){ ?> paid_view <?php } ?>">
                    <div class="result-item-icon"> 
                      <img src="<?php echo $profile_image;?>" height="35" width="35" class="responsive" alt="HEALTHCARE" style="border-radius: inherit;">
                    </div>
                        <h3><?php echo $category_title;?></h3>
                        <h4><?php echo $category_city_name;?></h4>
                        <p>
                          <span><?php echo $category_title;?></span><br>
                          <span><?php echo $category_address;?></span><br>
                          <span><?php echo $category_contact;?></span><br>
                            <span><?php echo $category_city_name;?></span>
                        </p> 
                        <input type="hidden" id="category_title" value="<?php echo $category_title;?>">
                        <input type="hidden" id="category_address" value="<?php echo $category_address;?>">
                        <input type="hidden" id="category_contact" value="<?php echo $category_contact;?>">
                        <input type="hidden" id="category_city_name" value="<?php echo $category_city_name;?>">
                           <?php
                            if($is_paid != 1)
                            {
                              if($category_noted == 1)
                              {
                                ?>
                                <button class="btn btn-md btn-dark float-center"><i class="fa fa-check"></i> Noted</button>
                                <?php
                              }
                              else
                              {
                                ?>
                                <button class="custom-btn btn-11 float-center" id="<?php echo $category_notes_name;?>_notes_<?php echo $category_view_id;?>" onclick="storeNotes('<?php echo $category_notes_name;?>','<?php echo $category_view_id;?>');" style="background: #0aa1b9;"><b>Note</b></button>
                                <br>
                                <?php
                              }
                            }
                            ?>
                    </div>
                     <?php if($is_paid == 1){ ?>
                    <div class="row col-12">
                      <div class="col-3">
                        <h6 class="bg-default p-2 text-center" style="color:#fff;margin-top:10px;" data-toggle="modal" data-target="#category-contact-modal"><strong> <img src="<?php echo base_url();?>assets/img/whatsapp.png" height="50" width="50" class="responsive" alt="<?php echo $category_title;?>"></strong></h6> 
                      </div>
                      <div class="col-3">
                        <a href="tel:<?php echo $category_contact;?>">
                        <h6 class="bg-default p-2 text-center" style="color:#fff;margin-top:10px;"><strong><img src="<?php echo base_url();?>assets/img/call.png" height="50" width="50" class="responsive" alt="<?php echo $category_title;?>"></strong></h6> 
                        </a>
                      </div>
                      <div class="col-3">
                        <a target="_blank" href="https://www.google.com/maps/?q=<?php echo $lat;?>,<?php echo $lang;?>"><h6 class="bg-default p-2 text-center" style="color:#fff;margin-top:10px;"><strong> <img src="<?php echo base_url();?>assets/img/location.png" height="50" width="50" class="responsive" alt="<?php echo $category_title;?>"></strong></h6> 
                        </a>
                      </div>
                      <div class="col-3">
                         <?php
                            if($category_noted == 1)
                            {
                              ?>
                              <h6 class="bg-default p-2 text-center" style="color:#fff;margin-top:10px;background-color: darkred;"><strong> <img src="<?php echo base_url();?>assets/img/noted.png" height="50" width="50" class="responsive" alt="<?php echo $category_title;?>"></strong></h6> 
                              <?php
                            }
                            else
                            {
                              ?>
                              <h6 class="bg-default p-2 text-center" style="color:#fff;margin-top:10px;" id="<?php echo $category_notes_name;?>_notes_<?php echo $category_view_id;?>" onclick="storeNotes('<?php echo $category_notes_name;?>','<?php echo $category_view_id;?>');"><strong> <img src="<?php echo base_url();?>assets/img/notes.png" height="50" width="50" class="responsive" alt="<?php echo $category_title;?>"></strong></h6>
                              <?php
                            }
                          ?>
                      </div>
                    </div>

                    <!--
                    <?php if(isset($category_gallery)){ ?>
                      <h3 class="text-center">Our Gallery</h3>
                      <div class="row">
                        <div class="slider-wrapper">
                          <div class="slider-container">
                            <?php $category_gallery_data = explode(',',$category_gallery);
                            if(isset($category_gallery_data)){
                              $i = 1;
                              foreach ($category_gallery_data as $profile_image) {
                                  if($profile_image != ''){
                              ?>
                                <img class="sliderImage responsive" src="<?php echo $category_gallery_path.'/'.$profile_image;?>">
                               <?php
                                  }
                               $i++;
                              }
                            }
                            ?>
                            </div>

                          <div class="slider-controls">
                            <span class="control prev">&larr;</span>
                            <span class="control next">&rarr;</span>
                          </div>
                        </div>
                      </div>
                    <?php } ?>
                    -->
                    
                    <div class="col-12">
                        <h6 class="bg-warning p-2 text-center" style="color:#fff;margin-top:10px;color:black;" data-toggle="modal" data-target="#category-contact-modal"><strong> <img src="<?php echo base_url();?>assets/img/views.png" height="50" width="50" class="responsive" alt="<?php echo $category_title;?>">&nbsp;&nbsp; <?php echo $profile_count;?> Views</strong></h6> 
                    </div>

                    <?php if($category_gallery){?>
                    <div>
                      <br>
                      <h3 class="text-center"><?php echo $category_title;?> Gallery</h3>
                      <div class="preview-pic tab-content">
                        <?php $category_gallery_data = explode(',',$category_gallery);
                          if(isset($category_gallery_data)){
                            $i = 1;
                            foreach ($category_gallery_data as $profile_image) {
                              if($profile_image != ''){
                            ?>
                            <div class="tab-pane <?php if($i==1){ echo 'active'; } ?>" id="pic-<?php echo $i;?>"><img src="<?php echo $category_gallery_path.'/'.$profile_image;?>" /></div>
                             <?php
                              }
                             $i++;
                            }
                          }
                          ?>
                      </div>
                      <ul class="preview-thumbnail nav nav-tabs">
                        <?php $category_gallery_data = explode(',',$category_gallery);
                          if(isset($category_gallery_data)){
                            $i = 1;
                            foreach ($category_gallery_data as $profile_image) {
                               if($profile_image != ''){
                            ?>
                            <li class="<?php if($i==1){ echo 'active'; } ?>"><a data-target="#pic-<?php echo $i;?>" data-toggle="tab"><img src="<?php echo $category_gallery_path.'/'.$profile_image;?>" /></a></li>
                        <?php
                              }
                              $i++;
                            }
                          }
                          ?>
                      </ul>
                    </div>
                    <?php } ?>
                    
                    <?php }else{ ?>
                    <div class="row">
                      <div class="col-md-4">
                        <h6 class="bg-success p-2 text-center" style="color:#fff;margin-top:10px;" data-toggle="modal" data-target="#category-contact-modal"><strong> <img src="<?php echo base_url();?>assets/img/whatsapp.png" height="50" width="50" class="responsive" alt="<?php echo $category_title;?>"> Share Via WhatsApp</strong></h6> 
                      </div>
                      <div class="col-md-4">
                         <?php
                            if($category_noted == 1)
                            {
                              ?>
                              <h6 class="bg-info p-2 text-center" style="color:#fff;margin-top:10px;color:#fff;background-color: darkred;" data-toggle="modal" data-target="#category-contact-modal"><strong> <img src="<?php echo base_url();?>assets/img/noted.png" height="50" width="50" class="responsive" alt="<?php echo $category_title;?>">&nbsp;&nbsp; Noted</strong></h6> 

                              <?php
                            }
                            else
                            {
                              ?>
                                <h6 class="bg-warning p-2 text-center" style="color:#fff;margin-top:10px;color:black;" id="<?php echo $category_notes_name;?>_notes_<?php echo $category_view_id;?>" onclick="storeNotes('<?php echo $category_notes_name;?>','<?php echo $category_view_id;?>');" ><strong> <img src="<?php echo base_url();?>assets/img/notes.png" height="50" width="50" class="responsive" alt="<?php echo $category_title;?>">&nbsp;&nbsp; Note</strong></h6> 


                              <?php
                            }
                          ?>
                      </div>
                    </div>
                <?php } ?>
                     
                 
            </div>
            <?php if($is_paid != 1){ ?>
             <div class="cities col-md-4 col-sm-12 text-center desktop_view">
              <br>
                <?php
                if($category != 'hospitals')
                {
                  if(count($hospitals) > 0){
                ?>
                <div class="col-md-12 col-sm-12 col-xs-12 ">
                  <div class="about-content-box wow fadeInUp" data-wow-delay="0.5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                      <img src="https://www.seemore.in/assets/img/seemore_images/hospitals.png" height="35" width="35" class="responsive" alt="Hospitals">
                      <h6 class="head_title"><a href="<?php echo base_url();?>hospital-list-in-<?php echo $category_city_alias;?>">Hospitals</a></h6>
                  </div>
                </div>
                <?php 
                  }
                }
                ?>
                <?php
                if($category != 'medicals')
                {
                  if(count($medicals) > 0){
                ?>
                <div class="col-md-12 col-sm-12 col-xs-12 ">
                  <div class="about-content-box wow fadeInUp" data-wow-delay="0.5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                      <img src="https://www.seemore.in/assets/img/seemore_images/medicals.png" height="35" width="35" class="responsive" alt="Medicals">
                      <h6 class="head_title"><a href="<?php echo base_url();?>medicals-list-in-<?php echo $category_city_alias;?>">Medicals</a></h6>
                  </div>
                </div>
                <?php 
                  }
                }
                ?>
                <?php
                if($category != 'lab_centers')
                {
                  if(count($lab_centres) > 0){
                ?>
                <div class="col-md-12 col-sm-12 col-xs-12 ">
                  <div class="about-content-box wow fadeInUp" data-wow-delay="0.5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                      <img src="https://www.seemore.in/assets/img/seemore_images/labs.png" height="35" width="35" class="responsive" alt="Labs">
                      <h6 class="head_title"><a href="<?php echo base_url();?>lab-centers-list-in-<?php echo $category_city_alias;?>">labs</a></h6>
                  </div>
                </div>
                <?php 
                  }
                }
                ?>
               
            </div>
            <?php } ?>

          </div>

        <br>
        
        </div>
      </div>
    </section>

     <div class="container"> 
      <?php if($category == 'hospitals'){
      ?>

        <section id="hospital_section">
          <div class="container">
           <table class="myTable" class="display" style="width:100%">
            <tbody>
               <?php if(count($city_hospitals) > 0){
               ?>
              <h3 class="bg-info text-center card-header" style="color:#fff;">Hospitals in <?php echo $category_city_name;?></h3>
               <?php
                $i= 0;
                foreach ($city_hospitals as $val1) {
                //  if($i < 5){ 
                ?>   
                       <tr>
                        <td>  
                          <div class="toggle">
                             <?php $building_supplier_alias = preg_replace('/[^\p{L}\p{N}\s]/u', '', trim($val1['hospital']));?>
                              <a href="<?php base_url();?><?php echo $val1['hospital_id'];?>-<?php echo $val1['alias'];?>-address-in-<?php echo $category_city_alias;?>">
                            <div class="toggle-title ">
                              <h3>
                              <span class="title-name"><?php echo $val1['hospital'];?></span>
                              </h3>
                            </div>
                            </a>
                          </div> 
                          
                      </td>
                    </tr>
                    <?php
                   //   }
                      $i++;
                    }
                  }
                  ?>
              </tbody>
          </table>
          <?php if(count($city_hospitals) > 9){
           ?>
            <a href="<?php echo base_url();?>hospital-list-in-<?php echo $category_city_alias;?>"><h4 class="bg-info text-center card-header" style="color:#fff;">Click Here For More <?php echo $sub_category;?> in <?php echo $category_city_name;?></h4></a>
            <br>
            <?php } ?>
        </div>
      </section>

      <?php
      }
      ?>
        
      <?php if($category == 'medicals'){
      ?>
      <section id="medical_section">
          <table class="myTable" class="display" style="width:100%">
            <tbody>
             
              <?php if(count($city_medicals) > 0){
              ?>
              <div class="row">
                 <div class="row ml-2 mr-2">
                     <h3>Other <?php echo $sub_category;?> in <?php echo $category_city_name;?></h3>
                      <p>We have the list of <?php echo $sub_category;?> each and every city wise.And also we have the information about the <?php echo $sub_category;?> and the Address, Phone No and etc. Thease are all the <?php echo $sub_category;?> in <?php echo $category_city_name;?></p>
                 </div>
              </div>
               <h3 class="bg-info text-center card-header" style="color:#fff;">medicals in <?php echo $category_city_name;?></h3>
              <?php
                  $i = 0;
                  foreach ($city_medicals as $val2) {
                  // if($i < 5){ 
                  ?>   
                         <tr>
                          <td>  
                            <div class="toggle">
                              <a href="<?php base_url();?><?php echo $val2['medical_id'];?>-<?php echo $val2['alias'];?>-contact-details-in-<?php echo $category_city_alias;?>">
                              <div class="toggle-title ">
                                <h3>
                                <span class="title-name"><?php echo $val2['medical_name'];?></span>
                                </h3>
                              </div>
                              </a>
                            </div> 
                            
                        </td>
                      </tr>
                      <?php
                     // }
                      $i++;
                      }
                    }
                    ?>
              </tbody>
          </table>
           <?php if(count($city_medicals) > 9){
           ?>
            <a href="<?php echo base_url();?>medicals-list-in-<?php echo $category_city_alias;?>"><h4 class="bg-info text-center card-header" style="color:#fff;">Click Here For More <?php echo $sub_category;?> in <?php echo $category_city_name;?></h4></a>
            <br>
            <?php } ?>
        </section>
        <?php } ?>

        <?php if($category == 'lab_centers'){
      ?>
        <section id="lab_centers_section">
          <table class="myTable" class="display" style="width:100%">
            <tbody>
               <?php 
                if(count($city_labs) > 0){
               ?>
                <div class="row">
                   <div class="row ml-2 mr-2">
                       <h3>Other <?php echo $sub_category;?> in <?php echo $category_city_name;?></h3>
                        <p>We have the list of <?php echo $sub_category;?> each and every city wise.And also we have the information about the <?php echo $sub_category;?> and the Address, Phone No and etc. Thease are all the <?php echo $sub_category;?> in <?php echo $category_city_name;?></p>
                   </div>
                </div>
               <h3 class="bg-info text-center card-header" style="color:#fff;">labs in <?php echo $category_city_name;?></h3>
               <?php
                  $i = 0;
                    foreach ($city_labs as $val3) {
                    //   if($i < 5){ 
                    ?>   
                           <tr>
                            <td>  
                              <div class="toggle">
                                  <?php $painter_alias = preg_replace('/[^\p{L}\p{N}\s]/u', '', trim($val3['lab_name']));?>
                                  <a href="<?php base_url();?><?php echo $val3['lab_id'];?>-<?php echo $val3['alias'];?>-lab-centers-in-<?php echo $category_city_alias;?>">
                                <div class="toggle-title ">
                                  <h3>
                                  <span class="title-name"><?php echo $val3['lab_name'];?></span>
                                  </h3>
                                </div>
                                </a>
                              </div> 
                              
                          </td>
                        </tr>
                        <?php
                      //  }
                        $i++;
                        }
                      }
                      ?>
              </tbody>
          </table>
          <?php if(count($city_labs) > 9){
           ?>
          <a href="<?php echo base_url();?>lab-centers-list-in-<?php echo $category_city_alias;?>"><h4 class="bg-info text-center card-header" style="color:#fff;">Click Here For More <?php echo $sub_category;?> in <?php echo $category_city_name;?></h4></a>
          <br>
          <?php } ?>
      </section>
      <?php } ?>


        <div id="tsum-tabs">
            <!-- <main> -->
              <!-- <?php if(count($city_hospitals) > 0){ ?>
              <input id="tab1" type="radio" name="tabs" checked>
              <label for="tab1">Build Material Suppliers</label>
              <?php } ?>
              <?php if(count($medicals) > 0){ ?>
              <input id="tab2" type="radio" name="tabs">
              <label for="tab2">Electricians</label>
               <?php } ?>
              <?php if(count($labs) > 0){ ?>
              <input id="tab3" type="radio" name="tabs">
              <label for="tab3">labs</label>
               <?php } ?>
              <?php if(count($plumbers) > 0){ ?>
              <input id="tab4" type="radio" name="tabs">
              <label for="tab4">Plumbers</label>
               <?php } ?> -->
                

              
                
              
                

            
            
            <!-- </main> -->
          </div>
      </div>


      <div id="myModals" class="modal fade" role="dialog">
        <div class="modal-dialog">

          <!-- Modal content-->
          <div class="modal-content">
            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal">&times;</button>
              <h4 class="modal-title">Modal Header</h4>
            </div>
            <div class="modal-body">
              <p>Some text in the modal.</p>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
          </div>

        </div>
      </div>
      

      <!------ MOBILE BOTTOM MENU  --->
    <!--  <nav class="mobile-nav">
        <a href="<?php echo base_url();?>building-material-suppliers-list-in-<?php echo $category_city_alias;?>" class="bloc-icon">
            <i class="fa fa-building fa-2x text-center"><p class="text-muted" style="font-size:xx-small;font-weight: bolder;">Building Material Suppliers</p></i>
        </a>
        <a href="<?php echo base_url();?>electricians-list-in-<?php echo $category_city_alias;?>" class="bloc-icon">
            <i class="fa fa-lightbulb-o fa-2x text-center"><p class="text-muted" style="font-size:xx-small;font-weight: bolder;">Electricians</p></i>
        </a>
        <a href="<?php echo base_url();?>labs-list-in-<?php echo $category_city_alias;?>" class="bloc-icon">
           <i class="fa fa-paint-brush fa-2x text-center"><p class="text-muted" style="font-size:xx-small;font-weight: bolder;">Painters</p></i>
        </a>
        <a href="<?php echo base_url();?>plumbers-list-in-<?php echo $category_city_alias;?>" class="bloc-icon">
           <i class="fa fa-bath fa-2x text-center"><p class="text-muted" style="font-size:xx-small;font-weight: bolder;">Plumbers</p></i>
        </a>
    </nav>
 -->
      <!------ MOBILE BOTTOM MENU  --->



  </body>
</html>
