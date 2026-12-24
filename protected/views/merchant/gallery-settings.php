<?php
  $merchant_id=Yii::app()->functions->getMerchantID();
  $gallery=Yii::app()->functions->getOption("merchant_gallery",$merchant_id);
  $gallery=!empty($gallery)?json_decode($gallery):false;
  $gallery_disabled=Yii::app()->functions->getOption("gallery_disabled",$merchant_id);
  ?>
<div class="row">
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white">Add</h4>
      </div>
      <div class="card-body">
        <form id="forms" class="form-horizontal">
          <?php echo CHtml::hiddenField('action','gallerySettings')?>
          <div class="form-group">
            <?php 
              echo CHtml::checkBox('gallery_disabled',
              $gallery_disabled=="yes"?true:false
              ,array(
                'class'=>"filled-in",
                'value'=>"yes"
              ));
              ?>
            <label for="gallery_disabled"><?php echo Yii::t('default',"Disabled Gallery")?>?</label>
          </div>
          <div class="form-group">
            <label class="control-label"><?php echo Yii::t('default',"Gallery")?></label>
            <label class="btn btn-info"  id="gallery" style="height:40px;"><?php echo Yii::t('default',"Browse")?></label>

            <div  style="display:none;" class="gallery_chart_status" >
              <div id="percent_bar" class="gallery_percent_bar"></div>
              <div id="progress_bar" class="gallery_progress_bar">
                <div id="status_bar" class="gallery_status_bar"></div>
              </div>
            </div>
          </div>
          <table>
            <tr class="image_preview row" id="gallery-preview">
              <?php $x=0; $i=1;?>
              <?php if (is_array($gallery) && count($gallery)>=1):?>
              <?php foreach ($gallery as $val):?>
              <?php $id=mktime()+$x++;?>
              <td id="<?php print_r("gallery_setting_".$i);?>" class="gallery_setting" style="margin:5px">
                <img title="<?php print_r($val); ?>" style="width:160px;height:150px" src="<?php echo uploadURL()."/$val"?>"  class="img-responsive img-thumbnail <?php echo $id;?>">
                <hr style="margin-top:4px;margin-bottom:4px">
                <p class="<?php echo $id; ?>"> <?php echo CHtml::hiddenField('photo[]',$val)?> 
                  <a data-toggle="tooltip" data-original-title="<?php echo t("Remove")?>" id="<?php print_r("gallery_setting_".$i);?>" onclick="remove_img(this.id)" style="border-color: #ff00006e;" class="btn btn-block btn-outline-danger btn waves-effect waves-light btn-sm btn-success "><?php echo t("Remove")?></a> 
                </p>
              </td>
              <?php $i++; endforeach;?>
              <?php endif;?>
            </tr>
          </table>
          <div class="spacer"></div>
          <hr>
          <div class="form-actions">
            <div class="row">
              <div class="col-md-offset-3 col-md-12">
                <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-success">
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>