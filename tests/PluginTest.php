<?php

namespace PluginTests;

use App\Events\MSMessageEvent;
use App\Mqtt\MSMessage;
use Illuminate\Support\Facades\Event;
use Tchoblond59\SSRollerShutter\Events\SSRollerShutterEvent;
use Tchoblond59\SSRollerShutter\Listeners\SSRollerShutterListener;
use Tchoblond59\SSRollerShutter\Models\RollerShutterConfig;
use Tchoblond59\SSRollerShutter\Models\RollerShutterState;
use Tchoblond59\SSRollerShutter\Models\SSRollerShutter;
use Tchoblond59\SSRollerShutter\Seeders\RollerShutterStateSeeder;

class PluginTest extends TestCase
{
    public function testNativeDashboardWaitsForPositionFeedback(): void
    {
        $sensor = $this->sensor(\Tchoblond59\SSRollerShutter\SSRollerShutterPlugin::TYPE);
        $widget = $this->widget($sensor);
        $url = "/dashboard/$widget->dashboard_id/widget/$widget->id/action";
        $device = app(\App\Devices\DeviceRegistry::class)->resolve($sensor);
        $this->expectPublications([
            ['plugin-tests/42/1/1/0/29', '1'], ['plugin-tests/42/1/1/0/30', '1'],
            ['plugin-tests/42/1/1/0/31', '1'], ['plugin-tests/42/1/1/0/3', '75'],
        ]);
        foreach (['open', 'close', 'stop'] as $action) {
            $this->postJson($url, compact('action'))->assertOk()->assertJsonPath('status', 'sent');
        }
        $this->postJson($url, ['action' => 'position', 'value' => 75])->assertOk();
        $this->assertNull($device->state()->state['position']);
        $message = new MSMessage(0);
        $message->set(42, 1, 'V_PERCENTAGE');
        $message->setMessage('42');
        (new SSRollerShutterListener())->handle(new MSMessageEvent($message));
        $this->assertSame(42, $device->state()->state['position']);
        app(\App\Plugins\PluginManager::class)->discover();
        $this->postJson($url, ['action' => 'open'])->assertForbidden();
        $this->postJson('/SSRollerShutter/open', ['sensor' => $sensor->id, 'widget' => $widget->id])->assertForbidden();
    }

    public function testAnonymousControlsCannotReachHardware(): void
    {
        foreach (['open', 'close', 'stop'] as $action) {
            $this->post('/SSRollerShutter/'.$action)->assertRedirect('/login');
        }
    }

    public function testActuatorCommandsKeepTheirMySensorsTopics(): void
    {
        $sensor = $this->sensor(\Tchoblond59\SSRollerShutter\SSRollerShutterPlugin::TYPE);
        $shutter = SSRollerShutter::findOrFail($sensor->id);
        $this->expectPublications([
            ['plugin-tests/42/1/1/0/29', '1'], ['plugin-tests/42/1/1/0/30', '1'],
            ['plugin-tests/42/1/1/0/31', '1'], ['plugin-tests/42/1/1/0/3', '75'],
            ['plugin-tests/42/2/1/1/2', '1'], ['plugin-tests/42/4/1/1/2', '1'],
        ]);
        $shutter->open(); $shutter->close(); $shutter->stop();
        $shutter->setValue(75); $shutter->calibrate(); $shutter->endStop();
        $this->assertTrue(true);
    }

    public function testStateSeedingIsIdempotent(): void
    {
        $this->seed(RollerShutterStateSeeder::class);
        $this->seed(RollerShutterStateSeeder::class);
        $this->assertSame(3, RollerShutterState::count());
    }

    public function testDefaultConfigurationDoesNotAssumeFixedStateIds(): void
    {
        $custom = new RollerShutterState();
        $custom->forceFill(['name' => 'Custom', 'image' => '', 'message_type' => 99]);
        $custom->save();
        $sensor = $this->sensor(\Tchoblond59\SSRollerShutter\SSRollerShutterPlugin::TYPE);
        $shutter = SSRollerShutter::findOrFail($sensor->id);
        $config = $shutter->ensureConfig();
        $this->assertSame(31, (int) $config->state->message_type);
        $this->assertSame($config->id, $shutter->ensureConfig()->id);
        $this->assertSame(1, RollerShutterConfig::count());
    }

    public function testUnconfiguredSensorHasUnknownTitle(): void
    {
        $sensor = $this->sensor(\Tchoblond59\SSRollerShutter\SSRollerShutterPlugin::TYPE);
        $this->assertSame('Etat inconnu', SSRollerShutter::findOrFail($sensor->id)->title);
    }

    public function testReceivedPositionOnlyUpdatesTheMatchingChildSensor(): void
    {
        Event::fake([SSRollerShutterEvent::class]);
        $this->seed(RollerShutterStateSeeder::class);
        $sensors = [];
        foreach ([1, 2] as $address) {
            $sensor = $this->sensor(\Tchoblond59\SSRollerShutter\SSRollerShutterPlugin::TYPE, $address);
            $sensors[] = $sensor;
            RollerShutterConfig::create(['sensor_id' => $sensor->id, 'roller_shutter_state_id' => RollerShutterState::where('message_type', 31)->value('id')]);
        }
        $message = new MSMessage(0);
        $message->set(42, 2, 'V_PERCENTAGE');
        $message->setMessage('75');
        (new SSRollerShutterListener())->handle(new MSMessageEvent($message));
        $this->assertSame(0, (int) SSRollerShutter::findOrFail($sensors[0]->id)->config->percent);
        $this->assertSame(75, (int) SSRollerShutter::findOrFail($sensors[1]->id)->config->percent);
        Event::assertDispatched(SSRollerShutterEvent::class);
    }

    public function testFrameDescriptionRequiresASetMessage(): void
    {
        $plugin = new \Tchoblond59\SSRollerShutter\SSRollerShutterPlugin();
        $frame = fn (int $command) => new \LaraHome\Contracts\Messages\MessageFrame(
            1, 2, $command, 3, 0, '75', $plugin::TYPE
        );
        self::assertSame('Position du volet à 75 %', $plugin->describeMessage($frame(1))?->title);
        self::assertNull($plugin->describeMessage($frame(2)));
    }
}
