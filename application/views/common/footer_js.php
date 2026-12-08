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

function vpShowCartToast(title, msg, isError)
{
    var existing = document.getElementById('vp-cart-toast');
    if (existing) existing.remove();

    if (!document.getElementById('vp-cart-toast-style')) {
        var st = document.createElement('style');
        st.id = 'vp-cart-toast-style';
        st.textContent = ''
            + '#vp-cart-toast{position:fixed;top:24px;right:24px;z-index:99999;min-width:290px;max-width:360px;background:#ffffff;border-radius:14px;box-shadow:0 14px 36px rgba(15,74,41,0.22);border:1.5px solid #0f4a29;overflow:hidden;animation:vpToastIn 0.35s cubic-bezier(0.16,1,0.3,1);font-family:"Inter",sans-serif;}'
            + '#vp-cart-toast.vp-toast-err{border-color:#dc2626;}'
            + '.vp-toast-body{display:flex;align-items:center;gap:12px;padding:14px 16px;}'
            + '.vp-toast-icon{width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,#0f4a29,#186e3c);color:#fff;display:flex;align-items:center;justify-content:center;font-size:17px;flex-shrink:0;}'
            + '.vp-toast-err .vp-toast-icon{background:#dc2626;}'
            + '.vp-toast-title{font-size:14px;font-weight:700;color:#0f172a;margin:0 0 2px 0;}'
            + '.vp-toast-msg{font-size:12.5px;color:#475569;margin:0;}'
            + '.vp-toast-bar{height:3px;background:linear-gradient(90deg,#0f4a29,#f59e0b);width:100%;animation:vpToastBar 2.6s linear forwards;}'
            + '.vp-toast-err .vp-toast-bar{background:#dc2626;}'
            + '@keyframes vpToastIn{from{opacity:0;transform:translateX(40px) scale(0.96);}to{opacity:1;transform:translateX(0) scale(1);}}'
            + '@keyframes vpToastBar{from{width:100%;}to{width:0%;}}'
            + '@media(max-width:575px){#vp-cart-toast{top:14px;right:12px;left:12px;max-width:none;}}';
        document.head.appendChild(st);
    }

    var toast = document.createElement('div');
    toast.id = 'vp-cart-toast';
    if (isError) toast.className = 'vp-toast-err';
    toast.innerHTML = '<div class="vp-toast-body">'
        + '<div class="vp-toast-icon"><i class="fa ' + (isError ? 'fa-times' : 'fa-check') + '"></i></div>'
        + '<div><div class="vp-toast-title">' + title + '</div><div class="vp-toast-msg">' + msg + '</div></div>'
        + '</div><div class="vp-toast-bar"></div>';
    document.body.appendChild(toast);

    setTimeout(function(){
        if (toast && toast.parentNode) {
            toast.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(30px)';
            setTimeout(function(){ if (toast.parentNode) toast.remove(); }, 300);
        }
    }, 2600);
}

function add_to_cart(pid, qty_override, variation)
{
    var qty = qty_override ? qty_override : ($('#qty_btn_' + pid).val() || $('#quantity_' + pid).val() || 1);
    qty = parseInt(qty, 10);
    if (!qty || qty <= 0) { qty = 1; }

    $.ajax({  
        url: APP_URL + "cart/add_to_cart",  
        method: "POST",  
        data: { pid: pid, qty: qty, variation: variation || '' },  
        success: function(data){  
            var d = typeof data === 'string' ? JSON.parse(data) : data;
            if(d && d['error'] == 0)
            {
                if (typeof get_cart_data === 'function') { get_cart_data(); }
                vpShowCartToast('Added to Cart!', 'Product added to your cart successfully.', false);
            }
            else if(d && d['error'] == 2)
            {
                vpShowCartToast('Already in Cart!', d['msg'] || 'This product is already in your cart.', true);
            }
            else
            {
                vpShowCartToast('Oops!', 'Could not add product to cart.', true);
            }
        }
    });  
}

function get_cart_data()
{
    $.ajax({  
        url: APP_URL + "cart/get_cart_content",  
        method: "POST",  
        data: {},  
        success: function(data){  
            var d = typeof data === 'string' ? JSON.parse(data) : data;
            if (d && d.error == 0) {
                $('#mini_cart_data').html(d.cart_html || '');
                $('.minicart-list').html(d.cart_html || '');
                var formattedTotal = (d.sub_total !== undefined && d.sub_total !== null && d.sub_total !== '' && d.sub_total != 0) ? d.sub_total : '0.00';
                $('#sidebar_cart_subtotal').text('₹ ' + formattedTotal);
                $('.cart_sub_total').text(formattedTotal);
                var cnt = parseInt(d.qty_count, 10) || 0;
                $('.header_min_cart_count').text(cnt);
                if (cnt > 0) {
                    $('.vp-bottom-nav-badge').text(cnt).show();
                } else {
                    $('.vp-bottom-nav-badge').text(0).hide();
                }
            }
        }
    });  
}

function remove_from_cart(cart_row_id)
{
    $.ajax({  
        url: APP_URL + "cart/remove_from_cart",  
        method: "POST",  
        data: { rid: cart_row_id },  
        success: function(data){  
            get_cart_data();
        }
    });  
}

function update_cart(cart_row_id)
{
    var qty = $('#cart_qty_' + cart_row_id).val();
    $.ajax({  
        url: APP_URL + "cart/update_to_cart",  
        method: "POST",  
        data: { rowid: cart_row_id, qty: qty },  
        success: function(data){  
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
            + '<a href="#miniCart" class="vp-bottom-nav-item toolbar-btn" id="header_min_cart_link_mob" onclick="if(typeof jQuery!==\'undefined\'){jQuery(\'#header_min_cart\').trigger(\'click\');} return false;">'
            +   '<i class="fa fa-shopping-basket"></i>'
            +   badgeHtml
            +   '<span>Cart</span>'
            + '</a>'
            + '<a href="<?php echo is_login_user_front() ? base_url()."dashboard" : base_url()."login"; ?>" class="vp-bottom-nav-item' + accountActive + '">'
            +   '<i class="fa fa-user-o"></i><span>Account</span>'
            + '</a>'
            + '</nav>';

        document.body.insertAdjacentHTML('beforeend', navHtml);
    }
})();
</script>

<!-- =====================================================
     LIVE SEARCH SUGGESTIONS AUTOCOMPLETE
     ===================================================== -->
<script type="text/javascript">
(function(){
    function initSearchAutocomplete(inputId, boxId) {
        var inp = document.getElementById(inputId);
        var box = document.getElementById(boxId);
        if (!inp || !box) return;

        var timer = null;

        function escapeHtml(str) {
            return String(str).replace(/[&<>"']/g, function(m){
                return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m];
            });
        }

        function fetchSuggestions(q) {
            if (typeof jQuery === 'undefined') return;
            jQuery.ajax({
                url: APP_URL + 'ajax/search_suggestions',
                method: 'GET',
                dataType: 'json',
                data: { q: q },
                success: function(items) {
                    if (!items || !items.length) {
                        box.innerHTML = '<div class="vp-sugg-empty">No products found for "' + escapeHtml(q) + '"</div>';
                        box.classList.add('show');
                        return;
                    }
                    var html = '';
                    items.forEach(function(item){
                        html += '<a href="' + item.url + '" class="vp-sugg-item">'
                            + '<img src="' + item.image + '" alt="' + escapeHtml(item.name) + '">'
                            + '<div class="vp-sugg-info">'
                            +   '<div class="vp-sugg-name">' + escapeHtml(item.name) + '</div>'
                            +   '<div class="vp-sugg-cat">' + escapeHtml(item.category) + '</div>'
                            + '</div>'
                            + (item.price ? '<div class="vp-sugg-price">₹' + escapeHtml(item.price) + '</div>' : '')
                            + '</a>';
                    });
                    box.innerHTML = html;
                    box.classList.add('show');
                }
            });
        }

        inp.addEventListener('input', function(){
            var q = inp.value.trim();
            clearTimeout(timer);
            if (q.length < 2) {
                box.classList.remove('show');
                box.innerHTML = '';
                return;
            }
            timer = setTimeout(function(){ fetchSuggestions(q); }, 250);
        });

        inp.addEventListener('focus', function(){
            if (inp.value.trim().length >= 2 && box.innerHTML !== '') {
                box.classList.add('show');
            }
        });

        document.addEventListener('click', function(e){
            if (!inp.contains(e.target) && !box.contains(e.target)) {
                box.classList.remove('show');
            }
        });
    }

    initSearchAutocomplete('txt_search', 'vp-search-suggestions');
    initSearchAutocomplete('txt_search_mob', 'vp-search-suggestions-mob');
})();
</script>
