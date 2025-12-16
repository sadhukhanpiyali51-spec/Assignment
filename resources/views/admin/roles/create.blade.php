@extends('layouts.app')


@section('content')
<div class="container">
<h1>Create Role</h1>


<form action="{{ route('admin.roles.store') }}" method="POST">
@csrf
<div class="form-group">
<label>Name</label>
<input type="text" name="name" class="form-control" required>
</div>


<div class="form-group mt-3">
<label>Permissions</label>
<div class="row">
@foreach($permissions as $permission)
<div class="col-md-3">
<label>
<input type="checkbox" name="permissions[]" value="{{ $permission->name }}">
{{ $permission->name }}
</label>
</div>
@endforeach
</div>
</div>


<button class="btn btn-success mt-3">Create</button>
</form>
</div>
@endsection