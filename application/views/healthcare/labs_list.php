
<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="Title" content="Lab list in <?php echo $city_name;?> - Seemore" />
    <meta name="description" content="Find list of the best labs in <?php echo $city_name;?> along with their contact details for your reference.">
    <meta name="keywords" content="Seemore, common search, local search, healthcare, hospitals, medicals, lab centers,<?php echo $city_name;?> labs,<?php echo $city_name;?> lab address,<?php echo $city_name;?> lab contact details,lab near me" />
    <meta name="author" content="">
    <title>Lab list in <?php echo $city_name;?> - Seemore</title>
    <meta property="og:title" content="Lab list in <?php echo $city_name;?> - Seemore" />
    <meta property="og:type" content="Website" />
    <meta property="og:url" content="https://www.seemore.in/" />
    <meta property="og:image" content="<?php echo base_url();?>assets/img/favicon.ico" />
    <meta property="og:description" content="Find list of the best labs in <?php echo $city_name;?> along with their contact details for your reference." />
    <meta property="al:ios:url" content="seemore://" />
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/favicon.ico" >
    <link rel=icon type="image/ico" href="<?php echo base_url();?>assets/img/favicon.ico" />
    <link rel="canonical" href="https://www.seemore.in/lab-centers-list-in-<?php echo $city_alias;?>" />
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
    <div id="home-p" class="home-p lab_centers_banner text-center">
      <div class="container">
        <h1 class="wow fadeInUp" data-wow-delay="0.1s">Our list of Diagnostics Centres List In <?php echo $city_name;?></h1>
        <p>See More</p>
      </div>
    </div> 
    
    <?php $this->load->view('home/customer_request',$data);?>
    
    
    <section id="faq-p1" class="team-p1">
      <div class="container">
        <?php $this->load->view('home/breadcrumb');?>
        <div class="row">
          <div class="col-md-12">
            <div class="faq-p1-cont">
              <div class="service-h-tab"> 
                <h2><b>Diagnostics Centres List In <?php echo $city_name;?></b></h2>
                <table id="myTable" class="display" style="width:100%">
                    <thead>
                        <tr>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    
                        <?php if(isset($labs)){
                          foreach ($labs as $val) {
                          ?> 
                          <tr>
                            <td>     
                              <div class="toggle">
                                <?php $lab_alias = preg_replace('/[^\p{L}\p{N}\s]/u', '', $val['lab_name']);?>
                                <a href="<?php base_url();?><?php echo $val['lab_id'];?>-<?php echo strtolower(str_replace(' ','-',$lab_alias));?>-lab-centers-in-<?php echo $val['city_alias'];?>">
                                <div class="toggle-title ">
                                  <h3>
                                  <i class="fa fa-medkit"></i>
                                  <span class="title-name"><?php echo $val['lab_name'];?></span>
                                  </h3>
                                </div>
                                </a>
                              </div> 
                              </td>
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
      </div>      
    </section>  
<?php echo $this->load->view('home/new_customer_form');?>
  </body>

</html>
