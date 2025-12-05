@extends('layouts.admin')

@section('title')
    Gameplugin Servers
@endsection

@section('content-header')
    <h1>Servers with {{ $plugin->name }}</h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">Admin</a></li>
        <li><a href="{{ route('admin.gameplugins') }}">Gameplugin Manager</a></li>
        <li class="active">Servers</li>
    </ol>
@endsection

@section('content')
    <div class="row">
        <div class="col-xs-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Servers with this plugin ({{ $servers->count() }})</h3>
                    <div class="box-tools">
                        <a class="btn btn-sm btn-default" href="{{ route('admin.gameplugins.view', $plugin->id) }}">Back</a>
                    </div>
                </div>

                <div class="box-body table-responsive no-padding">
                    <table class="table table-hover">
                        <tbody>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Node</th>
                                <th>UUID</th>
                            </tr>
                            @forelse ($servers as $server)
                                <tr>
                                    <td><a href="{{ route('admin.servers.view', $server->id) }}">{{ $server->id }}</a></td>
                                    <td><a href="{{ route('admin.servers.view', $server->id) }}">{{ $server->name }}</a></td>
                                    <td>
                                        @if ($server->node)
                                            <a href="{{ route('admin.nodes.view', $server->node_id) }}">{{ $server->node->name }}</a>
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td><code>{{ $server->uuid }}</code></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">No servers have this plugin installed.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
