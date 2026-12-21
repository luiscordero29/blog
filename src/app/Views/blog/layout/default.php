<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Color Admin | Blog Concept Front End Theme</title>
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" name="viewport" />
    <meta content="" name="description" />
    <meta content="" name="author" />

    <!-- ================== BEGIN BASE CSS STYLE ================== -->
    <link href="<?php echo base_url('/assets/css/blog/vendor.min.css'); ?>" rel="stylesheet" />
    <link href="<?php echo base_url('assets/css/blog/app.min.css'); ?>" rel="stylesheet" />
    <!-- ================== END core-css ================== -->

</head>
<body>

<?= $this->include('blog/layout/topnav') ?>

<?= $this->include('blog/layout/header') ?>

<?= $this->include('blog/layout/pagetitle') ?>

<!-- begin #appContent -->
<div id="appContent" class="content">
    <!-- begin container -->
    <div class="container">
        <!-- begin row -->
        <div class="row gx-lg-5">
            <!-- begin col-9 -->
            <div class="col-lg-9">
                <!-- begin post-list -->
                <ul class="post-list">
                    <li>
                        <!-- begin post-left-info -->
                        <div class="post-left-info">
                            <div class="post-date">
                                <span class="day">03</span>
                                <span class="month">SEPT</span>
                            </div>
                            <div class="post-likes">
                                <i class="fa fa-heart text-theme"></i>
                                <span class="number">520</span>
                            </div>
                        </div>
                        <!-- end post-left-info -->
                        <!-- begin post-content -->
                        <div class="post-content">
                            <!-- begin post-image -->
                            <div class="post-image post-image-with-carousel">
                                <!-- begin carousel -->
                                <div id="carousel-post" class="carousel slide" data-ride="carousel">
                                    <!-- begin carousel-indicators -->
                                    <div class="carousel-indicators">
                                        <button type="button" data-bs-target="#carousel-post" data-bs-slide-to="0" class="active"></button>
                                        <button type="button" data-bs-target="#carousel-post" data-bs-slide-to="1"></button>
                                        <button type="button" data-bs-target="#carousel-post" data-bs-slide-to="2"></button>
                                    </div>
                                    <!-- end carousel-indicators -->
                                    <!-- begin carousel-inner -->
                                    <div class="carousel-inner">
                                        <div class="carousel-item active">
                                            <a href="post_detail.html"><img class="d-block w-100" src="../assets/img/post/post-1.jpg" alt="" /></a>
                                        </div>
                                        <div class="carousel-item">
                                            <a href="post_detail.html"><img class="d-block w-100" src="../assets/img/post/post-2.jpg" alt="" /></a>
                                        </div>
                                        <div class="carousel-item">
                                            <a href="post_detail.html"><img class="d-block w-100" src="../assets/img/post/post-3.jpg" alt="" /></a>
                                        </div>
                                    </div>
                                    <!-- end carousel-inner -->
                                    <!-- begin carousel-control -->
                                    <a class="carousel-control-prev" href="#carousel-post" role="button" data-bs-slide="prev">
                                        <span class="fa fa-chevron-left" aria-hidden="true"></span>
                                    </a>
                                    <a class="carousel-control-next" href="#carousel-post" role="button" data-bs-slide="next">
                                        <span class="fa fa-chevron-right" aria-hidden="true"></span>
                                    </a>
                                    <!-- end carousel-control -->
                                </div>
                                <!-- end carousel -->
                            </div>
                            <!-- end post-image -->
                            <!-- begin post-info -->
                            <div class="post-info">
                                <h4 class="post-title">
                                    <a href="post_detail.html">7 Days on Iceland's Ring Road for First-Time Visitors</a>
                                </h4>
                                <div class="post-by">
                                    Posted By <a href="#">Maya</a> <span class="divider">|</span> <a href="#">Ring Road</a>, <a href="#">South Coast</a>, <a href="#">Itinerary</a> <span class="divider">|</span> 2 Comments
                                </div>
                                <div class="post-desc">
                                    This first-timer route links Reykjavik, black-sand beaches, glacier lagoons, and waterfall detours
                                    into one manageable week. It focuses on realistic driving times, seasonal daylight, and the stops
                                    that feel worth pulling over for every single time [...]
                                </div>
                            </div>
                            <!-- end post-info -->
                            <!-- begin read-btn-container -->
                            <div class="read-btn-container">
                                <a href="post_detail.html">Read More <i class="fa fa-angle-double-right"></i></a>
                            </div>
                            <!-- end read-btn-container -->
                        </div>
                        <!-- end post-content -->
                    </li>
                    <li>
                        <!-- begin post-left-info -->
                        <div class="post-left-info">
                            <div class="post-date">
                                <span class="day">21</span>
                                <span class="month">OCT</span>
                            </div>
                            <div class="post-likes">
                                <i class="fa fa-heart text-theme"></i>
                                <span class="number">1,292</span>
                            </div>
                        </div>
                        <!-- end post-left-info -->
                        <!-- begin post-content -->
                        <div class="post-content">
                            <!-- begin post-image -->
                            <div class="post-image">
                                <a href="post_detail.html">
                                    <div class="post-image-cover" style="background-image: url('../assets/img/post/post-4.jpg');"></div>
                                </a>
                            </div>
                            <!-- end post-image -->
                            <!-- begin post-info -->
                            <div class="post-info">
                                <h4 class="post-title">
                                    <a href="post_detail.html">A South Coast Drive from Reykjavik to Jokulsarlon</a>
                                </h4>
                                <div class="post-by">
                                    Posted By <a href="#">Ethan</a> <span class="divider">|</span> <a href="#">Road Trips</a>, <a href="#">South Coast</a>, <a href="#">Waterfalls</a> <span class="divider">|</span> 12 Comments
                                </div>
                                <div class="post-desc">
                                    From Seljalandsfoss to Diamond Beach, this drive is packed with high-impact scenery. The guide maps
                                    out fuel stops, overnight towns, and the best moments to pause when the weather suddenly clears and
                                    the whole coast seems to glow [...]
                                </div>
                            </div>
                            <!-- end post-info -->
                            <!-- begin read-btn-container -->
                            <div class="read-btn-container">
                                <a href="post_detail.html" class="read-btn">Read More <i class="fa fa-angle-double-right"></i></a>
                            </div>
                            <!-- end read-btn-container -->
                        </div>
                        <!-- end post-content -->
                    </li>
                    <li>
                        <!-- begin post-left-info -->
                        <div class="post-left-info">
                            <div class="post-date">
                                <span class="day">18</span>
                                <span class="month">OCT</span>
                            </div>
                            <div class="post-likes">
                                <i class="fa fa-heart text-theme"></i>
                                <span class="number">1,743</span>
                            </div>
                        </div>
                        <!-- end post-left-info -->
                        <!-- begin post-content -->
                        <div class="post-content">
                            <!-- begin post-video -->
                            <div class="post-video">
                                <div class="ratio ratio-16x9">
                                    <iframe src="https://www.youtube.com/embed/9udylvYXRJI" allowfullscreen></iframe>
                                </div>
                            </div>
                            <!-- end post-video -->
                            <!-- begin post-info -->
                            <div class="post-info">
                                <h4 class="post-title">
                                    <a href="post_detail.html">What to Film During Golden Hour in Iceland</a>
                                </h4>
                                <div class="post-by">
                                    Posted By <a href="#">Lena</a> <span class="divider">|</span> <a href="#">Travel Video</a>, <a href="#">Iceland</a>, <a href="#">Golden Hour</a> <span class="divider">|</span> 18 Comments
                                </div>
                                <div class="post-desc">
                                    Iceland's low sun makes even simple roadside scenes look cinematic. This post covers easy shots for
                                    moss fields, reflective lagoons, and windy cliff edges, along with timing tips for making the most
                                    of long summer evenings or short winter light [...]
                                </div>
                            </div>
                            <!-- end post-info -->
                            <!-- begin read-btn-container -->
                            <div class="read-btn-container">
                                <a href="post_detail.html">Read More <i class="fa fa-angle-double-right"></i></a>
                            </div>
                            <!-- end read-btn-container -->
                        </div>
                        <!-- end post-content -->
                    </li>
                    <li>
                        <!-- begin post-left-info -->
                        <div class="post-left-info">
                            <div class="post-date">
                                <span class="day">12</span>
                                <span class="month">OCT</span>
                            </div>
                            <div class="post-likes">
                                <i class="fa fa-heart text-theme"></i>
                                <span class="number">3,673</span>
                            </div>
                        </div>
                        <!-- end post-left-info -->
                        <!-- begin post-content -->
                        <div class="post-content">
                            <!-- begin blockquote -->
                            <blockquote>
                                "Iceland teaches you to look twice: once at the landscape, and once again when the weather changes it."
                            </blockquote>
                            <!-- end blockquote -->
                            <!-- begin post-info -->
                            <div class="post-info">
                                <h4 class="post-title">
                                    <a href="post_detail.html">Why Iceland Rewards Travelers Who Leave Room in the Schedule</a>
                                </h4>
                                <div class="post-by">
                                    Posted By <a href="#">Noah</a> <span class="divider">|</span> <a href="#">Travel Tips</a>, <a href="#">Weather</a>, <a href="#">Slow Travel</a> <span class="divider">|</span> 6 Comments
                                </div>
                                <div class="post-desc">
                                    Some of Iceland's best moments arrive between the named stops: a patch of sunlight on a lava field,
                                    a roadside cafe, or a waterfall you only notice because you were not racing the clock. Here is why
                                    a lighter itinerary often leads to a better trip [...]
                                </div>
                            </div>
                            <!-- end post-info -->
                            <!-- begin read-btn-container -->
                            <div class="read-btn-container">
                                <a href="post_detail.html" class="read-btn">Read More <i class="fa fa-angle-double-right"></i></a>
                            </div>
                            <!-- begin read-btn-container -->
                        </div>
                        <!-- end post-content -->
                    </li>
                </ul>
                <!-- end post-list -->
                <div class="section-container">
                    <!-- begin pagination -->
                    <div class="pagination-container">
                        <ul class="pagination justify-content-center">
                            <li class="page-item disabled"><a class="page-link" href="javascript:;">Prev</a></li>
                            <li class="page-item"><a class="page-link active" href="javascript:;">1</a></li>
                            <li class="page-item"><a class="page-link" href="javascript:;">2</a></li>
                            <li class="page-item"><a class="page-link" href="javascript:;">3</a></li>
                            <li class="page-item"><span class="text">...</span></li>
                            <li class="page-item"><a class="page-link" href="javascript:;">1797</a></li>
                            <li class="page-item"><a class="page-link" href="javascript:;">Next</a></li>
                        </ul>
                    </div>
                    <!-- end pagination -->
                </div>
            </div>
            <!-- end col-9 -->
            <!-- begin col-3 -->
            <div class="col-lg-3">
                <!-- begin section-container -->
                <div class="section-container">
                    <div class="position-relative">
                        <input type="text" class="form-control" placeholder="Search Our Stories..." />
                        <button class="btn btn-link link-secondary position-absolute top-0 end-0" type="button"><i class="fa fa-search"></i></button>
                    </div>
                </div>
                <!-- end section-container -->
                <!-- begin section-container -->
                <div class="section-container">
                    <h4 class="section-title">
                        <span>Categories</span>
                        <a href="#" class="link-secondary">View <i class="fa fa-chevron-right small ms-1"></i></a>
                    </h4>
                    <ul class="sidebar-list">
                        <li><a href="#">Ring Road (18)</a></li>
                        <li><a href="#">South Coast (24)</a></li>
                        <li><a href="#">Waterfalls (31)</a></li>
                        <li><a href="#">Reykjavik (14)</a></li>
                        <li><a href="#">Hidden Hot Springs (27)</a></li>
                        <li><a href="#">Packing Tips (36)</a></li>
                    </ul>
                </div>
                <!-- end section-container -->
                <!-- begin section-container -->
                <div class="section-container">
                    <h4 class="section-title">
                        <span>Recent Posts</span>
                        <a href="#" class="link-secondary">View <i class="fa fa-chevron-right small ms-1"></i></a>
                    </h4>
                    <ul class="sidebar-recent-post">
                        <li>
                            <div class="info">
                                <h4 class="title"><a href="#">48 Hours in Reykjavik: Cafes, Harbors, and Cozy Corners</a></h4>
                                <div class="date">23 April 2026</div>
                            </div>
                        </li>
                        <li>
                            <div class="info">
                                <h4 class="title"><a href="#">A Slow Weekend on Iceland's Snæfellsnes Peninsula</a></h4>
                                <div class="date">16 April 2026</div>
                            </div>
                        </li>
                        <li>
                            <div class="info">
                                <h4 class="title"><a href="#">Where to Eat Your Way Around Reykjavik in One Day</a></h4>
                                <div class="date">7 April 2026</div>
                            </div>
                        </li>
                        <li>
                            <div class="info">
                                <h4 class="title"><a href="#">The Most Scenic South Coast Drive Stops in Iceland</a></h4>
                                <div class="date">20 March 2026</div>
                            </div>
                        </li>
                        <li>
                            <div class="info">
                                <h4 class="title"><a href="#">5 Hidden Hot Springs Worth the Detour in Iceland</a></h4>
                                <div class="date">5 March 2026</div>
                            </div>
                        </li>
                    </ul>
                </div>
                <!-- end section-container -->
                <!-- begin section-container -->
                <div class="section-container">
                    <h4 class="section-title"><span>Follow Us</span></h4>
                    <ul class="sidebar-social-list">
                        <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                        <li><a href="#"><i class="fab fa-facebook"></i></a></li>
                        <li><a href="#"><i class="fab fa-google-plus"></i></a></li>
                        <li><a href="#"><i class="fab fa-facebook-messenger"></i></a></li>
                        <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                    </ul>
                </div>
                <!-- end section-container -->

            </div>
            <!-- end col-3 -->
        </div>
        <!-- end row -->
    </div>
    <!-- end container -->
</div>
<!-- end #appContent -->

<?= $this->include('blog/layout/footer') ?>

<?= $this->include('blog/layout/footer-copyright') ?>

<!-- ================== BEGIN core-js ================== -->
<script src="https://code.iconify.design/iconify-icon/3.0.0/iconify-icon.min.js"></script>
<script src="<?php echo base_url('assets/js/blog/vendor.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/js/blog/app.min.js'); ?>"></script>
<!-- ================== END core-js ================== -->

</body>
</html>
