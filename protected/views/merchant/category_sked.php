


  <form class="uk-form uk-form-horizontal forms" id="forms">
    <div class="col-12">
      <div class="card card-outline-primary">
      <div class="card-header">
        <h3 class="card-title m-b-0 text-white"><?php echo t("Tick when category is available")?></h3>
      </div>
     
      <div class="card-body">
        <div class="form-group">
          <?php  
            echo CHtml::checkBox('enabled_category_sked',
            getOption($merchant_id,'enabled_category_sked')
            ,array(
              'value'=>1,
              'class'=>'filled-in'
            ));
          ?>  
          <label for="enabled_category_sked"><?php echo t("Enabled scheduler")?></label>
        </div>
        <div class="form-group">
          <?php  
            echo CHtml::checkBox('enabled_sked_all',
            false
            ,array(
              'class'=>"enabled_sked_all filled-in",
              'value'=>1
            ));
          ?>  
          <label for="enabled_sked_all"><?php echo t("Check/Uncheck All")?></label>
        </div>
        

        <?php echo CHtml::hiddenField('action','saveCategorySked')?>
        <div class="table-responsive">
          <table id="sked_table"  class="table" cellspacing="0" width="100%">
          <thead>
           <tr>
            <th style="text-align: left;"><?php echo t("Category name")?></th>
            <th style="text-align: center;"><?php echo t("Monday")?></th>
            <th style="text-align: center;"><?php echo t("Tuesday")?></th>
            <th style="text-align: center;"><?php echo t("Wednesday")?></th>
            <th style="text-align: center;"><?php echo t("Thursday")?></th>
            <th style="text-align: center;"><?php echo t("Friday")?></th>
            <th style="text-align: center;"><?php echo t("Saturday")?></th>
            <th style="text-align: center;"><?php echo t("Sunday")?></th>
           </tr>
          </thead>
          <tbody>
           <?php if(is_array($data) && count($data)>=1):?>
           <?php foreach ($data as $val): ?>
            <tr>
              <td><?php echo clearString($val['category_name'])?></td>

              <td style="text-align: center;">
                <?php echo CHtml::checkBox('category[monday]['.$val['cat_id'].']', $val['monday']==1?true:false  ,array('value'=>"1",'class'=>"cat_sked filled-in"))?>
                <label for="category_monday_<?php print_r($val['cat_id']);?>"></label>  
              </td>
              <td style="text-align: center;"> 
                <?php echo CHtml::checkBox('category[tuesday]['.$val['cat_id'].']', $val['tuesday']==1?true:false  ,array('value'=>"1",'class'=>"cat_sked filled-in"))?>
                  <label for="category_tuesday_<?php print_r($val['cat_id']);?>"></label>  
              </td>
              <td style="text-align: center;">
                <?php echo CHtml::checkBox('category[wednesday]['.$val['cat_id'].']', $val['wednesday']==1?true:false ,array('value'=>"1",'class'=>"cat_sked filled-in"))?>
                  <label for="category_wednesday_<?php print_r($val['cat_id']);?>"></label> 
              </td>
              <td style="text-align: center;">
                <?php echo CHtml::checkBox('category[thursday]['.$val['cat_id'].']', $val['thursday']==1?true:false ,array('value'=>"1",'class'=>"cat_sked filled-in"))?>
                  <label for="category_thursday_<?php print_r($val['cat_id']);?>"></label> 
              </td>
              <td style="text-align: center;">
                <?php echo CHtml::checkBox('category[friday]['.$val['cat_id'].']', $val['friday']==1?true:false ,array('value'=>"1",'class'=>"cat_sked filled-in"))?>
                  <label for="category_friday_<?php print_r($val['cat_id']);?>"></label> 
              </td>
              <td style="text-align: center;">
                <?php echo CHtml::checkBox('category[saturday]['.$val['cat_id'].']', $val['saturday']==1?true:false ,array('value'=>"1",'class'=>"cat_sked filled-in"))?>
                  <label for="category_saturday_<?php print_r($val['cat_id']);?>"></label> 
              </td>
              <td style="text-align: center;">
                <?php echo CHtml::checkBox('category[sunday]['.$val['cat_id'].']', $val['sunday']==1?true:false ,array('value'=>"1",'class'=>"cat_sked filled-in"))?>
                  <label for="category_sunday_<?php print_r($val['cat_id']);?>"></label> 
              </td>   
            </tr>
           <?php endforeach;?>
           <?php endif;?>
          </tbody>
          </table>
        </div>
        <div>
          <hr class="m-t-0">
        </div>


        <div class="uk-form-row" style="margin-top:20px;">
        <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-success">
        </div>
      </div>
    </div>
    </div>
  </form>
