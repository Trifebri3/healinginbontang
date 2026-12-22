{{-- Reusable Stats & Favorite Banner for Berita & Konten Admin Pages --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 200px), 1fr)); gap: 12px; margin-bottom: 20px;">
    @foreach($cards as $card)
        <div style="background: #ffffff; border: 1px solid {{ !empty($card['highlight']) ? '#bae6fd' : '#e2e8f0' }}; border-left: 4px solid {{ $card['color'] ?? '#0284c7' }}; border-radius: 12px; padding: 14px 16px; box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);">
            <div style="font-size: 0.72rem; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 4px;">
                {{ $card['label'] }}
            </div>
            <div style="font-size: {{ !empty($card['small_value']) ? '0.95rem' : '1.4rem' }}; font-weight: 800; color: #0f172a; line-height: 1.25; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $card['value'] }}">
                {{ $card['value'] }}
            </div>
            @if(!empty($card['sub']))
                <div style="font-size: 0.75rem; color: {{ $card['color'] ?? '#0284c7' }}; font-weight: 700; margin-top: 3px;">
                    {{ $card['sub'] }}
                </div>
            @endif
        </div>
    @endforeach
</div>
