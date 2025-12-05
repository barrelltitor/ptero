<?php

namespace Pterodactyl\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\View\Factory as ViewFactory;
use Pterodactyl\Http\Controllers\Controller;
use Pterodactyl\Http\Requests\Admin\GamePluginFormRequest;
use Pterodactyl\Models\Egg;
use Pterodactyl\Models\GamePlugin;
use Prologue\Alerts\AlertsMessageBag;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;

class GamePluginController extends Controller
{
    public function __construct(
        protected ViewFactory $view,
        protected AlertsMessageBag $alert,
    ) {
    }

    /**
     * List all plugins.
     */
    public function index(): View
    {
        return $this->view->make('admin.gameplugins.index', [
            'plugins' => GamePlugin::query()->withCount(['eggs', 'servers'])->orderBy('id')->get(),
        ]);
    }

    /**
     * Show create form.
     */
    public function create(): View
    {
        return $this->view->make('admin.gameplugins.view_alt', [
            'plugin' => new GamePlugin(),
            'eggs' => Egg::query()->orderBy('name')->get(),
        ]);
    }

    /**
     * Store a new plugin.
     */
    public function store(GamePluginFormRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $this->validatePaths($data);
        $data = $this->normalizePaths($data);
        $payload = Arr::only($data, [
            'name',
            'version',
            'category',
            'description',
            'download_url',
            'decompress_type',
            'install_path',
            'delete_all',
        ]);

        $plugin = GamePlugin::query()->create($payload);
        $plugin->eggs()->sync($data['eggs'] ?? []);

        $this->updateDeletePaths($plugin, $data);

        $this->alert->success('Plugin was created successfully.')->flash();

        return redirect()->route('admin.gameplugins.view', $plugin->id);
    }

    /**
     * Show edit form.
     */
    public function edit(GamePlugin $plugin): View
    {
        return $this->view->make('admin.gameplugins.view_alt', [
            'plugin' => $plugin->load('deletePaths', 'eggs'),
            'eggs' => Egg::query()->orderBy('name')->get(),
        ]);
    }

    /**
     * Update an existing plugin.
     */
    public function update(GamePluginFormRequest $request, GamePlugin $plugin): RedirectResponse
    {
        $data = $request->validated();
        $this->validatePaths($data);
        $data = $this->normalizePaths($data);
        $payload = Arr::only($data, [
            'name',
            'version',
            'category',
            'description',
            'download_url',
            'decompress_type',
            'install_path',
            'delete_all',
        ]);

        $plugin->forceFill($payload)->save();
        $plugin->eggs()->sync($data['eggs'] ?? []);

        $this->updateDeletePaths($plugin, $data);

        $this->alert->success('Plugin was updated successfully.')->flash();

        return redirect()->route('admin.gameplugins.view', $plugin->id);
    }

    /**
     * Delete a plugin.
     */
    public function destroy(GamePlugin $plugin): RedirectResponse
    {
        $plugin->delete();

        $this->alert->success('Plugin was deleted.')->flash();

        return redirect()->route('admin.gameplugins');
    }

    /**
     * List servers that have this plugin installed.
     */
    public function servers(GamePlugin $plugin): View
    {
        return $this->view->make('admin.gameplugins.servers', [
            'plugin' => $plugin,
            'servers' => $plugin->servers()->with('node')->orderBy('id')->get(),
        ]);
    }

    protected function updateDeletePaths(GamePlugin $plugin, array $data): void
    {
        $plugin->deletePaths()->delete();

        if (!($data['delete_all'] ?? false)) {
            $paths = $data['delete_paths'] ?? [];
            foreach ($paths as $path) {
                $trimmed = trim($path ?? '');
                if ($trimmed !== '') {
                    $plugin->deletePaths()->create(['path' => $trimmed]);
                }
            }
        }
    }

    /**
     * Normalize install/delete paths to be relative to /home/container.
     */
    protected function normalizePaths(array $data): array
    {
        if (isset($data['install_path'])) {
            $data['install_path'] = $this->cleanPath($data['install_path']);
        }

        if (isset($data['delete_paths']) && is_array($data['delete_paths'])) {
            $data['delete_paths'] = array_map(function ($path) {
                return $this->cleanPath($path ?? '');
            }, $data['delete_paths']);
        }

        return $data;
    }

    protected function cleanPath(string $path): string
    {
        $trimmed = trim($path);
        $trimmed = preg_replace('#^/?home/container/?#', '', $trimmed);
        return ltrim($trimmed, '/');
    }

    /**
     * Validate paths for traversal/absolute usage while keeping the form request simple.
     */
    protected function validatePaths(array $data): void
    {
        $rule = function (string $attribute, $value, bool $required = false) {
            $path = trim((string) $value);

            if ($path === '') {
                if ($required) {
                    $this->throwValidation($attribute, 'Install path is required.');
                }
                return;
            }

            if (str_contains($path, '..')) {
                $this->throwValidation($attribute, 'Paths may not contain ".." segments.');
            }

            if (preg_match('#^[A-Za-z]:#', $path) || str_starts_with($path, '\\\\')) {
                $this->throwValidation($attribute, 'Paths must be within /home/container.');
            }

            if (str_starts_with($path, '/') && !str_starts_with($path, '/home/container')) {
                $this->throwValidation($attribute, 'Paths must be relative to /home/container.');
            }
        };

        $rule('install_path', $data['install_path'] ?? '', false);

        if (!empty($data['delete_paths']) && is_array($data['delete_paths'])) {
            foreach ($data['delete_paths'] as $index => $path) {
                $rule("delete_paths.$index", $path ?? '', false);
            }
        }
    }

    protected function throwValidation(string $attribute, string $message): void
    {
        throw ValidationException::withMessages([
            $attribute => [$message],
        ]);
    }
}
