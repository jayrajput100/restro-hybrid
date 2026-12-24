

<form id="frm-select_dinein_table" class="form-horizontal" method="post">
	<div class="modal-dialog modal-sm">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title ribbon ribbon-default" id="myLargeModalLabel"><?php echo t("Print Receipt")?> </h4>
				<span class="time card-dark label" id="demo"></span>
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
			</div>
			<div class="card-body">
				<div id="invoice-POS">
					<center id="top">
						<div class="logo"></div>
						<div class="info">
							<h4>SBISTechs Inc</h4>
						</div>
						<!--End Info-->
					</center>
					<!--End InvoiceTop-->
					<div id="mid">
						<div class="info">
							<h4>Contact Info</h4>
							<p> 
							Address : street city, state 0000</br>
						Email   : user@example.com</br>
					Phone   : 555-555-5555</br>
				</p>
			</div>
		</div>
		<!--End Invoice Mid-->
		<div id="bot">
			<div id="table">
				<table>
					<tr class="tabletitle">
						<td class="item">
							<h5>Item</h5>
						</td>
						<td class="Hours">
							<h5>Qty</h5>
						</td>
						<td class="Rate">
							<h5>Sub Total</h5>
						</td>
					</tr>
					<tr class="service">
						<td class="tableitem">
							<p class="itemtext">Communication</p>
						</td>
						<td class="tableitem">
							<p class="itemtext">5</p>
						</td>
						<td class="tableitem">
							<p class="itemtext">$375.00</p>
						</td>
					</tr>
					<tr class="service">
						<td class="tableitem">
							<p class="itemtext">Asset Gathering</p>
						</td>
						<td class="tableitem">
							<p class="itemtext">3</p>
						</td>
						<td class="tableitem">
							<p class="itemtext">$225.00</p>
						</td>
					</tr>
					<tr class="service">
						<td class="tableitem">
							<p class="itemtext">Design Development</p>
						</td>
						<td class="tableitem">
							<p class="itemtext">5</p>
						</td>
						<td class="tableitem">
							<p class="itemtext">$375.00</p>
						</td>
					</tr>
					<tr class="service">
						<td class="tableitem">
							<p class="itemtext">Animation</p>
						</td>
						<td class="tableitem">
							<p class="itemtext">20</p>
						</td>
						<td class="tableitem">
							<p class="itemtext">$1500.00</p>
						</td>
					</tr>
					<tr class="service">
						<td class="tableitem">
							<p class="itemtext">Animation Revisions</p>
						</td>
						<td class="tableitem">
							<p class="itemtext">10</p>
						</td>
						<td class="tableitem">
							<p class="itemtext">$750.00</p>
						</td>
					</tr>
					<tr class="tabletitle">
						<td></td>
						<td class="Rate">
							<h5>tax</h5>
						</td>
						<td class="payment">
							<h5>$419.25</h5>
						</td>
					</tr>
					<tr class="tabletitle">
						<td></td>
						<td class="Rate">
							<h5>Total</h5>
						</td>
						<td class="payment">
							<h5>$3,644.25</h5>
						</td>
					</tr>
				</table>
			</div>
			<!--End Table-->
			<div id="legalcopy">
				<p class="text-primary"><b>Thanks...</b></p>  
			</div>
		</div>
	</div>
	<hr>
	<div class="modal-footer">
		<button type="submit" id="" class="btn btn-info waves-effect text-left btn-sm"> <i class="fa fa-print" aria-hidden="true"></i>Print</button>
		<button type="button" class="btn btn-danger waves-effect text-left btn-sm" data-dismiss="modal">Close</button>
	</div>
</div>
</div> 
</form>

<style>
	#invoice-POS{
		box-shadow: 0 0 1in -0.25in rgba(0, 0, 0, 0.5);
		padding:2mm;
		margin: 0 auto;
		width: 100%;
		background: #FFF;
		
		
		::selection {background: #f31544; color: #FFF;}
		::moz-selection {background: #f31544; color: #FFF;}

		p{
			font-size: .7em;
			color: #666;
			line-height: 1.2em;
		}
		
		#top, #mid,#bot{ /* Targets all id with 'col-' */
		border-bottom: 1px solid #EEE;
	}

	#top{min-height: 100px;}
	#mid{min-height: 80px;} 
	#bot{ min-height: 50px;}

	#top .logo{
		//float: left;
		height: 60px;
		width: 60px;
		background: url(http://michaeltruong.ca/images/logo1.png) no-repeat;
		background-size: 60px 60px;
	}
	.clientlogo{
		float: left;
		height: 60px;
		width: 60px;
		background: url(http://michaeltruong.ca/images/client.jpg) no-repeat;
		background-size: 60px 60px;
		border-radius: 50px;
	}
	.info{
		display: block;
		//float:left;
		margin-left: 0;
	}
	.title{
		float: right;
	}
	.title p{text-align: right;} 
	table{
		width: 100%;
		border-collapse: collapse;
	}
	td{
		//padding: 5px 0 5px 15px;
		//border: 1px solid #EEE
	}
	.tabletitle{
		//padding: 5px;
		font-size: .5em;
		background: #EEE;
	}
	.service{border-bottom: 1px solid #EEE;}
	.item{width: 24mm;}
	.itemtext{font-size: .5em;}

	#legalcopy{
		margin-top: 5mm;
	}

	
	
}</style>