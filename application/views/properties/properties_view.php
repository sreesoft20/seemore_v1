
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
    <link rel="canonical" href="<?php echo $view_page_url;?>" />
  </head>
<?php $this->load->view('header');?>
  <body id="page-top">

    <div id="home-p" class="home-p healthcare_banner text-center">
      <div class="container">
        <h1 class="wow fadeInUp" data-wow-delay="0.1s"> <?php echo $view_page; ?></h1>
      </div>
    </div> 

    <section id="project-p1" class="project-p1">
      <div class="container">
        <br>
        <?php $this->load->view('home/breadcrumb');?>
        <div class="wrapper row">
          <?php
              if(isset($properties_list)){
                foreach ($properties_list as $val) {
              ?>
              <div class="preview col-md-6">
                <div class="preview-pic tab-content">
                  <div class="tab-pane active" id="pic-1"><img src="<?php echo base_url();?>admin/uploads/owners/properties/<?php echo $val['prop_id'].'/'.$val['prop_image'];?>" /></div>
                </div>
              </div>
              <div class="details col-md-6">
                <h3 class="product-title"><?php echo $val['prop_name'];?>  <span>(<?php echo $val['area_sqft'];?> Sqr Ft, <?php echo $val['area_sqm'];?> Sqr Metre)</span></h3>
                <div class="rating">
                  <span class="review-no"><?php echo $val['city_name'];?></span>
                </div>
                <p class="product-description"><?php echo $val['prop_desc'];?></p>
                <h4 class="price">Budget Price : <span><?php echo $val['budget_value'];?></span></h4>
                 
                <div class="row">
                  <div class="col-sm-6">
                    <div class="review-block-title">Address:</div>
                    <p><?php $address = explode('|',$val['address']);
                     for($x = 0; $x < count($address); $x++)
                     {
                        echo $address[$x].' <br>';
                     }?></p>
                  </div>
                </div> <br>
                <div class="row">
                    <div class="col-md-4">
                      <button class="btn btn-general btn-white" role="button" data-toggle="modal" data-target="#property-contact-modal"><i class="fa fa-phone"></i> Contact US</button>
                    </div>
                </div>
                <br>
            </div>
            <?php $prop_id =  $val['prop_id'];?>
          <?php } } ?>
          </div>
      </div>
    </section>
    <div class="modal fade" id="property-contact-modal" tabindex="-1" role="dialog" aria-labelledby="myModal1Label" aria-hidden="true" style="display: none;">
          <div class="modal-dialog modal-sm">
              <div class="modal-content">
                  <div class="modal-header" align="center">
                      Contact Information
                  </div>
                  <div id="div-forms">
                      <form id="news-form">
                          <h3 class="text-center"></h3>
                          <div class="modal-body">
                            <div class="row">
                                <label>Enter Mobile No</label>
                                <input type="text" name="mobil_no" id="mobile_no" class="form-control">
                            </div>
                          </div>
                          <div class="modal-footer text-center">
                              <div>
                                <button type="button" class="btn btn-primary" onclick="getContact('<?php echo $prop_id;?>');">Submit</button>
                               <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                              </div>
                          </div>
                      </form>
                  </div>
              </div>
          </div>
      </div>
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

  function getContact(prop_id)
  {
    var mobile_no = $('#mobile_no').val();
    if(mobile_no == '')
    {
        toastr.error('Please Enter Valid Mobile No');
    }
    else
    {
      $.ajax({
          type: "POST",
          url: '<?php echo base_url();?>home/getContact', 
          data: {prop_id:prop_id,mobile_no:mobile_no},
          success : function(result){
            toastr.success('Thanks for your request. We will contact you soon.');
             setTimeout(function() {
                 location.reload();
            }, 3000);
          }
        });
    }
    
  }
</script>