<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="Title" content="Seemore - Best Covering Jwellery Shops for Wedding & Special Occasions in <?php echo $city_name;?>. Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta name="description" content="Seemore - Best Covering Jwellery Shops for Wedding & Special Occasions in <?php echo $city_name;?>. Common Search Engine,Covering Jwellery Shops List in <?php echo $city_name;?>,News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information.">
    <meta name="keywords" content="Seemore, Best Covering Jwellery Shops for Wedding & Special Occasions in <?php echo $city_name;?>. common search, local search, healthcare, hospitals, medicals, lab centers, wedding, beauty parlours, cabs , catering services,covering jwellery shops, marriage decorators, marriage halls,matiromony services,photography,construction,building material suppliers,electricians,painters,plumbers,political information, search services, local businesses, city yellow pages, indian search engine, online yellow pages" />
    <meta name="author" content="">
    <title>Seemore - Best Covering Jwellery Shops for Wedding & Special Occasions in <?php echo $city_name;?>. Common Search Engine,Covering Jwellery Shops List in <?php echo $city_name;?>,Latest News, Healthcare, Wedding, Construction, Politics Information</title>
    <meta property="og:title" content="Seemore - Common Search Engine,Covering Jwellery Shops List in <?php echo $city_name;?>, News, Healthcare, Wedding, Construction, Politics Information" />
    <meta property="og:type" content="Website" />
    <meta property="og:url" content="https://www.seemore.in/" />
    <meta property="og:image" content="<?php echo base_url();?>assets/img/favicon.ico" />
    <meta property="og:description" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information." />
    <meta property="al:ios:url" content="seemore://" />
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/favicon.ico" >
    <link rel=icon type="image/ico" href="<?php echo base_url();?>assets/img/favicon.ico" />
    <link rel="canonical" href="https://www.seemore.in/covering-jewellery-shops-list-in-<?php echo $city_alias;?>" />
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
    <div id="home-p" class="home-p covering_banner text-center">
      <div class="container">
        <h1 class="wow fadeInUp" data-wow-delay="0.1s">List of Covering Jwellery Shops in <?php echo $city_name;?></h1>
        <p>See More</p>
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
                <h2><b>Covering Jwellery Shops List In <?php echo $city_name;?></b></h2>
                <div class="tab-content" id="nav-tabContent">
                  <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab"> 

                  <?php if(isset($covering_jewellery_shops)){
                    foreach ($covering_jewellery_shops as $val) {
                    ?>     
                    <div class="toggle">
                      <?php $covering_alias = preg_replace('/[^\p{L}\p{N}\s]/u', '', trim($val['shop_name']));?>
                      <a href="<?php base_url();?><?php echo $val['cjs_id'];?>-<?php echo strtolower(str_replace(' ','-',$covering_alias));?>-covering-jewellery-shops-in-<?php echo $val['city_alias'];?>">
                      <div class="toggle-title ">
                        <h3>
                        <i class="fa fa-diamond "></i>
                        <span class="title-name"><?php echo $val['shop_name'];?></span>
                        </h3>
                      </div>
                      </a>
                    </div> 
                    <?php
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
