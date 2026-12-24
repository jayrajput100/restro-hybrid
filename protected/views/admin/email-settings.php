<?php 
  $email_provider=getOptionA('email_provider');
  ?>
<form class="form-horizontal admin-settings-page forms" id="forms" >
  <?php echo CHtml::hiddenField('action','emailSettings')?>
  <div class="row">
    <div class="col-lg-12">
      <div class="card card-outline-primary">
        <div class="card-body">
          <ul class="nav nav-tabs customtab" role="tablist">
            <li class="nav-item"> <a class="nav-link active" data-toggle="tab" href="#phpmail" role="tab"><?php echo t("PHP Mail")?></a></li>
            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#smtp" role="tab"><?php echo t("SMTP")?></a></li>
            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#mandrill" role="tab"><?php echo t("Mandrill API")?></a></li>
            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#sendgrid" role="tab"><?php echo t("SendGrid")?></a></li>
            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#mailjet" role="tab"><?php echo t("MailJet")?></a></li>
            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#elasticemail" role="tab"><?php echo t("Elastic Email")?></a></li>
          </ul>
          <div class="tab-content">
            <div class="tab-pane p-20 active" id="phpmail" role="tabpanel">
              <label class="custom-control custom-radio">
              <?php 
                echo CHtml::radioButton('email_provider',
                 $email_provider=="phpmail"?true:false
                 ,array(
                  'class'=>"custom-control-input",
                  'value'=>"phpmail"
                ));
                echo "<span class=\"custom-control-label\">".t("php mail functions")."</span>";
                ?></label>
            </div>
            <div class="tab-pane  p-20" id="smtp" role="tabpanel">
              <div class="form-group">
                <label class="custom-control custom-radio">
                <?php 
                  echo CHtml::radioButton('email_provider',
                   $email_provider=="smtp"?true:false
                   ,array(
                    'class'=>"custom-control-input",
                    'value'=>'smtp'
                  ));
                  echo "<span class=\"custom-control-label\">".t("SMTP")."</span>";
                  ?></label>
              </div>
              <div class="form-group">
                <label class="control-label"><?php echo Yii::t("default","SMTP host")?></label>
                <?php 
                  echo CHtml::textField('smtp_host',
                   Yii::app()->functions->getOptionAdmin('smtp_host'),
                   array('class'=>"form-control"))?>
              </div>
              <div class="form-group">
                <label class="control-label"><?php echo Yii::t("default","SMTP port")?></label>
                <?php 
                  echo CHtml::textField('smtp_port',
                   Yii::app()->functions->getOptionAdmin('smtp_port'),
                   array(
                     'class'=>"form-control numeric_only"    
                   ))
                   ?>
              </div>
              <div class="form-group">
                <label class="control-label"><?php echo Yii::t("default","Username")?></label>
                <?php 
                  echo CHtml::textField('smtp_username',
                   Yii::app()->functions->getOptionAdmin('smtp_username'),
                   array(
                     'class'=>"form-control"    
                   ))
                   ?>
              </div>
              <div class="form-group">
                <label class="control-label"><?php echo Yii::t("default","Password")?></label>
                <?php 
                  echo CHtml::textField('smtp_password',
                   Yii::app()->functions->getOptionAdmin('smtp_password'),
                   array(
                     'class'=>"form-control"    
                   ))
                   ?>
              </div>
              <div class="form-group">
                <label class="control-label"><?php echo Yii::t("default","SMTPSecure")?></label>
                <?php 
                  echo CHtml::dropDownList('smtp_secure',
                   getOptionA('smtp_secure')
                   ,array(
                     'tls'=>t("tls"),
                     'ssl'=>t("ssl"),
                   ));
                   ?>
              </div>
              <p class="uk-text-danger uk-text-small"><?php echo t("Note: When using SMTP make sure the port number is open in your server")?>.<br/>
                <?php echo t("You can ask your hosting to open this for you")?>. 
              </p>
            </div>
            <div class="tab-pane  p-20" id="mandrill" role="tabpanel">
              <div class="form-group">
                <label class="custom-control custom-radio">
                <?php 
                  echo CHtml::radioButton('email_provider',
                   $email_provider=="mandrill"?true:false
                   ,array(
                    'class'=>"custom-control-input",
                    'value'=>'mandrill'
                  ));
                  echo "<span class=\"custom-control-label\">".t("Mandrill API")."</span>";
                  ?></label>
              </div>
              <div class="form-group">
                <label class="control-label"><?php echo Yii::t("default","API KEY")?></label>
                <?php 
                  echo CHtml::textField('mandrill_api_key',
                   Yii::app()->functions->getOptionAdmin('mandrill_api_key'),
                   array(
                     'class'=>"form-control"    
                   ))
                   ?>
              </div>
              <p> <?php echo t("Create your account")?> <a href="http://mandrill.com" target="_blank">http://mandrill.com</a> </p>
            </div>
            <div class="tab-pane  p-20" id="sendgrid" role="tabpanel">
              <div class="form-group">
                <label class="custom-control custom-radio">
                <?php 
                  echo CHtml::radioButton('email_provider',
                   $email_provider=="sendgrid"?true:false
                   ,array(
                    'class'=>"custom-control-input",
                    'value'=>'sendgrid'
                  ));
                  echo "<span class=\"custom-control-label\">".t("SendGrid")."</span>";
                  ?></label>
              </div>
              <div class="form-group">
                <label class="control-label"><?php echo Yii::t("default","API KEY")?></label>
                <?php 
                  echo CHtml::textField('sendgrid_api_key',
                   getOptionA('sendgrid_api_key'),
                   array(
                     'class'=>"form-control"    
                   ))
                   ?>
              </div>
              <p> <?php echo t("Create your account")?> <a href="http://sendgrid.com/" target="_blank">http://sendgrid.com</a> </p>
            </div>
            <div class="tab-pane  p-20" id="mailjet" role="tabpanel">
              <div class="form-group">
                <label class="custom-control custom-radio">
                <?php 
                  echo CHtml::radioButton('email_provider',
                   $email_provider=="mailjet"?true:false
                   ,array(
                    'class'=>"custom-control-input",
                    'value'=>'mailjet'
                  ));
                  echo "<span class=\"custom-control-label\">".t("MailJet")."</span>";
                  ?></label>
              </div>
              <div class="form-group">
                <label class="control-label"><?php echo Yii::t("default","API KEY")?></label>
                <?php 
                  echo CHtml::textField('mailjet_api_key',
                   getOptionA('mailjet_api_key'),
                   array(
                     'class'=>"form-control"    
                   ))
                   ?>
              </div>
              <div class="form-group">
                <label class="control-label"><?php echo Yii::t("default","SECRET KEY")?></label>
                <?php 
                  echo CHtml::textField('mailjet_secret_key',
                   getOptionA('mailjet_secret_key'),
                   array(
                     'class'=>"form-control"    
                   ))
                   ?>
              </div>
              <p> <?php echo t("Create your account")?> <a href="http://mailjet.com/" target="_blank">http://mailjet.com</a> </p>
            </div>
            <div class="tab-pane  p-20" id="elasticemail" role="tabpanel">
              <div class="form-group">
                <label class="custom-control custom-radio">
                <?php 
                  echo CHtml::radioButton('email_provider',
                   $email_provider=="elasticemail"?true:false
                   ,array(
                    'class'=>"custom-control-input",
                    'value'=>'elasticemail'
                  ));
                  echo "<span class=\"custom-control-label\">".t("Elastic Email")."</span>";
                  ?></label>
              </div>
              <div class="form-group">
                <label class="control-label"><?php echo Yii::t("default","API KEY")?></label>
                <?php 
                  echo CHtml::textField('elastic_email_apikey',
                   getOptionA('elastic_email_apikey'),
                   array(
                     'class'=>"form-control"    
                   ))
                   ?>
              </div>
              <p> <?php echo t("Create your account")?> <a href="https://elasticemail.com/" target="_blank">https://elasticemail.com</a> </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="col-lg-12">
      <div class="card card-outline-primary">
        <div class="card-body">
          <div class="form-group">
            <label class="control-label"><?php echo t("Sender")?></label>
            <?php 
              echo CHtml::textField('global_admin_sender_email',
                getOptionA('global_admin_sender_email'),
                array(
                  'class'=>"form-control"    
                ))
                ?>
          </div>
          <div class="form-group">
            <?php 
              echo CHtml::checkBox('email_dsiabled_auto_break',
                getOptionA('email_dsiabled_auto_break'),array(
                 'class'=>"filled-in",
                 'value'=>1
               ));
               ?><label for="email_dsiabled_auto_break"><?php echo t("Disabled New Line")?></label>
            <p class="text-muted"> <?php echo t("This will remove the new line added in email content")?>. 
              <?php echo t("tick this if your content is in html format");?> 
            </p>
          </div>
          <div class="form-group" style="margin-top:50px;padding-bottom:30px;">
            <label class="control-label"></label>
            <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-info">
            <a href="javascript:;" class="test-email btn btn-info waves-effect waves-light"><?php echo t("Click here to send Test Email")?></a> 
          </div>
        </div>
      </div>
    </div>
  </div>
</form>