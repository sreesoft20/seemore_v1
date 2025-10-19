<!DOCTYPE html>
<html lang="en">
  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="Title" content="Seemore - List Of Banks in Tamil Nadu - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta name="description" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding,construction,healthcare information.">
    <meta name="keywords" content="Seemore, common search, local search, banks, healthcare, hospitals, medicals, lab centers, wedding, beauty parlours, cabs , catering services,covering jwellery shops, marriage decorators, marriage halls,matiromony services,photography,construction,building material suppliers,electricians,painters,plumbers,political information, search services, local businesses, city yellow pages, indian search engine, online yellow pages" />
    <meta name="author" content="">
    <title>Seemore - List Of Banks in Tamil Nadu - Common Search Latest News, Healthcare, Wedding, Construction, Politics Information</title>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Service",
      "name": "Banks Related Profile Information - Seemore Common Search",
      "provider": {
        "@type": "BankOrCreditUnion",
        "name": "Banks Branch Information - Seemore.in",
        "url": "https://www.seemore.in/banks"
      },
      "description": "SeeMore provides detailed bank branch information, including contact details and locations.",
      "serviceType": "Bank Branch Information Service",
      "areaServed": {
        "@type": "Place",
        "name": "Tamilnadu, India"
      }
    }
    </script>
    <meta property="og:title" content="Seemore - List Of Banks in Tamil Nadu - Common Search Portal Latest News, Healthcare, Wedding, Construction, Politics Information" />
    <meta property="og:type" content="Website" />
    <meta property="og:url" content="https://www.seemore.in/" />
    <meta property="og:image" content="<?php echo base_url();?>assets/img/favicon.ico" />
    <meta property="og:description" content="Seemore - List Of Banks in Tamil Nadu - Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information." />
    <meta property="al:ios:url" content="seemore://" />
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/favicon.ico" >
    <link rel=icon type="image/ico" href="<?php echo base_url();?>assets/img/favicon.ico" />
    <link rel="canonical" href="https://www.seemore.in/banks" />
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
  
     <?php $this->load->view('home/breadcrumb');?>
     <section id="career-p3">
       <div class="container-fluide">
         <div class="row career-p3-title">
          <div class="col-md-12">
           <h1 class="text-center">List Of Banks in Tamil Nadu</h1>
          </div> 
         </div>
         <div class="row">
            <?php
            if(isset($banks))
            {
              foreach ($banks as $val) 
              {
              ?>
              <div class="mt-3 col-lg-3 col-md-3 col-6">
                 <div class="career-p3-cont text-center">
                   <a href="<?php echo base_url();?>banks/<?php echo $val['bank_alias'];?>">
                    <img src="<?php echo base_url();?>assets/img/banks/<?php echo $val['bank_img'];?>" height="75" width="75" class="responsive" alt="<?php echo $val['bank_name'];?>">
                  </a>
                   <a href="<?php echo base_url();?>banks/<?php echo $val['bank_alias'];?>">
                    <h3 class="mt-3"><?php echo $val['bank_name'];?></h3>
                   </a>
                 </div>
               </div>
              <?php
              }
            }
            ?>
         </div>
       </div>
     </section> 

  </body>
</html>
