<?php

namespace App\Services;

use App\Models\Device;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SensorService {
    public function getFullDashboardData()
    {
        $devices = Device::where('ifshow', 1)->get();

        // Các mốc thời gian để so sánh
        $yesterday = Carbon::now()->subDay()->format('Y-m-d');
        $lastMonth = Carbon::now()->subMonth()->endOfMonth()->format('Y-m-d');
        $lastYear  = Carbon::now()->subYear()->endOfYear()->format('Y-m-d');

        return $devices->map(function ($device) use ($yesterday, $lastMonth, $lastYear) {

            // 1. Lấy tất cả dữ liệu Sensor mới nhất hiện tại
            $currentData = $this->getImpValue($device->devid);
            $currentImp = (float)($currentData['Imp'] ?? 0);

            // 2. Lấy giá trị Imp tại các mốc quá khứ (Lấy bản ghi cuối cùng của ngày đó)
            $impYesterday = $this->getImpAtDate($device->devid, $yesterday);
            $impLastMonth = $this->getImpAtDate($device->devid, $lastMonth);
            $impLastYear  = $this->getImpAtDate($device->devid, $lastYear);

            return [
                'devid' => $device->devid,
                'name'  => $device->name,
                'status' => $device->activeid == 1 ? 'Running' : 'Stop',
                'values' => $currentData, // Chứa Ua, Ia, Pt, Imp, Exp...
                'usage' => [
                    'day'   => max(0, $currentImp - $impYesterday),
                    'month' => max(0, $currentImp - $impLastMonth),
                    'year'  => max(0, $currentImp - $impLastYear),
                ],
                'last_update' => $currentData['day'] ?? 'N/A'
            ];
        });
    }

    // Hàm phụ: Lấy giá trị Imp tại một ngày cụ thể (Bản ghi cuối cùng của ngày đó)
    private function getImpAtDate($devid, $date) {
        $data = DB::table('SensorData as sd')
            ->join('controlcode as cc', 'sd.codeid', '=', 'cc.codeid')
            ->where('sd.devid', $devid)
            ->where('cc.name', 'Imp')
            ->whereDate('sd.day', '<=', $date)
            ->orderBy('sd.logid', 'desc')
            ->first();

        return $data ? (float)$data->value * (float)$data->factor : 0;
    }

    // Hàm phụ: Lấy toàn bộ giá trị hiện tại
    private function getImpValue($devid) {
        $latestLogs = DB::table('SensorData')
            ->select('codeid', DB::raw('MAX(logid) as max_logid'))
            ->where('devid', $devid)
            ->groupBy('codeid');

        $rows = DB::table('SensorData as sd')
            ->joinSub($latestLogs, 'latest', 'sd.logid', '=', 'latest.max_logid')
            ->join('controlcode as cc', 'sd.codeid', '=', 'cc.codeid')
            ->select('cc.name', 'sd.value', 'cc.factor', 'sd.day')
            ->get();

        $result = [];
        foreach($rows as $r) {
            $result[$r->name] = (float)$r->value * (float)$r->factor;
            $result['day'] = $r->day;
        }
        return $result;
    }
}
