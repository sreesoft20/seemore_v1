<div class="row">
        <div class="col-md-3 col-sm-6">
            <div class="pricingTable">
                <div class="pricing-icon">
                    <i class="fa fa-tint"></i>
                </div>
                <div class="price-Value">
                    <span class="currency">₹</span><?php echo $current_petrol_rate;?>
                </div>
                 <p class="month text-center">Chennai</p>
                <div class="pricingHeader">
                    <a href="<?php echo base_url();?>petrol-rate-in-tamilnadu" alt="Petrol Rate Today"><h3 class="title">PETROL</h3></a>
                </div>
              </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="pricingTable">
                <div class="pricing-icon">
                    <i class="fa fa-tint"></i>
                </div>
                <div class="price-Value">
                    <span class="currency">₹</span><?php echo $current_diesel_rate;?>
                </div>
                <p class="month text-center">Chennai</p>
                <div class="pricingHeader">
                    <a href="<?php echo base_url();?>diesel-rate-in-tamilnadu" alt="Disel Rate Today"><h3 class="title">DIESEL</h3></a>
                </div>
                
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="pricingTable">
                <div class="pricing-icon">
                    <i class="fa fa-hourglass-half"></i>
                </div>
                <div class="price-Value">
                    <span class="currency">₹</span><?php echo $current_nifty_rate;?>
                </div>
                <p class="month text-center"><?php echo $current_nifty_change;?></p>
                <div class="pricingHeader">
                    <a href="<?php echo base_url();?>nifty" alt="NIFTY Rate Today"><h3 class="title">NIFTY</h3></a>
                </div>
               
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="pricingTable">
                <div class="pricing-icon">
                    <i class="fa fa-hourglass-half"></i>
                </div>
                <div class="price-Value">
                    <span class="currency">₹</span><?php echo $current_sensex_rate;?>
                </div>
                 <p class="month text-center"><?php echo $current_sensex_change;?></p>
                <div class="pricingHeader">
                     <a href="<?php echo base_url();?>sensex" alt="SENSEX Rate Today"><h3 class="title">SENSEX</h3></a>
                </div>
               
            </div>
        </div>
    </div>
    <div class="row form-group mt-4">
        <div class="col-md-6">
           <div class="card  text-center">
              <div class="bg-primary card-header" style="color:#fff;font-size: 20px;">
               TODAY'S GOLD RATE
              </div>
              <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <!--<th class="text-center">Gram</th>-->
                        <th class="text-center">Carat</th>
                        <th class="text-center">Today Rate</th>
                        <!--<th>Yesterday Rate</th>-->
                        <!--<th>Changes</th>-->
                        <!--<th></th>-->
                    </thead>
                    <tbody>
                        <?php if(isset($gold_data))
                        {
                            foreach ($gold_data as $key => $val) {
                                ?>
                                 <tr>
                                    <!--<td><?php echo $val['gram'];?></td>-->
                                    <td><?php echo $val['carat'].' K';?></td>
                                    <td><b><?php echo ' ₹ '.$val['today_rate'];?></b></td>
                                    <!--<td><?php echo $val['yesterday_rate'];?></td>-->
                                   <!--<td> <?php 
                                        $cur = str_replace(',','',$val['today_rate']);
                                        $yestrday = str_replace(',','',$val['yesterday_rate']);
                                        $changes = $cur - $yestrday;
                                        $diff = number_format($changes);
                                        //echo  $diff;
                                        ?>
                                    </td>
                                    <td>
                                        <?php
                                        if($diff < 0)
                                        {
                                           ?>
                                           <img src="<?php echo base_url();?>assets/img/loss.gif" class="responsive" alt="seemore">
                                           <?php
                                        }
                                        else
                                        {
                                            ?>
                                              <img src="<?php echo base_url();?>assets/img/gain.gif" class="responsive" alt="seemore">
                                            <?php
                                        }
                                        ?>
                                    </td>-->
                                </tr>
                                <?php
                            }
                        }
                       ?>
                    </tbody>
                </table>
                <a href="<?php echo base_url();?>gold-rate-in-tamilnadu" class="btn btn-primary">View All Information</a>
              </div>
            </div>
        </div>
        <div class="col-md-6">
           <div class="card  text-center">
              <div class="bg-primary card-header" style="color:#fff;font-size: 20px;">
               TODAY'S SILVER RATE
              </div>
              <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <th class="text-center">Gram</th>
                        <th class="text-center">Today Rate</th>
                        <!--<th>Yesterday Rate</th>-->
                        <!--<th>Changes</th>-->
                        <!--<th></th>-->
                    </thead>
                    <tbody>
                         <?php if(isset($silver_data))
                        {
                            foreach ($silver_data as $key => $val1) {
                                ?>
                                 <tr>
                                    <td><?php echo $val1['gram'];?></td>
                                    <td><b><?php echo ' ₹ '.$val1['today_rate'];?></b></td>
                                    <!--<td><?php echo $val1['yesterday_rate'];?></td>-->
                                    <!--<td> <?php 
                                        $cur = str_replace(',','',$val1['today_rate']);
                                        $yestrday = str_replace(',','',$val1['yesterday_rate']);
                                        $changes = $cur - $yestrday;
                                        $diff = number_format($changes);
                                        echo  $diff;
                                        ?>
                                    </td>-->
                                   <!-- <td>
                                        <?php
                                        if($diff < 0)
                                        {
                                           ?>
                                           <img src="<?php echo base_url();?>assets/img/loss.gif" class="responsive" alt="seemore">
                                           <?php
                                        }
                                        else
                                        {
                                            ?>
                                              <img src="<?php echo base_url();?>assets/img/gain.gif" class="responsive" alt="seemore">
                                            <?php
                                        }
                                        ?>
                                    </td>-->
                                </tr>
                                <?php
                            }
                        }
                       ?>
                    </tbody>
                </table>
                <a href="<?php echo base_url();?>silver-rate-in-tamilnadu" class="btn btn-primary">View All Information</a>
              </div>
            </div>
        </div>
    </div>