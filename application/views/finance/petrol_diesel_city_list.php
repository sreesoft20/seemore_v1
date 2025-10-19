
<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="Title" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta name="description" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information.">
    <meta name="keywords" content="Seemore, common search, local search, healthcare, hospitals, medicals, lab centers, wedding, beauty parlours, cabs , catering services,covering jwellery shops, marriage decorators, marriage halls,matiromony services,photography,construction,building material suppliers,electricians,painters,plumbers,political information, search services, local businesses, city yellow pages, indian search engine, online yellow pages" />
    <meta name="author" content="">
    <title>Seemore - Today <?php echo $type;?> Price in Tamil Nadu - <?php echo date('d-m-Y');?> - Common Search Latest News, Healthcare, Wedding, Construction, Politics Information</title>
    <meta property="og:title" content="Seemore - Today <?php echo $type;?> Price in Tamil Nadu - <?php echo date('d-m-Y');?> - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta property="og:type" content="Website" />
    <meta property="og:url" content="https://www.seemore.in/" />
    <meta property="og:image" content="<?php echo base_url();?>assets/img/favicon.ico" />
    <meta property="og:description" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information." />
    <meta property="al:ios:url" content="seemore://" />
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/favicon.ico" >
    <link rel=icon type="image/ico" href="<?php echo base_url();?>assets/img/favicon.ico" />
    <link rel="canonical" href="https://www.seemore.in/<?php echo strtolower($type);?>-rate-in-tamilnadu" />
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


    <div id="home-p" class="home-p finance_banner text-center">
      <div class="container">
        <h1 class="wow fadeInUp" data-wow-delay="0.1s">Live <?php echo $type;?> Price Update</h1>
        <p>See More</p>
      </div>
    </div> 
    
    <?php $this->load->view('home/breadcrumb');?>
     <section id="price">  
        <div class="container">
            <div class="row">
                <h3>Current <?php echo $type;?> Price</h3>
                <br>
                <table class="table">
                    <thead>
                        <th>City</th>
                        <th>Today Price</th>
                        <th>Yesterday Price</th>
                    </thead>
                    <tbody>
                        <?php if(isset($petrol_diesel_data))
                        {
                            foreach ($petrol_diesel_data as $key => $value) {
                                ?>
                                <tr>
                                   <td> <?php echo $value['region'];?></td>
                                   <td> <?php echo $value['today_price'];?></td>
                                   <td> <?php echo $value['yesterday_price'];?></td>
                                </tr>
                                <?php
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
  </body>

</html>
