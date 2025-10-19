
<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="Title" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta name="description" content="Seemore - Best Photographers and Videographers in Tamil Nadu,India for Wedding & Special Occasions. Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information.">
    <meta name="keywords" content="Seemore, common search, Best Photographers and Videographers in Tamil Nadu for Wedding & Special Occasions" />
    <meta name="author" content="">
    <title>Seemore - Best Photographers and Videographers in Tamil Nadu for Wedding & Special Occasions, Best Photographers and Videographers in India</title>
    <meta property="og:title" content="Seemore - Best Photographers and Videographers in India - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta property="og:type" content="Website" />
    <meta property="og:url" content="https://www.seemore.in/" />
    <meta property="og:image" content="<?php echo base_url();?>assets/img/favicon.ico" />
    <meta property="og:description" content="Seemore - Best Photographers and Videographers in Tamil Nadu for Wedding & Special Occasions. Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information." />
    <meta property="al:ios:url" content="seemore://" />
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/favicon.ico" >
    <link rel=icon type="image/ico" href="<?php echo base_url();?>assets/img/favicon.ico" />
    <link rel="canonical" href="https://www.seemore.in/photography" />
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

    <div id="home-p" class="home-p photography_banner text-center">
      <div class="container">
        <h1 class="wow fadeInUp" data-wow-delay="0.1s">List of Best Wedding Photographers in India</h1>
        <p>See More</p>
      </div>
    </div> 

    <div class="overlay-career-p3"></div>
     <section id="career-p3">
       <div class="container-fluide">
        <?php $this->load->view('home/breadcrumb');?>
         <div class="row career-p3-title">
          <div class="col-md-12">
           <h3 class="text-center">Best Wedding Photography List in India</h3>
          </div> 
         </div>
         <div class="row" align="center">
          <div  class="col-md-4 text-center"></div>
          <div class="col-md-4 text-center">
            <select class="form-control" id="cityValue"  onchange="cityRedirect();">
              <option value="">Select City</option>
              <?php if(isset($photography_cities)){
              foreach ($photography_cities as $val) {
              ?>
              <option value="<?php echo $val['city_alias'];?>"><?php echo $val['city_name'];?></option>
            <?php }
            } ?> 
            </select>
          </div>
           <!--<div class="col-md-4 text-center">-->
           <!--   <input type="text" class="text-center form-control cities_search" id="citySearch" placeholder="Search.." onkeyUp="return citySearch(event)" >-->
           <!-- </div>-->
          </div>
         <div class="row">
          <?php if(isset($photography_cities)){
            $i = 0;
            foreach ($photography_cities as $val) {
            ?>
            <div class="col-md-3 col-sm-6" id="cities_<?php echo $i;?>" style="display:block;">
                <a href="<?php base_url();?>photography-list-in-<?php echo $val['city_alias'];?>" class="cities" >
                  <div class="career-p3-cont text-center">
                     <h5><?php echo $val['city_name'];?></h5>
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
        window.location.href = "<?php echo base_url();?>"+"photography-list-in-"+cityValue;
    }

  }
</script>