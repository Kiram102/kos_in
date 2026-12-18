@extends('layout.index')
@section('content')
{{-- 
tier
lantai
ukuran ruangan
status
harga
gambar
--}}

            <div class="container-xxl flex-grow-1 container-p-y">
              <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Ruangan/</span> Create</h4>
                             <div class="col-xl">
                  <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                      <h5 class="mb-0">(Kosongkan Jika Tidak Ada Penghuni)</h5>
                    </div>
                    <div class="card-body">
 <form method="POST" action="{{route('ruangan.store')}}" enctype="multipart/form-data">
                        @csrf
                      <div class="mb-3">
                        <label for="exampleFormControlSelect2" class="form-label">Penghuni</label>
                       <select class="select2 form-select"  name="penghuni">
                        <option selected value="{{null}}">Jangan Pilih Jika Belum Berpenghuni</option>
                                    @foreach ($user as $data)
                                        <option value="{{$data->id}}">{{$data->name}}</option>
                                    @endforeach
                       </select>

                                               @error('penghuni')
                            <p class="text-danger mt-2">{{$message}}</p>
                          @enderror
                
                      </div>
                                            <div class="mb-3 row">
                        
                        {{-- <div class="">
                          <label for="html5-date-input" class="form-label">Tanggal Masuk</label>
                          <input class="form-control" name="start" type="date" value="2021-06-18" id="html5-date-input" />
                        </div> --}}
                      </div>
                     
                    </div>
                  </div>
                </div>
              <div class="row">
                <div class="col-xl">
                  <div class="card mb-4">
                    <div class="card-body">
                    
                      <div class="mb-3">
                        <label for="exampleFormControlSelect1" class="form-label">Tier</label>
                        <select class="form-select" name="tier" id="exampleFormControlSelect1" aria-label="Default select example">
                          <option selected>Pilih Tier</option>
                          <option value="basic">Basic</option>
                          <option value="premium">Premium</option>
                          <option value="ultra">Ultra</option>
                        </select>
                        @error('tier')
                            <p class="text-danger mt-2">{{$message}}</p>
                          @enderror
                      </div>
                        <div class="mb-3">
                          <label class="form-label" for="basic-default-fullname">Nomor Ruangan</label>
                          <input type="text" value="{{old('nomor_ruangan')}}" name="nomor_ruangan" class="form-control" id="basic-default-fullname" placeholder="P001" />
                                                    @error('nomor_ruangan')
                            <p class="text-danger mt-2">{{$message}}</p>
                          @enderror
                        </div>
                        <div class="mb-3">
                          <label class="form-label" for="basic-default-fullname">lantai</label>
                          <input type="text" value="{{old('lantai')}}" name="lantai" class="form-control" id="basic-default-fullname" placeholder="lantai *" />
                                                    @error('lantai')
                            <p class="text-danger mt-2">{{$message}}</p>
                          @enderror
                        </div>
                        <div class="mb-3">
                          <label class="form-label" for="basic-default-fullname">Ukuran Ruangan</label>
                          <input type="text" value="{{old('ukuran_ruangan')}}" name="ukuran_ruangan" class="form-control" id="basic-default-fullname" placeholder="3m x 3m" />
                                                    @error('ukuran_ruangan')
                            <p class="text-danger mt-2">{{$message}}</p>
                          @enderror
                        </div>
                      <div class="mb-3">
                        <label for="exampleFormControlSelect1" class="form-label">Status</label>
                        <select class="form-select" name="status" id="exampleFormControlSelect1" aria-label="Default select example">
                          <option selected>Pilih Status</option>
                          <option value="tersedia">Tersedia</option>
                          <option value="ditempati">Ditempati</option>
                        </select>
                          @error('statues')
                            <p class="text-danger mt-2">{{$message}}</p>
                          @enderror
                      </div>
                        <div class="mb-3">
                          <label class="form-label" for="basic-default-fullname">Harga</label>
                          <input type="number" min="0" value="{{old('harga')}}" name="harga" class="form-control" id="basic-default-fullname" placeholder="10000" />
                                                    @error('harga')
                            <p class="text-danger mt-2">{{$message}}</p>
                          @enderror
                        </div>
                        <div class="mb-3">
                        <label for="formFile" class="form-label">Gambar</label>
                        <input class="form-control" accept="image/*" name="gambar" type="file" id="formFile" />
                        
                          @error('gambar')
                            <p class="text-danger mt-2">{{$message}}</p>
                          @enderror
                          <img id="blah"  class="mt-2" src="#" alt="" / width="15%">
                      </div>
                        <a class="btn btn-warning text-white" type="button" href="{{route('ruangan')}}">Go Back</a>
                        <button type="submit" class="btn btn-primary">Send</button>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>
@endsection

@push('scripts')
<script>
    const img = document.getElementById('formFile');
const brah = document.getElementById('brah');

img.onchange = evt => {
    const [file] = img.files
    if (file) {
        blah.src = URL.createObjectURL(file)
    }
}
</script>
<script>

$(document).ready(function() {
    $('.select2').select2();
});
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.2.0/js/select2.min.js" integrity="sha512-XeykX9/4oy46L29oOzPLCM41D4jOWa8/tt1Ox7RCwDIETzYA+GKq9XGSVzJ07bPbgLkSbsHsIzOtjcnGyiiplw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    
@endpush

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.2.0/css/select2.min.css" integrity="sha512-gtZR7imRmK6/QNz5Zbib7/EhUhKmv5MZz3LSxUSIPOdr9T80wNhKzWQeWhWcpAmkar5ekPezmdDBMk2fSTNhSQ==" crossorigin="anonymous" referrerpolicy="no-referrer">
@endpush