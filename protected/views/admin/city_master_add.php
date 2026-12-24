<div class="row button-group" >
<div class="col-lg-12 col-xlg-6 m-b-10">
<a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/CityMaster/Do/Add" class="btn btn btn-primary"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a>
<a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/CityMaster" class="btn  btn-info "><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>
</div>

<?php 


if (isset($_GET['id'])){
	if (!$data=Yii::app()->functions->getAllCity($_GET['id'])){
		echo "<div class=\"uk-alert uk-alert-danger\">".
		Yii::t("default","Sorry but we cannot find what your are looking for.")."</div>";
		return ;
	}
}

?>                                   

<div class="spacer"></div>
<div class="box box-solid">
            <div class="box-header with-border">
              

              <h3 class="box-title">City Master Add</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body ">
<div class="row">
                    <div class="col-lg-12">
                        <div class="card card-outline-primary">
                            <div class="card-header">
                                <h4 class="m-b-0 text-white">Add</h4>
                            </div>
                            <div class="card-body">
                                <form id="forms" class="form-horizontal">
<?php echo CHtml::hiddenField('action','addCity')?>
<?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:"");?>
<?php if (!isset($_GET['id'])):?>
<?php echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/admin/CityMaster/")?>
<?php endif;?>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Country Belong:")?></label>
 <?php 

 echo CHtml::dropDownList('country_id',
  isset($data['country_id'])?$data['country_id']:"",
  Yii::app()->functions->getCountryId(),          
  array(
   'class'=>'form-control form-control',
   'data-validation'=>'required',
   'data-tooltip'=>"Please Select ANy Country",
   'onchange'=>"js:takevalue(this.value)",
   'prompt'=>"select any Country"
  ));?>
</div>
<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","State Belong:")?></label>
 <?php 

 echo CHtml::dropDownList('state_id',
  isset($data['state_id'])?$data['state_id']:"",
    '',        
  array(
   'class'=>'form-control form-control',
   'data-validation'=>'required',
   'data-tooltip'=>"Please Select ANy Country",
   
  
  ));?>
</div>




<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","City Name")?></label>
  <?php 
  echo CHtml::textField('city_name',
  isset($data['city_name'])?$data['city_name']:""
  ,array('class'=>"form-control",'data-validation'=>"required"))
  ?>
</div>

<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","City ShortCode")?></label>
  <?php 
  echo CHtml::textField('city_short_code',
  isset($data['city_short_code'])?$data['city_short_code']:"",
  array('class'=>"form-control",'data-validation'=>"required"))
  ?>
</div>





<div class="form-group">
  <label class="control-label"><?php echo Yii::t("default","Status")?></label>
  <?php 
  echo CHtml::dropDownList('status',$data['status'],
  ShowStatus(),
  array('class'=>'form-control')
  )
  ?>
</div>





<div class="form-actions">
    <div class="row">
      <div class="col-md-offset-3 col-md-12">
        <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-success">
      </div>
    </div>
  </div>

</form>
</div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
     
        <!-- ./col -->
    
<script>
function takevalue(id)
{
    
   $.ajax({
    type: "POST",
     url: "<?php echo  Yii::app()->request->baseUrl; ?>/admin/LoadData",
     data: 'id='+id,
    
   success: function(result){
       //alert(result);
       $("#state_id").html("<option value='-1'>Select state</option>");
      var opts = $.parseJSON(result);
                // Use jQuery's each to iterate over the opts valu
       $.each(opts, function(i, d) {
         // You will need to alter the below to get the right values from your json object.  Guessing that d.id / d.modelName are columns in your carModels data
         $('#state_id').append('<option value="' + i + '">' + d + '</option>');
                });
     },
     error:function(data){
       alert("error");
       
     }
    
    
   }); 
}

</script>
