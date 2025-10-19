
<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="Title" content="Healthcare -  Medical list in Tamilnadu - Seemore" />
    <meta name="description" content="Find list of the best medicals in tamilnadu along with their contact details for your reference.">
    <meta name="keywords" content="Seemore, common search, local search, healthcare, hospitals, medicals, lab centers,tamilnadu medicals,medical address,medical contact,medical near me" />
     <meta name="author" content="">
    <title>Healthcare -  Medical list in Tamilnadu - Seemore</title>
    <meta property="og:title" content="Healthcare -  Medical list in Tamilnadu - Seemore" />
    <meta property="og:type" content="Website" />
    <meta property="og:url" content="https://www.seemore.in/" />
    <meta property="og:image" content="<?php echo base_url();?>assets/img/favicon.ico" />
    <meta property="og:description" content="Find list of the best medicals in tamilnadu along with their contact details for your reference." />
    <meta property="al:ios:url" content="seemore://" />
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/favicon.ico" >
    <link rel=icon type="image/ico" href="<?php echo base_url();?>assets/img/favicon.ico" />
    <link rel="canonical" href="https://www.seemore.in/medicals" />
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

    <div id="home-p" class="home-p medical_banner text-center">
      <div class="container">
        <h1 class="wow fadeInUp" data-wow-delay="0.1s">Medicals List in Tamilnadu</h1>
        <p>See More</p>
      </div>
    </div> 
    <div class="overlay-career-p3"></div>
     <section id="career-p3">
       <div class="container-fluide">
         <?php $this->load->view('home/breadcrumb');?>
         <div class="row career-p3-title">
          <div class="col-md-12">
           <h3 class="text-center">List Of Medicals in Tamilnadu</h3>
          </div> 
         </div>
         <div class="row" align="center">
          <div  class="col-md-4 text-center"></div>
          <div class="col-md-4 text-center">
            <select class="form-control" id="cityValue"  onchange="cityRedirect();">
              <option value="">Select City</option>
              <?php if(isset($medical_cities)){
              foreach ($medical_cities as $val) {
              ?>
              <option value="<?php echo $val['med_city_alias'];?>"><?php echo $val['med_city_name'];?></option>
            <?php }
            } ?> 
            </select>
          </div>
           <!--<div class="col-md-4 text-center">-->
           <!--   <input type="text" class="text-center cities_search form-control" id="citySearch" placeholder="Search.." onkeyUp="return citySearch(event)" >-->
           <!-- </div>-->
          </div>
         <div class="row">
          <?php if(isset($medical_cities)){
            $i = 0;
            foreach ($medical_cities as $val) {
            ?>
            <div class="col-md-3 col-sm-6" id="cities_<?php echo $i;?>" style="display:block;">
                <a href="<?php base_url();?>medicals-list-in-<?php echo $val['med_city_alias'];?>" class="cities" >
                  <div class="career-p3-cont text-center">
                     <h5><?php echo $val['med_city_name'];?></h5>
                  </div>
                </a>
             </div>
            <?php
            $i++;
            }
          }
          ?>
          <div class="col-md-3 col-sm-6">
              <a href="<?php base_url();?>" class="cities" id="no_data" style="display:none;">
                <div class="career-p3-cont text-center">
                   <h5>No City Found</h5>
                </div>
              </a>
           </div>
         </div>
       </div>
     </section> 

    <?php echo $this->load->view('home/new_customer_form');?>
  </body>

</html>

<script type="text/javascript">
  function cityRedirect()
  {
    var cityValue = $('#cityValue').val();
    if(cityValue != '')
    {
        window.location.href = "<?php echo base_url();?>"+"medicals-list-in-"+cityValue;
    }

  }
</script>