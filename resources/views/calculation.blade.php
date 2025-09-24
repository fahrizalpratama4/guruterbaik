@extends('layouts.base')

@section('content')
<div class="title-box d-flex gap-2 align-items-baseline">
  <i class="ri-calculator-line fs-2"></i>
  <p class="fs-3 m-0">Data Perhitungan</p>
</div>

<div class="breadcrumbs-box rounded rounded-2 bg-white p-2 mt-2">
  <nav style="--bs-breadcrumb-divider: '>'" aria-label="breadcrumb">
    <ol class="breadcrumb m-0">
      <li class="breadcrumb-item d-flex gap-2 align-items-center"><i class="ri-apps-line"></i>Metode Promethee</li>
      <li class="breadcrumb-item active" aria-current="page">Data Perhitungan</li>
    </ol>
  </nav>
</div>

<div class="content-box px-3 pt-3 pb-5 mt-3 rounded rounded-2 bg-white d-flex flex-column gap-4">

  {{-- Matriks Keputusan --}}
  <div class="card">
    <div class="card-header d-flex gap-1">
      <i class="ri-table-2"></i>Matriks Keputusan
    </div>
    <div class="card-body p-1">
      <table id="decisionMatrix" class="table table-striped table-hover" style="width: 100%">
        <thead>
          <tr>
            <th style="display:none;">Index</th>
            <th>Kode Alternatif</th>
            @foreach ($criteria as $criterion)
              <th>{{ $criterion->name }}</th>
            @endforeach
          </tr>
        </thead>
        <tbody>
          @foreach ($decisionMatrix as $i => $values)
          <tr>
            <td style="display:none;">{{ $i + 1 }}</td>
            <td>A{{ $i + 1 }}</td>
            @foreach ($values as $value)
              <td>{{ $value }}</td>
            @endforeach
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  {{-- 🔍 Perbandingan Antar Alternatif per Kriteria --}}
  <div class="card">
    <div class="card-header d-flex gap-1">
      <i class="ri-git-compare-line"></i>Perbandingan Antar Alternatif per Kriteria
    </div>
    <div class="card-body p-1">
      @foreach ($pairwiseDiff as $index => $item)
      <div class="mb-4">
        <h6 class="fw-bold mb-2">Kriteria: {{ $item['criteria_name'] }}</h6>
        <table class="table table-bordered table-striped pairwiseDiff" style="width:100%">
          <thead>
            <tr>
              <th style="display:none;">Index</th>
              <th>Alternatif</th>
              @foreach ($alternatives as $j => $alt)
                <th>A{{ $j + 1 }}</th>
              @endforeach
            </tr>
          </thead>
          <tbody>
            @foreach ($item['matrix'] as $i => $row)
            <tr>
              <td style="display:none;">{{ $i + 1 }}</td>
              <td>A{{ $i + 1 }}</td>
              @foreach ($row as $value)
                <td>{{ $value }}</td>
              @endforeach
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      @endforeach
    </div>
  </div>

  {{-- 🔢 Preferensi 0/1 per Kriteria --}}
  <div class="card">
    <div class="card-header d-flex gap-1">
      <i class="ri-checkbox-circle-line"></i>Preferensi 0/1 per Kriteria
    </div>
    <div class="card-body p-1">
      @foreach ($pairwisePreference as $index => $item)
      <div class="mb-4">
        <h6 class="fw-bold mb-2">Kriteria: {{ $item['criteria_name'] }}</h6>
        <table class="table table-bordered table-striped pairwisePreference" style="width:100%">
          <thead>
            <tr>
              <th style="display:none;">Index</th>
              <th>Alternatif</th>
              @foreach ($alternatives as $j => $alt)
                <th>A{{ $j + 1 }}</th>
              @endforeach
            </tr>
          </thead>
          <tbody>
            @foreach ($item['matrix'] as $i => $row)
            <tr>
              <td style="display:none;">{{ $i + 1 }}</td>
              <td>A{{ $i + 1 }}</td>
              @foreach ($row as $value)
                <td>{{ $value }}</td>
              @endforeach
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      @endforeach
    </div>
  </div>

  {{-- Matriks Preferensi --}}
  <div class="card">
    <div class="card-header d-flex gap-1">
      <i class="ri-table-2"></i>Matriks Preferensi (Pij)
    </div>
    <div class="card-body p-1">
      <table id="preferenceMatrix" class="table table-striped table-hover" style="width: 100%">
        <thead>
          <tr>
            <th style="display:none;">Index</th>
            <th></th>
            @foreach ($alternatives as $i => $alt)
              <th>A{{ $i + 1 }}</th>
            @endforeach
          </tr>
        </thead>
        <tbody>
          @foreach ($preferenceMatrix as $i => $row)
          <tr>
            <td style="display:none;">{{ $i + 1 }}</td>
            <td>A{{ $i + 1 }}</td>
            @foreach ($row as $value)
              <td>{{ $value }}</td>
            @endforeach
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  {{-- Leaving Flow --}}
  <div class="card">
    <div class="card-header d-flex gap-1">
      <i class="ri-arrow-up-line"></i>Leaving Flow (ϕ⁺)
    </div>
    <div class="card-body p-1">
      <table id="leavingFlow" class="table table-striped table-hover" style="width: 100%">
        <thead>
          <tr>
            <th style="display:none;">Index</th>
            <th>Kode Alternatif</th>
            <th>Nama Alternatif</th>
            <th>Leaving Flow (ϕ⁺)</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($flows['leaving'] as $i => $leave)
          <tr>
            <td style="display:none;">{{ $i + 1 }}</td>
            <td>A{{ $i + 1 }}</td>
            <td>{{ $alternatives[$i]->name }}</td>
            <td>{{ $leave }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  {{-- Entering Flow --}}
  <div class="card">
    <div class="card-header d-flex gap-1">
      <i class="ri-arrow-down-line"></i>Entering Flow (ϕ⁻)
    </div>
    <div class="card-body p-1">
      <table id="enteringFlow" class="table table-striped table-hover" style="width: 100%">
        <thead>
          <tr>
            <th style="display:none;">Index</th>
            <th>Kode Alternatif</th>
            <th>Nama Alternatif</th>
            <th>Entering Flow (ϕ⁻)</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($flows['entering'] as $i => $enter)
          <tr>
            <td style="display:none;">{{ $i + 1 }}</td>
            <td>A{{ $i + 1 }}</td>
            <td>{{ $alternatives[$i]->name }}</td>
            <td>{{ $enter }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  {{-- Net Flow --}}
  <div class="card">
    <div class="card-header d-flex gap-1">
      <i class="ri-exchange-funds-line"></i>Net Flow (ϕ)
    </div>
    <div class="card-body p-1">
      <table id="netFlow" class="table table-striped table-hover" style="width: 100%">
        <thead>
          <tr>
            <th style="display:none;">Index</th>
            <th>Kode Alternatif</th>
            <th>Nama Alternatif</th>
            <th>Net Flow (ϕ)</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($flows['net'] as $i => $net)
          <tr>
            <td style="display:none;">{{ $i + 1 }}</td>
            <td>A{{ $i + 1 }}</td>
            <td>{{ $alternatives[$i]->name }}</td>
            <td>{{ $net }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

</div>
@endsection

@push('js')
<script>
  $(document).ready(function () {
    // Semua tabel dengan kolom index tersembunyi di posisi 0
    $('#decisionMatrix').DataTable({
      order: [[0, 'asc']],
      columnDefs: [{ targets: 0, visible: false, searchable: false }],
    });

    $('#preferenceMatrix').DataTable({
      order: [[0, 'asc']],
      columnDefs: [{ targets: 0, visible: false, searchable: false }],
    });

    $('#leavingFlow').DataTable({
      order: [[0, 'asc']],
      columnDefs: [{ targets: 0, visible: false, searchable: false }],
    });

    $('#enteringFlow').DataTable({
      order: [[0, 'asc']],
      columnDefs: [{ targets: 0, visible: false, searchable: false }],
    });

    $('#netFlow').DataTable({
      order: [[0, 'asc']],
      columnDefs: [{ targets: 0, visible: false, searchable: false }],
    });

    // Untuk tabel-tabel pairwiseDiff dan pairwisePreference yang bisa ada banyak
    $('table.pairwiseDiff').DataTable({
      order: [[0, 'asc']],
      columnDefs: [{ targets: 0, visible: false, searchable: false }],
      lengthChange: false,
      searching: false,
      paging: false,
      info: false,
    });

    $('table.pairwisePreference').DataTable({
      order: [[0, 'asc']],
      columnDefs: [{ targets: 0, visible: false, searchable: false }],
      lengthChange: false,
      searching: false,
      paging: false,
      info: false,
    });
  });
</script>
@endpush
