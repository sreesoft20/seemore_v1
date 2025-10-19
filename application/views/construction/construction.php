<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="Title" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta name="description" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding,construction,healthcare information.">
    <meta name="keywords" content="Seemore, common search, local search, healthcare, hospitals, medicals, lab centers, wedding, beauty parlours, cabs , catering services,covering jwellery shops, marriage decorators, marriage halls,matiromony services,photography,construction,building material suppliers,electricians,painters,plumbers,political information, search services, local businesses, city yellow pages, indian search engine, online yellow pages" />
    <meta name="author" content="">
    <title>Seemore - Best Construction Material Suppliers, Best Electricians, Best Painters, Best Plumbers in Tamil Nadu</title>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Service",
      "serviceType": "Construction Related Business Profile Information - Seemore Common Search",
      "provider": {
        "@type": "Website",
        "name": "Construction Information - seemore.in",
        "url": "https://www.seemore.in/construction"
      },
      "description": "SeeMore - Construction Material Suppliers, Electricians, Painters, Plumbers with Contact Details",
      "areaServed": {
        "@type": "Category",
        "name": "Construction"
      }
    }
    </script>
    <meta property="og:title" content="Seemore - Best Construction Material Suppliers, Best Electricians, Best Painters, Best Plumbers in Tamil Nadu" />
    <meta property="og:type" content="Website" />
    <meta property="og:url" content="https://www.seemore.in/" />
    <meta property="og:image" content="<?php echo base_url();?>assets/img/favicon.ico" />
    <meta property="og:description" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information." />
    <meta property="al:ios:url" content="seemore://" />
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/favicon.ico" >
    <link rel=icon type="image/ico" href="<?php echo base_url();?>assets/img/favicon.ico" />
    <link rel="canonical" href="https://www.seemore.in/construction" />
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
    <div id="home-p" class="home-p construction_home_banner text-center">
      <div class="container">
        <h1 class="wow fadeInUp" data-wow-delay="0.1s"> Construction Information - Seemore</h1>
      </div>
    </div> 

    <section id="project-p1" class="project-p1">
      <div class="container-fluid">
        <br>
        <?php $this->load->view('home/breadcrumb');?>
        <div class="row">
            
              <div class="col-md-6 col-sm-6 col-xs-12 ">
                <div class="project-p1-cont wow fadeInUp  text-center">
                  <a href="<?php echo base_url();?>building-design-planners">
                    <!--<i class="fa fa-building fa-2x"></i>-->
                    <img src="<?php echo base_url();?>assets/img/seemore_images/build_planners.png" height="75" width="75">
                    <p class="content_label" style="color:black;">Building Design Planners</p>
                </div></a>
              </div>
              <div class="col-md-6 col-sm-6 col-xs-12 ">
                <div class="project-p1-cont wow fadeInUp  text-center">
                  <a href="<?php echo base_url();?>building-material-suppliers">
                    <!--<i class="fa fa-building fa-2x"></i>-->
                    <img src="<?php echo base_url();?>assets/img/seemore_images/building_material_suppliers.png" height="75" width="75">
                    <p class="content_label" style="color:black;">Building Material Suppliers</p>
                </div></a>
              </div>
            <div class="col-md-6 col-sm-6 col-xs-12 ">
              <div class="project-p1-cont wow fadeInUp  text-center">
                <a href="<?php echo base_url();?>electricians">
                  <!--<i class="fa fa-lightbulb-o fa-2x"></i>-->
                  <img src="<?php echo base_url();?>assets/img/seemore_images/electrician.png" height="75" width="75">
                  <p class="content_label" style="color:black;">Electricians</p>
                </a>
              </div>
            </div>
            <div class="col-md-6 col-sm-6 col-xs-12 ">
              <div class="project-p1-cont wow fadeInUp  text-center">
                <a href="<?php echo base_url();?>painters">
                  <!--<i class="fa fa-paint-brush fa-2x"></i>-->
                  <img src="<?php echo base_url();?>assets/img/seemore_images/painters.png" height="75" width="75">
                  <p class="content_label" style="color:black;">Paint Services</p>
                </a>
              </div>
            </div>
            <div class="col-md-6 col-sm-6 col-xs-12 ">
              <div class="project-p1-cont wow fadeInUp  text-center">
                <a href="<?php echo base_url();?>plumbers">
                  <!--<i class="fa fa-bath fa-2x"></i>-->
                  <img src="<?php echo base_url();?>assets/img/seemore_images/plumber_1.png" height="75" width="75">
                  <p class="content_label" style="color:black;">Plumbers</p>
                </a>
              </div>
            </div>
        </div>
      </div>
    </section>
  
  <?php echo $this->load->view('news/latest_news');?>

  </body>
</html>
