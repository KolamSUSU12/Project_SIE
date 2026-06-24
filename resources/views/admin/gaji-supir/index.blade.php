@extends('layouts.app')

@php
    $title = 'Gaji Supir';
@endphp

@section('content')
@section('menuAdminGajiSupir', 'active')

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>
            <i class="fas fa-money-bill-wave mr-2"></i> {{ $title }}</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">
              <i class="fas fa-home mr-1"></i> Dashboard</a></li>
            <li class="breadcrumb-item active"> <i class="fas fa-money-bill-wave mr-1"></i> {{ $title }}</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="card">
      <div class="card-body">
        @livewire('admin.gaji-supir.index')
      </div>
    </div>
  </section>
</div>
@endsection
