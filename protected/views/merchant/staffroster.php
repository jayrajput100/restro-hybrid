
<!doctype html>
<head>
  <meta http-equiv="Content-type" content="text/html; charset=utf-8">

  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title><?php echo Yii::t("default","Staff Roster")?></title>
  <script src='<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/scheduler/js/dhtmlxscheduler.js' type="text/javascript" charset="utf-8"></script>
  <script src='<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/scheduler/js/dhtmlxscheduler_timeline.js' type="text/javascript" charset="utf-8"></script>
  <script src='<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/scheduler/js/dhtmlxscheduler_treetimeline.js' type="text/javascript" charset="utf-8"></script>
  <link rel='stylesheet' type='text/css' href="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/scheduler/css/dhtmlxscheduler_material.css" rel="stylesheet"/>
  <link rel="stylesheet" href="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/bootstrap/css/bootstrap.min.css">
  <link href="<?php echo Yii::app()->request->baseUrl;?>/theme/css/style.css" rel="stylesheet">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.2/jquery.min.js" type="text/javascript"></script>
  <?php 
    $merchant_id = Yii::app()->functions->getMerchantID();
    $list        = Yii::app()->functions->getStaffCategoryList($merchant_id);
  ?>
  <?php echo CHtml::hiddenField('action','staffroster');?>
  <?php echo CHtml::hiddenField('merchant_id',isset($merchant_id)?$merchant_id:"");?>
<style type="text/css" >
  html, body{
    margin:0px;
    padding:0px;
    height:100%;
    overflow:hidden;
  } 
  .one_line{
    white-space:nowrap;
    overflow:hidden;
    padding-top:5px; padding-left:5px;
    text-align:left !important;
  }
</style>
<script type="text/javascript" charset="utf-8">
  var merchant_id = $("#merchant_id").val();
  function addValidationRequest(){
    var params = '';
    params += "&yii_session_token=" + yii_session_token;
    params += "&YII_CSRF_TOKEN=" + YII_CSRF_TOKEN;
    return params;
  }
  window.addEventListener("DOMContentLoaded", function(){
    var staffJOSN          = new Array();
    var staffTimeJOSN      = new Array();
    var staff_wager_charge = new Array();
    var staff_id           = new Array();
    var staff_name         = new Array();

    scheduler.locale.labels.timeline_tab   = "Timeline";
    scheduler.locale.labels.section_custom = "Section";
    scheduler.config.show_loading          = true;
    scheduler.config.details_on_create     = true;
    scheduler.config.details_on_dblclick   = true;


    var merchant_id = $("#merchant_id").val();
    var params = "action=getStaff&currentController=merchant&merchant_id=" + merchant_id;
    params += addValidationRequest();

    var newArr = [];
    $.ajax({
      type : "POST",
      url  : ajax_url,
      data : params,
      dataType : 'json',
      async    : false,
      success  : function(data) {
        if (data.code == 1) {
          $($.parseJSON(data.details)).each(function(index, value) {
            newArr[index] = value;
          });
          var shiftObj = new Object();
          $(newArr).each(function(index, value) {
            var staff_id     = value.id;
            var staff_name   = value.name;
            var wager_charge = value.wager_charge;

            shiftObj = {};
            shiftObj['key']          = parseInt(staff_id);
            shiftObj['label']        = staff_name;
            shiftObj['wages']        = wager_charge;
            shiftObj['staff_id']     = parseInt(staff_id);
            staffJOSN.push(shiftObj);
          });
        } else {
          alert('not found');
        }
      },
      error: function(data) {
      }
    });

    scheduler.attachEvent("onBeforeLightbox", function (event_id){ 
      var ev  = scheduler.getEvent(event_id);
      var staff_id = ev.section_id;  
      $(staffJOSN).each(function(index11,value11) {
        if(staff_id == value11.key){
          ev.staff_id   = value11.key;
          ev.staff_name = value11.label;
          ev.wages      = value11.wages;
        }
      });
      return true;
    }); 


    // work time data load
    var params1 = "action=getStaffTime&currentController=merchant&merchant_id=" + merchant_id;
    params1 += addValidationRequest();
    var newTimeArr = [];
    $.ajax({
      type     : "POST",
      url      : ajax_url,
      data     : params1,
      dataType : 'json',
      async    : false,
      success  : function(data){
        if (data.code == 1) {
          $($.parseJSON(data.details)).each(function(index, value) {
            newTimeArr[index] = value;
          });
          var shiftObj = new Object();
          $(newTimeArr).each(function(index, value) {

            var id          = value.id;
            var staff_id    = value.staff_id;
            var staff_name  = value.staff_name;
            var wages       = value.wages;
            var description = value.description;
            var start_date  = value.start_date;
            var end_date    = value.end_date;

            shiftTimeObj = {};
            shiftTimeObj['id']         = parseInt(id); 
            shiftTimeObj['section_id'] = parseInt(staff_id);
            shiftTimeObj['staff_id']   = parseInt(staff_id);
            shiftTimeObj['staff_name'] = staff_name;
            shiftTimeObj['wages']      = parseInt(wages);
            shiftTimeObj['text']       = description;
            shiftTimeObj['start_date'] = start_date;
            shiftTimeObj['end_date']   = end_date;
            staffTimeJOSN.push(shiftTimeObj);
          });
        } else {
          alert('not found');
        }
      },
      error : function(data){

      }
    });

    scheduler.createTimelineView({
      section_autoheight: false,
        name       : "timeline",
        x_unit     : "minute",
        x_date     : "%H:%i",
        x_step     : 30,
        x_size     : 24,
        x_start    : 16,
        x_lengthss : 48,
        y_unit     : staffJOSN,
        y_property : "section_id",
        render     : "tree",
        folder_dy  : 30,
        dy         : 60
    });
    
  
   
    scheduler.config.lightbox.sections = [
        { name:"staff_id",    height: 35, type: "textarea", map_to: "staff_id",},
        { name:"staff_name",  height: 35, type: "textarea", map_to: "staff_name"},
        { name:"wages",       height: 35, type: "textarea", map_to: "wages"},
        { name:"description", height: 50, type: "textarea", map_to: "text"},
        { name:"time",        type:"time", map_to:"auto"},
        { name:"break_time",  type:"time", map_to:"auto"},
    ];

    console.log(staffTimeJOSN);
    var d = new Date();  // Todat date fetch
    scheduler.init("scheduler_here",new Date(d.getFullYear(),d.getMonth(),d.getDate()),"timeline");
    scheduler.parse(staffTimeJOSN,"json");  // Data time load
  }); 
</script>
<body>
  <div id="scheduler_here" class="dhx_cal_container" style='width:100%; height:100%;'>
    <div class="dhx_cal_navline">
      <div class="dhx_cal_prev_button">&nbsp;</div>
      <div class="dhx_cal_next_button">&nbsp;</div>
      <div class="dhx_cal_today_button"></div>
      <div class="dhx_cal_date"></div>
      <div class="dhx_minical_icon" id="dhx_minical_icon" onclick="show_minical()">&nbsp;</div>
      <div class="dhx_cal_tab" name="day_tab"      style="right:204px;"></div>
      <div class="dhx_cal_tab" name="week_tab"     style="right:140px;"></div>
      <div class="dhx_cal_tab" name="timeline_tab" style="right:280px;"></div>
      <div class="dhx_cal_tab" name="month_tab"    style="right:076px;"></div>
    </div>
    <div class="dhx_cal_header">
    </div>
    <div class="dhx_cal_data">
    </div>    
  </div>
</body> 

<script type="text/javascript">
  $(document).on("dblclick", ".dhx_timeline_data_cell", function() {
    var html="";
    if($(".addmore").length==0){
      var msg =  $(event.target).closest('dhx_matrix_line').find('data-section-id');
           
      html+='<div style="margin:-46px 0px 0px 0px;">';
      html+='<button class="btn-sm btn btn-outline-info addmore" type="button" style="margin:0px 0px 0px 10px;"><i class="fa fa-plus"></i> </button>'; 
      html+='</div>';
      $('.dhx_section_time:last').after(html);
    }
  });
 
  var dhxid=0;
  $(document).on("click", ".addmore", function() {
    var html="";
    dhxid=dhxid+1;
    html+='<div class="table-responsive">';
    html+='<div class="dhx_section" id="dhx_time_'+dhxid+'">';
      html+='<div class="dhx_cal_lsection">';
        html+='<label for="input_1582362431603"></label>';
      html+='</div>';
    html+='<div class="dhx_section_time">';
      html+=$(".dhx_section_time:last").html();
    html+='</div>';
    html+='<div style="margin:-16px 10px 20px 10px;">';
       html+='<button class="btn-sm btn btn-danger dhx_remove" style="margin:0px 0px 0px 10px;" data-id="'+dhxid+'" type="button"><i class="fa fa-trash"></i></button>';
    html+='</div>';
    html+='</div>';
    html+='</div>';
    $('.dhx_wrap_section:last').after(html);
  });

  $(document).on("click", ".dhx_remove", function() {
    var id = $(this).data("id");
    $("#dhx_time_"+id).remove();
  });


  scheduler.attachEvent('onEventAdded', function(id, ev) {
    var params2 = "action=savestaffData&currentController=merchant";
      params2 += "&merchant_id="+merchant_id;
      params2 += "&staff_id="+ev["staff_id"];
      params2 += "&staff_name="+ev["staff_name"];
      params2 += "&wages="+ev["wages"];
      params2 += "&text="+ev["text"];
      params2 += "&start_date="+ev["start_date"];
      params2 += "&end_date="+ev["end_date"]; 
      params2 += addValidationRequest();

      $.ajax({
        type     : "POST",
        url      : ajax_url,
        data     : params2,
        dataType : 'json',
        async    : false,
        success  : function(data){ 
          alert(data.msg);
          location.reload();
        },
        error:function(data){
          alert('error');
        }  
      });
  });
   
  scheduler.attachEvent('onEventChanged', function(id, ev) {

    alert(JSON.stringify(id));
    var params2 = "action=updatestaffData&currentController=merchant";
      params2 += "&id="+id;
      params2 += "&merchant_id="+merchant_id;
      params2 += "&staff_id="+ev["staff_id"];
      params2 += "&staff_name="+ev["staff_name"];
      params2 += "&wages="+ev["wages"];
      params2 += "&text="+ev["text"];
      params2 += "&start_date="+ev["start_date"];
      params2 += "&end_date="+ev["end_date"]; 
      params2 += addValidationRequest();

      $.ajax({
        type     : "POST",
        url      : ajax_url,
        data     : params2,
        dataType : 'json',
        async    : false,
        success  : function(data){ 
          alert(data.msg);
          location.reload();
        },
        error:function(data){
          alert('error');
        }  
      });
    //eventService.update(event);
  });


  scheduler.attachEvent("onEventDeleted", function(id,ev){
    var params2 = "action=deletetaffData&currentController=merchant";
      params2 += "&id="+id;
      params2 += "&merchant_id="+merchant_id;
      params2 += addValidationRequest();
      $.ajax({
        type     : "POST",
        url      : ajax_url,
        data     : params2,
        dataType : 'json',
        async    : false,
        success  : function(data){ 
          alert(data.msg);
          //location.reload();
        },
        error:function(data){
          alert('error');
        }  
      });
  });
   

</script>