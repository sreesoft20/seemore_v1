
<!DOCTYPE html>
<html lang="en">

  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="Title" content="<?php echo $medical['medical_name'];?> - Medicals -  Medicals in <?php echo $medical['med_city_name'];?> - Seemore" />
    <meta name="description" content="<?php echo $medical['medical_name'];?>, Medicals in <?php echo $medical['med_city_name'];?>.  View  Contact Number, Ratings & Reviews, Clinic Address.">
    <meta name="keywords" content="<?php echo $medical['medical_name'];?> <?php echo $medical['med_city_name'];?>, Contact number, Phone number, Address, Map, <?php echo $medical['medical_name'];?> <?php echo $medical['med_city_name'];?>,Medical near me" />
    <meta name="author" content="">
    <title><?php echo $medical['medical_name'];?> - Medicals -  Medicals in <?php echo $medical['med_city_name'];?> - Seemore</title>
    <meta property="og:title" content="<?php echo $medical['medical_name'];?> - Medicals -  Medicals in <?php echo $medical['med_city_name'];?> - Seemore" />
    <meta property="og:type" content="Website" />
    <meta property="og:url" content="https://www.seemore.in/" />
    <meta property="og:image" content="<?php echo base_url();?>assets/img/favicon.ico" />
    <meta property="og:description" content="<?php echo $medical['medical_name'];?>, Medicals in <?php echo $medical['med_city_name'];?>.  View  Contact Number, Ratings & Reviews, Clinic Address." />
    <meta property="al:ios:url" content="seemore://" />
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/favicon.ico" >
    <link rel=icon type="image/ico" href="<?php echo base_url();?>assets/img/favicon.ico" />
     <?php $medical_alias = preg_replace('/[^\p{L}\p{N}\s]/u', '', $medical['medical_name']);?>
    <link rel="canonical" href="https://www.seemore.in/<?php echo $medical['medical_id'];?>-<?php echo strtolower(str_replace(' ','-',$medical_alias));?>-medical-in-<?php echo $medical['med_city_alias'];?>" />
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-86333015-3"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    
      gtag('config', 'UA-86333015-3');
    </script>
    
  <style type="text/css">
   @import url('https://fonts.googleapis.com/css?family=Open+Sans:400,600,700');
@import url('https://netdna.bootstrapcdn.com/font-awesome/4.1.0/css/font-awesome.css');

#tsum-tabs label[for*='1']:before { content: '\f0f8'; }
#tsum-tabs label[for*='2']:before { content: '\f0fa'; }
#tsum-tabs label[for*='3']:before { content: '\f0f0'; }
#tsum-tabs label[for*='4']:before { content: '\f1a9'; }

#tsum-tabs label:hover {
  color: #888;
  cursor: pointer;
}

#tsum-tabs input:checked + label {
  color: #555;
  border: 1px solid #ddd;
  border-top: 2px solid orange;
  border-bottom: 1px solid #fff;
  /*font-size: large;*/
}

#tsum-tabs #tab1:checked ~ #hospital_section,
#tsum-tabs #tab2:checked ~ #medical_section,
#tsum-tabs #tab3:checked ~ #lab_section,
#tsum-tabs #tab4:checked ~ #content4 {
  display: block;
}

@media screen and (max-width: 650px) {
  #tsum-tabs label {
    font-size: 0;
  }
  #tsum-tabs label:before {
    margin: 0;
    font-size: 18px;
  }
}

@media screen and (max-width: 400px) {
  #tsum-tabs label {
    padding: 15px;
  }
}
  </style>
  </head>
    <?php $this->load->view('header');?>
  <body id="page-top">
    <div id="home-p" class="home-p medical_banner text-center">
      <div class="container">
        <h1 class="wow fadeInUp" data-wow-delay="0.1s"><?php echo $medical['medical_name'];?></h1>
        <p>See more</p>
      </div>
    </div> 
    <section id="single-news-p1" class="single-news-p1">
      <div class="container">
         <?php $this->load->view('home/breadcrumb');?>
        <div class="row">
          <div class="col-md-12">
            <div class="single-news-p1-cont" style="margin-bottom: 30px; box-shadow: 1px 1px 1px rgba(0,0,0,0.1);">
              <div class="single-news-desc m-0 pt-1 pb-0 px-0">
                <div class="row">
                  <div class="col-md-8">
                    <h3><?php echo $medical['medical_name'];?></h3>
                    <ul class="list-inline">
                      <li><?php echo $medical['med_city_name'];?></li>
                      <?php 
                       $noted_medicals = ltrim($this->session->userdata('medicals'), ','); 
                      ?>
                    </ul>
                  </div>
                  <div class="col-md-4">
                    <?php
                      if(strpos($noted_medicals, $medical['medical_id']) !== false)
                      {
                        ?>
                        <button class="btn btn-md btn-dark float-right"><i class="fa fa-check"></i> Noted</button>
                        <?php
                      }
                      else
                      {
                        ?>
                        <button class="custom-btn btn-11 float-right" id="medicals_notes_<?php echo $medical['medical_id'];?>" onclick="storeNotes('medicals','<?php echo $medical['medical_id'];?>');"><b>Save </b>Contact as <b>Notes</b></button>
                        <?php
                      }
                    ?>
                    
                  </div>  
                   <div class="modal fade" id="notes-modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header float-right" align="center">
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span class="fa fa-times" aria-hidden="true"></span>
                                </button>
                            </div>
                            <div id="div-forms">
                                <form id="note-form">
                                    <div class="modal-body">
                                        <label for="username">Mobile No</label> 
                                      
                                    </div>
                                    <div class="modal-footer text-center">
                                        <div>
                                            <button type="button" class="btn btn-general btn-white" onclick="storeNotes('medicals','<?php echo $medical['medical_id'];?>');">Sumbit</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
                <hr>
                <div class="bg-light-gray">
                  <p style="font-size: 20px;"><span><?php 
                  $med = explode(',',$medical['medical_desc']);
                  for($j = 0; $j < count($med); $j++)
                  {
                    echo $med[$j].'<br>';
                  }
                  ?><span></p> 
                </div> 
              </div>
            </div>
            <div class="row ml-2 mr-2">
              <h4>Other Medicals in <?php echo $medical['med_city_name'];?></h4>
              <p>We have the list of medicals each and every city wise.And also we have the information about the medicals and the Address, Phone No and etc. Thease are all the medicals in <?php echo $medical['med_city_name'];?></p>
             </div>
          </div>
        </div>
      </div>
    </section>
    <div class="container"> 
        <div id="tsum-tabs">
            <!-- <main> -->
              <?php if(count($hospitals) > 0){ ?>
              <input id="tab1" type="radio" name="tabs">
              <label for="tab1">Hospitals</label>
              <?php } ?>
             <?php if(count($city_medicals) > 0){ ?>
              <input id="tab2" type="radio" name="tabs" checked>
              <label for="tab2">Medicals</label>
              <?php } ?>
              <?php if(count($lab_centres) > 0){ ?>
              <input id="tab3" type="radio" name="tabs">
              <label for="tab3">Lab Centers</label>
              <?php } ?>
                
               <section id="medical_section">
                  <div class="container">
                   <table class="myTable" class="display" style="width:100%">
                    <thead>
                        <tr>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                       <h3 class="bg-info text-center card-header" style="color:#fff;">Medicals in <?php echo $medical['med_city_name'];?></h3>
                      <?php if(isset($city_medicals)){
                          foreach ($city_medicals as $val2) {
                          ?>   
                                 <tr>
                                  <td>  
                                    <div class="toggle">
                                        <?php $medical_alias = preg_replace('/[^\p{L}\p{N}\s]/u', '', $val2['medical_name']);?>
                                       <a href="<?php base_url();?><?php echo $val2['medical_id'];?>-<?php echo strtolower(str_replace(' ','-',$medical_alias));?>-medical-in-<?php echo $val2['med_city_alias'];?>">
                                      <div class="toggle-title ">
                                        <h3>
                                        <i class="fa fa-search"></i>
                                        <span class="title-name"><?php echo $val2['medical_name'];?></span>
                                        </h3>
                                      </div>
                                      </a>
                                    </div> 
                                    
                                </td>
                              </tr>
                              <?php
                              }
                            }
                            ?>
                      </tbody>
                  </table>
                </div>
              </section>

              <section id="hospital_section">
                <table class="myTable" class="display" style="width:100%">
                  <thead>
                      <tr>
                          <th></th>
                      </tr>
                  </thead>
                  <tbody>
                     <h3 class="bg-info text-center card-header" style="color:#fff;">Hospitals in <?php echo $medical['med_city_name'];?></h3>
                    <?php if(isset($hospitals)){
                        foreach ($hospitals as $val1) {
                        ?>   
                               <tr>
                                <td>  
                                  <div class="toggle">
                                     <?php $hospital_alias = preg_replace('/[^\p{L}\p{N}\s]/u', '', $val1['hospital']);?>
                                    <a href="<?php base_url();?><?php echo $val1['hospital_id'];?>-<?php echo strtolower(str_replace(' ','-',$hospital_alias));?>-hospital-in-<?php echo $val1['hospital_city_alias'];?>">
                                    <div class="toggle-title ">
                                      <h3>
                                      <i class="fa fa-search"></i>
                                      <span class="title-name"><?php echo $val1['hospital'];?></span>
                                      </h3>
                                    </div>
                                    </a>
                                  </div> 
                                  
                              </td>
                            </tr>
                            <?php
                            }
                          }
                          ?>
                    </tbody>
                </table>
              </section>
                
              
                
              <section id="lab_section">
                <table class="myTable" class="display" style="width:100%">
                  <thead>
                      <tr>
                          <th></th>
                      </tr>
                  </thead>
                  <tbody>
                     <h3 class="bg-info text-center card-header" style="color:#fff;">Lab Centers in <?php echo $medical['med_city_name'];?></h3>
                    <?php if(isset($lab_centres)){
                        foreach ($lab_centres as $val3) {
                        ?>   
                               <tr>
                                <td>  
                                  <div class="toggle">
                                     <?php $lab_alias = preg_replace('/[^\p{L}\p{N}\s]/u', '', $val3['lab_name']);?>
                                    <a href="<?php base_url();?><?php echo $val3['lab_id'];?>-<?php echo strtolower(str_replace(' ','-',$lab_alias));?>-lab-centers-in-<?php echo $val3['city_alias'];?>">
                                    <div class="toggle-title ">
                                      <h3>
                                      <i class="fa fa-search"></i>
                                      <span class="title-name"><?php echo $val3['lab_name'];?></span>
                                      </h3>
                                    </div>
                                    </a>
                                  </div> 
                                  
                              </td>
                            </tr>
                            <?php
                            }
                          }
                          ?>
                    </tbody>
                </table>
            </section>
            
            <!-- </main> -->
          </div>
      </div>
  </body>
</html>
