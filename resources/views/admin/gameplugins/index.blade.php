@extends('layouts.admin')

@section('title')
    Gameplugins
@endsection

@section('content-header')
    <h1>Manage Gameplugins<small>You can create, edit, delete mods.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">Admin</a></li>
        <li class="active">Gameplugins</li>
    </ol>
@endsection

@section('content')
    <div class="row">
        <div class="col-xs-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Gameplugin List</h3>

                    <div class="box-tools">
                        <a class="btn btn-sm btn-primary" href="{{ route('admin.gameplugins.new') }}">Create New</a>
                    </div>
                </div>

                <div class="box-body table-responsive no-padding">
                    <table class="table table-hover">
                        <tbody>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Version</th>
                                <th class="text-center">Eggs</th>
                                <th class="text-center">Servers</th>
                                <th class="text-center">Actions</th>
                            </tr>

                            @forelse ($plugins as $plugin)
                                <tr>
                                    <td>{{ $plugin->id }}</td>
                                    <td><a href="{{ route('admin.gameplugins.view', $plugin->id) }}">{{ $plugin->name }}</a></td>
                                    <td>{{ $plugin->category ?? '—' }}</td>
                                    <td>{{ $plugin->version ?? '—' }}</td>
                                    <td class="text-center">{{ $plugin->eggs_count }}</td>
                                    <td class="text-center">
                                        @if ($plugin->servers_count > 0)
                                            <a href="{{ route('admin.gameplugins.servers', $plugin->id) }}">{{ $plugin->servers_count }}</a>
                                        @else
                                            0
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <a class="btn btn-xs btn-primary" href="{{ route('admin.gameplugins.view', $plugin->id) }}"><i class="fa fa-pencil"></i></a>
                                        <form action="{{ route('admin.gameplugins.delete', $plugin->id) }}" method="POST" style="display:inline-block">
                                            {!! csrf_field() !!}
                                            {!! method_field('DELETE') !!}
                                            <button class="btn btn-xs btn-danger" onclick="return confirm('Delete this plugin?')" type="submit">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">No plugins have been created yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
