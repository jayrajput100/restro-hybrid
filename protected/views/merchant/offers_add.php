<div class="row button-group">
  <div class="col-lg-12 col-xlg-6 m-b-10">
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/offers/Do/Add" class="btn btn-info waves-effect waves-light">
      <span class="btn-label">
        <i class="fa fa-plus"></i>
      </span>
      <?php echo Yii::t("default","Add New")?>
    </a>
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/offers" class="btn btn-info waves-effect waves-light">
      <span class="btn-label">
        <i class="fa fa-list"></i>
      </span>
      <?php echo Yii::t("default","List")?>
    </a>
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
          <?php echo CHtml::hiddenField('action','addOffers')?>
          <?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:"");?>
          <?php if (!isset($_GET['id'])):?>
            <?php echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/merchant/offers/Do/Add")?>
          <?php endif;?>
          <?php 
          if (isset($_GET['id']))
          {
            if (!$data=Yii::app()->functions->getOffers($_GET['id']))
            {
              echo "<div class=\"uk-alert uk-alert-danger\">".
              Yii::t("default","Sorry but we cannot find what your are looking for.")."</div>";
              return ;
            } 
          }
          ?>                                 
          <div class="form-group">
            <label class="control-label"><?php echo Yii::t("default","Offer Type ")?></label>
            <?php $offer_types_list=Yii::app()->functions->offer_types_list(); 
            ?>
            <?php echo CHtml::dropDownList('offer_type',
              isset($data['offer_type'])?$data['offer_type']:"",
              $offer_types_list,
              array('class'=>'form-control'))?>
            </div>
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Offer Amount ")?></label>
              <?php echo CHtml::textField('offer_amount', isset($data['offer_amount'])?$data['offer_amount']*1:"",array('class'=>'form-control', 'data-validation'=>"required",'onkeypress'=>"all_price_validation(this.value,event)"))?>
            </div>
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Orders Over")?></label>
              <?php echo CHtml::textField('offer_price', isset($data['offer_price'])?$data['offer_price']*1:"",array('class'=>'form-control', 'data-validation'=>"required",'onkeypress'=>"all_price_validation(this.value,event)"))?>
            </div>
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Valid From")?></label>
              <?php echo CHtml::textField('valid_from', isset($data['valid_from'])?$data['valid_from']:"",array('class'=>'mdate form-control','data-validation'=>"required",'data-id'=>"valid_from"))?>
            </div>
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Valid To")?></label>
              <?php echo CHtml::textField('valid_to',isset($data['valid_to'])?$data['valid_to']:"",array('class'=>'mdate form-control','data-validation'=>"required",'data-id'=>"valid_to"))?>
            </div>
            <?php 
            $applicable_to=array();
            if (isset($data['applicable_to']))
            {
              $applicable_to=json_decode($data['applicable_to'],true);
            }
            ?>
            <div class="form-group">
              <label class="control-label"><?php echo t("Applicable to")?></label>
            </div>
            <div class="form-group">
              <?php 
              echo CHtml::checkBox('applicable_to[]',
                in_array('delivery',(array)$applicable_to)?true:false
                ,array('value'=>'delivery','id'=>'delivery','class'=>'filled-in'));
              echo '<label for="delivery">'.t("Delivery").'</label>';
              echo "&nbsp;";
              echo CHtml::checkBox('applicable_to[]',
                in_array('pickup',(array)$applicable_to)?true:false,
                array('value'=>'pickup','id'=>'pickup','class'=>'filled-in'));
              echo '<label for="pickup">'.t("Pickup").'</label>';
              echo "&nbsp;";
              echo CHtml::checkBox('applicable_to[]',
                in_array('dinein',(array)$applicable_to)?true:false,
                array('value'=>'dinein','id'=>'dinein','class'=>'filled-in'));
              echo '<label for="dinein">'.t("dinein").'</label>';
              ?>
            </div>
            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Status")?></label>
              <?php echo CHtml::dropDownList('status', isset($data['status'])?$data['status']:"", (array)statusList(), array('class'=>'form-control','data-validation'=>"required"))?>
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
<script type="text/javascript">
  /*document.getElementById('offer_percentage').onkeypress = function (e) 
  {
    var str=document.getElementById('offer_percentage').value;

    //for numeric and dot value only
    if(((e.keyCode < 48) || (e.keyCode > 57)) && (e.keyCode !=46))
    {
      e.preventDefault();      
      return false;
    }

    // for first character dot not allowed
    if ((str.length==0) && (e.keyCode==46))
    { 
      e.preventDefault();      
      return false;
    }

    //for only single dot allowed in string
    if (e.keyCode === 46 && str.split('.').length > 1) 
    {
      e.preventDefault();
      return false;
    }
  }
  document.getElementById('offer_price').onkeypress = function (e) 
  {
    var str=document.getElementById('offer_price').value;

    //for numeric and dot value only
    if((e.keyCode < 48) || (e.keyCode > 57))
    {
      e.preventDefault();      
      return false;
    }
 }*/
</script>