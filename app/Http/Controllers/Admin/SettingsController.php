<?php
namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;


class SettingsController extends Controller
{
    public function edit()
    {
        $value = Setting::get('gift_product_ids', '');
        return view('admin.settings.gift', ['ids' => $value]);
    }


    public function update(Request $request)
    {
        $data = $request->validate([
            'ids' => 'nullable|string'
        ]);


        Setting::set('gift_product_ids', $data['ids'] ?? '');


        return redirect()->back()->with('success', 'Сохранено');
    }
}