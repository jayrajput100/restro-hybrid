<?php
$merchant_id = Yii::app()->functions->getMerchantID();
$get_Category_List = Yii::app()->functions->get_Category_List($merchant_id);
?>
<div class="container-fluid">
  <!-- ============================================================== -->
  <!-- Start Page Content -->
  <!-- ============================================================== -->
  <style>
  .col-md-12.item-manage .col-md-3, .col-md-12.item-manage .col-md-6 {
    padding-left: 0px;
    padding-right: 0px;
  }
  .card.item-category .card-body {
    padding: 0px;
  }
  .card.item-category .card-body.heading {
    padding: 1.25rem;
  }
  .item-category-box {
    position: relative;
  }
  .item-category-box .add-ct-btn {
    position: absolute;
    right: 4px;
    top: -140px;
  }
  .item-category .item-category-widget > a {
    padding: 15px 10px;
  }
  .item-category .item-category-widget .category {
    padding: 15px 10px;
  }
  .item-category .item-category-widget > a .user-img {
    margin-bottom: 0px !important;
  }
  .item-category .item-status {
    float: left;
    margin-right: 10px;
  }
  .item-category-box ul li .drop-title {
    font-weight: 500;
    padding: 11px 20px 15px;
    border-bottom: 1px solid rgba(120, 130, 140, 0.13);
  }
  .item-category-box ul li .nav-link {
    border-top: 1px solid rgba(120, 130, 140, 0.13);
    padding-top: 15px;
  }
  .item-category-box .item-category-widget {
    position: relative;
  }
  .item-category-box .item-category-widget .category {
    border-bottom: 1px solid rgba(120, 130, 140, 0.13);
    display: block;
    text-decoration: none;
    padding: 9px 15px;
  }
  .item-category-box .item-category-widget .category:hover {
    background: #f2f4f8;
  }
  .item-category-box .item-category-widget .category:last-child {
    border-bottom: 0px;
  }
  .item-category-box .item-category-widget .category div {
    white-space: normal;
  }
  .item-category-box .item-category-widget .category .user-img {
    width: 45px;
    position: relative;
    display: inline-block;
    margin: 0 10px 15px 0;
  }
  .item-category-box .item-category-widget .category .user-img img {
    width: 100%;
  }
  .item-category-box .item-category-widget .category .user-img .profile-status {
    border: 2px solid #ffffff;
    border-radius: 50%;
    display: inline-block;
    height: 10px;
    left: 33px;
    position: absolute;
    top: -1px;
    width: 10px;
  }
  .item-category-box .item-category-widget .category .user-img .online {
    background: #26dad2;
  }
  .item-category-box .item-category-widget .category .user-img .busy {
    background: #ef5350;
  }
  .item-category-box .item-category-widget .category .user-img .away {
    background: #ffb22b;
  }
  .item-category-box .item-category-widget .category .user-img .offline {
    background: #ffb22b;
  }
  .item-category-box .item-category-widget .category .category-contnet {
    display: inline-block;
    width: 60%;
    vertical-align: middle;
  }
  .item-category-box .item-category-widget .category .category-contnet h5 {
    margin: 5px 0px 0;
  }
  .item-category-box .item-category-widget .category .category-contnet .category-desc, .item-category-box .item-category-widget a .category-contnet .time {
    font-size: 12px;
    display: block;
    margin: 1px 0;
    -o-text-overflow: ellipsis;
    text-overflow: ellipsis;
    overflow: hidden;
    color: #67757c;
    white-space: nowrap;
  }
  .card.item .card-body {
    padding: 0px;
  }
  .card.item .card-body.heading {
    padding: 1.25rem;
  }
  .item-box {
    position: relative;
  }
  .item-box .add-ct-btn {
    position: absolute;
    right: 4px;
    top: -140px;
  }
  .item .item-widget > a {
    padding: 15px 10px;
  }
  .item .item-widget > a .user-img {
    margin-bottom: 0px !important;
  }
  .item .item-status {
    float: left;
    margin-right: 10px;
  }
  .item-box ul li .drop-title {
    font-weight: 500;
    padding: 11px 20px 15px;
    border-bottom: 1px solid rgba(120, 130, 140, 0.13);
  }
  .item-box ul li .nav-link {
    border-top: 1px solid rgba(120, 130, 140, 0.13);
    padding-top: 15px;
  }
  .item-box .item-widget {
    position: relative;
  }
  .item-box .item-widget .item-name {
    border-bottom: 1px solid rgba(120, 130, 140, 0.13);
    display: block;
    text-decoration: none;
    padding: 9px 15px;
  }
  .item-box .item-widget .item-name:hover {
    background: #f2f4f8;
  }
  .item-box .item-widget .item-name:last-child {
    border-bottom: 0px;
  }
  .item-box .item-widget .item-name div {
    white-space: normal;
  }
  .item-box .item-widget .item-name .user-img {
    width: 45px;
    position: relative;
    display: inline-block;
    margin: 0 10px 15px 0;
  }
  .item-box .item-widget .item-name .user-img img {
    width: 100%;
  }
  .item-box .item-widget .item-name .user-img .profile-status {
    border: 2px solid #ffffff;
    border-radius: 50%;
    display: inline-block;
    height: 10px;
    left: 33px;
    position: absolute;
    top: -1px;
    width: 10px;
  }
  .item-box .item-widget .item-name .user-img .online {
    background: #26dad2;
  }
  .item-box .item-widget .item-name .user-img .busy {
    background: #ef5350;
  }
  .item-box .item-widget .item-name .user-img .away {
    background: #ffb22b;
  }
  .item-box .item-widget .item-name .user-img .offline {
    background: #ffb22b;
  }
  .item-box .item-widget .item-name .item-contnet {
    display: inline-block;
    width: 73%;
    vertical-align: middle;
  }
  .item-box .item-widget .item-name .item-contnet h5 {
    margin: 5px 0px 0;
  }
  .item-box .item-widget .item-name .item-contnet .item-desc, .item-box .item-widget a .item-contnet .time {
    font-size: 12px;
    display: block;
    margin: 1px 0;
    -o-text-overflow: ellipsis;
    text-overflow: ellipsis;
    overflow: hidden;
    color: #67757c;
    white-space: nowrap;
  }
  .item-action {
    float: right;
    margin-top: -5px;
  }
  .item-action button {
    padding: 3px 10px;
  }
</style>
<div class="row">
  <div class="col-md-12 item-manage">
    <div class="card">
      <div class="">
        <div class="row">
          <div class="col-md-3">
            <div class="card item-category">
              <div class="card-body bg-inverse heading" style="background: url(../assets/images/background/user-info.jpg) / cover;">
                <h4 class="text-white card-title">CATEGORY</h4>
                <input type="text" class="form-control">
              </div>
              <form role="form" id="category_form_main">
                <div class="card-body">
                  <div class="item-category-box">
                    <h2 class="add-ct-btn">
                      <button type="button" class="btn btn-circle btn-lg btn-success waves-effect waves-dark" onclick="return Fun_Get_Add();" >+</button>

                    </h2>
                    <div class="item-category-widget">
                      <!-- Message -->
                      <?php 

                      foreach ($get_Category_List as $key => $value) { ?>
                        <div class="category">
                          <div class="item-status">
                            <input type="checkbox" id="check_status" name="check_status" checked="" class="js-switch" data-color="#f62d51" data-size="small" data-switchery="true" style="display: none;">
                           
                        </div>
                        <div class="cat_click category-contnet" id="cat_id" value="<?php echo $value['cat_id'] ?>">
                          <h5><?php echo $value['category_name'] ?></h5>
                        </div>
                        <div class="item-action">
                          <div class="btn-group">
                            <button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="ti-settings"></i> </button>
                            <div class="dropdown-menu">
                              <a class="dropdown-item" onclick="return Fun_Get_Update(<?php echo $value[cat_id] ?>);">Edit</a>
                              <a class="dropdown-item" onclick="return Fun_Get_Delete(<?php echo $value[cat_id] ?>);">Delete</a>
                            </div>
                          </div>
                        </div>
                      </div>
                    <?php } ?>
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card item" >
            <div class="card-body bg-primary heading" style="background: url(../assets/images/background/user-info.jpg) / cover;">
              <h4 class="text-white card-title">ITEM</h4>
              <input type="text" class="form-control">
            </div>
            <div class="card-body">
              <div class="item-box">
                <h2 class="add-ct-btn">
                  <button type="button" class="btn btn-circle btn-lg btn-success waves-effect waves-dark">+</button>
                </h2>
                <div class="item-widget">
                  <!-- Message -->
                  <div class="item-name">
                    <div class="item-status">
                      <input type="checkbox" checked="" class="js-switch" data-color="#f62d51" data-size="small" data-switchery="true" style="display: none;">

                    </div>
                    <div class="item-contnet">
                      <h5>Swiggy Exclusive Combos</h5>
                    </div>
                    <div class="item-action">
                      <div class="btn-group">
                        <button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="ti-settings"></i> </button>
                        <div class="dropdown-menu"> <a class="dropdown-item">Edit</a> <a class="dropdown-item">Delete</a> </div>
                      </div>
                    </div>
                  </div>
                  <!-- Message -->
                  <div class="item-name">
                    <div class="item-status">
                      <input type="checkbox" checked="" class="js-switch" data-color="#f62d51" data-size="small" data-switchery="true" style="display: none;">

                    </div>
                    <div class="item-contnet">
                      <h5>Maharashtrian Combo</h5>
                    </div>
                    <div class="item-action">
                      <div class="btn-group">
                        <button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="ti-settings"></i> </button>
                        <div class="dropdown-menu"> <a class="dropdown-item" >Edit</a> <a class="dropdown-item" >Delete</a> </div>
                      </div>
                    </div>
                  </div>
                  <!-- Message -->
                  <div class="item-name">
                    <div class="item-status">
                      <input type="checkbox" checked="" class="js-switch" data-color="#f62d51" data-size="small" data-switchery="true" style="display: none;">

                    </div>
                    <div class="item-contnet">
                      <h5>Rajasthani Combo</h5>
                    </div>
                    <div class="item-action">
                      <div class="btn-group">
                        <button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="ti-settings"></i> </button>
                        <div class="dropdown-menu"> <a class="dropdown-item" >Edit</a> <a class="dropdown-item" >Delete</a> </div>
                      </div>
                    </div>
                  </div>
                  <!-- Message -->
                  <div class="item-name">
                    <div class="item-status">
                      <input type="checkbox" checked="" class="js-switch" data-color="#f62d51" data-size="small" data-switchery="true" style="display: none;">

                    </div>
                    <div class="item-contnet">
                      <h5>Burgers</h5>
                    </div>
                    <div class="item-action">
                      <div class="btn-group">
                        <button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="ti-settings"></i> </button>
                        <div class="dropdown-menu"> <a class="dropdown-item" >Edit</a> <a class="dropdown-item" >Delete</a> </div>
                      </div>
                    </div>
                  </div> </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="card item" >
              <div class="card-body bg-warning heading" style="background: url(../assets/images/background/user-info.jpg) / cover;">
                <h4 class="text-white card-title">ITEM DETAILS</h4>

              </div>
              <div class="card-body">
                <div class="col-md-12">
                  <div id="accordionexample" class="accordion" role="tablist" aria-multiselectable="true">
                    <div class="card">
                      <div class="card-header" role="tab" id="headingOne">
                        <h5 class="mb-0">
                          <a data-toggle="collapse" data-parent="#accordionexample" href="#collapseexaOne" aria-expanded="true" aria-controls="collapseexaOne">
                            Collapsible Group Item #1
                          </a>
                        </h5>
                      </div>

                      <div id="collapseexaOne" class="collapse show" role="tabpanel" aria-labelledby="headingOne">
                        <div class="card-body">
                          Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod.
                        </div>
                      </div>
                    </div>
                    <div class="card">
                      <div class="card-header" role="tab" id="headingTwo">
                        <h5 class="mb-0">
                          <a class="collapsed" data-toggle="collapse" data-parent="#accordionexample" href="#collapseexaTwo" aria-expanded="true" aria-controls="collapseexaTwo">
                            Collapsible Group Item #2
                          </a>
                        </h5>
                      </div>
                      <div id="collapseexaTwo" class="collapse show" role="tabpanel" aria-labelledby="headingTwo">
                        <div class="card-body">
                          Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod.
                        </div>
                      </div>
                    </div>
                    <div class="card">
                      <div class="card-header" role="tab" id="headingThree">
                        <h5 class="mb-0">
                          <a class="collapsed" data-toggle="collapse" data-parent="#accordionexample" href="#collapseexaThree" aria-expanded="true" aria-controls="collapseexaThree">
                            Collapsible Group Item #3
                          </a>
                        </h5>
                      </div>
                      <div id="collapseexaThree" class="collapse show" role="tabpanel" aria-labelledby="headingThree">
                        <div class="card-body">
                          Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod.
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- BEGIN MODAL -->
<div class="modal none-border" id="my-event">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title"><strong>Add Event</strong></h4>
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
      </div>
      <div class="modal-body"></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-white waves-effect" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-success save-event waves-effect waves-light">Create event</button>
        <button type="button" class="btn btn-danger delete-event waves-effect waves-light" data-dismiss="modal">Delete</button>
      </div>
    </div>
  </div>
</div>
<!-- Modal Add Category -->
<div class="modal fade none-border" id="add-new-event" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <form role="form" id="new_fooditem_add">
        <div class="modal-header">
          <h4 class="modal-title"><strong>Add</strong> a category</h4>
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        </div>
        <div class="modal-body">
          <?php //echo CHtml::hiddenField('action','AddNewFoodItem')?>
          <?php //echo CHtml::hiddenField('id',isset($_GET['id'])?$_GET['id']:"");?>
          <div class="row">
            <div class="col-md-12">
              <input type="hidden" value="" name="primary_id" id="primary_id"/>
              <label class="control-label">Category Name</label>
              <?php echo CHtml::textField('category_name', isset($data['category_name'])?stripslashes($data['category_name']):"" ,array( 'class'=>'form-control form-white', 'data-validation'=>"required" ))?>
            </div>
            <div class="col-md-12">
              <label class="control-label">Description</label>
              <?php echo CHtml::textField('category_description', isset($data['category_description'])?stripslashes($data['category_description']):"" ,array( 'class'=>'form-control form-white', ))?>
            </div>
            <div class="col-md-12">
              <label class="control-label">Status</label>
              <?php echo CHtml::dropDownList('status', isset($data['status'])?$data['status']:"", (array)statusList(), array( 'class'=>'form-control', 'data-validation'=>"required" ))?>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" onclick=save_racord() class="btn btn-danger waves-effect waves-light save-category">Save</button>
          <button type="button" class="btn btn-white waves-effect" data-dismiss="modal">Close</button>
          <!-- <button type="button" class="btn btn-danger waves-effect waves-light save-category" data-dismiss="modal">Save</button>
          <button type="button" class="btn btn-white waves-effect" data-dismiss="modal">Close</button> -->
        </div>
      </form>
    </div>
  </div>
</div>
<!-- END MODAL -->
<!-- ============================================================== -->
<!-- End PAge Content -->
<!-- ============================================================== -->
<!-- ============================================================== -->
<!-- Right sidebar -->
<!-- ============================================================== -->
<!-- .right-sidebar -->
<div class="right-sidebar">
  <div class="slimScrollDiv" style="position: relative; overflow: hidden; width: auto; height: 100%;"><div class="slimscrollright" style="overflow: hidden; width: auto; height: 100%;">
    <div class="rpanel-title"> Service Panel <span><i class="ti-close right-side-toggle"></i></span> </div>
    <div class="r-panel-body">
      <ul id="themecolors" class="m-t-20">
        <li><b>With Light sidebar</b></li>
        <li><a href="javascript:void(0)" data-theme="default" class="default-theme">1</a></li>
        <li><a href="javascript:void(0)" data-theme="green" class="green-theme">2</a></li>
        <li><a href="javascript:void(0)" data-theme="red" class="red-theme">3</a></li>
        <li><a href="javascript:void(0)" data-theme="blue" class="blue-theme working">4</a></li>
        <li><a href="javascript:void(0)" data-theme="purple" class="purple-theme">5</a></li>
        <li><a href="javascript:void(0)" data-theme="megna" class="megna-theme">6</a></li>
        <li class="d-block m-t-30"><b>With Dark sidebar</b></li>
        <li><a href="javascript:void(0)" data-theme="default-dark" class="default-dark-theme">7</a></li>
        <li><a href="javascript:void(0)" data-theme="green-dark" class="green-dark-theme">8</a></li>
        <li><a href="javascript:void(0)" data-theme="red-dark" class="red-dark-theme">9</a></li>
        <li><a href="javascript:void(0)" data-theme="blue-dark" class="blue-dark-theme">10</a></li>
        <li><a href="javascript:void(0)" data-theme="purple-dark" class="purple-dark-theme">11</a></li>
        <li><a href="javascript:void(0)" data-theme="megna-dark" class="megna-dark-theme ">12</a></li>
      </ul>
      <ul class="m-t-20 chatonline">
        <li><b>Chat option</b></li>
        <li> <a href="javascript:void(0)"><img src="../assets/images/users/1.jpg" alt="user-img" class="img-circle"> <span>Varun Dhavan <small class="text-success">online</small></span></a> </li>
        <li> <a href="javascript:void(0)"><img src="../assets/images/users/2.jpg" alt="user-img" class="img-circle"> <span>Genelia Deshmukh <small class="text-warning">Away</small></span></a> </li>
        <li> <a href="javascript:void(0)"><img src="../assets/images/users/3.jpg" alt="user-img" class="img-circle"> <span>Ritesh Deshmukh <small class="text-danger">Busy</small></span></a> </li>
        <li> <a href="javascript:void(0)"><img src="../assets/images/users/4.jpg" alt="user-img" class="img-circle"> <span>Arijit Sinh <small class="text-muted">Offline</small></span></a> </li>
        <li> <a href="javascript:void(0)"><img src="../assets/images/users/5.jpg" alt="user-img" class="img-circle"> <span>Govinda Star <small class="text-success">online</small></span></a> </li>
        <li> <a href="javascript:void(0)"><img src="../assets/images/users/6.jpg" alt="user-img" class="img-circle"> <span>John Abraham<small class="text-success">online</small></span></a> </li>
        <li> <a href="javascript:void(0)"><img src="../assets/images/users/7.jpg" alt="user-img" class="img-circle"> <span>Hritik Roshan<small class="text-success">online</small></span></a> </li>
        <li> <a href="javascript:void(0)"><img src="../assets/images/users/8.jpg" alt="user-img" class="img-circle"> <span>Pwandeep rajan <small class="text-success">online</small></span></a> </li>
      </ul>
    </div>
  </div><div class="slimScrollBar" style="background: rgb(220, 220, 220); width: 5px; position: absolute; top: 0px; opacity: 0.4; display: block; border-radius: 7px; z-index: 99; right: 1px;"></div><div class="slimScrollRail" style="width: 5px; height: 100%; position: absolute; top: 0px; display: none; border-radius: 7px; background: rgb(51, 51, 51); opacity: 0.2; z-index: 90; right: 1px;"></div></div>
</div>
<!-- ============================================================== -->
<!-- End Right sidebar -->
<!-- ============================================================== -->
</div>
<script src="http://code.jquery.com/jquery-1.11.0.min.js"></script>
<script type="text/javascript">

function Fun_Get_Add(cat_id)
{
  $('#new_fooditem_add')[0].reset();
  save_method = 'add';

  $('#add-new-event').modal('show');
  $('.modal-title').text('Add Category');
}

function Fun_Get_Update(cat_id)
{
  $('#new_fooditem_add')[0].reset();
  save_method = 'update';

  var params="action=getCategoryRecordByIdCntrl&currentController=merchant";
  params += "&cat_id="+cat_id;
  params += addValidationRequest();

  $.ajax(
    {
      type: "POST",
      url: ajax_url,
      data: params,
      dataType: 'json',
      success: function(data)
      {
        data=$.parseJSON(JSON.stringify(data.details));

        if(data[0].cat_id)
        {
          $('[name="primary_id"]').val(data[0].cat_id);
          $('[name="category_name"]').val(data[0].category_name);
          $('[name="category_description"]').val(data[0].category_description);
          $('[name="status"]').val(data[0].status);

          $('#add-new-event').modal('show');
          $('.modal-title').text('Edit Category');
        }
        else
        {
          alert('No Data Found');
        }
      },
      error:function(data)
      {
        alert(data);
      }
    });
  }
  function save_racord()
  {
    var primary_id = $("#primary_id").val();
    var category_name = $("#category_name").val();
    var category_description = $("#category_description").val();
    var status = $("#status").val();

    if(category_name=="")
    {
      $.UIkit.notify(
        {
          message: '<i class="fa fa-warning"> </i> Category Name Required. . . .',
          timeout: 1500,
          status: "warning"
        });
        return;
      }
      else
      {
        var params="action=bySaveCategoryRecordCntrl&currentController=merchant";
        params += "&primary_id="+primary_id;
        params += "&category_name="+category_name;
        params += "&category_description="+category_description;
        params += "&status="+status;
        params += addValidationRequest();

        $.ajax(
          {
            type: "POST",
            url: ajax_url,
            data: params,
            dataType: 'json',
            success: function(data)
            {
              if(data.code==3)
              {
                $.UIkit.notify(
                  {
                    message: '<i class="fa fa-exclamation-triangle"> </i> ' + data.msg + '. . . .',
                    timeout: 1500,
                    status: "warning"
                  });
                  return;
                }
                else
                {
                  $("#add-new-event").modal('toggle');
                  $('#new_fooditem_add')[0].reset();

                  $.UIkit.notify(
                    {
                      message: '<i class="fa fa-check"> </i> ' + data.msg + '. . . .',
                      timeout: 1500,
                      status: "warning"
                    });
                    return;
                  }
                },
                error:function(data)
                {
                  alert(data);
                }
              });
            }
          }
          function Fun_Get_Delete(cat_id)
          {
            var result = confirm("Are you sure to delete?");

            if(result)
            {
              var params="action=byDeleteCategoryRecordCntrl&currentController=merchant";
              params += "&primary_id="+cat_id;
              params += addValidationRequest();

              $.ajax(
                {
                  type: "POST",
                  url: ajax_url,
                  data: params,
                  dataType: 'json',
                  success: function(data)
                  {
                    $('#new_fooditem_add')[0].reset();

                    $.UIkit.notify(
                      {
                        message: '<i class="fa fa-check"> </i> ' + JSON.stringify(data.msg) + '. . . .',
                        timeout: 1500,
                        status: "warning"
                      });
                      return;
                    },
                    error:function(data)
                    {
                      alert(data);
                    }
                  });
                }
              }

              $("#check_status").change(function(event)
              {
                var status_val='publish';
                if (this.checked)
                {
                  status_val='publish';
                }
                else
                {
                  status_val='pending';
                }

                var result = confirm("Are you sure change status ?");

                if(result)
                {
                  var params="action=byChangeStatusCategoryRecordCntrl&currentController=merchant";
                  params += "&status_val="+status_val;
                  params += addValidationRequest();

                  $.ajax(
                    {
                      type: "POST",
                      url: ajax_url,
                      data: params,
                      dataType: 'json',
                      success: function(data)
                      {
                        $('#new_fooditem_add')[0].reset();

                        $.UIkit.notify(
                          {
                            message: '<i class="fa fa-check"> </i> ' + JSON.stringify(data.msg) + '. . . .',
                            timeout: 1500,
                            status: "warning"
                          });
                          return;
                        },
                        error:function(data)
                        {
                          alert(data);
                        }
                      });
                    }

              });

// Added BY Jay 16/03/2019 2:33 
 $(document).on("click", ".cat_click", function() 
 {
   // fetch cat_id
   var cat_id=$(this).attr('value');
   var params="action=fetchFoodItemByCategory&currentController=merchant";
   params += "&cat_id="+cat_id;
   params += addValidationRequest();
   // whenever u click fetch category data from the ajax
    $.ajax(
                    {
                      type: "POST",
                      url: ajax_url,
                      data: params,
                      dataType: 'json',
                      success: function(data)
                      {   
                          
                          var html ='';
                           $(".item-widget").empty();
                          $.each(data.details, function( index, value ) 
                          {
                            html +='<div class="item-name">';
                            html +='<div class="item-status">';
                            html +='<input type="checkbox" checked="" class="js-switch1" data-color="#f62d51" data-size="small" data-switchery="true" style="display: none;">';
                            html+='</div>';
                            html+='<div class="item-contnet">';
                            html+='<h5>'+value.item_name+'</h5></div>';
                            html+='<div class="item-action">';
                            html+='<div class="btn-group">';
                            html+='<button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="ti-settings"></i> </button>';
                            html+='<div class="dropdown-menu"> <a class="dropdown-item">Edit</a> <a class="dropdown-item">Delete</a> </div>';
                            html+='</div></div></div>';

                        });
                         $(".item-widget").empty().append(html); 
                         $('.js-switch1').each(function(index, element) 
                         {
                              new Switchery($(this)[0], $(this).data());
                         });
                         $("#item_details").empty();

                         
                      },
                        error:function(data)
                        {
                          alert(data);
                        }
                      }); 



 }); 


</script>
