<div class="row button-group" >
  <div class="col-lg-12 col-xlg-6 m-b-10">
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/StaffManagnment/Do/Add" class="btn btn-info waves-effect waves-light">
    <span class="btn-label"><i class="fa fa-plus"></i></span>
    <?php echo Yii::t("default","Add New")?>
    </a>
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/StaffManagnment" class="btn btn-info waves-effect waves-light">
    <span class="btn-label">
    <i class="fa fa-list"></i>
    </span>
    <?php echo Yii::t("default","List")?>
    </a>
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/StaffManagnment/Do/Sort" class="btn btn-info waves-effect waves-light">
    <i class="fa fa-sort-alpha-asc"></i>
    <?php echo Yii::t("default","Sort")?>
    </a>
  </div>
  <div class="spacer"></div>
  <div id="error-message-wrapper"></div>
  <?php
    $merchant_id=Yii::app()->functions->getMerchantID();
    ?>
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white">Staff Managnment Add</h4>
      </div>
      <div class="card-body">
        <form id="forms" class="form-horizontal">
          <?php echo CHtml::hiddenField('action','staffAddManagnment'); ?>

          <?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:"");?>
          <?php if (!isset($_GET['id'])):?>
            <?php echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/merchant/StaffManagnment/Do/Add")?>
          <?php endif; ?>
          <?php
            if (isset($_GET['id']))
            {
             if (!$data=Yii::app()->functions->getStaffManagnment($_GET['id']))
             {
               echo "<div class=\"uk-alert uk-alert-danger\">".
               Yii::t("default","Sorry but we cannot find what your are looking for.")."</div>";
               return ;
             }
            }
            $new_strat_days=stripslashes($data['staff_availability_day']);
            $strat_days=!empty($new_strat_days)?(array)json_decode($new_strat_days):false;

            $new_availability_morning_start=stripslashes($data['staff_availability_morning_start']);;
            $strat_availability_morning_start=!empty($new_availability_morning_start)?(array)json_decode($new_availability_morning_start):false;

            $new_availability_morning_end=stripslashes($data['staff_availability_morning_end']);;
            $strat_availability_morning_end=!empty($new_availability_morning_end)?(array)json_decode($new_availability_morning_end):false;

            $new_availability_evening_start=stripslashes($data['staff_availability_evening_start']);;
            $strat_availability_evening_start=!empty($new_availability_evening_start)?(array)json_decode($new_availability_evening_start):false;

            $new_availability_evening_end=stripslashes($data['staff_availability_evening_end']);;
            $strat_availability_evening_end=!empty($new_availability_evening_end)?(array)json_decode($new_availability_evening_end):false;

          ?>
          <div class="form-group">
            <label class="control-label"><?php echo Yii::t("default","First Name")?></label>
            <?php echo CHtml::textField('staff_first_name',
              isset($data['staff_first_name'])?stripslashes($data['staff_first_name']):""
              ,array(
                'class'=>'form-control character_only',
                'data-validation'=>"required"
              ))?>
          </div>
          <div class="form-group">
            <label class="control-label"><?php echo Yii::t("default","Last Name")?></label>
            <?php echo CHtml::textField('staff_last_name',
              isset($data['staff_last_name'])?stripslashes($data['staff_last_name']):""
              ,array(
                'class'=>'form-control character_only',
                'data-validation'=>"required"
              ))?>
          </div>
          <div class="form-group">
            <label class="control-label"><?php echo Yii::t("default","Email Address")?></label>
            <?php echo CHtml::textField('staff_email_address',
              isset($data['staff_email_address'])?stripslashes($data['staff_email_address']):""
              ,array(
                'class'=>'form-control form-control',
                'data-validation'=>"required"
              )); ?>
          </div>
          <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","Staff Password")?></label>
              <?php
              if(isset($_GET['id']))
              {
                echo CHtml::passwordField('staff_password',"",array('class'=>'form-control','autocomplete'=>"off"));
              }
              else
              {
                echo CHtml::passwordField('staff_password',"",array('class'=>'form-control','autocomplete'=>"off",'data-validation'=>"required"));
              }
              ?>
             <?php /*echo CHtml::passwordField('staff_password',
                 isset($data['staff_password'])?$data['staff_password']:""
                 ,array(
                 'class'=>'form-control',
                 'data-validation'=>"required"
                 ));*/ ?>
           </div>
          <div class="form-group">
            <label class="control-label"><?php echo t("Staff Category")?></label>
            <?php
              echo CHtml::dropDownList('staff_cat_id',isset($data['staff_cat_id'])?$data['staff_cat_id']:"",
                (array)Yii::app()->functions->getStaffCategoryList2($merchant_id),array('class'=>'form-control','data-validation'=>'required'));
                ?>
          </div>
          <div class="form-group">
            <label class="control-label"><?php echo Yii::t("default","Search Resturant Address")?></label>
            <?php
            echo CHtml::textField('staff_address',isset($data['staff_address'])?stripslashes($data['staff_address']):"",array('autocomplete'=>"nope",'class'=>"form-control",'data-validation'=>"required",'placeholder'=>"Search Your  Restaurant Address"));
            ?>
          </div>
          <div class="form-group">
            <label class="control-label"><?php echo Yii::t("default","Street Address")?></label>
            <?php echo CHtml::textField('staff_street',
              isset($data['staff_street'])?stripslashes($data['staff_street']):""
              ,array(
                'class'=>'form-control form-control',
                'data-validation'=>"required"
              ))
            ?>
          </div>
          <div class="form-group">
            <label class="control-label"><?php echo Yii::t("default","City")?></label>
            <?php echo CHtml::textField('staff_city',
              isset($data['staff_city'])?stripslashes($data['staff_city']):""
              ,array(
                'class'=>'form-control character_only',
                'data-validation'=>"required"
              )) ?>
          </div>
          <div class="form-group">
            <label class="control-label"><?php echo Yii::t("default","State")?></label>
            <?php echo CHtml::textField('staff_state',
              isset($data['staff_state'])?stripslashes($data['staff_state']):""
              ,array(
                'class'=>'form-control character_only',
                'data-validation'=>"required"
              )); ?>
          </div>
          <div class="form-group">
            <label class="control-label">Country code</label>
            <?php echo CHtml::dropDownList('country_code',
              isset($data['staff_country_code'])?$data['staff_country_code']:"",
              (array)Yii::app()->functions->CountryList(),
              array(
                'class'=>'form-control form-control',
                'data-validation'=>"required"
              ))?>
          </div>
          <div class="form-group">
            <label class="control-label"><?php echo Yii::t("default","Zip Code")?></label>
            <?php echo CHtml::textField('staff_zipcode',
              isset($data['staff_zipcode'])?stripslashes($data['staff_zipcode']):""
              ,array(
                'class'=>'numeric_only form-control form-control',
                'data-validation'=>"required"
              )); ?>
          </div>
          <div class="form-group">
            <label class="control-label"><?php echo Yii::t("default","Contact Phone")?></label>
            <?php echo CHtml::textField('staff_contact_phone',
              isset($data['staff_contact_phone'])?stripslashes($data['staff_contact_phone']):""
              ,array('class'=>'numeric_only form-control form-control ',
                    'data-validation'=>"required",
                    'maxlength'=>"12"))?>
          </div>
          <div class="form-group">
            <label class="control-label"><?php echo Yii::t("default","BirthDate")?></label>
            <?php echo CHtml::textField('staff_birthdate',
              isset($data['staff_birthdate'])?$data['staff_birthdate']:""
              ,array(
                'class'=>'form-control form-control before_date'
              ))?>
          </div>
          <div class="form-group">
            <label class="control-label"><?php echo t("Staff Marital Status ")?></label>
            <?php
              echo CHtml::dropDownList('staff_maritial_stataus',
                isset($data['staff_maritial_stataus'])?$data['staff_maritial_stataus']:"",
                Yii::app()->functions->getStaffMaritialList(),
                array(
                 'class'=>'form-control form-control',
                 'data-validation'=>'required'
               ));?>
          </div>
          <div class="form-group" id="anniversary">
            <label class="control-label"><?php echo Yii::t("default","Anniversary")?></label>
            <?php echo CHtml::textField('staff_anniversary',
              isset($data['staff_anniversary'])?$data['staff_anniversary']:""
              ,array(
                'class'=>'form-control form-control before_date'
              ))?>
          </div>

          <div class="form-group" >
            <label class="control-label"><?php echo Yii::t("default","Wages Charge Per Hour")?></label>
            <?php echo CHtml::textField('wager_charge',
              isset($data['wager_charge'])?$data['wager_charge']:"0"
              ,array(
                'class'=>'form-control form-control '
              ))?>
          </div>

          <div class="form-group">
            <label class="control-label"><?php echo t("Staff Qualification ")?></label>
            <?php
              echo CHtml::dropDownList('staff_qualification',
                isset($data['staff_qualification'])?$data['staff_qualification']:"",
                Yii::app()->functions->getStaffQualificationList(),
                array(
                 'class'=>'form-control form-control',
                 'data-validation'=>'required'


               ));?>
          </div>


          <div class="form-group">
            <label class="control-label"><?php echo t("Staff Managnment Status")?></label>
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
                <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-success">
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<script type="text/javascript">
function staff_availability(id)
{

   var time24=id.value;
   var tmpArr = time24.split(':'), time12;

   if(+tmpArr[0] == 12)
   {
      time12 = tmpArr[0] + ':' + tmpArr[1] + ' PM';
   }
   else
   {
      if(+tmpArr[0] == 00)
      {
        if(tmpArr[1]==undefined)
        {
          time12 ='';
        }
        else
        {
          time12 = '12:' + tmpArr[1] + ' AM';
        }
      }
      else
      {
         if(+tmpArr[0] > 12)
         {
           if((tmpArr[0]-12)<='9')
           {
             time12 = ('0'+(tmpArr[0]-12)) + ':' + tmpArr[1] + ' PM';
           }
           else
           {
            time12 = (+(tmpArr[0]-12)) + ':' + tmpArr[1] + ' PM';
           }
         }
         else
         {
            time12 = tmpArr[0] + ':' + tmpArr[1] + ' AM';
         }
      }
   }

   $("#"+id.id).val(time12);

}
</script>
<script type="text/javascript">
var placeSearch, autocomplete,autocomplete2;
var componentForm = {
  staff_street : 'long_name',
  staff_city      : 'long_name',
  staff_state:      'long_name',
  country_code: 'long_name',
  staff_zipcode   : 'short_name'
};
function initMap() {
  // Create the autocomplete object, restricting the search to geographical
  // location types.
  autocomplete = new google.maps.places.Autocomplete(
    /** @type {!HTMLInputElement} */(document.getElementById('staff_address')),
    {types: ['geocode','establishment']});
  // When the user selects an address from the dropdown, populate the address
  // fields in the form.
  autocomplete.addListener('place_changed', fillInAddress);


}

function fillInAddress() {
  // Get the place details from the autocomplete object.
  var place   = autocomplete.getPlace();
  var lat     = place.geometry.location.lat();
  var lng     = place.geometry.location.lng();
  var placeId = place.place_id;

  for (var component in componentForm) {
    document.getElementById(component).value = '';
    document.getElementById(component).disabled = false;
  }
  // Get each component of the address from the place details
  // and fill the corresponding field on the form.
  var street='';
  for (var i = 0; i < place.address_components.length; i++)
  {
    var addressType = place.address_components[i].types[0];

    if(addressType=="street_number")
    {
     street += place.address_components[i]["long_name"] +" ";

      //document.getElementById("contact_street").value = street;
    }
    else if(addressType=="route")
    {
     street += place.address_components[i]["long_name"];

     document.getElementById("staff_street").value = street;
   }
   else if(addressType=="locality")
   {
    var city = place.address_components[i]["long_name"];

    document.getElementById("staff_city").value = city;
  }
  else if(addressType=="administrative_area_level_1")
  {
    var state = place.address_components[i]["long_name"];

    document.getElementById("staff_state").value = state;
  }
  else if(addressType=="country")
  {
    var country = place.address_components[i]["short_name"];

    document.getElementById("country_code").value = country;
  }
  else if(addressType=="postal_code")
  {
    var state = place.address_components[i]["short_name"];

    document.getElementById("staff_zipcode").value = state;
  }
}

}
</script>
<?php $apikey=getOptionA('google_geo_api_key'); ?>
<?php if (!empty($apikey)):?>
  <script src="https://maps.googleapis.com/maps/api/js?key=<?php echo $apikey; ?>&libraries=places&callback=initMap" async defer></script>
  <?php else :?>
    <script src="//maps.googleapis.com/maps/api/js?v=3.exp&"></script>
  <?php endif; ?>
