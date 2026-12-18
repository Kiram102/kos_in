@extends('layout.index')
@section('content')


                    
              <div class="card">
                <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-header">Manajemen Keuangan</h5>
                <div>
                        <a
                          href="{{route('pendapatan.create')}}"
                          class="btn btn-primary text-white"
        
                        >
                          Create
                        </a>
                        <a
                          href="{{route('pdf')}}"
                          class="btn btn-warning text-white"
        
                        >
                          pdf
                        </a>
                </div>

                </div>

                <div class="table-responsive text-nowrap">
                  <table class="table">
                    <thead>
                      <tr>
                        <th>#</th>
                        <th>Tipe Pendapatan</th>
                        <th>Total Uang</th>
                        <th>Alasan</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                      @forelse ($pendapatan as $data)
                      <tr>
                        <td><i class="fab fa-angular fa-lg text-danger me-3"></i> <strong> {{ $loop->iteration }}</strong></td>
                         <td>
                          @if ($data->type == 'masuk')
                            <span class="bg-success text-center text-white py-1 px-2 rounded-sm">Uang Masuk</span>
            
                          @else
                            <span class="bg-danger text-center text-white py-1 px-2 rounded-sm">Uang Keluar</span>
                          @endif
                        </td>
                         <td>Rp{{number_format($data->total_uang, 0, ',' , '.')}}</td>
                        <td>{{$data->alasan}}</td>

                        <td>
                          <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                              <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                              <a class="dropdown-item" href="{{route('pendapatan.edit',  $data->id)}}"
                                ><i class="bx bx-edit-alt me-1"></i> Edit</a>
                              <form action="{{route('pendapatan.delete',$data->id)}}" method="POST">
                                @csrf
                                @method('DELETE')

                             <button type="submit" class="btn-delete dropdown-item" 
                                ><i class=" bx bx-trash me-1 " ></i> Delete</
                              >
                              </form>

                            </div>
                          </div>
                        </td>
                      </tr>
                      @empty

                      @endforelse

                    </tbody>
                  </table>
                </div>
                {{-- {{$fasilitas->links('pagination::bootstrap-5')}} --}}
              </div>
            
@endsection

@push('scripts')

@endpush

@push('styles')
    
@endpush