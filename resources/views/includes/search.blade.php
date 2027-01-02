<?php $widget = widget(5); ?>

<section class="searchwrap jp-hero-wrap">
    <div class="container-fluid">
        <div class="jp-hero">
            <div class="jp-hero__content">
                <div class="bxsrctxt">
                    @if(Auth::guard('company')->check())
                        <h1>{{ __('Find top skilled') }} <span>{{ __('candidates.') }}</span></h1>
                        <p>{{ __('Simply enter your resume criteria to instantly search from millions of live, top quality resumes') }}</p>
                    @else
                        <h1>{{ __('Ready to find your') }} <span>{{ __('dream job?') }}</span></h1>
                        <p>{{ __('Search thousands of job opportunities, connect with top companies, and take the next step in your career.') }}</p>
                    @endif
                </div>

                <div class="searchbarbt jp-hero__search {{ Auth::guard('company')->check() ? 'jp-hero__search--employer' : '' }}">
                    @include('includes.search_form')
                </div>

                <div class="jp-hero__proof" aria-label="Job portal highlights">
                    <div class="jp-hero__proof-item"><i class="fas fa-briefcase" aria-hidden="true"></i><span>{{ __('Thousands of') }}<br>{{ __('Job Openings') }}</span></div>
                    <div class="jp-hero__proof-item"><i class="far fa-building" aria-hidden="true"></i><span>{{ __('Top') }}<br>{{ __('Companies') }}</span></div>
                    <div class="jp-hero__proof-item"><i class="fas fa-users" aria-hidden="true"></i><span>{{ __('Build Your') }}<br>{{ __('Career') }}</span></div>
                </div>
            </div>

            <div class="jp-hero__vacancy" aria-hidden="true">
                <span class="jp-hero__vacancy-icon"><i class="fas fa-briefcase"></i></span>
                <span class="jp-hero__vacancy-copy"><small>{{ __('New Vacancy') }}</small><strong>{{ __('Senior Software Engineer') }}</strong><em><i class="fas fa-map-marker-alt"></i> {{ __('Remote') }} <b>·</b> <i class="far fa-building"></i> {{ __('TechCorp') }}</em></span>
                <i class="fas fa-chevron-right jp-hero__vacancy-arrow"></i>
            </div>
        </div>
    </div>
</section>
