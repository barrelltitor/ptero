<?php

namespace Pterodactyl\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany as BelongsToManyServers;

/**
 * @property int $id
 * @property string $name
 * @property string|null $version
 * @property string|null $category
 * @property string|null $description
 * @property string $download_url
 * @property string $decompress_type
 * @property string $install_path
 * @property bool $delete_all
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class GamePlugin extends Model
{
    public const RESOURCE_NAME = 'game_plugin';

    protected $table = 'game_plugins';

    protected $fillable = [
        'name',
        'version',
        'category',
        'description',
        'download_url',
        'decompress_type',
        'install_path',
        'delete_all',
    ];

    protected $casts = [
        'delete_all' => 'boolean',
    ];

    /**
     * Eggs that this plugin supports.
     */
    public function eggs(): BelongsToMany
    {
        return $this->belongsToMany(Egg::class, 'game_plugin_egg', 'game_plugin_id', 'egg_id');
    }

    /**
     * Servers that have this plugin installed.
     */
    public function servers(): BelongsToManyServers
    {
        return $this->belongsToMany(Server::class, 'game_plugin_installed', 'game_plugin_id', 'server_id')->withTimestamps();
    }

    /**
     * Delete paths to remove when uninstalling (if delete_all is false).
     */
    public function deletePaths(): HasMany
    {
        return $this->hasMany(GamePluginDeletePath::class);
    }
}
