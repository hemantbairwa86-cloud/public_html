<!-- Vendors JS -->
<script src="<?php echo  base_url(); ?>assest/frontend/js/vendor/modernizr-3.11.7.min.js"></script>
<script src="<?php echo  base_url(); ?>assest/frontend/js/vendor/jquery-3.6.0.min.js"></script>
<script src="<?php echo  base_url(); ?>assest/frontend/js/vendor/jquery-migrate-3.3.2.min.js"></script>
<!-- Bootstrap JS -->
<script src="<?php echo  base_url(); ?>assest/frontend/js/vendor/bootstrap.min.js"></script>
<!-- Plugins JS -->
<script src="<?php echo  base_url(); ?>assest/administrator/vendors/js/vendor.bundle.base.js"></script>
<script src="<?php echo  base_url(); ?>assest/administrator/vendors/js/vendor.bundle.addons.js"></script>

<script src="<?php echo  base_url(); ?>assest/frontend/js/plugins/slick.min.js"></script>
<script src="<?php echo  base_url(); ?>assest/frontend/js/plugins/countdown.min.js"></script>
<script src="<?php echo  base_url(); ?>assest/frontend/js/plugins/jquery-ui.min.js"></script>
<script src="<?php echo  base_url(); ?>assest/frontend/js/plugins/jquery.zoom.min.js"></script>
<script src="<?php echo  base_url(); ?>assest/frontend/js/plugins/jquery.magnific-popup.min.js"></script>
<script src="<?php echo  base_url(); ?>assest/frontend/js/plugins/counterup.min.js"></script>
<script src="<?php echo  base_url(); ?>assest/frontend/js/plugins/scrollup.js"></script>
<!-- <script src="<?php echo  base_url(); ?>assest/frontend/js/plugins/ajax.mail.js"></script> -->

<!-- Activation JS -->
<script src="<?php echo  base_url(); ?>assest/frontend/js/active.js"></script>

<script language="javascript" type="text/javascript">

$(document).on("keypress keyup keydown change",".minQty",function (e) {
  var v = $(this).val();
  if(v<=0)
  {
    $(this).val(1);
  }
  //console.log(v)
});

$(document).ready(function(){
    $('#subscriber_form').submit(function(){
		 var email = $('#user_subs_email').val();  		
		 if(email != '')  
         {  
            $.ajax({  
                 url:"<?php echo base_url(); ?>ajax/subscribe",  
                 method:"POST",  
                 data:{email:email},  
                 success:function(data){  
					  $('#subscribe_response').html(data);  
                      $('#user_subs_email').val('');  
                 }  
            });  
         }  
	});   
});
var APP_URL = '<?php echo base_url(); ?>';

function set_search_value()
{
    var txt_search = $('#txt_search').val();      // $('.txt_search').val();      
    $.ajax({  
        url:APP_URL+"ajax/set_search_data",  
        method:"POST",  
        data:{txt_search:txt_search},  
        success:function(data){  
          window.location.href = APP_URL+'products/search';
        }
    });  
}
/*$(document).on('keypress', function (e) {
    if (e.key === 'Enter' || e.keyCode === 13) {
        set_search_value();
    }
});*/
$('#txt_search').keypress(function(event){
	
	var keycode = (event.keyCode ? event.keyCode : event.which);
	if(keycode == '13'){
		//alert('You pressed a "enter" key in textbox');	
		set_search_value();
	}

});



function set_search_value_mobile()
{
    var txt_search = $('#txt_search_mob').val();      // $('.txt_search').val();      
    $.ajax({  
        url:APP_URL+"ajax/set_search_data",  
        method:"POST",  
        data:{txt_search:txt_search},  
        success:function(data){  
          window.location.href = APP_URL+'products/search';
        }
    });  
}
$('#txt_search_mob').keypress(function(event){
  
  var keycode = (event.keyCode ? event.keyCode : event.which);
  if(keycode == '13'){
    //alert('You pressed a "enter" key in textbox');  
    set_search_value_mobile();
  }

});

 function add_to_cart(pid="",qty="",variation="")
 {
    if(qty=="")
    {
        var qty = $("#qty_btn_"+pid).val();
    }
    if(qty>0 && pid)
    {
        $.ajax({  
          url:APP_URL+"cart/add_to_cart",  
          method:"POST",  
          dataType:"JSON",
          data:{qty:qty,pid:pid,variation:variation},  
          success:function(data){  
            if(data.error==0)
            {
                get_cart_content();
                showVenusToast('success', 'Product added to cart successfully!');
            } else {
                showVenusToast('error', data.msg || 'Could not add product to cart.');
            }
          }
        });  
    }
 } 
 function get_cart_content(opn=0)
 {
    $.ajax({  
      url:APP_URL+"cart/get_cart_content",  
      method:"POST",  
      dataType:"JSON",
      data:{},  
      success:function(data){  
        if(data.error==0)
        {
            $("#sidebar_cart").empty().append(data.cart_html);
            $("#sidebar_cart_subtotal").html("₹ "+data.sub_total);
            $(".header_min_cart_count").html(data.qty_count);
            if(opn==0){
                $("#header_min_cart").trigger("click");
            }

        }
      }
    });  
 }
 function remove_from_cart(rid)
  {
    if(rid!="")
    {
        $.ajax({  
          url:APP_URL+"cart/remove_from_cart",  
          method:"POST",  
          dataType:"JSON",
          data:{rid:rid},  
          success:function(data){  
            if(data.error==0)
            {
                get_cart_content();
                showVenusToast('success', 'Product removed from cart.');
            }
          }
        });  
    }
  }

 
// Modern Glassmorphic Toast Notification System
function showVenusToast(type, message, redirectUrl) {
    var iconClass = 'fa-info-circle';
    var bgGradient = 'background: rgba(15, 30, 22, 0.94); border: 1px solid rgba(255, 255, 255, 0.15);';
    var iconGradient = 'background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); color: #ffffff; box-shadow: 0 4px 14px rgba(59, 130, 246, 0.4);';
    var badgeTitle = 'NOTIFICATION';
    var badgeColor = '#60a5fa';
    var progressColor = 'linear-gradient(90deg, #3b82f6, #60a5fa)';

    if (type === 'warning' || type === 'error' || type === 'login') {
        iconClass = 'fa-lock';
        bgGradient = 'background: rgba(15, 28, 22, 0.96); border: 1px solid rgba(245, 158, 11, 0.35);';
        iconGradient = 'background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: #ffffff; box-shadow: 0 4px 14px rgba(245, 158, 11, 0.45);';
        badgeTitle = (type === 'login') ? 'ACCOUNT LOGIN REQUIRED' : 'NOTICE';
        badgeColor = '#fbbf24';
        progressColor = 'linear-gradient(90deg, #f59e0b, #fbbf24)';
    } else if (type === 'success') {
        iconClass = 'fa-check';
        bgGradient = 'background: rgba(12, 38, 24, 0.96); border: 1px solid rgba(16, 185, 129, 0.35);';
        iconGradient = 'background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: #ffffff; box-shadow: 0 4px 14px rgba(16, 185, 129, 0.45);';
        badgeTitle = 'SUCCESS';
        badgeColor = '#34d399';
        progressColor = 'linear-gradient(90deg, #10b981, #34d399)';
    }

    var toastId = 'toast_' + Date.now();
    var actionBtnHtml = redirectUrl 
        ? '<a href="' + redirectUrl + '" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: #ffffff; font-weight: 700; font-size: 12.5px; padding: 8px 16px; border-radius: 30px; text-decoration: none; white-space: nowrap; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.35); transition: transform 0.2s ease, box-shadow 0.2s ease;">Login Now <i class="fa fa-arrow-right" style="font-size: 11px;"></i></a>' 
        : '';

    var toastHtml = '<div id="' + toastId + '" style="pointer-events: auto; position: relative; overflow: hidden; min-width: 360px; max-width: 480px; ' + bgGradient + ' backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); color: #ffffff; padding: 16px 20px; border-radius: 16px; box-shadow: 0 20px 45px rgba(0,0,0,0.4), 0 0 20px rgba(15, 74, 41, 0.25); display: flex; align-items: center; justify-content: space-between; gap: 14px; font-family: \'Inter\', system-ui, -apple-system, sans-serif; opacity: 0; transform: translateY(-16px) scale(0.96); transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);">' +
        '<div style="display: flex; align-items: center; gap: 14px; flex: 1;">' +
            '<div style="width: 42px; height: 42px; border-radius: 50%; ' + iconGradient + ' display: flex; align-items: center; justify-content: center; font-size: 19px; flex-shrink: 0;">' +
                '<i class="fa ' + iconClass + '"></i>' +
            '</div>' +
            '<div style="flex: 1;">' +
                '<div style="font-size: 10.5px; font-weight: 700; letter-spacing: 0.8px; text-transform: uppercase; color: ' + badgeColor + '; margin-bottom: 3px;">' + badgeTitle + '</div>' +
                '<div style="font-size: 13.5px; font-weight: 500; line-height: 1.4; color: #f8fafc;">' + message + '</div>' +
            '</div>' +
        '</div>' +
        '<div style="display: flex; align-items: center; gap: 10px; flex-shrink: 0;">' +
            actionBtnHtml +
            '<button onclick="closeVenusToast(\'' + toastId + '\');" style="width: 28px; height: 28px; border-radius: 50%; background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.12); color: rgba(255,255,255,0.7); font-size: 16px; cursor: pointer; display: flex; align-items: center; justify-content: center; line-height: 1; transition: all 0.2s ease;">&times;</button>' +
        '</div>' +
        '<div id="' + toastId + '_bar" style="position: absolute; bottom: 0; left: 0; height: 3.5px; width: 100%; background: ' + progressColor + '; border-radius: 0 0 16px 16px; transition: width 4.5s linear;"></div>' +
    '</div>';

    if ($('#venus_toast_container').length === 0) {
        $('body').append('<div id="venus_toast_container" style="position: fixed; top: 28px; right: 28px; z-index: 999999; display: flex; flex-direction: column; gap: 12px; pointer-events: none;"></div>');
    }

    var $toast = $(toastHtml);
    $('#venus_toast_container').append($toast);

    setTimeout(function(){
        $toast.css({ 'opacity': '1', 'transform': 'translateY(0) scale(1)' });
        $('#' + toastId + '_bar').css({ 'width': '0%' });
    }, 50);

    setTimeout(function() {
        closeVenusToast(toastId);
    }, 4500);
}

function closeVenusToast(toastId) {
    var $el = $('#' + toastId);
    if ($el.length) {
        $el.css({ 'opacity': '0', 'transform': 'translateY(-16px) scale(0.96)' });
        setTimeout(function(){ $el.remove(); }, 350);
    }
}

 function FavoriteProducts(productid){
  var data = 'productid=' +productid;
  if (productid>0){    
    $.ajax({
      type:'POST',
      url:'<?php echo base_url(); ?>ajax/SetFavoriteProducts/',
      data:data,
      dataType: "json",
      success:function(result){
          var msg = result.msg;
          if(msg=='success')
          {
            $("#wishlist_count_span").html(result.total_pro);
            showVenusToast('success', 'Product added to your wishlist!');
          }
          else if(msg=='info'){
            showVenusToast('info', 'Product is already in your wishlist.');
          }
          else if(msg=='error'){
            showVenusToast('login', 'Please login to add products to your wishlist', '<?php echo base_url(); ?>login/');
          }else{
            showVenusToast('error', 'Something went wrong. Please try again.');
          }      
          return false;
        }
    });    
  }
}

function FavoriteProductsRemove(favoriteid){  
  var data = 'favoriteid='+favoriteid;
  if(favoriteid!=''){
    $.ajax({
      type:'POST',
      url:'<?php echo base_url(); ?>ajax/RemoveFavoriteProducts/',
      data:data,
      dataType: "json",
      success:function(result){
        var msg = result.msg;
        if(msg=='success'){
          $("#wishlist_count_span").html(result.total_pro);
          showVenusToast('success', 'Product removed from your wishlist.');
          $("#favoriteproducts"+favoriteid).remove();
        }else{
          showVenusToast('error', 'Something went wrong. Please try again.');
        }    
        return false;
      }
    });
  }else{
    showVenusToast('error', 'Something went wrong.');
  }  
}

/* ==========================================================================
   VENUS PRODUCTS 2026 MODERN ANIMATION CONTROLLER (IntersectionObserver)
   ========================================================================== */
document.addEventListener("DOMContentLoaded", function () {
    // 1. Dismiss Page Loader
    var pageLoader = document.getElementById("vp-page-loader");
    if (pageLoader) {
        setTimeout(function () {
            pageLoader.classList.add("loaded");
        }, 350);
    }

    // 2. Sticky Header Scroll Effect
    var navBar = document.querySelector(".vp-nav-bar") || document.querySelector(".desktop-header");
    if (navBar) {
        window.addEventListener("scroll", function () {
            if (window.scrollY > 30) {
                navBar.classList.add("vp-header-scrolled");
            } else {
                navBar.classList.remove("vp-header-scrolled");
            }
        }, { passive: true });
    }

    // 3. Scroll Reveal System using IntersectionObserver
    var revealElements = document.querySelectorAll("[data-reveal]");
    if ("IntersectionObserver" in window && revealElements.length > 0) {
        var revealObserver = new IntersectionObserver(function (entries, observer) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    var el = entry.target;
                    var delay = el.getAttribute("data-reveal-delay");
                    if (delay) {
                        setTimeout(function () {
                            el.classList.add("revealed");
                        }, parseInt(delay));
                    } else {
                        el.classList.add("revealed");
                    }
                    observer.unobserve(el);
                }
            });
        }, {
            threshold: 0.08,
            rootMargin: "0px 0px -30px 0px"
        });

        revealElements.forEach(function (el) {
            revealObserver.observe(el);
        });
    } else {
        revealElements.forEach(function (el) {
            el.classList.add("revealed");
        });
    }

    // 4. Animated Stat Counters
    var statElements = document.querySelectorAll(".stat-number, [data-counter]");
    if ("IntersectionObserver" in window && statElements.length > 0) {
        var statObserver = new IntersectionObserver(function (entries, observer) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    var el = entry.target;
                    var textVal = el.innerText.trim();
                    var numVal = parseInt(textVal.replace(/[^0-9]/g, ""));
                    var suffix = textVal.replace(/[0-9]/g, "");
                    if (!isNaN(numVal) && numVal > 0) {
                        var count = 0;
                        var step = Math.ceil(numVal / 40);
                        var timer = setInterval(function () {
                            count += step;
                            if (count >= numVal) {
                                count = numVal;
                                clearInterval(timer);
                            }
                            el.innerText = count + suffix;
                        }, 30);
                    }
                    observer.unobserve(el);
                }
            });
        }, { threshold: 0.3 });

        statElements.forEach(function (el) {
            statObserver.observe(el);
        });
    }

    // 5. Floating Back-to-Top Button
    if (!document.getElementById("vp-back-to-top")) {
        var btnTop = document.createElement("div");
        btnTop.id = "vp-back-to-top";
        btnTop.innerHTML = '<i class="fa fa-arrow-up"></i>';
        btnTop.title = "Back to Top";
        document.body.appendChild(btnTop);

        window.addEventListener("scroll", function () {
            if (window.scrollY > 400) {
                btnTop.classList.add("visible");
            } else {
                btnTop.classList.remove("visible");
            }
        }, { passive: true });

        btnTop.addEventListener("click", function () {
            window.scrollTo({
                top: 0,
                behavior: "smooth"
            });
        });
    }
});

</script>