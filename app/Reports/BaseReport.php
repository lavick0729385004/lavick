<?php

namespace App\Reports;

use App\Models\ReportGeneration;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

abstract class BaseReport
{
    protected ReportGeneration $generation;
    protected array $filters = [];
    protected array $sortBy = [];
    protected int $perPage = 100;
    protected bool $cache = true;

    public function __construct()
    {
        $this->generation = new ReportGeneration();
    }

    /**
     * Get the query builder for the report
     */
    abstract protected function query(): Builder;

    /**
     * Define report columns
     */
    abstract protected function columns(): array;

    /**
     * Define available filters
     */
    abstract protected function filters(): array;

    /**
     * Apply filters to query
     */
    public function withFilters(array $filters): self
    {
        $this->filters = $filters;
        return $this;
    }

    /**
     * Apply sorting
     */
    public function orderBy(string $column, string $direction = 'asc'): self
    {
        $this->sortBy = ['column' => $column, 'direction' => $direction];
        return $this;
    }

    /**
     * Generate report data
     */
    public function generate(): Collection
    {
        $startTime = microtime(true);
        $query = $this->query();

        // Apply filters
        foreach ($this->filters as $key => $value) {
            if ($value !== null && $value !== '') {
                $query = $this->applyFilter($query, $key, $value);
            }
        }

        // Apply sorting
        if (!empty($this->sortBy)) {
            $query->orderBy($this->sortBy['column'], $this->sortBy['direction']);
        }

        $data = $query->get();
        $endTime = microtime(true);

        $this->generation->generation_time_ms = intval(($endTime - $startTime) * 1000);
        $this->generation->records_count = $data->count();
        $this->generation->status = 'completed';

        return $data;
    }

    /**
     * Apply filter to query
     */
    protected function applyFilter(Builder $query, string $key, $value): Builder
    {
        // Override in child classes for custom filter logic
        return $query->where($key, $value);
    }

    /**
     * Get columns definition
     */
    public function getColumns(): array
    {
        return $this->columns();
    }

    /**
     * Format value based on column type
     */
    protected function formatValue($value, string $type): string
    {
        return match ($type) {
            'currency' => '₦' . number_format($value, 2),
            'percentage' => number_format($value, 2) . '%',
            'date' => $value instanceof Carbon ? $value->format('Y-m-d') : $value,
            'datetime' => $value instanceof Carbon ? $value->format('Y-m-d H:i:s') : $value,
            'number' => number_format($value, 0),
            default => $value,
        };
    }

    /**
     * Get chart data for the report
     */
    public function getChartData(): array
    {
        return [];
    }

    /**
     * Get summary statistics
     */
    public function getSummary(): array
    {
        return [];
    }

    /**
     * Get report metadata
     */
    public function getMetadata(): array
    {
        return [
            'title' => class_basename($this),
            'generated_at' => now()->format('Y-m-d H:i:s'),
            'filters' => $this->filters,
            'record_count' => $this->generation->records_count,
            'generation_time_ms' => $this->generation->generation_time_ms,
        ];
    }
}
