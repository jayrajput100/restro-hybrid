<div class="row button-group" >
  <div class="col-lg-12 col-xlg-6 m-b-10">
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/category/do/add" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a>
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/category" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>

    <a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/categorysettings" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","Settings")?></a>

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
          <?php echo CHtml::hiddenField('action','adminAddCategory')?>
          <?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:"");?>
          <?php if (!isset($_GET['id'])):?>
            <?php echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/admin/category/do/add")?>
          <?php endif;?>

          <?php 
          if (isset($_GET['id'])){
           if (!$data=Yii::app()->functions->getCategory($_GET['id'])){
            echo "<div class=\"uk-alert uk-alert-danger\">".
            Yii::t("default","Sorry but we cannot find what your are looking for.")."</div>";
            return ;
          }	
        }
        ?>                                 

        <div class="form-group">

          <?php if ( Yii::app()->functions->multipleField()==2):?>

          <ul class="nav nav-tabs customtab" role="tablist">
            <li class="uk-active" ><a href="#"><?php echo t("English")?></a></li>
            <?php if ( $fields=Yii::app()->functions->getLanguageField()):?>  
            <?php foreach ($fields as $f_val): ?>
              <li class="" ><a href="#"><?php echo $f_val;?></a></li>
            <?php endforeach;?>
          <?php endif;?>
        </ul>

        <ul class="uk-switcher" id="tab-content">

          <div class="tab-pane active" id="home2" role="tabpanel">      
            <div class="form-group">
             <label class="control-label"><?php echo Yii::t("default","Food Category Name")?></label>
             <?php echo CHtml::textField('category_name',
              isset($data['category_name'])?stripslashes($data['category_name']):""
              ,array(
                'class'=>'form-control',
                'data-validation'=>"required"
              ))?>  
            </div>    

            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Description")?></label>
              <?php echo CHtml::textField('category_description',
                isset($data['category_description'])?stripslashes($data['category_description']):""
                ,array(
                  'class'=>'form-control',
                ))?>
              </div>   
            </li>

            <?php 
            $category_name_trans=isset($data['category_name_trans'])?json_decode($data['category_name_trans'],true):'';   
            $category_description_trans=isset($data['category_description_trans'])?json_decode($data['category_description_trans'],true):'';   
            ?>

            <?php if (is_array($fields) && count($fields)>=1):?>
            <?php foreach ($fields as $key_f => $f_val): ?>
             <li>

               <div class="form-group">
                <label class="control-label"><?php echo Yii::t("default","Food Category Name")?></label>
                <?php echo CHtml::textField("category_name_trans[$key_f]",
                 array_key_exists($key_f,(array)$category_name_trans)?$category_name_trans[$key_f]:''
                 ,array(
                   'class'=>'form-control',
	  //'data-validation'=>"required"
                 ))?>  
               </div>    

               <div class="form-group">
                 <label class="control-label"><?php echo Yii::t("default","Description")?></label>
                 <?php echo CHtml::textField("category_description_trans[$key_f]",
                   array_key_exists($key_f,(array)$category_description_trans)?$category_description_trans[$key_f]:''
                   ,array(
                     'class'=>'form-control',
                   ))?>
                 </div>   

               </li>
             <?php endforeach;?>
           <?php endif;?>
         </ul>

       <?php else : // Normal field?>

        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Food Category Name")?></label>
          <?php echo CHtml::textField('category_name',
            isset($data['category_name'])?stripslashes($data['category_name']):""
            ,array(
              'class'=>'form-control',
              'data-validation'=>"required"
            ))?>  
          </div>

          <div class="form-group">
            <label class="control-label"><?php echo Yii::t("default","Description")?></label>
            <?php echo CHtml::textField('category_description',
              isset($data['category_description'])?stripslashes($data['category_description']):""
              ,array(
                'class'=>'form-control',
              ))?>
            </div>

          <?php endif;?>

          <div class="form-group"> 
           <label class="control-label"><?php echo Yii::t('default',"Featured Image")?></label>
           <label class="button btn btn-info" id="photo" style="height:40px;"><?php echo Yii::t('default',"Browse")?></label>	  
           <DIV  style="display:none;" class="photo_chart_status" >
             <div id="percent_bar" class="photo_percent_bar"></div>
             <div id="progress_bar" class="photo_progress_bar">
               <div id="status_bar" class="photo_status_bar"></div>
             </div>
           </DIV>		  
         </div>

         <?php if (!empty($data['photo'])):?>
          <div class="form-group"> 
            <?php else :?>
              <div class="input_block preview">
              <?php endif;?>
              <label><?php echo Yii::t('default',"Preview")?></label>
              <div class="image_preview">
               <?php if (!empty($data['photo'])):?>
                 <input type="hidden" name="photo" value="<?php echo $data['photo'];?>">
                 <img class="uk-thumbnail uk-thumbnail-small" src="<?php echo Yii::app()->request->baseUrl."/upload/".$data['photo'];?>?>" alt="" title="">
               <?php endif;?>
             </div>
           </div>


           <?php $dish=Yii::app()->functions->GetDishList();?>
           <?php $dish_selected=isset($data['dish'])?json_decode($data['dish'],true):'';?>
           <?php if (is_array($dish) && count($dish)>=1):?>
           <div class="form-group">
            <label class="control-label uk-h3"><?php echo Yii::t("default","Dish")?></label>  
            <div class="clear"></div>
            <ul class="uk-list uk-list-striped">

              <?php foreach ($dish as $dish_val):?>
                <li>
                  <?php echo CHtml::checkBox('dish[]',
                    in_array($dish_val['dish_id'],(array)$dish_selected)?true:false
                    ,array(
                     'class'=>"filled-in",
                     'value'=>$dish_val['dish_id']
                   ))?>	  
                   <?php echo $dish_val['dish_name']?>
                 <?php endforeach;?>

               </li>
             </ul>
           </div>
         <?php endif;?>

<!--<div class="form-group">
  <label class="control-label"><?php echo t("Spicy Note")?></label>
  <?php 
  echo CHtml::textArea('spicydish_notes',$data['spicydish_notes'],array(
    'class'=>"summernote"
  ))
  ?>
</div>-->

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

</form>