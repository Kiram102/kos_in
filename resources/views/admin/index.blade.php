@extends('layout.index')
@section('content')
                    <div class="col-lg-6 col-md-12 col-6 mb-4">
                      <div class="card">
                        <div class="card-body">
                          <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                              <img
                                src="{{asset('assets/img/icons/unicons/chart-success.png')}}"
                                alt="chart success"
                                class="rounded"
                              />
                            </div>

                          </div>
                          <span class="fw-semibold d-block mb-1">Uang Masuk Bulan Ini</span>
                          <h3 class="card-title mb-2">{{$data['masukB']}}</h3>
                        
                        </div>
                      </div>
                    </div>
                                        <div class="col-lg-6 col-md-12 col-6 mb-4">
                      <div class="card">
                        <div class="card-body">
                          <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                              <img
                                src="{{asset('assets/img/icons/unicons/cc-warning.png')}}"
                                alt="chart success"
                                class="rounded"
                              />
                            </div>
                          </div>
                          <span class="fw-semibold d-block mb-1">Uang Keluar Bulan Ini</span>
                          <h3 class="card-title mb-2">{{$data['keluarB']}}</h3>
                        
                        </div>
                      </div>
                    </div>
                                        <div class="col-lg-6 col-md-12 col-6 mb-4">
                      <div class="card">
                        <div class="card-body">
                          <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                              <img
                                src="{{asset('assets/img/icons/unicons/chart-success.png')}}"
                                alt="chart success"
                                class="rounded"
                              />
                            </div>

                          </div>
                          <span class="fw-semibold d-block mb-1">Uang Masuk Tahun Ini</span>
                          <h3 class="card-title mb-2">{{$data['masukT']}}</h3>
                        
                        </div>
                      </div>
                    </div>

                    <div class="col-lg-6 col-md-12 col-6 mb-4">
                      <div class="card">
                        <div class="card-body">
                          <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                              <img
                                src="{{asset('assets/img/icons/unicons/cc-warning.png')}}"
                                alt="chart success"
                                class="rounded"
                              />
                            </div>

                          </div>
                          <span class="fw-semibold d-block mb-1">Uang Keluar Tahun Ini</span>
                          <h3 class="card-title mb-2">{{$data['keluarT']}}</h3>
                          
                        </div>
                      </div>
                    </div>
@endsection

@push('scripts')
    
@endpush

@push('styles')
    
@endpush