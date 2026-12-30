{{--
    AURA's look on a page that stands alone: it is reached from a letter or a payment page, may have no session and must not depend on a
    theme's layout. Colours, letters and the ground only; the page keeps its own words and controls. Light or dark is what this browser chose in the shop.
--}}
@use('App\Services\Theme\AuraIdentity')
<script>try { document.documentElement.dataset.lkMode = localStorage.getItem('lk-mode') === 'dark' ? 'dark' : 'light'; } catch (unavailable) {}</script>
<style>
    @font-face { font-family: '{{ AuraIdentity::ARABIC }}'; font-weight: 400; font-display: swap; {{ AuraIdentity::ARABIC_MEASURE }} src: url("{{ dynamicAsset(path: 'public/assets/aura/fonts/' . AuraIdentity::ARABIC_FILE . '-arabic-400-normal.woff2') }}") format("woff2"); unicode-range: U+0600-06FF, U+0750-077F, U+FB50-FDFF, U+FE70-FEFC; }
    @font-face { font-family: '{{ AuraIdentity::ARABIC }}'; font-weight: 700; font-display: swap; {{ AuraIdentity::ARABIC_MEASURE }} src: url("{{ dynamicAsset(path: 'public/assets/aura/fonts/' . AuraIdentity::ARABIC_FILE . '-arabic-700-normal.woff2') }}") format("woff2"); unicode-range: U+0600-06FF, U+0750-077F, U+FB50-FDFF, U+FE70-FEFC; }
    @font-face { font-family: '{{ AuraIdentity::LATIN }}'; font-weight: 100 900; font-display: swap; src: url("{{ dynamicAsset(path: 'public/assets/aura/fonts/' . AuraIdentity::LATIN_FILE . '-latin-wght-normal.woff2') }}") format("woff2"); }
    :root { --letters: '{{ AuraIdentity::LATIN }}', '{{ AuraIdentity::ARABIC }}', system-ui, sans-serif; }
    :root { --ground: #FAF2E7; --ink: #3A2317; --strong: #4B2513; --soft: #776055; --card: rgb(253 251 244 / .92); --edge: rgb(255 255 255 / .7); --shade: rgb(75 37 19 / .5); --line: #DFCCC2; --fill: #F7EBDE; --paper: #FDFBF4; --press: #4B2513; --on-press: #FAF2E7; --press-near: #7D4121; --gold: #D89B71; --good: #1A6340; --good-fill: #DDEFE3; --bad: #8E1F3D; --bad-fill: #F7E0E3; --warn: #764506; --warn-fill: #F7E6CB; color-scheme: light; }
    [data-lk-mode="dark"] { --ground: #1D0F07; --ink: #F7E7DE; --strong: #FCF3EA; --soft: #CFC1B8; --card: rgb(41 24 16 / .92); --edge: rgb(250 242 231 / .2); --shade: rgb(0 0 0 / .7); --line: #684E42; --fill: #4A2514; --paper: #342016; --press: #E6C1A5; --on-press: #3A2317; --press-near: #EDD5C2; --good: #6CDC9E; --good-fill: #19412C; --bad: #F2AFBC; --bad-fill: #581527; --warn: #EFCF9E; --warn-fill: #4B332E; color-scheme: dark; }
    * { box-sizing: border-box; }
    body { display: grid; grid-template-columns: minmax(0, 1fr); place-items: center; min-height: 100vh; margin: 0; padding: 24px 16px; background: var(--ground) url("{{ dynamicAsset(path: 'public/assets/aura/scene/light-wide.webp') }}") center / cover fixed; color: var(--ink); font-family: var(--letters); line-height: 1.7; }
    .lk-card { width: min(480px, 100%); padding: 32px 28px; border: 1px solid var(--edge); border-radius: 28px; background: var(--card); box-shadow: 0 30px 70px -30px var(--shade); text-align: center; }
    .lk-card::before { content: ""; display: block; width: 168px; height: {{ round(168 / AuraIdentity::LOGO_SHAPE) }}px; margin: 0 auto 20px; background: url("{{ dynamicAsset(path: 'public/assets/aura/brand/aura-logo-on-light.svg') }}") center / contain no-repeat; }
    [data-lk-mode="dark"] body { background-image: url("{{ dynamicAsset(path: 'public/assets/aura/scene/dark-wide.webp') }}"); }
    [data-lk-mode="dark"] .lk-card::before { background-image: url("{{ dynamicAsset(path: 'public/assets/aura/brand/aura-logo-on-dark.svg') }}"); }
    .lk-card :is(h1, h2) { margin: 0 0 12px; color: var(--strong); font-size: 21px; font-weight: 700; line-height: 1.5; }
    .lk-card p { margin: 0 0 10px; color: var(--soft); font-size: 15px; }
    .lk-card a:not(.lk-button) { color: var(--strong); font-weight: 700; }
    .lk-button { display: inline-flex; align-items: center; justify-content: center; min-height: 48px; margin-top: 14px; padding: 10px 30px; border: 1.5px solid var(--press); border-radius: 999px; background: var(--press); color: var(--on-press); font: 700 15px/1.4 var(--letters); text-decoration: none; cursor: pointer; }
    .lk-button:hover { background: var(--press-near); }
    .lk-button--quiet { border-color: var(--line); background: none; color: var(--strong); }
    .lk-button--quiet:hover { background: var(--fill); }
    :is(.lk-button, .lk-card a, .lk-card input):focus-visible { outline: 3px solid var(--strong); outline-offset: 2px; }
    .lk-wait { width: 44px; height: 44px; margin: 0 auto 20px; border: 3px solid var(--line); border-top-color: var(--press); border-radius: 50%; animation: lk-wait 1s linear infinite; }
    @keyframes lk-wait { to { transform: rotate(360deg); } }
    @media (prefers-reduced-motion: reduce) { .lk-wait { animation: none; } }
</style>
