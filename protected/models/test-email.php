<section id="wrapper">
  <div class="login-box card">
    <div class="card-body">
      <form class="form-horizontal form-material admin-settings-page forms" id="forms-email">
        <?php echo CHtml::hiddenField('action','sendTestEmail')?>
        <h3 class="box-title m-b-20"><?php echo Yii::t("default","Email Address")?></h3>
        <div class="form-group ">
          <div class="col-xs-12">
            <?php echo CHtml::textField('email','',array('class'=>"form-control",'placeholder'=>"Email"))?> 
          </div>
        </div>
        <div class="form-group text-center m-t-20">
          <div class="col-xs-12">
            <button class="btn waves-effect waves-light btn-info text-center" value="<?php echo Yii::t("default","Send")?>" type="submit"><?php echo Yii::t("default","Send")?></button>
          </div>
        </div>
      </form>
    </div>
  </div>
</section>
<script type="text/javascript">
  jQuery(document).ready(function() {	
    $.validate({ 	
    	language : jsLanguageValidator,
        form : '#forms-email',    
        onError : function() {      
        },
        onSuccess : function() {     
          form_submit('forms-email');
          return false;
        }  
    });
  });
</script>