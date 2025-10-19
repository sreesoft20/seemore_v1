<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Pricing List</title>
    <link href="https://fonts.googleapis.com/css?family=Roboto+Condensed:300,300i,400,400i,700,700i" rel="stylesheet">
    <link href="<?php echo Base_path;?>assets/css/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo Base_path;?>assets/font-awesome-4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?php echo Base_path;?>assets/css/animate/animate.min.css">
    <link rel="stylesheet" href="<?php echo Base_path;?>assets/css/owl-carousel/owl.carousel.min.css">
    <link rel="stylesheet" href="<?php echo Base_path;?>assets/css/owl-carousel/owl.theme.default.min.css">
    <link rel="stylesheet" href="<?php echo Base_path;?>assets/css/fullcalendar.min.css">
    <link rel="stylesheet" href="<?php echo Base_path;?>assets/css/semantic.min.css">
    <link rel="stylesheet" href="<?php echo Base_path;?>assets/css/seemore.min.css">
    <link rel="stylesheet" href="<?php echo Base_path;?>assets/css/mobiscroll.jquery.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.10/css/select2.min.css" rel="stylesheet"/>
    <!-- <link href="https://cdn.datatables.net/1.11.4/css/jquery.dataTables.min.css" rel="stylesheet"/> -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/rowreorder/1.2.8/css/rowReorder.dataTables.min.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.3.0/css/responsive.dataTables.min.css"/>
     
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-typeahead/2.11.2/jquery.typeahead.min.css"/>

    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
    <link rel="shortcut icon" href="<?php echo Base_path;?>assets/img/favicon.ico" />

    <!-- Global Stylesheets -->
    <link href="https://fonts.googleapis.com/css?family=Roboto+Condensed:300,300i,400,400i,700,700i" rel="stylesheet">
    <link href="css/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="font-awesome-4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/animate/animate.min.css">
    <link rel="stylesheet" href="css/owl-carousel/owl.carousel.min.css">
    <link rel="stylesheet" href="css/owl-carousel/owl.theme.default.min.css">
    <link rel="stylesheet" href="css/style.css">


    <!-- Core Stylesheets -->
    <link rel="stylesheet" href="css/pricing.css"> 
  </head>

  <body id="page-top">

<!--====================================================
                      PRICING TABLES
======================================================-->
    <section id="price">  
        <div class="container">
            <span style="font-size:x-large;"> Thank you for contacting us.
            <br><br><br> 
            We appreciate your interest in our services and are happy to provide you with a quote.</span>
            <br><br><br> <br><br><br>
                
            <div class="row" id="priceData">
                <div class="col-md-4 col-sm-6">
                    <div class="pricingTable">
                        <div class="pricing-icon">
                            <i class="fa fa-globe"></i>
                        </div>
                        <div class="price-Value">
                            <span class="currency">₹</span>499
                        </div>
                        <span class="month">per year</span>
                        <div class="pricingHeader">
                            <h3 class="title">STANDARD</h3>
                        </div>
                        <div class="pricing-content">
                            <ul>
                                <li>Contact Address</li>
                                <li>Mobile No</li>
                                <li>Single Profile Image</li>
                                <li>Top 20 Ranking</li>
                                <li>Basic Keywords</li>
                            </ul>
                        </div>
                        <button class="btn btn-primary" onClick="selectPackage('Standard');">Select</button>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6">
                    <div class="pricingTable active">
                        <div class="pricing-icon">
                            <i class="fa fa-rocket"></i>
                        </div>
                        <div class="price-Value">
                            <span class="currency">₹</span>999
                        </div>
                        <span class="month">per year</span>
                        <div class="pricingHeader">
                            <h3 class="title">Business</h3>
                        </div>
                        <div class="pricing-content">
                            <ul>
                                <li>Contact Address</li>
                                <li>Mobile No</li>
                                <li>10 Profile Images</li>
                                <li>Email Notification</li>
                                <li>Top 10 Ranking</li>
                            </ul>
                        </div>
                        <button class="btn btn-primary"  onClick="selectPackage('Business');">Select</button>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6">
                    <div class="pricingTable">
                        <div class="pricing-icon">
                            <i class="fa fa-briefcase"></i>
                        </div>
                        <div class="price-Value">
                            <span class="currency">₹</span>1999
                        </div>
                        <span class="month">per year</span>
                        <div class="pricingHeader">
                            <h3 class="title">Premium</h3>
                        </div>
                        <div class="pricing-content">
                            <ul>
                                <li>Contact Address</li>
                                <li>Mobile No</li>
                                <li>Unlimited Upload Images</li>
                                <li>Email Notifications</li>
                                <li>Top 5 Ranking</li>
                                <li>Seperate Enquiry Form</li>
                            </ul>
                        </div>
                        <button class="btn btn-primary" onClick="selectPackage('Premium');">Select</button>
                    </div>
                </div>
            </div>
            
        </div>
    </section>

    <div id="customer_div" class="mt-5 row" style="border: 1px solid #ccc!important;padding: 0.01em 16px;border-radius:16px;background-color: lightgray;display: none;" >
        <form class="p-5 mt-5 col-12 form-horizontal">
          <div class="form-group">
            <label class="control-label col-sm-6" ><h5>Please Choose Package:</h5></label>
            <div class=" mt-2 col-sm-10">
              <select class="form-control" id="package">
                  <option value="">Please Select</option>
                  <option value="Standard">Standard</option>
                  <option value="Business">Business</option>
                  <option value="Premium">Premium</option>
              </select>
            </div>
          </div>
          <div class="mt-2 form-group">
            <label class="control-label col-sm-6" for="mobile_no"><h5>Confirm Your Contact No :</h5></label>
            <div class="col-sm-10">
              <input type="text" class="form-control" id="mobile_no" placeholder="Enter Your Contact No">
            </div>
          </div>
          <div class="mt-2 form-group">
           <button type="button" class="btn btn-primary ml-3"  onClick="confirmPackage();">Confirm Package</button>
          </div>
        </form>
    </div>

  </body>
</html>
<script type="text/javascript">
    function selectPackage(package=null)
    {
        if(package)
        {
            $('#priceData').hide();
            $('#customer_div').show();
            $('#package').val(package);
            setTimeout(function() {
                 $('#priceData').show();
            }, 5000);
        }
        
    }

    function confirmPackage()
    {
        var package = $('#package').val();
        var mobile_no = $('#mobile_no').val();
        if(package && mobile_no)
        {
           $.ajax({
            type: "POST",
            url: '<?php echo base_url();?>home/confirmPackage', 
            data: {package:package,mobile_no:mobile_no},
            success : function(result){
              if(result)
              {
                 window.location.href= "<?php echo base_url();?>";
              }
            }
          });
        }
        
    }
</script>