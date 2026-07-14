<section class="admission-process-section">

    <div class="container">

        <div class="section-title text-center">

            <h6>
                Admission Process
            </h6>

            <h2>
                Start Your Journey With GEM
            </h2>

            <p class="mt-3 mx-auto" style="max-width:700px;">
                Joining GEM is simple and transparent. Follow our admission process
                and take the first step towards an exceptional educational experience.
            </p>

        </div>

        <div class="admission-timeline">

            @foreach($process->take(4) as $item)

                <div class="admission-card">

                    <div class="step-number">
                        {{ $item->step_order }}
                    </div>

                    <div class="icon">

                        <i class="fa-solid {{ $item->icon }}"></i>

                    </div>

                    <h4>
                        {{ $item->title }}
                    </h4>

                    <p>
                        {{ Str::limit(strip_tags($item->description), 80) }}
                    </p>

                </div>

            @endforeach

        </div>

        <div class="text-center mt-5">

            <a href="{{ url('/admission') }}" class="theme-btn">

                Learn More About Admissions

                <i class="fa-solid fa-arrow-up-right"></i>

            </a>

        </div>

    </div>

</section>