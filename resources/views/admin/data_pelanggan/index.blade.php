@extends('components._app')
@section('content')
  <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
    <!-- Navbar -->
    <x-navbar title="Data Pelanggan"/>
    <!-- End Navbar -->
    <div class="container-fluid py-4">
      <div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-body px-0 pt-0 pb-2">
              <div class="table-responsive p-0">
                <table class="table align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Foto</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Nama</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Email</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">No Telp</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Alamat</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse ($users as $user)
                    <tr>
                      <td class="text-center">
                        <div class="d-flex justify-content-center align-items-center">
                            <img src="{{$user->img ? asset('storage/' . $user->img) : asset('assets/img/profile.jpg') }}"  class="avatar avatar-sm" alt="foto-armada">
                        </div>
                    </td>  
                      <td class="text-center">
                        <h6 class="mb-0 text-sm">{{ $user->name }}</h6>
                      </td>
                      <td class="text-center">
                        <p class="text-xs text-secondary mb-0">{{ $user->email }}</p>
                      </td>
                      <td class="text-center">
                        <p class="text-xs text-secondary mb-0">{{ $user->phone }}</p>
                      </td>
                      <td class="text-center">
                        <p class="text-xs text-secondary mb-0">{{ $user->address }}</p>
                      </td>
                      <td class="text-center text-sm">
                        <a href="{{route('users.show',$user->id)}}" class="btn btn-outline-success me-1">
                            <i class="fas fa-eye fs-5"></i>
                        </a>
                        <form onsubmit="return confirm('Apakah Anda Yakin ?');" action="{{route('users.destroy',$user->id)}}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger">
                                <i class="fas fa-trash fs-5"></i>
                            </button>
                        </form>
                    </td>
                    </tr>
                    @empty
                      <tr>
                        <td colspan="6" class="text-center">Tidak Ada Data User</td>
                      </tr>
                    @endforelse
                    
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>
  @endsection
