{{-- Only what a mail program that reads the head can add: the night, the narrow phone and the shop's own letters. Everything else stands on the parts themselves (LetterLook). --}}
@use('App\Services\Theme\AuraIdentity')
<style>
    @font-face { font-family: '{{ AuraIdentity::ARABIC }}'; font-weight: 400; {{ AuraIdentity::ARABIC_MEASURE }} src: url('{{ dynamicAsset(path: 'public/assets/aura/fonts/' . AuraIdentity::ARABIC_FILE . '-arabic-400-normal.woff2') }}') format('woff2'); unicode-range: U+0600-06FF, U+FE70-FEFF; }
    @font-face { font-family: '{{ AuraIdentity::ARABIC }}'; font-weight: 700; {{ AuraIdentity::ARABIC_MEASURE }} src: url('{{ dynamicAsset(path: 'public/assets/aura/fonts/' . AuraIdentity::ARABIC_FILE . '-arabic-700-normal.woff2') }}') format('woff2'); unicode-range: U+0600-06FF, U+FE70-FEFF; }
    @font-face { font-family: '{{ AuraIdentity::ARABIC }}'; font-weight: 400; {{ AuraIdentity::ARABIC_MEASURE }} src: url('{{ dynamicAsset(path: 'public/assets/aura/fonts/' . AuraIdentity::ARABIC_FILE . '-latin-400-normal.woff2') }}') format('woff2'); unicode-range: U+0000-00FF, U+2000-206F; }
    @font-face { font-family: '{{ AuraIdentity::ARABIC }}'; font-weight: 700; {{ AuraIdentity::ARABIC_MEASURE }} src: url('{{ dynamicAsset(path: 'public/assets/aura/fonts/' . AuraIdentity::ARABIC_FILE . '-latin-700-normal.woff2') }}') format('woff2'); unicode-range: U+0000-00FF, U+2000-206F; }
</style>
<style>
    @media (max-width: 480px) {
        .lk-mail-around { padding: 0 !important; }
        .lk-mail-sheet { border-radius: 0 !important; }
        .lk-mail-title { font-size: 24px !important; }
        .lk-mail-said { padding: 2px 18px 28px !important; }
        .lk-mail-body { padding: 26px 18px 20px !important; }
        .lk-mail-paper { padding: 18px 14px 10px !important; }
        .lk-mail-press { width: 100% !important; }
        .lk-mail-press-word { display: block !important; padding: 15px 16px !important; }
        .lk-mail-code { font-size: 32px !important; letter-spacing: 6px !important; }
        .lk-mail-sum { font-size: 23px !important; }
    }
    @media (prefers-color-scheme: dark) {
        .lk-mail-page { background-color: #1d0d08 !important; }
        .lk-mail-sheet, .lk-mail-notch { background-color: #351f14 !important; }
        .lk-mail-body, .lk-mail-text, .lk-mail-words, .lk-mail-words *, .lk-mail-heading, .lk-mail-goods, .lk-mail-goods-price, .lk-mail-line-says, .lk-mail-sum-name, .lk-mail-sum, .lk-mail-label { color: #f4ebdc !important; }
        .lk-mail-quiet, .lk-mail-detail, .lk-mail-line-name, .lk-mail-way { color: #cab6a8 !important; }
        .lk-mail-link, .lk-mail-words a { color: #eecaaa !important; }
        .lk-mail-paper { background-color: #4b2716 !important; }
        .lk-mail-torn { background-image: url('{{ dynamicAsset(path: 'public/assets/aura/mail/edge-night.png') }}') !important; }
        .lk-mail-ruled { border-color: #775545 !important; }
        .lk-mail-note { border-color: #5c3a2a !important; }
    }
</style>
