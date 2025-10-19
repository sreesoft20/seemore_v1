
<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="Title" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta name="description" content="Seemore - Common Search News, Healthcare, Wedding, Construction,Tamilnadu Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information.">
    <meta name="keywords" content="Seemore, common search, local search, healthcare, hospitals, medicals, lab centers, wedding, beauty parlours, cabs , catering services,covering jwellery shops, marriage decorators, marriage halls,matiromony services,photography,construction,building material suppliers,electricians,painters,plumbers,political information, search services, local businesses, city yellow pages, indian search engine, online yellow pages" />
    <meta name="author" content="">
    <title>Seemore - Political Information in Tamil Nadu - Common Search Latest News, Healthcare, Wedding, Construction,Tamil Nadu Politics Information</title>
    <meta property="og:title" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta property="og:type" content="Website" />
    <meta property="og:url" content="https://www.seemore.in/" />
    <meta property="og:image" content="<?php echo base_url();?>assets/img/favicon.ico" />
    <meta property="og:description" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information." />
    <meta property="al:ios:url" content="seemore://" />
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/favicon.ico" >
    <link rel=icon type="image/ico" href="<?php echo base_url();?>assets/img/favicon.ico" />
    <link rel="canonical" href="https://www.seemore.in/politics" />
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

    <div id="home-p" class="home-p healthcare_banner text-center">
      <div class="container">
        <h1 class="wow fadeInUp" data-wow-delay="0.1s"> Political Information in Tamil Nadu </h1>
        <p>See More</p>
      </div>
    </div> 

    <section id="project-p1" class="project-p1">
      <div class="container-fluid">
        <br>
        <?php $this->load->view('home/breadcrumb');?>
        <div class="row">
              <div class="col-md-6 col-sm-6 col-xs-12 bg-matisse">
                <div class="project-p1-cont wow fadeInUp  text-center" data-wow-delay="0.3s">
                  <a href="<?php echo base_url();?>mla-list">
                    <i class="fa fa-users fa-2x"></i>
                    <p>TAMILNADU MLA LIST</p>
                </div></a>
              </div>
            <div class="col-md-6 col-sm-6 col-xs-12 bg-atlis">
              <div class="project-p1-cont wow fadeInUp  text-center" data-wow-delay="0.9s">
                <a href="<?php echo base_url();?>tn-collectors">
                  <i class="fa fa-user-secret fa-2x"></i>
                  <p>TAMILNADU COLLECTORS</p>
                </a>
              </div>
            </div>
        </div>
      </div>
    </section>
  <?php echo $this->load->view('news/latest_news');?>

  </body>
</html>
