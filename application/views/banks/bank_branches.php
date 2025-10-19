<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="Title" content="Banks -  <?php echo $sub_category;?> list in Tamilnadu - Seemore" />
    <meta name="description" content="Find list of the best <?php echo $sub_category;?> in tamilnadu along with their contact details for your reference.">
    <meta name="keywords" content="Seemore, <?php echo $sub_category;?> List in Tamilnadu , common search, local search, healthcare, hospitals, medicals, lab centers,tamilnadu hospitals,hospital address,hospital contact,hospital near me" />
    <meta name="author" content="">
    <title><?php echo $sub_category;?> List in Tamilnadu - Seemore - Common Search,<?php echo $sub_category;?> in Tamilnadu, Latest News, Healthcare, Wedding, Construction, Politics Information</title>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Service",
      "name": "<?php echo $sub_category;?> Related Profile Information - Seemore Common Search",
      "provider": {
        "@type": "BankOrCreditUnion",
        "name": "<?php echo $sub_category;?> Branch Information - Seemore.in",
        "url": "<?php echo $sub_category_url;?>"
      },
      "description": "SeeMore provides detailed <?php echo $sub_category;?> branch information, including contact details and locations.",
      "serviceType": "<?php echo $sub_category;?> Branch Information Service",
      "areaServed": {
        "@type": "Place",
        "name": "Tamilnadu, India"
      }
    }
    </script>
    <meta property="og:title" content="Banks -  <?php echo $sub_category;?> list in Tamilnadu - Seemore" />
    <meta property="og:type" content="Website" />
    <meta property="og:url" content="https://www.seemore.in/" />
    <meta property="og:image" content="<?php echo base_url();?>assets/img/favicon.ico" />
    <meta property="og:description" content="Find list of the best <?php echo $sub_category;?> in tamilnadu along with their contact details for your reference." />
    <meta property="al:ios:url" content="seemore://" />
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/favicon.ico" >
    <link rel=icon type="image/ico" href="<?php echo base_url();?>assets/img/favicon.ico" />
    <link rel="canonical" href="<?php echo $sub_category_url;?>" />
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
    <div id="home-p" class="home-p construction_banner text-center">
      <div class="container">
        <h1 class="wow fadeInUp" data-wow-delay="0.1s">We offer a huge list of <?php echo $sub_category;?> in Tamil Nadu</h1>
      </div><!--/end container-->
    </div> 
    <div class="overlay-career-p3"></div>
     <section id="career-p3">
       <div class="container-fluide">
        <?php $this->load->view('home/breadcrumb');?>
         <div class="row career-p3-title">
          <div class="col-md-12">
           <h3 class="text-center"><?php echo $sub_category;?></h3>
          </div> 
         </div>
          <div class="row col-md-12" align="center">
            <div class="col-md-4 text-center"></div>
            <div class="form-group col-md-4">
              <input type="text" class="text-center cities_search form-control" id="bankCitySearch" placeholder="Search.." onkeyUp="return bankCitySearch(event)">
            </div>  
          </div>
         <section id="lab_centers_section" style="background-color: white;">
        <div class="container">
          <table class="myTable" class="display" style="width:100%">
            <tbody>
               <?php 
                if(count($bank_branches) > 0){
               ?>
               <?php
                  $i = 0;
                    foreach ($bank_branches as $val3) {
                    ?>   
                        <tr id="bank_cities_<?php echo $i;?>" class="bank_cities">
                          <td>  
                              <div class="toggle">
                                   <div class="toggle-title ">
                                  <h3>
                                    <a href="<?php base_url();?><?php echo  $val3['bb_id'].'-'.$val3['branch_alias'];?>-<?php echo $val3['bank_alias'];?>-branch-in-<?php echo $val3['city_alias'];?>">
                                      <span class="title-name"><?php echo $val3['branch_name'];?></span>
                                    </a>
                                    <span class="title-name"><?php echo $val3['ifsc_code'];?></span>
                                  </h3>
                                </div>
                              </div> 
                          </td>
                        </tr>
                        <tr class="cities" id="no_data" style="display:none;">
                          <td>  
                              <div class="toggle">
                                <div class="toggle-title ">
                                  <h3>
                                  <span class="title-name">No City Found</span>
                                  </h3>
                                </div>
                              </div> 
                          </td>
                         </tr>
                        <?php
                        $i++;
                    }
                  }
                  ?>
              </tbody>
          </table>
        </div>
      </section>
       </div>
     </section> 

  </body>
</html>