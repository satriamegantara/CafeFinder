@extends('layouts.app')

@section('title', 'Cafe Wishlist Saya - CafeFinder')

@push('styles')
<style>
.fav-container {
    padding: 3rem 0;
    min-height: 70vh;
}

.fav-header {
    margin-bottom: 3.5rem;
    text-align: center;
    animation: fadeInDown 0.8s ease-out forwards;
}

.fav-title {
    font-size: 2.25rem;
    font-weight: 800;
    background: linear-gradient(to right, var(--coffee-dark) 20%, var(--primary) 40%, var(--primary) 60%, var(--coffee-dark) 80%);
    background-size: 200% auto;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: 0.5rem;
    letter-spacing: -0.01em;
    animation: shine 3s linear infinite, fadeInDown 0.8s ease-out forwards;
}

@keyframes shine {
    to {
        background-position: 200% center;
    }
}

.title-icon {
    display: inline-block;
    color: var(--primary);
    font-size: 2rem;
    margin-left: 0.5rem;
    vertical-align: middle;
    animation: floatIcon 3s ease-in-out infinite;
    -webkit-text-fill-color: initial; /* Override text gradient */
}

@keyframes floatIcon {
    0%, 100% { transform: translateY(0) rotate(0deg); }
    50% { transform: translateY(-8px) rotate(5deg); }
}

.fav-subtitle {
    color: var(--gray-500);
    font-size: 1.15rem;
    margin-top: 0.5rem;
}

@keyframes fadeInDown {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Card Styling (matching explore page) */
.fav-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1.5rem;
}

@media (max-width: 1200px) {
    .fav-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}
@media (max-width: 992px) {
    .fav-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
@media (max-width: 640px) {
    .fav-grid {
        grid-template-columns: 1fr;
    }
}

.cafe-card {
    background: var(--white);
    border-radius: 24px;
    overflow: hidden;
    border: 1px solid var(--gray-200);
    display: flex;
    flex-direction: column;
    height: 100%;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    opacity: 0;
    animation: fadeInUp 0.6s cubic-bezier(0.4, 0, 0.2, 1) forwards;
}

.cafe-card:nth-child(1) { animation-delay: 0.1s; }
.cafe-card:nth-child(2) { animation-delay: 0.2s; }
.cafe-card:nth-child(3) { animation-delay: 0.3s; }
.cafe-card:nth-child(4) { animation-delay: 0.4s; }
.cafe-card:nth-child(5) { animation-delay: 0.5s; }
.cafe-card:nth-child(6) { animation-delay: 0.6s; }
.cafe-card:nth-child(7) { animation-delay: 0.7s; }
.cafe-card:nth-child(8) { animation-delay: 0.8s; }

.cafe-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 36px rgba(0, 0, 0, 0.06);
    border-color: var(--gray-300);
}

.cafe-card-image {
    position: relative;
    height: 180px;
    overflow: hidden;
    background: var(--gray-100);
}

.cafe-card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s;
}

.cafe-card:hover .cafe-card-image img {
    transform: scale(1.08);
}

.cafe-card-badge {
    position: absolute;
    top: 1rem;
    right: 1rem;
    padding: 0.4rem 0.75rem;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(8px);
    border-radius: 50px;
    font-weight: 700;
    font-size: 0.75rem;
    color: var(--gray-800);
}

.cafe-card-fav-btn {
    position: absolute;
    bottom: 1rem;
    right: 1rem;
    width: 38px;
    height: 38px;
    background: var(--white);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    border: none;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transition: all 0.2s;
}

.cafe-card-fav-btn:hover {
    transform: scale(1.1);
}

.cafe-card-fav-btn.active i {
    color: var(--danger) !important;
}

.cafe-card-body {
    padding: 1.25rem;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.cafe-card-location {
    display: flex;
    align-items: center;
    gap: 0.35rem;
    font-size: 0.8125rem;
    color: var(--gray-500);
    margin-bottom: 0.5rem;
}

.cafe-card-title {
    font-size: 1.15rem;
    font-weight: 700;
    color: var(--gray-800);
    margin-bottom: 0.5rem;
    line-height: 1.3;
}

.cafe-card-title a:hover {
    color: var(--primary);
}

.cafe-card-rating {
    display: flex;
    align-items: center;
    gap: 0.35rem;
    margin-bottom: 1rem;
}

.cafe-card-rating i {
    color: #F59E0B;
}

.cafe-card-rating span {
    font-weight: 600;
    color: var(--gray-800);
    font-size: 0.8125rem;
}

.cafe-card-reviews {
    font-size: 0.75rem;
    color: var(--gray-400);
}

.cafe-card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.5rem;
    padding-top: 0.875rem;
    border-top: 1px solid var(--gray-100);
    margin-top: auto;
}

.cafe-card-facilities {
    display: flex;
    gap: 0.35rem;
    flex-wrap: wrap;
}

.cafe-card-facility {
    padding: 0.35rem 0.65rem;
    background: rgba(74, 52, 42, 0.04);
    border-radius: 8px;
    font-size: 0.7rem;
    color: var(--coffee-dark);
    font-weight: 700;
    border: 1px solid rgba(74, 52, 42, 0.02);
    white-space: nowrap;
}

.empty-state {
    text-align: center;
    padding: 5rem 2rem;
    background: var(--white);
    border-radius: 32px;
    border: 1px solid var(--gray-200);
    max-width: 500px;
    margin: 2rem auto;
}

.empty-icon {
    width: 80px;
    height: 80px;
    background: rgba(74, 52, 42, 0.08);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    color: var(--primary);
}
</style>
@endpush

@section('content')
<div class="container fav-container">
    <div class="fav-header">
        <h1 class="fav-title">
            Cafe Wishlist Saya
            <i class="far fa-bookmark title-icon"></i>
        </h1>
        <p class="fav-subtitle">Daftar kafe yang telah Anda simpan ke wishlist Anda.</p>
    </div>

    @if($cafes->count() > 0)
    <div class="fav-grid">
        @foreach($cafes as $cafe)
        <div class="cafe-card" id="cafe-card-{{ $cafe->id }}">
            <div class="cafe-card-image">
                <a href="{{ route('cafes.show', $cafe) }}">
                    <img src="{{ $cafe->image ?? 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=600' }}" alt="{{ $cafe->name }}">
                </a>
                <div class="cafe-card-badge">{{ $cafe->formatted_price_range }}</div>
                
                <button class="cafe-card-fav-btn active" onclick="toggleFavorite(this, {{ $cafe->id }})">
                    <i class="fas fa-bookmark text-red-500"></i>
                </button>
            </div>
            <div class="cafe-card-body">
                <div class="cafe-card-location">
                    <i class="fas fa-map-marker-alt"></i>
                    {{ $cafe->city }}
                </div>
                <h3 class="cafe-card-title">
                    <a href="{{ route('cafes.show', $cafe) }}">{{ $cafe->name }}</a>
                </h3>
                <div class="cafe-card-rating">
                    <i class="fas fa-star"></i>
                    <span>{{ number_format($cafe->average_rating, 1) }}</span>
                    <span class="cafe-card-reviews">({{ $cafe->review_count }} ulasan)</span>
                </div>
                <div class="cafe-card-footer">
                    <div class="cafe-card-facilities">
                        @foreach($cafe->facilities->take(2) as $fac)
                            <span class="cafe-card-facility" title="{{ $fac->name }}">{{ $fac->name }}</span>
                        @endforeach
                    </div>
                    <div style="font-size: 0.7rem; font-weight: 700; color: var(--primary); background: rgba(74, 52, 42, 0.08); padding: 0.35rem 0.65rem; border-radius: 8px; border: 1px solid rgba(74, 52, 42, 0.05); white-space: nowrap;">
                        {{ $cafe->vibe_array[0] ?? 'Cafe' }}
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div style="margin-top: 3rem;">
        {{ $cafes->links() }}
    </div>
    @else
    <div class="empty-state">
        <div class="empty-icon">
            <i class="far fa-bookmark" style="font-size: 2.5rem;"></i>
        </div>
        <h2 style="font-size: 1.5rem; font-weight: 700; color: var(--gray-800); margin-bottom: 0.75rem;">Wishlist Anda Kosong</h2>
        <p class="text-muted" style="margin-bottom: 2rem; line-height: 1.6;">Anda belum menandai kafe mana pun sebagai wishlist. Mulai jelajahi kafe terbaik untuk menemukan tempat impian Anda!</p>
        <a href="{{ route('cafes.index') }}" class="btn btn-primary">
            Jelajahi Kafe Sekarang
        </a>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    function toggleFavorite(button, cafeId) {
        button.disabled = true;
        fetch(`/cafes/${cafeId}/favorite`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data && !data.active) {
                // If removed, fade out card and remove from DOM
                const card = document.getElementById(`cafe-card-${cafeId}`);
                card.style.opacity = '0';
                card.style.transform = 'scale(0.9)';
                card.style.transition = 'all 0.3s ease';
                setTimeout(() => {
                    card.remove();
                    // If no cards left, reload to show empty state
                    const grid = document.querySelector('.fav-grid');
                    if (grid && grid.children.length === 0) {
                        window.location.reload();
                    }
                }, 300);
            }
        })
        .catch(err => console.error(err))
        .finally(() => {
            button.disabled = false;
        });
    }
</script>
@endpush
