<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="Title" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta name="description" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding,construction,healthcare information.">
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
        "name": "Construction Information - seemore.in",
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
          if($category == 'building_material_suppliers')
          {
            if(isset($building_material_suppliers_cities)){
              $i = 0;
              foreach ($building_material_suppliers_cities as $val) {
              ?>
              <div class="cities col-md-4 col-sm-6 service-padding" id="cities_<?php echo $i;?>" style="display:block;" onclick="currentLocation(<?php echo "'".$val['city_alias']."'";?>,'building-material-suppliers')">
                <!-- <a href="<?php base_url();?>building-material-suppliers-list-in-<?php echo $val['city_alias'];?>" class="cities" > -->
                  <div class="service-item">
                      <div class="service-item-desc">
                          <h4> 
                            <a href="<?php base_url();?>building-material-suppliers-list-in-<?php echo $val['city_alias'];?>"><?php echo $val['city_name'];?>
                            </a>
                          </h4>
                      </div>
                  </div>
                <!-- </a> -->
              </div>
             <!--  <div class="cities col-md-3 col-sm-6 service-padding" id="cities_<?php echo $i;?>" style="display:block;">
                  <a href="<?php base_url();?>building-material-suppliers-list-in-<?php echo $val['city_alias'];?>" class="cities" >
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
          else if($category == 'electricians')
          {
            if(isset($electricians_cities)){
              $i = 0;
              foreach ($electricians_cities as $val) {
              ?>
              <div class="cities col-md-3 col-sm-6" id="cities_<?php echo $i;?>" style="display:block;" onclick="currentLocation(<?php echo "'".$val['elect_city_alias']."'";?>,'electricians')">
                <div class="service-item">
                    <div class="service-item-desc">
                        <h4>
                          <a href="<?php base_url();?>electricians-list-in-<?php echo $val['elect_city_alias'];?>" > <?php echo $val['elect_city_name'];?></a>
                        </h4>
                    </div>
                </div>
                  <!-- <a href="<?php base_url();?>electricians-list-in-<?php echo $val['elect_city_alias'];?>" class="cities" >
                    <div class="career-p3-cont text-center">
                       <h4><?php echo $val['elect_city_name'];?></h4>
                    </div>
                  </a> --> 
               </div>
              <?php
              $i++;
              }
            }
          }
          else if($category == 'painters')
          {
            if(isset($painters_cities)){
              $i = 0;
              foreach ($painters_cities as $val) {
              ?>
              <div class="cities col-md-3 col-sm-6" id="cities_<?php echo $i;?>" style="display:block;" onclick="currentLocation(<?php echo "'".$val['city_alias']."'";?>,'painters')">
                <div class="service-item">
                    <div class="service-item-desc">
                       <h4>  
                          <a href="<?php base_url();?>painters-list-in-<?php echo $val['city_alias'];?>"> <?php echo $val['city_name'];?></a>
                        </h4>
                    </div>
                </div>
              </div>
              <!-- <div class="col-md-3 col-sm-6" id="cities_<?php echo $i;?>" style="display:block;">
                  <a href="<?php base_url();?>painters-list-in-<?php echo $val['city_alias'];?>" class="cities" >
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
          else if($category == 'plumbers')
          {
            if(isset($plumbers_cities)){
              $i = 0;
              foreach ($plumbers_cities as $val) {
              ?>
              <div class="cities col-md-3 col-sm-6" id="cities_<?php echo $i;?>" style="display:block;" onclick="currentLocation(<?php echo "'".$val['plumb_city_alias']."'";?>,'plumbers')">
                <div class="service-item">
                    <div class="service-item-desc">
                        <h4> 
                          <a href="<?php base_url();?>plumbers-list-in-<?php echo $val['plumb_city_alias'];?>"><?php echo $val['plumb_city_name'];?>
                          </a>
                        </h4>
                    </div>
                </div>
              </div>
              <!-- <div class="col-md-3 col-sm-6" id="cities_<?php echo $i;?>" style="display:block;">
                  <a href="<?php base_url();?>plumbers-list-in-<?php echo $val['plumb_city_alias'];?>" class="cities" >
                    <div class="career-p3-cont text-center">
                       <h4><?php echo $val['plumb_city_name'];?></h4>
                    </div>
                  </a>
               </div> -->
              <?php
              $i++;
              }
            }
          }
          else if($category == 'building_design_planners')
          {
            if(isset($build_planners_cities)){
              $i = 0;
              foreach ($build_planners_cities as $val) {
              ?>
              <div class="cities col-md-3 col-sm-6" id="cities_<?php echo $i;?>" style="display:block;" onclick="currentLocation(<?php echo "'".$val['city_alias']."'";?>,'building-design-planners')">
                <div class="service-item">
                    <div class="service-item-desc">
                        <h4> 
                          <a href="<?php base_url();?>building-design-planners-list-in-<?php echo $val['city_alias'];?>"><?php echo $val['city_name'];?>
                          </a>
                        </h4>
                    </div>
                </div>
              </div>
              <!-- <div class="col-md-3 col-sm-6" id="cities_<?php echo $i;?>" style="display:block;">
                  <a href="<?php base_url();?>building-design-planners-list-in-<?php echo $val['city_alias'];?>" class="cities" >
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