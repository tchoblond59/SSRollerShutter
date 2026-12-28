<?php

namespace Tchoblond59\SSRollerShutter;

use LaraHome\Contracts\Data\PluginDefinition;
use LaraHome\Contracts\Data\WidgetDefinition;
use LaraHome\Contracts\Plugins\ProvidesSettings;
use LaraHome\Contracts\Plugins\ProvidesMessageHandlers;
use LaraHome\Contracts\Widgets\ProvidesWidgets;

final class SSRollerShutterPlugin implements ProvidesWidgets, ProvidesSettings, ProvidesMessageHandlers, \LaraHome\Contracts\Plugins\HasLifecycle
{
    public const ID = 'tchoblond59/ssrollershutter';
    public const TYPE = self::ID.':shutter';

    public function definition(): PluginDefinition
    {
        return new PluginDefinition(self::ID, 'SSRollerShutter', 'Volet MySensors');
    }

    public function devices(): array
    {
        return ['shutter' => Shutter::class];
    }

    public function widgets(): array
    {
        return [new WidgetDefinition('shutter', 'Volet', 'shutter', stateKey: 'position')];
    }

    public function onEnable(): void
    {
        (new Seeders\RollerShutterStateSeeder())->run();
    }

    public function onDisable(): void
    {
        // Keep the last known position and state identifiers.
    }

    public function settingsRoutes(): array
    {
        return ['shutter' => 'settings.'.self::TYPE];
    }

    public function messageHandlers(): array
    {
        return [Listeners\SSRollerShutterListener::class];
    }
}
