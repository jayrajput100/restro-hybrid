<form id="newforms" class="email-template-table uk-form" method="POST" onsubmit="return false;">
  <?php 
    echo CHtml::hiddenField('action','saveTemplateSettings');
    FunctionsV3::addCsrfToken(false);
    ?>
  <div class="card card-outline-primary">
    <div class="card-body">  
      <div class="col-md-12">
        <div class="card card-outline-primary">
          <div class="card-header">
            <h4 class="m-b-0 text-white"><?php echo t("General Template")?></h4>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table  class="table nowrap stylish-table display display table table-hover table-striped table-bordered dataTable" cellspacing="0" width="100%">
                <thead>
                  <tr>
                    <th><?php echo t("Triggers")?></th>
                    <th><?php echo t("Email")?></th>
                    <th><?php echo t("SMS")?></th>
                    <th><?php echo t("Actions")?></th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($general_template as $key => $val):?>
                  <tr>
                    <td><?php echo strtoupper(t($key))?></td>
                    <td style="text-align:center"><?php echo CHtml::checkBox($key."_email",
                      getOptionA($key."_email")==1?true:false
                      , array('disabled'=>$val['email']==false?true:false,'class'=>"filled-in" ))?><label for="<?php echo $key."_email" ?>">  </label></td>
                    <td style="text-align:center"><?php echo CHtml::checkBox($key."_sms",
                      getOptionA($key."_sms")==1?true:false
                      , array('disabled'=>$val['sms']==false?true:false,'class'=>"filled-in" ))?><label for="<?php echo $key."_sms" ?>">  </label></td>
                    <td>
                      <div class="text-nowrap">
                      <a href="javascript:;" class="badge badge-info template_actions" 
                      data-tag_email="<?php echo isset($val['email_tag'])?$val['email_tag']:''?>"
                      data-tag_sms="<?php echo isset($val['sms_tag'])?$val['sms_tag']:''?>"
                      data-key="<?php echo $key?>" 
                      data-sms="<?php echo $val['sms']?>"
                      data-email="<?php echo $val['email']?>"
                      data-label="<?php echo strtoupper(t($key))?>"
                      ><i class="fa fa-edit"></i></a>
                    </div></td>
                  </tr>
                  <?php endforeach;?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-12">
        <div class="card card-outline-primary">
          <div class="card-header">
            <h4 class="m-b-0 text-white"><?php echo t("Order Template")?></h4>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table  class="table nowrap stylish-table display display table table-hover table-striped table-bordered dataTable" cellspacing="0" width="100%">
                <thead>
                  <tr>
                    <th><?php echo t("Triggers")?></th>
                    <th><?php echo t("Email")?></th>
                    <th><?php echo t("SMS")?></th>
                    <th><?php echo t("PUSH")?></th>
                    <th><?php echo t("Actions")?></th>
                  </tr>
                </thead>
                <tbody>
                  <?php if(is_array($order_template) && count($order_template)>=1):?>
                  <?php foreach ($order_template as $key => $val): ?>
                  <tr>
                    <td><?php echo strtoupper(t($key))?></td>
                    <td style="text-align:center"><?php echo CHtml::checkBox($key."_email",getOptionA($key."_email")==1?true:false, array('class'=>"filled-in" ))?><label for="<?php echo $key."_email" ?>">  </label></td>
                    <td style="text-align:center"><?php echo CHtml::checkBox($key."_sms",getOptionA($key."_sms")==1?true:false, array('disabled'=>$val['sms']==false?true:false,'class'=>"filled-in" ))?><label for="<?php echo $key."_sms" ?>">  </label></td>
                    <td style="text-align:center"><?php echo CHtml::checkBox($key."_push",getOptionA($key."_push")==1?true:false, 
                      array('disabled'=>$val['push']==false?true:false ,'class'=>"filled-in" ))?><label for="<?php echo $key."_push" ?>">  </label></td>
                    <td><a href="javascript:;" class="badge badge-info template_actions" 
                      data-tag_email="<?php echo isset($val['email_tag'])?$val['email_tag']:''?>"
                      data-tag_sms="<?php echo isset($val['sms_tag'])?$val['sms_tag']:''?>"
                      data-key="<?php echo $key?>" 
                      data-sms="<?php echo $val['sms']?>"
                      data-email="<?php echo $val['email']?>"
                      data-label="<?php echo strtoupper(t($key))?>"
                      data-push="<?php echo $val['push']?>"
                      data-tag_push="<?php echo isset($val['push_tag'])?$val['push_tag']:''?>"
                      ><i class="fa fa-edit"></i> </a></td>
                  </tr>
                  <?php endforeach;?>
                  <?php endif;?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-12">
        <div class="card card-outline-primary">
          <div class="card-header">
            <h4 class="m-b-0 text-white"><?php echo t("Booking Template")?></h4>
          </div>
          <div class="card-body">
            <div class="table-responsive">
               <table  class="table nowrap stylish-table display display table table-hover table-striped table-bordered dataTable" cellspacing="0" width="100%">
                <thead>
                  <tr>
                    <th><?php echo t("Triggers")?></th>
                    <th><?php echo t("Email")?></th>
                    <th><?php echo t("SMS")?></th>
                    <th><?php echo t("PUSH")?></th>
                    <th><?php echo t("Actions")?></th>
                  </tr>
                </thead>
                <tbody>
                  <?php if(is_array($booking_template) && count($booking_template)>=1):?>
                  <?php foreach ($booking_template as $key => $val): ?>
                  <tr>
                    <td><?php echo strtoupper(t($key))?></td>
                    <td style="text-align:center"><?php echo CHtml::checkBox($key."_email",getOptionA($key."_email")==1?true:false, array('class'=>"filled-in" ))?><label for="<?php echo $key."_email" ?>">  </label></td>
                    <td style="text-align:center"><?php echo CHtml::checkBox($key."_sms",getOptionA($key."_sms")==1?true:false, array('disabled'=>$val['sms']==false?true:false,'class'=>"filled-in" ))?><label for="<?php echo $key."_sms" ?>">  </label></td>
                    <td style="text-align:center"><?php echo CHtml::checkBox($key."_push",getOptionA($key."_push")==1?true:false, 
                      array('disabled'=>$val['push']==false?true:false ,'class'=>"filled-in" ))?><label for="<?php echo $key."_push" ?>">  </label></td>
                    <td><a href="javascript:;" class="badge badge-info template_actions" 
                      data-tag_email="<?php echo isset($val['email_tag'])?$val['email_tag']:''?>"
                      data-tag_sms="<?php echo isset($val['sms_tag'])?$val['sms_tag']:''?>"
                      data-key="<?php echo $key?>" 
                      data-sms="<?php echo $val['sms']?>"
                      data-email="<?php echo $val['email']?>"
                      data-label="<?php echo strtoupper(t($key))?>"
                      data-push="<?php echo $val['push']?>"
                      data-tag_push="<?php echo isset($val['push_tag'])?$val['push_tag']:''?>"
                      ><i class="fa fa-edit"></i> </a></td>
                  </tr>
                  <?php endforeach;?>
                  <?php endif;?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-12">
        <div class="card card-outline-primary">
          <div class="card-header">
            <h4 class="m-b-0 text-white"><?php echo t("Payment Template")?></h4>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table  class="table nowrap stylish-table display display table table-hover table-striped table-bordered dataTable" cellspacing="0" width="100%">
                <thead>
                  <tr>
                    <th><?php echo t("Triggers")?></th>
                    <th><?php echo t("Email")?></th>
                    <th><?php echo t("SMS")?></th>
                    <th><?php echo t("Actions")?></th>
                  </tr>
                </thead>
                <tbody>
                  <?php if(is_array($payment_template) && count($payment_template)>=1):?>
                  <?php foreach ($payment_template as $key => $val): ?>
                  <tr>
                    <td><?php echo strtoupper(t($key))?></td>
                    <td style="text-align:center"><?php echo CHtml::checkBox($key."_email",getOptionA($key."_email")==1?true:false, array('class'=>"filled-in" ))?><label for="<?php echo $key."_email" ?>">  </label></td>
                    <td style="text-align:center"><?php echo CHtml::checkBox($key."_sms",getOptionA($key."_sms")==1?true:false, array('disabled'=>$val['sms']==false?true:false,'class'=>"filled-in" ))?><label for="<?php echo $key."_sms" ?>">  </label></td>
                    <td><a href="javascript:;" class="badge badge-info template_actions" 
                      data-tag_email="<?php echo isset($val['email_tag'])?$val['email_tag']:''?>"
                      data-tag_sms="<?php echo isset($val['sms_tag'])?$val['sms_tag']:''?>"
                      data-key="<?php echo $key?>" 
                      data-sms="<?php echo $val['sms']?>"
                      data-email="<?php echo $val['email']?>"
                      data-label="<?php echo strtoupper(t($key))?>"
                      ><i class="fa fa-edit"></i> </a></td>
                  </tr>
                  <?php endforeach;?>
                  <?php endif;?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-12">
        <div class="card card-outline-primary">
          <div class="card-header">
            <h4 class="m-b-0 text-white"><?php echo t("Order Status Template")?></h4>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table  class="table nowrap stylish-table display display table table-hover table-striped table-bordered dataTable" cellspacing="0" width="100%">
                <thead>
                  <tr>
                    <th><?php echo t("Triggers")?></th>
                    <th><?php echo t("Email")?></th>
                    <th><?php echo t("SMS")?></th>
                    <th><?php echo t("PUSH")?></th>
                    <th><?php echo t("Actions")?></th>
                  </tr>
                </thead>
                <tbody>
                  <?php if(is_array($order_status_template) && count($order_status_template)>=1):?>
                  <?php foreach ($order_status_template as $key => $val): ?>
                  <tr>
                    <td><?php echo strtoupper(t($key))?></td>
                    <td style="text-align:center"><?php echo CHtml::checkBox($key."_email",getOptionA($key."_email")==1?true:false, array('class'=>"filled-in" ))?><label for="<?php echo $key."_email" ?>">  </label></td>
                    <td style="text-align:center"><?php echo CHtml::checkBox($key."_sms",getOptionA($key."_sms")==1?true:false, array('disabled'=>$val['sms']==false?true:false,'class'=>"filled-in" ))?><label for="<?php echo $key."_sms" ?>">  </label></td>
                    <td style="text-align:center"><?php echo CHtml::checkBox($key."_push",getOptionA($key."_push")==1?true:false, 
                      array('disabled'=>$val['push']==false?true:false ,'class'=>"filled-in" ))?><label for="<?php echo $key."_push" ?>">  </label></td>
                    <td><a href="javascript:;" class="badge badge-info template_actions" 
                      data-tag_email="<?php echo isset($val['email_tag'])?$val['email_tag']:''?>"
                      data-tag_sms="<?php echo isset($val['sms_tag'])?$val['sms_tag']:''?>"
                      data-tag_push="<?php echo isset($val['push_tag'])?$val['push_tag']:''?>"
                      data-key="<?php echo $key?>" 
                      data-sms="<?php echo $val['sms']?>"
                      data-push="<?php echo $val['push']?>"
                      data-email="<?php echo $val['email']?>"
                      data-label="<?php echo strtoupper(t($key))?>"
                      ><i class="fa fa-edit"></i> </a></td>
                  </tr>
                  <?php endforeach;?>
                  <?php endif;?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      <hr>
      <div class="uk-margin" >
        <button id="" type="submit" class="btn btn-info"> <?php echo t("Save Settings")?> </button>
      </div>
    </div>
  </div>
</form>