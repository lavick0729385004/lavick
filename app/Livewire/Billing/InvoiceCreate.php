<?php

namespace App\Livewire\Billing;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Service;
use Livewire\Component;

class InvoiceCreate extends Component
{
    public ?int $patientId = null;
    public ?int $visitId = null;
    public array $items = [];
    public float $discount = 0;
    public string $discountType = 'fixed'; // fixed or percentage
    public float $subtotal = 0;
    public float $tax = 0;
    public float $total = 0;

    protected $rules = [
        'patientId' => 'required|exists:patients,id',
        'visitId' => 'nullable|exists:visits,id',
        'items' => 'required|array|min:1',
        'items.*.service_id' => 'required|exists:services,id',
        'items.*.quantity' => 'required|numeric|min:1',
        'discount' => 'required|numeric|min:0',
    ];

    public function addItem()
    {
        $this->items[] = [
            'service_id' => null,
            'quantity' => 1,
            'unit_price' => 0,
            'tax_rate' => 0,
        ];
    }

    public function removeItem($index)
    {
        unset($this->items[$index]);
        $this->items = array_values($this->items);
        $this->calculateTotals();
    }

    public function updatedItems()
    {
        $this->calculateTotals();
    }

    public function updatedDiscount()
    {
        $this->calculateTotals();
    }

    public function updatedDiscountType()
    {
        $this->calculateTotals();
    }

    private function calculateTotals()
    {
        $this->subtotal = 0;
        $this->tax = 0;

        foreach ($this->items as $item) {
            if (!isset($item['service_id'])) continue;

            $service = Service::find($item['service_id']);
            if (!$service) continue;

            $itemSubtotal = ($service->base_price ?? 0) * ($item['quantity'] ?? 1);
            $itemTax = $itemSubtotal * ($service->tax_rate ?? 0);

            $this->subtotal += $itemSubtotal;
            $this->tax += $itemTax;
        }

        $discountAmount = $this->discountType === 'percentage'
            ? ($this->subtotal * $this->discount) / 100
            : $this->discount;

        $this->total = max(0, $this->subtotal + $this->tax - $discountAmount);
    }

    public function createInvoice()
    {
        $this->validate();

        try {
            $invoice = Invoice::create([
                'patient_id' => $this->patientId,
                'visit_id' => $this->visitId,
                'billing_date' => now()->date(),
                'due_date' => now()->addDays(7)->date(),
                'subtotal' => $this->subtotal,
                'tax_total' => $this->tax,
                'discount_amount' => $this->discountType === 'percentage' ? ($this->subtotal * $this->discount) / 100 : $this->discount,
                'discount_type' => $this->discountType,
                'total_amount' => $this->total,
                'status' => 'pending',
                'created_by' => auth()->id(),
            ]);

            foreach ($this->items as $item) {
                if (!isset($item['service_id'])) continue;

                $service = Service::find($item['service_id']);
                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'item_type' => 'service',
                    'item_id' => $service->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $service->base_price,
                    'tax_rate' => $service->tax_rate,
                    'tax_amount' => ($service->base_price * $item['quantity'] * $service->tax_rate),
                    'total' => ($service->base_price * $item['quantity'] * (1 + $service->tax_rate)),
                ]);
            }

            session()->flash('message', 'Invoice created successfully');
            $this->redirect(route('invoices.show', $invoice));
        } catch (\Exception $e) {
            $this->addError('general', 'Failed to create invoice: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.billing.invoice-create', [
            'services' => Service::where('is_active', true)->get(),
        ]);
    }
}
