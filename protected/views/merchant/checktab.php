<link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/icheck/skins/all.css" rel="stylesheet">
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <div class="row">
          <div class="col-md-4">
            <div class="card">
              <div class="card-body">
                <h4 class="card-title">Medium model <small>Click on image</small></h4>
                <!-- sample modal content -->
                <div id="myModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h4 class="modal-title" id="myModalLabel">Check Box</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                      </div>
                      <div class="modal-body">
                        <form>
                          <div class="form-group">
                            <div class="input-group">
                              <ul class="icolors">
                                <li></li>
                                <li class="red "></li>
                                <li class="green active"></li>
                                <li class="blue"></li>
                                <li class="orange"></li>
                                <li class="yellow"></li>
                                <li class="purple"></li>
                              </ul>
                            </div>
                          </div>
                          <div class="form-group">
                            <label>Checkbox &amp; Radio List</label>
                            <div class="input-group">
                              <ul class="icheck-list">
                                <li>
                                  <input type="checkbox" class="check" data-checkbox="icheckbox_line-red" data-label="Checkbox 1"> 
                                </li>
                                <li>
                                  <input type="checkbox" class="check" checked data-checkbox="icheckbox_line-red" data-label="Checkbox 2"> 
                                </li>
                                <li>
                                  <input type="checkbox" class="check" disabled data-checkbox="icheckbox_line-red" data-label="Disabled"> 
                                </li>
                                <li>
                                  <input type="checkbox" class="check" checked disabled data-checkbox="icheckbox_line-red" data-label="Disabled &amp; checked"> 
                                </li>
                              </ul>
                              <ul class="icheck-list">
                                <li>
                                  <input type="radio" class="check" name="line-radio" data-radio="icheckbox_line-red" data-label="Radio button 1"> 
                                </li>
                                <li>
                                  <input type="radio" class="check" name="line-radio" checked data-radio="icheckbox_line-red" data-label="Radio button 2"> 
                                </li>
                                <li>
                                  <input type="radio" class="check" disabled data-radio="icheckbox_line-red" data-label="Disabled"> 
                                </li>
                                <li>
                                  <input type="radio" class="check" checked disabled data-radio="icheckbox_line-red" data-label="Disabled &amp; checked"> 
                                </li>
                              </ul>
                            </div>
                          </div>
                        </form>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-info waves-effect" data-dismiss="modal">Close</button>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- /.modal -->
                <img src="../assets/images/alert/model.png" alt="default" data-toggle="modal" data-target="#myModal" class="model_img img-responsive" />
              </div>
            </div>
          </div>
          <!-- column -->
          <div class="col-md-6">
            <div class="skin skin-line m-t-30">
              <form>
                <div class="form-group">
                  <label>Colors</label>
                  <div class="input-group">
                    <ul class="icolors">
                      <li></li>
                      <li class="red active"></li>
                      <li class="green"></li>
                      <li class="blue"></li>
                      <li class="orange"></li>
                      <li class="yellow"></li>
                      <li class="purple"></li>
                    </ul>
                  </div>
                </div>
                <div class="form-group">
                  <label>Checkbox &amp; Radio List</label>
                  <div class="input-group">
                    <ul class="icheck-list">
                      <li>
                        <input type="checkbox" class="check" data-checkbox="icheckbox_line-red" data-label="Checkbox 1"> 
                      </li>
                      <li>
                        <input type="checkbox" class="check" checked data-checkbox="icheckbox_line-red" data-label="Checkbox 2"> 
                      </li>
                      <li>
                        <input type="checkbox" class="check" disabled data-checkbox="icheckbox_line-red" data-label="Disabled"> 
                      </li>
                      <li>
                        <input type="checkbox" class="check" checked disabled data-checkbox="icheckbox_line-red" data-label="Disabled &amp; checked"> 
                      </li>
                    </ul>
                    <ul class="icheck-list">
                      <li>
                        <input type="radio" class="check" name="line-radio" data-radio="iradio_line-red" data-label="Radio button 1"> 
                      </li>
                      <li>
                        <input type="radio" class="check" name="line-radio" checked data-radio="iradio_line-red" data-label="Radio button 2"> 
                      </li>
                      <li>
                        <input type="radio" class="check" disabled data-radio="iradio_line-red" data-label="Disabled"> 
                      </li>
                      <li>
                        <input type="radio" class="check" checked disabled data-radio="iradio_line-red" data-label="Disabled &amp; checked"> 
                      </li>
                    </ul>
                  </div>
                </div>
              </form>
            </div>
          </div>
          <!-- column -->
        </div>
      </div>
    </div>
  </div>
</div>

<script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/icheck/icheck.min.js"></script>
<script src="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/icheck/icheck.init.js"></script>
