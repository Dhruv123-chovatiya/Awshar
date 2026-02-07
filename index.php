<?php require_once __DIR__ . '/config.php'; ?>
<!doctype html>
<html lang="eng">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title><?php echo $customer_data['comany_name']; ?></title>
    <meta name="description"
        content="Looking for food exporter in India? Pisum Foods, a global food export & import company in India, exports Spices, Fruits, Vegetables and other food products.">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- <link rel="shortcut icon" type="image/x-icon" href="<?php echo $base_url . (isset($theme_uri) ? $theme_uri : '/theme-22'); ?>/img/logo/fevicon.png"> -->
    <link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightgallery/1.7.0/css/lightgallery.css" />
    <!-- all css here -->
    <link rel="stylesheet" href="<?php echo $base_url . (isset($theme_uri) ? $theme_uri : '/theme-22'); ?>/css/main.css">
    <link rel="stylesheet" href="<?php echo $base_url . (isset($theme_uri) ? $theme_uri : '/theme-22'); ?>/css/responsive.css">

    <link rel="icon" href="<?php echo (isset($customer_data['logo']) && strpos($customer_data['logo'], '/') !== false) ? $base_url . '/' . $customer_data['logo'] : $base_url . '/assets/img/customers/logo/' . $customer_data['logo']; ?>"
        type="image/png">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">


    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/icofont@1.0.0/dist/icofont.min.css">

    <!--   <link rel="stylesheet" media="oriantation: landscape" href="/css/landscape.css"> -->
    <!-- Global site tag (gtag.js) - Google Analytics -->




</head>

<!-- add this to responsive stylesheet -->
<!-- media="print" onload="this.media='all'" -->

<body>

    <?php include('header.php'); ?>


    <section class="slider-area">
        <div class="owl-carousel owl-theme banner-slider">
            <?php foreach (as_rows($slider_sql ?? []) as $slider_data) { ?>

            <div class="owl-slide d-flex align-items-center cover"
                style="background-image: url(<?php echo function_exists('theme_img') ? theme_img($slider_data['img_link'], 'slider') : ($base_url . '/' . $slider_data['img_link']); ?>);">
                <div class="container">
                    <div class="text-center text-white main-home-heading">
                        <h1><?php echo $slider_data['name']; ?></h1>
                        <!--<h3 class="text-white">We export food including raw vegetables, fruits, spices & many more</h3>-->
                    </div>
                </div>
            </div>

            <?php } ?>

            <!--  <div class="owl-slide d-flex align-items-center cover" style="background-image: url(<?php echo $base_url; ?>/img/banner/slider-2.jpg);">-->
            <!--      <div class="container">-->
            <!--          <div class="text-center text-white main-home-heading">-->
            <!-- <h1>Global Quality Food Exporter From India</h1>
          <h3 class="text-white">We export food including raw vegetables, fruits, spices & many more</h3> -->
            <!--          </div>-->
            <!--      </div>-->
            <!--  </div>-->

            <!--    <div class="owl-slide d-flex align-items-center cover" style="background-image: url(<?php echo $base_url . (isset($theme_uri) ? $theme_uri : '/theme-22'); ?>/img/banner/slider-3.jpg);">-->
            <!--        <div class="container">-->
            <!-- <div class="text-center text-white main-home-heading">
        <h1>Global Quality Food Exporter From India</h1>-->
            <!--  <h3 class="text-white">We export food including raw vegetables, fruits, spices & many more</h3>-->
            <!--</div> -->
            <!--        </div>-->
            <!--    </div>-->
        </div>
    </section>

    <!-- <a href="//profiles.dunsregistered.com/DunsRegisteredProfileAnywhere.aspx?key1=3150623&PaArea=email"  target="popup"
  onclick="window.open('//profiles.dunsregistered.com/DunsRegisteredProfileAnywhere.aspx?key1=3150623&PaArea=email','popup','width=800,height=800'); return false;"> >
    <img class="sticky" src="img/logo/drs_logo.png" alt="drs_logo">
</a>
 -->

    <!-- <span>
  <a href="//profiles.dunsregistered.com/DunsRegisteredProfileAnywhere.aspx?key1=3150623&PaArea=email"  target="popup"
  onclick="window.open('//profiles.dunsregistered.com/DunsRegisteredProfileAnywhere.aspx?key1=3150623&PaArea=email','popup','width=1000,height=1000'); return false;">
  <img class="sticky" src="img/logo/drs_logo.png" alt="drs_logo">
  <img class="sticky1" src="img/logo/click1.png" alt="drs_logo">
  </a>
</span> -->

    <!-- <section class="pb-105 mrl-80">
        <div class="container">
            <div class="section-title-furits text-center mb-80">
                <img class="lazyload" data-src="img/icon-img/49.png" alt="leaf-heading">
                <h2>Pisum - Global Food Importers & Exporters</h2>
            </div>
            <p class="text-dark text-justify">“As the ‘land of spices’, India exports tons of various kinds of food. In fact, food export from India is a major source of revenue. To help your products reach to even the farthest corners of the world, Pisum Foods offers you various types
                of food export as well as spices export from India. Being among the leading food export companies in India, we ensure our services conform to international quality standards.”</p>
        </div>
    </section> -->

    <section class="fruits-choose-area pt-5">
        <div class="container">
            <div class="row choose-row">
                <div class="">
                    <div class="fruits-choose-wrapper-all">
                        <div class="fruits-choose-title">
                            <h2>WHY CHOOSE US ?</h2>
                        </div>
                        <section class="pb-5">
                            <div class="">
                                <div class="flex flex-row  my-5 flex-row">
                                    <div
                                        class="row d-flex max-md:flex-col max-md:gap-0 jse mx-auto lg:align-items-center">
                                        <!-- -------BOX1------- -->
                                        <?php foreach (as_rows($whyus_sql ?? []) as $whyus_data) { ?>
                                        <div class="col-md-6 col-xl-4 flex flex-col gy-3 max-md:ml-0 "
                                            data-aos="flip-down" data-aos-duration="1500">

                                            <div
                                                class="rounded hover-card flex flex-col grow p-8 justify-center items-center py-3 text-center bg-white rounded-xl hover-effect h-100 ">
                                                <div
                                                    class="text-base font-bold fs-20 mt-2  leading-6 text-c whitespace-nowrap">
                                                    <img src="<?php echo function_exists('theme_img') ? theme_img($whyus_data['img_link']) : ($base_url . '/' . $whyus_data['img_link']); ?>"
                                                        class="asp2 hover-image py-2 " alt="">
                                                    <h2 class="hover-text w-80"><?php echo $whyus_data['heading']; ?>
                                                    </h2>
                                                </div>
                                                <p
                                                    class="self-stretch mt-2 w-75 mx-auto text-center text-sm font-medium leading-6 text-neutral-500 fs-15 text-justify">
                                                    <?php echo $whyus_data['content']; ?>
                                                </p>
                                            </div>
                                        </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="section-title-furits text-center mb-50">
            <img class="lazyload" data-src="<?php echo $base_url; ?>/img/icon-img/49.png" alt="">
            <h2>About-Us</h2>
        </div>
        <?php foreach (as_rows($about_sql ?? []) as $about_data) { ?>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="story-img ">
                        <img class="lazyload rounded h-50"
                            data-src="<?php echo function_exists('theme_img') ? theme_img($about_data['img_link'], 'about') : ($base_url . '/' . $about_data['img_link']); ?>"
                            alt="strawberry image" />
                    </div>
                </div>
                <div class="col-lg-6 mt-30">
                    <div class="story-details pl-50">
                        <div class="story-details-top">
                            <h3 class="mb-2"><?php echo $about_data['heading']; ?></h3>
                        </div>
                        <div class="story-details-bottom">
                            <p class="">
                                <?php echo $about_data['content']; ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php } ?>
    </section>


    <section class="product-style-area pb-5">
        <div class="container-fluid">
            <div class="section-title-furits text-center mb-80 ">
                <img class="lazyload" data-src="<?php echo $base_url . (isset($theme_uri) ? $theme_uri : '/theme-22'); ?>/img/icon-img/49.png"
                    alt="leaf-heading">
                <h2>Popular Products</h2>
            </div>
            <div class="product-fruit-slider owl-carousel ">
                <?php foreach (as_rows($products_sql ?? []) as $products_data) { ?>
                <div class="  py-10 border rounded">
                    <div class="product-fruit-img">
                        <img class="lazyload p-2"
                            data-src="<?php echo function_exists('theme_img') ? theme_img($products_data['main_img'], 'products') : ($base_url . '/' . $products_data['main_img']); ?>"
                            alt="Onion">
                    </div>
                    <div class="py-3 text-center bg-dark">
                        <h4><a class="text-light" href="<?php if ($live_web == 1) {
                          echo $customer_data['live_website'];
                        } else {
                          echo $base_url . "/" . $customer_data['username'];
                        } ?>/prod_detail/<?php echo $products_data['id']; ?>"><?php echo $products_data['name']; ?></a>
                        </h4>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
        <div class="text-center mt-5">
            <a href="<?php if ($live_web == 1) {
                  echo $customer_data['live_website'];
                } else {
                  echo $base_url . "/" . $customer_data['username'];
                } ?>/product"><button type="button" class="range-button rounded-1">View More</button></a>
        </div>
    </section>


    <!-- <section class="product-style-area pt-80 pb-30" id="product-range">
        <div class="container">
            <div class="section-title-furits text-center mb-95">
                <img class="lazyload" data-src="img/icon-img/49.png" alt="Product range">
                <h2>Our Product Range</h2>
            </div>
            <div class="row mrl-20">


                <div class="card-group">
                    <div class="card">
                        <img class="lazyload card-img-top" data-src="./img/product/product-range/grains-and-cereal.jpg" alt="Grains and Cereal">
                        <div class="product-fruit-content text-center">
                            <h4><a title="Grains and Cereal" href="/grains-and-cereal/">Grains and Cereal</a></h4>
                        </div>
                    </div>
                    <div class="card">
                        <img class="lazyload card-img-top" data-src="./img/product/product-range/pulses.jpg" alt="Pulses">
                        <div class="product-fruit-content text-center">
                            <h4><a title="Pulses" href="/pulses/">Pulses</a></h4>
                        </div>
                    </div>
                    <div class="card">
                        <img class="lazyload card-img-top" data-src="./img/product/product-range/spices.jpg" alt="Spices">
                        <div class="product-fruit-content text-center">
                            <h4><a title="Spices" href="/spices/">Spices</a></h4>
                        </div>
                    </div>
                
                    <div class="card">
                        <img class="lazyload card-img-top" data-src="./img/product/product-range/fruits.jpg" alt="Fruits">
                        <div class="product-fruit-content text-center">
                            <h4><a title="Fruits" href="/fruits/">Fruits</a></h4>
                        </div>
                    </div>
                    <div class="card">
                        <img class="lazyload card-img-top" data-src="./img/product/product-range/vegetables.jpg" alt="Vegetables">
                        <div class="product-fruit-content text-center">
                            <h4><a title="Vegetables" href="/vegetables/">Vegetables</a></h4>
                        </div>
                    </div>
                    <div class="card">
                        <img class="lazyload" data-src="./img/product/product-range/oilseeds.jpg" alt="Oilseeds">
                        <div class="product-fruit-content text-center">
                            <h4><a title="Oilseeds" href="/oilseeds/">Oilseeds</a></h4>
                        </div>
                    </div>
                  </div>
                </div>

                 <div class="col-lg-4 col-xl-3 col-md-6">
                    <div class="product-fruit-wrapper mb-30">
                        <a href="/grains-and-cereal/">
                            <div class="product-fruit-img">
                                <img class="lazyload" data-src="./img/product/product-range/grains-and-cereal.jpg" alt="Grains and Cereal">
                            </div>
                        </a>
                        <div class="product-fruit-content text-center">
                            <h4><a title="Grains and Cereal" href="/grains-and-cereal/">Grains and Cereal</a></h4>
                        </div>
                    </div>
                </div>



                <div class="col-lg-4 col-xl-3 col-md-6">
                    <div class="product-fruit-wrapper mb-30">
                        <a href="/pulses/">
                            <div class="product-fruit-img">
                                <img class="lazyload" data-src="./img/product/product-range/pulses.jpg" alt="Pulses">
                            </div>
                        </a>
                        <div class="product-fruit-content text-center">
                            <h4><a title="Pulses" href="/pulses/">Pulses</a></h4>
                        </div>
                    </div>
                </div>



                <div class="col-lg-4 col-xl-3 col-md-6">
                    <div class="product-fruit-wrapper mb-30">
                        <a href="/spices/">
                            <div class="product-fruit-img">
                                <img class="lazyload" data-src="./img/product/product-range/spices.jpg" alt="Spices">
                            </div>
                        </a>
                        <div class="product-fruit-content text-center">
                            <h4><a title="Spices" href="/spices/">Spices</a></h4>
                        </div>
                    </div>
                </div>



                <div class="col-lg-4 col-xl-3 col-md-6">
                    <div class="product-fruit-wrapper mb-30">
                        <a href="/fruits/">
                            <div class="product-fruit-img">
                                <img class="lazyload" data-src="./img/product/product-range/fruits.jpg" alt="Fruits">
                            </div>
                        </a>
                        <div class="product-fruit-content text-center">
                            <h4><a title="Fruits" href="/fruits/">Fruits</a></h4>
                        </div>
                    </div>
                </div>



                <div class="col-lg-4 col-xl-3 col-md-6">
                    <div class="product-fruit-wrapper mb-30">
                        <a href="/vegetables/">
                            <div class="product-fruit-img">
                                <img class="lazyload" data-src="./img/product/product-range/vegetables.jpg" alt="Vegetables">
                            </div>
                        </a>
                        <div class="product-fruit-content text-center">
                            <h4><a title="Vegetables" href="/vegetables/">Vegetables</a></h4>
                        </div>
                    </div>
                </div>



                <div class="col-lg-4 col-xl-3 col-md-6">
                    <div class="product-fruit-wrapper mb-30">
                        <a href="/oilseeds/">
                            <div class="product-fruit-img">
                                <img class="lazyload" data-src="./img/product/product-range/oilseeds.jpg" alt="Oilseeds">
                            </div>
                        </a>
                        <div class="product-fruit-content text-center">
                            <h4><a title="Oilseeds" href="/oilseeds/">Oilseeds</a></h4>
                        </div>
                    </div>
                </div>



                <div class="col-lg-4 col-xl-3 col-md-6">
                    <div class="product-fruit-wrapper mb-30">
                        <a href="/floriculture/">
                            <div class="product-fruit-img">
                                <img class="lazyload" data-src="./img/product/product-range/floriculture.jpg" alt="Floriculture">
                            </div>
                        </a>
                        <div class="product-fruit-content text-center">
                            <h4><a title="Floriculture" href="/floriculture/">Floriculture</a></h4>
                        </div>
                    </div>
                </div>



                <div class="col-lg-4 col-xl-3 col-md-6">
                    <div class="product-fruit-wrapper mb-30">
                        <a href="/herbs/">
                            <div class="product-fruit-img">
                                <img class="lazyload" data-src="./img/product/product-range/herbs.jpg" alt="Herbs">
                            </div>
                        </a>
                        <div class="product-fruit-content text-center">
                            <h4><a title="Herbs" href="/herbs/">Herbs</a></h4>
                        </div>
                    </div>
                </div> -->




    <section class="sec-11">
        <div class="section-title-furits  text-center ">
            <img class="lazyload" data-src="<?php echo $base_url . (isset($theme_uri) ? $theme_uri : '/theme-22'); ?>/img/icon-img/49.png" alt="leaf-heading">
            <h2>Our Video</h2>
        </div>
        <div class="container">
            <div class=" row py-3">
                <?php foreach (as_rows($videos_sql ?? []) as $videos_data) { ?>
                <div class="col-12 mx-auto my-5">
                    <!-- <div class="embed-responsive embed-responsive-16by9"> -->
                    <iframe class="w-100 rounded" height="315" src="<?php echo $videos_data['link']; ?>"
                        title="YouTube video player" frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    <!-- <iframe src="<?php echo $videos_data['link']; ?>" allowfullscreen></iframe> -->
                    <!-- </div> -->
                </div>
                <?php } ?>
            </div>
        </div>
    </section>


    <section class="Gallry-sec  bg-col">
        <div class="container">
            <div class="section-title-furits  text-center mb-80">
                <img class="lazyload" data-src="<?php echo $base_url . (isset($theme_uri) ? $theme_uri : '/theme-22'); ?>/img/icon-img/49.png"
                    alt="leaf-heading">
                <h2>Our Gallery</h2>
            </div>
            <div class="row">

            </div>
            <div data-aos="fade-up" data-aos-duration="2000">

                <div class="row">
                    <?php foreach (as_rows($gallery_sql ?? []) as $gallery_data) { ?>
                    <div class="gallery col-xl-4 col-lg-4 col-md-6 col-sm-12 mb-5 text-center">
                        <img src="<?php echo function_exists('theme_img') ? theme_img($gallery_data['img_link'], 'gallery') : ($base_url . '/' . $gallery_data['img_link']); ?>"
                            class="img-fluid size rounded-3 w-100 h-100" alt="">

                    </div>
                    <?php } ?>
                </div>

            </div>

        </div>
    </section>



    <section class="fruits-choose-area py-5">
        <div class="section-title-furits text-center mb-50">
            <img class="lazyload" data-src="<?php echo $base_url . (isset($theme_uri) ? $theme_uri : '/theme-22'); ?>/img/icon-img/49.png" alt="">
            <h2> What Our Clients Say!</h2>
        </div>


        <!-- shape one -->


        <div class="container">
            <div id="ezy__testimonial23_odzo3p1h-carousel" class="carousel slide mb-5" data-bs-ride="carousel">
                <div class="carousel-inner overflow-visible">
                    <!-- <div class="carousel-item active"> -->
                    <!-- <div class="carousel-item"> -->
                    <div class="row ">
                        <?php foreach (as_rows($testimonial_sql ?? []) as $testimonial_data) { ?>
                        <div class="col-12 col-md-4 mb-4 mb-md-0 ">
                            <div class="card ezy__testimonial23_odzo3p1h-item border-0 mt-4 h-100 rounded">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-4">
                                        <div class="me-3">
                                            <img src="<?php echo function_exists('theme_img') ? theme_img($testimonial_data['img_link'], 'testimonial') : ($base_url . '/' . $testimonial_data['img_link']); ?>"
                                                alt="" class="img-fluid rounded-circle border" width="65" />
                                        </div>
                                        <div>
                                            <h4 class="mb-0 fs-5"><?php echo $testimonial_data['name']; ?></h4>
                                            <!--<p class="mb-0 small">Founder / CEO</p>-->
                                        </div>
                                    </div>
                                    <p class="opacity-75">
                                        <?php echo $testimonial_data['content']; ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                        <!--<div class="col-12 col-md-4">-->
                        <!--  <div class="card ezy__testimonial23_odzo3p1h-item border-0 p-4 mt-4">-->
                        <!--    <div class="card-body">-->
                        <!--      <div class="d-flex align-items-center mb-4">-->
                        <!--        <div class="me-3">-->
                        <!--          <img-->
                        <!--            src="https://cdn.easyfrontend.com/pictures/testimonial/testimonial_square_1.jpeg"-->
                        <!--            alt=""-->
                        <!--            class="img-fluid rounded-circle border"-->
                        <!--            width="65"-->
                        <!--          />-->
                        <!--        </div>-->
                        <!--        <div>-->
                        <!--          <h4 class="mb-0 fs-5">Akshay Kumar</h4>-->
                        <!--          <p class="mb-0 small">Founder / CEO</p>-->
                        <!--        </div>-->
                        <!--      </div>-->
                        <!--      <p class="opacity-75">-->
                        <!--        An activity that requires a person's mental or physical effort is work.If a person is trained-->
                        <!--        for a certain type of job, they may have a job.-->
                        <!--      </p>-->
                        <!--    </div>-->
                        <!--  </div>-->
                        <!--</div>-->

                        <!--<div class="col-12 col-md-4">-->
                        <!--  <div class="card ezy__testimonial23_odzo3p1h-item border-0 p-4 mt-4">-->
                        <!--    <div class="card-body">-->
                        <!--      <div class="d-flex align-items-center mb-4">-->
                        <!--        <div class="me-3">-->
                        <!--          <img-->
                        <!--            src="https://cdn.easyfrontend.com/pictures/testimonial/testimonial_square_3.jpeg"-->
                        <!--            alt=""-->
                        <!--            class="img-fluid rounded-circle border"-->
                        <!--            width="65"-->
                        <!--          />-->
                        <!--        </div>-->
                        <!--        <div>-->
                        <!--          <h4 class="mb-0 fs-5">Akshay Kumar</h4>-->
                        <!--          <p class="mb-0 small">Founder / CEO</p>-->
                        <!--        </div>-->
                        <!--      </div>-->
                        <!--      <p class="opacity-75">-->
                        <!--        An activity that requires a person's mental or physical effort is work.If a person is trained-->
                        <!--        for a certain type of job, they may have a job.-->
                        <!--      </p>-->
                        <!--    </div>-->
                        <!--  </div>-->
                        <!--</div>-->
                    </div>
                    <!-- </div> -->
                </div>
            </div>
        </div>


    </section>


    <!-- <section class="fruits-services ptb-100">
        <div class="section-title-furits text-center mb-40">
            <img class="lazyload" data-src="img/icon-img/49.png" alt="leaf-heading">
            <h2>Why the Indian market is Best?</h2>
        </div>
        <div class="fruits-services-wrapper">

            <div class="single-fruits-services">
                <div class="fruits-services-content">
                    <h4>Agriculture Base</h4>
                    <p>With over 50 per cent of India’s workforce involved in the agriculture sector, the country is one of the leading agriculture exporters.</p>
                </div>
            </div>

            <div class="single-fruits-services">
                <div class="fruits-services-content">
                    <h4>Affordable Rates</h4>
                    <p>Cheap labour and raw materials allow India to produce spices, oils, and other food products at great affordable rates.</p>
                </div>
            </div>

            <div class="single-fruits-services">
                <div class="fruits-services-content">
                    <h4>Best Quality Food Products</h4>
                    <p>Any food product manufactured in India goes through quality assurance tests and certifications to ensure that they are of high quality.</p>
                </div>
            </div>

            <div class="single-fruits-services">
                <div class="fruits-services-content">
                    <h4>Variety of Spices and Tastes</h4>
                    <p>Being known as the land of spices, the country is the leading producer of spices. The country boasts of a huge variety of spices providing a great range of flavour.</p>
                </div>
            </div>

            <div class="single-fruits-services">
                <div class="fruits-services-content">
                    <h4>Diversity of India and Indian Culture</h4>
                    <p>The diverse Indian cultures are the reason behind the diversified food products available. With each region of the country possessing its own blend and flavour, no country does this better.</p>
                </div>
            </div>

            <div class="single-fruits-services">
                <div class="fruits-services-content">
                    <h4>Technology and Innovation</h4>
                    <p>In a land blessed with great scientific minds, India’s technological advancements and innovation have made international trade all the easier, making it the perfect choice.</p>
                </div>
            </div>

        </div>
    </section> -->

    <section class="pb-5 pt-3">
        <div class="section-title-furits text-center mb-95">
            <img class="lazyload" data-src="<?php echo $base_url . (isset($theme_uri) ? $theme_uri : '/theme-22'); ?>/img/icon-img/49.png" alt="">
            <h2>Our Certificates</h2>
        </div>
        <div class="container">
            <div class="product-fruit-slider owl-carousel owl-theme">
                <?php foreach (as_rows($certificate_sql ?? []) as $certificate_data) { ?>
                <div class="">
                    <img class="lazyload"
                        data-src="<?php echo function_exists('theme_img') ? theme_img($certificate_data['img_link'], 'certificate') : ($base_url . '/' . $certificate_data['img_link']); ?>"
                        alt="Coffee">
                </div>
                <?php } ?>
                <!--<div class="">-->
                <!--    <img class="lazyload" data-src="<?php echo $base_url . (isset($theme_uri) ? $theme_uri : '/theme-22'); ?>/img/certificates/certi2.png" alt="Tea">-->
                <!--</div>-->

                <!--<div class="">-->
                <!--    <img class="lazyload" data-src="<?php echo $base_url . (isset($theme_uri) ? $theme_uri : '/theme-22'); ?>/img/certificates/certi3.png" alt="Rice">-->
                <!--</div>-->

                <!--<div class="">-->
                <!--    <img class="lazyload" data-src="<?php echo $base_url . (isset($theme_uri) ? $theme_uri : '/theme-22'); ?>/img/certificates/certi4.png" alt="Coconut">-->
                <!--</div>-->

                <!--<div class="">-->
                <!--    <img class="lazyload" data-src="<?php echo $base_url . (isset($theme_uri) ? $theme_uri : '/theme-22'); ?>/img/certificates/certi5.png" alt="Cumin">-->
                <!--</div>-->

                <!--<div class="">-->
                <!--    <img class="lazyload" data-src="<?php echo $base_url . (isset($theme_uri) ? $theme_uri : '/theme-22'); ?>/img/certificates/certi6.png" alt="Turmeric">-->
                <!--</div>-->
            </div>

    </section>

    <!--<section class="blog-area pt-130 pb-70">
  <div class="container">
    <div class="section-title-furits text-center mb-95">
      <img class="lazyload" data-src="/img/icon-img/49.png" alt="">
      <h2>Recent Fruits News</h2>
    </div>
    <div class="row">
      <div class="col-lg-4 col-md-6">
        <div class="blog-wrapper mb-30 wow fadeInLeft">
          <div class="blog-img-2">
            <a href="blog-details.html"><img alt="" class="lazyload" data-src="img/blog/17.jpg"></a>
          </div>
          <div class="blog-info-wrapper-2 text-center">
            <div class="blog-meta-2">
              <ul>
                <li>Firm</li>
                <li><a href="#">Mango</a></li>
              </ul>
            </div>
            <h3><a href="#">Ezone Fruit Blog Lorem Ipsum is simply Title goes here.</a></h3>
            <div class="blog-meta-2">
              <ul>
                <li><a href="#">02 Like</a></li>
                <li><a href="#">04 Comment</a></li>
                <li><a href="#">300 View</a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="blog-wrapper mb-30 wow fadeInUp">
          <div class="blog-img-2">
            <a href="blog-details.html"><img alt="" class="lazyload" data-src="img/blog/18.jpg"></a>
          </div>
          <div class="blog-info-wrapper-2 text-center">
            <div class="blog-meta-2">
              <ul>
                <li>Firm</li>
                <li><a href="#">Mango</a></li>
              </ul>
            </div>
            <h3><a href="#">Ezone Fruit Blog Lorem Ipsum is simply Title goes here.</a></h3>
            <div class="blog-meta-2">
              <ul>
                <li><a href="#">02 Like</a></li>
                <li><a href="#">04 Comment</a></li>
                <li><a href="#">300 View</a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="blog-wrapper mb-30 wow fadeInRight">
          <div class="blog-img-2">
            <a href="blog-details.html"><img alt="" class="lazyload" data-src="img/blog/19.jpg"></a>
          </div>
          <div class="blog-info-wrapper-2 text-center">
            <div class="blog-meta-2">
              <ul>
                <li>Firm</li>
                <li><a href="#">Mango</a></li>
              </ul>
            </div>
            <h3><a href="#">Ezone Fruit Blog Lorem Ipsum is simply Title goes here.</a></h3>
            <div class="blog-meta-2">
              <ul>
                <li><a href="#">02 Like</a></li>
                <li><a href="#">04 Comment</a></li>
                <li><a href="#">300 View</a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>-->

    <section class="newsletter-area bg-img py-4">
        <div class="container">
            <div class="newsletter-wrapper">
                <div class="row">
                    <div class="col-lg-4 col-md-4 col-12 mt-6">
                        <div class="fruits-newsletter-title">
                            <span class="fs-4">Submit Your Requirements</span>
                            <h3 class="fs-2">Just One Step Ahead</h3>
                        </div>
                    </div>
                    <div class="col-lg-8 col-md-8 col-12">
                        <div id="mc_embed_signup" class="subscribe-form-furits f-right">
                            <form name="">
                                <div class="mc-form">
                                    <!-- <input
                    type="email"
                    name="EMAIL"
                    class="EMAIL"
                    placeholder="Enter Email Address"
                    autocomplete="off"
                  /> -->
                                    <div class="clear">
                                        <button type="button" class="button btn-outline-success fs-5"
                                            data-bs-toggle="modal" data-bs-target="#exampleModal"
                                            data-bs-whatever="@getbootstrap">
                                            Enquiry
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog  modal-lg">
            <div class="modal-content">
                <div class="modal-header p-4">
                    <h4 class="modal-title" id="exampleModalLabel">CONNECT WITH US</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-5 mb-5">
                    <form method="post" action="/thank-you.php" id="contactForm">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                        <input type="hidden" name="id" value="<?php echo $customer_id; ?>">
                        <input type="hidden" name="_subject" value="" />
                        <input type="hidden" name="_cc" value="" />
                        <div class="row">
                            <div class="col-md-6">
                                <div class="contact-input-style mb-10">
                                    <label>Full Name <span class="text-danger">*</span></label>
                                    <input id="fullname" type="text" name="fullname" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="contact-input-style mb-10">
                                    <label>Email <span class="text-danger">*</span></label>
                                    <input class="email" type="email" name="email" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="contact-input-style mb-10">
                                    <label>Country Code <span class="text-danger">*</span></label>
                                    <select name="countryCode" id="countryCode" class="countryCode">
                                        <option data-countryCode="IN" value="91">India (+91)</option>
                                        <optgroup label="Other countries">
                                            <option data-countryCode="DZ" value="213">Algeria (+213)</option>
                                            <option data-countryCode="AD" value="376">Andorra (+376)</option>
                                            <option data-countryCode="AO" value="244">Angola (+244)</option>
                                            <option data-countryCode="AI" value="1264">Anguilla (+1264)</option>
                                            <option data-countryCode="AG" value="1268">Antigua &amp; Barbuda (+1268)
                                            </option>
                                            <option data-countryCode="AR" value="54">Argentina (+54)</option>
                                            <option data-countryCode="AM" value="374">Armenia (+374)</option>
                                            <option data-countryCode="AW" value="297">Aruba (+297)</option>
                                            <option data-countryCode="AU" value="61">Australia (+61)</option>
                                            <option data-countryCode="AT" value="43">Austria (+43)</option>
                                            <option data-countryCode="AZ" value="994">Azerbaijan (+994)</option>
                                            <option data-countryCode="BS" value="1242">Bahamas (+1242)</option>
                                            <option data-countryCode="BH" value="973">Bahrain (+973)</option>
                                            <option data-countryCode="BD" value="880">Bangladesh (+880)</option>
                                            <option data-countryCode="BB" value="1246">Barbados (+1246)</option>
                                            <option data-countryCode="BY" value="375">Belarus (+375)</option>
                                            <option data-countryCode="BE" value="32">Belgium (+32)</option>
                                            <option data-countryCode="BZ" value="501">Belize (+501)</option>
                                            <option data-countryCode="BJ" value="229">Benin (+229)</option>
                                            <option data-countryCode="BM" value="1441">Bermuda (+1441)</option>
                                            <option data-countryCode="BT" value="975">Bhutan (+975)</option>
                                            <option data-countryCode="BO" value="591">Bolivia (+591)</option>
                                            <option data-countryCode="BA" value="387">Bosnia Herzegovina (+387)</option>
                                            <option data-countryCode="BW" value="267">Botswana (+267)</option>
                                            <option data-countryCode="BR" value="55">Brazil (+55)</option>
                                            <option data-countryCode="BN" value="673">Brunei (+673)</option>
                                            <option data-countryCode="BG" value="359">Bulgaria (+359)</option>
                                            <option data-countryCode="BF" value="226">Burkina Faso (+226)</option>
                                            <option data-countryCode="BI" value="257">Burundi (+257)</option>
                                            <option data-countryCode="KH" value="855">Cambodia (+855)</option>
                                            <option data-countryCode="CM" value="237">Cameroon (+237)</option>
                                            <option data-countryCode="CA" value="1">Canada (+1)</option>
                                            <option data-countryCode="CV" value="238">Cape Verde Islands (+238)</option>
                                            <option data-countryCode="KY" value="1345">Cayman Islands (+1345)</option>
                                            <option data-countryCode="CF" value="236">Central African Republic (+236)
                                            </option>
                                            <option data-countryCode="CL" value="56">Chile (+56)</option>
                                            <option data-countryCode="CN" value="86">China (+86)</option>
                                            <option data-countryCode="CO" value="57">Colombia (+57)</option>
                                            <option data-countryCode="KM" value="269">Comoros (+269)</option>
                                            <option data-countryCode="CG" value="242">Congo (+242)</option>
                                            <option data-countryCode="CK" value="682">Cook Islands (+682)</option>
                                            <option data-countryCode="CR" value="506">Costa Rica (+506)</option>
                                            <option data-countryCode="HR" value="385">Croatia (+385)</option>
                                            <option data-countryCode="CU" value="53">Cuba (+53)</option>
                                            <option data-countryCode="CY" value="90392">Cyprus North (+90392)</option>
                                            <option data-countryCode="CY" value="357">Cyprus South (+357)</option>
                                            <option data-countryCode="CZ" value="42">Czech Republic (+42)</option>
                                            <option data-countryCode="DK" value="45">Denmark (+45)</option>
                                            <option data-countryCode="DJ" value="253">Djibouti (+253)</option>
                                            <option data-countryCode="DM" value="1809">Dominica (+1809)</option>
                                            <option data-countryCode="DO" value="1809">Dominican Republic (+1809)
                                            </option>
                                            <option data-countryCode="EC" value="593">Ecuador (+593)</option>
                                            <option data-countryCode="EG" value="20">Egypt (+20)</option>
                                            <option data-countryCode="SV" value="503">El Salvador (+503)</option>
                                            <option data-countryCode="GQ" value="240">Equatorial Guinea (+240)</option>
                                            <option data-countryCode="ER" value="291">Eritrea (+291)</option>
                                            <option data-countryCode="EE" value="372">Estonia (+372)</option>
                                            <option data-countryCode="ET" value="251">Ethiopia (+251)</option>
                                            <option data-countryCode="FK" value="500">Falkland Islands (+500)</option>
                                            <option data-countryCode="FO" value="298">Faroe Islands (+298)</option>
                                            <option data-countryCode="FJ" value="679">Fiji (+679)</option>
                                            <option data-countryCode="FI" value="358">Finland (+358)</option>
                                            <option data-countryCode="FR" value="33">France (+33)</option>
                                            <option data-countryCode="GF" value="594">French Guiana (+594)</option>
                                            <option data-countryCode="PF" value="689">French Polynesia (+689)</option>
                                            <option data-countryCode="GA" value="241">Gabon (+241)</option>
                                            <option data-countryCode="GM" value="220">Gambia (+220)</option>
                                            <option data-countryCode="GE" value="7880">Georgia (+7880)</option>
                                            <option data-countryCode="DE" value="49">Germany (+49)</option>
                                            <option data-countryCode="GH" value="233">Ghana (+233)</option>
                                            <option data-countryCode="GI" value="350">Gibraltar (+350)</option>
                                            <option data-countryCode="GR" value="30">Greece (+30)</option>
                                            <option data-countryCode="GL" value="299">Greenland (+299)</option>
                                            <option data-countryCode="GD" value="1473">Grenada (+1473)</option>
                                            <option data-countryCode="GP" value="590">Guadeloupe (+590)</option>
                                            <option data-countryCode="GU" value="671">Guam (+671)</option>
                                            <option data-countryCode="GT" value="502">Guatemala (+502)</option>
                                            <option data-countryCode="GN" value="224">Guinea (+224)</option>
                                            <option data-countryCode="GW" value="245">Guinea - Bissau (+245)</option>
                                            <option data-countryCode="GY" value="592">Guyana (+592)</option>
                                            <option data-countryCode="HT" value="509">Haiti (+509)</option>
                                            <option data-countryCode="HN" value="504">Honduras (+504)</option>
                                            <option data-countryCode="HK" value="852">Hong Kong (+852)</option>
                                            <option data-countryCode="HU" value="36">Hungary (+36)</option>
                                            <option data-countryCode="IS" value="354">Iceland (+354)</option>
                                            <!-- <option data-countryCode="IN" value="91">India (+91)</option> -->
                                            <option data-countryCode="ID" value="62">Indonesia (+62)</option>
                                            <option data-countryCode="IR" value="98">Iran (+98)</option>
                                            <option data-countryCode="IQ" value="964">Iraq (+964)</option>
                                            <option data-countryCode="IE" value="353">Ireland (+353)</option>
                                            <option data-countryCode="IL" value="972">Israel (+972)</option>
                                            <option data-countryCode="IT" value="39">Italy (+39)</option>
                                            <option data-countryCode="JM" value="1876">Jamaica (+1876)</option>
                                            <option data-countryCode="JP" value="81">Japan (+81)</option>
                                            <option data-countryCode="JO" value="962">Jordan (+962)</option>
                                            <option data-countryCode="KZ" value="7">Kazakhstan (+7)</option>
                                            <option data-countryCode="KE" value="254">Kenya (+254)</option>
                                            <option data-countryCode="KI" value="686">Kiribati (+686)</option>
                                            <option data-countryCode="KP" value="850">Korea North (+850)</option>
                                            <option data-countryCode="KR" value="82">Korea South (+82)</option>
                                            <option data-countryCode="KW" value="965">Kuwait (+965)</option>
                                            <option data-countryCode="KG" value="996">Kyrgyzstan (+996)</option>
                                            <option data-countryCode="LA" value="856">Laos (+856)</option>
                                            <option data-countryCode="LV" value="371">Latvia (+371)</option>
                                            <option data-countryCode="LB" value="961">Lebanon (+961)</option>
                                            <option data-countryCode="LS" value="266">Lesotho (+266)</option>
                                            <option data-countryCode="LR" value="231">Liberia (+231)</option>
                                            <option data-countryCode="LY" value="218">Libya (+218)</option>
                                            <option data-countryCode="LI" value="417">Liechtenstein (+417)</option>
                                            <option data-countryCode="LT" value="370">Lithuania (+370)</option>
                                            <option data-countryCode="LU" value="352">Luxembourg (+352)</option>
                                            <option data-countryCode="MO" value="853">Macao (+853)</option>
                                            <option data-countryCode="MK" value="389">Macedonia (+389)</option>
                                            <option data-countryCode="MG" value="261">Madagascar (+261)</option>
                                            <option data-countryCode="MW" value="265">Malawi (+265)</option>
                                            <option data-countryCode="MY" value="60">Malaysia (+60)</option>
                                            <option data-countryCode="MV" value="960">Maldives (+960)</option>
                                            <option data-countryCode="ML" value="223">Mali (+223)</option>
                                            <option data-countryCode="MT" value="356">Malta (+356)</option>
                                            <option data-countryCode="MH" value="692">Marshall Islands (+692)</option>
                                            <option data-countryCode="MQ" value="596">Martinique (+596)</option>
                                            <option data-countryCode="MR" value="222">Mauritania (+222)</option>
                                            <option data-countryCode="YT" value="269">Mayotte (+269)</option>
                                            <option data-countryCode="MX" value="52">Mexico (+52)</option>
                                            <option data-countryCode="FM" value="691">Micronesia (+691)</option>
                                            <option data-countryCode="MD" value="373">Moldova (+373)</option>
                                            <option data-countryCode="MC" value="377">Monaco (+377)</option>
                                            <option data-countryCode="MN" value="976">Mongolia (+976)</option>
                                            <option data-countryCode="MS" value="1664">Montserrat (+1664)</option>
                                            <option data-countryCode="MA" value="212">Morocco (+212)</option>
                                            <option data-countryCode="MZ" value="258">Mozambique (+258)</option>
                                            <option data-countryCode="MN" value="95">Myanmar (+95)</option>
                                            <option data-countryCode="NA" value="264">Namibia (+264)</option>
                                            <option data-countryCode="NR" value="674">Nauru (+674)</option>
                                            <option data-countryCode="NP" value="977">Nepal (+977)</option>
                                            <option data-countryCode="NL" value="31">Netherlands (+31)</option>
                                            <option data-countryCode="NC" value="687">New Caledonia (+687)</option>
                                            <option data-countryCode="NZ" value="64">New Zealand (+64)</option>
                                            <option data-countryCode="NI" value="505">Nicaragua (+505)</option>
                                            <option data-countryCode="NE" value="227">Niger (+227)</option>
                                            <option data-countryCode="NG" value="234">Nigeria (+234)</option>
                                            <option data-countryCode="NU" value="683">Niue (+683)</option>
                                            <option data-countryCode="NF" value="672">Norfolk Islands (+672)</option>
                                            <option data-countryCode="NP" value="670">Northern Marianas (+670)</option>
                                            <option data-countryCode="NO" value="47">Norway (+47)</option>
                                            <option data-countryCode="OM" value="968">Oman (+968)</option>
                                            <option data-countryCode="PW" value="680">Palau (+680)</option>
                                            <option data-countryCode="PA" value="507">Panama (+507)</option>
                                            <option data-countryCode="PG" value="675">Papua New Guinea (+675)</option>
                                            <option data-countryCode="PY" value="595">Paraguay (+595)</option>
                                            <option data-countryCode="PE" value="51">Peru (+51)</option>
                                            <option data-countryCode="PH" value="63">Philippines (+63)</option>
                                            <option data-countryCode="PL" value="48">Poland (+48)</option>
                                            <option data-countryCode="PT" value="351">Portugal (+351)</option>
                                            <option data-countryCode="PR" value="1787">Puerto Rico (+1787)</option>
                                            <option data-countryCode="QA" value="974">Qatar (+974)</option>
                                            <option data-countryCode="RE" value="262">Reunion (+262)</option>
                                            <option data-countryCode="RO" value="40">Romania (+40)</option>
                                            <option data-countryCode="RU" value="7">Russia (+7)</option>
                                            <option data-countryCode="RW" value="250">Rwanda (+250)</option>
                                            <option data-countryCode="SM" value="378">San Marino (+378)</option>
                                            <option data-countryCode="ST" value="239">Sao Tome &amp; Principe (+239)
                                            </option>
                                            <option data-countryCode="SA" value="966">Saudi Arabia (+966)</option>
                                            <option data-countryCode="SN" value="221">Senegal (+221)</option>
                                            <option data-countryCode="CS" value="381">Serbia (+381)</option>
                                            <option data-countryCode="SC" value="248">Seychelles (+248)</option>
                                            <option data-countryCode="SL" value="232">Sierra Leone (+232)</option>
                                            <option data-countryCode="SG" value="65">Singapore (+65)</option>
                                            <option data-countryCode="SK" value="421">Slovak Republic (+421)</option>
                                            <option data-countryCode="SI" value="386">Slovenia (+386)</option>
                                            <option data-countryCode="SB" value="677">Solomon Islands (+677)</option>
                                            <option data-countryCode="SO" value="252">Somalia (+252)</option>
                                            <option data-countryCode="ZA" value="27">South Africa (+27)</option>
                                            <option data-countryCode="ES" value="34">Spain (+34)</option>
                                            <option data-countryCode="LK" value="94">Sri Lanka (+94)</option>
                                            <option data-countryCode="SH" value="290">St. Helena (+290)</option>
                                            <option data-countryCode="KN" value="1869">St. Kitts (+1869)</option>
                                            <option data-countryCode="SC" value="1758">St. Lucia (+1758)</option>
                                            <option data-countryCode="SD" value="249">Sudan (+249)</option>
                                            <option data-countryCode="SR" value="597">Suriname (+597)</option>
                                            <option data-countryCode="SZ" value="268">Swaziland (+268)</option>
                                            <option data-countryCode="SE" value="46">Sweden (+46)</option>
                                            <option data-countryCode="CH" value="41">Switzerland (+41)</option>
                                            <option data-countryCode="SI" value="963">Syria (+963)</option>
                                            <option data-countryCode="TW" value="886">Taiwan (+886)</option>
                                            <option data-countryCode="TJ" value="7">Tajikstan (+7)</option>
                                            <option data-countryCode="TH" value="66">Thailand (+66)</option>
                                            <option data-countryCode="TG" value="228">Togo (+228)</option>
                                            <option data-countryCode="TO" value="676">Tonga (+676)</option>
                                            <option data-countryCode="TT" value="1868">Trinidad &amp; Tobago (+1868)
                                            </option>
                                            <option data-countryCode="TN" value="216">Tunisia (+216)</option>
                                            <option data-countryCode="TR" value="90">Turkey (+90)</option>
                                            <option data-countryCode="TM" value="7">Turkmenistan (+7)</option>
                                            <option data-countryCode="TM" value="993">Turkmenistan (+993)</option>
                                            <option data-countryCode="TC" value="1649">Turks &amp; Caicos Islands
                                                (+1649)</option>
                                            <option data-countryCode="TV" value="688">Tuvalu (+688)</option>
                                            <option data-countryCode="UG" value="256">Uganda (+256)</option>
                                            <option data-countryCode="GB" value="44">UK (+44)</option>
                                            <option data-countryCode="UA" value="380">Ukraine (+380)</option>
                                            <option data-countryCode="AE" value="971">United Arab Emirates (+971)
                                            </option>
                                            <option data-countryCode="UY" value="598">Uruguay (+598)</option>
                                            <option data-countryCode="US" value="1">USA (+1)</option>
                                            <option data-countryCode="UZ" value="7">Uzbekistan (+7)</option>
                                            <option data-countryCode="VU" value="678">Vanuatu (+678)</option>
                                            <option data-countryCode="VA" value="379">Vatican City (+379)</option>
                                            <option data-countryCode="VE" value="58">Venezuela (+58)</option>
                                            <option data-countryCode="VN" value="84">Vietnam (+84)</option>
                                            <option data-countryCode="VG" value="84">Virgin Islands - British (+1284)
                                            </option>
                                            <option data-countryCode="VI" value="84">Virgin Islands - US (+1340)
                                            </option>
                                            <option data-countryCode="WF" value="681">Wallis &amp; Futuna (+681)
                                            </option>
                                            <option data-countryCode="YE" value="969">Yemen (North)(+969)</option>
                                            <option data-countryCode="YE" value="967">Yemen (South)(+967)</option>
                                            <option data-countryCode="ZM" value="260">Zambia (+260)</option>
                                            <option data-countryCode="ZW" value="263">Zimbabwe (+263)</option>
                                        </optgroup>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="contact-input-style mb-10">
                                    <label>Mobile Number <span class="text-danger">*</span></label>
                                    <input id="mobile" type="text" name="mobile" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="contact-input-style mb-10">
                                    <label>Company Name <span class="text-danger">*</span></label>
                                    <input id="company" type="text" name="company" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="contact-textarea-style modal-textarea mb-10">
                                    <label>Message <span class="text-danger">*</span></label>
                                    <textarea id="message" class="form-control2" name="message"
                                        autocomplete="off"></textarea>
                                </div>
                                <button id="submit" class="submit contact-btn float-right" type="submit"> Send Enquiry
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <script>
    var myModal = document.getElementById("myModal");
    var myInput = document.getElementById("myInput");

    myModal.addEventListener("shown.bs.modal", function() {
        myInput.focus();
    });
    </script>

    <!-- <script>
        var enquire = document.querySelector(".enquire-now");
        enquire.onclick = (ev) => {
          ev.preventDefault();
          var inputEmail = document.querySelector(".EMAIL").value;
          document.querySelector(".email").value = inputEmail;
          var isSubscribeValid = $("#subscribe-form").valid();
          if (isSubscribeValid) {
            $("#contact-form-modal").modal("show");
          }
        };
      </script> -->

    <footer class="footer-area fruits-footer">
        <div class="food-footer-bottom pt-80 pb-3 black-bg-5">
            <div class="container pad-x">
                <div class="row mrl-20 justify-content-between">
                    <div class="col-md-6 col-lg-3 footer-section">
                        <div class="footer-widget">
                            <!-- <h3 class="footer-widget-title-6">Products Category</h3> -->
                            <div class="food-widget-content text-white">
                                <!-- <ul class="ps-0" style="list-style: none">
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
                    </ul> -->
                                <h6 class="text-uppercase fw-bold m-auto">
                                    <img src="<?php echo (isset($customer_data['logo']) && strpos($customer_data['logo'], '/') !== false) ? $base_url . '/' . $customer_data['logo'] : $base_url . '/assets/img/customers/logo/' . $customer_data['logo']; ?>"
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
    <script src="<?php echo $base_url . (isset($theme_uri) ? $theme_uri : '/theme-22'); ?>/js/popper.js"></script>
    <script src="<?php echo $base_url . (isset($theme_uri) ? $theme_uri : '/theme-22'); ?>/js/bootstrap.min.js"></script>
    <script src="<?php echo $base_url . (isset($theme_uri) ? $theme_uri : '/theme-22'); ?>/js/lazysizes.min.js"></script>
    <script src="<?php echo $base_url . (isset($theme_uri) ? $theme_uri : '/theme-22'); ?>/js/owl.carousel.min.js"></script>
    <script src="<?php echo $base_url . (isset($theme_uri) ? $theme_uri : '/theme-22'); ?>/js/plugins.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightgallery/1.7.0/js/lightgallery-all.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.1/jquery.validate.min.js"
        integrity="sha256-sPB0F50YUDK0otDnsfNHawYmA5M0pjjUf4TvRJkGFrI=" crossorigin="anonymous"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/list.js/1.5.0/list.min.js"></script>
    <script src="<?php echo $base_url . (isset($theme_uri) ? $theme_uri : '/theme-22'); ?>/js/validator.js"></script>

    <!-- aws email service -->
    <!-- <script src="/js/contact-form-api.js"></script> -->

    <!-- formspree email service -->
    <!-- <script src="./js/formspree-api-contact.js"></script>
    <script src="./js/formspree-api-supplier.js"></script> -->
    <script async src="<?php echo $base_url . (isset($theme_uri) ? $theme_uri : '/theme-22'); ?>/js/search-product.js"></script>
    <script src="<?php echo $base_url . (isset($theme_uri) ? $theme_uri : '/theme-22'); ?>/js/main.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>


    <!-- kwes email service -->
    <script src="https://kwes.io/v2/kwes-script.js" defer></script>
    <!-- loader -->
    <!-- <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px"><circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/><circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#85bd02"/></svg></div> -->
</body>

</html>