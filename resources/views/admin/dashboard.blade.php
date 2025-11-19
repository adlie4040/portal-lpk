@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<div class="pb-4">
    <h1 class="text-2xl font-bold mb-2">Dashboard</h1>
    <p class="text-gray-600">Selamat datang di Portal LPK/SO — JEA Service Indonesia</p>
</div>

@include('admin.partials.stats', ['stats' => $stats])
@include('admin.partials.charts', [
    'chartMonths' => $chartMonths,
    'chartSeries' => $chartSeries,
    'donutData' => $donutData
])
@include('admin.partials.recent', ['recent' => $recent])

@endsection
