<?php

namespace Pterodactyl\Http\Requests\Api\Client\Servers\Plugins;

use Pterodactyl\Models\Permission;
use Pterodactyl\Http\Requests\Api\Client\ClientApiRequest;

class GamePluginInstallRequest extends ClientApiRequest
{
    public function permission(): string
    {
        return Permission::ACTION_GAMEPLUGIN_INSTALL;
    }

    public function rules(): array
    {
        return [
            'plugin_id' => 'required|integer|exists:game_plugins,id',
        ];
    }
}
