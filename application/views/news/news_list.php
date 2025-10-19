
<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="Title" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta name="description" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information.">
    <meta name="keywords" content="Seemore, common search, local search, healthcare, hospitals, medicals, lab centers, wedding, beauty parlours, cabs , catering services,covering jwellery shops, marriage decorators, marriage halls,matiromony services,photography,construction,building material suppliers,electricians,painters,plumbers,political information, search services, local businesses, city yellow pages, indian search engine, online yellow pages" />
    <meta name="author" content="">
    <title>Seemore - Latest News, Current Update , Live news Update, Healthcare, Wedding, Construction, Politics Information</title>
    <meta property="og:title" content="Seemore - Latest News, Current Update , Live news Update, Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta property="og:type" content="Website" />
    <meta property="og:url" content="https://www.seemore.in/" />
    <meta property="og:image" content="<?php echo base_url();?>assets/img/favicon.ico" />
    <meta property="og:description" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information." />
    <meta property="al:ios:url" content="seemore://" />
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/favicon.ico" >
    <link rel=icon type="image/ico" href="<?php echo base_url();?>assets/img/favicon.ico" />
    <link rel="canonical" href="https://www.seemore.in/news-list" />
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
        <h1 class="wow fadeInUp" data-wow-delay="0.1s">See More Current News</h1>
        <p>Live</p>
      </div>
    </div> 
    <section id="news-p1" class="news-p1">
      <div class="container">
        <?php $this->load->view('home/breadcrumb');?>
        <div class="row">
          <div class="col-md-12 col-sm-12  desc-comp-offer" align="center">
            <h2><b>Today News</b></h2>
            <div class="heading-border-light"></div> 
          </div>
        </div>
        <div class="row">
          <div class="card-columns">
            <?php if(isset($news_list)){
              foreach ($news_list as $val) {
              ?>   
            <div class="card">
              <div class="desc-comp-offer">
              <?php $split_date = date('M');?>
                <h4><?php 
                    $news_data_title = explode($split_date, $val['news_title']);
                    echo $news_data_title[0];
                    ?>
                </h4>
              <hr>
              <!--<p class="desc"><?php echo $val['news_desc'];?> </p>-->
              <p class="ml-2">
                <!--<button class="btn btn-general btn-green" onclick="newsModel('<?php echo $val['news_id'];?>')">See More</button>-->
              </p>
              </div>
            </div>
          <?php }
            } ?>
          </div>
        </div>
      </div>
    </section>
 
  </body>

</html>
