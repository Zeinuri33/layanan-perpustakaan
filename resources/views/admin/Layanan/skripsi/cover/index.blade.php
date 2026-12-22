@extends('layout.sidebarnavbar')
@section('admin-konten')

<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
            <!--begin::Toolbar container-->
            <div id="kt_app_toolbar_container" class="app-container container-fluid d-flex flex-stack">
                <!--begin::Page title-->
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <!--begin::Title-->
                    <h1 class="page-heading d-flex text-gray-900 fw-bold fs-3 flex-column justify-content-center my-0">Cetak Cover Skripsi</h1>
                    <!--end::Title-->
                    <!--begin::Breadcrumb-->
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted">
                            <a href="admin/home" class="text-muted text-hover-primary">Beranda</a>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-500 w-5px h-2px"></span>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted">Skripsi</li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-500 w-5px h-2px"></span>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted">Cetak Cover Skripsi</li>
                        <!--end::Item-->
                    </ul>
                    <!--end::Breadcrumb-->
                </div>
                <!--end::Page title-->
            </div>
            <!--end::Toolbar container-->
        </div>

        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container container-xxl">
                @if (session('error'))
                    <div class="alert alert-danger mb-5">{{ session('error') }}</div>
                @endif

                <!--begin::Card-->
                <div class="card">
                    <!--begin::Card header-->
                    <div class="card-header border-0 pt-6">
                        <div class="w-100">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-5">
                                <!--begin::Card title-->
                                <div class="d-flex align-items-center gap-3 flex-wrap">
                                    <!-- Search -->
                                    <div class="d-flex align-items-center position-relative my-1">
                                        <i class="ki-outline ki-magnifier fs-3 position-absolute ms-4"></i>
                                        <input
                                            type="text"
                                            id="searchInput"
                                            value="{{ request('search') }}"
                                            class="form-control w-250px ps-12"
                                            placeholder="Cari mahasiswa / NIM / judul"
                                        />
                                    </div>

                                    <!-- Tombol Filter -->
                                    <button
                                        type="button"
                                        class="btn btn-secondary"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#filterSection"
                                    >
                                        <i class="ki-outline ki-filter fs-2"></i>
                                        Filter
                                    </button>

                                    <!-- Tombol Search -->
                                    <button type="button" id="btnSearch" class="btn btn-light-primary">
                                        <i class="ki-outline ki-magnifier fs-2"></i>
                                        Search
                                    </button>

                                    <!-- Reset -->
                                    <button type="button" id="btnReset" class="btn btn-light">
                                        Reset
                                    </button>
                                </div>
                                <!--end::Card title-->

                                <!--begin::Card toolbar-->
                                <div class="card-toolbar d-flex gap-3 flex-wrap">
                                    <button type="button" class="btn btn-light-success" data-bs-toggle="modal" data-bs-target="#kt_modal_panduan_cover">
                                        <i class="ki-outline ki-information-5 fs-2"></i>
                                        Panduan Cetak
                                    </button>
                                    <a href="{{ route('skripsi.cover.export-all', request()->only(['search', 'prodi', 'lulusan'])) }}" class="btn btn-success">
                                        <i class="ki-outline ki-file-down fs-2"></i>
                                        Export Semua Cover
                                    </a>
                                </div>
                                <!--end::Card toolbar-->
                            </div>

                            <!--begin::Filter Section-->
                            <div class="collapse mt-6 {{ request('prodi') || request('lulusan') ? 'show' : '' }}" id="filterSection">
                                <div class="card">
                                    <div class="card-body d-flex gap-5 flex-wrap align-items-end">
                                        <!-- Filter Prodi -->
                                        <div class="w-250px">
                                            <label class="form-label fw-semibold">Program Studi</label>
                                            <select id="filterProdi" class="form-select" data-control="select2" data-placeholder="Filter Prodi">
                                                <option value="">Semua Prodi</option>
                                                @foreach ($prodi as $item)
                                                    <option value="{{ $item->id }}" {{ request('prodi') == $item->id ? 'selected' : '' }}>
                                                        {{ $item->prodi }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <!-- Filter Lulusan -->
                                        <div class="w-200px">
                                            <label class="form-label fw-semibold">Tahun Lulusan</label>
                                            <select id="filterLulusan" class="form-select" data-control="select2" data-placeholder="Filter Tahun">
                                                <option value="">Semua Tahun</option>
                                                @for ($tahun = $tahunSekarang; $tahun >= $tahunSekarang - 10; $tahun--)
                                                    <option value="{{ $tahun }}" {{ request('lulusan') == $tahun ? 'selected' : '' }}>
                                                        {{ $tahun }}
                                                    </option>
                                                @endfor
                                            </select>
                                        </div>

                                        <!-- Tombol Terapkan -->
                                        <div>
                                            <button type="button" id="btnFilter" class="btn btn-primary">
                                                <i class="ki-outline ki-filter fs-2"></i>
                                                Terapkan
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--end::Filter Section-->
                        </div>
                    </div>
                    <!--end::Card header-->

                    <!--begin::Card body-->
                    <div class="card-body py-4">
                        <!--begin::Table-->
                        <div class="table-responsive">
                            <table class="table align-middle table-striped fs-6 gy-5" id="kt_ecommerce_products_table">
                                <thead class="fw-bold fs-5 bg-success">
                                    <tr class="text-start text-white fw-bold fs-7 text-uppercase gs-0">
                                        <th class="rounded-start ps-5 min-w-100px">Lulusan</th>
                                        <th class="min-w-250px">Judul TA</th>
                                        <th class="min-w-180px">Pengarang</th>
                                        <th class="text-center min-w-150px">Prodi</th>
                                        <th class="text-center min-w-100px">Sumber</th>
                                        <th class="text-end rounded-end pe-5 min-w-200px">Opsi</th>
                                    </tr>
                                </thead>

                                <tbody class="text-gray-600 fw-semibold">
                                    @forelse ($covers as $item)
                                        <tr>
                                            {{-- Lulusan --}}
                                            <td class="ps-5">
                                                <span class="badge py-3 px-4 badge-light-success fs-7">
                                                    {{ $item['lulusan'] }}
                                                </span>
                                            </td>

                                            {{-- Judul --}}
                                            <td style="max-width: 320px;">
                                                <div
                                                    style="
                                                        display: -webkit-box;
                                                        -webkit-line-clamp: 2;
                                                        -webkit-box-orient: vertical;
                                                        overflow: hidden;
                                                        text-overflow: ellipsis;
                                                        word-break: break-word;
                                                        line-height: 1.5em;
                                                        max-height: 3em;
                                                    "
                                                    title="{{ $item['judul'] }}"
                                                >
                                                    {{ $item['judul'] }}
                                                </div>
                                            </td>

                                            {{-- Pengarang --}}
                                            <td>
                                                <div class="text-gray-900 fw-bold mb-1 fs-6">{{ $item['pengarang'] }}</div>
                                                <span class="text-muted fw-semibold d-block fs-7">{{ $item['nim'] }}</span>
                                            </td>

                                            {{-- Prodi --}}
                                            <td class="text-center">
                                                <div class="fw-semibold text-gray-800">{{ $item['prodi'] }}</div>
                                                <span class="text-muted fs-7">{{ $item['fakultas'] }}</span>
                                            </td>

                                            {{-- Sumber --}}
                                            <td class="text-center">
                                                @if ($item['source'] === 'plagiasi')
                                                    <span class="badge py-3 px-4 badge-light-info fs-7">Plagiasi</span>
                                                @else
                                                    <span class="badge py-3 px-4 badge-light-primary fs-7">Skripsi</span>
                                                @endif
                                            </td>

                                            {{-- Opsi --}}
                                            <td class="text-end pe-5">
                                                <div class="d-flex justify-content-end gap-2">
                                                    <a
                                                        href="{{ route('skripsi.cover.preview', ['source' => $item['source'], 'id' => $item['id']]) }}"
                                                        target="_blank"
                                                        class="btn btn-sm btn-light-primary"
                                                    >
                                                        <i class="ki-outline ki-eye fs-4"></i>
                                                        Preview
                                                    </a>
                                                    <a
                                                        href="{{ route('skripsi.cover.pdf', ['source' => $item['source'], 'id' => $item['id']]) }}"
                                                        class="btn btn-sm btn-success"
                                                    >
                                                        <i class="ki-outline ki-file-down fs-4"></i>
                                                        Export PDF
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-10">
                                                Belum ada data skripsi yang bisa dicetak covernya.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <!--end::Table-->

                        {{-- Pagination --}}
                        @if ($covers->hasPages())
                            <div class="d-flex flex-stack flex-wrap py-5 px-4">
                                <div class="fs-6 fw-semibold text-gray-700">
                                    Menampilkan
                                    {{ $covers->firstItem() }} –
                                    {{ $covers->lastItem() }}
                                    dari {{ $covers->total() }} data
                                </div>
                                <div>
                                    {{ $covers->links('pagination::bootstrap-5') }}
                                </div>
                            </div>
                        @endif
                    </div>
                    <!--end::Card body-->
                </div>
                <!--end::Card-->
            </div>
        </div>
    </div>
</div>

<!--begin::Modal Panduan Cetak-->
<div class="modal fade" id="kt_modal_panduan_cover" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title fw-bold">Panduan Cetak Cover Skripsi</h3>
                <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                    <i class="ki-outline ki-cross fs-1"></i>
                </div>
            </div>
            <div class="modal-body">
                <p class="text-gray-700 fw-semibold mb-4">
                    Setiap file PDF cover berisi 3 halaman yang siap dicetak untuk jilid hard cover:
                </p>
                <ol class="text-gray-700 fw-semibold fs-6 ps-5 mb-4">
                    <li class="mb-2"><strong>Halaman 1 - Cover Depan</strong> (A4 portrait) berisi judul, tulisan SKRIPSI, logo Universitas Ibrahimy di tengah cover, nama, NPM, serta bagian bawah berurutan: program studi, fakultas, universitas, alamat, dan tahun lulusan.</li>
                    <li class="mb-2"><strong>Halaman 2 – Cover Pinggir / Punggung Buku</strong> (30 mm × 297 mm) berisi nama di bagian atas, NPM di bagian tengah, dan tahun lulusan di bagian bawah.</li>
                    <li class="mb-2"><strong>Halaman 3 – Cover Belakang</strong> (A4 portrait) dibiarkan kosong.</li>
                </ol>
                <div class="notice d-flex bg-light-warning rounded border-warning border border-dashed p-4">
                    <i class="ki-outline ki-information-5 fs-2tx text-warning me-4"></i>
                    <div class="fs-6 text-gray-700 fw-semibold">
                        Seluruh tulisan cover berwarna hitam dengan latar putih. Cetak sesuai ukuran halaman (actual size / 100%) agar proporsi cover pinggir tetap tepat.
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<!--end::Modal Panduan Cetak-->

<script src="admin/assets/plugins/global/plugins.bundle.js"></script>
<script src="admin/assets/js/scripts.bundle.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById('searchInput');
    const filterProdi = document.getElementById('filterProdi');
    const filterLulusan = document.getElementById('filterLulusan');
    const btnSearch = document.getElementById('btnSearch');
    const btnFilter = document.getElementById('btnFilter');
    const btnReset = document.getElementById('btnReset');

    function applyFilter() {
        const url = new URL(window.location.href);

        const search = searchInput.value.trim();
        const prodi = filterProdi.value;
        const lulusan = filterLulusan.value;

        if (search !== '') {
            url.searchParams.set('search', search);
        } else {
            url.searchParams.delete('search');
        }

        if (prodi !== '') {
            url.searchParams.set('prodi', prodi);
        } else {
            url.searchParams.delete('prodi');
        }

        if (lulusan !== '') {
            url.searchParams.set('lulusan', lulusan);
        } else {
            url.searchParams.delete('lulusan');
        }

        url.searchParams.delete('page');

        window.location.href = url.toString();
    }

    btnSearch.addEventListener('click', applyFilter);
    btnFilter.addEventListener('click', applyFilter);

    searchInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            applyFilter();
        }
    });

    btnReset.addEventListener('click', function () {
        window.location.href = window.location.pathname;
    });
});
</script>

@include('layout.footer')

@endsection
