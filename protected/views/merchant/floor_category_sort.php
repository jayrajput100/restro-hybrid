<?php 
   $merchant_id=Yii::app()->functions->getMerchantID();
   $list=Yii::app()->functions->getFloorCategoryShortList($merchant_id);
?>
<div class="row button-group" >
   <div class="col-lg-12 col-xlg-6 m-b-10">
      <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/FloorCategory/Do/Add" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a>
      <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/FloorCategory" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>
      <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/FloorCategory/Do/Sort" class="btn btn-info waves-effect waves-light"><i class="fa fa-sort-alpha-asc"></i> <?php echo Yii::t("default","Sort")?></a>
   </div>
  <div class="col-lg-12">
   <div class="card card-outline-primary">
      <div class="card-header">
         <h4 class="m-b-0 text-white">Add</h4>
      </div>
      <div class="card-body">
         <form id="forms" class="form-horizontal">
            <?php echo CHtml::hiddenField('action','sortItem')?>
            <?php echo CHtml::hiddenField('table','floorcategory')?>
            <?php echo CHtml::hiddenField('whereid','floor_id')?>
            <div class="row">
               <div class="col-lg-12 portlets ui-sortable">
                  <div class="panel">
                     <div class="panel-header panel-controls">
                        <h3 class="uk=h3"><?php echo Yii::t("default","Sort")?></h3>
                     </div>
                     <div class="panel-content">
                        <div class="filter-left">
                           <p class="text-muted"><?php echo Yii::t("default","Drag the item below to sort")?></p>
                           <?php if (is_array($list) && count($list)>=1):?>
                           <ul class="uk-sortable" data-uk-sortable>
                              <?php foreach ($list as $val):?>
                              <li class="uk-panel uk-panel-box" style="list-style:none;margin-bottom:5px;">
                                 <?php echo CHtml::hiddenField('sort_field[]',$val['floor_id'])?>
                                 <i class="fa fa-arrows-alt"></i>
                                 <?php echo $val['floor_name']?>
                              </li>
                              <?php endforeach;?>
                           </ul>
                           <?php else :?>
                           <p class=""><?php echo Yii::t("default","No results")?></p>
                           <?php endif;?>
                           <div class="form-group">
                              <label class="control-label"></label>
                              <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-info btn-square uk-form-width-medium">
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </form>
      </div>
  </div>
</div>
   