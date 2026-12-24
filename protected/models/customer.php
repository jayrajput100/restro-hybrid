<link href="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/toast-master/css/jquery.toast.css" rel="stylesheet">
<link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/vendor/intel/build/css/intlTelInput.css" rel="stylesheet">
<style>.form-material .form-group { overflow: visible; } </style>
<div class="modal-dialog modal-lg p-20" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"  aria-hidden="true">
  <form class="frm-customer form-material row" id="frm-customer" method="POST" onsubmit="return false;">
    <?php echo CHtml::hiddenField('mobile_country_code',Yii::app()->functions->getAdminCountrySet(true)); ?>
    <?php echo CHtml::hiddenField('action','customerAdd')?> 
    <?php echo CHtml::hiddenField('first_name',$data['first_name'])?>
    <?php echo CHtml::hiddenField('last_name',$data['last_name'])?>
    <?php echo CHtml::hiddenField('merchant_id',$data['merchant_id']) ?>
    <?php echo CHtml::hiddenField('single_page',2)?> 

    <?php 
      $verification=Yii::app()->functions->getOptionAdmin("website_enabled_mobile_verification");      
      if ( $verification=="yes")
      {
        echo CHtml::hiddenField('verification',$verification);
      }
      if (getOptionA('theme_enabled_email_verification')==2)
      {
        echo CHtml::hiddenField('theme_enabled_email_verification',2);
      }
    ?>
    
    <div class="modal-content">
      <div class="modal-header">
        <div class="text-left">
          <h4 class="modal-title ribbon ribbon-default" id="myLargeModalLabel">
            <?php echo Yii::t("default","Add Customer")?>
          </h4>
        </div>
        <div class="text-right">
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">X</button>
        </div>
      </div>
      <div class="modal-body">
        <div class="card-body p-t-0 p-b-0">
          <div class="form-group row m-b-20">
            <div class="col-sm-6">
              <?php echo CHtml::textField('f_name', isset($data['f_name'])?$data['f_name']:"",array('class'=>"form-control character_only",'placeholder'=>"First name",'required'=>true))?> 
            </div>
            <div class="col-sm-6">
              <?php echo CHtml::textField('l_name', isset($data['l_name'])?$data['l_name']:"",array('class'=>"form-control character_only",'placeholder'=>"Last name"))?>  
            </div>
          </div>
          <div class="form-group row m-b-20">
            <div class="col-sm-6">
              <?php  echo CHtml::textField('email_address', isset($data['email_address'])?$data['email_address']:"" ,array('class'=>"form-control",'placeholder'=>"Email address"))?>  
            </div>
            <div class="col-sm-6">
              <div class="input-group">
                <?php  echo CHtml::passwordField('password','',array('class'=>"form-control",'placeholder'=>"password"))?>
                <div class="input-group-append">
                  <button class="p-r-20 btn-xs btn btn-info fa fa-fw fa-eye field-icon  toggle-password" id="passwordShow" type="button"></button>
                </div>
              </div>
            </div>
          </div>
          <div class="form-group row m-b-20">
            <div class="col-sm-6">
              <?php echo CHtml::textField('contact_no', isset($this->data['contact_no'])?$this->data['contact_no']:"" ,array('class'=>"form-control mobile_inputs_pos",'maxlength'=>"20",'placeholder'=>"Contact number"))?>   
            </div>
            <div class="col-sm-6">
             <div class="form-group">
              <?php echo CHtml::dropDownList('status',
               isset($data['status'])?$data['status']:"",
               (array)statusList(),          
               array(
                 'class'=>'form-control',
                 'data-validation'=>"required"
               ))?>
             </div>
           </div>
         </div>

        <div class="form-group row m-b-30">
          <div class="col-sm-12">
            <?php echo CHtml::textField('autocomplete','',array('onFocus'=>"geolocate()",'class'=>"form-control",'placeholder'=>"Search Your area . . ."))?>
          </div>
        </div>
        <div class="form-group row m-b-20">
          <div class="col-sm-6">
            <?php  echo CHtml::textField('street_number','',array('class'=>"form-control",'placeholder'=>"Street address"))?>
          </div>
          <div class="col-sm-6">
            <?php echo CHtml::textField('route','',array('class'=>"form-control",'placeholder'=>"Area"))?>
          </div>
        </div>
        <div class="form-group row m-b-20">
          <div class="col-sm-6">
            <?php echo CHtml::textField('locality','',array('class'=>"form-control",'placeholder'=>"City"))?>
          </div>
          <div class="col-sm-6">
            <?php  echo CHtml::textField('administrative_area_level_1','',array('class'=>"form-control",'placeholder'=>"State"))?>
          </div>
        </div>
        <div class="form-group row m-b-20">
          <div class="col-sm-6">
            <?php  echo CHtml::textField('postal_code','',array('class'=>"form-control",'placeholder'=>"Zip Code"))?>
          </div>
          <div class="col-sm-6">
            <?php  echo CHtml::textField('country','',array('class'=>"form-control",'placeholder'=>"Country"))?>
          </div>
        </div>
        <?php echo CHtml::hiddenField('location_id','',array('class'=>"form-control",'placeholder'=>"Location Id"))?>
        <?php echo CHtml::hiddenField('latitude','',array('class'=>"form-control",'placeholder'=>"Latitude"))?>
        <?php echo CHtml::hiddenField('longitude','',array('class'=>"form-control",'placeholder'=>"Longitude"))?>

        <div class="row">
          <div class="col-md-12">
            <div class="checkbox checkbox-success">
              <input id="save_address" name="save_address" type="checkbox">
              <label for="save_address"><span class="text-info">Save address ?</span>  </label>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button type="button" id="info" class="frm_customer btn-sm btn btn-success waves-effect waves-light m-r-10">  Submit
      </button>
      <button type="button" class="btn-sm btn btn-danger waves-effect text-left" data-dismiss="modal">Close</button>
    </div>
  </div>
</form>
</div>
<script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/toast-master/js/jquery.toast.js"></script>
<script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/js/toastr.js"></script>

<script type="text/javascript" src="<?php echo Yii::app()->request->baseUrl;?>/assets/vendor/intel/build/js/intlTelInput.js?ver=2.1.5"></script>
<script>
      // This example displays an address form, using the autocomplete feature
      // of the Google Places API to help users fill in the information.
      // This example requires the Places library. Include the libraries=places
      // parameter when you first load the API. For example:
      // <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&libraries=places">
      var placeSearch, autocomplete;
      var componentForm = {
        street_number : 'long_name',
        route         : 'long_name',
        locality      : 'long_name',
        administrative_area_level_1: 'long_name',
        country       : 'long_name',
        postal_code   : 'short_name'
      };

      
      function initMap() {
        // Create the autocomplete object, restricting the search to geographical
        // location types.
        autocomplete = new google.maps.places.Autocomplete(
          /** @type {!HTMLInputElement} */(document.getElementById('autocomplete')),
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

        for (var i = 0; i < place.address_components.length; i++) 
        {
          var addressType = place.address_components[i].types[0];
          if(componentForm[addressType]) 
          {
            var val = place.address_components[i][componentForm[addressType]];
            document.getElementById(addressType).value = val;
          }
        }
        document.getElementById("latitude").value = lat;
        document.getElementById("longitude").value = lng;
        document.getElementById("location_id").value = placeId;
      }

      // Bias the autocomplete object to the user's geographical location,
      // as supplied by the browser's 'navigator.geolocation' object.
      function geolocate() {
        //alert(navigator.geolocation);
        if (navigator.geolocation) {
          navigator.geolocation.getCurrentPosition(function(position) {

            var geolocation = {
              lat: position.coords.latitude,
              lng: position.coords.longitude
            };

            var circle = new google.maps.Circle({
              center: geolocation,
              radius: position.coords.accuracy
            });
            autocomplete.setBounds(circle.getBounds());
          });
        }
      }
</script>

<!--Google Maps-->
<?php $apikey=getOptionA('google_geo_api_key');?>
<?php if (!empty($apikey)):?>
  <script src="https://maps.googleapis.com/maps/api/js?key=<?php echo $apikey; ?>&libraries=places&callback=initMap" async defer></script>
<?php else : ?>
    <script src="//maps.googleapis.com/maps/api/js?v=3.exp&"></script>
<?php endif; ?>
<!--END Google Maps-->

      <script>
        var pacContainerInitialized = false; 
        $('#autocomplete').keypress(function() { 
          if (!pacContainerInitialized) { 
            $('.pac-container').css('z-index', '9999'); 
            pacContainerInitialized = true; 
          } 
        }); 

      </script>

      <script type="text/javascript">
        if ($(".mobile_inputs_pos").exists()) {
          if ($("#mobile_country_code").exists()) {
            $(".mobile_inputs_pos").intlTelInput({
              autoPlaceholder: false,
              defaultCountry: $("#mobile_country_code").val(),
              autoHideDialCode: true,
              nationalMode: false,
              autoFormat: true,
                //onlyCountries: ["ph"],
                utilsScript: sites_url + "/assets/vendor/intel/lib/libphonenumber/build/utils.js"
              });
          } else {
            $(".mobile_inputs_pos").intlTelInput({
              autoPlaceholder: false,
              autoHideDialCode: true,
              nationalMode: false,
              autoFormat: false,
                //onlyCountries: ["ph"],
                utilsScript: sites_url + "/assets/vendor/intel/lib/libphonenumber/build/utils.js",
              });
          }
        }
      </script>
      <script type="text/javascript">
        document.getElementById('contact_no').onkeypress = function (e) 
        {
          var str=document.getElementById('contact_no').value;

  //for numeric and dot value only
  if((e.keyCode < 48) || (e.keyCode > 57))
  {
    e.preventDefault();      
    return false;
  }

  // Set Character Length
  if (str.length>12)
  { 
    e.preventDefault();      
    return false;
  }
}
document.getElementById('f_name').onkeypress = function (e) 
{
  var str=document.getElementById('f_name').value;

  //for numeric and dot value only
  if((e.keyCode < 65) || (e.keyCode > 90) && (e.keyCode < 97) || (e.keyCode > 122))
  {
    e.preventDefault();      
    return false;
  }

  // Set Character Length
  if (str.length>12)
  { 
    e.preventDefault();      
    return false;
  }
}
document.getElementById('l_name').onkeypress = function (e) 
{
  var str=document.getElementById('l_name').value;

  //for numeric and dot value only
  if((e.keyCode < 65) || (e.keyCode > 90) && (e.keyCode < 97) || (e.keyCode > 122))
  {
    e.preventDefault();      
    return false;
  }

  // Set Character Length
  if (str.length>25)
  { 
    e.preventDefault();      
    return false;
  }
}
</script>