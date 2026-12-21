<!-- BEGIN #appTopNav -->
<div id="appTopNav" class="app-top-nav app-header-fixed-top" data-bs-theme="dark">
    <!-- BEGIN container -->
    <div class="container">
        <div class="d-flex align-items-center">
            <div class="nav navbar-nav flex-1">
                <li class="nav-item dropdown dropdown-hover">
                    <a href="#" data-bs-toggle="dropdown" class="nav-link d-flex gap-2 align-items-center ps-0">
                        <?php if($current_locale == 'en'): ?>
                            <iconify-icon icon="circle-flags:us" class="fs-5"></iconify-icon>
                            <?php echo lang('Blog.lang-en'); ?>
                        <?php endif; ?>
                        <?php if($current_locale == 'es'): ?>
                            <iconify-icon icon="fa6-solid:earth-americas" class="fs-5"></iconify-icon>
                            <?php echo lang('Blog.lang-sp'); ?>
                        <?php endif; ?>
                        <?php if($current_locale == 'pt-BR'): ?>
                            <iconify-icon icon="circle-flags:br" class="fs-5"></iconify-icon>
                            <?php echo lang('Blog.lang-pt'); ?>
                        <?php endif; ?>
                        <b class="caret"></b>
                    </a>
                    <div class="dropdown-menu">
                        <a href="<?php echo site_url('lang/en'); ?>" class="dropdown-item d-flex align-items-center gap-2 fw-semibold small">
                            <iconify-icon icon="circle-flags:us" class="fs-5"></iconify-icon> <?php echo lang('Blog.lang-en'); ?>
                        </a>
                        <a href="<?php echo site_url('lang/es'); ?>" class="dropdown-item d-flex align-items-center gap-2 fw-semibold small">
                            <iconify-icon icon="fa6-solid:earth-americas" class="fs-5"></iconify-icon> <?php echo lang('Blog.lang-sp'); ?>
                        </a>
                        <a href="<?php echo site_url('lang/pt-BR'); ?>" class="dropdown-item d-flex align-items-center gap-2 fw-semibold small">
                            <iconify-icon icon="circle-flags:br" class="fs-5"></iconify-icon> <?php echo lang('Blog.lang-pt'); ?>
                        </a>
                    </div>
                </li>
                <li class="nav-item ms-auto ms-lg-0">
                    <a href="https://bitxely.com/">Bitxely</a>
                </li>
            </div>
            <ul class="nav navbar-nav navbar-end d-none d-lg-flex">
                <?php /*
                <li class="nav-item d-lg-block d-none"><a href="#">Career</a></li>
                <li class="nav-item d-lg-block d-none"><a href="#">Our Forum</a></li>
                <li class="nav-item d-lg-block d-none"><a href="#">Newsletter</a></li>
                */ ?>
                <li class="nav-item"><a href="https://www.facebook.com/luiscordero29/"><i class="fab fa-facebook-f"></i></a></li>
                <li class="nav-item"><a href="https://x.com/luiscordero29/"><i class="fab fa-x"></i></a></li>
                <li class="nav-item"><a href="https://www.instagram.com/luiscordero29/"><i class="fab fa-instagram"></i></a></li>
                <li class="nav-item"><a href="https://www.linkedin.com/in/luiscordero29/"><i class="fab fa-linkedin"></i></a></li>
                <li class="nav-item"><a href="https://www.upwork.com/freelancers/luiscordero29/"><i class="fab fa-upwork"></i></a></li>
            </ul>
        </div>
    </div>
    <!-- END container -->
</div>
<!-- END #appTopNav -->