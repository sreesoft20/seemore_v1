
<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="Title" content="Seemore - Common Search,Tamilnadu MLA List, News, Healthcare, Wedding, Construction, Politics Information" />
    <meta name="description" content="Seemore - Common Search ,Tamilnadu MLA List, News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information.">
    <meta name="keywords" content="Seemore, common search, local search, healthcare, hospitals, medicals, lab centers, wedding, beauty parlours, cabs , catering services,covering jwellery shops, marriage decorators, marriage halls,matiromony services,photography,construction,building material suppliers,electricians,painters,plumbers,political information, search services, local businesses, city yellow pages, indian search engine, online yellow pages" />
    <meta name="author" content="">
    <title>Seemore - Tamil Nadu MLA's List, Common Search,Tamilnadu MLA List, Latest News, Healthcare, Wedding, Construction, Politics Information</title>
    <meta property="og:title" content="Seemore - Common Search ,Tamilnadu MLA List, News, Healthcare, Wedding, Construction, Politics Information" />
    <meta property="og:type" content="Website" />
    <meta property="og:url" content="https://www.seemore.in/" />
    <meta property="og:image" content="<?php echo base_url();?>assets/img/favicon.ico" />
    <meta property="og:description" content="Seemore - Common Search,Tamilnadu MLA List, News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information." />
    <meta property="al:ios:url" content="seemore://" />
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/favicon.ico" >
    <link rel=icon type="image/ico" href="<?php echo base_url();?>assets/img/favicon.ico" />
    <link rel="canonical" href="https://www.seemore.in/mla-list" />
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

    <div id="home-p" class="home-p pages-head1 text-center">
      <div class="container">
        <h1>List of MLA'S</h1>
        <p>See More</p>
      </div>
    </div> 
    <section id="client" class="client testimonials-p2">
       <div class="container">
        <?php $this->load->view('home/breadcrumb');?>
      <div class="row title-bar" align="center">
        <div class="col-md-12">
          <h1 class="wow fadeInUp">Tamil nadu mla list</h1>
          <div class="heading-border"></div>
          <div class="form-group col-md-4">
            <div class="input-group ">
              <input type="text" class="text-center form-control" id="citySearch" placeholder="Search" onkeyUp="return citySearch(event)">
              <div class="input-group-addon"><i class="fa fa-search"></i></div>
            </div>  
          </div> 
        </div>
      </div>
    </div>  
    
      <div class="container"> 
        <div class="row">
          <?php if(isset($mla_list)){
          $i = 0;
            foreach ($mla_list as $val) {
            ?> 
              <div class="col-md-6 col-sm-12 cities" id="cities_<?php echo $i;?>" style="display:block;" >
                <div class="client-cont">
                  <img src="<?php echo base_url();?>assets/img/<?php echo $val['profile_img'];?>" class="img-fluid" alt="">
                  <h4><?php echo $val['name'];?></h4>
                  <h6><?php echo $val['location'];?></h6>
                  <span class="ml-2"><strong><?php echo $val['party'];?></strong></span>
                   <p>
                     <span>Year: <strong><?php echo $val['year'];?></strong></span><br>
                     <!--<span>Assets: ₹ <strong><?php echo $val['assets'];?></strong></span><br>-->
                     <span>Email: <strong><?php echo $val['email'];?></strong></span><br>
                     <!-- <span>Liabilities: <strong><?php echo $val['liabilities'];?></strong></span><br> -->
                     <span>Education: <strong><?php echo $val['qualification'];?></strong></span><br>
                     <!--<span>Criminal Cases: <strong><?php echo $val['criminal_cases'];?></strong></span><br>-->
                     <!-- <span>Contact No: <strong><?php echo $val['contact_no'];?></strong></span><br> -->
                   </p>
                </div>
              </div>
          
          <?php
              $i++;
            }
          }
          ?>
        </div>
      </div>        
    </section>  

    
<?php echo $this->load->view('home/new_customer_form');?>
    
  </body>

</html>
