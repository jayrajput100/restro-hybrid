
<link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/toast-master/css/jquery.toast.css" rel="stylesheet">
<link rel="stylesheet" href="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/telephone/build/css/intlTelInput.css">
<div class="modal-dialog modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"  aria-hidden="true">
  <form class="frm-customer form-material row" id="frm-customer" method="POST" onsubmit="return false;">
    <?php echo CHtml::hiddenField('action','customerAdd')?> 
    <?php echo CHtml::hiddenField('first_name',$data['first_name'])?>
    <?php echo CHtml::hiddenField('last_name',$data['last_name'])?>
    <?php echo CHtml::hiddenField('merchant_id',$data['merchant_id']) ?>
    <div class="modal-content">
      <div class="modal-header">
        <div class="text-left">
          <h4 class="modal-title" id="myLargeModalLabel"><?php echo Yii::t("default","Add Customer")?></h4>
        </div>
      </div>
      <div class="modal-body">
        <div class="card-body">
          <div class="form-group row">
            <div class="col-sm-12">
              <?php  echo CHtml::textField('autocomplete','',array('onFocus'=>"geolocate()",'class'=>"form-control",'placeholder'=>"Search Your area"))?>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-2 col-form-label">Street Name</label>
            <div class="col-sm-4">
              <?php  echo CHtml::textField('street_number','',array('class'=>"form-control",'placeholder'=>"Street address"))?>
            </div>
            <label class="col-sm-2 col-form-label">Area</label>
            <div class="col-sm-4">
              <?php  echo CHtml::textField('route','',array('class'=>"form-control",'placeholder'=>"Area"))?>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-2 col-form-label">City</label>
            <div class="col-sm-4">
              <?php  echo CHtml::textField('locality','',array('class'=>"form-control",'placeholder'=>"City"))?>
            </div>
            <label class="col-sm-2 col-form-label">State</label>
            <div class="col-sm-4">
              <?php  echo CHtml::textField('administrative_area_level_1','',array('class'=>"form-control",'placeholder'=>"State"))?>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-2 col-form-label">Zip Code</label>
            <div class="col-sm-4">
              <?php  echo CHtml::textField('postal_code','',array('class'=>"form-control",'placeholder'=>"Zip Code"))?>
            </div>
            <label class="col-sm-2 col-form-label">Country</label>
            <div class="col-sm-4">
              <?php  echo CHtml::textField('country','',array('class'=>"form-control",'placeholder'=>"Country"))?>
            </div>
          </div>
          <div class="form-group row">
            <div class="col-sm-4">
              <?php  echo CHtml::textField('location_id','',array('class'=>"form-control",'placeholder'=>"Location Id"))?>
            </div>
            <div class="col-sm-4">
              <?php  echo CHtml::textField('latitude','',array('class'=>"form-control",'placeholder'=>"Latitude"))?>
            </div>
            <div class="col-sm-4">
              <?php  echo CHtml::textField('longitude','',array('class'=>"form-control",'placeholder'=>"Longitude"))?>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" id="info" class="frm_customer btn btn-success waves-effect waves-light m-r-10">Submit</button>
        <button type="button" class="btn btn-danger waves-effect text-left" data-dismiss="modal">Close</button>
      </div>
    </div>
  </form>
</div>
<script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/toast-master/js/jquery.toast.js"></script>
<script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/js/toastr.js"></script>
<script type="text/javascript">
  function changeCountryCode(countrty_code)
  {
    $.ajax(
    {
      type: "POST",
      url: "<?php echo  Yii::app()->request->baseUrl;?>/admin/Countrty_Load",
      data: 'countrty_code=' + countrty_code,
      success: function(result) 
      {
        var countrtyData = $.parseJSON(result);
        if($.isNumeric(countrtyData.country_id)) 
        { 
          $('#country_id').html('<option value="' + countrtyData.country_id + '">' + countrtyData.country_name + '</option>');
          myFunction(countrtyData.country_id);
        } 
        else 
        { 
          $('#country_id').html('<option value="-1">'+countrtyData+'</option>');
          $('#state_id').html('<option value="-1">Not Found</option>');
          $('#city_id').html('<option value="-1">Not Found</option>');
        }
      },
      error: function(result) 
      {
        alert("error");
      }
    });
  }
</script>
<script>
  function myFunction(country_id) 
  {
    $.ajax(
    {
      type: "POST",
      url: "<?php echo  Yii::app()->request->baseUrl; ?>/admin/LoadData",
      data: 'id=' + country_id,
      success: function(result) 
      {
        $("#state_id").html("<option value='-1'>Select state</option>");
        var opts = $.parseJSON(result);
        $.each(opts, function(i, d) 
        {
          // You will need to alter the below to get the right values from your json object.  Guessing that d.id / d.modelName are columns in your carModels data
          $('#state_id').append('<option value="' + i + '">' + d + '</option>');
          
        });
      },
      error: function(data) 
      {
        alert("error");
      }
    });
  }
</script>
<script>
  function takestate(id) 
  {
    $.ajax(
    {
      type: "POST",
      url: "<?php echo  Yii::app()->request->baseUrl; ?>/admin/CityLoadData",
      data: 'id=' + id,
      success: function(result) 
      {
        if(result == 1)
        {
          $("#city_id").html("<option value='-1'>Not Found</option>");
        }
        else
        {
          $("#city_id").html("<option value='-1'>Select City</option>");
          var opts = $.parseJSON(result);
          $.each(opts, function(i, d) 
          {
            $('#city_id').append('<option value="' + i + '">' + d + '</option>');
          });
        }
      },
      error: function(data) 
      {
        alert("else");
        alert("error");
      }
    });
  }
</script>
<script type="text/javascript">
  $.validate(
  {
    form: '#frm-modal-enter-address',
    onError: function() {},
    onSuccess: function() 
    {
      form_submit('frm-modal-enter-address');
      return false;
    }
  })
  jQuery(document).ready(function() 
  {
    var google_auto_address = $("#google_auto_address").val();
    if (google_auto_address == "yes") {} else 
    {
      $("#client_address").geocomplete(
      {
        country: $("#admin_country_set").val()
      });
    }
  });
</script>
<script>
 jQuery(document).ready(function() 
 {                      
   var merchant_id = <?php echo  Yii::app()->functions->getMerchantId(); ?>  
   $.ajax(
   {
    type: "POST",
    url: "<?php echo  Yii::app()->request->baseUrl; ?>/admin/LoadCountryData",
    data:'id='+merchant_id,
    success: function(result)
    {
      var opts = $.parseJSON(result);
      $.each(opts, function(i, d) 
      {
        // You will need to alter the below to get the right values from your json object.  Guessing that d.id / d.modelName are columns in your carModels data
        $('#state_id').append('<option value="' + i + '">' + d + '</option>');
      });
    },
    error:function(data)
    {
      alert("error");
    }   
  });  
});
</script> 
<script>
jQuery(document).ready(function() 
{
  var merchant_id = <?php echo  Yii::app()->functions->getMerchantId();?>;
  $.ajax(
  {
    type: "POST",
    url: "<?php echo  Yii::app()->request->baseUrl; ?>/admin/CountryData",
    data: 'id=' + merchant_id,

    success: function(result) 
    {
      var opts = $.parseJSON(result);
      $('#country_id').append('<option value="3" selected="selected">' + opts + '</option>');
    },
    error: function(data) 
    {
      alert("error");
    }
  });
});
</script>
<script>
  // This example displays an address form, using the autocomplete feature
  // of the Google Places API to help users fill in the information.
  // This example requires the Places library. Include the libraries=places
  // parameter when you first load the API. For example:
  // <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&libraries=places">

  var placeSearch, autocomplete;
  var componentForm = {street_number : 'short_name', route         : 'long_name', locality      : 'long_name', administrative_area_level_1: 'short_name', country       : 'long_name', postal_code   : 'short_name'};

  function initMap() 
  {
    // Create the autocomplete object, restricting the search to geographical
    // location types.
    autocomplete = new google.maps.places.Autocomplete(
      /** @type {!HTMLInputElement} */(document.getElementById('autocomplete')),
      {types: ['geocode','establishment']});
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
    //alert(navigator.geolocation);
    if (navigator.geolocation) 
    {
      navigator.geolocation.getCurrentPosition(function(position) 
      {
        var geolocation = 
        {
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
  <script src="https://maps.googleapis.com/maps/api/js?key=[REDACTED]&libraries=places&callback=initMap" async defer></script>
