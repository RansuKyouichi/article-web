<?php

namespace App\Laravel\Controllers\Api\Admin;

use App\Laravel\Controllers\Api\Controller;

use App\Laravel\Models\User;
use App\Laravel\Requests\Api\UserRequest;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Traits\ResponseGenerator;
use App\Laravel\Transformers\{UserTransformer, TransformerManager};

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    use ResponseGenerator;

    protected $data, $guard, $response, $response_code, $transformer;

    public function __construct()
    {
        parent::__construct();

        $this->transformer = new TransformerManager;
        $this->guard = "api_admin";
    }

    public function index(PageRequest $request)
    {
        $auth = $request->user($this->guard);

        if (!$auth) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "UNAUTHORIZED";
            $this->response['msg'] = "Invalid/Expired token. Do refresh token.";
            $this->response_code = 401;

            goto callback;
        }

        $per_page = min(max((int) $request->input('per_page', 10), 1), 100);

        $users = User::orderBy('updated_at', 'DESC')
            ->paginate($per_page);

        $this->response['status'] = TRUE;
        $this->response['status_code'] = "USER_LIST";
        $this->response['msg'] = "User list.";

        $this->response = array_merge(
            $this->response,
            $this->response_pagination($users)
        );

        $this->response['data'] = $this->transformer->transform(
            $users,
            new UserTransformer(),
            'collection'
        );

        $this->response_code = 200;

        callback:
        return response()->json(
            $this->api_response($this->response),
            $this->response_code
        );
    }

    public function show(PageRequest $request, $id = null)
    {
        $auth = $request->user($this->guard);

        if (!$auth) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "UNAUTHORIZED";
            $this->response['msg'] = "Invalid/Expired token. Do refresh token.";
            $this->response_code = 401;

            goto callback;
        }

        $user = User::find($id);

        if (!$user) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "USER_NOT_FOUND";
            $this->response['msg'] = "User not found!";
            $this->response_code = 404;

            goto callback;
        }

        $this->response['status'] = TRUE;
        $this->response['status_code'] = "USER_DETAIL";
        $this->response['msg'] = "User detail.";

        $this->response['data'] = $this->transformer->transform(
            $user,
            new UserTransformer(),
            'item'
        );

        $this->response_code = 200;

        callback:
        return response()->json(
            $this->api_response($this->response),
            $this->response_code
        );
    }

    public function store(UserRequest $request)
    {
        $auth = $request->user($this->guard);

        if (!$auth) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "UNAUTHORIZED";
            $this->response['msg'] = "Invalid/Expired token. Do refresh token.";
            $this->response_code = 401;

            goto callback;
        }

        DB::beginTransaction();

        try {

            $user = new User;

            $user->first_name = $request->input('first_name');
            $user->last_name = $request->input('last_name');
            $user->email = $request->input('email');
            $user->password = $request->input('password');

            $user->save();

            DB::commit();

            $this->response['status'] = TRUE;
            $this->response['status_code'] = "USER_CREATED";
            $this->response['msg'] = "User was successfully created.";

            $this->response['data'] = $this->transformer->transform(
                $user,
                new UserTransformer(),
                'item'
            );

            $this->response_code = 201;

        } catch (\Throwable $e) {

            DB::rollBack();

            Log::error("USER_CREATE_ERROR: " . $e->getMessage());

            $this->response['status'] = FALSE;
            $this->response['status_code'] = "SERVER_ERROR";
            $this->response['msg'] = "An unexpected server error occurred.";
            $this->response_code = 500;
        }

        callback:
        return response()->json(
            $this->api_response($this->response),
            $this->response_code
        );
    }

    public function update(UserRequest $request, $id = null)
    {
        $auth = $request->user($this->guard);

        if (!$auth) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "UNAUTHORIZED";
            $this->response['msg'] = "Invalid/Expired token. Do refresh token.";
            $this->response_code = 401;

            goto callback;
        }

        $user = User::find($id);

        if (!$user) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "USER_NOT_FOUND";
            $this->response['msg'] = "User not found!";
            $this->response_code = 404;

            goto callback;
        }

        DB::beginTransaction();

        try {

            $user->first_name = $request->input('first_name');
            $user->last_name = $request->input('last_name');
            $user->email = $request->input('email');

            if ($request->filled('password')) {
                $user->password = $request->input('password');
            }

            $user->save();

            DB::commit();

            $this->response['status'] = TRUE;
            $this->response['status_code'] = "USER_UPDATED";
            $this->response['msg'] = "User was successfully updated.";

            $this->response['data'] = $this->transformer->transform(
                $user,
                new UserTransformer(),
                'item'
            );

            $this->response_code = 200;

        } catch (\Throwable $e) {

            DB::rollBack();

            Log::error("USER_UPDATE_ERROR: " . $e->getMessage());

            $this->response['status'] = FALSE;
            $this->response['status_code'] = "SERVER_ERROR";
            $this->response['msg'] = "An unexpected server error occurred.";
            $this->response_code = 500;
        }

        callback:
        return response()->json(
            $this->api_response($this->response),
            $this->response_code
        );
    }

    public function destroy(PageRequest $request, $id = null)
    {
        $auth = $request->user($this->guard);

        if (!$auth) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "UNAUTHORIZED";
            $this->response['msg'] = "Invalid/Expired token. Do refresh token.";
            $this->response_code = 401;

            goto callback;
        }

        $user = User::find($id);

        if (!$user) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "USER_NOT_FOUND";
            $this->response['msg'] = "User not found!";
            $this->response_code = 404;

            goto callback;
        }

        DB::beginTransaction();

        try {

            $user->delete();

            DB::commit();

            $this->response['status'] = TRUE;
            $this->response['status_code'] = "USER_DELETED";
            $this->response['msg'] = "User was successfully deleted.";

            $this->response_code = 200;

        } catch (\Throwable $e) {

            DB::rollBack();

            Log::error("USER_DELETE_ERROR: " . $e->getMessage());

            $this->response['status'] = FALSE;
            $this->response['status_code'] = "SERVER_ERROR";
            $this->response['msg'] = "An unexpected server error occurred.";
            $this->response_code = 500;
        }

        callback:
        return response()->json(
            $this->api_response($this->response),
            $this->response_code
        );
    }

    public function deleted(PageRequest $request)
    {
        $auth = $request->user($this->guard);

        if (!$auth) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "UNAUTHORIZED";
            $this->response['msg'] = "Invalid/Expired token. Do refresh token.";
            $this->response_code = 401;

            goto callback;
        }

        $per_page = min(max((int) $request->input('per_page', 10), 1), 100);

        $users = User::onlyTrashed()
            ->orderBy('deleted_at', 'DESC')
            ->paginate($per_page);

        $this->response['status'] = TRUE;
        $this->response['status_code'] = "DELETED_USER_LIST";
        $this->response['msg'] = "Deleted user list.";

        $this->response = array_merge(
            $this->response,
            $this->response_pagination($users)
        );

        $this->response['data'] = $this->transformer->transform($users, new UserTransformer(), 'collection');

        $this->response_code = 200;

        callback:
        return response()->json(
            $this->api_response($this->response),
            $this->response_code
        );
    }

    public function restore(PageRequest $request, $id = null)
    {
        $auth = $request->user($this->guard);

        if (!$auth) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "UNAUTHORIZED";
            $this->response['msg'] = "Invalid/Expired token. Do refresh token.";
            $this->response_code = 401;

            goto callback;
        }

        $user = User::withTrashed()->find($id);

        if (!$user || !$user->trashed()) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "USER_NOT_FOUND";
            $this->response['msg'] = "Deleted user not found!";
            $this->response_code = 404;

            goto callback;
        }

        DB::beginTransaction();

        try {

            $user->restore();

            DB::commit();

            $this->response['status'] = TRUE;
            $this->response['status_code'] = "USER_RESTORED";
            $this->response['msg'] = "User was successfully restored.";

            $this->response['data'] = $this->transformer->transform($user, new UserTransformer(), 'item');

            $this->response_code = 200;

        } catch (\Throwable $e) {

            DB::rollBack();

            Log::error("USER_RESTORE_ERROR: " . $e->getMessage());

            $this->response['status'] = FALSE;
            $this->response['status_code'] = "SERVER_ERROR";
            $this->response['msg'] = "An unexpected server error occurred.";
            $this->response_code = 500;
        }

        callback:
        return response()->json(
            $this->api_response($this->response),
            $this->response_code
        );
    }
}