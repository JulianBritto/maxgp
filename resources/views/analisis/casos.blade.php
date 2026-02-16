@extends('layouts.maxgp')

@section('title', 'Análisis casos · ' . config('app.name'))
@section('topbar', 'Análisis casos')

@section('content')
    <div class="page">
        <div class="page-head">
            <div class="h1">Análisis casos</div>
            <div class="muted">Vista inicial (solo UI)</div>
        </div>

        <div class="panel" style="padding:14px;">
            <div class="muted">Aquí irá el análisis de casos (por cliente, estado, criticidad, área, etc.).</div>
        </div>
    </div>
@endsection
