
<div style="margin-top: 30px;">
    <h2>Rating dan Ulasan Pemilik</h2>

    <div style="padding: 15px; background: #f0fdf4; border-radius: 8px; margin-bottom: 20px;">
        <p style="margin: 0;">
            <strong style="font-size: 28px; color: #d97706;">
                {{ number_format((float) $averageRating, 1) }}
            </strong>
            <span style="color: #d97706; font-size: 22px;">★</span>
            <span> / 5</span>
        </p>

        <p style="margin-bottom: 0;">
            Berdasarkan {{ $ownerReviews->count() }} ulasan
        </p>
    </div>

    @forelse ($ownerReviews as $review)
        <div style="border-bottom: 1px solid #ddd; padding: 15px 0;">
            <strong>{{ $review->reviewer->name }}</strong>

            <p style="color: #d97706; font-size: 20px; margin: 5px 0;">
                {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
            </p>

            @if ($review->comment)
                <p>{{ $review->comment }}</p>
            @else
                <p><em>Tidak ada komentar.</em></p>
            @endif

            <small style="color: #777;">
                {{ $review->created_at->format('d-m-Y') }}
            </small>
        </div>
    @empty
        <p>Pemilik belum memiliki ulasan.</p>
    @endforelse
</div>
