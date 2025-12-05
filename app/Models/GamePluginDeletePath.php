<?php

namespace Pterodactyl\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $game_plugin_id
 * @property string $path
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class GamePluginDeletePath extends Model
{
    public const RESOURCE_NAME = 'game_plugin_delete_path';

    protected $table = 'game_plugin_delete_paths';

    protected $fillable = [
        'game_plugin_id',
        'path',
    ];

    public function plugin(): BelongsTo
    {
        return $this->belongsTo(GamePlugin::class, 'game_plugin_id');
    }
}
