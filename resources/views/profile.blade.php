@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-body">
        <h5 class="card-title">My Profile</h5>
        <p class="mb-1"><strong>Nama:</strong> {{ Auth::user()->name }}</p>
        <p class="mb-0"><strong>Email:</strong> {{ Auth::user()->email }}</p>
    </div>
</div>
@endsection
