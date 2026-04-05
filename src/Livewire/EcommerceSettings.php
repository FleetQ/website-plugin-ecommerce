<?php

namespace FleetQ\EcommercePlugin\Livewire;

use FleetQ\EcommercePlugin\Payments\PaymentDriverFactory;
use FleetQ\EcommercePlugin\Services\EcommerceSettingsService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class EcommerceSettings extends Component
{
    public string $driver = 'stripe';

    public string $stripePublishableKey = '';

    public string $stripeSecretKey = '';

    public string $paddleVendorId = '';

    public string $paddleVendorAuthCode = '';

    public bool $paddleSandbox = false;

    public string $successUrl = '';

    public string $cancelUrl = '';

    public bool $saved = false;

    /** @var list<array{driver: string, label: string}> */
    public array $availableDrivers = [];

    public function mount(EcommerceSettingsService $service): void
    {
        $this->availableDrivers = PaymentDriverFactory::availableDrivers();

        $settings = $service->getForTeam(Auth::user()->currentTeam->id);

        $this->driver                = $settings['driver'] ?? 'stripe';
        $this->stripePublishableKey  = $settings['stripe_publishable_key'] ?? '';
        $this->stripeSecretKey       = $settings['stripe_secret_key'] ? '••••••••' : '';
        $this->paddleVendorId        = $settings['paddle_vendor_id'] ?? '';
        $this->paddleVendorAuthCode  = $settings['paddle_vendor_auth_code'] ? '••••••••' : '';
        $this->paddleSandbox         = (bool) ($settings['paddle_sandbox'] ?? false);
        $this->successUrl            = $settings['success_url'] ?? '';
        $this->cancelUrl             = $settings['cancel_url'] ?? '';
    }

    public function save(EcommerceSettingsService $service): void
    {
        $this->validate([
            'driver'      => ['required', 'string', 'in:stripe,paddle'],
            'successUrl'  => ['nullable', 'url', 'max:500'],
            'cancelUrl'   => ['nullable', 'url', 'max:500'],
        ]);

        $data = [
            'driver'      => $this->driver,
            'success_url' => $this->successUrl ?: null,
            'cancel_url'  => $this->cancelUrl ?: null,
        ];

        if ($this->driver === 'stripe') {
            $data['stripe_publishable_key'] = $this->stripePublishableKey ?: null;
            // Only update secret key if user entered a real value (not the masked placeholder)
            if ($this->stripeSecretKey && ! str_starts_with($this->stripeSecretKey, '••')) {
                $data['stripe_secret_key'] = $this->stripeSecretKey;
            }
        }

        if ($this->driver === 'paddle') {
            $data['paddle_vendor_id'] = $this->paddleVendorId ?: null;
            $data['paddle_sandbox']   = $this->paddleSandbox;
            if ($this->paddleVendorAuthCode && ! str_starts_with($this->paddleVendorAuthCode, '••')) {
                $data['paddle_vendor_auth_code'] = $this->paddleVendorAuthCode;
            }
        }

        $service->saveForTeam(Auth::user()->currentTeam->id, $data);

        $this->saved = true;
    }

    public function render(): \Illuminate\View\View
    {
        return view('fleetq-ecommerce::livewire.ecommerce-settings');
    }
}
