<div class="row button-group" >
   <div class="col-lg-12 col-xlg-6 m-b-10">
      <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/tablebooking/Do/Add" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a>
      <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/tablebooking" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>
      <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/tablebooking/Do/settings" class="btn btn-info waves-effect waves-light"><i class="fa fa-cog"></i> <?php echo Yii::t("default","Settings")?></a>
   </div>
</div>

<div class="spacer"></div>
<div class="row">
<div class="col-lg-12">
<div class="card card-outline-primary">
<div class="card-header">
   <h4 class="m-b-0 text-white">Add</h4>
</div>
<div class="card-body">
<form id="forms" class="form-horizontal">
   <?php echo CHtml::hiddenField('action','bookATableMerchant')?>
   <?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:"");?>
   <?php if (!isset($_GET['id'])):?>
   <?php echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/merchant/tablebooking/Do/Add")?>
   <?php endif;?>
   <?php 
    
    $data='';
    if (isset($_GET['id'])){
    	$data=Yii::app()->functions->getBooking($_GET['id']);		
    	if ($data['viewed']!=2)
      {
    	 $db_ext=new DbExt;
  	    $params=array('viewed'=>2);	    
  	    $db_ext->updateData("{{bookingtable}}",$params,'booking_id',$data['booking_id']);
    	}
    }


    $tag   = '';
    $tag   = isset($data['booking_tag_id'])?(array)json_decode($data['booking_tag_id']):false;
  ?>
   <div class="form-group">
      <label class="control-label"><?php echo Yii::t("default","Number Of Guests")?></label>
      <?php echo CHtml::textField('number_guest',isset($data['number_guest'])?$data['number_guest']:''
         ,array(
         'class'=>'form-control',
         'data-validation'=>"required"
         ))
      ?>
   </div>

   <div class="form-group">
      <label class="control-label"><?php echo Yii::t("default","Date Of Booking")?></label>
      <?php //echo CHtml::hiddenField('date_booking',isset($data['date_booking'])?$data['date_booking']:'')?>
      
      <?php echo CHtml::textField('date_booking',
         isset($data['date_booking'])?$data['date_booking']:date('Y-m-d')			 
         ,array(
         'class'=>'mdate form-control ',
         'data-id'=>'date_booking',
         'data-validation'=>"required"
         ))
      ?>
   </div>
	<div class="form-group">
  	<label class="control-label"><?php echo Yii::t("default","Time")?></label>
    <div class="input-group" id="booking_id">
    <?php $website_time_picker_format=Yii::app()->functions->getOption("website_time_picker_format",$mtid);

        if($website_time_picker_format=="24") { ?>

           <input class="form-control" name="booking_time" id="booking_time" value="<?php print_r(isset($data['booking_time'])?$data['booking_time']:date('H:i'));?>" placeholder="Now">
        
        <?php } else if($website_time_picker_format=="12") { ?>

           <input class="form-control" name="booking_time" id="booking_time" value="<?php print_r(isset($data['booking_time'])?$data['booking_time']:date('h:i A'));?>" placeholder="Now" onchange="booking_time_set(this);" >
     
        <?php } ?>
      <div class="input-group-append">
        <button type="button" id="check-minutes" class="btn waves-effect waves-light btn-success">Check the minutes</button>
      </div>

    </div>
  </div>
   <h3 class="card-title"><?php echo Yii::t("default","Contact Information")?></h3>
   <hr>
   <div class="form-group">
      <label class="control-label"><?php echo Yii::t("default","Name")?></label>
      <?php echo CHtml::textField('booking_name',
         isset($data['booking_name'])?$data['booking_name']:''			 
         ,array(
         'class'=>'form-control character_only',
         'data-validation'=>"required"
         ))
      ?>
   </div>
   <div class="form-group">
      <label class="control-label"><?php echo Yii::t("default","Email")?></label>
      <?php echo CHtml::textField('email',
         isset($data['email'])?$data['email']:''			 		 
         ,array(
         'class'=>'form-control',
         'data-validation'=>"email"
         ))
      ?>
   </div>


   <?php $tagList=Yii::app()->functions->tagList(); ?>
   <?php if (is_array($tagList) && count($tagList)>=1){?>
      <div class="form-group">
        <label class="control-label"><?php echo Yii::t("default","Tag")?></label>
        <ul class="list-style-none">
          <?php foreach ((array)$tagList as $key=>$val){?>
            <li>
              <?php echo CHtml::checkBox('booking_tag_id[]',in_array($key,(array)$tag)?true:false,array('value'=>$key,'class'=>"filled-in",'id'=> 'tag_'.$val.'' ))?>
              <label for='tag_<?php echo $val; ?>' > <?php echo clearString($val);?> </label>
            </li>
          <?php } ?>
        </ul>
      </div>
    <?php } ?>
   <?php ?>

   <div class="form-group">
      <label class="control-label"><?php echo Yii::t("default","Mobile")?></label>
      <?php echo CHtml::textField('mobile',
         isset($data['mobile'])?$data['mobile']:''			 		 		 
         ,array(
         'class'=>'form-control table_booking_mobile',
         'data-validation'=>"required"
         ))?>
   </div>
   <div class="form-group">
      <label class="control-label"><?php echo Yii::t("default","Your Instructions")?></label>
      <?php echo CHtml::textArea('booking_notes',
         isset($data['booking_notes'])?$data['booking_notes']:''			 		 		 
         ,array(
         'class'=>'form-control'			 
         ))?>
   </div>
   <!--<div class="form-group">
      <label class="control-label"><?php echo Yii::t("default","Send Email Confirmation")?>?</label>
      <?php 
         echo CHtml::checkBox('send_email',
         true
         ,array('value'=>1,'class'=>"filled-in"))
         ?>
      </div>-->
   <div class="form-group">
      <label class="control-label"><?php echo Yii::t("default","Message to client")?></label>
      <?php 
         echo CHtml::textArea('message','',array(
           'class'=>'form-control'
         ));
      ?>
   </div>

   <div class="form-group">
      <label class="control-label"><?php echo Yii::t("default","Satus")?></label>
      <?php echo CHtml::dropDownList('status',isset($data['status'])?$data['status']:'',
         (array)bookingStatus(),array(
           'class'=>'booking_status form-control'
         ))
         ?>
   </div>
   <hr>
   <div class="form-group">
      <label class="control-label">&nbsp;</label>
      <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-info">
   </div>
</form>
<script type="text/javascript">
 
document.getElementById('number_guest').onkeypress = function (e) 
{
    //for numeric and dot value only
    if((e.keyCode < 48) || (e.keyCode > 57))
    {
      e.preventDefault();      
      return false;
    }
}

document.getElementById('mobile').onkeypress = function (e) 
{
  var str=document.getElementById('mobile').value;

  //for numeric and dot value only
  if((e.keyCode < 48) || (e.keyCode > 57))
  {
    e.preventDefault();      
    return false;
  }

  // for mobile no length
  if (str.length > 10)
  { 
    e.preventDefault();      
    return false;
  }
}

function booking_time_set(id) 
{
   var time24=id.value;
   var tmpArr = time24.split(':'), time12;
  
   if(+tmpArr[0] == 12) 
   {
      time12 = tmpArr[0] + ':' + tmpArr[1] + ' PM';
   } 
   else 
   {
      if(+tmpArr[0] == 00) 
      {
        time12 = '12:' + tmpArr[1] + ' AM';
      } 
      else 
      {
         if(+tmpArr[0] > 12) 
         {
           if((tmpArr[0]-12)<='9')
           { 
             time12 = ('0'+(tmpArr[0]-12)) + ':' + tmpArr[1] + ' PM';
           } 
           else
           {
            time12 = (+(tmpArr[0]-12)) + ':' + tmpArr[1] + ' PM';
           } 
         } 
         else 
         {
            time12 = tmpArr[0] + ':' + tmpArr[1] + ' AM'; 
         }
      }
   }   
   $("#booking_time").val(time12);  
}
</script>