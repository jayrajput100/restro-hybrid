<section id="wrapper">
  <div class="login-register" style="background-image:url(<?php echo Yii::app()->request->baseUrl; ?>/assets/images/background/login-register.jpg);">
    <div class="login-box card">
      <div class="card-body">
        <?php $name=Yii::app()->functions->getOptionAdmin('website_title');?>
        <form class="form-horizontal form-material form frm-customer forms" id="forms"  onsubmit="return false;" method="POST">
          <?php echo CHtml::hiddenField("action",'merchantLogin')?> 
          <?php echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/merchant")?>
          <?php FunctionsV3::addCsrfToken();?>
          <?php if (isset($_GET['message'])):?>
          <p class="uk-text-danger"><?php echo $_GET['message']?></p>
          <?php endif;?>
          <h3 class="box-title m-b-20"><?php echo !empty($name)?$name:"Karinderia";?> <?php echo Yii::t("default","Merchant Administration")?></h3>

          <div class="form-group">
            <div class="col-xs-12"> 
              <?php echo CHtml::textField('username','',array('class'=>"form-control",'placeholder'=>Yii::t("default","Username"),'required'=>"required"));?> 
            </div>
          </div>

          <div class="form-group">
            <div class="col-xs-12"> 
              <?php echo CHtml::passwordField('password','',array('class'=>"form-control",'placeholder'=>Yii::t("default","Password"),'required'=>"required"));?> 
            </div>
          </div>

          <div class="form-group row">
            <div class="col-md-12 font-14"> 
              <a href="javascript:void(0)" id="to-recover" class="text-dark pull-right"><?php echo Yii::t("default","Forgot Password")?>?</a> </div>
          </div>
          <div class="form-group text-center m-t-20">
            <div class="col-xs-12">
              <?php if (getOptionA('captcha_merchant_login')==2):?>
              <?php GoogleCaptcha::displayCaptcha()?>
              <?php endif;?>
              <button class="btn btn-info btn-lg btn-block text-uppercase waves-effect waves-light">Log In</button>
            </div>
          </div>
        </form>
        <form id="mt-frm" class="frm-customer mt-frm" onsubmit="return false;" method="POST">
          <?php echo CHtml::hiddenField("action",'merchantForgotPass')?>
          <h4><?php echo Yii::t("default","Forgot Password")?></h4>
          <div class="form-group">
            <div class="uk-form-icon uk-width-1">
              <i class="uk-icon-envelope"></i>
              <?php echo CHtml::textField('email_address','',array('class'=>"form-control",'placeholder'=>Yii::t("default","Email address"),'data-validation'=>"required"));?>
            </div>
          </div>
          <div class="form-group text-center m-t-20">
            <div class="col-xs-12">
              <button class="btn btn-info btn-lg btn-block text-uppercase waves-effect waves-light">
                <?php echo Yii::t("default","Submit")?> <i class="uk-icon-chevron-circle-right"></i>
              </button>
             </div>
          </div>
          <div class="form-group m-b-0">
            <div class="col-sm-12 text-center">
              <div>Already have an account? <a href="javascript:;" class="mt-login-link"><?php echo Yii::t("default","Login")?></a></div>
            </div>
          </div>
        </form>
        <form class="form-horizontal mt-frm" id="mt-frm" onsubmit="return false;" method="POST">
          <?php echo CHtml::hiddenField("action",'merchantChangePassword')?>
          <?php echo CHtml::hiddenField("email",'')?>
          <h6><?php echo Yii::t("default","Enter Verification Code & Your New Password")?></h6>

          <div class="form-group ">
            <div class="col-xs-12">
              <h3><?php echo Yii::t("default","Forgot Password")?></h3>
              <p class="text-muted">Enter your Email and instructions will be sent to you! </p>
            </div>
          </div>
         <div class="form-group">
            <div class="uk-form-icon uk-width-1">
              <i class="uk-icon-unlock"></i>
              <?php echo CHtml::textField('lost_password_code','',array('class'=>"form-control",'placeholder'=>Yii::t("default","Code"),'data-validation'=>"required"));?>
            </div>
          </div>
          <div class="form-group">
            <div class="uk-form-icon uk-width-1">
              <i class="uk-icon-lock"></i>
              <?php echo CHtml::passwordField('new_password','',array('class'=>"form-control",'placeholder'=>Yii::t("default","New Password"),'data-validation'=>"required"));?>
            </div>
          </div>

          <div class="form-group text-center m-t-20">
            <div class="col-xs-12">
              <button class="btn btn-info btn-lg btn-block text-uppercase waves-effect waves-light">
                <?php echo Yii::t("default","Submit")?> <i class="uk-icon-chevron-circle-right"></i>
              </button>
             </div>
          </div>
          <div class="form-group m-b-0">
            <div class="col-sm-12 text-center">
              <div>Already have an account? <a href="javascript:;" class="mt-login-link"><?php echo Yii::t("default","Login")?></a></div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>
