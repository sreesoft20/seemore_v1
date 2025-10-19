
<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="Title" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta name="description" content="Seemore - Best Beauty Parlors for Wedding & Special Occasions in <?php echo $city_name;?>. Common Search Engine,Beauty Parlors List in <?php echo $city_name;?>,News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information.">
    <meta name="keywords" content="Seemore,Best Beauty Parlors for Wedding & Special Occasions in <?php echo $city_name;?>. common search, local search, healthcare, hospitals, medicals, lab centers, wedding, beauty parlours, cabs , catering services,covering jwellery shops, marriage decorators, marriage halls,matiromony services,photography,construction,building material suppliers,electricians,painters,plumbers,political information, search services, local businesses, city yellow pages, indian search engine, online yellow pages" />
    <meta name="author" content="">
    <title>Seemore - Best Beauty Parlors for Wedding & Special Occasions in <?php echo $city_name;?>. Common Search Engine,Beauty Parlors List in <?php echo $city_name;?>,Latest News, Healthcare, Wedding, Construction, Politics Information</title>
    <meta property="og:title" content="Seemore - Best Beauty Parlors for Wedding & Special Occasions in <?php echo $city_name;?> - Common Search Engine,Beauty Parlors List in <?php echo $city_name;?>, News, Healthcare, Wedding, Construction, Politics Information" />
    <meta property="og:type" content="Website" />
    <meta property="og:url" content="https://www.seemore.in/" />
    <meta property="og:image" content="<?php echo base_url();?>assets/img/favicon.ico" />
    <meta property="og:description" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information." />
    <meta property="al:ios:url" content="seemore://" />
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/favicon.ico" >
    <link rel=icon type="image/ico" href="<?php echo base_url();?>assets/img/favicon.ico" />
    <link rel="canonical" href="https://www.seemore.in/beauty-parlour-list-in-<?php echo $city_alias;?>" />
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-86333015-3"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    
      gtag('config', 'UA-86333015-3');
    </script>
  <style type="text/css">
    .strong{
      font-weight: bold;
    }
    .heading{
        background: #2196f3;

        height: 75px;
    }
  </style>
  </head>
<?php $this->load->view('header');?>
  <body id="page-top">
   <div id="home-p" class="home-p beauty_parlour_banner text-center">
      <div class="container">
        <h1 class="wow fadeInUp" data-wow-delay="0.1s">List Of Beauty Parlours in <?php echo $city_name;?></h1>
        <p>See More</p>
      </div>
    </div> 
    
    <?php $this->load->view('home/customer_request',$data);?>
    
    
   <section id="comp-offer" class="team-p2">
      <div class="container">
        <?php $this->load->view('home/breadcrumb');?>
        <div class="row">
          <div class="col-md-12 col-sm-12  desc-comp-offer" align="center">
            <h2><b>Beauty Parlours List In <?php echo $city_name;?></b></h2>
            <div class="heading-border-light"></div> 
          </div>
        </div>  
        <div class="row">  
           <?php if(isset($beauty_parlours)){
              foreach ($beauty_parlours as $val) {
              ?>   
               <div class="col-md-4 col-sm-6 mt-4">
                  <div class="team-p2-cont wow fadeInUp" data-wow-delay="0.2s" align="center">
                     <h5 class="strong heading" style="color: #fff;"><?php echo $val['parlor_name'];?></h5>
                     <h6 class="strong"><?php echo $val['city_name'];?></h6>
                     <div class="row">
                        <div class="col-sm-6">
                          <p class="ml-2 text-muted">
                            Contact No:
                          </p>
                          <p class="ml-2 strong"><?php echo $val['parlor_contact_no'];?></strong></p>
                        </div>
                        <div class="col-sm-6">
                          <p class="mr-2 text-muted">
                            Address:
                          </p>
                          <p class="strong">
                             <?php echo $val['parlor_address'];?><br>
                          </p>
                        </div>
                       
                     </div>
                      <div class="row col-md-4" >
                         <?php $parlour_alias = preg_replace('/[^\p{L}\p{N}\s]/u', '', trim($val['parlor_name']));?>
                          <a href="<?php base_url();?><?php echo $val['bp_id'];?>-<?php echo strtolower(str_replace(' ','-',$parlour_alias));?>-beauty-parlour-in-<?php echo $val['city_alias'];?>"><button class="btn btn-primary" align="center">View Profile</button></a>
                        </div>
                    </div>
                </div> 
              <?php
              }
            }
            ?>
         
        </div>
      </div>
    </section>
    <?php echo $this->load->view('home/new_customer_form');?>

  </body>

</html>
