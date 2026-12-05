<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('admin.profile', ['admin' => ['name' => 'Admin Savora', 'email' => 'admin@savora.tn', 'phone' => '+216 71 123 456', 'avatar' => 'https://i.pravatar.cc/200?img=47']]);
    }
}
