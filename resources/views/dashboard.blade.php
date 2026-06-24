@extends('layouts.app')

@section('menuDashboard', 'active')
@section('menuKeuangan', 'active')

@php
    $title = 'Dashboard';
@endphp

@section('content')
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1><i class="fas fa-home mr-2"></i> {{ $title }}</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item active"><i class="fas fa-home mr-1"></i> Dashboard</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card card-primary">
            <div class="card-header">
              <h3 class="card-title">Selamat datang, {{ auth()->user()?->nama ?? 'Pengguna' }}</h3>
            </div>
            <div class="card-body">
              <p class="mb-2">Anda masuk sebagai <strong>{{ ucfirst(auth()->user()?->role ?? 'guest') }}</strong>.</p>
              <p class="mb-0">Lihat ringkasan operasional dan manajemen sistem terbaru di bawah.</p>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-lg-3 col-6">
          <div class="small-box bg-info">
            <div class="inner">
              <h3>{{ number_format($totalUsers) }}</h3>
              <p>Total User</p>
            </div>
            <div class="icon"><i class="fas fa-users"></i></div>
          </div>
        </div>
        <div class="col-lg-3 col-6">
          <div class="small-box bg-success">
            <div class="inner">
              <h3>{{ number_format($totalTrip) }}</h3>
              <p>Total Trip</p>
            </div>
            <div class="icon"><i class="fas fa-car-side"></i></div>
          </div>
        </div>
        <div class="col-lg-3 col-6">
          <div class="small-box bg-warning">
            <div class="inner">
              <h3>{{ number_format($totalInvoice) }}</h3>
              <p>Total Invoice</p>
            </div>
            <div class="icon"><i class="fas fa-file-invoice-dollar"></i></div>
          </div>
        </div>
        <div class="col-lg-3 col-6">
          <div class="small-box bg-danger">
            <div class="inner">
              <h3>{{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
              <p>Total Pendapatan</p>
            </div>
            <div class="icon"><i class="fas fa-dollar-sign"></i></div>
          </div>
        </div>
      </div>

      @if(in_array(auth()->user()?->role, ['superadmin', 'owner']))
      <div class="row mt-3">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Quick Action</h3>
            </div>
            <div class="card-body">
              <a href="{{ route('superadmin.muatan.index') }}" class="btn btn-lg btn-primary mr-2 mb-2">
                <i class="fas fa-boxes mr-2"></i> Kelola Muatan
              </a>
              <a href="{{ route('superadmin.trip.index') }}" class="btn btn-lg btn-info mr-2 mb-2">
                <i class="fas fa-truck mr-2"></i> Kelola Trip
              </a>
              <a href="{{ route('superadmin.supir.index') }}" class="btn btn-lg btn-success mr-2 mb-2">
                <i class="fas fa-id-card mr-2"></i> Data Supir
              </a>
              <a href="{{ route('superadmin.user.index') }}" class="btn btn-lg btn-secondary mb-2">
                <i class="fas fa-user mr-2"></i> Data User
              </a>
            </div>
          </div>
        </div>
      </div>
      @endif

      <div class="row">
        <div class="col-lg-3 col-6">
          <div class="info-box bg-light">
            <span class="info-box-icon bg-primary"><i class="fas fa-wallet"></i></span>
            <div class="info-box-content">
              <span class="info-box-text">Biaya Operasional</span>
              <span class="info-box-number">{{ number_format($totalBiayaOperasional, 0, ',', '.') }}</span>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-6">
          <div class="info-box bg-light">
            <span class="info-box-icon bg-success"><i class="fas fa-user-tie"></i></span>
            <div class="info-box-content">
              <span class="info-box-text">Gaji Supir</span>
              <span class="info-box-number">{{ number_format($totalGajiSupir, 0, ',', '.') }}</span>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-6">
          <div class="info-box bg-light">
            <span class="info-box-icon bg-warning"><i class="fas fa-balance-scale"></i></span>
            <div class="info-box-content">
              <span class="info-box-text">Total Biaya</span>
              <span class="info-box-number">{{ number_format($totalBiaya, 0, ',', '.') }}</span>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-6">
          <div class="info-box bg-light">
            <span class="info-box-icon bg-danger"><i class="fas fa-chart-line"></i></span>
            <div class="info-box-content">
              <span class="info-box-text">Laba/Rugi</span>
              <span class="info-box-number">{{ number_format($labaRugi, 0, ',', '.') }}</span>
            </div>
          </div>
        </div>
      </div>

      <div class="row mt-4">
        <div class="col-lg-4 col-md-12">
          <div class="card card-outline card-info">
            <div class="card-header">
              <h3 class="card-title">5 Invoice Terbaru</h3>
            </div>
            <div class="card-body p-0">
              <ul class="nav nav-pills flex-column">
                @forelse($latestInvoices as $invoice)
                  <li class="nav-item px-3 py-2 border-bottom">
                    <strong>{{ $invoice->kode_transaksi }}</strong><br>
                    <small>{{ $invoice->tanggal_invoice?->format('d M Y') ?? '-' }} · Rp {{ number_format($invoice->total_tagihan, 0, ',', '.') }}</small>
                  </li>
                @empty
                  <li class="nav-item px-3 py-2">Belum ada invoice terbaru.</li>
                @endforelse
              </ul>
            </div>
          </div>
        </div>
        <div class="col-lg-4 col-md-12">
          <div class="card card-outline card-success">
            <div class="card-header">
              <h3 class="card-title">5 Pembayaran Terbaru</h3>
            </div>
            <div class="card-body p-0">
              <ul class="nav nav-pills flex-column">
                @forelse($latestPayments as $payment)
                  <li class="nav-item px-3 py-2 border-bottom">
                    <strong>Rp {{ number_format($payment->jumlah_bayar, 0, ',', '.') }}</strong><br>
                    <small>{{ $payment->tanggal_bayar?->format('d M Y') ?? '-' }} · {{ $payment->metode_bayar ?? 'Metode tidak diketahui' }}</small>
                  </li>
                @empty
                  <li class="nav-item px-3 py-2">Belum ada pembayaran terbaru.</li>
                @endforelse
              </ul>
            </div>
          </div>
        </div>
        <div class="col-lg-4 col-md-12">
          <div class="card card-outline card-warning">
            <div class="card-header">
              <h3 class="card-title">5 Trip Terbaru</h3>
            </div>
            <div class="card-body p-0">
              <ul class="nav nav-pills flex-column">
                @forelse($latestTrips as $trip)
                  <li class="nav-item px-3 py-2 border-bottom">
                    <strong>{{ $trip->tanggal_trip?->format('d M Y') ?? '-' }}</strong><br>
                    <small>{{ $trip->supir?->nama_supir ?? 'Supir belum ditentukan' }} · {{ ucfirst($trip->status_trip ?? 'status tidak diketahui') }}</small>
                  </li>
                @empty
                  <li class="nav-item px-3 py-2">Belum ada trip terbaru.</li>
                @endforelse
              </ul>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-12">
          <div class="card card-outline card-secondary">
            <div class="card-header">
              <h3 class="card-title">Distribusi User</h3>
            </div>
            <div class="card-body">
              <div class="d-flex flex-wrap gap-2">
                @foreach(['superadmin', 'admin', 'owner', 'pimpinan'] as $roleName)
                  <div class="badge badge-pill badge-{{ $roleName === 'superadmin' ? 'danger' : ($roleName === 'admin' ? 'success' : ($roleName === 'owner' ? 'primary' : 'warning')) }} p-3">
                    {{ ucfirst($roleName) }}: {{ number_format($usersByRole[$roleName] ?? 0) }}
                  </div>
                @endforeach
              </div>
            </div>
          </div>
        </div>
      </div>
      
    </div>
  </section>
</div>
@endsection
