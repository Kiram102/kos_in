@extends('layout.index')
@section('content')


                    
              <div class="card">
                <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-header">Tagihan</h5>
                </div>

                <div class="table-responsive text-nowrap">
                  <table class="table">
                    <thead>
                      <tr>
                        <th>#</th>
                        <th>Tanggal</th>
                        <th>Bill Number</th>
                        <th>Total Bayar</th>
                        <th>Status Pembayaran</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                      @forelse ($tagihan as $data)
                      <tr>
                        <td><i class="fab fa-angular fa-lg text-danger me-3"></i> <strong> {{  $loop->iteration }}</strong></td>
                        <td>{{date('Y-m-d', strtotime($data->created_at))}}</td>
                        <td>{{$data->bill_number}}</td>
                        <td>Rp{{number_format($data->gross_amount, 0, ',' , '.')}}</td>
                        <td>{{$data->status}}</td>
                        @if ($data->status != 'paid' )
                          
                       
                        <td>
                             <a  href="{{route('tagihan.detail', $data->bill_number)}}" id="button"  class=" btn btn-success text-white py-1 px-2" 
                                ><i class=" bx bx-credit-card me-1 " ></i> Qris</a>
                         
                              </div>
                        </td>
                        @else
                        <td>Lunas</td>
                         @endif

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