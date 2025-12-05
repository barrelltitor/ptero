<?php

namespace Pterodactyl\Http\Requests\Admin;

class GamePluginFormRequest extends AdminFormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:191',
            'version' => 'nullable|string|max:191',
            'category' => 'nullable|string|max:191',
            'description' => 'nullable|string',
            'download_url' => 'required|string|url',
            'decompress_type' => 'required|string|in:none,zip',
            'install_path' => 'nullable|string|max:255',
            'delete_all' => 'sometimes|boolean',
            'eggs' => 'sometimes|array',
            'eggs.*' => 'integer|exists:eggs,id',
            'delete_paths' => 'sometimes|array',
            'delete_paths.*' => 'nullable|string|max:255',
        ];
    }
}
