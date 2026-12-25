<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SettingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = SettingService::all();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $dayNames = [];
        foreach (SettingService::DAYS as $day) {
            $dayNames["opening_hours.$day.open"] = "Jam buka $day";
            $dayNames["opening_hours.$day.close"] = "Jam tutup $day";
        }

        $validated = $request->validate([
            'maintenance_mode' => 'nullable|boolean',
            'store_name' => 'required|string|max:255',
            'store_description' => 'nullable|string|max:1000',
            'contact_email' => 'required|email|max:255',
            'whatsapp_number' => 'required|string|max:50',
            'store_address' => 'required|string|max:1000',
            'opening_hours' => 'nullable|array:' . implode(',', SettingService::DAYS),
            'opening_hours.*.open' => 'nullable|required_with:opening_hours.*.close|date_format:H:i',
            'opening_hours.*.close' => 'nullable|required_with:opening_hours.*.open|date_format:H:i|after:opening_hours.*.open',
            'bank_name' => 'nullable|required_with:bank_account_number|string|max:100',
            'bank_account_number' => 'nullable|string|max:50',
            'bank_account_name' => 'nullable|required_with:bank_account_number|string|max:255',
            'qris_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'shipping_fee' => 'required|numeric|min:0',
            'shipping_notes' => 'nullable|string|max:1000',
        ], [
            'opening_hours.*.*.required_with' => ':attribute wajib diisi. Kosongkan jam buka dan tutup jika toko libur.',
            'opening_hours.*.*.date_format' => ':attribute tidak valid.',
            'opening_hours.*.close.after' => ':attribute harus setelah jam buka.',
        ], $dayNames);

        // Checkbox handling for maintenance_mode
        $validated['maintenance_mode'] = $request->has('maintenance_mode');

        if ($request->hasFile('qris_image')) {
            $oldQris = SettingService::get('qris_image');
            $validated['qris_image'] = $request->file('qris_image')->store('settings', 'public');
            if ($oldQris) {
                Storage::disk('public')->delete($oldQris);
            }
        } else {
            unset($validated['qris_image']);
        }

        SettingService::setMany($validated);

        $statusMsg = $validated['maintenance_mode'] 
            ? 'Pengaturan berhasil disimpan. MODE MAINTENANCE SEKARANG AKTIF!' 
            : 'Pengaturan website berhasil diperbarui!';

        return back()->with('success', $statusMsg);
    }
}
