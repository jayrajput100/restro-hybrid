<div class="row button-group" >
  <div class="col-lg-12 col-xlg-6 m-b-10">
    <a href="
      <?php echo Yii::app()->request->baseUrl; ?>/merchant/OtherCharges/Do/Add" class="btn btn-info waves-effect waves-light">
      <span class="btn-label">
        <i class="fa fa-plus"></i>
      </span>
      <?php echo Yii::t("default","Add New")?>
    </a>
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/OtherCharges" class="btn btn-info waves-effect waves-light">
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
        <h4 class="m-b-0 text-white">Other Charges Add</h4>
      </div>
      <div class="card-body">
        <form id="forms" class="form-horizontal">
          <?php echo CHtml::hiddenField('action','otherchargesAdd')?>
          <?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:"");?>
          <?php if (!isset($_GET['id'])):?>
            <?php echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/merchant/OtherCharges/Do/Add"); ?>
          <?php endif; ?>
          <div class="row">
            <div class="col-lg-12 portlets ui-sortable">
              <div class="panel">
                <div class="panel-content">
                  <div class="filter-left">
                    <?php 
                      if (isset($_GET['id']))
                      {
                        if (!$data=Yii::app()->functions->getothercharges($_GET['id']))
                        {
                          echo "<div class=\"uk-alert uk-alert-danger\">".
                          Yii::t("default","Sorry but we cannot find what your are looking for.")."</div>";
                          return ;
                        } 
                      }
                    ?>
                    <div class="form-group">
                      <label class="control-label">
                        <?php echo Yii::t("default","Other Charges Name")?>
                      </label>
                      <?php echo CHtml::textField('other_charges_name',
                        isset($data['other_charges_name'])?stripslashes($data['other_charges_name']):""
                        ,array(
                        'class'=>'form-control form-control',
                        'data-validation'=>"required"
                        ))?>
                    </div>
                    <div class="form-group">
                      <label class="control-label">
                        <?php echo Yii::t("default","Description")?>
                      </label>
                      <?php echo CHtml::textField('description',
                        isset($data['description'])?stripslashes($data['description']):""
                        ,array(
                        'class'=>'form-control form-control',
                        //'data-validation'=>"required"
                        ))?>
                    </div>
                    <!--<div class="form-group">
                      <label class="control-label">
                        <?php echo t("Additional Tax Type ")?>
                      </label>
                      <?php 
                       echo CHtml::dropDownList('additional_tax_type',
                        isset($data['additional_tax_type'])?$data['additional_tax_type']:"",
                        Yii::app()->functions->getTaxMasterType(),          
                        array('class'=>'form-control form-control','data-validation'=>'required'));?>
                    </div>
                    <div class="form-group">
                      <label class="control-label">
                        <?php echo Yii::t("default","Amount")?>
                      </label>
                      <?php echo CHtml::textField('amount',
                        isset($data['amount'])?stripslashes($data['amount']):""
                        ,array('data-validation'=>"required",'class'=>'numeric_only form-control form-control'))?>
                    </div>-->
                    <div class="form-group">
                      <label class="control-label">
                        <?php echo t("Status")?>
                      </label>
                      <?php echo CHtml::dropDownList('status',
                        isset($data['status'])?$data['status']:"",
                        (array)statusList(),          
                        array(
                        'class'=>'form-control form-control',
                        'data-validation'=>"required"
                        ))?>
                    </div>
                    <div class="form-actions">
                      <div class="row">
                        <div class="col-md-offset-3 col-md-12">
                          <input type="submit" value="
                          <?php echo Yii::t("default","Save")?>" class="btn btn-success">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </form>
<script type="text/javascript">
  document.getElementById('amount').onkeypress = function (e) 
  {
    var str=document.getElementById('amount').value;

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
</script>
