@extends('layout.index')
@section('content')


                    
              <div class="card">
                <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-header">Fasilitas</h5>
                        <a
                          href="{{route('fasilitas.create')}}"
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
                        <th>Nama Fasilitas</th>
                        <th>Gambar</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                      @forelse ($fasilitas as $data)
                      <tr>
                        <td><i class="fab fa-angular fa-lg text-danger me-3"></i> <strong> {{ ($fasilitas->currentPage() - 1) * $fasilitas->perPage() + $loop->iteration }}</strong></td>
                        <td>{{$data->nama_fasilitas}}</td>
                        <td>
                          <ul class="list-unstyled users-list m-0 avatar-group d-flex align-items-center">
                            <li
                              data-bs-toggle="tooltip"
                              data-popup="tooltip-custom"
                              data-bs-placement="top"
                              class="avatar avatar-lg pull-up"
                              title="{{$data->nama_fasilitas}}"
                            >
                              <img src="{{asset('storage/' . $data->icon)}}" alt="Avatar" class="rounded-sm" />
                            </li>
                          </ul>
                        </td>
                        <td>
                          <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                              <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                              <a class="dropdown-item" href="{{route('fasilitas.edit',  $data->id)}}"
                                ><i class="bx bx-edit-alt me-1"></i> Edit</a>
                              <a class="dropdown-item" href="{{route('fasilitas.show',  $data->id)}}"
                                ><i class="bx bx-show-alt me-1"></i> Show</a>
                              <form action="{{route('fasilitas.delete',$data->id)}}" method="POST">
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
                {{$fasilitas->links('pagination::bootstrap-5')}}
              </div>
            
@endsection

@push('scripts')

@endpush

@push('styles')
    
@endpush