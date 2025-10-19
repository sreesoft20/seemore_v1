
<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="Title" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta name="description" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information.">
    <meta name="keywords" content="Seemore, common search, local search, healthcare, hospitals, medicals, lab centers, wedding, beauty parlours, cabs , catering services,covering jwellery shops, marriage decorators, marriage halls,matiromony services,photography,construction,building material suppliers,electricians,painters,plumbers,political information, search services, local businesses, city yellow pages, indian search engine, online yellow pages" />
    <meta name="author" content="">
    <title>Seemore - Common Search Latest News, Healthcare, Wedding, Construction, Politics Information</title>
    <meta property="og:title" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta property="og:type" content="Website" />
    <meta property="og:url" content="https://www.seemore.in/" />
    <meta property="og:image" content="<?php echo base_url();?>assets/img/favicon.ico" />
    <meta property="og:description" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information." />
    <meta property="al:ios:url" content="seemore://" />
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/favicon.ico" >
    <link rel=icon type="image/ico" href="<?php echo base_url();?>assets/img/favicon.ico" />
    <link rel="canonical" href="http://www.seemore.in/finance" />
  </head>
    <?php $this->load->view('header');?>
  <body id="page-top">
     <section>  
        <section id="contact-h" class="bg-parallax">
          <div class="container">
            <div class="row">
              <div class="col-md-6">
                <div class="contact-h-cont">
                  <h3 class="cl-white">New Customer Details</h3><br>
                  <form>
                    <div class="form-group cl-white">
                      <label for="name">Category</label>
                      <select class="form-control" id="category" aria-describedby="category" onchange="getCategoryCities();">
                          <option value="">Select</option>
                          <optgroup label="Healthcare">
                              <option value="hospital">Hospitals</option>
                              <option value="medical">Medicals</option>
                              <option value="lab">Lab Centers</option>    
                          </optgroup>
                          <optgroup label="Construction">
                              <option value="building_material_suppliers">Building Material Suppliers</option>
                              <option value="electricians">Electricians</option>
                              <option value="painters">Painters</option>
                              <option value="plumbers">Plumbers</option>     
                          </optgroup>
                            <optgroup label="Wedding">
                                  <option value="beauty_parlours">Beauty Parlors</option>
                                  <option value="cabs">Cabs</option>
                                  <option value="catering_services">Catering Services</option>
                                  <option value="covering_jewellery_shops">Covering Jwellery Shops</option>
                                  <option value="marriage_decorators">Marriage Decorators</option>
                                  <option value="marriage_halls">Marriage Halls</option>
                                  <option value="matiromony_services">Matrimony Services</option>
                                  <option value="photography">Photography</option>
                            </optgroup>
                      </select>
                    </div>  
                    <div class="form-group cl-white">
                      <label for="name">City</label>
                      <input type="text" class="form-control" id="city" aria-describedby="city" placeholder="Enter City"> 
                    </div>  
                    <div class="form-group cl-white">
                      <label for="name">Name</label>
                      <input type="name" class="form-control" id="name" aria-describedby="name" placeholder="Enter Name"> 
                    </div>  
                    <div class="form-group cl-white">
                      <label for="contact_no">Contact No</label>
                      <input type="text" class="form-control" id="contact_no" aria-describedby="contact_no" placeholder="Enter Contact No"> 
                    </div>  
                    <div class="form-group cl-white">
                      <label for="address">Address</label>
                      <textarea class="form-control" id="address" rows="3"></textarea>
                    </div>  
                    <button class="btn btn-general btn-white" role="button" onclick="addCategoryDetails();"><i fa fa-right-arrow></i>SUBMIT</button>
                  </form>
                </div>
              </div>
            </div>
          </div>         
        </section> 
    </section>
  </body>
</html>
<script type="text/javascript">
    function addCategoryDetails()
    {
        var type = $('#category').val();
        alert(type);
        var city = $('#city').val();
        var search_city_val = replaceAll(city," ","-"); 
        var city_alias = search_city_val.toLowerCase();

        var name = $('#name').val();
        var contact_no = $('#contact_no').val();
        var address = $('#address').val();
        $('#city').val('');
        $.ajax({
              type: "POST",
              url: '<?php echo base_url();?>admin/addContactDetails', 
              data: {type:type,city:city,city_alias:city_alias,name:name,contact_no:contact_no,address:address},
              success : function(result){
                if(result == 1)
                {

                }
                else
                {
                    
                }
            }
        });
    }

    function getCategoryCities()
    {
        var type = $('#category').val();
        $('#city').val('');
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
                else if(type == 'medical')
                {
                  for(var i = 0; i < res.length; i++)
                  {
                     var item = {};
                    item[nameAttr] = res[i].med_city_name.trim();
                    item[aliasAttr] = btoa(res[i].med_city_alias).trim();
                    cityName.push(item);                  
                  }
                }

                  $('#city').typeahead({
                    source: cityName
                  });
              }
            });
    }
</script>