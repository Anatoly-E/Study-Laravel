@extends('layouts.app')

@section('title', 'Профиль')

@section('content')
<h1>Привет, {{ $user->name }}</h1>
<p>Email: {{ $user->email }}</p>
@endsection
