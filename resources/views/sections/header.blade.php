@php
use App\Walkers\DropdownWalker;
use App\Walkers\MobileDropdownWalker;

// Przycisk kontaktu w menu — tekst i link wg języka (Polylang).
$isEn = function_exists('pll_current_language') && pll_current_language() === 'en';
$contactPage = get_page_by_path($isEn ? 'contact' : 'kontakt');
$contactUrl = $contactPage ? get_permalink($contactPage) : ($isEn ? '/en/contact/' : '/kontakt/');
$contactLabel = $isEn ? 'Contact' : 'Kontakt';
$openMenuLabel = $isEn ? 'Open main menu' : 'Otwórz menu główne';
@endphp

<header x-data="{ mobileOpen: false }" class="z-50 masthead fixed-top bg-transparent text-white bg-transparent rounded-[40px] border border-white/20 shadow-lg mt-2 mx-4">

	{{-- Szklany efekt WebGL (resources/js/header-glass.js) --}}
	<canvas class="masthead__glass" aria-hidden="true"></canvas>

	<!-- Desktop Header -->
	<div class="items-center justify-between hidden px-12  xl:flex ">
		<a class="brand shrink-0" href="{{ home_url('/') }}">
			@if (is_array($logo) && !empty($logo['url']))
			<img src="{{ $logo['url'] }}" alt="{{ $logo['alt'] ?? ($siteName ?? 'Logo') }}" class="w-auto h-12">
			@elseif (is_string($logo) && !empty($logo))
			<img src="{{ $logo }}" alt="{{ $siteName ?? 'Logo' }}" class="w-auto h-12">
			@else
			<span class="text-xl font-bold">{{ $siteName }}</span>
			@endif
		</a>
		@if (has_nav_menu('primary_navigation'))
		<nav class="ml-6 lg:ml-15 nav-primary w-full" aria-label="{{ wp_get_nav_menu_name('primary_navigation') }}">
			{!! wp_nav_menu([
			'theme_location' => 'primary_navigation',
			'menu_id' => 'menu-menu', // stałe ID — style w variables.scss celują w #menu-menu, a ID z nazwy menu różni się per język
			'menu_class' => 'nav flex gap-x-3 lg:gap-x-6 text-lg font-medium justify-center items-center',
			'container' => false,
			'echo' => false,
			'walker' => new DropdownWalker(),
			]) !!}
		</nav>
		@endif


		<div class="">
			<a href="{{ $contactUrl }}" class="block w-full btn btn-primary">
				{{ $contactLabel }}
			</a>
		</div>
	</div>

	<!-- Mobile Header Bar -->
	<div class="flex items-center justify-between p-4 mobile-menu fixed-top xl:hidden text-white">
		<a class="brand shrink-0" href="{{ home_url('/') }}">
			@if (is_array($logo) && !empty($logo['url']))
			<img src="{{ $logo['url'] }}" alt="{{ $logo['alt'] ?? ($siteName ?? 'Logo') }}" class="w-auto h-12">
			@elseif (is_string($logo) && !empty($logo))
			<img src="{{ $logo }}" alt="{{ $siteName ?? 'Logo' }}" class="w-auto h-12">
			@else
			<span class="text-lg font-bold">{{ $siteName }}</span>
			@endif
		</a>
		<button
			@click.stop="mobileOpen = !mobileOpen"
			class="p-2 primary bg-transparent rounded-md"
			:aria-expanded="mobileOpen"
			aria-controls="mobile-menu-panel">
			<span class="sr-only">{{ $openMenuLabel }}</span>
			<svg x-show="!mobileOpen" class="block w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
				<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
			</svg>
			<svg x-show="mobileOpen" class="block w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" style="display: none;">
				<path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
			</svg>
		</button>
	</div>

	<!-- Mobile Menu Panel — teleport do <body>, bo backdrop-filter/transform na .masthead
	     zamyka position:fixed w obrębie headera (panel nie zajmował całego ekranu). -->
	<template x-teleport="body">
	<div
		id="mobile-menu-panel"
		x-show="mobileOpen"
		@click.away="mobileOpen = false"
		@keydown.escape.window="mobileOpen = false"
		x-transition:enter="transition ease-out duration-200"
		x-transition:enter-start="opacity-0 transform translate-x-full"
		x-transition:enter-end="opacity-100 transform translate-x-0"
		x-transition:leave="transition ease-in duration-150"
		x-transition:leave-start="opacity-100 transform translate-x-0"
		x-transition:leave-end="opacity-0 transform translate-x-full"
		class="mobile-menu fixed top-0 right-0 bottom-0 w-full h-full bg-primary shadow-xl z-[51] overflow-y-auto xl:hidden "
		aria-label="Menu mobilne">
		<div class="p-4 relative z-10">
			<div class="flex items-center justify-between mb-6">
				<span class="">
					<a class="brand shrink-0" href="{{ home_url('/') }}">
						@if (is_array($logo) && !empty($logo['url']))
						<img src="{{ $logo['url'] }}" alt="{{ $logo['alt'] ?? ($siteName ?? 'Logo') }}" class="w-auto h-12">
						@elseif (is_string($logo) && !empty($logo))
						<img src="{{ $logo }}" alt="{{ $siteName ?? 'Logo' }}" class="w-auto h-12">
						@else
						<span class="text-lg font-bold">{{ $siteName }}</span>
						@endif
					</a>
				</span>
				<button
					@click="mobileOpen = false"
					class="p-2 text-white rounded-md">
					<span class="sr-only">Zamknij menu</span>
					<svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
						<path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
					</svg>
				</button>
			</div>

			@if (has_nav_menu('primary_navigation'))
			<nav class="flex flex-col space-y-1 mt-20 !text-white">
				{!! wp_nav_menu([
				'theme_location' => 'primary_navigation',
				'menu_class' => 'nav-mobile flex flex-col space-y-2 !text-white',
				'container' => false,
				'echo' => false,
				'walker' => new MobileDropdownWalker(),
				]) !!}
			</nav>
			@endif

			<div class="mt-8">
				<a href="{{ $contactUrl }}" class="block w-full btn btn-primary">
				{{ $contactLabel }}
			</a>
			</div>
		</div>

	</div>
	</template>
</header>