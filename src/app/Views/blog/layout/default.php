<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Color Admin | Blog Concept Front End Theme</title>
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" name="viewport" />
    <meta content="" name="description" />
    <meta content="" name="author" />

    <!-- ================== BEGIN BASE CSS STYLE ================== -->
    <link href="../assets/css/blog/vendor.min.css" rel="stylesheet" />
    <link href="../assets/css/blog/app.min.css" rel="stylesheet" />
    <!-- ================== END core-css ================== -->

</head>
<body>
<!-- BEGIN #appTopNav -->
<div id="appTopNav" class="app-top-nav app-header-fixed-top" data-bs-theme="dark">
    <!-- BEGIN container -->
    <div class="container">
        <div class="d-flex align-items-center">
            <div class="nav navbar-nav flex-1">
                <li class="nav-item dropdown dropdown-hover">
                    <a href="#" data-bs-toggle="dropdown" class="nav-link d-flex gap-2 align-items-center ps-0">
                        <iconify-icon icon="flag:gb-4x3" class="fs-5"></iconify-icon> English<b class="caret"></b>
                    </a>
                    <div class="dropdown-menu">
                        <a href="#" class="dropdown-item d-flex align-items-center gap-2 fw-semibold small"><iconify-icon icon="flag:gb-4x3" class="fs-5"></iconify-icon> English</a>
                        <a href="#" class="dropdown-item d-flex align-items-center gap-2 fw-semibold small"><iconify-icon icon="flag:de-4x3" class="fs-5"></iconify-icon> German</a>
                        <a href="#" class="dropdown-item d-flex align-items-center gap-2 fw-semibold small"><iconify-icon icon="flag:es-4x3" class="fs-5"></iconify-icon> Spanish</a>
                        <a href="#" class="dropdown-item d-flex align-items-center gap-2 fw-semibold small"><iconify-icon icon="flag:fr-4x3" class="fs-5"></iconify-icon> French</a>
                        <a href="#" class="dropdown-item d-flex align-items-center gap-2 fw-semibold small"><iconify-icon icon="flag:cn-4x3" class="fs-5"></iconify-icon> Chinese</a>
                    </div>
                </li>
                <li class="nav-item ms-auto ms-lg-0"><a href="#">Customer Care</a></li>
                <li class="nav-item"><a href="#" class="pe-0">Order Tracker</a></li>
            </div>
            <ul class="nav navbar-nav navbar-end d-none d-lg-flex">
                <li class="nav-item d-lg-block d-none"><a href="#">Career</a></li>
                <li class="nav-item d-lg-block d-none"><a href="#">Our Forum</a></li>
                <li class="nav-item d-lg-block d-none"><a href="#">Newsletter</a></li>
                <li class="nav-item"><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                <li class="nav-item"><a href="#"><i class="fab fa-twitter"></i></a></li>
                <li class="nav-item"><a href="#"><i class="fab fa-instagram"></i></a></li>
                <li class="nav-item"><a href="#"><i class="fab fa-dribbble"></i></a></li>
                <li class="nav-item"><a href="#"><i class="fab fa-google"></i></a></li>
            </ul>
        </div>
    </div>
    <!-- END container -->
</div>
<!-- END #appTopNav -->
<!-- begin #appHeader -->
<div id="appHeader" class="app-header app-header-fixed-top navbar navbar-expand-lg">
    <!-- begin container -->
    <div class="container">
        <!-- begin navbar-brand -->
        <a href="index.html" class="navbar-brand">
            <span class="brand-logo"></span>
            <span class="brand-text">
					COLOR ADMIN
				</span>
        </a>
        <!-- end navbar-brand -->
        <!-- begin navbar-toggle -->
        <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#header-navbar">
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
        </button>
        <!-- end navbar-toggle -->
        <!-- begin navbar-collapse -->
        <div class="collapse navbar-collapse" id="header-navbar">
            <ul class="nav navbar-nav ms-lg-auto">
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link" data-bs-toggle="dropdown">HOME <b class="caret"></b></a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="index_transparent_header.html">Page with Transparent Header</a>
                        <a class="dropdown-item" href="index_inverse_header.html">Page with Inverse Header</a>
                        <a class="dropdown-item" href="index.html">Default Header</a>
                    </div>
                </li>
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link" data-bs-toggle="dropdown">POSTS <b class="caret"></b></a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="post_grid.html">Page with Grid View Blog Post</a>
                        <a class="dropdown-item" href="post_without_sidebar.html">Page without Sidebar</a>
                    </div>
                </li>
                <li class="nav-item"><a href="about_me.html" class="nav-link">ABOUT ME</a></li>
                <li class="nav-item"><a href="contact_us.html" class="nav-link">CONTACT US</a></li>
                <li class="nav-item"><a href="https://wrapmarket.com/item/color-admin-admin-template-front-end-WB0N89JMK" class="nav-link">PURCHASE</a></li>
            </ul>
        </div>
        <!-- end navbar-collapse -->
    </div>
    <!-- end container -->
</div>
<!-- end #appHeader -->

<!-- begin #appPageTitle -->
<div id="appPageTitle" class="app-page-title has-bg">
    <div class="bg-cover bg-size-cover bg-position-center" style="background: url(../assets/img/cover/cover-4.jpg)"></div>
    <div class="container">
        <h1>Official Color Admin Blog</h1>
        <p>Blog Concept Front End Page</p>
    </div>
</div>
<!-- end #appPageTitle -->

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

<!-- BEGIN theme-panel -->
<div class="app-theme-panel">
    <a href="javascript:;" data-toggle="app-theme-panel-expand" class="app-theme-collapse-btn"><i class="fa fa-cog"></i></a>
    <div class="app-theme-panel-content">
        <div class="app-theme-list">
            <div class="app-theme-list-item"><a href="javascript:;" class="bg-red" data-theme-class="theme-red" data-toggle="app-theme-selector" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-container="body" data-bs-title="Red" data-original-title="" title=""></a></div>
            <div class="app-theme-list-item"><a href="javascript:;" class="bg-pink" data-theme-class="theme-pink" data-toggle="app-theme-selector" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-container="body" data-bs-title="Pink" data-original-title="" title=""></a></div>
            <div class="app-theme-list-item"><a href="javascript:;" class="bg-orange" data-theme-class="theme-orange" data-toggle="app-theme-selector" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-container="body" data-bs-title="Orange" data-original-title="" title=""></a></div>
            <div class="app-theme-list-item"><a href="javascript:;" class="bg-yellow" data-theme-class="theme-yellow" data-toggle="app-theme-selector" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-container="body" data-bs-title="Yellow" data-original-title="" title=""></a></div>
            <div class="app-theme-list-item"><a href="javascript:;" class="bg-lime" data-theme-class="theme-lime" data-toggle="app-theme-selector" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-container="body" data-bs-title="Lime" data-original-title="" title=""></a></div>
            <div class="app-theme-list-item"><a href="javascript:;" class="bg-green" data-theme-class="theme-green" data-toggle="app-theme-selector" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-container="body" data-bs-title="Green" data-original-title="" title=""></a></div>
            <div class="app-theme-list-item active"><a href="javascript:;" class="bg-teal" data-theme-class="" data-toggle="app-theme-selector" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-container="body" data-bs-title="Default" data-original-title="" title=""></a></div>
            <div class="app-theme-list-item"><a href="javascript:;" class="bg-cyan" data-theme-class="theme-cyan" data-toggle="app-theme-selector" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-container="body" data-bs-title="Aqua" data-original-title="" title=""></a></div>
            <div class="app-theme-list-item"><a href="javascript:;" class="bg-blue" data-theme-class="theme-blue" data-toggle="app-theme-selector" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-container="body" data-bs-title="Blue" data-original-title="" title=""></a></div>
            <div class="app-theme-list-item"><a href="javascript:;" class="bg-purple" data-theme-class="theme-purple" data-toggle="app-theme-selector" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-container="body" data-bs-title="Purple" data-original-title="" title=""></a></div>
            <div class="app-theme-list-item"><a href="javascript:;" class="bg-indigo" data-theme-class="theme-indigo" data-toggle="app-theme-selector" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-container="body" data-bs-title="Indigo" data-original-title="" title=""></a></div>
            <div class="app-theme-list-item"><a href="javascript:;" class="bg-gray-500" data-theme-class="theme-gray-500" data-toggle="app-theme-selector" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-container="body" data-bs-title="Gray" data-original-title="" title=""></a></div>
        </div>
        <div class="row">
            <div class="col-9 control-label text-dark fw-bold">
                <div class="d-flex">Dark Mode <span class="badge bg-primary ms-2 position-relative py-4px px-6px d-flex align-items-center rounded-1">NEW</span></div>
                <div class="lh-sm fs-12px">
                    <small class="text-dark opacity-50">
                        Adjust the appearance to reduce glare and give your eyes a break.
                    </small>
                </div>
            </div>
            <div class="col-3 d-flex">
                <div class="form-check form-switch ms-auto mb-0 mt-2px">
                    <input type="checkbox" class="form-check-input" name="app-theme-dark-mode" id="appThemeDarkMode" value="1" />
                    <label class="form-check-label" for="appThemeDarkMode"></label>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-9 control-label text-dark fw-bold">
                <div class="d-flex">RTL Mode <span class="badge bg-primary ms-2 position-relative py-4px px-6px d-flex align-items-center rounded-1">NEW</span></div>
                <div class="lh-sm fs-12px">
                    <small class="text-dark opacity-50">
                        Flip the layout direction to support right-to-left languages.
                    </small>
                </div>
            </div>
            <div class="col-3 d-flex">
                <div class="form-check form-switch ms-auto mb-0 mt-2px">
                    <input type="checkbox" class="form-check-input" name="app-theme-rtl-mode" id="appThemeRtlMode" value="1" />
                    <label class="form-check-label" for="appThemeRtlMode"></label>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- END theme-panel -->

<!-- ================== BEGIN core-js ================== -->
<script src="https://code.iconify.design/iconify-icon/3.0.0/iconify-icon.min.js"></script>
<script src="assets/js/blog/vendor.min.js"></script>
<script src="assets/js/blog/app.min.js"></script>
<!-- ================== END core-js ================== -->

</body>
</html>
