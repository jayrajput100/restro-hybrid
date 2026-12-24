<div class="modal-dialog modal-lg">
  <div class="modal-content">
    <div class="modal-header">
      <h4 class="modal-title ribbon ribbon-default" id="myLargeModalLabel">
        <?php echo t("Chef Screen")?>
      </h4>
      <span class="time card-dark label" id="demo">
      </span>
      <button type="button" class="close" data-dismiss="modal" aria-hidden="true">X</button>
    </div>
    <div class="modal-body">
     <div class="row">
        <div class="col-lg-12 p-0">
          <div class="card-body p-0">
            <div class="d-flex no-block">
                <div class="col-lg-6">
                  <h4 class="card-title">
                    Item Order<br>
                    <small class="text-muted">
                      Emplyee earning report
                    </small>
                  </h4>
                </div>
                <div class="col-lg-6">
                  <select class="custom-select">
                    <option selected="">Select Chef</option>
                    <option value="1">Tarla Dalal  </option>
                    <option value="2">Sagar Limbad  </option>
                    <option value="3">Nitiraj Sinh  </option>
                    <option value="4">Jay Rajput  </option>
                  </select>
                </div>
            </div>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-hover earning-box table stylish-table">
                <thead>
                  <tr>
                    <th colspan="2">Item Name</th>
                    <th>Item Status</th>
                    <th>Priority</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td><span class="round"><img src="../upload/1537595924-south-dish-food.jpeg" alt="user" width="50"></span></td>
                    <td><h6>Paratha</h6><small class="text-muted">Ingredients : Garam Masala, Buttor, Jeeragam Thul, Onion</small></td>
                    <td>pending</td>
                    <td><span class="label label-danger">Low</span></td>
                    <td> <button type="button" class="btn btn-info waves-effect text-left btn-sm">Cook</button></td>
                  </tr>
                 
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-danger waves-effect text-left btn-sm" data-dismiss="modal">Close</button>
    </div>
  </div>
</div>
