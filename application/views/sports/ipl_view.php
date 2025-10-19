
<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="Title" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta name="description" content="Seemore - Live Cricket Score IPL T20 - 2025 . Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information.">
    <meta name="keywords" content="Seemore, common search, local search, healthcare, hospitals, medicals, lab centers, wedding, beauty parlours, cabs , catering services,covering jwellery shops, marriage decorators, marriage halls,matiromony services,photography,construction,building material suppliers,electricians,painters,plumbers,political information, search services, local businesses, city yellow pages, indian search engine, online yellow pages" />
    <meta name="author" content="">
    <title>Live Cricket Score IPL T20 - 2025 - Seemore - <?php echo date('d-m-Y');?> - Common Search Latest News, Healthcare, Wedding, Construction, Politics Information</title>
    <meta property="og:title" content="Seemore - Live Cricket Score IPL T20 - 2025 <?php echo date('d-m-Y');?> - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta property="og:type" content="Website" />
    <meta property="og:url" content="https://www.seemore.in/" />
    <meta property="og:image" content="<?php echo base_url();?>assets/img/favicon.ico" />
    <meta property="og:description" content="Seemore - Live Cricket Score IPL T20 - 2023. Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information." />
    <meta property="al:ios:url" content="seemore://" />
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/favicon.ico" >
    <link rel=icon type="image/ico" href="<?php echo base_url();?>assets/img/favicon.ico" />
    <link rel="canonical" href="https://www.seemore.in/sports/cricket/ipl/" />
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


    <div id="home-p" class="text-center">
      <div class="container">
        <h1>Live IPL Score Update - 2025</h1>
      </div>
    </div> 

    <br>
    
    
    <section id="comp-offers" class="team-p2">
      <div class="container">
          
         
        <?php 
         $match_id = TODAY_MATCH_ID;
         $live_score_cond = "iss.match_id IN (".$match_id.")";
         $live_score_data = $this->library->get_ipl_live_score($live_score_cond);
        
         
        ?>
        
        <?php if(count($live_score_data) > 0)
        {
            ?>
            <!--
            <div class="row text-center">  
              <div class="col-md-8 col-sm-8 text-center">
                <div class="row text-center">
                  <div class="col-md-12 col-sm-12  desc-comp-offer text-center">
                    <h2>Today Match</h2>
                  </div>
                  <br>
                </div>  
                <div class="team-p2-cont wow fadeInUp" data-wow-delay="0.2s">
                  <div class="row">
                       <div class="mt-3 col-md-4 col-sm-4 text-center">
                            <img src="<?php echo base_url();?>assets/img/ipl/<?php echo $live_score_data->team_1_img;?>" class="img-fluid" alt="...">
                             <p><?php echo $live_score_data->team_1;?></p>
                        </div>
                        <div class="mt-3 col-md-4 col-sm-4 text-center">
                            <?php if($live_score_data->team_1_score){
                                if($live_score_data->team_1_wickets)
                                {
                                     $team_1_wkts = $live_score_data->team_1_wickets;
                                }
                                else
                                {
                                     $team_1_wkts = 0;
                                }
                               ?> 
                                <h6><?php echo $live_score_data->team_1_score.'/'.$team_1_wkts;?></h6>
                            <?php } ?>
                            <?php if($live_score_data->team_2_score){ 
                              if($live_score_data->team_2_wickets)
                                {
                                     $team_2_wkts = $live_score_data->team_2_wickets;
                                }
                                else
                                {
                                     $team_2_wkts = 0;
                                }
                                ?>  
                              <h6><?php echo $live_score_data->team_2_score.'/'.$team_2_wkts;?></h6>
                            <?php } ?>
                              
                        </div>
                        <div class="mt-3 col-md-4 col-sm-4 text-center">
                            <img src="<?php echo base_url();?>assets/img/ipl/<?php echo $live_score_data->team_2_img;?>" class="img-fluid" alt="...">
                             <p><?php echo $live_score_data->team_2;?></p>
                        </div>
                   </div>
                   
                   <h6 class="text-center">Last Ball :  <?php echo $live_score_data->ball_by_ball.'  Score  :  '.$live_score_data->summary;?></h6>
                   <a href="https://www.seemore.in/sports/cricket/ipl/cricket-ipl-t20-live-2023/<?php echo $match_id;?>/"><button class="btn btn-primary">Live Scorecard</button></a>
                </div>
                <br>
                <br>
              </div>
            </div>
            -->
            
            <?php
        }
        else
        {
            ?>
            <!--
            <div class="row">  
              <div class="col-md-12 col-sm-12
              
              ">
                <div class="row">
                  <div class="col-md-4 col-sm-6  desc-comp-offer">
                    <h2>Today Match</h2>
                    <div class="heading-border-light"></div> 
                  </div>
                </div>  
                 <?php if(isset($ipl_matches))
                  {
                    foreach ($ipl_matches as $key => $value) {
                        
                        $isToday = date('Ymd') == date('Ymd', strtotime($value['start_date_time']));
                      
                        if($isToday == 1)
                        {
                            
                        ?>
                            <div class="team-p2-cont wow fadeInUp" data-wow-delay="0.2s">
                              <div class="row">
                                   <div class="mt-3 col-md-4 col-sm-4 text-center">
                                        <img src="<?php echo base_url();?>assets/img/ipl/<?php echo $value['team_1_img'];?>" class="img-fluid" alt="<?php echo $value['team_1'];?>">
                                         <p><?php echo $value['team_1'];?></p>
                                    </div>
                                    <div class="mt-3 col-md-4 col-sm-4 text-center">
                                         <h6><?php echo $value['start_date_time'];?></h6>
                                    </div>
                                    <div class="mt-3 col-md-4 col-sm-4 text-center">
                                        <img src="<?php echo base_url();?>assets/img/ipl/<?php echo $value['team_2_img'];?>" class="img-fluid" alt="<?php echo $value['team_2'];?>">
                                         <p><?php echo $value['team_2'];?></p>
                                    </div>
                               </div>
                            </div>
                            <br>
                <?php   }
                    }
                }
                ?>
              </div>
              </div>
            -->
            <?php
        }
        ?>
         
         <?php if(isset($ipl_overview))
          {
                ?>
                
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="row">
                  <div class="col-md-4 col-sm-6  desc-comp-offer">
                    <h2>IPL Match Overview</h2>
                    <div class="heading-border-light"></div> 
                  </div>
                </div>  
                
               
                          <table class="table table-striped table-responsive">
                              <thead>
                                  <th>Team</th>
                                  <th>Matches</th>
                                  <th>Won</th>
                                  <th>Lost</th>
                                  <th>Ties</th>
                                  <th>N R R</th>
                                  <th>Points</th>
                              </thead>
                              <tbody>
                                <?php if(isset($ipl_overview))
                                  {
                                    foreach ($ipl_overview as $value) {
                                        ?>
                                  <tr>
                                     <td> <img src="<?php echo base_url();?>assets/img/ipl/<?php echo $value['image'];?>" class="img-fluid" alt="<?php echo $value['team'];?>"></td>
                                     <td> <?php echo $value['matches'];?></td>
                                     <td style="color:green"> <strong><?php echo $value['won'];?></strong></td>
                                     <td style="color:red"> <strong><?php echo $value['lost'];?></strong></td>
                                     <td> <?php echo $value['ties'];?></td>
                                     <td> <?php echo $value['net_run_rate'];?></td>
                                     <td> <strong><?php echo $value['points'];?></strong></td>
            
                                  </tr>
                                    <?php
                                      }
                                  }
                                  ?>
                                  
                              </tbody>
                          </table>
                
          </div>
        </div>
        
        <?php
          }
          ?>

        <div class="row">
             <div class="col-12">
                   <!--<h2>LIVE</h2>-->
                   <?php
                   //$cricket_contents = file_get_contents('https://www.jiocinema.com/movies/hanuman/3926455/watch');
                   //echo $cricket_contents;
                   ?>
                  <!--<iframe src="https://www.jiocinema.com/sports/cricket/final-delhi-capitals-vs-royal-challengers-bangalore/3930938" title="LIVE IPL T20" width="100%" height="400" frameborder="0" allowfullscreen>></iframe>-->
             </div>
         </div>
         
        <div class="row">  
            <div class="col-md-12 col-sm-12 ">
                <div class="row">
                  <div class="col-md-12 col-sm-12">
                    <h2 class="text-center">IPL Teams - 2025</h2>
                    <!--<div class="heading-border-light"></div> -->
                  </div>
                </div>  
                <div class="wow fadeInUp" data-wow-delay="0.6s">
                     <div class="row">
                     <?php if(isset($ipl_teams))
                      {
                        foreach ($ipl_teams as $key => $value) {
                            ?>
                          
                               <div class="mt-3 col-md-2 col-sm-12 text-center desc-comp-offer-cont">
                                    <img src="<?php echo base_url();?>assets/img/ipl/<?php echo $value['image'];?>" class="img-fluid" alt="<?php echo $value['image'];?>">
                                </div>
                           
                        <?php
                        }
                    }
                    ?>
                    </div>
                </div>
          <div class="col-md-12 col-sm-12 mt-3">
            <div class="row p-3">
              <div class="col-md-12 col-sm-12  desc-comp-offer">
                <h2 class="text-center">IPL Matches -  2025</h2>
                <!--<div class="heading-border-light"></div> -->
              </div>
            </div>  
             <?php if(isset($ipl_matches))
              {
                foreach ($ipl_matches as $key => $value) {
                    
                    ?>
                        <div class="team-p2-cont wow fadeInUp" data-wow-delay="0.2s">
                          <div class="row">
                               <div class="mt-3 col-md-4 col-sm-4 text-center">
                                    <img src="<?php echo base_url();?>assets/img/ipl/<?php echo $value['team_1_img'];?>" class="img-fluid" alt="<?php echo $value['team_1'];?>">
                                     <p><strong><?php echo $value['team_1'];?></strong></p>
                                </div>
                                <div class="mt-3 col-md-4 col-sm-4 text-center">
                                     <h6><?php 
                                     echo date('d M', strtotime($value['start_date_time']));
                                     ?></h6>
                                     <p><i><?php echo $value['venue'];?></i></p>
                                     <p><i><?php echo $value['city'];?></i></p>
                                </div>
                                <div class="mt-3 col-md-4 col-sm-4 text-center">
                                    <img src="<?php echo base_url();?>assets/img/ipl/<?php echo $value['team_2_img'];?>" class="img-fluid" alt="<?php echo $value['team_2'];?>">
                                     <p><strong><?php echo $value['team_2'];?></strong></p>
                                </div>
                           </div>
                        </div>
                        <br>
            <?php }
            }
            ?>
          </div>
          
          </div> 
        </div>
      </div>
    </section>
    
    
  </body>

</html>
