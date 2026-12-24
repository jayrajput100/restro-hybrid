<link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/toast-master/css/jquery.toast.css" rel="stylesheet">
<div class="modal-dialog modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"  aria-hidden="true">
  <?php
  $data['merchant_id'] = Yii::app()->functions->getMerchantId();
  $getClientData  = Yii::app()->functions->getClientData($this->data['mobile_no'],$data['merchant_id']);
  ?>
  <form class="frm_add_address_new form-material row" id="frm_add_address_new" method="POST" onsubmit="return false;">
    <?php echo CHtml::hiddenField('action','cntrl_add_address_new')?> 
    <?php echo CHtml::hiddenField('mobile_no',$getClientData[0]['contact_phone'])?>
    <?php echo CHtml::hiddenField('add_client_id',$getClientData[0]['client_id'])?>
    <div class="modal-content">
      <div class="modal-header">
        <div class="text-left">
          <h4 class="modal-title ribbon ribbon-default" id="myLargeModalLabel">
            <?php echo Yii::t("default","Add Address")?>
          </h4>
        </div>
        <div class="text-right">
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">X</button>
        </div>
      </div>
      <div class="modal-body">
        <div class="card-body">
          <div class="form-group row">
            <div class="col-sm-12">
              <?php  echo CHtml::textField('autocomplete','',array('onFocus'=>"geolocate()",'class'=>"form-control",'placeholder'=>"Add / Search Your area"))?>
            </div>
          </div>
          <div class="form-group row">
            <div class="col-sm-6">
              <?php  echo CHtml::textField('street_number','',array('class'=>"form-control",'placeholder'=>"Street address"))?>
            </div>
            <div class="col-sm-6">
              <?php  echo CHtml::textField('route','',array('class'=>"form-control",'placeholder'=>"Area"))?>
            </div>
          </div>
          <div class="form-group row">
            <div class="col-sm-6">
              <?php  echo CHtml::textField('locality','',array('class'=>"form-control",'placeholder'=>"City"))?>
            </div>
            <div class="col-sm-6">
              <?php  echo CHtml::textField('administrative_area_level_1','',array('class'=>"form-control",'placeholder'=>"State"))?>
            </div>
          </div>
          <div class="form-group row">
            <div class="col-sm-6">
              <?php  echo CHtml::textField('postal_code','',array('class'=>"form-control",'placeholder'=>"Zip Code"))?>
            </div>
            <div class="col-sm-6">
              <?php  echo CHtml::textField('country','',array('class'=>"form-control",'placeholder'=>"Country"))?>
            </div>
          </div>
          <div class="form-group row">
            <div class="col-sm-4">
              <?php  echo CHtml::hiddenField('location_id','',array('class'=>"form-control",'placeholder'=>"Location Id"))?>
              <!-- <?php  echo CHtml::hiddenField('location_id','',array('class'=>"form-control",'placeholder'=>"Location Id"))?> -->
            </div>
            <div class="col-sm-4">
              <?php  echo CHtml::hiddenField('latitude','',array('class'=>"form-control",'placeholder'=>"Latitude"))?>
              <!-- <?php  echo CHtml::hiddenField('latitude','',array('class'=>"form-control",'placeholder'=>"Latitude"))?> -->
            </div>
            <div class="col-sm-4">
              <?php  echo CHtml::hiddenField('longitude','',array('class'=>"form-control",'placeholder'=>"Longitude"))?>
              <!-- <?php  echo CHtml::hiddenField('longitude','',array('class'=>"form-control",'placeholder'=>"Longitude"))?> -->
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" id="back_to_list_address" class="btn waves-effect waves-light btn-warning btn-sm">Back</button>
        <button type="Submit" id="btn_add_new_address" class="btn_add_new_address btn btn-info waves-effect waves-light btn-sm m-r-10">Submit</button>
        <button type="button" class="btn btn-danger waves-effect text-left btn-sm" data-dismiss="modal">Close</button>
      </div>
    </div>
  </form>
</div>
<script src="<?php echo Yii::app()->request->baseUrl;?>/assets/plugins/toast-master/js/jquery.toast.js"></script>
<script src="<?php echo Yii::app()->request->baseUrl;?>/assets/js/toastr.js"></script>
<script src="<?php echo Yii::app()->request->baseUrl;?>/assets/js/toastr.js"></script> 
<script>
// This example displays an address form, using the autocomplete feature
// of the Google Places API to help users fill in the information.
// This example requires the Places library. Include the libraries=places
// parameter when you first load the API. For example:
// <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&libraries=places">
var placeSearch, autocomplete;

var componentForm = 
{
  street_number : 'long_name',
  route         : 'long_name',
  locality      : 'long_name',
  administrative_area_level_1: 'long_name',
  country       : 'long_name',
  postal_code   : 'long_name'
};

function initMap() 
{
  // Create the autocomplete object, restricting the search to geographical
  // location types.
  autocomplete = new google.maps.places.Autocomplete(/** @type {!HTMLInputElement} */(document.getElementById('autocomplete')),
  {
    types: ['geocode','establishment']
  });
  // When the user selects an address from the dropdown, populate the address
  // fields in the form.
  autocomplete.addListener('place_changed', fillInAddress);
}
function fillInAddress() 
{
  // Get the place details from the autocomplete object.
  var place   = autocomplete.getPlace();
  var lat     = place.geometry.location.lat();
  var lng     = place.geometry.location.lng();
  var placeId = place.place_id;

  for (var component in componentForm) 
  {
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
function geolocate() 
{
  if (navigator.geolocation) 
  {
    navigator.geolocation.getCurrentPosition(function(position) 
    {
      var geolocation = 
      {
        lat: position.coords.latitude,
        lng: position.coords.longitude
      };
      
      var circle = new google.maps.Circle(
      {
        center: geolocation,
        radius: position.coords.accuracy
      });
      autocomplete.setBounds(circle.getBounds());
    });
  }
}
</script>

<!-- Admin API Key -->
<script src="https://maps.googleapis.com/maps/api/js?key=[REDACTED]&libraries=places&callback=initMap" async defer></script>

<!-- <script src="https://maps.googleapis.com/maps/api/js?key=[REDACTED]&libraries=places&callback=initMap" async defer></script> -->

<script>
  var pacContainerInitialized = false; 
  $('#autocomplete').keypress(function() 
  { 
    if (!pacContainerInitialized) 
    { 
      $('.pac-container').css('z-index', '9999'); 
      pacContainerInitialized = true; 
    } 
  }); 
</script>

