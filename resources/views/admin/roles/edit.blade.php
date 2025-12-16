@extends('layouts.app')


@section('content')
<div class="container">
<h1>Edit Role: {{ $role->name }}</h1>


<form action="{{ route('admin.roles.update', $role) }}" method="POST">
@csrf
@method('PUT')


<div class="form-group">
<label>Name</label>
<input type="text" name="name" class="form-control" value="{{ old('name', $role->name) }}" required>
</div>


<div class="form-group mt-3">
<label>Permissions</label>
<div class="row">
@foreach($permissions as $permission)
<div class="col-md-3">
<label>
<input type="checkbox" name="permissions[]" value="{{ $permission->name }}" {{ $role->permissions->contains('id', $permission->id) ? 'checked' : '' }}>
{{ $permission->name }}
</label>
</div>
@endforeach
</div>
</div>


<button class="btn btn-success mt-3">Save</button>
</form>
</div>
@endsection