<!doctype html>
<html
    lang="en"
    class="light-style layout-navbar-fixed layout-menu-fixed layout-compact"
    dir="ltr"
    data-theme="theme-default"
    data-assets-path="{{ asset('assets/') }}/"
    data-template="vertical-menu-template"
    data-style="light">

@include('back.partials.head')

<body>
   
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            
            @include('back.partials.sidebar')

            
            <div class="layout-page">
                
                @include('back.partials.navbar')

             
                <div class="content-wrapper">
                   
                    <div class="container-xxl flex-grow-1 container-p-y">
                        @yield('content')
                    </div>
                   

                    @include('back.partials.footer')

                    <div class="content-backdrop fade"></div>
                </div>
                
            </div>
           
        </div>

        
        <div class="layout-overlay layout-menu-toggle"></div>

       
        <div class="drag-target"></div>
    </div>

    @include('back.partials.scripts')

    <script>
        // SweetAlert2 untuk session messages
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '{{ session('error') }}',
                showConfirmButton: true
            });
        @endif
    </script>
</body>
</html>