<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Code Admin | Login</title>
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" name="viewport" />
    <meta content="Administrador Codeigniter p" name="description" />
    <meta content="" name="author" />
    <!-- ================== BEGIN core-css ================== -->
    <link href="<?php echo base_url('assets/css/admin/vendor.min.css'); ?>" rel="stylesheet" />
    <link href="<?php echo base_url('assets/css/admin/app.min.css'); ?>" rel="stylesheet" />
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
                    echo form_open(url_to('admin.auth.authenticate'), $attributes);
                    echo csrf_field();
                ?>
                    <h1 class="text-center">
                        <?php echo lang('Admin.auth-login-title'); ?>
                    </h1>
                    <div class="text-muted text-center mb-4">
                        <?php echo lang('Admin.auth-login-subtitle'); ?>
                    </div>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <p><?= esc(session()->getFlashdata('error')) ?></p>
                        </div>
                    <?php endif; ?>

                    <div class="mb-3 pb-1">
                        <?php
                            echo form_label(
                                lang('Admin.auth-login-form-email-label') . ' <span class="text-danger">*</span>',
                                'email',
                                ['class' => 'form-label']
                            );
                            $data = [
                                'type' => 'text',
                                'name' => 'email',
                                'id' => 'email',
                                'value' => esc(old('email'), 'attr'),
                                'class' => 'form-control form-control-lg h-45px fs-15px',
                                'placeholder' => lang('Admin.auth-login-form-password-placeholder'),
                                'required' => true,
                            ];
                            echo form_input($data);
                        ?>
                    </div>
                    <div class="mb-3 pb-1">
                        <div class="d-flex">
                            <?php
                                echo form_label(
                                    lang('Admin.auth-login-form-password-label') . ' <span class="text-danger">*</span>',
                                    'pass',
                                    ['class' => 'form-label']
                                );
                            ?>
                            <a href="<?php site_url('/admin/auth/reset'); ?>" class="ms-auto link-dark fw-bold">
                                <?php echo lang('Admin.auth-login-form-link-reset-password'); ?>
                            </a>
                        </div>
                        <?php
                            $data = [
                                'type' => 'password',
                                'name' => 'password',
                                'id' => 'password',
                                'value' => esc(old('password'), 'attr'),
                                'class' => 'form-control form-control-lg h-45px fs-15px',
                                'placeholder' => lang('Admin.auth-login-form-password-label'),
                                'required' => true,
                            ];
                            echo form_input($data);
                        ?>
                    </div>
                    <div class="mb-3 pb-1">
                        <div class="form-check mb-0">
                            <?php
                                $data = [
                                    'name' => 'remember',
                                    'id' => 'customCheck1',
                                    'value' => 'accept',
                                    'checked' => false,
                                    'class' => 'form-check-input',
                                ];
                                echo form_checkbox($data);
                                echo form_label(
                                    lang('Admin.auth-login-form-remember-me-label'),
                                    'remember',
                                    ['class' => 'form-check-label fw-500']
                                );
                            ?>
                        </div>
                    </div>
                    <div class="mb-3">
                        <?php
                            echo form_submit(
                                'submit',
                                lang('Admin.auth-login-form-submit'),
                                ['class' => 'btn btn-theme btn-lg fw-bold d-flex align-items-center justify-content-center w-100 h-45px']
                            );
                        ?>
                    </div>
                    <div class="text-center text-secondary">
                        <?php echo lang('Admin.auth-login-action-register'); ?>
                        <a href="<?php site_url('/admin/auth/register'); ?>" class="link-dark fw-bold">
                            <?php echo lang('Admin.auth-login-action-register-link'); ?>
                        </a>.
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