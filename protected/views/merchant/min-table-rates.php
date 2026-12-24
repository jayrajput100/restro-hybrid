
<div class="spacer"></div>

<div class="row">
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white">Add</h4>
      </div>
      <div class="card-body">
        <form id="forms" class="form-horizontal">
          <?php echo CHtml::hiddenField('action','minTableRates')?>
          <div class="form-group">
           <?php
            echo CHtml::checkBox('min_tables_enabled',
            Yii::app()->functions->getOption("min_tables_enabled",$mtid)==1?true:false,
            array('class'=>"filled-in",'value'=>1));
           ?>
            <label for="min_tables_enabled"><?php echo Yii::t("default","Enabled Table")?>?</label>
          </div>
          <div class="row">
          <div class="col-12">
              <div class="d-flex flex-wrap">
                <div>
                  <h4 class="card-title"><?php echo t("Delivery Minimum Purchase Rates"); ?></h4>
                </div>
                <!--<div class="ml-auto">
                  <ul class="list-inline">
                    <li><h6 class="text-muted text-success"><i class="fa fa-circle font-10 m-r-10 "></i>Sales</h6> </li>
                    <li><h6 class="text-muted  text-info"><i class="fa fa-circle font-10 m-r-10"></i>Earning ($)</h6> </li>
                  </ul>
                </div>-->
              </div>
            </div>
            <div class="col-12">
            <div class="table-responsive">
          <table class="uk-table min-order-table" id="min-table" style="border:1px solid rgba(0,0,0,.125);">
           <thead class="list-group-item-primary">
            <tr>
              <th colspan="3"><?php echo t("Distance")?></th>
              <th><?php echo t("Units")?></th> 
              <th><?php echo t("Minimum Order")?></th> 
              <th><?php echo t("Action")?></th>
            </tr>
           </thead>
           <tbody>
            <?php if (is_array($data) && count($data)>=1):?>

            <?php $x=0; ?>
            <?php foreach ($data as $val):?> 
            
              <tr class="min-table-row-<?php echo $x;?>" id="<?php  echo $x; ?>">
              
                <td class="shipping-col-1">
                <?php echo CHtml::textField('distance_from[]',$val['distance_from'],
                  array(
                    'class'=>"form-control",
                    "required" => true,
                    'onkeypress'=> 'validateFloatKeyPress(this,event)',
                    "placeholder"=>t("From")
                  ))?>
                </td>
                <th class="shipping-col-2">
                  <span><?php echo t("To")?></span>
                </th>
                <td class="shipping-col-3">
                <?php echo CHtml::textField('distance_to[]',$val['distance_to'],
                      array(
                        'class'=>"form-control",
                        "required" => true,
                        'onkeypress'=> 'validateFloatKeyPress(this,event)',
                        "placeholder"=>t("To")
                      ))?>
                </td>
              
                <td class="shipping-col-4">
                  <?php echo CHtml::dropDownList('shipping_units[]',$val['shipping_units'],Yii::app()->functions->distanceOption(),array('class'=>'form-control select2', "required" => true,'style'=>"width:100%"))?>
                </td>
                
                <td class="shipping-col-5">
                <?php echo CHtml::textField('min_order[]',
                $val['min_order']>1?standardPrettyFormat($val['min_order']):''
                ,array('class'=>"form-control","required" => true,'onkeypress'=> 'validateFloatKeyPress(this,event)',"placeholder"=>t("Minimum Order")))?>
                </td>
                  
                <td>
                <?php if ($x!=0):?>
                <a href="javascript:;" class="min-order-table-remove" data-id="<?php echo $x?>" ><i class="fa fa-times"></i></a>
                <?php endif;?>
                </td>
                
              </tr>
              
              <?php $x++;?>	
            <?php endforeach;?>

            <?php else :?>

            <tr class="min-table-row-0" id="0">

            <td class="shipping-col-1">
                <?php echo CHtml::textField('distance_from[]',$val['distance_from'],
                  array(
                    'class'=>"form-control",
                    "required" => true,
                    'onkeypress'=> 'validateFloatKeyPress(this,event)',
                    "placeholder"=>t("From")
                  ))?>
                </td>
                <th class="shipping-col-2">
                  <span><?php echo t("To")?></span>
                </th>
                <td class="shipping-col-3">
                <?php echo CHtml::textField('distance_to[]','',
                      array(
                        'class'=>"form-control",
                        "required" => true,
                        'onkeypress'=> 'validateFloatKeyPress(this,event)',
                        "placeholder"=>t("To")
                      ))?>
                </td>
              
                <td class="shipping-col-4">
                <?php echo CHtml::dropDownList('shipping_units[]',$val['shipping_units'],Yii::app()->functions->distanceOption(),array('class'=>'form-control select2', "required" => true,'style'=>"width:100%"))?>
                </td>
              
              <td class="shipping-col-5">
              <?php echo CHtml::textField('min_order[]',
              '',array('class'=>"form-control","required" => true,'onkeypress'=> 'validateFloatKeyPress(this,event)', "placeholder"=>t("Minimum Order")))?>
              </td>
                
              <td></td>
              
            </tr>
            <?php endif;?>
           </tbody>
          </table>
          </div>
          <li class="list-group-item list-group-item-primary" style="margin-top:-16px;">
               <a class="add-table-min-order-row" href="javascript:;"><i class="fa fa-plus-circle"></i> Add Shipping Rate </a>
          </li>
         </div>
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
</div>
<!--<a class="btn btn-info waves-effect waves-light add-table-min-order-row" href="javascript:;">+ <?php echo t("Add New Row")?></a>-->
</div>




</form>
<script type="text/javascript">
  function validateFloatKeyPress(id,e) 
  {
    var str=id.value;
    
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