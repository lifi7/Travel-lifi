<nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur"
    navbar-scroll="true">
    <div class="container-fluid py-1 px-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
                <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Pages</a></li>
                <li class="breadcrumb-item text-sm text-dark active" aria-current="page">{{ $title }}</li>
            </ol>
            <h6 class="font-weight-bolder mb-0">{{ $title }}</h6>
        </nav>
        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">

          <ul class="navbar-nav ms-auto d-flex align-items-center">
            <li class="nav-item dropdown position-relative">
              <a class="nav-link text-body p-0" href="#" id="dropdownNotif" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="far fa-bell text-dua fs-4 cursor-pointer"></i>
                @if ($newOrderCount > 0)
                  <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary text-white">
                    {{ $newOrderCount }}
                  </span>
                @endif
              </a>
        
              <ul class="dropdown-menu dropdown-menu-end px-2 py-3 me-sm-n4 shadow-lg" aria-labelledby="dropdownNotif" style="width: 300px;">
                <li>
                  <h6 class="dropdown-header text-satu">
                    {{ $newOrderCount }} Pesanan Baru
                  </h6>
                </li>
        
                @forelse ($newOrders as $pesanan)
                  <li class="mb-2">
                    <a href="{{ route('transaksis.edit', $pesanan->pesanan_id) }}" class="dropdown-item border-radius-md">
                      <div class="d-flex py-1">
                        <div class="my-auto">
                          <i class="fas fa-shopping-cart text-dua me-3 fs-5"></i>
                        </div>
                        <div class="d-flex flex-column justify-content-center">
                          <h6 class="text-sm font-weight-normal mb-1">
                            <span class="font-weight-bold">{{ $pesanan->user->name ?? 'Guest' }}</span> - ID: {{ $pesanan->pesanan_id }}
                          </h6>
                          <p class="text-xs text-secondary mb-0">
                            <i class="fa fa-clock me-1"></i>
                            {{ $pesanan->created_at->diffForHumans() }}
                          </p>
                        </div>
                      </div>
                    </a>
                  </li>
                @empty
                  <li>
                    <span class="dropdown-item text-satu">Tidak ada pesanan baru</span>
                  </li>
                @endforelse
        
                <li>
                  <a href="{{ route('transaksis.index') }}" class="dropdown-item dropdown-footer text-center text-satu">
                    Lihat Semua Pesanan
                  </a>
                </li>
              </ul>
            </li>
          </ul>
        
        </div>     
    </div>
</nav>