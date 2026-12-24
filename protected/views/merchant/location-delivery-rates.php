<form method="POST" id="frm_table_list">
<input type="hidden" name="action" id="location_action" value="action_Load_Table_Rates">
<input type="hidden" name="tbl" id="tbl" value="location_rate">
<div class="row">
  <div class="col-lg-12">
    <div class="card card-outline-primary">
      <div class="card-header">
        <h4 class="m-b-0 text-white"><?php echo t("Delivery Rates Table")?> (<?php echo t("drag the list to sort")?>) </h4>
      </div>
      <div class="card-body"> <a href="javascript:;" class="btn btn-info waves-effect waves-light btn btn-info waves-effect waves-light-success add-new-rates"> <span class="btn-label"><i class="fa fa-plus"></i></span> <?php echo t("Add new")?> </a>
        
        <p class="text-muted">  </p>
        <div class="table-responsive">
          <table id="table_list" class="table nowrap stylish-table display display table table-hover table-striped table-bordered" cellspacing="0" width="100%">
              <thead>
              <tr>
                <th><?php echo t("Country"); ?></th>
                <th><?php echo t("State/Region"); ?></th>
                <th><?php echo t("City"); ?></th>
                <th><?php echo t("Distric/Area/neighborhood"); ?></th>
                <th><?php echo t("Postal Code/Zip Code"); ?></th>
                <th><?php echo t("Fee"); ?></th>
                <th><?php echo t("Action"); ?></th>
              </tr>
            </thead>
            <tbody class="location_table_rates">
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
</form>
