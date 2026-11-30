@props(['salary'])

<p class="salary-note">
    <b>~{{ round($salary['avg_salary'] / 1000) }}k €</b>
    <span>{{ __('company.salary_average') }}</span>
    <span>{{ __('company.salary_range', ['min' => round($salary['range_min'] / 1000) . 'k', 'max' => round($salary['range_max'] / 1000) . 'k']) }}</span>
    <span>{{ $salary['offers_count'] === 1 ? __('company.salary_offer') : __('company.salary_offers', ['count' => $salary['offers_count']]) }}</span>
</p>
