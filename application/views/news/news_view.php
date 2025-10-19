 <section id="single-news-p1" class="single-news-p1">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="single-news-p1-cont">
              <div class="toggle">
                <div class="toggle-title" id="news_title">
                  <h4>
                  <?php echo $news['news_title'];?>
                  </h4>
                </div>
                <div class="toggle-inner mt-4" style="display: block;">
                   <p style="font-size: 20px;">
                       <cite title="Source Title"><?php echo $news['news_desc'];?></cite>
                   </p> 
                </div>

                <hr>
                <div class="row">
                  <div class="col-md-3">
                    Posted: <span class="text-theme-colored2"> <?php echo $news['created'];?> </span>
                  </div>
                  <div class="col-md-3">
                    <i class="fa fa-comments-o"></i> 0 comments
                  </div>
                </div>
              </div> 
                <!-- 
              <div class="single-news-desc">
                  <h4><?php echo $news['news_title'];?> </h4>
                <hr>
                <div class="bg-light-gray">
                  <p style="font-size: 20px;">
                     <cite title="Source Title"><?php echo $news['news_desc'];?></cite>
                 </p>  
                </div>
              </div> -->
            </div>  
            <div class="row">
              <div class="container">
                <div class="row title-bar">
                  <div class="col-md-12">
                    <h1 class="wow fadeInUp">Live News Update</h1>
                    <div class="heading-border"></div>
                  </div>
                </div>
              </div>  
              <section id="testimonials-p1" class="bg-parallax testimonials-p1-bg">
                <div class="container-fluid">
                  <div class="row">
                    <div class="col-md-6">
                      <h4>Polimer News Live</h4>
                      <div class="form-group"> 
                         <iframe src="https://www.youtube.com/embed/Vq-9xWMiiVQ?autoplay=0&amp;rel=0&amp;controls=0&amp;showinfo=0" frameborder="0" allowfullscreen></iframe>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group"> 
                          <h4>News 18 Live</h4>
                        <iframe src="https://www.youtube.com/embed/KQ7a5mZ9z0Y?autoplay=0&amp;rel=0&amp;controls=0&amp;showinfo=0" frameborder="0" allowfullscreen></iframe>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group"> 
                          <h4>News 7 Live</h4>
                        <iframe src="https://www.youtube.com/embed/0e1RK2HfyIA?autoplay=0&amp;rel=0&amp;controls=0&amp;showinfo=0" frameborder="0" allowfullscreen></iframe>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group"> 
                          <h4>Puthiya Thalaimurai Live</h4>
                        <iframe src="https://www.youtube.com/embed/-k-u1jeqTmI?autoplay=0&amp;rel=0&amp;controls=0&amp;showinfo=0" frameborder="0" allowfullscreen></iframe>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group"> 
                          <h4>Republic TV Live</h4>
                        <iframe src="https://www.youtube.com/embed/ckKA-0MUm4E?autoplay=0&amp;rel=0&amp;controls=0&amp;showinfo=0" frameborder="0" allowfullscreen></iframe>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group"> 
                          <h4>NDTV Live</h4>
                        <iframe src="https://www.youtube.com/embed/AFNUeUed8Ro?autoplay=0&amp;rel=0&amp;controls=0&amp;showinfo=0" frameborder="0" allowfullscreen></iframe>
                      </div>
                    </div>
                  </div>
                </div>
              </section> 
            </div>
          </div>

          <div class="col-md-12">
            <div class="ad-box-sn"> 
              <h3 class="pb-2">Current News</h3>
              <div class="row">
                 <?php if(isset($news_list)){
                    $i = 1;
                  foreach ($news_list as $val) {
                  
                    if($i < 10)
                    {
                  ?>   
                <div class="card col-6">
                  <div class="desc-comp-offer-cont">
                  <h3><?php echo $val['news_title'];?></h3>
                  <p class="desc"><?php echo $val['news_desc'];?> </p>
                  <p class="ml-2">
                    <a href="#news_title" class="btn btn-general btn-green" onclick="newsModel('<?php echo $val['news_id'];?>')">See More</a>
                  </p>
                  </div>
                </div>
            <?php 
              }
            $i++;
            }
              } ?>
             </div>
            </div>
          </div> 
        </div>
      </div>
  </section>
 