<?php

namespace Pterodactyl\Repositories\Wings;

use Webmozart\Assert\Assert;
use Pterodactyl\Models\Server;
use GuzzleHttp\Exception\TransferException;
use Pterodactyl\Exceptions\Http\Connection\DaemonConnectionException;

/**
 * @method \Pterodactyl\Repositories\Wings\DaemonGamePluginRepository setNode(\Pterodactyl\Models\Node $node)
 * @method \Pterodactyl\Repositories\Wings\DaemonGamePluginRepository setServer(\Pterodactyl\Models\Server $server)
 */
class DaemonGamePluginRepository extends DaemonRepository
{
    /**
        * Install a gameplugin
        *
        * @throws DaemonConnectionException
        */
    public function install(array $payload): void
    {
        Assert::isInstanceOf($this->server, Server::class);

        try {
            $this->getHttpClient()->post(sprintf('/api/servers/%s/gameplugins/install', $this->server->uuid), [
                'json' => $payload,
            ]);
        } catch (TransferException $exception) {
            throw new DaemonConnectionException($exception);
        }
    }

    /**
        * Uninstall a gameplugin
        *
        * @throws DaemonConnectionException
        */
    public function uninstall(array $payload): void
    {
        Assert::isInstanceOf($this->server, Server::class);

        try {
            $this->getHttpClient()->post(sprintf('/api/servers/%s/gameplugins/uninstall', $this->server->uuid), [
                'json' => $payload,
            ]);
        } catch (TransferException $exception) {
            throw new DaemonConnectionException($exception);
        }
    }
}
