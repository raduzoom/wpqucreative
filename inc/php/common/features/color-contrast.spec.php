<?php
// Run: php -d zend.assertions=1 -d assert.exception=1 color-contrast.spec.php

include_once 'color-contrast.php';


// -- the default highlight: must match $color_on_highlight and $color_highlight_text in _TOKENS.scss
assert(qucreative_color_on('#97c1cf') == '#1a1a1a');
assert(qucreative_color_readable_on_light('#97c1cf') == '#3c4d53');

$tokens = file_get_contents(__DIR__ . '/../../../../libs/qucreative/_TOKENS.scss');
assert(preg_match('/\$color_highlight: *(#[0-9a-f]{6})/i', $tokens, $highlight));
assert(preg_match('/\$color_on_highlight: *(#[0-9a-f]{6})/i', $tokens, $onHighlight));
assert(preg_match('/\$color_highlight_text: *(#[0-9a-f]{6})/i', $tokens, $highlightText));
assert(preg_match('/\$color_highlight_text_dark: *(#[0-9a-f]{6})/i', $tokens, $highlightTextDark));
assert(strtolower($onHighlight[1]) == qucreative_color_on($highlight[1]));
assert(strtolower($highlightText[1]) == qucreative_color_readable_on_light($highlight[1]));
assert(strtolower($highlightTextDark[1]) == qucreative_color_readable_on_dark($highlight[1]));

// -- highlight-coloured text on dark sections (#191919): the highlight as picked when it reads there,
// otherwise lightened toward white just enough (docs/accessibility.md)
assert(qucreative_color_readable_on_dark('#97c1cf') == '#97c1cf');
assert(qucreative_color_readable_on_dark('#d55978') == '#d55978', 'coffee-shop 4.63:1 stays');
assert(qucreative_color_readable_on_dark('#c926ff') == '#cb2fff', 'models-agency 4.36:1: ' . qucreative_color_readable_on_dark('#c926ff'));
assert(qucreative_color_readable_on_dark('#1e3a8a') == '#6f81b4', 'navy: ' . qucreative_color_readable_on_dark('#1e3a8a'));
foreach (array('#97c1cf', '#c926ff', '#1e3a8a', '#000000', '#444444', '#ff3366') as $picked) {
  assert(qucreative_color_contrast(qucreative_color_rgb(qucreative_color_readable_on_dark($picked)), qucreative_color_rgb('#191919')) >= 4.5, 'on #191919: ' . $picked);
}
assert(qucreative_color_readable_on_dark('nope') === null);


// -- dark colours keep white text and stay as they are: no shade reaches 4.5:1 on navy itself,
// so the light-background rule alone applies
assert(qucreative_color_on('#1e3a8a') == '#ffffff');
assert(qucreative_color_readable_on_light('#1e3a8a') == '#1e3a8a');

// -- highlight-coloured text also reads on the highlight itself (default: 4.56:1; was #587078, 2.71:1)
foreach (array('#97c1cf', '#ffcc00', '#ff3366', '#c926ff', '#74d6e7') as $picked) {
  $text = qucreative_color_rgb(qucreative_color_readable_on_light($picked));
  assert(qucreative_color_contrast($text, qucreative_color_rgb($picked)) >= 4.5, 'on itself: ' . $picked);
  assert(qucreative_color_contrast($text, qucreative_color_rgb('#efefef')) >= 4.5, 'on #efefef: ' . $picked);
}
// -- bright, saturated picks come out nearly black
assert(qucreative_color_readable_on_light('#ff3366') == '#420d1b');

// -- light colours get dark text and a darker shade
assert(qucreative_color_on('#ffcc00') == '#1a1a1a');
// -- a mid-tone highlight where neither white (4.0:1) nor #1a1a1a (4.3:1) reaches 4.5:1: black does (5.2:1)
assert(qucreative_color_on('#c926ff') == '#000000', 'mid-tone purple: ' . qucreative_color_on('#c926ff'));
// -- white beats #1a1a1a there but still fails (4.25:1, 4.29:1): black passes, so black, not white
assert(qucreative_color_on('#8a5cf6') == '#000000', 'violet: ' . qucreative_color_on('#8a5cf6'));
assert(qucreative_color_on('#7a7a7a') == '#000000', 'grey: ' . qucreative_color_on('#7a7a7a'));
// -- white still wins where it passes, even if black would be higher
assert(qucreative_color_on('#767676') == '#ffffff');
assert(qucreative_color_contrast(qucreative_color_rgb(qucreative_color_readable_on_light('#ffcc00')), qucreative_color_rgb('#efefef')) >= 4.5);

// -- formats
assert(qucreative_color_on('fff') == '#1a1a1a');
assert(qucreative_color_on('not a colour') === null);
assert(qucreative_color_highlight_css_vars('nope') === '');
assert(qucreative_color_highlight_css_vars('#97C1CF') == ':root{--qu-color-highlight:#97c1cf;--qu-color-on-highlight:#1a1a1a;--qu-colors-hightlight-text:#3c4d53;--qu-colors-hightlight-text-dark:#97c1cf;}');
assert(strpos(qucreative_color_highlight_css_vars('#c926ff'), '--qu-colors-hightlight-text-dark:#cb2fff;') !== false);

// -- contrast ratio
assert(round(qucreative_color_contrast(array(255, 255, 255), array(0, 0, 0)), 2) == 21.0);
assert(round(qucreative_color_contrast(qucreative_color_rgb('#777777'), array(255, 255, 255)), 2) == 4.48);

echo "color-contrast: all assertions passed\n";
