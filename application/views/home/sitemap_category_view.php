<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="Title" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta name="description" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information.">
    <meta name="keywords" content="Seemore, common search, local search, healthcare, hospitals, medicals, lab centers, wedding, beauty parlours, cabs , catering services,covering jwellery shops, marriage decorators, marriage halls,matiromony services,photography,construction,building material suppliers,electricians,painters,plumbers,political information, search services, local businesses, city yellow pages, indian search engine, online yellow pages" />
    <meta name="author" content="">
    <?php 
    $sub_category = $category;
    $category = str_replace('-',' ',$category);
      $category = ucfirst($category);
      ?>
    <title>Category List in Tamil Nadu - Seemore - Common Search Latest News, Healthcare, Wedding, Construction, Politics Information</title>
    <meta property="og:title" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta property="og:type" content="Website" />
    <meta property="og:url" content="https://www.seemore.in/" />
    <meta property="og:image" content="<?php echo base_url();?>assets/img/favicon.ico" />
    <meta property="og:description" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information." />
    <meta property="al:ios:url" content="seemore://" />
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/favicon.ico" >
    <link rel=icon type="image/ico" href="<?php echo base_url();?>assets/img/favicon.ico" />
    <link rel="canonical" href="<?php echo base_url();?>sitemap/<?php echo $sub_category;?>" />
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
        
            <?php if($category == ''){ $category = 'Category'; } ?>
        <h1 class="wow fadeInUp" data-wow-delay="0.1s">We offer a huge list of <?php echo $category;?> in Tamil Nadu</h1>
        <p>See More</p>
      </div><!--/end container-->
    </div> 
    <div class="overlay-career-p3"></div>
     <section id="career-p3">
       <div class="container-fluide">
         <div class="row career-p3-title">
          <div class="col-md-12">
           <h3 class="text-center"><?php echo $category;?> List in Tamilnadu</h3>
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
            foreach ($category_url_data as $urls) {
                ?>
                <div class="cities col-md-6 col-sm-6 service-padding" id="cities_<?php echo $i;?>" style="display:block;">
                    <a href="<?php base_url();?><?php echo $urls;?>" class="cities" >
                      <div class="career-p3-cont text-center">
                        <?php $names = str_replace('-',' ',$urls);
                              $name = ucfirst($names);
                              ?>
                         <h5><?php echo $name.' in Tamilnadu';?></h5>
                      </div>
                    </a>
                </div> 
          <?php } ?>

           <?php
            foreach ($urls as $url) {
                ?>
                <div class="cities col-md-6 col-sm-6 service-padding" id="cities_<?php echo $i;?>" style="display:block;">
                    <a href="<?php echo $url['city_url'];?>" class="cities" >
                      <div class="career-p3-cont text-center">
                        
                         <h5><?php echo $category.' List in '.$url['city_name'];?></h5>
                      </div>
                    </a>
                </div> 
          <?php } ?>

          
         </div>
       </div>
     </section> 
  </body>
</html>