<?php

namespace App\Http\Controllers;

use App\Models\SalesChannel;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $channels = SalesChannel::orderBy('name')->get();
        return view('settings.index', compact('channels'));
    }

    public function updateChannel(Request $request, SalesChannel $channel)
    {
        $data = $request->validate([
            'admin_percent' => 'required|numeric|min:0|max:100',
            'admin_fixed_fee' => 'required|integer|min:0',
        ]);

        $channel->update($data);

        return redirect()->route('settings.index')->with('success', "Tarif {$channel->name} diperbarui.");
    }
}
