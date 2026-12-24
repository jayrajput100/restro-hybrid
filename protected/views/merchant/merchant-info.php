<?php $mtype=Yii::app()->functions->getMerchantMembershipType(); ?>
<div class="row">
<div class="col-lg-12">
<div class="card card-outline-primary">
<div class="card-body">
<div id="error-message-wrapper"></div>
<ul class="nav nav-tabs customtab" role="tablist">
  <li class="nav-item"> <a class="nav-link active" data-toggle="tab" href="#RestaurantInformation" role="tab"><?php echo Yii::t("default","Restaurant Information")?></a></li>
  <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#Information" role="tab"><?php echo Yii::t("default","Information")?></a></li>
  <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#LoginInformation" role="tab"><?php echo Yii::t("default","Login Information")?></a></li>
  <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#GoogleMap" role="tab"><?php echo Yii::t("default","Google Map")?></a></li>
  <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#managingperson" role="tab"><?php echo Yii::t("default","Managing Person")?></a></li>
  <?php if ( $mtype==1):?>
  <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#MembershipStatus" role="tab"><?php echo Yii::t("default","Membership Status")?></a></li>
  <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#PaymentHistory" role="tab"><?php echo Yii::t("default","Payment History")?></a></li>
  <?php endif;?>
</ul>
<?php
  if (!$data=Yii::app()->functions->getMerchant(Yii::app()->functions->getMerchantID()))
  {

   echo "<div class=\"uk-alert uk-alert-danger\">".
   Yii::t("default","Sorry but we cannot find what your are looking for.")."</div>";
   return;
  }
  //print_r($data);
  ?>
<form id="forms" class="form-horizontal">
  <?php echo CHtml::hiddenField('action','UpdateMerchant')?>
  <?php FunctionsV3::addCsrfToken(false);?>
  <div class="tab-content">
    <div class="tab-pane p-20 active" id="RestaurantInformation" role="tabpanel">
      <fieldset>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Status")?></label>
          <?php
            switch ($data['status']) {
             case "expired":
             echo "<a href=\"".Yii::app()->request->baseUrl."/merchant/MerchantStatus\" class=\"badge badge-danger\">".strtoupper(t($data['status']))."</a>";
             break;
             case "active":
             echo "<a href=\"".Yii::app()->request->baseUrl."/merchant/MerchantStatus\" class=\"badge badge-success\">".strtoupper(t($data['status']))."</a>";
             break;
             default:
             echo "<a href=\"".Yii::app()->request->baseUrl."/merchant/MerchantStatus\" class=\"badge badge-primary badge badge-primary-notification\">".strtoupper(t($data['status']))."</a>";
             break;
            }
            ?>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Restaurant Slug")?></label>
          <?php echo CHtml::textField('restaurant_slug',
            isset($data['restaurant_slug'])?stripslashes($data['restaurant_slug']):""
            ,array(
              'class'=>'form-control',
              'data-validation'=>"required"
            ))?>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Restaurant name")?></label>
          <?php echo CHtml::textField('restaurant_name',
            isset($data['restaurant_name'])?stripslashes($data['restaurant_name']):""
            ,array(
              'class'=>'form-control',
              'data-validation'=>"required"
            ))?>
        </div>

        <?php if ( Yii::app()->functions->getOptionAdmin('merchant_reg_abn')=="yes"):?>
        <div class="form-group">
          <label class="control-label">
          <?php echo Yii::t("default","ABN")?>
          </label>
          <?php echo CHtml::textField('abn',isset($data['abn'])?$data['abn']:"",
            array(
              'class'=>'form-control',
              'maxlength'=>'11',
              'onkeypress'=>"return onlyNumbers();"))?>
        </div>
        <?php endif;?>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Restaurant Email")?></label>
          <?php //echo CHtml::textField('restaurant_phone',isset($data['restaurant_phone'])?$data['restaurant_phone']:"",array('class'=>'form-control','onkeypress'=>"return onlyNumbers();",'data-validation'=>"required",'maxlength'=>"15"))?>
          <?php echo CHtml::textField('restaurant_email',isset($data['restaurant_email'])?$data['restaurant_email']:"",array('class'=>'form-control','autocomplete'=>"off",'data-validation'=>"required"))?>

        </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Restaurant Web Site")?></label>
          <?php //echo CHtml::textField('restaurant_phone',isset($data['restaurant_phone'])?$data['restaurant_phone']:"",array('class'=>'form-control','onkeypress'=>"return onlyNumbers();",'data-validation'=>"required",'maxlength'=>"15"))?>
          <?php echo CHtml::textField('restaurant_website',isset($data['restaurant_website'])?$data['restaurant_website']:"",array('class'=>'form-control ','autocomplete'=>"off",'data-validation'=>"required"))?>

        </div>

        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Restaurant phone")?></label>
          <?php echo CHtml::textField('restaurant_phone',
            isset($data['restaurant_phone'])?$data['restaurant_phone']:""
            ,array(
              'class'=>'form-control mobile_inputs_pos',
              'maxlength'=>'12',
              'onkeypress'=>"return onlyNumbers();"
            ))?>
        </div>

        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Search Resturant Address")?></label>
          <?php
          echo CHtml::textField('restaurant_address',isset($data['restaurant_address'])?stripslashes($data['restaurant_address']):"",array('autocomplete'=>"nope",'class'=>"form-control",'data-validation'=>"required",'placeholder'=>"Search Your  Restaurant Address"));
          ?>
        </div>

        <div class="row">
          <div class="col-md-3">
            <label class="control-label"><?php echo t("Country")?></label>
            <?php echo CHtml::dropDownList('country_code',
              isset($data['country_code'])?$data['country_code']: getOptionA('merchant_default_country'),
              (array)Yii::app()->functions->CountryList(),
              array(
                'class'=>'form-control',
                'data-validation'=>"required"
              ))?>
            </div>


            <div class="col-md-3">
              <label class="control-label"><?php echo Yii::t("default","Street address")?></label>
              <?php echo CHtml::textField('street',
                isset($data['street'])?$data['street']:""
                ,array(
                  'class'=>'form-control',
                  'data-validation'=>"required",
                  'autocomplete'=>"off",
                ))?>
              </div>
              <div class="col-md-2">
                <label class="control-label"><?php echo Yii::t("default","City")?></label>
                <?php echo CHtml::textField('city',
                  isset($data['city'])?$data['city']:""
                  ,array(
                    'class'=>'form-control',
                    'data-validation'=>"required",
                    'autocomplete'=>"off",
                  ))?>
                </div>
                <div class="col-md-2">
                  <label class="control-label"><?php echo Yii::t("default","Post code/Zip code")?></label>
                  <?php echo CHtml::textField('post_code',isset($data['post_code'])?$data['post_code']:"",array('class'=>'form-control','data-validation'=>"required",'onkeypress'=>"return onlyNumbers();",'maxlength'=>"8",'autocomplete'=>"off"))?>
                </div>
                <div class="col-md-2">
                  <label class="control-label"><?php echo Yii::t("default","State/Region")?></label>
                  <?php echo CHtml::textField('state',
                    isset($data['state'])?$data['state']:""
                    ,array(
                      'class'=>'form-control',
                      'data-validation'=>"required",
                      'autocomplete'=>"off",
                    ))?>
                  </div>
                </div>
                <br/>
                <div class="form-group">
                  <label class="control-label"><?php echo Yii::t("default","Cuisine")?></label>
                  <?php echo CHtml::dropDownList('cuisine[]',
                    isset($data['cuisine'])?(array)json_decode($data['cuisine']):"",
                    (array)Yii::app()->functions->Cuisine(true),
                    array(
                      'class'=>'form-control selectpicker tag label label-info',

                      'multiple data-role'=>true,
                      'data-style'=>"form-control btn-secondary",
                      'data-validation'=>"required"
                    ))?>
                </div>
                <div class="form-group">
                  <label class="control-label"><?php echo Yii::t("default","Pick Up or Delivery")?>?</label>
                  <?php echo CHtml::dropDownList('service',
                    isset($data['service'])?json_decode($data['service']):"",
                    (array)Yii::app()->functions->Services(true),
                    array(
                    'class'=>'form-control select2 select2-multiple',
                    "multiple"=>"multiple",
                    'data-validation'=>"required"
                    )) ?>
                </div>

                <div class="row">
                  <div class="col-md-3">
                    <label class="control-label"><?php echo Yii::t("default","Contact First name")?></label>
                    <?php echo CHtml::textField('contact_fname',
                      isset($data['contact_fname'])?$data['contact_fname']:""
                      ,array(
                        'class'=>'form-control character_only',
                        'data-validation'=>"required",
                        'autocomplete'=>"off",
                      ))?>
                    </div>
                    <div class="col-md-3">
                      <label class="control-label"><?php echo Yii::t("default","Contact Last name")?></label>
                      <?php echo CHtml::textField('contact_lname',
                        isset($data['contact_lname'])?$data['contact_lname']:""
                        ,array(
                          'class'=>'form-control character_only',
                          'data-validation'=>"required",
                          'autocomplete'=>"off",
                        ))?>
                      </div>
                      <div class="col-md-3">
                        <label class="control-label"><?php echo Yii::t("default","Contact phone")?></label>
                        <?php //echo CHtml::textField('contact_phone',isset($data['contact_phone'])?$data['contact_phone']:"",array('class'=>'form-control','onkeypress'=>"return onlyNumbers();",'data-validation'=>"required",'maxlength'=>"15"))?>
                        <?php echo CHtml::textField('contact_phone',isset($data['contact_phone'])?$data['contact_phone']:"",array('class'=>'form-control ui-autocomplete-input mobile_inputs_pos','data-validation'=>"required",'maxlength'=>"15",'autocomplete'=>"off"))?>

                      </div>
                      <div class="col-md-3">
                        <label class="control-label"><?php echo Yii::t("default","Contact email")?></label>
                        <?php echo CHtml::textField('contact_email',isset($data['contact_email'])?$data['contact_email']:"",array('class'=>'form-control','data-validation'=>"required",'autocomplete'=>"off"))?>
                      </div>
                    </div>
                        <br/>
                    <div class="form-group">
                      <label class="control-label"><?php echo Yii::t("default","Contact Job Title")?></label>
                      <?php
                      echo CHtml::dropDownList('contact_job_title',
                        isset($data['contact_job_title'])?stripslashes($data['contact_job_title']):""
                        ,(array)Yii::app()->functions->job_title_list()
                        ,array('class'=>'form-control','autocomplete'=>"off",'id'=>'contact_job_title','placeholder'=>"Job Title"))
                        ?>
                      </div>

                      <div class="form-group">
                        <label class="control-label"><?php echo Yii::t("default","Contact Dob")?></label>
                        <?php //echo CHtml::textField('restaurant_phone',isset($data['restaurant_phone'])?$data['restaurant_phone']:"",array('class'=>'form-control','onkeypress'=>"return onlyNumbers();",'data-validation'=>"required",'maxlength'=>"15"))?>
                        <?php echo CHtml::textField('contact_dob',isset($data['contact_dob'])?$data['contact_dob']:"",array('class'=>'form-control before_date','autocomplete'=>"off",'data-validation'=>"required"))?>

                      </div>


        <!-- <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Country")?></label>
          <?php echo CHtml::dropDownList('country_code',
            isset($data['country_code'])?$data['country_code']:"",
            (array)Yii::app()->functions->CountryListMerchant(),
            array(
              'class'=>'form-control',
              'data-validation'=>"required"

            ))?>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Country code")?></label>
          <div class="col-md-9">
            <div class="m-b-10">
              <label class="custom-control label label-rouded label-themecolor">
              <?php echo isset($data['country_code'])?$data['country_code']:""?>
              </label>
            </div>
          </div>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Street address")?></label>
          <?php echo CHtml::textField('street',
            isset($data['street'])?$data['street']:""
            ,array(
              'class'=>'form-control',
              'data-validation'=>"required"
            ))?>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","City")?></label>
          <?php echo CHtml::textField('city',
            isset($data['city'])?$data['city']:""
            ,array(
              'class'=>'form-control',
              'data-validation'=>"required"
            ))?>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Post code/Zip code")?></label>
          <?php echo CHtml::textField('post_code',
            isset($data['post_code'])?$data['post_code']:""
            ,array(
              'class'=>'form-control',
              'maxlength'=>'6',
              'onkeypress'=>"return onlyNumbers();",
              'data-validation'=>"required"
            ))?>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","State/Region")?></label>
          <?php echo CHtml::textField('state',
            isset($data['state'])?$data['state']:""
            ,array(
              'class'=>'form-control',
              'data-validation'=>"required"
            ))?>
        </div> -->
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Search Contact Address")?></label>
          <?php
          echo CHtml::textField('contact_address',isset($data['contact_address'])?stripslashes($data['contact_address']):"",array('autocomplete'=>"nope",'class'=>"form-control",'data-validation'=>"required",'placeholder'=>"Search Your Address"));
          ?>
        </div>
        <div class="row">
          <div class="col-md-3">
            <label class="control-label"><?php echo t("Country")?></label>
            <?php echo CHtml::dropDownList('contact_country_code',
              isset($data['contact_country_code'])?$data['contact_country_code']: getOptionA('merchant_default_country'),
              (array)Yii::app()->functions->CountryList(),
              array(
                'class'=>'form-control',
                'data-validation'=>"required",
                'autocomplete'=>"off",
              ))?>
            </div>
            <div class="col-md-3">
              <label class="control-label"><?php echo Yii::t("default","Street address")?></label>
              <?php echo CHtml::textField('contact_street',
                isset($data['contact_street'])?$data['contact_street']:""
                ,array(
                  'class'=>'form-control',
                  'data-validation'=>"required",
                  'autocomplete'=>"off",
                ))?>
              </div>
              <div class="col-md-2">
                <label class="control-label"><?php echo Yii::t("default","City")?></label>
                <?php echo CHtml::textField('contact_city',
                  isset($data['contact_city'])?$data['contact_city']:""
                  ,array(
                    'class'=>'form-control',
                    'data-validation'=>"required",
                    'autocomplete'=>"off",
                  ))?>
                </div>
                <div class="col-md-2">
                  <label class="control-label"><?php echo Yii::t("default","Post code/Zip code")?></label>
                  <?php echo CHtml::textField('contact_post_code',isset($data['post_code'])?$data['post_code']:"",array('class'=>'form-control','data-validation'=>"required",'onkeypress'=>"return onlyNumbers();",'maxlength'=>"8",'autocomplete'=>"off"))?>
                </div>
                <div class="col-md-2">
                  <label class="control-label"><?php echo Yii::t("default","State/Region")?></label>
                  <?php echo CHtml::textField('contact_state',
                    isset($data['contact_state'])?$data['contact_state']:""
                    ,array(
                      'class'=>'form-control',
                      'data-validation'=>"required",
                      'autocomplete'=>"off",
                    ))?>
                  </div>
                </div>

      </fieldset>
    </div>
    <div class="tab-pane  p-20" id="Information" role="tabpanel"> <?php echo CHtml::textArea('merchant_information',
      Yii::app()->functions->getOption("merchant_information",Yii::app()->functions->getMerchantID())
      ,array(
       'class'=>"summernote"
       ))?> </div>
    <div class="tab-pane  p-20" id="LoginInformation" role="tabpanel">
      <div class="form-group">
        <label class="control-label"><?php echo Yii::t("default","Username")?></label>
        <?php echo CHtml::textField('username',
          isset($data['username'])?$data['username']:""
          ,array(
            'class'=>'form-control'
          ))?>
      </div>
      <div class="form-group">
        <label class="control-label"><?php echo Yii::t("default","Password")?></label>
        <?php echo CHtml::passwordField('password',
          ""
          ,array(
            'class'=>'form-control',
            'autocomplete'=>"off"
          ))?>
      </div>
    </div>
    <div class="tab-pane  p-20" id="GoogleMap" role="tabpanel">
      <?php
        $merchant_id=Yii::app()->functions->getMerchantID();
        $merchant_latitude=Yii::app()->functions->getOption("merchant_latitude",$merchant_id);
        $merchant_longtitude=Yii::app()->functions->getOption("merchant_longtitude",$merchant_id);
        ?>
      <div class="form-group">
        <label class="control-label"><?php echo Yii::t("default","Latitude")?></label>
        <?php echo CHtml::textField('merchant_latitude',
          $merchant_latitude
          ,array(
            'class'=>'form-control'
          ))?>
      </div>
      <div class="form-group">
        <label class="control-label"><?php echo Yii::t("default","Longitude")?></label>
        <?php echo CHtml::textField('merchant_longtitude',
          $merchant_longtitude
          ,array(
            'class'=>'form-control'
          ))?>
      </div>
      <div class="form-group">
        <label class="control-label"></label>
        <a href="javascript:;" class="get-coordinates"><?php echo t("Click here to get coordinates using your address")?></a>
      </div>
      <div id="google_map_wrap"></div>
    </div>


    <div class="tab-pane p-20" id="managingperson" role="tabpanel">
      <?php
      $person_array  =  json_decode($data['manging_person'],true);


      if(is_array($person_array) && count($person_array)>=1)
      {
        foreach($person_array as $key=>$person){ ?>
          <div class="person" id="person_manage_<?php echo $key; ?>">
            <div class="row">
              <?php if($key==0){ ?>
                <div class="col-md-2">
                  <label class="control-label"><?php echo Yii::t("default","First name"); ?></label>
                </div>
                <div class="col-md-2">
                  <label class="control-label"><?php echo Yii::t("default","Last name")?></label>
                </div>
                <div class="col-md-3">
                  <label class="control-label"><?php echo Yii::t("default","Job Title")?></label>
                </div>
                <div class="col-md-5">
                  <label class="control-label"><?php echo Yii::t("default","Phone")?></label>
                </div>
              <?php } ?>
              <div class="col-md-2">
                <div class="form-group">
                  <?php echo CHtml::textField('fname[]',
                    isset($person['fname'])?stripslashes($person['fname']):""
                    ,array(
                      'class'=>'form-control','id'=>'fname_'.$key,'placeholder'=>"First Name"
                    )); ?>
                  </div>
                </div>
                <div class="col-md-2">
                  <div class="form-group">
                    <?php echo CHtml::textField('lname[]',
                      isset($person['lname'])?stripslashes($person['lname']):""
                      ,array(
                        'class'=>'form-control','id'=>'lname_'.$key,'placeholder'=>"Last Name"
                      ))?>
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="form-group">
                      <?php
                      echo CHtml::textField('jobtitle[]',
                        isset($person['jobtitle'])?stripslashes($person['jobtitle']):""
                        ,array('class'=>'form-control','id'=>'jobtitle_'.$key,'placeholder'=>"Job Title"))
                        ?>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group">
                        <?php echo CHtml::textField('phone[]',
                          isset($person['phone'])?stripslashes($person['phone']):""
                          ,array(
                            'class'=>'form-control','id'=>'phone_'.$key,'placeholder'=>"Phone",'maxlength'=>"15"))
                            ?>
                          </div>
                        </div>
                        <div class="col-md-2">
                          <div class="form-group">
                            <?php if($key==0){ ?>
                              <button class="btn btn btn-info" type="button" id="addmore_person"><i class="fa fa-plus"></i> </button>
                            <?php } else { ?>
                              <button class="btn btn btn-danger person_remove" id="remove_<?php echo $key; ?>" type="button"><i class="fa fa-trash"></i></button>
                            <?php } ?>
                          </div>
                        </div>
                      </div>
                    </div>
            <?php } //End foreach $person_array
          } else { ?>
            <div class="person" id="person_manage_0">
              <div class="row">

                <div class="col-md-2">
                  <label class="control-label"><?php echo Yii::t("default","First name")?></label>
                </div>
                <div class="col-md-2">
                  <label class="control-label"><?php echo Yii::t("default","Last name")?></label>

                </div>
                <div class="col-md-3">
                  <label class="control-label"><?php echo Yii::t("default","Job Title")?></label>
                </div>
                <div class="col-md-5">
                  <label class="control-label"><?php echo Yii::t("default","Phone")?></label>
                </div>

                <div class="col-md-2">
                  <div class="form-group">
                    <?php echo CHtml::textField('fname[]',
                      isset($person['fname'])?stripslashes($person['fname']):""
                      ,array(
                        'class'=>'form-control','id'=>'fname_0','placeholder'=>"First Name"
                      )); ?>
                    </div>
                  </div>
                  <div class="col-md-2">
                    <div class="form-group">
                      <?php echo CHtml::textField('lname[]',
                        isset($person['lname'])?stripslashes($person['lname']):""
                        ,array(
                          'class'=>'form-control','id'=>'lname_0','placeholder'=>"Last Name"
                        ))?>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group">
                        <?php
                        echo CHtml::textField('jobtitle[]',
                          isset($person['jobtitle'])?stripslashes($person['jobtitle']):""
                          ,array('class'=>'form-control','id'=>'jobtitle_0','placeholder'=>"Job Title"))
                          ?>
                        </div>
                      </div>
                      <div class="col-md-3">
                        <div class="form-group">
                          <?php echo CHtml::textField('phone[]',
                            isset($person['phone'])?stripslashes($person['phone']):""
                            ,array(
                              'class'=>'form-control','id'=>'phone_0','placeholder'=>"Phone" ,'maxlength'=>"15"))
                              ?>
                            </div>
                          </div>
                          <div class="col-md-2">
                            <div class="form-group">
                              <button class="btn btn btn-info" type="button" id="addmore_person"><i class="fa fa-plus"></i> </button>
                            </div>
                          </div>
                        </div>
                      </div>
                    <?php } //end is_array($person_array) ?>

                  </div>
    <div class="tab-pane  p-20" id="MembershipStatus" role="tabpanel">
      <!--membership status-->
      <div class="form-group">
        <label class="control-label"><?php echo Yii::t("default","Package Name")?></label>
        <span class="uk-text-bold"><?php echo isset($data['package_name'])?ucwords($data['package_name']):"Not Available";?></span>
      </div>
      <div class="form-group">
        <label class="control-label"><?php echo Yii::t("default","Package Price")?></label>
        <span class="uk-text-primary"><?php echo adminCurrencySymbol().standardPrettyFormat($data['package_price'])?></span>
      </div>
      <div class="form-group">
        <label class="control-label"><?php echo Yii::t("default","Membership Expired On")?></label>
        <span class="uk-text-success">
          <?php if ( $data['membership_expired']!="0000-00-00"):?>
          <?php $date=date("F d Y",strtotime($data['membership_expired']));
            echo $date=Yii::app()->functions->translateDate($date);
            ?>
          <?php else :?>
          <p>Not Available</p>
          <?php endif;?>
        </span>
      </div>
    </div>
    <div class="tab-pane  p-20" id="PaymentHistory" role="tabpanel">
      <?php if ($payment_res=Yii::app()->functions->getMerchantPaymentTransaction(Yii::app()->functions->getMerchantID())):?>
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-body">
              <div class="table-responsive">
                <table id="table_list" class="display table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                  <caption>
                    <?php echo Yii::t("default","Merchant Payment History")?>
                  </caption>
                  <thead>
                    <th><?php echo Yii::t("default","Package Name")?></th>
                    <th><?php echo Yii::t("default","Amount")?></th>
                    <th><?php echo Yii::t("default","Expired On")?></th>
                    <th><?php echo Yii::t("default","Payment Type")?></th>
                    <th><?php echo Yii::t("default","Status")?></th>
                    <th><?php echo Yii::t("default","Transaction Date")?></th>
                  </thead>
                  <tbody>
                    <?php foreach ($payment_res as $val):?>
                    <tr>
                      <td><?php echo $val['package_name']?></td>
                      <td><?php echo Yii::app()->functions->standardPrettyFormat($val['price'])?></td>
                      <td><?php $date=prettyDate($val['membership_expired']);
                        echo $date=Yii::app()->functions->translateDate($date);
                        ?></td>
                      <td><?php echo strtoupper($val['payment_type']);?></td>
                      <td><?php echo Yii::t("default",$val['status'])?></td>
                      <td><?php $date=prettyDate($val['date_created'],true);
                        echo $date=Yii::app()->functions->translateDate($date);
                        ?></td>
                    </tr>
                    <?php endforeach;?>
                  </tbody>
                </table>
              </div>
            </div>

          </div>
        </div>
      </div>
      <?php else : ?>
      <p class="uk-text-warning"><?php echo Yii::t("default","No Payment records")?></p>
      <?php endif; ?>
    </div>

  </div>
  <hr>
  <div class="form-actions">
    <div class="row">
      <div class="col-md-offset-3 col-md-12">
        <input type="submit" id="save_merchant" value="<?php echo Yii::t("default","Save")?>" class="btn btn-success">
      </div>
    </div>
  </div>
</form>
<script type="text/javascript">

  var placeSearch, autocomplete,autocomplete2;
  var componentForm = {
    street : 'long_name',
    city      : 'long_name',
    state:      'long_name',
    country_code: 'long_name',
    post_code   : 'short_name'
  };
  var componentForm2 = {
    contact_street : 'long_name',
    contact_city      : 'long_name',
    contact_state:      'long_name',
    contact_country_code: 'long_name',
    contact_post_code   : 'short_name'
  };
  function initMap() {
    // Create the autocomplete object, restricting the search to geographical
    // location types.
    autocomplete = new google.maps.places.Autocomplete(
      /** @type {!HTMLInputElement} */(document.getElementById('restaurant_address')),
      {types: ['geocode','establishment']});
    // When the user selects an address from the dropdown, populate the address
    // fields in the form.
    autocomplete.addListener('place_changed', fillInAddress);

    autocomplete2 = new google.maps.places.Autocomplete(
      /** @type {!HTMLInputElement} */(document.getElementById('contact_address')),
      {types: ['geocode','establishment']});
    // When the user selects an address from the dropdown, populate the address
    // fields in the form.
    autocomplete2.addListener('place_changed', fillInAddress2);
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

       document.getElementById("street").value = street;
     }
     else if(addressType=="locality")
     {
      var city = place.address_components[i]["long_name"];

      document.getElementById("city").value = city;
    }
    else if(addressType=="administrative_area_level_1")
    {
      var state = place.address_components[i]["long_name"];

      document.getElementById("state").value = state;
    }
    else if(addressType=="country")
    {
      var country = place.address_components[i]["short_name"];

      document.getElementById("country_code").value = country;
    }
    else if(addressType=="postal_code")
    {
      var state = place.address_components[i]["short_name"];

      document.getElementById("post_code").value = state;
    }
  }

}

function fillInAddress2() {
    // Get the place details from the autocomplete object.
    var place   = autocomplete2.getPlace();

  /*   var lat     = place.geometry.location.lat();
    var lng     = place.geometry.location.lng();
    var placeId = place.place_id; */

    for (var component in componentForm2) {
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

       document.getElementById("contact_street").value = street;
     }

     else if(addressType=="locality")
     {
      var city = place.address_components[i]["long_name"];

      document.getElementById("contact_city").value = city;
    }
    else if(addressType=="administrative_area_level_1")
    {
      var state = place.address_components[i]["long_name"];

      document.getElementById("contact_state").value = state;
    }
    else if(addressType=="country")
    {
      var country = place.address_components[i]["short_name"];

      document.getElementById("contact_country_code").value = country;
    }
    else if(addressType=="postal_code")
    {
      var state = place.address_components[i]["short_name"];

      document.getElementById("contact_post_code").value = state;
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
