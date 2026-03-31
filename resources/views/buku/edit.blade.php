<!-- Content goes here -->
@include('layout.header')
    <h3> Edit Buku</h3>
    <form action="{{ route('buku.update', $buku->id) }}" method="POST">
        @csrf
        @method('PUT')
       <div class="form-group">
            <label for=""> Judul Buku:</label>
            <input type="text" name="judul" id="" value="{{ $buku->judul }}" placeholder="Masukkan Judul Buku">
        </div>
        <div class="form-group">
            <label for=""> Pengarang:</label>
            <input type="text" name="pengarang" id="" value="{{ $buku->pengarang }}" placeholder="Masukkan Nama Pengarang">
        </div>
        <div class="form-group">
            <label for=""> Tahun Terbit:</label>
            <input type="number" name="tahun_terbit" id="" value="{{ $buku->tahun_terbit }}" placeholder="Masukkan Tahun Terbit">
        </div>
        <div class="form-group">
            <label for=""> Penerbit:</label>
            <select name="penerbit_id" id="">
                @foreach ($penerbit as $p)
                <option value="{{ $p->id }}" {{ $buku->penerbit_id == $p->id ? 'selected' : '' }}>{{ $p->nama_penerbit }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for=""> Kategori:</label>
            <select name="kategori_id" id="">
                @foreach ($kategori as $k)
                <option value="{{ $k->id }}" {{ $buku->kategori_id == $k->id ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="tombol">Update</button>
    </form>
   
@include('layout.footer')