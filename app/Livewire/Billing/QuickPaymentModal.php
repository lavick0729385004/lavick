<?php

namespace App\Livewire\Billing;

use App\Models\Invoice;
use App\Models\Payment;
use App\Services\PaymentGateways\PaymentGatewayFactory;
use Livewire\Component;

class QuickPaymentModal extends Component
{
    public Invoice $invoice;
    public float $amount;
    public string $gateway = 'mpesa_stk';
    public bool $showModal = false;

    protected $rules = [
        'amount' => 'required|numeric|min:1',
        'gateway' => 'required|in:mpesa_stk,paystack',
    ];

    public function mount(Invoice $invoice)
    {
        $this->invoice = $invoice;
        $this->amount = $invoice->balance;
        $this->gateway = config('payment_gateways.default_gateway', 'mpesa_stk');
    }

    public function initiatePayment()
    {
        $this->validate();

        try {
            // Create payment record
            $payment = Payment::create([
                'invoice_id' => $this->invoice->id,
                'patient_id' => $this->invoice->patient_id,
                'amount' => $this->amount,
                'payment_method' => 'mobile',
                'gateway' => $this->gateway,
                'status' => 'pending',
            ]);

            // Get gateway service and initiate payment
            $service = PaymentGatewayFactory::make($this->gateway);
            $result = $service->initiate($payment);

            if ($result['status'] === 'success') {
                $payment->update([
                    'gateway_reference' => $result['checkout_request_id'] ?? $result['request_id'] ?? null,
                ]);

                $this->dispatch('payment-initiated', [
                    'payment_id' => $payment->id,
                    'redirect_url' => $result['authorization_url'] ?? null,
                ]);

                $this->showModal = false;
                $this->resetForm();

                session()->flash('message', 'Payment initiated. Please complete on your phone.');
            } else {
                $this->addError('gateway', $result['message'] ?? 'Payment initiation failed');
            }
        } catch (\Exception $e) {
            \Log::error('Payment initiation error', ['error' => $e->getMessage()]);
            $this->addError('gateway', 'An error occurred. Please try again.');
        }
    }

    private function resetForm()
    {
        $this->amount = $this->invoice->balance;
        $this->gateway = config('payment_gateways.default_gateway', 'mpesa_stk');
    }

    public function render()
    {
        return view('livewire.billing.quick-payment-modal', [
            'gateways' => PaymentGatewayFactory::getAvailableGateways(),
            'balance' => $this->invoice->balance,
        ]);
    }
}
