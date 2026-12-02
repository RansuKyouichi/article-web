<?php

namespace App\Laravel\Controllers\Api\User;

use App\Laravel\Controllers\Api\Controller;
use App\Laravel\Models\User;
use App\Laravel\Requests\Api\RegisterRequest;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Traits\ResponseGenerator;
use App\Laravel\Transformers\UserTransformer;
use App\Laravel\Transformers\TransformerManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    use ResponseGenerator;

    protected $data, $guard,$response, $response_code, $transformer;

    public function __construct()
    {
        parent::__construct();

        $this->guard = 'api';
        $this->transformer = new TransformerManager();

        $this->response = [
            'msg' => 'Bad Request.',
            'status' => false,
            'status_code' => 'BAD_REQUEST',
        ];

        $this->response_code = 400;
    }

    /**
     * User Registration
     */
    public function register(RegisterRequest $request, $format = null)
    {
        DB::beginTransaction();

        try {
            $user = new User();
            $user->email = strtolower($request->input('email'));
            $user->first_name = strtoupper($request->input('first_name'));
            $user->last_name = strtoupper($request->input('last_name'));
            $user->password = bcrypt($request->input('password'));
            $user->save();

            DB::commit();

            $this->response['status'] = true;
            $this->response['status_code'] = 'REGISTERED';
            $this->response['msg'] = 'Successfully registered.';
            $this->response_code = 201;

        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error('USER_API_REGISTER_ERROR', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            $this->response['status'] = false;
            $this->response['status_code'] = 'SERVER_ERROR';
            $this->response['msg'] = 'An unexpected server error occurred.';
            $this->response_code = 500;
        }

        return response()->json(
            $this->api_response($this->response),
            $this->response_code
        );
    }

    /**
     * User Login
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
                $this->response['msg'] = 'Invalid account credentials.';
                $this->response_code = 401;

            } else {
                $user = auth($this->guard)->user();

                $this->response['status'] = true;
                $this->response['status_code'] = 'LOGIN_SUCCESS';
                $this->response['msg'] = "Hi {$user->first_name}!";
                $this->response['token'] = $token;
                $this->response['token_type'] = 'Bearer';
                $this->response['data'] = $this->transformer->transform($user, new UserTransformer(), 'item');

                $this->response_code = 200;
            }

        } catch (\Throwable $e) {
            Log::error('USER_API_LOGIN_ERROR', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            $this->response['status'] = false;
            $this->response['status_code'] = 'SERVER_ERROR';
            $this->response['msg'] = 'Unable to process login at this time.';
            $this->response_code = 500;
        }

        return response()->json(
            $this->api_response($this->response),
            $this->response_code
        );
    }

    /**
     * Check User Login
     */
    public function check_login(PageRequest $request)
    {
        try {
            $user = auth($this->guard)->user();

            if (!$user) {
                $this->response['status'] = false;
                $this->response['status_code'] = 'UNAUTHORIZED';
                $this->response['msg'] = 'Invalid or expired token.';
                $this->response_code = 401;

            } else {
                $this->response['status'] = true;
                $this->response['status_code'] = 'LOGIN_SUCCESS';
                $this->response['msg'] = "Welcome {$user->first_name}!";
                $this->response['data'] = $this->transformer->transform($user, new UserTransformer(), 'item');

                $this->response_code = 200;
            }

        } catch (\Throwable $e) {
            Log::error('USER_API_CHECK_LOGIN_ERROR', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            $this->response['status'] = false;
            $this->response['status_code'] = 'SERVER_ERROR';
            $this->response['msg'] = 'Unable to verify the login session.';
            $this->response_code = 500;
        }

        return response()->json(
            $this->api_response($this->response),
            $this->response_code
        );
    }

    /**
     * Refresh User Token
     */
    public function refresh_token(PageRequest $request)
    {
        try {
            $user = auth($this->guard)->user();

            if (!$user) {
                $this->response['status'] = false;
                $this->response['status_code'] = 'UNAUTHORIZED';
                $this->response['msg'] = 'Invalid or expired token.';
                $this->response_code = 401;

            } else {
                $new_token = auth($this->guard)->refresh();

                $this->response['status'] = true;
                $this->response['status_code'] = 'ACCESS_TOKEN_UPDATED';
                $this->response['msg'] = 'New access token assigned.';
                $this->response['token'] = $new_token;
                $this->response['token_type'] = 'Bearer';

                $this->response_code = 200;
            }

        } catch (\Throwable $e) {
            Log::error('USER_API_REFRESH_TOKEN_ERROR', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            $this->response['status'] = false;
            $this->response['status_code'] = 'SERVER_ERROR';
            $this->response['msg'] = 'Unable to refresh the access token.';
            $this->response_code = 500;
        }

        return response()->json(
            $this->api_response($this->response),
            $this->response_code
        );
    }

    /**
     * User Logout
     */
    public function logout(PageRequest $request)
    {
        try {
            $user = auth($this->guard)->user();

            if (!$user) {
                $this->response['status'] = false;
                $this->response['status_code'] = 'UNAUTHORIZED';
                $this->response['msg'] = 'Invalid or expired token.';
                $this->response_code = 401;

            } else {
                auth($this->guard)->logout(true);

                $this->response['status'] = true;
                $this->response['status_code'] = 'LOGOUT_SUCCESS';
                $this->response['msg'] = 'Session closed.';
                $this->response_code = 200;
            }

        } catch (\Throwable $e) {
            Log::error('USER_API_LOGOUT_ERROR', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            $this->response['status'] = false;
            $this->response['status_code'] = 'SERVER_ERROR';
            $this->response['msg'] = 'Unable to close the session.';
            $this->response_code = 500;
        }

        return response()->json(
            $this->api_response($this->response),
            $this->response_code
        );
    }
}