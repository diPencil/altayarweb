@extends($activeTemplate . 'layouts.frontend')
@section('content')
@php
    $testimonialContent = getContent('testimonial.content', true);
    $professions = $approvedFeedback->pluck('profession')->filter()->unique()->sort()->values();
    $cities = collect(config('client_feedback.cities'))
        ->merge($approvedFeedback->pluck('city'))
        ->filter()
        ->unique()
        ->sort()
        ->values();
    $customTestimonials = $approvedFeedback->toBase()
        ->map(fn ($feedback) => $feedback->testimonial())
        ->all();
@endphp


<section class="testimonial-section py-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="section-content mb-50">
                    <div class="title-wrap text-center">
                        <h6 class="heading third--font text-center fs--32 fw--700 text--base mb-0" dir="auto">
                            {{ getLangContent($testimonialContent?->data_values, 'title') }}
                        </h6>
                        <h2 class="title text-center mb-3 fs--40 fw--800 wow animate__animated animate__fadeInUp splite-text"
                            data-splitting data-wow-delay="0.2s" dir="auto">
                            {{ getLangContent($testimonialContent?->data_values, 'heading') }}
                        </h2>
                        <p class="subtitle wow animate__animated animate__fadeInUp text-center fs-16 fw--400 mx-auto"
                            data-wow-delay="0.3s" dir="auto" style="max-width: 800px;">
                            {{ getLangContent($testimonialContent?->data_values, 'sub_heading') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        @include($activeTemplate . 'components.client_feedback_form')

        <div class="row g-4 align-items-stretch">
            @foreach($customTestimonials as $item)
            <div class="col-xl-4 col-lg-6 col-md-6 d-flex align-items-stretch">
                <div class="testimonial-item style-two h-100 w-100 p-4 shadow-sm border rounded bg-white d-flex flex-column">
                    <div class="testimonial-content">
                        <div class="quote-icon mb-1 text-center">
                             <h1 class="text--base" style="font-family: 'none'; font-size: 80px; line-height: 1; opacity: 0.2; margin-bottom: -20px;">"</h1>
                        </div>
                        <p class="description fs--16 text-center italic mb-4 flex-grow-1" dir="auto">{{ $item['description'] }}</p>

                        <div class="testimonial-user d-flex align-items-center justify-content-center flex-column mt-auto">
                            <div class="user-thumb mb-3">
                                <img src="{{ $item['image'] }}" alt="user" class="rounded-circle border border-2 border--base" style="width: 70px; height: 70px; object-fit: contain; padding: 5px;">
                            </div>
                            <div class="user-info text-center">
                                <h6 class="name mb-1 fw--700" dir="auto">{{ $item['name'] }}</h6>
                                <span class="designation fs--14 text--muted" dir="auto">{{ $item['designation'] }}</span>
                                <div class="rating mt-2">
                                    @for($i=0; $i<$item['star_count']; $i++)
                                        <i class="fas fa-star text--warning"></i>
                                    @endfor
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

<style>
    .testimonial-item {
        transition: all 0.3s ease;
    }
    .testimonial-item:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.1) !important;
    }
    .text--warning {
        color: #ffc107;
    }
    .description.italic {
        font-style: italic;
        line-height: 1.6;
        color: #555;
    }
    .border--base {
        border-color: #f7941d !important; /* Adjust based on your theme color */
    }
</style>
@endsection
