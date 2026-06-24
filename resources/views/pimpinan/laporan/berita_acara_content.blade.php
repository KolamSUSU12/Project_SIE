@php
if (!function_exists('terbilang')) {
    function terbilang($number) {
        $number = (float) $number;
        $words = ["", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas"];
        
        if ($number < 12) {
            return " " . $words[(int)$number];
        } elseif ($number < 20) {
            return terbilang($number - 10) . " Belas";
        } elseif ($number < 100) {
            return terbilang(floor($number / 10)) . " Puluh" . terbilang((int)$number % 10);
        } elseif ($number < 200) {
            return " Seratus" . terbilang($number - 100);
        } elseif ($number < 1000) {
            return terbilang(floor($number / 100)) . " Ratus" . terbilang((int)$number % 100);
        } elseif ($number < 2000) {
            return " Seribu" . terbilang($number - 1000);
        } elseif ($number < 1000000) {
            return terbilang(floor($number / 1000)) . " Ribu" . terbilang((int)$number % 1000);
        } elseif ($number < 1000000000) {
            return terbilang(floor($number / 1000000)) . " Juta" . terbilang(fmod($number, 1000000));
        } elseif ($number < 1000000000000) {
            return terbilang(floor($number / 1000000000)) . " Miliar" . terbilang(fmod($number, 1000000000));
        } else {
            return "Angka terlalu besar";
        }
    }
}

$sumStart = 0;
$sumBongkar = 0;
$sumBruto = 0;
$sumTarra = 0;
$sumNetto = 0;
$sumKlsir = 0;
$sumOngkos = 0;
$totalMuat = 0;
$totalBongkar = 0;
$totalSusut = 0;
$totalOngkos = 0;
$totalGaji = 0;
@endphp


<style>
  @page {
    size: A4 portrait;
    margin: 8mm 10mm 8mm 10mm;
  }

  html,
  body {
    margin: 0;
    padding: 0;
    background-color: #ffffff;
  }

  .pdf-report {
    font-family: Arial, Helvetica, sans-serif;
    color: #000000;
    font-size: 9px;
    line-height: 1.3;
    padding: 0;
    box-sizing: border-box;
  }

  .berita-acara-header-table {
    width: 100%;
    border-collapse: collapse;
    border: none;
    margin-bottom: 12px;
    border-bottom: 3px double #000000;
    padding-bottom: 6px;
  }

  .berita-acara-logo-cell {
    width: 65px;
    border: none;
    padding: 0;
    vertical-align: middle;
  }

  .berita-acara-logo {
    width: 60px;
    height: 60px;
    display: block;
  }

  .berita-acara-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 12px;
    font-size: 7.5px;
    table-layout: fixed;
  }

  .berita-acara-table th,
  .berita-acara-table td {
    border: 1px solid #000000;
    padding: 3px 2px;
    vertical-align: middle;
    word-wrap: break-word;
    text-align: center;
  }

  .berita-acara-table th {
    background-color: #FFFF00 !important;
    font-weight: 700;
    color: #000000;
  }

  .berita-acara-table td.text-left {
    text-align: left;
  }

  .berita-acara-table td.text-right {
    text-align: right;
  }

  .berita-acara-table tr.subtotal-row td {
    font-weight: 700;
    background-color: #FFFF00 !important;
    color: #000000;
  }

  .terbilang-box {
    border: 1px solid #000000;
    padding: 6px 8px;
    font-size: 9px;
    line-height: 1.2;
    width: 250px;
    box-sizing: border-box;
    margin-bottom: 12px;
    text-align: left;
  }

  .signature-table {
    width: 100%;
    border-collapse: collapse;
    border: none;
    margin-top: 10px;
    font-size: 9px;
  }

  .signature-cell-left {
    width: 50%;
    border: none;
    padding: 0;
    vertical-align: bottom;
    text-align: left;
  }

  .signature-cell-right {
    width: 50%;
    border: none;
    padding: 0 0 0 15px;
    vertical-align: bottom;
    text-align: center;
  }

  .signature-name {
    font-weight: bold;
    text-decoration: underline;
    margin: 0;
    font-size: 9px;
  }

  .signature-line {
    width: 110px;
    margin: 4px auto 0;
    border-bottom: 1px solid #000;
  }

  .signature-title {
    margin: 3px 0 0 0;
    font-size: 9px;
  }

  .signature-stamp-container {
    width: 130px;
    margin: 0 auto;
    text-align: center;
  }

  tr,
  td,
  th {
    page-break-inside: avoid;
  }
</style>

<div class="pdf-report">
  <table class="berita-acara-header-table">
    <tr>
      <td class="berita-acara-logo-cell"></td>
      <td style="border: none; padding: 0; text-align: center; vertical-align: middle; padding-top: 10px;">
        <h2 style="font-size: 16px; font-weight: bold; margin: 0 0 4px 0; text-transform: uppercase; color: #000000; font-family: Arial, sans-serif;">{{ $nama_perusahaan ?? 'PT. IRSANI MANDIRI SEJAHTERA' }}</h2>
        <h3 style="font-size: 13px; font-weight: 700; margin: 0 0 5px 0; text-transform: uppercase; color: #000000; text-decoration: none; font-family: Arial, sans-serif;">BERITA ACARA</h3>
        <p style="font-size: 9px; font-weight: bold; margin: 0 0 2px 0; line-height: 1.2; text-transform: uppercase; color: #000000; font-family: Arial, sans-serif;">BIAYA PENGANGKATAN {{ $jenis_muatan ?? 'CPKO (CRUDE PALM KERNEL OIL)' }} {{ $pemeriksa_perusahaan ?? 'PT. UNILEVER OLEOCHEMICAL INDONESIA' }}</p>
        <p style="font-size: 9px; font-weight: bold; margin: 0; line-height: 1.2; text-transform: uppercase; color: #000000; font-family: Arial, sans-serif;">PERIODE : {{ App\Models\GajiSupir::namaBulan($bulan ?? now()->format('m')) }} {{ $tahun ?? now()->format('Y') }}</p>
      </td>
      <td style="width: 65px; border: none; padding: 0;"></td>
    </tr>
  </table>

  <table class="berita-acara-table">
    <thead>
      <tr>
        <th style="width: 15%;">Kode Transaksi</th>
        <th style="width: 12%;">Tanggal Mulai</th>
        <th style="width: 12%;">Tanggal Selesai</th>
        <th style="width: 18%;">Tujuan</th>
        <th style="width: 10%;">Tonase Muat</th>
        <th style="width: 6%;">Susut</th>
        <th style="width: 11%;">Ongkos Angkut</th>
        <th style="width: 10%;">Supir</th>
        <th style="width: 12%;">Gaji Supir</th>
      </tr>
    </thead>
    <tbody>
      @forelse($reportRows as $index => $row)
        @php
            $muatan = $row->muatan;
            $gaji = $gajiSupirByDriver[$row->trip?->id_supir ?? null] ?? $row->trip?->biaya_trip ?? 0;
            $startDate = $row->trip?->tanggal_mulai?->format('d/m/Y')
                ?? \Carbon\Carbon::createFromDate($tahun, $bulan, 1)->format('d/m/Y');
            $tujuan = $muatan?->rute ?? $row->trip?->tarif?->rute ?? '-';
            $tujuan = str_replace('?', '->', trim($tujuan));
            if ($tujuan === '' || $tujuan === '->') {
                $tujuan = '->';
            }
            $supirName = $row->trip?->supir?->nama_supir ?? '-';

            $totalMuat += $muatan?->tonase_muat ?? 0;
            $totalSusut += $muatan?->susut ?? 0;
            $totalOngkos += $muatan?->ongkos_angkut ?? 0;
            $totalGaji += $gaji;
        @endphp
        <tr>
          <td>{{ $row->kode_transaksi }}</td>
          <td>{{ $startDate }}</td>
          <td>{{ $row->trip?->tanggal_selesai?->format('d/m/Y') ?? '-' }}</td>
          <td class="text-left">{{ $tujuan }}</td>
          <td class="text-right">{{ $muatan?->tonase_muat ? number_format($muatan->tonase_muat, 0, ',', '.') : '-' }}</td>
          <td class="text-right">{{ $muatan?->susut ? number_format($muatan->susut, 0, ',', '.') : '-' }}</td>
          <td class="text-right">{{ $muatan?->ongkos_angkut ? 'Rp '.number_format($muatan->ongkos_angkut, 0, ',', '.') : '-' }}</td>
          <td class="text-left">{{ $supirName }}</td>
          <td class="text-right">{{ $gaji ? 'Rp '.number_format($gaji, 0, ',', '.') : '-' }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="9" style="text-align: center;">Belum ada data laporan otomatis pada periode ini</td>
        </tr>
      @endforelse

      @if($reportRows->isNotEmpty())
        <tr class="subtotal-row">
          <td colspan="4">TOTAL</td>
          <td class="text-right">{{ number_format($totalMuat, 0, ',', '.') }}</td>
          <td class="text-right">{{ number_format($totalSusut, 0, ',', '.') }}</td>
          <td class="text-right">Rp {{ number_format($totalOngkos, 0, ',', '.') }}</td>
          <td></td>
          <td class="text-right">Rp {{ number_format($totalGaji, 0, ',', '.') }}</td>
        </tr>
      @endif
    </tbody>
  </table>

  @if($reportRows->isNotEmpty())
    @php
      $supirTotals = [];
      foreach ($reportRows as $row) {
          $supirName = $row->trip?->supir?->nama_supir ?? '-';
          $supirTotals[$supirName] = ($supirTotals[$supirName] ?? 0) + ($gajiSupirByDriver[$row->trip?->id_supir ?? null] ?? $row->trip?->biaya_trip ?? 0);
      }
    @endphp

    <div style="width: 250px; border: 1px solid #000000; padding: 6px 8px; font-size: 9px; line-height: 1.2; text-align: left; margin-left: auto; margin-bottom: 12px; clear: both; box-sizing: border-box;">
      <div style="margin-bottom: 4px;"><strong>Total Gaji + Ongkos: Rp {{ number_format($totalOngkos + $totalGaji, 0, ',', '.') }}</strong></div>
      <strong>Terbilang:</strong><br>
      <span style="font-style: italic;">{{ terbilang($totalOngkos + $totalGaji) }} Rupiah</span>
    </div>

    <table class="signature-table" style="width: 100%; border-collapse: collapse; border: none; clear: both; margin-top: 10px;">
      <tr>
        <!-- Left Column (Diperiksa Oleh) -->
        <td class="signature-cell-left">
          <p style="margin: 0 0 8px 0; font-weight: 600; text-align: center;">Diperiksa Oleh: <span style="font-weight: 800;">{{ $pemeriksa_perusahaan }}</span></p>
          <table style="width: 100%; border-collapse: collapse; border: none;">
            <tr>
              <td style="width: 50%; border: none; padding: 0; text-align: center; vertical-align: bottom;">
                <div style="height: 35px;"></div>
                <p class="signature-name">{{ $pemeriksa_1 }}</p>
              </td>
              <td style="width: 50%; border: none; padding: 0; text-align: center; vertical-align: bottom;">
                <div style="height: 35px;"></div>
                <p class="signature-name">{{ $pemeriksa_2 }}</p>
              </td>
            </tr>
          </table>
        </td>

        <!-- Right Column (Dibuat Oleh) -->
        <td class="signature-cell-right">
          @php
              $tanggalCetak = now();
          @endphp
          <p style="margin: 0 0 2px 0;">Medan, {{ $tanggalCetak->format('d') }} {{ App\Models\GajiSupir::namaBulan($tanggalCetak->format('m')) }} {{ $tanggalCetak->format('Y') }}</p>
          <p style="margin: 0 0 2px 0;">Dibuat Oleh:</p>
          <p style="font-weight: bold; margin: 0 0 8px 0;">{{ $nama_perusahaan }}</p>
          <div style="height: 35px;"></div>
          <p class="signature-name">{{ $nama_pimpinan }}</p>
          <p class="signature-title">{{ $jabatan_pimpinan }}</p>
        </td>
      </tr>
    </table>
  @endif
</div>


{{-- Footer removed: using CSS header only --}}
