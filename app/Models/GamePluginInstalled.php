<?php

namespace Pterodactyl\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GamePluginInstalled extends Model
{
    protected $table = 'game_plugin_installed';

    protected $fillable = [
        'server_id',
        'game_plugin_id',
    ];

    public function server(): BelongsTo
    {
        return $this->belongsTo(Server::class);
    }

    public function plugin(): BelongsTo
    {
        return $this->belongsTo(GamePlugin::class, 'game_plugin_id');
    }
}
