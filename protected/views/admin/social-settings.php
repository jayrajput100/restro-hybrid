
<form id="forms" class="form-horizontal">
  <?php echo CHtml::hiddenField('action','adminSocialSettings')?>
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white">Setting</h4>
      </div>
      <div class="card-body">
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t('default',"Default Share text")?></label>
          <?php 
echo CHtml::textArea('default_share_text',getOptionA('default_share_text'),array(
  'class'=>"form-control"
))
?>
        </div>
        <p class="text-muted" ><?php echo t("Available tags {merchant-name}")?></p>
        <div class="form-group">
          
          <?php echo CHtml::checkBox('social_flag',yii::app()->functions->getOptionAdmin('social_flag'),
array('value'=>1,'class'=>"filled-in"))?><label for="social_flag"><?php echo Yii::t('default',"Disabled Social Icon")?>?</label> </div>
        <div class="form-group">
          
          <?php echo CHtml::checkBox('admin_merchant_share',yii::app()->functions->getOptionAdmin('admin_merchant_share'),
array('value'=>1,'class'=>"filled-in"))?><label for="admin_merchant_share"><?php echo Yii::t('default',"Disabled restaurant share")?>?</label> </div>
      </div>
    </div>
  </div>
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo Yii::t('default',"Facebook")?></h4>
      </div>
      <div class="card-body">
        
        <div class="form-group">
          
          <?php echo CHtml::checkBox('fb_flag',yii::app()->functions->getOptionAdmin('fb_flag'),
array('value'=>1,'class'=>"filled-in"))?><label for="fb_flag"><?php echo Yii::t('default',"Disabled Facebook Login")?>?</label> </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t('default',"App ID")?></label>
          <?php echo CHtml::textField('fb_app_id',yii::app()->functions->getOptionAdmin('fb_app_id'),array(
'class'=>"form-control"
))?> </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t('default',"App Secret")?></label>
          <?php echo CHtml::textField('fb_app_secret',yii::app()->functions->getOptionAdmin('fb_app_secret'),array(
'class'=>"form-control"
) )?> </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t('default',"Facebook Page URL")?></label>
          <?php echo CHtml::textField('admin_fb_page',yii::app()->functions->getOptionAdmin('admin_fb_page'),array(
'class'=>"form-control"
))?> </div>
      </div>
    </div>
  </div>
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo Yii::t('default',"Twitter")?></h4>
      </div>
      <div class="card-body">
        
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t('default',"Twitter Page URL")?></label>
          <?php echo CHtml::textField('admin_twitter_page',yii::app()->functions->getOptionAdmin('admin_twitter_page'),array(
'class'=>"form-control"
))?> </div>
      </div>
    </div>
  </div>
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo Yii::t('default',"Google")?></h4>
      </div>
      <div class="card-body">
        
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t('default',"Google Page URL")?></label>
          <?php echo CHtml::textField('admin_google_page',yii::app()->functions->getOptionAdmin('admin_google_page'),array(
'class'=>"form-control"
))?> </div>
        <div class="form-group">
          
          <?php echo CHtml::checkBox('google_login_enabled',yii::app()->functions->getOptionAdmin('google_login_enabled'),
array('value'=>2,'class'=>"filled-in"))?><label for="google_login_enabled"><?php echo Yii::t('default',"Enabled Google Login")?>?</label> </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t('default',"Client ID")?></label>
          <?php echo CHtml::textField('google_client_id',
yii::app()->functions->getOptionAdmin('google_client_id'),array(
'class'=>"form-control"
))?> </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t('default',"Client Secret")?></label>
          <?php echo CHtml::textField('google_client_secret',
yii::app()->functions->getOptionAdmin('google_client_secret'),array(
'class'=>"form-control"
))?> </div>
        <?php 
$redirect_url=yii::app()->functions->getOptionAdmin('google_client_redirect_ulr');
if (empty($redirect_url)){
	$redirect_url=websiteUrl()."/store/GoogleLogin";
}
?>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t('default',"Redirect Url")?></label>
          <?php echo CHtml::textField('google_client_redirect_ulr',
$redirect_url,array(
'class'=>"form-control",
//'onclick'=>'this.blur();'
))?> </div>
        <p class="text-muted uk-text-small"> <?php echo t("Redirect URL Must equal to")." ".websiteUrl()."/store/GoogleLogin"?><br>
          <?php echo t("Set this url to your google developer settings")?> </p>
      </div>
    </div>
  </div>
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo Yii::t('default',"Instagram")?></h4>
      </div>
      <div class="card-body">
        
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t('default',"Instagram Page URL")?></label>
          <?php echo CHtml::textField('admin_intagram_page',getOptionA('admin_intagram_page'),array(
'class'=>"form-control"
))?> </div>
      </div>
    </div>
  </div>
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo Yii::t('default',"Youtube Channel")?></h4>
      </div>
      <div class="card-body">
        
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t('default',"Youtube Channel URL")?></label>
          <?php echo CHtml::textField('admin_youtube_url',getOptionA('admin_youtube_url'),array(
'class'=>"form-control"
))?> </div>
      </div>
    </div>
  </div>
  <div class="form-actions">
    <div class="row">
      <div class="col-md-offset-3 col-md-12">
        <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-success">
      </div>
    </div>
  </div>
</form>
