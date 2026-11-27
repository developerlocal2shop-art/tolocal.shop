@extends('layouts.adminmaster')
@section('title', 'Vendor Applications')
@section('content')

<div class="page-wrapper">
    <div class="page-breadcrumb bg-white">
        <div class="row align-items-center">
            <div class="col-lg-9 col-md-8 col-sm-8">
                <h4 class="page-title">Vendor Applications</h4>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Customer</th>
                                <th>Company</th>
                                <th>Directory Email</th>
                                <th>Contact Number</th>
                                <th>Address</th>
                                <th>Status</th>
                                <th>Submitted</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($applications as $application)
                                <tr>
                                    <td>{{ $application->id }}</td>
                                    <td>
                                        {{ $application->applicationUser->name ?? 'Account unavailable' }}
                                        @if($application->applicationUser)
                                            <br><small>{{ $application->applicationUser->email }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $application->title }}</td>
                                    <td>{{ $application->directoryContact->email ?? '' }}</td>
                                    <td>{{ $application->directoryContact->phone ?? '' }}</td>
                                    <td>{{ $application->directoryLocation->address ?? '' }}</td>
                                    <td>
                                        <span class="badge {{ (string) $application->deleted === '1' ? 'bg-danger' : 'bg-warning text-dark' }}">
                                            {{ (string) $application->deleted === '1' ? 'Rejected' : 'Pending' }}
                                        </span>
                                    </td>
                                    <td>{{ $application->created_at->format('Y-m-d H:i') }}</td>
                                    <td>
                                        @if ((string) $application->deleted === '0')
                                            <div class="d-flex gap-2">
                                                <form method="POST" action="{{ route('admin.vendor-applications.approve', $application) }}">
                                                    @csrf
                                                    <button type="submit" class="btn btn-success btn-sm">Approve</button>
                                                </form>
                                                <form method="POST" action="{{ route('admin.vendor-applications.reject', $application) }}">
                                                    @csrf
                                                    <button type="submit" class="btn btn-danger btn-sm">Reject</button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="text-muted">Reviewed</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center">No vendor applications found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{ $applications->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
