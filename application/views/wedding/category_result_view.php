<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="Title" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta name="description" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding ,construction,healthcare information.">
    <meta name="keywords" content="Seemore, common search, local search, healthcare, hospitals, medicals, lab centers, wedding, beauty parlours, cabs , catering services,covering jwellery shops, marriage decorators, marriage halls,matiromony services,photography,construction,building material suppliers,electricians,painters,plumbers,political information, search services, local businesses, city yellow pages, indian search engine, online yellow pages" />
    <meta name="author" content="">
    <title><?php echo $category_title;?> - <?php echo $sub_category;?> in <?php echo $category_city_name;?> Seemore - Common Search Latest News, Healthcare, Wedding, Construction, Politics Information</title>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "LocalBusiness",
      "name": "<?php echo $category_title;?>",
      "url": "<?php echo $view_page_url;?>",
      "telephone": "<?php echo $category_contact;?>",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "<?php echo $category_address;?>",
        "addressLocality": "<?php echo $category_city_name;?>",
        "addressCountry": "IN"
      },
      "category": "<?php echo $sub_category;?>"
    }
    </script>
    <meta property="og:title" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta property="og:type" content="Website" />
    <meta property="og:url" content="https://www.seemore.in/" />
    <meta property="og:image" content="<?php echo base_url();?>assets/img/favicon.ico" />
    <meta property="og:description" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information." />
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
 
.service-padding
{
  background-color: #e9ecef;
}
.service-item-icon 
{
  margin-bottom: 0px !important;
}
.head_title a{
  color: white;
}


/*   <!------ MOBILE BOTTOM MENU  ---> */
    /*.mobile-nav {
  background: #F1F1F1;
  position: fixed;
  bottom: 0;
  height: 70px;
  width: 100%;
  display: flex;
  justify-content: space-around;
}

.bloc-icon {
  display: flex;
  justify-content: center;
  align-items: center;
}

.bloc-icon img {
  width: 40px;
}

@media screen and (min-width: 600px) {
  .mobile-nav {
  display: none;
  }
}
*/
/*   <!------ MOBILE BOTTOM MENU  ---> */

.nav-horizontal-scroll ul li {
  min-width: 25% !important;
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
    <div id="home-p" class="home-p bg-chathams text-center">
      <div class="container">
        <h1><?php echo $category_title;?> in <?php echo $category_city_name;?> - Seemore</h1>
      </div>
    </div>
      <nav class="nav-horizontal-scroll about-content-box mobile_view p-1">
        <ul>
          <?php if(count($beauty_parlours) > 0){?>
            <li data-page="one" <?php if($category == 'beauty_parlours'){ ?> class="nav-active " <?php } ?>>
              <span>
                <a href="<?php echo base_url();?>beauty-parlour-list-in-<?php echo $category_city_alias;?>" class="bloc-icon">
                    <img src="https://www.seemore.in/assets/img/seemore_images/beauty_parlor.png" height="35" width="35" class="responsive" alt="Beauty Parlour">
                    <p class="text-muted" style="font-size:xx-small;font-weight: bolder;">Beauty Parlour</p></i>
                </a>
              </span>
            </li>
          <?php } ?>
          <?php if(count($catering_services) > 0){?>
          <li data-page="one" <?php if($category == 'catering_services'){ ?> class="nav-active " <?php } ?>>
            <span>
              <a href="<?php echo base_url();?>catering-services-list-in-<?php echo $category_city_alias;?>" class="bloc-icon">
                  <img src="https://www.seemore.in/assets/img/seemore_images/catering_services.png" height="35" width="35" class="responsive" alt="Catering Services">
                  <p class="text-muted" style="font-size:xx-small;font-weight: bolder;">Catering Services</p></i>
              </a>
            </span>
          </li>
          <?php } ?>
          <?php if(count($covering_jewellery_shops) > 0){?>
          <li data-page="one" <?php if($category == 'covering_jewellery_shops'){ ?> class="nav-active " <?php } ?>>
            <span>
              <a href="<?php echo base_url();?>covering-jewellery-shops-list-in-<?php echo $category_city_alias;?>" class="bloc-icon">
                  <img src="https://www.seemore.in/assets/img/seemore_images/covering_jwellery.png" height="35" width="35" class="responsive" alt="Covering Jewellery Shops">
                  <p class="text-muted" style="font-size:xx-small;font-weight: bolder;">Covering Jewellery Shops</p></i>
              </a>
            </span>
          </li>
          <?php } ?>
          <?php if(count($marriage_decorators) > 0){?>
          <li data-page="one" <?php if($category == 'marriage_decorators'){ ?> class="nav-active " <?php } ?>>
            <span>
              <a href="<?php echo base_url();?>marriage-decorators-list-in-<?php echo $category_city_alias;?>" class="bloc-icon">
                  <img src="https://www.seemore.in/assets/img/seemore_images/marriage_decoration.png" height="35" width="35" class="responsive" alt="Marriage Decorators">
                  <p class="text-muted" style="font-size:xx-small;font-weight: bolder;">Marriage Decorators</p></i>
              </a>
            </span>
          </li>
          <?php } ?>
          <?php if(count($marriage_halls) > 0){?>
          <li data-page="one" <?php if($category == 'marriage_halls'){ ?> class="nav-active " <?php } ?>>
            <span>
              <a href="<?php echo base_url();?>marriage-halls-list-in-<?php echo $category_city_alias;?>" class="bloc-icon">
                  <img src="https://www.seemore.in/assets/img/seemore_images/marriage_halls.png" height="35" width="35" class="responsive" alt="Marriage Halls">
                  <p class="text-muted" style="font-size:xx-small;font-weight: bolder;">Marriage Halls</p></i>
              </a>
            </span>
          </li>
          <?php } ?>
          <?php if(count($matiromony_services) > 0){?>
          <li data-page="one" <?php if($category == 'matiromony_services'){ ?> class="nav-active " <?php } ?>>
            <span>
              <a href="<?php echo base_url();?>matiromony-services-list-in-<?php echo $category_city_alias;?>" class="bloc-icon">
                   <img src="https://www.seemore.in/assets/img/seemore_images/matrimony_services.png" height="35" width="35" class="responsive" alt="Matiromony Services">
                   <p class="text-muted" style="font-size:xx-small;font-weight: bolder;">Matiromony Services</p></i>
              </a>
            </span>
          </li>
          <?php } 
          ?>
          <?php if(count($photography) > 0){?>
          <li data-page="one" <?php if($category == 'photography'){ ?> class="nav-active " <?php } ?>>
            <span>
              <a href="<?php echo base_url();?>photography-list-in-<?php echo $category_city_alias;?>" class="bloc-icon">
                  <img src="https://www.seemore.in/assets/img/seemore_images/photography.png" height="35" width="35" class="responsive" alt="Photography">
                  <p class="text-muted" style="font-size:xx-small;font-weight: bolder;">Photography</p></i>
              </a>
            </span>
          </li>
          <?php } ?>
          <?php if(count($cabs) > 0){?>
          <li data-page="one" <?php if($category == 'cabs'){ ?> class="nav-active " <?php } ?>>
            <span>
              <a href="<?php echo base_url();?>cabs-list-in-<?php echo $category_city_alias;?>" class="bloc-icon">
                  <img src="https://www.seemore.in/assets/img/seemore_images/cab.png" height="35" width="35" class="responsive" alt="Cabs">
                  <p class="text-muted" style="font-size:xx-small;font-weight: bolder;">Cabs</p></i>
              </a>
            </span>
          </li>
          <?php } ?>
          <?php if(count($astrologers) > 0){?>
          <li data-page="one" <?php if($category == 'astrologers'){ ?> class="nav-active " <?php } ?>>
            <span>
              <a href="<?php echo base_url();?>astrologers-list-in-<?php echo $category_city_alias;?>" class="bloc-icon">
                  <img src="https://www.seemore.in/assets/img/seemore_images/astrologers.png" height="35" width="35" class="responsive" alt="Astrologers">
                  <p class="text-muted" style="font-size:xx-small;font-weight: bolder;">Astrologers</p></i>
              </a>
            </span>
          </li>
          <?php } ?>
          <?php if(count($furniture_dealers) > 0){?>
          <li data-page="one" <?php if($category == 'furniture_dealers'){ ?> class="nav-active " <?php } ?>>
            <span>
              <a href="<?php echo base_url();?>furniture-dealers-list-in-<?php echo $category_city_alias;?>" class="bloc-icon">
                  <img src="https://www.seemore.in/assets/img/seemore_images/furniture_dealers.png" height="35" width="35" class="responsive" alt="Furniture Dealers">
                  <p class="text-muted" style="font-size:xx-small;font-weight: bolder;">Furniture Dealers</p></i>
              </a>
            </span>
          </li>
          <?php } ?>
          <?php if(count($readymade_shops) > 0){?>
          <li data-page="one" <?php if($category == 'readymade_shops'){ ?> class="nav-active " <?php } ?>>
            <span>
              <a href="<?php echo base_url();?>readymade-shops-list-in-<?php echo $category_city_alias;?>" class="bloc-icon">
                  <img src="https://www.seemore.in/assets/img/seemore_images/readymade_shops.png" height="35" width="35" class="responsive" alt="Readymade Shops">
                  <p class="text-muted" style="font-size:xx-small;font-weight: bolder;">Readymade Shops</p></i>
              </a>
            </span>
          </li>
          <?php } ?>
        </ul>
      </nav>
    <?php }else{ ?> 
      <h4 class="text-center"><?php echo $category_title;?> in <?php echo $category_city_name;?></h4>
    <?php  } ?>
    <section <?php if($is_paid != 1){ ?> id="comp-offer" <?php } ?> class="team-p2">
      <div class="container">
        <?php $this->load->view('home/breadcrumb');?>

        <div class="row">
           
           
            <div class="cities col-md-<?php if($is_paid == 1){ ?>12 <?php }else{ ?>8 <?php } ?> col-sm-12 " style="display:block;">
                <div class="team-p2-cont text-center <?php if($is_paid == 1){ ?> paid_view <?php } ?>">
                    <div class="result-item-icon"> 
                      <img src="<?php echo $profile_image;?>" height="60" width="60" class="responsive" alt="HEALTHCARE">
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

                <?php if($category_gallery){?>
                <!-- <div>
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
                </div> -->
                <?php } ?>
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
                if($category != 'beauty_parlours')
                {
                  if(count($beauty_parlours) > 0){
                ?>
                <div class="col-md-12 col-sm-12 col-xs-12 ">
                  <div class="about-content-box wow fadeInUp" data-wow-delay="0.5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                      <img src="https://www.seemore.in/assets/img/seemore_images/beauty_parlor.png" height="35" width="35" class="responsive" alt="Beauty Parlour">
                      <h6 class="head_title"><a href="<?php echo base_url();?>beauty-parlour-list-in-<?php echo $category_city_alias;?>">Beauty Parlours</a></h6>
                  </div>
                </div>
                <?php 
                  }
                }
                ?>
                <?php
                if($category != 'catering_services')
                {
                  if(count($catering_services) > 0){
                ?>
                <div class="col-md-12 col-sm-12 col-xs-12 ">
                  <div class="about-content-box wow fadeInUp" data-wow-delay="0.5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                      <img src="https://www.seemore.in/assets/img/seemore_images/catering_services.png" height="35" width="35" class="responsive" alt="Catering Services">
                      <h6 class="head_title"><a href="<?php echo base_url();?>catering-services-list-in-<?php echo $category_city_alias;?>">Catering Services</a></h6>
                  </div>
                </div>
                <?php 
                  }
                }
                ?>
                <?php
                if($category != 'covering_jewellery_shops')
                {
                  if(count($covering_jewellery_shops) > 0){
                ?>
                <div class="col-md-12 col-sm-12 col-xs-12 ">
                  <div class="about-content-box wow fadeInUp" data-wow-delay="0.5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                      <img src="https://www.seemore.in/assets/img/seemore_images/covering_jwellery.png" height="35" width="35" class="responsive" alt="Covering Jewellery Shops">
                      <h6 class="head_title"><a href="<?php echo base_url();?>covering-jewellery-shops-list-in-<?php echo $category_city_alias;?>">Covering Jewellery Shops</a></h6>
                  </div>
                </div>
                <?php 
                  }
                }
                ?>
                 <?php
                if($category != 'marriage_halls')
                {
                  if(count($marriage_halls) > 0){
                ?>
                <div class="col-md-12 col-sm-12 col-xs-12 ">
                  <div class="about-content-box wow fadeInUp" data-wow-delay="0.5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                      <img src="https://www.seemore.in/assets/img/seemore_images/marriage_halls.png" height="35" width="35" class="responsive" alt="Marriage Halls">
                      <h6 class="head_title"><a href="<?php echo base_url();?>marriage-halls-list-in-<?php echo $category_city_alias;?>">Marriage Halls</a></h6>
                  </div>
                </div>
                <?php 
                  }
                }
                ?>
                 <?php
                if($category != 'marriage_decorators')
                {
                  if(count($marriage_decorators) > 0){
                ?>
                <div class="col-md-12 col-sm-12 col-xs-12 ">
                  <div class="about-content-box wow fadeInUp" data-wow-delay="0.5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                      <img src="https://www.seemore.in/assets/img/seemore_images/marriage_decoration.png" height="35" width="35" class="responsive" alt="Marriage  Decorators">
                      <h6 class="head_title"><a href="<?php echo base_url();?>marriage-decorators-list-in-<?php echo $category_city_alias;?>">Marriage  Decorators</a></h6>
                  </div>
                </div>
                <?php 
                  }
                }
                ?>
                 <?php
                if($category != 'matiromony_services')
                {
                  if(count($matiromony_services) > 0){
                ?>
                <div class="col-md-12 col-sm-12 col-xs-12 ">
                  <div class="about-content-box wow fadeInUp" data-wow-delay="0.5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                      <img src="https://www.seemore.in/assets/img/seemore_images/matrimony_services.png" height="35" width="35" class="responsive" alt="Matiromony Services">
                      <h6 class="head_title"><a href="<?php echo base_url();?>matiromony-services-list-in-<?php echo $category_city_alias;?>">Matiromony Services</a></h6>
                  </div>
                </div>
                <?php 
                  }
                }
                ?>
                 <?php
                if($category != 'photography')
                {
                  if(count($photography) > 0){
                ?>
                <div class="col-md-12 col-sm-12 col-xs-12 ">
                  <div class="about-content-box wow fadeInUp" data-wow-delay="0.5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                      <img src="https://www.seemore.in/assets/img/seemore_images/photography.png" height="35" width="35" class="responsive" alt="Photography">
                      <h6 class="head_title"><a href="<?php echo base_url();?>photography-list-in-<?php echo $category_city_alias;?>">Photography</a></h6>
                  </div>
                </div>
                <?php 
                  }
                }
                ?>
                <?php
                if($category != 'cabs')
                {
                  if(count($cabs) > 0){
                ?>
                <div class="col-md-12 col-sm-12 col-xs-12 ">
                  <div class="about-content-box wow fadeInUp" data-wow-delay="0.5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                      <img src="https://www.seemore.in/assets/img/seemore_images/cab.png" height="35" width="35" class="responsive" alt="Cabs">
                      <h6 class="head_title"><a href="<?php echo base_url();?>cabs-list-in-<?php echo $category_city_alias;?>">Cabs</a></h6>
                  </div>
                </div>
                <?php 
                  }
                }
                ?>
                <?php
                if($category != 'astrologers')
                {
                  if(count($astrologers) > 0){
                ?>
                <div class="col-md-12 col-sm-12 col-xs-12 bg-chathams">
                  <div class="about-content-box wow fadeInUp" data-wow-delay="0.5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                      <img src="https://www.seemore.in/assets/img/seemore_images/astrologers.png" height="35" width="35" class="responsive" alt="Astrologers">
                      <h6 class="head_title"><a href="<?php echo base_url();?>astrologers-list-in-<?php echo $category_city_alias;?>">Astrologers</a></h6>
                  </div>
                </div>
                <?php 
                  }
                }
                ?>
                <?php
                if($category != 'furniture_dealers')
                {
                  if(count($furniture_dealers) > 0){
                ?>
                <div class="col-md-12 col-sm-12 col-xs-12 bg-chathams">
                  <div class="about-content-box wow fadeInUp" data-wow-delay="0.5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                      <img src="https://www.seemore.in/assets/img/seemore_images/furniture_dealers.png" height="35" width="35" class="responsive" alt="Furniture Dealers">
                      <h6 class="head_title"><a href="<?php echo base_url();?>furniture-dealers-list-in-<?php echo $category_city_alias;?>">Furniture Dealers</a></h6>
                  </div>
                </div>
                <?php 
                  }
                }
                ?>
                <?php
                if($category != 'readymade_shops')
                {
                  if(count($readymade_shops) > 0){
                ?>
                <div class="col-md-12 col-sm-12 col-xs-12 bg-chathams">
                  <div class="about-content-box wow fadeInUp" data-wow-delay="0.5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                      <img src="https://www.seemore.in/assets/img/seemore_images/readymade_shops.png" height="35" width="35" class="responsive" alt="Readymade Shops">
                      <h6 class="head_title"><a href="<?php echo base_url();?>readymade-shops-list-in-<?php echo $category_city_alias;?>">Readymade Shops</a></h6>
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
      <?php if($category == 'beauty_parlours'){
      ?>

        <section id="beauty_parlours_section">
          <div class="container">
           <table class="myTable" class="display" style="width:100%">
            <tbody>
               <?php if(count($city_beauty_parlours) > 0){
               ?>
              <h3 class="bg-info text-center card-header" style="color:#fff;">Beauty Parlours in <?php echo $category_city_name;?></h3>
               <?php
                $i= 0;
                foreach ($city_beauty_parlours as $val1) {
                 // if($i < 5){ 
                ?>   
                       <tr>
                        <td>  
                          <div class="toggle">
                             <?php $building_supplier_alias = preg_replace('/[^\p{L}\p{N}\s]/u', '', trim($val1['build_material_supplier']));?>
                              <a href="<?php base_url();?><?php echo $val1['bp_id'];?>-<?php echo $val1['alias'];?>-beauty-parlour-in-<?php echo $val1['city_alias'];?>">
                            <div class="toggle-title ">
                              <h3>
                              <span class="title-name"><?php echo $val1['parlor_name'];?></span>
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
          <?php if(count($city_beauty_parlours) > 9){
           ?>
            <a href="<?php echo base_url();?>beauty-parlour-list-in-<?php echo $category_city_alias;?>"><h4 class="bg-info text-center card-header" style="color:#fff;">Click Here For More <?php echo $sub_category;?> in <?php echo $category_city_name;?></h4></a>
            <br>
            <?php } ?>
        </div>
      </section>

      <?php
      }
      ?>
        
      <?php if($category == 'catering_services'){
      ?>
      <section id="catering_services_section">
          <table class="myTable" class="display" style="width:100%">
            <tbody>
             
              <?php if(count($city_catering_services) > 0){
              ?>
              <div class="row">
                 <div class="row ml-2 mr-2">
                     <h3>Other <?php echo $sub_category;?> in <?php echo $category_city_name;?></h3>
                      <p>We have the list of <?php echo $sub_category;?> each and every city wise.And also we have the information about the <?php echo $sub_category;?> and the Address, Phone No and etc. Thease are all the <?php echo $sub_category;?> in <?php echo $category_city_name;?></p>
                 </div>
              </div>
               <h3 class="bg-info text-center card-header" style="color:#fff;">Catering services in <?php echo $category_city_name;?></h3>
              <?php
                  $i = 0;
                  foreach ($city_catering_services as $val2) {
                   //if($i < 5){ 
                  ?>   
                         <tr>
                          <td>  
                            <div class="toggle">
                               <?php $electrician_alias = preg_replace('/[^\p{L}\p{N}\s]/u', '', trim($val2['caterer_name']));?>
                              <a href="<?php base_url();?><?php echo $val2['cs_id'];?>-<?php echo $val2['alias'] ;?>-catering-services-in-<?php echo $val2['city_alias'];?>">
                              <div class="toggle-title ">
                                <h3>
                                <span class="title-name"><?php echo $val2['caterer_name'];?></span>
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
           <?php if(count($city_catering_services) > 9){
           ?>
            <a href="<?php echo base_url();?>catering-services-list-in-<?php echo $category_city_alias;?>"><h4 class="bg-info text-center card-header" style="color:#fff;">Click Here For More <?php echo $sub_category;?> in <?php echo $category_city_name;?></h4></a>
            <br>
            <?php } ?>
        </section>
        <?php } ?>

        <?php if($category == 'covering_jewellery_shops'){
      ?>
        <section id="covering_jewellery_shops_section">
          <table class="myTable" class="display" style="width:100%">
            <tbody>
               <?php 
                if(count($city_covering_jewellery_shops) > 0){
               ?>
                <div class="row">
                   <div class="row ml-2 mr-2">
                       <h3>Other <?php echo $sub_category;?> in <?php echo $category_city_name;?></h3>
                        <p>We have the list of <?php echo $sub_category;?> each and every city wise.And also we have the information about the <?php echo $sub_category;?> and the Address, Phone No and etc. Thease are all the <?php echo $sub_category;?> in <?php echo $category_city_name;?></p>
                   </div>
                </div>
               <h3 class="bg-info text-center card-header" style="color:#fff;"><?php echo $sub_category;?> in <?php echo $category_city_name;?></h3>
               <?php
                  $i = 0;
                    foreach ($city_covering_jewellery_shops as $val3) {
                      // if($i < 5){ 
                    ?>   
                           <tr>
                            <td>  
                              <div class="toggle">
                                  <a href="<?php base_url();?><?php echo $val3['cjs_id'];?>-<?php echo $val3['alias'];?>-covering-jewellery-shops-in-<?php echo $val3['city_alias'];?>">
                                <div class="toggle-title ">
                                  <h3>
                                  <span class="title-name"><?php echo $val3['shop_name'];?></span>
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
          <?php if(count($city_covering_jewellery_shops) > 9){
           ?>
          <a href="<?php echo base_url();?>covering-jewellery-shops-list-in-<?php echo $category_city_alias;?>"><h4 class="bg-info text-center card-header" style="color:#fff;">Click Here For More <?php echo $sub_category;?> in <?php echo $category_city_name;?></h4></a>
          <br>
          <?php } ?>
      </section>
      <?php } ?>

      <?php if($category == 'marriage_decorators'){
      ?>
      <section id="marriage_decorators_section">
          <table class="myTable" class="display" style="width:100%">
               <?php if(count($city_marriage_decorators) > 0){
               ?>
                <div class="row">
                   <div class="row ml-2 mr-2">
                       <h3>Other <?php echo $sub_category;?> in <?php echo $category_city_name;?></h3>
                        <p>We have the list of <?php echo $sub_category;?> each and every city wise.And also we have the information about the <?php echo $sub_category;?> and the Address, Phone No and etc. Thease are all the <?php echo $sub_category;?> in <?php echo $category_city_name;?></p>
                   </div>
                </div>
              <h3 class="bg-info text-center card-header" style="color:#fff;"><?php echo $sub_category;?> in <?php echo $category_city_name;?></h3>
               <?php
                    $i = 0;
                    foreach ($city_marriage_decorators as $val4) {
                      //if($i < 5){ 
                      ?>   
                             <tr>
                              <td>  
                                <div class="toggle">
                                    <a href="<?php base_url();?><?php echo $val4['md_id'];?>-<?php echo $val4['alias'];?>-marriage-decorators-in-<?php echo $val4['city_alias'];?>">
                                  <div class="toggle-title ">
                                    <h3>
                                    <span class="title-name"><?php echo $val4['decorator_name'];?></span>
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
          <?php if(count($city_marriage_decorators) > 9){
           ?>
          <a href="<?php echo base_url();?>marriage-decorators-list-in-<?php echo $category_city_alias;?>"><h4 class="bg-info text-center card-header" style="color:#fff;">Click Here For More <?php echo $sub_category;?> in <?php echo $category_city_name;?></h4></a>
          <br>
          <?php } ?>
      </section>
      <?php } ?>


       <?php if($category == 'marriage_halls'){
      ?>
      <section id="marriage_halls_section">
          <table class="myTable" class="display" style="width:100%">
               <?php if(count($city_marriage_halls) > 0){
               ?>
                <div class="row">
                   <div class="row ml-2 mr-2">
                       <h3>Other <?php echo $sub_category;?> in <?php echo $category_city_name;?></h3>
                        <p>We have the list of <?php echo $sub_category;?> each and every city wise.And also we have the information about the <?php echo $sub_category;?> and the Address, Phone No and etc. Thease are all the <?php echo $sub_category;?> in <?php echo $category_city_name;?></p>
                   </div>
                </div>
              <h3 class="bg-info text-center card-header" style="color:#fff;"><?php echo $sub_category;?> in <?php echo $category_city_name;?></h3>
               <?php
                    $i = 0;
                    foreach ($city_marriage_halls as $val5) {
                      if($i < 5){ 
                      ?>   
                             <tr>
                              <td>  
                                <div class="toggle">
                                    <a href="<?php base_url();?><?php echo $val5['mh_id'];?>-<?php echo $val5['alias'];?>-marriage-halls-in-<?php echo $val5['city_alias'];?>">
                                  <div class="toggle-title ">
                                    <h3>
                                    <span class="title-name"><?php echo $val5['marriage_hall'];?></span>
                                    </h3>
                                  </div>
                                  </a>
                                </div> 
                                
                            </td>
                          </tr>
                          <?php
                            }
                          $i++;
                        }
                      }
                      ?>
              </tbody>
          </table>
          <?php if(count($city_marriage_halls) > 9){
           ?>
          <a href="<?php echo base_url();?>marriage-halls-list-in-<?php echo $category_city_alias;?>"><h4 class="bg-info text-center card-header" style="color:#fff;">Click Here For More <?php echo $sub_category;?> in <?php echo $category_city_name;?></h4></a>
          <br>
          <?php } ?>
      </section>
      <?php } ?>


       <?php if($category == 'matiromony_services'){
      ?>
      <section id="matiromony_services_section">
          <table class="myTable" class="display" style="width:100%">
               <?php if(count($city_matiromony_services) > 0){
               ?>
                <div class="row">
                   <div class="row ml-2 mr-2">
                       <h3>Other <?php echo $sub_category;?> in <?php echo $category_city_name;?></h3>
                        <p>We have the list of <?php echo $sub_category;?> each and every city wise.And also we have the information about the <?php echo $sub_category;?> and the Address, Phone No and etc. Thease are all the <?php echo $sub_category;?> in <?php echo $category_city_name;?></p>
                   </div>
                </div>
              <h3 class="bg-info text-center card-header" style="color:#fff;"><?php echo $sub_category;?> in <?php echo $category_city_name;?></h3>
               <?php
                    $i = 0;
                    foreach ($city_matiromony_services as $val5) {
                     // if($i < 5){ 
                      ?>   
                             <tr>
                              <td>  
                                <div class="toggle">
                                    <a href="<?php base_url();?><?php echo $val5['mat_id'];?>-<?php echo $val5['alias'];?>-matiromony-services-in-<?php echo $val5['city_alias'];?>">
                                  <div class="toggle-title ">
                                    <h3>
                                    <span class="title-name"><?php echo $val5['matrimonial_name'];?></span>
                                    </h3>
                                  </div>
                                  </a>
                                </div> 
                                
                            </td>
                          </tr>
                          <?php
                        //    }
                          $i++;
                        }
                      }
                      ?>
              </tbody>
          </table>
          <?php if(count($city_matiromony_services) > 9){
           ?>
          <a href="<?php echo base_url();?>matiromony-services-list-in-<?php echo $category_city_alias;?>"><h4 class="bg-info text-center card-header" style="color:#fff;">Click Here For More <?php echo $sub_category;?> in <?php echo $category_city_name;?></h4></a>
          <br>
          <?php } ?>
      </section>
      <?php } ?>


       <?php if($category == 'photography'){
      ?>
      <section id="photography_section">
          <table class="myTable" class="display" style="width:100%">
               <?php if(count($city_photography) > 0){
               ?>
                <div class="row">
                   <div class="row ml-2 mr-2">
                       <h3>Other <?php echo $sub_category;?> in <?php echo $category_city_name;?></h3>
                        <p>We have the list of <?php echo $sub_category;?> each and every city wise.And also we have the information about the <?php echo $sub_category;?> and the Address, Phone No and etc. Thease are all the <?php echo $sub_category;?> in <?php echo $category_city_name;?></p>
                   </div>
                </div>
              <h3 class="bg-info text-center card-header" style="color:#fff;"><?php echo $sub_category;?> in <?php echo $category_city_name;?></h3>
               <?php
                    $i = 0;
                    foreach ($city_photography as $val6) {
                    //  if($i < 5){ 
                      ?>   
                             <tr>
                              <td>  
                                <div class="toggle">
                                    <a href="<?php base_url();?><?php echo $val6['photograph_id'];?>-<?php echo $val6['alias'];?>-photography-in-<?php echo $val6['city_alias'];?>">
                                  <div class="toggle-title ">
                                    <h3>
                                    <span class="title-name"><?php echo $val6['photographer_name'];?></span>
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
          <?php if(count($city_photography) > 9){
           ?>
          <a href="<?php echo base_url();?>photography-list-in-<?php echo $category_city_alias;?>"><h4 class="bg-info text-center card-header" style="color:#fff;">Click Here For More <?php echo $sub_category;?> in <?php echo $category_city_name;?></h4></a>
          <br>
          <?php } ?>
      </section>
      <?php } ?>


       <?php if($category == 'cabs'){
      ?>
      <section id="cabs_section">
          <table class="myTable" class="display" style="width:100%">
               <?php if(count($city_cabs) > 0){
               ?>
                <div class="row">
                   <div class="row ml-2 mr-2">
                       <h3>Other <?php echo $sub_category;?> in <?php echo $category_city_name;?></h3>
                        <p>We have the list of <?php echo $sub_category;?> each and every city wise.And also we have the information about the <?php echo $sub_category;?> and the Address, Phone No and etc. Thease are all the <?php echo $sub_category;?> in <?php echo $category_city_name;?></p>
                   </div>
                </div>
              <h3 class="bg-info text-center card-header" style="color:#fff;"><?php echo $sub_category;?> in <?php echo $category_city_name;?></h3>
               <?php
                    $i = 0;
                    foreach ($city_cabs as $val7) {
                      //if($i < 5){ 
                      ?>   
                             <tr>
                              <td>  
                                <div class="toggle">
                                    <a href="<?php base_url();?><?php echo $val7['cab_id'];?>-<?php echo $val7['alias'];?>-cabs-in-<?php echo $val7['cab_city_alias'];?>">
                                  <div class="toggle-title ">
                                    <h3>
                                    <span class="title-name"><?php echo $val7['cab_name'];?></span>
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
          <?php if(count($city_cabs) > 9){
           ?>
          <a href="<?php echo base_url();?>cabs-list-in-<?php echo $category_city_alias;?>"><h4 class="bg-info text-center card-header" style="color:#fff;">Click Here For More <?php echo $sub_category;?> in <?php echo $category_city_name;?></h4></a>
          <br>
          <?php } ?>
      </section>
      <?php } ?>

     <?php if($category == 'astrologers'){
      ?>
      <section id="astrologers_section">
          <table class="myTable" class="display" style="width:100%">
               <?php if(count($city_astrologers) > 0){
               ?>
                <div class="row">
                   <div class="row ml-2 mr-2">
                       <h3>Other <?php echo $sub_category;?> in <?php echo $category_city_name;?></h3>
                        <p>We have the list of <?php echo $sub_category;?> each and every city wise.And also we have the information about the <?php echo $sub_category;?> and the Address, Phone No and etc. Thease are all the <?php echo $sub_category;?> in <?php echo $category_city_name;?></p>
                   </div>
                </div>
              <h3 class="bg-info text-center card-header" style="color:#fff;"><?php echo $sub_category;?> in <?php echo $category_city_name;?></h3>
               <?php
                    $i = 0;
                    foreach ($city_astrologers as $val8) {
                      //if($i < 5){ 
                      ?>   
                             <tr>
                              <td>  
                                <div class="toggle">
                                    <a href="<?php base_url();?><?php echo $val8['ast_id'];?>-<?php echo $val8['alias'];?>-astrologers-in-<?php echo $val8['city_alias'];?>">
                                  <div class="toggle-title ">
                                    <h3>
                                    <span class="title-name"><?php echo $val8['astrologer_name'];?></span>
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
          <?php if(count($city_astrologers) > 9){
           ?>
          <a href="<?php echo base_url();?>astrologers-list-in-<?php echo $category_city_alias;?>"><h4 class="bg-info text-center card-header" style="color:#fff;">Click Here For More <?php echo $sub_category;?> in <?php echo $category_city_name;?></h4></a>
          <br>
          <?php } ?>
      </section>
      <?php } ?>

      <?php if($category == 'furniture_dealers'){
      ?>
      <section id="furniture_dealers_section">
          <table class="myTable" class="display" style="width:100%">
               <?php if(count($city_furniture_dealers) > 0){
               ?>
                <div class="row">
                   <div class="row ml-2 mr-2">
                       <h3>Other <?php echo $sub_category;?> in <?php echo $category_city_name;?></h3>
                        <p>We have the list of <?php echo $sub_category;?> each and every city wise.And also we have the information about the <?php echo $sub_category;?> and the Address, Phone No and etc. Thease are all the <?php echo $sub_category;?> in <?php echo $category_city_name;?></p>
                   </div>
                </div>
              <h3 class="bg-info text-center card-header" style="color:#fff;"><?php echo $sub_category;?> in <?php echo $category_city_name;?></h3>
               <?php
                    $i = 0;
                    foreach ($city_furniture_dealers as $val9) {
                      //if($i < 5){ 
                      ?>   
                             <tr>
                              <td>  
                                <div class="toggle">
                                    <a href="<?php base_url();?><?php echo $val9['fd_id'];?>-<?php echo $val9['alias'];?>-furniture-dealers-in-<?php echo $val9['city_alias'];?>">
                                  <div class="toggle-title ">
                                    <h3>
                                    <span class="title-name"><?php echo $val9['dealer_name'];?></span>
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
          <?php if(count($city_furniture_dealers) > 9){
           ?>
          <a href="<?php echo base_url();?>furniture-dealers-list-in-<?php echo $category_city_alias;?>"><h4 class="bg-info text-center card-header" style="color:#fff;">Click Here For More <?php echo $sub_category;?> in <?php echo $category_city_name;?></h4></a>
          <br>
          <?php } ?>
      </section>
      <?php } ?>

      <?php if($category == 'readymade_shops'){
      ?>
      <section id="readymade_shops_section">
          <table class="myTable" class="display" style="width:100%">
               <?php if(count($city_readymade_shops) > 0){
               ?>
                <div class="row">
                   <div class="row ml-2 mr-2">
                       <h3>Other <?php echo $sub_category;?> in <?php echo $category_city_name;?></h3>
                        <p>We have the list of <?php echo $sub_category;?> each and every city wise.And also we have the information about the <?php echo $sub_category;?> and the Address, Phone No and etc. Thease are all the <?php echo $sub_category;?> in <?php echo $category_city_name;?></p>
                   </div>
                </div>
              <h3 class="bg-info text-center card-header" style="color:#fff;"><?php echo $sub_category;?> in <?php echo $category_city_name;?></h3>
               <?php
                    $i = 0;
                    foreach ($city_readymade_shops as $val9) {
                      //if($i < 5){ 
                      ?>   
                             <tr>
                              <td>  
                                <div class="toggle">
                                    <a href="<?php base_url();?><?php echo $val9['rs_id'];?>-<?php echo $val9['alias'];?>-readymade-shops-in-<?php echo $val9['city_alias'];?>">
                                  <div class="toggle-title ">
                                    <h3>
                                    <span class="title-name"><?php echo $val9['shop_name'];?></span>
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
          <?php if(count($city_readymade_shops) > 9){
           ?>
          <a href="<?php echo base_url();?>readymade-shops-list-in-<?php echo $category_city_alias;?>"><h4 class="bg-info text-center card-header" style="color:#fff;">Click Here For More <?php echo $sub_category;?> in <?php echo $category_city_name;?></h4></a>
          <br>
          <?php } ?>
      </section>
      <?php } ?>
       
      </div>

  </body>
</html>
