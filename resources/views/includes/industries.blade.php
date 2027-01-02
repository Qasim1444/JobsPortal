<section class="section jp-categories" aria-labelledby="jp-categories-title">
    <div class="container-fluid">
        <div class="jp-categories__heading">
            <span class="jp-section-badge">{{ __('Job Categories') }}</span>
            <h2 id="jp-categories-title">{{ __('Browse jobs by category') }}</h2>
            <p>{{ __('Explore job opportunities across different fields and find the right fit for your skills.') }}</p>
        </div>

        @if(isset($topIndustryIds) && count($topIndustryIds))
            <div class="jp-categories__grid">
                @foreach(array_slice($topIndustryIds, 0, 8, true) as $industry_id => $num_jobs)
                    <?php
                    $industry = App\Industry::where('industry_id', '=', $industry_id)->lang()->active()->first();
                    $industryName = $industry ? strtolower($industry->industry) : '';
                    $industryIcon = 'fa-briefcase';
                    $industryTone = 'purple';
                    if (strpos($industryName, 'market') !== false) { $industryIcon = 'fa-bullhorn'; $industryTone = 'green'; }
                    elseif (strpos($industryName, 'finance') !== false || strpos($industryName, 'account') !== false) { $industryIcon = 'fa-coins'; }
                    elseif (strpos($industryName, 'human') !== false || strpos($industryName, 'resource') !== false) { $industryIcon = 'fa-users'; $industryTone = 'green'; }
                    elseif (strpos($industryName, 'engineer') !== false) { $industryIcon = 'fa-cog'; $industryTone = 'green'; }
                    elseif (strpos($industryName, 'health') !== false || strpos($industryName, 'medical') !== false) { $industryIcon = 'fa-heartbeat'; }
                    elseif (strpos($industryName, 'design') !== false) { $industryIcon = 'fa-pen-nib'; $industryTone = 'green'; }
                    elseif (strpos($industryName, 'sale') !== false) { $industryIcon = 'fa-chart-bar'; }
                    elseif (strpos($industryName, 'software') !== false || strpos($industryName, 'technology') !== false || strpos($industryName, 'information') !== false) { $industryIcon = 'fa-laptop-code'; }
                    ?>
                    @if(null !== $industry)
                        <a class="jp-category-card" href="{{ route('job.list', ['industry_id[]' => $industry->industry_id]) }}" title="{{ $industry->industry }}">
                            <span class="jp-category-card__icon jp-category-card__icon--{{ $industryTone }}"><i class="fas {{ $industryIcon }}" aria-hidden="true"></i></span>
                            <span class="jp-category-card__name">{{ $industry->industry }}</span>
                            <i class="fas fa-chevron-right jp-category-card__arrow" aria-hidden="true"></i>
                        </a>
                    @endif
                @endforeach
            </div>
        @endif
    </div>
</section>
