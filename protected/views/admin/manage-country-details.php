
   <link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/nestable/nestable.css" rel="stylesheet" type="text/css" />
<?php /*if (is_array($data) && count($data)>=1):?>
<ul class="state-ul">
  <?php $y=1;?>
  <?php foreach ($data as $val):?>

  <li class="state-li" data-state_id="<?php echo $val['state_id']?>">
  
  <div class="state-list button-border">
     <div class="state">
       <div> 
         <span style="padding-right:8px;">       
         <b><?php echo $y;?>. <?php echo $val['name']?> <?php //echo t("State")?></b>
         </span>
         
         <a href="javascript:;"        
         data-stateid="<?php echo $val['state_id']?>" 
         data-countryid="<?php echo $val['country_id']?>"
         class="edit_state"
         >
           <i class="fa fa-edit"></i>
         </a>
         
         <a href="javascript:;" class="add_city add_city1" data-id="<?php echo $val['state_id']?>" >
          <span class="btn-label"><i class="fa fa-plus"></i></span>
         </a>
         
         <a href="javascript:;" class="collapse-state">
          <i class="fa fa-compress" aria-hidden="true"></i>
         </a>
         
       </div>  
       
       <div class="state-list state-list-li">
          <?php if ( $data_city=FunctionsV3::locationCityList($val['state_id'])): $x=1;?>
          <?php foreach ($data_city as $city_val): //dump($city_val)?>
            <a href="javascript:;" class="button-pad edit_city"
            data-id="<?php echo $city_val['city_id']?>"
            data-stateid="<?php echo $val['state_id']?>"
            >
             <?php echo $x?>. <?php echo $city_val['name']?>
            </a>
            <?php $x++;?>
            
            <div class="district-list button-border">
  	           <p style="margin:0;">
  	              <?php echo t("District/Area")?>
  	              <span class="text-muted text-small">(<?php echo t("drag the list to sort")?>)</span>
  	           </p>	           	          
  	           <?php if ($data_area=FunctionsV3::locationAreaList($city_val['city_id'])):?>
  	           
  	           <ul class="area-list">
  	           <?php foreach ($data_area as $area_val):?>
  	           <li data-area_id="<?php echo $area_val['area_id']?>">
  		           <a href="javascript:;" class="button-pad edit_area"
  	               data-cityid="<?php echo $city_val['city_id']?>"
  	               data-areaid="<?php echo $area_val['area_id']?>"
  		           >
  		              <?php echo $area_val['name']?>
  		           </a>
  	           </li>	                      	           	           
  	           <?php endforeach;?>	          
  	           </ul>
  	           <?php endif;?>	  
  	                    
  	           <a href="javascript:;" class="button-pad add_area" 
                   data-cityid="<?php echo $city_val['city_id']?>"                 
                 >
  	            <span class="btn-label"><i class="fa fa-plus"></i></span> 
  	            <?php echo t("ADD NEW DISTRICT / AREA")?>
  	          </a>	          
           </div>
            
          <?php endforeach;?>
          <?php endif;?>
          
           <div class="actions">
            <a href="javascript:;" class="button-pad add_city" data-id="<?php echo $val['state_id']?>">
              <span class="btn-label"><i class="fa fa-plus"></i></span> 
              <?php echo t("ADD NEW CITY")?>
            </a>
          </div>        
          
       </div><!-- state-list-->   
       
     </div> <!--state-->
  </div> <!--state-list-->
  </li>
  <?php $y++;?>
  <?php endforeach;?>
</ul> 
<?php endif;*/ ?>




<?php if (is_array($data) && count($data)>=1):?>
  <ul class="state-ul dd-list">
    <?php $y=1;?>
    <?php foreach ($data as $val):?>
      <li class="state-li dd-item dd3-item" data-state_id="<?php echo $val['state_id']?>">
        <div class="dd-handle dd3-handle state-list button-border"></div>
        <div class="dd3-content state">  
          <span style="padding-right:8px;">       
            <b><?php echo $y;?>. <?php echo $val['name']?></b>
          </span>

          <a href="javascript:;" data-stateid="<?php echo $val['state_id']?>" data-countryid="<?php echo $val['country_id']?>" class="edit_state"><i class="fa fa-edit"></i> </a>

          <a href="javascript:;" class="add_city add_city1" data-id="<?php echo $val['state_id']?>" >
            <i class="fa fa-plus"></i>
          </a>
         
          <a href="javascript:;" class="collapse-state">
            <i class="fa fa-compress" aria-hidden="true"></i>
          </a>

       </div>
       <ul class="state-list state-list-li dd-list" style="border:1px solid #e5e5e5;border-top:none;margin-top:-5px;padding-top:5px;">
          <?php if ( $data_city=FunctionsV3::locationCityList($val['state_id'])): $x=1;?>
          <?php foreach ($data_city as $city_val): //dump($city_val)?>
          <li class="state-list dd-item dd3-item col-md-11" style="">
          <div class="dd-handle dd3-handle state-list state-list-li button-border" style="background:#1976d2"></div>
          <div class="dd3-content state-list">  
           <span >
              <a href="javascript:;" class="button-pad edit_city" data-id="<?php echo $city_val['city_id']?>"
                 data-stateid="<?php echo $val['state_id']?>">
                    <?php echo $x; ?>. <?php echo $city_val['name']?>
              </a>
            </span>
            <?php $x++;?>

            </div>
           
            <div class="district-list dd-list " style="border:1px solid #e5e5e5;border-top:none;margin-top:-5px;">
  	           <div style="padding:5px;">
               <p style="margin:0;">
  	              <?php echo t("District/Area")?>
  	              <span class="text-muted text-small">(<?php echo t("drag the list to sort")?>)</span>
  	           </p>	           	          
  	           <?php if ($data_area=FunctionsV3::locationAreaList($city_val['city_id'])):?>
  	           
  	           <ul class="area-list dd-list" >
  	           <?php foreach ($data_area as $area_val):?>
               
  	           <li class="area-list-li dd-item dd3-item"  data-area_id="<?php echo $area_val['area_id']?>">
  		           <a href="javascript:;" class="button-pad edit_area"
  	               data-cityid="<?php echo $city_val['city_id']?>"
  	               data-areaid="<?php echo $area_val['area_id']?>"
  		           >
  		              <?php echo " - ".$area_val['name']?>
  		           </a>
  	           </li>	                      	           	           
  	           <?php endforeach;?>	          
  	           </ul>
  	           <?php endif;?>	  
  	                    
  	           <a href="javascript:;" class="button-pad add_area" 
                   data-cityid="<?php echo $city_val['city_id']?>"                 
                 >
  	            <i class="fa fa-plus"></i> 
  	            <?php echo t("ADD NEW DISTRICT / AREA")?>
  	          </a>
              </div>	          
           </div>
           </li>
            
          <?php endforeach;?>
          <?php endif;?>
          
           <div class="actions">
            <a href="javascript:;" class="button-pad add_city" data-id="<?php echo $val['state_id']?>">
              <i class="fa fa-plus"></i> 
              <?php echo t("ADD NEW CITY")?>
            </a>
          </div>        
          
       </ul><!-- state-list--> 
      </li>
    <?php $y++;?>
    <?php endforeach;?>
  </ul>
<?php endif;?>


