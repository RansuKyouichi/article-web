<?php

namespace App\Laravel\Controllers\Api\Admin;

use App\Laravel\Controllers\Api\Controller;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Traits\ResponseGenerator;
use App\Laravel\Transformers\AdminTransformer;
use App\Laravel\Transformers\TransformerManager;
use Illuminate\Support\Facades\Log;

class AuthenticationController extends Controller
{
    use ResponseGenerator;

    protected $data, $guard,$response, $response_code, $transformer;

    public function __construct()
    {
        parent::__construct();

        $this->guard = 'api_admin';
        $this->transformer = new TransformerManager();

        $this->response = [
            'msg' => 'Bad Request.',
            'status' => false,
            'status_code' => 'BAD_REQUEST',
        ];

        $this->response_code = 400;
    }

    /**
     * Admin Login
     */
    public function login(PageRequest $request)
    {
        try {
            $credentials = [
                'email' => strtolower($request->input('email')),
                'password' => $request->input('password'),
            ];

            if (!$token = auth($this->guard)->attempt($credentials)) {
                $this->response['status'] = false;
                $this->response['status_code'] = 'UNAUTHORIZED';
                $this->response['msg'] = 'Invalid admin credentials.';
                $this->response_code = 401;

            } else {
                $admin = auth($this->guard)->user();

                $this->response['status'] = true;
                $this->response['status_code'] = 'LOGIN_SUCCESS';
                $this->response['msg'] = "Welcome {$admin->first_name}!";
                $this->response['token'] = $token;
                $this->response['token_type'] = 'Bearer';
                $this->response['data'] = $this->transformer->transform($admin, new AdminTransformer(), 'item');

                $this->response_code = 200;
            }

        } catch (\Throwable $e) {
            Log::error('ADMIN_API_LOGIN_ERROR', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            $this->response['status'] = false;
            $this->response['status_code'] = 'SERVER_ERROR';
            $this->response['msg'] = 'Unable to process admin login at this time.';
            $this->response_code = 500;
        }

        return response()->json(
            $this->api_response($this->response),
            $this->response_code
        );
    }

    /**
     * Check Admin Login
     */
    public function check_login(PageRequest $request)
    {
        try {
            $admin = auth($this->guard)->user();

            if (!$admin) {
                $this->response['status'] = false;
                $this->response['status_code'] = 'UNAUTHORIZED';
                $this->response['msg'] = 'Invalid or expired admin token.';
                $this->response_code = 401;

            } else {
                $this->response['status'] = true;
                $this->response['status_code'] = 'LOGIN_SUCCESS';
                $this->response['msg'] = "Welcome {$admin->first_name}!";
                $this->response['data'] = $this->transformer->transform($admin, new AdminTransformer(), 'item');

                $this->response_code = 200;
            }

        } catch (\Throwable $e) {
            Log::error('ADMIN_API_CHECK_LOGIN_ERROR', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            $this->response['status'] = false;
            $this->response['status_code'] = 'SERVER_ERROR';
            $this->response['msg'] = 'Unable to verify the admin session.';
            $this->response_code = 500;
        }

        return response()->json(
            $this->api_response($this->response),
            $this->response_code
        );
    }

    /**
     * Refresh Admin Token
     */
    public function refresh_token(PageRequest $request)
    {
        try {
            $admin = auth($this->guard)->user();

            if (!$admin) {
                $this->response['status'] = false;
                $this->response['status_code'] = 'UNAUTHORIZED';
                $this->response['msg'] = 'Invalid or expired admin token.';
                $this->response_code = 401;

            } else {
                $new_token = auth($this->guard)->refresh();

                $this->response['status'] = true;
                $this->response['status_code'] = 'ACCESS_TOKEN_UPDATED';
                $this->response['msg'] = 'New admin access token assigned.';
                $this->response['token'] = $new_token;
                $this->response['token_type'] = 'Bearer';

                $this->response_code = 200;
            }

        } catch (\Throwable $e) {
            Log::error('ADMIN_API_REFRESH_TOKEN_ERROR', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            $this->response['status'] = false;
            $this->response['status_code'] = 'SERVER_ERROR';
            $this->response['msg'] = 'Unable to refresh the admin access token.';
            $this->response_code = 500;
        }

        return response()->json(
            $this->api_response($this->response),
            $this->response_code
        );
    }

    /**
     * Admin Logout
     */
    public function logout(PageRequest $request)
    {
        try {
            $admin = auth($this->guard)->user();

            if (!$admin) {
                $this->response['status'] = false;
                $this->response['status_code'] = 'UNAUTHORIZED';
                $this->response['msg'] = 'Invalid or expired admin token.';
                $this->response_code = 401;

            } else {
                auth($this->guard)->logout(true);

                $this->response['status'] = true;
                $this->response['status_code'] = 'LOGOUT_SUCCESS';
                $this->response['msg'] = 'Admin session closed.';
                $this->response_code = 200;
            }

        } catch (\Throwable $e) {
            Log::error('ADMIN_API_LOGOUT_ERROR', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            $this->response['status'] = false;
            $this->response['status_code'] = 'SERVER_ERROR';
            $this->response['msg'] = 'Unable to close the admin session.';
            $this->response_code = 500;
        }

        return response()->json(
            $this->api_response($this->response),
            $this->response_code
        );
    }
}