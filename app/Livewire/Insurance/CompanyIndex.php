<?php

namespace App\Livewire\Insurance;

use App\Models\InsuranceCompany;
use Livewire\Component;

class CompanyIndex extends Component
{
    public string $search = '';
    public string $sortBy = 'created_at';
    public string $sortDirection = 'desc';

    protected $queryString = ['search', 'sortBy', 'sortDirection'];

    public function sortBy(string $column)
    {
        if ($this->sortBy === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDirection = 'asc';
        }
    }

    public function render()
    {
        $query = InsuranceCompany::query();

        if ($this->search) {
            $query->where('name', 'like', "%{$this->search}%")
                ->orWhere('company_code', 'like', "%{$this->search}%");
        }

        $companies = $query
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(15);

        return view('livewire.insurance.company-index', [
            'companies' => $companies,
        ]);
    }
}
