<!DOCTYPE html>
<html lang="en">
	<!--begin::Head-->
	<head>
<base href="../" />
		<title>Layanan - Perpustakaan Ibrahimy</title>
		<meta charset="utf-8" />
		<meta name="description" content="Aplikasi Layanan Perpustakaan Ibrahimy hanya dapat diakses oleh pengelola dan staff yang diberi izin oleh pengelola" />
		<meta name="keywords" content="Aplikasi Layanan Perpustakaan Ibrahimy hanya dapat diakses oleh pengelola dan staff yang diberi izin oleh pengelola" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<meta property="og:locale" content="en_US" />
		<meta property="og:type" content="article" />
		<meta property="og:title" content="Aplikasi Layanan - Perpustakaan Ibrahimy" />

		<link rel="canonical" href="http://preview.keenthemes.comlayouts/light-sidebar.html" />
		<link rel="shortcut icon" href="admin/assets/media/logos/logo perpus icon.png" />
		<!--begin::Fonts(mandatory for all pages)-->
		<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
		<!--end::Fonts-->
		<!--begin::Vendor Stylesheets(used for this page only)-->
		<link href="admin/assets/plugins/custom/fullcalendar/fullcalendar.bundle.css" rel="stylesheet" type="text/css" />
		<link href="admin/assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
		<!--end::Vendor Stylesheets-->
		<!--begin::Global Stylesheets Bundle(mandatory for all pages)-->
		<link href="admin/assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
		<link href="admin/assets/css/style.bundle.css" rel="stylesheet" type="text/css" />
        {{-- <link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/43.2.0/ckeditor5.css" />
        <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script> --}}




		<!--end::Global Stylesheets Bundle-->
		<script>// Frame-busting to prevent site from being loaded within a frame without permission (click-jacking) if (window.top != window.self) { window.top.location.replace(window.self.location.href); }</script>

        <style>
            body  {
                background-image: url("admin/assets/media/svg/bg.svg");
                background-repeat: no-repeat;
                background-attachment: fixed;
                background-position: center;
                background-size: cover;
            }
        </style>

    </head>
	<!--end::Head-->
	<!--begin::Body-->
	<body onload="realtimeClock()" id="kt_app_body" data-kt-app-layout="light-sidebar" data-kt-app-header-fixed="true" data-kt-app-sidebar-enabled="true" data-kt-app-sidebar-fixed="true" data-kt-app-sidebar-hoverable="true" data-kt-app-sidebar-push-header="true" data-kt-app-sidebar-push-toolbar="true" data-kt-app-sidebar-push-footer="true" data-kt-app-toolbar-enabled="true" class="app-default">
		<!--begin::Theme mode setup on page load-->
		<script>var defaultThemeMode = "light"; var themeMode; if ( document.documentElement ) { if ( document.documentElement.hasAttribute("data-bs-theme-mode")) { themeMode = document.documentElement.getAttribute("data-bs-theme-mode"); } else { if ( localStorage.getItem("data-bs-theme") !== null ) { themeMode = localStorage.getItem("data-bs-theme"); } else { themeMode = defaultThemeMode; } } if (themeMode === "system") { themeMode = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light"; } document.documentElement.setAttribute("data-bs-theme", themeMode); }</script>
		<!--end::Theme mode setup on page load-->
		<!--begin::App-->
		<div class="d-flex flex-column flex-root app-root" id="kt_app_root">
			<!--begin::Page-->
			<div class="app-page flex-column flex-column-fluid" id="kt_app_page">
				<!--begin::Header-->
				<div id="kt_app_header" class="app-header" data-kt-sticky="true" data-kt-sticky-activate="{default: true, lg: true}" data-kt-sticky-name="app-header-minimize" data-kt-sticky-offset="{default: '200px', lg: '0'}" data-kt-sticky-animation="true">
					<!--begin::Header container-->
					<div class="app-container container-fluid d-flex align-items-stretch justify-content-between" id="kt_app_header_container">
						<!--begin::Sidebar mobile toggle-->
						<div class="d-flex align-items-center d-lg-none ms-n3 me-1 me-md-2" title="Show sidebar menu">
							<div class="btn btn-icon btn-active-color-primary w-35px h-35px" id="kt_app_sidebar_mobile_toggle">
								<i class="ki-outline ki-abstract-14 fs-2 fs-md-1"></i>
							</div>
						</div>
						<!--end::Sidebar mobile toggle-->
						<!--begin::Mobile logo-->
						<div class="d-flex align-items-center flex-grow-1 flex-lg-grow-0">
							<a href="/admin/home" class="d-lg-none">
								<img alt="Logo" src="admin/assets/media/logos/default-small.svg" class="h-30px" />
							</a>
						</div>
						<!--end::Mobile logo-->
						<!--begin::Header wrapper-->
						<div class="d-flex align-items-stretch justify-content-between flex-lg-grow-1" id="kt_app_header_wrapper">
							<!--begin::Menu wrapper-->
							<div class="app-header-menu app-header-mobile-drawer align-items-stretch" data-kt-drawer="true" data-kt-drawer-name="app-header-menu" data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="250px" data-kt-drawer-direction="end" data-kt-drawer-toggle="#kt_app_header_menu_toggle" data-kt-swapper="true" data-kt-swapper-mode="{default: 'append', lg: 'prepend'}" data-kt-swapper-parent="{default: '#kt_app_body', lg: '#kt_app_header_wrapper'}">
								<!--begin::Menu-->
								<div class="menu menu-rounded menu-column menu-lg-row my-5 my-lg-0 align-items-stretch fw-semibold px-2 px-lg-0" id="kt_app_header_menu" data-kt-menu="true">
									<!--begin:Menu item-->
									<div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="bottom-start" class="menu-item menu-here-bg menu-lg-down-accordion me-0 me-lg-2">
										<!--begin:Menu link-->
										<span class="menu-link">
											<span class="menu-title">Sistem Layanan Perpustakaan Ibrahimy</span>
										</span>
										<!--end:Menu link-->
									</div>
									<!--end:Menu item-->
								</div>
								<!--end::Menu-->
							</div>
							<!--end::Menu wrapper-->
							<!--begin::Navbar-->
							<div class="app-navbar flex-shrink-0">
                                <div class="app-navbar-item ms-1 ms-md-4">
									<!--begin::Menu wrapper-->
                                    @php
                                        $hari = Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y');
                                    @endphp
                                    <span class="badge py-3 px-4 fs-7 badge-light-primary d-none d-md-inline-flex">
										<span class="bullet bullet-dot bg-primary h-6px w-6px animation-blink me-2"></span>
										<label class="">{{ $hari }} - </label>
                                        <label id="clock" class="ms-2"></label>
                                    </span>
									<!--end::Menu wrapper-->
								</div>
								<!--begin::Theme mode-->
								<div class="app-navbar-item ms-1 ms-md-4">
									<!--begin::Menu toggle-->
									<a href="#" class="btn btn-icon btn-custom btn-icon-muted btn-active-light btn-active-color-primary w-35px h-35px" data-kt-menu-trigger="{default:'click', lg: 'hover'}" data-kt-menu-attach="parent" data-kt-menu-placement="bottom-end">
										<i class="ki-outline ki-night-day theme-light-show fs-1"></i>
										<i class="ki-outline ki-moon theme-dark-show fs-1"></i>
									</a>
									<!--begin::Menu toggle-->
									<!--begin::Menu-->
									<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-title-gray-700 menu-icon-gray-500 menu-active-bg menu-state-color fw-semibold py-4 fs-base w-150px" data-kt-menu="true" data-kt-element="theme-mode-menu">
										<!--begin::Menu item-->
										<div class="menu-item px-3 my-0">
											<a href="#" class="menu-link px-3 py-2" data-kt-element="mode" data-kt-value="light">
												<span class="menu-icon" data-kt-element="icon">
													<i class="ki-outline ki-night-day fs-2"></i>
												</span>
												<span class="menu-title">Terang</span>
											</a>
										</div>
										<!--end::Menu item-->
										<!--begin::Menu item-->
										<div class="menu-item px-3 my-0">
											<a href="#" class="menu-link px-3 py-2" data-kt-element="mode" data-kt-value="dark">
												<span class="menu-icon" data-kt-element="icon">
													<i class="ki-outline ki-moon fs-2"></i>
												</span>
												<span class="menu-title">Gelap</span>
											</a>
										</div>
										<!--end::Menu item-->
										<!--begin::Menu item-->
										<div class="menu-item px-3 my-0">
											<a href="#" class="menu-link px-3 py-2" data-kt-element="mode" data-kt-value="system">
												<span class="menu-icon" data-kt-element="icon">
													<i class="ki-outline ki-screen fs-2"></i>
												</span>
												<span class="menu-title">Sistem</span>
											</a>
										</div>
										<!--end::Menu item-->
									</div>
									<!--end::Menu-->
								</div>
								<!--end::Theme mode-->
								<!--begin::User menu-->
								<div class="app-navbar-item ms-1 ms-md-4" id="kt_header_user_menu_toggle">
									<!--begin::Menu wrapper-->
									<div class="cursor-pointer symbol symbol-35px"
										data-kt-menu-trigger="{default: 'click', lg: 'hover'}"
										data-kt-menu-attach="parent"
										data-kt-menu-placement="bottom-end">

										@if (auth()->user()->foto)
											<img src="{{ asset('storage/foto/' . auth()->user()->foto) }}"
												class="rounded-3"
												alt="user" />
										@else
											@php
												$inisial = collect(explode(' ', auth()->user()->name))
															->map(fn($word) => strtoupper(substr($word, 0, 1)))
															->take(2)
															->implode('');
											@endphp

											<div class="symbol-label fs-6 fw-bold bg-light-primary text-primary rounded-3">
												{{ $inisial }}
											</div>
										@endif

									</div>
									<!--begin::User account menu-->
									<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg menu-state-color fw-semibold py-4 fs-6 w-275px" data-kt-menu="true">
										<!--begin::Menu item-->
										<div class="menu-item px-3">
											<div class="menu-content d-flex align-items-center px-3">
												@php
													$user = auth()->user();

													// ambil inisial (contoh: Ahmad Zeinuri → AZ)
													$nameParts = explode(' ', $user->name);
													$initials = strtoupper(
														substr($nameParts[0], 0, 1) .
														(isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : '')
													);
												@endphp

												<div class="symbol symbol-50px me-5">
													@if($user->foto)
														<img alt="Foto" src="{{ asset('storage/foto/' . $user->foto) }}" />
													@else
														<div class="symbol-label bg-light-primary text-primary fw-bold fs-3">
															{{ $initials }}
														</div>
													@endif
												</div>

												<div class="d-flex flex-column">
													<div class="fw-bold d-flex align-items-center fs-5">
														{{ $user->name }}
														<span class="badge badge-light-success fw-bold fs-8 px-2 py-1 ms-2">Aktif</span>
													</div>
													<a href="#" class="fw-semibold text-muted text-hover-primary fs-7">
														{{ $user->idstaf }}
													</a>
												</div>
											</div>
										</div>
										<!--end::Menu item-->
										<!--begin::Menu separator-->
										<div class="separator my-2"></div>
										<!--end::Menu separator-->
										<!--begin::Menu item-->
										<div class="menu-item px-5">
											<a href="#" class="menu-link px-5">Profil</a>
										</div>
										<!--end::Menu item-->

										<!--begin::Menu item-->
										<div class="menu-item px-5">
											<a href="{{ route('logout') }}" class="menu-link px-5">Keluar</a>
										</div>
										<!--end::Menu item-->
									</div>
									<!--end::User account menu-->
									<!--end::Menu wrapper-->
								</div>
								<!--end::User menu-->
								<!--begin::Header menu toggle-->
								<div class="app-navbar-item d-lg-none ms-2 me-n2" title="Show header menu">
									<div class="btn btn-flex btn-icon btn-active-color-primary w-30px h-30px" id="kt_app_header_menu_toggle">
										<i class="ki-outline ki-element-4 fs-1"></i>
									</div>
								</div>
								<!--end::Header menu toggle-->
								<!--begin::Aside toggle-->
								<!--end::Header menu toggle-->
							</div>
							<!--end::Navbar-->
						</div>
						<!--end::Header wrapper-->
					</div>
					<!--end::Header container-->
				</div>
				<!--end::Header-->
				<!--begin::Wrapper-->
				<div class="app-wrapper flex-column flex-row-fluid" id="kt_app_wrapper">
					<!--begin::Sidebar-->
					<div id="kt_app_sidebar" class="app-sidebar flex-column" data-kt-drawer="true" data-kt-drawer-name="app-sidebar" data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="225px" data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_app_sidebar_mobile_toggle">
						<!--begin::Logo-->
						<div class="app-sidebar-logo px-6" id="kt_app_sidebar_logo">
							<!--begin::Logo image-->
							<a href="index.html">
								<img alt="Logo" src="admin/assets/media/logos/default.svg" class="h-35px app-sidebar-logo-default theme-light-show" />
								<img alt="Logo" src="admin/assets/media/logos/default-dark.svg" class="h-35px app-sidebar-logo-default theme-dark-show" />
								<img alt="Logo" src="admin/assets/media/logos/default-small.svg" class="h-35px app-sidebar-logo-minimize" />
							</a>
							<!--end::Logo image-->
							<!--begin::Sidebar toggle-->
							<!--begin::Minimized sidebar setup:
            if (isset($_COOKIE["sidebar_minimize_state"]) && $_COOKIE["sidebar_minimize_state"] === "on") {
                1. "src/js/layout/sidebar.js" adds "sidebar_minimize_state" cookie value to save the sidebar minimize state.
                2. Set data-kt-app-sidebar-minimize="on" attribute for body tag.
                3. Set data-kt-toggle-state="active" attribute to the toggle element with "kt_app_sidebar_toggle" id.
                4. Add "active" class to to sidebar toggle element with "kt_app_sidebar_toggle" id.
            }
        -->
							<div id="kt_app_sidebar_toggle" class="app-sidebar-toggle btn btn-icon btn-shadow btn-sm btn-color-muted btn-active-color-primary h-30px w-30px position-absolute top-50 start-100 translate-middle rotate" data-kt-toggle="true" data-kt-toggle-state="active" data-kt-toggle-target="body" data-kt-toggle-name="app-sidebar-minimize">
								<i class="ki-outline ki-black-left-line fs-3 rotate-180"></i>
							</div>
							<!--end::Sidebar toggle-->
						</div>
						<!--end::Logo-->
						<!--begin::sidebar menu-->
						<div class="app-sidebar-menu overflow-hidden flex-column-fluid">
							<!--begin::Menu wrapper-->
							<div id="kt_app_sidebar_menu_wrapper" class="app-sidebar-wrapper">
								<!--begin::Scroll wrapper-->
								<div id="kt_app_sidebar_menu_scroll" class="scroll-y my-5 mx-3" data-kt-scroll="true" data-kt-scroll-activate="true" data-kt-scroll-height="auto" data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer" data-kt-scroll-wrappers="#kt_app_sidebar_menu" data-kt-scroll-offset="5px" data-kt-scroll-save-state="true">
									<!--begin::Menu-->
									<div class="menu menu-column menu-rounded menu-sub-indention fw-semibold fs-6" id="#kt_app_sidebar_menu" data-kt-menu="true" data-kt-menu-expand="false">
										<!--begin:Menu item-->
										<div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                            <a class="menu-link {{ request()->is('admin/home') ? 'active' : ''}}" href="admin/home">
                                                <span class="menu-icon">
													<i class="ki-outline ki-home fs-2"></i>
												</span>
												<span class="menu-title">Beranda</span>
											</a>
										</div>
										<!--end:Menu item-->
                                        <!--begin:Menu item-->
										<div class="menu-item pt-5">
											<!--begin:Menu content-->
											<div class="menu-content">
												<span class="menu-heading fw-bold text-uppercase fs-7">Aplikasi</span>
											</div>
											<!--end:Menu content-->
										</div>
										@php

                                            //belum kartu
                                            $belumKartu = \App\Models\Layanan\Layanan_kartu::where(function ($q) {
                                                $q->where('ket', '!=', 'Selesai')
                                                ->orWhereNull('ket');
                                            })->count();

                                            //Belum plagiasi
                                            // Tugas Akhir
                                            $belumPlagiasiTA = \App\Models\Layanan\Layanan_plagiasi::with('riwayatPlagiasi')
                                                ->get()
                                                ->filter(function ($item) {
                                                    return $item->riwayatPlagiasi->count() < $item->update_count;
                                                })
                                                ->count();

                                            // Non Tugas Akhir
                                            $belumPlagiasiNonTA = \App\Models\Layanan\Layanan_plagiasinonta::whereNull('persentase')
                                                ->count();

                                            // Total
                                            $belumPlagiasi = $belumPlagiasiTA + $belumPlagiasiNonTA;


                                            //belum bebas pustaka
                                            $belumBebasPustaka = \App\Models\Layanan\Layanan_plagiasi::where('ket', 'Permohonan Terkirim')->count();


											$layananMenuItems = [
												[
													'icon' => 'ki-outline ki-cheque',
													'permission' => ['kasir produk-lihat', 'kasir transaksi-lihat', 'kasir transaksi-laporan'],
													'route' => ['admin/kasir-produk', 'admin/kasir-transaksi', 'admin/kasir-laporan'],
													'title' => 'Kasir',
													'sub' => [
														[
															'permission' => 'kasir transaksi-lihat',
															'route' => 'admin/kasir-transaksi',
															'title' => 'Transaksi'
														],
														[
															'permission' => 'kasir transaksi-laporan',
															'route' => 'admin/kasir-laporan',
															'title' => 'Laporan'
														],
														[
															'permission' => 'kasir produk-lihat',
															'route' => 'admin/kasir-produk',
															'title' => 'Produk'
														],
													],
												],

                                                [
													'icon' => 'ki-outline ki-credit-cart',
													'permission' => ['layanan kartu-lihat', 'layanan kartu-putra', 'layanan kartu-putri'],
													'route' => ['admin/layanan-kartu', 'admin/layanan-kartu?jk=Putra', 'admin/layanan-kartu?jk=Putri'],
													'title' => 'Kartu Anggota',
													'sub' => [
														['permission' => 'layanan kartu-lihat', 'route' => 'admin/layanan-kartu', 'title' => 'Semua'],
														['permission' => 'layanan kartu-putra', 'route' => 'admin/layanan-kartu?jk=Putra', 'title' => 'Putra'],
														['permission' => 'layanan kartu-putri', 'route' => 'admin/layanan-kartu?jk=Putri', 'title' => 'Putri'],
													],
												],

												[
													'icon' => 'ki-outline ki-shield-tick',
													'permission' => 'layanan cekplagiasi-lihat',
													'route' => ['admin/layanan-cekplagiasi', 'admin/layanan-plagiasi'],
													'title' => 'Cek Plagiasi',
													'sub' => [
														['permission' => 'layanan cekplagiasi-lihat', 'route' => 'admin/layanan-cekplagiasi', 'title' => 'Tugas Akhir'],
														['permission' => 'layanan cekplagiasi-lihat', 'route' => 'admin/layanan-plagiasi', 'title' => 'Non-Tugas Akhir'],
													],
												],
												[
													'icon' => 'ki-outline ki-document',
													'permission' => ['layanan bebas pustaka-lihat', 'layanan bebas pustaka-angkatan 2020'],
													'route' => ['admin/layanan-bebaspustaka', 'admin/layanan-ketbebaspustaka'],
													'title' => 'Bebas Pustaka',
													'sub' => [
														['permission' => 'layanan bebas pustaka-lihat', 'route' => 'admin/layanan-ketbebaspustaka', 'title' => 'Lulusan 2025+'],
														['permission' => 'layanan bebas pustaka-angkatan 2020', 'route' => 'admin/layanan-bebaspustaka', 'title' => 'Lulusan 2024'],
													],
												],


												[
													'icon' => 'ki-outline ki-book',
													'permission' => ['skripsi-lihat'],
													'route' => ['admin/layanan-skripsi', 'admin/skripsi'],
													'title' => 'Skripsi',
													'sub' => [
														['permission' => 'skripsi-lihat', 'route' => 'admin/layanan-skripsi', 'title' => 'Lulusan 2025+'],
														['permission' => 'skripsi-lihat', 'route' => 'admin/skripsi', 'title' => 'Lulusan 2024-'],
													],
												],
											];
										@endphp

										{{-- MENU LAYANAN --}}
										@foreach($layananMenuItems as $item)
											@if(hasPermission($item['permission']))
												@php
													$isActiveParent = isActive($item['route']);
												@endphp

												<div data-kt-menu-trigger="click" class="menu-item menu-accordion {{ $isActiveParent ? 'here show' : '' }}">

													{{-- PARENT --}}
                                                    <span class="menu-link">
                                                        <span class="menu-icon">
                                                            <i class="{{ $item['icon'] }} fs-2"></i>
                                                        </span>

                                                        <div class="d-flex align-items-center justify-content-between w-100">
                                                            <span class="menu-title">{{ $item['title'] }}</span>

                                                            <div class="d-flex align-items-center gap-2">

                                                                {{-- Badge Kartu Anggota --}}
                                                                @if($item['title'] == 'Kartu Anggota' && $belumKartu > 0)
                                                                    <span class="badge badge-light-danger">
                                                                        {{ $belumKartu }}
                                                                    </span>
                                                                @endif

                                                                {{-- Badge Cek Plagiasi --}}
                                                                @if($item['title'] == 'Cek Plagiasi' && $belumPlagiasi > 0)
                                                                    <span class="badge badge-light-danger">
                                                                        {{ $belumPlagiasi }}
                                                                    </span>
                                                                @endif

                                                                {{-- Badge Bebas Pustaka --}}
                                                                @if($item['title'] == 'Bebas Pustaka' && $belumBebasPustaka > 0)
                                                                    <span class="badge badge-light-danger">
                                                                        {{ $belumBebasPustaka }}
                                                                    </span>
                                                                @endif



                                                            </div>
                                                        </div>

                                                        <span class="menu-arrow"></span>
                                                    </span>

													{{-- SUB MENU --}}
													<div class="menu-sub menu-sub-accordion">
														@foreach($item['sub'] as $sub)
															@if(hasPermission($sub['permission']))
																<div class="menu-item">
																	<a href="/{{ $sub['route'] }}"
																	class="menu-link {{ request()->fullUrlIs(url($sub['route'])) ? 'active' : '' }}">

																		<span class="menu-bullet">
																			<span class="bullet bullet-dot"></span>
																		</span>
																		<span class="menu-title">{{ $sub['title'] }}</span>
																	</a>
																</div>
															@endif
														@endforeach
													</div>

												</div>
											@endif
										@endforeach


										<!--end:Menu item-->

                                        <!--begin:Menu item-->
										<div class="menu-item pt-5">
											<!--begin:Menu content-->
											<div class="menu-content">
												<span class="menu-heading fw-bold text-uppercase fs-7">Sistem</span>
											</div>
											<!--end:Menu content-->
										</div>
										<!--end:Menu item-->
                                        @if(auth()->user()->hasPermissionTo('dosen-lihat') || auth()->user()->hasPermissionTo('mahasiswa-lihat') || auth()->user()->hasPermissionTo('program studi-lihat'))
                                        <!--begin:Menu item-->
                                        @if(request()->is('admin/dosen') || request()->is('admin/mahasiswa') || request()->is('admin/prodi'))
										<div data-kt-menu-trigger="click" class="menu-item here show menu-accordion">
                                        @else
										<div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                        @endif
											<!--begin:Menu link-->
											<span class="menu-link">
												<span class="menu-icon">
													<i class="ki-outline ki-teacher fs-2"></i>
												</span>
												<span class="menu-title">Universitas</span>
												<span class="menu-arrow"></span>
											</span>
											<!--end:Menu link-->
											<!--begin:Menu sub-->
											<div class="menu-sub menu-sub-accordion">
												<!--begin:Menu item-->
                                                @if(auth()->user()->hasPermissionTo('dosen-lihat'))
												<div class="menu-item">
													<!--begin:Menu link-->
													<a class="menu-link {{ request()->is('admin/dosen') ? 'active' : ''}}" href="admin/dosen">
														<span class="menu-bullet">
															<span class="bullet bullet-dot"></span>
														</span>
														<span class="menu-title">Data Dosen</span>
													</a>
													<!--end:Menu link-->
												</div>
                                                @endif
												<!--end:Menu item-->
												<!--begin:Menu item-->
                                                @if(auth()->user()->hasPermissionTo('mahasiswa-lihat'))
												<div class="menu-item">
													<!--begin:Menu link-->
													<a class="menu-link {{ request()->is('admin/mahasiswa') ? 'active' : ''}}" href="admin/mahasiswa">
														<span class="menu-bullet">
															<span class="bullet bullet-dot"></span>
														</span>
														<span class="menu-title">Data Mahasiswa</span>
													</a>
													<!--end:Menu link-->
												</div>
                                                @endif
                                                @if(auth()->user()->hasPermissionTo('program studi-lihat'))
												<div class="menu-item">
													<!--begin:Menu link-->
													<a class="menu-link {{ request()->is('admin/prodi') ? 'active' : ''}}" href="admin/prodi">
														<span class="menu-bullet">
															<span class="bullet bullet-dot"></span>
														</span>
														<span class="menu-title">Data Prodi</span>
													</a>
													<!--end:Menu link-->
												</div>
                                                @endif
												<!--end:Menu item-->
											</div>
											<!--end:Menu sub-->
										</div>
                                        @endif
                                        @if(auth()->user()->hasPermissionTo('pengguna-lihat') || auth()->user()->hasPermissionTo('akses pengguna-lihat'))
                                        <!--begin:Menu item-->
                                        @if(request()->is('admin/pengguna') || request()->is('admin/pengguna-akses'))
										<div data-kt-menu-trigger="click" class="menu-item here show menu-accordion">
                                        @else
										<div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                        @endif
											<!--begin:Menu link-->
											<span class="menu-link">
												<span class="menu-icon">
													<i class="ki-outline ki-address-book fs-2"></i>
												</span>
												<span class="menu-title">Pengguna</span>
												<span class="menu-arrow"></span>
											</span>
											<!--end:Menu link-->
											<!--begin:Menu sub-->
											<div class="menu-sub menu-sub-accordion">
												<!--begin:Menu item-->
                                                @if(auth()->user()->hasPermissionTo('pengguna-lihat'))
												<div class="menu-item">
													<!--begin:Menu link-->
													<a class="menu-link {{ request()->is('admin/pengguna') ? 'active' : ''}}" href="admin/pengguna">
														<span class="menu-bullet">
															<span class="bullet bullet-dot"></span>
														</span>
														<span class="menu-title">Data Pengguna</span>
													</a>
													<!--end:Menu link-->
												</div>
                                                @endif
												<!--end:Menu item-->
												<!--begin:Menu item-->
                                                @if(auth()->user()->hasPermissionTo('akses pengguna-lihat'))
												<div class="menu-item">
													<!--begin:Menu link-->
													<a class="menu-link {{ request()->is('admin/pengguna-akses') ? 'active' : ''}}" href="admin/pengguna-akses">
														<span class="menu-bullet">
															<span class="bullet bullet-dot"></span>
														</span>
														<span class="menu-title">Akses</span>
													</a>
													<!--end:Menu link-->
												</div>
                                                @endif
												<!--end:Menu item-->
											</div>
											<!--end:Menu sub-->
										</div>
                                        @endif

										<!--end:Menu item-->
									</div>
									<!--end::Menu-->
								</div>
								<!--end::Scroll wrapper-->
							</div>
							<!--end::Menu wrapper-->
						</div>
						<!--end::sidebar menu-->
						<!--begin::Footer-->

						<!--end::Footer-->
					</div>
					<!--end::Sidebar-->
					<!--begin::Main-->

					@if (config('app.debug'))
						<div class="maintenance-alert text-center text-white px-4 py-3">
							⚠️ Sistem sedang dalam masa perbaikan (maintenance). Beberapa fitur mungkin tidak berjalan dengan normal.
						</div>
					@endif

					<style>
						.maintenance-alert {
							background-color: #f59e0b; /* Amber */
							animation: pulse 1.5s ease-in-out infinite;
							font-weight: bold;
							position: relative;
							z-index: 9999;
						}

						@keyframes pulse {
							0%, 100% {
								opacity: 1;
							}
							50% {
								opacity: 0.6;
							}
						}
					</style>

					@yield('admin-konten')
					<!--end:::Main-->
				</div>
				<!--end::Wrapper-->
			</div>
			<!--end::Page-->
		</div>
		<!--end::App-->
        @if (session('success'))
        <script>
            Swal.fire({
                title: 'Alhamdulillah!',
                text: '{{ session('success') }}',
                icon: 'success',
                confirmButtonText: 'OK',
                customClass: {
                    confirmButton: 'btn btn-primary'
                },
                buttonsStyling: false
            });
        </script>
        @endif
        @if (session('error'))
        <script>
            Swal.fire({
                title: 'Astaghfirullah!',
                text: '{{ session('error') }}',
                icon: 'error',
                confirmButtonText: 'OK',
                customClass: {
                    confirmButton: 'btn btn-danger'
                },
                buttonsStyling: false
            });
        </script>
        @endif
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                document.querySelectorAll('.delete-button').forEach(function (button) {
                    button.addEventListener('click', function (e) {
                        e.preventDefault();
                        const url = this.getAttribute('href'); // Ambil URL dari atribut href

                        Swal.fire({
                            title: 'Apakah Anda yakin?',
                            text: "Data ini akan dihapus dan tidak dapat dikembalikan!",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonText: 'Ya, hapus!',
                            cancelButtonText: 'Batal',
                            customClass: {
                                confirmButton: 'btn btn-danger', // Gaya tombol
                                cancelButton: 'btn btn-secondary'
                            },
                            buttonsStyling: false
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Redirect ke URL untuk menghapus data
                                window.location.href = url;
                            }
                        });
                    });
                });
            });
        </script>

		<!--begin::Javascript-->
		<script>var hostUrl = "admin/assets/";</script>
		<!--begin::Global Javascript Bundle(mandatory for all pages)-->
		<script src="admin/assets/plugins/global/plugins.bundle.js"></script>
		<script src="admin/assets/js/scripts.bundle.js"></script>
		<!--end::Global Javascript Bundle-->
		<!--begin::Vendors Javascript(used for this page only)-->
		<script src="admin/assets/plugins/custom/fullcalendar/fullcalendar.bundle.js"></script>
		<script src="https://cdn.amcharts.com/lib/5/index.js"></script>
		<script src="https://cdn.amcharts.com/lib/5/xy.js"></script>
		<script src="https://cdn.amcharts.com/lib/5/percent.js"></script>
		<script src="https://cdn.amcharts.com/lib/5/radar.js"></script>
		<script src="https://cdn.amcharts.com/lib/5/themes/Animated.js"></script>
		<script src="https://cdn.amcharts.com/lib/5/map.js"></script>
		<script src="https://cdn.amcharts.com/lib/5/geodata/worldLow.js"></script>
		<script src="https://cdn.amcharts.com/lib/5/geodata/continentsLow.js"></script>
		<script src="https://cdn.amcharts.com/lib/5/geodata/usaLow.js"></script>
		<script src="https://cdn.amcharts.com/lib/5/geodata/worldTimeZonesLow.js"></script>
		<script src="https://cdn.amcharts.com/lib/5/geodata/worldTimeZoneAreasLow.js"></script>
		<script src="admin/assets/plugins/custom/datatables/datatables.bundle.js"></script>
        <script src="admin/assets/plugins/custom/ckeditor/ckeditor-classic.bundle.js"></script>
		<!--end::Vendors Javascript-->
		<!--begin::Custom Javascript(used for this page only)-->
		<script src="{{ asset('admin/assets/js/jam.js') }}"></script>
		<script src="{{ asset('admin/assets/js/custom/widgets.js') }}"></script>
		<script src="{{ asset('admin/assets/js/custom/widgets.js') }}"></script>
		<script src="{{ asset('admin/assets/js/custom/apps/chat/chat.js') }}"></script>
		<script src="{{ asset('admin/assets/js/custom/utilities/modals/upgrade-plan.js') }}"></script>
		<script src="{{ asset('admin/assets/js/custom/utilities/modals/create-app.js') }}"></script>
		<script src="{{ asset('admin/assets/js/custom/utilities/modals/users-search.js') }}"></script>
		<!--end::Custom Javascript-->
		<!--end::Javascript-->
	</body>
	<!--end::Body-->
</html>
