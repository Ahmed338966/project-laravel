
@extends('layouts.app')

@section('content')
@auth
    @if(auth()->user()->isAdmin())
        @include('admin.dashboard')
    @elseif(auth()->user()->isEmployer())
        @include('employer.dashboard')
    @else
        @include('applications.index')
    @endif
@endauth
@endsection