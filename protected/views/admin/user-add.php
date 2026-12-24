<div class="row button-group" >
  <div class="col-lg-12 col-xlg-6 m-b-10"> <a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/userlist/Do/Add" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a> <a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/userlist" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a> </div>
</div>
<?php 
  if (isset($_GET['id'])){
    if (!$data=Yii::app()->functions->getAdminUserInfo($_GET['id'])){
      echo "<div class=\"uk-alert uk-alert-danger\">".
      Yii::t("default","Sorry but we cannot find what your are looking for.")."</div>";
      return ;
    }
  }
  ?>
<div class="spacer"></div>
<div class="row">
<div class="col-lg-12">
<div class="card card-outline-primary">
<div class="card-header">
  <h4 class="m-b-0 text-white">Add</h4>
</div>
<div class="card-body">
<form id="forms" class="form-horizontal">
  <?php echo CHtml::hiddenField('action','addAdminUser')?>
  <?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:"");?>
  <?php if (!isset($_GET['id'])):?>
  <?php echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/admin/userlist/Do/Add")?>
  <?php endif;?>
  <?php 
    $p = new CHtmlPurifier();
    FunctionsV3::addCsrfToken();
    ?>
  <div class="form-group">
    <label class="control-label"><?php echo Yii::t("default","First Name")?></label>
    <?php 
      echo CHtml::textField('first_name',
      isset($data['first_name'])?$p->purify($data['first_name']):""
      ,array('class'=>"form-control",'data-validation'=>"required"))
      ?>
  </div>
  <div class="form-group">
    <label class="control-label"><?php echo Yii::t("default","Last Name")?></label>
    <?php 
      echo CHtml::textField('last_name',
      isset($data['last_name'])?$p->purify($data['last_name']):""
      ,array('class'=>"form-control",'data-validation'=>"required"))
      ?>
  </div>
  <div class="form-group">
    <label class="control-label"><?php echo Yii::t('default',"Email address")?></label>
    <?php echo CHtml::textField("email_address",$p->purify($data['email_address']),array(
      'class'=>"form-control",
      'data-validation'=>"required"
      ))?> 
  </div>
  <div class="form-group">
    <label class="control-label"><?php echo Yii::t("default","User Name")?></label>
    <?php 
      echo CHtml::textField('username',
      isset($data['username'])?$p->purify($data['username']):""
      ,array('class'=>"form-control",'data-validation'=>"required"))
      ?>
  </div>
  <div class="form-group">
    <label class="control-label"><?php echo Yii::t("default","New Password")?></label>
    <?php 
      echo CHtml::passwordField('password',
      '',array('class'=>"form-control"))
      ?>
  </div>
  <div class="form-group">
    <label class="control-label"><?php echo Yii::t("default","Confirm Password")?></label>
    <?php 
      echo CHtml::passwordField('cpassword',
      '',array('class'=>"form-control"))
      ?>
  </div>
  <h4><?php echo t("User Access")?></h4>
  <?php $menu=Yii::app()->functions->adminMenu();
    $user_access='';
    if (isset($data['user_access'])){
      $user_access=!empty($data['user_access'])?json_decode($data['user_access'],true):'';
    }
  ?>
    <div class="merchant demo-checkbox">
      <input type="checkbox" id="admin-select-access" class="filled-in checkall"/>
      <label for="admin-select-access"><?php echo t("Select All")?></label>
      <input type="checkbox" id="admin-unselect-access" class="filled-in uncheckall"/>
      <label for="admin-unselect-access"><?php echo t("Unselect All")?></a></label>
    </div>
    <ul class="admin-access-list">
      <li>
        <?php  
          echo CHtml::checkBox('user_access[]',
          in_array('autologin',(array)$user_access)?true:false
          ,array(
            'value'=>'autologin',
            'class'=>"filled-in main-access admin-acess",
            'id'=> 'user_access_'.$val.''
          )); 
          ?><label for="user_access_<?php echo $val ?>"><?php echo Yii::t("default","Merchant Auto login")?>?</label>
      </li>
      <?php foreach ($menu['items'] as $val){
        if(!isset($val['tag'])){
            $val['tag']='';
        } ?>
      <?php if ( $val['tag']!="logout" && count($val)>1):?>
            <li>
              <?php echo CHtml::checkBox('user_access[]',
                in_array($val['tag'],(array)$user_access)?true:false,
                array('value'=>$val['tag'],'class'=>$val['tag']." main-access admin-acess filled-in",'id'=>$val['tag']))?>
                <label for='<?php echo $val['tag']; ?>'><?php echo $val['label']?></label>
                <?php if(isset($val['items'])):?>
                  <?php if (is_array($val['items']) && count($val['items'])>=1):?>
                  <ul>
                    <?php foreach ($val['items'] as $vals):?>
                      <li> 
                        <?php echo CHtml::checkBox('user_access[]',
                          in_array($vals['tag'],(array)$user_access)?true:false,
                          array('value'=>$vals['tag'],'class'=>$val['tag']." parent-access admin-acess filled-in",'id'=>$vals['tag']))?>
                          <label for="<?php echo $vals['tag']?>"><?php echo $vals['label']?></label>
                      </li>
                      <?php endforeach; ?>
                    </ul>
                  <?php endif; ?>
                <?php endif; ?>
            </li>
            <?php endif; ?>
      <?php } ?>
    </ul>
 
  <hr>
  <div class="form-actions">
    <div class="row">
      <div class="col-md-offset-3 col-md-12">
        <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-success">
      </div>
    </div>
  </div>
</form>