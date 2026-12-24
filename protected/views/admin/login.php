<section id="wrapper">
  <div class="login-register" style="background-image:url(<?php echo Yii::app()->request->baseUrl; ?>/assets/images/background/login-register.jpg);">
    <div class="login-box card">
      <div class="card-body">
        <?php $name=Yii::app()->functions->getOptionAdmin('website_title');?>
        <form class="form-horizontal form-material forms" id="forms"  onsubmit="return false;" method="POST">
          <?php echo CHtml::hiddenField("action",'login')?> 
          <?php echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/admin")?>
          <?php FunctionsV3::addCsrfToken();?>
          <?php if (isset($_GET['message'])):?>
          <p class="uk-text-danger"><?php echo $_GET['message']?></p>
          <?php endif;?>
          <h3 class="box-title m-b-20"> <?php echo !empty($name)?$name:"Karinderia";?> <?php echo Yii::t("default","Administration")?></h3>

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
              <?php if (getOptionA('captcha_admin_login')==2):?>
              <?php GoogleCaptcha::displayCaptcha()?>
              <?php endif;?>
              <button class="btn btn-info btn-lg btn-block text-uppercase waves-effect waves-light">Log In</button>
            </div>
          </div>
        </form>
        <form class="form-horizontal mt-frm" id="mt-frm" onsubmit="return false;" method="POST">
          <?php echo CHtml::hiddenField("action",'adminForgotPass')?>
          <div class="form-group ">
            <div class="col-xs-12">
              <h3><?php echo Yii::t("default","Forgot Password")?></h3>
              <p class="text-muted">Enter your Email and instructions will be sent to you! </p>
            </div>
          </div>
          <div class="form-group ">
            <div class="col-xs-12"> 
              <?php echo CHtml::textField('email_address','',array('class'=>"form-control",'placeholder'=>Yii::t("default","Email address"),
       'required'=>"required"
       ));?> </div>
          </div>

          <div class="form-group row">
            <div class="col-md-12 font-14"> <a href="javascript:void(0)" id="to-login" class="text-dark pull-right"><?php echo Yii::t("default","Login Form")?></a> </div>
          </div>
          <div class="form-group text-center m-t-20">
            <div class="col-xs-12">
              <button class="btn btn-primary btn-lg btn-block text-uppercase waves-effect waves-light">Reset</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>
