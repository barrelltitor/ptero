@extends('layouts.admin')

@section('title')
    {{ $plugin->exists ? 'Edit Gameplugin' : 'Create Gameplugin' }}
@endsection

@section('content-header')
    <h1>
        {{ $plugin->exists ? 'Edit Gameplugin' : 'Create Gameplugin' }}
        <small>{{ $plugin->exists ? 'Edit a gameplugin' : 'Create a new gameplugin' }}.</small>
    </h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">Admin</a></li>
        <li><a href="{{ route('admin.gameplugins') }}">Gameplugin Manager</a></li>
        <li class="active">{{ $plugin->exists ? 'Edit Gameplugin' : 'Create Gameplugin' }}</li>
    </ol>
@endsection

@section('content')
    <form action="{{ $plugin->exists ? route('admin.gameplugins.view', $plugin->id) : route('admin.gameplugins.new') }}" method="POST">
        @if ($plugin->exists)
            {!! method_field('PATCH') !!}
        @endif
        {!! csrf_field() !!}

        <div class="row">
            <div class="col-xs-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">{{ $plugin->exists ? 'Edit Gameplugin' : 'Create Gameplugin' }}</h3>
                        <div class="box-tools">
                            <a href="{{ route('admin.gameplugins') }}" class="btn btn-sm btn-default">Go Back</a>
                        </div>
                    </div>
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-8 form-group">
                                <label for="pName">Name</label>
                                <input type="text" id="pName" name="name" class="form-control" value="{{ old('name', $plugin->name) }}" required>
                                <p class="text-muted small">For example: Health System</p>
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="pVersion">Version</label>
                                <input type="text" id="pVersion" name="version" class="form-control" value="{{ old('version', $plugin->version) }}">
                                <p class="text-muted small">For example: 1.0</p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="pCategory">Category</label>
                                <input type="text" id="pCategory" name="category" class="form-control" value="{{ old('category', $plugin->category) }}">
                                <p class="text-muted small">For example: Tools</p>
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="pEggs">Servers (when it's available)</label>
                                <select id="pEggs" name="eggs[]" class="form-control" multiple>
                                    @foreach ($eggs as $egg)
                                        <option value="{{ $egg->id }}" @selected(collect(old('eggs', $plugin->eggs->pluck('id') ?? []))->contains($egg->id))>
                                            {{ $egg->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <p class="text-muted small">Select eggs</p>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="pDescription">Description</label>
                            <textarea id="pDescription" name="description" class="form-control" rows="3">{{ old('description', $plugin->description) }}</textarea>
                            <p class="text-muted small">Short description</p>
                        </div>

                        <div class="row">
                            <div class="col-md-8 form-group">
                                <label for="pDownloadUrl">Download URL</label>
                                <input type="text" id="pDownloadUrl" name="download_url" class="form-control" value="{{ old('download_url', $plugin->download_url) }}" required>
                                <p class="text-muted small">This file will be downloaded when users install this plugin.</p>
                            </div>
                            <div class="col-md-4 form-group">
                                @php
                                    $decompress = old('decompress_type', $plugin->decompress_type ?? 'none');
                                @endphp
                                <label for="pDecompressZip">Unarchive (zip)</label>
                                <div class="checkbox">
                                    <label>
                                        <input type="hidden" id="pDecompressTypeValue" name="decompress_type" value="{{ $decompress }}">
                                        <input type="checkbox" id="pDecompressZip" {{ $decompress === 'zip' ? 'checked' : '' }}>
                                        Unzip after download
                                    </label>
                                </div>
                                <p class="text-muted small">If the file is a .zip, unzip it after download.</p>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="pInstallPath">Install Folder</label>
                            <div class="input-group">
                                <span class="input-group-addon">/home/container/</span>
                                <input type="text" id="pInstallPath" name="install_path" class="form-control" value="{{ ltrim(str_replace('/home/container', '', old('install_path', $plugin->install_path ?? '')), '/') }}">
                            </div>
                            <p class="text-muted small">The plugin will download to this folder. Leave blank to use the root (<code>/home/container</code>).</p>
                        </div>

                        <div class="form-group">
                            <button type="button" id="addDeletePath" class="btn btn-sm btn-success"><i class="fa fa-plus"></i> Add New Line</button>
                        </div>

                        <div class="checkbox">
                            <label>
                                <input type="checkbox" name="delete_all" id="pDeleteAll" value="1" @checked(old('delete_all', $plugin->delete_all))>
                                Delete all files from server base folder
                            </label>
                        </div>

                        <div id="deletePathsContainer">
                            @php
                                $existingPaths = old('delete_paths', $plugin->deletePaths->pluck('path')->toArray() ?? []);
                            @endphp
                            @foreach ($existingPaths as $path)
                                @if (trim($path) !== '')
                                    <div class="delete-path-row form-group">
                                        <div class="input-group">
                                            <span class="input-group-addon">/home/container/</span>
                                            <input type="text" name="delete_paths[]" class="form-control" value="{{ $path }}" placeholder="For example: mymod.jar">
                                            <span class="input-group-btn">
                                                <button type="button" class="btn btn-danger remove-delete-path"><i class="fa fa-trash"></i> Remove Line</button>
                                            </span>
                                        </div>
                                        <p class="text-muted small">This folder or file will be deleted when users remove this plugin.</p>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                    <div class="box-footer">
                        <button type="submit" class="btn btn-success pull-right">{{ $plugin->exists ? 'Update' : 'Create' }}</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@section('footer-scripts')
    @parent
    <script src="{{ asset('themes/default/js/vendor/select2.min.js') }}"></script>
    <script>
        $('#pEggs').select2();

        const container = document.getElementById('deletePathsContainer');
        const deleteAllCheckbox = document.getElementById('pDeleteAll');
        const decompressCheckbox = document.getElementById('pDecompressZip');
        const decompressValue = document.getElementById('pDecompressTypeValue');
        const downloadUrlInput = document.getElementById('pDownloadUrl');
        const installPathInput = document.getElementById('pInstallPath');

        function addDeletePathRow(value = '') {
            const row = document.createElement('div');
            row.className = 'delete-path-row form-group';
            row.innerHTML = `
                <div class="input-group">
                    <span class="input-group-addon">/home/container/</span>
                    <input type="text" name="delete_paths[]" class="form-control" value="${value}" placeholder="For example: mymod.jar">
                    <span class="input-group-btn">
                        <button type="button" class="btn btn-danger remove-delete-path"><i class="fa fa-trash"></i> Remove Line</button>
                    </span>
                </div>
                <p class="text-muted small">This folder or file will be deleted when users remove this plugin.</p>
            `;
            container.appendChild(row);
        }

        document.getElementById('addDeletePath').addEventListener('click', () => addDeletePathRow());

        container.addEventListener('click', (e) => {
            if (e.target.closest('.remove-delete-path')) {
                e.preventDefault();
                const row = e.target.closest('.delete-path-row');
                if (row) {
                    row.remove();
                }
            }
        });

        function toggleDeletePaths() {
            container.style.display = deleteAllCheckbox.checked ? 'none' : 'block';
        }

        deleteAllCheckbox.addEventListener('change', toggleDeletePaths);
        toggleDeletePaths();

        @if (empty($existingPaths))
            addDeletePathRow();
        @endif

        function updateDecompress() {
            decompressValue.value = decompressCheckbox.checked ? 'zip' : 'none';
        }
        decompressCheckbox.addEventListener('change', updateDecompress);
        updateDecompress();

        function autoDetectZip() {
            const url = downloadUrlInput.value.toLowerCase();
            const looksZip = /\.zip($|\?)/i.test(url);
            if (looksZip) {
                decompressCheckbox.checked = true;
            }
            updateDecompress();
        }
        downloadUrlInput.addEventListener('blur', autoDetectZip);
        autoDetectZip();

        const formEl = document.querySelector('form');
        formEl.addEventListener('submit', () => {
            updateDecompress();
        });
    </script>
@endsection
