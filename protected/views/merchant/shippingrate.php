<?php 
$merchant_id=Yii::app()->functions->getMerchantID();  
if (!$shipping_data = Yii::app()->functions->getShippingRateData($merchant_id))
{
  echo "<div class=\"uk-alert uk-alert-danger\">".
  Yii::t("default", "Sorry but we cannot find what your are looking for.") . "</div>";
}
?>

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
          <?php echo CHtml::hiddenField('action','shipppingRates')?>
          <?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:"");?>

          <div class="form-group">
            <label class="control-label">
              <?php echo Yii::t("default","Shipping Delivery Types")?>
            </label>
            <?php $delivery_type_data=Yii::app()->functions->shipping_delivery_types(); ?>
            <?php echo CHtml::dropDownList('ship_delivery_type',
                              isset($shipping_data['delivery_type'])?$shipping_data['delivery_type']:"",
                              $delivery_type_data,
                              array('class'=>'form-control'))?>
          </div>
          <div class="form-group">
            <label class="control-label">
              <?php echo Yii::t("default","Charge Per Kilometer.")?>
            </label>
            <?php echo CHtml::textField('charge_per_km',
                                        isset($shipping_data['charge_per_km'])?$shipping_data['charge_per_km']:'0',
                                        array('class'=>'form-control',
                                              'maxlength'=>'4',
                                              'onkeypress'=>"validateFloatKeyPress(this,event)",
                                              'data-validation'=>"required"))?>
          </div>
          <div class="row" id="div_pincode_rate">
            <div class="col-lg-12">
              <div class="d-flex flex-wrap">
                <div>
                  <h4 class="card-title"><?php echo t("Pincode Rates")?></h4>
                </div>
              </div>
            </div>
            <div class="col-lg-12">
              <div class="table-responsive">
                <table  class="uk-table table_pincode_rates" id="pincode_rate_table" style="border:1px solid rgba(0,0,0,.125);">
                  <thead class="list-group-item-primary">
                    <tr>
                      <th><?php echo t("Pincode")?></th>
                      <th><?php echo t("Free Delivery.")?></th>
                      <th><?php echo t("Minimum Delivery.")?></th>
                      <th><?php echo t("Delivery Charge"); ?></th>
                      <th><?php echo t("Action"); ?></th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if ($shipping_data['json_pincode_rate']) { ?>
                      <?php $x=0; ?>
                      <?php foreach (json_decode($shipping_data['json_pincode_rate'],true) as $key => $value):?>
                      <tr class="pincode_rate_row_<?php echo $x; ?>" id="<?php echo $x; ?>">
                        <td class="pincode_rate_col_1">
                          <?php echo CHtml::textField('pincode_area[]',
                                            isset($value['pincode'])?$value['pincode']:'',
                                            array('class'=>"form-control pincode_cls numeric_only",
                                                  'onkeypress'=>"validateNumberOnly(this,event)",
                                                  "placeholder"=>t("Pincode") ))?>
                        </td>
                        <td class="pincode_rate_col_2">
                          <?php echo CHtml::textField('pin_free_delivery_above[]',
                                            isset($value['free_delivery_above'])?$value['free_delivery_above']:'',
                                            array('class'=>"form-control pin_free_delivery_above_cls",
                                                  'onkeypress'=>"validateFloatKeyPress(this,event)",
                                                  "placeholder"=>t("Free Delivery") ))?>
                        </td>
                        <td class="pincode_rate_col_3">
                          <?php echo CHtml::textField('pin_minimum_delivery[]',
                                            isset($value['min_delivery_amount'])?$value['min_delivery_amount']:'',
                                            array('class'=>"form-control pin_minimum_delivery_cls",
                                                  'onkeypress'=>"validateFloatKeyPress(this,event)",
                                                  "placeholder"=>t("Minimum Delivery") ))?>
                        </td>
                        <td class="pincode_rate_col_4">
                          <?php echo CHtml::textField('pin_delivery_charge[]',
                                            isset($value['delivery_charge'])?$value['delivery_charge']:'',
                                            array('class'=>"form-control pin_delivery_charge_cls",
                                                  'onkeypress'=>"validateFloatKeyPress(this,event)",
                                                  "placeholder"=>t("Delivery Charge")))?>
                        </td>
                        <td>
                          <?php if ($x!=0): ?>
                            <a href="javascript:;" class="pincode_rate_remove" data-id="<?php echo $x; ?>"><i class="fa fa-times"></i></a>
                          <?php endif; ?>
                        </td>
                      </tr>
                      <?php $x++;?>
                      <?php endforeach;?>
                    <?php } else { ?>
                      <tr class="pincode_rate_row_0" id="0">
                        <td class="pincode_rate_col_1">
                          <?php echo CHtml::textField('pincode_area[]',
                          '',
                          array('class'=>"form-control pincode_cls numeric_only",
                                'onkeypress'=>"validateNumberOnly(this,event)",
                                "placeholder"=>t("Pincode") ))?>
                        </td>
                        <td class="pincode_rate_col_2">
                          <?php echo CHtml::textField('pin_free_delivery_above[]',
                          '',
                          array('class'=>"form-control pin_free_delivery_above_cls",
                                'onkeypress'=>"validateFloatKeyPress(this,event)",
                                "placeholder"=>t("Free Delivery") ))?>
                        </td>
                        <td class="pincode_rate_col_3">
                          <?php echo CHtml::textField('pin_minimum_delivery[]',
                          '',
                          array('class'=>"form-control pin_minimum_delivery_cls",
                                'onkeypress'=>"validateFloatKeyPress(this,event)",
                                "placeholder"=>t("Minimum Delivery") ))?>
                        </td>
                        <td class="pincode_rate_col_4">
                          <?php echo CHtml::textField('pin_delivery_charge[]',
                          '',
                          array('class'=>"form-control pin_delivery_charge_cls",
                                'onkeypress'=>"validateFloatKeyPress(this,event)",
                                "placeholder"=>t("Delivery Charge")))?>
                        </td>
                        <td></td>
                      </tr>
                    <?php } ?>
                  </tbody>
                </table>
              </div>
              <li class="list-group-item list-group-item-primary" style="margin-top:-16px;">
                <a class="add_pincode_rate" href="javascript:;">
                  <i class="fa fa-plus-circle"></i>Add Pincode Rate
                </a>
              </li>
            </div>
          </div>
          <br/>
          <div class="row" id="div_kilometer_rate">
            <div class="col-lg-12">
              <div class="d-flex flex-wrap">
                <div>
                  <h4 class="card-title"><?php echo t("KiloMeter Rates")?></h4>
                </div>
              </div>
            </div>
            <div class="col-lg-12">
              <div class="table-responsive">
                <table  class="uk-table table_kilometer_rates" id="kilometer_rate_table" style="border:1px solid rgba(0,0,0,.125);">
                  <thead class="list-group-item-primary">
                    <tr>
                      <th><?php echo t("From")?></th>
                      <th><?php echo t("To")?></th>
                      <th><?php echo t("Free Delivery.")?></th>
                      <th><?php echo t("Minimum Delivery.")?></th>
                      <th><?php echo t("Delivery Charge"); ?></th>
                      <th><?php echo t("Action"); ?></th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if ($shipping_data['json_kilometer_rate']):?>
                      <?php $y=0; ?>
                      <?php foreach (json_decode($shipping_data['json_kilometer_rate'],true) as $key => $value):?>
                      <tr class="kilometer_rate_row_<?php echo $y; ?>" id="<?php echo $y; ?>">
                        <td class="kilometer_rate_col_1">
                          <?php echo CHtml::textField('km_from[]',isset($value['from'])?$value['from']:'', array('class'=>"form-control km_from_cls",'onkeypress'=>"validateFloatKeyPress(this,event)",'onkeypress'=>"validateFloatKeyPress(this,event)","placeholder"=>t("From") ))?>
                        </td>
                        <td class="kilometer_rate_col_2">
                          <?php echo CHtml::textField('km_to[]',isset($value['to'])?$value['to']:'', array('class'=>"form-control km_to_cls",'onkeypress'=>"validateFloatKeyPress(this,event)","placeholder"=>t("To") ))?>
                        </td>
                        <td class="kilometer_rate_col_3">
                          <?php echo CHtml::textField('km_free_delivery_above[]',isset($value['free_delivery_above'])?$value['free_delivery_above']:'', array('class'=>"form-control km_free_delivery_above_cls",'onkeypress'=>"validateFloatKeyPress(this,event)","placeholder"=>t("Free Delivery") ))?>
                        </td>
                        <td class="kilometer_rate_col_4">
                          <?php echo CHtml::textField('km_minimum_delivery[]',isset($value['min_delivery_amount'])?$value['min_delivery_amount']:'', array('class'=>"form-control km_minimum_delivery_cls",'onkeypress'=>"validateFloatKeyPress(this,event)","placeholder"=>t("Minimum Delivery") ))?>
                        </td>
                        <td class="kilometer_rate_col_5">
                          <?php echo CHtml::textField('km_delivery_charge[]',isset($value['delivery_charge'])?$value['delivery_charge']:'', array('class'=>"form-control km_delivery_charge_cls",'onkeypress'=>"validateFloatKeyPress(this,event)","placeholder"=>t("Delivery Charge")))?>
                        </td>
                        <td>
                          <?php if ($y!=0): ?>
                            <a href="javascript:;" class="kilometer_rate_remove" data-id="<?php echo $y; ?>"><i class="fa fa-times"></i></a>
                          <?php endif; ?>
                        </td>
                      </tr> 
                      <?php $y++;?>
                      <?php endforeach;?>
                    <?php else :?>
                      <tr class="kilometer_rate_row_0" id="0">
                        <td class="kilometer_rate_col_1">
                          <?php echo CHtml::textField('km_from[]','', 
                          array('class'=>"form-control km_from_cls",
                                'onkeypress'=>"validateFloatKeyPress(this,event)",
                                "placeholder"=>t("From")))?>
                        </td>
                        <td class="kilometer_rate_col_2">
                          <?php echo CHtml::textField('km_to[]','',
                          array('class'=>"form-control km_to_cls",
                                'onkeypress'=>"validateFloatKeyPress(this,event)",
                                "placeholder"=>t("To") ))?>
                        </td>
                        <td class="kilometer_rate_col_3">
                          <?php echo CHtml::textField('km_free_delivery_above[]','',
                          array('class'=>"form-control km_free_delivery_above_cls",
                                'onkeypress'=>"validateFloatKeyPress(this,event)",
                                "placeholder"=>t("Free Delivery") ))?>
                        </td>
                        <td class="kilometer_rate_col_4">
                          <?php echo CHtml::textField('km_minimum_delivery[]','',
                          array('class'=>"form-control km_minimum_delivery_cls",
                                'onkeypress'=>"validateFloatKeyPress(this,event)",
                                "placeholder"=>t("Minimum Delivery") ))?>
                        </td>
                        <td class="kilometer_rate_col_5">
                          <?php echo CHtml::textField('km_delivery_charge[]','',
                          array('class'=>"form-control km_delivery_charge_cls",
                                'onkeypress'=>"validateFloatKeyPress(this,event)",
                                "placeholder"=>t("Delivery Charge")))?>
                        </td>
                        <td></td>
                      </tr>
                    <?php endif;?>
                  </tbody>
                </table>
              </div>
              <li class="list-group-item list-group-item-primary" style="margin-top:-16px;">
                <a class="add_kilometer_rate" href="javascript:;">
                  <i class="fa fa-plus-circle"></i>Add KiloMeter Rate
                </a>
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
</div>
</form>
