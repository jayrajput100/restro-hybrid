<div class="row button-group" >
<div class="col-lg-12 col-xlg-6 m-b-10">
<a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/customPage/Do/Add" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a>

<a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/customPage/Do/AddCustom" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New Custom Link")?></a>

<a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/customPage" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>

<a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/customPage/Do/Assign" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","Assign Page")?></a>
</div>
</div>
<?php if ($res=Yii::app()->functions->getCustomPageList()):?>

<?php 
$position=array(
  //'top'=>t("Top"),
  'bottom'=>t("bottom column 1"),
  'bottom2'=>t("bottom column 2")
);
?>
<form class="uk-form uk-form-horizontal forms assignpage-form" id="forms">
<?php echo CHtml::hiddenField('action','assignCustomPage')?>
<div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                
                                <div class="table-responsive">

<table  class="display table table-hover table-striped table-bordered" cellspacing="0" width="100%">  
   <thead>
        <tr>
            <th><?php echo Yii::t("default","Page Name")?></th>
            <th><?php echo Yii::t("default","Assign to")?></th>
                 
        </tr>
    </thead>
    <tbody> 
    <?php foreach ($res as $val):?>
    <tr>
   <td>
    <?php echo CHtml::hiddenField('id[]',$val['id'])?>
     <?php echo $val['page_name']?>
    </td>
    <td> <?php echo CHtml::dropDownList('assign_to[]',$val['assign_to'],$position,array(
		'class'=>'form-control',
		
		))?> </td>
    </tr>
      <?php endforeach;?> 
    </tbody>
</table>
</div>
</div>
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

<?php else :?>
<p class="uk-text-danger"><?php echo Yii::t("default","No custom page found.")?></p>
<?php endif;?>