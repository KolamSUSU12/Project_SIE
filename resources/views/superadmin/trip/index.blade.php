@extends('layouts.app')

<?php $title = 'Gaji Supir'; ?>

@section('content')
@section('menuSuperadminTrip', 'active')

<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>
            <i class="fas fa-dollar-sign mr-2"></i> {{ $title }}</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">
              <i class="fas fa-home mr-1"></i> Dashboard</a></li>
            <li class="breadcrumb-item active"> <i class="fas fa-dollar-sign mr-1"></i> {{ $title }}</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <!-- Default box -->
    <div class="card">
      <div class="card-body">
        @livewire('superadmin.trip.index')
      </div>
    </div>
    <!-- /.card -->
  </section>
  <!-- /.content -->
</div>
@endsection