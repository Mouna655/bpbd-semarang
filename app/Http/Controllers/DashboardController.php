<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Incident;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function chartData()
{
    $data = Incident::query()
        ->select(
            DB::raw("COALESCE(jenis_bencana, 'Tidak Diketahui') as label"),
            DB::raw('COUNT(*) as total')
        )
        ->groupBy('jenis_bencana')
        ->orderByDesc('total')
        ->get()
        ->map(fn ($row) => [
            'label' => ucfirst($row->label),
            'total' => (int) $row->total,
        ]);

    return response()->json($data);
}
public function mapData()
{
    $data = Incident::query()
        ->whereNotNull('latitude')
        ->whereNotNull('longitude')
        ->select(
            'id',
            'jenis_bencana',
            'desa',
            'status',
            'waktu_kejadian',
            'deskripsi',
            'latitude',
            'longitude'
        )
        ->get()
        ->map(fn ($row) => [
            'id' => $row->id,
            'jenis_bencana' => ucfirst($row->jenis_bencana ?? 'Tidak Diketahui'),
            'desa' => $row->desa,
            'status' => $row->status,
            'waktu_kejadian' => $row->waktu_kejadian->toDateString(),
            'deskripsi' => $row->deskripsi,
            'latitude' => (float) $row->latitude,
            'longitude' => (float) $row->longitude,
        ]);

    return response()->json($data);
}
}
