<script src="{{ asset('sbadmin2/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('sbadmin2/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <script src="{{ asset('sbadmin2/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    <script src="{{ asset('sbadmin2/js/sb-admin-2.min.js') }}"></script>

    <script src="{{ asset('sbadmin2/vendor/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('sbadmin2/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>

    <script src="{{ asset('sbadmin2/js/demo/datatables-demo.js') }}"></script>
    
    <script src="{{ asset('sweetalert2/dist/sweetalert2.all.min.js') }}"></script>

    <style>
        /* Kustomisasi SweetAlert (Popup) agar Cute */
        div:where(.swal2-container) div:where(.swal2-popup) {
            border-radius: 25px !important; /* Sudut membulat */
            border: 3px solid #ffeaa7; /* Garis tepi kuning pastel */
            font-family: 'Quicksand', sans-serif !important;
        }

        /* Tombol OK di Popup jadi Pink */
        div:where(.swal2-container) button.swal2-styled.swal2-confirm {
            background-color: #ff6b81 !important;
            border-radius: 15px !important;
            box-shadow: 0 4px 6px rgba(255, 107, 129, 0.4);
        }

        /* Tombol Pagination di Tabel jadi Pink */
        .page-item.active .page-link {
            background-color: #ff6b81 !important;
            border-color: #ff6b81 !important;
            border-radius: 50%; /* Jadi bulat */
        }
        
        .page-link {
            color: #ff6b81 !important;
            border-radius: 50%;
            margin: 0 2px;
            border: none;
        }
    </style>

    {{-- ALERT SUKSES --}}
    @if(session('success'))
        <script>
            Swal.fire({
                title: "Yay! Berhasil! 🌸",
                text: "{{ session('success') }}",
                icon: "success",
                confirmButtonText: "Oke, Siip!",
                background: '#fff0f3', // Latar belakang pink sangat muda
                color: '#2d3436',
                backdrop: `
                    rgba(255, 107, 129, 0.2)
                    url("{{ asset('img/confetti.gif') }}")
                    left top
                    no-repeat
                ` // Efek backdrop pink transparan
            });
        </script>
    @endif

    {{-- ALERT GAGAL --}}
    @if(session('error'))
        <script>
            Swal.fire({
                title: "Oops! Gagal 🥺",
                text: "{{ session('error') }}",
                icon: "error",
                confirmButtonText: "Coba Lagi",
                background: '#fff0f3',
                confirmButtonColor: '#70a1ff' // Warna biru kalau error
            });
        </script>
    @endif

    {{-- Script Tambahan untuk Mempercantik Tabel Otomatis --}}
    <script>
        $(document).ready(function() {
            // Menghapus kotak pencarian default yang kaku, menggantinya dengan border radius
            $('.dataTables_filter input').addClass('form-control-rounded').css('border-radius', '20px');
            $('.dataTables_length select').css('border-radius', '10px');
        });
    </script>

</body>

</html>