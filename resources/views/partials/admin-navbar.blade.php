
<header class="flex items-center gap-3 lg:gap-12">
    <button type="button"
        class="btn btn-icon -ms-2 text-muted lg:hidden"
        data-bs-toggle="offcanvas"
        data-bs-target="#sidebar"
        aria-label="Open navigation">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
            viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M4 5h16" />
            <path d="M4 12h16" />
            <path d="M4 19h16" />
        </svg>
    </button>

    <a href="{{ route('admin.dashboard') }}"
        class="font-brand text-2xl leading-none font-bold tracking-tight text-default no-underline md:hidden">
        Yoane<span class="text-primary">.</span>
    </a>

    <form class="hidden min-w-0 grow md:block" role="search">
        <div class="input-group-icon">
            <input type="search" class="form-control bg-[#fdfdfd]"
                placeholder="Cari..." aria-label="Search">
        </div>
    </form>

    <div class="ms-auto flex shrink-0 items-center gap-3 sm:gap-4 xl:gap-7.5">
        <span class="hidden h-14 w-px bg-highlight xl:block" aria-hidden="true"></span>

        <div class="dropdown">
            <button type="button" class="flex items-center gap-3 text-start"
                data-bs-toggle="dropdown" aria-expanded="false">
                <span class="hidden text-base text-muted xl:inline">
                    Halo, <b class="font-semibold">Admin</b>
                </span>

                <div class="avatar size-10 sm:size-14 flex items-center justify-center rounded-full bg-primary text-white font-bold">
                    A
                </div>
            </button>

            <div class="dropdown-menu dropdown-menu-end">
                <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                    Dashboard
                </a>
                <hr class="dropdown-divider">
                <a class="dropdown-item" href="#">
                    Keluar
                </a>
            </div>
        </div>
    </div>
</header>