<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;

class SolarApiController extends Controller
{
    public function getData()
    {
        try {
            // Ganti dengan URL API SRNE kamu
            $url = "https://example-srne-api.com/getdata";
            $response = Http::get($url);

            if ($response->failed()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengambil data dari SRNE'
                ], 500);
            }

            $data = $response->json();

            return response()->json([
                'code'         => 200,
                'message'      => 'Data berhasil diambil',
                'voltage_in'   => $data['voltage_in'] ?? null,
                'voltage_out'  => $data['voltage_out'] ?? null,
                'current_in'   => $data['current_in'] ?? null,
                'current_out'  => $data['current_out'] ?? null,
                'power_in'     => $data['power_in'] ?? null,
                'power_out'    => $data['power_out'] ?? null,
                'energy_today' => $data['energy_today'] ?? null,
                'logged_at'    => now()->format('Y-m-d H:i:s'),
                'status'       => $data['status'] ?? 'Offline'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
