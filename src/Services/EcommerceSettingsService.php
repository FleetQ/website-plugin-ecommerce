<?php

namespace FleetQ\EcommercePlugin\Services;

use App\Domain\Shared\Models\PluginState;

/**
 * Reads and writes e-commerce settings stored in PluginState metadata
 * (JSONB column scoped to team_id).
 */
class EcommerceSettingsService
{
    private const PLUGIN_ID = 'website-ecommerce';

    /**
     * @return array{driver: string, stripe_secret_key: ?string, stripe_publishable_key: ?string, paddle_vendor_id: ?string, paddle_vendor_auth_code: ?string, paddle_sandbox: bool, success_url: ?string, cancel_url: ?string}
     */
    public function getForTeam(string $teamId): array
    {
        $state = PluginState::where('plugin_id', self::PLUGIN_ID)
            ->where('team_id', $teamId)
            ->first();

        return array_merge($this->defaults(), (array) ($state?->metadata ?? []));
    }

    /**
     * @param  array<string, mixed>  $settings
     */
    public function saveForTeam(string $teamId, array $settings): void
    {
        PluginState::updateOrCreate(
            ['plugin_id' => self::PLUGIN_ID, 'team_id' => $teamId],
            ['metadata' => array_merge($this->getForTeam($teamId), $settings)],
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function defaults(): array
    {
        return [
            'driver'                  => 'stripe',
            'stripe_secret_key'       => null,
            'stripe_publishable_key'  => null,
            'paddle_vendor_id'        => null,
            'paddle_vendor_auth_code' => null,
            'paddle_sandbox'          => false,
            'success_url'             => null,
            'cancel_url'              => null,
        ];
    }
}
