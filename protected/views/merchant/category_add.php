<div class="row button-group" >
  <div class="col-lg-12 col-xlg-6 m-b-10">
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/CategoryList/Do/Add" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a>
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/CategoryList" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/CategoryList/Do/Sort" class="btn btn-info waves-effect waves-light"><i class="fa fa-sort-alpha-asc"></i> <?php echo Yii::t("default","Sort")?></a>
  </div>
</div>


<div class="spacer"></div>
<div id="error-message-wrapper"></div>
<form id="forms" class="form-horizontal">
  <div class="row">
    <div class="col-lg-12">
      <div class="card card-outline-primary">
        <?php echo CHtml::hiddenField('action','addCategory')?>
        <?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:"");?>
        <?php if (!isset($_GET['id'])):?>
          <?php echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/merchant/CategoryList/Do/Add")?>
        <?php endif;?>
        <?php
        if (isset($_GET['id'])){
          if (!$data=Yii::app()->functions->getCategory2($_GET['id']))
          {
            echo "<div class=\"uk-alert uk-alert-danger\">".
            Yii::t("default","Sorry but we cannot find what your are looking for.")."</div>";
            return ;
          } ?>
          <div class="card-header">
            <h4 class="m-b-0 text-white">Food Category - edit</h4>
          </div>
        <?php  }  else { ?>
          <div class="card-header">
            <h4 class="m-b-0 text-white">Food Category - Add</h4>
          </div>
        <?php } ?>


        <div class="card-body">

          <div class="form-group">
            <?php if ( Yii::app()->functions->multipleField()):?>
            <ul class="nav nav-tabs customtab" role="tablist">
              <li class="uk-active" ><a href="#"><?php echo t("default")?></a></li>
              <?php //if ( $fields=Yii::app()->functions->getLanguageField()):?>
              <?php if ( $fields=FunctionsV3::getLanguageList(false)):?>
                <?php foreach ($fields as $f_val): ?>
                  <li class="" ><a href="#"><?php echo $f_val;?></a></li>
                <?php endforeach;?>
              <?php endif;?>
            </ul>
            <ul class="uk-switcher" id="tab-content">
              <div class="tab-pane active" id="home2" role="tabpanel">
                <div class="form-group">
                  <label class="control-label"><?php echo Yii::t("default","Food Category Name")?></label>
                  <?php echo CHtml::textField('category_name', isset($data['category_name'])?stripslashes($data['category_name']):"" ,array( 'class'=>'form-control', 'data-validation'=>"required" ))?>
                </div>
                <div class="form-group">
                  <label class="control-label"><?php echo Yii::t("default","Description")?></label>
                  <?php echo CHtml::textField('category_description', isset($data['category_description'])?stripslashes($data['category_description']):"" ,array( 'class'=>'form-control', ))?>
                </div>
                <?php
                  $category_name_trans=isset($data['category_name_trans'])?json_decode($data['category_name_trans'],true):'';
                  $category_description_trans=isset($data['category_description_trans'])?json_decode($data['category_description_trans'],true):'';
                ?>
                <?php if (is_array($fields) && count($fields)>=1):?>
                <?php foreach ($fields as $key_f => $f_val): ?>
                <li>
                  <div class="form-group">
                    <label class="control-label"><?php echo Yii::t("default","Food Category Name")?></label>
                    <?php echo CHtml::textField("category_name_trans[$key_f]", array_key_exists($key_f,(array)$category_name_trans)?$category_name_trans[$key_f]:'' ,array( 'class'=>'form-control', 'data-validation'=>"required" ))?>
                  </div>
                  <div class="form-group">
                    <label class="control-label"><?php echo Yii::t("default","Description")?></label>
                    <?php echo CHtml::textField("category_description_trans[$key_f]", array_key_exists($key_f,(array)$category_description_trans)?$category_description_trans[$key_f]:'' ,array( 'class'=>'form-control', ))?>
                  </div>
                  </li>
                  <?php endforeach;?>
                  <?php endif;?>
                </ul>
                <?php else : // Normal field?>
                  <div class="form-group">
                    <label class="control-label"><?php echo Yii::t("default","Food Category Name")?></label>
                    <?php echo CHtml::textField('category_name', isset($data['category_name'])?stripslashes($data['category_name']):"" ,array( 'class'=>'form-control', 'data-validation'=>"required" ))?>
                  </div>
                  
                  <div class="form-group">
                    <label class="control-label"><?php echo Yii::t("default","Description")?></label>
                    <?php echo CHtml::textField('category_description', isset($data['category_description'])?stripslashes($data['category_description']):"" ,array( 'class'=>'form-control', ))?>
                  </div>
                  <?php endif;?>

                  <div class="form-group">
                    <label class="control-label"><?php echo Yii::t('default',"Featured Image")?></label>
                    <label class="btn btn-info" id="photo" style="height:40px;"><?php echo Yii::t('default',"Browse")?></label>
                    <div class="photo_chart_status">
                      <div id="percent_bar" class="photo_percent_bar"></div>
                      <div id="progress_bar" class="photo_progress_bar">
                        <div id="status_bar" class="photo_status_bar"></div>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-2 col-md-2">
                    <?php if(!empty($data['photo'])){?>
                      <div class="input_block preview">
                        <div class="image_preview">
                          <input type="hidden" name="photo" value="<?php echo $data['photo'];?>">
                          <img class="img-responsive img-thumbnail" src="<?php echo Yii::app()->request->baseUrl."/upload/".$data['photo'];?>?>" alt="" title="">
                          <hr style="margin-top:4px;margin-bottom:4px">
                          <a href="javascript:rm_preview();" id="<?php print_r("fooditem_photo_".$i);?>" style="border-color: #ff00006e;" class="btn btn-block btn-outline-danger btn waves-effect waves-light btn-sm btn-success" onclick="rm_foodGallery(this.id)" ><?php echo t("Remove")?></a>
                        </div>
                      </div>
                    <?php } else { ?>
                    <div class="image_preview"></div>
                    <?php } ?>
                  </div>

                    <?php $dish=Yii::app()->functions->GetDishList();?>
                    <?php $dish_selected=isset($data['dish'])?json_decode($data['dish'],true):'';?>
                    <div class="form-group">
                      <label class="control-label"><?php echo Yii::t("default","Dish")?></label>
                      <div class="clear"></div>
                      <?php if (is_array($dish) && count($dish)>=1):?>
                      <ul class="list-group">
                        <?php foreach ($dish as $dish_val):?>
                          <li class="list-group-item">
                            <?php echo CHtml::checkBox('dish[]', in_array($dish_val['dish_id'],(array)$dish_selected)?true:false,
                            array('class'=>"filled-in", 'value'=>$dish_val['dish_id'], 'id'=>$dish_val['dish_name'] ))?>
                            <label for="<?php echo $dish_val['dish_name']?>"> <?php echo $dish_val['dish_name']?></label>
                          </li>
                        <?php endforeach;?>
                      </ul>
                    <?php endif;?>
                  </div>
                  <div class="form-group">
                    <label class="control-label"><?php echo t("Status")?></label>
                    <?php echo CHtml::dropDownList('status',
                      isset($data['status'])?$data['status']:"",
                      (array)statusList(),
                      array(
                        'class'=>'form-control',
                        'data-validation'=>"required"
                      ))?>
                    </div>
                    <hr>
                    <div class="form-actions">
                      <div class="row">
                        <div class="col-md-offset-3 col-md-12">
                          <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-success">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </form>
