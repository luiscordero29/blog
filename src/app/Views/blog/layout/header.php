<!-- begin #appHeader -->
<div id="appHeader" class="app-header app-header-fixed-top navbar navbar-expand-lg">
    <!-- begin container -->
    <div class="container">
        <!-- begin navbar-brand -->
        <a href="<?php echo site_url('/'); ?>" class="navbar-brand">
            <span class="brand-text">
                luiscordero29.com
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
                <li class="nav-item">
                    <a href="<?php echo site_url('/'); ?>" class="nav-link">
                        <?php echo lang('Blog.nav-item-blog'); ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo site_url('/about-me'); ?>" class="nav-link">
                        <?php echo lang('Blog.nav-item-about'); ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo site_url('/contact-us'); ?>" class="nav-link">
                        <?php echo lang('Blog.nav-item-contact'); ?>
                    </a>
                </li>
            </ul>
        </div>
        <!-- end navbar-collapse -->
    </div>
    <!-- end container -->
</div>
<!-- end #appHeader -->