<div class="row button-group" >
  <div class="col-lg-12 col-xlg-6 m-b-10">
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/StoreManagnment/Do/Add" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a>
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/StoreManagnment" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/StoreManagnment/Do/Sort" class="btn btn-info waves-effect waves-light"><i class="fa fa-sort-alpha-asc"></i> <?php echo Yii::t("default","Sort")?></a>
  </div>
</div>

  <div class="spacer"></div>
  <div id="error-message-wrapper"></div>
  <div class="row">
    <div class="col-lg-12">
      <div class="card card-outline-primary">
        <form id="forms" class="form-horizontal">
          <?php echo CHtml::hiddenField('action','storeAddManagnment')?>
          <?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:"");?>
              <div class="card-header">
                <h4 class="m-b-0 text-white">Store Managnment - Add</h4>
              </div>
              <div class="card-body">
                  <div class="row">
                    <div class="col-lg-12 portlets ui-sortable">
                      <div class="panel">
                        <div class="panel-content">
                          <div class="filter-left">
                            <?php 
                              if (isset($_GET['id'])){
                                if (!$data=Yii::app()->functions->getStoreManagnment($_GET['id'])){
                                  echo "<div class=\"uk-alert uk-alert-danger\">".
                                  Yii::t("default","Sorry but we cannot find what your are looking for.")."</div>";
                                  return ;
                                } 
                              } 
                              ?>
                            <div class="form-group">
                              <label class="control-label"><?php echo Yii::t("default","Store Name")?></label>
                              <?php echo CHtml::textField('store_name',
                                isset($data['store_name'])?stripslashes($data['store_name']):""
                                ,array(
                                  'class'=>'form-control',
                                  'data-validation'=>"required"
                                ))?>
                            </div>
                            <div class="form-group">
                              <label class="control-label"><?php echo Yii::t("default","Store Address")?></label>
                              <?php 
                                echo CHtml::textField('store_address',
                                isset($data['store_address'])?stripslashes($data['store_address']):""
                                ,array(
                                 'class'=>'form-control',
                                 'data-validation'=>"required",
                                 'placeholder'=>"Search Your area . . ."
                                ))
                              ?>
                            </div>
                            <div class="form-group">
                              <label class="control-label"><?php echo Yii::t("default","Store Street")?></label>
                              <?php echo CHtml::textField('store_street',
                                isset($data['store_street'])?stripslashes($data['store_street']):""
                                ,array(
                                 'id'=>'street_number', 
                                 'class'=>'form-control',
                                ))?>
                            </div>
                            <div class="form-group">
                              <label class="control-label"><?php echo Yii::t("default","Store Area")?></label>
                              <?php echo CHtml::textField('store_area',
                                isset($data['store_area'])?stripslashes($data['store_area']):""
                                ,array(
                                  'id'=>'route',
                                  'class'=>'form-control',
                              )) ?>
                            </div>
                            <div class="form-group">
                              <label class="control-label"><?php echo Yii::t("default","Store City")?></label>
                              <?php echo CHtml::textField('store_city',
                                isset($data['store_city'])?stripslashes($data['store_city']):""
                                ,array(
                                 'id'=>'locality',
                                 'class'=>'form-control',
                                ))?>
                            </div>
                            <div class="form-group">
                              <label class="control-label"><?php echo Yii::t("default","Store State")?></label>
                              <?php echo CHtml::textField('store_state',
                                isset($data['store_state'])?stripslashes($data['store_state']):""
                                ,array(
                                 'id'=>'administrative_area_level_1',
                                 'class'=>'form-control',
                                ))?>
                            </div>
                            <div class="form-group">
                              <label class="control-label"><?php echo Yii::t("default","Store Country Code")?></label>
                              <?php echo CHtml::textField('store_country_code',
                                isset($data['store_country_code'])?stripslashes($data['store_country_code']):"",
                                array(
                                 'id'=>'country',
                                 'class'=>'form-control',
                                 'data-validation'=>"required"
                                ))?>
                            </div>
                            <div class="form-group">
                              <label class="control-label"><?php echo Yii::t("default","Store Zip Code")?></label>
                              <?php echo CHtml::textField('store_zipcode',
                                isset($data['store_zipcode'])?stripslashes($data['store_zipcode']):""
                                ,array(
                                 'id'=>'postal_code',
                                 'class'=>'form-control numeric_only',
                                ))?>
                            </div>
                            <div class="form-group">
                              <label class="control-label"><?php echo Yii::t("default","Store Description")?></label>
                              <?php echo CHtml::textField('store_description',
                                isset($data['store_description'])?stripslashes($data['store_description']):""
                                ,array(
                                'class'=>'form-control',
                                ))?>
                            </div>
                            <div class="form-group">
                              <label class="control-label"><?php echo t("Store Managment Status")?></label>
                              <?php echo CHtml::dropDownList('status',
                                isset($data['status'])?$data['status']:"",
                                (array)statusList(),          
                                array(
                                'class'=>'form-control',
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
    <div class="clear"></div>
  </div>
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
        /** @type {!HTMLInputElement} */(document.getElementById('store_address')),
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


