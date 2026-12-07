(function(){
  'use strict';
  // This file previously duplicated purchase-flow.js's cart/checkout/profile
  // logic and injected its own modal UI that didn't match the site's design
  // (a separate cart-sidebar and login modal already exist). To remove the
  // duplicate event listeners and conflicting API calls, all of that logic
  // now lives in /scripts/purchase-flow.js instead. This file is kept as a
  // no-op so nothing 404s if it's still referenced anywhere, but it no
  // longer does anything.
})();

