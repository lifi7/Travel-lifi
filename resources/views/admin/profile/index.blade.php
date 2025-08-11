@extends('components._app')
@section('content')
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <!-- Navbar -->
        <x-navbar title="Profil" />
        <!-- End Navbar -->
        <div class="container mt-5">
            <div class="card shadow-sm p-4 mx-2">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">Data Diri Anda</h4>
                <div>
                    <a href="#" class="btn btn-sm btn-secondary" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                      <i class="fas fa-key me-1"></i> Ganti Kata Sandi
                    </a>
                    <a href="#" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                      <i class="fas fa-user-edit me-1"></i> Edit Profile
                    </a>
                </div>
              </div>
              <div class="row align-items-center">
                <!-- Profile image -->
                <div class="col-md-3 text-center">
                    <img src="{{ auth()->user()->img ? asset('storage/' . auth()->user()->img) : asset('assets/img/profile.jpg') }}" alt="Profile" class="img-thumbnail mb-3" width="150">
                  <h6 class="mb-0">{{$profile->name}}</h6>
                  <small class="text-muted">{{$profile->role}}</small>
                </div>
          
                <!-- Profile details -->
                <div class="col-md-9">
                  <div class="mb-3">
                    <label class="text-muted mb-0">Full Name</label>
                    <h6 class="mb-0">{{$profile->name}}</h6>
                  </div>
                  <div class="mb-3">
                    <label class="text-muted mb-0">No. HP :</label>
                    <h6 class="mb-0">{{$profile->phone ?? ''}}</h6>
                  </div>
                  <div class="mb-3">
                    <label class="text-muted mb-0">Alamat</label>
                    <h6 class="mb-0">{{$profile->address ?? ''}}</h6>
                  </div>
                  <div class="mb-3">
                    <label class="text-muted mb-0">Email</label>
                    <h6 class="mb-0">{{$profile->email ?? ''}}</h6>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="modal fade" id="editProfileModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-gradient-primary">
                        <h5 class="modal-title fw-bold text-white">Edit Profil</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="modal-body ">
                            <div class="mb-3">
                                <label class="form-label">Avatar</label>
                                <input type="file" class="form-control" name="img">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama</label>
                                <input type="text" class="form-control" name="name"
                                    value="{{ auth()->user()->name }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email"
                                    value="{{ auth()->user()->email }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Alamat</label>
                                <input type="text" class="form-control" name="address"
                                    value="{{ auth()->user()->address }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">No Telepon</label>
                                <input type="text" class="form-control" name="phone"
                                    value="{{ auth()->user()->phone }}">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary text-white"
                                data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary text-white">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Change Password Modal -->
        <div class="modal fade" id="changePasswordModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-gradient-secondary">
                        <h5 class="modal-title fw-bold ">Ubah Kata Sandi</h5>
                        <button type="button" class="btn-close text-primary" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('admin.profile.password') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Kata Sandi Sekarang</label>
                                <input type="password" class="form-control" name="current_password"
                                    autocomplete="current_password">
                                @error('current_password')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kata Sandi Baru</label>
                                <input type="password" class="form-control" name="new_password"
                                    autocomplete="new_password">
                                @error('new_password')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Konfirmasi Kata Sandi</label>
                                <input type="password" class="form-control" name="new_password_confirmation"
                                    autocomplete="new_password_confirmation">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary text-white"
                                data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary text-white">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
@endsection


