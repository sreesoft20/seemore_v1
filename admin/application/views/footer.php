
<!-- jQuery -->
<script src="<?php echo Base_path;?>assets/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="<?php echo Base_path;?>assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<!-- <script src="<?php echo Base_path;?>assets/plugins/datatables/jquery.dataTables.js"></script>
<script src="<?php echo Base_path;?>assets/plugins/datatables-bs4/js/dataTables.bootstrap4.js"></script> -->
<script src="<?php echo Base_path;?>assets/plugins/moment/moment.min.js"></script>
<script src="<?php echo Base_path;?>assets/plugins/daterangepicker/daterangepicker.js"></script>
<script src="<?php echo Base_path;?>assets/plugins/select2/js/select2.full.min.js"></script>
<script src="<?php echo Base_path;?>assets/dist/js/adminlte.min.js"></script>
<script src="<?php echo Base_path;?>assets/plugins/chart.js/Chart.min.js"></script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyANcFLir8TX3vDCQj1LI2GMKOxTT5hk9FU&callback=initMap"
  type="text/javascript"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/js/bootstrap.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.2/jspdf.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.4.1/html2canvas.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.2/jspdf.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/rowreorder/1.2.8/js/dataTables.rowReorder.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js"></script>

<!-- AdminLTE for demo purposes -->
<script src="<?php echo Base_path;?>assets/dist/js/demo.js"></script>
<script type="text/javascript">
  function calculate_price(id)
  {
    if(id == 0)
    {
      var total_price = $('#qty').val() * $('#weight').val() * 20;
      $('#price').val(total_price);      
    }
    else
    {
      var total_price = $('#qty_'+id).val() * $('#weight_'+id).val() * 20;
      $('#price_'+id).val(total_price);  
    }
  }
</script>
<script type="text/javascript">
  $(document).ready( function () {

//****  Employee   ****/////

      $('.select2').select2();
     var table = $('.myTable').DataTable( {
      bPaginate: true,
      bLengthChange: false,
      bFilter: true,
      bInfo: false,
      bAutoWidth: true,
      rowReorder: {
          selector: 'td:nth-child(2)'
      },
      responsive: true
  } );
      $("#incomeTable").DataTable();
      $("#pendingTable").DataTable();
      // $('#myTable').DataTable({
      //   "paging": true,
      //   "lengthChange": false,
      //   "searching": false,
      //   "ordering": true,
      //   "info": true,
      //   "autoWidth": false,
      // });



  //****  Employee   ****/////



  } );
</script>
<script type="text/javascript">

$(document).ready(function(){

var income_month = "<?php echo base64_decode($this->uri->segment(2));?>";

$('#income_month').val(income_month);
$('#income_month').select2();

//****  Product Category ****/////
    var counter = 2;
    
    $("#productAddButton").click(function () {
        
  if(counter>10){
    return false;
  }   
  var newTextBoxDiv = $(document.createElement('tr'))
       .attr("id", 'TextBoxDiv' + counter);
                
  newTextBoxDiv.after().html('<td><div class="btn-group"><input type="textbox" class="form-control col-sm-12" name="description[]" id="description_' + counter + '" value="" placeholder="Description"></div></td><td><div class="btn-group"><input type="number" class="form-control col-sm-12" name="qty[]" id="qty_' + counter + '" value="" placeholder="Qty"></div></td><td><div class="btn-group"><input type="number" class="form-control col-sm-12" name="weight[]" id="weight_' + counter + '" value="" placeholder="Weight" onkeyup=""></div></td><td><div class="btn-group"><input type="number" class="form-control col-sm-12" name="charged_weight[]" id="charged_weight_' + counter + '" value="" placeholder="Charged Weight" onkeyup=""></div></td><td><div class="btn-group"><input type="number" class="form-control col-sm-12" name="price[]" id="price_' + counter + '" value="" placeholder="Price"></div></td>');
            
  newTextBoxDiv.appendTo("#prod_category");

        
  counter++;
     });

    $("#ProductRemoveButton").click(function () {
    if(counter==1){
          alert("No more textbox to remove");
          return false;
       }   
        
      counter--;
      if(counter != 1)
      {
        $("#TextBoxDiv" + counter).remove();
      }
      
     });



//****  Product Category ****/////

//****  Enquiry ****/////

    

    $("#is_customer_id").change(function () {
    $('#cust_name').val($(this).find('option:selected').attr("cust_name"));
    $('#cust_mobile_no').val($(this).find('option:selected').attr("cust_mobile_no"));
    $('#cust_email').val($(this).find('option:selected').attr("cust_email"));
    $('#cust_id').val($(this).find('option:selected').attr("value"));
    
    });
    
     $("#enquiryTable").DataTable();

     $("#customerTable").DataTable();

     $('#incomesTable').DataTable();

     $('#serviceTable').DataTable();

     $('#serviceRequestTable').DataTable();

     $('#serviceResponseTable').DataTable();

     $('#reservation').daterangepicker({
      dateFormat: 'yy-mm-dd'
     });
     
     
     
  var profile_date_chart = [];
  var profile_visitors = [];
  <?php
  if(isset($profile_chart))
  {
    foreach ($profile_chart as $row1) {
      $YEAR = date('Y');
      
      if($row1['Year'] == $YEAR)
      { 
      ?>
        profile_date_chart.push("<?php echo $row1['MONTH'];?>");
        profile_visitors.push("<?php echo $row1['COUNT'];?>");
        <?php
      }
    }
  }
  ?>
  
  // Sales graph chart
  var profileGraphChartCanvas = $('#stackedBarChart').get(0).getContext('2d')
  // $('#revenue-chart').get(0).getContext('2d');

  var profileGraphChartData = {
    labels: profile_date_chart,
    datasets: [
      {
        label: 'Total Visitors',
        fill: false,
        borderWidth: 2,
        lineTension: 0,
        spanGaps: true,
        borderColor: '#17a2b8',
        pointRadius: 3,
        pointHoverRadius: 7,
        pointColor: '#17a2b8',
        pointBackgroundColor: '#17a2b8',
        data: profile_visitors
      }
    ]
  }

  var profileGraphChartOptions = {
    maintainAspectRatio: false,
    responsive              : true,
      maintainAspectRatio     : false,
      scales: {
        xAxes: [{
          stacked: true,
        }],
        yAxes: [{
          stacked: true
        }]
      }
  }


  // This will get the first returned node in the jQuery collection.
  // eslint-disable-next-line no-unused-vars
  var profileGraphChart = new Chart(profileGraphChartCanvas, { // lgtm[js/unused-local-variable]
    type: 'bar',
    data: profileGraphChartData,
    options: profileGraphChartOptions
  });
});
//****  Enquiry ****/////

function status_update(id=null,table=null,type=null,unique_id=null)
{
    console.log(unique_id);
    
    if(type == 'remove')
    {
      if(confirm('Are you want sure to Remove'))
      {
         $.ajax({
                type: "POST",
                url: '<?php echo base_url();?>home/status_update/', 
                data: {id:id,type:type,table:table},
                success : function(result){
                  var res = result.split('|');
                  if(res[0] > 0)
                  {
                     $('#error_msg').show();
                     $('#error_msg').html(res[1]);
                      location.reload();
                  }
                  else
                  {
                     $('#error_msg').show();
                     $('#error_msg').html(res[1]);
                     location.reload();
                  }
                }
          });
      }
    
    }
    else if(type == 'payment')
    {
          let payment_amt = prompt("Please Enter Payment Amount", "");
          if (payment_amt == null || payment_amt == "") {
           alert("Payment not Yet Completed.");
          } else {
            $.ajax({
                  type: "POST",
                  url: '<?php echo base_url();?>home/status_update/', 
                  data: {id:id,type:type,table:table,unique_id:unique_id,payment_amt:payment_amt},
                  success : function(result){
                    var res = result.split('|');
                    if(res[0] > 0)
                    {
                        $('#error_msg').show();
                        $('#error_msg').html(res[1]);
                        location.reload();
                    }
                    else
                    {
                        $('#error_msg').show();
                        $('#error_msg').html(res[1]);
                        location.reload();
                    }
                  }
            });
          }
    
    }
    else
    {
       $.ajax({
                type: "POST",
                url: '<?php echo base_url();?>home/status_update/', 
                data: {id:id,type:type,table:table,unique_id:unique_id},
                success : function(result){
                  var res = result.split('|');
                  if(res[0] > 0)
                  {
                     $('#error_msg').show();
                     $('#error_msg').html(res[1]);
                      location.reload();
                  }
                  else
                  {
                     $('#error_msg').show();
                     $('#error_msg').html(res[1]);
                     location.reload();
                  }
                }
          });
    }
  }

</script>
<script type="text/javascript">
  function whatsappMessage(cust_name = null,cust_mobile_no = null,catergory = null,city = null)
  {
    if(cust_mobile_no == null)
    {
        var cust_name = $('#cust_name').val();
        var cust_mobile_no = $('#cust_mobile_no').val();
        var mobile_no = cust_mobile_no;
    }
    else
    {
        var mobile_no = cust_mobile_no;
    }
    
    
     var url = "https://wa.me/9047637637?text=Customer Name: "+cust_name+" Mobile No: "+mobile_no+" Catergory: "+catergory+" City:"+city+"";
    
   // var url = "https://wa.me/91 "+mobile_no+"?text="+"Hi "+cust_name+"! 🌟 Thank you for your enquiry. We're excited to assist you! 🚀 Check out our pricing plans here: https://www.seemore.in/pricing . Feel free to reach out if you have any questions. We look forward to serving you! 😊";

    window.open(url,'_blank').focus();  

  }
</script>
