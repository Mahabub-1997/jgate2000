@extends('backend.partials.master')

@section('content')
    <div class="content-wrapper">
        <div class="col-md-10 py-5 mx-auto">
            <div class="card card-primary card-outline">
                <div class="card-header text-center">{{ __('User Management') }}</div>
                <div class="card-body">

                    {{--  Success Message --}}
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    {{--  Tabs --}}
                    <ul class="nav nav-tabs mb-3" id="userTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" id="all-tab" data-bs-toggle="tab" href="#all" role="tab"
                               aria-controls="all" aria-selected="true">All Users</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="active-tab" data-bs-toggle="tab" href="#active" role="tab"
                               aria-controls="active" aria-selected="false">Director Approval Queue</a>
                        </li>
                    </ul>

                    {{--  Tab Contents --}}
                    <div class="tab-content" id="userTabContent">

                        {{-- 🔹 All Users Tab --}}
                        <div class="tab-pane fade show active" id="all" role="tabpanel" aria-labelledby="all-tab">
                            <table class="table table-bordered table-striped">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @php $i = 1; @endphp
                                @foreach($users as $user)
                                    <tr>
                                        <td>{{ $i++ }}</td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ ucfirst($user->role->name ?? 'N/A') }}</td>
                                        <td>
                                            <span class="badge {{ $user->approval_status == 'active' ? 'bg-success' : 'bg-secondary' }}">
                                                {{ ucfirst($user->approval_status) }}
                                            </span>
                                        </td>
                                        <td>{{ $user->created_at->format('Y-m-d') }}</td>
                                        <td>
                                            <form action="{{ route('admin.users.updateStatus', $user->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="approval_status" value="active">
                                                <label class="switch">
                                                    <input type="checkbox" name="approval_status" value="active" onchange="this.form.submit()" {{ $user->approval_status == 'active' ? 'checked' : '' }}>
                                                    <span class="slider round"></span>
                                                </label>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- 🔹 Active Users Tab --}}
                        <div class="tab-pane fade" id="active" role="tabpanel" aria-labelledby="active-tab">
                            <table class="table table-bordered table-striped">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @php $i = 1; @endphp
                                @forelse($users->where('approval_status', 'active') as $user)
                                    <tr>
                                        <td>{{ $i++ }}</td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ ucfirst($user->role->name ?? 'N/A') }}</td>
                                        <td><span class="badge bg-success">Active</span></td>
                                        <td>{{ $user->created_at->format('Y-m-d') }}</td>
                                        <td style="display: flex; gap: 8px;">
                                            {{-- Approve --}}
                                            <form action="{{ route('admin.users.updateStatus', $user->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="approval_status" value="active">
                                                <button type="submit" class="btn btn-success btn-sm">&#10003; Approve</button>
                                            </form>

                                            {{-- Reject --}}
                                            <form action="{{ route('admin.users.updateStatus', $user->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="approval_status" value="inactive">
                                                <button type="submit" class="btn btn-danger btn-sm">&#10007; Reject</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">No active users found.</td>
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

    {{-- ✅ Custom CSS for toggle switch --}}
    <style>
        .switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 26px;
        }
        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        .slider {
            position: absolute;
            cursor: pointer;
            background-color: #ccc;
            transition: .4s;
            top: 0; left: 0; right: 0; bottom: 0;
            border-radius: 26px;
        }
        .slider:before {
            position: absolute;
            content: "";
            height: 20px;
            width: 20px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }
        input:checked + .slider {
            background-color: #28a745;
        }
        input:checked + .slider:before {
            transform: translateX(24px);
        }
    </style>
@endsection
