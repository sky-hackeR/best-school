<section class="student-life-section section-padding">
    <div class="container">

        <div class="section-title text-center">
            <h6 class="wow fadeInUp">Student Life</h6>

            <h2 class="wow fadeInUp" data-wow-delay=".2s">
                Beyond The Classroom
            </h2>

            <p class="mt-3 wow fadeInUp" data-wow-delay=".3s">
                At GEM School, education extends beyond academics. Students are encouraged
                to explore their talents, build leadership skills, develop practical abilities,
                and enjoy a vibrant school community.
            </p>
        </div>

        @php
            $club = $studentLives->where('type','club')->where('status','active')->first();
            $skill = $studentLives->where('type','skill')->where('status','active')->first();
            $boarding = $studentLives->where('type','boarding')->where('status','active')->first();
        @endphp

        <div class="row g-4 mt-5">

            @if($club)
            <div class="col-lg-4 col-md-6 wow fadeInUp">
                <div class="student-life-card">
                    <div class="student-life-image">
                        <img src="{{ asset($club->image) }}" alt="{{ $club->title }}">
                        <span class="student-life-badge club">
                            Clubs & Activities
                        </span>
                    </div>

                    <div class="student-life-content">
                        <h4>{{ $club->title }}</h4>

                        <p>
                            {{ Str::limit(strip_tags($club->description),120) }}
                        </p>

                        <a href="{{ url('/studentLives') }}" class="student-life-link">
                            Explore Activities
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endif

            @if($skill)
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                <div class="student-life-card">
                    <div class="student-life-image">
                        <img src="{{ asset($skill->image) }}" alt="{{ $skill->title }}">
                        <span class="student-life-badge skill">
                            Skill Acquisition
                        </span>
                    </div>

                    <div class="student-life-content">
                        <h4>{{ $skill->title }}</h4>

                        <p>
                            {{ Str::limit(strip_tags($skill->description),120) }}
                        </p>

                        <a href="{{ url('/studentLives') }}" class="student-life-link">
                            Discover Skills
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endif

            @if($boarding)
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".4s">
                <div class="student-life-card">
                    <div class="student-life-image">
                        <img src="{{ asset($boarding->image) }}" alt="{{ $boarding->title }}">
                        <span class="student-life-badge boarding">
                            Boarding Life
                        </span>
                    </div>

                    <div class="student-life-content">
                        <h4>{{ $boarding->title }}</h4>

                        <p>
                            {{ Str::limit(strip_tags($boarding->description),120) }}
                        </p>

                        <a href="{{ url('/studentLives') }}" class="student-life-link">
                            View Facilities
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endif

        </div>

        <div class="text-center mt-5 wow fadeInUp">
            <a href="{{ url('/studentLives') }}" class="theme-btn">
                Explore Student Life
                <i class="fa-solid fa-arrow-up-right"></i>
            </a>
        </div>

    </div>
</section>