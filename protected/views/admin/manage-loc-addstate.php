
<div style="padding:20px;">
<h3><?php echo t("Add State / Region")?> - <?php echo $data['country_name'];?></h3>

<form id="newforms" class="uk-form uk-form-horizontal" method="POST" onsubmit="return false;">
<?php echo CHtml::hiddenField('action','SaveState')?>
<?php echo CHtml::hiddenField('country_id',$data['country_id'])?>
<?php 
if (isset($data2['state_id'])){
	echo CHtml::hiddenField('id',$data2['state_id']);
}
?>

<div class="form-group">
  <label class="control-label"><?php echo t("Name")?></label>
  <?php 
  echo CHtml::textField('name',
  isset($data2['name'])?$data2['name']:''
  ,array(
    'class'=>"form-control",
    'data-validation'=>"required"
  ))
  ?>  
</div>


<div class="form-group">
<label class="control-label"></label>
<input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-info">
<?php if (isset($data2['state_id'])):?> 
  <a href="javascript:;" class="btn btn-info waves-effect waves-light btn btn-info waves-effect waves-light-danger delete-state" data-id="<?php echo $data2['state_id']?>" >
  <?php echo t("Delete")?>
  </a>
<?php endif; ?>
</div>

</form>
</div>

<script type="text/javascript">
$.validate({ 	
	language : jsLanguageValidator,
    form : '#newforms',    
    onError : function() {      
    },
    onSuccess : function() {           
      var params=$("#newforms").serialize();	
      callAjax( $("#action").val(), params , '' ) ;
      return false;
    }  
});
</script>