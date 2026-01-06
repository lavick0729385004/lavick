<?php

namespace App\Reports\Operational;

use App\Reports\BaseReport;
use App\Models\Bed;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class BedOccupancyReport extends BaseReport
{
    protected function query(): Builder
    {
        $date = Carbon::parse($this->filters['date'] ?? now());

        return Bed::with('ward', 'patient')
            ->selectRaw('
                wards.id as ward_id,
                wards.name as ward_name,
                COUNT(beds.id) as total_beds,
                COUNT(CASE WHEN beds.is_occupied = 1 THEN 1 END) as occupied_beds,
                ROUND((COUNT(CASE WHEN beds.is_occupied = 1 THEN 1 END) / COUNT(beds.id)) * 100, 2) as occupancy_rate
            ')
            ->leftJoin('wards', 'beds.ward_id', '=', 'wards.id')
            ->groupBy('wards.id', 'wards.name');
    }

    protected function columns(): array
    {
        return [
            ['key' => 'ward_name', 'label' => 'Ward', 'type' => 'string'],
            ['key' => 'total_beds', 'label' => 'Total Beds', 'type' => 'number'],
            ['key' => 'occupied_beds', 'label' => 'Occupied', 'type' => 'number'],
            ['key' => 'occupancy_rate', 'label' => 'Occupancy %', 'type' => 'percentage'],
        ];
    }

    protected function filters(): array
    {
        return [
            'date' => ['type' => 'date', 'label' => 'Date'],
            'ward' => ['type' => 'select', 'label' => 'Ward'],
        ];
    }

    public function getSummary(): array
    {
        $data = $this->generate();
        
        return [
            'total_beds' => $data->sum('total_beds'),
            'occupied_beds' => $data->sum('occupied_beds'),
            'average_occupancy_rate' => $data->count() > 0 ? $data->avg('occupancy_rate') : 0,
        ];
    }
}
