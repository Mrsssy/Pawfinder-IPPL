<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    /**
     * Menampilkan halaman peta fasilitas (map view).
     */
    public function index()
    {
        return view('map');
    }

    /**
     * Menyediakan data JSON untuk diambil oleh JavaScript di halaman peta.
     */
    public function getData()
    {
        $facilities = Facility::with('category')->get();
        
        return response()->json([
            'success' => true,
            'message' => 'Daftar fasilitas berhasil dimuat',
            'data' => $facilities
        ]);
    }
}