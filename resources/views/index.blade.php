@extends('layouts.app')

@section('content')

@if($isProcessing)
<div class="alert alert-info border-0 shadow-sm d-flex align-items-center mb-4">
    <div class="spinner-grow spinner-grow-sm text-info me-3"></div>
    <div class="text-start w-100">
        <strong>نظام الجمع يعمل حالياً...</strong>
        <span class="small d-block text-muted">يتم الآن سحب الدورات من يوتيوب</span>
    </div>
</div>

<script>
    setTimeout(() => location.reload(), 20000);
</script>
@endif

<div class="card card-custom p-4 mb-5">
    <div class="row align-items-center">

        <div class="col-md-8">
            <p class="text-start small text-muted">أدخل التصنيفات</p>

            <textarea name="categories" form="scraperForm"
                class="form-control text-start"
                rows="5"
                placeholder="التسويق&#10;البرمجة&#10;الجرافيكس"
                required></textarea>
        </div>

        <div class="col-md-4 text-center mt-4">

            <form method="POST" action="/fetch" id="scraperForm">
                @csrf

                <button type="submit" class="btn-start w-100" id="submitBtn" {{ $isProcessing ? 'disabled' : '' }}>
                    <span id="btnText">▶ ابدأ الجمع</span>
                    <span id="btnLoader" class="spinner-border spinner-border-sm d-none"></span>
                </button>

                <button type="button" class="btn-stop w-100">⏹ إيقاف</button>
            </form>

        </div>

    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">

    <div class="text-start">
        <h4 class="fw-bold mb-1">الدورات المكتشفة</h4>
        <small class="text-muted">
            {{ $playlists->total() }} دورة
        </small>
    </div>
    @if($categoriesStats->count() > 0)

    <div class="d-flex gap-2 flex-wrap">

        <a href="{{ url('/') }}"
            class="filter-badge {{ !request('category') ? 'active' : '' }}">
            الكل
        </a>

        @foreach($categoriesStats as $stat)
        <a href="{{ url('/?category=' . urlencode($stat->category_name)) }}"
            class="filter-badge {{ request('category') == $stat->category_name ? 'active' : '' }}">
            {{ $stat->category_name }} ({{ $stat->total }})
        </a>
        @endforeach

    </div>
    @endif
</div>

<div class="row g-4">

    @forelse($playlists as $playlist)

    <div class="col-xl-3 col-lg-4 col-md-6">
        <div class="course-card">

            <div class="thumbnail-container">
                <img src="{{ $playlist->thumbnail }}">
                <span class="badge-count">24 درس</span>
                <span class="duration-tag">5 ساعات</span>
            </div>

            <div class="card-body text-start">
                <h6>{{ $playlist->title }}</h6>
                <p class="text-muted small">{{ $playlist->channel_name }}</p>

                <div class="d-flex justify-content-between mt-2">
                    <span class="badge bg-light text-danger">{{ $playlist->category }}</span>
                    <small class="text-muted">125K مشاهدة</small>
                </div>
            </div>

        </div>
    </div>

    @empty

    <div class="text-center py-5">
        <p class="text-muted">لا توجد نتائج</p>
    </div>

    @endforelse

</div>

<div class="d-flex justify-content-center mt-5">
    {{ $playlists->links('pagination::bootstrap-5') }}
</div>

<script>
    document.getElementById('scraperForm').onsubmit = function() {
        btnText.classList.add('d-none');
        btnLoader.classList.remove('d-none');
        submitBtn.disabled = true;
    };
</script>

@endsection