
<form id="forms" class="form-horizontal">
  <?php echo CHtml::hiddenField('action','smsSettings')?>
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo t("Restaurant SMS Settings")?></h4>
      </div>
      <div class="card-body">
        <div class="form-group">
          <?php 
  echo CHtml::checkBox('mechant_sms_enabled',
  Yii::app()->functions->getOptionAdmin('mechant_sms_enabled')=="yes"?true:false
  ,array(
    'value'=>"yes",
    'class'=>"filled-in"
  ))
  ?>
          <label for="mechant_sms_enabled"><?php echo Yii::t("default","Disabled SMS on restaurant")?>?</label>
        </div>
        <div class="form-group">
          <?php 
  echo CHtml::checkBox('mechant_sms_purchase_disabled',
  Yii::app()->functions->getOptionAdmin('mechant_sms_purchase_disabled')=="yes"?true:false
  ,array(
    'value'=>"yes",
    'class'=>"filled-in"
  ))
  ?>
          <label for="mechant_sms_purchase_disabled"><?php echo Yii::t("default","Use admin SMS credits to send SMS")?>?</label>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo t("SMS Gateway to use when sending SMS")?></h4>
      </div>
      <div class="card-body">
        <ul class="nav nav-tabs customtab" role="tablist">
          <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#twilio" role="tab"><?php echo t("Twilio")?></a></li>
           <!--<li class="nav-item" ><a class="nav-link" data-toggle="tab" href="#nexmo" role="tab"><?php echo t("Nexmo")?></a></li>
          <li class="nav-item" ><a class="nav-link" data-toggle="tab" href="#clickatell" role="tab"><?php echo t("Clickatell")?></a></li>
          <li class="nav-item" ><a class="nav-link" data-toggle="tab" href="#bhashsms" role="tab"><?php echo t("BHASHSMS")?></a></li>
          <li class="nav-item" ><a class="nav-link" data-toggle="tab" href="#smsglobal" role="tab"><?php echo t("SMSGlobal")?></a></li>
          <li class="nav-item" ><a class="nav-link" data-toggle="tab" href="#swift" role="tab"><?php echo t("Swift SMS gateway")?></a></li>
          <li class="nav-item" ><a class="nav-link" data-toggle="tab" href="#solutionsinfini" role="tab"><?php echo t("Solutionsinfini")?></a></li>
          <li class="nav-item" ><a class="nav-link" data-toggle="tab" href="#plivo" role="tab"><?php echo t("plivo")?></a></li>
          <li class="nav-item" ><a class="nav-link" data-toggle="tab" href="#msg91" role="tab"><?php echo t("msg91")?></a></li>
          <li class="nav-item" ><a class="nav-link" data-toggle="tab" href="#spothit" role="tab"><?php echo t("Spot-hit")?></a></li>-->
          <!--<li class="<?php echo $provider_selected=="libonet"?"uk-active":"";?>" ><a href="#"><?php echo t("Libonet")?></a></li>-->
        </ul>
        <div class="tab-content">
          <div class="tab-pane p-20 active" id="twilio" role="tabpanel"> 
            <!--TWILIO-->
            
            <div class="form-group">
              <label class="custom-control custom-radio">
                <?php 
   echo CHtml::radioButton('sms_provider',
$provider_selected=="twilio"?true:false
,array(
'class'=>"custom-control-input",
'value'=>"twilio"
));
  ?>
                <span class="custom-control-label"><?php echo t("Enabled")?></span></label>
            </div>
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Sender ID")?></label>
              <?php 
  echo CHtml::textField('sms_sender_id',
  Yii::app()->functions->getOptionAdmin('sms_sender_id')
  ,array(
    'class'=>"form-control",
    //'data-validation'=>"required"
  ))
  ?>
            </div>
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Account SID")?></label>
              <?php 
  echo CHtml::textField('sms_account_id',
  Yii::app()->functions->getOptionAdmin('sms_account_id')
  ,array(
    'class'=>"form-control",
    //'data-validation'=>"required"
  ))
  ?>
            </div>
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","AUTH Token")?></label>
              <?php 
  echo CHtml::textField('sms_token',
  Yii::app()->functions->getOptionAdmin('sms_token')
  ,array(
    'class'=>"form-control",
    //'data-validation'=>"required"
  ))
  ?>
            </div>
            <br/>
            <?php echo t("get your account on")?> <a target="_blank"a href="https://www.twilio.com/">https://www.twilio.com/</a> </div>
          <!--NEXMO-->
          
          <div class="tab-pane  p-20" id="nexmo" role="tabpanel">
            <div class="form-group">
              <label class="custom-control custom-radio">
                <?php 
   echo CHtml::radioButton('sms_provider',
$provider_selected=="nexmo"?true:false
,array(
'class'=>"custom-control-input",
'value'=>'nexmo'
));
  ?>
                <span class="custom-control-label"><?php echo t("Enabled")?></span></label>
            </div>
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Sender")?></label>
              <?php 
  echo CHtml::textField('nexmo_sender_id',
  Yii::app()->functions->getOptionAdmin('nexmo_sender_id')
  ,array(
    'class'=>"form-control"    
  ))
  ?>
            </div>
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Key")?></label>
              <?php 
  echo CHtml::textField('nexmo_key',
  Yii::app()->functions->getOptionAdmin('nexmo_key')
  ,array(
    'class'=>"form-control"    
  ))
  ?>
            </div>
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Secret")?></label>
              <?php 
  echo CHtml::textField('nexmo_secret',
  Yii::app()->functions->getOptionAdmin('nexmo_secret')
  ,array(
    'class'=>"form-control"    
  ))
  ?>
            </div>
            <div class="form-group">
              <?php 
  echo CHtml::checkBox('nexmo_use_curl',
  Yii::app()->functions->getOptionAdmin('nexmo_use_curl')==1?true:false
  ,array(
    'value'=>1,
    'class'=>"filled-in"
  ))
  ?>
              <label for="nexmo_use_curl"><?php echo Yii::t("default","Use CURL")?>?</label>
            </div>
            <div class="form-group">
              <?php 
  echo CHtml::checkBox('nexmo_use_unicode',
  Yii::app()->functions->getOptionAdmin('nexmo_use_unicode')==1?true:false
  ,array(
    'value'=>1,
    'class'=>"filled-in"
  ))
  ?>
              <label for="nexmo_use_unicode"><?php echo Yii::t("default","Use Unicode")?>?</label>
            </div>
            <br/>
            <?php echo t("get your account on")?> <a target="_blank"a href="https://www.nexmo.com/">https://www.nexmo.com/</a> </div>
          <!--Clickatell-->
          <div class="tab-pane  p-20" id="clickatell" role="tabpanel">
            <div class="form-group">
              <label class="custom-control custom-radio">
                <?php 
   echo CHtml::radioButton('sms_provider',
$provider_selected=="clickatell"?true:false
,array(
'class'=>"custom-control-input",
'value'=>'clickatell'
));
  ?>
                <span class="custom-control-label"><?php echo t("Enabled")?></span></label>
            </div>
            <!-- <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","User")?></label>
              <?php 
  echo CHtml::textField('clickatel_user',
  Yii::app()->functions->getOptionAdmin('clickatel_user')
  ,array(
    'class'=>"form-control"    
  ))
  ?>
            </div>
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Password")?></label>
              <?php 
  echo CHtml::textField('clickatel_password',
  Yii::app()->functions->getOptionAdmin('clickatel_password')
  ,array(
    'class'=>"form-control"    
  ))
  ?>
            </div>
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Sender")?></label>
              <?php 
  echo CHtml::textField('clickatel_sender',
  Yii::app()->functions->getOptionAdmin('clickatel_sender')
  ,array(
    'class'=>"form-control"    
  ))
  ?>
            </div> -->
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","API ID")?></label>
              <?php 
  echo CHtml::textField('clickatel_api_id',
  Yii::app()->functions->getOptionAdmin('clickatel_api_id')
  ,array(
    'class'=>"form-control"    
  ))
  ?>
            </div>
            <div class="form-group">
              <?php 
  echo CHtml::checkBox('clickatel_use_curl',
  Yii::app()->functions->getOptionAdmin('clickatel_use_curl')==1?true:false
  ,array(
    'value'=>1,
    'class'=>"filled-in"
  ))
  ?>
              <label for="clickatel_use_curl"><?php echo Yii::t("default","Use CURL")?>?</label>
            </div>
            <div class="form-group">
              <?php 
  echo CHtml::checkBox('clickatel_use_unicode',
  Yii::app()->functions->getOptionAdmin('clickatel_use_unicode')==1?true:false
  ,array(
    'value'=>1,
    'class'=>"filled-in"
  ))
  ?>
              <label for="clickatel_use_unicode"><?php echo Yii::t("default","Use Unicode")?>?</label>
            </div>
            <br/>
            <?php echo t("get your account on")?> <a target="_blank"a href="https://www.clickatell.com/">https://www.clickatell.com/</a> </div>
          <!--BHASHSMS-->
          <div class="tab-pane  p-20" id="bhashsms" role="tabpanel">
            <div class="form-group">
              <label class="custom-control custom-radio">
                <?php 
   echo CHtml::radioButton('sms_provider',
$provider_selected=="bhashsms"?true:false
,array(
'class'=>"custom-control-input",
'value'=>'bhashsms'
));
  ?>
                <span class="custom-control-label"><?php echo t("Enabled")?></span></label>
            </div>
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","User")?></label>
              <?php 
  echo CHtml::textField('bhashsms_user',
  Yii::app()->functions->getOptionAdmin('bhashsms_user')
  ,array(
    'class'=>"form-control"    
  ))
  ?>
            </div>
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Password")?></label>
              <?php 
  echo CHtml::textField('bhashsms_pass',
  Yii::app()->functions->getOptionAdmin('bhashsms_pass')
  ,array(
    'class'=>"form-control"    
  ))
  ?>
            </div>
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Sender ID")?></label>
              <?php 
  echo CHtml::textField('bhashsms_senderid',
  Yii::app()->functions->getOptionAdmin('bhashsms_senderid')
  ,array(
    'class'=>"form-control"    
  ))
  ?>
            </div>
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","SMS Type")?></label>
              <?php 
  echo CHtml::dropDownList('bhashsms_smstype',Yii::app()->functions->getOptionAdmin('bhashsms_smstype'),array(
    'normal'=>t("normal"),
    'flash'=>t("flash"),
    'unicode'=>t("unicode"),
  ),array(
		'class'=>'form-control',
		
		))
  ?>
            </div>
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Priority")?></label>
              <?php 
  echo CHtml::dropDownList('bhashsms_priority',Yii::app()->functions->getOptionAdmin('bhashsms_priority'),array(
    'ndnd'=>t("ndnd"),
    'dnd'=>t("dnd")    
  ),array(
		'class'=>'form-control',
		
		))
  ?>
            </div>
            <div class="form-group">
              <?php 
  echo CHtml::checkBox('bhashsms_use_curl',
  Yii::app()->functions->getOptionAdmin('bhashsms_use_curl')==1?true:false
  ,array(
    'value'=>1,
    'class'=>"filled-in"
  ))
  ?>
              <label for="bhashsms_use_curl"><?php echo Yii::t("default","Use CURL")?>?</label>
            </div>
          </div>
          <!--SMSGlobal-->
          <div class="tab-pane  p-20" id="smsglobal" role="tabpanel">
            <div class="form-group">
              <label class="custom-control custom-radio">
                <?php 
   echo CHtml::radioButton('sms_provider',
$provider_selected=="smsglobal"?true:false
,array(
'class'=>"custom-control-input",
'value'=>'smsglobal'
));
  ?>
                <span class="custom-control-label"><?php echo t("Enabled")?></span></label>
            </div>
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Sender ID")?></label>
              <?php 
  echo CHtml::textField('smsglobal_senderid',
  Yii::app()->functions->getOptionAdmin('smsglobal_senderid')
  ,array(
    'class'=>"form-control"    
  ))
  ?>
            </div>
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","API username")?></label>
              <?php 
  echo CHtml::textField('smsglobal_username',
  Yii::app()->functions->getOptionAdmin('smsglobal_username')
  ,array(
    'class'=>"form-control"    
  ))
  ?>
            </div>
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","API password")?></label>
              <?php 
  echo CHtml::textField('smsglobal_password',
  Yii::app()->functions->getOptionAdmin('smsglobal_password')
  ,array(
    'class'=>"form-control"    
  ))
  ?>
            </div>
            <br/>
            <?php echo t("get your account on")?> <a target="_blank"a href="https://www.smsglobal.com/">https://www.smsglobal.com/</a> </div>
          <!--Swift SMS gateway-->
          <div class="tab-pane  p-20" id="swift" role="tabpanel">
            <div class="form-group">
              <label class="custom-control custom-radio">
                <?php 
   echo CHtml::radioButton('sms_provider',
$provider_selected=="swift"?true:false
,array(
'class'=>"custom-control-input",
'value'=>'swift'
));
  ?>
                <span class="custom-control-label"><?php echo t("Enabled")?></span></label>
            </div>
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Account Key")?></label>
              <?php 
  echo CHtml::textField('swift_accountkey',
  Yii::app()->functions->getOptionAdmin('swift_accountkey')
  ,array(
    'class'=>"form-control"    
  ))
  ?>
            </div>
            <div class="form-group">
              <?php 
  echo CHtml::checkBox('swift_usecurl',
  Yii::app()->functions->getOptionAdmin('swift_usecurl')==2?true:false
  ,array(
    'value'=>2,
    'class'=>"filled-in"
  ))
  ?>
              <label for="swift_usecurl"><?php echo Yii::t("default","Use CURL")?>?</label>
            </div>
            <br/>
            <?php echo t("get your account on")?> <a target="_blank"a href="http://smsgateway.ca">http://smsgateway.ca</a> </div>
          <!--Solutionsinfini-->
          <div class="tab-pane  p-20" id="solutionsinfini" role="tabpanel">
            <div class="form-group">
              <label class="custom-control custom-radio">
                <?php 
   echo CHtml::radioButton('sms_provider',
$provider_selected=="solutionsinfini"?true:false
,array(
'class'=>"custom-control-input",
'value'=>'solutionsinfini'
));
  ?>
                <span class="custom-control-label"><?php echo t("Enabled")?></span></label>
            </div>
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","API Key")?></label>
              <?php 
  echo CHtml::textField('solutionsinfini_apikey',
  Yii::app()->functions->getOptionAdmin('solutionsinfini_apikey')
  ,array(
    'class'=>"form-control"    
  ))
  ?>
            </div>
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Sender ID")?></label>
              <?php 
  echo CHtml::textField('solutionsinfini_sender',
  Yii::app()->functions->getOptionAdmin('solutionsinfini_sender')
  ,array(
    'class'=>"form-control"    
  ))
  ?>
            </div>
            <div class="form-group">
              <?php 
  echo CHtml::checkBox('solutionsinfini_usecurl',
  Yii::app()->functions->getOptionAdmin('solutionsinfini_usecurl')==2?true:false
  ,array(
    'value'=>2,
    'class'=>"filled-in"
  ))
  ?>
              <label for="solutionsinfini_usecurl"><?php echo Yii::t("default","Use CURL")?>?</label>
            </div>
            <div class="form-group">
              <?php 
  echo CHtml::checkBox('solutionsinfini_useunicode',
  Yii::app()->functions->getOptionAdmin('solutionsinfini_useunicode')==2?true:false
  ,array(
    'value'=>2,
    'class'=>"filled-in"
  ))
  ?>
              <label for="solutionsinfini_useunicode"><?php echo Yii::t("default","Use Unicode")?>?</label>
            </div>
            <br/>
            <?php echo t("get your account on")?> <a target="_blank"a href="http://solutionsinfini.com/">http://solutionsinfini.com/</a> </div>
          <!--plivo-->
          <div class="tab-pane  p-20" id="plivo" role="tabpanel">
            <div class="form-group">
              <label class="custom-control custom-radio">
                <?php 
   echo CHtml::radioButton('sms_provider',
$provider_selected=="plivo"?true:false
,array(
'class'=>"custom-control-input",
'value'=>'plivo'
));
  ?>
                <span class="custom-control-label"><?php echo t("Enabled")?></span></label>
            </div>
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Auth ID")?></label>
              <?php 
  echo CHtml::textField('plivo_auth_id',
  Yii::app()->functions->getOptionAdmin('plivo_auth_id')
  ,array(
    'class'=>"form-control"    
  ))
  ?>
            </div>
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Auth Token")?></label>
              <?php 
  echo CHtml::textField('plivo_auth_token',
  Yii::app()->functions->getOptionAdmin('plivo_auth_token')
  ,array(
    'class'=>"form-control"    
  ))
  ?>
            </div>
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Sender Number")?></label>
              <?php 
  echo CHtml::textField('plivo_sender_number',
  Yii::app()->functions->getOptionAdmin('plivo_sender_number')
  ,array(
    'class'=>"form-control"    
  ))
  ?>
            </div>
          </div>
          <!--msg91-->
          <div class="tab-pane  p-20" id="msg91" role="tabpanel">
            <div class="form-group">
              <label class="custom-control custom-radio">
                <?php 
   echo CHtml::radioButton('sms_provider',
$provider_selected=="msg91"?true:false
,array(
'class'=>"custom-control-input",
'value'=>'msg91'
));
  ?>
                <span class="custom-control-label"><?php echo t("Enabled")?></span></label>
            </div>
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Auth Key")?></label>
              <?php 
  echo CHtml::textField('msg91_authkey',
  Yii::app()->functions->getOptionAdmin('msg91_authkey')
  ,array(
    'class'=>"form-control"    
  ))
  ?>
            </div>
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Sender ID")?></label>
              <?php 
  echo CHtml::textField('msg91_senderid',
  Yii::app()->functions->getOptionAdmin('msg91_senderid')
  ,array(
    'class'=>"form-control"    
  ))
  ?>
            </div>
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Route")?></label>
              <?php 
  echo CHtml::dropDownList('msg91_route',
  getOptionA('msg91_route'),array(
    'default'=>"Default",
    1=>t("Promotional"),
    4=>t("Transactional SMS"),
  ),array(
		'class'=>'form-control',
		
		))
  ?>
            </div>
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Send unicode message")?></label>
              <?php 
  echo CHtml::checkBox('msg91_unicode',
  getOptionA('msg91_unicode')==1?true:false
  ,array(
    'value'=>1
  ))
  ?>
            </div>
            <p> <?php echo t("Your delivery report ulr is")?>: <b><?php echo websiteUrl()."/msg91DeliveryReport"?></b> </p>
          </div>
          <!--Spot-hit-->
          <div class="tab-pane  p-20" id="spothit" role="tabpanel">
            <div class="form-group">
              <label class="custom-control custom-radio">
                <?php 
   echo CHtml::radioButton('sms_provider',
$provider_selected=="spothit"?true:false
,array(
'class'=>"custom-control-input",
'value'=>'spothit'
));
  ?>
                <span class="custom-control-label"><?php echo t("Enabled")?></span></label>
            </div>
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","API Key")?></label>
              <?php 
  echo CHtml::textField('spothit_apikey',
  Yii::app()->functions->getOptionAdmin('spothit_apikey')
  ,array(
    'class'=>"form-control"    
  ))
  ?>
            </div>
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","SMS Type")?></label>
              <?php 
  echo CHtml::dropDownList('spothit_sms_type',Yii::app()->functions->getOptionAdmin('spothit_sms_type'),array(
    'premium'=>t("premium"),
    'lowcost'=>t("lowcost"),    
  ),array(
		'class'=>'form-control',
		
		))
  ?>
            </div>
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Sender")?></label>
              <?php 
  echo CHtml::textField('spothit_sender',
  Yii::app()->functions->getOptionAdmin('spothit_sender')
  ,array(
    'class'=>"form-control",
    'placeholder'=>t("Optional (only Premium SMS)")
  ))
  ?>
            </div>
            <div class="form-group">
              <?php 
  echo CHtml::checkBox('spothit_truncated',
  Yii::app()->functions->getOptionAdmin('spothit_truncated')==1?true:false
  ,array(
    'value'=>1,
    'class'=>"filled-in"
  ))
  ?>
              <label for="spothit_truncated"><?php echo Yii::t("default","truncated")?></label>
              <span><?php echo t("Optional if you want to truncates the message to 160 characters")?></span> </div>
            <div class="form-group">
              <?php 
  echo CHtml::checkBox('spothit_use_curl',
  Yii::app()->functions->getOptionAdmin('spothit_use_curl')==1?true:false
  ,array(
    'value'=>1,
    'class'=>"filled-in"
  ))
  ?>
              <label for="spothit_use_curl"><?php echo Yii::t("default","Use CURL")?>?</label>
            </div>
          </div>
          <!--Libonet-->
          <div class="tab-pane  p-20" id="libonet" role="tabpanel">
            <div class="form-group">
              <label class="control-label"><?php echo t("Enabled")?></label>
              <label class="custom-control custom-radio">
                <?php 
   echo CHtml::radioButton('sms_provider',
$provider_selected=="libonet"?true:false
,array(
'class'=>"custom-control-input",
'value'=>"libonet"
));
  ?>
              </label>
            </div>
            <div class="form-group">
              <?php 
  echo CHtml::textField('libonet_username',
  Yii::app()->functions->getOptionAdmin('libonet_username')
  ,array(
    'class'=>"form-control"    
  ))
  ?>
              <label for="libonet_username"><?php echo t("Username")?></label>
            </div>
            <div class="form-group">
              <label class="control-label"><?php echo t("Password")?></label>
              <?php 
  echo CHtml::passwordField('libonet_password',
  Yii::app()->functions->getOptionAdmin('libonet_password')
  ,array(
    'class'=>"form-control"    
  ))
  ?>
            </div>
            <div class="form-group">
              <label class="control-label"><?php echo t("Sender")?></label>
              <?php 
  echo CHtml::textField('libonet_sender',
  Yii::app()->functions->getOptionAdmin('libonet_sender')
  ,array(
    'class'=>"form-control"    
  ))
  ?>
            </div>
            <div class="form-group">
              <?php 
  echo CHtml::checkBox('libonet_use_curl',
  Yii::app()->functions->getOptionAdmin('libonet_use_curl')==1?true:false
  ,array(
    'value'=>1,
    'class'=>"filled-in"
  ))
  ?>
              <label for="libonet_use_curl"><?php echo Yii::t("default","Use CURL")?>?</label>
            </div>
            <div class="form-group">
              <?php 
  echo CHtml::checkBox('libonet_use_unicode',
  Yii::app()->functions->getOptionAdmin('libonet_use_unicode')==1?true:false
  ,array(
    'value'=>1,
    'class'=>"filled-in"
  ))
  ?>
              <label for="libonet_use_unicode"><?php echo Yii::t("default","Use Unicode")?>?</label>
            </div>
            </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="form-group" style="margin-top:20px;">
    <label class="control-label"></label>
    <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-info">
    <a href="javascript:;" class="btn btn-info waves-effect waves-light test-sms"><?php echo t("Test SMS")?></a> </div>
</form>
