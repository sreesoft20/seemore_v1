
<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="Title" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta name="description" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information.">
    <meta name="keywords" content="Seemore, common search, local search, healthcare, hospitals, medicals, lab centers, wedding, beauty parlours, cabs , catering services,covering jwellery shops, marriage decorators, marriage halls,matiromony services,photography,construction,building material suppliers,electricians,painters,plumbers,political information, search services, local businesses, city yellow pages, indian search engine, online yellow pages" />
    <meta name="author" content="">
    <title>Seemore - Current Financial Market Prices, Petrol Price, Diesel Price, Gold Rate, Silver Rate - Common Search Latest News, Healthcare, Wedding, Construction, Politics Information</title>
    <meta property="og:title" content="Seemore - Current Financial Market Prices, Petrol Price, Diesel Price, Gold Rate, Silver Rate - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta property="og:type" content="Website" />
    <meta property="og:url" content="https://www.seemore.in/" />
    <meta property="og:image" content="<?php echo base_url();?>assets/img/favicon.ico" />
    <meta property="og:description" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information." />
    <meta property="al:ios:url" content="seemore://" />
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/favicon.ico" >
    <link rel=icon type="image/ico" href="<?php echo base_url();?>assets/img/favicon.ico" />
    <link rel="canonical" href="https://www.seemore.in/finance" />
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


    <div id="home-p" class="home-p finance_banner text-center">
      <div class="container">
        <h1 class="wow fadeInUp" data-wow-delay="0.1s">Finance Daily Update</h1>
        <p>See More</p>
      </div>
    </div> 
    
    <?php $this->load->view('home/breadcrumb');?>
     <section id="price">  
        <div class="container">
            <?php $this->load->view('finance/finance_detail',$data);?>
        </div>
    </section>
  </body>

</html>
