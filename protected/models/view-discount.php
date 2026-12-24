<link href="/restro_hybrid/assets/vendor/uikit/css/uikit.almost-flat.min.css" rel="stylesheet" />
<link href="/restro_hybrid/assets/vendor/uikit/css/addons/uikit.addons.min.css" rel="stylesheet" />
<link href="/restro_hybrid/assets/vendor/uikit/css/addons/uikit.gradient.addons.min.css" rel="stylesheet" />
<link href="//netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.min.css" rel="stylesheet">
<link href="/restro_hybrid/assets/css/store.css?ver=1.0" rel="stylesheet" />
<div  class="view-item-wrap" 
        style="width     : 400px;
              min-height : 150px;
              padding    : 10px 20px;
              background : #FFFFFF;
              font-size  : 13px;
              font-family: 'PT Sans',sans-serif;">
    <form class="frm-discount" id="frm-discount" method="POST" onsubmit="return false;">
        <div class="uk-grid">
          <div class="uk-width-1-2">
          </div>
          <div class="uk-width-1-2">
            <h1 class="uk-h2"><?php echo Yii::t("default","Discount")?></h1>
            <p class="uk-text-muted"></p>
          </div>
        </div> <!--uk-grid-->
        <hr>
        <div class="form-group">
          <div class="input-group">
            
          </div>
          <div style="clear:both;"></div>
        </div>

        <div class="form-group">
          <div class="input-group">
            <input type="text" name="discount" id="discount" value="" class="form-control pos-tip ui-autocomplete-input" id="add_item" data-placement="top" data-trigger="focus" placeholder="" title="" autocomplete="off" >
          </div>
          <div style="clear:both;"></div>
        </div>
        <hr>
        <div class="action-wrap" style="margin-top: 10px; padding: 4px 10px; background: #1F3A60;">
          <div class="inner right">
            <input type="submit" value="<?php echo empty($row)?Yii::t("default","add to discount"):Yii::t("default","update discount");?>" class="add_to_discount uk-button uk-button-success">
            <a href="javascript:close_fb();" class="uk-button uk-button-danger"><?php echo Yii::t("default","Close")?></a>
          </div>
          <div class="clear"></div>
        </div> <!--action-wrap-->
    </form>
</div>

