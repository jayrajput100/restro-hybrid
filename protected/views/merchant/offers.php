<div class="row button-group" >
  <div class="col-lg-12 col-xlg-6 m-b-10">
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/offers/Do/Add" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo Yii::t("default","Add New")?></a>
    <a href="<?php echo Yii::app()->request->baseUrl; ?>/merchant/offers" class="btn btn-info waves-effect waves-light"><span class="btn-label"><i class="fa fa-list"></i></span> <?php echo Yii::t("default","List")?></a>
  </div>
</div>
<form id="frm_table_list" method="POST">
  <input type="hidden" name="action" id="action" value="merchantOffers">
  <input type="hidden" name="tbl" id="tbl" value="offers">
  <input type="hidden" name="clear_tbl"  id="clear_tbl" value="clear_tbl">
  <input type="hidden" name="whereid"  id="whereid" value="offers_id">
  <input type="hidden" name="slug" id="slug" value="offers">
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <div class="table-responsive">
            <table id="table_list" class="table nowrap stylish-table display display table table-hover table-striped table-bordered" cellspacing="0" width="100%">  
             <thead>
              <tr>			
               <th><?php echo Yii::t('default',"Offer Type")?></th>				 
               <th><?php echo Yii::t('default',"Offer Amount")?></th>        
               <th><?php echo Yii::t('default',"Orders Over")?></th>			 
               <th><?php echo Yii::t('default',"Valid From")?></th>
               <th><?php echo Yii::t('default',"Valid To")?></th>
               <th><?php echo Yii::t('default',"Date Created")?></th>
               <th><?php echo Yii::t('default',"Status")?></th>
               <th><?php echo Yii::t('default',"Action")?></th>
             </tr>
           </thead>
           <tbody>   
           </tbody>
         </table>
       </div>
     </div>
   </div>
 </div>
</div>
<div class="clear"></div>
</form>