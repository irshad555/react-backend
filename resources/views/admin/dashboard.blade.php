@extends('admin.layouts.app', ['pagetitle' => 'Dashboard'])

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
     @include('admin.partials.alerts')

     <div class="row">
          <div class="col-md-6 col-xl-4">
               <div class="card">
                    <div class="card-body">
                         <div class="row">
                              <div class="col-6">
                                   <div class="avatar-md bg-light bg-opacity-50 rounded avatar-bg">
                                        <iconify-icon icon="solar:users-group-two-rounded-bold-duotone"
                                             class="fs-32 text-success avatar-title"></iconify-icon>
                                   </div>
                              </div>
                              <div class="col-6 text-end">
                                   <p class="text-muted mb-0 text-truncate">Total Users</p>
                                   <h3 class="secondary-color fw-semibold mt-1 mb-0">{{ $usersCount }}</h3>
                              </div>
                         </div>
                    </div>
                    <div class="card-footer border-0 py-2 bg-lightc avatar-bg bg-opacity-50">
                         <div class="d-flex align-items-center justify-content-between">
                              <span class="text-muted fs-12">Registered accounts</span>
                              <a href="{{ route('admin.users.index') }}" class="text-reset fw-semibold fs-12">View Users</a>
                         </div>
                    </div>
               </div>
          </div>

          <div class="col-md-6 col-xl-4">
               <div class="card">
                    <div class="card-body">
                         <div class="row">
                              <div class="col-6">
                                   <div class="avatar-md bg-light bg-opacity-50 rounded avatar-bg">
                                        <iconify-icon icon="solar:shield-user-bold-duotone"
                                             class="fs-32 text-primary avatar-title"></iconify-icon>
                                   </div>
                              </div>
                              <div class="col-6 text-end">
                                   <p class="text-muted mb-0 text-truncate">Your Role</p>
                                   <h4 class="secondary-color fw-semibold mt-1 mb-0 text-capitalize">{{ auth()->user()?->role_names ?? '-' }}</h4>
                              </div>
                         </div>
                    </div>
                    <div class="card-footer border-0 py-2 bg-lightc avatar-bg bg-opacity-50">
                         <div class="d-flex align-items-center justify-content-between">
                              <span class="text-muted fs-12">Access control active</span>
                              <a href="{{ route('admin.profile.index') }}" class="text-reset fw-semibold fs-12">Manage Profile</a>
                         </div>
                    </div>
               </div>
          </div>

          <div class="col-md-6 col-xl-4">
               <div class="card">
                    <div class="card-body">
                         <div class="row">
                              <div class="col-6">
                                   <div class="avatar-md bg-light bg-opacity-50 rounded avatar-bg">
                                        <iconify-icon icon="solar:check-circle-bold-duotone"
                                             class="fs-32 text-info avatar-title"></iconify-icon>
                                   </div>
                              </div>
                              <div class="col-6 text-end">
                                   <p class="text-muted mb-0 text-truncate">Account Status</p>
                                   <h4 class="secondary-color fw-semibold mt-1 mb-0">{{ auth()->user()?->status_title ?? 'Active' }}</h4>
                              </div>
                         </div>
                    </div>
                    <div class="card-footer border-0 py-2 bg-lightc avatar-bg bg-opacity-50">
                         <div class="d-flex align-items-center justify-content-between">
                              <span class="text-muted fs-12">{{ auth()->user()?->email }}</span>
                              <a href="{{ route('admin.profile.index') }}" class="text-reset fw-semibold fs-12">Settings</a>
                         </div>
                    </div>
               </div>
          </div>
     </div>

     <div class="row">
          <div class="col-12">
               <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                         <h5 class="card-title mb-0">Recent Users</h5>
                         <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-primary">View All</a>
                    </div>
                    <div class="card-body">
                         <div class="table-responsive">
                              <table class="table table-hover align-middle mb-0">
                                   <thead class="table-light">
                                        <tr>
                                             <th>Name</th>
                                             <th>Username</th>
                                             <th>Email</th>
                                             <th>Role</th>
                                             <th>Status</th>
                                             <th>Joined</th>
                                        </tr>
                                   </thead>
                                   <tbody>
                                        @forelse($stats['recent_users'] as $recentUser)
                                        <tr>
                                             <td>{{ $recentUser->name }}</td>
                                             <td>{{ $recentUser->username ?? '-' }}</td>
                                             <td>{{ $recentUser->email }}</td>
                                             <td>{{ $recentUser->role_names }}</td>
                                             <td>{{ $recentUser->status_title }}</td>
                                             <td>{{ optional($recentUser->created_at)->format('d-m-Y') }}</td>
                                        </tr>
                                        @empty
                                        <tr>
                                             <td colspan="6" class="text-center text-muted">No users found.</td>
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
@endsection
