@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h3>Xoş gəldiniz, {{ auth()->user()->name }}!</h3>
    <p class="text-muted">Dashboard Mərhələ 7-də hazırlanacaq.</p>
@endsection