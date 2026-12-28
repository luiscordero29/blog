<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Color Admin | Auth Classic - Sign In</title>
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" name="viewport" />
    <meta content="" name="description" />
    <meta content="" name="author" />

    <!-- ================== BEGIN core-css ================== -->
    <link href="<?php echo base_url('assets/css/admin/vendor.min.css'); ?>" rel="stylesheet" />
    <link href="<?php echo base_url('assets/css/admin/default/app.min.css'); ?>" rel="stylesheet" />
    <!-- ================== END core-css ================== -->
</head>
<body class='pace-top'>
<!-- BEGIN #loader -->
<div id="loader" class="app-loader">
    <span class="spinner"></span>
</div>
<!-- END #loader -->

<!-- BEGIN #app -->
<div id="app" class="app app-full-height app-without-header">
    <!-- BEGIN auth -->
    <div class="auth auth-classic">
        <!-- BEGIN auth-container -->
        <div class="auth-container">
            <!-- BEGIN auth-content -->
            <div class="auth-content">
                <?php
                    $attributes = ['name' => 'login_form'];
                    echo form_open('/admin/login', $attributes);
                    echo csrf_field();
                ?>
                    <h1 class="text-center">Sign In</h1>
                    <div class="text-muted text-center mb-4">
                        For your protection, please verify your identity.
                    </div>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <p><?= esc(session()->getFlashdata('error')) ?></p>
                        </div>
                    <?php endif; ?>

                    <div class="mb-3 pb-1">
                        <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            class="form-control form-control-lg h-45px fs-15px"
                            value="<?php echo esc(old('email'), 'attr'); ?>"
                            placeholder="username@address.com"
                            name="email"
                            required>
                    </div>
                    <div class="mb-3 pb-1">
                        <div class="d-flex">
                            <label
                                for="password"
                                class="form-label">
                                    Password <span class="text-danger">*</span>
                            </label>
                            <a href="auth_classic_reset_password.html" class="ms-auto link-dark fw-bold">Forgot password?</a>
                        </div>
                        <input
                            type="password"
                            class="form-control form-control-lg h-45px fs-15px"
                            value=""
                            placeholder="Enter your password"
                            name="password"
                            required
                        >
                    </div>
                    <div class="mb-3 pb-1">
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" value="" id="customCheck1">
                            <label class="form-check-label fw-500" for="customCheck1">Remember me</label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <button type="submit" class="btn btn-theme btn-lg fw-bold d-flex align-items-center justify-content-center w-100 h-45px">Sign In</button>
                    </div>
                    <div class="text-center text-secondary">
                        Don't have an account yet? <a href="auth_classic_sign_up.html" class="link-dark fw-bold">Sign up</a>.
                    </div>
                <?php echo form_close(); ?>
            </div>
            <!-- END auth-content -->
        </div>
        <!-- END auth-container -->
    </div>
    <!-- END auth -->

    <!-- BEGIN scroll-top-btn -->
    <a href="javascript:;" class="btn btn-icon btn-circle btn-theme btn-scroll-to-top" data-toggle="scroll-to-top"><i class="fa fa-angle-up"></i></a>
    <!-- END scroll-top-btn -->

</div>
<!-- END #app -->

<!-- ================== BEGIN core-js ================== -->
<script src="https://code.iconify.design/iconify-icon/3.0.0/iconify-icon.min.js"></script>
<script src="<?php echo base_url('assets/js/admin/vendor.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/js/admin/app.min.js'); ?>"></script>
<!-- ================== END core-js ================== -->
</body>
</html>