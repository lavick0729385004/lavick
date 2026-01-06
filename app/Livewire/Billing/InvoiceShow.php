<?php

namespace App\Livewire\Billing;

use App\Models\Invoice;
use App\Models\Payment;
use Livewire\Component;

class InvoiceShow extends Component
{
    public Invoice $invoice;
    public bool $showPaymentModal = false;

    protected $listeners = ['payment-initiated' => 'onPaymentInitiated'];

    public function openPaymentModal()
    {
        if ($this->invoice->balance > 0) {
            $this->showPaymentModal = true;
        }
    }

    public function onPaymentInitiated($data)
    {
        $this->invoice->refresh();
        $this->showPaymentModal = false;
        $this->dispatch('invoice-updated');
    }

    public function cancelInvoice()
    {
        if ($this->invoice->status !== 'paid' && $this->invoice->paid_amount == 0) {
            $this->invoice->update(['status' => 'cancelled']);
            session()->flash('message', 'Invoice cancelled');
            $this->redirect(route('invoices.index'));
        }
    }

    public function printInvoice()
    {
        return response()->streamDownload(
            function () {
                echo view('invoices.print', ['invoice' => $this->invoice]);
            },
            "{$this->invoice->invoice_number}.pdf"
        );
    }

    public function render()
    {
        return view('livewire.billing.invoice-show', [
            'payments' => $this->invoice->payments()->get(),
        ]);
    }
}
