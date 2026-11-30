@props(['salary'])

<p class="salary-note">
    <b>~{{ round($salary['avg_salary'] / 1000) }}k €</b>
    <span>avg. salary</span>
    <span>{{ round($salary['range_min'] / 1000) }}k – {{ round($salary['range_max'] / 1000) }}k € range</span>
    <span>{{ $salary['offers_count'] }} {{ Str::plural('offer', $salary['offers_count']) }} with salary data</span>
</p>
