@extends('landing.layouts.app')

@section('content')

<div class="breadcrumb-wrapper bg-cover" style="background-image:url('{{ asset('frontAssets/img/inner/breadcrumb.jpg') }}');">
    <div class="container">
        <div class="page-heading">
            <div class="breadcrumb-sub-title">
                <h1 class="wow fadeInUp">Student Life</h1>
            </div>

            <ul class="breadcrumb-items wow fadeInUp">
                <li>
                    <a href="{{ url('/home') }}">Home</a>
                </li>

                <li>
                    <i class="fa-solid fa-chevron-right"></i>
                </li>

                <li>
                    Student Life
                </li>
            </ul>
        </div>
    </div>
</div>


@if($studentLives->where('type','club')->where('status','active')->count())

<section class="student-life-section">

    <div class="container">

        <div class="section-title text-center">
            <h6>Student Life</h6>
            <h2>Clubs & Activities</h2>
        </div>

        <div class="student-life-showcase">

            @foreach($studentLives->where('type','club')->where('status','active') as $item)

                <div class="life-card" data-title="{{ $item->title }}">

                    <div class="life-image">
                        <img src="{{ asset($item->image) }}" alt="{{ $item->title }}">
                    </div>

                    <div class="life-content">

                        <span class="life-badge">
                            Clubs & Activities
                        </span>

                        <h3>{{ $item->title }}</h3>

                        <p>
                            {{ Str::limit(strip_tags($item->description),120) }}
                        </p>

                        <button
                            class="theme-btn"
                            data-bs-toggle="modal"
                            data-bs-target="#studentLifeModal{{ $item->id }}">
                            Read More
                        </button>

                    </div>

                </div>

                <div class="modal fade student-life-modal"
    id="studentLifeModal{{ $item->id }}"
    tabindex="-1">

                    <div class="modal-dialog modal-dialog-centered premium-life-dialog">

                        <div class="modal-content">

                            <div class="modal-body p-0">

                                <div class="premium-life-modal">

                                    <div class="premium-life-image">

                                        <img
                                            src="{{ asset($item->image) }}"
                                            alt="{{ $item->title }}">

                                    </div>

                                    <div class="premium-life-content">

                                        <button
                                            type="button"
                                            class="premium-close"
                                            data-bs-dismiss="modal">

                                            <i class="fa-solid fa-xmark"></i>

                                        </button>

                                        <span class="life-badge">
                                            Clubs & Activities
                                        </span>

                                        <h2>
                                            {{ $item->title }}
                                        </h2>

                                        <div class="premium-life-text">

                                            {!! $item->description !!}

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>
            @endforeach

        </div>

    </div>

</section>

@endif

@if($studentLives->where('type','skill')->where('status','active')->count())

<section class="student-life-section bg-light">

    <div class="container">

        <div class="section-title text-center">
            <h6>Practical Learning</h6>
            <h2>Skill Acquisition</h2>
        </div>

        <div class="student-life-showcase">

            @foreach($studentLives->where('type','skill')->where('status','active') as $item)

                <div class="life-card" data-title="{{ $item->title }}">

                    <div class="life-image">
                        <img src="{{ asset($item->image) }}" alt="{{ $item->title }}">
                    </div>

                    <div class="life-content">

                        <span class="life-badge">
                            Skill Acquisition
                        </span>

                        <h3>{{ $item->title }}</h3>

                        <p>
                            {{ Str::limit(strip_tags($item->description),120) }}
                        </p>

                        <button
                            class="theme-btn"
                            data-bs-toggle="modal"
                            data-bs-target="#studentLifeModal{{ $item->id }}">
                            Read More
                        </button>

                    </div>

                </div>

                <div class="modal fade student-life-modal"
                    id="studentLifeModal{{ $item->id }}"
                    tabindex="-1">

                    <div class="modal-dialog modal-dialog-centered premium-life-dialog">

                        <div class="modal-content">

                            <div class="modal-body p-0">

                                <div class="premium-life-modal">

                                    <div class="premium-life-image">

                                        <img
                                            src="{{ asset($item->image) }}"
                                            alt="{{ $item->title }}">

                                    </div>

                                    <div class="premium-life-content">

                                        <button
                                            type="button"
                                            class="premium-close"
                                            data-bs-dismiss="modal">

                                            <i class="fa-solid fa-xmark"></i>

                                        </button>

                                        <span class="life-badge">
                                            Skill Acquisition
                                        </span>

                                        <h2>
                                            {{ $item->title }}
                                        </h2>

                                        <div class="premium-life-text">

                                            {!! $item->description !!}

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</section>

@endif


@if($studentLives->where('type','boarding')->where('status','active')->count())

<section class="student-life-section">

    <div class="container">

        <div class="section-title text-center">
            <h6>Accommodation</h6>
            <h2>Boarding Facilities</h2>
        </div>

        <div class="student-life-showcase">

            @foreach($studentLives->where('type','boarding')->where('status','active') as $item)

                <div class="life-card" data-title="{{ $item->title }}">

                    <div class="life-image">
                        <img src="{{ asset($item->image) }}" alt="{{ $item->title }}">
                    </div>

                    <div class="life-content">

                        <span class="life-badge">
                            Boarding Facilities
                        </span>

                        <h3>{{ $item->title }}</h3>

                        <p>
                            {{ Str::limit(strip_tags($item->description),120) }}
                        </p>

                        <button
                            class="theme-btn"
                            data-bs-toggle="modal"
                            data-bs-target="#studentLifeModal{{ $item->id }}">
                            Read More
                        </button>

                    </div>

                </div>

                <div class="modal fade student-life-modal"
                    id="studentLifeModal{{ $item->id }}"
                    tabindex="-1">

                    <div class="modal-dialog modal-dialog-centered premium-life-dialog">

                        <div class="modal-content">

                            <div class="modal-body p-0">

                                <div class="premium-life-modal">

                                    <div class="premium-life-image">

                                        <img
                                            src="{{ asset($item->image) }}"
                                            alt="{{ $item->title }}">

                                    </div>

                                    <div class="premium-life-content">

                                        <button
                                            type="button"
                                            class="premium-close"
                                            data-bs-dismiss="modal">

                                            <i class="fa-solid fa-xmark"></i>

                                        </button>

                                        <span class="life-badge">
                                            Boarding Facilities
                                        </span>

                                        <h2>
                                            {{ $item->title }}
                                        </h2>

                                        <div class="premium-life-text">

                                            {!! $item->description !!}

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</section>

@endif


@endsection