
<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="Title" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Properties Information" />
    <meta name="description" content="Seemore - Common Search News, Healthcare, Wedding, Construction,Tamilnadu properties Information. You can search latest news,wedding related information,construction oriented information,healthcare information.">
    <meta name="keywords" content="Seemore, common search, local search, healthcare, hospitals, medicals, lab centers, wedding, beauty parlours, cabs , catering services,covering jwellery shops, marriage decorators, marriage halls,matiromony services,photography,construction,building material suppliers,electricians,painters,plumbers,political information, search services, local businesses, city yellow pages, indian search engine, online yellow pages" />
    <meta name="author" content="">
    <title>Seemore - Common Search Latest News, Healthcare, Wedding, Construction,Tamil Nadu properties Information</title>
    <meta property="og:title" content="Seemore - Common Search News, Healthcare, Wedding, Construction, properties Information" />
    <meta property="og:type" content="Website" />
    <meta property="og:url" content="https://www.seemore.in/" />
    <meta property="og:image" content="<?php echo base_url();?>assets/img/favicon.ico" />
    <meta property="og:description" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Properties Information. You can search latest news,wedding related information,construction oriented information,healthcare information." />
    <meta property="al:ios:url" content="seemore://" />
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/favicon.ico" >
    <link rel=icon type="image/ico" href="<?php echo base_url();?>assets/img/favicon.ico" />
    <link rel="canonical" href="<?php echo $category_cities_url;?>" />
  </head>
<?php $this->load->view('header');?>
  <body id="page-top">

    <div id="home-p" class="home-p healthcare_banner text-center">
      <div class="container">
        <h1 class="wow fadeInUp" data-wow-delay="0.1s"> Properties List <?php if(isset($prop_city_name)){ echo 'in '.$prop_city_name; } ?></h1>
      </div>
    </div> 

    <section id="project-p1" class="project-p1">
      <div class="container">
        <br>
        <?php $this->load->view('home/breadcrumb');?>
        <div class="row">
          <div class="col-md-12 col-sm-12  desc-comp-offer">
            <h2><b>Properties List <?php if(isset($prop_city_name)){ echo 'in '.$prop_city_name; } ?></b></h2>
            <span class="pull-right">
              <div class="col-md-12">
                <select class="form-control" id="cityValue"  onchange="cityRedirect();">
                  <option value="">Select City</option>
                  <?php if(isset($property_cities)){
                  foreach ($property_cities as $val1) {
                  ?>
                  <option value="<?php echo $val1['city_alias'];?>"><?php echo $val1['city_name'];?></option>
                <?php }
                } ?> 
                </select>
                <br>
              </div>
            </span>
            <div class="heading-border-light"></div> 
          </div>
              <div class="col-md-12">
                  <div class="tab-content" id="nav-tabContent">
                    <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab"> 
                      <?php
                      if(isset($properties_list)){
                        foreach ($properties_list as $val) {
                      ?>
                        <div class="review-block">
                          <div class="row">
                            <div class=" col-sm-2">
                              <img src="<?php echo base_url();?>admin/uploads/owners/properties/<?php echo $val['prop_id'].'/'.$val['prop_image'];?>" class="img-rounded">
                             </div>
                            <div class="col-sm-10">
                              <div class="review-block-title"><a href="<?php echo base_url();?>properties/<?php echo $val['city_alias'];?>/<?php echo $val['prop_alias'];?>"><?php echo $val['prop_name'];?> For Sale in <?php echo $val['city_name'];?></a></div>
                              <div class="review-block-description"><?php echo $val['city_name'];?></div>
                              <br>
                               <div class="row">
                                  <div class=" col-sm-4">
                                     <div class="review-block-title">Budget :  <?php echo $val['budget_value'];?></div>
                                  </div>
                                  <div class="col-sm-4">
                                    <div class="review-block-title"><?php echo $val['area_sqft'];?> Sqaure Ft.</div>
                                  </div>
                                  <div class="col-sm-4">
                                    <div class="review-block-title">Area  :   <?php echo $val['area_sqm'];?> Sqaure Metre.</div>
                                  </div>
                                </div> 
                            </div>
                          </div> 
                        </div> 
                      <?php } } ?>

                    </div>
                  </div>
                </div>
            </div> 
        </div>
      </div>
    </section>

  </body>
</html>
<script type="text/javascript">
  function cityRedirect()
  {
    var cityValue = $('#cityValue').val();
    if(cityValue != '')
    {
        window.location.href = "<?php echo base_url();?>"+"properties-list-in-"+cityValue;
    }

  }
</script>