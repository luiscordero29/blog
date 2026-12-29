<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class AdminPaths extends BaseConfig
{
    public string $login = '/admin/auth/login';
    public string $logout = '/admin/auth/logout';
    public string $register = '/admin/auth/register';
    public string $forgotPassword = 'auth/forgot-password';
    public string $resetPassword = 'auth/reset-password';

    public string $admin = '/admin';
}