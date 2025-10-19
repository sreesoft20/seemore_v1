    
 <?php

$cond = array('status' => 1,'cat_id' => $cat_id);
$online_ads = $this->library->get_result('online_ads',$cond);

?>
  <?php if(isset($online_ads) && count($online_ads) > 0){
    ?>
  <section id="thought" class="text-center">
    <h3 class="mt-5">CURRENT ONLINE ADS</h3>
    <div id="thought-desc" class="row title-bar-thought owl-carousel owl-theme">
      <?php
     foreach ($online_ads as $val) {

      if($val['banner'] == '1.jpg')
      {
        $banner = 'ad_banner_view_1';
      }
      else if($val['banner'] == '2.PNG')
      {
        $banner = 'ad_banner_view_2';
      }
      else if($val['banner'] == '3.jpg')
      {
        $banner = 'ad_banner_view_3';
      }
      else if($val['banner'] == '5.webp')
      {
        $banner = 'ad_banner_view_4';
      }

      ?>  
      <div class="col-md-12">
        <p class="wow fadeInUp" data-wow-delay="0.2s"> 
            <div class="team-p2-cont text-center mt-3 <?php echo $banner;?>">
              <h3 class="bussiness_name"><?php echo $val['business_name'];?></h3>
              <h4 class="cat_city"><?php echo $val['cust_city_name'];?></h4>
              <p>
                <span  class="bussiness_address text-muted bold"><?php echo $val['business_address'];?></span><br>
                <span  class="bussiness_contact_no text-muted bold"><?php echo $val['business_contact_no'];?></span><br>
                <span  class="bussiness_email text-muted bold"><?php echo $val['business_email'];?></span><br>
                <span  class="bussiness_desc text-muted bold"><?php echo $val['business_desc'];?></span>
              </p> 
            </div>
        
      </p>
    </div>
  <?php }
  ?>
  </div>     
</section> 
  <?php
  } ?>

<!--====================================================
                      FOOTER
======================================================--> 
    <footer> 
        <div id="footer-s1" class="footer-s1">
          <div class="footer">
            <div class="container">
              <div class="row">
                <!-- About Us -->
                <div class="col-md-2 col-sm-4 ">
                  <div><img src="<?php echo base_url();?>assets/img/seemore_logo.jpeg" alt="Seemore, Common Search Portal" class="img-fluid" height="50" width="208"></div>
                  <ul class="list-unstyled comp-desc-f">
                     <li><p align="justify">SeeMore is one of the best informative website. We provides Latest News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information.</p></li> 
                  </ul><br> 
                </div>
                <!-- End About Us -->

                <!-- Recent News -->
                <!-- <div class="col-md-2 col-sm-4 ">
                  <div class="heading-footer"><h4>Seemore</h4></div>
                  <ul class="list-unstyled link-list">
                    <li><a href="<?php echo base_url();?>healthcare">Healthcare</a><i class="fa fa-angle-right"></i></li> 
                    <li><a href="<?php echo base_url();?>wedding">Wedding</a><i class="fa fa-angle-right"></i></li> 
                    <li><a href="<?php echo base_url();?>construction">Construction</a><i class="fa fa-angle-right"></i></li> 
                    <li><a href="<?php echo base_url();?>politics">Politics</a><i class="fa fa-angle-right"></i></li> 
                    <li><a href="<?php echo base_url();?>news-list">News</a><i class="fa fa-angle-right"></i></li> 
                    <li><a href="<?php echo base_url();?>finance">Finance</a><i class="fa fa-angle-right"></i></li> 
                  </ul>
                </div> -->

                <div class="col-md-3 col-sm-4 ">
                  <div class="heading-footer"><h4>Healthcare</h4></div>
                  <ul class="list-unstyled link-list">
                    <li><a href="<?php echo base_url();?>hospitals">Hospitals</a><i class="fa fa-angle-right"></i></li> 
                    <li><a href="<?php echo base_url();?>medicals">Medicals</a><i class="fa fa-angle-right"></i></li> 
                    <li><a href="<?php echo base_url();?>lab-centers">Lab Centers</a><i class="fa fa-angle-right"></i></li> 
                  </ul>
                </div>

                <div class="col-md-3 col-sm-4 ">
                  <div class="heading-footer"><h4>Wedding</h4></div>
                  <ul class="list-unstyled link-list">
                    <li><a href="<?php echo base_url();?>beauty-parlour">Beauty Parlors</a><i class="fa fa-angle-right"></i></li> 
                    <li><a href="<?php echo base_url();?>cabs">Cabs</a><i class="fa fa-angle-right"></i></li> 
                    <li><a href="<?php echo base_url();?>catering-services">Catering Services</a><i class="fa fa-angle-right"></i></li> 
                    <li><a href="<?php echo base_url();?>covering-jewellery-shops">Covering Shops</a><i class="fa fa-angle-right"></i></li> 
                    <li><a href="<?php echo base_url();?>marriage-decorators">Marriage Decorators</a><i class="fa fa-angle-right"></i></li> 
                    <li><a href="<?php echo base_url();?>marriage-halls">Marriage Halls</a><i class="fa fa-angle-right"></i></li> 
                  </ul>
                </div>

                <div class="col-md-3 col-sm-4 ">
                  <div class="heading-footer"><h4>Construction</h4></div>
                  <ul class="list-unstyled link-list">
                    <li><a href="<?php echo base_url();?>building_material_suppliers">Material Suppliers</a><i class="fa fa-angle-right"></i></li> 
                    <li><a href="<?php echo base_url();?>electricians">Electricians</a><i class="fa fa-angle-right"></i></li> 
                    <li><a href="<?php echo base_url();?>painters">Painters</a><i class="fa fa-angle-right"></i></li> 
                    <li><a href="<?php echo base_url();?>plumbers">Plumbers</a><i class="fa fa-angle-right"></i></li> 
                  </ul>
                </div>

                <!-- End Recent list -->


                <!-- Latest Tweets -->
                <div class="col-md-1 col-sm-4">
                  <div class="heading-footer"><h4>Contact</h4></div>
                   <ul class="list-unstyled link-list">
                    <li><a href="<?php echo base_url();?>sitemap">Sitemaps</a><i class="fa fa-angle-right"></i></li> 
                  </ul>
                  <address class="address-details-f">
                   <!--  80, Nalmeyppar Nagar <br>
                    Tirunelveli, TamilNadu <br>
                    Phone: 960 056 3280 <br> -->
                     <ul class="list-unstyled link-list">
                      <li>
                        <a href="mailto:info@sreesoft.in">info@seemore.in</a>
                      </li>
                    </ul>

                  </address>  
                  <ul class="list-inline social-icon-f top-data">
                    <li><a href="https://www.facebook.com/seemorewebsite/" target="_empty"><i class="fa top-social fa-facebook"></i></a></li>
                    <li><a href="#" target="_empty"><i class="fa top-social fa-twitter"></i></a></li>
                    <li><a href="#" target="_empty"><i class="fa top-social fa-google-plus"></i></a></li> 
                  </ul>
                </div>
                <!-- End Latest Tweets -->
              </div>
            </div><!--/container -->
          </div> 
        </div>

        <div id="footer-bottom">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div id="footer-copyrights">
                            <p>Copyrights &copy; 2025 All Rights Reserved by SeeMore.</p>
                        </div>
                    </div> 
                </div>
            </div>
        </div>
        <!-- <a href="#home" id="back-to-top" class="btn btn-sm btn-green btn-back-to-top smooth-scrolls hidden-sm hidden-xs" title="home" role="button">
            <i class="fa fa-angle-up"></i>
        </a> -->
    </footer>

    <!--Global JavaScript -->
    <script src="<?php echo Base_path;?>assets/js/jquery/jquery.min.js"></script>
    <script src="<?php echo Base_path;?>assets/js/popper/popper.min.js"></script>
    <script src="<?php echo Base_path;?>assets/js/bootstrap/bootstrap.min.js"></script>
    <script src="<?php echo Base_path;?>assets/js/wow/wow.min.js"></script>
    <script src="<?php echo Base_path;?>assets/js/owl-carousel/owl.carousel.min.js"></script>

    <!-- Plugin JavaScript -->
    <script src="<?php echo Base_path;?>assets/js/jquery-easing/jquery.easing.min.js"></script> 
    <script src="<?php echo Base_path;?>assets/js/custom.js"></script> 
    <script src="<?php echo Base_path;?>assets/js/mobiscroll.jquery.min.js"></script>
    <!--<script src="<?php echo Base_path;?>assets/js/semantic.min.js"></script> -->
    <script src="<?php echo Base_path;?>assets/js/moment.min.js"></script> 
    
    <script type="text/javascript" src="<?php echo Base_path;?>assets/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="<?php echo Base_path;?>assets/js/dataTables.rowReorder.min.js"></script>
    <script type="text/javascript" src="<?php echo Base_path;?>assets/js/dataTables.responsive.min.js"></script>
    <script type="text/javascript" src="<?php echo Base_path;?>assets/js/toastr.min.js"></script> 

    <amp-auto-ads type="adsense" data-ad-client="ca-pub-9219116173848819">
    </amp-auto-ads>
    <script src="<?php echo Base_path;?>assets/js/jquery.typeahead.min.js"></script>

    <script type="text/javascript">
      $( document ).ready(function() {
        //getLocation();

       // $('select').select2({ width: '100%', placeholder: "Select an Option", allowClear: true });


      });
      var typeaheadData = ['alpha', 'allpha2', 'alpha3', 'bravo', 'charlie', 'delta', 'epsilon', 'gamma', 'zulu'];

      jQuery(document).ready(function() {
        $('#search_city').typeahead({
          source: typeaheadData
        });
      });

      function photo_gallery(id)
      {
        for(i = 1; i < 5; i++)
        {
          if(id == i)
          {
            $('#pic-'+id).removeClass('tab-pane'); 
            $('#pic-'+id).addClass('tab-pane active');  
            $('#pic-'+id).attr('aria-expanded','true');
          }
          else
          {
            $('#pic-'+id).removeClass('tab-pane active'); 
            $('#pic-'+id).addClass('tab-pane'); 
            $('#pic-'+id).attr('aria-expanded','false');
          }
          
        }

      }

    function citySearch(eve)
    {
      $('.current_cities').show();
      $("#no_data").hide();
      var key = $("#citySearch").val();
      var search_key = new RegExp(key,'i');
      var count = $('.cities').length;
      var i = 0;
      var value = '';
      console.log(search_key);
      for(i=0; i<count;i++)
      {
        value = $('.cities:eq('+i+')').text();
        var position = value.search(search_key);
        if(position !== -1)
        {
          $('#cities_'+i).show();
        }
        else
        {
          $('#cities_'+i).hide();
        }
      }

      if($(".cities:visible").length == 0)
      {
        $("#no_data").show();
      }
    }

    function commonCitySearch(eve)
    {
      $('.current_cities').show();
      $("#no_data").hide();
      var key = $("#commonCitySearch").val();
      var search_key = new RegExp(key,'i');
      var count = $('.common_cities').length;
      var i = 0;
      var value = '';
      console.log(search_key);
      for(i=0; i<count;i++)
      {
        value = $('.common_cities:eq('+i+')').text();
        var position = value.search(search_key);
        if(position !== -1)
        {
          $('#common_cities_'+i).show();
        }
        else
        {
          $('#common_cities_'+i).hide();
        }
      }

      if($(".common_cities:visible").length == 0)
      {
        $("#no_common_data").show();
      }
    }

    function commonCitySearchSection()
    {
      $('#commonCitySearchSection').show();
    }


    function currentLocation(city_alias=null,category='')
    {
      $.ajax({
            type: "POST",
            url: '<?php echo base_url();?>home/currentLocation', 
            data: {city_alias:city_alias},
            success : function(result){
              if(category != '')
              {
                 window.location.href= "<?php echo base_url();?>"+category+"-list-in-"+city_alias;
              }
              else
              {
               // location.reload();
                 window.location.href= "<?php echo base_url();?>";
              }
            }
          });
    }

    function storeNotes(category,category_id)
    {
      // var mobile_no = $('#mobile_no').val();

      // if(mobile_no != '')
      // {
        $.ajax({
              type: "POST",
              url: '<?php echo base_url();?>home/storeNotes', 
              data: {category:category,category_id:category_id},
              success : function(result){
                $('#'+category+'_notes_'+category_id).removeClass('btn-primary');
                $('#'+category+'_notes_'+category_id).addClass('btn-dark');
                $('#'+category+'_notes_'+category_id).html("<i class='fa fa-check'></i> Noted");
                $('#'+category+'_notes_'+category_id).attr("onclick", "").unbind("click");
                var total_notes_count_value = $('#total_notes_count_value').val();
                var total_notes_count = parseInt(total_notes_count_value)+1;

                $('#total_notes_count_mobile').html(total_notes_count);
                $('#total_notes_count').html(total_notes_count);
                
                

               
              }
            });
      // }
      var str = category;
      str = str.toLowerCase().replace(/\b[a-z]/g, function(letter) {
          return letter.toUpperCase();
      });
       toastr.options.positionClass = "toast-top-left";
       toastr.options.preventDuplicates = false;
       toastr.error('Save this '+str+' Contact as Notes and Download !');


       $('#total_notes_count').removeClass('bg-info');
       $('#total_notes_count').addClass('bg-danger');
       $('#total_notes_count_mobile').removeClass('bg-info');
       $('#total_notes_count_mobile').addClass('bg-danger');

       $('.search-btn').addClass('selectedNotes');

       $('html, body').scrollTop(0).show();
      
       setTimeout(function() {
           $('.search-open').show();
           location.reload();
           $('#total_notes_count_mobile').removeClass('bg-danger');
           $('#total_notes_count_mobile').addClass('bg-info');
           $('#total_notes_count').removeClass('bg-danger');
           $('#total_notes_count').addClass('bg-info');
           $('.search-btn').removeClass('selectedNotes');
           
        }, 4000);

    }

    function showNotes()
    {
      var total_notes_count_value = $('#total_notes_count_value').val();
      if(total_notes_count_value == 0)
      {
        toastr.error('Please Choose Your Notes and Click Here !');
      }
      else
      {
         window.location.href= "<?php echo base_url();?>"+"preview-download";
      }
      
    }

    function cityModel(type)
    {
     
      $('#city-modal').modal('show');
       $.ajax({
              type: "POST",
              url: '<?php echo base_url();?>home/category_cities', 
              data: {type:type},
              success : function(result){
                var res = JSON.parse(result);

                 var cityNames = [];
                 var cityName = [];
                 var cityAlias = [];

                 var nameAttr = 'name';
                 var aliasAttr = 'alias';
               
                

                if(type == 'hospital')
                {
                  for(var i = 0; i < res.length; i++)
                  {
                     var item = {};
                    item[nameAttr] = res[i].hospital_city_name.trim();
                    item[aliasAttr] = btoa(res[i].hospital_city_alias).trim();
                    cityName.push(item);                  
                  }
                }
                else if(type == 'lab' || type == 'photography' || type == 'covering_jewellery_shops' || type == 'marriage_decorators' || type == 'catering_services' || type == 'beauty_parlours' || type == 'marriage_halls' || type == 'matiromony_services' || type == 'building_material_suppliers' || type == 'painters')
                {
                  for(var i = 0; i < res.length; i++)
                  {
                     var item = {};
                    item[nameAttr] = res[i].city_name.trim();
                    item[aliasAttr] = btoa(res[i].city_alias).trim();
                    cityName.push(item);                  
                  }
                }
                else if(type == 'cabs')
                {
                  for(var i = 0; i < res.length; i++)
                  {
                     var item = {};
                    item[nameAttr] = res[i].cab_city_name.trim();
                    item[aliasAttr] = btoa(res[i].cab_city_alias).trim();
                    cityName.push(item);                  
                  }
                }
                else if(type == 'electricians')
                {
                  for(var i = 0; i < res.length; i++)
                  {
                     var item = {};
                    item[nameAttr] = res[i].elect_city_name.trim();
                    item[aliasAttr] = btoa(res[i].elect_city_alias).trim();
                    cityName.push(item);                  
                  }
                }
                else if(type == 'plumbers')
                {
                  for(var i = 0; i < res.length; i++)
                  {
                     var item = {};
                    item[nameAttr] = res[i].plumb_city_name.trim();
                    item[aliasAttr] = btoa(res[i].plumb_city_alias).trim();
                    cityName.push(item);                  
                  }
                }
                
                console.log(cityName);
                
                  $('#search_city').typeahead({
                    source: cityName
                  });
              }
            });
       $('#category_type').val(type);
    }

     // var typeaheadData = ['alpha', 'allpha2', 'alpha3', 'bravo', 'charlie', 'delta', 'epsilon', 'gamma', 'zulu']

     //  jQuery(document).ready(function() {
     //    $('#search_city').typeahead({
     //      source: typeaheadData
     //    });
     //  });

    function newsModel(id)
    {
      var news_id = id;
      $('#news-modal').modal('show');
       $.ajax({
              type: "POST",
              url: '<?php echo base_url();?>home/news_view', 
              data: {news_id:news_id},
              success : function(result){
                // var res = JSON.parse(result);
                $('#news_detail').html(result);
              }
            });
    }

   
    function city_category_list()
    {
      var category_type = $('#category_type').val();
      var search_city = $('#search_city').val();
      var search_city_val = replaceAll(search_city," ","-"); 
      var city_val = search_city_val.toLowerCase();

      if(category_type == 'hospital' || category_type == 'photography' || category_type == 'electricians' || category_type == 'painters' || category_type == 'plumbers')
      {
        window.location.href= "<?php echo base_url();?>"+category_type+"-list-in-"+city_val;
      }
      else if(category_type == 'lab')
      {
        window.location.href= "<?php echo base_url();?>lab-centers-list-in-"+city_val;
      }
      else if(category_type == 'covering_jewellery_shops')
      {
        window.location.href= "<?php echo base_url();?>covering-jewellery-shops-list-in-"+city_val;
      }
      else if(category_type == 'marriage_decorators')
      {
        window.location.href= "<?php echo base_url();?>marriage-decorators-list-in-"+city_val;
      }
      else if(category_type == 'catering_services')
      {
        window.location.href= "<?php echo base_url();?>catering-services-list-in-"+city_val;
      }
      else if(category_type == 'beauty_parlours')
      {
        window.location.href= "<?php echo base_url();?>beauty-parlour-list-in-"+city_val;
      }
      else if(category_type == 'marriage_halls')
      {
        window.location.href= "<?php echo base_url();?>marriage-halls-list-in-"+city_val;
      }
      else if(category_type == 'matiromony_services')
      {
        window.location.href= "<?php echo base_url();?>matiromony-services-list-in-"+city_val;
      }
      else if(category_type == 'cabs')
      {
        window.location.href= "<?php echo base_url();?>cabs-in-"+city_val;
      }
      else if(category_type == 'building_material_suppliers')
      {
        window.location.href= "<?php echo base_url();?>building-material-suppliers-list-in-"+city_val;
      }
      

      $('#search_city').val('');

    }
    function replaceAll(str, find, replace) 
    {
      var escapedFind=find.replace(/([.*+?^=!:${}()|\[\]\/\\])/g, "\\$1");
      return str.replace(new RegExp(escapedFind, 'g'), replace);
    }

    </script>

<script type="text/javascript">
//   $(document).ready(function() {
//         var table = $('#myTable').DataTable( {
//             bPaginate: true,
//             bLengthChange: false,
//             bFilter: true,
//             bInfo: false,
//             bAutoWidth: true,
//             rowReorder: {
//                 selector: 'td:nth-child(2)'
//             },
//             responsive: true
//         } );
        
//          var table1 = $('.myTable').DataTable( {
//             rowReorder: {
//                 selector: 'td:nth-child(2)'
//             },
//             bPaginate: true,
//             bLengthChange: false,
//             bFilter: true,
//             bInfo: false,
//             bAutoWidth: true,
//             responsive: true
//         } );
//     } );
 

</script>
<script type="text/javascript">
  function marriage_halls_more_section()
  {
    $('#more_marriage_halls').hide();
    $('#marriage_halls_section').hide();
    $('#marriage_halls_more_section').show();
  }

  function matiromony_more_section()
  {
    $('#more_matiromony').hide();
    $('#matiromony_section').hide();
    $('#matiromony_more_section').show();
  }
</script>

<script type="text/javascript">
  function hospital_more_section()
  {
    $('#more_hospital').hide();
    $('#hospital_section').hide();
    $('#hospital_more_section').show();
  }

  function medical_more_section()
  {
    $('#more_medical').hide();
    $('#medical_section').hide();
    $('#medical_more_section').show();
  }

  function lab_more_section()
  {
    $('#more_lab').hide();
    $('#lab_section').hide();
    $('#lab_more_section').show();
  }

  function customer_request()
  {
    $('#customer_request_section').show();
  }

  function closeDetails()
  {
    $('#customer_request_section').hide();
  }

  function customer_request_add()
  {
    toastr.options.positionClass = "toast-bottom-right";
    toastr.options.preventDuplicates = false;

    var cat_id = $('#cust_category_id').val();
    var cust_city_name = $('#cust_city_name').val();
    var cust_city_alias = $('#cust_city_alias').val();

    var cust_name = $('#cust_name_'+cat_id).val();
    var cust_email = $('#cust_email_'+cat_id).val();
    var cust_mob_no = $('#cust_mob_no_'+cat_id).val();
    var cust_address = $('#cust_address_'+cat_id).val();
    var enquiry_desc = $('#enquiry_desc_'+cat_id).val();

    if(cust_name == '')
    {
      toastr.error('Please Enter Valid Name');
    }
    else if(cust_mob_no == '')
    {
      toastr.error('Please Enter Valid Mobile No');
    }
    else if(enquiry_desc == '')
    {
      toastr.error('Please Enter Valid Message');
    }
    else
    {
         $.ajax({
          type: "POST",
          url: '<?php echo base_url();?>home/customer_request_register', 
          data: {cust_name:cust_name,cust_email:cust_email,cust_mob_no:cust_mob_no,enquiry_desc:enquiry_desc,cust_address:cust_address,cat_id:cat_id,cust_city_name:cust_city_name,cust_city_alias:cust_city_alias},
          success : function(result){
              var res = result.split('|');
              if(res[0] > 0)
              {
                  $.ajax({
                  type: "POST",
                  url: '<?php echo base_url();?>home/add_online_ads', 
                  data: {cust_name:cust_name,cust_email:cust_email,cust_mob_no:cust_mob_no,enquiry_desc:enquiry_desc,cust_address:cust_address,cat_id:cat_id,cust_city_name:cust_city_name,cust_city_alias:cust_city_alias},
                  success : function(result){
                      var res = result.split('|');
                      if(res[0] > 0)
                      {

                        $('#ad_section').show();
                        $('.bussiness_name').html(cust_name);
                        $('.bussiness_address').html(cust_address);
                        $('.bussiness_contact_no').html(cust_mob_no);
                        $('.bussiness_email').html(cust_email);
                        $('.bussiness_desc').html(enquiry_desc);

                        $('#last_ad').val(res[1]);

                        toastr.success('Thanks For your Request. Will contact you soon.');
                        $('#cust_name_'+cat_id).val('');
                        $('#cust_email_'+cat_id).val('');
                        $('#cust_mob_no_'+cat_id).val('');
                        $('#enquiry_desc_'+cat_id).val('');
                        $('#cust_address_'+cat_id).val('');
                        $('#customer_request_section').hide();
                        
                      }
                      else
                      {
                        toastr.error(res[1]);
                      }
                  }
                });
                
              }
              else
              {
                toastr.error(res[1]);
              }
          }
        });
    }

   
  }

  function chooseAd(id)
  {
    var last_ad = $('#last_ad').val();

    if (confirm("Confirm Your Ad ? ") == true) {
        $.ajax({
          type: "POST",
          url: '<?php echo base_url();?>home/update_online_ads', 
          data: {last_ad:last_ad,banner_id:id},
          success : function(result){
             window.location.href= "<?php echo base_url();?>online-ads-in-tamilnadu";
          }
        });
    }

  
  }


  $(document).ready(function(){
    $("iframe").on("load", function(){
        $(this).contents().on("click", function(){
            $('#customer_request_section').show();
        });
    });
});

function cityWiseBanks(city_alias=null,category='')
{
  var current_category = $('#current_category').val();
  window.location.href= "<?php echo base_url();?>banks/"+category+"-in-"+city_alias;
}

function shareNotes()
{
  var bank = $('#bank').val();
  var branch = $('#branch').val();
  var branch_code = $('#branch_code').val();
  var ifsc = $('#ifsc').val();
  var bank_address = $('#bank_address').val();
  var mobile_no = $('#mobile_no').val();

  if(mobile_no != '')
  {

    var url = "https://wa.me/91 "+mobile_no+"?text="+"*Bank Name :* "+bank+"%0a"+"*Branch :* "+branch+"%0a"+"*Branch Code :* "+branch_code+"%0a"+"*IFSC Code :* "+ifsc+"%0a"+"*Address :* "+bank_address;

    window.open(url,'_blank').focus();  
  }
  else
  {
    alert('Please Enter Valid WhatsApp Mobile No ');
  }
}

function bankCitySearch(eve)
{
  $('.cities_search').show();
  $("#no_data").hide();
  var key = $("#bankCitySearch").val();
  var search_key = new RegExp(key,'i');
  var count = $('.bank_cities').length;
  var i = 0;
  var value = '';
  console.log(search_key);
  for(i=0; i<count;i++)
  {
    value = $('.bank_cities:eq('+i+')').text();
    var position = value.search(search_key);
    if(position !== -1)
    {
      $('#bank_cities_'+i).show();
    }
    else
    {
      $('#bank_cities_'+i).hide();
    }
  }

  if($(".bank_cities:visible").length == 0)
  {
    $("#no_data").show();
  }
}

function currentSchoolLocation(city_alias=null,category='',typeVal='')
{

  var city = '';
  var sub_city = '';
  var current_category = $('#current_category').val();
  var city = '<?php echo $city_alias;?>';
  var sub_city = '<?php echo $sub_city_alias;?>';
  var taluk_alias = '<?php echo $taluk_alias;?>';
 

  $.ajax({
        type: "POST",
        url: '<?php echo base_url();?>home/currentLocation', 
        data: {city_alias:city_alias},
        success : function(result){
          if(current_category != '')
          {
             window.location.href= "<?php echo base_url();?>"+current_category;
          }
          else
          {
            if(typeVal == 'city')
            {
              window.location.href= "<?php echo base_url();?>"+category+"-list-in-"+city_alias;
            }
            else if(typeVal == 'sub_city')
            {
              window.location.href= "<?php echo base_url();?>"+category+"-list-in-"+city+"/"+city_alias;
            }
            else if(typeVal == 'taluk')
            {
              window.location.href= "<?php echo base_url();?>"+category+"-list-in-"+city+"/"+sub_city+"/"+city_alias;
            }
            else if(typeVal == 'schools')
            {
              window.location.href= "<?php echo base_url();?>"+category+"-list-in-"+city+"/"+sub_city+"/"+city_alias+"/"+taluk_alias;
            }
            else
            {
              window.location.href= "<?php echo base_url();?>";
              //location.reload();
            }
          }
        }
      });
}

function shareNotes()
{
  var bank = $('#bank').val();
  var branch = $('#branch').val();
  var branch_code = $('#branch_code').val();
  var ifsc = $('#ifsc').val();
  var bank_address = $('#bank_address').val();
  var mobile_no = $('#mobile_no').val();
  var cat_id = $('#cat_id').val();
  var cat_ref_id = $('#cat_ref_id').val();
  var view_url = $('#view_url').val();

  if(mobile_no != '')
  {
    if(mobile_no.length == 10)
    {

      var url = "https://wa.me/91 "+mobile_no+"?text="+"*Bank Name :* "+bank+"%0a"+"*Branch :* "+branch+"%0a"+"*Branch Code :* "+branch_code+"%0a"+"*IFSC Code :* "+ifsc+"%0a"+"*Address :* "+bank_address;

      window.open(url,'_blank').focus();  


      $.ajax({
          type: "POST",
          url: '<?php echo base_url();?>home/whatsappMessage', 
          data: {cat_id:cat_id,cat_ref_id:cat_ref_id,mobile_no:mobile_no,view_url:view_url},
          success : function(result){
              return true;
          }
        });
    }
    else
    {
      alert('Please Enter Valid Mobile No');
    }

  }
  else
  {
    alert('Please Enter Valid WhatsApp Mobile No ');
  }
}


$('.radio').click(function() {
  if($('#radio2').is(':checked')) 
  {
    $('#other_section').show();

  }
  else
  {
    $('#other_section').hide();
  }
});

function shareCategoryNotes()
{
  var category_title_val = $('#category_title_val').val();
  var category_address_val = $('#category_address_val').val();
  var category_contact_val = $('#category_contact_val').val();
  var category_city_name_val = $('#category_city_name_val').val();
  var from_mobile_no = $('#from_mobile_no').val();
  var to_mobile_no = $('#to_mobile_no').val();
   var cat_id = $('#cat_id').val();
  var cat_ref_id = $('#cat_ref_id').val();
  var view_url = $('#view_url').val();
  if($('#radio2').is(':checked')) 
  {
    $('#other_section').show();
    var mobile_no = to_mobile_no;
  }
  else
  {
    $('#other_section').hide();
    var mobile_no = from_mobile_no;
  }

  if(mobile_no != '')
  {
    if(mobile_no.length == 10)
    {

      var url = "https://wa.me/91 "+mobile_no+"?text="+"*Name :* "+category_title_val+"%0a"+"*Address :* "+category_address_val+"%0a"+"*Contact :* "+category_contact_val+"%0a"+"*City :* "+category_city_name_val+"%0a"+"*LINK :* "+view_url;

      window.open(url,'_blank').focus();  


      $.ajax({
          type: "POST",
          url: '<?php echo base_url();?>home/whatsappMessage', 
          data: {cat_id:cat_id,cat_ref_id:cat_ref_id,from_mobile_no:from_mobile_no,to_mobile_no:to_mobile_no,view_url:view_url},
          success : function(result){
              return true;
          }
        });
    }
    else
    {
      alert('Please Enter Valid Mobile No');
    }

  }
  else
  {
    alert('Please Enter Valid WhatsApp Mobile No ');
  }
}
</script>

 <?php 
 
    //$ipl_matches = $this->library->ipl_matches();
    
    $ipl_matches = array();
    
    if(isset($ipl_matches))
          {
              $today_count = 0;
            foreach ($ipl_matches as $key => $value) {
                
                $isToday = date('Ymd') == date('Ymd', strtotime($value['start_date_time']));
              
                if($isToday == 1)
                {
                    $today_count++;
                ?>
                
                <?php
                }
            }
          }
          
          if($today_count == 1)
          {
              $live_time = 19;
          }
          else if($today_count == 2)
          {
             $live_time = 15; 
          }
         
            ?>
          
          <?php
          if($live_time == 15 || $live_time == 19 )
         {
              if(date('Hi') < 2330){
              ?>
              
            <script>
                
                $(document).ready(function () {
                 setInterval(function() {
                    $.ajax({
                        dataType: "json",
                        url: "https://www.seemore.in/crone/live_ipl_data",
                        success: function(result){
                            console.log(result);
                            //$('#live_score').html(result);
                            if(result.team_1_score == '')
                            {
                                var team_1_score_val = 0;
                            }
                            else
                            {
                                var team_1_score_val = result.team_1_score;
                            }
                            if(result.team_2_score == '')
                            {
                                var team_2_score_val = 0;
                            }
                            else
                            {
                                var team_2_score_val = result.team_2_score;
                            }
                            
                            if(result.team_1_wickets == '')
                            {
                                var team_1_wickets = 0;
                            }
                            else
                            {
                                var team_1_wickets = result.team_1_wickets;
                            }
                            if(result.team_2_wickets == '')
                            {
                                var team_2_wickets = 0;
                            }
                            else
                            {
                                var team_2_wickets = result.team_2_wickets;
                            }
                            
                            var team_1_score = team_1_score_val+' / '+team_1_wickets;
                            var team_2_score = team_2_score_val+' / '+team_2_wickets;
                            var ball_by_ball_score = result.ball_by_ball;
                            if(team_1_score == 'null / null')
                            {
                               
                                $('#team_1_score').html('<br>');
                            }
                            else
                            {
                                $('#team_1_score').html(team_1_score);
                            }
                           
                            if(team_2_score == 'null / null')
                            {
                                 $('#team_2_score').html('<br>');
                            }
                            else
                            {
                                $('#team_2_score').html(team_2_score);
                            }
            
                            $('#ball_by_ball_score').html(ball_by_ball_score);
                            var summary = result.summary;
                            var comment = result.comment;
                            console.log('summary: '+summary);
                            if(summary == 6)
                            {
                                $("#score_image").show();
                                $("#score_image").attr("src","https://www.seemore.in/assets/img/seemore_logo.jpeg");
                            }
                            else if(summary == 4)
                            {
                                $("#score_image").show();
                                $("#score_image").attr("src","https://www.seemore.in/assets/img/seemore_logo.jpeg");
                            }
                            else if(summary == 0)
                            {
                                $("#score_image").show();
                                $("#score_image").attr("src","https://www.seemore.in/assets/img/seemore_logo.jpeg");
                            }
                            else if(summary == 1)
                            {
                                $("#score_image").show();
                                $("#score_image").attr("src","https://www.seemore.in/assets/img/seemore_logo.jpeg");
                            }
                            else if(summary == 2)
                            {
                                $("#score_image").show();
                                $("#score_image").attr("src","https://www.seemore.in/assets/img/seemore_logo.jpeg");
                            }
                            else if(summary == 3)
                            {
                                $("#score_image").show();
                                $("#score_image").attr("src","https://www.seemore.in/assets/img/seemore_logo.jpeg");
                            }
                            else if(summary == 'wd')
                            {
                                $("#score_image").show();
                                $("#score_image").attr("src","https://www.seemore.in/assets/img/seemore_logo.jpeg");
                            }
                            else if(summary == 'nb')
                            {
                                $("#score_image").show();
                                $("#score_image").attr("src","https://www.seemore.in/assets/img/seemore_logo.jpeg");
                            }
                            else if(summary == 'W' || summary == 'w')
                            {
                                $("#score_image").show();
                                $("#score_image").attr("src","https://www.seemore.in/assets/img/seemore_logo.jpeg");
                            }
                            else
                            {
                                if(comment.indexOf("win by") > 0)
                                {
                                    $("#score_summary").html(comment);
                                    $("#score_image").hide();
                                    $('#ball_by_ball_score').hide();
                               
                                }
                                else
                                {
                                    console.log('summary:'+summary);
                                     $("#score_image").hide();
                                     $("#score_summary").html(summary);
                                    
                                }
                            }
                            
                        }
                    });
                    console.log('test');
                 }, 5000);
                
            });
            
            function ChangeCity()
            {
              $('#commonCitySearchSection').show();
            }

            </script>

 <?php  }
} 

?>