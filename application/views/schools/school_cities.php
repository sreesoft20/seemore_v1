<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="Title" content="Education -  <?php echo $main_category;?> list in <?php echo $city_name;?> - Seemore" />
    <meta name="description" content="Find list of the best <?php echo $main_category;?> in tamilnadu along with their contact details for your reference.">
    <meta name="keywords" content="Seemore, <?php echo $main_category;?> List in <?php echo $city_name;?> , common search, local search, healthcare, hospitals, medicals, lab centers,tamilnadu hospitals,hospital address,hospital contact,hospital near me" />
    <meta name="author" content="">
    <title><?php echo $main_category;?> List in <?php echo $city_name;?> - Seemore - Common Search,<?php echo $main_category;?> in Tamilnadu, Latest News, Healthcare, Wedding, Construction, Politics Information</title>
    <script type="application/ld+json">
   
    {
      "@context": "https://schema.org",
      "@type": "EducationalOrganization",
      "name": "<?php echo $main_category;?> in <?php echo $city_name;?> - Directory List",
      "description": "Find the best schools in <?php echo $city_name;?>, Tamil Nadu, including contact details and references.",
      "provider": {
        "@type": "Organization",
        "name": "<?php echo $main_category;?> List in <?php echo $city_name;?> - seemore.in",
        "url": "<?php  if($type == 'taluk'){ echo $sub_category_url; }elseif($type == 'sub_city'){ echo $sub_category_url; }else{ echo $main_category_url; }?>"
      },
      "areaServed": {
        "@type": "Place",
        "name": "<?php echo $city_name;?>, Tamil Nadu, India"
      },
      "serviceType": "<?php echo $main_category;?> Directory Listing"
    }

    </script>
    <meta property="og:title" content="Education -  <?php echo $main_category;?> list in <?php echo $city_name;?> - Seemore" />
    <meta property="og:type" content="Website" />
    <meta property="og:url" content="https://www.seemore.in/" />
    <meta property="og:image" content="<?php echo base_url();?>assets/img/favicon.ico" />
    <meta property="og:description" content="Find list of the best <?php echo $main_category;?> in tamilnadu along with their contact details for your reference." />
    <meta property="al:ios:url" content="seemore://" />
    <meta name="google-adsense-account" content="ca-pub-9219116173848819">
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/favicon.ico" >
    <link rel=icon type="image/ico" href="<?php echo base_url();?>assets/img/favicon.ico" />
    <link rel="canonical" href="<?php  if($type == 'taluk'){ echo $sub_category_url; }elseif($type == 'sub_city'){ echo $sub_category_url; }else{ echo $main_category_url; }?>" />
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
        <h1>We offer a huge list of Schools in <?php echo $city_name;?></h1>
      </div><!--/end container-->
    </div> 
    <div class="overlay-career-p3"></div>
     <section id="career-p3">
       <div class="container-fluide">
        <?php $this->load->view('home/breadcrumb');?>
         <div class="row career-p3-title">
          <div class="col-md-12">
           <h3 class="text-center">Schools List in <?php echo $city_name;?></h3>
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
            if(isset($school_cities)){
              $i = 0;
              foreach ($school_cities as $val) {

              ?>
              <div class="cities col-md-4 col-sm-6 service-padding" id="cities_<?php echo $i;?>" style="display:block;" onclick="currentSchoolLocation(<?php echo "'".$val['city_alias']."'";?>,'schools',<?php echo "'".$type."'";?>)">
                  <div class="service-item">
                      <div class="service-item-desc">
                          <h4> <?php echo $val['city_name'];?></h4>
                      </div>
                  </div>
               </div>
              <?php
              $i++;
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
  </body>
</html>