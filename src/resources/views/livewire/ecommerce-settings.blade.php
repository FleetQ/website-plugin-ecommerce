<div class="space-y-6">
    <div>
        <h3 class="text-base font-semibold text-gray-900">E-commerce Settings</h3>
        <p class="text-sm text-gray-500 mt-1">Configure your payment provider for websites with online stores.</p>
    </div>

    @if($saved)
        <div class="p-3 bg-green-50 text-green-700 rounded-lg text-sm font-medium">
            ✓ Settings saved successfully.
        </div>
    @endif

    <form wire:submit="save" class="space-y-5">

        {{-- Payment Driver --}}
        <div>
            <x-form-select
                wire:model.live="driver"
                label="Payment Provider"
                hint="Choose how customers pay on your websites."
            >
                @foreach($availableDrivers as $d)
                    <option value="{{ $d['driver'] }}">{{ $d['label'] }}</option>
                @endforeach
            </x-form-select>
        </div>

        {{-- Stripe Fields --}}
        @if($driver === 'stripe')
            <div class="p-4 bg-gray-50 rounded-xl space-y-4">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Stripe Configuration</p>
                <x-form-input
                    wire:model="stripePublishableKey"
                    label="Publishable Key"
                    placeholder="pk_live_..."
                    hint="Embedded in your website's JavaScript. Safe to expose publicly."
                />
                <x-form-input
                    wire:model="stripeSecretKey"
                    type="password"
                    label="Secret Key"
                    placeholder="sk_live_..."
                    hint="Server-side only. Never exposed to customers."
                />
            </div>
        @endif

        {{-- Paddle Fields --}}
        @if($driver === 'paddle')
            <div class="p-4 bg-gray-50 rounded-xl space-y-4">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Paddle Configuration</p>
                <x-form-input
                    wire:model="paddleVendorId"
                    label="Vendor ID"
                    placeholder="12345"
                />
                <x-form-input
                    wire:model="paddleVendorAuthCode"
                    type="password"
                    label="Vendor Auth Code"
                />
                <x-form-checkbox
                    wire:model="paddleSandbox"
                    label="Use Paddle Sandbox (test mode)"
                />
            </div>
        @endif

        {{-- Redirect URLs --}}
        <div class="p-4 bg-gray-50 rounded-xl space-y-4">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Redirect URLs</p>
            <x-form-input
                wire:model="successUrl"
                label="Success URL"
                placeholder="https://yoursite.com/thank-you"
                hint="Where to send customers after a successful payment. Leave blank for default."
            />
            <x-form-input
                wire:model="cancelUrl"
                label="Cancel URL"
                placeholder="https://yoursite.com/shop"
                hint="Where to send customers if they cancel checkout."
            />
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-5 py-2 bg-primary-600 text-white font-medium rounded-lg hover:bg-primary-700">
                Save Settings
            </button>
        </div>
    </form>
</div>
