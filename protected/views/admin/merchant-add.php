<?php 
$url_login='';
if (isset($_GET['id']))
{
  if (!$data=Yii::app()->functions->getMerchant($_GET['id']))
  {
    echo "<div class=\"uk-alert uk-alert-danger\">".
    Yii::t("default","Sorry but we cannot find what your are looking for.")."</div>";
    return ;
  } 
  else 
  {
    $url_login=baseUrl()."/merchant/autologin/id/".$_GET['id']."/token/".$data['password'];  
  }
  $stripe_data=Yii::app()->functions->getMerchantStripe($_GET['id']);
}
  //'onkeypress'=>"return onlyNumbers()"
?>
<?php //echo "<pre>"; print_r($data); ?>
<?php //echo "<pre>"; print_r($stripe_data); exit(); ?>
<div class="row button-group">
  <div class="col-lg-12 col-xlg-6 m-b-10">
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/merchantAdd" class="btn btn-info waves-effect waves-light">
      <span class="btn-label">
        <i class="fa fa-plus"></i>
      </span>
      <?php echo Yii::t("default","Add New")?>
    </a>
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/merchant" class="btn btn-info waves-effect waves-light">
      <span class="btn-label">
        <i class="fa fa-list"></i>
      </span>
      <?php echo Yii::t("default","List")?>
    </a>
    <?php if (!empty($url_login)){ ?>
      <?php if($data['status']=='expired'){ ?>
        <button href="<?php echo $url_login;?>" class="btn btn-info waves-effect waves-light">
          <span class="btn-label">
            <i class="fa fa-list"></i>
            </span> <?php echo Yii::t("default","AutoLogin")?>
          </button>
        <?php } else { ?>
          <a target="_blank" href="<?php echo $url_login;?>" class="btn btn-info waves-effect waves-light">
            <span class="btn-label">
              <i class="fa fa-list"></i>
              </span> <?php echo Yii::t("default","AutoLogin")?>
            </a>
          <?php } ?>
        <?php } ?>
      </div>
    </div>
    <div class="spacer"></div>
    <div class="clear"></div>
    <div class="row">
      <div class="col-lg-12">
        <div class="card card-outline-primary">
          <div class="card-body">
            <ul class="nav nav-tabs customtab" role="tablist">
              <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#RestaurantInformation" role="tab"><?php echo t("Restaurant Information")?>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" data-toggle="tab" href="#LoginInformation" role="tab"><?php echo Yii::t("default","Login Information")?>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#MerchantType" role="tab"><?php echo Yii::t("default","Merchant Type")?></a>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#Featured" role="tab"><?php echo Yii::t("default","Featured")?>
          </a>
        </li>
        <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#PaymentHistory" role="tab"><?php echo Yii::t("default","Payment History")?></a></li>
        <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#PaymentSettings" role="tab"><?php echo Yii::t("default","Payment Settings")?></a></li>
        <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#GoogleMap" role="tab"><?php echo Yii::t("default","Google Map")?></a></li>
        <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#Others" role="tab"><?php echo Yii::t("default","Others")?></a></li>
        <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#Access" role="tab"><?php echo Yii::t("default","Access")?></a></li>
        <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#managingperson" role="tab"><?php echo Yii::t("default","Managing Person")?></a></li>
        <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#stripesettings" role="tab"><?php echo Yii::t("default","Stripe Settings")?></a></li>
      </ul>
      <form id="forms" class="form-horizontal">
        <?php 
        echo CHtml::hiddenField('action','addMerchant');
        FunctionsV3::addCsrfToken(false);
        ?>
        <?php echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:"");?> <?php echo CHtml::hiddenField('old_status',isset($data['status'])?$data['status']:"")?>
        <?php if (!isset($_GET['id'])):?>
          <?php echo CHtml::hiddenField("redirect",Yii::app()->request->baseUrl."/admin/merchantAdd")?>
        <?php endif; ?>
        <div class="tab-content">
          <div class="tab-pane p-20 active" id="RestaurantInformation" role="tabpanel">

            <div class="row"> 
              <div class="col-md-2">
                <label class="control-label"><?php echo Yii::t("default","Restaurant Slug")?></label>
                <?php echo CHtml::textField('restaurant_slug',
                  isset($data['restaurant_slug'])?stripslashes($data['restaurant_slug']):""
                  ,array(
                    'class'=>'form-control alphanumeric_only',
                    'autocomplete'=>"off"
                  ))?> 
                </div>
                <div class="col-md-4">
                  <label class="control-label"><?php echo Yii::t("default","Restaurant name")?></label>
                  <?php echo CHtml::textField('restaurant_name',
                    isset($data['restaurant_name'])?stripslashes($data['restaurant_name']):""
                    ,array(
                      'class'=>'form-control alphanumeric_only',
                      'autocomplete'=>"off"
                    ))?> 
                  </div>
                  <?php if ( Yii::app()->functions->getOptionAdmin('merchant_reg_abn')=="yes"):?>
                  <div class="col-md-2">
                    <label class="control-label"><?php echo Yii::t("default","Restaurant ABN")?></label>
                    <?php echo CHtml::textField('abn',isset($data['abn'])?$data['abn']:"",array('class'=>'form-control','autocomplete'=>"off",'onkeypress'=>"return onlyNumbers();",'data-validation'=>"required",'maxlength'=>"11"))?> 
                  </div>
                <?php endif;?>
                <div class="col-md-2">
                  <label class="control-label"><?php echo Yii::t("default","Restaurant Phone")?></label>
                  <?php //echo CHtml::textField('restaurant_phone',isset($data['restaurant_phone'])?$data['restaurant_phone']:"",array('class'=>'form-control','onkeypress'=>"return onlyNumbers();",'data-validation'=>"required",'maxlength'=>"15"))?> 
                  <?php echo CHtml::textField('restaurant_phone',isset($data['restaurant_phone'])?$data['restaurant_phone']:"",array('class'=>'form-control ui-autocomplete-input mobile_inputs_pos','autocomplete'=>"off",'data-validation'=>"required",'maxlength'=>"15"))?> 

                </div>
                <div class="col-md-2">
                  <label class="control-label"><?php echo Yii::t("default","Restaurant Email")?></label>
                  <?php //echo CHtml::textField('restaurant_phone',isset($data['restaurant_phone'])?$data['restaurant_phone']:"",array('class'=>'form-control','onkeypress'=>"return onlyNumbers();",'data-validation'=>"required",'maxlength'=>"15"))?> 
                  <?php echo CHtml::textField('restaurant_email',isset($data['restaurant_email'])?$data['restaurant_email']:"",array('class'=>'form-control','autocomplete'=>"off",'data-validation'=>"required"))?> 

                </div>
              </div>
              <br/>
              <!-- -->
              <div class="form-group">
                <label class="control-label"><?php echo Yii::t("default","Restaurant Web Site")?></label>
                <?php //echo CHtml::textField('restaurant_phone',isset($data['restaurant_phone'])?$data['restaurant_phone']:"",array('class'=>'form-control','onkeypress'=>"return onlyNumbers();",'data-validation'=>"required",'maxlength'=>"15"))?> 
                <?php echo CHtml::textField('restaurant_website',isset($data['restaurant_website'])?$data['restaurant_website']:"",array('class'=>'form-control ','autocomplete'=>"off",'data-validation'=>"required"))?> 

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
                            'class'=>"select2 select2-multiple",
                            'style'=>"width: 100%",
                            "multiple"=>"multiple",
                            'data-validation'=>"required",
                            'autocomplete'=>"off",
                          ))?> 
                        </div>
                        <div class="form-group">
                          <label class="control-label"><?php echo Yii::t("default","Services")?></label>
                          <?php echo CHtml::dropDownList('service',
                            isset($data['service'])?json_decode($data['service']):"",
                            (array)Yii::app()->functions->Services(true),          
                            array(
                              'class'=>'form-control select2 select2-multiple',
                              "multiple"=>"multiple",
                              'data-validation'=>"required",
                              'autocomplete'=>"off",
                            ))?> 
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
                                  <?php echo CHtml::textField('contact_phone',isset($data['contact_phone'])?$data['contact_phone']:"",array('class'=>'form-control mobile_inputs_pos','data-validation'=>"required",'maxlength'=>"15"))?> 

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
                                        <br/> 
                                        <div class="form-group">
                                          <?php 
                                          echo CHtml::checkBox('is_ready',
                                            $data['is_ready']==2?true:false
                                            ,array('value'=>2,'class'=>"filled-in")) ?>
                                            <label for="is_ready"><?php echo Yii::t("default","Published Merchant")?></label>
                                          </div>
                                          <div class="form-group">
                                            <label class="control-label"><?php echo Yii::t("default","Status")?></label>
                                            <?php echo CHtml::dropDownList('status',
                                              isset($data['status'])?$data['status']:"",
                                              (array)clientStatus(),          
                                              array(
                                                'class'=>'form-control',
                                                'data-validation'=>"required",
                                                'autocomplete'=>"off",
                                              )) ?> 
                                            </div>
                                            <?php if(isset($_GET['id'])){ ?>

                                             <div class="form-group">
                                               <?php 
                                               echo CHtml::checkBox('stripe_tos',
                                                $data['stripe_tos']==1?true:false
                                                ,array('value'=>1,'class'=>"filled-in")) ?>
                                                <label for="stripe_tos"><?php echo Yii::t("default","Term Of Service")?></label>
                                              </div>
                                            <?php } ?>   


                                          </div>
                                          <div class="tab-pane  p-20" id="LoginInformation" role="tabpanel">
                                            <div class="form-group">
                                              <label class="control-label"><?php echo Yii::t("default","Username")?></label>
                                              <?php echo CHtml::textField('username',
                                                isset($data['username'])?$data['username']:"",
                                                array('class'=>'form-control'))?> 
                                              </div>
                                              <div class="form-group">
                                                <label class="control-label"><?php echo Yii::t("default","Password")?></label>
                                                <?php echo CHtml::passwordField('password',"",array('class'=>'form-control','autocomplete'=>"off"))?> 
                                              </div>
                                            </div>
                                            <div class="tab-pane  p-20" id="MerchantType" role="tabpanel">
                                              <?php 
                                              Yii::app()->functions->data="list";
                                              ?>
                                              <div class="form-group">
                                                <label class="control-label"><?php echo t("Membership Type")?></label>
                                                <?php echo CHtml::dropDownList('merchant_type',
                                                  isset($data['merchant_type'])?$data['merchant_type']:''
                                                  ,FunctionsV3::MembershipType(),  array(
                                                    'class'=>'form-control'))?> 
                                                  </div>
                                                  <div class="membership_type_1">
                                                    <div class="form-group">
                                                      <label class="control-label"><?php echo Yii::t("default","Package Name")?></label>
                                                      <?php 
                                                      echo CHtml::dropDownList('package_id',
                                                        $data['package_id']
                                                        ,(array)Yii::app()->functions->getPackagesList() ,  array(
                                                         'class'=>'form-control','onChange' => 'package_data(this.value)'))
                                                         ?>
                                                       </div>
                                                       <div id="package_expired">
                                                        <div class="form-group">
                                                          <label class="control-label"><?php echo Yii::t("default","Package Price")?></label>
                                                          <span class="uk-text-primary">
                                                            <?php 
                                                            if($data['package_price']=="")
                                                            {
                                                              echo adminCurrencySymbol().package_price_format();
                                                            } 
                                                            else 
                                                            {
                                                              echo adminCurrencySymbol().standardPrettyFormat($data['package_price']);
                                                            }
                                                            ?>
                                                          </span> 
                                                        </div>
                                                      </div>
                                                      <div class="form-group">
                                                        <?php print($data['membership_expired']); ?>
                                                        <label class="control-label"><?php echo Yii::t("default","Membership Expired On")?></label>
                                                        <span class="uk-text-success">
                                                          <?php 
            //echo CHtml::hiddenField('membership_expired',$data['membership_expired']);
                                                          if($data['membership_expired']=="0000-00-00" || $data['membership_expired']=="")
                                                          {
                                                            echo CHtml::textField('membership_expired',date('Y-m-d'),array(
                                                              'class'=>"form-control mdate",
                                                              'data-validation'=>"requiredx",
                                                              'data-id'=>'membership_expired'
                                                            ));
                                                          }
                                                          else 
                                                          {
                                                            echo CHtml::textField('membership_expired',$data['membership_expired'],array(
                                                              'class'=>"form-control mdate",
                                                              'data-validation'=>"requiredx",
                                                              'data-id'=>'membership_expired'
                                                            ));
                                                          }
                                                          ?>
                                                        </span> 
                                                      </div>
                                                    </div>
                                                    <div class="membership_type_2">
                                                      <div class="form-group">
                                                        <label class="control-label"><?php echo Yii::t("default","commission on orders")?></label>
                                                        <?php 
                                                        $percent_commision=Yii::app()->functions->getOptionAdmin('admin_commision_percent');
                                                        if ($data['percent_commision']<=0){
                                                          $data['percent_commision']=$percent_commision;
                                                        }
                                                        
                                                        $commision_type=Yii::app()->functions->getOptionAdmin('admin_commision_type');
                                                        if (!empty($data['commision_type'])){
                                                          $data['commision_type']=$data['commision_type'];
                                                        }
                                                        
                                                        echo CHtml::dropDownList('commision_type',
                                                          isset($data['commision_type'])?$data['commision_type']:''
                                                          ,array(
                                                           'fixed'=>t("Fixed"),
                                                           'percentage'=>t("Percentage")
                                                         ),  array(
                                                          'class'=>'form-control'));
                                                        
                                                        echo CHtml::textField('percent_commision',
                                                          normalPrettyPrice($data['percent_commision'])
                                                          ,array(
                                                            'class'=>"form-control"
                                                          ))
                                                          ?>
                                                        </div>
                                                      </div>
                                                      <div class="form-group invoice_terms_wrap">
                                                        <label class="control-label"><?php echo t("Invoice Terms")?></label>
                                                        <?php echo CHtml::dropDownList('invoice_terms',
                                                          isset($data['invoice_terms'])?$data['invoice_terms']:'',FunctionsV3::InvoiceTerms(),array(
                                                            'class'=>"form-control"
                                                          ))?> 
                                                        </div>
                                                      </div>
                                                      <div class="tab-pane p-20" id="Featured" role="tabpanel">
                                                        <div class="form-group">
                                                          <?php 
                                                          if($data['is_featured']==1)
                                                          {
                                                            echo CHtml::checkBox('is_featured',false,array('class'=>"filled-in",'value'=>2));
                                                          }
                                                          else
                                                          {
                                                            echo CHtml::checkBox('is_featured',true,array('class'=>"filled-in",'value'=>2));
                                                          }
                                                          ?>
                                                          <label class="control-label" for="is_featured"><?php echo Yii::t("default","Featured")?>?</label>
                                                          <p class="text-muted"><?php echo Yii::t("default","Check this if you want this merchant featured on homepage")?></p>
                                                        </div>
                                                      </div>
                                                      <div class="tab-pane p-20" id="PaymentHistory" role="tabpanel">
                                                        <?php if ($payment_res=Yii::app()->functions->getMerchantPaymentTransaction( isset($_GET['id'])?$_GET['id']:'' )):?>
                                                        <div class="row">
                                                          <div class="col-12">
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
                                                                      <td><?php echo prettyDate($val['membership_expired'])?></td>
                                                                      <td><?php echo strtoupper($val['payment_type']);?></td>
                                                                      <td><?php echo Yii::t("default",$val['status'])?></td>
                                                                      <td><?php echo prettyDate($val['date_created'],true)?></td>
                                                                    </tr>
                                                                  <?php endforeach;?>
                                                                </tbody>
                                                              </table>
                                                            </div>
                                                          </div>
                                                        </div>
                                                        <?php else :?>
                                                          <p class="uk-text-warning"><?php echo Yii::t("default","No Payment records")?></p>
                                                        <?php endif;?>
                                                      </div>
                                                      <div class="tab-pane  p-20" id="PaymentSettings" role="tabpanel">
      <!--<div class="form-group">
        <label class="control-label"><?php echo Yii::t("default","Enabled Commission")?></label>
        <?php   
          echo CHtml::checkBox('is_commission',
          isset($data['is_commission'])==2?true:''
          ,array(
            'value'=>2,
            'class'=>"filled-in"
          ))
          ?> 
        </div>-->
        <?php $merchant_id=isset($_GET['id'])?$_GET['id']:''; ?>
        <p class="uk-text-danger"> <?php echo t("IMPORTANT: this settings is to DISABLED certain payment gateway to merchant, this section    
        is to DISABLED not ENABLED")?> </p>
        <h3><?php echo t("Disabled Payment Gateway")?></h3>
        <?php $payment_list=FunctionsV3::PaymentOptionList();?>
        <?php foreach ($payment_list as $key_payment=>$val_payment): $master_key="merchant_switch_master_".$key_payment?>
          <div class="form-group">
            <?php      
            echo CHtml::checkBox($master_key,
              Yii::app()->functions->getOption($master_key,$merchant_id)==1?true:false
              ,array(
                'value'=>1,
                'class'=>"filled-in"
              ))
              ?>
              <label for=<?php echo $master_key?> ><?php echo $val_payment?></label>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="tab-pane  p-20" id="GoogleMap" role="tabpanel">
          <?php 
          $lat=''; $lng='';
          if (!empty($merchant_id)){
           $lat=getOption($merchant_id,'merchant_latitude');
           $lng=getOption($merchant_id,'merchant_longtitude');
         }
         ?>
         <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Latitude")?></label>
          <?php echo CHtml::textField('merchant_latitude',
            $lat
            ,array(
              'class'=>'form-control',
          //'data-validation'=>"required"
            ))?> 
          </div>
          <div class="form-group">
            <label class="control-label"><?php echo Yii::t("default","Longitude")?></label>
            <?php echo CHtml::textField('merchant_longtitude',
              $lng
              ,array(
                'class'=>'form-control',
          //'data-validation'=>"required"
              ))?> 
            </div>
          </div>
          <div class="tab-pane  p-20" id="Others" role="tabpanel">
            <div class="form-group">
              <?php   
              echo CHtml::checkBox('merchant_master_table_boooking',
                Yii::app()->functions->getOption("merchant_master_table_boooking",$merchant_id)==1?true:false
                ,array(
                  'value'=>1,
                  'class'=>"filled-in"
                ))
                ?>
                <label class="control-label" for="merchant_master_table_boooking"><?php echo t("Disabled Table booking")?></label>
              </div>
              <div class="form-group">
                <?php       
                echo CHtml::checkBox('merchant_master_disabled_ordering',   
                  Yii::app()->functions->getOption("merchant_master_disabled_ordering",$merchant_id)==1?true:false    
                  ,array(   
                    'value'=>1,   
                    'class'=>"filled-in"    
                  ))    
                  ?>
                  <label class="control-label" for="merchant_master_disabled_ordering"><?php echo t("Disabled Ordering")?></label>
                </div>
                <div class="form-group">
                  <?php       
                  echo CHtml::checkBox('disabled_single_app_modules',   
                    Yii::app()->functions->getOption("disabled_single_app_modules",$merchant_id)==1?true:false    
                    ,array(   
                      'value'=>1,   
                      'class'=>"filled-in"    
                    ))    
                    ?>
                    <label class="control-label" for="disabled_single_app_modules"><?php echo t("Disabled Single App Modules")?></label>
                  </div>
                </div>
                <div class="tab-pane  p-20" id="Access" role="tabpanel">
                  <div class="merchant demo-checkbox">
                    <input type="checkbox" id="admin-select-access" class="filled-in checkall"/>
                    <label for="admin-select-access"><?php echo t("Select All")?></label>
                    <input type="checkbox" id="admin-unselect-access" class="filled-in uncheckall"/>
                    <label for="admin-unselect-access"><?php echo t("Unselect All")?></a></label>
                  </div>
    
      <ul class="user-access-list">
        <li>
          <?php     
          $user_access=array();
          if(isset($data['user_access'])){
           $user_access = json_decode($data['user_access'],true);
          }    
          echo CHtml::checkBox('access[]',
          in_array('can_published_merchant',(array)$user_access)?true:false
          ,array(
            'value'=>'can_published_merchant',
            'class'=>"can_published_merchant main-access admin-acess filled-in"
          ));
          ?>
          <label for="access"><?php echo t("Published Merchant");?></label>
        </li>
        <?php 
        $menu=Yii::app()->functions->merchantMenu();    
        foreach ($menu['items'] as $val) {       
         if(!isset($val['tag'])){
          $val['tag']='';
         }
        ?>
        <?php if ( $val['tag']!="logout" && count($val)>1):?>
          <?php //print_r($val['tag']);?>
          <li>
            <?php echo CHtml::checkBox('access[]',
              in_array($val['tag'],(array)$user_access)?true:false,
              array('value'=>$val['tag'],'class'=>$val['tag']." main-access admin-acess filled-in",'id'=>$val['tag']))?>
              <label for='<?php echo $val['tag']; ?>'><?php echo $val['label']?></label>
              <?php if(isset($val['items'])):?>
                <?php if (is_array($val['items']) && count($val['items'])>=1):?>
                <ul>
                  <?php foreach ($val['items'] as $vals):?>
                    <li> 
                      <?php echo CHtml::checkBox('access[]',
                        in_array($vals['tag'],(array)$user_access)?true:false,
                        array('value'=>$vals['tag'],'class'=>$val['tag']." parent-access admin-acess filled-in",'id'=>$vals['tag']))?>
                        <label for="<?php echo $vals['tag']?>"><?php echo $vals['label']?></label>
                      </li>
                    <?php endforeach; ?>
                  </ul>
                <?php endif; ?>
              <?php endif; ?>
            </li>
          <?php endif; ?>
        <?php }  ?>
      </ul>
    </div>

    <div class="tab-pane p-20" id="managingperson" role="tabpanel">
      <input type="hidden" name="response_account_id" id="response_account_id" value="<?php echo $stripe_data['response_account_Id'] ?>" />
      <input type="hidden" name="response_external_person_id" id="response_external_person_id" value="<?php echo $stripe_data['response_external_person_id'] ?>" />
      <?php
      $person_array  =  json_decode($data['manging_person'],true);        
      if(is_array($person_array) && count($person_array>=1))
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

                  <div class="tab-pane  p-20" id="stripesettings" role="tabpanel">
                    <div class="form-group">
                      <label class="control-label"><?php echo Yii::t("default","Account Holder Name")?></label>
                      <?php echo CHtml::textField('external_account_holder_name',
                        isset($stripe_data['external_account_holder_name'])?stripslashes($stripe_data['external_account_holder_name']):""
                        ,array('class'=>'form-control',
                      ))?> 
                    </div>
                    <div class="form-group">
                      <label class="control-label"><?php echo Yii::t("default","Account Holder Type")?></label>
                      <?php 
                      $holder_type=array(
                       'individual'=>'Individual',
                       "company"=>"Company"

                     );   

                      echo CHtml::dropDownList('external_account_holder_type',
                        isset($stripe_data['external_account_holder_type'])?$stripe_data['external_account_holder_type']: getOptionA('admin_currency_set'),
          //Yii::app()->functions->getOptionAdmin('admin_currency_set'),
                        $holder_type,
                        array('class'=>"form-control",'data-validation'=>"required"));
                        ?>

                      </div>

                      <div class="form-group">
                        <label class="control-label"><?php echo Yii::t("default","Account Country")?></label>

                        <?php echo CHtml::dropDownList('account_country',
                          isset($stripe_data['account_country'])?$stripe_data['account_country']: getOptionA('merchant_default_country'),
                          (array)Yii::app()->functions->CountryList(),          
                          array(
                            'class'=>'form-control',
                            'data-validation'=>"required"
                          ))?> 

          <!-- 
        <?php echo CHtml::textField('account_country',
          isset($stripe_data['account_country'])?stripslashes($stripe_data['account_country']):""
          ,array('class'=>'form-control'))?> --> 
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo Yii::t("default","Account Currency")?></label>
          <?php 
          echo CHtml::dropDownList('external_bank_currency',
            isset($stripe_data['external_bank_currency'])?$stripe_data['external_bank_currency']: getOptionA('admin_currency_set'),
          //Yii::app()->functions->getOptionAdmin('admin_currency_set'),
            (array)Yii::app()->functions->currencyList(),
            array('class'=>"form-control",'data-validation'=>"required"));
            ?>

          </div>
          <div class="form-group">
            <label class="control-label"><?php echo Yii::t("default","Bank Name")?></label>
            <?php echo CHtml::textField('external_bank_name',
              isset($stripe_data['external_bank_name'])?stripslashes($stripe_data['external_bank_name']):""
              ,array('class'=>'form-control'))?> 
            </div>

            <div class="form-group">
              <label class="control-label"><?php echo Yii::t("default","BSB / Routing Number")?></label>
              <?php echo CHtml::textField('external_bsb_number',
                isset($stripe_data['external_bsb_number'])?stripslashes($stripe_data['external_bsb_number']):""
                ,array('class'=>'form-control'))?> 
              </div>
              
              <div class="form-group">
                <label class="control-label"><?php echo Yii::t("default","Account Number")?></label>
                <?php echo CHtml::textField('external_account_number',
                  isset($stripe_data['external_account_number'])?stripslashes($stripe_data['external_account_number']):""
                  ,array('class'=>'form-control'))?> 
                </div>
              </div>

            </div>
            <hr>
            <div class="form-actions">
              <div class="row">
                <div class="col-md-offset-3 col-md-12">
                  <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-success">
                </div>
              </div>
            </div>
          </form>
          <script>
            function package_data(id) {
              var params = "action=onchangeMerchantpkg&package_id=" + id;
              params += addValidationRequest();
              var html = "";
              $.ajax({
                type: "POST",
                url: ajax_url,
                data: params,
                dataType: 'json',
                success: function(data) {
                  html += '<div class="form-group">';
                  html += '<label class="control-label"><?php echo Yii::t("default","Package Price"); ?></label>';
                  html += '<span class="uk-text-primary"><?php echo " ".adminCurrencySymbol(); ?>' + data.details + '</span>';
                  html += '</div>';
      /*html+='<div class="form-group">';
      html+='<?php print($data["membership_expired"]) ?><label class="control-label"><?php echo Yii::t("default","Membership Expired On")?></label>';
      html+='<span class="uk-text-success">';
      html+='<?php echo CHtml::textField("membership_expired",$data["membership_expired"],array("class"=>"form-control mdate","data-validation"=>"requiredx","data-id"=>"membership_expired")) ?>';
      html+='</span>'; 
      html+='</div>';*/
      $('#package_expired').html(html);
    },
    error: function(data) {
      alert("error");
    }
  });
            }
            document.getElementById('percent_commision').onkeypress = function(e) {
              var str = document.getElementById('percent_commision').value;
  //for numeric and dot value only
  if (((e.keyCode < 48) || (e.keyCode > 57)) && (e.keyCode != 46)) {
    e.preventDefault();
    return false;
  }
  // for first character dot not allowed
  if ((str.length == 0) && (e.keyCode == 46)) {
    e.preventDefault();
    return false;
  }
  //for only single dot allowed in string
  if (e.keyCode === 46 && str.split('.').length > 1) {
    e.preventDefault();
    return false;
  }
}
</script>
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
