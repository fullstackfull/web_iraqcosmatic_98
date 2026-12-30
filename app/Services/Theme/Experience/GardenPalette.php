<?php

namespace App\Services\Theme\Experience;

/**
 * The colours of the garden: how a page is lit by day and by night when the merchant chose nothing else.
 *
 * A role that still holds the contract's own colour is drawn as the garden has it, and a colour the merchant chose is drawn as chosen and carried into every light, pane
 * and lamp that is made of it. The customer app holds the same table in garden_colors.dart, so the two are one house.
 */
final class GardenPalette
{
    public const DAY = 'light';

    public const NIGHT = 'dark';

    private const ROLES = [
        self::DAY => [
            'on_accent' => '#351F15', 'background' => '#F7EADD', 'surface' => '#FEFCF6', 'surface_alt' => '#EFE1D7', 'text' => '#351D12', 'muted_text' => '#695146',
            'border' => '#E4D6CD', 'highlight' => '#E7BFA0', 'success' => '#1A6340', 'warning' => '#764506', 'error' => '#8E1F3D', 'glass_tint' => '#FEFCF5',
        ],
        self::NIGHT => [
            'primary' => '#EDCEB6', 'on_primary' => '#351F15', 'on_accent' => '#351F15', 'background' => '#1D0D07', 'surface' => '#311D14', 'surface_alt' => '#4E3123',
            'muted_text' => '#C0AA9E', 'border' => '#493328', 'highlight' => '#E7BFA0', 'success' => '#6CDC9E', 'warning' => '#EFCF9E', 'error' => '#F2AFBC',
            'glass_tint' => '#4B2713',
        ],
    ];

    private const SAND_LAMP = 'linear-gradient(150deg,#F5E8DF,#E7BFA0 46%,#D89B71)';

    private const LIGHTS = [
        self::DAY => [
            'ground' => 'linear-gradient(180deg,#F9F0E8,#F5EADD 46%,#EEE0D5)', 'light-above' => 'rgba(248,233,223,.9)', 'light-below' => 'rgba(224,192,170,.72)',
            'pane' => 'linear-gradient(180deg,rgba(255,255,255,.94),rgba(255,252,245,.82) 46%,rgba(254,251,245,.78))', 'pane-over' => '#FEFCF5',
            'lit-edge' => '#FFFFFF', 'side-edge' => 'rgba(255,255,255,.9)', 'hair' => 'rgba(75,37,21,.11)', 'hair-strong' => 'rgba(75,37,21,.22)',
            'fill' => 'rgba(75,37,21,.055)', 'fill-strong' => 'rgba(75,37,21,.1)', 'shade' => 'rgba(90,52,34,.42)', 'second-ink' => '#573F33',
            'sand' => '#B16A43', 'sand-bright' => '#985733', 'sand-text' => '#7F4121', 'before' => '#B07D5B', 'rest' => '#968076',
            'good' => '#237A50', 'good-fill' => '#DDEFE3', 'back' => '#B33C5A', 'back-fill' => '#F7E0E3', 'warning-fill' => '#F7E6CB',
            'lamp' => 'linear-gradient(150deg,#8F5335,#6F3D25 48%,#4B2513)', 'lamp-glow' => 'rgba(127,71,43,.34)', 'lamp-card' => self::SAND_LAMP,
        ],
        self::NIGHT => [
            'ground' => 'linear-gradient(180deg,#1C0D06,#1C0E06 46%,#24140D)', 'light-above' => 'rgba(216,155,113,.14)', 'light-below' => 'rgba(153,92,63,.22)',
            'pane' => 'linear-gradient(180deg,rgba(110,68,48,.36),rgba(62,37,26,.46) 46%,rgba(46,27,18,.56))', 'pane-over' => '#362016',
            'lit-edge' => 'rgba(248,225,205,.7)', 'side-edge' => 'rgba(238,216,197,.17)', 'hair' => 'rgba(232,212,197,.12)', 'hair-strong' => 'rgba(232,212,197,.24)',
            'fill' => 'rgba(238,216,196,.07)', 'fill-strong' => 'rgba(238,216,196,.14)', 'shade' => 'rgba(0,0,0,.85)', 'second-ink' => '#E0D2C9',
            'sand' => '#E3B894', 'sand-bright' => '#F3E9DE', 'sand-text' => '#EDCEB6', 'before' => '#A57B5F', 'rest' => '#947768',
            'good' => '#1CCA7F', 'good-fill' => '#19412C', 'back' => '#EE9AAA', 'back-fill' => '#581527', 'warning-fill' => '#4B332E',
            'lamp' => self::SAND_LAMP, 'lamp-glow' => 'rgba(231,191,160,.34)', 'lamp-card' => self::SAND_LAMP,
        ],
    ];

    /** How far a chosen colour is darkened before white is written on it in an evening pane. */
    private const EVENING_LEAST = 11.0;

    /** The deep green the shop's stages, films and evening panes are built of, in every light; the sand is what is written and lit on it. */
    private const EVENING = [
        'evening-lit' => '#7F4122', 'evening-soft' => '#57321F', 'evening' => '#4C2514', 'evening-ink' => '#4B2513', 'evening-deep' => '#1E0D06', 'evening-sand' => '#EDC9AC',
    ];

    private readonly ExperienceContrast $contrast;

    /**
     * @param  array<string, string>  $asked  the palette the look asks for, as the contract names it
     * @param  int|null  $depth  how deep the shop's shadows are; as deep as the garden's own when nothing is said
     */
    public function __construct(private readonly array $asked, private readonly string $light, private readonly ?int $depth = null)
    {
        $this->contrast = new ExperienceContrast();
    }

    /**
     * The palette as it is worn: the garden's colour wherever the look says nothing of its own.
     *
     * @return array<string, string>
     */
    public function worn(): array
    {
        $garden = array_filter(self::ROLES[$this->light], fn (string $role): bool => $this->isUsual($role), ARRAY_FILTER_USE_KEY);

        return array_intersect_key($garden, $this->asked) + $this->asked;
    }

    /**
     * What a page is lit and filled with beyond the palette, by the name its custom property has.
     *
     * @return array<string, string>
     */
    public function lights(): array
    {
        $worn = $this->worn();
        $isNight = $this->light === self::NIGHT;
        $chosen = [];

        if (!$this->isUsual('background')) {
            $chosen['ground'] = $this->groundOf($worn['background']);
        }
        if (!$this->isUsual('accent')) {
            $grounds = [$worn['surface'], $worn['background']];
            $chosen = [
                'light-above' => $isNight ? $this->clear($worn['accent'], 14) : $this->clear($this->mixed($worn['accent'], '#FFFFFF', 55), 70),
                'sand' => $this->readable($worn['accent'], on: $grounds, ink: $worn['text'], least: ExperienceContrast::GRAPHICS),
                'sand-bright' => $this->readable($worn['accent'], on: $grounds, ink: $worn['text'], least: ExperienceContrast::TEXT),
                'sand-text' => $this->readable($worn['accent'], on: $grounds, ink: $worn['text'], least: ExperienceContrast::TEXT),
                'lamp-card' => $this->lampOf($worn['accent'], share: 50),
            ] + $chosen;
        }
        if (!$this->isUsual('surface')) {
            [$above, $middle, $below] = array_map(fn (int $share): string => $this->clear($worn['surface'], $share), $isNight ? [62, 72, 80] : [96, 88, 84]);
            $chosen += ['pane' => "linear-gradient(180deg,{$above},{$middle} 46%,{$below})", 'pane-over' => $worn['surface']];
        }
        if (!$this->isUsual('text')) {
            $chosen += ['second-ink' => $this->mixed($worn['text'], $worn['surface'], 18)];
            foreach ($isNight ? ['hair' => 12, 'hair-strong' => 24, 'fill' => 7, 'fill-strong' => 14] : ['hair' => 11, 'hair-strong' => 22, 'fill' => 5, 'fill-strong' => 10] as $name => $share) {
                $chosen[$name] = $this->clear($worn['text'], $share);
            }
        }
        foreach (['success' => 'good', 'error' => 'back', 'warning' => 'warning'] as $role => $name) {
            if (!$this->isUsual($role)) {
                $chosen += [$name => $worn[$role], "{$name}-fill" => $this->mixed($worn['surface'], $worn[$role], 14)];
            }
        }
        if (!$this->isUsual('primary')) {
            $chosen['lamp'] = $this->lampOf($worn['primary'], share: 18);
            $chosen['light-below'] = $isNight ? $this->clear($this->mixed($worn['primary'], '#000000', 45), 24) : $this->clear($this->mixed($worn['primary'], '#FFFFFF', 65), 60);
        } elseif ($isNight && isset($chosen['lamp-card'])) {
            $chosen['lamp'] = $chosen['lamp-card'];
        }
        if (!$this->isUsual('primary') || !$this->isUsual('accent')) {
            $chosen['lamp-glow'] = $this->clear($worn[$isNight ? 'accent' : 'primary'], 34);
        }

        if (!$this->isUsual('highlight')) {
            $ink = $this->contrast->inkOn($worn['highlight']);
            $chosen += ['offer' => $worn['highlight'], 'offer-ink' => $ink, 'highlight-ink' => $ink];
        }

        $usualDepth = ExperienceContract::defaults()['shape']['shadow'];
        if ($this->depth !== null && $this->depth !== $usualDepth) {
            $chosen['shade'] = $this->castAt($this->depth / $usualDepth);
        }

        // An offer is marked in the light of the shop until the look gives the offers a colour of their own.
        return $chosen + self::LIGHTS[$this->light] + [
            'lamp-ink' => $worn['on_primary'], 'lamp-card-ink' => $worn['on_accent'],
            'offer' => 'var(--lk-lamp)', 'offer-ink' => $worn['on_primary'], 'highlight-ink' => '#3A2317',
        ];
    }

    /**
     * The evening of the shop, made of the colours it wears by day: a stage is as dark in a light page as in a dark one.
     *
     * @return array<string, string>
     */
    public function evening(): array
    {
        $worn = $this->worn();
        $chosen = [];

        if (!$this->isUsual('primary')) {
            $ink = $this->readable($worn['primary'], on: ['#FFFFFF'], ink: '#000000', least: self::EVENING_LEAST);
            $chosen = [
                'evening-lit' => $this->mixed($ink, '#FFFFFF', 18), 'evening-soft' => $this->mixed($ink, '#FFFFFF', 7), 'evening' => $ink, 'evening-ink' => $ink,
                'evening-deep' => $this->mixed($ink, '#000000', 48),
            ];
        }
        if (!$this->isUsual('accent')) {
            $chosen['evening-sand'] = $this->readable($worn['accent'], on: [($chosen + self::EVENING)['evening-lit']], ink: '#FDFBF4', least: ExperienceContrast::TEXT);
        }

        return $chosen + self::EVENING;
    }

    private function isUsual(string $role): bool
    {
        return ($this->asked[$role] ?? null) === ExperienceContract::defaults()[$this->light][$role];
    }

    /** A page in the merchant's own colour with the same fall of light the garden has. */
    private function groundOf(string $background): string
    {
        $isDark = $this->contrast->inkOn($background) === ExperienceContrast::LIGHT_INK;
        $above = $this->mixed($background, '#FFFFFF', $isDark ? 3 : 30);
        $below = $this->mixed($background, '#000000', $isDark ? 16 : 4);

        return "linear-gradient(180deg,{$above},{$background} 46%,{$below})";
    }

    /** The garden's own shadow, as many times as dark. */
    private function castAt(float $times): string
    {
        return (string) preg_replace_callback('/[\d.]+(?=\)$)/', static fn (array $share): string => (string) round(min(1, (float) $share[0] * $times), 3), self::LIGHTS[$this->light]['shade']);
    }

    /** A lamp in one colour: lit where the light falls on it, itself where it ends. */
    private function lampOf(string $colour, int $share): string
    {
        return sprintf('linear-gradient(150deg,%s,%s 48%%,%s)', $this->mixed($colour, '#FFFFFF', $share), $this->mixed($colour, '#FFFFFF', (int) ($share * .4)), $colour);
    }

    /**
     * A colour brought towards the ink until it can be told from whatever it stands on: a pane, or the page itself.
     *
     * @param  list<string>  $on
     */
    private function readable(string $colour, array $on, string $ink, float $least): string
    {
        for ($share = 0; $share < 100; $share += 10) {
            $brought = $this->mixed($colour, $ink, $share);
            if (min(array_map(fn (string $ground): float => $this->contrast->ratio($brought, $ground), $on)) >= $least) {
                return $brought;
            }
        }

        return $ink;
    }

    private function mixed(string $over, string $color, int $share): string
    {
        return ExperienceStyles::mix(over: $over, color: $color, share: $share);
    }

    private function clear(string $colour, int $share): string
    {
        return 'rgba(' . ExperienceStyles::channels($colour) . ',' . round($share / 100, 2) . ')';
    }
}
