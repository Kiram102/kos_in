@extends('layout.index')
@section('content')

                <div class="d-flex justify-content-between align-items-center py-3 ">
                  <h4 class="fw-bold "><span class="text-muted fw-light">Fasilitas/</span> Detail Fasilitas {{$fasilitas->nama_fasilitas}}</h4>
                </div>


                    
              <div class="card">
                <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-header">Fasilitas</h5>
                </div>

                <div class="table-responsive text-nowrap">
                  <table class="table">
                    <thead>
                      <tr>
                        <th>#</th>
                        <th>Nomor Ruangan</th>
                        <th>Tier</th>
                        <th>Lantai</th>
                        <th>Status</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                      @forelse ($fasilitas->ruangan as $data)
                      <tr class="text-left">
                        <td><i class="fab fa-angular fa-lg text-danger me-3"></i> <strong> {{ $loop->iteration }}</strong></td>
                        <td>{{$data->nomor_ruangan}}</td>
                        <td>
                          @if ($data->tier == 'basic')
                            <span class="bg-success text-center text-white py-1 px-2 rounded-sm">Basic</span>
                          @elseif ($data->tier == 'premium')
                            <span class="bg-info text-center text-white py-1 px-2 rounded-sm">Premium</span>
                          @else
                            <span class="bg-warning text-center text-white py-1 px-2 rounded-sm">Ultra</span>
                          @endif
                        </td>
                        <td>{{$data->lantai}}</td>
                        <td>
                        @if ($data->status == 'tersedia')
                            <span class="bg-primary text-center text-white py-1 px-2 rounded-sm">Tersedia</span>
                        
                          @else
                            <span class="bg-danger text-center text-white py-1 px-2 rounded-sm">Ditempati</span>
                          @endif
                        </td>
                        <td>
                              <form action="{{route('fasilitas.detach',[$fasilitas->id, $data->id])}}" method="POST">
                                @csrf
                                @method('DELETE')
                             <button type="submit" class="btn-delete btn btn-danger py-1 px-2" 
                                ><i class=" bx bx-trash me-1 " ></i> Delete</
                              >
                              </form>
                        </td>
                      </tr>
                      @empty
                      @endforelse

                    </tbody>
                  </table>
                </div>
                
              </div>
       
                <div class="mt-3">
                   <a class="btn btn-warning text-white" type="button" href="{{route('fasilitas')}}">Go Back</a>
                </div>
                 
        
            
@endsection

@push('scripts')

@endpush

@push('styles')
    
@endpush