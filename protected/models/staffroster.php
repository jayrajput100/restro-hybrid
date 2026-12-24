<?php $staff_id     = $this->data['id'];?>
<?php $time   = $this->data['time'];?>
<?php $string = substr_replace($time, "", -1);?>
<?php $time   = explode("-",$string);?>


<div class="modal-dialog modal-lg p-20" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"  aria-hidden="true">
  <form class="frm-customer-passcode form-material row" id="frm-customer-passcode" method="POST" onsubmit="return false;">
    <?php echo CHtml::hiddenField('mobile_country_code',Yii::app()->functions->getAdminCountrySet(true)); ?>
    <?php echo CHtml::hiddenField('action','customerPasscodeCheck')?>
    <?php echo CHtml::hiddenField('merchant_id',$data['merchant_id']);?>
    <?php echo CHtml::hiddenField('staff_id',$staff_id);?>
    <div class="modal-content">
      <div class="modal-header">
        <div class="text-left">
          <h4 class="modal-title ribbon ribbon-default" id="myLargeModalLabel">
            <?php echo Yii::t("default","Enter PassCode")?>
          </h4>
        </div>
        <div class="text-right">
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">X</button>
        </div>
      </div>
      <div class="modal-body">
        <div class="card-body p-t-0 p-b-0">
          <ul id="menu">
            <li class="parent" id='parent_0'>
              <div class="form-group row m-b-20">
                <div class="col-sm-12">
                  <?php echo CHtml::textField('start_time', isset($time[0])?$time[0]:"",array('class'=>"form-control",'placeholder'=>"Enter start time",'required'=>true))?> 
                </div>
              </div>
              <div class="form-group row m-b-20">
                <div class="col-sm-12">
                  <?php echo CHtml::textField('end_time', isset($time[1])?$time[1]:"" ,array('class'=>"form-control ",'placeholder'=>"End Time"))?>   
                </div>
              </div>
              <div class="form-group row m-b-20">
                <div class="col-sm-12">
                  <button class="addMoreRow"><i class="fa fa user-add"></i>Add</button>
                </div>
              </div>
            </li>
          </ul>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" id="info" class="frm_passcode btn-sm btn btn-success waves-effect waves-light m-r-10">Submit</button>
        <button type="button" class="btn-sm btn btn-danger waves-effect text-left" data-dismiss="modal">Close</button>
      </div>
    </div>
  </form>
</div>


<script type="text/javascript">
  $(document).ready(function () {
      var index = 1;
      $(".addMoreRow").on("click", function () {
        var li_row  = $(this).closest("li.parent");
        var div_id  = $(this).closest('ul#menu').find("li.parent:last").attr("id");

          var AddOnCate  = '';
          var parent     = 'parent_'+index;
          AddOnCate += '<div class="row m-0 p-0">';
            AddOnCate += '<div class="col-md-5"><input type="text" class="form-control" name="start_time" id="start_time"  placeholder="Start Time"></div>';
            AddOnCate += '<div class="col-md-5"><input type="text" class="form-control" name="end_time" id="end_time" placeholder="End Time"></div>';
            AddOnCate += '<div class="col-md-2"><button class="btn-sm btn btn-outline-danger remove-type" data-id="'+index+'" id="'+index+'" type="button"><i class="fa fa-plus"></i> Delete</button></div>';
          AddOnCate += '</div>';
       
          $(this).closest('ul#menu').find("li.parent:last").after("<li class='parent' id='"+parent+"'>"+AddOnCate+"</li>");
          index++;
          inputMask();
      });

  });
  
</script>