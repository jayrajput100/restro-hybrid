
<div class="row button-group" >
	<div class="col-lg-12 col-xlg-6 m-b-10">
		<!--<a href="<?php echo Yii::app()->createUrl('admin/managelocation')?>" class="btn btn-info waves-effect waves-light">
			<span class="btn-label"><i class="fa fa-list mobile_inputs_pos"></i></span> <?php echo Yii::t("default","List")?>
		</a>-->

    <a href="<?php echo Yii::app()->createUrl('admin/managelocation')?>" class="btn btn-info waves-effect waves-light">
			<span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?>
		</a>
	</div>
</div>
<div class="row">
  <div class="col-lg-12 col-xlg-12">
    <div class="card">
    	<div class="card-header">
    		<div class="d-flex flex-wrap">
          <div><h4 class="card-title"> <?php echo $data['country_name'];?></h4></div>
          <div class="ml-auto">
             <ul class="list-inline">
               <li><a href="javascript:;" class="collapse-state-list"><i class="fa fa-compress" aria-hidden="true"></i></a></li>
             </ul>
          </div>
        </div>
    	</div>
        <?php echo CHtml::hiddenField('country_id',$data['country_id']); ?>
      <div class="card-body">
        <div class="row">
        	<div class="col-12">
	        	<ul class="list-group">
	        		<li class="list-group-item list-group-item-primary">  
	        			<a href="javascript:;" class="button-border add_state" data-id="<?php echo $data['country_id']?>"><?php echo t("ADD STATE / REGION")?>
						</a>
				    </li>
				    <div class="location-list"></div>
	        	</ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
