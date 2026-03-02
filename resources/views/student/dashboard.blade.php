@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col">
            <h2>Welcome, {{ Auth::user()->name }}!</h2>
            <p>You are logged in as a student.</p>
            <form action="{{ route('student.logout') }}" method="POST">
                @csrf
                <button class="btn btn-danger">Logout</button>
            </form>
        </div>
    </div>
</div>
@endsection
