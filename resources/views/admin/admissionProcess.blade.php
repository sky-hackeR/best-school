@extends('admin.layout.dashboard')

@section('content')

{{-- PAGE HEADER --}}
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">

            <h4 class="mb-sm-0 font-size-18">
                Site Sections
            </h4>

            <div class="page-title-right">

                <ol class="breadcrumb m-0">

                    <li class="breadcrumb-item active">
                        Admission Process Management
                    </li>

                </ol>

            </div>

        </div>
    </div>
</div>


<div class="row">

    {{-- MAIN TABLE --}}
    <div class="col-xl-9">

        <div class="card shadow-sm border-0">

            <div class="card-header bg-transparent border-bottom d-flex align-items-center justify-content-between">

                <div>

                    <h4 class="card-title mb-0">
                        Admission Process Management
                    </h4>

                    <p class="text-muted mb-0 small">
                        Manage the admission steps displayed on the website.
                    </p>

                </div>

                <button
                    type="button"
                    class="btn btn-primary btn-rounded px-4"
                    data-bs-toggle="modal"
                    data-bs-target="#addAdmissionProcess">

                    <i class="bx bx-plus me-1"></i>

                    Add Admission Step

                </button>

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table
                        id="datatable-buttons"
                        class="table table-hover table-bordered align-middle dt-responsive nowrap w-100">

                        <thead class="table-light">

                            <tr>

                                <th style="width:80px;">
                                    Order
                                </th>

                                <th>
                                    Title
                                </th>

                                <th>
                                    Icon
                                </th>

                                <th>
                                    Status
                                </th>

                                <th>
                                    Set Status
                                </th>

                                <th class="text-center">
                                    Actions
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @foreach($admissionProcess as $item)

                                <tr>

                                    <td>
                                        <span class="badge bg-soft-primary text-primary">
                                            Step {{ $item->step_order }}
                                        </span>
                                    </td>

                                    <td>

                                        <h5 class="font-size-14 mb-0 text-dark fw-semibold">
                                            {{ $item->title }}
                                        </h5>

                                    </td>

                                    <td>

                                        <i class="fas {{ $item->icon }}"></i>

                                    </td>

                                    <td>

                                        <span class="badge {{ $item->status == 'active' ? 'bg-soft-success text-success' : 'bg-soft-danger text-danger' }}">
                                            {{ ucfirst($item->status) }}
                                        </span>

                                    </td>

                                    <td>

                                        <form
                                            action="{{ url('/admin/setAdmissionProcessStatus') }}"
                                            method="POST"
                                            class="d-flex flex-wrap gap-1">

                                            @csrf

                                            <input
                                                type="hidden"
                                                name="admission_process_id"
                                                value="{{ $item->id }}">

                                            @foreach(['active','inactive'] as $status)

                                                <button
                                                    type="submit"
                                                    name="status"
                                                    value="{{ $status }}"
                                                    class="btn btn-sm {{ $item->status == $status ? ($status == 'active' ? 'btn-success' : 'btn-danger') : 'btn-outline-secondary' }}">

                                                    {{ ucfirst($status) }}

                                                </button>

                                            @endforeach

                                        </form>

                                    </td>

                                    <td class="text-center">

                                        <div class="d-flex justify-content-center gap-1">

                                            <button
                                                class="btn btn-soft-info btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#viewAdmissionProcess{{ $item->id }}">

                                                <i class="bx bx-show-alt"></i>

                                            </button>

                                            <button
                                                class="btn btn-soft-primary btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editAdmissionProcess{{ $item->id }}">

                                                <i class="bx bx-pencil"></i>

                                            </button>

                                            <button
                                                class="btn btn-soft-danger btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#deleteAdmissionProcess{{ $item->id }}">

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


    {{-- RIGHT PANEL --}}
    <div class="col-xl-3">

        <div class="card shadow-sm border-0 bg-primary text-white mb-4">

            <div class="card-body">

                <div class="d-flex align-items-center">

                    <div class="flex-grow-1">

                        <p class="text-white-50 fw-medium mb-2">
                            Total Admission Steps
                        </p>

                        <h3 class="text-white mb-0">
                            {{ $admissionProcess->count() }}
                        </h3>

                    </div>

                    <div class="avatar-sm">

                        <span class="avatar-title bg-soft-light text-white rounded-circle font-size-20">

                            <i class="bx bx-list-ol"></i>

                        </span>

                    </div>

                </div>

            </div>

        </div>

        <div class="card shadow-sm border-0">

            <div class="card-body">

                <h5 class="card-title mb-3">
                    Admission Overview
                </h5>

                <ul class="list-group list-group-flush font-size-13">

                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">

                        Active Steps

                        <span class="badge bg-success rounded-pill">

                            {{ $admissionProcess->where('status','active')->count() }}

                        </span>

                    </li>

                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">

                        Inactive Steps

                        <span class="badge bg-secondary rounded-pill">

                            {{ $admissionProcess->where('status','inactive')->count() }}

                        </span>

                    </li>

                </ul>

            </div>

        </div>

    </div>

</div>


{{-- ADD ADMISSION PROCESS MODAL --}}
<div class="modal fade" id="addAdmissionProcess" tabindex="-1">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <form
            action="{{ url('/admin/newAdmissionProcess') }}"
            method="POST"
            class="w-100">

            @csrf

            <div class="modal-content border-0 shadow">

                <div class="modal-header bg-light">

                    <h5 class="modal-title">
                        Add Admission Step
                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body p-4">

                    <div class="row g-3">

                        <div class="col-md-4">

                            <label class="form-label fw-bold">
                                Step Order *
                            </label>

                            <input
                                type="number"
                                name="step_order"
                                class="form-control"
                                required>

                        </div>

                        <div class="col-md-8">

                            <label class="form-label fw-bold">
                                Step Title *
                            </label>

                            <input
                                type="text"
                                name="title"
                                class="form-control"
                                required>

                        </div>

                        <div class="col-md-12">

                            <label class="form-label fw-bold">
                                Icon *
                            </label>

                            <select
                                name="icon"
                                class="form-select"
                                required>

                                <option value="fa-school">🏫 School Visit / Enquiry</option>
                                <option value="fa-file-alt">📄 Application Form</option>
                                <option value="fa-user-edit">✍️ Complete Application</option>
                                <option value="fa-copy">📑 Required Documents</option>
                                <option value="fa-money-check-alt">💳 Application Fee</option>
                                <option value="fa-search">🔍 Application Review</option>
                                <option value="fa-user-check">✅ Assessment / Interview</option>
                                <option value="fa-envelope-open">📩 Admission Offer</option>
                                <option value="fa-credit-card">💰 Acceptance & Payment</option>
                                <option value="fa-user-graduate">🎓 Enrollment</option>
                                <option value="fa-book-open">📚 Orientation</option>
                                <option value="fa-chalkboard-teacher">👨‍🏫 Begin Classes</option>
                                <option value="fa-check-circle">✔️ Completed</option>

                            </select>

                        </div>

                        <div class="col-md-12">

                            <label class="form-label fw-bold">
                                Description *
                            </label>

                            <textarea
                                name="description"
                                rows="5"
                                class="form-control"
                                required></textarea>

                        </div>

                        <div class="col-md-12">

                            <label class="form-label fw-bold">
                                Status
                            </label>

                            <select
                                name="status"
                                class="form-select">

                                <option value="active">
                                    Active
                                </option>

                                <option value="inactive">
                                    Inactive
                                </option>

                            </select>

                        </div>

                    </div>

                </div>

                <div class="modal-footer bg-light">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                        Close

                    </button>

                    <button
                        type="submit"
                        class="btn btn-success px-4">

                        Save Step

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>
{{-- VIEW / EDIT / DELETE MODALS --}}
@foreach($admissionProcess as $item)

    {{-- VIEW MODAL --}}
    <div
        class="modal fade"
        id="viewAdmissionProcess{{ $item->id }}"
        tabindex="-1">

        <div class="modal-dialog modal-lg modal-dialog-centered">

            <div class="modal-content border-0 shadow">

                <div class="modal-header bg-light">

                    <h5 class="modal-title">
                        Admission Step Details
                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body p-4">

                    <div class="text-center mb-4">

                        <div
                            class="avatar-lg mx-auto mb-3">

                            <div
                                class="avatar-title rounded-circle bg-soft-primary text-primary font-size-24">

                                <i class="fa-solid {{ $item->icon }}"></i>

                            </div>

                        </div>

                        <h4 class="mb-1">
                            {{ $item->title }}
                        </h4>

                        <span
                            class="badge {{ $item->status == 'active' ? 'bg-success' : 'bg-danger' }}">

                            {{ ucfirst($item->status) }}

                        </span>

                    </div>

                    <div class="table-responsive">

                        <table class="table table-bordered">

                            <tbody>

                                <tr>

                                    <th width="30%">
                                        Step Order
                                    </th>

                                    <td>
                                        {{ $item->step_order }}
                                    </td>

                                </tr>

                                <tr>

                                    <th>
                                        Title
                                    </th>

                                    <td>
                                        {{ $item->title }}
                                    </td>

                                </tr>

                                <tr>

                                    <th>
                                        Icon
                                    </th>

                                    <td>

                                        <i class="fa-solid {{ $item->icon }} me-2"></i>

                                        {{ $item->icon }}

                                    </td>

                                </tr>

                                <tr>

                                    <th>
                                        Status
                                    </th>

                                    <td>
                                        {{ ucfirst($item->status) }}
                                    </td>

                                </tr>

                                <tr>

                                    <th>
                                        Description
                                    </th>

                                    <td>
                                        {!! nl2br(e($item->description)) !!}
                                    </td>

                                </tr>

                                <tr>

                                    <th>
                                        Created
                                    </th>

                                    <td>
                                        {{ $item->created_at?->format('d M Y h:i A') }}
                                    </td>

                                </tr>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>



    {{-- EDIT MODAL --}}
    <div
        class="modal fade"
        id="editAdmissionProcess{{ $item->id }}"
        tabindex="-1">

        <div class="modal-dialog modal-lg modal-dialog-centered">

            <form
                action="{{ url('/admin/updateAdmissionProcess') }}"
                method="POST"
                class="w-100">

                @csrf

                <input
                    type="hidden"
                    name="admission_process_id"
                    value="{{ $item->id }}">

                <div class="modal-content border-0 shadow">

                    <div class="modal-header bg-light">

                        <h5 class="modal-title">

                            Edit Admission Step

                        </h5>

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal">
                        </button>

                    </div>

                    <div class="modal-body p-4">

                        <div class="row g-3">

                            <div class="col-md-4">

                                <label class="form-label fw-bold">
                                    Step Order
                                </label>

                                <input
                                    type="number"
                                    name="step_order"
                                    class="form-control"
                                    value="{{ $item->step_order }}"
                                    required>

                            </div>

                            <div class="col-md-8">

                                <label class="form-label fw-bold">
                                    Title
                                </label>

                                <input
                                    type="text"
                                    name="title"
                                    class="form-control"
                                    value="{{ $item->title }}"
                                    required>

                            </div>

                            <div class="col-md-12">

                                <label class="form-label fw-bold">
                                    Icon
                                </label>

                                <select
                                    name="icon"
                                    class="form-select"
                                    required>

                                    <option value="fa-school" {{ $item->icon == 'fa-school' ? 'selected' : '' }}>
                                        🏫 School Visit / Enquiry
                                    </option>

                                    <option value="fa-file-alt" {{ $item->icon == 'fa-file-alt' ? 'selected' : '' }}>
                                        📄 Application Form
                                    </option>

                                    <option value="fa-user-edit" {{ $item->icon == 'fa-user-edit' ? 'selected' : '' }}>
                                        ✍️ Complete Application
                                    </option>

                                    <option value="fa-copy" {{ $item->icon == 'fa-copy' ? 'selected' : '' }}>
                                        📑 Required Documents
                                    </option>

                                    <option value="fa-money-check-alt" {{ $item->icon == 'fa-money-check-alt' ? 'selected' : '' }}>
                                        💳 Application Fee
                                    </option>

                                    <option value="fa-search" {{ $item->icon == 'fa-search' ? 'selected' : '' }}>
                                        🔍 Application Review
                                    </option>

                                    <option value="fa-user-check" {{ $item->icon == 'fa-user-check' ? 'selected' : '' }}>
                                        ✅ Assessment / Interview
                                    </option>

                                    <option value="fa-envelope-open" {{ $item->icon == 'fa-envelope-open' ? 'selected' : '' }}>
                                        📩 Admission Offer
                                    </option>

                                    <option value="fa-credit-card" {{ $item->icon == 'fa-credit-card' ? 'selected' : '' }}>
                                        💰 Acceptance & Payment
                                    </option>

                                    <option value="fa-user-graduate" {{ $item->icon == 'fa-user-graduate' ? 'selected' : '' }}>
                                        🎓 Enrollment
                                    </option>

                                    <option value="fa-book-open" {{ $item->icon == 'fa-book-open' ? 'selected' : '' }}>
                                        📚 Orientation
                                    </option>

                                    <option value="fa-chalkboard-teacher" {{ $item->icon == 'fa-chalkboard-teacher' ? 'selected' : '' }}>
                                        👨‍🏫 Begin Classes
                                    </option>

                                    <option value="fa-check-circle" {{ $item->icon == 'fa-check-circle' ? 'selected' : '' }}>
                                        ✔️ Completed
                                    </option>

                                </select>

                            </div>

                            <div class="col-md-12">

                                <label class="form-label fw-bold">
                                    Description
                                </label>

                                <textarea
                                    name="description"
                                    rows="5"
                                    class="form-control"
                                    required>{{ $item->description }}</textarea>

                            </div>

                            <div class="col-md-12">

                                <label class="form-label fw-bold">
                                    Status
                                </label>

                                <select
                                    name="status"
                                    class="form-select">

                                    <option
                                        value="active"
                                        {{ $item->status == 'active' ? 'selected' : '' }}>

                                        Active

                                    </option>

                                    <option
                                        value="inactive"
                                        {{ $item->status == 'inactive' ? 'selected' : '' }}>

                                        Inactive

                                    </option>

                                </select>

                            </div>

                        </div>

                    </div>

                    <div class="modal-footer bg-light">

                        <button
                            type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">

                            Cancel

                        </button>

                        <button
                            type="submit"
                            class="btn btn-primary">

                            Update Step

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>



    {{-- DELETE MODAL --}}
    <div
        class="modal fade"
        id="deleteAdmissionProcess{{ $item->id }}"
        tabindex="-1">

        <div class="modal-dialog modal-dialog-centered">

            <form
                action="{{ url('/admin/deleteAdmissionProcess') }}"
                method="POST"
                class="w-100">

                @csrf

                <input
                    type="hidden"
                    name="admission_process_id"
                    value="{{ $item->id }}">

                <div class="modal-content border-0 shadow">

                    <div class="modal-body text-center p-5">

                        <div class="avatar-lg mx-auto mb-4">

                            <div
                                class="avatar-title bg-soft-danger text-danger rounded-circle display-6">

                                <i class="bx bx-trash"></i>

                            </div>

                        </div>

                        <h4 class="text-danger">

                            Delete Admission Step?

                        </h4>

                        <p class="text-muted mt-3">

                            This action cannot be undone.

                        </p>

                        <div class="mt-4">

                            <h5 class="mb-1">

                                {{ $item->title }}

                            </h5>

                            <small class="text-muted">

                                Step {{ $item->step_order }}

                            </small>

                        </div>

                        <div class="d-flex justify-content-center gap-2 mt-4">

                            <button
                                type="button"
                                class="btn btn-secondary"
                                data-bs-dismiss="modal">

                                Cancel

                            </button>

                            <button
                                type="submit"
                                class="btn btn-danger">

                                Delete Step

                            </button>

                        </div>

                    </div>

                </div>

            </form>

        </div>

    </div>

@endforeach

@endsection