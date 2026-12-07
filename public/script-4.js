 
    function handleSearchProductByNavbarButtomClick() 
    {
      var input_search_val = $('#search-navbar-txt').val();
      // console.log(input_search_val)
      toastr.options = {
        "closeButton": true,
        "newestOnTop": true,
        "positionClass": "toast-top-right"
      };
      if(input_search_val.length > 0)
      {
        $.ajax({
         url: "./product/product-search.html",
          method: "POST",
          data: {
            _token: "#",
            search_products: input_search_val,
          },
          datatype: 'html',
          beforeSend: function() {
          },
          success: function (response) {
            if(response.success == true)
            {
              $("#search_products").html(response.html);
            }
          }
        });
      } else {
        // $('#search_navbar_msg').text("Search field are required")
        // setTimeout(function () {
        //     $('#search_navbar_msg').text('');
        // }, 1000);
        toastr.warning("Search field are required! :(");
      }
      
    }
    $(document).ready(function() {
      $(document).on('click', 'li.search-navbar-list', function() { 
        let list_search_val = $(this).text();
        $.ajax({
          url: "https://#/product-search",
          method: "POST",
          data: {
            _token: "#",
            search_product: list_search_val,
          },
          datatype: 'html',
          beforeSend: function() {
          },
          success: function (response) {
            if(response.success == true)
            {
              $("#search_products").html(response.html);
            }
          }
        });
      });
      
    });


  
