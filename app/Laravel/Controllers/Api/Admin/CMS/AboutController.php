<?php

namespace App\Laravel\Controllers\Api\Admin\CMS;

use App\Laravel\Controllers\Api\Controller;
use App\Laravel\Models\CMS;
use App\Laravel\Requests\Api\CMSRequest;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Traits\ResponseGenerator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AboutController extends Controller
{
    use ResponseGenerator;

    protected $guard, $response, $response_code;

    public function __construct()
    {
        parent::__construct();
        $this->guard = 'api_admin';
    }

    public function index(PageRequest $request)
    {
        $auth = $request->user($this->guard);

        if (!$auth) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "UNAUTHORIZED";
            $this->response['msg'] = "Invalid/Expired token.";
            $this->response_code = 401;
            goto callback;
        }

        $per_page = min(max((int) $request->input('per_page', 10), 1), 100);

        $cms = CMS::where('code', 'about')
            ->orderBy('updated_at', 'DESC')
            ->paginate($per_page);

        $this->response['status'] = TRUE;
        $this->response['status_code'] = "ABOUT_CMS_LIST";
        $this->response['msg'] = "About CMS list.";
        $this->response = array_merge($this->response, $this->response_pagination($cms));
        $this->response['data'] = $cms->items();
        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function store(CMSRequest $request)
    {
        $auth = $request->user($this->guard);

        if (!$auth) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "UNAUTHORIZED";
            $this->response['msg'] = "Invalid/Expired token.";
            $this->response_code = 401;
            goto callback;
        }

        $existing = CMS::withTrashed()->where('code', 'about')->first();

        if ($existing) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "ABOUT_CMS_ALREADY_EXISTS";
            $this->response['msg'] = "About CMS already exists. Restore the deleted record if necessary.";
            $this->response_code = 409;
            goto callback;
        }

        DB::beginTransaction();

        try {
            $cms = new CMS;
            $cms->admin_id = $auth->id;
            $cms->code = 'about';
            $cms->title = 'About Page';
            $cms->content = $request->input('content');
            $cms->save();

            DB::commit();

            $this->response['status'] = TRUE;
            $this->response['status_code'] = "ABOUT_CMS_CREATED";
            $this->response['msg'] = "About CMS was successfully created.";
            $this->response['data'] = $cms;
            $this->response_code = 201;
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error("ABOUT_CMS_CREATE_ERROR: " . $e->getMessage());

            $this->response['status'] = FALSE;
            $this->response['status_code'] = "SERVER_ERROR";
            $this->response['msg'] = "An unexpected server error occurred.";
            $this->response_code = 500;
        }

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function show(PageRequest $request, $id = null)
    {
        $auth = $request->user($this->guard);

        if (!$auth) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "UNAUTHORIZED";
            $this->response['msg'] = "Invalid/Expired token.";
            $this->response_code = 401;
            goto callback;
        }

        $cms = CMS::where('code', 'about')->find($id);

        if (!$cms) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "ABOUT_CMS_NOT_FOUND";
            $this->response['msg'] = "About CMS not found.";
            $this->response_code = 404;
            goto callback;
        }

        $this->response['status'] = TRUE;
        $this->response['status_code'] = "ABOUT_CMS_DETAIL";
        $this->response['msg'] = "About CMS details.";
        $this->response['data'] = $cms;
        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function update(CMSRequest $request, $id = null)
    {
        $auth = $request->user($this->guard);

        if (!$auth) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "UNAUTHORIZED";
            $this->response['msg'] = "Invalid/Expired token.";
            $this->response_code = 401;
            goto callback;
        }

        $cms = CMS::where('code', 'about')->find($id);

        if (!$cms) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "ABOUT_CMS_NOT_FOUND";
            $this->response['msg'] = "About CMS not found.";
            $this->response_code = 404;
            goto callback;
        }

        DB::beginTransaction();

        try {
            if ($request->has('content')) {
                $cms->content = $request->input('content');
            }

            $cms->save();
            DB::commit();

            $this->response['status'] = TRUE;
            $this->response['status_code'] = "ABOUT_CMS_UPDATED";
            $this->response['msg'] = "About CMS was successfully updated.";
            $this->response['data'] = $cms;
            $this->response_code = 200;
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error("ABOUT_CMS_UPDATE_ERROR: " . $e->getMessage());

            $this->response['status'] = FALSE;
            $this->response['status_code'] = "SERVER_ERROR";
            $this->response['msg'] = "An unexpected server error occurred.";
            $this->response_code = 500;
        }

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function destroy(PageRequest $request, $id = null)
    {
        $auth = $request->user($this->guard);

        if (!$auth) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "UNAUTHORIZED";
            $this->response['msg'] = "Invalid/Expired token.";
            $this->response_code = 401;
            goto callback;
        }

        $cms = CMS::where('code', 'about')->find($id);

        if (!$cms) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "ABOUT_CMS_NOT_FOUND";
            $this->response['msg'] = "About CMS not found.";
            $this->response_code = 404;
            goto callback;
        }

        DB::beginTransaction();

        try {
            $cms->delete();
            DB::commit();

            $this->response['status'] = TRUE;
            $this->response['status_code'] = "ABOUT_CMS_DELETED";
            $this->response['msg'] = "About CMS was successfully deleted.";
            $this->response_code = 200;
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error("ABOUT_CMS_DELETE_ERROR: " . $e->getMessage());

            $this->response['status'] = FALSE;
            $this->response['status_code'] = "SERVER_ERROR";
            $this->response['msg'] = "An unexpected server error occurred.";
            $this->response_code = 500;
        }

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function deleted(PageRequest $request)
    {
        $auth = $request->user($this->guard);

        if (!$auth) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "UNAUTHORIZED";
            $this->response['msg'] = "Invalid/Expired token.";
            $this->response_code = 401;
            goto callback;
        }

        $per_page = min(max((int) $request->input('per_page', 10), 1), 100);

        $cms = CMS::onlyTrashed()
            ->where('code', 'about')
            ->orderBy('deleted_at', 'DESC')
            ->paginate($per_page);

        $this->response['status'] = TRUE;
        $this->response['status_code'] = "DELETED_ABOUT_CMS_LIST";
        $this->response['msg'] = "Deleted About CMS list.";
        $this->response = array_merge($this->response, $this->response_pagination($cms));
        $this->response['data'] = $cms->items();
        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function restore(PageRequest $request, $id = null)
    {
        $auth = $request->user($this->guard);

        if (!$auth) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "UNAUTHORIZED";
            $this->response['msg'] = "Invalid/Expired token.";
            $this->response_code = 401;
            goto callback;
        }

        $cms = CMS::withTrashed()->where('code', 'about')->find($id);

        if (!$cms || !$cms->trashed()) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "DELETED_ABOUT_CMS_NOT_FOUND";
            $this->response['msg'] = "Deleted About CMS not found.";
            $this->response_code = 404;
            goto callback;
        }

        DB::beginTransaction();

        try {
            $cms->restore();
            DB::commit();

            $this->response['status'] = TRUE;
            $this->response['status_code'] = "ABOUT_CMS_RESTORED";
            $this->response['msg'] = "About CMS was successfully restored.";
            $this->response['data'] = $cms;
            $this->response_code = 200;
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error("ABOUT_CMS_RESTORE_ERROR: " . $e->getMessage());

            $this->response['status'] = FALSE;
            $this->response['status_code'] = "SERVER_ERROR";
            $this->response['msg'] = "An unexpected server error occurred.";
            $this->response_code = 500;
        }

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }
}