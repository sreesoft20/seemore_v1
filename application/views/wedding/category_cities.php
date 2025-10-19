<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="Title" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta name="description" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding ,construction ,healthcare information.">
    <meta name="keywords" content="Seemore, common search, local search, healthcare, hospitals, medicals, lab centers, wedding, beauty parlours, cabs , catering services,covering jwellery shops, marriage decorators, marriage halls,matiromony services,photography,construction,building material suppliers,electricians,painters,plumbers,political information, search services, local businesses, city yellow pages, indian search engine, online yellow pages" />
    <meta name="author" content="">
    <title><?php echo $sub_category;?> in Tamil Nadu - Seemore - Common Search Latest News, Healthcare, Wedding, Construction, Politics Information</title>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "LocalBusiness",
      "serviceType": "<?php echo $sub_category;?> List in Tamilnadu",
      "provider": {
        "@type": "Website",
        "name": "Wedding Related Profile Conatct Information - seemore.in",
        "url": "<?php echo $sub_category_url;?>"
      },
     "description": "<?php echo $sub_category;?> List in Tamilnadu - Find list of the best <?php echo $sub_category;?> in tamilnadu along with their contact details for your reference.",
     "areaServed": {
        "@type": "Category",
        "name": "<?php echo $sub_category;?>"
      }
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
    <link rel="canonical" href="<?php echo $sub_category_url;?>" />
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-86333015-3"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    
      gtag('config', 'UA-86333015-3');
    </script>
  </head>
  <?php $this->load->view('header');?>
  <body id="page-top">
    <div id="home-p" class="home-p construction_banner text-center">
      <div class="container">
        <h1>We offer a huge list of <?php echo $sub_category;?> in Tamil Nadu</h1>
      </div><!--/end container-->
    </div> 
    <div class="overlay-career-p3"></div>
     <section id="career-p3">
       <div class="container-fluide">
        <?php $this->load->view('home/breadcrumb');?>
         <div class="row career-p3-title">
          <div class="col-md-12">
           <h3 class="text-center"><?php echo $sub_category;?> List in Tamilnadu</h3>
          </div> 
         </div>
          <div class="row col-md-12" align="center">
            <div class="col-md-4 text-center"></div>
            <div class="form-group col-md-4">
              <input type="text" class="text-center cities_search form-control" id="citySearch" placeholder="Search.." onkeyUp="return citySearch(event)">
            </div>  
          </div>
         <div class="row" align="center">
          <div  class="col-md-4 text-center"></div>
           <!-- <div class="col-md-4 text-center">
              <input type="text" class="text-center cities_search form-control" id="citySearch" placeholder="Search.." onkeyUp="return citySearch(event)" >
            </div> -->
          </div>
         <div class="row">

          <?php 
          if($category == 'beauty_parlours')
          {
            if(isset($beauty_parlours_cities)){
              $i = 0;
              foreach ($beauty_parlours_cities as $val) {
              ?>
              <div class="cities col-md-4 col-sm-6 service-padding" id="cities_<?php echo $i;?>" style="display:block;" onclick="currentLocation(<?php echo "'".$val['city_alias']."'";?>,'beauty-parlour')">
                  <div class="service-item">
                      <div class="service-item-desc">
                          <h4>
                             <a href="<?php base_url();?>beauty-parlour-list-in-<?php echo $val['city_alias'];?>"><?php echo $val['city_name'];?>
                            </a>
                          </h4>
                      </div>
                  </div>
              </div>
              <?php
              $i++;
              }
            }
          }
          else if($category == 'catering_services')
          {
            if(isset($catering_services_cities)){
              $i = 0;
              foreach ($catering_services_cities as $val) {
              ?>
              <div class="cities col-md-3 col-sm-6" id="cities_<?php echo $i;?>" style="display:block;" onclick="currentLocation(<?php echo "'".$val['city_alias']."'";?>,'catering-services')">
                <div class="service-item">
                    <div class="service-item-desc">
                        <h4>
                            <a href="<?php base_url();?>catering-services-list-in-<?php echo $val['city_alias'];?>"><?php echo $val['city_name'];?>
                            </a>
                        </h4>
                    </div>
                </div>
               </div>
              <?php
              $i++;
              }
            }
          }
          else if($category == 'covering_jewellery_shops')
          {
            if(isset($covering_jewellery_shops_cities)){
              $i = 0;
              foreach ($covering_jewellery_shops_cities as $val) {
              ?>
              <div class="cities col-md-3 col-sm-6" id="cities_<?php echo $i;?>" style="display:block;" onclick="currentLocation(<?php echo "'".$val['city_alias']."'";?>,'covering-jewellery-shops')">
                <div class="service-item">
                    <div class="service-item-desc">
                        <h4>
                            <a href="<?php base_url();?>covering-jewellery-shops-list-in-<?php echo $val['city_alias'];?>"><?php echo $val['city_name'];?>
                            </a>
                        </h4>
                    </div>
                </div>
              </div>
              <!-- <div class="col-md-3 col-sm-6" id="cities_<?php echo $i;?>" style="display:block;">
                  <a href="<?php base_url();?>covering_jewellery_shops-list-in-<?php echo $val['city_alias'];?>" class="cities" >
                    <div class="career-p3-cont text-center">
                       <h4><?php echo $val['city_name'];?></h4>
                    </div>
                  </a>
               </div> -->
              <?php
              $i++;
              }
            }
          }
          else if($category == 'marriage_decorators')
          {
            if(isset($marriage_decorators_cities)){
              $i = 0;
              foreach ($marriage_decorators_cities as $val) {
              ?>
              <div class="cities col-md-3 col-sm-6" id="cities_<?php echo $i;?>" style="display:block;" onclick="currentLocation(<?php echo "'".$val['city_alias']."'";?>,'marriage-decorators')">
                <div class="service-item">
                    <div class="service-item-desc">
                        <h4>
                            <a href="<?php base_url();?>marriage-decorators-list-in-<?php echo $val['city_alias'];?>"><?php echo $val['city_name'];?>
                            </a>
                        </h4>
                    </div>
                </div>
              </div>
              <?php
              $i++;
              }
            }
          }
          else if($category == 'marriage_halls')
          {
            if(isset($marriage_halls_cities)){
              $i = 0;
              foreach ($marriage_halls_cities as $val) {
              ?>
              <div class="cities col-md-3 col-sm-6" id="cities_<?php echo $i;?>" style="display:block;" onclick="currentLocation(<?php echo "'".$val['city_alias']."'";?>,'marriage-halls')">
                <div class="service-item">
                    <div class="service-item-desc">
                        <h4>
                            <a href="<?php base_url();?>marriage-halls-list-in-<?php echo $val['city_alias'];?>"><?php echo $val['city_name'];?>
                            </a>
                        </h4>
                    </div>
                </div>
              </div>
              <?php
              $i++;
              }
            }
          }
          else if($category == 'matiromony_services')
          {
            if(isset($matiromony_services_cities)){
              $i = 0;
              foreach ($matiromony_services_cities as $val) {
              ?>
              <div class="cities col-md-3 col-sm-6" id="cities_<?php echo $i;?>" style="display:block;" onclick="currentLocation(<?php echo "'".$val['city_alias']."'";?>,'matiromony-services')">
                <div class="service-item">
                    <div class="service-item-desc">
                        <h4>
                            <a href="<?php base_url();?>matiromony-services-list-in-<?php echo $val['city_alias'];?>"><?php echo $val['city_name'];?>
                            </a>
                        </h4>
                    </div>
                </div>
              </div>
              <?php
              $i++;
              }
            }
          }
          else if($category == 'photography')
          {
            if(isset($photography_cities)){
              $i = 0;
              foreach ($photography_cities as $val) {
              ?>
              <div class="cities col-md-3 col-sm-6" id="cities_<?php echo $i;?>" style="display:block;" onclick="currentLocation(<?php echo "'".$val['city_alias']."'";?>,'photography')">
                <div class="service-item">
                    <div class="service-item-desc">
                        <h4>
                            <a href="<?php base_url();?>photography-list-in-<?php echo $val['city_alias'];?>"><?php echo $val['city_name'];?>
                            </a>
                        </h4>
                    </div>
                </div>
              </div>
              <?php
              $i++;
              }
            }
          }
          else if($category == 'cabs')
          {
            if(isset($cabs_cities)){
              $i = 0;
              foreach ($cabs_cities as $val) {
              ?>
              <div class="cities col-md-3 col-sm-6" id="cities_<?php echo $i;?>" style="display:block;" onclick="currentLocation(<?php echo "'".$val['cab_city_alias']."'";?>,'cabs')">
                <div class="service-item">
                    <div class="service-item-desc">
                        <h4>
                            <a href="<?php base_url();?>cabs-list-in-<?php echo $val['cab_city_alias'];?>"><?php echo $val['cab_city_name'];?>
                            </a>
                        </h4>
                    </div>
                </div>
              </div>
              <?php
              $i++;
              }
            }
          }
          else if($category == 'astrologers')
          {
            if(isset($astrologers_cities)){
              $i = 0;
              foreach ($astrologers_cities as $val) {
              ?>
              <div class="cities col-md-3 col-sm-6" id="cities_<?php echo $i;?>" style="display:block;" onclick="currentLocation(<?php echo "'".$val['city_alias']."'";?>,'astrologers')">
                <div class="service-item">
                    <div class="service-item-desc">
                        <h4>
                           <a href="<?php base_url();?>astrologers-list-in-<?php echo $val['city_alias'];?>"><?php echo $val['city_name'];?>
                          </a>
                        </h4>
                    </div>
                </div>
              </div>
              <?php
              $i++;
              }
            }
          }
          else if($category == 'furniture_dealers')
          {
            if(isset($furniture_dealers_cities)){
              $i = 0;
              foreach ($furniture_dealers_cities as $val) {
              ?>
              <div class="cities col-md-3 col-sm-6" id="cities_<?php echo $i;?>" style="display:block;" onclick="currentLocation(<?php echo "'".$val['city_alias']."'";?>,'furniture-dealers')">
                <div class="service-item">
                    <div class="service-item-desc">
                        <h4>
                          <a href="<?php base_url();?>furniture-dealers-list-in-<?php echo $val['city_alias'];?>"><?php echo $val['city_name'];?>
                          </a>
                        </h4>
                    </div>
                </div>
              </div>
              <?php
              $i++;
              }
            }
          }
          else if($category == 'readymade_shops')
          {
            if(isset($readymade_shops_cities)){
              $i = 0;
              foreach ($readymade_shops_cities as $val) {
              ?>
              <div class="cities col-md-3 col-sm-6" id="cities_<?php echo $i;?>" style="display:block;" onclick="currentLocation(<?php echo "'".$val['city_alias']."'";?>,'readymade-shops')">
                <div class="service-item">
                    <div class="service-item-desc">
                        <h4>
                            <a href="<?php base_url();?>readymade-shops-list-in-<?php echo $val['city_alias'];?>"><?php echo $val['city_name'];?>
                            </a>
                        </h4>
                    </div>
                </div>
              </div>
              <?php
              $i++;
              }
            }
          }
          ?>
          <div class="col-md-3 col-sm-6">
              <a href="<?php base_url();?>" class="cities" id="no_data" style="display:none;">
                <div class="career-p3-cont text-center">
                   <h4>No City Found</h4>
                </div>
              </a>
           </div>
         </div>
       </div>
     </section> 
  <?php echo $this->load->view('home/new_customer_form');?>
  </body>
</html>
<script type="text/javascript">
  function cityRedirect()
  {
    var cityValue = $('#cityValue').val();
    if(cityValue != '')
    {
        window.location.href = "<?php echo base_url();?>"+"building-material-suppliers-list-in-"+cityValue;
    }

  }
</script>