 <header>
     <div class="header-bottom wrapper-padding-2 res-header-sm sticker fruits-choose-area  furits-header">
         <div class="container-fluid">
             <div class="header-bottom-wrapper align-items-center">
                 <div class="pisum-logo ">
                     <a href="/" title="logo">
                         <img class=""
                             src="<?php echo (isset($customer_data['logo']) && strpos($customer_data['logo'], '/') !== false) ? $base_url . '/' . $customer_data['logo'] : $base_url . '/assets/img/customers/logo/' . $customer_data['logo']; ?>"
                             alt="Logo" style="height:130px;">
                     </a>
                 </div>
                 <!-- <div id="google_translate_element"></div> -->
                 <div class="menu-style-2 handicraft-menu menu-hover">
                     <nav>
                         <ul class="mb-0">
                             <?php
                                $current_page = basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
                                $base_link = ($live_web == 1 && !empty($customer_data['live_website'])) ? $customer_data['live_website'] : rtrim($base_url . '/' . ($customer_data['username'] ?? ''), '/');
                                if ($base_link === $base_url . '/') $base_link = $base_url;
                                ?>

                             <li><a class="<?= ($current_page == '' || $current_page == 'index.php') ? 'current' : ''; ?>"
                                     href="<?= $base_link; ?>/" title="Home">Home</a></li>

                             <li><a class="<?= ($current_page == 'about') ? 'current' : ''; ?>"
                                     href="<?= $base_link; ?>/about" title="About Us">About Us</a></li>

                             <li>
                                 <a href="javascript:void(0);">Products</a>
                                 <img src="<?= $base_url . (isset($theme_uri) ? $theme_uri : '/theme-22'); ?>/img/icon-img/drop.png" alt="products">
                                 <ul class="single-dropdown">
                                     <li><a class="<?= ($current_page == 'product') ? 'current' : ''; ?>"
                                             href="<?= $base_link; ?>/product">All Products</a></li>

                                     <?php foreach (function_exists('as_rows') ? as_rows($product_cat_sql) : (is_array($product_cat_sql) ? $product_cat_sql : []) as $cat_data) { ?>
                                     <li><a class="dropdown-item <?= ($current_page == 'product_cat/' . $cat_data['id']) ? 'current' : ''; ?>"
                                             href="<?= $base_link; ?>/product_cat/<?= $cat_data['id']; ?>"><?= $cat_data['name']; ?></a>
                                     </li>
                                     <?php } ?>
                                 </ul>
                             </li>

                             <li><a class="<?= ($current_page == 'contact') ? 'current' : ''; ?>"
                                     href="<?= $base_link; ?>/contact" title="Contact Us">Contact Us</a></li>
                         </ul>

                     </nav>
                 </div>
             </div>
             <div class="row">
                 <div
                     class="mobile-menu-area handicraft-menu d-md-block col-md-12 col-lg-12 col-12 d-lg-none d-xl-none">
                     <div class="mobile-menu">
                         <nav id="mobile-menu-active">
                             <ul class="menu-overflow">


                                 <li><a href="<?php if ($live_web == 1) {
                                                    echo $customer_data['live_website'];
                                                } else {
                                                    echo $base_url . "/" . $customer_data['username'];
                                                } ?>/" title="Home">Home</a></li>



                                 <li><a href="<?php if ($live_web == 1) {
                                                    echo $customer_data['live_website'];
                                                } else {
                                                    echo $base_url . "/" . $customer_data['username'];
                                                } ?>/about" title="About Us">About Us</a></li>



                                 <li><a href="javascript:void(0);">Products</a>
                                     <ul>

                                         <li><a href="<?php if ($live_web == 1) {
                                                            echo $customer_data['live_website'];
                                                        } else {
                                                            echo $base_url . "/" . $customer_data['username'];
                                                        } ?>/product">All
                                                 Products</a></li>

                                         <!--<li><a href="./fruits.html">Fruits</a></li>-->

                                         <!--<li><a href="./vegetables.html">Vegetables</a></li>-->

                                         <?php foreach (function_exists('as_rows') ? as_rows($product_cat_sql) : (is_array($product_cat_sql) ? $product_cat_sql : []) as $cat_data) { ?>
                                         <li><a class="dropdown-item"
                                                 href="<?php if ($live_web == 1) {
                                                                echo $customer_data['live_website'];
                                                            } else {
                                                                echo $base_url . "/" . ($customer_data['username'] ?? '');
                                                            } ?>/product_cat/<?php echo $cat_data['id']; ?>"><?php echo $cat_data['name']; ?></a>
                                         </li>
                                         <?php } ?>



                                     </ul>
                                 </li>



                                 <!-- <li><a href="/certificates/" title="Certificates">Certificates</a></li> -->



                                 <!-- <li style="display: none;"></li> -->



                                 <!-- <li><a href="" title="Become Supplier">Become Supplier</a></li> -->



                                 <!-- <li><a href="/blog" title="Blogs">Blogs</a></li> -->



                                 <!-- <li><a href="/careers/" title="Careers">Careers</a></li> -->



                                 <li><a href="<?php if ($live_web == 1) {
                                                    echo $customer_data['live_website'];
                                                } else {
                                                    echo $base_url . "/" . $customer_data['username'];
                                                } ?>/contact" title="Contact Us">Contact Us</a></li>


                             </ul>
                         </nav>

                     </div>
                 </div>
             </div>
         </div>
     </div>
     <div id="google_translate_element" style="position: fixed; bottom: 0; right: 20px; z-index: 100; "></div>

 </header>

 <!-- <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'en'
            }, 'google_translate_element');
        }
    </script> -->

 <script type="text/javascript">
function googleTranslateElementInit() {

    new google.translate.TranslateElement({
        pageLanguage: 'en',
        layout: google.translate.TranslateElement.InlineLayout.SIMPLE
    }, 'google_translate_element');
}
 </script>

 <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit">
 </script>