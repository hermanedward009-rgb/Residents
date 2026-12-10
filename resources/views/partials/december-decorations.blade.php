@if($decemberSeason ?? false)
    <div class="portal-snowflakes" aria-hidden="true">
        @foreach([2,6,10,14,18,22,26,30,34,38,42,46,50,54,58,62,66,70,74,78,82,86,90,94,97] as $i => $left)
            <span class="portal-snowflake portal-snowflake--{{ ($i % 14) + 1 }}" style="left: {{ $left }}%;">❄</span>
        @endforeach
    </div>
    <div class="portal-festive-corners" aria-hidden="true">
        <span class="portal-festive-corner portal-festive-corner--tl">🎄</span>
        <span class="portal-festive-corner portal-festive-corner--tr">✨</span>
        <span class="portal-festive-corner portal-festive-corner--bl">🎁</span>
        <span class="portal-festive-corner portal-festive-corner--br">⭐</span>
    </div>
    <div class="portal-mobile-festive-bar d-lg-none" aria-hidden="true">
        <span>🎄 Season's greetings from Block L</span>
    </div>
@endif