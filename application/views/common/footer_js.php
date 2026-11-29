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
        set_search_value_mobile();
    }
});

function add_to_cart(product_id,product_weight_id,qty,cart_row_id,p_flag)
{
    var qty_val = $('#quantity_'+cart_row_id).val();
    if(qty_val > 0)
    {
        qty = qty_val;
    }

    $.ajax({  
        url:APP_URL+"ajax/add_to_cart",  
        method:"POST",  
        data:{product_id:product_id,product_weight_id:product_weight_id,qty:qty,cart_row_id:cart_row_id,p_flag:p_flag},  
        success:function(data){  
            var d = JSON.parse(data);
            if(d['error'] == 0)
            {
                get_cart_data();
                swal.fire(
                {
                    icon: 'success',
                    title: 'Added!',
                    text: d['msg'],
                    showConfirmButton: false,
                    timer: 1500
                })
            }
            else
            {
                swal.fire(
                {
                    icon: 'error',
                    title: 'Oops!',
                    text: d['msg'],
                    showConfirmButton: false,
                    timer: 1500
                })
            }
        }
    });  
}

function get_cart_data()
{
    $.ajax({  
        url:APP_URL+"ajax/get_cart_data",  
        method:"POST",  
        data:{},  
        success:function(data){  
            $('#mini_cart_data').html(data);
            var cnt = $('.header_min_cart_count').first().text();
            $('.header_min_cart_count').text(cnt);
            /* update bottom nav badge too */
            $('.vp-bottom-nav-badge').text(cnt);
        }
    });  
}

function remove_from_cart(cart_row_id)
{
    $.ajax({  
        url:APP_URL+"ajax/remove_from_cart",  
        method:"POST",  
        data:{cart_row_id:cart_row_id},  
        success:function(data){  
            get_cart_data();
        }
    });  
}

function update_cart(cart_row_id)
{
    var qty = $('#cart_qty_'+cart_row_id).val();
    $.ajax({  
        url:APP_URL+"ajax/update_cart",  
        method:"POST",  
        data:{cart_row_id:cart_row_id,qty:qty},  
        success:function(data){  
            get_cart_data();
            window.location.reload();
        }
    });  
}

function add_wishlist(product_id)
{
    $.ajax({  
        url:APP_URL+"ajax/add_wishlist",  
        method:"POST",  
        data:{product_id:product_id},  
        success:function(data){  
            var d = JSON.parse(data);
            $('#wishlist_count_span').text(d['wishlist_count']);
            swal.fire({
                icon: d['error'] == 0 ? 'success' : 'info',
                title: d['error'] == 0 ? 'Added!' : 'Note',
                text: d['msg'],
                showConfirmButton: false,
                timer: 1500
            });
        }
    });  
}

function get_product_quick_view(product_id,product_slug)
{
    $.ajax({
        url:APP_URL+"ajax/get_product_quick_view",
        method:"POST",
        data:{product_id:product_id,product_slug:product_slug},
        success:function(data){
            $('#quick_view_data').html(data);
            $('#quick_view_modal').modal('show');
        }
    });
}

function get_product_weight_price(product_id,product_weight_id,row_id)
{
    $.ajax({
        url:APP_URL+"ajax/get_product_weight_price",
        method:"POST",
        data:{product_id:product_id,product_weight_id:product_weight_id,row_id:row_id},
        success:function(data){
            var d = JSON.parse(data);
            if(d['error'] == 0){
                $('#price_show_'+row_id).html(d['price_html']);
            }
        }
    });
}

function submit_rating(product_id)
{
    var name    = $('#rating_name').val();
    var email   = $('#rating_email').val();
    var comment = $('#rating_comment').val();
    var rating  = $('input[name="rating"]:checked').val();
    $.ajax({
        url:APP_URL+"ajax/submit_rating",
        method:"POST",
        data:{product_id:product_id,name:name,email:email,comment:comment,rating:rating},
        success:function(data){
            var d = JSON.parse(data);
            swal.fire({
                icon: d['error'] == 0 ? 'success' : 'error',
                title: d['error'] == 0 ? 'Thank You!' : 'Oops!',
                text: d['msg'],
                showConfirmButton: false,
                timer: 2000
            });
            if(d['error'] == 0){
                $('#rating_name').val('');
                $('#rating_email').val('');
                $('#rating_comment').val('');
                $('input[name="rating"]').prop('checked',false);
            }
        }
    });
}

/* ---- Page loader hide ---- */
(function(){
    function hideLoader(){
        var loader = document.getElementById('vp-page-loader');
        if(loader){
            loader.classList.add('loaded');
            loader.classList.add('vp-loader-hidden');
            setTimeout(function(){ loader.style.display = 'none'; }, 550);
        }
    }
    if(document.readyState === 'complete'){
        hideLoader();
    } else {
        window.addEventListener('load', hideLoader);
        setTimeout(hideLoader, 2000);
    }
})();

/* ---- Global Scroll Reveal System ([data-reveal]) & Sticky Header ---- */
(function(){
    function revealElement(el){
        if(!el || el.classList.contains('revealed')) return;
        var delay = parseInt(el.getAttribute('data-reveal-delay') || '0', 10);
        if(delay > 0){
            setTimeout(function(){ el.classList.add('revealed'); }, delay);
        } else {
            el.classList.add('revealed');
        }
    }

    function initReveal(){
        var els = document.querySelectorAll('[data-reveal]');
        if(!els.length) return;

        if('IntersectionObserver' in window){
            var observer = new IntersectionObserver(function(entries){
                entries.forEach(function(entry){
                    if(entry.isIntersecting){
                        revealElement(entry.target);
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.05, rootMargin: '0px 0px -20px 0px' });

            els.forEach(function(el){
                var rect = el.getBoundingClientRect();
                if(rect.top < window.innerHeight && rect.bottom > 0){
                    revealElement(el);
                } else {
                    observer.observe(el);
                }
            });
        } else {
            els.forEach(revealElement);
        }

        /* Scroll fallback in case any element is missed */
        window.addEventListener('scroll', function(){
            var vh = window.innerHeight || document.documentElement.clientHeight;
            document.querySelectorAll('[data-reveal]:not(.revealed)').forEach(function(el){
                var rect = el.getBoundingClientRect();
                if(rect.top <= vh - 10){
                    revealElement(el);
                }
            });
        }, { passive: true });
    }

    if(document.readyState === 'loading'){
        document.addEventListener('DOMContentLoaded', initReveal);
    } else {
        initReveal();
    }

    /* Sticky glassmorphism header on scroll */
    window.addEventListener('scroll', function(){
        var nav = document.querySelector('.vp-nav-bar');
        var desktopHeader = document.querySelector('.desktop-header');
        if(window.scrollY > 120){
            if(nav) nav.classList.add('vp-header-scrolled');
            if(desktopHeader) desktopHeader.classList.add('vp-header-scrolled');
        } else {
            if(nav) nav.classList.remove('vp-header-scrolled');
            if(desktopHeader) desktopHeader.classList.remove('vp-header-scrolled');
        }
    }, { passive: true });
})();

/* ---- Scroll to top (custom) ---- */
$(document).ready(function(){
    var btnTop = document.getElementById('vp-scroll-top-btn');
    if(!btnTop){
        btnTop = document.createElement('button');
        btnTop.id = 'vp-scroll-top-btn';
        btnTop.innerHTML = '<i class="fa fa-angle-up"></i>';
        btnTop.style.cssText = 'display:none;position:fixed;bottom:72px;right:14px;z-index:850;width:38px;height:38px;border-radius:50%;background:#0f4a29;color:#fff;border:none;cursor:pointer;font-size:16px;box-shadow:0 4px 12px rgba(15,74,41,0.25);';
        document.body.appendChild(btnTop);
    }
    window.addEventListener('scroll', function(){
        btnTop.style.display = window.scrollY > 300 ? 'flex' : 'none';
        btnTop.style.alignItems = 'center';
        btnTop.style.justifyContent = 'center';
    }, {passive:true});
    btnTop.addEventListener('click', function(){
        window.scrollTo({top:0, behavior:'smooth'});
    });
});

</script>

<!-- =====================================================
     MOBILE RESPONSIVE JAVASCRIPT
     ===================================================== -->
<script type="text/javascript">
(function(){
    /* ---- Slide-out Side Menu ---- */
    var sideMenu = document.getElementById('moible-menu');
    if (sideMenu && sideMenu.parentElement !== document.body) {
        document.body.appendChild(sideMenu);
    }

    var hasGlobalOverlay = !!document.querySelector('.global-overlay');
    if (!hasGlobalOverlay && !document.getElementById('vp-mob-overlay')) {
        var ov = document.createElement('div');
        ov.id = 'vp-mob-overlay';
        ov.className = 'mobile-menu-overlay';
        document.body.appendChild(ov);
    }

    var overlay  = document.getElementById('vp-mob-overlay');
    var closeBtn = document.querySelector('.side-close-icon');

    function closeMenu() {
        if (sideMenu) sideMenu.classList.remove('open');
        if (overlay)  overlay.classList.remove('show');
        document.body.classList.remove('sidebar-open');
        document.body.style.overflow = '';
    }

    if (sideMenu && overlay) {
        var menuObserver = new MutationObserver(function(){
            if (sideMenu.classList.contains('open')) {
                overlay.classList.add('show');
                document.body.style.overflow = 'hidden';
            } else {
                overlay.classList.remove('show');
                document.body.style.overflow = '';
            }
        });
        menuObserver.observe(sideMenu, { attributes: true, attributeFilter: ['class'] });
    }

    if (closeBtn) closeBtn.addEventListener('click', function(e){ e.preventDefault(); closeMenu(); });
    if (overlay)  overlay.addEventListener('click', closeMenu);

    /* ---- Mobile Search Popup ---- */
    var searchBtn   = document.querySelector('.mobile-search-popup');
    var searchWrap  = document.querySelector('.popup-search-wrapper');
    var searchClose = document.querySelector('.search-close-button');

    if (searchBtn && searchWrap) {
        searchBtn.addEventListener('click', function(e){
            e.preventDefault();
            searchWrap.classList.add('active');
        });
    }
    if (searchClose && searchWrap) {
        searchClose.addEventListener('click', function(){
            searchWrap.classList.remove('active');
        });
    }

    /* ---- Mobile Filter Toggle (Product Listing) ---- */
    var filterBtn = document.querySelector('.vp-mobile-filter-toggle');
    if (filterBtn) {
        filterBtn.addEventListener('click', function(){
            var col = document.querySelector('.vp-sidebar-collapsible');
            if (col) col.classList.toggle('open');
            var isOpen = col && col.classList.contains('open');
            filterBtn.innerHTML = isOpen
                ? '<i class="fa fa-times"></i> Hide Filters'
                : '<i class="fa fa-sliders"></i> Show Filters';
        });
    }

    /* ---- Mobile Bottom Navigation Bar ---- */
    if (window.innerWidth <= 991 && !document.getElementById('vp-mobile-bottom-nav')) {
        var cartCount = 0;
        var cartEl = document.querySelector('.header_min_cart_count');
        if (cartEl) cartCount = parseInt(cartEl.textContent) || 0;

        var curUrl = window.location.href;
        function isActive(kw){ return curUrl.indexOf(kw) > -1; }

        var homeActive    = !isActive('/products') && !isActive('/our-products') && !isActive('/login') && !isActive('/dashboard') && !isActive('/cart') ? ' active' : '';
        var shopActive    = (isActive('/products') || isActive('/our-products')) ? ' active' : '';
        var accountActive = (isActive('/login') || isActive('/dashboard')) ? ' active' : '';

        var badgeHtml = cartCount > 0
            ? '<span class="vp-bottom-nav-badge header_min_cart_count">' + cartCount + '</span>'
            : '<span class="vp-bottom-nav-badge header_min_cart_count" style="display:none">0</span>';

        var navHtml = '<nav id="vp-mobile-bottom-nav" class="vp-mobile-bottom-nav">'
            + '<a href="<?php echo base_url(); ?>" class="vp-bottom-nav-item' + homeActive + '">'
            +   '<i class="fa fa-home"></i><span>Home</span>'
            + '</a>'
            + '<a href="<?php echo base_url(); ?>our-products" class="vp-bottom-nav-item' + shopActive + '">'
            +   '<i class="fa fa-th-large"></i><span>Shop</span>'
            + '</a>'
            + '<a href="#miniCart" class="vp-bottom-nav-item toolbar-btn" id="header_min_cart_link_mob">'
            +   '<i class="fa fa-shopping-basket"></i>'
            +   badgeHtml
            +   '<span>Cart</span>'
            + '</a>'
            + '<a href="<?php echo base_url(); ?>login" class="vp-bottom-nav-item' + accountActive + '">'
            +   '<i class="fa fa-user-o"></i><span>Account</span>'
            + '</a>'
            + '</nav>';

        document.body.insertAdjacentHTML('beforeend', navHtml);
    }
})();
</script>
