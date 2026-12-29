<?php

namespace Tchoblond59\SSRollerShutter;

use LaraHome\Contracts\Data\PluginDefinition;
use LaraHome\Contracts\Data\WidgetDefinition;
use LaraHome\Contracts\Plugins\ProvidesSettings;
use LaraHome\Contracts\Messages\MessageDescription;
use LaraHome\Contracts\Messages\MessageFrame;
use LaraHome\Contracts\Messages\MessageMatch;
use LaraHome\Contracts\Plugins\ProvidesMessageDescriptions;
use LaraHome\Contracts\Plugins\ProvidesMessageHandlers;
use LaraHome\Contracts\Widgets\ProvidesWidgets;

final class SSRollerShutterPlugin implements ProvidesMessageDescriptions, ProvidesWidgets, ProvidesSettings, ProvidesMessageHandlers, \LaraHome\Contracts\Plugins\HasLifecycle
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

    public function describeMessage(MessageFrame $frame): ?MessageDescription
    {
        if ($frame->command !== 1 || $frame->deviceType !== self::TYPE) {
            return null;
        }

        $title = match ($frame->type) {
            3 => preg_match('/^(?:[0-9]{1,2}|100)$/D', $frame->value) ? "Position du volet à {$frame->value} %" : null,
            29 => 'Montée du volet',
            30 => 'Descente du volet',
            31 => 'Arrêt du volet',
            default => null,
        };

        return $title === null ? null : new MessageDescription(
            $title,
            MessageMatch::AssociatedSensor,
            'blinds',
        );
    }
}
