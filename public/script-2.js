 
    function handleSearchProductByButtomClick() 
    {
      var input_search_val = $('#search-txt').val();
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
        $('#search_msg').text("Search field are required")
        setTimeout(function () {
            $('#search_msg').text('');
        }, 1000);
        // toastr.warning("Search field are required):");
      }
      
    }
    $(document).ready(function() {
      $(document).on('click', 'li.search-list', function() { 
        let list_search_val = $(this).text();
        $.ajax({
         url: "./product/product-search.html",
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
      // Newsletter popup message ... 
        // window.addEventListener("load", function(){
        //     setTimeout(function open(event){
        //         document.querySelector(".modal-box").style.visibility = "visible";
        //     }, 2000)
        // });
        // document.querySelector(".fa-times").addEventListener("click", function(){
        //     document.querySelector(".modal-box").style.visibility = "hidden";
        // });

        // window.addEventListener("load", function(){
        //     setTimeout(function open(event){
        //         document.querySelector(".popup-newsletter").style.display = "block";
        //     }, 1200)
        // });
        // document.querySelector("#close").addEventListener("click", function(){
        //     document.querySelector(".popup-newsletter").style.display = "none";
        // });
      // Newsletter popup message ... 
    });


  
