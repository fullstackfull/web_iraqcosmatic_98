<?php

namespace App\Services\Theme;

/** Who this shop is. Written by scripts/brand/apply.php from brand/brand.json: change that file, never this one. */
final class AuraIdentity
{
    public const NAME = 'IRQ Cosmetics';
    public const NAME_IN_ARABIC = 'آي آر كيو كوزمتكس';
    public const SHORT_NAME = 'IRQ';

    /** The letters of a page in Arabic. The files of the site are called after FILE, those of the printed documents after STATIC; ID is the word the studio and the documents know the family by, MEASURE what sets it to the measure the look was drawn in. */
    public const ARABIC = 'Kufam';
    public const ARABIC_FILE = 'kufam';
    public const ARABIC_STATIC = 'Kufam';
    public const ARABIC_ID = 'kufam';
    public const ARABIC_MEASURE = 'size-adjust: 90%; ascent-override: 81.7%; descent-override: 29.4%; line-gap-override: 22.2%;';

    /** The letters of a page in English. */
    public const LATIN = 'Montserrat';
    public const LATIN_FILE = 'montserrat';
    public const LATIN_ID = 'montserrat';

    /** How wide the whole logo and the small sign are to their height, and how wide each of them stands at least, in points of a screen and on paper in millimetres; 0 where the brand asks for nothing. */
    public const LOGO_SHAPE = 1.528;
    public const SIGN_SHAPE = 1.593;
    public const LOGO_AT_LEAST = 120;
    public const SIGN_AT_LEAST = 0;
    public const LOGO_IN_PRINT_AT_LEAST = 25;

    /** What stands at the head of the site, `logo` or `monogram`, and how tall. */
    public const HEAD = 'logo';
    public const HEAD_HEIGHT = 79;
}
