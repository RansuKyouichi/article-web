<?php

namespace App\Laravel\Controllers\Api\Admin;

use App\Laravel\Controllers\Api\Controller;

use App\Laravel\Models\Admin;
use App\Laravel\Requests\Api\AdminRequest;
use App\Laravel\Requests\PageRequest;

use App\Laravel\Traits\ResponseGenerator;
use App\Laravel\Transformers\AdminTransformer;
use App\Laravel\Transformers\TransformerManager;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AdminController extends Controller
{
    use ResponseGenerator;

    protected $data, $guard, $response, $response_code, $transformer;

    public function __construct()
    {
        parent::__construct();

        $this->transformer = new TransformerManager;
        $this->guard = 'api_admin';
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

        $per_page = $request->input('per_page', 10);

        $admins = Admin::orderBy('updated_at', 'DESC')
            ->paginate($per_page);

        $this->response['status'] = TRUE;
        $this->response['status_code'] = "ADMIN_LIST";
        $this->response['msg'] = "Admin list.";

        $this->response = array_merge(
            $this->response,
            $this->response_pagination($admins)
        );

        $this->response['data'] = $this->transformer->transform(
            $admins,
            new AdminTransformer(),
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

        $admin = Admin::find($id);

        if (!$admin) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "ADMIN_NOT_FOUND";
            $this->response['msg'] = "Admin not found!";
            $this->response_code = 404;

            goto callback;
        }

        $this->response['status'] = TRUE;
        $this->response['status_code'] = "ADMIN_DETAIL";
        $this->response['msg'] = "Admin detail.";

        $this->response['data'] = $this->transformer->transform(
            $admin,
            new AdminTransformer(),
            'item'
        );

        $this->response_code = 200;

        callback:
        return response()->json(
            $this->api_response($this->response),
            $this->response_code
        );
    }

    public function store(AdminRequest $request)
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
            $admin = new Admin;

            $admin->first_name = $request->input('first_name');
            $admin->last_name = $request->input('last_name');
            $admin->email = $request->input('email');
            $admin->password = $request->input('password');
            $admin->is_active = TRUE;

            $admin->save();

            DB::commit();

            $this->response['status'] = TRUE;
            $this->response['status_code'] = "ADMIN_CREATED";
            $this->response['msg'] = "Admin was successfully created.";

            $this->response['data'] = $this->transformer->transform(
                $admin,
                new AdminTransformer(),
                'item'
            );

            $this->response_code = 201;

        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error("ADMIN_CREATE_ERROR: " . $e->getMessage());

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

    public function update(AdminRequest $request, $id = null)
    {
        $auth = $request->user($this->guard);

        if (!$auth) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "UNAUTHORIZED";
            $this->response['msg'] = "Invalid/Expired token. Do refresh token.";
            $this->response_code = 401;

            goto callback;
        }

        $admin = Admin::find($id);

        if (!$admin) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "ADMIN_NOT_FOUND";
            $this->response['msg'] = "Admin not found!";
            $this->response_code = 404;

            goto callback;
        }

        DB::beginTransaction();

        try {
            $admin->first_name = $request->input('first_name');
            $admin->last_name = $request->input('last_name');
            $admin->email = $request->input('email');

            if ($request->filled('password')) {
                $admin->password = $request->input('password');
            }

            if ($request->has('is_active')) {
                $admin->is_active = $request->input('is_active');
            }

            $admin->save();

            DB::commit();

            $this->response['status'] = TRUE;
            $this->response['status_code'] = "ADMIN_UPDATED";
            $this->response['msg'] = "Admin was successfully updated.";

            $this->response['data'] = $this->transformer->transform(
                $admin,
                new AdminTransformer(),
                'item'
            );

            $this->response_code = 200;

        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error("ADMIN_UPDATE_ERROR: " . $e->getMessage());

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

        $admin = Admin::find($id);

        if (!$admin) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "ADMIN_NOT_FOUND";
            $this->response['msg'] = "Admin not found!";
            $this->response_code = 404;

            goto callback;
        }

        if ($admin->id == $auth->id) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "CANNOT_DELETE_SELF";
            $this->response['msg'] = "You cannot delete your own admin account.";
            $this->response_code = 403;

            goto callback;
        }

        DB::beginTransaction();

        try {
            $admin->delete();

            DB::commit();

            $this->response['status'] = TRUE;
            $this->response['status_code'] = "ADMIN_DELETED";
            $this->response['msg'] = "Admin was successfully deleted.";
            $this->response_code = 200;

        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error("ADMIN_DELETE_ERROR: " . $e->getMessage());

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

        $per_page = $request->input('per_page', 10);

        $admins = Admin::onlyTrashed()
            ->orderBy('deleted_at', 'DESC')
            ->paginate($per_page);

        $this->response['status'] = TRUE;
        $this->response['status_code'] = "DELETED_ADMIN_LIST";
        $this->response['msg'] = "Deleted admin list.";

        $this->response = array_merge(
            $this->response,
            $this->response_pagination($admins)
        );

        $this->response['data'] = $this->transformer->transform(
            $admins,
            new AdminTransformer(),
            'collection'
        );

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

        $admin = Admin::withTrashed()->find($id);

        if (!$admin || !$admin->trashed()) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "ADMIN_NOT_FOUND";
            $this->response['msg'] = "Deleted admin not found!";
            $this->response_code = 404;

            goto callback;
        }

        DB::beginTransaction();

        try {
            $admin->restore();

            DB::commit();

            $this->response['status'] = TRUE;
            $this->response['status_code'] = "ADMIN_RESTORED";
            $this->response['msg'] = "Admin was successfully restored.";

            $this->response['data'] = $this->transformer->transform(
                $admin,
                new AdminTransformer(),
                'item'
            );

            $this->response_code = 200;

        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error("ADMIN_RESTORE_ERROR: " . $e->getMessage());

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