
<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="Title" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta name="description" content="Seemore - Tamilnadu Collectors List, Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information.">
    <meta name="keywords" content="Seemore, common search,Tamilnadu Collectors List, local search, healthcare, hospitals, medicals, lab centers, wedding, beauty parlours, cabs , catering services,covering jwellery shops, marriage decorators, marriage halls,matiromony services,photography,construction,building material suppliers,electricians,painters,plumbers,political information, search services, local businesses, city yellow pages, indian search engine, online yellow pages" />
    <meta name="author" content="">
    <title>Seemore - Tamil Nadu Collectors List, Common Search, Tamilnadu Collectors List, Latest News, Healthcare, Wedding, Construction, Politics Information</title>
    <meta property="og:title" content="Seemore - List Of Collectors in Tamil Nadu, Common Search News,Tamilnadu Collectors List, Healthcare, Wedding, Construction, Politics Information" />
    <meta property="og:type" content="Website" />
    <meta property="og:url" content="https://www.seemore.in/" />
    <meta property="og:image" content="<?php echo base_url();?>assets/img/favicon.ico" />
    <meta property="og:description" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information." />
    <meta property="al:ios:url" content="seemore://" />
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/favicon.ico" >
    <link rel=icon type="image/ico" href="<?php echo base_url();?>assets/img/favicon.ico" />
    <link rel="canonical" href="https://www.seemore.in/tn-collectors" />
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

    <div id="home-p" class="home-p pages-head2 text-center">
      <div class="container">
        <h1>List of Collectors in Tamil Nadu</h1>
        <p>See More</p>
      </div>
    </div> 
    <div class="overlay-career-p3"></div>
     <section id="career-p3">
       <div class="container-fluide">
        <?php $this->load->view('home/breadcrumb');?>
         <div class="row career-p3-title" align="center">
          <div class="col-md-12">
           <h3 class="text-center">Tamilnadu Collectors list</h3>
           <div class="form-group col-md-4">
              <div class="input-group ">
                <input type="text" class="text-center form-control" id="citySearch" placeholder="Search" onkeyUp="return citySearch(event)">
                <div class="input-group-addon"><i class="fa fa-search"></i></div>
              </div>  
            </div>
          </div>

         </div>
         <div class="row">
          <?php if(isset($collectors_list)){
            $i = 0;
            foreach ($collectors_list as $val) {
            ?>  
             <div class="col-md-3 col-sm-6 cities" id="cities_<?php echo $i;?>" style="display:block;" >
               <div class="career-p3-cont text-center">
                 <i class="fa fa-user"></i>
                 <h4><?php echo $val['collector_name'];?></h4>
                 <h6><?php echo $val['city'];?></h6>
                 <p>
                  <?php 
                  $info = str_replace("[at]","@",$val['information']);
                  $info_val = str_replace("[dot]",".",$info);
                  echo $info_val;
                  ?>
                 </p>
               </div>
             </div>
             <?php
             $i++;
            }
          }
          ?>
          <a href="<?php base_url();?>" class="cities" id="no_data" style="display:none;">
            <div class="career-p3-cont text-center">
               <h4>No City Found</h4>
            </div>
          </a>
         </div>
       </div>
     </section> 
  <?php echo $this->load->view('home/new_customer_form');?>
  </body>

</html>
