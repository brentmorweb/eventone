<!-- No Stock -->
<message rel="noStock">
	<div class="alert alertOne alertError alertAnimated">
		<div class="alertWrap">
			<i class="alertIcon fas fa-sad-tear"></i>
			<div class="alertContent">
				<h4>Sold Out</h4>
				<p>Sorry, the product was sold out. If you have any questions, please</p>
				<div class="btn btnWhite btnRounded btnOutline"><a href="/contact-us" class="small">Contact Us</a></div>
			</div>
		</div>
	</div>
</message>

<div class="eShopEventsCheckout eShopEventsCheckoutOne">
	<div class="eShopEventsCheckoutWrap">
		<div class="row">
			<div class="col-lg-4 _h-below-md _mb-30">
				<div class="_ratio-169 _bg-stretch"
				     role="img"
				     aria-label="{item.title}"
				     data-img-placeholder="{item.preview}"
				     style="background-image: url('/getimage/eShop/{item.preview}?resize=768x768')"></div>
			</div>
			<div class="col-lg-8">
				<h4>{item.title}</h4>
				<p class="_mb-10">
					<strong>Date and Time: </strong>
					<br/>
					<span>{item.event_date_time}</span>
				</p>
				<p>
					<strong>Location: </strong>
					<br/>
					<span>{item.event_location}</span>
				</p>
			</div>
		</div>

		<hr class="_mt-0">

		<!-- Sidebar -->
		<div class="sidebar sidebarRight sidebarMobile sidebarSticky">
			<div class="sidebarWrap">
				<div class="row">

					<!-- Sidebar Main -->
					<div class="sidebarMain col-lg-8">
						<div class="sidebarMainWrap">
							<div class="sidebarInner">

								<!-- Sidebar Main Content -->
								<div class="contentCard contentCardOne">
									<div class="contentCardWrap">
										<div class="contentCardHeader _bg-gray-lightest">
											<h6>Registration Information</h6>
										</div>
										<div class="contentCardBody">
											<message rel="noStock">
												<div class="status error Error">
													* Sorry, the product was sold out, only {stock} items remain.
												</div>
											</message>

											<discountForm/>

											<contactForm>
												<input type="hidden" name="event_date_time" value="{item.event_date_time}" title="Date and Time">
												<input type="hidden" name="event_location" value="{item.event_location}" title="Location">

												<h4>Contact Info</h4>
												{form}
											</contactForm>

											<subContacts>
												<h4>Additional Contact Info #{sub}</h4>
												{form}
											</subContacts>

											<billingForm/>

											<formSubmit/>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>

					<!-- Sidebar Side -->
					<div class="sidebarSide col-lg-4">
						<div class="sidebarSideWrap">

							<!-- Sidebar Open -->
							<button class="sidebarOpen" aria-disabled="false">Open Sidebar <i class="fas fa-bars"></i></button>

							<!-- Sidebar Inner -->
							<div class="sidebarInner">

								<!-- Sidebar Close -->
								<button class="sidebarClose" aria-disabled="true"><i class="fas fa-times"></i></button>

								<!-- Sidebar Side Content -->
								<div class="contentCard contentCardOne">
									<div class="contentCardWrap">
										<div class="contentCardHeader _bg-gray-lightest">
											<h6>Order Summary</h6>
										</div>
										<div class="contentCardBody">
											<ul class="_list-unstyled">
												<li>
													<span class="_font-sm _text-light">ITEM: </span>
													<br/>
													<strong>{item.title}</strong>
												</li>
												<li>
													<span class="_font-sm _text-light">PRICE: </span>
													<br/>
													<strong>
														<format method="number" decimals="2" currency="$?" zero="FREE">{item.price}</format>
													</strong>
												</li>
												<li>
													<span class="_font-sm _text-light">QUANTITY: </span>
													<br/>
													<strong>X {item.quantity}</strong>
												</li>
												<li>
													<span class="_font-sm _text-light">SUBTOTAL: </span>
													<br/>
													<strong>
														<format method="number" decimals="2" currency="$?" zero="FREE">{item.amount}</format>
													</strong>
												</li>
											</ul>
										</div>
									</div>
								</div>

								<div class="contentCard contentCardOne">
									<div class="contentCardWrap">
										<div class="contentCardHeader _bg-gray-lightest">
											<h6>Have Questions?</h6>
										</div>
										<div class="contentCardBody">
											<p class="_mb-15">If you have any questions or concerns, please contact us.</p>
											<div class="mwBtnLeft">
												<div class="btn btnPrimary btnRounded">
													<a href="/contact-us" class="small">Contact Us</a>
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