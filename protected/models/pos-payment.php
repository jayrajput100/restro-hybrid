<link href="<?php echo Yii::app()->request->baseUrl; ?>/assets/plugins/icheck/skins/all.css" rel="stylesheet">
<?php 
  $merchant_id = Yii::app()->functions->getMerchantId();
  $c_id        = $this->data['client_id'];
  $table_id    = $this->data['table_id'];
?>
<div class="modal-dialog" id="pos_payment">
	<div class="modal-content">
		<?php echo CHtml::hiddenField('action','placeOrder2')?>
		<?php echo CHtml::hiddenField('country_code',$merchant_info['country_code'])?>
		<?php echo CHtml::hiddenField('currentController','store')?>
		<?php echo CHtml::hiddenField('merchant_id',$merchant_id); ?>
		<?php echo CHtml::hiddenField('c_id',$c_id); ?>
		<?php echo CHtml::hiddenField('delivery_type',$s['kr_delivery_options']['delivery_type']);?>
		<?php echo CHtml::hiddenField('table',$table_id);?>
		<?php if (isset($is_guest_checkout)):?>
		<?php echo CHtml::hiddenField('is_guest_checkout',2);?>
		<?php endif;?>
		<?php echo CHtml::hiddenField('cart_tip_percentage','')?>
		<?php echo CHtml::hiddenField('cart_tip_value','')?>
		<div class="modal-header">
			<h4 class="modal-title" id="myLargeModalLabel">
				<?php echo Yii::t("default","Payment Summary")?>
			</h4>
			<button type="button" class="close_receipt close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-times-circle text-danger"></i></button>
			
		</div>
		<div class="modal-body">
			<div class="row">

				<div class="card-body">
					<div class="row m-b-10">
						<div class="col-lg-12 col-md-12 ">
							<div class="form-group">
								<label >Amount Payable</label>
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text" id="basic-addon1"><i class="fa fa-money"></i></span>
									</div>
									<input name="amount[]" type="text" id="amount_1" data-validation="required" placeholder="2780.89" class="form-control kb-pad amount" oninput="calculate()" readonly/>
								</div>
							</div>
						</div>
					</div>
					<div class="row m-b-10">
						<div class="col-lg-12 col-md-12">
							<label >Amount Method</label>
							
							<div class="col-lg-12  m-1">
								

									<input type="radio" class="check" name="line-radio" checked data-radio="iradio_line" data-label="Cash">
								
							</div>
							<div class="col-lg-12 m-1">
								

									<input type="radio" class="check" name="line-radio"  data-radio="iradio_line" data-label="Card">
								
							</div>
							<div class="col-lg-12  m-1">
								

									<input type="radio" class="check" name="line-radio"  data-radio="iradio_line" data-label="Cheque">
								
							</div>
							
							


							
</div>
						</div>
					<div class="row m-b-10">
						<div class="col-lg-5 col-md-5">
							<div class="form-group">
								<label >Amount Tendered</label>
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text" id="basic-addon1"><i class="fa fa-money"></i></span>
									</div>
									<input name="amount[]" type="text" id="amount_1" data-validation="required"  class="form-control kb-pad amount" oninput="calculate()"/>
								</div>
							</div>
						</div>
						<div class="col-lg-2 col-md-2 text-center text-success" style="font-size: 30px;">
							
							<i class="fa fa-exchange m-t-30"></i>
								
						</div>
						<div class="col-lg-5 col-md-5">
							<div class="form-group">
								<label >Change</label>
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text" id="basic-addon1"><i class="fa fa-money"></i></span>
									</div>
									<input name="amount[]" type="text" id="amount_1" data-validation="required" placeholder="00.00" class="form-control kb-pad amount" oninput="calculate()" readonly/>
								</div>
							</div>
						</div>
					</div>
					<div class="row m-b-10">
<div class="col-lg-12 col-md-12">
							<div class="form-group">
								<label >Payment Note</label>
								<div class="input-group">
									
									<textarea class="form-control" rows="3" type="text"   placeholder="Note" />
								</div>
							</div>
						</div>
					</div>
					
					<div class="row m-b-10">
						<div class="col-lg-12 col-md-12">
							
							
							<button type="button" class="btn waves-effect waves-light btn-block btn-primary btn-lg" >Paid</button>
							
						</div>
						
					</div>
					
					
				</div>

			</div>
		</div>

		<!--  Original code start -->
		<?php /*?>
		<div class="modal-body">
			<div class="row">
				<div class="col-md-3">
					<div class="card card-outline-info">
						<div class="card-header">
							<h4 class="m-b-0 text-white">Your Order</h4>
						</div>
						<div class="card-body">
							<div class="row">
								<div class="col-lg-12 col-md-12">
									<div class="form-group">
										<div class="input-group">
											<div class="input-group-prepend">
												<span class="input-group-text" id="basic-addon1"> <i class="fa fa-credit-card m-r-5"> </i>Amount</span>
											</div>
											<input name="amount[]" type="text" id="amount_1" data-validation="required" placeholder="Amount" class="form-control kb-pad amount" oninput="calculate()"/>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-md-4">
					<?php Widgets::merchantPaymentList($merchant_id);?>
					<!-- <div class="card card-outline-info">
            <div class="card-header">
              <h4 class="m-b-0 text-white">Payment Information</h4>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-lg-12 col-md-12">
                  <div class="form-group">
                    <label class="control-label"> <input tabindex="7" type="radio" class="check" id="minimal-radio-1" name="minimal-radio">
                    <label for="minimal-radio-1">Radio button 1</label></label>
                    <div class="form-group">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="basic-addon1"> <i class="fa fa-credit-card m-r-5"> </i>Change</span>
                        </div>
                        <input class="form-control" placeholder="change? For how much?" data-validation="required" type="text" value="" name="card_name" id="card_name" autocomplete="off">
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div> -->
				</div>
				<div class="col-md-5">
					<div class="card card-outline-info">
						<div class="card-header">
							<h4 class="m-b-0 text-white">Quick Cash</h4>
						</div>
						<div class="card-body">
							<div class="row">
								<div class="col-lg-12 col-md-12">
									<?php $lang= array('10', '20', '50', '100', '200','500', '2000'); ?>
									<div class="btn-group btn-group-lg">
										<button type="button" class="btn btn-lg btn-info quick-cash" id="quick-payable">0.00</button>
										<?php
										foreach ( $lang as $cash_note_amount ) {
											echo '<button type="button" class="btn btn-lg btn-warning quick-cash">' . $cash_note_amount . '</button>';
										}
										?>
										<button type="button" class="btn btn-lg btn-danger pos-btn" id="clear-cash-notes">Clear</button>
									</div>

								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-lg-6">
					<div class="card">
						<div class="card-header">
							<div class="d-flex no-block m-b-10">
								<h4 class="card-title">Add more Payments</h4>
								<div class="ml-auto">
									<button type="button" class="btn btn-primary addButton"><i class="fa fa-plus"></i> Add More Payments</button>
								</div>
							</div>
						</div>
						<div id="multi-payment" style="display: none;">
							<div class="card-body">
								<div class="row m-t-5 m-b-0">
									<div class="col-lg-6 col-xlg-6">
										<div class="form-group">
											<div class="input-group">
												<div class="input-group-prepend">
													<span class="input-group-text" id="basic-addon1"> <i class="fa fa-money m-r-5"> </i>Amount</span>
												</div>
												<input class="form-control" placeholder="Amount" data-validation="required" type="text" value="" name="card_name" id="card_name">
											</div>
										</div>
									</div>
									<div class="col-lg-6 col-xlg-5">
										<div class="form-group">
											<div class="input-group">
												<div class="input-group-prepend">
													<span class="input-group-text" id="basic-addon1"> <i class="fa fa-credit-card m-r-5"> </i> Payment option </span>
												</div>
												<select class="form-control" placeholder="Exp. year" data-validation="required" name="expiration_yr" id="expiration_yr">
													<option value="0">Cash</option>
													<option value="1">Credit Card</option>
													<option value="2">Cheque</option>
													<option value="3">Other</option>
												</select>
											</div>
										</div>
									</div>
									<div class="col-lg-6 col-xlg-1">
										<div class="d-flex no-block">
											<div class="ml-auto">
												<button type="button" class="close close-payment"><i class="fa fa-x">×</i></button>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="card-body pcc_1" style="display: none;">
								<div class="row">
									<div class="col-lg-6 col-xlg-12">
										<div class="form-group">
											<div class="input-group">
												<div class="input-group-prepend">
													<span class="input-group-text" id="basic-addon1"> <i class="fa fa-money m-r-5"> </i>Swipe</span>
												</div>
												<input class="form-control" placeholder="Swipe" data-validation="required" type="text" value="" name="card_name" id="card_name">
											</div>
										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-lg-6 col-xlg-12">
										<div class="form-group">
											<div class="input-group">
												<div class="input-group-prepend">
													<span class="input-group-text" id="basic-addon1"> <i class="fa fa-user m-r-5"> </i>Name</span>
												</div>
												<input class="form-control" placeholder="Holder Name" data-validation="required" type="text" value="" name="card_name" id="card_name">
											</div>
										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-lg-6 col-xlg-6">
										<div class="form-group">
											<div class="input-group">
												<div class="input-group-prepend">
													<span class="input-group-text" id="basic-addon1"> <i class="fa fa-money m-r-5"> </i>Card Name</span>
												</div>
												<select class="form-control" placeholder="Exp. year" data-validation="required" name="expiration_yr" id="expiration_yr">
													<option value="Visa">Visa</option>
													<option value="MasterCard">MasterCard</option>
													<option value="Amex">Amex</option>
													<option value="Discover">Discover</option>
												</select>
											</div>
										</div>
									</div>
									<div class="col-lg-6 col-xlg-6">
										<div class="form-group">
											<div class="input-group">
												<div class="input-group-prepend">
													<span class="input-group-text" id="basic-addon1"> <i class="fa fa-money m-r-5"> </i>Card No</span>
												</div>
												<input class="form-control" placeholder="Credit Card No" data-validation="required" type="text" value="" name="card_name" id="card_name">
											</div>
										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-lg-6 col-xlg-4">
										<div class="form-group">
											<div class="input-group">
												<div class="input-group-prepend">
													<span class="input-group-text" id="basic-addon1"> <i class="fa fa-calendar m-r-5"> </i>Month</span>
												</div>
												<select class="form-control" placeholder="Exp. month" data-validation="required" name="expiration_month" id="expiration_month">
													<option value="01">01</option>
													<option value="02">02</option>
													<option value="03">03</option>
													<option value="04">04</option>
													<option value="05">05</option>
													<option value="06">06</option>
													<option value="07">07</option>
													<option value="08">08</option>
													<option value="09">09</option>
													<option value="10">10</option>
													<option value="11">11</option>
													<option value="12">12</option>
												</select>
											</div>
										</div>
									</div>
									<div class="col-lg-6 col-xlg-4">
										<div class="form-group">
											<div class="input-group">
												<div class="input-group-prepend">
													<span class="input-group-text" id="basic-addon1"> <i class="fa fa-calendar m-r-5"> </i>Year </span>
												</div>
												<select class="form-control" placeholder="Exp. year" data-validation="required" name="expiration_yr" id="expiration_yr">
													<option value="2019">2019</option>
													<option value="2020">2020</option>
													<option value="2021">2021</option>
													<option value="2022">2022</option>
													<option value="2023">2023</option>
													<option value="2024">2024</option>
													<option value="2025">2025</option>
													<option value="2026">2026</option>
													<option value="2027">2027</option>
													<option value="2028">2028</option>
													<option value="2029">2029</option>
													<option value="2030">2030</option>
													<option value="2031">2031</option>
												</select>
											</div>
										</div>
									</div>
									<div class="col-lg-6 col-xlg-4">
										<div class="form-group">
											<div class="input-group">
												<div class="input-group-prepend">
													<span class="input-group-text" id="basic-addon1"> <i class="fa fa-credit-card m-r-5"> </i>  Code </span>
												</div>
												<input class="form-control" placeholder="Security Code" data-validation="required" maxlength="4" type="text" value="" name="cvv" id="cvv">
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="card-body pcheque_1" style="display: none;">
								<div class="row">
									<div class="col-lg-6 col-xlg-12">
										<div class="form-group">
											<div class="input-group">
												<div class="input-group-prepend">
													<span class="input-group-text" id="basic-addon1"> <i class="fa fa-money m-r-5"> </i>Cheque No </span>
												</div>
												<input name="cheque_no[]" type="text" id="cheque_no_1" class="form-control cheque_no" placeholder="Cheque No" data-validation="required">
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="card-body m-t-0 pt-0">
								<div class="row">
									<div class="col-lg-6 col-xlg-12">
										<div class="form-group">
											<div class="input-group">
												<div class="input-group-prepend">
													<span class="input-group-text" id="basic-addon1"> <i class="fa fa-sticky-note-o m-r-5"> </i>Payment Note </span>
												</div>
												<textarea name="payment_note[]" id="payment_note_1" class="form-control kb-text payment_note" rows="2"></textarea>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-6">
					<div class="card">
						<div class="card-header">
							<div class="row">
								<div class="col-12">
									<div class="d-flex no-block">
										<h4 class="card-title">Credit Card information</h4>
										<div class="ml-auto">
											<button type="button" class="btn btn-primary cc-add"><i class="fa fa-plus"></i> Add New Card</button>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="cc-add-wrap hidden">
							<div class="card-body hidden">
								<div class="row">
									<div class="col-lg-6 col-xlg-12">
										<p class="uk-text-muted">select credit card below</p>
										<ul class="uk-list uk-list-striped uk-list-cc list-inline text-left">

										</ul>
									</div>
								</div>
								<p class="uk-text-bold text-info"><b>New Card</b>
								</p>
								<div class="row">
									<div class="col-lg-6 col-xlg-6">
										<div class="form-group">
											<div class="input-group">
												<div class="input-group-prepend">
													<span class="input-group-text" id="basic-addon1"> <i class="fa fa-credit-card m-r-5"> </i> Card Name </span>
												</div>
												<input class="form-control" placeholder="Card name" data-validation="required" type="text" value="" name="card_name" id="card_name">
											</div>
										</div>
									</div>
									<div class="col-lg-6 col-xlg-6">
										<div class="form-group">
											<div class="input-group">
												<div class="input-group-prepend">
													<span class="input-group-text" id="basic-addon1"> <i class="fa fa-credit-card m-r-5"> </i>Card Number </span>
												</div>
												<input class="form-control numeric_only" placeholder="Credit Card Number" data-validation="required" maxlength="20" type="text" value="" name="credit_card_number" id="credit_card_number">
											</div>
										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-lg-6 col-xlg-4">
										<div class="form-group">
											<div class="input-group">
												<div class="input-group-prepend">
													<span class="input-group-text" id="basic-addon1"> <i class="fa fa-calendar m-r-5"> </i>Exp. month</span>
												</div>
												<select class="form-control" placeholder="Exp. month" data-validation="required" name="expiration_month" id="expiration_month">
													<option value="01">01</option>
													<option value="02">02</option>
													<option value="03">03</option>
													<option value="04">04</option>
													<option value="05">05</option>
													<option value="06">06</option>
													<option value="07">07</option>
													<option value="08">08</option>
													<option value="09">09</option>
													<option value="10">10</option>
													<option value="11">11</option>
													<option value="12">12</option>
												</select>
											</div>
										</div>
									</div>
									<div class="col-lg-6 col-xlg-4">
										<div class="form-group">
											<div class="input-group">
												<div class="input-group-prepend">
													<span class="input-group-text" id="basic-addon1"> <i class="fa fa-calendar m-r-5"> </i>  Exp. year </span>
												</div>
												<select class="form-control" placeholder="Exp. year" data-validation="required" name="expiration_yr" id="expiration_yr">
													<option value="2019">2019</option>
													<option value="2020">2020</option>
													<option value="2021">2021</option>
													<option value="2022">2022</option>
													<option value="2023">2023</option>
													<option value="2024">2024</option>
													<option value="2025">2025</option>
													<option value="2026">2026</option>
													<option value="2027">2027</option>
													<option value="2028">2028</option>
													<option value="2029">2029</option>
													<option value="2030">2030</option>
													<option value="2031">2031</option>
												</select>
											</div>
										</div>
									</div>
									<div class="col-lg-6 col-xlg-4">
										<div class="form-group">
											<div class="input-group">
												<div class="input-group-prepend">
													<span class="input-group-text" id="basic-addon1"> <i class="fa fa-lock m-r-5"> </i>  CVV </span>
												</div>
												<input class="form-control" placeholder="CVV" data-validation="required" maxlength="4" type="text" value="" name="cvv" id="cvv">
											</div>
										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-lg-6 col-xlg-12">
										<div class="form-group">
											<div class="input-group">
												<div class="input-group-prepend">
													<span class="input-group-text" id="basic-addon1"> <i class="fa fa-map-marker m-r-5"> </i> Billing Address </span>
												</div>
												<input class="form-control" placeholder="Billing Address" data-validation="required" type="text" value="" name="billing_address" id="billing_address">
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="card-footer">
								<div class="row">
									<div class="col-lg-6 col-xlg-3">
										<input type="submit" value="Add Credit Card" class="btn btn-info">
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-lg-4 col-xlg-12">
					<div class="card">
						<div class="card-body bg-light">
							<div class="table-responsive">
								<table class="table" cellspacing="0" width="100%">
									<tbody>
										<tr>
											<th><i class="mdi mdi-buffer text-warning"></i> Total Items </th>
											<th><span id="item">00</span>
											</th>
										</tr>
										<tr>
											<th><i class="mdi mdi-wallet text-purple"></i> Total Payable</th>
											<th><span id="total_paying">0.00</span>
											</th>
										</tr>
										<tr>
											<th><i class="mdi mdi-buffer text-warning"></i> Change</th>
											<th><span id="balance">00.00</span>
											</th>
										</tr>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="modal-footer">
			<a href="javascript:;" id="place" class="btn btn-success place_order">
				<?php echo Yii::t("default","Payment")?>
			</a>
			<a href="javascript:close_fb();" class="btn uk-button-danger">Close</a>
		</div>
		<?php */?>
		<!--origianl code end-->

	</div>
</div>
<div id="mydivtag"></div>
<script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_source/assets/plugins/icheck/icheck.min.js"></script>
<script src="<?php echo Yii::app()->request->baseUrl; ?>/pos_source/assets/plugins/icheck/icheck.init.js"></script>
<script type="text/javascript">
	$( document ).ready( function () {
		var subtotal = $( "#subtotal_order" ).val();
		var dis_amount = $( "#tds" ).text();
		if ( dis_amount ) {
			var final_dis_amount = subtotal - dis_amount;
			$( "#quick-payable" ).html( final_dis_amount );
			$( "#total_paying" ).html( final_dis_amount ); //$("#gtotal").html(final_dis_amount);
		} else {
			$( "#quick-payable" ).html( subtotal );
			$( "#total_paying" ).html( subtotal );
		}

	} );


	var count = 0;
	$( document ).on( 'click', '.addButton', function () {
		// $('#multi-payment').append('<button type="button" class="close close-payment" style="margin: -10px 0px 0 0;"><i class="fa fa-2x">&times;</i></button>');
		count++;
		if ( count == 1 ) {
			$( '#multi-payment' ).show();
		} else {
			$( "#amount_2" ).val( '' );
			$( '#multi-payment' ).show();
		}
	} );


	$( document ).on( 'click', '.close-payment', function () {
		$( '#multi-payment' ).hide();
	} );


	$( document ).on( 'click', '.quick-cash', function () {
		var $quick_cash = $( this );
		var subtotal = $( "#subtotal_order" ).val();
		var dis_amount = $( "#tds" ).text();
		var amt2 = $( "#amount_2" ).val();
		var amt_show;

		if ( dis_amount ) {
			var final_dis_amount = subtotal - dis_amount;
		} else {
			var final_dis_amount = subtotal;
		}

		var amt = $quick_cash.contents().filter( function () {
			return this.nodeType == 3;
		} ).text();
		var th = ',';
		var pi = 'amount_1',
			pa = 2;
		var temp;

		var $pi = $( '#' + pi );

		//alert(amt2);
		if ( amt2 ) {
			temp = +amt.split( th ).join( "" ) * 1 + +$pi.val() * 1;
			amt = +amt.split( th ).join( "" ) * 1 + +$pi.val() * 1 + +amt2;
			amt_show = temp;
		} else {
			amt = +amt.split( th ).join( "" ) * 1 + +$pi.val() * 1;
			amt_show = amt;
		}
		$pi.val( amt_show ).focus();

		var change = subtotal - amt;
		if ( amt < final_dis_amount ) {
			document.getElementById( "place" ).disabled = true;
			$( "#balance" ).html( 0 );
			document.getElementById( 'mydivtag' ).innerHTML = "<div class='alert alert-danger' role='alert'><strong>Paid Amount</strong>is Less Than Total Amount.</div>";

			// bootbox.alert("Paid Amount Is Less Than Total AMount");
		} else {
			$( "#mydivtag" ).html( " " );
			document.getElementById( "place" ).disabled = false;
			$( "#balance" ).html( Math.abs( change ) );
		}


		var note_count = $quick_cash.find( 'span' );
		if ( note_count.length == 0 ) {
			$quick_cash.append( '<div class="notify"> <span class="heartbit">1</span> </div>' );
			//$quick_cash.append('<span class="badge">1</span>');
		} else {
			note_count.text( parseInt( note_count.text() ) + 1 );
		}
	} );

	$( document ).on( 'click', '#clear-cash-notes', function () {
		var pi = 'amount_1',
			pa = 2;
		var subtotal = $( "#subtotal_order" ).val();
		var change = subtotal;
		// $("#total_paying").html(0);


		$( "#balance" ).html( 0 );
		$( '.quick-cash' ).find( '.heartbit' ).remove();
		$( '#' + pi ).val( '0' ).focus();


		var subtotal = $( "#subtotal_order" ).val();

		var dis_amount = $( "#tds" ).text();
		if ( dis_amount ) {
			var final_dis_amount = subtotal - dis_amount;
			//$("#quick-payable").html(final_dis_amount);
			//$("#total_paying").html(final_dis_amount);                      
			//$("#gtotal").html(final_dis_amount);
		} else {
			var final_dis_amount = subtotal;
		}
		var amt = $( "#amount_2" ).val();
		var change = +subtotal - +amt;
		if ( amt < final_dis_amount ) {
			document.getElementById( "place" ).disabled = true;
			$( "#balance" ).html( 0 );
			document.getElementById( 'mydivtag' ).innerHTML = "<div class='alert alert-danger' role='alert'><strong>Paid Amount</strong>is Less Than Total Amount.</div>";

			// bootbox.alert("Paid Amount Is Less Than Total AMount");
		} else {
			$( "#mydivtag" ).html( " " );
			document.getElementById( "place" ).disabled = false;
			$( "#balance" ).html( Math.abs( change ) );
		}
	} );

	$( 'select' ).on( 'change', function () {
		if ( this.value == 0 || this.value == 3 ) {
			$( '.pcheque_1' ).hide();
			$( '.pcc_1' ).hide();
		}
		if ( this.value == 1 ) {
			$( '.pcheque_1' ).hide();
			$( '.pcc_1' ).show();
		}
		if ( this.value == 2 ) {
			$( '.pcc_1' ).hide();
			$( '.pcheque_1' ).show();
		}
	} );

	function calculate() {
		// var $quick_cash = $(this);
		var subtotal = $( "#subtotal_order" ).val();

		var dis_amount = $( "#tds" ).text();
		if ( dis_amount ) {
			var final_dis_amount = subtotal - dis_amount;
			//$("#quick-payable").html(final_dis_amount);
			//$("#total_paying").html(final_dis_amount);                      //$("#gtotal").html(final_dis_amount);
		} else {
			var final_dis_amount = subtotal;
		}
		var amt = $( "#amount_1" ).val();
		//var th = ',';
		//var pi = 'amount_1', pa = 2;


		// var $pi = $('#' + pi);
		amt2 = $( "#amount_2" ).val();
		//alert(amt2);
		if ( amt2 ) {
			amt = +amt + +amt2;
		} else {
			amt = +amt;
		}
		//$pi.val(amt).focus();

		var change = +subtotal - +amt;
		if ( amt < final_dis_amount ) {
			document.getElementById( "place" ).disabled = true;
			$( "#balance" ).html( 0 );
			document.getElementById( 'mydivtag' ).innerHTML = "<div class='alert alert-danger' role='alert'><strong>Paid Amount</strong>is Less Than Total Amount.</div>";

			// bootbox.alert("Paid Amount Is Less Than Total AMount");
		} else {
			$( "#mydivtag" ).html( " " );
			document.getElementById( "place" ).disabled = false;
			$( "#balance" ).html( Math.abs( change ) );
		}
	}
</script>