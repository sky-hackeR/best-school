{{-- @extends('admin.layout.dashboard')

@section('content')

<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0 font-size-18">Site Pages</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item active">Student Life</li>
                </ol>
            </div>
        </div>
    </div>
</div>

@endsection --}}






@extends('admin.layout.dashboard')

@section('content')

<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0 font-size-18">Site Pages</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item active">Student Life</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">

    <div class="col-xl-9">

        <div class="card shadow-sm border-0">

            <div class="card-header bg-transparent border-bottom d-flex align-items-center justify-content-between">

                <div>
                    <h4 class="card-title mb-0">Student Life Management</h4>
                    <p class="text-muted mb-0 small">
                        Manage clubs, skill acquisition programmes and boarding facilities.
                    </p>
                </div>

                <button type="button"
                        class="btn btn-primary btn-rounded px-4"
                        data-bs-toggle="modal"
                        data-bs-target="#addStudentLife">

                    <i class="bx bx-plus me-1"></i>
                    Add Record

                </button>

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table id="datatable-buttons"
                           class="table table-hover table-bordered align-middle dt-responsive nowrap w-100">

                        <thead class="table-light">

                            <tr>
                                <th style="width:80px;">Image</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Set Status</th>
                                <th class="text-center">Actions</th>
                            </tr>

                        </thead>

                        <tbody>

                            @foreach($studentLives as $item)

                                <tr>

                                    <td class="text-center">

                                        <div class="avatar-sm mx-auto">

                                            <img src="{{ asset($item->image) }}"
                                                 alt="{{ $item->title }}"
                                                 class="rounded"
                                                 style="object-fit:cover;height:100%;width:100%;">

                                        </div>

                                    </td>

                                    <td>
                                        <strong>{{ $item->title }}</strong>
                                    </td>

                                    <td>

                                        @if($item->type == 'club')
                                            <span class="badge bg-soft-primary text-primary">
                                                Club & Activities
                                            </span>
                                        @elseif($item->type == 'skill')
                                            <span class="badge bg-soft-success text-success">
                                                Skill Acquisition
                                            </span>
                                        @else
                                            <span class="badge bg-soft-warning text-warning">
                                                Boarding Facility
                                            </span>
                                        @endif

                                    </td>

                                    <td>

                                        <span class="badge {{ $item->status == 'active' ? 'bg-soft-success text-success' : 'bg-soft-danger text-danger' }}">
                                            {{ ucfirst($item->status) }}
                                        </span>

                                    </td>

                                    <td>

                                        <form action="{{ url('/admin/setStudentLifeStatus') }}"
                                              method="POST"
                                              class="d-flex flex-wrap gap-1">

                                            @csrf

                                            <input type="hidden"
                                                   name="student_life_id"
                                                   value="{{ $item->id }}">

                                            <button type="submit"
                                                    name="status"
                                                    value="active"
                                                    class="btn btn-sm {{ $item->status == 'active' ? 'btn-success' : 'btn-outline-secondary' }}">
                                                Active
                                            </button>

                                            <button type="submit"
                                                    name="status"
                                                    value="inactive"
                                                    class="btn btn-sm {{ $item->status == 'inactive' ? 'btn-danger' : 'btn-outline-secondary' }}">
                                                Inactive
                                            </button>

                                        </form>

                                    </td>

                                    <td class="text-center">

                                        <div class="d-flex justify-content-center gap-1">

                                            <button type="button"
                                                    class="btn btn-soft-info btn-sm"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#viewStudentLife{{ $item->id }}">
                                                <i class="bx bx-show-alt"></i>
                                            </button>

                                            <button type="button"
                                                    class="btn btn-soft-primary btn-sm"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editStudentLife{{ $item->id }}">
                                                <i class="bx bx-pencil"></i>
                                            </button>

                                            <button type="button"
                                                    class="btn btn-soft-danger btn-sm"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#deleteStudentLife{{ $item->id }}">
                                                <i class="bx bx-trash"></i>
                                            </button>

                                        </div>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

    <div class="col-xl-3">

        <div class="card shadow-sm border-0 bg-primary text-white mb-4">

            <div class="card-body">

                <div class="d-flex align-items-center">

                    <div class="flex-grow-1">

                        <p class="text-white-50 fw-medium mb-2">
                            Total Records
                        </p>

                        <h3 class="text-white mb-0">
                            {{ $studentLives->count() }}
                        </h3>

                    </div>

                    <div class="avatar-sm">

                        <span class="avatar-title bg-soft-light text-white rounded-circle font-size-20">
                            <i class="bx bx-group"></i>
                        </span>

                    </div>

                </div>

            </div>

        </div>

        <div class="card shadow-sm border-0">

            <div class="card-body">

                <h5 class="card-title mb-3">
                    Quick Stats
                </h5>

                <ul class="list-group list-group-flush">

                    <li class="list-group-item d-flex justify-content-between px-0">
                        Clubs & Activities
                        <span class="badge bg-primary rounded-pill">
                            {{ $studentLives->where('type','club')->count() }}
                        </span>
                    </li>

                    <li class="list-group-item d-flex justify-content-between px-0">
                        Skill Acquisition
                        <span class="badge bg-success rounded-pill">
                            {{ $studentLives->where('type','skill')->count() }}
                        </span>
                    </li>

                    <li class="list-group-item d-flex justify-content-between px-0">
                        Boarding Facilities
                        <span class="badge bg-warning rounded-pill">
                            {{ $studentLives->where('type','boarding')->count() }}
                        </span>
                    </li>

                </ul>

            </div>

        </div>

    </div>

</div>

{{-- ADD MODAL --}}
<div class="modal fade" id="addStudentLife" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <form action="{{ url('/admin/newStudentLife') }}"
              method="POST"
              enctype="multipart/form-data"
              class="w-100">

            @csrf

            <div class="modal-content border-0 shadow">

                <div class="modal-header bg-light">

                    <h5 class="modal-title">
                        Add Student Life Record
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body p-4">

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label class="form-label fw-bold">
                                Category *
                            </label>

                            <select name="type"
                                    class="form-select"
                                    required>

                                <option value="">
                                    Select Category
                                </option>

                                <option value="club">
                                    Club & Activities
                                </option>

                                <option value="skill">
                                    Skill Acquisition
                                </option>

                                <option value="boarding">
                                    Boarding Facility
                                </option>

                            </select>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label fw-bold">
                                Title *
                            </label>

                            <input type="text"
                                   name="title"
                                   class="form-control"
                                   required>

                        </div>

                        <div class="col-md-12">

                            <label class="form-label fw-bold">
                                Description
                            </label>

                            <textarea name="description"
                                      rows="5"
                                      class="form-control"></textarea>

                        </div>

                        <div class="col-md-12">

                            <label class="form-label fw-bold">
                                Image *
                            </label>

                            <input type="file"
                                   name="image"
                                   class="form-control"
                                   accept="image/*"
                                   required>

                        </div>

                    </div>

                </div>

                <div class="modal-footer bg-light">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Close
                    </button>

                    <button type="submit"
                            class="btn btn-success">
                        Save Record
                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

{{-- VIEW / EDIT / DELETE MODALS --}}

@foreach($studentLives as $item)

<div class="modal fade" id="viewStudentLife{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h5 class="modal-title">Student Life Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <div class="text-center mb-4">

                    <img src="{{ asset($item->image) }}"
                         class="img-fluid rounded shadow-sm"
                         style="max-height:250px;">

                </div>
                <div class="text-center">
                    <h4>{{ $item->title }}</h4>

                    <p class="mb-2">
                        <strong>Category:</strong>
                        {{ ucfirst($item->type) }}
                    </p>

                    <div>
                        {!! $item->description !!}
                    </div>
                </div>
                

            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editStudentLife{{ $item->id }}" tabindex="-1">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <form action="{{ url('/admin/updateStudentLife') }}"
              method="POST"
              enctype="multipart/form-data"
              class="w-100">

            @csrf

            <input type="hidden"
                   name="student_life_id"
                   value="{{ $item->id }}">

            <div class="modal-content border-0 shadow">

                <div class="modal-header bg-light">

                    <h5 class="modal-title">
                        Edit Record
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body p-4">

                    <div class="row g-3">

                        <div class="col-md-12 text-center">

                            <img src="{{ asset($item->image) }}"
                                 class="img-thumbnail mb-3"
                                 style="max-height:180px;">

                        </div>

                        <div class="col-md-6">

                            <label class="form-label fw-bold">
                                Category
                            </label>

                            <select name="type"
                                    class="form-select">

                                <option value="club" {{ $item->type == 'club' ? 'selected' : '' }}>
                                    Club & Activities
                                </option>

                                <option value="skill" {{ $item->type == 'skill' ? 'selected' : '' }}>
                                    Skill Acquisition
                                </option>

                                <option value="boarding" {{ $item->type == 'boarding' ? 'selected' : '' }}>
                                    Boarding Facility
                                </option>

                            </select>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label fw-bold">
                                Title
                            </label>

                            <input type="text"
                                   name="title"
                                   value="{{ $item->title }}"
                                   class="form-control">

                        </div>

                        <div class="col-md-12">

                            <label class="form-label fw-bold">
                                Description
                            </label>

                            <textarea name="description"
                                      rows="5"
                                      class="form-control">{{ $item->description }}</textarea>

                        </div>

                        <div class="col-md-12">

                            <label class="form-label fw-bold">
                                Replace Image
                            </label>

                            <input type="file"
                                   name="image"
                                   class="form-control">

                        </div>

                    </div>

                </div>

                <div class="modal-footer bg-light">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Close
                    </button>

                    <button type="submit"
                            class="btn btn-success">
                        Update Record
                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

<div class="modal fade" id="deleteStudentLife{{ $item->id }}" tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <form action="{{ url('/admin/deleteStudentLife') }}"
              method="POST"
              class="w-100">

            @csrf

            <input type="hidden"
                   name="student_life_id"
                   value="{{ $item->id }}">

            <div class="modal-content border-0 shadow">

                <div class="modal-body text-center p-5">

                    <div class="avatar-lg mx-auto mb-4">

                        <div class="avatar-title bg-soft-danger text-danger rounded-circle display-4">
                            <i class="bx bx-trash"></i>
                        </div>

                    </div>

                    <h4 class="text-danger">
                        Delete Record?
                    </h4>

                    <p class="text-muted">
                        You are about to delete
                        <strong>{{ $item->title }}</strong>
                    </p>

                    <div class="d-flex gap-2 mt-4">

                        <button type="button"
                                class="btn btn-light w-50"
                                data-bs-dismiss="modal">
                            Cancel
                        </button>

                        <button type="submit"
                                class="btn btn-danger w-50">
                            Delete
                        </button>

                    </div>

                </div>

            </div>

        </form>

    </div>

</div>

@endforeach

@endsection
