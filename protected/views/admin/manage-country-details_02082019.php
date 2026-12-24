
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
<?php endif; */ ?>


<?php if (is_array($data) && count($data)>=1):?>
  <!--<div class="col-lg-12">
  <div id="accordion2" class="accordion" role="tablist" aria-multiselectable="true">
    <div class="card">
      <div class="card-header" role="tab" id="headingOne">
        <h5 class="mb-0">
          <a data-toggle="collapse" data-parent="#accordion2" href="#collapse1" aria-expanded="true" aria-controls="collapseOne">
          Collapsible Group Item #1
          </a>
        </h5>
      </div>
      <div id="collapse1" class="collapse show" role="tabpanel" aria-labelledby="headingOne">
        <div class="card-body">
          Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid single-origin coffee nulla assumenda shoreditch et.
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header" role="tab" id="headingTwo">
        <h5 class="mb-0">
          <a class="collapsed" data-toggle="collapse" data-parent="#accordion2" href="#collapse2" aria-expanded="false" aria-controls="collapseTwo">
          Collapsible Group Item #2
          </a>
        </h5>
      </div>
      <div id="collapse2" class="collapse" role="tabpanel" aria-labelledby="headingTwo">
        <div class="card-body">
          Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid single-origin coffee nulla assumenda shoreditch et.
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header" role="tab" id="headingThree">
        <h5 class="mb-0">
          <a class="collapsed" data-toggle="collapse" data-parent="#accordion2" href="#collapse3" aria-expanded="false" aria-controls="collapseThree">
          Collapsible Group Item #3
          </a>
        </h5>
      </div>
      <div id="collapse3" class="collapse" role="tabpanel" aria-labelledby="headingThree">
        <div class="card-body">
          Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid single-origin coffee nulla assumenda shoreditch et.
        </div>
      </div>
    </div>
  </div>
</div>-->
<!--<div class="list-group"> 
  <a href="javascript:void(0)" class="list-group-item active">Cras justo odio</a> 
  <a href="javascript:void(0)" class="list-group-item">Dapibus ac facilisis in</a> 
  <a href="javascript:void(0)" class="list-group-item">Morbi leo risus</a> 
  <a href="javascript:void(0)" class="list-group-item">Porta ac consectetur ac</a> 
  <a href="javascript:void(0)" class="list-group-item">Vestibulum at eros</a> 
</div>-->
  <ul class="state-ul dd-list">
    <?php $y=1;?>
    <?php foreach ($data as $val):?>
      <li class="state-li dd-item dd3-item" data-state_id="<?php echo $val['state_id']?>">
        <div class="dd-handle dd3-handle state-list button-border"></div>
        <div class="dd3-content state">  
          <span style="padding-right:8px;">       
            <b><?php echo $y;?>. <?php echo $val['name']?> <?php //echo t("State")?></b>
          </span>

          <a href="javascript:;" data-stateid="<?php echo $val['state_id']?>" data-countryid="<?php echo $val['country_id']?>" class="edit_state"><i class="fa fa-edit"></i> </a>

          <a href="javascript:;" class="add_city add_city1" data-id="<?php echo $val['state_id']?>" >
            <i class="fa fa-plus"></i>
          </a>
         
          <a href="javascript:;" class="collapse-state">
            <i class="fa fa-compress" aria-hidden="true"></i>
          </a>
       </div>
      </li>
    <?php $y++;?>
    <?php endforeach;?>
  </ul>
<?php endif;?>


