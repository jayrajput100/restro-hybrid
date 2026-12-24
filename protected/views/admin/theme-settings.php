<form class="uk-form uk-form-horizontal admin-settings-page forms" id="forms">
  <?php 
echo CHtml::hiddenField('action','themeSettings');
FunctionsV3::addCsrfToken(false);
?>
  <div class="col-md-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo t("Website Compression")?></h4>
      </div>
      <div class="card-body">
        <div class="form-group">
          
          <?php 
 echo CHtml::checkBox('theme_compression',getOptionA('theme_compression')==2?true:false,array(
   'class'=>"filled-in",
   'value'=>2
 ));
  ?><label for="theme_compression"><?php echo t("Enabled")?></label>
        <p class="text-muted"><?php echo t("this options will compress all your js and css and html for website fast loading")?></p>
        </div>
        
      </div>
    </div>
  </div>
  <div class="col-md-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo t("Home page")?></h4>
      </div>
      <div class="card-body">
        <div class="form-group">
          
          <?php 
 echo CHtml::checkBox('theme_hide_logo',getOptionA('theme_hide_logo')==2?true:false,array(
   'class'=>"filled-in",
   'value'=>2
 ));
  ?><label for="theme_hide_logo"><?php echo t("Hide website logo")?>?</label>
        </div>
        <div class="form-group">
          
          <?php 
 echo CHtml::checkBox('theme_hide_how_works',getOptionA('theme_hide_how_works')==2?true:false,array(
   'class'=>"filled-in",
   'value'=>2
 ));
  ?><label for="theme_hide_how_works"><?php echo t("Hide how it works section")?>?</label>
        </div>
        <div class="form-group">
          
          <?php 
 echo CHtml::checkBox('disabled_featured_merchant',getOptionA('disabled_featured_merchant')=="yes"?true:false,array(
   'class'=>"filled-in",
   'value'=>"yes"
 ));
  ?><label for="disabled_featured_merchant"><?php echo t("Hide featured restaurant section")?>?</label>
        </div>
        <div class="form-group">
          
          <?php 
 echo CHtml::checkBox('theme_hide_cuisine',getOptionA('theme_hide_cuisine')==2?true:false,array(
   'class'=>"filled-in",
   'value'=>2
 ));
  ?><label for="theme_hide_cuisine"><?php echo t("Hide browse by cuisine section")?>?</label>
        </div>
        <div class="form-group">
          
          <?php 
 echo CHtml::checkBox('disabled_subscription',getOptionA('disabled_subscription')=="yes"?true:false,array(
   'class'=>"filled-in",
   'value'=>"yes"
 ));
  ?><label for="disabled_subscription"><?php echo t("Hide subscription section")?>?</label>
        </div>
        <div class="form-group">
          
          <?php 
 echo CHtml::checkBox('social_flag',getOptionA('social_flag')==1?true:false,array(
   'class'=>"filled-in",
   'value'=>1
 ));
  ?><label for="social_flag"><?php echo t("Hide connect with us section")?>?</label>
        </div>
        <div class="form-group">
          
          <?php 
 echo CHtml::checkBox('show_language',getOptionA('show_language')==1?true:false,array(
   'class'=>"filled-in",
   'value'=>1
 ));
  ?><label for="show_language"><?php echo t("Hide language bar")?>?</label>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo t("Custom footer")?></label>
          <?php 
 echo CHtml::textArea('theme_custom_footer',getOptionA('theme_custom_footer'),array(
   'class'=>"form-control"
 ))
  ?>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo t("Featured Restaurant Sort")?></label>
          <?php 
  echo CHtml::dropDownList('featured_merchant_sort',
  getOptionA('featured_merchant_sort'),array(
    ''=>t("Select options"),
    1=>t("Random"),
    2=>t("Sort by name"),
    3=>t("Sort by ratings")
  ),array(
    'class'=>"form-control"
  ))
  ?>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo t("Browse Page Sort by")?></label>
          <?php 
  echo CHtml::dropDownList('browse_page_sort',
  getOptionA('browse_page_sort'),array(
    ''=>t("Select options"),
    1=>t("Random"),
    2=>t("Sort by name"),
    3=>t("Sort by ratings")
  ),array(
    'class'=>"form-control"
  ))
  ?>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo t("Advance search options")?></h4>
      </div>
      <div class="card-body">
        <div class="form-group">
          
          <?php 
echo CHtml::checkBox('theme_search_merchant_address',getOptionA('theme_search_merchant_address')==2?true:false,array(
   'class'=>"filled-in",
   'value'=>2
 ));
  ?><label for="theme_search_merchant_address"><?php echo t("Disabled search by address")?></label>
        </div>
        <div class="form-group">
          
          <?php 
echo CHtml::checkBox('theme_search_merchant_name',getOptionA('theme_search_merchant_name')==2?true:false,array(
   'class'=>"filled-in",
   'value'=>2
 ));
  ?><label for="theme_search_merchant_name"><?php echo t("Disabled search by restaurant name")?></label>
        </div>
        <div class="form-group">
          
          <?php 
echo CHtml::checkBox('theme_search_street_name',getOptionA('theme_search_street_name')==2?true:false,array(
   'class'=>"filled-in",
   'value'=>2
 ));
  ?><label for="theme_search_street_name"><?php echo t("Disabled search by street name")?></label>
        </div>
        <div class="form-group">
          
          <?php 
echo CHtml::checkBox('theme_search_cuisine',getOptionA('theme_search_cuisine')==2?true:false,array(
   'class'=>"filled-in",
   'value'=>2
 ));
  ?><label for="theme_search_cuisine"><?php echo t("Disabled search by cuisine")?></label>
        </div>
        <div class="form-group">
          
          <?php 
echo CHtml::checkBox('theme_search_foodname',getOptionA('theme_search_foodname')==2?true:false,array(
   'class'=>"filled-in",
   'value'=>2
 ));
  ?><label for="theme_search_foodname"><?php echo t("Disabled search by food name")?></label>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo t("Menu")?></h4>
      </div>
      <div class="card-body">
        <div class="form-group">
          <label class="control-label"><?php echo t("Top menu")?></label>
          <?php 
$menus = array(
  'browse'=>t("Browse Restaurant"),
  'resto_signup'=>t("Restaurant Signup"),
  'contact'=>t("Contact"),
  'signup'=>t("Login & Signup"),
  'driver_signup'=>t("Driver Signup")
);
$act_menu=FunctionsV3::getTopMenuActivated();
if(!FunctionsV3::hasModuleAddon('driver')){
	unset($menus['driver_signup']);
}
echo CHtml::dropDownList('theme_top_menu[]',(array)FunctionsV3::getTopMenuActivated(),$menus
,array(
  'class'=>"select2 select2-multiple",
  "multiple"=>"multiple",
  'style'=>"width: 100%"
));
?>
          
         
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo t("Footer menu")?></h4>
      </div>
      <div class="card-body">
        <div class="form-group">
          
          <?php 
echo CHtml::checkBox('theme_hide_footer_section1',getOptionA('theme_hide_footer_section1')==2?true:false,array(
   'class'=>"filled-in",
   'value'=>2
 ));
  ?><label for="theme_hide_footer_section1"><?php echo t("Hide Menu section")?></label>
        </div>
        <div class="form-group">
          
          <?php 
echo CHtml::checkBox('theme_hide_footer_section2',getOptionA('theme_hide_footer_section2')==2?true:false,array(
   'class'=>"filled-in",
   'value'=>2
 ));
  ?><label for="theme_hide_footer_section2"><?php echo t("Hide Others section")?></label>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo t("Mobile App")?></h4>
      </div>
      <div class="card-body">
        <div class="form-group">
          
          <?php 
 echo CHtml::checkBox('theme_show_app',getOptionA('theme_show_app')==2?true:false,array(
   'class'=>"filled-in",
   'value'=>2
 ));
  ?><label for="theme_show_app"><?php echo t("Enabled mobile app section")?>?</label>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo t("Google Play Link")?></label>
          <?php 
 echo CHtml::textField('theme_app_android',getOptionA('theme_app_android'),array(
   'class'=>"form-control"
 ))
  ?>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo t("App Store Link")?></label>
          <?php 
 echo CHtml::textField('theme_app_ios',getOptionA('theme_app_ios'),array(
   'class'=>"form-control"
 ))
  ?>
        </div>
        
        <!--<div class="form-group">
  <label class="control-label"><?php echo t("Windows Phone Link")?></label>  
  <?php 
 echo CHtml::textField('theme_app_windows',getOptionA('theme_app_windows'),array(
   'class'=>"form-control"
 ))
  ?> 
</div>--> 
        
      </div>
    </div>
  </div>
  <div class="col-md-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo t("Search Results")?></h4>
      </div>
      <div class="card-body">
        <div class="form-group">
          
          <?php 
 echo CHtml::checkBox('theme_filter_colapse',getOptionA('theme_filter_colapse')==2?true:false,array(
   'class'=>"filled-in",
   'value'=>2
 ));
  ?><label for="theme_filter_colapse"><?php echo t("Do not collapse all filters")?>?</label>
        </div>
        <div class="form-group">
          
          <?php 
 echo CHtml::checkBox('enabled_search_map',getOptionA('enabled_search_map')=="yes"?true:false,array(
   'class'=>"filled-in",
   'value'=>"yes"
 ));
  ?><label for="enabled_search_map"><?php echo t("Enabled Maps")?>?</label>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo t("List Style")?>?</label>
          <?php 
  echo CHtml::dropDownList('theme_list_style',getOptionA('theme_list_style'),array(
     'gridview'=>t("Grid View"),
     'listview'=>t("List View"),
  ),array(
    'class'=>"form-control"
  ));
  ?>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo t("Food Menu")?></h4>
      </div>
      <div class="card-body">
        <div class="form-group">
          
          <?php 
 echo CHtml::checkBox('theme_menu_colapse',getOptionA('theme_menu_colapse')==2?true:false,array(
   'class'=>"filled-in",
   'value'=>2
 ));
  ?><label for="theme_menu_colapse"><?php echo t("Do not collapse menu")?>?</label>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo t("Restaurant menu")?></h4>
      </div>
      <div class="card-body">
        <div class="form-group">
          
          <?php 
 echo CHtml::checkBox('theme_hours_tab',getOptionA('theme_hours_tab')==2?true:false,array(
   'class'=>"filled-in",
   'value'=>2
 ));
  ?><label for="theme_hours_tab"><?php echo t("Disabled opening hours tab")?></label>
        </div>
        <div class="form-group">
          
          <?php 
 echo CHtml::checkBox('theme_reviews_tab',getOptionA('theme_reviews_tab')==2?true:false,array(
   'class'=>"filled-in",
   'value'=>2
 ));
  ?><label for="theme_reviews_tab"><?php echo t("Disabled reviews tab")?></label>
        </div>
        <div class="form-group">
          
          <?php 
 echo CHtml::checkBox('merchant_tbl_book_disabled',getOptionA('merchant_tbl_book_disabled')==2?true:false,array(
   'class'=>"filled-in",
   'value'=>2
 ));
  ?><label for="merchant_tbl_book_disabled"><?php echo t("Disabled table booking tab")?></label>
        </div>
        <div class="form-group">
          
          <?php 
 echo CHtml::checkBox('theme_map_tab',getOptionA('theme_map_tab')==2?true:false,array(
   'class'=>"filled-in",
   'value'=>2
 ));
  ?><label for="theme_map_tab"><?php echo t("Disabled map tab")?></label>
        </div>
        <div class="form-group">
          
          <?php 
 echo CHtml::checkBox('theme_photos_tab',getOptionA('theme_photos_tab')==2?true:false,array(
   'class'=>"filled-in",
   'value'=>2
 ));
  ?><label for="theme_photos_tab"><?php echo t("Disabled photos tab")?></label>
        </div>
        <div class="form-group">
          
          <?php 
 echo CHtml::checkBox('theme_info_tab',getOptionA('theme_info_tab')==2?true:false,array(
   'class'=>"filled-in",
   'value'=>2
 ));
  ?><label for="theme_info_tab"><?php echo t("Disabled information tab")?></label>
        </div>
        <div class="form-group">
          
          <?php 
 echo CHtml::checkBox('theme_promo_tab',getOptionA('theme_promo_tab')==2?true:false,array(
   'class'=>"filled-in",
   'value'=>2
 ));
  ?><label for="theme_promo_tab"><?php echo t("Disabled promo tab")?></label>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo t("Cookie law")?></h4>
      </div>
      <div class="card-body">
        <div class="form-group">
          
          <?php 
 echo CHtml::checkBox('cookie_law_enabled',getOptionA('cookie_law_enabled')==2?true:false,array(
   'class'=>"filled-in",
   'value'=>2
 ));
  ?><label for="cookie_law_enabled"><?php echo t("Enabled Cookie law")?></label>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo t("Accept cookies button text")?></label>
          <?php 
 echo CHtml::textField('cookie_accept_text',getOptionA('cookie_accept_text'),array(
   'class'=>"form-control"
 ))
  ?>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo t("What are cookies button text")?></label>
          <?php 
 echo CHtml::textField('cookie_info_text',getOptionA('cookie_info_text'),array(
   'class'=>"form-control"
 ))
  ?>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo t("Cookie Privacy message")?></label>
          <?php 
 echo CHtml::textArea('cookie_msg_text',getOptionA('cookie_msg_text'),array(
   'class'=>"form-control"
 ))
  ?>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo t("What are cookies link")?></label>
          <?php 
 echo CHtml::textField('cookie_info_link',getOptionA('cookie_info_link'),array(
   'class'=>"form-control"
 ))
  ?>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo t("Age Restriction")?></h4>
      </div>
      <div class="card-body">
        <div class="form-group">
          
          <?php 
  echo CHtml::checkBox('age_restriction',
  getOptionA('age_restriction')==1?true:false,array(
    'value'=>1
  ))
  ?><label for="age_restriction"><?php echo t("Enabled")?></label>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo t("Content")?></label>
          <?php 
  echo CHtml::textArea('age_restriction_content',
  getOptionA('age_restriction_content'),array(
    'class'=>"form-control"
  ));
  ?>
        </div>
        <div class="form-group">
          <label class="control-label"><?php echo t("Exit Link")?></label>
          <?php 
  echo CHtml::telField('age_restriction_exit_link',
  getOptionA('age_restriction_exit_link'),array(
    'class'=>"form-control"
  ));
  ?>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo t("Language bar position")?></h4>
      </div>
      <div class="card-body">
        <div class="form-group">
          <label class="control-label"><?php echo t("Position")?></label>
          <?php 
  echo CHtml::dropDownList('theme_lang_pos',
  getOptionA('theme_lang_pos')
  ,array(
    'bottom'=>t("bottom"),
    'top'=>t("top"),
  ),array(
    'class'=>"form-control"
  ))
  ?>
        </div>
      </div>
    </div>
  </div>
  <div style="display:none;">
  <div class="col-md-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo t("Time Picker")?></h4>
      </div>
      <div class="card-body">
        <div class="form-group">
          
          <?php 
 echo CHtml::checkBox('theme_time_pick',getOptionA('theme_time_pick')==2?true:false,array(
   'class'=>"filled-in",
   'value'=>2
 ));
  ?><label for="theme_time_pick"><?php echo t("Enabled Time Picker UI")?></label>
        </div>
      </div>
    </div>
  </div>
  </div>
  <div class="form-actions">
    <div class="row">
      <div class="col-md-offset-3 col-md-12">
        <input type="submit" value="<?php echo Yii::t("default","Save")?>" class="btn btn-success">
      </div>
    </div>
  </div>
</form>
