<?php

namespace Pterodactyl\Services\Servers;

use Pterodactyl\Models\GamePlugin;
use Pterodactyl\Models\GamePluginInstalled;
use Pterodactyl\Models\Server;
use Pterodactyl\Repositories\Wings\DaemonGamePluginRepository;
use Illuminate\Support\Collection;

class GamePluginInstallerService
{
    public function __construct(private DaemonGamePluginRepository $daemonRepository)
    {
    }

    /**
     * Return plugins available for the given egg.
     */
    public function getPlugins(Server $server): Collection
    {
        $installedIds = $server->pluginInstalls()->pluck('game_plugin_id')->toArray();

        $plugins = $server->egg->gamePlugins()->orderBy('name')->get();

        return $plugins->map(function (GamePlugin $plugin) use ($installedIds) {
            $plugin->setAttribute('installed', in_array($plugin->id, $installedIds) ? 1 : 0);
            return $plugin;
        });
    }

    /**
     * Mark a plugin as installed for the server.
     */
    public function install(Server $server, int $pluginId): void
    {
        $plugin = GamePlugin::query()
            ->where('id', $pluginId)
            ->whereHas('eggs', fn ($q) => $q->where('eggs.id', $server->egg_id))
            ->firstOrFail();
        logger()->error($plugin);
        $this->daemonRepository->setServer($server)->install([
            'download_url' => $plugin->download_url,
            'install_path' => $plugin->install_path,
            'decompress' => $plugin->decompress_type === 'zip',
        ]);
        


        GamePluginInstalled::firstOrCreate([
            'server_id' => $server->id,
            'game_plugin_id' => $pluginId,
        ]);
    }

    /**
     * Remove a plugin install record for the server.
     */
    public function uninstall(Server $server, int $pluginId): void
    {
        $plugin = GamePlugin::query()
            ->with('deletePaths')
            ->where('id', $pluginId)
            ->whereHas('eggs', fn ($q) => $q->where('eggs.id', $server->egg_id))
            ->firstOrFail();

        $this->daemonRepository->setServer($server)->uninstall([
            'delete_all' => (bool) $plugin->delete_all,
            'paths' => $plugin->deletePaths->pluck('path')->toArray(),
        ]);

        GamePluginInstalled::query()
            ->where('server_id', $server->id)
            ->where('game_plugin_id', $pluginId)
            ->delete();
    }
}
