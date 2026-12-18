@extends('layout.index')
@section('content')

          
            <div class="container-xxl flex-grow-1 ">
              <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Fasilitas/</span> Create</h4>

              <div class="row">
                <div class="col-xl">
                  <div class="card mb-4">
                    <div class="card-body">
                      <form method="POST" action="{{route('pendapatan.update', $pendapatan->id)}}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                      <div class="mb-3">
                        <label for="exampleFormControlSelect2" class="form-label">Tipe</label>
                       <select class="select2 form-select"  name="type">
                            <option value="{{null}}" selected>Pilih Menu</option>
                            <option value="masuk">Masuk</option>
                            <option value="keluar">Keluar</option>
                       </select>

                                                    @error('type')
                            <p class="text-danger mt-2">{{$message}}</p>
                          @enderror
                
                      </div>

                                              <div class="mb-3">
                          <label class="form-label" for="basic-default-fullname">Total Uang</label>
                          <input type="number" min="0" value="{{old('total_uang',number_format($pendapatan->total_uang ?? 0, 0, ',', '') ??  '')}}" name="total_uang" class="form-control" id="basic-default-fullname" placeholder="10000" />
                                                    @error('total_uang')
                            <p class="text-danger mt-2">{{$message}}</p>
                          @enderror
                        </div>

                                              <div class="mb-3">
                        <label for="exampleFormControlTextarea1" class="form-label">Alsan</label>
                        <textarea class="form-control" name="alasan" id="exampleFormControlTextarea1" rows="3">{{$pendapatan->alasan}}</textarea>
                                                                            @error('alasan')
                            <p class="text-danger mt-2">{{$message}}</p>
                          @enderror
                      </div>


              
                   <a class="btn btn-warning text-white" type="button" href="{{route('pendapatan')}}">Go Back</a>
              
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