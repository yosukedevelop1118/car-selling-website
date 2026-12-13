<div class="card">
  <div class="cars-header">{{ $title }}</div>
  @if ($slot->isEmpty())
    <p>Please provide some content</p>
  @else
    {{ $slot }}
  @endif
  <div class="card-footer">{{ $footer }}</div>
</div>