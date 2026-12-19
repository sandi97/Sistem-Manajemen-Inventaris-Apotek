<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('image/logo-icon.png') }}">
    <title>Sistem Manajemen Inventaris Apotek</title>
    <!-- Custom CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('backend/extralibs/multicheck/multicheck.css') }}">
    <link href="{{ asset('backend/libs/datatables.net-bs4/css/dataTables.bootstrap4.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/dist/css/style.min.css') }}" rel="stylesheet">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
<script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
<script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
<![endif]-->
</head>

<body>
    <!-- ============================================================== -->
    <!-- Preloader - style you can find in spinners.css -->
    <!-- ============================================================== -->
    <div class="preloader">
        <div class="lds-ripple">
            <div class="lds-pos"></div>
            <div class="lds-pos"></div>
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- Main wrapper - style you can find in pages.scss -->
    <!-- ============================================================== -->
    <div id="main-wrapper">
        <!-- ============================================================== -->
        <!-- Topbar header - style you can find in pages.scss -->
        <!-- ============================================================== -->
        <header class="topbar" data-navbarbg="skin5">
            <nav class="navbar top-navbar navbar-expand-md navbar-dark">
                <div class="navbar-header" data-logobg="skin5">
                    <!-- This is for the sidebar toggle which is visible on mobile only -->
                    <a class="nav-toggler waves-effect waves-light d-block d-md-none" href="javascript:void(0)"><i
                            class="ti-menu ti-close"></i></a>
                    <!-- ============================================================== -->
                    <!-- Logo -->
                    <!-- ============================================================== -->
                    <a class="navbar-brand" href="{{ route('backend.beranda') }}">
                        <!-- Logo icon -->
                        <b class="logo-icon p-l-10">
                            <!--You can put here icon as well // <i class="wi wisunset"></i> //-->
                            <!-- Dark Logo icon -->
                            <img src="{{ asset('image/logo-icon.png') }}" alt="Sistem Manajemen Inventaris Apotek" class="light-logo" style="width: 34px; height: 34px; border-radius: 8px; object-fit: contain; background: #ffffff; padding: 2px;" />
                        </b>
                        <!--End Logo icon -->
                        <!-- Logo text -->
                        <span class="logo-text" style="font-size: 12.5px; font-weight: 600; line-height: 1.2; white-space: normal; color: #ffffff; max-width: 175px;">
                            Sistem Manajemen Inventaris Apotek
                        </span>
                        <!-- Logo icon -->
                        <!-- <b class="logo-icon"> -->
                        <!--You can put here icon as well // <i class="wi wi-sunset"></i>
//-->
                        <!-- Dark Logo icon -->
                        <!-- <img src="assets/images/logo-text.png" alt="homepage"
class="light-logo" /> -->
                        <!-- </b> -->
                        <!--End Logo icon -->
                    </a>
                    <!-- ============================================================== -->
                    <!-- End Logo -->
                    <!-- ============================================================== -->
                    <!-- ============================================================== -->
                    <!-- Toggle which is visible on mobile only -->
                    <!-- ============================================================== -->
                    <a class="topbartoggler d-block d-md-none waves-effect waves-light" href="javascript:void(0)"
                        data-toggle="collapse" data-target="#navbarSupportedContent"
                        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle
navigation"><i
                            class="ti-more"></i></a>
                </div>
                <!-- ============================================================== -->
                <!-- End Logo -->
                <!-- ============================================================== -->
                <div class="navbar-collapse collapse" id="navbarSupportedContent" datanavbarbg="skin5">
                    <!-- ============================================================== -->
                    <!-- toggle and nav items -->
                    <!-- ============================================================== -->
                    <ul class="navbar-nav float-left mr-auto">
                        <li class="nav-item d-none d-md-block"><a
                                class="nav-link
sidebartoggler waves-effect waves-light" href="javascript:void(0)"
                                data-sidebartype="minisidebar"><i class="mdi mdi-menu font-24"></i></a></li>
                        <!-- ==============================================================
-->
                        <!-- create new -->
                        <!-- ==============================================================
-->
                        <!-- ==============================================================
-->
                        <!-- Search -->
                        <!-- ==============================================================
-->
                    </ul>
                    <!-- ============================================================== -->
                    <!-- Right side toggle and nav items -->
                    <!-- ============================================================== -->
                    <ul class="navbar-nav float-right">
                        <!-- ==============================================================
-->
                        <!-- Comment -->
                        <!-- ==============================================================
-->
                        <!-- ==============================================================
-->
                        <!-- End Comment -->
                        <!-- ==============================================================
-->
                        <!-- ==============================================================
-->
                        <!-- Messages -->
                        <!-- ==============================================================
-->
                        <!-- ==============================================================
-->
                        <!-- End Messages -->
                        <!-- ==============================================================
-->
                        <!-- ========================================================= -->
                        <!-- User profile and search -->
                        <!-- ========================================================== -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-muted waves-effect waves-dark pro-pic"
                                href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                @if (Auth::user()->foto && file_exists(public_path('storage/img-user/'.Auth::user()->foto)))
                                    <img src="{{ asset('storage/img-user/'.Auth::user()->foto) }}"
                                        alt="{{ Auth::user()->nama_pengguna }}" class="rounded-circle"
                                        style="width: 34px; height: 34px; object-fit: cover;">
                                @else
                                    <span class="rounded-circle bg-info text-white d-inline-flex align-items-center justify-content-center"
                                        style="width: 34px; height: 34px; line-height: 1; font-weight: 600; font-size: 14px;">
                                        {{ strtoupper(substr(Auth::user()->nama_pengguna, 0, 1)) }}
                                    </span>
                                @endif
                            </a>
                            <div class="dropdown-menu dropdown-menu-right user-dd animated">
                                <span class="dropdown-item-text">{{ Auth::user()->nama_pengguna }}</span>
                                <a class="dropdown-item" href="#"
                                    onclick="event.preventDefault(); document.getElementById('keluar-app').submit();"><i
                                        class="fa fa-power-off m-r-5 m-l-5"></i> Keluar</a>
                                <div class="dropdown-divider"></div>
                            </div>
                        </li>
                        <!-- ========================================================== -->
                        <!-- User profile and search -->
                        <!-- ========================================================== -->
                    </ul>
                </div>
            </nav>
        </header>
        <!-- ============================================================== -->
        <!-- End Topbar header -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Left Sidebar - style you can find in sidebar.scss -->
        <!-- ============================================================== -->
        <aside class="left-sidebar" data-sidebarbg="skin5">
            <!-- Sidebar scroll-->
            <div class="scroll-sidebar">
                <!-- Sidebar navigation-->
                <nav class="sidebar-nav">
                    <ul id="sidebarnav" class="p-t-30">
                        <li class="sidebar-item"> <a class="sidebar-link waves-effect
waves-dark sidebar-link"
                                href="{{ route('backend.beranda') }}" aria-expanded="false"><i
                                    class="mdi mdi-view-dashboard"></i><span class="hide-menu">Beranda</span></a>
                        </li>
                        @can('apotek-permission', ['pengguna', 'SELECT'])
                            <li class="sidebar-item">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link"
                                    href="{{ route('backend.pengguna.index') }}" aria-expanded="false">
                                    <i class="mdi mdi-account"></i><span class="hide-menu">Manajemen Pengguna</span>
                                </a>
                            </li>
                        @endcan
                        @can('apotek-permission', ['obat', 'SELECT'])
                            <li class="sidebar-item">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link"
                                    href="{{ route('backend.obat.index') }}" aria-expanded="false">
                                    <i class="mdi mdi-pill"></i><span class="hide-menu">Data Obat</span>
                                </a>
                            </li>
                        @endcan
                        @can('apotek-permission', ['lokasi_penyimpanan', 'SELECT'])
                            <li class="sidebar-item">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link"
                                    href="{{ route('backend.lokasi.index') }}" aria-expanded="false">
                                    <i class="mdi mdi-map-marker"></i><span class="hide-menu">Lokasi Penyimpanan</span>
                                </a>
                            </li>
                        @endcan
                        @can('apotek-permission', ['pemasok', 'SELECT'])
                            <li class="sidebar-item">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link"
                                    href="{{ route('backend.pemasok.index') }}" aria-expanded="false">
                                    <i class="mdi mdi-truck"></i><span class="hide-menu">Data Pemasok</span>
                                </a>
                            </li>
                        @endcan
                        @can('apotek-permission', ['batch_obat', 'SELECT'])
                            <li class="sidebar-item">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link"
                                    href="{{ route('backend.batch-obat.index') }}" aria-expanded="false">
                                    <i class="mdi mdi-view-list"></i><span class="hide-menu">Persediaan per Batch</span>
                                </a>
                            </li>
                        @endcan
                        @if (Auth::user()->can('apotek-permission', ['obat_masuk', 'SELECT']) ||
                                Auth::user()->can('apotek-permission', ['obat_masuk', 'INSERT']))
                            <li class="sidebar-item">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link"
                                    href="{{ route('backend.obat-masuk.index') }}" aria-expanded="false">
                                    <i class="mdi mdi-truck-delivery"></i><span class="hide-menu">Penerimaan</span>
                                </a>
                            </li>
                        @endif
                        @can('apotek-pos')
                            <li class="sidebar-item">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link"
                                    href="{{ route('backend.pos') }}" aria-expanded="false">
                                    <i class="mdi mdi-cart"></i><span class="hide-menu">POS Kasir</span>
                                </a>
                            </li>
                        @endcan
                        @can('viewAny', \App\Models\KoreksiStok::class)
                            <li class="sidebar-item">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link"
                                    href="{{ route('backend.koreksi-stok.index') }}" aria-expanded="false">
                                    <i class="mdi mdi-clipboard-check"></i><span class="hide-menu">Koreksi Stok</span>
                                </a>
                            </li>
                        @endcan
                        @can('apotek-report-persediaan')
                            <li class="sidebar-item">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link"
                                    href="{{ route('backend.laporan.persediaan') }}" aria-expanded="false">
                                    <i class="mdi mdi-chart-bar"></i><span class="hide-menu">Laporan Persediaan</span>
                                </a>
                            </li>
                        @endcan
                        @can('apotek-report-penerimaan')
                            <li class="sidebar-item">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link"
                                    href="{{ route('backend.laporan.penerimaan') }}" aria-expanded="false">
                                    <i class="mdi mdi-chart-line"></i><span class="hide-menu">Laporan Penerimaan</span>
                                </a>
                            </li>
                        @endcan
                        @can('apotek-report-penjualan')
                            <li class="sidebar-item">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link"
                                    href="{{ route('backend.laporan.penjualan') }}" aria-expanded="false">
                                    <i class="mdi mdi-chart-areaspline"></i><span class="hide-menu">Laporan Penjualan</span>
                                </a>
                            </li>
                        @endcan
                        @can('apotek-report-koreksi')
                            <li class="sidebar-item">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link"
                                    href="{{ route('backend.laporan.koreksi') }}" aria-expanded="false">
                                    <i class="mdi mdi-chart-timeline"></i><span class="hide-menu">Laporan Koreksi</span>
                                </a>
                            </li>
                        @endcan
                        @can('apotek-report-audit')
                            <li class="sidebar-item">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link"
                                    href="{{ route('backend.audit.index') }}" aria-expanded="false">
                                    <i class="mdi mdi-clipboard-text"></i><span class="hide-menu">Audit Aktivitas</span>
                                </a>
                            </li>
                        @endcan
                        @can('viewAny', \App\Models\ObatKeluar::class)
                            <li class="sidebar-item">
                                <a class="sidebar-link waves-effect waves-dark sidebar-link"
                                    href="{{ route('backend.obat-keluar.index') }}" aria-expanded="false">
                                    <i class="mdi mdi-receipt"></i><span class="hide-menu">Penjualan</span>
                                </a>
                            </li>
                        @endcan
                    </ul>
                </nav>
                <!-- End Sidebar navigation -->
            </div>
            <!-- End Sidebar scroll-->
        </aside>
        <!-- ============================================================== -->
        <!-- End Left Sidebar - style you can find in sidebar.scss -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Page wrapper -->
        <!-- ============================================================== -->
        <div class="page-wrapper">
            <!-- ============================================================== -->
            <!-- Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- End Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- Container fluid -->
            <!-- ============================================================== -->
            <div class="container-fluid">
                <!-- ============================================================== -->
                <!-- Start Page Content -->
                <!-- ============================================================== -->
                <!-- @yieldAwal -->
                @yield('content')
                <!-- @yieldAkhir-->
                <!-- ============================================================== -->
                <!-- End PAge Content -->
                <!-- ============================================================== -->
                <!-- ============================================================== -->
                <!-- Right sidebar -->
                <!-- ============================================================== -->
                <!-- .right-sidebar -->
                <!-- ============================================================== -->
                <!-- End Right sidebar -->
                <!-- ============================================================== -->
            </div>
            <!-- ============================================================== -->
            <!-- End Container fluid -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- footer -->
            <!-- ============================================================== -->
            <footer class="footer text-center">
                Sistem Manajemen Inventaris Apotek
            </footer>
            <!-- ============================================================== -->
            <!-- End footer -->
            <!-- ============================================================== -->
        </div>
        <!-- ============================================================== -->
        <!-- End Page wrapper -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->
    <script src="{{ asset('backend/libs/jquery/dist/jquery.min.js') }}"></script>
    <!-- Bootstrap tether Core JavaScript -->
    <script src="{{ asset('backend/libs/popper.js/dist/umd/popper.min.js') }}"></script>
    <script src="{{ asset('backend/libs/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <!-- slimscrollbar scrollbar JavaScript -->
    <script src="{{ asset('backend/libs/perfect-scrollbar/dist/perfectscrollbar.jquery.min.js') }}"></script>
    <script src="{{ asset('backend/extra-libs/sparkline/sparkline.js') }}"></script>
    <!--Wave Effects -->
    <script src="{{ asset('backend/dist/js/waves.js') }}"></script>
    <!--Menu sidebar -->
    <script src="{{ asset('backend/dist/js/sidebarmenu.js') }}"></script>
    <!--Custom JavaScript -->
    <script src="{{ asset('backend/dist/js/custom.min.js') }}"></script>
    <!-- this page js -->
    <script src="{{ asset('backend/extra-libs/multicheck/datatable-checkbox-init.js') }}"></script>
    <script src="{{ asset('backend/extra-libs/multicheck/jquery.multicheck.js') }}"></script>
    <script src="{{ asset('backend/extra-libs/DataTables/datatables.min.js') }}"></script>
    <script>
        /****************************************
         * Basic Table *
         ****************************************/
        $('#zero_config').DataTable();
    </script>
    <!-- form keluar app -->
    <form id="keluar-app" action="{{ route('backend.logout') }}" method="POST" class="dnone">
        @csrf
    </form>
    <!-- form keluar app end -->
    <!-- sweetalert -->
    <script src="{{ asset('sweetalert/sweetalert2.all.min.js') }}"></script>
    <!-- sweetalert End -->
    <!-- konfirmasi success-->
    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}"
            });
        </script>
    @endif
    <!-- konfirmasi success End-->
    <script type="text/javascript">
        //Konfirmasi delete
        $('.show_confirm').click(function(event) {
            var form = $(this).closest("form");
            var konfdelete = $(this).data("konf-delete");
            event.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Hapus Data?',
                html: "Data yang dihapus <strong>" + konfdelete + "</strong> tidak dapat
                dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, dihapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire('Terhapus!', 'Data berhasil dihapus.', 'success')
                        .then(() => {
                            form.submit();
                        });
                }
            });
        });
    </script>
</body>

</html>
