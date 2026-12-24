<div class="row button-group" >
  <div class="col-lg-12 col-xlg-6 m-b-10">
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/user/Do/Add" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a>
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/user" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>
  </div>
</div>
<div class="spacer"></div>
<div id="error-message-wrapper"></div>
<div class="row">
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white">Add</h4>
      </div>
      <div class="card-body">
        <form id="forms" class="form-horizontal">
          <?php echo CHtml::hiddenField('action','addMerchantUser')?>
          <?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:""); ?>
          <?php if (!isset($_GET['id'])): ?>
            <?php echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/merchant/user/Do/Add"); ?>
          <?php endif; ?>
          <?php $user_access=''; 
                if (isset($_GET['id'])){
                  if (!$data=Yii::app()->functions->getMerchantUserInfo($_GET['id'])){
                    echo "<div class=\"uk-alert uk-alert-danger\">". Yii::t("default","Sorry but we cannot find what your are looking for.")."</div>"; 
                    return ; 
                  } 
                  if (isset($data['user_access'])){
                    $user_access=!empty($data['user_access'])?json_decode($data['user_access'],true):'';
                  }
                } ?>
          <div class="form-group">
            <label class="control-label"><?php echo Yii::t("default","First Name")?></label>
            <?php echo CHtml::textField('first_name', isset($data['first_name'])?stripslashes($data['first_name']):"",array('class'=>'form-control character_only', 'data-validation'=>"required"))?>
          </div>
          <div class="form-group">
            <label class="control-label"><?php echo Yii::t("default","Last Name")?></label>
            <?php echo CHtml::textField('last_name', isset($data['last_name'])?stripslashes($data['last_name']):"",array('class'=>'form-control character_only', 'data-validation'=>"required"))?>
          </div>
          <div class="form-group">
            <label class="control-label"><?php echo Yii::t("default","Email address")?></label>
            <?php echo CHtml::textField('contact_email', isset($data['contact_email'])?stripslashes($data['contact_email']):"",array('class'=>'form-control', 'data-validation'=>"required"))?>
          </div>
          <div class="form-group">
            <label class="control-label"><?php echo Yii::t("default","Username")?></label>
            <?php echo CHtml::textField('username', isset($data['username'])?stripslashes($data['username']):"",array('class'=>'form-control alphanumeric_only', 'data-validation'=>"required"))?>
          </div>
          <div class="form-group">
            <label class="control-label"><?php echo Yii::t("default","Password")?></label>
            <?php echo CHtml::passwordField('password', '',array('class'=>'form-control'))?>
          </div>
          <div class="form-group">
            <label class="control-label">Status</label>
            <?php echo CHtml::dropDownList('status', isset($data['status'])?$data['status']:"", (array)Yii::app()->functions->UserStatus(), array('class'=>'form-control', 'data-validation'=>"required"))?>
          </div>
          <!--<div class="form-group">
            <label class="control-label"><?php echo Yii::t("default","User Access")?></label> 
          </div>
          <a href="javascript:;" class="select_all"><?php echo Yii::t("default","Select All")?></a>
          <a href="javascript:;" class="unselect_all"><?php echo Yii::t("default","UnSelect All")?></a>-->
          <h4><?php echo t("User Access")?></h4>
          <?php $menu=Yii::app()->functions->merchantMenu();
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
          <ul class="user-access-list">
            <!--<li>
              <?php echo CHtml::checkBox('access[]', in_array('can_published_merchant',(array)$user_access)?true:false ,array('value'=>'can_published_merchant', 'class'=>"filled-in access main-access admin-acess", 'id'=> 'can_published_merchant')); ?>
              <label for="can_published_merchant"><?php echo t("Published Merchant"); ?></label>
            </li>-->
            
            <?php 
            //$menu=Yii::app()->functions->merchantMenu();    
            /*foreach ($menu['items'] as $val) 
            {      
              if(!isset($val['tag']))
              {
                $val['tag']='';
              }
              ?>
              <?php if ( $val['tag']!="logout" && count($val)>1):?>
                <li>
                  <?php 
                  echo CHtml::checkBox('access[]', in_array($val['tag'],(array)$user_access)?true:false ,array('value'=>$val['tag'],'class'=>"filled-in access", 'id'=> 'user_access_'.$val['tag'].''))
                  ?>
                  <label for="user_access_<?php echo $val['tag'] ?>"><?php echo $val['label']?></label>
                  <?php if(isset($val['items'])):?>
                    <?php if (is_array($val['items']) && count($val['items'])>=1):?>
                    <ul>
                      <?php foreach ($val['items'] as $vals):?>
                        <li>
                          <?php echo CHtml::checkBox('access[]', in_array($vals['tag'],(array)$user_access)?true:false ,array('value'=>$vals['tag'],'class'=>"filled-in access", 'id'=> 'user_access_'.$vals['tag'].''))?>
                          <label for="user_access_<?php echo $vals['tag'] ?>"><?php echo $vals['label']?></label>
                        </li>
                      <?php endforeach;?>
                    </ul>
                    <?php endif;?>
                  <?php endif;?>
                </li>
              <?php endif;?>     
              <?php
            }*/
            ?>
        <li>
        <?php  
          echo CHtml::checkBox('access[]',
          in_array('can_published_merchant',(array)$user_access)?true:false
          ,array(
            'value'=>'can_published_merchant',
            'class'=>"filled-in main-access admin-acess",
            'id'=> 'user_access_'.$val.''
          )); 
          ?><label for="user_access_<?php echo $val; ?>"><?php echo t("Published Merchant"); ?></label>
      </li>

<?php foreach ($menu['items'] as $val){
        if(!isset($val['tag'])){
            $val['tag']='';
        } ?>
      <?php if ( $val['tag']!="logout" && count($val)>1):?>
            <li>
              <?php echo CHtml::checkBox('access[]',
                in_array($val['tag'],(array)$user_access)?true:false,
                array('value'=>$val['tag'],'class'=>$val['tag']." main-access admin-acess filled-in",'id'=>$val['tag']))?>
                <label for='<?php echo $val['tag']; ?>'><?php echo $val['label']?></label>
                <?php if(isset($val['items'])):?>
                  <?php if (is_array($val['items']) && count($val['items'])>=1):?>
                  <ul>
                    <?php foreach ($val['items'] as $vals):?>
                      <li> 
                        <?php echo CHtml::checkBox('access[]',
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