<div class="box-grey rounded" style="margin-top:0;">
   
    <?php echo CHtml::hiddenField('mobile_country_code',Yii::app()->functions->getAdminCountrySet(true));?>
    <fieldset class="checkuser">
      <div class="section-label">
        <a class="section-label-a"><span class="bold" style="background:#fff;">
          <?php echo t("Check User")?></span><b></b>
        </a>
      </div>
      <div class="row top10 form-group">
        <div class="col-md-3"><?php echo t("Mobile")?></div>
        <div class="col-md-6 ">
          <?php echo CHtml::textField('checkMobile',$mobile
            ,array(
            'class'    =>'grey-fields ui-autocomplete-input checkMobile',
            'required' =>true,
            'onkeydown'   =>"checkUser(event)",
            ))?>
        </div>
      </div>
    </fieldset>
    <fieldset class="login">
      <form class="forms" id="frm-book" onsubmit="return false;">
      <?php echo CHtml::hiddenField('action','clientLogin')?>
      <?php echo CHtml::hiddenField('currentController','store')?>
      <?php echo CHtml::hiddenField('merchant-id',$merchant_id)?>
        <div class="section-label">
          <a class="section-label-a">
            <span class="bold" style="background:#fff;">
            <i class="ion-android-contact"></i>
            <?php echo t("Log in to your account")?></span>
            <b></b>
          </a>
        </div>
        <div class="row top10 form-group">
          <div class="col-md-3"><?php echo t("Email")?></div>
          <div class="col-md-6 ">
            <?php echo CHtml::textField('username',$email       
              ,array(
              'class'=>'grey-inputs',
              'required'=>true,
              'placeholder'=>t("Mobile number or email")
            ))?>
          </div>
        </div>
        <div class="row top10 form-group">
          <div class="col-md-3"><?php echo t("Password")?></div>
          <div class="col-md-6 ">
            <?php echo CHtml::passwordField('password',$password       
              ,array(
              'class'=>'grey-inputs',
              'required'=>true,
            ))?>
          </div>
        </div>
        <button class="green-button pull-right"  type="submit" id="">Login</button>
      </form>
    </fieldset>

    <fieldset class="signup">
      <form class="forms" id="frm-book" onsubmit="return false;">
      <?php echo CHtml::hiddenField('action','bookATable')?>
      <?php echo CHtml::hiddenField('currentController','store')?>
      <?php echo CHtml::hiddenField('merchant-id',$merchant_id)?>
        <div class="section-label">
          <a class="section-label-a"><span class="bold" style="background:#fff;"><?php echo t("Sign up Information")?></span><b></b></a>
        </div>

        <?php 
            $booking_name=''; $email=''; $mobile='';
            if ( Yii::app()->functions->isClientLogin()){
              $booking_name=Yii::app()->functions->getClientName() ." ".$_SESSION['kr_client']['last_name'];
              $email=$_SESSION['kr_client']['email_address'];
              $mobile=$_SESSION['kr_client']['contact_phone'];
            }
            ?>
        <div class="row top10 form-group">
          <div class="col-md-3 ">
            <?php echo t("Name")?>
          </div>
          <div class="col-md-6 ">
            <?php echo CHtml::textField('booking_name',$booking_name       
                ,array(
                'class'=>'grey-inputs',
                'required'=>true,
                ))?>
          </div>
        </div>
        <!--row-->
        <div class="row top10 form-group">
          <div class="col-md-3 ">
            <?php echo t("Email")?>
          </div>
          <div class="col-md-6 ">
            <?php echo CHtml::textField('email',$email       
                ,array(
                'class'=>'grey-inputs',
                'required'=>true,
                ))?>
          </div>
        </div>
        <!--row-->
        <div class="row top10 form-group">
          <div class="col-md-3 ">
            <?php echo t("Mobile")?>
          </div>
          <div class="col-md-6 ">
            <?php echo CHtml::textField('mobile',$mobile
                ,array(
                'class'=>'grey-fields full-width mobile_inputs ',
                'required'=>true,
                ))?>
          </div>
        </div>

        <div class="row top10 form-group">
          <div class="col-md-3"><?php echo t("Password")?></div>
          <div class="col-md-6 ">
            <?php echo CHtml::textField('password',$password       
              ,array(
              'class'=>'grey-inputs',
              'required'=>true,
            ))?>
          </div>
        </div>
        <div class="row top10 form-group">
          <div class="col-md-3"><?php echo t("Confirm Password")?></div>
          <div class="col-md-6 ">
            <?php echo CHtml::textField('c_password',$c_password       
              ,array(
              'class'=>'grey-inputs',
              'required'=>true,
            ))?>
          </div>
        </div>
        <a class="green-button pull-right" id="">Sign Up</a>
      </form>
    </fieldset>

    <fieldset id="booking_information" class="">
      <div class="section-label">
        <a class="section-label-a"><span class="bold" style="background:#fff;"><?php echo t("Booking Information")?></span><b></b></a>
      </div>
      <div class="row top10 form-group">
        <div class="col-md-3 "> <?php echo t("Number Of Guests")?></div>
        <div class="col-md-6">
          <?php echo CHtml::textField('number_guest','' ,
              array('class'=>'numeric_only grey-inputs',
                     //'oninput'=>"this.className = ''",
                    'required'=>true))?>
        </div>
      </div>
      <!--row-->
      <div class="row top10 form-group">
        <div class="col-md-3"><?php echo t("Date Of Booking")?></div>
        <div class="col-md-6">
          <?php echo CHtml::hiddenField('date_booking')?>
          <?php echo CHtml::textField('date_booking1',''       
              ,array(
              'class'=>'date_booking grey-inputs',
              'required'=>true,
              'data-id'=>'date_booking'
              ))?>
        </div>
      </div>
      <!--row-->
      <?php $detect = new Mobile_Detect;?>
      <?php if ( $detect->isMobile()):?>
      <div class="row top10 form-group">
        <div class="col-md-3"><?php echo t("Time")?></div>
        <div class="col-md-6">
          <?php
              echo CHtml::dropDownList('booking_time','',
              (array)FunctionsV3::timeList(),
              array('class'=>"grey-inputs"))
              ?>
        </div>
      </div>
      <?php else :?>
      <div class="row top10 form-group">
        <div class="col-md-3"><?php echo t("Time")?></div>
        <div class="col-md-6">
          <?php echo CHtml::textField('booking_time',''      
              ,array(
              'class'=>'grey-inputs booking_time_desktop',
              'required'=>true,
              ))?>
        </div>
      </div>
      <?php endif;?>

      <div class="row top10 form-group">
        <div class="col-md-3 ">
          <?php echo t("Booking Tag")?>
        </div>


        <div class="col-md-6">
          <?php $taglist = (array)Yii::app()->functions->tagList();?>
            <?php if (is_array($taglist) && count($taglist)>=1):?>
              <div class="row">
                <?php foreach($taglist as $key_id=>$val): ?>
                  <?php //print_r($val);?>
                  <div class="col-md-6">
                    <span class="delivery-asap">
                      <span class="uk-text-small uk-text-muted"><?php print_r($val);?></span>
                      <?php echo CHtml::checkBox('booking_tag_id[]',false,array('class'=>"icheck"))?>
                    </span>
                  </div>
                <?php endforeach;?>
              </div>
            <?php endif;?> 

         <!--  <span class="delivery-asap">
            <span class="uk-text-small uk-text-muted"><?php echo Yii::t("default","Delivery ASAP?")?></span>
            <?php echo CHtml::checkBox('delivery_asap',false,array('class'=>"icheck"))?>
          </span>

          <span class="delivery-asap">
            <span class="uk-text-small uk-text-muted"><?php echo Yii::t("default","Delivery ASAP?")?></span>
            <?php echo CHtml::checkBox('delivery_asap',false,array('class'=>"icheck"))?>
          </span> -->

        </div>


        <!-- <div class="col-md-6">
          <?php 
              echo CHtml::dropDownList('booking_tag_id',$booking_tag_id,
              (array)Yii::app()->functions->tagList(),
              array('class'=>'grey-fields full-width',
                    'data-validation'=>"required"
              ));
            ?>
        </div> -->
      </div>
      <!--row-->
      <div class="row top10 form-group">
        <div class="col-md-3 ">
          <?php echo t("Your Instructions")?>
        </div>
        <div class="col-md-6 ">
          <?php echo CHtml::textArea('booking_notes',''      
              ,array(
              'class'=>'grey-inputs'       
              ))?>
        </div>
      </div>
      <!--row-->
      <div class="row top10">
        <div style="overflow:auto;">
          <div style="float:right;">
            <button type="button" id="previous" class="orange-button">Previous</button>
            <button type="submit" id="submit" class="green-button pull-right">Book a Table</button>
          </div>
        </div>
      </div>
    </fieldset>

</div>
<!--end box-->
<style type="text/css">
  .login,
  .signup,
  #booking_information{
    display:none;
  }
  </style> 
<!--  jquery script  -->

 