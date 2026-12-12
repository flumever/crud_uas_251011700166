<script src="{{ asset('assets/toastr.min.js') }}"></script><script>
@if(session('success')) toastr.success(@json(session('success'))); @endif
@if($errors->any()) toastr.error(@json($errors->first())); @endif</script>
