<?php

namespace App\Http\Controllers;

class ConfigController extends Controller
{
    public function clearAll()
    {
        \Artisan::call('optimize:clear');

        return redirect()->route('admin.dashboard.index')->with('success', 'Đã xóa cache');
    }
}
