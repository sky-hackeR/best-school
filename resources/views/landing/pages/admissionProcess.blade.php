@extends('landing.layouts.app')

@section('content')

<div class="breadcrumb-wrapper bg-cover"
    style="background-image:url('{{ asset('frontAssets/img/inner/breadcrumb.jpg') }}');">

    <div class="container">

        <div class="page-heading">

            <div class="breadcrumb-sub-title">
                <h1 class="wow fadeInUp" data-wow-delay=".3s">
                    Admission Process
                </h1>
            </div>

            <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".5s">

                <li>
                    <a href="{{ url('/home') }}">
                        Home
                    </a>
                </li>

                <li>
                    <i class="fa-solid fa-chevron-right"></i>
                </li>

                <li>
                    Admission Process
                </li>

            </ul>

        </div>

    </div>

</div>



<section class="section-padding">

    <div class="container">

        <div class="section-title text-center">

            <h6 class="wow fadeInUp">
                Admissions
            </h6>

            <h2 class="wow fadeInUp" data-wow-delay=".2s">
                Your Journey To Becoming A GEM Student
            </h2>

            <p class="mt-3 mx-auto" style="max-width:750px;">

                Our admission process has been carefully designed to provide
                a smooth and transparent enrollment experience for parents
                and students. Follow the steps below to begin your journey
                with GEM School.

            </p>

        </div>

    </div>

</section>



<section class="pb-120">

    <div class="container">

        <div class="gem-admission-timeline">

            @foreach($admissionProcess->where('status','active') as $item)

                <div class="gem-admission-item wow fadeInUp">

                    <div class="gem-admission-number">

                        {{ str_pad($item->step_order, 2, '0', STR_PAD_LEFT) }}

                    </div>

                    <div class="gem-admission-card">

                        <div class="gem-admission-icon">

                            <i class="fa-solid {{ $item->icon }}"></i>

                        </div>

                        <div class="gem-admission-content">

                            <h3>
                                {{ $item->title }}
                            </h3>

                            <p>
                                {{ $item->description }}
                            </p>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</section>



<section class="bt-top-category-section section-padding bg-cover"
    style="background-image:url('{{ asset('frontAssets/img/home-1/category/category-bg.jpg') }}');">

    <div class="container">

        <div class="text-center text-white">

            <h2 class="text-white">
                Ready To Begin Your Admission?
            </h2>

            <p class="mt-3 mb-4">

                Join a community committed to academic excellence,
                character development, leadership and future success.

            </p>

            <a href="{{ url('/contact') }}" class="theme-btn">

                Contact Admissions

                <i class="fa-solid fa-arrow-up-right"></i>

            </a>

        </div>

    </div>

</section>

@endsection