@extends('layout.index')
@section('content')

            <div class="container-xxl flex-grow-1 container-p-y">
              <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">User/</span> Edit</h4>

              <div class="row">
                <div class="col-xl">
                  <div class="card mb-4">
                    <div class="card-body">
                      <form method="POST" action="{{route('user.update', $user->id)}}">
                        @csrf
                        @method("PUT")
                        <div class="mb-3">
                          <label class="form-label" for="basic-default-fullname">Nama</label>
                          <input type="text" value="{{$user->name}}" name="nama" class="form-control" id="basic-default-fullname" placeholder="John Doe" />
                          @error('nama')
                            <p class="text-danger mt-2">{{$message}}</p>
                          @enderror
                        </div>
                        <div class="mb-3">
                          <label class="form-label" for="basic-default-fullname">Telepon</label>
                          <input type="text" value="{{$user->telepon}}" name="telepon" class="form-control" id="basic-default-fullname" placeholder="081299XXX" />
                                                    @error('telepon')
                            <p class="text-danger mt-2">{{$message}}</p>
                          @enderror
                        </div>
                        <div class="mb-3">
                          <label class="form-label" for="basic-default-email">Email</label>
                          <div class="input-group input-group-merge">
                            <input
                              type="text"
                              id="basic-default-email"
                              name="email"
                              value="{{$user->email}}"
                              class="form-control"
                              placeholder="john.doe"
                              aria-label="john.doe"
                              aria-describedby="basic-default-email2"
                            />
                                                    
                          </div>
                    @error('email')
                            <p class="text-danger mt-2">{{$message}}</p>
                          @enderror
                        </div>
                      <div class="form-password-toggle mb-3">
                        <label class="form-label" for="basic-default-password12">Password</label>
                        <div class="input-group">
                          <input
                            type="password"
                            value="{{old('password')}}"
                            class="form-control"
                            name="password"
                            id="basic-default-password12"
                            placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                            aria-describedby="basic-default-password2"
                          />
                          <span id="basic-default-password2" class="input-group-text cursor-pointer"
                            ><i class="bx bx-hide"></i
                          ></span>
                        </div>
                                                  @error('password')
                            <p class="text-danger mt-2">{{$message}}</p>
                          @enderror
                      </div>
                        <a class="btn btn-warning text-white" type="button" href="{{route('user')}}">Go Back</a>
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