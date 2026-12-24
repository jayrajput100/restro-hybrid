<?php
  $merchant_id=Yii::app()->functions->getMerchantId();
  echo CHtml::hiddenField('merchant_id',$merchant_id);
  echo CHtml::hiddenField('is_client_login',Yii::app()->functions->isClientLogin());
?>

<div class="modal-dialog modal-lg">
  <div class="modal-content">
    <div class="modal-header">
      <div class="text-left">
        <h4 class="modal-title ribbon ribbon-default" id="myLargeModalLabel"><?php echo Yii::t("default","Delivery Order : Today")?></h4>
       
      </div>
      <div class="text-right">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <div class="input-group">
          <input type="text" id="searchInputOrder" placeholder="Delivery order . . ." title="Type in a name" class="form-control form-control-line m-t-0">
          <div class="input-group-append">
            <span class="input-group-text" id="basic-addon2"><i class="ti-search"></i></span>
          </div>
        </div>
      </div>
    </div>
    <div class="modal-body">
      <form class="frm-suspenditems" id="frm-suspenditems" method="POST" onsubmit="return false;">
        <input type="hidden" name="tbl"       id="tbl"       value="suspendorder">
        <input type="hidden" name="clear_tbl" id="clear_tbl" value="clear_tbl">
        <input type="hidden" name="whereid"   id="whereid"   value="order_id">
        <div class="row">
            <div class="Delivery_Order col-lg-4 col-md-4" id="#458">
                <div class="card card-default">
                  <div class="p-0 card-body collapse show">
                    <div id="myCarousel" class="carousel slide" data-ride="carousel">
                      <div class="carousel-inner">
                        <div class="carousel-item flex-column active">
                          <div class="card m-b-0">
                            <div class="card-header m-b-5" role="tab" id="headingTwo2">
                              <a class="collapsed link" data-toggle="collapse" data-parent="#accordion1" href="#Order1" aria-expanded="false" aria-controls="collapseTwo2">  
                                <div class="ribbon ribbon-bookmark  ribbon-primary"><i class="fa fa-check-circle"></i> #458</div>
                                <div class="card-actions">
                                  <a class="" data-action="collapse"><i class="ti-minus"></i></a>
                                  <a class="btn-minimize" data-action="expand"><i class="mdi mdi-arrow-expand"></i></a>
                                  <a class="btn-close" data-action="close"><i class="ti-close"></i></a>
                                </div>
                              </a>
                            </div>
                            <div id="Order1" class="collapse show" role="tabpanel" aria-labelledby="headingTwo2">
                              <nav class="sidebar-nav active">
                                <ul id="sidebarnav" class="in">
                                  <li><a >1. Pasta</a></li>
                                  <li><a >2. Pizza</a></li>
                                  <li><a >3. Chiken</a></li>
                                </ul>
                              </nav>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div> 
            </div>
            <div class="Delivery_Order col-lg-4 col-md-4" id="#459">
                <div class="card card-default">
                  <div class="p-0 card-body collapse show">
                    <div id="myCarousel" class="carousel slide" data-ride="carousel">
                      <div class="carousel-inner">
                        <div class="carousel-item flex-column active">
                          <div class="card m-b-0">
                            <div class="card-header m-b-5" role="tab" id="headingTwo2">
                              <a class="collapsed link" data-toggle="collapse" data-parent="#accordion1" href="#Order2" aria-expanded="false" aria-controls="collapseTwo2">  
                                <div class="ribbon ribbon-bookmark  ribbon-primary  "><i class="fa fa-check-circle"></i> #459</div>
                                <div class="card-actions">
                                  <a class="" data-action="collapse"><i class="ti-minus"></i></a>
                                  <a class="btn-minimize" data-action="expand"><i class="mdi mdi-arrow-expand"></i></a>
                                  <a class="btn-close" data-action="close"><i class="ti-close"></i></a>
                                </div>
                              </a>
                            </div>
                            <div id="Order2" class="collapse show" role="tabpanel" aria-labelledby="headingTwo2">
                              <nav class="sidebar-nav active">
                                <ul id="sidebarnav" class="in">
                                  <li><a href="widget-apps.html">1. Pasta</a></li>
                                  <li><a href="widget-apps.html">2. Pizza</a></li>
                                  <li><a href="widget-apps.html">3. Chiken</a></li>
                                </ul>
                              </nav>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
            </div>
            <div class="Delivery_Order col-lg-4 col-md-4" id="#460">
                <div class="card card-default">
                  <div class="p-0 card-body collapse show">
                    <div id="myCarousel" class="carousel slide" data-ride="carousel">
                      <div class="carousel-inner">
                        <div class="carousel-item flex-column active">
                          <div class="card m-b-0">
                            <div class="card-header m-b-5" role="tab" id="headingTwo2">
                              <a class="collapsed link" data-toggle="collapse" data-parent="#accordion1" href="#Order3" aria-expanded="false" aria-controls="collapseTwo2">  
                                <div class="ribbon ribbon-bookmark  ribbon-warning "><i class="mdi mdi-alert-circle"></i> #460</div>
                                <div class="card-actions">
                                  <a class="" data-action="collapse"><i class="ti-minus"></i></a>
                                  <a class="btn-minimize" data-action="expand"><i class="mdi mdi-arrow-expand"></i></a>
                                  <a class="btn-close" data-action="close"><i class="ti-close"></i></a>
                                </div>
                              </a>
                            </div>
                            <div id="Order3" class="collapse show" role="tabpanel" aria-labelledby="headingTwo2">
                              <nav class="sidebar-nav active">
                                <ul id="sidebarnav" class="in">
                                  <li><a href="widget-apps.html">1. Pasta</a></li>
                                  <li><a href="widget-apps.html">2. Pizza</a></li>
                                  <li><a href="widget-apps.html">3. Chiken</a></li>
                                </ul>
                              </nav>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
            </div>
            <div class="Delivery_Order col-lg-4 col-md-4" id="#461">
                <div class="card card-default">
                  <div class="p-0 card-body collapse show">
                    <div id="myCarousel" class="carousel slide" data-ride="carousel">
                      <div class="carousel-inner">
                        <div class="carousel-item flex-column active">
                          <div class="card m-b-0">
                            <div class="card-header m-b-5" role="tab" id="headingTwo2">
                              <a class="collapsed link" data-toggle="collapse" data-parent="#accordion1" href="#461" aria-expanded="false" aria-controls="collapseTwo2">  
                                <div class="ribbon ribbon-bookmark  ribbon-warning"><i class="mdi mdi-alert-circle"></i> #461</div>
                                <div class="card-actions">
                                  <a class="" data-action="collapse"><i class="ti-minus"></i></a>
                                  <a class="btn-minimize" data-action="expand"><i class="mdi mdi-arrow-expand"></i></a>
                                  <a class="btn-close" data-action="close"><i class="ti-close"></i></a>
                                </div>
                              </a>
                            </div>
                            <div id="461" class="collapse show" role="tabpanel" aria-labelledby="headingTwo2">
                              <nav class="sidebar-nav active">
                                <ul id="sidebarnav" class="in">
                                  <li><a >1. Pasta</a></li>
                                  <li><a >2. Pizza</a></li>
                                  <li><a >3. Chiken</a></li>
                                </ul>
                              </nav>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div> 
            </div>
            <div class="Delivery_Order col-lg-4 col-md-4" id="#462">
                <div class="card card-default">
                  <div class="p-0 card-body collapse show">
                    <div id="myCarousel" class="carousel slide" data-ride="carousel">
                      <div class="carousel-inner">
                        <div class="carousel-item flex-column active">
                          <div class="card m-b-0">
                            <div class="card-header m-b-5" role="tab" id="headingTwo2">
                              <a class="collapsed link" data-toggle="collapse" data-parent="#accordion1" href="#462" aria-expanded="false" aria-controls="collapseTwo2">  
                                <div class="ribbon ribbon-bookmark  ribbon-primary  "><i class="fa fa-check-circle"></i> #462</div>
                                <div class="card-actions">
                                  <a class="" data-action="collapse"><i class="ti-minus"></i></a>
                                  <a class="btn-minimize" data-action="expand"><i class="mdi mdi-arrow-expand"></i></a>
                                  <a class="btn-close" data-action="close"><i class="ti-close"></i></a>
                                </div>
                              </a>
                            </div>
                            <div id="462" class="collapse show" role="tabpanel" aria-labelledby="headingTwo2">
                              <nav class="sidebar-nav active">
                                <ul id="sidebarnav" class="in">
                                  <li><a href="widget-apps.html">1. Pasta</a></li>
                                  <li><a href="widget-apps.html">2. Pizza</a></li>
                                  <li><a href="widget-apps.html">3. Chiken</a></li>
                                </ul>
                              </nav>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
            </div>
            <div class="Delivery_Order col-lg-4 col-md-4" id="#463">
                <div class="card card-default">
                  <div class="p-0 card-body collapse show">
                    <div id="myCarousel" class="carousel slide" data-ride="carousel">
                      <div class="carousel-inner">
                        <div class="carousel-item flex-column active">
                          <div class="card m-b-0">
                            <div class="card-header m-b-5" role="tab" id="headingTwo2">
                              <a class="collapsed link" data-toggle="collapse" data-parent="#accordion1" href="#463" aria-expanded="false" aria-controls="collapseTwo2">  
                                <div class="ribbon ribbon-bookmark  ribbon-warning "><i class="mdi mdi-alert-circle"></i> #463</div>
                                <div class="card-actions">
                                  <a class="" data-action="collapse"><i class="ti-minus"></i></a>
                                  <a class="btn-minimize" data-action="expand"><i class="mdi mdi-arrow-expand"></i></a>
                                  <a class="btn-close" data-action="close"><i class="ti-close"></i></a>
                                </div>
                              </a>
                            </div>
                            <div id="463" class="collapse show" role="tabpanel" aria-labelledby="headingTwo2">
                              <nav class="sidebar-nav active">
                                <ul id="sidebarnav" class="in">
                                  <li><a href="widget-apps.html">1. Pasta</a></li>
                                  <li><a href="widget-apps.html">2. Pizza</a></li>
                                  <li><a href="widget-apps.html">3. Chiken</a></li>
                                </ul>
                              </nav>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
            </div>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-danger waves-effect text-left" data-dismiss="modal">Close</button>
    </div>
  </div>
</div>
<script type="text/javascript">
  $("#searchInputOrder").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $(".Delivery_Order").filter(function() {
      $(this).toggle($(this).attr('id').toLowerCase().indexOf(value) > -1)
    });
  });
</script>