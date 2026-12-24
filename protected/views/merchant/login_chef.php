
<section id="wrapper">
  <div class="login-register" style="background-image:url(../assets/images/background/login-register.jpg);">
    <div class="login-box card">
      <div class="card-body">
        <?php $name=Yii::app()->functions->getOptionAdmin('website_title');?>


        <h3 class="uk-h3"><?php echo !empty($name)?$name:"Karinderia";?> <?php echo Yii::t("default","ChefLogin")?></h3>

        <?php //echo "<pre>"; print_r($_SESSION['kr_chef']); ?>
      


        <form id="forms" class="uk-form forms" onsubmit="return false;" method="POST">
          <?php echo CHtml::hiddenField("action",'chefLogin')?>
          <?php echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/merchant/chefdashboard")?>
          <?php if (isset($_GET['message'])):?>
            <p class="uk-text-danger"><?php echo $_GET['message']; ?></p>
          <?php endif; ?>

            <div class="form-group">
              <div class="col-xs-12">
                <i class="uk-icon-user"></i>
                <?php echo CHtml::textField('chef_email','',array('class'=>"form-control",'placeholder'=>Yii::t("default","chef_email"),'data-validation'=>"required"));?>
              </div>
            </div>

            <div class="form-group">
              <div class="col-xs-12">
                <i class="uk-icon-lock"></i>
                <?php echo CHtml::passwordField('password','',array('class'=>"form-control",'placeholder'=>Yii::t("default","Password"),'data-validation'=>"required"));?>
              </div>
            </div>

            <?php if (getOptionA('captcha_merchant_login')==2):?>
              <?php GoogleCaptcha::displayCaptcha()?>
            <?php endif;?>

            <div class="form-group text-center m-t-20">
              <div class="col-xs-12">
                <button class="btn btn-info btn-lg btn-block text-uppercase waves-effect waves-light">
                <?php echo Yii::t("default","Sign In")?> <i class="uk-icon-chevron-circle-right"></i></button>
              </div>
            </div>

        </form>
      </div>
    </div>
  </div>
</section>




<!--<div class="login_wrap">
  <div class="login_logo"></div>
  <div class="sort-panel sort-panel-box uk-width-medium-1-3">
    <?php $name=Yii::app()->functions->getOptionAdmin('website_title');?>
    <h3 class="uk-h3"><?php echo !empty($name)?$name:"Karinderia";?> <?php echo Yii::t("default","Merchant Administration")?></h3>
    <form id="forms" class="uk-form forms" onsubmit="return false;" method="POST">
      <?php echo CHtml::hiddenField("action",'chefLogin')?>
      <?php echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/merchant/chefdashboard")?>
      <?php if (isset($_GET['message'])):?>
        <p class="uk-text-danger"><?php echo $_GET['message']?></p>
      <?php endif;?>
       <div class="form-group">
          <div class="uk-form-icon uk-width-1">
            <i class="uk-icon-user"></i>
            <?php echo CHtml::textField('chef_email','',array('class'=>"uk-width-1",'placeholder'=>Yii::t("default","chef_email"),'data-validation'=>"required"));?>
          </div>
        </div>
        <div class="form-group">
          <div class="uk-form-icon uk-width-1">
            <i class="uk-icon-lock"></i>
            <?php echo CHtml::passwordField('password','',array('class'=>"uk-width-1",'placeholder'=>Yii::t("default","Password"),'data-validation'=>"required"));?>
          </div>
        </div>

        <?php if (getOptionA('captcha_merchant_login')==2):?>
          <?php GoogleCaptcha::displayCaptcha()?>
        <?php endif;?>

        <div class="form-group">
          <button class="btn btn-info waves-effect waves-light uk-width-1">
          <?php echo Yii::t("default","Sign In")?> <i class="uk-icon-chevron-circle-right"></i></button>
        </div>
    </form>
  </div>
</div> -->
<!--END login_wrap-->