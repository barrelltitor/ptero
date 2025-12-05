<?php

namespace Pterodactyl\Http\Controllers\Api\Client\Servers;

use Pterodactyl\Models\Server;
use Illuminate\Http\JsonResponse;
use Illuminate\Auth\Access\AuthorizationException;
use Pterodactyl\Http\Controllers\Api\Client\ClientApiController;
use Pterodactyl\Services\Servers\GamePluginInstallerService;
use Pterodactyl\Models\Permission;
use Pterodactyl\Http\Requests\Api\Client\Servers\Plugins\GamePluginInstallRequest;
use Pterodactyl\Http\Requests\Api\Client\Servers\Plugins\GamePluginUninstallRequest;
use Pterodactyl\Facades\Activity;

class GamePluginInstallerController extends ClientApiController
{
    public function __construct(private GamePluginInstallerService $service)
    {
        parent::__construct();
    }

    /**
     * List available plugins for this server.
     */
    public function index(Server $server): JsonResponse
    {
        if (!$this->request->user()->can(Permission::ACTION_GAMEPLUGIN_MANAGE, $server)) {
            throw new AuthorizationException();
        }

        $plugins = $this->service->getPlugins($server);

        $data = $plugins->map(function ($plugin) {
            return [
                'id' => $plugin->id,
                'name' => $plugin->name,
                'version' => $plugin->version,
                'category' => $plugin->category,
                'description' => $plugin->description,
                'tagLine' => $plugin->category,
                'installed' => (bool) $plugin->installed,
            ];
        });

        return response()->json(['data' => $data]);
    }

    /**
     * Install a plugin.
     */
    public function install(GamePluginInstallRequest $request, Server $server): JsonResponse
    {
        $pluginId = (int) $request->input('plugin_id');

        $this->service->install($server, $pluginId);

        Activity::event('server:gameplugin.install')
            ->property('plugin_id', $pluginId)
            ->property('server_id', $server->id)
            ->log();

        return response()->json(['installed' => true]);
    }

    /**
     * Uninstall a plugin.
     */
    public function uninstall(GamePluginUninstallRequest $request, Server $server): JsonResponse
    {
        $pluginId = (int) $request->input('plugin_id');


        $this->service->uninstall($server, $pluginId);

        Activity::event('server:gameplugin.uninstall')
            ->property('plugin_id', $pluginId)
            ->property('server_id', $server->id)
            ->log();

        return response()->json(['installed' => false]);
    }
}
