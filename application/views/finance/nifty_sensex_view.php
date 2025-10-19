
<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="Title" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta name="description" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information.">
    <meta name="keywords" content="Seemore, common search, local search, healthcare, hospitals, medicals, lab centers, wedding, beauty parlours, cabs , catering services,covering jwellery shops, marriage decorators, marriage halls,matiromony services,photography,construction,building material suppliers,electricians,painters,plumbers,political information, search services, local businesses, city yellow pages, indian search engine, online yellow pages" />
    <meta name="author" content="">
    <title>Seemore - Current Nifty Market Rate - Common Search Latest News, Healthcare, Wedding, Construction, Politics Information</title>
    <meta property="og:title" content="Seemore - Current Nifty Market Rate - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta property="og:type" content="Website" />
    <meta property="og:url" content="https://www.seemore.in/" />
    <meta property="og:image" content="<?php echo base_url();?>assets/img/favicon.ico" />
    <meta property="og:description" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information." />
    <meta property="al:ios:url" content="seemore://" />
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/favicon.ico" >
    <link rel=icon type="image/ico" href="<?php echo base_url();?>assets/img/favicon.ico" />
    <link rel="canonical" href="https://www.seemore.in/<?php echo strtolower($type);?>" />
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
        <h1 class="wow fadeInUp" data-wow-delay="0.1s">Live <?php echo $type;?> Update</h1>
        <p>See More</p>
      </div>
    </div> 
    
    <?php $this->load->view('home/breadcrumb');?>
    <div class="container">
     <section id="price">  
            <div class="row">
                <h3 class="text-center">Current <?php echo $type;?> Rate</h3>
                <br>
                <table class="table">
                    <tbody>
                        <?php if(isset($nifty_sensex_data))
                        {
                            foreach ($nifty_sensex_data as $key => $value) {
                                ?>
                                <tr><td>Open</td><td> <?php echo $value['open'];?></td></tr>
                                <tr><td>High</td><td> <?php echo $value['high'];?></td></tr>
                                <tr><td>Low</td><td> <?php echo $value['low'];?></td></tr>
                                <tr><td>Current</td><td> <?php echo $value['current'];?></td></tr>
                                <tr><td>Change</td><td> <?php echo $value['change'];?></td></tr>
                                <tr><td>Prev Day Close</td><td> <?php echo $value['prev_day_close'];?></td></tr>
                               
                                <?php
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            
            
            <div class="row">
                <h3 class="text-center"> <?php echo $type;?> Company Information</h3>
                
                <table class="table display nowrap" id="myTable" style="width:100%">
                    <thead>
                        <th>Company</th>
                        <th>LTP</th>
                        <th>Net Change</th>
                        <th>Percentage Change</th>
                        <th>Volume</th>
                        <th>Turn Over</th>
                        <th>Monthly Percentage</th>
                        <th>Yearly Percentage</th>
                    </thead>
                    <tbody>
                        <?php if(isset($nifty_sensex_company_data))
                        {
                            foreach ($nifty_sensex_company_data as $key => $value) {
                                ?>
                                <tr>
                                <td> <?php echo $value['companyName'];?></td>
                                <td> <?php echo $value['lastTradedPrice'];?></td>
                                <td> <?php echo $value['netChange'];?></td>
                                <td> <?php echo $value['percentChange'];?></td>
                                <td> <?php echo $value['volume'];?></td>
                                <td> <?php echo $value['totalTradedValue_Crs'];?></td>
                                <td> <?php echo $value['monthlyPercentageChange'];?></td>
                                <td> <?php echo $value['yearlyPercentageChange'];?></td>
                                
                                </tr>
                                <?php
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
    
  </body>

</html>
