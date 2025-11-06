<div class="eShopEventsDetails eShopEventsDetailsOne content-style">
  <div class="eShopEventsDetailsWrap _shadow-6">
    <div class="eventsDetailsHeader">
      <div class="row _gutter-0">
        <div class="col-lg-7"> 
          
          <!-- Image -->
          <div class="eventsDetailsImgHolder _img-placeholder">
            <div class="eventsDetailsImg _bg-center"
						     role="img"
						     aria-label="{item.title}"
						     style="background-image: url('/getimage/eShop/{item.preview}?resize=768x768')"></div>
          </div>
          
          <!-- Release Date -->
          <div class="eventsDetailsReleaseMobile"> <span>
            <format method="date" mask="d">{item.release}</format>
            </span> <span>
            <format method="date" mask="M Y">{item.release}</format>
            </span> </div>
        </div>
        <div class="col-lg-5">
          <div class="eventsDetailsHeaderRight">
            <div class="eventsDetailsHeaderTop"> 
              
              <!-- Release Date -->
              <div class="eventsDetailsRelease"> <span>
                <format method="date" mask="d">{item.release}</format>
                </span> <span>
                <format method="date" mask="M Y">{item.release}</format>
                </span> </div>
              
              <!-- Title -->
              <h4 class="eventsDetailsTitle">{item.title}</h4>
              
              <!-- Host -->
              <toggle rel="item.event_host">
                <p class="eventsDetailsHost">by: {item.event_host}</p>
              </toggle>
            </div>
            <div class="events-details-rsvp" data-show-if-empty="{item.disable_registration}">
              <ul class="eventsDetailsPrices _list-unstyled">
                
                <!-- Preorder Price -->
                <toggle rel="item.price_pre">
                  <li class="eventPrePrice"> <span>Preorder Price:</span> <strong>
                    <format method="number" decimals="2" currency="$?" zero="FREE">{item.price_pre}</format>
                    </strong> </li>
                </toggle>
                
                <!-- Price -->
                <li class="eventPrice"> <span>Price:</span> <strong>
                  <format method="number" decimals="2" currency="$?" zero="FREE">{item.price}</format>
                  </strong> </li>
              </ul>
              <div class="eventsDetailsHeaderBottom mwCart-item"> 
                
                <!-- Quantity -->
                <div class="eventsDetailsQty">
                  <button onclick="changeQuantity(this, false, {stock})" class="eventsDetailsQtyDec"><span class="_sr-only">Decrease Quantity</span><i class="fas fa-minus"></i></button>
                  <div class="mwInput text">
                    <input type="text" name="quantity" value="1" class="eventsDetailsQtyInput mwCart-quantity"/>
                  </div>
                  <button onclick="changeQuantity(this, true, {stock})" class="eventsDetailsQtyInc"><span class="_sr-only">Increase Quantity</span><i class="fas fa-plus"></i></button>
                </div>
                
                <!-- RSVP Button -->
                <div class="mwBtnRight">
                  <div class="eventsDetailsBuyBtn btn btnPrimary">
                    <button class="medium" action="url">Purchase</button>
                    <message rel="noStock">
                      <button class="medium" disabled>FULL</button>
                    </message>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="eventsDetailsBody">
      <div class="row _gutter-0">
        <div class="eventsDetailsBodyMain col-lg-7">
          <div class="eventsDetailsBodyMainInner"> 
            
            <!-- Details -->
            <div class="eventsDetailsContent">{item.details}</div>
          </div>
        </div>
        <div class="eventsDetailsBodySide col-lg-5">
          <div class="eventsDetailsBodySideInner"> 
            
            <!-- Dates -->
            <p class="eventsDetailsDate"> <strong>Date & Time</strong> <br/>
              <span>
              <format method="date" mask="D, M d, Y">{item.event_start_date}</format>
              , {item.event_start_time}</span> <span>&mdash;</span> <br/>
              <span>
              <format method="date" mask="D, M d, Y">{item.event_end_date}</format>
              , {item.event_end_time}</span> </p>
			  
			  <p class="eventsDetailsDate">{event_start_date} - {event_end_date}</p>
			  
			  
            
            <!-- Location -->
            <p class="eventsDetailsLocation"><strong>Location</strong><br/>
              <span>{item.event_location}</span></p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>



<script>
$(document).ready(function() {
    $('[data-show-if-empty="1"]').each(function() {
        $(this).hide();
    });
});
</script> 



<script type="text/javascript">
	//-----------------------------------------------------------
	//
	// Change Quantity
	//
	//-----------------------------------------------------------
	//
	function changeQuantity ($el, $incr, $stock) {
		$el = jQuery($el);
		var $item = $el.closest('.mwCart-item');
		var $qty = $item.find('.mwCart-quantity');

		if ( $qty.length >= 1 ) {
			if ($incr && $stock <= 0) {
				$qty.val( Math.min( $qty.val() * 1 + 1) );
			} else if ($incr) {
				$qty.val( Math.min( $qty.val() * 1 + 1, $stock) );
			} else {
				$qty.val( Math.max( $qty.val() * 1 - 1, 1) );
			}
		}
	}
</script>