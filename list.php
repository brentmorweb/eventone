<!-- Wrong Cart -->
<message rel="wrongCart">
  <div class="alert alertOne alertError alertAnimated">
    <div class="alertWrap"> <i class="alertIcon fas fa-sad-tear"></i>
      <div class="alertContent">
        <h4>You currently have pending items in your cart.</h4>
        <p>Please select one of the following options below before you proceed in adding more items to your cart.</p>
        <div class="btnGroup">
          <div class="btn btnWhite btnRounded btnOutline"><a action="resetCart" class="small">Start New Transaction</a></div>
          <div class="btn btnWhite btnRounded btnOutline"><a action="resumeCart" class="small">Resume Current Transaction</a></div>
        </div>
      </div>
    </div>
  </div>
</message>

<!-- No Stock -->
<message rel="noStock" >
  <div class="alert alertOne alertError alertAnimated">
    <div class="alertWrap"> <i class="alertIcon fas fa-sad-tear"></i>
      <div class="alertContent">
        <h4>Sold Out</h4>
        <p>Sorry, the product was sold out. If you have any questions, please</p>
        <div class="btn btnWhite btnRounded btnOutline"><a href="/contact-us" class="small">Contact Us</a></div>
      </div>
    </div>
  </div>
</message>

<!-- Wrong Stock Message -->
<message rel="wrongStock">
  <div class="alert alertOne alertError alertAnimated">
    <div class="alertWrap"> <i class="alertIcon fas fa-sad-tear"></i>
      <div class="alertContent">
        <h4>Sold Out</h4>
        <p>Sorry, the product was sold out. If you have any questions, please</p>
        <div class="btn btnWhite btnRounded btnOutline"><a href="/contact-us" class="small">Contact Us</a></div>
      </div>
    </div>
  </div>
</message>

<!-- eShop Events One -->
<div class="eShopEvents eShopEventsOne content-style">
  <div class="eShopEventsWrap">
    <groups> 
      
      <!-- No Item Message -->
      <message rel="noItems">
        <div class="alert alertOne alertInfo alertAnimated">
          <div class="alertWrap"> <i class="alertIcon fas fa-bell"></i>
            <div class="alertContent">
              <h4>No Events have been scheduled at this time.</h4>
            </div>
          </div>
        </div>
      </message>
      <div class="row"> 
        
        <!-- Items -->
        <items class="eventsItem col-lg-4">
          <div class="eventsItemWrap _shadow-6 _shadow-hover featured-{item.featured}"> 
            
            <!-- Header -->
            <div class="eventsItemHeader"> 
              
              <!-- Image -->
              <div class="eventsItemImgHolder _img-placeholder"> <a action="details"
								   class="eventsItemImg eventsItemToggle _ratio-43 _bg-center"
								   role="img"
								   aria-label="{item.title}"
								   title="{item.title}"
								   style="background-image: url('/getimage/eShop/{item.preview}?resize=768x768')"></a> </div>
              
              <!-- Release Date 
							<div class="eventsItemRelease">
								<span><format method="date" mask="d">{item.release}</format></span>
								<span><format method="date" mask="M Y">{item.release}</format></span>
							</div>
							-->
              <!-- your HTML -->
<div class="eventsItemRelease inline">
  <span class="st-date">
    <format method="date" mask="F d">{event_start_date}</format> </span>&nbsp; 
  <span class="ed-date"> – <format method="date" mask="F d">{event_end_date}</format>
  </span>
</div>

<!-- put this *after* the markup, or wrap in $(document).ready() -->
<script>
  $(function(){
    $('.eventsItemRelease').each(function(){
      var $block   = $(this);
      // grab the rendered text of each span
      var start    = $block.find('.st-date').text().trim();
      var rawEnd   = $block.find('.ed-date').text().trim();
      // strip off any dash/space prefix (hyphen, en‐dash, em‐dash)
      var end      = rawEnd.replace(/^[-–—]\s*/, '');

      // for debugging, you can uncomment:
      // console.log('start=', start, 'end=', end);

      if (start === end) {
        // hide (or remove) the entire end‐date span
        $block.find('.ed-date').hide();
      }
    });
  });
</script>

				
            </div>
            
            <!-- Body -->
            <div class="eventsItemBody" data-mh="events-item-group"> 
              
              <!-- Title -->
              <h6 class="eventsItemTitle"><a action="details" class="eventsItemToggle" title="{item.title}" target="_blank">{item.title}</a></h6>
              
              <!-- Description -->
              <p class="eventsItemDescription">{item.description}</p>
              
              <!-- Details Link -->
              <div class="eventsItemMore btn btnPrimary"> <a action="details" class="small"  target="_blank">Sign Up</a> </div>
            </div>
          </div>
        </items>
      </div>
    </groups>
  </div>
</div>
