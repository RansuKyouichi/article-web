<?php

namespace App\Laravel\Transformers;

use App\Laravel\Models\Admin;
use League\Fractal\TransformerAbstract;
use App\Laravel\Traits\ResponseGenerator;

class AdminTransformer extends TransformerAbstract
{
    use ResponseGenerator;

    public function transform(Admin $admin)
    {
        return [
            'admin_id' => $admin->id ?: 0,
            'first_name' => $admin->first_name ?: '',
            'last_name' => $admin->last_name ?: '',
            'email' => $admin->email ?: '',
            'date_registered' => $this->date_response($admin->created_at),
        ];
    }
}