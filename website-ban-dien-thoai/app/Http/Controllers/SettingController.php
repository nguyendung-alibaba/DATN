<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value','key');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->only([
            'site_name', 'logo', 
            'smtp_host','smtp_port','smtp_user','smtp_pass',
            'payment_vnpay_tmn','payment_vnpay_hash',
        ]);

        foreach ($data as $key => $value) {
            Setting::set($key, $value);
        }

        return redirect()->back()->with('success','Cập nhật cài đặt thành công!');
    }
}
