<?php

namespace App\Http\Controllers;

use App\Services\SensorService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Exception; // Thêm dòng này để bắt lỗi

class SensorController extends Controller
{
    protected $sensorService;

    public function __construct(SensorService $service)
    {
        $this->sensorService = $service;
    }

    public function index()
    {
        try {
            $devices = $this->sensorService->getFullDashboardData();
            return view('electric', compact('devices'));

        } catch (Exception $e) {
            // Nếu có lỗi (DB, Service, View), nó sẽ hiện thông báo thay vì lỗi 500
            return response()->json([
                'message' => 'Lỗi hệ thống!',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ], 500);
        }
    }
}
