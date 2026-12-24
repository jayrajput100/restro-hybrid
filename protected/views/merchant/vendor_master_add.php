<div class="row button-group" >
  <div class="col-lg-12 col-xlg-6 m-b-10">
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/VendorMaster/Do/Add" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a>
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/VendorMaster" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/VendorMaster/Do/Sort" class="btn btn-info waves-effect waves-light"><i class="fa fa-sort-alpha-asc"></i> <?php echo Yii::t("default","Sort")?></a>
  </div>
</div>
<div class="spacer"></div>
<div id="error-message-wrapper"></div>
<?php $merchant_id=Yii::app()->functions->getMerchantID(); ?>
<div class="row">
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white">Vendor Master - Add</h4>
      </div>
      <div class="card-body">
        <form id="forms" class="form-horizontal">
          <?php echo CHtml::hiddenField('action','vendorMasterAdd')?>
          <?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:"");
             $merchant_id=Yii::app()->functions->getMerchantID();
          ?>

          <div class="row">
            <div class="col-lg-12 portlets ui-sortable">
              <div class="panel">
                <div class="panel-content">
                  <div class="filter-left">
                    <?php
                      if (isset($_GET['id']))
                      {
                        if (!$data=Yii::app()->functions->getVendorMaster($_GET['id']))
                        {
                          echo "<div class=\"uk-alert uk-alert-danger\">".
                          Yii::t("default","Sorry but we cannot find what your are looking for.")."</div>";
                          return ;
                        }
                      }
                    ?>
                    <div class="form-group">
                      <label class="control-label"><?php echo Yii::t("default","Vendor First Name")?></label>
                      <?php
                        echo CHtml::textField('vendor_fname',
                        isset($data['vendor_fname'])?stripslashes($data['vendor_fname']):""
                        ,array('class'=>'character_only form-control form-control','data-validation'=>"required"))
                      ?>
                    </div>
                    <div class="form-group">
                      <label class="control-label"><?php echo Yii::t("default","Vendor Last Name")?></label>
                      <?php
                        echo CHtml::textField('vendor_lname',
                        isset($data['vendor_lname'])?stripslashes($data['vendor_lname']):""
                        ,array('class'=>'character_only form-control form-control'))
                      ?>
                    </div>
                    <div class="form-group">
                      <label class="control-label"><?php echo Yii::t("default","Vendor Company")?></label>
                      <?php
                        echo CHtml::textField('vendor_company',
                        isset($data['vendor_company'])?stripslashes($data['vendor_company']):""
                        ,array('data-validation'=>"required",'class'=>'form-control alphanumeric_only'))
                      ?>
                    </div>
                    <div class="form-group">
                      <label class="control-label"><?php echo Yii::t("default","Vendor Email")?></label>
                      <?php
                        echo CHtml::textField('vendor_email',
                        isset($data['vendor_email'])?stripslashes($data['vendor_email']):""
                        ,array('class'=>'form-control form-control','data-validation'=>"required"))
                      ?>
                    </div>
                    <div class="form-group">
                      <label class="control-label"><?php echo Yii::t("default","Vendor Mobile Number")?></label>
                      <?php
                        echo CHtml::textField('vendor_mobile',
                        isset($data['vendor_mobile'])?stripslashes($data['vendor_mobile']):""
                        ,array('maxlength'=>"10",'data-validation'=>"required",'class'=>'mobile_inputs_pos numeric_only form-control form-control'))
                      ?>
                    </div>
                    <div class="form-group">
                      <label class="control-label"><?php echo Yii::t("default","Vendor WebSite")?></label>
                      <?php
                        echo CHtml::textField('vendor_website',
                        isset($data['vendor_website'])?stripslashes($data['vendor_website']):""
                        ,array('class'=>'form-control form-control'))
                      ?>
                    </div>
                    <div class="form-group">
                      <label class="control-label"><?php echo Yii::t("default","Address")?></label>
                      <?php
                        echo CHtml::textField('vendor_address',isset($data['vendor_address'])?stripslashes($data['vendor_address']):"",array('autocomplete'=>"nope",'class'=>"form-control",'data-validation'=>"required",'placeholder'=>"Search Your area . . ."));
                      ?>
                    </div>
                    <div class="form-group">
                      <label class="control-label"><?php echo Yii::t("default","Vendor Street")?></label>
                      <?php
                        echo CHtml::textField('vendor_street',
                        isset($data['vendor_street'])?stripslashes($data['vendor_street']):""
                        ,array('id'=>'street_number','class'=>'form-control form-control'))
                      ?>
                    </div>
                    <div class="form-group">
                      <label class="control-label"><?php echo Yii::t("default","Vendor Area")?></label>
                      <?php
                        echo CHtml::textField('vendor_area',
                        isset($data['vendor_area'])?stripslashes($data['vendor_area']):""
                        ,array('id'=>'route','class'=>'form-control form-control'))
                      ?>
                    </div>
                    <div class="form-group">
                      <label class="control-label"><?php echo Yii::t("default","Vendor City")?></label>
                      <?php
                        echo CHtml::textField('vendor_city',
                        isset($data['vendor_city'])?stripslashes($data['vendor_city']):""
                        ,array('id'=>"locality",'class'=>'form-control character_only'))
                      ?>
                    </div>
                    <div class="form-group">
                      <label class="control-label"><?php echo Yii::t("default","Vendor State")?></label>
                      <?php
                        echo CHtml::textField('vendor_state',
                        isset($data['vendor_state'])?stripslashes($data['vendor_state']):""
                        ,array('id'=>"administrative_area_level_1",'class'=>'form-control character_only'))
                      ?>
                    </div>
                    <div class="form-group">
                      <label class="control-label"><?php echo Yii::t("default","Vendor Zipcode")?></label>
                      <?php
                        echo CHtml::textField('vendor_zipcode',
                        isset($data['vendor_zipcode'])?stripslashes($data['vendor_zipcode']):""
                        ,array('id'=>"postal_code",'maxlength'=>"6",'class'=>'numeric_only form-control form-control'))
                      ?>
                    </div>
                    <div class="form-group">
                      <label class="control-label"><?php echo Yii::t("default","Vendor Country Code")?></label>
                      <?php
                        /*echo CHtml::dropDownList('vendor_country_code',
                        isset($data['vendor_country_code'])?$data['vendor_country_code']:"",
                        (array)Yii::app()->functions->CountryList(),
                        array('id'=>"country",'data-validation'=>"required",'class'=>'form-control numeric_only','data-validation'=>"required"))*/

                        echo CHtml::textField('vendor_country_code',
                        isset($data['vendor_country_code'])?stripslashes($data['vendor_country_code']):"",
                        array('id'=>"country",'data-validation'=>"required",'class'=>'form-control','data-validation'=>"required"))
                      ?>

                    </div>
                    <div class="form-group">
                      <label class="control-label"><?php echo Yii::t("default","Vendor Description")?></label>
                      <?php
                        echo CHtml::textField('vendor_description',
                        isset($data['vendor_description'])?stripslashes($data['vendor_description']):""
                        ,array('class'=>'form-control form-control'))
                      ?>
                    </div>
                    <div class="form-group">
                      <label class="control-label"><?php echo Yii::t("default","Vendor Payment Terms")?></label>
                      <?php
                        echo CHtml::dropDownList('vendor_payment_terms',
                        isset($data['vendor_payment_terms'])?$data['vendor_payment_terms']:"",
                        (array)Yii::app()->functions->getPaymentForVendorTermsList($merchant_id),
                        array('class'=>'form-control form-control'))
                      ?>
                    </div>
                    <div class="form-group">
                      <label class="control-label"><?php echo Yii::t("default","Vendor Opening Balance")?></label>
                      <?php
                        echo CHtml::textField('vendor_op_balance',
                        isset($data['vendor_op_balance'])?stripslashes($data['vendor_op_balance']):""
                        ,array('data-validation'=>"required",'class'=>'form-control numeric_only'));
                      ?>
                    </div>
                    <div class="form-group">
                      <label class="control-label"><?php echo Yii::t("default","Vendor ABN Number")?></label>
                      <?php
                        echo CHtml::textField('vendor_abn',
                        isset($data['vendor_abn'])?stripslashes($data['vendor_abn']):""
                        ,array('maxlength'=>"11",'class'=>'numeric_only form-control form-control'))
                      ?>
                    </div>
                    <div class="form-group">
                      <label class="control-label"><?php echo t("Vendor Master Status")?></label>
                      <?php
                        echo CHtml::dropDownList('status',
                        isset($data['status'])?$data['status']:"",
                        (array)statusList(),
                        array('data-validation'=>"required",'class'=>'form-control form-control'))
                      ?>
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
      </div>
    </div>
  </div>
</div>
<script type="text/javascript">
  document.getElementById('vendor_op_balance').onkeypress = function (e){
    if (e.keyCode === 46 && this.value.split('.').length > 1){
      return false;
    }
  }
</script>
<script type="text/javascript">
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
      /** @type {!HTMLInputElement} */(document.getElementById('vendor_address')),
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
  }
</script>
<?php $apikey=getOptionA('google_geo_api_key'); ?>
  <?php if (!empty($apikey)):?>
    <script src="https://maps.googleapis.com/maps/api/js?key=<?php echo $apikey; ?>&libraries=places&callback=initMap" async defer></script>
  <?php else :?>
    <script src="//maps.googleapis.com/maps/api/js?v=3.exp&"></script>
<?php endif; ?>
