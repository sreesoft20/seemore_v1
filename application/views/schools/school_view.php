<!DOCTYPE html>
<html lang="en">
  <head>
     <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="Title" content="<?php echo $category_title;?> - List Of schools in <?php echo $category_city_name;?> - Seemore" />
    <meta name="description" content="<?php echo $category_title;?> -  List of schools in <?php echo $category_city_name;?>.  View  Contact Number, Ratings & Reviews, School Address.">
    <meta name="keywords" content="<?php echo $category_title;?> <?php echo $category_city_name;?>, Contact number, Phone number, Address, Map, <?php echo $category_title;?> <?php echo $category_city_name;?>,List Of schools near me" />
    <meta name="author" content="">
    <title><?php echo $category_title;?> - List of schools in Tamil Nadu -  List of schools in <?php echo $category_city_name;?> - Seemore</title>
   
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "School",
      "name": "<?php echo $category_title;?>",
      "url": "<?php echo $view_page_url;?>",
      "address": {
        "@type": "PostalAddress",
        "addressLocality": "<?php echo $city;?>",
        "addressRegion": "Tamil Nadu",
        "addressCountry": "IN"
      }
    }
    </script>
    <meta property="og:title" content="<?php echo $category_title;?> - List Of schools Tamil Nadu -  List Of schools in <?php echo $category_city_name;?> - Seemore" />
    <meta property="og:type" content="Website" />
    <meta property="og:url" content="https://www.seemore.in/" />
    <meta property="og:image" content="<?php echo base_url();?>assets/img/favicon.ico" />
    <meta property="og:description" content="<?php echo $category_title;?> List Of schools in <?php echo $category_city_name;?>.  View  Contact Number, Ratings & Reviews, Clinic Address." />
    <meta property="al:ios:url" content="seemore://" />
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/favicon.ico" >
    <link rel=icon type="image/ico" href="<?php echo base_url();?>assets/img/favicon.ico" />
    <link rel="canonical" href="<?php echo $view_page_url;?>" />
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-86333015-3"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    
      gtag('config', 'UA-86333015-3');
    </script>
    <style type="text/css">
      
    .head_title a{
      color: white;
    }

    .nav-horizontal-scroll ul li {
      min-width: 50% !important;
    }

    .service-padding
    {
      background-color: #e9ecef;
    }
    </style>
  </head>
 <?php $this->load->view('header');?>
 <?php
    $this->load->library('library');
    $result = $this->library->calculate_count($category_id,$category_table_name,$cat_ref_id,$category_view_id,$view_page_url);
  ?>
  <body id="page-top">
    <div id="home-p" class="home-p construction_banner text-center">
      <div class="container">
        <h1><?php echo $category_title;?> School in <?php echo $category_city_name;?> - Seemore</h1>
      </div>
    </div> 
    <section id="comp-offer" class="team-p2">
      <div class="container">
        <?php $this->load->view('home/breadcrumb');?>

        <h3><?php echo $category_title;?></h3>
            
        <div class="row">
             <div class="col-md-12 col-sm-12 text-center">
                <div class="team-p2-cont text-center">
                  <h3 class="bg-info text-center card-header" style="color:#fff;"><?php echo $category_title;?></h3>
                        <div class="form-group">
                          <?php
                          $address_data = explode(',',$address);

                          for($x = 0;$x < count($address_data);$x++)
                          {
                            $address = explode('(INDIA) ',$address_data[$x]);
                            $school_address_val = $address[0];

                            ?>
                            <div class="mt-4 text-muted"><strong><?php echo $school_address_val;?></strong></div>
                            <?php
                          }
                          ?>
                          <div class="mt-4 text-muted"><strong><?php echo $city;?></strong></div>
                        </div>
                          
                        
                    </div>
                    <!--<h6 class="bg-success p-2 text-center" style="color:#fff;margin-top:10px;" data-toggle="modal" data-target="#property-contact-modal"><strong> <img src="<?php echo base_url();?>assets/img/whatsapp.png" height="50" width="50" class="responsive" alt="SCHOOLS"> Share Via WhatsApp</strong></h6> -->
                    
              </div>
          </div>
        </div>
      </div>
    </section>
    <?php
    $info_data = json_decode($school_data['info_data']);
    $infra_data = json_decode($school_data['infra_data']);
    ?>
    <section class="team-p2">
      <div class="container">
        <div class="row form-group mt-4">
          <div class="col-md-6">
             <div class="card  text-center">
                <div class="bg-info card-header" style="color:#fff;font-size: 20px;">
                 SCHOOL INFORMATION
                </div>
                <div class="card-body">
                  <table class="table table-striped">
                      <tbody>
                          <?php if(isset($info_data))
                          {
                              foreach ($info_data as $key => $val) {
                                  ?>
                                   <tr>
                                      <td><p class="desc"><strong><?php echo $key;?></strong></p></td>
                                      <td><p class="desc"><strong><?php echo $val;?></strong></p></td>
                                  </tr>
                                  <?php
                              }
                          }
                         ?>
                      </tbody>
                  </table>
                </div>
              </div>
          </div>
          <div class="col-md-6">
             <div class="card  text-center">
                <div class="bg-info card-header" style="color:#fff;font-size: 20px;">
                 SCHOOL INFRASTRUCTURE
                </div>
                <div class="card-body">
                  <table class="table table-striped">
                      <tbody>
                          <?php if(isset($infra_data))
                          {
                              foreach ($infra_data as $key => $val) {
                                  ?>
                                   <tr>
                                      <td><p class="desc"><strong><?php echo $key;?></strong></p></td>
                                      <td><p class="desc"><strong><?php echo $val;?></strong></p></td>
                                  </tr>
                                  <?php
                              }
                          }
                         ?>
                      </tbody>
                  </table>
                </div>
              </div>
          </div>
      </div>
      <div class="container form-group mt-4 text-muted justify">
          <h3>ABOUT <?php echo $category_title;?></h3>

          <div class="story-desc">
            <p class="descriptions" align="justify" style="font-size: 20px;">
              <?php echo $about;?>
            </p>
          </div>

         
      </div>

       <h6 class="bg-info text-center card-header" style="color:#fff;"><strong>Other Schools in <?php echo $city_name;?></strong></h6> 

                  <table class="myTable" class="display" style="width:100%">
                  <tbody>
                     <?php 
                      if(count($other_school_data) > 0){
                     ?>
                     <?php
                        $i = 0;
                          foreach ($other_school_data as $val3) {
                              if($i < 20)
                              {
                          ?>   
                              <tr>
                                <td>  
                                    <div class="toggle">
                                         <div class="toggle-title ">
                                        <h3>
                                          <a href="<?php base_url();?><?php echo  $val3['school_id'].'-'.$val3['school_alias'];?>-school-in-<?php echo $val3['school_sub_city_alias'];?>-<?php echo $val3['city_alias'];?>">
                                            <span class="title-name"><?php echo $val3['school_name'];?></span>
                                          </a>
                                        </h3>
                                      </div>
                                    </div> 
                                </td>
                              </tr>
                              <?php
                              $i++;
                              }
                          }
                        }
                        ?>
                    </tbody>
                </table>
      </div>

      
  </section>

  </body>
</html>
