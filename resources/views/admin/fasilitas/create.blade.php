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
          
            <div class="container-xxl flex-grow-1 ">
              <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Fasilitas/</span> Create</h4>

              <div class="row">
                <div class="col-xl">
                  <div class="card mb-4">
                    <div class="card-body">
                      <form method="POST" action="{{route('fasilitas.post')}}" enctype="multipart/form-data">
                        @csrf

                      <div class="mb-3">
                        <label for="exampleFormControlSelect2" class="form-label">Ruangan</label>
                       <select class="select2 form-select" multiple='multiple' name="ruangan[]">
                                    @foreach ($ruangan as $data)
                                        <option value="{{$data->id}}">{{$data->nomor_ruangan}}</option>
                                    @endforeach
                       </select>


                
                      </div>
                        <div class="mb-3">
                          <label class="form-label" for="basic-default-fullname">Nama Fasilitas</label>
                          <input type="text" value="{{old('nama_fasilitas')}}" name="nama_fasilitas" class="form-control" id="basic-default-fullname" placeholder="P001" />
                                                    @error('nama_fasilitas')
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
              
                   <a class="btn btn-warning text-white" type="button" href="{{route('fasilitas')}}">Go Back</a>
              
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
    // In your Javascript (external .js resource or <script> tag)
$(document).ready(function() {
    $('.select2').select2();
});
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.2.0/js/select2.min.js" integrity="sha512-XeykX9/4oy46L29oOzPLCM41D4jOWa8/tt1Ox7RCwDIETzYA+GKq9XGSVzJ07bPbgLkSbsHsIzOtjcnGyiiplw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    
@endpush

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.2.0/css/select2.min.css" integrity="sha512-gtZR7imRmK6/QNz5Zbib7/EhUhKmv5MZz3LSxUSIPOdr9T80wNhKzWQeWhWcpAmkar5ekPezmdDBMk2fSTNhSQ==" crossorigin="anonymous" referrerpolicy="no-referrer">
@endpush