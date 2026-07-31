<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Sistem Mahasiswa</title>

<!-- Bootstrap -->
<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
    rel="stylesheet">

<!-- Font Awesome -->
<link
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
    rel="stylesheet">

<!-- Google Fonts: Playfair Display (serif, elegan) + Poppins (sans-serif, minimalis) -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">


<style>

    /* ==============================
       VARIABEL PALET (SOFT PASTEL)
    ============================== */

    :root {
        --bg-main:        #FFFDFC;   /* putih bersih / krem sangat muda */
        --bg-card:        #FFFFFF;
        --sidebar-bg:     #F8E1E8;   /* pink pastel lembut (blush) */
        --sidebar-bg-alt: #F3D3DD;
        --accent-pink:    #E38CA6;   /* pink pastel lebih cerah/solid untuk CTA & active */
        --accent-pink-dk: #D97591;
        --sage:           #A9C3A6;   /* hijau sage lembut - sukses/terkonfirmasi */
        --sage-dk:        #7FA07C;
        --cream-brown:    #D9BFA0;   /* cokelat muda/krem hangat - pending/menunggu */
        --cream-brown-dk: #BC9C74;
        --dusty-red:      #DB9AA3;   /* merah pastel muted - danger */
        --dusty-red-dk:   #C97984;
        --lavender:       #B7BEDE;   /* info, tetap dalam keluarga pastel */
        --text-dark:      #3E3A3A;   /* abu-abu tua kehitaman */
        --text-muted:     #8A8384;
        --radius-lg:      22px;
        --radius-md:      16px;
        --radius-sm:      10px;
        --shadow-soft:    0 6px 22px rgba(62, 58, 58, 0.06);
        --shadow-softer:  0 3px 12px rgba(62, 58, 58, 0.05);
    }


    /* ==============================
       BODY & TIPOGRAFI
    ============================== */

    body {
        background-color: var(--bg-main);
        font-family: 'Poppins', sans-serif;
        color: var(--text-dark);
        margin: 0;
    }

    h1, h2, h3, h4, h5,
    .sidebar-brand-text,
    .navbar-custom h4,
    .font-serif {
        font-family: 'Playfair Display', serif;
        font-weight: 600;
        color: var(--text-dark);
    }

    .card-header,
    .nav-link,
    .btn,
    label,
    th,
    .badge,
    small,
    .form-control {
        font-family: 'Poppins', sans-serif;
    }


    /* ==============================
       SIDEBAR
    ============================== */

    .sidebar {
        width: 260px;
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
        background: var(--sidebar-bg);
        padding-top: 15px;
        z-index: 1000;
        overflow-y: auto;
        box-shadow: var(--shadow-soft);
    }


    .sidebar-brand {
        color: var(--text-dark) !important;
        text-decoration: none !important;
        padding: 18px 10px;
    }


    .sidebar-brand-icon {
        font-size: 20px;
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #ffffff;
        border-radius: 50%;
        box-shadow: var(--shadow-softer);
    }


    .sidebar-brand-text {
        font-size: 19px;
    }


    .sidebar-divider {
        border-top: 1px solid rgba(62, 58, 58, 0.1);
        margin: 15px 20px;
    }


    .sidebar-heading {
        color: var(--text-muted);
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 14px 22px 6px;
    }


    .sidebar .nav-item {
        list-style: none;
    }


    .sidebar .nav-link {
        color: var(--text-dark) !important;
        display: block;
        padding: 12px 20px;
        margin: 5px 14px;
        border-radius: var(--radius-md);
        text-decoration: none;
        transition: 0.25s;
        font-weight: 500;
        font-size: 14px;
    }


    .sidebar .nav-link:hover {
        background: #ffffff;
        color: var(--accent-pink-dk) !important;
    }


    .sidebar .nav-link i {
        margin-right: 10px;
        width: 26px;
        height: 26px;
        line-height: 26px;
        text-align: center;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.6);
        font-size: 12px;
    }


    .sidebar .nav-item.active .nav-link,
    .sidebar .nav-link.active {
        background: var(--accent-pink) !important;
        color: #fff !important;
        box-shadow: var(--shadow-softer);
    }

    .sidebar .nav-item.active .nav-link i {
        background: rgba(255, 255, 255, 0.3);
        color: #fff;
    }


    /* ==============================
       LOGOUT
    ============================== */

    .logout-button {
        width: 100%;
        border: none;
        background: transparent;
        color: var(--text-dark) !important;
        text-align: left;
        cursor: pointer;
    }


    .logout-button:hover {
        background: #ffffff !important;
        color: var(--dusty-red-dk) !important;
    }


    /* ==============================
       CONTENT
    ============================== */

    .content {
        margin-left: 260px;
        padding: 30px;
        min-height: 100vh;
    }


    /* ==============================
       NAVBAR
    ============================== */

    .navbar-custom {
        background: var(--bg-card);
        padding: 20px 26px;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-soft);
    }


    .navbar-custom h4 {
        margin: 0;
    }


    /* ==============================
       CARD (Card-based layout)
    ============================== */

    .card {
        border: none;
        border-radius: var(--radius-lg);
        background: var(--bg-card);
        box-shadow: var(--shadow-soft);
    }


    .card-header {
        border-radius: var(--radius-lg) var(--radius-lg) 0 0 !important;
        font-weight: 600;
        border-bottom: 1px solid rgba(62, 58, 58, 0.06);
        background: var(--bg-card);
    }


    /* Border kartu statistik ala SB-Admin, diselaraskan ke pastel */
    .border-left-primary { border-left: .35rem solid var(--accent-pink) !important; }
    .border-left-success { border-left: .35rem solid var(--sage) !important; }
    .border-left-warning { border-left: .35rem solid var(--cream-brown) !important; }
    .border-left-danger  { border-left: .35rem solid var(--dusty-red) !important; }
    .border-left-info    { border-left: .35rem solid var(--lavender) !important; }


    /* ==============================
       TABLE
    ============================== */

    table {
        font-size: 14px;
    }


    th {
        vertical-align: middle !important;
        text-align: center;
        color: var(--text-muted);
        font-weight: 600;
        border-top: none !important;
        border-bottom: 2px solid rgba(62, 58, 58, 0.08) !important;
    }


    td {
        vertical-align: middle !important;
    }


    .table-responsive {
        overflow-x: auto;
    }

    .table-bordered,
    .table-bordered th,
    .table-bordered td {
        border-color: rgba(62, 58, 58, 0.08) !important;
    }


    .table-hover tbody tr:hover {
        background-color: #fdf3f5;
    }

    .table-dark,
    .table-dark th,
    thead.table-dark {
        background-color: var(--sidebar-bg-alt) !important;
        color: var(--text-dark) !important;
    }


    /* ==============================
       BUTTON (rounded penuh, lembut)
    ============================== */

    .btn {
        border-radius: var(--radius-sm);
        font-weight: 500;
        border: none;
    }

    .btn-primary,
    .bg-primary {
        background-color: var(--accent-pink) !important;
        border-color: var(--accent-pink) !important;
        color: #fff !important;
    }
    .btn-primary:hover { background-color: var(--accent-pink-dk) !important; border-color: var(--accent-pink-dk) !important; }

    .btn-success, .bg-success {
        background-color: var(--sage) !important;
        border-color: var(--sage) !important;
        color: #fff !important;
    }
    .btn-success:hover { background-color: var(--sage-dk) !important; }

    .btn-warning, .bg-warning {
        background-color: var(--cream-brown) !important;
        border-color: var(--cream-brown) !important;
        color: var(--text-dark) !important;
    }
    .btn-warning:hover { background-color: var(--cream-brown-dk) !important; }

    .btn-danger {
        background-color: var(--dusty-red) !important;
        border-color: var(--dusty-red) !important;
        color: #fff !important;
    }
    .btn-danger:hover { background-color: var(--dusty-red-dk) !important; }

    .btn-info, .bg-info {
        background-color: var(--lavender) !important;
        border-color: var(--lavender) !important;
        color: var(--text-dark) !important;
    }

    .btn-secondary {
        background-color: #EFE7E7 !important;
        border-color: #EFE7E7 !important;
        color: var(--text-dark) !important;
    }

    .btn-light {
        background-color: #ffffff !important;
        border-color: rgba(62, 58, 58, 0.1) !important;
        color: var(--text-dark) !important;
    }

    .btn-dark, .bg-dark {
        background-color: var(--text-dark) !important;
        border-color: var(--text-dark) !important;
    }


    /* ==============================
       BADGE (pill, rounded penuh)
    ============================== */

    .badge {
        font-size: 12px;
        font-weight: 500;
        padding: 6px 14px;
        border-radius: 999px;
    }

    .badge-primary { background-color: var(--accent-pink) !important; color: #fff !important; }
    .badge-success { background-color: var(--sage) !important; color: #fff !important; }
    .badge-warning { background-color: var(--cream-brown) !important; color: var(--text-dark) !important; }
    .badge-danger  { background-color: var(--dusty-red) !important; color: #fff !important; }
    .badge-info    { background-color: var(--lavender) !important; color: var(--text-dark) !important; }
    .badge-secondary { background-color: #EFE7E7 !important; color: var(--text-dark) !important; }


    /* ==============================
       ALERT (rounded, soft)
    ============================== */

    .alert {
        border: none;
        border-radius: var(--radius-md);
        font-size: 14px;
    }
    .alert-success { background-color: #EAF2E8 !important; color: var(--sage-dk) !important; }
    .alert-danger  { background-color: #F9EAEC !important; color: var(--dusty-red-dk) !important; }
    .alert-info    { background-color: #EEF0F9 !important; color: #6B739E !important; }


    /* ==============================
       TEXT UTILITY OVERRIDE
    ============================== */

    .text-primary { color: var(--accent-pink-dk) !important; }
    .text-success { color: var(--sage-dk) !important; }
    .text-warning { color: var(--cream-brown-dk) !important; }
    .text-danger  { color: var(--dusty-red-dk) !important; }
    .text-dark    { color: var(--text-dark) !important; }


    /* ==============================
       FORM CONTROL (rounded lembut)
    ============================== */

    .form-control, .form-select, select, textarea {
        border-radius: var(--radius-sm) !important;
        border: 1px solid rgba(62, 58, 58, 0.12);
    }

    .form-control:focus {
        border-color: var(--accent-pink) !important;
        box-shadow: 0 0 0 0.15rem rgba(227, 140, 166, 0.2) !important;
    }


    /* ==============================
       PROGRESS BAR (rounded penuh)
    ============================== */

    .progress {
        border-radius: 999px;
        background-color: #F3E9EB;
    }
    .progress-bar {
        background-color: var(--accent-pink);
        border-radius: 999px;
    }


    /* ==============================
       RESPONSIVE
    ============================== */

    @media (max-width: 768px) {

        .sidebar {
            width: 220px;
        }

        .content {
            margin-left: 220px;
            padding: 20px;
        }

    }

</style>

</head>

<body>

@if(Auth::check())

<!-- =====================================================
     SIDEBAR
===================================================== -->

<ul
    class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion"
    id="accordionSidebar"
>

<!-- =================================================
     BRAND
================================================== -->

<a
    class="sidebar-brand d-flex align-items-center justify-content-center"
    href="/{{ Auth::user()->role }}"
>

    <div class="sidebar-brand-icon">
        🎓
    </div>

    <div class="sidebar-brand-text mx-3">
        SIMA APP
    </div>

</a>


<hr class="sidebar-divider">


<!-- =================================================
     DASHBOARD
================================================== -->

<li class="nav-item active">

    <a
        class="nav-link"
        href="/{{ Auth::user()->role }}"
    >

        <i class="fas fa-fw fa-home"></i>

        <span>Dashboard</span>

    </a>

</li>


<hr class="sidebar-divider">


<!-- =================================================
     ADMIN
================================================== -->

@if(Auth::user()->role == 'admin')

    <div class="sidebar-heading">
        Administrator
    </div>


    <!-- DATA MAHASISWA -->

    <li class="nav-item">

        <a
            class="nav-link"
            href="/data-mahasiswa"
        >

            <i class="fas fa-user-graduate"></i>

            <span>Data Mahasiswa</span>

        </a>

    </li>


    <!-- DATA DOSEN -->

    <li class="nav-item">

        <a
            class="nav-link"
            href="{{ route('data-dosen') }}"
        >

            <i class="fas fa-chalkboard-teacher"></i>

            <span>Data Dosen</span>

        </a>

    </li>


    <!-- MATA KULIAH -->

    <li class="nav-item">

        <a
            class="nav-link"
            href="/mata-kuliah"
        >

            <i class="fas fa-book"></i>

            <span>Mata Kuliah</span>

        </a>

    </li>


    <!-- JADWAL KULIAH -->

    <li class="nav-item">

        <a
            class="nav-link"
            href="{{ route('jadwal-kuliah') }}"
        >

            <i class="fas fa-calendar-alt"></i>

            <span>Jadwal Kuliah</span>

        </a>

    </li>


    <!-- KRS -->

    <li class="nav-item">

        <a
            class="nav-link"
            href="{{ route('krs') }}"
        >

            <i class="fas fa-file-alt"></i>

            <span>KRS</span>

        </a>

    </li>


    <!-- ABSENSI -->

    <li class="nav-item">

        <a
            class="nav-link"
            href="{{ route('absensi') }}"
        >

            <i class="fas fa-clipboard-check"></i>

            <span>Absensi</span>

        </a>

    </li>


    <!-- NILAI -->

    <li class="nav-item">

        <a
            class="nav-link"
            href="{{ route('nilai') }}"
        >

            <i class="fas fa-star"></i>

            <span>Data Nilai</span>

        </a>

    </li>


    <!-- HAK AKSES -->

    <li class="nav-item">

        <a
            class="nav-link"
            href="{{ route('hak-akses') }}"
        >

            <i class="fas fa-users-cog"></i>

            <span>Hak Akses</span>

        </a>

    </li>


    <!-- ANALISIS FUZZY -->

    <li class="nav-item">

        <a
            class="nav-link"
            href="{{ route('fuzzy-hasil.index') }}"
        >

            <i class="fas fa-brain"></i>

            <span>Analisis Fuzzy</span>

        </a>

    </li>

@endif


<!-- =================================================
     OPERATOR
================================================== -->

@if(Auth::user()->role == 'operator')

    <div class="sidebar-heading">
        Operator
    </div>


    <!-- INPUT MAHASISWA -->

    <li class="nav-item">

        <a
            class="nav-link"
            href="/mahasiswa/create"
        >

            <i class="fas fa-plus"></i>

            <span>Input Mahasiswa</span>

        </a>

    </li>


    <!-- KELOLA DATA MAHASISWA -->

    <li class="nav-item">

        <a
            class="nav-link"
            href="/data-mahasiswa"
        >

            <i class="fas fa-database"></i>

            <span>Kelola Data Mahasiswa</span>

        </a>

    </li>


    <!-- DATA DOSEN -->

    <li class="nav-item">

        <a
            class="nav-link"
            href="{{ route('data-dosen') }}"
        >

            <i class="fas fa-chalkboard-teacher"></i>

            <span>Data Dosen</span>

        </a>

    </li>


    <!-- MATA KULIAH -->

    <li class="nav-item">

        <a
            class="nav-link"
            href="/mata-kuliah"
        >

            <i class="fas fa-book"></i>

            <span>Mata Kuliah</span>

        </a>

    </li>


    <!-- JADWAL KULIAH -->

    <li class="nav-item">

        <a
            class="nav-link"
            href="{{ route('jadwal-kuliah') }}"
        >

            <i class="fas fa-calendar-alt"></i>

            <span>Jadwal Kuliah</span>

        </a>

    </li>


    <!-- KRS -->

    <li class="nav-item">

        <a
            class="nav-link"
            href="{{ route('krs') }}"
        >

            <i class="fas fa-file-alt"></i>

            <span>KRS</span>

        </a>

    </li>


    <!-- ABSENSI -->

    <li class="nav-item">

        <a
            class="nav-link"
            href="{{ route('absensi') }}"
        >

            <i class="fas fa-clipboard-check"></i>

            <span>Absensi</span>

        </a>

    </li>


    <!-- NILAI -->

    <li class="nav-item">

        <a
            class="nav-link"
            href="{{ route('nilai') }}"
        >

            <i class="fas fa-star"></i>

            <span>Data Nilai</span>

        </a>

    </li>

@endif


<!-- =================================================
     DOSEN
================================================== -->

@if(Auth::user()->role == 'dosen')

    <div class="sidebar-heading">
        Dosen
    </div>


    <!-- JADWAL MENGAJAR -->

    <li class="nav-item">

        <a
            class="nav-link"
            href="{{ route('jadwal-kuliah') }}"
        >

            <i class="fas fa-calendar-alt"></i>

            <span>Jadwal Mengajar</span>

        </a>

    </li>


    <!-- ABSENSI -->

    <li class="nav-item">

        <a
            class="nav-link"
            href="{{ route('absensi') }}"
        >

            <i class="fas fa-clipboard-check"></i>

            <span>Absensi</span>

        </a>

    </li>


    <!-- INPUT NILAI -->

    <li class="nav-item">

        <a
            class="nav-link"
            href="{{ route('nilai') }}"
        >

            <i class="fas fa-star"></i>

            <span>Input Nilai</span>

        </a>

    </li>


    <!-- ANALISIS FUZZY -->

    <li class="nav-item">

        <a
            class="nav-link"
            href="{{ route('fuzzy-hasil.index') }}"
        >

            <i class="fas fa-brain"></i>

            <span>Analisis Fuzzy</span>

        </a>

    </li>

@endif


<!-- =================================================
     MAHASISWA
================================================== -->

@if(Auth::user()->role == 'mahasiswa')

    <div class="sidebar-heading">
        Mahasiswa
    </div>


    <!-- PROFIL SAYA -->

    <li class="nav-item">

        <a
            class="nav-link"
            href="#"
        >

            <i class="fas fa-id-card"></i>

            <span>Profil Saya</span>

        </a>

    </li>


    <!-- KRS -->

    <li class="nav-item">

        <a
            class="nav-link"
            href="{{ route('krs') }}"
        >

            <i class="fas fa-file-alt"></i>

            <span>KRS</span>

        </a>

    </li>


    <!-- JADWAL KULIAH -->

    <li class="nav-item">

        <a
            class="nav-link"
            href="{{ route('jadwal-kuliah') }}"
        >

            <i class="fas fa-calendar-alt"></i>

            <span>Jadwal Kuliah</span>

        </a>

    </li>


    <!-- ABSENSI -->

    <li class="nav-item">

        <a
            class="nav-link"
            href="{{ route('absensi') }}"
        >

            <i class="fas fa-clipboard-check"></i>

            <span>Absensi</span>

        </a>

    </li>


    <!-- NILAI -->

    <li class="nav-item">

        <a
            class="nav-link"
            href="{{ route('nilai') }}"
        >

            <i class="fas fa-star"></i>

            <span>Nilai</span>

        </a>

    </li>

@endif


<!-- =================================================
     LOGOUT
================================================== -->

<hr class="sidebar-divider">


<li class="nav-item">

    <form
        action="{{ route('logout') }}"
        method="POST"
    >

        @csrf

        <button
            type="submit"
            class="nav-link logout-button"
        >

            <i class="fas fa-sign-out-alt"></i>

            <span>Logout</span>

        </button>

    </form>

</li>

</ul>

<!-- =====================================================
     END SIDEBAR
===================================================== -->

<!-- =====================================================
     CONTENT
===================================================== -->

<div class="content">

<!-- =================================================
     NAVBAR ATAS
================================================== -->

<div
    class="navbar-custom shadow-sm mb-4 d-flex justify-content-between align-items-center"
>


    <!-- JUDUL -->

    <h4 class="mb-0">
        Sistem Informasi Mahasiswa
    </h4>


    <!-- USER INFO -->

    <div>

        <div class="d-flex align-items-center">

            <i class="fas fa-user-circle fa-lg mr-2"></i>


            <strong>
                {{ Auth::user()->name }}
            </strong>


            <span class="badge badge-primary ml-2">

                {{ ucfirst(Auth::user()->role) }}

            </span>

        </div>

    </div>


</div>


<!-- =================================================
     ISI HALAMAN
================================================== -->

@yield('content')

</div>

<!-- =====================================================
     END CONTENT
===================================================== -->

@endif

<!-- =====================================================
     JAVASCRIPT
===================================================== -->

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js">
</script>

</body>

</html>
