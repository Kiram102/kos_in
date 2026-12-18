@extends('layout.index')
@section('content')

<div id="snap-container"></div>
@endsection

@push('scripts')



          <script type="text/javascript">
    // For example trigger on button clicked, or any time you need

  

      window.snap.embed('{{$snap_token}}', {
        embedId: 'snap-container',
        onSuccess: function (result) {
          alert("payment success!"); console.log(result);
        },
        onPending: function (result) {
          /* You may add your own implementation here */
          alert("wating your payment!"); console.log(result);
        },
        onError: function (result) {
          /* You may add your own implementation here */
          alert("payment failed!"); console.log(result);
        },
        onClose: function () {
          /* You may add your own implementation here */
          alert('you closed the popup without finishing the payment');
        }
      });

  </script>
@endpush

@push('styles')
      <script type="text/javascript"
		src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{$client_key}}"></script>
@endpush