<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AuthorModel;
use CodeIgniter\HTTP\ResponseInterface;
use Ramsey\Uuid\Uuid;

class AuthAdmin extends BaseController
{

    private array $log;

    public function __construct()
    {
        $this->log = array(
            'class' => 'AuthAdmin',
            'method' => 'index',
            'action' => 'index',
            'extraid' => Uuid::uuid4()->toString(),
            'log' => ''
        );
    }

    public function index()
    {
        return view('admin/auth/login');
    }

    public function authenticate()
    {
        $this->log['method'] = 'authenticate';

        $rules = [
            'email'    => 'required|valid_email|max_length[255]',
            'password' => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Introduce un correo y una contraseña válidos.');
        }

        $email = trim($this->request->getPost('email'));
        $password = $this->request->getPost('password');

        $author = (new AuthorModel())
            ->where('email', $email)
            ->first();

        $this->log['action'] = 'FindAuthor';
        $this->log['log'] = $author;
        logger('info', $this->log);

        if (
            ! $author
            || empty($author['password_hash'])
            || ! password_verify($password, $author['password_hash'])
        ) {
            $message = 'Credenciales incorrectas.';
            $this->log['action'] = 'CheckCredentials';
            $this->log['log'] = $message;
            logger('error', $this->log);
            return redirect()->back()->with('error', $message);
        }

        // Evita reutilizar el identificador de sesión anterior al login.
        session()->regenerate(true);

        $payloadAuthor = [
            'author_id'   => $author['author_id'],
            'author_name' => $author['display_name'],
            'logged_in'   => true,
        ];

        $this->log['action'] = 'payloadAuthor';
        $this->log['log'] = $payloadAuthor;
        logger('info', $this->log);

        $tokenAuthor = jwt_encode($payloadAuthor);

        $this->log['action'] = 'tokenAuthor';
        $this->log['log'] = $tokenAuthor;
        logger('info', $this->log);

        session()->set([
            'author'   => $tokenAuthor,
        ]);

        $this->log['action'] = 'redirect';
        $this->log['log'] = '';
        logger('info', $this->log);

        return redirect()->to('/admin');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/admin/login');
    }
}
