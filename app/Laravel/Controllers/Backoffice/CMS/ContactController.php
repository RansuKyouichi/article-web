<?php

namespace App\Laravel\Controllers\Backoffice\CMS;

use App\Laravel\Controllers\Backoffice\Controller;

use App\Laravel\Models\Admin;

use App\Laravel\Requests\PageRequest;
use Illuminate\Http\Request;

use App\Laravel\Models\CMS;
use App\Laravel\Requests\Backoffice\CMSRequest;

use DB;

class ContactController extends Controller{
    
    public function __construct()
    {

    }

    public function index(PageRequest $request){
        $admin = auth('admin')->user();
        $this->data['page'] = $admin->cms()->firstOrNew(['code' => 'contact']);

        $this->data['page_title'] = 'CMS Contact | AMS Admin Portal';
        return view('backoffice.cms.contact', $this->data);
    }

    public function store(CMSRequest $request)
    {
        DB::beginTransaction();

        try {
            $admin = auth('admin')->user();

            $cms = $admin->cms()->firstOrNew(['code' => 'contact']);

            $cms->title = $request->input('title');
            $cms->content = $request->input('content');
            $cms->save();

            DB::commit();

            session()->flash('notification-status', "success");
            session()->flash('notification-msg', "Successfully saved CMS content.");

            return redirect()->back();

        } catch (\Exception $e) {
            DB::rollback();

            session()->flash('notification-status', "failed");
            session()->flash('notification-msg', "Server failed. Please try again later.");

            return redirect()->back();
        }
    }

}