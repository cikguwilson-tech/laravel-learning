@include('partials.navbar')

@extends('layouts.app')

@section('title','home page')

@section('content')
    <h1>welcome to the home page</h1>
    <x-alert>
        Something is coming!
    </x-alert>
@endsection
