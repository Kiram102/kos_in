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
              <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Ruangan/</span> Edit</h4>
  <div class="col-xl">
                  <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                      <h5 class="mb-0">(Kosongkan Jika Tidak Ada Penghuni)</h5>
                    </div>
                    <div class="card-body">
 <form method="POST" action="{{route('ruangan.update', $ruangan->id)}}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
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
                        
                        <div class="">
                          <label for="html5-date-input" class="form-label">Tanggal Masuk</label>
                          <input class="form-control" name="start" type="date" value="{{$ruangan->start}}" id="html5-date-input" />
                        </div>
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
                          <input type="text" value="{{old('nomor_ruangan', $ruangan->nomor_ruangan ?? '')}}" name="nomor_ruangan" class="form-control" id="basic-default-fullname" placeholder="P001" />
                                                    @error('nomor_ruangan')
                            <p class="text-danger mt-2">{{$message}}</p>
                          @enderror
                        </div>
                        <div class="mb-3">
                          <label class="form-label" for="basic-default-fullname">lantai</label>
                          <input type="text" value="{{old('lantai',$ruangan->lantai ?? '')}}" name="lantai" class="form-control" id="basic-default-fullname" placeholder="lantai *" />
                                                    @error('lantai')
                            <p class="text-danger mt-2">{{$message}}</p>
                          @enderror
                        </div>
                        <div class="mb-3">
                          <label class="form-label" for="basic-default-fullname">Ukuran Ruangan</label>
                          <input type="text" value="{{old('ukuran_ruangan', $ruangan->ukuran_ruangan ?? '')}}" name="ukuran_ruangan" class="form-control" id="basic-default-fullname" placeholder="3m x 3m" />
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
                          <input type="number" min="0" value="{{old('harga', number_format($ruangan->harga ?? 0, 0, ',', '')  ?? '')}}" name="harga" class="form-control" id="basic-default-fullname" placeholder="10000" />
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
                          <div>
                          @if ($ruangan?->gambar)
                            <p class="mt-2">Gambar Lama : </p>
                            <img id=""  class="" src="{{asset('storage/' . $ruangan->gambar)}}" alt="" / width="15%">
                          @endif
                          </div>

                          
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
    
@endpush

@push('styles')
    
@endpush