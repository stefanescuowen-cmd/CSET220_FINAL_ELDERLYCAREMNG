@extends('layouts.app')
@section('title', 'Roles | Everwell')
@section('content')
<div class="page-heading"><div><p class="eyebrow">Access management</p><h1>Roles</h1><p>Role access levels determine which areas an account can use.</p></div></div>
<section class="panel"><div class="panel-heading"><div><h2>Add a role</h2><p>Choose a unique name and access level from 10 to 100.</p></div></div>
    <form method="post" action="{{ route('roles.store') }}" class="form-grid">@csrf
        <label>Role name<input name="name" value="{{ old('name') }}" maxlength="40" required></label>
        <label>Access level<input type="number" name="access_level" value="{{ old('access_level', 50) }}" min="10" max="100" required></label>
        <button class="button" type="submit">Add role</button>
    </form>
</section>
<section class="panel"><div class="panel-heading"><div><h2>Current roles</h2></div></div>
    <div class="table-scroll"><table class="data-table"><thead><tr><th>Role</th><th>Access level</th><th>Accounts</th></tr></thead><tbody>
        @foreach($roles as $role)<tr><td>{{ $role->name }}</td><td>{{ $role->access_level }}</td><td>{{ $role->user_count }}</td></tr>@endforeach
    </tbody></table></div>
</section>
@endsection
