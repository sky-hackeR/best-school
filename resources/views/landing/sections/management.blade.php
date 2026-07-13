<!-- Management Team Section Start -->
<section class="bt-team-section section-padding bg-cover" style="background-image:url('{{ asset('frontAssets/img/home-1/team/team-bg.jpg') }}');">

    <div class="container">

        <div class="section-title text-center">
            <h6 class="wow fadeInUp">Management Team</h6>
            <h2 class="wow fadeInUp" data-wow-delay=".2s">
                The Leadership Driving Our Vision
            </h2>
        </div>

        <div class="position-relative mt-5">

            <div class="management-prev">
                <i class="fa-solid fa-arrow-left"></i>
            </div>

            <div class="management-next">
                <i class="fa-solid fa-arrow-right"></i>
            </div>

            <div class="swiper management-slider">

                <div class="swiper-wrapper">

                    @foreach($management as $item)

                        <div class="swiper-slide">

                            <div class="bt-team-box-items">

                                <div class="bt-image" style="overflow:hidden;">

                                    <img src="{{ asset($item->image) }}"
                                        alt="{{ $item->name }}"
                                        class="w-100"
                                        style="height:400px;object-fit:cover;display:block;">

                                    <div class="bt-content">
                                        <h4>{{ $item->name }}</h4>
                                        <p>{{ $item->role }}</p>
                                    </div>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

        </div>

    </div>

</section>
<script>

document.addEventListener('DOMContentLoaded', function(){

    new Swiper('.management-slider', {

        loop:true,

        speed:800,

        spaceBetween:30,

        autoplay:{
            delay:4000,
            disableOnInteraction:false,
        },

        navigation:{
            nextEl:'.management-next',
            prevEl:'.management-prev',
        },

        breakpoints:{
            0:{
                slidesPerView:1
            },
            576:{
                slidesPerView:2
            },
            992:{
                slidesPerView:3
            },
            1200:{
                slidesPerView:4
            }
        }

    });

});

</script>