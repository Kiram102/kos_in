@extends('layout.index')
@section('content')


                    
              <div class="card">
                <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-header">Ruangan</h5>
                        <a
                          href="{{route('ruangan.create')}}"
                          class="btn btn-primary text-white"
        
                        >
                          Create
                        </a>
                </div>

                <div class="table-responsive text-nowrap">
                  <table class="table">
                    <thead>
                      <tr>
                        <th>#</th>
                        <th>Nomor Ruangan</th>
                        <th>Gambar</th>
                        <th>Tier</th>
                        <th>Lantai</th>
                        <th>Ukuran Ruangan</th>
                        <th>Status</th>
                        <th>Harga</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                      @forelse ($ruangan as $data)
                      <tr>
                        <td><i class="fab fa-angular fa-lg text-danger me-3"></i> <strong> {{ ($ruangan->currentPage() - 1) * $ruangan->perPage() + $loop->iteration }}</strong></td>
                        <td>{{$data->nomor_ruangan}}</td>
                        <td>
                          <ul class="list-unstyled users-list m-0 avatar-group d-flex align-items-center">
                            <li
                              data-bs-toggle="tooltip"
                              data-popup="tooltip-custom"
                              data-bs-placement="top"
                              class="avatar avatar-lg pull-up"
                              title="{{$data->tier}}"
                            >
                              <img src="{{asset('storage/' . $data->gambar)}}" alt="Avatar" class="rounded-sm" />
                            </li>
                          </ul>
                        </td>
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
                        <td>{{$data->ukuran_ruangan}}</td>
                        <td>
                        @if ($data->status == 'tersedia')
                            <span class="bg-primary text-center text-white py-1 px-2 rounded-sm">Tersedia</span>
                        
                          @else
                            <span class="bg-danger text-center text-white py-1 px-2 rounded-sm">Ditempati</span>
                          @endif
                        </td>
                        <td>Rp{{number_format($data->harga, 0, ',' , '.')}}</td>
                        <td>
                          <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                              <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                              <a class="dropdown-item" href="{{route('ruangan.edit',  $data->id)}}"
                                ><i class="bx bx-edit-alt me-1"></i> Edit</a
                              >
                              <form action="{{route('ruangan.delete',$data->id)}}" method="POST">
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
                {{$ruangan->links('pagination::bootstrap-5')}}
              </div>
            
@endsection

@push('scripts')

@endpush

@push('styles')
    
@endpush