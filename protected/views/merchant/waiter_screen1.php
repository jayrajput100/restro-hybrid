
<?php
  $merchant_id=Yii::app()->functions->getMerchantId();
  echo CHtml::hiddenField('merchant_id',$merchant_id);
  echo CHtml::hiddenField('is_client_login',Yii::app()->functions->isClientLogin());
?>
<div class="timepicker" 
     id="DateMiniCountdown<?php echo $x ?>"  
     data-date=" <?php echo $db_time ?>">
</div>

<!DOCTYPE html>
<html>
<head lang="en">
  <script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl; ?>/assets/js/TimeCircles.js"></script>
</head>
<div class="wrapper">
  <header class="site-header">
    <div class="mobile-menu-left-overlay"></div>
  </header>
  <div class="page-content" id="grid-2"> 
    <header class="page-content-header">
      <div class="tbl">
        <div class="tbl-row">
          <div class="tbl-cell col-lg-8">
            <h3>Waiter Screen </h3>
          </div>
        </div>
      </div>
    </header><br/><br/><br/>
  </div>
<body>
</body>
</html>
<script type="text/javascript">
  var timer;
  function loadNowPlaying()
    {
      $("#grid-2").load("updatewaiter");
    }
   function start(tm)
    {  
       if(tm)
       {
        
        timer=setInterval(function(){loadNowPlaying()},tm); 
       }
       else
       {


        
        
       timer=setInterval(function(){loadNowPlaying()},1000);
       } 
       
         //alert("start");
    }  
    function stop()
  {
      try{
          clearInterval(timer);
         //alert("stop");
      }
      catch(err){

      }
   }
    $('#grid-2').css('cursor','default');
    $('.container').css('cursor','default');
    start(); 



</script>
