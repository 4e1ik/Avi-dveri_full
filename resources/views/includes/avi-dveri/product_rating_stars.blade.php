@php
    $rating = $product->rating_avg;
    $hasRating = $rating !== null;
    $filled = $hasRating ? (int) round((float) $rating) : 0;
    $centered = $centered ?? false;
    $label = $hasRating
        ? 'Средняя оценка ' . number_format((float) $rating, 1, '.', '') . ' из 5'
        : 'Нет отзывов';
@endphp
<div class="review-item__rating product-rating-stars{{ $centered ? ' product-rating-stars--center' : '' }}"
    aria-label="{{ $label }}">
    @for ($i = 1; $i <= 5; $i++)
        <span class="review-item__star {{ $i <= $filled ? 'active' : '' }}">★</span>
    @endfor
</div>
