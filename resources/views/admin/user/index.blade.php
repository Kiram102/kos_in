@extends('layout.index')
@section('content')


                    
              <div class="card">
                <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-header">User</h5>
                        <a
                          href="{{route('user.create')}}"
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
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                      @forelse ($user as $data)
                      <tr>
                        <td><i class="fab fa-angular fa-lg text-danger me-3"></i> <strong> {{ ($user->currentPage() - 1) * $user->perPage() + $loop->iteration }}</strong></td>
                        <td>{{$data->name}}</td>
                        <td>{{$data->email}}</td>
                        <td>{{$data->telepon}}</td>
                        <td>
                          <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                              <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                              <a class="dropdown-item" href="{{route('user.edit',  $data->id)}}"
                                ><i class="bx bx-edit-alt me-1"></i> Edit</a
                              >
                              <form action="{{route('user.delete',$data->id)}}" method="POST">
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
                {{$user->links('pagination::bootstrap-5')}}
              </div>
            
@endsection

@push('scripts')

@endpush

@push('styles')
    
@endpush