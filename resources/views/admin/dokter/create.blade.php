<x-layouts.app>
<div class="container-fluid px-4 mt-4">
  <div class="col-lg-8 offset-lg-2">
    <h1 class="mb-4">Tambah Dokter</h1>
    <div class="card"><div class="card-body">
      @if ($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
      @endif

      <form action="{{ route('dokter.store') }}" method="POST">@csrf
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Nama Dokter *</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Email *</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">No KTP *</label>
            <input type="text" name="no_ktp" class="form-control" value="{{ old('no_ktp') }}" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">No HP *</label>
            <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp') }}" required>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label">Alamat *</label>
          <textarea name="alamat" class="form-control" required>{{ old('alamat') }}</textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Poli *</label>
          <select name="id_poli" class="form-control" required>
            <option value="">Pilih Poli</option>
            @foreach($polis as $poli)
              <option value="{{ $poli->id }}" {{ old('id_poli')==$poli->id?'selected':'' }}>
                {{ $poli->nama_poli }}
              </option>
            @endforeach
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Password *</label>
          <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan</button>
        <a href="{{ route('dokter.index') }}" class="btn btn-secondary">Batal</a>
      </form>
    </div></div>
  </div>
</div>
</x-layouts.app>
