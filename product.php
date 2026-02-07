<!DOCTYPE html>
<html lang="eng">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <title>Fruits Exporter in India [Fresh Fruits] | Pisum Foods</title>
    <meta name="description"
        content="Pisum Foods is a reliable Fruits exporter in India providing wide range of fresh fruits at your doorstep. Order Now!" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <!-- <link
      rel="shortcut icon"
      type="image/x-icon"
      href="<?php echo $base_url; ?>/theme-22/img/logo/fevicon.png"/> -->
    <link rel="icon" href="<?php echo $base_url; ?>/assets/img/customers/logo/<?php echo $customer_data['logo']; ?>"
        type="<?php echo $base_url; ?>/assets/img/customers/logo/<?php echo $customer_data['logo']; ?>">

    <link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightgallery/1.7.0/css/lightgallery.css" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous" />

    <!-- all css here -->
    <link rel="stylesheet" href="<?php echo $base_url; ?>/theme-22/css/main.css" />
    <link rel="stylesheet" href="<?php echo $base_url; ?>/theme-22/css/responsive.css" />
    <!--   <link rel="stylesheet" media="oriantation: landscape" href="/css/landscape.css"> -->
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-63624775-2"></script>
    <script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
        dataLayer.push(arguments);
    }
    gtag("js", new Date());

    gtag("config", "UA-63624775-2");
    </script>
</head>

<!-- add this to responsive stylesheet -->
<!-- media="print" onload="this.media='all'" -->

<body>

    <?php include('header.php'); ?>

    <div class="breadcrumb-area-listing fruits">
        <div class="container">
            <div class="breadcrumb-content">
                <h2>All Products</h2>
                <ul>
                    <li><a title="Home" href="./">home</a></li>
                    <li>All Products</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- <div id="product-list"> -->
    <div class="container">

    </div>
    <section class="mrl-80">
        <div class="container">
            <div class="section-title-furits text-center mb-80">
                <h2 id="spice-head">Our Products</h2>
            </div>
        </div>
    </section>

    <style>
    .asp-img {
        aspect-ratio: 2/2;
        width: 100%;

    }

    .shedo-card {
        box-shadow: rgba(100, 100, 111, 0.2) 0px 7px 29px 0px;
    }

    .hover-txt {
        font-weight: 600;
        color: rgba(22, 21, 21, 0.797);
    }
    </style>

    <section class="mb-5">
        <div class="container">
            <div class="row">
                <?php while ($products_data = mysqli_fetch_array($products_sql)) { ?>
                <div class="col-md-4 col-lg-3">
                    <div class="shedo-card rounded-2">
                        <img class="lazyload asp-img card-img-top"
                            data-src="<?php echo $base_url; ?>/assets/img/customers/products/<?php echo $products_data['main_img']; ?>"
                            alt="" />
                        <div class="card-body bg-dark">
                            <h4 class="hover-txt text-white text-center ">
                                <a class="name" title=""
                                    href="<?php if ($live_web == 1) {
                            echo $customer_data['live_website'];
                          } else {
                            echo $base_url . "/" . $customer_data['username'];
                          } ?>/prod_detail/<?php echo $products_data['id']; ?>"><?php echo $products_data['name']; ?></a>
                            </h4>
                        </div>
                    </div>
                </div>
                <?php } ?>



            </div>
        </div>
    </section>



    <!-- -------footer-------- -->


    <footer class="footer-area fruits-footer">
        <div class="food-footer-bottom pt-80 pb-3 black-bg-5">
            <div class="container pad-x">
                <div class="row mrl-20 justify-content-between">
                    <div class="col-md-6 col-lg-3 footer-section">
                        <div class="footer-widget">
                            <!-- <h3 class="footer-widget-title-6">Products Category</h3> -->
                            <div class="food-widget-content text-white">

                                <h6 class="text-uppercase fw-bold m-auto">
                                    <img src="<?php echo $base_url; ?>/assets/img/customers/logo/<?php echo $customer_data['logo']; ?>"
                                        class="w-75" alt="">
                                    <!-- <i class="fas fa-gem me-3"></i><?php echo $customer_data['comany_name']; ?> -->
                                </h6>
                                <p class="text-dark fw-bold">
                                    Explore our range of high-quality export and import products. Cultivate success with
                                    every shipment, expanding opportunities across international markets.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3 footer-section">
                        <div class="footer-widget">
                            <h3 class="footer-widget-title-6 text-dark fw-bold">Links</h3>
                            <div class="food-widget-content">
                                <ul class="ps-0" style="list-style: none">
                                    <li>
                                        <a class="text-dark " href="<?php if ($live_web == 1) {
                                                  echo $customer_data['live_website'];
                                                } else {
                                                  echo $base_url . "/" . $customer_data['username'];
                                                } ?>/" title="Home">
                                            <i class="fa fa-chevron-right text-dark" aria-hidden="true"></i>
                                            &nbsp; Home</a>
                                    </li>

                                    <li>
                                        <a class="text-dark " href="<?php if ($live_web == 1) {
                                                  echo $customer_data['live_website'];
                                                } else {
                                                  echo $base_url . "/" . $customer_data['username'];
                                                } ?>/about" title="About Us">
                                            <i class="fa fa-chevron-right text-dark" aria-hidden="true"></i>
                                            &nbsp; About</a>
                                    </li>

                                    <li>
                                        <a class="text-dark " href="<?php if ($live_web == 1) {
                                                  echo $customer_data['live_website'];
                                                } else {
                                                  echo $base_url . "/" . $customer_data['username'];
                                                } ?>/product" title="Products">
                                            <i class="fa fa-chevron-right text-dark" aria-hidden="true"></i>
                                            &nbsp;Products</a>
                                    </li>

                                    <li>
                                        <a class="text-dark " href="<?php if ($live_web == 1) {
                                                  echo $customer_data['live_website'];
                                                } else {
                                                  echo $base_url . "/" . $customer_data['username'];
                                                } ?>/contact" title="Contact Us">
                                            <i class="fa fa-chevron-right text-dark" aria-hidden="true"></i>
                                            &nbsp; Contact Us</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="col-md-6 col-lg-3 footer-section">
                  <div class="footer-widget">
                    <h3 class="footer-widget-title-6">Products Category</h3>
                    <div class="food-widget-content">
                      <ul class="ps-0" style="list-style: none">
                        <li>
                          <a href="./fruits.html" title="Fruits">
                            <i class="fa fa-chevron-right" aria-hidden="true"></i>
                            &nbsp; Fruits</a>
                        </li>
    
                        <li>
                          <a href="./vegetables.html" title="Vegetables">
                            <i class="fa fa-chevron-right" aria-hidden="true"></i>
                            &nbsp; Vegetables</a
                          >
                        </li>
                      </ul>
                    </div>
                  </div>
                </div> -->

                    <div class="col-md-6 col-lg-3 footer-section">
                        <div class="footer-widget">
                            <h3 class="footer-widget-title-6 text-dark fw-bold">Stay Connected</h3>
                            <div class="food-about">
                                <div class="food-about-info">
                                    <div class="food-info-wrapper">
                                        <div class="food-address">
                                            <div class="food-info-icon">
                                                <i class="fa fa-map-marker text-dark" aria-hidden="true"></i>
                                            </div>
                                            <div class="food-info-content ">
                                                <h6 class="text-dark fw-bold">Address:</h6>
                                                <p class="text-dark "><i class="fa fa-map-marker text-dark me-2"
                                                        aria-hidden="true"></i>
                                                    <?php echo $customer_data['address']; ?>
                                                </p>
                                                <p class="text-dark "><i class="fa fa-map-marker text-dark me-2"
                                                        aria-hidden="true"></i>
                                                    <?php echo $customer_data['second_address']; ?>
                                                </p>
                                            </div>
                                        </div>
                                        <div class="food-address">
                                            <div class="food-info-icon">
                                                <i class="fa fa-phone text-dark" aria-hidden="true"></i>
                                            </div>
                                            <div class="food-info-content">
                                                <h6 class="text-dark fw-bold">Phone Number:</h6>
                                                <p class="text-dark "><i class="fa fa-phone text-dark me-2"
                                                        aria-hidden="true"></i><?php echo $customer_data['business_phone']; ?>
                                                </p>
                                                <p class="text-dark "><i class="fa fa-phone text-dark me-2"
                                                        aria-hidden="true"></i><?php echo $customer_data['second_contact']; ?>
                                                </p>
                                            </div>
                                        </div>
                                        <div class="food-address">
                                            <div class="food-info-icon ">
                                                <i class="fa fa-envelope text-dark" aria-hidden="true"></i>
                                            </div>
                                            <div class="food-info-content">
                                                <h6 class="text-dark fw-bold">Email:</h6>
                                                <p class="text-dark "><i class="fa fa-envelope text-dark me-2"
                                                        aria-hidden="true"></i>
                                                    <a class="text-dark"
                                                        title="<?php echo $customer_data['business_email']; ?>"
                                                        href="mailto:<?php echo $customer_data['business_email']; ?>"><?php echo $customer_data['business_email']; ?></a>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 mt-20">
                        <div class="container">
                            <div class="d-flex justify-content-center gap-5">


                                <a class="fs-2 text-fb" title="facebook" target="_blank" rel="noopener"
                                    href="<?php echo $customer_data['facebook']; ?>">
                                    <i class="fa fa-facebook"></i>
                                </a>

                                <a class="fs-2 text-tw" title="twitter" target="_blank" rel="noopener"
                                    href="<?php echo $customer_data['twitter']; ?>">
                                    <i class="fa fa-twitter"></i>
                                </a>

                                <a class="fs-2 text-ld" title="linkedin" target="_blank" rel="noopener"
                                    href="<?php echo $customer_data['linkedin']; ?>">
                                    <i class="fa fa-linkedin"></i>
                                </a>

                                <a class="fs-2 text-ig" title="instagram" target="_blank" rel="noopener"
                                    href="<?php echo $customer_data['instagram']; ?>">
                                    <i class="fa fa-instagram"></i>
                                </a>

                                <!-- <a class=" fs-2 text-yt" title="youtube" target="_blank" rel="noopener" href="<?php echo $customer_data['youtube']; ?>" >
                              <i class="fa fa-youtube"></i> -->
                                </a>
                            </div>
                        </div>
                    </div>




                    <!-- <div class="col-md-12 mt-20">
                  <nav class="social-bar container">
                    <a class="fb text-yt text-yt" title="youtube icon" target="_blank" rel="noopener" href="https://www.youtube.com/channel/UC5J8ax1tO3F5jDPhGFql-ZQ" >
                      <i class="fa fa-youtube text-white"></i>
                    </a>
    
                    <a class="fb text-fb text-fb" title="facebook icon" target="_blank" rel="noopener" href="https://www.facebook.com/pisumfoods" >
                      <i class="fa fa-facebook"></i>
                    </a>
    
                    <a class="fb text-tw text-tw" title="twitter icon" target="_blank" rel="noopener" href="https://twitter.com/pisumfoods" >
                      <i class="fa fa-twitter"></i>
                    </a>
    
                    <a class="fb text-ld text-ld" title="linkedin icon" target="_blank" rel="noopener" href="https://www.linkedin.com/company/pisum-food-services" >
                      <i class="fa fa-linkedin"></i>
                    </a>
    
                    <a class="fb text-ig text-ig" title="instagram icon" target="_blank" rel="noopener" href="https://www.instagram.com/pisumfoods/" >
                      <i class="fa fa-instagram"></i>
                    </a>
                  </nav>
                </div> -->
                </div>
            </div>
        </div>
        <div class="food-copyright black-bg-6 ptb-10">
            <div class="text-center p-4 text-white ">© 2024 Copyright:
                <a class="text-white  fw-bold" href="#"><?php echo $customer_data['comany_name']; ?></a>
                <br />
                <br />
                <a href="<?php if ($live_web == 1) {
                    echo $customer_data['live_website'];
                  } else {
                    echo $base_url . "/" . $customer_data['username'];
                  } ?>/terms" class="text-white">Terms & Conditions</a> |
                <a href="<?php if ($live_web == 1) {
                    echo $customer_data['live_website'];
                  } else {
                    echo $base_url . "/" . $customer_data['username'];
                  } ?>/privacy" class="text-white">Privacy Policy</a> |
                <a href="<?php if ($live_web == 1) {
                    echo $customer_data['live_website'];
                  } else {
                    echo $base_url . "/" . $customer_data['username'];
                  } ?>/refund" class="text-white">Refund Policy</a> |
            </div>
        </div>
    </footer>
    <a href="https://wa.me/<?php echo $customer_data['business_whatsapp']; ?>"
        class="back-to-top row align-items-center justify-content-center"><i class="fa fa-whatsapp"></i></a>
    <a href="tel:<?php echo $customer_data['business_phone']; ?>"
        class="back-to-top_1 row align-items-center justify-content-center"><i class="fa fa-phone"></i></a>
    <style>
    .back-to-top {
        position: fixed;
        visibility: visible;
        /* opacity: 1; */
        left: 20px;
        bottom: 30px;
        z-index: 996;
        background: green;
        width: 42px;
        height: 42px;
        border-radius: 4px;
        transition: all 0.4s;
    }

    .back-to-top i {
        font-size: 24px;
        color: #fff;
        line-height: 0;
    }

    .back-to-top:hover {
        /* background: #e03a3cd1; */
        color: #fff;
    }

    .back-to-top.active {
        visibility: visible;
        opacity: 1;
    }


    .back-to-top_1 {
        position: fixed;
        visibility: visible;
        /* opacity: 1; */
        right: 20px;
        bottom: 25px;
        z-index: 996;
        background: skyblue;
        width: 42px;
        height: 42px;
        border-radius: 4px;
        transition: all 0.4s;
    }

    .back-to-top_1 i {
        font-size: 24px;
        color: #fff;
        line-height: 0;
    }

    .back-to-top_1:hover {
        /* background: #e03a3cd1; */
        color: #fff;
    }

    .back-to-top_1.active {
        visibility: visible;
        opacity: 1;
    }
    </style>
    <!-- <script src="/js/vendor/jquery-1.12.0.min.js"></script> -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="<?php echo $base_url; ?>/theme-22/js/popper.js"></script>
    <script src="<?php echo $base_url; ?>/theme-22/js/bootstrap.min.js"></script>
    <script src="<?php echo $base_url; ?>/theme-22/js/lazysizes.min.js"></script>
    <script src="<?php echo $base_url; ?>/theme-22/js/owl.carousel.min.js"></script>
    <script src="<?php echo $base_url; ?>/theme-22/js/plugins.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightgallery/1.7.0/js/lightgallery-all.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.1/jquery.validate.min.js"
        integrity="sha256-sPB0F50YUDK0otDnsfNHawYmA5M0pjjUf4TvRJkGFrI=" crossorigin="anonymous"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/list.js/1.5.0/list.min.js"></script>
    <script src="<?php echo $base_url; ?>/theme-22/js/validator.js"></script>

    <!-- aws email service -->
    <!-- <script src="/js/contact-form-api.js"></script> -->

    <!-- formspree email service -->
    <!-- <script src="./js/formspree-api-contact.js"></script>
      <script src="./js/formspree-api-supplier.js"></script> -->
    <script async src="<?php echo $base_url; ?>/theme-22/js/search-product.js"></script>
    <script src="<?php echo $base_url; ?>/theme-22/js/main.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>


    <!-- kwes email service -->
    <script src="https://kwes.io/v2/kwes-script.js" defer></script>
</body>

</html>