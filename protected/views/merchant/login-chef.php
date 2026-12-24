
<section id="wrapper">
  <div class="login-register" style="background-image:url(<?php echo Yii::app()->request->baseUrl; ?>/assets/images/background/login-register.jpg);">
    <div class="login-box card">
      <div class="card-body">
        <?php $name=Yii::app()->functions->getOptionAdmin('website_title');?>

      
        <form id="forms" class="form-horizontal form-material form frm-customer forms" onsubmit="return false;" method="POST">
          <?php echo CHtml::hiddenField("action",'chef_Login')?>
          <?php echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/merchant/cheforder")?>
          <?php if (isset($_GET['message'])): ?>
            <p class="uk-text-danger"><?php echo $_GET['message']; ?></p>
          <?php endif; ?>
          <h3 class="box-title m-b-20"><?php echo !empty($name)?$name:"Karinderia";?> <?php echo Yii::t("default","ChefLogin")?></h3>

            <div class="form-group">
              <div class="col-xs-12">
                <?php echo CHtml::textField('chef_email','',array('class'=>"form-control",'placeholder'=>Yii::t("default","Chef Email"),'data-validation'=>"required"));?>
              </div>
            </div>

            <div class="form-group">
              <div class="col-xs-12">
                <?php echo CHtml::passwordField('password','',array('class'=>"form-control",'placeholder'=>Yii::t("default","Password"),'data-validation'=>"required"));?>
              </div>
            </div>

            <?php if (getOptionA('captcha_merchant_login')==2):?>
              <?php GoogleCaptcha::displayCaptcha()?>
            <?php endif;?>

            <div class="form-group text-center m-t-20">
              <div class="col-xs-12">
                <button class="btn btn-info btn-lg btn-block text-uppercase waves-effect waves-light">
                <?php echo Yii::t("default","Log In")?></button>
              </div>
            </div>

        </form>
      </div>
    </div>
  </div>
</section>




