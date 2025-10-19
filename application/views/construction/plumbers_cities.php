<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="Title" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta name="description" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information.">
    <meta name="keywords" content="Seemore, common search, local search, healthcare, hospitals, medicals, lab centers, wedding, beauty parlours, cabs , catering services,covering jwellery shops, marriage decorators, marriage halls,matiromony services,photography,construction,building material suppliers,electricians,painters,plumbers,political information, search services, local businesses, city yellow pages, indian search engine, online yellow pages" />
    <meta name="author" content="">
    <title>Plumbers List in Tamil Nadu - Best Plumbers List in Tamil Nadu - Seemore - Common Search Latest News, Healthcare, Wedding, Construction, Politics Information</title>
    <meta property="og:title" content="Seemore - Best Plumbers List in Tamil Nadu - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta property="og:type" content="Website" />
    <meta property="og:url" content="https://www.seemore.in/" />
    <meta property="og:image" content="<?php echo base_url();?>assets/img/favicon.ico" />
    <meta property="og:description" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information." />
    <meta property="al:ios:url" content="seemore://" />
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/favicon.ico" >
    <link rel=icon type="image/ico" href="<?php echo base_url();?>assets/img/favicon.ico" />
    <link rel="canonical" href="https://www.seemore.in/plumbers" />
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
    <div id="home-p" class="home-p plumbers_banner text-center">
      <div class="container">
        <h1 class="wow fadeInUp" data-wow-delay="0.1s">Best Plumbers list in Tamil Nadu</h1>
        <p>See More</p>
      </div>
    </div> 
    <div class="overlay-career-p3"></div>
     <section id="career-p3">
       <div class="container-fluide">
         <?php $this->load->view('home/breadcrumb');?>
         <div class="row career-p3-title">
          <div class="col-md-12">
           <h3 class="text-center">Painters List in Tamilnadu</h3>
          </div> 
         </div>
         <div class="row" align="center">
          <div  class="col-md-4 text-center"></div>
           <!--<div class="col-md-4 text-center">-->
           <!--   <input type="text" class="text-center cities_search form-control" id="citySearch" placeholder="Search.." onkeyUp="return citySearch(event)" >-->
           <!-- </div>-->
           <div class="col-md-4 text-center">
            <select class="form-control" id="cityValue"  onchange="cityRedirect();">
              <option value="">Select City</option>
              <?php if(isset($plumbers_cities)){
              foreach ($plumbers_cities as $val) {
              ?>
              <option value="<?php echo $val['plumb_city_alias'];?>"><?php echo $val['plumb_city_name'];?></option>
            <?php }
            } ?> 
            </select>
          </div>
          </div>
         <div class="row">
          <?php if(isset($plumbers_cities)){
            $i = 0;
            foreach ($plumbers_cities as $val) {
            ?>
            <div class="col-md-3 col-sm-6" id="cities_<?php echo $i;?>" style="display:block;">
                <a href="<?php base_url();?>plumbers-list-in-<?php echo $val['plumb_city_alias'];?>" class="cities" >
                  <div class="career-p3-cont text-center">
                     <h5><?php echo $val['plumb_city_name'];?></h5>
                  </div>
                </a>
             </div>
            <?php
            $i++;
            }
          }
          ?>
          <div class="col-md-3 col-sm-6">
              <a href="<?php base_url();?>" class="cities" id="no_data" style="display:none;">
                <div class="career-p3-cont text-center">
                   <h5>No City Found</h5>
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
        window.location.href = "<?php echo base_url();?>"+"plumbers-list-in-"+cityValue;
    }

  }
</script>