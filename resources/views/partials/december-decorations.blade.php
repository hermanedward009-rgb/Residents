@if($decemberSeason ?? false)
    <div class="portal-snowflakes" aria-hidden="true">
        @foreach([1,3,5,7,9,11,13,15,17,19,21,23,25,27,29,31,33,35,37,39,41,43,45,47,49,51,53,55,57,59,61,63,65,67,69,71,73,75,77,79,81,83,85,87,89,91,93,95,97,99] as $i => $left)
            <span class="portal-snowflake portal-snowflake--{{ ($i % 14) + 1 }}" style="left: {{ $left }}%;">❄</span>
        @endforeach
        @foreach([4,8,12,16,20,24,28,32,36,40,44,48,52,56,60,64,68,72,76,80] as $i => $left)
            <span class="portal-snowflake portal-snowflake--{{ (($i + 3) % 14) + 1 }}" style="left: {{ $left }}%;">✨</span>
        @endforeach
    </div>
    <div class="portal-festive-corners" aria-hidden="true">
        <span class="portal-festive-corner portal-festive-corner--tl">🎅</span>
        <span class="portal-festive-corner portal-festive-corner--tr">🎄</span>
        <span class="portal-festive-corner portal-festive-corner--bl">🎁</span>
        <span class="portal-festive-corner portal-festive-corner--br">⭐</span>
    </div>
    <div class="portal-santa-float" aria-hidden="true">🎅</div>
    <div class="portal-festive-bunting" aria-hidden="true">
        <span>🎅</span><span>⛄</span><span>🔔</span><span>🕯️</span><span>🍪</span><span>🎁</span><span>❄️</span><span>🦌</span>
    </div>
    <div class="portal-mobile-festive-bar d-lg-none" aria-hidden="true">
        <span class="portal-mobile-festive-bar__lights" aria-hidden="true"></span>
        <span>🎄 Season's greetings from Block L · Merry Christmas</span>
    </div>
@endif