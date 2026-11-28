<?php
// Run: php -d zend.assertions=1 -d assert.exception=1 view-placeholder-bg.spec.php

include_once 'view-placeholder-bg.php';

$rule = function ($colour) {
  return '@media (min-width: 1001px) { .main-bg-con.main-bg-con--placeholder { display: block; opacity: 1; background-color: ' . $colour . '; } }';
};

// -- plain colours (the default white, a page's own colour) are painted from the first frame, above phone width
assert(qucreative_view_placeholder_bg_css("'#ffffff'") === $rule('#ffffff'));
assert(qucreative_view_placeholder_bg_css("'#1A1a1a'") === $rule('#1A1a1a'));
assert(qucreative_view_placeholder_bg_css("'#fff'") === $rule('#fff'));
assert(qucreative_view_placeholder_bg_css(" '#11223344' ") === $rule('#11223344'));

// -- images and slideshows arrive with the script's transition: nothing printed
assert(qucreative_view_placeholder_bg_css("'https://example.com/wp-content/uploads/a.jpg'") === '');
assert(qucreative_view_placeholder_bg_css("'#ffffff','#000000'") === '');
assert(qucreative_view_placeholder_bg_css("'https://a.jpg','https://b.jpg'") === '');

// -- empty, or anything that isn't a clean colour (it goes into a <style>), prints nothing
assert(qucreative_view_placeholder_bg_css("''") === '');
assert(qucreative_view_placeholder_bg_css('') === '');
assert(qucreative_view_placeholder_bg_css(null) === '');
assert(qucreative_view_placeholder_bg_css("'#ffffff}body{display:none'") === '');
assert(qucreative_view_placeholder_bg_css("'#gggggg'") === '');
assert(qucreative_view_placeholder_bg_css("'#fffff'") === '');

echo "ok\n";
