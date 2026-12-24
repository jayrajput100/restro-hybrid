<div class="login_wrap">
<div class="login_logo"></div>
<div class="sort-panel sort-panel-box uk-width-medium-1-3">

   <?php $name=Yii::app()->functions->getOptionAdmin('website_title');?>
   
   <h3 class="uk-h3"><?php echo !empty($name)?$name:"Karinderia";?> <?php echo Yii::t("default","Merchant Administration")?></h3>   
     
   <form id="forms" class="uk-form forms" onsubmit="return false;" method="POST">   
   <?php echo CHtml::hiddenField("action",'chefSecondStepLogin')?>
   
   <?php echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/merchant/chefdashboard")?>
   <?php 
         $fetch_chef=json_decode($_SESSION['kr_chef']);
         //$chef_email[]= $fetch_chef;
         foreach ($fetch_chef as $key => $value) 
         {
             //print_r($value->merchant_id);
             $merchant_name[]=Yii::app()->functions->getmerchantname($value->merchant_id);

         }  
         
         //$fetch_merchant_list=
   ?>
   
   <?php if (isset($_GET['message'])):?>
   <p class="uk-text-danger"><?php echo $_GET['message']?></p>
   <?php endif;?>
   
   <div class="form-group">
      <div class="uk-form-icon uk-width-1">
       
        <select id="merchant_id" name="merchant_id" class="form-control"> 
       <?php 
         foreach($merchant_name as $key=>$value)
         { ?>
            <option value="<?php echo $value['merchant_id']?>"><?php echo $value['restaurant_name']?></option> 
         
         <?php  
            } 

         
       ?>
       </select>
      </div>
   </div>   
          
   
   
   
   <div class="form-group">   
   <button class="btn btn-info waves-effect waves-light uk-width-1"><?php echo Yii::t("default","GO")?> <i class="uk-icon-chevron-circle-right"></i></button>
   </div>
 
   
   </form>
   
   
   
   
   
   
   
</div>
</div> <!--END login_wrap-->