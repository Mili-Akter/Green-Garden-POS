<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = [
            'system_name' => Setting::get('system_name', 'Green Garden POS'),
            'university_name' => Setting::get('university_name', 'Daffodil International University'),
            'address' => Setting::get('address', ''),
            'phone' => Setting::get('phone', ''),
            'currency' => Setting::get('currency', 'BDT'),
            'tax_percent' => Setting::get('tax_percent', 0),
            'receipt_footer' => Setting::get('receipt_footer', 'Thank you for visiting!'),
        ];
        
        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'system_name' => 'required|string|max:255',
            'university_name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'phone' => 'nullable|string',
            'currency' => 'required|string|max:10',
            'tax_percent' => 'required|numeric|min:0|max:100',
            'receipt_footer' => 'nullable|string',
        ]);

        foreach ($request->only(['system_name', 'university_name', 'address', 'phone', 'currency', 'tax_percent', 'receipt_footer']) as $key => $value) {
            Setting::set($key, $value);
        }

        return redirect()->route('settings.index')->with('success', 'Settings saved!');
    }
}