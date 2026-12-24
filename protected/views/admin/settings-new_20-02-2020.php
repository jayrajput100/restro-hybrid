<form class="uk-form uk-form-horizontal forms" id="forms">
<?php 
echo CHtml::hiddenField('action','adminSettings');
FunctionsV3::addCsrfToken(false);
?>


 <!--  <div class="card card-outline-primary">
  	<div class="card-header">
   	 <h4 class="m-b-0 text-white">Settings</h4>
  	</div>
    <div class="card-body p-b-0">
   
      <ul id="uk_tab" data-uk-tab="{connect:'#tab-content'}" class="nav nav-tabs customtab2" role="tablist">
        <li class="nav-item"> <a class="nav-link active" data-toggle="tab" href="#home7" role="tab"><span class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down"><?php echo t("Website")?></span></a> </li>
        <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#profile7" role="tab"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">Profile</span></a> </li>
        <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#messages7" role="tab"><span class="hidden-sm-up"><i class="ti-email"></i></span> <span class="hidden-xs-down">Messages</span></a> </li>
      </ul>

      <div class="tab-content">
        <div class="tab-pane active" id="home7" role="tabpanel">
          <div class="p-20">
            <h3>Best Clean Tab ever</h3>
            <h4>you can use it with the small code</h4>
            <p>Donec pede justo, fringilla vel, aliquet nec, vulputate eget, arcu. In enim justo, rhoncus ut, imperdiet a.</p>
          </div>
        </div>	
        <div class="tab-pane  p-20" id="profile7" role="tabpanel">2</div>
        <div class="tab-pane p-20" id="messages7" role="tabpanel">3</div>
      </div>
    </div>
  </div> -->

<div class="card card-outline-primary">
  <div class="card-header">
    <h4 class="m-b-0 text-white">Settings</h4>
  </div>
  <div class="card-body">
		<ul id="uk_tab" data-uk-tab="{connect:'#tab-content'}" class="nav nav-tabs customtab2" role="tablist">
		  <li class="nav-item active"><a href="#" class="nav-link active" data-toggle="tab" href="#Website" role="tab"><?php echo t("Website")?></a></li>
		  <!--<li class="nav-item"><a href="#" class="nav-link" data-toggle="tab" role="tab"><?php echo t("Google API Key")?></a></li>-->
		  <li class="nav-item"><a href="#" class="nav-link" data-toggle="tab" role="tab"><?php echo t("Map API Keys")?></a></li>
		  <li class="nav-item"><a href="#" class="nav-link" data-toggle="tab" role="tab"><?php echo t("Google Recaptcha Settings")?></a></li>
		  <li class="nav-item"><a href="#" class="nav-link" data-toggle="tab" role="tab"><?php echo t("Printing Options")?></a></li>
		  <li class="nav-item"><a href="#" class="nav-link" data-toggle="tab" role="tab"><?php echo t("Login & Signup")?></a></li>
		  <li class="nav-item"><a href="#" class="nav-link" data-toggle="tab" role="tab"><?php echo t("Terms and Conditions")?></a></li>
		  <li class="nav-item"><a href="#" class="nav-link" data-toggle="tab" role="tab"><?php echo t("Reviews")?></a></li>
		  <li class="nav-item"><a href="#" class="nav-link" data-toggle="tab" role="tab"><?php echo t("Website Security")?></a></li>
		  <li class="nav-item"><a href="#" class="nav-link" data-toggle="tab" role="tab"><?php echo t("Website Timezone")?></a></li>
		  <li class="nav-item"><a href="#" class="nav-link" data-toggle="tab" role="tab"><?php echo t("Website Ordering")?></a></li>
		  <li class="nav-item"><a href="#" class="nav-link" data-toggle="tab" role="tab"><?php echo t("Menu Options")?></a></li>
		  <li class="nav-item"><a href="#" class="nav-link" data-toggle="tab" role="tab"><?php echo t("Order Status")?></a></li>
		  <li class="nav-item"><a href="#" class="nav-link" data-toggle="tab" role="tab"><?php echo t("Merchant Registration")?></a></li>
		  <li class="nav-item"><a href="#" class="nav-link" data-toggle="tab" role="tab"><?php echo t("Address & Currency")?></a></li>
		  <li class="nav-item"><a href="#" class="nav-link" data-toggle="tab" role="tab"><?php echo t("Home Search Area")?></a></li>
		  <li class="nav-item"><a href="#" class="nav-link" data-toggle="tab" role="tab"><?php echo t("Order Cancellation")?></a></li>
		  <li class="nav-item"><a href="#" class="nav-link" data-toggle="tab" role="tab"><?php echo t("Book a Table")?></a></li>
		  <li class="nav-item"><a href="#" class="nav-link" data-toggle="tab" role="tab"><?php echo t("Others")?></a></li>
		</ul>
		<ul class="uk-switcher uk-margin uk_tab" id="tab-content" >
		  <li class="uk-active">

			  <div class="row">	
					<div class="col-md-12">
						<div class="form-group">
							<label><?php echo Yii::t("default","Title")?></label>  
							<?php 
								echo CHtml::textField('website_title',
								Yii::app()->functions->getOptionAdmin('website_title'),
								array(
								'class'=>" form-control",
								'placeholder'=>"Title of the website"
								))
							?> 
						</div>
					</div>
				</div>
				<?php 
					$country_list=require_once "CountryCode.php";
					$country_list2=$country_list;
					//array_unshift($country_list2,t("All"));
					$merchant_specific_country=Yii::app()->functions->getOptionAdmin('merchant_specific_country');
					if (!empty($merchant_specific_country)){
					$merchant_specific_country=json_decode($merchant_specific_country);
					}
				?>
				<div class="row">	
				 	<div class="col-md-6">
						<div class="form-group"> 
						  <label class="uk-form-label"><?php echo t("Desktop Website Logo")?></label>
						  <a href="javascript:;" id="sau_upload_file" 
						   class="button uk-button" data-progress="sau_progress" data-preview="website_logo_preview" data-field="photo">
						    <?php echo t("Browse")?>
						  </a>
						</div>
						<div class="sau_progress"></div>
						<p class="uk-text-muted"><?php echo Yii::t("default","Desktop Website logo")?> 352x139</p>
						<div class="website_logo_preview">
						  <?php 
							 $website_logo = getOptionA('website_logo');
							 if(!empty($website_logo)){
							 	echo '<img src="'.FunctionsV3::getImage($website_logo).'" class="uk-thumbnail" id="logo-small"  />';
							 	echo CHtml::hiddenField('photo',$website_logo);
							 	echo '<br/>';
							 	echo '<a href="javascript:;" class="sau_remove_file" data-preview="website_logo_preview" >'.t("Remove image").'</a>';
							 }
						 ?>
						</div>

						<div class="website_logo_preview">
						  <?php 
							 $website_logo = getOptionA('website_logo');
							 if(!empty($website_logo)){
							 	echo '<img src="'.FunctionsV3::getImage($website_logo).'" class="uk-thumbnail" id="logo-small"  />';
							 	echo CHtml::hiddenField('photo',$website_logo);
							 	echo '<br/>';
							 	echo '<a href="javascript:;" class="sau_remove_file" data-preview="website_logo_preview" >'.t("Remove image").'</a>';
							 }
						  ?>
						</div>
						</div>
					</div>
			
				
				<!--MOBILE LOGO -->
				 	<div class="col-md-6">
				 		<div class="form-group">
				    	<label class="uk-form-label"><?php echo t("Mobile Website Logo")?></label>
					    <a href="javascript:;" id="saup_upload_file" 
					     class="button uk-button" data-progress="saup_progress" data-preview="mobile_logo_preview" data-field="mobilelogo" >
					     <?php echo t("Browse")?>
					    </a>
				  	</div>
				  	<div class="saup_progress"></div>
						<div class="mobile_logo_preview">
						  <?php 
						    $mobilelogo = getOptionA('mobilelogo');
							  if(!empty($mobilelogo)){
							   	echo '<img src="'.FunctionsV3::getImage($mobilelogo).'" class="uk-thumbnail" id="logo-small"  />';
								 	echo CHtml::hiddenField('mobilelogo',$mobilelogo);
								 	echo '<br/>';
								  echo '<a href="javascript:;" class="sau_remove_file" data-preview="mobile_logo_preview" >'.t("Remove image").'</a>';
								}
							 ?>	 
						  </div>
				  </div>
				</div>
				<!--END MOBILE LOGO -->	
		  </li>
		  <!--END WEBSITE TAB-->
		  
		  <li>
		  	<div class="row">	
					<div class="col-md-12">
					  <div class="uk-form-row">
							<label class="uk-form-label"><?php echo t("Choose Map Provider")?></label>
							<?php 
							echo CHtml::dropDownList('map_provider',
							getOptionA('map_provider'),array(
							  'google.maps'=>t("Google Maps (default)"),
							  'mapbox'=>t("Mapbox"),
							),array(
							  'class'=>"form-control"    
							));
							?>
						</div>
					</div>
				</div>
				<hr>
				<div class="row">	
					<div class="col-md-6">
			    	<h3 class="text-info"><?php echo t("Google Maps")?></h3>
					  
						<div class="uk-form-row">
							<label class="uk-form-label"><?php echo t("Geocoding API Key")?></label>
							<?php 
							echo CHtml::textField('google_geo_api_key',
							Yii::app()->functions->getOptionAdmin('google_geo_api_key'),array(
							'class'=>"form-control"    
							));
							?>
						</div>
				
						<p class="uk-text-small uk-text-muted">
							<span style="color:red;"><?php echo t("Note")?>:</span>
							<?php echo t("these section is now mandatory in order for your search functions will work 100%")?><br/>
							<?php echo t("enabled Google Maps Distance Matrix API, Google Maps Geocoding API and Google Maps JavaScript API in your google developer account")?></p>
				
						<div class="form-group row">
							<label class="control-label  col-md-6"><?php echo t("Method of distance calculation")?></label>
							<div class="col-md-6">
								<?php 
									echo CHtml::dropDownList('google_distance_method',getOptionA('google_distance_method'),array(
									'straight_line'=>t("Straight line"),
									'driving'=>t("Driving"),
									'transit'=>t("Transit")
									),array(
							  'class'=>"form-control"    
							))
								?>
							</div>
						</div>
				
					
						<div class="form-group row">
							<div class="col-md-6">
								<?php 
									echo CHtml::checkBox('google_use_curl',
									Yii::app()->functions->getOptionAdmin('google_use_curl')==2?true:false
									,array(
									'class'=>"filled-in",
									'value'=>2
									))
								?>   
								<label for="google_use_curl"><?php echo Yii::t("default","Use CURL")?>?</label> 
							</div>  
						</div>
					
						<div class="form-group row">
							<div class="col-md-6">
							   <a href="<?php echo Yii::app()->createUrl('admin/testmapapi')?>"	target="_blank" class="uk-button"><?php echo t("Click here to test API")?></a>
						  </div>
					  </div>
					</div>
					
			
			
		
					<div class="col-md-6">
						<h3 class="text-info"><?php echo t("Mapbox")?></h3>
						<div class="uk-form-row">
						<label class="uk-form-label"><?php echo t("Access Token")?></label>
						<?php 
						echo CHtml::textField('mapbox_access_token',
						Yii::app()->functions->getOptionAdmin('mapbox_access_token'),array(
						'class'=>"form-control"    
						));
						?>
						</div>
				
						<div class="uk-form-row">
						<label class="uk-form-label"><?php echo t("Default Zoom")?></label>
						<?php 
						echo CHtml::textField('mapbox_default_zoom',
						Yii::app()->functions->getOptionAdmin('mapbox_default_zoom'),array(
						'class'=>"numeric_only form-control",
						'placeholder'=>t("Default is 13")
						));
						?>
						</div>
				
						<div class="uk-form-row">
							<a href="<?php echo Yii::app()->createUrl('admin/testmapapi')?>"	target="_blank" class="uk-button"><?php echo t("Click here to test API")?></a>
						</div>
					</div>
				</div>
		  </li>
		  <!--END GOOGLE API TAB-->
		  
		  <li>
		  
			
			<p class="uk-text-small uk-text-muted"><?php echo t("These section is optional")?></p>
			
			<div class="uk-form-row">
				<label class="uk-form-label"><?php echo Yii::t("default","Site Key")?></label>
				<?php 
				echo CHtml::textField('captcha_site_key',
				Yii::app()->functions->getOptionAdmin('captcha_site_key')
				,array(
				'class'=>"uk-form-width-large"
				))
				?>
			</div>
			
			<div class="uk-form-row">
			<label class="uk-form-label"><?php echo Yii::t("default","Secret Key")?></label>
			<?php 
			echo CHtml::textField('captcha_secret',
			Yii::app()->functions->getOptionAdmin('captcha_secret')
			,array(
			'class'=>"uk-form-width-large"
			))
			?>
			</div>
			
			<div class="uk-form-row">
			<label class="uk-form-label"><?php echo Yii::t("default","Language")?></label>
			<?php 
			echo CHtml::textField('captcha_lang',
			Yii::app()->functions->getOptionAdmin('captcha_lang')
			,array(
			'class'=>"uk-form-width-medium"
			));  
			?>
			<span class="uk-text-muted text-info"><?php echo t("default is = en");?></span>
			</div>
			
			<div class="uk-form-row">
			 
			<?php 
			echo CHtml::checkBox('captcha_customer_signup',
			Yii::app()->functions->getOptionAdmin('captcha_customer_signup')==2?true:false
			,array(
			'class'=>"filled-in",
			'value'=>2
			))
			?>    
			<label for="captcha_customer_signup"><?php echo Yii::t("default","Enable Customer signup")?></label> 
			</div>
			
			<div class="uk-form-row">
			
			<?php 
			echo CHtml::checkBox('captcha_merchant_signup',
			Yii::app()->functions->getOptionAdmin('captcha_merchant_signup')==2?true:false
			,array(
			'class'=>"filled-in",
			'value'=>2
			))
			?>    
			<label for="captcha_merchant_signup"><?php echo Yii::t("default","Enable Merchant signup")?></label>  
			</div>
			
			<div class="uk-form-row">
			  
			<?php 
			echo CHtml::checkBox('captcha_customer_login',
			Yii::app()->functions->getOptionAdmin('captcha_customer_login')==2?true:false
			,array(
			'class'=>"filled-in",
			'value'=>2
			))
			?>    
			<label for="captcha_customer_login"><?php echo Yii::t("default","Enable Customer login")?></label>
			</div>
			
			<div class="uk-form-row">
			  
			<?php 
			echo CHtml::checkBox('captcha_merchant_login',
			Yii::app()->functions->getOptionAdmin('captcha_merchant_login')==2?true:false
			,array(
			'class'=>"filled-in",
			'value'=>2
			))
			?>    
			<label for="captcha_merchant_login"><?php echo Yii::t("default","Enable Merchant login")?></label>
			</div>
			
			<div class="uk-form-row">
			
			<?php 
			echo CHtml::checkBox('captcha_admin_login',
			Yii::app()->functions->getOptionAdmin('captcha_admin_login')==2?true:false
			,array(
			'class'=>"filled-in",
			'value'=>2
			))
			?>   
			<label for="captcha_admin_login"><?php echo Yii::t("default","Enable Admin login")?></label>   
			</div>
			
			<div class="uk-form-row">
			 
				<?php 
				echo CHtml::checkBox('captcha_order',
				Yii::app()->functions->getOptionAdmin('captcha_order')==2?true:false
				,array(
				'class'=>"filled-in",
				'value'=>2
				))
				?>    
				<label for="captcha_order"><?php echo Yii::t("default","Enable Order")?></label> 
			</div>


		  </li>
		  <!--END Google Recaptcha Settings-->
		  
		  <li>
			
			<div class="uk-form-row">
			<label class="uk-form-label"><?php echo Yii::t("default","Receipt Width")?></label>
			<?php 
			echo CHtml::textField('admin_printing_receipt_width',
			getOptionA('admin_printing_receipt_width')
			,array(
			'class'=>"numeric_only"
			))
			?>  
			<span><?php echo t("px")?></span>
			</div>
			
			<div class="uk-form-row">
			<label class="uk-form-label"><?php echo Yii::t("default","Font size")?></label>
			<?php 
			echo CHtml::textField('admin_printing_receipt_size',
			getOptionA('admin_printing_receipt_size')
			,array(
			'class'=>"numeric_only"
			))
			?>  
			<span><?php echo t("px")?></span>
			</div>

				
			
			<div class="uk-form-row">
			   
			  <?php 
			  echo CHtml::checkBox('website_enabled_rcpt',
			   Yii::app()->functions->getOptionAdmin('website_enabled_rcpt')==2?true:false
			   ,array(
			   'class'=>"filled-in",
			   'value'=>2
			  ))
			  ?>  
			   <label for="website_enabled_rcpt"><?php echo Yii::t("default","Enabled logo on receipt")?>?</label>
			</div>
			
		<!--	<div class="uk-form-row"> 
			 <label class="uk-form-label"><?php echo Yii::t('default',"Receipt Logo")?></label>
			  <div style="display:inline-table;margin-left:1px;" class="button uk-button" id="rphoto"><?php echo Yii::t('default',"Browse")?></div>	  
			  <DIV  style="display:none;" class="rphoto_chart_status" >
				<div id="percent_bar" class="rphoto_percent_bar"></div>
				<div id="progress_bar" class="rphoto_progress_bar">
				  <div id="status_bar" class="rphoto_status_bar"></div>
				</div>
			  </DIV>		  
			</div>
			
			<?php $website_receipt_logo=Yii::app()->functions->getOptionAdmin('website_receipt_logo');?>
			<?php if (!empty($website_receipt_logo)):?>
			<div class="uk-form-row"> 
			<?php else :?>
			<div class="input_block rc_preview">
			<?php endif;?>
			<label><?php echo Yii::t('default',"Preview")?></label>
			<div class="rc_image_preview">
			 <?php if (!empty($website_receipt_logo)):?>
			 <input type="hidden" name="website_receipt_logo" value="<?php echo $website_receipt_logo;?>">
			 <img class="uk-thumbnail rc_logo" src="<?php echo Yii::app()->request->baseUrl."/upload/".$website_receipt_logo;?>?>" alt="" title="">
			 <p><a href="javascript:rc_rm_preview();"><?php echo Yii::t("default","Remove image")?></a></p>
			 <?php endif;?>
			</div>
			</div>-->

		    <div class="uk-form-row"> 
			  <label class="uk-form-label"><?php echo t("Receipt Logo")?></label>
			  <a href="javascript:;" id="file_upload2" 
			   class="button uk-button" data-progress="file_upload2_progress" data-preview="file_upload2_preview" data-field="website_receipt_logo">
				<?php echo t("Browse")?>
			  </a>
			</div>
			<div class="file_upload2_progress"></div>
			
			<div class="file_upload2_preview">
			 <?php 
			 $website_receipt_logo = getOptionA('website_receipt_logo');
			 if(!empty($website_receipt_logo)){
				echo '<img src="'.FunctionsV3::getImage($website_receipt_logo).'" class="uk-thumbnail" id="logo-small"  />';
				echo CHtml::hiddenField('website_receipt_logo',$website_receipt_logo);
				echo '<br/>';
				echo '<a href="javascript:;" class="sau_remove_file" data-preview="file_upload2_preview" >'.t("Remove image").'</a>';
			 }
			 ?>
			</div>	
				

		  </li>
		  <!--END Printing Options-->
		  
		  <li>
			
			<!--<div class="uk-form-row">
			<label class="uk-form-label"><?php echo Yii::t("default","Disabled Popup")?>?</label>  
			<?php 
			echo CHtml::checkBox('website_disabled_login_popup',
			Yii::app()->functions->getOptionAdmin('website_disabled_login_popup')=="yes"?true:false
			,array(
			'class'=>"filled-in",
			'value'=>"yes"
			))
			?>  
			</div>
			<p class="uk-text-muted uk-text-small"><?php echo t("disabled popup instead use a page");?></p>-->
			
			
			<div class="uk-form-row">
			  
			<?php 
			echo CHtml::checkBox('website_enabled_mobile_verification',
			Yii::app()->functions->getOptionAdmin('website_enabled_mobile_verification')=="yes"?true:false
			,array(
			'class'=>"filled-in website_enabled_mobile_verification",
			'value'=>"yes"
			))
			?>  
			<label for="website_enabled_mobile_verification"><?php echo Yii::t("default","Enabled Mobile Verification")?></label>
			</div>
			
			<div class="uk-form-row">
		  
			<?php 
			echo CHtml::checkBox('theme_enabled_email_verification',
			Yii::app()->functions->getOptionAdmin('theme_enabled_email_verification')==2?true:false
			,array(
			'class'=>"filled-in theme_enabled_email_verification",
			'value'=>2
			))
			?> 
			<label for="theme_enabled_email_verification"><?php echo Yii::t("default","Enabled Email Verification")?></label> 
			</div>
			
			<h3><?php echo t("Registration custom fields")?></h3>
			<div class="uk-form-row">
			<label class="uk-form-label"><?php echo Yii::t("default","Add New Custom Field")?></label>  
			<?php   
			echo CHtml::textField('client_custom_field_name1',
			Yii::app()->functions->getOptionAdmin('client_custom_field_name1')
			,array(
			'class'=>"uk-form-width-large",
			'placeholder'=>t("Field name")
			));
			?>  
			</div>
			
			<div class="uk-form-row">
			<label class="uk-form-label"><?php echo Yii::t("default","Add New Custom Field")?></label>  
			<?php   
			echo CHtml::textField('client_custom_field_name2',
			Yii::app()->functions->getOptionAdmin('client_custom_field_name2'),
			array(
			'class'=>"uk-form-width-large",
			'placeholder'=>t("Field name")
			));
			?>  
			</div>
			
			<h3><?php echo t("Block email address list")?></h3>
			<div class="uk-form-row">
			<?php 
			echo CHtml::textArea('blocked_email_add',getOptionA('blocked_email_add'),array(
			'class'=>"uk-form-width-large"
			))?>
			</div>
			<p class="uk-text-muted"><?php echo t("Multiple email separated by comma")?></p>
			
			<h3><?php echo t("Block mobile number list")?></h3>
			<div class="uk-form-row">
			<?php 
			echo CHtml::textArea('blocked_mobile',getOptionA('blocked_mobile'),array(
			'class'=>"uk-form-width-large"
			))?>
			</div>
			<p class="uk-text-muted"><?php echo t("Multiple mobile separated by comma")?></p>
			

		  </li>
		  <!--END Login & Signup-->
		  
		  <li>
			
			<div class="uk-form-row">
			  
			<?php 
			echo CHtml::checkBox('website_terms_merchant',
			Yii::app()->functions->getOptionAdmin('website_terms_merchant')=="yes"?true:false
			,array(
			'class'=>"filled-in",
			'value'=>"yes"
			))
			?>  
			<label for="website_terms_merchant"><?php echo Yii::t("default","Enabled On Merchant Signup")?>?</label>
			</div>
			
			<div class="uk-form-row url_1">
			<label class="uk-form-label"><?php echo Yii::t("default","URL Link")?></label>  
			<?php 
			echo CHtml::textField('website_terms_merchant_url',
			Yii::app()->functions->getOptionAdmin('website_terms_merchant_url'),array(
			'class'=>"uk-form-width-large"
			));
			?>  
			</div>
			
			<div class="uk-form-row">
			  
			<?php 
			echo CHtml::checkBox('website_terms_customer',
			Yii::app()->functions->getOptionAdmin('website_terms_customer')=="yes"?true:false
			,array(
			'class'=>"filled-in",
			'value'=>"yes"
			))
			?>  
			<label for="website_terms_customer"><?php echo Yii::t("default","Enabled On Customer Signup")?>?</label>
			</div>
			
			<div class="uk-form-row url_2">
			<label class="uk-form-label"><?php echo Yii::t("default","URL Link")?></label>  
			<?php 
			echo CHtml::textField('website_terms_customer_url',
			Yii::app()->functions->getOptionAdmin('website_terms_customer_url'),array(
			'class'=>"uk-form-width-large"
			));
			?>    
			</div>
		  
		 
		  </li>
		  <!--END Terms and Conditions-->
		  
		  <li>
		  
		<div class="uk-form-row">
		  <label class="uk-form-label"><?php echo t("Review Type")?></label>  
		  <?php 
		  echo CHtml::dropDownList('website_review_type',
		  getOptionA('website_review_type'),array(
		     1=>t("Review merchant"),
		     2=>t("Review per order")
		  ),array(
		  ));
		  ?>  
		</div>

		<hr/>
		<h4><?php echo t("Review per order Settings")?></h4>  


		<div class="uk-form-row">
		  <label class="uk-form-label"><?php echo t("Order status")?></label>  
		  <?php 
		  $review_baseon_status = getOptionA('review_baseon_status');
		  if(!empty($review_baseon_status)){
		  	  $review_baseon_status = json_decode($review_baseon_status,true);
		  }
		  unset($status_list[0]);
		  echo CHtml::dropDownList('review_baseon_status',(array)$review_baseon_status,
		  (array)$status_list,array(
		     'class'=>"select2 select2-multiple",
		     'style'=>"width: 100%",
		     "multiple"=>"multiple"
		  ));
		  ?>  
		  <p class="uk-text-muted indent" >
		    <?php echo t("customer can review the order based on this order status")?>
		  </p>
		</div>

		<div class="uk-form-row">
		  <label class="uk-form-label"><?php echo t("Earn review status")?></label>  
		  <?php 
		  $earn_points_review_status = getOptionA('earn_points_review_status');
		  if(!empty($earn_points_review_status)){
		  	  $earn_points_review_status = json_decode($earn_points_review_status,true);
		  }
		  unset($status_list[0]);
		  echo CHtml::dropDownList('earn_points_review_status',(array)$earn_points_review_status,
		  (array)$status_list,array(
		     'class'=>"select2 select2-multiple",
		     'style'=>"width: 100%",
		     "multiple"=>"multiple"
		  ));
		  ?>  
		  <p class="uk-text-muted indent" >
		    <?php echo t("customer will earn points based on this status")?>
		  </p>
		</div>


		<div class="uk-form-row">
		  <label class="uk-form-label"><?php echo t("Publish review")?></label>  
		  <?php 
		  $publish_review_status = getOptionA('publish_review_status');
		  if(!empty($publish_review_status)){
		  	  $publish_review_status = json_decode($publish_review_status,true);
		  }
		  unset($status_list[0]);
		  echo CHtml::dropDownList('publish_review_status',(array)$publish_review_status,
		  (array)$status_list,array(
		     'class'=>"select2 select2-multiple",
		     'style'=>"width: 100%",
		     "multiple"=>"multiple"
		  ));
		  ?>  
		  <p class="uk-text-muted indent" >
		    <?php echo t("publish review based on this order status")?>
		  </p>
		</div>


		<hr/>

		<h4><?php echo t("Review merchant Settings")?></h4>  

		<div class="uk-form-row">
		   
		  <?php 
		  echo CHtml::checkBox('website_reviews_actual_purchase',
		   Yii::app()->functions->getOptionAdmin('website_reviews_actual_purchase')=="yes"?true:false
		   ,array(
		   'class'=>"filled-in",
		   'value'=>"yes"
		  ))
		  ?>  
		  <label for="website_reviews_actual_purchase"><?php echo Yii::t("default","Allow only those who has actual purchases")?></label>
		</div>

		<div class="uk-form-row">
		    
		  <?php 
		  echo CHtml::checkBox('merchant_can_edit_reviews',
		   Yii::app()->functions->getOptionAdmin('merchant_can_edit_reviews')=="yes"?true:false
		   ,array(
		   'class'=>"filled-in",
		   'value'=>"yes"
		  ))
		  ?>
		  <label for="merchant_can_edit_reviews"><?php echo Yii::t("default","Disabled Merchant can edit review or delete")?></label>  
		</div>  


		<div class="uk-form-row">
		  <label class="uk-form-label"><?php echo t("Order status")?></label>  
		  <?php 
		  $review_merchant_can_add_review_status = getOptionA('review_merchant_can_add_review_status');
		  if(!empty($review_merchant_can_add_review_status)){
		  	  $review_merchant_can_add_review_status = json_decode($review_merchant_can_add_review_status,true);
		  }
		  unset($status_list[0]);
		  echo CHtml::dropDownList('review_merchant_can_add_review_status',(array)$review_merchant_can_add_review_status,
		  (array)$status_list,array(
		     'class'=>"select2 select2-multiple",
		     'style'=>"width: 100%",
		     "multiple"=>"multiple"
		  ));
		  ?>  
		  <p class="uk-text-muted indent" >
		    <?php echo t("customer can review the order based on this order status")?>
		  </p>
		</div>

		  
		  </li>
		  <!--END Reviews-->
		  
		  <li>
		  
		<div class="uk-form-row">
		 
		  <?php 
		  echo CHtml::checkBox('website_admin_mutiple_login',
		   Yii::app()->functions->getOptionAdmin('website_admin_mutiple_login')=="yes"?true:false
		   ,array(
		   'class'=>"filled-in",
		   'value'=>"yes"
		  ))
		  ?>  
		  <label for="website_admin_mutiple_login"><?php echo Yii::t("default","Admin Do Not Allow User Multiple Sigin")?>?</label>  
		</div>

		<div class="uk-form-row">
		  <?php 
		  echo CHtml::checkBox('website_merchant_mutiple_login',
		   Yii::app()->functions->getOptionAdmin('website_merchant_mutiple_login')=="yes"?true:false
		   ,array(
		   'class'=>"filled-in",
		   'value'=>"yes"
		  ))
		  ?>  
		  <label for="website_merchant_mutiple_login"><?php echo Yii::t("default","Merchant Do Not Allow User Multiple Sigin")?>?</label>  
		</div>


		  </li>
		  <!--END Website Security-->
		  
		  <li>
		  
		<div class="uk-form-row">
		<label class="uk-form-label"><?php echo Yii::t("default","Time Zone")?></label>
		<?php 
		echo CHtml::dropDownList('website_timezone',
		Yii::app()->functions->getOptionAdmin("website_timezone")
		,Yii::app()->functions->timezoneList())
		?>
		</div>


		<div class="uk-form-row">
		<label class="uk-form-label"><?php echo Yii::t("default","Date Format")?></label>
		<?php 
		echo CHtml::textField('website_date_format',
		Yii::app()->functions->getOptionAdmin("website_date_format")
		,array(
		  'class'=>'',
		  'placeholder'=>"M d,Y",
		  "maxlength"=>20
		));
		echo " ".t("Default")." M d,Y"
		?>
		</div>
		<p class="uk-text-muted uk-text-small"><?php echo t("Note: must be a valid php date format")?>
		<br/><a target="_blank" href="http://php.net/manual/en/function.date.php">http://php.net/manual/en/function.date.php</a>
		</p>


		<div class="uk-form-row">
		<label class="uk-form-label"><?php echo Yii::t("default","Time Format")?></label>
		<?php 
		echo CHtml::textField('website_time_format',
		Yii::app()->functions->getOptionAdmin("website_time_format")
		,array(
		  'class'=>'',
		  'placeholder'=>"G:i:s",
		  "maxlength"=>20
		));
		echo " ".t("Default")." G:i:s"
		?>
		</div>
		<p class="uk-text-muted uk-text-small"><?php echo t("Note: must be a valid php time format")?>
		<br/><a target="_blank" href="http://php.net/manual/en/function.date.php">http://php.net/manual/en/function.date.php</a>
		</p>

		<div class="uk-form-row">
		<label class="uk-form-label"><?php echo Yii::t("default","Date Picker Format")?></label>
		<?php 
		echo CHtml::dropDownList('website_date_picker_format',
		Yii::app()->functions->getOptionAdmin("website_date_picker_format")
		,array(
		'Y-MM-DD'=>"yy-mm-dd - default",
		'MM-DD-Y'=>"mm-dd-yy",
		'DD-MM-Y'=>"dd-mm-yy",
		'Y-MMM-D'=>"yy-M-d",
		'MMM DD, Y'=>"M d, Y",
		));
		?>
		</div>


		<div class="uk-form-row">
		<label class="uk-form-label"><?php echo Yii::t("default","Time Picker Format")?></label>
		<?php 
		echo CHtml::dropDownList('website_time_picker_format',
		Yii::app()->functions->getOptionAdmin("website_time_picker_format")
		,array(
		'24'=>t("24 hour format"),
		 '12'=>t("12 hour format"),
		));
		?>
		</div>


		<div class="uk-form-row">
		  <label class="uk-form-label"><?php echo t("Date Picker")?></label>
		  <?php 
		  echo CHtml::dropDownList('website_use_date_picker',
		  getOptionA('website_use_date_picker'),array(
		    1=>t("Jquery Date picker (default)"),
		    2=>t("List Date picker")
		  ))
		  ?>
		</div>

		<div class="uk-form-row">
		  <label class="uk-form-label"><?php echo t("Time Picker")?></label>
		  <?php 
		  echo CHtml::dropDownList('website_use_time_picker',
		  getOptionA('website_use_time_picker'),array(
		    1=>t("Jquery time picker (default)"),
		    2=>t("Jquery time picker 2"),
		    3=>t("List time picker"),
		  ))
		  ?>
		</div>

		<div class="uk-form-row">
		  <label class="uk-form-label"><?php echo t("Time picker list interval")?></label>
		  <?php 
		  echo CHtml::textField('website_time_picker_interval',getOptionA('website_time_picker_interval'),array(
		    'class'=>"numeric_only",
		    'placeholder'=>t("default is 15mins")
		  ));
		  ?>
		</div>


		  </li>
		  <!--END Website Timezone-->
		  
		  <li>
		  
		<div class="uk-form-row">
		    
		  <?php 
		  echo CHtml::checkBox('disabled_website_ordering',
		   Yii::app()->functions->getOptionAdmin('disabled_website_ordering')=="yes"?true:false
		   ,array(
		   'class'=>"filled-in",
		   'value'=>"yes"
		  ))
		  ?>  
		  <label for="disabled_website_ordering"><?php echo Yii::t("default","Disabled")?></label>
		</div>

		<div class="uk-form-row">
		  
		  <?php 
		  echo CHtml::checkBox('website_hide_foodprice',
		   Yii::app()->functions->getOptionAdmin('website_hide_foodprice')=="yes"?true:false
		   ,array(
		   'class'=>"filled-in",
		   'value'=>"yes"
		  ))
		  ?> 
		  <label for="website_hide_foodprice"><?php echo Yii::t("default","Hide food price")?></label>   
		</div>

		<div class="uk-form-row">
		   
		  <?php 
		  echo CHtml::checkBox('website_disbaled_auto_cart',
		   Yii::app()->functions->getOptionAdmin('website_disbaled_auto_cart')=="yes"?true:false
		   ,array(
		   'class'=>"filled-in",
		   'value'=>"yes"
		  ))
		  ?>  
		   <label for="website_disbaled_auto_cart"><?php echo Yii::t("default","Disabled single food item auto add to cart")?></label>
		</div>

		<div class="uk-form-row">
		        
		  </label>  
		  <?php 
		  echo CHtml::checkBox('website_disabled_cart_validation',
		   Yii::app()->functions->getOptionAdmin('website_disabled_cart_validation')==2?true:false
		   ,array(
		   'class'=>"filled-in",
		   'value'=>2
		  ))
		  ?> 
		  <label for="website_disabled_cart_validation"><?php echo t("Disabled Cart Price Validation")?>  
		</div>

		<div class="uk-form-row">
		   
		  <?php 
		  echo CHtml::checkBox('enabled_merchant_check_closing_time',
		   Yii::app()->functions->getOptionAdmin('enabled_merchant_check_closing_time')==1?true:false
		   ,array(
		   'class'=>"filled-in",
		   'value'=>1
		  ))
		  ?>  
		   <label for="enabled_merchant_check_closing_time"><?php echo t("Enabled Checking of merchant closing time before placing order")?></label>
		</div>

		<div class="uk-form-row">
		  
		  <?php 
		  echo CHtml::checkBox('disabled_order_confirm_page',
		   Yii::app()->functions->getOptionAdmin('disabled_order_confirm_page')==1?true:false
		   ,array(
		   'class'=>"filled-in",
		   'value'=>1
		  ))
		  ?>  
		  <label for="disabled_order_confirm_page"><?php echo t("Disabled order confirm page")?></label>  
		</div>

		<div class="uk-form-row">
		  <?php 
		  echo CHtml::checkBox('enabled_map_selection_delivery',
		   Yii::app()->functions->getOptionAdmin('enabled_map_selection_delivery')==1?true:false
		   ,array(
		   'class'=>"filled-in",
		   'value'=>1
		  ))
		  ?>
		   <label for="enabled_map_selection_delivery"><?php echo t("Enabled Map selection (for delivery transaction)")?></label>
		  	<p class="uk-text-muted indent"><?php echo t("during checkout customer will need to select their address from the map for delivery location accuracy")?></p>  
		</div>

		  </li>
		  <!--END Website Ordering-->
		  
		  <li>
		  
		<div class="uk-form-row">
		  <?php 
		  echo CHtml::checkBox('admin_menu_allowed_merchant',
		   Yii::app()->functions->getOptionAdmin('admin_menu_allowed_merchant')==2?true:false
		   ,array(
		   'class'=>"filled-in",
		   'value'=>2
		  ))
		  ?>  
		  <label for="admin_menu_allowed_merchant"><?php echo Yii::t("default","Allow merchant to change there own menu")?>?</label>
		</div>


		<div class="uk-form-row">
		  <?php 
		  echo CHtml::radioButton('admin_activated_menu',
		  Yii::app()->functions->getOptionAdmin("admin_activated_menu")==""?true:false
		  ,array(
		  	'id'=>'Default_1',
		    'value'=>"",
		    'class'=>"with-gap radio-col-black"
		  ))
		  ?> 
		  <label for="Default_1"><?php echo Yii::t("default","Default Menu")?></label>
		</div>
		<div class="uk-form-row">
		  <?php 
		  echo CHtml::radioButton('admin_activated_menu',
		  Yii::app()->functions->getOptionAdmin("admin_activated_menu")=="1"?true:false
		  ,array(
		  	'id'=>'admin_activated_menu_1',
		    'value'=>"1",
		    'class'=>"with-gap radio-col-black"
		  ))
		  ?>
		  <label for="admin_activated_menu_1"><?php echo Yii::t("default","Activate Menu 1")?></label> 
		</div>

		<div class="uk-form-row">
		  <?php 
		  echo CHtml::radioButton('admin_activated_menu',
		  Yii::app()->functions->getOptionAdmin("admin_activated_menu")=="2"?true:false
		  ,array(
		  	'id'=>'admin_activated_menu_2',
		    'value'=>"2",
		    'class'=>"with-gap radio-col-black"
		  ))
		  ?> 
		  <label for="admin_activated_menu_2"><?php echo Yii::t("default","Activate Menu 2")?></label>
		</div>

		<div class="uk-form-row">
		  
		  <?php 
		  echo CHtml::checkBox('enabled_food_search_menu',
		   getOptionA('enabled_food_search_menu')==1?true:false
		   ,array(
		   'class'=>"filled-in",
		   'value'=>1
		  ))
		  ?>  
		  <label for="enabled_food_search_menu"><?php echo Yii::t("default","Enabled Food name Search")?></label>  
		</div>


		  </li>
		  <!--END Menu Options-->
		  
		  <li>
		  
		<div class="form-group row">
		  <label class="control-label col-md-4"><?php echo Yii::t("default","Nos. of days merchant can change the order status")?></label> 
		  <div class="col-md-8"> 
			  <?php 
				  echo CHtml::textField('merchant_days_can_edit_status',
				  Yii::app()->functions->getOptionAdmin('merchant_days_can_edit_status'),
				  array(
				    'class'=>"numeric_only"    
				  ))
		  	?>   
			</div>
		</div>

		<div class="form-group row">
		  <label class="control-label col-md-4"><?php echo t("Based on the following")?></label> 
		  <div class="col-md-8">  
				 <?php 
				  echo CHtml::dropDownList('merchant_days_can_edit_status_basedon',
				  Yii::app()->functions->getOptionAdmin('merchant_days_can_edit_status_basedon')
				  ,array(
				    1=>t("On order creation date"),
				    2=>t("On Delivery/Pickup Date")
				  ));
				 ?>
			</div>
		</div>

		<p class="uk-text-muted"><?php echo t("leave empty if you want merchant can change the order status anytime")?></p>

		<div class="uk-form-row">
		 
		  <?php 
		  echo CHtml::checkBox('merchant_status_disabled',
		  getOptionA('merchant_status_disabled')==2?true:false
		  ,array(
		    'value'=>2,
		    'class'=>"filled-in"
		  ))
		  ?>
		   <label for="merchant_status_disabled"><?php echo t("Disabled Merchant can add their own status")?>?</label>
		</div>    
		  
		  </li>
		  <!--END Order Status-->
		  
		  <li>
		  
		<div class="uk-form-row">
		 
		  <?php 
		  echo CHtml::checkBox('merchant_disabled_registration',
		   Yii::app()->functions->getOptionAdmin('merchant_disabled_registration')=="yes"?true:false
		   ,array(
		   'class'=>"filled-in",
		   'value'=>"yes"
		  ))
		  ?>
		   <label for="merchant_disabled_registration"><?php echo Yii::t("default","Disabled Registration")?>?</label>  
		  <p class="uk-text-muted"><?php echo Yii::t("default","Check this if you want to disabled merchant registration")?></p>
		</div>

		<div class="uk-form-row">
		   
		  <?php 
		  echo CHtml::checkBox('merchant_reg_abn',
		   Yii::app()->functions->getOptionAdmin('merchant_reg_abn')=="yes"?true:false
		   ,array(
		   'class'=>"filled-in",
		   'value'=>"yes"
		  ))
		  ?>  
		  <label for="merchant_reg_abn"><?php echo Yii::t("default","Enabled ABN")?></label> 
		</div>


		<div class="uk-form-row">
		  <label class="uk-form-label"><?php echo Yii::t("default","Registration Status")?></label>  
		  <?php 
		  echo CHtml::dropDownList('merchant_sigup_status',
		  Yii::app()->functions->getOptionAdmin('merchant_sigup_status')
		  ,clientStatus(),array(
		   'class'=>"uk-form-width-large"
		  ));
		  ?>
		  <p class="uk-text-muted"><?php echo Yii::t("default","The status of the merchant after registration")?></p>
		</div>

		<div class="uk-form-row">
		  <label class="uk-form-label"><?php echo Yii::t("default","Default Country")?></label>  
		  <?php 
		  echo CHtml::dropDownList('merchant_default_country',
		  Yii::app()->functions->getOptionAdmin('merchant_default_country')
		  ,$country_list,array(
		   'class'=>"uk-form-width-large"
		  ));
		  ?>  
		</div>

		<div class="uk-form-row">
		  <label class="uk-form-label"><?php echo Yii::t("default","Specific Country")?></label>  
		  <?php 
		  echo CHtml::dropDownList('merchant_specific_country[]',
		  $merchant_specific_country
		  ,$country_list2,array(
		   'class'=>"select2 select2-multiple",
		    'style'=>"width: 100%",
		   "multiple"=>"multiple"
		  ));
		  ?> 
		  <p class="uk-text-muted"><?php echo t("leave empty to show all country")?></p> 
		</div>

		<div class="uk-form-row">
		    
		  <?php 
		  echo CHtml::checkBox('merchant_email_verification',
		   Yii::app()->functions->getOptionAdmin('merchant_email_verification')=="yes"?true:false
		   ,array(
		   'class'=>"filled-in",
		   'value'=>"yes"
		  ))
		  ?>
		  <label for="merchant_email_verification"><?php echo Yii::t("default","Disabled Verification")?>?</label>
		  <p class="uk-text-muted indent"><?php echo Yii::t("default","Check this if you want to disabled merchant Verification")?></p>
		</div>

		<div class="uk-form-row">
		  <label class="uk-form-label"><?php echo t("Pre-configure food item size")?></label>  
		  <?php 
		  echo CHtml::textArea('pre_configure_size', getOptionA('pre_configure_size'),array(
		    'style'=>"width:50%;"
		  ));
		  ?>
		  <p class="uk-text-muted indent"><?php echo t("this will be added as default food item size to merchant during registration")?>.
		  <br/>
		  <?php echo t("value must be separated by comma eg. small,medium,large")?>
		  </p>
		</div>


		  </li>
		  <!--END Merchant Registration-->
		  
		  <li>
		  
		<div class="uk-form-row">
		  <label class="uk-form-label"><?php echo Yii::t("default","Country")?></label>  
		  <?php 
		  echo CHtml::dropDownList('admin_country_set',
		  Yii::app()->functions->getOptionAdmin('admin_country_set')
		  ,$country_list,array(
		    'class'=>"uk-form-width-large",
		    'data-validation'=>"required"
		  ));
		  ?> 
		</div>

		<div class="uk-form-row">
		<label class="uk-form-label"><?php echo Yii::t('default',"Address")?></label>  
		<?php 
		  echo CHtml::textField('website_address',
		  Yii::app()->functions->getOptionAdmin('website_address'),
		  array(
		    'class'=>"uk-form-width-large"    
		  ))
		  ?> 
		</div>

		<div class="uk-form-row">
		<label class="uk-form-label"><?php echo Yii::t('default',"Contact Phone Number")?></label>  
		<?php 
		  echo CHtml::textField('website_contact_phone',
		  Yii::app()->functions->getOptionAdmin('website_contact_phone'),
		  array(
		    'class'=>"uk-form-width-large"    
		  ))
		  ?> 
		</div>

		<div class="uk-form-row">
		<label class="uk-form-label"><?php echo Yii::t('default',"Contact email")?></label>  
		<?php 
		  echo CHtml::textField('website_contact_email',
		  Yii::app()->functions->getOptionAdmin('website_contact_email'),
		  array(
		    'class'=>"uk-form-width-large" ,
		    //'data-validation'=>"email"
		  ))
		  ?> 
		</div>

		<div class="uk-form-row">
		<label class="uk-form-label"><?php echo Yii::t('default',"Global Sender email")?></label>  
		<?php 
		  echo CHtml::textField('global_admin_sender_email',
		  Yii::app()->functions->getOptionAdmin('global_admin_sender_email'),
		  array(
		    'class'=>"uk-form-width-large" ,
		    //'data-validation'=>"email"
		  ))
		  ?> 
		</div>
		<p class="uk-text-muted">(<?php echo t("This email address will be use when sending email")?>)</p>

		<div class="uk-form-row">
		  <label class="uk-form-label"><?php echo Yii::t("default","Currency Code")?></label>  
		  <?php 
		  echo CHtml::dropDownList('admin_currency_set',
		  Yii::app()->functions->getOptionAdmin('admin_currency_set')
		  ,
		  (array)Yii::app()->functions->currencyList()
		  ,array(
		    'class'=>"uk-form-width-large",
		    'data-validation'=>"required"
		  ));
		  ?> 
		</div>

		<div class="uk-form-row">
		  <label class="uk-form-label"><?php echo Yii::t("default","Currency code position")?></label>  
		  <?php 
		  echo CHtml::dropDownList('admin_currency_position',
		  Yii::app()->functions->getOptionAdmin('admin_currency_position')
		  ,
		  (array)Yii::app()->functions->currencyPosition()
		  ,array(
		    'class'=>"uk-form-width-large",
		    'data-validation'=>"required"
		  ));
		  ?> 
		</div>

		<?php $admin_decimal_place=Yii::app()->functions->getOptionAdmin('admin_decimal_place');?>
		<?php $admin_use_separators=Yii::app()->functions->getOptionAdmin('admin_use_separators');?>
		<div class="uk-form-row">
		  <label class="uk-form-label"><?php echo Yii::t("default","Decimal Places")?></label>
		  <?php echo CHtml::dropDownList('admin_decimal_place',empty($admin_decimal_place)?0:$admin_decimal_place,(array)Yii::app()->functions->decimalPlacesList()
		  ,array(
		  'class'=>'uk-form-width-large',
		  'data-validation'=>"required"
		  ))?>
		</div>

		<div class="uk-form-row">
		  
		  <?php 
		  echo CHtml::checkBox('admin_add_space_between_price',
		  getOptionA('admin_add_space_between_price')==1?true:false
		  ,array(
		    'value'=>1,
		    'class'=>"filled-in"
		  ))
		  ?>
		  <label for="admin_add_space_between_price"><?php echo t("Add space between price and currency")?></label>
		</div>

		<div class="uk-form-row">
		  
		  <?php 
		  echo CHtml::checkBox('admin_use_separators',
		  $admin_use_separators=="yes"?true:false
		  ,array(
		    'value'=>"yes",
		  ))
		  ?>
		  <label for="admin_use_separators"><?php echo Yii::t("default","Use 1000 Separators(,)")?>?</label>
		</div>

		<div class="uk-form-row">
		  <label class="uk-form-label"><?php echo Yii::t("default","Thousand Separators")?></label>
		  <?php 
		  echo CHtml::textField('admin_thousand_separator',
		  Yii::app()->functions->getOptionAdmin('admin_thousand_separator'),array(
		   'class'=>"uk-form-width-small",
		   'maxlength'=>1
		  ));
		  ?>
		</div>
		<p class="uk-text-muted">(<?php echo t("leave empty to use standard comma separators")?>)</p>

		<div class="uk-form-row">
		  <label class="uk-form-label"><?php echo Yii::t("default","Decimal Separators")?></label>
		  <?php 
		  echo CHtml::textField('admin_decimal_separator',
		  Yii::app()->functions->getOptionAdmin('admin_decimal_separator'),array(
		    'class'=>"uk-form-width-small",
		    'maxlength'=>1
		  ));
		  ?>
		</div>
		<p class="uk-text-muted">(<?php echo t("leave empty to use standard decimal separators")?>)</p>


		  </li>
		  <!--END Address & Currency-->
		  
		  
		  <li>
		  
			<div class="uk-form-row"> 
			  <label class="uk-form-label"><?php echo t("Map Icon Marker")?></label>
			  <a href="javascript:;" id="file_upload" 
			   class="button uk-button" data-progress="file_upload_progress" data-preview="file_upload_preview" data-field="photo2">
			    <?php echo t("Browse")?>
			  </a>
			</div>
			<div class="file_upload_progress"></div>
			
			<div class="file_upload_preview">
			 <?php 
			 $map_marker = getOptionA('map_marker');
			 if(!empty($map_marker)){
			 	echo '<img src="'.FunctionsV3::getImage($map_marker).'" class="uk-thumbnail" id="logo-small"  />';
			 	echo CHtml::hiddenField('photo2',$map_marker);
			 	echo '<br/>';
			 	echo '<a href="javascript:;" class="sau_remove_file" data-preview="file_upload_preview" >'.t("Remove image").'</a>';
			 }
			 ?>
			</div>	
				
			
			<div style="height:30px;"></div>
			


		<div class="uk-form-row">
		    
		  <?php 
		  echo CHtml::checkBox('enabled_advance_search',
		   Yii::app()->functions->getOptionAdmin('enabled_advance_search')=="yes"?true:false
		   ,array(
		   'class'=>"filled-in",
		   'value'=>"yes"
		  ))
		  ?>
		  <label for="enabled_advance_search"><?php echo Yii::t("default","Enabled advance search")?>?</label>
		  <p class="uk-text-muted"><?php echo Yii::t("default","Check this if you want to enabled advance search on homepage")?></p>
		</div>

		<div class="uk-form-row">
		   
		  <?php 
		  echo CHtml::checkBox('enabled_search_map',
		   Yii::app()->functions->getOptionAdmin('enabled_search_map')=="yes"?true:false
		   ,array(
		   'class'=>"filled-in",
		   'value'=>"yes"
		  ))
		  ?>
		  <label for="enabled_search_map"><?php echo Yii::t("default","Enabled Maps")?>?</label>
		  <p class="uk-text-muted"><?php echo Yii::t("default","Check this if you want to enabled maps in search result")?></p>
		</div>

		<div class="uk-form-row">
		 
		  <?php 
		  echo CHtml::checkBox('disabled_share_location',
		  Yii::app()->functions->getOptionAdmin('disabled_share_location')=="yes"?true:false
		  ,array(
		    'value'=>"yes",
		    'class'=>"filled-in"
		  ))
		  ?>  
		  <label for="disabled_share_location"><?php echo Yii::t("default","Disabled Share location")?>?</label> 
		</div>

		<div class="uk-form-row">
		  
		  <?php 
		  echo CHtml::checkBox('google_auto_address',
		  Yii::app()->functions->getOptionAdmin('google_auto_address')=="yes"?true:false
		  ,array(
		    'value'=>"yes",
		    'class'=>"filled-in"
		  ))
		  ?>   
		  <label for="google_auto_address"><?php echo Yii::t("default","Disabled Google Auto Address")?>?</label>
		</div>
		<p class="uk-text-muted"><?php echo Yii::t("default","This will disabled the google auto address fill")?></p>


		<div class="uk-form-row">
		  
		  <?php 
		  echo CHtml::checkBox('google_default_country',
		  Yii::app()->functions->getOptionAdmin('google_default_country')=="yes"?true:false
		  ,array(
		    'value'=>"yes",
		    'class'=>"filled-in"
		  ))
		  ?>  
		  <label for="google_default_country"><?php echo Yii::t("default","Set Google Default Country On")?>?</label> 
		</div>

		<div class="uk-form-row">
		  <label class="uk-form-label"><?php echo Yii::t("default","Search within radius")?></label>  
		  <?php 
		  echo CHtml::textField('home_search_radius',
		  Yii::app()->functions->getOptionAdmin('home_search_radius'),
		  array(    
		    "class"=>"numeric_only",
		    "placeholder"=>Yii::t("default","Default is 10")
		  ))
		  ?> 
		  
		  <?php 
		  echo CHtml::dropDownList('home_search_unit_type',
		  Yii::app()->functions->getOptionAdmin("home_search_unit_type"),Yii::app()->functions->distanceOption());
		  ?>    
		</div>


		<div class="uk-form-row">
		  
		  <?php 
		  echo CHtml::checkBox('search_result_bydistance',
		  Yii::app()->functions->getOptionAdmin('search_result_bydistance')==2?true:false
		  ,array(
		    'value'=>2,
		    'class'=>"filled-in"
		  ))
		  ?> 
		  <label for="search_result_bydistance"><?php echo Yii::t("default","Sort result by distance")?></label>  
		</div>


		<div class="uk-form-row">
		  <label class="uk-form-label"><?php echo Yii::t("default","Home Title Text")?></label>  
		  <?php 
		  echo CHtml::textField('home_search_text',
		  Yii::app()->functions->getOptionAdmin('home_search_text'),
		  array(
		    'class'=>"uk-form-width-large",
		    'placeholder'=>t("Find restaurants near you")
		  ))
		  ?> 
		</div>

		<div class="uk-form-row">
		  <label class="uk-form-label"><?php echo Yii::t("default","Home SubTitle Text")?></label>  
		  <?php 
		  echo CHtml::textField('home_search_subtext',
		  Yii::app()->functions->getOptionAdmin('home_search_subtext'),
		  array(
		    'class'=>"uk-form-width-large",
		    'placeholder'=>t("Order Delivery Food Online From Local Restaurants")
		  ))
		  ?> 
		</div>

		<div class="uk-form-row">
		  
		  <?php 
		  echo CHtml::radioButton('home_search_mode',
		  Yii::app()->functions->getOptionAdmin('home_search_mode')=="address"?true:false
		  ,array(
		  	'id'=>'home_search_mode_address',
		    'value'=>"address",
		    'class'=>"with-gap radio-col-black"
		  ))
		  ?> 
		  <label for="home_search_mode_address"><?php echo Yii::t("default","Search As Address")?></label>
		  <p class="uk-text-muted"><?php echo Yii::t("default","User will search restaurant using address (default)")?></p>
		</div>

		<div class="uk-form-row">
		  
		  <?php 
		  echo CHtml::radioButton('home_search_mode',
		  Yii::app()->functions->getOptionAdmin('home_search_mode')=="postcode"?true:false
		  ,array(
		  	'id'=>'home_search_mode_postcode',
		    'value'=>"postcode",
		    'class'=>"with-gap radio-col-black"
		  ));      
		  ?> 
		  <label for="home_search_mode_postcode"><?php echo Yii::t("default","Search by location")?></label>
		  <p class="uk-text-muted"><?php echo Yii::t("default","User will search restaurant using location")?></p>
		</div>

		<div class="uk-form-row">
		  <label class="uk-form-label"><?php echo Yii::t("default","Location search type")?></label>
		  <?php 
		  echo CHtml::dropDownList('admin_zipcode_searchtype',getOptionA('admin_zipcode_searchtype'),
		  (array)FunctionsK::zipcodeSearchType(),array(
		    'class'=>"chosen uk-form-width-large"   
		  ))
		  ?>
		</div>  


		<div class="uk-form-row">
		  <label class="uk-form-label"><?php echo t("Location Country")?></label>
		  <?php 
		  echo CHtml::dropDownList('location_default_country',getOptionA('location_default_country'),
		  (array)FunctionsV3::countryList(),array(
		    'class'=>"uk-form-width-large"   
		  ))
		  ?>
		</div>  


		  </li>
		  <!--END Home Search Area-->
		  
		  <li>
		  
		  <div class="row col-md-4">
			<?php
				echo CHtml::checkBox('cancel_order_enabled',
			  getOptionA('cancel_order_enabled')==1?true:false
			  ,array(
			    'value'=>1,
			    'class'=>"filled-in"
			  ));
			?>
			<label for="cancel_order_enabled"><?php echo t("Enabled Cancel Order")?></label>
			 <?php echo t("Cancelation of order will only be applied on the following condition")?>
		  </div>
		  
		  
		 
		  
		    <div class="row m-t-10">
			<label class="uk-form-label col-md-4"><?php echo t("after how many days of purchase")?></label>  
			<div class="col-md-8">
			<?php 
			echo CHtml::textField('cancel_order_days_applied',
			getOptionA('cancel_order_days_applied'),
			array(
			'class'=>"uk-form-medium numeric_only",
			'placeholder'=>t("eg. 1 day")
			))
			?> 
			</div>
			</div>
			
			<div class="row m-t-10">
			<label class="uk-form-label col-md-4"><?php echo t("after how many hours")?></label>  
			<div class="col-md-8"> 
			<?php 
			echo CHtml::dropDownList('cancel_order_hours',
			getOptionA('cancel_order_hours')
			,FunctionsV3::generateHours(),array(
			  
			));
			?> 
			<?php 
			echo CHtml::dropDownList('cancel_order_minutes',
			getOptionA('cancel_order_minutes')
			,FunctionsV3::generateMinutes(),array(
			  
			));
			?> 
			</div>
			</div>
		  
			<?php 
			unset($status_list[0]);	
			if(!empty($cancel_order_status)){
				$cancel_order_status = json_decode($cancel_order_status,true);
			} else $cancel_order_status=array();
			?>
			
			<div class="row m-t-10">
			    <label class="uk-form-label col-md-4"><?php echo t("With the following order status")?></label>
			    <div class="col-md-8">
				  <?php 
				  echo CHtml::dropDownList('cancel_order_status_accepted',
				  $cancel_order_status
				  ,(array)$status_list,array(
				   'class'=>"select2 select2-multiple",
			      'style'=>"width: 100%",
			       "multiple"=>"multiple"
				  ));
				  ?>
				</div>
			</div>
			
			
			
		   <div class="row m-t-10">
			<label class="uk-form-label col-md-4"><?php echo t("Request Cancel Order approved status")?></label>
			<div class="col-md-8">  
			 <?php 
			  echo CHtml::dropDownList('website_review_approved_status',
			  getOptionA('website_review_approved_status')
			  ,(array)$status_list,array(
			   'class'=>"uk-form-width-large",       
			  ));
			  ?>
			  <p class="indent uk-text-muted"><?php echo t("The order status that will set when the request order cancel is approved")?></p>
			</div>
		  </div>
		  
		   <!--<div class="uk-form-row">
			<label class="uk-form-label"><?php echo t("Request Cancel Order decline status")?></label>  
			 <?php 
			  echo CHtml::dropDownList('website_review_decline_status',
			  getOptionA('website_review_decline_status')
			  ,(array)$status_list,array(
			   'class'=>"uk-form-width-large",       
			  ));
			  ?>
			  <p class="indent uk-text-muted">
			  <?php echo t("The order status that will set when the request order cancel is approved")?>
			  </p>
		  </div>  -->
			
		  </li>
		  <!--END Cancel Order-->
		  
		  
		  <li>  <!--Book table-->
		  
		  
		<div class="uk-form-row">
		    
		  <?php 
		  echo CHtml::checkBox('merchant_tbl_book_disabled',
		   Yii::app()->functions->getOptionAdmin('merchant_tbl_book_disabled')==2?true:false
		   ,array(
		   'class'=>"filled-in",
		   'value'=>2
		  ))
		  ?>
		  <label for="merchant_tbl_book_disabled"><?php echo Yii::t("default","Disabled Table Booking")?></label>  
		</div>


		<!--<div class="uk-form-row">
		  <label class="uk-form-label"><?php echo t("Earn Booking status")?></label>  
		  <?php 
		  $book_table_earn_status = getOptionA('book_table_earn_status');
		  if(!empty($book_table_earn_status)){
		  	  $book_table_earn_status = json_decode($book_table_earn_status,true);
		  }
		  unset($status_list[0]);
		  echo CHtml::dropDownList('book_table_earn_status',(array)$book_table_earn_status,
		  (array)bookingStatus(),array(
		     'class'=>"uk-form-width-large chosen",
		     "multiple"=>"multiple"
		  ));
		  ?>  
		  <p class="uk-text-muted indent" >
		    <?php echo t("customer will earn points based on this status ")?>
		  </p>
		</div>-->
		    
		  </li>
		  
		  <li><!-- OTHERS-->
			 
			<div class="uk-form-row">
			  
			<?php 
			echo CHtml::checkBox('customer_ask_address',
			Yii::app()->functions->getOptionAdmin('customer_ask_address')==2?true:false
			,array(
			'class'=>"filled-in",
			'value'=>2
			))
			?>  
			<label for="customer_ask_address"><?php echo Yii::t("default","Disabled popup asking customer address")?></label>
			</div>
				

		<div class="uk-form-row">
		    
		  <?php 
		  echo CHtml::checkBox('cod_change_required',
		   Yii::app()->functions->getOptionAdmin('cod_change_required')==2?true:false
		   ,array(
		   'class'=>"filled-in",
		   'value'=>2
		  ))
		  ?>  
		  <label for="cod_change_required"><?php echo t("Cash on delivery change Required")?></label>
		</div>
			
		<div class="uk-form-row">
		  <?php 
		  echo CHtml::checkBox('website_disabled_guest_checkout',
		   Yii::app()->functions->getOptionAdmin('website_disabled_guest_checkout')=="yes"?true:false
		   ,array(
		   'class'=>"filled-in",
		   'value'=>"yes"
		  ))
		  ?>  
		  <label for="website_disabled_guest_checkout"><?php echo Yii::t("default","Disabled Guest Checkout")?></label>
		</div>

		<div class="uk-form-row">
		    
		  <?php 
		  echo CHtml::checkBox('disabled_cart_sticky',
		   Yii::app()->functions->getOptionAdmin('disabled_cart_sticky')==2?true:false
		   ,array(
		   'class'=>"filled-in",
		   'value'=>2
		  ))
		  ?> 
		  <label for="disabled_cart_sticky"><?php echo Yii::t("default","Disabled Sticky Cart")?></label>
		</div>


		<div class="uk-form-row">
		  
		  <?php 
		  echo CHtml::checkBox('website_enabled_map_address',
		   Yii::app()->functions->getOptionAdmin('website_enabled_map_address')==2?true:false
		   ,array(
		   'class'=>"filled-in",
		   'value'=>2
		  ))
		  ?>  
		   <label for="website_enabled_map_address"><?php echo Yii::t("default","Enabled Map Address")?></label> 
		</div>
		<p class="uk-text-muted">
		<?php echo t("This options enabled the customer to select his/her address from the map during checkout")?></p>


		<div class="uk-form-row">
		    
		  <?php 
		  echo CHtml::checkBox('disabled_cc_management',
		   Yii::app()->functions->getOptionAdmin('disabled_cc_management')=="yes"?true:false
		   ,array(
		   'class'=>"filled-in",
		   'value'=>"yes"
		  ))
		  ?>  
		  <label for="disabled_cc_management"><?php echo Yii::t("default","Disabled Credit Card Payment Management")?></label>
		</div>

		<div class="uk-form-row">
		  <?php 
		  echo CHtml::checkBox('disabled_featured_merchant',
		   Yii::app()->functions->getOptionAdmin('disabled_featured_merchant')=="yes"?true:false
		   ,array(
		   'class'=>"filled-in",
		   'value'=>"yes"
		  ))
		  ?>  
		   <label for="disabled_featured_merchant"><?php echo Yii::t("default","Disabled Featured Restaurants")?></label>
		</div>

		<div class="uk-form-row">
		  <?php 
		  echo CHtml::checkBox('disabled_subscription',
		   Yii::app()->functions->getOptionAdmin('disabled_subscription')=="yes"?true:false
		   ,array(
		   'class'=>"filled-in",
		   'value'=>"yes"
		  ))
		  ?>  
		  <label for="disabled_subscription"><?php echo Yii::t("default","Disabled Subscription")?></label>
		</div>
		</li>
		<!--END others-->
		</ul>
		<!--END TAB-->
		<hr>
		<div style="padding:0px 10px;">
			<input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-success">
		</div>
	</div>
	</div>
</div>
</form>