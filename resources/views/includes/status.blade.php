@if (session('success'))
    @push('scripts')
        <script>
            toastr.success("{{ session('success') }}");
        </script>
    @endpush

    <div class="alert alert-success" role="alert">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    @push('scripts')
        <script>
            toastr.error("{{ session('error') }}");
        </script>
    @endpush

    <div class="alert alert-danger" role="alert">
        {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger " role="alert">
        <ul>
            @foreach ($errors->all() as $error)
               <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
