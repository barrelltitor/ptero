@extends('layouts.admin')

@section('title')
    {{ $plugin->exists ? 'Edit Gameplugin (Alt)' : 'Create Gameplugin (Alt)' }}
@endsection

@section('content-header')
    <h1>
        {{ $plugin->exists ? 'Edit Gameplugin' : 'Create Gameplugin' }}
        <small>Alternate layout preview.</small>
    </h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">Admin</a></li>
        <li><a href="{{ route('admin.gameplugins') }}">Gameplugin Manager</a></li>
        <li class="active">{{ $plugin->exists ? 'Edit (Alt)' : 'Create (Alt)' }}</li>
    </ol>
@endsection

@section('content')
    <form action="{{ $plugin->exists ? route('admin.gameplugins.view', $plugin->id) : route('admin.gameplugins.new') }}" method="POST">
        @if ($plugin->exists)
            {!! method_field('PATCH') !!}
        @endif
        {!! csrf_field() !!}

        @php
            $decompress = old('decompress_type', $plugin->decompress_type ?? 'none');
            $existingPaths = old('delete_paths', $plugin->deletePaths->pluck('path')->toArray() ?? []);
        @endphp

        <div class="row">
            <div class="col-xs-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Create Gameplugin</h3>
                        <div class="box-tools">
                            <a href="{{ route('admin.gameplugins') }}" class="btn btn-sm btn-default">Go Back</a>
                        </div>
                    </div>
                    <div class="box-body">
                        <div class="box box-default">
                            <div class="box-header with-border">
                                <h3 class="box-title">Basic info</h3>
                            </div>
                            <div class="box-body">
                                <div class="row">
                                    <div class="col-md-8 form-group">
                                        <label for="pName">Name*</label>
                                        <input type="text" id="pName" name="name" class="form-control" value="{{ old('name', $plugin->name) }}" required>
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label for="pVersion">Version</label>
                                        <input type="text" id="pVersion" name="version" class="form-control" value="{{ old('version', $plugin->version) }}">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label for="pCategory">Category</label>
                                        <input type="text" id="pCategory" name="category" class="form-control" value="{{ old('category', $plugin->category) }}">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label for="pDescription">Description (optional)</label>
                                        <textarea id="pDescription" name="description" class="form-control" rows="2">{{ old('description', $plugin->description) }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="box box-default">
                            <div class="box-header with-border">
                                <h3 class="box-title">Availability</h3>
                            </div>
                            <div class="box-body">
                                <div class="form-group">
                                    <label for="pEggs">Eggs</label>
                                    <select id="pEggs" name="eggs[]" class="form-control" multiple data-placeholder="Select eggs">
                                        @foreach ($eggs as $egg)
                                            <option value="{{ $egg->id }}" @selected(collect(old('eggs', $plugin->eggs->pluck('id') ?? []))->contains($egg->id))>
                                                {{ $egg->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <p class="text-muted small">Choose which eggs can see this plugin.</p>
                                </div>
                            </div>
                        </div>

                        <div class="box box-default">
                            <div class="box-header with-border">
                                <h3 class="box-title">Installation</h3>
                            </div>
                            <div class="box-body">
                                <div class="form-group">
                                    <label for="pDownloadUrl">Download URL*</label>
                                    <input type="text" id="pDownloadUrl" name="download_url" class="form-control" value="{{ old('download_url', $plugin->download_url) }}" required>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label for="pDecompressMode">Decompression</label>
                                        <div class="checkbox checkbox-primary no-margin-bottom">
                                            <input type="hidden" id="pDecompressTypeValue" name="decompress_type" value="{{ $decompress }}">
                                            <input type="checkbox" id="pDecompressZip" {{ $decompress === 'zip' ? 'checked' : '' }}>
                                            <label for="pDecompressZip">Decompress file</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label for="pInstallPath">Install folder (inside /home/container)</label>
                                        <div class="input-group">
                                            <span class="input-group-addon">/home/container/</span>
                                            <input type="text" id="pInstallPath" name="install_path" class="form-control" value="{{ ltrim(str_replace('/home/container', '', old('install_path', $plugin->install_path ?? '')), '/') }}">
                                        </div>
                                        <p class="text-muted small">Leave blank to install in the root (<code>/home/container</code>).</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="box box-default">
                            <div class="box-header with-border">
                                <h3 class="box-title">Uninstall cleanup</h3>
                            </div>
                            <div class="box-body">
                                <div class="checkbox checkbox-primary no-margin-bottom">
                                    <input type="checkbox" name="delete_all" id="pDeleteAll" value="1" @checked(old('delete_all', $plugin->delete_all))>
                                    <label for="pDeleteAll">Delete all files from server base folder</label>
                                </div>

                                <p class="text-muted small">Base path: <code>/home/container</code></p>

                                <div id="deletePathsContainer">
                                    <div id="deletePathsRows">
                                        @foreach ($existingPaths as $path)
                                            @if (trim($path) !== '')
                                                <div class="delete-path-row" style="margin-bottom: 10px;">
                                                    <div class="input-group">
                                                        <span class="input-group-addon">/home/container/</span>
                                                        <input type="text" class="form-control delete-path-input" name="delete_paths[]" value="{{ ltrim(str_replace('/home/container', '', $path), '/') }}" placeholder="plugins/my-plugin">
                                                        <span class="input-group-btn">
                                                            <button type="button" class="btn btn-danger remove-delete-path"><i class="fa fa-trash"></i></button>
                                                        </span>
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                    <button type="button" id="addDeletePath" class="btn btn-sm btn-default"><i class="fa fa-plus"></i> Add line</button>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="box-footer">
                        <a href="{{ route('admin.gameplugins') }}" class="btn btn-default">Cancel</a>
                        <button type="submit" class="btn btn-success pull-right">{{ $plugin->exists ? 'Update plugin' : 'Create plugin' }}</button>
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
        $('#pEggs').select2({
            placeholder: 'Select eggs',
            width: '100%',
            allowClear: true,
        });

        const deleteRows = document.getElementById('deletePathsRows');
        const deleteContainer = document.getElementById('deletePathsContainer');
        const addDeletePathBtn = document.getElementById('addDeletePath');
        const deleteAllCheckbox = document.getElementById('pDeleteAll');
        const decompressCheckbox = document.getElementById('pDecompressZip');
        const decompressValue = document.getElementById('pDecompressTypeValue');
        const downloadUrlInput = document.getElementById('pDownloadUrl');
        const installPathInput = document.getElementById('pInstallPath');
        const formEl = document.querySelector('form');
        const serverSearch = document.getElementById('serverSearch');

        function addRow(value = '') {
            const wrap = document.createElement('div');
            wrap.className = 'delete-path-row';
            wrap.style.marginBottom = '10px';
            wrap.innerHTML = `
                <div class="input-group">
                    <span class="input-group-addon">/home/container/</span>
                    <input type="text" class="form-control delete-path-input" name="delete_paths[]" value="${value}" placeholder="plugins/my-plugin">
                    <span class="input-group-btn">
                        <button type="button" class="btn btn-danger remove-delete-path"><i class="fa fa-trash"></i></button>
                    </span>
                </div>
            `;
            deleteRows.appendChild(wrap);
        }

        addDeletePathBtn.addEventListener('click', () => addRow());
        deleteRows.addEventListener('click', (e) => {
            if (e.target.closest('.remove-delete-path')) {
                e.preventDefault();
                const row = e.target.closest('.delete-path-row');
                if (row) row.remove();
            }
        });

        function toggleDeleteContainer() {
            if (!deleteContainer) return;
            deleteContainer.style.display = deleteAllCheckbox && deleteAllCheckbox.checked ? 'none' : 'block';
        }
        deleteAllCheckbox?.addEventListener('change', toggleDeleteContainer);
        toggleDeleteContainer();

        function updateDecompress() {
            decompressValue.value = decompressCheckbox.checked ? 'zip' : 'none';
        }
        decompressCheckbox.addEventListener('change', updateDecompress);
        updateDecompress();

        function autoDetectZip() {
            const url = downloadUrlInput.value.toLowerCase();
            if (/\.zip($|\?)/i.test(url)) {
                decompressCheckbox.checked = true;
            }
            updateDecompress();
        }
        downloadUrlInput.addEventListener('blur', autoDetectZip);
        autoDetectZip();

        formEl.addEventListener('submit', () => {
            const val = installPathInput.value.trim();
            installPathInput.value = val === '' ? '' : val.replace(/^\/*/, '');
            updateDecompress();

            if (deleteAllCheckbox && deleteAllCheckbox.checked) {
                // Remove delete path inputs so nothing gets submitted when deleting all.
                deleteRows.innerHTML = '';
            } else {
                document.querySelectorAll('.delete-path-input').forEach((input) => {
                    let pathVal = input.value.trim();
                    pathVal = pathVal.replace(/^\/*/, '');
                    input.value = pathVal === '' ? '' : pathVal;
                });
            }
        });

        @if (empty($existingPaths))
            addRow();
        @endif

        if (serverSearch) {
            serverSearch.addEventListener('input', () => {
                const term = serverSearch.value.toLowerCase();
                document.querySelectorAll('#serverList .server-item').forEach((item) => {
                    const text = item.textContent?.toLowerCase() || '';
                    item.style.display = text.includes(term) ? 'block' : 'none';
                });
            });
        }
    </script>
@endsection
