
<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="Title" content="Seemore - Common Search ,Cabs List in <?php echo $city;?>,News, Healthcare, Wedding, Construction, Politics Information" />
    <meta name="description" content="Seemore - List Of Cabs in <?php echo $city;?>, Tamil Nadu, Common Search ,Cabs List in <?php echo $city;?>,News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information.">
    <meta name="keywords" content="Seemore, common search, local search, healthcare, hospitals, medicals, lab centers, wedding, beauty parlours, cabs , catering services,covering jwellery shops, marriage decorators, marriage halls,matiromony services,photography,construction,building material suppliers,electricians,painters,plumbers,political information, search services, local businesses, city yellow pages, indian search engine, online yellow pages" />
    <meta name="author" content="">
    <title>Seemore - List Of Cabs in <?php echo $city;?>, Tamil Nadu - Common Search , Cabs List in <?php echo $city;?>, Latest News, Healthcare, Wedding, Construction, Politics Information</title>
    <meta property="og:title" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta property="og:type" content="Website" />
    <meta property="og:url" content="https://www.seemore.in/" />
    <meta property="og:image" content="<?php echo base_url();?>assets/img/favicon.ico" />
    <meta property="og:description" content="Seemore - List Of Cabs in <?php echo $city;?>, Tamil Nadu Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information." />
    <meta property="al:ios:url" content="seemore://" />
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/favicon.ico" >
    <link rel=icon type="image/ico" href="<?php echo base_url();?>assets/img/favicon.ico" />
    <link rel="canonical" href="https://www.seemore.in/cabs-in-<?php echo $city_alias;?>" />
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

    <div id="home-p" class="home-p cabs_banner text-center">
      <div class="container">
        <h1 class="wow fadeInUp" data-wow-delay="0.1s">List of Cabs in <?php echo $city;?></h1>
        <p>See More</p>
      </div>
    </div> 
    
    <?php $this->load->view('home/customer_request',$data);?>
    
    
    <section id="business-growth-p1" class="business-growth-p1 bg-gray">
      <div class="container">
        <br>
        <?php $this->load->view('home/breadcrumb');?>
        <div class="row title-bar">
          <div class="col-md-12">
            <h1 class="wow fadeInUp">Cabs List In <?php echo $city;?></h1>
            <div class="heading-border"></div>
            </div>
          <div class="row col-md-12" align="center">
            <div class="col-md-4 text-center"></div>
            <div class="form-group col-md-4">
              <input type="text" class="text-center cities_search form-control" id="citySearch" placeholder="Search.." onkeyUp="return citySearch(event)">
            </div>  
          </div>
          
        </div>
         
        <div class="row wow animated">
          <?php if(isset($cabs_list)){
             $i = 0;
            foreach ($cabs_list as $val) 
            {
            ?>
              <div class="cities col-md-4 col-sm-6 service-padding" id="cities_<?php echo $i;?>" style="display:block;">
                  <div class="service-item">
                      <div class="service-item-icon"> <i class="fa fa-taxi fa-3x"></i>
                      </div>
                      <div class="service-item-title">
                          <h3><?php echo $val['cab_name'];?></h3>
                      </div>
                      <div class="service-item-desc">
                          <h5><?php echo $val['cab_city_name'];?></h5>
                          <p>
                            <?php 
                            echo $val['cab_address'].',<br>';
                            echo $val['cab_mobile_no'].',<br>';
                            echo $val['cab_city_name'].'<br>';
                            ?>
                          </p> 
                            <?php 
                            $noted_cabs = ltrim($this->session->userdata('cabs'), ','); 
                            ?>
                          <?php
                          if(strpos($noted_cabs, $val['cab_id']) !== false)
                          {
                            ?>
                            <button class="btn btn-md btn-dark mb-2"><i class="fa fa-check"></i> Noted</button>
                            <?php
                          }
                          else
                          {
                            ?>
                            <button class="btn btn-md btn-primary mb-2" id="cabs_notes_<?php echo $val['cab_id'];?>" onclick="storeNotes('cabs','<?php echo $val['cab_id'];?>');"><i class="fa fa-file"></i> Note It</button>
                            <?php
                          }
                        ?>
                          <div class="content-title-underline-light"></div> 
                      </div>
                  </div>
              </div>
              <?php
               $i++;
            }
          }
          ?>
          <a href="<?php base_url();?>" class="cities" id="no_data" style="display:none;">
            <div class="career-p3-cont text-center">
               <h5>No City Found</h5>
            </div>
          </a>
        </div>
      </div>  
    </section>     
  </body>

</html>
