@if (session('success'))
    <div class="container">
        <div style="background: #e7f6ec; color: #146c2e; border: 1px solid #9fd3ae; padding: 12px 16px; margin: 16px 0; border-radius: 6px;">
            {{ session('success') }}
        </div>
    </div>
@endif

@if (session('error'))
    <div class="container">
        <div style="background: #fdecec; color: #8a1f1f; border: 1px solid #f0b4b4; padding: 12px 16px; margin: 16px 0; border-radius: 6px;">
            {{ session('error') }}
        </div>
    </div>
@endif