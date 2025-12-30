<?php

namespace App\Http\Controllers;

use App\Models\RFID;
use Illuminate\Http\Request;

class RFIDController extends Controller
{
    // 1️⃣ tampilkan halaman RFID
    public function index()
    {
        $rfids = RFID::latest()->get();
        return view('rfidview', compact('rfids'));
    }

    // 2️⃣ simpan kartu RFID (manual / form web)
    public function updateTag(Request $request)
    {
        $request->validate([
            'rfid_tag' => 'required|string'
        ]);

        RFID::create([
            'rfid_tag' => strtoupper(trim($request->rfid_tag))
        ]);

        return redirect()->back()->with('success', 'RFID berhasil disimpan');
    }

    // 3️⃣ cek RFID (dipanggil ESP8266)
    public function checkUser(Request $request)
    {
        if (!$request->has('rfid_tag')) {
            return response("ERROR|NO_DATA", 400);
        }

        $tag = strtoupper(trim($request->rfid_tag));

        // SIMPAN HASIL SCAN
        RFID::create([
            'rfid_tag' => $tag,
            'status'   => 'COCOK'   // atau 'DITOLAK' nanti bisa dikembangkan
        ]);

        return response("COCOK|AKSES DITERIMA|$tag", 200)
            ->header('Content-Type', 'text/plain');
    }

    // ambil data RFID untuk monitor (AJAX)
    public function getData()
    {
        return RFID::with('humans')
            ->latest()
            ->limit(20)
            ->get();
    }
}
